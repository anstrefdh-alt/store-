@extends('layouts.admin')

@section('content')
<div class="container py-3">
    <h2>الأصناف</h2>
    <a href="{{ url('/admin/categories/create') }}" class="btn btn-primary mb-3">إضافة صنف جديد</a>
    <table class="table">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">اسم الصنف</th>
                <th scope="col">الأحداث</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($categories as $category)
            <tr>
                <th scope="row">{{ $category->id }}</th>
                <td>{{ $category->name }}</td>
                <td>
                    <a href="{{ url('/admin/categories/delete/' . $category->id) }}" class="btn btn-danger btn-sm">حذف</a>
                    <a href="{{ url('/admin/categories/edit/' . $category->id) }}" class="btn btn-info btn-sm">تعديل</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection