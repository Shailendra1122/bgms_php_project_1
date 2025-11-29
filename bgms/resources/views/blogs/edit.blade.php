@extends('layout.app')

@section('title', 'Edit Blog | Blog Management System')

@section('content')
    <div class="mb-3">
        <h5>Edit Blog</h5>
    </div>
    <div class="d-flex justify-content-center">
        <div class="col-sm-12 col-md-12 col-lg-12">
            <div class="card">
                <div class="card-body">
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('blogs.update', $blog->id) }}" method="post">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label class="form-label">Blog Name</label>
                            <input type="text" class="form-control" name="blog_name" placeholder="Enter Blog Name" value="{{ old('blog_name', $blog->blog_name) }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Blog Content</label>
                            <textarea class="form-control" id="blog_content" name="blog_content" placeholder="Enter Blog Content">{{ old('blog_content', $blog->blog_content) }}</textarea>
                        </div>
                        <div class="mb-3">
                            <a href="{{ route('blogs.index') }}" class="btn btn-danger">Cancel</a>
                            <button type="submit" class="btn btn-success">Update Blog</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="{{ asset('assets/vendors/ckeditor/ckeditor/ckeditor.js') }}"></script>
    <script>
        CKEDITOR.replace("blog_content")
    </script>
@endsection
