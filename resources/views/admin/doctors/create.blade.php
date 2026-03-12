<x-dashboard>

    <div class="flex items-center justify-between mb-4">
        <h2>New Doctor</h2>
    </div>


    <div class="card">
        <div class="card-body">
            <form action="{{ route('dashboard.doctor.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <!-- Name -->
                <div class="mb-3">
                    <label for="name" class="form-label">Doctor Name</label>
                    <input type="text" id="name" name="name" class="form-control"
                        placeholder="Enter doctor name" required>
                </div>

                <div class="mb-3">
                    <label for="specialty" class="form-label">Specialty Name</label>
                    {{-- <input type="text" id="specialty" name="specialty" class="form-control"
                        placeholder="Enter specialty name" required> --}}
                        <select name="specialty_id" class="form-control" required>
    <option value="">Choose Specialty</option>
    @foreach ($specialties as $specialty)
        <option value="{{ $specialty->id }}">
            {{ $specialty->name }}
        </option>
    @endforeach
</select>

                </div>

                <div class="mb-3">
                    <label>Bio</label>
                    <textarea name="bio" class="form-control"></textarea>
                </div>

                <div class="mb-3">
                    <label for="image" class="form-label"> Image </label>
                    <input type="file" id="image" name="image" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-success px-3">Save</button>

            </form>

        </div>
    </div>




</x-dashboard>
