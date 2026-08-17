<?php

namespace Modules\Gallery\App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use Modules\Gallery\App\Models\Gallery;
use Modules\Gallery\App\Models\GalleryImage;

class GalleryComponent extends Component
{
    protected int $limit;

    /**
     * Create a new component instance.
     */
    public function __construct(int $limit = 5)
    {
        $this->limit = $limit;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('gallery::components.gallery-component', [
            'galleryImage' => GalleryImage::limit($this->limit)->get(),
            'gallery' => Gallery::limit($this->limit)->get(),
        ]);
    }
}
