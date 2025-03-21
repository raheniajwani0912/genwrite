@extends('admin.layouts.app')

@section('page-level-styles')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" type="text/css" href="https://unpkg.com/trix@2.0.8/dist/trix.css">
@endsection

@include('admin.layouts._alerts')
@section('main-content')

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Create Profile</h1>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <form action="{{route('admin.profile.store')}}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label for="excerpt" class="form-label">Name</label>
                            <input type="text"
                                   class="form-control @error('name')is-invalid @enderror"
                                   name="name"
                                   value="{{old('name')}}"
                                   id="name"/>
                            @error('name')
                            <span class="text-danger text-sm">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="excerpt" class="form-label">Email</label>
                            <input class="form-control @error('email')is-invalid @enderror"
                                      name="email"
                                      id="email"
                            {{old('email')}} />
                            @error('email')
                            <span class="text-danger text-sm">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="bio" class="form-label">Add your bio</label>
                            <textarea class="form-control @error('bio')is-invalid @enderror"
                                      name="bio"
                                      id="bio"
                            >{{old('bio')}}</textarea>
                            @error('bio')
                            <span class="text-danger text-sm">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="thumbnail" class="form-label m-2">Thumbnail</label>
                            <input type="file"
                                   accept="image/*"
                                   class="form-control @error('thumbnail')is-invalid @enderror"
                                   name="thumbnail"
                                   value="{{old('thumbnail')}}"
                                   id="thumbnail"
                            />
                            @error('thumbnail')
                            <span class="text-danger text-sm">{{ $message }}</span>
                            @enderror
                        </div>
                        <input type="submit" class="btn btn-outline-primary mt-3" value="Create Profile">
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('page-level-scripts')
@endsection
