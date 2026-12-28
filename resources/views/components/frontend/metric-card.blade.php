@props(['label', 'value' => '—', 'description' => null, 'icon' => '◈', 'tone' => 'teal'])
<article class="tenant-metric tenant-metric--{{ $tone }}">
 <div class="tenant-metric-icon" aria-hidden="true">{{ $icon }}</div>
 <div><p>{{ $label }}</p><strong>{{ $value }}</strong>@if($description)<small>{{ $description }}</small>@endif</div>
</article>