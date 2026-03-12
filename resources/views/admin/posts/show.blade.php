<x-dashboard>

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Post Details</h2>
        <a href="{{ route('dashboard.post.index') }}" class="btn btn-secondary">
            Back
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <!-- Title -->
            <div class="mb-3">
                <h4 class="fw-bold">Title</h4>
                <p class="text-muted mb-0">{{ $post->title }}</p>
            </div>

            <hr>

            <!-- Excerpt -->
            <div class="mb-3">
                <h5 class="fw-bold">Excerpt</h5>
                <p class="mb-0">{{ $post->excerpt }}</p>
            </div>

            <hr>

            <!-- Body -->
            <div class="mb-3">
                <h5 class="fw-bold">Content</h5>
                <div class="border rounded p-3 bg-light">
                    {{$post->body}}
                </div>
            </div>

            <hr>

            <!-- Specialty & Category -->
            <div class="row mb-3">
                <div class="col-md-6">
                    <h6 class="fw-bold">Specialty</h6>
                    <p class="mb-0">
                        {{ $post->specialty->name ?? '-' }}
                    </p>
                </div>

                <div class="col-md-6">
                    <h6 class="fw-bold">Category</h6>
                    <p class="mb-0">
                        {{ $post->category->name ?? '-' }}
                    </p>
                </div>
            </div>

            <hr>

            <!-- Image -->
            @if ($post->image)
                <div class="mb-3">
                    <h5 class="fw-bold">Image</h5>
                    <img src="{{ asset('image/' . $post->image->image_path) }}" class="img-fluid rounded"
                        style="max-height: 300px">
                </div>
            @endif

            <!-- Actions -->
            <div class="d-flex gap-2 mt-4">
                <a href="{{ route('dashboard.post.edit', $post->id) }}" class="btn btn-primary">
                    Edit
                </a>

                <form action="{{ route('dashboard.post.destroy', $post->id) }}" method="POST"
                    onsubmit="return confirm('Are you sure?')">
                    @csrf
                    @method('delete')
                    <button class="btn btn-danger">
                        Delete
                    </button>
                </form>
            </div>

        </div>
    </div>

</x-dashboard>
