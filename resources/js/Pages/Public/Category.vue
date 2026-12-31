<script setup>
import { Head, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import PublicLayout from '@/Layouts/PublicLayout.vue';
import ArticleCard from '@/Components/ArticleCard.vue';
import Pagination from '@/Components/Pagination.vue';

const props = defineProps({
    category: {
        type: Object,
        required: true,
    },
    articles: {
        type: Object,
        required: true,
    },
});

const page = usePage();
const settings = computed(() => page.props.site_settings || {});
</script>

<template>
    <Head>
        <title>{{ `${category.name} — ${settings.site_name || 'Keto Burn Guide'}` }}</title>
        <meta name="description" :content="category.description || settings.default_meta_description" />
    </Head>

    <PublicLayout>
        <div class="bg-white rounded-xl shadow-sm p-7 mb-8 text-center">
            <h1 class="font-serif text-3xl font-bold text-gray-800">{{ category.name }}</h1>
            <p v-if="category.description" class="mt-2 text-gray-600 max-w-2xl mx-auto text-sm sm:text-base">
                {{ category.description }}
            </p>
        </div>

        <div
            v-if="articles.data.length > 0"
            class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7"
        >
            <ArticleCard
                v-for="article in articles.data"
                :key="article.id"
                :article="article"
            />
        </div>

        <div v-else class="bg-white rounded-xl p-12 text-center shadow-sm">
            <p class="text-gray-500">No articles in this category yet.</p>
        </div>

        <Pagination :links="articles.links" />
    </PublicLayout>
</template>
