@extends('layout.master')

@section('content')

<div class="card shadow">
    <div class="card-header bg-warning">
        <h4>✏️ Cập nhật sản phẩm</h4>
    </div>

    <div class="card-body">

        @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

        <form method="POST" action="{{ route('products.update', $product->id) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Tên sản phẩm</label>
                <input type="text" name="name" class="form-control" value="{{ $product->name }}">
            </div>

            <div class="mb-3">
                <label>Giá</label>
                <input type="number" name="price" class="form-control" value="{{ $product->price }}">
            </div>

            <div class="mb-3">
                <label>Số lượng</label>
                <input type="number" name="quantity" class="form-control" value="{{ $product->quantity }}">
            </div>

            <div class="mb-3">
                <label>Danh mục</label>
                <select name="category_id" class="form-control">
                    @foreach($categories as $c)
                        <option value="{{ $c->id }}"
                            {{ $product->category_id == $c->id ? 'selected' : '' }}>
                            {{ $c->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label>Ảnh hiện tại</label><br>
                @if($product->image)
                    <img src="{{ asset('storage/'.$product->image) }}" width="100">
                @endif
            </div>

            <div class="mb-3">
                <label>Chọn ảnh mới</label>
                <input type="file" name="image" class="form-control">
            </div>

            <button class="btn btn-warning">Cập nhật</button>
            <a href="{{ route('products.index') }}" class="btn btn-secondary">Quay lại</a>

        </form>

    </div>
</div>

@endsection