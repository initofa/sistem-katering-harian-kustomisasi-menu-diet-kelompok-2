<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Diskon;
use App\Models\KeranjangItem;
use App\Models\Menu;
use App\Models\OpsiKustomisasi;
use App\Models\PaketDiet;
use App\Models\Pesanan;
use App\Rules\NomorWa62;
use App\Services\DiskonService;
use App\Services\KeranjangService;
use App\Services\OngkirService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    /** Keranjang + checkout dalam satu halaman. ?paket=ID / ?menu=ID membuka dialog pilih menu otomatis. */
    public function index(Request $request, KeranjangService $keranjang)
    {
        $user = $request->user();

        $buka = null;
        if ($request->filled('paket')) {
            $buka = ['jenis' => 'paket', 'id' => (int) $request->query('paket')];
        } elseif ($request->filled('menu') && ($m = Menu::select(['id', 'jenis'])->find((int) $request->query('menu')))) {
            $buka = ['jenis' => $m->jenis === 'minuman' ? 'minuman' : 'makanan', 'id' => $m->id];
        }

        // Arahkan foto ke GambarController agar tampil normal tanpa menyisipkan Base64 ke HTML
        $baris = collect($keranjang->barisUser($user))->map(function ($row) {
            $arr = is_array($row) ? $row : (array) $row;
            $jenis = $arr['jenis'] ?? 'makanan';
            $refId = (int) ($arr['ref_id'] ?? $arr['paket_diet_id'] ?? $arr['menu_id'] ?? 0);
            $arr['foto'] = $this->urlGambar($jenis, $refId, $arr['foto'] ?? null);

            return $arr;
        })->values();

        // Checkout hanya butuh data paket (untuk edit-custom) dan item $buka jika ada
        $rawKatalog = $keranjang->katalog();
        $katalogRingan = [
            'paket' => collect($rawKatalog['paket'] ?? [])->map(function ($row) {
                $arr = is_array($row) ? $row : (array) $row;
                $id = (int) ($arr['id'] ?? 0);

                return [
                    'jenis'          => 'paket',
                    'id'             => $id,
                    'nama'           => $arr['nama'] ?? '',
                    'deskripsi'      => $arr['deskripsi'] ?? '',
                    'isi'            => $arr['isi'] ?? null,
                    'harga'          => (float) ($arr['harga'] ?? 0),
                    'kalori'         => $arr['kalori'] ?? null,
                    'durasi_default' => $arr['durasi_default'] ?? null,
                    'foto'           => $this->urlGambar('paket', $id, $arr['foto'] ?? null),
                ];
            })->values(),
            'makanan' => [],
            'minuman' => [],
        ];

        if ($buka && in_array($buka['jenis'], ['makanan', 'minuman'], true)) {
            $jenisBuka = $buka['jenis'];
            $katalogRingan[$jenisBuka] = collect($rawKatalog[$jenisBuka] ?? [])
                ->filter(fn ($row) => (int) data_get($row, 'id') === (int) $buka['id'])
                ->map(function ($row) use ($jenisBuka) {
                    $arr = is_array($row) ? $row : (array) $row;
                    $id = (int) ($arr['id'] ?? 0);

                    return [
                        'jenis'     => $jenisBuka,
                        'id'        => $id,
                        'nama'      => $arr['nama'] ?? '',
                        'deskripsi' => $arr['deskripsi'] ?? '',
                        'isi'       => $arr['isi'] ?? null,
                        'harga'     => (float) ($arr['harga'] ?? 0),
                        'kalori'    => $arr['kalori'] ?? null,
                        'foto'      => $this->urlGambar($jenisBuka, $id, $arr['foto'] ?? null),
                    ];
                })->values();
        }

        return view('checkout.index', [
            'baris'           => $baris,
            'katalog'         => $katalogRingan,
            'opsi'            => $keranjang->daftarOpsi(),
            'kelompokMinuman' => OpsiKustomisasi::KELOMPOK_MINUMAN,
            'durasiAwal'      => $keranjang->durasiAwal($user),
            'maksHari'        => KeranjangService::MAKS_HARI,
            'maksQty'         => KeranjangService::MAKS_QTY,
            'buka'            => $buka,
        ]);
    }

    /** Tautan lama /checkout/{paket}: masukkan pelanggan ke halaman keranjang dengan dialog paket terbuka. */
    public function create(PaketDiet $paket)
    {
        abort_unless($paket->aktif, 404);

        return redirect()->route('checkout.index', ['paket' => $paket->id]);
    }

    public function store(Request $request, KeranjangService $keranjang, DiskonService $diskonService, OngkirService $ongkirService)
    {
        $user = $request->user();

        // Nomor WA: buang spasi/+/strip, lalu WAJIB berawalan 62.
        $request->merge(['no_wa' => NomorWa62::bersihkan($request->input('no_wa'))]);

        $data = $request->validate([
            'no_wa'             => ['required', new NomorWa62],
            'durasi_hari'       => ['nullable', 'integer', 'min:1', 'max:' . KeranjangService::MAKS_HARI],
            'tanggal_mulai'     => ['required', 'date', 'after:today'],
            'alamat_pengiriman' => ['required', 'string', 'max:500'],
            'catatan'           => ['nullable', 'string', 'max:500'],
            'kode_promo'        => ['nullable', 'string', 'max:50'],
        ], [
            'tanggal_mulai.after' => 'Tanggal mulai paling cepat besok, agar pesanan sempat dikonfirmasi admin dan dimasak dapur.',
        ]);

        // Keranjang dibaca dari database; harga, kalori, dan opsi TIDAK dipercaya dari browser.
        $items = $user->keranjangItems()->with(['paket.menus', 'menu'])->orderBy('id')->get();
        if ($items->isEmpty()) {
            return redirect()->route('checkout.index')->withErrors(['keranjang' => 'Keranjang masih kosong. Pilih menu dulu.']);
        }

        $baris = $keranjang->baris($items);
        $bermasalah = $baris->firstWhere('tersedia', false);
        if ($bermasalah) {
            throw ValidationException::withMessages([
                'keranjang' => $bermasalah['nama'] . ': ' . $bermasalah['alasan'] . ' Hapus dari keranjang untuk melanjutkan.',
            ]);
        }

        // Paket ada -> durasi pilihan pelanggan; hanya makanan/minuman -> dikunci 1 hari.
        $hari = $keranjang->durasi($baris, $data['durasi_hari'] ?? null);
        $hit = $keranjang->hitung($baris, $hari);
        $subtotal = $hit['subtotal'];

        // Diskon dihitung di server (maks. satu per pesanan, atas subtotal semua item; ongkir tidak didiskon).
        [$diskon, $potongan, $errorPromo] = $diskonService->tentukan($subtotal, $data['kode_promo'] ?? null, $user->id);
        if ($errorPromo) {
            return back()->withInput()->withErrors(['kode_promo' => $errorPromo]);
        }

        // Titik antar dicari SERVER dari teks alamat; jarak rute dihitung (OSRM / Haversine).
        $rute = $ongkirService->dariAlamat($data['alamat_pengiriman'], $user);
        if (! $rute) {
            throw ValidationException::withMessages([
                'alamat_pengiriman' => 'Alamat belum ditemukan di peta. Tulis lebih lengkap: nama jalan, kelurahan/desa, kecamatan, dan kota.',
            ]);
        }

        // Ongkir per pengiriman x durasi hari (hanya makanan/minuman => hari = 1 => satu kali ongkir).
        $ongkir = $rute['ongkir'] * $hari;
        $total = max(0, $subtotal + $ongkir - $potongan);

        $user->update(['no_wa' => $data['no_wa']]);

        $snapshotKeranjang = $items->pluck('qty', 'id')->all();

        $pesanan = DB::transaction(function () use ($user, $baris, $data, $hari, $subtotal, $potongan, $total, $diskon, $ongkir, $rute, $keranjang, $snapshotKeranjang) {
            // Kunci baris keranjang: klik ganda / dua tab tidak membuat dua pesanan, dan perubahan qty di tengah jalan terdeteksi.
            $kini = KeranjangItem::where('user_id', $user->id)->lockForUpdate()->pluck('qty', 'id')->all();
            if ($kini != $snapshotKeranjang) {
                throw ValidationException::withMessages([
                    'keranjang' => 'Isi keranjang berubah saat diproses. Periksa kembali lalu pesan lagi.',
                ]);
            }

            // Ambil 1 kuota promo secara atomik (kuota & batas per pelanggan tidak bisa terlewati saat ramai).
            if ($diskon) {
                $ok = Diskon::whereKey($diskon->id)
                    ->where(fn ($q) => $q->whereNull('kuota_pesanan')->orWhereColumn('jumlah_terpakai', '<', 'kuota_pesanan'))
                    ->increment('jumlah_terpakai');
                if (! $ok) {
                    throw ValidationException::withMessages(['kode_promo' => 'Kuota promo ini baru saja habis.']);
                }
            }

            $paketPertama = $baris->firstWhere('jenis', KeranjangItem::PAKET);

            $pesanan = Pesanan::create([
                'kode_pesanan'      => Pesanan::kodeBaru(),
                'user_id'           => $user->id,
                'paket_diet_id'     => $paketPertama['ref_id'] ?? null,
                'diskon_id'         => $diskon?->id,
                'tanggal_mulai'     => $data['tanggal_mulai'],
                'durasi_hari'       => $hari,
                'alamat_pengiriman' => $data['alamat_pengiriman'],
                'catatan'           => $data['catatan'] ?? null,
                'subtotal'          => $subtotal,
                'biaya_ongkir'      => $ongkir,
                'jarak_km'          => $rute['jarak_km'],
                'lat_tujuan'        => $rute['lat'],
                'lng_tujuan'        => $rute['lng'],
                'nominal_diskon'    => $potongan,
                'total_harga'       => $total,
                'total_dibayar'     => 0,
                'status_pesanan'    => 'menunggu_pembayaran',
                'status_pembayaran' => 'belum_bayar',
            ]);

            foreach ($baris as $b) {
                $detail = $pesanan->details()->create([
                    'jenis_item'    => $b['jenis'],
                    'paket_diet_id' => $b['jenis'] === KeranjangItem::PAKET ? $b['ref_id'] : null,
                    'menu_id'       => $b['jenis'] === KeranjangItem::PAKET ? null : $b['ref_id'],
                    'nama_item'     => $b['nama'],
                    'isi_menu'      => $b['isi_menu'],
                    'harga_satuan'  => $b['harga_satuan'],
                    'kalori_satuan' => $b['kalori_satuan'],
                    'opsi_terpilih' => $b['opsi'],
                    'qty'           => $b['qty'],
                    'subtotal'      => $keranjang->subtotalBaris($b, $hari),
                ]);

                foreach ($b['opsi'] as $o) {
                    $detail->kustomisasi()->create([
                        'opsi_kustomisasi_id' => $o['id'],
                        'kelompok'            => $o['kelompok'],
                        'nama'                => $o['nama'],
                        'tambahan_harga'      => $o['tambahan_harga'],
                        'tambahan_kalori'     => $o['tambahan_kalori'],
                    ]);
                }
            }

            // Satu baris jadwal per tanggal antar. Paket dimasak tiap hari; makanan/minuman satuan hanya hari ke-1.
            $mulai = Carbon::parse($data['tanggal_mulai']);
            for ($i = 0; $i < $hari; $i++) {
                $pesanan->jadwal()->create([
                    'hari_ke' => $i + 1,
                    'tanggal' => $mulai->copy()->addDays($i)->toDateString(),
                    'status'  => 'menunggu',
                ]);
            }

            KeranjangItem::where('user_id', $user->id)->delete();

            return $pesanan;
        });

        return redirect()->route('pesanan.show', $pesanan)->with('auto_bayar', true);
    }

    private function urlGambar(string $jenis, int $id, ?string $foto): ?string
    {
        if (is_string($foto)) {
            $foto = trim($foto);
            if ($foto !== '' && ! str_starts_with($foto, 'data:')) {
                return $foto;
            }
        }

        if ($id > 0) {
            return route('gambar.tampil', [
                'tipe' => $jenis === 'paket' ? 'paket' : 'menu',
                'id'   => $id,
            ]);
        }

        return null;
    }
}
