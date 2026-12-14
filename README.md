# MeteoClima – Aplicație de monitorizare meteo și arhivă climatică

**Tema 8 – Proiect individual**

MeteoClima este o aplicație web realizată în PHP, care permite vizualizarea informațiilor meteorologice pentru diferite localități și păstrarea datelor într-o arhivă climatică.

Aplicația oferă posibilitatea de a urmări evoluția vremii, de a consulta informațiile salvate și de a primi alerte în funcție de condițiile meteorologice.

## Tehnologii utilizate

Pentru realizarea proiectului au fost folosite următoarele tehnologii:

- PHP 8.4 sau o versiune mai nouă;
- MySQL / MariaDB pentru stocarea informațiilor;
- HTML, CSS și JavaScript pentru interfața aplicației;
- Composer pentru gestionarea dependențelor;
- PDO pentru conectarea la baza de date;
- Open-Meteo pentru obținerea datelor meteorologice.

## Funcționalitățile aplicației

În cadrul aplicației au fost implementate următoarele funcționalități:

- Înregistrarea și autentificarea utilizatorilor.
- Administrarea conturilor și diferențierea rolurilor.
- Adăugarea și gestionarea localităților.
- Preluarea informațiilor meteo prin intermediul serviciului Open-Meteo.
- Salvarea datelor meteorologice în baza de date.
- Consultarea arhivei și a valorilor agregate.
- Calcularea temperaturii resimțite și a punctului de rouă.
- Compararea datelor actuale cu valorile climatice normale.
- Configurarea alertelor meteorologice.
- Importul și exportul informațiilor în formatele CSV și JSON.
- Accesarea datelor prin intermediul unui API REST.

## Instalarea și pornirea aplicației

Pentru a porni aplicația pe calculator este necesar să fie instalate XAMPP, PHP 8.4 sau o versiune mai nouă și Composer.

1. Copiază folderul proiectului în directorul `htdocs` din XAMPP.
2. Creează fișierul `.env` folosind modelul din `.env.example`.
3. Completează datele de conectare la baza de date.
4. Instalează dependențele folosind comanda `composer install`.
5. Configurează baza de date conform fișierelor din directorul `database`.
6. Execută migrațiile cu comanda `php database/migrate.php`.
7. Pornește serverul local folosind comanda:

```bash
php -S localhost:8000 -t public
```

După pornirea serverului, aplicația poate fi accesată la adresa:

`http://localhost:8000`

Dacă baza de date conține deja tabelele și informațiile necesare, nu este nevoie să fie importată din nou schema.

## Interfața API

Aplicația pune la dispoziție un API REST pentru accesarea informațiilor despre localități, date meteorologice, arhivă și alerte.

Pentru accesul la endpoint-urile protejate se utilizează un token de autentificare transmis prin antetul HTTP `Authorization`.

## Testarea aplicației

Pentru verificarea funcționalității au fost realizate teste automate cu PHPUnit. Acestea verifică în special calculele meteorologice și tratarea unor situații-limită.

Proiectul include și fișiere pentru gestionarea bazei de date, configurarea mediului de lucru și pornirea aplicației.

## Autor

**Student:** Ivanov Stanislav  
**Grupa:** IT2501  
**Proiect:** MeteoClima – Tema 8
