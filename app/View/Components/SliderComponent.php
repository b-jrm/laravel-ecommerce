<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

use App\Models\Product;

use App\Traits\Product as TraitProduct;

use App\Traits\CJDropshipping;

class SliderComponent extends Component
{
    use TraitProduct;

    public $products;
    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        
        $this->products = [];
        $DBProducts = Product::where('active', 1)->get();
        
        foreach($DBProducts as $p => $product){

            $this->products[$p] = $product;
            $this->products[$p]->gallery = TraitProduct::gallery(['sku' => $product->sku]);
            if(count($this->products[$p]->gallery)) $this->products[$p]->image = $product->gallery[0];

        }

        $CJProducts = CJDropshipping::getProductsV2();
        // dd($CJProducts);
        
        $this->products = array_merge($this->products, $CJProducts);
        // dd($this->products);
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.slider-component', [ 'products' => $this->products ]);
    }
}
