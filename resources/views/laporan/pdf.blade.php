<!DOCTYPE html>
<html>

<head>

<title>
Laporan Penjualan
</title>


<style>

body{
font-family:Arial;
font-size:12px;
}


h2{
text-align:center;
}


table{

width:100%;
border-collapse:collapse;

}


th,td{

border:1px solid black;
padding:8px;

}


th{

background:#ddd;

}

</style>


</head>


<body>


<h2>
D3 TokoPur
</h2>


<h3 style="text-align:center;">
Laporan Penjualan
</h3>



<p>
Periode:
{{ $mulai }} sampai {{ $akhir }}
</p>




<table>


<tr>

<th>
Invoice
</th>

<th>
Tanggal
</th>

<th>
Total
</th>


</tr>



@foreach($penjualan as $sale)


<tr>


<td>
{{ $sale->invoice }}
</td>


<td>
{{ $sale->created_at->format('d-m-Y') }}
</td>


<td>
Rp {{ number_format($sale->total) }}
</td>


</tr>


@endforeach


</table>



</body>

</html>