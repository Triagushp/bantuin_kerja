@extends('layouts.company')

@section('title') {{ 'Data Perusahaan Job Fair' }} @endsection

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
                            <li class="breadcrumb-item"><a href="/company">Beranda</a></li>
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
<div class="row">
    <div class="container-fluid mt--6">
        <div class="row">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-header border-0">
                        <div class="align-items-center">
                            <div class="card-header border-0 justify-content-between">
                                @if ($message = Session::get('success'))
                                <div class="alert alert-success alert-block">
                                    <button type="button" class="close" data-dismiss="alert">×</button>
                                    <strong>{{ $message }}</strong>
                                </div>
                                @endif
                                @if(!empty($pegawai))
                                <h2 class="">Data Perusahaan</h2>
                                <div class="row">
                                    <div class="table-responsive">
                                        <table class="table align-items-center table-flush">
                                            <thead class="thead-light">
                                                <tr role="row">
                                                    <th class="sorting_asc" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-sort="ascending" aria-label="Kode Transaksi: activate to sort column descending">Kode Registrasi</th>
                                                    <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Nama: activate to sort column ascending">Nama</th>
                                                    <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Email: activate to sort column ascending">Email</th>
                                                    <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Opsi: activate to sort column ascending">Opsi</th>
                                                </tr>
                                            </thead>
                                            <tbody>

                                                <tr role="row" class="odd">
                                                    <td class="dtr-control sorting_1" tabindex="0" style="">
                                                        {{$pegawai->alamat}}
                                                    </td>
                                                    <td>{{ $pegawai->nama }}</td>
                                                    <td>{{ $pegawai->email }}</td>
                                                    <td>
                                                        <a href="/company/perusahaan/detail/{{$pegawai->alamat}}" class="btn btn-warning">Detail</a>
                                                        <a href="/company/perusahaan/edit/{{$pegawai->alamat}}" class="btn btn-primary">Edit</a>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@else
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

<form action="alamat" method="POST" enctype="multipart/form-data">
    @csrf

    <h6 class="heading-small text-muted mb-4">Data Perusahaan</h6>
    <div class="pl-lg-4">
        <div class="row">
            <div class="form-group col-md-6">
                <label for="contoh2">Nama Perusahaan</label>
                <input type="text" class="form-control" id="nama" name="nama_pt" placeholder="Nama Perusahaan" required>
            </div>
            <div class="form-group col-md-6">
                <label for="contoh1">Jenis Perusahaan</label>
                <input type="text" class="form-control" id="jenis" name="jenis_pt" placeholder="Jenis Perusahaan" required>
            </div>
            <div class="form-group col-md-6">
                <label for="contoh2">No Telp</label>
                <input type="number" class="form-control" id="telp" name="telp" placeholder="Masukkan No Telp" required>
            </div>
            <div class="form-group col-md-6">
                <label for="contoh2">Bidang</label>
                <input type="text" class="form-control" id="bidang" name="bidang" placeholder="Bidang" required>
            </div>
            <div class="form-group col-md-6">
                <label for="agama">Email</label>
                <input type="text" class="form-control" id="email" name="email" placeholder="Email" value={{$email}} readonly>
            </div>
            <div class="form-group col-md-6">
                <label for="contoh2">Logo (Format .png atau .jpg, Maksimal 1 Mb)</label>
                <input type="file" class="form-control" id="logo" name="logo" accept=".png, .jpg, .jpeg" placeholder="Logo Perusahaan" required>
            </div>
            <div class="form-group col-md-6">
                <label for="contoh2">Video (Format .Mp4, Maksimal 10 Mb)</label>
                <input type="file" class="form-control" id="video" name="video" placeholder="Video Perusahaan" accept=".mp4">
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
                    <option value="{{ $code }}">{{ $name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group col-md-6">
                <label for="contoh1">Kabupaten/Kota</label>
                <!-- <input type="text" class="form-control" id="kab" name="kab" placeholder="Masukkan Nama Kota" value="{{ Request::old('kab') }}"> -->
                <select name="city" id="city" class="form-control" value="{{ Request::old('city') }}" required>
                    <option value="">== Select Kota ==</option>
                </select>
            </div>
            <div class="form-group col-md-6">
                <label for="contoh1">Kecamatan</label>
                <!-- <input type="text" class="form-control" id="kec" name="kec" placeholder="Masukkan Nama Kecamatan" value="{{ Request::old('kec') }}"> -->
                <select name="kec" id="kec" class="form-control" value="{{ Request::old('kec') }}" required>
                    <option value="">== Select Kecamatan ==</option>
                </select>
            </div>
            <div class="form-group col-md-6">
                <label for="contoh1">Kelurahan</label>
                <select name="desa" id="desa" class="form-control" value="{{ Request::old('desa') }}" required>
                    <option value="">== Select Kelurahan ==</option>
                </select>
            </div>
            <div class="form-group col-md-6">
                <label for="contoh1">Nama Dusun</label>
                <input type="text" class="form-control" id="dusun" name="dusun" placeholder="Masukkan Nama Dusun" value="{{ Request::old('dusun') }}" required>
            </div>
            <div class="form-group col-md-6">
                <label for="contoh1">Alamat</label>
                <input type="text" class="form-control" id="alamat" name="alamat" placeholder="Masukkan Alamat Perusahaan" value="{{ Request::old('alamat') }}" required>
            </div>
            <div class="form-group col-md-6">
                <label for="contoh1">No Alamat Perusahaan</label>
                <input type="text" class="form-control" id="no_rumah" name="no_rumah" placeholder="Masukkan No Alamat Perusahaan" value="{{ Request::old('no_rumah') }}" required>
            </div>

            <div class="form-group col-md-3">
                <label for="contoh1">RT</label>
                <input type="text" class="form-control" id="rt" name="rt" placeholder="Masukkan RT" value="{{ Request::old('rt') }}" required>
            </div>
            <div class="form-group col-md-3">
                <label for="contoh1">RW</label>
                <input type="hidden" class="form-control" id="kode" name="kode" value="">
                <input type="text" class="form-control" id="rw" name="rw" placeholder="Masukkan RW" value="{{ Request::old('rw') }}" required>
            </div>
        </div>
    </div>
    <button type="submit" class="btn btn-block btn-primary">Submit</button>
    </div>
</form>
</div>
</div>
@endif
</div>

@endsection

@push('script')
<script type="text/javascript">
    $(document).ready(function() {
        $('#company-datatables').DataTable({
            dom: 'Bfrtip',
            buttons: ['copy', 'csv', 'excel', 'pdf', 'print']
        });
    });
</script>
{{-- <script src="{{ asset('js/app.js') }}"></script> --}}
{{-- <script src="https://code.jquery.com/jquery-1.11.0.min.js"></script> --}}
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
</script>

@endpush