<template>
    <main class="grid min-h-screen w-full grid-cols-1 gap-6 bg-neutral-950 bg-radial-[at_top] from-indigo-950 to-neutral-950 p-4 text-white md:h-screen md:grid-cols-[17rem_1fr] md:p-6">
        <aside class="order-last flex min-h-0 flex-col rounded-2xl border border-white/10 bg-white/5 p-4 md:order-first" aria-labelledby="history-title">
            <div class="mb-3 flex items-center justify-between">
                <h2 id="history-title" class="font-semibold">Generated Numbers</h2>
                <span class="text-sm text-neutral-400">{{ history.length }} {{ history.length === 1 ? 'draw' : 'draws' }}</span>
            </div>

            <p v-if="history.length === 0" class="rounded-xl border border-dashed border-white/15 px-3 py-6 text-center text-sm text-neutral-400">
                No draws yet. Your results will appear here.
            </p>

            <ol v-else class="flex min-h-0 flex-1 flex-col gap-2 overflow-y-auto">
                <li
                    v-for="(draw, i) in history"
                    :key="draw.id"
                    class="rounded-xl border p-3"
                    :class="i === 0 ? 'border-amber-400/50 bg-amber-400/10' : 'border-white/10 bg-white/5'"
                >
                    <span class="text-xs text-neutral-400">Draw #{{ draw.id }}</span>
                    <ul class="mt-2 grid grid-cols-6 gap-1">
                        <li
                            v-for="number in draw.numbers"
                            :key="number"
                            class="flex aspect-square items-center justify-center rounded-full text-xs font-bold tabular-nums"
                            :class="i === 0 ? 'bg-amber-300 text-neutral-900' : 'bg-white/10 text-white'"
                        >
                            {{ format(number) }}
                        </li>
                    </ul>
                </li>
            </ol>
        </aside>

        <section class="flex min-h-0 min-w-0 flex-col items-center justify-center-safe gap-4 md:overflow-y-auto">
            <header class="text-center">
                <h1 class="text-2xl md:text-4xl font-extrabold tracking-tight">Lucky Lottery Picker</h1>
                <p class="mt-1 text-neutral-400" aria-live="polite">{{ status }}</p>
            </header>

            <div class="@container relative aspect-[710/400] w-full max-w-[clamp(18rem,calc((100vh-15rem)*1.775),48rem)] shrink-0">
                <canvas
                    ref="canvas"
                    class="absolute inset-0 size-full"
                    role="img"
                    aria-label="Lottery drum with numbered balls"
                ></canvas>

                <ol aria-label="Drawn balls">
                    <li
                        v-for="(number, index) in numbers"
                        :key="index"
                        class="absolute aspect-square w-[16%] -translate-x-1/2 -translate-y-1/2"
                        :style="SLOT_POSITIONS[index]"
                    >
                        <span
                            class="flex size-full items-center justify-center rounded-full text-[5cqw] font-extrabold tabular-nums transition duration-300"
                            :class="number === null
                                ? ['border-2 border-dashed bg-white/5 text-white/30', index === rollingIndex ? 'border-amber-400 animate-pulse' : 'border-white/20']
                                : 'text-neutral-900 shadow-lg'"
                            :style="number === null ? null : { background: `radial-gradient(circle at 30% 30%, #fff, ${ballColor()} 60%)` }"
                        >
                            {{ number === null ? index + 1 : format(number) }}
                        </span>
                    </li>
                </ol>
            </div>

            <button
                type="button"
                class="w-full max-w-72 shrink-0 rounded-full bg-amber-400 py-4 text-lg font-bold text-neutral-900 shadow-lg shadow-amber-400/20 cursor-pointer transition hover:bg-amber-300 active:scale-95 disabled:cursor-not-allowed disabled:opacity-50 disabled:active:scale-100 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-amber-300"
                :disabled="isRolling"
                @click="isFinished ? reset() : generate()"
            >
                {{ isRolling ? 'Drawing...' : isFinished ? 'Start Over' : 'Generate Number' }}
            </button>
        </section>
    </main>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue';

const PICK_COUNT = 6;
const MAX_NUMBER = 58;

const SETTLE_WAIT = 3000;
const WIND_TIME = 10000;
const SUCK_TIME = 1500;
const ROLL_TIME = 2000;

const W = 710;
const H = 400;
const CENTER = { x: W / 2, y: 205 };
const DRUM_RADIUS = 150;
const BALL_RADIUS = 12.5;
const TUBE_TOP = { x: W / 2, y: 22 };
const GRID_COLUMNS = 8;
const GRID_GAP = 24;
const GRID_OFFSET_Y = -105;
const STILL_SPEED = 0.8;

const GRAVITY = 0.35;
const IDLE_DRAG = 0.995;
const WIND_DRAG = 0.985;
const PILE_Y = 20;
const JET_HALF_WIDTH = 130;
const JET_START_Y = -60;
const JET_BASE = 0.25;
const JET_RANDOM = 2.0;
const WIND_SIDE_PUSH = 0.1;
const WIND_JITTER_X = 3;
const WIND_JITTER_Y = 2.4;

const SLOTS = [
    { x: 17.5, y: 17 },
    { x: 8.5, y: 52 },
    { x: 17.5, y: 87 },
    { x: 82.5, y: 17 },
    { x: 91.5, y: 52 },
    { x: 82.5, y: 87 },
];
const SLOT_POSITIONS = SLOTS.map(slot => ({ left: `${slot.x}%`, top: `${slot.y}%` }));
const SLOT_RADIUS = (0.16 * W) / 2;

const allNumbers = Array.from({ length: MAX_NUMBER }, (_, i) => i + 1);

const numbers = ref(Array(PICK_COUNT).fill(null));
const usedNumbers = ref([]);

const history = ref([]);
const isRolling = ref(false);
const rollingIndex = ref(null);
const phase = ref('idle');
const canvas = ref(null);

let balls = [];
let released = false;
let run = null;
let frame = null;
let lastTime = null;

const isFinished = computed(() => MAX_NUMBER - usedNumbers.value.length < PICK_COUNT);

const status = computed(() => {
    if (phase.value === 'rest') return 'Letting the balls settle...';
    if (phase.value === 'wind') return `Wind is blowing - drawing ball ${(rollingIndex.value ?? 0) + 1} of ${PICK_COUNT}`;
    if (phase.value === 'finish') return 'The last ball is on its way';

    if (numbers.value[0] === null) {
        return `${PICK_COUNT} numbers from 1 to ${MAX_NUMBER}`;
    }

    return 'Your numbers are ready. Good luck!';
});

function ballColor() {
    return '#facc15';
}

function format(number) {
    return String(number).padStart(2, '0');
}

function slotPoint(index) {
    return { x: (SLOTS[index].x / 100) * W, y: (SLOTS[index].y / 100) * H };
}

function loadBalls() {
    const available = allNumbers.filter(num => !usedNumbers.value.includes(num));
    const rows = Math.ceil(available.length / GRID_COLUMNS);
    const firstRow = available.length - (rows - 1) * GRID_COLUMNS;
    const top = CENTER.y + GRID_OFFSET_Y;

    released = false;
    balls = available.map((number, i) => {
        const row = i < firstRow ? 0 : 1 + Math.floor((i - firstRow) / GRID_COLUMNS);
        const col = i < firstRow ? GRID_COLUMNS - firstRow + i : (i - firstRow) % GRID_COLUMNS;

        return {
            number,
            x: CENTER.x + (col - (GRID_COLUMNS - 1) / 2) * GRID_GAP,
            y: top + row * GRID_GAP,
            vx: 0,
            vy: 0,
            touch: false,
        };
    });
}

function runDraw(selected) {
    return new Promise(resolve => {
        run = { selected, stage: 'rest', elapsed: 0, still: 0, sinceSuck: 0, next: 0, flights: [], resolve };
        rollingIndex.value = 0;
        phase.value = 'rest';
    });
}

function update(ms) {
    if (!released) return;

    const winding = run?.stage === 'wind';

    for (const b of balls) {
        b.touch = false;
        b.vy += GRAVITY;

        if (winding) {
            const dx = b.x - CENTER.x;

            if (Math.abs(dx) < JET_HALF_WIDTH) {
                const depth = (b.y - (CENTER.y + JET_START_Y)) / (DRUM_RADIUS - JET_START_Y);
                const strength = Math.max(0, Math.min(1, depth));
                b.vy -= strength * (JET_BASE + Math.random() * JET_RANDOM);
            }

            if (b.y < CENTER.y) {
                b.vx += (dx === 0 ? Math.random() - 0.5 : Math.sign(dx)) * WIND_SIDE_PUSH;
            }

            b.vx += (Math.random() - 0.5) * WIND_JITTER_X;
            b.vy += (Math.random() - 0.5) * WIND_JITTER_Y;
        }

        const drag = winding ? WIND_DRAG : IDLE_DRAG;
        b.vx *= drag;
        b.vy *= drag;
        b.x += b.vx;
        b.y += b.vy;
    }

    for (let i = 0; i < balls.length; i++) {
        for (let j = i + 1; j < balls.length; j++) {
            const a = balls[i];
            const b = balls[j];
            const dx = b.x - a.x;
            const dy = b.y - a.y;
            const dist = Math.hypot(dx, dy);
            if (dist === 0 || dist >= BALL_RADIUS * 2) continue;

            a.touch = true;
            b.touch = true;

            const nx = dx / dist;
            const ny = dy / dist;
            const push = (BALL_RADIUS * 2 - dist) / 2;
            a.x -= nx * push;
            a.y -= ny * push;
            b.x += nx * push;
            b.y += ny * push;

            const speed = (b.vx - a.vx) * nx + (b.vy - a.vy) * ny;
            if (speed < 0) {
                const impulse = speed * 0.9;
                a.vx += nx * impulse;
                a.vy += ny * impulse;
                b.vx -= nx * impulse;
                b.vy -= ny * impulse;
            }
        }
    }

    const limit = DRUM_RADIUS - BALL_RADIUS;
    for (const b of balls) {
        const dx = b.x - CENTER.x;
        const dy = b.y - CENTER.y;
        const dist = Math.hypot(dx, dy);
        if (dist <= limit) continue;

        b.touch = true;

        const nx = dx / dist;
        const ny = dy / dist;
        b.x = CENTER.x + nx * limit;
        b.y = CENTER.y + ny * limit;
        const speed = b.vx * nx + b.vy * ny;
        if (speed > 0) {
            b.vx -= 1.7 * speed * nx;
            b.vy -= 1.7 * speed * ny;
        }
    }

    if (!winding) {
        for (const b of balls) {
            if (b.touch && b.y > CENTER.y + PILE_Y && Math.hypot(b.vx, b.vy) < 1.5) {
                b.vx *= 0.5;
                b.vy *= 0.5;
            }
        }
    }

    if (!run) return;
    run.elapsed += ms;

    if (run.stage === 'rest') {
        const still = run.elapsed > 600 && balls.every(b => Math.hypot(b.vx, b.vy) < STILL_SPEED);
        run.still = still ? run.still + ms : 0;
        if (run.still >= SETTLE_WAIT) {
            run.stage = 'wind';
            phase.value = 'wind';
        }
    } else if (run.stage === 'wind') {
        run.sinceSuck += ms;

        if (run.sinceSuck >= WIND_TIME) {
            const number = run.selected[run.next];
            const ball = balls.splice(balls.findIndex(b => b.number === number), 1)[0];
            run.flights.push({ index: run.next, number, from: { x: ball.x, y: ball.y }, elapsed: 0 });
            run.next++;
            run.sinceSuck = 0;

            if (run.next === PICK_COUNT) {
                run.stage = 'finish';
                phase.value = 'finish';
                rollingIndex.value = null;
            } else {
                rollingIndex.value = run.next;
            }
        }
    }

    for (const flight of run.flights) {
        flight.elapsed += ms;
        if (flight.elapsed >= SUCK_TIME + ROLL_TIME) {
            numbers.value[flight.index] = flight.number;
        }
    }
    run.flights = run.flights.filter(flight => flight.elapsed < SUCK_TIME + ROLL_TIME);

    if (run.stage === 'finish' && run.flights.length === 0) {
        const { resolve } = run;
        run = null;
        resolve();
    }
}

function drawSphere(ctx, x, y, radius, number) {
    const shade = ctx.createRadialGradient(x - radius / 3, y - radius / 3, radius / 10, x, y, radius);
    shade.addColorStop(0, '#ffffff');
    shade.addColorStop(0.65, ballColor());
    shade.addColorStop(1, '#44403c');

    ctx.fillStyle = shade;
    ctx.beginPath();
    ctx.arc(x, y, radius, 0, Math.PI * 2);
    ctx.fill();

    ctx.fillStyle = '#171717';
    ctx.font = `bold ${radius * 0.85}px sans-serif`;
    ctx.textAlign = 'center';
    ctx.textBaseline = 'middle';
    ctx.fillText(format(number), x, y + 1);
}

function flightPosition(flight) {
    if (flight.elapsed < SUCK_TIME) {
        const t = flight.elapsed / SUCK_TIME;
        const e = t * t * (3 - 2 * t);

        return {
            x: flight.from.x + (TUBE_TOP.x - flight.from.x) * e,
            y: flight.from.y + (TUBE_TOP.y - flight.from.y) * e,
            r: BALL_RADIUS,
        };
    }

    const t = Math.min((flight.elapsed - SUCK_TIME) / ROLL_TIME, 1);
    const e = t * t * (3 - 2 * t);
    const slot = slotPoint(flight.index);
    const control = { x: slot.x, y: TUBE_TOP.y + 10 };
    const u = 1 - e;

    return {
        x: u * u * TUBE_TOP.x + 2 * u * e * control.x + e * e * slot.x,
        y: u * u * TUBE_TOP.y + 2 * u * e * control.y + e * e * slot.y,
        r: BALL_RADIUS + (SLOT_RADIUS - BALL_RADIUS) * e ** 3,
    };
}

function render() {
    const el = canvas.value;
    if (!el) return;

    const width = Math.round(el.clientWidth * window.devicePixelRatio);
    const height = Math.round(el.clientHeight * window.devicePixelRatio);
    if (el.width !== width || el.height !== height) {
        el.width = width;
        el.height = height;
    }

    const ctx = el.getContext('2d');
    ctx.setTransform(width / W, 0, 0, height / H, 0, 0);
    ctx.clearRect(0, 0, W, H);

    const { x: cx, y: cy } = CENTER;

    ctx.fillStyle = '#b91c1c';
    ctx.beginPath();
    ctx.moveTo(cx - 140, H);
    ctx.quadraticCurveTo(cx - 120, cy + 105, cx - 55, cy + DRUM_RADIUS - 8);
    ctx.lineTo(cx + 55, cy + DRUM_RADIUS - 8);
    ctx.quadraticCurveTo(cx + 120, cy + 105, cx + 140, H);
    ctx.closePath();
    ctx.fill();
    ctx.fillStyle = '#f5f5f4';
    ctx.beginPath();
    ctx.moveTo(cx - 140, H);
    ctx.quadraticCurveTo(cx - 80, cy + 165, cx, cy + 165);
    ctx.quadraticCurveTo(cx + 80, cy + 165, cx + 140, H);
    ctx.closePath();
    ctx.fill();

    ctx.fillStyle = 'rgba(255,255,255,0.14)';
    ctx.fillRect(cx - 18, 0, 36, cy - DRUM_RADIUS + 8);
    ctx.strokeStyle = 'rgba(255,255,255,0.35)';
    ctx.lineWidth = 2;
    ctx.strokeRect(cx - 18, 0, 36, cy - DRUM_RADIUS + 8);

    for (const flight of run?.flights ?? []) {
        if (flight.elapsed < SUCK_TIME) continue;

        const slot = slotPoint(flight.index);
        ctx.beginPath();
        ctx.moveTo(TUBE_TOP.x, TUBE_TOP.y);
        ctx.quadraticCurveTo(slot.x, TUBE_TOP.y + 10, slot.x, slot.y);
        ctx.lineWidth = 16;
        ctx.lineCap = 'round';
        ctx.strokeStyle = 'rgba(255,255,255,0.12)';
        ctx.stroke();
        ctx.lineCap = 'butt';
    }

    const glass = ctx.createRadialGradient(cx - 50, cy - 60, 10, cx, cy, DRUM_RADIUS);
    glass.addColorStop(0, 'rgba(255,255,255,0.18)');
    glass.addColorStop(1, 'rgba(147,197,253,0.05)');
    ctx.beginPath();
    ctx.arc(cx, cy, DRUM_RADIUS, 0, Math.PI * 2);
    ctx.fillStyle = glass;
    ctx.fill();

    ctx.save();
    ctx.beginPath();
    ctx.arc(cx, cy, DRUM_RADIUS - 2, 0, Math.PI * 2);
    ctx.clip();

    ctx.fillStyle = 'rgba(120,120,120,0.28)';
    ctx.fillRect(cx - 112, cy - 118, 224, 232);

    if (run?.stage === 'wind') {
        ctx.strokeStyle = 'rgba(186,230,253,0.3)';
        ctx.lineWidth = 2;
        for (let i = 0; i < 7; i++) {
            const offset = (performance.now() / 5 + i * 41) % 110;
            ctx.beginPath();
            ctx.moveTo(cx - 90 + i * 30, cy + DRUM_RADIUS - offset);
            ctx.lineTo(cx - 90 + i * 30, cy + DRUM_RADIUS - offset - 22);
            ctx.stroke();
        }
    }
    ctx.restore();

    for (const b of balls) {
        drawSphere(ctx, b.x, b.y, BALL_RADIUS, b.number);
    }

    ctx.fillStyle = 'rgba(255,255,255,0.1)';
    ctx.fillRect(cx - 12, cy - DRUM_RADIUS + 8, 24, 70);

    ctx.lineWidth = 4;
    ctx.strokeStyle = 'rgba(255,255,255,0.4)';
    ctx.beginPath();
    ctx.arc(cx, cy, DRUM_RADIUS, 0, Math.PI * 2);
    ctx.stroke();
    ctx.lineWidth = 2;
    ctx.strokeStyle = 'rgba(255,255,255,0.25)';
    ctx.beginPath();
    ctx.arc(cx, cy, DRUM_RADIUS + 9, -0.9, 2.6);
    ctx.stroke();
    ctx.strokeStyle = 'rgba(255,255,255,0.35)';
    ctx.lineWidth = 6;
    ctx.beginPath();
    ctx.arc(cx, cy, DRUM_RADIUS - 14, 3.5, 4.3);
    ctx.stroke();

    for (const flight of run?.flights ?? []) {
        const drawn = flightPosition(flight);
        drawSphere(ctx, drawn.x, drawn.y, drawn.r, flight.number);
    }
}

function animate(time) {
    lastTime ??= time;
    let behind = Math.min(time - lastTime, 100);
    const step = 1000 / 60;

    while (behind >= step) {
        update(step);
        behind -= step;
    }

    lastTime = time - behind;
    render();
    frame = requestAnimationFrame(animate);
}

async function generate() {
    if (isRolling.value) return;
    isRolling.value = true;
    numbers.value = Array(PICK_COUNT).fill(null);
    released = true;

    const available = [...allNumbers];
    const selected = [];

    while (selected.length < PICK_COUNT) {
        const randomIndex = Math.floor(Math.random() * available.length);
        selected.push(available.splice(randomIndex, 1)[0]);
    }

    await runDraw(selected);

    history.value.unshift({
        id: history.value.length + 1,
        numbers: [...selected].sort((a, b) => a - b),
    });

    loadBalls();
    phase.value = 'idle';
    isRolling.value = false;
}

function reset() {
    numbers.value = Array(PICK_COUNT).fill(null);
    usedNumbers.value = [];
    history.value = [];
    loadBalls();
}

onMounted(() => {
    loadBalls();
    frame = requestAnimationFrame(animate);
});

onUnmounted(() => cancelAnimationFrame(frame));
</script>