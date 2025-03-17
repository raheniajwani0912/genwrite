@extends('frontend.layouts.app')

@section('main-content')
    <div class="blog-three-mini">
        <h2 class="color-dark">
            <a href="#">{{ $post->title }}</a>
        </h2>
        <div class="blog-three-attrib">
            <div><i class="fa fa-calendar"></i>Dec 15 2015</div> |
            <div><i class="fa fa-pencil"></i><a href="#">Harry Boo</a></div> |
            <div><i class="fa fa-comment-o"></i><a href="#">90 Comments</a></div> |
            <div><a href="#"><i class="fa fa-thumbs-o-up"></i></a>150 Likes</div> |
            <div>
                Share:  <a href="#"><i class="fa fa-facebook-official"></i></a>
                <a href="#"><i class="fa fa-twitter"></i></a>
                <a href="#"><i class="fa fa-linkedin"></i></a>
                <a href="#"><i class="fa fa-google-plus"></i></a>
                <a href="#"><i class="fa fa-pinterest"></i></a>
            </div>
        </div>

        <img src="{{ asset($post->thumbnail_path) }}" alt="Blog Image" class="img-responsive">
        {!! $post->body !!}
        <div class="blog-post-read-tag mt50">
            <i class="fa fa-tags"></i> Tags:
            @foreach($post->tags as $tag)
                <a href="#"> {{$tag->name}}</a>,
            @endforeach
        </div>

    </div>
    <div class="blog-post-author mb50 pt30 bt-solid-1">
        <img src="{{ asset($post->author->user_profile) }}" class="img-circle" alt="image">
        <span class="blog-post-author-name">{{$post->author->name}}</span> <a href="https://twitter.com/booisme"><i class="fa fa-twitter"></i></a>
        <p>
            Ut enim ad minima veniam, quis nostrum exercitationem ullam corporis suscipit laboriosam, nisi ut aliquid ex ea commodi consequatur? Quis autem vel eum iure reprehenderit qui in ea voluptate velit esse quam nihil molestiae consequatur, vel illum qui dolorem eum fugiat quo voluptas nulla pariatur.
        </p>
    </div>

    <div class="blog-post-comment-container">
        <h5><i class="fa fa-comments-o mb25"></i> 20 Comments</h5>
            @foreach($post->comments as $comment)
            <div class="blog-post-comment-container">
                <div class="blog-post-comment">
                    <img src="{{ asset($post->author->user_profile) }}" class="img-circle" alt="image">
                    <span class="blog-post-comment-name">{{$comment->name}}</span> Jan. 20 2016, 10:00 PM
                    <a href="#" class="pull-right text-gray"><i class="fa fa-comment"></i> Reply</a>
                    <p>
                        {{$comment->body}}
                    </p>
                </div>
            </div>
            @endforeach
            <button class="button button-default button-sm center-block button-block mt25 mb25">Load More Comments</button>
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

