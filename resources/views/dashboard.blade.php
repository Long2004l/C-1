@extends('layout.master')

@section('content')

<div class="row mb-4">

    <!-- Tổng sản phẩm -->
    <div class="col-md-6">
        <div class="card shadow bg-primary text-white">
            <div class="card-body text-center">
                <h5>Tổng sản phẩm</h5>
                <h2>{{ $totalProducts }}</h2>
            </div>
        </div>
    </div>

    <!-- Tổng danh mục -->
    <div class="col-md-6">
        <div class="card shadow bg-success text-white">
            <div class="card-body text-center">
                <h5>Tổng danh mục</h5>
                <h2>{{ $totalCategories }}</h2>
            </div>
        </div>
    </div>

</div>

<!-- Danh sách sản phẩm mới -->
<div class="card shadow">
    <div class="card-header bg-dark text-white">
        <h5>5 sản phẩm mới nhất</h5>
    </div>

    <div class="card-body">

        <table class="table table-bordered table-hover text-center">
            <thead class="table-secondary">
                <tr>
                    <th>ID</th>
                    <th>Tên sản phẩm</th>
                    <th>Giá</th>
                </tr>
            </thead>

            <tbody>
                @forelse($latestProducts as $p)
                <tr>
                    <td>{{ $p->id }}</td>
                    <td>{{ $p->name }}</td>
                    <td>{{ number_format($p->price) }} đ</td>
                </tr>
                @empty
                <tr>
                    <td colspan="3">Chưa có sản phẩm</td>
                </tr>
                @endforelse
            </tbody>
        </table>

    </div>
</div>

@endsection