<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Yeni Ürün Ekle</title>
</head>
<body>
    <h1>Yeni Ürün Ekle</h1>

    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('products.store') }}" method="POST">
        @csrf

        <label>Ürün Adı:</label><br>
        <input type="text" name="name"><br><br>

        <label>Açıklama:</label><br>
        <textarea name="description"></textarea><br><br>

        <label>Fiyat:</label><br>
        <input type="number" step="0.01" name="price"><br><br>

        <label>Stok:</label><br>
        <input type="number" name="stock"><br><br>

        <button type="submit">Kaydet</button>
    </form>

    <br>
    <a href="{{ route('products.index') }}">Ürün Listesine Dön</a>
</body>
</html>