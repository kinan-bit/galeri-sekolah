<script setup lang="ts">
withDefaults(
    defineProps<{
        class?: string;
    }>(),
    {},
);
</script>

<template>
    <img
        src="/images/logo-smk-ti-dwiguna-512.png"
        alt="Logo SMK TI Dwiguna"
        width="512"
        height="512"
        decoding="async"
        draggable="false"
        class="object-contain"
        :class="class"
    />
</template>
