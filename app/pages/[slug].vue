<script setup lang="ts">
// Any other WordPress page (Resources, Employment, or new pages added in
// wp-admin) renders here as hero + content at /<slug>.
const route = useRoute()
if (route.params.slug === 'home') {
  await navigateTo('/', { redirectCode: 301 })
}
const page = await usePage(String(route.params.slug))
useHead({ title: () => page.value.title })

const hasHeroHeading = computed(() => page.value.hero.text.length > 0 && page.value.hero.style !== 'callout')
</script>

<template>
  <div>
    <PageHero
      :image="page.hero.image"
      :text="page.hero.text"
      :variant="page.hero.style"
      :position="page.hero.style === 'pill' ? 'center' : 'center 60%'"
      height="clamp(260px, 31.5vw, 430px)"
    />

    <section class="container prose body">
      <h1 v-if="!hasHeroHeading" class="section-title">{{ page.title }}</h1>
      <WpContent :html="page.content" />
    </section>
  </div>
</template>

<style scoped>
.body {
  max-width: 600px;
  padding-block: 2.2rem 6rem;
  font-size: 1.1rem;
}
.body :deep(h3:first-child) {
  margin-top: 0;
}
.body :deep(a) {
  text-decoration: none;
}
.body :deep(a:hover) {
  text-decoration: underline;
}
</style>
