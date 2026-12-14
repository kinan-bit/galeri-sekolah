<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { Calendar, ExternalLink, Play, X } from '@lucide/vue';
import { onBeforeUnmount, onMounted, ref } from 'vue';
import Pagination from '@/components/public/Pagination.vue';
import type { Paginator, Video } from '@/types';

const props = defineProps<{
    videos: Paginator<Video>;
}>();

const activeVideo = ref<Video | null>(null);

function formatDate(date: string | null): string {
    if (!date) {
        return 'Tanpa tanggal';
    }

    return new Intl.DateTimeFormat('id-ID', {
        day: 'numeric',
        month: 'long',
        year: 'numeric',
    }).format(new Date(date));
}

function close(): void {
    activeVideo.value = null;
}

function onKeydown(event: KeyboardEvent): void {
    if (event.key === 'Escape') {
        close();
    }
}

onMounted(() => document.addEventListener('keydown', onKeydown));
onBeforeUnmount(() => document.removeEventListener('keydown', onKeydown));
</script>

<template>
    <Head title="Galeri Video">
        <meta
            name="description"
            content="Kumpulan video kegiatan sekolah: profil sekolah, dokumentasi acara, ekstrakurikuler, dan momen penting lainnya."
        />
    </Head>

    <section class="border-b border-border/70 bg-muted/30">
        <div
            class="mx-auto w-full max-w-7xl px-4 py-12 sm:px-6 lg:px-8 lg:py-16"
        >
            <p
                class="text-xs font-semibold tracking-[0.18em] text-primary uppercase"
            >
                Video
            </p>
            <h1 class="mt-2 text-3xl font-black tracking-tight sm:text-4xl">
                Cerita sekolah dalam gambar bergerak
            </h1>
            <p
                class="mt-3 max-w-2xl text-sm leading-relaxed text-muted-foreground sm:text-base"
            >
                Tonton dokumentasi kegiatan dan video profil sekolah. Pemutaran
                video menggunakan YouTube dengan mode privasi yang ditingkatkan.
            </p>
        </div>
    </section>

    <section class="mx-auto w-full max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <div
            v-if="videos.data.length"
            class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3"
        >
            <article
                v-for="video in videos.data"
                :key="video.id"
                class="group flex flex-col overflow-hidden rounded-2xl border border-border/70 bg-card shadow-sm transition-all hover:-translate-y-1 hover:shadow-lg"
            >
                <button
                    type="button"
                    class="relative aspect-video overflow-hidden bg-slate-900"
                    :aria-label="`Putar video: ${video.title}`"
                    @click="activeVideo = video"
                >
                    <img
                        :src="video.thumbnail_url"
                        :alt="`Thumbnail video: ${video.title}`"
                        loading="lazy"
                        decoding="async"
                        class="h-full w-full object-cover opacity-90 transition-transform duration-500 group-hover:scale-105"
                    />
                    <span
                        class="absolute inset-0 flex items-center justify-center"
                    >
                        <span
                            class="inline-flex size-14 items-center justify-center rounded-full bg-white/90 text-primary shadow-lg transition-transform group-hover:scale-110"
                        >
                            <Play class="ml-0.5 size-6 fill-current" />
                        </span>
                    </span>
                    <span
                        v-if="video.is_featured"
                        class="absolute top-3 left-3 rounded-full bg-amber-400 px-2.5 py-1 text-[11px] font-bold text-slate-900"
                    >
                        Pilihan
                    </span>
                </button>

                <div class="flex flex-1 flex-col p-4 sm:p-5">
                    <h2 class="line-clamp-2 text-base font-bold tracking-tight">
                        {{ video.title }}
                    </h2>
                    <p
                        v-if="video.description"
                        class="mt-2 line-clamp-2 text-sm leading-relaxed text-muted-foreground"
                    >
                        {{ video.description }}
                    </p>
                    <div class="mt-auto flex items-center justify-between pt-4">
                        <span
                            class="flex items-center gap-1.5 text-xs text-muted-foreground"
                        >
                            <Calendar class="size-3.5" />
                            {{ formatDate(video.published_at) }}
                        </span>
                        <a
                            :href="video.watch_url"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center gap-1 text-xs font-semibold text-primary hover:underline"
                        >
                            YouTube
                            <ExternalLink class="size-3" />
                        </a>
                    </div>
                </div>
            </article>
        </div>

        <div
            v-else
            class="rounded-2xl border border-dashed border-border py-20 text-center"
        >
            <Play class="mx-auto size-8 text-muted-foreground/60" />
            <p class="mt-3 font-semibold">Belum ada video</p>
            <p class="mt-1 text-sm text-muted-foreground">
                Video kegiatan akan tampil di sini setelah ditambahkan admin.
            </p>
        </div>

        <Pagination :paginator="videos" />
    </section>

    <!-- Modal pemutar video -->
    <Teleport to="body">
        <div
            v-if="activeVideo"
            class="animate-fade-in fixed inset-0 z-[100] flex items-center justify-center bg-black/85 p-4"
            role="dialog"
            aria-modal="true"
            :aria-label="activeVideo.title"
            @click.self="close"
        >
            <div class="w-full max-w-4xl">
                <div class="mb-3 flex items-start justify-between gap-4">
                    <div>
                        <h2 class="text-base font-bold text-white sm:text-lg">
                            {{ activeVideo.title }}
                        </h2>
                        <p class="mt-0.5 text-xs text-white/60">
                            {{ formatDate(activeVideo.published_at) }}
                        </p>
                    </div>
                    <button
                        type="button"
                        class="inline-flex size-10 shrink-0 items-center justify-center rounded-full border border-white/20 text-white hover:bg-white/10"
                        aria-label="Tutup video"
                        @click="close"
                    >
                        <X class="size-5" />
                    </button>
                </div>
                <div
                    class="aspect-video overflow-hidden rounded-xl bg-black shadow-2xl"
                >
                    <iframe
                        :src="`${activeVideo.embed_url}?autoplay=1&rel=0`"
                        :title="activeVideo.title"
                        class="h-full w-full"
                        frameborder="0"
                        allow="
                            accelerometer;
                            autoplay;
                            clipboard-write;
                            encrypted-media;
                            gyroscope;
                            picture-in-picture;
                            web-share;
                        "
                        allowfullscreen
                    />
                </div>
                <p
                    v-if="activeVideo.description"
                    class="mt-3 text-sm leading-relaxed text-white/70"
                >
                    {{ activeVideo.description }}
                </p>
            </div>
        </div>
    </Teleport>
</template>
