@extends('admin.layouts.app')

@section('main-content')
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Notifications</h1>
    </div>

    @include('admin.layouts._alerts')

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <table class="table table-bordered table-striped table-responsive">
                        <thead>
                            <th>Post ID</th>
                            <th>Post Name</th>
                            <th>Commentator Name</th>
                            <th>Comment Body</th>
                            <th>Actions</th>
                        </thead>

                        <tbody>
                            @foreach($posts as $post)
                                @foreach($post->comments as $comment)
                                    <tr>
                                        <td>{{ $post->id }}</td>
                                        <td>
                                            <img src="{{env('APP_URL')}}/storage/{{ $post->thumbnail }}"
                                                 alt="{{ $post->title }}" class="img-fluid" width="100">
                                            <br>{{ $post->title }}
                                        </td>
                                        <td>{{ $comment->name }}</td>
                                        <td>{{ $comment->body }}</td>
                                        {{-- <td>
                                            @can('update', $post)
                                                <a href="{{ route('admin.posts.edit', $post) }}" class="btn btn-outline-warning">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                            @endcan
                                            <button class="btn btn-outline-danger delete-post" data-toggle="modal" data-target="#deleteModal" data-post-id="{{ $post->id }}">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td> --}}
                                    </tr>
                                @endforeach
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="card-footer">
                    {{ $posts->links('vendor.pagination.bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>
@endsection
