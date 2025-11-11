@extends('layouts.admin')

@section('title') {{ 'Profil' }} @endsection

@section('content_header')
<h1>Profil</h1>
@stop

@section('content')
<div class="header bg-primary pb-6">
  <div class="container-fluid">
    <div class="header-body">
      <div class="row align-items-center py-4">
        <div class="col-lg-6 col-7">
          <h6 class="h2 text-white d-inline-block mb-0">Profile</h6>
          <nav aria-label="breadcrumb" class="d-none d-md-inline-block ml-md-4">
            <ol class="breadcrumb breadcrumb-links breadcrumb-dark">
              <li class="breadcrumb-item"><a href="/admin"><i class="fas fa-home"></i></a></li>
              {{-- <li class="breadcrumb-item"><a href="/user">Beranda</a></li> --}}
              <li class="breadcrumb-item active" aria-current="page">Ubah Password</li>
            </ol>
          </nav>
        </div>
      </div>
      <!-- Card stats -->
    </div>
  </div>
</div>
</div>
<div class="container-fluid mt--6">
  <div class="row">
    <div class="col-md-12">
      <div class="card">
        <div class="card-header border-0">
          <div class="row align-items-center">
            <div class="col">
              <div class="alert alert-primary" role="alert">
                Selamat Datang {{ Auth::user()->name }}
              </div>
              <h3 class="mb-0">Ubah Password</h3>
              @if($errors->any())
              <div class="alert alert-danger">
                <strong>Error!</strong>
                <ul>
                  <br>
                  @foreach ($errors->all() as $error)
                  <li>{{$error}}</li>
                  @endforeach
                </ul>
              </div>
              @endif
              @if ($message = Session::get('success'))
              <br>
              <div class="alert alert-success alert-block">
                <button type="button" class="close" data-dismiss="alert">×</button>
                <strong>{{ $message }}</strong>
              </div>
              @endif
              <hr class="mt-2 mb-3">
              <form action="update_password" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row">
                  <div class="col-lg-12">
                    <div class="form-group">
                      <label class="form-control-label" for="input-psw">Ubah Password</label>
                      <input type="password" name="psw_baru" class="form-control col-md-6" placeholder="Masukkan Password Baru" required>
                      <input type="submit" name="ganti" value="Ubah Password" class="btn btn-primary mt-3">
                    </div>
                  </div>
                </div>
              </form>
              <br>
            </div>
          </div>
        </div>
        <div class="card-body">
          <h3 class="mb-10">Edit Profile</h3>
          <form action="update-profil" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row">
              <div class="form-group col-md-6">
                <label>Nama Dinas</label>
                <input type="text" name="nama_dinas" value="{{$profil[0]->nama_dinas}}" class="form-control" placeholder="Masukkan Nama Dinas" required>
              </div>
              <div class="form-group col-md-6">
                <label>Logo</label>
                <input type="hidden" name="logo_lama" value="{{$profil[0]->logo}}">
                <input type="file" name="logo" class="form-control" placeholder="Upload Logo" accept="image/jpg, image/jpeg, image/png">
              </div>
              <div class="form-group col-md-6">
                <label>Poster</label>
                <input type="hidden" name="poster_lama" value="{{$profil[0]->poster}}">
                <input type="file" name="poster" value="{{$profil[0]->poster}}" class="form-control" placeholder="Upload Poster" accept="image/jpg, image/jpeg, image/png">
              </div>
              <div class="form-group col-md-6">
                <label>Video</label>
                <input type="hidden" name="video_lama" value="{{$profil[0]->video}}">
                <input type="file" name="video" value="{{$profil[0]->video}}" class="form-control" placeholder="Upload Video" accept="video/mp4">
              </div>
              <div class="form-group col-md-6">
                <label>Email</label>
                <input type="email" name="email" value="{{$profil[0]->email}}" class="form-control" placeholder="Masukkan Email" required>
              </div>
              <div class="form-group col-md-6">
                <label>Whatsapp</label>
                <input type="text" name="wa" value="{{$profil[0]->wa}}" class="form-control" placeholder="Masukkan Wa" required>
              </div>
              <div class="form-group col-md-6">
                <label>Telp</label>
                <input type="text" name="telp" value="{{$profil[0]->telp}}" class="form-control" placeholder="Masukkan Nomor Telephone" required>
              </div>
              <div class="form-group col-md-6">
                <label>Alamat</label>
                <textarea class="form-control" rows="5" name="alamat" required>{{$profil[0]->alamat}}</textarea>
              </div>
              <div class="form-group col-md-12">
                <button type="submit" class="btn btn-primary btn-block">Update Profile</button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

</div>
@endsection