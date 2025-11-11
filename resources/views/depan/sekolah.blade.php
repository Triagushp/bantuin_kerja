@extends('depan.layoutdepan')

@section('content')
<main>

    <!-- Hero Area Start-->
    <div class="slider-area ">
        <div class="single-slider section-overly slider-height2 d-flex align-items-center" data-background="depan/img/hero/about.jpg">
            <div class="container">
                <div class="row">
                    <div class="col-xl-12">
                        <div class="hero-cap text-center">
                            <h2>Dapatkan Pekerjaanmu</h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Hero Area End -->
    <div id="pilter" style="height:20px"></div>
    <!-- Job List Area Start -->
    <div class="job-listing-area pt-120 pb-120">
        <div class="container">
            <div class="row">
                <!-- Left content -->
                <div class="col-xl-3 col-lg-3 col-md-4" id="hihi">
                    <div class="row">
                        <div class="col-12">
                            <div class="small-section-tittle2 mb-45">
                                <div class="ion"> <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="20px" height="12px">
                                        <path fill-rule="evenodd" fill="rgb(27, 207, 107)" d="M7.778,12.000 L12.222,12.000 L12.222,10.000 L7.778,10.000 L7.778,12.000 ZM-0.000,-0.000 L-0.000,2.000 L20.000,2.000 L20.000,-0.000 L-0.000,-0.000 ZM3.333,7.000 L16.667,7.000 L16.667,5.000 L3.333,5.000 L3.333,7.000 Z" />
                                    </svg>
                                </div>
                                <h4>Filter Lowongan</h4>
                            </div>
                        </div>
                    </div>
                    <!-- Filter Sekolah -->
                    <form method="POST" action="{{ route('filterlowongan') }}">
                        @csrf
                        <div class="job-category-listing mb-50">
                            <!-- single one -->
                            <div class="single-listing">
                                <div class="small-section-tittle2">
                                    <h4>Perusahaan</h4>
                                </div>
                                <!-- Select Nama Sekolah -->
                                <div class="select-job-items2">
                                    <select name="namasekolah" class="select2 form-control">
                                        <option value="" disabled selected>Perusahaan</option>
                                        @foreach($perusahaan as $perusahaan)
                                        <option value="{{$perusahaan->id}}">{{$perusahaan->nama}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <!--  Select job items End-->
                            </div>
                            <!-- single two -->
                            <div class="single-listing pt-60 d-none">
                                <div class="small-section-tittle2">
                                    <h4>Gelombang</h4>
                                </div>
                                <!-- Select Nama Sekolah -->
                                <div class="select-job-items2">
                                    <select name="gelombang" class="form-control">
                                        <option value="" disabled selected>gelombang</option>
                                        <option value="1">1</option>
                                        <!-- <option value="2">2</option>
                                        <option value="3">3</option> -->
                                    </select>
                                </div>
                                <!--  Select job items End-->
                            </div>

                            <div class="single-listing pt-60">
                                <div class="small-section-tittle2">
                                    <h4>Lowongan</h4>
                                </div>
                                <!-- Select Nama Sekolah -->
                                <div class="select-job-items2">
                                    <select name="jurusan" class="select2 form-control">
                                        <option value="" disabled selected>lowongan</option>  
										 @foreach($lowongans as $lo)
                                            <option value="{{$lo->nama}}">{{$lo->nama}}</option>
                                            @endforeach
                                    </select>
                                </div>
                                <button type="submit" style=" width: 100%; border-radius: 50px; " class="btn head-btn1 mt-50">Cari Lowongan</button>
                                <!--  Select job items End-->
                            </div>
                        </div>
                    </form>
                    <!-- Filter Sekolah End-->
                </div>
                <!-- Right content -->
                <div class="col-xl-9 col-lg-9 col-md-8" id="isi">
                    <!-- Featured_job_start -->
                    <section class="featured-job-area">
                        <div class="container">
                            <!-- Count of Job list Start -->
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="count-job mb-35">
                                        <span>{{$jumlah}} Lowongan Ditemukan</span>
                                        <!-- Select job items start -->
                                        <div class="select-job-items d-none">
                                            <span>Sort by</span>
                                            <select name="select">
                                                <option value="">None</option>
                                                <option value="">job list</option>
                                                <option value="">job list</option>
                                                <option value="">job list</option>
                                            </select>
                                        </div>
                                        <!--  Select job items End-->
                                    </div>
                                </div>
                            </div>
                            <!-- Count of Job list End -->
                            <!-- single-job-content -->

                            @foreach($lowongan as $l)
                            <!-- single-job-content -->
                            <div class="single-job-items mb-30">
                                <div class="job-items">
                                    <div class="company-img">
                                        <a href="/lowongan/detaillowongan/{{$l->kode}}"><img width="200px" src="{{ asset ('storage/logo/'. $l->logo) }}" alt=""></a>
                                    </div>
                                    <div class="job-tittle">
                                        <a href="/lowongan/detaillowongan/{{$l->kode}}">
                                            <h4>{{$l->nama}} ({{$l->nm_ps}})</h4>
                                        </a>
                                        <ul>
                                            <li>Gelombang {{$l->tipe}}</li>
                                            <li><i class="fas fa-users"></i>Kuota : {{$l->jumlah}}</li>
                                            <li></li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="items-link f-right">
                                    <a href="/lowongan/detaillowongan/{{$l->kode}}">Detail</a>
                                    <span></span>
                                </div>
                            </div>
                            <!-- single-job-content -->
                            @endforeach

                        </div>
                    </section>
                    <!-- Featured_job_end -->
                </div>
            </div>
        </div>
    </div>
    <!-- Job List Area End -->
    <!--Pagination Start  -->
    <div class="pagination-area pb-115 text-center" style="display:none">
        <div class="container">
            <div class="row">
                <div class="col-xl-12">
                    <div class="single-wrap d-flex justify-content-center">
                        <nav aria-label="Page navigation example">
                            <ul class="pagination justify-content-start">
                                <li class="page-item active"><a class="page-link" href="#">01</a></li>
                                <li class="page-item"><a class="page-link" href="#">02</a></li>
                                <li class="page-item"><a class="page-link" href="#">03</a></li>
                                <li class="page-item"><a class="page-link" href="#"><span class="ti-angle-right"></span></a></li>
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--Pagination End  -->

</main>
@endsection