<x-dashboard>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>New Post</h2>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <form action="{{ route('dashboard.post.update', $post->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('put')

                <!-- Title -->
                <div class="mb-3">
                    <label class="form-label">Title</label>
                    <input type="text" name="title" class="form-control" value="{{ $post->title }}">
                </div>

                <!-- Excerpt -->
                <div class="mb-3">
                    <label class="form-label">Excerpt</label>
                    <textarea name="excerpt" class="form-control" rows="3">{{ $post->excerpt }}</textarea>
                </div>


                <label class="form-label">Body Paragraphs</label>
                <textarea id="description" name="body">{{ $post->body }}</textarea>

                <script>
                    ClassicEditor
                        .create(document.querySelector('#description'))
                        .catch(error => console.error(error));
                </script>

                <!-- Specialty -->
                <div class="mb-3">
                    <label class="form-label">Specialty</label>
                    <select name="specialty_id" class="form-control">
                        <option value="">Choose Specialty</option>
                        @foreach ($specialties as $specialty)
                            <option value="{{ $specialty->id }}" @selected($post->specialty_id == $specialty->id)>
                                {{ $specialty->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Category -->
                <div class="mb-3">
                    <label class="form-label">Category</label>
                    <select name="categories_id" class="form-control">
                        <option value="">Choose Category</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}"@selected($post->category_id == $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Image -->
                <div class="mb-3">
                    <label class="form-label">Image</label>
                    <input type="file" name="image" class="form-control"value="{{ $post->image }}">
                </div>

                <!-- Submit -->
                <div class="text-end">
                    <button type="submit" class="btn btn-success px-4">
                        Save
                    </button>
                </div>

            </form>

        </div>
    </div>

</x-dashboard>
