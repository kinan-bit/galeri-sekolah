<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { ImagePlus, Trash2, Upload } from '@lucide/vue';
import { computed, onBeforeUnmount, ref, useTemplateRef } from 'vue';
import { store as photosStore } from '@/routes/admin/albums/photos';

const props = defineProps<{
    albumSlug: string;
}>();

const MAX_FILES = 20;
const MAX_SIZE = 5 * 1024 * 1024;
const ACCEPTED = ['image/jpeg', 'image/png', 'image/webp'];

const input = useTemplateRef<HTMLInputElement>('fileInput');
const files = ref<File[]>([]);
const previews = ref<string[]>([]);
const dragging = ref(false);
const localError = ref('');

const form = useForm<{ photos: File[] }>({ photos: [] });

const errorMessage = computed(() => {
    const first = Object.values(form.errors)[0];

    return localError.value || first || '';
});

const progress = computed(() => Math.round(form.progress?.percentage ?? 0));

function syncForm(): void {
    form.photos = files.value;
}

function addFiles(list: FileList | null): void {
    localError.value = '';

    if (!list) {
        return;
    }

    const incoming = Array.from(list);
    const rejected: string[] = [];

    for (const file of incoming) {
        if (!ACCEPTED.includes(file.type)) {
            rejected.push(`${file.name} (format tidak didukung)`);
            continue;
        }

        if (file.size > MAX_SIZE) {
            rejected.push(`${file.name} (lebih dari 5 MB)`);
            continue;
        }

        if (files.value.length >= MAX_FILES) {
            rejected.push(`${file.name} (maksimal 20 foto)`);
            continue;
        }

        files.value = [...files.value, file];
        previews.value = [...previews.value, URL.createObjectURL(file)];
    }

    if (rejected.length) {
        localError.value = `Sebagian file dilewati: ${rejected.join(', ')}`;
    }

    syncForm();

    if (input.value) {
        input.value.value = '';
    }
}

function onDrop(event: DragEvent): void {
    dragging.value = false;
    addFiles(event.dataTransfer?.files ?? null);
}

function removeFile(index: number): void {
    URL.revokeObjectURL(previews.value[index]);
    files.value = files.value.filter((_, i) => i !== index);
    previews.value = previews.value.filter((_, i) => i !== index);
    syncForm();
}

function clearFiles(): void {
    previews.value.forEach((url) => URL.revokeObjectURL(url));
    files.value = [];
    previews.value = [];
    form.reset();
    form.clearErrors();
    localError.value = '';
}

function upload(): void {
    if (files.value.length === 0) {
        localError.value = 'Pilih minimal satu foto terlebih dahulu.';

        return;
    }

    syncForm();

    form.post(photosStore.url(props.albumSlug), {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: () => clearFiles(),
    });
}

function formatSize(bytes: number): string {
    return `${(bytes / 1024 / 1024).toFixed(1)} MB`;
}

onBeforeUnmount(() => {
    previews.value.forEach((url) => URL.revokeObjectURL(url));
});
</script>

<template>
    <div class="space-y-4">
        <div
            class="relative flex cursor-pointer flex-col items-center justify-center rounded-2xl border-2 border-dashed p-6 text-center transition-colors sm:p-8"
            :class="
                dragging
                    ? 'border-primary bg-primary/5'
                    : 'border-border bg-muted/20 hover:border-primary/50'
            "
            role="button"
            tabindex="0"
            aria-label="Pilih atau tarik foto untuk diunggah"
            @click="input?.click()"
            @keydown.enter.prevent="input?.click()"
            @keydown.space.prevent="input?.click()"
            @dragover.prevent="dragging = true"
            @dragleave.prevent="dragging = false"
            @drop.prevent="onDrop"
        >
            <span
                class="inline-flex size-12 items-center justify-center rounded-2xl bg-primary/10 text-primary"
            >
                <ImagePlus class="size-6" />
            </span>
            <p class="mt-3 text-sm font-semibold">
                Tarik & lepas foto di sini, atau klik untuk memilih
            </p>
            <p class="mt-1 text-xs text-muted-foreground">
                JPG, PNG, atau WebP &middot; maksimal 5 MB per foto &middot;
                hingga 20 foto
            </p>
            <p class="mt-1 text-[11px] text-muted-foreground">
                Foto otomatis dikompres dan dibuatkan thumbnail.
            </p>
            <input
                ref="fileInput"
                type="file"
                class="sr-only"
                accept="image/jpeg,image/png,image/webp"
                multiple
                @change="addFiles(($event.target as HTMLInputElement).files)"
            />
        </div>

        <p
            v-if="errorMessage"
            class="rounded-lg bg-red-50 px-3 py-2 text-sm text-red-700"
        >
            {{ errorMessage }}
        </p>

        <div v-if="files.length" class="space-y-3">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium">
                    {{ files.length }} foto siap diunggah
                </p>
                <button
                    type="button"
                    class="text-xs font-medium text-red-600 hover:underline"
                    @click="clearFiles"
                >
                    Bersihkan
                </button>
            </div>

            <div class="grid grid-cols-3 gap-2 sm:grid-cols-4 md:grid-cols-6">
                <div
                    v-for="(preview, index) in previews"
                    :key="preview"
                    class="group relative overflow-hidden rounded-lg border border-border"
                >
                    <img
                        :src="preview"
                        :alt="`Pratinjau ${files[index]?.name}`"
                        class="aspect-square w-full object-cover"
                    />
                    <button
                        type="button"
                        class="absolute top-1 right-1 inline-flex size-6 items-center justify-center rounded-full bg-black/60 text-white opacity-0 transition-opacity group-hover:opacity-100"
                        :aria-label="`Hapus ${files[index]?.name}`"
                        @click="removeFile(index)"
                    >
                        <Trash2 class="size-3" />
                    </button>
                    <p
                        class="truncate bg-background/90 px-1.5 py-1 text-[10px]"
                    >
                        {{ formatSize(files[index]?.size ?? 0) }}
                    </p>
                </div>
            </div>

            <div v-if="form.progress" class="space-y-1">
                <div class="h-2 overflow-hidden rounded-full bg-muted">
                    <div
                        class="h-full rounded-full bg-primary transition-all"
                        :style="{ width: `${progress}%` }"
                    />
                </div>
                <p class="text-xs text-muted-foreground">
                    Mengunggah... {{ progress }}%
                </p>
            </div>

            <button
                type="button"
                class="inline-flex h-10 items-center gap-2 rounded-lg bg-primary px-5 text-sm font-semibold text-primary-foreground transition-colors hover:bg-primary/90 disabled:opacity-50"
                :disabled="form.processing"
                @click="upload"
            >
                <Upload class="size-4" />
                {{
                    form.processing
                        ? 'Mengunggah...'
                        : `Unggah ${files.length} Foto`
                }}
            </button>
        </div>
    </div>
</template>
