# Portfolio CPT — WordPress Plugin

A clean, well-structured WordPress plugin that registers a custom **Project** post type, saves custom meta fields via the `save_post` hook, and exposes a public REST API endpoint.

Built as a portfolio piece to demonstrate WordPress plugin development best practices.

---

## Features

- Custom post type `pcpt_project` with full Gutenberg and REST API support
- Meta box with three custom fields: **Client Name**, **Live URL**, **Year Completed**
- Proper `save_post` implementation with nonce verification, capability checks, and sanitization
- Custom REST endpoint: `GET /wp-json/portfolio-cpt/v1/projects`
- Namespaced PHP classes (`PortfolioCPT\`) — no global scope pollution
- Follows [WordPress Coding Standards](https://developer.wordpress.org/coding-standards/wordpress-coding-standards/)

---

## File Structure

```
mansour-portfolio-cpt/
├── mansour-portfolio-cpt.php   # Plugin entry point
└── includes/
    ├── class-post-type.php     # CPT registration
    ├── class-meta-box.php      # Meta box + save_post hook
    └── class-rest-endpoint.php # Custom REST route
```

---

## Installation

1. Clone or download this repository into your `wp-content/plugins/` directory:
   ```bash
   git clone https://github.com/mansour-ndiaye/portfolio-cpt.git
   ```
2. Activate the plugin from **Plugins → Installed Plugins** in your WordPress admin.

---

## REST API

**Endpoint:** `GET /wp-json/portfolio-cpt/v1/projects`

**Query params:**
| Param | Default | Description |
|-------|---------|-------------|
| `per_page` | `10` | Number of results per page |
| `page` | `1` | Page number |

**Response headers:**
- `X-WP-Total` — total number of published projects
- `X-WP-TotalPages` — total number of pages

**Example response:**
```json
[
  {
    "id": 42,
    "title": "Landing Page — BrandX",
    "excerpt": "High-converting D2C landing page with Stripe integration.",
    "url": "https://yoursite.com/projects/brandx/",
    "thumbnail": "https://yoursite.com/wp-content/uploads/brandx.jpg",
    "client_name": "BrandX",
    "project_url": "https://brandx.com",
    "year": 2024
  }
]
```

---

## Why save_post?

The `save_post` hook is used to persist custom meta whenever a post is saved — whether from the classic editor, Gutenberg, a REST API call, or a bulk action. This implementation:

- Skips autosaves to avoid unnecessary writes
- Verifies a nonce to prevent CSRF attacks
- Checks `current_user_can()` before writing
- Validates the post type to avoid unintended side effects
- Sanitizes every input before storing it (`sanitize_text_field`, `esc_url_raw`, `absint`)

---

## Requirements

- WordPress 6.0+
- PHP 8.0+

---

## Author

**Mansour Ndiaye** — WordPress Developer  
[mansourndiaye237@gmail.com](mailto:mansourndiaye237@gmail.com)
