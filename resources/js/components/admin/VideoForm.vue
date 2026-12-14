<script setup lang="ts">
import { Link, useForm } from '@inertiajs/vue3';
import { Video as VideoIcon } from '@lucide/vue';
import { computed } from 'vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import videos from '@/routes/admin/videos';
import type { Video } from '@/types';

const props = defineProps<{
    video?: Video;
}>();

const form = useForm({
    title: props.video?.title ?? '',
    youtube_url: props.video?.youtube_url ?? '',
    description: props.video?.description ?? '',
    published_at:
        props.video?.published_at?.slice(0, 10) ??
        new Date().toISOString().slice(0, 10),
    is_featured: props.video?.is_featured ?? false,
});

const previewId = computed(() => {
    const match = form.youtube_url.match(
        /(?:youtube\.com\/(?:watch\?v=|embed\/|shorts\/|live\/)|youtu\.be\/)([A-Za-z0-9_-]{11})/,
    );

    return match?.[1] ?? null;
});

const previewUrl = computed(() =>
    previewId.value
        ? `https://i.ytimg.com/vi/${previewId.value}/hqdefault.jpg`
        : null,
);

function submit(): void {
    if (props.video) {
        form.patch(videos.update.url(props.video.id), { preserveScroll: true });

        return;
    }

    form.post(videos.store.url());
}
</script>

<template>
    <form class="space-y-5" @submit.prevent="submit">
        <div class="grid gap-2">
            <Label for="title"
                >Judul video <span class="text-red-500">*</span></Label
            >
            <Input
                id="title"
                v-model="form.title"
                maxlength="150"
                placeholder="Contoh: Profil Sekolah 2026"
                required
            />
            <InputError :message="form.errors.title" />
        </div>

        <div class="grid gap-2">
            <Label for="youtube_url"
                >Tautan YouTube <span class="text-red-500">*</span></Label
            >
            <Input
                id="youtube_url"
                v-model="form.youtube_url"
                maxlength="500"
                placeholder="Tempel tautan video YouTube"
                required
            />
            <p class="text-xs text-muted-foreground">
                Mendukung tautan youtube.com/watch, youtu.be, shorts, dan embed.
            </p>
            <InputError :message="form.errors.youtube_url" />
        </div>

        <div
            v-if="previewUrl"
            class="flex items-center gap-3 rounded-xl border border-border bg-muted/30 p-3"
        >
            <img
                :src="previewUrl"
                alt="Pratinjau thumbnail video"
                class="h-16 w-28 rounded-lg object-cover"
            />
            <div class="text-xs">
                <p class="flex items-center gap-1.5 font-semibold text-red-600">
                    <VideoIcon class="size-4" />
                    Pratinjau video
                </p>
                <p class="mt-1 text-muted-foreground">ID: {{ previewId }}</p>
            </div>
        </div>
        <div
            v-else-if="form.youtube_url"
            class="rounded-xl border border-amber-200 bg-amber-50 p-3 text-xs text-amber-800"
        >
            Tautan belum dikenali. Pastikan video menggunakan format URL YouTube
            yang valid.
        </div>

        <div class="grid gap-2">
            <Label for="description">Deskripsi</Label>
            <textarea
                id="description"
                v-model="form.description"
                rows="4"
                maxlength="2000"
                placeholder="Ceritakan isi video secara singkat..."
                class="min-h-24 w-full rounded-md border border-input bg-background px-3 py-2 text-sm outline-none focus-visible:border-ring focus-visible:ring-2 focus-visible:ring-ring/30"
            />
            <InputError :message="form.errors.description" />
        </div>

        <div class="grid gap-2 sm:max-w-xs">
            <Label for="published_at">Tanggal publikasi</Label>
            <Input id="published_at" v-model="form.published_at" type="date" />
            <InputError :message="form.errors.published_at" />
        </div>

        <label
            class="flex items-start gap-3 rounded-xl border border-border bg-muted/30 p-4"
        >
            <input
                v-model="form.is_featured"
                type="checkbox"
                class="mt-0.5 size-4 accent-primary"
            />
            <span>
                <span class="block text-sm font-medium">Video pilihan</span>
                <span class="block text-xs text-muted-foreground">
                    Video pilihan ditampilkan lebih dahulu di galeri video.
                </span>
            </span>
        </label>

        <div class="flex items-center gap-2 pt-2">
            <Button type="submit" :disabled="form.processing">
                <Spinner v-if="form.processing" />
                {{ video ? 'Simpan Perubahan' : 'Tambah Video' }}
            </Button>
            <Button variant="outline" as-child>
                <Link :href="videos.index()">Batal</Link>
            </Button>
        </div>
    </form>
</template>
