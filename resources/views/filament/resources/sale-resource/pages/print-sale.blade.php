<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">

    <title>Struk D3 TokoPur</title>

    <style>
        body {
            font-family: "Courier New", monospace;
            font-size: 12px;
            color: #000;
            width: 280px;
            margin: auto;
        }

        .center {
            text-align: center;
        }

        .right {
            text-align: right;
        }

        .bold {
            font-weight: bold;
        }

        h2 {
            margin: 0;
            font-size: 18px;
        }

        p {
            margin: 3px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td {
            padding: 3px 0;
        }

        hr {
            border: none;
            border-top: 1px dashed #000;
            margin: 8px 0;
        }

        .footer {
            text-align: center;
            margin-top: 10px;
        }

    </style>

</head>

<body>

<div class="center">
    <h1>D3 TOKOPUR TEST 123</h1>

    <h2>D3 TOKOPUR</h2>

    <p>
        Toko Kebutuhan Sehari-hari
    </p>

    <p>
        Terima Kasih Sudah Berbelanja
    </p>

</div>


<hr>


<table>

<tr>
<td>
Invoice
</td>

<td class="right">
{{ $sale->invoice }}
</td>
</tr>


<tr>
<td>
Tanggal
</td>

<td class="right">
{{ $sale->created_at->format('d-m-Y H:i') }}
</td>
</tr>


</table>


<hr>


<table>

@foreach($sale->details as $detail)

<tr>

<td>

{{ $detail->product->name }}

<br>

{{ $detail->qty }} x 
Rp {{ number_format($detail->price) }}

</td>


<td class="right">

Rp {{ number_format($detail->subtotal) }}

</td>

</tr>

@endforeach


</table>


<hr>


<table>


<tr>

<td class="bold">
TOTAL
</td>

<td class="right bold">
Rp {{ number_format($sale->total) }}
</td>

</tr>


<tr>

<td>
Bayar
</td>

<td class="right">
Rp {{ number_format($sale->paid) }}
</td>

</tr>


<tr>

<td>
Kembalian
</td>

<td class="right">
Rp {{ number_format($sale->change) }}
</td>

</tr>


</table>


<hr>


<div class="footer">

<p class="bold">
*** LUNAS ***
</p>

<p>
Terima kasih sudah berbelanja
</p>

<p>
Barang yang sudah dibeli tidak dapat dikembalikan
</p>

</div>


</body>
</html>