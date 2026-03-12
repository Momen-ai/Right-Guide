{{-- <x-dashboard>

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
                    {{-- <select name="specialty_id" class="form-control">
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




</x-dashboard> --}}

<x-dashboard>

    <div class="flex items-center justify-between mb-4">
        <h2>Edit User</h2>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('dashboard.user.update', $user->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('put')

                <!-- Name -->
                <div class="mb-3">
                    <label for="name" class="form-label">User Name</label>
                    <input type="text" id="name" name="name" class="form-control" value="{{ $user->name }}" required>
                </div>

                <!-- Email -->
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" id="email" name="email" class="form-control" value="{{ $user->email }}" required>
                </div>

                <!-- Phone -->
                <div class="mb-3">
                    <label for="phone" class="form-label">Phone</label>
                    <input type="text" id="phone" name="phone" class="form-control" value="{{ $user->phone }}" required>
                </div>

                <!-- Password -->
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" id="password" name="password" class="form-control"
                        placeholder="Leave blank to keep current password">
                </div>

                <!-- Role -->
                <div class="mb-3">
                    <label for="role" class="form-label">Role</label>
                    <select name="role" id="role" class="form-control" required>
                        <option value="user" @selected($user->role == 'user')>User</option>
                        <option value="admin" @selected($user->role == 'admin')>Admin</option>
                    </select>
                </div>

                <!-- Image -->
                <div class="mb-3">
                    <label for="image" class="form-label">Image</label>
                    <input type="file" id="image" name="image" class="form-control"
                        value="{{ $user->image }}">
                </div>

                <button type="submit" class="btn btn-primary px-3">Update</button>
            </form>
        </div>
    </div>

</x-dashboard>

