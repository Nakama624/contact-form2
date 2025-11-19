<?php

namespace App\Http\Controllers;

use App\Http\Requests\CategoryRequest;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    //一覧を表示
    public function index()
    {
        $categories = Category::all();

        return view('category', compact('categories'));
    }
    //カテゴリを保存する
    public function store(CategoryRequest $request)
    {
        $category = $request->only(['name']);
        Category::create($category);
        return redirect('/categories') -> with('message','カテゴリを作成しました');
    }

    //カテゴリを更新する
    public function update(CategoryRequest $request)
    {
        $category = $request->only(['name']);
        Category::find($request->id)->update($category);
        return redirect('/categories') -> with('message','カテゴリを更新しました');
    }
    // 削除
    public function destroy(Request $request){
        Category::find($request->id)->delete();

        return redirect('/categories')->with('message', 'カテゴリを削除しました');
    }


}

