<!DOCTYPE html>
<html>
<head>
<style>
table {
  font-family: arial, sans-serif;
  border-collapse: collapse;
  width: 100%;
}

td, th {
  border: 1px solid #dddddd;
  text-align: left;
  padding: 8px;
}

tr:nth-child(even) {
  background-color: #dddddd;
}
</style>
</head>
<body onload="window.print();">

<h2 align="center">Laporan List Lowongan JobFair Kabupaten Jombang</h2>

<table>
    <thead>
        <tr>
          <th scope="col">No.</th>
                    <th scope="col">Logo</th>
                    <th scope="col">Nama Perusahaan</th>
                    <th scope="col">Tipe</th>
                    <th scope="col">Posisi</th>
                    <th scope="col">Jumlah</th>
                    <th scope="col">Valid</th>
                    <th scope="col">Level</th>
                    <th scope="col">Status</th>
          </tr>
    </thead>
    <tbody>
      @php
								$no = 1
								@endphp
								@foreach($pegawai as $p)
                                <tr role="row" class="odd">
                                    <td class="dtr-control sorting_1" tabindex="0" style="">
										{{$no}}
									</td>
									<td> <img class="img-fluid " src="{{ asset ('storage/logo/'. $p->logo) }}" alt="User profile picture"></td>
									<td>{{ $p->nm_ps }}</td>
									<td>{{ $p->tipe }}</td>
                                    <td>{{ $p->nm_lw }}</td>
                                    <td>{{ $p->jumlah }}</td>
									<td>{{ $p->valid }}</td>
									<td>{{ $p->level_pekerjaan }}</td>
									<td>
										@if($p->status=="1")
											<span class="badge badge-primary">Aktif</span>
										@else
											<span class="badge badge-danger">Inaktif</span>
										@endif
									</td>     
                  </tr>
								@php
								$no += 1
								@endphp
								@endforeach
    </tbody>
  <tr>
</table>
</body>
</html>


