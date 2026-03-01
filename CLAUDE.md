# CLAUDE.md — AI Assistant Guide for marcocasaglia

This file provides context for AI assistants (Claude and others) working on this repository.

---

## Repository Overview

This is a **personal IT professional portfolio website** for Marco Casaglia, an Italian IT technician specializing in infrastructure, networking, virtualization, and cybersecurity.

- **Type:** Single-page portfolio website
- **Language:** Italian (UI text and comments)
- **Architecture:** Single-file PHP application, no external dependencies

---

## File Structure

```
marcocasaglia/
├── CLAUDE.md                           ← This file
├── README.md                           ← Minimal placeholder
├── index.php                           ← Entire application (HTML + CSS + JS + PHP)
├── Marco_Casaglia_CV.pdf               ← Downloadable curriculum vitae
├── immagine.JPG                        ← Profile photo
├── logo_nethesis_certified-partner.jpg ← Certification badge
└── rustdesk-1.4.5-x86_64.exe          ← Remote support tool (binary asset)
```

There are **no subdirectories**. All source code lives in `index.php`.

---

## Technology Stack

- **Server-side:** PHP 7/8+ (configuration and template rendering only)
- **Client-side:** Vanilla HTML5, CSS3, JavaScript (no frameworks)
- **No build tools:** No npm, Webpack, Babel, Makefile, or Docker
- **No CI/CD:** No automated test or deployment pipelines
- **No database:** Entirely static content

To run locally, only a PHP-capable web server is needed (e.g., `php -S localhost:8000`).

---

## index.php Structure

The file is 657 lines and is organized in this order:

| Lines | Section |
|-------|---------|
| 1–~100 | PHP configuration arrays (site config, stats, projects) |
| ~100–150 | HTML `<head>`, viewport meta, internal `<style>` block |
| ~150–600 | HTML body: nav, hero, projects, skills, about, certs, testimonials, contact, footer |
| ~610–656 | JavaScript: scroll behavior, mobile menu, lazy loading, lightbox, slider, filtering |

### PHP Configuration (top of file)

All content is driven by PHP arrays defined at the very top — this is the **primary place to make content changes**:

```php
$siteConfig = [
    'name'     => 'Marco Casaglia',
    'role'     => 'Tecnico Informatico',
    'subtitle' => 'Supporto IT & Reti | Cybersecurity | Virtualizzazione | Cloud',
    'email'    => 'casagliamarco@hotmail.it',
    'linkedin' => 'https://www.linkedin.com/in/marcocasaglia/',
    'github'   => 'https://github.com/tuousername',  // placeholder
    'cv_file'  => 'Marco_Casaglia_CV.pdf',
    'photo'    => 'immagine.JPG',
];

$stats = [ ... ];   // Hero section counters
$projects = [ ... ]; // Project cards (9+ entries)
```

---

## CSS Conventions

### Custom Properties (Design Tokens)

All colors and typography are defined as CSS custom properties at the `:root` level:

| Variable | Purpose |
|----------|---------|
| `--acc` | Accent / brand color |
| `--bg`, `--bg2` | Page background colors |
| `--t1`, `--t2`, `--t3` | Text hierarchy (primary, secondary, tertiary) |
| `--card` | Card background color |
| `--brd`, `--brd-a` | Border colors (default and active) |
| `--fm` | Font family stack |

### Class Naming

CSS classes use **kebab-case with semantic section prefixes**:

| Prefix | Section |
|--------|---------|
| `.nav-*` | Navigation |
| `.proj-*` | Projects |
| `.sk-*` | Skills |
| `.ct-*` | Certifications |
| `.tm-*` | Testimonials |
| `.co-*` | Contact |
| `.ab-*` | About |
| `.ft-*` | Footer |
| `.btn-*` | Buttons |

---

## JavaScript Conventions

- **Variable names:** camelCase (`scrollY`, `toggleMenu`)
- **No external libraries:** All JS is vanilla, written inline at the bottom of `index.php`
- **Key APIs used:**
  - `IntersectionObserver` — lazy image loading and scroll-reveal animations
  - `addEventListener` — scroll, click, resize events

### JavaScript Features (bottom of index.php)

- Sticky navbar with scroll shadow
- Mobile hamburger menu toggle
- Lazy loading for images via `data-src` attributes
- Fade-up reveal animation on scroll
- Lightbox for certification images
- Auto-rotating testimonial carousel
- Project category filtering

---

## Development Workflow

### Making Content Changes

1. Edit the PHP arrays at the **top of `index.php`** for text, stats, and project data.
2. Edit the CSS custom properties in the `<style>` block to change colors/typography.
3. Edit HTML sections directly for structural changes.
4. Edit the JavaScript at the bottom for behavior changes.

### Running Locally

```bash
php -S localhost:8000
# Open http://localhost:8000 in a browser
```

No build step required. Changes are reflected immediately on page reload.

### No Tests

There are no automated tests. Verify changes visually in a browser. Check both desktop and mobile viewports.

---

## Git Workflow

- **Main branch:** `master`
- **Remote:** `http://local_proxy@127.0.0.1:58347/git/marcocasaglia-source/marcocasaglia`
- **Commit history:** Two commits as of 2026-03-01 (initial commit + file upload)

When working on this repo via Claude Code:
- Develop on the designated `claude/` branch
- Commit with clear, descriptive messages
- Push with `git push -u origin <branch-name>`

---

## Key Constraints and Notes

1. **Single-file rule:** All application code lives in `index.php`. Do not create new PHP, HTML, or JS files unless there is a compelling reason (e.g., a reusable component that gets included).
2. **No dependencies:** Do not introduce npm packages, CDN scripts, or external CSS frameworks. The zero-dependency nature is intentional for portability.
3. **Italian language:** UI text, comments, and section headings are in Italian. Keep this consistent.
4. **Binary assets:** `rustdesk-1.4.5-x86_64.exe` and `Marco_Casaglia_CV.pdf` are binary files — do not edit them as text.
5. **Responsive design:** The layout uses CSS Grid with breakpoints at roughly 768px and 480px. Any new sections must be responsive.
6. **No GitHub URL:** The `github` key in `$siteConfig` currently holds a placeholder (`tuousername`). Do not change it unless the real URL is confirmed.

---

## Common Tasks

| Task | Where to make the change |
|------|--------------------------|
| Update contact info | `$siteConfig` array at top of `index.php` |
| Add/remove a project | `$projects` array at top of `index.php` |
| Change accent color | `--acc` CSS variable in `<style>` block |
| Add a new page section | Add HTML after existing sections; add CSS class with appropriate prefix |
| Update statistics | `$stats` array at top of `index.php` |
| Add a certification | Find the certifications section in the HTML body |
| Modify animations | JavaScript block at the bottom of `index.php` |
