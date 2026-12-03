@props(['href', 'image', 'label'])

<a href="{{ $href }}" class="category-image-card">
    <div class="category-image-wrap">
        <img src="{{ $image }}" width="540" height="400" loading="lazy" decoding="async" alt="" class="category-image-card-img">
    </div>
    <span class="category-image-card-foot">
        <strong>{{ $label }}</strong>
        <span class="category-image-card-arrow"><x-store-icon name="arrow-right" :size="18"/></span>
    </span>
</a>
