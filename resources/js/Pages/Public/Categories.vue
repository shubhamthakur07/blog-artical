<script setup>
import { Head, Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import PublicLayout from '@/Layouts/PublicLayout.vue';

defineProps({
    categories: {
        type: Array,
        required: true,
    },
});

const page = usePage();
const settings = computed(() => page.props.site_settings || {});
const primaryColor = computed(() => settings.value.primary_color || '#6fb3b8');
</script>

<template>
    <Head>
        <title>{{ `Categories — ${settings.site_name || 'Keto Burn Guide'}` }}</title>
        <meta name="description" :content="settings.default_meta_description" />
    </Head>

    <PublicLayout>
        <div class="bg-white rounded-xl shadow-sm p-7 mb-8 text-center">
            <h1 class="font-serif text-3xl font-bold text-gray-800">Explore Categories</h1>
            <p class="mt-2 text-gray-600 text-sm sm:text-base">Browse stories, recipes, and guides by topic.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <Link
                v-for="cat in categories"
                :key="cat.id"
                :href="`/category/${cat.slug}`"
                prefetch
                class="bg-white rounded-xl shadow-sm hover:shadow-md transition-shadow p-6 flex flex-col justify-between"
            >
                <div>
                    <h2 class="font-serif text-xl font-bold text-gray-800 mb-2">{{ cat.name }}</h2>
                    <p class="text-sm text-gray-600 line-clamp-3">{{ cat.description }}</p>
                </div>
                <div class="mt-5 flex items-center justify-between text-xs font-bold uppercase tracking-wider" :style="{ color: primaryColor }">
                    <span>{{ cat.articles_count }} {{ cat.articles_count === 1 ? 'Article' : 'Articles' }}</span>
                    <span>Browse &rarr;</span>
                </div>
            </Link>
        </div>
    </PublicLayout>
</template>
