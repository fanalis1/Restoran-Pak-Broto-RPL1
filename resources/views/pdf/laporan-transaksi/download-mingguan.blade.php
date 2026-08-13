<!DOCTYPE html>
<html>

<head>
    <meta http-equiv="content-type" content="text/html; charset=utf-8">
    <title>Laporan Transaksi Mingguan - {{ $startDate }} - {{ $endDate }}</title>
    <meta name="author" content="Yarn Spindle">
    <style type="text/css">
        @media print {
            @page {
                size: A4;
                margin: 5px;
            }
        }

        * {
            font-family: Helvetica, Arial, sans-serif;
            font-size: small;
        }

        table {
            table-layout: fixed;
            border-collapse: collapse;
            width: 100%;
        }

        .font-table {
            font-size: 1em;
            float: right;
        }

        th {
            text-align: left
        }

        .page-break {
            page-break-before: always;
            /* page-break-after: always; */
        }
    </style>
</head>

<body>
    <h1><center>Laporan Transaksi Harian - {{ $startDate }} - {{ $endDate }}</center></h1>

    <header>
        <table>
            <tr>
                <th style="width: 20%">Tanggal Awal</th>
                <td style="width: 30%">: {{ $startDate }}</td>
                <th style="width: 20%">Tanggal Akhir</th>
                <td style="width: 30%">: {{ $endDate }}</td>
            </tr>
        </table>
    </header>

    <br />
    <br />

    <main>
        <table border="1">
            <thead>
                <tr>
                    <th style="width: 5%">No</th>
                    <th style="width: 25%">Nama Pelanggan</th>
                    <th style="width: 10%">Total Harga</th>
                    <th style="width: 10%">Status</th>
                    <th style="width: 10%">Terbuat Pada</th>
                </tr>
            </thead>
            <tbody>
                @php $total_harga = 0; @endphp
                @foreach($laporanTransaksi as $key => $transaksi)
                <tr>
                    <td>{{ $key+1 }}</td>
                    <td>{{ $transaksi->nama_pelanggan }}</td>
                    <td>{{ $transaksi->total_harga }}</td>
                    <td>Paid</td>
                    <td>{{ date('d M Y H:i:s', strtotime($transaksi->created_at)) }}</td>
                </tr>
                @php $total_harga += $transaksi->total_harga; @endphp
                @endforeach
            </tbody>
        </table>
    </main>

    <footer>
        <table>
            <tr>
                <td align="right">
                    <h3>Total Pendapatan : {{ $total_harga }}</h3>
                </td>
            </tr>
        </table>
    </footer>
</body>

</html>