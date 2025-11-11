@extends('layouts.company')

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
              <h6 class="h2 text-white d-inline-block mb-0">Perusahaan</h6>
              <nav aria-label="breadcrumb" class="d-none d-md-inline-block ml-md-4">
                <ol class="breadcrumb breadcrumb-links breadcrumb-dark">
                  <li class="breadcrumb-item"><a href="/company"><i class="fas fa-home"></i></a></li>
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
        <div class="col-xl-6">
          <div class="card">
            <div class="card-header border-0">
              <div class="row align-items-center">
                <div class="col">
                  <div class="alert alert-primary" role="alert">
                    Selamat Datang Perusahaan {{ Auth::user()->name }}
                  </div>
                  <h3 class="mb-0">Profil</h3>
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
                </div>
              </div>
            </div>
              </div>
            </div>
          </div>

      </div>
@endsection