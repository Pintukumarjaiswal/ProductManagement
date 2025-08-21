<x-app-layout>
    @section('content')
    
    
    <div class="p-6">
        <h1 class="text-xl font-bold mb-4">{{ $product->id ? 'Edit Product' : 'Add Product' }}</h1>

        <form method="POST" action="{{ $product->id ? route('products.update', $product) : route('products.store') }}" enctype="multipart/form-data">
            @csrf
            @if($product->id) @method('PUT') @endif

            <div class="mb-2">
                <label>Name</label>
                <input type="text" name="name" value="{{ old('name', $product->name) }}" class="border p-2 w-full rounded">
            </div>

            <div class="mb-2">
                <label>Description</label>
                <textarea name="description" class="border p-2 w-full rounded">{{ old('description', $product->description) }}</textarea>
            </div>

            <div class="mb-2">
                <label>Price</label>
                <input type="number" name="price" value="{{ old('price', $product->price) }}" class="border p-2 w-full rounded">
            </div>

            <div class="mb-2">
                <label>Category</label>
                <select name="category_id" class="border p-2 w-full rounded">
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" @selected($product->category_id == $cat->id)>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-2 flex space-x-2">
                <label class="flex items-center space-x-1">
                    <input type="checkbox" name="featured" value="1" @checked($product->featured)>
                    <span>Featured</span>
                </label>

                <label>Status</label>
                <select name="status" class="border p-2 rounded">
                    <option value="active" @selected($product->status=='active')>Active</option>
                    <option value="inactive" @selected($product->status=='inactive')>Inactive</option>
                </select>
            </div>

            <div class="mb-2">
                <label>Stock Count</label>
                <input type="number" name="stock_count" value="{{ old('stock_count', $product->stock_count) }}" class="border p-2 w-full rounded">
            </div>

            <div class="mb-4">
                <label>Images</label>
                <input type="file" name="images[]" multiple class="border p-2 w-full rounded">
            </div>

            <button class="bg-blue-500 text-white px-4 py-2 rounded">Save</button>
        </form>
    </div>
    @endsection
</x-app-layout>
