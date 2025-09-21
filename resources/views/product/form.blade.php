{{-- <div class="mb-3">
    <label class="form-label">Product Name *</label>
    <input type="text" name="name" class="form-control" value="{{ old('name', $product->name ?? '') }}">
    @error('name')
        <span class="text-danger">{{ $message }}</span>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Description</label>
    <textarea name="description" class="form-control">{{ old('description', $product->description ?? '') }}</textarea>
    @error('description')
        <span class="text-danger">{{ $message }}</span>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Price *</label>
    <input type="number" name="price" step="0.01" class="form-control"
        value="{{ old('price', $product->price ?? '') }}">
    @error('price')
        <span class="text-danger">{{ $message }}</span>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Quantity *</label>
    <input type="number" name="quantity" class="form-control" value="{{ old('quantity', $product->quantity ?? '') }}">
    @error('quantity')
        <span class="text-danger">{{ $message }}</span>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Category</label>
    <select name="category_id" class="form-select">
        <option value="">{{ $product->category->name ?? 'Choose Category'}}</option>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}">{{ $category->name }}</option>
        @endforeach
    </select>
    @error('category_id')
        <span class="text-danger">{{ $message }}</span>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Status *</label>
    <select name="status" class="form-select">
        <option value="active" {{ (old('status', $product->status ?? '') == 'active') ? 'selected' : '' }}>Active</option>
        <option value="in-active" {{ (old('status', $product->status ?? '') == 'in-active') ? 'selected' : '' }}>Inactive
        </option>
    </select>
    @error('status')
        <span class="text-danger">{{ $message }}</span>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Product Image</label>
    <input type="file" name="image" class="form-control">
    @error('image')
        <span class="text-danger">{{ $message }}</span>
    @enderror
    @if (!empty($product->image))
        <img src="{{ asset('storage/' . $product->image) }}" class="mt-2" width="300">
    @endif
</div> --}}

<div class="mb-3">
    <label class="form-label">Product Name *</label>
    <input type="text" name="product_name" class="form-control" value={{ old('product_name', $product->product_name ?? '') }}>
    @error('product_name')
        <span class="text-danger">{{ $message }}</span>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Description</label>
    <textarea name="product_description" class="form-control">

        {{ old('product_description', $product->product_description ?? '') }}
    </textarea>
    @error('product_description')
        <span class="text-danger">{{ $message }}</span>
    @enderror
</div>
{{-- 
<div class="mb-3">
    <label class="form-label">Price *</label>
    <input type="number" name="price" step="0.01" class="form-control" value="">
</div> --}}

<div class="mb-3">
    <label class="form-label">Quantity *</label>
    <input type="number" name="product_quantity" class="form-control" value={{ old('product_quantity', $product->product_quantity ?? '') }}>
     @error('product_quantity')
        <span class="text-danger">{{ $message }}</span>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Category</label>
    <select name="category_id" class="form-select">
        {{-- <option value="" disabled selected class="">{{ $product->category->name ?? 'Choose Category'}}</option> --}}
        @foreach ( $categories as $categorie )
        <option value={{$categorie->category_id}}>{{ $product->category->name ?? 'Choose Category'}}</option>
            
        @endforeach
        {{-- <option value="2">Category 2</option>
        <option value="3">Categdisory 3</option> --}}
    </select>
      @error('category_id')
        <span class="text-danger">{{ $message }}</span>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Product Image</label>
    <input type="file" name="image" class="form-control">
    @error('image')
        <span class="text-danger">{{ $message }}</span>
    @enderror
    @if (!empty($product->image))
        <img src="{{ asset('storage/' . $product->image) }}" class="mt-2" width="300">
    @endif
</div> 


{{-- old() là helper của Laravel lấy giá trị đã submit trước đó, thường khi validate form lỗi và redirect về form. --}}