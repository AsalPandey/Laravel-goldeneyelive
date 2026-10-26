<x-layouts::app :title="__('Edit Course')">
    <div class="max-w-4xl mx-auto p-6">
        <div class="mb-6 flex items-center justify-between">
            <h1 class="text-2xl font-semibold text-neutral-900 dark:text-white">Edit Course: {{ $course->name }}</h1>
            <div class="flex items-center gap-4">
                <a href="{{ route('admin.courses.preview', $course) }}" target="_blank" rel="noopener" class="text-sm font-bold text-blue-600 hover:text-blue-800">Preview</a>
                <a href="{{ route('admin.courses.index') }}" class="text-sm font-medium text-neutral-500 hover:text-neutral-700 dark:text-neutral-400 dark:hover:text-neutral-200">Back to List</a>
            </div>
        </div>

        <div class="rounded-xl border border-neutral-200 bg-white p-8 shadow-sm dark:border-neutral-700 dark:bg-neutral-800">
            <form action="{{ route('admin.courses.update', $course->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @if((config('goldeneye.phase_iv_courses') === true || config('goldeneye.phase_iv_categories') === true || config('goldeneye.phase_iv_teachers') === true || config('goldeneye.phase_iv_testimonials') === true))
                    <input type="hidden" name="mutation_id" value="{{ old('mutation_id', (string) \Illuminate\Support\Str::uuid()) }}">
                    <input type="hidden" name="mutation_scope" value="{{ \App\Services\CourseMutation::Scope }}">
                @endif
                @method('PUT')
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="cms_name" class="block text-sm font-medium text-neutral-700 dark:text-neutral-300">Course Name</label>
                        <input id="cms_name" type="text" name="name" value="{{ old('name', $course->name) }}" required class="mt-1 block w-full rounded-md border-neutral-300 shadow-sm focus:border-brand-gold focus:ring-brand-gold dark:bg-neutral-900 dark:border-neutral-700 dark:text-white h-10 px-3">
                    </div>

                    <div>
                        <label for="cms_slug" class="block text-sm font-medium text-neutral-700 dark:text-neutral-300">URL Slug</label>
                        <input id="cms_slug" type="text" name="slug" value="{{ old('slug', $course->slug ?: \Illuminate\Support\Str::slug($course->name)) }}" required class="mt-1 block w-full rounded-md border-neutral-300 shadow-sm focus:border-brand-gold focus:ring-brand-gold dark:bg-neutral-900 dark:border-neutral-700 dark:text-white h-10 px-3 bg-neutral-50 dark:bg-neutral-950">
                        <p class="text-[10px] text-red-500 mt-1 italic font-bold">Warning: Changing this will break existing links to this course.</p>
                        @error('slug') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="cms_badge_text" class="block text-sm font-medium text-neutral-700 dark:text-neutral-300">Course Badge (e.g. Job Oriented)</label>
                        <input id="cms_badge_text" type="text" name="badge_text" value="{{ old('badge_text', $course->badge_text) }}" class="mt-1 block w-full rounded-md border-neutral-300 shadow-sm focus:border-brand-gold focus:ring-brand-gold dark:bg-neutral-900 dark:border-neutral-700 dark:text-white h-10 px-3" placeholder="Job Oriented">
                    </div>

                    <div>
                        <label for="cms_display_order" class="block text-sm font-medium text-neutral-700 dark:text-neutral-300">Display Order</label>
                        <input id="cms_display_order" type="number" name="display_order" value="{{ old('display_order', $course->display_order ?? 100) }}" min="0" max="9999" class="mt-1 block w-full rounded-md border-neutral-300 shadow-sm focus:border-brand-gold focus:ring-brand-gold dark:bg-neutral-900 dark:border-neutral-700 dark:text-white h-10 px-3">
                        <p class="text-[10px] text-neutral-500 mt-1 italic">Lower numbers appear first. Use 1-10 for seasonal hot courses.</p>
                    </div>

                    <div>
                        <label for="cms_category_id" class="block text-sm font-medium text-neutral-700 dark:text-neutral-300">Category</label>
                        <select id="cms_category_id" name="category_id" required class="mt-1 block w-full rounded-md border-neutral-300 shadow-sm focus:border-brand-gold focus:ring-brand-gold dark:bg-neutral-900 dark:border-neutral-700 dark:text-white h-10 px-3">
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $course->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="cms_price" class="block text-sm font-medium text-neutral-700 dark:text-neutral-300">Price</label>
                        <input id="cms_price" type="text" name="price" value="{{ old('price', $course->price) }}" required class="mt-1 block w-full rounded-md border-neutral-300 shadow-sm focus:border-brand-gold focus:ring-brand-gold dark:bg-neutral-900 dark:border-neutral-700 dark:text-white h-10 px-3">
                    </div>

                    <div>
                        <label for="cms_duration" class="block text-sm font-medium text-neutral-700 dark:text-neutral-300">Duration</label>
                        <input id="cms_duration" type="text" name="duration" value="{{ old('duration', $course->duration) }}" required class="mt-1 block w-full rounded-md border-neutral-300 shadow-sm focus:border-brand-gold focus:ring-brand-gold dark:bg-neutral-900 dark:border-neutral-700 dark:text-white h-10 px-3">
                    </div>

                    <div>
                        <label for="cms_instructor" class="block text-sm font-medium text-neutral-700 dark:text-neutral-300">Manual Instructor or Teaching Team (Fallback)</label>
                        <input id="cms_instructor" type="text" name="instructor" value="{{ old('instructor', $course->instructor) }}" class="mt-1 block w-full rounded-md border-neutral-300 shadow-sm focus:border-brand-gold focus:ring-brand-gold dark:bg-neutral-900 dark:border-neutral-700 dark:text-white h-10 px-3">
                        <p class="mt-1 text-xs text-neutral-500">Used only when no linked faculty profile is selected. Selecting a profile synchronizes the public instructor name.</p>
                        @error('instructor') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="cms_teacher_id" class="block text-sm font-medium text-neutral-700 dark:text-neutral-300">Linked Faculty Profile (Preferred Authority)</label>
                        <select id="cms_teacher_id" name="teacher_id" class="mt-1 block w-full rounded-md border-neutral-300 shadow-sm focus:border-brand-gold focus:ring-brand-gold dark:bg-neutral-900 dark:border-neutral-700 dark:text-white h-10 px-3">
                            <option value="">No verified faculty profile link</option>
                            @foreach($teachers as $teacher)
                                <option value="{{ $teacher->id }}" {{ (string) old('teacher_id', $course->teacher_id) === (string) $teacher->id ? 'selected' : '' }}>
                                    {{ $teacher->name }}{{ $teacher->status !== 'active' ? ' (inactive)' : '' }}
                                </option>
                            @endforeach
                        </select>
                        <p class="mt-1 text-xs text-neutral-500">Link only when staff have verified that this profile belongs to the listed instructor.</p>
                        @error('teacher_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="cms_capacity" class="block text-sm font-medium text-neutral-700 dark:text-neutral-300">Capacity</label>
                        <input id="cms_capacity" type="text" name="capacity" value="{{ old('capacity', $course->capacity) }}" required class="mt-1 block w-full rounded-md border-neutral-300 shadow-sm focus:border-brand-gold focus:ring-brand-gold dark:bg-neutral-900 dark:border-neutral-700 dark:text-white h-10 px-3">
                    </div>

                    <div>
                        <label for="cms_status" class="block text-sm font-medium text-neutral-700 dark:text-neutral-300">Status</label>
                        <select id="cms_status" name="status" class="mt-1 block w-full rounded-md border-neutral-300 shadow-sm focus:border-brand-gold focus:ring-brand-gold dark:bg-neutral-900 dark:border-neutral-700 dark:text-white h-10 px-3">
                            <option value="active" {{ old('status', $course->status) == 'active' ? 'selected' : '' }}>Active (Public)</option>
                            <option value="inactive" {{ old('status', $course->status) == 'inactive' ? 'selected' : '' }}>Inactive (Draft)</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label for="description" class="premium-label">Full Curriculum Description</label>
                    <textarea name="description" id="description" rows="3" required data-cms-rich-text class="mt-1 block w-full rounded-md border-neutral-300 shadow-sm focus:border-brand-gold focus:ring-brand-gold dark:bg-neutral-900 dark:border-neutral-700 dark:text-white p-3">{{ old('description', $course->description) }}</textarea>
                </div>

                <div>
                    <label for="course_outline" class="premium-label">Target Outcomes / Course Outline</label>
                    <textarea name="course_outline" id="course_outline" rows="5" required data-cms-rich-text class="mt-1 block w-full rounded-md border-neutral-300 shadow-sm focus:border-brand-gold focus:ring-brand-gold dark:bg-neutral-900 dark:border-neutral-700 dark:text-white p-3">{{ old('course_outline', $course->course_outline) }}</textarea>
                </div>

                <div>
                    <label for="fit_note" class="premium-label">Fourth Course-Fit Card</label>
                    <input type="text" name="fit_note" id="fit_note" value="{{ old('fit_note', $course->fit_note) }}" maxlength="255" class="mt-1 block w-full rounded-md border-neutral-300 shadow-sm focus:border-brand-gold focus:ring-brand-gold dark:bg-neutral-900 dark:border-neutral-700 dark:text-white h-10 px-3" placeholder="Ask what preparation or materials are recommended before class.">
                    <p class="mt-1 text-xs text-neutral-500">Shown as the fourth card under “Check fit before you enroll.” Leave blank to use the default guidance.</p>
                    @error('fit_note') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <x-seo-aeo-fields :model="$course" :meta-title-max="70" :meta-description-max="500" :meta-keywords-max="500" :aeo-summary-max="500" />

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 p-4 bg-neutral-50 dark:bg-neutral-900 rounded-xl border border-neutral-100">
                    <div>
                        <span class="block text-sm font-bold mb-2">Course Photo</span>
                        <div class="space-y-3">
                            <div class="flex items-center gap-3">
                                <img src="{{ asset($course->photo) }}" id="course_photo_preview" class="h-16 w-16 object-cover rounded shadow border">
                                <span class="text-[10px] text-neutral-400 font-mono italic">{{ \App\Support\PublicAsset::isManagedPath($course->getRawOriginal('photo') ?? '') ? 'Uploaded course image' : $course->photo }}</span>
                            </div>
                            <div class="flex flex-col gap-2">
                                <span class="text-[9px] font-bold text-neutral-400 uppercase">Option A: Upload</span>
                                <label for="cms_photo" class="sr-only">Photo</label>
                                <input id="cms_photo" type="file" name="photo" class="block w-full text-xs">
                                <span class="text-[9px] font-bold text-neutral-400 uppercase mt-1">Option B: Use Library Path</span>
                                <div class="flex gap-2">
                                <label for="cms_photo_path" class="sr-only">Photo path</label>
                                <input id="cms_photo_path" type="text" name="photo_path" value="{{ old('photo_path', \App\Support\PublicAsset::isManagedPath($course->getRawOriginal('photo') ?? '') ? '' : $course->getRawOriginal('photo')) }}" placeholder="e.g. site/img/cat-1.jpg" class="flex-1 text-xs rounded border-neutral-300 dark:bg-neutral-800 h-8 px-2">
                                    <button type="button" onclick="openMediaVault('photo_path', 'course_photo_preview')" class="bg-brand-dark text-brand-gold text-[8px] font-black uppercase px-3 rounded-md hover:bg-brand-gold hover:text-brand-dark transition-all">Pick</button>
                                </div>
                                @error('photo_path') <p class="text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </div>
                    <div class="border-l pl-6 flex flex-col justify-center">
                        <span class="block text-sm font-bold mb-2">Branding Hub</span>
                        <p class="text-[10px] text-neutral-500 mb-3 text-pretty">Reuse core branding assets here to keep course visuals consistent with the homepage.</p>
                        <button type="button" onclick="openMediaVault('photo_path', 'course_photo_preview')" class="inline-flex items-center gap-2 text-xs font-bold text-brand-gold hover:text-brand-dark transition-all">
                            <i class="fa fa-images"></i> Browse Library
                        </button>
                    </div>
                </div>

                <div class="flex items-center gap-6 p-4 bg-orange-50 rounded-xl border border-orange-100">
                    <div class="flex items-center gap-2">
                        <input type="hidden" name="is_featured" value="0">
                        <input type="checkbox" name="is_featured" id="is_featured" value="1" {{ old('is_featured', $course->is_featured) ? 'checked' : '' }} class="w-4 h-4 text-brand-gold rounded border-gray-300 focus:ring-brand-gold">
                        <label for="is_featured" class="text-sm font-bold text-neutral-900">Feature this course on homepage?</label>
                    </div>
                    <p class="text-[10px] text-neutral-500 italic">Featured courses appear first. Display Order controls the exact order across homepage and courses page.</p>
                </div>

                <div class="p-4 bg-neutral-50 dark:bg-neutral-900 rounded-xl border border-neutral-100 space-y-3">
                    <input type="hidden" name="faqs_present" value="1">
                    <div class="flex items-center justify-between">
                        <span class="block text-sm font-bold">Assign FAQs to Course (Optional)</span>
                        <span class="text-[10px] text-neutral-500">Checkbox UI (Searchable controls may be added for larger FAQ sets)</span>
                    </div>
                    @if(isset($faqs) && $faqs->count() > 0)
                        @php
                            $assignedFaqIds = old('faqs', old('faqs_present') ? [] : $course->faqs->pluck('id')->toArray());
                        @endphp
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3 max-h-60 overflow-y-auto p-2 border rounded-lg bg-white dark:bg-neutral-800">
                            @foreach($faqs as $faq)
                                <label class="flex items-start gap-2 p-2 rounded hover:bg-neutral-100 dark:hover:bg-neutral-700 cursor-pointer">
                                    <input type="checkbox" name="faqs[]" value="{{ $faq->id }}" {{ in_array($faq->id, $assignedFaqIds) ? 'checked' : '' }} class="mt-1 rounded border-neutral-300 text-brand-gold focus:ring-brand-gold">
                                    <div class="text-xs">
                                        <span class="font-medium text-neutral-900 dark:text-neutral-100">{{ $faq->question }}</span>
                                        @if($faq->status === 'inactive')
                                            <span class="ml-1 text-[9px] px-1.5 py-0.5 rounded bg-red-100 text-red-700 font-bold">(Inactive)</span>
                                        @endif
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    @else
                        <p class="text-xs text-neutral-500 italic">No active or assigned FAQs available.</p>
                    @endif
                    @error('faqs')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-end pt-4">
                    <button type="submit" class="inline-flex justify-center rounded-xl bg-brand-gold py-3 px-10 text-sm font-black uppercase text-brand-dark shadow-lg hover:bg-brand-dark hover:text-brand-gold transition-all">
                        Update Course Details
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-layouts::app>
