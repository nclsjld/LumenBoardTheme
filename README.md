# LumenBoardTheme
## A desktop and mobile Kanboard theme

A clean, _modern_ (at least, for now) light theme for [Kanboard](https://kanboard.org/). Refreshes the UI with a crisp slate palette, smooth cards, and consistent spacing — without touching Kanboard's core files.

![Collage to present mobile and desktop version](docs/0_main-image.webp)

## Summary

- [Features](#features)
- [Requirements](#requirements)
- [Installation](#installation)
- [Project structure](#project-structure)
- [Uninstalling](#uninstalling)
- [What could be improved](#what-could-be-improved)
- [Licence](#licence)
- [Screenshots](#screenshots)

## Features

- **Slate design system** — cohesive palette based on Tailwind CSS slate/blue tokens
- **Card-based board** — rounded cards with subtle shadows and hover lift
- **Sticky header** — always-visible navigation bar
- **Modern forms & buttons** — consistent inputs, focus rings, dropdown panels
- **Table list views** — clean task/project lists with flexbox header controls
- **Accordion sections** — animated pure-CSS expand/collapse indicators
- **Wiki plugin support** — styled for [funktechno/kanboard-plugin-wiki](https://github.com/funktechno/kanboard-plugin-wiki)
- **Image slideshow** — modernized lightbox overlay
- **Responsive** — works on mobile (≤ 768 px) with stacked layout

## Requirements

- Kanboard ≥ 1.2.0
- No build step required — a single CSS file

## Installation

1. Clone or copy the `LumenBoardTheme/` folder into Kanboard's `plugins/` directory.
2. Reload Kanboard.

For further questions, see official documentation : https://docs.kanboard.org/v1/admin/plugins/

## Project structure

```
LumenBoardTheme/
  Plugin.php          ← Kanboard plugin entry point
  Assets/
    css/
      theme.css       ← single CSS file served by Kanboard
  Template/
    css.php           ← template hook that injects the stylesheet
  README.md
```

## Uninstalling

Disable the plugin by uninstalling it from Kanboard → **Settings → Plugins**.  
No core files are modified. No residual effect after disabling.

## What could be improved

- **Dark mode** — the CSS variable system is designed to support it; a `@media (prefers-color-scheme: dark)` block just needs to be filled in (see section 20 in `theme.css`).
- **Full mobile board** — the kanban board itself scrolls horizontally on small screens; native Kanboard markup makes a fully responsive board layout complex.
- **Tailwind build pipeline** — the current theme is hand-written CSS; a Tailwind/PostCSS workflow would make it easier to maintain consistency at scale.
- **PHP template overrides** — some UI elements (e.g. board column headers) could be further customized by overriding Kanboard's PHP templates rather than fighting CSS specificity.
- **More plugin support** — only the Wiki plugin is explicitly styled; other popular plugins (time tracking, budget, etc.) may need additional rules.

## Licence
### MIT
Take a look at [LICENSE](./LICENSE).

## Screenshots
### Desktop

![Dashboard (desktop)](docs/desktop-screenshot__controller=DashboardController&action=show.png)

![Project overview (desktop)](docs/desktop-screenshot__controller=ProjectOverviewController&action=show&project_id=1&search=statusopen.png)

![Project modal (desktop)](docs/desktop-screenshot__controller=ProjectOverviewController&action=show&project_id=1&search=statusopen_modal.png)

![Board view (desktop)](docs/desktop-screenshot__controller=BoardViewController&action=show&project_id=1.png)

### Mobile

![Dashboard (mobile)](docs/mobile-screenshot___controller=DashboardController&action=show%28iPhone%20SE%29.png)

![Project overview (mobile)](docs/mobile-screenshot___controller=ProjectOverviewController&action=show&project_id=1&search=statusopen%28iPhone%20SE%29.png)

![Board view (mobile)](docs/mobile-screenshot___controller=BoardViewController&action=show&project_id=1%28iPhone%20SE%29.png)
