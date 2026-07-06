---
name: Adventurous Precision
colors:
  surface: '#f8f9fa'
  surface-dim: '#d9dadb'
  surface-bright: '#f8f9fa'
  surface-container-lowest: '#ffffff'
  surface-container-low: '#f3f4f5'
  surface-container: '#edeeef'
  surface-container-high: '#e7e8e9'
  surface-container-highest: '#e1e3e4'
  on-surface: '#191c1d'
  on-surface-variant: '#594139'
  inverse-surface: '#2e3132'
  inverse-on-surface: '#f0f1f2'
  outline: '#8d7168'
  outline-variant: '#e1bfb5'
  surface-tint: '#ab3500'
  primary: '#ab3500'
  on-primary: '#ffffff'
  primary-container: '#ff6b35'
  on-primary-container: '#5f1900'
  inverse-primary: '#ffb59d'
  secondary: '#27657c'
  on-secondary: '#ffffff'
  secondary-container: '#a8e2fd'
  on-secondary-container: '#28667d'
  tertiary: '#006b5d'
  on-tertiary: '#ffffff'
  tertiary-container: '#34ab98'
  on-tertiary-container: '#003931'
  error: '#ba1a1a'
  on-error: '#ffffff'
  error-container: '#ffdad6'
  on-error-container: '#93000a'
  primary-fixed: '#ffdbd0'
  primary-fixed-dim: '#ffb59d'
  on-primary-fixed: '#390c00'
  on-primary-fixed-variant: '#832600'
  secondary-fixed: '#bce9ff'
  secondary-fixed-dim: '#95cfe9'
  on-secondary-fixed: '#001f29'
  on-secondary-fixed-variant: '#004d63'
  tertiary-fixed: '#87f6e0'
  tertiary-fixed-dim: '#6ad9c4'
  on-tertiary-fixed: '#00201b'
  on-tertiary-fixed-variant: '#005046'
  background: '#f8f9fa'
  on-background: '#191c1d'
  surface-variant: '#e1e3e4'
typography:
  display-lg:
    fontFamily: Montserrat
    fontSize: 48px
    fontWeight: '700'
    lineHeight: '1.1'
    letterSpacing: -0.02em
  display-lg-mobile:
    fontFamily: Montserrat
    fontSize: 32px
    fontWeight: '700'
    lineHeight: '1.2'
  headline-lg:
    fontFamily: Montserrat
    fontSize: 32px
    fontWeight: '700'
    lineHeight: '1.2'
  headline-md:
    fontFamily: Montserrat
    fontSize: 24px
    fontWeight: '600'
    lineHeight: '1.3'
  body-lg:
    fontFamily: Inter
    fontSize: 18px
    fontWeight: '400'
    lineHeight: '1.6'
  body-md:
    fontFamily: Inter
    fontSize: 16px
    fontWeight: '400'
    lineHeight: '1.6'
  label-md:
    fontFamily: Inter
    fontSize: 14px
    fontWeight: '600'
    lineHeight: '1'
    letterSpacing: 0.05em
rounded:
  sm: 0.25rem
  DEFAULT: 0.5rem
  md: 0.75rem
  lg: 1rem
  xl: 1.5rem
  full: 9999px
spacing:
  base: 8px
  xs: 4px
  sm: 12px
  md: 24px
  lg: 48px
  xl: 80px
  container-max: 1280px
  gutter: 24px
---

## Brand & Style

The design system is engineered for a high-energy booking environment that balances the thrill of discovery with the reliability of a premium service. The brand personality is **Adventurous, Expert, and Invigorating**. It targets active individuals who value seamless experiences and curated quality.

The visual style is **Corporate / Modern** with a high-energy twist. It utilizes a structured, high-contrast layout to ensure readability during quick decision-making. The aesthetic relies on crisp execution, generous white space, and purposeful bursts of color to drive user action. The emotional response should be one of "controlled excitement"—the user feels the rush of the adventure ahead while trusting the technical robustness of the platform.

## Colors

This design system utilizes a high-contrast palette to distinguish between navigational structure and interactive catalysts.

- **Action Orange (#FF6B35):** The primary driver for conversion. Used exclusively for CTAs, primary buttons, and progress indicators.
- **Deep Navy (#004E64):** The grounding force. Used for global navigation, headers, and heavy typography to establish authority and stability.
- **Eco Green (#25A18E):** Signifies confirmation, availability, and "success" states, reinforcing a positive, eco-conscious adventure vibe.
- **Surface Neutrals:** A background of pure white (#FFFFFF) is used for maximum clarity, with Very Light Gray (#F8F9FA) used for secondary sections and card backgrounds to provide subtle grouping.

## Typography

The typography strategy pairs the geometric power of **Montserrat** for headings with the systematic clarity of **Inter** for functional text. 

Headlines should use tight tracking and bold weights to evoke a sense of momentum. For body copy, Inter provides the necessary legibility for dense activity descriptions and booking details. On mobile devices, display sizes are aggressively scaled down to ensure hero sections remain functional and centered on imagery rather than overflowing text.

## Layout & Spacing

This design system employs a **Fluid Grid** model based on a 12-column desktop architecture. To maintain the "premium and open" feel, the system mandates generous vertical rhythm and horizontal margins.

- **Desktop (1024px+):** 12 columns with 24px gutters and 48px outer margins.
- **Tablet (768px - 1023px):** 8 columns with 24px gutters and 32px outer margins.
- **Mobile (Under 767px):** 4 columns with 16px gutters and 20px outer margins.

Whitespace is treated as a functional element—use `lg` and `xl` spacing tokens between major content blocks (e.g., between the Hero and Activity Carousel) to prevent cognitive overload during the search process.

## Elevation & Depth

Hierarchy is established through **Tonal Layers** and **Ambient Shadows** rather than heavy borders.

1.  **Level 0 (Base):** Pure white background for the main canvas.
2.  **Level 1 (Cards):** Activities and cards use a subtle, 1px light gray stroke or a very soft, diffused shadow (0px 4px 20px rgba(0,0,0,0.05)) to lift from the base.
3.  **Level 2 (Navigation/Floating):** Global headers and floating booking bars use a more pronounced shadow to indicate they are the top-most interaction layer.

Avoid using dark shadows; depth should feel airy and light, mimicking natural outdoor lighting.

## Shapes

The shape language is **Rounded**, utilizing a 0.5rem (8px) base radius. This softens the "corporate" edge of the navy/white palette and makes the interface feel more approachable and modern.

- **Standard Elements:** 8px radius for input fields, small buttons, and thumbnails.
- **Containers (rounded-lg):** 16px radius for activity cards and modal windows.
- **Hero/Promotionals (rounded-xl):** 24px radius for large-scale immersive imagery containers to create a "framed window" effect.

## Components

### Buttons
- **Primary:** Action Orange background, white text, bold Montserrat. Uses a subtle hover lift (y-axis -2px).
- **Secondary:** Deep Navy border with Navy text. Used for "View Details" or secondary filters.
- **Success:** Eco Green for "Booked" or "Available" status buttons.

### Cards
Activity cards are the core component. They must feature a high-aspect-ratio image (16:9 or 4:3) at the top, followed by a padded content area. The price point should be displayed in the top right of the content area using Action Orange to draw immediate attention.

### Input Fields
Search bars and form fields use a 1px border (#E2E8F0) and 8px corners. On focus, the border transitions to Deep Navy with a soft 3px Action Orange outer glow to signal active engagement.

### Chips & Badges
Small, high-contrast labels for activity categories (e.g., "Hiking", "Water Sports"). Use Deep Navy with 50% opacity backgrounds and white text for a sophisticated, integrated look.

### Imagery
Images should be immersive, high-resolution, and naturally lit. Avoid sterile stock photos; prioritize "POV" shots that put the user in the middle of the action. All images in cards must have a 16px corner radius.