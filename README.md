# Ardian Tailwind Classic ⚡️

A high-performance, developer-centric WordPress classic theme starter. Built with **Tailwind CSS v4** and **Vite 8** for a blazing-fast modern development workflow.

## 🚀 Overview

Ardian Tailwind Classic is designed for developers who love the simplicity of WordPress classic themes but crave modern front-end tooling. It bridges the gap between traditional PHP templating and cutting-edge CSS/JS bundling.

### Key Features

- **Tailwind CSS v4:** Leverages the latest CSS-first configuration and lightning-fast engine.
- **Vite 8:** Modern build tool with near-instant Hot Module Replacement (HMR).
- **Developer First:** Terminal-inspired landing page and dark-mode aesthetic.
- **Self-Hosted Fonts:** Pre-configured with Lato and Playfair Display.
- **Smart Asset Pipeline:** Automatic cache-busting using `filemtime()` in WordPress.
- **Modular Structure:** Clean organization with `template-parts` for scalable development.

## 🛠 Prerequisites

Before you begin, ensure you have the following installed:

- **Node.js** (v20 or later)
- **PHP** (v7.4 or later)
- **WordPress** (v6.0 or later)
- **Composer** (Optional, for PHP dependencies)

## 📦 Installation

1. **Clone the repository** into your WordPress themes directory:
   ```bash
   cd wp-content/themes
   git clone https://github.com/ardiandev/ardian-tailwind-classic.git
   ```

2. **Install dependencies**:
   ```bash
   cd ardian-tailwind-classic
   npm install
   ```

3. **Activate the theme** in the WordPress Dashboard (`Appearance > Themes`).

## 💻 Development Workflow

The theme uses Vite to watch for changes in your CSS, JS, and PHP files.

### Start Developing
```bash
npm run dev
```
*This command runs Vite in watch mode. It will recompile your assets into the `dist/` folder whenever you save a file.*

### Build for Production
```bash
npm run build
```
*Optimizes and minifies your assets for the best production performance.*

## 📂 Project Structure

```text
ardian-tailwind-classic/
├── dist/                # Compiled assets (CSS, JS, Fonts)
├── src/
│   ├── assets/          # Raw assets like fonts and images
│   ├── css/             # Tailwind & custom CSS (app.css)
│   ├── js/              # Entry point for JavaScript (app.js)
│   └── index.js         # Vite entry point
├── template-parts/      # Reusable PHP template fragments
├── functions.php        # Theme setup & asset enqueuing
├── header.php           # Theme header template
├── footer.php           # Theme footer template
├── index.php            # Main template (Terminal Landing)
└── vite.config.js       # Vite configuration
```

## 🎨 Customizing Tailwind v4

Tailwind v4 uses a CSS-first configuration. You can customize your theme directly in `src/css/app.css`:

```css
@theme {
  --color-primary: #181C14;
  --color-secondary: #3C3D37;

  --font-sans: "Lato", ui-sans-serif, system-ui, sans-serif;
  --font-heading: "Playfair Display", ui-serif, Georgia, serif;
}
```

The theme is already configured to watch all `.php` files for utility classes via the `@source` directive in `src/css/app.css`.

## 📜 License

This project is licensed under the [GNU General Public License v2 or later](https://www.gnu.org/licenses/gpl-2.0.html).

---

Built with ❤️ by [Ardians](https://github.com/ardiandev)
