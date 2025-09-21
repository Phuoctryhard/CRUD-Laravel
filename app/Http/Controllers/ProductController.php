<?php

namespace App\Http\Controllers;

use App\Models\Categories;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    //
    public function index(Request $request){
        //khởi tạo query builder
        $products = Product::all() ;
    // $products = Product::all();
        $query = Product::query();
        //where, orderBy,
        //Ví dụ: /products?search=phone
        if(request()->has("search") && $request->search){
            //thêm điều kiện tìm kiếm theo tên hoặc mô tả:
            $query = $query->where("product_name","like","%".$request->search."%")
                        ->orWhere('product_description', 'like', "%".$request->search."%");
        }
    //latest() → sắp xếp theo cột created_at giảm dần (mới nhất lên đầu)
    // paginate(8) → phân trang, mỗi trang 8 sản phẩm
    $products = $query->latest()->paginate(4);


        return view('product.list',compact('products'));
    }

     public function create(Request $request){
        // dd($request);
        // $products = Product::all() ;
        // return view('product.list',compact('products'));
        $categories = Categories::All();
       
        return view('product.create',compact("categories"));
    }
    public function store(Request $request){
        // validate 
        //Nếu hợp lệ,mảng dữ liệu đã validated → gán $validated
            $validated = $request->validate([
            'product_description' => 'required|string',
            'product_name'     => 'required|string',   // nếu muốn bắt buộc
            'product_quantity' => 'required|numeric',
            'category_id'      => 'required',
            'image'            => 'nullable|image|mimes:jpg,png',
        ]);

        // xử lí file 
        if($request->hasFile('image')){
            // Lưu file và lấy url 
            // lưu trong store 
         $validated["image"] = $request->file("image")->store("products","public");
        }
        Product::create($validated);
        // dd( $validated);
        return redirect()->route('product.index')->with('success','Tạo thành công');
    }
        public function edit($id){
            //$product = Product::where('product_id', $id)->first();
            $product = Product::find($id); // sẽ tìm product_id = 5
            $categories = Categories::all();
            return view("product.edit",compact("product","categories","id"));
        }
          public function update(Request $request, $id){
                $validated = $request->validate([
                          'product_description' => 'required|string',
                        'product_name'     => 'required|string',   // nếu muốn bắt buộc
                        'product_quantity' => 'required|numeric',
                        'category_id'      => 'required',
                        'image'            => 'nullable|image|mimes:jpg,png',
                ]);

                if ($request->hasFile("image")) {
                    if($request->image && Storage::disk("public")->exists($request->image)){
                        Storage::disk("public")->delete($request->image);
                    }
                    $validated["image"] = $request->file("image")->store("products","public");
                }

                Product::find($id)->update($validated);

                return redirect()->route("product.index")->with("success","product updated successfully!");
        }

    
}
