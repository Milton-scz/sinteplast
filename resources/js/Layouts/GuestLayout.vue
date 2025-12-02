<script setup>
import { onMounted } from 'vue';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import { Link } from '@inertiajs/vue3';

onMounted(() => {
    const theme = localStorage.getItem('theme') || 'light';
    document.documentElement.setAttribute('class', `theme-${theme}`);
});
</script>

<template>
    <div
        class="flex min-h-screen flex-col items-center bg-[var(--bg-color)] text-[var(--text-color)] pt-6 sm:justify-center sm:pt-0 transition-colors"
    >
        <div>
            <Link href="/">
                <ApplicationLogo class="h-20 w-20 fill-current text-[var(--text-color)]" />
            </Link>
        </div>

        <div
            class="mt-6 w-full overflow-hidden bg-card-background px-6 py-4 shadow-md sm:max-w-md sm:rounded-lg transition-colors"
        >
            <slot />
        </div>
    </div>
</template>
