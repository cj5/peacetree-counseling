<script setup lang="ts">
const [site, page] = await Promise.all([useSite(), usePage('home')])

useHead({ title: 'Home' })

const home = computed(() => page.value.home)
const mapSrc = computed(() => {
  const q = home.value?.mapQuery || `${site.value.name}, ${site.value.city}`
  return `https://www.google.com/maps?q=${encodeURIComponent(q)}&output=embed`
})
</script>

<template>
  <div>
    <PageHero
      :image="page.hero.image"
      :text="page.hero.text"
      :variant="page.hero.style"
      position="center 40%"
      height="clamp(280px, 37vw, 500px)"
    />

    <section class="container intro">
      <WpContent :html="page.content" />
    </section>

    <section id="contact" class="container location">
      <h2 v-if="home?.officeHeading" class="office-title">{{ home.officeHeading }}</h2>

      <div class="media">
        <div v-if="home?.officeImage" class="frame">
          <img
            :src="home.officeImage.url"
            :alt="home.officeImage.alt"
            :width="home.officeImage.width"
            :height="home.officeImage.height"
            loading="lazy"
          />
        </div>
        <div class="frame">
          <iframe
            :src="mapSrc"
            :title="`Map showing the ${site.name} office`"
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"
          />
        </div>
      </div>

      <address class="contact">
        <template v-if="site.phone">Phone: <a :href="`tel:${site.phone}`">{{ site.phone }}</a><br /></template>
        <template v-if="site.fax">Fax: {{ site.fax }}<br /></template>
        <template v-if="site.email">Email: <a :href="`mailto:${site.email}`">{{ site.email }}</a></template>
      </address>
    </section>
  </div>
</template>

<style scoped>
.intro {
  max-width: 980px;
  padding-top: 3.5rem;
  text-align: center;
  font-size: clamp(1.1rem, 1.7vw, 1.4rem);
  line-height: 1.5;
}
.intro :deep(p) {
  margin: 0 0 1.6rem;
}

.office-title {
  text-align: center;
  font-weight: 600;
  letter-spacing: 0.08em;
  font-size: clamp(1.35rem, 2.6vw, 2.15rem);
  margin: 2.5rem 0 2.5rem;
}

.media {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(0, 470px));
  justify-content: center;
  gap: clamp(1.5rem, 6vw, 88px);
}
/* Both frames share the same column width and a 1:1 ratio, so the photo and
   map are always identical squares; the children just fill their frame. */
.frame {
  position: relative;
  width: 100%;
  aspect-ratio: 1;
  background: #eee;
  overflow: hidden;
}
.frame img,
.frame iframe {
  position: absolute;
  inset: 0;
  width: 100%;
  height: 100%;
  object-fit: cover;
  border: 0;
}

.contact {
  font-style: normal;
  text-align: center;
  font-size: clamp(1.1rem, 1.7vw, 1.4rem);
  line-height: 1.45;
  padding: 3rem 0 5rem;
}
.contact a {
  text-decoration: none;
}
.contact a:hover {
  text-decoration: underline;
}

@media (max-width: 700px) {
  .media {
    grid-template-columns: minmax(0, 470px);
  }
}
</style>
