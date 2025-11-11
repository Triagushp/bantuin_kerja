@extends('layouts.admin')

@section('title') {{ 'Detail Lowongan' }} @endsection

@section('content_header')
    <h1>Detail Lowongan</h1>
@stop

@section('content')
<div class="header bg-primary pb-6">
      <div class="container-fluid">
        <div class="header-body">
          <div class="row align-items-center py-4">
            <div class="col-lg-6 col-7">
              <h6 class="h2 text-white d-inline-block mb-0">Admin</h6>
              <nav aria-label="breadcrumb" class="d-none d-md-inline-block ml-md-4">
                <ol class="breadcrumb breadcrumb-links breadcrumb-dark">
                  <li class="breadcrumb-item"><a href="/admin"><i class="fas fa-home"></i></a></li>
                  <li class="breadcrumb-item"><a href="/admin/lowongan">Lowongan</a></li>
                  <li class="breadcrumb-item active" aria-current="page">Detail</li>
                </ol>
              </nav>
            </div>
          </div>
          <!-- Card stats -->
          </div>
        </div>
      </div>
    </div>
    <!-- Page content -->

@if(!empty($pegawai))
<div class="row">
    @if ($message = Session::get('success'))

    @endif
    <div class="container-fluid mt--6">
      <div class="row">
        <div class="col-xl-4">

        <!-- Profile Image -->
        <div class="card card-warning card-outline">
          <div class="card-body box-profile">
            <div class="text-center">
            </div>
			<img src="{{ asset ('storage/logo/'. $pegawai->logo) }}" style="width:75%;display:block;margin:0 auto" class="img-fluid">
            <h3 class="profile-username text-center">{{ $pegawai->nama }}</h3>
 			<p class="text-muted text-center">{{ $pegawai1->alamat }} {{ $pegawai1->no_rumah }}</p>
            <p class="text-muted text-center">{{ $pegawai->email }}</p>

            <p class="text-muted text-center">{{ $pegawai->telp }}</p>
            <ul class="list-group list-group-unbordered mb-3">
                <li class="list-group-item">
                    <b>Jenis</b> <a class="float-right">{{ $pegawai->jenis }}</a>
                  </li>
              <li class="list-group-item">
                <b>Bidang</b> <a class="float-right">{{ $pegawai->bidang }}</a>
              </li>
            </ul>
          </div>

          <!-- /.card-body -->
        </div>
        <!-- /.card -->
      </div>
  <div class="col-md-8">
            <div class="card">
              <div class="card-header p-2">
                <ul class="nav nav-pills">
                  <li class="nav-item"><a class="nav-link active" href="#activity" data-toggle="tab">Detail Lowongan</a></li>
                  <li class="nav-item"><a class="nav-link" href="#timeline" data-toggle="tab">Keterangan</a></li>
                  <!-- <li class="nav-item"><a class="nav-link" href="#timeline2" data-toggle="tab">Upload</a></li> -->
                </ul>
              </div><!-- /.card-header -->
              <div class="card-body">
                <div class="tab-content">
                  <div class="tab-pane active" id="activity">
                    <div class="card-body">
                    <strong>Posisi (Jumlah)</strong>
                    <p class="text-muted">
                        {{ $lowo->nama }} [{{$lowo->jumlah}}]
                    </p>
                    <hr>
                    <strong>Valid</strong>
                    <p class="text-muted">
                        {{ $lowo->valid }}
                    </p>
                    <hr>
                      <strong>Tipe Pekerjaan</strong>
                      <p class="text-muted">{{ $lowo->tipe }}</p>
                    <hr>
                      <strong>Pendidikan</strong>
                      <p class="text-muted">{{ $lowo->lulusan }}</p>
                    <hr>
                      <strong>Jurusan</strong>
                      <p class="text-muted">{{ $lowo->jurusan }}</p>
                    <hr>
                      <strong>Level Pekerjaan</strong>
                      <p class="text-muted">{{ $lowo->level_pekerjaan }}</p>
                    <hr>
                    </div>
                    {{-- <a href="/pendaftar_user/detail/{{ $pegawai1->kode_transaksi }}" class="btn btn-warning">Edit</a> --}}
                     <!-- /.card-body -->
                  </div>
                  <!-- /.tab-pane -->
                  <!-- <div class="tab-pane" id="timeline2">
                    @if($errors->any())
                    <div class="alert alert-danger">
                        <strong>Error!</strong>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{$error}}</li>
                            @endforeach
                        </ul>
                    </div>
                        @endif
                            @if ($message = Session::get('success'))
                          <div class="alert alert-success alert-block">
                            <button type="button" class="close" data-dismiss="alert">×</button>
                              <strong>{{ $message }}</strong>
                          </div>
                            @endif
                    <div class="card-body">
                        <strong>Upload Foto Diri</strong>
                        <form action="" method="POST" enctype="multipart/form-data">
                            @csrf
                        <div class="input-group">
                            <div class="custom-file">
                              <input type="file" class="custom-file-input" id="profil" name="profil">
                              <label class="custom-file-label" for="profil"></label>
                            </div>
                            <div class="input-group-append">
                                <button type="submit" class="btn btn-block btn-primary">Upload</button>
                            </div>
                          </div>
                        </form>
                        <hr>
                        <strong>Upload KTP</strong>
                        <form action="" method="POST" enctype="multipart/form-data">
                            @csrf
                        <div class="input-group">
                            <div class="custom-file">
                              <input type="file" class="custom-file-input" id="ktp" name="akte">
                              <label class="custom-file-label" for="akte"></label>
                            </div>
                            <div class="input-group-append">
                                <button type="submit" class="btn btn-block btn-primary">Upload</button>
                            </div>
                          </div>
                        </form>
                        <hr>
                        <strong>Upload CV</strong>
                        <form action="" method="POST" enctype="multipart/form-data">
                            @csrf
                        <div class="input-group">
                            <div class="custom-file">
                              <input type="file" class="custom-file-input" id="cv" name="kk">
                              <label class="custom-file-label" for="kk"></label>
                            </div>
                            <div class="input-group-append">
                                <button type="submit" class="btn btn-block btn-primary">Upload</button>
                            </div>
                          </div>
                        </form>
                    </div>
                  </div> -->
                  <!-- /.tab-pane -->
                  <!-- /.tab-pane -->
                  <div class="tab-pane" id="timeline">
                    <div class="card-body">
						<p>{{$lowo->keterangan}}</p>
                        <hr>
                    </div>
                  </div>
                  <!-- /.tab-pane -->
                </div>
                <!-- /.tab-content -->
              </div><!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
</div>
@else
<h3>Tidak Ada Data yang Ditampilkan,Peserta Ini Belum Melengkapi Data Diri</h3>
@endif
@stop

@section('css')
    <link rel="stylesheet" href="/css/admin_custom.css">
    <!-- DataTables -->
  <link rel="stylesheet" href="{{ asset('vendor/datatables/css/dataTables.bootstrap4.min.css') }}">
  <link rel="stylesheet" href="{{ asset('vendor/datatables-plugins/responsive/css/responsive.bootstrap4.min.css') }}">
  <link rel="stylesheet" href="{{ asset('vendor/datatables-plugins/buttons/css/buttons.bootstrap4.min.css') }}">
@stop

@section('js')
    <script> console.log('Hi!'); </script>
    <!-- DataTables  & Plugins -->
<script src="{{ asset('vendor/datatables/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('vendor/datatables/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('vendor/datatables-plugins/responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('vendor/datatables-plugins/responsive/js/responsive.bootstrap4.min.js') }}"></script>
<script src="{{ asset('vendor/datatables-plugins/buttons/js/dataTables.buttons.min.js') }}"></script>
<script src="{{ asset('vendor/datatables-plugins/buttons/js/buttons.bootstrap4.min.js') }}"></script>
<script src="{{ asset('vendor/datatables-plugins/jszip/jszip.min.js') }}"></script>
<script src="{{ asset('vendor/datatables-plugins/pdfmake/pdfmake.min.js') }}"></script>
<script src="{{ asset('vendor/datatables-plugins/pdfmake/vfs_fonts.js') }}"></script>
<script src="{{ asset('vendor/datatables-plugins/buttons/js/buttons.html5.min.js') }}"></script>
<script src="{{ asset('vendor/datatables-plugins/buttons/js/buttons.print.min.js') }}"></script>
<script src="{{ asset('vendor/datatables-plugins/buttons/js/buttons.colVis.min.js') }}"></script>
<script>
    $(function () {
      $("#example1").DataTable({
        "responsive": true, "lengthChange": false, "autoWidth": false,
        "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
      }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
      $('#example2').DataTable({
        "paging": true,
        "lengthChange": false,
        "searching": false,
        "ordering": true,
        "info": true,
        "autoWidth": false,
        "responsive": true,
      });
    });
  </script>
@stop
