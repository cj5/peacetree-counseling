import type { CmsPage } from '#shared/types/cms'

export default defineWpHandler(
  (event) => wpFetch<CmsPage>(`/pages/${encodeURIComponent(getRouterParam(event, 'slug') ?? '')}`),
  'page',
)
