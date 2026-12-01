<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Field;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FieldController extends Controller
{
    // Menampilkan seluruh lapangan
    public function index()
    {
        $fields = Field::latest()->paginate(10);

        return view('admin.fields.index', compact('fields'));
    }

    // Menampilkan formulir tambah lapangan
    public function create()
    {
        return view('admin.fields.create');
    }

    // Menyimpan lapangan baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'field_name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price_per_hour' => ['required', 'numeric', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_active' => ['required', 'boolean'],
        ]);

        // Upload gambar
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')
                ->store('fields', 'public');
        }

        Field::create($validated);

        return redirect()->route('admin.fields.index')
            ->with('success', 'Lapangan berhasil ditambahkan.');
    }

    // Menampilkan detail lapangan
    public function show(Field $field)
    {
        return view('admin.fields.show', compact('field'));
    }

    // Menampilkan formulir edit
    public function edit(Field $field)
    {
        return view('admin.fields.edit', compact('field'));
    }

    // Memperbarui lapangan
    public function update(Request $request, Field $field)
    {
        $validated = $request->validate([
            'field_name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price_per_hour' => ['required', 'numeric', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_active' => ['required', 'boolean'],
        ]);

        // Jika admin mengunggah gambar baru
        if ($request->hasFile('image')) {

            // Hapus gambar lama
            if ($field->image) {
                Storage::disk('public')->delete($field->image);
            }

            // Simpan gambar baru
            $validated['image'] = $request->file('image')
                ->store('fields', 'public');
        }

        $field->update($validated);

        return redirect()->route('admin.fields.index')
            ->with('success', 'Data lapangan berhasil diperbarui.');
    }

    // Menghapus lapangan
    public function destroy(Field $field)
    {
        // Hapus gambar dari storage
        if ($field->image) {
            Storage::disk('public')->delete($field->image);
        }

        $field->delete();

        return redirect()->route('admin.fields.index')
            ->with('success', 'Lapangan berhasil dihapus.');
    }
}
