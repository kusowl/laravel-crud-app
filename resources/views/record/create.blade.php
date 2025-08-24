<x-layout>
    <div class="flex items-center justify-center h-screen">

        <form enctype="multipart/form-data" method="post">
            <fieldset class="fieldset bg-base-200 border-base-300 rounded-box w-xs border p-4">
                <legend class="fieldset-legend">Fill Record Details</legend>
                @csrf

                <label class="label">Name</label>
                <input type="text" class="input" placeholder="Enter name here..." name="name"/>

                <label class="label">Email</label>
                <input type="email" class="input" placeholder="email@example.com" name="email"/>

                <label class="label">Phone No.</label>
                <input type="number" class="input" placeholder="Name" name="phone_no"/>

                <label class="label">Role</label>
                <select name="role" id="" class="p-3 text-gray-400 border border-gray-600 rounded-sm">
                    <option value="admin">Admin</option>
                    <option value="editor">Editor</option>
                    <option value="viewer">Viewer</option>
                </select>

                <label class="label">Gender</label>
                <label class="label">
                    <input type="radio" class="radio radio-xs" name="gender" value="male"/>
                    Male
                    <input type="radio" class="radio radio-xs" name="gender" value="female"/>
                    Female
                    <input type="radio" class="radio radio-xs" name="gender" value="others"/>
                    Others
                </label>

                <label class="label">Date of Birth</label>
                <input type="date" class="input text-gray-400" name="date_of_birth"/>

                <label class="label">Interests</label>
                <div class="label">
                    <input type="checkbox" class="checkbox checkbox-xs" name="interests[]" value="laravel"/>
                    Laravel
                    <input type="checkbox" class="checkbox checkbox-xs" name="interests[]" value="php"/>
                    PHP
                    <input type="checkbox" class="checkbox checkbox-xs" name="interests[]" value="wordpress"/>
                    Wordpress
                </div>

                <label class="label">Profile Image</label>
                <input type="file" class="file-input"/>
                <label class="label">Max size 2MB</label>

                <button class="btn btn-accent" type="submit">Submit</button>
            </fieldset>
        </form>
    </div>
</x-layout>
