{{-- Pagination with per-page options --}}
<div class="pagination-container mt-4">
    <div class="row align-items-center">
        <div class="col-md-6">
            <div class="pagination-info">
                @if($collection->hasPages())
                    Showing {{ $collection->firstItem() }} to {{ $collection->lastItem() }} of {{ $collection->total() }} results
                @else
                    Showing {{ $collection->count() }} results
                @endif
            </div>
        </div>
        <div class="col-md-6">
            <div class="d-flex justify-content-end align-items-center">
                {{-- Per-page selector --}}
                <div class="me-3">
                    <label for="per_page_select" class="form-label mb-0 me-2">Show:</label>
                    <select id="per_page_select" class="form-select form-select-sm d-inline-block" style="width: auto;" onchange="changePerPage(this.value)">
                        <option value="10" {{ ($perPage ?? 10) == 10 ? 'selected' : '' }}>10</option>
                        <option value="20" {{ ($perPage ?? 10) == 20 ? 'selected' : '' }}>20</option>
                        <option value="50" {{ ($perPage ?? 10) == 50 ? 'selected' : '' }}>50</option>
                        <option value="100" {{ ($perPage ?? 10) == 100 ? 'selected' : '' }}>100</option>
                    </select>
                    <span class="ms-1">per page</span>
                </div>
                
                {{-- Pagination links (only show if there are multiple pages) --}}
                @if($collection->hasPages())
                    <div class="pagination-nav">
                        {{ $collection->appends(['per_page' => $perPage ?? 10])->links('pagination.bootstrap-4-custom') }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
function changePerPage(value) {
    // Get current URL
    const url = new URL(window.location);
    
    // Set the per_page parameter
    url.searchParams.set('per_page', value);
    
    // Reset to first page when changing per_page
    url.searchParams.delete('page');
    
    // Redirect to new URL
    window.location.href = url.toString();
}

// Ensure the select value is set correctly on page load
document.addEventListener('DOMContentLoaded', function() {
    const perPageSelect = document.getElementById('per_page_select');
    if (perPageSelect) {
        const currentPerPage = '{{ $perPage ?? 10 }}';
        perPageSelect.value = currentPerPage;
        
        // Debug: Log current per_page value
        console.log('Current per_page:', currentPerPage);
        console.log('Select value set to:', perPageSelect.value);
    }
});
</script>
