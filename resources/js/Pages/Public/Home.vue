<script setup>
import { Head, router, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import { Search, X } from 'lucide-vue-next';
import PublicLayout from '@/Layouts/PublicLayout.vue';
import ArticleCard from '@/Components/ArticleCard.vue';
import Pagination from '@/Components/Pagination.vue';

const props = defineProps({
    articles: {
        type: Object,
        required: true,
    },
    search: {
        type: String,
        default: '',
    },
});

const page = usePage();
const settings = computed(() => page.props.site_settings || {});
const primaryColor = computed(() => settings.value.primary_color || '#6fb3b8');

const searchQuery = ref(props.search || '');

const submitSearch = () => {
    router.get('/', searchQuery.value.trim() ? { q: searchQuery.value.trim() } : {}, {
        preserveState: true,
        replace: true,
    });
};

const clearSearch = () => {
    searchQuery.value = '';
    router.get('/', {}, { preserveState: true, replace: true });
};
</script>

<template>
    <Head>
        <title>{{ settings.default_meta_title || settings.site_name || 'Keto Burn Guide' }}</title>
        <meta name="description" :content="settings.default_meta_description || settings.site_tagline" />
        <meta property="og:title" :content="settings.default_meta_title || settings.site_name" />
        <meta property="og:description" :content="settings.default_meta_description || settings.site_tagline" />
        <meta property="og:type" content="website" />
    </Head>

    <PublicLayout>
        <!-- Page Heading & Search Bar -->
        <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <h1 class="font-serif text-2xl sm:text-3xl font-bold text-gray-800">
                {{ settings.default_meta_title || settings.site_name || 'Latest Articles' }}
            </h1>

            <form @submit.prevent="submitSearch" class="relative w-full sm:w-72 shrink-0">
                <input
                    v-model="searchQuery"
                    type="text"
                    placeholder="Search articles & recipes..."
                    class="w-full rounded-full border-0 bg-white pl-4 pr-16 py-2.5 text-sm shadow-sm focus:ring-2"
                    :style="{ '--tw-ring-color': primaryColor }"
                />
                <button
                    v-if="searchQuery"
                    type="button"
                    @click="clearSearch"
                    class="absolute right-9 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 p-1"
                    aria-label="Clear search"
                >
                    <X class="w-4 h-4" />
                </button>
                <button
                    type="submit"
                    class="absolute right-2.5 top-1/2 -translate-y-1/2 text-gray-500 hover:text-gray-800 p-1"
                    aria-label="Search"
                >
                    <Search class="w-4 h-4" />
                </button>
            </form>
        </div>

        <div v-if="search" class="mb-6 text-sm text-gray-600">
            Showing results for <span class="font-semibold text-gray-800">"{{ search }}"</span>
            ({{ articles.total }} found)
        </div>

        <!-- 3-Column Article Card Grid -->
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
            <p class="text-gray-500 text-base">No published articles found.</p>
        </div>

        <Pagination :links="articles.links" />
    </PublicLayout>
</template>
