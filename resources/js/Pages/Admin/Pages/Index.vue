<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Plus, Pencil, Trash2, ExternalLink } from 'lucide-vue-next';

defineProps({
    pages: { type: Array, required: true },
});

const deletePage = (id) => {
    if (confirm('Delete this static page?')) {
        router.delete(`/admin/pages/${id}`, { preserveScroll: true });
    }
};
</script>

<template>
    <Head title="Static Pages Manager" />

    <AdminLayout>
        <template #header>
            <h1 class="text-lg font-semibold text-gray-900">Static Pages Manager</h1>
        </template>

        <div class="flex justify-end mb-6">
            <Link
                href="/admin/pages/create"
                class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-teal-600 text-white text-sm font-semibold hover:bg-teal-700"
            >
                <Plus class="w-4 h-4" /> New Static Page
            </Link>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50 border-b border-gray-200 text-xs uppercase text-gray-500">
                    <tr>
                        <th class="px-5 py-3">Title</th>
                        <th class="px-5 py-3">URL</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <tr v-for="p in pages" :key="p.id">
                        <td class="px-5 py-3.5 font-medium text-gray-900">{{ p.title }}</td>
                        <td class="px-5 py-3.5 text-gray-500">/{{ p.slug }}</td>
                        <td class="px-5 py-3.5">
                            <span
                                class="px-2.5 py-0.5 rounded-full text-xs font-medium"
                                :class="p.is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-600'"
                            >
                                {{ p.is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-right space-x-1">
                            <a
                                v-if="p.is_active"
                                :href="`/${p.slug}`"
                                target="_blank"
                                class="inline-flex p-1.5 rounded text-gray-500 hover:bg-gray-100"
                            >
                                <ExternalLink class="w-4 h-4" />
                            </a>
                            <Link :href="`/admin/pages/${p.id}/edit`" class="inline-flex p-1.5 rounded text-teal-600 hover:bg-teal-50">
                                <Pencil class="w-4 h-4" />
                            </Link>
                            <button type="button" @click="deletePage(p.id)" class="inline-flex p-1.5 rounded text-rose-600 hover:bg-rose-50">
                                <Trash2 class="w-4 h-4" />
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </AdminLayout>
</template>
