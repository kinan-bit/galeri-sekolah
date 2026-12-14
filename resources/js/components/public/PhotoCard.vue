<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { Star } from '@lucide/vue';
import { computed } from 'vue';
import { show as albumShow } from '@/routes/albums';
import type { Photo } from '@/types';

const props = defineProps<{
    photo: Photo;
}>();

const href = computed(() =>
    props.photo.album ? albumShow(props.photo.album.slug) : '/galeri',
);
const label = computed(
    () => props.photo.title || props.photo.album?.title || 'Foto kegiatan',
);
</script>

<template>
    <Link
        :href="href"
        class="group relative block overflow-hidden rounded-2xl bg-muted focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 focus-visible:outline-none"
        :aria-label="`Lihat ${label}`"
    >
        <img
            :src="photo.thumb_url"
            :alt="photo.alt_text || label"
            loading="lazy"
            decoding="async"
            :width="photo.width"
            :height="photo.height"
            class="aspect-square h-full w-full object-cover transition-transform duration-500 ease-out group-hover:scale-105"
        />
        <div
            class="pointer-events-none absolute inset-0 bg-gradient-to-t from-black/75 via-black/10 to-transparent opacity-80 transition-opacity duration-300 group-hover:opacity-100"
        />
        <span
            v-if="photo.album?.category"
            class="absolute top-3 left-3 rounded-full bg-white/90 px-2.5 py-1 text-[11px] font-semibold text-slate-800 shadow-sm backdrop-blur"
        >
            {{ photo.album.category.name }}
        </span>
        <span
            v-if="photo.is_featured"
            class="absolute top-3 right-3 inline-flex size-7 items-center justify-center rounded-full bg-amber-400 text-slate-900 shadow-sm"
            title="Foto unggulan"
        >
            <Star class="size-3.5 fill-current" />
        </span>
        <div class="absolute inset-x-0 bottom-0 p-3.5">
            <p
                class="line-clamp-2 text-sm font-semibold text-white drop-shadow"
            >
                {{ label }}
            </p>
            <p
                v-if="photo.album?.event_date"
                class="mt-1 text-[11px] text-white/70"
            >
                {{ photo.album.title }}
            </p>
        </div>
    </Link>
</template>
