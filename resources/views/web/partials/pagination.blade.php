<div class="pagination">
    @for($i = 1; $i <= $totalPages; $i++)
        <button class="page-btn {{ $i == $page ? 'active' : '' }}" data-page="{{ $i }}">
            {{ $i }}
        </button>
    @endfor
</div>
