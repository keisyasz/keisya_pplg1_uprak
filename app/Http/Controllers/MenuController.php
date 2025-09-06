<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller {
    public function index() {
        $menus = Menu::all();
        return view('menus.index', compact('menus'));
    }

    public function create() {
        return view('menus.create');
    }

    public function store(Request $request) {
        $request->validate([
            'name' => 'required',
            'category' => 'required|string|max:50',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string'
        ]);
        Menu::create($request->all());
        return redirect()->route('menus.index')->with('success','Menu berhasil ditambahkan');
    }

    public function show($id) {
        $menu = Menu::findOrFail($id);
        return view('menus.show', compact('menu'));
    }

    public function edit($id) {
        $menu = Menu::findOrFail($id);
        return view('menus.edit', compact('menu'));
    }

    public function update(Request $request, $id) {
        $request->validate([
            'name' => 'required',
            'category' => 'required|in:makanan,minuman',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string'
        ]);
        $menu = Menu::findOrFail($id);
        $menu->update($request->all());
        return redirect()->route('menus.index')->with('success','Menu berhasil diupdate');
    }

    public function destroy($id) {
        $menu = Menu::findOrFail($id);
        $menu->delete();
        return redirect()->route('menus.index')->with('success','Menu berhasil dihapus');
    }
}