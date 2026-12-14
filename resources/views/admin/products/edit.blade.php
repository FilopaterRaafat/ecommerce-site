    @extends('admin.layout.app')
    @section('content')
    <h1>Product Create</h1>
    <form action="{{ route('admin.products.update', $product->id) }}" method="POST" class="mt-3" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="form-group mb-3">
            <label for="title">category</label>
            <select name="category_id" id="">
                @foreach ($categories as $category)
                <option {{ $category->id == $product->category_id ? "selected" : "" }} value="{{ $category->id }}">{{ $category->title }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group mb-3">
            <label for="title">title</label>
            <input type="text" class="form-control" id="title" placeholder="Enter name" name="title" value="{{ old('title', $product->title) }}">
        </div>

        <label for="address">description</label>
        <textarea class="form-control" id="address" placeholder="Enter description" name="description" rows="2">{{ old('description', $product->description) }}</textarea>
        <div class="form-group mb-3 mt-3">
            <label for="price">price</label>
            <input type="number" class="form-control" id="price" placeholder="Enter price" name="price" value="{{ old('price', $product->price) }}">
        </div>
        <div class="form-group mb-3">
            <label for="stock">stock</label>
            <input type="number" class="form-control" id="stock" placeholder="Enter stock" name="stock" value="{{ old('stock', $product->stock) }}">
        </div>
        <div class="form-group mb-3">
            <label for="image">image</label>
            <input type="file" class="form-control" id="image" placeholder="Enter image" name="image">
        </div>
        <img src="{{ $product->image }}"
            alt="{{ $product->title }}"
            style="width: 100px; height: 100px; object-fit: cover; border-radius: 6px;"> <button type="submit" class="btn btn-primary w-20">update</button>
    </form>
    @endsection