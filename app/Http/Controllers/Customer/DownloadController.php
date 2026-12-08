<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\DownloadableAsset;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DownloadController extends Controller
{
    /** Signed, expiring link + owner check + paid order. Files live on the private disk. */
    public function show(DownloadableAsset $asset): StreamedResponse
    {
        $this->authorize('download', $asset->order);
        abort_unless(Storage::disk('local')->exists($asset->path), 404);
        $asset->increment('download_count');

        return Storage::disk('local')->download($asset->path, $asset->label.'.'.pathinfo($asset->path, PATHINFO_EXTENSION));
    }
}
