<template>
    <dialog
        ref="dialog"
        aria-labelledby="add-league-title"
        class="m-auto w-[min(92vw,44rem)] rounded-2xl border border-border bg-surface p-0 text-text backdrop:bg-black/60"
        @close="onClosed"
        @cancel="loading && $event.preventDefault()"
    >
        <form @submit.prevent="addNewLeague" class="flex max-h-[85vh] flex-col">
            <!-- Header -->
            <header class="flex items-center justify-between border-b border-border px-5 py-4">
                <h2 id="add-league-title" class="text-lg font-semibold">New league</h2>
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
            <div class="flex flex-col gap-6 overflow-y-auto px-5 py-5">
                <div class="flex flex-col gap-2">
                    <label for="league-name" class="text-sm font-medium">League name</label>
                    <input
                        id="league-name"
                        v-model="leagueName"
                        type="text"
                        required
                        autofocus
                        :disabled="loading"
                        placeholder="e.g. PBL - 2027"
                        :aria-invalid="!!error"
                        class="min-h-11 rounded-xl border bg-bg px-3 text-sm placeholder:text-muted focus-visible:outline-2 focus-visible:outline-primary disabled:opacity-60"
                        :class="error ? 'border-red-500' : 'border-border'"
                    />
                    <p v-if="error" class="text-xs text-red-500" role="alert">{{ error }}</p>
                </div>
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
                    {{ loading ? 'Creating…' : 'Create league' }}
                </button>
            </footer>
        </form>
    </dialog>
</template>

<script setup>
import { ref, watch } from 'vue'

const props = defineProps({
    open: { type: Boolean, default: false },
})
const emit = defineEmits(['close', 'saved', 'error'])

const dialog = ref(null)
const leagueName = ref('')
const loading = ref(false)
const error = ref('')

function onClosed() {
    leagueName.value = ''
    error.value = ''
    loading.value = false
    emit('close')
}

watch(
    () => props.open,
    (isOpen) => {
        if (isOpen) dialog.value?.showModal()
        else if (dialog.value?.open) dialog.value.close()
    },
)

async function addNewLeague() {
    if (loading.value) return
    loading.value = true
    error.value = ''

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')

    try {
        const response = await fetch('/add_new_league', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
            },
            body: JSON.stringify({ league_name: leagueName.value }),
        })

        const data = await response.json()

        if (response.status === 422) {
            error.value = data.errors?.league_name?.[0] ?? 'Please check the league name.'
            emit('error', error.value) 
            return
        }

        if (!response.ok || !data.success) {
            throw new Error(data.message || 'Something went wrong.')
        }

        emit('saved', { league: data.league, message: data.message })
        dialog.value.close()
    } catch (e) {
        emit('error', e.message || 'Could not add the league. Please try again.')
    } finally {
        loading.value = false
    }
}
</script>