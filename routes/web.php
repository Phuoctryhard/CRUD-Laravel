<?php

use App\Http\Controllers\CategoriesController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FoodsController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\ProductController;
use Doctrine\DBAL\Schema\Index;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/product',[ProductController::class,'index'])->name('product.index');

Route::get('/product/create',[ProductController::class,'create'])->name('product.create');
Route::post('/store-product',[ProductController::class,'store'])->name('product.store');


Route::get('/deleted-products',[ProductController::class,'trashedProducts']);
Route::get('/', function () {
    // return view('welcome');
   // return env('MY_NAME');
   return "Trang chủ Ngô Đình Phước";
})->name('home');

Route::get('/show-product/{id}',[ProductController::class,'show'])->name('product.show');
Route::get('/edit-product/{id}',[ProductController::class,'edit'])->name('product.edit');

Route::post('/update-product/{id}',[ProductController::class,'update'])->name('product.update');

Route::delete('/destroy-product/{id}',[ProductController::class,'destroy'])->name('product.destroy');
Route::get('/show-trashed-product/{id}',[ProductController::class,'showTrashed'])->name('trashed.show');

Route::get('/deleted-products',[ProductController::class,'trashedProducts'])->name('product.trashed');
Route::put('restore-product/{id}',[ProductController::class,'restoreProduct'])->name('product.restore');
Route::delete('delete-product/{id}',[ProductController::class,'destroyProduct'])->name('product.delete');
// return a string 
// Route::get('/users',function(){
//     return "Anh yêu em vy";
// });
// // response an array 

// Route::get('/array',function(){
//     return response()->json(['id', 'name','Phở']);
// });

// // assosiative array
// // object == assosiative array
// Route::get('/foods',function(){
//     return response()->json([
//         ['id' => 1, 'name' => 'Phở'],
//         ['id' => 2, 'name' => 'Bún chả'],
//         ['id' => 3, 'name' => 'Cơm tấm'],
//     ]);
// });
// // return  object 
// Route::get('/aboutMe',function(){
//     return response()->json([
//         "name"=>"Ngô Đình Phước",
//         "age" =>"ahihi"
//     ]);
// });
// // response a anothor request  = ridirect 
// Route::get('/something',function(){
//     return redirect('/');
// });
// // redirect to foot
// // Route::resource('/food',[FoodsController::class,'index']);
// Route::get('/food',[FoodsController::class,'index']);
// Route::get('/food/create',[FoodsController::class,'create']);
// Route::redirect('/name','aboutMe','303');

// // Thêm middeware checkloginAdmin
// Route::middleware('auth.admin')->prefix('/admin')->group(function(){
//     Route::get('/profile',function(){
//         return "Profile admin";
//     });
//      Route::get('/',function(){
//         return "getMe";
//     });
//     Route::prefix('/product')->middleware('auth.admin.product')->group(function(){
//         Route::get('/getProduct',function(){
//             return "get product";
//         });
//           Route::get('/',function(){
//             return "get a product";
//         });
        
//     });
//     Route::get('/dashboard',[DashboardController::class,'index']);
// });

// // tham số 


// // category 
// Route::prefix('categories')->group(function(){
  
//     // xóa chuyên mục
//     Route::get('/delete/{id}',[CategoriesController::class,'deleteCategory']);
//     Route::get('/',[CategoriesController::class,'index']);
//     Route::get('add',[CategoriesController::class,'addCategory']);
//     Route::get('/{id}',[CategoriesController::class,'getCategory']);
//     // hiển thị form add dữ liệu 
//     // xử lí thêm chuyên mục 
//      Route::post('add',[CategoriesController::class,'handlecreateCategory']);
    
//     // cập nhật chuyên mục
//     Route::put('/update',[CategoriesController::class,'updateCategory']);
    
//     });

