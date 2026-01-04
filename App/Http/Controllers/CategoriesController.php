<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class CategoriesController extends Controller
{
    public function create(Request $request)
    {
        Category::insert([
            'name' => $request->name,
            'created_by' => '',
        ]);

        return redirect('/admin');
    }
       public function del_category(Request $request)
    {
        $category= new  Category();
      $category = Category::find($request->id);
      $category->delete();
      return redirect('/admin');
    }
}
