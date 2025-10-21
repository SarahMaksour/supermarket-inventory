@extends('layouts.app')
@section('content')
<div class="page-wrapper">
<div class="content">
<div class="page-header">
<div class="page-title">
<h4>Product List</h4>
<h6>Manage your products</h6>
</div>
<div class="page-btn">
<a href="{{route('product.create')}}" class="btn btn-added"><img src="assets/img/icons/plus.svg" alt="img" class="me-1">Add New Product</a>
</div>
</div>

<div class="card">
<div class="card-body">
<div class="table-top">
<div class="search-set">
<div class="search-path">
<a class="btn btn-filter" id="filter_search">
<img src="assets/img/icons/filter.svg" alt="img">
<span><img src="assets/img/icons/closes.svg" alt="img"></span>
</a>
</div>
<div class="search-input">
<a class="btn btn-searchset"><img src="assets/img/icons/search-white.svg" alt="img"></a>
</div>
</div>
<div class="wordset">
<ul>
<li>
<a data-bs-toggle="tooltip" data-bs-placement="top" title="pdf"><img src="assets/img/icons/pdf.svg" alt="img"></a>
</li>
<li>
<a data-bs-toggle="tooltip" data-bs-placement="top" title="excel"><img src="assets/img/icons/excel.svg" alt="img"></a>
</li>
<li>
<a data-bs-toggle="tooltip" data-bs-placement="top" title="print"><img src="assets/img/icons/printer.svg" alt="img"></a>
</li>
</ul>
</div>
</div>

<div class="card mb-0" id="filter_inputs">
<div class="card-body pb-0">
<div class="row">
<div class="col-lg-12 col-sm-12">
<div class="row">
<div class="col-lg col-sm-6 col-12">
<div class="form-group">
<select class="select">
<option>Choose Product</option>
<option>Macbook pro</option>
<option>Orange</option>
</select>
</div>
</div>
<div class="col-lg col-sm-6 col-12">
<div class="form-group">
<select class="select">
<option>Choose Category</option>
<option>Computers</option>
<option>Fruits</option>
</select>
</div>
</div>

<div class="col-lg col-sm-6 col-12 ">
<div class="form-group">
<select class="select">
<option>Price</option>
<option>150.00</option>
</select>
</div>
</div>
<div class="col-lg-1 col-sm-6 col-12">
<div class="form-group">
<a class="btn btn-filters ms-auto"><img src="assets/img/icons/search-whites.svg" alt="img"></a>
</div>
</div>
</div>
</div>
</div>
</div>
</div>

<div class="table-responsive">
<table class="table datanew">
<thead>
<tr>
<th>
<label class="checkboxs">
<input type="checkbox" id="select-all">
<span class="checkmarks"></span>
</label>
</th>
<th>Product Name</th>
<th>Barcode</th>
<th>Category</th>
<th>Cost price</th>
<th>Sell price</th>
<th>Unit</th>
<th>Quantity</th>
<th>Created By</th>
<th>Action</th>
</tr>
</thead>
<tbody>
    @foreach ($products as $product )

<tr>
<td>
<label class="checkboxs">
<input type="checkbox">
<span class="checkmarks"></span>
</label>
</td>
<td class="productimgname">
<a href="" class="product-img">
<img src="{{ $product->image ? asset('storage/'.$product->image) : asset('assets/img/product/default.png') }}" alt="{{$product->name}}">
</a>
<a href="javascript:void(0);"></a>
</td>
<td>{{$product->barcode}}</td>
<td>{{ $product->category->name ?? '-' }}</td>
<td>{{$product->cost_price}}</td>
<td>{{ $product->sell_price }}</td>
<td>{{ $product->unit }}</td>
 <td>{{ $product->quantity }}</td>
 <td>{{ $product->user->name ?? '-' }}</td>
<td>
<a class="me-3" href="{{route('product.show',$product)}}">
<img src="assets/img/icons/eye.svg" alt="img">
</a>
<a class="me-3" href="{{route('product.edit',$product)}}">
<img src="assets/img/icons/edit.svg" alt="img">
</a>
<form action="{{ route('product.destroy', $product->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this product?');">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn btn-link p-0 m-0">
        <img src="{{ asset('assets/img/icons/delete.svg') }}" alt="Delete">
    </button>
</form>

</td>
</tr>
        
    @endforeach
</tbody>
</table>
</div>
</div>
</div>

</div>
</div>
<script src="assets/js/jquery.dataTables.min.js"></script>
<script src="assets/js/dataTables.bootstrap4.min.js"></script>
<script>
    $(document).ready(function () {
        $('.datanew').DataTable({
            "pageLength": 10,      // عدد الصفوف بكل صفحة
            "lengthMenu": [5, 10, 25, 50, 100], // خيارات المستخدم
            "ordering": true,      // ترتيب الأعمدة
            "searching": true,     // البحث
            "paging": true,        // الباجينغ
            "info": true           // عرض معلومات (عرض 1 إلى 10 من كذا)
        });
    });
</script>

@endsection