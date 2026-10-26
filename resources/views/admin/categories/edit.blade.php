<x-layouts::app :title="__('Modify Department Details')">
    <div class="flex h-full w-full flex-1 flex-col gap-8 p-8">
        <div class="flex items-center justify-between pb-4 border-b border-neutral-100">
            <div class="space-y-1">
                <h1 class="text-3xl font-black text-neutral-900 tracking-tight uppercase">Update <span class="text-brand-gold">Department</span></h1>
                <p class="text-neutral-500 text-sm">Modify the details for the <strong>{{ $category->name }}</strong> category.</p>
            </div>
            <a href="{{ route('admin.categories.index') }}" class="inline-flex items-center gap-2 rounded-xl bg-neutral-100 text-neutral-600 px-6 py-3 text-sm font-black uppercase hover:bg-neutral-900 hover:text-white transition-all">
                <i class="fa fa-arrow-left"></i> Back to Hub
            </a>
        </div>

        <div class="bg-white rounded-3xl border border-neutral-100 shadow-xl overflow-hidden">
            <form action="{{ route('admin.categories.update', $category->id) }}" method="POST" enctype="multipart/form-data" class="p-10">
                @csrf
                @if(config('goldeneye.phase_iv_categories') === true)
                    <input type="hidden" name="mutation_id" value="{{ old('mutation_id', (string) \Illuminate\Support\Str::uuid()) }}">
                    <input type="hidden" name="mutation_scope" value="{{ \App\Services\CourseMutation::CategoryScope }}">
                @endif
                @method('PUT')
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Basic Information -->
                    <div class="space-y-6">
                        <div class="p-6 bg-neutral-50/50 rounded-2xl border border-neutral-100 space-y-4">
                            <h3 class="text-xs font-black uppercase tracking-widest text-neutral-400">Department Identity</h3>
                            
                            <div class="space-y-2">
                                <label for="cms_name" class="text-[11px] font-black uppercase text-neutral-500 tracking-wider">Category Name</label>
                                <input id="cms_name" type="text" name="name" value="{{ old('name', $category->name) }}" required
                                       class="w-full px-5 py-4 rounded-xl border-neutral-100 bg-white text-sm focus:border-brand-gold focus:ring-0 transition-all font-bold placeholder:font-normal"
                                       placeholder="e.g., Computer Classes">
                                @error('name') <p class="text-rose-500 text-[10px] font-bold mt-1 uppercase">{{ $message }}</p> @enderror
                            </div>

                            <div class="space-y-2">
                                <label for="cms_slug" class="text-[11px] font-black uppercase text-neutral-500 tracking-wider">Custom Slug</label>
                                <input id="cms_slug" type="text" name="slug" value="{{ old('slug', $category->slug ?: \Illuminate\Support\Str::slug($category->name)) }}" required
                                       class="w-full px-5 py-4 rounded-xl border-neutral-100 bg-white text-sm focus:border-brand-gold focus:ring-0 transition-all font-mono text-[11px]"
                                       placeholder="computer-classes">
                                <p class="text-[10px] text-neutral-500 mt-1 italic">Required. Use lowercase words with hyphens.</p>
                                @error('slug') <p class="text-rose-500 text-[10px] font-bold mt-1 uppercase">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <!-- Display & Control -->
                        <div class="p-6 bg-neutral-50/50 rounded-2xl border border-neutral-100 space-y-4">
                            <h3 class="text-xs font-black uppercase tracking-widest text-neutral-400">Display & Control</h3>
                            <div class="grid grid-cols-2 gap-4">
                                <div class="space-y-2">
                                    <label for="cms_status" class="text-[11px] font-black uppercase text-neutral-500 tracking-wider">Status</label>
                                    <select id="cms_status" name="status" class="w-full px-5 py-4 rounded-xl border-neutral-100 bg-white text-sm focus:border-brand-gold focus:ring-0 transition-all font-bold">
                                        <option value="active" {{ old('status', $category->status) === 'active' ? 'selected' : '' }}>Active</option>
                                        <option value="inactive" {{ old('status', $category->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                    @error('status') <p class="text-rose-500 text-[10px] font-bold mt-1 uppercase">{{ $message }}</p> @enderror
                                </div>
                                <div class="space-y-2">
                                    <label for="cms_order_priority" class="text-[11px] font-black uppercase text-neutral-500 tracking-wider">Order Priority</label>
                                    <input id="cms_order_priority" type="number" name="order_priority" value="{{ old('order_priority', $category->order_priority) }}"
                                           class="w-full px-5 py-4 rounded-xl border-neutral-100 bg-white text-sm focus:border-brand-gold focus:ring-0 transition-all font-bold"
                                           placeholder="0">
                                    @error('order_priority') <p class="text-rose-500 text-[10px] font-bold mt-1 uppercase">{{ $message }}</p> @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Category Image -->
                        <div class="p-6 bg-neutral-50/50 rounded-2xl border border-neutral-100 space-y-4">
                            <h3 class="text-xs font-black uppercase tracking-widest text-neutral-400">Category Visual</h3>
                            <div class="flex items-start gap-6">
                                <div class="w-32 h-32 rounded-2xl bg-white border border-neutral-100 overflow-hidden shadow-inner flex-shrink-0">
                                    <img id="cat_preview" src="{{ $category->imageUrl() }}" class="w-full h-full object-cover">
                                </div>
                                <div class="flex-1 space-y-3">
                                    <div class="space-y-1">
                                        <span class="text-[9px] font-black uppercase text-neutral-400">Option A: Upload New</span>
                                        <label for="cms_image" class="sr-only">Image</label>
                                        <input id="cms_image" type="file" name="image" class="block w-full text-[10px] text-neutral-500">
                                    </div>
                                    <div class="space-y-1">
                                        <span class="text-[9px] font-black uppercase text-neutral-400">Option B: Use Library Path</span>
                                        <div class="flex gap-2">
                                            <label for="cat_image_path" class="sr-only">Image path</label>
                                            <input type="text" name="image_path" id="cat_image_path" value="{{ old('image_path', $category->getRawOriginal('image_asset_id') ? '' : $category->image) }}" class="flex-1 px-3 py-2 rounded-lg border-neutral-100 bg-white text-[10px] font-mono" placeholder="site/img/cat-1.jpg">
                                            <button type="button" onclick="openMediaVault('image_path', 'cat_preview')" class="px-3 py-2 bg-brand-dark text-brand-gold text-[9px] font-black uppercase rounded-lg hover:bg-brand-gold hover:text-brand-dark transition-all">Pick</button>
                                        </div>
                                        @error('image_path') <p class="text-rose-500 text-[10px] font-bold mt-1 uppercase">{{ $message }}</p> @enderror
                                    </div>
                                    @if($category->image)
                                        <label class="inline-flex items-center gap-2 text-[10px] font-bold text-red-700">
                                            <input type="checkbox" name="remove_image" value="1" @checked(old('remove_image')) class="rounded border-red-300 text-red-600 focus:ring-red-500">
                                            Remove current category image
                                        </label>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="space-y-6">
                        <div class="p-6 bg-neutral-50/50 rounded-2xl border border-neutral-100 space-y-4 h-full">
                            <h3 class="text-xs font-black uppercase tracking-widest text-neutral-400">Context & Purpose</h3>
                            
                            <div class="space-y-2">
                                <label for="cms_description" class="text-[11px] font-black uppercase text-neutral-500 tracking-wider">Description</label>
                                <textarea id="cms_description" name="description" rows="5"
                                          class="w-full px-5 py-4 rounded-xl border-neutral-100 bg-white text-sm focus:border-brand-gold focus:ring-0 transition-all resize-none font-medium"
                                          placeholder="Define what this department covers...">{{ old('description', $category->description) }}</textarea>
                                @error('description') <p class="text-rose-500 text-[10px] font-bold mt-1 uppercase">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div class="p-6 bg-neutral-50/50 rounded-2xl border border-neutral-100 space-y-3">
                            <div class="flex items-center gap-3 text-neutral-700">
                                <i class="fa fa-info-circle text-brand-gold text-base" aria-hidden="true"></i>
                                <h3 class="text-xs font-black uppercase tracking-widest text-neutral-600">Search & Catalogue Navigation</h3>
                            </div>
                            <p class="text-xs text-neutral-500 leading-relaxed">
                                Category filters serve as catalogue navigation for students on the courses page, not standalone search landing pages. Independent search landing pages are managed separately.
                            </p>
                        </div>

                        @role('Admin')
                            @if(filled($category->meta_title) || filled($category->meta_description) || filled($category->meta_keywords) || filled($category->aeo_summary))
                                <details class="p-6 bg-neutral-50/50 rounded-2xl border border-neutral-100 text-xs text-neutral-600 space-y-3">
                                    <summary class="font-black uppercase tracking-widest text-neutral-400 cursor-pointer hover:text-neutral-700">
                                        Reserved Legacy Metadata (Inactive / Stored)
                                    </summary>
                                    <p class="text-[11px] text-neutral-400 mt-2">
                                        These fields are preserved from legacy versions. Because category filters are catalogue navigation rather than standalone search landing pages, this metadata is safely stored but not active on public search engines.
                                    </p>
                                    <div class="space-y-2 pt-2">
                                        @if(filled($category->meta_title))
                                            <div><strong class="text-neutral-500">Stored Title:</strong> <span class="font-mono text-[11px]">{{ $category->meta_title }}</span></div>
                                        @endif
                                        @if(filled($category->meta_description))
                                            <div><strong class="text-neutral-500">Stored Description:</strong> <span class="font-mono text-[11px]">{{ $category->meta_description }}</span></div>
                                        @endif
                                        @if(filled($category->meta_keywords))
                                            <div><strong class="text-neutral-500">Stored Keywords:</strong> <span class="font-mono text-[11px]">{{ $category->meta_keywords }}</span></div>
                                        @endif
                                        @if(filled($category->aeo_summary))
                                            <div><strong class="text-neutral-500">Stored AEO Summary:</strong> <span class="font-mono text-[11px]">{{ $category->aeo_summary }}</span></div>
                                        @endif
                                    </div>
                                </details>
                            @endif
                        @endrole
                    </div>
                </div>

                <div class="mt-10 pt-8 border-t border-neutral-100 flex justify-between items-center">
                    <div class="text-[10px] font-black uppercase text-neutral-300 tracking-widest">
                        Category ID: #{{ $category->id }} | Last Updated: {{ $category->updated_at->format('M d, Y') }}
                    </div>
                    <div class="flex gap-4">
                        <a href="{{ route('admin.categories.index') }}" class="px-8 py-4 rounded-xl bg-neutral-100 text-neutral-500 text-sm font-black uppercase hover:bg-neutral-200 transition-all">
                            Discard Changes
                        </a>
                        <button type="submit" class="px-12 py-4 rounded-xl bg-brand-gold text-brand-dark text-sm font-black uppercase shadow-2xl hover:bg-brand-dark hover:text-brand-gold transition-all transform hover:-translate-y-1">
                            Save Changes
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-layouts::app>
