<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
    links: { type: Array, default: () => [] },
});
</script>

<template>
    <nav v-if="links.length > 3" class="flex items-center justify-center gap-1.5 mt-6">
        <template v-for="(link, index) in links" :key="index">
            <Link
                v-if="link.url"
                :href="link.url"
                class="px-3 py-1.5 rounded-lg text-xs font-medium border shadow-sm transition-all"
                :class="link.active
                    ? 'bg-indigo-600 text-white border-indigo-600'
                    : 'bg-white border-gray-200 text-gray-600 hover:text-gray-900 hover:border-gray-300'"
                v-html="link.label"
            />
            <span v-else class="px-3 py-1.5 text-xs text-gray-300" v-html="link.label" />
        </template>
    </nav>
</template>
