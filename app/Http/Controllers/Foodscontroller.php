<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\food;
class Foodscontroller extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    //
    public function index()
    {
        //  //  return "Hello from FoodsController!";

        // $products = ["Cơm gà", "Phở bò", "Bún chả"];
        // return view('foods.Food',[
        //     "products"=>$products
        // ]);

        // mảng object 

        // $products = [
        //     ["id" => 1, "name" => "Cơm gà", "price" => 35000],
        //     ["id" => 2, "name" => "Cơm gà", "price" => 35000],
        // ];
        $foods = food::all();

        return view('foods.Food',[
            'products'=>$foods
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    // hiển thị form sản phẩm
    public function create()
    {
        //
        return "Create";
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */ 
    // xử lí thêm sản phẩm POST
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    // get 1sp
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
