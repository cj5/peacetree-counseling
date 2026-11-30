import type { CmsPage, CmsSite, CmsTeamMember, CmsTeamSummary } from '#shared/types/cms'

/**
 * Fetch CMS data through the Nuxt /api routes. Throws a page-level error
 * (e.g. 404) when the content doesn't exist, so callers get non-null data.
 */
async function useCms<T>(url: string, key: string) {
  const { data, error } = await useFetch<T>(url, { key })
  if (error.value || !data.value) {
    throw createError({
      statusCode: error.value?.statusCode ?? 404,
      statusMessage: error.value?.statusMessage ?? 'Not found',
      fatal: true,
    })
  }
  return data as Ref<T>
}

export const useSite = () => useCms<CmsSite>('/api/site', 'site')
export const usePage = (slug: string) => useCms<CmsPage>(`/api/pages/${slug}`, `page:${slug}`)
export const useTeam = () => useCms<CmsTeamSummary[]>('/api/team', 'team')
export const useTeamMember = (slug: string) => useCms<CmsTeamMember>(`/api/team/${slug}`, `team:${slug}`)
