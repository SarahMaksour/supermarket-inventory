@extends('layouts.app')
@section('content')
<div class="page-wrapper">
<div class="content">
<div class="page-header">
<div class="page-title">
    <h4>Product Add</h4>
    <h6>Create new product</h6>
</div>
</div>

<div class="card">
<div class="card-body">
     <form action="{{ route('product.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row">

            <div class="col-lg-3 col-sm-6 col-12">
                <div class="form-group">
                    <label>Product Name</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}">
                </div>
            </div>

            <div class="col-lg-3 col-sm-6 col-12">
                <div class="form-group">
                    <label>Barcode</label>
                    <input type="text" name="barcode" id="barcode_input" class="form-control" placeholder="Scan barcode here" value="{{ old('barcode') }}">
                </div>
            </div>

            <div class="col-lg-3 col-sm-6 col-12">
                <div class="form-group">
                    <label>Cost Price</label>
                    <input type="number" step="1" name="cost_price" class="form-control" value="{{ old('cost_price') }}">
                </div>
            </div>

            <div class="col-lg-3 col-sm-6 col-12">
                <div class="form-group">
                    <label>Sell Price</label>
                    <input type="number" step="1" name="sell_price" class="form-control" value="{{ old('sell_price') }}">
                </div>
            </div>

            <div class="col-lg-3 col-sm-6 col-12">
                <div class="form-group">
                    <label>Quantity</label>
                    <input type="number" name="quantity" class="form-control" value="{{ old('quantity') }}">
                </div>
            </div>

            <div class="col-lg-3 col-sm-6 col-12">
                <div class="form-group">
                    <label>Category</label>
                  <select name="category_id" class="form-control">
    <option value="">Choose Category</option>
    @foreach ($categories as $categorya)
        <option value="{{ $categorya->id }}">{{ $categorya->name }}</option>
    @endforeach
</select>
                </div>
            </div>

            <div class="col-lg-3 col-sm-6 col-12">
                <div class="form-group">
                    <label>Unit</label>
                    <select name="unit" class="form-control">
                        <option value="">Choose Unit</option>
                        <option value="piece">Piece</option>
                        <option value="kg">Kg</option>
                    </select>
                </div>
            </div>

            <div class="col-lg-12">
                <div class="form-group">
                    <label>Product Image</label>
                    <input type="file" name="image" class="form-control">
                </div>
            </div>

            <div class="col-lg-12">
                <button type="submit" class="btn btn-submit me-2">Submit</button>
                <a href="{{ route('product.index') }}" class="btn btn-cancel">Cancel</a>
            </div>

        </div>
    </form>
</div>
</div>

</div>
</div>
@endsection
