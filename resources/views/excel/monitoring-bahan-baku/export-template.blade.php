<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Takaran Sebelum</th>
            <th>Takaran Sesudah</th>
            <th>Satuan</th>
        </tr>
    </thead>
    <tbody>
        @foreach($bahanBaku as $key => $bahan)
            <tr>
                <td>{{ $bahan->id }}</td>
                <td>{{ $bahan->nama }}</td>
                <td>{{ $bahan->takaran }}</td>
                <td></td>
                <td>{{ $bahan->satuan_takaran }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
