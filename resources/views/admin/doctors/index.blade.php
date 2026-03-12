<x-dashboard>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Doctors</h2>
        <a class="btn btn-success px-4 py-2 mx-5" href="{{ route('dashboard.doctor.create') }}">Add</a>
    </div>

    <table class="table">
        <thead class="table-light">

            <tr>
                <th scope="col">ID</th>
                <th scope="col">Name</th>
                <th scope="col">Specialty</th>
                <th scope="col">Actions</th>

            </tr>
        </thead>
        <tbody>
            @forelse ($doctors as $doctor)
                <tr>

                    <td>{{ $doctor->id }}</td>
                    <td>{{ $doctor->name }}</td>
                    {{-- <td>{{ $doctor->specialty_id }}</td> --}}
                    <td>{{ $doctor->specialty?->name ?? '-' }}</td>


                    <td>
                        <div class="d-flex gap-2">
                            <a class="btn btn-primary btn-sm"
                                href="{{ route('dashboard.doctor.edit', $doctor->id) }}">
                                Edit
                            </a>

                            <form action="{{ route('dashboard.doctor.destroy', $doctor->id) }}" method="POST"
                                class="d-inline">
                                @csrf
                                @method('delete')
                                <button class="btn btn-danger btn-sm">Delete</button>
                            </form>

                            <a class="btn btn-warning btn-sm"
                                href="{{ route('dashboard.doctor.show', $doctor->id) }}">
                                Show
                            </a>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">No Doctors</td>
                </tr>
            @endforelse




        </tbody>
    </table>


</x-dashboard>
