<script setup>
import { Head, router } from '@inertiajs/vue3';
import { reactive } from 'vue';
import AdminLayout from '@/Layouts/AdminLayout.vue';

const props = defineProps({
    adSlots: { type: Array, required: true },
});

const state = reactive(
    Object.fromEntries(
        props.adSlots.map((slot) => [
            slot.id,
            {
                ad_code: slot.ad_code || '',
                is_active: Boolean(slot.is_active),
                saving: false,
            },
        ])
    )
);

const saveSlot = (slot) => {
    state[slot.id].saving = true;
    router.put(
        `/admin/ads/${slot.id}`,
        {
            ad_code: state[slot.id].ad_code,
            is_active: state[slot.id].is_active,
        },
        {
            preserveScroll: true,
            onFinish: () => {
                state[slot.id].saving = false;
            },
        }
    );
};
</script>

<template>
    <Head title="Ad Slots Manager" />

    <AdminLayout>
        <template #header>
            <h1 class="text-lg font-semibold text-gray-900">Ad Slots Manager</h1>
        </template>

        <div class="space-y-5 max-w-4xl">
            <div
                v-for="slot in adSlots"
                :key="slot.id"
                class="bg-white rounded-xl border border-gray-200 p-6 space-y-4"
            >
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <h2 class="font-semibold text-gray-900">{{ slot.name }}</h2>
                        <p class="text-xs text-gray-500 font-mono">Location: {{ slot.location }}</p>
                    </div>

                    <!-- Toggle Switch -->
                    <label class="inline-flex items-center gap-2.5 cursor-pointer">
                        <input
                            v-model="state[slot.id].is_active"
                            type="checkbox"
                            class="sr-only peer"
                        />
                        <div class="relative w-11 h-6 bg-gray-200 rounded-full peer peer-checked:bg-teal-600 after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:after:translate-x-full"></div>
                        <span class="text-sm font-medium text-gray-700">
                            {{ state[slot.id].is_active ? 'Enabled' : 'Disabled' }}
                        </span>
                    </label>
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Ad HTML / AdSense Script Code</label>
                    <textarea
                        v-model="state[slot.id].ad_code"
                        rows="4"
                        class="w-full rounded-lg border-gray-300 font-mono text-xs"
                        placeholder="Paste HTML banner or AdSense <script> code here..."
                    />
                </div>

                <div class="flex justify-end">
                    <button
                        type="button"
                        @click="saveSlot(slot)"
                        :disabled="state[slot.id].saving"
                        class="px-5 py-2 rounded-lg bg-teal-600 text-white text-sm font-semibold hover:bg-teal-700 disabled:opacity-50"
                    >
                        {{ state[slot.id].saving ? 'Saving...' : 'Save Ad Slot' }}
                    </button>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
