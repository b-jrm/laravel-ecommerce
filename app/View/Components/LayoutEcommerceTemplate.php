<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

use Illuminate\Support\Facades\DB;

use App\Models\Category;

use App\Traits\CJDropshipping;
use App\Traits\Treatment;

class LayoutEcommerceTemplate extends Component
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
        $categories = array();
        // dd(public_path('assets/banners').' => '.storage_path('app/banners'));

        $DBCategories = Category::select('category_id','name')->whereNull('belongs_to')->get();
        foreach($DBCategories as $i => $category){
            $cat = new \stdClass;
            $cat->id = $category->category_id;
            // $DBCategories[$i]['name'] = $category->name;
            $cat->name = $category->name;
            $cat->list = [];

            $DBSUBCategories = Category::select('category_id','name')->where('belongs_to', $category->category_id)->get();
            foreach($DBSUBCategories as $i => $subcategory){
                $subcat = new \stdClass;
                $subcat->id = $subcategory->category_id;
                // $DBCategories[$i]['name'] = $category->name;
                $subcat->name = $subcategory->name;
                $subcat->list = [];

                $cat->list[] = $subcat;
                unset($subcat);
            };

            $categories[] = $cat;
            unset($cat);
        };

        $CJCategories = CJDropshipping::getCategories();
        // dd($CJCategories);
        foreach($CJCategories as $i => $category){
            // dd($category);
            $cat = new \stdClass;
            $cat->id = $category->id;
            // $DBCategories[$i]['name'] = $category->name;
            $cat->name = $category->name;
            $cat->list = $category->list;
            $categories[] = $cat;
            unset($cat);
        };

        // dd($categories);

        // if( !empty($CJCategories) ) array_merge($CJCategories);
        // $CJCategories = null;
        // dd($CJCategories);
        // Categories from CJDropshipping
        // if( !empty($CJCategories['data']) ){
        //     Treatment::categories($categories, $CJCategories['data'], [
        //         'categoryFirstId' => 'id', 
        //         'categoryFirstName' => 'name', 
        //         'categoryFirstList' => [
        //             'categorySecondId' => 'id',
        //             'categorySecondName' => 'name',
        //             'categorySecondList' => [
        //                 'categoryId' => 'id',
        //                 'categoryName' => 'name',
        //             ]
        //         ]
        //     ]);
        // }

        // dd($categories);
        return view('templates.ecommerce.layout', compact('categories'));
    }
}
