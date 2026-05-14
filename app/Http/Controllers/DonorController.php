<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Donor;

class DonorController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $donors = Donor::when($search, function ($query) use ($search) {
            return $query->where('nama', 'like', "%$search%")
                         ->orWhere('golongan_darah', 'like', "%$search%");
        })->latest()->get();

        return view('donors.index', compact('donors'));
    }

    public function create()
    {
        return view('donors.create');
    }

    public function store(Request $request)
    {
        Donor::create($request->all());

        return redirect('/donors')
            ->with('success', 'Data donor berhasil ditambahkan');
    }

    public function edit($id)
    {
        $donor = Donor::findOrFail($id);
        return view('donors.edit', compact('donor'));
    }

    public function update(Request $request, $id)
    {
        $donor = Donor::findOrFail($id);
        $donor->update($request->all());

        return redirect('/donors')
            ->with('success', 'Data donor berhasil diupdate');
    }

    public function destroy($id)
    {
        $donor = Donor::findOrFail($id);
        $donor->delete();

        return redirect('/donors')
            ->with('success', 'Data donor berhasil dihapus');
    }
}