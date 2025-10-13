```mermaid
sequenceDiagram
    participant Dev as Entwicklung (Dev)
    participant GH as GitHub (CI-Server)

    Note over Dev, GH: Code Push auf 'main' oder Pull Request
    Dev-->>GH: Code-Commit
    
    create participant Backend as backend_tests
    GH->>Backend: Start Job (Tests Backend)

    create participant Frontend as frontend_tests
    GH->>Frontend: Start Job (Tests Frontend)

    activate Backend
    Backend->>Backend: Code-Style - Laravel Pint
    Backend->>Backend: Unit-Tests - PHPUnit
    Backend->>Backend: Code-Analyse - PHPStan
    deactivate Backend
    destroy Backend
    Backend->>GH: sendet Status

    activate Frontend
    Frontend->>Frontend: Code-Linter (ESLint)
    deactivate Frontend
    destroy Frontend
    Frontend->>GH: sendet Status

    alt Wenn Backend und Frontend erfolgreich
        create participant Feature as feature_tests
        GH->>Feature: Start Job (Integrations-Tests)
        activate Feature
        Feature->>Feature: Erstelle .env Datei
        Feature->>Feature: Migrate Database
        Feature->>Feature: Build Frontend
        Feature->>Feature: Feature Tests (PHPUnit)
        deactivate Feature
        destroy Feature
        Feature->>GH: sendet Status
        
        opt Wenn Feature Tests erfolgreich UND Push auf 'main'
            create participant Deploy as deploy
            GH->>Deploy: Start Job (Deployment-Vorbereitung & Deployment)
            activate Deploy
            Deploy->>Deploy: Clear Cache
            Deploy->>Deploy: Migrate Datebase
            Deploy->>Deploy: Build Frontend
            Deploy->>Prodoktiv App: Deploy auf Server
            deactivate Deploy
            destroy Deploy
            Deploy->>GH: Deployment abgeschlossen
        end

        GH-->>GH: Pipeline beendet
        GH-->>Dev: GibHub Erfolgsmeldung (E-Mail)

    else Wenn Fehler in Backend, Frontend oder Feature Tests
        GH-->>GH: Pipeline beendet
        GH-->>Dev: GibHub Fehlerbericht (E-Mail)
    end
```
