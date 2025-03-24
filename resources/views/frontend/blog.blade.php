@extends('frontend.layouts.app')

@section('main-content')
    <div class="blog-three-mini">
        <h2 class="color-dark">
            <a href="#">{{ $post->title }}</a>
        </h2>
        <div class="blog-three-attrib">
            <div><i class="fa fa-calendar"></i> {{$post->created_at->diffForHumans()}} |</div> |
            <div><i class="fa fa-pencil"></i><a href="#">{{$post->author->name}}</a></div> |
            <div><i class="fa fa-comment-o"></i><a href="#">{{$post->comments->count()}}</a></div>
        </div>


        <div class="flex flex-col md:flex-row items-start gap-6 p-6 border border-gray-300 rounded-lg shadow-lg bg-white max-w-2xl mx-auto">
            <div class="md:w-1/3">
                <img src="{{ asset($post->thumbnail_path) }}" alt="Blog Image" class="rounded-lg shadow-md w-full h-auto object-cover">
            </div>
        </div>
        <div class="mt-9 p-4 bg-gray-100 rounded-lg shadow-md max-w-2xl mx-auto">
            <p class="text-xl font-bold text-gray-900 mb-2 flex items-center">
                <i class="fa fa-tags mr-2"></i> Tags:
                @foreach($post->tags as $tag)
                    <span> {{ $tag->name }}</span>
                @endforeach
            </p>
        </div>
    </div>
    {{-- <div class="blog-post-comment-container">
        <h5><i class="fa fa-comments-o mb25"></i> {{$post->comments->count()}} Comments</h5>
        @foreach($post->comments as $comment)
            <div class="blog-post-comment-container">
                <div class="blog-post-comment">
                    <img src="{{ asset($post->author->user_profile) }}" class="img-circle" alt="image">
                    <span class="blog-post-comment-name">{{$comment->name}}</span> {{$comment->created_at->diffForHumans()}}
                    <button class="button button-default text-dark button-sm pull-right text-gray replyButton"><i class="fa fa-comment"></i> Reply</button>
                    <p>{{$comment->body}}</p>

                    @if ($comment->reply_id!=null)
                        <img src="{{ asset($post->author->user_profile) }}" class="img-circle" alt="image">
                        <span class="blog-post-comment-name">{{$comment->name}}</span> {{$comment->created_at->diffForHumans()}}
                        <p>{{$comment->body}}</p>
                    @endif

                    <!-- Reply Form (Initially Hidden) -->
                    <div class="replyForm" style="display: none;">
                        <form method="POST" action="{{ route('comments.reply', ['comment' => $comment->id]) }}">
                            @csrf
                            <input type="hidden" name="post_id" value="{{ $comment->post_id }}">
                            <input type="hidden" name="reply_id" value="{{ $comment->id }}">
                            <input type="hidden" name="comment_id" value="{{ $comment->id }}">
                            <textarea name="body" class="form-control" placeholder="Your Reply" required></textarea>
                            <button type="submit" class="mt25 button button-pasific button-sm center-block mb25">Submit Reply</button>
                        </form>
                    </div>
                    </div>
            </div>
        @endforeach

            <button class="button button-default button-sm center-block button-block mt25 mb25 text-dark">Load More Comments</button>
    </div> --}}
    <div class="blog-post-comment-container">
        <h5><i class="fa fa-comments-o mb25"></i> {{ $post->comments->count() }} Comments</h5>

        @foreach($post->comments->sortByDesc('created_at') as $comment)
            <div class="blog-post-comment">
                <img src="{{ asset($comment->commentor_profile) }}" class="img-circle" alt="image">
                <span class="blog-post-comment-name">{{ $comment->name }}</span> {{ $comment->created_at->diffForHumans() }}
                <button class="button button-default text-dark button-sm pull-right text-gray replyButton">
                    <i class="fa fa-comment"></i> Reply
                </button>
                <p>{{ $comment->body }}</p>

                <div class="replyForm" style="display: none; margin-left: 20px; margin-top: 10px;">
                    <form method="POST" action="{{ route('comments.reply', ['comment' => $comment->id]) }}">
                        @csrf
                        <input type="hidden" name="post_id" value="{{ $comment->post_id }}">
                        <input type="hidden" name="reply_id" value="{{ $comment->id }}">
                        <textarea name="body" class="form-control" placeholder="Your Reply" required></textarea>
                        <button type="submit" class="mt25 button button-pasific button-sm center-block mb25">Submit Reply</button>
                    </form>
                </div>

                <!-- Replies Section -->
                @foreach($post->comments as $reply)
                    @if ($reply->reply_id === $comment->id)
                        <div class="blog-post-reply" style="margin-left: 40px; margin-top: 10px; border-left: 2px solid #ccc; padding-left: 10px;">
                            <img src="{{ asset($comment->commentor_profile) }}" class="img-circle" alt="image">
                            <span class="blog-post-comment-name">{{ $reply->name }}</span> {{ $reply->created_at->diffForHumans() }}
                            <p>{{ $reply->body }}</p>
                        </div>
                    @endif
                @endforeach
            </div>
        @endforeach
    </div>

    <div class="blog-post-leave-comment">
        <h5><i class="fa fa-comment mt25 mb25"></i> Leave Comment</h5>

        <form action="{{ route('comments.store') }}" method="POST">
            @csrf
            <input type="hidden" name="post_id" value="{{ $post->id }}">
            <input type="text" name="name" class="blog-leave-comment-input" placeholder="name" required>
            <textarea name="body" class="blog-leave-comment-textarea"></textarea>
            <button class="button button-pasific button-sm center-block mb25">Leave Comment</button>
        </form>

    </div>

@endsection

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const replyButtons = document.querySelectorAll('.replyButton');
        replyButtons.forEach(function (button) {
            button.addEventListener('click', function () {
                const replyForm = button.nextElementSibling;
                replyForm.style.display = (replyForm.style.display === 'none') ? 'block' : 'none';
            });
        });
    });
</script>
