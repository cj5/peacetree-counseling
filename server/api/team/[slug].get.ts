import type { CmsTeamMember } from '#shared/types/cms'

export default defineWpHandler(
  (event) => wpFetch<CmsTeamMember>(`/team/${encodeURIComponent(getRouterParam(event, 'slug') ?? '')}`),
  'team-member',
)
