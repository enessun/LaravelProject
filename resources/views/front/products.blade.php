<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Ürünler</title>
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
                <h1>Ürünler</h1>
            </div>

            <div class="dashboard-cards">
                @foreach($products as $product)
                    <div class="stat-card">
                        <h3>{{ $product->name }}</h3>
                        <p>{{ $product->price }} TL</p>
                        <br>
                        <a class="btn btn-primary" href="{{ route('front.products.show', $product->id) }}">Detay Gör</a>
                        <a class="btn btn-success" href="{{ route('cart.add', $product->id) }}">Sepete Ekle</a>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</body>
</html>