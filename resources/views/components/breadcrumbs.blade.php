@php
    try {
        $breadcrumbs = Breadcrumbs::current();
        $hasBreadcrumbs = false;
        
        if ($breadcrumbs) {
            $breadcrumbsList = [];
            foreach ($breadcrumbs as $breadcrumb) {
                if (is_object($breadcrumb)) {
                    $breadcrumbsList[] = [
                        'title' => $breadcrumb->title ?? '',
                        'url' => $breadcrumb->url ?? null
                    ];
                }
            }
            $hasBreadcrumbs = !empty($breadcrumbsList);
        } else {
            $breadcrumbsList = [];
        }
    } catch (\Exception $e) {
        $hasBreadcrumbs = false;
        $breadcrumbsList = [];
    }
@endphp

@if($hasBreadcrumbs && !empty($breadcrumbsList))
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb bg-light p-3 rounded">
            @foreach($breadcrumbsList as $index => $breadcrumb)
                @php
                    $isLast = $index === count($breadcrumbsList) - 1;
                    $hasUrl = !empty($breadcrumb['url']);
                @endphp
                
                @if($hasUrl && !$isLast)
                    <li class="breadcrumb-item">
                        <a href="{{ $breadcrumb['url'] }}" class="text-decoration-none">
                            {{ $breadcrumb['title'] }}
                        </a>
                    </li>
                @else
                    <li class="breadcrumb-item @if($isLast)active @endif" @if($isLast)aria-current="page"@endif>
                        {{ $breadcrumb['title'] }}
                    </li>
                @endif
            @endforeach
        </ol>
    </nav>
@endif
