<?php

namespace App\Http\Controllers;

use App\Models\Pengarang;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class PengarangController extends Controller
{
    public function index()
    {
        $pengarangs = Pengarang::all();

          $title = 'Delete Data!';
        $text = "Are you sure you want to delete?";
        confirmDelete($title, $text);
        return view('project.pengarang.index', compact('pengarangs'));
    }

    //create
    public function create()
    {
        return view('project.pengarang.create');
    }

    //store
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_pengarang' => 'required|string|max:255|unique:pengarangs,nama_pengarang',
        ]);

        $pengarangs = new Pengarang();
        $pengarangs->nama_pengarang = $request->nama_pengarang;
        $pengarangs->save();

         Alert::success('Berhasil', 'Data Kategori Buku berhasil ditambahkan.');
        return redirect()->route('pengarang.index')->with('success', 'Pengarang berhasil ditambahkan.');
    }


    public function show(string $id)
    {
        $pengarangs = Pengarang::findOrFail($id);
        return view('project.pengarang.show', compact('pengarangs'));
    }

    public function edit(string $id)
    {
        $pengarangs = Pengarang::findOrFail($id);
        return view('project.pengarang.edit', compact('pengarangs'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'nama_pengarang' => 'required|string|max:255|unique:pengarangs,nama_pengarang',
        ]);

        Pengarang::where('id', $id)->update([
            'nama_pengarang' => $request->nama_pengarang
        ]);

        return redirect()->route('pengarang.index')->with('success', 'Pengarang berhasil diupdate.');
    }


    //destroy
    public function destroy(string $id)
    {
        $pengarangs = Pengarang::findOrFail($id);
        $pengarangs->delete();

            Alert::success('Berhasil', 'Data Pengarang berhasil dihapus.');
        return redirect()->route('pengarang.index')->with('success', 'Pengarang berhasil dihapus.');
    }
}
