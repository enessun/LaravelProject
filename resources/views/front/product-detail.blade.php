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
            <h2>Laravel Project</h2>
            <a href="{{ route('home') }}">Ana Sayfa</a>
            <a href="{{ route('front.products.index') }}">Ürünler</a>
            <a href="{{ route('cart.index') }}">Sepetim</a>
            <a href="{{ route('admin.dashboard') }}">Admin Panel</a>
        </div>

        <div class="main-content">
            <div class="topbar">
                <h1>Ürün Detayı</h1>
            </div>

            <div class="card">
                <h2>{{ $product->name }}</h2>

                <p><strong>Açıklama:</strong> {{ $product->description }}</p>
                <p><strong>Fiyat:</strong> {{ $product->price }} TL</p>
                <p><strong>Stok:</strong> {{ $product->stock }}</p>

                <div class="actions">
                    <a class="btn btn-success" href="{{ route('cart.add', $product->id) }}">Sepete Ekle</a>
                    <a class="btn btn-secondary" href="{{ route('front.products.index') }}">Ürünlere Dön</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>