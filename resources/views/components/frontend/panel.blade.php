@props(['title' => null, 'subtitle' => null])
<section {{ $attributes->class(['tenant-panel']) }}>
 @if($title)<header class="tenant-panel-heading"><div><h2>{{ $title }}</h2>@if($subtitle)<p>{{ $subtitle }}</p>@endif</div>@isset($actions){{ $actions }}@endisset</header>@endif
 {{ $slot }}
</section>