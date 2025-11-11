@extends('layouts.admin')

@section('title') {{ 'Data Pendaftar' }} @endsection

@section('content')

{{-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.2/css/bootstrap.css">
<link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap4.min.css"> --}}

    <div class="header bg-primary pb-6">
      <div class="container-fluid">
        <div class="header-body">
          <div class="row align-items-center py-4">
            <div class="col-lg-6 col-7">
              <h6 class="h2 text-white d-inline-block mb-0">Admin</h6>
              <nav aria-label="breadcrumb" class="d-none d-md-inline-block ml-md-4">
                <ol class="breadcrumb breadcrumb-links breadcrumb-dark">
                  <li class="breadcrumb-item"><a href="/admin"><i class="fas fa-home"></i></a></li>
                  {{-- <li class="breadcrumb-item"><a href="/admin">Dashboards</a></li> --}}
                  <li class="breadcrumb-item active" aria-current="page">Pendaftar</li>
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
                </div>
              </div>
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
                    <th scope="col">Opsi</th>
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
                    <td>
                      <a href="/admin/pendaftar/detail/{{$p->kode_transaksi}}" class="btn btn-warning btn-sm" >Detail</a>
                      <a href="/admin/pendaftar/edit_password/{{$p->kode_transaksi}}" class="btn btn-primary btn-sm" >Ubah Password</a>
                    </td>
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

@push('script')
<script type="text/javascript"> 
    $(document).ready(function () {
        $('#example').DataTable({
            dom: 'Bfrtip',
            buttons: ['copy', 'csv', 'excel', 'pdf', 'print']
        });
    });
</script>
@endpush