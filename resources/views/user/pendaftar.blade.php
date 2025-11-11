@extends('layouts.app')

@section('title') {{ 'Pendaftar' }} @endsection

@section('content')
<div class="header bg-primary pb-6">
      <div class="container-fluid">
        <div class="header-body">
          <div class="row align-items-center py-4">
            <div class="col-lg-6 col-7">
              <h6 class="h2 text-white d-inline-block mb-0">User</h6>
              <nav aria-label="breadcrumb" class="d-none d-md-inline-block ml-md-4">
                <ol class="breadcrumb breadcrumb-links breadcrumb-dark">
                  <li class="breadcrumb-item"><a href="/user"><i class="fas fa-home"></i></a></li>
                  {{-- <li class="breadcrumb-item"><a href="#">Beranda</a></li> --}}
                  <li class="breadcrumb-item active" aria-current="page">Data Pendaftar</li>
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
    <div class="container-fluid mt--6">

      <div class="row">
        <div class="col-xl-12">
          <div class="card">
            <div class="card-header border-0">
              <div class="row align-items-center">
                <div class="card-header border-0 justify-content-between">
                    <h2 class="">Data Peserta Jobfair</h2>
                    <div class="col-md-auto">
                    @if($message = Session::get('error'))
                    <div class="alert alert-danger">
                        <button type="button" class="close" data-dismiss="alert"> ×</button>
                        <strong>{{ $message }}</strong>
                    </div>
                    @endif @if ($message = Session::get('success'))
                    <div class="alert alert-success alert-block">
                        <button type="button" class="close" data-dismiss="alert"> ×</button>
                        <strong>{{ $message }}</strong>
                    </div>
                    @endif
                  </div>
                </div>
            <!-- Light table -->
            <div class="table-responsive">
              <table class="table align-items-center table-flush" id="user-datatables">
                <thead class="thead-light">
                  <tr role="row">
                    <th scope="col" class="sorting" aria-label="Kode Registrasi: activate to sort column ascending">Kode Registrasi</th>
                    <th scope="col" class="sorting" aria-label="Nama: activate to sort column ascending">Nama</th>
                    <th scope="col" class="sorting" aria-label="Email: activate to sort column ascending">Email</th>
                    <th scope="col" class="sorting" data-sort="">Opsi</th>
                  </tr>
                </thead>
                <tbody class="list">
                  <tr role="row" class="odd">
                    <td>{{ $pegawai->kode_transaksi }}</td>
                    <td>{{ $pegawai->name }}</td>
                    <td>{{ $pegawai->email }}</td>
                    @if(empty($data_diri))
                    <td >
                    </td>
                    @else
                    <td>
                        <a href="/user/pendaftar/detail/{{ $pegawai->kode_transaksi }}" class="btn btn-warning" >Detail</a>
                        <a href="/user/pendaftar/edit/{{ $pegawai->kode_transaksi }}" class="btn btn-primary" >Edit Data</a>
                    </td>
                    @endif
                    
                  </tr>
                </tbody>
              </table>
            </div>
            <!-- Card footer -->
          </div>
        </div>
      </div>
    </div>
    </div>

    @if(!empty($data_diri))
    <div class="container" style="display:none">
      @else
      <div class="container">
    @endif
    <div class="row">
        <div class="col-xl-12">
          <div class="card">
            <div class="card-header border-0">
              <div class="row align-items-center">
            </div>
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
            <form action="{{ route('pendaftaran') }}" method="POST" enctype="multipart/form-data">
              @csrf
                <h6 class="heading-small text-muted mb-4">Data Diri</h6>
                <div class="pl-lg-4">
                  <div class="row">
                        <div class="form-group col-md-6">
                            <label for="contoh2">Tempat Lahir</label>
                            <input type="text" class="form-control" id="tempat" name="tempat" placeholder="Tempat Lahir" value="{{ Request::old('tempat') }}">
                        </div>
                        <div class="form-group col-md-6">
                            <label for="contoh1">Tanggal Lahir</label>
                            <input type="date" class="form-control" id="tanggal"  name="tanggal" placeholder="Tanggal Lahir" value="{{ Request::old('tanggal') }}">
                        </div>
                        <div class="form-group col-md-6">
                            <label for="contoh2">No Telp</label>
                            <input type="number" class="form-control" id="telp" name="telp" placeholder="Masukkan No Telp" value="{{ $telp }}">
                        </div>
                        <div class="form-group col-md-6">
                            <label for="contoh2">No KTP</label>
                            <input type="text" class="form-control" id="ktp" name="ktp" placeholder="Masukkan No KTP" value="{{ Request::old('ktp') }}">
                        </div>
                        <div class="form-group col-md-6">
                            <label for="agama">Agama</label>
                            <select id="agama" name="agama" class="form-control" value="{{ Request::old('agama') }}">
                                <option value="" disabled>- Pilih Agama</option>
                                <option value="Islam">Islam</option>
                                <option value="Kristen">Kristen</option>
                                <option value="Katolik">Katolik</option>
                                <option value="Hindu">Hindu</option>
                                <option value="Budha">Budha</option>
                            </select>
                        </div>
                            <div class="form-group col-md-6">
                                <label for="jenis">Jenis Kelamin</label>
                                <select id="jenis" name="jenis"  class="form-control" value="{{ Request::old('jenis') }}">
                                    <option value="" disabled>- Pilih Jenis Kelamin</option>
                                    <option value="L">Laki-Laki</option>
                                    <option value="P">Perempuan</option>
                                </select>
                            </div>
                        <div class="form-group col-md-6">
                            <label for="contoh2">Tingkat Lulusan</label>
                            <select id="lulusan" name="lulusan" class="form-control" value="{{ Request::old('lulusan') }}">
                                <option value="" disabled>- Pilih Lulusan</option>
                                <option value="1">SD</option>
                                <option value="2">SMP</option>
                                <option value="3">SMA</option>
                                <option value="4">SMK</option>
                                <option value="5">D1</option>
                                <option value="6">D2</option>
                                <option value="7">D3</option>
                                <option value="8">S1</option>
                                <option value="9">S2</option>
                                <option value="10">S3</option>
                            </select>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="contoh2">Nama Sekolah Asal</label>
                            <input type="text" class="form-control" id="asal_sekolah" name="asal_sekolah" placeholder="Masukkan Nama Sekolah Asal" value="{{ Request::old('asal_sekolah') }}">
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
                        <select name="province" id="province" class="form-control" value="{{ Request::old('province') }}">
                            <option value="">== Select Provinsi ==</option>
                            @foreach ($provinces as $code => $name)
                                <option value="{{ $code }}">{{ $name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="contoh1">Kabupaten/Kota</label>
                        <!-- <input type="text" class="form-control" id="kab" name="kab" placeholder="Masukkan Nama Kota" value="{{ Request::old('kab') }}"> -->
                        <select name="city" id="city" class="form-control" value="{{ Request::old('city') }}">
                            <option value="">== Select Kota ==</option>
                        </select>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="contoh1">Kecamatan</label>
                        <!-- <input type="text" class="form-control" id="kec" name="kec" placeholder="Masukkan Nama Kecamatan" value="{{ Request::old('kec') }}"> -->
                        <select name="kec" id="kec" class="form-control" value="{{ Request::old('kec') }}">
                            <option value="">== Select Kecamatan ==</option>
                        </select>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="contoh1">Kelurahan</label>
                        <select name="desa" id="desa" class="form-control" value="{{ Request::old('desa') }}">
                            <option value="">== Select Kelurahan ==</option>
                        </select>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="contoh1">Nama Dusun</label>
                        <input type="text" class="form-control" id="dusun" name="dusun" placeholder="Masukkan Nama Dusun" value="{{ Request::old('dusun') }}">
                    </div>
                    <div class="form-group col-md-6">
                        <label for="contoh1">No Rumah</label>
                        <input type="text" class="form-control" id="no_rumah" name="no_rumah" placeholder="Masukkan No Rumah" value="{{ Request::old('no_rumah') }}">
                    </div>
                    <div class="form-group col-md-6">
                        <label for="contoh1">Alamat</label>
                        <input type="text" class="form-control" id="alamat" name="alamat" placeholder="Masukkan Alamat" value="{{ Request::old('alamat') }}">
                    </div>
                    <div class="form-group col-md-3">
                        <label for="contoh1">RT</label>
                        <input type="number" class="form-control" id="rt" name="rt" placeholder="Masukkan RT" value="{{ Request::old('rt') }}">
                    </div>
                    <div class="form-group col-md-3">
                        <label for="contoh1">RW</label>
                        <input type="number" class="form-control" id="rw" name="rw" placeholder="Masukkan RW" value="{{ Request::old('rw') }}">
                    </div>
                  </div>
                </div>
                <hr class="my-4" />
                <!-- Description -->
                <h6 class="heading-small text-muted mb-4">Upload Dokumen</h6>
                <div class="pl-lg-4">
                  <div class="row">
                  <div class="form-group col-md-6">
                    <label for="contohupload1"><b>Upload Pas Foto</b></label>
                    <p class="mt-2"><font color='red'>Hanya Format .png, .jpeg, .jpg dan ukuran 2 mb</font></p>
                    <input type="file" class="form-control " id="foto" name="foto" accept=".png, .jpg, .jpeg" >
                  </div>
                  <div class="form-group col-md-6">
                    <label for="contohupload1"><b>Upload Scan KTP</b></label>
                    <p class="mt-2"><font color='red'>Hanya Format .png, .jpeg, .jpg dan ukuran 2 mb</font></p>
                    <input type="file" class="form-control " id="foto_ktp" name="foto_ktp" accept=".png, .jpg, .jpeg" >
                  </div>
                  <div class="form-group col-md-6">
                    <label for="contohupload1"><b>Upload Dokumen(CV/lainnya)</b></label>
					  							  <div class="alert alert-danger" style="display: none;" id="errorcv">
                                                    <strong>Error!</strong>
                                                    File Tidak Boleh Lebih dari 2 MB
                              </div>
                    <p class="mt-2"><font color='red'>Hanya Format .pdf .word dan ukuran 2 mb</font></p>
                    <input type="file" class="form-control " id="cv" name="cv" accept="application/pdf, application/msword" >
                  </div>
                  <div class="form-group col-md-6">
                    <label for="contohupload1"><b>Resume (Maksimal 5000 karakter)</b></label>
                    <textarea class="form-control" id="resume" name="resume" placeholder="Resume" rows="4"></textarea>
                  </div>
                  </div>
                </div>
                <button type="submit" class="btn btn-block btn-primary">Submit</button>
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
@push('script')
<script>
$(function () {
    $.ajaxSetup({
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
    });

    $('#province').on('change', function () {
        $.ajax({
            url: "{{ route('city.store') }}",
            method: 'get',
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
            method: 'get',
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
            method: 'get',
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
	                            var uploadField = document.getElementById("cv");
	var cc = document.getElementById("errorcv");

                            uploadField.onchange = function() {
                                if (this.files[0].size > 2097152) {
                                    // alert("File lebih dari 2 MB!");
                                    cc.style.display = "block";
                                    this.value = "";
                                }else{
                                  cc.style.display = "none";
								}
                            };
</script>
@endpush