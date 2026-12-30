<?php

namespace App\Http\Controllers;

use App\Models\Animal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AnimalController extends Controller
{
    // ── Public list ──────────────────────────────────────────
    public function index(Request $request)
    {
        $query = Animal::query();

        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%'.$request->search.'%')
                  ->orWhere('breed', 'like', '%'.$request->search.'%')
                  ->orWhere('species', 'like', '%'.$request->search.'%');
            });
        }

        if ($request->type && $request->type !== 'all') {
            $query->where('species', $request->type);
        }

        $sort = $request->sort ?? 'newest';
        match($sort) {
            'oldest'    => $query->oldest(),
            'name_az'   => $query->orderBy('name'),
            'name_za'   => $query->orderBy('name', 'desc'),
            'age_young' => $query->orderBy('age'),
            'age_old'   => $query->orderBy('age', 'desc'),
            default     => $query->latest(),
        };

        $animals = $query->paginate(12)->withQueryString();

        $counts = [
            'all'     => Animal::count(),
            'kucing'  => Animal::where('species', 'kucing')->count(),
            'anjing'  => Animal::where('species', 'anjing')->count(),
            'kelinci' => Animal::where('species', 'kelinci')->count(),
            'burung'  => Animal::where('species', 'burung')->count(),
            'lainnya' => Animal::whereNotIn('species', ['kucing','anjing','kelinci','burung'])->count(),
        ];

        return view('animals.index', compact('animals', 'counts'));
    }


    // ── Modal data (JSON) ────────────────────────────────────
    public function modal(Animal $animal)
    {
        $data = $animal->toArray();

        // Tambah info wishlist & already_applied kalau user login
        if (auth()->check()) {
            $data['wishlisted'] = \App\Models\Wishlist::where('user_id', auth()->id())
                ->where('animal_id', $animal->id)->exists();

            $data['already_applied'] = \App\Models\Adoption::where('user_id', auth()->id())
                ->where('animal_id', $animal->id)
                ->whereIn('status', ['pending', 'approved'])->exists();
        } else {
            $data['wishlisted'] = false;
            $data['already_applied'] = false;
        }

        return response()->json($data);
    }

    // ── Admin index ──────────────────────────────────────────
    public function adminIndex(Request $request)
    {
        $animals = Animal::latest()->paginate(15);
        return view('admin.animals.index', compact('animals'));
    }

    public function show(Animal $animal)
    {
        return view('animals.show', compact('animal'));
    }

    // ── Admin create ─────────────────────────────────────────
    public function create()
    {
        return view('admin.animals.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'          => 'required|string|max:100',
            'species'       => 'required|string|max:50',
            'breed'         => 'nullable|string|max:100',
            'gender'        => 'required|in:jantan,betina',
            'age'           => 'required|integer|min:0|max:30',
            'age_unit'      => 'nullable|in:tahun,bulan',
            'weight'        => 'nullable|numeric|min:0|max:200',
            'color'         => 'nullable|string|max:100',
            'origin'        => 'nullable|string|max:150',
            'description'   => 'required|string|max:1000',
            'traits'        => 'nullable|string',
            'special_needs' => 'nullable|string|max:500',
            'vaccinated'    => 'nullable|in:0,1,partial',
            'sterilized'    => 'nullable|in:0,1',
            'health_notes'  => 'nullable|string|max:500',
            'status'        => 'nullable|in:available,pending,adopted',
            'location'      => 'nullable|string|max:150',
            'shelter_name'  => 'nullable|string|max:150',
            'photo'         => 'nullable|image|mimes:jpeg,png,webp|max:2048',
        ]);

        // Handle traits — simpan sebagai JSON array
        $validated['traits'] = $request->traits
            ? array_filter(array_map('trim', explode(',', $request->traits)))
            : [];

        // Handle photo upload
        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('animals', 'public');
        }

        $validated['status'] = 'available'; // selalu available saat pertama ditambah
        Animal::create($validated);

        return redirect()->route('admin.animals.index')
            ->with('success', 'Hewan ' . $validated['name'] . ' berhasil ditambahkan! 🐾');
    }

    // ── Admin edit ───────────────────────────────────────────
    public function edit(Animal $animal)
    {
        return view('admin.animals.edit', compact('animal'));
    }

    public function update(Request $request, Animal $animal)
    {
        $validated = $request->validate([
            'name'          => 'required|string|max:100',
            'species'       => 'required|string|max:50',
            'breed'         => 'nullable|string|max:100',
            'gender'        => 'required|in:jantan,betina',
            'age'           => 'required|integer|min:0|max:30',
            'age_unit'      => 'nullable|in:tahun,bulan',
            'weight'        => 'nullable|numeric|min:0|max:200',
            'color'         => 'nullable|string|max:100',
            'origin'        => 'nullable|string|max:150',
            'description'   => 'required|string|max:1000',
            'traits'        => 'nullable|string',
            'special_needs' => 'nullable|string|max:500',
            'vaccinated'    => 'nullable|in:0,1,partial',
            'sterilized'    => 'nullable|in:0,1',
            'health_notes'  => 'nullable|string|max:500',
            'status'        => 'nullable|in:available,pending,adopted',
            'location'      => 'nullable|string|max:150',
            'shelter_name'  => 'nullable|string|max:150',
            'photo'         => 'nullable|image|mimes:jpeg,png,webp|max:2048',
        ]);

        $validated['traits'] = $request->traits
            ? array_filter(array_map('trim', explode(',', $request->traits)))
            : [];

        if ($request->hasFile('photo')) {
            // Hapus foto lama
            if ($animal->photo) Storage::disk('public')->delete($animal->photo);
            $validated['photo'] = $request->file('photo')->store('animals', 'public');
        }

        $animal->update($validated);

        return redirect()->route('admin.animals.index')
            ->with('success', 'Data ' . $animal->name . ' berhasil diperbarui!');
    }

    // ── Admin delete ─────────────────────────────────────────
    public function destroy(Animal $animal)
    {
        if ($animal->photo) Storage::disk('public')->delete($animal->photo);
        $name = $animal->name;
        $animal->delete();

        return redirect()->route('admin.animals.index')
            ->with('success', $name . ' berhasil dihapus.');
    }
}