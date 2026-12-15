# Peace Tree Counseling website

Nuxt 4 frontend with WordPress as a headless CMS.

```
Browser ──► Nuxt (server-rendered, this repo) ──► /api/* (cached 60s) ──► WordPress REST API
                                                                          /wp-json/peacetree/v1
```

- **WordPress** holds all content: pages, team members, images and contact details. Staff edit in wp-admin. WordPress's own front end redirects to the Nuxt site.
- **Nuxt** owns the design and layout, and fetches content server-side through its own `/api` routes. Responses are cached for 60 seconds; the first request after that refetches from WordPress, so edits go live within about a minute without a rebuild.

## Local development

Requires Node 22+. No Docker or PHP needed: WordPress runs through [WordPress Playground](https://wordpress.github.io/wordpress-playground/).

```bash
npm install
npm run wp     # terminal 1: WordPress at http://127.0.0.1:8080
npm run dev    # terminal 2: Nuxt at http://localhost:3000
```

- **wp-admin:** http://127.0.0.1:8080/wp-admin (user `admin`, password `password`).
- **First run:** `npm run wp` downloads WordPress, installs Advanced Custom Fields, activates the `peacetree-headless` plugin and seeds all the current content and images. WordPress files and its SQLite database are stored in `wordpress/site/` (git-ignored).
- **Start over:** stop `npm run wp`, delete `wordpress/site/`, and run it again to re-seed.
- **Caching:** off in `npm run dev`, so edits show on refresh. A production build (`npm run build && npm start`) caches for `NUXT_CACHE_MAX_AGE` seconds (default 60).

## Editing content (wp-admin)

| What | Where |
|---|---|
| Phone, fax, email, city, mailing address, Client Portal link | **Settings → Peace Tree** |
| Site title in the header | **Settings → General → Site Title** |
| Home, About, Our Team, Resources, Employment | **Pages**. Each has a *Hero banner* box (image, text, text style). The page **Template** (sidebar) decides which extra fields appear. |
| Team members | **Team Members**. Title = name with credentials, Featured Image = headshot, editor = bio, *Page Attributes → Order* = position on Our Team. |

Notes:
- **Team members without a bio** are listed on Our Team but don't get a profile page (Fran and LeAnn, currently).
- **List fields** (special interests, roles, and so on) take one item per line.
- **About → Services** uses `# Group title` lines, each followed by its items. Groups flow into three columns.
- **New pages:** any other published page (template *Peace Tree: Standard page*) is served automatically at `/<slug>`. Add a link to it in `app/components/SiteHeader.vue`.

## Deploying

**WordPress** (any host, e.g. `cms.peacetreecounseling.com`):
1. Install and activate **Advanced Custom Fields**.
2. Upload `wordpress/plugins/peacetree-headless/` to `wp-content/plugins/` and activate it.
3. Under **Settings → Peace Tree**, set *Frontend URL* to the public site, e.g. `https://peacetreecounseling.com`.
4. Load content: either run `wp eval-file seed.php` with the `wordpress/seed/` folder on the server (one-time, fresh install only), or migrate the local site with a plugin such as All-in-One WP Migration.

**Nuxt** (any Node host: Vercel, Netlify, Render, a VPS…):
```bash
npm run build
NUXT_WORDPRESS_URL=https://cms.peacetreecounseling.com node .output/server/index.mjs
```
See `.env.example` for the available settings.

## Project layout

```
app/                       Nuxt frontend (pages, components, styles)
  composables/useCms.ts    useSite / usePage / useTeam / useTeamMember
server/api/                Cached proxy routes to WordPress
server/utils/wordpress.ts  WordPress client + cache settings
shared/types/cms.ts        Types for the API responses
wordpress/
  plugins/peacetree-headless/   Content types, ACF fields, settings page, REST API, redirects
  seed/                         Seed script + original images
  blueprint.json                Playground setup steps
scripts/wp.mjs             Starts local WordPress
design/                    Original page mockups
```
