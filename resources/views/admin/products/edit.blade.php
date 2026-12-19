@extends('layouts.admin')

@section('content')
<div class="container py-3">
    <h2>تعديل المنتج</h2>
    <form action="{{ url('/admin/products/update/' . $product->id) }}" method="post">
        @csrf
        <div class="mb-3">
            <label for="name" class="form-label">اسم المنتج</label>
            <input type="text" class="form-control" id="name" name="name" value="{{ $product->name }}" placeholder="اسم المنتج">
        </div>
        <div class="mb-3">
            <label for="quantity" class="form-label">الكمية</label>
            <input type="number" class="form-control" id="quantity" name="quantity" value="{{ $product->quantity }}">
        </div>
        <div class="mb-3">
            <label for="price" class="form-label">السعر</label>
            <input type="number" step="0.01" class="form-control" id="price" name="price" value="{{ $product->price }}">
        </div>
        <div class="mb-3">
            <label for="description" class="form-label">وصف المنتج</label>
            <textarea class="form-control" id="description" name="description" rows="3">{{ $product->description }}</textarea>
        </div>
        <div class="mb-3">
            <label for="category" class="form-label">اختر الصنف</label>
            <select class="form-select" id="category" name="category">
                @if($category_name)
                    <option value="{{ $category_name->id }}" selected>{{ $category_name->name }}</option>
                @endif
                @foreach ($categories as $category)
                    @if(!$category_name || $category->id != $category_name->id)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endif
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-info">حفظ التعديلات</button>
    </form>
</div>
@endsection