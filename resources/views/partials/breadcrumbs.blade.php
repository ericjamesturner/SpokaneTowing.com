@push('schema')
    @include('partials.schema-breadcrumb', ['items' => $crumbs])
@endpush
<nav aria-label="Breadcrumb" class="breadcrumb">
    @foreach ($crumbs as $crumb)
        @if ($loop->last)
            <span aria-current="page">{{ $crumb['name'] }}</span>
        @else
            <a href="{{ $crumb['url'] }}">{{ $crumb['name'] }}</a>
            <x-icon name="chevron"/>
        @endif
    @endforeach
</nav>
