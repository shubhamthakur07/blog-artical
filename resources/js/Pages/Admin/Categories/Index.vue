<script setup>
import { Head, router, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Pencil, Trash2, Plus } from 'lucide-vue-next';

defineProps({
    categories: { type: Array, required: true },
});

const editingId = ref(null);

const form = useForm({
    name: '',
    slug: '',
    description: '',
    is_active: true,
});

const startEdit = (cat) => {
    editingId.value = cat.id;
    form.name = cat.name;
    form.slug = cat.slug;
    form.description = cat.description || '';
    form.is_active = cat.is_active;
};

const resetForm = () => {
    editingId.value = null;
    form.reset();
    form.is_active = true;
};

const submit = () => {
    if (editingId.value) {
        form.put(`/admin/categories/${editingId.value}`, {
            preserveScroll: true,
            onSuccess: () => resetForm(),
        });
    } else {
        form.post('/admin/categories', {
            preserveScroll: true,
            onSuccess: () => resetForm(),
        });
    }
};

const deleteCategory = (id) => {
    if (confirm('Delete this category? Articles in it will also be removed.')) {
        router.delete(`/admin/categories/${id}`, { preserveScroll: true });
    }
};
</script>

<template>
    <Head title="Categories Manager" />

    <AdminLayout>
        <template #header>
            <h1 class="text-lg font-semibold text-gray-900">Categories Manager</h1>
        </template>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Form -->
            <div class="bg-white rounded-xl border border-gray-200 p-5 h-fit">
                <h2 class="font-semibold text-gray-900 mb-4">
                    {{ editingId ? 'Edit Category' : 'New Category' }}
                </h2>

                <form @submit.prevent="submit" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Name</label>
                        <input v-model="form.name" type="text" required class="w-full rounded-lg border-gray-300 text-sm" />
                        <p v-if="form.errors.name" class="text-xs text-red-600 mt-1">{{ form.errors.name }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Slug (optional)</label>
                        <input v-model="form.slug" type="text" class="w-full rounded-lg border-gray-300 text-sm" placeholder="Auto-generated if blank" />
                        <p v-if="form.errors.slug" class="text-xs text-red-600 mt-1">{{ form.errors.slug }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                        <textarea v-model="form.description" rows="3" class="w-full rounded-lg border-gray-300 text-sm" />
                    </div>

                    <label class="inline-flex items-center gap-2 text-sm text-gray-700">
                        <input v-model="form.is_active" type="checkbox" class="rounded border-gray-300 text-teal-600" />
                        Active
                    </label>

                    <div class="flex items-center gap-2 pt-2">
                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-teal-600 text-white text-sm font-semibold hover:bg-teal-700"
                        >
                            <Plus v-if="!editingId" class="w-4 h-4" />
                            {{ editingId ? 'Update' : 'Create Category' }}
                        </button>
                        <button
                            v-if="editingId"
                            type="button"
                            @click="resetForm"
                            class="px-4 py-2 rounded-lg bg-gray-100 text-gray-700 text-sm font-medium hover:bg-gray-200"
                        >
                            Cancel
                        </button>
                    </div>
                </form>
            </div>

            <!-- Table -->
            <div class="lg:col-span-2 bg-white rounded-xl border border-gray-200 overflow-hidden">
                <table class="w-full text-left text-sm">
                    <thead class="bg-gray-50 border-b border-gray-200 text-xs uppercase text-gray-500">
                        <tr>
                            <th class="px-5 py-3">Category</th>
                            <th class="px-5 py-3">Articles</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <tr v-for="cat in categories" :key="cat.id">
                            <td class="px-5 py-3.5">
                                <p class="font-medium text-gray-900">{{ cat.name }}</p>
                                <p class="text-xs text-gray-500">/category/{{ cat.slug }}</p>
                            </td>
                            <td class="px-5 py-3.5 text-gray-600">{{ cat.articles_count }}</td>
                            <td class="px-5 py-3.5">
                                <span
                                    class="px-2.5 py-0.5 rounded-full text-xs font-medium"
                                    :class="cat.is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-600'"
                                >
                                    {{ cat.is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-right space-x-1">
                                <button type="button" @click="startEdit(cat)" class="p-1.5 rounded text-teal-600 hover:bg-teal-50">
                                    <Pencil class="w-4 h-4" />
                                </button>
                                <button type="button" @click="deleteCategory(cat.id)" class="p-1.5 rounded text-rose-600 hover:bg-rose-50">
                                    <Trash2 class="w-4 h-4" />
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </AdminLayout>
</template>
