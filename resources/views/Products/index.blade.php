<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Minimarket</title>
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8f9fa; }
        .product-card {
            transition: transform 0.2s, box-shadow 0.2s;
            border: none;
            border-radius: 12px;
        }
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        .badge-category {
            background-color: #e9ecef;
            color: #495057;
            font-weight: 500;
        }
    </style>
</head>
<body>

    <!-- Header Navbar -->
    <nav class="navbar navbar-dark bg-primary mb-4 shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('products.index') }}">
                <i class="bi bi-shop me-2"></i>Katalog Minimarket
            </a>
        </div>
    </nav>

    <div class="container pb-5">
        
        <!-- Filter Kategori -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-4">
                <form action="{{ route('products.index') }}" method="GET" class="row g-3 align-items-center">
                    <div class="col-md-8 col-lg-9">
                        <label for="category_id" class="form-label fw-bold text-muted small text-uppercase">Filter Berdasarkan Kategori</label>
                        <select name="category_id" id="category_id" class="form-select form-select-lg" onchange="this.form.submit()">
                            <option value="">-- Semua Kategori --</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ $selectedCategory == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4 col-lg-3 d-flex align-items-end">
                        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary btn-lg w-100">
                            <i class="bi bi-arrow-counterclockwise me-1"></i> Reset Filter
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Judul Katalog -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0 text-secondary">
                Daftar Produk 
                @if($selectedCategory)
                    <span class="badge bg-primary fs-6 ms-2">
                        {{ $categories->firstWhere('id', $selectedCategory)->name ?? '' }}
                    </span>
                @endif
            </h5>
            <small class="text-muted">Menampilkan {{ $products->count() }} dari total {{ $products->total() }} produk</small>
        </div>

        <!-- List Produk / Cards -->
        @if($products->isEmpty())
            <div class="alert alert-info text-center py-5 shadow-sm rounded-4" role="alert">
                <i class="bi bi-box-seam display-4 d-block mb-3 text-secondary"></i>
                <h5 class="fw-bold">Tidak ada produk ditemukan.</h5>
                <p class="text-muted mb-0">Silakan pilih kategori lain atau tekan tombol Reset Filter.</p>
            </div>
        @else
            <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
                @foreach($products as $product)
                    <div class="col">
                        <div class="card h-100 product-card shadow-sm">
                            <div class="card-body d-flex flex-column p-4">
                                <div class="mb-2">
                                    <span class="badge badge-category rounded-pill px-3 py-2">
                                        <i class="bi bi-tag me-1"></i>{{ $product->category->name }}
                                    </span>
                                </div>
                                <h6 class="card-title fw-bold text-dark mt-2 mb-3">{{ $product->name }}</h6>
                                
                                <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                                    <div>
                                        <small class="text-muted d-block" style="font-size: 0.75rem;">Harga</small>
                                        <span class="fw-bold text-success fs-5">
                                            Rp {{ number_format($product->price, 0, ',', '.') }}
                                        </span>
                                    </div>
                                    <div class="text-end">
                                        <small class="text-muted d-block" style="font-size: 0.75rem;">Stok</small>
                                        <span class="badge {{ $product->stock > 10 ? 'bg-secondary' : 'bg-warning text-dark' }}">
                                            {{ $product->stock }} unit
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-5">
                {{ $products->links() }}
            </div>
        @endif

    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>