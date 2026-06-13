<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Ürün Düzenle</title>
</head>
<body>
    <h1>Ürün Düzenle</h1>

    @if ($errors->any())
        <div style="color: red;">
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

        <label>Ürün Adı:</label><br>
        <input type="text" name="name" value="{{ $product->name }}"><br><br>

        <label>Açıklama:</label><br>
        <textarea name="description">{{ $product->description }}</textarea><br><br>

        <label>Fiyat:</label><br>
        <input type="number" step="0.01" name="price" value="{{ $product->price }}"><br><br>

        <label>Stok:</label><br>
        <input type="number" name="stock" value="{{ $product->stock }}"><br><br>

        <button type="submit">Güncelle</button>
    </form>

    <br>
    <a href="{{ route('products.index') }}">Ürün Listesine Dön</a>
</body>
</html>