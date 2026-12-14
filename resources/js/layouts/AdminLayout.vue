<script setup lang="ts">
import { Link, router, usePage } from '@inertiajs/vue3';
import {
    ExternalLink,
    FolderOpen,
    Images,
    LayoutDashboard,
    LogOut,
    Menu,
    Tags,
    Video,
    X,
} from '@lucide/vue';
import { computed, ref } from 'vue';
import SchoolLogo from '@/components/public/SchoolLogo.vue';
import { Toaster } from '@/components/ui/sonner';
import { home, logout } from '@/routes';
import admin from '@/routes/admin';
import albums from '@/routes/admin/albums';
import categories from '@/routes/admin/categories';
import photos from '@/routes/admin/photos';
import videos from '@/routes/admin/videos';
import type { School, User } from '@/types';

const page = usePage();
const user = computed(() => page.props.auth.user as User);
const school = computed(() => page.props.school as School);
const currentUrl = computed(() => page.url.split('?')[0]);
const mobileOpen = ref(false);

const navItems = [
    {
        label: 'Dashboard',
        href: admin.dashboard(),
        icon: LayoutDashboard,
        prefix: '/admin',
    },
    {
        label: 'Album',
        href: albums.index(),
        icon: FolderOpen,
        prefix: '/admin/albums',
    },
    {
        label: 'Foto',
        href: photos.index(),
        icon: Images,
        prefix: '/admin/photos',
    },
    {
        label: 'Kategori',
        href: categories.index(),
        icon: Tags,
        prefix: '/admin/categories',
    },
    {
        label: 'Video',
        href: videos.index(),
        icon: Video,
        prefix: '/admin/videos',
    },
];

function isActive(prefix: string): boolean {
    if (prefix === '/admin') {
        return currentUrl.value === '/admin';
    }

    return currentUrl.value.startsWith(prefix);
}

function signOut(): void {
    router.post(logout());
}

const initials = computed(() =>
    (user.value?.name ?? 'A')
        .split(' ')
        .map((part) => part[0])
        .slice(0, 2)
        .join('')
        .toUpperCase(),
);
</script>

<template>
    <div class="min-h-screen bg-muted/30">
        <!-- Overlay mobile -->
        <Transition
            enter-active-class="transition-opacity"
            enter-from-class="opacity-0"
            leave-active-class="transition-opacity"
            leave-to-class="opacity-0"
        >
            <div
                v-if="mobileOpen"
                class="fixed inset-0 z-40 bg-black/50 lg:hidden"
                @click="mobileOpen = false"
            />
        </Transition>

        <!-- Sidebar -->
        <aside
            class="fixed inset-y-0 left-0 z-50 flex w-72 flex-col bg-[#0b1f3a] text-slate-200 transition-transform duration-200 lg:translate-x-0"
            :class="mobileOpen ? 'translate-x-0' : '-translate-x-full'"
        >
            <div
                class="flex h-16 items-center gap-3 border-b border-white/10 px-5"
            >
                <span class="rounded-lg bg-white/95 p-1">
                    <SchoolLogo class="size-8" />
                </span>
                <div class="min-w-0 flex-1">
                    <p class="truncate text-sm font-bold text-white">
                        Panel Admin
                    </p>
                    <p class="truncate text-[11px] text-slate-400">
                        {{ school.short_name }}
                    </p>
                </div>
                <button
                    type="button"
                    class="inline-flex size-9 items-center justify-center rounded-lg text-slate-300 hover:bg-white/10 lg:hidden"
                    aria-label="Tutup menu admin"
                    @click="mobileOpen = false"
                >
                    <X class="size-5" />
                </button>
            </div>

            <nav
                class="flex-1 space-y-1 overflow-y-auto p-3"
                aria-label="Navigasi admin"
            >
                <p
                    class="px-3 pt-2 pb-1 text-[10px] font-semibold tracking-[0.16em] text-slate-500 uppercase"
                >
                    Kelola konten
                </p>
                <Link
                    v-for="item in navItems"
                    :key="item.label"
                    :href="item.href"
                    class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition-colors"
                    :class="
                        isActive(item.prefix)
                            ? 'bg-amber-400 text-slate-900'
                            : 'text-slate-300 hover:bg-white/10 hover:text-white'
                    "
                    @click="mobileOpen = false"
                >
                    <component :is="item.icon" class="size-4.5 shrink-0" />
                    {{ item.label }}
                </Link>

                <div class="my-4 border-t border-white/10" />

                <Link
                    :href="home()"
                    target="_blank"
                    class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-slate-300 transition-colors hover:bg-white/10 hover:text-white"
                >
                    <ExternalLink class="size-4.5 shrink-0" />
                    Lihat situs publik
                </Link>
            </nav>

            <div class="border-t border-white/10 p-3">
                <div class="flex items-center gap-3 rounded-xl px-2 py-2">
                    <span
                        class="flex size-9 shrink-0 items-center justify-center rounded-full bg-white/10 text-xs font-bold text-white"
                    >
                        {{ initials }}
                    </span>
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-semibold text-white">
                            {{ user?.name }}
                        </p>
                        <p class="truncate text-[11px] text-slate-400">
                            {{ user?.email }}
                        </p>
                    </div>
                    <button
                        type="button"
                        class="inline-flex size-9 items-center justify-center rounded-lg text-slate-300 transition-colors hover:bg-white/10 hover:text-white"
                        title="Keluar"
                        aria-label="Keluar dari panel admin"
                        @click="signOut"
                    >
                        <LogOut class="size-4" />
                    </button>
                </div>
            </div>
        </aside>

        <!-- Konten -->
        <div class="lg:pl-72">
            <header
                class="sticky top-0 z-30 flex h-16 items-center gap-3 border-b border-border bg-background/90 px-4 backdrop-blur sm:px-6 lg:px-8"
            >
                <button
                    type="button"
                    class="inline-flex size-10 items-center justify-center rounded-lg border border-border lg:hidden"
                    aria-label="Buka menu admin"
                    @click="mobileOpen = true"
                >
                    <Menu class="size-5" />
                </button>
                <p class="text-sm font-semibold">Manajemen Galeri Sekolah</p>
                <div class="ml-auto flex items-center gap-3">
                    <Link
                        :href="home()"
                        class="hidden items-center gap-1.5 text-xs font-medium text-muted-foreground hover:text-primary sm:flex"
                    >
                        <ExternalLink class="size-3.5" />
                        Situs publik
                    </Link>
                    <span
                        class="flex size-8 items-center justify-center rounded-full bg-primary text-[11px] font-bold text-primary-foreground"
                    >
                        {{ initials }}
                    </span>
                </div>
            </header>

            <main class="mx-auto w-full max-w-7xl p-4 sm:p-6 lg:p-8">
                <slot />
            </main>
        </div>

        <Toaster position="top-right" />
    </div>
</template>
