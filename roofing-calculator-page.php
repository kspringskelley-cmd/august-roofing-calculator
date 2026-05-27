<?php
/**
 * Template Name: Roofing Calculator
 * Template Post Type: page
 *
 * INSTALLATION:
 * 1. Copy this file to your active theme (or child theme) root directory.
 * 2. Create a subfolder called /aug-calc/ inside your theme directory.
 * 3. Copy august-roofing-logo.jpg and the /img/ folder into /aug-calc/.
 * 4. In WordPress admin: Pages > Add New > set Page Template to "Roofing Calculator".
 */

if ( ! defined( 'ABSPATH' ) ) exit;
$aug = get_stylesheet_directory_uri() . '/aug-calc';
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Southern California Roof Replacement Cost Calculator | August Roofing &amp; Solar</title>
<meta name="description" content="Find out what a new roof costs in your area. August Roofing &amp; Solar serves Beverly Hills, Malibu, Calabasas, Thousand Oaks, Pasadena, Santa Clarita, Simi Valley, Montecito, and surrounding communities." />
<?php wp_head(); ?>
<style>
/* WordPress override resets — scoped to our page wrapper */
#aug-rc-wrap, #aug-rc-wrap * { box-sizing: border-box; }
#aug-rc-wrap h1, #aug-rc-wrap h2, #aug-rc-wrap h3,
#aug-rc-wrap h4, #aug-rc-wrap h5, #aug-rc-wrap h6 {
  font-family: 'Segoe UI', system-ui, sans-serif; font-weight: inherit;
  line-height: inherit; margin: 0; padding: 0; border: none; color: inherit;
}
#aug-rc-wrap p { margin: 0; padding: 0; }
#aug-rc-wrap ul, #aug-rc-wrap ol { margin: 0; padding: 0; list-style: none; }
#aug-rc-wrap a { text-decoration: none; }
#aug-rc-wrap img { max-width: 100%; height: auto; }
#aug-rc-wrap button { font-family: inherit; }
/* Push content below WP admin bar when logged in */
.admin-bar #aug-rc-wrap .promo-banner { margin-top: 32px; }
@media screen and (max-width: 782px) {
  .admin-bar #aug-rc-wrap .promo-banner { margin-top: 46px; }
}
</style>
<style>

    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
      --navy:   #0d2b45;
      --blue:   #1a5276;
      --orange: #e87722;
      --orange-dark: #c85f0e;
      --light:  #f4f7fb;
      --border: #dde3ea;
      --text:   #1e2d3d;
      --muted:  #5a6a7a;
      --white:  #ffffff;
      --green:  #27ae60;
      --radius: 10px;
      --shadow: 0 4px 20px rgba(13,43,69,.12);
    }

    body { font-family: 'Segoe UI', system-ui, sans-serif; color: var(--text); background: var(--white); line-height: 1.65; }

    a { color: var(--blue); text-decoration: none; }
    a:hover { text-decoration: underline; }

    /* ── PROMO BANNER ─────────────────────────────── */
    .promo-banner {
      background: #206bb5;
      color: white;
      text-align: center;
      padding: 10px 5%;
      font-size: .9rem;
      font-weight: 500;
      letter-spacing: .01em;
    }
    .promo-banner a { color: var(--orange); font-weight: 700; }
    .promo-banner a:hover { text-decoration: underline; }

    /* ── SITE HEADER ──────────────────────────────── */
    .header-wrap {
      position: sticky;
      top: 0;
      z-index: 100;
    }
    .site-header {
      background: white;
      padding: 0 5%;
      display: flex;
      align-items: center;
      justify-content: space-between;
      box-shadow: 0 2px 10px rgba(0,0,0,.10);
      min-height: 72px;
    }
    .header-logo img { height: 52px; width: auto; display: block; }
    .nav-links { display: flex; gap: 26px; list-style: none; }
    .nav-links a { color: var(--text); font-size: .9rem; font-weight: 500; transition: color .2s; }
    .nav-links a:hover { color: #206bb5; text-decoration: none; }
    .header-phone { text-align: right; line-height: 1.3; }
    .header-phone .label { font-size: .72rem; font-weight: 600; letter-spacing: .06em; text-transform: uppercase; color: var(--muted); }
    .header-phone a { display: flex; align-items: center; gap: 6px; font-size: 1.2rem; font-weight: 800; color: var(--navy); text-decoration: none; }
    .header-phone a:hover { color: #206bb5; }
    .header-phone a svg { width: 16px; height: 16px; fill: #206bb5; flex-shrink: 0; }
    @media (max-width: 768px) {
      .nav-links { display: none; }
      .header-logo img { height: 40px; }
      .header-phone a { font-size: 1rem; }
    }

    /* ── HERO ────────────────────────────────────── */
    .hero {
      background: #206bb5;
      color: white;
      padding: 64px 5% 0;
    }
    .hero-inner {
      max-width: 1100px;
      margin: 0 auto;
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 48px;
      align-items: center;
    }
    .hero-eyebrow {
      color: var(--orange);
      font-size: .8rem;
      font-weight: 700;
      letter-spacing: .1em;
      text-transform: uppercase;
      margin-bottom: 16px;
    }
    .hero h1 {
      font-size: clamp(2rem, 3.5vw, 3rem);
      font-weight: 800;
      line-height: 1.12;
      margin-bottom: 20px;
      color: white;
    }
    .hero-sub {
      font-size: 1rem;
      color: rgba(255,255,255,.88);
      margin-bottom: 32px;
      line-height: 1.7;
    }
    .hero-cta {
      display: inline-block;
      background: var(--orange);
      color: white;
      font-size: 1.05rem;
      font-weight: 700;
      padding: 16px 32px;
      border-radius: 8px;
      text-decoration: none;
      transition: background .2s;
      margin-bottom: 14px;
    }
    .hero-cta:hover { background: var(--orange-dark); text-decoration: none; }
    .hero-disclaimer { font-size: .82rem; color: rgba(255,255,255,.6); }
    .hero-calc-wrap {
      align-self: center;
    }
    .hero-calc-wrap .calc-wrapper {
      max-width: none;
      width: 100%;
      box-shadow: 0 16px 56px rgba(0,0,0,.32);
    }
    .hero-trust {
      background: rgba(0,0,0,.28);
      margin: 0 -5%;
      margin-top: 48px;
      padding: 22px 5%;
      display: flex;
      flex-wrap: wrap;
      justify-content: space-evenly;
      align-items: center;
      gap: 16px;
    }
    .hero-trust-item {
      display: flex;
      align-items: center;
      gap: 14px;
      padding: 6px 0;
    }
    .hero-trust-icon {
      width: 44px; height: 44px;
      background: rgba(0,0,0,.30);
      border-radius: 50%;
      display: flex; align-items: center; justify-content: center;
      font-size: 1.15rem; flex-shrink: 0;
    }
    .hero-trust-text { font-size: .92rem; font-weight: 700; color: white; line-height: 1.35; }
    .hero-trust-text span { display: block; font-weight: 400; color: rgba(255,255,255,.72); font-size: .8rem; }
    @media (max-width: 900px) {
      .hero-inner { grid-template-columns: 1fr; gap: 32px; }
      .hero { padding-bottom: 48px; }
    }
    @media (max-width: 600px) {
      .hero-trust-item { padding: 10px 16px; }
      .hero-trust-text span { display: none; }
    }


    /* ── CALCULATOR ──────────────────────────────── */
    .calc-wrapper {
      background: white;
      border-radius: 16px;
      padding: 36px 40px;
      max-width: 720px;
      width: 100%;
      margin: 0 auto;
      box-shadow: 0 12px 48px rgba(0,0,0,.28);
      text-align: left;
      overflow: hidden;
    }
    .calc-wrapper h2 { font-size: 1.3rem; color: var(--navy); margin-bottom: 6px; }
    .calc-wrapper .calc-desc { color: var(--muted); font-size: .9rem; margin-bottom: 24px; }

    .calc-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 18px; }
    @media (max-width: 600px) { .calc-grid { grid-template-columns: 1fr; } .calc-wrapper { padding: 28px 22px; } }

    .form-group { display: flex; flex-direction: column; gap: 6px; min-width: 0; }
    .form-group.full { grid-column: 1 / -1; }
    label { font-size: .85rem; font-weight: 600; color: var(--navy); }
    input[type="number"], select {
      padding: 12px 14px; border: 1.5px solid var(--border);
      border-radius: 8px; font-size: 1rem; color: var(--text);
      background: var(--light); transition: border-color .2s;
      appearance: none; -webkit-appearance: none;
      width: 100%; box-sizing: border-box;
    }
    select { background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath fill='%235a6a7a' d='M6 8L0 0h12z'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 14px center; padding-right: 36px; }
    input:focus, select:focus { outline: none; border-color: var(--blue); background: white; }

    .calc-btn {
      grid-column: 1 / -1;
      background: var(--orange);
      color: white;
      font-size: 1.1rem;
      font-weight: 700;
      padding: 16px;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      transition: background .2s, transform .1s;
      width: 100%;
      margin-top: 4px;
    }
    .calc-btn:hover { background: var(--orange-dark); }
    .calc-btn:active { transform: scale(.99); }

    /* result panel */
    .calc-result {
      display: none;
      grid-column: 1 / -1;
      background: linear-gradient(135deg, #e8f5e9, #f0f9f0);
      border: 2px solid var(--green);
      border-radius: 10px;
      padding: 24px 28px;
      margin-top: 4px;
    }
    .calc-result.visible { display: block; }
    .result-label { font-size: .85rem; font-weight: 600; color: var(--green); text-transform: uppercase; letter-spacing: .06em; margin-bottom: 6px; }
    .result-range { font-size: 2rem; font-weight: 800; color: var(--navy); }
    .result-note { font-size: .85rem; color: var(--muted); margin-top: 8px; }
    .result-breakdown { margin-top: 16px; border-top: 1px solid rgba(0,0,0,.08); padding-top: 14px; display: grid; grid-template-columns: 1fr 1fr; gap: 8px; }
    .rb-item { font-size: .85rem; color: var(--text); }
    .rb-item span { font-weight: 600; }
    .cta-after-result {
      display: block; margin-top: 18px;
      background: var(--navy); color: white;
      text-align: center; padding: 13px;
      border-radius: 8px; font-weight: 700; font-size: .95rem;
      transition: background .2s;
    }
    .cta-after-result:hover { background: var(--blue); text-decoration: none; }

    /* ── CONTENT SECTIONS ────────────────────────── */
    .section { padding: 72px 5%; max-width: 1100px; margin: 0 auto; }
    .section-alt { background: var(--light); }
    .section-alt .section { max-width: unset; }
    .section-alt .section-inner { max-width: 1100px; margin: 0 auto; }

    h2.section-title {
      font-size: clamp(1.6rem, 2.8vw, 2.2rem);
      color: var(--navy);
      margin-bottom: 12px;
    }
    .section-lead { color: var(--muted); font-size: 1.05rem; max-width: 680px; margin-bottom: 36px; }

    /* toc */
    .toc {
      background: var(--light);
      border: 1px solid var(--border);
      border-radius: var(--radius);
      padding: 24px 30px;
      margin-bottom: 48px;
      display: inline-block;
      min-width: 320px;
    }
    .toc h3 { font-size: 1rem; color: var(--navy); margin-bottom: 12px; }
    .toc ol { padding-left: 20px; }
    .toc li { margin-bottom: 8px; font-size: .93rem; }
    .toc a { color: var(--blue); }

    /* tables */
    .table-scroll { overflow-x: auto; -webkit-overflow-scrolling: touch; border-radius: 4px; }
    .price-table { width: 100%; min-width: 560px; border-collapse: collapse; margin: 24px 0; font-size: .92rem; }
    .price-table th { background: var(--navy); color: white; padding: 12px 16px; text-align: left; font-weight: 600; }
    .price-table th:not(:first-child) { text-align: right; }
    .price-table td { padding: 12px 16px; border-bottom: 1px solid var(--border); }
    .price-table td:not(:first-child) { text-align: right; }
    .price-table tr:nth-child(even) td { background: var(--light); }
    .price-table tr:hover td { background: #e8f0f8; }
    .price-table .highlight td { font-weight: 700; color: var(--blue); }

    /* two-col layout */
    .two-col { display: grid; grid-template-columns: 1fr 1fr; gap: 40px; align-items: start; }
    @media (max-width: 768px) { .two-col { grid-template-columns: 1fr; } }

    /* info cards */
    .cards { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 22px; margin-top: 8px; }
    .card {
      background: white;
      border: 1px solid var(--border);
      border-radius: var(--radius);
      padding: 26px 24px;
      box-shadow: var(--shadow);
    }
    .card-icon { font-size: 2rem; margin-bottom: 12px; }
    .card h3 { font-size: 1.05rem; color: var(--navy); margin-bottom: 8px; }
    .card p { font-size: .9rem; color: var(--muted); }

    /* photo cards */
    .card-photo {
      border: none;
      min-height: 230px;
      padding: 0;
      position: relative;
      overflow: hidden;
      background-size: cover;
      background-position: center;
      background-color: #4a5568;
    }
    .card-photo::before {
      content: '';
      position: absolute;
      inset: 0;
      background: rgba(0,0,0,.60);
    }
    .card-photo-body {
      position: relative;
      z-index: 1;
      padding: 28px 24px;
      height: 100%;
      min-height: 230px;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      text-align: center;
    }
    .card-photo h3 { font-size: 1.4rem; color: white; font-weight: 800; margin-bottom: 10px; }
    .card-photo p { font-size: .9rem; color: rgba(255,255,255,.85); line-height: 1.6; }

    /* pill highlight */
    .highlight-box {
      background: linear-gradient(135deg, var(--navy), var(--blue));
      color: white;
      border-radius: var(--radius);
      padding: 32px 36px;
      margin: 40px 0;
    }
    .highlight-box h3 { font-size: 1.3rem; margin-bottom: 10px; }
    .highlight-box p { color: rgba(255,255,255,.85); }
    .highlight-box .hl-stat { font-size: 2.4rem; font-weight: 800; color: var(--orange); }

    /* checklist */
    .checklist { list-style: none; display: flex; flex-direction: column; gap: 10px; }
    .checklist li { display: flex; align-items: flex-start; gap: 10px; font-size: .95rem; }
    .checklist li::before { content: "✓"; background: var(--green); color: white; border-radius: 50%; width: 20px; height: 20px; flex-shrink: 0; display: flex; align-items: center; justify-content: center; font-size: .75rem; font-weight: 700; margin-top: 1px; }

    /* warning list */
    .warn-list { list-style: none; display: flex; flex-direction: column; gap: 10px; }
    .warn-list li { display: flex; align-items: flex-start; gap: 10px; font-size: .95rem; }
    .warn-list li::before { content: "⚠"; color: var(--orange); font-size: 1rem; margin-top: 1px; flex-shrink: 0; }

    /* mid-cta band */
    .cta-band {
      background: var(--orange);
      color: white;
      text-align: center;
      padding: 48px 5%;
    }
    .cta-band h2 { font-size: clamp(1.5rem, 2.5vw, 2rem); margin-bottom: 10px; }
    .cta-band p { font-size: 1.05rem; color: rgba(255,255,255,.9); margin-bottom: 26px; }
    .cta-band-btn {
      display: inline-block;
      background: white;
      color: var(--orange-dark);
      font-weight: 700;
      font-size: 1.05rem;
      padding: 14px 36px;
      border-radius: 8px;
      transition: background .2s;
    }
    .cta-band-btn:hover { background: var(--light); text-decoration: none; }

    /* ── FAQ ─────────────────────────────────────── */
    .faq-list { display: flex; flex-direction: column; gap: 0; border: 1px solid var(--border); border-radius: var(--radius); overflow: hidden; }
    .faq-item { border-bottom: 1px solid var(--border); }
    .faq-item:last-child { border-bottom: none; }
    .faq-q {
      width: 100%; background: none; border: none; text-align: left;
      padding: 18px 24px; font-size: 1rem; font-weight: 600; color: var(--navy);
      cursor: pointer; display: flex; justify-content: space-between; align-items: center;
      transition: background .2s;
    }
    .faq-q:hover { background: var(--light); }
    .faq-q .arrow { font-size: 1.1rem; color: var(--orange); transition: transform .25s; }
    .faq-q.open .arrow { transform: rotate(180deg); }
    .faq-a { display: none; padding: 0 24px 18px; font-size: .95rem; color: var(--muted); line-height: 1.7; }
    .faq-a.open { display: block; }

    /* ── FOOTER ──────────────────────────────────── */
    footer {
      background: var(--navy);
      color: rgba(255,255,255,.75);
      padding: 56px 5% 28px;
    }
    .footer-grid {
      display: grid;
      grid-template-columns: 2fr 1fr 1fr 1fr;
      gap: 36px;
      max-width: 1100px;
      margin: 0 auto 40px;
    }
    @media (max-width: 768px) { .footer-grid { grid-template-columns: 1fr 1fr; } }
    @media (max-width: 480px) { .footer-grid { grid-template-columns: 1fr; } }

    .footer-brand .logo-text { color: white; font-size: 1.1rem; font-weight: 700; margin-bottom: 12px; }
    .footer-brand .logo-text span { color: var(--orange); }
    .footer-brand p { font-size: .88rem; line-height: 1.6; margin-bottom: 16px; }
    .footer-phone { color: var(--orange); font-size: 1.05rem; font-weight: 700; display: block; margin-bottom: 4px; }
    .footer-col h4 { color: white; font-size: .95rem; margin-bottom: 14px; }
    .footer-col ul { list-style: none; display: flex; flex-direction: column; gap: 8px; }
    .footer-col a { font-size: .88rem; color: rgba(255,255,255,.7); transition: color .2s; }
    .footer-col a:hover { color: white; text-decoration: none; }
    .footer-bottom {
      border-top: 1px solid rgba(255,255,255,.12);
      padding-top: 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 12px;
      max-width: 1100px;
      margin: 0 auto;
      font-size: .82rem;
    }
    .footer-bottom-links { display: flex; gap: 20px; flex-wrap: wrap; }
    .footer-bottom-links a { color: rgba(255,255,255,.6); font-size: .82rem; }
    .footer-bottom-links a:hover { color: white; text-decoration: none; }

    /* ── UTILITIES ───────────────────────────────── */
    .badge { display: inline-block; background: var(--orange); color: white; font-size: .75rem; font-weight: 700; padding: 3px 10px; border-radius: 20px; vertical-align: middle; margin-left: 8px; }
    .section-anchor { scroll-margin-top: 112px; }
    .mt-8 { margin-top: 8px; }
    .mt-16 { margin-top: 16px; }
    .mt-24 { margin-top: 24px; }
    .mt-36 { margin-top: 36px; }
    p + p { margin-top: 14px; }

    /* smooth scroll */
    html { scroll-behavior: smooth; }

    /* ── TABLET (768px – 1024px) ─────────────────── */
    @media (max-width: 1024px) {
      .hero-inner { gap: 28px; }
      .section { padding: 56px 5%; }
      .highlight-box { padding: 24px 26px; }
      .hl-stat { font-size: 2rem; }
      .footer-grid { grid-template-columns: 1fr 1fr; }
    }

    /* ── MOBILE (max 600px) ──────────────────────── */
    @media (max-width: 600px) {
      .promo-banner { font-size: .8rem; padding: 9px 4%; }
      .hero { padding: 36px 4% 0; }
      .hero h1 { font-size: 1.75rem; }
      .hero-sub { font-size: .92rem; }
      .hero-cta { font-size: .95rem; padding: 13px 22px; width: 100%; text-align: center; display: block; }
      .hero-trust { margin: 32px -4% 0; padding: 16px 4%; gap: 12px; justify-content: flex-start; flex-wrap: wrap; }
      .hero-trust-item { padding: 4px 0; min-width: 45%; }
      .section { padding: 40px 4%; }
      .section-title { font-size: 1.4rem; }
      .section-lead { font-size: .95rem; }
      .cta-band { padding: 36px 4%; }
      .cta-band h2 { font-size: 1.3rem; }
      .toc { min-width: unset; width: 100%; }
      .result-breakdown { grid-template-columns: 1fr; }
      .highlight-box { padding: 22px 20px; }
      .faq-q { font-size: .93rem; padding: 15px 18px; }
      .faq-a { padding: 0 18px 16px; }
      .footer-grid { grid-template-columns: 1fr; }
      .footer-phone a { font-size: 1rem; }
      .footer-bottom { flex-direction: column; align-items: flex-start; gap: 8px; }
      .cards { grid-template-columns: 1fr; }
    }
  
</style>
</head>
<body <?php body_class( 'aug-calculator-page' ); ?>>
<div id="aug-rc-wrap">
<!-- ──────────────────── PROMO BANNER ─────────── -->
<div class="promo-banner">
  <strong>Limited Time Offer: Save $1,500 on Your Next Roof Project</strong>&nbsp;&nbsp;|&nbsp;&nbsp;Call Now: <a href="tel:+18059739515">(805) 973-9515</a>
</div>

<!-- ──────────────────── HEADER ────────────────── -->
<div class="header-wrap">
  <header class="site-header">
    <a class="header-logo" href="#">
      <img src="<?php echo esc_url( \$aug ); ?>/august-roofing-logo.jpg" alt="August Roofing &amp; Solar" />
    </a>
    <ul class="nav-links">
      <li><a href="#calculator">Calculator</a></li>
      <li><a href="#materials">Materials</a></li>
      <li><a href="#labor">Labor Costs</a></li>
      <li><a href="#socal">SoCal Guide</a></li>
      <li><a href="#faq">FAQ</a></li>
    </ul>
    <div class="header-phone">
      <div class="label">Call Us Anytime</div>
      <a href="tel:+18059739515">
        <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M6.6 10.8c1.4 2.8 3.8 5.1 6.6 6.6l2.2-2.2c.3-.3.7-.4 1-.2 1.1.4 2.3.6 3.6.6.6 0 1 .4 1 1V20c0 .6-.4 1-1 1-9.4 0-17-7.6-17-17 0-.6.4-1 1-1h3.5c.6 0 1 .4 1 1 0 1.3.2 2.5.6 3.6.1.3 0 .7-.2 1L6.6 10.8z"/></svg>
        (805) 973-9515
      </a>
    </div>
  </header>
</div>


<!-- ──────────────────── HERO ─────────────────── -->
<section class="hero" id="calculator">
  <div class="hero-inner">
    <div class="hero-left">
      <div class="hero-eyebrow">Your Southern California Roofing Experts</div>
      <h1>Southern California Roof Replacement Cost Calculator</h1>
      <p class="hero-sub">Get an instant, AI-powered cost estimate tailored to your home. Serving Beverly Hills, Malibu, Calabasas, Thousand Oaks, Pasadena, Santa Clarita, Simi Valley, Montecito, and surrounding communities.</p>
      <a class="hero-cta" href="tel:+18059739515">📞 Call for a Free Estimate</a>
      <div class="hero-disclaimer">No pressure. No obligation. Just honest answers.</div>
    </div>
    <div class="hero-calc-wrap">
      <div class="calc-wrapper">
        <h2>Get Your Instant Estimate</h2>
        <p class="calc-desc">Answer a few quick questions for a customized cost range.</p>
        <div class="calc-grid">
          <div class="form-group">
            <label for="sqft">Home Square Footage</label>
            <input type="number" id="sqft" placeholder="e.g. 2000" min="500" max="10000" />
          </div>
          <div class="form-group">
            <label for="stories">Number of Stories</label>
            <select id="stories">
              <option value="1">1 Story</option>
              <option value="2">2 Stories</option>
              <option value="3">3+ Stories</option>
            </select>
          </div>
          <div class="form-group">
            <label for="material">Roofing Material</label>
            <select id="material">
              <option value="asphalt">Asphalt Shingles</option>
              <option value="tile" selected>Concrete / Clay Tile</option>
              <option value="metal">Metal Roofing</option>
              <option value="coolroof">Cool Roof (Energy Star)</option>
              <option value="slate">Slate</option>
            </select>
          </div>
          <div class="form-group">
            <label for="pitch">Roof Pitch / Complexity</label>
            <select id="pitch">
              <option value="low">Low / Flat (4:12 or less)</option>
              <option value="medium" selected>Medium (4:12 – 7:12)</option>
              <option value="steep">Steep / Complex (8:12+)</option>
            </select>
          </div>
          <div class="form-group">
            <label for="region">Your Region</label>
            <select id="region">
              <option value="la">Los Angeles (Beverly Hills, Hollywood, Burbank, Pasadena)</option>
              <option value="sfv">San Fernando Valley (Granada Hills, Porter Ranch, Santa Clarita)</option>
              <option value="conejo">Conejo Valley / Calabasas (Agoura Hills, Calabasas, Westlake Village, Malibu)</option>
              <option value="vc">Ventura County (Thousand Oaks, Simi Valley, Moorpark, Camarillo)</option>
              <option value="sb">Santa Barbara County / Montecito</option>
            </select>
          </div>
          <div class="form-group">
            <label for="removal">Remove Existing Roof?</label>
            <select id="removal">
              <option value="yes">Yes — tear-off needed</option>
              <option value="no">No — overlay / new build</option>
              <option value="unknown">Not sure</option>
            </select>
          </div>
          <div class="calc-result" id="calcResult">
            <div class="result-label">Your Estimated Cost Range</div>
            <div class="result-range" id="resultRange">—</div>
            <div class="result-note" id="resultNote"></div>
            <div class="result-breakdown" id="resultBreakdown"></div>
            <a class="cta-after-result" href="tel:+18059739515">📞 Get a Free On-Site Quote from August Roofing &amp; Solar</a>
          </div>
          <button class="calc-btn" onclick="calculateCost()">Calculate My Roof Cost →</button>
        </div>
      </div>
    </div>
  </div>

  <div class="hero-trust">
    <div class="hero-trust-item"><div class="hero-trust-icon">⭐</div><div class="hero-trust-text">5-Star Rated Across SoCal<span>300+ verified reviews</span></div></div>
    <div class="hero-trust-item"><div class="hero-trust-icon">🛡️</div><div class="hero-trust-text">Licensed &amp; Insured<span>CA Lic #786740, B, C-39, C-10</span></div></div>
    <div class="hero-trust-item"><div class="hero-trust-icon">🏠</div><div class="hero-trust-text">Roofing + Solar Experts<span>2,500+ roofs completed</span></div></div>
    <div class="hero-trust-item"><div class="hero-trust-icon">📍</div><div class="hero-trust-text">Serving Southern California<span>for 30+ Years</span></div></div>
  </div>
</section>




<!-- ──────────────────── INTRO SECTION ────────── -->
<div class="section section-anchor" id="costs">
  <div class="two-col">
    <div>
      <h2 class="section-title">How Much Does a Roof Replacement Cost in Southern California?</h2>
      <p class="section-lead">SoCal homeowners typically pay between <strong>$14,000 and $28,000</strong> for a full roof replacement — about 25–40% higher than the national average, reflecting our region's higher labor costs, premium materials, and strict building codes.</p>

      <p>For a typical 1,800–2,200 sq. ft. single-story SoCal home with a concrete tile roof (the most common style in the region), expect to budget <strong>$16,000–$24,000 installed</strong>. Steeper pitches, multi-story homes, or premium materials will push costs higher.</p>

      <p>Your exact cost depends on five main factors: <strong>roof size, material choice, pitch and complexity, your city or county, and whether tear-off of the existing roof is required.</strong> Use the calculator above for a personalized estimate.</p>
    </div>
    <div>
      <div class="toc">
        <h3>📋 On This Page</h3>
        <ol>
          <li><a href="#materials">Material costs &amp; options</a></li>
          <li><a href="#labor">Labor costs in SoCal</a></li>
          <li><a href="#size">Roof size cost table</a></li>
          <li><a href="#socal">Southern California factors</a></li>
          <li><a href="#additional">Additional cost items</a></li>
          <li><a href="#signs">Signs you need a new roof</a></li>
          <li><a href="#solar">Solar integration</a></li>
          <li><a href="#faq">Frequently asked questions</a></li>
        </ol>
      </div>
    </div>
  </div>
</div>


<!-- ──────────────────── MATERIALS ────────────── -->
<div class="section-alt">
<div class="section section-anchor" id="materials">
  <h2 class="section-title">Roofing Material Costs in Southern California</h2>
  <p class="section-lead">Material selection is the biggest driver of cost. SoCal's climate — intense sun, low rainfall, and wildfire risk — makes certain materials far more popular here than in other regions.</p>

  <div class="table-scroll"><table class="price-table">
    <thead>
      <tr>
        <th>Material</th>
        <th>Cost / Sq. Ft. (Installed)</th>
        <th>Typical Total (2,000 sq ft home)</th>
        <th>SoCal Popularity</th>
      </tr>
    </thead>
    <tbody>
      <tr class="highlight">
        <td>Concrete / Clay Tile</td>
        <td>$12.00 – $22.00</td>
        <td>$18,000 – $33,000</td>
        <td>⭐ Most Popular</td>
      </tr>
      <tr>
        <td>Asphalt Shingles (Architectural)</td>
        <td>$8.50 – $14.00</td>
        <td>$12,750 – $21,000</td>
        <td>Very Common</td>
      </tr>
      <tr>
        <td>Cool Roof (Energy Star Rated)</td>
        <td>$9.00 – $15.00</td>
        <td>$13,500 – $22,500</td>
        <td>Growing Fast</td>
      </tr>
      <tr>
        <td>Metal Roofing (Standing Seam)</td>
        <td>$16.00 – $32.00</td>
        <td>$24,000 – $48,000</td>
        <td>Premium / Wildfire Zones</td>
      </tr>
      <tr>
        <td>Slate (Natural)</td>
        <td>$28.00 – $45.00</td>
        <td>$42,000 – $67,500</td>
        <td>Luxury / Rare</td>
      </tr>
    </tbody>
  </table></div>

  <div class="cards mt-36">
    <div class="card card-photo" style="background-image: url('<?php echo esc_url( $aug ); ?>/img/tile-roof.jpg');">
      <div class="card-photo-body">
        <h3>Concrete &amp; Clay Tile</h3>
        <p>The SoCal standard. Excellent for UV resistance and our Mediterranean climate. Clay tile is lighter and more traditional; concrete tile is more affordable. Both carry Class A fire ratings.</p>
      </div>
    </div>
    <div class="card card-photo" style="background-image: url('<?php echo esc_url( $aug ); ?>/img/asphalt-shingles.jpg');">
      <div class="card-photo-body">
        <h3>Architectural Asphalt Shingles</h3>
        <p>The most cost-effective option. Modern 30–50 year shingles hold up well in our dry climate. Look for Class A fire ratings and IR-reflective granules to reduce attic heat gain.</p>
      </div>
    </div>
    <div class="card card-photo" style="background-image: url('<?php echo esc_url( $aug ); ?>/img/cool-roof.jpg');">
      <div class="card-photo-body">
        <h3>Cool Roofing</h3>
        <p>Energy Star&ndash;rated reflective roofing can cut cooling costs 15–30% in SoCal's long summers. Often qualifies for SCE and SDG&E rebates. Pairs perfectly with a solar system.</p>
      </div>
    </div>
    <div class="card card-photo" style="background-image: url('<?php echo esc_url( $aug ); ?>/img/metal-roof.jpg');">
      <div class="card-photo-body">
        <h3>Metal Roofing</h3>
        <p>Increasingly popular in wildfire-prone areas like the foothills and canyons. Steel and aluminum carry Class A ratings, are hail-resistant, and last 50+ years. Premium cost, premium longevity.</p>
      </div>
    </div>
  </div>
</div>
</div>


<!-- ──────────────────── LABOR ────────────────── -->
<div class="section section-anchor" id="labor">
  <h2 class="section-title">Labor Costs for Roofing in Southern California</h2>
  <p class="section-lead">Labor typically accounts for <strong>55–65% of your total roofing cost</strong> in Southern California — higher than the national average due to our cost of living and strong demand for skilled trades.</p>

  <div class="two-col">
    <div>
      <p>Licensed roofing contractors in SoCal charge between <strong>$75 and $130 per hour</strong> for their crews. On a straightforward 2,000 sq. ft. re-roof, labor alone can run $7,000–$14,000. Steep pitches, multi-story homes, and complex roof shapes add 20–50% to labor costs.</p>

      <p class="mt-16">California's strict <strong>CSLB licensing requirements</strong>, workers' comp mandates, and prevailing wage rules in some cities all contribute to higher — but more accountable — labor pricing.</p>

      <h3 class="mt-24" style="color:var(--navy);">What to Look for in a SoCal Roofer</h3>
      <ul class="checklist mt-16">
        <li>Active CSLB license (Class C-39 Roofing)</li>
        <li>General liability + workers' comp insurance</li>
        <li>Experience with your specific material (tile, metal, etc.)</li>
        <li>Familiarity with local building permit requirements</li>
        <li>Written warranty on both materials and labor</li>
        <li>Local references and verifiable Google / Yelp reviews</li>
      </ul>
    </div>

    <div>
      <div class="highlight-box" style="margin-top:0;">
        <div class="hl-stat">60%</div>
        <h3>of your roof cost is labor</h3>
        <p>That&rsquo;s why choosing the right contractor matters as much as choosing the right material. A low-bid roofer who cuts corners can cost you far more in repairs and premature replacement.</p>
      </div>

      <div class="highlight-box mt-16" style="background: linear-gradient(135deg, #7b2d00, #c85f0e);">
        <h3 style="margin-bottom:8px;">⚠️ Beware of Storm Chasers</h3>
        <p>After heavy rain or wind events, unlicensed contractors flood SoCal neighborhoods. Always verify a CSLB license at <a href="https://www.cslb.ca.gov" style="color:#fde68a;" target="_blank" rel="noopener">cslb.ca.gov</a> before signing anything.</p>
      </div>
    </div>
  </div>
</div>


<!-- ──────────────────── SIZE TABLE ───────────── -->
<div class="section-alt">
<div class="section section-anchor" id="size">
  <h2 class="section-title">Roof Cost by Home Size — Southern California</h2>
  <p class="section-lead">Use this table as a quick reference. Prices assume a medium-pitch concrete tile roof — the most common configuration in SoCal. Actual costs vary by region and complexity.</p>

  <div class="table-scroll"><table class="price-table">
    <thead>
      <tr>
        <th>Home Size</th>
        <th>Roof Area (est.)</th>
        <th>Asphalt Shingles</th>
        <th>Concrete Tile</th>
        <th>Metal</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td>1,000 sq. ft.</td>
        <td>~1,200 sq. ft. roof</td>
        <td>$9,000 – $14,000</td>
        <td>$13,000 – $22,000</td>
        <td>$18,000 – $32,000</td>
      </tr>
      <tr>
        <td>1,500 sq. ft.</td>
        <td>~1,800 sq. ft. roof</td>
        <td>$13,500 – $21,000</td>
        <td>$19,500 – $33,000</td>
        <td>$27,000 – $48,000</td>
      </tr>
      <tr>
        <td>2,000 sq. ft.</td>
        <td>~2,400 sq. ft. roof</td>
        <td>$18,000 – $28,000</td>
        <td>$26,000 – $44,000</td>
        <td>$36,000 – $64,000</td>
      </tr>
      <tr class="highlight">
        <td>2,500 sq. ft.</td>
        <td>~3,000 sq. ft. roof</td>
        <td>$22,500 – $35,000</td>
        <td>$32,500 – $55,000</td>
        <td>$45,000 – $80,000</td>
      </tr>
      <tr>
        <td>3,000 sq. ft.</td>
        <td>~3,600 sq. ft. roof</td>
        <td>$27,000 – $42,000</td>
        <td>$39,000 – $66,000</td>
        <td>$54,000 – $96,000</td>
      </tr>
    </tbody>
  </table></div>
  <p style="font-size:.82rem;color:var(--muted);margin-top:10px;">* Roof area is typically 120–130% of home square footage for single-story. Two-story homes have smaller roof-to-floor ratios. All prices include materials, labor, tear-off, underlayment, and permits.</p>
</div>
</div>


<!-- ──────────────────── SOCAL FACTORS ────────── -->
<div class="section section-anchor" id="socal">
  <h2 class="section-title">Southern California Roofing — What Makes It Different</h2>
  <p class="section-lead">Replacing a roof in LA is not the same as replacing one in Kansas. Here are the regional factors that affect your project — and your budget.</p>

  <div class="cards">
    <div class="card">
      <div class="card-icon">🔥</div>
      <h3>Wildfire Risk Zones</h3>
      <p>If your home is in a Very High Fire Hazard Severity Zone (VHFHSZ) — common across the foothills, canyons, and coastal hills — you may be <strong>required</strong> to use Class A fire-rated materials. Metal and tile are the top choices.</p>
    </div>
    <div class="card">
      <div class="card-icon">☀️</div>
      <h3>Extreme UV &amp; Heat</h3>
      <p>SoCal averages 280+ sunny days per year. UV degradation is the #1 cause of premature roof failure here. Choose materials with high solar reflectance — it saves money on both the roof and your AC bill.</p>
    </div>
    <div class="card">
      <div class="card-icon">💨</div>
      <h3>Santa Ana Winds</h3>
      <p>60–80 mph Santa Ana wind events can lift improperly installed shingles and tiles. Always confirm your contractor uses code-compliant fastening patterns for high-wind zones (ASCE 7 compliance).</p>
    </div>
    <div class="card">
      <div class="card-icon">🌊</div>
      <h3>Coastal Corrosion</h3>
      <p>Within a mile of the coast — particularly in Malibu and parts of Santa Barbara County — salt air accelerates corrosion. Use marine-grade fasteners and coatings, and consider clay tile or aluminum metal roofing.</p>
    </div>
    <div class="card">
      <div class="card-icon">🏛️</div>
      <h3>Strict Building Permits</h3>
      <p>Every jurisdiction we serve requires a permit for a full re-roof — LA City, LA County unincorporated areas, the City of Burbank, Ventura County, and the City/County of Santa Barbara all have their own inspection processes. Permit costs typically add $300–$1,200 to your project.</p>
    </div>
    <div class="card">
      <div class="card-icon">💧</div>
      <h3>Atmospheric Rivers &amp; Rain</h3>
      <p>We see very little rain — until we don&rsquo;t. The 2023 and 2024 atmospheric river events caught many aging roofs off guard. Proper underlayment and flashing are critical even in a dry climate.</p>
    </div>
  </div>

  <h3 class="mt-36" style="color:var(--navy);font-size:1.2rem;">Cost Variations by SoCal Region</h3>
  <div class="table-scroll"><table class="price-table mt-16">
    <thead>
      <tr>
        <th>Region</th>
        <th>Avg. Labor Premium vs. National</th>
        <th>Notable Factor</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td>Los Angeles (Beverly Hills, Hollywood, Burbank, Pasadena, Altadena)</td>
        <td>+35%</td>
        <td>High labor demand, strict LADBS permitting, premium finishes</td>
      </tr>
      <tr>
        <td>San Fernando Valley (Granada Hills, Porter Ranch, Santa Clarita)</td>
        <td>+22%</td>
        <td>Extreme summer heat, strong Santa Ana wind exposure, fire zone adjacency</td>
      </tr>
      <tr>
        <td>Conejo Valley / Calabasas (Agoura Hills, Calabasas, Westlake Village, Malibu)</td>
        <td>+28%</td>
        <td>Coastal and canyon wildfire zones, premium market, strict HOA standards</td>
      </tr>
      <tr>
        <td>Ventura County (Thousand Oaks, Simi Valley, Moorpark, Camarillo, Newbury Park)</td>
        <td>+20%</td>
        <td>Woolsey-type wildfire risk, Santa Ana winds, strong demand for tile and metal</td>
      </tr>
      <tr>
        <td>Santa Barbara County (Montecito, Santa Barbara)</td>
        <td>+30%</td>
        <td>Premium labor market, high-end materials expected, coastal salt air exposure</td>
      </tr>
    </tbody>
  </table></div>
</div>


<!-- ──────────────────── MID CTA ──────────────── -->
<div class="cta-band">
  <h2>Ready for a Free, No-Obligation Estimate?</h2>
  <p>Our August Roofing &amp; Solar team serves Beverly Hills, Malibu, Calabasas, Thousand Oaks, Pasadena, Santa Clarita, Simi Valley, Montecito, and all surrounding communities. We show up on time, pull our own permits, and back every job with a written warranty.</p>
  <a class="cta-band-btn" href="#calculator">Use the Calculator →</a>
</div>


<!-- ──────────────────── ADDITIONAL COSTS ─────── -->
<div class="section section-anchor" id="additional">
  <h2 class="section-title">Additional Cost Items to Budget For</h2>
  <p class="section-lead">A roofing quote covers more than just shingles or tile. Here are the line items that frequently appear on a complete SoCal re-roofing job.</p>

  <div class="table-scroll"><table class="price-table">
    <thead>
      <tr>
        <th>Item</th>
        <th>Typical SoCal Cost</th>
        <th>Notes</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td>Tear-off &amp; disposal</td>
        <td>$1.00 – $2.50 / sq. ft.</td>
        <td>Required when more than 2 layers already exist (CA code)</td>
      </tr>
      <tr>
        <td>Roof decking (plywood)</td>
        <td>$2.50 – $4.00 / sq. ft.</td>
        <td>Only if damaged boards need replacement</td>
      </tr>
      <tr>
        <td>Underlayment</td>
        <td>$1.80 – $3.00 / sq. ft.</td>
        <td>Synthetic preferred over felt in SoCal; required under all materials</td>
      </tr>
      <tr>
        <td>Flashing (valleys, pipes, chimneys)</td>
        <td>$12.00 – $18.00 / lin. ft.</td>
        <td>Rust-proof aluminum or galvanized steel recommended</td>
      </tr>
      <tr>
        <td>Ridge cap / hip tiles</td>
        <td>$5.00 – $9.00 / lin. ft.</td>
        <td>For tile roofs; must be code-sealed against wind uplift</td>
      </tr>
      <tr>
        <td>Fascia &amp; soffit repair</td>
        <td>$5.00 – $12.00 / lin. ft.</td>
        <td>Commonly found damaged during tearoff</td>
      </tr>
      <tr>
        <td>Gutters (replace)</td>
        <td>$10.00 – $20.00 / lin. ft.</td>
        <td>Often bundled when replacing the roof</td>
      </tr>
      <tr>
        <td>Building permit</td>
        <td>$300 – $1,200</td>
        <td>Required in nearly all SoCal jurisdictions; never skip this</td>
      </tr>
    </tbody>
  </table></div>
</div>


<!-- ──────────────────── SIGNS ────────────────── -->
<div class="section-alt">
<div class="section section-anchor" id="signs">
  <h2 class="section-title">Signs Your Southern California Roof Needs Replacing</h2>
  <p class="section-lead">SoCal roofs age differently than those in rainy climates — UV damage and heat cycling are the main culprits. Watch for these warning signs.</p>

  <div class="two-col">
    <div>
      <h3 style="color:var(--navy);margin-bottom:16px;">Visible Exterior Warning Signs</h3>
      <ul class="warn-list">
        <li>Cracked, curling, or missing shingles (especially after Santa Ana wind events)</li>
        <li>Cracked mortar or loose tiles on a tile roof</li>
        <li>Granule loss in gutters or downspouts (asphalt shingles only)</li>
        <li>Rusted or lifted flashing around chimneys, vents, and skylights</li>
        <li>Sagging sections or visible deck rot visible from outside</li>
        <li>Algae or moss growth (indicates trapped moisture — rare but serious in SoCal)</li>
        <li>Faded or chalky appearance indicating UV oxidation</li>
      </ul>
    </div>
    <div>
      <h3 style="color:var(--navy);margin-bottom:16px;">Interior &amp; Age-Based Warning Signs</h3>
      <ul class="warn-list">
        <li>Water stains on ceilings or walls (often first noticed after our rare but heavy rains)</li>
        <li>Daylight visible through attic boards</li>
        <li>Roof is 20+ years old (asphalt) or 40+ years (tile — check mortar and underlayment)</li>
        <li>Attic runs abnormally hot even with ventilation — sign of failing reflective barrier</li>
        <li>Multiple repair calls in the last 3 years — replacement is often more economical</li>
        <li>Insurance company flagging the roof for non-renewal (increasingly common in SoCal)</li>
      </ul>

      <div style="margin-top:24px;background:var(--light);border-left:4px solid var(--orange);padding:16px 20px;border-radius:0 8px 8px 0;font-size:.92rem;">
        <strong style="color:var(--navy);">SoCal Tip:</strong> With major insurers restricting coverage in California, a roof in poor condition can make your home uninsurable. A new roof often restores insurability and can lower premiums significantly.
      </div>
    </div>
  </div>
</div>
</div>


<!-- ──────────────────── SOLAR ────────────────── -->
<div class="section section-anchor" id="solar">
  <h2 class="section-title">Replacing Your Roof? Add Solar &amp; Save More</h2>
  <p class="section-lead">If you&rsquo;re already replacing your roof, it&rsquo;s the ideal time to go solar. Bundling both projects saves on labor and installation costs — and SoCal is one of the best solar markets in the country.</p>

  <div class="two-col">
    <div>
      <p>California mandates solar on all new residential construction, and the state&rsquo;s abundant sunshine makes the economics compelling. A typical SoCal homeowner with a 6–8 kW system saves <strong>$1,200–$2,400 per year</strong> on electricity, with payback periods of 5–8 years thanks to the federal 30% Investment Tax Credit (ITC).</p>

      <p class="mt-16">When you bundle a new roof and solar installation with August Roofing &amp; Solar, we <strong>eliminate the second mobilization cost</strong>, handle all permits together, and warranty both systems under one roof (pun intended).</p>

      <ul class="checklist mt-24">
        <li>Federal 30% Investment Tax Credit (ITC) on solar system cost</li>
        <li>California NEM 3.0 net metering — sell excess power back to the grid</li>
        <li>SCE, SDG&amp;E, and SoCalGas rebates on qualifying equipment</li>
        <li>Bundled permits save 4–6 weeks on project timeline</li>
        <li>Single warranty contact for roof &amp; solar — no finger-pointing</li>
      </ul>
    </div>
    <div>
      <div class="highlight-box" style="margin-top:0;">
        <div class="hl-stat">$1,800/yr</div>
        <h3>Average SoCal solar savings</h3>
        <p>When combined with a new cool roof, many homeowners see total energy savings (AC + electricity) of $2,200–$3,000 per year.</p>
      </div>
      <div style="margin-top:18px;background:var(--light);border:1px solid var(--border);border-radius:var(--radius);padding:22px 24px;">
        <h4 style="color:var(--navy);margin-bottom:12px;">Solar + Roof Bundling Saves:</h4>
        <table style="width:100%;font-size:.9rem;border-collapse:collapse;">
          <tr><td style="padding:6px 0;color:var(--muted);">Second mobilization fee</td><td style="text-align:right;font-weight:600;">$800 – $1,500</td></tr>
          <tr><td style="padding:6px 0;color:var(--muted);border-top:1px solid var(--border);">Separate permitting costs</td><td style="text-align:right;font-weight:600;border-top:1px solid var(--border);">$400 – $800</td></tr>
          <tr><td style="padding:6px 0;color:var(--muted);border-top:1px solid var(--border);">Potential material discount</td><td style="text-align:right;font-weight:600;border-top:1px solid var(--border);">$500 – $2,000</td></tr>
          <tr style="font-weight:700;color:var(--navy);"><td style="padding:10px 0;border-top:2px solid var(--navy);">Total estimated savings</td><td style="text-align:right;border-top:2px solid var(--navy);">$1,700 – $4,300</td></tr>
        </table>
      </div>
    </div>
  </div>
</div>


<!-- ──────────────────── FAQ ──────────────────── -->
<div class="section-alt">
<div class="section section-anchor" id="faq">
  <h2 class="section-title">Frequently Asked Questions</h2>
  <p class="section-lead">Common questions from Southern California homeowners replacing their roofs.</p>

  <div class="faq-list">
    <div class="faq-item">
      <button class="faq-q" onclick="toggleFaq(this)">
        How long does a roof replacement take in Southern California?
        <span class="arrow">▼</span>
      </button>
      <div class="faq-a">Most SoCal re-roofing projects take 1–3 days for a standard single-story home with asphalt shingles. Tile roofs run 3–7 days due to the labor-intensive installation. Larger or more complex homes may take up to two weeks. Permitting and inspection can add 1–2 weeks to the overall timeline, especially in LA City.</div>
    </div>
    <div class="faq-item">
      <button class="faq-q" onclick="toggleFaq(this)">
        Do I need a permit to replace my roof in Los Angeles, Ventura County, or Santa Barbara County?
        <span class="arrow">▼</span>
      </button>
      <div class="faq-a">Yes — every jurisdiction we serve requires a building permit for a full roof replacement. This includes LA City, LA County unincorporated areas, Burbank, Pasadena, Santa Clarita, Thousand Oaks, Simi Valley, Camarillo, and the City and County of Santa Barbara. A legitimate contractor will always pull the permit for you. Never work with a contractor who suggests skipping it — you can face fines and complications when selling your home.</div>
    </div>
    <div class="faq-item">
      <button class="faq-q" onclick="toggleFaq(this)">
        What is the best roofing material for Southern California's climate?
        <span class="arrow">▼</span>
      </button>
      <div class="faq-a">Concrete or clay tile is the gold standard for SoCal — it handles UV, heat, and wind beautifully, requires minimal maintenance, and matches the region's Mediterranean architectural style. For budget-conscious homeowners, a high-quality Class A architectural asphalt shingle performs well in our dry climate. If you're in a wildfire zone or near the coast, metal roofing offers the best combination of durability and fire/wind resistance.</div>
    </div>
    <div class="faq-item">
      <button class="faq-q" onclick="toggleFaq(this)">
        Can my roof withstand Santa Ana winds?
        <span class="arrow">▼</span>
      </button>
      <div class="faq-a">It can, if it's installed correctly. California's building code requires roofing systems in high-wind zones to be fastened per ASCE 7 wind load requirements. For tile roofs, this means proper mortar at ridges and hips, and mechanical fastening on steeper pitches. When getting estimates, ask each contractor specifically about their wind-uplift fastening pattern — it's a simple question that separates professional crews from shortcuts-takers.</div>
    </div>
    <div class="faq-item">
      <button class="faq-q" onclick="toggleFaq(this)">
        How do I know if my roofer is licensed in California?
        <span class="arrow">▼</span>
      </button>
      <div class="faq-a">Look up any contractor instantly at cslb.ca.gov — California's Contractors State License Board. You'll see their license number, classification (you want C-39 for roofing), current status, bond amount, and any disciplinary actions. This is a free 60-second check that can save you thousands. August Roofing & Solar's license information is available on request.</div>
    </div>
    <div class="faq-item">
      <button class="faq-q" onclick="toggleFaq(this)">
        Does homeowners insurance cover roof replacement in California?
        <span class="arrow">▼</span>
      </button>
      <div class="faq-a">Insurance typically covers sudden damage (wind, hail, fire) but not wear-and-tear or age-related deterioration. In 2024, with many major insurers pulling back from California, this is increasingly nuanced. Document any storm-related damage promptly with photos, file your claim quickly, and make sure to get an independent estimate before accepting an insurer's first offer. We can help you navigate the documentation and claims process.</div>
    </div>
    <div class="faq-item">
      <button class="faq-q" onclick="toggleFaq(this)">
        Should I replace my roof before going solar?
        <span class="arrow">▼</span>
      </button>
      <div class="faq-a">If your roof has less than 10–12 years of life left, yes — absolutely replace it first (or bundle both). Removing solar panels to repair the roof underneath costs $2,000–$5,000 in additional labor alone. If your roof is newer and in good condition, solar can be added without replacing it. Our team provides a free roof assessment as part of every solar consultation.</div>
    </div>
  </div>
</div>
</div>


<!-- ──────────────────── FINAL CTA ────────────── -->
<div class="section" style="text-align:center;padding-bottom:80px;">
  <div style="max-width:620px;margin:0 auto;">
    <h2 class="section-title">Get Your Free Southern California Roofing Estimate</h2>
    <p style="color:var(--muted);font-size:1.05rem;margin-bottom:32px;">No pressure. No gimmicks. Just an honest estimate from a licensed Southern California roofing contractor who shows up when they say they will.</p>
    <a href="#calculator" style="display:inline-block;background:var(--orange);color:white;font-weight:700;font-size:1.1rem;padding:16px 40px;border-radius:8px;transition:background .2s;text-decoration:none;margin-bottom:16px;" onmouseover="this.style.background='#c85f0e'" onmouseout="this.style.background='#e87722'">Calculate My Roof Cost →</a>
    <div style="color:var(--muted);font-size:.88rem;">or call us directly: <a href="tel:+18059739515" style="color:var(--navy);font-weight:700;">(805) 973-9515</a></div>
  </div>
</div>


<!-- ──────────────────── FOOTER ───────────────── -->
<footer>
  <div class="footer-grid">
    <div class="footer-brand">
      <div class="logo-text">August Roofing <span>&amp; Solar</span></div>
      <p>Roofing and solar contractor proudly serving the greater Los Angeles area, Ventura County, and Santa Barbara County — including Malibu, Calabasas, Thousand Oaks, Pasadena, Simi Valley, Montecito, and more.</p>
      <a class="footer-phone" href="tel:+18059739515">(805) 973-9515</a>
      <div style="font-size:.82rem;">Mon–Fri 7am–6pm &bull; Sat 8am–4pm</div>
    </div>

    <div class="footer-col">
      <h4>Services</h4>
      <ul>
        <li><a href="#">Roof Replacement</a></li>
        <li><a href="#">Roof Repair</a></li>
        <li><a href="#">Solar Installation</a></li>
        <li><a href="#">Roof + Solar Bundles</a></li>
        <li><a href="#">Free Roof Inspection</a></li>
      </ul>
    </div>

    <div class="footer-col">
      <h4>Service Areas</h4>
      <ul>
        <li><a href="#">Beverly Hills / Hollywood</a></li>
        <li><a href="#">Malibu / Calabasas</a></li>
        <li><a href="#">Pasadena / Altadena</a></li>
        <li><a href="#">Santa Clarita / Porter Ranch</a></li>
        <li><a href="#">Thousand Oaks / Simi Valley</a></li>
        <li><a href="#">Camarillo / Moorpark</a></li>
        <li><a href="#">Montecito / Santa Barbara</a></li>
      </ul>
    </div>

    <div class="footer-col">
      <h4>Company</h4>
      <ul>
        <li><a href="#">About Us</a></li>
        <li><a href="#">Testimonials</a></li>
        <li><a href="#">Gallery</a></li>
        <li><a href="#">Blog</a></li>
        <li><a href="#">Contact</a></li>
      </ul>
    </div>
  </div>

  <div class="footer-bottom">
    <div>&copy; 2026 August Roofing &amp; Solar. All rights reserved. CA Lic #786740 — B, C-39, C-10</div>
    <div class="footer-bottom-links">
      <a href="#">Privacy Policy</a>
      <a href="#">Terms of Use</a>
      <a href="#">Sitemap</a>
    </div>
  </div>
</footer>


<!-- ──────────────────── SCRIPTS ──────────────── -->
<script>
  /* ── CALCULATOR ── */
  function calculateCost() {
    const sqft    = parseFloat(document.getElementById('sqft').value) || 0;
    const stories = parseFloat(document.getElementById('stories').value);
    const material = document.getElementById('material').value;
    const pitch    = document.getElementById('pitch').value;
    const region   = document.getElementById('region').value;
    const removal  = document.getElementById('removal').value;

    if (!sqft || sqft < 200) {
      alert('Please enter your home\'s square footage to get an estimate.');
      return;
    }

    // Roof area multiplier (roof is larger than floor area)
    const roofMult = { 1: 1.25, 2: 1.05, 3: 0.95 };
    const roofSqft = sqft * (roofMult[stories] || 1.25);

    // Base cost per sq ft (installed) — SoCal pricing
    const materialBase = {
      asphalt:  { lo: 8.50,  hi: 14.00 },
      tile:     { lo: 12.00, hi: 22.00 },
      metal:    { lo: 16.00, hi: 32.00 },
      coolroof: { lo: 9.00,  hi: 15.50 },
      slate:    { lo: 28.00, hi: 45.00 },
    };
    const base = materialBase[material] || materialBase.tile;

    // Pitch multiplier
    const pitchMult = { low: 0.92, medium: 1.0, steep: 1.28 };
    const pm = pitchMult[pitch] || 1.0;

    // Stories multiplier (additional risk/staging for upper floors)
    const storyMult = { 1: 1.0, 2: 1.12, 3: 1.22 };
    const sm = storyMult[stories] || 1.0;

    // Region multiplier
    const regionMult = { la: 1.14, sfv: 1.08, conejo: 1.10, vc: 1.06, sb: 1.12 };
    const rm = regionMult[region] || 1.08;

    // Removal cost
    const removalCost = removal === 'yes' ? roofSqft * 1.60 : (removal === 'unknown' ? roofSqft * 0.80 : 0);

    // Calculate
    const lo = Math.round((roofSqft * base.lo * pm * sm * rm + removalCost) / 100) * 100;
    const hi = Math.round((roofSqft * base.hi * pm * sm * rm + removalCost) / 100) * 100;

    // Display
    const fmt = n => '$' + n.toLocaleString('en-US');
    document.getElementById('resultRange').textContent = fmt(lo) + ' – ' + fmt(hi);

    const matNames = { asphalt: 'Architectural Asphalt', tile: 'Concrete / Clay Tile', metal: 'Metal Roofing', coolroof: 'Cool Roof', slate: 'Natural Slate' };
    const regionNames = { la: 'Los Angeles Area', sfv: 'San Fernando Valley', conejo: 'Conejo Valley / Calabasas', vc: 'Ventura County', sb: 'Santa Barbara County / Montecito' };

    document.getElementById('resultNote').textContent =
      'Estimate for a ' + Math.round(roofSqft).toLocaleString() + ' sq. ft. ' + matNames[material] + ' roof in the ' + regionNames[region] + '. Includes materials, labor, and tear-off. Permits not included.';

    document.getElementById('resultBreakdown').innerHTML =
      '<div class="rb-item">Roof area (est.): <span>' + Math.round(roofSqft).toLocaleString() + ' sq. ft.</span></div>' +
      '<div class="rb-item">Material: <span>' + matNames[material] + '</span></div>' +
      '<div class="rb-item">Pitch factor: <span>' + (pitch === 'steep' ? 'Steep (+28%)' : pitch === 'low' ? 'Low/Flat (-8%)' : 'Standard') + '</span></div>' +
      '<div class="rb-item">Tear-off included: <span>' + (removal === 'yes' ? 'Yes' : removal === 'unknown' ? 'Allowance added' : 'No') + '</span></div>';

    const result = document.getElementById('calcResult');
    result.classList.add('visible');
    result.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
  }

  /* ── FAQ ACCORDION ── */
  function toggleFaq(btn) {
    const answer = btn.nextElementSibling;
    const isOpen = btn.classList.contains('open');
    // Close all
    document.querySelectorAll('.faq-q.open').forEach(b => { b.classList.remove('open'); b.nextElementSibling.classList.remove('open'); });
    // Open clicked (if it was closed)
    if (!isOpen) { btn.classList.add('open'); answer.classList.add('open'); }
  }

  /* ── ENTER key in calculator ── */
  document.querySelectorAll('.calc-wrapper input, .calc-wrapper select').forEach(el => {
    el.addEventListener('keydown', e => { if (e.key === 'Enter') calculateCost(); });
  });
</script>

</div><!-- #aug-rc-wrap -->
<?php wp_footer(); ?>
</body>
</html>