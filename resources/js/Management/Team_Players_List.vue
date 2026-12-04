<template>
    <!-- One container so the header, controls and list all share the same width and edges -->
    <div class="flex w-full flex-col gap-6">
        <!-- Header -->
        <header class="flex min-h-11 items-center justify-between gap-3">
            <a
                :href="`/division_details/${url(divisionType)}/${divisionId}/${url(leagueName)}/${leagueId}`"
                class="inline-flex min-h-11 min-w-0 items-center gap-2 rounded-lg pr-3 text-sm font-medium text-muted transition-colors hover:text-text focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
            >
                <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M15 19l-7-7 7-7" />
                </svg>
                <span class="truncate">Back<span class="max-sm:hidden"> to {{ divisionType }} Division</span></span>
            </a>

            <button
                type="button"
                class="inline-flex min-h-11 shrink-0 items-center justify-center gap-2 rounded-xl bg-primary px-4 text-sm font-semibold text-on-primary transition-colors hover:bg-primary-hover focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary sm:px-5"
                @click="openAdd"
            >
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true">
                    <path d="M12 5v14M5 12h14" />
                </svg>
                Add player
            </button>
        </header>

        <!-- Title + registration summary -->
        <div class="flex flex-col gap-1">
            <h1 class="truncate text-3xl font-bold">{{ teamName }}</h1>

            <p class="text-sm text-muted">
                {{ roster.length }} {{ roster.length === 1 ? 'player' : 'players' }}
                <template v-if="roster.length">
                    · <span class="font-medium text-success">{{ paidCount }} paid</span>
                    <template v-if="unpaidCount">
                        · <span class="font-medium text-warning">{{ unpaidCount }} unpaid</span>
                    </template>
                </template>
            </p>
        </div>

        <!-- Empty state: no players at all -->
        <div
            v-if="!roster.length"
            class="flex flex-col items-center gap-3 rounded-2xl border border-dashed border-border px-6 py-12 text-center"
        >
            <div>
                <p class="font-semibold">No players yet</p>
                <p class="mt-1 max-w-xs text-sm text-muted">Add the first player to start building this roster.</p>
            </div>
            <button
                type="button"
                class="inline-flex min-h-11 items-center gap-2 rounded-xl border border-border px-4 text-sm font-semibold transition-colors hover:border-primary hover:text-primary focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
                @click="openAdd"
            >
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true">
                    <path d="M12 5v14M5 12h14" />
                </svg>
                Add player
            </button>
        </div>

        <div v-else class="flex flex-col gap-4">
            <!-- Controls: search + filter (sticky on mobile so they stay reachable in long rosters) -->
            <div
                class="sticky top-0 z-10 -mx-4 flex flex-col gap-3 bg-bg/90 px-4 py-2 backdrop-blur sm:flex-row sm:items-center sm:justify-between md:static md:mx-0 md:bg-transparent md:p-0 md:backdrop-blur-none"
            >
                <!-- Search -->
                <div class="relative sm:w-72">
                    <svg class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="7" />
                        <path d="M20 20l-3.5-3.5" />
                    </svg>
                    <label for="player-search" class="sr-only">Search players</label>
                    <input
                        id="player-search"
                        v-model="query"
                        type="search"
                        inputmode="search"
                        autocomplete="off"
                        placeholder="Search name or jersey #"
                        class="min-h-11 w-full rounded-xl border border-border bg-surface pl-9 pr-10 text-base placeholder:text-muted focus-visible:outline-2 focus-visible:outline-primary sm:text-sm [&::-webkit-search-cancel-button]:appearance-none"
                        @keyup.esc="query = ''"
                    />
                    <button
                        v-if="query"
                        type="button"
                        aria-label="Clear search"
                        class="absolute right-1 top-1/2 inline-flex size-9 -translate-y-1/2 items-center justify-center rounded-lg text-muted hover:text-text focus-visible:outline-2 focus-visible:outline-primary"
                        @click="query = ''"
                    >
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                            <path d="M6 6l12 12M18 6L6 18" />
                        </svg>
                    </button>
                </div>

                <!-- Filter -->
                <div class="grid w-full grid-cols-3 gap-1 rounded-xl border border-border bg-surface p-1 sm:inline-grid sm:w-auto" role="group" aria-label="Filter by registration">
                    <button
                        v-for="option in filters"
                        :key="option.value"
                        type="button"
                        :aria-pressed="filter === option.value"
                        class="inline-flex min-h-9 items-center justify-center gap-1.5 rounded-lg px-3 text-sm font-medium transition-colors focus-visible:outline-2 focus-visible:outline-primary"
                        :class="filter === option.value ? 'bg-primary text-on-primary' : 'text-muted hover:text-text'"
                        @click="filter = option.value"
                    >
                        {{ option.label }}
                        <span class="text-xs tabular-nums opacity-80">{{ option.count }}</span>
                    </button>
                </div>
            </div>

            <!-- Result count (only while searching or filtering) -->
            <p v-if="isFiltered" class="px-1 text-xs text-muted" role="status" aria-live="polite">
                Showing {{ visiblePlayers.length }} of {{ roster.length }}
            </p>

            <!-- Empty state: nothing matches -->
            <div
                v-if="!visiblePlayers.length"
                class="flex flex-col items-center gap-2 rounded-2xl border border-dashed border-border px-6 py-10 text-center"
            >
                <p class="font-semibold">No players match</p>
                <button
                    type="button"
                    class="min-h-11 rounded-xl border border-border px-4 text-sm font-semibold hover:border-primary hover:text-primary focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
                    @click="resetFilters"
                >
                    Clear search and filters
                </button>
            </div>

            <!-- Players list -->
            <section v-else aria-label="Players" class="overflow-hidden rounded-2xl border border-border bg-surface">
                <!-- Column headers (sm and up) -->
                <div class="hidden grid-cols-[4rem_1fr_6rem_2.25rem] items-center gap-4 border-b border-border px-4 py-2.5 text-xs text-muted sm:grid" aria-hidden="true">
                    <span>Jersey</span>
                    <span>Player</span>
                    <span class="text-right">Registration</span>
                    <span></span>
                </div>

                <ul class="divide-y divide-border">
                    <li
                        v-for="player in visiblePlayers"
                        :key="player.id"
                        class="grid grid-cols-[3rem_1fr_auto_auto] items-center gap-3 py-2 pl-4 pr-2 transition-colors hover:bg-primary-subtle/40 sm:grid-cols-[4rem_1fr_6rem_2.25rem] sm:gap-4 sm:py-3 sm:pr-4"
                    >
                        <!-- Jersey -->
                        <span
                            class="grid size-11 place-items-center rounded-full bg-primary-subtle text-sm font-bold tabular-nums text-primary sm:size-10"
                            :aria-label="hasJersey(player) ? `Jersey number ${player.player_jersey_number}` : 'No jersey number'"
                        >
                            {{ hasJersey(player) ? player.player_jersey_number : '–' }}
                        </span>

                        <!-- Name -->
                        <p class="min-w-0 truncate text-sm font-semibold sm:text-base">
                            {{ fullName(player) }}
                        </p>

                        <!-- Paid status -->
                        <span class="justify-self-end">
                            <span
                                v-if="isPaid(player)"
                                class="inline-flex items-center gap-1.5 rounded-full bg-success/10 px-2.5 py-1 text-xs font-semibold text-success"
                            >
                                <svg class="size-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M5 12.5l4.5 4.5L19 7.5" />
                                </svg>
                                Paid
                            </span>
                            <span
                                v-else
                                class="inline-flex items-center gap-1.5 rounded-full bg-warning/10 px-2.5 py-1 text-xs font-semibold text-warning"
                            >
                                <span class="size-1.5 rounded-full bg-current" aria-hidden="true"></span>
                                Unpaid
                            </span>
                        </span>

                        <!-- Edit -->
                        <button
                            type="button"
                            :aria-label="`Edit ${fullName(player)}`"
                            class="inline-flex size-11 items-center justify-center justify-self-end rounded-lg text-muted transition-colors hover:bg-primary-subtle hover:text-primary focus-visible:outline-2 focus-visible:outline-primary sm:size-9"
                            @click="openEdit(player)"
                        >
                            <svg class="size-[1.125rem]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                            </svg>
                        </button>
                    </li>
                </ul>
            </section>
        </div>
    </div>

    <!-- Add players (several at once) -->
    <Add_Players_Dialog
        :open="addOpen"
        :team-id="teamId"
        :team-name="teamName"
        :taken-jerseys="takenJerseys"
        @close="addOpen = false"
        @saved="onPlayersAdded"
    />

    <!-- Edit player -->
    <Player_Dialog
        :open="dialogOpen"
        :team-id="teamId"
        :player="editingPlayer"
        :taken-jerseys="takenJerseys"
        @close="dialogOpen = false"
        @saved="onSaved"
    />
</template>

<script setup>
import { ref, computed, watch } from 'vue'
import Player_Dialog from './Modals/Player_Dialog.vue';
import Add_Players_Dialog from './Modals/Add_Players_Dialog.vue'

const props = defineProps({
    leagueId: { type: [Number, String], required:true },
    divisionType: { type: String, required:true },
    divisionId: { type: [Number, String], required:true },
    teamId: { type: [Number, String], required:true },
    teamName: { type: String, default: 'Team Name' },

    players: { type: Array, default: () => [] },
})

const emit = defineEmits(['player-saved'])

const roster = ref([...props.players])
watch(
    () => props.players,
    (value) => {
        roster.value = [...value]
    },
)

function url(value) {
    return String(value ?? '/')
        .replace(/\s+/g, '-')
        .replace(/\//g, '-')
}

const query = ref('')
const filter = ref('all') // 'all' | 'paid' | 'unpaid'

// ---- Add / edit ----
const addOpen = ref(false) // bulk "add players" dialog
const dialogOpen = ref(false) // single-player edit dialog
const editingPlayer = ref(null)

function openAdd() {
    addOpen.value = true
}

function openEdit(player) {
    editingPlayer.value = player
    dialogOpen.value = true
}

function onPlayersAdded({ players }) {
    roster.value = [...roster.value, ...players]
    emit('player-saved', { players, mode: 'add' })
}

function onSaved({ player, mode }) {
    if (mode === 'edit') {
        roster.value = roster.value.map((p) => (p.id === player.id ? { ...p, ...player } : p))
    } else {
        roster.value = [...roster.value, player]
    }
    emit('player-saved', { player, mode })
}

// ---- Helpers ----
// `paid` can arrive as true/false, 1/0 or "1"/"0" depending on the DB driver and model casts.
// Without this, the string "0" would count as paid (it's truthy in JS).
const isPaid = (player) => player.paid === true || player.paid === 1 || player.paid === '1'
const hasJersey = (player) =>
    player.player_jersey_number !== null &&
    player.player_jersey_number !== undefined &&
    player.player_jersey_number !== ''

const fullName = (player) => `${player.player_first_name ?? ''} ${player.player_last_name ?? ''}`.trim()

// Jersey numbers already used on this team (lets the dialog warn before saving)
const takenJerseys = computed(() => roster.value.filter(hasJersey).map((p) => Number(p.player_jersey_number)))

const paidCount = computed(() => roster.value.filter(isPaid).length)
const unpaidCount = computed(() => roster.value.length - paidCount.value)

const filters = computed(() => [
    { value: 'all', label: 'All', count: roster.value.length },
    { value: 'paid', label: 'Paid', count: paidCount.value },
    { value: 'unpaid', label: 'Unpaid', count: unpaidCount.value },
])

const isFiltered = computed(() => query.value.trim() !== '' || filter.value !== 'all')

// Jersey ascending; players without a number go last
function byJersey(a, b) {
    const x = hasJersey(a) ? Number(a.player_jersey_number) : null
    const y = hasJersey(b) ? Number(b.player_jersey_number) : null
    if (x === null && y === null) return fullName(a).localeCompare(fullName(b))
    if (x === null) return 1
    if (y === null) return -1
    return x - y
}

const visiblePlayers = computed(() => {
    const q = query.value.trim().toLowerCase()

    return roster.value
        .filter((p) => {
            if (filter.value === 'paid') return isPaid(p)
            if (filter.value === 'unpaid') return !isPaid(p)
            return true
        })
        .filter((p) => {
            if (!q) return true
            return (
                fullName(p).toLowerCase().includes(q) ||
                String(p.player_jersey_number ?? '').includes(q)
            )
        })
        .sort(byJersey)
})

function resetFilters() {
    query.value = ''
    filter.value = 'all'
}
</script>