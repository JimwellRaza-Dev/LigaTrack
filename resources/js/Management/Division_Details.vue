<template>
    <!-- Header -->
    <header class="flex flex-col gap-3">
        <a
            :href="backUrl"
            class="inline-flex min-h-11 w-fit items-center gap-2 rounded-lg pr-3 text-sm font-medium text-muted transition-colors hover:text-text focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
        >
            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M15 19l-7-7 7-7" />
            </svg>
            Back to Divisions
        </a>

        <div>
            <h1 class="text-3xl font-bold">{{ divisionType }} Division</h1>
            <p v-if="leagueName" class="mt-1 text-sm text-muted">{{ leagueName }}</p>
        </div>
    </header>

    <div class="grid grid-cols-1 gap-4 lg:grid-cols-5">
        <!-- Teams panel -->
        <section
            aria-labelledby="teams-title"
            class="flex min-h-80 flex-col rounded-2xl border border-border bg-surface lg:col-span-2"
        >
            <header class="flex items-center justify-between gap-3 border-b border-border px-4 py-3">
                <h2 id="teams-title" class="flex items-baseline gap-2 text-lg font-bold">
                    Teams
                    <span class="text-sm font-medium tabular-nums text-muted">{{ teamList.length }}</span>
                </h2>

                <button
                    type="button"
                    class="inline-flex min-h-10 items-center gap-2 rounded-xl border border-border px-4 text-sm font-semibold transition-colors hover:border-primary hover:text-primary focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
                    @click="addTeamOpen = true"
                >
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true">
                        <path d="M12 5v14M5 12h14" />
                    </svg>
                    Add team
                </button>
            </header>

            <ul v-if="teamList.length" class="flex max-h-[28rem] flex-col divide-y divide-border overflow-y-auto px-4">
                <li
                    v-for="team in teamList"
                    :key="team.id"
                    class="flex items-center justify-between gap-3 py-3"
                >
                    <div class="flex min-w-0 items-center gap-3">
                        <span
                            class="grid size-10 shrink-0 place-items-center rounded-full bg-primary-subtle text-sm font-bold text-primary"
                            aria-hidden="true"
                        >
                            {{ initials(team.team_name) }}
                        </span>
                        <div class="min-w-0">
                            <p class="truncate text-sm font-semibold">{{ team.team_name }}</p>
                            <p class="text-xs text-muted">
                                {{ team.players_count }} {{ team.players_count === 1 ? 'player' : 'players' }}
                            </p>
                        </div>
                    </div>

                    <a
                        :href="`/${url(team.team_name)}/${team.id}/${leagueId}/${divisionId}`"
                        class="inline-flex min-h-10 shrink-0 items-center gap-1.5 rounded-lg border border-border px-3 text-sm font-medium transition-colors hover:border-primary hover:text-primary focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
                    >
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z" />
                            <circle cx="12" cy="12" r="3" />
                        </svg>
                        View
                    </a>
                </li>
            </ul>

            <div v-else class="m-auto flex max-w-60 flex-col items-center gap-1 px-4 py-10 text-center">
                <p class="font-semibold">No teams yet</p>
                <p class="text-sm text-muted">Add the first team to start building this division.</p>
            </div>
        </section>

        <!-- Matches panel -->
        <section
            aria-labelledby="matches-title"
            class="flex min-h-80 flex-col rounded-2xl border border-border bg-surface lg:col-span-3"
        >
            <header class="flex items-center justify-between gap-3 border-b border-border px-4 py-3">
                <h2 id="matches-title" class="flex items-baseline gap-2 text-lg font-bold">
                    Matches
                    <span class="text-sm font-medium tabular-nums text-muted">{{ localMatches.length }}</span>
                </h2>

                <button
                    type="button"
                    class="inline-flex min-h-10 items-center gap-2 rounded-xl border border-border px-4 text-sm font-semibold transition-colors hover:border-primary hover:text-primary focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
                    @click="addMatchOpen = true"
                >
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true">
                        <path d="M12 5v14M5 12h14" />
                    </svg>
                    Add match
                </button>
            </header>

            <ul v-if="localMatches.length" class="flex max-h-[28rem] flex-col divide-y divide-border overflow-y-auto px-4">
                <li
                    v-for="match in rows"
                    :key="match.id"
                    class="flex items-center justify-between gap-3 py-3"
                >
                    <div class="min-w-0 flex-1">
                        <div class="flex items-center gap-2 text-xs">
                            <time class="font-medium tabular-nums text-muted">{{ formatTime(match.starts_at) }}</time>

                            <span
                                v-if="match.status === 'ongoing'"
                                class="inline-flex items-center gap-1.5 font-semibold text-emerald-600 dark:text-emerald-400"
                            >
                                <span class="relative flex size-2">
                                    <span class="absolute inline-flex size-full rounded-full bg-emerald-500 opacity-75 motion-safe:animate-ping"></span>
                                    <span class="relative inline-flex size-2 rounded-full bg-emerald-500"></span>
                                </span>
                                Live
                            </span>
                            <span v-else-if="match.status === 'finished'" class="font-medium text-muted">Final</span>
                            <span v-else-if="match.status === 'postponed'" class="font-medium text-muted">Postponed</span>
                        </div>

                        <div class="mt-1 grid grid-cols-[1fr_auto_1fr] items-center gap-2 text-sm font-medium">
                            <span class="truncate">{{ match.home }}</span>
                            <span v-if="match.status === 'scheduled'" class="text-xs text-muted">vs</span>
                            <span v-else class="rounded-md bg-bg px-2 py-0.5 text-xs font-bold tabular-nums">
                                {{ match.home_score ?? 0 }} – {{ match.away_score ?? 0 }}
                            </span>
                            <span class="truncate text-right">{{ match.away }}</span>
                        </div>
                    </div>

                    <!-- Start: not started -->
                    <button
                        v-if="match.action === 'start'"
                        type="button"
                        :aria-label="`Start ${match.home} vs ${match.away}`"
                        class="inline-flex min-h-10 min-w-24 shrink-0 items-center justify-center gap-1.5 rounded-lg bg-primary px-4 text-sm font-semibold text-on-primary transition-colors hover:bg-primary-hover focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
                        @click="emit('start-match', match)"
                    >
                        <svg class="size-3.5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M7 4.5v15a1 1 0 0 0 1.5.86l12-7.5a1 1 0 0 0 0-1.72l-12-7.5A1 1 0 0 0 7 4.5z" />
                        </svg>
                        Start
                    </button>

                    <!-- Open: started but unfinished -->
                    <button
                        v-else-if="match.action === 'open'"
                        type="button"
                        :aria-label="`Open ${match.home} vs ${match.away}`"
                        class="inline-flex min-h-10 min-w-24 shrink-0 items-center justify-center rounded-lg border border-primary px-4 text-sm font-semibold text-primary transition-colors hover:bg-primary-subtle focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
                        @click="emit('open-match', match)"
                    >
                        Open
                    </button>

                    <!-- View: match is finished (read-only results) -->
                    <button
                        v-else-if="match.action === 'view'"
                        type="button"
                        :aria-label="`View ${match.home} vs ${match.away}`"
                        class="inline-flex min-h-10 min-w-24 shrink-0 items-center justify-center rounded-lg border border-border px-4 text-sm font-medium transition-colors hover:border-primary hover:text-primary focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
                        @click="emit('view-match', match)"
                    >
                        View
                    </button>

                    <!-- Continue: match was postponed -->
                    <button
                        v-else-if="match.action === 'continue'"
                        type="button"
                        :aria-label="`Continue ${match.home} vs ${match.away}`"
                        class="inline-flex min-h-10 min-w-24 shrink-0 items-center justify-center rounded-lg border border-primary px-4 text-sm font-semibold text-primary transition-colors hover:bg-primary-subtle focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
                        @click="emit('continue-match', match)"
                    >
                        Continue
                    </button>
                </li>
            </ul>

            <div v-else class="m-auto flex max-w-60 flex-col items-center gap-1 px-4 py-10 text-center">
                <p class="font-semibold">No matches scheduled</p>
                <p class="text-sm text-muted">Add a match once the division has at least two teams.</p>
            </div>
        </section>
    </div>

    <!-- Add team dialog -->
    <Add_Team
        :open="addTeamOpen"
        :division-id="divisionId"
        @close="addTeamOpen = false"
        @saved="onTeamSaved"
    />

    <!-- Add matches dialog -->
    <Add_Matches
        :open="addMatchOpen"
        :division-id="divisionId"
        :teams="teamList"
        @close="addMatchOpen = false"
        @saved="onMatchesSaved"
    />

</template>

<script setup>
import { ref, computed, watch } from 'vue'
import Add_Team from './Modals/Add_Team.vue'
import Add_Matches from './Modals/Add_Matches.vue'

const props = defineProps({
    divisionId: { type: [Number, String], required: true },
    divisionType: { type: String, required: true },
    leagueId: { type: [Number, String], required: true },
    leagueName: { type: String, required: true },
    backUrl: { type: String, default: '#' },

    teams: {
        type: Array,
        default: () => [],
    },

    players: {
        type: Array,
        default: () => [],
    },

    matches: {
        type: Array,
        default: () => [],
    },
})

const emit = defineEmits([
    'team-added',
    'view-team',
    'add-match',
    'matches-added',
    'start-match',
    'open-match',
    'continue-match',
    'view-match',
])

function url(value) {
    return String(value ?? '/')
        .replace(/\s+/g, '-')
        .replace(/\//g, '-')
}

// ---- Teams ----
const addTeamOpen = ref(false)
const addMatchOpen = ref(false)

const localTeams = ref([...props.teams])
const localMatches = ref([...props.matches])

watch(
    () => props.teams,
    (value) => {
        localTeams.value = [...value]
    },
)

watch(
    () => props.matches,
    (value) => {
        localMatches.value = [...value]
    },
)

const playerCounts = computed(() => {
    const counts = {}

    for (const player of props.players) {
        counts[player.team_id] = (counts[player.team_id] ?? 0) + 1
    }

    return counts
})

const teamList = computed(() =>
    localTeams.value.map((team) => ({
        ...team,
        players_count: playerCounts.value[team.id] ?? team.players_count ?? 0,
    })),
)

function onTeamSaved({ team }) {
    localTeams.value.push({
        id: team.id,
        team_name: team.team_name ?? team.name,
        players_count: team.players_count ?? team.players?.length ?? 0,
    })

    emit('team-added', team)
}

// ---- Matches ----
function onMatchesSaved({ matches, message }) {
    if (matches?.length) {
        localMatches.value.push(...matches)
    }

    addMatchOpen.value = false

    emit('matches-added', matches)

    console.log(message || 'Matches added successfully.')
}

const actions = {
    scheduled: 'start',
    ongoing: 'open',
    finished: 'view',
    postponed: 'continue',
}

const rows = computed(() =>
    localMatches.value.map((match) => ({ ...match, action: actions[match.status] ?? 'open' })),
)

const initials = (name = '') =>
    name
        .split(/\s+/)
        .filter(Boolean)
        .slice(0, 2)
        .map((word) => word[0])
        .join('')
        .toUpperCase()

const formatTime = (value) => {
    if (!value) return '--:--'

    const isTimeOnly = /^\d{1,2}:\d{2}$/.test(value)
    const date = isTimeOnly
        ? new Date(`1970-01-01T${value.padStart(5, '0')}`)
        : new Date(value)

    if (isNaN(date)) return value

    return isTimeOnly
        ? date.toLocaleTimeString([], { hour: 'numeric', minute: '2-digit' })
        : date.toLocaleString([], {
            month: 'short',
            day: 'numeric',
            hour: 'numeric',
            minute: '2-digit',
        })
}
</script>