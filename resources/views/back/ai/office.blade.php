@extends('back.layouts.master')
@section('title', '3D Ofis')

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css">
<style>
    #office-wrap { position: relative; height: calc(100vh - 110px); min-height: 520px; border-radius: 16px; overflow: hidden; background: #070d1a; }
    #office-wrap:fullscreen { height: 100vh; border-radius: 0; }
    #office-canvas { position: absolute; inset: 0; z-index: 0; isolation: isolate; }
    .agent-label { pointer-events: auto; cursor: pointer; transform: translateY(-6px); text-align: center; font-family: Inter, sans-serif; user-select: none; }
    .agent-label .tag { display: inline-flex; align-items: center; gap: 6px; padding: 4px 9px; border-radius: 999px; background: rgba(15, 23, 42, .84); border: 1px solid rgba(255,255,255,.14); color: #fff; font-size: 12px; font-weight: 600; white-space: nowrap; backdrop-filter: blur(4px); }
    .agent-label.founder .tag { background: linear-gradient(135deg, #a16207, #facc15); color: #1c1917; border-color: #fde68a; }
    /* yalnız ad görünür; nə işlə məşğul olduğu üzərinə gələndə */
    .agent-label .role { display: none; position: absolute; left: 50%; top: 100%; transform: translateX(-50%); margin-top: 5px; padding: 5px 9px; border-radius: 8px; background: rgba(15,23,42,.94); border: 1px solid rgba(255,255,255,.16); color: #e2e8f0; font-size: 11px; font-weight: 500; white-space: nowrap; box-shadow: 0 6px 18px rgba(0,0,0,.4); pointer-events: none; }
    .agent-label:hover { z-index: 100000 !important; }
    .agent-label:hover .role { display: block; }
    .agent-label .dot { width: 8px; height: 8px; border-radius: 50%; background: #64748b; }
    .agent-label .dot.busy { background: #f59e0b; box-shadow: 0 0 8px #f59e0b; animation: pulse 1.2s infinite; }
    .agent-label .dot.queued { background: #38bdf8; }
    .agent-label .dot.idle { background: #22c55e; }
    .dept-label { font-family: Inter, sans-serif; font-size: 13px; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; color: rgba(255,255,255,.55); white-space: nowrap; pointer-events: none; }
    .ny-sign { font-family: Inter, sans-serif; font-size: 20px; font-weight: 800; color: #fde68a; text-shadow: 0 0 12px rgba(250,204,21,.7); white-space: nowrap; pointer-events: none; }
    @keyframes pulse { 50% { opacity: .35; } }

    .ov { position: absolute; z-index: 10; }
    #office-hint { left: 16px; top: 16px; background: rgba(15,23,42,.75); color: #cbd5e1; border-radius: 10px; padding: 8px 12px; font-size: 12px; }
    #office-legend { left: 16px; bottom: 16px; background: rgba(15,23,42,.8); color: #e2e8f0; border-radius: 12px; padding: 10px 14px; font-size: 12px; line-height: 1.8; }
    #office-tools { right: 16px; bottom: 16px; display: flex; gap: 8px; }
    #office-tools button { display: inline-flex; align-items: center; gap: 7px; background: rgba(15,23,42,.85); color: #e2e8f0; border: 1px solid rgba(255,255,255,.15); border-radius: 10px; padding: 8px 12px; font-size: 12.5px; font-weight: 600; }
    #office-tools button:hover, #office-tools button.on { background: rgba(79,70,229,.9); border-color: rgba(165,180,252,.6); }
    #office-fs-clock { display: block; left: 50%; top: 16px; transform: translateX(-50%); background: rgba(15,23,42,.8); color: #e2e8f0; border-radius: 10px; padding: 6px 14px; font-size: 13px; font-weight: 600; }

    #agent-panel { position: absolute; z-index: 20; top: 16px; right: 16px; width: 320px; max-height: calc(100% - 90px); overflow-y: auto; background: rgba(255,255,255,.97); border-radius: 14px; box-shadow: 0 20px 50px rgba(0,0,0,.35); padding: 18px; display: none; }

    /* Off-canvas: tapşırıqlar */
    #tasks-drawer { position: absolute; z-index: 30; top: 0; right: 0; height: 100%; width: min(520px, 100%); background: #f8fafc; box-shadow: -20px 0 50px rgba(0,0,0,.4); transform: translateX(105%); transition: transform .3s ease; display: flex; flex-direction: column; }
    #tasks-drawer.open { transform: none; }
    #tasks-drawer header { padding: 16px 18px 12px; background: #fff; border-bottom: 1px solid #e2e8f0; }
    #tasks-list { flex: 1; overflow-y: auto; padding: 12px 14px 20px; }
    .t-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 12px 14px; margin-bottom: 10px; }
    .t-card.open-card { border-color: #a5b4fc; }
    .t-badge { font-size: 11px; font-weight: 600; border-radius: 999px; padding: 2px 8px; border: 1px solid; }
    .st-yeni { background:#f0f9ff; color:#0369a1; border-color:#bae6fd } .st-icrada { background:#fffbeb; color:#b45309; border-color:#fde68a }
    .st-gozleyir { background:#f1f5f9; color:#475569; border-color:#e2e8f0 } .st-bitdi { background:#ecfdf5; color:#047857; border-color:#a7f3d0 } .st-legv { background:#fef2f2; color:#b91c1c; border-color:#fecaca }
    .t-filters { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 6px; margin-top: 10px; }
    .t-filters select, .t-filters input { width: 100%; border: 1px solid #cbd5e1; border-radius: 8px; padding: 6px 8px; font-size: 12.5px; background: #fff; }
    .t-stats { display: grid; grid-template-columns: repeat(4, 1fr); gap: 6px; margin-top: 10px; }
    .t-stats div { background: #f1f5f9; border-radius: 8px; padding: 6px; text-align: center; }
    .t-chips { display: flex; gap: 6px; overflow-x: auto; margin-top: 10px; padding-bottom: 4px; scrollbar-width: thin; }
    .t-chip { flex: none; font-size: 11.5px; border: 1px solid #e2e8f0; background: #fff; color: #334155; border-radius: 999px; padding: 3px 10px; white-space: nowrap; cursor: pointer; }
    .t-chip b { color: #6366f1; margin-left: 4px; } .t-chip.zero { color: #94a3b8; } .t-chip.on { background: #4f46e5; color: #fff; border-color: #4f46e5; } .t-chip.on b { color: #e0e7ff; }
    #tasks-drawer .select2-container { width: 100% !important; font-size: 12.5px; }
    #tasks-drawer .select2-container--default .select2-selection--single { height: 32px; border: 1px solid #cbd5e1; border-radius: 8px; }
    #tasks-drawer .select2-container--default .select2-selection--single .select2-selection__rendered { line-height: 30px; color: #0f172a; padding-left: 8px; }
    #tasks-drawer .select2-container--default .select2-selection--single .select2-selection__arrow { height: 30px; }
    .select2-dropdown { border-color: #cbd5e1; border-radius: 8px; font-size: 12.5px; z-index: 100000; }
    .select2-results__option .cnt { float: right; color: #94a3b8; font-size: 11px; }
    .select2-container--default .select2-results__option--highlighted[aria-selected] { background: #4f46e5; }
    .select2-container--default .select2-results__option--highlighted[aria-selected] .cnt { color: #e0e7ff; }
    .d-tabs { display: flex; gap: 4px; background: #f1f5f9; border-radius: 10px; padding: 3px; margin-top: 10px; }
    .d-tabs button { flex: 1; font-size: 12.5px; font-weight: 600; color: #64748b; border-radius: 8px; padding: 6px 0; }
    .d-tabs button.on { background: #fff; color: #0f172a; box-shadow: 0 1px 3px rgba(0,0,0,.08); }
    .l-filters { display: grid; grid-template-columns: 1fr 1fr; gap: 6px; margin-top: 10px; }
    .l-filters select { width: 100%; border: 1px solid #cbd5e1; border-radius: 8px; padding: 6px 8px; font-size: 12.5px; background: #fff; }
    .l-status { display: flex; gap: 6px; flex-wrap: wrap; margin-top: 8px; }
    .l-status button { font-size: 11.5px; border: 1px solid #e2e8f0; background: #fff; color: #334155; border-radius: 999px; padding: 3px 10px; }
    .l-status button.on { background: #4f46e5; color: #fff; border-color: #4f46e5; }
    .l-row { display: flex; gap: 10px; align-items: flex-start; background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 10px 12px; margin-bottom: 8px; cursor: pointer; }
    .l-row:hover { border-color: #a5b4fc; }
    .l-ava { width: 34px; height: 34px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #fff; font-weight: 700; font-size: 13px; flex: none; }
    .agent-label.dim { opacity: .18; }
    .t-stats b { display: block; font-size: 15px; color: #0f172a; } .t-stats span { font-size: 10.5px; color: #64748b; }
    /* Select2: geniş siyahı */
    .select2-dropdown.s2-wide { min-width: 340px; box-shadow: 0 12px 32px rgba(15,23,42,.18); }
    .select2-dropdown.s2-wide .select2-results > .select2-results__options { max-height: 440px; }
    .select2-dropdown.s2-wide .select2-results__option { white-space: nowrap; }
    /* Musiqi paneli */
    #music-panel { position: absolute; right: 16px; bottom: 62px; width: 380px; max-width: calc(100% - 32px); max-height: min(560px, calc(100% - 90px)); display: none; flex-direction: column; background: rgba(15,23,42,.96); color: #e2e8f0; border: 1px solid rgba(255,255,255,.14); border-radius: 14px; box-shadow: 0 20px 50px rgba(0,0,0,.45); z-index: 30; overflow: hidden; backdrop-filter: blur(8px); }
    #music-panel.open { display: flex; }
    #music-panel .mp-head { padding: 12px 12px 8px; border-bottom: 1px solid rgba(255,255,255,.08); }
    #music-panel .mp-tabs { display: flex; gap: 4px; background: rgba(255,255,255,.06); border-radius: 9px; padding: 3px; }
    #music-panel .mp-tabs button { flex: 1; font-size: 12px; font-weight: 600; color: #94a3b8; border-radius: 7px; padding: 6px 0; }
    #music-panel .mp-tabs button.on { background: #4f46e5; color: #fff; }
    #music-panel .mp-search { margin-top: 8px; position: relative; }
    #music-panel .mp-search input { width: 100%; background: rgba(255,255,255,.07); border: 1px solid rgba(255,255,255,.12); border-radius: 9px; color: #f1f5f9; font-size: 13px; padding: 8px 10px 8px 32px; outline: none; }
    #music-panel .mp-search input:focus { border-color: #818cf8; }
    #music-panel .mp-search i { position: absolute; left: 11px; top: 50%; transform: translateY(-50%); color: #64748b; font-size: 12px; }
    #music-panel .mp-list { flex: 1; overflow-y: auto; padding: 6px; scrollbar-width: thin; min-height: 120px; }
    #music-panel .mp-row { display: flex; align-items: center; gap: 10px; padding: 6px 8px; border-radius: 9px; cursor: pointer; }
    #music-panel .mp-row:hover { background: rgba(255,255,255,.06); }
    #music-panel .mp-row.cur { background: rgba(79,70,229,.28); }
    #music-panel .mp-art { width: 38px; height: 38px; border-radius: 7px; object-fit: cover; flex: none; background: #1e293b; }
    #music-panel .mp-meta { flex: 1; min-width: 0; }
    #music-panel .mp-t { font-size: 12.5px; font-weight: 600; color: #f1f5f9; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    #music-panel .mp-a { font-size: 11.5px; color: #94a3b8; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    #music-panel .mp-d { font-size: 11px; color: #64748b; flex: none; }
    #music-panel .mp-fav { flex: none; color: #64748b; font-size: 14px; padding: 4px; }
    #music-panel .mp-fav.on { color: #f43f5e; }
    #music-panel .mp-empty { text-align: center; color: #64748b; font-size: 12.5px; padding: 28px 10px; }
    #music-panel .mp-player { border-top: 1px solid rgba(255,255,255,.08); padding: 10px 12px; }
    #music-panel .mp-now { display: flex; align-items: center; gap: 10px; }
    #music-panel .mp-ctrl { display: flex; align-items: center; gap: 4px; flex: none; }
    #music-panel .mp-ctrl button { width: 32px; height: 32px; border-radius: 50%; color: #e2e8f0; display: inline-flex; align-items: center; justify-content: center; }
    #music-panel .mp-ctrl button:hover { background: rgba(255,255,255,.1); }
    #music-panel .mp-ctrl .mp-play { background: #4f46e5; color: #fff; }
    #music-panel .mp-bar { display: flex; align-items: center; gap: 8px; margin-top: 8px; font-size: 10.5px; color: #64748b; }
    #music-panel .mp-bar input[type=range] { flex: 1; accent-color: #6366f1; height: 4px; }
    #music-panel .mp-vol { display: flex; align-items: center; gap: 6px; margin-top: 6px; font-size: 11px; color: #64748b; }
    #music-panel .mp-vol input { flex: 1; accent-color: #6366f1; }
    #music-panel .mp-hint { font-size: 10.5px; color: #475569; margin-top: 6px; text-align: right; }
    #music-panel .mp-gen { padding: 18px 14px; font-size: 12.5px; color: #94a3b8; line-height: 1.6; }
    #music-panel .mp-gen button { margin-top: 10px; background: #4f46e5; color: #fff; border-radius: 9px; padding: 8px 14px; font-weight: 600; font-size: 12.5px; }
    #btn-music.wait { animation: mpPulse 1.4s ease-in-out infinite; }
    @keyframes mpPulse { 50% { box-shadow: 0 0 0 4px rgba(99,102,241,.35); } }
</style>
@endpush

@section('content')
<div id="office-wrap">
    <div id="office-canvas"></div>
    <div id="office-hint" class="ov"><i class="fa-solid fa-computer-mouse"></i> Sürüşdür: fırlat · <b>P</b>/sağ düymə: pan · təkər, <b>+</b>/<b>−</b>: yaxınlaş · <b>T</b> işlər · <b>M</b> musiqi · <b>F</b> tam ekran</div>
    <div id="office-legend" class="ov">
        <div><span style="color:#f59e0b">●</span> İşləyir</div>
        <div><span style="color:#38bdf8">●</span> Növbədə tapşırıq var</div>
        <div><span style="color:#22d3ee">●</span> Ekran mavi — yeni texnologiya öyrənir</div>
        <div><span style="color:#22c55e">●</span> Boşdur — öyrənir və ya fasilədədir</div>
    </div>
    <div id="office-fs-clock" class="ov">🎄 RS-CODE AI · <span id="office-fs-time">—</span></div>
    <div id="office-tools" class="ov">
        <button type="button" data-open-tasks title="Cari işlər və tapşırıqlar (T)"><i class="fa-solid fa-bolt"></i> Cari işlər</button>
        <button type="button" id="btn-music" title="Musiqi (M)"><i class="fa-solid fa-music"></i> Musiqi</button>
        <button type="button" id="btn-snow" class="on" title="Qar"><i class="fa-regular fa-snowflake"></i> Qar</button>
        <button type="button" id="btn-zoom-out" title="Uzaqlaşdır (−)"><i class="fa-solid fa-minus"></i></button>
        <button type="button" id="btn-zoom-in" title="Yaxınlaşdır (+)"><i class="fa-solid fa-plus"></i></button>
        <button type="button" id="btn-pan" title="Pan: sol düymə ilə çəkib sağa-sola, irəli-geri sürüşdür (P)"><i class="fa-solid fa-hand"></i> Pan</button>
        <button type="button" id="btn-rotate" title="Ofisi avtomatik fırlat"><i class="fa-solid fa-rotate"></i> Fırlat</button>
        <button type="button" id="btn-fullscreen" title="Tam ekran (F)"><i class="fa-solid fa-expand"></i> <span>Tam ekran</span></button>
    </div>
    <div id="agent-panel"></div>
    <div id="music-panel" aria-label="Musiqi">
        <div class="mp-head">
            <div class="mp-tabs">
                <button type="button" data-mp-tab="search" class="on"><i class="fa-solid fa-magnifying-glass"></i> Axtar</button>
                <button type="button" data-mp-tab="favs"><i class="fa-solid fa-heart"></i> Sevimlilər</button>
                <button type="button" data-mp-tab="gen"><i class="fa-solid fa-wave-square"></i> Lo-fi generator</button>
            </div>
            <div class="mp-search"><i class="fa-solid fa-magnifying-glass"></i><input type="search" id="mp-q" placeholder="Mahnı, ifaçı və ya janr (məs. lofi, jazz, piano)…" autocomplete="off"></div>
        </div>
        <div class="mp-list" id="mp-list"></div>
        <div class="mp-player">
            <div class="mp-now">
                <img class="mp-art" id="mp-art" alt="">
                <div class="mp-meta"><div class="mp-t" id="mp-title">Heç nə oxunmur</div><div class="mp-a" id="mp-artist">Siyahıdan mahnı seçin</div></div>
                <div class="mp-ctrl">
                    <button type="button" id="mp-prev" title="Əvvəlki"><i class="fa-solid fa-backward-step"></i></button>
                    <button type="button" id="mp-play" class="mp-play" title="Oxut / dayandır (M)"><i class="fa-solid fa-play"></i></button>
                    <button type="button" id="mp-next" title="Növbəti"><i class="fa-solid fa-forward-step"></i></button>
                </div>
            </div>
            <div class="mp-bar"><span id="mp-cur">0:00</span><input type="range" id="mp-seek" min="0" max="1000" value="0"><span id="mp-dur">0:00</span></div>
            <div class="mp-vol"><i class="fa-solid fa-volume-low"></i><input type="range" id="music-vol" min="0" max="100" value="45"><i class="fa-solid fa-volume-high"></i></div>
            <div class="mp-hint">Mahnılar Audius-dan canlı axınla gəlir — heç nə endirilmir</div>
        </div>
    </div>

    <aside id="tasks-drawer" aria-label="Tapşırıqlar">
        <header>
            <div style="display:flex;justify-content:space-between;align-items:center">
                <div style="font-size:16px;font-weight:700;color:#0f172a"><span id="d-title">Cari işlər</span> <span id="t-agent-name" style="font-weight:500;color:#6366f1"></span></div>
                <button type="button" id="t-close" style="color:#94a3b8;font-size:20px">&times;</button>
            </div>
            <div class="d-tabs">
                <button type="button" data-tab="live" class="on"><i class="fa-solid fa-bolt"></i> Cari işlər</button>
                <button type="button" data-tab="tasks"><i class="fa-solid fa-list-check"></i> Tapşırıqlar</button>
            </div>
            <div id="live-controls">
                <div class="t-stats" id="l-stats"></div>
                <div class="l-filters">
                    <select id="l-dept"><option value=""></option></select>
                    <select id="l-company"><option value=""></option></select>
                </div>
                <div class="l-status" id="l-status">
                    <button type="button" data-st="" class="on">Hamısı</button>
                    <button type="button" data-st="busy">🟠 İşləyir</button>
                    <button type="button" data-st="queued">🔵 Növbədə</button>
                    <button type="button" data-st="learn">📚 Öyrənir</button>
                    <button type="button" data-st="break">☕ Fasilədə</button>
                </div>
            </div>
            <div id="tasks-controls" style="display:none">
                <div class="t-stats" id="t-stats"></div>
                <div class="t-chips" id="t-chips"></div>
                <div class="t-filters">
                    <input id="t-q" placeholder="Axtar...">
                    <select id="t-status"><option value="">Bütün statuslar</option></select>
                    <select id="t-company"><option value="">Bütün şirkətlər</option></select>
                </div>
            </div>
        </header>
        <div id="live-list" style="flex:1;overflow-y:auto;padding:12px 14px 20px"></div>
        <div id="tasks-list" style="display:none"></div>
    </aside>
</div>

<script type="importmap">
{ "imports": {
    "three": "https://cdn.jsdelivr.net/npm/three@0.160.0/build/three.module.js",
    "three/addons/": "https://cdn.jsdelivr.net/npm/three@0.160.0/examples/jsm/"
} }
</script>
<script type="module">
import * as THREE from 'three';
import { OrbitControls } from 'three/addons/controls/OrbitControls.js';
import { CSS2DRenderer, CSS2DObject } from 'three/addons/renderers/CSS2DRenderer.js';

const DEPTS = @json($departments);
const CLIENTS = @json($clients);   // şirkət → layihələr
const ALIASES = @json($aliases);   // əsas layihə → köhnə adlar
const CSRF = document.querySelector('meta[name="csrf-token"]').content;
const ZONES = {
    rehberlik: { x: 0,   z: -10,  cols: 3, floor: 0x3b2f1e, glass: true },
    destek:    { x: -16, z: 1.5,  cols: 3, floor: 0x12324a },
    mehsul:    { x: 0,   z: 1.5,  cols: 3, floor: 0x0f3b2e },
    marketinq: { x: 15,  z: 1.5,  cols: 2, floor: 0x3a1631 },
    texniki:   { x: 15,  z: -10,  cols: 2, floor: 0x2a2147 },
};
const SX = 4.3, SZ = 4.2;
const CORRIDOR_Z = 9.6;

const wrap = document.getElementById('office-wrap');
const box = document.getElementById('office-canvas');
const panel = document.getElementById('agent-panel');

// ───────────────────────── Səhnə ─────────────────────────
const scene = new THREE.Scene();
scene.background = new THREE.Color(0x070d1a);
scene.fog = new THREE.Fog(0x070d1a, 55, 110);
const camera = new THREE.PerspectiveCamera(42, 1, 0.1, 220);
camera.position.set(0, 38, 50);
const renderer = new THREE.WebGLRenderer({ antialias: true });
renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
renderer.shadowMap.enabled = true;
renderer.shadowMap.type = THREE.PCFSoftShadowMap;
box.appendChild(renderer.domElement);
const labels = new CSS2DRenderer();
Object.assign(labels.domElement.style, { position: 'absolute', inset: '0', pointerEvents: 'none' });
box.appendChild(labels.domElement);
const controls = new OrbitControls(camera, renderer.domElement);
controls.target.set(0, 0, 1);
controls.enableDamping = true;
controls.maxPolarAngle = Math.PI / 2.15;
controls.minDistance = 8; controls.maxDistance = 75;
controls.screenSpacePanning = false;            // döşəmə üzrə sürüşmə
controls.listenToKeyEvents(window); controls.keyPanSpeed = 25;   // ox düymələri ilə də sürüşdür
const PAN_LIM = { x: 30, z: 18 };
controls.addEventListener('change', () => {     // ofisdən kənara çıxmasın
    const t = controls.target, cx = THREE.MathUtils.clamp(t.x, -PAN_LIM.x, PAN_LIM.x), cz = THREE.MathUtils.clamp(t.z, -PAN_LIM.z, PAN_LIM.z);
    if (cx !== t.x || cz !== t.z || t.y !== 0) { const dx = cx - t.x, dz = cz - t.z; t.set(cx, 0, cz); camera.position.x += dx; camera.position.z += dz; }
});

scene.add(new THREE.HemisphereLight(0xbfd7ff, 0x1a1a2e, 0.85));
const sun = new THREE.DirectionalLight(0xffffff, 1.0);
sun.position.set(14, 30, 16); sun.castShadow = true; sun.shadow.mapSize.set(2048, 2048);
Object.assign(sun.shadow.camera, { left: -36, right: 36, top: 30, bottom: -30 });
scene.add(sun);

const mat = (c, o = {}) => new THREE.MeshStandardMaterial({ color: c, roughness: 0.75, ...o });
const glow = (c, i = 1) => new THREE.MeshStandardMaterial({ color: c, emissive: new THREE.Color(c), emissiveIntensity: i });
const add = (geo, m, x, y, z, parent = scene) => { const o = new THREE.Mesh(geo, m); o.position.set(x, y, z); o.castShadow = true; o.receiveShadow = true; parent.add(o); return o; };

// döşəmə, divarlar
const W = 70, D = 42;
const floor = new THREE.Mesh(new THREE.PlaneGeometry(W, D), mat(0x1e293b));
floor.rotation.x = -Math.PI / 2; floor.receiveShadow = true; scene.add(floor);
const grid = new THREE.GridHelper(W, 35, 0x334155, 0x223047); grid.position.y = 0.01; scene.add(grid);
const wallMat = mat(0x22304a);
[[0, 2, -D / 2, W, 4, 0.3], [-W / 2, 2, 0, 0.3, 4, D], [W / 2, 2, 0, 0.3, 4, D]].forEach(([x, y, z, w, h, d]) => add(new THREE.BoxGeometry(w, h, d), wallMat, x, y, z));

function addLabel(html, x, y, z, cls = 'dept-label') {
    const el = document.createElement('div'); el.className = cls; el.innerHTML = html;
    const o = new CSS2DObject(el); o.position.set(x, y, z); scene.add(o); return o;
}
addLabel('🎄 Yeni iliniz mübarək — 2027! 🎄', 0, 4.9, -D / 2 + 0.3, 'ny-sign');

// ───────────────────────── Yeni il bəzəyi ─────────────────────────
const blinkers = [];   // {mesh, phase, speed}
// girlyand — arxa və yan divarlar
const bulbGeo = new THREE.SphereGeometry(0.13, 10, 8);
function garland(x1, z1, x2, z2, n) {
    for (let i = 0; i <= n; i++) {
        const t = i / n;
        const m = new THREE.Mesh(bulbGeo, glow(0xffffff, 1.4));
        m.position.set(x1 + (x2 - x1) * t, 3.55 - Math.sin(t * Math.PI * (n / 4)) ** 2 * 0.35, z1 + (z2 - z1) * t);
        scene.add(m); blinkers.push({ mesh: m, phase: i * 0.7, hue: (i % 5) / 5 });
    }
}
garland(-W / 2 + 0.5, -D / 2 + 0.4, W / 2 - 0.5, -D / 2 + 0.4, 70);
garland(-W / 2 + 0.4, -D / 2 + 0.5, -W / 2 + 0.4, D / 2 - 0.5, 40);
garland(W / 2 - 0.4, -D / 2 + 0.5, W / 2 - 0.4, D / 2 - 0.5, 40);

// yolka
const TREE = { x: 0, z: 13.2 };
(function tree() {
    const g = new THREE.Group(); g.position.set(TREE.x, 0, TREE.z); scene.add(g);
    add(new THREE.CylinderGeometry(0.35, 0.45, 0.9, 12), mat(0x5b3a1e), 0, 0.45, 0, g);
    const green = mat(0x14532d, { roughness: 0.9 });
    [[2.6, 2.4, 1.9], [2.0, 2.1, 3.3], [1.4, 1.8, 4.5], [0.8, 1.3, 5.5]].forEach(([r, h, y]) => add(new THREE.ConeGeometry(r, h, 16), green, 0, y, 0, g));
    const star = add(new THREE.OctahedronGeometry(0.42), glow(0xfacc15, 2.2), 0, 6.45, 0, g);
    blinkers.push({ mesh: star, phase: 0, star: true });
    const cols = [0xef4444, 0xfacc15, 0x38bdf8, 0xf472b6, 0xa78bfa, 0x22c55e];
    for (let i = 0; i < 46; i++) {
        const lvl = Math.random(); const y = 1.2 + lvl * 4.6; const r = (1 - lvl) * 2.35 + 0.25;
        const a = Math.random() * Math.PI * 2;
        const m = add(new THREE.SphereGeometry(0.14, 10, 8), glow(cols[i % cols.length], 1.2), Math.cos(a) * r, y, Math.sin(a) * r, g);
        blinkers.push({ mesh: m, phase: Math.random() * 6, ornament: true });
    }
    // hədiyyələr
    [[1.6, 0.9, 0xdc2626], [-1.5, 1.1, 0x2563eb], [0.4, -1.8, 0x16a34a], [-0.9, -1.5, 0xa21caf], [1.9, -0.8, 0xd97706]].forEach(([x, z, c], i) => {
        const s = 0.55 + (i % 3) * 0.15;
        const b = add(new THREE.BoxGeometry(s, s, s), mat(c, { roughness: 0.5 }), x, s / 2, z, g);
        add(new THREE.BoxGeometry(s + 0.02, s + 0.02, 0.1), mat(0xfde68a), 0, 0, 0, b);
        add(new THREE.BoxGeometry(0.1, s + 0.02, s + 0.02), mat(0xfde68a), 0, 0, 0, b);
    });
})();

// ───────────────────────── Rəhbərlik divarı: şirkət adı, gerb, möhür, sənədlər ─────────────────────────
function canvasTex(w, h, draw) {
    const c = document.createElement('canvas'); c.width = w; c.height = h;
    draw(c.getContext('2d'), w, h);
    const t = new THREE.CanvasTexture(c); t.colorSpace = THREE.SRGBColorSpace; t.anisotropy = 4; return t;
}
function plane(tex, w, h, x, y, z, parent) {
    const m = new THREE.Mesh(new THREE.PlaneGeometry(w, h), new THREE.MeshStandardMaterial({ map: tex, roughness: 0.6 }));
    m.position.set(x, y, z); parent.add(m); return m;
}
function frame(w, h, x, y, z, parent, color = 0xb8860b) {
    const g = new THREE.Group(); g.position.set(x, y, z); parent.add(g);
    const fm = mat(color, { metalness: 0.6, roughness: 0.35 }), t = 0.07;
    [[0, h / 2, w + t, t], [0, -h / 2, w + t, t], [-w / 2, 0, t, h], [w / 2, 0, t, h]].forEach(([fx, fy, fw, fh]) => add(new THREE.BoxGeometry(fw, fh, 0.06), fm, fx, fy, 0, g));
    return g;
}
const WALL_Z = -17.2;
(function leaderWall() {
    const g = new THREE.Group(); g.position.set(-1.7, 0, WALL_Z); scene.add(g);
    add(new THREE.BoxGeometry(17, 3.9, 0.25), mat(0x3b2412, { roughness: 0.55 }), 0, 1.95, 0, g);          // qoz paneli
    add(new THREE.BoxGeometry(17.2, 0.12, 0.32), mat(0xb8860b, { metalness: .6, roughness: .3 }), 0, 3.95, 0, g);
    add(new THREE.BoxGeometry(17.2, 0.12, 0.32), mat(0xb8860b, { metalness: .6, roughness: .3 }), 0, 0.06, 0, g);
    const front = 0.14;

    // şirkət adı lövhəsi
    const nameTex = canvasTex(1400, 260, (c, w, h) => {
        const gr = c.createLinearGradient(0, 0, w, 0); gr.addColorStop(0, '#7a5a16'); gr.addColorStop(.5, '#e9c46a'); gr.addColorStop(1, '#7a5a16');
        c.fillStyle = '#14100a'; c.fillRect(0, 0, w, h);
        c.strokeStyle = gr; c.lineWidth = 8; c.strokeRect(10, 10, w - 20, h - 20);
        c.fillStyle = gr; c.textAlign = 'center'; c.textBaseline = 'middle';
        c.font = '800 112px Montserrat, Arial, sans-serif'; c.fillText('RS-CODE MMC', w / 2, h / 2 - 28);
        c.font = '600 40px Montserrat, Arial, sans-serif'; c.fillText('Biznesiniz üçün rəqəmsal həllər', w / 2, h / 2 + 62);
    });
    plane(nameTex, 5.4, 1.0, 0, 3.25, front, g);

    // Azərbaycan Respublikasının Dövlət gerbi (rəsmi təsvir: /images/office/gerb.png)
    const gerbTex = new THREE.TextureLoader().load('{{ asset('images/office/gerb.png') }}'); gerbTex.colorSpace = THREE.SRGBColorSpace; gerbTex.anisotropy = 8;
    const gerb = new THREE.Mesh(new THREE.PlaneGeometry(1.5, 1.5 * 512 / 465), new THREE.MeshStandardMaterial({ map: gerbTex, transparent: true, alphaTest: 0.05, roughness: 0.5 }));
    gerb.position.set(-6.2, 2.0, front); g.add(gerb);

    // şirkət möhürü (loqo)
    const sealTex = canvasTex(600, 600, (c, w, h) => {
        const cx = w / 2, cy = h / 2;
        c.fillStyle = '#0B3B2E'; c.beginPath(); c.arc(cx, cy, 290, 0, Math.PI * 2); c.fill();
        c.strokeStyle = '#D9E4DF'; c.lineWidth = 10; c.beginPath(); c.arc(cx, cy, 262, 0, Math.PI * 2); c.stroke();
        c.lineWidth = 4; c.beginPath(); c.arc(cx, cy, 196, 0, Math.PI * 2); c.stroke();
        c.fillStyle = '#fff'; c.font = '800 150px Montserrat, Arial, sans-serif'; c.textAlign = 'center'; c.textBaseline = 'middle'; c.fillText('RS', cx, cy - 18);
        c.fillStyle = '#34D399'; c.fillRect(cx - 70, cy + 52, 140, 7);
        c.fillStyle = '#D9E4DF'; c.font = '600 40px Montserrat, Arial, sans-serif'; c.fillText('C O D E', cx, cy + 105);
        c.font = '700 30px Montserrat, Arial, sans-serif';
        const txt = 'RS CODE · SOFTWARE DEVELOPMENT · WEB · MOBILE · POS · LMS · CRM · ';
        for (let i = 0; i < txt.length; i++) { const a = -Math.PI / 2 + (i / txt.length) * Math.PI * 2; c.save(); c.translate(cx + Math.cos(a) * 228, cy + Math.sin(a) * 228); c.rotate(a + Math.PI / 2); c.fillText(txt[i], 0, 0); c.restore(); }
    });
    const seal = new THREE.Mesh(new THREE.CircleGeometry(0.8, 64), new THREE.MeshStandardMaterial({ map: sealTex, roughness: 0.5 }));
    seal.position.set(6.2, 2.0, front); g.add(seal);

    // çərçivəli şirkət sənədləri
    const docs = [
        ['Dövlət qeydiyyatı', 'haqqında şəhadətnamə'],
        ['Vergi ödəyicisinin', 'uçota alınması'],
        ['Proqram təminatı', 'sahəsində fəaliyyət'],
        ['Tərəfdaşlıq', 'sertifikatı'],
    ];
    docs.forEach(([t1, t2], i) => {
        const tex = canvasTex(420, 560, (c, w, h) => {
            c.fillStyle = '#fbf8ef'; c.fillRect(0, 0, w, h);
            c.strokeStyle = '#b8860b'; c.lineWidth = 6; c.strokeRect(18, 18, w - 36, h - 36);
            c.lineWidth = 2; c.strokeRect(30, 30, w - 60, h - 60);
            c.fillStyle = '#0B3B2E'; c.textAlign = 'center';
            c.font = '700 26px Montserrat, Arial, sans-serif'; c.fillText('RS-CODE MMC', w / 2, 90);
            c.fillStyle = '#7a5a16'; c.font = '700 30px Georgia, serif'; c.fillText(t1, w / 2, 190); c.fillText(t2, w / 2, 232);
            c.fillStyle = '#9ca3af'; for (let k = 0; k < 6; k++) c.fillRect(70, 290 + k * 26, w - 140, 6);
            c.fillStyle = '#0B3B2E'; c.beginPath(); c.arc(w - 110, h - 110, 46, 0, Math.PI * 2); c.fill();
            c.fillStyle = '#fff'; c.font = '800 34px Montserrat, Arial'; c.fillText('RS', w - 110, h - 98);
        });
        const x = -2.25 + i * 1.5, y = 1.75;   // 4 sənəd ortada bir sırada
        plane(tex, 1.0, 1.33, x, y, front + 0.02, g);
        frame(1.0, 1.33, x, y, front + 0.03, g);
    });
})();

// ───────────────────────── Bayraqlar (Founder kabinetinin arxasında) ─────────────────────────
function flagTexture(draw) {
    const c = document.createElement('canvas'); c.width = 600; c.height = 300;
    draw(c.getContext('2d'), c.width, c.height);
    const tx = new THREE.CanvasTexture(c); tx.colorSpace = THREE.SRGBColorSpace; tx.anisotropy = 4; return tx;
}
function star8(ctx, cx, cy, R, r) {
    ctx.beginPath();
    for (let i = 0; i < 16; i++) { const a = -Math.PI / 2 + i * Math.PI / 8; const rr = i % 2 ? r : R; ctx.lineTo(cx + Math.cos(a) * rr, cy + Math.sin(a) * rr); }
    ctx.closePath(); ctx.fill();
}
const AZ_FLAG = flagTexture((ctx, w, h) => {
    ctx.fillStyle = '#00B5E2'; ctx.fillRect(0, 0, w, h / 3);
    ctx.fillStyle = '#EF3340'; ctx.fillRect(0, h / 3, w, h / 3);
    ctx.fillStyle = '#509E2F'; ctx.fillRect(0, 2 * h / 3, w, h / 3);
    const cx = w / 2 - 14, cy = h / 2;
    ctx.fillStyle = '#fff'; ctx.beginPath(); ctx.arc(cx, cy, 45, 0, Math.PI * 2); ctx.fill();
    ctx.fillStyle = '#EF3340'; ctx.beginPath(); ctx.arc(cx + 11, cy, 37, 0, Math.PI * 2); ctx.fill();
    ctx.fillStyle = '#fff'; star8(ctx, cx + 52, cy, 22, 10);
});
const RS_FLAG = flagTexture((ctx, w, h) => {
    const g = ctx.createLinearGradient(0, 0, w, h); g.addColorStop(0, '#0F4A3A'); g.addColorStop(1, '#06231B');
    ctx.fillStyle = g; ctx.fillRect(0, 0, w, h);
    ctx.strokeStyle = '#D9E4DF'; ctx.lineWidth = 6; ctx.beginPath(); ctx.arc(150, h / 2, 105, 0, Math.PI * 2); ctx.stroke();
    ctx.lineWidth = 2; ctx.beginPath(); ctx.arc(150, h / 2, 88, 0, Math.PI * 2); ctx.stroke();
    ctx.fillStyle = '#fff'; ctx.font = '800 78px Montserrat, Arial, sans-serif'; ctx.textAlign = 'center'; ctx.textBaseline = 'middle';
    ctx.fillText('RS', 150, h / 2 - 8);
    ctx.fillStyle = '#34D399'; ctx.fillRect(110, h / 2 + 32, 80, 5);
    ctx.fillStyle = '#fff'; ctx.textAlign = 'left'; ctx.font = '800 72px Montserrat, Arial, sans-serif'; ctx.fillText('RS Code', 290, h / 2 - 22);
    ctx.fillStyle = '#A7F3D0'; ctx.font = '600 26px Montserrat, Arial, sans-serif'; ctx.fillText('Rəqəmsal həllər', 292, h / 2 + 38);
});
const flags = [];
// Otaq bayrağı: bayrağın eni (hoist) dirəyə tikilib — dirək boyunca şaquli bərkidilib; uzunluğu (fly) ağırlıqla
// aşağı sallanır, zolaqlar dirəkdən çəp aşağı axır, yumşaq qırışlar; sərbəst kənar, üst və alt kənarda qızılı saçaq
function fringedTexture(tex) {
    const src = tex.image, L = src.width, H = src.height, F = Math.round(H * 0.08);
    const c = document.createElement('canvas'); c.width = L + F; c.height = H + 2 * F;
    const x = c.getContext('2d');
    x.drawImage(src, 0, F);
    const tassels = (x0, y0, w, h, horiz) => {
        const g = horiz ? x.createLinearGradient(0, y0, 0, y0 + h) : x.createLinearGradient(x0, 0, x0 + w, 0);
        g.addColorStop(0, '#f6dc7a'); g.addColorStop(1, '#a87b16');
        for (let k = 0; horiz ? k < w : k < h; k += 5) { x.fillStyle = (k / 5) % 2 ? '#e2bb4c' : '#b48a1e'; horiz ? x.fillRect(x0 + k, y0, 3, h) : x.fillRect(x0, y0 + k, w, 3); }
        x.fillStyle = g; horiz ? x.fillRect(x0, y0 + (y0 < F ? h * 0.7 : 0), w, h * 0.3) : x.fillRect(x0, y0, w * 0.3, h);
    };
    tassels(0, 0, L, F, true);            // üst kənar
    tassels(0, H + F, L, F, true);        // alt kənar
    tassels(L, 0, F, H + 2 * F, false);   // sərbəst (fly) kənar
    const t = new THREE.CanvasTexture(c); t.colorSpace = THREE.SRGBColorSpace; t.anisotropy = 8;
    t.userData = { aspect: (L + F) / (H + 2 * F) }; return t;
}
function makeFlag(tex, x, z) {
    const g = new THREE.Group(); g.position.set(x, 0, z); scene.add(g);
    const gold = mat(0xd4a52c, { metalness: .9, roughness: .25 });
    add(new THREE.CylinderGeometry(0.4, 0.46, 0.05, 64), gold, 0, 0.025, 0, g);                          // ağır dairəvi oturacaq
    add(new THREE.CylinderGeometry(0.08, 0.26, 0.16, 48), gold, 0, 0.13, 0, g);
    add(new THREE.CylinderGeometry(0.032, 0.032, FLAG_POLE, 32), gold, 0, FLAG_POLE / 2 + 0.2, 0, g);    // dirək
    add(new THREE.SphereGeometry(0.065, 24, 16), gold, 0, FLAG_POLE + 0.25, 0, g);
    const cres = new THREE.Mesh(new THREE.TorusGeometry(0.1, 0.018, 12, 32, Math.PI * 1.4), gold);       // aypara başlıq
    cres.position.set(0, FLAG_POLE + 0.42, 0); cres.rotation.z = Math.PI * 0.8; g.add(cres);
    add(new THREE.SphereGeometry(0.024, 12, 8), gold, 0.035, FLAG_POLE + 0.43, 0, g);
    // Bayraq parçası: real fotodan kəsilmiş təsvir (dirəyə tikili, yuxarıda dar, aşağıda geniş sallanan forma)
    const img = new THREE.TextureLoader().load(tex); img.colorSpace = THREE.SRGBColorSpace; img.anisotropy = 8;
    const PW = FLAG_LEN * 294 / 1054;
    const geo = new THREE.PlaneGeometry(PW, FLAG_LEN, 24, 1);
    const pos = geo.attributes.position;
    for (let k = 0; k < pos.count; k++) pos.setZ(k, Math.sin((pos.getX(k) / PW + 0.5) * Math.PI) * 0.07);   // yüngül qabarıq parça
    geo.computeVertexNormals();
    const cloth = new THREE.Mesh(geo, new THREE.MeshStandardMaterial({ map: img, transparent: true, alphaTest: 0.35, side: THREE.DoubleSide, roughness: 0.75 }));
    cloth.position.set(PW * (0.5 - 0.44), FLAG_POLE + 0.16 - FLAG_LEN / 2, 0.035); cloth.castShadow = true; g.add(cloth);
}
const FLAG_POLE = 3.8, FLAG_LEN = 3.0, FLAG_H = 0.9, FLAG_VIS = 0.8;   // FLAG_VIS: sallanan hissənin görünən eni                 // FLAG_H: bayrağın eni (dirək boyunca)
makeFlag('{{ asset('images/office/flag-az.png') }}', -10.6, -16.4);
makeFlag('{{ asset('images/office/flag-rs.png') }}', 7.2, -16.4);
function waveFlags(t) {
    // Rəsmi tədbir bayrağı (foto nümunəsi kimi): eni dirəyə şaquli tikili; üst kənar dirəyin başından çəp aşağı-sağa,
    // alt kənar dirəyə yaxın düşür — yuxarıda dar, aşağıda geniş hamar səth, zolaqlar çəp; külək yoxdur
    flags.forEach(f => {
        const p = f.geo.attributes.position.array;
        for (let i = 0; i < p.length; i += 3) {
            const u = f.base[i], v = -f.base[i + 1];                                        // u: tikişdən fly-a, v: eni (0 üst kənar, 1 alt kənar)
            const g = 1 - Math.exp(-3.2 * u);                                                // tikişdən uzaqlaşdıqca açılır
            p[i] = 0.035 + (1 - v) * FLAG_VIS * g;
            p[i + 1] = -v * FLAG_H * (1 - 0.55 * g) - u * f.Lf * 1.35;
            p[i + 2] = Math.sin((1 - v) * Math.PI) * 0.12 * g + Math.sin(t * 0.4 + f.phase) * 0.003 * u;   // hamar qabarıq (konusvari) səth
        }
        f.geo.attributes.position.needsUpdate = true; f.geo.computeVertexNormals();
    });
}

const treeFlash = new THREE.PointLight(0xffffff, 0, 9); treeFlash.position.set(TREE.x, 2.2, TREE.z + 4.5); scene.add(treeFlash);

// qar
const SNOW_N = 1600;
const snowGeo = new THREE.BufferGeometry();
const snowPos = new Float32Array(SNOW_N * 3);
for (let i = 0; i < SNOW_N; i++) { snowPos[i * 3] = (Math.random() - .5) * W; snowPos[i * 3 + 1] = Math.random() * 16; snowPos[i * 3 + 2] = (Math.random() - .5) * D; }
snowGeo.setAttribute('position', new THREE.BufferAttribute(snowPos, 3));
const snow = new THREE.Points(snowGeo, new THREE.PointsMaterial({ color: 0xffffff, size: 0.13, transparent: true, opacity: 0.85, depthWrite: false }));
scene.add(snow);

// ───────────────────────── İstirahət zonası ─────────────────────────
const lounge = new THREE.Mesh(new THREE.PlaneGeometry(W - 4, 9), mat(0x1c2a3f, { roughness: 0.95 }));
lounge.rotation.x = -Math.PI / 2; lounge.position.set(0, 0.015, 15.6); lounge.receiveShadow = true; scene.add(lounge);
addLabel('İstirahət zonası', 0, 0.05, 20.2);

const FOOS = { x: -10, z: 15 };
const foos = (() => {
    const g = new THREE.Group(); g.position.set(FOOS.x, 0, FOOS.z); scene.add(g);
    add(new THREE.BoxGeometry(2.6, 0.5, 1.5), mat(0x7c2d12), 0, 0.85, 0, g);
    add(new THREE.BoxGeometry(2.4, 0.04, 1.3), mat(0x15803d), 0, 1.11, 0, g);
    [[-1.1, -0.6], [1.1, -0.6], [-1.1, 0.6], [1.1, 0.6]].forEach(([x, z]) => add(new THREE.BoxGeometry(0.12, 0.6, 0.12), mat(0x431407), x, 0.3, z, g));
    const rods = [];
    [-0.8, -0.27, 0.27, 0.8].forEach((x, i) => {
        const r = add(new THREE.CylinderGeometry(0.03, 0.03, 2.1, 8), mat(0xd1d5db, { metalness: .8, roughness: .3 }), x, 1.25, 0, g);
        r.rotation.x = Math.PI / 2;
        for (let k = -1; k <= 1; k++) add(new THREE.BoxGeometry(0.1, 0.28, 0.08), mat(i % 2 ? 0xdc2626 : 0x2563eb), 0, k * 0.4, 0, r);
        rods.push(r);
    });
    const ball = add(new THREE.SphereGeometry(0.06, 10, 8), mat(0xffffff), 0, 1.17, 0, g);
    return { rods, ball };
})();

const PS = { x: 10, z: 15.2 };
const ps = (() => {
    const g = new THREE.Group(); g.position.set(PS.x, 0, PS.z); scene.add(g);
    add(new THREE.BoxGeometry(2.4, 0.5, 0.5), mat(0x1f2937), 0, 0.25, -2.1, g);              // TV stendi
    add(new THREE.BoxGeometry(2.6, 1.5, 0.08), mat(0x0b0f19), 0, 1.35, -2.15, g);             // TV
    const screen = new THREE.Mesh(new THREE.PlaneGeometry(2.45, 1.35), new THREE.MeshStandardMaterial({ color: 0x050a14, emissive: new THREE.Color(0x3b82f6), emissiveIntensity: 0.05 }));
    screen.position.set(0, 1.35, -2.1); g.add(screen);
    add(new THREE.BoxGeometry(0.5, 0.08, 0.35), mat(0xf8fafc), 0.8, 0.54, -2.05, g);         // konsol
    const sofa = mat(0x4c1d95, { roughness: 0.9 });
    add(new THREE.BoxGeometry(2.8, 0.45, 1.0), sofa, 0, 0.32, 0.1, g);
    add(new THREE.BoxGeometry(2.8, 0.8, 0.25), sofa, 0, 0.75, 0.55, g);
    add(new THREE.BoxGeometry(0.25, 0.6, 1.0), sofa, -1.4, 0.55, 0.1, g);
    add(new THREE.BoxGeometry(0.25, 0.6, 1.0), sofa, 1.4, 0.55, 0.1, g);
    const light = new THREE.PointLight(0x3b82f6, 0, 5); light.position.set(0, 1.4, -1.4); g.add(light);
    return { screen, light };
})();

const BAR = { x: -24, z: 15 };
const bar = (() => {
    const g = new THREE.Group(); g.position.set(BAR.x, 0, BAR.z); scene.add(g);
    add(new THREE.BoxGeometry(3.4, 1.05, 0.9), mat(0x78350f, { roughness: 0.5 }), 0, 0.53, 0.6, g);
    add(new THREE.BoxGeometry(3.6, 0.08, 1.05), mat(0xe7e5e4), 0, 1.09, 0.6, g);
    add(new THREE.BoxGeometry(0.6, 0.75, 0.5), mat(0x111827, { metalness: .5 }), -1.0, 1.5, 0.75, g);   // qəhvə aparatı
    add(new THREE.SphereGeometry(0.05, 8, 6), glow(0xef4444, 2), -1.0, 1.7, 0.49, g);
    add(new THREE.CylinderGeometry(0.22, 0.25, 0.55, 14), mat(0xb91c1c, { metalness: .4 }), 0.2, 1.4, 0.8, g);   // samovar/çaydan
    for (let i = 0; i < 4; i++) add(new THREE.CylinderGeometry(0.07, 0.06, 0.14, 10), mat(0xffffff), 0.8 + i * 0.22, 1.2, 0.5, g);
    addLabel('☕ Qəhvə · Çay', BAR.x, 2.3, BAR.z + 0.6);
    return g;
})();

const POOL = { x: 21, z: 15 };
const pool = (() => {
    const g = new THREE.Group(); g.position.set(POOL.x, 0, POOL.z); scene.add(g);
    add(new THREE.BoxGeometry(3.4, 0.3, 1.9), mat(0x5b3a1e, { roughness: 0.45 }), 0, 0.85, 0, g);          // çərçivə
    add(new THREE.BoxGeometry(3.0, 0.06, 1.5), mat(0x0f766e, { roughness: 0.95 }), 0, 1.01, 0, g);         // mahud
    [[-1.4, -0.75], [1.4, -0.75], [-1.4, 0.75], [1.4, 0.75]].forEach(([x, z]) => add(new THREE.BoxGeometry(0.2, 0.75, 0.2), mat(0x3f2a14), x, 0.38, z, g));
    [[-1.5, -0.75], [0, -0.8], [1.5, -0.75], [-1.5, 0.75], [0, 0.8], [1.5, 0.75]].forEach(([x, z]) => add(new THREE.CylinderGeometry(0.09, 0.09, 0.05, 12), mat(0x020617), x, 1.04, z, g));
    const cols = [0xffffff, 0xfacc15, 0x2563eb, 0xdc2626, 0x7c3aed, 0xf97316, 0x16a34a, 0x111827];
    const balls = cols.map((c, i) => {
        const b = add(new THREE.SphereGeometry(0.075, 12, 10), mat(c, { roughness: 0.25 }), -0.2 + (i % 4) * 0.17, 1.12, -0.25 + Math.floor(i / 4) * 0.2, g);
        b.userData = { home: b.position.clone(), ph: i * 1.3, r: 0.25 + (i % 3) * 0.18 };
        return b;
    });
    add(new THREE.BoxGeometry(1.2, 0.05, 0.35), glow(0xfef3c7, 0.8), 0, 2.9, 0, g);                         // üstündəki lampa
    const light = new THREE.PointLight(0xfff1c1, 0, 4); light.position.set(0, 2.6, 0); g.add(light);
    return { balls, light };
})();

// fəaliyyət yerləri
const SPOTS = {
    pool:   { label: '🎱 Bilyard oynayır', walk: 'Bilyard oynamağa gedir', stand: true, list: [
        { x: POOL.x - 2.2, z: POOL.z, ry: Math.PI / 2 }, { x: POOL.x + 2.2, z: POOL.z, ry: -Math.PI / 2 }] },
    foos:   { label: '⚽ Stolüstü futbol', walk: 'Stolüstü futbola gedir', stand: true, list: [
        { x: FOOS.x - 0.6, z: FOOS.z - 1.15, ry: 0 }, { x: FOOS.x + 0.6, z: FOOS.z + 1.15, ry: Math.PI },
        { x: FOOS.x + 0.6, z: FOOS.z - 1.15, ry: 0 }, { x: FOOS.x - 0.6, z: FOOS.z + 1.15, ry: Math.PI }] },
    ps:     { label: '🎮 PlayStation oynayır', walk: 'PlayStation oynamağa gedir', stand: false, list: [
        { x: PS.x - 0.65, z: PS.z + 0.05, ry: Math.PI }, { x: PS.x + 0.65, z: PS.z + 0.05, ry: Math.PI }] },
    coffee: { label: '☕ Qəhvə-çay içir', walk: 'Qəhvə-çaya gedir', stand: true, list: [
        { x: BAR.x - 0.7, z: BAR.z - 0.35, ry: 0 }, { x: BAR.x + 0.7, z: BAR.z - 0.35, ry: 0 }, { x: BAR.x + 1.9, z: BAR.z + 0.6, ry: -Math.PI / 2 }] },
    tree:   { label: '📸 Yolkanın yanında şəkil çəkdirir', walk: 'Yolkanın yanında şəkil çəkdirməyə gedir', stand: true, list: [
        { x: TREE.x - 3.2, z: TREE.z + 0.4, ry: Math.PI / 2 }, { x: TREE.x + 3.2, z: TREE.z + 0.4, ry: -Math.PI / 2 }, { x: TREE.x, z: TREE.z + 3.3, ry: Math.PI }] },
};
Object.values(SPOTS).forEach(s => s.list.forEach(p => (p.taken = null)));

// ───────────────────────── Masa, kompüter, agent ─────────────────────────
const skin = mat(0xf1c6a0, { roughness: 0.6 });
const metal = mat(0x2b2f36, { metalness: 0.6, roughness: 0.4 });
function makeDesk(founder) {
    const g = new THREE.Group();
    const w = founder ? 3.0 : 2.2, dd = founder ? 1.4 : 1.1;
    add(new THREE.BoxGeometry(w, 0.12, dd), mat(founder ? 0x3f2a14 : 0x8b6b4a, { roughness: 0.45 }), 0, 0.78, 0, g);
    if (founder) add(new THREE.BoxGeometry(w, 0.72, 0.08), mat(0x3f2a14), 0, 0.4, dd / 2 - 0.05, g);
    [[-w / 2 + .1, -dd / 2 + .1], [w / 2 - .1, -dd / 2 + .1], [-w / 2 + .1, dd / 2 - .1], [w / 2 - .1, dd / 2 - .1]].forEach(([x, z]) => add(new THREE.BoxGeometry(0.07, 0.78, 0.07), metal, x, 0.39, z, g));
    return g;
}
function makeComputer(color) {
    const g = new THREE.Group();
    add(new THREE.BoxGeometry(0.08, 0.32, 0.08), metal, 0, 1.0, 0, g);
    add(new THREE.BoxGeometry(1.15, 0.7, 0.06), metal, 0, 1.45, 0, g);
    const screenMat = new THREE.MeshStandardMaterial({ color: 0x0f172a, emissive: new THREE.Color(color), emissiveIntensity: 0.15 });
    const screen = new THREE.Mesh(new THREE.PlaneGeometry(1.05, 0.6), screenMat); screen.position.set(0, 1.45, 0.035); g.add(screen);
    add(new THREE.BoxGeometry(0.75, 0.03, 0.25), mat(0x374151), 0, 0.86, 0.38, g);
    const light = new THREE.PointLight(new THREE.Color(color), 0, 2.5); light.position.set(0, 1.45, 0.5); g.add(light);
    return { group: g, screenMat, light };
}
function makeChair(founder) {
    const g = new THREE.Group(); const c = mat(founder ? 0x3b0d0d : 0x111827);
    add(new THREE.BoxGeometry(0.75, 0.1, 0.7), c, 0, 0.55, 0, g);
    add(new THREE.BoxGeometry(0.75, founder ? 1.2 : 0.85, 0.1), c, 0, founder ? 1.15 : 1.0, -0.38, g);
    add(new THREE.CylinderGeometry(0.05, 0.05, 0.5), metal, 0, 0.27, 0, g);
    return g;
}
function makePerson(color, founder) {
    const g = new THREE.Group();
    const body = add(new THREE.CapsuleGeometry(0.32, 0.55, 6, 14), mat(founder ? 0x111827 : color, { roughness: 0.55 }), 0, 1.15, 0, g);
    if (founder) add(new THREE.BoxGeometry(0.12, 0.42, 0.05), mat(0xfacc15), 0, 1.3, 0.31, g); // qalstuk
    const head = add(new THREE.SphereGeometry(0.26, 20, 16), skin, 0, 1.85, 0, g);
    add(new THREE.SphereGeometry(0.27, 20, 16, 0, Math.PI * 2, 0, Math.PI / 2.1), mat(0x1f1308), 0, 1.88, -0.01, g);
    [-0.08, 0.08].forEach(x => add(new THREE.SphereGeometry(0.035, 8, 6), mat(0x0f172a), x, 1.88, 0.235, g));
    if (!founder) { // Şaxta baba papağı
        const hat = add(new THREE.ConeGeometry(0.22, 0.42, 16), mat(0xdc2626), 0, 2.2, -0.02, g); hat.rotation.z = 0.25;
        add(new THREE.TorusGeometry(0.21, 0.05, 8, 16), mat(0xffffff), 0, 2.02, -0.02, g).rotation.x = Math.PI / 2;
        add(new THREE.SphereGeometry(0.07, 8, 6), mat(0xffffff), 0.09, 2.4, -0.02, g);
    }
    const cup = add(new THREE.CylinderGeometry(0.07, 0.06, 0.15, 10), mat(0xffffff), 0.32, 1.2, 0.22, g); cup.visible = false;
    const pad = add(new THREE.BoxGeometry(0.32, 0.05, 0.16), mat(0x1e293b), 0, 1.2, 0.33, g); pad.visible = false;
    const cue = add(new THREE.CylinderGeometry(0.02, 0.035, 1.6, 8), mat(0xd6a76c), 0.18, 1.15, 0.55, g); cue.rotation.x = Math.PI / 2.3; cue.visible = false;
    return { group: g, head, body, cup, pad, cue };
}

// ───────────────────────── Agentlər ─────────────────────────
const agentObjs = new Map();
const clickables = [];
function buildOffice(agents) {
    const byDept = {};
    agents.forEach(a => (byDept[a.department] ??= []).push(a));
    Object.entries(byDept).forEach(([dept, list]) => {
        const zone = ZONES[dept] ?? { x: 0, z: 10, cols: 3, floor: 0x1f2937 };
        const rows = Math.max(1, Math.ceil(list.length / zone.cols));
        const w = zone.cols * SX + 1.4, d = rows * SZ + 1.6;
        const rug = new THREE.Mesh(new THREE.PlaneGeometry(w, d), mat(zone.floor, { roughness: 0.95 }));
        rug.rotation.x = -Math.PI / 2; rug.position.set(zone.x, 0.02, zone.z); rug.receiveShadow = true; scene.add(rug);
        if (zone.glass) {
            const glass = new THREE.MeshStandardMaterial({ color: 0x9ad1ff, transparent: true, opacity: 0.12, roughness: 0.1 });
            [[0, d / 2, w, 0.05], [-w / 2, 0, 0.05, d], [w / 2, 0, 0.05, d]].forEach(([dx, dz, gw, gd]) => {
                const pane = new THREE.Mesh(new THREE.BoxGeometry(gw, 2.4, gd), glass); pane.position.set(zone.x + dx, 1.2, zone.z + dz); scene.add(pane);
            });
        }
        addLabel(DEPTS[dept] ?? dept, zone.x, 0.05, zone.z + d / 2 + 0.6);

        list.forEach((a, i) => {
            const founder = a.slug === 'rahim';
            const col = i % zone.cols, row = Math.floor(i / zone.cols);
            const colsInRow = Math.min(zone.cols, list.length - row * zone.cols);
            const x = zone.x + (col - (colsInRow - 1) / 2) * SX;
            const z = zone.z + (row - (rows - 1) / 2) * SZ;
            const station = new THREE.Group(); station.position.set(x, 0, z); scene.add(station);
            const desk = makeDesk(founder); desk.position.z = 0.55; station.add(desk);
            const pc = makeComputer(a.color); pc.group.position.z = 0.75; pc.group.rotation.y = Math.PI; station.add(pc.group);
            if (founder) { const pc2 = makeComputer(a.color); pc2.group.position.set(0.95, 0, 0.8); pc2.group.rotation.y = Math.PI * 0.85; station.add(pc2.group); pc.extra = pc2; }
            if (founder) {   // rəhbər dəsti
                const set = new THREE.Group(); set.position.set(0, 0.84, 0.55); station.add(set);
                const plateTex = canvasTex(512, 128, (c, w, h) => { c.fillStyle = '#14100a'; c.fillRect(0, 0, w, h); c.fillStyle = '#e9c46a'; c.textAlign = 'center'; c.font = '800 52px Montserrat, Arial'; c.fillText('Rahim', w / 2, 58); c.font = '600 30px Montserrat, Arial'; c.fillText('Founder · RS-CODE', w / 2, 104); });
                const plate = new THREE.Mesh(new THREE.BoxGeometry(0.62, 0.16, 0.06), [mat(0x14100a), mat(0x14100a), mat(0x14100a), mat(0x14100a), new THREE.MeshStandardMaterial({ map: plateTex }), mat(0x14100a)]);
                plate.position.set(0.35, 0.08, 0.55); plate.rotation.y = Math.PI; plate.rotation.x = -0.25; set.add(plate);
                add(new THREE.CylinderGeometry(0.07, 0.08, 0.16, 16), mat(0x1c1917, { metalness: .5 }), -0.95, 0.08, 0.2, set);       // qələmdan
                [-0.02, 0.03, 0.0].forEach((dx, k) => add(new THREE.CylinderGeometry(0.008, 0.008, 0.24), mat([0xe9c46a, 0x111827, 0x7f1d1d][k]), -0.95 + dx, 0.2, 0.2 + dx, set));
                add(new THREE.BoxGeometry(0.42, 0.04, 0.3), mat(0x7f1d1d, { roughness: .6 }), 0.95, 0.02, 0.15, set);              // sənəd qovluğu
                add(new THREE.BoxGeometry(0.36, 0.012, 0.26), mat(0xf8fafc), 0.95, 0.05, 0.15, set);
                const lamp = new THREE.Group(); lamp.position.set(-1.25, 0, -0.1); set.add(lamp);                                   // stolüstü lampa
                add(new THREE.CylinderGeometry(0.1, 0.12, 0.03, 16), mat(0xb8860b, { metalness: .7 }), 0, 0.015, 0, lamp);
                add(new THREE.CylinderGeometry(0.012, 0.012, 0.42), mat(0xb8860b, { metalness: .7 }), 0, 0.22, 0, lamp);
                add(new THREE.CylinderGeometry(0.06, 0.16, 0.14, 16, 1, true), new THREE.MeshStandardMaterial({ color: 0x14532d, side: THREE.DoubleSide }), 0, 0.45, 0, lamp);
                const bulb = new THREE.PointLight(0xffe7a8, 1.2, 2.2); bulb.position.set(0, 0.38, 0); lamp.add(bulb);
                [[AZ_FLAG, -0.62], [RS_FLAG, -0.48]].forEach(([tx, fx]) => {                                                          // stolüstü bayraqlar
                    add(new THREE.CylinderGeometry(0.006, 0.006, 0.36), mat(0xd1d5db, { metalness: .8 }), fx, 0.18, 0.45, set);
                    const f = new THREE.Mesh(new THREE.PlaneGeometry(0.2, 0.1), new THREE.MeshStandardMaterial({ map: tx, side: THREE.DoubleSide }));
                    f.position.set(fx + 0.1, 0.31, 0.45); set.add(f);
                });
                add(new THREE.CylinderGeometry(0.09, 0.11, 0.025, 16), mat(0x1c1917), -0.55, 0.012, 0.45, set);
            }
            const chair = makeChair(founder); chair.position.z = -0.35; station.add(chair);

            const person = makePerson(a.color, founder);
            const seat = new THREE.Vector3(x, 0, z - 0.35);
            person.group.position.copy(seat); scene.add(person.group);

            const el = document.createElement('div');
            el.className = 'agent-label' + (founder ? ' founder' : '');
            el.innerHTML = `<span class="tag"><span class="dot"></span>${a.name}</span><span class="role">${a.role}</span>`;
            el.addEventListener('click', () => showPanel(a.id));
            const lbl = new CSS2DObject(el); lbl.position.set(0, 2.75, 0); person.group.add(lbl);
            [person.body, person.head].forEach(m => { m.userData.agentId = a.id; clickables.push(m); });

            agentObjs.set(a.id, {
                data: a, founder, station, pc, person, el, seat,
                mode: 'desk', path: [], spot: null, activity: null, learning: null, timer: 2 + Math.random() * 8,
                phase: Math.random() * 6, cupUntil: 0,
            });
        });
    });
}

// ───────────────────────── Davranış (boş agentlər) ─────────────────────────
function freeSpot(kind) {
    const free = SPOTS[kind].list.filter(p => !p.taken);
    return free.length ? free[Math.floor(Math.random() * free.length)] : null;
}
function routeTo(o, target) {
    const p = o.person.group.position;
    const side = o.seat.x + (o.seat.x <= 0 ? -2.15 : 2.15);
    const pts = [];
    if (o.mode === 'desk') pts.push(new THREE.Vector3(side, 0.25, p.z));
    else pts.push(new THREE.Vector3(p.x, 0.25, CORRIDOR_Z + (p.z > CORRIDOR_Z ? 0.6 : 0)));
    if (target === 'desk') {
        pts.push(new THREE.Vector3(pts[0].x, 0.25, CORRIDOR_Z));
        pts.push(new THREE.Vector3(side, 0.25, CORRIDOR_Z));
        pts.push(new THREE.Vector3(side, 0.25, o.seat.z));
        pts.push(o.seat.clone());
    } else {
        pts.push(new THREE.Vector3(pts[0].x, 0.25, CORRIDOR_Z));
        pts.push(new THREE.Vector3(target.x, 0.25, CORRIDOR_Z));
        pts.push(new THREE.Vector3(target.x, 0.25, target.z));
    }
    o.path = pts;
}
const PAIR = { foos: true, ps: true, pool: true };          // iki nəfərlik oyunlar
function isFreeAtDesk(x) { return x.mode === 'desk' && x.data.status === 'idle' && !x.partner; }
function sendTo(o, kind, spot, playFor) {
    stopLearning(o);
    spot.taken = o.data.id; o.spot = spot; o.activity = kind; o.playFor = playFor;
    routeTo(o, spot); o.mode = 'walk-out';
    setRoleText(o, '🚶 ' + SPOTS[kind].walk);
}
function startActivity(o) {
    stopLearning(o);
    const kinds = ['coffee', 'foos', 'ps', 'pool', 'tree', 'pool'];
    let kind = kinds[Math.floor(Math.random() * kinds.length)];
    const playFor = 30 + Math.random() * 35;
    if (PAIR[kind]) {
        const spots = SPOTS[kind].list.filter(p => !p.taken);
        const partners = [...agentObjs.values()].filter(x => x !== o && isFreeAtDesk(x));
        if (spots.length >= 2 && partners.length) {
            // oyun yerləri cüt-cüt: futbolda üz-üzə (0↔1, 2↔3), PS-də yan-yana
            const pairIdx = SPOTS[kind].list.indexOf(spots[0]);
            const mate = (kind === 'foos' || kind === 'pool') ? SPOTS[kind].list[pairIdx ^ 1] : spots[1];
            const s1 = spots[0], s2 = mate && !mate.taken ? mate : spots[1];
            const p = partners[Math.floor(Math.random() * partners.length)];
            o.partner = p; p.partner = o;
            sendTo(o, kind, s1, playFor); sendTo(p, kind, s2, playFor);
            return;
        }
        kind = Math.random() < 0.6 ? 'coffee' : 'tree';   // yoldaş yoxdur — tək fəaliyyət
    }
    const spot = freeSpot(kind); if (!spot) return;
    sendTo(o, kind, spot, playFor);
}
function goBack(o, urgent = false) {
    const p = o.partner;
    o.urgent = urgent;
    o.partner = null;
    if (o.spot) { o.spot.taken = null; o.spot = null; }
    if (o.activity === 'coffee') o.cupUntil = performance.now() + 40000;
    o.activity = null; o.person.body.rotation.x = 0; routeTo(o, 'desk'); o.mode = 'walk-back';
    setRoleText(o, urgent ? '🏃 Tapşırığa tələsir' : '🚶 Masasına qayıdır');
    if (p && p.partner === o) { p.partner = null; if (p.mode === 'act' || p.mode === 'walk-out') goBack(p); }
}
const bothPlaying = kind => {
    const objs = [...agentObjs.values()].filter(x => x.activity === kind && x.mode === 'act' && x.partner && x.partner.mode === 'act');
    return objs.length >= 2;
};
function setRoleText(o, txt) { o.el.querySelector('.role').textContent = txt || o.data.role; }

// Boş vaxtda ixtisasa uyğun yeni texnologiyalar öyrənirlər
const LEARN = {
    rahim:  ['AI agent strategiyası', 'SaaS qiymət modelləri', 'Komanda idarəçiliyi'],
    rashad: ['Claude agentləri ilə avtomatlaşdırma', 'Layihə prioritetləşdirmə', 'OKR planlama'],
    aysel:  ['Məhsul analitikası', 'Roadmap planlama', 'İstifadəçi araşdırması'],
    destek: ['Laravel 13 yenilikləri', 'Müştəri ünsiyyəti', 'Filament 4', 'MySQL optimallaşdırma', 'Livewire 4'],
    mehsul: ['E-kassa inteqrasiyası', 'Fiskal printerlər', 'WhatsApp Cloud API', 'Meta Graph API', 'Laravel Reverb'],
    fidan: ['Satış psixologiyası', 'Instagram DM satış skriptləri', 'Müştəri etirazları ilə iş', 'Məhsul kataloqu: qazan dəstləri'],
    marketinq: ['Google AI Mode SEO', 'Schema.org yenilikləri', 'Meta Ads Advantage+', 'Reels trendləri', 'Core Web Vitals'],
    texniki: ['Three.js', 'Tailwind 4', 'Docker və Kubernetes', 'Cloudflare Workers', 'Figma AI', 'Rust əsasları'],
};
function learnTopic(o) {
    const list = LEARN[o.data.slug] ?? LEARN[o.data.department] ?? LEARN.texniki;
    return list[Math.floor(Math.random() * list.length)];
}
const LEARN_COLOR = new THREE.Color(0x22d3ee);
function startLearning(o) {
    o.learning = learnTopic(o);
    o.timer = 35 + Math.random() * 40;
    setRoleText(o, '📚 Öyrənir: ' + o.learning);
    [o.pc, o.pc.extra].filter(Boolean).forEach(pc => { pc.screenMat.emissive.copy(LEARN_COLOR); pc.screenMat.emissiveIntensity = 0.7; pc.light.color.copy(LEARN_COLOR); pc.light.intensity = 1.2; });
}
function stopLearning(o) {
    if (!o.learning) return;
    o.learning = null;
    const c = new THREE.Color(o.data.color);
    [o.pc, o.pc.extra].filter(Boolean).forEach(pc => { pc.screenMat.emissive.copy(c); pc.light.color.copy(c); });
    applyState([o.data]);
}

function updateAgent(o, dt, t) {
    const g = o.person.group, a = o.data;
    const wantsDesk = a.status !== 'idle';
    if (wantsDesk && (o.mode === 'act' || o.mode === 'walk-out')) goBack(o, true);
    if (wantsDesk && o.mode === 'walk-back' && !o.urgent) { o.urgent = true; setRoleText(o, '🏃 Tapşırığa tələsir'); }

    if (o.mode === 'desk') {
        g.position.lerp(o.seat, 0.2); g.rotation.y = 0;
        if (wantsDesk) stopLearning(o);
        else {
            o.timer -= dt;
            if (o.timer <= 0) {
                stopLearning(o);
                // çox vaxt masada öyrənir, arabir fasilə verir (gəzinti az olsun)
                if (Math.random() < 0.2) startActivity(o); else startLearning(o);
            }
            if (o.learning) o.person.head.rotation.x = 0.12 + Math.sin(t * 0.8 + o.phase) * 0.04;
        }
    } else if (o.mode === 'walk-out' || o.mode === 'walk-back') {
        const next = o.path[0];
        if (!next) {
            if (o.mode === 'walk-out') {
                o.mode = 'act'; o.timer = o.playFor || (25 + Math.random() * 35);
                g.rotation.y = o.spot.ry; g.position.y = SPOTS[o.activity].stand ? 0.25 : 0;
                setRoleText(o, PAIR[o.activity] && o.partner ? `${SPOTS[o.activity].label} — ${o.partner.data.name} ilə` : SPOTS[o.activity].label);
            } else { o.mode = 'desk'; o.urgent = false; o.timer = 10 + Math.random() * 15; setRoleText(o, null); }
        } else {
            const dir = next.clone().sub(g.position); dir.y = 0;
            const dist = dir.length(); const step = (o.urgent ? 5.6 : 2.6) * dt;
            if (dist <= step) { g.position.x = next.x; g.position.z = next.z; g.position.y = next.y; o.path.shift(); }
            else { dir.normalize(); g.position.addScaledVector(dir, step); g.position.y = 0.25 + Math.abs(Math.sin(t * (o.urgent ? 16 : 9) + o.phase)) * (o.urgent ? 0.1 : 0.06); g.rotation.y = Math.atan2(dir.x, dir.z); }
        }
    } else if (o.mode === 'act') {
        o.timer -= dt;
        const playing = PAIR[o.activity] && o.partner && o.partner.mode === 'act';
        if (o.activity === 'foos' && playing) g.position.x = o.spot.x + Math.sin(t * 3 + o.phase) * 0.15;
        if (o.activity === 'ps' && playing) o.person.head.rotation.x = Math.sin(t * 5 + o.phase) * 0.06;
        if (o.activity === 'pool' && playing) { o.person.body.rotation.x = Math.max(0, Math.sin(t * 0.9 + o.phase)) * 0.35; o.person.cue.position.z = 0.55 + Math.max(0, Math.sin(t * 6 + o.phase)) * 0.15; }
        else o.person.body.rotation.x = 0;
        if (PAIR[o.activity] && !playing) o.timer += dt;   // yoldaşı gələnə qədər oyun vaxtı saymır
        if (o.timer <= 0) goBack(o);
    }
    o.person.cup.visible = o.activity === 'coffee' && o.mode === 'act' || performance.now() < o.cupUntil;
    o.person.pad.visible = o.activity === 'ps' && o.mode === 'act';
    o.person.cue.visible = o.activity === 'pool' && (o.mode === 'act' || o.mode === 'walk-out');
    if (o.mode === 'desk' && o.partner) o.partner = null;

    const busy = a.status === 'busy' && o.mode === 'desk';
    o.person.head.position.y = 1.85 + (busy ? Math.sin(t * 6 + o.phase) * 0.025 : Math.sin(t * 1.2 + o.phase) * 0.01);
    if (o.mode === 'desk') o.person.head.rotation.y = busy ? Math.sin(t * 2 + o.phase) * 0.15 : Math.sin(t * 0.4 + o.phase) * 0.5;
    else if (o.mode !== 'act') o.person.head.rotation.y = 0;
    if (busy) o.pc.screenMat.emissiveIntensity = 0.9 + Math.sin(t * 8 + o.phase) * 0.15;
}

// ───────────────────────── Panel ─────────────────────────

// Select2 açılanda siyahı geniş olsun və ekranın sağından çıxmasın
function wideSelect2($el) {
    $el.on('select2:open', () => setTimeout(() => {
        const dd = document.querySelector('.select2-container--open .select2-dropdown');
        if (!dd) return;
        dd.classList.add('s2-wide');
        const box = dd.parentElement; box.style.transform = '';
        const sel = $el.next('.select2')[0], lim = sel ? sel.getBoundingClientRect().right : window.innerWidth - 10;
        const r = dd.getBoundingClientRect(), over = r.right - lim;   // sağ kənar seçim qutusunun sağı ilə bərabər
        if (over > 0) box.style.transform = `translateX(${-over}px)`;
    }, 0));
}
const esc = s => String(s ?? '').replace(/[&<>"]/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]));
function showPanel(id) {
    const o = agentObjs.get(id); if (!o) return;
    const a = o.data;
    const idleTxt = o.activity && o.mode === 'act' ? SPOTS[o.activity].label : o.learning ? '📚 Öyrənir: ' + o.learning : 'Boşdur';
    const st = { busy: ['İşləyir', '#f59e0b'], queued: ['Növbədə tapşırıq var', '#38bdf8'], idle: [idleTxt, '#22c55e'] }[a.status];
    panel.innerHTML = `
        <div style="display:flex;justify-content:space-between;align-items:start;gap:8px">
            <div><div style="font-size:18px;font-weight:700;color:#0f172a">${esc(a.name)}</div>
            <div style="font-size:13px;color:#475569">${esc(a.role)} · ${esc(a.departmentName)}</div></div>
            <button id="panel-close" style="color:#94a3b8;font-size:18px">&times;</button>
        </div>
        <div style="margin-top:10px;display:inline-flex;align-items:center;gap:6px;font-size:12px;font-weight:600;color:${st[1]}">
            <span style="width:8px;height:8px;border-radius:50%;background:${st[1]}"></span>${esc(st[0])}</div>
        <p style="margin-top:12px;font-size:13px;color:#334155;line-height:1.55">${esc(a.specialization)}</p>
        <div style="margin-top:12px;font-size:11px;font-weight:700;color:#64748b;text-transform:uppercase">Şirkətlər</div>
        <div style="margin-top:6px;display:flex;flex-wrap:wrap;gap:6px">${(a.companies || []).map(c => `<span style="font-size:11.5px;background:#eef2ff;color:#4338ca;border-radius:999px;padding:3px 9px">${esc(c)}</span>`).join('')}</div>
        ${a.skills?.length ? `<div style="margin-top:12px;font-size:11px;font-weight:700;color:#64748b;text-transform:uppercase">İcazə kartları</div><div style="margin-top:6px;font-size:12px;color:#475569;font-family:monospace">${a.skills.map(esc).join(', ')}</div>` : ''}
        <div style="margin-top:14px;font-size:11px;font-weight:700;color:#64748b;text-transform:uppercase">Cari tapşırıq</div>
        ${a.current ? `<div style="margin-top:6px;padding:10px;border-radius:10px;background:#fffbeb;border:1px solid #fde68a"><div style="font-size:13px;font-weight:600;color:#0f172a">${esc(a.current.title)}</div>
            <div style="font-size:12px;color:#64748b;margin-top:3px">${esc(a.current.company)}${a.current.client ? ' · ' + esc(a.current.client) : ''} · ${esc(a.current.status)} · ${esc(a.current.since)}</div></div>`
            : `<div style="margin-top:6px;font-size:13px;color:#94a3b8">Yoxdur</div>`}
        <div style="margin-top:14px;display:grid;grid-template-columns:repeat(3,1fr);gap:8px;text-align:center">
            <div style="background:#f8fafc;border-radius:10px;padding:8px"><div style="font-size:16px;font-weight:700">${a.queue}</div><div style="font-size:11px;color:#64748b">Növbədə</div></div>
            <div style="background:#f8fafc;border-radius:10px;padding:8px"><div style="font-size:16px;font-weight:700">${a.doneToday}</div><div style="font-size:11px;color:#64748b">Bu gün</div></div>
            <div style="background:#f8fafc;border-radius:10px;padding:8px"><div style="font-size:16px;font-weight:700">${a.doneAll}</div><div style="font-size:11px;color:#64748b">Cəmi</div></div>
        </div>
        <button id="panel-tasks" style="display:block;width:100%;margin-top:14px;text-align:center;font-size:13px;font-weight:600;color:#4f46e5">Tapşırıqlarına bax →</button>`;
    panel.style.display = 'block';
    document.getElementById('panel-close').onclick = () => (panel.style.display = 'none');
    document.getElementById('panel-tasks').onclick = () => { panel.style.display = 'none'; openTasks(a.id, a.name, 'tasks'); };
}
const ray = new THREE.Raycaster(), mouse = new THREE.Vector2();
renderer.domElement.addEventListener('click', e => {
    const r = renderer.domElement.getBoundingClientRect();
    mouse.set(((e.clientX - r.left) / r.width) * 2 - 1, -((e.clientY - r.top) / r.height) * 2 + 1);
    ray.setFromCamera(mouse, camera);
    const hit = ray.intersectObjects(clickables)[0];
    if (hit) showPanel(hit.object.userData.agentId);
});

// ───────────────────────── Tapşırıqlar (off-canvas) ─────────────────────────
const drawer = document.getElementById('tasks-drawer');
const tList = document.getElementById('tasks-list');
const tf = { agent: '', status: '', company: '', q: '' };
let tTimer = null, tMeta = false;
async function loadTasks() {
    const qs = new URLSearchParams(Object.entries(tf).filter(([, v]) => v));
    const res = await fetch('/admin/ai-office/tasks?' + qs, { headers: { Accept: 'application/json' } });
    const j = await res.json();
    if (!tMeta) {
        const sSel = document.getElementById('t-status'), cSel = document.getElementById('t-company');
        Object.entries(j.statuses).forEach(([k, v]) => sSel.add(new Option(v, k)));
        // Şirkət → layihələr (optgroup); "client:<ad>" = şirkətin bütün layihələri
        j.companies.forEach(c => {
            const grp = document.createElement('optgroup'); grp.label = c.name;
            const all = new Option(c.projects.length > 1 ? `Bütün layihələr — ${c.name}` : c.name, 'client:' + c.name);
            Object.assign(all.dataset, { total: c.total, done: c.done, client: '1' }); grp.appendChild(all);
            if (c.projects.length > 1) c.projects.forEach(p => {
                const label = (p.name === c.name || p.name === 'Sənan layihələri') ? 'Ümumi (layihə qeyd olunmayıb)' : p.name;
                const op = new Option(label, p.name); Object.assign(op.dataset, { total: p.total, done: p.done }); grp.appendChild(op);
            });
            cSel.appendChild(grp);
        });
        const fmt = o => {
            if (!o.id || !o.element) return o.text;
            const d = o.element.dataset;
            return window.jQuery(`<span style="${d.client ? 'font-weight:600' : 'padding-left:10px'}">${esc(o.text)}<span class="cnt">${d.done}/${d.total}</span></span>`);
        };
        const matcher = (params, data) => {   // axtarış həm şirkət, həm layihə adında
            if (!params.term) return data;
            const term = params.term.toLocaleLowerCase('az');
            if (data.children) {
                if (data.text.toLocaleLowerCase('az').includes(term)) return data;
                const kids = data.children.filter(ch => ch.text.toLocaleLowerCase('az').includes(term));
                return kids.length ? Object.assign({}, data, { children: kids }) : null;
            }
            return data.text.toLocaleLowerCase('az').includes(term) ? data : null;
        };
        const $c = window.jQuery(cSel).select2({
            placeholder: 'Bütün şirkətlər', allowClear: true, width: '100%', matcher,
            dropdownParent: window.jQuery(drawer), templateResult: fmt,
            language: { noResults: () => 'Tapılmadı', searching: () => 'Axtarılır…' },
        });
        $c.on('change', () => { tf.company = cSel.value; loadTasks(); });
        wideSelect2($c);
        tMeta = true;
    }
    document.getElementById('t-chips').innerHTML = j.companies.map(c =>
        `<span class="t-chip ${c.total ? '' : 'zero'} ${tf.company === 'client:' + c.name ? 'on' : ''}" data-company="client:${esc(c.name)}" title="${esc(c.projects.map(p => p.name).join(', '))} · Açıq: ${c.open} · Bitən: ${c.done}">${esc(c.name)}<b>${c.done}/${c.total}</b></span>`).join('');
    document.getElementById('t-stats').innerHTML = `<div><b>${j.stats.total}</b><span>Cəmi</span></div><div><b>${j.stats.open}</b><span>Açıq</span></div><div><b>${j.stats.today}</b><span>Bu gün</span></div><div><b>${esc(j.stats.avg)}</b><span>Orta müddət</span></div>`;
    tList.innerHTML = j.tasks.length ? j.tasks.map(t => `
        <div class="t-card" data-id="${t.id}">
            <div style="display:flex;justify-content:space-between;gap:8px;align-items:start">
                <div style="min-width:0">
                    <div style="font-size:11.5px;color:#64748b">${esc(t.received || '')} · <b style="color:#334155">${esc(t.company)}</b> · ${esc(t.channel)}</div>
                    <div style="font-size:14px;font-weight:600;color:#0f172a;margin-top:3px">${t.priority === 'tecili' || t.priority === 'yuksek' ? '🚩 ' : ''}${esc(t.title)}</div>
                    <div style="font-size:12px;color:#64748b;margin-top:2px">${esc(t.client || '')}</div>
                </div>
                <select class="t-badge st-${t.status}" data-status="${t.id}">
                    ${Object.entries(j.statuses).map(([k, v]) => `<option value="${k}" ${k === t.status ? 'selected' : ''}>${v}</option>`).join('')}
                </select>
            </div>
            <div style="display:flex;justify-content:space-between;align-items:center;margin-top:8px;font-size:12px">
                <span>${t.agent ? `<span style="display:inline-block;width:8px;height:8px;border-radius:50%;background:${t.agent.color}"></span> ${esc(t.agent.name)} <span style="color:#94a3b8">· ${esc(t.agent.role)}</span>` : '—'}</span>
                <span style="color:#334155;font-weight:600">${t.duration ? '⏱ ' + esc(t.duration) : (t.waiting ? '<span style="color:#94a3b8">' + esc(t.waiting) + ' keçib</span>' : '')}</span>
            </div>
            <div class="t-more" style="display:none;margin-top:10px;border-top:1px solid #f1f5f9;padding-top:8px;font-size:12.5px;color:#334155">
                <div style="font-weight:700;color:#64748b;font-size:11px;text-transform:uppercase">Nə istənilib</div>
                <div style="white-space:pre-line;margin-top:3px">${esc(t.request || '—')}</div>
                <div style="font-weight:700;color:#64748b;font-size:11px;text-transform:uppercase;margin-top:8px">Nə edildi</div>
                <div style="white-space:pre-line;margin-top:3px">${esc(t.result || '—')}</div>
                ${t.completed ? `<div style="color:#94a3b8;margin-top:6px">Bitib: ${esc(t.completed)}</div>` : ''}
                <div style="font-weight:700;color:#64748b;font-size:11px;text-transform:uppercase;margin-top:10px">Sübut${t.evidence ? ' (' + t.evidence + ')' : ''}</div>
                <div class="t-ev" data-ev="${t.id}" style="margin-top:3px">${t.evidence ? '<span style="color:#94a3b8">Yüklənir…</span>' : '<span style="color:#94a3b8">Sübut yazılmayıb</span>'}</div>
            </div>
        </div>`).join('') : '<div style="text-align:center;color:#94a3b8;padding:40px 0">Tapşırıq tapılmadı</div>';
}
// ───────────────────────── Cari işlər (canlı) + filtr ─────────────────────────
const liveList = document.getElementById('live-list');
const lf = { dept: '', company: '', st: '' };
let dTab = 'live', liveTimer = null;
function agentState(o) {
    const a = o.data;
    if (a.status === 'busy') return { key: 'busy', txt: 'İşləyir', color: '#f59e0b' };
    if (a.status === 'queued') return { key: 'queued', txt: 'Növbədə tapşırıq var', color: '#38bdf8' };
    if (o.mode === 'act' || o.mode === 'walk-out') return { key: 'break', txt: o.activity ? SPOTS[o.activity].label : 'Fasilədə', color: '#a3a3a3' };
    if (o.learning) return { key: 'learn', txt: '📚 Öyrənir: ' + o.learning, color: '#22d3ee' };
    return { key: 'idle', txt: 'Boşdur', color: '#22c55e' };
}
function liveMatch(o, st) {
    const a = o.data;
    if (lf.dept && a.department !== lf.dept) return false;
    if (lf.company) {
        const set = companySet(lf.company);
        const hit = (a.companies || []).some(c => set.has(c)) || (a.current && set.has(a.current.company));
        if (!hit) return false;
    }
    if (lf.st && st.key !== lf.st) return false;
    return true;
}
function renderLive() {
    const objs = [...agentObjs.values()];
    const counts = { busy: 0, queued: 0, learn: 0, break: 0 };
    const rows = [];
    const filtering = lf.dept || lf.company || lf.st;
    objs.forEach(o => {
        const st = agentState(o);
        if (counts[st.key] !== undefined) counts[st.key]++;
        const ok = liveMatch(o, st);
        o.el.classList.toggle('dim', !!filtering && !ok && drawer.classList.contains('open') && dTab === 'live');
        if (ok) rows.push({ o, st });
    });
    document.getElementById('l-stats').innerHTML =
        `<div><b>${counts.busy}</b><span>İşləyir</span></div><div><b>${counts.queued}</b><span>Növbədə</span></div><div><b>${counts.learn}</b><span>Öyrənir</span></div><div><b>${counts.break}</b><span>Fasilədə</span></div>`;
    const order = { busy: 0, queued: 1, learn: 2, idle: 3, break: 4 };
    rows.sort((x, y) => order[x.st.key] - order[y.st.key]);
    liveList.innerHTML = rows.length ? rows.map(({ o, st }) => {
        const a = o.data;
        const ini = a.name.split(' ').map(w => w[0]).join('').slice(0, 2);
        return `<div class="l-row" data-agent="${a.id}">
            <div class="l-ava" style="background:${a.color}">${esc(ini)}</div>
            <div style="min-width:0;flex:1">
                <div style="display:flex;justify-content:space-between;gap:6px">
                    <div style="font-size:13.5px;font-weight:700;color:#0f172a">${esc(a.name)} <span style="font-weight:500;color:#64748b;font-size:12px">· ${esc(a.role)}</span></div>
                    <span style="font-size:11px;color:#64748b;white-space:nowrap">${esc(a.departmentName)}</span>
                </div>
                <div style="font-size:12px;font-weight:600;color:${st.color};margin-top:2px">● ${esc(st.txt)}</div>
                ${a.current ? `<div style="margin-top:6px;padding:7px 9px;border-radius:9px;background:#fffbeb;border:1px solid #fde68a;font-size:12px">
                    <div style="font-weight:600;color:#0f172a">${esc(a.current.title)}</div>
                    <div style="color:#64748b;margin-top:2px">${esc(a.current.company)}${a.current.client ? ' · ' + esc(a.current.client) : ''} · ${esc(a.current.since || '')}</div></div>` : ''}
                <div style="font-size:11px;color:#94a3b8;margin-top:5px">Növbədə: ${a.queue} · Bu gün bitən: ${a.doneToday} · Cəmi: ${a.doneAll}</div>
            </div></div>`;
    }).join('') : '<div style="text-align:center;color:#94a3b8;padding:40px 0">Filtrə uyğun agent yoxdur</div>';
}
// "client:<ad>" → şirkətin bütün layihələri; layihə → özü + köhnə adları
function companySet(v) {
    const names = v.startsWith('client:') ? (CLIENTS[v.slice(7)] || []).concat([v.slice(7)]) : [v];
    const set = new Set();
    names.forEach(n => { set.add(n); (ALIASES[n] || []).forEach(x => set.add(x)); });
    return set;
}
const azMatcher = (params, data) => {
    if (!params.term) return data;
    const term = params.term.toLocaleLowerCase('az');
    if (data.children) {
        if (data.text.toLocaleLowerCase('az').includes(term)) return data;
        const kids = data.children.filter(ch => ch.text.toLocaleLowerCase('az').includes(term));
        return kids.length ? Object.assign({}, data, { children: kids }) : null;
    }
    return data.text.toLocaleLowerCase('az').includes(term) ? data : null;
};
let liveFiltersReady = false;
function fillLiveFilters() {
    if (liveFiltersReady) return;
    liveFiltersReady = true;
    const dSel = document.getElementById('l-dept'), cSel = document.getElementById('l-company');
    Object.entries(DEPTS).forEach(([k, v]) => dSel.add(new Option(v, k)));
    Object.entries(CLIENTS).forEach(([client, projects]) => {
        const grp = document.createElement('optgroup'); grp.label = client;
        const all = new Option(projects.length > 1 ? `Bütün layihələr — ${client}` : client, 'client:' + client);
        all.dataset.client = '1'; grp.appendChild(all);
        if (projects.length > 1) projects.forEach(p => {
            const label = (p === client || p === 'Sənan layihələri') ? 'Ümumi (layihə qeyd olunmayıb)' : p;
            grp.appendChild(new Option(label, p));
        });
        cSel.appendChild(grp);
    });
    const $ = window.jQuery, lang = { noResults: () => 'Tapılmadı', searching: () => 'Axtarılır…' };
    const fmt = o => (!o.id || !o.element) ? o.text : $(`<span style="${o.element.dataset.client ? 'font-weight:600' : 'padding-left:10px'}">${esc(o.text)}</span>`);
    $(dSel).select2({ placeholder: 'Bütün şöbələr', allowClear: true, width: '100%', minimumResultsForSearch: Infinity, dropdownParent: $(drawer), language: lang })
        .on('change', () => { lf.dept = dSel.value; renderLive(); });
    $(cSel).select2({ placeholder: 'Bütün şirkətlər', allowClear: true, width: '100%', matcher: azMatcher, templateResult: fmt, dropdownParent: $(drawer), language: lang })
        .on('change', () => { lf.company = cSel.value; renderLive(); });
    wideSelect2($(cSel));
}
document.getElementById('l-status').addEventListener('click', e => {
    const b = e.target.closest('[data-st]'); if (!b) return;
    lf.st = b.dataset.st;
    document.querySelectorAll('#l-status button').forEach(x => x.classList.toggle('on', x === b));
    renderLive();
});
liveList.addEventListener('click', e => { const r = e.target.closest('[data-agent]'); if (r) showPanel(+r.dataset.agent); });
function setTab(tab) {
    dTab = tab;
    document.querySelectorAll('.d-tabs button').forEach(b => b.classList.toggle('on', b.dataset.tab === tab));
    document.getElementById('live-controls').style.display = tab === 'live' ? '' : 'none';
    document.getElementById('tasks-controls').style.display = tab === 'tasks' ? '' : 'none';
    liveList.style.display = tab === 'live' ? '' : 'none';
    tList.style.display = tab === 'tasks' ? '' : 'none';
    document.getElementById('d-title').textContent = tab === 'live' ? 'Cari işlər' : 'Tapşırıqlar';
    if (tab === 'tasks') loadTasks(); else { fillLiveFilters(); renderLive(); }
}
document.querySelectorAll('.d-tabs button').forEach(b => b.addEventListener('click', () => setTab(b.dataset.tab)));

function openTasks(agentId = '', agentName = '', tab = null) {
    tf.agent = agentId || ''; document.getElementById('t-agent-name').textContent = agentName ? '— ' + agentName : '';
    drawer.classList.add('open');
    setTab(tab || (agentId ? 'tasks' : dTab));
    clearInterval(tTimer); tTimer = setInterval(() => (dTab === 'tasks' ? loadTasks() : null), 20000);
    clearInterval(liveTimer); liveTimer = setInterval(() => dTab === 'live' && renderLive(), 2000);
}
function closeTasks() {
    drawer.classList.remove('open'); clearInterval(tTimer); clearInterval(liveTimer);
    agentObjs.forEach(o => o.el.classList.remove('dim'));
}
document.querySelectorAll('[data-open-tasks]').forEach(b => b.addEventListener('click', () => openTasks()));
document.getElementById('t-close').onclick = closeTasks;
document.getElementById('t-status').onchange = e => { tf.status = e.target.value; loadTasks(); };
document.getElementById('t-chips').addEventListener('click', e => {
    const chip = e.target.closest('[data-company]'); if (!chip) return;
    tf.company = tf.company === chip.dataset.company ? '' : chip.dataset.company;
    window.jQuery('#t-company').val(tf.company).trigger('change.select2'); loadTasks();
});
let qDeb; document.getElementById('t-q').oninput = e => { clearTimeout(qDeb); qDeb = setTimeout(() => { tf.q = e.target.value; loadTasks(); }, 350); };
tList.addEventListener('click', e => {
    if (e.target.closest('select') || e.target.closest('a')) return;
    const card = e.target.closest('.t-card'); if (!card) return;
    const more = card.querySelector('.t-more'); const open = more.style.display === 'none';
    more.style.display = open ? 'block' : 'none'; card.classList.toggle('open-card', open);
    const ev = more.querySelector('.t-ev');
    if (open && ev && !ev.dataset.loaded && ev.textContent.includes('Yüklənir')) loadEvidence(ev);
});
// Sübut arxivi: kanal, göndərən, nömrə/e-poçt, orijinal vaxt, mətn, fayl (yalnız admin route ilə)
const evSize = n => n == null ? '' : n > 1048576 ? (n / 1048576).toFixed(1) + ' MB' : Math.max(1, Math.round(n / 1024)) + ' KB';
async function loadEvidence(box) {
    box.dataset.loaded = '1';
    try {
        const rows = await (await fetch(`/admin/ai-tasks/${box.dataset.ev}/evidence`, { headers: { Accept: 'application/json' } })).json();
        box.innerHTML = rows.length ? rows.map(e => `
            <div style="border:1px solid #e2e8f0;border-radius:8px;padding:7px 9px;margin-top:6px;background:#f8fafc">
                <div style="font-size:11.5px;color:#475569"><b>${esc(e.kanal)}</b> · ${esc(e.vaxt || '—')}${e.chat ? ' · ' + (e.is_group ? 'qrup: ' : 'söhbət: ') + esc(e.chat) : ''}</div>
                <div style="font-size:12px;color:#0f172a;margin-top:2px">${esc(e.gonderen || '—')}${e.telefon ? ' · ' + esc(e.telefon) : ''}${e.email ? ' · ' + esc(e.email) : ''}</div>
                ${e.metn ? `<div style="white-space:pre-line;margin-top:4px">${esc(e.metn)}</div>` : ''}
                ${e.transkript ? `<div style="white-space:pre-line;margin-top:4px;color:#334155"><b>Transkript:</b> ${esc(e.transkript)}</div>` : ''}
                ${e.fayl ? `<div style="margin-top:4px"><a href="${esc(e.fayl.url)}" target="_blank" rel="noopener" style="color:#2563eb;font-weight:600">${esc(e.fayl.ad || 'fayl')}</a> <span style="color:#94a3b8">${esc(e.fayl.mime || '')} · ${evSize(e.fayl.olcu)}</span>
                    <div style="font-size:10.5px;color:#94a3b8;word-break:break-all">sha256: ${esc(e.fayl.sha256 || '')}</div></div>` : ''}
                <div style="font-size:10.5px;color:#94a3b8;word-break:break-all;margin-top:2px">id: ${esc(e.mesaj_id || '')}</div>
            </div>`).join('') : '<span style="color:#94a3b8">Sübut yazılmayıb</span>';
    } catch (err) { box.dataset.loaded = ''; box.innerHTML = '<span style="color:#ef4444">Sübut yüklənmədi</span>'; }
}
tList.addEventListener('change', async e => {
    const id = e.target.dataset.status; if (!id) return;
    e.target.className = 't-badge st-' + e.target.value;
    await fetch(`/admin/ai-tasks/${id}`, { method: 'POST', headers: { 'X-CSRF-TOKEN': CSRF, Accept: 'application/json', 'Content-Type': 'application/json' }, body: JSON.stringify({ status: e.target.value }) });
    loadTasks(); poll();
});
const params = new URLSearchParams(location.search);
if (params.get('tasks')) setTimeout(() => openTasks(params.get('agent') || '', '', 'tasks'), 1200);

// ───────────────────────── Canlı vəziyyət ─────────────────────────
function applyState(agents) {
    agents.forEach(a => {
        const o = agentObjs.get(a.id); if (!o) return;
        o.data = a;
        o.el.querySelector('.dot').className = 'dot ' + a.status;
        if (o.mode === 'desk' && !o.learning) setRoleText(o, null);
        if (o.learning && a.status === 'idle') return;
        const on = a.status === 'busy' ? 1.1 : a.status === 'queued' ? 0.5 : 0.12;
        [o.pc, o.pc.extra].filter(Boolean).forEach(pc => { pc.screenMat.emissiveIntensity = on; pc.light.intensity = a.status === 'busy' ? 2.2 : a.status === 'queued' ? 0.8 : 0; });
    });
}
async function poll(first = false) {
    try {
        const json = await (await fetch('/admin/ai-office/state', { headers: { Accept: 'application/json' } })).json();
        if (first) buildOffice(json.agents);
        applyState(json.agents);
        if (drawer.classList.contains('open') && dTab === 'live') renderLive();
        document.getElementById('office-fs-time').textContent = json.time;
    } catch (e) { console.warn('ofis vəziyyəti alınmadı', e); }
}
poll(true);
setInterval(poll, 8000);   // tapşırıq gələn kimi agent tez masasına qayıtsın

// ───────────────────────── Düymələr ─────────────────────────
const fsBtn = document.getElementById('btn-fullscreen');
const toggleFullscreen = () => document.fullscreenElement ? document.exitFullscreen() : wrap.requestFullscreen?.().catch(() => {});
fsBtn.addEventListener('click', toggleFullscreen);
document.addEventListener('fullscreenchange', () => {
    const on = document.fullscreenElement === wrap;
    fsBtn.querySelector('i').className = 'fa-solid ' + (on ? 'fa-compress' : 'fa-expand');
    fsBtn.querySelector('span').textContent = on ? 'Çıx' : 'Tam ekran';
});
document.addEventListener('keydown', e => {
    if (e.target.closest('input, textarea, select')) return;
    if (e.key === 'f' || e.key === 'F') toggleFullscreen();
    if (e.key === 'p' || e.key === 'P') setPan(!panBtn.classList.contains('on'));
    if (e.key === '+' || e.key === '=' || e.code === 'NumpadAdd') { e.preventDefault(); zoomBy(0.8); }
    if (e.key === '-' || e.key === '_' || e.code === 'NumpadSubtract') { e.preventDefault(); zoomBy(1.25); }
    if (e.key === 'Escape') closeTasks();
    if (e.key === 't' || e.key === 'T') drawer.classList.contains('open') ? closeTasks() : openTasks();
    if (e.key === 'm' || e.key === 'M') togglePlay();
});
// Yaxınlaşdır / uzaqlaşdır: + / − düymələri (tam ekranda da), ekrandakı düymələr
function zoomBy(f) {
    const off = camera.position.clone().sub(controls.target);
    const d = THREE.MathUtils.clamp(off.length() * f, controls.minDistance, controls.maxDistance);
    camera.position.copy(controls.target).add(off.setLength(d)); controls.update();
}
document.getElementById('btn-zoom-in').addEventListener('click', () => zoomBy(0.8));
document.getElementById('btn-zoom-out').addEventListener('click', () => zoomBy(1.25));
const panBtn = document.getElementById('btn-pan');
function setPan(on) {
    controls.mouseButtons.LEFT = on ? THREE.MOUSE.PAN : THREE.MOUSE.ROTATE;
    controls.mouseButtons.RIGHT = on ? THREE.MOUSE.ROTATE : THREE.MOUSE.PAN;
    controls.touches.ONE = on ? THREE.TOUCH.PAN : THREE.TOUCH.ROTATE;
    panBtn.classList.toggle('on', on); renderer.domElement.style.cursor = on ? 'grab' : '';
    try { localStorage.setItem('rs-office-pan', on ? '1' : '0'); } catch (e) {}
}
panBtn.addEventListener('click', () => setPan(!panBtn.classList.contains('on')));
try { if (localStorage.getItem('rs-office-pan') === '1') setPan(true); } catch (e) {}
const rotBtn = document.getElementById('btn-rotate');
rotBtn.addEventListener('click', () => { controls.autoRotate = !controls.autoRotate; controls.autoRotateSpeed = 0.6; rotBtn.classList.toggle('on', controls.autoRotate); });
const snowBtn = document.getElementById('btn-snow');
const SNOW_KEY = 'rs-office-snow';
try { if (localStorage.getItem(SNOW_KEY) === '0') { snow.visible = false; snowBtn.classList.remove('on'); } } catch (e) {}
snowBtn.addEventListener('click', () => {
    snow.visible = !snow.visible; snowBtn.classList.toggle('on', snow.visible);
    try { localStorage.setItem(SNOW_KEY, snow.visible ? '1' : '0'); } catch (e) {}
});

// ───────────────────────── Musiqi: brauzerdə yaranan orijinal lo-fi (kod yazmaq üçün) ─────────────────────────
let AC = null, master = null, musicOn = false, musicTimer = null, nextNote = 0, step = 0, delay = null, NOISE = null;
const BPM = 76, STEP = 60 / BPM / 4;                     // 16-lıq not
const midi = n => 440 * Math.pow(2, (n - 69) / 12);
// Am9 – Dm9 – G13 – Cmaj9 (hər biri 2 takt)
const CHORDS = [[57, 60, 64, 67, 71], [50, 57, 60, 64, 65], [55, 59, 62, 65, 69], [48, 55, 59, 62, 64]];
const SCALE = [69, 72, 74, 76, 79, 81, 84];               // A minor pentatonik
function env(g, t, a, peak, d) { g.gain.setValueAtTime(0.0001, t); g.gain.exponentialRampToValueAtTime(peak, t + a); g.gain.exponentialRampToValueAtTime(0.0001, t + a + d); }
function pad(chord, t, dur) {
    chord.forEach((n, i) => {
        ['triangle', 'sine'].forEach((type, k) => {
            const o = AC.createOscillator(), g = AC.createGain();
            o.type = type; o.frequency.value = midi(n); o.detune.value = (k ? 7 : -6) + Math.random() * 4;
            g.gain.setValueAtTime(0.0001, t); g.gain.linearRampToValueAtTime(0.022 - i * 0.002, t + 0.8); g.gain.linearRampToValueAtTime(0.0001, t + dur);
            o.connect(g).connect(master); o.start(t); o.stop(t + dur + 0.05);
        });
    });
    const b = AC.createOscillator(), bg = AC.createGain();     // bas
    b.type = 'sine'; b.frequency.value = midi(chord[0] - 12); env(bg, t, 0.02, 0.12, dur * 0.9);
    b.connect(bg).connect(master); b.start(t); b.stop(t + dur);
}
function kick(t) { const o = AC.createOscillator(), g = AC.createGain(); o.frequency.setValueAtTime(110, t); o.frequency.exponentialRampToValueAtTime(42, t + 0.18); env(g, t, 0.005, 0.5, 0.28); o.connect(g).connect(master); o.start(t); o.stop(t + 0.35); }
function snare(t) { const s = AC.createBufferSource(), f = AC.createBiquadFilter(), g = AC.createGain(); s.buffer = NOISE; f.type = 'bandpass'; f.frequency.value = 1700; f.Q.value = 0.7; env(g, t, 0.003, 0.16, 0.16); s.connect(f).connect(g).connect(master); s.start(t, Math.random()); s.stop(t + 0.22); }
function hat(t, v) { const s = AC.createBufferSource(), f = AC.createBiquadFilter(), g = AC.createGain(); s.buffer = NOISE; f.type = 'highpass'; f.frequency.value = 7000; env(g, t, 0.002, v, 0.045); s.connect(f).connect(g).connect(master); s.start(t, Math.random()); s.stop(t + 0.07); }
function keyNote(t) {
    const n = SCALE[Math.floor(Math.random() * SCALE.length)], o = AC.createOscillator(), g = AC.createGain();
    o.type = 'sine'; o.frequency.value = midi(n); env(g, t, 0.01, 0.05, 0.9);
    o.connect(g); g.connect(master); g.connect(delay); o.start(t); o.stop(t + 1);
}
function schedule() {
    while (nextNote < AC.currentTime + 0.12) {
        const swing = step % 2 ? STEP * 0.18 : 0, t = nextNote + swing, s16 = step % 16, bar = Math.floor(step / 16);
        if (step % 32 === 0) pad(CHORDS[(bar / 2) % CHORDS.length], t, STEP * 32);
        if (s16 === 0 || s16 === 10) kick(t);
        if (s16 === 4 || s16 === 12) snare(t);
        if (step % 2 === 0) hat(t, s16 % 4 === 0 ? 0.035 : 0.02);
        if ((s16 === 6 || s16 === 14 || s16 === 3) && Math.random() < 0.45) keyNote(t);
        nextNote += STEP; step++;
    }
}
function startMusic() {
    if (!AC) {
        AC = new (window.AudioContext || window.webkitAudioContext)();
        NOISE = AC.createBuffer(1, AC.sampleRate * 2, AC.sampleRate);
        const nd = NOISE.getChannelData(0); for (let i = 0; i < nd.length; i++) nd[i] = Math.random() * 2 - 1;
        const lp = AC.createBiquadFilter(); lp.type = 'lowpass'; lp.frequency.value = 2400;
        master = AC.createGain(); master.connect(lp).connect(AC.destination);
        delay = AC.createDelay(); delay.delayTime.value = STEP * 3;
        const fb = AC.createGain(); fb.gain.value = 0.32; delay.connect(fb).connect(delay); delay.connect(master);
        // vinil xışıltısı
        const cb = AC.createBuffer(1, AC.sampleRate * 3, AC.sampleRate), cd = cb.getChannelData(0);
        for (let i = 0; i < cd.length; i++) cd[i] = Math.random() < 0.0008 ? (Math.random() * 2 - 1) * 0.6 : (Math.random() * 2 - 1) * 0.012;
        const crackle = AC.createBufferSource(); crackle.buffer = cb; crackle.loop = true;
        const cg = AC.createGain(); cg.gain.value = 0.5; crackle.connect(cg).connect(master); crackle.start();
    }
    AC.resume(); master.gain.value = (+document.getElementById('music-vol').value / 100) * 0.9;
    nextNote = AC.currentTime + 0.1; musicTimer = setInterval(schedule, 25); musicOn = true;
}
function stopMusic() { clearInterval(musicTimer); musicOn = false; if (AC) AC.suspend(); }

// ───────────────────────── Musiqi pleyeri: Audius API (canlı axtarış, axın), sevimlilər, generator ─────────────────────────
const AUDIUS = 'https://api.audius.co/v1', APP = 'app_name=RSCODE_OFFICE';
const MKEY = 'rs-office-music2', FKEY = 'rs-office-music-favs';
const lsGet = (k, d) => { try { return JSON.parse(localStorage.getItem(k)) ?? d; } catch (e) { return d; } };
const lsSet = (k, v) => { try { localStorage.setItem(k, JSON.stringify(v)); } catch (e) {} };
const audio = new Audio(); audio.preload = 'auto'; window.rsOfficeAudio = audio;
const mp = {
    panel: document.getElementById('music-panel'), list: document.getElementById('mp-list'), q: document.getElementById('mp-q'),
    btn: document.getElementById('btn-music'), play: document.getElementById('mp-play'), seek: document.getElementById('mp-seek'), vol: document.getElementById('music-vol'),
};
let st = Object.assign({ on: false, mode: 'audius', vol: 45, track: null, pos: 0, queue: [], q: '' }, lsGet(MKEY, {}));
let favs = lsGet(FKEY, []), tab = 'search', results = [], seeking = false, searchTimer = null, searchSeq = 0;
mp.vol.value = st.vol; audio.volume = st.vol / 100;

const fmtT = x => { x = Math.max(0, Math.floor(x || 0)); return Math.floor(x / 60) + ':' + String(x % 60).padStart(2, '0'); };
const slim = t => ({ id: t.id, title: t.title, artist: t.user?.name || t.artist || '', art: t.artwork?.['150x150'] || t.art || '', duration: t.duration || 0 });
const isFav = id => favs.some(f => f.id === id);
function saveState() { st.vol = +mp.vol.value; if (st.mode === 'audius' && st.track) st.pos = audio.currentTime || st.pos; lsSet(MKEY, st); }
window.addEventListener('pagehide', saveState);
setInterval(() => { if (st.on) saveState(); }, 5000);

function playing() { return st.mode === 'gen' ? musicOn : !audio.paused; }
function syncUI() {
    const on = playing();
    mp.btn.classList.toggle('on', on || mp.panel.classList.contains('open'));
    mp.btn.innerHTML = on ? '<i class="fa-solid fa-volume-high"></i> ' + (st.mode === 'gen' ? 'Lo-fi' : 'Musiqi') : '<i class="fa-solid fa-music"></i> Musiqi';
    mp.play.innerHTML = on ? '<i class="fa-solid fa-pause"></i>' : '<i class="fa-solid fa-play"></i>';
    const t = st.mode === 'gen' ? { title: 'Lo-fi generator', artist: 'Brauzerdə yaranan orijinal musiqi', art: '' } : st.track;
    document.getElementById('mp-title').textContent = t ? t.title : 'Heç nə oxunmur';
    document.getElementById('mp-artist').textContent = t ? t.artist : 'Siyahıdan mahnı seçin';
    const art = document.getElementById('mp-art'); art.src = t?.art || 'data:image/gif;base64,R0lGODlhAQABAAAAACw=';
    mp.list.querySelectorAll('.mp-row').forEach(r => r.classList.toggle('cur', st.mode === 'audius' && r.dataset.id === st.track?.id));
}
function rowHtml(t) {
    return `<div class="mp-row" data-id="${esc(t.id)}"><img class="mp-art" loading="lazy" src="${esc(t.art)}" alt="" onerror="this.style.visibility='hidden'">
        <div class="mp-meta"><div class="mp-t">${esc(t.title)}</div><div class="mp-a">${esc(t.artist)}</div></div>
        <span class="mp-d">${fmtT(t.duration)}</span><button type="button" class="mp-fav ${isFav(t.id) ? 'on' : ''}" data-fav="${esc(t.id)}" title="Sevimlilər"><i class="fa-${isFav(t.id) ? 'solid' : 'regular'} fa-heart"></i></button></div>`;
}
function renderList() {
    document.querySelector('#music-panel .mp-search').style.display = tab === 'search' ? '' : 'none';
    if (tab === 'gen') {
        mp.list.innerHTML = `<div class="mp-gen"><b style="color:#e2e8f0">Lo-fi generator</b><br>İnternetsiz, brauzerdə real vaxtda yaranan orijinal lo-fi: akkordlar, bas, nağara və vinil xışıltısı. Kod yazmaq üçün sakit fon.<br><button type="button" id="mp-gen-go">${st.mode === 'gen' && musicOn ? '<i class="fa-solid fa-pause"></i> Dayandır' : '<i class="fa-solid fa-play"></i> Generatoru başlat'}</button></div>`;
        document.getElementById('mp-gen-go').onclick = () => { st.mode === 'gen' && musicOn ? pause() : playGen(); renderList(); };
        return;
    }
    const arr = tab === 'favs' ? favs : results;
    mp.list.innerHTML = arr.length ? arr.map(rowHtml).join('') : `<div class="mp-empty">${tab === 'favs' ? 'Hələ sevimli mahnı yoxdur — siyahıda <i class="fa-regular fa-heart"></i> düyməsinə basın.' : 'Nəticə tapılmadı.'}</div>`;
    syncUI();
}
async function search(q) {
    const my = ++searchSeq;
    mp.list.innerHTML = '<div class="mp-empty"><i class="fa-solid fa-spinner fa-spin"></i> Axtarılır…</div>';
    try {
        const url = q.trim() ? `${AUDIUS}/tracks/search?query=${encodeURIComponent(q.trim())}&limit=40&${APP}` : `${AUDIUS}/tracks/trending?genre=Lo-Fi&limit=40&${APP}`;
        const j = await (await fetch(url)).json();
        if (my !== searchSeq) return;
        results = (j.data || []).filter(t => t.is_streamable !== false && !t.is_delete).map(slim);
    } catch (e) { if (my === searchSeq) { results = []; mp.list.innerHTML = '<div class="mp-empty">Musiqi xidmətinə qoşulmaq olmadı. İnterneti yoxlayın.</div>'; return; } }
    if (tab === 'search') renderList();
}
mp.q.value = st.q || '';
mp.q.addEventListener('input', () => { st.q = mp.q.value; clearTimeout(searchTimer); searchTimer = setTimeout(() => search(mp.q.value), 350); });

function currentList() { return st.queue?.length ? st.queue : (tab === 'favs' ? favs : results); }
function playTrack(t, list, startAt = 0) {
    if (musicOn) stopMusic();
    st.mode = 'audius'; st.track = slim(t); st.pos = startAt; st.on = true;
    if (list) st.queue = list.map(slim).slice(0, 100);
    audio.src = `${AUDIUS}/tracks/${encodeURIComponent(t.id)}/stream?${APP}`;
    audio.currentTime = 0;
    const go = () => { if (startAt) { try { audio.currentTime = startAt; } catch (e) {} } };
    audio.addEventListener('loadedmetadata', go, { once: true });
    const pr = audio.play(); saveState(); syncUI();
    return pr;
}
function playGen() { audio.pause(); st.mode = 'gen'; st.on = true; startMusic(); master.gain.value = (+mp.vol.value / 100) * 0.9; saveState(); syncUI(); }
function pause() { if (st.mode === 'gen') stopMusic(); else audio.pause(); st.on = false; saveState(); syncUI(); }
function resume() {
    if (st.mode === 'gen') return playGen();
    if (!st.track) { const l = currentList(); if (l.length) return playTrack(l[0], l); mp.panel.classList.add('open'); return; }
    if (!audio.src) return playTrack(st.track, null, st.pos);
    st.on = true; const pr = audio.play(); saveState(); syncUI(); return pr;
}
function togglePlay() { playing() ? pause() : resume(); }
function mpStep(d) {
    if (st.mode !== 'audius') return;
    const l = currentList(); if (!l.length) return;
    const i = l.findIndex(x => x.id === st.track?.id);
    playTrack(l[(i + d + l.length) % l.length], l);
}
audio.addEventListener('ended', () => mpStep(1));
audio.addEventListener('error', () => { if (st.on && st.mode === 'audius' && st.track) setTimeout(() => mpStep(1), 800); });   // axın açılmasa növbətiyə keç
audio.addEventListener('play', syncUI); audio.addEventListener('pause', syncUI);
audio.addEventListener('timeupdate', () => {
    const d = audio.duration || st.track?.duration || 0;
    document.getElementById('mp-cur').textContent = fmtT(audio.currentTime);
    document.getElementById('mp-dur').textContent = fmtT(d);
    if (!seeking && d) mp.seek.value = Math.round(audio.currentTime / d * 1000);
});
mp.seek.addEventListener('input', () => { seeking = true; });
mp.seek.addEventListener('change', () => { const d = audio.duration; if (d) audio.currentTime = mp.seek.value / 1000 * d; seeking = false; });
mp.vol.addEventListener('input', () => { audio.volume = mp.vol.value / 100; if (master) master.gain.value = (+mp.vol.value / 100) * 0.9; saveState(); });

mp.list.addEventListener('click', e => {
    const fb = e.target.closest('[data-fav]');
    if (fb) {
        e.stopPropagation();
        const id = fb.dataset.fav, src = [...results, ...favs, ...(st.queue || [])].find(x => x.id === id);
        favs = isFav(id) ? favs.filter(f => f.id !== id) : (src ? [slim(src), ...favs] : favs);
        lsSet(FKEY, favs); renderList(); return;
    }
    const row = e.target.closest('.mp-row'); if (!row) return;
    const list = tab === 'favs' ? favs : results, t = list.find(x => x.id === row.dataset.id);
    if (!t) return;
    if (st.mode === 'audius' && st.track?.id === t.id && audio.src) togglePlay(); else playTrack(t, list);
});
document.querySelectorAll('[data-mp-tab]').forEach(b => b.addEventListener('click', () => {
    tab = b.dataset.mpTab;
    document.querySelectorAll('[data-mp-tab]').forEach(x => x.classList.toggle('on', x === b));
    if (tab === 'search' && !results.length) search(mp.q.value); else renderList();
}));
document.getElementById('mp-play').addEventListener('click', togglePlay);
document.getElementById('mp-prev').addEventListener('click', () => mpStep(-1));
document.getElementById('mp-next').addEventListener('click', () => mpStep(1));
mp.btn.addEventListener('click', () => {
    mp.panel.classList.toggle('open');
    if (mp.panel.classList.contains('open') && !results.length && tab === 'search') search(mp.q.value);
    syncUI();
});
function toggleMusic() { togglePlay(); }
function saveMusic() { saveState(); }

// Səhifə yenilənəndə: musiqi açıq idisə davam etsin (brauzer icazə verməsə — ilk toxunuşda avtomatik)
(function restorePlayer() {
    syncUI();
    if (!st.on) return;
    const kick = () => {
        const pr = st.mode === 'gen' ? (playGen(), Promise.resolve()) : (audio.src ? audio.play() : playTrack(st.track, null, st.pos));
        return Promise.resolve(pr).then(() => (st.mode === 'gen' ? (AC && AC.state === 'running') : !audio.paused));
    };
    const onGesture = () => {
        window.removeEventListener('pointerdown', onGesture, true); window.removeEventListener('keydown', onGesture, true);
        mp.btn.classList.remove('wait');
        if (!playing()) { st.on = true; kick().catch(() => {}); }
    };
    const waitGesture = () => {
        mp.btn.classList.add('wait'); mp.btn.title = 'Musiqi davam etmək üçün səhifəyə bir dəfə toxunun';
        window.addEventListener('pointerdown', onGesture, true); window.addEventListener('keydown', onGesture, true);
    };
    if (st.mode === 'gen') {
        try { startMusic(); } catch (e) {}
        setTimeout(() => { if (!AC || AC.state !== 'running') { stopMusic(); st.on = true; waitGesture(); } syncUI(); }, 300);
    } else if (st.track) {
        kick().then(ok => { if (!ok) waitGesture(); }).catch(() => { st.on = true; saveState(); waitGesture(); });
    }
})();

// ───────────────────────── Ölçü və animasiya ─────────────────────────
function resize() {
    const w = wrap.clientWidth, h = wrap.clientHeight;
    renderer.setSize(w, h); labels.setSize(w, h);
    camera.aspect = w / h; camera.updateProjectionMatrix();
}
new ResizeObserver(resize).observe(wrap); resize();

const clock = new THREE.Clock();
const color = new THREE.Color();
renderer.setAnimationLoop(() => {
    const dt = Math.min(clock.getDelta(), 0.1), t = clock.elapsedTime;
    agentObjs.forEach(o => updateAgent(o, dt, t));

    // fəaliyyət obyektləri
    const footy = bothPlaying('foos');
    foos.rods.forEach((r, i) => (r.rotation.y = footy ? Math.sin(t * 6 + i) * 0.9 : 0));
    foos.ball.position.x = footy ? Math.sin(t * 2.3) * 1.05 : 0;
    foos.ball.position.z = footy ? Math.sin(t * 3.7) * 0.5 : 0;
    const billiard = bothPlaying('pool');
    pool.light.intensity = billiard ? 2.2 : 0.4;
    pool.balls.forEach(b => {
        const u = b.userData;
        if (billiard) { b.position.x = THREE.MathUtils.clamp(u.home.x + Math.sin(t * 0.7 + u.ph) * u.r * 1.6, -1.35, 1.35); b.position.z = THREE.MathUtils.clamp(u.home.z + Math.cos(t * 0.9 + u.ph) * u.r * 0.7, -0.62, 0.62); }
        else b.position.lerp(u.home, 0.05);
    });
    const gamers = bothPlaying('ps');
    ps.screen.material.emissive.setHSL((t * 0.15) % 1, 0.8, 0.5);
    ps.screen.material.emissiveIntensity = gamers ? 0.9 + Math.sin(t * 7) * 0.2 : 0.05;
    ps.light.intensity = gamers ? 2.5 : 0;

    // girlyand və yolka
    blinkers.forEach(b => {
        if (b.star) { b.mesh.rotation.y = t * 0.8; b.mesh.material.emissiveIntensity = 1.8 + Math.sin(t * 3) * 0.6; return; }
        if (b.ornament) { b.mesh.material.emissiveIntensity = 0.7 + Math.max(0, Math.sin(t * 2 + b.phase)) * 1.2; return; }
        color.setHSL((b.hue + t * 0.1) % 1, 0.9, 0.55);
        b.mesh.material.color.copy(color); b.mesh.material.emissive.copy(color);
        b.mesh.material.emissiveIntensity = 0.6 + Math.max(0, Math.sin(t * 3 + b.phase)) * 1.4;
    });

    waveFlags(t);
    const posing = SPOTS.tree.list.some(p => p.taken);
    treeFlash.intensity = posing && (t % 5) < 0.12 ? 9 : 0;   // şəkil çəkilir — fləş

    // qar
    if (snow.visible) {
        const p = snowGeo.attributes.position.array;
        for (let i = 0; i < SNOW_N; i++) {
            p[i * 3 + 1] -= dt * (0.8 + (i % 7) * 0.12);
            p[i * 3] += Math.sin(t + i) * dt * 0.15;
            if (p[i * 3 + 1] < 0) p[i * 3 + 1] = 16;
        }
        snowGeo.attributes.position.needsUpdate = true;
    }
    controls.update();
    renderer.render(scene, camera);
    labels.render(scene, camera);
});
</script>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
@endpush
