@extends('layouts.company')

@section('title') {{ 'Detail Pendaftar' }} @endsection

@section('content_header')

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
                  <li class="breadcrumb-item"><a href="/company"><i class="fas fa-home"></i></a></li>
                  <li class="breadcrumb-item"><a href="/company/pendaftar">Pendaftar</a></li>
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
			      <img src="{{ asset ('storage/foto_diri/'. $pegawai->foto_diri) }}"  style="width:150px;display: block;margin: 0 auto;" class="img-fluid"><br>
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
                <b>Lulusan</b> <a class="float-right">{{ $pegawai1->nama }}</a>
              </li>
              <li class="list-group-item">
                <b>NIK</b> <a class="float-right">{{ $pegawai->ktp }}</a>
              </li>
            </ul>
          </div>
          {{-- <a href="/pendaftar_user/detail/{{ $pegawai1->kode_transaksi }}" class="btn btn-warning">Edit</a> --}}

          <!-- /.card-body -->
        </div>
        <!-- /.card -->
      </div>
  <div class="col-md-8">
            <div class="card">
              <div class="card-header p-2">
                <ul class="nav nav-pills">
                  <li class="nav-item"><a class="nav-link active" href="#activity" data-toggle="tab">Data Alamat</a></li>
                  <li class="nav-item"><a class="nav-link" href="#timeline" data-toggle="tab">Dokumen</a></li>
                  <li class="nav-item"><a class="nav-link" href="#timeline2" data-toggle="tab">Resume</a></li>
                </ul>
              </div><!-- /.card-header -->
              <div class="card-body">
                <div class="tab-content">
                  <div class="tab-pane active" id="activity">
                    <div class="card-body">
                    <strong>Alamat</strong>
                    <p class="text-muted">
                        {{ $pegawai1->alamat }}
                    </p>
                    <hr>
                    <strong>No Rumah</strong>
                    <p class="text-muted">
                        {{ $pegawai1->no_rumah }}
                    </p>
                    <hr>
                    <strong>RT/RW</strong>
                    <p class="text-muted">{{ $pegawai1->rt }}/{{ $pegawai1->rw }}</p>
                    <hr>
                    <strong>Dusun/Desa</strong>
                    <p class="text-muted">{{ $pegawai1->dusun }}/{{ $desa->name ?? 'None'}}</p>
                    <hr>
                    <strong>Kec/Kab</strong>
                    <p class="text-muted">{{ $kec->name }}/{{ $kab->name }}</p>
                    <hr>
                    <strong>Provinsi</strong>
                    <p class="text-muted">{{ $pro->name }}</p>
                    <hr>
                    </div>
                  </div>
                  <div class="tab-pane" id="timeline">
                    <div class="card-body">
                        <strong>Foto Dokumen</strong>
                        <details>
                            <img class="img-fluid " src="{{ asset ('storage/foto_ktp/'. $pegawai->foto_ktp) }}" style="width:200px;display: block; margin: 0 auto;" alt="User profile picture">
                        </details>
                        <hr>
						            <strong>Kartu Kuning</strong>
                        <details><br>
                        @if($pegawai->kartu_kuning!='')
                            <img class="img-fluid " src="{{ asset ('storage/kartu_kuning/'. $pegawai->kartu_kuning) }}" style="width:200px;display: block; margin: 0 auto;" alt="User profile picture">
                        @else
                        <a href="/user/pendaftar/kartukuning">Belum Upload Kartu Kuning</a>
							          {{-- <h5>Belum Upload Kartu Kuning</h5> --}}
							          @endif
                        </details>
                        <hr>
                        <details>
                            <summary>CV</summary>
                            {{-- <object data="{{ asset ('storage/cv/'. $pegawai->foto_resmi) }}" type="application/pdf" width="100%" height="600px"><h4> --}}
                              <a href="{{ asset ('storage/cv/'. $pegawai->cv) }}">Download CV</a></h4></object>
                        </details>
                        <hr>
                        <strong>Foto Sertifikat Vaksin</strong>
                        <details>
                          @if($pegawai->bukti_vaksin!='')
                            <img class="img-fluid " src="{{ asset ('storage/bukti_vaksin/'. $pegawai->bukti_vaksin) }}" style="width:200px;display: block; margin: 0 auto;" alt="User profile picture">
                          @else
                            <a href="/user/pendaftar/kartukuning">Belum Upload Sertifikat Vaksin</a>
							            @endif
                        </details>
                        <hr>
                        <strong>Foto SKCK</strong>
                        <details>
                          @if($pegawai->skck!='')
                            <img class="img-fluid " src="{{ asset ('storage/skck/'. $pegawai->skck) }}" style="width:200px;display: block; margin: 0 auto;" alt="User profile picture">
                          @else
                            <a href="/user/pendaftar/kartukuning">Belum Upload SKCK</a>
							            @endif
                        </details>
                        <hr>
                    </div>
                  </div>
                  <div class="tab-pane" id="timeline2">
                    <div class="card-body">
                    <strong>Resume</strong>
                    <p class="text-muted">
                        {{ $pegawai->resume }}
                    </p>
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
