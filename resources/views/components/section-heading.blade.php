@props(['eyebrow', 'title'])
<div {{ $attributes->merge(['class' => 'section-heading']) }}>
    <p class="eyebrow">{{ $eyebrow }}</p>
    <h2>{{ $title }}</h2>
</div>
