<script setup lang="ts">
const route = useRoute()
const member = await useTeamMember(String(route.params.slug))

if (!member.value.hasProfile) {
  throw createError({ statusCode: 404, statusMessage: 'Team member not found', fatal: true })
}

useHead({ title: () => member.value.name })

// Photos display at most 480px tall; the column width follows the photo's
// shape, so landscape and square photos both show uncropped.
const photoColumn = computed(() => {
  const p = member.value.photo
  return p ? `${Math.round((480 * p.width) / p.height)}px` : '0px'
})
</script>

<template>
  <div>
    <div class="hero-wrap">
      <PageHero :image="member.heroImage" :heading="false" height="clamp(260px, 31vw, 426px)" />
      <div class="name-pill">
        <h1>{{ member.name }}</h1>
        <p v-if="member.pronouns" class="pronouns">Pronouns: {{ member.pronouns }}</p>
      </div>
    </div>

    <section class="profile">
      <div class="top" :class="{ 'no-photo': !member.photo }" :style="{ '--photo-col': photoColumn }">
        <img
          v-if="member.photo"
          :src="member.photo.url"
          :alt="member.photo.alt || `Photo of ${member.name}`"
          :width="member.photo.width"
          :height="member.photo.height"
        />
        <div class="details prose">
          <template v-for="section in member.sections" :key="section.title">
            <h3>{{ section.title }}</h3>
            <p><template v-for="(x, i) in section.items" :key="x"><br v-if="i" />{{ x }}</template></p>
          </template>
        </div>
      </div>

      <div class="bio">
        <WpContent :html="member.bio" />
        <p v-if="member.note" class="note">{{ member.note }}</p>
      </div>

      <p class="back"><NuxtLink to="/our-team">← Back to Our Team</NuxtLink></p>
    </section>
  </div>
</template>

<style scoped>
.hero-wrap {
  position: relative;
  margin-bottom: 52px;
}
.name-pill {
  position: absolute;
  left: 50%;
  bottom: -50px;
  transform: translateX(-50%);
  width: max-content;
  max-width: calc(100% - 2rem);
  text-align: center;
  background: var(--pill);
  border-radius: 999px;
  padding: 0.85rem 1.75rem 0.35rem;
}
.name-pill h1 {
  margin: 0;
  font-weight: 400;
  font-size: clamp(1.5rem, 3.8vw, 3.2rem);
  letter-spacing: -0.02em;
  line-height: 1.05;
  color: #1d1d1d;
}
.pronouns {
  margin: 0;
  font-family: var(--font-sans);
  font-size: clamp(0.8rem, 1.2vw, 1rem);
}

.profile {
  max-width: 1366px;
  margin-inline: auto;
  padding: 1.9rem 43px 5rem;
}
.top {
  display: grid;
  grid-template-columns: minmax(0, var(--photo-col, 726px)) minmax(0, 1fr);
  gap: 2rem;
  align-items: start;
}
.top.no-photo {
  grid-template-columns: minmax(0, 1fr);
}
.top img {
  width: 100%;
  height: auto;
}
.details {
  font-size: 1.05rem;
  line-height: 1.35;
}
.details h3:first-child {
  margin-top: 0.5rem;
}
.details p {
  margin: 0;
}

.bio {
  padding: 1.5rem 2rem 0;
  font-size: 1.05rem;
}
.bio :deep(p) {
  margin: 0 0 1.4rem;
}
.bio .note {
  font-style: italic;
}

.back {
  padding-inline: 2rem;
  font-family: var(--font-sans);
  font-size: 0.95rem;
}
.back a {
  color: var(--purple);
  text-decoration: none;
}

@media (max-width: 800px) {
  .profile {
    padding-inline: 1rem;
  }
  .top {
    grid-template-columns: minmax(0, 1fr);
  }
  .top img {
    max-width: var(--photo-col, 726px);
    margin-inline: auto;
  }
  .bio,
  .back {
    padding-inline: 0;
  }
}
</style>
