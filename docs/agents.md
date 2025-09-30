# Developer Guide / Agents für das Projekt

Dieses Dokument richtet sich an Entwickler, die am Raumplaner arbeiten. Es enthält alle technischen Details, Pakete, Skripte, Projektstruktur sowie Hinweise für Hot Reload, Tests und CI/CD.

---

## 👩‍💻 Entwickler Agent (Developer)

### 🔹 Aufgaben
- Implementierung von Features in Laravel + Vue + Inertia.js
- Erstellung von Unit- und Integrationstests
- Nutzung von Git & CI/CD-Pipelines
- Sicherstellung von Codequalität (Linting, Static Analysis)
- Verwaltung von Abhängigkeiten (Composer, NPM)

---

## ⚙️ Systemvoraussetzungen
- PHP >= 8.2
- Composer
- Node.js (LTS empfohlen)
- NPM

---

## 📦 Composer Dependencies

**Require**
- `php` ^8.2 → PHP Runtime
- `laravel/framework` ^12.0 → Laravel Core
- `inertiajs/inertia-laravel` ^2.0 → Inertia-Laravel Adapter
- `laravel/tinker` ^2.10.1 → CLI Tools / Testing

**Require-dev**
- `roave/security-advisories` → Sicherheitswarnungen
- `fakerphp/faker` → Dummy-Daten für Tests
- `laravel/pail` → Entwicklungs-Tools
- `laravel/pint` → Code Linter
- `laravel/sail` → Docker Dev Environment
- `mockery/mockery` → Mocking für Tests
- `nunomaduro/collision` → Exception Handling in CLI
- `phpunit/phpunit` → Unit-Testing

---

## 📦 NPM Dependencies

**Dependencies**
- `vue` ^3.5.22 → Frontend Framework
- `vue-loader` ^17.4.2 → Vue-Komponenten Loader
- `@inertiajs/inertia` ^0.11.1 → Core Inertia
- `@inertiajs/vue3` ^2.2.3 → Inertia Vue3 Adapter
- `@vitejs/plugin-vue` ^6.0.1 → Vite Plugin für Vue

**DevDependencies**
- `vite` ^7.0.4 → Dev Server / Bundler
- `laravel-vite-plugin` ^2.0.0 → Laravel Vite Integration
- `tailwindcss` ^4.0.0 → CSS Framework
- `@tailwindcss/vite` ^4.0.0 → Tailwind Vite Plugin
- `npm-run-all` ^4.1.5 → Parallel/Sequenzielles NPM Script Management
- `concurrently` ^9.0.1 → Parallel Commands
- `axios` ^1.11.0 → HTTP Requests
- `typescript` ^5.9.2 → TypeScript Compiler
- `@types/node` ^24.6.0 → Node.js Typdefinitionen für TypeScript


---

## 🏃 NPM Scripts

| Script | Funktion |
|--------|----------|
| `npm run dev` | Startet Frontend (Vite) und Backend (Laravel) parallel |
| `npm run build` | Baut die Produktionsversion des Frontends mit Vite |
| `npm run start:frontend` | Startet nur den Vite Dev-Server für Vue |
| `npm run start:backend` | Startet nur das Laravel Backend (`php artisan serve`) |

---

## 🗂 Projektstruktur

```
roome/                     # Root-Verzeichnis des Projekts
├─ app/                    # Laravel App-Verzeichnis
│  ├─ Console/
│  ├─ Exceptions/
│  ├─ Http/
│  │  ├─ Controllers/      # Controller z.B. RoomController.php
│  │  └─ Middleware/
│  ├─ Models/              # Models, z.B. Room.php
│  └─ Providers/
├─ bootstrap/
├─ config/
├─ database/
│  ├─ factories/
│  ├─ migrations/          # z.B. 2025_09_30_create_rooms_table.php
│  └─ seeders/
├─ docs/                   # Dokumentationen
├─ public/
│  ├─ index.php            # Einstiegspunkt Laravel
│  └─ vite.svg             # Beispiel-Assets
├─ resources/
│  ├─ css/
│  │  └─ app.css
│  ├─ js/
│  │  ├─ app.ts            # Inertia + Vue Bootstrap
│  │  └─ Pages/            # Vue Komponenten (Inertia Seiten)
│  │      └─ Welcome.vue
│  └─ views/
│      └─ app.blade.php    # Inertia Root-Layout
├─ routes/
│  └─ web.php              # Laravel Web-Routes
├─ tests/
│  ├─ Feature/
│  └─ Unit/
├─ .env
├─ composer.json
├─ package.json
├─ vite.config.js
└─ README.md
```

---

## 🔄 Entwicklungshinweise
- Hot Reload für Vue-Komponenten läuft über Vite automatisch
- Laravel-Routen können direkt Inertia-Seiten rendern
- Unit-Tests: PHPUnit / Pest
- Frontend-Tests: Jest / Vitest
- Codequalität: Linting + Laravel Pint
- CI/CD: Automatisierte Tests und Deployment vorbereiten

---

## 📌 Tipps
- Nach neuen Dependencies immer `npm install` oder `composer install` ausführen
- Änderungen an Vue-Seiten erscheinen sofort dank Hot Reload
- Verwende Git Feature Branches für neue Features / Bugfixes
- Nutze in jeden Commit die GitHub Issuse Nummer
