<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { ExternalLink, Pencil, Plus, Star, Trash2 } from '@lucide/vue';
import PageHeader from '@/components/admin/PageHeader.vue';
import Pagination from '@/components/public/Pagination.vue';
import adminVideos from '@/routes/admin/videos';
import type { Paginator, Video } from '@/types';

defineProps<{
    videos: Paginator<Video>;
}>();

function destroy(video: Video): void {
    if (!window.confirm(`Hapus video "${video.title}"?`)) {
        return;
    }

    router.delete(adminVideos.destroy.url(video.id), { preserveScroll: true });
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
    <Head title="Kelola Video" />

    <PageHeader
        title="Video"
        description="Kelola video YouTube yang tampil di galeri video publik."
    >
        <template #actions>
            <Link
                :href="adminVideos.create()"
                class="inline-flex items-center gap-2 rounded-lg bg-primary px-4 py-2 text-sm font-semibold text-primary-foreground hover:bg-primary/90"
            >
                <Plus class="size-4" />
                Tambah Video
            </Link>
        </template>
    </PageHeader>

    <div class="rounded-2xl border border-border bg-card shadow-sm">
        <div v-if="videos.data.length" class="overflow-x-auto">
            <table class="w-full min-w-[680px] text-left text-sm">
                <thead
                    class="border-b border-border bg-muted/40 text-xs text-muted-foreground uppercase"
                >
                    <tr>
                        <th class="px-4 py-3 font-semibold">Video</th>
                        <th class="px-4 py-3 font-semibold">Tanggal</th>
                        <th class="px-4 py-3 font-semibold">Status</th>
                        <th class="px-4 py-3 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    <tr
                        v-for="video in videos.data"
                        :key="video.id"
                        class="hover:bg-muted/30"
                    >
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <img
                                    :src="video.thumbnail_url"
                                    :alt="`Thumbnail ${video.title}`"
                                    class="h-14 w-24 rounded-lg object-cover"
                                />
                                <div class="min-w-0">
                                    <p class="max-w-sm truncate font-medium">
                                        {{ video.title }}
                                    </p>
                                    <p
                                        class="mt-0.5 flex items-center gap-1 text-[11px] text-muted-foreground"
                                    >
                                        <ExternalLink class="size-3" />
                                        youtube.com/watch?v={{
                                            video.youtube_id
                                        }}
                                    </p>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-muted-foreground">
                            {{ formatDate(video.published_at) }}
                        </td>
                        <td class="px-4 py-3">
                            <span
                                v-if="video.is_featured"
                                class="inline-flex items-center gap-1 rounded-full bg-amber-100 px-2 py-0.5 text-[11px] font-semibold text-amber-700"
                            >
                                <Star class="size-3 fill-current" />
                                Pilihan
                            </span>
                            <span v-else class="text-xs text-muted-foreground"
                                >Reguler</span
                            >
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex justify-end gap-1">
                                <a
                                    :href="video.watch_url"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-flex size-8 items-center justify-center rounded-lg text-muted-foreground hover:bg-muted hover:text-foreground"
                                    title="Tonton di YouTube"
                                >
                                    <ExternalLink class="size-4" />
                                </a>
                                <Link
                                    :href="adminVideos.edit(video.id)"
                                    class="inline-flex size-8 items-center justify-center rounded-lg text-muted-foreground hover:bg-muted hover:text-foreground"
                                    title="Edit video"
                                >
                                    <Pencil class="size-4" />
                                </Link>
                                <button
                                    type="button"
                                    class="inline-flex size-8 items-center justify-center rounded-lg text-red-600 hover:bg-red-50"
                                    title="Hapus video"
                                    @click="destroy(video)"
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
            <p class="font-semibold">Belum ada video</p>
            <p class="mt-1 text-sm text-muted-foreground">
                Tambahkan video YouTube pertama untuk ditampilkan di situs.
            </p>
            <Link
                :href="adminVideos.create()"
                class="mt-4 inline-flex items-center gap-2 rounded-lg bg-primary px-4 py-2 text-sm font-semibold text-primary-foreground"
            >
                <Plus class="size-4" />
                Tambah Video
            </Link>
        </div>

        <div class="p-4">
            <Pagination :paginator="videos" />
        </div>
    </div>
</template>
