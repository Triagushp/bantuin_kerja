@extends('layouts.app')

@section('title') {{ 'Perusahaan' }} @endsection

@section('content')

<div class="header bg-primary pb-6">
  <div class="container-fluid">
    <div class="header-body">
      <div class="row align-items-center py-4">
        <div class="col-lg-6 col-7">
          <h6 class="h2 text-white d-inline-block mb-0">Perusahaan</h6>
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
<!-- Page content -->
<div class="container-fluid mt--6">
  <div class="row">
    <div class="col-xl-12">
      <div class="card">
        <div class="card-header border-0">
          <div class="row align-items-center">
            <div class="card-header border-0 justify-content-between">
              <h2 class="">Daftar Perusahaan</h2>
            </div>
            @if(empty($data_diri))
            <p> Anda Tidak Dapat Melihat Perusahaan Karena Belum Melengkapi Data Diri, Silahkan Lengkapi Data Diri Anda Terlebih Dahulu </p>
            <a href="pendaftar" class="btn btn-primary">Lengkapi Data Diri</a>
          </div>
          @else
          <!-- Light table -->
          <div class="table-responsive">
            <table class="table align-items-center table-flush" id="company-datatables">
              <thead class="thead-light">
                <tr>
                  <th scope="col" class="sort">No</th>
                  <th scope="col" class="sort" data-sort="kode_registrasi">Nama</th>
                  <th scope="col" class="sort" data-sort="logo">Logo</th>
                  <th scope="col" class="sort" data-sort="nama">Jenis</th>
                  <th scope="col" class="sort" data-sort="email">Bidang</th>
                  <th scope="col" class="sort" data-sort="">Opsi</th>
                </tr>
              </thead>
              <tbody>
                @php $no = 1 @endphp @foreach($perusahaan as $p)
                <tr>
                  <td>{{$no}}</td>
                  <td>{{$p->nama}}</td>
                  <td><img class="img-fluid" style="width:80px;display: block;margin: 0 auto;" src="{{ asset ('storage/logo/'. $p->logo) }}" alt="User profile picture" /></td>
                  <td>{{ $p->jenis }}</td>
                  <td>{{ $p->bidang }}</td>
                  <td>
                    <a href="/user/perusahaan/detail/{{$p->alamat}}" class="btn btn-warning">Detail</a>
                  </td>
                </tr>
                @php $no += 1 @endphp
                @endforeach
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
</div>
@endif
@endsection

@push('script')
<script type="text/javascript">
  $(document).ready(function() {
    $('#company-datatables').DataTable();
  });
</script>
@endpush