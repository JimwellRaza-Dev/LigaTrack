<template>
    <div class="flex w-full items-center gap-2" role="group" :aria-label="`${label} timeouts, quarter ${quarter + 1}`">
        <span
            class="flex h-6 shrink-0 items-center rounded-full border px-2 text-[11px] font-bold"
            :class="left === 0 ? 'border-error text-error' : 'border-border text-muted'"
            :title="`Quarter ${quarter + 1} timeouts`"
        >
            Timeouts
        </span>

        <div class="ml-auto flex items-center gap-1">
            <button
                v-for="i in count"
                :key="i"
                type="button"
                :disabled="i - 1 > used || i - 1 < used - 1"
                :title="i - 1 < used ? (i === used ? 'Tap to undo this timeout' : '') : i - 1 === used ? 'Tap to use a timeout' : ''"
                :aria-label="i - 1 < used ? `Remove ${label} timeout ${i}` : `Use ${label} timeout ${i}`"
                class="flex h-6 w-11 shrink-0 items-center justify-center rounded border text-[11px] font-semibold tabular-nums transition-colors focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-primary disabled:cursor-default"
                :class="i - 1 < used
                    ? 'border-primary bg-primary text-on-primary'
                    : 'border-muted text-muted'
                    + (i - 1 === used ? ' hover:border-primary hover:text-primary' : '')"
                @click="emit('toggle', quarter, i - 1)"
            >
                <template v-if="i - 1 < used">{{ times[quarter][i - 1] }}</template>
                <template v-else-if="i - 1 === used"><span class="text-xs leading-none" aria-hidden="true">+</span></template>
            </button>
        </div>
    </div>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
    // times[quarter] = list of game-clock times when timeouts were called
    times: { type: Array, required: true },
    // timeouts allowed in each quarter
    perQuarter: { type: Number, default: 2 },
    // 0-3 = current quarter
    quarter: { type: Number, default: 0 },
    label: { type: String, default: 'Team' },
});
const emit = defineEmits(['toggle']);

const count = computed(() => props.perQuarter);
const used = computed(() => props.times[props.quarter].length);
const left = computed(() => count.value - used.value);
</script>