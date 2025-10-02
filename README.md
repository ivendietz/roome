# Roome - Raumplaner Web-App

Eine kleine Web-Anwendung, um Räume zu verwalten und später per Drag & Drop zu planen.  
Gebaut mit **Laravel 11 + Vue 3 + Inertia.js**.

---

## 🚀 Features (aktuell)
- Laravel als Backend (API + Routing)
- Vue 3 mit Inertia.js als Frontend
- Hot-Reload via Vite
- Beispielseite: `Welcome.vue`
- Parallel Dev-Server für Backend und Frontend über npm-Scripts
---

## 📦 Installation

### Voraussetzungen
- PHP >= 8.1
- Composer
- Node.js + npm

### Setup
```bash
# Repository klonen
git clone <repo-url>
cd roome

# Laravel installieren
composer install

# Environment
cp .env.example .env
php artisan key:generate

# Node Modules
# Zu beachten Windows Einstellung
npm install

# Dev Server starten
npm run dev
```

## 🧩 Struktur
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
├─ storage/
├─ tests/
│  ├─ Feature/
│  └─ Unit/
├─ .env
├─ composer.json
├─ package.json
├─ vite.config.js
└─ README.md
```
## 🔥 Entwicklung
- App läuft unter: http://127.0.0.1:8000
- Änderungen an Vue-Komponenten werden automatisch per Vite aktualisiert.

## 🛠 Empfohlene VSCode Plugins

Für eine bessere Entwicklungserfahrung mit Laravel + Vue + Inertia.js + TailwindCSS empfehlen wir folgende Plugins:

| Plugin | Funktion |
|--------|----------|
| **PHP Intelephense** | IntelliSense, Autocompletion und Linting für PHP |
| **Volar** | Vue 3 + TypeScript Unterstützung inkl. Syntax Highlighting und IntelliSense |
| **Tailwind CSS IntelliSense** | Autocomplete und Vorschau für Tailwind-Klassen |
| **ESLint** | Linting für JavaScript/TypeScript |
| **Prettier - Code Formatter** | Automatisches Formatieren des Codes |
| **GitLens** | Git-Historie, Blame-Infos und Versionierung direkt in VSCode |
| **Auto Close Tag** | Schließt HTML-/XML-Tags automatisch. |
| **Auto Rename Tag** | Benennt den passenden Tag beim Ändern mit um. |
| **DotENV** | Syntax-Highlighting und Vervollständigung für .env-Dateien. |
| **Laravel Blade Snippets** | Code-Ausschnitte für Laravel Blade Templates.|
| **Laravel Extra Intellisense** | Auto-Vervollständigung für Routen, Views und Config-Keys in Laravel. |
| **Vue VSCode Snippets** | Code-Ausschnitte für Vue-Komponenten. |
| **Vue** | 	Volle Sprachunterstützung, IntelliSense und Fehlerprüfung für .vue-Dateien. |
| **PHP Intelephense** | Schnelle IntelliSense, Navigation und Fehlerprüfung für PHP. |
| **Laravel goto view** | Direktes Springen von PHP-Code zur zugehörigen Blade-View-Datei. |