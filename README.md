# SecondSite

<p align="center">
  <img src="screenshot.png" alt="SecondSite Screenshot" width="800">
</p>

A modern WordPress site built with the Roots stack — Bedrock for project structure and Sage for theme development.

## Overview

SecondSite is a demo/prototype WordPress installation showcasing modern WordPress development practices using:

- **Bedrock** — Composer-based WordPress boilerplate with improved security and configuration management
- **Sage 11** — Modern WordPress starter theme with Tailwind CSS, Vite, and Blade templating
- **Laravel Valet** — Local development environment with SSL and `.test` TLD

## Tech Stack

| Component | Version |
|-----------|---------|
| WordPress | 6.9.1 |
| PHP | 8.3+ |
| Theme | Sage 11.0.2 |
| CSS Framework | Tailwind CSS |
| Build Tool | Vite |
| Local Dev | Laravel Valet |

## Project Structure

```
secondsite/
├── config/           # Environment-specific configuration
├── web/
│   ├── app/          # Themes, plugins, mu-plugins, uploads
│   │   └── themes/
│   │       └── swiss/             # Sage theme
│   ├── wp/           # WordPress core (managed by Composer)
│   └── wp-config.php # Bedrock configuration
├── vendor/           # Composer dependencies
├── composer.json     # PHP dependencies
└── .env              # Environment variables (not in git)
```

## Theme: Swiss

The custom Sage theme is located at `web/app/themes/swiss/` and includes:

- Blade templating engine
- Tailwind CSS for styling
- Vite for hot module replacement and asset building
- Modern JavaScript with ES modules

## Getting Started

### Prerequisites

- PHP 8.1+
- Composer
- Node.js & npm
- Laravel Valet (recommended)

### Installation

```bash
# Clone the repository
git clone git@github.com:bennett-wenmark/secondsite.git
cd secondsite

# Install PHP dependencies
composer install

# Set up environment
cp .env.example .env
# Edit .env with your database credentials

# Install theme dependencies
cd web/app/themes/swiss
npm install

# Build assets
npm run build

# Or start development server
npm run dev
```

### Local Development

```bash
# Link with Laravel Valet (from web/ directory)
cd web
valet link secondsite

# Access at https://secondsite.test
```

## Bedrock

This project is built on [Bedrock](https://roots.io/bedrock/), a WordPress boilerplate that provides:

- Dependency management with Composer
- Environment-specific configuration
- Environment variables with Dotenv
- Improved security with web root isolation
- Autoloader for mu-plugins

Learn more at [roots.io/bedrock](https://roots.io/bedrock/).

---

## Changelog

### 2026-02-28
- Initial setup with Bedrock and Sage
- Created Swiss theme
- Laravel Valet configuration
- Theme development with Tailwind CSS
- First working prototype
- Added project README with screenshot placeholder
- Initial GitHub repository setup
