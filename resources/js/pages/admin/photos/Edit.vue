<script setup lang="ts">
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import { ArrowLeft, Trash2 } from '@lucide/vue';
import InputError from '@/components/InputError.vue';
import PageHeader from '@/components/admin/PageHeader.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import albums from '@/routes/admin/albums';
import photos from '@/routes/admin/photos';
import type { Photo } from '@/types';

const props = defineProps<{
    photo: Photo;
}>();

const form = useForm({
    title: props.photo.title ?? '',
    caption: props.photo.caption ?? '',
    alt_text: props.photo.alt_text ?? '',
    is_featured: props.photo.is_featured,
});

function submit(): void {
    form.patch(photos.update.url(props.photo.id), { preserveScroll: true });
}

function destroy(): void {
    if (!window.confirm('Hapus foto ini secara permanen?')) {
        return;
    }

    router.delete(photos.destroy.url(props.photo.id));
}

function formatBytes(bytes: number): string {
    return `${(bytes / 1024).toFixed(0)} KB`;
}
</script>

<template>
    <Head title="Edit Foto" />

    <PageHeader
        title="Edit Foto"
        description="Perbarui informasi foto untuk tampilan galeri dan SEO."
    >
        <template #actions>
            <Link
                v-if="photo.album"
                :href="albums.edit(photo.album.slug)"
                class="inline-flex items-center gap-1.5 rounded-lg border border-border px-3 py-2 text-sm font-medium hover:bg-muted"
            >
                <ArrowLeft class="size-4" />
                Kembali ke album
            </Link>
            <Link
                :href="photos.index()"
                class="inline-flex items-center gap-1.5 rounded-lg border border-border px-3 py-2 text-sm font-medium hover:bg-muted"
            >
                Semua foto
            </Link>
        </template>
    </PageHeader>

    <div class="grid gap-6 lg:grid-cols-[1fr_1.1fr]">
        <div
            class="overflow-hidden rounded-2xl border border-border bg-card shadow-sm"
        >
            <img
                :src="photo.url"
                :alt="photo.alt_text || photo.title || 'Foto'"
                class="max-h-[520px] w-full bg-slate-950 object-contain"
            />
            <div class="p-4 text-xs text-muted-foreground">
                <p>
                    {{ photo.width }} &times; {{ photo.height }} px &middot;
                    {{ formatBytes(photo.file_size) }}
                </p>
                <p class="mt-1">Album: {{ photo.album?.title ?? '-' }}</p>
                <p v-if="photo.album?.category" class="mt-0.5">
                    Kategori: {{ photo.album.category.name }}
                </p>
            </div>
        </div>

        <form
            class="space-y-5 rounded-2xl border border-border bg-card p-5 shadow-sm sm:p-6"
            @submit.prevent="submit"
        >
            <div class="grid gap-2">
                <Label for="title">Judul foto</Label>
                <Input
                    id="title"
                    v-model="form.title"
                    type="text"
                    maxlength="150"
                    placeholder="Contoh: Pengibaran bendera oleh petugas"
                />
                <InputError :message="form.errors.title" />
            </div>

            <div class="grid gap-2">
                <Label for="caption">Deskripsi / caption</Label>
                <textarea
                    id="caption"
                    v-model="form.caption"
                    rows="4"
                    maxlength="1000"
                    placeholder="Deskripsi singkat momen pada foto..."
                    class="min-h-24 w-full rounded-md border border-input bg-background px-3 py-2 text-sm outline-none focus-visible:border-ring focus-visible:ring-2 focus-visible:ring-ring/30"
                />
                <InputError :message="form.errors.caption" />
            </div>

            <div class="grid gap-2">
                <Label for="alt_text">Teks alternatif (alt)</Label>
                <Input
                    id="alt_text"
                    v-model="form.alt_text"
                    type="text"
                    maxlength="255"
                    placeholder="Deskripsi gambar untuk pembaca layar dan SEO"
                />
                <p class="text-xs text-muted-foreground">
                    Kosongkan untuk memakai judul atau nama album secara
                    otomatis.
                </p>
                <InputError :message="form.errors.alt_text" />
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
                    <span class="block text-sm font-medium">Foto unggulan</span>
                    <span class="block text-xs text-muted-foreground">
                        Foto unggulan diprioritaskan tampil di beranda.
                    </span>
                </span>
            </label>

            <div class="flex flex-wrap items-center justify-between gap-2 pt-1">
                <Button type="submit" :disabled="form.processing">
                    <Spinner v-if="form.processing" />
                    Simpan Perubahan
                </Button>
                <button
                    type="button"
                    class="inline-flex items-center gap-1.5 rounded-lg border border-red-200 px-3 py-2 text-sm font-medium text-red-600 hover:bg-red-50"
                    @click="destroy"
                >
                    <Trash2 class="size-4" />
                    Hapus Foto
                </button>
            </div>
        </form>
    </div>
</template>
