<?php

namespace Database\Seeders;

use App\Models\LandingGallery;
use Illuminate\Database\Seeder;

class LandingGallerySeeder extends Seeder
{
    public function run(): void
    {
        // Data from official Instagram Embed codes provided by user
        $galleries = [
            [
                'caption' => 'Bolone Danang - View this post on Instagram',
                'image_path' => 'https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?auto=format&fit=crop&w=600&q=80', // Fallback cover
                'instagram_url' => 'https://www.instagram.com/p/DUZi8xej4-l/',
                'likes' => 150,
                'order' => 1,
                'is_active' => true,
            ],
            [
                'caption' => 'DPD GERINDRA DIY - View this post on Instagram',
                'image_path' => 'https://images.unsplash.com/photo-1577962917302-cd874c4e31d2?auto=format&fit=crop&w=600&q=80',
                'instagram_url' => 'https://www.instagram.com/p/DUNVgZrib3F/',
                'likes' => 240,
                'order' => 2,
                'is_active' => true,
            ],
            [
                'caption' => 'DPD GERINDRA DIY - Reel',
                'image_path' => 'https://images.unsplash.com/photo-1593113598332-cd288d649433?auto=format&fit=crop&w=600&q=80',
                'instagram_url' => 'https://www.instagram.com/reel/DS7yZ8Oid0M/',
                'likes' => 310,
                'order' => 3,
                'is_active' => true,
            ],
            [
                'caption' => 'Bolone Danang - View this post on Instagram',
                'image_path' => 'https://images.unsplash.com/photo-1556761175-4b46a572b786?auto=format&fit=crop&w=600&q=80',
                'instagram_url' => 'https://www.instagram.com/p/DS7qszFD6oy/',
                'likes' => 180,
                'order' => 4,
                'is_active' => true,
            ],
            [
                'caption' => 'Fraksi Partai Gerindra - View this post on Instagram',
                'image_path' => 'https://images.unsplash.com/photo-1576091160550-2173dba999ef?auto=format&fit=crop&w=600&q=80',
                'instagram_url' => 'https://www.instagram.com/p/DSrL1pcE_6T/',
                'likes' => 120,
                'order' => 5,
                'is_active' => true,
            ],
            [
                'caption' => 'DPD GERINDRA DIY - View this post on Instagram',
                'image_path' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=600&q=80',
                'instagram_url' => 'https://www.instagram.com/p/DSrDtZRCTl7/',
                'likes' => 200,
                'order' => 6,
                'is_active' => true,
            ],
            [
                'caption' => 'DPD GERINDRA DIY - Reel',
                'image_path' => 'https://images.unsplash.com/photo-1523580494863-6f3031224c94?auto=format&fit=crop&w=600&q=80',
                'instagram_url' => 'https://www.instagram.com/reel/DSHRxIPCa4p/',
                'likes' => 350,
                'order' => 7,
                'is_active' => true,
            ],
            [
                'caption' => 'Fraksi Partai Gerindra - View this post on Instagram',
                'image_path' => 'https://images.unsplash.com/photo-1626224583764-f87db24ac4ea?auto=format&fit=crop&w=600&q=80',
                'instagram_url' => 'https://www.instagram.com/p/DRyWjFfk0HE/',
                'likes' => 400,
                'order' => 8,
                'is_active' => true,
            ],
            [
                'caption' => 'DPD GERINDRA DIY - View this post on Instagram',
                'image_path' => 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?auto=format&fit=crop&w=600&q=80',
                'instagram_url' => 'https://www.instagram.com/p/DRlvpoQiZ6e/',
                'likes' => 521,
                'order' => 9,
                'is_active' => true,
            ],
        ];

        foreach ($galleries as $gallery) {
            LandingGallery::updateOrCreate(
                ['instagram_url' => $gallery['instagram_url']], // Update by URL to avoid dupes with old captions
                $gallery
            );
        }
    }
}
