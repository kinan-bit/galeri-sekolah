<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { Pencil, Search, Star, Trash2 } from '@lucide/vue';
import { ref } from 'vue';
import PageHeader from '@/components/admin/PageHeader.vue';
import Pagination from '@/components/public/Pagination.vue';
import adminPhotos from '@/routes/admin/photos';
import type { Album, Paginator, Photo } from '@/types';

const props = defineProps<{
    photos: Paginator<Photo>;
    albums: Album[];
    filters: {
        q: string;
        album: number;
    };
}>();

const search = ref(props.filters.q ?? '');
const album = ref<number | ''>(
    props.filters.album > 0 ? props.filters.album : '',
);

function applyFilters(): void {
    router.get(
        adminPhotos.index.url(),
        {
            q: search.value.trim() || undefined,
            album: album.value || undefined,
        },
        { preserveState: true, preserveScroll: true, replace: true },
    );
}

function destroy(photo: Photo): void {
    if (!window.confirm('Hapus foto ini secara permanen?')) {
        return;
    }

    router.delete(adminPhotos.destroy.url(photo.id), { preserveScroll: true });
}
</script>

<template>
    <Head title="Kelola Foto" />

    <PageHeader
        title="Foto"
        description="Semua foto dari seluruh album. Klik edit untuk mengubah judul, caption, dan status unggulan."
    >
        <template #actions>
            <Link
                :href="'/admin/albums'"
                class="rounded-lg border border-border px-4 py-2 text-sm font-medium hover:bg-muted"
            >
                Kelola album & unggah
            </Link>
        </template>
    </PageHeader>

    <div class="rounded-2xl border border-border bg-card shadow-sm">
        <form
            class="flex flex-col gap-2 border-b border-border p-4 sm:flex-row sm:items-center"
            @submit.prevent="applyFilters"
        >
            <label class="relative flex-1">
                <span class="sr-only">Cari foto</span>
                <Search
                    class="pointer-events-none absolute top-1/2 left-3 size-4 -translate-y-1/2 text-muted-foreground"
                />
                <input
                    v-model="search"
                    type="search"
                    placeholder="Cari judul foto atau album..."
                    class="h-10 w-full rounded-lg border border-input bg-background pr-3 pl-9 text-sm outline-none focus-visible:border-ring focus-visible:ring-2 focus-visible:ring-ring/30"
                />
            </label>
            <select
                v-model="album"
                class="h-10 rounded-lg border border-input bg-background px-3 text-sm outline-none sm:w-56"
            >
                <option value="">Semua album</option>
                <option v-for="item in albums" :key="item.id" :value="item.id">
                    {{ item.title }}
                </option>
            </select>
            <button
                type="submit"
                class="h-10 rounded-lg bg-primary px-4 text-sm font-semibold text-primary-foreground"
            >
                Terapkan
            </button>
        </form>

        <div
            v-if="photos.data.length"
            class="grid grid-cols-2 gap-3 p-4 sm:grid-cols-3 md:grid-cols-4 xl:grid-cols-5"
        >
            <div
                v-for="photo in photos.data"
                :key="photo.id"
                class="group overflow-hidden rounded-xl border border-border bg-background"
            >
                <div class="relative">
                    <img
                        :src="photo.thumb_url"
                        :alt="photo.alt_text || photo.title || 'Foto'"
                        loading="lazy"
                        class="aspect-square w-full object-cover"
                    />
                    <span
                        v-if="photo.is_featured"
                        class="absolute top-2 left-2 inline-flex size-6 items-center justify-center rounded-full bg-amber-400 text-slate-900"
                        title="Foto unggulan"
                    >
                        <Star class="size-3 fill-current" />
                    </span>
                </div>
                <div class="p-2.5">
                    <p class="truncate text-xs font-semibold">
                        {{ photo.title || 'Tanpa judul' }}
                    </p>
                    <p
                        class="mt-0.5 truncate text-[11px] text-muted-foreground"
                    >
                        {{ photo.album?.title }}
                    </p>
                    <div class="mt-2 flex gap-1">
                        <Link
                            :href="adminPhotos.edit(photo.id)"
                            class="inline-flex flex-1 items-center justify-center gap-1 rounded-md border border-border px-2 py-1 text-[11px] font-medium hover:bg-muted"
                        >
                            <Pencil class="size-3" />
                            Edit
                        </Link>
                        <button
                            type="button"
                            class="inline-flex size-7 items-center justify-center rounded-md border border-border text-red-600 hover:bg-red-50"
                            aria-label="Hapus foto"
                            @click="destroy(photo)"
                        >
                            <Trash2 class="size-3" />
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div v-else class="py-16 text-center text-sm text-muted-foreground">
            Tidak ada foto yang cocok dengan filter.
        </div>

        <div class="p-4">
            <Pagination :paginator="photos" />
        </div>
    </div>
</template>
