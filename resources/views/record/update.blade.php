<x-layout>
    <div class="flex items-center justify-center h-screen">
        @php ds($errors) @endphp
        <form enctype="multipart/form-data" method="post" action="{{ route('record.update', $record->id) }}">
            <fieldset class="fieldset bg-base-200 border-base-300 rounded-box border p-4">
                <legend class="fieldset-legend text-lg">Edit Record Details</legend>
                @csrf
                @method('PATCH')
                <div class="grid md:grid-cols-2 md:gap-10">
                    <fieldset class="w-xs space-y-2">
                        <label class="label">Name</label>
                        <input type="text" class="input" placeholder="Enter name here..." name="name"
                               value="{{ old('name',$record->name) }}"/>
                        <span class="text-red-500">{{ implode($errors->get('name')) }}</span>

                        <label class="label">Email</label>
                        <input type="email" class="input" placeholder="email@example.com" name="email"
                               value="{{ $record->email }}"/>
                        <span class="text-red-500">{{ implode($errors->get('email')) }}</span>

                        <label class="label">Phone No.</label>
                        <input type="number" class="input" placeholder="xxxxx-xxxxx" name="phone_no"
                               value="{{ $record->phone_no }}"/>
                        <span class="text-red-500">{{ implode($errors->get('phone_no')) }}</span>

                        <label class="label">Role</label>
                        <select name="role" id="" class=" block w-xs p-3 text-gray-200 border border-gray-600 rounded-sm">
                            <option
                                value="viewer" @checked($record->role === 'viewer')>
                                viewer
                            </option>
                            <option value="admin" @checked($record->role === 'viewer')>
                                admin
                            </option>
                            <option
                                value="editor" @checked($record->role === 'viewer')>
                                Editor
                            </option>
                        </select>
                        <span class="text-red-500">{{ implode($errors->get('role')) }}</span>

                        <label class="label">Gender</label>

                        <label class="label block">
                            <input type="radio" class="radio radio-xs" name="gender"
                                   value="male" @checked($record->gender === 'male')/>
                            Male
                            <input type="radio" class="radio radio-xs" name="gender"
                                   value="female" @checked($record->gender === 'female')/>
                            Female
                            <input type="radio" class="radio radio-xs" name="gender"
                                   value="others" @checked($record->gender === 'others')/>
                            Others
                        </label>
                        <span class="text-red-500">{{ implode($errors->get('gender')) }}</span>

                    </fieldset>

                    <fieldset class="w-xs space-y-2">

                        <label class="label">Date of Birth</label>
                        <input type="date" class="input text-gray-400" name="date_of_birth"
                               value="{{ $record->date_of_birth }}"/>
                        <span class="text-red-500">{{ implode($errors->get('date_of_birth')) }}</span>

                        <label class="label">Interests</label>
                        <div class="label block">
                            <input type="checkbox" class="checkbox checkbox-xs" name="interests[]"
                                   value="laravel" @checked(str_contains($record->interests, 'laravel'))/>
                            Laravel
                            <input type="checkbox" class="checkbox checkbox-xs" name="interests[]"
                                   value="php" @checked(str_contains($record->interests, 'php'))/>
                            PHP
                            <input type="checkbox" class="checkbox checkbox-xs" name="interests[]"
                                   value="wordpress" @checked(str_contains($record->interests, 'wordpress'))>
                            Wordpress
                        </div>
                        <span class="text-red-500">{{ implode('<br>',$errors->get('interests')) }}</span>

                        <label class="label block">Profile Image</label>
                        <div class="avatar">
                            <div class="w-30 rounded">
                                <img src="{{ asset('storage/'.$record->profile_image_link) }}" />
                            </div>
                        </div>
                        <input type="file" class="file-input" name="profile_image"/>
                        <label class="label text-xs">Max size 2MB</label>
                        <span class="text-red-500">{{ implode($errors->get('profile_image')) }}</span>

                    </fieldset>
                </div>

                <button class="btn btn-warning block" type="submit">Update</button>
            </fieldset>
        </form>
    </div>
</x-layout>
