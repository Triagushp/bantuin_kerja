@extends('layouts.admin')

@section('title') {{ 'Manajemen Akun Perusahaan' }} @endsection

@section('content')

<div class="header bg-primary pb-6">
  <div class="container-fluid">
    <div class="header-body">
      <div class="row align-items-center py-4">
        <div class="col-lg-6 col-7">
          <h6 class="h2 text-white d-inline-block mb-0">Perusahaan</h6>
          <nav aria-label="breadcrumb" class="d-none d-md-inline-block ml-md-4">
            <ol class="breadcrumb breadcrumb-links breadcrumb-dark">
              <li class="breadcrumb-item"><a href="/company"><i class="fas fa-home"></i></a></li>
              {{-- <li class="breadcrumb-item"><a href="#">Lowongan</a></li> --}}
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
<div class="container-fluid mt--6">
  <div class="row">
    <div class="col-xl-12">
      <div class="card">
        <div class="card-header border-0">
          <div class="row align-items-center">
            <div class="card-header border-0 justify-content-between">
              @if ($message = Session::get('success')) @endif @php $i = '2' @endphp
              <div class="col-md-12">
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
              <h2 class="">Daftar Perusahaan</h2>
            </div>
            <div class="col text-right">
              <a href="add_akun" class="btn btn-sm btn-primary">Tambah Akun Perusahaan</a>
            </div>

          </div>
          <div class="table-responsive">
            <table class="table align-items-center table-flush" id="company-datatables">
              <thead class="thead-light">
                <tr role="row">
                  <th class="sorting_asc" scope="col" aria-sort="ascending" aria-label="Kode Transaksi: activate to sort column descending">No</th>
                  <th class="sorting" scope="col" aria-label="Nama: activate to sort column ascending">Nama Perusahaan</th>
                  <th class="sorting" scope="col" aria-label="Email: activate to sort column ascending">Email</th>
                  <th class="sorting" scope="col" aria-label="Email: activate to sort column ascending">No Telp</th>
                  <th class="sorting" scope="col" aria-label="Email: activate to sort column ascending">Aksi</th>
                </tr>
              </thead>
              <tbody class="list">
                @php $no = 1 @endphp
                @foreach($user as $u)
                <tr role="row" class="odd">
                  <td class="dtr-control sorting_1" tabindex="0" style="">
                    {{$no}}
                  </td>
                  <td>{{ $u->name }}</td>
                  <td>{{ $u->email }}</td>
                  <td>{{ $u->telp }}</td>
                  <td style="width:200px">
                    <a href="/admin/hapus_akun/{{$u->kode_transaksi}}" onclick="return confirm('Apakah anda yakin menghapus akun ini?')" class="btn btn-sm btn-danger"><i class="fa fa-trash" aria-hidden="true"></i></a>
                    <a href="#" class="btn btn-primary btn-sm" onclick="ubahpassword(this)" data-target="#ubahpassword" data-toggle="modal" data-kode="{{$u->kode_transaksi}}"><i class="fa fa-key"></i></a>
                  </td>
                </tr>
                @php $no += 1 @endphp
                @endforeach
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- /.card-body -->
</div>

<!-- Modal -->
<div class="modal fade" id="ubahpassword" tabindex="-1" role="dialog" aria-labelledby="exampleModalLongTitle" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLongTitle">Ubah Password Perusahaan</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form action="{{ route ('update_password_user') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="modal-body">
          <div class="form-group">
            <label for="password">Password</label>
            <input type="hidden" name="id_user" id="kode">
            <span toggle="#psw_baru" class="fa fa-fw fa-eye field-icon toggle-password"></span>
            <input type="password" name="psw_baru" class="form-control" id="psw_baru" placeholder="Masukkan Password Baru" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary">Ubah Password</button>
        </div>
      </form>
    </div>
  </div>
</div>

@endsection

@push('script')
<script type="text/javascript">
  $(document).ready(function() {
    $('#company-datatables').DataTable({
      dom: 'Bfrtip',
      buttons: ['copy', 'csv', 'excel', 'pdf', 'print']
    });
  });

  function ubahpassword(el) {
    var link = $(el)
    var modal = $("#ubahpassword")
    var kode = link.data('kode')
    modal.find('#kode').val(kode);
  }

  $(".toggle-password").click(function() {

    $(this).toggleClass("fa-eye fa-eye-slash");
    var input = $($(this).attr("toggle"));
    if (input.attr("type") == "password") {
      input.attr("type", "text");
    } else {
      input.attr("type", "password");
    }
  });
</script>
@endpush