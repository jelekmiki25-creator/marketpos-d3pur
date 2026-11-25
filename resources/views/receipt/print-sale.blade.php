<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Struk {{ $sale->invoice }}</title>

    <style>
        @page {
            margin: 8px;
        }

        body {
            font-family: DejaVu Sans, monospace;
            font-size: 10px;
            color: #000;
            margin: 0;
            padding: 0;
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

        hr {
            border: none;
            border-top: 1px dashed #000;
            margin: 5px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td {
            padding: 2px 0;
            vertical-align: top;
        }

        .footer {
            text-align: center;
            margin-top: 10px;
            font-size: 9px;
        }
    </style>

</head>

<body>

<div class="center">

    <h3 style="margin:0;">D3 TOKOPUR</h3>

    <div>Toko Kebutuhan Sehari-hari</div>

    <div>Ds II Bumi Jaya Kec Buay rawan</div>

    <div>0812-3456-7890</div>

</div>

<hr>

<table>

<tr>

<td>Invoice</td>

<td class="right">

{{ $sale->invoice }}

</td>

</tr>

<tr>

<td>Tanggal</td>

<td class="right">

{{ $sale->created_at->format('d/m/Y H:i') }}

</td>

</tr>

<tr>

<td>Kasir</td>

<td class="right">

{{ $sale->user->name ?? '-' }}

</td>

</tr>

</table>

<hr>

@foreach($sale->details as $detail)

<div style="margin-bottom:6px;">

<div class="bold">

{{ $detail->product->name }}

</div>

<table>

<tr>

<td>

{{ $detail->qty }} x {{ number_format($detail->price,0,',','.') }}

</td>

<td class="right">

{{ number_format($detail->subtotal,0,',','.') }}

</td>

</tr>

</table>

</div>

@endforeach

<hr>

<table>

<tr>

<td class="bold">

TOTAL

</td>

<td class="right bold">

Rp {{ number_format($sale->total,0,',','.') }}

</td>

</tr>

<tr>

<td>

BAYAR

</td>

<td class="right">

Rp {{ number_format($sale->paid,0,',','.') }}

</td>

</tr>

<tr>

<td>

KEMBALI

</td>

<td class="right">

Rp {{ number_format($sale->change,0,',','.') }}

</td>

</tr>

</table>

<hr>

<div class="footer">

<b>*** TERIMA KASIH ***</b>

<br>

Telah berbelanja di D3 TOKOPUR



</body>

</html>