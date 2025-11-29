@extends('layout.app')

@section('title', 'Blog Management System')

@section('content')
    <div class="d-flex justify-content-between mb-4">
        <h2>Blog Posts</h2>
        <a href="{{ route('blogs.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Add New Blog
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            @if($blogs->count() > 0)
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>URL</th>
                            <th>Date Added</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($blogs as $blog)
                            <tr>
                                <td>{{ $blog->id }}</td>
                                <td>{{ $blog->blog_name }}</td>
                                <td>{{ $blog->blog_url }}</td>
                                <td>{{ $blog->created_at->format('M j, Y') }}</td>
                                <td class='action-btns'>
                                    <a href="{{ route('blogs.show', $blog->id) }}" class="btn btn-info btn-sm" title="View"><i class="bi bi-eye"></i></a>
                                    <a href="{{ route('blogs.edit', $blog->id) }}" class="btn btn-warning btn-sm" title="Edit"><i class="bi bi-pencil"></i></a>
                                    <form action="{{ route('blogs.destroy', $blog->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" title="Delete" onclick="return confirm('Are you sure you want to delete this blog?')"><i class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="alert alert-info">No blogs were found.</div>
            @endif
        </div>
    </div>
@endsection
