<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ArrowLeft } from '@lucide/vue';
import PageHeader from '@/components/admin/PageHeader.vue';
import VideoForm from '@/components/admin/VideoForm.vue';
import videos from '@/routes/admin/videos';
</script>

<template>
    <Head title="Tambah Video" />

    <PageHeader
        title="Tambah Video"
        description="Tempelkan tautan YouTube, lalu lengkapi judul dan deskripsi."
    >
        <template #actions>
            <Link
                :href="videos.index()"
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
        <VideoForm />
    </div>
</template>
