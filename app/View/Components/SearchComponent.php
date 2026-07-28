<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

use Illuminate\Support\Facades\DB;

use App\Models\Category;

use App\Traits\CJDropshipping;
use App\Traits\Treatment;

class SearchComponent extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        // $categories = array();
        // // dd(public_path('assets/banners').' => '.storage_path('app/banners'));
        // $DBCats = Category::select('category_id AS id','name')->get();

        // $DBCategories = [];
        // foreach($DBCats as $i => $category){
        //     $DBCategories[$i]['id'] = $category->id;
        //     $DBCategories[$i]['name'] = $category->name;
        // }

        return view('components.search-component');
    }
}
