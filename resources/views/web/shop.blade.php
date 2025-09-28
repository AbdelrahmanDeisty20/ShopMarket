@extends('web.layouts.app')
@section('content')
    <main class="container page-center">

        <h1 class="page-title">{{ __('Shop') }}</h1>

        <!-- Filters -->

        <div class="filters">
            <select id="filter-cat" class="select-cat">
                <option value="all">{{__("All Categories")}}</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>

        <!-- المنتجات -->
        <div id="products-list" class="product-grid"></div>
        <!-- الترقيم -->
        <div id="pagination" class="pagination"></div>
    </main>
@endsection

@push('js')
    <style>
        /* select */
        .select-cat {
            padding: 10px 15px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 15px;
            background: #fff;
            color: #333;
            min-width: 200px;
            transition: 0.3s;
        }

        .select-cat:focus {
            border-color: var(--primary);
            outline: none;
            box-shadow: 0 0 5px rgba(0, 123, 255, 0.3);
        }

        /* grid */
        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }

        .card {
            background: #fff;
            border-radius: 10px;
            padding: 15px;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            transition: transform 0.2s;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .prod-img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 10px;
        }

        .card h3 {
            font-size: 16px;
            margin: 10px 0 5px;
            color: #222;
        }

        .card p {
            margin: 0 0 15px;
            font-weight: bold;
            color: var(--primary);
        }

        .card .actions {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 10px;
        }

        .btn-view,
        .btn-cart {
            padding: 8px 14px;
            border: none;
            border-radius: 5px;
            font-size: 14px;
            cursor: pointer;
            transition: 0.3s;
            text-decoration: none;
            /* مهم عشان اللينك يبقى زي الزر */
            display: inline-block;
            /* يدي نفس شكل الزر */
        }

        .btn-view {
            background: #007bff;
            /* أزرق واضح */
            color: #fff !important;
        }

        .btn-view:hover {
            background: #0056b3;
        }

        .btn-cart {
            background: #28a745;
            color: #fff !important;
        }

        .btn-cart:hover {
            background: #218838;
        }

        /* pagination */
        .pagination {
            margin-top: 30px;
            display: flex;
            justify-content: center;
            gap: 8px;
        }

        .page-btn {
            border: 1px solid #ddd;
            padding: 6px 12px;
            background: #fff;
            border-radius: 5px;
            cursor: pointer;
            transition: 0.2s;
            min-width: 35px;
        }

        .page-btn:hover {
            background: var(--primary);
            color: #fff;
        }

        .page-btn.active {
            background: var(--primary);
            color: #fff;
            border-color: var(--primary);
            font-weight: bold;
            transform: scale(1.1);
        }
    </style>

    <script>
        let allProducts = @json($productsAll);
        let perPage = 9;
        let currentPage = 1;

        function renderProducts(page = 1, category = 'all') {
            currentPage = page;

            let filtered = category === 'all' ?
                allProducts :
                allProducts.filter(p => p.category_id == category);

            let start = (page - 1) * perPage;
            let paginated = filtered.slice(start, start + perPage);

            let list = document.getElementById('products-list');
            list.innerHTML = paginated.map(p => `
                <div class="card fade-in">
                    <img src="${p.image_path}" alt="${p.name_en}" class="prod-img" />
                    <h3>${p.name_en}</h3>
                    <p>$${p.price}</p>
                    <div class="actions">
                        <a href="/product-details/${p.id}" class="btn-view">View</a>
                        <button class="btn-cart" onclick="addToCart(${p.id})">Add to Cart</button>
                    </div>
                </div>
            `).join('');

            let totalPages = Math.ceil(filtered.length / perPage);
            let pagination = document.getElementById('pagination');
            pagination.innerHTML = '';
            for (let i = 1; i <= totalPages; i++) {
                pagination.innerHTML += `
                    <button class="page-btn ${i===page?'active':''}"
                            onclick="renderProducts(${i}, document.getElementById('filter-cat').value)">
                        ${i}
                    </button>`;
            }
        }

        function addToCart(id) {
            Swal.fire({
                icon: 'success',
                title: '{{__('تمت الإضافة')}}',
                text: '{{__('تمت الاضافة بنجاح')}}',
                timer: 2000,
                showConfirmButton: false
            });
        }

        document.getElementById('filter-cat').addEventListener('change', function() {
            renderProducts(1, this.value);
        });

        renderProducts();
    </script>
@endpush
