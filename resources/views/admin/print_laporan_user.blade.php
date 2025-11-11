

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

<h2 align="center">Laporan List User JobFair Kabupaten Jombang</h2>

<table>
    <thead>
        <tr>
          <th >Nama</th>
          <th >Telepon</th>
          <th >Email</th>
          </tr>
    </thead>
    <tbody>
      @foreach($pegawai as $p)
      <tr role="row" class="odd">
        <td>{{ $p->name }}</td>
        <td>{{ $p->telp }}</td>
        <td>{{ $p->email }}</td>
      </tr>
      @endforeach
    </tbody>
  <tr>
</table>
</body>
</html>


