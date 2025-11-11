@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
    <h1>List Data Pelamar Lowongan {{$nama}} </h1>
@stop

@section('content')
<div class="row">
    @if ($message = Session::get('success'))

    @endif
    <div class="card col-md-12 col-sm-12 col-12">
        <!-- /.card-header -->
        <div class="card-body">
        <div id="example1_wrapper" class="dataTables_wrapper dt-bootstrap4">
                <div class="row">
                    <div class="col-sm-12">
                        <table id="example1" class="table table-bordered table-striped dataTable dtr-inline collapsed" role="grid" aria-describedby="example1_info">
							<div class="row" id="filtertable" style="padding-bottom:20px"></div>
                        <thead>
                            <tr role="row">
								<th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Nama: activate to sort column ascending">Kode Registrasi</th>
                                <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Nama: activate to sort column ascending">Nama</th>
								<th>Alamat</th>
                                <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Email: activate to sort column ascending">Email</th>
								<th>Telp</th>
								<th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Email: activate to sort column ascending">Lulusan</th>
								<th>JK</th>
								<th>Perusahaan</th>
								<th>Alamat</th>
								<th>Lowongan</th>
								<th>Status Pelamar</th>
								

                            </tr>
                        </thead>
                            <tbody>
								@foreach($pelamar as $p)
								@if($p->kode_transaksi)
                                <tr role="row" class="odd">
									<td>{{ $p->kode_transaksi }}</td>
                                    <td>{{ $p->nama }}</td>
									<td>{{ $p->u_alamat}}</td>
                                    <td>{{ $p->email }}</td>
									<td>
                                        {{ $p->telp }}
                                    </td>
									<td>
										@foreach($sekolah as $s)
											@if($p->jurusan==$s->id) {{$s->nama}} @endif
										@endforeach
									</td>
									<td>@if($p->jenis=="L")Pria @else Wanita @endif</td>
									
									 <td>{{ $p->nama_p }}</td>
									
									<td>
{{ $p->alamat_p }}
									</td>
									<td>{{$p->nama_low}}</td>
									<td >
										@if($p->sp=="1")<span class="badge badge-info" style="font-size:16px!important">Pendaftaran</span>
										@elseif($p->sp=="2")<span class="badge badge-primary" style="font-size:16px!important">Lolos  Administrasi</span>
										@elseif($p->sp=="3")<span class="badge badge-secondary" style="font-size:16px!important">Lolos Psikotest</span>
										@elseif($p->sp=="4")<span class="badge badge-danger" style="font-size:16px!important">Lolos Interview</span>
										@elseif($p->sp=="5")<span class="badge badge-success" style="font-size:16px!important">Diterima</span>
										@elseif($p->sp=="6")<span class="badge badge-success" style="font-size:16px!important">Tidak Lolos</span>
										@endif
									</td>

                                </tr>
								@endif
								@endforeach
                        </tbody>
                            <tfoot>
                            <tr>
								<th rowspan="1" colspan="1">Kode Registrasi</th>
                                <th rowspan="1" colspan="1">Nama</th>
								<th>Alamat</th>
                                <th rowspan="1" colspan="1">Email</th>
								<th>Telp</th>
								<th rowspan="1" colspan="1">Lulusan</th>
								<th>JK</th>
								<th>Perusahaan</th>
								<th>Alamat</th>
								<th>Lowongan</th>
								<th>Status Pelamar</th>
                            </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <!-- /.card-body -->
    </div>
</div>

@stop

@section('css')
    <link rel="stylesheet" href="/css/admin_custom.css">
    <!-- DataTables -->
  <link rel="stylesheet" href="{{ asset('vendor/datatables/css/dataTables.bootstrap4.min.css') }}">
  <link rel="stylesheet" href="{{ asset('vendor/datatables-plugins/responsive/css/responsive.bootstrap4.min.css') }}">
  <link rel="stylesheet" href="{{ asset('vendor/datatables-plugins/buttons/css/buttons.bootstrap4.min.css') }}">
@stop

@section('js')
    <script> console.log('Hi!'); </script>
    <!-- DataTables  & Plugins -->
<script src="{{ asset('vendor/datatables/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('vendor/datatables/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('vendor/datatables-plugins/responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('vendor/datatables-plugins/responsive/js/responsive.bootstrap4.min.js') }}"></script>
<script src="{{ asset('vendor/datatables-plugins/buttons/js/dataTables.buttons.min.js') }}"></script>
<script src="{{ asset('vendor/datatables-plugins/buttons/js/buttons.bootstrap4.min.js') }}"></script>
<script src="{{ asset('vendor/datatables-plugins/jszip/jszip.min.js') }}"></script>
<script src="{{ asset('vendor/datatables-plugins/pdfmake/pdfmake.min.js') }}"></script>
<script src="{{ asset('vendor/datatables-plugins/pdfmake/vfs_fonts.js') }}"></script>
<script src="{{ asset('vendor/datatables-plugins/buttons/js/buttons.html5.min.js') }}"></script>
<script src="{{ asset('vendor/datatables-plugins/buttons/js/buttons.print.min.js') }}"></script>
<script src="{{ asset('vendor/datatables-plugins/buttons/js/buttons.colVis.min.js') }}"></script>
<script>
    $(function () {
      $("#example11").DataTable({
        "responsive": true, "lengthChange": false, "autoWidth": false,
        "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
      }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
      $('#example2').DataTable({
        "paging": true,
        "lengthChange": false,
        "searching": false,
        "ordering": true,
        "info": true,
        "autoWidth": false,
        "responsive": true,
      });
    });
		$(document).ready(function() {
    $('#example1').DataTable( {
        "ordering": false,
		"responsive": true,
        initComplete: function () {
            this.api().columns([2,3,4]).every( function (d) {//THis is used for specific columnvalue="'+d+'"
                var column = this;
                var theadname = $('#example1 th').eq([d]).text();
                var select = $('<select class="form-control col-md-3 mr-3 mb-3"><option value="">Semua '+theadname+'</select>')
                    .appendTo( '#filtertable' )
                    .on( 'change', function () {
                        var val = $.fn.dataTable.util.escapeRegex(
                            $(this).val()
                        );

                        column
                            .search( val ? '^'+val+'$' : '', true, false )
                            .draw();
                    } );
                column.data().unique().sort().each( function ( d, j ) {
                    var val = $('<div/>').html(d).text();
                    select.append( '<option value="'+val+'">'+val+'</option>' )
                } );
            } );
        },
		"buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
    } ).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
} );
  </script>
@stop
