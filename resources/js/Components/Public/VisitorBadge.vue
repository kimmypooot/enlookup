<script setup>
import { onMounted, ref } from 'vue';
import Icon from '../UI/Icon.vue';

/**
 * "Visitors · 1,234": counts this visit (once per 30 minutes per address) a
 * moment after the page loads, then counts up to the total. Hidden if the
 * counter cannot be reached.
 */
const props = defineProps({
    initial: { type: Number, default: null },
});

const total = ref(props.initial);
const shown = ref(props.initial);
const failed = ref(false);

const countUp = (end) => {
    const start = performance.now();
    const duration = 900;

    const step = (now) => {
        const progress = Math.min((now - start) / duration, 1);
        shown.value = Math.round((1 - Math.pow(1 - progress, 3)) * end);

        if (progress < 1) requestAnimationFrame(step);
    };

    requestAnimationFrame(step);
};

onMounted(() => {
    window.setTimeout(async () => {
        try {
            const response = await fetch('/api/public/visits', { method: 'POST', headers: { Accept: 'application/json' } });
            if (!response.ok) throw new Error('visit not recorded');

            total.value = (await response.json()).total;
            window.matchMedia('(prefers-reduced-motion: reduce)').matches ? (shown.value = total.value) : countUp(total.value);
        } catch {
            failed.value = total.value === null;
        }
    }, 900);
});
</script>

<template>
    <div
        v-if="!failed"
        class="inline-flex items-center gap-1.5 rounded-full border border-white/15 bg-white/10 px-3 py-1 text-xs text-white/80"
        title="Total unique visitors (the same address is counted once per 30 minutes)"
    >
        <Icon name="users" size="xs" />
        <span>Visitors</span>
        <span aria-hidden="true">&middot;</span>
        <span class="font-semibold tabular-nums text-white">{{ shown === null ? '...' : shown.toLocaleString('en-PH') }}</span>
    </div>
</template>