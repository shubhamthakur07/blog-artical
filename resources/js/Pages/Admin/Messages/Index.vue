<script setup>
import { Head, router } from '@inertiajs/vue3';
import { ref } from 'vue';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import Pagination from '@/Components/Pagination.vue';
import { Mail, MailOpen, Trash2, X } from 'lucide-vue-next';

defineProps({
    messages: { type: Object, required: true },
});

const selectedMessage = ref(null);

const toggleRead = (msg) => {
    router.patch(`/admin/messages/${msg.id}/toggle-read`, {}, { preserveScroll: true });
};

const deleteMessage = (id) => {
    if (confirm('Delete this message?')) {
        if (selectedMessage.value?.id === id) selectedMessage.value = null;
        router.delete(`/admin/messages/${id}`, { preserveScroll: true });
    }
};
</script>

<template>
    <Head title="Contact Messages Inbox" />

    <AdminLayout>
        <template #header>
            <h1 class="text-lg font-semibold text-gray-900">Contact Messages Inbox</h1>
        </template>

        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50 border-b border-gray-200 text-xs uppercase text-gray-500">
                    <tr>
                        <th class="px-5 py-3">From</th>
                        <th class="px-5 py-3">Subject</th>
                        <th class="px-5 py-3">Received</th>
                        <th class="px-5 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <tr
                        v-for="msg in messages.data"
                        :key="msg.id"
                        :class="msg.is_read ? 'bg-white' : 'bg-teal-50/40 font-semibold'"
                    >
                        <td class="px-5 py-3.5">
                            <p class="text-gray-900">{{ msg.name }}</p>
                            <p class="text-xs text-gray-500 font-normal">{{ msg.email }}</p>
                        </td>
                        <td class="px-5 py-3.5">
                            <button
                                type="button"
                                @click="selectedMessage = msg"
                                class="text-left hover:text-teal-700 hover:underline"
                            >
                                {{ msg.subject }}
                            </button>
                        </td>
                        <td class="px-5 py-3.5 text-xs text-gray-500 font-normal">
                            {{ new Date(msg.created_at).toLocaleString() }}
                        </td>
                        <td class="px-5 py-3.5 text-right space-x-1">
                            <button
                                type="button"
                                @click="toggleRead(msg)"
                                class="p-1.5 rounded text-teal-600 hover:bg-teal-50"
                                :title="msg.is_read ? 'Mark Unread' : 'Mark Read'"
                            >
                                <MailOpen v-if="msg.is_read" class="w-4 h-4" />
                                <Mail v-else class="w-4 h-4" />
                            </button>
                            <button
                                type="button"
                                @click="deleteMessage(msg.id)"
                                class="p-1.5 rounded text-rose-600 hover:bg-rose-50"
                                title="Delete"
                            >
                                <Trash2 class="w-4 h-4" />
                            </button>
                        </td>
                    </tr>
                    <tr v-if="messages.data.length === 0">
                        <td colspan="4" class="px-5 py-10 text-center text-gray-500 font-normal">
                            Your inbox is empty.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <Pagination :links="messages.links" />

        <!-- Message Detail Modal -->
        <div
            v-if="selectedMessage"
            class="fixed inset-0 z-50 bg-black/40 flex items-center justify-center p-4"
            @click.self="selectedMessage = null"
        >
            <div class="bg-white rounded-xl max-w-lg w-full p-6 shadow-xl space-y-4">
                <div class="flex items-start justify-between gap-4 border-b pb-3">
                    <div>
                        <h2 class="font-semibold text-gray-900">{{ selectedMessage.subject }}</h2>
                        <p class="text-xs text-gray-500 mt-0.5">
                            From {{ selectedMessage.name }} &lt;{{ selectedMessage.email }}&gt;
                        </p>
                    </div>
                    <button type="button" @click="selectedMessage = null" class="text-gray-400 hover:text-gray-700">
                        <X class="w-5 h-5" />
                    </button>
                </div>

                <p class="text-sm text-gray-700 whitespace-pre-wrap leading-relaxed">
                    {{ selectedMessage.message }}
                </p>

                <div class="flex justify-end gap-2 pt-2 border-t">
                    <button
                        type="button"
                        @click="toggleRead(selectedMessage); selectedMessage = null"
                        class="px-4 py-2 rounded-lg bg-teal-600 text-white text-xs font-semibold hover:bg-teal-700"
                    >
                        {{ selectedMessage.is_read ? 'Mark Unread' : 'Mark as Read' }}
                    </button>
                    <button
                        type="button"
                        @click="selectedMessage = null"
                        class="px-4 py-2 rounded-lg bg-gray-100 text-gray-700 text-xs font-medium hover:bg-gray-200"
                    >
                        Close
                    </button>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
