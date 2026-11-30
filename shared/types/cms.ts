// Shapes returned by the WordPress plugin's REST API (/wp-json/peacetree/v1)
// and passed through unchanged by the Nuxt /api routes.

export interface CmsImage {
  url: string
  width: number
  height: number
  alt: string
}

export interface CmsSite {
  name: string
  phone: string
  fax: string
  email: string
  city: string
  mailingAddress: string[]
  clientPortalUrl: string
}

export type HeroStyle = 'tagline' | 'callout' | 'title' | 'pill'

export interface CmsListGroup {
  title: string
  items: string[]
}

export interface CmsPage {
  slug: string
  title: string
  template: 'home' | 'about' | 'team' | 'standard'
  hero: {
    image: CmsImage | null
    text: string[]
    style: HeroStyle
  }
  /** Rendered HTML from the WordPress editor */
  content: string
  home?: {
    officeHeading: string
    officeImage: CmsImage | null
    mapQuery: string
  }
  about?: {
    servicesHeading: string
    servicesSubheading: string
    services: CmsListGroup[]
    expectImage: CmsImage | null
    /** HTML */
    expectContent: string
  }
}

export interface CmsTeamSummary {
  slug: string
  name: string
  roles: string[]
  headshot: CmsImage | null
  hasProfile: boolean
}

export interface CmsTeamMember extends CmsTeamSummary {
  pronouns: string
  heroImage: CmsImage | null
  photo: CmsImage | null
  sections: CmsListGroup[]
  /** HTML */
  bio: string
  note: string
}
