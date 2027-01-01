<script setup>
import { Head, useForm, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import PublicLayout from '@/Layouts/PublicLayout.vue';
import { useSchemaMarkup } from '@/composables/useSchemaMarkup';

const props = defineProps({
    page: {
        type: Object,
        required: true,
    },
    isContactPage: {
        type: Boolean,
        default: false,
    },
});

const inertiaPage = usePage();
const settings = computed(() => inertiaPage.props.site_settings || {});
const primaryColor = computed(() => settings.value.primary_color || '#6fb3b8');
const flashSuccess = computed(() => inertiaPage.props.flash?.success);

useSchemaMarkup(() => props.page?.schema_markup);

const form = useForm({
    name: '',
    email: '',
    subject: '',
    message: '',
});

const submitContact = () => {
    form.post('/contact', {
        preserveScroll: true,
        onSuccess: () => form.reset(),
    });
};
</script>

<template>
    <Head>
        <title>{{ page.meta_title || `${page.title} — ${settings.site_name || 'Keto Burn Guide'}` }}</title>
        <meta name="description" :content="page.meta_description || settings.default_meta_description" />
    </Head>

    <PublicLayout>
        <div class="bg-white rounded-xl shadow-sm p-6 sm:p-10 max-w-4xl mx-auto">
            <h1 class="font-serif text-3xl sm:text-4xl font-bold text-gray-900 mb-6">
                {{ page.title }}
            </h1>

            <div class="prose prose-lg max-w-none prose-headings:font-serif" v-html="page.content" />

            <!-- Working Contact Form when viewing Contact Us page -->
            <div v-if="isContactPage" class="mt-10 pt-8 border-t border-gray-200">
                <h2 class="font-serif text-2xl font-bold text-gray-800 mb-4">Send Us a Message</h2>

                <div
                    v-if="flashSuccess"
                    class="mb-6 rounded-lg bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800"
                >
                    {{ flashSuccess }}
                </div>

                <form @submit.prevent="submitContact" class="space-y-5">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Your Name</label>
                            <input
                                v-model="form.name"
                                type="text"
                                required
                                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-teal-500 focus:ring-teal-500"
                            />
                            <p v-if="form.errors.name" class="text-xs text-red-600 mt-1">{{ form.errors.name }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                            <input
                                v-model="form.email"
                                type="email"
                                required
                                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-teal-500 focus:ring-teal-500"
                            />
                            <p v-if="form.errors.email" class="text-xs text-red-600 mt-1">{{ form.errors.email }}</p>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Subject</label>
                        <input
                            v-model="form.subject"
                            type="text"
                            required
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-teal-500 focus:ring-teal-500"
                        />
                        <p v-if="form.errors.subject" class="text-xs text-red-600 mt-1">{{ form.errors.subject }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Message</label>
                        <textarea
                            v-model="form.message"
                            rows="5"
                            required
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-teal-500 focus:ring-teal-500"
                        />
                        <p v-if="form.errors.message" class="text-xs text-red-600 mt-1">{{ form.errors.message }}</p>
                    </div>

                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="rounded-full px-7 py-2.5 text-xs font-bold uppercase tracking-wider text-white transition-opacity hover:opacity-90 disabled:opacity-50"
                        :style="{ backgroundColor: primaryColor }"
                    >
                        {{ form.processing ? 'Sending...' : 'Send Message' }}
                    </button>
                </form>
            </div>
        </div>
    </PublicLayout>
</template>
