<?php

namespace App\Http\Controllers;

use App\Models\EVCar;
use App\Models\Brand;
use Illuminate\Http\Request;

class EVCarController extends Controller
{
    public function index() {
        $evcars = EVCar::all();
        return view('evcar.index', compact('evcars'));
    }

    public function create() {
        $brands = Brand::all();
        return view('evcar.create', compact('brands'));
    }

    public function store(Request $request) {
        $request->validate([
            'evc_model'   => 'required|string|max:200',
            'evc_year'    => 'required|integer|min:1900|max:2100',
            'evc_price'   => 'required|integer|min:0',
            'evc_battery' => 'required|integer|min:0',
            'evc_brd_id'  => 'required|exists:brand,id',
        ]);

        EVCar::create($request->only([
            'evc_model','evc_year','evc_price','evc_battery','evc_brd_id'
        ]));

        return redirect()->route('evcar.index')->with('Done','The Car has been added');
    }

    public function edit(EVCar $evcar) {
        $brands = Brand::all();
        return view('evcar.edit', compact('evcar', 'brands'));
    }

    public function update(Request $request, EVCar $evcar) {
        $request->validate([
            'evc_model'   => 'required|string|max:200',
            'evc_year'    => 'required|integer|min:1900|max:2100',
            'evc_price'   => 'required|integer|min:0',
            'evc_battery' => 'required|integer|min:0',
            'evc_brd_id'  => 'required|exists:brand,id',
        ]);

        $evcar->update($request->only([
            'evc_model','evc_year','evc_price','evc_battery','evc_brd_id'
        ]));

        return redirect()->route('evcar.index')->with('Done','The Car has been updated');
    }

    public function destroy(EVCar $evcar) {
        $evcar->delete();
        return redirect()->route('evcar.index')->with('Done','The Car has been deleted');
    }

    public function show(EVCar $evcar) {
        return view('evcar.show', compact('evcar'));
    }
}
