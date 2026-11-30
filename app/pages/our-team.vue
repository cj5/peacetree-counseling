<script setup lang="ts">
const [page, team] = await Promise.all([usePage('our-team'), useTeam()])
useHead({ title: () => page.value.title })
const NuxtLink = resolveComponent('NuxtLink')
</script>

<template>
  <div>
    <section v-if="page.hero.image" class="band">
      <img
        :src="page.hero.image.url"
        :alt="page.hero.image.alt"
        :width="page.hero.image.width"
        :height="page.hero.image.height"
      />
    </section>

    <section class="container">
      <h1 class="heading">{{ page.title }}</h1>
      <WpContent v-if="page.content" class="prose intro" :html="page.content" />

      <ul class="grid">
        <li v-for="m in team" :key="m.slug" class="card">
          <component
            :is="m.hasProfile ? NuxtLink : 'div'"
            :to="m.hasProfile ? `/team/${m.slug}` : undefined"
            class="card-link"
          >
            <img
              v-if="m.headshot"
              :src="m.headshot.url"
              :alt="m.headshot.alt || `Portrait of ${m.name}`"
              :width="m.headshot.width"
              :height="m.headshot.height"
              loading="lazy"
            />
            <h2 class="name">{{ m.name }}</h2>
          </component>
          <p class="roles">
            <template v-for="(r, i) in m.roles" :key="r">
              <br v-if="i" />{{ r }}
            </template>
          </p>
        </li>
      </ul>
    </section>
  </div>
</template>

<style scoped>
.band {
  background: var(--sand);
  padding: 39px 1rem;
}
.band img {
  margin-inline: auto;
  width: 100%;
  max-width: 1005px;
  height: auto;
}

.heading {
  text-align: center;
  font-weight: 400;
  font-size: clamp(2rem, 3.8vw, 3rem);
  margin: 1.25rem 0 2rem;
}
.intro {
  max-width: 760px;
  margin: -1rem auto 2.5rem;
}

.grid {
  list-style: none;
  padding: 0;
  margin: 0 auto 5rem;
  max-width: 1080px;
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 3rem clamp(1.5rem, 5vw, 76px);
}

.card {
  text-align: center;
}
.card-link {
  display: block;
  text-decoration: none;
  color: inherit;
}
.card img {
  width: 100%;
  height: auto;
  aspect-ratio: 302 / 356;
  object-fit: cover;
}
a.card-link:hover img {
  opacity: 0.9;
}
a.card-link:hover .name {
  color: var(--purple);
}

.name {
  font-weight: 400;
  color: var(--brown);
  font-size: clamp(1rem, 1.7vw, 1.4rem);
  letter-spacing: -0.02em;
  margin: 1.4rem 0 0.75rem;
}
.roles {
  margin: 0;
  color: var(--brown);
  font-size: 1.05rem;
  line-height: 1.35;
}

@media (max-width: 860px) {
  .grid {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }
}
@media (max-width: 520px) {
  .grid {
    grid-template-columns: minmax(0, 320px);
    justify-content: center;
  }
}
</style>
