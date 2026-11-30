import type { CmsTeamSummary } from '#shared/types/cms'

export default defineWpHandler(() => wpFetch<CmsTeamSummary[]>('/team'), 'team')
