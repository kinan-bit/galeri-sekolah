<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { ExternalLink, Menu, X } from '@lucide/vue';
import { computed, ref } from 'vue';
import SchoolLogo from '@/components/public/SchoolLogo.vue';
import SocialLinks from '@/components/public/SocialLinks.vue';
import { Toaster } from '@/components/ui/sonner';
import { toUrl } from '@/lib/utils';
import { about, contact, home } from '@/routes';
import albums from '@/routes/albums';
import gallery from '@/routes/gallery';
import videos from '@/routes/videos';
import type { School } from '@/types';

const page = usePage();
const school = computed(() => page.props.school as School);
const user = computed(() => page.props.auth?.user);
const currentUrl = computed(() => page.url);

const mobileOpen = ref(false);

const navItems = [
    { label: 'Beranda', href: home(), exact: true },
    { label: 'Galeri', href: gallery.index(), prefix: '/galeri' },
    { label: 'Album', href: albums.index(), prefix: '/album' },
    { label: 'Video', href: videos.index() },
    { label: 'Tentang', href: about() },
    { label: 'Kontak', href: contact() },
];

function isActive(item: (typeof navItems)[number]): boolean {
    if (item.exact) {
        return currentUrl.value === '/';
    }

    const path = toUrl(item.href).split('?')[0];

    return currentUrl.value.startsWith(item.prefix ?? path);
}
</script>

<template>
    <div class="flex min-h-screen flex-col bg-background">
        <a
            href="#konten-utama"
            class="sr-only focus:not-sr-only focus:absolute focus:top-3 focus:left-3 focus:z-50 focus:rounded-md focus:bg-primary focus:px-4 focus:py-2 focus:text-primary-foreground"
        >
            Lewati ke konten
        </a>

        <header
            class="sticky top-0 z-40 border-b border-border/70 bg-background/85 backdrop-blur-md"
        >
            <div
                class="mx-auto flex h-16 w-full max-w-7xl items-center gap-4 px-4 sm:px-6 lg:px-8"
            >
                <Link
                    :href="home()"
                    class="flex min-w-0 items-center gap-3"
                    aria-label="Kembali ke beranda"
                >
                    <SchoolLogo class="size-10 shrink-0" />
                    <span class="min-w-0">
                        <span
                            class="block truncate text-sm leading-tight font-bold tracking-tight sm:text-base"
                        >
                            {{ school.short_name }}
                        </span>
                        <span
                            class="hidden text-[11px] tracking-wide text-muted-foreground uppercase sm:block"
                        >
                            Galeri Sekolah Kinan
                        </span>
                    </span>
                </Link>

                <nav
                    class="ml-auto hidden items-center gap-1 lg:flex"
                    aria-label="Navigasi utama"
                >
                    <Link
                        v-for="item in navItems"
                        :key="item.label"
                        :href="item.href"
                        class="rounded-full px-3.5 py-2 text-sm font-medium transition-colors"
                        :class="
                            isActive(item)
                                ? 'bg-primary text-primary-foreground'
                                : 'text-muted-foreground hover:bg-muted hover:text-foreground'
                        "
                    >
                        {{ item.label }}
                    </Link>
                </nav>

                <div class="ml-auto flex items-center gap-2 lg:ml-2">
                    <Link
                        v-if="user?.is_admin"
                        :href="'/admin'"
                        class="hidden items-center gap-1.5 rounded-full border border-border px-4 py-2 text-sm font-medium transition-colors hover:border-primary hover:text-primary sm:inline-flex"
                    >
                        Panel Admin
                        <ExternalLink class="size-3.5" />
                    </Link>
                    <Link
                        v-else
                        :href="'/login'"
                        class="hidden rounded-full border border-border px-4 py-2 text-sm font-medium transition-colors hover:border-primary hover:text-primary sm:inline-block"
                    >
                        Masuk
                    </Link>
                    <button
                        type="button"
                        class="inline-flex size-10 items-center justify-center rounded-full border border-border lg:hidden"
                        :aria-expanded="mobileOpen"
                        aria-label="Buka menu navigasi"
                        @click="mobileOpen = !mobileOpen"
                    >
                        <X v-if="mobileOpen" class="size-5" />
                        <Menu v-else class="size-5" />
                    </button>
                </div>
            </div>

            <Transition
                enter-active-class="transition duration-200 ease-out"
                enter-from-class="-translate-y-2 opacity-0"
                leave-active-class="transition duration-150 ease-in"
                leave-to-class="-translate-y-2 opacity-0"
            >
                <nav
                    v-if="mobileOpen"
                    class="border-t border-border bg-background px-4 pt-2 pb-4 lg:hidden"
                    aria-label="Navigasi mobile"
                >
                    <Link
                        v-for="item in navItems"
                        :key="item.label"
                        :href="item.href"
                        class="block rounded-lg px-3 py-2.5 text-sm font-medium"
                        :class="
                            isActive(item)
                                ? 'bg-primary text-primary-foreground'
                                : 'hover:bg-muted'
                        "
                        @click="mobileOpen = false"
                    >
                        {{ item.label }}
                    </Link>
                    <Link
                        :href="user?.is_admin ? '/admin' : '/login'"
                        class="mt-2 block rounded-lg border border-border px-3 py-2.5 text-center text-sm font-medium"
                        @click="mobileOpen = false"
                    >
                        {{ user?.is_admin ? 'Panel Admin' : 'Masuk' }}
                    </Link>
                </nav>
            </Transition>
        </header>

        <main id="konten-utama" class="flex-1">
            <slot />
        </main>

        <footer class="mt-20 bg-[#0b1f3a] text-slate-200">
            <div
                class="mx-auto grid w-full max-w-7xl gap-10 px-4 py-14 sm:px-6 md:grid-cols-2 lg:grid-cols-4 lg:px-8"
            >
                <div class="lg:col-span-2">
                    <div class="flex items-center gap-3">
                        <span class="rounded-xl bg-white/95 p-1.5 shadow-sm">
                            <SchoolLogo class="size-9" />
                        </span>
                        <div>
                            <p class="text-base font-bold text-white">
                                {{ school.name }}
                            </p>
                            <p class="text-xs tracking-wide text-slate-400">
                                {{ school.tagline }}
                            </p>
                        </div>
                    </div>
                    <p
                        class="mt-5 max-w-md text-sm leading-relaxed text-slate-400"
                    >
                        {{ school.description }}
                    </p>
                    <SocialLinks
                        class="mt-6"
                        :socials="school.socials"
                        variant="light"
                    />
                </div>

                <div>
                    <h2
                        class="text-sm font-semibold tracking-wide text-white uppercase"
                    >
                        Jelajahi
                    </h2>
                    <ul class="mt-4 space-y-2.5 text-sm">
                        <li v-for="item in navItems" :key="item.label">
                            <Link
                                :href="item.href"
                                class="text-slate-400 transition-colors hover:text-white"
                            >
                                {{ item.label }}
                            </Link>
                        </li>
                    </ul>
                </div>

                <div>
                    <h2
                        class="text-sm font-semibold tracking-wide text-white uppercase"
                    >
                        Hubungi Kami
                    </h2>
                    <ul class="mt-4 space-y-3 text-sm text-slate-400">
                        <li class="leading-relaxed">
                            {{ school.address }}<br />
                            {{ school.city }}
                        </li>
                        <li>
                            <a
                                :href="`tel:${school.phone.replace(/[^0-9+]/g, '')}`"
                                class="transition-colors hover:text-white"
                            >
                                {{ school.phone }}
                            </a>
                        </li>
                        <li>
                            <a
                                :href="`mailto:${school.email}`"
                                class="transition-colors hover:text-white"
                            >
                                {{ school.email }}
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-white/10">
                <div
                    class="mx-auto flex w-full max-w-7xl flex-col gap-2 px-4 py-5 text-xs text-slate-500 sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-8"
                >
                    <p>
                        &copy; {{ new Date().getFullYear() }} {{ school.name }}.
                        Seluruh hak cipta dilindungi.
                    </p>
                    <p>
                        Galeri sekolah untuk siswa, guru, orang tua, dan
                        masyarakat.
                    </p>
                </div>
            </div>
        </footer>

        <Toaster position="top-right" />
    </div>
</template>
