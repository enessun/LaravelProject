<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Siparişlerim</title>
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
                <h1>Siparişlerim</h1>
            </div>

            <div class="card">
                @if($orders->count() > 0)
                    <table>
                        <tr>
                            <th>ID</th>
                            <th>Ad Soyad</th>
                            <th>E-posta</th>
                            <th>Adres</th>
                            <th>Toplam</th>
                            <th>Tarih</th>
                        </tr>

                        @foreach($orders as $order)
                            <tr>
                                <td>{{ $order->id }}</td>
                                <td>{{ $order->customer_name }}</td>
                                <td>{{ $order->customer_email }}</td>
                                <td>{{ $order->address }}</td>
                                <td>{{ $order->total_price }} TL</td>
                                <td>{{ $order->created_at }}</td>
                            </tr>
                        @endforeach
                    </table>
                @else
                    <p>Henüz sipariş bulunmuyor.</p>
                    <a class="btn btn-primary" href="{{ route('front.products.index') }}">Ürünlere Git</a>
                @endif
            </div>
        </div>
    </div>
</body>
</html>