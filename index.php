<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <title>FORMÉ STUDIO | Designer Chairs & Seating</title>
  <script>var domainName = window.location.hostname, siteName = 'Formé Studio';</script>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,700;1,400;1,700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }

    :root {
      --bg: #0e0c0a;
      --surface: #141210;
      --surface-elevated: #1c1916;
      --text: #ede8e0;
      --text-soft: #8a7f70;
      --text-muted: #3a3228;
      --accent: #b09060;
      --accent-glow: #d4b07a;
      --accent-deep: #7a6030;
      --accent-subtle: #1c1710;
      --teal: #4a8a80;
      --teal-light: #6ab0a4;
      --border-light: #262018;
      --shadow-sm: 0 12px 32px rgba(0,0,0,0.8);
      --shadow-lg: 0 30px 60px rgba(0,0,0,0.9);
      --glow: 0 0 22px rgba(176,144,96,0.3);
      --transition: 0.35s cubic-bezier(0.25, 0.46, 0.45, 0.94);
    }

    [data-theme="light"] {
      --bg: #f8f5f0;
      --surface: #fff;
      --surface-elevated: #faf7f3;
      --text: #1a1510;
      --text-soft: #6a5c48;
      --text-muted: #c8bca8;
      --accent: #9a7840;
      --accent-glow: #b8943a;
      --accent-deep: #7a6020;
      --accent-subtle: #f5eedd;
      --teal: #3a7a70;
      --teal-light: #5a9a90;
      --border-light: #e8dfd0;
      --shadow-sm: 0 8px 24px rgba(0,0,0,0.06);
      --shadow-lg: 0 24px 48px rgba(0,0,0,0.1);
      --glow: 0 0 14px rgba(154,120,64,0.2);
    }

    body {
      background: var(--bg);
      color: var(--text);
      font-family: 'DM Sans', sans-serif;
      scroll-behavior: smooth;
      line-height: 1.5;
    }

    ::-webkit-scrollbar { width: 4px; }
    ::-webkit-scrollbar-track { background: var(--surface); }
    ::-webkit-scrollbar-thumb { background: var(--accent); border-radius: 20px; }

    /* PAGE SYSTEM */
    .page { display: none; }
    .page.active { display: block; }

    /* HEADER */
    .fm-header {
      position: fixed; width: 100%; top: 0; z-index: 1000;
      background: rgba(14,12,10,0.94);
      backdrop-filter: blur(18px);
      border-bottom: 1px solid var(--border-light);
      transition: var(--transition);
    }
    [data-theme="light"] .fm-header { background: rgba(248,245,240,0.96); }

    .nav-container {
      max-width: 1400px; margin: 0 auto; padding: 0.9rem 2.5rem;
      display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;
    }

    .brand {
      font-family: 'Playfair Display', serif;
      font-size: 1.7rem; font-weight: 700; letter-spacing: 0.12em;
      background: linear-gradient(135deg, var(--accent-glow) 20%, var(--accent) 60%, var(--teal-light) 100%);
      -webkit-background-clip: text; background-clip: text; color: transparent;
      cursor: pointer;
    }
    .brand-tagline { font-size: 0.48rem; letter-spacing: 4px; text-transform: uppercase; color: var(--text-soft); display: block; margin-top: -2px; }

    .nav-links {
      display: flex; gap: 2.5rem; font-size: 0.68rem;
      text-transform: uppercase; font-weight: 500; letter-spacing: 2.5px;
    }
    .nav-links a { color: var(--text-soft); text-decoration: none; transition: 0.2s; cursor: pointer; }
    .nav-links a:hover { color: var(--accent-glow); }

    .utility-actions { display: flex; gap: 1.5rem; align-items: center; }
    #themeToggle { background: none; border: none; font-size: 1.1rem; cursor: pointer; color: var(--text-soft); }

    .cart-icon { position: relative; cursor: pointer; font-size: 1.15rem; display: flex; align-items: center; gap: 6px; color: var(--text-soft); transition: 0.2s; }
    .cart-icon:hover { color: var(--accent-glow); }
    .cart-count { background: var(--teal); color: #fff; font-size: 0.52rem; font-weight: 700; border-radius: 50%; width: 16px; height: 16px; display: inline-flex; align-items: center; justify-content: center; position: absolute; top: -7px; right: -10px; }

    /* HERO */
    .hero {
      min-height: 92vh; display: flex; align-items: center; position: relative;
      background-image: url('https://images.unsplash.com/photo-1586023492125-27b2c045efd7?q=80&w=2158&auto=format&fit=crop');
      background-size: cover; background-position: 50% 40%;
    }
    .hero::before {
      content: ''; position: absolute; inset: 0;
      background: linear-gradient(110deg, rgba(14,12,10,0.93) 32%, rgba(0,0,0,0.42) 80%); z-index: 1;
    }
    .hero-content { position: relative; z-index: 2; max-width: 640px; padding: 0 6%; }
    .hero-sub { font-size: 0.63rem; letter-spacing: 6px; text-transform: uppercase; font-weight: 400; margin-bottom: 1.2rem; color: var(--teal-light); opacity: 0.9; }
    .hero-title {
      font-family: 'Playfair Display', serif;
      font-size: clamp(3rem, 7vw, 5.8rem); font-weight: 400; line-height: 1.06;
      margin-bottom: 1.4rem; color: #fff; font-style: italic;
    }
    .hero-title strong { font-weight: 700; font-style: normal; color: var(--accent-glow); }
    .hero-offer {
      font-size: 0.7rem; font-weight: 400; margin-bottom: 2rem;
      border-left: 2px solid var(--teal); padding: 0.6rem 1rem;
      background: rgba(0,0,0,0.45); backdrop-filter: blur(2px); display: inline-block;
      letter-spacing: 0.5px; color: var(--text-soft);
    }
    .hero-offer strong { color: var(--accent-glow); }

    .btn-primary {
      background: var(--accent); color: #0e0c0a; border: none;
      padding: 0.9rem 2.4rem; font-size: 0.68rem; font-weight: 600;
      text-transform: uppercase; letter-spacing: 2.5px; cursor: pointer;
      transition: var(--transition); display: inline-block; text-decoration: none;
      font-family: 'DM Sans', sans-serif;
    }
    .btn-primary:hover { background: var(--accent-glow); transform: translateY(-2px); box-shadow: 0 8px 24px rgba(176,144,96,0.4); }

    /* COLLECTION */
    .collection-header {
      max-width: 1400px; margin: 5rem auto 1.5rem auto; padding: 0 2.5rem;
      display: flex; justify-content: space-between; align-items: flex-end;
      flex-wrap: wrap; border-bottom: 1px solid var(--border-light); padding-bottom: 1.5rem;
    }
    .collection-header h2 {
      font-family: 'Playfair Display', serif; font-size: 2.2rem; font-weight: 500; font-style: italic;
      background: linear-gradient(135deg, var(--accent-glow), var(--accent));
      -webkit-background-clip: text; background-clip: text; color: transparent;
    }
    .collection-header p { color: var(--text-muted); font-size: 0.65rem; letter-spacing: 2px; text-transform: uppercase; }

    /* GRID */
    .grid-shop {
      max-width: 1400px; margin: 2rem auto 6rem auto; padding: 0 2.5rem;
      display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 2rem;
    }

    .product-card {
      background: var(--surface); transition: var(--transition);
      box-shadow: var(--shadow-sm); border: 1px solid var(--border-light); overflow: hidden;
    }
    .product-card:hover { transform: translateY(-5px); border-color: var(--accent); box-shadow: var(--glow); }

    .card-img { position: relative; aspect-ratio: 1 / 1.05; overflow: hidden; background: #1a1610; }
    .card-img img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.6s ease; }
    .product-card:hover .card-img img { transform: scale(1.05); }

    .badge {
      position: absolute; top: 12px; left: 12px;
      background: var(--teal); color: #fff;
      font-size: 0.52rem; font-weight: 700; letter-spacing: 1.5px; text-transform: uppercase;
      padding: 0.3rem 0.6rem;
    }
    .badge.badge-gold { background: var(--accent-deep); }

    .quick-add-layer {
      position: absolute; bottom: 0; left: 0; right: 0;
      background: linear-gradient(to top, rgba(14,12,10,0.95), transparent);
      padding: 1rem; opacity: 0; transition: 0.3s; text-align: center;
    }
    .product-card:hover .quick-add-layer { opacity: 1; }

    .add-to-cart-btn {
      background: var(--accent); border: none; width: 85%; padding: 0.68rem;
      font-size: 0.62rem; font-weight: 600; text-transform: uppercase; letter-spacing: 2px;
      cursor: pointer; color: #0e0c0a; transition: 0.2s; font-family: 'DM Sans', sans-serif;
    }
    .add-to-cart-btn:hover { background: var(--accent-glow); }

    .product-info { padding: 1.2rem; display: flex; justify-content: space-between; align-items: flex-start; }
    .product-details h4 { font-size: 0.52rem; font-weight: 500; text-transform: uppercase; color: var(--teal-light); letter-spacing: 2.5px; }
    .product-details h3 { font-family: 'Playfair Display', serif; font-size: 1rem; font-weight: 500; margin-top: 4px; line-height: 1.3; }
    .price-block { text-align: right; }
    .current-price { font-weight: 600; font-size: 1rem; color: var(--accent-glow); }
    .old-price { font-size: 0.7rem; text-decoration: line-through; color: var(--text-muted); margin-left: 0.3rem; }

    /* CART OVERLAY */
    .cart-overlay { position: fixed; inset: 0; z-index: 2000; background: rgba(0,0,0,0.9); backdrop-filter: blur(10px); visibility: hidden; opacity: 0; transition: 0.3s ease; }
    .cart-overlay.active { visibility: visible; opacity: 1; }
    .cart-sidebar { position: fixed; top: 0; right: 0; width: 100%; max-width: 480px; height: 100vh; background: var(--surface); border-left: 1px solid var(--accent); transform: translateX(100%); transition: transform 0.35s cubic-bezier(0.2,0.9,0.4,1.1); display: flex; flex-direction: column; }
    .cart-overlay.active .cart-sidebar { transform: translateX(0); }
    .cart-header { padding: 1.5rem; border-bottom: 1px solid var(--border-light); display: flex; justify-content: space-between; align-items: center; }
    .cart-header h3 { font-family: 'Playfair Display', serif; font-size: 1.5rem; font-weight: 500; font-style: italic; background: linear-gradient(135deg, var(--accent-glow), var(--accent)); -webkit-background-clip: text; background-clip: text; color: transparent; }
    .close-cart { background: none; border: none; font-size: 1.1rem; cursor: pointer; color: var(--text-muted); }
    .cart-items { flex: 1; overflow-y: auto; padding: 1.2rem; display: flex; flex-direction: column; gap: 1rem; }
    .cart-item { display: flex; gap: 1rem; padding: 0.8rem; background: var(--surface-elevated); border: 1px solid var(--border-light); position: relative; }
    .cart-item-img { width: 70px; height: 80px; object-fit: cover; }
    .cart-item-details { flex: 1; }
    .cart-item-name { font-family: 'Playfair Display', serif; font-weight: 500; font-size: 0.9rem; }
    .cart-item-price { font-size: 0.75rem; color: var(--accent-glow); font-weight: 600; }
    .cart-item-quantity { display: flex; align-items: center; gap: 10px; margin-top: 8px; }
    .quantity-btn { background: var(--accent-subtle); border: 1px solid var(--border-light); width: 26px; height: 26px; cursor: pointer; font-weight: 600; color: var(--accent); }
    .remove-item { position: absolute; top: 8px; right: 10px; background: none; border: none; color: var(--text-muted); cursor: pointer; }
    .cart-footer { padding: 1.5rem; border-top: 1px solid var(--border-light); }
    .cart-total { display: flex; justify-content: space-between; font-weight: 600; margin-bottom: 1rem; font-family: 'Playfair Display', serif; font-size: 1.3rem; }
    .checkout-btn { width: 100%; background: var(--accent); color: #0e0c0a; border: none; padding: 0.9rem; font-weight: 600; text-transform: uppercase; letter-spacing: 2px; cursor: pointer; font-family: 'DM Sans', sans-serif; font-size: 0.72rem; transition: 0.2s; }
    .checkout-btn:hover { background: var(--accent-glow); }
    .empty-cart { text-align: center; padding: 2.5rem; color: var(--text-muted); font-family: 'Playfair Display', serif; font-style: italic; font-size: 1rem; }

    /* CHECKOUT PAGE */
    #checkoutPage { padding-top: 80px; min-height: 100vh; background: var(--bg); }
    .checkout-container {
      max-width: 1100px; margin: 0 auto; padding: 3rem 2.5rem;
      display: grid; grid-template-columns: 1fr 420px; gap: 3rem;
    }
    .checkout-back {
      display: inline-flex; align-items: center; gap: 0.6rem;
      font-size: 0.65rem; letter-spacing: 2px; text-transform: uppercase; color: var(--text-soft);
      cursor: pointer; background: none; border: none; font-family: 'DM Sans', sans-serif;
      margin-bottom: 2rem; transition: 0.2s;
    }
    .checkout-back:hover { color: var(--accent-glow); }

    .checkout-title {
      font-family: 'Playfair Display', serif; font-size: 2.2rem; font-weight: 400; font-style: italic;
      background: linear-gradient(135deg, var(--accent-glow), var(--accent));
      -webkit-background-clip: text; background-clip: text; color: transparent;
      margin-bottom: 2rem;
    }

    .checkout-section { margin-bottom: 2.5rem; }
    .checkout-section-title {
      font-size: 0.6rem; letter-spacing: 4px; text-transform: uppercase; color: var(--teal-light);
      margin-bottom: 1.2rem; padding-bottom: 0.6rem; border-bottom: 1px solid var(--border-light);
    }

    .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
    .form-group { display: flex; flex-direction: column; gap: 0.4rem; margin-bottom: 1rem; }
    .form-group label { font-size: 0.6rem; text-transform: uppercase; letter-spacing: 2px; color: var(--text-soft); }
    .form-group input, .form-group select {
      background: var(--surface-elevated); border: 1px solid var(--border-light);
      color: var(--text); padding: 0.75rem 1rem; font-size: 0.82rem; font-family: 'DM Sans', sans-serif;
      outline: none; transition: 0.2s;
    }
    .form-group input:focus, .form-group select:focus { border-color: var(--accent); }
    .form-group select option { background: var(--surface); }

    .payment-methods { display: flex; gap: 1rem; margin-bottom: 1.5rem; }
    .pay-method {
      flex: 1; padding: 0.8rem; border: 1px solid var(--border-light); cursor: pointer;
      display: flex; align-items: center; gap: 0.6rem; background: var(--surface-elevated);
      transition: 0.2s; font-size: 0.72rem; color: var(--text-soft);
    }
    .pay-method.selected { border-color: var(--accent); color: var(--accent-glow); }
    .pay-method i { font-size: 1rem; }

    .place-order-btn {
      width: 100%; background: var(--accent); color: #0e0c0a; border: none;
      padding: 1.1rem; font-weight: 700; text-transform: uppercase; letter-spacing: 3px;
      cursor: pointer; font-family: 'DM Sans', sans-serif; font-size: 0.72rem; transition: 0.2s;
      margin-top: 0.5rem;
    }
    .place-order-btn:hover { background: var(--accent-glow); transform: translateY(-1px); }

    /* ORDER SUMMARY PANEL */
    .order-summary-panel {
      background: var(--surface); border: 1px solid var(--border-light);
      padding: 1.8rem; height: fit-content; position: sticky; top: 110px;
    }
    .summary-title {
      font-family: 'Playfair Display', serif; font-size: 1.4rem; font-weight: 500; font-style: italic;
      color: var(--accent-glow); margin-bottom: 1.5rem; padding-bottom: 1rem;
      border-bottom: 1px solid var(--border-light);
    }
    .summary-item { display: flex; gap: 1rem; margin-bottom: 1.2rem; align-items: flex-start; }
    .summary-item-img { width: 60px; height: 60px; object-fit: cover; flex-shrink: 0; }
    .summary-item-info { flex: 1; }
    .summary-item-name { font-size: 0.8rem; font-weight: 500; line-height: 1.3; }
    .summary-item-meta { font-size: 0.65rem; color: var(--text-soft); margin-top: 3px; }
    .summary-item-price { font-size: 0.85rem; color: var(--accent-glow); font-weight: 600; }
    .summary-divider { border: none; border-top: 1px solid var(--border-light); margin: 1.2rem 0; }
    .summary-row { display: flex; justify-content: space-between; font-size: 0.78rem; color: var(--text-soft); margin-bottom: 0.5rem; }
    .summary-row.total { color: var(--text); font-weight: 700; font-size: 1rem; font-family: 'Playfair Display', serif; margin-top: 0.5rem; }
    .summary-promo { display: flex; gap: 0.5rem; margin-top: 1.2rem; }
    .promo-input { flex: 1; background: var(--surface-elevated); border: 1px solid var(--border-light); color: var(--text); padding: 0.6rem 0.8rem; font-size: 0.72rem; font-family: 'DM Sans', sans-serif; outline: none; }
    .promo-btn { background: var(--teal); color: #fff; border: none; padding: 0.6rem 1rem; font-size: 0.62rem; letter-spacing: 1.5px; text-transform: uppercase; cursor: pointer; font-family: 'DM Sans', sans-serif; transition: 0.2s; }
    .promo-btn:hover { background: var(--teal-light); }

    /* ORDER CONFIRMED PAGE */
    #confirmedPage { padding-top: 80px; min-height: 100vh; display: none; background: var(--bg); }
    #confirmedPage.active { display: block; }
    .confirmed-wrap {
      max-width: 680px; margin: 0 auto; padding: 5rem 2.5rem; text-align: center;
    }
    .confirmed-icon {
      width: 90px; height: 90px; border-radius: 50%;
      background: linear-gradient(135deg, var(--teal), var(--accent));
      display: flex; align-items: center; justify-content: center;
      margin: 0 auto 2.5rem; font-size: 2.2rem; color: #fff;
      animation: popIn 0.6s cubic-bezier(0.34,1.56,0.64,1) both;
    }
    @keyframes popIn { from { transform: scale(0); opacity: 0; } to { transform: scale(1); opacity: 1; } }
    .confirmed-badge {
      display: inline-block; font-size: 0.55rem; letter-spacing: 5px; text-transform: uppercase;
      color: var(--teal-light); border: 1px solid var(--teal); padding: 0.35rem 1.2rem;
      margin-bottom: 1.5rem; animation: fadeUp 0.5s 0.2s both;
    }
    .confirmed-title {
      font-family: 'Playfair Display', serif; font-size: clamp(2.4rem, 5vw, 3.6rem);
      font-weight: 400; font-style: italic; line-height: 1.1; margin-bottom: 1rem;
      animation: fadeUp 0.5s 0.3s both;
    }
    .confirmed-title span { color: var(--accent-glow); }
    .confirmed-sub {
      font-size: 0.85rem; color: var(--text-soft); line-height: 1.8; margin-bottom: 2.5rem;
      animation: fadeUp 0.5s 0.4s both;
    }
    @keyframes fadeUp { from { transform: translateY(20px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }

    .order-details-card {
      background: var(--surface); border: 1px solid var(--border-light);
      padding: 2rem; margin-bottom: 2.5rem; text-align: left;
      animation: fadeUp 0.5s 0.5s both;
    }
    .order-details-card h4 {
      font-size: 0.58rem; letter-spacing: 4px; text-transform: uppercase; color: var(--teal-light);
      margin-bottom: 1.2rem; padding-bottom: 0.8rem; border-bottom: 1px solid var(--border-light);
    }
    .order-detail-row { display: flex; justify-content: space-between; font-size: 0.8rem; margin-bottom: 0.7rem; }
    .order-detail-row span:first-child { color: var(--text-soft); }
    .order-detail-row span:last-child { font-weight: 500; color: var(--text); }

    .confirmed-items {
      background: var(--surface-elevated); border: 1px solid var(--border-light);
      padding: 1.5rem; margin-bottom: 2.5rem; text-align: left;
      animation: fadeUp 0.5s 0.6s both;
    }
    .confirmed-items h4 {
      font-size: 0.58rem; letter-spacing: 4px; text-transform: uppercase; color: var(--accent);
      margin-bottom: 1.2rem;
    }
    .conf-item { display: flex; gap: 1rem; align-items: center; padding: 0.7rem 0; border-bottom: 1px solid var(--border-light); }
    .conf-item:last-child { border-bottom: none; }
    .conf-item img { width: 50px; height: 50px; object-fit: cover; }
    .conf-item-name { flex: 1; font-size: 0.82rem; font-weight: 500; }
    .conf-item-qty { font-size: 0.7rem; color: var(--text-soft); }
    .conf-item-price { font-size: 0.85rem; color: var(--accent-glow); font-weight: 600; }

    .continue-shopping-btn {
      background: none; border: 2px solid var(--accent); color: var(--accent-glow);
      padding: 0.9rem 2.8rem; font-size: 0.68rem; font-weight: 600; letter-spacing: 2.5px;
      text-transform: uppercase; cursor: pointer; font-family: 'DM Sans', sans-serif;
      transition: 0.2s; animation: fadeUp 0.5s 0.7s both;
    }
    .continue-shopping-btn:hover { background: var(--accent); color: #0e0c0a; }

    /* FOOTER */
    footer { background: var(--surface-elevated); margin-top: 3rem; padding: 3rem 1.5rem; border-top: 1px solid var(--border-light); text-align: center; }
    .footer-brand { font-family: 'Playfair Display', serif; font-size: 2.2rem; font-weight: 700; letter-spacing: 0.1em; background: linear-gradient(135deg, var(--accent-glow), var(--accent)); -webkit-background-clip: text; background-clip: text; color: transparent; }
    .footer-motto { font-size: 0.58rem; letter-spacing: 4px; margin-top: 0.8rem; color: var(--text-muted); text-transform: uppercase; }

    /* ENTRY MODAL */
    .modal-overlay { position: fixed; inset: 0; z-index: 9000; background: rgba(0,0,0,0.96); backdrop-filter: blur(20px); display: flex; align-items: center; justify-content: center; padding: 1rem; }
    .entry-modal { background: var(--surface); border: 1px solid var(--accent); padding: 3.5rem 3rem; max-width: 440px; width: 100%; text-align: center; position: relative; }
    .modal-icon { font-size: 2.5rem; margin-bottom: 1.2rem; color: var(--accent-glow); }
    .entry-modal h2 { font-family: 'Playfair Display', serif; font-size: 2rem; font-weight: 400; font-style: italic; color: var(--text); margin-bottom: 0.5rem; letter-spacing: 0.1em; }
    .btn-modal-secondary { background: none; border: 1px solid var(--border-light); color: var(--text-soft); padding: 0.75rem 1.5rem; cursor: pointer; font-size: 0.65rem; letter-spacing: 1.5px; text-transform: uppercase; transition: 0.2s; font-family: 'DM Sans', sans-serif; }
    .btn-modal-secondary:hover { border-color: var(--accent); color: var(--accent-glow); }

    /* LEGAL */
    .legal-tab { background: none; border: 1px solid var(--border-light); color: var(--text-soft); padding: 0.4rem 0.9rem; cursor: pointer; font-size: 0.58rem; text-transform: uppercase; letter-spacing: 1.5px; transition: 0.2s; font-family: 'DM Sans', sans-serif; }
    .legal-tab.active, .legal-tab:hover { border-color: var(--accent); color: var(--accent-glow); }
    #legalContent h2 { font-family: 'Playfair Display', serif; font-weight: 500; color: var(--accent-glow); margin: 1.5rem 0 0.8rem; font-size: 1.2rem; }
    #legalContent p, #legalContent li { color: var(--text-soft); }
    #legalContent ul { padding-left: 1.5rem; }
    #legalContent strong { color: var(--text); }

    @media (max-width: 900px) {
      .checkout-container { grid-template-columns: 1fr; }
      .order-summary-panel { position: static; }
    }
    @media (max-width: 700px) {
      .nav-container { padding: 0.8rem 1rem; }
      .grid-shop { padding: 0 1rem; gap: 1.2rem; }
      .nav-links { display: none; }
      .form-row { grid-template-columns: 1fr; }
      .checkout-container { padding: 2rem 1.2rem; }
      .payment-methods { flex-direction: column; }
    }
  </style>

  <!-- 100% privacy-first analytics -->
<script async src="https://scripts.simpleanalyticscdn.com/latest.js"></script>

  
</head>
<body>

<!-- ENTRY MODAL -->
<div id="entryModal" class="modal-overlay">
  <div class="entry-modal">
    <div class="modal-icon"><i class="fa-solid fa-couch"></i></div>
    <h2><script>document.write(siteName)</script></h2>
    <p style="color:var(--text-soft); margin: 1rem 0 1.8rem; font-size:0.85rem; line-height:1.7;">Where form meets function. Curated designer chairs for every space.</p>
    <div style="display:flex; gap:0.8rem; justify-content:center;">
      <button id="enterBtn" class="btn-primary" style="padding:0.75rem 2rem;">Explore Collection</button>
      <button id="laterBtn" class="btn-modal-secondary">Browse First</button>
    </div>
    <button id="closeModalBtn" style="position:absolute;top:18px;right:20px;background:none;border:none;color:var(--text-muted);font-size:1.2rem;cursor:pointer;">✕</button>
  </div>
</div>

<header class="fm-header">
  <div class="nav-container">
    <div class="brand" onclick="goToPage('shopPage')">
      <script>document.write(siteName.toUpperCase())</script>
      <span class="brand-tagline">Designer Seating</span>
    </div>
    <nav class="nav-links">
      <a onclick="goToPage('shopPage')">Dining Chairs</a>
      <a onclick="goToPage('shopPage')">Lounge</a>
      <a onclick="goToPage('shopPage')">Office</a>
      <a onclick="goToPage('shopPage')">Accent</a>
    </nav>
    <div class="utility-actions">
      <button id="themeToggle">🌙</button>
      <div class="cart-icon" id="cartIcon">
        <i class="fas fa-shopping-bag"></i>
        <span class="cart-count" id="cartCount">0</span>
      </div>
    </div>
  </div>
</header>

<!-- SHOP PAGE -->
<div id="shopPage" class="page active">
  <main>
    <section class="hero">
      <div class="hero-content">
        <div class="hero-sub">2026 · Curated Collection</div>
        <h1 class="hero-title">Sit in <br /><strong>pure design</strong></h1>
        <div class="hero-offer"><strong>Summer Edit:</strong> Free delivery on all orders + 15% off first purchase</div>
        <a href="#shop" class="btn-primary">Shop Chairs →</a>
      </div>
    </section>

    <div class="collection-header" id="shop">
      <h2>Curated Seating</h2>
      <p>14 designer chairs · handpicked for form & function</p>
    </div>
    <div class="grid-shop" id="productGrid"></div>
  </main>

  <footer>
    <div class="footer-brand"><script>document.write(siteName.toUpperCase())</script></div>
    <div class="footer-motto">Form · Function · Forever</div>
    <p style="font-size:0.58rem; margin-top:1.5rem; opacity:0.45;">© 2026 <script>document.write(siteName)</script> — All rights reserved.</p>
    <div style="margin-top:1.2rem; display:flex; gap:1.5rem; justify-content:center; flex-wrap:wrap;">
      <a href="#" onclick="openLegal('privacy');return false;" style="font-size:0.58rem;opacity:0.55;color:var(--text-soft);text-decoration:none;letter-spacing:1px;text-transform:uppercase;">Privacy Policy</a>
      <a href="#" onclick="openLegal('terms');return false;" style="font-size:0.58rem;opacity:0.55;color:var(--text-soft);text-decoration:none;letter-spacing:1px;text-transform:uppercase;">Terms of Service</a>
      <a href="#" onclick="openLegal('returns');return false;" style="font-size:0.58rem;opacity:0.55;color:var(--text-soft);text-decoration:none;letter-spacing:1px;text-transform:uppercase;">Return Policy</a>
    </div>
  </footer>
</div>

<!-- CHECKOUT PAGE -->
<div id="checkoutPage" class="page">
  <div class="checkout-container">
    <div>
      <button class="checkout-back" onclick="goToPage('shopPage')"><i class="fas fa-arrow-left"></i> Back to shop</button>
      <div class="checkout-title">Checkout</div>

      <div class="checkout-section">
        <div class="checkout-section-title">Delivery Information</div>
        <div class="form-row">
          <div class="form-group"><label>First Name</label><input type="text" id="fname" placeholder="James"></div>
          <div class="form-group"><label>Last Name</label><input type="text" id="lname" placeholder="Mercer"></div>
        </div>
        <div class="form-group"><label>Email Address</label><input type="email" id="email" placeholder="james@example.com"></div>
        <div class="form-group"><label>Phone Number</label><input type="tel" id="phone" placeholder="+1 (555) 000-0000"></div>
        <div class="form-group"><label>Street Address</label><input type="text" id="address" placeholder="12 Oak Lane, Suite 4"></div>
        <div class="form-row">
          <div class="form-group"><label>City</label><input type="text" id="city" placeholder="New York"></div>
          <div class="form-group"><label>Postal Code</label><input type="text" id="postal" placeholder="10001"></div>
        </div>
        <div class="form-group">
          <label>Country</label>
          <select id="country">
            <option>United States</option>
            <option>United Kingdom</option>
            <option>Canada</option>
            <option>Australia</option>
            <option>Germany</option>
            <option>France</option>
            <option>India</option>
            <option>Other</option>
          </select>
        </div>
      </div>

      <div class="checkout-section">
        <div class="checkout-section-title">Payment Method</div>
        <div class="payment-methods">
          <div class="pay-method selected" data-method="card" onclick="selectPayMethod(this)">
            <i class="fas fa-credit-card"></i> Credit Card
          </div>
          <div class="pay-method" data-method="paypal" onclick="selectPayMethod(this)">
            <i class="fab fa-paypal"></i> PayPal
          </div>
          <div class="pay-method" data-method="apple" onclick="selectPayMethod(this)">
            <i class="fab fa-apple-pay"></i> Apple Pay
          </div>
        </div>

        <div id="cardFields">
          <div class="form-group"><label>Card Number</label><input type="text" placeholder="1234  5678  9012  3456" maxlength="19"></div>
          <div class="form-row">
            <div class="form-group"><label>Expiry Date</label><input type="text" placeholder="MM / YY"></div>
            <div class="form-group"><label>CVV</label><input type="text" placeholder="•••" maxlength="4"></div>
          </div>
          <div class="form-group"><label>Name on Card</label><input type="text" placeholder="James Mercer"></div>
        </div>
      </div>

      <button class="place-order-btn" id="placeOrderBtn">
        Place Order — Confirm &amp; Pay →
      </button>
    </div>

    <!-- ORDER SUMMARY -->
    <div class="order-summary-panel">
      <div class="summary-title">Your Order</div>
      <div id="summaryItems"></div>
      <hr class="summary-divider">
      <div class="summary-row"><span>Subtotal</span><span id="summarySubtotal">$0.00</span></div>
      <div class="summary-row"><span>Shipping</span><span style="color:var(--teal-light)">Free</span></div>
      <div class="summary-row"><span>Tax (8%)</span><span id="summaryTax">$0.00</span></div>
      <hr class="summary-divider">
      <div class="summary-row total"><span>Total</span><span id="summaryTotal">$0.00</span></div>
      <div class="summary-promo">
        <input class="promo-input" placeholder="Promo code" id="promoInput">
        <button class="promo-btn" onclick="applyPromo()">Apply</button>
      </div>
      <div id="promoMsg" style="font-size:0.65rem;margin-top:0.5rem;color:var(--teal-light);"></div>
    </div>
  </div>
</div>

<!-- ORDER CONFIRMED PAGE -->
<div id="confirmedPage">
  <div class="confirmed-wrap">
    <div class="confirmed-icon"><i class="fas fa-check"></i></div>
    <div class="confirmed-badge">Order Confirmed</div>
    <h1 class="confirmed-title">Thank you for<br><span>your order!</span></h1>
    <p class="confirmed-sub">Your designer chairs are being prepared with care. You'll receive a shipping confirmation shortly. Great taste is on its way.</p>

    <div class="order-details-card">
      <h4>Order Details</h4>
      <div class="order-detail-row"><span>Order Number</span><span id="confOrderNum">#FM-00000</span></div>
      <div class="order-detail-row"><span>Delivery to</span><span id="confName">—</span></div>
      <div class="order-detail-row"><span>Address</span><span id="confAddress">—</span></div>
      <div class="order-detail-row"><span>Estimated Delivery</span><span>5–8 Business Days</span></div>
      <div class="order-detail-row"><span>Payment</span><span id="confPayment">Card</span></div>
      <div class="order-detail-row" style="margin-top:0.5rem; padding-top:0.5rem; border-top:1px solid var(--border-light);">
        <span style="font-weight:600">Total Charged</span>
        <span id="confTotal" style="color:var(--accent-glow); font-weight:700; font-family:'Playfair Display',serif; font-size:1.1rem;">$0.00</span>
      </div>
    </div>

    <div class="confirmed-items">
      <h4>Items Ordered</h4>
      <div id="confItems"></div>
    </div>

    <button class="continue-shopping-btn" onclick="continueShopping()">
      Continue Shopping →
    </button>
  </div>
</div>

<!-- CART OVERLAY -->
<div id="cartOverlay" class="cart-overlay">
  <div class="cart-sidebar">
    <div class="cart-header">
      <h3>Your Cart</h3>
      <button class="close-cart" id="closeCartBtn"><i class="fas fa-times"></i></button>
    </div>
    <div class="cart-items" id="cartItemsContainer">
      <div class="empty-cart">Your cart is empty — explore our chairs.</div>
    </div>
    <div class="cart-footer" id="cartFooter" style="display:none;">
      <div class="cart-total"><span>Cart Total</span><span id="cartTotalPrice">$0.00</span></div>
      <button class="checkout-btn" id="checkoutBtn">Proceed to Checkout →</button>
    </div>
  </div>
</div>

<!-- LEGAL MODAL -->
<div id="legalOverlay" style="position:fixed;inset:0;z-index:3000;background:rgba(0,0,0,0.96);backdrop-filter:blur(14px);display:none;align-items:center;justify-content:center;padding:1rem;" onclick="if(event.target===this)closeLegal()">
  <div style="background:var(--surface);border:1px solid var(--accent);max-width:720px;width:100%;max-height:88vh;display:flex;flex-direction:column;overflow:hidden;">
    <div style="padding:1.2rem 1.5rem;border-bottom:1px solid var(--border-light);display:flex;justify-content:space-between;align-items:center;flex-shrink:0;">
      <div style="display:flex;gap:0.5rem;">
        <button onclick="openLegal('privacy')" id="tab-privacy" class="legal-tab">Privacy Policy</button>
        <button onclick="openLegal('terms')" id="tab-terms" class="legal-tab">Terms of Service</button>
        <button onclick="openLegal('returns')" id="tab-returns" class="legal-tab">Returns</button>
      </div>
      <button onclick="closeLegal()" style="background:none;border:none;font-size:1.2rem;cursor:pointer;color:var(--text-muted);">✕</button>
    </div>
    <div id="legalContent" style="overflow-y:auto;padding:2rem 1.8rem;flex:1;font-size:0.82rem;line-height:1.8;color:var(--text-soft);"></div>
  </div>
</div>

<script>
const products = [
  { id:1, name:"Arc Lounge Chair", category:"LOUNGE", original:899, discountPrice:719, img:"https://images.unsplash.com/photo-1555041469-a586c61ea9bc?q=80&w=600&auto=format&fit=crop", alt:"lounge chair", badge:"Bestseller" },
  { id:2, name:"Linen Dining Chair — Set of 2", category:"DINING", original:549, discountPrice:429, img:"https://images.unsplash.com/photo-1506439773649-6e0eb8cfb237?q=80&w=600&auto=format&fit=crop", alt:"dining chairs" },
  { id:3, name:"Sculptural Accent Chair", category:"ACCENT", original:749, discountPrice:599, img:"https://images.unsplash.com/photo-1567538096630-e0c55bd6374c?q=80&w=600&auto=format&fit=crop", alt:"accent chair", badge:"New" },
  { id:4, name:"Walnut Rocking Chair", category:"LOUNGE", original:1099, discountPrice:879, img:"https://images.unsplash.com/photo-1586023492125-27b2c045efd7?q=80&w=600&auto=format&fit=crop", alt:"rocking chair" },
  { id:5, name:"Mid-Century Armchair", category:"CLASSIC", original:849, discountPrice:679, img:"https://images.unsplash.com/photo-1493663284031-b7e3aefcae8e?q=80&w=600&auto=format&fit=crop", alt:"armchair", badge:"Editor's Pick" },
  { id:6, name:"Velvet Tub Chair", category:"ACCENT", original:699, discountPrice:559, img:"https://images.unsplash.com/photo-1558769132-cb1aea458c5e?q=80&w=600&auto=format&fit=crop", alt:"tub chair" },
  { id:7, name:"Woven Rattan Chair", category:"OUTDOOR", original:469, discountPrice:369, img:"https://images.unsplash.com/photo-1519710164239-da123dc03ef4?q=80&w=600&auto=format&fit=crop", alt:"rattan chair", badge:"Summer" },
  { id:8, name:"Ergonomic Task Chair", category:"OFFICE", original:799, discountPrice:639, img:"https://images.unsplash.com/photo-1591088398332-8a7791972843?q=80&w=600&auto=format&fit=crop", alt:"office chair" },
  { id:9, name:"Bouclé Wing Chair", category:"LOUNGE", original:929, discountPrice:739, img:"https://images.unsplash.com/photo-1524758631624-e2822e304c36?q=80&w=600&auto=format&fit=crop", alt:"wing chair", badge:"New" },
  { id:10, name:"Bentwood Café Chair", category:"DINING", original:299, discountPrice:239, img:"https://images.unsplash.com/photo-1530124566582-a618bc2615dc?q=80&w=600&auto=format&fit=crop", alt:"cafe chair" },
  { id:11, name:"Leather Club Chair", category:"CLASSIC", original:1249, discountPrice:999, img:"https://images.unsplash.com/photo-1561677843-39dee7a319ca?q=80&w=600&auto=format&fit=crop", alt:"club chair" },
  { id:12, name:"Minimalist Sled Chair", category:"DINING", original:389, discountPrice:309, img:"https://images.unsplash.com/photo-1517705008128-361805f42e86?q=80&w=600&auto=format&fit=crop", alt:"sled chair" },
  { id:13, name:"Papasan Bowl Chair", category:"LOUNGE", original:529, discountPrice:419, img:"https://images.unsplash.com/photo-1592078615290-033ee584e267?q=80&w=600&auto=format&fit=crop", alt:"papasan chair" },
  { id:14, name:"Designer Chair + Ottoman Set", category:"SET", original:1399, discountPrice:1099, img:"https://images.unsplash.com/photo-1540574163026-643ea20ade25?q=80&w=600&auto=format&fit=crop", alt:"chair ottoman set", badge:"Gift" }
];

let cart = [];
let selectedPayMethod = 'card';
let promoApplied = false;

const cartOverlay = document.getElementById('cartOverlay');
const cartIcon = document.getElementById('cartIcon');
const closeCartBtn = document.getElementById('closeCartBtn');
const cartItemsContainer = document.getElementById('cartItemsContainer');
const cartFooter = document.getElementById('cartFooter');
const cartTotalSpan = document.getElementById('cartTotalPrice');
const cartCountSpan = document.getElementById('cartCount');

function saveCart() { localStorage.setItem('forme_cart', JSON.stringify(cart)); }
function loadCart() { const s = localStorage.getItem('forme_cart'); if(s){cart=JSON.parse(s);renderCartUI();updateCartCount();} }
function updateCartCount() { cartCountSpan.innerText = cart.reduce((sum,i)=>sum+i.quantity,0); }

function renderCartUI() {
  if(!cartItemsContainer) return;
  if(cart.length===0){
    cartItemsContainer.innerHTML='<div class="empty-cart">Your cart is empty — explore our collection.</div>';
    cartFooter.style.display='none'; updateCartCount(); saveCart(); return;
  }
  cartFooter.style.display='block';
  let html='', total=0;
  cart.forEach(item => {
    total += item.price * item.quantity;
    html += `<div class="cart-item" data-id="${item.id}">
      <img class="cart-item-img" src="${item.img}" alt="${item.name}">
      <div class="cart-item-details">
        <div class="cart-item-name">${item.name}</div>
        <div class="cart-item-price">$${item.price.toFixed(2)}</div>
        <div class="cart-item-quantity">
          <button class="quantity-btn dec-qty" data-id="${item.id}">−</button>
          <span>${item.quantity}</span>
          <button class="quantity-btn inc-qty" data-id="${item.id}">+</button>
        </div>
      </div>
      <button class="remove-item" data-id="${item.id}"><i class="fas fa-trash-alt"></i></button>
    </div>`;
  });
  cartItemsContainer.innerHTML = html;
  cartTotalSpan.innerText = `$${total.toFixed(2)}`;
  document.querySelectorAll('.dec-qty').forEach(btn=>btn.addEventListener('click',()=>updateQuantity(parseInt(btn.dataset.id),-1)));
  document.querySelectorAll('.inc-qty').forEach(btn=>btn.addEventListener('click',()=>updateQuantity(parseInt(btn.dataset.id),1)));
  document.querySelectorAll('.remove-item').forEach(btn=>btn.addEventListener('click',()=>removeFromCart(parseInt(btn.dataset.id))));
  updateCartCount(); saveCart();
}

function updateQuantity(id,delta){
  const idx=cart.findIndex(i=>i.id===id);
  if(idx!==-1){ const nq=cart[idx].quantity+delta; if(nq<=0)cart.splice(idx,1); else cart[idx].quantity=nq; renderCartUI(); }
}
function removeFromCart(id){ cart=cart.filter(i=>i.id!==id); renderCartUI(); }

function addToCart(productId){
  const prod=products.find(p=>p.id===productId); if(!prod) return;
  const existing=cart.find(i=>i.id===productId);
  if(existing) existing.quantity+=1; else cart.push({id:prod.id,name:prod.name,price:prod.discountPrice,quantity:1,img:prod.img});
  renderCartUI(); updateCartCount();
  const btn=document.querySelector(`.add-btn-${productId}`);
  if(btn){const orig=btn.innerText; btn.innerText="✓ Added"; setTimeout(()=>btn.innerText=orig,800);}
  cartOverlay.classList.add('active');
}

function renderProducts(){
  const grid=document.getElementById('productGrid'); if(!grid) return; grid.innerHTML='';
  products.forEach(p=>{
    const disc=Math.round(((p.original-p.discountPrice)/p.original)*100);
    const card=document.createElement('div'); card.className='product-card';
    const badgeClass = p.badge==='Editor\'s Pick' ? 'badge badge-gold' : 'badge';
    card.innerHTML=`
      <div class="card-img">
        <img src="${p.img}" alt="${p.alt||p.name}" loading="lazy">
        ${p.badge?`<span class="${badgeClass}">${p.badge}</span>`:''}
        <div class="quick-add-layer">
          <button class="add-to-cart-btn add-btn-${p.id}" data-id="${p.id}">
            <i class="fas fa-couch"></i>&nbsp; Add to Cart
          </button>
        </div>
      </div>
      <div class="product-info">
        <div class="product-details">
          <h4>${p.category}</h4>
          <h3>${p.name}</h3>
        </div>
        <div class="price-block">
          <span class="current-price">$${p.discountPrice.toFixed(2)}</span>
          <span class="old-price">$${p.original.toFixed(2)}</span>
          <span style="font-size:0.55rem;color:var(--teal-light);display:block;">-${disc}%</span>
        </div>
      </div>`;
    grid.appendChild(card);
  });
  document.querySelectorAll('[class*="add-btn-"]').forEach(btn=>btn.addEventListener('click',(e)=>{e.preventDefault();addToCart(parseInt(btn.dataset.id));}));
}

// PAGE NAVIGATION
function goToPage(pageId) {
  document.querySelectorAll('.page').forEach(p=>p.classList.remove('active'));
  document.getElementById(pageId).classList.add('active');
  document.getElementById('confirmedPage').style.display = 'none';
  window.scrollTo({top:0, behavior:'smooth'});
}

function openCheckout() {
  cartOverlay.classList.remove('active');
  document.querySelectorAll('.page').forEach(p=>p.classList.remove('active'));
  document.getElementById('checkoutPage').classList.add('active');
  document.getElementById('confirmedPage').style.display = 'none';
  renderOrderSummary();
  window.scrollTo({top:0, behavior:'smooth'});
}

function renderOrderSummary() {
  const container = document.getElementById('summaryItems');
  let html = '';
  let subtotal = 0;
  cart.forEach(item => {
    subtotal += item.price * item.quantity;
    html += `<div class="summary-item">
      <img class="summary-item-img" src="${item.img}" alt="${item.name}">
      <div class="summary-item-info">
        <div class="summary-item-name">${item.name}</div>
        <div class="summary-item-meta">Qty: ${item.quantity}</div>
      </div>
      <div class="summary-item-price">$${(item.price * item.quantity).toFixed(2)}</div>
    </div>`;
  });
  container.innerHTML = html;
  const discount = promoApplied ? subtotal * 0.1 : 0;
  const discountedSub = subtotal - discount;
  const tax = discountedSub * 0.08;
  const total = discountedSub + tax;
  document.getElementById('summarySubtotal').innerText = `$${discountedSub.toFixed(2)}`;
  document.getElementById('summaryTax').innerText = `$${tax.toFixed(2)}`;
  document.getElementById('summaryTotal').innerText = `$${total.toFixed(2)}`;
}

function selectPayMethod(el) {
  document.querySelectorAll('.pay-method').forEach(m=>m.classList.remove('selected'));
  el.classList.add('selected');
  selectedPayMethod = el.dataset.method;
  document.getElementById('cardFields').style.display = selectedPayMethod === 'card' ? 'block' : 'none';
}

function applyPromo() {
  const code = document.getElementById('promoInput').value.trim().toUpperCase();
  const msg = document.getElementById('promoMsg');
  if(code === 'FORME10' && !promoApplied) {
    promoApplied = true;
    msg.innerText = '✓ Promo applied — 10% off!';
    msg.style.color = 'var(--teal-light)';
    renderOrderSummary();
  } else if(promoApplied) {
    msg.innerText = 'Promo already applied.';
    msg.style.color = 'var(--accent)';
  } else {
    msg.innerText = '✗ Invalid promo code.';
    msg.style.color = 'var(--rose, #c44)';
  }
}

function placeOrder() {
  const fname = document.getElementById('fname').value.trim();
  const lname = document.getElementById('lname').value.trim();
  const email = document.getElementById('email').value.trim();
  const address = document.getElementById('address').value.trim();
  const city = document.getElementById('city').value.trim();
  const postal = document.getElementById('postal').value.trim();

  if(!fname || !lname || !email || !address || !city || !postal) {
    alert('Please fill in all delivery information fields.');
    return;
  }
  if(cart.length === 0) { alert('Your cart is empty.'); return; }

  // Build confirmation data
  const subtotal = cart.reduce((sum,i)=>sum+i.price*i.quantity,0);
  const discount = promoApplied ? subtotal * 0.1 : 0;
  const discountedSub = subtotal - discount;
  const tax = discountedSub * 0.08;
  const total = discountedSub + tax;
  const orderNum = '#FM-' + Math.floor(10000 + Math.random() * 90000);
  const payLabels = { card:'Credit Card', paypal:'PayPal', apple:'Apple Pay' };

  // Fill confirmed page
  document.getElementById('confOrderNum').innerText = orderNum;
  document.getElementById('confName').innerText = `${fname} ${lname}`;
  document.getElementById('confAddress').innerText = `${address}, ${city} ${postal}`;
  document.getElementById('confPayment').innerText = payLabels[selectedPayMethod] || 'Card';
  document.getElementById('confTotal').innerText = `$${total.toFixed(2)}`;

  let itemsHtml = '';
  cart.forEach(item => {
    itemsHtml += `<div class="conf-item">
      <img src="${item.img}" alt="${item.name}">
      <div class="conf-item-name">${item.name}</div>
      <div class="conf-item-qty">×${item.quantity}</div>
      <div class="conf-item-price">$${(item.price*item.quantity).toFixed(2)}</div>
    </div>`;
  });
  document.getElementById('confItems').innerHTML = itemsHtml;

  // Clear cart and show confirmed page
  cart = [];
  promoApplied = false;
  renderCartUI();

  document.querySelectorAll('.page').forEach(p=>p.classList.remove('active'));
  const confirmed = document.getElementById('confirmedPage');
  confirmed.style.display = 'block';
  window.scrollTo({top:0, behavior:'smooth'});
}

function continueShopping() {
  document.getElementById('confirmedPage').style.display = 'none';
  document.getElementById('shopPage').classList.add('active');
  window.scrollTo({top:0, behavior:'smooth'});
}

// THEME
function initTheme(){
  const s=localStorage.getItem('forme-theme');
  const sd=window.matchMedia('(prefers-color-scheme: dark)').matches;
  let t=s||(sd?'dark':'light');
  document.documentElement.setAttribute('data-theme',t);
  const tg=document.getElementById('themeToggle');
  if(tg)tg.textContent=t==='dark'?'☀️':'🌙';
}
function toggleTheme(){
  const c=document.documentElement.getAttribute('data-theme');
  const n=c==='dark'?'light':'dark';
  document.documentElement.setAttribute('data-theme',n);
  localStorage.setItem('forme-theme',n);
  const tg=document.getElementById('themeToggle');
  if(tg)tg.textContent=n==='dark'?'☀️':'🌙';
}

// ENTRY MODAL
const modalDiv=document.getElementById('entryModal');
const enterBtn=document.getElementById('enterBtn');
const laterBtn=document.getElementById('laterBtn');
const closeX=document.getElementById('closeModalBtn');
function closeModal(){ if(modalDiv){modalDiv.style.opacity='0';setTimeout(()=>modalDiv.style.display='none',200);} }
if(enterBtn)enterBtn.addEventListener('click',closeModal);
if(laterBtn)laterBtn.addEventListener('click',closeModal);
if(closeX)closeX.addEventListener('click',closeModal);
if(modalDiv)modalDiv.addEventListener('click',(e)=>{if(e.target===modalDiv)closeModal();});

// CART EVENTS
if(cartIcon)cartIcon.addEventListener('click',()=>cartOverlay.classList.add('active'));
if(closeCartBtn)closeCartBtn.addEventListener('click',()=>cartOverlay.classList.remove('active'));
if(cartOverlay)cartOverlay.addEventListener('click',(e)=>{if(e.target===cartOverlay)cartOverlay.classList.remove('active');});
document.getElementById('checkoutBtn')?.addEventListener('click', openCheckout);
document.getElementById('placeOrderBtn')?.addEventListener('click', placeOrder);

// SMOOTH SCROLL
document.querySelectorAll('a[href^="#"]').forEach(a=>{
  a.addEventListener('click',function(e){
    const t=this.getAttribute('href');
    if(t&&t!=='#'){const el=document.querySelector(t);if(el){e.preventDefault();el.scrollIntoView({behavior:'smooth'});}}
  });
});

// LEGAL
const legalPages={
  privacy:`<h2>Privacy Policy</h2><p><strong>Last updated:</strong> May 2026</p><p>At <strong>`+siteName+`</strong>, your privacy matters to us. This policy explains how we collect, use, and protect your personal information.</p><h2>Information We Collect</h2><ul><li><strong>Order Info:</strong> Name, email, delivery address, phone number when you place an order.</li><li><strong>Payment Data:</strong> We do not store full card details. Payments are processed via PCI-compliant partners.</li><li><strong>Usage Data:</strong> Pages visited, products viewed, cart activity, and device information.</li><li><strong>Cookies:</strong> Used for cart persistence, theme preferences, and site analytics.</li></ul><h2>How We Use Your Information</h2><ul><li>To process and fulfill your furniture orders</li><li>To communicate order status and delivery information</li><li>To send seasonal promotions (opt out anytime)</li><li>To improve our products and website experience</li></ul><h2>Data Sharing</h2><p>We never sell your personal data. We share information only with delivery partners and payment processors under strict confidentiality agreements.</p><h2>Contact</h2><p>Email us at <strong>privacy@`+domainName+`</strong> for any privacy concerns.</p>`,
  terms:`<h2>Terms of Service</h2><p><strong>Last updated:</strong> May 2026</p><p>By using the `+siteName+` website or placing an order, you agree to these Terms of Service.</p><h2>Orders & Pricing</h2><p>All prices are in <strong>US Dollars (USD)</strong>. We reserve the right to limit quantities and correct pricing errors.</p><h2>Delivery</h2><ul><li>Orders are delivered within our designated service areas.</li><li>Delivery time windows are estimates and may vary.</li><li>White-glove delivery available in select areas for an additional fee.</li><li>We are not responsible for delays due to weather or third-party carriers.</li></ul><h2>Product Condition</h2><p>All items are inspected before shipping. In the event of damage during transit, please contact us within 48 hours with photographic evidence.</p><h2>Intellectual Property</h2><p>All designs, branding, photography, and content on this site are owned by `+siteName+` and may not be reproduced without permission.</p><h2>Contact</h2><p>Questions? Email <strong>legal@`+domainName+`</strong>.</p>`,
  returns:`<h2>Return & Refund Policy</h2><p><strong>Last updated:</strong> May 2026</p><p>We want you to love every piece you receive. Here's how returns work.</p><h2>30-Day Return Window</h2><p>Items may be returned within <strong>30 days</strong> of delivery if unused, unassembled, and in original packaging. Contact us to initiate a return.</p><h2>Non-Returnable Items</h2><ul><li>Custom or made-to-order pieces once production has begun</li><li>Items showing signs of use, assembly, or modification</li><li>Clearance and final-sale items</li></ul><h2>Damaged or Defective Items</h2><p>If your item arrives damaged, contact <strong>returns@`+domainName+`</strong> within <strong>48 hours</strong> with photos. We will arrange a replacement or full refund at no cost to you.</p><h2>Refund Processing</h2><p>Approved refunds are returned to your original payment method within <strong>7–10 business days</strong>. Original shipping fees are non-refundable unless the return is due to our error.</p>`
};

function openLegal(page){
  const overlay=document.getElementById('legalOverlay');
  const content=document.getElementById('legalContent');
  overlay.style.display='flex';
  content.innerHTML=legalPages[page];
  content.scrollTop=0;
  document.querySelectorAll('.legal-tab').forEach(t=>t.classList.remove('active'));
  document.getElementById('tab-'+page).classList.add('active');
}
function closeLegal(){ document.getElementById('legalOverlay').style.display='none'; }
document.addEventListener('keydown',(e)=>{if(e.key==='Escape'){closeLegal();}});

// INIT
renderProducts(); initTheme(); loadCart();
document.getElementById('themeToggle')?.addEventListener('click',toggleTheme);
</script>
</body>
</html>
