<script setup lang="ts">
// Renders HTML from the WordPress editor. Content is authored by site staff in
// wp-admin (a trusted source), so it is rendered as-is.
defineProps<{ html: string }>()
</script>

<template>
  <!-- eslint-disable-next-line vue/no-v-html -->
  <div class="wp-content" v-html="html" />
</template>
