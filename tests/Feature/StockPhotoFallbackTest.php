<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Craft;
use App\Models\Culinary;
use App\Models\Culture;
use App\Models\Destination;
use App\Models\Event;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class StockPhotoFallbackTest extends TestCase
{
    public function test_content_uses_local_illustration_photos_when_no_upload_exists(): void
    {
        $photos = [
            [Culinary::class, 'kopi-gayo'],
            [Culinary::class, 'terong-belanda-gayo'],
            [Culinary::class, 'asam-pedah'],
            [Culinary::class, 'lepat-gayo'],
            [Culture::class, 'tari-saman'],
            [Culture::class, 'didong'],
            [Culture::class, 'tari-guel'],
            [Culture::class, 'kerawang-gayo'],
            [Destination::class, 'danau-laut-tawar'],
            [Destination::class, 'pantan-terong'],
            [Destination::class, 'bur-telege'],
            [Destination::class, 'loyang-koro'],
            [Destination::class, 'perkebunan-kopi-gayo'],
            [Craft::class, 'sulaman-kerawang-gayo'],
            [Craft::class, 'tas-motif-gayo'],
            [Craft::class, 'kain-tradisional-gayo'],
            [Craft::class, 'cendera-mata-khas-gayo'],
            [Article::class, 'mengenal-masyarakat-gayo'],
            [Article::class, 'kopi-dan-dapur-gayo'],
            [Event::class, 'festival-budaya-gayo-contoh'],
            [Event::class, 'pameran-kerajinan-gayo-contoh'],
        ];

        foreach ($photos as [$model, $slug]) {
            $item = new $model;
            $item->slug = $slug;

            $this->assertSame(asset('images/'.$item->getTable().'/'.$slug.'.jpg'), $item->image_url);
        }
    }

    public function test_uploaded_photo_keeps_priority_over_stock_illustration(): void
    {
        $item = new Culinary;
        $item->slug = 'kopi-gayo';
        $item->image = 'uploads/culinary/custom.jpg';

        $this->assertSame(Storage::disk('public')->url('uploads/culinary/custom.jpg'), $item->image_url);
    }
}
