<?php

namespace App\Http\Controllers;

use App\Models\PhongHop;
use Illuminate\Http\Request;

class PhongHopController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $dsPhongHop = PhongHop::all();

        return view('phong-hop.index', [
            'dsPhongHop' => $dsPhongHop
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $phongHop = new PhongHop();
        return view('phong-hop.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validate = $request->validate([
            'ten_phong_hop' => 'required'
        ], [
            'ten_phong_hop.required' => 'Tên phòng họp không được bỏ trống'
        ]);
        $phongHop = PhongHop::create($validate);
        return redirect(route('phong-hop.show', $phongHop))->with('status', 'Thêm phòng họp thành công');
    }

    /**
     * Display the specified resource.
     */
    public function show(PhongHop $phongHop)
    {
        dd($phongHop);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PhongHop $phongHop)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PhongHop $phongHop)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PhongHop $phongHop)
    {
        //
    }
}
