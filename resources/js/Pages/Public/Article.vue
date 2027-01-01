<script setup>
import { Head, Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import PublicLayout from '@/Layouts/PublicLayout.vue';
import ArticleCard from '@/Components/ArticleCard.vue';
import AdSlotRenderer from '@/Components/AdSlotRenderer.vue';
import { useSchemaMarkup } from '@/composables/useSchemaMarkup';

const props = defineProps({
    article: {
        type: Object,
        required: true,
    },
    relatedArticles: {
        type: Array,
        default: () => [],
    },
});

const page = usePage();
const settings = computed(() => page.props.site_settings || {});
const adSlots = computed(() => page.props.ad_slots || {});
const primaryColor = computed(() => settings.value.primary_color || '#6fb3b8');

const metaTitle = computed(() => props.article.meta_title || `${props.article.title} — ${settings.value.site_name || 'Keto Burn Guide'}`);
const metaDescription = computed(() => props.article.meta_description || props.article.excerpt || settings.value.default_meta_description);

useSchemaMarkup(() => props.article?.schema_markup);

const formattedDate = computed(() => {
    const raw = props.article.published_at || props.article.created_at;
    if (!raw) return '';
    return new Date(raw).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
    });
});
</script>

<template>
    <Head>
        <title>{{ metaTitle }}</title>
        <meta name="description" :content="metaDescription" />
        <meta property="og:title" :content="metaTitle" />
        <meta property="og:description" :content="metaDescription" />
        <meta property="og:type" content="article" />
        <meta v-if="article.featured_image_url" property="og:image" :content="article.featured_image_url" />
    </Head>

    <PublicLayout>
        <article class="bg-white rounded-xl shadow-sm overflow-hidden max-w-4xl mx-auto">
            <img
                v-if="article.featured_image_url"
                :src="article.featured_image_url"
                :alt="article.title"
                class="w-full max-h-[460px] object-cover"
            />

            <div class="p-6 sm:p-10">
                <div class="flex flex-wrap items-center gap-3 mb-4">
                    <Link
                        v-if="article.category"
                        :href="`/category/${article.category.slug}`"
                        class="inline-block rounded-full px-3.5 py-1 text-xs font-bold uppercase tracking-wider text-white"
                        :style="{ backgroundColor: primaryColor }"
                    >
                        {{ article.category.name }}
                    </Link>
                    <span v-if="formattedDate" class="text-xs text-gray-500">
                        Published {{ formattedDate }}
                    </span>
                </div>

                <h1 class="font-serif text-3xl sm:text-4xl font-bold text-gray-900 leading-tight mb-6">
                    {{ article.title }}
                </h1>

                <!-- In-Article Ad Slot -->
                <div v-if="adSlots.in_article" class="my-6">
                    <AdSlotRenderer :code="adSlots.in_article" />
                </div>

                <!-- Formatted HTML Content -->
                <div
                    class="prose prose-lg max-w-none prose-headings:font-serif prose-headings:text-gray-900 prose-a:text-teal-700"
                    v-html="article.content"
                />
            </div>
        </article>

        <!-- Related Articles -->
        <section v-if="relatedArticles.length > 0" class="mt-14">
            <h2 class="font-serif text-2xl font-bold text-gray-800 text-center mb-7">
                You Might Also Enjoy
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
                <ArticleCard
                    v-for="rel in relatedArticles"
                    :key="rel.id"
                    :article="rel"
                />
            </div>
        </section>
    </PublicLayout>
</template>
