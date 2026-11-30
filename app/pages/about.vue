<script setup lang="ts">
const page = await usePage('about')
useHead({ title: () => page.value.title })

const about = computed(() => page.value.about)
</script>

<template>
  <div>
    <PageHero
      :image="page.hero.image"
      :text="page.hero.text"
      :variant="page.hero.style"
      position="center top"
      height="clamp(300px, 32vw, 440px)"
    />

    <section v-if="about?.services.length" class="container">
      <h1 v-if="about.servicesHeading" class="section-title services-title">{{ about.servicesHeading }}</h1>
      <h2 v-if="about.servicesSubheading" class="help-title">{{ about.servicesSubheading }}</h2>

      <!-- Groups flow into balanced columns (Individual | Youth + Family | Relationship) -->
      <div class="services">
        <ServiceList v-for="group in about.services" :key="group.title" v-bind="group" />
      </div>
    </section>

    <section v-if="about?.expectImage || about?.expectContent" class="container expect">
      <img
        v-if="about.expectImage"
        :src="about.expectImage.url"
        :alt="about.expectImage.alt"
        :width="about.expectImage.width"
        :height="about.expectImage.height"
        loading="lazy"
      />
      <WpContent class="prose" :html="about.expectContent" />
    </section>

    <section v-if="page.content" class="container prose financial">
      <WpContent :html="page.content" />
    </section>
  </div>
</template>

<style scoped>
.services-title {
  margin: 1.5rem 0 1rem;
  font-size: clamp(1.3rem, 2.2vw, 1.85rem);
}
.help-title {
  font-family: var(--font-serif);
  font-weight: 600;
  text-align: center;
  font-size: clamp(1.15rem, 1.7vw, 1.4rem);
  margin: 0 0 2rem;
}

.services {
  columns: 3;
  column-gap: 1.5rem;
  text-align: center;
}
.services > * {
  break-inside: avoid;
  margin-bottom: 1.5rem;
}

.expect {
  display: grid;
  grid-template-columns: minmax(0, 473px) minmax(0, 1fr);
  gap: 2.5rem;
  align-items: start;
  margin-top: 0.5rem;
  font-size: 1.05rem;
  padding: 30px 0;
}
.expect img {
  width: 100%;
  height: auto;
}
.expect :deep(h3:first-child) {
  margin-top: 0.25rem;
}

.financial {
  max-width: 1100px;
  padding-bottom: 5rem;
  font-size: 1.05rem;
}

@media (max-width: 800px) {
  .services {
    columns: 1;
  }
  .expect {
    grid-template-columns: minmax(0, 1fr);
  }
  .expect img {
    max-width: 473px;
    margin-inline: auto;
  }
}
</style>
