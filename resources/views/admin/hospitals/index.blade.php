<x-dashboard>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Hospitals</h2>

        {{-- <x-message name="danger"/> --}}

        <a class="btn btn-success px-4 py-2 mx-5" href="{{ route('dashboard.hospital.create') }}">Add</a>
    </div>

    <table class="table">
        <thead class="table-light">

            <tr>
                <th scope="col">ID</th>
                <th scope="col">Name</th>
                <th scope="col">Address</th>
                <th scope="col">Builder Year</th>
                <th scope="col">Beds</th>
                {{-- <th scope="col">Bio</th> --}}
                <th scope="col">Actions</th>

            </tr>
        </thead>
        <tbody>
            @forelse ($hospitals as $hospital)
                <tr>

                    <td>{{ $hospital->id }}</td>
                    <td>{{ $hospital->name }}</td>
                    <td>{{ $hospital->address }}</td>
                    <td>{{ $hospital->builder_year }}</td>
                    <td>{{ $hospital->beds }}</td>
                    
                    <td>
                        <div class="d-flex gap-2">
                            <a class="btn btn-primary btn-sm"
                                href="{{ route('dashboard.hospital.edit', $hospital->id) }}">
                                Edit
                            </a>

                            <form action="{{ route('dashboard.hospital.destroy', $hospital->id) }}" method="POST"
                                class="d-inline">
                                @csrf
                                @method('delete')
                                <button class="btn btn-danger btn-sm">Delete</button>
                            </form>

                            <a class="btn btn-warning btn-sm"
                                href="{{ route('dashboard.hospital.show', $hospital->id) }}">
                                Show
                            </a>
                        </div>
                    </td>

                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">No Hospitals</td>
                </tr>
            @endforelse




        </tbody>
    </table>


</x-dashboard>
