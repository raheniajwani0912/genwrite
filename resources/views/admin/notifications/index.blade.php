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
                            <th>Post Image</th>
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
                                            <img src="{{env('APP_URL')}}/storage/{{ $post->thumbnail }}" class="img-fluid" width="100">
                                        </td>
                                        <td>{{ $comment->name }}</td>
                                        <td>{{ $comment->body }}</td>
                                        <td>
                                            <form action="{{route('comments.approve',$comment->id)}}
                                            " method="POST">
                                                @csrf
                                                <button type="submit" class="btn btn-outline-success approveComment" {{ $comment->is_approved ? 'disabled' : ''}}>
                                                    <i class="fas fa-user-shield"></i> {{ $comment->is_approved ? 'Approved' : 'Approve' }}
                                                </button>
                                            </form>

                                            <form action="{{route('comments.disapprove',$comment->id)}}
                                            " method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger mr-3">
                                                    <i class="fas fa-user-shield"></i> Dissapprove comment
                                                </button>
                                            </form>

                                        </td>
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

<script>

</script>
