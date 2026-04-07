@extends('layout.master')

@section('content')

<div class="d-flex justify-content-between mb-3">
    <h4>Danh sách sản phẩm</h4>
    <a href="{{ route('products.create') }}" class="btn btn-success">+ Thêm</a>
</div>

<form class="row mb-3">
    <div class="col-md-4">
        <input type="text" name="keyword" class="form-control" placeholder="Tìm sản phẩm">
    </div>

    <div class="col-md-3">
        <select name="sort" class="form-control">
            <option value="">Sắp xếp giá</option>
            <option value="asc">Tăng dần</option>
            <option value="desc">Giảm dần</option>
        </select>
    </div>

    <div class="col-md-2">
        <button class="btn btn-primary">Tìm</button>
    </div>
</form>

<table class="table table-bordered table-hover text-center">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Tên</th>
            <th>Giá</th>
            <th>Số lượng</th>
            <th>Danh mục</th>
            <th>Ảnh</th>
            <th>Hành động</th>
        </tr>
    </thead>

    <tbody>
    @forelse($products as $p)
        <tr>
            <td>{{ $p->id }}</td>
            <td>{{ $p->name }}</td>
            <td>{{ number_format($p->price) }} đ</td>
            <td>{{ $p->quantity }}</td>
            <td>{{ $p->category->name ?? '---' }}</td>

            <td>
                @if($p->image)
                    <img src="{{ asset('storage/'.$p->image) }}" width="60">
                @else
                    No image
                @endif
            </td>

            <td>
                <a href="{{ route('products.edit',$p->id) }}" class="btn btn-warning btn-sm">Sửa</a>

                <form action="{{ route('products.destroy',$p->id) }}" method="POST" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm"
                        onclick="return confirm('Xóa sản phẩm?')">
                        Xóa
                    </button>
                </form>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="7">Không có dữ liệu</td>
        </tr>
    @endforelse
    </tbody>
</table>

<div class="d-flex justify-content-center">
    {{ $products->links() }}
</div>

@endsection