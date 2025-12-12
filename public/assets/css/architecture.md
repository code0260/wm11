# CSS Architecture Documentation

## Current Structure

### Core Files (Always loaded)

1. **style.css** - Main Bootstrap-based styles (22,000+ lines) - Contains:

    - Base Bootstrap reset
    - Typography
    - Layout components
    - Header, Footer, Navigation
    - Forms, Buttons, Tables
    - Modal, Alert, Accordion components

2. **custom.css** - Small custom overrides (Footer, forms, utilities)

### Page-Specific CSS (Loaded per page via @stack)

-   **home.css** - Homepage styles (Markets, Products, Blog, Showcase sections)
-   **shop.css** - Shop/Product listing page styles
-   **details.css** - Product details page styles
-   **about.css** - About page styles
-   **contact.css** - Contact page styles
-   **user-index.css** - User dashboard styles
-   **admin-index.css** - Admin dashboard styles
-   **account-nav.css** - Account navigation styles

### Utility Files

-   **custom-fixes.css** - Mobile responsive fixes, swiper adjustments
-   **rtl.css** - RTL (Arabic) layout overrides
-   **plugins/swiper.min.css** - Swiper.js library styles

### Dark Mode Support

-   Currently implemented inline in each CSS file using `[data-theme="dark"]` selector
-   CSS Variables defined in `:root` and overridden in `[data-theme="dark"]`

## Issues with Current Architecture

1. **style.css is too large** (22K+ lines) - Contains everything mixed together
2. **Inconsistent naming** - Mix of BEM, utility classes, and inline styles
3. **Dark mode scattered** - Dark mode rules mixed throughout files
4. **No clear component separation** - Components defined in multiple places
5. **Difficult to maintain** - Hard to find and modify specific styles

## Proposed Improvements

### Option 1: Keep Current Structure, Add Organization

-   Add CSS comments with table of contents at top of each file
-   Group related styles together
-   Consolidate Dark Mode rules

### Option 2: Split style.css into Components

```
public/assets/css/
├── base/
│   ├── reset.css
│   ├── typography.css
│   └── variables.css
├── components/
│   ├── buttons.css
│   ├── forms.css
│   ├── cards.css
│   ├── navbar.css
│   ├── footer.css
│   └── modal.css
├── layout/
│   ├── grid.css
│   └── containers.css
├── pages/
│   ├── home.css
│   ├── shop.css
│   └── details.css
├── utilities/
│   └── helpers.css
└── theme/
    ├── light.css (default)
    └── dark.css (dark mode overrides)
```

### Option 3: Use PostCSS with Tailwind CSS

-   Replace Bootstrap with Tailwind
-   Use utility-first approach
-   Better for rapid development

## Recommendation

**Start with Option 1** - Keep structure but improve organization:

1. Add clear comment sections in style.css
2. Create a variables.css file for all CSS custom properties
3. Consolidate Dark Mode rules
4. Add more specific naming for components

This gives immediate benefits without breaking changes.
