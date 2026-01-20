<div class="product-card">
    <div class="post-title">
        {{ $post->title }}
    </div>
    <div class="category">
        {{ $post->content }}
    </div>
    <div class="delete-form">
        <button type="button" class="delete-btn" data-id="{{ $post->id }}">
            Удалить
        </button>
    </div>
</div>