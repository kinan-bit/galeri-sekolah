<script setup lang="ts">
import type { SchoolSocials } from '@/types';

withDefaults(
    defineProps<{
        socials: SchoolSocials;
        variant?: 'default' | 'light';
        class?: string;
    }>(),
    { variant: 'default' },
);
</script>

<template>
    <div :class="['flex items-center gap-2', $props.class]">
        <a
            v-if="socials.instagram"
            :href="socials.instagram"
            target="_blank"
            rel="noopener noreferrer"
            class="inline-flex size-9 items-center justify-center rounded-full border transition-colors"
            :class="
                variant === 'light'
                    ? 'border-white/15 text-slate-300 hover:border-white/40 hover:text-white'
                    : 'border-border text-muted-foreground hover:border-primary hover:text-primary'
            "
            aria-label="Instagram sekolah"
        >
            <svg
                viewBox="0 0 24 24"
                class="size-4"
                fill="none"
                stroke="currentColor"
                stroke-width="1.8"
            >
                <rect x="3" y="3" width="18" height="18" rx="5" />
                <circle cx="12" cy="12" r="4" />
                <circle
                    cx="17.5"
                    cy="6.5"
                    r="0.8"
                    fill="currentColor"
                    stroke="none"
                />
            </svg>
        </a>
        <a
            v-if="socials.facebook"
            :href="socials.facebook"
            target="_blank"
            rel="noopener noreferrer"
            class="inline-flex size-9 items-center justify-center rounded-full border transition-colors"
            :class="
                variant === 'light'
                    ? 'border-white/15 text-slate-300 hover:border-white/40 hover:text-white'
                    : 'border-border text-muted-foreground hover:border-primary hover:text-primary'
            "
            aria-label="Facebook sekolah"
        >
            <svg viewBox="0 0 24 24" class="size-4" fill="currentColor">
                <path
                    d="M13.5 22v-8h2.7l.4-3.1h-3.1V8.9c0-.9.25-1.5 1.55-1.5h1.65V4.65c-.3-.04-1.3-.13-2.45-.13-2.4 0-4.05 1.46-4.05 4.15v2.23H7.5V14h2.7v8h3.3Z"
                />
            </svg>
        </a>
        <a
            v-if="socials.youtube"
            :href="socials.youtube"
            target="_blank"
            rel="noopener noreferrer"
            class="inline-flex size-9 items-center justify-center rounded-full border transition-colors"
            :class="
                variant === 'light'
                    ? 'border-white/15 text-slate-300 hover:border-white/40 hover:text-white'
                    : 'border-border text-muted-foreground hover:border-primary hover:text-primary'
            "
            aria-label="YouTube sekolah"
        >
            <svg viewBox="0 0 24 24" class="size-4" fill="currentColor">
                <path
                    d="M21.6 7.2a2.8 2.8 0 0 0-1.97-1.97C17.9 4.75 12 4.75 12 4.75s-5.9 0-7.63.48A2.8 2.8 0 0 0 2.4 7.2C1.92 8.93 1.92 12 1.92 12s0 3.07.48 4.8a2.8 2.8 0 0 0 1.97 1.97c1.73.48 7.63.48 7.63.48s5.9 0 7.63-.48a2.8 2.8 0 0 0 1.97-1.97c.48-1.73.48-4.8.48-4.8s0-3.07-.48-4.8ZM10.05 15.3V8.7L15.75 12l-5.7 3.3Z"
                />
            </svg>
        </a>
    </div>
</template>
