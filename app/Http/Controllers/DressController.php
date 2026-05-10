<?php

namespace App\Http\Controllers;

use App\Models\Dress;
use Illuminate\Http\Request;

class DressController extends Controller
{
    public function index()
{
    $dresses = Dress::all();
    return view('dresses.index', compact('dresses'));
}

    public function show($id)
{
    $dress = Dress::findOrFail($id);
    return view('dresses.show', compact('dress'));
}

    public function create()
    {
        return view('dresses.create');
    }

    public function store(Request $request)
    {
        Dress::create($request->all());
        return redirect()->route('dresses.index');
    }

    public function edit(Dress $dress)
    {
        return view('dresses.edit', compact('dress'));
    }

    public function update(Request $request, Dress $dress)
    {
        $dress->update($request->all());
        return redirect()->route('dresses.index');
    }

    public function destroy(Dress $dress)
    {
        $dress->delete();
        return redirect()->route('dresses.index');
    }
}
