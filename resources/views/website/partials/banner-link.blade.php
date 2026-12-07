@if ($href = $banner->buttonHref())
    <a class="banner-slide-link btn btn-danger" href="{{ $href }}">{{ $banner->button_text }}</a>
@endif
