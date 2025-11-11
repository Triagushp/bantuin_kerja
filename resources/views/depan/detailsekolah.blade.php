@extends('depan.layoutdepan')

@section('content')
<main>

    <!-- Hero Area Start-->
    <div class="slider-area ">
        <div class="single-slider section-overly slider-height2 d-flex align-items-center" data-background="{{url('depan/img/hero/about.jpg')}}">
            <div class="container">
                <div class="row">
                    <div class="col-xl-12">
                        <div class="hero-cap text-center">
                            <h2>DETAIL LOWONGAN</h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Hero Area End -->
    <!-- job post company Start -->
    <div class="job-post-company pt-120 pb-120">
        <div class="container">
            <div class="row justify-content-between">
                <!-- Left Content -->
                <div class="col-xl-7 col-lg-8">
                    <!-- job single -->
                    <div class="single-job-items mb-50">
                        <div class="job-items">
                            <div class="company-img">
                                <a href="#"><img width="150px" src="{{ asset ('storage/logo/'. $pegawai->logo) }}" alt=""></a>
                            </div>
                            <div class="job-tittle">
                                <a href="#">
                                    <h4>{{$lowo->nama}} ({{$pegawai->nama}})</h4>
                                </a>
                                <ul>
                                    <li>Gelombang {{$lowo->tipe}}</li>
                                    <li><i class="fas fa-users"></i>Kuota : {{$lowo->jumlah}}</li>
                                    <li></li>
                                </ul>
                            </div>
                        </div>
                        <div class="items-link f-right">
                            @if($pegawai->brosur!='' || $pegawai->brosur!=NULL )
                            <a download="myimage" href="{{ asset ('storage/brosur/'. $pegawai->brosur) }}" title="ImageName">Brosur</a>
                            @endif
                            <span></span>
                        </div>
                    </div>
                    <!-- job single End -->

                    <div class="job-post-details">
                        <div class="post-details1 mb-50">
                            <!-- Small Section Tittle -->
                            <div class="small-section-tittle">
                                <h4>Keterangan</h4>
                            </div>
                            {!!$lowo->keterangan!!}
                        </div>
                    </div>

                </div>
                <!-- Right Content -->
                <div class="col-xl-4 col-lg-4">
                    <div class="post-details3  mb-50">
                        <!-- Small Section Tittle -->
                        <div class="small-section-tittle">
                            <h4>Overview Lowongan</h4>
                        </div>
                        <ul>
                            <li>Tanggal Post : <span>{{date('d F Y', strtotime($lowo->created_at))}}</span></li>
                            <li>Location : <span>{{$pegawai->nama}}</span></li>
                            <li>Level : <span>{{$lowo->level_pekerjaan}}</span></li>
                            <li>Gelombang : <span>{{$lowo->tipe}}</span></li>
                            <li>Kuota : <span>{{$lowo->jumlah}}</span></li>
                            <li>Batas Pendaftaran : <span>{{date('d F Y', strtotime($lowo->valid))}}</span></li>
                        </ul>
                        <div class="apply-btn2">
                            <a href="/login" class="btn">Daftar</a>
                        </div>
                    </div>
                    <div class="post-details4  mb-50">
                        <!-- Small Section Tittle -->
                        <div class="small-section-tittle">
                            <h4>Informasi Perusahaan</h4>
                        </div>
                        <span>{{$pegawai->nama}}</span>
                        <p>{{ $pegawai1->alamat }} {{ $pegawai1->no_rumah }}</p>
                        <ul>
                            <li>Email : <span>{{$pegawai->email}} </span></li>
                            <li>Telp  : <span> {{$pegawai->telp}} </span></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- job post company End -->

</main>
@endsection