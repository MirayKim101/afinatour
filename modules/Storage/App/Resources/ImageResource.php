<?php

namespace Modules\Storage\App\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ImageResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $folderName = strtolower(class_basename($this->imageable_type));
        $directUrl = request()->getSchemeAndHttpHost() . '/storage/images/' . $folderName . '/' . $this->name;

        return [
            'id' => $this->id,
            'group' => $this->group,
            'prefix' => $this['prefix'],
            'full' => $this->getFull(),
            'preview' => $this->getPreview(),
            'full1' => $directUrl,
            'preview1' => $directUrl,
        ];
    }
}
