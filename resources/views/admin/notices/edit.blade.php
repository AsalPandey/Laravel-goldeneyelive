<x-layouts::app :title="__('Modify Notice')">
    <div class="flex h-full w-full flex-1 flex-col gap-8 p-8 max-w-4xl mx-auto">
        <div class="flex items-center justify-between pb-4 border-b border-neutral-100">
            <div class="flex items-center gap-4">
                <a href="{{ route('admin.notices.index') }}" aria-label="Back to global notices" title="Back to global notices" class="p-3 rounded-xl bg-white border border-neutral-100 text-neutral-400 hover:text-orange-600 transition-all">
                    <i class="fa fa-arrow-left" aria-hidden="true"></i>
                </a>
                <div class="space-y-1">
                    <h1 class="text-3xl font-black text-neutral-900 tracking-tight uppercase">Edit <span class="text-orange-600">Notice</span></h1>
                    <p class="text-neutral-500 text-sm">Update or swap the announcement graphic for the homepage.</p>
                </div>
            </div>
            <a href="{{ route('admin.notices.preview', $notice->id) }}" target="_blank" class="inline-flex items-center gap-2 rounded-xl bg-neutral-900 text-white px-5 py-3 text-xs font-black uppercase tracking-wider hover:bg-orange-600 shadow-md transition-all">
                <i class="fa fa-eye"></i> Preview Notice
            </a>
        </div>

        <form action="{{ route('admin.notices.update', $notice->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @if(config('goldeneye.phase_iv_notices') === true)
                <input type="hidden" name="mutation_id" value="{{ old('mutation_id', (string) \Illuminate\Support\Str::uuid()) }}">
                <input type="hidden" name="mutation_scope" value="notice/v1">
            @endif @method('PUT')
            @if(config('goldeneye.phase_iv_notices') === true)
                <input type="hidden" name="notice_revision" value="{{ old('notice_revision', $notice->getRawOriginal('content_revision') ?? 0) }}">
            @endif
            @if($errors->any())
                <div class="rounded-2xl border border-red-200 bg-red-50 p-5 text-red-800" role="alert">
                    <p class="text-xs font-black uppercase">Please correct these notice fields:</p>
                    <ul class="mt-2 list-disc pl-5 text-sm">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                </div>
            @endif
            
            <div class="bg-white rounded-3xl border border-neutral-100 p-8 shadow-sm space-y-6">
                <div>
                    <label for="cms_title" class="block text-[10px] font-black uppercase tracking-widest text-neutral-400 mb-2">Notice Title <span class="font-normal text-neutral-300">(Max 60 chars)</span></label>
                    <input id="cms_title" type="text" name="title" required value="{{ old('title', $notice->title) }}" maxlength="60"
                           class="w-full bg-neutral-50 border-none rounded-xl p-4 text-sm font-bold text-neutral-900 focus:ring-2 focus:ring-orange-500 transition-all" 
                           placeholder="e.g., Admission Open 2024">
                </div>

                <div>
                    <label for="cms_subtitle" class="block text-[10px] font-black uppercase tracking-widest text-neutral-400 mb-2">Notice Subtitle <span class="font-normal text-neutral-300">(Max 160 chars)</span></label>
                    <textarea id="cms_subtitle" name="subtitle" rows="2" maxlength="160"
                              class="w-full bg-neutral-50 border-none rounded-xl p-4 text-sm font-bold text-neutral-900 focus:ring-2 focus:ring-orange-500 transition-all" 
                              placeholder="Brief description of the notice...">{{ old('subtitle', $notice->subtitle) }}</textarea>
                </div>

                <div>
                    <label for="cms_badge" class="block text-[10px] font-black uppercase tracking-widest text-neutral-400 mb-2">Notice Badge <span class="font-normal text-neutral-300">(e.g., URGENT, EVENT, OFFER)</span></label>
                    <input id="cms_badge" type="text" name="badge" value="{{ old('badge', $notice->badge) }}" maxlength="20"
                           class="w-full bg-neutral-50 border-none rounded-xl p-4 text-sm font-bold text-neutral-900 focus:ring-2 focus:ring-orange-500 transition-all" 
                           placeholder="e.g., ANNOUNCEMENT">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="cms_status" class="block text-[10px] font-black uppercase tracking-widest text-neutral-400 mb-2">Status</label>
                        <select id="cms_status" name="status" class="w-full bg-neutral-50 border-none rounded-xl p-4 text-sm font-bold text-neutral-900 focus:ring-2 focus:ring-orange-500 transition-all">
                            <option value="active" {{ old('status', $notice->status) === 'active' ? 'selected' : '' }}>Active (follows schedule)</option>
                            <option value="inactive" {{ old('status', $notice->status) === 'inactive' ? 'selected' : '' }}>Inactive (Hidden)</option>
                        </select>
                    </div>
                    <div>
                        <label for="cms_button_text" class="block text-[10px] font-black uppercase tracking-widest text-neutral-400 mb-2">Button Action Text</label>
                        <input id="cms_button_text" type="text" name="button_text" value="{{ old('button_text', $notice->button_text ?? 'Join Now') }}"
                               class="w-full bg-neutral-50 border-none rounded-xl p-4 text-sm font-bold text-neutral-900 focus:ring-2 focus:ring-orange-500 transition-all" 
                               placeholder="e.g., Register Now">
                    </div>
                </div>

                <div>
                    <label for="cms_link" class="block text-[10px] font-black uppercase tracking-widest text-neutral-400 mb-2">Target Destination Link (Optional)</label>
                    <input id="cms_link" type="text" name="link" value="{{ old('link', $notice->link) }}"
                           class="w-full bg-neutral-50 border-none rounded-xl p-4 text-sm font-bold text-neutral-900 focus:ring-2 focus:ring-orange-500 transition-all" 
                           placeholder="e.g., /courses/web-development or https://facebook.com/...">
                    <p class="text-[10px] text-neutral-400 mt-2 italic">If left blank, it will default to the Join Now page.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 p-6 bg-neutral-50 rounded-3xl border border-neutral-100">
                    <div class="md:col-span-2">
                        <h4 class="text-[11px] font-black uppercase text-neutral-900 tracking-widest mb-4 flex items-center gap-2">
                            <i class="fas fa-calendar-alt text-orange-600"></i> Scheduling & Display
                        </h4>
                    </div>
                    <div>
                        <label for="cms_starts_at" class="block text-[10px] font-black uppercase tracking-widest text-neutral-400 mb-2">Starts At (Optional)</label>
                        <input id="cms_starts_at" type="datetime-local" name="starts_at" value="{{ old('starts_at', \App\Support\CmsDateTime::forStaffInput($notice->starts_at)) }}"
                               class="w-full bg-white border-none rounded-xl p-4 text-sm font-bold text-neutral-900 focus:ring-2 focus:ring-orange-500 transition-all">
                    </div>
                    <div>
                        <label for="cms_expires_at" class="block text-[10px] font-black uppercase tracking-widest text-neutral-400 mb-2">Expires At (Optional)</label>
                        <input id="cms_expires_at" type="datetime-local" name="expires_at" value="{{ old('expires_at', \App\Support\CmsDateTime::forStaffInput($notice->expires_at)) }}"
                               class="w-full bg-white border-none rounded-xl p-4 text-sm font-bold text-neutral-900 focus:ring-2 focus:ring-orange-500 transition-all">
                    </div>
                    <div>
                        <label for="cms_display_type" class="block text-[10px] font-black uppercase tracking-widest text-neutral-400 mb-2">Display Style</label>
                        <select id="cms_display_type" name="display_type" class="w-full bg-white border-none rounded-xl p-4 text-sm font-bold text-neutral-900 focus:ring-2 focus:ring-orange-500 transition-all">
                            <option value="popup" {{ old('display_type', $notice->display_type) === 'popup' ? 'selected' : '' }}>Popup-style notice</option>
                            <option value="bar" {{ old('display_type', $notice->display_type) === 'bar' ? 'selected' : '' }}>Top announcement bar</option>
                            @if($notice->display_type === 'standard')
                                <option value="standard" {{ old('display_type', $notice->display_type) === 'standard' ? 'selected' : '' }}>Popup (legacy record)</option>
                            @endif
                        </select>
                        <p class="mt-2 text-[10px] text-amber-700">An active popup-style Notice temporarily overrides the Main Campaign Popup. A top announcement bar does not.</p>
                    </div>
                    <div class="flex items-center gap-3 pt-4">
                        <input type="hidden" name="is_urgent" value="0">
                        <input type="checkbox" name="is_urgent" value="1" {{ old('is_urgent', $notice->is_urgent) ? 'checked' : '' }} id="urgentCheck"
                               class="w-5 h-5 rounded border-neutral-300 text-orange-600 focus:ring-orange-500">
                        <label for="urgentCheck" class="text-xs font-black uppercase text-neutral-600 cursor-pointer">Mark as High-Urgency</label>
                    </div>
                </div>

                <div class="p-6 bg-neutral-50 rounded-3xl border border-neutral-100 space-y-6">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between border-b border-neutral-200/60 pb-3 gap-2">
                        <h4 class="text-[11px] font-black uppercase text-neutral-900 tracking-widest flex items-center gap-2">
                            <i class="fas fa-sliders-h text-orange-600"></i> Popup Trigger & Targeting Controls
                        </h4>
                        <span class="text-[9px] font-black uppercase px-2.5 py-1 rounded-full bg-neutral-200 text-neutral-700 w-fit">Display Version: v{{ $notice->display_version ?? 1 }}</span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label for="cms_trigger_mode" class="block text-[10px] font-black uppercase tracking-widest text-neutral-400 mb-2">Trigger Mode</label>
                            <select id="cms_trigger_mode" name="trigger_mode" class="w-full bg-white border-none rounded-xl p-4 text-sm font-bold text-neutral-900 focus:ring-2 focus:ring-orange-500 transition-all">
                                <option value="delay_or_scroll" {{ old('trigger_mode', $notice->trigger_mode ?? 'delay_or_scroll') === 'delay_or_scroll' ? 'selected' : '' }}>Delay OR Scroll (Whichever is first)</option>
                                <option value="delay" {{ old('trigger_mode', $notice->trigger_mode) === 'delay' ? 'selected' : '' }}>Time Delay Only</option>
                                <option value="scroll" {{ old('trigger_mode', $notice->trigger_mode) === 'scroll' ? 'selected' : '' }}>Page Scroll Only</option>
                                <option value="immediate" {{ old('trigger_mode', $notice->trigger_mode) === 'immediate' ? 'selected' : '' }}>Immediate on Load</option>
                            </select>
                        </div>

                        <div>
                            <label for="cms_delay_seconds" class="block text-[10px] font-black uppercase tracking-widest text-neutral-400 mb-2">Delay Seconds</label>
                            <input id="cms_delay_seconds" type="number" name="delay_seconds" min="0" max="60" value="{{ old('delay_seconds', $notice->delay_seconds ?? 10) }}"
                                   class="w-full bg-white border-none rounded-xl p-4 text-sm font-bold text-neutral-900 focus:ring-2 focus:ring-orange-500 transition-all"
                                   placeholder="10">
                            <p class="text-[10px] text-neutral-400 mt-1">Seconds before popup opens (0–60s).</p>
                        </div>

                        <div>
                            <label for="cms_scroll_threshold" class="block text-[10px] font-black uppercase tracking-widest text-neutral-400 mb-2">Scroll Threshold (%)</label>
                            <input id="cms_scroll_threshold" type="number" name="scroll_threshold" min="0" max="100" value="{{ old('scroll_threshold', $notice->scroll_threshold ?? 25) }}"
                                   class="w-full bg-white border-none rounded-xl p-4 text-sm font-bold text-neutral-900 focus:ring-2 focus:ring-orange-500 transition-all"
                                   placeholder="25">
                            <p class="text-[10px] text-neutral-400 mt-1">Percentage of page scrolled (0–100%).</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="cms_dismissal_hours" class="block text-[10px] font-black uppercase tracking-widest text-neutral-400 mb-2">Dismissal Suppression (Hours)</label>
                            <input id="cms_dismissal_hours" type="number" name="dismissal_hours" min="1" max="720" value="{{ old('dismissal_hours', $notice->dismissal_hours ?? 12) }}"
                                   class="w-full bg-white border-none rounded-xl p-4 text-sm font-bold text-neutral-900 focus:ring-2 focus:ring-orange-500 transition-all"
                                   placeholder="12">
                            <p class="text-[10px] text-neutral-400 mt-1">Hours popup stays hidden after visitor closes it (default 12).</p>
                        </div>

                        <div>
                            <label for="cms_excluded_paths" class="block text-[10px] font-black uppercase tracking-widest text-neutral-400 mb-2">Excluded Paths</label>
                            <input id="cms_excluded_paths" type="text" name="excluded_paths" value="{{ old('excluded_paths', $notice->excluded_paths ?? '/join-now') }}"
                                   class="w-full bg-white border-none rounded-xl p-4 text-sm font-bold text-neutral-900 focus:ring-2 focus:ring-orange-500 transition-all"
                                   placeholder="/join-now, /checkout">
                            <p class="text-[10px] text-neutral-400 mt-1">Comma-separated URLs where this popup is suppressed.</p>
                        </div>
                    </div>

                    <div class="pt-2 border-t border-neutral-200/60">
                        <label class="inline-flex items-center gap-3 cursor-pointer">
                            <input type="checkbox" name="reset_dismissal" value="1" class="w-5 h-5 rounded border-neutral-300 text-orange-600 focus:ring-orange-500">
                            <div>
                                <span class="text-xs font-black uppercase text-neutral-800">Reset visitor dismissal for everyone</span>
                                <p class="text-[10px] text-neutral-500">Check this to force the popup to appear again to returning visitors who previously dismissed it (increments display version to v{{ ($notice->display_version ?? 1) + 1 }}).</p>
                            </div>
                        </label>
                    </div>
                </div>

                <div>
                    <span class="block text-[10px] font-black uppercase tracking-widest text-neutral-400 mb-2">Popup/Standard Notice Graphic (Optional)</span>
                    <p class="text-[10px] text-neutral-500 mb-3">Images appear on popup and standard notices. The top announcement bar intentionally does not display an image.</p>
                    <div class="relative group cursor-pointer mb-4">
                        <label for="imageInput" class="sr-only">Image</label>
                        <input type="file" name="image" id="imageInput" class="hidden" accept="image/*">
                        <div onclick="document.getElementById('imageInput').click()" 
                             class="w-full aspect-[16/9] bg-neutral-50 rounded-2xl border-2 border-dashed border-neutral-200 flex flex-col items-center justify-center gap-3 group-hover:border-orange-300 transition-all overflow-hidden relative">
                            <img id="preview" src="{{ $notice->imageUrl() }}" onerror="this.src='{{ asset('site/img/carousel-1.png') }}'" class="absolute inset-0 w-full h-full object-cover">
                            <div class="absolute inset-0 bg-black/40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all">
                                <i class="fa fa-sync-alt text-3xl text-white"></i>
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center gap-3 bg-neutral-50 p-4 rounded-xl">
                        <span class="text-[10px] font-black uppercase text-neutral-400 shrink-0">OR Library Path</span>
                        <label for="cms_image_path" class="sr-only">Image path</label>
                        <input id="cms_image_path" type="text" name="image_path" value="{{ old('image_path', \App\Support\PublicAsset::isManagedPath($notice->getRawOriginal('image') ?? '') ? '' : $notice->getRawOriginal('image')) }}" placeholder="site/img/carousel-1.png" class="flex-1 bg-white border-none rounded-lg p-2 text-xs font-mono text-neutral-600 focus:ring-1 focus:ring-orange-500">
                        <button type="button" onclick="openMediaVault('image_path', 'preview')" class="text-[10px] font-black text-white bg-neutral-900 px-4 py-2 rounded-lg uppercase hover:bg-orange-600 transition-all">
                            Pick from Library
                        </button>
                    </div>
                    @error('image_path') <p class="text-xs text-red-600 mt-2">{{ $message }}</p> @enderror
                    @if($notice->image)
                        <label class="inline-flex items-center gap-2 text-xs font-bold text-red-700 mt-3">
                            <input type="checkbox" name="remove_image" value="1" @checked(old('remove_image')) class="rounded border-red-300 text-red-600 focus:ring-red-500">
                            Remove current notice graphic
                        </label>
                    @endif
                    <p class="text-[10px] text-neutral-400 mt-2 italic font-medium">Use the explicit remove option to clear the graphic. Max 2MB.</p>
                </div>
            </div>

                <button type="submit" class="bg-neutral-900 text-white px-10 py-4 rounded-2xl text-xs font-black uppercase tracking-widest hover:bg-orange-600 shadow-xl transition-all">
                    Update Notice
                </button>
            </div>
        </form>
    </div>

    <script>
        document.getElementById('imageInput').onchange = function (evt) {
            const [file] = this.files;
            if (file) {
                const preview = document.getElementById('preview');
                preview.src = URL.createObjectURL(file);
            }
        }
    </script>
</x-layouts::app>
