<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import { computed } from 'vue';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import RichTextEditor from '@/Components/RichTextEditor.vue';

const props = defineProps({
    page: { type: Object, default: null },
});

const isEditing = computed(() => Boolean(props.page));

const form = useForm({
    title: props.page?.title || '',
    slug: props.page?.slug || '',
    content: props.page?.content || '',
    meta_title: props.page?.meta_title || '',
    meta_description: props.page?.meta_description || '',
    schema_markup: props.page?.schema_markup || '',
    is_active: props.page?.is_active ?? true,
});

const submit = () => {
    if (isEditing.value) {
        form.put(`/admin/pages/${props.page.id}`);
    } else {
        form.post('/admin/pages');
    }
};
</script>

<template>
    <Head :title="isEditing ? 'Edit Static Page' : 'New Static Page'" />

    <AdminLayout>
        <template #header>
            <h1 class="text-lg font-semibold text-gray-900">
                {{ isEditing ? `Edit Page: ${page.title}` : 'Create Static Page' }}
            </h1>
        </template>

        <form @submit.prevent="submit" class="max-w-4xl space-y-5">
            <div class="bg-white rounded-xl border border-gray-200 p-6 space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Page Title</label>
                        <input v-model="form.title" type="text" required class="w-full rounded-lg border-gray-300" />
                        <p v-if="form.errors.title" class="text-xs text-red-600 mt-1">{{ form.errors.title }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Slug (e.g., about-us, contact-us)</label>
                        <input v-model="form.slug" type="text" class="w-full rounded-lg border-gray-300" placeholder="Auto-generated if blank" />
                        <p v-if="form.errors.slug" class="text-xs text-red-600 mt-1">{{ form.errors.slug }}</p>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Content</label>
                    <RichTextEditor v-model="form.content" />
                    <p v-if="form.errors.content" class="text-xs text-red-600 mt-1">{{ form.errors.content }}</p>
                </div>

                <label class="inline-flex items-center gap-2 text-sm text-gray-700">
                    <input v-model="form.is_active" type="checkbox" class="rounded border-gray-300 text-teal-600" />
                    Page is active &amp; publicly accessible
                </label>
            </div>

            <div class="bg-white rounded-xl border border-gray-200 p-6 space-y-4">
                <h2 class="font-semibold text-gray-900 border-b pb-2">SEO Meta Tags</h2>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Meta Title</label>
                    <input v-model="form.meta_title" type="text" class="w-full rounded-lg border-gray-300 text-sm" />
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Meta Description</label>
                    <textarea v-model="form.meta_description" rows="2" class="w-full rounded-lg border-gray-300 text-sm" />
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Schema Markup (JSON-LD)</label>
                    <textarea
                        v-model="form.schema_markup"
                        rows="6"
                        spellcheck="false"
                        class="w-full rounded-lg border-gray-300 font-mono text-xs"
                        placeholder='{"@context": "https://schema.org", "@type": "WebPage", "name": "..."}'
                    />
                    <p class="text-xs text-gray-500 mt-1">
                        Paste raw JSON-LD or a &lt;script type="application/ld+json"&gt;...&lt;/script&gt; block.
                    </p>
                    <p v-if="form.errors.schema_markup" class="text-xs text-red-600 mt-1">{{ form.errors.schema_markup }}</p>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <button
                    type="submit"
                    :disabled="form.processing"
                    class="px-6 py-2.5 rounded-lg bg-teal-600 text-white text-sm font-semibold hover:bg-teal-700 disabled:opacity-50"
                >
                    {{ form.processing ? 'Saving...' : (isEditing ? 'Update Page' : 'Create Page') }}
                </button>
                <Link href="/admin/pages" class="px-5 py-2.5 rounded-lg bg-gray-100 text-gray-700 text-sm font-medium hover:bg-gray-200">
                    Cancel
                </Link>
            </div>
        </form>
    </AdminLayout>
</template>
