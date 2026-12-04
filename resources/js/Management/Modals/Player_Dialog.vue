<template>
    <!--
        Add / edit a single player.
        Mobile: bottom sheet. sm and up: centered modal.
        Pass a `player` to edit it; pass nothing to add a new one.
    -->
    <dialog
        ref="dialog"
        aria-labelledby="player-dialog-title"
        class="m-auto max-h-[90dvh] w-[min(94vw,32rem)] overflow-hidden rounded-2xl border border-border bg-surface p-0 text-text backdrop:bg-black/60 max-sm:m-0 max-sm:mt-auto max-sm:max-h-[92dvh] max-sm:w-full max-sm:max-w-none max-sm:rounded-b-none max-sm:border-x-0 max-sm:border-b-0"
        @close="onClosed"
        @cancel="loading && $event.preventDefault()"
    >
        <form @submit.prevent="submit" class="flex max-h-[calc(90dvh-2px)] flex-col max-sm:max-h-[calc(92dvh-1px)]">
            <!-- Header -->
            <header class="flex shrink-0 items-center justify-between gap-3 border-b border-border px-4 py-3 sm:px-5 sm:py-4">
                <div class="min-w-0">
                    <h2 id="player-dialog-title" class="text-lg font-semibold">
                        {{ isEdit ? 'Edit player' : 'Add player' }}
                    </h2>
                    <p v-if="isEdit" class="truncate text-sm text-muted">{{ originalName }}</p>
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
            <fieldset :disabled="loading" class="grid min-h-0 grid-cols-2 content-start gap-x-4 gap-y-4 overflow-y-auto overscroll-contain px-4 py-4 sm:px-5 sm:py-5">
                <!-- First name -->
                <div class="col-span-2 flex flex-col gap-2 sm:col-span-1">
                    <label for="player-first-name" class="text-sm font-medium">First name</label>
                    <input
                        id="player-first-name"
                        ref="firstNameEl"
                        v-model="form.player_first_name"
                        @input="onNameInput('player_first_name')"
                        type="text"
                        required
                        maxlength="100"
                        autocomplete="off"
                        enterkeyhint="next"
                        placeholder="First name"
                        :aria-invalid="!!fieldErrors.player_first_name"
                        class="min-h-11 w-full rounded-xl border bg-bg px-3 text-base placeholder:text-muted focus-visible:outline-2 focus-visible:outline-primary disabled:opacity-60 sm:text-sm"
                        :class="fieldErrors.player_first_name ? 'border-error' : 'border-border'"
                    />
                    <p v-if="fieldErrors.player_first_name" class="text-xs text-error" role="alert">{{ fieldErrors.player_first_name }}</p>
                </div>

                <!-- Last name -->
                <div class="col-span-2 flex flex-col gap-2 sm:col-span-1">
                    <label for="player-last-name" class="text-sm font-medium">Last name</label>
                    <input
                        id="player-last-name"
                        v-model="form.player_last_name"
                        @input="onNameInput('player_last_name')"
                        type="text"
                        required
                        maxlength="100"
                        autocomplete="off"
                        enterkeyhint="next"
                        placeholder="Last name"
                        :aria-invalid="!!fieldErrors.player_last_name"
                        class="min-h-11 w-full rounded-xl border bg-bg px-3 text-base placeholder:text-muted focus-visible:outline-2 focus-visible:outline-primary disabled:opacity-60 sm:text-sm"
                        :class="fieldErrors.player_last_name ? 'border-error' : 'border-border'"
                    />
                    <p v-if="fieldErrors.player_last_name" class="text-xs text-error" role="alert">{{ fieldErrors.player_last_name }}</p>
                </div>

                <!-- Jersey -->
                <div class="flex flex-col gap-2">
                    <label for="player-jersey" class="text-sm font-medium">Jersey number</label>
                    <input
                        id="player-jersey"
                        v-model="form.player_jersey_number"
                        @input="fieldErrors.player_jersey_number = ''"
                        type="number"
                        min="0"
                        max="999"
                        required
                        inputmode="numeric"
                        enterkeyhint="done"
                        placeholder="e.g. 23"
                        :aria-invalid="!!jerseyError"
                        aria-describedby="player-jersey-help"
                        class="min-h-11 w-full appearance-none rounded-xl border bg-bg px-3 text-base [appearance:textfield] placeholder:text-muted focus-visible:outline-2 focus-visible:outline-primary disabled:opacity-60 sm:text-sm [&::-webkit-inner-spin-button]:appearance-none [&::-webkit-outer-spin-button]:appearance-none"
                        :class="jerseyError ? 'border-error' : 'border-border'"
                    />
                </div>

                <!-- Registration paid -->
                <div class="flex flex-col gap-2">
                    <span class="text-sm font-medium">Registration</span>
                    <label for="player-paid" class="block">
                        <input id="player-paid" v-model="form.paid" type="checkbox" class="peer sr-only" />
                        <span
                            class="inline-flex min-h-11 w-full cursor-pointer select-none items-center justify-center gap-2 rounded-xl border border-border px-3 text-sm font-semibold text-muted transition-colors hover:border-success/60 peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-primary peer-checked:border-success peer-checked:bg-success/10 peer-checked:text-success peer-disabled:cursor-not-allowed peer-disabled:opacity-60"
                        >
                            <span class="grid size-4 shrink-0 place-items-center rounded-full border border-current">
                                <svg
                                    v-show="form.paid"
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
                            {{ form.paid ? 'Paid' : 'Unpaid' }}
                        </span>
                    </label>
                </div>

                <!-- Jersey error -->
                <p v-if="jerseyError" id="player-jersey-help" class="col-span-2 -mt-1 text-xs text-error" role="alert">
                    {{ jerseyError }}
                </p>

                <!-- Numbers already taken by other players (red = the one you typed clashes) -->
                <div class="col-span-2">
                    <Jersey_Number_In_Use :numbers="taken" :conflicts="jerseyTaken ? [form.player_jersey_number] : []" />
                </div>

                <!-- Keep adding (add mode only) -->
                <label v-if="!isEdit" class="col-span-2 inline-flex min-h-11 cursor-pointer items-center gap-3 text-sm">
                    <input v-model="addAnother" type="checkbox" class="size-5 rounded accent-primary focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary" />
                    Add another player after saving
                </label>

                <!-- Confirmation after "add another" -->
                <p v-if="justAdded" class="col-span-2 inline-flex items-center gap-2 text-sm font-medium text-success" role="status">
                    <svg class="size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M5 12.5l4.5 4.5L19 7.5" />
                    </svg>
                    {{ justAdded }}
                </p>

                <p v-if="error" class="col-span-2 text-sm text-error" role="alert">{{ error }}</p>
            </fieldset>

            <!-- Footer -->
            <footer class="grid shrink-0 grid-cols-2 gap-3 border-t border-border px-4 pt-3 pb-[max(0.75rem,env(safe-area-inset-bottom))] sm:flex sm:justify-end sm:px-5 sm:py-4">
                <button
                    type="button"
                    :disabled="loading"
                    class="min-h-11 rounded-xl border border-border px-5 text-sm font-semibold hover:border-primary hover:text-primary focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary disabled:opacity-50"
                    @click="dialog.close()"
                >
                    {{ justAdded ? 'Done' : 'Cancel' }}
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
                    {{ loading ? 'Saving…' : isEdit ? 'Save changes' : 'Add player' }}
                </button>
            </footer>
        </form>
    </dialog>
</template>

<script setup>
import { ref, computed, watch, nextTick } from 'vue'
import Jersey_Number_In_Use from '../Components/Jersey_Number_In_Use.vue';

const props = defineProps({
    open: { type: Boolean, default: false },
    teamId: { type: [Number, String], default: null },
    player: { type: Object, default: null },
    takenJerseys: { type: Array, default: () => [] },
})
const emit = defineEmits(['close', 'saved'])

const dialog = ref(null)
const firstNameEl = ref(null)
const loading = ref(false)
const error = ref('')
const fieldErrors = ref({})
const addAnother = ref(false)
const justAdded = ref('')

const isEdit = computed(() => !!props.player)
const originalName = computed(() =>
    props.player ? `${props.player.player_first_name ?? ''} ${props.player.player_last_name ?? ''}`.trim() : '',
)

const blankForm = () => ({
    player_jersey_number: '',
    player_first_name: '',
    player_last_name: '',
    paid: false,
})
const form = ref(blankForm())
const initialSnapshot = ref('')

const isPaid = (p) => p.paid === true || p.paid === 1 || p.paid === '1'

const snapshot = (f) =>
    JSON.stringify([
        String(f.player_jersey_number ?? '').trim(),
        f.player_first_name.trim(),
        f.player_last_name.trim(),
        !!f.paid,
    ])

const isDirty = computed(() => snapshot(form.value) !== initialSnapshot.value)

const taken = computed(() => {
    const own =
        props.player && props.player.player_jersey_number !== null && props.player.player_jersey_number !== ''
            ? Number(props.player.player_jersey_number)
            : null
    return [...new Set(props.takenJerseys.map(Number))].filter((n) => n !== own).sort((a, b) => a - b)
})

const jerseyTaken = computed(
    () => form.value.player_jersey_number !== '' && taken.value.includes(Number(form.value.player_jersey_number)),
)

const jerseyError = computed(
    () => fieldErrors.value.player_jersey_number || (jerseyTaken.value ? 'That jersey number is already taken on this team.' : ''),
)

const canSubmit = computed(() => !loading.value && !jerseyTaken.value && (!isEdit.value || isDirty.value))

function formatTitle(value) {
    return value.replace(/\b\w/g, (char) => char.toUpperCase())
}

function onNameInput(field) {
    form.value[field] = formatTitle(form.value[field])
    fieldErrors.value[field] = ''
}

const hasFinePointer = () => window.matchMedia?.('(hover: hover) and (pointer: fine)').matches

watch(
    () => props.open,
    async (isOpen) => {
        if (isOpen) {
            error.value = ''
            fieldErrors.value = {}
            justAdded.value = ''
            form.value = props.player
                ? {
                      player_jersey_number: props.player.player_jersey_number ?? '',
                      player_first_name: props.player.player_first_name ?? '',
                      player_last_name: props.player.player_last_name ?? '',
                      paid: isPaid(props.player),
                  }
                : blankForm()
            initialSnapshot.value = snapshot(form.value)

            dialog.value?.showModal()
            await nextTick()
            if (hasFinePointer()) firstNameEl.value?.focus()
        } else if (dialog.value?.open) {
            dialog.value.close()
        }
    },
)

function onClosed() {
    loading.value = false
    emit('close')
}

async function submit() {
    if (!canSubmit.value) return
    loading.value = true
    error.value = ''
    fieldErrors.value = {}
    justAdded.value = ''

    const editing = isEdit.value
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')

    try {
        const response = await fetch(editing ? `/update_player/${props.player.id}` : '/add_new_player', {
            method: editing ? 'PUT' : 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
            },
            body: JSON.stringify({
                team_id: props.teamId,
                player_jersey_number: form.value.player_jersey_number === '' ? null : Number(form.value.player_jersey_number),
                player_first_name: form.value.player_first_name.trim(),
                player_last_name: form.value.player_last_name.trim(),
                paid: !!form.value.paid,
            }),
        })

        const data = await response.json()

        if (response.status === 422) {
            const next = {}
            for (const [key, messages] of Object.entries(data.errors ?? {})) {
                next[key] = Array.isArray(messages) ? messages[0] : messages
            }
            fieldErrors.value = next

            const known = ['player_jersey_number', 'player_first_name', 'player_last_name']
            const other = Object.entries(next).find(([key]) => !known.includes(key))
            if (other) error.value = other[1]
            else if (!Object.keys(next).length) error.value = 'Please check the player details.'
            return
        }

        if (!response.ok || !data.success) {
            throw new Error(data.message || 'Something went wrong.')
        }

        emit('saved', { player: data.player, mode: editing ? 'edit' : 'add', message: data.message })

        if (!editing && addAnother.value) {
            justAdded.value = `${data.player.player_first_name} ${data.player.player_last_name} added`
            form.value = blankForm()
            initialSnapshot.value = snapshot(form.value)
            loading.value = false 
            await nextTick()
            firstNameEl.value?.focus()
        } else {
            dialog.value.close()
        }
    } catch (e) {
        error.value = e.message || 'Could not save the player. Please try again.'
    } finally {
        loading.value = false
    }
}
</script>