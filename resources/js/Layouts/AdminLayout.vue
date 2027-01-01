<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';
import {
    LayoutDashboard,
    Settings,
    Menu as MenuIcon,
    FileText,
    FolderTree,
    Files,
    Megaphone,
    Mail,
    ExternalLink,
    LogOut,
    Database,
    X,
    CheckCircle2,
    AlertCircle,
} from 'lucide-vue-next';

const page = usePage();
const user = computed(() => page.props.auth?.user);
const settings = computed(() => page.props.site_settings || {});
const sidebarOpen = ref(false);

const toastMessage = ref('');
const toastType = ref('success');
let toastTimer = null;

const showToast = (msg, type = 'success') => {
    toastMessage.value = msg;
    toastType.value = type;
    if (toastTimer) clearTimeout(toastTimer);
    toastTimer = setTimeout(() => {
        toastMessage.value = '';
    }, 4000);
};

watch(
    () => page.props.flash,
    (flash) => {
        if (flash?.success) showToast(flash.success, 'success');
        else if (flash?.error) showToast(flash.error, 'error');
    },
    { immediate: true, deep: true }
);

const navItems = [
    { name: 'Dashboard', href: '/admin', icon: LayoutDashboard, match: (url) => url === '/admin' },
    { name: 'Articles', href: '/admin/articles', icon: FileText, match: (url) => url.startsWith('/admin/articles') },
    { name: 'Categories', href: '/admin/categories', icon: FolderTree, match: (url) => url.startsWith('/admin/categories') },
    { name: 'Static Pages', href: '/admin/pages', icon: Files, match: (url) => url.startsWith('/admin/pages') },
    { name: 'Navbar / Menu', href: '/admin/menu', icon: MenuIcon, match: (url) => url.startsWith('/admin/menu') },
    { name: 'Ad Slots', href: '/admin/ads', icon: Megaphone, match: (url) => url.startsWith('/admin/ads') },
    { name: 'Messages', href: '/admin/messages', icon: Mail, match: (url) => url.startsWith('/admin/messages') },
    { name: 'Site Settings', href: '/admin/settings', icon: Settings, match: (url) => url.startsWith('/admin/settings') },
];
</script>

<template>
    <div class="min-h-screen bg-gray-50 flex">
        <!-- Mobile Sidebar Backdrop -->
        <div
            v-if="sidebarOpen"
            class="fixed inset-0 z-40 bg-black/40 lg:hidden"
            @click="sidebarOpen = false"
        />

        <!-- Sidebar -->
        <aside
            class="fixed inset-y-0 left-0 z-50 w-64 bg-slate-900 text-slate-200 flex flex-col transition-transform duration-200 lg:static lg:translate-x-0"
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
        >
            <div class="h-16 px-5 flex items-center justify-between border-b border-slate-800">
                <Link href="/admin" class="font-serif text-lg font-bold text-white truncate">
                    {{ settings.site_name || 'Admin Panel' }}
                </Link>
                <button
                    type="button"
                    @click="sidebarOpen = false"
                    class="lg:hidden text-slate-400 hover:text-white"
                >
                    <X class="w-5 h-5" />
                </button>
            </div>

            <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
                <Link
                    v-for="item in navItems"
                    :key="item.href"
                    :href="item.href"
                    prefetch
                    @click="sidebarOpen = false"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors"
                    :class="
                        item.match($page.url)
                            ? 'bg-teal-600 text-white'
                            : 'text-slate-300 hover:bg-slate-800 hover:text-white'
                    "
                >
                    <component :is="item.icon" class="w-4 h-4 shrink-0" />
                    <span>{{ item.name }}</span>
                </Link>
            </nav>

            <div class="p-3 border-t border-slate-800 space-y-1">
                <a
                    v-if="user?.is_admin"
                    href="/admin/backup/download"
                    class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm text-teal-300 hover:bg-slate-800 hover:text-teal-200 transition-colors"
                >
                    <Database class="w-4 h-4 shrink-0" />
                    <span>Backup Database (.sql)</span>
                </a>
                <a
                    href="/"
                    target="_blank"
                    class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm text-slate-300 hover:bg-slate-800 hover:text-white transition-colors"
                >
                    <ExternalLink class="w-4 h-4" />
                    <span>View Public Site</span>
                </a>
                <Link
                    href="/logout"
                    method="post"
                    as="button"
                    class="w-full flex items-center gap-3 px-3 py-2 rounded-lg text-sm text-rose-300 hover:bg-slate-800 hover:text-rose-200 transition-colors"
                >
                    <LogOut class="w-4 h-4" />
                    <span>Log Out</span>
                </Link>
            </div>
        </aside>

        <!-- Main Content Area -->
        <div class="flex-1 flex flex-col min-w-0">
            <header class="h-16 bg-white border-b border-gray-200 px-4 sm:px-6 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <button
                        type="button"
                        @click="sidebarOpen = true"
                        class="lg:hidden p-2 rounded-md text-gray-600 hover:bg-gray-100"
                        aria-label="Open sidebar"
                    >
                        <MenuIcon class="w-5 h-5" />
                    </button>
                    <slot name="header" />
                </div>

                <div class="text-sm text-gray-600">
                    Signed in as <span class="font-semibold text-gray-900">{{ user?.name }}</span>
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto">
                <slot />
            </main>
        </div>

        <!-- Flash Toast Notification -->
        <Transition
            enter-active-class="transition ease-out duration-200"
            enter-from-class="opacity-0 translate-y-2"
            enter-to-class="opacity-100 translate-y-0"
            leave-active-class="transition ease-in duration-150"
            leave-from-class="opacity-100"
            leave-to-class="opacity-0"
        >
            <div
                v-if="toastMessage"
                class="fixed bottom-5 right-5 z-50 flex items-center gap-2.5 px-4 py-3 rounded-xl shadow-lg text-sm font-medium text-white"
                :class="toastType === 'error' ? 'bg-rose-600' : 'bg-emerald-600'"
            >
                <AlertCircle v-if="toastType === 'error'" class="w-4 h-4 shrink-0" />
                <CheckCircle2 v-else class="w-4 h-4 shrink-0" />
                <span>{{ toastMessage }}</span>
                <button type="button" @click="toastMessage = ''" class="ml-2 opacity-80 hover:opacity-100">
                    <X class="w-4 h-4" />
                </button>
            </div>
        </Transition>
    </div>
</template>
