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
        'jenis_rumput' => ['required', 'in:sintetis,vinyl,interlock'],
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

    // Simpan data lapangan
    $field = new Field();

    $field->field_name = $validated['field_name'];
    $field->jenis_rumput = $validated['jenis_rumput'];
    $field->description = $validated['description'] ?? null;
    $field->price_per_hour = $validated['price_per_hour'];
    $field->image = $validated['image'] ?? null;
    $field->is_active = $validated['is_active'];

    $field->save();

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
        'jenis_rumput' => ['required', 'in:sintetis,vinyl,interlock'],
        'description' => ['nullable', 'string'],
        'price_per_hour' => ['required', 'numeric', 'min:0'],
        'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        'is_active' => ['required', 'boolean'],
    ]);

    // Update data lapangan
    $field->field_name = $validated['field_name'];
    $field->jenis_rumput = $validated['jenis_rumput'];
    $field->description = $validated['description'] ?? null;
    $field->price_per_hour = $validated['price_per_hour'];
    $field->is_active = $validated['is_active'];

    // Jika ada gambar baru
    if ($request->hasFile('image')) {

        if ($field->image) {
            Storage::disk('public')->delete($field->image);
        }

        $field->image = $request->file('image')
            ->store('fields', 'public');
    }

    $field->save();

    return redirect()->route('admin.fields.index')
        ->with('success', 'Data lapangan berhasil diperbarui.');
}


    // Menghapus lapangan
    public function destroy(Field $field)
    {
        if ($field->image) {
            Storage::disk('public')->delete($field->image);
        }

        $field->delete();

        return redirect()->route('admin.fields.index')
            ->with('success', 'Lapangan berhasil dihapus.');
    }
}
