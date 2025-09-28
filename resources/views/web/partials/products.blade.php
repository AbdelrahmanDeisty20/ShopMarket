<div class="row g-4">
    @foreach($products as $product)
        <div class="col-md-4">
            <div class="card h-100">
                <img src="{{ $product->image }}" class="card-img-top" alt="{{ $product->name }}">
                <div class="card-body">
                    <h5>{{ $product->name }}</h5>
                    <p class="text-muted">{{ $product->category->name ?? '-' }}</p>
                    <p>${{ $product->price }}</p>
                </div>
            </div>
        </div>
    @endforeach
</div>

<!-- Pagination -->
<div class="mt-4">
    {{ $products->links() }}
</div>
