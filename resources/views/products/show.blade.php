<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Ürün Detayı</title>
</head>
<body>
    <h1>Ürün Detayı</h1>

    <p><strong>ID:</strong> {{ $product->id }}</p>
    <p><strong>Ürün Adı:</strong> {{ $product->name }}</p>
    <p><strong>Açıklama:</strong> {{ $product->description }}</p>
    <p><strong>Fiyat:</strong> {{ $product->price }}</p>
    <p><strong>Stok:</strong> {{ $product->stock }}</p>

    <a href="{{ route('products.edit', $product->id) }}">Düzenle</a>
    <br><br>
    <a href="{{ route('products.index') }}">Ürün Listesine Dön</a>
</body>
</html>