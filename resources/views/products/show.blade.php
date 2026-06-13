<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Ürün Detayı</title>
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
                <h1>Ürün Detayı</h1>
            </div>

            <div class="card">
                <p><strong>ID:</strong> {{ $product->id }}</p>
                <p><strong>Ürün Adı:</strong> {{ $product->name }}</p>
                <p><strong>Açıklama:</strong> {{ $product->description }}</p>
                <p><strong>Fiyat:</strong> {{ $product->price }} TL</p>
                <p><strong>Stok:</strong> {{ $product->stock }}</p>

                <br>

                <a class="btn btn-warning" href="{{ route('products.edit', $product->id) }}">Düzenle</a>
                <a class="btn btn-secondary" href="{{ route('products.index') }}">Ürün Listesine Dön</a>
            </div>
        </div>
    </div>
</body>
</html>