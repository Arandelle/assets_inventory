<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Inventory;

class CategoryItemController extends Controller
{
    
    public function show(Category $category)
    {

        $category_list = Inventory::where('category_id', $category->id )->whereNull('deleted_at')->get();

        return view('filament.pages.category-details', compact('category_list'));
    }

}
