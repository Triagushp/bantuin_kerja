<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use App\Models\Data_diri;
use App\Models\Perusahaan;
use App\Models\Lowongan;
use App\Models\Data_alamat;
use App\Models\Pengumuman;
use App\Models\User;
use App\Models\Sekolah;
use Laravolt\Indonesia\Models\Province;
use Laravolt\Indonesia\Models\City;
use Laravolt\Indonesia\Models\District;
use Laravolt\Indonesia\Models\Village;
use Validator;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    public function index()
    {
        if (request()->user()->hasRole('user')) {
            return view('user.index');
        } else {
            return redirect('/');
        }
    }
    public function store(Request $request)
    {
        $cities = City::where('province_code', $request->get('id'))->pluck('name', 'code');
        return response()->json($cities);
    }
    public function kec(Request $request)
    {
        $kecamatan = District::where('city_code', $request->get('id'))->pluck('name', 'code');
        return response()->json($kecamatan);
    }
    public function desa(Request $request)
    {
        $desa = Village::where('district_code', $request->get('id'))->pluck('name', 'id');
        return response()->json($desa);
    }

    public function daftar()
    {
        $provinces = Province::pluck('name', 'code');
        $kode_transaksi = Auth::user()->kode_transaksi;
        $email = Auth::user()->email;
        $telp = Auth::user()->telp;
        $pegawai = User::WHERE('users.kode_transaksi', '=', $kode_transaksi)->first();
        $data_diri = Data_diri::where('data_diri.kode_transaksi', '=', $kode_transaksi)->first(); //ini sebelumnya pakai email
        if (request()->user()->hasRole('user')) {
            return view('user.pendaftar', ['pegawai' => $pegawai], [
                'provinces' => $provinces,
                'data_diri' => $data_diri,
                'telp' => $telp,
            ]);
        } else {
            return redirect('/');
        }
    }

    public function edit_pendaftar($kode_transaksi)
    {
        $provinces = Province::pluck('name', 'code');
        $pegawai = Data_diri::where('data_diri.kode_transaksi', '=', $kode_transaksi)->first();
        $pegawai1 = Data_diri::join('data_alamat', 'data_diri.kode_transaksi', '=', 'data_alamat.kode_transaksi')
            ->join('indonesia_provinces', 'data_alamat.provinsi', '=', 'indonesia_provinces.code')
            ->join('indonesia_cities', 'indonesia_provinces.code', '=', 'indonesia_cities.province_code')
            ->join('indonesia_districts', 'indonesia_cities.code', '=', 'indonesia_districts.city_code')
            ->join('indonesia_villages', 'indonesia_districts.code', '=', 'indonesia_villages.district_code')
            ->where('data_diri.kode_transaksi', '=', $kode_transaksi)->first();

        if (request()->user()->hasRole('user')) {
            $kab  = City::where('province_code', $pegawai1->provinsi)->get();
            $desa = Village::where('district_code', $pegawai1->kec)->get();
            $kec  = District::where('city_code', $pegawai1->kab)->get();
            return view('user.edit_pendaftar', ['pegawai' => $pegawai], ['pegawai1' => $pegawai1, 'provinces' => $provinces, 'desa' => $desa, 'kec' => $kec, 'kab' => $kab]);
        } else {
            return redirect('/');
        }
    }

    public function update_pendaftar(Request $request)
    {
        if (request()->user()->hasRole('user')) {
            $kode_transaksi = Auth::user()->kode_transaksi;
            $pegawai = Data_diri::where('data_diri.kode_transaksi', '=', $kode_transaksi)->first();
            $al = Data_alamat::where('data_alamat.kode_transaksi', '=', $kode_transaksi)->first();
            $request->validate(
                [
                    'foto'             => 'image|mimes:jpeg,png,jpg|max:2024',
                    'foto_ktp'         => 'image|mimes:jpeg,png,jpg|max:2024',
                    'cv'             => 'mimes:pdf,doc,docx|max:2048',
                    'resume'        => 'required|string|max:5000',
                    'kartu_kuning'     => 'image|mimes:jpeg,png,jpg|max:2024',
                    'bukti_vaksin'     => 'image|mimes:jpeg,png,jpg|max:2024',
                    'skck'             => 'image|mimes:jpeg,png,jpg|max:2024',
                ]
            );
            if ($request->foto) {
                $foto = $request->file('foto');
                $formatfile = $foto->getClientOriginalExtension();
                $namafoto = $foto->getBasename();
                $link_file = $namafoto . '.' . $formatfile;
                $image = $request->file('foto');
                $image->storeAs('public/foto_diri', $image->hashName());
                $foto = $image->hashName();
            } else {
                $foto = $pegawai->foto_diri;
            }

            if ($request->foto_ktp) {
                $foto_ktp = $request->file('foto_ktp');
                $formatfile = $foto_ktp->getClientOriginalExtension();
                $namafoto = $foto_ktp->getBasename();
                $link_file = $namafoto . '.' . $formatfile;
                $image = $request->file('foto_ktp');
                $image->storeAs('public/foto_ktp', $image->hashName());
                $foto_ktp = $image->hashName();
            } else {
                $foto_ktp = $pegawai->foto_ktp;
            }

            if ($request->cv) {
                $dok = $request->file('cv');
                $formatfile = $dok->getClientOriginalExtension();
                $namafoto = $dok->getBasename();
                $link_file = $namafoto . '.' . $formatfile;
                $image = $request->file('cv');
                $image->storeAs('public/cv', $image->hashName());
                $cv = $image->hashName();
            } else {
                $cv = $pegawai->cv;
            }

            //barukartu
            if ($request->kartu_kuning) {
                $kartu_kuning = $request->file('kartu_kuning');
                $formatfile = $kartu_kuning->getClientOriginalExtension();
                $namafoto = $kartu_kuning->getBasename();
                $link_file = $namafoto . '.' . $formatfile;
                $image = $request->file('kartu_kuning');
                $image->storeAs('public/kartu_kuning', $image->hashName());
                $kartu_kuning = $image->hashName();
            } else {
                $kartu_kuning = $pegawai->kartu_kuning;
            }

            if ($request->bukti_vaksin) {
                $bukti_vaksin = $request->file('bukti_vaksin');
                $formatfile = $bukti_vaksin->getClientOriginalExtension();
                $namafoto = $bukti_vaksin->getBasename();
                $link_file = $namafoto . '.' . $formatfile;
                $image = $request->file('bukti_vaksin');
                $image->storeAs('public/bukti_vaksin', $image->hashName());
                $bukti_vaksin = $image->hashName();
            } else {
                $bukti_vaksin = $pegawai->bukti_vaksin;
            }

            if ($request->skck) {
                $skck = $request->file('skck');
                $formatfile = $skck->getClientOriginalExtension();
                $namafoto = $skck->getBasename();
                $link_file = $namafoto . '.' . $formatfile;
                $image = $request->file('skck');
                $image->storeAs('public/skck', $image->hashName());
                $skck = $image->hashName();
            } else {
                $skck = $pegawai->skck;
            }
            //akhirkartu

            $name = Auth::user()->name;
            $email = Auth::user()->email;
            $data = Data_diri::where('kode_transaksi', $kode_transaksi)->update([
                'nama' => $name,
                'email' => $email,
                // 'kode_transaksi' =>  $kode_transaksi,
                'tempat_lahir' =>  $request['tempat'],
                'tgl_lahir' =>  $request['tanggal'],
                'telp' =>  $request['telp'],
                //'ktp' =>  $request['ktp'],
                'agama' =>  $request['agama'],
                'jenis' =>  $request['jenis'],
                'sekolah' =>  $request['asal_sekolah'],
                'jurusan' =>  $request['lulusan'],
                'foto_diri' =>  $foto,
                'foto_ktp' =>  $foto_ktp,
                'cv' =>  $cv,
                'resume' => $request['resume'],
                'kartu_kuning' =>  $kartu_kuning,
                'bukti_vaksin' =>  $bukti_vaksin,
                'skck'         => $skck
                //'kartu_kuning'=>''
            ]);
            if ($request['dusun'] == '') {
                $dusun = $al->dusun;
            } else {
                $dusun = $request['dusun'];
            }
            if ($request['desa'] == '') {
                $desa = $al->desa;
            } else {
                $desa = $request['desa'];
            }
            if ($request['kec'] == '') {
                $kec = $al->kec;
            } else {
                $kec = $request['kec'];
            }
            if ($request['city'] == '') {
                $kab = $al->kab;
            } else {
                $kab = $request['city'];
            }
            $alamat = Data_alamat::where('kode_transaksi', $kode_transaksi)->update([
                'alamat' => $request['alamat'],
                'no_rumah' => $request['no_rumah'],
                'rt' => $request['rt'],
                'rw' => $request['rw'],
                'dusun' => $dusun,
                'desa' => $desa,
                'kec' => $kec,
                'kab' => $kab,
                'provinsi' => $request['province'],
                'kode_transaksi' =>  $kode_transaksi,
            ]);
            if ($alamat) {
                return redirect('user/pendaftar')->with(['success' => 'Berhasil Update Data Diri!']);
            } else {
                return redirect('user/pendaftar')->with(['error' => 'Gagal Update Data Diri!']);
            }
        }
    }

    public function detail_pendaftar($kode_transaksi)
    {
        $pegawai = Data_diri::where('data_diri.kode_transaksi', '=', $kode_transaksi)->first();
        $pegawai1 = Data_diri::join('data_alamat', 'data_diri.kode_transaksi', '=', 'data_alamat.kode_transaksi')
            ->join('sekolahs', 'data_diri.jurusan', '=', 'sekolahs.id')
            ->join('indonesia_provinces', 'data_alamat.provinsi', '=', 'indonesia_provinces.code')
            ->join('indonesia_cities', 'indonesia_provinces.code', '=', 'indonesia_cities.province_code')
            ->join('indonesia_districts', 'indonesia_cities.code', '=', 'indonesia_districts.city_code')
            ->join('indonesia_villages', 'indonesia_districts.code', '=', 'indonesia_villages.district_code')
            ->where('data_diri.kode_transaksi', '=', $kode_transaksi)->first();


        if (request()->user()->hasRole('user')) {
            if ($pegawai) {
                $desa = Village::where('id', $pegawai1->desa)->first();
                $kec  = District::where('code', $pegawai1->kec)->first();
                $kab  = City::where('code', $pegawai1->kab)->first();
                $pro  = Province::where('code', $pegawai1->provinsi)->first();
                return view('user.detail_pendaftar', ['pegawai' => $pegawai], ['pegawai1' => $pegawai1, 'desa' => $desa, 'kec' => $kec, 'kab' => $kab, 'pro' => $pro]);
            } else {
                return view('user.detail_pendaftar', ['pegawai' => $pegawai], ['pegawai1' => $pegawai1]);
            }
        } else {
            return redirect('/');
        }
    }

    //detail_pendaftar
    public function perusahaan()
    {
        if (request()->user()->hasRole('user')) {
            $email = Auth::user()->email;
            $data_diri = Data_diri::where('data_diri.email', '=', $email)->first();
            $perusahaan = Perusahaan::get();
            return view('user.perusahaan', ['data_diri' => $data_diri, 'perusahaan' => $perusahaan]);
        } else {
            return redirect('/');
        }
    }

    public function kartukuning()
    {
        if (request()->user()->hasRole('user')) {
            return view('user.kartu');
        } else {
            return redirect('/');
        }
    }

    public function savekartu(Request $request)
    {
        if (request()->user()->hasRole('user')) {
            $kode_transaksi    = Auth::user()->kode_transaksi;
            $pegawai = Data_diri::where('data_diri.kode_transaksi', '=', $kode_transaksi)->first();
            // $datah			= $request->all();
            $request->validate([
                'kartu_kuning'         => 'image|mimes:jpeg,png,jpg|max:2024',
                'bukti_vaksin'     => 'image|mimes:jpeg,png,jpg|max:2024',
                'skck'             => 'image|mimes:jpeg,png,jpg|max:2024',
            ]);
            if ($request->kartu_kuning) {
                $kartu_kuning = $request->file('kartu_kuning');
                $formatfile = $kartu_kuning->getClientOriginalExtension();
                $namafoto = $kartu_kuning->getBasename();
                $link_file = $namafoto . '.' . $formatfile;
                $image = $request->file('kartu_kuning');
                $image->storeAs('public/kartu_kuning', $image->hashName());
                $kartu_kuning = $image->hashName();
            } else {
                $kartu_kuning = $pegawai->kartu_kuning;
            }

            if ($request->bukti_vaksin) {
                $bukti_vaksin = $request->file('bukti_vaksin');
                $formatfile = $bukti_vaksin->getClientOriginalExtension();
                $namafoto = $bukti_vaksin->getBasename();
                $link_file = $namafoto . '.' . $formatfile;
                $image = $request->file('bukti_vaksin');
                $image->storeAs('public/bukti_vaksin', $image->hashName());
                $bukti_vaksin = $image->hashName();
            } else {
                $bukti_vaksin = $pegawai->bukti_vaksin;
            }

            if ($request->skck) {
                $skck = $request->file('skck');
                $formatfile = $skck->getClientOriginalExtension();
                $namafoto = $skck->getBasename();
                $link_file = $namafoto . '.' . $formatfile;
                $image = $request->file('skck');
                $image->storeAs('public/skck', $image->hashName());
                $skck = $image->hashName();
            } else {
                $skck = $pegawai->skck;
            }

            $alamat = Data_diri::where('kode_transaksi', $kode_transaksi)->update([
                'kartu_kuning' =>  $kartu_kuning,
                'bukti_vaksin' =>  $bukti_vaksin,
                'skck'         => $skck
            ]);
            if ($alamat) {
                return redirect('user/lowongan')->with(['success' => 'Berhasil Upload Kartu Kuning!']);
            } else {
                return redirect('user/lowongan')->with(['error' => 'Gagal Upload Kartu Kuning!']);
            }
        }
    }

    // 	$validator = Validator($datah,$rules);
    // 	if($validator->fails()){
    // 		return redirect()->back()->with(['error' => 'Kartu terlalu besar kapasitasnya,maksimal 2 mb!']);
    // 	}else{
    // 		$foto = $request->file('kartu');
    // 		$formatfile = $foto->getClientOriginalExtension();
    // 		$namafoto = $foto->getBasename();
    // 		$link_file = $namafoto.'.'.$formatfile;
    // 		$image = $request->file('kartu');
    // 		// $image->storeAs('public/bukti_registrasi', $image->hashName());
    // 		$image->storeAs('public/kartu_kuning', $image->hashName());
    // 		$foto = $image->hashName();
    // 		$alamat = Data_diri::where('kode_transaksi',$kode_transaksi)->update([
    // 				'kartu_kuning' =>  $foto,
    // 		]);
    // 		if ($alamat) {
    // 			return redirect('user/lowongan')->with(['success' => 'Berhasil Upload Kartu Kuning!']);
    // 		} else {
    // 			return redirect('user/lowongan')->with(['error' => 'Gagal Upload Kartu Kuning!']);
    // 		}
    // 	}
    // }else {
    //     return redirect('/');
    // }


    public function detail_perusahaan($kode_transaksi)
    {
        $pegawai = Perusahaan::where('perusahaans.alamat', '=', $kode_transaksi)->first();
        $pegawai1 = Perusahaan::join('data_alamat', 'perusahaans.alamat', '=', 'data_alamat.kode_transaksi')
            ->join('indonesia_provinces', 'data_alamat.provinsi', '=', 'indonesia_provinces.code')
            ->join('indonesia_cities', 'indonesia_provinces.code', '=', 'indonesia_cities.province_code')
            ->join('indonesia_districts', 'indonesia_cities.code', '=', 'indonesia_districts.city_code')
            ->join('indonesia_villages', 'indonesia_districts.code', '=', 'indonesia_villages.district_code')
            ->where('perusahaans.alamat', '=', $kode_transaksi)->first();
        if (request()->user()->hasRole('user')) {
            if ($pegawai1) {
                // dd($pegawai1);
                if ($pegawai) {
                    $desa = Village::where('id', $pegawai1->desa)->first();
                    $kec  = District::where('code', $pegawai1->kec)->first();
                    $kab  = City::where('code', $pegawai1->kab)->first();
                    $pro  = Province::where('code', $pegawai1->provinsi)->first();
                    return view('user.detail_perusahaan', ['pegawai' => $pegawai], ['pegawai1' => $pegawai1, 'desa' => $desa, 'kec' => $kec, 'kab' => $kab, 'pro' => $pro]);
                } else {
                    return view('user.detail_perusahaan', ['pegawai' => $pegawai], ['pegawai1' => $pegawai1]);
                }
            }
        } else {
            return redirect('/');
        }
    }

    public function lowongan()
    {
        if (request()->user()->hasRole('user')) {
            $email = Auth::user()->email;
            $kode_transaksi = Auth::user()->kode_transaksi;
            $data_diri = Data_diri::where('data_diri.kode_transaksi', '=', $kode_transaksi)->first();
            if (!empty($data_diri)) {
                $lowongan = Lowongan::join('perusahaans', 'lowongans.id_perusahaan', '=', 'perusahaans.id')
                    ->select('perusahaans.*', 'lowongans.*', 'lowongans.id as wus', 'perusahaans.nama as nm_ps', 'lowongans.nama as nm_lw')
                    ->where('lowongans.status', '=', '1')
                    ->get();
                $peserta = Pengumuman::where('pengumumen.id_peserta', '=', $data_diri->id)->get();
                return view('user.lowongan', ['data_diri' => $data_diri, 'lowongan' => $lowongan, 'peserta' => $peserta]);
            } else {
                return view('user.lowongan', ['data_diri' => $data_diri]);
            }
        } else {
            return redirect('/');
        }
    }

    public function user()
    {
        if (request()->user()->hasRole('user')) {
            $id_user = Auth::user()->id;
            return view('user.profil', ['id_user' => $id_user]);
        } else {
            return redirect('/');
        }
    }

    public function detail_lowongan($kode)
    {
        $lowo             = Lowongan::where('lowongans.kode', '=', $kode)->first();
        $id_perusahaan     = $lowo->id_perusahaan;
        $sekolah         = Sekolah::get();
        if (request()->user()->hasRole('user')) {
            $pegawai  = Perusahaan::where('perusahaans.id', '=', $id_perusahaan)->first();
            $pegawai1 = Perusahaan::join('data_alamat', 'perusahaans.alamat', '=', 'data_alamat.kode_transaksi')
                ->join('indonesia_provinces', 'data_alamat.provinsi', '=', 'indonesia_provinces.code')
                ->join('indonesia_cities', 'indonesia_provinces.code', '=', 'indonesia_cities.province_code')
                ->join('indonesia_districts', 'indonesia_cities.code', '=', 'indonesia_districts.city_code')
                ->join('indonesia_villages', 'indonesia_districts.code', '=', 'indonesia_villages.district_code')
                ->where('perusahaans.id', '=', $id_perusahaan)->first();

            if ($lowo) {
                $kode_transaksi    = Auth::user()->kode_transaksi;
                $id_user        = Data_diri::where('data_diri.kode_transaksi', '=', $kode_transaksi)->first()->id;
                $cek             = Pengumuman::where('pengumumen.id_peserta', '=', $id_user)
                    ->where('pengumumen.id_lowongan', '=', $lowo->id)->count();
                if ($cek > 0) {
                    $apply = "1";
                } else {
                    $apply = "0";
                }
                $desa = Village::where('id', $pegawai1->desa)->first();
                $kec  = District::where('code', $pegawai1->kec)->first();
                $kab  = City::where('code', $pegawai1->kab)->first();
                $pro  = Province::where('code', $pegawai1->provinsi)->first();
                return view('user.detail_lowongan', ['pegawai' => $pegawai], ['pegawai1' => $pegawai1, 'desa' => $desa, 'kec' => $kec, 'kab' => $kab, 'pro' => $pro, 'lowo' => $lowo, 'sekolah' => $sekolah, 'cek' => $apply]);
            } else {
                return view('user.detail_lowongan', ['pegawai' => $pegawai], ['pegawai1' => $pegawai1, 'lowo' => $lowo, 'sekolah' => $sekolah]);
            }
        } else {
            return redirect('/');
        }
    }

    public function apply($kode)
    {
        $kode_transaksi    = Auth::user()->kode_transaksi;
        $lowongan         = Lowongan::where('lowongans.kode', '=', $kode)->first();
        $id_lowongan     = $lowongan->id;
        $id_user        = Data_diri::where('data_diri.kode_transaksi', '=', $kode_transaksi)->first()->id;
        $data             = Pengumuman::create([
            'id_peserta'     => $id_user,
            'tahap'         => 'Pendaftaran',
            'status'         => '1',
            'created_at'     => date('Y-m-d h:i:s'),
            'updated_at'     => date('Y-m-d h:i:s'),
            'id_lowongan'     => $id_lowongan
        ]);
        $data->save();
        if (true) {
            //redirect dengan pesan sukses
            return redirect()->back()->with(['success' => 'Selamat Anda Berhasil Mengajukan Lamaran!']);
        } else {
            //redirect dengan pesan error
            return redirect()->back()->with(['error' => 'Anda Gagal Mengajukan Lamaran!']);
            // return redirect()->route('/registrasi')->with(['error' => 'Data Gagal Disimpan!']);
        }
    }

    public function update_password(Request $request)
    {
        if (request()->user()->hasRole('user')) {
            $request->user()->update([
                'password' => Hash::make($request->psw_baru)
            ]);
            if (true) {
                //redirect dengan pesan sukses
                return redirect()->back()->with(['success' => 'Berhasil ganti password, silahkan logout, lalu login kembali!']);
            } else {
                //redirect dengan pesan error
                return redirect()->back()->with(['error' => 'Gagal ganti password!']);
                // return redirect()->route('/registrasi')->with(['error' => 'Data Gagal Disimpan!']);
            }
        } else {
            return redirect('/');
        }
    }

    public function pendaftaran(Request $request)
    {
        $request->validate(
            [
                'tempat'    => 'required|string|max:100',
                'tanggal'   => 'required|date',
                'telp'      => 'required|string|max:14',
                'ktp'       => 'required|string|max:16|unique:data_diri',
                'agama'     => 'required|string|max:10',
                'jenis'     => 'required|string|max:2',
                'lulusan'   => 'required|string|max:2',
                'asal_sekolah' => 'required|string|max:100',
                'alamat'    => 'required|string|max:253',
                'no_rumah'  => 'required|string|max:3',
                'rw'        => 'required|string|max:3',
                'rt'        => 'required|string|max:3',
                'dusun'     => 'required|string|max:20',
                'desa'      => 'required|string|max:20',
                'kec'       => 'required|string|max:20',
                'city'      => 'required|string|max:20',
                'province'  => 'required|string|max:50',
                'foto'      => 'required|image|mimes:jpeg,png,jpg|max:2024',
                'foto_ktp'  => 'required|image|mimes:jpeg,png,jpg|max:2024',
                'cv'        => 'required|mimes:pdf,doc,docx|max:2048',
                'resume'        => 'required|string|max:255',
            ],
            [
                'tempat.required'   => 'Form Tempat Lahir Kosong',
                'tanggal.required'  => 'Form Tanggal Lahir Kosong',
                'telp.required'     => 'Form Telp Kosong',
                'ktp.required'      => 'Form KTP Kosong',
                'agama.required'    => 'Form Agama Kosong',
                'jenis'             => 'Form Jenis Kosong',
                'lulusan'           => 'Form Tingkat Lulusan Kosong',
                'asal_sekolah'      => 'Form Asal Sekolah Kosong',
                'alamat.required'   => 'Form Alamat',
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
                'foto_ktp.required' => 'Form Upload KTP Kosong',
                'cv.required' => 'Form Upload CV Kosong',
                'resume.required' => 'Form Upload Resume Kosong',
            ]
        );
        // data diri
        $image = $request->file('foto');
        $image->storeAs('public/foto_diri', $image->hashName());
        $image1 = $request->file('cv');
        $image1->storeAs('public/cv', $image1->hashName());
        $image2 = $request->file('foto_ktp');
        $image2->storeAs('public/foto_ktp', $image2->hashName());
        $kode_transaksi = Auth::user()->kode_transaksi;
        $name = Auth::user()->name;
        $email = Auth::user()->email;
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
            'foto_ktp' =>  $image2->hashName(),
            'cv' =>  $image1->hashName(),
            'kartu_kuning' => '',
            'resume' =>  $request['resume'],
        ]);
        $diri->save();
        // alamat
        $kode_transaksi = Auth::user()->kode_transaksi;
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
        $alamat->save();
        if (true) {
            return redirect('user/pendaftar')->with(['success' => 'Berhasil Melengkapi Data!']);
        } else {
            return redirect('user/pendaftar')->with(['error' => 'Gagal Melengkapi Data!']);
        }
    }
}
