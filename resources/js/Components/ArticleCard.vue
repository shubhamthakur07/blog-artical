<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({
    article: {
        type: Object,
        required: true,
    },
});

const page = usePage();
const primaryColor = computed(() => page.props.site_settings?.primary_color || '#6fb3b8');
</script>

<template>
    <article
        class="bg-white rounded-xl shadow-sm hover:shadow-md transition-shadow duration-200 overflow-hidden flex flex-col"
    >
        <Link :href="`/article/${article.slug}`" prefetch class="block overflow-hidden bg-gray-100">
            <img
                v-if="article.featured_image_url"
                :src="article.featured_image_url"
                :alt="article.title"
                class="w-full aspect-[16/10] object-cover hover:scale-105 transition-transform duration-300"
                loading="lazy"
            />
            <div
                v-else
                class="w-full aspect-[16/10] flex items-center justify-center bg-gray-100 text-gray-400 text-sm"
            >
                No Image
            </div>
        </Link>

        <div class="p-6 flex flex-col flex-1 text-center">
            <Link
                v-if="article.category"
                :href="`/category/${article.category.slug}`"
                prefetch
                class="text-[11px] font-semibold uppercase tracking-widest mb-2 inline-block"
                :style="{ color: primaryColor }"
            >
                {{ article.category.name }}
            </Link>

            <h2 class="font-serif text-lg font-bold text-gray-800 leading-snug line-clamp-2 mb-2.5">
                <Link :href="`/article/${article.slug}`" prefetch class="hover:opacity-80 transition-opacity">
                    {{ article.title }}
                </Link>
            </h2>

            <p class="text-sm text-gray-600 leading-relaxed line-clamp-3 mb-5 flex-1">
                {{ article.excerpt }}
            </p>

            <div class="pt-1">
                <Link
                    :href="`/article/${article.slug}`"
                    prefetch
                    class="inline-block rounded-full px-6 py-2 text-xs font-bold uppercase tracking-wider text-white transition-opacity hover:opacity-90"
                    :style="{ backgroundColor: primaryColor }"
                >
                    READ MORE
                </Link>
            </div>
        </div>
    </article>
</template>
