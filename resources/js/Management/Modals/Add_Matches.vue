<template>
    <dialog
        ref="dialog"
        aria-labelledby="add-matches-title"
        class="m-auto max-h-[90dvh] w-[min(94vw,44rem)] overflow-hidden rounded-2xl border border-border bg-surface p-0 text-text backdrop:bg-black/60 max-sm:m-0 max-sm:mt-auto max-sm:max-h-[92dvh] max-sm:w-full max-sm:max-w-none max-sm:rounded-b-none max-sm:border-x-0 max-sm:border-b-0"
        @close="onClosed"
        @cancel="loading && $event.preventDefault()"
    >
        <form @submit.prevent="addNewMatches" class="flex max-h-[calc(90dvh-2px)] flex-col max-sm:max-h-[calc(92dvh-1px)]">
            <header class="flex shrink-0 items-center justify-between gap-3 border-b border-border px-4 py-3 sm:px-5 sm:py-4">
                <h2 id="add-matches-title" class="text-lg font-semibold">Add matches</h2>
                <button
                    type="button"
                    aria-label="Close"
                    :disabled="loading"
                    class="-mr-2 inline-flex size-11 shrink-0 items-center justify-center rounded-lg text-muted hover:bg-primary-subtle hover:text-text focus-visible:outline-2 focus-visible:outline-primary disabled:opacity-50 sm:mr-0 sm:size-9"
                    @click="dialog.close()"
                >
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                        <path d="M6 6l12 12M18 6L6 18" />
                    </svg>
                </button>
            </header>

            <div ref="bodyEl" class="flex min-h-0 flex-col gap-5 overflow-y-auto overscroll-contain px-4 py-4 sm:px-5 sm:py-5">
                <p
                    v-if="teams.length < 2"
                    class="rounded-xl border border-dashed border-border px-4 py-8 text-center text-sm text-muted"
                >
                    Add at least two teams to this division before scheduling matches.
                </p>

                <template v-else>
                    <fieldset class="flex flex-col gap-3" :disabled="loading" aria-labelledby="match-type-label">
                        <div class="flex flex-wrap items-baseline justify-between gap-x-3 gap-y-1">
                            <span id="match-type-label" class="text-sm font-medium">Match type</span>
                            <p class="text-xs text-muted">{{ matchType ? 'Applies to all matches below' : 'Choose one to continue' }}</p>
                        </div>

                        <div class="grid grid-cols-2 gap-2 sm:grid-cols-3 sm:gap-3">
                            <label
                                v-for="type in matchTypes"
                                :key="type.value"
                                class="flex min-h-11 cursor-pointer items-center justify-center rounded-xl border px-2 text-center text-sm font-medium hover:border-primary has-focus-visible:outline-2 has-focus-visible:outline-primary"
                                :class="matchType === type.value ? 'border-primary bg-primary-subtle text-primary' : 'border-border'"
                            >
                                <input v-model="matchType" type="radio" name="match-type" :value="type.value" class="sr-only" />
                                {{ type.label }}
                            </label>
                        </div>
                    </fieldset>

                    <fieldset class="flex flex-col gap-3" :disabled="loading">
                        <div class="flex flex-wrap items-baseline justify-between gap-x-3 gap-y-1">
                            <legend class="text-sm font-medium">Game timing</legend>
                            <p class="text-xs text-muted">Applies to all matches below</p>
                        </div>

                        <div class="grid gap-3 rounded-xl border border-border p-3 sm:grid-cols-3">
                            <div
                                v-for="f in timingFields"
                                :key="f.key"
                                class="flex items-center justify-between gap-3 sm:flex-col sm:items-stretch sm:justify-start sm:gap-1.5"
                            >
                                <label :for="`timing-${f.key}`" class="text-xs font-medium text-muted">{{ f.label }}</label>
                                <div class="relative w-28 sm:w-full">
                                    <input
                                        :id="`timing-${f.key}`"
                                        v-model.number="timing[f.key]"
                                        type="number"
                                        inputmode="numeric"
                                        min="1"
                                        max="60"
                                        step="1"
                                        @input="clearTimingError(f.field)"
                                        class="min-h-11 w-full rounded-xl border bg-bg px-3 pr-12 text-base focus-visible:outline-2 focus-visible:outline-primary disabled:opacity-60 sm:text-sm"
                                        :class="timingFieldHasError(f) ? 'border-error' : 'border-border'"
                                    />
                                    <span class="pointer-events-none absolute inset-y-0 right-3 flex items-center text-xs text-muted" aria-hidden="true">min</span>
                                </div>
                            </div>
                        </div>

                        <p v-if="timingMessage" class="text-xs text-error" role="alert">{{ timingMessage }}</p>
                        <p v-else-if="timingSummary" class="text-xs text-muted">{{ timingSummary }}</p>
                    </fieldset>

                    <fieldset class="flex flex-col gap-3" :disabled="loading">
                        <div class="flex flex-wrap items-baseline justify-between gap-x-3 gap-y-1">
                            <legend class="text-sm font-medium">Matches</legend>
                            <p class="text-xs text-muted" role="status" aria-live="polite">
                                {{ filledCount }} added<span class="max-sm:hidden"> · blank rows are ignored</span>
                            </p>
                        </div>

                        <ul class="flex flex-col gap-3">
                            <li
                                v-for="(row, index) in rows"
                                :key="row.id"
                                class="grid grid-cols-[1fr_auto] items-center gap-x-2 gap-y-2 rounded-xl border border-border p-3 sm:grid-cols-[1fr_auto_1fr_2.25rem] sm:gap-x-3 sm:border-0 sm:p-0"
                            >
                                <div class="relative min-w-0">
                                    <label :for="`home-${row.id}`" class="sr-only">Match {{ index + 1 }} home team</label>
                                    <select
                                        :id="`home-${row.id}`"
                                        :ref="(el) => setHomeRef(el, row.id)"
                                        v-model="row.home"
                                        @change="clearRowError(row.id)"
                                        class="min-h-11 w-full appearance-none rounded-xl border bg-bg py-0 pr-10 pl-3 text-base focus-visible:outline-2 focus-visible:outline-primary disabled:opacity-60 sm:text-sm"
                                        :class="[row.home ? '' : 'text-muted', rowHasError(row) ? 'border-error' : 'border-border']"
                                    >
                                        <option value="" disabled>Select team</option>
                                        <option v-for="team in optionsFor(row, 'home')" :key="team.id" :value="team.id" class="bg-surface text-text">
                                            {{ team.team_name }}
                                        </option>
                                    </select>
                                    <svg class="pointer-events-none absolute top-1/2 right-3 size-4 -translate-y-1/2 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="m6 9 6 6 6-6" />
                                    </svg>
                                </div>

                                <span class="text-center text-xs font-semibold text-muted sm:px-1 sm:text-sm" aria-hidden="true">VS</span>

                                <div class="relative min-w-0">
                                    <label :for="`away-${row.id}`" class="sr-only">Match {{ index + 1 }} away team</label>
                                    <select
                                        :id="`away-${row.id}`"
                                        v-model="row.away"
                                        @change="clearRowError(row.id)"
                                        class="min-h-11 w-full appearance-none rounded-xl border bg-bg py-0 pr-10 pl-3 text-base focus-visible:outline-2 focus-visible:outline-primary disabled:opacity-60 sm:text-sm"
                                        :class="[row.away ? '' : 'text-muted', rowHasError(row) ? 'border-error' : 'border-border']"
                                    >
                                        <option value="" disabled>Select team</option>
                                        <option v-for="team in optionsFor(row, 'away')" :key="team.id" :value="team.id" class="bg-surface text-text">
                                            {{ team.team_name }}
                                        </option>
                                    </select>
                                    <svg class="pointer-events-none absolute top-1/2 right-3 size-4 -translate-y-1/2 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="m6 9 6 6 6-6" />
                                    </svg>
                                </div>

                                <button
                                    type="button"
                                    :aria-label="`Delete match ${index + 1}`"
                                    :disabled="loading"
                                    class="col-start-2 row-span-3 row-start-1 inline-flex size-11 items-center justify-center rounded-lg text-muted hover:bg-error/10 hover:text-error focus-visible:outline-2 focus-visible:outline-error disabled:opacity-50 sm:col-start-auto sm:row-span-1 sm:row-start-auto sm:size-9"
                                    @click="removeRow(row.id)"
                                >
                                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M4 7h16M10 11v6M14 11v6M6 7l1 12a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2l1-12M9 7V4h6v3" />
                                    </svg>
                                </button>

                                <div
                                    class="col-span-full flex min-w-0 flex-col gap-2 sm:col-start-1 sm:col-end-4"
                                    role="group"
                                    :aria-labelledby="`schedule-label-${row.id}`"
                                >
                                    <div class="flex flex-wrap items-center justify-between gap-x-3 gap-y-2">
                                        <span :id="`schedule-label-${row.id}`" class="text-xs font-medium text-muted">
                                            Schedule <span class="font-normal">(optional)</span>
                                        </span>
                                        <div class="flex flex-wrap items-center gap-2">
                                            <button
                                                v-if="canCopyPrevious(index)"
                                                type="button"
                                                class="min-h-9 rounded-lg border border-border px-2.5 text-xs font-medium hover:border-primary hover:text-primary focus-visible:outline-2 focus-visible:outline-primary"
                                                @click="copyPrevious(index)"
                                            >
                                                Same as above
                                            </button>
                                            <button
                                                v-if="row.date || row.time"
                                                type="button"
                                                class="min-h-9 rounded-lg px-2.5 text-xs font-medium text-muted hover:bg-error/10 hover:text-error focus-visible:outline-2 focus-visible:outline-error"
                                                @click="clearSchedule(row)"
                                            >
                                                Clear
                                            </button>
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-2 gap-2 sm:gap-3">
                                        <div class="min-w-0">
                                            <label :for="`date-${row.id}`" class="sr-only">Match {{ index + 1 }} date</label>
                                            <input
                                                :id="`date-${row.id}`"
                                                v-model="row.date"
                                                type="date"
                                                @change="clearRowError(row.id)"
                                                class="min-h-11 w-full rounded-xl border bg-bg px-3 text-base focus-visible:outline-2 focus-visible:outline-primary disabled:opacity-60 sm:text-sm"
                                                :class="[row.date ? '' : 'text-muted', scheduleHasError(row) ? 'border-error' : 'border-border']"
                                            />
                                        </div>
                                        <div class="min-w-0">
                                            <label :for="`time-${row.id}`" class="sr-only">Match {{ index + 1 }} time</label>
                                            <input
                                                :id="`time-${row.id}`"
                                                v-model="row.time"
                                                type="time"
                                                @change="clearRowError(row.id)"
                                                class="min-h-11 w-full rounded-xl border bg-bg px-3 text-base focus-visible:outline-2 focus-visible:outline-primary disabled:opacity-60 sm:text-sm"
                                                :class="[row.time ? '' : 'text-muted', scheduleHasError(row) ? 'border-error' : 'border-border']"
                                            />
                                        </div>
                                    </div>

                                    <p v-if="formatSchedule(row)" class="text-xs text-muted">
                                        {{ formatSchedule(row) }}
                                    </p>
                                </div>

                                <p v-if="rowMessage(row)" class="col-span-full text-xs text-error" role="alert">
                                    Match {{ index + 1 }}: {{ rowMessage(row) }}
                                </p>
                            </li>
                        </ul>

                        <button
                            type="button"
                            :disabled="loading"
                            class="inline-flex min-h-11 items-center justify-center gap-2 self-stretch rounded-xl border border-dashed border-border px-4 text-sm font-semibold hover:border-primary hover:text-primary focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary disabled:opacity-50 sm:self-start"
                            @click="addRow(true)"
                        >
                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                                <path d="M12 5v14M5 12h14" />
                            </svg>
                            Add row
                        </button>
                    </fieldset>
                </template>

                <p v-if="error" class="text-sm text-error" role="alert">{{ error }}</p>
            </div>

            <footer class="grid shrink-0 grid-cols-2 gap-3 border-t border-border px-4 pt-3 pb-[max(0.75rem,env(safe-area-inset-bottom))] sm:flex sm:justify-end sm:px-5 sm:py-4">
                <button
                    type="button"
                    :disabled="loading"
                    class="min-h-11 rounded-xl border border-border px-5 text-sm font-semibold hover:border-primary hover:text-primary focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary disabled:opacity-50"
                    @click="dialog.close()"
                >
                    Cancel
                </button>
                <button
                    type="submit"
                    :disabled="!canSubmit"
                    class="inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-primary px-5 text-sm font-semibold text-on-primary hover:bg-primary-hover focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary disabled:cursor-not-allowed disabled:opacity-50 sm:min-w-36"
                >
                    <svg v-if="loading" class="size-4 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" class="opacity-25" />
                        <path d="M4 12a8 8 0 0 1 8-8" stroke="currentColor" stroke-width="4" stroke-linecap="round" class="opacity-75" />
                    </svg>
                    {{ submitLabel }}
                </button>
            </footer>
        </form>
    </dialog>
</template>

<script setup>
import { ref, computed, watch, nextTick } from 'vue'

const INITIAL_ROWS = 1

const props = defineProps({
    open: { type: Boolean, default: false },
    divisionId: { type: [Number, String], required: true },
    // [{ id, team_name }]
    teams: { type: Array, default: () => [] },
})
const emit = defineEmits(['close', 'saved'])

const dialog = ref(null)
const bodyEl = ref(null)
const loading = ref(false)
const error = ref('')
const rowErrors = ref({})

// match type — applies to every match in the batch
const matchTypes = [
    { value: 'elimination_round', label: 'Elimination round' },
    { value: 'quarter_finals', label: 'Quarter-finals' },
    { value: 'semi_finals', label: 'Semi-finals' },
    { value: 'battle_for_third', label: 'Battle for 3rd' },
    { value: 'finals', label: 'Finals' },
]
const matchType = ref('') // nothing selected until the user chooses

// game timing (minutes) — applies to every match in the batch
const timingFields = [
    { key: 'quarter', field: 'quarter_1_to_3_duration', label: 'Quarters 1–3' },
    { key: 'fourth', field: 'quarter_4_duration', label: '4th quarter' },
    { key: 'overtime', field: 'overtime_duration', label: 'Each overtime' },
]
const defaultTiming = () => ({ quarter: 0, fourth: 0, overtime: 0 })
const timing = ref(defaultTiming())
const timingErrors = ref({})

const validMinutes = (v) => Number.isInteger(v) && v >= 1 && v <= 60
const timingInvalid = computed(() => timingFields.some((f) => !validMinutes(timing.value[f.key])))
// 0 means "not set yet": it blocks saving but isn't shown as an error
const wrongMinutes = (v) => v !== 0 && !validMinutes(v)
const timingFieldHasError = (f) => wrongMinutes(timing.value[f.key]) || !!timingErrors.value[f.field]
const timingMessage = computed(() => {
    if (timingFields.some((f) => wrongMinutes(timing.value[f.key]))) return 'Enter whole minutes from 1 to 60.'
    return Object.values(timingErrors.value)[0] || ''
})
const timingSummary = computed(() => {
    if (timingInvalid.value) return 'Set the minutes for each period to continue.'
    const t = timing.value
    return `Regulation: ${t.quarter * 3 + t.fourth} min · Overtime: ${t.overtime} min each`
})
function clearTimingError(field) {
    if (timingErrors.value[field]) delete timingErrors.value[field]
}

let nextId = 1
const newRow = () => ({ id: nextId++, home: '', away: '', date: '', time: '' })
const initialRows = () => Array.from({ length: INITIAL_ROWS }, newRow)
const rows = ref(initialRows())

const homeRefs = new Map()
function setHomeRef(el, id) {
    if (el) homeRefs.set(id, el)
    else homeRefs.delete(id)
}

const isBlank = (r) => !r.home && !r.away
const incomplete = (r) => !r.home || !r.away
const filledCount = computed(() => rows.value.filter((r) => !isBlank(r)).length)

// date and time must be set together (or both left empty)
const scheduleIncomplete = (r) => !isBlank(r) && !r.date !== !r.time
const scheduleHasError = (r) => scheduleIncomplete(r) || !!rowErrors.value[r.id]?.scheduled_at

const canCopyPrevious = (index) => index > 0 && !!rows.value[index - 1]?.date && !!rows.value[index - 1]?.time

function copyPrevious(index) {
    const prev = rows.value[index - 1]
    const row = rows.value[index]
    row.date = prev.date
    row.time = prev.time
    clearRowError(row.id)
}

function clearSchedule(row) {
    row.date = ''
    row.time = ''
    clearRowError(row.id)
}

function formatSchedule(row) {
    if (!row.date || !row.time) return ''
    const d = new Date(`${row.date}T${row.time}`)
    if (Number.isNaN(d.getTime())) return ''
    const day = d.toLocaleDateString(undefined, { weekday: 'short', month: 'short', day: 'numeric' })
    const time = d.toLocaleTimeString(undefined, { hour: 'numeric', minute: '2-digit' })
    return `${day} · ${time}`
}

async function addRow(focus = false) {
    const row = newRow()
    rows.value.push(row)
    if (focus) {
        await nextTick()
        homeRefs.get(row.id)?.focus({ preventScroll: true })
        bodyEl.value?.scrollTo({ top: bodyEl.value.scrollHeight, behavior: 'smooth' })
    }
}

function removeRow(id) {
    rows.value = rows.value.filter((r) => r.id !== id)
    delete rowErrors.value[id]
    if (rows.value.length === 0) addRow()
}

// a team can't play itself
function optionsFor(row, side) {
    const other = side === 'home' ? row.away : row.home
    return props.teams.filter((t) => t.id !== other)
}

const samePair = (a, b) =>
    (a.home === b.home && a.away === b.away) || (a.home === b.away && a.away === b.home)

function rowIssue(row) {
    if (scheduleIncomplete(row)) return 'Set both date and time, or leave both empty.'
    if (incomplete(row)) return ''
    return rows.value.some((o) => o.id !== row.id && !incomplete(o) && samePair(row, o))
        ? 'This match is already in the list.'
        : ''
}

const hasIssues = computed(() => rows.value.some((r) => rowIssue(r)))
const canSubmit = computed(
    () =>
        !loading.value &&
        props.teams.length >= 2 &&
        !!matchType.value &&
        filledCount.value > 0 &&
        !hasIssues.value &&
        !timingInvalid.value,
)

const submitLabel = computed(() => {
    if (loading.value) return 'Saving…'
    return filledCount.value > 1 ? `Add ${filledCount.value} matches` : 'Add match'
})

function rowMessage(row) {
    const errs = rowErrors.value[row.id]
    return (errs ? Object.values(errs)[0] : '') || rowIssue(row)
}
const rowHasError = (row) => !!rowMessage(row)
function clearRowError(id) {
    if (rowErrors.value[id]) delete rowErrors.value[id]
}

const hasFinePointer = () => window.matchMedia?.('(hover: hover) and (pointer: fine)').matches

watch(
    () => props.open,
    async (isOpen) => {
        if (isOpen) {
            dialog.value?.showModal()
            await nextTick()
            // always open at the top so Match type is visible
            if (hasFinePointer()) homeRefs.get(rows.value[0]?.id)?.focus({ preventScroll: true })
            if (bodyEl.value) bodyEl.value.scrollTop = 0
        } else if (dialog.value?.open) {
            dialog.value.close()
        }
    },
)

function onClosed() {
    error.value = ''
    rowErrors.value = {}
    matchType.value = ''
    timing.value = defaultTiming()
    timingErrors.value = {}
    rows.value = initialRows()
    loading.value = false
    emit('close')
}

async function addNewMatches() {
    if (!canSubmit.value) return
    error.value = ''
    rowErrors.value = {}
    timingErrors.value = {}

    const submitted = rows.value.filter((r) => !isBlank(r))

    const bad = submitted.filter(incomplete)
    if (bad.length) {
        rowErrors.value = Object.fromEntries(bad.map((r) => [r.id, { incomplete: 'Select both teams.' }]))
        return
    }

    loading.value = true
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')

    try {
        const response = await fetch('/add_new_matches', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
            },
            body: JSON.stringify({
                division_id: props.divisionId,
                match_type: matchType.value,
                quarter_1_to_3_duration: timing.value.quarter,
                quarter_4_duration: timing.value.fourth,
                overtime_duration: timing.value.overtime,
                matches: submitted.map((r) => ({
                    home_team_id: r.home,
                    away_team_id: r.away,
                    scheduled_at: r.date && r.time ? `${r.date}T${r.time}` : null,
                })),
            }),
        })

        const data = await response.json()

        if (response.status === 422) {
            const next = {}
            const nextTiming = {}
            for (const [key, messages] of Object.entries(data.errors ?? {})) {
                const message = Array.isArray(messages) ? messages[0] : messages
                const match = key.match(/^matches\.(\d+)\.(.+)$/)
                const row = match ? submitted[Number(match[1])] : null
                if (row) next[row.id] = { ...next[row.id], [match[2]]: message }
                else if (timingFields.some((f) => f.field === key)) nextTiming[key] = message
                else error.value ||= message
            }
            rowErrors.value = next
            timingErrors.value = nextTiming
            if (!Object.keys(next).length && !Object.keys(nextTiming).length && !error.value) {
                error.value = 'Please check the matches.'
            }
            return
        }

        if (!response.ok || !data.success) throw new Error(data.message || 'Something went wrong.')

        emit('saved', { matches: data.matches ?? [], message: data.message })
        dialog.value.close()
    } catch (e) {
        error.value = e.message || 'Could not add the matches. Please try again.'
    } finally {
        loading.value = false
    }
}
</script>