<x-dashboard>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Specialties</h2>

        {{-- <x-message name="danger"/> --}}

        <a class="btn btn-success px-4 py-2 mx-5" href="{{ route('dashboard.specialty.create') }}">Add</a>
    </div>

    <table class="table">
        <thead class="table-light">

            <tr>
                <th scope="col">ID</th>
                <th scope="col">Name</th>
                <th scope="col">Actions</th>

            </tr>
        </thead>
        <tbody>
            @forelse ($specialties as $specialty)
                <tr>

                    <td>{{ $specialty->id }}</td>
                    <td>{{ $specialty->name }}</td>

                    <td>
                        <div class="d-flex gap-2">
                            <a class="btn btn-primary btn-sm"
                                href="{{ route('dashboard.specialty.edit', $specialty->id) }}">
                                Edit
                            </a>

                            <form action="{{ route('dashboard.specialty.destroy', $specialty->id) }}" method="POST"
                                class="d-inline">
                                @csrf
                                @method('delete')
                                <button class="btn btn-danger btn-sm">Delete</button>
                            </form>

                            <a class="btn btn-warning btn-sm"
                                href="{{ route('dashboard.specialty.show', $specialty->id) }}">
                                Show
                            </a>
                        </div>
                    </td>

                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">No Specialties</td>
                </tr>
            @endforelse




        </tbody>
    </table>


</x-dashboard>
