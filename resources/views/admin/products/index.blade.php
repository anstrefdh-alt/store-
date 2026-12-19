@extends('layouts.admin')

@section('content')
<div class="container py-3">
    <h2>المنتجات</h2>
    <a href="{{ url('/admin/products/create') }}" class="btn btn-primary mb-3">إضافة منتج جديد</a>
    <table class="table">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">اسم المنتج</th>
                <th scope="col">الصنف</th>
                <th scope="col">السعر</th>
                <th scope="col">الكمية</th>
                <th scope="col">الأحداث</th>
            </tr>
        </thead>
      
           <tbody>
            @foreach ($products as $product)
            <tr>
                <th scope="row">{{ $product->id }}</th>
                <td>{{ $product->name }}</td>
             <td>{{ $categories->get($product->category, 'بدون صنف') }}</td>
                <td>${{ $product->price }}</td>
                <td>{{ $product->quantity }}</td>
                <td>
                    <a href="{{ url('/admin/products/delete/' . $product->id) }}" class="btn btn-danger btn-sm">حذف</a>
<a href="{{ url('/admin/products/edit/' . $product->id) }}" class="btn btn-info btn-sm">تعديل</a>
                </td>
            </tr>
            @endforeach
        </tbody>
      
    </table>
</div>
@endsection