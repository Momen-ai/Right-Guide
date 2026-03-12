<x-dashboard>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Posts</h2>
        <a class="btn btn-success" href="{{ route('dashboard.post.create') }}">Add Post</a>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Excerpt</th>
                <th>Specialty</th>
                <th>Category</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($posts as $post)
                <tr>
                    <td>{{ $post->id }}</td>
                    <td>{{ $post->title }}</td>
                    <td>{{ $post->excerpt }}</td>
                    <td>{{ $post->specialty->name ?? '-' }}</td>
                    <td>{{ $post->category->name ?? '-' }}</td>
                    <td class="d-flex gap-2">
                        <a class="btn btn-primary btn-sm" href="{{ route('dashboard.post.edit', $post->id) }}">Edit</a>
                        <form action="{{ route('dashboard.post.destroy', $post->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('delete')
                            <button class="btn btn-danger btn-sm">Delete</button>
                        </form>
                        <a class="btn btn-warning btn-sm" href="{{ route('dashboard.post.show', $post->id) }}">Show</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">No posts</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</x-dashboard>

