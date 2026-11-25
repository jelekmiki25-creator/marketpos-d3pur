<!DOCTYPE html>
<html>
<head>
    <title>Barcode Produk</title>

    <style>
        body {
            margin: 0;
            padding: 20px;
            background: white;
            color: black;
            font-family: Arial, sans-serif;
            text-align: center;
        }

        .label {
            width: 350px;
            margin: auto;
            padding: 20px;
            border: 2px solid black;
        }

        .name {
            font-size: 22px;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .barcode {
            width: 300px;
            height: 100px;
        }

        .code {
            font-size: 16px;
            font-weight: bold;
            margin-top: 10px;
        }

        .price {
            display: block;
            margin-top: 15px;
            padding: 10px;
            border: 2px solid black;
            font-size: 26px;
            font-weight: bold;
            color: black;
            background: white;
        }
    </style>
</head>

<body>

<div class="label">

    <div class="name">
        {{ $product->name }}
    </div>

    <img
        class="barcode"
        src="data:image/png;base64,{{ $barcode }}"
        alt="Barcode"
    >

    <div class="code">
        {{ $product->barcode }}
    </div>

    <div class="price">
        HARGA: Rp {{ number_format((float) $product->selling_price, 0, ',', '.') }}
    </div>

</div>

</body>
</html>