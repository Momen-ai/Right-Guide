<x-dashboard>

    <div class="flex items-center justify-between mb-4">
        <h2>New Specialty</h2>
    </div>


    <div class="card">
        <div class="card-body">

            <form action="{{ route('dashboard.specialty.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <!-- Name -->
                <div class="mb-3">
                    <label for="name" class="form-label">Specialty Name</label>
                    <input type="text" id="name" name="name" class="form-control"
                        placeholder="Enter specialty name" required>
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
