
@extends('layouts.app')

@section('content')
<div class="container mx-auto">
    <h2 class="text-xl font-bold mb-4">
        {{ $category->id ? 'Edit Category' : 'Add Category' }}
    </h2>

    <form action="{{ $category->id ? route('categories.update', $category->id) : route('categories.store') }}" method="POST">
        @csrf
        @if($category->id)
            @method('PUT')
        @endif

        <div class="mb-4">
            <label class="block mb-1 font-bold">Name</label>
            <input type="text" name="name" value="{{ old('name', $category->name) }}" class="w-full border px-3 py-2 rounded" required>
            @error('name')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="bg-blue-500 text-black px-4 py-2 rounded">
            {{ $category->id ? 'Update' : 'Create' }}
        </button>
    </form>
</div>
@endsection
