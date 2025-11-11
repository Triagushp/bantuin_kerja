@extends('layouts.app')

@section('title') {{ 'Upload Kartu Kuning' }} @endsection

@section('content_header')
<h1>Form Upload Kartu Kuning</h1>
@stop

@section('content')
<div class="header bg-primary pb-6">
      <div class="container-fluid">
        <div class="header-body">
          <div class="row align-items-center py-4">
            <div class="col-lg-6 col-7">
              <h6 class="h2 text-white d-inline-block mb-0">Lowongan</h6>
              <nav aria-label="breadcrumb" class="d-none d-md-inline-block ml-md-4">
                <ol class="breadcrumb breadcrumb-links breadcrumb-dark">
                  <li class="breadcrumb-item"><a href="#"><i class="fas fa-home"></i></a></li>
                  <li class="breadcrumb-item"><a href="#">Beranda</a></li>
                  <li class="breadcrumb-item active" aria-current="page">Default</li>
                </ol>
              </nav>
            </div>
          </div>
          <!-- Card stats -->
          </div>
        </div>
      </div>
    </div>
    
@if(!empty($data_diri))
    <div class="container-fluid mt--6" style="display:none">
@else
    <div class="container-fluid mt--6">
@endif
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

      <div class="row">
        <div class="col-xl-12">
          <div class="card">
            <div class="card-header border-0">
              <div class="row align-items-center">
                <div class="col">
            <form action="upload/kartukuning" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-row card-body">
                        <div class="form-group col-md-12 mt-4">
                                <label for="contohupload1"><b>Upload Kartu Kuning</b></label>
                                <p class="mt-2"><font color='red'>Hanya Format .png, .jpeg, .jpg dan ukuran 2 mb</font></p>
                                <input type="file" class="form-control " id="kartu_kuning" name="kartu_kuning" accept=".png, .jpg, .jpeg">
                        </div>
                        <div class="form-group col-md-12 mt-4">
                                <label for="contohupload1"><b>Upload Sertifikat Vaksin</b></label>
                                <p class="mt-2"><font color='red'>Hanya Format .png, .jpeg, .jpg dan ukuran 2 mb</font></p>
                                <input type="file" class="form-control " id="bukti_vaksin" name="bukti_vaksin" accept=".png, .jpg, .jpeg">
                        </div>
                        <div class="form-group col-md-12 mt-4">
                                <label for="contohupload1"><b>Upload SKCK</b></label>
                                <p class="mt-2"><font color='red'>Hanya Format .png, .jpeg, .jpg dan ukuran 2 mb</font></p>
                                <input type="file" class="form-control " id="skck" name="skck" accept=".png, .jpg, .jpeg">
                        </div>
                  <button type="submit" class="btn mt-2 btn-block btn-primary">Submit</button>
                </div>
              </div>

            </form>
        </div>
    </div>
@stop

