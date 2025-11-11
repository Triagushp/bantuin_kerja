@extends('layouts.app')

@section('title') {{ 'Lowongan' }} @endsection

@section('content')

<div class="header bg-primary pb-6">
  <div class="container-fluid">
    <div class="header-body">
      <div class="row align-items-center py-4">
        <div class="col-lg-6 col-7">
          <h6 class="h2 text-white d-inline-block mb-0">User</h6>
          <nav aria-label="breadcrumb" class="d-none d-md-inline-block ml-md-4">
            <ol class="breadcrumb breadcrumb-links breadcrumb-dark">
              <li class="breadcrumb-item"><a href="#"><i class="fas fa-home"></i></a></li>
              {{-- <li class="breadcrumb-item"><a href="#">Beranda</a></li> --}}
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
<!-- Page content -->

<div class="container-fluid mt--6">
  <div class="row">
    <div class="col-xl-12">
      <div class="card">
        <div class="card-header border-0">
          <div class="row align-items-center">
            <div class="card-header border-0 justify-content-between">
              <h2 class="">Daftar Lowongan</h2>
              @if(!empty($data_diri))
              @if($data_diri->kartu_kuning=='')
              <div>
                <p>Tidak Dapat Melihat List Lowongan Karena Belum Upload Kartu Kuning</p>
                <a href="pendaftar/kartukuning" class="btn btn-primary">Upload Kartu Kuning</a>
              </div>
              @else

              @if ($message = Session::get('success')) @endif
              <div class="col-md-auto">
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
            </div>
          </div>


          <!-- Light table -->
          <div>
            <!-- <p> Lowongan Dapat dilihat mulai Tanggal 1 September 2022</p> -->
          </div>
          <div class="table-responsive">
            <table class="table align-items-center table-flush" id="lowongan">
              <thead class="thead-light">
                <tr>
                  <th scope="col">No</th>
                  <th scope="col">Posisi</th>
                  <th scope="col">Nama Perusahaan</th>
                  <th scope="col">Logo</th>
                  <th scope="col">Tipe</th>
                  <th scope="col">Jumlah</th>
                  <th scope="col">Valid</th>
                  <th scope="col">Level</th>
                  <th scope="col">Status Pelamar</th>
                  <th scope="col">Menu</th>
                </tr>
              </thead>
              <tbody>
                @php $no = 1 @endphp @foreach($lowongan as $p)
                <tr role="row" class="odd">
                  <td class="dtr-control sorting_1" tabindex="0" style="">
                    {{$no}}
                  </td>
                  <td>{{ $p->nm_lw }}</td>
                  <td>{{ $p->nm_ps }}</td>
                  <td><img class="img-fluid" src="{{ asset ('storage/logo/'. $p->logo) }}" alt="User profile picture" /></td>
                  <td>{{ $p->tipe }}</td>
                  <td>{{ $p->jumlah }}</td>
                  <td>{{ $p->valid }}</td>
                  <td>{{ $p->level_pekerjaan }}</td>
                  <td>
                    @if(!empty($peserta))
                    @foreach($peserta as $pes)
                    @if($pes->id_lowongan==$p->wus)
                    @if($pes->status=="1")<span class="badge badge-info" style="font-size:16px!important">Pendaftaran</span>
                    @elseif($pes->status=="2")<span class="badge badge-primary" style="font-size:16px!important">Lolos Administrasi</span>
                    @elseif($pes->status=="3")<span class="badge badge-warning" style="font-size:16px!important">Lolos Psikotest</span>
                    @elseif($pes->status=="4")<span class="badge badge-dark" style="font-size:16px!important">Lolos Interview</span>
                    @elseif($pes->status=="5")<span class="badge badge-success" style="font-size:16px!important">Diterima</span>
                    @elseif($pes->status=="6")<span class="badge badge-danger" style="font-size:16px!important">Tidak Lolos</span>
                    @else
                    -
                    @endif
                    @endif
                    @endforeach
                    @else
                    -
                    @endif
                  </td>
                  <td style="width: 120px;">
                    <a href="/user/lowongan/detail_lowongan/{{$p->kode}}" class="btn btn-warning">Detail</a>
                  </td>
                </tr>
                @php $no += 1 @endphp @endforeach
              </tbody>
            </table>
          </div>
          <!-- Card footer -->
        </div>
      </div>
    </div>
  </div>
</div>
</div>
</div>
</div>
</div>
@endif
@else
<p> Anda Tidak Dapat Melihat Lowongan Karena Belum Melengkapi Data Diri, Silahkan Lengkapi Data Diri Anda Terlebih Dahulu </p>
<a href="pendaftar" class="btn btn-primary">Lengkapi Data Diri</a>
@endif
@endsection

@push('script')
<script type="text/javascript">
  $(document).ready(function() {
    $('#lowongan').DataTable();
  });
</script>
@endpush