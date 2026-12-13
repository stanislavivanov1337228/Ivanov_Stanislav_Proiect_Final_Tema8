<?php
declare(strict_types=1);
namespace App\Core;
final class Security {
 public static function e(?string $value): string {return htmlspecialchars($value ?? '',ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}
 public static function csrfToken(): string {return $_SESSION['_csrf'] ??= bin2hex(random_bytes(32));}
 public static function verifyCsrf(): void {
  $sent=$_POST['_csrf'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
  if(!is_string($sent)||!hash_equals($_SESSION['_csrf'] ?? '',$sent)){http_response_code(419);exit('Token CSRF invalid.');}
 }
 public static function headers(): void {
  header('X-Content-Type-Options: nosniff'); header('X-Frame-Options: DENY');
  header('Referrer-Policy: strict-origin-when-cross-origin');
  header("Content-Security-Policy: default-src 'self' https://cdn.jsdelivr.net; style-src 'self' 'unsafe-inline' https://fonts.googleapis.com https://cdn.jsdelivr.net; font-src 'self' https://fonts.gstatic.com; script-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net; img-src 'self' data: https:");
 }
}
