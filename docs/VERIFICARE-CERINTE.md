# Verificarea cerințelor proiectului

| Cerință din enunț | Fișier / dovadă | Stare |
|---|---|---|
| PHP 8.4+ | composer.json | Necesită verificare pe calculator |
| MySQL/MariaDB | database/schema.sql | Implementat |
| Composer PSR-4 | composer.json | Implementat |
| PSR-12 | toate fișierele PHP | De verificat cu PHP-CS-Fixer |
| Front controller + rutare | public/index.php, src/Core/Router.php | Implementat |
| MVC + Repository | src/Controllers, src/Repositories, views | Implementat |
| Enum/interfață/readonly | WeatherMetric, RepositoryInterface, constructor properties | Implementat |
| Property hooks / array_* / pipe | Necesită adăugare/validare specifică PHP 8.4+ | De completat |
| Minimum 6 tabele | database/schema.sql (8 tabele) | Implementat |
| Many-to-many | Nu este naturală pentru modelul meteo; trebuie adăugată relație justificată (ex. user_location) | De completat |
| Tranzacție | import CSV și alert events | Implementat |
| JOIN, paginare, sortare | JOIN la listarea localităților; sortare | Paginarea trebuie extinsă |
| remember me sigur | token random + hash | Implementare inițială; validare automată cookie trebuie completată |
| PRG, filter_var, escapare | controllere și Security::e | Parțial |
| Upload securizat | import CSV MIME/size | Parțial; mutare/stocare sigură și verificare extensie de completat |
| Import/export CSV/JSON | CSV import/export | JSON de completat |
| 5 endpoint-uri REST | ApiController | Implementat |
| Token API | hash SHA-256 | Implementat |
| Fetch dinamic | grafic JS din date server-side | Fetch AJAX trebuie adăugat pentru cerința strictă |
| cURL extern | OpenMeteoService | Implementat |
| CSRF, headers, .env, rate limit, logs | Core + controllers | Implementat inițial |
| 15 teste PHPUnit | tests/WeatherCalculatorTest.php | 15 teste |
| Publicare reproductibilă | docker-compose.yml | Necesită testare locală |

## Observație
Pachetul este un starter complet și extins, dar unele cerințe avansate sunt marcate explicit „de completat”. Nu declara proiectul conform 100% până nu sunt implementate și demonstrate toate punctele din tabel. În special: many-to-many justificată, remember-me complet, upload fișier în afara webroot, import/export JSON, fetch AJAX, paginare, roluri aplicate pe fiecare acțiune și publicare Docker verificată.
