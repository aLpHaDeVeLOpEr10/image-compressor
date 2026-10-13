<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreContentImageRequest;
use App\Support\ContentImage;
use Illuminate\Http\JsonResponse;

class ContentImageController extends Controller
{
    /**
     * Store an image uploaded from an Image content field. The editor puts the returned path in the field's value.
     */
    public function __invoke(StoreContentImageRequest $request): JsonResponse
    {
        $path = $request->file('image')->store(ContentImage::DIRECTORY, 'public');

        return response()->json(['path' => $path, 'url' => ContentImage::url($path)]);
    }
}
