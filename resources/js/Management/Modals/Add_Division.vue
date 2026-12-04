
<template>
    <dialog
        ref="dialog"
        aria-labelledby="add-division-title"
        class="m-auto w-[min(92vw,34rem)] rounded-2xl border border-border bg-surface p-0 text-text backdrop:bg-black/60"
        @close="onClosed"
        @cancel="loading && $event.preventDefault()"
    >
        <form @submit.prevent="addNewDivision" novalidate class="flex max-h-[85vh] flex-col">
            <!-- Header -->
            <header class="flex items-center justify-between border-b border-border px-5 py-4">
                <h2 id="add-division-title" class="text-lg font-semibold">New division</h2>
                <button
                    type="button"
                    aria-label="Close"
                    :disabled="loading"
                    class="inline-flex size-9 items-center justify-center rounded-lg text-muted hover:bg-primary-subtle hover:text-text focus-visible:outline-2 focus-visible:outline-primary disabled:opacity-50"
                    @click="dialog.close()"
                >
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                        <path d="M6 6l12 12M18 6L6 18" />
                    </svg>
                </button>
            </header>

            <!-- Body -->
            <div class="overflow-y-auto px-5 py-5">
                <fieldset
                    class="flex flex-col gap-3"
                    :disabled="loading"
                    :aria-describedby="error ? 'division-type-error' : undefined"
                    :aria-invalid="!!error"
                >
                    <legend class="mb-1 text-sm font-medium">Division type</legend>

                    <div class="grid grid-cols-1 gap-2 min-[420px]:grid-cols-2">
                        <label
                            v-for="type in divisionTypes.filter(notAllowed)"
                            :key="type"
                            class="flex min-h-12 cursor-pointer items-center gap-3 rounded-xl border bg-bg px-4 py-3 text-sm font-medium transition-colors hover:border-primary has-checked:border-primary has-checked:bg-primary-subtle has-focus-visible:outline-2 has-focus-visible:outline-offset-2 has-focus-visible:outline-primary has-disabled:cursor-not-allowed has-disabled:opacity-60"
                            :class="error ? 'border-error' : 'border-border'"
                        >
                            <input
                                v-model="divisionType"
                                type="radio"
                                name="division_type"
                                :value="type"
                                class="peer sr-only"
                                @change="error = ''"
                            />
                            <!-- Radio indicator -->
                            <span
                                class="grid size-5 shrink-0 place-items-center rounded-full border border-muted transition-colors peer-checked:border-primary peer-checked:bg-primary"
                                aria-hidden="true"
                            >
                                <span class="size-2 rounded-full bg-on-primary opacity-0 transition-opacity peer-checked:opacity-100"></span>
                            </span>
                            {{ type }}
                        </label>
                    </div>

                    <p v-if="error" id="division-type-error" class="text-sm text-error" role="alert">
                        {{ error }}
                    </p>
                </fieldset>
            </div>

            <!-- Footer -->
            <footer class="flex justify-end gap-3 border-t border-border px-5 py-4">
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
                    :disabled="loading"
                    class="inline-flex min-h-11 min-w-36 items-center justify-center gap-2 rounded-xl bg-primary px-5 text-sm font-semibold text-on-primary hover:bg-primary-hover focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary disabled:cursor-not-allowed disabled:opacity-80"
                >
                    <svg v-if="loading" class="size-4 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" class="opacity-25" />
                        <path d="M4 12a8 8 0 0 1 8-8" stroke="currentColor" stroke-width="4" stroke-linecap="round" class="opacity-75" />
                    </svg>
                    {{ loading ? 'Creating…' : 'Create division' }}
                </button>
            </footer>
        </form>
    </dialog>
</template>

<script setup>
import { ref, watch } from 'vue'

const props = defineProps({
    open: { type: Boolean, default: false },
    leagueId: { type: [String, Number], required: true },
    initialDivisions: { type: Array, default: () => [], },
})
const emit = defineEmits(['close', 'saved', 'error'])

const divisionTypes = ['Mini-Midget', 'Midget', 'Junior', 'Senior', 'Junior/Senior']

const dialog = ref(null)
const divisionType = ref('')
const loading = ref(false)
const error = ref('')

function onClosed() {
    divisionType.value = ''
    error.value = ''
    loading.value = false
    emit('close')
}

function notAllowed(type) {
    const existing = props.initialDivisions.map(d => d.division_type)

    const juniorExists = existing.includes('Junior')
    const seniorExists = existing.includes('Senior')
    const juniorSeniorExists = existing.includes('Junior/Senior')

    if (existing.includes(type)) return false

    if (type === 'Junior/Senior') {
        return !juniorExists && !seniorExists
    }

    if (type === 'Junior' || type === 'Senior') {
        return !juniorSeniorExists
    }

    return true
}

watch(
    () => props.open,
    (isOpen) => {
        if (isOpen) dialog.value?.showModal()
        else if (dialog.value?.open) dialog.value.close()
    },
)

async function addNewDivision() {
    if (loading.value) return

    if (!divisionType.value) {
        error.value = 'Choose a division type.'
        return
    }

    loading.value = true
    error.value = ''

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')

    try {
        const response = await fetch('/add_new_division', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
            },
            body: JSON.stringify({
                league_id: props.leagueId,
                division_type: divisionType.value,
            }),
        })

        const data = await response.json()

        if (response.status === 422) {
            error.value = data.errors?.division_type?.[0] ?? 'Choose a valid division type.'
            emit('error', error.value)
            return
        }

        if (!response.ok || !data.success) {
            throw new Error(data.message || 'Something went wrong.')
        }

        emit('saved', { division: data.division, message: data.message })
        dialog.value.close()
    } catch (e) {
        error.value = e.message || 'Could not add the division. Please try again.'
        emit('error', error.value)
    } finally {
        loading.value = false
    }
}
</script>
