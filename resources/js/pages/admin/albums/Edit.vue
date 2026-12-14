<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { ArrowLeft, Eye, Pencil, Star, Trash2 } from '@lucide/vue';
import AlbumForm from '@/components/admin/AlbumForm.vue';
import PageHeader from '@/components/admin/PageHeader.vue';
import PhotoUploader from '@/components/admin/PhotoUploader.vue';
import albums from '@/routes/admin/albums';
import {
    destroy as destroyPhoto,
    edit as editPhoto,
} from '@/routes/admin/photos';
import { show as albumShow } from '@/routes/albums';
import type { Album, Category, Photo } from '@/types';

const props = defineProps<{
    album: Album;
    photos: Photo[];
    categories: Category[];
}>();

function setCover(photo: Photo): void {
    router.patch(
        albums.cover.url(props.album.slug),
        { photo_id: photo.id },
        { preserveScroll: true },
    );
}

function destroy(photo: Photo): void {
    if (
        !window.confirm('Hapus foto ini? Tindakan ini tidak dapat dibatalkan.')
    ) {
        return;
    }

    router.delete(destroyPhoto.url(photo.id), { preserveScroll: true });
}

function formatDate(date: string): string {
    return new Intl.DateTimeFormat('id-ID', {
        day: 'numeric',
        month: 'long',
        year: 'numeric',
    }).format(new Date(date));
}
</script>

<template>
    <Head :title="`Edit ${album.title}`" />

    <PageHeader
        :title="album.title"
        description="Perbarui detail album, unggah foto, dan atur cover."
    >
        <template #actions>
            <a
                :href="albumShow.url(album.slug)"
                target="_blank"
                class="inline-flex items-center gap-1.5 rounded-lg border border-border px-3 py-2 text-sm font-medium hover:bg-muted"
            >
                <Eye class="size-4" />
                Lihat
            </a>
            <Link
                :href="albums.index()"
                class="inline-flex items-center gap-1.5 rounded-lg border border-border px-3 py-2 text-sm font-medium hover:bg-muted"
            >
                <ArrowLeft class="size-4" />
                Semua Album
            </Link>
        </template>
    </PageHeader>

    <div class="grid gap-6 lg:grid-cols-[1.15fr_1fr]">
        <section
            class="rounded-2xl border border-border bg-card p-5 shadow-sm sm:p-6"
        >
            <h2 class="mb-4 font-bold">Detail album</h2>
            <AlbumForm :album="album" :categories="categories" />
        </section>

        <section class="space-y-6">
            <div
                class="rounded-2xl border border-border bg-card p-5 shadow-sm sm:p-6"
            >
                <h2 class="font-bold">Unggah foto</h2>
                <p class="mt-1 mb-4 text-xs text-muted-foreground">
                    Bisa banyak foto sekaligus. Foto pertama otomatis menjadi
                    cover jika album belum memiliki cover.
                </p>
                <PhotoUploader :album-slug="album.slug" />
            </div>

            <div
                class="rounded-2xl border border-border bg-card p-5 shadow-sm sm:p-6"
            >
                <div class="flex items-center justify-between">
                    <h2 class="font-bold">Foto album</h2>
                    <span class="text-xs text-muted-foreground">
                        {{ photos.length }} foto
                    </span>
                </div>
                <p class="mt-1 text-xs text-muted-foreground">
                    Tanggal kegiatan: {{ formatDate(album.event_date) }}
                </p>

                <div
                    v-if="photos.length"
                    class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-3"
                >
                    <div
                        v-for="photo in photos"
                        :key="photo.id"
                        class="overflow-hidden rounded-xl border border-border bg-background"
                    >
                        <div class="relative">
                            <img
                                :src="photo.thumb_url"
                                :alt="
                                    photo.alt_text ||
                                    photo.title ||
                                    'Foto album'
                                "
                                loading="lazy"
                                class="aspect-square w-full object-cover"
                            />
                            <span
                                v-if="album.cover_photo_id === photo.id"
                                class="absolute top-1.5 left-1.5 inline-flex items-center gap-1 rounded-full bg-amber-400 px-2 py-0.5 text-[10px] font-bold text-slate-900"
                            >
                                <Star class="size-3 fill-current" />
                                Cover
                            </span>
                            <span
                                v-if="photo.is_featured"
                                class="absolute top-1.5 right-1.5 rounded-full bg-white/90 px-1.5 py-0.5 text-[10px] font-semibold text-amber-700"
                            >
                                Unggulan
                            </span>
                        </div>
                        <div class="space-y-1.5 p-2">
                            <p class="truncate text-[11px] font-medium">
                                {{ photo.title || 'Tanpa judul' }}
                            </p>
                            <div class="flex items-center gap-1">
                                <button
                                    v-if="album.cover_photo_id !== photo.id"
                                    type="button"
                                    class="flex-1 rounded-md border border-border px-1.5 py-1 text-[10px] font-medium hover:bg-muted"
                                    title="Jadikan cover album"
                                    @click="setCover(photo)"
                                >
                                    Jadikan cover
                                </button>
                                <Link
                                    :href="editPhoto(photo.id)"
                                    class="inline-flex size-6 items-center justify-center rounded-md border border-border text-muted-foreground hover:bg-muted"
                                    title="Edit foto"
                                >
                                    <Pencil class="size-3" />
                                </Link>
                                <button
                                    type="button"
                                    class="inline-flex size-6 items-center justify-center rounded-md border border-border text-red-600 hover:bg-red-50"
                                    title="Hapus foto"
                                    @click="destroy(photo)"
                                >
                                    <Trash2 class="size-3" />
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <p v-else class="mt-4 text-sm text-muted-foreground">
                    Belum ada foto. Unggah foto pertama melalui area di atas.
                </p>
            </div>
        </section>
    </div>
</template>
