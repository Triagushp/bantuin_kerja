<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Data_diri;
use App\Models\Data_alamat;
use App\Models\Perusahaan;
use App\Models\Pengumuman;
use App\Models\Lowongan;
use App\Models\Role;
use App\Models\Role_users;
use App\Models\User;
use App\Models\Sekolah;
use App\Models\Pesan;
use Illuminate\Support\Str;
use Laravolt\Indonesia\Models\Province;
use Laravolt\Indonesia\Models\City;
use Laravolt\Indonesia\Models\District;
use Laravolt\Indonesia\Models\Village;
use Carbon\Carbon;
use PDF;
use File;
use Illuminate\Support\Facades\Mail;
use App\Jobs\SendEmailJob;
use App\Models\ProfilModel;

class AdminController extends Controller
{
	public function __construct()
	{
		$this->middleware('auth');
	}
	public function index()
	{
		if (request()->user()->hasRole('admin')) {
			$sekolah 	= Sekolah::get();
			$pendaftar 	= User::get()->count();
			$user 		= Role_users::where('role_users.role_id', '=', '1')->get()->count();
			$perusahaan = Role_users::where('role_users.role_id', '=', '3')->get()->count();
			$pelamar 	= Data_diri::get()->count();
			$L			= Data_diri::where('data_diri.jenis', '=', 'L')->get()->count();
			$P			= Data_diri::where('data_diri.jenis', '=', 'P')->get()->count();
			$jumlah		= Sekolah::join('data_diri', 'sekolahs.id', '=', 'data_diri.jurusan')
				->select('sekolahs.id', Sekolah::raw("count(*) as jumlah"))
				->groupBy('sekolahs.id')
				->get();
			return view('admin.index', ['pendaftar' => $pendaftar, 'user' => $user, 'perusahaan' => $perusahaan, 'pelamar' => $pelamar, 'L' => $L, 'P' => $P, 'jumlah' => $jumlah, 'sekolah' => $sekolah]);
		} else {
			return redirect('/');
		}
	}
	public function daftar()
	{
		$pegawai = Data_diri::get();
		$sekolah = Sekolah::get();
		if (request()->user()->hasRole('admin')) {
			return view('admin.pendaftar', ['pegawai' => $pegawai, 'sekolah' => $sekolah]);
		} else {
			return redirect('/');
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


		if (request()->user()->hasRole('admin')) {
			if ($pegawai) {
				$desa = Village::where('id', $pegawai1->desa)->first();
				$kec  = District::where('code', $pegawai1->kec)->first();
				$kab  = City::where('code', $pegawai1->kab)->first();
				$pro  = Province::where('code', $pegawai1->provinsi)->first();
				return view('admin.detail', ['pegawai' => $pegawai], ['pegawai1' => $pegawai1, 'desa' => $desa, 'kec' => $kec, 'kab' => $kab, 'pro' => $pro]);
			} else {
				return view('admin.detail', ['pegawai' => $pegawai], ['pegawai1' => $pegawai1]);
			}
		} else {
			return redirect('/');
		}
	}

	public function perusahaan()
	{
		$pegawai = Perusahaan::get();
		//$pegawai = Perusahaan::join('data_alamat','perusahaans.alamat','=','data_alamat.kode_transaksi')->get();
		if (request()->user()->hasRole('admin')) {
			return view('admin.perusahaan', ['pegawai' => $pegawai]);
		} else {
			return redirect('/');
		}
	}

	public function detail_perusahaan($kode_transaksi)
	{
		$pegawai = Perusahaan::where('perusahaans.alamat', '=', $kode_transaksi)->first();
		$pegawai1 = Perusahaan::join('data_alamat', 'perusahaans.alamat', '=', 'data_alamat.kode_transaksi')
			->join('indonesia_provinces', 'data_alamat.provinsi', '=', 'indonesia_provinces.code')
			->join('indonesia_cities', 'indonesia_provinces.code', '=', 'indonesia_cities.province_code')
			->join('indonesia_districts', 'indonesia_cities.code', '=', 'indonesia_districts.city_code')
			->join('indonesia_villages', 'indonesia_districts.code', '=', 'indonesia_villages.district_code')
			->where('perusahaans.alamat', '=', $kode_transaksi)->first();
		if (request()->user()->hasRole('admin')) {
			if ($pegawai) {
				$desa = Village::where('id', $pegawai1->desa)->first();
				$kec  = District::where('code', $pegawai1->kec)->first();
				$kab  = City::where('code', $pegawai1->kab)->first();
				$pro  = Province::where('code', $pegawai1->provinsi)->first();
				return view('admin.detail_perusahaan', ['pegawai' => $pegawai], ['pegawai1' => $pegawai1, 'desa' => $desa, 'kec' => $kec, 'kab' => $kab, 'pro' => $pro]);
			} else {
				return view('admin.detail_perusahaan', ['pegawai' => $pegawai], ['pegawai1' => $pegawai1]);
			}
		} else {
			return redirect('/');
		}
	}

	public function lowongan()
	{
		$pegawai = Lowongan::join('perusahaans', 'lowongans.id_perusahaan', '=', 'perusahaans.id')->select('perusahaans.*', 'lowongans.*', 'perusahaans.nama as nm_ps', 'lowongans.nama as nm_lw')->get();
		if (request()->user()->hasRole('admin')) {
			return view('admin.lowongan', ['pegawai' => $pegawai]);
		} else {
			return redirect('/');
		}
	}

	public function detail_lowongan($kode)
	{
		$nama = Lowongan::where('lowongans.kode', '=', $kode)->first();
		$sekolah = Sekolah::get();
		$data = Pengumuman::join('data_diri', 'pengumumen.id_peserta', '=', 'data_diri.id')
			->select('data_diri.*', 'pengumumen.id as idp', 'pengumumen.status as sp')
			->where('pengumumen.id_lowongan', '=', $nama->id)->get();
		if (request()->user()->hasRole('admin')) {
			return view('admin.detail_lowongan', ['pelamar' => $data, 'nama' => $nama, 'sekolah' => $sekolah]);
		} else {
			return redirect('/');
		}
		/*$pegawai = Pengumuman::join('users','users.id','=','pengumumen.id_peserta')->where('pengumumen.id_lowongan','=',$kode)->get(); 
		if (request()->user()->hasRole('admin')) {
            return view('admin.detail_lowongan',['pegawai'=>$pegawai]);
        } else {
            return redirect('/');
        }*/
	}

	public function data_semua()
	{
		//$nama = Lowongan::where('lowongans.kode','=',$kode)->first();
		$sekolah = Sekolah::get();
		$alamat = Data_alamat::select('kode_transaksi', 'alamat')->get();
		$data = Pengumuman::join('data_diri', 'pengumumen.id_peserta', '=', 'data_diri.id')
			->join('lowongans', 'lowongans.id', '=', 'pengumumen.id_lowongan')
			->join('perusahaans', 'lowongans.id_perusahaan', '=', 'perusahaans.id')
			->join('data_alamat as halo', 'data_diri.kode_transaksi', '=', 'halo.kode_transaksi')
			//	->join('data_alamat as halo3','halo3.kode_transaksi','=','perusahaans.alamat')
			->select('data_diri.*', 'pengumumen.id as idp', 'pengumumen.status as sp', 'lowongans.nama as nama_low', 'perusahaans.nama as nama_p', 'perusahaans.alamat as alamat_p', 'halo.alamat as u_alamat')->get();
		if (request()->user()->hasRole('admin')) {
			return view('admin.data_semua', ['pelamar' => $data, 'nama' => 'sss', 'sekolah' => $sekolah, 'ala' => $alamat]);
			//echo "<pre>";
			//print_r($alamat);echo "</pre>";
		} else {
			return redirect('/');
		}
		/*$pegawai = Pengumuman::join('users','users.id','=','pengumumen.id_peserta')->where('pengumumen.id_lowongan','=',$kode)->get(); 
		if (request()->user()->hasRole('admin')) {
            return view('admin.detail_lowongan',['pegawai'=>$pegawai]);
        } else {
            return redirect('/');
        }*/
	}

	public function det_lowongan($kode)
	{
		$lowo 			= Lowongan::where('lowongans.kode', '=', $kode)->first();
		$id_perusahaan 	= $lowo->id_perusahaan;
		if (request()->user()->hasRole('admin')) {
			$pegawai  = Perusahaan::where('perusahaans.id', '=', $id_perusahaan)->first();
			$pegawai1 = Perusahaan::join('data_alamat', 'perusahaans.alamat', '=', 'data_alamat.kode_transaksi')
				->join('indonesia_provinces', 'data_alamat.provinsi', '=', 'indonesia_provinces.code')
				->join('indonesia_cities', 'indonesia_provinces.code', '=', 'indonesia_cities.province_code')
				->join('indonesia_districts', 'indonesia_cities.code', '=', 'indonesia_districts.city_code')
				->join('indonesia_villages', 'indonesia_districts.code', '=', 'indonesia_villages.district_code')
				->where('perusahaans.id', '=', $id_perusahaan)->first();
			if ($lowo) {
				$desa = Village::where('id', $pegawai1->desa)->first();
				$kec  = District::where('code', $pegawai1->kec)->first();
				$kab  = City::where('code', $pegawai1->kab)->first();
				$pro  = Province::where('code', $pegawai1->provinsi)->first();
				return view('admin.det_lowongan', ['pegawai' => $pegawai], ['pegawai1' => $pegawai1, 'desa' => $desa, 'kec' => $kec, 'kab' => $kab, 'pro' => $pro, 'lowo' => $lowo]);
			} else {
				return view('admin.det_lowongan', ['pegawai' => $pegawai], ['pegawai1' => $pegawai1, 'lowo' => $lowo]);
			}
		} else {
			return redirect('/');
		}
	}

	public function user()
	{
		if (request()->user()->hasRole('admin')) {
			$profil = ProfilModel::get();
			return view('admin.profil')->with(compact('profil'));
		} else {
			return redirect('/');
		}
	}

	public function update_password(Request $request)
	{
		if (request()->user()->hasRole('admin')) {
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

	public function update_profil(Request $request)
	{
		$request->validate(
			[
				'logo'		=> 'image|mimes:jpeg,png,jpg|max:2024',
				'poster'	=> 'image|mimes:jpeg,png,jpg|max:2024',
				'video' 	=> 'mimes:mp4|max:100240',
			]
		);
		$data = array(
			'nama_dinas'	=> $request->nama_dinas,
			'alamat'		=> $request->alamat,
			'email'			=> $request->email,
			'wa'			=> $request->wa,
			'telp'			=> $request->telp,
		);
		if ($request->logo) {
			$image = $request->file('logo');
			if ($request->logo_lama != '') {
				$imagePath = public_path('/storage/galeri/' . $request->logo_lama);
				if (File::exists($imagePath)) {
					unlink($imagePath);
				}
			}
			$image->storeAs('public/galeri', $image->hashName());

			$gambar = $image->hashName();
			$data['logo'] = $gambar;
		}

		if ($request->poster) {
			$image = $request->file('poster');
			if ($request->poster_lama != '') {
				$imagePath = public_path('/storage/galeri/' . $request->poster_lama);
				if (File::exists($imagePath)) {
					unlink($imagePath);
				}
			}
			$image->storeAs('public/galeri', $image->hashName());

			$gambar = $image->hashName();
			$data['poster'] = $gambar;
		}

		if ($request->video) {
			$image = $request->file('video');
			if ($request->video_lama != '') {
				$imagePath = public_path('/storage/galeri/' . $request->video_lama);
				if (File::exists($imagePath)) {
					unlink($imagePath);
				}
			}
			$image->storeAs('public/galeri', $image->hashName());

			$gambar = $image->hashName();
			$data['video'] = $gambar;
		}

		$cek = ProfilModel::where('id', 1)->update($data);
		if ($cek) {
			return redirect()->back()->with(['success' => 'Berhasil Update Profil!']);
		} else {
			return redirect()->back()->with(['error' => 'Gagal Update Profil!']);
		}
	}

	public function edit_password($kode_transaksi)
	{
		$pegawai = User::WHERE('users.kode_transaksi', '=', $kode_transaksi)->first();
		if (request()->user()->hasRole('admin')) {
			return view('admin.ubah_password', ['pegawai' => $pegawai]);
		} else {
			return redirect('/');
		}
	}

	public function update_password_user(Request $request)
	{
		$data = User::where('kode_transaksi', $request['id_user'])->update([
			'password' => Hash::make($request->psw_baru)
		]);
		if ($data) {
			return redirect()->back()->with(['success' => 'Berhasil ganti password, silahkan logout, lalu login kembali!']);
		} else {
			return redirect()->back()->with(['error' => 'Gagal ganti password!']);
		}
	}

	public function manajemen()
	{
		$user = User::join('role_users', 'role_users.user_id', '=', 'users.id')->where('role_users.role_id', '=', '3')->get();
		if (request()->user()->hasRole('admin')) {
			return view('admin.manajemen', ['user' => $user]);
		} else {
			return redirect('/');
		}
	}

	public function add_akun()
	{
		if (request()->user()->hasRole('admin')) {
			return view('admin.tambah_akun');
		} else {
			return redirect('/');
		}
	}

	public function saveakun(Request $request)
	{
		$todayDate = Carbon::now();
		$random = Str::random(8);
		$user = User::create([
			'name' => $request['name'],
			'telp' => $request['telp'],
			'email' => $request['email'],
			'kode_transaksi' => $random,
			'password' => Hash::make($request['password']),
			'email_verified_at' => $todayDate,
		]);
		$user->roles()->attach(Role::where('name', 'perusahaan')->first());
		$pesan = 'Berhasil Menambahkan Akun Perusahaan';
		if ($user) {
			return redirect('admin/manajemen')->with(['success' => $pesan]);
		} else {
			return redirect('admin/manajemen')->with(['error' => 'Gagal menambahkan/mengedit data']);
		}
	}

	public function hapus_akun($kode_transaksi)
	{
		$user = User::where('kode_transaksi', $kode_transaksi)->delete();
		$pesan = 'Berhasil Menghapus Akun!';

		if ($user) {
			return redirect('admin/manajemen')->with(['success' => $pesan]);
		} else {
			return redirect('admin/manajemen')->with(['error' => 'Gagal Menghapus Akun']);
		}
	}

	public function laporan(Request $request)
	{
		$keyword = $request->keyword;
		// $pegawai = Perusahaan::all();
		$pegawai = Perusahaan::where('nama', 'LIKE', '%' . $keyword . '%')
			->orWhere('email', 'LIKE', '%' . $keyword . '%')
			->paginate(1);
		if (request()->user()->hasRole('admin')) {
			return view('admin.laporan', ['pegawai' => $pegawai]);
		} else {
			return redirect('/');
		}
	}

	public function cetak_pdf_perusahaan(Request $request)
	{
		$pegawai = Perusahaan::all();
		$pdf = PDF::loadview('admin.print_laporan_perusahaan', ['pegawai' => $pegawai]);
		return $pdf->stream();
	}

	public function laporan_user(Request $request)
	{
		$keyword = $request->keyword;
		$pegawai = User::join('role_users', 'users.id', '=', 'role_users.user_id')
			->where('role_users.role_id', '=', 1)
			->get();
		// //$pegawai = User::where('name', 'LIKE', '%' . $keyword . '%')
		// 	->orWhere('telp', 'LIKE', '%' . $keyword . '%')
		// 	->orWhere('email', 'LIKE', '%' . $keyword . '%')
		// 	->paginate(1);
		if (request()->user()->hasRole('admin')) {
			return view('admin.laporan_user', ['pegawai' => $pegawai]);
		} else {
			return redirect('/');
		}
	}

	public function cetak_pdf_user()
	{
		$pegawai = User::all();

		$pdf = PDF::loadview('admin.print_laporan_user', ['pegawai' => $pegawai]);
		return $pdf->stream();
	}

	public function laporan_lowongan(Request $request)
	{
		$keyword = $request->keyword;
		// $pegawai = Lowongan::where('status', $request->get('status'))->get();
		// $pegawai = Lowongan::where('status', Input::get('keyword'))->get();

		// $pegawai = Lowongan::join('perusahaans','lowongans.id_perusahaan','=','perusahaans.id')
		// ->select('perusahaans.*','lowongans.*','perusahaans.nama as nm_ps','lowongans.nama as nm_lw')
		// ->orWhere('status', 'LIKE', '%'.$keyword.'%')
		// ->Where('status', 'LIKE', '%'.$keyword.'%')
		// ->get();
		// $pegawai= Lowongan::where('status', 'LIKE', '%'.$keyword.'%')->get();

		$pegawai = Lowongan::where('status', 'LIKE', '%' . $keyword . '%')
			->join('perusahaans', 'lowongans.id_perusahaan', '=', 'perusahaans.id')
			->select('perusahaans.*', 'lowongans.*', 'perusahaans.nama as nm_ps', 'lowongans.nama as nm_lw')
			->get();


		if (request()->user()->hasRole('admin')) {
			return view('admin.laporan_lowongan', ['pegawai' => $pegawai]);
		} else {
			return redirect('/');
		}
	}

	public function cetak_pdf_lowongan()
	{
		// $pegawai = Lowongan::all();
		// $pegawai = Perusahaan::all();
		$pegawai = Lowongan::join('perusahaans', 'lowongans.id_perusahaan', '=', 'perusahaans.id')
			->select('perusahaans.*', 'lowongans.*', 'perusahaans.nama as nm_ps', 'lowongans.nama as nm_lw')
			->get();

		$pdf = PDF::loadview('admin.print_laporan_lowongan', ['pegawai' => $pegawai]);
		return $pdf->stream();
	}

	public function laporan_pendaftar(Request $request)
	{

		$keyword = $request->keyword;
		$pegawai = Data_diri::where('nama', 'LIKE', '%' . $keyword . '%')
			->orWhere('email', 'LIKE', '%' . $keyword . '%')
			->get();
		$sekolah = Sekolah::get();

		// $pegawai = Data_diri::get();
		// $lowongan = Lowongan::get();

		if (request()->user()->hasRole('admin')) {
			return view('admin.laporan_pendaftar', ['pegawai' => $pegawai, 'sekolah' => $sekolah]);
		} else {
			return redirect('/');
		}
	}

	public function cetak_pdf_pendaftar()
	{
		$pegawai = Data_diri::all();
		$sekolah = Sekolah::all();

		$pdf = PDF::loadview('admin.print_laporan_pendaftar', ['pegawai' => $pegawai, 'sekolah' => $sekolah]);
		return $pdf->stream();
	}

	public function daftar_kirim()
	{
		$data_pesan = Pesan::get();
		if (request()->user()->hasRole('admin')) {
			return view('admin.pesan', ['data_pesan' => $data_pesan]);
		} else {
			return redirect('/');
		}
	}

	public function pesan(Request $request)
	{
		$request->validate(
			[
				'subyek'		=> 'required|string|max:255',
				'isi_pesan'     => 'required|string|max:5000',
				'gambar'        => 'image|mimes:jpeg,png,jpg|max:2024',
			]
		);

		$data = array(
			'subyek'		=> $request->subyek,
			'isi_pesan'		=> $request->isi_pesan
		);

		if ($request->gambar) {
			$image = $request->file('gambar');
			if ($request->tipe == "1") {
				$image->storeAs('public/pesan', $image->hashName());
			} elseif ($request->tipe == "2") {
				if ($request->image != '') {
					$imagePath = public_path('/storage/pesan/' . $request->image);
					if (File::exists($imagePath)) {
						unlink($imagePath);
					}
				}
				$image->storeAs('public/pesan', $image->hashName());
			}

			$gambar = $image->hashName();
			$data['gambar_pesan'] = $gambar;
		}



		if ($request->tipe == "1") {
			$pesan 	= Pesan::create($data);
			$cek 	= $pesan->save();
		} else {
			$cek = Pesan::where('id', $request->id_pesan)->update($data);
		}

		if ($cek) {
			return redirect('admin/daftar_kirim')->with(['success' => 'Berhasil Menambahkan Pesan!']);
		} else {
			return redirect('admin/daftar_kirim')->with(['error' => 'Gagal Menambahkan Pesan!']);
		}
	}

	public function hapus_pesan($kode_transaksi)
	{
		$data = Pesan::where('id', $kode_transaksi)->get();
		if ($data[0]->gambar_pesan != NULL) {
			$imagePath = public_path('/storage/pesan/' . $data[0]->gambar_pesan);
			if (File::exists($imagePath)) {
				unlink($imagePath);
			}
		}
		$user = Pesan::where('id', $kode_transaksi)->delete();
		$pesan = 'Berhasil Menghapus Pesan!';

		if ($user) {
			return redirect('admin/daftar_kirim')->with(['success' => $pesan]);
		} else {
			return redirect('admin/daftar_kirim')->with(['error' => 'Gagal Menghapus Pesan']);
		}
	}

	public function kirim_email($id)
	{
		$user = User::join('role_users', 'users.id', '=', 'role_users.user_id')
			->where('role_users.role_id', '=', 1)
			->limit(4)
			->get();


		$ambil 	= Pesan::where('id', $id)->get();
		$data = [
			'subyek' 		=> $ambil[0]->subyek,
			'isi_pesan' 	=> $ambil[0]->isi_pesan,
			'gambar_pesan'	=> 'https://jobfair-jombangkab.id/assets/img/brand/poster-jobfair-jombang.jpeg'
		];

		$pesen = array('faizatul.ngazizah@gmail.com',  'dewimurni121087@gmail.com', 'syamilshop2020@gmail.com', 'faizatul.ngazizah@yahoo.com');
		$count = 1;
		$hours = 0;
		foreach ($user as $users) {
			dispatch(new SendEmailJob($data, $users->email, $hours));
			if ($count % 2 === 0) {
				$hours += 60;
			}
			$count++;
		}

		return redirect('admin/daftar_kirim')->with(['success' => 'Berhasil kirim pesan']);
	}
}
