@extends('layouts.app')
@section('content')
<div class="page-wrapper">
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4>Edit Product</h4>
                <h6>Update existing product</h6>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <form action="{{ route('product.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT') {{-- مهم لتحديث البيانات --}}

                    <div class="row">

                        {{-- Product Name --}}
                        <div class="col-lg-3 col-sm-6 col-12">
                            <div class="form-group">
                                <label>Product Name</label>
                                <input type="text" name="name" class="form-control" value="{{ old('name', $product->name) }}">
                            </div>
                        </div>

                        {{-- Barcode --}}
                        <div class="col-lg-3 col-sm-6 col-12">
                            <div class="form-group">
                                <label>Barcode</label>
                                <input type="text" name="barcode" id="barcode_input" class="form-control"
                                    value="{{ old('barcode', $product->barcode) }}">
                            </div>
                        </div>

                        {{-- Cost Price --}}
                        <div class="col-lg-3 col-sm-6 col-12">
                            <div class="form-group">
                                <label>Cost Price</label>
                                <input type="number" step="1" name="cost_price" class="form-control"
                                    value="{{ old('cost_price', $product->cost_price) }}">
                            </div>
                        </div>

                        {{-- Sell Price --}}
                        <div class="col-lg-3 col-sm-6 col-12">
                            <div class="form-group">
                                <label>Sell Price</label>
                                <input type="number" step="1" name="sell_price" class="form-control"
                                    value="{{ old('sell_price', $product->sell_price) }}">
                            </div>
                        </div>

                        {{-- Quantity --}}
                        <div class="col-lg-3 col-sm-6 col-12">
                            <div class="form-group">
                                <label>Quantity</label>
                                <input type="number" name="quantity" class="form-control"
                                    value="{{ old('quantity', $product->quantity) }}">
                            </div>
                        </div>

                        {{-- Category --}}
                        <div class="col-lg-3 col-sm-6 col-12">
                            <div class="form-group">
                                <label>Category</label>
                             <select name="category_id" class="form-control">
    <option value="">Choose Category</option>
    @foreach ($categories as $categorya)
        <option value="{{ $categorya->id }}" {{ $product->category_id == $categorya->id ? 'selected' : '' }}>
            {{ $categorya->name }}
        </option>
    @endforeach
</select>

                            </div>
                        </div>

                        {{-- Unit --}}
                        <div class="col-lg-3 col-sm-6 col-12">
                            <div class="form-group">
                                <label>Unit</label>
                                <select name="unit" class="form-control">
                                    <option value="">Choose Unit</option>
                                    <option value="piece" {{ $product->unit == 'piece' ? 'selected' : '' }}>Piece</option>
                                    <option value="kg" {{ $product->unit == 'kg' ? 'selected' : '' }}>Kg</option>
                                </select>
                            </div>
                        </div>

                        {{-- Product Image --}}
                        <div class="col-lg-12">
                            <div class="form-group">
                                <label>Product Image</label><br>
                                @if($product->image && file_exists(storage_path('app/public/' . $product->image)))
                                    <img src="{{ asset('storage/' . $product->image) }}" 
                                         alt="Product Image" 
                                         width="100" 
                                         class="mb-2" 
                                         loading="lazy">
                                @endif
                                <input type="file" name="image" class="form-control">
                            </div>
                        </div>

                        {{-- Buttons --}}
                        <div class="col-lg-12">
                            <button type="submit" class="btn btn-submit me-2">Update</button>
                            <a href="{{ route('product.index') }}" class="btn btn-cancel">Cancel</a>
                        </div>

                    </div>
                </form>
            </div>
        </div>

    </div>
</div>
@endsection
