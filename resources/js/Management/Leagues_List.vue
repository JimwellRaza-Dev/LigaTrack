<template>
    <div>
        <TransitionGroup
            tag="section"
            class="grid grid-cols-[repeat(auto-fill,minmax(14rem,1fr))] gap-4"
            enter-active-class="transition duration-500 ease-out"
            enter-from-class="opacity-0 scale-90 -translate-y-2"
            enter-to-class="opacity-100 scale-100 translate-y-0"
            move-class="transition-transform duration-500 ease-out"
        >

        
            <button
                key="add"
                type="button"
                class="group flex min-h-48 w-full flex-col items-center justify-center gap-3 rounded-2xl border-2 border-dashed border-primary/60 p-5 text-primary transition-colors hover:border-primary hover:bg-primary-subtle focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
                @click="showModal = true"
            >
                <svg class="size-10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                    <path d="M12 5v14M5 12h14" />
                </svg>
                <span class="text-sm font-medium">Add new league</span>
            </button>

            <!-- League cards -->
            <article
                v-for="league in leagues"
                :key="league.id"
                class="relative flex min-h-48 flex-col gap-4 rounded-2xl border bg-surface p-5 transition-[border-color,box-shadow] duration-700"
                :class="league.isNew
                    ? 'border-primary shadow-lg shadow-primary/20 ring-2 ring-primary/40'
                    : 'border-border'"
            >
                <span
                    v-if="league.isNew"
                    class="absolute top-3 right-3 rounded-full bg-primary px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide text-on-primary"
                >
                    New
                </span>

                <header>
                    <h2 class="text-lg font-semibold">{{ league.league_name }}</h2>
                    <p class="text-xs text-muted">{{ league.date }}</p>
                </header>

                <dl class="flex flex-col gap-1 text-xs text-muted">
                    <div class="flex justify-between">
                        <dt>Teams</dt>
                        <dd class="font-medium text-text">{{ league.teams_count ?? 0 }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt>Players</dt>
                        <dd class="font-medium text-text">{{ league.players_count ?? 0 }}</dd>
                    </div>
                </dl>

                <div class="mt-auto flex flex-col gap-3">
                    <p
                        class="flex items-center gap-2 text-xs font-semibold"
                        :class="{ 'text-muted': !league.ongoing }"
                    >
                        <span
                            class="size-2 rounded-full"
                            :class="league.ongoing ? 'bg-emerald-500' : 'bg-muted'"
                            aria-hidden="true"
                        ></span>
                        {{ league.ongoing ? 'Ongoing' : 'Completed' }}
                    </p>

                    <a
                        v-if="league.ongoing"
                        :href="`/divisions/${url(league.league_name)}/${league.id}`"
                        class="inline-flex min-h-11 items-center justify-center rounded-xl bg-primary px-4 text-sm font-semibold text-on-primary transition-colors hover:bg-primary-hover focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
                    >
                        Enter
                    </a>
                    <a
                        v-else
                        href="#"
                        class="inline-flex min-h-11 items-center justify-center rounded-xl border border-border px-4 text-sm font-semibold transition-colors hover:border-primary hover:text-primary focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
                    >
                        View
                    </a>
                </div>
            </article>
        </TransitionGroup>

        <Add_League
            :open="showModal"
            @close="showModal = false"
            @saved="onLeagueSaved"
            @error="onLeagueError"
        />

        <Toast
            :show="showToast"
            :message="message"
            :type="toastType"
            @close="showToast = false"
        />
    </div>
</template>

<script setup>
import { ref, nextTick } from 'vue'
import Add_League from './Modals/Add_League.vue'
import Toast from '../Global/Toast.vue'; 

const props = defineProps({
    initialLeagues: { type: Array, default: () => [] },
})

const leagues = ref([...props.initialLeagues])
const showModal = ref(false)

const showToast = ref(false)
const message = ref('')
const toastType = ref('')



function url(value) {
    return String(value ?? '').replace(/\s+/g, '')
}

async function triggerToast(type, text) {
    toastType.value = type
    message.value = text

    showToast.value = false
    await nextTick()
    showToast.value = true
}

function onLeagueSaved({ league, message: msg }) {
    const item = { ...league, isNew: true }
    leagues.value.unshift(item)

    setTimeout(() => {
        const found = leagues.value.find(l => l.id === item.id)
        if (found) found.isNew = false
    }, 4000)

    triggerToast('success', msg || 'League Added Successfully!')
}

function onLeagueError(msg) {
    triggerToast('error', msg || 'Failed to add league.')
}


</script>