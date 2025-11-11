@extends('layouts.company')

@section('title') {{ 'Dashboard' }} @endsection

@section('content_header')
    <h1>Dashboard</h1>
@stop

@section('content')
<div class="header bg-primary pb-6">
      <div class="container-fluid">
        <div class="header-body">
          <div class="row align-items-center py-4">
            <div class="col-lg-6 col-7">
              <h6 class="h2 text-white d-inline-block mb-0">Dashboard</h6>
              <nav aria-label="breadcrumb" class="d-none d-md-inline-block ml-md-4">
                <ol class="breadcrumb breadcrumb-links breadcrumb-dark">
                  <li class="breadcrumb-item"><a href="/company"><i class="fas fa-home"></i></a></li>
                  {{-- <li class="breadcrumb-item"><a href="/company">Dashboard</a></li> --}}
                  <li class="breadcrumb-item active" aria-current="page">Default</li>
                </ol>
              </nav>
            </div>
          </div>
          </div>
        </div>
      </div>
    </div>
@if(empty($jumlah))
    <div class="container-fluid mt--6">
      <div class="row">
        <div class="col-xl-12">
          <div class="card">
            <div class="card-header border-0">
              <div class="row align-items-center">
                <div class="card-header border-0 justify-content-between">
	              <h1>Perusahaan Belum Mengisi Data Secara Lengkap</h1>
	              <a href="/company/perusahaan" class="btn btn-primary">Mulai Mengisi Data</a>
                </div>

                @else
                <div class="container-fluid mt--6">
                <div class="row">
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-primary shadow h-100 py-2 mr-4 ml-4">
                      <div class="card-body">
                        <div class="row no-gutters align-items-center">
                          <div class="col mr-2">
                            <div class="h4 mb-0 font-weight-bold text-gray-800 text-center">
                              <h3>Pelamar</h3>
                              
                        <div>
                          <i class="fas fa-users fa-2x text-gray-300"></i>
                        </div>
                              @if(!empty($jumlah))
													@foreach($jumlah as $j) 
														@if($j->jumlah) {{$j->jumlah}} 
														@else 0
														@endif
													@endforeach 	
												@else
													0 
												@endif
												Orang
                                  
                                
                              </div>
                            @endif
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
@stop