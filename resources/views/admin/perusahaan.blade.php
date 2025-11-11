@extends('layouts.admin')

@section('title') {{ 'Data Perusahaan' }} @endsection

@section('content')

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
              <li class="breadcrumb-item active" aria-current="page">Perusahaan</li>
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
            </div>
          </div>
        </div>
        <div class="table-responsive">
          <!-- Projects table -->
          <table class="table align-items-center table-flush" id="table-datatables">
            <thead class="thead-light">
              <tr>
                <th scope="col">NO</th>
                <th scope="col">Logo</th>
                <th scope="col">Nama</th>
                <th scope="col">Email</th>
                <th scope="col">Opsi</th>
              </tr>
            </thead>
            <tbody>
              @php $no=1 @endphp
              @foreach($pegawai as $p)
              <tr role="row" class="odd">
                <td>{{ $no }}</td>
                <td> <img class="img-fluid" loading="lazy"  src="{{ asset ('storage/logo/'. $p->logo) }}" alt="User profile picture" style="width:150px;display: block;margin: 0 auto;"></td>
                <td>{{ $p->nama }}</td>
                <td>{{ $p->email }}</td>
                <td>
                  <a href="/admin/perusahaan/detail/{{$p->alamat}}" class="btn btn-sm btn-warning">Detail</a>
                </td>
              </tr>
              @php $no+=1 @endphp
              @endforeach
            </tbody>
          </table>
        </div>

      </div>
    </div>
  </div>
  @endsection
  @push('script')
  <script type="text/javascript">
    $(document).ready(function() {
      $('#table-datatables').DataTable({
        dom: 'Bfrtip',
        buttons: ['copy', 'csv', 'excel', 'pdf', 'print']
      });
    });
  </script>
  @endpush