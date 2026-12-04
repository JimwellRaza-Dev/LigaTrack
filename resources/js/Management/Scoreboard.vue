<template>
    <main class="mx-auto flex min-h-screen max-w-7xl flex-col px-4 py-6 sm:px-8 lg:py-10">
        <div class="grid flex-1 grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-[minmax(16rem,1fr)_minmax(0,1.4fr)_minmax(16rem,1fr)] lg:items-start lg:gap-8">
            <!-- Team 1 -->
            <div class="order-2 min-w-0 lg:order-1">
                <Team_Panel
                    :team="teams[0]"
                    :leading="leader === 0"
                    @add="(id, pts) => addScore(teams[0], id, pts)"
                    @undo="(id) => undoScore(teams[0], id)"
                    :team-fouls="teams[0].fouls[periodIndex]"
                    :quarter="periodIndex + 1"
                    :quarter-index="periodIndex"
                    :timeouts-per-quarter="timeoutsPerQuarter"
                    @player-foul="(id, d) => playerFoul(teams[0], id, d)"
                    @team-foul="(n) => setTeamFouls(teams[0], n)"
                    @timeout="(q, i) => toggleTimeout(teams[0], q, i)"
                />
            </div>

            <!-- Center -->
            <div class="order-1 flex min-w-0 flex-col items-center gap-6 sm:col-span-2 sm:gap-8 lg:order-2 lg:col-span-1 lg:pt-4">
                <!-- Scores -->
                <div class="grid w-full grid-cols-[1fr_auto_1fr] items-center">
                    <p
                        class="text-center text-6xl font-bold tabular-nums transition-colors sm:text-7xl xl:text-8xl"
                        :class="leader === 0 ? 'text-primary' : 'text-text'"
                        aria-label="Team 1 score"
                    >
                        {{ totals[0] }}
                    </p>
                    <div class="mx-3 h-20 w-px bg-border sm:mx-6 sm:h-28" aria-hidden="true"></div>
                    <p
                        class="text-center text-6xl font-bold tabular-nums transition-colors sm:text-7xl xl:text-8xl"
                        :class="leader === 1 ? 'text-primary' : 'text-text'"
                        aria-label="Team 2 score"
                    >
                        {{ totals[1] }}
                    </p>
                </div>

                <!-- Possession + quarter -->
                <div class="flex items-center gap-5 sm:gap-8">
                    <button
                        type="button"
                        aria-label="Possession: Team 1"
                        :aria-pressed="possession === 'left'"
                        class="rounded-md p-1 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
                        @click="possession = 'left'"
                    >
                        <svg viewBox="0 0 48 40" class="h-9 w-11 transition-colors" :class="possession === 'left' ? 'text-primary' : 'text-border'" fill="currentColor">
                            <path d="M2 20 46 2v36z" stroke="currentColor" stroke-width="3" stroke-linejoin="round" />
                        </svg>
                    </button>

                    <!-- Tap to move to the next quarter -->
                    <button
                        type="button"
                        title="Tap for next quarter"
                        :aria-label="`${period} quarter. Tap for next quarter`"
                        class="flex min-w-20 items-center justify-center gap-1.5 rounded-full border border-border bg-surface px-5 py-1.5 text-xl font-semibold hover:border-primary focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
                        @click="nextPeriod"
                    >
                        {{ period }}
                        <svg viewBox="0 0 16 16" class="size-3.5 text-muted" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m6 3 5 5-5 5" />
                        </svg>
                    </button>

                    <button
                        type="button"
                        aria-label="Possession: Team 2"
                        :aria-pressed="possession === 'right'"
                        class="rounded-md p-1 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
                        @click="possession = 'right'"
                    >
                        <svg viewBox="0 0 48 40" class="h-9 w-11 transition-colors" :class="possession === 'right' ? 'text-primary' : 'text-border'" fill="currentColor">
                            <path d="M46 20 2 2v36z" stroke="currentColor" stroke-width="3" stroke-linejoin="round" />
                        </svg>
                    </button>
                </div>

                <p class="text-6xl font-bold tabular-nums tracking-tight sm:text-7xl xl:text-8xl" aria-label="Game clock">
                    {{ clock }}
                </p>

                <p
                    class="flex size-20 items-center justify-center rounded-2xl border-2 border-error text-4xl font-bold tabular-nums text-error"
                    aria-label="Shot clock"
                >
                    {{ shotClock }}
                </p>
            </div>

            <!-- Team 2 -->
            <div class="order-3 min-w-0">
                <Team_Panel
                    :team="teams[1]"
                    :leading="leader === 1"
                    @add="(id, pts) => addScore(teams[1], id, pts)"
                    @undo="(id) => undoScore(teams[1], id)"
                    :team-fouls="teams[1].fouls[periodIndex]"
                    :quarter="periodIndex + 1"
                    :quarter-index="periodIndex"
                    :timeouts-per-quarter="timeoutsPerQuarter"
                    @player-foul="(id, d) => playerFoul(teams[1], id, d)"
                    @team-foul="(n) => setTeamFouls(teams[1], n)"
                    @timeout="(q, i) => toggleTimeout(teams[1], q, i)"
                />
            </div>
        </div>
    </main>
</template>

<script setup>
import { computed, reactive, ref } from 'vue';
import Team_Panel from './Team_Panel.vue';

const timeoutsPerQuarter = 2;

const teams = reactive([
    {
        id: 1,
        name: 'Team Name 1',
        fouls: [3, 4, 3, 0], 
        timeouts: [[], [], ['07:33'], []], 
        players: [
            { id: 101, number: 45, name: 'Raza Jimwell', score: 23, fouls: 2, history: [] },
            { id: 102, number: 7, name: 'Marco Dela Cruz', score: 14, fouls: 1, history: [] },
            { id: 103, number: 11, name: 'Ken Alonzo', score: 8, fouls: 0, history: [] },
        ],
    },
    {
        id: 2,
        name: 'Team Name 2',
        fouls: [2, 5, 2, 0],
        timeouts: [[], [], ['05:10', '02:41'], []],
        players: [
            { id: 201, number: 45, name: 'Raza Jimwell', score: 23, fouls: 4, history: [] },
            { id: 202, number: 9, name: 'Paolo Reyes', score: 12, fouls: 0, history: [] },
            { id: 203, number: 21, name: 'Jed Santos', score: 10, fouls: 5, history: [] },
        ],
    },
]);

const periods = ['1st', '2nd', '3rd', '4th'];
const periodIndex = ref(2);
const period = computed(() => periods[periodIndex.value]);

const clock = ref('08:00');
const shotClock = ref(24);
const possession = ref('right');

const totals = computed(() =>
    teams.map((t) => t.players.reduce((sum, p) => sum + p.score, 0)),
);

const leader = computed(() => {
    if (totals.value[0] === totals.value[1]) return -1;
    return totals.value[0] > totals.value[1] ? 0 : 1;
});

function nextPeriod() {
    periodIndex.value = (periodIndex.value + 1) % periods.length;
}

function addScore(team, playerId, pts) {
    const p = team.players.find((x) => x.id === playerId);
    p.score += pts;
    p.history.push(pts);
}

function undoScore(team, playerId) {
    const p = team.players.find((x) => x.id === playerId);
    const last = p.history.pop();
    if (last) p.score -= last;
}

function playerFoul(team, playerId, delta) {
    const p = team.players.find((x) => x.id === playerId);
    p.fouls = Math.max(0, p.fouls + delta);
}

function setTeamFouls(team, n) {
    team.fouls[periodIndex.value] = Math.min(5, Math.max(0, n));
}


function toggleTimeout(team, q, i) {
    const list = team.timeouts[q];
    if (i === list.length) list.push(clock.value);
    else if (i === list.length - 1) list.pop();
}
</script>