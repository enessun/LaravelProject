# Laravel Ürün Yönetimi Projesi

Bu projede Laravel kullanarak basit bir ürün yönetim sistemi yaptım. Projede ürün ekleme, listeleme, düzenleme, detay görüntüleme ve silme işlemleri bulunuyor.

## Proje Özellikleri

- Ürünleri listeleme
- Yeni ürün ekleme
- Ürün bilgilerini düzenleme
- Ürün detayını görüntüleme
- Ürün silme

## Kullanılanlar

- Laravel
- PHP
- SQLite
- GitHub

## Çalıştırma

Projeyi çalıştırmak için gerekli komutlar:

```bash
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve

```

Proje çalıştıktan sonra tarayıcıdan şu adrese girilebilir:

```text
http://127.0.0.1:8000/products
```
