<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import { Menu, X } from 'lucide-vue-next';
import AdSlotRenderer from '@/Components/AdSlotRenderer.vue';

const page = usePage();
const settings = computed(() => page.props.site_settings || {});
const menuItems = computed(() => page.props.menu_items || []);
const adSlots = computed(() => page.props.ad_slots || {});

const primaryColor = computed(() => settings.value.primary_color || '#6fb3b8');
const backgroundColor = computed(() => settings.value.background_color || '#f3ecd8');

const mobileMenuOpen = ref(false);
const bottomAdDismissed = ref(false);

const isExternal = (item) => {
    return item.open_in_new_tab || (item.resolved_url && /^https?:\/\//i.test(item.resolved_url));
};

const socialLinks = computed(() => {
    const map = [
        { label: 'Facebook', url: settings.value.social_facebook },
        { label: 'Instagram', url: settings.value.social_instagram },
        { label: 'Pinterest', url: settings.value.social_pinterest },
        { label: 'Twitter', url: settings.value.social_twitter },
        { label: 'YouTube', url: settings.value.social_youtube },
    ];
    return map.filter((s) => s.url && s.url.trim() !== '');
});
</script>

<template>
    <div class="min-h-screen flex flex-col" :style="{ backgroundColor }">
        <!-- White Header -->
        <header class="bg-white border-b border-gray-100">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 py-7 text-center">
                <Link href="/" class="inline-flex flex-col items-center group">
                    <img
                        v-if="settings.site_logo"
                        :src="`/storage/${settings.site_logo}`"
                        :alt="settings.site_name"
                        class="h-14 w-auto object-contain mb-2"
                    />
                    <span
                        class="font-serif text-3xl sm:text-4xl font-bold tracking-tight transition-opacity group-hover:opacity-85"
                        :style="{ color: primaryColor }"
                    >
                        {{ settings.site_name || 'Hearth & Whisk' }}
                    </span>
                </Link>
                <p
                    v-if="settings.site_tagline"
                    class="mt-1.5 text-sm sm:text-base text-gray-500 max-w-xl mx-auto"
                >
                    {{ settings.site_tagline }}
                </p>
            </div>

            <!-- Ad Slot 1: Header Banner (between header and navbar) -->
            <div v-if="adSlots.header_banner" class="max-w-5xl mx-auto px-4 pb-4">
                <AdSlotRenderer :code="adSlots.header_banner" />
            </div>
        </header>

        <!-- Dynamic Colored Horizontal Navbar -->
        <nav class="sticky top-0 z-30 shadow-sm" :style="{ backgroundColor: primaryColor }">
            <div class="max-w-6xl mx-auto px-4 sm:px-6">
                <!-- Desktop Links -->
                <div class="hidden md:flex items-center justify-center gap-8 h-12">
                    <template v-for="item in menuItems" :key="item.id">
                        <a
                            v-if="isExternal(item)"
                            :href="item.resolved_url"
                            :target="item.open_in_new_tab ? '_blank' : undefined"
                            :rel="item.open_in_new_tab ? 'noopener noreferrer' : undefined"
                            class="text-white text-xs font-bold uppercase tracking-widest hover:opacity-80 transition-opacity"
                        >
                            {{ item.label }}
                        </a>
                        <Link
                            v-else
                            :href="item.resolved_url"
                            class="text-white text-xs font-bold uppercase tracking-widest hover:opacity-80 transition-opacity"
                        >
                            {{ item.label }}
                        </Link>
                    </template>
                </div>

                <!-- Mobile Header Bar -->
                <div class="flex md:hidden items-center justify-between h-12">
                    <span class="text-white text-xs font-bold uppercase tracking-widest">Menu</span>
                    <button
                        type="button"
                        @click="mobileMenuOpen = !mobileMenuOpen"
                        class="text-white p-1.5 rounded-md hover:bg-white/15 focus:outline-none"
                        aria-label="Toggle navigation"
                    >
                        <X v-if="mobileMenuOpen" class="w-5 h-5" />
                        <Menu v-else class="w-5 h-5" />
                    </button>
                </div>

                <!-- Mobile Dropdown Links -->
                <div v-show="mobileMenuOpen" class="md:hidden pb-4 pt-1 flex flex-col gap-2 border-t border-white/20">
                    <template v-for="item in menuItems" :key="item.id">
                        <a
                            v-if="isExternal(item)"
                            :href="item.resolved_url"
                            :target="item.open_in_new_tab ? '_blank' : undefined"
                            :rel="item.open_in_new_tab ? 'noopener noreferrer' : undefined"
                            class="text-white text-xs font-bold uppercase tracking-widest py-2 px-2 rounded hover:bg-white/10"
                            @click="mobileMenuOpen = false"
                        >
                            {{ item.label }}
                        </a>
                        <Link
                            v-else
                            :href="item.resolved_url"
                            class="text-white text-xs font-bold uppercase tracking-widest py-2 px-2 rounded hover:bg-white/10"
                            @click="mobileMenuOpen = false"
                        >
                            {{ item.label }}
                        </Link>
                    </template>
                </div>
            </div>
        </nav>

        <!-- Main Content + Optional Sticky Sidebars -->
        <main class="flex-1 w-full">
            <div class="max-w-[1440px] mx-auto px-4 sm:px-6 py-10 flex items-start justify-center gap-6">
                <!-- Left Sticky Sidebar Ad -->
                <aside v-if="adSlots.left_sidebar" class="hidden xl:block w-44 shrink-0 sticky top-20">
                    <AdSlotRenderer :code="adSlots.left_sidebar" />
                </aside>

                <!-- Center Content -->
                <div class="flex-1 min-w-0 max-w-6xl">
                    <slot />
                </div>

                <!-- Right Sticky Sidebar Ad -->
                <aside v-if="adSlots.right_sidebar" class="hidden xl:block w-44 shrink-0 sticky top-20">
                    <AdSlotRenderer :code="adSlots.right_sidebar" />
                </aside>
            </div>
        </main>

        <!-- Footer -->
        <footer class="bg-white border-t border-gray-200/70 mt-auto">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 py-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-sm text-gray-500">
                <p>{{ settings.footer_copyright }}</p>

                <div class="flex flex-wrap items-center gap-5">
                    <a
                        v-for="social in socialLinks"
                        :key="social.label"
                        :href="social.url"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="hover:text-gray-800 transition-colors font-medium"
                    >
                        {{ social.label }}
                    </a>
                    <Link href="/sitemap.xml" class="hover:text-gray-800 transition-colors" onclick="window.location='/sitemap.xml'; return false;">
                        Sitemap
                    </Link>
                    <Link
                        :href="page.props.auth?.user?.is_admin ? '/admin' : '/login'"
                        class="hover:text-gray-800 transition-colors"
                    >
                        {{ page.props.auth?.user?.is_admin ? 'Admin Panel' : 'Admin' }}
                    </Link>
                </div>
            </div>
        </footer>

        <!-- Bottom Sticky Banner Ad -->
        <div
            v-if="adSlots.bottom_sticky && !bottomAdDismissed"
            class="fixed bottom-0 inset-x-0 z-40 bg-white/95 backdrop-blur border-t border-gray-200 shadow-lg px-4 py-2"
        >
            <div class="max-w-5xl mx-auto relative pr-8">
                <AdSlotRenderer :code="adSlots.bottom_sticky" />
                <button
                    type="button"
                    @click="bottomAdDismissed = true"
                    class="absolute right-0 top-1/2 -translate-y-1/2 p-1 text-gray-400 hover:text-gray-700"
                    aria-label="Close ad"
                >
                    <X class="w-4 h-4" />
                </button>
            </div>
        </div>
    </div>
</template>
