<x-layouts::app :title="__('Add Teacher')">
    <div class="max-w-4xl mx-auto p-6">
        <div class="mb-6 flex items-center justify-between">
            <h1 class="text-2xl font-semibold text-neutral-900 dark:text-white">Add New Teacher</h1>
            <a href="{{ route('admin.teachers.index') }}" class="text-sm font-medium text-neutral-500 hover:text-neutral-700 dark:text-neutral-400">Back to List</a>
        </div>

        <div class="rounded-xl border border-neutral-200 bg-white p-8 shadow-sm dark:border-neutral-700 dark:bg-neutral-800">
            <form action="{{ route('admin.teachers.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @if(config('goldeneye.phase_iv_teachers') === true)
                    <input type="hidden" name="mutation_id" value="{{ old('mutation_id', (string) \Illuminate\Support\Str::uuid()) }}">
                    <input type="hidden" name="mutation_scope" value="teacher/v1">
                @endif
            @role('Staff')
                @unless(auth()->user()->hasRole('Admin'))
                    <p class="text-sm text-neutral-500">New content is saved as draft or inactive. An Admin can publish it.</p>
                @endunless
            @endrole
                @if($errors->any())
                    <ul class="text-sm text-red-600" role="alert">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                @endif
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="cms_name" class="block text-sm font-medium text-neutral-700 dark:text-neutral-300">Full Name</label>
                        <input id="cms_name" type="text" name="name" value="{{ old('name') }}" required class="mt-1 block w-full rounded-md border-neutral-300 shadow-sm focus:border-orange-500 focus:ring-orange-500 dark:bg-neutral-900 dark:border-neutral-700 dark:text-white h-10 px-3">
                        @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="cms_designation" class="block text-sm font-medium text-neutral-700 dark:text-neutral-300">Designation</label>
                        <input id="cms_designation" type="text" name="designation" value="{{ old('designation') }}" class="mt-1 block w-full rounded-md border-neutral-300 shadow-sm focus:border-orange-500 focus:ring-orange-500 dark:bg-neutral-900 dark:border-neutral-700 dark:text-white h-10 px-3" placeholder="e.g. IELTS Instructor">
                    </div>
                </div>

                <div>
                    <label for="cms_bio" class="block text-sm font-medium text-neutral-700 dark:text-neutral-300">Bio</label>
                    <textarea id="cms_bio" name="bio" rows="4" data-cms-rich-text class="mt-1 block w-full rounded-md border-neutral-300 shadow-sm focus:border-orange-500 focus:ring-orange-500 dark:bg-neutral-900 dark:border-neutral-700 dark:text-white p-3">{{ old('bio') }}</textarea>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="cms_facebook_url" class="block text-sm font-medium text-neutral-700 dark:text-neutral-300">Facebook URL</label>
                        <input id="cms_facebook_url" type="url" name="facebook_url" value="{{ old('facebook_url') }}" class="mt-1 block w-full rounded-md border-neutral-300 shadow-sm focus:border-orange-500 focus:ring-orange-500 dark:bg-neutral-900 dark:border-neutral-700 dark:text-white h-10 px-3">
                    </div>
                    <div>
                        <label for="cms_linkedin_url" class="block text-sm font-medium text-neutral-700 dark:text-neutral-300">LinkedIn URL</label>
                        <input id="cms_linkedin_url" type="url" name="linkedin_url" value="{{ old('linkedin_url') }}" class="mt-1 block w-full rounded-md border-neutral-300 shadow-sm focus:border-orange-500 focus:ring-orange-500 dark:bg-neutral-900 dark:border-neutral-700 dark:text-white h-10 px-3">
                    </div>
                </div>

                <div>
                    <label for="cms_status" class="block text-sm font-medium text-neutral-700 dark:text-neutral-300">Status</label>
                    <select id="cms_status" name="status" @disabled(! auth()->user()->hasRole('Admin')) class="mt-1 block w-full rounded-md border-neutral-300 shadow-sm focus:border-orange-500 focus:ring-orange-500 dark:bg-neutral-900 dark:border-neutral-700 dark:text-white h-10 px-3">
                        <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>

                <div>
                    <span class="block text-sm font-medium text-neutral-700 dark:text-neutral-300">Photo</span>
                    <div class="mt-1 flex flex-col gap-3">
                        <label for="cms_photo" class="sr-only">Photo</label>
                        <input id="cms_photo" type="file" name="photo" class="block w-full text-sm text-neutral-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-orange-50 file:text-orange-700 hover:file:bg-orange-100">
                        <div class="flex items-center gap-2">
                            <span class="text-xs text-neutral-500">OR Use Library Path:</span>
                            <label for="cms_photo_path" class="sr-only">Photo path</label>
                            <input id="cms_photo_path" type="text" name="photo_path" value="{{ old('photo_path') }}" placeholder="site/img/team-1.jpg" class="flex-1 rounded-md border-neutral-300 shadow-sm focus:border-orange-500 focus:ring-orange-500 dark:bg-neutral-900 dark:border-neutral-700 dark:text-white h-8 px-3 text-xs">
                            <button type="button" onclick="openMediaVault('photo_path')" class="bg-neutral-900 text-white text-[9px] font-black uppercase px-4 py-2 rounded-lg hover:bg-orange-600 transition-all">Pick</button>
                        </div>
                        @error('photo_path') <p class="text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                <x-seo-aeo-fields />
                <div class="flex items-center gap-2">
                    <input type="hidden" name="is_featured" @disabled(! auth()->user()->hasRole('Admin')) value="0">
                    <input type="checkbox" name="is_featured" @disabled(! auth()->user()->hasRole('Admin')) id="is_featured" value="1" {{ old('is_featured') ? 'checked' : '' }} class="w-4 h-4 text-orange-600 rounded border-gray-300 focus:ring-orange-500">
                    <label for="is_featured" class="text-sm font-bold text-neutral-900">Feature this teacher on homepage?</label>
                </div>
                <p class="text-[10px] text-neutral-500 italic">Featured teachers appear in the "Our Instructors" carousel on the homepage.</p>

                <div class="flex justify-end">
                    <button type="submit" class="inline-flex justify-center rounded-md bg-orange-600 py-2 px-6 text-sm font-medium text-white shadow-sm hover:bg-orange-700">Add Teacher</button>
                </div>
            </form>
        </div>
    </div>
</x-layouts::app>
