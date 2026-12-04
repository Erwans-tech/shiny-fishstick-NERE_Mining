@php
    $en  = ($locale ?? 'fr') === 'en';
    $loc = $locale ?? 'fr';
    
    // HARDCODED HERO IMAGES - No database dependency
    $heroImages = collect([
        [
            'type' => 'image', 
            'url' => asset('images/hero/7I0F6l1lmLkgswXMdTDm4ayucFaHUgcMJcnzn0im.webp'),
            'embed_url' => null,
            'is_local_video' => false,
            'title' => 'Néré Mining',
            'caption' => null,
            'kicker' => 'Néré Mining',
            'copy' => $en ? 'A mining company rooted in the national economy' : 'Une entreprise minière à ancrage national',
            'lines' => $en ? ['Gold with', 'lasting value'] : ['L’or d’une', 'valeur durable'],
            'link' => route($en ? 'english.company' : 'company'),
        ],
        [
            'type' => 'image', 
            'url' => asset('images/hero/H7eEolBtJlKwU8I1VCj8iU4g6G0cNthAfc55kopr.webp'),
            'embed_url' => null,
            'is_local_video' => false,
            'title' => 'Néré Mining',
            'caption' => null,
            'kicker' => 'Néré Mining',
            'copy' => $en ? 'An operating mine: Riverstone Karma' : 'Une mine en exploitation : Riverstone Karma',
            'lines' => ['Riverstone', 'Karma'],
            'link' => route($en ? 'english.karma' : 'karma'),
        ],
        [
            'type' => 'image', 
            'url' => asset('images/hero/UCrXfKr1OeYXovqWbAyM48WdKySdWoGQgpc99SGs.webp'),
            'embed_url' => null,
            'is_local_video' => false,
            'title' => 'Néré Mining',
            'caption' => null,
            'kicker' => 'Néré Mining',
            'copy' => $en ? 'Exploration activities and a development portfolio' : 'Des activités d\'exploration et un portefeuille en développement',
            'lines' => $en ? ['Exploring', 'tomorrow'] : ['Explorer', 'demain'],
            'link' => route($en ? 'english.projects' : 'projects'),
        ],
        [
            'type' => 'image', 
            'url' => asset('images/hero/Aqlk75ywPYBXsQWFa0Z7pRFKAdLsajbcqDPSY3FV.webp'),
            'embed_url' => null,
            'is_local_video' => false,
            'title' => 'Néré Mining',
            'caption' => null,
            'kicker' => 'Néré Mining',
            'copy' => $en ? 'An ambition based on performance, responsibility and shared value creation' : 'Une ambition fondée sur la performance, la responsabilité et la création de valeur partagée',
            'lines' => $en ? ['Shared', 'value'] : ['Une valeur', 'partagée'],
            'link' => route($en ? 'english.sustainability' : 'sustainability'),
        ],
    ]);
    
    // Each slide is shown $heroSlotSeconds, cross-fading over $heroFadeSeconds
    // with the next one; every slide shares the same keyframes, offset by a delay.
    $heroSlotSeconds = 6;
    $heroFadeSeconds = 1.4;
    $heroDuration = count($heroImages) * $heroSlotSeconds;
    $heroPct = fn (float $seconds) => round($seconds / max($heroDuration, 1) * 100, 3);
@endphp
<!DOCTYPE html>
<html lang="{{ $loc }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <title>Néré Mining  - {{ $en ? 'Gold with lasting value' : "L'or d'une valeur durable" }}</title>
    <meta name="description" content="{{ $en
        ? 'Néré Mining, Burkinabe gold mining group committed to responsible mining at Karma.'
        : 'Néré Mining, groupe aurifère burkinabè engagé pour une mine responsable à Karma.' }}">
    <link rel="canonical" href="{{ $en ? url('/en') : url('/') }}">
    {!! \App\Helpers\OpenGraphHelper::render('home', $loc, $en ? 'Néré Mining, Burkinabe gold mining group committed to responsible mining at Karma.' : 'Néré Mining, groupe aurifère burkinabè engagé pour une mine responsable à Karma.') !!}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/chrome.css') }}?v={{ filemtime(public_path('css/chrome.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/album-carousel.css') }}?v={{ filemtime(public_path('css/album-carousel.css')) }}">
    @production
    <link rel="stylesheet" href="{{ asset('css/image-protection.css') }}?v={{ filemtime(public_path('css/image-protection.css')) }}">
    @endproduction
    <style>
        :root {
            --ink:   #281d18;
            --green: #4b1716;
            --red:   #d72f2f;
            --gold:  #ffc247;
            --gold2: #e5a72f;
            --sand:  #fff4dc;
            --muted: #70645c;
            --line:  #eadcc5;
            --light: #fbfaf7;
        }
        *,*::before,*::after { box-sizing:border-box; margin:0; padding:0; }
        html { scroll-behavior:smooth; font-size: 17px; }
        body {
            color:var(--ink);
            background-color:#efe9e1;
            background-image:
                radial-gradient(circle at top left, rgba(255,194,71,.14), transparent 20%),
                radial-gradient(circle at bottom right, rgba(75,23,22,.12), transparent 24%),
                linear-gradient(135deg, rgba(30,22,19,.04) 0, rgba(30,22,19,.04) 1px, transparent 1px, transparent 36px),
                linear-gradient(45deg, rgba(255,194,71,.05) 0, rgba(255,194,71,.05) 1px, transparent 1px, transparent 36px),
                linear-gradient(180deg, #f8f3ee 0%, #ece5dc 100%);
            background-size:100% 100%,100% 100%,36px 36px,36px 36px,100% 100%;
            animation:siteAtmosphere 42s ease-in-out infinite alternate;
            font-family:'Inter',Arial,sans-serif; line-height:1.6; font-size:1rem;
        }
        @keyframes siteAtmosphere { from { background-position:0% 0%,0 0,0 0,0 0,0 0; } to { background-position:0% 0%,0 0,18px 18px,18px 18px,0 0; } }
        .sec:not(.hero) { animation:contentRise .8s ease-out both; }
        @keyframes contentRise { from { opacity:0; transform:translateY(10px); } to { opacity:1; transform:translateY(0); } }
        @media (prefers-reduced-motion: reduce) and (min-width: 99999px) { body, .sec:not(.hero) { animation:none; } }
        a { color:inherit; text-decoration:none; }
        img { display:block; max-width:100%; }

        /* ── Topbar ─────────────────────────────── */
        .topbar {
            background:var(--red); color:#fff7e8;
            padding:9px 5vw; display:flex; justify-content:space-between;
            font:500 11px Inter,sans-serif; letter-spacing:.06em; text-transform:uppercase;
        }

        /* Header / footer : partials._nav et partials._footer */

        /* ── HERO ────────────────────────────────── */
        .hero {
            position:relative; min-height:max(600px, 88vh);
            display:flex; align-items:flex-end;
            overflow:hidden; color:#fff;
        }
        /* Slideshow */
        .hero-bg { position:absolute; inset:0; z-index:0; background:#1a0505; overflow:hidden; }
        .hero-slide {
            position:absolute; inset:0;
            background-size:cover; background-position:center;
            opacity:0; transform:scale(1.14);
            filter:saturate(1.03) contrast(1.04) brightness(.9);
            will-change:opacity,transform;
            backface-visibility:hidden;
        }
        .hero-slide:nth-child(even), .hero-slide-video:nth-child(even) { transform-origin:right center; }
        .hero-slide:nth-child(odd), .hero-slide-video:nth-child(odd) { transform-origin:left center; }
        /* Slide vidéo  - iframe en fond plein écran */
        .hero-slide-video {
            position:absolute; inset:0;
            opacity:0;
            pointer-events:none;
            will-change:opacity,transform;
        }
        .hero-slide-video iframe {
            position:absolute;
            top:50%; left:50%;
            width:177.78vh; /* 16:9 ratio */
            height:100vh;
            min-width:100%;
            min-height:56.25vw;
            transform:translate(-50%,-50%);
            border:0;
            pointer-events:none;
        }
        .hero-slide-video video {
            position:absolute;
            inset:0;
            width:100%;
            height:100%;
            object-fit:cover;
            pointer-events:none;
        }
        @php
            $fadeIn  = $heroPct($heroFadeSeconds);
            $fadeOut = $heroPct($heroSlotSeconds);
            $fadeEnd = $heroPct($heroSlotSeconds + $heroFadeSeconds);
        @endphp
        /* Image: smooth cross-fade, plus a slow continuous zoom (Ken Burns) */
        @keyframes heroFade {
            0%                { opacity:0; animation-timing-function:cubic-bezier(.45,0,.55,1); }
            {{ $fadeIn }}%    { opacity:1; }
            {{ $fadeOut }}%   { opacity:1; animation-timing-function:cubic-bezier(.45,0,.55,1); }
            {{ $fadeEnd }}%, 100% { opacity:0; }
        }
        @keyframes heroZoom {
            0%                { transform:scale(1.14) translate3d(0,0,0); }
            {{ $fadeEnd }}%, 100% { transform:scale(1.02) translate3d(0,0,0); }
        }
        /* Text layer of a slide: visible (and clickable) only during its own slot */
        @keyframes heroCopy {
            0%, {{ $heroPct($heroFadeSeconds * .5) }}% { opacity:0; visibility:hidden; }
            {{ $heroPct($heroFadeSeconds * .55) }}% { opacity:1; visibility:visible; }
            {{ $heroPct($heroSlotSeconds + .35) }}% { opacity:1; visibility:visible; }
            {{ $heroPct($heroSlotSeconds + .6) }}%, 100% { opacity:0; visibility:hidden; }
        }
        /* Giant title lines rise out of a mask, then leave upwards */
        @keyframes heroLine {
            0%, {{ $heroPct($heroFadeSeconds * .55) }}% { transform:translate3d(0,105%,0); animation-timing-function:cubic-bezier(.16,1,.3,1); }
            {{ $heroPct($heroFadeSeconds + .7) }}% { transform:translate3d(0,0,0); }
            {{ $heroPct($heroSlotSeconds - .1) }}% { transform:translate3d(0,0,0); animation-timing-function:cubic-bezier(.7,0,.84,0); }
            {{ $heroPct($heroSlotSeconds + .45) }}%, 100% { transform:translate3d(0,-105%,0); }
        }
        /* Card sentence: words appear one after the other */
        @keyframes heroWord {
            0%, {{ $heroPct($heroFadeSeconds + .2) }}% { opacity:0; transform:translate3d(0,.45em,0); animation-timing-function:cubic-bezier(.16,1,.3,1); }
            {{ $heroPct($heroFadeSeconds + .75) }}% { opacity:1; transform:translate3d(0,0,0); }
            {{ $heroPct($heroSlotSeconds - .2) }}% { opacity:1; transform:translate3d(0,0,0); }
            {{ $heroPct($heroSlotSeconds + .2) }}%, 100% { opacity:0; transform:translate3d(0,0,0); }
        }
        @keyframes heroProgress {
            from { transform:scaleX(0); }
            to   { transform:scaleX(1); }
        }
        .hero-slide, .hero-slide-video {
            animation:heroFade {{ $heroDuration }}s infinite, heroZoom {{ $heroDuration }}s linear infinite;
        }
        .hero-copy-slide { animation:heroCopy {{ $heroDuration }}s infinite; }
        .hero-line-in { animation:heroLine {{ $heroDuration }}s infinite; }
        .hero-word { animation:heroWord {{ $heroDuration }}s infinite; }
        @foreach($heroImages as $index => $heroImage)
        @php
            $bgUrl = is_array($heroImage) ? ($heroImage['url'] ?? '') : $heroImage;
            $delay = round($index * $heroSlotSeconds - $heroFadeSeconds, 2);
        @endphp
        .hero-slide:nth-child({{ $index + 1 }}), .hero-slide-video:nth-child({{ $index + 1 }}), .hero-copy-slide:nth-child({{ $index + 1 }}) { animation-delay:{{ $delay }}s; }
        @if($index === 0)
        .hero-slide:nth-child(1) { background-image:url('{{ $bgUrl }}'); }
        @endif
        @endforeach
        /* Time left on the current slide */
        .hero-progress {
            position:absolute; left:0; right:0; bottom:4px; height:3px; z-index:3;
            background:rgba(255,255,255,.12); overflow:hidden; pointer-events:none;
        }
        .hero-progress::after {
            content:''; position:absolute; inset:0;
            background:linear-gradient(to right, var(--gold2), var(--gold));
            transform-origin:left center;
            animation:heroProgress {{ $heroSlotSeconds }}s linear infinite;
        }
        @media (prefers-reduced-motion: reduce) {
            .hero-slide, .hero-slide-video { animation-name:heroFade, none; transform:none; }
            .hero-copy-slide { filter:none; }
        }
        /* Overlays */
        .hero-ov {
            position:absolute; inset:0; z-index:1;
            /* Light veil: the photo stays the hero, the bottom darkens for the giant title */
            background:
                linear-gradient(to right, rgba(18,4,4,.38) 0%, rgba(18,4,4,.12) 55%, rgba(18,4,4,.05) 100%),
                linear-gradient(to top,   rgba(18,4,4,.82) 0%, rgba(18,4,4,.42) 38%, rgba(18,4,4,.08) 70%, rgba(18,4,4,.25) 100%);
            background-size:140% 140%,100% 100%;
            background-position:0% 0%,0% 0%;
            animation:heroLightDrift 16s ease-in-out infinite alternate;
        }
        @keyframes heroLightDrift {
            from { background-position:0% 0%,0% 0%; }
            to { background-position:100% 18%,0% 0%; }
        }
        .hero-accent {
            position:absolute; bottom:0; left:0; right:0; height:4px; z-index:3;
            background:linear-gradient(to right, var(--gold), var(--gold2) 60%, transparent 100%);
        }
        /* Text layer: a small linked card, then a giant two-line title across the bottom */
        .hero-copy { position:absolute; inset:0; z-index:3; color:#fff; pointer-events:none; }
        .hero-copy-slide {
            position:absolute; left:0; right:0; bottom:0;
            display:flex; flex-direction:column; align-items:flex-start;
            padding:0 3.2vw clamp(30px, 4.2vh, 52px);
            opacity:0; visibility:hidden;
        }
        .hero-card {
            display:flex; align-items:center; gap:clamp(16px, 2vw, 30px);
            max-width:min(30em, 86vw); margin:0 0 clamp(18px, 3.4vh, 40px) .35vw;
            color:#fff; text-decoration:none; pointer-events:auto;
        }
        .hero-card-thumb {
            flex:0 0 auto; width:clamp(58px, 5.2vw, 84px); aspect-ratio:1; border-radius:50%;
            background:#2a0b0b center/cover no-repeat;
            box-shadow:0 0 0 2px rgba(255,194,71,.9), 0 10px 30px rgba(0,0,0,.35);
            transition:transform .4s cubic-bezier(.16,1,.3,1);
        }
        .hero-card-text {
            font:600 clamp(16px, 1.35vw, 21px)/1.3 Inter,sans-serif; letter-spacing:-.01em;
            text-shadow:0 2px 14px rgba(0,0,0,.45);
        }
        .hero-word { display:inline-block; }
        .hero-word--last { white-space:nowrap; }
        .hero-word svg {
            width:.95em; height:.95em; margin-left:.35em; vertical-align:-.12em; color:var(--gold);
            transition:transform .3s ease;
        }
        .hero-card:hover .hero-card-thumb, .hero-card:focus-visible .hero-card-thumb { transform:scale(1.08); }
        .hero-card:hover .hero-word svg, .hero-card:focus-visible .hero-word svg { transform:translateX(5px); }
        .hero-card:hover .hero-card-text, .hero-card:focus-visible .hero-card-text { text-decoration:underline; text-decoration-color:var(--gold); text-underline-offset:.22em; }
        .hero-title {
            width:100%; margin:0;
            font:700 clamp(50px, 9.4vw, 172px)/.94 Inter,sans-serif;
            letter-spacing:-.06em; color:#fff;
            text-shadow:0 6px 40px rgba(0,0,0,.28);
        }
        .hero-line { display:block; overflow:hidden; padding:.02em .06em .1em 0; margin-bottom:-.1em; }
        .hero-line:nth-child(even) { text-align:right; }
        .hero-line-in { display:inline-block; will-change:transform; }
        /* Content grid */
        /* Stat tiles below the hero image */
        .hero-stats {
            position:relative; z-index:4;
            width:min(1180px, 90vw); margin:28px auto 56px;
            display:grid; grid-template-columns:repeat(4,1fr); gap:14px;
        }
        .hero-stat {
            background:#2a1010; border:1px solid rgba(255,194,71,.35);
            border-radius:9px; padding:24px 20px;
            backdrop-filter:blur(8px); -webkit-backdrop-filter:blur(8px);
            transition:background .35s ease, border-color .35s ease, transform .35s cubic-bezier(.22,1,.36,1), box-shadow .35s ease;
            animation:heroStatWave 7s ease-in-out infinite;
            cursor:pointer;
            position:relative;
            overflow:hidden;
            will-change:transform;
        }
        .hero-stat:nth-child(2) { animation-delay:-1.375s; }
        .hero-stat:nth-child(3) { animation-delay:-2.75s; }
        .hero-stat:nth-child(4) { animation-delay:-4.125s; }
        @keyframes heroStatWave {
            0%,100% { transform:translateY(0); }
            25% { transform:translateY(-4px); }
            50% { transform:translateY(0); }
            75% { transform:translateY(3px); }
        }
        .hero-stat::before {
            content:'';
            position:absolute;
            inset:0;
            background:linear-gradient(135deg, rgba(255,255,255,.1) 0%, rgba(255,255,255,.05) 100%);
            opacity:0;
            transition:opacity .35s cubic-bezier(.22,1,.36,1);
        }
        .hero-stat:hover {
            background:linear-gradient(135deg,#4b1716 0%,#2a1010 100%);
            border-color:var(--gold);
            transform:translateY(-6px) scale(1.02);
            box-shadow:0 16px 34px rgba(42,16,16,.32), 0 0 0 1px rgba(255,194,71,.18), inset 0 1px 0 rgba(255,255,255,.18);
        }
        .hero-stat:hover::before {
            opacity:.55;
        }
        .hero-stat-val {
            display:block; font-size:34px; font-weight:300;
            color:var(--gold); line-height:1; margin-bottom:8px;
            transition:transform .35s cubic-bezier(.22,1,.36,1), color .35s;
            position:relative;
            z-index:1;
        }
        .hero-stat:hover .hero-stat-val {
            transform:scale(1.08);
            color:#ffe0a0;
        }
        .hero-stat-lbl {
            font:500 12px Inter,sans-serif;
            color:rgba(255,255,255,.65); 
            line-height:1.4;
            transition:color .35s cubic-bezier(.22,1,.36,1);
            position:relative;
            z-index:1;
        }
        .hero-stat:hover .hero-stat-lbl {
            color:#fff;
        }
        /* Carousel arrows */
        .hero-arrow {
            position:absolute; top:50%; z-index:4; transform:translateY(-50%);
            width:48px; height:48px; border-radius:50%;
            display:flex; align-items:center; justify-content:center;
            border:1px solid rgba(255,255,255,.4); background:rgba(26,5,5,.4); color:#fff;
            cursor:pointer; backdrop-filter:blur(4px); transition:background .2s, border-color .2s;
        }
        .hero-arrow:hover, .hero-arrow:focus-visible { background:var(--red); border-color:var(--red); }
        .hero-arrow svg { width:22px; height:22px; }
        /* Side by side in the top-right corner, clear of the card and the title */
        .hero-arrow { top:clamp(20px, 4vh, 40px); transform:none; }
        .hero-arrow--prev { right:calc(3.2vw + 58px); }
        .hero-arrow--next { right:3.2vw; }
        @media (max-width:640px) {
            .hero-arrow { width:40px; height:40px; top:16px; }
            .hero-arrow--prev { right:66px; }
            .hero-arrow--next { right:16px; }
        }
        /* Scroll hint */
        .hero-scroll {
            position:absolute; bottom:26px; left:50%; transform:translateX(-50%); z-index:3;
            display:flex; flex-direction:column; align-items:center; gap:7px;
            color:rgba(255,255,255,.4); font:500 10px Inter,sans-serif; letter-spacing:.15em; text-transform:uppercase;
        }
        .hero-scroll-line {
            width:1px; height:38px;
            background:linear-gradient(to bottom, rgba(255,255,255,.5), transparent);
            animation:scrollPulse 1.9s ease-in-out infinite;
        }
        @keyframes scrollPulse {
            0%,100% { opacity:.5; transform:scaleY(1); }
            50%      { opacity:1;  transform:scaleY(1.5); }
        }

        /* ── Buttons ─────────────────────────────── */
        .btn {
            display:inline-flex; align-items:center; justify-content:center;
            min-height:44px; min-width:44px; padding:14px 26px;
            font:600 11px Inter,sans-serif; text-transform:uppercase; letter-spacing:.12em;
            border-radius:4px; transition:all .2s; cursor:pointer; white-space:nowrap;
        }
        .btn-gold  { background:var(--gold); color:var(--ink); }
        .btn-gold:hover  { background:var(--gold2); transform:translateY(-2px); box-shadow:0 6px 20px rgba(255,194,71,.32); }
        .btn-ghost { border:1px solid rgba(255,255,255,.4); color:#fff; }
        .btn-ghost:hover { background:rgba(255,255,255,.1); border-color:rgba(255,255,255,.7); }
        .btn-dark  { background:var(--green); color:#fff; }
        .btn-dark:hover  { background:#3a100f; transform:translateY(-1px); }
        .btn-outline { border:1px solid var(--gold2); color:var(--gold2); }
        .btn-outline:hover { background:var(--gold2); color:#fff; }

        /* ── Section shared ──────────────────────── */
        .sec { padding:56px 5vw; }
        .sec-tag {
            display:inline-flex; align-items:center; gap:12px;
            color:var(--gold2); font:700 12px Inter,sans-serif;
            letter-spacing:.22em; text-transform:uppercase; margin-bottom:16px;
            font-size:0.78rem;
            line-height:1.2;
        }
        .sec-tag::before { content:''; display:block; width:28px; height:2px; background:var(--gold2); box-shadow:0 0 0 1px rgba(229,167,47,.15); }
        .sec-h2 {
            color:var(--green); font-size:clamp(30px,3.6vw,52px);
            font-weight:400; line-height:1.04; margin-bottom:18px;
        }
        .sec-lead {
            color:var(--muted); font-size:1.2rem; line-height:1.75;
            max-width:660px; margin:0 auto; text-align:center;
        }

        /* ── INTRO COMPANY ──────────────────────── */
        .intro-sec {
            background:linear-gradient(180deg, #f6f1ea 0%, #f0ebdf 100%);
            border-top:1px solid var(--line);
            border-bottom:1px solid var(--line);
            padding-top:60px;
            padding-bottom:60px;
            position:relative;
            background-attachment:fixed;
        }
        .intro-inner {
            max-width:1180px; margin:0 auto; display:grid;
            grid-template-columns:1.2fr .8fr; gap:40px; align-items:center;
            position:relative; z-index:2;
        }
        .intro-copy {
            background:rgba(255,255,255,.9); border:1px solid var(--line); border-radius:18px;
            padding:40px 32px; box-shadow:0 12px 32px rgba(40,29,24,.06);
            text-align:center;
            backdrop-filter:blur(8px);
        }
        .intro-copy .sec-h2 {
            margin-bottom:16px;
            font-size:clamp(2.3rem,3.4vw,4rem);
            line-height:1.05;
            letter-spacing:-0.04em;
            text-align:center;
        }
        .intro-points {
            display:grid; gap:16px;
        }
        .intro-point {
            background:rgba(255,255,255,.85); border:1px solid rgba(234,220,197,.7);
            border-radius:14px; min-height:180px; padding:28px 24px; display:flex; align-items:center; gap:16px;
            box-shadow:0 8px 20px rgba(40,29,24,.04);
            transition:transform .3s, box-shadow .3s;
        }
        .intro-point:hover { transform:translateY(-3px); box-shadow:0 12px 28px rgba(40,29,24,.08); }
        .intro-point::before {
            content:''; display:block; width:24px; height:24px; flex-shrink:0;
            background-color:var(--gold);
            mask:url('data:image/svg+xml;utf8,<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" xmlns="http://www.w3.org/2000/svg"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>') no-repeat center/contain;
            -webkit-mask:url('data:image/svg+xml;utf8,<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" xmlns="http://www.w3.org/2000/svg"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>') no-repeat center/contain;
            margin-top:0;
        }
        .intro-point span {
            color:var(--ink); font-size:1.05rem; line-height:1.65;
            text-align:left; font-weight:500;
        }




        /* ── VIDEOS ──────────────────────────────── */
        .videos-sec { background:#fbfaf7; border-top:1px solid var(--line); }
        .videos-grid {
            display:grid; grid-template-columns:repeat(auto-fit, minmax(min(100%, 420px), 1fr));
            gap:28px; max-width:1280px; margin:0 auto;
        }
        .video-card { background:#fff; border:1px solid var(--line); border-radius:14px; overflow:hidden; box-shadow:0 10px 30px rgba(75,23,22,.06); }
        .video-frame { position:relative; aspect-ratio:16/9; background:#000; }
        .video-frame video { width:100%; height:100%; display:block; object-fit:cover; background:#000; }
        .video-frame.is-playing video { object-fit:contain; }
        .video-play {
            position:absolute; inset:0; display:flex; align-items:center; justify-content:center;
            border:0; background:linear-gradient(180deg, rgba(26,5,5,0) 40%, rgba(26,5,5,.45)); cursor:pointer;
        }
        .video-play span {
            width:84px; height:84px; border-radius:50%;
            display:flex; align-items:center; justify-content:center;
            background:linear-gradient(135deg, #D4AF37 0%, #F4D03F 100%);
            box-shadow:0 12px 40px rgba(212,175,55,.55); transition:transform .25s ease;
        }
        .video-play svg { width:34px; height:34px; margin-left:4px; }
        .video-play:hover span, .video-play:focus-visible span { transform:scale(1.08); }
        .video-frame.is-playing .video-play { display:none; }
        .video-meta { padding:18px 22px 20px; display:flex; flex-direction:column; gap:6px; }
        .video-date { color:var(--gold2); font:700 11px Inter,sans-serif; letter-spacing:.14em; text-transform:uppercase; }
        .video-title { color:var(--green); font:600 18px/1.35 Inter,sans-serif; }
        @media (max-width:640px) { .video-play span { width:64px; height:64px; } .video-play svg { width:26px; height:26px; } }

        /* ── NEWS ────────────────────────────────── */
        .news-sec { background:#fff; border-top:1px solid var(--line); }
        .news-head {
            display:flex; justify-content:center; align-items:flex-end;
            margin-bottom:44px; gap:24px; flex-wrap:wrap;
            text-align:center;
            position:relative;
        }
        .news-head > div {
            display:flex; flex-direction:column; align-items:center;
            text-align:center;
        }
        .news-head .sec-tag {
            margin-bottom:10px;
        }
        .news-head .sec-h2 {
            margin:0;
            font-weight:500;
            letter-spacing:-.04em;
            position:relative;
            display:inline-block;
            padding-bottom:8px;
        }
        .news-head .sec-h2::after {
            content:'';
            position:absolute;
            left:50%; transform:translateX(-50%);
            bottom:0;
            width:90px; height:3px; border-radius:999px;
            background:linear-gradient(90deg, transparent, var(--gold2), transparent);
        }
        .news-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:24px; }
        .news-sec .btn-dark {
            margin-top:18px;
            align-self:flex-end;
        }
        .news-card-link {
            display:block;
            color:inherit;
            text-decoration:none;
        }
        /* All cards same size - 4 per row */
        .news-grid .news-card:first-child { grid-column:span 1; }
        .news-card {
            display:flex; flex-direction:column;
            background:linear-gradient(180deg, rgba(255,255,255,.9), rgba(248,244,240,1));
            border:1px solid rgba(75,23,22,.1);
            border-radius:16px; overflow:hidden; transition:transform .3s cubic-bezier(.22,1,.36,1), box-shadow .3s, border-color .3s;
            height:100%; box-shadow:0 8px 24px rgba(40,29,24,.06);
            position:relative;
        }
        .news-card::before {
            content:'';
            position:absolute;
            inset:0 auto auto 0;
            width:100%; height:4px;
            background:linear-gradient(90deg, var(--gold), var(--gold2));
            transform:scaleX(0); transform-origin:left; transition:transform .3s ease;
            z-index:10;
        }
        .news-card-link:hover .news-card {
            transform:translateY(-6px);
            box-shadow:0 18px 36px rgba(40,29,24,.12);
            border-color:rgba(255,194,71,.4);
        }
        .news-card-link:hover .news-card::before { transform:scaleX(1); }
        .news-img-wrap { overflow:hidden; border-radius:16px 16px 0 0; }
        .news-img { width:100%; height:170px; object-fit:cover; transition:transform .5s ease; display:block; }
        .news-grid .news-card:first-child .news-img { height:170px; }
        /* Center face in Dr OUEDRAOGO article */
        .news-card[data-news-id="4"] .news-img { object-position: center 20%; }
        .news-card-link:hover .news-img { transform:scale(1.04); }
        .news-img-ph {
            width:100%; height:170px;
            background:linear-gradient(135deg, var(--green) 0%, #7a2a29 100%);
            display:flex; align-items:center; justify-content:center;
            font:700 38px Inter,sans-serif; color:rgba(255,255,255,.2); letter-spacing:.1em;
        }
        .news-grid .news-card:first-child .news-img-ph { height:170px; }
        .news-body { padding:20px 24px; display:flex; flex-direction:column; flex:1; position:relative; z-index:2; background:#fff; text-align:justify; }
        .news-meta {
            font:700 11px Inter,sans-serif; letter-spacing:.14em; text-transform:uppercase;
            color:var(--gold2); margin-bottom:14px; display:inline-block;
            background:rgba(255,194,71,.1); padding:4px 10px; border-radius:4px;
        }
        .news-card h3 {
            font-size:18px; font-weight:600; color:var(--ink); line-height:1.3;
            margin-bottom:14px; letter-spacing:-.01em; transition:color .2s;
        }
        .news-grid .news-card:first-child h3 { font-size:18px; }
        .news-card-link:hover h3 { color:var(--green); }
        .news-read {
            margin-top:auto; font:700 11px Inter,sans-serif; letter-spacing:.14em;
            text-transform:uppercase; color:var(--red);
            display:inline-flex; align-items:center; gap:8px;
            padding-top:10px;
        }
        .news-read-arr {
            display:inline-block; transition:transform .2s;
            font-size:17px; line-height:1;
        }
        .news-card-link:hover .news-read-arr { transform:translateX(5px); }
        .news-empty { grid-column:span 3; text-align:center; padding:60px 0; color:var(--muted); font-size:15px; }

        /* ── PARTNERS ────────────────────────────── */
        .partners-sec {
            position:relative; overflow:hidden;
            background:
                linear-gradient(90deg,rgba(75,23,22,.045) 1px,transparent 1px),
                linear-gradient(rgba(75,23,22,.045) 1px,transparent 1px),
                var(--sand);
            background-size:32px 32px;
            border-top:1px solid var(--line); padding:42px 5vw 38px;
        }
        .partners-sec::after {
            content:''; position:absolute; left:5vw; right:5vw; top:0;
            height:4px; background:linear-gradient(90deg,var(--green),var(--gold),transparent);
        }
        .partners-head {
            max-width:1180px; margin:0 auto 24px;
            display:block; text-align:center;
        }
        .partners-head .sec-tag { justify-content:center; margin-bottom:8px; }
        .partners-head .sec-h2 { text-align:center; margin:0 0 10px; font-size:clamp(28px,4vw,44px); }
        .partners-head .sec-lead { width:100%; max-width:900px; margin:0 auto; text-align:center; font-size:1rem; line-height:1.5; }
        /* Institutional cards  - scroll continuously on narrow screens */
        .partners-strip {
            position:relative; max-width:1180px; margin:0 auto;
            border:0; border-radius:0; background:transparent; overflow-x:auto; overflow-y:hidden;
            overscroll-behavior-x:contain; scrollbar-width:thin;
            scrollbar-color:rgba(75,23,22,.35) transparent;
            cursor:grab;
        }
        .partners-strip:active { cursor:grabbing; }
        .partners-strip:hover .partners-track,
        .partners-strip:focus-within .partners-track {
            animation-play-state:paused;
        }
        .partners-track {
            display:flex; width:max-content; align-items:stretch; gap:16px;
            animation:partnersMarquee 24s linear infinite;
        }
        @keyframes partnersMarquee {
            from { transform:translateX(0); }
            to { transform:translateX(-50%); }
        }
        .partner-logo-item {
            flex:0 0 clamp(250px,30vw,360px); max-width:none;
            min-height:150px;
            display:flex; flex-direction:column; align-items:center; justify-content:center;
            gap:7px; padding:18px 16px;
            border:1px solid rgba(75,23,22,.14); border-radius:10px;
            background:rgba(255,255,255,.94);
            text-align:center;
            box-shadow:0 12px 26px rgba(75,23,22,.08);
            transition:background .3s, border-color .3s, box-shadow .3s, transform .3s;
        }
        .partner-logo-item:hover {
            background:#fff; border-color:var(--gold2);
            box-shadow:0 18px 34px rgba(75,23,22,.14);
            transform:translateY(-5px);
        }
        .partner-logo-img {
            width:min(170px,80%); height:56px; aspect-ratio:2.3;
            object-fit:contain; display:block; border-radius:4px;
            filter:grayscale(20%); transition:filter .25s;
        }
        .partner-logo-item:hover .partner-logo-img { filter:grayscale(0%); }
        .partner-logo-name {
            font:600 11px Inter,sans-serif; color:var(--green);
            line-height:1.35; letter-spacing:.01em;
        }
        .partner-logo-cat {
            font:500 10px Inter,sans-serif; color:var(--muted);
            text-transform:uppercase; letter-spacing:.06em;
        }
        /* DB-driven grid (when partners exist in database) */
        .partners-grid {
            display:grid; grid-template-columns:repeat(auto-fit,minmax(160px,1fr)); gap:12px;
        }
        .partner-card {
            background:#fff; border:1px solid var(--line); border-radius:10px;
            padding:18px 14px;
            display:flex; flex-direction:column; align-items:center; gap:8px; text-align:center;
            animation:partnerCardReveal .7s var(--ease-smooth, cubic-bezier(.22,1,.36,1)) both;
            transition:border-color .2s, box-shadow .2s, transform .2s;
        }
        @keyframes partnerCardReveal {
            from { opacity:0; transform:translateY(18px); }
            to { opacity:1; transform:translateY(0); }
        }
        .partner-card:hover { border-color:var(--gold); box-shadow:0 8px 24px rgba(75,23,22,.07); transform:translateY(-3px); }
        .partner-card img { width:auto; max-width:100px; height:48px; object-fit:contain; }
        .partner-name { font:600 12px Inter,sans-serif; color:var(--green); line-height:1.35; }
        .partner-cat  { font:500 10px Inter,sans-serif; letter-spacing:.07em; text-transform:uppercase; color:var(--muted); }

        /* ── Responsive ──────────────────────────── */
        @media(max-width:900px) {
            .topbar { display:none; }
            .hero { min-height:max(520px, calc(100svh - var(--hero-nav-h, 72px))); }
            .hero-stats { grid-template-columns:repeat(2,1fr); }
            .news-grid  { grid-template-columns:repeat(2,1fr); }
            .news-grid .news-card:first-child { grid-column:span 1; }
        }
        @media(max-width:600px) {
            .news-grid  { grid-template-columns:1fr; }
        }
        @media(max-width:600px) {
            .partners-sec { padding:34px 5vw 30px; }
            .partners-head { margin-bottom:26px; }
            .partner-logo-item { flex-basis:78vw; min-height:182px; }
            .ql-grid        { grid-template-columns:1fr; }
            .partners-grid  { grid-template-columns:1fr 1fr; }
            .hero-stats     { grid-template-columns:1fr; }
        }
        @media (prefers-reduced-motion: reduce) and (min-width: 99999px) {
            .hero-ov { animation:none; }
            .partners-track { animation:none; }
            .partner-card { animation:none; }
            .hero-copy-slide { animation:none; opacity:1; }
            .hero-copy-slide:not(:first-child) { display:none; }
            .hero-stat { animation:none; }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/sustainability-animations.css') }}">
    <script defer src="{{ asset('js/sustainability-animations.js') }}"></script>
    <link rel="stylesheet" href="{{ asset('css/responsive-fixes.css') }}?v={{ filemtime(public_path('css/responsive-fixes.css')) }}">
</head>
<body>

    @include('partials._nav', ['locale' => $loc, 'section' => 'home'])

    <main>

    {{-- ════════════════════════════════════════
         1 · SLOGAN  - HERO
    ════════════════════════════════════════ --}}
    <section class="hero" aria-label="{{ $en ? 'Homepage hero' : 'Bannière principale' }}">

        {{-- Slideshow  - images ET vidéos --}}
        <div class="hero-bg" aria-hidden="true">
            @foreach($heroImages as $index => $heroImage)
                @if(is_array($heroImage) && ($heroImage['type'] ?? 'image') === 'video')
                    {{-- Slide vidéo (fichier local, YouTube ou Vimeo) --}}
                    <div class="hero-slide-video" style="background-image:url('{{ $heroImage['url'] ?? '' }}'); background-size:cover; background-position:center;">
                        @if($heroImage['embed_url'])
                        <iframe
                            src="{{ $heroImage['embed_url'] }}"
                            allow="autoplay; encrypted-media"
                            title="{{ $heroImage['title'] ?? 'Hero video' }}"
                            loading="lazy">
                        </iframe>
                        @elseif($heroImage['is_local_video'] ?? false)
                        <video autoplay muted loop playsinline preload="metadata" aria-hidden="true">
                            <source src="{{ $heroImage['video_url'] ?? $heroImage['url'] }}" type="video/mp4">
                        </video>
                        @endif
                        @if($heroImage['url'])
                        <div style="position:absolute; inset:0; background:url('{{ $heroImage['url'] }}') center/cover; z-index:-1;"></div>
                        @endif
                    </div>
                @else
                    {{-- Slide image classique --}}
                    <div class="hero-slide" data-hero-bg="{{ $heroImage['url'] ?? ($heroImage['image'] ?? '') }}" style="background-size:cover; background-position:center;"></div>
                @endif
            @endforeach
        </div>
        <div class="hero-ov" aria-hidden="true"></div>
        <div class="hero-copy">
            @foreach($heroImages as $index => $heroImage)
            @php
                $slideDelay = $index * $heroSlotSeconds - $heroFadeSeconds;
                $words = preg_split('/\s+/u', trim($heroImage['copy'] ?? ''));
                $lastWord = array_pop($words);
            @endphp
            <div class="hero-copy-slide">
                @if(!empty($heroImage['link']))
                <a class="hero-card" href="{{ $heroImage['link'] }}" aria-label="{{ $heroImage['copy'] }}">
                    <span class="hero-card-thumb" style="background-image:url('{{ $heroImage['url'] }}')" aria-hidden="true"></span>
                    <span class="hero-card-text" aria-hidden="true">
                        @foreach($words as $w => $word)<span class="hero-word" style="animation-delay:{{ round($slideDelay + $w * .06, 2) }}s">{{ $word }}</span> @endforeach<span class="hero-word hero-word--last" style="animation-delay:{{ round($slideDelay + count($words) * .06, 2) }}s">{{ $lastWord }}<svg viewBox="0 0 19 19" fill="none" aria-hidden="true"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M4 9.5h10.5m-5.25 5.25L14.5 9.5 9.25 4.25"/></svg></span>
                    </span>
                </a>
                @endif
                <h2 class="hero-title">
                    @foreach(($heroImage['lines'] ?? [$heroImage['copy'] ?? '']) as $l => $line)
                    <span class="hero-line"><span class="hero-line-in" style="animation-delay:{{ round($slideDelay + $l * .12, 2) }}s">{{ $line }}</span></span>
                    @endforeach
                </h2>
            </div>
            @endforeach
        </div>
        <div class="hero-progress" aria-hidden="true"></div>
        <div class="hero-accent" aria-hidden="true"></div>

        <button type="button" class="hero-arrow hero-arrow--prev" data-hero-step="-1" aria-label="{{ $en ? 'Previous slide' : 'Diapositive précédente' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 18l-6-6 6-6"/></svg>
        </button>
        <button type="button" class="hero-arrow hero-arrow--next" data-hero-step="1" aria-label="{{ $en ? 'Next slide' : 'Diapositive suivante' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 18l6-6-6-6"/></svg>
        </button>

    </section>

    {{-- Chiffres clés sous l'image du hero --}}
    <div class="hero-stats" aria-label="{{ $en ? 'Key figures' : 'Chiffres clés' }}">
        @foreach($stats as $stat)
        <div class="hero-stat">
            <span class="hero-stat-val"
                  data-target="{{ preg_replace('/[^0-9]/', '', $stat['value']) }}"
                  data-suffix="{{ $stat['suffix'] ?? '' }}"> -</span>
            <span class="hero-stat-lbl">{{ $stat['label'] }}</span>
        </div>
        @endforeach
    </div>

    {{-- ════════════════════════════════════════
         2 · NÉRÉ MINING
    ════════════════════════════════════════ --}}
    <section class="sec intro-sec sa-animated-section" aria-labelledby="intro-nere-h">
        <div class="sa-particles-container" data-count="5"></div>
        <div class="intro-inner" style="display:grid; grid-template-columns: 1.1fr 0.9fr; gap:2.5rem; align-items:center; max-width:1280px; margin:0 auto; position:relative; z-index:2;">
            
            {{-- Colonne gauche : Texte + Vidéo --}}
            <div class="intro-left">
                <div class="intro-copy sa-reveal sa-delay-1" style="margin-bottom: 1.5rem;">
                    <p class="sec-lead" style="font-size: 1.05rem; line-height: 1.7;">
                    {{ $homeDescription ?: 'Néré Mining SA est une entreprise minière aurifère majoritairement détenue par des capitaux burkinabè. À travers l’exploitation de sa mine de Karma et ses activités d’exploration, Néré Mining ambitionne de contribuer au développement d’un secteur minier national performant, responsable et créateur de valeur pour le Burkina Faso.' }}
                </p>
            </div>

            </div>{{-- Fin intro-left --}}

            {{-- Colonne droite : Les 3 points --}}
            <div class="intro-points" style="display: flex; flex-direction: column; gap: 1.5rem; height: 100%; justify-content: center;">
                <div class="intro-point sa-reveal sa-delay-1" style="padding: 2.25rem 2rem; min-height: auto;"><span style="font-size: 1.05rem; line-height: 1.7;">Nous développons une mine responsable, avec des standards de sécurité et de qualité élevés.</span></div>
                <div class="intro-point sa-reveal sa-delay-2" style="padding: 2.25rem 2rem; min-height: auto;"><span style="font-size: 1.05rem; line-height: 1.7;">Nous créons de la valeur pour les populations locales en favorisant l’emploi, les partenariats et la transparence.</span></div>
                <div class="intro-point sa-reveal sa-delay-3" style="padding: 2.25rem 2rem; min-height: auto;"><span style="font-size: 1.05rem; line-height: 1.7;">Nous accompagnons une croissance minière tournée vers le long terme, la sobriété environnementale et la confiance.</span></div>
            </div>
        </div>
    </section>

    {{-- ════════════════════════════════════════
         VIDÉOS (gérées dans l'admin, plus récentes d'abord)
    ════════════════════════════════════════ --}}
    @if(($videos ?? collect())->isNotEmpty())
    <section class="sec videos-sec sa-animated-section" id="videos" aria-labelledby="videos-h">
        <div class="news-head sa-reveal">
            <div>
                <h2 id="videos-h" class="sec-h2">{{ $en ? 'Néré Mining in video' : 'Néré Mining en vidéo' }}</h2>
            </div>
        </div>
        <div class="videos-grid">
            @foreach($videos as $video)
            <article class="video-card sa-reveal">
                <div class="video-frame">
                    <video playsinline preload="none" @if($video->posterUrl()) poster="{{ $video->posterUrl() }}" @endif>
                        <source src="{{ $video->videoUrl() }}" type="video/mp4">
                    </video>
                    <button type="button" class="video-play" aria-label="{{ ($en ? 'Play: ' : 'Lire : ') . $video->titleFor($loc) }}">
                        <span><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M8 5v14l11-7z" fill="#1a1a1a"/></svg></span>
                    </button>
                </div>
                <div class="video-meta">
                    <span class="video-date">{{ $video->video_date->locale($loc)->translatedFormat('d F Y') }}</span>
                    <h3 class="video-title">{{ $video->titleFor($loc) }}</h3>
                </div>
            </article>
            @endforeach
        </div>
    </section>
    @endif

    {{-- ════════════════════════════════════════
         3 · CHIFFRES DÉTAILLÉS (ENRICHISSEMENT)
    ════════════════════════════════════════ --}}

    {{-- ════════════════════════════════════════
         4 · ACTUALITÉS ET ALBUM PHOTO
    ════════════════════════════════════════ --}}
    <section class="sec news-sec sa-animated-section" id="actualites" aria-labelledby="news-h">
        <div class="sa-particles-container" data-count="3"></div>
        <div class="news-head sa-reveal">
            <div>
                <span class="sec-tag">{{ $en ? 'News & Gallery' : 'Actualités & Galerie' }}</span>
                <h2 id="news-h" class="sec-h">{{ $en ? 'Latest News' : 'Dernières actualités' }}</h2>
            </div>
        </div>
        <div class="news-grid">
            {{-- Album mis en avant (première position) --}}
            @if(isset($featuredAlbum) && $featuredAlbum)
            <a class="news-card-link sa-reveal sa-delay-1" href="{{ $en ? route('english.gallery.album', $featuredAlbum) : route('gallery.album', $featuredAlbum) }}" aria-label="{{ $en ? 'View album' : 'Voir l\'album' }} : {{ e($featuredAlbum->title) }}">
                <article class="news-card sr album-as-news-card" data-album-id="{{ $featuredAlbum->id }}">
                    <div class="news-img-wrap">
                        @php
                            $previewImages = $featuredAlbum->preview_images;
                        @endphp
                        @if($previewImages->isNotEmpty())
                            <div class="album-carousel-mini">
                                @foreach($previewImages->take(4) as $index => $media)
                                    <div class="album-carousel-slide {{ $index === 0 ? 'active' : '' }}">
                                        <img class="news-img" src="{{ $media->url }}" alt="{{ $media->title }}" loading="lazy">
                                    </div>
                                @endforeach
                                @if($previewImages->count() > 1)
                                    <div class="album-carousel-dots">
                                        @foreach($previewImages->take(4) as $index => $media)
                                            <span class="dot {{ $index === 0 ? 'active' : '' }}"></span>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        @else
                            <img class="news-img news-img-ph" src="{{ asset('images/placeholders/default-image.svg') }}" alt="{{ e($featuredAlbum->title) }}" loading="lazy">
                        @endif
                    </div>
                    <div class="news-body">
                        <div class="news-meta">
                            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:middle;margin-right:4px;">
                                <rect x="3" y="3" width="18" height="18" rx="2" ry="2"/>
                                <circle cx="8.5" cy="8.5" r="1.5"/>
                                <path d="M21 15l-5-5L5 21"/>
                            </svg>
                            {{ $en ? 'Album' : 'Album' }} · {{ $featuredAlbum->photo_count ?? 0 }} {{ ($featuredAlbum->photo_count ?? 0) > 1 ? 'photos' : 'photo' }}
                        </div>
                        <h3>{{ $featuredAlbum->title }}</h3>
                        <span class="news-read">
                            {{ $en ? 'View album' : 'Voir l\'album' }}
                            <span class="news-read-arr">→</span>
                        </span>
                    </div>
                </article>
            </a>
            @endif
            
            {{-- Actualités --}}
            @forelse($news as $i => $item)
            <a class="news-card-link sa-reveal sa-delay-{{ $i % 3 + 1 }}" href="{{ $en ? route('english.news.show', ['news' => $item['id'] ?? $item['slug'] ?? $i]) : route('news.show', ['news' => $item['id'] ?? $item['slug'] ?? $i]) }}" aria-label="{{ __('site.read_more', [], $loc) }} : {{ e($item['title']) }}">
                <article class="news-card sr" data-news-id="{{ $item['id'] ?? '' }}">
                    <div class="news-img-wrap">
                        @if(!empty($item['image']) && !str_contains((string)$item['image'], 'null'))
                            <img class="news-img"
                                 src="{{ $item['image'] }}"
                                 alt="{{ e($item['title']) }}"
                                 loading="{{ $i === 0 ? 'eager' : 'lazy' }}"
                                   decoding="async"
                                   fetchpriority="{{ $i === 0 ? 'high' : 'auto' }}"
                                   width="640"
                                   height="360"
                                 onerror="this.onerror=null; this.style.display='none'; this.nextElementSibling.style.display='block';">
                               <img class="news-img news-img-ph" src="{{ asset('images/placeholders/default-image.svg') }}" alt="{{ e($item['title']) }}" loading="lazy" decoding="async" width="640" height="360" style="display:none;">
                        @else
                            <img class="news-img news-img-ph"
                                 src="{{ asset('images/placeholders/default-image.svg') }}"
                                 alt="{{ e($item['title']) }}"
                                   loading="lazy"
                                   decoding="async"
                                   width="640"
                                   height="360">
                        @endif
                    </div>
                    <div class="news-body">
                        <div class="news-meta">{{ $item['category'] }} · {{ $item['date'] }}</div>
                        <h3>{{ $item['title'] }}</h3>
                        <span class="news-read">
                            {{ __('site.read_more', [], $loc) }}
                            <span class="news-read-arr">→</span>
                        </span>
                    </div>
                </article>
            </a>
            @empty
            <div class="news-empty">{{ __('site.news_empty', [], $loc) }}</div>
            @endforelse
        </div>
        <div style="display:flex; justify-content:center; margin-top:32px;">
            <a class="btn btn-dark"
               href="{{ $en ? route('english.news') : route('news.index') }}">
                {{ __('site.all_news', [], $loc) }}
            </a>
        </div>
    </section>

    {{-- ════════════════════════════════════════
         5 · PARTENAIRES INSTITUTIONNELS
    ════════════════════════════════════════ --}}
    <section class="sec partners-sec sa-animated-section" id="partenaires" aria-labelledby="partners-h">
        <div class="sa-particles-container" data-count="4"></div>
        <div class="partners-head sa-reveal">
            <span class="sec-tag">{{ __('site.home_partners_label', [], $loc) }}</span>
            
            <p class="sec-lead">{{ __('site.home_partners_intro', [], $loc) }}</p>
        </div>

        @php
            $defaultPartners = [
                [
                    'img'  => asset('images/partners/armoiries-burkina-faso.jpg'),
                    'name' => $en ? 'Government of Burkina Faso' : 'État burkinabè',
                    'cat'  => $en ? 'State · Mining Ministry' : 'Ministère des Mines',
                    'url'  => null,
                ],
                [
                    'img'  => asset('images/partners/logo-itie-bf.jpg'),
                    'name' => $en ? 'EITI Burkina Faso' : 'ITIE Burkina Faso',
                    'cat'  => $en ? 'Transparency Framework' : 'Transparence fiscale',
                    'url'  => 'https://itie.bf',
                ],
                [
                    'img'  => asset('images/partners/chambre-des-mines-burkina.png'),
                    'name' => $en ? 'Burkina Mining Chamber' : 'Chambre des mines du Burkina',
                    'cat'  => $en ? 'Mining industry representative' : 'Représentation du secteur minier',
                    'url'  => 'https://www.chambredesmines.bf',
                ],
            ];
        @endphp
        <div class="partners-strip" role="list">
            <div class="partners-track">
            @foreach([1, 2] as $copy)
            @foreach($defaultPartners as $p)
            @php $tag = $p['url'] ? 'a' : 'div'; $attrs = $p['url'] ? 'href="'.$p['url'].'" target="_blank" rel="noopener noreferrer"' : ''; @endphp
            <{{ $tag }} {{ $attrs }} class="partner-logo-item" role="listitem">
                <img class="partner-logo-img" src="{{ $p['img'] }}" alt="{{ $p['name'] }}" loading="lazy" width="120" height="56" onerror="this.onerror=null; this.style.display='none'; this.nextElementSibling.style.display='flex';">
                <div style="display:none;width:80px;height:40px;background:var(--sand);border-radius:4px;align-items:center;justify-content:center;font:700 13px Inter;color:var(--green);">{{ strtoupper(substr($p['name'], 0, 3)) }}</div>
                <span class="partner-logo-name">{{ $p['name'] }}</span>
                <span class="partner-logo-cat">{{ $p['cat'] }}</span>
            </{{ $tag }}>
            @endforeach
            @foreach($partners as $p)
            @php
                $tag = $p->website_url ? 'a' : 'div';
                $attrs = $p->website_url ? 'href="'.e($p->website_url).'" target="_blank" rel="noopener noreferrer"' : '';
                $logoUrl = $p->logo_path
                    ? (str_starts_with($p->logo_path, 'images/') ? asset($p->logo_path) : \App\Helpers\StorageHelper::uploadUrl($p->logo_path))
                    : null;
            @endphp
            <{{ $tag }} {{ $attrs }} class="partner-logo-item" role="listitem">
                @if($logoUrl)
                <img class="partner-logo-img" src="{{ $logoUrl }}" alt="{{ $p->name }}" loading="lazy" width="120" height="56" onerror="this.onerror=null; this.style.display='none'; this.nextElementSibling.style.display='flex';">
                <div style="display:none;width:80px;height:40px;background:var(--sand);border-radius:4px;align-items:center;justify-content:center;font:700 13px Inter;color:var(--green);">{{ strtoupper(substr($p->name, 0, 3)) }}</div>
                @else
                <div style="width:80px;height:40px;background:var(--sand);border-radius:4px;display:flex;align-items:center;justify-content:center;font:700 13px Inter;color:var(--green);">
                    {{ strtoupper(substr($p->name, 0, 3)) }}
                </div>
                @endif
                <span class="partner-logo-name">{{ $p->name }}</span>
                @if($p->category) <span class="partner-logo-cat">{{ $p->category }}</span> @endif
            </{{ $tag }}>
            @endforeach
            @endforeach
            </div>
        </div>
    </section>

    </main>

    @include('partials._footer', ['loc' => $loc, 'en' => $en])

    <script>
    (function(){
        'use strict';
        function easeOutQuad(t){ return t*(2-t); }
        function runCounter(el){
            var raw = el.getAttribute('data-target');
            var suffix = el.getAttribute('data-suffix') || '';
            var limit = parseInt(raw, 10);
            if(isNaN(limit)){ el.textContent = raw + suffix; return; }
            var start = null;
            function step(ts){
                if(!start) start = ts;
                var progress = Math.min((ts-start)/1700, 1);
                el.textContent = Math.floor(easeOutQuad(progress)*limit).toLocaleString('fr-FR') + suffix;
                if(progress < 1) requestAnimationFrame(step);
                else el.textContent = limit.toLocaleString('fr-FR') + suffix;
            }
            requestAnimationFrame(step);
        }
        var bigCounters = document.querySelectorAll('.stat-num');
        var statsSection = document.getElementById('chiffres');
        if(bigCounters.length && statsSection && 'IntersectionObserver' in window){
            var fired = false;
            var observer = new IntersectionObserver(function(entries){
                if(entries[0].isIntersecting && !fired){
                    fired = true;
                    bigCounters.forEach(runCounter);
                    observer.disconnect();
                }
            }, {threshold: 0.2});
            observer.observe(statsSection);
        } else {
            bigCounters.forEach(function(el){
                var raw = el.getAttribute('data-target');
                var suffix = el.getAttribute('data-suffix') || '';
                var limit = parseInt(raw, 10);
                el.textContent = (isNaN(limit) ? raw : limit.toLocaleString('fr-FR')) + suffix;
            });
        }
        function animateHeroValue(el){
            var raw = el.getAttribute('data-target');
            var suffix = el.getAttribute('data-suffix') || '';
            var limit = parseInt(raw, 10);
            if(isNaN(limit)){ el.textContent = raw + suffix; return; }
            var start = null;
            function step(ts){
                if(!start) start = ts;
                var progress = Math.min((ts-start)/1600, 1);
                var eased = 1 - Math.pow(1 - progress, 3);
                el.textContent = Math.round(limit * eased).toLocaleString('fr-FR') + suffix;
                if(progress < 1) requestAnimationFrame(step);
                else el.textContent = limit.toLocaleString('fr-FR') + suffix;
            }
            requestAnimationFrame(step);
        }
        var heroValues = document.querySelectorAll('.hero-stat-val');
        var heroSection = document.querySelector('.hero');
        if(heroValues.length && heroSection && 'IntersectionObserver' in window){
            var heroAnimated = false;
            var heroObserver = new IntersectionObserver(function(entries){
                if(entries[0].isIntersecting && !heroAnimated){
                    heroAnimated = true;
                    heroValues.forEach(animateHeroValue);
                    heroObserver.disconnect();
                }
            }, {threshold: 0.35});
            heroObserver.observe(heroSection);
        } else {
            heroValues.forEach(function(el){
                var raw = el.getAttribute('data-target');
                var suffix = el.getAttribute('data-suffix') || '';
                var limit = parseInt(raw, 10);
                el.textContent = (isNaN(limit) ? raw : limit.toLocaleString('fr-FR')) + suffix;
            });
        }
        var partnersStrip = document.querySelector('.partners-strip');
        if(partnersStrip){
            partnersStrip.style.touchAction = 'pan-x';
            var draggingPartners = false;
            var partnersStartX = 0;
            var partnersStartScroll = 0;
            partnersStrip.addEventListener('pointerdown', function(event){
                if(event.pointerType === 'mouse' && event.button !== 0) return;
                draggingPartners = true;
                partnersStartX = event.clientX;
                partnersStartScroll = partnersStrip.scrollLeft;
                partnersStrip.setPointerCapture(event.pointerId);
            });
            partnersStrip.addEventListener('pointermove', function(event){
                if(!draggingPartners) return;
                partnersStrip.scrollLeft = partnersStartScroll - (event.clientX - partnersStartX);
            });
            function stopPartnersDrag(event){
                if(!draggingPartners) return;
                draggingPartners = false;
                if(partnersStrip.hasPointerCapture(event.pointerId)){
                    partnersStrip.releasePointerCapture(event.pointerId);
                }
            }
            partnersStrip.addEventListener('pointerup', stopPartnersDrag);
            partnersStrip.addEventListener('pointercancel', stopPartnersDrag);
        }
        var hdr = document.querySelector('header');
        if(hdr && !hdr.classList.contains('stuck')){
            var mediaQuery = window.matchMedia('(min-width:901px)');
            if(mediaQuery.matches){
                var stuck = false;
                window.addEventListener('scroll', function(){
                    var need = window.scrollY > 80;
                    if(need !== stuck){
                        stuck = need;
                        hdr.classList.toggle('stuck', need);
                    }
                }, {passive:true});
            }
        }
        var btn = document.querySelector('.menu-btn');
        if(btn){
            btn.addEventListener('click', function(){
                var nav = btn.closest('header').querySelector('nav');
                var open = nav.classList.toggle('open');
                btn.setAttribute('aria-expanded', open);
            });
        }
    })();
    </script>
    
    <!-- Album Carousel JS -->
    <script defer src="{{ asset('js/album-carousel.js') }}"></script>
    @production
    <script defer src="{{ asset('js/image-protection.js') }}"></script>
    @endproduction
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const slides = Array.from(document.querySelectorAll('.hero-slide[data-hero-bg]'));
            slides.forEach(function (slide, index) {
                window.setTimeout(function () {
                    const image = new Image();
                    image.onload = function () {
                        slide.style.backgroundImage = "url('" + slide.dataset.heroBg + "')";
                    };
                    image.src = slide.dataset.heroBg;
                }, (index + 1) * 1500);
            });
        });
    </script>

    <script>
        // The slideshow runs on CSS keyframes that share one timeline (each slide
        // is offset by an animation-delay). The arrows seek every animation to the
        // target slide; a fading copy of the outgoing image and text keeps the change smooth.
        (function () {
            var slotMs = {{ $heroSlotSeconds * 1000 }};
            var count = {{ count($heroImages) }};
            var cycleMs = slotMs * count;
            var names = ['heroFade', 'heroZoom', 'heroCopy', 'heroLine', 'heroWord', 'heroProgress'];
            var hero = document.querySelector('.hero');
            if (!hero || count < 2 || !hero.getAnimations) return;
            var bg = hero.querySelector('.hero-bg');
            var copy = hero.querySelector('.hero-copy');

            function heroAnimations() {
                return hero.getAnimations({ subtree: true }).filter(function (animation) {
                    return names.indexOf(animation.animationName) !== -1;
                });
            }

            function mostVisible(selector) {
                var best = null, bestOpacity = 0;
                hero.querySelectorAll(selector).forEach(function (el) {
                    var opacity = parseFloat(getComputedStyle(el).opacity);
                    if (opacity > bestOpacity) { best = el; bestOpacity = opacity; }
                });
                return best;
            }

            function fadeOutCopyOf(el, parent, keyframes, duration) {
                if (!el) return;
                var style = getComputedStyle(el);
                var ghost = el.cloneNode(true);
                ghost.removeAttribute('data-hero-bg');
                ghost.style.animation = 'none';
                ghost.style.opacity = style.opacity;
                ghost.style.transform = style.transform;
                ghost.style.filter = style.filter;
                ghost.style.backgroundImage = style.backgroundImage;
                ghost.style.zIndex = '2';
                ghost.style.visibility = 'visible';
                ghost.querySelectorAll('*').forEach(function (child) { child.style.animation = 'none'; });
                ghost.setAttribute('aria-hidden', 'true');
                parent.appendChild(ghost);
                ghost.animate(keyframes, { duration: duration, easing: 'cubic-bezier(.45,0,.55,1)', fill: 'forwards' })
                    .finished.then(function () { ghost.remove(); });
            }

            hero.querySelectorAll('[data-hero-step]').forEach(function (button) {
                button.addEventListener('click', function () {
                    hero.querySelectorAll('.hero-slide[data-hero-bg]').forEach(function (slide) {
                        if (!slide.style.backgroundImage) {
                            slide.style.backgroundImage = "url('" + slide.dataset.heroBg + "')";
                        }
                    });
                    var animations = heroAnimations();
                    if (!animations.length) return;

                    var elapsed = (animations[0].currentTime || 0) % cycleMs;
                    var current = Math.floor(elapsed / slotMs);
                    var target = (current + Number(button.dataset.heroStep) + count) % count;

                    fadeOutCopyOf(mostVisible('.hero-slide, .hero-slide-video'), bg, [{ opacity: 1 }, { opacity: 0 }], 900);
                    fadeOutCopyOf(mostVisible('.hero-copy-slide'), copy,
                        [{ opacity: 1, transform: 'translate3d(0,0,0)' }, { opacity: 0, transform: 'translate3d(0,-24px,0)' }], 450);

                    var time = cycleMs * 2 + target * slotMs;
                    animations.forEach(function (animation) {
                        animation.currentTime = time;
                        animation.play();
                    });
                });
            });
        })();
    </script>

    <script>
        // Video section: start a video on click and pause the others.
        (function () {
            var frames = document.querySelectorAll('.video-frame');
            frames.forEach(function (frame) {
                var video = frame.querySelector('video');
                frame.querySelector('.video-play').addEventListener('click', function () {
                    frame.classList.add('is-playing');
                    video.controls = true;
                    video.play().catch(function () {});
                });
                video.addEventListener('play', function () {
                    frames.forEach(function (other) {
                        var otherVideo = other.querySelector('video');
                        if (otherVideo !== video && !otherVideo.paused) otherVideo.pause();
                    });
                });
            });
        })();
    </script>
</body>
</html>





