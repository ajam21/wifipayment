<div class="page-header">
    <h3 class="fw-bold mb-3">{{ $title }}</h3>
    <ul class="breadcrumbs mb-3">
        <li class="nav-home">
            <a href="{{ route('dashboard') }}">
                <i class="icon-home"></i>
            </a>
        </li>

        @foreach ($breadcrumbs as $breadcrumb)
            <li class="separator">
                <i class="icon-arrow-right"></i>
            </li>
            <li class="nav-item">
                @if (isset($breadcrumb['url']))
                    <a href="{{ $breadcrumb['url'] }}">{{ $breadcrumb['label'] }}</a>
                @else
                    <span>{{ $breadcrumb['label'] }}</span>
                @endif
            </li>
        @endforeach
    </ul>
</div>
