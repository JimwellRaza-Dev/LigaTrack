<template>

    <header class="flex min-h-11 flex-wrap items-center justify-between gap-3">
        <a
            href="/leagues"
            class="inline-flex min-h-11 items-center gap-2 rounded-lg pr-3 text-sm font-medium text-muted transition-colors hover:text-text focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
        >
            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M15 19l-7-7 7-7" />
            </svg>
            Back to Leagues
        </a>

        <button
            type="button"
            @click="showModal = true"
            class="inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-primary px-5 text-sm font-semibold text-on-primary transition-colors hover:bg-primary-hover focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
        >
            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true">
                <path d="M12 5v14M5 12h14" />
            </svg>
            Add Division
        </button>
    </header>

    <h1 class="text-3xl font-bold">{{leagueName}}</h1>
    <!-- Empty state -->
    <div
        v-if="!divisions.length"
        class="flex flex-col items-center gap-1 rounded-2xl border border-dashed border-border px-6 py-12 text-center"
    >
        <p class="font-semibold">No divisions yet</p>
        <p class="max-w-xs text-sm text-muted">
            Add a division to start grouping teams and scheduling matches.
        </p>
    </div>

    <!-- Divisions grid -->
    <ul v-else class="grid w-full grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">
        <li
            v-for="division in divisions"
            :key="division.id"
            class="flex flex-col gap-4 rounded-2xl border border-border bg-surface p-4"
        >
            <!-- Title + live indicator -->
            <div class="flex min-h-7 items-center justify-between gap-3">
                <h2 class="truncate text-lg font-bold">{{ division.division_type }}</h2>

                <span
                    v-if="liveCount(division)"
                    class="inline-flex shrink-0 items-center gap-1.5 rounded-full bg-emerald-500/15 px-2.5 py-1 text-xs font-semibold text-emerald-600 dark:text-emerald-400"
                >
                    <span class="relative flex size-2">
                        <span class="absolute inline-flex size-full rounded-full bg-emerald-500 opacity-75 motion-safe:animate-ping"></span>
                        <span class="relative inline-flex size-2 rounded-full bg-emerald-500"></span>
                    </span>
                    {{ liveCount(division) }} live
                </span>
            </div>

            <!-- Today's matches -->
            <section
                :aria-label="`Today's matches for ${division.name}`"
                class="flex min-h-40 flex-col rounded-xl border border-border bg-bg p-3"
            >
                <h3 class="text-sm font-medium text-muted">Today's matches</h3>

                <ul v-if="division.matches?.length" class="mt-2 flex flex-col divide-y divide-border">
                    <li
                        v-for="match in visibleMatches(division)"
                        :key="match.id"
                        class="flex flex-col gap-1 py-2 first:pt-0 last:pb-0"
                    >
                        <div class="flex items-center justify-between gap-2 text-xs">
                            <time class="font-medium tabular-nums text-muted">
                                {{ formatTime(match.starts_at) }}
                            </time>
                            <span
                                v-if="match.status === 'ongoing'"
                                class="font-semibold text-emerald-600 dark:text-emerald-400"
                            >
                                Ongoing
                            </span>
                        </div>

                        <div class="grid grid-cols-[1fr_auto_1fr] items-center gap-2 text-sm">
                            <span class="truncate font-medium">{{ match.home }}</span>
                            <span class="text-xs text-muted">vs</span>
                            <span class="truncate text-right font-medium">{{ match.away }}</span>
                        </div>
                    </li>
                </ul>

                <p v-else class="m-auto text-sm text-muted">No matches today</p>

                <p
                    v-if="hiddenCount(division)"
                    class="mt-2 border-t border-border pt-2 text-xs text-muted"
                >
                    +{{ hiddenCount(division) }} more today
                </p>
            </section>

            <dl class="grid grid-cols-2 gap-3">
                <div class="rounded-lg bg-primary-subtle px-3 py-2">
                    <dt class="text-xs text-muted">Teams</dt>
                    <dd class="text-xl font-bold tabular-nums">{{ totalTeams(division.id) }}</dd>
                </div>
                <div class="rounded-lg bg-primary-subtle px-3 py-2">
                    <dt class="text-xs text-muted">Players</dt>
                    <dd class="text-xl font-bold tabular-nums">{{ totalPlayers(division.id) }}</dd>
                </div>
            </dl>

            <a
                :href="`/division_details/${url(division.division_type)}/${division.id}/${url(leagueName)}/${leagueId}`"
                class="mt-auto inline-flex min-h-11 items-center justify-center rounded-xl bg-primary px-5 text-sm font-semibold text-on-primary transition-colors hover:bg-primary-hover focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
                :aria-label="`Enter ${division.name}`"
            >
                Enter
            </a>
        </li>
    </ul>

    <Add_Division
        :open="showModal"
        @close="showModal = false"
        :league-id="leagueId"
        :initial-divisions="initialDivisions"
        @saved="onDivisionSaved"
        @error="onDivisionError"
    />

    <Toast
        :show="showToast"
        :message="message"
        :type="toastType"
        @close="showToast = false"
    />

</template>

<script setup>
import { ref, nextTick } from 'vue';
import Add_Division from './Modals/Add_Division.vue';
import Toast from '../Global/Toast.vue';

const props = defineProps({
    leagueId: {type: String, required: true},
    leagueName: {type: String, default: 'Leagues'},
    initialDivisions: { type: Array, default: () => [], },
    initialTeams: { type: Array, default: () => [], },
    initialPlayers: { type: Array, default: () => [], },
    maxMatches: { type: Number, default: 3 },
})

function url(value) {
    return String(value ?? '/')
        .replace(/\s+/g, '-')
        .replace(/\//g, '-')
}

function totalTeams(d_id) {
    return props.initialTeams.filter(t => t.division_id === d_id).length;
}

function totalPlayers(d_id){
    let players_count = 0;
    const division_teams = props.initialTeams.filter( t => t.division_id === d_id);
    division_teams.forEach( dt => {
        players_count += props.initialPlayers.filter( p => p.team_id === dt.id ).length;
    });
    return players_count;
}

const divisions = ref([...props.initialDivisions]);
const showModal = ref(false);

const showToast = ref(false)
const message = ref('')
const toastType = ref('')

async function triggerToast(type, text) {
    toastType.value = type
    message.value = text

    showToast.value = false
    await nextTick()
    showToast.value = true
}

function onDivisionSaved({ division, message: msg }) {
    const item = { ...division, isNew: true }
    divisions.value.unshift(item)

    setTimeout(() => {
        const found = divisions.value.find(l => l.id === item.id)
        if (found) found.isNew = false
    }, 4000)

    triggerToast('success', msg || 'League Added Successfully!')
}

function onDivisionError(msg) {
    triggerToast('error', msg || 'Failed to add league.')
}

const liveCount = (division) =>
    (division.matches ?? []).filter((m) => m.status === 'ongoing').length

const visibleMatches = (division) => (division.matches ?? []).slice(0, props.maxMatches)

const hiddenCount = (division) =>
    Math.max(0, (division.matches?.length ?? 0) - props.maxMatches)

const formatTime = (value) => {
    if (!value) return '--:--'
    const date = /^\d{1,2}:\d{2}$/.test(value)
        ? new Date(`1970-01-01T${value.padStart(5, '0')}`)
        : new Date(value)
    if (isNaN(date)) return value
    return date.toLocaleTimeString([], { hour: 'numeric', minute: '2-digit' })
}

</script>