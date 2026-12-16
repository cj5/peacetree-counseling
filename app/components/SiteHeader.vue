<script setup lang="ts">
import type { CmsSite } from '#shared/types/cms'

// Don't throw here: the header also renders on error pages (e.g. when
// WordPress is unreachable), so fall back to defaults instead.
const { data } = await useFetch<CmsSite>('/api/site', { key: 'site' })
const siteName = computed(() => data.value?.name || 'Peace Tree Counseling, LLC')
const portalUrl = computed(() => data.value?.clientPortalUrl || '#')
const route = useRoute()
const open = ref(false)

const links = [
  { label: 'About', to: '/about' },
  { label: 'Our Team', to: '/our-team' },
  { label: 'Resources', to: '/resources' },
  { label: 'Employment', to: '/employment' },
  { label: 'Contact', to: '/#contact' },
]

watch(() => route.fullPath, () => (open.value = false))

// Close the mobile nav on a click/tap outside the header, or on Escape.
const headerEl = ref<HTMLElement | null>(null)

function onPointerDown(e: PointerEvent) {
  if (open.value && headerEl.value && !headerEl.value.contains(e.target as Node)) {
    open.value = false
  }
}
function onKeydown(e: KeyboardEvent) {
  if (open.value && e.key === 'Escape') open.value = false
}

onMounted(() => {
  document.addEventListener('pointerdown', onPointerDown)
  document.addEventListener('keydown', onKeydown)
})
onBeforeUnmount(() => {
  document.removeEventListener('pointerdown', onPointerDown)
  document.removeEventListener('keydown', onKeydown)
})
</script>

<template>
  <header ref="headerEl" class="header">
    <a class="skip-link" href="#main">Skip to content</a>
    <div class="inner">
      <NuxtLink to="/" class="logo" aria-label="Peace Tree Counseling home">
        <img src="/images/logo.png" alt="" width="186" height="226" />
      </NuxtLink>

      <NuxtLink to="/" class="title">{{ siteName }}</NuxtLink>

      <a :href="portalUrl" class="portal" target="_blank">Client Portal</a>

      <button
        class="menu-toggle"
        :class="{ open }"
        type="button"
        :aria-expanded="open"
        aria-controls="site-nav"
        @click="open = !open"
      >
        <span class="visually-hidden">{{ open ? 'Close menu' : 'Open menu' }}</span>
        <span class="bars" aria-hidden="true" />
      </button>

      <nav id="site-nav" class="nav" :class="{ open }" aria-label="Main">
        <NuxtLink v-for="l in links" :key="l.to" :to="l.to">{{ l.label }}</NuxtLink>
        <a :href="portalUrl" class="portal-mobile" target="_blank">Client Portal</a>
      </nav>
    </div>
  </header>
</template>

<style scoped>
.header {
  position: relative;
  z-index: 20;
  background: #fff;
  height: var(--header-h);
}

.inner {
  position: relative;
  height: 100%;
  max-width: 1366px;
  margin-inline: auto;
}

.logo {
  position: absolute;
  left: 42px;
  top: 14px;
  width: 178px;
}
.logo img {
  width: 100%;
  height: auto;
  filter: drop-shadow(0 1px 2px rgba(0, 0, 0, 0.15));
}

.title {
  position: absolute;
  left: 228px;
  top: 30px;
  font-family: var(--font-sans);
  font-weight: 400;
  font-size: 64px;
  letter-spacing: -0.5px;
  line-height: 1;
  color: var(--purple);
  text-decoration: none;
  white-space: nowrap;
}

.portal {
  position: absolute;
  right: 30px;
  top: 16px;
  background: var(--green);
  color: var(--ink);
  font-family: var(--font-sans);
  font-size: 20px;
  line-height: 1;
  padding: 6px 12px;
  border-radius: 999px;
  text-decoration: none;
  transition: background 0.15s;
}
.portal:hover,
.portal-mobile:hover {
  background: var(--green-dark);
}

.nav {
  position: absolute;
  right: 26px;
  bottom: 12px;
  display: flex;
  gap: 42px;
  font-family: var(--font-sans);
  font-size: 22px;
}
.nav a {
  color: var(--ink-soft);
  text-decoration: none;
  border-bottom: 2px solid transparent;
  padding-bottom: 2px;
}
.nav a:hover,
.nav a.router-link-exact-active {
  color: var(--purple);
  border-bottom-color: currentColor;
}

.portal-mobile,
.menu-toggle {
  display: none;
}

@media (max-width: 1240px) {
  .title {
    font-size: clamp(34px, 4vw, 56px);
    top: 40px;
  }
  .nav {
    gap: 28px;
    font-size: 19px;
  }
}

@media (max-width: 900px) {
  .logo {
    left: 12px;
    top: 10px;
    width: 92px;
  }
  .title {
    left: 114px;
    right: 64px;
    top: 50%;
    transform: translateY(-50%);
    font-size: clamp(20px, 5.4vw, 34px);
    white-space: normal;
  }
  .portal {
    display: none;
  }
  .menu-toggle {
    display: block;
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%);
    width: 44px;
    height: 44px;
    border: 0;
    background: none;
    cursor: pointer;
  }
  .bars,
  .bars::before,
  .bars::after {
    position: absolute;
    left: 10px;
    width: 24px;
    height: 2px;
    background: var(--ink);
    content: '';
  }
  .bars {
    top: 21px;
    transition: background-color 0.15s;
  }
  .bars::before,
  .bars::after {
    left: 0;
    transition: transform 0.2s ease, top 0.2s ease;
  }
  .bars::before {
    top: -7px;
  }
  .bars::after {
    top: 7px;
  }
  /* Open state: hamburger morphs into an X */
  .menu-toggle.open .bars {
    background-color: transparent;
  }
  .menu-toggle.open .bars::before {
    top: 0;
    transform: rotate(45deg);
  }
  .menu-toggle.open .bars::after {
    top: 0;
    transform: rotate(-45deg);
  }
  .nav {
    display: none;
    position: absolute;
    left: 0;
    right: 0;
    top: 100%;
    bottom: auto;
    flex-direction: column;
    gap: 0;
    background: #fff;
    box-shadow: 0 8px 16px rgba(0, 0, 0, 0.12);
    font-size: 18px;
  }
  .nav.open {
    display: flex;
  }
  .nav a {
    padding: 14px 20px;
    border-bottom: 1px solid #eee;
  }
  .nav a.router-link-exact-active {
    border-bottom-color: #eee;
  }
  .nav .portal-mobile {
    display: block;
    margin: 14px 20px;
    align-self: flex-start;
    background: var(--green);
    border-radius: 999px;
    padding: 8px 16px;
    border: 0;
  }
}
</style>
