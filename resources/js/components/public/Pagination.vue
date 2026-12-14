<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { ChevronLeft, ChevronRight } from '@lucide/vue';
import type { Paginator } from '@/types';

defineProps<{
    paginator: Paginator<unknown>;
}>();
</script>

<template>
    <nav
        v-if="paginator.last_page > 1"
        class="mt-10 flex flex-col items-center justify-between gap-4 border-t border-border pt-6 sm:flex-row"
        aria-label="Navigasi halaman"
    >
        <p class="text-sm text-muted-foreground">
            Menampilkan
            <span class="font-medium text-foreground">{{
                paginator.from ?? 0
            }}</span>
            &ndash;
            <span class="font-medium text-foreground">{{
                paginator.to ?? 0
            }}</span>
            dari
            <span class="font-medium text-foreground">{{
                paginator.total
            }}</span>
            data
        </p>

        <div class="flex flex-wrap items-center justify-center gap-1">
            <template v-for="(link, index) in paginator.links" :key="index">
                <Link
                    v-if="link.url"
                    :href="link.url"
                    preserve-scroll
                    class="inline-flex h-9 min-w-9 items-center justify-center rounded-lg border px-3 text-sm font-medium transition-colors"
                    :class="
                        link.active
                            ? 'border-primary bg-primary text-primary-foreground'
                            : 'border-border hover:bg-muted'
                    "
                    :aria-current="link.active ? 'page' : undefined"
                >
                    <ChevronLeft
                        v-if="link.label.includes('Previous')"
                        class="size-4"
                    />
                    <ChevronRight
                        v-else-if="link.label.includes('Next')"
                        class="size-4"
                    />
                    <span v-else v-html="link.label" />
                </Link>
                <span
                    v-else
                    class="inline-flex h-9 min-w-9 items-center justify-center rounded-lg border border-border/50 px-3 text-sm text-muted-foreground/50"
                >
                    <ChevronLeft
                        v-if="link.label.includes('Previous')"
                        class="size-4"
                    />
                    <ChevronRight
                        v-else-if="link.label.includes('Next')"
                        class="size-4"
                    />
                    <span v-else v-html="link.label" />
                </span>
            </template>
        </div>
    </nav>
</template>
