<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MenuController extends Controller
{
    // Menampilkan semua menu
    public function index()
    {
        $menus = Menu::all();

        return view('menu.index', compact('menus'));
    }

    // Menampilkan halaman Add Menu
    public function create()
    {
        return view('menu.create');
    }

    // Save new menu
    public function store(Request $request)
    {
        // Validate form input
        $validated = $request->validate([
            'nama_menu' => 'required|string|max:255',
            'kategori' => 'required|in:Food,Drink',
            'deskripsi' => 'nullable|string',
            'harga' => 'required|numeric|min:0',
            'alergen' => 'nullable|string|max:255',
            'status_halal' => 'required|in:Halal,Non-Halal',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // Upload menu photo
        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')
                ->store('menu', 'public');
        }

        // Save to database
        Menu::create($validated);

        // Redirect to Menu Book
        return redirect()
            ->route('menu.index')
            ->with('success', 'Menu added successfully!');
    }


    // Display Edit Menu form
    public function edit(Menu $menu)
    {
        return view('menu.edit', compact('menu'));
    }

    // Update existing menu
    public function update(Request $request, Menu $menu)
    {
        // Validate form input
        $validated = $request->validate([
            'nama_menu' => 'required|string|max:255',
            'kategori' => 'required|in:Food,Drink',
            'deskripsi' => 'nullable|string',
            'harga' => 'required|numeric|min:0',
            'alergen' => 'nullable|string|max:255',
            'status_halal' => 'required|in:Halal,Non-Halal',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // Replace photo only when a new photo is uploaded
        if ($request->hasFile('foto')) {

            $newPhoto = $request->file('foto')
                ->store('menu', 'public');

            // Delete old photo after new upload succeeds
            if ($menu->foto) {
                Storage::disk('public')->delete($menu->foto);
            }

            $validated['foto'] = $newPhoto;
        } else {
            unset($validated['foto']);
        }

        // Update menu in database
        $menu->update($validated);

        return redirect()
            ->route('menu.index')
            ->with('success', 'Menu updated successfully!');
    }


    // Delete Menu
    public function destroy(Menu $menu)
    {
        // Delete menu data from database
        $menu->delete();

        // Delete menu photo from storage
        if ($menu->foto) {
            Storage::disk('public')->delete($menu->foto);
        }

        return redirect()
            ->route('menu.index')
            ->with('success', 'Menu deleted successfully!');
    }


}
