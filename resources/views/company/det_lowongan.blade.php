@extends('layouts.company')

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
              <h6 class="h2 text-white d-inline-block mb-0">Perusahaan</h6>
              <nav aria-label="breadcrumb" class="d-none d-md-inline-block ml-md-4">
                <ol class="breadcrumb breadcrumb-links breadcrumb-dark">
                  <li class="breadcrumb-item"><a href="/company"><i class="fas fa-home"></i></a></li>
                  <li class="breadcrumb-item"><a href="/company/lowongan">Lowongan</a></li>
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
			      <img src="{{ asset ('storage/logo/'. $pegawai->logo) }}" style="width:150px;display: block;margin: 0 auto;" class="img-fluid">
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
        </div>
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
                  </div>
                  <div class="tab-pane" id="timeline">
                    <div class="card-body">
						<p>{!!$lowo->keterangan!!}</p>
                        <hr>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
</div>
@else
<h3>Tidak Ada Data yang Ditampilkan,Peserta Ini Belum Melengkapi Data Diri</h3>
@endif
@stop