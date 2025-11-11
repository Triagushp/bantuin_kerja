@extends('layouts.admin')

@section('title') {{ 'Laporan Lowongan' }} @endsection

@section('content')
<link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css">

    <div class="header bg-primary pb-6">
      <div class="container-fluid">
        <div class="header-body">
          <div class="row align-items-center py-4">
            <div class="col-lg-6 col-7">
              <h6 class="h2 text-white d-inline-block mb-0">Admin</h6>
              <nav aria-label="breadcrumb" class="d-none d-md-inline-block ml-md-4">
                <ol class="breadcrumb breadcrumb-links breadcrumb-dark">
                  <li class="breadcrumb-item"><a href="/admin"><i class="fas fa-home"></i></a></li>
                  <li class="breadcrumb-item active" aria-current="page">Laporan Lowongan</li>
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
                  <div class="row justify-content-between">
                    <div class="col-4">
                        <a href="/admin/cetak_laporan_lowongan_pdf" class="btn btn-primary" target="_blank">CETAK PDF</a>
                    </div>
                    <div class="col-4">
                        <form method="GET" class="d-flex">
                            <input class="form-control me-2" type="text" name="keyword" placeholder="Search" aria-label="Search">
                            <button class="btn btn-outline-success" type="submit">Search</button>
                        </form>
                    </div>
                  </div>
                </div>
               
                {{-- <div class="row justify-content-start">
                  <div class="col-4">
                    <div class="form-grup d-flex">
                      <select class="form-control-select text-primary" name="keyword" aria-label="Default select example">
                        <option selected>Select Filter Status</option>
                        <option value="1">Aktif</option>
                        <option value="2">Inaktif</option>
                      </select>
                      <div class="col-4">
                        <a href="" class="btn btn-primary" target="_blank">FILTER</a>
                      </div>
                    </div>
                  </div>
                </div> --}}
               
              </div>
                 
            </div>
            <div class="table-responsive">
              <!-- Projects table -->
              <table class="table align-items-center table-flush" id="example">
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
									<td> <img class="img-fluid " src="{{ asset ('storage/logo/'. $p->logo) }}" alt="User profile picture"></td>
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

<script src="http://code.jquery.com/jquery-1.11.0.min.js"></script>
<script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>

<script type="text/javascript">
$(document).ready(function () {
    $('#example').DataTable();
});
</script>