<script setup lang="ts">
withDefaults(
    defineProps<{
        html: string;
        class?: string;
    }>(),
    {
        class: '',
    },
);
</script>

<template>
    <!-- Server-sanitized only. Never render unsanitized user HTML here. -->
    <div :class="class" v-html="html" />
</template>
