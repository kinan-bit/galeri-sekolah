<script setup lang="ts">
import { router, useForm } from '@inertiajs/vue3';
import {
    ChevronLeft,
    ChevronRight,
    Download,
    Heart,
    MessageCircle,
    Send,
    X,
} from '@lucide/vue';
import { computed, onBeforeUnmount, onMounted, ref, useTemplateRef } from 'vue';
import type { Photo, PhotoComment } from '@/types';

const props = defineProps<{
    photos: Photo[];
    startIndex: number;
}>();

const emit = defineEmits<{
    close: [];
}>();

const index = ref(props.startIndex);
const closeButton = useTemplateRef<HTMLButtonElement>('closeButton');
// Panel komentar langsung terbuka agar pengunjung tahu bisa berkomentar.
const showComments = ref(true);

const current = computed<Photo | undefined>(() => props.photos[index.value]);
const label = computed(
    () => current.value?.title || current.value?.caption || 'Foto kegiatan',
);
const comments = computed<PhotoComment[]>(() => current.value?.comments ?? []);
const liked = computed(() => current.value?.liked === true);

const form = useForm({
    name: '',
    body: '',
});

function previous(): void {
    index.value = (index.value - 1 + props.photos.length) % props.photos.length;
}

function next(): void {
    index.value = (index.value + 1) % props.photos.length;
}

function toggleLike(): void {
    if (!current.value) {
        return;
    }

    router.post(
        `/foto/${current.value.id}/like`,
        {},
        { preserveScroll: true, preserveState: true },
    );
}

function submitComment(): void {
    if (!current.value) {
        return;
    }

    form.post(`/foto/${current.value.id}/komentar`, {
        preserveScroll: true,
        preserveState: true,
        onSuccess: () => form.reset('body'),
    });
}

function formatDate(value: string): string {
    return new Intl.DateTimeFormat('id-ID', {
        dateStyle: 'medium',
        timeStyle: 'short',
    }).format(new Date(value));
}

function onKeydown(event: KeyboardEvent): void {
    const target = event.target as HTMLElement | null;
    const typing =
        target?.tagName === 'INPUT' || target?.tagName === 'TEXTAREA';

    if (event.key === 'Escape') {
        emit('close');
    } else if (typing) {
        return;
    } else if (event.key === 'ArrowLeft') {
        previous();
    } else if (event.key === 'ArrowRight') {
        next();
    }
}

onMounted(() => {
    document.addEventListener('keydown', onKeydown);
    document.body.style.overflow = 'hidden';
    closeButton.value?.focus();
});

onBeforeUnmount(() => {
    document.removeEventListener('keydown', onKeydown);
    document.body.style.overflow = '';
});
</script>

<template>
    <Teleport to="body">
        <div
            class="animate-fade-in fixed inset-0 z-[100] flex flex-col bg-black/95 text-white"
            role="dialog"
            aria-modal="true"
            :aria-label="`Pratinjau foto: ${label}`"
            @click.self="emit('close')"
        >
            <div
                class="flex items-center justify-between gap-4 px-4 py-3 sm:px-6"
            >
                <p class="text-xs text-white/60">
                    {{ index + 1 }} / {{ photos.length }}
                </p>
                <div class="flex items-center gap-2">
                    <a
                        v-if="current"
                        :href="current.download_url"
                        :download="`foto-${current.id}.webp`"
                        class="inline-flex h-10 items-center gap-2 rounded-full border border-white/20 px-4 text-sm transition-colors hover:bg-white/10"
                    >
                        <Download class="size-4" />
                        <span class="hidden sm:inline">Unduh</span>
                    </a>
                    <button
                        ref="closeButton"
                        type="button"
                        class="inline-flex size-10 items-center justify-center rounded-full border border-white/20 transition-colors hover:bg-white/10"
                        aria-label="Tutup pratinjau"
                        @click="emit('close')"
                    >
                        <X class="size-5" />
                    </button>
                </div>
            </div>

            <div
                class="flex min-h-0 flex-1 justify-center overflow-y-auto px-12 pt-2 pb-6 sm:px-20 sm:pt-4"
            >
                <figure
                    class="flex h-full w-full max-w-3xl flex-col items-center justify-center"
                >
                    <img
                        v-if="current"
                        :src="current.url"
                        :alt="current.alt_text || label"
                        class="min-h-32 max-w-full flex-1 rounded-lg object-contain shadow-2xl"
                        :class="
                            showComments
                                ? 'max-h-[38vh] sm:max-h-[44vh]'
                                : 'max-h-[62vh] sm:max-h-[72vh]'
                        "
                    />
                    <figcaption class="mt-4 max-w-2xl shrink-0 px-4 text-center">
                        <p class="text-sm font-medium sm:text-base">
                            {{ label }}
                        </p>
                        <p
                            v-if="current?.caption"
                            class="mt-1 text-xs leading-relaxed text-white/60 sm:text-sm"
                        >
                            {{ current.caption }}
                        </p>
                        <p
                            v-if="current?.album"
                            class="mt-2 text-[11px] tracking-wide text-amber-300/90 uppercase"
                        >
                            {{ current.album.title }}
                        </p>

                        <div
                            v-if="current"
                            class="mt-3 flex items-center justify-center gap-2"
                        >
                            <button
                                type="button"
                                class="inline-flex items-center gap-1.5 rounded-full border px-3.5 py-1.5 text-sm transition-colors"
                                :class="
                                    liked
                                        ? 'border-rose-400/60 bg-rose-500/20 text-rose-300'
                                        : 'border-white/20 text-white/80 hover:bg-white/10'
                                "
                                :aria-pressed="liked"
                                :aria-label="
                                    liked ? 'Batalkan like foto' : 'Sukai foto'
                                "
                                @click="toggleLike"
                            >
                                <Heart
                                    class="size-4"
                                    :class="liked ? 'fill-current' : ''"
                                />
                                {{ current.likes_count ?? 0 }}
                            </button>
                            <button
                                type="button"
                                class="inline-flex items-center gap-1.5 rounded-full border px-3.5 py-1.5 text-sm transition-colors"
                                :class="
                                    showComments
                                        ? 'border-white/60 bg-white/15'
                                        : 'border-white/20 text-white/80 hover:bg-white/10'
                                "
                                :aria-expanded="showComments"
                                @click="showComments = !showComments"
                            >
                                <MessageCircle class="size-4" />
                                {{ current.comments_count ?? 0 }}
                            </button>
                        </div>
                    </figcaption>

                    <!-- Panel komentar tamu -->
                    <div
                        v-if="current && showComments"
                        class="mt-3 w-full max-w-md shrink-0 rounded-xl border border-white/15 bg-white/10 p-3 text-left backdrop-blur"
                    >
                        <div
                            class="max-h-40 space-y-3 overflow-y-auto pr-1"
                            aria-live="polite"
                        >
                            <p
                                v-if="comments.length === 0"
                                class="py-2 text-center text-xs text-white/60"
                            >
                                Belum ada komentar. Jadilah yang pertama!
                            </p>
                            <div
                                v-for="comment in comments"
                                :key="comment.id"
                                class="rounded-lg bg-black/25 px-3 py-2"
                            >
                                <div
                                    class="flex items-baseline justify-between gap-2"
                                >
                                    <p class="text-xs font-semibold text-white">
                                        {{ comment.name }}
                                    </p>
                                    <time
                                        class="text-[10px] text-white/50"
                                        :datetime="comment.created_at"
                                    >
                                        {{ formatDate(comment.created_at) }}
                                    </time>
                                </div>
                                <p
                                    class="mt-1 text-xs leading-relaxed whitespace-pre-line text-white/80"
                                >
                                    {{ comment.body }}
                                </p>
                            </div>
                        </div>

                        <form
                            class="mt-3 space-y-2 border-t border-white/10 pt-3"
                            @submit.prevent="submitComment"
                        >
                            <input
                                v-model="form.name"
                                type="text"
                                name="name"
                                maxlength="80"
                                placeholder="Nama Anda"
                                class="w-full rounded-lg border border-white/20 bg-black/30 px-3 py-2 text-sm text-white placeholder:text-white/40 focus:border-white/50 focus:outline-none"
                            />
                            <p
                                v-if="form.errors.name"
                                class="text-[11px] text-rose-300"
                            >
                                {{ form.errors.name }}
                            </p>
                            <textarea
                                v-model="form.body"
                                name="body"
                                rows="2"
                                maxlength="1000"
                                placeholder="Tulis komentar..."
                                class="w-full resize-none rounded-lg border border-white/20 bg-black/30 px-3 py-2 text-sm text-white placeholder:text-white/40 focus:border-white/50 focus:outline-none"
                            />
                            <p
                                v-if="form.errors.body"
                                class="text-[11px] text-rose-300"
                            >
                                {{ form.errors.body }}
                            </p>
                            <button
                                type="submit"
                                :disabled="form.processing"
                                class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-white px-3 py-2 text-sm font-semibold text-slate-900 transition-opacity hover:opacity-90 disabled:opacity-60"
                            >
                                <Send class="size-4" />
                                {{ form.processing ? 'Mengirim...' : 'Kirim komentar' }}
                            </button>
                            <p class="text-center text-[10px] text-white/40">
                                Komentar bisa dikirim tanpa login.
                            </p>
                        </form>
                    </div>
                </figure>
            </div>

            <button
                type="button"
                class="absolute top-1/2 left-2 z-20 inline-flex size-11 -translate-y-1/2 items-center justify-center rounded-full bg-black/50 transition-colors hover:bg-white/15 sm:left-4"
                aria-label="Foto sebelumnya"
                @click="previous"
            >
                <ChevronLeft class="size-6" />
            </button>

            <button
                type="button"
                class="absolute top-1/2 right-2 z-20 inline-flex size-11 -translate-y-1/2 items-center justify-center rounded-full bg-black/50 transition-colors hover:bg-white/15 sm:right-4"
                aria-label="Foto berikutnya"
                @click="next"
            >
                <ChevronRight class="size-6" />
            </button>
        </div>
    </Teleport>
</template>
