<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { FileText, CheckCircle, FolderTree, Mail, Plus, Download, Database } from 'lucide-vue-next';

defineProps({
    stats: { type: Object, required: true },
    recentArticles: { type: Array, default: () => [] },
    recentMessages: { type: Array, default: () => [] },
});
</script>

<template>
    <Head title="Admin Dashboard" />

    <AdminLayout>
        <template #header>
            <h1 class="text-lg font-semibold text-gray-900">Dashboard Overview</h1>
        </template>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
            <div class="bg-white rounded-xl border border-gray-200 p-5 flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">Total Articles</p>
                    <p class="text-2xl font-bold text-gray-900 mt-1">{{ stats.total_articles }}</p>
                    <p class="text-xs text-gray-500 mt-1">
                        {{ stats.published_articles }} published · {{ stats.draft_articles }} drafts
                    </p>
                </div>
                <div class="p-3 rounded-lg bg-teal-50 text-teal-600">
                    <FileText class="w-6 h-6" />
                </div>
            </div>

            <div class="bg-white rounded-xl border border-gray-200 p-5 flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">Published</p>
                    <p class="text-2xl font-bold text-gray-900 mt-1">{{ stats.published_articles }}</p>
                    <p class="text-xs text-emerald-600 mt-1">Live on public site</p>
                </div>
                <div class="p-3 rounded-lg bg-emerald-50 text-emerald-600">
                    <CheckCircle class="w-6 h-6" />
                </div>
            </div>

            <div class="bg-white rounded-xl border border-gray-200 p-5 flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">Categories</p>
                    <p class="text-2xl font-bold text-gray-900 mt-1">{{ stats.categories_count }}</p>
                    <p class="text-xs text-gray-500 mt-1">{{ stats.pages_count }} static pages</p>
                </div>
                <div class="p-3 rounded-lg bg-amber-50 text-amber-600">
                    <FolderTree class="w-6 h-6" />
                </div>
            </div>

            <div class="bg-white rounded-xl border border-gray-200 p-5 flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">Unread Messages</p>
                    <p class="text-2xl font-bold text-gray-900 mt-1">{{ stats.unread_messages }}</p>
                    <Link href="/admin/messages" class="text-xs text-teal-600 hover:underline mt-1 inline-block">
                        Open inbox &rarr;
                    </Link>
                </div>
                <div class="p-3 rounded-lg bg-rose-50 text-rose-600">
                    <Mail class="w-6 h-6" />
                </div>
            </div>
        </div>

        <!-- Database Backup Quick Action -->
        <div class="bg-white rounded-xl border border-gray-200 p-5 mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center gap-3.5">
                <div class="p-3 rounded-lg bg-teal-50 text-teal-600 shrink-0">
                    <Database class="w-6 h-6" />
                </div>
                <div>
                    <h2 class="text-sm font-semibold text-gray-900">Database Backup</h2>
                    <p class="text-xs text-gray-500 mt-0.5">
                        Download a complete <code class="font-mono text-gray-700">.sql</code> snapshot of all tables and records.
                    </p>
                </div>
            </div>
            <a
                href="/admin/backup/download"
                class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg bg-teal-600 text-white text-sm font-semibold hover:bg-teal-700 transition-colors shrink-0"
            >
                <Download class="w-4 h-4" />
                <span>Download .sql Backup</span>
            </a>
        </div>

        <!-- Quick Actions + Recent Tables -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
                <div class="px-5 py-4 border-b border-gray-200 flex items-center justify-between">
                    <h2 class="font-semibold text-gray-900">Recent Articles</h2>
                    <Link
                        href="/admin/articles/create"
                        class="inline-flex items-center gap-1.5 text-xs font-semibold bg-teal-600 text-white px-3 py-1.5 rounded-lg hover:bg-teal-700"
                    >
                        <Plus class="w-3.5 h-3.5" /> New Article
                    </Link>
                </div>
                <div class="divide-y divide-gray-100">
                    <div
                        v-for="article in recentArticles"
                        :key="article.id"
                        class="px-5 py-3.5 flex items-center justify-between gap-4"
                    >
                        <div class="min-w-0">
                            <Link :href="`/admin/articles/${article.id}/edit`" class="font-medium text-sm text-gray-900 hover:text-teal-700 truncate block">
                                {{ article.title }}
                            </Link>
                            <p class="text-xs text-gray-500 mt-0.5">{{ article.category?.name }}</p>
                        </div>
                        <span
                            class="px-2.5 py-0.5 rounded-full text-xs font-medium capitalize shrink-0"
                            :class="article.status === 'published' ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-700'"
                        >
                            {{ article.status }}
                        </span>
                    </div>
                    <div v-if="recentArticles.length === 0" class="px-5 py-6 text-sm text-gray-500 text-center">
                        No articles yet.
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
                <div class="px-5 py-4 border-b border-gray-200 flex items-center justify-between">
                    <h2 class="font-semibold text-gray-900">Latest Contact Messages</h2>
                    <Link href="/admin/messages" class="text-xs font-semibold text-teal-600 hover:underline">
                        View All
                    </Link>
                </div>
                <div class="divide-y divide-gray-100">
                    <div
                        v-for="msg in recentMessages"
                        :key="msg.id"
                        class="px-5 py-3.5 flex items-center justify-between gap-4"
                    >
                        <div class="min-w-0">
                            <p class="font-medium text-sm text-gray-900 truncate">{{ msg.subject }}</p>
                            <p class="text-xs text-gray-500 truncate">{{ msg.name }} ({{ msg.email }})</p>
                        </div>
                        <span
                            v-if="!msg.is_read"
                            class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-rose-100 text-rose-700 shrink-0"
                        >
                            Unread
                        </span>
                    </div>
                    <div v-if="recentMessages.length === 0" class="px-5 py-6 text-sm text-gray-500 text-center">
                        No contact messages yet.
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
