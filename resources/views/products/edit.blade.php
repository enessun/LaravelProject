<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Ürün Düzenle</title>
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
                <h1>Ürün Düzenle</h1>
            </div>

            <div class="card">
                @if ($errors->any())
                    <div class="alert-error">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('products.update', $product->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label>Ürün Adı:</label>
                        <input type="text" name="name" value="{{ $product->name }}">
                    </div>

                    <div class="form-group">
                        <label>Açıklama:</label>
                        <textarea name="description" rows="4">{{ $product->description }}</textarea>
                    </div>

                    <div class="form-group">
                        <label>Fiyat:</label>
                        <input type="number" step="0.01" name="price" value="{{ $product->price }}">
                    </div>

                    <div class="form-group">
                        <label>Stok:</label>
                        <input type="number" name="stock" value="{{ $product->stock }}">
                    </div>

                    <button class="btn btn-warning" type="submit">Güncelle</button>
                    <a class="btn btn-secondary" href="{{ route('products.index') }}">Geri Dön</a>
                </form>
            </div>
        </div>
    </div>
</body>
</html>