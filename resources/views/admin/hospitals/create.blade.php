<x-dashboard>

    <div class="flex items-center justify-between mb-4">
        <h2>New Hospital</h2>
    </div>


    <div class="card">
        <div class="card-body">

            <form action="{{ route('dashboard.hospital.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <!-- Name -->
                <div class="mb-3">
                    <label for="name" class="form-label">Hospital Name</label>
                    <input type="text" id="name" name="name" class="form-control"
                        placeholder="Enter hospital name" required>
                </div>

                <!-- Address -->
                <div class="mb-3">
                    <label for="address" class="form-label">Address</label>
                    <input type="text" id="address" name="address" class="form-control" placeholder="Enter address"
                        required>
                </div>

                <div class="mb-3">
                    <label>Bio</label>
                    <textarea name="bio" class="form-control"></textarea>
                </div>

                <!-- Builder Year -->
                <div class="mb-3">
                    <label for="builder_year" class="form-label">Builder Year</label>
                    <input type="number" id="builder_year" name="builder_year" class="form-control"
                        placeholder="Enter building year" required>
                </div>

                <!-- Beds -->
                <div class="mb-3">
                    <label for="beds" class="form-label">Beds</label>
                    <input type="number" id="beds" name="beds" class="form-control"
                        placeholder="Number of beds" required>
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
