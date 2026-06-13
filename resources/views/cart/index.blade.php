<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Sepetim</title>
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
                <h1>Sepetim</h1>
            </div>

            <div class="card">
                @if(session('success'))
                    <div class="alert-success">{{ session('success') }}</div>
                @endif

                @if(count($cart) > 0)
                    <table>
                        <tr>
                            <th>Ürün</th>
                            <th>Fiyat</th>
                            <th>Adet</th>
                            <th>Toplam</th>
                            <th>İşlem</th>
                        </tr>

                        @php $total = 0; @endphp

                        @foreach($cart as $id => $item)
                            @php
                                $lineTotal = $item['price'] * $item['quantity'];
                                $total += $lineTotal;
                            @endphp

                            <tr>
                                <td>{{ $item['name'] }}</td>
                                <td>{{ $item['price'] }} TL</td>
                                <td>
                                  <div class="actions">
                                         <a class="btn btn-warning" href="{{ route('cart.decrease', $id) }}">-</a>
                                         <span style="padding: 10px;">{{ $item['quantity'] }}</span>
                                         <a class="btn btn-success" href="{{ route('cart.increase', $id) }}">+</a>
                                  </div>
                                </td>
                                <td>{{ $lineTotal }} TL</td>
                                <td>
                                    <a class="btn btn-danger" href="{{ route('cart.remove', $id) }}">Sil</a>
                                </td>
                            </tr>
                        @endforeach
                    </table>

                    <br>
                    <h2>Genel Toplam: {{ $total }} TL</h2>

                    <a class="btn btn-success" href="{{ route('cart.checkout') }}">Siparişi Tamamla</a>
                    <a class="btn btn-secondary" href="{{ route('front.products.index') }}">Alışverişe Devam Et</a>
                @else
                    <p>Sepetiniz boş.</p>
                    <a class="btn btn-primary" href="{{ route('front.products.index') }}">Ürünlere Git</a>
                @endif
            </div>
        </div>
    </div>
</body>
</html>