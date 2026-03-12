<x-dashboard>

    <div class="flex items-center justify-between mb-4">
        <h2>Edit Specialty</h2>
    </div>


    <div class="card">
        <div class="card-body">

            <form action="{{ route('dashboard.specialty.update', $specialty->id) }}" method="POST"
                enctype="multipart/form-data">
                @csrf
                @method('put')
                <!-- Name -->
                <div class="mb-3">
                    <label for="name" class="form-label">Specialty Name</label>
                    <input type="text" id="name" name="name" class="form-control"
                        value="{{ $specialty->name }}">
                </div>

                
                <div class="mb-3">
                    <label for="image" class="form-label">Image</label>
                    <input type="file" id="image" name="image" class="form-control" value="{{ $specialty->image }}">
                </div>


                <button type="submit" class="btn btn-primary px-3">Update</button>


            </form>

        </div>
    </div>




</x-dashboard>
