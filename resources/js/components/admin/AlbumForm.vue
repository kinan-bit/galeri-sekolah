<script setup lang="ts">
import { Link, useForm } from '@inertiajs/vue3';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import albums from '@/routes/admin/albums';
import type { Album, Category } from '@/types';

const props = defineProps<{
    album?: Album;
    categories: Category[];
}>();

const form = useForm({
    title: props.album?.title ?? '',
    category_id: props.album?.category_id ?? null,
    description: props.album?.description ?? '',
    event_date:
        props.album?.event_date?.slice(0, 10) ??
        new Date().toISOString().slice(0, 10),
    is_featured: props.album?.is_featured ?? false,
});

function submit(): void {
    if (props.album) {
        form.patch(albums.update.url(props.album.slug), {
            preserveScroll: true,
        });
        return;
    }

    form.post(albums.store.url());
}
</script>

<template>
    <form class="space-y-5" @submit.prevent="submit">
        <div class="grid gap-2">
            <Label for="title"
                >Judul album <span class="text-red-500">*</span></Label
            >
            <Input
                id="title"
                v-model="form.title"
                type="text"
                maxlength="150"
                placeholder="Contoh: Upacara Bendera HUT RI ke-80"
                required
            />
            <InputError :message="form.errors.title" />
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div class="grid gap-2">
                <Label for="category_id">Kategori</Label>
                <select
                    id="category_id"
                    v-model="form.category_id"
                    class="h-9 rounded-md border border-input bg-background px-3 text-sm outline-none focus-visible:border-ring focus-visible:ring-2 focus-visible:ring-ring/30"
                >
                    <option :value="null">Tanpa kategori</option>
                    <option
                        v-for="category in categories"
                        :key="category.id"
                        :value="category.id"
                    >
                        {{ category.name }}
                    </option>
                </select>
                <InputError :message="form.errors.category_id" />
            </div>

            <div class="grid gap-2">
                <Label for="event_date"
                    >Tanggal kegiatan <span class="text-red-500">*</span></Label
                >
                <Input
                    id="event_date"
                    v-model="form.event_date"
                    type="date"
                    required
                />
                <InputError :message="form.errors.event_date" />
            </div>
        </div>

        <div class="grid gap-2">
            <Label for="description">Deskripsi</Label>
            <textarea
                id="description"
                v-model="form.description"
                rows="5"
                maxlength="2000"
                placeholder="Ceritakan singkat tentang kegiatan ini..."
                class="min-h-28 w-full rounded-md border border-input bg-background px-3 py-2 text-sm outline-none focus-visible:border-ring focus-visible:ring-2 focus-visible:ring-ring/30"
            />
            <p class="text-xs text-muted-foreground">
                {{ form.description.length }}/2000 karakter
            </p>
            <InputError :message="form.errors.description" />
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
                <span class="block text-sm font-medium"
                    >Jadikan album unggulan</span
                >
                <span class="block text-xs text-muted-foreground">
                    Album unggulan dapat ditonjolkan pada halaman publik.
                </span>
            </span>
        </label>

        <div class="flex flex-wrap items-center gap-2 pt-2">
            <Button type="submit" :disabled="form.processing">
                <Spinner v-if="form.processing" />
                {{ album ? 'Simpan Perubahan' : 'Buat Album & Lanjut Upload' }}
            </Button>
            <Button variant="outline" as-child>
                <Link :href="albums.index()">Batal</Link>
            </Button>
        </div>
    </form>
</template>
