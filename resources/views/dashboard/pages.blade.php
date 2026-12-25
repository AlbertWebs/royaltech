@if($records->hasPages())
    <div class="pages">
        @if($records->previousPageUrl())<a rel="prev" href="{{ $records->previousPageUrl() }}">Previous</a>@endif
        Page {{ $records->currentPage() }} of {{ $records->lastPage() }}
        @if($records->nextPageUrl())<a rel="next" href="{{ $records->nextPageUrl() }}">Next</a>@endif
    </div>
@endif
