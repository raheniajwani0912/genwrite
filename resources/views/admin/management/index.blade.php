@extends('admin.layouts.app')

@section('title', "Pen It - Management")

@section('main-content')
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Tags</h1>
        <a href="{{ route('admin.tags.create') }}" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
                class="fas fa-cog fa-sm text-white-50"></i> Create Tag</a>
    </div>

    @include('admin.layouts._alerts')

    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-md-12">
                    <table class="table table-bordered table-striped">
                        <thead>
                        <th>Id</th>
                        <th>Name</th>
                        <th>Role</th>
                        <th>Actions</th>
                        </thead>
                        <tbody>
                        @foreach($users as $user)
                            <tr>
                                <td>{{ $user->id }}</td>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->role }}</td>
                                <td>
                                    @can('update',$user)
                                    <form action="{{ route('admin.management.store', $user->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-outline-success">
                                            <i class="fas fa-user-shield"></i> Make Admin
                                        </button>
                                    </form>
                                    @endcan

                                    @can('delete',$user)
                                    <form action="{{route('admin.management.destroy',$user->id)}}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-outline-danger">
                                            <i class="fas fa-user-slash"></i> Remove Admin
                                        </button>
                                    </form>
                                    @endcan
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div> <!-- END OF COL -->
            </div><!-- END OF ROW -->
        </div>
        <div class="card-footer">
            <div class="row">
                <div class="col-md-12">
                    {{ $users->links('vendor.pagination.bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>
@endsection



