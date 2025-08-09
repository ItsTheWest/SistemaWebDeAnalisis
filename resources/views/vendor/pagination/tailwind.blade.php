@if ($paginator->onFirstPage())
    <button class="button-b" disabled>&#10094;</button>
@else
    <a href="{{ $paginator->previousPageUrl() }}" class="button-b" rel="prev">&#10094;</a>
@endif

@foreach ($elements as $element)
    @if (is_string($element))
        <button class="button-b disabled">{{ $element }}</button>
    @endif

    @if (is_array($element))
        @foreach ($element as $page => $url)
            @if ($page == $paginator->currentPage())
                <button class="button-b active">{{ $page }}</button>
            @else
                <a href="{{ $url }}" class="button-b">{{ $page }}</a>
            @endif
        @endforeach
    @endif
@endforeach

@if ($paginator->hasMorePages())
    <a href="{{ $paginator->nextPageUrl() }}" class="button-b" rel="next">&#10095;</a>
@else
    <button class="button-b" disabled>&#10095;</button>
@endif

       