<x-layout>
    <div class="flex items-center justify-center h-screen">
        @php ds($errors) @endphp
        <form enctype="multipart/form-data" method="post" action="{{ route('record.store') }}">
            <fieldset class="fieldset bg-base-200 border-base-300 rounded-box border p-4">
                <legend class="fieldset-legend text-lg">Fill Record Details</legend>
                @csrf

                <div class="grid md:grid-cols-2 md:gap-10">
                    <fieldset class="w-xs space-y-2">
                        <label class="label">Name</label>
                        <input type="text" class="input" placeholder="Enter name here..." name="name"
                               value="{{ old('name') }}"/>
                        <span class="text-red-500">{{ implode($errors->get('name')) }}</span>

                        <label class="label">Email</label>
                        <input type="email" class="input" placeholder="email@example.com" name="email"
                               value="{{ old('email') }}"/>
                        <span class="text-red-500">{{ implode($errors->get('email')) }}</span>

                        <label class="label">Phone No.</label>
                        <input type="number" class="input" placeholder="xxxxx-xxxxx" name="phone_no"
                               value="{{ old('phone_no') }}"/>
                        <span class="text-red-500">{{ implode($errors->get('phone_no')) }}</span>

                        <label class="label">Role</label>
                        <select name="role" id=""
                                class="p-3 text-gray-400 border border-gray-600 rounded-sm block w-xs">
                            <option value="viewer">Viewer</option>
                            <option value="admin">Admin</option>
                            <option value="editor">Editor</option>
                        </select>
                        <span class="text-red-500">{{ implode($errors->get('role')) }}</span>

                    </fieldset>
                    <fieldset class="w-xs space-y-2">


                        <label class="label block">Gender</label>
                        <label class="label">
                            <input type="radio" class="radio radio-xs" name="gender" value="male"/>
                            Male
                            <input type="radio" class="radio radio-xs" name="gender" value="female"/>
                            Female
                            <input type="radio" class="radio radio-xs" name="gender" value="others"/>
                            Others
                        </label>
                        <span class="text-red-500">{{ implode($errors->get('gender')) }}</span>

                        <label class="label block">Date of Birth</label>
                        <input type="date" class="input text-gray-400" name="date_of_birth"/>
                        <span class="text-red-500">{{ implode($errors->get('date_of_birth')) }}</span>
                        <label class="label block">Interests</label>
                        <div class="label">
                            <input type="checkbox" class="checkbox checkbox-xs" name="interests[]" value="laravel"/>
                            Laravel
                            <input type="checkbox" class="checkbox checkbox-xs" name="interests[]" value="php"/>
                            PHP
                            <input type="checkbox" class="checkbox checkbox-xs" name="interests[]" value="wordpress"/>
                            Wordpress
                        </div>
                        <span class="text-red-500">{{ implode('<br>',$errors->get('interests')) }}</span>

                        <label class="label block">Profile Image</label>
                        <input type="file" class="file-input" name="profile_image"/>
                        <label class="label text-xs">Max size 2MB</label>
                        <span class="text-red-500">{{ implode($errors->get('profile_image')) }}</span>
                    </fieldset>
                </div>
                <button class="btn btn-accent" type="submit">Submit</button>
            </fieldset>
        </form>
    </div>
</x-layout>
