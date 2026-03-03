<?php

namespace App\Console\Commands;

use App\Models\Massa;
use App\Services\MassaService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class RefixCoordinates extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'massa:refix-coordinates {--dry-run : Only show what would change without updating} {--force : Force update all records even if distance sort of matches} {--limit=100 : Process limit}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Re-geocode existing massa data using structured queries to fix discrepancies.';

    /**
     * Execute the console command.
     */
    public function handle(MassaService $massaService)
    {
        $dryRun = $this->option('dry-run');
        $force = $this->option('force');
        $limit = $this->option('limit');

        $this->info("Starting coordinate repair... " . ($dryRun ? "[DRY RUN]" : ""));

        // Fetch records that have coordinates (suspect or not, we check them all or filtered by outlier detection logic if we had one)
        // ideally we prioritize those where latitude is outside bounding box, but let's check a batch
        $query = Massa::query()
            ->with(['province', 'regency', 'district', 'village'])
            ->whereNotNull('latitude')
            ->orderBy('id', 'desc');
            
        if ($limit) {
            $query->limit($limit);
        }

        $records = $query->get();
        $bar = $this->output->createProgressBar(count($records));
        $bar->start();

        $updatedCount = 0;
        $skippedCount = 0;
        $failedCount = 0;

        foreach ($records as $massa) {
            
            // Prepare structured data for comparison/logging
            $originalLat = $massa->latitude;
            $originalLon = $massa->longitude;

            // Re-geocode using new logic
            // We can't use updateCoordinates directly because we want to compare first
            // So we expose logic or copy it slightly here for comparison
            
            $structuredData = [
                'street' => $massa->alamat,
                'city' => $massa->village?->name,
                'county' => $massa->district?->name,
                'state_district' => $massa->regency?->name,
                'state' => $massa->province?->name,
            ];

            // Use internal private method via reflection or just use the public method logic 
            // Since we modified updateCoordinates to use structured, we can just call geocodeAddress with array
            // Reflection is messy, let's assume geocodeAddress() public interface now accepts array (which we did)
            
            $newData = $massaService->geocodeAddress($structuredData);

            if (!$newData) {
                // Try simpler fallback if full structured failed (maybe too specific)
                 $simpleData = [
                    'city' => $massa->village?->name,
                    'county' => $massa->district?->name,
                    'state' => $massa->province?->name,
                ];
                $newData = $massaService->geocodeAddress($simpleData);
            }

            if ($newData) {
                $newLat = $newData['latitude'];
                $newLon = $newData['longitude'];

                // Calculate distance difference (Haversine simple approximation)
                $distance = $this->haversineGreatCircleDistance($originalLat, $originalLon, $newLat, $newLon);

                // If distance > 1km, it's a significant change
                if ($distance > 1000 || $force) {
                    if ($dryRun) {
                        $this->line("\n[CHANGE] ID: {$massa->id} | {$massa->nama_lengkap}");
                        $this->line("   Old: {$originalLat}, {$originalLon}");
                        $this->line("   New: {$newLat}, {$newLon} (Diff: " . round($distance/1000, 2) . "km)");
                        $this->line("   Address: {$massa->full_address}");
                    } else {
                        $massa->update([
                            'latitude' => $newLat,
                            'longitude' => $newLon,
                            'geocode_source' => 'refix_structured',
                            'geocoded_at' => now(),
                        ]);
                    }
                    $updatedCount++;
                } else {
                    $skippedCount++;
                }

            } else {
                $failedCount++;
                if ($dryRun) {
                     $this->error("\n[FAIL] Could not re-geocode ID: {$massa->id} - {$massa->full_address}");
                }
            }

            $bar->advance();
            // Rate limit
            usleep(500000); // 0.5s
        }

        $bar->finish();
        $this->newLine();
        $this->info("Done! Updated: $updatedCount, Skipped (Close enough): $skippedCount, Failed: $failedCount");
    }

    /**
     * Calculates the great-circle distance between two points, with
     * the Vincenty formula.
     * @return float Distance in meters
     */
    private function haversineGreatCircleDistance($latitudeFrom, $longitudeFrom, $latitudeTo, $longitudeTo, $earthRadius = 6371000)
    {
        $latFrom = deg2rad($latitudeFrom);
        $lonFrom = deg2rad($longitudeFrom);
        $latTo = deg2rad($latitudeTo);
        $lonTo = deg2rad($longitudeTo);

        $latDelta = $latTo - $latFrom;
        $lonDelta = $lonTo - $lonFrom;

        $angle = 2 * asin(sqrt(pow(sin($latDelta / 2), 2) +
        cos($latFrom) * cos($latTo) * pow(sin($lonDelta / 2), 2)));
        
        return $angle * $earthRadius;
    }
}
