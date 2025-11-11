@extends('layouts.company')

@section('title') {{ 'Edit Perusahaan' }} @endsection

@section('content_header')
    <h1>Daftar Perusahaan</h1>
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
                  <li class="breadcrumb-item active" aria-current="page">Edit Perusahaan</li>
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
				@elseif($message = Session::get('error'))
					         <div class="alert alert-danger">
           <button type="button" class="close" data-dismiss="alert">×</button>
				  <strong>{{ $message }}</strong>
        </div>
				@endif

            <form action="/company/perusahaan/updateperusahaan" method="POST" enctype="multipart/form-data">
                @csrf
				
			<h6 class="heading-small text-muted mb-2">Data Perusahaan</h6>
                <div class="pl-lg-4">
                  <div class="row">
                <div class="form-row card-body">
                    <div class="form-group col-md-6">
                        <label for="contoh2">Nama Perusahaan</label>
                        <input type="text" class="form-control" id="nama" name="nama_pt" placeholder="Nama Perusahaan" value="{{$pegawai->nama}}" required>
                    </div>
					<div class="form-group col-md-6">
                        <label for="contoh1">Jenis Perusahaan</label>
                        <input type="text" class="form-control" id="jenis"  name="jenis_pt" placeholder="Jenis Perusahaan" value="{{$pegawai->jenis}}"  required>
                    </div>
					<div class="form-group col-md-6">
                        <label for="contoh2">No Telp</label>
                        <input type="number" class="form-control" id="telp" name="telp" placeholder="Masukkan No Telp" value="{{$pegawai->telp}}" required>
                    </div>
					<div class="form-group col-md-6">
                        <label for="contoh2">Bidang</label>
                        <input type="text" class="form-control" id="bidang" value="{{$pegawai->bidang}}" name="bidang" placeholder="Bidang" required>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="agama">Email</label>
                        <input type="text" class="form-control" id="email" name="email" placeholder="Email" value="{{$pegawai->email}}" readonly>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="contoh2">Logo (Format .png atau .jpg, Maksimal 1 Mb)</label>
                        <input type="file" class="form-control" id="logo" name="logo" placeholder="Logo Perusahaan" accept=".png, .jpg, .jpeg"><br>
						<img class="img-fluid " src="{{ asset ('storage/logo/'. $pegawai->logo) }}" style="height:100px">
                    </div>
                    <div class="form-group col-md-6">
                        <label for="contoh2">Video (Format Mp4, Maksimal 10 Mb)</label>
                        <input type="file" class="form-control" id="video" name="video" placeholder="Video" accept=".mp4"><br>
						<video width="100%" height="240" controls>
						<source src="{{ asset ('storage/video/'. $pegawai->video) }}" type="video/mp4">
						</video>
                    </div>
                </div>
              </div>	
			</div>
              <hr class="my-4" />
                <!-- Address -->
                <h6 class="heading-small text-muted mb-4">Data Alamat</h6>
                <div class="pl-lg-4">
                  <div class="row">
                    <div class="form-group col-md-6">
                        <label for="contoh1">Provinsi</label>
                        <!-- <input type="text" class="form-control" id="provinsi" name="provinsi" placeholder="Masukkan Nama Provinsi" value="{{ Request::old('provinsi') }}"> -->
                        <select name="province" id="province" class="form-control" value="{{ Request::old('province') }}" required>
                            <option value="">== Select Provinsi ==</option>
                            @foreach ($provinces as $code => $name)
                                <option value="{{ $code }}"  @if ($pegawai1->provinsi == $code){{'selected="selected"'}}@endif >{{ $name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="contoh1">Kabupaten/Kota</label>
                        <!-- <input type="text" class="form-control" id="kab" name="kab" placeholder="Masukkan Nama Kota" value="{{ Request::old('kab') }}"> -->
                        <select name="city" id="city" class="form-control" required>
                            <option value="">== Select Kota ==</option>
							@foreach ($kab as $kab)
                                <option value="{{ $kab->code }}"  @if ($pegawai1->kab == $kab->code){{'selected="selected"'}}@endif >{{ $kab->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="contoh1">Kecamatan</label>
                        <select name="kec" id="kec" class="form-control" required>
                            <option value="">== Select Kecamatan ==</option>
							@foreach ($kec as $kec)
               <option value="{{ $kec->code }}"  @if ($pegawai1->kec == $kec->code){{'selected="selected"'}}@endif >{{ $kec->name }}</option>
                            @endforeach
                        </select>
                      </div>
                    <div class="form-group col-md-6">
                        <label for="contoh1">Desa</label>
                        <select name="desa" id="desa" class="form-control"  required>
                            <option value="">== Pilih Desa ==</option>
							@foreach ($desa as $desa)
                                <option value="{{ $desa->id }}"  @if ($pegawai1->desa == $desa->id){{'selected="selected"'}}@endif >{{ $desa->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="contoh1">Nama Dusun</label>
                        <input type="text" class="form-control" id="dusun" name="dusun" placeholder="Masukkan Nama Dusun" value="{{ $pegawai1->dusun }}" required>
                    </div>
					<div class="form-group col-md-6">
                        <label for="contoh1">Alamat</label>
                        <input type="text" class="form-control" id="alamat" name="alamat" placeholder="Masukkan Alamat Perusahaan" value="{{ $pegawai1->alamat }}" required>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="contoh1">No Alamat Perusahaan</label>
                        <input type="text" class="form-control" id="no_rumah" name="no_rumah" placeholder="Masukkan No Alamat Perusahaan" value="{{ $pegawai1->no_rumah }}" required>
                    </div>
                    <div class="form-group col-md-3">
                        <label for="contoh1">RT</label>
                        <input type="text" class="form-control" id="rt" name="rt" placeholder="Masukkan RT" value="{{ $pegawai1->rt }}" required>
                    </div>
                    <div class="form-group col-md-3">
                        <label for="contoh1">RW</label>
						<input type="hidden" class="form-control" id="kode" name="kode" value="">
                        <input type="text" class="form-control" id="rw" name="rw" placeholder="Masukkan RW" value="{{ $pegawai1->rw }}" required>
                    </div>
                </div>
                </div>
				  <button type="submit" class="btn mt-2 btn-block btn-primary">Submit</button>
              </div>
            </form>
        </div>
	</div>
	
</div>

@endsection

@push('script')
<script>
$(function () {
    $.ajaxSetup({
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
    });

    $('#province').on('change', function () {
        $.ajax({
            url: "{{ route('city.store') }}",
            method: 'GET',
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
            url: "{{ route('district.kec') }}",
            method: 'GET',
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
            url: "{{ route('village.desa') }}",
            method: 'GET',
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
@endpush
