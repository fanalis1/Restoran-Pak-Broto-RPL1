<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Print</title>

    <style>@page { size: A5 }</style>
</head>
<body onload="window.print()" class="A5">
    <div class="row">
        <div class="col-md-12">
            <img src="{{ asset('assets/img/logo.png') }}" alt="" width="250">
        </div>
    </div>

    <br />

    <table style="width: 500px">
        <tr>
            <td style="width: 50%">{{ $transaksi->no_transaksi }}</td>
            <td style="text-align: right; width: 50%">{{ date('Y-m-d H:i:s') }}</td>
        </tr>
    </table>

    <br />
    <br />
    <br />

    <table style="width: 500px">
        @foreach($transaksi->menu as $menu)
            <tr>
                <td style="width: 20%;">{{ $menu->nama }}</td>
                <td style="width: 30%;"> X {{ $menu->pivot->jumlah_pesanan }}</td>
                <td style="width: 50%;text-align:right">{{ $menu->pivot->harga_pesanan }}</td>
            </tr>
        @endforeach
    </table>

    <br />
    <br />

    <table style="width: 500px">
        <tr>
            <td style="width: 100%; text-align:right"><h3>Total : Rp. {{ $transaksi->total_harga }}, -</h3></td>
        </tr>
    </table>
</body>
</html>