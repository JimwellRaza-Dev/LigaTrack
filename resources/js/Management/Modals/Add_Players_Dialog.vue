<template>
    <dialog
        ref="dialog"
        aria-labelledby="add-players-title"
        class="m-auto max-h-[90dvh] w-[min(94vw,56rem)] overflow-hidden rounded-2xl border border-border bg-surface p-0 text-text backdrop:bg-black/60 max-sm:m-0 max-sm:mt-auto max-sm:max-h-[92dvh] max-sm:w-full max-sm:max-w-none max-sm:rounded-b-none max-sm:border-x-0 max-sm:border-b-0"
        @close="onClosed"
        @cancel="loading && $event.preventDefault()"
    >
        <form @submit.prevent="addNewPlayers" class="flex max-h-[calc(90dvh-2px)] flex-col max-sm:max-h-[calc(92dvh-1px)]">
            <!-- Header -->
            <header class="flex shrink-0 items-center justify-between gap-3 border-b border-border px-4 py-3 sm:px-5 sm:py-4">
                <div class="min-w-0">
                    <h2 id="add-players-title" class="text-lg font-semibold">Add players</h2>
                    <p v-if="teamName" class="truncate text-sm text-muted">to {{ teamName }}</p>
                </div>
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

            <!-- Body -->
            <div ref="bodyEl" class="flex min-h-0 flex-col gap-5 overflow-y-auto overscroll-contain px-4 py-4 sm:gap-6 sm:px-5 sm:py-5">

                <Jersey_Number_In_Use 
                    :numbers="takenJerseys" 
                    :conflicts="conflictNumbers" 
                />

                <fieldset class="flex flex-col gap-3" :disabled="loading">
                    <div class="flex flex-wrap items-baseline justify-between gap-x-3 gap-y-1">
                        <legend class="text-sm font-medium">Players</legend>
                        <p class="text-xs text-muted" role="status" aria-live="polite">
                            {{ filledCount }} added<span class="max-sm:hidden"> · blank rows are ignored</span>
                        </p>
                    </div>

                    <!-- Column headers (sm and up) -->
                    <div class="hidden items-center gap-3 px-1 text-xs text-muted sm:grid sm:grid-cols-[5rem_1fr_1fr_5.5rem_2.25rem]" aria-hidden="true">
                        <span>Jersey #</span>
                        <span>First name</span>
                        <span>Last name</span>
                        <span>Reg. paid</span>
                        <span></span>
                    </div>

                    <ul class="flex flex-col gap-3">
                        
                        <li
                            v-for="(player, index) in players"
                            :key="player.id"
                            class="grid grid-cols-6 items-end gap-3 rounded-xl border border-border p-3 sm:grid-cols-[5rem_1fr_1fr_5.5rem_2.25rem] sm:items-center sm:border-0 sm:p-0"
                        >
                            <!-- Jersey number -->
                            <div class="order-1 col-span-2 flex flex-col gap-1 sm:order-none sm:col-span-1">
                                <label :for="`jersey-${player.id}`" class="text-xs text-muted sm:sr-only">Jersey #</label>
                                <input
                                    :id="`jersey-${player.id}`"
                                    :ref="(el) => setJerseyRef(el, player.id)"
                                    v-model="player.player_jersey_number"
                                    @input="clearRowError(player.id)"
                                    type="number"
                                    min="0"
                                    max="999"
                                    inputmode="numeric"
                                    enterkeyhint="next"
                                    placeholder="#"
                                    :aria-label="`Player ${index + 1} jersey number`"
                                    :aria-invalid="!!(rowError(player.id, 'player_jersey_number') || jerseyIssue(player))"
                                    class="min-h-11 w-full appearance-none rounded-xl border bg-bg px-3 text-base [appearance:textfield] placeholder:text-muted focus-visible:outline-2 focus-visible:outline-primary disabled:opacity-60 sm:text-sm [&::-webkit-inner-spin-button]:appearance-none [&::-webkit-outer-spin-button]:appearance-none"
                                    :class="rowError(player.id, 'player_jersey_number') || jerseyIssue(player) ? 'border-error' : 'border-border'"
                                />
                            </div>

                            <!-- First name -->
                            <div class="order-2 col-span-3 flex min-w-0 flex-col gap-1 sm:order-none sm:col-span-1">
                                <label :for="`first-${player.id}`" class="text-xs text-muted sm:sr-only">First name</label>
                                <input
                                    :id="`first-${player.id}`"
                                    v-model="player.player_first_name"
                                    @input="onNameInput(player, 'player_first_name')"
                                    type="text"
                                    maxlength="100"
                                    autocomplete="off"
                                    enterkeyhint="next"
                                    placeholder="First name"
                                    :aria-label="`Player ${index + 1} first name`"
                                    :aria-invalid="!!rowError(player.id, 'player_first_name')"
                                    class="min-h-11 w-full rounded-xl border bg-bg px-3 text-base placeholder:text-muted focus-visible:outline-2 focus-visible:outline-primary disabled:opacity-60 sm:text-sm"
                                    :class="rowError(player.id, 'player_first_name') ? 'border-error' : 'border-border'"
                                />
                            </div>

                            <!-- Last name -->
                            <div class="order-4 col-span-4 flex min-w-0 flex-col gap-1 sm:order-none sm:col-span-1">
                                <label :for="`last-${player.id}`" class="text-xs text-muted sm:sr-only">Last name</label>
                                <input
                                    :id="`last-${player.id}`"
                                    v-model="player.player_last_name"
                                    @input="onNameInput(player, 'player_last_name')"
                                    type="text"
                                    maxlength="100"
                                    autocomplete="off"
                                    enterkeyhint="done"
                                    placeholder="Last name"
                                    :aria-label="`Player ${index + 1} last name`"
                                    :aria-invalid="!!rowError(player.id, 'player_last_name')"
                                    class="min-h-11 w-full rounded-xl border bg-bg px-3 text-base placeholder:text-muted focus-visible:outline-2 focus-visible:outline-primary disabled:opacity-60 sm:text-sm"
                                    :class="rowError(player.id, 'player_last_name') ? 'border-error' : 'border-border'"
                                />
                            </div>

                            <!-- Registration paid -->
                            <label :for="`paid-${player.id}`" class="order-5 col-span-2 block sm:order-none sm:col-span-1">
                                <input
                                    :id="`paid-${player.id}`"
                                    v-model="player.paid"
                                    type="checkbox"
                                    :aria-label="`Player ${index + 1} registration paid`"
                                    class="peer sr-only"
                                />
                                <span
                                    class="inline-flex min-h-11 w-full cursor-pointer select-none items-center justify-center gap-1.5 rounded-xl border border-border px-2 text-xs font-semibold text-muted transition-colors hover:border-success/60 peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-primary peer-checked:border-success peer-checked:bg-success/10 peer-checked:text-success peer-disabled:cursor-not-allowed peer-disabled:opacity-60"
                                >
                                    <span class="grid size-4 shrink-0 place-items-center rounded-full border border-current">
                                        <svg
                                            v-show="player.paid"
                                            class="size-3"
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="3.5"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            aria-hidden="true"
                                        >
                                            <path d="M5 12.5l4.5 4.5L19 7.5" />
                                        </svg>
                                    </span>
                                    {{ player.paid ? 'Paid' : 'Unpaid' }}
                                </span>
                            </label>

                            <!-- Delete row -->
                            <button
                                type="button"
                                :aria-label="`Delete player ${index + 1}`"
                                :disabled="loading"
                                class="order-3 col-span-1 inline-flex h-11 w-full items-center justify-center rounded-lg text-muted hover:bg-error/10 hover:text-error focus-visible:outline-2 focus-visible:outline-error disabled:opacity-50 sm:order-none sm:h-9 sm:w-9"
                                @click="removePlayer(player.id)"
                            >
                                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M4 7h16M10 11v6M14 11v6M6 7l1 12a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2l1-12M9 7V4h6v3" />
                                </svg>
                            </button>

                            <!-- Row message -->
                            <p
                                v-if="rowMessage(player)"
                                class="order-6 col-span-6 text-xs text-error sm:order-none sm:col-span-5"
                                role="alert"
                            >
                                Player {{ index + 1 }}: {{ rowMessage(player) }}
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

                <p v-if="error" class="text-sm text-error" role="alert">{{ error }}</p>
            </div>

            <!-- Footer -->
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
import Jersey_Number_In_Use from '../Components/Jersey_Number_In_Use.vue';

const INITIAL_PLAYER_ROWS = 1

const props = defineProps({
    open: { type: Boolean, default: false },
    teamId: { type: [Number, String], default: null },
    teamName: { type: String, default: '' },
    takenJerseys: { type: Array, default: () => [] },
})
const emit = defineEmits(['close', 'saved'])

const dialog = ref(null)
const bodyEl = ref(null)
const loading = ref(false)
const error = ref('')
const rowErrors = ref({})

// ---- Rows ----
let nextId = 1
function newPlayer() {
    return {
        id: nextId++,
        player_jersey_number: '',
        player_first_name: '',
        player_last_name: '',
        paid: false,
    }
}
function initialPlayers() {
    return Array.from({ length: INITIAL_PLAYER_ROWS }, newPlayer)
}
const players = ref(initialPlayers())

const jerseyRefs = new Map()
function setJerseyRef(el, id) {
    if (el) jerseyRefs.set(id, el)
    else jerseyRefs.delete(id)
}

const hasJersey = (p) => String(p.player_jersey_number ?? '').trim() !== ''

function isBlank(p) {
    return !hasJersey(p) && p.player_first_name.trim() === '' && p.player_last_name.trim() === '' && !p.paid
}

const incomplete = (p) => !hasJersey(p) || p.player_first_name.trim() === '' || p.player_last_name.trim() === ''

const filledCount = computed(() => players.value.filter((p) => !isBlank(p)).length)

async function addRow(focus = false) {
    const player = newPlayer()
    players.value.push(player)
    if (focus) {
        await nextTick()
        jerseyRefs.get(player.id)?.focus({ preventScroll: true })
        bodyEl.value?.scrollTo({ top: bodyEl.value.scrollHeight, behavior: 'smooth' })
    }
}

function removePlayer(id) {
    players.value = players.value.filter((p) => p.id !== id)
    delete rowErrors.value[id]
    if (players.value.length === 0) addRow()
}

const takenSet = computed(() => new Set(props.takenJerseys.map(Number)))

function jerseyIssue(p) {
    if (!hasJersey(p)) return ''
    const n = Number(p.player_jersey_number)
    if (takenSet.value.has(n)) return `Jersey #${n} is already used on this team.`
    const duplicate = players.value.some((o) => o.id !== p.id && hasJersey(o) && Number(o.player_jersey_number) === n)
    return duplicate ? `Jersey #${n} is used more than once in this form.` : ''
}

const conflictNumbers = computed(() =>
    players.value.filter((p) => hasJersey(p) && takenSet.value.has(Number(p.player_jersey_number))).map((p) => Number(p.player_jersey_number)),
)

const hasIssues = computed(() => players.value.some((p) => !isBlank(p) && jerseyIssue(p)))

const canSubmit = computed(() => !loading.value && filledCount.value > 0 && !hasIssues.value)

const submitLabel = computed(() => {
    if (loading.value) return 'Saving…'
    return filledCount.value > 1 ? `Add ${filledCount.value} players` : 'Add player'
})

function rowError(id, field) {
    return rowErrors.value[id]?.[field]
}
function rowMessage(p) {
    const errs = rowErrors.value[p.id]
    return (errs ? Object.values(errs)[0] : '') || jerseyIssue(p)
}
function clearRowError(id) {
    if (rowErrors.value[id]) delete rowErrors.value[id]
}

function formatTitle(value) {
    return value.replace(/\b\w/g, (char) => char.toUpperCase())
}
function onNameInput(player, field) {
    player[field] = formatTitle(player[field])
    clearRowError(player.id)
}

const hasFinePointer = () => window.matchMedia?.('(hover: hover) and (pointer: fine)').matches

watch(
    () => props.open,
    async (isOpen) => {
        if (isOpen) {
            dialog.value?.showModal()
            await nextTick()
            if (hasFinePointer()) jerseyRefs.get(players.value[0]?.id)?.focus()
        } else if (dialog.value?.open) {
            dialog.value.close()
        }
    },
)

function onClosed() {
    error.value = ''
    rowErrors.value = {}
    players.value = initialPlayers()
    loading.value = false
    emit('close')
}

async function addNewPlayers() {
    if (!canSubmit.value) return
    error.value = ''
    rowErrors.value = {}

    const submitted = players.value.filter((p) => !isBlank(p))

    const bad = submitted.filter(incomplete)
    if (bad.length) {
        rowErrors.value = Object.fromEntries(
            bad.map((p) => [p.id, { incomplete: 'Jersey number, first name and last name are required.' }]),
        )
        return
    }

    loading.value = true

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
    const payloadPlayers = submitted.map((p) => ({
        player_jersey_number: Number(p.player_jersey_number),
        player_first_name: p.player_first_name.trim(),
        player_last_name: p.player_last_name.trim(),
        paid: !!p.paid,
    }))

    try {
        const response = await fetch('/add_new_players', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
            },
            body: JSON.stringify({
                team_id: props.teamId,
                players: payloadPlayers,
            }),
        })

        const data = await response.json()

        if (response.status === 422) {
            const nextRowErrors = {}

            for (const [key, messages] of Object.entries(data.errors ?? {})) {
                const message = Array.isArray(messages) ? messages[0] : messages
                const match = key.match(/^players\.(\d+)\.(.+)$/)
                if (match) {
                    const row = submitted[Number(match[1])]
                    if (row) {
                        nextRowErrors[row.id] = { ...nextRowErrors[row.id], [match[2]]: message }
                    }
                } else {
                    error.value ||= message
                }
            }

            rowErrors.value = nextRowErrors
            if (!Object.keys(nextRowErrors).length && !error.value) error.value = 'Please check the player details.'
            return
        }

        if (!response.ok || !data.success) {
            throw new Error(data.message || 'Something went wrong.')
        }

        emit('saved', { players: data.players ?? [], message: data.message })
        dialog.value.close()
    } catch (e) {
        error.value = e.message || 'Could not add the players. Please try again.'
    } finally {
        loading.value = false
    }
}
</script>