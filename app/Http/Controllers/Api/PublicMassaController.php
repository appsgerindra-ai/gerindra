<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Massa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class PublicMassaController extends Controller
{
    /**
     * Handle public registration for Kader.
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'nik' => 'required|string|size:16|unique:massa,nik',
            'nama_lengkap' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:L,P',
            'tempat_lahir' => 'nullable|string|max:100',
            'tanggal_lahir' => 'nullable|date',
            'no_hp' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'alamat' => 'required|string',
            'province_id' => 'nullable|exists:provinces,id',
            'regency_id' => 'nullable|exists:regencies,id',
            'district_id' => 'nullable|exists:districts,id',
            'village_id' => 'nullable|exists:villages,id',
            'foto_ktp' => 'required|image|max:5120', // 5MB Max
        ]);

        // Default values for new registration
        $data = collect($validated)->except(['foto_ktp'])->toArray();
        $data['kategori_massa'] = 'Simpatisan';
        $data['status'] = 'inactive'; // Pending Verification
        
        // Handle File Upload
        if ($request->hasFile('foto_ktp')) {
            $path = $request->file('foto_ktp')->store('massa/ktp', 'public');
            $data['foto'] = $path;
        }

        // Create Record
        $massa = Massa::create($data);

        // Dispatch Geocoding (if address provided)
        if (class_exists(\App\Jobs\GeocodeAddressJob::class)) {
             \App\Jobs\GeocodeAddressJob::dispatch($massa->id);
        }

        // TODO: Send WhatsApp Notification (Queue)

        return response()->json([
            'success' => true,
            'message' => 'Pendaftaran berhasil diterima. Data Anda sedang dalam proses verifikasi.',
            'data' => [
                'id' => $massa->id,
                'nik' => $massa->nik,
                'nama' => $massa->nama_lengkap,
                'status' => 'pending'
            ]
        ], 201);
    }
}
