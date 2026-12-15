import type { H3Event } from 'h3'

/**
 * Fetch from the WordPress plugin API (/wp-json/peacetree/v1/...).
 * A 404 from WordPress becomes a 404 here; anything else becomes a 502 so a
 * WordPress outage shows as an error page instead of a broken layout.
 */
export async function wpFetch<T>(path: string): Promise<T> {
  const { wordpressUrl } = useRuntimeConfig()
  const base = `${String(wordpressUrl).replace(/\/+$/, '')}/wp-json/peacetree/v1`

  try {
    return await $fetch<T>(path, { baseURL: base, timeout: 15_000 })
  } catch (err: unknown) {
    const status = (err as { statusCode?: number; response?: { status?: number } })?.statusCode
      ?? (err as { response?: { status?: number } })?.response?.status
    if (status === 404) {
      throw createError({ statusCode: 404, statusMessage: 'Not found' })
    }
    console.error(`[wordpress] ${base}${path} failed:`, err)
    throw createError({ statusCode: 502, statusMessage: 'Content service unavailable' })
  }
}

/**
 * Cached API handler. Responses are cached for `NUXT_CACHE_MAX_AGE` seconds;
 * the first request after that refetches from WordPress, so edits appear
 * within about a minute. Bypassed in dev.
 *
 * swr (serve stale, refresh in the background) is off on purpose: serverless
 * hosts like Vercel freeze the function once the response is sent, so the
 * background refresh never finishes and the stale copy is served forever.
 */
export function defineWpHandler<T>(fetcher: (event: H3Event) => Promise<T>, name: string) {
  return defineCachedEventHandler(fetcher, {
    name,
    maxAge: Number(process.env.NUXT_CACHE_MAX_AGE ?? 60),
    swr: false,
    getKey: (event) => event.path,
    shouldBypassCache: () => import.meta.dev,
  })
}
