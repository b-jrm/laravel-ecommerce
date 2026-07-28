<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

use App\Traits\Content;

class CarouselComponent extends Component
{

    use Content;

    protected $banners;

    public function __construct()
    {
        $this->banners = Content::files('banners', [
            'banner-1',
            'banner-2',
            'banner-3',
            'banner-4',
            'banner-5',
        ]);
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        // dd($this->banners);
        return view('components.carousel-component', [ 'images' => $this->banners ]);
    }

}
