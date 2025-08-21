<x-app-layout>
    @section('content')
    
    
    <div class="p-6">
        <h1 class="text-2xl font-bold mb-4">Products</h1>

        <!-- Filters -->
        <form method="GET" class="flex flex-wrap gap-2 mb-4">
            <select name="category_id" class="border p-2 rounded">
                <option value="">All Categories</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" @selected(request('category_id') == $cat->id)>{{ $cat->name }}</option>
                @endforeach
            </select>

            <input type="number" name="price_min" placeholder="Min Price" class="border p-2 rounded"
                value="{{ request('price_min') }}">
            <input type="number" name="price_max" placeholder="Max Price" class="border p-2 rounded"
                value="{{ request('price_max') }}">

            <label class="flex items-center space-x-1">
                <input type="checkbox" name="featured" value="1" @checked(request('featured') == 1)>
                <span>Featured</span>
            </label>

            <select name="status" class="border p-2 rounded">
                <option value="">All Status</option>
                <option value="active" @selected(request('status') == 'active')>Active</option>
                <option value="inactive" @selected(request('status') == 'inactive')>Inactive</option>
            </select>

            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Filter</button>
        </form>

        <!-- Bulk Actions + CSV Import -->
        <div class="flex justify-between items-center mb-2">
            <div class="flex space-x-2">
                <select id="bulk-action" class="border p-2 rounded">
                    <option value="">Bulk Actions</option>
                    <option value="update_price">Update Price</option>
                    <option value="update_stock">Update Stock</option>
                    <option value="update_status">Change Status</option>
                </select>
                <button id="apply-bulk" class="bg-green-500 text-white px-4 py-2 rounded">Apply</button>
                
                <form action="{{ route('products.create') }}" method="POST" >
                @csrf
                <button id="apply-category" class="bg-green-500 text-white px-4 py-2 rounded">Add Product</button>
            </form>
<a href="{{ route('categories.index') }}">Add Category</a>
            <form action="{{ route('categories.index') }}" method="POST" >
                @csrf
                <button id="apply-category" class="bg-green-500 text-white px-4 py-2 rounded">Add Category</button>
            </form>
            </div>
            <form action="{{ route('products.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="file" name="csv_file" class="border p-1 rounded">
                <button class="bg-purple-500 text-white px-4 py-2 rounded">Import CSV</button>
            </form>
        </div>

        <!-- Products Table -->
        <form id="bulk-form" method="POST">
            @csrf
            <table class="w-full border">
                <thead class="bg-gray-200">
                    <tr>
                        <th class="p-2"><input type="checkbox" id="select-all"></th>
                        <th class="p-2">Image</th>
                        <th class="p-2">Name</th>
                        <th class="p-2">Price</th>
                        <th class="p-2">Category</th>
                        <th class="p-2">Status</th>
                        <th class="p-2">Stock</th>
                        <th class="p-2">Featured</th>
                        <th class="p-2">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $p)
                        <tr class="border-t">
                            <td class="p-2 text-center">
                                <input type="checkbox" name="products[]" value="{{ $p->id }}">
                            </td>
                            <td class="p-2">
                                @if($p->images && count($p->images) > 0)
                                    <img src="{{ asset('storage/' . $p->images[0]) }}" class="w-12 h-12 object-cover rounded">
                                    {{-- <img src="{{ asset('storage/' . $p->images[0]) }}"> --}}
                                @endif
                            </td>
                            <td class="p-2">{{ $p->name }}</td>
                            <td class="p-2">{{ $p->price }}</td>
                            <td class="p-2">{{ $p->category->name }}</td>
                            <td class="p-2">{{ ucfirst($p->status) }}</td>
                            <td class="p-2">{{ $p->stock_count }}</td>
                            <td class="p-2 text-center">
                                @if($p->featured) ⭐ @endif
                            </td>
                            <td class="p-2 flex space-x-2">
    {{-- Edit Button --}}
    <a href="{{ route('products.edit', $p) }}"
       class="bg-blue-500 text-black px-3 py-1 rounded hover:bg-blue-600 transition">
       Edit
    </a>

    {{-- Delete Button (form, not link, for DELETE method) --}}
    <form action="{{ route('products.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Are you sure?')">
        @csrf
        {{-- @method('DELETE') --}}
        <button type="submit"
                class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600 transition">
            Delete
        </button>
    </form>
</td>

                        </tr>
                    @endforeach
                </tbody>
            </table>
        </form>

        <div class="mt-4">{{ $products->links() }}</div>
    </div>

    <!-- JS for Select All -->
    <script>
        document.getElementById('select-all').addEventListener('change', function (e) {
            document.querySelectorAll('input[name="products[]"]').forEach(cb => cb.checked = e.target.checked);
        });
    </script>
    @endsection
</x-app-layout>