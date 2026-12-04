<template>
    <main class="min-h-screen w-full flex flex-col items-center justify-center gap-10 md:gap-14 bg-neutral-950 bg-radial-[at_top] from-indigo-950 to-neutral-950 px-4 py-10 text-white">
        <header class="text-center">
            <h1 class="text-3xl md:text-5xl font-extrabold tracking-tight">Lucky Lottery Picker</h1>
            <p class="mt-3 text-neutral-400" aria-live="polite">{{ status }}</p>
        </header>

        <!-- Number boxes -->
        <section class="grid grid-cols-3 sm:grid-cols-6 gap-3 md:gap-6 w-full max-w-4xl">
            <div
                v-for="(number, index) in numbers"
                :key="index"
                class="aspect-square flex items-center justify-center rounded-2xl border bg-white/5 transition duration-300"
                :class="index === rollingIndex ? 'border-amber-400 scale-105 shadow-lg shadow-amber-400/40' : 'border-white/10'"
            >
                <span
                    class="flex size-3/4 items-center justify-center rounded-full text-3xl md:text-4xl font-extrabold tabular-nums"
                    :class="number === null
                        ? 'border-2 border-dashed border-white/20 text-white/30'
                        : 'bg-radial-[at_30%_30%] from-amber-100 via-amber-300 to-amber-500 text-neutral-900 shadow-lg'"
                >
                    {{ number === null ? '?' : format(number) }}
                </span>
            </div>
        </section>

        <!-- Generate button -->
        <button
            type="button"
            class="w-full max-w-72 rounded-full bg-amber-400 py-4 text-lg font-bold text-neutral-900 shadow-lg shadow-amber-400/20 cursor-pointer transition hover:bg-amber-300 active:scale-95 disabled:cursor-not-allowed disabled:opacity-50 disabled:active:scale-100 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-amber-300"
            :disabled="isRolling"
            @click="isFinished ? reset() : generate()"
        >
            {{ isRolling ? 'Picking...' : isFinished ? 'Start Over' : 'Generate Number' }}
        </button>

        <!-- History of draws, newest first -->
        <section class="w-full max-w-md" aria-labelledby="history-title">
            <div class="mb-3 flex items-center justify-between">
                <h2 id="history-title" class="font-semibold">Generated Numbers</h2>
                <span class="text-sm text-neutral-400">{{ history.length }} {{ history.length === 1 ? 'draw' : 'draws' }}</span>
            </div>

            <p v-if="history.length === 0" class="rounded-xl border border-dashed border-white/15 py-6 text-center text-sm text-neutral-400">
                No draws yet. Your results will appear here.
            </p>

            <ol v-else class="flex max-h-64 flex-col gap-2 overflow-y-auto">
                <li
                    v-for="(draw, i) in history"
                    :key="draw.id"
                    class="flex items-center justify-between gap-3 rounded-xl border px-4 py-3"
                    :class="i === 0 ? 'border-amber-400/50 bg-amber-400/10' : 'border-white/10 bg-white/5'"
                >
                    <span class="shrink-0 text-sm text-neutral-400">#{{ draw.id }}</span>
                    <ul class="flex flex-wrap justify-end gap-1.5 sm:gap-2">
                        <li
                            v-for="number in draw.numbers"
                            :key="number"
                            class="flex size-9 items-center justify-center rounded-full text-sm font-bold tabular-nums"
                            :class="i === 0 ? 'bg-amber-300 text-neutral-900' : 'bg-white/10 text-white'"
                        >
                            {{ format(number) }}
                        </li>
                    </ul>
                </li>
            </ol>
        </section>
    </main>
</template>

<script setup>
import { ref, computed, onUnmounted } from 'vue';

const PICK_COUNT = 6;
const MAX_NUMBER = 58;
const ROLL_DURATION = 5000; // how long each box rolls (ms)
const ROLL_SPEED = 50; // time between number changes (ms)

const allNumbers = Array.from({ length: MAX_NUMBER }, (_, i) => i + 1);

const numbers = ref(Array(PICK_COUNT).fill(null)); // current draw
const usedNumbers = ref([]); // all numbers drawn so far

const history = ref([]); // finished draws, newest first
const isRolling = ref(false);
const rollingIndex = ref(null); // box that is currently rolling
let timer = null;

// True when there aren't enough unused numbers for another draw
const isFinished = computed(() => MAX_NUMBER - usedNumbers.value.length < PICK_COUNT);

const status = computed(() => {
    if (rollingIndex.value !== null) {
        return `Picking number ${rollingIndex.value + 1} of ${PICK_COUNT}`;
    }

    if (numbers.value[0] === null) {
        return `${PICK_COUNT} numbers from 1 to ${MAX_NUMBER}`;
    }

    return 'Your numbers are ready. Good luck!';
});

function format(number) {
    return String(number).padStart(2, '0');
}

// Count from 1 to MAX_NUMBER (looping) in one box, then stop on the picked number
function roll(index, finalNumber) {
    return new Promise(resolve => {
        const start = Date.now();
        let current = 1;
        rollingIndex.value = index;
        numbers.value[index] = current;

        timer = setInterval(() => {
            if (Date.now() - start >= ROLL_DURATION) {
                clearInterval(timer);
                numbers.value[index] = finalNumber;
                rollingIndex.value = null;
                resolve();
                return;
            }

            current = (current % MAX_NUMBER) + 1;
            numbers.value[index] = current;
        }, ROLL_SPEED);
    });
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

    // One box at a time
    for (let i = 0; i < PICK_COUNT; i++) {
        await roll(i, selected[i]);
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
}

onUnmounted(() => clearInterval(timer));
</script>