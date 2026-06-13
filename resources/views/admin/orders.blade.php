<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Siparişler</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>
    <div class="admin-layout">
        <div class="sidebar">
            <h2>Admin Panel</h2>
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            <a href="{{ route('products.index') }}">Ürün Yönetimi</a>
            <a href="{{ route('admin.orders') }}">Siparişler</a>
            <a href="{{ route('products.create') }}">Yeni Ürün Ekle</a>
            <a href="{{ route('home') }}">Site Ana Sayfa</a>
        </div>

        <div class="main-content">
            <div class="topbar">
                <h1>Siparişler</h1>
            </div>

            <div class="card">
                @if($orders->count() > 0)
                    <table>
                        <tr>
                            <th>ID</th>
                            <th>Müşteri</th>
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
                @endif
            </div>
        </div>
    </div>
</body>
</html>