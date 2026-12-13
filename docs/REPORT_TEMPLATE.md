# Raport de proiect final - Tema 8
## Stație meteo și arhivă climatică

**Student:** Ivanov Stanislav  
**Grupa:** IT2401  
**Facultatea:** Economie, Inginerie și Științe Aplicate  
**Disciplina:** Programare Web II  
**Tema:** 8 - Stație meteo și arhivă climatică

## Adnotare
Proiectul prezintă dezvoltarea unei aplicații web pentru monitorizarea condițiilor meteorologice și păstrarea unei arhive climatice. Sistemul preia date prin serviciul Open-Meteo, le stochează într-o bază de date relațională și oferă instrumente de analiză, comparare și configurare a alertelor.

**Cuvinte-cheie:** PHP, MySQL, meteorologie, arhivă climatică, Open-Meteo, API REST, MVC.

## Abstract
The project describes a web application for weather monitoring and climate data archiving. It retrieves weather data from Open-Meteo, stores observations in a relational database and provides tools for analysis, comparison and threshold-based alerts.

**Keywords:** PHP, MySQL, meteorology, climate archive, Open-Meteo, REST API, MVC.

## Introducere
Scopul proiectului este realizarea unei aplicații web care centralizează date meteorologice pentru mai multe localități. Obiectivele sunt preluarea datelor printr-un API extern, arhivarea citirilor, calcularea indicatorilor meteorologici, compararea cu normele climatice și notificarea utilizatorilor în cazul depășirii pragurilor definite.

## 1. Analiza domeniului
Descrie temperatura aerului, umiditatea relativă, presiunea, viteza vântului, precipitațiile, temperatura resimțită și punctul de rouă. Explică faptul că Open-Meteo furnizează date meteorologice pentru coordonate geografice.

### 1.1 Temperatura resimțită
Pentru temperaturi scăzute se poate aplica formula wind chill, iar pentru temperaturi ridicate indicele heat index. Aplicația utilizează formule aproximative în funcție de temperatură, umiditate și viteza vântului.

### 1.2 Punctul de rouă
Se utilizează aproximația Magnus:
γ = ln(RH/100) + aT/(b+T)
Td = bγ/(a-γ), unde a=17,625 și b=243,04 °C.

### 1.3 Agregări
Pentru o zi se calculează minimul, maximul și media temperaturii, media umidității și suma precipitațiilor. Normele climatice sunt comparate cu valorile observate prin diferența ΔT = T_observată − T_normă.

## 2. Specificarea cerințelor
Actori: vizitator, utilizator autentificat și administrator. Cerințe funcționale: autentificare, administrarea localităților, actualizare meteo, arhivare, import/export, alerte și acces API. Cerințe nefuncționale: securitate, disponibilitate, responsivitate, mentenabilitate și performanță.

## 3. Proiectarea
Arhitectura utilizează MVC: front controller primește cererile, Router selectează controllerul, Repository comunică cu baza de date prin PDO, iar view-urile prezintă rezultatele. Baza de date conține utilizatori, localități, citiri, agregări zilnice, norme, alerte, evenimente și tokenuri remember-me.

## 4. Implementarea
Prezintă structura directoarelor, capturi din dashboard, localități, arhivă, autentificare, import și API. Explică integrarea Open-Meteo, algoritmii WeatherCalculator, tranzacțiile și validarea datelor.

## 5. Securitatea
Include tabelul din `docs/OWASP-AUDIT.md`, descrie CSRF, PDO prepared statements, password_hash, tokenuri hash-uite, rate limiting și antetele HTTP.

## 6. Testarea și publicarea
Rulează `composer install` și `vendor/bin/phpunit`. Testează endpoint-urile în Postman cu Bearer token. Descrie instalarea bazei de date, configurarea `.env` și pornirea serverului local. Adaugă capturi reale ale rezultatelor.

## Concluzii
Aplicația demonstrează integrarea tehnologiilor PHP moderne cu un serviciu meteorologic extern și oferă funcții de colectare, arhivare și analiză a datelor. Dezvoltări posibile: prognoze pe termen lung, hărți interactive și notificări prin email.

## Bibliografie orientativă
1. PHP Manual, https://www.php.net/docs.php
2. PHP PDO, https://www.php.net/manual/en/book.pdo.php
3. Composer, https://getcomposer.org/doc/
4. PHPUnit, https://docs.phpunit.de/
5. Open-Meteo API, https://open-meteo.com/en/docs
6. OWASP Top 10, https://owasp.org/www-project-top-ten/
7. OWASP Cheat Sheet Series, https://cheatsheetseries.owasp.org/
8. MySQL Reference Manual, https://dev.mysql.com/doc/
9. MDN Web Docs, https://developer.mozilla.org/
10. PHP-FIG PSR-12, https://www.php-fig.org/psr/psr-12/

## Anexe
Script SQL, README, colecția Postman, diagrame și link Git.
