<script setup lang="ts">
import { computed } from 'vue';

/**
 * A Rupiah amount on a summary card, e.g. "Rp 125.450.000" from the server's Money::format().
 * "Rp" is shown smaller so the number stands out, and the size follows the card's width
 * (see `.amount` in app.css). Place it inside an element with the `amount-box` class.
 */
const props = defineProps<{ label: string }>();

const parts = computed(() => {
    const match = /^(-?)\s*Rp\s*(.*)$/.exec(props.label.trim());

    return match ? { prefix: `${match[1] ?? ''}Rp`, number: match[2] ?? '' } : { prefix: '', number: props.label };
});

// Digits decide the size step: up to 999.999.999 normal, billions smaller, beyond that smallest.
const length = computed(() => {
    const digits = parts.value.number.replace(/\D/g, '').length;

    return digits > 12 ? 'huge' : digits > 9 ? 'long' : 'normal';
});
</script>

<template>
    <span class="amount" :data-length="length"
        ><span v-if="parts.prefix" class="amount-prefix">{{ parts.prefix }}</span> <span class="whitespace-nowrap">{{ parts.number }}</span></span
    >
</template>
