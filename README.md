# SharePulse

**Fast, lightweight, 100% free social sharing buttons for WordPress.**

No paywalls. No "Pro" tier. No external icon fonts. No tracking scripts. Every feature is unlocked out of the box.

![WordPress](https://img.shields.io/badge/WordPress-6.0%2B-21759b?logo=wordpress&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.0%2B-777bb4?logo=php&logoColor=white)
![License](https://img.shields.io/badge/License-GPL--2.0--or--later-green.svg)

---

## Features

- **12 Social Networks (Inline SVGs):** Facebook, X, LinkedIn, Pinterest, WhatsApp, Reddit, Viber, Telegram, Threads, Bluesky, Email, and Copy Link.
- **5 Display Positions:**
  - Inline content (above, below, or both)
  - Floating sidebar (left or right edge)
  - Fly-in box (bottom-left or bottom-right, scroll-triggered)
  - Popup modal (exit-intent or scroll-triggered)
  - On-media image overlays (hover/focus reveal with min width/height thresholds)
- **Full Design Controls:** Rounded, flat, outline, and pill/circle presets; sizes; spacing; alignment; hover animations; optional custom brand and hover colors; per-position hide-on-mobile toggles.
- **Async Cached Share Counts:** Non-blocking AJAX endpoint with WordPress transient caching (Pinterest, Reddit, and optional Facebook App ID/Secret).
- **Native WordPress Integrations:** Dynamic Gutenberg block (`sharepulse/share-buttons`), `[sharepulse]` shortcode, custom post type targeting, and optional WooCommerce product page placement.
- **Privacy & Performance First:** Pure share-intent URLs, zero third-party scripts loaded on page load, zero build step required.

---

## Installation

### From GitHub Releases (Recommended)
1. Download the latest `sharepulse.zip` from the **Releases** page.
2. In WordPress, go to **Plugins → Add New → Upload Plugin**.
3. Upload `sharepulse.zip`, click **Install Now**, and activate **SharePulse**.
4. Configure everything under **Settings → SharePulse**.

### Manual / Local Development
```bash
git clone https://github.com/sharepulse/sharepulse.git
cp -r sharepulse /path/to/wordpress/wp-content/plugins/sharepulse
```
Then activate **SharePulse** in **Plugins**.

---

## Usage

### Shortcode
```text
[sharepulse]
[sharepulse networks="facebook,x,linkedin,copy" style="circle" counts="true"]
```

### Gutenberg Block
Insert the **SharePulse Share Buttons** block from the **Widgets** category in the block editor.

---

## Creating a Release

This repository includes an automated GitHub Actions release workflow (`.github/workflows/release.yml`). To publish a new release:

1. Update the version in `sharepulse.php`, `readme.txt`, and `CHANGELOG.md`.
2. Commit your changes and push a matching tag:
   ```bash
   git tag v1.0.1
   git push origin v1.0.1
   ```
3. GitHub Actions will automatically build a clean `sharepulse.zip` (excluding `.git`, `.github`, and dev files via `.gitattributes`) and attach it to a new GitHub Release.

---

## Development & Checks

Run PHP syntax checks locally:
```bash
find . -name '*.php' -not -path './.git/*' -exec php -l {} +
```

Validate `block.json`:
```bash
python3 -c 'import json; json.load(open("blocks/share-buttons/block.json"))'
```

---

## License

GPL-2.0-or-later. See [LICENSE](LICENSE).
