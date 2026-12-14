<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { Search } from '@lucide/vue';
import { ref } from 'vue';
import AlbumCard from '@/components/public/AlbumCard.vue';
import Pagination from '@/components/public/Pagination.vue';
import { index as albumsIndex } from '@/routes/albums';
import type { Album, Category, Paginator } from '@/types';

const props = defineProps<{
    albums: Paginator<Album>;
    categories: Category[];
    filters: {
        category: string;
        q: string;
    };
}>();

const search = ref(props.filters.q ?? '');

function submitSearch(): void {
    router.get(
        albumsIndex.url(),
        {
            category: props.filters.category || undefined,
            q: search.value.trim() || undefined,
        },
        { preserveState: true, preserveScroll: true, replace: true },
    );
}
</script>

<template>
    <Head title="Album Kegiatan">
        <meta
            name="description"
            content="Kumpulan album dokumentasi kegiatan sekolah, lengkap dengan cover, tanggal pelaksanaan, dan jumlah foto."
        />
    </Head>

    <section class="border-b border-border/70 bg-muted/30">
        <div
            class="mx-auto flex w-full max-w-7xl flex-col gap-6 px-4 py-12 sm:px-6 lg:flex-row lg:items-end lg:justify-between lg:px-8 lg:py-16"
        >
            <div>
                <p
                    class="text-xs font-semibold tracking-[0.18em] text-primary uppercase"
                >
                    Album
                </p>
                <h1 class="mt-2 text-3xl font-black tracking-tight sm:text-4xl">
                    Kumpulan cerita kegiatan
                </h1>
                <p
                    class="mt-3 max-w-2xl text-sm leading-relaxed text-muted-foreground sm:text-base"
                >
                    Satu album, satu cerita. Pilih album untuk melihat seluruh
                    foto kegiatan dalam tampilan penuh.
                </p>
            </div>

            <form class="w-full max-w-sm" @submit.prevent="submitSearch">
                <label class="relative block">
                    <span class="sr-only">Cari album</span>
                    <Search
                        class="pointer-events-none absolute top-1/2 left-3 size-4 -translate-y-1/2 text-muted-foreground"
                    />
                    <input
                        v-model="search"
                        type="search"
                        placeholder="Cari judul album..."
                        class="h-11 w-full rounded-full border border-input bg-background pr-24 pl-9 text-sm shadow-sm outline-none focus-visible:border-ring focus-visible:ring-2 focus-visible:ring-ring/30"
                    />
                    <button
                        type="submit"
                        class="absolute top-1.5 right-1.5 h-8 rounded-full bg-primary px-4 text-xs font-semibold text-primary-foreground"
                    >
                        Cari
                    </button>
                </label>
            </form>
        </div>
    </section>

    <section class="mx-auto w-full max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-center gap-2">
            <Link
                :href="albumsIndex({ query: {} })"
                class="rounded-full border px-4 py-1.5 text-sm font-medium transition-colors"
                :class="
                    filters.category === ''
                        ? 'border-primary bg-primary text-primary-foreground'
                        : 'border-border hover:bg-muted'
                "
            >
                Semua
            </Link>
            <Link
                v-for="category in categories"
                :key="category.id"
                :href="albumsIndex({ query: { category: category.slug } })"
                class="rounded-full border px-4 py-1.5 text-sm font-medium transition-colors"
                :class="
                    filters.category === category.slug
                        ? 'border-primary bg-primary text-primary-foreground'
                        : 'border-border hover:bg-muted'
                "
            >
                {{ category.name }}
                <span class="ml-1 text-xs opacity-70">
                    {{ category.albums_count ?? 0 }}
                </span>
            </Link>
        </div>

        <div class="mt-4 flex items-center justify-between">
            <p class="text-sm text-muted-foreground">
                <span class="font-semibold text-foreground">{{
                    albums.total
                }}</span>
                album
                <span v-if="filters.q">untuk "{{ filters.q }}"</span>
            </p>
        </div>

        <div
            v-if="albums.data.length"
            class="mt-5 grid gap-4 sm:grid-cols-2 sm:gap-5 lg:grid-cols-3"
        >
            <AlbumCard
                v-for="album in albums.data"
                :key="album.id"
                :album="album"
            />
        </div>

        <div
            v-else
            class="mt-6 rounded-2xl border border-dashed border-border py-20 text-center"
        >
            <p class="font-semibold">Album tidak ditemukan</p>
            <p class="mt-1 text-sm text-muted-foreground">
                Coba kata kunci lain atau lihat semua kategori.
            </p>
        </div>

        <Pagination :paginator="albums" />
    </section>
</template>
