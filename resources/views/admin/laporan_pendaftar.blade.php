@extends('layouts.admin')

@section('title') {{ 'Laporan Pendaftar' }} @endsection

@section('content')
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/1.5.6/css/buttons.dataTables.min.css">

    <div class="header bg-primary pb-6">
      <div class="container-fluid">
        <div class="header-body">
          <div class="row align-items-center py-4">
            <div class="col-lg-6 col-7">
              <h6 class="h2 text-white d-inline-block mb-0">Admin</h6>
              <nav aria-label="breadcrumb" class="d-none d-md-inline-block ml-md-4">
                <ol class="breadcrumb breadcrumb-links breadcrumb-dark">
                  <li class="breadcrumb-item"><a href="/admin"><i class="fas fa-home"></i></a></li>
                  <li class="breadcrumb-item active" aria-current="page">Laporan Pendaftar</li>
                </ol>
              </nav>
            </div>
          </div>
          <!-- Card stats -->
          <div class="row">
            @if ($message = Session::get('success'))

            @endif
          </div>
        </div>
      </div>
    </div>
    <div class="container-fluid mt--6">
        <div class="row">
        <div class="col-xl-12">
          <div class="card">
            <div class="card-header border-0">
              <div class="row align-items-center">
                <div class="col">
                  <h3 class="mb-0">Data Pendaftar</h3>
                  <div class="row justify-content-between">
                    <div class="col-4">
                        <a href="/admin/cetak_laporan_pendaftar_pdf" class="btn btn-primary" target="_blank">CETAK PDF</a>
                    </div>
                    <div class="col-4">
                        <form method="GET" class="d-flex">
                            <input class="form-control me-2" type="text" name="keyword" placeholder="Search" aria-label="Search">
                            <button class="btn btn-outline-success" type="submit">Search</button>
                        </form>
                    </div>
                  </div>
                </div>
                
                {{-- <div class="row justify-content-start">
                    <div class="col-4">
                      <div class="form-grup d-flex">
                        <select class="form-select text-primary" name="roles" aria-label="Default select example">
                          <option selected>Select Filter Lulusan</option>
                          <option value="1">SMA</option>
                          <option value="2">SMK</option>
                          <option value="2">D3</option>
                          <option value="2">S1</option>
                          <option value="2">S2</option>
                        </select>
                        <div class="col-4">
                          <a href="" class="btn btn-primary" target="_blank">FILTER</a>
                        </div>
                      </div>
                    </div>
                  </div>
              </div> --}}
            </div>
            <div class="table-responsive">
              <!-- Projects table -->
              <table class="table align-items-center table-flush" id="example">
                <thead class="thead-light">
                  <tr role="row">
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
              </table>
            </div>
          </div>
        </div>
      </div>
@endsection

<script src="http://code.jquery.com/jquery-1.11.0.min.js"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.0/jquery.min.js"></script>
<script src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.6/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.6/js/buttons.flash.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.6/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.6/js/buttons.print.min.js"></script>

<script type="text/javascript"> 
    $(document).ready(function () {
        $('#table-datatables').DataTable({
            dom: 'Bfrtip',
            buttons: ['copy', 'csv', 'excel', 'pdf', 'print']
        });
    });
</script>

