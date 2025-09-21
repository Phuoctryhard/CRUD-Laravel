<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CategoriesController extends Controller
{
    public function __construct() {
    
    }
    // hiển thị danh sách 
    public function index() {
        return view("client.categories.List");
    }
    // Lấy ra chuyên mục theo id để edit 
    public function getCategory($id) {
        return "Chi tiết mục lục " .$id;
    }
    // POST // submit sửa categories
    public function updateCategory($id) {
        return "Update";
    }

    //show form add data 
    public function addCategory() {
        return view("client/categories/add");  
    }

    // POST 
    public function handlecreateCategory() {
        return "Submit form add ";
    }
    // delete 
    public function deleteCategory(Request $request, $id) {
        // dd($request);
        // echo($request->getRequestUri());
        // echo "</br>";
        // echo($request->getMethod());
        echo($request->path());
       

        echo $request->host();
        echo "</br>";
        echo $request->httpHost();
        echo "</br>";
        echo $request->schemeAndHttpHost();


        // Lấy nguyên giá trị Authorization header
        $authHeader = $request->header('Authorization');
        // "Bearer abc123xyz"

        // Lấy riêng token (Laravel hỗ trợ sẵn)
        $token = $request->bearerToken(); 
        // "abc123xyz"

        // Xác thực yêu cầu = is
        // if ($request->is('categories/*')) {
        //     return 'permission';
        // }
        //isMethod
        dd($request->query('name'));
        $a = request('name');
        dd($a);
        // dd($request->all('age'));
        return "Xóa" .$id;

    }
}
