<!DOCTYPE html>
<html>
<head>
    <title>Product Manager</title>

    <!-- Bootstrap chuẩn -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">

    <h2 class="text-center text-primary mb-4">
        QUẢN LÝ SẢN PHẨM
    </h2>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
        <div class="mb-3">
    <a href="/" class="btn btn-primary">Dashboard</a>
    <a href="/products" class="btn btn-success">Quản lý sản phẩm</a>
</div>
    @endif

    @yield('content')

</div>

</body>
</html>