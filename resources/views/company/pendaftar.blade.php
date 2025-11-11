@extends('layouts.company')

@section('title') {{ 'Data Pendaftar' }} @endsection

@section('content_header')
<h1>Data Pendaftar</h1>
@stop

@section('content')

<div class="header bg-primary pb-6">
  <div class="container-fluid">
    <div class="header-body">
      <div class="row align-items-center py-4">
        <div class="col-lg-6 col-7">
          <h6 class="h2 text-white d-inline-block mb-0">Perusahaan</h6>
          <nav aria-label="breadcrumb" class="d-none d-md-inline-block ml-md-4">
            <ol class="breadcrumb breadcrumb-links breadcrumb-dark">
              <li class="breadcrumb-item"><a href="/company"><i class="fas fa-home"></i></a></li>
              {{-- <li class="breadcrumb-item"><a href="#">Beranda</a></li> --}}
              <li class="breadcrumb-item active" aria-current="page">Pendaftar</li>
            </ol>
          </nav>
        </div>
      </div>
      <!-- Card stats -->
    </div>
  </div>
</div>
</div>
<div class="row">
  @if ($message = Session::get('success'))

  @endif
  <div class="container-fluid mt--6">
    <div class="row">
      <div class="col-xl-12">
        <div class="card">
          <div class="card-header border-0">
            <div class="row align-items-center">
              <div class="card-header border-0 justify-content-between">
                <h2 class="">Data Pendaftar</h2>
              </div>
              <!-- /.card-header -->
              <div class="table-responsive">
                <table class="table align-items-center table-flush" id="company-datatables">
                  <thead class="thead-light">
                    <tr role="row">
                      <th>Kode Registrasi</th>
                      <th>Nama</th>
                      <th>Email</th>
                      <th>JK</th>
                      <th>Lulusan</th>
                      <th>Lowongan</th>
                      <th>Status Pelamar</th>
                      <th>Opsi</th>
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
                      <td>{{$p->nama_lowongan}}</td>
                      <td>
                        @if($p->sp=="1")<span class="badge badge-info" style="font-size:16px!important">Pendaftaran</span>
                        @elseif($p->sp=="2")<span class="badge badge-primary" style="font-size:16px!important">Lolos Administrasi</span>
                        @elseif($p->sp=="3")<span class="badge badge-warning" style="font-size:16px!important">Lolos Psikotest</span>
                        @elseif($p->sp=="4")<span class="badge badge-dark" style="font-size:16px!important">Lolos Interview</span>
                        @elseif($p->sp=="5")<span class="badge badge-warning" style="font-size:16px!important">Tanda Tangan Kontrak</span>
                        @elseif($p->sp=="6")<span class="badge badge-success" style="font-size:16px!important">Diterima</span>
                        @elseif($p->sp=="7")<span class="badge badge-danger" style="font-size:16px!important">Tidak Lolos</span>
                        @endif
                      </td>
                      <td style="width:200px">
                        <a href="/company/pendaftar/detail/{{$p->kode_transaksi}}" class="btn btn-warning">Detail</a>
                        @if($p->sp!='')
                        <a href="/company/pendaftar/ubah/{{$p->idl}}{{$p->idp}}" class="btn btn-primary">Ubah Status</a>
                        @endif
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
        <!-- /.card-body -->
      </div>
    </div>

    @stop

    @push('script')
    <script type="text/javascript">
      $(document).ready(function() {
        $('#company-datatables').DataTable({
          dom: 'Bfrtip',
          buttons: ['copy', 'csv', 'excel', 'pdf', 'print']
        });
      });
    </script>
    @endpush