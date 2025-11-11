@extends('layouts.app')

@section('title') {{ 'Dashboard' }} @endsection

@section('content')
<div class="header bg-primary pb-6">
      <div class="container-fluid">
        <div class="header-body">
          <div class="row align-items-center py-4">
            <div class="col-lg-6 col-7">
              <h6 class="h2 text-white d-inline-block mb-0">User</h6>
              <nav aria-label="breadcrumb" class="d-none d-md-inline-block ml-md-4">
                <ol class="breadcrumb breadcrumb-links breadcrumb-dark">
                  <li class="breadcrumb-item"><a href="/user"><i class="fas fa-home"></i></a></li>
                  {{-- <li class="breadcrumb-item"><a href="#">Beranda</a></li> --}}
                  <li class="breadcrumb-item active" aria-current="page">Beranda</li>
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
                <div class="col">
                  <h3 class="mb-0">Beranda</h3>
                  <hr>
                  <p>Selamat Datang di Pendaftaran  Bantuin Kerja</p>
                <p>Pendaftaran Akun Anda Telah Berhasil !!!</p>
                <p style="color: red;">Biodata Peserta dapat dilengkapi, Silahkan Menyiapkan lampiran dibawah ini :</p>
              
                  <ol>
                  <li>Peserta Dapat Memilih Lowongan Pada 3 Juni</li>
                  <li>Menyiapkan <b>AK1(Kartu Kuning)</b> ,silakan mendatangi dinas tenaga kerja setempat</li>
                  <li><b>No Registrasi</b> di dapatkan saat registrasi terdapat di halaman data Pendaftar</li>
                      <li>Menyiapkan file <b>(CV,Ijazah & Transkip Nilai,KTP,KK,SIM C, dan SIM A(Jika ada),Surat Lamaran,Foto,Sertifikat Keahlian,SKCK(Jika Ada),Sertifikat Vaksin)</b> dijadikan satu dalam bentuk file format PDF dengan nama file <b>No.registrasi_BK2024.pdf</b> </li>
                      <li><b>Peserta</b> dapat melengkapi data di halaman data Pendaftar</li>
                      <li><b>Submit Data</b> cukup dilakukan 1 kali saja !!!</li>
                      <li>Harap di perhatikan sebaik-baiknya saat pengisian data</li>
                      <li>Bagi Para Peserta yang terdapat salah mengisi data dan Upload data dapat diubah di menu <b>Data Pendaftar</b> Pilih menu <b>Edit Data</b>, Jadi tidak perlu panik untuk para peserta !!!</li>
                      <li>Selanjutnya memilih lowongan pekerjaan di <b>menu lowongan</b>,sebelum memilih lowongan pastikan <b style="color: red;">mengupload kartu AK1 atau kartu kuning</b></li>
                      <li>Setelah upload bisa memilih lowongan yang tertera di list <b>menu lowongan</b>,jika menggunakan versi mobile untuk mengklik tombol Plus sesuai gambar keterangan dibawah</li>
                      <div class="flex flex-wrap flex-grow mt-0 text-left md:mt-0">
                          <div class="w-full px-25 md:w-2/4">
                              <img src="https://app.kedirikab-jobfair.online/ppdb1/storage/app/public/depan/1.png" />
                          </div>
                      </div>
                      <li>Memilih lowongan bisa klik <b>Detail lowongan</b></li>
                      <li>Setelah klik detail lowongan bisa mengklik tombol <b style="color: blue;">APPLY</b> untuk memilih lowongan</li>
                      <li>Tidak ada batasan memilih lowongan, lowongan bisa dipilih sebanyak-banyaknya</li>
                      <li>Peserta akan mendapatkan info terkait kelanjutan lowongan dari pihak Perusahaan</li>
                      <li>Peserta juga bisa memantau atau mengetahui Status pelamar di <b style="color: red;">menu lowongan untuk info lolos ke tahap selanjutnya</b></li>
                  </ol>
                </div>
              </div>
            </div>
              </div>
            </div>
          </div>

      </div>
@endsection

