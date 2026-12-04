<template>
    <div class="flex w-full items-center gap-2" role="group" :aria-label="`${label} fouls, quarter ${quarter}`">
        <span
            class="flex h-6 shrink-0 items-center rounded-full border px-2 text-[11px] font-bold tabular-nums"
            :class="count >= max ? 'border-error text-error' : 'border-border text-muted'"
            :title="`Quarter ${quarter} team fouls`"
        >
            Q{{ quarter }} fouls
        </span>

        <div class="ml-auto flex items-center gap-1">
            <button
                v-for="i in max"
                :key="i"
                type="button"
                :disabled="i - 1 > count || i - 1 < count - 1"
                :title="i - 1 < count ? (i === count ? 'Tap to undo this foul' : '') : i - 1 === count ? 'Tap to add a team foul' : ''"
                :aria-label="i - 1 < count ? `Remove ${label} foul ${i}` : `Add ${label} foul ${i}`"
                :aria-pressed="i - 1 < count"
                class="flex size-6 shrink-0 items-center justify-center rounded border transition-colors focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-primary disabled:cursor-default"
                :class="[
                    count >= max ? 'border-error bg-error/10' : i - 1 < count ? 'border-error' : 'border-muted',
                    i - 1 === count && count < max ? 'hover:border-primary' : '',
                ]"
                @click="emit('set', i - 1 < count ? i - 1 : i)"
            >
                <svg
                    v-if="i - 1 < count"
                    viewBox="0 0 20 20"
                    class="size-3.5 text-error"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2.6"
                    stroke-linecap="round"
                    aria-hidden="true"
                >
                    <path d="M4 4l12 12M16 4 4 16" />
                </svg>
                <span v-else-if="i - 1 === count" class="text-xs leading-none text-muted" aria-hidden="true">+</span>
            </button>

            <span v-if="count >= max" class="ml-1 text-[11px] font-bold text-error">Bonus</span>
        </div>
    </div>
</template>

<script setup>
defineProps({
    count: { type: Number, required: true },
    quarter: { type: Number, required: true },
    label: { type: String, default: 'Team' },
    max: { type: Number, default: 5 },
});
const emit = defineEmits(['set']);
</script>