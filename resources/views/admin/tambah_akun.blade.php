@extends('layouts.admin')

@section('title') {{ 'Tambah Akun Perusahaan' }} @endsection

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
                  <li class="breadcrumb-item"><a href="/admin/manajemen">Manajemen Akun</a></li>
                  <li class="breadcrumb-item active" aria-current="page">Tambah Akun</li>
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

            <form action="saveakun" method="POST" enctype="multipart/form-data">
                @csrf
				
			<h6 class="heading-small text-muted mb-2">Form Tambah Akun</h6>
                <div class="pl-lg-4">
                  <div class="row">
                <div class="form-row card-body">
                    <div class="form-group col-md-6">
                        <label for="contoh2">Nama Perusahaan</label>
                        <input type="text" class="form-control" id="name" name="name" placeholder="Nama Perusahaan" required>
                    </div>
					<div class="form-group col-md-6">
                        <label for="contoh1">Email</label>
                        <input type="email" class="form-control" id="email" name="email" placeholder="Email" required>
                    </div>
					<div class="form-group col-md-6">
                        <label for="contoh2">No Telp</label>
                        <input type="number" class="form-control" id="telp" name="telp" placeholder="Nomor Telepon" required>
                    </div>
					<div class="form-group col-md-6">
                        <label for="contoh2">Password</label>
                        <input id="password-field" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password" placeholder="Enter Password">
                        {{-- <span toggle="#password-field" class="fa fa-fw fa-eye field-icon toggle-password"></span> --}}
                    </div>
                    <div class="form-group col-md-6">
                        <label for="contoh2">Confirm Password</label>
                        <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password" placeholder="Confirm Password">
                        {{-- <span toggle="#password-confirm" class="fa fa-fw fa-eye field-icon toggle-confirmpassword"></span> --}}
                    </div>
                </div>
                </div>
				<button type="submit" class="btn btn-block btn-primary">Submit</button>
              </div>	
            </form>
        </div>
	</div>
</div>

@stop

@push('script')
<script>
$(".toggle-password").click(function() {

  $(this).toggleClass("fa-eye fa-eye-slash");
  var input = $($(this).attr("toggle"));
  if (input.attr("type") == "password") {
    input.attr("type", "text");
  } else {
    input.attr("type", "password");
  }
});

$(".toggle-confirmpassword").click(function() {

  $(this).toggleClass("fa-eye fa-eye-slash");
  var input = $($(this).attr("toggle"));
  if (input.attr("type") == "password") {
    input.attr("type", "text");
  } else {
    input.attr("type", "password");
  }
});
</script>
@endpush