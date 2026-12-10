{{-- Musique d'ambiance de la période festive (config/festive_music.php). Rien n'est rendu après la date de fin. --}}
@php
    $fm = config('festive_music');
    $fmOn = false;
    if (is_array($fm) && ! empty($fm['file']) && is_file(public_path($fm['file']))) {
        try {
            $fmOn = now($fm['timezone'])->lte(\Illuminate\Support\Carbon::parse($fm['until'], $fm['timezone']));
        } catch (\Throwable $e) {
            $fmOn = false;
        }
    }
    $fmEn = app()->getLocale() === 'en';
@endphp
@if($fmOn)
@once
<audio id="festive-music" preload="none"
       src="{{ asset($fm['file']) }}?v={{ filemtime(public_path($fm['file'])) }}"
       data-volume="{{ $fm['volume'] }}"></audio>
<button type="button" id="festive-music-btn" class="festive-music-btn" aria-pressed="false"
        data-label-on="{{ $fmEn ? 'Mute the music' : 'Couper la musique' }}"
        data-label-off="{{ $fmEn ? 'Play the music' : 'Écouter la musique' }}"
        aria-label="{{ $fmEn ? 'Play the music' : 'Écouter la musique' }}"
        title="{{ $fm['title'] }}">
    <svg class="fm-on" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M3 9v6h4l5 5V4L7 9H3zm13.5 3A4.5 4.5 0 0 0 14 8v8a4.47 4.47 0 0 0 2.5-4zM14 3.23v2.06a7 7 0 0 1 0 13.42v2.06A9 9 0 0 0 14 3.23z"/></svg>
    <svg class="fm-off" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M3 9v6h4l5 5V4L7 9H3zm13.59 3L19 9.59 17.59 8.17 15.17 10.6 12.76 8.17 11.34 9.59 13.76 12l-2.42 2.41 1.42 1.42 2.41-2.42 2.42 2.42L19 14.41z"/></svg>
    <span class="fm-bars" aria-hidden="true"><i></i><i></i><i></i></span>
</button>
<style>
    .festive-music-btn {
        position:fixed; left:18px; bottom:18px; z-index:9990;
        display:flex; align-items:center; gap:8px; height:44px; padding:0 14px;
        border:1px solid rgba(255,194,71,.55); border-radius:999px; cursor:pointer;
        background:rgba(58,12,12,.82); color:#ffc247;
        backdrop-filter:blur(8px); -webkit-backdrop-filter:blur(8px);
        box-shadow:0 8px 24px rgba(0,0,0,.25);
        transition:transform .25s ease, background .25s ease;
    }
    .festive-music-btn:hover { transform:translateY(-2px); background:rgba(58,12,12,.95); }
    .festive-music-btn:focus-visible { outline:2px solid #ffc247; outline-offset:3px; }
    .festive-music-btn svg { width:20px; height:20px; }
    .festive-music-btn .fm-on, .festive-music-btn[aria-pressed="true"] .fm-off { display:none; }
    .festive-music-btn[aria-pressed="true"] .fm-on { display:block; }
    .fm-bars { display:none; align-items:flex-end; gap:2px; height:14px; }
    .festive-music-btn[aria-pressed="true"] .fm-bars { display:flex; }
    .fm-bars i { display:block; width:3px; background:currentColor; border-radius:2px; animation:fmBar 1s ease-in-out infinite; }
    .fm-bars i:nth-child(2) { animation-delay:-.35s; }
    .fm-bars i:nth-child(3) { animation-delay:-.7s; }
    @keyframes fmBar { 0%,100% { height:4px; } 50% { height:14px; } }
    @media print { .festive-music-btn { display:none; } }
</style>
<script>
    // Plays the music softly during the visit. Browsers only allow sound after a first
    // interaction, so if the first try is refused it starts at the first click or key.
    // The position carries over from page to page; a visitor who mutes it is not bothered again.
    (function () {
        var audio = document.getElementById('festive-music');
        var btn = document.getElementById('festive-music-btn');
        if (!audio || !btn) return;
        var target = parseFloat(audio.dataset.volume) || 0.2;
        var store = function (s) { try { return window[s]; } catch (e) { return null; } };
        var local = store('localStorage'), session = store('sessionStorage');
        var get = function (s, k) { try { return s ? s.getItem(k) : null; } catch (e) { return null; } };
        var set = function (s, k, v) { try { if (s) { v === null ? s.removeItem(k) : s.setItem(k, v); } } catch (e) {} };
        var OFF = 'nm_music_off', POS = 'nm_music_pos', DONE = 'nm_music_done';
        var gain = null, fadeTimer = null, saved = 0;

        // iOS ignores audio.volume: lower it through Web Audio there
        function canSetVolume() { var v = audio.volume; audio.volume = 0.5; var ok = audio.volume === 0.5; audio.volume = v; return ok; }
        function setLevel(level) {
            if (gain) gain.gain.value = level; else audio.volume = level;
        }
        function setupGain() {
            if (gain || canSetVolume()) return;
            var Ctx = window.AudioContext || window.webkitAudioContext;
            if (!Ctx) return;
            try {
                var ctx = new Ctx();
                gain = ctx.createGain();
                ctx.createMediaElementSource(audio).connect(gain);
                gain.connect(ctx.destination);
                audio.volume = 1;
                if (ctx.state === 'suspended') ctx.resume();
            } catch (e) { gain = null; }
        }

        function ui(playing) {
            btn.setAttribute('aria-pressed', playing ? 'true' : 'false');
            btn.setAttribute('aria-label', btn.dataset[playing ? 'labelOn' : 'labelOff']);
        }
        function fadeIn() {
            clearInterval(fadeTimer);
            var level = 0;
            setLevel(0);
            fadeTimer = setInterval(function () {
                level = Math.min(target, level + target / 20);
                setLevel(level);
                if (level >= target) clearInterval(fadeTimer);
            }, 75);
        }
        function start(fromGesture) {
            if (fromGesture) setupGain();
            if (!audio.getAttribute('data-ready')) {
                audio.setAttribute('data-ready', '1');
                saved = parseFloat(get(session, POS)) || 0;
            }
            var p = audio.play();
            if (p && p.then) {
                p.then(function () { ui(true); fadeIn(); stopWaiting(); }).catch(function () { ui(false); });
            } else { ui(true); fadeIn(); stopWaiting(); }
        }
        audio.addEventListener('loadedmetadata', function () {
            if (saved > 0 && saved < audio.duration - 1) { try { audio.currentTime = saved; } catch (e) {} }
            saved = 0;
        });
        audio.addEventListener('pause', function () { ui(false); });
        audio.addEventListener('ended', function () { set(session, DONE, '1'); set(session, POS, null); ui(false); });
        var last = 0;
        audio.addEventListener('timeupdate', function () {
            if (Math.abs(audio.currentTime - last) >= 1) { last = audio.currentTime; set(session, POS, String(audio.currentTime)); }
        });
        window.addEventListener('pagehide', function () { if (!audio.paused) set(session, POS, String(audio.currentTime)); });

        // First interaction anywhere (except the button, which has its own action)
        var events = ['pointerdown', 'keydown', 'touchend'];
        function onGesture(e) { if (e.target && e.target.closest && e.target.closest('#festive-music-btn')) return; start(true); }
        function stopWaiting() { events.forEach(function (n) { document.removeEventListener(n, onGesture, true); }); }

        btn.addEventListener('click', function () {
            if (!audio.paused) {
                audio.pause();
                set(local, OFF, '1');
                stopWaiting();
            } else {
                set(local, OFF, null);
                set(session, DONE, null);
                start(true);
            }
        });

        ui(false);
        if (get(local, OFF) || get(session, DONE)) return;
        events.forEach(function (n) { document.addEventListener(n, onGesture, true); });
        start(false);
    })();
</script>
@endonce
@endif
