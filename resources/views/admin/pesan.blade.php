@extends('layouts.admin')

@section('title') {{ 'Kirim Email Jobfair' }} @endsection

@section('content')
<script src="https://cdn.ckeditor.com/ckeditor5/35.1.0/classic/ckeditor.js"></script>
<div class="header bg-primary pb-6">
    <div class="container-fluid">
        <div class="header-body">
            <div class="row align-items-center py-4">
                <div class="col-lg-6 col-7">
                    <h6 class="h2 text-white d-inline-block mb-0">Kirim Email</h6>
                    <nav aria-label="breadcrumb" class="d-none d-md-inline-block ml-md-4">
                        <ol class="breadcrumb breadcrumb-links breadcrumb-dark">
                            <li class="breadcrumb-item"><a href="/"><i class="fas fa-home"></i></a></li>
                            {{-- <li class="breadcrumb-item"><a href="#">Kirim Email</a></li> --}}
                            <li class="breadcrumb-item active" aria-current="page">Kirim Email</li>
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
                            <h2 class="">Daftar Pesan</h2>
                        </div>
                        <div class="col text-right">
                            <a href="#" class="btn btn-sm btn-primary" data-target="#tambah" data-toggle="modal">Tambah Pesan</a>
                        </div>

                    </div>
                    <div class="table-responsive">
                        <table class="table align-items-center table-flush" id="company-datatables">
                            <thead class="thead-light">
                                <tr role="row">
                                    <th class="sorting_asc" scope="col" aria-sort="ascending" aria-label="Kode Transaksi: activate to sort column descending">No</th>
                                    <th class="sorting">Subyek</th>
                                    <th class="sorting">Isi Pesan</th>
                                    <th class="sorting">Gambar</th>
                                    <th class="sorting">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="list">
                                @php $no = 1 @endphp
                                @foreach($data_pesan as $u)
                                <tr role="row" class="odd">
                                    <td class="dtr-control sorting_1" tabindex="0" style="">
                                        {{$no}}
                                    </td>
                                    <td>{{ $u->subyek }}</td>
                                    <td>{!! $u->isi_pesan !!}</td>
                                    <td>
                                        <img class="img-fluid" loading="lazy" src="{{ asset ('storage/pesan/'. $u->gambar_pesan) }}" alt="Gambar Pesan Email" style="width:150px;display: block;margin: 0 auto;">
                                    </td>
                                    <td style="width:200px">
                                        <a href="/admin/kirim-email/{{$u->id}}" onclick="return confirm('Apakah anda yakin mengirim pesan ini?')" class="btn btn-sm btn-info"><i class="fa fa-paper-plane" aria-hidden="true"></i></a>
                                        <a href="#" class="btn btn-primary btn-sm" onclick="ubahpesan(this)" data-target="#ubahpesan" data-toggle="modal" data-kode="{{$u->id}}" data-subyek="{{$u->subyek}}" data-isi="{{$u->isi_pesan}}" data-gambar="{{$u->gambar_pesan}}"><i class="fa fa-edit"></i></a>
                                        <a href="/admin/hapus_pesan/{{$u->id}}" onclick="return confirm('Apakah anda yakin menghapus pesan ini?')" class="btn btn-sm btn-danger"><i class="fa fa-trash" aria-hidden="true"></i></a>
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

<!-- Modal tambah pesan -->
<div class="modal fade" id="tambah" tabindex="-1" role="dialog" aria-labelledby="exampleModalLongTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle">Tambah Pesan Email</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route ('admin/pesan') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label for="subyek">Subyek Email</label>
                        <input type="hidden" name="tipe" value="1">
                        <input type="text" name="subyek" class="form-control" id="subyek" placeholder="Subyek Email" required>
                    </div>
                    <div class="form-group">
                        <label for="isi_pesan">Isi Pesan/Email</label>
                        <textarea class="form-control halo" rows="5" name="isi_pesan" id="isi_pesan" required></textarea>
                    </div>
                    <div class="form-group">
                        <label for="gambar">Gambar Email</label>
                        <input type="file" name="gambar" class="form-control" id="gambar" placeholder="Pilih Gambar">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Simpan Pesan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="ubahpesan" tabindex="-1" role="dialog" aria-labelledby="exampleModalLongTitle" aria-hidden="true">
    <div class="modal-dialog  modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle">Edit Pesan/Email</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route ('admin/pesan') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label for="subyek">Subyek Email</label>
                        <input type="hidden" name="id_pesan" id="kode">
                        <input type="hidden" name="image" id="gambar_pesan">
                        <input type="hidden" name="tipe" value="2">
                        <input type="text" name="subyek" class="form-control" id="subyek" placeholder="Masukkan Subyek Pesan/Email" required>
                    </div>
                    <div class="form-group">
                        <label for="isi_pesan">Isi Pesan/Email</label>
                        <textarea class="form-control halo" rows="5" name="isi_pesan" id="isi_pesan2" required></textarea>
                    </div>
                    <div class="form-group">
                        <label for="gambar">Gambar Email</label>
                        <input type="file" name="gambar" class="form-control" id="gambar" placeholder="Pilih Gambar">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Update Pesan</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('script')
<script>
    ClassicEditor
        .create(document.querySelector('#isi_pesan'))
        .then(editor => {
            console.log(editor);
        })
        .catch(error => {
            console.error(error);
        });
    ClassicEditor
        .create(document.querySelector('#isi_pesan2'))
        .then(editor => {
            console.log(editor);
        })
        .catch(error => {
            console.error(error);
        });
</script>
<script type="text/javascript">
    $(document).ready(function() {
        $('#company-datatables').DataTable({
            dom: 'Bfrtip',
            buttons: ['copy', 'csv', 'excel', 'pdf', 'print']
        });
    });

    function ubahpesan(el) {
        var link = $(el)
        var modal = $("#ubahpesan")
        var kode = link.data('kode')
        modal.find('#kode').val(kode);
        modal.find('#subyek').val(link.data('subyek'));
        modal.find('#isi_pesan2').val(link.data('isi'));
        modal.find('#gambar_pesan').val(link.data('gambar'));
    }
</script>

@endpush