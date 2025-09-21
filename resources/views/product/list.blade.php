@extends('layouts.app')

@section('content')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <div class="card">
        <div class="card-header">
    <h1>Product List </h1>
    @if (Session::has('success'))
      <span class="alert alert-success " role="alert"">{{Session::get('success')}}</span>
    
    @endif
    @if (Session::has('error')){
      <span>{{Session::get('error')}}</span>
    }
    @endif
  
    <div class="row">
        <div class="col-6 ">
            <form class="d-flex" role="search" action="{{route('product.index')}}" method="GET">
                                    @csrf
                                    <input class="form-control me-2" name="search" type="search" placeholder="Search"
                                        aria-label="Search">
                                    <button class="btn btn-outline-success" type="submit">Search</button>
            </form>
        </div>
        <div class="col-6 ">
           <button class="float-end">
            <a href="/product/create" class="btn-primary ">Thêm sản phẩm</a>
            </button> 
        </div>
    </div>
    <table class="table">
  <thead>
    <tr>
    <th>#</th>
      <th>Product Name</th>
      <th>Description</th>
      <th>Quantity</th>
      <th>Category</th>
    </tr>
  </thead>
  <tbody>

    @forelse ( $products as $product )
    <tr>
      <td>{{ $loop->iteration }}</td>
      <td>{{ $product->product_name }}</td>
      <td>{{ $product->product_description }}</td>
      <td>{{ $product->product_quantity }}</td>
      <td>{{ $product->category->name ?? 'N/A' }}</td>
      <td class="btn-primary"><a href="/edit-product/{{$product->product_id}}">Edit</a></td>
    </tr>
    @empty 
    <tr>
        <td colspan="5" class="text-center">No products found</td>
    </tr>
    @endforelse()

  </tbody>
</table>
{{$products->links()}}
</div>
</div>
</body>
</html>
@endsection