<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Sipariş Tamamla</title>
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
                <h1>Sipariş Tamamla</h1>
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

                <form action="{{ route('cart.order') }}" method="POST">
                    @csrf

                    <div class="form-group">
                        <label>Ad Soyad:</label>
                        <input type="text" name="customer_name">
                    </div>

                    <div class="form-group">
                        <label>E-posta:</label>
                        <input type="email" name="customer_email">
                    </div>

                    <div class="form-group">
                        <label>Adres:</label>
                        <textarea name="address" rows="4"></textarea>
                    </div>

                    <button class="btn btn-success" type="submit">Sipariş Oluştur</button>
                    <a class="btn btn-secondary" href="{{ route('cart.index') }}">Sepete Dön</a>
                </form>
            </div>
        </div>
    </div>
</body>
</html>