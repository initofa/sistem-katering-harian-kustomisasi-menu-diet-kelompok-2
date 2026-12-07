@extends('layouts.fitmeal')
@section('title', 'Keranjang & Checkout')
@section('nofooter', '1')

@push('head')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<style>
  /* ============================================================
     Keranjang & Checkout (prefiks co-) — selaras Katalog & Dashboard
     ============================================================ */
  :has(> .fp.co-wrap) {
    background: transparent !important;
    background-color: transparent !important;
    background-image: none !important;
    border: 0 !important;
    box-shadow: none !important;
  }

  .fp.co-wrap, .fp.co-wrap *, .fp.co-wrap *::before, .fp.co-wrap *::after { box-sizing: border-box; }
  .fp.co-wrap {
    --g: #136222; --g-mid: #166F27; --g-deep: #0B4A19; --g-ink: #07260D;
    --sage: #5EA361; --gold: #F7BD53; --gold-deep: #8A5A07;
    --ink: #1E3322; --muted: #526856; --surface: #FFFFFF; --line: rgba(19, 98, 34, .12);
    --tint: #EDF6EE; --head: #F1F8F2; --hover: #F4FAF5; --warm: #FBF7EC; --warm-soft: #FFF8E7;
    --shadow: 0 1px 2px rgba(19, 98, 34, .05), 0 14px 28px -20px rgba(19, 98, 34, .35);
    --shadow-up: 0 22px 36px -20px rgba(19, 98, 34, .45);
    --ease: cubic-bezier(.22, .61, .36, 1);
    --spring: cubic-bezier(.34, 1.56, .64, 1);
    background: transparent !important;
    position: relative; width: 100%; max-width: 820px; margin: 0 auto; padding: 22px 18px 72px;
    font-family: 'Plus Jakarta Sans', 'Poppins', system-ui, sans-serif; color: var(--ink);
    font-variant-numeric: tabular-nums;
    transition: max-width .28s var(--ease);
  }
  .fp.co-wrap.is-step2 { max-width: 1120px; }
  .co-wrap [hidden] { display: none !important; }
  .co-wrap button, .co-wrap input, .co-wrap textarea { font-family: inherit; }
  .co-wrap :focus-visible { outline: 2px solid var(--g); outline-offset: 2px; }

  .co-wrap [data-fp-detail],
  .co-wrap .fp-iconbtn.is-detail,
  .co-wrap .fp-detail-btn {
    display: none !important;
  }

  /* ---------- Keyframes ---------- */
  @keyframes coUp    { from { opacity: 0; transform: translateY(22px); } to { opacity: 1; transform: none; } }
  @keyframes coRow   { from { opacity: 0; transform: translateX(-14px); } to { opacity: 1; transform: none; } }
  @keyframes coPop   { from { opacity: 0; transform: scale(.86); } to { opacity: 1; transform: scale(1); } }
  @keyframes coZoom  { from { transform: scale(1.16); opacity: 0; } to { transform: scale(1); opacity: 1; } }
  @keyframes coSlide { 50% { background-position: 100% 0; } }
  @keyframes coShine { 55%, 100% { transform: translateX(100%); } }
  @keyframes coSpin  { to { transform: rotate(360deg); } }
  @keyframes coFloat { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-5px); } }

  .co-wrap.co-js .co-reveal { opacity: 0; }
  .co-wrap.co-js .co-reveal.is-in { opacity: 1; animation: coUp .6s var(--ease) backwards; animation-delay: calc(var(--i, 0) * 60ms); }
  .co-row-in { animation: coRow .48s var(--ease) backwards; animation-delay: calc(var(--r, 0) * 50ms); }

  /* ---------- Header ---------- */
  .co-head { display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: 14px; margin-bottom: 18px; }
  .co-eyebrow { font-size: 13px; font-weight: 700; color: var(--muted); margin: 0 0 6px; }
  .co-title { margin: 0; font-size: clamp(28px, 4vw, 40px); font-weight: 800; letter-spacing: -.03em; line-height: 1.08; color: var(--g-ink); }
  .co-head-r { display: flex; flex-wrap: wrap; align-items: center; gap: 9px; }
  .co-chip {
    display: inline-flex; align-items: center; gap: 8px; min-height: 38px; padding: 0 14px; border-radius: 999px;
    border: 1px solid var(--line); background: rgba(255, 255, 255, .82); color: var(--muted);
    font-size: 12.5px; font-weight: 700; text-decoration: none;
    backdrop-filter: blur(6px); -webkit-backdrop-filter: blur(6px);
  }
  .co-chip-dot { width: 7px; height: 7px; border-radius: 50%; background: var(--sage); }
  .co-chip.gold { background: var(--warm-soft); border-color: rgba(247, 189, 83, .75); color: var(--gold-deep); }

  .co-err { background: #FEF2F2; border: 1px solid #FECACA; color: #991B1B; border-radius: 18px; padding: 14px 18px; margin-bottom: 18px; font-size: 13.5px; }
  .co-err div + div { margin-top: 4px; }

  /* ---------- Stepper ---------- */
  .co-stepper { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 18px; }
  .co-tab {
    display: flex; align-items: center; justify-content: center; gap: 9px; min-height: 46px; padding: 10px 16px;
    border-radius: 16px; border: 1.5px solid rgba(19, 98, 34, .14); background: rgba(255, 255, 255, .9);
    color: var(--muted); font-size: 13.5px; font-weight: 800; cursor: pointer;
    transition: transform .22s var(--spring), background .2s, color .2s, border-color .2s, box-shadow .2s;
  }
  .co-tab:hover { transform: translateY(-2px); border-color: rgba(19, 98, 34, .32); }
  .co-tab:active { transform: scale(.97); }
  .co-tab i {
    font-style: normal; width: 23px; height: 23px; border-radius: 50%; display: grid; place-items: center;
    background: var(--tint); color: var(--g); font-size: 12px; font-weight: 800;
  }
  .co-tab.is-on {
    background: linear-gradient(135deg, #1B8230, #0D4A19);
    border-color: transparent; color: #fff;
    box-shadow: 0 10px 22px -10px rgba(19, 98, 34, .65);
  }
  .co-tab.is-on i { background: var(--gold); color: var(--g-ink); }

  /* ---------- Grid & Kartu ---------- */
  .co-grid1 { display: grid; grid-template-columns: minmax(0, 1fr); gap: 16px; }
  .co-grid2 { display: grid; grid-template-columns: minmax(0, 1.15fr) minmax(0, 1fr); gap: 16px; align-items: start; }
  .co-col { display: grid; gap: 16px; min-width: 0; }
  .co-sticky { position: sticky; top: 96px; }

  .co-card {
    position: relative; isolation: isolate; overflow: hidden;
    background: var(--surface); border: 1px solid rgba(19, 98, 34, .1);
    border-radius: 26px; box-shadow: var(--shadow); padding: 22px; min-width: 0;
  }
  .co-spot::before {
    content: ""; position: absolute; inset: 0; z-index: -1; opacity: 0;
    background: radial-gradient(280px circle at var(--mx, 50%) var(--my, 50%), rgba(94, 163, 97, .15), transparent 65%);
    transition: opacity .3s ease; pointer-events: none;
  }
  .co-spot:hover::before { opacity: 1; }

  .co-card h2 { margin: 0 0 14px; font-size: 16px; font-weight: 800; letter-spacing: -.01em; color: var(--g-ink); display: flex; align-items: center; gap: 9px; }
  .co-card h2 svg { color: var(--g); flex: none; }
  .co-card-head { display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap; margin-bottom: 16px; }
  .co-card-head h2 { margin: 0; }

  /* ---------- Tombol ---------- */
  .co-btn {
    position: relative; overflow: hidden;
    display: inline-flex; align-items: center; justify-content: center; gap: 8px;
    min-height: 40px; padding: 0 18px; border-radius: 999px; border: 1.5px solid transparent;
    background: linear-gradient(135deg, #1B8230, #0D4A19); color: #fff;
    font-size: 13.5px; font-weight: 800; cursor: pointer; text-decoration: none;
    box-shadow: 0 8px 18px -8px rgba(19, 98, 34, .55);
    transition: transform .22s var(--spring), box-shadow .22s, background .2s, border-color .2s;
  }
  .co-btn:hover { color: #fff; transform: translateY(-2px); box-shadow: 0 14px 26px -10px rgba(19, 98, 34, .65); }
  .co-btn:active { transform: translateY(0) scale(.97); }
  .co-btn.shine::after {
    content: ''; position: absolute; inset: 0;
    background: linear-gradient(110deg, transparent 35%, rgba(255, 255, 255, .32) 50%, transparent 65%);
    transform: translateX(-100%); animation: coShine 3.4s ease infinite; pointer-events: none;
  }
  .co-btn.line {
    background: #fff; color: var(--g); border-color: rgba(19, 98, 34, .18);
    box-shadow: none;
  }
  .co-btn.line:hover { background: var(--tint); border-color: var(--g); color: var(--g-deep); box-shadow: 0 8px 18px -12px rgba(19, 98, 34, .45); }
  .co-btn.sm { min-height: 36px; padding: 0 15px; font-size: 12.5px; }
  .co-btn.block { width: 100%; min-height: 48px; font-size: 14.5px; }
  .co-btn[disabled] { opacity: .48; pointer-events: none; box-shadow: none; }

  /* ---------- Form ---------- */
  .co-field { margin-bottom: 16px; }
  .co-field:last-child { margin-bottom: 0; }
  .co-field label, .co-lbl { display: block; margin-bottom: 6px; font-size: 12.5px; font-weight: 700; color: var(--muted); }
  .co-field .hint { font-weight: 500; }
  .co-in { width: 100%; min-height: 44px; padding: 10px 14px; border-radius: 14px; border: 1.5px solid var(--line); background: #fff; color: var(--ink); font-size: 14px; transition: border-color .2s, box-shadow .2s; }
  textarea.co-in { min-height: 84px; resize: vertical; }
  .co-in:focus { outline: none; border-color: var(--g); box-shadow: 0 0 0 3px rgba(19, 98, 34, .12); }
  .co-in.err { border-color: #DC2626; }
  .co-msg { margin: 6px 0 0; font-size: 12.5px; color: #991B1B; }
  .co-note { margin: 8px 0 0; font-size: 12.5px; color: var(--muted); line-height: 1.55; }
  .co-note.ok { color: var(--g); font-weight: 700; }
  .co-note.err { color: #991B1B; }

  .co-locked { padding: 14px 16px; border-radius: 16px; background: var(--warm); border: 1px solid rgba(19, 98, 34, .12); font-size: 13.5px; }
  .co-locked b { display: inline-flex; align-items: center; gap: 6px; color: var(--g); font-size: 12px; margin-bottom: 4px; }
  .co-locked a { color: var(--g); font-weight: 800; font-size: 12.5px; }

  /* ---------- Empty State ---------- */
  .co-empty { border: 1.5px dashed rgba(19, 98, 34, .22); background: #F7FBF8; border-radius: 20px; padding: 34px 20px; text-align: center; color: var(--muted); font-size: 13.5px; }
  .co-empty svg.co-empty-ico { color: var(--sage); margin-bottom: 8px; animation: coFloat 4s ease-in-out infinite; }
  .co-empty b { display: block; font-size: 15.5px; color: var(--g-ink); margin-bottom: 4px; }
  .co-empty span { display: block; max-width: 400px; margin: 0 auto 16px; line-height: 1.55; }

  /* ---------- Item Keranjang ---------- */
  .co-lines { list-style: none; margin: 0; padding: 0; display: grid; gap: 11px; }
  .co-line {
    display: grid; grid-template-columns: auto minmax(0, 1fr) auto; gap: 13px; align-items: start;
    padding: 13px 14px; border-radius: 20px; border: 1px solid rgba(19, 98, 34, .11);
    background: var(--warm);
    transition: background .22s ease, border-color .22s ease, transform .24s var(--ease), box-shadow .24s ease;
  }
  .co-line:hover {
    background: #FFFFFF; border-color: var(--g);
    transform: translateY(-2px); box-shadow: 0 12px 24px -14px rgba(19, 98, 34, .35);
  }
  .co-line.bad { background: #FEF2F2; border-color: #FECACA; }

  .co-thumb {
    position: relative; width: 62px; aspect-ratio: 1 / 1; border-radius: 15px; overflow: hidden;
    background: #E3F0E5; color: var(--g); display: grid; place-items: center; flex: none;
    border: 1px solid rgba(19, 98, 34, .1);
  }
  .co-thumb img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; transition: transform .4s var(--ease); }
  .co-line:hover .co-thumb img { transform: scale(1.1); }

  .co-badges { display: flex; flex-wrap: wrap; align-items: center; gap: 6px; margin-bottom: 5px; }
  .co-kind { display: inline-block; padding: 3px 10px; border-radius: 999px; background: var(--tint); color: var(--g); font-size: 11.5px; font-weight: 800; }
  .co-kind.k-makanan { background: var(--warm-soft); color: #8A5200; }
  .co-kind.k-minuman { background: #EEF5FB; color: #1E4E79; }
  .co-plan-pill { display: inline-flex; align-items: center; gap: 4px; padding: 3px 10px; border-radius: 999px; background: #fff; border: 1px solid var(--line); color: var(--g-deep); font-size: 11px; font-weight: 800; }
  .co-custom-pill {
    display: inline-flex; align-items: center; gap: 4px; padding: 3px 10px; border-radius: 999px;
    background: var(--gold); color: var(--g-ink); font-size: 11px; font-weight: 800; cursor: pointer; border: 0;
    transition: transform .18s var(--spring);
  }
  .co-custom-pill:hover { transform: scale(1.04); }
  .co-line b.n { display: block; font-size: 15px; font-weight: 800; color: var(--g-ink); }
  .co-opts { display: flex; flex-wrap: wrap; gap: 5px; margin-top: 7px; }
  .co-opt { padding: 2px 9px; border-radius: 999px; border: 1px solid var(--line); background: #fff; font-size: 11.5px; font-weight: 600; color: var(--muted); }
  .co-line .mt { margin-top: 7px; font-size: 12px; font-weight: 600; color: var(--muted); display: flex; flex-wrap: wrap; align-items: center; gap: 4px 12px; }

  .co-kcal-hi {
    display: inline-flex; align-items: center; padding: 2px 9px; border-radius: 999px;
    background: #FFF8E7; border: 1px solid rgba(247, 189, 83, .75);
    color: #8A5200; font-weight: 800;
  }

  .co-warn { margin: 7px 0 0; font-size: 12.5px; font-weight: 700; color: #991B1B; }

  .co-item-ctrl { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; margin-top: 10px; padding-top: 9px; border-top: 1px dashed rgba(19, 98, 34, .15); }
  .co-mode-sw { display: inline-flex; padding: 3px; border-radius: 999px; background: #fff; border: 1px solid var(--line); }
  .co-mode-btn { border: 0; background: transparent; color: var(--muted); font-size: 11.5px; font-weight: 800; padding: 4px 11px; min-height: 28px; border-radius: 999px; cursor: pointer; transition: background .18s, color .18s; }
  .co-mode-btn:hover { color: var(--g); }
  .co-mode-btn.is-on { background: var(--g); color: #fff; }
  .co-day-ctrl { display: inline-flex; align-items: center; gap: 6px; font-size: 11.5px; font-weight: 700; color: var(--muted); }
  .co-edit-custom {
    display: inline-flex; align-items: center; justify-content: center; min-height: 28px; width: 28px; height: 28px;
    padding: 0; border-radius: 50%; border: 1.5px solid rgba(19, 98, 34, .22); background: #FFFFFF;
    color: var(--g); font-size: 11.5px; font-weight: 800; cursor: pointer;
    transition: background .18s, color .18s, border-color .18s, transform .18s var(--spring);
  }
  .co-edit-custom:hover {
    background: var(--g); border-color: var(--g); color: #FFFFFF; transform: translateY(-1px) rotate(-6deg);
  }
  .co-qty.sm { border-radius: 999px; }
  .co-qty.sm button { width: 28px; height: 28px; font-size: 15px; }
  .co-qty.sm output { min-width: 44px; font-size: 12px; padding: 0 4px; }

  .co-side { display: flex; flex-direction: column; align-items: flex-end; justify-content: space-between; gap: 8px; align-self: stretch; }
  .co-qty-box { display: flex; flex-direction: column; align-items: flex-end; gap: 3px; }
  .co-qty-lbl { font-size: 10.5px; font-weight: 700; color: var(--muted); }
  .co-qty { display: inline-flex; align-items: center; border: 1px solid var(--line); border-radius: 999px; background: #fff; overflow: hidden; }
  .co-qty button { width: 32px; height: 32px; border: 0; background: transparent; color: var(--g); font-size: 17px; font-weight: 800; cursor: pointer; transition: background .15s; }
  .co-qty button:hover { background: var(--tint); }
  .co-qty button:active { transform: scale(.9); }
  .co-qty button[disabled] { opacity: .35; pointer-events: none; }
  .co-qty output { min-width: 28px; text-align: center; font-size: 13.5px; font-weight: 800; }
  .co-sub { font-size: 15px; font-weight: 800; color: var(--g-deep); }
  .co-line-acts { display: inline-flex; align-items: center; gap: 5px; }
  .co-eye, .co-del {
    position: relative; width: 34px; height: 34px; border: 1px solid var(--line); background: #fff;
    color: var(--muted); cursor: pointer; border-radius: 50%; display: inline-grid; place-items: center;
    transition: color .2s, background .2s, border-color .2s, transform .2s var(--spring);
  }
  .co-eye:hover { color: #fff; background: var(--g); border-color: var(--g); transform: scale(1.06); }
  .co-eye.has-custom { color: var(--g); background: var(--tint); border-color: rgba(19, 98, 34, .28); }
  .co-eye.has-custom:hover { color: #fff; background: var(--g); }
  .co-eye.has-custom::after { content: ''; position: absolute; top: 2px; right: 2px; width: 7px; height: 7px; border-radius: 50%; background: var(--gold); border: 1.5px solid #fff; }
  .co-del:hover { color: #fff; background: #DC2626; border-color: #DC2626; transform: scale(1.06); }

  .co-cart-foot-links { display: flex; align-items: center; justify-content: flex-end; gap: 10px; flex-wrap: wrap; margin-top: 10px; }
  .co-clear { border: 0; background: transparent; color: var(--muted); font-size: 12.5px; font-weight: 700; cursor: pointer; text-decoration: underline; padding: 4px 0; }
  .co-clear:hover { color: #991B1B; }

  .co-sched { margin-top: 18px; padding-top: 18px; border-top: 1px dashed rgba(19, 98, 34, .18); }

  /* ---------- Ringkasan & Blok Hijau Gelap ---------- */
  .co-sum { display: grid; gap: 0; }
  .co-r { display: flex; justify-content: space-between; align-items: flex-start; gap: 14px; padding: 11px 0; border-bottom: 1px solid var(--line); font-size: 13.5px; }
  .co-r .nm { font-weight: 700; color: var(--ink); }
  .co-r .calc { display: block; margin-top: 2px; font-size: 12px; font-weight: 500; color: var(--muted); }
  .co-r .amt { font-weight: 800; white-space: nowrap; color: var(--g-ink); }
  .co-r .amt.free, .co-r .amt.disc { color: var(--g); }

  .co-total {
    position: relative; isolation: isolate; overflow: hidden;
    margin-top: 14px; padding: 18px 20px; border-radius: 20px;
    background:
      radial-gradient(85% 115% at 100% 0%, rgba(94, 163, 97, .55), transparent 65%),
      #0B4A19;
    color: #fff; display: flex; justify-content: space-between; align-items: center; gap: 12px;
    box-shadow: 0 20px 36px -20px rgba(11, 74, 25, .82);
  }
  .co-total::after {
    content: ""; position: absolute; right: -55px; bottom: -65px; width: 220px; height: 220px; z-index: -1;
    background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='220' height='220' viewBox='0 0 220 220' fill='none' stroke='white' stroke-opacity='.1'%3E%3Ccircle cx='110' cy='110' r='30'/%3E%3Ccircle cx='110' cy='110' r='55'/%3E%3Ccircle cx='110' cy='110' r='80'/%3E%3Ccircle cx='110' cy='110' r='105'/%3E%3C/svg%3E") center / contain no-repeat;
    pointer-events: none;
  }
  .co-total .nm { font-weight: 800; font-size: 14px; }
  .co-total small { display: block; font-weight: 500; font-size: 11.5px; opacity: .78; margin-top: 2px; }
  .co-total .amt { font-size: 27px; font-weight: 800; color: var(--gold); letter-spacing: -.02em; }

  .co-mini { margin: 0 0 12px; padding: 0; list-style: none; display: grid; gap: 6px; font-size: 12.5px; color: var(--muted); }
  .co-mini li { display: flex; justify-content: space-between; gap: 10px; }
  .co-mini li span:first-child { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
  .co-actions { display: grid; gap: 10px; margin-top: 16px; }

  /* ---------- Peta ---------- */
  .co-map-stage { position: relative; margin-top: 8px; border-radius: 20px; border: 1px solid var(--line); overflow: hidden; background: #EAEFE9; }
  .co-map { height: 270px; width: 100%; position: relative; z-index: 1; }
  .co-layers { position: absolute; top: 10px; right: 10px; z-index: 500; display: inline-flex; gap: 4px; padding: 4px; border-radius: 999px; background: rgba(255, 255, 255, .94); border: 1px solid var(--line); }
  .co-layer { border: 0; background: transparent; color: var(--ink); font-size: 11.5px; font-weight: 700; padding: 6px 12px; min-height: 30px; border-radius: 999px; cursor: pointer; transition: background .18s, color .18s; }
  .co-layer:hover { background: var(--tint); color: var(--g); }
  .co-layer.is-on { background: var(--g); color: #fff; }
  .co-km { display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px; margin-top: 10px; }
  .co-km > div { padding: 10px 12px; border-radius: 15px; background: var(--head); border: 1px solid var(--line); }
  .co-km small { display: block; font-size: 11.5px; font-weight: 700; color: var(--muted); margin-bottom: 2px; }
  .co-km b { font-size: 14px; font-weight: 800; color: var(--g-ink); }
  .co-km .free { background: var(--tint); border-color: rgba(19, 98, 34, .28); }
  .co-km .free b { color: var(--g); }

  /* ---------- Modal Detail Item ---------- */
  dialog.co-det-dlg {
    width: calc(100% - 32px); max-width: 450px; max-height: calc(100dvh - 32px);
    margin: auto; padding: 0; border: 0; border-radius: 28px;
    background: linear-gradient(180deg, #ECF6EE 0%, #FFFFFF 36%); color: var(--ink);
    box-shadow: 0 30px 70px rgba(0, 0, 0, .35);
    font-family: 'Plus Jakarta Sans', 'Poppins', sans-serif;
    overflow: hidden;
  }
  dialog.co-det-dlg[open] {
    display: flex; flex-direction: column;
    animation: coPop .4s cubic-bezier(.34, 1.45, .64, 1);
  }
  dialog.co-det-dlg::backdrop {
    background: rgba(7, 38, 13, .68);
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
  }

  .co-det-close {
    position: absolute; top: 12px; right: 12px; z-index: 4;
    width: 36px; height: 36px; border: 0; border-radius: 50%;
    background: #fff; color: var(--g); font-size: 14px; font-weight: 800;
    cursor: pointer; display: grid; place-items: center;
    box-shadow: 0 6px 16px rgba(0, 0, 0, .18);
    transition: background .25s, color .25s, transform .25s;
  }
  .co-det-close:hover { background: var(--g); color: #fff; transform: rotate(90deg); }

  .co-det-media {
    position: relative; width: 100%; aspect-ratio: 16 / 10; overflow: hidden; flex: none;
    background: linear-gradient(135deg, #EDF6EE, #DCEEDF);
  }
  .co-det-media img {
    position: absolute; inset: 0; z-index: 1; width: 100%; height: 100%; object-fit: cover;
    animation: coZoom .9s ease backwards;
  }
  .co-det-ph {
    position: absolute; inset: 0; display: flex; flex-direction: column; align-items: center; justify-content: center;
    gap: 6px; color: var(--g); font-size: 12.5px; font-weight: 700;
  }
  .co-det-badge {
    position: absolute; z-index: 2; padding: 6px 13px; border-radius: 999px;
    font-size: 11.5px; font-weight: 800; backdrop-filter: blur(8px);
  }
  .co-det-badge.cat { top: 12px; left: 12px; background: rgba(255, 255, 255, .92); color: var(--g); }
  .co-det-badge.kcal {
    right: 12px; bottom: 12px;
    background: linear-gradient(135deg, #F7BD53, #E59F24);
    color: #07260D;
    border: 1px solid rgba(255, 255, 255, .5);
    box-shadow: 0 8px 18px rgba(7, 38, 13, .28);
  }

  .co-det-body { padding: 20px 22px 22px; overflow-y: auto; flex: 1; min-height: 0; }
  .co-det-pills { display: flex; flex-wrap: wrap; gap: 7px; margin-bottom: 10px; }
  .co-det-pills span { padding: 5px 12px; border-radius: 999px; background: #EDF6EE; color: var(--g); font-size: 11.5px; font-weight: 700; }
  .co-det-pills span.warn { background: #FFF8E7; color: #8A5200; }

  .co-det-title { margin: 0 0 6px; font-size: 21px; font-weight: 800; line-height: 1.25; letter-spacing: -.02em; color: var(--g-ink); }
  .co-det-desc { margin: 0 0 16px; font-size: 13.5px; line-height: 1.65; color: var(--muted); }

  .co-det-sec-t {
    display: flex; align-items: center; justify-content: space-between; gap: 8px;
    margin: 0 0 10px; font-size: 14px; font-weight: 800; color: var(--g);
  }
  .co-det-sec-t small { padding: 3px 10px; border-radius: 999px; background: var(--gold); color: var(--g-ink); font-size: 11px; font-weight: 800; }

  .co-det-optlist { list-style: none; margin: 0 0 16px; padding: 0; display: grid; gap: 8px; }
  .co-det-optitem {
    display: flex; align-items: center; justify-content: space-between; gap: 12px;
    padding: 10px 14px; border-radius: 16px; border: 1px solid rgba(19, 98, 34, .1);
    background: var(--warm); color: var(--ink);
  }
  .co-det-optitem small { display: block; font-size: 11px; font-weight: 700; color: var(--muted); }
  .co-det-optitem b { display: block; font-size: 13.5px; font-weight: 800; color: var(--g-ink); }
  .co-det-optright { text-align: right; white-space: nowrap; font-size: 12.5px; font-weight: 800; color: var(--g); }
  .co-det-optright span { display: block; font-size: 11px; font-weight: 600; color: #8A5200; }

  .co-det-std {
    padding: 12px 14px; margin-bottom: 16px; border-radius: 16px;
    background: var(--warm); border: 1px dashed rgba(19, 98, 34, .22);
    font-size: 13px; font-weight: 600; color: var(--muted);
  }

  .co-det-pricebox {
    display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 8px;
    padding: 14px 18px; margin-bottom: 16px; border-radius: 18px;
    background: linear-gradient(120deg, #07260D, #17732A, #07260D);
    background-size: 220% 100%; animation: coSlide 8s ease infinite;
  }
  .co-det-pricebox .lbl { font-size: 12px; font-weight: 700; color: rgba(255, 255, 255, .85); }
  .co-det-pricebox .lbl small { display: block; font-size: 11px; font-weight: 500; color: rgba(255, 255, 255, .68); margin-top: 2px; }
  .co-det-pricebox b { font-size: 22px; font-weight: 800; color: var(--gold); }

  /* ---------- Dialog pilih menu & kustomisasi (selaras Dashboard) ---------- */
  dialog.co-dlg {
    border: 1px solid rgba(19, 98, 34, .16);
    padding: 0;
    width: calc(100% - 28px);
    max-width: 580px;
    max-height: calc(100dvh - 28px);
    border-radius: 28px;
    background: linear-gradient(180deg, #ECF6EE 0%, #F7FBF8 100%);
    color: var(--ink);
    box-shadow: 0 32px 72px -12px rgba(7, 38, 13, .45), 0 0 0 1px rgba(255, 255, 255, .4) inset;
    overflow: hidden;
  }
  dialog.co-dlg[open] {
    display: flex;
    flex-direction: column;
    animation: coPop .4s cubic-bezier(.34, 1.45, .64, 1);
  }
  dialog.co-dlg::backdrop {
    background: rgba(7, 38, 13, .72);
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
  }

  .co-dh {
    position: relative;
    isolation: isolate;
    overflow: hidden;
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 14px;
    padding: 22px 24px 20px;
    color: #FFFFFF;
    background:
      radial-gradient(90% 130% at 0% 0%, #1D7F30 0%, rgba(29, 127, 48, 0) 62%),
      #0B4A19;
    border-bottom: 1px solid rgba(255, 255, 255, .12);
    flex: none;
  }
  .co-dh::after {
    content: "";
    position: absolute;
    right: -65px;
    top: -65px;
    width: 240px;
    height: 240px;
    z-index: -1;
    background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='220' height='220' viewBox='0 0 220 220' fill='none' stroke='white' stroke-opacity='.1'%3E%3Ccircle cx='110' cy='110' r='30'/%3E%3Ccircle cx='110' cy='110' r='55'/%3E%3Ccircle cx='110' cy='110' r='80'/%3E%3Ccircle cx='110' cy='110' r='105'/%3E%3C/svg%3E") center / contain no-repeat;
    animation: coSpin 90s linear infinite;
    pointer-events: none;
  }
  .co-dh-top {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 7px;
    margin-bottom: 8px;
  }
  .co-dh .co-kind {
    background: var(--gold) !important;
    color: var(--g-ink) !important;
    font-size: 11px;
    font-weight: 800;
    padding: 4px 11px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, .2);
  }
  .co-dh-badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 4px 11px;
    border-radius: 999px;
    background: rgba(255, 255, 255, .13);
    border: 1px solid rgba(255, 255, 255, .18);
    color: rgba(255, 255, 255, .92);
    font-size: 11px;
    font-weight: 700;
  }
  .co-dh h2 {
    margin: 0 0 5px;
    font-size: 21px;
    font-weight: 800;
    letter-spacing: -.02em;
    color: #FFFFFF;
    line-height: 1.25;
  }
  .co-dh p {
    margin: 0;
    font-size: 13px;
    color: rgba(255, 255, 255, .82);
    line-height: 1.55;
  }
  .co-x {
    flex: none;
    width: 38px;
    height: 38px;
    border-radius: 50%;
    border: 1px solid rgba(255, 255, 255, .22);
    background: rgba(255, 255, 255, .14);
    color: #FFFFFF;
    font-size: 14px;
    font-weight: 800;
    cursor: pointer;
    display: grid;
    place-items: center;
    backdrop-filter: blur(4px);
    transition: background .2s, color .2s, transform .25s var(--spring);
  }
  .co-x:hover {
    background: var(--gold);
    border-color: var(--gold);
    color: var(--g-ink);
    transform: rotate(90deg);
  }

  .co-db {
    padding: 18px 22px 20px;
    overflow-y: auto;
    flex: 1;
    min-height: 0;
    display: flex;
    flex-direction: column;
    gap: 14px;
  }

  .co-grp {
    border: 1px solid rgba(19, 98, 34, .12);
    border-radius: 22px;
    background: #FFFFFF;
    margin: 0;
    padding: 16px 18px;
    min-width: 0;
    box-shadow: 0 1px 2px rgba(19, 98, 34, .04), 0 10px 22px -18px rgba(19, 98, 34, .32);
  }
  .co-grp legend {
    float: left;
    width: 100%;
    padding: 0 0 11px;
    margin: 0 0 12px;
    border-bottom: 1px dashed rgba(19, 98, 34, .16);
    font-size: 13.5px;
    font-weight: 800;
    color: var(--g-ink);
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
  }
  .co-grp legend::after {
    content: "Pilih 1";
    font-size: 11px;
    font-weight: 700;
    padding: 3px 9px;
    border-radius: 999px;
    background: var(--tint);
    color: var(--g);
  }
  .co-choices {
    clear: both;
    display: flex;
    flex-wrap: wrap;
    gap: 9px;
  }
  .co-ch { position: relative; cursor: pointer; }
  .co-ch input { position: absolute; opacity: 0; inset: 0; width: 100%; height: 100%; margin: 0; cursor: pointer; }
  .co-ch span {
    display: flex;
    flex-direction: column;
    min-height: 44px;
    justify-content: center;
    padding: 8px 15px;
    border-radius: 15px;
    border: 1.5px solid rgba(19, 98, 34, .13);
    background: var(--warm);
    color: var(--ink);
    font-size: 13px;
    font-weight: 700;
    transition: background .2s, border-color .2s, color .2s, transform .22s var(--spring), box-shadow .2s;
  }
  .co-ch span small { font-size: 11.5px; font-weight: 700; color: #8A5200; margin-top: 1px; }
  .co-ch:hover span {
    background: #FFFFFF;
    border-color: var(--g);
    transform: translateY(-2px);
    box-shadow: 0 8px 16px -10px rgba(19, 98, 34, .35);
  }
  .co-ch input:checked + span {
    background: linear-gradient(135deg, #1B8230, #0D4A19);
    border-color: transparent;
    color: #FFFFFF;
    box-shadow: 0 10px 20px -10px rgba(19, 98, 34, .6);
  }
  .co-ch input:checked + span small { color: var(--gold); }

  .co-plan-grid { clear: both; display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
  .co-plan-opt { position: relative; cursor: pointer; }
  .co-plan-opt input { position: absolute; opacity: 0; inset: 0; width: 100%; height: 100%; margin: 0; cursor: pointer; }
  .co-plan-opt span {
    display: flex;
    flex-direction: column;
    gap: 3px;
    padding: 12px 14px;
    border-radius: 16px;
    border: 1.5px solid rgba(19, 98, 34, .13);
    background: var(--warm);
    transition: background .2s, border-color .2s, transform .22s var(--spring), box-shadow .2s;
  }
  .co-plan-opt b { font-size: 13.5px; font-weight: 800; color: var(--g-ink); }
  .co-plan-opt small { font-size: 11.5px; font-weight: 600; color: var(--muted); line-height: 1.4; }
  .co-plan-opt:hover span { background: #FFFFFF; border-color: var(--g); transform: translateY(-2px); }
  .co-plan-opt input:checked + span {
    background: linear-gradient(135deg, #1B8230, #0D4A19);
    border-color: transparent;
    box-shadow: 0 10px 20px -10px rgba(19, 98, 34, .6);
  }
  .co-plan-opt input:checked + span b { color: #FFFFFF; }
  .co-plan-opt input:checked + span small { color: var(--gold); }

  .co-hari-box {
    padding: 15px 18px;
    border-radius: 22px;
    background: #FFFDF6;
    border: 1.5px solid rgba(247, 189, 83, .75);
    box-shadow: 0 10px 24px -18px rgba(138, 90, 7, .45);
  }
  .co-hari-top { display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap; }
  .co-hari-top .co-lbl { margin: 0; font-size: 13.5px; font-weight: 800; color: var(--g-ink); }
  .co-presets {
    display: flex;
    flex-wrap: wrap;
    gap: 7px;
    margin-top: 11px;
    padding-top: 10px;
    border-top: 1px dashed rgba(247, 189, 83, .6);
  }
  .co-preset {
    border: 1.5px solid rgba(19, 98, 34, .16);
    background: #FFFFFF;
    color: var(--ink);
    border-radius: 999px;
    padding: 5px 12px;
    font-size: 12px;
    font-weight: 800;
    cursor: pointer;
    transition: background .18s, color .18s, border-color .18s, transform .18s var(--spring);
  }
  .co-preset:hover { border-color: var(--g); color: var(--g); transform: translateY(-1px); }
  .co-preset.is-on { background: var(--g); border-color: var(--g); color: #FFFFFF; }

  .co-qrow {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 14px 18px;
    border-radius: 20px;
    background: #FFFFFF;
    border: 1px solid rgba(19, 98, 34, .12);
    box-shadow: 0 1px 2px rgba(19, 98, 34, .04);
  }
  .co-qrow .co-lbl { margin: 0; font-size: 13.5px; font-weight: 800; color: var(--g-ink); }

  .co-calc { display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; }
  .co-calc > div {
    padding: 13px 14px;
    border-radius: 18px;
    background: #FFFFFF;
    border: 1px solid rgba(19, 98, 34, .12);
    box-shadow: 0 1px 2px rgba(19, 98, 34, .04);
  }
  .co-calc > div.dark {
    position: relative;
    isolation: isolate;
    overflow: hidden;
    background:
      radial-gradient(85% 115% at 100% 0%, rgba(94, 163, 97, .55), transparent 65%),
      #0B4A19;
    border-color: transparent;
    color: #FFFFFF;
    box-shadow: 0 14px 28px -16px rgba(11, 74, 25, .85);
  }
  .co-calc > div.dark::after {
    content: "";
    position: absolute;
    right: -35px;
    bottom: -40px;
    width: 120px;
    height: 120px;
    z-index: -1;
    background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='220' height='220' viewBox='0 0 220 220' fill='none' stroke='white' stroke-opacity='.12'%3E%3Ccircle cx='110' cy='110' r='40'/%3E%3Ccircle cx='110' cy='110' r='75'/%3E%3Ccircle cx='110' cy='110' r='105'/%3E%3C/svg%3E") center / contain no-repeat;
    pointer-events: none;
  }
  .co-calc small { display: block; font-size: 11px; font-weight: 700; color: var(--muted); margin-bottom: 3px; }
  .co-calc .dark small { color: rgba(255, 255, 255, .78); }
  .co-calc b { display: block; font-size: 16.5px; font-weight: 800; color: var(--g-ink); }
  .co-calc .dark b { color: var(--gold); }
  .co-calc em { display: block; margin-top: 2px; font-style: normal; font-size: 11px; font-weight: 600; color: var(--muted); }
  .co-calc .dark em { color: rgba(255, 255, 255, .72); }

  .co-df {
    display: flex;
    gap: 10px;
    justify-content: flex-end;
    padding: 14px 22px 18px;
    background: #FFFFFF;
    border-top: 1px solid rgba(19, 98, 34, .12);
    flex: none;
  }
  .co-df .co-btn { min-height: 44px; }

  /* ---------- Responsif ---------- */
  @media (max-width: 960px) {
    .co-grid2 { grid-template-columns: 1fr; }
    .co-sticky { position: static; }
  }
  @media (max-width: 768px) {
    .fp.co-wrap { padding: 18px 14px 56px; }
    .co-card { padding: 18px; border-radius: 22px; }
    .co-line { grid-template-columns: 54px minmax(0, 1fr); }
    .co-thumb { width: 54px; border-radius: 13px; }
    .co-side { grid-column: 1 / -1; flex-direction: row; align-items: center; justify-content: space-between; padding-top: 10px; border-top: 1px dashed rgba(19, 98, 34, .14); }
    .co-qty-box { align-items: flex-start; }
    .co-btn, .co-tab { min-height: 44px; }
    .co-btn.sm { min-height: 36px; }
    .co-km, .co-plan-grid, .co-calc { grid-template-columns: 1fr; }
    .co-total .amt { font-size: 24px; }
    .co-df .co-btn { flex: 1; }
  }
  @media (prefers-reduced-motion: reduce) {
    .co-wrap *, .co-wrap *::before, .co-wrap *::after, dialog.co-det-dlg, dialog.co-dlg { animation: none !important; transition: none !important; }
    .co-wrap.co-js .co-reveal { opacity: 1 !important; transform: none !important; }
  }
</style>
@endpush

@section('content')
@include('partials.fp')

@php
  $user = auth()->user();
  $punyaTitik = $user ? $user->punyaTitikAlamat() : false;
  $besok = now()->addDay()->toDateString();
  $mulaiLangkah = ($errors->any() && ! $errors->hasAny(['keranjang', 'durasi_hari', 'tanggal_mulai'])) ? 2 : 1;

  $bukaId = (int) data_get($buka ?? null, 'id', 0);
  $bukaJenis = (string) data_get($buka ?? null, 'jenis', '');

  $resolveFotoUrl = function (string $jenis, int $id, $rawFoto = null): ?string {
    if (is_string($rawFoto)) {
      $trim = trim($rawFoto);
      if ($trim !== '' && ! str_starts_with($trim, 'data:')) {
        return $trim;
      }
    }
    if ($id > 0) {
      return route('gambar.tampil', [
        'tipe' => $jenis === 'paket' ? 'paket' : 'menu',
        'id'   => $id,
      ]);
    }
    return null;
  };

  $barisTampil = collect($baris ?? [])->map(function ($row) use ($resolveFotoUrl) {
    $arr = is_array($row) ? $row : (array) $row;
    $jenis = (string) ($arr['jenis'] ?? 'makanan');
    $refId = (int) ($arr['ref_id'] ?? $arr['paket_diet_id'] ?? $arr['item_id'] ?? $arr['paket_id'] ?? $arr['menu_id'] ?? 0);
    $arr['foto'] = $resolveFotoUrl($jenis, $refId, $arr['foto'] ?? null);
    return $arr;
  })->values();

  $katalogTampil = [
    'paket' => collect($katalog['paket'] ?? [])->map(function ($row) use ($resolveFotoUrl) {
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
        'foto'           => $resolveFotoUrl('paket', $id, $arr['foto'] ?? null),
      ];
    })->values(),
    'makanan' => [],
    'minuman' => [],
  ];

  if ($bukaId > 0 && in_array($bukaJenis, ['makanan', 'minuman'], true)) {
    $katalogTampil[$bukaJenis] = collect($katalog[$bukaJenis] ?? [])
      ->filter(fn ($row) => (int) data_get($row, 'id') === $bukaId)
      ->map(function ($row) use ($bukaJenis, $resolveFotoUrl) {
        $arr = is_array($row) ? $row : (array) $row;
        $id = (int) ($arr['id'] ?? 0);
        return [
          'jenis'     => $bukaJenis,
          'id'        => $id,
          'nama'      => $arr['nama'] ?? '',
          'deskripsi' => $arr['deskripsi'] ?? '',
          'isi'       => $arr['isi'] ?? null,
          'harga'     => (float) ($arr['harga'] ?? 0),
          'kalori'    => $arr['kalori'] ?? null,
          'foto'      => $resolveFotoUrl($bukaJenis, $id, $arr['foto'] ?? null),
        ];
      })->values();
  }
@endphp

<div class="fp co-wrap" id="coPage">
  <header class="co-head co-reveal">
    <div>
      <h1 class="fp-title">Pesanan Anda</h1>
    </div>
    <div class="co-head-r">
      <a href="#coCart" class="co-chip gold" id="coChipN"><span class="co-chip-dot" style="background:#D97706"></span> <span id="coChipTxt">0 item</span></a>
      <span class="co-chip"><x-fp-i name="wallet" :size="15" /> Bayar lunas 100%</span>
    </div>
  </header>

  @if($errors->any())
    <div class="co-err co-reveal" role="alert">
      @foreach($errors->all() as $e)<div>&bull; {{ $e }}</div>@endforeach
    </div>
  @endif

  <div class="co-stepper co-reveal" style="--i:1" role="tablist" aria-label="Langkah pemesanan">
    <button type="button" class="co-tab is-on" id="tabStep1" role="tab" aria-selected="true"><i>1</i> Keranjang</button>
    <button type="button" class="co-tab" id="tabStep2" role="tab" aria-selected="false"><i>2</i> Alamat &amp; bayar</button>
  </div>

  <form id="checkoutForm" method="POST" action="{{ route('checkout.store') }}" novalidate>
    @csrf
    <input type="hidden" id="durasi" name="durasi_hari" value="{{ old('durasi_hari', $durasiAwal) }}">
    <div id="itemMetaInputs"></div>

    {{-- ===== LANGKAH 1: keranjang fokus ===== --}}
    <div class="co-grid1 co-pane" id="stepPane1">
      <section class="co-card co-reveal" style="--i:2" id="coCart" aria-labelledby="coCartT">
        <div class="co-card-head">
          <h2 id="coCartT"><x-fp-i name="receipt" :size="19" /> Keranjang</h2>
          <a href="{{ route('katalog.index') }}" class="co-btn line sm">+ Tambah Menu dari Katalog</a>
        </div>

        <div class="co-empty" id="coEmpty" hidden>
          <x-fp-i name="inbox" :size="32" class="co-empty-ico" />
          <b>Keranjang masih kosong</b>
          <span>Pilih paket, makanan, atau minuman favorit Anda langsung di halaman Katalog lengkap dengan gambarnya.</span>
          <a href="{{ route('katalog.index') }}" class="co-btn shine"><x-fp-i name="utensils" :size="16" /> Jelajahi Katalog Menu</a>
        </div>

        <ul class="co-lines" id="coLines" data-no-detail></ul>

        <div class="co-cart-foot-links" id="coCartFootLinks" hidden>
          <button type="button" class="co-clear" id="coClear">Kosongkan keranjang</button>
        </div>

        <div class="co-sched">
          <div class="co-field">
            <label for="tanggal">Mulai antar</label>
            <input id="tanggal" class="co-in @error('tanggal_mulai') err @enderror" type="date" name="tanggal_mulai" min="{{ $besok }}" value="{{ old('tanggal_mulai', $besok) }}" required>
          </div>
          <p class="co-note" id="durNote" hidden></p>
          @error('tanggal_mulai')<p class="co-msg">{{ $message }}</p>@enderror
          @error('durasi_hari')<p class="co-msg">{{ $message }}</p>@enderror
        </div>

        <div class="co-sum" style="margin-top:14px">
          <div class="co-r"><div><span class="nm">Subtotal</span><span class="calc" id="c-calc">-</span></div><span class="amt" id="c-sub">Rp0</span></div>
        </div>
        <div class="co-actions">
          <button type="button" class="co-btn block shine" id="btnToStep2">Lanjut ke alamat &amp; bayar <x-fp-i name="arrow" :size="17" /></button>
        </div>
      </section>
    </div>

    {{-- ===== LANGKAH 2: alamat, promo, pembayaran ===== --}}
    <div class="co-grid2 co-pane" id="stepPane2" hidden>
      <div class="co-col">
        <section class="co-card" aria-labelledby="coAddrT">
          <h2 id="coAddrT"><x-fp-i name="pin" :size="19" /> Pengiriman</h2>

          <div class="co-field">
            <label for="no_wa">Nomor WhatsApp</label>
            <input id="no_wa" class="co-in @error('no_wa') err @enderror" type="tel" inputmode="numeric" name="no_wa" value="{{ old('no_wa', $user->no_wa) }}" placeholder="6281234567890" required>
            @error('no_wa')<p class="co-msg">{{ $message }}</p>@enderror
          </div>

          <div class="co-field">
            <label for="alamat_pengiriman">Alamat pengiriman</label>
            @if($punyaTitik)
              <div class="co-locked">
                <b><x-fp-i name="check" :size="14" /> Alamat terverifikasi</b>
                <div>{{ $user->alamat }}</div>
                <a href="{{ route('akun.edit') }}">Ubah alamat di Profil</a>
                <input type="hidden" name="alamat_pengiriman" id="alamat_pengiriman" value="{{ $user->alamat }}">
              </div>
            @else
              <textarea id="alamat_pengiriman" class="co-in @error('alamat_pengiriman') err @enderror" name="alamat_pengiriman" rows="3" placeholder="Contoh: Jl. KH. Moh. Kholil No. 12, Kemayoran, Bangkalan" required>{{ old('alamat_pengiriman', $user->alamat) }}</textarea>
              <p class="co-note">Lengkapi titik lokasi di <a href="{{ route('akun.edit') }}" style="color:var(--g);font-weight:700">Profil</a> agar alamat lebih akurat dan ongkir otomatis muncul.</p>
            @endif
            @error('alamat_pengiriman')<p class="co-msg">{{ $message }}</p>@enderror
          </div>

          <div class="co-field">
            <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;">
              <span class="co-lbl" style="margin:0">Lokasi pengantaran</span>
              @if(! $punyaTitik)<button type="button" class="co-btn line sm" id="btnCek">Tampilkan di peta</button>@endif
            </div>
            <div class="co-map-stage">
              <div class="co-layers" role="group" aria-label="Mode tampilan peta">
                <button type="button" class="co-layer is-on" data-co-layer="satelit">Satelit</button>
                <button type="button" class="co-layer" data-co-layer="jalan">Peta Jalan</button>
              </div>
              <div id="map" class="co-map" role="img" aria-label="Peta lokasi pengantaran"></div>
            </div>
            <div class="co-km" aria-live="polite">
              <div><small>Jarak dari dapur</small><b id="o-jarak">-</b></div>
              <div id="o-box"><small>Ongkir / pengiriman</small><b id="o-ongkir">-</b></div>
              <div><small>Aturan</small><b style="font-size:12px;line-height:1.4">Gratis &le; {{ config('fitmeal.gratis_km', 5) }} km<br>Rp{{ number_format(config('fitmeal.tarif_per_km', 2000), 0, ',', '.') }}/km di atasnya</b></div>
            </div>
            <p id="pinNote" class="co-note">
              @if($punyaTitik) Menghitung ongkir berdasarkan titik profil... @else Ketik alamat lengkap, lokasi di peta dan ongkir muncul otomatis. @endif
            </p>
          </div>

          <div class="co-field">
            <label for="catatan">Catatan diet &amp; untuk dapur <span class="hint">(opsional)</span></label>
            <input id="catatan" class="co-in" type="text" name="catatan" value="{{ old('catatan') }}" maxlength="500" placeholder="Contoh: alergi udang, titip satpam">
          </div>
        </section>
      </div>

      <div class="co-col co-sticky">
        <section class="co-card co-spot" aria-labelledby="coPromoT">
          <h2 id="coPromoT"><x-fp-i name="tag" :size="19" /> Kode promo</h2>
          <input id="kode" class="co-in" type="text" name="kode_promo" value="{{ old('kode_promo') }}" maxlength="50" autocomplete="off" placeholder="Masukkan kode promo (jika ada)" style="text-transform:uppercase">
          <p id="promo-info" class="co-note">Diskon otomatis yang aktif akan dipakai.</p>
          @error('kode_promo')<p class="co-msg">{{ $message }}</p>@enderror
        </section>

        <section class="co-card co-spot" aria-labelledby="coSumT">
          <h2 id="coSumT"><x-fp-i name="wallet" :size="19" /> Ringkasan pembayaran</h2>
          <ul class="co-mini" id="sumItems"></ul>
          <div class="co-sum">
            <div class="co-r"><div><span class="nm">Paket</span><span class="calc" id="s-paket-calc">-</span></div><span class="amt" id="s-paket">Rp0</span></div>
            <div class="co-r" id="row-satuan"><div><span class="nm">Makanan &amp; minuman</span><span class="calc" id="s-satuan-calc">Dihitung satuan</span></div><span class="amt" id="s-satuan">Rp0</span></div>
            <div class="co-r"><div><span class="nm">Ongkos kirim</span><span class="calc" id="s-ongkir-calc">Isi alamat untuk menghitung</span></div><span class="amt" id="s-ongkir">-</span></div>
            <div class="co-r" id="row-diskon" hidden><div><span class="nm">Diskon</span><span class="calc" id="s-diskon-calc"></span></div><span class="amt disc" id="s-diskon">-</span></div>
          </div>
          <div class="co-total">
            <div class="nm">Total bayar lunas<small>Lunas 100%, tanpa DP atau COD</small></div>
            <span class="amt" id="s-total">Rp0</span>
          </div>
          <div class="co-actions">
            <button type="submit" class="co-btn block shine" id="btnBayar">Bayar lunas sekarang</button>
            <button type="button" class="co-btn line block" id="btnToStep1"><x-fp-i name="back" :size="16" /> Kembali ke keranjang</button>
          </div>
        </section>
      </div>
    </div>
  </form>

  {{-- Modal detail item & kustomisasi --}}
  <dialog class="co-det-dlg" id="coDetailDlg" aria-labelledby="dtName">
    <button type="button" class="co-det-close" id="dtClose" aria-label="Tutup">✕</button>

    <div class="co-det-media">
      <div class="co-det-ph">
        <x-fp-i name="utensils" :size="38" />
        <span id="dtPhLabel">Menu FitMeal</span>
      </div>
      <img id="dtImg" src="" alt="" hidden onerror="this.hidden=true">
      <span class="co-det-badge cat" id="dtKind"></span>
      <span class="co-det-badge kcal" id="dtKcalBadge" hidden></span>
    </div>

    <div class="co-det-body">
      <div class="co-det-pills" id="dtPills"></div>
      <h2 class="co-det-title" id="dtName"></h2>
      <p class="co-det-desc" id="dtDesc"></p>

      <h3 class="co-det-sec-t">
        <span>Kustomisasi pilihan</span>
        <small id="dtCustomCount">Standar</small>
      </h3>
      <div id="dtCustomWrap"></div>

      <div class="co-det-pricebox">
        <div class="lbl">
          <span id="dtPriceLabel">Total item ini</span>
          <small id="dtPriceCalc"></small>
        </div>
        <b id="dtPriceVal">Rp0</b>
      </div>

      <button type="button" class="co-btn block" id="dtOk">Tutup</button>
    </div>
  </dialog>

  {{-- Dialog pilih & edit custom menu paket --}}
  <dialog class="co-dlg" id="coDlg" aria-labelledby="dName">
    <div class="co-dh">
      <div style="min-width:0;flex:1">
        <div class="co-dh-top">
          <span class="co-kind" id="dKind"></span>
          <span class="co-dh-badge" id="dModeBadge">Kustomisasi Nutrisi &amp; Porsi</span>
        </div>
        <h2 id="dName"></h2>
        <p id="dDesc"></p>
      </div>
      <button type="button" class="co-x" id="dClose" aria-label="Tutup">✕</button>
    </div>
    <div class="co-db">
      <div id="dGroups"></div>

      <fieldset class="co-grp" id="dPlanGrp" hidden>
        <legend>Tipe pemesanan</legend>
        <div class="co-plan-grid">
          <label class="co-plan-opt">
            <input type="radio" name="dlg-plan" value="porsian" checked>
            <span>
              <b>Porsian</b>
              <small>Sekali antar (hari pertama)</small>
            </span>
          </label>
          <label class="co-plan-opt">
            <input type="radio" name="dlg-plan" value="harian">
            <span>
              <b>Harian</b>
              <small>Diantar tiap hari sesuai durasi</small>
            </span>
          </label>
        </div>
      </fieldset>

      <div class="co-hari-box" id="dHariBox" hidden>
        <div class="co-hari-top">
          <span class="co-lbl" id="dHariLbl">Durasi langganan (hari)</span>
          <div class="co-qty sm" role="group" aria-labelledby="dHariLbl">
            <button type="button" id="dHariMinus" aria-label="Kurangi hari">&minus;</button>
            <output id="dHariOut" aria-live="polite">7 hr</output>
            <button type="button" id="dHariPlus" aria-label="Tambah hari">+</button>
          </div>
        </div>
        <div class="co-presets" id="dHariPresets"></div>
      </div>

      <div class="co-qrow">
        <span class="co-lbl" id="dQtyLbl">Jumlah porsi</span>
        <div class="co-qty" role="group" aria-labelledby="dQtyLbl">
          <button type="button" id="dMinus" aria-label="Kurangi porsi">&minus;</button>
          <output id="dQty" aria-live="polite">1</output>
          <button type="button" id="dPlus" aria-label="Tambah porsi">+</button>
        </div>
      </div>

      <div class="co-calc" aria-live="polite">
        <div><small>Kalori per porsi</small><b id="dKkal">-</b><em id="dKkalTot"></em></div>
        <div><small id="dHargaLbl">Harga per porsi</small><b id="dHarga">-</b><em id="dHargaEm"></em></div>
        <div class="dark"><small>Total</small><b id="dTotal">-</b><em id="dTotalEm"></em></div>
      </div>
      <p class="co-msg" id="dErr" role="alert" hidden></p>
    </div>
    <div class="co-df">
      <button type="button" class="co-btn line" id="dCancel">Batal</button>
      <button type="button" class="co-btn shine" id="dAdd">Tambah ke keranjang</button>
    </div>
  </dialog>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
(function () {
  'use strict';

  var wrap = document.getElementById('coPage');
  var C = {
    storeUrl: @json(route('keranjang.store')),
    cartUrl: @json(url('/keranjang')),
    katalogUrl: @json(route('katalog.index')),
    promoUrl: @json(route('promo.cek')),
    ongkirUrl: @json(route('ongkir.hitung')),
    gambarPaketUrl: @json(route('gambar.tampil', ['tipe' => 'paket', 'id' => 999999])),
    gambarMenuUrl: @json(route('gambar.tampil', ['tipe' => 'menu', 'id' => 999999])),
    katalog: @json($katalogTampil),
    opsi: @json($opsi),
    kelMinuman: @json($kelompokMinuman),
    items: @json($barisTampil),
    maksQty: @json($maksQty ?? 20),
    maksHari: @json($maksHari ?? 30),
    durasiAwal: @json($durasiAwal ?? 1),
    buka: @json($buka ?? null),
    dapur: [{{ (float) config('fitmeal.dapur_lat', -7.2575) }}, {{ (float) config('fitmeal.dapur_lng', 112.7521) }}],
    gratisM: {{ (float) config('fitmeal.gratis_km', 5) * 1000 }},
    punyaTitik: @json((bool) $punyaTitik)
  };

  var csrf = (document.querySelector('meta[name="csrf-token"]') || {}).content || '';
  var reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var el = function (id) { return document.getElementById(id); };
  var rp = function (n) { return 'Rp' + Math.round(Number(n) || 0).toLocaleString('id-ID'); };
  var kkal = function (n) { return n == null ? '-' : Math.round(Number(n) || 0).toLocaleString('id-ID') + ' kkal'; };
  var sgn = function (n, f) { n = Number(n) || 0; return (n > 0 ? '+' : (n < 0 ? '\u2212' : '')) + f(Math.abs(n)); };
  var esc = function (s) { return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]; }); };
  var JENIS = { paket: 'Paket', makanan: 'Makanan', minuman: 'Minuman' };
  var ICO_UTENSILS = '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 2v7c0 1.1.9 2 2 2h4a2 2 0 0 0 2-2V2M7 2v20M21 15V2a5 5 0 0 0-5 5v6c0 1.1.9 2 2 2h3Zm0 0v7"/></svg>';
  var ICO_EYE = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>';
  var ICO_EDIT = '<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 1 1 3 3L7 19l-4 1 1-4Z"/></svg>';
  var ICO_DEL = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13M10 11v6M14 11v6"/></svg>';

  var STORAGE_KEY = 'fitmeal_cart_item_plans_v1';
  function loadPlanStore() {
    try { return JSON.parse(localStorage.getItem(STORAGE_KEY) || '{}') || {}; } catch (e) { return {}; }
  }
  function savePlanStore(mapData) {
    try { localStorage.setItem(STORAGE_KEY, JSON.stringify(mapData)); } catch (e) {}
  }
  function itemSig(i) {
    var ops = (i.opsi || []).map(function (o) { return o.id || o.nama; }).sort().join(',');
    return (i.jenis || 'makanan') + '|' + (i.nama || '') + '|' + ops;
  }
  function clampHari(val, minVal) {
    var mn = minVal || 1;
    var n = parseInt(val, 10);
    if (isNaN(n) || n < mn) n = mn;
    if (n > C.maksHari) n = C.maksHari;
    return n;
  }
  function itemRefId(i) {
    return parseInt(i.ref_id || i.paket_diet_id || i.item_id || i.paket_id || i.menu_id || 0, 10) || 0;
  }
  function resolveFotoItem(i) {
    if (i.foto && String(i.foto).indexOf('data:') !== 0) {
      return i.foto;
    }
    var rid = itemRefId(i);
    if (rid > 0) {
      return (i.jenis === 'paket' ? C.gambarPaketUrl : C.gambarMenuUrl).replace('999999', String(rid));
    }
    return '';
  }
  function katalogItemBy(jenis, nama, id) {
    var list = (C.katalog && C.katalog[jenis]) || [];
    if (id != null && Number(id) > 0) {
      var byId = list.filter(function (x) { return Number(x.id) === Number(id); })[0];
      if (byId) return byId;
    }
    return list.filter(function (x) { return x.nama === nama; })[0] || null;
  }
  function isItemTersedia(i) {
    return i.tersedia !== false && i.tersedia !== 0 && i.tersedia !== '0';
  }
  function itemHargaSatuan(i) {
    var raw = i.harga_satuan != null ? i.harga_satuan : (i.harga != null ? i.harga : 0);
    var h = parseFloat(raw);
    return isNaN(h) ? 0 : h;
  }
  function hydrateItems(rawList) {
    var store = loadPlanStore();
    var nextStore = {};
    var hydrated = (rawList || []).map(function (raw) {
      var i = Object.assign({}, raw);
      i.jenis = JENIS[i.jenis] ? i.jenis : 'makanan';
      i.qty = Math.max(1, parseInt(i.qty || i.jumlah || 1, 10) || 1);
      i.tersedia = isItemTersedia(i);
      i.harga_satuan = itemHargaSatuan(i);
      i.foto = resolveFotoItem(i);

      var idKey = 'id:' + i.id;
      var sigKey = 'sig:' + itemSig(i);
      var saved = store[idKey] || store[sigKey] || null;
      var isPaket = i.jenis === 'paket';
      var srvHari = parseInt(i.hari || i.durasi_hari || 0, 10);
      var srvMode = i.mode || i.tipe_pesan || '';

      var mode, h;
      if (isPaket) {
        mode = 'harian';
        var kat = katalogItemBy('paket', i.nama, itemRefId(i) || i.id);
        var defH = (kat && kat.durasi_default) || C.durasiAwal || 7;
        h = srvHari > 0 ? clampHari(srvHari, 1) : (saved && saved.hari ? clampHari(saved.hari, 1) : clampHari(defH, 1));
      } else {
        if (srvMode === 'harian' || (srvHari > 1)) {
          mode = 'harian';
          h = clampHari(srvHari > 1 ? srvHari : 3, 2);
        } else if (saved && saved.mode === 'harian') {
          mode = 'harian';
          h = clampHari(saved.hari || 3, 2);
        } else {
          mode = 'porsian';
          h = 1;
        }
      }

      i.mode = mode;
      i.hari = h;
      nextStore[idKey] = { mode: mode, hari: h };
      nextStore[sigKey] = { mode: mode, hari: h };
      return i;
    });
    savePlanStore(nextStore);
    return hydrated;
  }
  function persistAllItems() {
    var store = {};
    items.forEach(function (i) {
      store['id:' + i.id] = { mode: i.mode, hari: i.hari };
      store['sig:' + itemSig(i)] = { mode: i.mode, hari: i.hari };
    });
    savePlanStore(store);
  }

  var items = hydrateItems(C.items || []);
  var perKirim = null, jarakKm = null, potongan = 0, namaPromo = '', promoTimer = null;
  var step = 1, busy = false, map = null;
  var initialAlamat = (el('alamat_pengiriman') && el('alamat_pengiriman').value ? el('alamat_pengiriman').value : '').trim();

  function api(method, url, body) {
    return fetch(url, {
      method: method,
      headers: { 'Accept': 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf, 'X-Requested-With': 'XMLHttpRequest' },
      body: body ? JSON.stringify(body) : undefined
    }).then(function (r) {
      return r.json().catch(function () { return {}; }).then(function (d) { return { ok: r.ok, status: r.status, d: d }; });
    });
  }
  function pesanError(d) {
    if (d && d.errors) { var k = Object.keys(d.errors)[0]; if (k) return d.errors[k][0]; }
    return (d && d.message) || 'Terjadi kesalahan. Coba lagi.';
  }
  function toast(msg, icon) { if (window.FitMealSwal) window.FitMealSwal.toast(msg, icon || 'success'); }

  function setAmt(node, to) {
    if (!node) return;
    to = Number(to) || 0;
    var from = parseFloat(node.dataset.v || '0');
    if (isNaN(from)) from = 0;
    node.dataset.v = to;
    cancelAnimationFrame(node._raf || 0);
    if (reduced || from === to) { node.textContent = rp(to); return; }
    var t0 = performance.now();
    (function f(t) {
      var p = Math.min(1, (t - t0) / 600), e = 1 - Math.pow(1 - p, 3);
      node.textContent = rp(from + (to - from) * e);
      if (p < 1) node._raf = requestAnimationFrame(f); else node.textContent = rp(to);
    })(t0);
  }

  if (!reduced && window.matchMedia && window.matchMedia('(hover: hover)').matches) {
    wrap.querySelectorAll('.co-spot').forEach(function (card) {
      card.addEventListener('pointermove', function (e) {
        var r = card.getBoundingClientRect();
        card.style.setProperty('--mx', (e.clientX - r.left) + 'px');
        card.style.setProperty('--my', (e.clientY - r.top) + 'px');
      });
    });
  }

  function maxHariAntar() {
    var aktif = items.filter(function (i) { return i.tersedia; });
    if (!aktif.length) return 1;
    return aktif.reduce(function (mx, i) {
      var h = i.mode === 'harian' ? clampHari(i.hari, 1) : 1;
      return Math.max(mx, h);
    }, 1);
  }
  function pengali(i) {
    var h = i.mode === 'harian' ? clampHari(i.hari, 1) : 1;
    return (parseInt(i.qty, 10) || 1) * h;
  }
  function totals() {
    var maxH = maxHariAntar(), paket = 0, satuan = 0, nPaket = 0, nSatuan = 0, nHarianSatuan = 0;
    items.forEach(function (i) {
      if (!i.tersedia) return;
      var s = i.harga_satuan * pengali(i);
      if (i.jenis === 'paket') {
        paket += s;
        nPaket += i.qty;
      } else {
        satuan += s;
        nSatuan += i.qty;
        if (i.mode === 'harian') nHarianSatuan++;
      }
    });
    return { h: maxH, paket: paket, satuan: satuan, nPaket: nPaket, nSatuan: nSatuan, nHarianSatuan: nHarianSatuan, sub: paket + satuan };
  }

  var io = null;
  function observe(root) {
    var list = (root || document).querySelectorAll('.co-reveal:not(.is-in)');
    if (!('IntersectionObserver' in window) || reduced) { list.forEach(function (n) { n.classList.add('is-in'); }); return; }
    if (!io) io = new IntersectionObserver(function (es) {
      es.forEach(function (e) { if (e.isIntersecting) { e.target.classList.add('is-in'); io.unobserve(e.target); } });
    }, { threshold: .08 });
    list.forEach(function (n) { io.observe(n); });
  }

  function setStep(s, noScroll) {
    step = s === 2 ? 2 : 1;
    wrap.classList.toggle('is-step2', step === 2);
    el('stepPane1').hidden = step !== 1;
    el('stepPane2').hidden = step !== 2;
    ['1', '2'].forEach(function (n) {
      var t = el('tabStep' + n), on = String(step) === n;
      t.classList.toggle('is-on', on); t.setAttribute('aria-selected', on ? 'true' : 'false');
    });
    if (!noScroll) window.scrollTo({ top: 0, behavior: reduced ? 'auto' : 'smooth' });
    if (step === 2) {
      if (map) setTimeout(function () { map.invalidateSize(); }, 180);
      var curAddr = (el('alamat_pengiriman') && el('alamat_pengiriman').value ? el('alamat_pengiriman').value : '').trim();
      if (C.punyaTitik || curAddr.length >= 10) cariLokasi();
    }
    observe(step === 1 ? el('stepPane1') : el('stepPane2'));
  }
  function bolehLanjut(tampilkanPesan) {
    var msg = null;
    if (!items.length) msg = 'Keranjang masih kosong. Pilih minimal satu menu di Katalog.';
    else if (items.some(function (i) { return !i.tersedia; })) msg = 'Ada item yang sudah tidak tersedia. Hapus item bertanda merah dulu.';
    if (msg && tampilkanPesan && window.FitMealSwal) window.FitMealSwal.alert({ title: 'Keranjang belum siap', text: msg, icon: 'warning' });
    return !msg;
  }
  el('tabStep1').addEventListener('click', function () { setStep(1); });
  el('tabStep2').addEventListener('click', function () { if (bolehLanjut(true)) setStep(2); });
  el('btnToStep1').addEventListener('click', function () { setStep(1); });
  el('btnToStep2').addEventListener('click', function () { if (bolehLanjut(true)) setStep(2); });

  var dtDlg = el('coDetailDlg');
  function bukaDetailItem(it) {
    if (!it) return;
    var isPaket = it.jenis === 'paket';
    var isHarian = isPaket || it.mode === 'harian';
    var h = isHarian ? clampHari(it.hari, 1) : 1;
    var kat = katalogItemBy(it.jenis, it.nama, itemRefId(it));
    var opsiList = it.opsi || [];

    var jenisLabel = JENIS[it.jenis] || 'Menu';
    el('dtKind').textContent = jenisLabel;
    el('dtPhLabel').textContent = jenisLabel;

    var fotoUrl = (kat && kat.foto) || it.foto || '';
    var img = el('dtImg');
    if (fotoUrl) {
      img.onerror = function () { this.hidden = true; this.removeAttribute('src'); };
      img.src = fotoUrl;
      img.alt = it.nama;
      img.hidden = false;
    } else {
      img.hidden = true;
      img.removeAttribute('src');
    }

    var kBadge = el('dtKcalBadge');
    if (it.kalori_satuan != null) {
      kBadge.textContent = kkal(it.kalori_satuan) + (isHarian ? ' / hari' : ' / porsi');
      kBadge.hidden = false;
    } else {
      kBadge.hidden = true;
    }

    var pillsHtml = '<span>' + (isHarian ? ('Harian · ' + h + ' hari') : 'Porsian · 1× antar') + '</span>';
    pillsHtml += '<span class="warn">' + (isHarian ? (it.qty + ' porsi/hari') : (it.qty + ' porsi')) + '</span>';
    if (opsiList.length) {
      pillsHtml += '<span>' + opsiList.length + ' kustomisasi</span>';
    }
    el('dtPills').innerHTML = pillsHtml;

    el('dtName').textContent = it.nama;
    var descText = (kat && (kat.isi || kat.deskripsi)) || it.isi || it.deskripsi || 'Menu sehat yang diracik segar dengan takaran nutrisi terukur.';
    el('dtDesc').textContent = descText;

    var countBadge = el('dtCustomCount');
    var customWrap = el('dtCustomWrap');
    if (opsiList.length) {
      countBadge.textContent = opsiList.length + ' pilihan';
      customWrap.innerHTML = '<ul class="co-det-optlist">' + opsiList.map(function (o) {
        var extraH = parseFloat(o.tambahan_harga || 0);
        var extraK = parseInt(o.tambahan_kalori || 0, 10);
        return '<li class="co-det-optitem">' +
          '<div><small>' + esc(o.kelompok || 'Kustomisasi') + '</small><b>' + esc(o.nama) + '</b></div>' +
          '<div class="co-det-optright">' +
            (extraH > 0 ? '+' + rp(extraH) : 'Standar') +
            (extraK !== 0 ? '<span>' + sgn(extraK, function (n) { return n + ' kkal'; }) + '</span>' : '') +
          '</div>' +
        '</li>';
      }).join('') + '</ul>';
    } else {
      countBadge.textContent = 'Standar';
      customWrap.innerHTML = '<div class="co-det-std">Racikan standar dapur tanpa kustomisasi tambahan.</div>';
    }

    var subtotalItem = it.tersedia ? it.harga_satuan * pengali(it) : 0;
    el('dtPriceLabel').textContent = 'Total item (' + (isHarian ? (it.qty + ' porsi × ' + h + ' hari') : (it.qty + ' porsi')) + ')';
    el('dtPriceCalc').textContent = rp(it.harga_satuan) + (isHarian ? ' / hari' : ' / porsi');
    el('dtPriceVal').textContent = rp(subtotalItem);

    document.documentElement.style.overflow = 'hidden';
    if (dtDlg.showModal) dtDlg.showModal(); else dtDlg.setAttribute('open', '');
  }
  function tutupDetailItem() {
    if (dtDlg.close) dtDlg.close(); else dtDlg.removeAttribute('open');
    document.documentElement.style.overflow = '';
  }
  el('dtClose').addEventListener('click', tutupDetailItem);
  el('dtOk').addEventListener('click', tutupDetailItem);
  dtDlg.addEventListener('click', function (e) { if (e.target === dtDlg) tutupDetailItem(); });
  dtDlg.addEventListener('close', function () { document.documentElement.style.overflow = ''; });

  var dlg = el('coDlg'), D = null;

  function kelompokUntuk(jenis) {
    var seen = {}, out = [];
    (C.opsi || []).forEach(function (o) {
      if (jenis === 'minuman' && (C.kelMinuman || []).indexOf(o.kelompok) < 0) return;
      if (!seen[o.kelompok]) { seen[o.kelompok] = 1; out.push(o.kelompok); }
    });
    return out;
  }

  function renderHariPresets() {
    if (!D) return;
    var box = el('dHariPresets');
    var candidates = D.it.jenis === 'paket' ? [3, 5, 7, 14, 30] : [2, 3, 5, 7, 14];
    var list = candidates.filter(function (v) { return v <= C.maksHari; });
    if (!list.length) list = [1];
    box.innerHTML = list.map(function (v) {
      return '<button type="button" class="co-preset' + (D.hari === v ? ' is-on' : '') + '" data-preset-hari="' + v + '">' + v + ' hari</button>';
    }).join('');
  }

  function syncDialogPlanUI() {
    if (!D) return;
    var isPaket = D.it.jenis === 'paket';
    var isHarian = isPaket || D.mode === 'harian';
    var minHari = isPaket ? 1 : 2;

    el('dPlanGrp').hidden = isPaket;
    el('dHariBox').hidden = !isHarian;

    if (isHarian) {
      D.hari = clampHari(D.hari, minHari);
      el('dHariLbl').textContent = isPaket ? 'Durasi paket ini (hari)' : 'Jumlah hari langganan';
      el('dHariOut').textContent = D.hari + ' hr';
      el('dHariMinus').disabled = D.hari <= minHari;
      el('dHariPlus').disabled = D.hari >= C.maksHari;
      renderHariPresets();
    } else {
      D.hari = 1;
    }

    el('dQtyLbl').textContent = isHarian ? 'Porsi per hari' : 'Jumlah porsi';
  }

  function bukaDialog(jenis, id, existingCartItem) {
    var it = katalogItemBy(jenis, existingCartItem ? existingCartItem.nama : null, id);
    if (!it && existingCartItem) {
      it = {
        jenis: jenis,
        id: id,
        nama: existingCartItem.nama,
        deskripsi: existingCartItem.deskripsi || '',
        isi: existingCartItem.isi || '',
        harga: parseFloat(existingCartItem.harga_satuan || 0),
        kalori: existingCartItem.kalori_satuan != null ? existingCartItem.kalori_satuan : null,
        durasi_default: existingCartItem.hari || C.durasiAwal || 7
      };
    }
    if (!it) return;

    var isPaket = jenis === 'paket';
    var editId = (isPaket && existingCartItem) ? existingCartItem.id : null;
    var initQty = existingCartItem ? Math.max(1, Math.min(C.maksQty, parseInt(existingCartItem.qty, 10) || 1)) : 1;
    var initMode = isPaket ? 'harian' : (existingCartItem ? (existingCartItem.mode || 'porsian') : 'porsian');
    var initHari = isPaket
      ? clampHari((existingCartItem && existingCartItem.hari) || it.durasi_default || C.durasiAwal || 7, 1)
      : (initMode === 'harian' ? clampHari((existingCartItem && existingCartItem.hari) || 5, 2) : 1);

    D = {
      it: it,
      editId: editId,
      qty: initQty,
      mode: initMode,
      hari: initHari
    };

    el('dKind').textContent = JENIS[jenis];
    el('dKind').className = 'co-kind k-' + jenis;
    el('dModeBadge').textContent = editId ? 'Edit Custom Paket' : 'Kustomisasi Nutrisi & Porsi';
    el('dAdd').textContent = editId ? 'Simpan perubahan' : 'Tambah ke keranjang';
    el('dName').textContent = it.nama;
    el('dDesc').textContent = it.isi || it.deskripsi || '';
    el('dErr').hidden = true;
    el('dQty').textContent = String(D.qty);

    dlg.querySelectorAll('input[name="dlg-plan"]').forEach(function (r) {
      r.checked = r.value === D.mode;
    });

    var selectedIds = {};
    var selectedNames = {};
    if (existingCartItem && Array.isArray(existingCartItem.opsi)) {
      existingCartItem.opsi.forEach(function (o) {
        if (o.id != null) selectedIds[String(o.id)] = 1;
        if (o.kelompok && o.nama) selectedNames[o.kelompok] = o.nama;
      });
    }

    var html = kelompokUntuk(jenis).map(function (k, gi) {
      var name = 'dlg-' + gi;
      var list = (C.opsi || []).filter(function (o) { return o.kelompok === k; });
      var hasMatch = list.some(function (o) {
        return selectedIds[String(o.id)] || (selectedNames[k] && selectedNames[k] === o.nama);
      });

      return '<fieldset class="co-grp"><legend>' + esc(k) + '</legend><div class="co-choices">' +
        '<label class="co-ch"><input type="radio" name="' + name + '" value="" data-h="0" data-k="0"' + (!hasMatch ? ' checked' : '') + '><span>Standar</span></label>' +
        list.map(function (o) {
          var isChecked = Boolean(selectedIds[String(o.id)] || (selectedNames[k] && selectedNames[k] === o.nama));
          var info = [];
          if (o.tambahan_harga > 0) info.push('+' + rp(o.tambahan_harga));
          if (o.tambahan_kalori !== 0) info.push(sgn(o.tambahan_kalori, function (n) { return n + ' kkal'; }));
          return '<label class="co-ch"><input type="radio" name="' + name + '" value="' + o.id + '" data-h="' + o.tambahan_harga + '" data-k="' + o.tambahan_kalori + '"' + (isChecked ? ' checked' : '') + '>' +
            '<span>' + esc(o.nama) + (info.length ? '<small>' + info.join(' · ') + '</small>' : '') + '</span></label>';
        }).join('') + '</div></fieldset>';
    }).join('');
    el('dGroups').innerHTML = html;

    syncDialogPlanUI();
    hitungDialog();
    document.documentElement.style.overflow = 'hidden';
    if (dlg.showModal) dlg.showModal(); else dlg.setAttribute('open', '');
  }
  function tutupDialog() {
    if (dlg.close) dlg.close(); else dlg.removeAttribute('open');
    document.documentElement.style.overflow = '';
    D = null;
  }
  function pilihanDialog() {
    var ids = [], h = 0, k = 0;
    dlg.querySelectorAll('#dGroups input[type=radio]:checked').forEach(function (r) {
      if (r.value) { ids.push(parseInt(r.value, 10)); h += parseFloat(r.dataset.h || '0'); k += parseInt(r.dataset.k || '0', 10); }
    });
    return { ids: ids, h: h, k: k };
  }
  function hitungDialog() {
    if (!D) return;
    var it = D.it, p = pilihanDialog();
    var isHarian = it.jenis === 'paket' || D.mode === 'harian';
    var harga = (parseFloat(it.harga) || 0) + p.h;
    var kal = (it.kalori == null && !p.ids.length) ? null : Math.max(0, (Number(it.kalori) || 0) + p.k);
    var h = isHarian ? D.hari : 1, qty = D.qty;

    el('dKkal').textContent = kkal(kal);
    el('dKkalTot').textContent = (qty > 1 && kal != null) ? (qty + ' porsi = ' + kkal(kal * qty) + (isHarian ? ' / hari' : '')) : (isHarian ? 'per hari' : '');
    el('dHargaLbl').textContent = isHarian ? 'Harga per hari' : 'Harga per porsi';
    el('dHarga').textContent = rp(harga);
    el('dHargaEm').textContent = p.h > 0 ? 'termasuk tambahan ' + rp(p.h) : 'harga standar';
    var total = harga * qty * h;
    el('dTotal').textContent = rp(total);
    el('dTotalEm').textContent = isHarian ? qty + ' porsi × ' + h + ' hari' : qty + ' porsi (sekali antar)';
    el('dMinus').disabled = qty <= 1;
    el('dPlus').disabled = qty >= C.maksQty;
  }

  dlg.addEventListener('change', function (e) {
    if (!D) return;
    if (e.target && e.target.name === 'dlg-plan') {
      D.mode = e.target.value === 'harian' ? 'harian' : 'porsian';
      D.hari = D.mode === 'harian' ? clampHari(D.hari > 1 ? D.hari : 5, 2) : 1;
      syncDialogPlanUI();
      hitungDialog();
    }
  });
  dlg.addEventListener('input', hitungDialog);

  el('dHariMinus').addEventListener('click', function () {
    if (!D) return;
    var mn = D.it.jenis === 'paket' ? 1 : 2;
    if (D.hari > mn) { D.hari--; syncDialogPlanUI(); hitungDialog(); }
  });
  el('dHariPlus').addEventListener('click', function () {
    if (!D) return;
    if (D.hari < C.maksHari) { D.hari++; syncDialogPlanUI(); hitungDialog(); }
  });
  el('dHariPresets').addEventListener('click', function (e) {
    var b = e.target.closest('[data-preset-hari]');
    if (!b || !D) return;
    var mn = D.it.jenis === 'paket' ? 1 : 2;
    D.hari = clampHari(b.getAttribute('data-preset-hari'), mn);
    syncDialogPlanUI();
    hitungDialog();
  });

  el('dMinus').addEventListener('click', function () { if (D && D.qty > 1) { D.qty--; el('dQty').textContent = D.qty; hitungDialog(); } });
  el('dPlus').addEventListener('click', function () { if (D && D.qty < C.maksQty) { D.qty++; el('dQty').textContent = D.qty; hitungDialog(); } });
  el('dClose').addEventListener('click', tutupDialog);
  el('dCancel').addEventListener('click', tutupDialog);
  dlg.addEventListener('click', function (e) { if (e.target === dlg) tutupDialog(); });
  dlg.addEventListener('close', function () { document.documentElement.style.overflow = ''; D = null; });

  el('dAdd').addEventListener('click', function () {
    if (!D || busy) return;
    var it = D.it, p = pilihanDialog(), btn = el('dAdd');
    var editId = D.editId;
    var chosenMode = it.jenis === 'paket' ? 'harian' : D.mode;
    var chosenHari = chosenMode === 'harian' ? D.hari : 1;
    var prevIds = {};
    items.forEach(function (x) { prevIds[String(x.id)] = 1; });

    busy = true; btn.disabled = true; el('dErr').hidden = true;

    var finalizeSave = function (rawList, pesan) {
      var store = loadPlanStore();
      (rawList || []).forEach(function (row) {
        if (String(row.id) === String(editId) || (!prevIds[String(row.id)] && row.jenis === it.jenis && row.nama === it.nama)) {
          store['id:' + row.id] = { mode: chosenMode, hari: chosenHari };
          store['sig:' + itemSig(row)] = { mode: chosenMode, hari: chosenHari };
        }
      });
      savePlanStore(store);

      items = hydrateItems(rawList || []);
      tutupDialog();
      renderCart(true);
      toast(pesan || (editId ? 'Custom paket diperbarui' : 'Masuk keranjang'));
    };

    // POST item baru terlebih dahulu agar item lama tidak hilang jika simpan gagal
    api('POST', C.storeUrl, {
      jenis: it.jenis,
      id: it.id,
      qty: D.qty,
      opsi: p.ids,
      hari: chosenHari,
      mode: chosenMode
    }).then(function (r) {
      if (!r.ok) {
        busy = false; btn.disabled = false;
        el('dErr').textContent = pesanError(r.d);
        el('dErr').hidden = false;
        return;
      }
      if (editId != null) {
        api('DELETE', C.cartUrl + '/' + editId).then(function (delRes) {
          busy = false; btn.disabled = false;
          finalizeSave((delRes.ok ? delRes.d.items : r.d.items) || [], r.d.pesan);
        }).catch(function () {
          busy = false; btn.disabled = false;
          finalizeSave(r.d.items || [], r.d.pesan);
        });
      } else {
        busy = false; btn.disabled = false;
        finalizeSave(r.d.items || [], r.d.pesan);
      }
    }).catch(function () {
      busy = false; btn.disabled = false;
      el('dErr').textContent = 'Koneksi bermasalah. Coba lagi.';
      el('dErr').hidden = false;
    });
  });

  function renderCart(animasi) {
    var ul = el('coLines'), kosong = !items.length;
    el('coEmpty').hidden = !kosong;
    el('coCartFootLinks').hidden = kosong;
    ul.innerHTML = items.map(function (i, idx) {
      var isPaket = i.jenis === 'paket';
      var isHarian = isPaket || i.mode === 'harian';
      var h = isHarian ? clampHari(i.hari, 1) : 1;
      var kat = katalogItemBy(i.jenis, i.nama, itemRefId(i));
      var fotoUrl = (kat && kat.foto) || i.foto || '';
      var opsiArr = i.opsi || [];
      var hasCustom = opsiArr.length > 0;
      var opts = opsiArr.map(function (o) {
        var x = [];
        if (o.tambahan_harga > 0) x.push('+' + rp(o.tambahan_harga));
        if (o.tambahan_kalori) x.push(sgn(o.tambahan_kalori, function (n) { return n + ' kkal'; }));
        return '<span class="co-opt">' + esc(o.kelompok) + ': ' + esc(o.nama) + (x.length ? ' (' + x.join(', ') + ')' : '') + '</span>';
      }).join('');

      var planBadge = isHarian
        ? '<span class="co-plan-pill">Harian · ' + h + ' hari</span>'
        : '<span class="co-plan-pill">Porsian · 1× antar</span>';
      var customBadge = hasCustom
        ? '<button type="button" class="co-custom-pill" data-act="detail">' + opsiArr.length + ' kustomisasi</button>'
        : '';

      var editPaketBtnHtml = isPaket
        ? '<button type="button" class="co-edit-custom" data-act="edit-custom" title="Edit custom menu paket" aria-label="Edit custom menu paket">' +
            ICO_EDIT +
          '</button>'
        : '';

      var ctrlHtml = '';
      if (isPaket) {
        ctrlHtml = '<div class="co-item-ctrl">' +
          '<div class="co-day-ctrl"><span>Durasi paket:</span>' +
          '<div class="co-qty sm" role="group" aria-label="Durasi hari ' + esc(i.nama) + '">' +
          '<button type="button" data-act="day-dec" aria-label="Kurangi hari"' + (h <= 1 ? ' disabled' : '') + '>&minus;</button>' +
          '<output>' + h + ' hr</output>' +
          '<button type="button" data-act="day-inc" aria-label="Tambah hari"' + (h >= C.maksHari ? ' disabled' : '') + '>+</button>' +
          '</div></div>' +
          editPaketBtnHtml +
        '</div>';
      } else {
        ctrlHtml = '<div class="co-item-ctrl">' +
          '<div class="co-mode-sw" role="group" aria-label="Tipe pesanan ' + esc(i.nama) + '">' +
          '<button type="button" class="co-mode-btn' + (!isHarian ? ' is-on' : '') + '" data-act="mode" data-mode="porsian">Porsian</button>' +
          '<button type="button" class="co-mode-btn' + (isHarian ? ' is-on' : '') + '" data-act="mode" data-mode="harian">Harian</button>' +
          '</div>' +
          (isHarian
            ? '<div class="co-day-ctrl"><span>Durasi:</span>' +
              '<div class="co-qty sm" role="group" aria-label="Durasi hari ' + esc(i.nama) + '">' +
              '<button type="button" data-act="day-dec" aria-label="Kurangi hari"' + (h <= 2 ? ' disabled' : '') + '>&minus;</button>' +
              '<output>' + h + ' hr</output>' +
              '<button type="button" data-act="day-inc" aria-label="Tambah hari"' + (h >= C.maksHari ? ' disabled' : '') + '>+</button>' +
              '</div></div>'
            : '') +
          '</div>';
      }

      var thumbHtml = '<div class="co-thumb">' + ICO_UTENSILS +
        (fotoUrl ? '<img src="' + esc(fotoUrl) + '" alt="" loading="lazy" onerror="this.remove()">' : '') +
      '</div>';

      var kcalHtml = i.kalori_satuan == null
        ? '<span>Kalori belum diisi</span>'
        : '<span class="co-kcal-hi">' + kkal(i.kalori_satuan) + ' / porsi</span>';

      return '<li class="co-line' + (i.tersedia ? '' : ' bad') + (animasi ? ' co-row-in' : '') + '" style="--r:' + Math.min(idx, 8) + '" data-id="' + i.id + '">' +
        thumbHtml +
        '<div>' +
          '<div class="co-badges"><span class="co-kind k-' + i.jenis + '">' + (JENIS[i.jenis] || 'Menu') + '</span>' + planBadge + customBadge + '</div>' +
          '<b class="n">' + esc(i.nama) + '</b>' +
          (opts ? '<div class="co-opts">' + opts + '</div>' : '') +
          '<div class="mt"><span>' + rp(i.harga_satuan) + (isHarian ? ' / hari' : ' / porsi') + '</span>' + kcalHtml + '</div>' +
          (i.tersedia ? '' : '<p class="co-warn">' + esc(i.alasan || 'Item tidak tersedia.') + '</p>') +
          ctrlHtml +
        '</div>' +
        '<div class="co-side">' +
          '<div class="co-qty-box">' +
            '<span class="co-qty-lbl">' + (isHarian ? 'Porsi/hari' : 'Porsi') + '</span>' +
            '<div class="co-qty" role="group" aria-label="Jumlah ' + esc(i.nama) + '">' +
            '<button type="button" data-act="dec" aria-label="Kurangi"' + (i.qty <= 1 ? ' disabled' : '') + '>&minus;</button>' +
            '<output>' + i.qty + '</output>' +
            '<button type="button" data-act="inc" aria-label="Tambah"' + (i.qty >= C.maksQty ? ' disabled' : '') + '>+</button></div>' +
          '</div>' +
          '<b class="co-sub" data-sub="' + i.id + '"></b>' +
          '<div class="co-line-acts">' +
            '<button type="button" class="co-eye' + (hasCustom ? ' has-custom' : '') + '" data-act="detail" title="Lihat detail & kustomisasi" aria-label="Lihat detail ' + esc(i.nama) + '">' + ICO_EYE + '</button>' +
            '<button type="button" class="co-del" data-act="del" title="Hapus item" aria-label="Hapus ' + esc(i.nama) + '">' + ICO_DEL + '</button>' +
          '</div>' +
        '</div></li>';
    }).join('');
    render();
  }

  function syncItemServer(it) {
    api('PATCH', C.cartUrl + '/' + it.id, {
      qty: it.qty,
      hari: it.mode === 'harian' ? it.hari : 1,
      mode: it.mode
    }).catch(function () {});
  }

  function hapusItemKeranjang(id, it) {
    busy = true;
    api('DELETE', C.cartUrl + '/' + id).then(function (r) {
      busy = false;
      if (!r.ok) { toast(pesanError(r.d), 'error'); return; }
      items = hydrateItems(r.d.items || []);
      renderCart(false);
      toast(r.d.pesan || ((it && it.nama ? '"' + it.nama + '" ' : 'Item ') + 'dihapus dari keranjang'));
    }).catch(function () {
      busy = false;
      toast('Koneksi bermasalah.', 'error');
    });
  }

  el('coLines').addEventListener('click', function (e) {
    var b = e.target.closest('[data-act]');
    if (!b || busy) return;
    var li = b.closest('.co-line'), id = li.getAttribute('data-id');
    var it = items.filter(function (x) { return String(x.id) === id; })[0];
    if (!it) return;
    var act = b.getAttribute('data-act');

    if (act === 'detail') {
      bukaDetailItem(it);
      return;
    }

    if (act === 'edit-custom') {
      if (it.jenis !== 'paket') return;
      var rid = itemRefId(it);
      var kat = katalogItemBy('paket', it.nama, rid);
      var targetId = kat ? kat.id : (rid || it.id);
      bukaDialog('paket', targetId, it);
      return;
    }

    if (act === 'mode') {
      var nextMode = b.getAttribute('data-mode') === 'harian' ? 'harian' : 'porsian';
      if (it.mode === nextMode) return;
      it.mode = nextMode;
      it.hari = nextMode === 'harian' ? clampHari(it.hari > 1 ? it.hari : 5, 2) : 1;
      persistAllItems();
      renderCart(false);
      syncItemServer(it);
      return;
    }

    if (act === 'day-dec' || act === 'day-inc') {
      var mn = it.jenis === 'paket' ? 1 : 2;
      var delta = act === 'day-inc' ? 1 : -1;
      it.mode = 'harian';
      it.hari = clampHari((it.hari || mn) + delta, mn);
      persistAllItems();
      renderCart(false);
      syncItemServer(it);
      return;
    }

    if (act === 'del') {
      var judulHapus = it.nama ? 'Hapus "' + it.nama + '"?' : 'Hapus item dari keranjang?';
      if (window.FitMealSwal && window.FitMealSwal.confirm) {
        window.FitMealSwal.confirm({
          title: judulHapus,
          text: 'Item ini akan dikeluarkan dari keranjang belanja Anda.',
          danger: true,
          confirmText: 'Ya, hapus'
        }).then(function (ok) {
          if (ok) hapusItemKeranjang(id, it);
        });
      } else if (window.confirm(judulHapus)) {
        hapusItemKeranjang(id, it);
      }
      return;
    }

    busy = true;
    api('PATCH', C.cartUrl + '/' + id, {
      qty: it.qty + (act === 'inc' ? 1 : -1),
      hari: it.mode === 'harian' ? it.hari : 1,
      mode: it.mode
    }).then(function (r) {
      busy = false;
      if (!r.ok) { toast(pesanError(r.d), 'error'); return; }
      items = hydrateItems(r.d.items || []);
      renderCart(false);
    }).catch(function () { busy = false; toast('Koneksi bermasalah.', 'error'); });
  });

  el('coClear').addEventListener('click', function () {
    if (busy) return;
    var go = function () {
      busy = true;
      api('DELETE', C.cartUrl).then(function (r) {
        busy = false;
        if (r.ok) {
          items = [];
          savePlanStore({});
          renderCart(false);
        }
      });
    };
    if (window.FitMealSwal) window.FitMealSwal.confirm({ title: 'Kosongkan keranjang?', text: 'Semua item akan dihapus.', danger: true, confirmText: 'Ya, kosongkan' }).then(function (ok) { if (ok) go(); });
    else go();
  });

  function syncHiddenInputs(maxH) {
    el('durasi').value = maxH;
    var box = el('itemMetaInputs');
    box.innerHTML = items.map(function (i) {
      var h = i.mode === 'harian' ? clampHari(i.hari, 1) : 1;
      return '<input type="hidden" name="item_hari[' + esc(i.id) + ']" value="' + h + '">' +
             '<input type="hidden" name="item_mode[' + esc(i.id) + ']" value="' + esc(i.mode) + '">';
    }).join('');
  }

  function render() {
    var t = totals(), maxH = t.h;
    syncHiddenInputs(maxH);

    if (!items.length || maxH > 1) {
      el('durNote').textContent = '';
      el('durNote').hidden = true;
    } else {
      el('durNote').textContent = 'Semua menu diantar sekali pada tanggal mulai antar di atas.';
      el('durNote').hidden = false;
    }

    items.forEach(function (i) {
      var n = wrap.querySelector('[data-sub="' + i.id + '"]');
      if (n) n.textContent = rp(i.tersedia ? i.harga_satuan * pengali(i) : 0);
    });

    var n = items.reduce(function (a, i) { return a + (parseInt(i.qty, 10) || 1); }, 0);
    el('coChipTxt').textContent = items.length + ' item' + (n !== items.length ? ' · ' + n + ' porsi' : '');
    var calcText = items.length
      ? (maxH > 1 ? '' : 'Dihitung satuan / 1 hari')
      : '-';
    el('c-calc').textContent = calcText;
    el('c-calc').hidden = !calcText;
    setAmt(el('c-sub'), t.sub);
    el('btnToStep2').disabled = !items.length;

    el('s-paket').textContent = rp(t.paket);
    el('s-paket-calc').textContent = t.nPaket ? t.nPaket + ' porsi/hari (durasi per paket)' : 'Tidak ada paket';
    el('row-satuan').hidden = t.nSatuan === 0;
    el('s-satuan').textContent = rp(t.satuan);
    el('s-satuan-calc').textContent = t.nHarianSatuan > 0
      ? t.nSatuan + ' porsi (campuran porsian & harian)'
      : t.nSatuan + ' porsi, dihitung satuan (1× antar)';

    el('sumItems').innerHTML = items.map(function (i) {
      var labelPlan = i.mode === 'harian' ? i.hari + ' hr' : 'porsian';
      return '<li><span>' + i.qty + '× ' + esc(i.nama) + ' (' + labelPlan + ')</span><span>' + rp(i.tersedia ? i.harga_satuan * pengali(i) : 0) + '</span></li>';
    }).join('');

    var totalOngkir = perKirim === null ? 0 : perKirim * maxH;
    var oe = el('s-ongkir'), oc = el('s-ongkir-calc');
    oe.classList.remove('free');
    var jarakStr = jarakKm !== null ? jarakKm.toLocaleString('id-ID', { maximumFractionDigits: 1 }) + ' km' : '';
    if (perKirim === null) {
      oe.textContent = '-';
      oc.textContent = 'Isi alamat untuk menghitung';
    } else if (perKirim === 0) {
      oe.textContent = 'Gratis';
      oe.classList.add('free');
      oc.innerHTML = (jarakStr ? 'Jarak ' + jarakStr + ' · ' : '') + 'masuk area gratis ongkir';
    } else {
      oe.textContent = rp(totalOngkir);
      oc.innerHTML = rp(perKirim) + ' × ' + maxH + ' hari = <b>' + rp(totalOngkir) + '</b>' + (jarakStr ? ' · ' + jarakStr : '');
    }

    el('row-diskon').hidden = potongan <= 0;
    el('s-diskon').textContent = '- ' + rp(potongan);
    el('s-diskon-calc').textContent = namaPromo;
    setAmt(el('s-total'), Math.max(0, t.sub + totalOngkir - potongan));

    clearTimeout(promoTimer);
    promoTimer = setTimeout(cekPromo, 300);
    if (D) hitungDialog();
  }

  function cekPromo() {
    var t = totals();
    if (!items.length) {
      potongan = 0; namaPromo = '';
      el('promo-info').textContent = 'Diskon otomatis yang aktif akan dipakai.';
      el('promo-info').style.color = '#526856';
      el('promo-info').style.fontWeight = '400';
      el('row-diskon').hidden = true;
      return;
    }
    fetch(C.promoUrl + '?subtotal=' + t.sub + '&kode=' + encodeURIComponent(el('kode').value.trim()), { headers: { 'Accept': 'application/json' } })
      .then(function (r) { return r.json(); })
      .then(function (d) {
        potongan = Number(d.potongan) || 0;
        namaPromo = d.nama || '';
        var i = el('promo-info');
        i.textContent = d.error ? d.error : (d.nama ? 'Promo dipakai: ' + d.nama : 'Tidak ada promo yang berlaku untuk pesanan ini.');
        i.style.color = d.error ? '#b91c1c' : (d.nama ? '#136222' : '#526856');
        i.style.fontWeight = d.nama ? '700' : '400';
        var totalOngkir = perKirim === null ? 0 : perKirim * t.h;
        el('row-diskon').hidden = potongan <= 0;
        el('s-diskon').textContent = '- ' + rp(potongan);
        el('s-diskon-calc').textContent = namaPromo;
        setAmt(el('s-total'), Math.max(0, t.sub + totalOngkir - potongan));
      }).catch(function () {});
  }
  el('kode').addEventListener('input', function () { clearTimeout(promoTimer); promoTimer = setTimeout(cekPromo, 300); });

  /* ---------- Peta & Perhitungan Ongkir (selaras Checkout Paket) ---------- */
  var pin = null, lastKey = '', reqId = 0;

  function initMap() {
    if (!window.L || !el('map')) return;
    map = L.map('map', { scrollWheelZoom: false, maxZoom: 21 }).setView(C.dapur, 13);

    var coGoogleHybrid = L.tileLayer('https://mt{s}.google.com/vt/lyrs=y&hl=id&x={x}&y={y}&z={z}', {
      subdomains: ['0', '1', '2', '3'], maxZoom: 21, maxNativeZoom: 20, attribution: 'Citra Satelit &copy; Google'
    });
    var coEsriHybrid = L.layerGroup([
      L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', { maxZoom: 20, maxNativeZoom: 18, attribution: '&copy; Esri, Maxar' }),
      L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/Reference/World_Transportation/MapServer/tile/{z}/{y}/{x}', { maxZoom: 20, maxNativeZoom: 18, pane: 'overlayPane', opacity: .85 }),
      L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/Reference/World_Boundaries_and_Places/MapServer/tile/{z}/{y}/{x}', { maxZoom: 20, maxNativeZoom: 18, pane: 'overlayPane', opacity: .9 })
    ]);
    var coOsmRoad = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 20, maxNativeZoom: 19, attribution: '&copy; OpenStreetMap' });
    var coSatelit = coGoogleHybrid, coMode = 'satelit', coErrs = 0;

    coGoogleHybrid.on('tileerror', function () {
      coErrs++;
      if (coErrs >= 4 && coSatelit === coGoogleHybrid) {
        if (map.hasLayer(coGoogleHybrid)) map.removeLayer(coGoogleHybrid);
        coSatelit = coEsriHybrid;
        if (coMode === 'satelit') coSatelit.addTo(map);
      }
    });
    coSatelit.addTo(map);

    document.querySelectorAll('[data-co-layer]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var mode = btn.getAttribute('data-co-layer');
        if (mode === coMode) return;
        coMode = mode;
        document.querySelectorAll('[data-co-layer]').forEach(function (b) { b.classList.toggle('is-on', b.getAttribute('data-co-layer') === mode); });
        if (mode === 'jalan') { if (map.hasLayer(coSatelit)) map.removeLayer(coSatelit); coOsmRoad.addTo(map); }
        else { if (map.hasLayer(coOsmRoad)) map.removeLayer(coOsmRoad); coSatelit.addTo(map); }
      });
    });

    L.circleMarker(C.dapur, { radius: 9, color: '#136222', fillColor: '#F7BD53', fillOpacity: 1, weight: 3 }).addTo(map).bindTooltip('Dapur FitMeal');
    L.circle(C.dapur, { radius: C.gratisM, color: '#5EA361', weight: 1.5, fillColor: '#5EA361', fillOpacity: .12, interactive: false }).addTo(map);
  }

  function hapusPin() { if (pin && map) { map.removeLayer(pin); pin = null; } }
  function setPin(lat, lng) {
    if (!map) return;
    hapusPin();
    pin = L.marker([lat, lng], { draggable: false, interactive: false }).addTo(map);
    map.fitBounds([C.dapur, [lat, lng]], { padding: [36, 36], maxZoom: 16 });
  }
  function kosong(teks, err) {
    hapusPin(); perKirim = null; jarakKm = null; lastKey = '';
    el('o-jarak').textContent = '-';
    el('o-ongkir').textContent = '-';
    el('o-box').classList.remove('free');
    var n = el('pinNote');
    n.style.color = err ? '#b91c1c' : '#526856';
    n.style.fontWeight = err ? '600' : '400';
    n.textContent = teks;
    render();
  }

  function cariLokasi() {
    var addrEl = el('alamat_pengiriman');
    var a = addrEl ? addrEl.value.trim() : '';
    var note = el('pinNote');
    if (a.length < 10) {
      kosong('Ketik alamat lengkap, lokasi di peta dan ongkir muncul otomatis.', false);
      return;
    }
    if (a === lastKey && perKirim !== null) return;
    lastKey = a;
    var id = ++reqId;
    note.style.color = '#526856';
    note.style.fontWeight = '400';
    note.textContent = 'Menghitung jarak & ongkir...';

    fetch(C.ongkirUrl + '?alamat=' + encodeURIComponent(a), { headers: { 'Accept': 'application/json' } })
      .then(function (r) { return r.json().then(function (d) { return { ok: r.ok, d: d }; }); })
      .then(function (x) {
        if (id !== reqId) return;
        if (!x.ok) {
          kosong((x.d && (x.d.error || (x.d.errors && x.d.errors.alamat && x.d.errors.alamat[0]))) || 'Alamat belum ditemukan di peta. Tulis lebih lengkap.', true);
          return;
        }
        var d = x.d;
        perKirim = Number(d.ongkir) || 0;
        jarakKm = d.jarak_km != null ? Number(d.jarak_km) : null;
        el('o-jarak').textContent = jarakKm !== null ? jarakKm.toLocaleString('id-ID', { maximumFractionDigits: 1 }) + ' km' : '-';
        el('o-ongkir').textContent = perKirim === 0 ? 'Gratis' : rp(perKirim);
        el('o-box').classList.toggle('free', perKirim === 0);
        if (d.lat != null && d.lng != null) setPin(d.lat, d.lng);
        note.style.color = '#136222';
        note.style.fontWeight = '600';
        note.textContent = (d.dari_profil ? 'Memakai titik tersimpan di profil Anda. ' : 'Lokasi terbaca: ' + String(d.nama || '').substring(0, 100) + '. ') + 'Ongkir dihitung ulang oleh server saat bayar.';
        render();
      })
      .catch(function () {
        if (id === reqId) kosong('Gagal mencari lokasi. Coba lagi sebentar.', true);
      });
  }

  if (!C.punyaTitik && el('alamat_pengiriman')) {
    el('alamat_pengiriman').addEventListener('blur', cariLokasi);
    if (el('btnCek')) el('btnCek').addEventListener('click', cariLokasi);
  }

  var form = el('checkoutForm');
  form.addEventListener('submit', function (e) {
    if (!bolehLanjut(true)) { e.preventDefault(); setStep(1); return; }

    var bad = form.querySelector(':invalid');
    if (bad) {
      e.preventDefault();
      setStep(bad.closest('#stepPane2') ? 2 : 1, true);
      setTimeout(function () { bad.focus(); if (bad.reportValidity) bad.reportValidity(); }, 60);
      return;
    }

    var addrVal = el('alamat_pengiriman') ? el('alamat_pengiriman').value.trim() : '';
    if (addrVal !== lastKey || perKirim === null) {
      e.preventDefault();
      setStep(2);
      cariLokasi();
      if (perKirim === null) el('pinNote').style.color = '#b91c1c';
      if (el('map')) el('map').scrollIntoView({ behavior: reduced ? 'auto' : 'smooth', block: 'center' });
      if (window.FitMealSwal) {
        window.FitMealSwal.alert({
          title: 'Lokasi Pengantaran Belum Siap',
          text: 'Pastikan alamat sudah terbaca di peta dan ongkos kirim berhasil dihitung sebelum melanjutkan pembayaran.',
          icon: 'warning'
        });
      }
      return;
    }
    el('btnBayar').disabled = true;
  });

  wrap.classList.add('co-js');
  initMap();
  renderCart(false);
  setStep(@json($mulaiLangkah), true);
  observe(document);
  if (step === 1 && initialAlamat.length >= 10) cariLokasi();
  setTimeout(function () { if (map) map.invalidateSize(); }, 300);

  if (C.buka && C.buka.id) {
    bukaDialog(C.buka.jenis, C.buka.id);
    if (window.history && history.replaceState) history.replaceState(null, '', location.pathname);
  }
})();
</script>
@endpush
