<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { Calendar, Images } from '@lucide/vue';
import SchoolLogo from '@/components/public/SchoolLogo.vue';
import { show as albumShow } from '@/routes/albums';
import type { Album } from '@/types';

const props = defineProps<{
    album: Album;
}>();

const formattedDate = (date: string) =>
    new Intl.DateTimeFormat('id-ID', {
        day: 'numeric',
        month: 'long',
        year: 'numeric',
    }).format(new Date(date));

const cover = props.album.cover_photo?.thumb_url;
</script>

<template>
    <Link
        :href="albumShow(album.slug)"
        class="group flex h-full flex-col overflow-hidden rounded-2xl border border-border/70 bg-card shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-xl focus-visible:ring-2 focus-visible:ring-ring focus-visible:outline-none"
    >
        <div class="relative aspect-[4/3] overflow-hidden bg-muted">
            <img
                v-if="cover"
                :src="cover"
                :alt="
                    album.cover_photo?.alt_text || `Cover album ${album.title}`
                "
                loading="lazy"
                decoding="async"
                class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
            />
            <div
                v-else
                class="flex h-full w-full items-center justify-center bg-gradient-to-br from-primary/10 via-muted to-amber-100/60"
            >
                <SchoolLogo class="size-16 opacity-80" />
            </div>
            <span
                v-if="album.category"
                class="absolute top-3 left-3 rounded-full bg-white/90 px-2.5 py-1 text-[11px] font-semibold text-slate-800 shadow-sm backdrop-blur"
            >
                {{ album.category.name }}
            </span>
            <span
                class="absolute right-3 bottom-3 inline-flex items-center gap-1.5 rounded-full bg-black/60 px-2.5 py-1 text-[11px] font-medium text-white backdrop-blur"
            >
                <Images class="size-3.5" />
                {{ album.photos_count ?? 0 }} foto
            </span>
        </div>

        <div class="flex flex-1 flex-col gap-2 p-4 sm:p-5">
            <h3
                class="line-clamp-2 text-base font-bold tracking-tight transition-colors group-hover:text-primary sm:text-lg"
            >
                {{ album.title }}
            </h3>
            <p
                v-if="album.description"
                class="line-clamp-2 text-sm leading-relaxed text-muted-foreground"
            >
                {{ album.description }}
            </p>
            <p
                class="mt-auto flex items-center gap-1.5 pt-2 text-xs text-muted-foreground"
            >
                <Calendar class="size-3.5" />
                {{ formattedDate(album.event_date) }}
            </p>
        </div>
    </Link>
</template>
