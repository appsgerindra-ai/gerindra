<?php

namespace App\Http\Controllers;

use App\Models\CouncilActivity;
use App\Models\CouncilActivityMedia;
use App\Models\CouncilMember;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CouncilActivityController extends Controller
{
    public function index(Request $request)
    {
        $query = CouncilActivity::with(['member', 'media', 'creator'])
            ->latest('activity_date');

        // Filters
        if ($request->filled('member')) {
            $query->where('council_member_id', $request->member);
        }
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('month')) {
            $query->whereMonth('activity_date', $request->month);
        }
        if ($request->filled('year')) {
            $query->whereYear('activity_date', $request->year);
        }
        if ($request->filled('search')) {
            $query->where('title', 'like', "%{$request->search}%");
        }

        $activities = $query->paginate(15)->withQueryString();

        // Summary stats
        $stats = [
            'total' => CouncilActivity::count(),
            'this_month' => CouncilActivity::whereMonth('activity_date', now()->month)
                ->whereYear('activity_date', now()->year)->count(),
            'published' => CouncilActivity::where('status', 'published')->count(),
            'draft' => CouncilActivity::where('status', 'draft')->count(),
        ];

        $members = CouncilMember::ordered()->get(['id', 'name']);
        $categories = CouncilActivity::CATEGORIES;

        return view('council.activities.index', compact('activities', 'stats', 'members', 'categories'));
    }

    public function create(CouncilMember $councilMember)
    {
        $categories = CouncilActivity::CATEGORIES;
        return view('council.activities.create', compact('councilMember', 'categories'));
    }

    public function store(Request $request, CouncilMember $councilMember)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'activity_date' => 'required|date',
            'activity_time' => 'nullable|date_format:H:i',
            'location' => 'required|string|max:255',
            'category' => 'required|string|in:' . implode(',', array_keys(CouncilActivity::CATEGORIES)),
            'status' => 'nullable|in:draft,published',
            'media' => 'nullable|array|max:20',
            'media.*' => 'file|mimes:jpg,jpeg,png,webp,mp4,mov|max:20480', // 20MB per file
            'captions' => 'nullable|array',
            'captions.*' => 'nullable|string|max:255',
        ]);

        $activity = $councilMember->activities()->create([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'activity_date' => $validated['activity_date'],
            'activity_time' => $validated['activity_time'] ?? null,
            'location' => $validated['location'],
            'category' => $validated['category'],
            'status' => $validated['status'] ?? 'published',
            'created_by' => auth()->id(),
        ]);

        // Handle media uploads
        if ($request->hasFile('media')) {
            foreach ($request->file('media') as $index => $file) {
                $path = $file->store('council-activities/' . $activity->id, 'public');
                $extension = strtolower($file->getClientOriginalExtension());
                $mediaType = in_array($extension, ['mp4', 'mov', 'avi', 'webm']) ? 'video' : 'photo';

                CouncilActivityMedia::create([
                    'council_activity_id' => $activity->id,
                    'file_path' => $path,
                    'media_type' => $mediaType,
                    'caption' => $validated['captions'][$index] ?? null,
                    'sort_order' => $index,
                ]);
            }
        }

        return redirect()->route('council-members.show', $councilMember)
            ->with('success', 'Kegiatan berhasil ditambahkan.');
    }

    public function show(CouncilActivity $councilActivity)
    {
        $councilActivity->load(['member', 'media', 'creator']);
        return view('council.activities.show', compact('councilActivity'));
    }

    public function edit(CouncilActivity $councilActivity)
    {
        $councilActivity->load(['member', 'media']);
        $categories = CouncilActivity::CATEGORIES;
        return view('council.activities.edit', compact('councilActivity', 'categories'));
    }

    public function update(Request $request, CouncilActivity $councilActivity)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'activity_date' => 'required|date',
            'activity_time' => 'nullable|date_format:H:i',
            'location' => 'required|string|max:255',
            'category' => 'required|string|in:' . implode(',', array_keys(CouncilActivity::CATEGORIES)),
            'status' => 'nullable|in:draft,published',
            'media' => 'nullable|array|max:20',
            'media.*' => 'file|mimes:jpg,jpeg,png,webp,mp4,mov|max:20480',
            'captions' => 'nullable|array',
            'captions.*' => 'nullable|string|max:255',
            'delete_media' => 'nullable|array',
            'delete_media.*' => 'integer|exists:council_activity_media,id',
        ]);

        $councilActivity->update([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'activity_date' => $validated['activity_date'],
            'activity_time' => $validated['activity_time'] ?? null,
            'location' => $validated['location'],
            'category' => $validated['category'],
            'status' => $validated['status'] ?? 'published',
        ]);

        // Delete selected media
        if (!empty($validated['delete_media'])) {
            $mediaToDelete = CouncilActivityMedia::whereIn('id', $validated['delete_media'])->get();
            foreach ($mediaToDelete as $media) {
                Storage::disk('public')->delete($media->file_path);
                $media->delete();
            }
        }

        // Add new media
        if ($request->hasFile('media')) {
            $lastOrder = $councilActivity->media()->max('sort_order') ?? -1;
            foreach ($request->file('media') as $index => $file) {
                $path = $file->store('council-activities/' . $councilActivity->id, 'public');
                $extension = strtolower($file->getClientOriginalExtension());
                $mediaType = in_array($extension, ['mp4', 'mov', 'avi', 'webm']) ? 'video' : 'photo';

                CouncilActivityMedia::create([
                    'council_activity_id' => $councilActivity->id,
                    'file_path' => $path,
                    'media_type' => $mediaType,
                    'caption' => $validated['captions'][$index] ?? null,
                    'sort_order' => $lastOrder + $index + 1,
                ]);
            }
        }

        return redirect()->route('council-members.show', $councilActivity->member)
            ->with('success', 'Kegiatan berhasil diperbarui.');
    }

    public function destroy(CouncilActivity $councilActivity)
    {
        $member = $councilActivity->member;

        // Delete all media files
        foreach ($councilActivity->media as $media) {
            Storage::disk('public')->delete($media->file_path);
        }

        $councilActivity->delete();

        return redirect()->route('council-members.show', $member)
            ->with('success', 'Kegiatan berhasil dihapus.');
    }
}
