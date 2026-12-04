<template>
    <main class="grid min-h-screen w-full grid-cols-1 gap-6 bg-neutral-950 bg-radial-[at_top] from-indigo-950 to-neutral-950 p-4 text-white md:h-screen md:grid-cols-[17rem_1fr] md:p-6">
        <!-- Left: history of draws, newest first (shown below the machine on phones) -->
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

        <!-- Right: title, draw machine and button -->
        <section class="flex min-h-0 min-w-0 flex-col items-center justify-center-safe gap-4 md:overflow-y-auto">
            <header class="text-center">
                <h1 class="text-2xl md:text-4xl font-extrabold tracking-tight">Lucky Lottery Picker</h1>
                <p class="mt-1 text-neutral-400" aria-live="polite">{{ status }}</p>
            </header>

            <!-- Drum in the middle, drawn balls 3 on the left and 3 on the right -->
            <div class="@container relative aspect-[710/400] w-full max-w-[clamp(18rem,calc((100vh-15rem)*1.775),48rem)] shrink-0">
                <canvas
                    ref="canvas"
                    class="absolute left-1/2 top-0 aspect-square h-full -translate-x-1/2"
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
                            :style="number === null ? null : { background: `radial-gradient(circle at 30% 30%, #fff, ${ballColor(number)} 60%)` }"
                        >
                            {{ number === null ? index + 1 : format(number) }}
                        </span>
                    </li>
                </ol>
            </div>

            <!-- Generate button -->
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
const PICK_DURATION = 5000; // total time for each ball (ms)
const LIFT_TIME = 700; // ball travels up the tube (ms)
const SHOW_TIME = 900; // ball is shown up close (ms)

// Drum geometry, in canvas units
const SIZE = 400;
const CENTER = { x: 200, y: 225 };
const DRUM_RADIUS = 170;
const BALL_RADIUS = 15;
const EXIT = { x: 200, y: 32 }; // where the drawn ball is shown

// Slots around the drum: 1-3 down the left side, 4-6 down the right
const SLOT_POSITIONS = [
    { left: '17.5%', top: '17%' },
    { left: '8.5%', top: '52%' },
    { left: '17.5%', top: '87%' },
    { left: '82.5%', top: '17%' },
    { left: '91.5%', top: '52%' },
    { left: '82.5%', top: '87%' },
];

const allNumbers = Array.from({ length: MAX_NUMBER }, (_, i) => i + 1);

const numbers = ref(Array(PICK_COUNT).fill(null)); // current draw
const usedNumbers = ref([]); // all numbers drawn so far

const history = ref([]); // finished draws, newest first
const isRolling = ref(false);
const rollingIndex = ref(null); // tray slot being drawn
const canvas = ref(null);

let balls = []; // balls inside the machine
let pick = null; // ball currently being drawn
let frame = null;
let lastTime = null;

// True when there aren't enough unused numbers for another draw
const isFinished = computed(() => MAX_NUMBER - usedNumbers.value.length < PICK_COUNT);

const status = computed(() => {
    if (rollingIndex.value !== null) {
        return `Drawing ball ${rollingIndex.value + 1} of ${PICK_COUNT}`;
    }

    if (numbers.value[0] === null) {
        return `${PICK_COUNT} numbers from 1 to ${MAX_NUMBER}`;
    }

    return 'Your numbers are ready. Good luck!';
});

function format(number) {
    return String(number).padStart(2, '0');
}

function ballColor(number) {
    const colors = ['#f87171', '#60a5fa', '#4ade80', '#fbbf24', '#c084fc', '#fb923c'];
    return colors[Math.floor((number - 1) / 10)];
}

// Put every unused ball back in the drum
function loadBalls() {
    balls = allNumbers
        .filter(num => !usedNumbers.value.includes(num))
        .map((number, i) => ({
            number,
            // stacked in rows near the bottom of the drum
            x: CENTER.x - 105 + (i % 8) * 30 + Math.random() * 4,
            y: CENTER.y + 120 - Math.floor(i / 8) * 30,
            vx: 0,
            vy: 0,
        }));
}

// Move one ball out of the drum; resolves when it reaches the tray
function drawBall(index, number) {
    return new Promise(resolve => {
        rollingIndex.value = index;
        pick = { index, number, elapsed: 0, ball: null, from: null, resolve };
    });
}

// Advance the animation by one 1/60s step
function update(ms) {
    const mixing = pick !== null;

    for (const b of balls) {
        b.vy += 0.35; // gravity

        if (mixing) {
            // air jet from the bottom, strongest in the middle
            if (b.y > CENTER.y + 60 && Math.abs(b.x - CENTER.x) < 100) {
                b.vy -= 1 + Math.random() * 2;
            }
            b.vx += (Math.random() - 0.5) * 1.6;
            b.vy += (Math.random() - 0.5) * 1.2;
        }

        const drag = mixing ? 0.985 : 0.95;
        b.vx *= drag;
        b.vy *= drag;
        b.x += b.vx;
        b.y += b.vy;
    }

    // ball-to-ball collisions
    for (let i = 0; i < balls.length; i++) {
        for (let j = i + 1; j < balls.length; j++) {
            const a = balls[i];
            const b = balls[j];
            const dx = b.x - a.x;
            const dy = b.y - a.y;
            const dist = Math.hypot(dx, dy);
            if (dist === 0 || dist >= BALL_RADIUS * 2) continue;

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

    // keep balls inside the drum
    const limit = DRUM_RADIUS - BALL_RADIUS;
    for (const b of balls) {
        const dx = b.x - CENTER.x;
        const dy = b.y - CENTER.y;
        const dist = Math.hypot(dx, dy);
        if (dist <= limit) continue;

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

    if (!pick) return;
    pick.elapsed += ms;

    // after mixing, take the winning ball out of the drum
    if (!pick.ball && pick.elapsed >= PICK_DURATION - LIFT_TIME - SHOW_TIME) {
        pick.ball = balls.splice(balls.findIndex(b => b.number === pick.number), 1)[0];
        pick.from = { x: pick.ball.x, y: pick.ball.y };
    }

    if (pick.elapsed >= PICK_DURATION) {
        const { index, number, resolve } = pick;
        numbers.value[index] = number;
        rollingIndex.value = null;
        pick = null;
        resolve();
    }
}

function drawSphere(ctx, x, y, radius, number) {
    const shade = ctx.createRadialGradient(x - radius / 3, y - radius / 3, radius / 10, x, y, radius);
    shade.addColorStop(0, '#ffffff');
    shade.addColorStop(0.65, ballColor(number));
    shade.addColorStop(1, '#44403c');

    ctx.fillStyle = shade;
    ctx.beginPath();
    ctx.arc(x, y, radius, 0, Math.PI * 2);
    ctx.fill();

    ctx.fillStyle = '#171717';
    ctx.font = `bold ${radius * 0.9}px sans-serif`;
    ctx.textAlign = 'center';
    ctx.textBaseline = 'middle';
    ctx.fillText(format(number), x, y + 1);
}

function render() {
    const el = canvas.value;
    const pixels = Math.round(el.clientWidth * window.devicePixelRatio);
    if (el.width !== pixels) {
        el.width = el.height = pixels;
    }

    const ctx = el.getContext('2d');
    ctx.setTransform(pixels / SIZE, 0, 0, pixels / SIZE, 0, 0);
    ctx.clearRect(0, 0, SIZE, SIZE);

    // outlet tube and glass drum
    ctx.fillStyle = 'rgba(255,255,255,0.1)';
    ctx.fillRect(CENTER.x - 22, 0, 44, CENTER.y - DRUM_RADIUS);
    ctx.beginPath();
    ctx.arc(CENTER.x, CENTER.y, DRUM_RADIUS, 0, Math.PI * 2);
    ctx.fillStyle = 'rgba(147,197,253,0.08)';
    ctx.fill();

    for (const b of balls) {
        drawSphere(ctx, b.x, b.y, BALL_RADIUS, b.number);
    }

    ctx.beginPath();
    ctx.arc(CENTER.x, CENTER.y, DRUM_RADIUS, 0, Math.PI * 2);
    ctx.strokeStyle = 'rgba(255,255,255,0.35)';
    ctx.lineWidth = 4;
    ctx.stroke();

    // winning ball: up the tube, then enlarged
    if (pick?.ball) {
        const since = pick.elapsed - (PICK_DURATION - LIFT_TIME - SHOW_TIME);
        const t = Math.min(since / LIFT_TIME, 1);
        const ease = t * t * (3 - 2 * t);
        const grow = Math.min(Math.max((since - LIFT_TIME) / 200, 0), 1);

        drawSphere(
            ctx,
            pick.from.x + (EXIT.x - pick.from.x) * ease,
            pick.from.y + (EXIT.y + grow * 12 - pick.from.y) * ease + grow * 12 * (1 - ease),
            BALL_RADIUS + grow * 27,
            pick.number,
        );
    }
}

function animate(time) {
    // fixed steps, so speed is the same on any screen refresh rate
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

    const available = allNumbers.filter(num => !usedNumbers.value.includes(num));
    const selected = [];

    while (selected.length < PICK_COUNT) {
        const randomIndex = Math.floor(Math.random() * available.length);
        selected.push(available.splice(randomIndex, 1)[0]);
    }

    // One ball at a time
    for (let i = 0; i < PICK_COUNT; i++) {
        await drawBall(i, selected[i]);
    }

    usedNumbers.value.push(...selected);
    history.value.unshift({
        id: history.value.length + 1,
        numbers: [...selected].sort((a, b) => a - b),
    });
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