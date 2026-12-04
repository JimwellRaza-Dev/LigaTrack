<template>
    <section
        v-if="sorted.length"
        class="rounded-xl border border-border bg-bg px-3 py-2.5"
        aria-label="Jersey numbers already in use"
    >
        <p class="text-xs font-medium text-muted">
            Numbers already in use
            <span class="tabular-nums">({{ sorted.length }})</span>
        </p>

        <ul class="mt-2 flex max-h-24 flex-wrap gap-1.5 overflow-y-auto">
            <li
                v-for="number in sorted"
                :key="number"
                class="inline-grid min-w-8 place-items-center rounded-full px-2 py-0.5 text-xs font-semibold tabular-nums"
                :class="conflictSet.has(number) ? 'bg-error/10 text-error' : 'bg-primary-subtle text-primary'"
            >
                {{ number }}
            </li>
        </ul>
    </section>
</template>

<script setup>
import { computed } from 'vue'

const props = defineProps({
    numbers: { type: Array, default: () => [] },
    conflicts: { type: Array, default: () => [] },
})

const sorted = computed(() =>
    [...new Set(props.numbers.map(Number).filter((n) => Number.isFinite(n)))].sort((a, b) => a - b),
)
const conflictSet = computed(() => new Set(props.conflicts.map(Number)))
</script>