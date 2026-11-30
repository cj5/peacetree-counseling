<script setup lang="ts">
defineProps<{ title: string; items: string[] }>()
</script>

<template>
  <div class="service">
    <h3>{{ title }}</h3>
    <ul>
      <li v-for="item in items" :key="item">{{ item }}</li>
    </ul>
  </div>
</template>

<style scoped>
h3 {
  font-family: var(--font-serif);
  font-weight: 700;
  font-size: 1.1rem;
  margin: 0;
}
ul {
  list-style: none;
  margin: 0;
  padding: 0;
  font-size: 1.05rem;
  line-height: 1.32;
}
</style>
