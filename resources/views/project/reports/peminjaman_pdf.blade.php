<!DOCTYPE html>
<html>
<head>
	<title>Membuat Laporan PDF Dengan DOMPDF Laravel</title>
	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
</head>
<body>
	<style>
    /* Reset */
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: DejaVu Sans, sans-serif; /* agar support UTF-8 */
    }

    body {
        padding: 20px;
        font-size: 11px;
        color: #222;
    }

    h5, h6 {
        margin-bottom: 5px;
        font-weight: bold;
    }

    /* Header Title */
    .title {
        text-align: center;
        margin-bottom: 20px;
    }

    /* Table Base Style */
    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
        font-size: 10px;
    }

    table th {
        background: #f1f1f1;
        font-weight: bold;
        text-transform: uppercase;
    }

    table th,
    table td {
        border: 1px solid #555;
        padding: 6px 8px;
        vertical-align: top;
    }

    /* Row Striping */
    tbody tr:nth-child(even) {
        background: #fafafa;
    }

    /* Badge Kategori */
    .badge {
        display: inline-block;
        padding: 2px 6px;
        font-size: 9px;
        background: #17a2b8;
        color: white;
        border-radius: 3px;
        margin-bottom: 3px;
    }

    /* Kolom Angka ditengah */
    .text-center {
        text-align: center;
    }

    /* Footer Page Number */
    .page-number:after {
        content: counter(page);
    }

    /* DOMPDF Page Margins */
    @page {
        margin: 20px 25px;
    }
</style>

	<center>
		<h5>Membuat Laporan PDF Dengan DOMPDF Laravel</h4>
		<h6><a target="_blank" href="https://www.malasngoding.com/membuat-laporan-…n-dompdf-laravel/">www.malasngoding.com</a></h5>
	</center>

	<table class='table table-bordered'>
		<thead>
            <tr>
            <th>No</th>
            <th>Kode Peminjaman</th>
            <th>Nama Peminjam</th>
            <th>Kategori</th>
            <th>Judul Buku</th>
            <th>Pengarang</th>
            <th>Peminjaman</th>
            <th>Kembali</th>
            <th>Jumlah</th>
            </tr>
		</thead>
		<tbody>
			@php $i=1 @endphp
			@foreach($peminjaman as $p)
			<tr>
				<td>{{ $i++ }}</td>
				<td>{{ $p->kode_peminjaman }}</td>
                <td>{{ $p->nama_peminjam }}</td>
                <td>
                    @foreach($p->bukus as $buku)
                        <span class="badge bg-info mb-1">
                            {{ $buku->kategoriBuku->nama_kategori ?? '-' }}
                        </span><br>
                    @endforeach
                </td>
                <td>
                    @foreach ($p->bukus as $buku)
                        {{ $buku->judul }}<br>
                    @endforeach
                </td>
                <td>
                    @foreach ($p->bukus as $buku)
                        {{ $buku->pengarangs->pluck('nama_pengarang')->join(', ') ?: '-' }}<br>
                    @endforeach
                </td>
                <td>{{ \Carbon\Carbon::parse($p->tanggal_peminjaman)->format('d/m/Y') }}</td>
                <td>{{ \Carbon\Carbon::parse($p->tanggal_kembali)->format('d/m/Y') }}</td>
                <td class="fw-bold text-center">
                    {{ $p->bukus->sum('pivot.jumlah') }}
                </td>
			</tr>
			@endforeach
		</tbody>
	</table>

</body>
</html>
