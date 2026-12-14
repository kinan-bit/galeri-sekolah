<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ArrowLeft } from '@lucide/vue';
import AlbumForm from '@/components/admin/AlbumForm.vue';
import PageHeader from '@/components/admin/PageHeader.vue';
import albums from '@/routes/admin/albums';
import type { Category } from '@/types';

defineProps<{
    categories: Category[];
}>();
</script>

<template>
    <Head title="Album Baru" />

    <PageHeader
        title="Album Baru"
        description="Buat album terlebih dahulu, lalu unggah foto kegiatan."
    >
        <template #actions>
            <Link
                :href="albums.index()"
                class="inline-flex items-center gap-1.5 rounded-lg border border-border px-3 py-2 text-sm font-medium hover:bg-muted"
            >
                <ArrowLeft class="size-4" />
                Kembali
            </Link>
        </template>
    </PageHeader>

    <div
        class="max-w-3xl rounded-2xl border border-border bg-card p-5 shadow-sm sm:p-6"
    >
        <AlbumForm :categories="categories" />
    </div>
</template>
