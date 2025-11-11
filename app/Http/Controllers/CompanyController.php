<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\Data_diri;
use App\Models\Data_alamat;
use App\Models\Perusahaan;
use App\Models\Pengumuman;
use App\Models\Lowongan;
use App\Models\User;
use App\Models\Sekolah;
use Laravolt\Indonesia\Models\Province;
use Laravolt\Indonesia\Models\City;
use Laravolt\Indonesia\Models\District;
use Laravolt\Indonesia\Models\Village;
use Validator;
use Illuminate\Support\Facades\Storage;

class CompanyController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    public function index()
    {
		$kode_transaksi = Auth::user()->email;
		$pegawai 		= Perusahaan::where('perusahaans.email','=',$kode_transaksi)->first(); 
        if (request()->user()->hasRole('perusahaan')) {
			if($pegawai){
				$jumlah		= Lowongan::join('pengumumen', 'lowongans.id', '=', 'pengumumen.id_lowongan')
				->select(Lowongan::raw("count(*) as jumlah"))
				->where('lowongans.id_perusahaan','=',$pegawai->id)
				->where('lowongans.status','=','1')
				->groupBy('lowongans.id_perusahaan')
				->get();
				return view('company.index',['jumlah'=>$jumlah]);
			}else{
				return view('company.index');
			}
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
		$kode_transaksi = Auth::user()->kode_transaksi;
		$cek 			= Perusahaan::where('perusahaans.alamat','=',$kode_transaksi)->first(); 
		$sekolah 		= Sekolah::get();
		$email 			= Auth::user()->email;
        if (request()->user()->hasRole('perusahaan')) {
			if($cek){
				$pegawai = Lowongan::join('perusahaans','lowongans.id_perusahaan','=','perusahaans.id')
        		->join('pengumumen','pengumumen.id_lowongan','=','lowongans.id')
        		->join('data_diri','data_diri.id','=','pengumumen.id_peserta')
				->select('data_diri.*','lowongans.nama as nama_lowongan','pengumumen.status as sp','lowongans.kode as idl','pengumumen.id as idp')
        		->where('perusahaans.id','=',$cek->id)
				->where('lowongans.status','=','1')->get();
				return view('company.pendaftar', ['pegawai' => $pegawai,'email'=>$email,'sekolah'=>$sekolah]);
			}else{
				//$pegawai = Data_diri::get();
				return redirect('perusahaan');
			}
            
        } else {
            return redirect('/');
        }

    }
	
    public function detail_pendaftar($kode_transaksi)
    {
        $pegawai = Data_diri::where('data_diri.kode_transaksi','=',$kode_transaksi)->first(); 
        $pegawai1 = Data_diri::join('data_alamat','data_diri.kode_transaksi','=','data_alamat.kode_transaksi')
        ->join('sekolahs','data_diri.jurusan','=','sekolahs.id')
        ->join('indonesia_provinces','data_alamat.provinsi','=','indonesia_provinces.code')
        ->join('indonesia_cities','indonesia_provinces.code','=','indonesia_cities.province_code')
        ->join('indonesia_districts','indonesia_cities.code','=','indonesia_districts.city_code')
        ->join('indonesia_villages','indonesia_districts.code','=','indonesia_villages.district_code')
        ->where('data_diri.kode_transaksi','=',$kode_transaksi)->first(); 

               
		if (request()->user()->hasRole('perusahaan')) {
			if($pegawai){
				$desa = Village::where('id', $pegawai1->desa)->first(); 
				$kec  = District::where('code', $pegawai1->kec)->first(); 
				$kab  = City::where('code', $pegawai1->kab)->first(); 
				$pro  = Province::where('code', $pegawai1->provinsi)->first(); 
				return view('company.detail', ['pegawai' => $pegawai] ,['pegawai1' => $pegawai1,'desa' => $desa,'kec'=>$kec,'kab'=>$kab,'pro'=>$pro]);
			}else{
				return view('company.detail', ['pegawai' => $pegawai] ,['pegawai1' => $pegawai1]);
			}

        } else {
            return redirect('/');
        }
    }   
	
	public function ubah_pendaftar($kode){
		$idp 			= substr($kode,8);
		$kode_lowongan	= substr($kode,0,8);
		if (request()->user()->hasRole('perusahaan')) {
			$sekolah 	= Sekolah::get();
			$status		= Pengumuman::where('pengumumen.id','=',$idp)->first(); 
			$lowongan 	= Lowongan::where('lowongans.kode','=',$kode_lowongan)->first(); 
			$data_diri	= Data_diri::where('data_diri.id','=',$status->id_peserta)->first();
			return view('company.ubah_status', ['sp' => $status,'lowongan' => $lowongan,'pegawai'=> $data_diri,'sekolah'=>$sekolah]);
		}else{
			return redirect('/');
		}
	}
	
	public function updatestatus(Request $request){
		$data = Pengumuman::where('id',$request['id_pengumuman'])->update([
			'status' => $request['status']
		]);
		if ($data) {
				return redirect()->back()->with(['success' => 'Berhasil Update Status Pelamar!']);
		} else {
				return redirect('perusahaan');
		}
	}
	
	public function alamat(Request $request){
			$datah			= $request->all();
			$rules			= [
                    'logo' 	=> 'image|mimes:jpeg,png,jpg|max:1024',
					'video' => 'mimes:mp4|max:100240',
			];
			$validator = Validator($datah,$rules);
			if($validator->fails()){
				return redirect()->back()->with(['error' => 'Logo atau Video terlalu besar!']);
			}else{
			$image = $request->file('logo');
			$image->storeAs('public/logo', $image->hashName());
			
			//video
			if($request->video){
					$video 		= $request->file('video');
					$formatfiles= $video->getClientOriginalExtension();
					$namavideo 	= $video->getBasename();
					$link_files = $namavideo.'.'.$formatfiles;
					$videos		= $request->file('video');
					$videos->storeAs('public/video', $videos->hashName());
					$video 		= $videos->hashName();
			}else{
					$video = '';
			}
			
			$kode_transaksi= Auth::user()->kode_transaksi;
			$data_perusahaan = Perusahaan::create([
				'nama' 		=> $request['nama_pt'],
				'jenis' 	=> $request['jenis_pt'],
				'bidang' 	=> $request['bidang'],
				'alamat' 	=> $kode_transaksi,
				'email' 	=> $request['email'],
				'telp' 		=> $request['telp'],
				'logo'		=> $image->hashName(),
				'video'		=> $video
			]);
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
			if ($data_perusahaan && $alamat) {
				return redirect()->back()->with(['success' => 'Berhasil Mengisi Data  Perusahaan!']);
			} else {
				return redirect('company/perusahaan');
			}
		
		}
	}
	
    public function perusahaan()
    {
        $kode_transaksi = Auth::user()->kode_transaksi;
		$email = Auth::user()->email;
		$provinces 		= Province::pluck('name', 'code');
		$pegawai 		= Perusahaan::where('perusahaans.alamat','=',$kode_transaksi)->first(); 
        if (request()->user()->hasRole('perusahaan')) {
            return view('company.perusahaan',['pegawai'=>$pegawai,'provinces' => $provinces,'email'=>$email]);
        } else {
            return redirect('/');
        }
    }
    public function detail_perusahaan($kode_transaksi)
    {
		$pegawai = Perusahaan::where('perusahaans.alamat','=',$kode_transaksi)->first(); 
        $pegawai1 = Perusahaan::join('data_alamat','perusahaans.alamat','=','data_alamat.kode_transaksi')
        ->join('indonesia_provinces','data_alamat.provinsi','=','indonesia_provinces.code')
        ->join('indonesia_cities','indonesia_provinces.code','=','indonesia_cities.province_code')
        ->join('indonesia_districts','indonesia_cities.code','=','indonesia_districts.city_code')
        ->join('indonesia_villages','indonesia_districts.code','=','indonesia_villages.district_code')
        ->where('perusahaans.alamat','=',$kode_transaksi)->first(); 
        if (request()->user()->hasRole('perusahaan')) {
			if($pegawai){
				$desa = Village::where('id', $pegawai1->desa)->first(); 
				$kec  = District::where('code', $pegawai1->kec)->first(); 
				$kab  = City::where('code', $pegawai1->kab)->first(); 
				$pro  = Province::where('code', $pegawai1->provinsi)->first(); 
				return view('company.detail_perusahaan', ['pegawai' => $pegawai] ,['pegawai1' => $pegawai1,'desa' => $desa,'kec'=>$kec,'kab'=>$kab,'pro'=>$pro]);
			}else{
				return view('company.detail_perusahaan', ['pegawai' => $pegawai] ,['pegawai1' => $pegawai1]);
			}
        } else {
            return redirect('/');
        }
    }
	
	public function edit_pendaftar($kode_transaksi)
    {
		$provinces 	= Province::pluck('name', 'code');
        $pegawai 	= Perusahaan::where('perusahaans.alamat','=',$kode_transaksi)->first(); 
        $pegawai1 	= Perusahaan::join('data_alamat','perusahaans.alamat','=','data_alamat.kode_transaksi')
        ->join('indonesia_provinces','data_alamat.provinsi','=','indonesia_provinces.code')
        ->join('indonesia_cities','indonesia_provinces.code','=','indonesia_cities.province_code')
        ->join('indonesia_districts','indonesia_cities.code','=','indonesia_districts.city_code')
        ->join('indonesia_villages','indonesia_districts.code','=','indonesia_villages.district_code')
        ->where('perusahaans.alamat','=',$kode_transaksi)->first(); 
               
        if (request()->user()->hasRole('perusahaan')) {
			$kab  = City::where('province_code', $pegawai1->provinsi)->get();
			$desa = Village::where('district_code', $pegawai1->kec)->get(); 
			$kec  = District::where('city_code', $pegawai1->kab)->get(); 
            return view('company.edit_perusahaan', ['pegawai' => $pegawai] ,['pegawai1' => $pegawai1,'provinces' => $provinces,'desa' => $desa,'kec'=>$kec,'kab'=>$kab]);
        } else {
            return redirect('/');
        }
    }
	
	public function updateperusahaan(Request $request){
		if (request()->user()->hasRole('perusahaan')) {
			$kode_transaksi	= Auth::user()->kode_transaksi;
			$pegawai 		= Perusahaan::where('perusahaans.alamat','=',$kode_transaksi)->first();
			$datah			= $request->all();
			$rules			= [
                    'logo' 	=> 'image|mimes:jpeg,png,jpg|max:1024',
					'video' => 'mimes:mp4|max:10240',
			];
			$validator = Validator($datah,$rules);
			if($validator->fails()){
				return redirect()->back()->with(['error' => 'Logo atau Video terlalu besar!']);
			}else{
				if($request->logo){
					$foto = $request->file('logo');
					$formatfile = $foto->getClientOriginalExtension();
					$namafoto = $foto->getBasename();
					$link_file = $namafoto.'.'.$formatfile;
					$image = $request->file('logo');
					$image->storeAs('public/logo', $image->hashName());
					$foto = $image->hashName();
				}else{
					$foto = $pegawai->logo;
				}
				//echo $kode_transaksi.' '.$foto;
				
				if($request->video){
					$video 		= $request->file('video');
					$formatfiles= $video->getClientOriginalExtension();
					$namavideo 	= $video->getBasename();
					$link_files = $namavideo.'.'.$formatfiles;
					$videos		= $request->file('video');
					$videos->storeAs('public/video', $videos->hashName());
					$video 		= $videos->hashName();
				}else{
					$video = $pegawai->video;
				}

				$data = Perusahaan::where('alamat',$kode_transaksi)->update([
					'nama' 		=> $request['nama_pt'],
					'jenis' 	=> $request['jenis_pt'],
					'bidang' 	=> $request['bidang'],
					'alamat' 	=> $kode_transaksi,
					'email' 	=> $request['email'],
					'telp' 		=> $request['telp'],
					'logo'		=> $foto,
					'video'		=> $video
				]);

				$alamat = Data_alamat::where('kode_transaksi',$kode_transaksi)->update([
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
				if ($data) {
					return redirect()->back()->with(['success' => 'Berhasil Update Data  Perusahaan!']);
				} else {
					return redirect('perusahaan');
				}
			
			}

		}
	}
	
    public function lowongan()
    {
		$kode_transaksi = Auth::user()->kode_transaksi;
		$id 		= Perusahaan::where('perusahaans.alamat','=',$kode_transaksi)->first(); 
		
        if (request()->user()->hasRole('perusahaan')) {
			if(!empty($id)){
				$kode		= $id->id;
				$pegawai = Lowongan::join('perusahaans','lowongans.id_perusahaan','=','perusahaans.id')
					->select('perusahaans.*','lowongans.*','perusahaans.nama as nm_ps','lowongans.nama as nm_lw')
					->where('lowongans.id_perusahaan','=',$kode)
					->where('lowongans.status','=','1')
					->get();
				return view('company.lowongan',['pegawai'=>$pegawai,'data_diri'=>$id,'cek'=>'1']);
			}else{
				return view('company.lowongan',['cek'=>'0']);
			}
            
        } else {
            return redirect('/');
        }
    }
	
	public function detail_lowongan($kode){
		$pegawai = Pengumuman::join('users','users.id','=','pengumumen.id_peserta')->where('pengumumen.id_lowongan','=',$kode)->get(); 
		if (request()->user()->hasRole('perusahaan')) {
            return view('company.detail_lowongan',['pegawai'=>$pegawai]);
        } else {
            return redirect('/');
        }
	}
	
	public function hapus_lowongan($kode){
		$lowongan = Lowongan::where('kode',$kode)->update([
						'status'			=> '0',
						'updated_at'		=> date('Y-m-d H:i:s')
					]);
					$pesan = 'Berhasil Menghapus Lowongan!';
		
			if ($lowongan) {
				return redirect('company/lowongan')->with(['success' => $pesan]);
			} else {
				return redirect('company/lowongan')->with(['error' => 'Gagal menambahkan/mengedit data']);
			}
	}
	
	public function detail_pelamar($kode){
		$nama = Lowongan::where('lowongans.kode','=',$kode)->first();
		$sekolah= Sekolah::get();
		$data = Pengumuman::join('data_diri','pengumumen.id_peserta','=','data_diri.id')
			->select('data_diri.*','pengumumen.id as idp','pengumumen.status as sp')
			->where('pengumumen.id_lowongan','=',$nama->id)->get();
		if (request()->user()->hasRole('perusahaan')) {
			return view('company.detail_pelamar',['pelamar'=>$data,'nama'=>$nama,'sekolah'=>$sekolah]);
		}else{
			return redirect('/');
		}

	}
	
	public function det_lowongan($kode){
		$lowo 			= Lowongan::where('lowongans.kode','=',$kode)->first(); 
		$id_perusahaan 	= $lowo->id_perusahaan;
		$sekolah 		= Sekolah::get();
		if (request()->user()->hasRole('perusahaan')) {
			$pegawai  = Perusahaan::where('perusahaans.id','=',$id_perusahaan)->first(); 
        	$pegawai1 = Perusahaan::join('data_alamat','perusahaans.alamat','=','data_alamat.kode_transaksi')
				->join('indonesia_provinces','data_alamat.provinsi','=','indonesia_provinces.code')
				->join('indonesia_cities','indonesia_provinces.code','=','indonesia_cities.province_code')
				->join('indonesia_districts','indonesia_cities.code','=','indonesia_districts.city_code')
				->join('indonesia_villages','indonesia_districts.code','=','indonesia_villages.district_code')
				->where('perusahaans.id','=',$id_perusahaan)->first(); 
           if($lowo){
				$desa = Village::where('id', $pegawai1->desa)->first(); 
				$kec  = District::where('code', $pegawai1->kec)->first(); 
				$kab  = City::where('code', $pegawai1->kab)->first(); 
				$pro  = Province::where('code', $pegawai1->provinsi)->first(); 
				return view('company.det_lowongan', ['pegawai' => $pegawai] ,['pegawai1' => $pegawai1,'desa' => $desa,'kec'=>$kec,'kab'=>$kab,'pro'=>$pro,'lowo'=>$lowo,'sekolah'=>$sekolah]);
			}else{
				return view('company.det_lowongan', ['pegawai' => $pegawai] ,['pegawai1' => $pegawai1,'lowo'=>$lowo,'sekolah'=>$sekolah]);
			}
        } else {
            return redirect('/');
        }
	}
	
	public function add_lowongan(){
		if (request()->user()->hasRole('perusahaan')) {
			$sekolah = Sekolah::get();
            return view('company.addlowongan',['sekolah'=>$sekolah]);
        } else {
            return redirect('/');
        }
	}
	
	public function edit_lowongan($kode){
		if (request()->user()->hasRole('perusahaan')) {
			$cek 			= Lowongan::where('lowongans.kode','=',$kode)->first(); 
			$kode_transaksi = Auth::user()->kode_transaksi;
			$id 			= Perusahaan::where('perusahaans.alamat','=',$kode_transaksi)->first(); 
			if($cek->id_perusahaan==$id->id){
				$sekolah = Sekolah::get();
				return view('company.edit_lowongan',['sekolah'=>$sekolah,'cek'=>$cek]);
			}else{
				return redirect('company/lowongan')->with(['error' => 'Anda tidak berhak mengakses lowongan ini!']);
			}
        } else {
            return redirect('/');
        }
	}
	
	public function savelowongan(Request $request){
			$kode_transaksi = Auth::user()->kode_transaksi;
			$pegawai 		= Perusahaan::where('perusahaans.alamat','=',$kode_transaksi)->first(); 
			$kode 			= Str::random(8);
		if($request['status']=="1"){
			$lowongan = Lowongan::create([
					'id_perusahaan'		=> $pegawai->id,
					'nama' 				=> $request['nama_lw'],
					'jumlah' 			=> $request['jumlah'],
					'kode' 				=> $kode,
					'valid' 			=> date('Y-m-d', strtotime($request['valid'])),
					'tipe' 				=> $request['tipe'],
					'lulusan' 			=> $request['lulusan'],
					'jurusan' 			=> $request['jurusan'],
					'level_pekerjaan'	=> $request['level'],
					'keterangan'		=> $request['keterangan'],
					'created_at'		=> date('Y-m-d H:i:s'),
					'updated_at'		=> date('Y-m-d H:i:s'),
					'status'			=> $request['status']
				]);
				$pesan= 'Berhasil Menambahkan Lowongan!';
			}else{
					$lowongan = Lowongan::where('id',$request->id_lowongan)->update([
						'id_perusahaan'		=> $pegawai->id,
						'nama' 				=> $request['nama_lw'],
						'jumlah' 			=> $request['jumlah'],
						'valid' 			=> date('Y-m-d', strtotime($request['valid'])),
						'tipe' 				=> $request['tipe'],
						'lulusan' 			=> $request['lulusan'],
						'jurusan' 			=> $request['jurusan'],
						'level_pekerjaan'	=> $request['level'],
						'keterangan'		=> $request['keterangan'],
						'created_at'		=> date('Y-m-d H:i:s'),
						'updated_at'		=> date('Y-m-d H:i:s')
					]);
					$pesan = 'Berhasil Mengedit Lowongan!';
			}
			if ($lowongan) {
				return redirect('company/lowongan')->with(['success' => $pesan]);
			} else {
				return redirect('company/lowongan')->with(['error' => 'Gagal menambahkan/mengedit data']);
			}
	}
	
	
    public function user()
    {
        if (request()->user()->hasRole('perusahaan')) {
            return view('company.profil');
        } else {
            return redirect('/');
        }
    }
    public function update_password(Request $request)
    {
		if (request()->user()->hasRole('perusahaan')) {
        	$request->user()->update([
        		'password' => Hash::make($request->psw_baru)
    		]);
			if(true){
            //redirect dengan pesan sukses
            return redirect()->back()->with(['success' => 'Berhasil ganti password, silahkan logout, lalu login kembali!']);
			}else{
				//redirect dengan pesan error
				return redirect()->back()->with(['error' => 'Gagal ganti password!']);
				// return redirect()->route('/registrasi')->with(['error' => 'Data Gagal Disimpan!']);
			}
		}else {
            return redirect('/');
        }
    }
}