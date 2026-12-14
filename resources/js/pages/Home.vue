<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import {
    ArrowRight,
    Calendar,
    Camera,
    Images,
    Play,
    Sparkles,
} from '@lucide/vue';
import { computed } from 'vue';
import AlbumCard from '@/components/public/AlbumCard.vue';
import PhotoCard from '@/components/public/PhotoCard.vue';
import SchoolLogo from '@/components/public/SchoolLogo.vue';
import SectionHeading from '@/components/public/SectionHeading.vue';
import { about, contact } from '@/routes';
import albums from '@/routes/albums';
import gallery from '@/routes/gallery';
import videos from '@/routes/videos';
import type { Album, Photo, School, Video } from '@/types';

const props = defineProps<{
    featuredPhotos: Photo[];
    latestAlbums: Album[];
    latestVideos: Video[];
    stats: {
        photos: number;
        albums: number;
        videos: number;
        categories: number;
    };
}>();

const page = usePage();
const school = computed(() => page.props.school as School);
const heroPhotos = computed(() => props.featuredPhotos.slice(0, 4));
const year = new Date().getFullYear();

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

const statItems = computed(() => [
    { label: 'Foto terarsip', value: props.stats.photos, icon: Camera },
    { label: 'Album kegiatan', value: props.stats.albums, icon: Images },
    { label: 'Video kegiatan', value: props.stats.videos, icon: Play },
    { label: 'Kategori', value: props.stats.categories, icon: Sparkles },
]);
</script>

<template>
    <Head title="Beranda">
        <meta
            name="description"
            :content="`Galeri foto dan video kegiatan ${school.name}: upacara, ekstrakurikuler, lomba, wisuda, dan momen sekolah lainnya.`"
        />
    </Head>

    <!-- Hero -->
    <section
        class="relative overflow-hidden bg-gradient-to-b from-primary/[0.07] via-background to-background"
    >
        <div
            class="pointer-events-none absolute -top-24 -right-20 size-72 rounded-full bg-amber-300/20 blur-3xl"
        />
        <div
            class="pointer-events-none absolute top-40 -left-24 size-72 rounded-full bg-primary/10 blur-3xl"
        />

        <div
            class="relative mx-auto grid w-full max-w-7xl items-center gap-10 px-4 pt-14 pb-16 sm:px-6 lg:grid-cols-2 lg:gap-16 lg:px-8 lg:pt-20 lg:pb-24"
        >
            <div class="animate-fade-up">
                <span
                    class="inline-flex items-center gap-2 rounded-full border border-primary/15 bg-primary/5 px-3 py-1.5 text-xs font-semibold tracking-wide text-primary"
                >
                    <Sparkles class="size-3.5" />
                    Galeri resmi {{ school.short_name }}
                </span>

                <h1
                    class="mt-5 text-4xl leading-[1.1] font-black tracking-tight text-balance sm:text-5xl lg:text-[3.4rem]"
                >
                    Setiap momen di sekolah,
                    <span class="text-primary">terdokumentasi rapi.</span>
                </h1>

                <p
                    class="mt-5 max-w-xl text-base leading-relaxed text-muted-foreground sm:text-lg"
                >
                    {{ school.tagline }}. Jelajahi cerita upacara,
                    ekstrakurikuler, lomba, wisuda, dan kebersamaan warga
                    sekolah dalam satu galeri yang mudah diakses siapa saja.
                </p>

                <div class="mt-7 flex flex-wrap items-center gap-3">
                    <Link
                        :href="gallery.index()"
                        class="inline-flex items-center gap-2 rounded-full bg-primary px-6 py-3 text-sm font-semibold text-primary-foreground shadow-lg shadow-primary/20 transition-all hover:-translate-y-0.5 hover:shadow-xl"
                    >
                        Jelajahi Galeri
                        <ArrowRight class="size-4" />
                    </Link>
                    <Link
                        :href="albums.index()"
                        class="inline-flex items-center gap-2 rounded-full border border-border bg-background px-6 py-3 text-sm font-semibold transition-colors hover:border-primary hover:text-primary"
                    >
                        Lihat Album
                    </Link>
                </div>

                <dl class="mt-9 grid max-w-lg grid-cols-2 gap-3 sm:grid-cols-4">
                    <div
                        v-for="item in statItems"
                        :key="item.label"
                        class="rounded-xl border border-border/70 bg-card/80 p-3 backdrop-blur"
                    >
                        <dt
                            class="flex items-center gap-1.5 text-[11px] text-muted-foreground"
                        >
                            <component :is="item.icon" class="size-3.5" />
                            {{ item.label }}
                        </dt>
                        <dd class="mt-1 text-xl font-bold tracking-tight">
                            {{ item.value }}
                        </dd>
                    </div>
                </dl>
            </div>

            <!-- Kolase foto -->
            <div class="animate-fade-up relative [animation-delay:120ms]">
                <div
                    v-if="heroPhotos.length"
                    class="grid grid-cols-2 gap-3 sm:gap-4"
                >
                    <div
                        v-for="(photo, index) in heroPhotos"
                        :key="photo.id"
                        class="overflow-hidden rounded-2xl bg-muted shadow-md"
                        :class="
                            index === 0
                                ? 'col-span-2 aspect-[16/9]'
                                : 'aspect-square'
                        "
                    >
                        <img
                            :src="photo.thumb_url"
                            :alt="
                                photo.alt_text ||
                                photo.title ||
                                'Foto kegiatan sekolah'
                            "
                            :loading="index === 0 ? 'eager' : 'lazy'"
                            decoding="async"
                            class="h-full w-full object-cover transition-transform duration-700 hover:scale-105"
                        />
                    </div>
                </div>

                <div
                    v-else
                    class="flex aspect-[4/3] flex-col items-center justify-center gap-4 rounded-3xl border border-border bg-gradient-to-br from-primary/10 via-card to-amber-100/60 p-10 text-center shadow-sm"
                >
                    <SchoolLogo class="size-24" />
                    <p class="text-lg font-bold">
                        Galeri sekolah sedang disiapkan
                    </p>
                    <p class="max-w-sm text-sm text-muted-foreground">
                        Foto-foto kegiatan terbaik akan segera hadir di sini.
                        Nantikan dokumentasi terbaru dari
                        {{ school.short_name }}.
                    </p>
                </div>

                <div
                    class="absolute -bottom-5 left-4 hidden items-center gap-3 rounded-2xl border border-border bg-card px-4 py-3 shadow-xl sm:flex"
                >
                    <span
                        class="inline-flex size-9 items-center justify-center rounded-full bg-amber-100 text-amber-700"
                    >
                        <Camera class="size-4" />
                    </span>
                    <div>
                        <p class="text-xs font-semibold">Dokumentasi terbaru</p>
                        <p class="text-[11px] text-muted-foreground">
                            {{ stats.photos }} foto &middot;
                            {{ stats.albums }} album
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Foto unggulan -->
    <section
        class="mx-auto w-full max-w-7xl px-4 py-14 sm:px-6 lg:px-8 lg:py-20"
    >
        <SectionHeading
            eyebrow="Momen pilihan"
            title="Foto unggulan dari kegiatan sekolah"
            description="Potret terbaik dari berbagai kegiatan yang memperlihatkan semangat dan kebersamaan warga sekolah."
            link-label="Lihat semua foto"
            :link-href="gallery.index()"
        />

        <div
            v-if="featuredPhotos.length"
            class="mt-8 grid grid-cols-2 gap-3 sm:grid-cols-3 sm:gap-4 lg:grid-cols-6"
        >
            <PhotoCard
                v-for="photo in featuredPhotos"
                :key="photo.id"
                :photo="photo"
            />
        </div>
        <div
            v-else
            class="mt-8 rounded-2xl border border-dashed border-border py-16 text-center text-sm text-muted-foreground"
        >
            Belum ada foto. Tandai foto sebagai unggulan dari panel admin.
        </div>
    </section>

    <!-- Album terbaru -->
    <section class="bg-muted/40">
        <div
            class="mx-auto w-full max-w-7xl px-4 py-14 sm:px-6 lg:px-8 lg:py-20"
        >
            <SectionHeading
                eyebrow="Album kegiatan"
                title="Cerita lengkap dalam setiap album"
                description="Setiap album merangkum satu kegiatan: dari upacara bendera, class meeting, hingga wisuda."
                link-label="Semua album"
                :link-href="albums.index()"
            />

            <div
                v-if="latestAlbums.length"
                class="mt-8 grid gap-4 sm:grid-cols-2 sm:gap-5 lg:grid-cols-3"
            >
                <AlbumCard
                    v-for="album in latestAlbums"
                    :key="album.id"
                    :album="album"
                />
            </div>
            <div
                v-else
                class="mt-8 rounded-2xl border border-dashed border-border py-16 text-center text-sm text-muted-foreground"
            >
                Album belum tersedia. Tambahkan album pertama melalui panel
                admin.
            </div>
        </div>
    </section>

    <!-- Video -->
    <section
        class="mx-auto w-full max-w-7xl px-4 py-14 sm:px-6 lg:px-8 lg:py-20"
    >
        <SectionHeading
            eyebrow="Galeri video"
            title="Tonton keseruan kegiatannya"
            description="Video dokumentasi dan profil kegiatan sekolah, langsung dari kanal YouTube resmi."
            link-label="Semua video"
            :link-href="videos.index()"
        />

        <div v-if="latestVideos.length" class="mt-8 grid gap-4 md:grid-cols-3">
            <Link
                v-for="video in latestVideos"
                :key="video.id"
                :href="videos.index()"
                class="group overflow-hidden rounded-2xl border border-border/70 bg-card shadow-sm transition-all hover:-translate-y-1 hover:shadow-lg"
            >
                <div class="relative aspect-video overflow-hidden bg-slate-900">
                    <img
                        :src="video.thumbnail_url"
                        :alt="`Video: ${video.title}`"
                        loading="lazy"
                        decoding="async"
                        class="h-full w-full object-cover opacity-90 transition-transform duration-500 group-hover:scale-105"
                    />
                    <span
                        class="absolute inset-0 flex items-center justify-center"
                    >
                        <span
                            class="inline-flex size-12 items-center justify-center rounded-full bg-white/90 text-primary shadow-lg transition-transform group-hover:scale-110"
                        >
                            <Play class="ml-0.5 size-5 fill-current" />
                        </span>
                    </span>
                </div>
                <div class="p-4">
                    <h3 class="line-clamp-2 font-semibold tracking-tight">
                        {{ video.title }}
                    </h3>
                    <p
                        class="mt-1.5 flex items-center gap-1.5 text-xs text-muted-foreground"
                    >
                        <Calendar class="size-3.5" />
                        {{ formatDate(video.published_at) }}
                    </p>
                </div>
            </Link>
        </div>
        <div
            v-else
            class="mt-8 rounded-2xl border border-dashed border-border py-16 text-center text-sm text-muted-foreground"
        >
            Belum ada video yang ditambahkan.
        </div>
    </section>

    <!-- CTA -->
    <section class="mx-auto w-full max-w-7xl px-4 pb-16 sm:px-6 lg:px-8">
        <div
            class="relative overflow-hidden rounded-3xl bg-primary px-6 py-12 text-primary-foreground sm:px-10 lg:px-14"
        >
            <div
                class="pointer-events-none absolute -top-16 -right-10 size-56 rounded-full bg-white/10 blur-2xl"
            />
            <div
                class="relative grid gap-6 lg:grid-cols-[1.4fr_1fr] lg:items-center"
            >
                <div>
                    <p
                        class="text-xs font-semibold tracking-[0.18em] text-amber-300 uppercase"
                    >
                        Tentang {{ school.short_name }}
                    </p>
                    <h2
                        class="mt-3 text-2xl font-bold tracking-tight text-balance sm:text-3xl"
                    >
                        Ingin tahu lebih banyak tentang sekolah kami?
                    </h2>
                    <p
                        class="mt-3 max-w-xl text-sm leading-relaxed text-primary-foreground/80"
                    >
                        Kenali profil, visi, dan fasilitas sekolah, atau hubungi
                        kami untuk informasi penerimaan siswa dan kerja sama.
                    </p>
                </div>
                <div class="flex flex-wrap gap-3 lg:justify-end">
                    <Link
                        :href="about()"
                        class="inline-flex items-center gap-2 rounded-full bg-white px-5 py-2.5 text-sm font-semibold text-primary transition-transform hover:-translate-y-0.5"
                    >
                        Profil Sekolah
                    </Link>
                    <Link
                        :href="contact()"
                        class="inline-flex items-center gap-2 rounded-full border border-white/30 px-5 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-white/10"
                    >
                        Hubungi Kami
                    </Link>
                </div>
            </div>
            <p class="relative mt-8 text-[11px] text-primary-foreground/50">
                &copy; {{ year }} {{ school.name }}
            </p>
        </div>
    </section>
</template>
