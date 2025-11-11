<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8" />
    <title>Job Fair Disnaker Kab Jombang 2022</title>
    <meta name="description" content="Job Fair Disnaker Kab Jombang 2022, Ayo ikuti jobfair disanker kabupaten jombang." />
    <meta name="keywords" content="jobfair,jombang jobfair,disnaker jombang" />
    <meta name="author" content="Disnaker Kabupaten Jombang" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="icon" href="assets/img/brand/logojombang.png" />
    <link href="https://cdn.jsdelivr.net/npm/daisyui@2.15.2/dist/full.css" rel="stylesheet" type="text/css" />
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            themes: ["cupcake", "dark", "cmyk"],
            //plugins: [require("daisyui")],
            // daisyUI config (optional)
            daisyui: {
                styled: true,
                themes: true,
                base: true,
                utils: true,
                logs: true,
                rtl: false,
                prefix: "",
                darkTheme: "dark",
            },
        };
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@900&display=swap" rel="stylesheet" />
    <style>
        .bg-info {
            background-color: #93e6d0;
        }

        .bg-footer {
            background-color: #00a97d;
            font-weight: bold;
        }
    </style>
</head>

<body data-theme="cupcake">
    <div class="navbar fixed bg-white z-20">
        <div class="navbar-start">
            <div class="dropdown">
                <label tabindex="0" class="btn btn-ghost lg:hidden">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h8m-8 6h16" />
                    </svg>
                </label>
                <ul tabindex="0" class="menu menu-compact dropdown-content text-dark mt-3 p-2 shadow bg-base-100 rounded-box w-52">
                    <li href="/"><a href="/">Home</a></li>
                    <!-- <li><a href="/daftar">Registrasi Jobfair Offline</a></li> -->
                    <li><a href="#">Lowongan</a></li>
                </ul>
            </div>
            <a class="btn btn-ghost normal-case text-xl" href="/">
                <img src="{{ asset('assets/img/brand/logojombang.png') }}" alt="" class="h-12" />
                <p class="mx-2 -mt-2 hidden lg:block">Disnaker Kabupaten Jombang</p>
            </a>
        </div>
        <div class="navbar-center hidden lg:flex">
            <ul class="menu menu-horizontal text-dark p-0" style="font-weight: bold;">
                <li><a href="/">Home</a></li>
                <!-- <li><a href="/daftar" target="" >Registrasi Jobfair Offline</a></li> -->
                <li><a href="#">Lowongan</a></li>
            </ul>
        </div>
        <div class="navbar-end space-x-2 mr-8">
            <a class="btn btn-warning" href="/register">Register</a>
            <a class="btn btn-warning" href="/login">Login</a>
        </div>
    </div>
    <div class="hero min-h-screen bg-info">
        <div class="hero-content flex-col py-8 pt-20 lg:flex-row">
            <img src="{{ asset('assets/img/brand/poster-jobfair-jombang.jpeg') }}" style="width: 75%; height: 100%;" class="max-w-sm rounded-lg shadow-2xl h-60 lg:h-full" />
            <div>
                <h1 class="lg:text-5xl text-xl font-bold">Dinas Tenaga Kerja Kabupaten Jombang</h1>
                <p class="py-3 font-bold">Hj. Mundjidah Wahab</p>
                <p class="py-1 font-bold">Bupati Jombang</p>
                <p class="py-6">
                    Lebih dari <b>1134 lowongan</b> diikutin lebih dari <b>29 Perusahaan</b> untuk Putra Putri Terbaik Bangsa melalui <b>Rekrutmen Mini Job Fair Disnaker Kabupaten Jombang 2022</b>. Mari memberikan yang terbaik untuk
                    negeri.
                </p>
                <p class="mb-6 font-bold">Raih Pekerjaanmu dengan usahamu !</p>
                <a href="#cara" class="btn btn-warning" style="background-color: #edda32; border: solid 2px #cfbd21;">Tata Cara Melamar</a>
            </div>
        </div>
    </div>



    <div class="min-h-screen bg-white lg:flex justify-center px-4 py-8" id="lamar">
        <div class="grid flex-grow card place-items-center">
            <div class="max-w-md">
                <h1 class="text-5xl font-bold">Alur Pendaftaran</h1>
                <p class="py-6">Jadwal dapat berubah berdasarkan keputusan Dinas Tenaga Kerja Kabupaten Jombang.</p>
            </div>
            <h4 class="text-2xl font-bold">Tutorial Mendaftar </h4>
            <iframe width="90%" height="300" src="{{ asset('assets/video/video-daftar.mp4') }}" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen title="Tata cara Daftar Jobfair"></iframe>

        </div>
        <div class="divider divider-horizontal">
            <a href="#cara">
                <svg xmlns="http://www.w3.org/2000/svg" class="lg:block hidden animate-bounce h-10 w-10 bg-success rounded-full" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 13l-7 7-7-7m14-8l-7 7-7-7" />
                </svg>
            </a>
        </div>
        <div class="grid flex-grow card place-items-center">
            <ul class="steps steps-vertical text-xl">
                <li class="step step-success"><a class="btn btn-success" href="/register">registrasi</a></li>
                <li class="step step-success">Registrasi Online || 15 Agustus 2022 - 31 Oktober 2022</li>
                <li class="step step-success">Seleksi Administrasi || 1 September 2022 - 30 November 2022</li>
                <li class="step step-success">Daftar Lowongan || 1 September 2022 - 30 November 2022
                    <div class="grid grid-flow-col gap-5 text-center auto-cols-max">
                        <div class="flex flex-col p-2 bg-footer rounded-box text-white">
                            <span class="countdown font-mono text-5xl">
                                <span style="--value: ;" id="hari"></span>
                            </span>
                            days
                        </div>
                        <div class="flex flex-col p-2 bg-footer rounded-box text-white">
                            <span class="countdown font-mono text-5xl">
                                <span style="--value: ;" id="jam"></span>
                            </span>
                            hours
                        </div>
                        <div class="flex flex-col p-2 bg-footer rounded-box text-white">
                            <span class="countdown font-mono text-5xl">
                                <span style="--value: ;" id="menit"></span>
                            </span>
                            min
                        </div>
                        <div class="flex flex-col p-2 bg-footer rounded-box text-white">
                            <span class="countdown font-mono text-5xl">
                                <span style="--value: ;" id="detik"></span>
                            </span>
                            sec
                        </div>
                    </div>
                </li>
                <!-- <li class="step step-info">Job Fair Onsite || COMING SOON <a class="btn btn-info" target="_blank" href="/register">Registrasi Jobfair Offline</a></li> -->
            </ul>
        </div>
    </div>

    <div class="bg-white lg:flex justify-center px-8 gap-8 py-4" id="cara">
        <div class="grid">
            <h1 class="text-5xl mb-4 font-bold">Tata Cara Melamar</h1>
        </div>
        <div class="divider divider-horizontal"></div>
        <div class="grid space-y-4">
            <div class="card bg-info text-info-content">
                <div class="card-body">
                    <p>
                        Pelamar dapat melamar melalui situs web <a class="font-bold">https://jobfair-jombangkab.id</a> dengan mengikuti petunjuk pendaftaran. ada jalur lain yang digunakan untuk pengiriman lamaran melalui jalur onsite.
                    </p>
                    <div class="card-actions justify-end">
                        <button class="btn">01</button>
                    </div>
                </div>
            </div>
            <div class="card bg-info text-info-content">
                <div class="card-body">
                    <p>
                        Pelamar wajib memiliki alamat e-mail pribadi dan nomor telepon seluler yang masih aktif untuk dapat mengikuti proses seleksi. Pelamar dilarang menggunakan alamat e-mail milik orang lain/kantor dalam proses
                        pendaftaran.
                    </p>
                    <div class="card-actions justify-end">
                        <button class="btn">02</button>
                    </div>
                </div>
            </div>
            <div class="card bg-info text-info-content">
                <div class="card-body">
                    <p>Untuk memudahkan registrasi online dan onsite, persiapkan terlebih dahulu beberapa dokumen ini.</p>
                    <ul class="list-disc mx-6 font-bold">
                        <li>Foto Profil (Pas Foto Berwarna 3x4 atau 4x6)</li>
                        <li>KTP</li>
                        <li>Ijazah/Surat Keterangan Lulus</li>
                        <li>Dokumen lainnya (Sertifikat Pelatihan, Bahasa Inggris, dll)</li>
                        <li>Kartu AK1 / Kartu Kuning (Jika Ada)</li>
                        <li>SKCK (Jika Ada)</li>
                        <li>Sertifikat Vaksin (Jika Ada)</li>
                    </ul>
                    <div class="card-actions justify-end">
                        <button class="btn">03</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="bg-accent mt-5 px-8 gap-8 py-4">
        <div class="grid lg:flex justify-center">
            <h1 class="text-4xl mb-4 font-bold">Alur Registrasi Online</h1>
        </div>
        <div class="grid lg:flex justify-center">
            <ul class="steps steps-vertical font-bold">
                <li class="step step-info">Membaca seluruh informasi ketentuan dan persyaratan yang berada di situs web ini</li>
                <li class="step step-info">Menekan tombol register yang ada pada pojok kanan atas dan melakukan aktivasi akun yang kami kirimkan ke email (inbox/spam/all mail).</li>
                <li class="step step-info">Pelamar wajib melengkapi CV dan dokumen persyaratan pada menu Daftar Diri.</li>
                <li class="step step-info">Pelamar dapat melihat lowongan yang tersedia pada menu Lowongan. Peserta dapat melamar banyak posisi di perusahaan yang berbeda.</li>
                <li class="step step-info">Pelamar dapat memantau proses lamaran, detail jadwal, dan pengumuman pada halaman Lowongan Saya atau email resmi yang dikirimkan perusahaan.</li>
            </ul>
        </div>
    </div>

    <div class="bg-white grid gap-4 pt-10 justify-center">
        <h1 class="text-5xl mb-4 font-bold">Perusahaan</h1>
    </div>
    <div class="bg-white grid grid-cols-2 md:grid-cols-5 gap-4 pt-10">
        @foreach($logo as $logo)
        <div class="justify-center px-8 gap-8 py-4">
            <img style="width: 200px; height: auto;" loading="lazy" src="{{url('storage/logo/'.$logo->logo)}}" />
        </div>
        @endforeach
    </div>

    <footer class="footer p-10 bg-info text-base-content">
        <div class="relative">
            <span class="footer-title">Hubungi Kami</span>
            <a href="mailto:disnaker@jombangkab.go.id" class="link link-hover">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                </svg>
                disnaker@jombangkab.go.id
            </a>
            <a href="tel:+0321861459" class="link link-hover">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                    <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z" />
                    <path d="M16.707 3.293a1 1 0 010 1.414L15.414 6l1.293 1.293a1 1 0 01-1.414 1.414L14 7.414l-1.293 1.293a1 1 0 11-1.414-1.414L12.586 6l-1.293-1.293a1 1 0 011.414-1.414L14 4.586l1.293-1.293a1 1 0 011.414 0z" />
                </svg>
                (0321) 861459
            </a>
            <a href="https://wa.me/6281231144143?text=Halo%20admin%20jobfair-jombangkab,%20Saya%20ingin%20bertanya%20" target="_blank" class="link link-hover">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 448 512">
                    <!--! Font Awesome Pro 6.1.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license (Commercial License) Copyright 2022 Fonticons, Inc. -->
                    <path d="M380.9 97.1C339 55.1 283.2 32 223.9 32c-122.4 0-222 99.6-222 222 0 39.1 10.2 77.3 29.6 111L0 480l117.7-30.9c32.4 17.7 68.9 27 106.1 27h.1c122.3 0 224.1-99.6 224.1-222 0-59.3-25.2-115-67.1-157zm-157 341.6c-33.2 0-65.7-8.9-94-25.7l-6.7-4-69.8 18.3L72 359.2l-4.4-7c-18.5-29.4-28.2-63.3-28.2-98.2 0-101.7 82.8-184.5 184.6-184.5 49.3 0 95.6 19.2 130.4 54.1 34.8 34.9 56.2 81.2 56.1 130.5 0 101.8-84.9 184.6-186.6 184.6zm101.2-138.2c-5.5-2.8-32.8-16.2-37.9-18-5.1-1.9-8.8-2.8-12.5 2.8-3.7 5.6-14.3 18-17.6 21.8-3.2 3.7-6.5 4.2-12 1.4-32.6-16.3-54-29.1-75.5-66-5.7-9.8 5.7-9.1 16.3-30.3 1.8-3.7.9-6.9-.5-9.7-1.4-2.8-12.5-30.1-17.1-41.2-4.5-10.8-9.1-9.3-12.5-9.5-3.2-.2-6.9-.2-10.6-.2-3.7 0-9.7 1.4-14.8 6.9-5.1 5.6-19.4 19-19.4 46.3 0 27.3 19.9 53.7 22.6 57.4 2.8 3.7 39.1 59.7 94.8 83.8 35.2 15.2 49 16.5 66.6 13.9 10.7-1.6 32.8-13.4 37.4-26.4 4.6-13 4.6-24.1 3.2-26.4-1.3-2.5-5-3.9-10.5-6.6z" />
                </svg>
                081231144143 (Disnaker)
            </a>
            <a href="https://wa.me/6281216783184?text=Halo%20admin%20jobfair-jombangkab,%20Saya%20ingin%20bertanya%20" target="_blank" class="link link-hover">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 448 512">
                    <!--! Font Awesome Pro 6.1.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license (Commercial License) Copyright 2022 Fonticons, Inc. -->
                    <path d="M380.9 97.1C339 55.1 283.2 32 223.9 32c-122.4 0-222 99.6-222 222 0 39.1 10.2 77.3 29.6 111L0 480l117.7-30.9c32.4 17.7 68.9 27 106.1 27h.1c122.3 0 224.1-99.6 224.1-222 0-59.3-25.2-115-67.1-157zm-157 341.6c-33.2 0-65.7-8.9-94-25.7l-6.7-4-69.8 18.3L72 359.2l-4.4-7c-18.5-29.4-28.2-63.3-28.2-98.2 0-101.7 82.8-184.5 184.6-184.5 49.3 0 95.6 19.2 130.4 54.1 34.8 34.9 56.2 81.2 56.1 130.5 0 101.8-84.9 184.6-186.6 184.6zm101.2-138.2c-5.5-2.8-32.8-16.2-37.9-18-5.1-1.9-8.8-2.8-12.5 2.8-3.7 5.6-14.3 18-17.6 21.8-3.2 3.7-6.5 4.2-12 1.4-32.6-16.3-54-29.1-75.5-66-5.7-9.8 5.7-9.1 16.3-30.3 1.8-3.7.9-6.9-.5-9.7-1.4-2.8-12.5-30.1-17.1-41.2-4.5-10.8-9.1-9.3-12.5-9.5-3.2-.2-6.9-.2-10.6-.2-3.7 0-9.7 1.4-14.8 6.9-5.1 5.6-19.4 19-19.4 46.3 0 27.3 19.9 53.7 22.6 57.4 2.8 3.7 39.1 59.7 94.8 83.8 35.2 15.2 49 16.5 66.6 13.9 10.7-1.6 32.8-13.4 37.4-26.4 4.6-13 4.6-24.1 3.2-26.4-1.3-2.5-5-3.9-10.5-6.6z" />
                </svg>
                081216783184 (Bu Dwi)
            </a>
            <a href="https://wa.me/6285852401614?text=Halo%20admin%20jobfair-jombangkab,%20Saya%20ingin%20bertanya%20" target="_blank" class="link link-hover">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 448 512">
                    <!--! Font Awesome Pro 6.1.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license (Commercial License) Copyright 2022 Fonticons, Inc. -->
                    <path d="M380.9 97.1C339 55.1 283.2 32 223.9 32c-122.4 0-222 99.6-222 222 0 39.1 10.2 77.3 29.6 111L0 480l117.7-30.9c32.4 17.7 68.9 27 106.1 27h.1c122.3 0 224.1-99.6 224.1-222 0-59.3-25.2-115-67.1-157zm-157 341.6c-33.2 0-65.7-8.9-94-25.7l-6.7-4-69.8 18.3L72 359.2l-4.4-7c-18.5-29.4-28.2-63.3-28.2-98.2 0-101.7 82.8-184.5 184.6-184.5 49.3 0 95.6 19.2 130.4 54.1 34.8 34.9 56.2 81.2 56.1 130.5 0 101.8-84.9 184.6-186.6 184.6zm101.2-138.2c-5.5-2.8-32.8-16.2-37.9-18-5.1-1.9-8.8-2.8-12.5 2.8-3.7 5.6-14.3 18-17.6 21.8-3.2 3.7-6.5 4.2-12 1.4-32.6-16.3-54-29.1-75.5-66-5.7-9.8 5.7-9.1 16.3-30.3 1.8-3.7.9-6.9-.5-9.7-1.4-2.8-12.5-30.1-17.1-41.2-4.5-10.8-9.1-9.3-12.5-9.5-3.2-.2-6.9-.2-10.6-.2-3.7 0-9.7 1.4-14.8 6.9-5.1 5.6-19.4 19-19.4 46.3 0 27.3 19.9 53.7 22.6 57.4 2.8 3.7 39.1 59.7 94.8 83.8 35.2 15.2 49 16.5 66.6 13.9 10.7-1.6 32.8-13.4 37.4-26.4 4.6-13 4.6-24.1 3.2-26.4-1.3-2.5-5-3.9-10.5-6.6z" />
                </svg>
                085852401614 (Pak Wahyu)
            </a>
            <a href="https://wa.me/6281359958849?text=Halo%20admin%20jobfair-jombangkab,%20Saya%20ingin%20bertanya%20" target="_blank" class="link link-hover">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 448 512">
                    <!--! Font Awesome Pro 6.1.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license (Commercial License) Copyright 2022 Fonticons, Inc. -->
                    <path d="M380.9 97.1C339 55.1 283.2 32 223.9 32c-122.4 0-222 99.6-222 222 0 39.1 10.2 77.3 29.6 111L0 480l117.7-30.9c32.4 17.7 68.9 27 106.1 27h.1c122.3 0 224.1-99.6 224.1-222 0-59.3-25.2-115-67.1-157zm-157 341.6c-33.2 0-65.7-8.9-94-25.7l-6.7-4-69.8 18.3L72 359.2l-4.4-7c-18.5-29.4-28.2-63.3-28.2-98.2 0-101.7 82.8-184.5 184.6-184.5 49.3 0 95.6 19.2 130.4 54.1 34.8 34.9 56.2 81.2 56.1 130.5 0 101.8-84.9 184.6-186.6 184.6zm101.2-138.2c-5.5-2.8-32.8-16.2-37.9-18-5.1-1.9-8.8-2.8-12.5 2.8-3.7 5.6-14.3 18-17.6 21.8-3.2 3.7-6.5 4.2-12 1.4-32.6-16.3-54-29.1-75.5-66-5.7-9.8 5.7-9.1 16.3-30.3 1.8-3.7.9-6.9-.5-9.7-1.4-2.8-12.5-30.1-17.1-41.2-4.5-10.8-9.1-9.3-12.5-9.5-3.2-.2-6.9-.2-10.6-.2-3.7 0-9.7 1.4-14.8 6.9-5.1 5.6-19.4 19-19.4 46.3 0 27.3 19.9 53.7 22.6 57.4 2.8 3.7 39.1 59.7 94.8 83.8 35.2 15.2 49 16.5 66.6 13.9 10.7-1.6 32.8-13.4 37.4-26.4 4.6-13 4.6-24.1 3.2-26.4-1.3-2.5-5-3.9-10.5-6.6z" />
                </svg>
                081359958849 (Pak Fajar)
            </a>
        </div>
        <div>
            <span class="footer-title">Menu</span>
            <a class="link link-hover" href="/">Home</a>
            <a class="link link-hover" href="/register">Register</a>
            <a class="link link-hover" href="/login">Login</a>
            <a class="link link-hover" href="#">Lowongan</a>
        </div>
        <div class="flex items-end justify-end fixed bottom-0 right-0 mb-4 mr-4 z-10">
            <div>
                <a title="Konsultasi" href="https://wa.me/6281359958849?text=Halo%20admin%20jobfair-jombangkab,%20Saya%20ingin%20bertanya%20" target="_blank" class="block w-16 h-16 rounded-full transition-all shadow hover:shadow-lg transform hover:scale-110 hover:rotate-12">
                    <img class="object-cover object-center w-full h-full rounded-full" src="{{ asset('assets/img/brand/wa.png') }}" />
                </a>
            </div>
        </div>
    </footer>
    <footer class="footer footer-center p-4 bg-footer text-base-content">
        <div>
            <p>Copyright © 2022 - All right reserved by Bead IT Consultant</p>
        </div>
    </footer>
</body>
<script>
    // Set the date we're counting down to
    var countDownDate = new Date("September 01, 2022 00:00:00").getTime();

    // Update the count down every 1 second
    var x = setInterval(function() {
        // Get today's date and time
        var now = new Date().getTime();

        // Find the distance between now and the count down date
        var distance = countDownDate - now;

        // Time calculations for days, hours, minutes and seconds
        var days = Math.floor(distance / (1000 * 60 * 60 * 24));
        var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        var seconds = Math.floor((distance % (1000 * 60)) / 1000);

        // Output the result in an element with id="demo"
        document.getElementById("hari").style.setProperty("--value", days);
        document.getElementById("jam").style.setProperty("--value", hours);
        document.getElementById("menit").style.setProperty("--value", minutes);
        document.getElementById("detik").style.setProperty("--value", seconds);
        // If the count down is over, write some text
        // if (distance < 0) {
        //   clearInterval(x);
        //   document.getElementById("demo").innerHTML = "EXPIRED";
        // }
    }, 1000);
</script>

</html>