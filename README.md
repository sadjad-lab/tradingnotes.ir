# tradingnotes.ir — Negaresh Moamelegar WordPress theme

Custom WordPress theme for **[tradingnotes.ir](https://tradingnotes.ir)** («نگرش معامله‌گر»), a Persian financial-education site
(stock market, crypto, technical analysis, funds, trader psychology).

قالب اختصاصی وردپرس سایت نگرش معامله‌گر؛ صفحه‌ها با یک صحنه‌ی تیره شروع می‌شوند و متن روی زمینه‌ی روشن خوانده می‌شود؛ راست‌به‌چپ و فارسی‌محور.

## Highlights
- Every page opens on a dark "stage"; long text is read on a light surface. Blue base, warm orange accent, thin/heavy contrast from one variable font.
- Homepage signature: a glass lens (plain canvas, no library) that turns a noisy chart into a clear trend; still when the visitor prefers reduced motion.
- RTL-first, self-hosted Vazirmatn variable font, Jalali dates and Persian numerals.
- Templates: home, article (contents + latest + referral sidebars), topic hubs, category archives, contact, WooCommerce wrappers, 404.
- Preserves all content, URLs and Rank Math SEO output; hub pages read Elementor's saved data instead of rendering old widgets.
- Accessibility basics: skip link, one `h1` per page, focus styles, reduced-motion support.

## Layout
| Path | Purpose |
|---|---|
| `theme/` | The theme (copied to `wp-content/themes/negaresh/` on the host) |
| `theme/templates/` | Hub and contact page templates |
| `theme/inc/ads.php` | Sidebar referral/ad boxes |
| `.cpanel.yml` | cPanel Git deployment task (copies only `theme/`) |

## Deploy
1. Change files in `theme/`, commit, push to `main`.
2. cPanel › Git™ Version Control › Manage › *Update from Remote*, then *Deploy HEAD Commit*.
3. Purge the LiteSpeed cache and check the guest view (LiteSpeed combines/minifies CSS and JS for visitors).

Database, uploads and plugins are never part of this repository or its deployment.

## Security notes
This repository holds theme code only. Never commit backups, database dumps, `wp-config.php`, credentials, audit reports or screenshots
(`.gitignore` blocks the common cases).

## License
All rights reserved © tradingnotes.ir
