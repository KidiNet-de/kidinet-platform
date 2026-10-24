# Design Plan for Laravel + Livewire + Flux Application

This document outlines the core design, UX, and architectural principles for this Laravel + Livewire application. We are using Tailwind CSS v4 alongside Livewire and Flux UI to build a fast, reactive, and accessible interface.

## 1. Overall Architecture

- **Backend / Routing**: Laravel
- **Frontend / Interactivity**: Livewire 3
- **Component Library**: Flux UI (stubs and components rendered server-side with client-side Alpine.js enhancements)
- **Styling**: Tailwind CSS v4 (configured via standard CSS file `@theme` rather than a `tailwind.config.js` file, as per Tailwind v4's new engine).
- **Navigation**: Use `wire:navigate` on links to provide an SPA-like experience with fast page transitions without full page reloads.

## 2. Color Scheme & Branding

The application defines its colors utilizing the CSS variable approach in `resources/css/app.css` under the `@theme` block.

- **Primary Brand Color**: The primary interactive element color (buttons, active states) is defined as `accent`.
  - We use standard Zinc colors for the main neutral palette (Zinc 50 to Zinc 950).
  - The accent color defaults to `--color-neutral-800` (which resolves to white/dark contextually).
  - **Proposed Update**: To add a stronger brand identity, we should define `--color-brand` and update `--color-accent` to use this brand color.

```css
/* Example Configuration for Brand Color */
@theme {
    /* Main Brand Color (e.g. A distinct Indigo or Blue) */
    --color-brand-50: #eff6ff;
    --color-brand-100: #dbeafe;
    --color-brand-200: #bfdbfe;
    --color-brand-300: #93c5fd;
    --color-brand-400: #60a5fa;
    --color-brand-500: #3b82f6; /* Main Brand Color */
    --color-brand-600: #2563eb;
    --color-brand-700: #1d4ed8;
    --color-brand-800: #1e40af;
    --color-brand-900: #1e3a8a;
    --color-brand-950: #172554;

    /* Assigning accent to the brand color */
    --color-accent: var(--color-brand-600);
    --color-accent-content: var(--color-brand-600);
    --color-accent-foreground: var(--color-white);
}

@layer theme {
    .dark {
        /* Dark mode adjustments for brand color */
        --color-accent: var(--color-brand-400);
        --color-accent-content: var(--color-brand-400);
        --color-accent-foreground: var(--color-zinc-900);
    }
}
```

## 3. Typography

- **Primary Font**: `Instrument Sans` is the default font, providing a clean, modern geometric look.
- **Fallback Fonts**: Standard `ui-sans-serif, system-ui, sans-serif`.
- We will rely heavily on Tailwind's default typography scale (`text-sm`, `text-base`, `text-lg`, `text-xl`, etc.) and keep weights primarily between `font-normal`, `font-medium`, and `font-semibold` to maintain readability.

## 4. UX and Interactions

- **Reactivity without JS Overhead**: By utilizing Livewire, we can handle complex state changes, form validations, and database updates seamlessly, keeping the "Single Source of Truth" on the server.
- **Consistency via Flux**:
  - All form inputs, modals, buttons, dropdowns, and navigation elements should be implemented using Flux components. This ensures consistent spacing, focus rings, accessibility (aria-attributes), and interaction states.
  - Custom variants are configured (`[data-flux-field]`, `[data-flux-label]`) in `app.css` to fine-tune spacing and alignment.
- **Focus States**: Strong, clear focus states are enforced globally. Inputs, textareas, and selects use the `accent` color for their focus ring, guaranteeing visual consistency across the app.
- **Dark Mode**: Fully supported via the `.dark` class, managed via Tailwind's `@custom-variant dark (&:where(.dark, .dark *));`. This ensures smooth toggling between themes based on user preference or OS settings.
- **Loading States**: Whenever an action triggers a server roundtrip (e.g., submitting a form via `wire:submit`), appropriate loading indicators (spinners, disabled buttons) must be shown to the user using Livewire's `wire:loading` and `wire:target` directives.

## 5. Development Guidelines

- Never edit output files. Changes to styles should go in `resources/css/app.css` and use standard CSS syntax supported by Tailwind v4.
- Always run `npm run dev` during development so Vite can compile the CSS/JS appropriately.
- Ensure that Livewire components adhere strictly to the "Do Things the Laravel Way" principles as outlined in `AGENTS.md`.