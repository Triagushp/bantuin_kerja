@extends('layouts.app')

@section('title') {{ 'Edit Pendaftar' }} @endsection

@section('content_header')
<h1>Data Update Peserta Jobfair</h1>
@stop

@section('content')
<div class="header bg-primary pb-6">
    <div class="container-fluid">
        <div class="header-body">
            <div class="row align-items-center py-4">
                <div class="col-lg-6 col-7">
                    <h6 class="h2 text-white d-inline-block mb-0">Data Pendaftar</h6>
                    <nav aria-label="breadcrumb" class="d-none d-md-inline-block ml-md-4">
                        <ol class="breadcrumb breadcrumb-links breadcrumb-dark">
                            <li class="breadcrumb-item"><a href="#"><i class="fas fa-home"></i></a></li>
                            <li class="breadcrumb-item"><a href="/user/pendaftar">Pendaftar</a></li>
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
<!-- Page content -->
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

                                <form action="/updatependaftar" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <h6 class="heading-small text-muted mb-4">Data Diri</h6>
                                    <div class="pl-lg-4">
                                        <div class="row">
                                            <div class="form-group col-md-6">
                                                <label for="contoh2">Tempat Lahir</label>
                                                <input type="text" class="form-control" id="tempat" name="tempat" placeholder="Tempat Lahir" value="{{ $pegawai->tempat_lahir }}">
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="contoh1">Tanggal Lahir</label>
                                                <input type="date" class="form-control" id="tanggal" name="tanggal" placeholder="Tanggal Lahir" value="{{ $pegawai->tgl_lahir }}">
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="contoh2">No Telp</label>
                                                <input type="number" class="form-control" id="telp" name="telp" placeholder="Masukkan No Telp" value="{{ $pegawai->telp }}">
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="contoh2">No KTP</label>
                                                <input type="text" class="form-control" id="ktp" name="ktp" placeholder="Masukkan No KTP" value="{{ $pegawai->ktp }}" readonly>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="agama">Agama</label>
                                                <select id="agama" name="agama" class="form-control">
                                                    <option value="" disabled>- Pilih Agama</option>
                                                    <option value="Islam" @if ($pegawai->agama == 'Islam'){{'selected="selected"'}}@endif >Islam</option>
                                                    <option value="Kristen" @if ($pegawai->agama == 'Kristen'){{'selected="selected"'}}@endif>Kristen</option>
                                                    <option value="Katolik" @if ($pegawai->agama == 'Katolik'){{'selected="selected"'}}@endif>Katolik</option>
                                                    <option value="Hindu" @if ($pegawai->agama == 'Hindu'){{'selected="selected"'}}@endif>Hindu</option>
                                                    <option value="Budha" @if ($pegawai->agama == 'Budha'){{'selected="selected"'}}@endif>Budha</option>
                                                </select>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="jenis">Jenis Kelamin</label>
                                                <select id="jenis" name="jenis" class="form-control" value="{{ Request::old('jenis') }}">
                                                    <option value="" disabled>- Pilih Jenis Kelamin</option>
                                                    <option value="L" @if ($pegawai->jenis == 'L'){{'selected="selected"'}}@endif>Laki-Laki</option>
                                                    <option value="P" @if ($pegawai->jenis == 'P'){{'selected="selected"'}}@endif>Perempuan</option>
                                                </select>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="contoh2">Tingkat Lulusan</label>
                                                <select id="lulusan" name="lulusan" class="form-control">
                                                    <option value="" disabled>- Pilih Lulusan</option>
                                                    <option value="1" @if ($pegawai1->nama == 'SD'){{'selected="selected"'}}@endif>SD</option>
                                                    <option value="2" @if ($pegawai1->nama == 'SMP'){{'selected="selected"'}}@endif>SMP</option>
                                                    <option value="3" @if ($pegawai1->nama == 'SMA'){{'selected="selected"'}}@endif>SMA</option>
                                                    <option value="4" @if ($pegawai1->nama == 'SMk'){{'selected="selected"'}}@endif>SMK</option>
                                                    <option value="5" @if ($pegawai1->nama == 'D1'){{'selected="selected"'}}@endif>D1</option>
                                                    <option value="6" @if ($pegawai1->nama == 'D2'){{'selected="selected"'}}@endif>D2</option>
                                                    <option value="7" @if ($pegawai1->nama == 'D3'){{'selected="selected"'}}@endif>D3</option>
                                                    <option value="8" @if ($pegawai1->nama == 'D4'){{'selected="selected"'}}@endif>D4</option>
                                                    <option value="9" @if ($pegawai1->nama == 'S1'){{'selected="selected"'}}@endif>S1</option>
                                                    <option value="10" @if ($pegawai1->nama == 'S2'){{'selected="selected"'}}@endif>S2</option>
                                                    <option value="11" @if ($pegawai1->nama == 'S3'){{'selected="selected"'}}@endif>S3</option>
                                                </select>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="contoh2">Nama Sekolah Asal</label>
                                                <input type="text" class="form-control" id="asal_sekolah" name="asal_sekolah" placeholder="Masukkan Nama Sekolah Asal" value="{{ $pegawai->sekolah }}">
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
                                                    <option value="{{ $code }}" @if ($pegawai1->provinsi == $code){{'selected="selected"'}}@endif >{{ $name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="contoh1">Kabupaten/Kota</label>
                                                <!-- <input type="text" class="form-control" id="kab" name="kab" placeholder="Masukkan Nama Kota" value="{{ Request::old('kab') }}"> -->
                                                <select name="city" id="city" class="form-control" value="{{ $pegawai1->kab }}">
                                                    <option value="">== Select Kota ==</option>
                                                    @foreach ($kab as $kab)
                                                    <option value="{{ $kab->code }}" @if ($pegawai1->kab == $kab->code){{'selected="selected"'}}@endif >{{ $kab->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="contoh1">Kecamatan</label>
                                                <!-- <input type="text" class="form-control" id="kec" name="kec" placeholder="Masukkan Nama Kecamatan" value="{{ Request::old('kec') }}"> -->
                                                <select name="kec" id="kec" class="form-control" value="{{ $pegawai1->kec }}">
                                                    <option value="">== Select Kecamatan ==</option>
                                                    @foreach ($kec as $kec)
                                                    <option value="{{ $kec->code }}" @if ($pegawai1->kec == $kec->code){{'selected="selected"'}}@endif >{{ $kec->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="contoh1">Kelurahan</label>
                                                <select name="desa" id="desa" class="form-control" value="{{ $pegawai1->desa}}">
                                                    <option value="">== Select Kelurahan ==</option>
                                                    @foreach ($desa as $desa)
                                                    <option value="{{ $desa->id }}" @if ($pegawai1->desa == $desa->id){{'selected="selected"'}}@endif >{{ $desa->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="contoh1">Nama Dusun</label>
                                                <input type="text" class="form-control" id="dusun" name="dusun" placeholder="Masukkan Nama Dusun" value="{{ $pegawai1->dusun }}">
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="contoh1">No Rumah</label>
                                                <input type="text" class="form-control" id="no_rumah" name="no_rumah" placeholder="Masukkan No Rumah" value="{{ $pegawai1->no_rumah }}">
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="contoh1">Alamat</label>
                                                <input type="text" class="form-control" id="alamat" name="alamat" placeholder="Masukkan Alamat" value="{{ $pegawai1->alamat }}">
                                            </div>
                                            <div class="form-group col-md-3">
                                                <label for="contoh1">RT</label>
                                                <input type="text" class="form-control" id="rt" name="rt" placeholder="Masukkan RT" value="{{ $pegawai1->rt }}">
                                            </div>
                                            <div class="form-group col-md-3">
                                                <label for="contoh1">RW</label>
                                                <input type="text" class="form-control" id="rw" name="rw" placeholder="Masukkan RW" value="{{ $pegawai1->rw }}">
                                            </div>
                                        </div>
                                    </div>
                                    <hr class="my-4" />
                                    <!-- Address -->
                                    <h6 class="heading-small text-muted mb-4">Data Alamat</h6>
                                    <div class="pl-lg-4">
                                        <div class="row">
                                            <div class="form-group col-md-6">
                                                <label for="contohupload1"><b>Update Pas Foto</b></label>
                                                <p class="mt-2" style="color:red">Hanya Format .png, .jpeg, .jpg dan ukuran 2 mb</p>
                                                <input type="file" class="form-control " id="foto" name="foto" accept=".png, .jpg, .jpeg">
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="contohupload1"><b>Upload Scan KTP</b></label>
                                                <p class="mt-2" style="color:red">Hanya Format .png, .jpeg, .jpg dan ukuran 2 mb</p>
                                                <input type="file" class="form-control " id="foto_ktp" name="foto_ktp" accept=".png, .jpg, .jpeg">
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="contohupload1"><b>Upload Dokumen</b></label>
                                                <div class="alert alert-danger" style="display: none;" id="errorcv">
                                                    <button type="button" class="close" data-dismiss="alert">×</button>
                                                    <strong>Error!</strong>
                                                    File Tidak Boleh Lebih dari 2 MB
                                                </div>
                                                <p class="mt-2" style="color:red">Hanya Format .pdf .word dan ukuran 2 mb</p>
                                                <input type="file" class="form-control " id="cv" name="cv" accept="application/pdf, application/msword">
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="contohupload1"><b>Resume</b></label>
                                                <textarea class="form-control" id="resume" name="resume" placeholder="Resume" rows="4">{{ $pegawai->resume }}</textarea>
                                            </div>
                                            <!--tambahan kartu-->
                                            <div class="form-group col-md-6">
                                                <label for="contohupload1"><b>Upload Kartu Kuning</b></label>
                                                <p class="mt-2">
                                                    <font color='red'>Hanya Format .png, .jpeg, .jpg dan ukuran 2 mb</font>
                                                </p>
                                                <input type="file" class="form-control " id="kartu_kuning" name="kartu_kuning" accept=".png, .jpg, .jpeg">
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="contohupload1"><b>Upload Sertifikat Vaksin</b></label>
                                                <p class="mt-2">
                                                    <font color='red'>Hanya Format .png, .jpeg, .jpg dan ukuran 2 mb</font>
                                                </p>
                                                <input type="file" class="form-control " id="bukti_vaksin" name="bukti_vaksin" accept=".png, .jpg, .jpeg">
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="contohupload1"><b>Upload SKCK</b></label>
                                                <p class="mt-2">
                                                    <font color='red'>Hanya Format .png, .jpeg, .jpg dan ukuran 2 mb</font>
                                                </p>
                                                <input type="file" class="form-control " id="skck" name="skck" accept=".png, .jpg, .jpeg">
                                            </div>
                                            <!--akhir tambahan kartu-->
                                            <button type="submit" class="btn mt-2 btn-block btn-primary">Submit</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                        @endsection
                        @push('script')

                        <script>
                            $(function() {
                                $.ajaxSetup({
                                    headers: {
                                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                    }
                                });

                                $('#province').on('change', function() {
                                    $.ajax({
                                        url: "{{ route('city.store') }}",
                                        method: 'get',
                                        data: {
                                            id: $(this).val()
                                        },
                                        success: function(response) {
                                            $('#city').empty();

                                            $.each(response, function(id, name) {
                                                $('#city').append(new Option(name, id))
                                            })
                                        }
                                    })
                                });
                                $('#city').on('change', function() {
                                    $.ajax({
                                        url: "{{ route('district.kec') }}",
                                        method: 'get',
                                        data: {
                                            id: $(this).val()
                                        },
                                        success: function(response) {
                                            $('#kec').empty();

                                            $.each(response, function(id, name) {
                                                $('#kec').append(new Option(name, id))
                                            })
                                        }
                                    })
                                });
                                $('#kec').on('change', function() {
                                    $.ajax({
                                        url: "{{ route('village.desa') }}",
                                        method: 'get',
                                        data: {
                                            id: $(this).val()
                                        },
                                        success: function(response) {
                                            $('#desa').empty();

                                            $.each(response, function(id, name) {
                                                $('#desa').append(new Option(name, id))
                                            })
                                        }
                                    })
                                });
                            });

                            var uploadField = document.getElementById("cv");

                            uploadField.onchange = function() {
                                if (this.files[0].size > 2097152) {
                                    // alert("File lebih dari 2 MB!");
                                    document.getElementById("errorcv").style.display = "block";
                                    this.value = "";
                                };
                            };
                        </script>
                        @endpush