<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class UserSettingsController extends Controller
{
    public function index()
    {
        return view('user.settings');
    }

    public function update(Request $request)
    {
        $user = auth()->user();
        $section = $request->input('section');

        if ($section === 'profil') {
            $request->validate([
                'name'    => 'required|string|max:255',
                'email'   => 'required|email|unique:users,email,'.$user->id,
                'phone'   => 'nullable|string|max:20',
                'address' => 'nullable|string',
            ]);
            $user->name    = $request->name;
            $user->email   = $request->email;
            $user->phone   = $request->phone;
            $user->address = $request->address;
            $user->save();

        } elseif ($section === 'rumah') {
            $request->validate([
                'home_type'      => 'nullable|in:rumah,apartemen,kost,lainnya',
                'has_yard'       => 'nullable|boolean',
                'has_other_pets' => 'nullable|boolean',
                'home_notes'     => 'nullable|string',
            ]);
            $user->home_type      = $request->home_type;
            $user->has_yard       = $request->has_yard;
            $user->has_other_pets = $request->has_other_pets;
            $user->home_notes     = $request->home_notes;
            $user->save();

        } elseif ($section === 'dokumen') {
            $request->validate([
                'id_document' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
                'home_photo'  => 'nullable|file|mimes:jpg,jpeg,png|max:2048',
            ]);
            if ($request->hasFile('id_document')) {
                if ($user->id_document) Storage::delete('public/'.$user->id_document);
                $user->id_document = $request->file('id_document')->store('documents', 'public');
                $user->save();
            }
            if ($request->hasFile('home_photo')) {
                if ($user->home_photo) Storage::delete('public/'.$user->home_photo);
                $user->home_photo = $request->file('home_photo')->store('home_photos', 'public');
                $user->save();
            }
        }

        return back()->with('status', 'profile-updated');
    }
}