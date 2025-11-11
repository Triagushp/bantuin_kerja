<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role; // add this or appropriately namespaced to your domain
use App\Models\Data_alamat;
use App\Models\Data_diri;
use App\Models\Data_ortu;
use App\Models\Data_pembayaran;
use App\Models\Data_pengumuman;
use Illuminate\Support\Str;
use Validator;
use Illuminate\Support\Facades\Hash;

class RegistrasiController extends Controller
{
    public function index()
    {
        return view('registrasi');
    }
    public function store(Request $request)
    {
        $request->validate([
            'tempat'    => 'required|string|max:100',
            'tanggal'   => 'required|date',
            'telp'      => 'required|string|max:14',
            'ktp'        => 'required|string|max:16|unique:data_diri',
            'agama'     => 'required|string|max:10',
            'jenis'     => 'required|string|max:2',
            'lulusan'     => 'required|string|max:2',
            'asal_sekolah' => 'required|string|max:100',
            'alamat'    => 'required|string|max:100',
            'no_rumah'  => 'required|string|max:3',
            'rw'        => 'required|string|max:3',
            'rt'        => 'required|string|max:3',
            'dusun'     => 'required|string|max:20',
            'desa'      => 'required|string|max:20',
            'kec'       => 'required|string|max:20',
            'city'       => 'required|string|max:20',
            'province'  => 'required|string|max:50',
			'foto' => 'required|image|mimes:jpeg,png,jpg|max:1024',
            'cv' => 'required|image|mimes:pdf|max:2048',
        ],[
          'tempat.required'   => 'Form Tempat Kosong',
          'tanggal.required'  => 'Form Tanggal Kosong',
          'telp.required'     => 'Form Telp Kosong',
          'ktp.required'       => 'Form KTP Kosong',
          'agama.required'    => 'Form Agama Kosong',
          'jenis'             => 'Form Jenis Kosong',
          'lulusan'              => 'Form Tingkat Lulusan Kosong',
          'asal_sekolah'      => 'Form Asal Sekolah Kosong',
          'alamat.required' => 'Form Alamat',
          'no_rumah.required' => 'Form No Rumah',
          'rw.required' => 'Form RW',
          'rt.required' => 'Form RT',
          'dusun.required' => 'Form Dusun',
          'desa.required' => 'Form Desa',
          'kec.required' => 'Form Kecamatan',
          'city.required' => 'Form Kabupaten',
          'province.required' => 'Form Provinsi',
          'keahlian.required' => 'Form Keahlian',
          'foto.required' => 'Form Upload Foto Kosong',
          'cv.required' => 'Form Upload CV Kosong',
        ]
      );
      // alamat
      $kode_transaksi= Auth::user()->kode_transaksi;
      $alamat = Data_alamat::create([
          'alamat' => $request['alamat'],
          'no_rumah' => $request['no_rumah'],
          'rt' => $request['rt'],
          'rw' => $request['rw'],
          'dusun' => $request['dusun'],
          'desa' => $request['desa'],
          'kec' => $request['kec'],
          'kab' => $request['city'],
          'provinsi' => $request['province'],
          'kode_transaksi' =>  $kode_transaksi,
      ]);
      // data diri
      $image = $request->file('foto');
      $image->storeAs('public/vendor/adminlte/data_foto/bukti_registrasi', $image->hashName());
      $image->storeAs('public/bukti_registrasi', $image->hashName());
      $image1 = $request->file('cv');
      $image1->storeAs('public/vendor/adminlte/data_foto/bukti_registrasi', $image1->hashName());
      $image1->storeAs('public/bukti_registrasi', $image1->hashName());
      $kode_transaksi= Auth::user()->kode_transaksi;
      $name= Auth::user()->name;
      $email= Auth::user()->email;
      $diri = Data_diri::create([
          'nama' => $name,
          'email' => $email,
          'kode_transaksi' =>  $kode_transaksi,
          'tempat_lahir' =>  $request['tempat'],
          'tgl_lahir' =>  $request['tanggal'],
          'telp' =>  $request['telp'],
          'ktp' =>  $request['ktp'],
          'agama' =>  $request['agama'],
          'jenis' =>  $request['jenis'],
          'sekolah' =>  $request['asal_sekolah'],
          'jurusan' =>  $request['lulusan'],
          'foto_diri' =>  $image->hashName(),
          'foto_ktp' =>  $image1->hashName(),
      ]);
      $diri->save();
        if(true){
            //redirect dengan pesan sukses
            return redirect()->back()->with(['success' => 'Data Berhasil Disimpan!']);
        }else{
            //redirect dengan pesan error
            return redirect()->back()->with(['error' => 'Data Gagal Disimpan!']);
            // return redirect()->route('/registrasi')->with(['error' => 'Data Gagal Disimpan!']);
        }
    }
}
