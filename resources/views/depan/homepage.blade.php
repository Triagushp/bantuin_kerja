@extends('depan.layoutdepan')

@section('content')
<main>

    <!-- slider Area Start-->
    <div class="slider-area ">
        <!-- Mobile Menu -->
        <div class="slider-active">
            <div class="single-slider slider-height d-flex align-items-center" data-background="depan/img/hero/h1_hero.jpg">
                <div class="container">
                    <div class="row">
                        <div class="col-xl-6 col-lg-9 col-md-10">
                            <div class="hero__caption">
                                <h1>Raihlah Pekerjaanmu!!!</h1>
                            </div>
                        </div>
                    </div>
                    <!-- Search Box -->
                    <div class="row">
                        <div class="col-xl-8">
                            <!-- form -->
                            <form action="lowongan/filterlowongan" class="row" method="POST">
                                @csrf
                                <div id="filtersekolah" class="col-md-6 pt-10">
                                    <div class="">
                                        <select name="namasekolah" class="select2 form-control">
                                            <option value="" disabled selected>Perusahaan</option>
                                            @foreach($perusahaan as $perusahaan)
                                            <option value="{{$perusahaan->id}}">{{$perusahaan->nama}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div id="filtergelombang" class="col-md-6 pt-10">
                                    <div class="">
                                        <select name="jurusan" id="" class="select2 form-control">
                                            <option value="" disabled selected>Lowongan</option>
											 @foreach($lowongan as $lowongans)
                                            <option value="{{$lowongans->nama}}">{{$lowongans->nama}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="search-form col-md-12 pt-10">
                                    <input type="submit" value="Cari Lowongan" name="aku" class="btn head-btn1 btn-block">
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- slider Area End-->

    <!-- Support Company Start-->
    <div class="support-company-area support-padding fix pt-40 pb-100">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-xl-12 col-lg-12">
                    <div class="right-caption">
                        <!-- Section Tittle -->
                        <div class="section-tittle section-tittle2">
                            <span>Tentang Kami</span>
                            <h2>Latar Belakang</h2>
                        </div>
                        <div class="support-caption">
                            <p class="pera-top text-justify">
                                Latar belakang pembentukan aplikasi bantuin kerja dikarenakan Permintaan tenaga kerja yang meningkat, Perkembangan teknologi informasi yang pesat, Pemanfaatan teknologi untuk meningkatkan kinerja organisasi, Membantu mengatasi masalah pengangguran
                            </p>
                            <h2>Manfaat aplikasi bantuin kerja  :</h2>
                            <ol style="font-size:20px">
                                <li >1. Membantu perusahaan mendapatkan karyawan yang dibutuhkan</li>
                                <li>2. Membantu menyediakan jembatan bagi pencari kerja dengan perusahaan yang membutuhkan pegawai</li>
                                <li>3. Membantu mengatasi masalah pengangguran</li>
                            </ol><br>
                            <div class="text-center">
                                <a href="/lowongan" class="btn post-btn text-center">Cek Lowongan</a>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- <div class="col-xl-6 col-lg-6">
                <div class="support-location-img">
                    <img src="depan/img/service/support-img.jpg" alt="">
                    <div class="support-img-cap text-center">
                        <p>Since</p>
                        <span>1994</span>
                    </div>
                </div>
            </div> -->
            </div>
        </div>
    </div>
    <!-- Support Company End-->

    <!-- Manfaat dan Keuntungan End-->
    <!-- How  Apply Process Start-->
    <div class="apply-process-area apply-bg pt-50 pb-70" data-background="#" style="background-color: #e28743;"><!--depan/img/gallery/how-applybg.png-->
        <div class="container">
            <!-- Section Tittle -->
            <div class="row">
                <div class="col-lg-12">
                    <div class="section-tittle white-text text-center">
                        <h2 style="color:#fff;margin-bottom: 20px;display:none">Alur Pendaftaran</h2>
                        <h2 style="color:#fff;margin-bottom: 20px;">Apa itu Bantuinkerja?</h2>
                        <span style="color:#fff;display:none">Jadwal dapat berubah berdasarkan keputusan Bantuin Kerja Indonesia.</span>
                        <p style="color:#fff;font-size:18px">Bantuin Kerja adalah platform berbasis web untuk membentuk kesiapan kerja generasi muda Indonesia (usia 17 - 25 tahun) lewat pembelajaran berbasis Pelatihan(Train-Based Learning) dengan berbagai modul belajar dan Pelatihan yang berstandar BNSP serta Lowongan Pekerjaan yang disediakan oleh Ratusan bahkan Ribuan Perusahaan yang ada di Indonesia.</p>
                    </div>
                </div>
            </div>
            <!-- Apply Process Caption -->
            <div class="row d-none">
                <div class="col-lg-3 col-md-6" style="background-color: #ffff;">
                    <div class="single-process text-center mt-20 mb-20">
                        <div class="process-ion">
                            <span class="flaticon-search"></span>
                        </div>
                        <div class="process-cap">
                            <h5>1. Register</h5>
                            <p>1 Juli 2024 - 18 September 2024</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6" style="background-color: #ffff;">
                    <div class="single-process text-center mt-20 mb-20">
                        <div class="process-ion">
                            <span class="flaticon-curriculum-vitae"></span>
                        </div>
                        <div class="process-cap">
                            <h5>2. Seleksi Administrasi</h5>
                            <p>15 Juli 2024 - 18 September 2024</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6" style="background-color: #ffff;">
                    <div class="single-process text-center mt-20 mb-20">
                        <div class="process-ion">
                            <span class="flaticon-tour"></span>
                        </div>
                        <div class="process-cap">
                            <h5>3. Daftar Lowongan</h5>
                            <p>1 Agustus 2024 - 18 September 2024</p>
                        </div>
                    </div>
                </div>
				<div class="col-lg-3 col-md-6" style="background-color: #ffff;">
                    <div class="single-process text-center mt-20 mb-20">
                        <div class="process-ion">
                            <span class="flaticon-tour"></span>
                        </div>
                        <div class="process-cap">
                            <h5>4. Jobfair Offline</h5>
                            <p>18 September 2024</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- How  Apply Process End-->


    <!-- Support Company Start-->
    <div class="support-company-area support-padding fix pt-50 pb-150">
        <div class="container">
            <div class="row">
                <div class="col-xl-12 col-lg-12">
                    <div class="center-caption">
                        <!-- Section Tittle -->
                        <div class="section-tittle section-tittle2">
                            <!-- <span>What we are doing</span> -->
                            <h2 style="text-align: center;">Tata Cara Melamar</h2>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="single-defination">
                        <h4 class="mb-20 text-center">Akses Website</h4>
                        <p class="text-justify">Pelamar dapat melamar melalui situs web https://bantuinkerja.com/ dengan mengikuti petunjuk pendaftaran. ada jalur lain yang digunakan untuk pengiriman lamaran melalui jalur onsite.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="single-defination">
                        <h4 class="mb-20 text-center">Email & No HP Harus Aktif</h4>
                        <p class="text-justify">Pelamar wajib memiliki alamat e-mail pribadi dan nomor telepon seluler yang masih aktif untuk dapat mengikuti proses seleksi. Pelamar dilarang menggunakan alamat e-mail milik orang lain/kantor dalam proses pendaftaran.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="single-defination">
                        <h4 class="mb-20 text-center">Dokumen</h4>
                        <p class="text-justify">Untuk memudahkan registrasi online dan onsite, persiapkan terlebih dahulu beberapa dokumen ini.</p>
                        <ul class="list-disc mx-6 font-bold">
                            <li>- Surat Lamaran Pekerjaan</li>
                            <li>- Fotocopy KTP</li>
                            <li>- Ijazah/Surat Keterangan Lulus Terakhir</li>
                            <li>- Dokumen lainnya (Sertifikat Pelatihan, Bahasa Inggris, dll)</li>
                            <li>- Kartu AK1 / Kartu Kuning (Jika Ada)</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Support Company End-->

    @php
    if($profil[0]->video!=NULL){
    @endphp
    <!-- How  Apply Process Start-->
    <div class="apply-process-area cv-bg section-overly  pt-90 pb-70" data-background="depan/img/gallery/cv_bg.jpg">
        <div class="container">
            <!-- Section Tittle -->
            <div class="row">
                <div class="col-lg-12">
                    <div class="section-tittle white-text text-center">
                        <!-- <span>Apply process</span> -->
                        <h2 style="color:#000">Video Tata Cara Mendaftar</h2>
                    </div>
                </div>
            </div>
            <!-- Apply Process Caption -->
            <div class="row">
                <div class="col-lg-12 col-md-12">
                    <div class="single-process text-center mb-30">
                        <div class="process-cap">
                            @php
                            if($profil[0]->video!=NULL){
                            @endphp
                            <iframe width="90%" height="500" src="{{ asset('storage/galeri/'.$profil[0]->video) }}" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen title="Tata cara Daftar Jobfair"></iframe>
                            @php } @endphp
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- How  Apply Process End-->
    @php } @endphp
    <!-- Featured_job_start -->
    <section class="featured-job-area pt-50">
        <div class="container">
            <!-- Section Tittle -->
            <div class="row">
                <div class="col-lg-12">
                    <div class="section-tittle text-center">
                        <!-- <span>Recent Job</span> -->
                        <h2>Perusahaan & Lowongan</h2>
                    </div>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-xl-10">
                    @foreach($lowongan as $l)
                    <!-- single-job-content -->
                    <div class="single-job-items mb-30">
                        <div class="job-items">
                            <div class="company-img">
                                <a href="/lowongan/detaillowongan/{{$l->kode}}"><img width="100px" src="{{ asset ('storage/logo/'. $l->logo) }}" alt=""></a>
                            </div>
                            <div class="job-tittle">
                                <a href="/lowongan/detaillowongan/{{$l->kode}}">
                                    <h4>{{$l->nama}} <br> ({{$l->nm_ps}})</h4>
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
            </div>
        </div>
    </section>
    <!-- Featured_job_end -->


</main>
@endsection