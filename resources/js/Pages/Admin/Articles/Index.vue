<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import Pagination from '@/Components/Pagination.vue';
import { Plus, Pencil, Trash2, Star, ExternalLink } from 'lucide-vue-next';

const props = defineProps({
    articles: { type: Object, required: true },
    filters: { type: Object, default: () => ({ q: '', status: '' }) },
});

const q = ref(props.filters.q || '');
const status = ref(props.filters.status || '');

const applyFilters = () => {
    router.get('/admin/articles', {
        q: q.value || undefined,
        status: status.value || undefined,
    }, { preserveState: true, replace: true });
};

const deleteArticle = (id) => {
    if (confirm('Delete this article permanently?')) {
        router.delete(`/admin/articles/${id}`, { preserveScroll: true });
    }
};
</script>

<template>
    <Head title="Articles Manager" />

    <AdminLayout>
        <template #header>
            <h1 class="text-lg font-semibold text-gray-900">Articles Manager</h1>
        </template>

        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <form @submit.prevent="applyFilters" class="flex flex-wrap items-center gap-2">
                <input
                    v-model="q"
                    type="text"
                    placeholder="Search title..."
                    class="rounded-lg border-gray-300 text-sm w-56"
                />
                <select v-model="status" @change="applyFilters" class="rounded-lg border-gray-300 text-sm">
                    <option value="">All Statuses</option>
                    <option value="published">Published</option>
                    <option value="draft">Draft</option>
                </select>
                <button type="submit" class="px-3.5 py-2 rounded-lg bg-gray-800 text-white text-sm font-medium hover:bg-gray-700">
                    Filter
                </button>
            </form>

            <Link
                href="/admin/articles/create"
                class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-teal-600 text-white text-sm font-semibold hover:bg-teal-700 shrink-0"
            >
                <Plus class="w-4 h-4" /> New Article
            </Link>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50 border-b border-gray-200 text-xs uppercase text-gray-500">
                    <tr>
                        <th class="px-5 py-3">Article</th>
                        <th class="px-5 py-3">Category</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3">Published</th>
                        <th class="px-5 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <tr v-for="article in articles.data" :key="article.id">
                        <td class="px-5 py-3.5">
                            <div class="flex items-center gap-3">
                                <img
                                    v-if="article.featured_image_url"
                                    :src="article.featured_image_url"
                                    class="w-14 h-10 object-cover rounded border shrink-0"
                                    alt=""
                                />
                                <div class="min-w-0">
                                    <div class="flex items-center gap-1.5">
                                        <span class="font-medium text-gray-900 truncate max-w-xs">{{ article.title }}</span>
                                        <Star v-if="article.is_featured" class="w-3.5 h-3.5 text-amber-500 fill-amber-500 shrink-0" />
                                    </div>
                                    <p class="text-xs text-gray-500 truncate max-w-xs">/article/{{ article.slug }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-3.5 text-gray-600">{{ article.category?.name }}</td>
                        <td class="px-5 py-3.5">
                            <span
                                class="px-2.5 py-0.5 rounded-full text-xs font-medium capitalize"
                                :class="article.status === 'published' ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-700'"
                            >
                                {{ article.status }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-gray-500 text-xs">
                            {{ article.published_at ? new Date(article.published_at).toLocaleDateString() : '—' }}
                        </td>
                        <td class="px-5 py-3.5 text-right space-x-1 whitespace-nowrap">
                            <a
                                v-if="article.status === 'published'"
                                :href="`/article/${article.slug}`"
                                target="_blank"
                                class="inline-flex p-1.5 rounded text-gray-500 hover:bg-gray-100"
                                title="View Live"
                            >
                                <ExternalLink class="w-4 h-4" />
                            </a>
                            <Link
                                :href="`/admin/articles/${article.id}/edit`"
                                class="inline-flex p-1.5 rounded text-teal-600 hover:bg-teal-50"
                                title="Edit"
                            >
                                <Pencil class="w-4 h-4" />
                            </Link>
                            <button
                                type="button"
                                @click="deleteArticle(article.id)"
                                class="inline-flex p-1.5 rounded text-rose-600 hover:bg-rose-50"
                                title="Delete"
                            >
                                <Trash2 class="w-4 h-4" />
                            </button>
                        </td>
                    </tr>
                    <tr v-if="articles.data.length === 0">
                        <td colspan="5" class="px-5 py-8 text-center text-gray-500">No articles match your filter.</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <Pagination :links="articles.links" />
    </AdminLayout>
</template>
