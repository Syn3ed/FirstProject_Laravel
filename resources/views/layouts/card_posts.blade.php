<div class="post-form-container">
    <h3 class="form-title">Создание новой записи</h3>

    <div class="post-form">
        @csrf
        <div class="form-group">
            <label for="postTitle" class="form-label">Заголовок</label>
            <input type="text" id="postTitle" name="title" class="form-input">
        </div>
        <div class="form-group">
            <label for="postContent" class="form-label">Текст</label>
            <textarea id="postContent" name="content" class="form-textarea" rows="4"></textarea>
        </div>
        <button type="submit" class="form-submit" id="form-submit">
            Отправить
        </button>
    </div>
</div>


<div class="posts" id="posts-container">
    @foreach ($posts as $post)
        <div class="product-card" id="post-{{ $post->id }}">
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
    @endforeach
</div>
{{-- селекторы jquery, события  --}}



<script>
    $(document).ready(function() {
        $('#form-submit').on('click', function() {
            let titleValue = $('#postTitle').val();
            let contentValue = $('#postContent').val();
            let container = $('#posts-container');

            if (titleValue === '' || contentValue === '') {
                alert('Заполните поля');
                return;
            }
            $.ajax({
                url: "{{ route('posts.create') }}",
                method: 'POST',
                dataType: 'json',
                data: {
                    _token: "{{ csrf_token() }}",
                    title: titleValue,
                    content: contentValue
                },
                success: function(response) {

                    console.log('Успех:', response.posts.id);
                    $('#postTitle').val('');
                    $('#postContent').val('');
                    console.log('Успех:', response.posts);
                    if (response.posts) {
                        let newPostHtml = '';
                        newPostHtml = `
                                <div class="product-card" >
                                    <div class="post-title">
                                        ${response.posts.title}
                                    </div>
                                    <div class="category">
                                        ${response.posts.content}
                                    </div>
                                   <div class="delete-form">
                                       <button type="button" class="delete-btn" data-id="${response.posts.id}">
                                        Удалить
                                       </button>
                                  </div>
                                </div>
                            `;
                        $('#posts-container').append(newPostHtml);
                    }
                },


            });
        });




        $(document).on('click', '.delete-btn', function() {
            let postId = $(this).data('id');
            let postCard = $(this).closest('.product-card');
            console.log(postId)

            $.ajax({
                url: "{{ route('posts.delete') }}",
                method: 'POST',
                dataType: 'json',
                data: {
                    _token: "{{ csrf_token() }}",
                    id: postId
                },
                success: function(response) {
                    console.log('Успех:', response);
                    postCard.remove();
                },
                error: function(xhr, status, error) {
                console.error('Error:', error);
                console.error('Response:', xhr.responseText);
            }
            });



        });

    });
</script>















<style>
    .delete-form {
        display: grid;
        justify-items: end;
    }

    .post-form-container {
        border-radius: 12px;
        padding: 25px;
        margin: 20px auto;
        box-shadow: 0 20px 20px rgba(0, 0, 0, 0.3);
    }

    .post-form {
        display: flex;
        flex-direction: column;
        gap: 18px;
    }

    .form-group {
        display: flex;
        flex-direction: column;
    }


    .form-input,
    .form-textarea {
        background: #ffffff;
        border: 2px solid #e0e0e0;
        border-radius: 8px;
        padding: 12px 15px;
        font-size: 16px;
        color: #424242;
        transition: all 0.3s ease;
    }

    .form-input:focus,
    .form-textarea:focus {
        outline: none;
        border-color: #9e9e9e;
        box-shadow: 0 0 0 3px rgba(158, 158, 158, 0.1);
    }


    .form-submit {
        background: #757575;
        color: white;
        border: none;
        border-radius: 8px;
        padding: 14px 20px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        margin-top: 10px;
    }

    .form-submit:hover {
        background: #616161;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
    }

    .form-submit:active {
        transform: translateY(0);
    }

    .delete-btn {
        background: #dc3545;
        color: white;
        border: none;
        padding: 8px 16px;
        border-radius: 4px;
        cursor: pointer;
        font-size: 14px;
        margin-top: 10px;
        display: grid;
        justify-items: end;
    }
</style>
