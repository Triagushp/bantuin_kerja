@extends('layouts.company')

@section('title') {{ 'Tambah Lowongan' }} @endsection

@section('content_header')
<h1>Lowongan Perusahaan</h1>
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
              <li class="breadcrumb-item active" aria-current="page">Tambah Lowongan</li>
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
      <div class="col-xl-12">
        <div class="card">
          <div class="card-header border-0">
            <div class="row align-items-center">
              <div class="col">
                <div class="col-md-auto ">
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

                  <form action="savelowongan" method="POST" enctype="multipart/form-data">
                    @csrf

                    <h6 class="heading-small text-muted mb-2">Form Tambah Lowongan</h6>
                    <div class="pl-lg-4">
                      <div class="row">
                        <div class="form-row card-body">
                          <div class="form-group col-md-6">
                            <label for="contoh2">Nama Lowongan</label>
                            <input type="hidden" value="1" name="status">
                            <input type="text" class="form-control" id="nama" name="nama_lw" placeholder="Nama Lowongan" required>
                          </div>
                          <div class="form-group col-md-6">
                            <label for="contoh1">Jumlah</label>
                            <input type="number" class="form-control" id="jumlah" min="1" name="jumlah" placeholder="Jumlah yang Dibutuhkan" required>
                          </div>
                          <div class="form-group col-md-6">
                            <label for="contoh2">Valid</label>
                            <input type="date" class="form-control" id="valid" name="valid" placeholder="Tanggal Valid Lowongan" required>
                          </div>
                          <div class="form-group col-md-6">
                            <label for="contoh2">Tipe Lowongan</label>
                            <select name="tipe" id="tipe" class="form-control" required>
                              <option value="">== Pilih Tipe Lowongan ==</option>
                              <option value="Full Time">Full Time</option>
                              <option value="Part Time">Part Time</option>
                            </select>
                          </div>
                          <div class="form-group col-md-6">
                            <label for="lulusan">Lulusan</label>
                            <select id="lulusan" name="lulusan" class="form-control" required>
                              <option value="">== Pilih Lulusan ==</option>
                              @foreach($sekolah as $s)
                              <option value="{{$s->id}}">{{$s->nama}}</option>
                              @endforeach
                            </select>
                          </div>
                          <div class="form-group col-md-6">
                            <label for="contoh2">Jurusan</label>
                            <input type="text" class="form-control" id="jurusan" name="jurusan" placeholder="Jurusan" required>
                          </div>
                          <div class="form-group col-md-6">
                            <label for="contoh2">Level Pekerjaan</label>
                            <input type="text" class="form-control" id="level" name="level" placeholder="Level Pekerjaan" required>
                          </div>
                          <div class="form-group col-md-6">
                            <label for="contoh2">Keterangan Lowongan</label>
                            <textarea class="form-control" id="keterangan" name="keterangan">-</textarea>
                          </div>
                        </div>
                      </div>
                      <button type="submit" class="btn btn-block btn-primary">Submit</button>
                    </div>
                  </form>
                </div>
              </div>
            </div>

            @endsection

            @push('script')
            <script src="https://cdn.ckeditor.com/ckeditor5/35.0.1/classic/ckeditor.js"></script>
            <script>
              ClassicEditor
                .create(document.querySelector('#keterangan'))
                .then(editor => {
                  console.log(editor);
                })
                .catch(error => {
                  console.error(error);
                });
            </script>
            @endpush