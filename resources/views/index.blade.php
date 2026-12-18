@extends('templates.base::layouts.master')

@section('head')
<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Montserrat:500,600,700|Lora:400,400i&display=swap">
<style>
    body.Dream .navigation-holder,
    body.Dream .footer-background { display: none !important; }
    .dream-page { background: #fff; color: #767676; font-family: Lora, Georgia, serif; }
    .dream-page h1, .dream-page h2, .dream-page h3, .dream-page h4, .dream-page a, .dream-page button, .dream-page input, .dream-page li, .dream-page span { font-family: Montserrat, "Segoe UI", sans-serif; }
    .dream-page h1, .dream-page h2, .dream-page h3, .dream-page h4, .dream-page p { color: #343434; }
    .dream-page p { font-family: Lora, Georgia, serif; }
    .dream-page a { color: #425cbb; text-decoration: none; }
    .dream-wrap { width: min(1120px, calc(100% - 40px)); margin: 0 auto; }
    .dream-nav { position: absolute; top: 0; left: 0; right: 0; z-index: 3; }
    .dream-bar { display: flex; align-items: center; gap: 18px; min-height: 72px; flex-wrap: nowrap; }
    .dream-page .dream-nav a.dream-mark { color: #fff; font-size: 22px; font-weight: 600; letter-spacing: 0; text-transform: none; flex: 0 0 auto; }
    .dream-links { display: flex; flex-wrap: nowrap; gap: 16px; list-style: none; margin: 0; padding: 0; flex: 1; min-width: 0; }
    .dream-page .dream-nav a { color: #fff; font-size: 12px; letter-spacing: 0.08em; text-transform: uppercase; white-space: nowrap; }
    .dream-tools { display: flex; gap: 12px; flex: 0 0 auto; }
    .dream-hero { position: relative; min-height: 640px; background: #1c2430 center / cover no-repeat; display: flex; align-items: center; justify-content: center; text-align: center; }
    .dream-hero:after { content: ""; position: absolute; inset: 0; background: rgba(18, 24, 34, 0.46); }
    .dream-hero-copy { position: relative; z-index: 1; padding: 90px 20px 70px; }
    .dream-hero h1, .dream-hero p, .dream-hero a { color: #fff; }
    .dream-hero h1 { margin: 0 0 12px; font-size: 84px; font-weight: 600; letter-spacing: -0.03em; color: #fff; }
    .dream-hero p { margin: 0 0 26px; color: #fff; font-size: 18px; }
    .dream-page a.dream-btn { display: inline-block; background: #425cbb; color: #fff; border: 1px solid #425cbb; border-radius: 40px; padding: 12px 26px; font-size: 12px; letter-spacing: 0.08em; text-transform: uppercase; }
    .dream-socials { position: absolute; left: 0; right: 0; bottom: 22px; z-index: 1; display: flex; justify-content: center; gap: 16px; }
    .dream-page .dream-socials a { color: #fff; font-size: 14px; display: inline-flex; }
    .dream-page .dream-socials svg { width: 16px; height: 16px; display: block; }
    .dream-intro { text-align: center; padding: 72px 0 28px; }
    .dream-intro h2 { margin: 0 0 12px; font-size: 28px; font-weight: 600; color: #343434; }
    .dream-page p.dream-sub { max-width: 620px; margin: 0 auto; color: #767676; }
    .dream-stats { position: relative; background: #8ea4b8 center / cover no-repeat; padding: 72px 0; }
    .dream-stats:after { content: ""; position: absolute; inset: 0; background: rgba(70, 100, 130, 0.38); }
    .dream-stat-row { position: relative; z-index: 1; display: grid; grid-template-columns: repeat(4, 1fr); gap: 18px; text-align: center; }
    .dream-stats h3, .dream-stats p, .dream-stats span { color: #fff; }
    .dream-ico { width: 36px; height: 36px; margin: 0 auto 10px; color: #fff; }
    .dream-stats h3 { margin: 0; font-size: 32px; font-weight: 600; color: #fff; }
    .dream-page .dream-stats p { margin: 6px 0 0; color: #fff; font-style: italic; }
    .dream-services { padding: 10px 0 40px; }
    .dream-service-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 36px 48px; }
    .dream-service { display: grid; grid-template-columns: 42px 1fr; gap: 14px; }
    .dream-service svg { width: 32px; height: 32px; color: #425cbb; }
    .dream-service h3 { margin: 0 0 8px; font-size: 13px; letter-spacing: 0.06em; text-transform: uppercase; color: #343434; }
    .dream-page .dream-service p { margin: 0; color: #767676; font-size: 15px; line-height: 1.6; }
    .dream-quote { padding: 40px 0 20px; }
    .dream-quote-grid { display: grid; grid-template-columns: 280px 1fr; gap: 40px; align-items: center; }
    .dream-quote img { width: 240px; max-width: 100%; display: block; }
    .dream-quote blockquote { margin: 0 0 16px; font-size: 22px; line-height: 1.5; color: #343434; font-family: Lora, Georgia, serif; }
    .dream-quote h3 { margin: 0; font-size: 16px; color: #343434; }
    .dream-page p.dream-role { margin: 4px 0 0; color: #9a9a9a; letter-spacing: 0.08em; text-transform: uppercase; font-size: 12px; font-family: Montserrat, sans-serif; }
    .dream-blog { padding: 10px 0 50px; }
    .dream-cards { display: grid; grid-template-columns: repeat(3, 1fr); gap: 22px; text-align: left; }
    .dream-card { background: #fff; box-shadow: 0 10px 30px rgba(0,0,0,0.06); }
    .dream-card img { width: 100%; height: 180px; object-fit: cover; display: block; }
    .dream-card div { padding: 16px 16px 20px; }
    .dream-page p.dream-cats { margin: 0 0 8px; color: #425cbb; font-size: 11px; letter-spacing: 0.06em; text-transform: uppercase; font-family: Montserrat, sans-serif; }
    .dream-card h3 { margin: 0 0 12px; font-size: 16px; line-height: 1.4; color: #343434; }
    .dream-page p.dream-meta { margin: 0; color: #9a9a9a; font-size: 12px; font-family: Montserrat, sans-serif; }
    .dream-blog-btn { text-align: center; margin-top: 28px; }
    .dream-logos { background: #f4f4f4; padding: 36px 0; }
    .dream-logo-row { display: flex; align-items: center; justify-content: space-between; gap: 18px; flex-wrap: wrap; }
    .dream-logo-row img { height: 28px; width: auto; max-width: 140px; object-fit: contain; filter: grayscale(1); opacity: 0.45; }
    .dream-cta { background: #425cbb; text-align: center; padding: 54px 16px; }
    .dream-cta h2, .dream-cta a { color: #fff; }
    .dream-cta h2 { margin: 0 0 22px; font-size: 26px; font-weight: 600; color: #fff; }
    .dream-page a.dream-ghost { display: inline-block; color: #fff; background: transparent; border: 1px solid rgba(255,255,255,0.85); border-radius: 40px; padding: 10px 22px; font-size: 12px; letter-spacing: 0.08em; text-transform: uppercase; }
    .dream-footer { background: #232323; padding: 54px 0 18px; }
    .dream-footer h2, .dream-footer h3, .dream-footer p, .dream-footer a, .dream-footer li { color: #f5f5f5; }
    .dream-foot-grid { display: grid; grid-template-columns: 1fr 1.3fr 1.2fr; gap: 28px; }
    .dream-foot-mark { font-size: 28px; font-weight: 600; }
    .dream-page p.dream-foot-note { color: #c8c8c8; font-style: italic; margin: 8px 0 14px; }
    .dream-footer ul { list-style: none; margin: 0; padding: 0; display: block; }
    .dream-footer li { display: block; margin: 0 0 8px; }
    .dream-page .dream-foot-links a { display: inline-block; text-transform: uppercase; letter-spacing: 0.08em; font-size: 11px; }
    .dream-page .dream-footer a { color: #d7d7d7; font-size: 13px; }
    .dream-page a.dream-foot-mark { color: #fff; font-size: 28px; }
    .dream-footer h3 { margin: 0 0 12px; font-size: 12px; letter-spacing: 0.08em; text-transform: uppercase; color: #fff; }
    .dream-news { display: flex; gap: 10px; align-items: flex-start; margin: 0 0 12px; }
    .dream-news img { width: 42px; height: 42px; object-fit: cover; flex: 0 0 auto; display: block; }
    .dream-page p.dream-news-title { margin: 0; color: #f5f5f5; font-family: Montserrat, sans-serif; font-size: 14px; }
    .dream-page p.dream-news-date { margin: 2px 0 0; color: #9a9a9a; font-size: 12px; }
    .dream-signup { display: flex; max-width: 320px; margin: 10px 0 18px; }
    .dream-signup input { flex: 1; border: 0; padding: 10px 12px; font-size: 14px; }
    .dream-page button.dream-go { background: #425cbb; color: #fff; border: 0; padding: 0 16px; letter-spacing: 0.06em; cursor: pointer; }
    .dream-page .dream-footer .dream-socials { position: static; justify-content: flex-start; }
    .dream-fine { margin-top: 28px; padding-top: 14px; border-top: 1px solid #3a3a3a; font-size: 12px; }
    .dream-page p.dream-fine, .dream-page .dream-fine a { color: #9a9a9a; }
    .dream-page .dream-fine a { text-decoration: underline; }
    .dream-up { position: fixed; right: 18px; bottom: 18px; z-index: 6; width: 42px; height: 42px; border-radius: 50%; background: #6b6b6b; display: flex; align-items: center; justify-content: center; }
    .dream-page a.dream-up { color: #fff; }
    @media (max-width: 900px) {
        .dream-hero h1 { font-size: 52px; }
        .dream-stat-row, .dream-service-grid, .dream-quote-grid, .dream-cards, .dream-foot-grid { grid-template-columns: 1fr; }
        .dream-bar { flex-wrap: wrap; min-height: 56px; }
        .dream-mark { margin-right: auto; }
        .dream-links { order: 3; flex: 1 0 100%; display: grid; grid-template-columns: repeat(4, max-content); justify-content: space-between; gap: 8px 12px; padding-bottom: 8px; }
        .dream-page .dream-nav a { font-size: 11px; letter-spacing: 0.04em; }
        .dream-page .dream-nav a.dream-mark { font-size: 20px; letter-spacing: 0; text-transform: none; }
    }
</style>
@endsection

@section('content')
<div class="dream-page" id="dream-top">
    <header class="dream-nav">
        <div class="dream-wrap dream-bar">
            <a class="dream-mark" href="{{ site_url() }}">Dream</a>
            <ul class="dream-links">
                <li><a href="{{ site_url() }}">Home</a></li>
                <li><a href="{{ site_url() }}blog">Blog</a></li>
                <li><a href="{{ site_url() }}shop">Shop</a></li>
                <li><a href="{{ site_url() }}services">Services</a></li>
                <li><a href="{{ site_url() }}about">About</a></li>
                <li><a href="{{ site_url() }}portfolio">Portfolio</a></li>
                <li><a href="{{ site_url() }}text-page">Text Page</a></li>
                <li><a href="{{ site_url() }}contacts">Contacts</a></li>
            </ul>
            <div class="dream-tools">
                <a href="{{ site_url() }}search" aria-label="Search">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="11" cy="11" r="6" stroke="currentColor" stroke-width="1.6"/><path d="M16 16l5 5" stroke="currentColor" stroke-width="1.6"/></svg>
                </a>
                <a href="{{ site_url() }}shop" aria-label="Cart">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M6 7h15l-1.5 9h-12L5 4H2" stroke="currentColor" stroke-width="1.6"/><circle cx="9" cy="20" r="1.2" fill="currentColor"/><circle cx="18" cy="20" r="1.2" fill="currentColor"/></svg>
                </a>
            </div>
        </div>
    </header>

    <section class="dream-hero" style="background-image: url('{{ template_asset('img/agency/hero.jpg') }}');">
        <div class="dream-hero-copy">
            <h1>Dream.</h1>
            <p>A beautiful collection of hand-crafted web components</p>
            <a class="dream-btn" href="{{ site_url() }}">Watch video</a>
        </div>
        <div class="dream-socials">
            <a href="{{ site_url() }}" aria-label="Facebook"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M14.2 8.2h2.1V5.4h-2.1c-2.3 0-3.8 1.5-3.8 3.8v1.6H8.2v2.7h2.2V19h2.9v-5.5h2.3l.5-2.7h-2.8V9.4c0-.7.3-1.2 1.1-1.2z"/></svg></a>
            <a href="{{ site_url() }}" aria-label="Twitter"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M20 7.5c-.6.3-1.2.4-1.8.5.6-.4 1.1-1 1.4-1.7-.6.4-1.3.6-2 .8A3.1 3.1 0 0012.2 9.7c0 .2 0 .5.1.7-2.6-.1-4.8-1.4-6.3-3.2-.3.5-.4 1-.4 1.6 0 1.1.5 2 1.4 2.6-.5 0-1-.1-1.4-.4v.1c0 1.5 1.1 2.8 2.5 3.1-.3.1-.6.1-.9.1-.2 0-.4 0-.6-.1.4 1.2 1.6 2.1 3 2.2A6.3 6.3 0 014 17.5 8.9 8.9 0 008.8 19c5.7 0 8.8-4.7 8.8-8.8v-.4c.6-.4 1.1-1 1.5-1.6-.5.2-1.1.4-1.1.3z"/></svg></a>
            <a href="{{ site_url() }}" aria-label="Google plus"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="none" stroke="currentColor" stroke-width="1.6" d="M10.2 8.2h4.2v1.8H12a3.2 3.2 0 11.1 3.2H9.4"/><path fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" d="M17.2 9.2v5.2M14.8 11.8h4.8"/></svg></a>
            <a href="{{ site_url() }}" aria-label="Pinterest"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="7.2" fill="none" stroke="currentColor" stroke-width="1.5"/><path fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" d="M10.6 17.4c.5-1.6 1-3.2 1.2-4.2.2-.6.6-1.8-.1-2.4-.6-.5-1.4-.2-1.6.6-.2.8 0 1.6.2 2.1 0 0-.6.4-.8-1.1-.3-1.8.6-3.4 2.2-3.8 1.8-.5 3.4.5 3.5 2.1.2 1.8-.7 3.4-1.6 4.4"/></svg></a>
            <a href="{{ site_url() }}" aria-label="YouTube"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3.5" y="7" width="17" height="10" rx="2.4" fill="none" stroke="currentColor" stroke-width="1.5"/><path fill="currentColor" d="M11 9.6v4.8l4.2-2.4z"/></svg></a>
        </div>
    </section>

    <section class="dream-intro">
        <div class="dream-wrap">
            <h2>Your Creative Collective</h2>
            <p class="dream-sub">Our diverse team comprises talent from a range of design disciplines working together to deliver effective solutions</p>
        </div>
    </section>

    <section class="dream-stats" style="background-image: url('{{ template_asset('img/agency/stats.jpg') }}');">
        <div class="dream-wrap dream-stat-row">
            <div>
                <svg class="dream-ico" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M8 15.2c-2 .6-3.4 1.8-3.6 3.6h5.4c.2-1.3 1.2-2.2 2.5-2.7" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><path d="M8.4 14.6c.3-2.2 1.5-3.8 2.5-5.6.8-1.3.3-2.6-.8-3.3-1.1-.6-.9-2.2.5-2.7 1.6-.5 3 .6 3.1 2.2.2 1.7-.3 2.9.6 4.5 1 1.8 2.5 2.9 2.6 4.8" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                <h3>16,000+</h3>
                <p>Customers strong</p>
            </div>
            <div>
                <svg class="dream-ico" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 4.2c-3.2 0-5.6 2.5-5.6 5.8 0 1.6.3 3.2.3 3.2" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/><path d="M12 7c-1.7 0-3.1 1.4-3.1 3.3 0 1.5.5 3.1.8 4.2" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/><path d="M12 9.6c-.6 0-1.1.6-1.1 1.6 0 1.1.4 2.3.6 3.2" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/><path d="M12 4.2c3.2 0 5.6 2.7 5.6 6.4 0 3.2-1.1 5.8-1.9 7.6" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/><path d="M14.4 8.1c.6.8.9 1.8.9 3.1 0 2-.6 4.1-1.3 6" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/><path d="M8.2 16.2c.9 1.6 2 2.8 3.4 3.4 1.2.5 2.3.3 3.3-.3" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg>
                <h3>16</h3>
                <p>Passionate team members</p>
            </div>
            <div>
                <svg class="dream-ico" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="8.2" r="3.6" stroke="currentColor" stroke-width="1.5"/><path d="M8.6 8.2h6.8" stroke="currentColor" stroke-width="1.4"/><path d="M16.2 6.4l1.8-1.2M7.8 6.4L6 5.2" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/><path d="M8.2 13.4h7.6l1.2 5.2H7L8.2 13.4z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/><circle cx="12" cy="15.6" r="0.7" fill="currentColor"/></svg>
                <h3>82</h3>
                <p>Launched startups</p>
            </div>
            <div>
                <svg class="dream-ico" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M9 4.2L6.8 7 4 8.2 6.2 20h3.8l.8-6.2h2.4l.8 6.2H18L20.2 8.2 17.2 7 15 4.2" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/><path d="M9 4.2c.8 1.3 1.8 2 3 2s2.2-.7 3-2" stroke="currentColor" stroke-width="1.5"/><path d="M11 9.2v4.2M13 9.2v4.2" stroke="currentColor" stroke-width="1.4"/></svg>
                <h3>Zero</h3>
                <p>Plaid cardigans</p>
            </div>
        </div>
    </section>

    <section class="dream-intro">
        <div class="dream-wrap">
            <h2>Your Creative Collective</h2>
            <p class="dream-sub">Our diverse team comprises talent from a range of design disciplines working together to deliver effective solutions</p>
        </div>
    </section>

    <section class="dream-services">
        <div class="dream-wrap dream-service-grid">
            <article class="dream-service">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="3" y="4" width="18" height="14" rx="1.4" stroke="currentColor" stroke-width="1.5"/><path d="M3 8h18M15 8v10" stroke="currentColor" stroke-width="1.5"/><circle cx="6" cy="6" r="0.6" fill="currentColor"/><circle cx="8.2" cy="6" r="0.6" fill="currentColor"/><circle cx="10.4" cy="6" r="0.6" fill="currentColor"/></svg>
                <div>
                    <h3>Interface Design</h3>
                    <p>Dream comes packed with flexible content blocks and Microweber CMS &amp; Website Builder - this makes building your perfect layout easier than ever before.</p>
                </div>
            </article>
            <article class="dream-service">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="9" cy="10" r="4.2" stroke="currentColor" stroke-width="1.5"/><circle cx="15" cy="10" r="4.2" stroke="currentColor" stroke-width="1.5"/><circle cx="12" cy="14.6" r="4.2" stroke="currentColor" stroke-width="1.5"/></svg>
                <div>
                    <h3>User Interaction</h3>
                    <p>Combine multiple purpose-built elements to craft your perfect, conversion focussed landing page - and do it all in the comfort of your browser.</p>
                </div>
            </article>
            <article class="dream-service">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M9.2 18c-2-.4-3.6-2-3.6-4 0-1.3.6-2.4 1.5-3.1-.3-.7-.5-1.4-.5-2.1C6.6 6.4 8.3 4.8 10.2 4.8c.6 0 1.1.1 1.6.4.6-1 1.6-1.7 2.8-1.7 2 0 3.6 1.5 3.6 3.4 0 .4-.1.8-.2 1.2 1.4.6 2.4 1.9 2.4 3.4 0 1.5-.8 2.8-2.1 3.4.2.4.3.9.3 1.4 0 2-1.7 3.5-3.8 3.5H12" stroke="currentColor" stroke-width="1.4" stroke-linejoin="round"/><path d="M12 6.2V17" stroke="currentColor" stroke-width="1.3"/></svg>
                <div>
                    <h3>Internet Of Things</h3>
                    <p>Clever social integrations such as Mail Chimp, Compaign Monitor and styled Twitter feeds give your site a dynamic edge.</p>
                </div>
            </article>
            <article class="dream-service">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 13V12a7 7 0 0114 0v1" stroke="currentColor" stroke-width="1.6"/><rect x="3.2" y="13" width="4.2" height="6.2" rx="1.2" stroke="currentColor" stroke-width="1.6"/><rect x="16.6" y="13" width="4.2" height="6.2" rx="1.2" stroke="currentColor" stroke-width="1.6"/></svg>
                <div>
                    <h3>Product Design</h3>
                    <p>Flexible data attribute modifiers make customising elements fast and easy. Add overlays, scrims and adjust plugin parameters all from the HTML.</p>
                </div>
            </article>
        </div>
    </section>

    <section class="dream-quote">
        <div class="dream-wrap dream-quote-grid">
            <img src="{{ template_asset('img/agency/avatar.png') }}" alt="">
            <div>
                <blockquote>&ldquo;I was a blown away by the design quality and sheer level of attention-to-detail, sweet!&rdquo;</blockquote>
                <h3>&mdash; Dan Gibson</h3>
                <p class="dream-role">Interface Designer</p>
            </div>
        </div>
    </section>

    <section class="dream-intro">
        <div class="dream-wrap">
            <h2>Your Creative Collective</h2>
            <p class="dream-sub">Our diverse team comprises talent from a range of design disciplines working together to deliver effective solutions</p>
        </div>
    </section>

    <section class="dream-blog">
        <div class="dream-wrap">
            <div class="dream-cards">
                <article class="dream-card">
                    <img src="{{ template_asset('img/agency/blog-camera.jpg') }}" alt="">
                    <div>
                        <p class="dream-cats">B1 Category 2 &nbsp; B2 Category 2</p>
                        <h3>Opinion: Mobile camera apps have reached saturation point</h3>
                        <p class="dream-meta">by ADMIN ISTRATOR</p>
                    </div>
                </article>
                <article class="dream-card">
                    <img src="{{ template_asset('img/agency/blog-laptop.jpg') }}" alt="">
                    <div>
                        <p class="dream-cats">B1 Category 1 &nbsp; B1 Category 3</p>
                        <h3>Doing more with less: A guide to downsized living</h3>
                        <p class="dream-meta">by ADMIN ISTRATOR</p>
                    </div>
                </article>
                <article class="dream-card">
                    <img src="{{ template_asset('img/agency/blog-mountains.jpg') }}" alt="">
                    <div>
                        <p class="dream-cats">B1 Category 1 &nbsp; B1 Category 2</p>
                        <h3>Opinion: Mobile camera apps have reached saturation point</h3>
                        <p class="dream-meta">by ADMIN ISTRATOR</p>
                    </div>
                </article>
            </div>
            <div class="dream-blog-btn">
                <a class="dream-btn" href="{{ site_url() }}blog">View the blog</a>
            </div>
        </div>
    </section>

    <section class="dream-logos">
        <div class="dream-wrap dream-logo-row">
            <img src="{{ template_asset('img/agency/logo-dribbble.png') }}" alt="dribbble">
            <img src="{{ template_asset('img/agency/logo-microsoft.png') }}" alt="Microsoft">
            <img src="{{ template_asset('img/agency/logo-envato.png') }}" alt="envato">
            <img src="{{ template_asset('img/agency/logo-google.png') }}" alt="Google">
            <img src="{{ template_asset('img/agency/logo-spotify.png') }}" alt="Spotify">
        </div>
    </section>

    <section class="dream-cta">
        <h2>Interested in working with Dream?</h2>
        <a class="dream-ghost" href="{{ site_url() }}contacts">Lets Talk</a>
    </section>

    <footer class="dream-footer">
        <div class="dream-wrap">
            <div class="dream-foot-grid">
                <div>
                    <a class="dream-foot-mark" href="{{ site_url() }}">Dream</a>
                    <p class="dream-foot-note">Microweber CMS &amp; Website Builder</p>
                    <ul class="dream-foot-links">
                        <li><a href="{{ site_url() }}">Home 1</a></li>
                        <li><a href="{{ site_url() }}home-2">Home 2</a></li>
                        <li><a href="{{ site_url() }}home-4">Home 4</a></li>
                        <li><a href="{{ site_url() }}blog">Blog 1</a></li>
                        <li><a href="{{ site_url() }}blog-2">Blog 2</a></li>
                    </ul>
                </div>
                <div>
                    <h3>Recent News</h3>
                    <div class="dream-news">
                        <img src="{{ template_asset('img/agency/blog-camera.jpg') }}" alt="">
                        <div>
                            <p class="dream-news-title">Opinion: Mobile camera apps have reached saturation point</p>
                            <p class="dream-news-date">Dec 01, 2017</p>
                        </div>
                    </div>
                    <div class="dream-news">
                        <img src="{{ template_asset('img/agency/blog-laptop.jpg') }}" alt="">
                        <div>
                            <p class="dream-news-title">Doing more with less: A guide to downsized living</p>
                            <p class="dream-news-date">Dec 01, 2017</p>
                        </div>
                    </div>
                    <div class="dream-news">
                        <img src="{{ template_asset('img/agency/blog-mountains.jpg') }}" alt="">
                        <div>
                            <p class="dream-news-title">Opinion: Mobile camera apps have reached saturation point</p>
                            <p class="dream-news-date">Dec 01, 2017</p>
                        </div>
                    </div>
                </div>
                <div>
                    <h3>Subscribe</h3>
                    <p class="dream-foot-note">Get monthly updates and free resources.</p>
                    <form class="dream-signup" action="{{ site_url() }}" method="get">
                        <label for="dream-email" style="position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0,0,0,0);">Email</label>
                        <input id="dream-email" type="email" name="email" placeholder="Email Address">
                        <button class="dream-go" type="submit">GO</button>
                    </form>
                    <h3>Connect with Us</h3>
                    <div class="dream-socials">
                        <a href="{{ site_url() }}" aria-label="Facebook"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M14.2 8.2h2.1V5.4h-2.1c-2.3 0-3.8 1.5-3.8 3.8v1.6H8.2v2.7h2.2V19h2.9v-5.5h2.3l.5-2.7h-2.8V9.4c0-.7.3-1.2 1.1-1.2z"/></svg></a>
                        <a href="{{ site_url() }}" aria-label="Twitter"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M20 7.5c-.6.3-1.2.4-1.8.5.6-.4 1.1-1 1.4-1.7-.6.4-1.3.6-2 .8A3.1 3.1 0 0012.2 9.7c0 .2 0 .5.1.7-2.6-.1-4.8-1.4-6.3-3.2-.3.5-.4 1-.4 1.6 0 1.1.5 2 1.4 2.6-.5 0-1-.1-1.4-.4v.1c0 1.5 1.1 2.8 2.5 3.1-.3.1-.6.1-.9.1-.2 0-.4 0-.6-.1.4 1.2 1.6 2.1 3 2.2A6.3 6.3 0 014 17.5 8.9 8.9 0 008.8 19c5.7 0 8.8-4.7 8.8-8.8v-.4c.6-.4 1.1-1 1.5-1.6-.5.2-1.1.4-1.1.3z"/></svg></a>
                        <a href="{{ site_url() }}" aria-label="Google plus"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="none" stroke="currentColor" stroke-width="1.6" d="M10.2 8.2h4.2v1.8H12a3.2 3.2 0 11.1 3.2H9.4"/><path fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" d="M17.2 9.2v5.2M14.8 11.8h4.8"/></svg></a>
                        <a href="{{ site_url() }}" aria-label="Pinterest"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="7.2" fill="none" stroke="currentColor" stroke-width="1.5"/><path fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" d="M10.6 17.4c.5-1.6 1-3.2 1.2-4.2.2-.6.6-1.8-.1-2.4-.6-.5-1.4-.2-1.6.6-.2.8 0 1.6.2 2.1 0 0-.6.4-.8-1.1-.3-1.8.6-3.4 2.2-3.8 1.8-.5 3.4.5 3.5 2.1.2 1.8-.7 3.4-1.6 4.4"/></svg></a>
                        <a href="{{ site_url() }}" aria-label="YouTube"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3.5" y="7" width="17" height="10" rx="2.4" fill="none" stroke="currentColor" stroke-width="1.5"/><path fill="currentColor" d="M11 9.6v4.8l4.2-2.4z"/></svg></a>
                    </div>
                </div>
            </div>
            <p class="dream-fine"><a href="https://microweber.com">Website Builder by Microweber | Admin</a></p>
        </div>
        <a class="dream-up" href="#dream-top" aria-label="Back to top"><svg width="16" height="16" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 14l6-6 6 6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
    </footer>
</div>
@endsection
