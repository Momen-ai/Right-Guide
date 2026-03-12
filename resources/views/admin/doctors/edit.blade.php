<x-dashboard>

    <div class="flex items-center justify-between mb-4">
        <h2>Edit Doctor</h2>
    </div>


    <div class="card">
        <div class="card-body">

            <form action="{{ route('dashboard.doctor.update', $doctor->id) }}" method="POST">
                @csrf
                @method('put')
                <!-- Name -->
                <div class="mb-3">
                    <label for="name" class="form-label">Doctor Name</label>
                    <input type="text" id="name" name="name" class="form-control" value="{{ $doctor->name }}">
                </div>

                <div class="mb-3">
                    <label for="specialty" class="form-label">Specialty Name</label>
                    {{-- <input type="text" id="specialty" name="specialty" class="form-control" value="{{ $doctor->specialty_id }}"> --}}
                    <select name="specialty_id" class="form-control">
                        @foreach ($specialties as $specialty)
                            <option value="{{ $specialty->id }}" @selected($doctor->specialty_id == $specialty->id)>
                                {{ $specialty->name }}
                            </option>
                        @endforeach
                    </select>

                </div>

                <!-- Bio -->
                <div class="mb-3">
                    <label>Bio</label>
                    <textarea name="bio" class="form-control" rows="4">{{ $doctor->bio }}</textarea>
                </div>

                <div class="mb-3">
                    <label for="image" class="form-label">Image</label>
                    <input type="file" id="image" name="image" class="form-control"
                        value="{{ $doctor->image }}">
                </div>

                <button type="submit" class="btn btn-primary px-3">Update</button>


            </form>

        </div>
    </div>




</x-dashboard>
