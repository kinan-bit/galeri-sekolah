<script setup lang="ts">
import { Link, type InertiaLinkProps } from '@inertiajs/vue3';
import { ArrowRight } from '@lucide/vue';

withDefaults(
    defineProps<{
        eyebrow?: string;
        title: string;
        description?: string;
        linkLabel?: string;
        linkHref?: InertiaLinkProps['href'];
        align?: 'left' | 'center';
    }>(),
    { align: 'left' },
);
</script>

<template>
    <div
        class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between"
        :class="
            align === 'center' && 'sm:flex-col sm:items-center sm:text-center'
        "
    >
        <div class="max-w-2xl">
            <p
                v-if="eyebrow"
                class="mb-2 text-xs font-semibold tracking-[0.18em] text-primary uppercase"
            >
                {{ eyebrow }}
            </p>
            <h2
                class="text-2xl font-bold tracking-tight text-balance sm:text-3xl"
            >
                {{ title }}
            </h2>
            <p
                v-if="description"
                class="mt-3 text-sm leading-relaxed text-muted-foreground sm:text-base"
            >
                {{ description }}
            </p>
        </div>
        <Link
            v-if="linkHref && linkLabel"
            :href="linkHref"
            class="group inline-flex shrink-0 items-center gap-1.5 text-sm font-semibold text-primary"
        >
            {{ linkLabel }}
            <ArrowRight
                class="size-4 transition-transform group-hover:translate-x-1"
            />
        </Link>
    </div>
</template>
