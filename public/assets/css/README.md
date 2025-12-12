# WM Elevators CSS Architecture

## 📁 File Structure

```
assets/css/
├── variables.css           ← 🆕 Centralized design tokens (loads first)
├── style.css              ← Main Bootstrap-based styles (22K+ lines)
├── custom.css             ← Footer, forms, utilities
├── custom-fixes.css       ← Mobile fixes, swiper adjustments
├── rtl.css                ← Arabic RTL overrides
├── home.css               ← Homepage specific styles
├── shop.css               ← Shop/Product listing
├── details.css            ← Product details page
├── about.css              ← About page
├── contact.css            ← Contact page
├── user-index.css         ← User dashboard
├── admin-index.css        ← Admin dashboard
├── account-nav.css        ← Account navigation
└── plugins/
    └── swiper.min.css     ← Swiper.js library
```

## 🎨 Design System

### Centralized Variables (`variables.css`)
All color, spacing, typography, and transition variables are defined in **one place**:
- Primary brand colors (red theme)
- Neutral colors (grays, text)
- Typography (Jost, Poppins)
- Spacing scale
- Shadows and transitions
- Border radius
- Dark mode overrides

### Usage Example
```css
/* ✅ GOOD: Use centralized variables */
.my-component {
    color: var(--color-primary);
    background: var(--color-light-gray);
    border-radius: var(--radius-md);
}

/* ❌ BAD: Hardcoded values */
.my-component {
    color: #A52A2A;
    background: #f8f9fa;
    border-radius: 16px;
}
```

## 🌙 Dark Mode

Dark mode is handled via CSS custom properties in `variables.css`:
- Light mode variables are defined in `:root`
- Dark mode overrides are in `[data-theme="dark"]`
- No need to duplicate dark mode rules throughout files

## 🔄 Loading Order

1. **variables.css** - Design tokens (critical)
2. **style.css** - Core Bootstrap styles
3. **custom.css** - Utilities and overrides
4. **custom-fixes.css** - Mobile/responsive fixes (deferred)
5. **Page-specific CSS** - Loaded per page via `@stack('styles')`

## 📝 Best Practices

### 1. Use CSS Variables
Always use variables from `variables.css` instead of hardcoded values.

### 2. Consistent Naming
Follow the established conventions:
- Use `--color-*` for colors
- Use `--radius-*` for border radius
- Use `--shadow-*` for shadows
- Use `--transition-*` for animations

### 3. Dark Mode Compatibility
When adding new styles, use CSS variables so they automatically adapt to dark mode.

### 4. Mobile-First
Start with mobile styles, then use `@media (min-width: 768px)` for larger screens.

### 5. Comment Sections
Use clear section comments to organize code:
```css
/* =================================================================
   HERO SECTION
================================================================= */
```

## 🚀 Performance

- Critical CSS (`variables.css`, `style.css`) loads immediately
- Non-critical CSS (`custom-fixes.css`, `plugins/*`) is deferred
- Page-specific CSS only loads on relevant pages
- RTL CSS only loads for Arabic locale

## 🔧 Maintenance

### Adding New Colors
Add to `variables.css`:
```css
:root {
    --color-new: #hexcode;
}
```

### Adding New Components
1. Add styles to appropriate page CSS file
2. Use centralized variables
3. Add Dark Mode support if needed
4. Document in this README

### Modifying Brand Colors
Update `variables.css` - changes will cascade throughout the site.

## 📚 Legacy Support

The design system includes legacy variable names for backward compatibility:
- `--wm-red` → `--color-primary`
- `--wm-dark-gray` → `--color-dark`
- `--wm-font` → `--font-primary`

Gradually migrate to new names for consistency.

