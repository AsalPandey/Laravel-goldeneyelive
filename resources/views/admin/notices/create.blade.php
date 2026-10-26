<x-layouts::app :title="__('Post New Notice')">
    <div class="flex h-full w-full flex-1 flex-col gap-8 p-8 max-w-4xl mx-auto">
        <div class="flex items-center gap-5 pb-6 border-b border-zinc-100">
            <a href="{{ route('admin.notices.index') }}" aria-label="Back to global notices" title="Back to global notices" class="w-12 h-12 flex items-center justify-center rounded-2xl bg-white border border-zinc-200 text-neutral-400 hover:text-brand-gold hover:border-brand-gold transition-all shadow-sm">
                <i class="fa fa-arrow-left" aria-hidden="true"></i>
            </a>
            <div class="space-y-1">
                <h1 class="text-3xl font-black text-brand-dark tracking-tight uppercase">New <span class="text-brand-gold">Notice</span></h1>
                <p class="text-neutral-500 text-sm">Upload a new institutional announcement graphic.</p>
            </div>
        </div>

        <form action="{{ route('admin.notices.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
            @csrf
            @if(config('goldeneye.phase_iv_notices') === true)
                <input type="hidden" name="mutation_id" value="{{ old('mutation_id', (string) \Illuminate\Support\Str::uuid()) }}">
                <input type="hidden" name="mutation_scope" value="notice/v1">
            @endif
            @role('Staff')
                @unless(auth()->user()->hasRole('Admin'))
                    <p class="text-sm text-neutral-500">New content is saved as draft or inactive. An Admin can publish it.</p>
                @endunless
            @endrole
            @if($errors->any())
                <div class="rounded-2xl border border-red-200 bg-red-50 p-5 text-red-800" role="alert">
                    <p class="text-xs font-black uppercase">Please correct these notice fields:</p>
                    <ul class="mt-2 list-disc pl-5 text-sm">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                </div>
            @endif
            
            <div class="bg-white rounded-[2rem] border border-zinc-100 p-10 shadow-xl space-y-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="md:col-span-2">
                        <label for="notice-title" class="block text-[10px] font-black uppercase tracking-widest text-neutral-400 mb-3">Notice Title</label>
                        <input id="notice-title" type="text" name="title" required value="{{ old('title') }}" maxlength="60"
                               class="w-full bg-zinc-50 border-zinc-100 rounded-2xl p-4 text-sm font-bold text-brand-dark focus:border-brand-gold focus:ring-4 focus:ring-brand-gold/10 transition-all" 
                               placeholder="e.g., Admission Open 2024">
                    </div>

                    <div class="md:col-span-2">
                        <label for="notice-subtitle" class="block text-[10px] font-black uppercase tracking-widest text-neutral-400 mb-3">Notice Subtitle</label>
                        <textarea id="notice-subtitle" name="subtitle" rows="2" maxlength="160"
                                  class="w-full bg-zinc-50 border-zinc-100 rounded-2xl p-4 text-sm font-bold text-brand-dark focus:border-brand-gold focus:ring-4 focus:ring-brand-gold/10 transition-all" 
                                  placeholder="Brief description of the notice...">{{ old('subtitle') }}</textarea>
                    </div>

                    <div>
                        <label for="notice-badge" class="block text-[10px] font-black uppercase tracking-widest text-neutral-400 mb-3">Notice Badge</label>
                        <input id="notice-badge" type="text" name="badge" value="{{ old('badge') }}" maxlength="20"
                               class="w-full bg-zinc-50 border-zinc-100 rounded-2xl p-4 text-sm font-bold text-brand-dark focus:border-brand-gold focus:ring-4 focus:ring-brand-gold/10 transition-all" 
                               placeholder="e.g., ANNOUNCEMENT">
                    </div>

                    <div>
                        <label for="notice-status" class="block text-[10px] font-black uppercase tracking-widest text-neutral-400 mb-3">Status</label>
                        <select id="notice-status" name="status" @disabled(! auth()->user()->hasRole('Admin')) class="w-full bg-zinc-50 border-zinc-100 rounded-2xl p-4 text-sm font-bold text-brand-dark focus:border-brand-gold focus:ring-4 focus:ring-brand-gold/10 transition-all">
                            <option value="active" @selected(old('status') === 'active')>Active (follows schedule)</option>
                            <option value="inactive" @selected(old('status', 'inactive') === 'inactive')>Inactive (Hidden)</option>
                        </select>
                    </div>
                    <div>
                        <label for="notice-button-text" class="block text-[10px] font-black uppercase tracking-widest text-neutral-400 mb-3">Button Action Text</label>
                        <input id="notice-button-text" type="text" name="button_text" value="{{ old('button_text', 'Ask for Course Help') }}" maxlength="50"
                               class="w-full bg-zinc-50 border-zinc-100 rounded-2xl p-4 text-sm font-bold text-brand-dark focus:border-brand-gold focus:ring-4 focus:ring-brand-gold/10 transition-all">
                    </div>
                    <div>
                        <label for="notice-link" class="block text-[10px] font-black uppercase tracking-widest text-neutral-400 mb-3">Destination Link</label>
                        <input id="notice-link" type="text" name="link" value="{{ old('link') }}"
                               class="w-full bg-zinc-50 border-zinc-100 rounded-2xl p-4 text-sm font-bold text-brand-dark focus:border-brand-gold focus:ring-4 focus:ring-brand-gold/10 transition-all"
                               placeholder="/join-now or https://...">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 p-8 bg-zinc-50 rounded-[2rem] border border-zinc-100">
                    <div class="md:col-span-2">
                        <h4 class="text-[11px] font-black uppercase text-brand-dark tracking-widest mb-2 flex items-center gap-2">
                            <i class="fas fa-calendar-alt text-brand-gold"></i> Scheduling & Intelligence
                        </h4>
                    </div>
                    <div>
                        <label for="notice-display-type" class="block text-[10px] font-black uppercase tracking-widest text-neutral-400 mb-3">Display Style</label>
                        <select id="notice-display-type" name="display_type" class="w-full bg-white border-zinc-200 rounded-2xl p-4 text-sm font-bold text-brand-dark focus:border-brand-gold focus:ring-4 focus:ring-brand-gold/10 transition-all">
                            <option value="popup" @selected(old('display_type', 'popup') === 'popup')>Popup-style notice</option>
                            <option value="bar" @selected(old('display_type') === 'bar')>Top announcement bar</option>
                        </select>
                        <p class="mt-2 text-[10px] text-amber-700">An active popup-style Notice temporarily overrides the Main Campaign Popup. A top announcement bar does not.</p>
                    </div>
                    <div>
                        <label for="notice-starts-at" class="block text-[10px] font-black uppercase tracking-widest text-neutral-400 mb-3">Starts At (Nepal time, optional)</label>
                        <input id="notice-starts-at" type="datetime-local" name="starts_at" value="{{ old('starts_at') }}" class="w-full bg-white border-zinc-200 rounded-2xl p-4 text-sm font-bold text-brand-dark focus:border-brand-gold focus:ring-4 focus:ring-brand-gold/10 transition-all">
                    </div>
                    <div>
                        <label for="notice-expires-at" class="block text-[10px] font-black uppercase tracking-widest text-neutral-400 mb-3">Expires At (Nepal time, optional)</label>
                        <input id="notice-expires-at" type="datetime-local" name="expires_at" value="{{ old('expires_at') }}" class="w-full bg-white border-zinc-200 rounded-2xl p-4 text-sm font-bold text-brand-dark focus:border-brand-gold focus:ring-4 focus:ring-brand-gold/10 transition-all">
                    </div>
                    <div class="flex items-center gap-3 pt-4">
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="hidden" name="is_urgent" value="0">
                            <input type="checkbox" name="is_urgent" value="1" {{ old('is_urgent') ? 'checked' : '' }} class="sr-only peer">
                            <div class="w-11 h-6 bg-zinc-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-brand-gold"></div>
                            <span class="ms-3 text-[10px] font-black uppercase text-neutral-600">High Urgency</span>
                        </label>
                    </div>
                </div>

                <div class="p-8 bg-zinc-50 rounded-[2rem] border border-zinc-100 space-y-6">
                    <div class="border-b border-zinc-200/60 pb-3">
                        <h4 class="text-[11px] font-black uppercase text-brand-dark tracking-widest flex items-center gap-2">
                            <i class="fas fa-sliders-h text-brand-gold"></i> Popup Trigger & Targeting Controls
                        </h4>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label for="cms_trigger_mode" class="block text-[10px] font-black uppercase tracking-widest text-neutral-400 mb-2">Trigger Mode</label>
                            <select id="cms_trigger_mode" name="trigger_mode" class="w-full bg-white border-zinc-200 rounded-2xl p-4 text-sm font-bold text-brand-dark focus:border-brand-gold focus:ring-4 focus:ring-brand-gold/10 transition-all">
                                <option value="delay_or_scroll" {{ old('trigger_mode', 'delay_or_scroll') === 'delay_or_scroll' ? 'selected' : '' }}>Delay OR Scroll (Whichever is first)</option>
                                <option value="delay" {{ old('trigger_mode') === 'delay' ? 'selected' : '' }}>Time Delay Only</option>
                                <option value="scroll" {{ old('trigger_mode') === 'scroll' ? 'selected' : '' }}>Page Scroll Only</option>
                                <option value="immediate" {{ old('trigger_mode') === 'immediate' ? 'selected' : '' }}>Immediate on Load</option>
                            </select>
                        </div>

                        <div>
                            <label for="cms_delay_seconds" class="block text-[10px] font-black uppercase tracking-widest text-neutral-400 mb-2">Delay Seconds</label>
                            <input id="cms_delay_seconds" type="number" name="delay_seconds" min="0" max="60" value="{{ old('delay_seconds', 10) }}"
                                   class="w-full bg-white border-zinc-200 rounded-2xl p-4 text-sm font-bold text-brand-dark focus:border-brand-gold focus:ring-4 focus:ring-brand-gold/10 transition-all"
                                   placeholder="10">
                            <p class="text-[10px] text-neutral-400 mt-1">Seconds before popup opens (0–60s).</p>
                        </div>

                        <div>
                            <label for="cms_scroll_threshold" class="block text-[10px] font-black uppercase tracking-widest text-neutral-400 mb-2">Scroll Threshold (%)</label>
                            <input id="cms_scroll_threshold" type="number" name="scroll_threshold" min="0" max="100" value="{{ old('scroll_threshold', 25) }}"
                                   class="w-full bg-white border-zinc-200 rounded-2xl p-4 text-sm font-bold text-brand-dark focus:border-brand-gold focus:ring-4 focus:ring-brand-gold/10 transition-all"
                                   placeholder="25">
                            <p class="text-[10px] text-neutral-400 mt-1">Percentage of page scrolled (0–100%).</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="cms_dismissal_hours" class="block text-[10px] font-black uppercase tracking-widest text-neutral-400 mb-2">Dismissal Suppression (Hours)</label>
                            <input id="cms_dismissal_hours" type="number" name="dismissal_hours" min="1" max="720" value="{{ old('dismissal_hours', 12) }}"
                                   class="w-full bg-white border-zinc-200 rounded-2xl p-4 text-sm font-bold text-brand-dark focus:border-brand-gold focus:ring-4 focus:ring-brand-gold/10 transition-all"
                                   placeholder="12">
                            <p class="text-[10px] text-neutral-400 mt-1">Hours popup stays hidden after visitor closes it (default 12).</p>
                        </div>

                        <div>
                            <label for="cms_excluded_paths" class="block text-[10px] font-black uppercase tracking-widest text-neutral-400 mb-2">Excluded Paths</label>
                            <input id="cms_excluded_paths" type="text" name="excluded_paths" value="{{ old('excluded_paths', '/join-now') }}"
                                   class="w-full bg-white border-zinc-200 rounded-2xl p-4 text-sm font-bold text-brand-dark focus:border-brand-gold focus:ring-4 focus:ring-brand-gold/10 transition-all"
                                   placeholder="/join-now, /checkout">
                            <p class="text-[10px] text-neutral-400 mt-1">Comma-separated URLs where this popup is suppressed.</p>
                        </div>
                    </div>
                </div>

                <div>
                    <span class="block text-[10px] font-black uppercase tracking-widest text-neutral-400 mb-2">Popup/Standard Notice Graphic</span>
                    <p class="text-[10px] text-neutral-500 mb-4">Images appear on popup and standard notices. The top announcement bar intentionally does not display an image.</p>
                    <div class="relative group cursor-pointer mb-6">
                        <label for="imageInput" class="sr-only">Image</label>
                        <input type="file" name="image" id="imageInput" class="hidden" accept="image/*">
                        <div onclick="document.getElementById('imageInput').click()" 
                             class="w-full aspect-[16/9] bg-zinc-50 rounded-3xl border-2 border-dashed border-zinc-200 flex flex-col items-center justify-center gap-3 group-hover:border-brand-gold/40 hover:bg-brand-gold/5 transition-all overflow-hidden relative">
                            <img id="preview" class="absolute inset-0 w-full h-full object-cover hidden">
                            <i class="fa fa-cloud-upload-alt text-4xl text-zinc-300 group-hover:text-brand-gold transition-all"></i>
                            <span class="text-[10px] font-black uppercase text-neutral-400 group-hover:text-brand-dark transition-all">Click to upload graphic</span>
                        </div>
                    </div>
                    <div class="flex flex-col sm:flex-row items-center gap-4 bg-zinc-50 p-6 rounded-2xl border border-zinc-100">
                        <span class="text-[10px] font-black uppercase text-neutral-400 shrink-0">OR Library Path</span>
                        <label for="image_path" class="sr-only">Image path</label>
                        <input type="text" name="image_path" id="image_path" value="{{ old('image_path') }}" placeholder="site/img/carousel-1.png" class="w-full bg-white border-zinc-200 rounded-xl p-3 text-xs font-mono text-neutral-600 focus:border-brand-gold focus:ring-0">
                        <button type="button" onclick="openMediaVault('image_path', 'preview')" class="w-full sm:w-auto text-[10px] font-black text-white bg-brand-dark px-6 py-3 rounded-xl uppercase hover:bg-brand-gold hover:text-brand-dark shadow-lg transition-all whitespace-nowrap">
                            Vault Picker
                        </button>
                    </div>
                    @error('image_path') <p class="text-xs text-red-600 mt-2">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="flex justify-end pt-4">
                <button type="submit" class="bg-brand-dark text-white px-12 py-5 rounded-2xl text-xs font-black uppercase tracking-widest hover:bg-brand-gold hover:text-brand-dark shadow-2xl transition-all animate-glow">
                    Deploy Notice <i class="fas fa-paper-plane ms-2"></i>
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
                preview.classList.remove('hidden');
            }
        }
    </script>
</x-layouts::app>
