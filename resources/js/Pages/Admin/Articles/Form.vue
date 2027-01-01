<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import RichTextEditor from '@/Components/RichTextEditor.vue';

const props = defineProps({
    article: { type: Object, default: null },
    categories: { type: Array, default: () => [] },
});

const isEditing = computed(() => Boolean(props.article));

const formatDatetimeLocal = (val) => {
    if (!val) return '';
    const d = new Date(val);
    if (Number.isNaN(d.getTime())) return '';
    const pad = (n) => String(n).padStart(2, '0');
    return `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}T${pad(d.getHours())}:${pad(d.getMinutes())}`;
};

const form = useForm({
    _method: isEditing.value ? 'put' : 'post',
    category_id: props.article?.category_id || (props.categories[0]?.id ?? ''),
    title: props.article?.title || '',
    slug: props.article?.slug || '',
    excerpt: props.article?.excerpt || '',
    content: props.article?.content || '',
    featured_image: null,
    remove_featured_image: false,
    meta_title: props.article?.meta_title || '',
    meta_description: props.article?.meta_description || '',
    schema_markup: props.article?.schema_markup || '',
    status: props.article?.status || 'draft',
    is_featured: props.article?.is_featured ?? false,
    published_at: formatDatetimeLocal(props.article?.published_at),
});

const imagePreview = ref(props.article?.featured_image_url || null);

const onImageChange = (e) => {
    const file = e.target.files[0];
    if (file) {
        form.featured_image = file;
        form.remove_featured_image = false;
        imagePreview.value = URL.createObjectURL(file);
    }
};

const removeImage = () => {
    form.featured_image = null;
    form.remove_featured_image = true;
    imagePreview.value = null;
};

const submit = () => {
    const url = isEditing.value ? `/admin/articles/${props.article.id}` : '/admin/articles';
    form.post(url, {
        forceFormData: true,
    });
};
</script>

<template>
    <Head :title="isEditing ? 'Edit Article' : 'New Article'" />

    <AdminLayout>
        <template #header>
            <h1 class="text-lg font-semibold text-gray-900">
                {{ isEditing ? 'Edit Article' : 'Create New Article' }}
            </h1>
        </template>

        <form @submit.prevent="submit" class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Main Editor Column -->
            <div class="lg:col-span-2 space-y-5">
                <div class="bg-white rounded-xl border border-gray-200 p-6 space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Title</label>
                        <input v-model="form.title" type="text" required class="w-full rounded-lg border-gray-300" />
                        <p v-if="form.errors.title" class="text-xs text-red-600 mt-1">{{ form.errors.title }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Slug (optional — auto-generated if empty)</label>
                        <input v-model="form.slug" type="text" class="w-full rounded-lg border-gray-300 text-sm" placeholder="my-article-slug" />
                        <p v-if="form.errors.slug" class="text-xs text-red-600 mt-1">{{ form.errors.slug }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Short Excerpt</label>
                        <textarea v-model="form.excerpt" rows="2" class="w-full rounded-lg border-gray-300 text-sm" placeholder="Shown on article cards (max 3 lines)..." />
                        <p v-if="form.errors.excerpt" class="text-xs text-red-600 mt-1">{{ form.errors.excerpt }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Article Content</label>
                        <RichTextEditor v-model="form.content" />
                        <p v-if="form.errors.content" class="text-xs text-red-600 mt-1">{{ form.errors.content }}</p>
                    </div>
                </div>

                <!-- SEO Settings -->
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
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Schema Markup (JSON-LD)
                        </label>
                        <textarea
                            v-model="form.schema_markup"
                            rows="6"
                            spellcheck="false"
                            class="w-full rounded-lg border-gray-300 font-mono text-xs"
                            placeholder='{"@context": "https://schema.org", "@type": "Article", "headline": "..."}'
                        />
                        <p class="text-xs text-gray-500 mt-1">
                            Paste raw JSON-LD or a &lt;script type="application/ld+json"&gt;...&lt;/script&gt; block. Rendered in &lt;head&gt; for this article.
                        </p>
                        <p v-if="form.errors.schema_markup" class="text-xs text-red-600 mt-1">{{ form.errors.schema_markup }}</p>
                    </div>
                </div>
            </div>

            <!-- Sidebar Controls -->
            <div class="space-y-5">
                <div class="bg-white rounded-xl border border-gray-200 p-5 space-y-4">
                    <h2 class="font-semibold text-gray-900 border-b pb-2">Publishing</h2>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                        <select v-model="form.category_id" required class="w-full rounded-lg border-gray-300 text-sm">
                            <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
                        </select>
                        <p v-if="form.errors.category_id" class="text-xs text-red-600 mt-1">{{ form.errors.category_id }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                        <select v-model="form.status" class="w-full rounded-lg border-gray-300 text-sm">
                            <option value="draft">Draft</option>
                            <option value="published">Published</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Published Date</label>
                        <input v-model="form.published_at" type="datetime-local" class="w-full rounded-lg border-gray-300 text-sm" />
                    </div>

                    <label class="inline-flex items-center gap-2 text-sm text-gray-700 pt-1">
                        <input v-model="form.is_featured" type="checkbox" class="rounded border-gray-300 text-teal-600" />
                        Featured Article
                    </label>

                    <div class="pt-3 flex items-center gap-2">
                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="flex-1 px-4 py-2.5 rounded-lg bg-teal-600 text-white text-sm font-semibold hover:bg-teal-700 disabled:opacity-50"
                        >
                            {{ form.processing ? 'Saving...' : (isEditing ? 'Update Article' : 'Publish / Save') }}
                        </button>
                        <Link
                            href="/admin/articles"
                            class="px-4 py-2.5 rounded-lg bg-gray-100 text-gray-700 text-sm font-medium hover:bg-gray-200"
                        >
                            Cancel
                        </Link>
                    </div>
                </div>

                <!-- Featured Image -->
                <div class="bg-white rounded-xl border border-gray-200 p-5 space-y-3">
                    <h2 class="font-semibold text-gray-900 border-b pb-2">Featured Image</h2>

                    <img v-if="imagePreview" :src="imagePreview" alt="Preview" class="w-full aspect-[16/10] object-cover rounded-lg border" />

                    <input type="file" accept="image/*" @change="onImageChange" class="text-xs text-gray-600 w-full" />
                    <button v-if="imagePreview" type="button" @click="removeImage" class="text-xs text-rose-600 hover:underline">
                        Remove Featured Image
                    </button>
                    <p v-if="form.errors.featured_image" class="text-xs text-red-600 mt-1">{{ form.errors.featured_image }}</p>
                </div>
            </div>
        </form>
    </AdminLayout>
</template>
