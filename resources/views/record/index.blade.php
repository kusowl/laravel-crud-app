<x-layout>
    <div class="p-6 flex justify-between items-center">
        <div>
            <p>Welcome </p>
            <p class="text-xl font-bold">{{ $username ?: 'Guest' }}</p>
        </div>
        <div class="flex gap-6">
            <a href="{{ route('record.create') }}" class="btn btn-accent btn-sm">Add Record</a>
            <form action="{{ route('logout') }}" method="post">
                @method('delete')
                @csrf
                <button class="btn btn-error btn-sm" type="submit">Logout</button>
            </form>
        </div>

    </div>
    <div class="px-6">
        <div class="overflow-x-auto rounded-box border border-base-content/5 bg-base-100 mt-6">
            <table class="table">
                <!-- head -->
                <thead>
                <tr>
                    <th></th>
                    <th>Profile Pic</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone No.</th>
                    <th>Role</th>
                    <th>DOB</th>
                    <th>Interests</th>
                    <th></th>
                </tr>
                </thead>
                <tbody>
                @php
                    $i = 1;
                @endphp
                @if ($records->count() === 0)
                    <td colspan="8" class="text-center">No records found</td>
                @else
                    @foreach ($records as $record)

                        <tr>
                            <td>{{ $i++ }}</td>
                            <td>
                                <div class="avatar">
                                    <div class="w-12 rounded">
                                        <img src="{{ asset('storage/'.$record->profile_image_link) }}"
                                             alt="record profile picture"/>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $record->name }}</td>
                            <td>{{ $record->email }}</td>
                            <td>{{ $record->phone_no }}</td>
                            <td>{{ $record->role }}</td>
                            <td>{{ $record->date_of_birth }}</td>
                            <td>{{ $record->interests }}</td>
                            <td>
                                <a href="{{ route('record.edit', $record->id) }}" class="btn btn-warning">Edit</a>
                                <form action="{{ route('record.destroy', $record->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('delete')
                                    <button class="btn btn-error" type="submit">Delete</button>
                                </form>
                            </td>
                        </tr>

                    @endforeach
                @endif
                </tbody>
            </table>
        </div>
    </div>
</x-layout>
