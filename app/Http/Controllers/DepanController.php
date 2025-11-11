<?php

namespace App\Http\Controllers;

use App\Models\Lowongan;
use Illuminate\Http\Request;
use App\Models\Perusahaan;
use App\Models\ProfilModel;
use App\Models\Sekolah;
use Laravolt\Indonesia\Models\Province;
use Laravolt\Indonesia\Models\City;
use Laravolt\Indonesia\Models\District;
use Laravolt\Indonesia\Models\Village;

class DepanController extends Controller
{
    public function index()
    {
        $profil     = ProfilModel::get();
        $logo       = Perusahaan::select('logo')->get();
        // return view('welcome',compact('logo','profil'));
        return view('maintenance', compact('logo', 'profil'));
    }

    public function depans()
    {
        $profil     = ProfilModel::get();
        $logo       = Perusahaan::select('logo')->get();
        $perusahaan = Perusahaan::get();
        $lowongan   = Lowongan::join('perusahaans', 'lowongans.id_perusahaan', '=', 'perusahaans.id')
            ->select('perusahaans.*', 'lowongans.*', 'lowongans.id as wus', 'perusahaans.nama as nm_ps', 'lowongans.nama as nm_lw')
            ->where('lowongans.status', '=', '1')
            ->orderByRaw('RAND()')
            ->limit(5)->get();
		
        return view('depan.homepage', compact('logo', 'profil', 'lowongan', 'perusahaan'));
        //return view('depan/homepage', compact('logo', 'profil'));
    }

    public function lowongan()
    {
        $profil     = ProfilModel::get();
        $logo       = Perusahaan::select('logo')->get();
        $perusahaan = Perusahaan::get();
        $lowongans  = Lowongan::join('perusahaans', 'lowongans.id_perusahaan', '=', 'perusahaans.id')
            ->select('perusahaans.*', 'lowongans.*', 'lowongans.id as wus', 'perusahaans.nama as nm_ps', 'lowongans.nama as nm_lw')
            ->where('lowongans.status', '=', '1')
            ->get();
		$lowongan   = Lowongan::join('perusahaans', 'lowongans.id_perusahaan', '=', 'perusahaans.id')
            ->select('perusahaans.*', 'lowongans.*', 'lowongans.id as wus', 'perusahaans.nama as nm_ps', 'lowongans.nama as nm_lw')
            ->where('lowongans.status', '=', '1')
            ->orderByRaw('RAND()')
            ->limit(5)
            ->get();
        $jumlah   = count($lowongans);
        return view('depan.sekolah', compact('logo', 'profil', 'lowongans', 'jumlah', 'perusahaan','lowongan'));
    }
	
	public function filterlowongan(Request $request)
    {
        $profil     = ProfilModel::get();
        $logo       = Perusahaan::select('logo')->get();
        $perusahaan = Perusahaan::get();
		$lowongans   = Lowongan::join('perusahaans', 'lowongans.id_perusahaan', '=', 'perusahaans.id')
            ->select('perusahaans.*', 'lowongans.*', 'lowongans.id as wus', 'perusahaans.nama as nm_ps', 'lowongans.nama as nm_lw')
            ->where('lowongans.status', '=', '1')
            ->orderByRaw('RAND()')
            ->limit(3)
            ->get();
        //$jumlah   = count($lowongans);
        $lowongan   = Lowongan::join('perusahaans', 'lowongans.id_perusahaan', '=', 'perusahaans.id')
            ->select('perusahaans.*', 'lowongans.*', 'lowongans.id as wus', 'perusahaans.nama as nm_ps', 'lowongans.nama as nm_lw')
            ->where('lowongans.status', '=', '1');
        if ($request->sekolah != '') {
            $lowongan = $lowongan->where('perusahaans.nama', 'LIKE', '%' . $request->sekolah . '%');
        }
        if ($request->gelombang != '') {
            $lowongan = $lowongan->where('lowongans.tipe', $request->gelombang);
        }

        if ($request->namasekolah != '') {
            $lowongan = $lowongan->where('perusahaans.id',$request->namasekolah);
        }
        if ($request->jurusan != '') {
            $lowongan = $lowongan->where('lowongans.nama', $request->jurusan);
        }
        $lowongan = $lowongan->get();
        $jumlah   = count($lowongan);
        return view('depan.sekolah', compact('logo', 'profil', 'lowongan', 'jumlah', 'perusahaan','lowongans'));
    }
	
	 public function detaillowongan($kode)
    {
        $profil         = ProfilModel::get();
        $lowo           = Lowongan::where('lowongans.kode', '=', $kode)->first();
        $id_perusahaan  = $lowo->id_perusahaan;
        $sekolah        = Sekolah::get();
        $pegawai  = Perusahaan::where('perusahaans.id', '=', $id_perusahaan)->first();
        $pegawai1 = Perusahaan::join('data_alamat', 'perusahaans.alamat', '=', 'data_alamat.kode_transaksi')
            ->join('indonesia_provinces', 'data_alamat.provinsi', '=', 'indonesia_provinces.code')
            ->join('indonesia_cities', 'indonesia_provinces.code', '=', 'indonesia_cities.province_code')
            ->join('indonesia_districts', 'indonesia_cities.code', '=', 'indonesia_districts.city_code')
            ->join('indonesia_villages', 'indonesia_districts.code', '=', 'indonesia_villages.district_code')
            ->where('perusahaans.id', '=', $id_perusahaan)->first();
        $desa = Village::where('id', $pegawai1->desa)->first();
        $kec  = District::where('code', $pegawai1->kec)->first();
        $kab  = City::where('code', $pegawai1->kab)->first();
        $pro  = Province::where('code', $pegawai1->provinsi)->first();
        // return view('depan.detailsekolah', compact('profil',''));
        return view('depan.detailsekolah', ['pegawai' => $pegawai], ['pegawai1' => $pegawai1, 'desa' => $desa, 'kec' => $kec, 'kab' => $kab, 'pro' => $pro, 'lowo' => $lowo, 'sekolah' => $sekolah, 'profil' => $profil]);
    }
}
