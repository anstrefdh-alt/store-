@extends('layouts.admin')

@section('content')
<div class="container py-3">
    <h2>تعديل الصنف</h2>
    <form action="{{ url('/admin/categories/update/' . $category->id) }}" method="post">
        @csrf
        <div class="mb-3">
            <label for="name" class="form-label">اسم الصنف</label>
            <input type="text" class="form-control" id="name" name="name" value="{{ $category->name }}" placeholder="اسم الصنف">
        </div>
        <button type="submit" class="btn btn-info">حفظ التعديلات</button>
    </form>
</div>
@endsection