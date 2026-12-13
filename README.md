# MeteoClima - Tema 8

Aplicație PHP 8.4+ pentru monitorizare meteo și arhivă climatică.

## Cerințe
- PHP 8.4+ (extensii PDO, pdo_mysql, curl, mbstring, json)
- MySQL 8 / MariaDB
- Composer
- Git

## Instalare locală (XAMPP)
1. Instalează PHP 8.4+ și activează `pdo_mysql`, `curl`, `mbstring` în `php.ini`.
2. Copiază folderul în `C:\xampp\htdocs\Ivanov_Stanislav_Proiect_Final_Tema8`.
3. Importă o singură dată `database/schema.sql` în phpMyAdmin. Apoi importă `database/seed.sql` (script idempotent) sau folosește baza deja existentă. Nu reimporta schema peste tabele existente.
4. Copiază `.env.example` în `.env` și completează datele bazei.
5. În terminal, din folderul proiectului: `composer install`, apoi `php database/migrate.php` pentru migrațiile incrementale.
6. Rulează `php -S localhost:8000 -t public` din rădăcina proiectului sau configurează Apache cu document root `public/`.
7. Deschide `http://localhost:8000`.
8. Cont demo: `admin@meteoclima.local` / `Admin123!` (schimbă parola după prima autentificare). Dacă ai deja utilizatori în baza de date, folosește contul existent.

## Funcționalități
- MVC, front controller, rutare parametrizată și Repository PDO.
- Înregistrare/autentificare, roluri admin și utilizator, sesiuni, remember-me cu token hash-uit.
- Localități, preluare Open-Meteo prin cURL, arhivare și agregări zilnice/lunare.
- Calcul temperatură resimțită (wind chill / heat index) și punct de rouă.
- Norme climatice și alerte configurabile.
- Import/export CSV și JSON; upload CSV cu validare MIME/dimensiune.
- API REST cu token Bearer, endpoint-uri GET/POST și răspunsuri HTTP; verificarea Fetch din dashboard folosește sesiunea autentificată.
- CSRF, antete de securitate, limitare încercări login, jurnalizare.
- Teste PHPUnit pentru calculele meteo și cazuri-limită.

## API
Header: `Authorization: Bearer <api_token>`
- `GET /api/v1/locations`
- `GET /api/v1/weather?location_id=1`
- `GET /api/v1/archive?location_id=1`
- `GET /api/v1/alerts`
- `POST /api/v1/alerts` JSON: `{"location_id":1,"metric":"temperature","operator":">","threshold":30}`

## Git: istoricul real de 20+ commit-uri
Istoricul nu se simulează. Inițializează Git la început și fă commit după fiecare etapă de lucru:
`git init`, `git add .`, `git commit -m "E1: structura initiala"`.
Apoi creează commit-uri separate pentru analiză, schema DB, autentificare, CRUD localități, integrare API, arhivare, algoritmi, alerte, import/export, securitate, API, teste, raport și corecturi. Pentru cerința profesorului, commit-urile trebuie distribuite în timp, nu generate toate retroactiv.

## Publicare reproductibilă
Se poate rula local cu serverul PHP integrat sau în Docker. Pentru producție setează `APP_ENV=production`, `APP_DEBUG=false`, HTTPS, secrete puternice și permisiuni restrictive pentru `storage/`.
