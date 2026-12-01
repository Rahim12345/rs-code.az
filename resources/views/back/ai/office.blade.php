@extends('back.layouts.master')
@section('title', '3D Ofis')

@push('styles')
<style>
    #office-wrap { position: relative; height: calc(100vh - 150px); min-height: 520px; border-radius: 16px; overflow: hidden; background: #0b1220; }
    #office-canvas { position: absolute; inset: 0; z-index: 0; isolation: isolate; }
    .agent-label { pointer-events: auto; cursor: pointer; transform: translateY(-6px); text-align: center; font-family: Inter, sans-serif; user-select: none; }
    .agent-label .tag { display: inline-flex; align-items: center; gap: 6px; padding: 4px 9px; border-radius: 999px; background: rgba(15, 23, 42, .82); border: 1px solid rgba(255,255,255,.14); color: #fff; font-size: 12px; font-weight: 600; white-space: nowrap; backdrop-filter: blur(4px); }
    .agent-label .role { display: block; margin-top: 3px; font-size: 10px; max-width: 130px; margin-left: auto; margin-right: auto; overflow: hidden; text-overflow: ellipsis; color: #cbd5e1; white-space: nowrap; text-shadow: 0 1px 3px #000; }
    .agent-label .dot { width: 8px; height: 8px; border-radius: 50%; background: #64748b; }
    .agent-label .dot.busy { background: #f59e0b; box-shadow: 0 0 8px #f59e0b; animation: pulse 1.2s infinite; }
    .agent-label .dot.queued { background: #38bdf8; }
    .agent-label .dot.idle { background: #22c55e; }
    .dept-label { font-family: Inter, sans-serif; font-size: 13px; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; color: rgba(255,255,255,.55); white-space: nowrap; pointer-events: none; }
    @keyframes pulse { 50% { opacity: .35; } }
    #agent-panel { position: absolute; z-index: 20; top: 16px; right: 16px; width: 320px; max-height: calc(100% - 32px); overflow-y: auto; background: rgba(255,255,255,.97); border-radius: 14px; box-shadow: 0 20px 50px rgba(0,0,0,.35); padding: 18px; display: none; }
    #office-legend { position: absolute; z-index: 10; left: 16px; bottom: 16px; background: rgba(15,23,42,.8); color: #e2e8f0; border-radius: 12px; padding: 10px 14px; font-size: 12px; line-height: 1.8; }
    #office-hint { position: absolute; z-index: 10; left: 16px; top: 16px; background: rgba(15,23,42,.75); color: #cbd5e1; border-radius: 10px; padding: 8px 12px; font-size: 12px; }
    #office-tools { position: absolute; z-index: 10; right: 16px; bottom: 16px; display: flex; gap: 8px; }
    #office-tools button { display: inline-flex; align-items: center; gap: 7px; background: rgba(15,23,42,.85); color: #e2e8f0; border: 1px solid rgba(255,255,255,.15); border-radius: 10px; padding: 8px 12px; font-size: 12.5px; font-weight: 600; }
    #office-tools button:hover { background: rgba(79,70,229,.9); }
    #office-tools button.on { background: rgba(79,70,229,.9); border-color: rgba(165,180,252,.6); }
    #office-fs-clock { display: none; position: absolute; z-index: 10; left: 50%; top: 16px; transform: translateX(-50%); background: rgba(15,23,42,.8); color: #e2e8f0; border-radius: 10px; padding: 6px 14px; font-size: 13px; font-weight: 600; }
    #office-wrap:fullscreen { height: 100vh; border-radius: 0; }
    #office-wrap:fullscreen #office-fs-clock { display: block; }
</style>
@endpush

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3 mb-4">
    <div>
        <h1 class="text-xl font-bold text-gray-900">RS-CODE AI — 3D Ofis</h1>
        <p class="text-sm text-gray-500 mt-0.5">Şöbələr, agentlər və onların canlı işi (hər 20 saniyədə yenilənir)</p>
    </div>
    <div class="flex items-center gap-3">
        <span class="text-xs text-gray-400">Yenilənib: <span id="office-time">—</span></span>
        <a href="/admin/ai-tasks" class="btn-outline"><i class="fa-solid fa-list-check"></i> Tapşırıqlar</a>
    </div>
</div>

<div id="office-wrap">
    <div id="office-canvas"></div>
    <div id="office-hint"><i class="fa-solid fa-computer-mouse"></i> Sürüşdür: fırlat · təkər: yaxınlaş · agentə klik: ətraflı</div>
    <div id="office-legend">
        <div><span style="color:#f59e0b">●</span> İşləyir</div>
        <div><span style="color:#38bdf8">●</span> Növbədə tapşırıq var</div>
        <div><span style="color:#22c55e">●</span> Boşdur</div>
    </div>
    <div id="agent-panel"></div>
    <div id="office-fs-clock">RS-CODE AI · <span id="office-fs-time">—</span></div>
    <div id="office-tools">
        <button type="button" id="btn-rotate" title="Ofisi avtomatik fırlat"><i class="fa-solid fa-rotate"></i> Fırlat</button>
        <button type="button" id="btn-fullscreen" title="Tam ekran (F)"><i class="fa-solid fa-expand"></i> <span>Tam ekran</span></button>
    </div>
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
// Şöbə zonaları: mərkəz (x,z), sütun sayı, döşəmə rəngi
const ZONES = {
    rehberlik: { x: 0,   z: -9.5, cols: 2, floor: 0x3b2f1e, glass: true },
    destek:    { x: -15, z: 3,    cols: 3, floor: 0x12324a },
    mehsul:    { x: 0,   z: 3,    cols: 3, floor: 0x0f3b2e },
    marketinq: { x: 14,  z: 3,    cols: 2, floor: 0x3a1631 },
    texniki:   { x: 14,  z: -9,   cols: 2, floor: 0x2a2147 },
};
const SX = 4.3, SZ = 4.2; // masalar arası məsafə

const wrap = document.getElementById('office-wrap');
const box = document.getElementById('office-canvas');
const panel = document.getElementById('agent-panel');

// ── Səhnə ──
const scene = new THREE.Scene();
scene.background = new THREE.Color(0x0b1220);
scene.fog = new THREE.Fog(0x0b1220, 45, 90);

const camera = new THREE.PerspectiveCamera(42, 1, 0.1, 200);
camera.position.set(0, 31, 34);

const renderer = new THREE.WebGLRenderer({ antialias: true });
renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
renderer.shadowMap.enabled = true;
renderer.shadowMap.type = THREE.PCFSoftShadowMap;
box.appendChild(renderer.domElement);

const labels = new CSS2DRenderer();
labels.domElement.style.position = 'absolute';
labels.domElement.style.inset = '0';
labels.domElement.style.pointerEvents = 'none';
box.appendChild(labels.domElement);

const controls = new OrbitControls(camera, renderer.domElement);
controls.target.set(0, 0, -2);
controls.enableDamping = true;
controls.maxPolarAngle = Math.PI / 2.15;
controls.minDistance = 8;
controls.maxDistance = 60;

scene.add(new THREE.HemisphereLight(0xbfd7ff, 0x1a1a2e, 0.9));
const sun = new THREE.DirectionalLight(0xffffff, 1.1);
sun.position.set(12, 28, 14);
sun.castShadow = true;
sun.shadow.mapSize.set(2048, 2048);
Object.assign(sun.shadow.camera, { left: -30, right: 30, top: 30, bottom: -30 });
scene.add(sun);

// ── Bina ──
const mat = (c, o = {}) => new THREE.MeshStandardMaterial({ color: c, roughness: 0.75, ...o });
const floor = new THREE.Mesh(new THREE.PlaneGeometry(64, 38), mat(0x1e293b));
floor.rotation.x = -Math.PI / 2; floor.receiveShadow = true;
scene.add(floor);
const grid = new THREE.GridHelper(64, 32, 0x334155, 0x253246);
grid.position.y = 0.01; scene.add(grid);

// arxa və yan divarlar
const wallMat = mat(0x22304a);
[[0, 2, -19, 64, 4, 0.3], [-32, 2, 0, 0.3, 4, 38], [32, 2, 0, 0.3, 4, 38]].forEach(([x, y, z, w, h, d]) => {
    const m = new THREE.Mesh(new THREE.BoxGeometry(w, h, d), wallMat);
    m.position.set(x, y, z); m.receiveShadow = true; scene.add(m);
});
// divarda loqo lövhəsi
const sign = document.createElement('div');
sign.className = 'dept-label';
sign.style.cssText = 'font-size:22px;color:#34d399;letter-spacing:.2em';
sign.textContent = 'RS-CODE AI';
const signObj = new CSS2DObject(sign); signObj.position.set(0, 3.2, -18.7); scene.add(signObj);

function addLabel(text, x, z) {
    const el = document.createElement('div'); el.className = 'dept-label'; el.textContent = text;
    const o = new CSS2DObject(el); o.position.set(x, 0.05, z); scene.add(o);
}

function zoneSize(n, cols) {
    const rows = Math.max(1, Math.ceil(n / cols));
    return { w: cols * SX + 1.4, d: rows * SZ + 1.6, rows };
}

// ── Mebel və agent ──
const skin = mat(0xf1c6a0, { roughness: 0.6 });
const deskMat = mat(0x8b6b4a, { roughness: 0.5 });
const metal = mat(0x2b2f36, { metalness: 0.6, roughness: 0.4 });
const chairMat = mat(0x111827);

function makeDesk() {
    const g = new THREE.Group();
    const top = new THREE.Mesh(new THREE.BoxGeometry(2.2, 0.12, 1.1), deskMat);
    top.position.y = 0.78; top.castShadow = top.receiveShadow = true; g.add(top);
    [[-1, -0.45], [1, -0.45], [-1, 0.45], [1, 0.45]].forEach(([x, z]) => {
        const leg = new THREE.Mesh(new THREE.BoxGeometry(0.07, 0.78, 0.07), metal);
        leg.position.set(x, 0.39, z); g.add(leg);
    });
    return g;
}

function makeComputer(color) {
    const g = new THREE.Group();
    const stand = new THREE.Mesh(new THREE.BoxGeometry(0.08, 0.32, 0.08), metal);
    stand.position.y = 1.0; g.add(stand);
    const frame = new THREE.Mesh(new THREE.BoxGeometry(1.15, 0.7, 0.06), metal);
    frame.position.y = 1.45; frame.castShadow = true; g.add(frame);
    const screenMat = new THREE.MeshStandardMaterial({ color: 0x0f172a, emissive: new THREE.Color(color), emissiveIntensity: 0.15 });
    const screen = new THREE.Mesh(new THREE.PlaneGeometry(1.05, 0.6), screenMat);
    screen.position.set(0, 1.45, 0.035); g.add(screen);
    const kb = new THREE.Mesh(new THREE.BoxGeometry(0.75, 0.03, 0.25), mat(0x374151));
    kb.position.set(0, 0.86, 0.38); g.add(kb);
    const light = new THREE.PointLight(new THREE.Color(color), 0, 2.5);
    light.position.set(0, 1.45, 0.5); g.add(light);
    return { group: g, screenMat, light };
}

function makeAgent(color) {
    const g = new THREE.Group();
    const body = new THREE.Mesh(new THREE.CapsuleGeometry(0.32, 0.55, 6, 14), mat(color, { roughness: 0.55 }));
    body.position.y = 1.15; body.castShadow = true; g.add(body);
    const head = new THREE.Mesh(new THREE.SphereGeometry(0.26, 20, 16), skin);
    head.position.y = 1.85; head.castShadow = true; g.add(head);
    const hair = new THREE.Mesh(new THREE.SphereGeometry(0.27, 20, 16, 0, Math.PI * 2, 0, Math.PI / 2.1), mat(0x1f1308));
    hair.position.y = 1.88; g.add(hair);
    const seat = new THREE.Mesh(new THREE.BoxGeometry(0.75, 0.1, 0.7), chairMat);
    seat.position.y = 0.55; g.add(seat);
    const back = new THREE.Mesh(new THREE.BoxGeometry(0.75, 0.85, 0.1), chairMat);
    back.position.set(0, 1.0, -0.38); g.add(back);
    const post = new THREE.Mesh(new THREE.CylinderGeometry(0.05, 0.05, 0.5), metal);
    post.position.y = 0.27; g.add(post);
    return { group: g, body, head };
}

// ── Agentləri yerləşdir ──
const agentObjs = new Map();   // id → {...}
const clickables = [];

function buildOffice(agents) {
    const byDept = {};
    agents.forEach(a => (byDept[a.department] ??= []).push(a));

    Object.entries(byDept).forEach(([dept, list]) => {
        const zone = ZONES[dept] ?? { x: 0, z: 10, cols: 3, floor: 0x1f2937 };
        const { w, d, rows } = zoneSize(list.length, zone.cols);

        const rug = new THREE.Mesh(new THREE.PlaneGeometry(w, d), mat(zone.floor, { roughness: 0.95 }));
        rug.rotation.x = -Math.PI / 2; rug.position.set(zone.x, 0.02, zone.z); rug.receiveShadow = true;
        scene.add(rug);
        if (zone.glass) {
            const glass = new THREE.MeshStandardMaterial({ color: 0x9ad1ff, transparent: true, opacity: 0.12, roughness: 0.1 });
            [[0, d / 2, w, 0.05], [-w / 2, 0, 0.05, d], [w / 2, 0, 0.05, d]].forEach(([dx, dz, gw, gd]) => {
                const pane = new THREE.Mesh(new THREE.BoxGeometry(gw, 2.4, gd), glass);
                pane.position.set(zone.x + dx, 1.2, zone.z + dz); scene.add(pane);
            });
        }
        addLabel(DEPTS[dept] ?? dept, zone.x, zone.z + d / 2 + 0.6);

        list.forEach((a, i) => {
            const col = i % zone.cols, row = Math.floor(i / zone.cols);
            const colsInRow = Math.min(zone.cols, list.length - row * zone.cols);
            const x = zone.x + (col - (colsInRow - 1) / 2) * SX;
            const z = zone.z + (row - (rows - 1) / 2) * SZ;

            const station = new THREE.Group();
            station.position.set(x, 0, z);
            // agent kameraya baxır, monitor onun qarşısında
            const desk = makeDesk(); desk.position.z = 0.55; station.add(desk);
            const pc = makeComputer(a.color); pc.group.position.z = 0.75; pc.group.rotation.y = Math.PI; station.add(pc.group);
            const person = makeAgent(a.color); person.group.position.z = -0.35; station.add(person.group);
            scene.add(station);

            const el = document.createElement('div');
            el.className = 'agent-label';
            el.innerHTML = `<span class="tag"><span class="dot"></span>${a.name}</span><span class="role">${a.role}</span>`;
            el.addEventListener('click', () => showPanel(a.id));
            const lbl = new CSS2DObject(el); lbl.position.set(0, 2.55, -0.35); station.add(lbl);

            [person.body, person.head].forEach(m => { m.userData.agentId = a.id; clickables.push(m); });
            agentObjs.set(a.id, { data: a, station, pc, person, el, phase: Math.random() * 6 });
        });
    });
}

// ── Panel ──
const esc = s => String(s ?? '').replace(/[&<>"]/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]));
function showPanel(id) {
    const o = agentObjs.get(id); if (!o) return;
    const a = o.data;
    const st = { busy: ['İşləyir', '#f59e0b'], queued: ['Növbədə tapşırıq var', '#38bdf8'], idle: ['Boşdur', '#22c55e'] }[a.status];
    panel.innerHTML = `
        <div style="display:flex;justify-content:space-between;align-items:start;gap:8px">
            <div>
                <div style="font-size:18px;font-weight:700;color:#0f172a">${esc(a.name)}</div>
                <div style="font-size:13px;color:#475569">${esc(a.role)} · ${esc(a.departmentName)}</div>
            </div>
            <button id="panel-close" style="color:#94a3b8;font-size:18px">&times;</button>
        </div>
        <div style="margin-top:10px;display:inline-flex;align-items:center;gap:6px;font-size:12px;font-weight:600;color:${st[1]}">
            <span style="width:8px;height:8px;border-radius:50%;background:${st[1]}"></span>${st[0]}
        </div>
        <p style="margin-top:12px;font-size:13px;color:#334155;line-height:1.55">${esc(a.specialization)}</p>
        <div style="margin-top:12px;font-size:11px;font-weight:700;color:#64748b;text-transform:uppercase">Şirkətlər</div>
        <div style="margin-top:6px;display:flex;flex-wrap:wrap;gap:6px">${(a.companies || []).map(c => `<span style="font-size:11.5px;background:#eef2ff;color:#4338ca;border-radius:999px;padding:3px 9px">${esc(c)}</span>`).join('')}</div>
        ${a.skills?.length ? `<div style="margin-top:12px;font-size:11px;font-weight:700;color:#64748b;text-transform:uppercase">İcazə kartları</div>
        <div style="margin-top:6px;font-size:12px;color:#475569;font-family:monospace">${a.skills.map(esc).join(', ')}</div>` : ''}
        <div style="margin-top:14px;font-size:11px;font-weight:700;color:#64748b;text-transform:uppercase">Cari tapşırıq</div>
        ${a.current ? `<div style="margin-top:6px;padding:10px;border-radius:10px;background:#fffbeb;border:1px solid #fde68a">
            <div style="font-size:13px;font-weight:600;color:#0f172a">${esc(a.current.title)}</div>
            <div style="font-size:12px;color:#64748b;margin-top:3px">${esc(a.current.company)}${a.current.client ? ' · ' + esc(a.current.client) : ''} · ${esc(a.current.status)} · ${esc(a.current.since)}</div>
        </div>` : `<div style="margin-top:6px;font-size:13px;color:#94a3b8">Yoxdur</div>`}
        <div style="margin-top:14px;display:grid;grid-template-columns:repeat(3,1fr);gap:8px;text-align:center">
            <div style="background:#f8fafc;border-radius:10px;padding:8px"><div style="font-size:16px;font-weight:700">${a.queue}</div><div style="font-size:11px;color:#64748b">Növbədə</div></div>
            <div style="background:#f8fafc;border-radius:10px;padding:8px"><div style="font-size:16px;font-weight:700">${a.doneToday}</div><div style="font-size:11px;color:#64748b">Bu gün</div></div>
            <div style="background:#f8fafc;border-radius:10px;padding:8px"><div style="font-size:16px;font-weight:700">${a.doneAll}</div><div style="font-size:11px;color:#64748b">Cəmi</div></div>
        </div>
        <a href="/admin/ai-tasks?agent=${a.id}" style="display:block;margin-top:14px;text-align:center;font-size:13px;font-weight:600;color:#4f46e5">Bütün tapşırıqları →</a>`;
    panel.style.display = 'block';
    document.getElementById('panel-close').onclick = () => (panel.style.display = 'none');
}

// klik → agent
const ray = new THREE.Raycaster(), mouse = new THREE.Vector2();
renderer.domElement.addEventListener('click', e => {
    const r = renderer.domElement.getBoundingClientRect();
    mouse.set(((e.clientX - r.left) / r.width) * 2 - 1, -((e.clientY - r.top) / r.height) * 2 + 1);
    ray.setFromCamera(mouse, camera);
    const hit = ray.intersectObjects(clickables)[0];
    if (hit) showPanel(hit.object.userData.agentId);
});

// ── Canlı vəziyyət ──
function applyState(agents) {
    agents.forEach(a => {
        const o = agentObjs.get(a.id); if (!o) return;
        o.data = a;
        o.el.querySelector('.dot').className = 'dot ' + a.status;
        const on = a.status === 'busy' ? 1.1 : a.status === 'queued' ? 0.5 : 0.12;
        o.pc.screenMat.emissiveIntensity = on;
        o.pc.light.intensity = a.status === 'busy' ? 2.2 : a.status === 'queued' ? 0.8 : 0;
    });
}
async function poll(first = false) {
    try {
        const res = await fetch('/admin/ai-office/state', { headers: { Accept: 'application/json' } });
        const json = await res.json();
        if (first) buildOffice(json.agents);
        applyState(json.agents);
        document.getElementById('office-time').textContent = json.time;
        document.getElementById('office-fs-time').textContent = json.time;
    } catch (e) { console.warn('ofis vəziyyəti alınmadı', e); }
}
poll(true);
setInterval(poll, 20000);

// ── Tam ekran və avtomatik fırlanma ──
const fsBtn = document.getElementById('btn-fullscreen');
function toggleFullscreen() {
    if (document.fullscreenElement) document.exitFullscreen();
    else wrap.requestFullscreen?.().catch(() => {});
}
fsBtn.addEventListener('click', toggleFullscreen);
document.addEventListener('fullscreenchange', () => {
    const on = document.fullscreenElement === wrap;
    fsBtn.querySelector('i').className = 'fa-solid ' + (on ? 'fa-compress' : 'fa-expand');
    fsBtn.querySelector('span').textContent = on ? 'Çıx' : 'Tam ekran';
});
document.addEventListener('keydown', e => {
    if ((e.key === 'f' || e.key === 'F') && !e.target.closest('input, textarea, select')) toggleFullscreen();
});
const rotBtn = document.getElementById('btn-rotate');
rotBtn.addEventListener('click', () => {
    controls.autoRotate = !controls.autoRotate;
    controls.autoRotateSpeed = 0.6;
    rotBtn.classList.toggle('on', controls.autoRotate);
});

// ── Ölçü və animasiya ──
function resize() {
    const w = wrap.clientWidth, h = wrap.clientHeight;
    renderer.setSize(w, h); labels.setSize(w, h);
    camera.aspect = w / h; camera.updateProjectionMatrix();
}
new ResizeObserver(resize).observe(wrap); resize();

const clock = new THREE.Clock();
renderer.setAnimationLoop(() => {
    const t = clock.getElapsedTime();
    agentObjs.forEach(o => {
        const busy = o.data.status === 'busy';
        o.person.head.position.y = 1.85 + (busy ? Math.sin(t * 6 + o.phase) * 0.025 : Math.sin(t * 1.2 + o.phase) * 0.01);
        o.person.head.rotation.y = busy ? Math.sin(t * 2 + o.phase) * 0.15 : Math.sin(t * 0.4 + o.phase) * 0.5;
        if (busy) o.pc.screenMat.emissiveIntensity = 0.9 + Math.sin(t * 8 + o.phase) * 0.15;
    });
    controls.update();
    renderer.render(scene, camera);
    labels.render(scene, camera);
});
</script>
@endsection
