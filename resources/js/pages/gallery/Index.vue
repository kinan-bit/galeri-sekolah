<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { Search, SlidersHorizontal, X } from '@lucide/vue';
import { reactive } from 'vue';
import Pagination from '@/components/public/Pagination.vue';
import PhotoCard from '@/components/public/PhotoCard.vue';
import { index as galleryIndex } from '@/routes/gallery';
import type { Category, Paginator, Photo } from '@/types';

const props = defineProps<{
    photos: Paginator<Photo>;
    categories: Category[];
    years: number[];
    filters: {
        category: string;
        year: string;
        q: string;
    };
}>();

const form = reactive({
    category: props.filters.category ?? '',
    year: props.filters.year ?? '',
    q: props.filters.q ?? '',
});

const hasFilters = () =>
    form.category !== '' || form.year !== '' || form.q.trim() !== '';

function applyFilters(): void {
    router.get(
        galleryIndex.url(),
        {
            category: form.category || undefined,
            year: form.year || undefined,
            q: form.q.trim() || undefined,
        },
        {
            preserveState: true,
            preserveScroll: true,
            replace: true,
        },
    );
}

function resetFilters(): void {
    form.category = '';
    form.year = '';
    form.q = '';

    router.get(
        galleryIndex.url(),
        {},
        { preserveState: true, preserveScroll: true, replace: true },
    );
}
</script>

<template>
    <Head title="Galeri Foto">
        <meta
            name="description"
            content="Jelajahi seluruh dokumentasi foto kegiatan sekolah: upacara, ekstrakurikuler, lomba, wisuda, dan momen kebersamaan lainnya."
        />
    </Head>

    <section class="border-b border-border/70 bg-muted/30">
        <div
            class="mx-auto w-full max-w-7xl px-4 py-12 sm:px-6 lg:px-8 lg:py-16"
        >
            <p
                class="text-xs font-semibold tracking-[0.18em] text-primary uppercase"
            >
                Galeri
            </p>
            <h1 class="mt-2 text-3xl font-black tracking-tight sm:text-4xl">
                Dokumentasi kegiatan sekolah
            </h1>
            <p
                class="mt-3 max-w-2xl text-sm leading-relaxed text-muted-foreground sm:text-base"
            >
                Cari momen favoritmu berdasarkan kategori, tahun, atau kata
                kunci. Klik foto untuk melihat album asalnya.
            </p>
        </div>
    </section>

    <section class="mx-auto w-full max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <!-- Filter -->
        <form
            class="rounded-2xl border border-border/70 bg-card p-4 shadow-sm sm:p-5"
            @submit.prevent="applyFilters"
        >
            <div class="mb-4 flex items-center gap-2 text-sm font-semibold">
                <SlidersHorizontal class="size-4 text-primary" />
                Filter & pencarian
            </div>

            <div class="grid gap-3 md:grid-cols-[1fr_1fr_1.4fr_auto]">
                <label class="grid gap-1.5">
                    <span class="text-xs font-medium text-muted-foreground"
                        >Kategori</span
                    >
                    <select
                        v-model="form.category"
                        class="h-10 rounded-lg border border-input bg-background px-3 text-sm outline-none focus-visible:border-ring focus-visible:ring-2 focus-visible:ring-ring/30"
                    >
                        <option value="">Semua kategori</option>
                        <option
                            v-for="category in categories"
                            :key="category.id"
                            :value="category.slug"
                        >
                            {{ category.name }} ({{
                                category.albums_count ?? 0
                            }})
                        </option>
                    </select>
                </label>

                <label class="grid gap-1.5">
                    <span class="text-xs font-medium text-muted-foreground"
                        >Tahun</span
                    >
                    <select
                        v-model="form.year"
                        class="h-10 rounded-lg border border-input bg-background px-3 text-sm outline-none focus-visible:border-ring focus-visible:ring-2 focus-visible:ring-ring/30"
                    >
                        <option value="">Semua tahun</option>
                        <option v-for="year in years" :key="year" :value="year">
                            {{ year }}
                        </option>
                    </select>
                </label>

                <label class="grid gap-1.5">
                    <span class="text-xs font-medium text-muted-foreground"
                        >Cari foto</span
                    >
                    <span class="relative">
                        <Search
                            class="pointer-events-none absolute top-1/2 left-3 size-4 -translate-y-1/2 text-muted-foreground"
                        />
                        <input
                            v-model="form.q"
                            type="search"
                            placeholder="Contoh: upacara, wisuda, basket..."
                            class="h-10 w-full rounded-lg border border-input bg-background pr-3 pl-9 text-sm outline-none focus-visible:border-ring focus-visible:ring-2 focus-visible:ring-ring/30"
                        />
                    </span>
                </label>

                <div class="flex items-end gap-2">
                    <button
                        type="submit"
                        class="inline-flex h-10 flex-1 items-center justify-center gap-2 rounded-lg bg-primary px-4 text-sm font-semibold text-primary-foreground transition-colors hover:bg-primary/90 md:flex-none"
                    >
                        <Search class="size-4" />
                        Terapkan
                    </button>
                    <button
                        v-if="hasFilters()"
                        type="button"
                        class="inline-flex h-10 items-center gap-1 rounded-lg border border-border px-3 text-sm transition-colors hover:bg-muted"
                        @click="resetFilters"
                    >
                        <X class="size-4" />
                        Reset
                    </button>
                </div>
            </div>
        </form>

        <div class="mt-5 flex flex-wrap items-center justify-between gap-2">
            <p class="text-sm text-muted-foreground">
                <span class="font-semibold text-foreground">{{
                    photos.total
                }}</span>
                foto ditemukan
            </p>
            <p v-if="hasFilters()" class="text-xs text-muted-foreground">
                Filter aktif:
                <span v-if="form.category" class="font-medium">{{
                    form.category
                }}</span>
                <span v-if="form.year"> &middot; {{ form.year }}</span>
                <span v-if="form.q"> &middot; "{{ form.q }}"</span>
            </p>
        </div>

        <div
            v-if="photos.data.length"
            class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-3 sm:gap-4 lg:grid-cols-4 xl:grid-cols-5"
        >
            <PhotoCard
                v-for="photo in photos.data"
                :key="photo.id"
                :photo="photo"
            />
        </div>

        <div
            v-else
            class="mt-6 flex flex-col items-center justify-center rounded-2xl border border-dashed border-border py-20 text-center"
        >
            <Search class="size-8 text-muted-foreground/60" />
            <p class="mt-3 font-semibold">Tidak ada foto yang cocok</p>
            <p class="mt-1 max-w-sm text-sm text-muted-foreground">
                Coba ubah kata kunci, kategori, atau tahun. Atau reset filter
                untuk melihat semua dokumentasi.
            </p>
            <button
                v-if="hasFilters()"
                type="button"
                class="mt-4 rounded-full bg-primary px-4 py-2 text-sm font-semibold text-primary-foreground"
                @click="resetFilters"
            >
                Tampilkan semua foto
            </button>
        </div>

        <Pagination :paginator="photos" />
    </section>
</template>
