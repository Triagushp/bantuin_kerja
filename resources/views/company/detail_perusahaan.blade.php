@extends('layouts.company')

@section('title') {{ 'Detail Perusahaan Job Fair' }} @endsection

@section('content_header')
<h1>Detail Perusahaan JobFair</h1>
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
                  <li class="breadcrumb-item"><a href="/company/perusahaan">Perusahaan</a></li>
                  <li class="breadcrumb-item active" aria-current="page">Detail</li>
                </ol>
              </nav>
            </div>
          </div>
          <!-- Card stats -->
          </div>
        </div>
      </div>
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
             <img src="{{ asset ('storage/logo/'. $pegawai->logo) }}"  style="width:150px;display: block;margin: 0 auto;" class="img-fluid"><br>
            {{-- <img class="img-fluid " src="{{ url('jobfair-1/storage/app/public/vendor/adminlte/data_foto/bukti_registrasi').'/'.$pegawai->logo }}" alt="User profile picture" style="width:200px;display:block;margin:0 auto"> --}}
            <h3 class="profile-username text-center">{{ $pegawai->nama }}</h3>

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
                  <li class="nav-item"><a class="nav-link active" href="#activity" data-toggle="tab">Data Alamat</a></li>
                  <li class="nav-item"><a class="nav-link" href="#timeline" data-toggle="tab">Dokumen</a></li>
					        <li class="nav-item"><a class="nav-link" href="#pideo" data-toggle="tab">Video</a></li>
                  <!-- <li class="nav-item"><a class="nav-link" href="#timeline2" data-toggle="tab">Upload</a></li> -->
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
                    <p class="text-muted">{{ $pegawai1->dusun }}/{{ $desa->name}}</p>
                    <hr>
                    <strong>Kec/Kab</strong>
                    <p class="text-muted">{{ $kec->name }}/{{ $kab->name }}</p>
                    <hr>
                    <strong>Provinsi</strong>
						
                    <p class="text-muted">{{ $pro->name }}</p>
                    <hr>
                    </div>
                    {{-- <a href="/pendaftar_user/detail/{{ $pegawai1->kode_transaksi }}" class="btn btn-warning">Edit</a> --}}
                     <!-- /.card-body -->
                  </div>
                  <div class="tab-pane" id="timeline">
                    <div class="card-body">
                        <strong>Logo</strong>
                        <details>
                            <img class="img-fluid "  style="width:200px;display: block;margin: 0 auto;" src="{{ asset ('storage/logo/'. $pegawai->logo) }}" alt="User profile picture">
                        </details>
                        <hr>
                    </div>
                  </div>
				        <div class="tab-pane" id="pideo">
                  <div class="card-body">
                  @if($pegawai->video!='')
                  <video width="100%" height="auto" controls>
                    <source src="{{ asset ('storage/video/'. $pegawai->video) }}" type="video/mp4">
                  </video>
                  @else
						    <h4>Belum Ada Video</h4>
						    @endif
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