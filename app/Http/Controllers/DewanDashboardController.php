<?php

namespace App\Http\Controllers;

use App\Models\CouncilMember;
use App\Models\CouncilActivity;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class DewanDashboardController extends Controller
{
    /**
     * Dewan member's personal dashboard.
     */
    public function index()
    {
        $user = Auth::user();
        $member = $user->councilMember;

        if (!$member) {
            return redirect()->route('login')
                ->withErrors(['email' => 'Akun Anda belum terhubung dengan profil dewan.']);
        }

        // Stats
        $stats = [
            'total' => $member->activities()->count(),
            'monthly' => $member->activities()
                ->whereMonth('activity_date', now()->month)
                ->whereYear('activity_date', now()->year)
                ->count(),
            'media' => $member->total_media,
            'published' => $member->activities()->where('status', 'published')->count(),
        ];

        // Recent activities
        $recentActivities = $member->activities()
            ->with('media')
            ->latest('activity_date')
            ->limit(5)
            ->get();

        // Activity per month chart (last 6 months)
        $activityTrend = collect(range(5, 0))->map(function ($i) use ($member) {
            $date = now()->subMonths($i);
            return [
                'month' => $date->translatedFormat('M'),
                'count' => $member->activities()
                    ->whereMonth('activity_date', $date->month)
                    ->whereYear('activity_date', $date->year)
                    ->count(),
            ];
        });

        return view('dewan.dashboard', compact('member', 'stats', 'recentActivities', 'activityTrend'));
    }

    /**
     * Show dewan member's own profile.
     */
    public function profile()
    {
        $user = Auth::user();
        $member = $user->councilMember;

        if (!$member) {
            return redirect()->route('dewan.dashboard')
                ->with('error', 'Profil dewan tidak ditemukan.');
        }

        $stats = [
            'total' => $member->activities()->count(),
            'monthly' => $member->monthly_activities,
            'media' => $member->total_media,
        ];

        $activities = $member->activities()
            ->with('media')
            ->latest('activity_date')
            ->paginate(10);

        return view('dewan.profile', compact('member', 'stats', 'activities'));
    }

    /**
     * Show form to edit own profile.
     */
    public function editProfile()
    {
        $member = Auth::user()->councilMember;

        if (!$member) {
            return redirect()->route('dewan.dashboard');
        }

        return view('dewan.edit-profile', compact('member'));
    }

    /**
     * Update own profile.
     */
    public function updateProfile(Request $request)
    {
        $member = Auth::user()->councilMember;

        if (!$member) {
            return redirect()->route('dewan.dashboard');
        }

        $validated = $request->validate([
            'bio' => 'nullable|string|max:2000',
            'photo' => 'nullable|image|max:5120',
            'education' => 'nullable|array',
            'education.*' => 'string|max:255',
            'experience' => 'nullable|array',
            'experience.*' => 'string|max:255',
            'contact_info' => 'nullable|array',
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('council-members', 'public');
        }

        // Filter empty education/experience
        if (isset($validated['education'])) {
            $validated['education'] = array_values(array_filter($validated['education']));
        }
        if (isset($validated['experience'])) {
            $validated['experience'] = array_values(array_filter($validated['experience']));
        }

        $member->update($validated);

        return redirect()->route('dewan.profile')->with('success', 'Profil berhasil diperbarui.');
    }

    /**
     * Show dewan's own activity history with filters.
     */
    public function activities(Request $request)
    {
        $member = Auth::user()->councilMember;

        if (!$member) {
            return redirect()->route('dewan.dashboard');
        }

        $query = $member->activities()->with('media');

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }
        if ($request->filled('month')) {
            $query->whereMonth('activity_date', $request->month);
        }

        $activities = $query->latest('activity_date')->paginate(10);

        $categories = CouncilActivity::CATEGORIES;

        return view('dewan.activities', compact('member', 'activities', 'categories'));
    }

    /**
     * Create activity form for own profile.
     */
    public function createActivity()
    {
        $member = Auth::user()->councilMember;

        if (!$member) {
            return redirect()->route('dewan.dashboard');
        }

        $categories = CouncilActivity::CATEGORIES;

        return view('dewan.activity-create', compact('member', 'categories'));
    }

    /**
     * Store a new activity for the dewan member.
     */
    public function storeActivity(Request $request)
    {
        $member = Auth::user()->councilMember;

        if (!$member) {
            return redirect()->route('dewan.dashboard');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:5000',
            'category' => 'required|string|in:' . implode(',', array_keys(CouncilActivity::CATEGORIES)),
            'activity_date' => 'required|date',
            'activity_time' => 'nullable',
            'location' => 'required|string|max:255',
            'status' => 'in:draft,published',
            'media.*' => 'nullable|file|mimes:jpg,jpeg,png,webp,mp4,mov|max:20480',
        ]);

        $validated['council_member_id'] = $member->id;
        $validated['created_by'] = Auth::id();
        $validated['status'] = $validated['status'] ?? 'published';

        $activity = CouncilActivity::create($validated);

        // Upload media
        if ($request->hasFile('media')) {
            foreach ($request->file('media') as $index => $file) {
                $path = $file->store('council-activities/' . $activity->id, 'public');
                $isVideo = str_starts_with($file->getMimeType(), 'video/');

                $activity->media()->create([
                    'file_path' => $path,
                    'media_type' => $isVideo ? 'video' : 'photo',
                    'caption' => $request->input("captions.{$index}"),
                    'sort_order' => $index,
                ]);
            }
        }

        return redirect()->route('dewan.activities')->with('success', 'Kegiatan berhasil ditambahkan!');
    }

    /**
     * Show change password form.
     */
    public function changePassword()
    {
        return view('dewan.change-password');
    }

    /**
     * Update password.
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Password lama tidak sesuai.']);
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('dewan.dashboard')->with('success', 'Password berhasil diubah!');
    }
}
