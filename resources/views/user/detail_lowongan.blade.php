@extends('layouts.app')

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
              <h6 class="h2 text-white d-inline-block mb-0">User</h6>
              <nav aria-label="breadcrumb" class="d-none d-md-inline-block ml-md-4">
                <ol class="breadcrumb breadcrumb-links breadcrumb-dark">
                  <li class="breadcrumb-item"><a href="/user"><i class="fas fa-home"></i></a></li>
                  <li class="breadcrumb-item"><a href="/user/lowongan">Lowongan</a></li>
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
<div class="row">
    <div class="container-fluid mt--6">
      @if(!empty($pegawai))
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
      <div class="row">
        <div class="col-xl-4">
        <!-- Profile Image -->
            @if ($message = Session::get('success'))

        @endif
        <div class="card card-warning card-outline">
          <div class="card-body box-profile">
            <div class="text-center">
            </div>
			      <img src="{{ asset ('storage/logo/'. $pegawai->logo) }}" style="width:150px;display: block;margin: 0 auto;" class="img-fluid">
            <h3 class="profile-username text-center">{{ $pegawai->nama }}</h3>
 			      <p class="text-muted text-center">{{ $pegawai1->alamat }} {{ $pegawai1->no_rumah }}</p>
            <ul class="list-group list-group-unbordered mb-3">
                <li class="list-group-item">
                    <b>Jenis</b> <a class="float-right">{{ $pegawai->jenis }}</a>
                  </li>
              <li class="list-group-item">
                <b>Bidang</b> <a class="float-right">{{ $pegawai->bidang }}</a>
              </li>
				  <li class="list-group-item">
					  @if($cek=="0")
					  <a class="btn btn-primary" href="/user/lowongan/apply/{{ $lowo->kode }}" role="button" style="width:100%">APPLY</a>
					  @else
					  <button class="btn btn-warning">Anda Sudah Mendaftar di Lowongan Ini</button>
					  @endif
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
						@foreach($sekolah as $s)
							@if($s->id==$lowo->lulusan)
								 <p class="text-muted">{{ $s->nama }}</p>
							@endif
						@endforeach
                   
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
   <script>
    $(function() {
 const Toast = Swal.mixin({
   toast: true,
   position: 'top-end',
   showConfirmButton: false,
   timer: 10000
 });

 $('.swalDefaultSuccess').click(function() {
   Toast.fire({
     type: 'success',
     title: 'Registrasi Pembayaran Berhasil Di Validasi'
   })
 });
 $('.swalDefaultInfo').click(function() {
   Toast.fire({
     type: 'info',
     title: 'Lorem ipsum dolor sit amet, consetetur sadipscing elitr.'
   })
 });
 $('.swalDefaultError').click(function() {
   Toast.fire({
     type: 'error',
     title: 'Lorem ipsum dolor sit amet, consetetur sadipscing elitr.'
   })
 });
 $('.swalDefaultWarning').click(function() {
   Toast.fire({
     type: 'warning',
     title: 'Lorem ipsum dolor sit amet, consetetur sadipscing elitr.'
   })
 });
 $('.swalDefaultQuestion').click(function() {
   Toast.fire({
     type: 'question',
     title: 'Lorem ipsum dolor sit amet, consetetur sadipscing elitr.'
   })
 });

 $('.toastrDefaultSuccess').click(function() {
   toastr.success('Pembayaran Registrasi Berhasil Di Validasi')
 });
 $('.toastrDefaultSuccess1').click(function() {
   toastr.success('Pembayaran Daftar Ulang Berhasil Di Validasi')
 });
 $('.toastrDefaultInfo').click(function() {
   toastr.info('Lorem ipsum dolor sit amet, consetetur sadipscing elitr.')
 });
 $('.toastrDefaultError').click(function() {
   toastr.error('Lorem ipsum dolor sit amet, consetetur sadipscing elitr.')
 });
 $('.toastrDefaultWarning').click(function() {
   toastr.warning('Lorem ipsum dolor sit amet, consetetur sadipscing elitr.')
 });

 $('.toastsDefaultDefault').click(function() {
   $(document).Toasts('create', {
     title: 'Toast Title',
     body: 'Lorem ipsum dolor sit amet, consetetur sadipscing elitr.'
   })
 });
 $('.toastsDefaultTopLeft').click(function() {
   $(document).Toasts('create', {
     title: 'Toast Title',
     position: 'topLeft',
     body: 'Lorem ipsum dolor sit amet, consetetur sadipscing elitr.'
   })
 });
 $('.toastsDefaultBottomRight').click(function() {
   $(document).Toasts('create', {
     title: 'Toast Title',
     position: 'bottomRight',
     body: 'Lorem ipsum dolor sit amet, consetetur sadipscing elitr.'
   })
 });
 $('.toastsDefaultBottomLeft').click(function() {
   $(document).Toasts('create', {
     title: 'Toast Title',
     position: 'bottomLeft',
     body: 'Lorem ipsum dolor sit amet, consetetur sadipscing elitr.'
   })
 });
 $('.toastsDefaultAutohide').click(function() {
   $(document).Toasts('create', {
     title: 'Toast Title',
     autohide: true,
     delay: 750,
     body: 'Lorem ipsum dolor sit amet, consetetur sadipscing elitr.'
   })
 });
 $('.toastsDefaultNotFixed').click(function() {
   $(document).Toasts('create', {
     title: 'Toast Title',
     fixed: false,
     body: 'Lorem ipsum dolor sit amet, consetetur sadipscing elitr.'
   })
 });
 $('.toastsDefaultFull').click(function() {
   $(document).Toasts('create', {
     body: 'Lorem ipsum dolor sit amet, consetetur sadipscing elitr.',
     title: 'Toast Title',
     subtitle: 'Subtitle',
     icon: 'fas fa-envelope fa-lg',
   })
 });
 $('.toastsDefaultFullImage').click(function() {
   $(document).Toasts('create', {
     body: 'Lorem ipsum dolor sit amet, consetetur sadipscing elitr.',
     title: 'Toast Title',
     subtitle: 'Subtitle',
     image: '../../dist/img/user3-128x128.jpg',
     imageAlt: 'User Picture',
   })
 });
 $('.toastsDefaultSuccess').click(function() {
   $(document).Toasts('create', {
     class: 'bg-success',
     title: 'Toast Title',
     subtitle: 'Subtitle',
     body: 'Lorem ipsum dolor sit amet, consetetur sadipscing elitr.'
   })
 });
 $('.toastsDefaultInfo').click(function() {
   $(document).Toasts('create', {
     class: 'bg-info',
     title: 'Toast Title',
     subtitle: 'Subtitle',
     body: 'Lorem ipsum dolor sit amet, consetetur sadipscing elitr.'
   })
 });
 $('.toastsDefaultWarning').click(function() {
   $(document).Toasts('create', {
     class: 'bg-warning',
     title: 'Toast Title',
     subtitle: 'Subtitle',
     body: 'Lorem ipsum dolor sit amet, consetetur sadipscing elitr.'
   })
 });
 $('.toastsDefaultDanger').click(function() {
   $(document).Toasts('create', {
     class: 'bg-danger',
     title: 'Toast Title',
     subtitle: 'Subtitle',
     body: 'Lorem ipsum dolor sit amet, consetetur sadipscing elitr.'
   })
 });
 $('.toastsDefaultMaroon').click(function() {
   $(document).Toasts('create', {
     class: 'bg-maroon',
     title: 'Toast Title',
     subtitle: 'Subtitle',
     body: 'Lorem ipsum dolor sit amet, consetetur sadipscing elitr.'
   })
 });
});
</script>
<script>
    $(function () {
      bsCustomFileInput.init();
    });
</script>
<script>
$(function () {
    $.ajaxSetup({
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
    });

    $('#province').on('change', function () {
        $.ajax({
            url: '{{ route('city.store') }}',
            method: 'POST',
            data: {id: $(this).val()},
            success: function (response) {
                $('#city').empty();

                $.each(response, function (id, name) {
                    $('#city').append(new Option(name, id))
                })
            }
        })
    });
    $('#city').on('change', function () {
        $.ajax({
            url: '{{ route('district.kec') }}',
            method: 'POST',
            data: {id: $(this).val()},
            success: function (response) {
                $('#kec').empty();

                $.each(response, function (id, name) {
                    $('#kec').append(new Option(name, id))
                })
            }
        })
    });
    $('#kec').on('change', function () {
        $.ajax({
            url: '{{ route('village.desa') }}',
            method: 'POST',
            data: {id: $(this).val()},
            success: function (response) {
                $('#desa').empty();

                $.each(response, function (id, name) {
                    $('#desa').append(new Option(name, id))
                })
            }
        })
    });
});
</script>
@stop
