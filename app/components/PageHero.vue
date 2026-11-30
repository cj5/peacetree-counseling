<script setup lang="ts">
import type { CmsImage, HeroStyle } from '#shared/types/cms'

const props = withDefaults(
  defineProps<{
    image: CmsImage | null | undefined
    /** Lines of text shown over the image */
    text?: string[]
    variant?: HeroStyle
    height?: string
    position?: string
    /** Render the text as the page's <h1> */
    heading?: boolean
  }>(),
  {
    text: () => [],
    variant: 'title',
    height: 'clamp(260px, 33vw, 456px)',
    position: 'center',
    heading: true,
  },
)

const tag = computed(() => (props.heading && props.variant !== 'callout' ? 'h1' : 'div'))
</script>

<template>
  <section
    class="hero"
    :style="{
      backgroundImage: image ? `url(${image.url})` : undefined,
      backgroundPosition: position,
      minHeight: height,
    }"
  >
    <span v-if="image?.alt" class="visually-hidden">{{ image.alt }}</span>
    <div v-if="text.length" class="content">
      <component :is="tag" :class="['text', `text-${variant}`]">
        <template v-for="(line, i) in text" :key="i"><br v-if="i" />{{ line }}</template>
      </component>
    </div>
    <slot />
  </section>
</template>

<style scoped>
.hero {
  position: relative;
  display: flex;
  justify-content: center;
  align-items: flex-start;
  background-color: var(--sand);
  background-size: cover;
  background-repeat: no-repeat;
  padding: 2.2rem 1rem;
}
.content {
  width: 100%;
  display: flex;
  justify-content: center;
  text-align: center;
}
.text {
  margin: 0;
}

.text-tagline {
  color: #fff;
  font-family: var(--font-sans);
  font-weight: 400;
  font-size: clamp(1.5rem, 3.3vw, 2.75rem);
  letter-spacing: 0.08em;
  line-height: 1.2;
  text-shadow: 0 2px 10px rgba(0, 0, 0, 0.45);
}

.text-callout {
  background: var(--pill-light);
  border-radius: 40px;
  padding: 1rem 2rem;
  max-width: 580px;
  font-family: var(--font-serif);
  font-weight: 600;
  font-size: clamp(1.05rem, 1.7vw, 1.4rem);
  line-height: 1.3;
}

.text-title {
  margin-top: 0.4rem;
  color: #fff;
  font-family: var(--font-sans);
  font-weight: 700;
  font-size: clamp(2.2rem, 4vw, 3.4rem);
  text-shadow: 0 2px 12px rgba(0, 0, 0, 0.4);
}

.text-pill {
  margin-top: 2rem;
  color: #fff;
  font-family: var(--font-sans);
  font-weight: 700;
  font-size: clamp(2rem, 4.2vw, 3.5rem);
  background: var(--pill);
  border-radius: 999px;
  padding: 0.5em 1.35em 0.45em;
}
</style>
