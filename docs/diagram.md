Roome - Sequenzdiagramm des Entwicklungs-Flows
Dieses Diagramm visualisiert den lokalen Interaktionsfluss der Anwendung Roome (Laravel/Vue/Inertia.js), gestartet mit npm run dev.
```mermaid
sequenceDiagram
    title Lokaler Entwicklungs-Flow (npm run dev) 🚀
    participant Dev as Entwickler
    participant CLI as Terminal/CLI
    participant Laravel as Laravel Dev Server (8000)
    participant Vite as Vite Hot-Reload Server
    participant Browser as Browser/Client

    %% 1. Starten der Umgebung
    Dev->>CLI: npm run dev
    Note over CLI: Startet zwei Prozesse parallel
    CLI->>Laravel: Starte PHP-Server ([http://127.0.0.1:8000](http://127.0.0.1:8000))
    CLI->>Vite: Starte Vite Hot-Reload Server
    
    %% 2. Initialer Seitenaufruf (Inertia.js Entry Point)
    Browser->>Laravel: Initialer GET Request (z.B. /)
    activate Laravel
    Note over Laravel: Route über web.php auflösen
    Laravel->>Laravel: Render Inertia Root-Layout
    
    Laravel->>Browser: Sende app.blade.php (Inertia Root)
    deactivate Laravel
    
    %% 3. Laden des Frontend-Bundles
    Note over Browser: app.blade.php enthält Vite-Tags
    Browser->>Vite: Lade Vue-App Assets (app.ts)
    Vite-->>Browser: Sende gebundelte JS/CSS
    
    %% 4. Rendering und Backend-Interaktion (Beispiel)
    Note over Browser: Vue-App (Welcome.vue) wird initialisiert
    
    opt Benutzer führt eine Aktion durch (z.B. Raum speichern)
        Browser->>Laravel: API Request (POST an z.B. /api/rooms)
        activate Laravel
        Note over Laravel: RoomController.php verarbeitet Request
        Laravel->>Laravel: Speichere Daten (Model/DB Migration)
        Laravel-->>Browser: Sende Inertia Response/JSON
        deactivate Laravel
    end
    
    %% 5. Hot-Reload-Funktion
    Dev->>Vite: Vue/JS/CSS-Datei ändern
    Vite-->>Browser: Sende Hot-Update-Signal
    Note over Browser: Automatische Aktualisierung des Frontends
```
