@foreach($posts as $post)
    <div class="product-card">
        <h3>{{ $post->title }}</h3>
        <p>{{ $post->content }}</p>
        <button class="delete-btn" data-id="{{ $post->id }}">Удалить</button>
    </div>
@endforeach