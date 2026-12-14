<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import {
    ArrowRight,
    Camera,
    FolderOpen,
    Images,
    Plus,
    Tags,
    Video,
} from '@lucide/vue';
import PageHeader from '@/components/admin/PageHeader.vue';
import albums from '@/routes/admin/albums';
import categories from '@/routes/admin/categories';
import photos from '@/routes/admin/photos';
import videos from '@/routes/admin/videos';
import type { Album, Photo } from '@/types';

const props = defineProps<{
    stats: {
        albums: number;
        photos: number;
        categories: number;
        videos: number;
        featured: number;
        storage: number;
    };
    recentPhotos: Photo[];
    recentAlbums: Album[];
}>();

const cards = [
    {
        label: 'Album',
        key: 'albums',
        icon: FolderOpen,
        href: albums.index(),
        color: 'bg-blue-50 text-blue-700',
    },
    {
        label: 'Foto',
        key: 'photos',
        icon: Images,
        href: photos.index(),
        color: 'bg-emerald-50 text-emerald-700',
    },
    {
        label: 'Kategori',
        key: 'categories',
        icon: Tags,
        href: categories.index(),
        color: 'bg-amber-50 text-amber-700',
    },
    {
        label: 'Video',
        key: 'videos',
        icon: Video,
        href: videos.index(),
        color: 'bg-violet-50 text-violet-700',
    },
] as const;

function formatBytes(bytes: number): string {
    if (bytes === 0) {
        return '0 MB';
    }

    return `${(bytes / 1024 / 1024).toFixed(1)} MB`;
}

function formatDate(date: string | null): string {
    if (!date) {
        return '-';
    }

    return new Intl.DateTimeFormat('id-ID', {
        day: 'numeric',
        month: 'short',
        year: 'numeric',
    }).format(new Date(date));
}
</script>

<template>
    <Head title="Dashboard Admin" />

    <PageHeader
        title="Dashboard"
        description="Ringkasan konten galeri sekolah dan aktivitas terbaru."
    >
        <template #actions>
            <Link
                :href="albums.create()"
                class="inline-flex items-center gap-2 rounded-lg bg-primary px-4 py-2 text-sm font-semibold text-primary-foreground hover:bg-primary/90"
            >
                <Plus class="size-4" />
                Album Baru
            </Link>
        </template>
    </PageHeader>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <Link
            v-for="card in cards"
            :key="card.key"
            :href="card.href"
            class="rounded-2xl border border-border bg-card p-5 shadow-sm transition-all hover:-translate-y-0.5 hover:shadow-md"
        >
            <div class="flex items-center justify-between">
                <span
                    class="inline-flex size-11 items-center justify-center rounded-xl"
                    :class="card.color"
                >
                    <component :is="card.icon" class="size-5" />
                </span>
                <ArrowRight class="size-4 text-muted-foreground" />
            </div>
            <p class="mt-4 text-3xl font-black tracking-tight">
                {{ props.stats[card.key] }}
            </p>
            <p class="text-sm text-muted-foreground">{{ card.label }}</p>
        </Link>
    </div>

    <div class="mt-4 grid gap-4 lg:grid-cols-3">
        <div class="rounded-2xl border border-border bg-card p-5 shadow-sm">
            <div class="flex items-center gap-2 text-sm font-semibold">
                <Camera class="size-4 text-primary" />
                Foto unggulan
            </div>
            <p class="mt-2 text-2xl font-black">{{ stats.featured }}</p>
            <p class="text-xs text-muted-foreground">
                Tampil di beranda dan galeri.
            </p>
        </div>
        <div class="rounded-2xl border border-border bg-card p-5 shadow-sm">
            <p class="text-sm font-semibold">Penyimpanan foto</p>
            <p class="mt-2 text-2xl font-black">
                {{ formatBytes(stats.storage) }}
            </p>
            <p class="text-xs text-muted-foreground">
                Total ukuran foto yang tersimpan.
            </p>
        </div>
        <div class="rounded-2xl border border-border bg-card p-5 shadow-sm">
            <p class="text-sm font-semibold">Aksi cepat</p>
            <div class="mt-3 flex flex-wrap gap-2">
                <Link
                    :href="albums.create()"
                    class="rounded-lg bg-primary px-3 py-1.5 text-xs font-semibold text-primary-foreground"
                >
                    Tambah album
                </Link>
                <Link
                    :href="videos.create()"
                    class="rounded-lg border border-border px-3 py-1.5 text-xs font-semibold hover:bg-muted"
                >
                    Tambah video
                </Link>
                <Link
                    :href="categories.index()"
                    class="rounded-lg border border-border px-3 py-1.5 text-xs font-semibold hover:bg-muted"
                >
                    Kelola kategori
                </Link>
            </div>
        </div>
    </div>

    <div class="mt-6 grid gap-5 lg:grid-cols-[1.4fr_1fr]">
        <section class="rounded-2xl border border-border bg-card p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <h2 class="font-bold">Foto terbaru</h2>
                <Link
                    :href="photos.index()"
                    class="text-xs font-semibold text-primary hover:underline"
                >
                    Lihat semua
                </Link>
            </div>

            <div
                v-if="recentPhotos.length"
                class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-4"
            >
                <Link
                    v-for="photo in recentPhotos"
                    :key="photo.id"
                    :href="photos.edit(photo.id)"
                    class="group overflow-hidden rounded-xl border border-border"
                >
                    <img
                        :src="photo.thumb_url"
                        :alt="photo.alt_text || photo.title || 'Foto'"
                        loading="lazy"
                        class="aspect-square w-full object-cover transition-transform group-hover:scale-105"
                    />
                    <p class="truncate px-2 py-1.5 text-[11px]">
                        {{ photo.title || photo.album?.title }}
                    </p>
                </Link>
            </div>
            <p v-else class="mt-4 text-sm text-muted-foreground">
                Belum ada foto. Buat album lalu unggah foto.
            </p>
        </section>

        <section class="rounded-2xl border border-border bg-card p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <h2 class="font-bold">Album terbaru</h2>
                <Link
                    :href="albums.index()"
                    class="text-xs font-semibold text-primary hover:underline"
                >
                    Kelola
                </Link>
            </div>

            <ul v-if="recentAlbums.length" class="mt-3 divide-y divide-border">
                <li v-for="album in recentAlbums" :key="album.id" class="py-3">
                    <Link
                        :href="albums.edit(album.slug)"
                        class="flex items-center justify-between gap-3"
                    >
                        <div class="min-w-0">
                            <p class="truncate text-sm font-medium">
                                {{ album.title }}
                            </p>
                            <p class="text-xs text-muted-foreground">
                                {{ formatDate(album.event_date) }} &middot;
                                {{ album.photos_count ?? 0 }} foto
                            </p>
                        </div>
                        <ArrowRight
                            class="size-4 shrink-0 text-muted-foreground"
                        />
                    </Link>
                </li>
            </ul>
            <p v-else class="mt-4 text-sm text-muted-foreground">
                Belum ada album.
            </p>
        </section>
    </div>
</template>
