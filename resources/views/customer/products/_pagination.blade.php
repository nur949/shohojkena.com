@if($products->hasPages())
    <div class="mt-8 flex justify-center ajax-pagination-wrapper">
        {{ $products->links() }}
    </div>
@endif
