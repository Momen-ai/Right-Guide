<x-dashboard>

    <div class="flex items-center justify-between mb-4">
        <h2>Edit Hospital</h2>
    </div>


    <div class="card">
        <div class="card-body">

            <form action="{{ route('dashboard.hospital.update', $hospital->id) }}" method="POST"
                enctype="multipart/form-data">
                @csrf
                @method('put')
                <!-- Name -->
                <div class="mb-3">
                    <label for="name" class="form-label">Hospital Name</label>
                    <input type="text" id="name" name="name" class="form-control"
                        value="{{ $hospital->name }}">
                </div>

                <!-- Address -->
                <div class="mb-3">
                    <label for="address" class="form-label">Address</label>
                    <input type="text" id="address" name="address" class="form-control"
                        value="{{ $hospital->address }}">
                </div>

                <!-- Bio -->
                <div class="mb-3">
                    <label>Bio</label>
                    <textarea name="bio" class="form-control" rows="4">{{ $hospital->bio }}</textarea>
                </div>

                <!-- Builder Year -->
                <div class="mb-3">
                    <label for="builder_year" class="form-label">Builder Year</label>
                    <input type="number" id="builder_year" name="builder_year" class="form-control"
                        value="{{ $hospital->builder_year }}">
                </div>

                <!-- Beds -->
                <div class="mb-3">
                    <label for="beds" class="form-label">Beds</label>
                    <input type="number" id="beds" name="beds" class="form-control" value="{{ $hospital->beds }}">
                </div>

                <div class="mb-3">
                    <label for="image" class="form-label">Image</label>
                    <input type="file" id="image" name="image" class="form-control" value="{{ $hospital->image }}">
                </div>


                <button type="submit" class="btn btn-primary px-3">Update</button>


            </form>

        </div>
    </div>




</x-dashboard>
