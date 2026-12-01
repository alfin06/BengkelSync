<script setup lang="ts">
import { computed } from 'vue';
import { FUEL_STEPS, fuelLabel } from '@/lib/fuel';
import { cn } from '@/lib/utils';

/**
 * The fuel level at check-in as eight boxes from E to F, filled up to the level. Uses the
 * current text colour, so it prints in plain black on the SPK.
 */
const props = defineProps<{ level: number }>();

const label = computed(() => fuelLabel(props.level));
const boxes = Array.from({ length: FUEL_STEPS }, (_, index) => index);
</script>

<template>
    <span class="inline-flex items-center gap-1.5" role="img" :aria-label="`${$t('work_orders.fields.fuel_level')}: ${label}`">
        <span class="text-[0.7em] font-bold" aria-hidden="true">E</span>
        <span class="inline-flex gap-px" aria-hidden="true">
            <span v-for="box in boxes" :key="box" :class="cn('h-3 w-2 border border-current', box < level && 'bg-current')" />
        </span>
        <span class="text-[0.7em] font-bold" aria-hidden="true">F</span>
        <span class="tabular-nums">{{ label }}</span>
    </span>
</template>
