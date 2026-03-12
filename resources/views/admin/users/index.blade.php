<x-dashboard>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Users</h2>
        <a class="btn btn-success px-4 py-2 mx-5" href="{{ route('dashboard.user.create') }}">Add</a>
    </div>

    <table class="table">
        <thead class="table-light">

            <tr>
                <th scope="col">ID</th>
                <th scope="col">Name</th>
                <th scope="col">Email</th>
                <th scope="col">Phone</th>
                <th scope="col">Role</th>
                <th scope="col">Actions</th>

            </tr>
        </thead>
        <tbody>
            @forelse ($users as $user)
                <tr>

                    <td>{{ $user->id }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->phone }}</td>
                    <td>{{ $user->role }}</td>


                    <td>
                        <div class="d-flex gap-2">
                            <a class="btn btn-primary btn-sm"
                                href="{{ route('dashboard.user.edit', $user->id) }}">
                                Edit
                            </a>

                            <form action="{{ route('dashboard.user.destroy', $user->id) }}" method="POST"
                                class="d-inline">
                                @csrf
                                @method('delete')
                                <button class="btn btn-danger btn-sm">Delete</button>
                            </form>

                            <a class="btn btn-warning btn-sm"
                                href="{{ route('dashboard.user.show', $user->id) }}">
                                Show
                            </a>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">No Users</td>
                </tr>
            @endforelse




        </tbody>
    </table>


</x-dashboard>
