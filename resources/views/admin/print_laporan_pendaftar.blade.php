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

<h2 align="center">Laporan List Pendaftar JobFair Kabupaten Jombang</h2>

<table>
    <thead>
        <tr>
            <th scope="col">Kode Registrasi</th>
            <th scope="col">Nama</th>
            <th scope="col">Email</th>
            <th scope="col">JK</th>
            <th scope="col">Lulusan</th>
            <th scope="col">KTP</th>
          </tr>
    </thead>
    <tbody>
        @foreach($pegawai as $p)
            @if($p->kode_transaksi)
            <tr role="row" class="odd">
            <td>{{ $p->kode_transaksi }}</td>
            <td>{{ $p->nama }}</td>
            <td>{{ $p->email }}</td>
            <td>@if($p->jenis=="L")Pria @else Wanita @endif</td>
            <td>
              @foreach($sekolah as $s)
                  @if($p->jurusan==$s->id) {{$s->nama}} @endif
              @endforeach
            </td>
            <td>{{ $p->ktp }}</td>
</tr>
      @endif
      @endforeach
    </tbody>
  <tr>
</table>
</body>
</html>


