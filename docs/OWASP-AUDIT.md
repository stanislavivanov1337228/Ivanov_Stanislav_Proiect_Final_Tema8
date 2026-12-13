# Audit OWASP Top 10:2025 - MeteoClima

| Cod | Risc analizat | Măsură implementată | Fișier / verificare |
|---|---|---|---|
| A01 Controlul defectuos al accesului | Acces la resurse fără autentificare | Verificarea sesiunii la operații sensibile; roluri admin/user în model | Controllers; testare manuală |
| A02 Configurări nesigure | Antete lipsă, debug activ | Antete CSP, nosniff, frame deny; APP_DEBUG dezactivat în producție | public/index.php, Core/Security.php |
| A03 Lanțul de aprovizionare software | Dependențe vulnerabile | Composer lock, dependențe limitate și audit periodic `composer audit` | composer.json |
| A04 Defecțiuni criptografice | Parole/tokenuri stocate în clar | password_hash, SHA-256 pentru tokenuri aleatoare; HTTPS în producție | AuthController, AccountController |
| A05 Injecții | SQL injection și XSS | PDO prepared statements și htmlspecialchars | Repositories, Security.php |
| A06 Proiectare nesigură | Lipsa limitelor operaționale | Validare de domeniu, limite upload, rate limit login | Controllers, RateLimiter |
| A07 Defecțiuni de autentificare | Brute force și sesiuni fixe | password_verify, limitare încercări, session_regenerate_id, cookie HttpOnly | AuthController |
| A08 Integritatea software și a datelor | Importuri nevalidate | MIME allowlist, tranzacție, validare structură CSV; token CSRF | ArchiveController |
| A09 Jurnalizare și alertare deficitare | Erori nedetectate | error_log pentru excepții și autentificări eșuate; evenimente de alertă | public/index.php, AlertService |
| A10 Tratarea greșită a condițiilor excepționale | Erori ascunse sau răspunsuri incoerente | try/catch/rollback, handler global și mesaje controlate | Services, public/index.php |

Notă: auditul trebuie verificat și completat cu dovezi din testarea efectivă înainte de predare. OWASP este un proces de verificare, nu o bifă decorativă.
