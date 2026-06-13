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
            <a href="{{ route('admin.dashboard') }}">Admin Panel</a>
        </div>

        <div class="main-content">
            <div class="topbar">
                <h1>Laravel Ürün Yönetim Sistemi</h1>
            </div>

            <div class="card">
                <h2>Hoş Geldiniz</h2>
                <p>Bu proje Laravel ile geliştirilmiş basit bir ürün yönetim sistemidir.</p>
                <p>Projede ürün listeleme, ürün detay görüntüleme, ürün ekleme, ürün düzenleme ve ürün silme işlemleri yapılabilir.</p>

                <br>

                <a class="btn btn-primary" href="{{ route('front.products.index') }}">Ürünleri Görüntüle</a>
                <a class="btn btn-success" href="{{ route('admin.dashboard') }}">Admin Panele Git</a>
            </div>

            <div class="dashboard-cards">
                <div class="stat-card">
                    <h3>Ürün Listeleme</h3>
                    <p>✓</p>
                </div>

                <div class="stat-card">
                    <h3>CRUD İşlemleri</h3>
                    <p>✓</p>
                </div>

                <div class="stat-card">
                    <h3>GitHub</h3>
                    <p>✓</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>