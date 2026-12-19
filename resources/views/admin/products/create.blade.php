@extends('layouts.admin')

@section('content')
<div class="container py-3">
    <h2>إضافة منتج جديد</h2>
  <form action="{{ url('/admin/products/store') }}" method="post">
        @csrf
        <div class="mb-3">
            <label for="name" class="form-label">اسم المنتج</label>
            <input type="text" class="form-control" id="name" name="name" placeholder="اسم المنتج">
        </div>
        <div class="mb-3">
            <label for="quantity" class="form-label">الكمية</label>
            <input type="number" class="form-control" id="quantity" name="quantity">
        </div>
        <div class="mb-3">
            <label for="price" class="form-label">السعر</label>
            <input type="number" class="form-control" id="price" name="price">
        </div>
        <div class="mb-3">
            <label for="description" class="form-label">وصف المنتج</label>
            <textarea class="form-control" id="description" name="description" rows="3"></textarea>
        </div>
        <div class="mb-3">
            <label for="category" class="form-label">اختر الصنف</label>
          <select class="form-select" id="category" name="category">
    @foreach ($categories as $category)
        <option value="{{ $category->id }}">{{ $category->name }}</option>
    @endforeach
</select>

        </div>
        <button type="submit" class="btn btn-info">حفظ</button>
    </form>
</div>
@endsection