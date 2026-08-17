<?php

namespace Modules\Storage\App\Controllers\Admin;

use App\Http\Controllers\Controller;
use Galtsevt\LaravelStorage\App\Models\Image;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Modules\Storage\App\Requests\Image\{ResizeImageRequest, SortImagesRequest, UploadImageRequest};
use Modules\Storage\App\Resources\ImageResource;
use Modules\Storage\App\Services\ImageService;

class ImageController extends Controller
{
    public function upload(UploadImageRequest $request, ImageService $imageService): ImageResource
    {
        $data = $request->validated();

        if (isset($data['imageable_type']) && isset($data['imageable_id']) && isset($data['group'])) {
            $oldImages = Image::where([
                'imageable_type' => $data['imageable_type'],
                'imageable_id' => $data['imageable_id'],
                'group' => $data['group'],
            ])->get();

            foreach ($oldImages as $oldImage) {
                $oldImage->delete();
            }
        }

        return new ImageResource($imageService->upload($data));
    }

    public function crop(Image $image, ResizeImageRequest $request, ImageService $imageService): ImageResource
    {
        return new ImageResource($imageService->crop($image, $request->validated()));
    }

    public function sort(SortImagesRequest $request, ImageService $imageService): AnonymousResourceCollection
    {
        return ImageResource::collection($imageService->sort($request->validated()));
    }

    public function destroy(Image $image): \Illuminate\Http\JsonResponse
    {
        return response()->json([
            'success' => $image->delete(),
        ]);
    }

    public function getByPrefix(): \Illuminate\Http\JsonResponse
    {
        $prefix = request('prefix');
        $image = Image::getImageByPrefix($prefix);

        return response()->json([
            'data' => $image ? new ImageResource($image) : null
        ]);
    }
}
