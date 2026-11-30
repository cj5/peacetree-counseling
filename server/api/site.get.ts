import type { CmsSite } from '#shared/types/cms'

export default defineWpHandler(() => wpFetch<CmsSite>('/site'), 'site')
