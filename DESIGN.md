# Masarat - Educational Platform Design System

## Brand Identity
- **Name:** Masarat (مسارات - Pathways)
- **Vibe:** Premium, Educational, Modern, Abstract, Cloud-themed
- **Design Language:** Minimalist, Glassmorphism, Deep Dark Mode, High Contrast Accents. Inspired by Vercel, Stripe, and Apple's dark UI.

## Color Palette

### Dark Mode (Primary Theme)
- **Main Background (Base):** `#080C14` (Deep Dark Navy/Black)
- **Surface / Cards Background:** `#274452` (Dark Slate Blue)
- **Primary Accent (CTA/Links):** `#4DB8C8` (Vibrant Cyan / Teal)
- **Primary Text:** `#F8FAFC` (Slate 50)
- **Muted Text:** `#CBD5E1` (Slate 300)
- **Borders:** `rgba(255, 255, 255, 0.1)`

## Typography
- **Primary Font:** Inter, Outfit, or Tajawal/Cairo for Arabic support.
- **Weights:**
  - Headings: Bold (700) or Extra Bold (800)
  - Body: Regular (400) or Medium (500)
- **Hierarchy:**
  - H1: 3rem (48px), Tight leading, High contrast.
  - H2: 2.25rem (36px).
  - Body: 1rem (16px), Relaxed leading.

## Component Specifications

### Buttons
- **Primary Button:** Solid Cyan (`#4DB8C8`), rounded-full or rounded-xl, text color black or dark navy for contrast. Soft cyan glow on hover.
- **Secondary Button:** Outline with 1px border `rgba(255, 255, 255, 0.2)`, white text, background turns slightly opaque white on hover.

### Cards (Courses, Mentors, Testimonials)
- **Background:** `#274452`
- **Border Radius:** `2xl` (1rem / 16px) or `3xl` for softer look.
- **Borders:** 1px solid `rgba(255, 255, 255, 0.05)`
- **Shadows:** Soft diffuse shadows, e.g., `0 10px 40px -10px rgba(0, 0, 0, 0.5)`.
- **Hover State:** Lift slightly (translateY -4px) and increase border opacity with a Cyan tint.

### Navigation
- **Header:** Transparent with backdrop-blur (glassmorphism) over the `#080C14` background.
- **Logo:** Minimalist text or abstract cloud icon.

## UI Details & Effects
- **Gradients:** Subtle background mesh gradients using `#080C14` mixed with faint `#274452` to create depth.
- **Glassmorphism:** Use `backdrop-blur-md` on dropdowns, modals, and sticky navbars.
- **Micro-interactions:** Smooth transitions (`ease-out 0.2s`) on all interactive elements.

## Layout & Grid
- **Container:** Max width `1280px` for main content.
- **Spacing:** Standard 4pt grid (Tailwind defaults).
- **Card Padding:** Spacious padding inside cards (e.g., 24px or 32px).
- **RTL Support:** Design should elegantly support Right-to-Left (RTL) layout if needed for Arabic text.
