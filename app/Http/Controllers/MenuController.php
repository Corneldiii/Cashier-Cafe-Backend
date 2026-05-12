<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;
class MenuController extends Controller
{
    public function index(){
        $allMenus = Menu::all();
        return response() -> json($allMenus);
    }

    public function category(Request $request){
        $categoryMenu = Menu::where('category',$request->categoryName)->get();
        return response()-> json($categoryMenu);
    }

}
