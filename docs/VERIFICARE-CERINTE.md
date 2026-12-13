# Verificarea cerințelor proiectului MeteoClima

Acest tabel descrie ce există în codul livrat și ce trebuie demonstrat pe calculatorul de dezvoltare. „Implementat în cod” nu înseamnă că funcția a fost deja verificată în mediul local cu baza de date a studentului.

| Cerință | Implementare / dovadă | Stare |
|---|---|---|
| PHP 8.4+ | `composer.json`, sintaxă PHP 8.4 (`array_any`) | Implementat; versiunea locală trebuie verificată |
| MySQL/MariaDB | `database/schema.sql` | Implementat |
| Composer și PSR-4 | `composer.json`, `vendor/autoload.php` | Implementat |
| PSR-12 | Fișierele PHP din proiect | Necesită rularea unui formatter/linter PSR-12 |
| Front controller și rutare | `public/index.php`, `src/Core/Router.php` | Implementat |
| MVC și Repository | `src/Controllers`, `src/Repositories`, `views` | Implementat |
| POO modern | `WeatherMetric` enum, `RepositoryInterface`, proprietăți `readonly`, `array_any` | Implementat |
| Minimum 6 tabele cu FK | `database/schema.sql` | 9 tabele, inclusiv `user_locations` |
| Relație many-to-many | `user_locations(user_id, location_id)` | Implementat și folosit la asocierea localităților |
| PDO, prepared statements și JOIN | Repository-uri și controllere | Implementat; necesită testare funcțională |
| Tranzacții | Importul CSV | Implementat |
| Paginare și sortare | `WeatherRepository::archive`, `ArchiveController` | Implementat pentru arhivă |
| Înregistrare/autentificare și roluri | `AuthController`; rolul admin poate adăuga localități | Implementare de bază; extindeți verificarea rolurilor pe toate operațiile administrative |
| Remember Me | `remember_tokens`, restaurare sesiune în `public/index.php`, revocare la logout | Implementat în cod; necesită test browser |
| PRG, validare și escapare | Controllere și `Security::e` | Parțial; repopularea tuturor formularelor trebuie completată |
| Upload securizat | MIME/dimensiune, nume aleator, stocare temporară în `storage/imports` în afara webroot | Implementat pentru import CSV; necesită testare cu fișiere invalide |
| Import/export | Import CSV, export CSV și JSON | Implementat |
| API REST | 5 endpoint-uri în `ApiController` | Implementat în cod |
| Autentificare API | Token Bearer stocat hash-uit | Implementat; necesită verificare în Postman |
| Actualizare Fetch | `/dashboard/weather`, sesiune autentificată, răspuns JSON | Implementat; nu mai depinde de token Bearer în dashboard |
| API extern prin cURL | `OpenMeteoService` | Implementat; necesită verificare cu internet disponibil |
| CSRF, antete, `.env`, rate limit și jurnalizare | `Security`, `RateLimiter`, `.env.example`, controllere | Implementare de bază; necesită audit și testare |
| Alerte meteo | CRUD al regulilor, evaluare și `alert_events` | Implementat în cod |
| Teste PHPUnit | `tests/WeatherCalculatorTest.php` | 18 teste scrise; trebuie rulate în mediul local |
| Analiză statică | Nu este configurată în pachet | De completat |
| Publicare reproductibilă | `docker-compose.yml` | Configurație inclusă; Docker nu a fost verificat |
| Git cu minimum 20 commit-uri distribuite în timp | Istoricul Git nu este inclus în ZIP | Trebuie verificat în depozitul real |

## Verificări obligatorii înainte de predare

1. Confirmă PHP 8.4+ și extensiile `pdo_mysql`, `curl`, `mbstring`, `fileinfo`, `dom` și `xmlwriter`.
2. Configurează `.env` cu o cheie aleatorie și datele bazei de date.
3. Rulează `php database/migrate.php`.
4. Rulează `vendor/bin/phpunit`.
5. Testează în browser înregistrarea, autentificarea, Remember Me, rolurile, localitățile, alertele, importul/exportul și tema întunecată.
6. Generează un token API și verifică cele cinci endpoint-uri în Postman.
7. Testează Fetch cu sesiune autentificată și fără sesiune.
8. Testează Docker și documentează publicarea.
9. Verifică istoricul Git real. Nu genera commit-uri retroactive doar pentru a completa numărul.

Nu declara proiectul conform 100% până când verificările de mai sus nu sunt executate și documentate.
