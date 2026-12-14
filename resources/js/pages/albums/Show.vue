<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import {
    ArrowLeft,
    Calendar,
    Download,
    Heart,
    Images,
    Maximize2,
    MessageCircle,
} from '@lucide/vue';
import { computed, ref } from 'vue';
import AlbumCard from '@/components/public/AlbumCard.vue';
import Lightbox from '@/components/public/Lightbox.vue';
import Pagination from '@/components/public/Pagination.vue';
import { index as albumsIndex } from '@/routes/albums';
import type { Album, Paginator, Photo } from '@/types';

const props = defineProps<{
    album: Album;
    photos: Paginator<Photo>;
    relatedAlbums: Album[];
}>();

const lightboxIndex = ref<number | null>(null);

const formattedDate = computed(() =>
    new Intl.DateTimeFormat('id-ID', {
        weekday: 'long',
        day: 'numeric',
        month: 'long',
        year: 'numeric',
    }).format(new Date(props.album.event_date)),
);

const cover = computed(
    () => props.album.cover_photo?.url ?? props.photos.data[0]?.url,
);

function toggleLike(photo: Photo): void {
    router.post(
        `/foto/${photo.id}/like`,
        {},
        { preserveScroll: true, preserveState: true },
    );
}

function downloadAllVisible(): void {
    // Browser memblokir banyak unduhan otomatis; arahkan ke foto pertama
    // dengan petunjuk agar pengguna dapat mengunduh satu per satu via lightbox.
    const first = props.photos.data[0];

    if (first) {
        window.location.href = first.download_url;
    }
}
</script>

<template>
    <Head :title="album.title">
        <meta
            name="description"
            :content="
                album.description ||
                `Dokumentasi foto album ${album.title} di sekolah. ${photos.total} foto kegiatan.`
            "
        />
        <meta property="og:title" :content="album.title" />
        <meta
            property="og:image"
            :content="album.cover_photo?.url || photos.data[0]?.url || ''"
        />
    </Head>

    <!-- Header album -->
    <section class="relative overflow-hidden border-b border-border/70">
        <div
            v-if="cover"
            class="absolute inset-0 bg-cover bg-center opacity-15 blur-[2px]"
            :style="{ backgroundImage: `url(${cover})` }"
        />
        <div
            class="absolute inset-0 bg-gradient-to-b from-background/60 via-background/85 to-background"
        />

        <div
            class="relative mx-auto w-full max-w-7xl px-4 py-10 sm:px-6 lg:px-8 lg:py-14"
        >
            <Link
                :href="albumsIndex()"
                class="inline-flex items-center gap-1.5 text-sm font-medium text-muted-foreground transition-colors hover:text-primary"
            >
                <ArrowLeft class="size-4" />
                Semua album
            </Link>

            <div class="mt-5 flex flex-wrap items-center gap-2 text-xs">
                <span
                    v-if="album.category"
                    class="rounded-full bg-primary/10 px-3 py-1 font-semibold text-primary"
                >
                    {{ album.category.name }}
                </span>
                <span
                    v-if="album.is_featured"
                    class="rounded-full bg-amber-100 px-3 py-1 font-semibold text-amber-700"
                >
                    Album unggulan
                </span>
            </div>

            <h1
                class="mt-3 max-w-4xl text-3xl font-black tracking-tight text-balance sm:text-4xl lg:text-5xl"
            >
                {{ album.title }}
            </h1>

            <div
                class="mt-4 flex flex-wrap items-center gap-x-5 gap-y-2 text-sm text-muted-foreground"
            >
                <span class="inline-flex items-center gap-1.5">
                    <Calendar class="size-4" />
                    {{ formattedDate }}
                </span>
                <span class="inline-flex items-center gap-1.5">
                    <Images class="size-4" />
                    {{ album.photos_count ?? photos.total }} foto
                </span>
                <span class="inline-flex items-center gap-1.5">
                    <Heart class="size-4" />
                    Sukai foto & tulis komentar tanpa login
                </span>
            </div>

            <p
                v-if="album.description"
                class="mt-5 max-w-3xl text-sm leading-relaxed text-muted-foreground sm:text-base"
            >
                {{ album.description }}
            </p>

            <button
                v-if="photos.data.length"
                type="button"
                class="mt-6 inline-flex items-center gap-2 rounded-full border border-border bg-background/80 px-4 py-2 text-sm font-semibold backdrop-blur transition-colors hover:border-primary hover:text-primary"
                @click="downloadAllVisible"
            >
                <Download class="size-4" />
                Unduh foto pertama
            </button>
        </div>
    </section>

    <section class="mx-auto w-full max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <div
            v-if="photos.data.length"
            class="grid grid-cols-2 gap-3 sm:grid-cols-3 sm:gap-4 lg:grid-cols-4"
        >
            <div
                v-for="(photo, index) in photos.data"
                :key="photo.id"
                class="group relative aspect-square overflow-hidden rounded-xl bg-muted"
            >
                <button
                    type="button"
                    class="absolute inset-0 h-full w-full focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 focus-visible:outline-none"
                    :aria-label="`Buka foto ${photo.title || index + 1} untuk like dan komentar`"
                    @click="lightboxIndex = index"
                >
                    <img
                        :src="photo.thumb_url"
                        :alt="
                            photo.alt_text ||
                            photo.title ||
                            `Foto ${index + 1} - ${album.title}`
                        "
                        loading="lazy"
                        decoding="async"
                        :width="photo.width"
                        :height="photo.height"
                        class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                    />
                    <span
                        class="absolute inset-0 flex items-center justify-center bg-black/0 opacity-0 transition-all group-hover:bg-black/25 group-hover:opacity-100"
                    >
                        <span
                            class="inline-flex size-10 items-center justify-center rounded-full bg-white/90 text-slate-900 shadow"
                        >
                            <Maximize2 class="size-4" />
                        </span>
                    </span>
                    <span
                        v-if="photo.caption"
                        class="absolute inset-x-0 bottom-0 truncate bg-gradient-to-t from-black/70 to-transparent px-3 pt-6 pb-2 text-left text-xs text-white opacity-0 transition-opacity group-hover:opacity-100"
                    >
                        {{ photo.caption }}
                    </span>
                </button>

                <button
                    type="button"
                    class="absolute top-2 right-2 z-10 inline-flex items-center gap-1 rounded-full bg-black/55 px-2.5 py-1 text-[11px] font-semibold text-white backdrop-blur transition-colors hover:bg-black/75"
                    :aria-pressed="photo.liked === true"
                    :aria-label="
                        photo.liked
                            ? 'Batalkan like foto'
                            : 'Sukai foto ini'
                    "
                    @click="toggleLike(photo)"
                >
                    <Heart
                        class="size-3.5"
                        :class="photo.liked ? 'fill-rose-400 text-rose-400' : ''"
                    />
                    {{ photo.likes_count ?? 0 }}
                </button>

                <span
                    v-if="(photo.comments_count ?? 0) > 0"
                    class="pointer-events-none absolute top-2 left-2 z-10 inline-flex items-center gap-1 rounded-full bg-black/55 px-2.5 py-1 text-[11px] font-semibold text-white backdrop-blur"
                >
                    <MessageCircle class="size-3.5" />
                    {{ photo.comments_count }}
                </span>
            </div>
        </div>

        <div
            v-else
            class="rounded-2xl border border-dashed border-border py-20 text-center"
        >
            <p class="font-semibold">Belum ada foto di album ini</p>
            <p class="mt-1 text-sm text-muted-foreground">
                Foto akan tampil setelah diunggah melalui panel admin.
            </p>
        </div>

        <Pagination :paginator="photos" />

        <div v-if="relatedAlbums.length" class="mt-16">
            <div class="flex items-end justify-between gap-4">
                <div>
                    <p
                        class="text-xs font-semibold tracking-[0.18em] text-primary uppercase"
                    >
                        Lanjut menjelajah
                    </p>
                    <h2 class="mt-2 text-2xl font-bold tracking-tight">
                        Album terkait
                    </h2>
                </div>
                <Link
                    :href="albumsIndex()"
                    class="text-sm font-semibold text-primary hover:underline"
                >
                    Semua album
                </Link>
            </div>
            <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <AlbumCard
                    v-for="related in relatedAlbums"
                    :key="related.id"
                    :album="related"
                />
            </div>
        </div>
    </section>

    <Lightbox
        v-if="lightboxIndex !== null"
        :photos="photos.data"
        :start-index="lightboxIndex"
        @close="lightboxIndex = null"
    />
</template>
