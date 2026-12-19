@extends('layouts.front')

@section('content')
  <div id="myCarousel" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-indicators">
      <button type="button" data-bs-target="#myCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
      <button type="button" data-bs-target="#myCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
      <button type="button" data-bs-target="#myCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
    </div>
    <div class="carousel-inner">
      <div class="carousel-item active">
        <svg class="bd-placeholder-img" width="100%" height="100%" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" preserveAspectRatio="xMidYMid slice" focusable="false"><rect width="100%" height="100%" fill="#777"/></svg>
        <div class="container">
          <div class="carousel-caption text-start">
            <h1>أهلاً بك في متجرنا</h1>
            <p>تصفح أحدث المنتجات والعروض المميزة لدينا.</p>
            <p><a class="btn btn-lg btn-primary" href="#products">تصفح المنتجات</a></p>
          </div>
        </div>
      </div>
      <div class="carousel-item">
        <svg class="bd-placeholder-img" width="100%" height="100%" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" preserveAspectRatio="xMidYMid slice" focusable="false"><rect width="100%" height="100%" fill="#777"/></svg>
        <div class="container">
          <div class="carousel-caption">
            <h1>أفضل الجودة والأسعار</h1>
            <p>تشكيلة واسعة من الأصناف تناسب جميع الأذواق.</p>
          </div>
        </div>
      </div>
      <div class="carousel-item">
        <svg class="bd-placeholder-img" width="100%" height="100%" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" preserveAspectRatio="xMidYMid slice" focusable="false"><rect width="100%" height="100%" fill="#777"/></svg>
        <div class="container">
          <div class="carousel-caption text-end">
            <h1>سهولة في الإدارة والطلب</h1>
            <p>يتم تحديث المنتجات مباشرة من لوحة التحكم.</p>
          </div>
        </div>
      </div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#myCarousel" data-bs-slide="prev">
      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
      <span class="visually-hidden">السابق</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#myCarousel" data-bs-slide="next">
      <span class="carousel-control-next-icon" aria-hidden="true"></span>
      <span class="visually-hidden">التالي</span>
    </button>
  </div>

  <!-- قائمة المنتجات -->
  <div class="container marketing" id="products">

    <!-- فلتر الأصناف (واجب الفيديو الثاني) -->
    <form action="{{ url('/') }}" method="get" class="row g-2 justify-content-center mb-5">
      <div class="col-md-4">
        <select name="category" class="form-select">
          <option value="all">جميع الأصناف</option>
          @foreach ($categories as $category)
            <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
              {{ $category->name }}
            </option>
          @endforeach
        </select>
      </div>
      <div class="col-auto">
        <button type="submit" class="btn btn-primary">تصفية</button>
      </div>
    </form>

    <div class="row">
      @forelse ($products as $product)
        <div class="col-lg-4 mb-4">
          <svg class="bd-placeholder-img rounded-circle mb-3" width="140" height="140" xmlns="http://www.w3.org/2000/svg" role="img" preserveAspectRatio="xMidYMid slice" focusable="false">
            <rect width="100%" height="100%" fill="#777"/>
            <text x="50%" y="50%" fill="#fff" dy=".3em">${{ $product->price }}</text>
          </svg>
          <h2 class="fw-normal">{{ $product->name }}</h2>
          <p>{{ $product->description }}</p>
          <p><a class="btn btn-secondary" href="#">عرض التفاصيل &raquo;</a></p>
        </div>
      @empty
        <div class="col-12 text-center py-5">
          <p class="text-muted">لا توجد منتجات في هذا الصنف حالياً.</p>
        </div>
      @endforelse
    </div>

    <hr class="featurette-divider">
  </div>
@endsection