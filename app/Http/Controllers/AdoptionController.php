<?php

namespace App\Http\Controllers;

use App\Models\Adoption;
use App\Models\Animal;
use Illuminate\Http\Request;

class AdoptionController extends Controller
{
    
public function create(Animal $animal)
    {
        return view('adoptions.create', compact('animal'));
    }

    public function store(Request $request, Animal $animal)
    {
        // Cek kalau sudah pernah apply
        $exists = Adoption::where('user_id', auth()->id())
            ->where('animal_id', $animal->id)
            ->whereIn('status', ['pending', 'approved'])
            ->exists();

        if ($exists) {
            return back()->with('error', 'Kamu sudah mengajukan adopsi untuk ' . $animal->name);
        }

        // Simpan data dari form SULTAN ke database
        Adoption::create([
            'user_id'           => auth()->id(),
            'animal_id'         => $animal->id,
            'applicant_name'    => $request->applicant_name,
            'applicant_phone'   => $request->applicant_phone,
            'applicant_job'     => $request->applicant_job,
            'applicant_address' => $request->applicant_address,
            'home_type'         => $request->home_type,
            'has_yard'          => $request->has_yard ?? 0,
            'has_fence'         => $request->has_fence ?? 0,
            'adults_count'      => $request->adults_count,
            'children_count'    => $request->children_count ?? 0,
            'other_pets_desc'   => $request->other_pets_desc,
            'has_experience'    => $request->has_experience,
            'daily_time'        => $request->daily_time,
            'caretaker'         => $request->caretaker,
            'message'           => $request->message,
            'status'            => 'pending',
        ]);

        // Update status hewan jadi pending
        $animal->update(['status' => 'pending']);

       return redirect()->route('adoptions.success', $animal->id);
    }
        // Riwayat adopsi user
    public function history()
    {
        $adoptions = Adoption::with('animal')
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('user.adoptions', compact('adoptions'));
    }

    // Admin — list semua pengajuan
   public function index(\Illuminate\Http\Request $request) 
{
    // Bikin query dasar
    $query = Adoption::with(['user', 'animal'])->latest();

    // Kalau URL ada '?status=...', filter datanya!
    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }

    // Tambahin ->appends() biar filternya ga ilang pas user ngeklik halaman 2, 3, dst
    $adoptions = $query->paginate(20)->appends($request->query());

    return view('admin.adoptions.index', compact('adoptions'));
}
    public function show($id)
{
    // Ngambil data adopsi beserta data hewan dan user yang ngajuin
    $adoption = \App\Models\Adoption::with(['animal', 'user'])->findOrFail($id);
    
    return view('admin.adoptions.show', compact('adoption'));
}

    // Admin — approve
    public function approve(Request $request, Adoption $adoption)
    {
        $adoption->update([
            'status'     => 'approved',
            'admin_note' => $request->admin_note,
        ]);

        // Update status hewan jadi adopted
        $adoption->animal->update(['status' => 'adopted']);

        // Tolak pengajuan lain untuk hewan yang sama
        Adoption::where('animal_id', $adoption->animal_id)
            ->where('id', '!=', $adoption->id)
            ->where('status', 'pending')
            ->update(['status' => 'rejected', 'admin_note' => 'Hewan sudah diadopsi oleh adopter lain.']);

        return back()->with('success', 'Adopsi ' . $adoption->animal->name . ' berhasil disetujui!');
    }

    // Admin — reject
    public function reject(Request $request, Adoption $adoption)
    {
        $adoption->update([
            'status'     => 'rejected',
            'admin_note' => $request->admin_note,
        ]);

        // Kalau tidak ada pending lain, kembalikan status hewan ke available
        $stillPending = Adoption::where('animal_id', $adoption->animal_id)
            ->where('status', 'pending')
            ->exists();

        if (!$stillPending) {
            $adoption->animal->update(['status' => 'available']);
        }

        return back()->with('success', 'Pengajuan ditolak.');
    }
}