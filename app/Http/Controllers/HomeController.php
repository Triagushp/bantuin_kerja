<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware(['auth','verified']);
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(Request $request)
    {
        if ($request->user()->hasRole('user')) {
            return redirect('user');
        }
        if ($request->user()->hasRole('admin')){
            return redirect('admin');
        }
        if ($request->user()->hasRole('perusahaan')){
            return redirect('company');
        }
    }
    public function daftar(Request $request1)
    {
        if ($request1->user()->hasRole('user')) {
            return redirect('user/pendaftar');
        }
        if ($request1->user()->hasRole('admin')){
            return redirect('admin/pendaftar');
        }
        if ($request1->user()->hasRole('perusahaan')){
            return redirect('company/pendaftar');
        }
    }
    public function perusahaan(Request $request2)
    {
        if ($request2->user()->hasRole('user')) {
            return redirect('user/perusahaan');
        }
        if ($request2->user()->hasRole('admin')){
            return redirect('admin/perusahaan');
        }
        if ($request2->user()->hasRole('perusahaan')){
            return redirect('company/perusahaan');
        }
    }
    public function lowongan(Request $request3)
    {
        if ($request3->user()->hasRole('user')) {
            return redirect('user/lowongan');
        }
        if ($request3->user()->hasRole('admin')){
            return redirect('admin/lowongan');
        }
        if ($request3->user()->hasRole('perusahaan')){
            return redirect('company/lowongan');
        }
    }
    public function user(Request $request4)
    {
        if ($request4->user()->hasRole('user')) {
            return redirect('user/profil');
        }
        if ($request4->user()->hasRole('admin')){
            return redirect('admin/profil');
        }
        if ($request4->user()->hasRole('perusahaan')){
            return redirect('company/profil');
        }
    }
}
