<script setup lang="ts">
import { Fuel, X } from 'lucide-vue-next';
import { computed } from 'vue';
import { FUEL_STEPS, fuelLabel } from '@/lib/fuel';
import { cn } from '@/lib/utils';

/**
 * Fuel at check-in as a slider from E to F in eighths (optional). Until it is touched,
 * the slider is greyed out and nothing is recorded; "Kosongkan" clears it again.
 */
const props = defineProps<{ id: string; describedBy?: string; invalid?: boolean }>();
const level = defineModel<number | null>({ default: null });

const label = computed(() => fuelLabel(level.value));
const ticks = Array.from({ length: FUEL_STEPS + 1 }, (_, index) => index);

function set(event: Event): void {
    level.value = Number((event.target as HTMLInputElement).value);
}

// Touching the slider at its resting place (the middle) fires no input event, so record
// the value on release too.
function touch(event: Event): void {
    if (level.value === null) {
        set(event);
    }
}
</script>

<template>
    <div class="grid gap-1.5">
        <div class="flex items-center gap-3">
            <span class="w-4 text-center text-sm font-bold text-red-600" aria-hidden="true">E</span>
            <input
                :id="props.id"
                type="range"
                min="0"
                :max="FUEL_STEPS"
                step="1"
                :value="level ?? FUEL_STEPS / 2"
                :aria-describedby="props.describedBy"
                :aria-invalid="props.invalid || undefined"
                :aria-valuetext="level === null ? $t('work_orders.fuel_not_recorded') : label"
                :class="cn('h-11 w-full cursor-pointer accent-primary sm:h-8', level === null && 'opacity-40 grayscale')"
                @input="set"
                @pointerup="touch"
                @keyup="touch"
            />
            <span class="w-4 text-center text-sm font-bold text-green-700" aria-hidden="true">F</span>
        </div>
        <div class="mx-7 flex justify-between" aria-hidden="true">
            <span v-for="tick in ticks" :key="tick" :class="cn('w-px bg-border', tick % 2 === 0 ? 'h-2' : 'h-1')" />
        </div>
        <div class="flex min-h-9 items-center justify-between gap-2 text-sm">
            <span v-if="level === null" class="text-muted-foreground">{{ $t('work_orders.fuel_hint') }}</span>
            <span v-else class="flex items-center gap-1.5 font-semibold"><Fuel class="size-4" aria-hidden="true" /> {{ label }}</span>
            <button v-if="level !== null" type="button" class="inline-flex min-h-9 items-center gap-1 rounded-md px-2 text-muted-foreground hover:bg-muted" @click="level = null">
                <X class="size-4" aria-hidden="true" /> {{ $t('work_orders.fuel_clear') }}
            </button>
        </div>
    </div>
</template>
