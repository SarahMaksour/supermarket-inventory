@extends('layouts.app')

@section('content')
<div class="page-wrapper">
<div class="content">
<div class="page-header">
<div class="page-title">
<h4>Sales List</h4>
<h6>Manage your sales</h6>
</div>
<div class="page-btn">
<a href="add-sales.html" class="btn btn-added"><img src="assets/img/icons/plus.svg" alt="img" class="me-1">Add Sales</a>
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

<div class="card" id="filter_inputs">
<div class="card-body pb-0">
<div class="row">
<div class="col-lg-3 col-sm-6 col-12">
<div class="form-group">
<input type="text" placeholder="Enter Name">
</div>
</div>
<div class="col-lg-3 col-sm-6 col-12">
<div class="form-group">
<input type="text" placeholder="Enter Reference No">
</div>
</div>
<div class="col-lg-3 col-sm-6 col-12">
<div class="form-group">
<select class="select">
<option>Completed</option>
<option>Paid</option>
</select>
</div>
</div>
<div class="col-lg-3 col-sm-6 col-12">
<div class="form-group">
<a class="btn btn-filters ms-auto"><img src="assets/img/icons/search-whites.svg" alt="img"></a>
</div>
</div>
</div>
</div>
</div>

<div class="table-responsive">
<table class="table  datanew">
<thead>
<tr>
<th>
<label class="checkboxs">
<input type="checkbox" id="select-all">
<span class="checkmarks"></span>
</label>
</th>
<th>Date</th>
<th>Customer Name</th>
<th>Reference</th>
<th>Status</th>
<th>Payment</th>
<th>Total</th>
<th>Paid</th>
<th>Due</th>
<th>Biller</th>
<th class="text-center">Action</th>
</tr>
</thead>
<tbody>
@foreach($sales as $sale)
<tr>
<td>
<label class="checkboxs">
<input type="checkbox">
<span class="checkmarks"></span>
</label>
</td>
<td>{{ $sale->sale_date->format('d M Y') }}</td>
<td>{{ $sale->user ? $sale->user->name : 'Walk-in Customer' }}</td>
<td>{{ $sale->reference }}</td>
<td>
    <span class="badges {{ $sale->payment_status == 'pending' ? 'bg-lightred' : 'bg-lightgreen' }}">
        {{ ucfirst($sale->payment_status) }}
    </span>
</td>
<td>
    <span class="badges {{ $sale->payment_status == 'pending' ? 'bg-lightred' : 'bg-lightgreen' }}">
        {{ $sale->payment_status == 'pending' ? 'Due' : 'Paid' }}
    </span>
</td>
<td>{{ number_format($sale->total,2) }}</td>
<td>{{ number_format($sale->items->sum(fn($i)=>$i->quantity * $i->price),2) }}</td>
<td>0.00</td>
<td>{{ $sale->user ? $sale->user->name : 'Admin' }}</td>
<td class="text-center">
    <!-- نفس قائمة الـ dropdown كما في HTML الحالي -->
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