<?php

namespace App\Http\Controllers;

use App\Models\CouncilMember;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CouncilMemberController extends Controller
{
    public function index(Request $request)
    {
        $members = CouncilMember::ordered()
            ->withCount('activities')
            ->when($request->search, fn($q, $s) => $q->where('name', 'like', "%{$s}%"))
            ->paginate(12);

        return view('council.index', compact('members'));
    }

    public function create()
    {
        return view('council.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'bio' => 'nullable|string',
            'education' => 'nullable|array',
            'education.*' => 'string',
            'experience' => 'nullable|array',
            'experience.*' => 'string',
            'contact_email' => 'required|email|unique:users,email',
            'contact_phone' => 'nullable|string',
            'photo' => 'nullable|image|max:5120', // 5MB
            'sort_order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);

        // 1. Auto-create user account with role 'dewan'
        $defaultPassword = 'dewan2024';
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['contact_email'],
            'password' => Hash::make($defaultPassword),
            'is_active' => true,
        ]);
        $user->assignRole('dewan');

        // 2. Create council member linked to user
        $data = [
            'user_id' => $user->id,
            'name' => $validated['name'],
            'position' => $validated['position'],
            'bio' => $validated['bio'] ?? null,
            'education' => array_filter($validated['education'] ?? []),
            'experience' => array_filter($validated['experience'] ?? []),
            'contact_info' => [
                'email' => $validated['contact_email'] ?? null,
                'phone' => $validated['contact_phone'] ?? null,
            ],
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => $request->has('is_active'),
        ];

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('council-members', 'public');
        }

        CouncilMember::create($data);

        return redirect()->route('council-members.index')
            ->with('success', "Anggota dewan berhasil ditambahkan! Akun login: {$validated['contact_email']} / password: {$defaultPassword}");
    }

    public function show(CouncilMember $councilMember)
    {
        $councilMember->loadCount('activities');

        $activities = $councilMember->activities()
            ->with('media')
            ->published()
            ->paginate(10);

        $stats = [
            'total' => $councilMember->activities()->count(),
            'monthly' => $councilMember->monthly_activities,
            'media' => $councilMember->total_media,
        ];

        return view('council.show', compact('councilMember', 'activities', 'stats'));
    }

    public function edit(CouncilMember $councilMember)
    {
        return view('council.edit', compact('councilMember'));
    }

    public function update(Request $request, CouncilMember $councilMember)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'bio' => 'nullable|string',
            'education' => 'nullable|array',
            'education.*' => 'string',
            'experience' => 'nullable|array',
            'experience.*' => 'string',
            'contact_email' => 'nullable|email',
            'contact_phone' => 'nullable|string',
            'photo' => 'nullable|image|max:5120',
            'sort_order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);

        $data = [
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'position' => $validated['position'],
            'bio' => $validated['bio'] ?? null,
            'education' => array_filter($validated['education'] ?? []),
            'experience' => array_filter($validated['experience'] ?? []),
            'contact_info' => [
                'email' => $validated['contact_email'] ?? null,
                'phone' => $validated['contact_phone'] ?? null,
            ],
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => $request->has('is_active'),
        ];

        if ($request->hasFile('photo')) {
            // Delete old photo
            if ($councilMember->photo) {
                Storage::disk('public')->delete($councilMember->photo);
            }
            $data['photo'] = $request->file('photo')->store('council-members', 'public');
        }

        $councilMember->update($data);

        return redirect()->route('council-members.show', $councilMember)
            ->with('success', 'Profil anggota dewan berhasil diperbarui.');
    }

    public function destroy(CouncilMember $councilMember)
    {
        if ($councilMember->photo) {
            Storage::disk('public')->delete($councilMember->photo);
        }

        $councilMember->delete();

        return redirect()->route('council-members.index')
            ->with('success', 'Anggota dewan berhasil dihapus.');
    }
}
