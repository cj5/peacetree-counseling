<script setup lang="ts">
import type { NuxtError } from '#app'
defineProps<{ error: NuxtError }>()
</script>

<template>
  <NuxtLayout>
    <section class="container prose error-page">
      <h1 class="section-title">{{ error.statusCode === 404 ? 'Page not found' : 'Something went wrong' }}</h1>
      <p><NuxtLink to="/" @click="clearError()">Return to the home page</NuxtLink></p>
    </section>
  </NuxtLayout>
</template>

<style scoped>
.error-page { padding: 4rem 1rem; text-align: center; }
</style>
