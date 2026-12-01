@extends('layouts.frontend')

@section('content')
@php
    $allProducts = $allProducts ?? \App\Models\Product::where('is_active', true)->with('category')->orderBy('is_bestseller', 'desc')->latest()->get();
    $bestSellers = $bestSellers ?? $allProducts;
    $featuredProducts = $featuredProducts ?? $allProducts;
    $testimonials = $testimonials ?? \App\Models\Testimonial::where('is_active', true)->get();
    $categories = $categories ?? \App\Models\Category::where('is_active', true)->get();
    $clientVideos = $clientVideos ?? collect();
    $clientPhotos = $clientPhotos ?? collect();
@endphp

<style>
/* ===================================================
   DHURIA LUXURY AYURVEDIC THEME
   =================================================== */
:root {
    --dh-navy: #061528;
    --dh-navy-main: #081a30;
    --dh-navy-light: #0d2544;
    --dh-gold: #d4af37;
    --dh-gold-dark: #b89326;
    --dh-gold-light: #fef08a;
    --dh-amber: #f59e0b;
    --dh-orange: #ff7a00;
    --dh-orange-dark: #ea580c;
    --dh-green: #2d7a22;
    --dh-text-dark: #0f172a;
    --dh-text-muted: #64748b;
    --dh-card-border: #e2e8f0;
}

/* 1. HERO SLIDER SECTION */
.dh-hero-slider-wrap {
    position: relative;
    width: 100%;
    overflow: hidden;
    background: #081a30;
}
.dh-hero-slider .owl-stage-outer {
    overflow: hidden;
}
.dh-hero-slider .owl-nav button.owl-prev,
.dh-hero-slider .owl-nav button.owl-next {
    position: absolute !important;
    top: 50% !important;
    transform: translateY(-50%) !important;
    width: 44px !important;
    height: 44px !important;
    background: rgba(6, 21, 40, 0.65) !important;
    color: #ffffff !important;
    border-radius: 50% !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    border: 1px solid rgba(212, 175, 55, 0.4) !important;
    z-index: 50 !important;
    cursor: pointer !important;
    transition: all 0.3s ease !important;
    font-size: 1.2rem !important;
}
.dh-hero-slider .owl-nav button.owl-prev { left: 20px !important; }
.dh-hero-slider .owl-nav button.owl-next { right: 20px !important; }
.dh-hero-slider .owl-nav button.owl-prev:hover,
.dh-hero-slider .owl-nav button.owl-next:hover {
    background: var(--dh-gold) !important;
    color: var(--dh-navy) !important;
    border-color: #ffffff !important;
    transform: translateY(-50%) scale(1.1) !important;
}

/* Custom Dots [ — • • • • ] exactly matching screenshot */
.dh-hero-slider .owl-dots {
    position: absolute !important;
    bottom: 22px !important;
    left: 50% !important;
    transform: translateX(-50%) !important;
    display: flex !important;
    align-items: center !important;
    gap: 8px !important;
    z-index: 50 !important;
    margin: 0 !important;
}
.dh-hero-slider .owl-dot {
    background: none !important;
    border: none !important;
    padding: 0 !important;
    outline: none !important;
}
.dh-hero-slider .owl-dot span {
    width: 7px !important;
    height: 7px !important;
    background: rgba(255, 255, 255, 0.45) !important;
    border-radius: 50% !important;
    display: block !important;
    transition: all 0.3s ease !important;
    margin: 0 !important;
}
.dh-hero-slider .owl-dot.active span {
    width: 28px !important;
    height: 7px !important;
    border-radius: 4px !important;
    background: #ffffff !important;
    box-shadow: 0 0 10px rgba(255, 255, 255, 0.9) !important;
}

/* SLIDE 1: LIVER DETOX (EXACT MATCH TO USER REFERENCE IMAGE 2) */
.dh-slide-liver {
    display: grid;
    grid-template-columns: 1.1fr 0.9fr;
    min-height: 520px;
    background: radial-gradient(circle at 70% 50%, #f97316 0%, #ea580c 45%, #c2410c 100%);
    color: #ffffff;
    position: relative;
    overflow: hidden;
    padding: 50px 60px;
    align-items: center;
}
.dh-slide-liver::before {
    content: '';
    position: absolute;
    inset: 0;
    background: url('/images/enriched_nature_banner.jpg') center/cover no-repeat;
    opacity: 0.12;
    pointer-events: none;
}
.dh-slide-liver-content {
    position: relative;
    z-index: 2;
    max-width: 620px;
}
.dh-slide-brand-tag {
    font-family: 'Cinzel', serif;
    font-size: 1.5rem;
    font-weight: 800;
    color: #fef08a;
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 12px;
}
.dh-slide-brand-tag img {
    height: 32px !important;
    width: auto !important;
    display: inline-block !important;
}
.dh-slide-liver-title {
    font-family: 'Outfit', sans-serif;
    font-size: 3.4rem;
    font-weight: 900;
    line-height: 1.1;
    color: #ffffff;
    margin: 0 0 15px 0;
    text-shadow: 0 2px 10px rgba(0,0,0,0.2);
}
.dh-slide-liver-sub {
    font-size: 1.15rem;
    color: #ffedd5;
    line-height: 1.5;
    margin-bottom: 28px;
    max-width: 520px;
}
.dh-slide-actions {
    display: flex;
    align-items: center;
    gap: 25px;
    flex-wrap: wrap;
    margin-bottom: 25px;
}
.dh-btn-order-now {
    background: #ffffff;
    color: #c2410c !important;
    font-size: 1.15rem;
    font-weight: 900;
    padding: 14px 42px;
    border-radius: 50px;
    text-decoration: none !important;
    display: inline-flex;
    align-items: center;
    gap: 10px;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.2);
    transition: all 0.3s ease;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}
.dh-btn-order-now:hover {
    background: #fff7ed;
    transform: translateY(-3px) scale(1.02);
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.3);
}
.dh-slide-trust-row {
    display: flex;
    align-items: center;
    gap: 20px;
}
.dh-google-pill {
    background: rgba(255, 255, 255, 0.95);
    color: #1e293b;
    border-radius: 12px;
    padding: 8px 16px;
    display: flex;
    align-items: center;
    gap: 10px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.15);
}
.dh-google-icon {
    font-weight: 900;
    font-size: 1.35rem;
    color: #ea4335;
}
.dh-google-score {
    font-size: 1.05rem;
    font-weight: 800;
    color: #0f172a;
    line-height: 1;
}
.dh-google-stars {
    color: #f59e0b;
    font-size: 0.82rem;
}
.dh-google-sub {
    font-size: 0.72rem;
    color: #64748b;
    display: block;
}
.dh-slide-liver-img-wrap {
    position: relative;
    z-index: 2;
    display: flex;
    justify-content: center;
    align-items: center;
}
.dh-slide-liver-img-wrap img {
    max-width: 90%;
    max-height: 440px;
    object-fit: contain;
    filter: drop-shadow(0 20px 35px rgba(0, 0, 0, 0.35));
    transition: transform 0.4s ease;
}
.dh-slide-liver:hover .dh-slide-liver-img-wrap img {
    transform: scale(1.04);
}

/* SLIDE 2: PILECUREX KIT */
.dh-slide-pilecurex {
    display: grid;
    grid-template-columns: 1.15fr 0.85fr;
    min-height: 520px;
    background: #e9e4d9;
    position: relative;
    overflow: hidden;
}
.dh-pilecurex-left {
    position: relative;
    background: url('/images/floramade_slider_pilecurex.jpg') left center / cover no-repeat;
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 480px;
}
.dh-pilecurex-right {
    background: linear-gradient(135deg, #2d7a22 0%, #205c18 100%);
    color: #ffffff;
    padding: 60px 50px 60px 45px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    position: relative;
    z-index: 2;
}
.dh-pilecurex-title {
    font-family: 'Outfit', sans-serif;
    font-size: 3.4rem;
    font-weight: 900;
    line-height: 1.05;
    color: #ffffff;
    margin: 0 0 16px 0;
    text-transform: uppercase;
}
.dh-pilecurex-desc {
    font-size: 1.25rem;
    font-weight: 500;
    color: #f1f5f9;
    line-height: 1.45;
    margin-bottom: 28px;
    max-width: 480px;
}

/* SLIDE 3: DIABETES PRO MADHUCUREX */
.dh-slide-diabetes {
    display: grid;
    grid-template-columns: 1.2fr 0.8fr;
    min-height: 520px;
    background: radial-gradient(circle at 75% 40%, #15325b 0%, #081a30 70%, #040e1a 100%);
    color: #ffffff;
    padding: 50px 60px;
    align-items: center;
    gap: 40px;
    position: relative;
    overflow: hidden;
}

/* ========================================================
   2. CONTINUOUS ROTATING MARQUEE TICKER (MARKED IN RED)
   ======================================================== */
.dh-rotating-marquee-container {
    width: 100%;
    overflow: hidden;
    background: #061528;
    border-top: 1px solid rgba(212, 175, 55, 0.3);
    border-bottom: 1px solid rgba(212, 175, 55, 0.3);
    padding: 14px 0;
    position: relative;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    user-select: none;
}
.dh-marquee-inner {
    display: flex;
    width: max-content;
    animation: dhRotateTicker 22s linear infinite;
    will-change: transform;
}
.dh-rotating-marquee-container:hover .dh-marquee-inner {
    animation-play-state: paused;
}
@keyframes dhRotateTicker {
    0% { transform: translateX(0); }
    100% { transform: translateX(-50%); }
}
.dh-marquee-set {
    display: flex;
    align-items: center;
    gap: 45px;
    padding-right: 45px;
}
.dh-marquee-item {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    color: #f1f5f9;
    font-size: 0.88rem;
    font-weight: 700;
    letter-spacing: 0.6px;
    white-space: nowrap;
    text-transform: capitalize;
}
.dh-marquee-item i {
    color: var(--dh-gold);
    font-size: 1.15rem;
}

/* 3. SECTION HEADINGS */
.dh-section-header {
    text-align: center;
    margin-top: 55px;
    margin-bottom: 35px;
}
.dh-section-kicker {
    font-size: 0.8rem;
    font-weight: 700;
    letter-spacing: 2px;
    text-transform: uppercase;
    color: var(--dh-gold-dark);
    margin-bottom: 8px;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}
.dh-section-kicker::before,
.dh-section-kicker::after {
    content: '';
    display: inline-block;
    width: 28px;
    height: 1.5px;
    background: var(--dh-gold);
}
.dh-section-title {
    font-size: 2.2rem;
    font-weight: 800;
    color: var(--dh-navy);
    font-family: 'Cinzel', serif;
    margin: 0 0 8px 0;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}
.dh-section-subtitle {
    font-size: 0.95rem;
    color: var(--dh-text-muted);
    margin: 0 auto;
    max-width: 650px;
}

/* 4. PRODUCT CARDS (Exact match to Image 2 - media_1795458482219_cea0b7fa.png) */
.dh-product-card {
    background: #ffffff;
    border-radius: 20px;
    border: 1px solid #e2e8f0;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.04);
    padding: 0;
    display: flex;
    flex-direction: column;
    position: relative;
    transition: transform 0.25s ease, box-shadow 0.25s ease;
    height: 100%;
    overflow: hidden;
    cursor: pointer;
}
.dh-product-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 28px rgba(8, 26, 48, 0.1);
    border-color: #cbd5e1;
}
.dh-card-badge {
    position: absolute;
    top: 12px;
    left: 12px;
    background: #0f172a;
    color: #ffffff;
    font-size: 10px;
    font-weight: 800;
    padding: 3px 9px;
    border-radius: 6px;
    text-transform: capitalize;
    z-index: 10;
}
.dh-card-wishlist {
    position: absolute;
    top: 12px;
    right: 12px;
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.95);
    border: none;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 2px 8px rgba(0,0,0,0.12);
    cursor: pointer;
    color: #64748b;
    z-index: 10;
    transition: transform 0.2s, color 0.2s;
}
.dh-card-wishlist:hover {
    transform: scale(1.1);
    color: #ef4444;
}
.dh-card-img-box {
    width: 100%;
    height: 220px;
    overflow: hidden;
    position: relative;
    background: #f8fafc;
    border-radius: 20px 20px 0 0;
    padding: 0;
    margin: 0;
}
.dh-card-img-box img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;
    display: block;
    transition: transform 0.35s ease;
}
.dh-product-card:hover .dh-card-img-box img {
    transform: scale(1.05);
}
.dh-card-body {
    padding: 16px 16px 20px 16px;
    text-align: center;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: space-between;
    flex-grow: 1;
}
.dh-card-title {
    font-size: 14px;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 6px;
    line-height: 1.35;
    text-decoration: none !important;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    height: 38px;
}
.dh-card-title:hover {
    color: #d4953a;
}
.dh-card-rating {
    font-size: 12px;
    color: #f59e0b;
    margin-bottom: 6px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 4px;
}
.dh-card-rating .dh-rating-num {
    font-weight: 800;
    color: #0f172a;
    font-size: 11px;
    margin-left: 2px;
}
.dh-card-rating .dh-reviews-cnt {
    color: #94a3b8;
    font-size: 11px;
}
.dh-card-price-row {
    display: flex;
    align-items: baseline;
    justify-content: center;
    gap: 8px;
    margin-bottom: 12px;
}
.dh-card-price-current {
    font-size: 17px;
    font-weight: 800;
    color: #0f172a;
}
.dh-card-price-old {
    font-size: 13px;
    color: #94a3b8;
    text-decoration: line-through;
}
.dh-btn-card-add {
    width: 100%;
    background: #d4953a;
    color: #ffffff;
    font-size: 11px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    padding: 11px 16px;
    border-radius: 10px;
    border: none;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    transition: background 0.2s ease;
    margin-top: auto;
}
.dh-btn-card-add:hover {
    background: #c27d1a;
    color: #ffffff;
}

/* 5. CALLOUT BANNER */
.dh-nature-banner {
    background: #0f233a;
    position: relative;
    padding: 40px 20px;
    margin: 50px 0;
    text-align: center;
    border-top: 3px solid var(--dh-gold);
    border-bottom: 3px solid var(--dh-gold);
    overflow: hidden;
}
.dh-nature-script {
    font-family: 'Brush Script MT', 'Great Vibes', cursive, serif;
    font-size: 3.2rem;
    color: #fef08a;
    margin: 0 0 8px 0;
    letter-spacing: 1px;
}

/* 6. DOCTOR ENDORSEMENT */
.dh-doctor-section {
    max-width: 1100px;
    margin: 40px auto 50px;
    padding: 0 20px;
}
.dh-doctor-card {
    background: linear-gradient(135deg, #0a223f 0%, #051323 100%);
    border-radius: 24px;
    border: 1px solid rgba(212, 175, 55, 0.35);
    box-shadow: 0 15px 35px rgba(8, 26, 48, 0.2);
    padding: 30px 40px;
    display: grid;
    grid-template-columns: 200px 1fr;
    align-items: center;
    gap: 35px;
}
.dh-doctor-avatar-wrap {
    width: 170px;
    height: 170px;
    border-radius: 50%;
    border: 4px solid var(--dh-gold);
    overflow: hidden;
    background: #ffffff;
}
.dh-doctor-avatar-wrap img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.dh-doctor-headline {
    font-size: 1.6rem;
    font-weight: 800;
    color: #ffffff;
    font-family: 'Cinzel', serif;
    margin: 0 0 8px 0;
}

/* 7. SPOTLIGHT DEEP DIVE BOX MATCHING IMAGE 3 */
.dh-spotlight-section {
    max-width: 1180px;
    margin: 60px auto;
    padding: 0 20px;
}
.dh-spotlight-layout {
    display: grid;
    grid-template-columns: 1fr 1.15fr;
    gap: 45px;
    align-items: center;
}
.dh-spotlight-media {
    width: 100%;
}
.dh-spotlight-main-card {
    width: 100%;
    aspect-ratio: 1 / 1;
    border-radius: 24px;
    position: relative;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
    margin-bottom: 16px;
    border: 1px solid rgba(0, 0, 0, 0.06);
}
.dh-spotlight-card-amber {
    background: radial-gradient(circle at 50% 50%, #f7d686 0%, #d89e3a 100%);
}
.dh-spotlight-card-cyan {
    background: radial-gradient(circle at 50% 50%, #b8e2f2 0%, #6fb6d4 100%);
}
.dh-spotlight-main-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;
    display: block;
    transition: transform 0.3s ease, opacity 0.2s ease;
}
.dh-spotlight-main-card:hover .dh-spotlight-main-img {
    transform: scale(1.03);
}
.dh-spotlight-arrow {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    width: 36px;
    height: 36px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.9);
    border: 1px solid rgba(0,0,0,0.08);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.85rem;
    color: #475569;
    cursor: pointer;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    transition: all 0.2s;
    z-index: 10;
}
.dh-spotlight-arrow:hover {
    background: #ffffff;
    color: var(--dh-navy);
    transform: translateY(-50%) scale(1.08);
}
.dh-sp-arrow-left { left: 12px; }
.dh-sp-arrow-right { right: 12px; }

.dh-spotlight-thumbs {
    display: flex;
    gap: 12px;
    justify-content: center;
}
.dh-thumb-item {
    width: 65px;
    height: 65px;
    background: #ffffff;
    border-radius: 12px;
    border: 2px solid #e2e8f0;
    padding: 3px;
    cursor: pointer;
    overflow: hidden;
    transition: all 0.2s;
}
.dh-thumb-item.active {
    border-color: #d97706;
    box-shadow: 0 0 0 2px rgba(217, 119, 6, 0.25);
}
.dh-thumb-item img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 8px;
}

/* Right Details */
.dh-sp-tag {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: #ecfdf5;
    color: #047857;
    font-size: 0.72rem;
    font-weight: 800;
    padding: 4px 14px;
    border-radius: 20px;
    letter-spacing: 0.6px;
    margin-bottom: 10px;
    border: 1px solid #a7f3d0;
    text-transform: uppercase;
}
.dh-sp-title {
    font-size: 1.85rem;
    font-weight: 900;
    color: var(--dh-navy);
    margin: 0 0 10px 0;
    line-height: 1.25;
}
.dh-sp-rating {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 16px;
    font-size: 0.85rem;
    color: #64748b;
}
.dh-sp-stars {
    color: #f59e0b;
    letter-spacing: 1px;
}

.dh-sp-price-box {
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 14px 18px;
    background: #f8fafc;
    margin-bottom: 18px;
}
.dh-sp-price-row {
    display: flex;
    align-items: baseline;
    gap: 12px;
    margin-bottom: 4px;
}
.dh-sp-price-cur {
    font-size: 1.9rem;
    font-weight: 900;
    color: var(--dh-navy);
}
.dh-sp-price-old {
    font-size: 1.05rem;
    color: #94a3b8;
    text-decoration: line-through;
}
.dh-sp-price-save {
    background: #ecfdf5;
    color: #047857;
    border: 1px solid #a7f3d0;
    font-size: 0.72rem;
    font-weight: 800;
    padding: 2px 8px;
    border-radius: 5px;
    text-transform: uppercase;
}
.dh-sp-stock {
    font-size: 0.78rem;
    color: #047857;
    font-weight: 700;
    display: flex;
    align-items: center;
    gap: 6px;
}

.dh-sp-action-row {
    display: flex;
    gap: 10px;
    margin-bottom: 10px;
}
.dh-sp-stepper {
    display: inline-flex;
    align-items: center;
    border: 1.5px solid #cbd5e1;
    border-radius: 10px;
    overflow: hidden;
    height: 46px;
    background: #ffffff;
}
.dh-sp-step-btn {
    width: 38px;
    height: 100%;
    background: #f8fafc;
    border: none;
    font-weight: 800;
    font-size: 1.1rem;
    cursor: pointer;
    color: #1e293b;
    display: flex;
    align-items: center;
    justify-content: center;
}
.dh-sp-step-input {
    width: 38px;
    height: 100%;
    text-align: center;
    border: none;
    font-size: 0.95rem;
    font-weight: 800;
    color: var(--dh-navy);
    outline: none;
}
.dh-sp-btn-bag {
    flex: 1;
    background: var(--dh-navy);
    color: #ffffff;
    border: none;
    padding: 12px 18px;
    border-radius: 10px;
    font-size: 0.82rem;
    font-weight: 800;
    letter-spacing: 0.5px;
    text-transform: uppercase;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    transition: all 0.2s;
}
.dh-sp-btn-bag:hover {
    background: #0d2544;
}
.dh-sp-btn-buy {
    width: 100%;
    background: #c8923a;
    color: #ffffff !important;
    border: none;
    padding: 12px 18px;
    border-radius: 10px;
    font-size: 0.82rem;
    font-weight: 800;
    letter-spacing: 0.5px;
    text-transform: uppercase;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    transition: all 0.2s;
    margin-bottom: 18px;
    text-decoration: none !important;
}
.dh-sp-btn-buy:hover {
    background: #b07d2c;
}

.dh-sp-meta-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    font-size: 0.78rem;
    color: #64748b;
    border-top: 1px solid #f1f5f9;
    padding-top: 14px;
    flex-wrap: wrap;
    gap: 12px;
}
.dh-sp-socials {
    display: flex;
    align-items: center;
    gap: 8px;
}
.dh-sp-socials a {
    color: #64748b;
    text-decoration: none;
    transition: color 0.2s;
}
.dh-sp-socials a:hover {
    color: var(--dh-navy);
}
.dh-sp-pincode {
    display: flex;
    align-items: center;
    gap: 6px;
}
.dh-sp-pincode input {
    border: 1px solid #cbd5e1;
    border-radius: 6px;
    padding: 5px 8px;
    font-size: 0.75rem;
    width: 110px;
    outline: none;
}
.dh-sp-pincode button {
    background: var(--dh-navy);
    color: #ffffff;
    border: none;
    border-radius: 6px;
    padding: 5px 10px;
    font-size: 0.72rem;
    font-weight: 700;
    cursor: pointer;
}

/* Owl Carousel Custom Controls Matching Image 3 */
.owl-carousel {
    position: relative;
}
.owl-carousel .owl-nav {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    width: 100%;
    display: flex !important;
    justify-content: space-between !important;
    pointer-events: none;
    z-index: 25;
}
.owl-carousel .owl-nav button.owl-prev,
.owl-carousel .owl-nav button.owl-next {
    width: 40px !important;
    height: 40px !important;
    border-radius: 50% !important;
    background: #ffffff !important;
    border: 1px solid #e2e8f0 !important;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1) !important;
    color: #0f172a !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    cursor: pointer !important;
    pointer-events: auto !important;
    transition: all 0.2s ease !important;
    font-size: 16px !important;
    line-height: 1 !important;
}
.owl-carousel .owl-nav button.owl-prev {
    margin-left: -20px !important;
}
.owl-carousel .owl-nav button.owl-next {
    margin-right: -20px !important;
}
.owl-carousel .owl-nav button:hover {
    background: #081a30 !important;
    color: #ffffff !important;
    border-color: #081a30 !important;
    transform: scale(1.08) !important;
}
.owl-carousel .owl-dots {
    display: flex !important;
    justify-content: center !important;
    align-items: center !important;
    gap: 6px !important;
    margin-top: 24px !important;
    margin-bottom: 10px !important;
}
.owl-carousel .owl-dots .owl-dot span {
    width: 8px !important;
    height: 8px !important;
    background: #cbd5e1 !important;
    border-radius: 50% !important;
    display: block !important;
    transition: all 0.25s ease !important;
    margin: 0 !important;
}
.owl-carousel .owl-dots .owl-dot.active span {
    width: 26px !important;
    border-radius: 6px !important;
    background: #081a30 !important;
}

/* Mobile Breakpoints */
@media (max-width: 900px) {
    .dh-spotlight-layout {
        grid-template-columns: 1fr;
        gap: 30px;
    }
    .dh-spotlight-main-card {
        max-width: 420px;
        margin-left: auto;
        margin-right: auto;
    }
    .owl-carousel .owl-nav button.owl-prev {
        margin-left: -8px !important;
    }
    .owl-carousel .owl-nav button.owl-next {
        margin-right: -8px !important;
    }
}

/* 8. WHY CHOOSE SECTION */
.dh-why-section {
    max-width: 1250px;
    margin: 40px auto 60px;
    padding: 0 20px;
}
.dh-why-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
}
.dh-why-card {
    position: relative;
    height: 170px;
    border-radius: 14px;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    background: #081a30;
    transition: transform 0.3s ease;
}
.dh-why-card:hover {
    transform: translateY(-4px);
}
.dh-why-card img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    opacity: 0.45;
    transition: transform 0.4s ease;
}
.dh-why-card:hover img {
    transform: scale(1.08);
}
.dh-why-card-content {
    position: absolute;
    inset: 0;
    padding: 20px;
    display: flex;
    flex-direction: column;
    justify-content: flex-end;
    z-index: 2;
    background: linear-gradient(to top, rgba(8, 26, 48, 0.95) 0%, rgba(8, 26, 48, 0.3) 100%);
}
.dh-why-card-num {
    font-size: 0.75rem;
    font-weight: 800;
    color: var(--dh-gold);
    letter-spacing: 1px;
    margin-bottom: 4px;
}
.dh-why-card-title {
    font-size: 1.05rem;
    font-weight: 800;
    color: #ffffff;
    margin: 0 0 4px 0;
}
.dh-why-card-desc {
    font-size: 0.8rem;
    color: #cbd5e1;
    margin: 0;
    line-height: 1.35;
}

/* Section 3: Dual Mobile Grid & Desktop Carousel */
.dh-daily-mobile-view {
    display: none;
}
.dh-daily-desktop-view {
    display: block;
}
.dh-btn-view-all {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: transparent;
    border: 2px solid var(--dh-navy);
    color: var(--dh-navy);
    padding: 10px 26px;
    border-radius: 30px;
    font-size: 0.78rem;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    text-decoration: none !important;
    transition: all 0.25s ease;
    box-shadow: 0 2px 8px rgba(8, 26, 48, 0.06);
}
.dh-btn-view-all:hover {
    background: var(--dh-navy);
    color: #ffffff !important;
    transform: translateY(-2px);
    box-shadow: 0 6px 15px rgba(8, 26, 48, 0.15);
}

/* Section 6: Doctor Endorsement Banner (Large & Fully Responsive) */
.dh-doctor-endorsement-section {
    max-width: 1200px;
    margin: 55px auto 45px;
    padding: 0 20px;
    width: 100%;
}
.dh-doctor-banner-wrap {
    width: 100%;
    border-radius: 24px;
    overflow: hidden;
    box-shadow: 0 12px 35px rgba(8, 26, 48, 0.12);
    border: 1px solid rgba(8, 26, 48, 0.08);
    background: #ffffff;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    display: flex;
    justify-content: center;
    align-items: center;
}
.dh-doctor-banner-wrap:hover {
    transform: translateY(-3px);
    box-shadow: 0 18px 45px rgba(8, 26, 48, 0.16);
}
.dh-doctor-banner-img {
    width: 100%;
    height: auto;
    display: block;
    object-fit: contain;
    border-radius: 24px;
}

@media (max-width: 768px) {
    .dh-doctor-endorsement-section {
        margin: 35px auto 25px;
        padding: 0 14px;
    }
    .dh-doctor-banner-wrap {
        border-radius: 16px;
        box-shadow: 0 6px 20px rgba(8, 26, 48, 0.1);
    }
    .dh-doctor-banner-img {
        border-radius: 16px;
    }
}

/* Section 7: Benefits 4-Card Grid */
.dh-benefits-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
}
.dh-benefit-card {
    background: #f0f7ff;
    border: 1px solid #dbeafe;
    border-radius: 16px;
    padding: 24px 18px;
    text-align: center;
    transition: all 0.25s ease;
}
.dh-benefit-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 6px 18px rgba(2, 132, 199, 0.08);
}
.dh-benefit-icon {
    width: 50px;
    height: 50px;
    background: #ffffff;
    border-radius: 50%;
    margin: 0 auto 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.4rem;
    color: #0284c7;
    box-shadow: 0 4px 10px rgba(0,0,0,0.06);
}

@media (max-width: 992px) {
    .dh-slide-liver, .dh-slide-pilecurex, .dh-slide-diabetes {
        grid-template-columns: 1fr;
        padding: 0 !important;
        text-align: center;
    }
    .dh-pilecurex-left {
        width: 100%;
        min-height: 280px;
        aspect-ratio: 4/3;
        background-position: center;
        background-size: cover;
    }
    .dh-pilecurex-right {
        padding: 30px 20px 38px;
        text-align: center;
        align-items: center;
    }
    .dh-slide-liver-img-wrap, .dh-slide-diabetes .dh-slide-liver-img-wrap {
        order: 1;
        padding: 24px 20px 0;
        min-height: 250px;
    }
    .dh-slide-liver-content, .dh-slide-diabetes .dh-slide-liver-content {
        order: 2;
        padding: 20px 20px 35px;
        text-align: center;
    }
    .dh-slide-actions { justify-content: center; }
    .dh-slide-trust-row { justify-content: center; }
    .dh-doctor-card { grid-template-columns: 1fr; text-align: center; }
    .dh-doctor-avatar-wrap { margin: 0 auto; }
    .dh-benefits-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 14px;
    }
    .dh-why-grid { grid-template-columns: repeat(2, 1fr); }
    .dh-spotlight-box { grid-template-columns: 1fr; }
}

@media (max-width: 768px) {
    /* Section 3: Switch to 2-Column Mobile Grid */
    .dh-daily-mobile-view {
        display: block;
    }
    .dh-daily-desktop-view {
        display: none;
    }
    .dh-daily-grid-2col {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
    }

    /* Benefits: 2x2 Grid on Mobile */
    .dh-benefits-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 10px;
    }
    .dh-benefit-card {
        padding: 16px 10px;
        border-radius: 14px;
    }
    .dh-benefit-icon {
        width: 40px;
        height: 40px;
        font-size: 1.15rem;
        margin-bottom: 8px;
    }
    .dh-benefit-card h4 {
        font-size: 0.85rem !important;
        margin-bottom: 4px !important;
    }
    .dh-benefit-card p {
        font-size: 0.72rem !important;
        line-height: 1.35 !important;
    }

    .dh-spotlight-section {
        margin: 30px auto;
        padding: 0 14px;
    }
    .dh-spotlight-layout {
        grid-template-columns: 1fr;
        gap: 22px;
    }
    .dh-spotlight-main-card {
        max-width: 360px;
        margin-left: auto;
        margin-right: auto;
        border-radius: 20px;
    }
    .dh-sp-title {
        font-size: 1.5rem;
    }
    .dh-sp-price-current {
        font-size: 1.8rem;
    }
    .dh-sp-actions-row {
        gap: 10px;
    }
    .dh-sp-meta-row {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
    }
    .dh-sp-pincode {
        width: 100%;
    }
    .dh-sp-pincode input {
        flex: 1;
    }
    .owl-carousel .owl-nav button.owl-prev {
        margin-left: -5px !important;
    }
    .owl-carousel .owl-nav button.owl-next {
        margin-right: -5px !important;
    }
}

@media (max-width: 600px) {
    .dh-slide-liver-title, .dh-pilecurex-title { font-size: 1.95rem; }
    .dh-why-grid { grid-template-columns: 1fr; gap: 14px; }
    .dh-why-card { min-height: 145px !important; padding: 18px 20px !important; }
    .dh-btn-order-now { width: 100%; justify-content: center; }
    .dh-marquee-set { gap: 25px; }
    .dh-marquee-item { font-size: 0.76rem; }
    .dh-sp-thumb { width: 52px; height: 52px; }
    .dh-nature-banner { padding: 45px 15px; }
    .dh-nature-script { font-size: 1.8rem; }
}

/* ========================================================
   ALL PRODUCTS ON HOME PAGE GRID & CATEGORY PILLS
   ======================================================== */
.dh-home-products-section {
    max-width: 1300px;
    margin: 0 auto;
    padding: 10px 20px 45px;
}
.dh-home-cat-pills {
    display: flex;
    align-items: center;
    justify-content: center;
    flex-wrap: wrap;
    gap: 8px;
    margin-bottom: 26px;
}
.dh-home-cat-pill {
    background: #ffffff;
    border: 1.5px solid #e2e8f0;
    color: #334155;
    font-size: 0.78rem;
    font-weight: 700;
    padding: 8px 18px;
    border-radius: 30px;
    cursor: pointer;
    transition: all 0.2s ease;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.dh-home-cat-pill:hover {
    border-color: var(--dh-navy);
    color: var(--dh-navy);
}
.dh-home-cat-pill.active {
    background: var(--dh-navy);
    border-color: var(--dh-navy);
    color: #ffffff;
    box-shadow: 0 4px 12px rgba(6, 21, 40, 0.18);
}
.dh-home-products-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
}
.dh-card-discount-badge {
    position: absolute;
    top: 12px;
    left: 12px;
    background: #15803d;
    color: #ffffff;
    font-size: 10px;
    font-weight: 800;
    padding: 3px 9px;
    border-radius: 6px;
    z-index: 10;
    letter-spacing: 0.3px;
}

/* ========================================================
   DOCTOR TEAM PORTRAIT ENDORSEMENT CARD
   ======================================================== */
.dh-doctor-team-section {
    max-width: 1220px;
    margin: 25px auto 50px;
    padding: 0 20px;
}
.dh-doctor-team-card {
    background: linear-gradient(135deg, #061528 0%, #0b2444 55%, #071930 100%);
    border-radius: 26px;
    border: 1.5px solid rgba(212, 175, 55, 0.45);
    box-shadow: 0 20px 45px rgba(6, 21, 40, 0.22);
    padding: 42px 48px;
    display: grid;
    grid-template-columns: 280px 1fr;
    align-items: center;
    gap: 42px;
    position: relative;
    overflow: hidden;
}
.dh-doctor-team-card::after {
    content: '';
    position: absolute;
    top: -80px;
    right: -80px;
    width: 260px;
    height: 260px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(212, 175, 55, 0.14) 0%, transparent 70%);
    pointer-events: none;
}
.dh-doctor-portrait-ring {
    width: 268px;
    height: 268px;
    border-radius: 50%;
    padding: 6px;
    background: linear-gradient(135deg, #fef08a 0%, #d4af37 50%, #9a7416 100%);
    box-shadow: 0 12px 35px rgba(0, 0, 0, 0.4), 0 0 25px rgba(212, 175, 55, 0.25);
    margin: 0 auto;
}
.dh-doctor-portrait-inner {
    width: 100%;
    height: 100%;
    border-radius: 50%;
    overflow: hidden;
    background: #ffffff;
}
.dh-doctor-portrait-inner img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;
    display: block;
}
.dh-doctor-badge-pill {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    background: rgba(212, 175, 55, 0.16);
    border: 1px solid rgba(212, 175, 55, 0.55);
    color: #fef08a;
    font-size: 0.72rem;
    font-weight: 800;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    padding: 5px 15px;
    border-radius: 30px;
    margin-bottom: 14px;
}
.dh-doctor-team-title {
    font-family: 'Cinzel', serif;
    font-size: 2rem;
    font-weight: 800;
    color: #ffffff;
    line-height: 1.2;
    margin: 0 0 8px 0;
}
.dh-doctor-team-sub {
    font-size: 1rem;
    font-weight: 800;
    color: var(--dh-gold);
    letter-spacing: 0.8px;
    text-transform: uppercase;
    margin-bottom: 14px;
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}
.dh-doctor-team-quote {
    color: #cbd5e1;
    font-size: 0.96rem;
    line-height: 1.7;
    margin: 0 0 22px 0;
    max-width: 680px;
}
.dh-doctor-trust-chips {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 22px;
}
.dh-doctor-chip {
    background: rgba(255, 255, 255, 0.08);
    border: 1px solid rgba(255, 255, 255, 0.14);
    color: #f8fafc;
    font-size: 0.78rem;
    font-weight: 700;
    padding: 7px 14px;
    border-radius: 10px;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.dh-doctor-chip i {
    color: var(--dh-gold);
}
.dh-doctor-cta {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: linear-gradient(135deg, #d4af37 0%, #b89326 100%);
    color: #061528 !important;
    font-size: 0.8rem;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.8px;
    padding: 11px 24px;
    border-radius: 30px;
    text-decoration: none !important;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.dh-doctor-cta:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(212, 175, 55, 0.35);
}

/* ========================================================
   CLIENT VIDEOS, REVIEWS & PHOTO GALLERY SECTION
   ======================================================== */
.dh-proof-section {
    max-width: 1280px;
    margin: 20px auto 65px;
    padding: 0 20px;
}
.dh-proof-subblock {
    margin-bottom: 48px;
}
.dh-proof-subhead {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px;
    margin-bottom: 22px;
    padding-bottom: 12px;
    border-bottom: 1px solid #e2e8f0;
}
.dh-proof-subhead h3 {
    font-family: 'Cinzel', serif;
    font-size: 1.35rem;
    font-weight: 800;
    color: var(--dh-navy);
    margin: 0;
    display: flex;
    align-items: center;
    gap: 10px;
}
.dh-proof-subhead h3 i {
    color: var(--dh-gold-dark);
}
.dh-proof-badge {
    background: #fefce8;
    border: 1px solid #fde68a;
    color: #92400e;
    font-size: 0.75rem;
    font-weight: 800;
    padding: 5px 14px;
    border-radius: 30px;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

/* Client Video Grid */
.dh-videos-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 22px;
}
.dh-video-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 6px 20px rgba(6, 21, 40, 0.06);
    cursor: pointer;
    transition: transform 0.25s ease, box-shadow 0.25s ease;
    display: flex;
    flex-direction: column;
}
.dh-video-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 14px 32px rgba(6, 21, 40, 0.12);
}
.dh-video-thumb-box {
    position: relative;
    width: 100%;
    aspect-ratio: 16 / 10;
    background: #081a30;
    overflow: hidden;
}
.dh-video-thumb-box img,
.dh-video-thumb-box video {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: transform 0.35s ease;
}
.dh-video-card:hover .dh-video-thumb-box img {
    transform: scale(1.05);
}
.dh-video-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(to top, rgba(6, 21, 40, 0.7) 0%, rgba(6, 21, 40, 0.15) 60%);
    display: flex;
    align-items: center;
    justify-content: center;
}
.dh-play-btn {
    width: 58px;
    height: 58px;
    border-radius: 50%;
    background: rgba(212, 175, 55, 0.95);
    color: #061528;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    box-shadow: 0 0 0 8px rgba(212, 175, 55, 0.25), 0 8px 20px rgba(0, 0, 0, 0.35);
    transition: transform 0.25s ease, background 0.25s ease;
    padding-left: 3px;
}
.dh-video-card:hover .dh-play-btn {
    transform: scale(1.1);
    background: #ffffff;
}
.dh-video-pill {
    position: absolute;
    top: 12px;
    left: 12px;
    background: rgba(6, 21, 40, 0.85);
    color: #fef08a;
    font-size: 0.68rem;
    font-weight: 800;
    padding: 4px 10px;
    border-radius: 20px;
    border: 1px solid rgba(212, 175, 55, 0.45);
    text-transform: uppercase;
    letter-spacing: 0.5px;
}
.dh-video-meta {
    padding: 16px 18px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
}
.dh-video-title {
    font-size: 0.95rem;
    font-weight: 800;
    color: var(--dh-navy);
    margin: 0 0 3px 0;
}
.dh-video-sub {
    font-size: 0.78rem;
    color: #64748b;
    margin: 0;
}

/* Customer Photo Gallery Grid */
.dh-photos-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 18px;
}
.dh-photo-card {
    position: relative;
    border-radius: 18px;
    overflow: hidden;
    aspect-ratio: 4 / 3;
    background: #f1f5f9;
    border: 1px solid #e2e8f0;
    box-shadow: 0 4px 16px rgba(6, 21, 40, 0.06);
    cursor: pointer;
    transition: transform 0.25s ease, box-shadow 0.25s ease;
}
.dh-photo-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 28px rgba(6, 21, 40, 0.14);
}
.dh-photo-card img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: transform 0.4s ease;
}
.dh-photo-card:hover img {
    transform: scale(1.06);
}
.dh-photo-caption {
    position: absolute;
    inset: auto 0 0 0;
    padding: 28px 14px 12px;
    background: linear-gradient(to top, rgba(6, 21, 40, 0.88) 0%, transparent 100%);
    color: #ffffff;
}
.dh-photo-caption-title {
    font-size: 0.84rem;
    font-weight: 800;
    margin: 0;
    line-height: 1.25;
}
.dh-photo-caption-sub {
    font-size: 0.72rem;
    color: #e2e8f0;
    margin: 2px 0 0 0;
}
.dh-photo-zoom-icon {
    position: absolute;
    top: 10px;
    right: 10px;
    width: 30px;
    height: 30px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.92);
    color: var(--dh-navy);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.8rem;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.18);
}

/* Lightbox Modals */
.dh-media-modal {
    position: fixed;
    inset: 0;
    z-index: 10050;
    background: rgba(4, 12, 24, 0.88);
    backdrop-filter: blur(4px);
    display: none;
    align-items: center;
    justify-content: center;
    padding: 20px;
}
.dh-media-modal.open {
    display: flex;
}
.dh-media-modal-box {
    background: #081a30;
    border: 1px solid rgba(212, 175, 55, 0.4);
    border-radius: 20px;
    max-width: 820px;
    width: 100%;
    overflow: hidden;
    position: relative;
    box-shadow: 0 25px 60px rgba(0, 0, 0, 0.5);
}
.dh-media-modal-close {
    position: absolute;
    top: 12px;
    right: 12px;
    z-index: 20;
    width: 38px;
    height: 38px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.95);
    color: #061528;
    border: none;
    font-size: 1.15rem;
    font-weight: 800;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 12px rgba(0,0,0,0.3);
}
.dh-media-modal-body {
    width: 100%;
    background: #000000;
    display: flex;
    align-items: center;
    justify-content: center;
    max-height: 75vh;
}
.dh-media-modal-footer {
    padding: 14px 20px;
    background: #061528;
    color: #ffffff;
}

@media (max-width: 1024px) {
    .dh-home-products-grid {
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
    }
    .dh-doctor-team-card {
        grid-template-columns: 230px 1fr;
        padding: 32px;
        gap: 28px;
    }
    .dh-doctor-portrait-ring {
        width: 220px;
        height: 220px;
    }
    .dh-videos-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    .dh-photos-grid {
        grid-template-columns: repeat(3, 1fr);
    }
}

@media (max-width: 768px) {
    .dh-home-products-section {
        padding: 6px 14px 30px;
    }
    .dh-home-products-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
    }
    .dh-home-cat-pills {
        justify-content: flex-start;
        flex-wrap: nowrap;
        overflow-x: auto;
        scrollbar-width: none;
        padding-bottom: 4px;
    }
    .dh-home-cat-pills::-webkit-scrollbar {
        display: none;
    }
    .dh-home-cat-pill {
        flex-shrink: 0;
        padding: 7px 14px;
        font-size: 0.74rem;
    }
    .dh-doctor-team-section {
        margin: 15px auto 35px;
        padding: 0 14px;
    }
    .dh-doctor-team-card {
        grid-template-columns: 1fr;
        text-align: center;
        padding: 28px 20px;
        gap: 22px;
        border-radius: 20px;
    }
    .dh-doctor-portrait-ring {
        width: 200px;
        height: 200px;
    }
    .dh-doctor-team-title {
        font-size: 1.45rem;
    }
    .dh-doctor-team-sub {
        justify-content: center;
        font-size: 0.88rem;
    }
    .dh-doctor-trust-chips {
        justify-content: center;
    }
    .dh-videos-grid {
        grid-template-columns: 1fr;
        gap: 16px;
    }
    .dh-photos-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
    }
}
</style>

<!-- ========================================================
     1. BANNER SECTION SLIDER (100% DATABASE DYNAMIC)
     ======================================================== -->
<section class="dh-hero-slider-wrap">
    <div class="owl-carousel dh-hero-slider owl-theme">
        @if(isset($banners) && $banners->where('type', 'hero')->count() > 0)
            @foreach($banners->where('type', 'hero') as $index => $banner)
                @php
                    $isPilecurex = str_contains(strtolower($banner->title), 'pilecurex');
                    $isDiabetes = str_contains(strtolower($banner->title), 'diabetes') || str_contains(strtolower($banner->title), 'madhucurex');
                @endphp
                @if($isPilecurex)
                    <!-- SLIDE: PILECUREX KIT (DYNAMIC FROM DB) -->
                    <div class="dh-slide-pilecurex">
                        <div class="dh-pilecurex-left" style="background-image: url('{{ $banner->image_url }}');"></div>
                        <div class="dh-pilecurex-right">
                            <h2 class="dh-pilecurex-title">{{ $banner->title }}</h2>
                            <p class="dh-pilecurex-desc">{{ $banner->subtitle }}</p>

                            <a href="{{ $banner->link ?: route('product.show', 'pilecurex-kit') }}" class="dh-btn-order-now" style="background:linear-gradient(135deg, #ff7a00 0%, #ea580c 100%); color:#fff !important; width:fit-content; margin-bottom:25px;">
                                <span>ORDER NOW</span>
                            </a>

                            <div class="dh-slide-trust-row">
                                <div class="dh-google-pill">
                                    <span class="dh-google-icon">G</span>
                                    <div>
                                        <div class="dh-google-score">4.9 <span class="dh-google-stars">★★★★★</span></div>
                                        <span class="dh-google-sub">21,773+ reviews &bull; Many Happy Reviews</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @elseif($isDiabetes)
                    <!-- SLIDE: DIABETES PRO MADHUCUREX (DYNAMIC FROM DB) -->
                    <div class="dh-slide-diabetes">
                        <div class="dh-slide-liver-content">
                            <div class="dh-slide-brand-tag">
                                <span style="background:rgba(212,175,55,0.2); border:1px solid var(--dh-gold); padding:4px 14px; border-radius:20px; font-size:0.75rem; text-transform:uppercase;">आओ आयुर्वेद अपनाएं</span>
                            </div>
                            <h2 style="font-family:'Cinzel',serif; font-size:2.8rem; font-weight:900; color:#ffffff; margin:0 0 10px 0;">{{ $banner->title }}</h2>
                            <h3 style="font-size:1.6rem; color:#fde68a; margin-bottom:15px; font-weight:700;">शुगर और संपूर्ण स्वास्थ्य संतुलन बनाए रखे</h3>
                            <p class="dh-slide-liver-sub">{{ $banner->subtitle }}</p>

                            <a href="{{ $banner->link ?: route('product.show', 'diabetes-pro-madhucurex-powder') }}" class="dh-btn-order-now" style="background:linear-gradient(135deg, #d4af37 0%, #b89326 100%); color:#061528 !important; width:fit-content;">
                                <span>BUY NOW</span> <i class="bi bi-cart3"></i>
                            </a>
                        </div>

                        <div class="dh-slide-liver-img-wrap">
                            <img src="{{ $banner->image_url }}" alt="{{ $banner->title }}">
                        </div>
                    </div>
                @else
                    <!-- SLIDE: GENERAL AYURVEDIC / LIVER DETOX (DYNAMIC FROM DB) -->
                    <div class="dh-slide-liver">
                        <div class="dh-slide-liver-content">
                            <div class="dh-slide-brand-tag">
                                <img src="{{ asset('images/dhuria_logo_white.png') }}" alt="dhuria">
                            </div>
                            <h1 class="dh-slide-liver-title">{{ $banner->title }}</h1>
                            <p class="dh-slide-liver-sub">{{ $banner->subtitle }}</p>

                            <div class="dh-slide-actions">
                                <a href="{{ $banner->link ?: route('shop') }}" class="dh-btn-order-now">
                                    <span>Order Now</span> <i class="bi bi-cart3"></i>
                                </a>
                            </div>

                            <div class="dh-slide-trust-row">
                                <div class="dh-google-pill">
                                    <span class="dh-google-icon">G</span>
                                    <div>
                                        <div class="dh-google-score">4.9 <span class="dh-google-stars">★★★★★</span></div>
                                        <span class="dh-google-sub">Trusted by 50,000+ Customers</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="dh-slide-liver-img-wrap">
                            <img src="{{ $banner->image_url }}" alt="{{ $banner->title }}">
                        </div>
                    </div>
                @endif
            @endforeach
        @endif
    </div>
</section>

<!-- ========================================================
     2. CONTINUOUS ROTATING MARQUEE TICKER (MARKED IN RED)
     ======================================================== -->
<div class="dh-rotating-marquee-container">
    <div class="dh-marquee-inner">
        <!-- FIRST SET -->
        <div class="dh-marquee-set">
            <div class="dh-marquee-item"><i class="bi bi-flower1"></i> 100% Ayurvedic</div>
            <div class="dh-marquee-item"><i class="bi bi-award-fill"></i> Certified &amp; Trusted</div>
            <div class="dh-marquee-item"><i class="bi bi-shield-lock-fill"></i> Safe Payment</div>
            <div class="dh-marquee-item"><i class="bi bi-headset"></i> Online Support</div>
            <div class="dh-marquee-item"><i class="bi bi-truck"></i> Free Express Shipping</div>
            <div class="dh-marquee-item"><i class="bi bi-patch-check-fill"></i> Lab Tested &amp; Pure</div>
            <div class="dh-marquee-item"><i class="bi bi-flower1"></i> 100% Ayurvedic</div>
            <div class="dh-marquee-item"><i class="bi bi-award-fill"></i> Certified &amp; Trusted</div>
        </div>

        <!-- SECOND DUPLICATE SET (SEAMLESS ROTATION) -->
        <div class="dh-marquee-set">
            <div class="dh-marquee-item"><i class="bi bi-flower1"></i> 100% Ayurvedic</div>
            <div class="dh-marquee-item"><i class="bi bi-award-fill"></i> Certified &amp; Trusted</div>
            <div class="dh-marquee-item"><i class="bi bi-shield-lock-fill"></i> Safe Payment</div>
            <div class="dh-marquee-item"><i class="bi bi-headset"></i> Online Support</div>
            <div class="dh-marquee-item"><i class="bi bi-truck"></i> Free Express Shipping</div>
            <div class="dh-marquee-item"><i class="bi bi-patch-check-fill"></i> Lab Tested &amp; Pure</div>
            <div class="dh-marquee-item"><i class="bi bi-flower1"></i> 100% Ayurvedic</div>
            <div class="dh-marquee-item"><i class="bi bi-award-fill"></i> Certified &amp; Trusted</div>
        </div>
    </div>
</div>

<!-- ========================================================
     3. ALL PRODUCTS ON HOME PAGE
     ======================================================== -->
<section class="dh-home-products-section" id="all-products">
    <div class="dh-section-header" style="margin-top: 42px; margin-bottom: 24px;">
        <div class="dh-section-kicker">COMPLETE AYURVEDIC RANGE</div>
        <h2 class="dh-section-title">All Ayurvedic Products</h2>
        <p class="dh-section-subtitle">Explore our complete collection of 100% pure, lab-tested &amp; authentic Ayurvedic formulations.</p>
    </div>

    @php
        $productCatIds = $allProducts->pluck('category_id')->filter()->unique()->toArray();
        $activeHomeCategories = $categories->filter(fn($c) => in_array($c->id, $productCatIds));
    @endphp

    @if($activeHomeCategories->count() > 1)
        <div class="dh-home-cat-pills" role="tablist" aria-label="Filter products by category">
            <button type="button" class="dh-home-cat-pill active" data-cat="all" onclick="filterHomeProducts('all', this)">
                <i class="bi bi-grid-fill"></i> All Products ({{ $allProducts->count() }})
            </button>
            @foreach($activeHomeCategories as $cat)
                <button type="button" class="dh-home-cat-pill" data-cat="{{ $cat->id }}" onclick="filterHomeProducts('{{ $cat->id }}', this)">
                    {{ $cat->name }}
                </button>
            @endforeach
        </div>
    @endif

    <div class="dh-home-products-grid" id="dhHomeProductsGrid">
        @forelse($allProducts as $product)
            @php
                $inWishlist = in_array($product->id, session()->get('wishlist', []));
                $hasDiscount = $product->sale_price && $product->price > $product->sale_price;
                $discountPct = $hasDiscount ? round((($product->price - $product->sale_price) / $product->price) * 100) : 0;
            @endphp
            <div class="dh-product-card dh-home-product-item" data-category-id="{{ $product->category_id ?? 'none' }}" onclick="if (!event.target.closest('.dh-card-wishlist, .dh-btn-card-add')) window.location.href='{{ route('product.show', $product->slug) }}';">
                @if(str_contains(strtolower($product->name), 'kit'))
                    <span class="dh-card-badge">Kit</span>
                @elseif($discountPct > 0)
                    <span class="dh-card-discount-badge">{{ $discountPct }}% OFF</span>
                @elseif($product->is_bestseller)
                    <span class="dh-card-badge">Bestseller</span>
                @endif

                <button type="button" class="dh-card-wishlist" onclick="Ebigcart.toggleWishlist('{{ $product->id }}', this, event)" style="{{ $inWishlist ? 'color:#ef4444;' : '' }}" title="Wishlist">
                    <i class="bi {{ $inWishlist ? 'bi-heart-fill' : 'bi-heart' }}"></i>
                </button>

                <div class="dh-card-img-box">
                    <img src="{{ $product->primary_image_url }}" alt="{{ $product->name }}" loading="lazy">
                </div>

                <div class="dh-card-body">
                    <a href="{{ route('product.show', $product->slug) }}" class="dh-card-title">{{ $product->name }}</a>

                    <div class="dh-card-rating">
                        <span>★★★★★</span>
                        <span class="dh-rating-num">4.9</span>
                        <span class="dh-reviews-cnt">({{ $product->is_bestseller ? '128' : '42' }})</span>
                    </div>

                    <div class="dh-card-price-row">
                        <span class="dh-card-price-current">₹{{ number_format($product->sale_price ?? $product->price, 0) }}</span>
                        @if($product->sale_price)
                            <span class="dh-card-price-old">₹{{ number_format($product->price, 0) }}</span>
                        @endif
                    </div>

                    <button type="button" class="dh-btn-card-add" onclick="Ebigcart.addToCart('{{ $product->id }}', 1, event)">
                        <i class="bi bi-bag"></i> ADD TO BAG
                    </button>
                </div>
            </div>
        @empty
            <div style="grid-column: 1 / -1; text-align: center; padding: 40px 20px; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px;">
                <p style="color: #64748b; font-weight: 600; margin: 0;">No products available right now.</p>
            </div>
        @endforelse
    </div>
</section>

<!-- ========================================================
     4. DOCTOR PORTRAIT & HEALTH PROFESSIONAL ENDORSEMENT
     ======================================================== -->
<section class="dh-doctor-team-section">
    <div class="dh-doctor-team-card">
        <div class="dh-doctor-portrait-ring">
            <div class="dh-doctor-portrait-inner">
                <img src="{{ asset('images/doctor_team_portrait.jpg') }}?v={{ file_exists(public_path('images/doctor_team_portrait.jpg')) ? filemtime(public_path('images/doctor_team_portrait.jpg')) : 1 }}"
                     alt="Dhuria Ayurveda Doctor Panel - Recommended By Health Professionals"
                     loading="lazy">
            </div>
        </div>

        <div>
            <div class="dh-doctor-badge-pill">
                <i class="bi bi-shield-check"></i>
                <span>SAFE AND TESTED &bull; AYUSH &amp; GMP STANDARD</span>
            </div>
            <h2 class="dh-doctor-team-title">Recommended By Health Professionals</h2>
            <div class="dh-doctor-team-sub">
                <span>WE ARE AN HONEST AYURVEDA BRAND</span>
                <i class="bi bi-patch-check-fill" style="color: #34d399;"></i>
            </div>
            <p class="dh-doctor-team-quote">
                "At Dhuria, every formulation is crafted under the guidance of experienced Ayurvedic Vaidyas using pure, handpicked botanical extracts and lab-tested in NABL-accredited facilities—free from steroids, heavy metals, and synthetic fillers."
            </p>

            <div class="dh-doctor-trust-chips">
                <span class="dh-doctor-chip"><i class="bi bi-person-badge"></i> Doctor Formulated</span>
                <span class="dh-doctor-chip"><i class="bi bi-patch-check-fill"></i> NABL Lab Tested</span>
                <span class="dh-doctor-chip"><i class="bi bi-flower1"></i> 100% Pure Herbs</span>
                <span class="dh-doctor-chip"><i class="bi bi-award"></i> Zero Heavy Metals</span>
            </div>

            <a href="{{ route('about') }}" class="dh-doctor-cta">
                <span>Meet Our Experts &amp; Story</span>
                <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </div>
</section>

<!-- ========================================================
     7. BENEFITS (4 CLEAN CARDS)
     ======================================================== -->
<section style="max-width: 1250px; margin: 30px auto 50px; padding: 0 20px;">
    <div class="dh-section-header">
        <div class="dh-section-kicker">KEY BENEFITS</div>
        <h2 class="dh-section-title">Benefits of Pure Ayurveda</h2>
    </div>

    <div class="dh-benefits-grid">
        <div class="dh-benefit-card">
            <div class="dh-benefit-icon"><i class="bi bi-flower2"></i></div>
            <h4 style="font-size:0.95rem; font-weight:800; color:var(--dh-navy); margin-bottom:6px;">100% Herbal</h4>
            <p style="font-size:0.82rem; color:#64748b; line-height:1.45; margin:0;">Pure botanical extracts sourced directly from certified organic cultivators.</p>
        </div>

        <div class="dh-benefit-card">
            <div class="dh-benefit-icon"><i class="bi bi-book-half"></i></div>
            <h4 style="font-size:0.95rem; font-weight:800; color:var(--dh-navy); margin-bottom:6px;">Ayurvedic Heritage</h4>
            <p style="font-size:0.82rem; color:#64748b; line-height:1.45; margin:0;">Formulations guided by authentic Charaka and Sushruta Samhita principles.</p>
        </div>

        <div class="dh-benefit-card">
            <div class="dh-benefit-icon"><i class="bi bi-cup-hot"></i></div>
            <h4 style="font-size:0.95rem; font-weight:800; color:var(--dh-navy); margin-bottom:6px;">Easy Consumption</h4>
            <p style="font-size:0.82rem; color:#64748b; line-height:1.45; margin:0;">Seamlessly blends with warm water or milk for fast absorption and convenience.</p>
        </div>

        <div class="dh-benefit-card">
            <div class="dh-benefit-icon"><i class="bi bi-award"></i></div>
            <h4 style="font-size:0.95rem; font-weight:800; color:var(--dh-navy); margin-bottom:6px;">Quality Assured</h4>
            <p style="font-size:0.82rem; color:#64748b; line-height:1.45; margin:0;">Every batch tested in NABL-accredited labs for purity and zero heavy metals.</p>
        </div>
    </div>
</section>

<!-- ========================================================
     8. WHY CHOOSE DHURIA (6 PHOTO CARDS)
     ======================================================== -->
<section class="dh-why-section">
    <div class="dh-section-header">
        <div class="dh-section-kicker">PURITY YOU CAN TRUST</div>
        <h2 class="dh-section-title">Why Choose Dhuria?</h2>
        <p class="dh-section-subtitle">Our commitment to purity, ethics, and uncompromised Ayurvedic quality.</p>
    </div>

    <div class="dh-why-grid">
        <div class="dh-why-card" style="background: linear-gradient(135deg, #081a30 0%, #0d2544 100%); border: 1px solid rgba(255,255,255,0.08); padding: 24px; min-height: 180px; display: flex; flex-direction: column; justify-content: space-between;">
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px;">
                <span class="dh-why-card-num" style="color: #d4af37; font-weight: 800; font-size: 11px;">01 / EXTRACTION</span>
                <i class="bi bi-flower1" style="font-size: 20px; color: #d4af37;"></i>
            </div>
            <div>
                <h4 class="dh-why-card-title" style="color: #ffffff; font-size: 16px; font-weight: 800; margin-bottom: 6px;">Pure Herb Sourcing</h4>
                <p class="dh-why-card-desc" style="color: #94a3b8; font-size: 12px; line-height: 1.45; margin: 0;">Handpicked herbs at the peak of their seasonal potency from certified organic cultivators.</p>
            </div>
        </div>

        <div class="dh-why-card" style="background: linear-gradient(135deg, #081a30 0%, #0d2544 100%); border: 1px solid rgba(255,255,255,0.08); padding: 24px; min-height: 180px; display: flex; flex-direction: column; justify-content: space-between;">
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px;">
                <span class="dh-why-card-num" style="color: #d4af37; font-weight: 800; font-size: 11px;">02 / HERITAGE</span>
                <i class="bi bi-book-half" style="font-size: 20px; color: #d4af37;"></i>
            </div>
            <div>
                <h4 class="dh-why-card-title" style="color: #ffffff; font-size: 16px; font-weight: 800; margin-bottom: 6px;">Traditional Process</h4>
                <p class="dh-why-card-desc" style="color: #94a3b8; font-size: 12px; line-height: 1.45; margin: 0;">Prepared through authentic decoctions and sun-drying methods per classical Samhitas.</p>
            </div>
        </div>

        <div class="dh-why-card" style="background: linear-gradient(135deg, #081a30 0%, #0d2544 100%); border: 1px solid rgba(255,255,255,0.08); padding: 24px; min-height: 180px; display: flex; flex-direction: column; justify-content: space-between;">
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px;">
                <span class="dh-why-card-num" style="color: #d4af37; font-weight: 800; font-size: 11px;">03 / FACILITY</span>
                <i class="bi bi-building-check" style="font-size: 20px; color: #d4af37;"></i>
            </div>
            <div>
                <h4 class="dh-why-card-title" style="color: #ffffff; font-size: 16px; font-weight: 800; margin-bottom: 6px;">GMP Clean Facility</h4>
                <p class="dh-why-card-desc" style="color: #94a3b8; font-size: 12px; line-height: 1.45; margin: 0;">Manufactured in pharmaceutical-grade cleanroom protocols with zero chemical additives.</p>
            </div>
        </div>

        <div class="dh-why-card" style="background: linear-gradient(135deg, #081a30 0%, #0d2544 100%); border: 1px solid rgba(255,255,255,0.08); padding: 24px; min-height: 180px; display: flex; flex-direction: column; justify-content: space-between;">
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px;">
                <span class="dh-why-card-num" style="color: #d4af37; font-weight: 800; font-size: 11px;">04 / SELECTION</span>
                <i class="bi bi-shield-check" style="font-size: 20px; color: #d4af37;"></i>
            </div>
            <div>
                <h4 class="dh-why-card-title" style="color: #ffffff; font-size: 16px; font-weight: 800; margin-bottom: 6px;">Rigorous Testing</h4>
                <p class="dh-why-card-desc" style="color: #94a3b8; font-size: 12px; line-height: 1.45; margin: 0;">Screened in NABL-accredited labs for microbial purity, pesticide absence, and bio-activity.</p>
            </div>
        </div>

        <div class="dh-why-card" style="background: linear-gradient(135deg, #081a30 0%, #0d2544 100%); border: 1px solid rgba(255,255,255,0.08); padding: 24px; min-height: 180px; display: flex; flex-direction: column; justify-content: space-between;">
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px;">
                <span class="dh-why-card-num" style="color: #d4af37; font-weight: 800; font-size: 11px;">05 / EXPERTISE</span>
                <i class="bi bi-person-badge" style="font-size: 20px; color: #d4af37;"></i>
            </div>
            <div>
                <h4 class="dh-why-card-title" style="color: #ffffff; font-size: 16px; font-weight: 800; margin-bottom: 6px;">Doctor Formulated</h4>
                <p class="dh-why-card-desc" style="color: #94a3b8; font-size: 12px; line-height: 1.45; margin: 0;">Formulated under the supervision of senior Ayurvedic Vaidyas and natural medicine doctors.</p>
            </div>
        </div>

        <div class="dh-why-card" style="background: linear-gradient(135deg, #081a30 0%, #0d2544 100%); border: 1px solid rgba(255,255,255,0.08); padding: 24px; min-height: 180px; display: flex; flex-direction: column; justify-content: space-between;">
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px;">
                <span class="dh-why-card-num" style="color: #d4af37; font-weight: 800; font-size: 11px;">06 / TRUST</span>
                <i class="bi bi-heart-pulse" style="font-size: 20px; color: #d4af37;"></i>
            </div>
            <div>
                <h4 class="dh-why-card-title" style="color: #ffffff; font-size: 16px; font-weight: 800; margin-bottom: 6px;">1,00,000+ Customers</h4>
                <p class="dh-why-card-desc" style="color: #94a3b8; font-size: 12px; line-height: 1.45; margin: 0;">A growing community of happy families across India experiencing authentic Ayurvedic health.</p>
            </div>
        </div>
    </div>
</section>

<!-- ========================================================
     7. CLIENT VIDEOS, CUSTOMER REVIEWS & PHOTO GALLERY
     ======================================================== -->
<section class="dh-proof-section" id="client-stories">
    <div class="dh-section-header">
        <div class="dh-section-kicker">CLIENT STORIES &amp; REAL RESULTS</div>
        <h2 class="dh-section-title">Client Videos, Reviews &amp; Photos</h2>
        <p class="dh-section-subtitle">Watch real stories shared by our clients, read verified customer reviews, and explore authentic customer photos.</p>
    </div>

    <!-- 7A. CLIENT PROVIDED VIDEOS -->
    <div class="dh-proof-subblock">
        <div class="dh-proof-subhead">
            <h3><i class="bi bi-play-circle-fill"></i> Client Video Stories</h3>
            <span class="dh-proof-badge"><i class="bi bi-camera-video-fill"></i> Real Experiences</span>
        </div>

        @php
            $hasDbVideos = isset($clientVideos) && $clientVideos->count() > 0;
            $fallbackVideos = [
                [
                    'title' => 'Liver Detox Transformation Story',
                    'subtitle' => 'Verified Client • 45 Days Ayurvedic Care',
                    'thumb' => asset('images/banner_liver_detox_hero_hd.jpg'),
                    'video_src' => '',
                    'youtube_id' => '',
                    'tag' => 'Client Video',
                ],
                [
                    'title' => 'Diabetes Pro MadhuCurex Experience',
                    'subtitle' => 'Verified Client • Daily Sugar Balance',
                    'thumb' => asset('images/banner_diabetes_pro_hero_hd.jpg'),
                    'video_src' => '',
                    'youtube_id' => '',
                    'tag' => 'Client Video',
                ],
                [
                    'title' => 'Pilecurex Kit Relief Testimonial',
                    'subtitle' => 'Verified Client • 100% Herbal Relief',
                    'thumb' => asset('images/banner_pilecurex_care_hd.jpg'),
                    'video_src' => '',
                    'youtube_id' => '',
                    'tag' => 'Client Video',
                ],
            ];
        @endphp

        <div class="dh-videos-grid">
            @if($hasDbVideos)
                @foreach($clientVideos as $video)
                    @php
                        $ytId = $video->youtube_id;
                        $directVideo = !$ytId ? $video->media_url : '';
                    @endphp
                    <div class="dh-video-card"
                         onclick="openVideoModal(@js($video->title ?? 'Client Video Story'), @js($video->subtitle ?? 'Verified Dhuria Customer'), @js($directVideo), @js($ytId ?? ''))">
                        <div class="dh-video-thumb-box">
                            @if($video->thumbnail_path || $ytId)
                                <img src="{{ $video->thumbnail_url }}" alt="{{ $video->title ?? 'Client Video' }}" loading="lazy">
                            @elseif($directVideo)
                                <video src="{{ $directVideo }}" preload="metadata" muted playsinline></video>
                            @else
                                <img src="{{ asset('images/enriched_nature_banner.jpg') }}" alt="{{ $video->title ?? 'Client Video' }}" loading="lazy">
                            @endif
                            <span class="dh-video-pill"><i class="bi bi-camera-video-fill"></i> Client Video</span>
                            <div class="dh-video-overlay">
                                <div class="dh-play-btn"><i class="bi bi-play-fill"></i></div>
                            </div>
                        </div>
                        <div class="dh-video-meta">
                            <div>
                                <h4 class="dh-video-title">{{ $video->title ?: 'Verified Client Story' }}</h4>
                                <p class="dh-video-sub">{{ $video->subtitle ?: 'Dhuria Ayurveda Customer' }}</p>
                            </div>
                            <span style="color: #f59e0b; font-size: 0.82rem; white-space: nowrap;">
                                @for($s = 1; $s <= ($video->rating ?? 5); $s++)★@endfor
                            </span>
                        </div>
                    </div>
                @endforeach
            @else
                @foreach($fallbackVideos as $fv)
                    <div class="dh-video-card"
                         onclick="openVideoModal(@js($fv['title']), @js($fv['subtitle']), '', '')">
                        <div class="dh-video-thumb-box">
                            <img src="{{ $fv['thumb'] }}" alt="{{ $fv['title'] }}" loading="lazy">
                            <span class="dh-video-pill"><i class="bi bi-camera-video-fill"></i> {{ $fv['tag'] }}</span>
                            <div class="dh-video-overlay">
                                <div class="dh-play-btn"><i class="bi bi-play-fill"></i></div>
                            </div>
                        </div>
                        <div class="dh-video-meta">
                            <div>
                                <h4 class="dh-video-title">{{ $fv['title'] }}</h4>
                                <p class="dh-video-sub">{{ $fv['subtitle'] }}</p>
                            </div>
                            <span style="color: #f59e0b; font-size: 0.82rem; white-space: nowrap;">★★★★★</span>
                        </div>
                    </div>
                @endforeach
            @endif
        </div>
    </div>

    <!-- 7B. VERIFIED CUSTOMER REVIEWS -->
    <div class="dh-proof-subblock">
        <div class="dh-proof-subhead">
            <h3><i class="bi bi-chat-quote-fill"></i> Customer Reviews</h3>
            <span class="dh-proof-badge"><span style="color:#f59e0b;">★★★★★</span> 4.9 / 5 Verified Buyers</span>
        </div>

        @php
            $displayTestimonials = ($testimonials && $testimonials->count() > 0) ? $testimonials : collect([
                (object)['name' => 'Rajesh Sharma', 'location' => 'New Delhi', 'rating' => 5, 'photo_path' => null, 'content' => 'MadhuCurex powder helped bring real balance to my daily routine within weeks. Pure herbal taste and zero side effects.'],
                (object)['name' => 'Sunita Verma', 'location' => 'Jaipur', 'rating' => 5, 'photo_path' => null, 'content' => 'Dhuria Liver Detox capsules improved my digestion and energy levels noticeably. Truly honest and authentic Ayurveda.'],
                (object)['name' => 'Amit Patel', 'location' => 'Ahmedabad', 'rating' => 5, 'photo_path' => null, 'content' => 'Pilecurex Kit gave gentle and lasting relief. Packaging was discreet and delivery arrived right on time.'],
            ]);
        @endphp

        <div class="owl-carousel dh-reviews-carousel owl-theme">
            @foreach($displayTestimonials as $t)
                <div style="background:#fff; border:1px solid #e2e8f0; border-radius:18px; padding:24px; box-shadow:0 4px 15px rgba(0,0,0,0.03); display:flex; flex-direction:column; justify-content:space-between; min-height: 220px; margin: 6px;">
                    <div>
                        <div style="color:#f59e0b; margin-bottom:8px; font-size:0.95rem;">
                            @for($s = 1; $s <= ($t->rating ?? 5); $s++)★@endfor
                        </div>
                        <p style="font-size:0.88rem; line-height:1.6; color:#475569; font-style:italic; margin-bottom:18px;">
                            "{{ $t->content }}"
                        </p>
                    </div>
                    <div style="display:flex; align-items:center; gap:12px; border-top:1px solid #f1f5f9; padding-top:12px;">
                        @if(!empty($t->photo_path))
                            <img src="{{ asset($t->photo_path) }}" alt="{{ $t->name }}" style="width:42px; height:42px; border-radius:50%; object-fit:cover; border:2px solid #d4af37;">
                        @else
                            <div style="width:40px; height:40px; border-radius:50%; background:#081a30; color:#ffffff; display:flex; align-items:center; justify-content:center; font-weight:800; font-size:0.85rem;">{{ strtoupper(substr($t->name, 0, 1)) }}</div>
                        @endif
                        <div>
                            <div style="font-weight:700; font-size:0.86rem; color:#061528;">{{ $t->name }}</div>
                            <div style="font-size:0.75rem; color:#10b981; font-weight:600;"><i class="bi bi-patch-check-fill"></i> Verified Buyer &bull; {{ $t->location ?? 'India' }}</div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- 7C. CLIENT & CUSTOMER PHOTO GALLERY -->
    <div class="dh-proof-subblock" style="margin-bottom: 0;">
        <div class="dh-proof-subhead">
            <h3><i class="bi bi-images"></i> Customer &amp; Client Photos</h3>
            <span class="dh-proof-badge"><i class="bi bi-patch-check-fill"></i> Authentic Gallery</span>
        </div>

        @php
            $hasDbPhotos = isset($clientPhotos) && $clientPhotos->count() > 0;
            $fallbackPhotos = [
                [
                    'title' => 'Ayurvedic Doctors Consultation Panel',
                    'subtitle' => 'Guided by experienced Vaidyas',
                    'src' => asset('images/doctor_team_portrait.jpg'),
                ],
                [
                    'title' => 'Pilecurex Herbal Wellness Kit',
                    'subtitle' => '100% Natural & Non-Toxic Care',
                    'src' => asset('images/floramade_slider_pilecurex_hd.jpg'),
                ],
                [
                    'title' => 'Pure Himalayan Botanical Sourcing',
                    'subtitle' => 'Fresh herbs & traditional preparation',
                    'src' => asset('images/enriched_nature_banner.jpg'),
                ],
                [
                    'title' => 'Himalayan Pure Shilajit Resin',
                    'subtitle' => 'NABL Lab Tested Purity',
                    'src' => asset('images/card_shilajit_hd.jpg'),
                ],
            ];
        @endphp

        <div class="dh-photos-grid">
            @if($hasDbPhotos)
                @foreach($clientPhotos as $photo)
                    <div class="dh-photo-card"
                         onclick="openPhotoModal(@js($photo->media_url), @js($photo->title ?? 'Customer Photo'), @js($photo->subtitle ?? 'Verified Dhuria Customer'))">
                        <img src="{{ $photo->media_url }}" alt="{{ $photo->title ?? 'Client Photo' }}" loading="lazy">
                        <span class="dh-photo-zoom-icon"><i class="bi bi-arrows-fullscreen"></i></span>
                        @if($photo->title || $photo->subtitle)
                            <div class="dh-photo-caption">
                                @if($photo->title)<p class="dh-photo-caption-title">{{ $photo->title }}</p>@endif
                                @if($photo->subtitle)<p class="dh-photo-caption-sub">{{ $photo->subtitle }}</p>@endif
                            </div>
                        @endif
                    </div>
                @endforeach
            @else
                @foreach($fallbackPhotos as $fp)
                    <div class="dh-photo-card"
                         onclick="openPhotoModal(@js($fp['src']), @js($fp['title']), @js($fp['subtitle']))">
                        <img src="{{ $fp['src'] }}" alt="{{ $fp['title'] }}" loading="lazy">
                        <span class="dh-photo-zoom-icon"><i class="bi bi-arrows-fullscreen"></i></span>
                        <div class="dh-photo-caption">
                            <p class="dh-photo-caption-title">{{ $fp['title'] }}</p>
                            <p class="dh-photo-caption-sub">{{ $fp['subtitle'] }}</p>
                        </div>
                    </div>
                @endforeach
            @endif
        </div>
    </div>
</section>

<!-- VIDEO LIGHTBOX MODAL -->
<div class="dh-media-modal" id="dhVideoModal" onclick="if(event.target === this) closeVideoModal()">
    <div class="dh-media-modal-box">
        <button type="button" class="dh-media-modal-close" onclick="closeVideoModal()" aria-label="Close video">&times;</button>
        <div class="dh-media-modal-body" id="dhVideoModalBody" style="min-height: 320px;"></div>
        <div class="dh-media-modal-footer">
            <div id="dhVideoModalTitle" style="font-weight: 800; font-size: 1rem; color: #fef08a;"></div>
            <div id="dhVideoModalSub" style="font-size: 0.82rem; color: #cbd5e1; margin-top: 2px;"></div>
        </div>
    </div>
</div>

<!-- PHOTO LIGHTBOX MODAL -->
<div class="dh-media-modal" id="dhPhotoModal" onclick="if(event.target === this) closePhotoModal()">
    <div class="dh-media-modal-box" style="max-width: 720px;">
        <button type="button" class="dh-media-modal-close" onclick="closePhotoModal()" aria-label="Close photo">&times;</button>
        <div class="dh-media-modal-body" style="background: #061528;">
            <img id="dhPhotoModalImg" src="" alt="" style="max-width: 100%; max-height: 72vh; object-fit: contain; display: block;">
        </div>
        <div class="dh-media-modal-footer">
            <div id="dhPhotoModalTitle" style="font-weight: 800; font-size: 1rem; color: #fef08a;"></div>
            <div id="dhPhotoModalSub" style="font-size: 0.82rem; color: #cbd5e1; margin-top: 2px;"></div>
        </div>
    </div>
</div>

<!-- ========================================================
     INTERACTIVE JAVASCRIPT
     ======================================================== -->
<script>
function filterHomeProducts(catId, btnEl) {
    document.querySelectorAll('.dh-home-cat-pill').forEach(btn => btn.classList.remove('active'));
    if (btnEl) btnEl.classList.add('active');

    const items = document.querySelectorAll('.dh-home-product-item');
    items.forEach(card => {
        if (catId === 'all' || card.getAttribute('data-category-id') === String(catId)) {
            card.style.display = 'flex';
        } else {
            card.style.display = 'none';
        }
    });
}

function openVideoModal(title, subtitle, videoSrc, youtubeId) {
    const modal = document.getElementById('dhVideoModal');
    const body = document.getElementById('dhVideoModalBody');
    document.getElementById('dhVideoModalTitle').textContent = title || 'Client Video Story';
    document.getElementById('dhVideoModalSub').textContent = subtitle || '';

    if (youtubeId) {
        body.innerHTML = '<iframe width="100%" height="440" src="https://www.youtube.com/embed/' + encodeURIComponent(youtubeId) + '?autoplay=1&rel=0" title="Client Video" frameborder="0" allow="autoplay; encrypted-media; picture-in-picture" allowfullscreen style="display:block;"></iframe>';
    } else if (videoSrc) {
        body.innerHTML = '<video controls autoplay playsinline style="width:100%; max-height:70vh; display:block; background:#000;"><source src="' + videoSrc.replace(/"/g, '&quot;') + '"></video>';
    } else {
        body.innerHTML = '<div style="padding:48px 24px; text-align:center; color:#e2e8f0;"><i class="bi bi-camera-video" style="font-size:2.8rem; color:#d4af37; display:block; margin-bottom:12px;"></i><div style="font-weight:800; font-size:1.05rem; margin-bottom:6px;">Client Video Ready</div><p style="font-size:0.85rem; color:#94a3b8; max-width:420px; margin:0 auto;">Upload the client video file (MP4/WebM) or paste a YouTube link in Admin Panel &rarr; Videos &amp; Photos to play it right here.</p></div>';
    }

    modal.classList.add('open');
    document.body.style.overflow = 'hidden';
}

function closeVideoModal() {
    const modal = document.getElementById('dhVideoModal');
    const body = document.getElementById('dhVideoModalBody');
    modal.classList.remove('open');
    body.innerHTML = '';
    document.body.style.overflow = '';
}

function openPhotoModal(src, title, subtitle) {
    const modal = document.getElementById('dhPhotoModal');
    document.getElementById('dhPhotoModalImg').src = src;
    document.getElementById('dhPhotoModalTitle').textContent = title || 'Customer Photo';
    document.getElementById('dhPhotoModalSub').textContent = subtitle || '';
    modal.classList.add('open');
    document.body.style.overflow = 'hidden';
}

function closePhotoModal() {
    const modal = document.getElementById('dhPhotoModal');
    modal.classList.remove('open');
    document.getElementById('dhPhotoModalImg').src = '';
    document.body.style.overflow = '';
}

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeVideoModal();
        closePhotoModal();
    }
});

document.addEventListener("DOMContentLoaded", function() {
    setTimeout(function() {
        if(window.jQuery && jQuery().owlCarousel) {
            var navBtns = ['<i class="bi bi-chevron-left"></i>', '<i class="bi bi-chevron-right"></i>'];

            jQuery('.dh-hero-slider').owlCarousel({
                loop: true,
                margin: 0,
                nav: true,
                navText: navBtns,
                dots: true,
                autoplay: true,
                autoplayTimeout: 5500,
                autoplayHoverPause: true,
                items: 1
            });

            jQuery('.dh-reviews-carousel').owlCarousel({
                loop: {{ ($displayTestimonials->count() ?? 0) > 3 ? 'true' : 'false' }},
                margin: 20,
                nav: true,
                navText: navBtns,
                dots: true,
                autoplay: true,
                autoplayTimeout: 5000,
                autoplayHoverPause: true,
                responsive: {
                    0: { items: 1 },
                    680: { items: 2 },
                    992: { items: 3 }
                }
            });
        }
    }, 250);
});
</script>

@endsection
