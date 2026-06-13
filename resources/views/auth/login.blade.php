<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Giriş Yap</title>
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
            <a href="{{ route('register') }}">Kayıt Ol</a>
        </div>

        <div class="main-content">
            <div class="topbar">
                <h1>Giriş Yap</h1>
            </div>

            <div class="card">
                @if(session('success'))
                    <div class="alert-success">{{ session('success') }}</div>
                @endif

                @if ($errors->any())
                    <div class="alert-error">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('login.post') }}" method="POST">
                    @csrf

                    <div class="form-group">
                        <label>E-posta:</label>
                        <input type="email" name="email">
                    </div>

                    <div class="form-group">
                        <label>Şifre:</label>
                        <input type="password" name="password">
                    </div>

                    <button class="btn btn-primary" type="submit">Giriş Yap</button>
                    <a class="btn btn-secondary" href="{{ route('register') }}">Kayıt Ol</a>
                </form>
            </div>
        </div>
    </div>
</body>
</html>