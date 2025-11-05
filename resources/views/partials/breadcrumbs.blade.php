@if (count($breadcrumbs))
<ol class="breadcrumb">
    @foreach ($breadcrumbs as $breadcrumb)
    @if ($breadcrumb->url && !$loop->last)
    <li class="breadcrumb-item">
        @if($breadcrumb->url == route('home'))
        <a href="{{ $breadcrumb->url }}" class="home-item"><i class="fa fa-home"></i></a>
        @else
        <a href="{{ $breadcrumb->url }}">{{ $breadcrumb->title }}</a>
        @endif
    </li>
    @else
    <li class="breadcrumb-item active">{{ $breadcrumb->title }}</li>
    @endif
    @endforeach
</ol>
@endif
