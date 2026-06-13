<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Laravel Ürün Yönetimi</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>
    <div class="admin-layout">
       <div class="sidebar">
    <h2>Laravel Project</h2>
    <a href="{{ route('home') }}">Ana Sayfa</a>
    <a href="{{ route('front.products.index') }}">Ürünler</a>
    <a href="{{ route('cart.index') }}">Sepetim</a>
    <a href="{{ route('front.orders') }}">Siparişlerim</a>
    <a href="{{ route('admin.dashboard') }}">Admin Panel</a>
</div>

        <div class="main-content">
            <div class="topbar">
                <h1>Laravel Mini E-Ticaret Sistemi</h1>
            </div>

            <div class="card">
                 <h2>Hoş Geldiniz</h2>
                 <p>Bu proje Laravel ile geliştirilmiş basit bir mini e-ticaret uygulamasıdır.</p>
                 <p>Projede ürün listeleme, ürün detay görüntüleme, sepete ürün ekleme, sipariş oluşturma ve admin panelinden ürün yönetimi işlemleri yapılabilir.</p>

                <br>

                <a class="btn btn-primary" href="{{ route('front.products.index') }}">Ürünleri Görüntüle</a>
                <a class="btn btn-success" href="{{ route('admin.dashboard') }}">Admin Panele Git</a>
                <a class="btn btn-secondary" href="{{ route('cart.index') }}">Sepetim</a>
                <a class="btn btn-warning" href="{{ route('front.orders') }}">Siparişlerim</a>
            </div>

<div class="dashboard-cards">
    <div class="stat-card">
        <h3>Ürünler</h3>
        <p>Listeleme ve detay görüntüleme</p>
    </div>

    <div class="stat-card">
        <h3>Sepet Sistemi</h3>
        <p>Ürün ekleme ve adet değiştirme</p>
    </div>

    <div class="stat-card">
        <h3>Sipariş Sistemi</h3>
        <p>Sipariş oluşturma ve takip</p>
    </div>
</div>
        </div>
    </div>
</body>
</html>