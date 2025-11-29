@extends('layout.app')

@section('title', 'View Blog | Blog Management System')

@section('content')
    <div class="mb-3">
        <a href="{{ route('blogs.index') }}" class="btn btn-outline-secondary">Back to Blogs</a>
    </div>
    <div class="d-flex justify-content-center">
        <div class="col-sm-12 col-md-12 col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h4>{{ $blog->blog_name }}</h4>
                    <small class="text-muted">Posted on: {{ $blog->created_at->format('F j, Y') }}</small>
                </div>
                <div class="card-body">
                    <div class="blog-content">
                        {!! $blog->blog_content !!}
                    </div>
                </div>
                <div class="card-footer text-muted">
                    URL: {{ $blog->blog_url }}
                </div>
            </div>
        </div>
    </div>
@endsection
