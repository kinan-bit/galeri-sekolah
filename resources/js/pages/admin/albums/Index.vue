<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { Eye, Pencil, Plus, Search, Trash2 } from '@lucide/vue';
import { ref } from 'vue';
import PageHeader from '@/components/admin/PageHeader.vue';
import Pagination from '@/components/public/Pagination.vue';
import adminAlbums from '@/routes/admin/albums';
import { show as albumShow } from '@/routes/albums';
import type { Album, Paginator } from '@/types';

const props = defineProps<{
    albums: Paginator<Album>;
    filters: {
        q: string;
    };
}>();

const search = ref(props.filters.q ?? '');

function submitSearch(): void {
    router.get(
        adminAlbums.index.url(),
        { q: search.value.trim() || undefined },
        { preserveState: true, preserveScroll: true, replace: true },
    );
}

function destroy(album: Album): void {
    if (
        !window.confirm(
            `Hapus album "${album.title}" beserta seluruh fotonya? Tindakan ini tidak dapat dibatalkan.`,
        )
    ) {
        return;
    }

    router.delete(adminAlbums.destroy.url(album.slug), {
        preserveScroll: true,
    });
}

function formatDate(date: string): string {
    return new Intl.DateTimeFormat('id-ID', {
        day: 'numeric',
        month: 'short',
        year: 'numeric',
    }).format(new Date(date));
}
</script>

<template>
    <Head title="Kelola Album" />

    <PageHeader
        title="Album"
        description="Kelola album kegiatan, cover, dan foto di dalamnya."
    >
        <template #actions>
            <Link
                :href="adminAlbums.create()"
                class="inline-flex items-center gap-2 rounded-lg bg-primary px-4 py-2 text-sm font-semibold text-primary-foreground hover:bg-primary/90"
            >
                <Plus class="size-4" />
                Album Baru
            </Link>
        </template>
    </PageHeader>

    <div class="rounded-2xl border border-border bg-card shadow-sm">
        <div class="border-b border-border p-4">
            <form class="flex max-w-md gap-2" @submit.prevent="submitSearch">
                <label class="relative flex-1">
                    <span class="sr-only">Cari album</span>
                    <Search
                        class="pointer-events-none absolute top-1/2 left-3 size-4 -translate-y-1/2 text-muted-foreground"
                    />
                    <input
                        v-model="search"
                        type="search"
                        placeholder="Cari judul album..."
                        class="h-10 w-full rounded-lg border border-input bg-background pr-3 pl-9 text-sm outline-none focus-visible:border-ring focus-visible:ring-2 focus-visible:ring-ring/30"
                    />
                </label>
                <button
                    type="submit"
                    class="h-10 rounded-lg border border-border px-4 text-sm font-medium hover:bg-muted"
                >
                    Cari
                </button>
            </form>
        </div>

        <div v-if="albums.data.length" class="overflow-x-auto">
            <table class="w-full min-w-[720px] text-left text-sm">
                <thead
                    class="border-b border-border bg-muted/40 text-xs text-muted-foreground uppercase"
                >
                    <tr>
                        <th class="px-4 py-3 font-semibold">Album</th>
                        <th class="px-4 py-3 font-semibold">Kategori</th>
                        <th class="px-4 py-3 font-semibold">Tanggal</th>
                        <th class="px-4 py-3 font-semibold">Foto</th>
                        <th class="px-4 py-3 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    <tr
                        v-for="album in albums.data"
                        :key="album.id"
                        class="hover:bg-muted/30"
                    >
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <img
                                    v-if="album.cover_photo"
                                    :src="album.cover_photo.thumb_url"
                                    :alt="`Cover ${album.title}`"
                                    class="size-12 rounded-lg object-cover"
                                />
                                <div
                                    v-else
                                    class="flex size-12 items-center justify-center rounded-lg bg-muted text-[10px] text-muted-foreground"
                                >
                                    No cover
                                </div>
                                <div class="min-w-0">
                                    <p
                                        class="max-w-[260px] truncate font-medium"
                                    >
                                        {{ album.title }}
                                    </p>
                                    <div class="mt-0.5 flex items-center gap-2">
                                        <span
                                            v-if="album.is_featured"
                                            class="rounded-full bg-amber-100 px-2 py-0.5 text-[10px] font-semibold text-amber-700"
                                        >
                                            Unggulan
                                        </span>
                                        <span
                                            class="text-[11px] text-muted-foreground"
                                        >
                                            /album/{{ album.slug }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-muted-foreground">
                            {{ album.category?.name ?? '-' }}
                        </td>
                        <td class="px-4 py-3 text-muted-foreground">
                            {{ formatDate(album.event_date) }}
                        </td>
                        <td class="px-4 py-3">{{ album.photos_count ?? 0 }}</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-end gap-1">
                                <a
                                    :href="albumShow(album.slug).url"
                                    target="_blank"
                                    class="inline-flex size-8 items-center justify-center rounded-lg text-muted-foreground hover:bg-muted hover:text-foreground"
                                    title="Lihat di situs"
                                >
                                    <Eye class="size-4" />
                                </a>
                                <Link
                                    :href="adminAlbums.edit(album.slug)"
                                    class="inline-flex size-8 items-center justify-center rounded-lg text-muted-foreground hover:bg-muted hover:text-foreground"
                                    title="Edit album"
                                >
                                    <Pencil class="size-4" />
                                </Link>
                                <button
                                    type="button"
                                    class="inline-flex size-8 items-center justify-center rounded-lg text-red-600 hover:bg-red-50"
                                    title="Hapus album"
                                    @click="destroy(album)"
                                >
                                    <Trash2 class="size-4" />
                                </button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div v-else class="py-16 text-center">
            <p class="font-semibold">Belum ada album</p>
            <p class="mt-1 text-sm text-muted-foreground">
                Mulai dengan membuat album kegiatan pertama.
            </p>
            <Link
                :href="adminAlbums.create()"
                class="mt-4 inline-flex items-center gap-2 rounded-lg bg-primary px-4 py-2 text-sm font-semibold text-primary-foreground"
            >
                <Plus class="size-4" />
                Album Baru
            </Link>
        </div>

        <div class="p-4">
            <Pagination :paginator="albums" />
        </div>
    </div>
</template>
