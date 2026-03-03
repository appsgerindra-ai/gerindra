<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LandingLeaderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $leaders = \App\Models\LandingLeader::orderBy('order')->orderBy('type')->get();
        return view('landing.leaders.index', compact('leaders'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('landing.leaders.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(\Illuminate\Http\Request $request)
    {
        $request->validate([
            'name' => 'required',
            'position' => 'required',
            'type' => 'required|in:dpd,dpc,wing',
            'image' => 'nullable|image|max:2048',
        ]);

        $data = $request->except('image');
        
        if ($request->hasFile('image')) {
             $path = $request->file('image')->store('landing/leaders', 'public');
             $data['image_path'] = '/storage/' . $path;
        }

        // Handle JSON fields
        if ($request->has('education')) {
            $data['education'] = json_decode($request->input('education'), true);
        }
        if ($request->has('experience')) {
            $data['experience'] = json_decode($request->input('experience'), true);
        }

        $leader = \App\Models\LandingLeader::create($data);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Data pemimpin berhasil ditambahkan',
                'data' => $leader
            ]);
        }

        return redirect()->route('landing-leaders.index')->with('success', 'Data pemimpin berhasil ditambahkan');
    }

    // ... show, edit ...

    public function update(\Illuminate\Http\Request $request, \App\Models\LandingLeader $landing_leader)
    {
         $request->validate([
            'name' => 'required',
            'position' => 'required',
            'type' => 'required|in:dpd,dpc,wing',
            'image' => 'nullable|image|max:2048',
        ]);

        $data = $request->except(['image', '_token', '_method']);

        if ($request->hasFile('image')) {
             $path = $request->file('image')->store('landing/leaders', 'public');
             $data['image_path'] = '/storage/' . $path;
        }

        // Handle JSON fields
        if ($request->has('education')) {
            $data['education'] = json_decode($request->input('education'), true);
        }
        if ($request->has('experience')) {
            $data['experience'] = json_decode($request->input('experience'), true);
        }

        $landing_leader->update($data);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Data pemimpin berhasil diperbarui',
                'data' => $landing_leader->fresh()
            ]);
        }

        return redirect()->route('landing-leaders.index')->with('success', 'Data pemimpin berhasil diperbarui');
    }

    public function destroy(\App\Models\LandingLeader $landing_leader)
    {
        $landing_leader->delete();

        if (request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Data pemimpin berhasil dihapus'
            ]);
        }

        return redirect()->route('landing-leaders.index')->with('success', 'Data pemimpin berhasil dihapus');
    }
}
