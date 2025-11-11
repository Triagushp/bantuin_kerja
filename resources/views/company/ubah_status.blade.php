@extends('layouts.company')

@section('title') {{ 'Ubah Status' }} @endsection

@section('content_header')
<h1>Ubah Status Pelamar di Posisi {{$lowongan->nama}}</h1>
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
                  <li class="breadcrumb-item"><a href="/company/pendaftar">Pendaftar</a></li>
                  <li class="breadcrumb-item active" aria-current="page">Ubah Status</li>
                </ol>
              </nav>
            </div>
          </div>
          <!-- Card stats -->
          </div>
        </div>
      </div>
 
<div class="row">
    @if ($message = Session::get('success'))

    @endif
    <div class="container-fluid mt--6">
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
        <div class="card card-warning card-outline">
						<div class="card-header text-center">
				Detail Pelamar
			</div>
          <div class="card-body box-profile">
           

            <h3 class="profile-username text-center">{{ $pegawai->nama }}</h3>

            <p class="text-muted text-center">{{ $pegawai->email }}</p>

            <p class="text-muted text-center">{{ $pegawai->telp }}</p>
            <ul class="list-group list-group-unbordered mb-3">
                <li class="list-group-item">
                    <b>Kode Registrasi</b> <a class="float-right">{{ $pegawai->kode_transaksi }}</a>
                  </li>
              <li class="list-group-item">
                <b>Tanggal Lahir</b> <a class="float-right">{{ $pegawai->tgl_lahir }}</a>
              </li>
              <li class="list-group-item">
                <b>Tempat Lahir</b> <a class="float-right">{{ $pegawai->tempat_lahir }}</a>
              </li>
              <li class="list-group-item">
                <b>Gender</b> <a class="float-right">{{ $pegawai->jenis }}</a>
              </li>
              <li class="list-group-item">
                <b>Agama</b> <a class="float-right">{{ $pegawai->agama }}</a>
              </li>
              <li class="list-group-item">
                <b>Asal Sekolah</b> <a class="float-right">{{ $pegawai->sekolah }}</a>
              </li>
              <li class="list-group-item">
                <b>Lulusan</b> <a class="float-right">@foreach($sekolah as $s) @if($s->id==$pegawai->jurusan) {{$s->nama}} @endif @endforeach</a>
              </li>
              <li class="list-group-item">
                <b>NIK</b> <a class="float-right">{{ $pegawai->ktp }}</a>
              </li>
            </ul>
          </div>
        </div>
      </div>
  <div class="col-md-4">
	  <!-- Profile Image -->
        <div class="card card-primary card-outline">
			<div class="card-header text-center">
				Detail Lowongan
			</div>
          <div class="card-body box-profile">
            <div class="text-center">
            </div>

            <h3 class="profile-username text-center">{{ $lowongan->nama }}</h3>

            <p class="text-muted text-center">{{ $lowongan->tipe }}</p>

            <p class="text-muted text-center">-</p>
            <ul class="list-group list-group-unbordered mb-3">
				<li class="list-group-item">
                    <b>Level</b> <a class="float-right">{{ $lowongan->level_pekerjaan }}</a>
                  </li>
                <li class="list-group-item">
                    <b>Jumlah</b> <a class="float-right">{{ $lowongan->jumlah }}</a>
                  </li>
         
              <li class="list-group-item">
                <b>Lulusan</b> <a class="float-right">@foreach($sekolah as $s) @if($s->id==$lowongan->lulusan) {{$s->nama}} @endif @endforeach</a>
              </li>
              <li class="list-group-item">
                <b>Jurusan</b> <a class="float-right">{{ $lowongan->jurusan}}</a>
              </li>
            </ul>
          </div>


          <!-- /.card-body -->
        </div>
  </div>
	  <div class="col-md-4">
	  <!-- Profile Image -->
        <div class="card card-danger card-outline">
			<div class="card-header text-center">
				Status Lamaran
			</div>
          <div class="card-body box-profile">
            <div class="text-center">
            </div>

            <h3 class="profile-username text-center">
				@if($sp->status=="1")<span class="badge badge-info" style="font-size:18px!important">Tahap Pendaftaran</span>
										@elseif($sp->status=="2")<span class="badge badge-primary" style="font-size:18px!important">Lolos  Administrasi</span>
										@elseif($sp->status=="3")<span class="badge badge-warning" style="font-size:18px!important">Lolos Psikotest</span>
										@elseif($sp->status=="4")<span class="badge badge-dark" style="font-size:18px!important">Lolos Interview</span>
                    @elseif($sp->status=="5")<span class="badge badge-warning" style="font-size:18px!important">Tanda Tangan Kontrak</span>
										@elseif($sp->status=="6")<span class="badge badge-success" style="font-size:18px!important">Diterima</span>
										@elseif($sp->status=="7")<span class="badge badge-danger" style="font-size:18px!important">Tidak Lolos</span>
										@endif  
			</h3><br>
			  <h5 class="text-center">Ubah Status Pelamar </h5>
  				<form action="/company/perusahaan/updatestatus" method="POST" enctype="multipart/form-data">
                @csrf
					<input type="hidden" value="{{$sp->id}}" name="id_pengumuman">
					<select class="form-control" name="status">
						<option value="" selected disabled>==Pilih Status==</option>
						<option value="1" @if($sp->status=="1")selected @endif>Tahap Pendaftaran</option>
						<option value="2" @if($sp->status=="2")selected @endif>Lolos Administrasi</option>
						<option value="3" @if($sp->status=="3")selected @endif>Lolos Psikotest</option>
						<option value="4" @if($sp->status=="4")selected @endif>Lolos Interview</option>
            <option value="5" @if($sp->status=="5")selected @endif>Tanda Tangan Kontrak</option>
						<option value="6" @if($sp->status=="6")selected @endif>Diterima</option>
						<option value="7" @if($sp->status=="7")selected @endif>Tidak Lolos</option>
					</select>
					<button type="submit" class="btn mt-2 btn-block btn-primary">Submit</button>
			  	</form>
          </div>


          <!-- /.card-body -->
        </div>
  </div>
</div>
@stop

@section('css')
<link rel="stylesheet" href="/css/admin_custom.css">
<!-- DataTables -->
<link rel="stylesheet" href="{{ asset('vendor/sweetalert2-theme-bootstrap-4/bootstrap-4.min.css') }}">
<link rel="stylesheet" href="{{ asset('vendor/sweetalert2/bootstrap-4.min.css') }}">
<link rel="stylesheet" href="{{ asset('vendor/toastr/toastr.min.css') }}">
<link rel="stylesheet" href="{{ asset('vendor/datatables/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" href="{{ asset('vendor/datatables-plugins/responsive/css/responsive.bootstrap4.min.css') }}">
<link rel="stylesheet" href="{{ asset('vendor/datatables-plugins/buttons/css/buttons.bootstrap4.min.css') }}">
@stop

@section('js')
<script> console.log('Hi!'); </script>
<!-- DataTables  & Plugins -->
<script src="{{ asset('vendor/sweetalert2/sweetalert2.min.js') }}"></script>
<script src="{{ asset('vendor/sweetalert2/sweetalert2.all.min.js') }}"></script>
<script src="{{ asset('vendor/toastr/toastr.min.js') }}"></script>
<script src="{{ asset('vendor/bs-custom-file-input/bs-custom-file-input.min.js') }}"></script>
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
@stop