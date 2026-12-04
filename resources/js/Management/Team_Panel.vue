<template>
    <section
        class="@container flex w-full min-w-0 flex-col overflow-hidden rounded-xl border bg-surface transition-colors"
        :class="leading ? 'border-primary' : 'border-border'"
    >
        <header class="flex items-center justify-between gap-3 border-b border-border px-4 py-3">
            <h2 class="min-w-0 truncate text-base font-semibold">{{ team.name }}</h2>
            <span class="shrink-0 text-sm tabular-nums text-muted">{{ team.players.length }} players</span>
        </header>

        <!-- Team fouls + timeouts -->
        <div class="flex flex-col gap-1.5 border-b border-border px-4 py-2">
            <Team_Fouls
                :label="team.name"
                :count="teamFouls"
                :quarter="quarter"
                @set="(n) => emit('team-foul', n)"
            />
            <Team_Timeouts
                :label="team.name"
                :times="team.timeouts"
                :per-quarter="timeoutsPerQuarter"
                :quarter="quarterIndex"
                @toggle="(q, i) => emit('timeout', q, i)"
            />
        </div>

        <div class="border-b border-border p-3">
            <label class="sr-only" :for="`search-${team.id}`">Search players</label>
            <div class="relative">
                <svg viewBox="0 0 20 20" class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-muted" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" aria-hidden="true">
                    <circle cx="9" cy="9" r="5.5" />
                    <path d="m13.5 13.5 3 3" />
                </svg>
                <input
                    :id="`search-${team.id}`"
                    v-model="query"
                    type="search"
                    placeholder="Search by number or last name"
                    class="w-full rounded-lg border border-border bg-bg py-2 pl-9 pr-3 text-xs text-text placeholder:text-muted focus:border-primary focus:outline-2 focus:outline-offset-0 focus:outline-primary-subtle"
                />
            </div>
        </div>

        <div :class="[rowGrid, 'hidden border-b border-border px-4 py-2 text-xs font-medium text-muted @md:grid']">
            <span>No.</span>
            <span>Name</span>
            <span class="text-center">Undo</span>
            <span class="text-center">Add score</span>
            <span class="text-center">Score</span>
            <span class="text-center">Fouls</span>
        </div>

        <ul class="divide-y divide-border">
            <li v-for="p in players" :key="p.id" :class="[rowGrid, 'px-4 py-3 hover:bg-primary-subtle/50']">
                <span class="order-1 text-sm tabular-nums text-muted">{{ p.number }}</span>

                <span class="order-2 min-w-0 truncate text-sm font-medium">{{ p.name }}</span>

                <span class="order-3 inline-flex h-7 min-w-9 items-center justify-center rounded-md bg-primary-subtle px-2 text-sm font-semibold tabular-nums text-primary @md:order-5 @md:justify-self-center">
                    {{ p.score }}
                </span>

                <div class="order-4 col-span-3 flex items-center gap-2 @md:contents">
                    <button
                        type="button"
                        :disabled="!p.history.length"
                        :aria-label="`Undo last score for ${p.name}`"
                        class="inline-flex size-8 shrink-0 items-center justify-center rounded-md border border-border bg-bg text-muted hover:border-primary hover:text-primary focus-visible:outline-2 focus-visible:outline-primary disabled:cursor-not-allowed disabled:opacity-40 disabled:hover:border-border disabled:hover:text-muted @md:order-3 @md:size-7 @md:justify-self-center"
                        @click="emit('undo', p.id)"
                    >
                        <svg viewBox="0 0 16 16" class="size-3.5" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M3 6h7a3 3 0 0 1 0 6H6" />
                            <path d="M5.5 3.5 3 6l2.5 2.5" />
                        </svg>
                    </button>

                    <div class="grid flex-1 grid-cols-3 gap-1 @md:order-4 @md:flex-none">
                        <button
                            v-for="pts in [1, 2, 3]"
                            :key="pts"
                            type="button"
                            :aria-label="`Add ${pts} to ${p.name}`"
                            class="h-8 rounded-md border border-border bg-bg text-xs font-semibold hover:border-primary hover:bg-primary hover:text-on-primary focus-visible:outline-2 focus-visible:outline-primary active:scale-95 @md:h-7"
                            @click="emit('add', p.id, pts)"
                        >
                            +{{ pts }}
                        </button>
                    </div>

                    <!-- Player fouls -->
                    <div
                        class="flex items-center gap-1 @md:order-6 @md:justify-self-center"
                        :title="`${p.name} fouls`"
                    >
                        <button
                            type="button"
                            :aria-label="`Remove foul from ${p.name}`"
                            :disabled="!p.fouls"
                            class="stepper-btn"
                            @click="emit('player-foul', p.id, -1)"
                        >−</button>
                        <span
                            class="w-6 text-center text-sm font-semibold tabular-nums"
                            :class="p.fouls >= 5 ? 'text-error' : p.fouls === 4 ? 'text-warning' : ''"
                            :aria-label="`${p.fouls} fouls`"
                        >{{ p.fouls }}</span>
                        <button
                            type="button"
                            :aria-label="`Add foul to ${p.name}`"
                            class="stepper-btn"
                            @click="emit('player-foul', p.id, 1)"
                        >+</button>
                    </div>
                </div>
            </li>

            <li v-if="!players.length" class="px-4 py-8 text-center text-sm text-muted">
                No players match “{{ query }}”. Try a jersey number or last name.
            </li>
        </ul>
    </section>
</template>

<script setup>
import { computed, ref } from 'vue';
import Team_Fouls from './Team_Fouls.vue';
import Team_Timeouts from './Team_Timeouts.vue';

const props = defineProps({
    team: { type: Object, required: true },
    leading: { type: Boolean, default: false },
    teamFouls: { type: Number, default: 0 },
    quarter: { type: Number, default: 1 },
    quarterIndex: { type: Number, default: 0 },
    timeoutsPerQuarter: { type: Number, default: 2 },
});
const emit = defineEmits(['add', 'undo', 'player-foul', 'team-foul', 'timeout']);

const query = ref('');

const players = computed(() => {
    const q = query.value.trim().toLowerCase();
    if (!q) return props.team.players;
    return props.team.players.filter(
        (p) => String(p.number).includes(q) || p.name.toLowerCase().includes(q),
    );
});

const rowGrid =
    'grid grid-cols-[2rem_minmax(0,1fr)_auto] items-center gap-x-3 gap-y-2 ' +
    '@md:grid-cols-[2.5rem_minmax(0,1fr)_2.25rem_7.5rem_3rem_5rem] @md:gap-y-0';
</script>