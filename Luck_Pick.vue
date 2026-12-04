<template>
    <button class="p-2 rounded-lg bg-white text-green-400"
        type="button"
        @click="generate">
        <span>click</span>
        <span>{{ gn }}</span>
    </button>
</template>

<script setup>

import { ref } from 'vue';

const n1 = ref(0);
const n2 = ref(0);
const n3 = ref(0);
const n4 = ref(0);
const n5 = ref(0);
const n6 = ref(0);

const an = [
    1,2,3,4,5,6,7,8,9,
    10,11,12,13,14,15,16,17,18,19,
    20,21,22,23,24,25,26,27,28,29,
    30,31,32,33,34,35,36,37,38,39,
    40,41,42,43,44,45,46,47,48,49,
    50,51,52,53,54,55,56,57,58
];

const gn = ref([]);

function generate() {
    const available = an.filter(num => !gn.value.includes(num));

    if (available.length < 6) {
        alert('Not enough available numbers!');
        return;
    }

    const selected = [];

    while (selected.length < 6) {
        const randomIndex = Math.floor(Math.random() * available.length);
        selected.push(available.splice(randomIndex, 1)[0]);
    }

    n1.value = selected[0];
    n2.value = selected[1];
    n3.value = selected[2];
    n4.value = selected[3];
    n5.value = selected[4];
    n6.value = selected[5];

    gn.value.push(...selected);
}

</script>