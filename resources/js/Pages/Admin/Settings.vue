<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Download } from 'lucide-vue-next';

const props = defineProps({
    settings: {
        type: Object,
        required: true,
    },
});

const form = useForm({
    site_name: props.settings.site_name || '',
    site_tagline: props.settings.site_tagline || '',
    site_logo: null,
    remove_site_logo: false,
    primary_color: props.settings.primary_color || '#6fb3b8',
    background_color: props.settings.background_color || '#f3ecd8',
    footer_copyright: props.settings.footer_copyright || '',
    social_facebook: props.settings.social_facebook || '',
    social_instagram: props.settings.social_instagram || '',
    social_pinterest: props.settings.social_pinterest || '',
    social_twitter: props.settings.social_twitter || '',
    social_youtube: props.settings.social_youtube || '',
    default_meta_title: props.settings.default_meta_title || '',
    default_meta_description: props.settings.default_meta_description || '',
    default_schema_markup: props.settings.default_schema_markup || '',
    head_scripts: props.settings.head_scripts || '',
    body_scripts: props.settings.body_scripts || '',
});

const logoPreview = ref(props.settings.site_logo_url || null);

const onLogoChange = (e) => {
    const file = e.target.files[0];
    if (file) {
        form.site_logo = file;
        form.remove_site_logo = false;
        logoPreview.value = URL.createObjectURL(file);
    }
};

const removeLogo = () => {
    form.site_logo = null;
    form.remove_site_logo = true;
    logoPreview.value = null;
};

const submit = () => {
    form.post('/admin/settings', {
        forceFormData: true,
        preserveScroll: true,
    });
};
</script>

<template>
    <Head title="Site Settings" />

    <AdminLayout>
        <template #header>
            <h1 class="text-lg font-semibold text-gray-900">Site Settings</h1>
        </template>

        <form @submit.prevent="submit" class="space-y-6 max-w-4xl">
            <!-- Branding -->
            <section class="bg-white rounded-xl border border-gray-200 p-6 space-y-4">
                <h2 class="text-base font-semibold text-gray-900 border-b pb-2">Branding & Header</h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Site Name</label>
                        <input v-model="form.site_name" type="text" required class="w-full rounded-lg border-gray-300" />
                        <p v-if="form.errors.site_name" class="text-xs text-red-600 mt-1">{{ form.errors.site_name }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Site Tagline</label>
                        <input v-model="form.site_tagline" type="text" class="w-full rounded-lg border-gray-300" />
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Logo (Optional)</label>
                    <div class="flex items-center gap-4">
                        <img v-if="logoPreview" :src="logoPreview" alt="Logo preview" class="h-14 w-auto rounded border p-1 bg-white" />
                        <input type="file" accept="image/*" @change="onLogoChange" class="text-sm text-gray-600" />
                        <button v-if="logoPreview" type="button" @click="removeLogo" class="text-xs text-rose-600 hover:underline">
                            Remove
                        </button>
                    </div>
                    <p v-if="form.errors.site_logo" class="text-xs text-red-600 mt-1">{{ form.errors.site_logo }}</p>
                </div>
            </section>

            <!-- Theme Colors -->
            <section class="bg-white rounded-xl border border-gray-200 p-6 space-y-4">
                <h2 class="text-base font-semibold text-gray-900 border-b pb-2">Theme Colors</h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Primary / Navbar & Button Color</label>
                        <div class="flex items-center gap-3">
                            <input v-model="form.primary_color" type="color" class="h-10 w-14 rounded border border-gray-300 cursor-pointer" />
                            <input v-model="form.primary_color" type="text" class="w-32 rounded-lg border-gray-300 font-mono text-sm" />
                        </div>
                        <p v-if="form.errors.primary_color" class="text-xs text-red-600 mt-1">{{ form.errors.primary_color }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Page Background Color</label>
                        <div class="flex items-center gap-3">
                            <input v-model="form.background_color" type="color" class="h-10 w-14 rounded border border-gray-300 cursor-pointer" />
                            <input v-model="form.background_color" type="text" class="w-32 rounded-lg border-gray-300 font-mono text-sm" />
                        </div>
                        <p v-if="form.errors.background_color" class="text-xs text-red-600 mt-1">{{ form.errors.background_color }}</p>
                    </div>
                </div>
            </section>

            <!-- Footer & Social -->
            <section class="bg-white rounded-xl border border-gray-200 p-6 space-y-4">
                <h2 class="text-base font-semibold text-gray-900 border-b pb-2">Footer & Social Links</h2>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Footer Copyright Text</label>
                    <input v-model="form.footer_copyright" type="text" class="w-full rounded-lg border-gray-300" />
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Facebook URL</label>
                        <input v-model="form.social_facebook" type="url" placeholder="https://facebook.com/..." class="w-full rounded-lg border-gray-300" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Instagram URL</label>
                        <input v-model="form.social_instagram" type="url" placeholder="https://instagram.com/..." class="w-full rounded-lg border-gray-300" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Pinterest URL</label>
                        <input v-model="form.social_pinterest" type="url" placeholder="https://pinterest.com/..." class="w-full rounded-lg border-gray-300" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Twitter / X URL</label>
                        <input v-model="form.social_twitter" type="url" placeholder="https://x.com/..." class="w-full rounded-lg border-gray-300" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">YouTube URL</label>
                        <input v-model="form.social_youtube" type="url" placeholder="https://youtube.com/..." class="w-full rounded-lg border-gray-300" />
                    </div>
                </div>
            </section>

            <!-- SEO & Analytics Scripts -->
            <section class="bg-white rounded-xl border border-gray-200 p-6 space-y-4">
                <h2 class="text-base font-semibold text-gray-900 border-b pb-2">SEO & Analytics / AdSense Scripts</h2>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Default Meta Title</label>
                    <input v-model="form.default_meta_title" type="text" class="w-full rounded-lg border-gray-300" />
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Default Meta Description</label>
                    <textarea v-model="form.default_meta_description" rows="2" class="w-full rounded-lg border-gray-300" />
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Global / Sitewide Schema Markup (JSON-LD)</label>
                    <textarea
                        v-model="form.default_schema_markup"
                        rows="5"
                        spellcheck="false"
                        class="w-full rounded-lg border-gray-300 font-mono text-xs"
                        placeholder='{"@context": "https://schema.org", "@type": "WebSite", "name": "..."}'
                    />
                    <p class="text-xs text-gray-500 mt-1">
                        Paste raw JSON-LD or &lt;script type="application/ld+json"&gt;...&lt;/script&gt; for Organization/WebSite schema across all pages.
                    </p>
                    <p v-if="form.errors.default_schema_markup" class="text-xs text-red-600 mt-1">{{ form.errors.default_schema_markup }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Header Scripts (&lt;head&gt; — Google Analytics, AdSense, verification tags)</label>
                    <textarea v-model="form.head_scripts" rows="4" class="w-full rounded-lg border-gray-300 font-mono text-xs" placeholder="<!-- Paste <script> or <meta> tags here -->" />
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Body Scripts (Before &lt;/body&gt;)</label>
                    <textarea v-model="form.body_scripts" rows="4" class="w-full rounded-lg border-gray-300 font-mono text-xs" placeholder="<!-- Paste footer scripts here -->" />
                </div>
            </section>

            <div class="flex justify-end">
                <button
                    type="submit"
                    :disabled="form.processing"
                    class="px-6 py-2.5 rounded-lg bg-teal-600 text-white text-sm font-semibold hover:bg-teal-700 disabled:opacity-50"
                >
                    {{ form.processing ? 'Saving...' : 'Save Site Settings' }}
                </button>
            </div>
        </form>

        <!-- Database Backup Section -->
        <section class="bg-white rounded-xl border border-gray-200 p-6 mt-6 max-w-4xl flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-base font-semibold text-gray-900">Database Backup</h2>
                <p class="text-sm text-gray-500 mt-1">
                    Export the entire database schema and data as a downloadable <code class="font-mono text-gray-700">.sql</code> file.
                </p>
            </div>
            <a
                href="/admin/backup/download"
                class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-lg bg-slate-900 text-white text-sm font-semibold hover:bg-slate-800 transition-colors shrink-0"
            >
                <Download class="w-4 h-4" />
                <span>Download .sql Backup</span>
            </a>
        </section>
    </AdminLayout>
</template>
