@extends('layouts.admin')

@section('title') {{ 'Detail Pendaftar' }} @endsection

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
              {{-- <li class="breadcrumb-item"><a href="#">Dashboards</a></li> --}}
              <li class="breadcrumb-item active" aria-current="page">Lowongan</li>
            </ol>
          </nav>
        </div>
      </div>
      <!-- Card stats -->
      <div class="row">
        @if ($message = Session::get('success'))

        @endif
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
            <div class="col">
              <h3 class="mb-0">Data Lowongan</h3>
            </div>
          </div>
        </div>
        <div class="table-responsive">
          <!-- Projects table -->
          <table class="table align-items-center table-flush" id="lowongan">
            <thead class="thead-light">
              <tr>
                <th scope="col">No.</th>
                <th scope="col">Logo</th>
                <th scope="col">Nama Perusahaan</th>
                <th scope="col">Tipe</th>
                <th scope="col">Posisi</th>
                <th scope="col">Jumlah</th>
                <th scope="col">Valid</th>
                <th scope="col">Level</th>
                <th scope="col">Status</th>
                <th scope="col">Menu</th>
              </tr>
            </thead>
            <tbody>
              @php
              $no = 1
              @endphp
              @foreach($pegawai as $p)
              <tr role="row" class="odd">
                <td class="dtr-control sorting_1" tabindex="0" style="">
                  {{$no}}
                </td>
                <td> <img class="img-fluid" loading="lazy"  src="{{ asset ('storage/logo/'. $p->logo) }}" alt="User profile picture"></td>
                <td>{{ $p->nm_ps }}</td>
                <td>{{ $p->tipe }}</td>
                <td>{{ $p->nm_lw }}</td>
                <td>{{ $p->jumlah }}</td>
                <td>{{ $p->valid }}</td>
                <td>{{ $p->level_pekerjaan }}</td>
                <td>
                  @if($p->status=="1")
                  <span class="badge badge-primary">Aktif</span>
                  @else
                  <span class="badge badge-danger">Inaktif</span>
                  @endif
                </td>
                <td style="width:120px">
                  <a href="/admin/lowongan/detail/{{$p->kode}}" class="btn-sm btn-primary">Peserta</a>
                  <a href="/admin/detail_lowongan/{{$p->kode}}" class="btn-sm btn-info">Detail</a>
                </td>
              </tr>
              @php
              $no += 1
              @endphp
              @endforeach
            </tbody>
          </table>
        </div>

      </div>
    </div>
  </div>
  @endsection

@push('script')
<script type="text/javascript"> 
    $(document).ready(function () {
        $('#lowongan').DataTable({
            dom: 'Bfrtip',
            buttons: ['copy', 'csv', 'excel', 'pdf', 'print']
        });
    });
</script>
@endpush