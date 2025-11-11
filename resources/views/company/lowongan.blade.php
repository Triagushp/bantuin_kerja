@extends('layouts.company')

@section('title') {{ 'Daftar Lowongan Perusahaan' }} @endsection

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
              {{-- <li class="breadcrumb-item"><a href="#">Lowongan</a></li> --}}
              <li class="breadcrumb-item active" aria-current="page">Lowongan</li>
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
    <div class="col-xl-12">
      <div class="card">
        <div class="card-header border-0">
          <div class="row align-items-center">
            <div class="card-header border-0 justify-content-between">
              @if ($message = Session::get('success')) @endif @php $i = '2' @endphp
              <div class="col-md-12">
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
              <h2 class="">Daftar Lowongan</h2>
            </div>
          </div>
          @if($cek=="1")
          <div class="col text-right" style="padding-bottom: 20px;">
            <a href="addlowongan" class="btn btn-sm btn-primary">Tambah Lowongan</a>
          </div>
          <div class="table-responsive">
            <table class="table align-items-center table-flush" id="company-datatables">
              <thead class="thead-light">
                <tr role="row">
                  <th class="sorting_asc" scope="col" aria-sort="ascending" aria-label="Kode Transaksi: activate to sort column descending">No</th>
                  <th class="sorting" scope="col" aria-label="Nama: activate to sort column ascending">Logo</th>
                  <th class="sorting" scope="col" aria-label="Nama: activate to sort column ascending">Nama Perusahaan</th>
                  <th class="sorting" scope="col" aria-label="Email: activate to sort column ascending">Tipe</th>
                  <th class="sorting" scope="col" aria-label="Email: activate to sort column ascending">Posisi</th>
                  <th class="sorting" scope="col" aria-label="Email: activate to sort column ascending">Jumlah</th>
                  <th class="sorting" scope="col" aria-label="Email: activate to sort column ascending">Valid</th>
                  <th class="sorting" scope="col" aria-label="Opsi: activate to sort column ascending">Status</th>
                  <th class="sorting" scope="col" aria-label="Opsi: activate to sort column ascending">Menu</th>
                </tr>
              </thead>
              <tbody class="list">
                @php $no = 1 @endphp @foreach($pegawai as $p)
                <tr role="row" class="odd">
                  <td class="dtr-control sorting_1" tabindex="0" style="">
                    {{$no}}
                  </td>
                  <td><img class="img-fluid" src="{{ asset ('storage/logo/'. $p->logo) }}" alt="User profile picture" /></td>
                  <td>{{ $p->nm_ps }}</td>
                  <td>{{ $p->tipe }}</td>
                  <td>{{ $p->nm_lw }}</td>
                  <td>{{ $p->jumlah }}</td>
                  <td>{{ $p->valid }}</td>
                  <td>{{ $p->level_pekerjaan }}</td>
                  <td style="width: 150px;">
                    <a href="/company/detail_lowongan/{{$p->kode}}" class="btn-sm btn-info">Detail</a>
                    <a href="/company/detail_pelamar/{{$p->kode}}" class="btn-sm btn-warning">Pelamar</a><br><br>
                    <a href="/company/edit_lowongan/{{$p->kode}}" class="btn-sm btn-primary">Edit</a>
                    <a href="/company/hapus_lowongan/{{$p->kode}}" onclick="return confirm('Apakah anda yakin menghapus lowongan ini?')" class="btn-sm btn-danger mb-3">Hapus</a>
                  </td>
                </tr>
                @php $no += 1 @endphp @endforeach
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- /.card-body -->
</div>
<div class="card-header border-0 justify-content-between">
  @else
  <p>Anda Tidak Dapat Melihat Data Lowongan Karena Belum Melengkapi Data Perusahaan</p>
  <a href="/company/perusahaan" class="btn btn-primary">Isi Data Perusahaan</a>
</div>
@endif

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
@endpush