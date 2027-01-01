<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

defineProps({
    links: {
        type: Array,
        required: true,
    },
});

const page = usePage();
const primaryColor = computed(() => page.props.site_settings?.primary_color || '#6fb3b8');
</script>

<template>
    <nav v-if="links.length > 3" class="flex flex-wrap items-center justify-center gap-1.5 mt-10" aria-label="Pagination">
        <template v-for="(link, idx) in links" :key="idx">
            <span
                v-if="!link.url"
                class="px-3.5 py-2 text-sm rounded-full text-gray-400 bg-white/60 cursor-not-allowed"
                v-html="link.label"
            />
            <Link
                v-else
                :href="link.url"
                prefetch
                class="px-3.5 py-2 text-sm font-medium rounded-full transition-colors"
                :class="link.active ? 'text-white shadow-sm' : 'bg-white text-gray-700 hover:bg-gray-100 shadow-sm'"
                :style="link.active ? { backgroundColor: primaryColor } : {}"
                v-html="link.label"
            />
        </template>
    </nav>
</template>
