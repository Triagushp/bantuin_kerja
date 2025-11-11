@extends('layouts.admin')

@section('title') {{ 'Laporan Perusahaan' }} @endsection

@section('content')
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/1.5.6/css/buttons.dataTables.min.css">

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
                  <li class="breadcrumb-item active" aria-current="page">Laporan Perusahaan</li>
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
                  <h3 class="mb-0">Data Perusahaan</h3>
                  <br>
                  <div class="row justify-content-between">
                    <div class="col-4">
                        <a href="/admin/cetak_laporan_perusahaan_pdf" class="btn btn-primary" target="_blank">CETAK PDF</a>
                    </div>
                    <div class="col-4">
                        <form method="GET" class="d-flex">
                            <input class="form-control me-2" type="text" name="keyword" placeholder="Search" aria-label="Search">
                            <button class="btn btn-outline-success" type="submit">Search</button>
                        </form>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="table-responsive">
              <!-- Projects table -->
              <table class="table align-items-center table-flush" id="table-datatables">
                <thead class="thead-light">
                  <tr>
                    <th scope="col">Logo</th>
                    <th scope="col">Nama</th>
                    <th scope="col">Email</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($pegawai as $p)
                                <tr role="row" class="odd">
                                    <td> <img class="img-fluid " src="{{ asset ('storage/logo/'. $p->logo) }}" alt="User profile picture" style="width:150px;display: block;margin: 0 auto;"></td>
                                    <td>{{ $p->nama }}</td>
                                    <td>{{ $p->email }}</td>
                                </tr>
				          @endforeach
                </tbody>
              </table>
              <br>
              <div class="container">
                <div class="row">
                  <div class="col-md-4 ms-auto">
                    {{-- {{ $pegawai->links() }} --}}
                  </div>
                </div>
              </div>
              
            </div>
          </div>
        </div>
      </div>
      
      
      
@endsection