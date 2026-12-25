<script setup>
import { Head, router, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { ArrowUp, ArrowDown, Pencil, Trash2, Plus } from 'lucide-vue-next';

const props = defineProps({
    items: { type: Array, required: true },
    categories: { type: Array, default: () => [] },
    pages: { type: Array, default: () => [] },
});

const editingId = ref(null);

const form = useForm({
    label: '',
    type: 'home',
    reference_id: null,
    url: '',
    sort_order: props.items.length + 1,
    open_in_new_tab: false,
    is_active: true,
});

const startEdit = (item) => {
    editingId.value = item.id;
    form.label = item.label;
    form.type = item.type;
    form.reference_id = item.reference_id;
    form.url = item.url || '';
    form.sort_order = item.sort_order;
    form.open_in_new_tab = item.open_in_new_tab;
    form.is_active = item.is_active;
};

const resetForm = () => {
    editingId.value = null;
    form.reset();
    form.type = 'home';
    form.sort_order = props.items.length + 1;
    form.is_active = true;
};

const submit = () => {
    if (editingId.value) {
        form.put(`/admin/menu/${editingId.value}`, {
            preserveScroll: true,
            onSuccess: () => resetForm(),
        });
    } else {
        form.post('/admin/menu', {
            preserveScroll: true,
            onSuccess: () => resetForm(),
        });
    }
};

const deleteItem = (id) => {
    if (confirm('Delete this menu item?')) {
        router.delete(`/admin/menu/${id}`, { preserveScroll: true });
    }
};

const moveItem = (index, direction) => {
    const targetIndex = index + direction;
    if (targetIndex < 0 || targetIndex >= props.items.length) return;

    const list = [...props.items];
    const [moved] = list.splice(index, 1);
    list.splice(targetIndex, 0, moved);

    const payload = list.map((item, idx) => ({
        id: item.id,
        sort_order: idx + 1,
    }));

    router.post('/admin/menu/reorder', { items: payload }, { preserveScroll: true });
};
</script>

<template>
    <Head title="Navbar / Menu Builder" />

    <AdminLayout>
        <template #header>
            <h1 class="text-lg font-semibold text-gray-900">Navbar / Menu Builder</h1>
        </template>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Form -->
            <div class="bg-white rounded-xl border border-gray-200 p-5 h-fit">
                <h2 class="font-semibold text-gray-900 mb-4">
                    {{ editingId ? 'Edit Menu Link' : 'Add Menu Link' }}
                </h2>

                <form @submit.prevent="submit" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Label</label>
                        <input v-model="form.label" type="text" required class="w-full rounded-lg border-gray-300 text-sm" placeholder="e.g., Recipes" />
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Link Type</label>
                        <select v-model="form.type" class="w-full rounded-lg border-gray-300 text-sm">
                            <option value="home">Home (/)</option>
                            <option value="category">Category</option>
                            <option value="page">Static Page</option>
                            <option value="url">Custom URL</option>
                        </select>
                    </div>

                    <div v-if="form.type === 'category'">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Select Category</label>
                        <select v-model="form.reference_id" required class="w-full rounded-lg border-gray-300 text-sm">
                            <option :value="null" disabled>Choose a category...</option>
                            <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
                        </select>
                    </div>

                    <div v-if="form.type === 'page'">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Select Page</label>
                        <select v-model="form.reference_id" required class="w-full rounded-lg border-gray-300 text-sm">
                            <option :value="null" disabled>Choose a page...</option>
                            <option v-for="p in pages" :key="p.id" :value="p.id">{{ p.title }}</option>
                        </select>
                    </div>

                    <div v-if="form.type === 'url'">
                        <label class="block text-sm font-medium text-gray-700 mb-1">URL</label>
                        <input v-model="form.url" type="text" required class="w-full rounded-lg border-gray-300 text-sm" placeholder="/categories or https://..." />
                    </div>

                    <div class="flex items-center gap-5 pt-1">
                        <label class="inline-flex items-center gap-2 text-sm text-gray-700">
                            <input v-model="form.is_active" type="checkbox" class="rounded border-gray-300 text-teal-600" />
                            Visible
                        </label>
                        <label class="inline-flex items-center gap-2 text-sm text-gray-700">
                            <input v-model="form.open_in_new_tab" type="checkbox" class="rounded border-gray-300 text-teal-600" />
                            New tab
                        </label>
                    </div>

                    <div class="flex items-center gap-2 pt-2">
                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-teal-600 text-white text-sm font-semibold hover:bg-teal-700"
                        >
                            <Plus v-if="!editingId" class="w-4 h-4" />
                            {{ editingId ? 'Update Link' : 'Add Link' }}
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

            <!-- Menu List -->
            <div class="lg:col-span-2 bg-white rounded-xl border border-gray-200 overflow-hidden">
                <div class="px-5 py-4 border-b border-gray-200">
                    <h2 class="font-semibold text-gray-900">Active & Hidden Navigation Links</h2>
                </div>
                <div class="divide-y divide-gray-100">
                    <div
                        v-for="(item, index) in items"
                        :key="item.id"
                        class="px-5 py-3.5 flex items-center justify-between gap-4"
                    >
                        <div class="min-w-0">
                            <div class="flex items-center gap-2">
                                <span class="font-medium text-sm text-gray-900">{{ item.label }}</span>
                                <span class="text-[11px] uppercase px-2 py-0.5 rounded bg-gray-100 text-gray-600">
                                    {{ item.type }}
                                </span>
                                <span
                                    v-if="!item.is_active"
                                    class="text-[11px] px-2 py-0.5 rounded bg-amber-100 text-amber-800"
                                >
                                    Hidden
                                </span>
                            </div>
                            <p class="text-xs text-gray-500 truncate mt-0.5">{{ item.resolved_url }}</p>
                        </div>

                        <div class="flex items-center gap-1 shrink-0">
                            <button
                                type="button"
                                @click="moveItem(index, -1)"
                                :disabled="index === 0"
                                class="p-1.5 rounded text-gray-500 hover:bg-gray-100 disabled:opacity-30"
                                title="Move Up"
                            >
                                <ArrowUp class="w-4 h-4" />
                            </button>
                            <button
                                type="button"
                                @click="moveItem(index, 1)"
                                :disabled="index === items.length - 1"
                                class="p-1.5 rounded text-gray-500 hover:bg-gray-100 disabled:opacity-30"
                                title="Move Down"
                            >
                                <ArrowDown class="w-4 h-4" />
                            </button>
                            <button
                                type="button"
                                @click="startEdit(item)"
                                class="p-1.5 rounded text-teal-600 hover:bg-teal-50"
                                title="Edit"
                            >
                                <Pencil class="w-4 h-4" />
                            </button>
                            <button
                                type="button"
                                @click="deleteItem(item.id)"
                                class="p-1.5 rounded text-rose-600 hover:bg-rose-50"
                                title="Delete"
                            >
                                <Trash2 class="w-4 h-4" />
                            </button>
                        </div>
                    </div>
                    <div v-if="items.length === 0" class="p-8 text-center text-sm text-gray-500">
                        No menu links configured yet.
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
