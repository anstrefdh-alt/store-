@extends('layouts.admin')

@section('content')
<div class="container py-3">
    <h2>إضافة صنف جديد</h2>
    <form action="{{ url('/admin/categories/store') }}" method="post">
        @csrf
        <div class="mb-3">
            <label for="name" class="form-label">اسم الصنف</label>
            <input type="text" class="form-control" id="name" name="name" placeholder="اسم الصنف">
        </div>
        <button type="submit" class="btn btn-info">حفظ</button>
    </form>
</div>
@endsection