<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>
    <div class="admin-layout">
        <div class="sidebar">
            <h2>Admin Panel</h2>
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            <a href="{{ route('products.index') }}">Ürün Yönetimi</a>
            <a href="{{ route('products.create') }}">Yeni Ürün Ekle</a>
            <a href="{{ route('home') }}">Site Ana Sayfa</a>
            <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="btn btn-danger" type="submit">Çıkış Yap</button>
            </form>
        </div>

        <div class="main-content">
            <div class="topbar">
                <h1>Yönetim Paneli</h1>
            </div>

            <div class="dashboard-cards">
              <div class="stat-card">
    <h3>Toplam Ürün</h3>
    <p>{{ $productCount }}</p>
</div>

<div class="stat-card">
    <h3>Toplam Sipariş</h3>
    <p>{{ $orderCount }}</p>
</div>

<div class="stat-card">
    <h3>CRUD İşlemleri</h3>
    <p>Aktif</p>
</div>
            </div>

            <div class="card">
                <h2>Hoş Geldiniz</h2>
                <p>Bu admin panelinden ürün ekleme, listeleme, düzenleme, detay görüntüleme ve silme işlemleri yapılabilir.</p>

                <br>

                <a class="btn btn-primary" href="{{ route('products.index') }}">Ürün Yönetimine Git</a>
                <a class="btn btn-success" href="{{ route('products.create') }}">Yeni Ürün Ekle</a>
            </div>
        </div>
    </div>
</body>
</html>