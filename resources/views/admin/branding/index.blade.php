<x-layouts::app :title="__('Website Brand Authority')">
    <style>
        .brand-hub-tabs button.active {
            border-bottom: 4px solid var(--color-brand-gold);
            color: var(--color-brand-gold);
            font-weight: 900;
        }
        .brand-hub-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 20px;
        }
        .branding-tab-content { display: none; }
        .branding-tab-content.active { display: block; }
        
        .premium-input {
            width: 100%; border: 1px solid #e2e8f0; border-radius: 14px; height: 48px; padding: 0 18px; font-size: 14px; transition: 0.2s;
            background: #fff;
        }
        .premium-input:focus { outline: none; border-color: var(--color-brand-gold); box-shadow: 0 0 0 4px rgba(197, 160, 89, 0.1); }
        .premium-label { font-size: 11px; font-weight: 900; color: #64748b; text-transform: uppercase; margin-bottom: 8px; display: block; letter-spacing: 0.8px; }
        
        .brand-card {
            background: #fff;
            border: 1px solid #f1f5f9;
            border-radius: 24px;
            padding: 32px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
            transition: transform 0.3s ease;
        }
        .brand-card:hover { transform: translateY(-4px); }
        .section-icon {
            width: 48px; height: 48px; border-radius: 12px; background: var(--color-brand-dark); color: var(--color-brand-gold);
            display: flex; align-items: center; justify-content: center; font-size: 20px; margin-bottom: 20px;
        }
        .helper-text { font-size: 11px; color: #94a3b8; margin-top: 6px; font-style: italic; }
    </style>

    <div class="max-w-7xl mx-auto p-8 space-y-10">
        {{-- Authority Header --}}
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 pb-8 border-b border-zinc-100">
            <div>
                <h1 class="text-4xl font-black text-zinc-900 tracking-tighter uppercase leading-none">Website <span class="text-brand-gold">Content</span></h1>
                <p class="text-zinc-500 text-sm mt-3 font-medium">Manage the academy's public content, contact details, visuals, and campaign settings.</p>
            </div>
            <div class="flex flex-wrap items-center gap-4">
                <a href="{{ route('home') }}" target="_blank" class="px-6 py-3 bg-zinc-100 text-zinc-600 rounded-2xl font-black text-xs uppercase hover:bg-zinc-200 transition-all">Live Preview</a>
                <button form="brandingForm" type="submit" class="px-10 py-3 bg-brand-dark text-brand-gold rounded-2xl font-black text-xs uppercase shadow-2xl hover:bg-brand-gold hover:text-brand-dark transition-all transform active:scale-95">Save Website Content</button>
            </div>
        </div>

        {{-- Tab Navigation --}}
        <div class="brand-hub-tabs flex gap-10 border-b border-zinc-100 overflow-x-auto no-scrollbar">
            <button onclick="switchTab('visuals')" id="tabBtn-visuals" class="active pb-5 px-2 text-xs font-black uppercase tracking-[2px] whitespace-nowrap transition-all">Core Visuals</button>
            <button onclick="switchTab('contact')" id="tabBtn-contact" class="pb-5 px-2 text-xs font-black uppercase tracking-[2px] whitespace-nowrap transition-all">Contact & Socials</button>
            <button onclick="switchTab('content')" id="tabBtn-content" class="pb-5 px-2 text-xs font-black uppercase tracking-[2px] whitespace-nowrap transition-all">Page Content</button>
            <button onclick="switchTab('marketing')" id="tabBtn-marketing" class="pb-5 px-2 text-xs font-black uppercase tracking-[2px] whitespace-nowrap transition-all">Marketing Tools</button>
            <button onclick="switchTab('vault')" id="tabBtn-vault" class="pb-5 px-2 text-xs font-black uppercase tracking-[2px] whitespace-nowrap transition-all">Media Library</button>
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-3 gap-8 mb-10">
            {{-- Visual Identity Preview --}}
            <div class="xl:col-span-2 bg-zinc-900 rounded-[32px] p-8 text-white relative overflow-hidden shadow-2xl border border-zinc-800">
                <div class="absolute top-0 right-0 p-10 opacity-10 pointer-events-none">
                    <i class="fa fa-university text-[120px]"></i>
                </div>
                <div class="relative z-10">
                    <span class="inline-block px-4 py-1.5 bg-brand-gold/20 text-brand-gold rounded-full text-[10px] font-black uppercase tracking-widest mb-6">Live Identity Preview</span>
                    <div class="flex flex-col md:flex-row items-center gap-10">
                        <div class="w-32 h-32 bg-white rounded-3xl p-4 flex items-center justify-center shadow-2xl border-4 border-brand-gold/20">
                            <img src="{{ \App\Support\BrandingPresentation::url($settings['site_logo'] ?? 'site/img/logo.png') }}" class="max-w-full max-h-full object-contain">
                        </div>
                        <div class="flex-1 text-center md:text-left">
                            <h2 class="text-3xl font-black tracking-tighter leading-none mb-2">{{ $settings['site_name'] ?? 'Golden Eye' }} {{ $settings['site_name_suffix'] ?? 'Academy' }}</h2>
                            <p class="text-zinc-400 text-sm font-medium italic">"{{ Str::limit($settings['meta_description'] ?? 'Tagline not set...', 80) }}"</p>
                            <div class="mt-6 flex flex-wrap gap-4 justify-center md:justify-start">
                                <span class="text-[10px] font-bold text-zinc-500 uppercase flex items-center gap-2"><i class="fa fa-envelope text-[#C5A059]"></i> {{ config('goldeneye.official_email', 'contact@goldeneye.edu.np') }}</span>
                                <span class="text-[10px] font-bold text-zinc-500 uppercase flex items-center gap-2"><i class="fa fa-phone text-[#C5A059]"></i> {{ $settings['site_phone'] ?? 'Not Set' }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Quick Stats Card --}}
            <div class="bg-white rounded-[32px] border border-zinc-100 p-8 shadow-sm flex flex-col justify-center">
                <div class="space-y-6">
                    <div class="flex items-center justify-between">
                        <span class="text-[10px] font-black uppercase text-zinc-400 tracking-widest">Brand Completeness</span>
                        <span class="text-lg font-black text-brand-gold">{{ $brandCompleteness }}%</span>
                    </div>
                    <div class="w-full h-2 bg-zinc-100 rounded-full overflow-hidden">
                        <div class="h-full bg-brand-gold" style="width: {{ $brandCompleteness }}%"></div>
                    </div>
                    <p class="text-[10px] text-zinc-500 leading-relaxed font-medium">All core visuals, social hubs, and SEO metadata are synchronized with the live production environment.</p>
                </div>
            </div>
        </div>

        <form id="brandingForm" action="{{ route('admin.branding.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @if(config('goldeneye.phase_iv_branding') === true)
                <input type="hidden" name="mutation_id" value="{{ old('mutation_id', (string) \Illuminate\Support\Str::uuid()) }}">
                <input type="hidden" name="mutation_scope" value="{{ \App\Services\CourseMutation::BrandingScope }}">
                <input type="hidden" name="branding_versions" value="{{ old('branding_versions', json_encode($brandingVersions, JSON_THROW_ON_ERROR)) }}">
                @error('branding_versions') <p role="alert">{{ $message }}</p> @enderror
                @error('mutation_id') <p role="alert">{{ $message }}</p> @enderror
            @endif

            @if($errors->any())
                <div class="mb-8 rounded-2xl border border-red-200 bg-red-50 p-5 text-red-800" role="alert">
                    <p class="text-xs font-black uppercase tracking-widest">Please correct the following fields:</p>
                    <ul class="mt-3 list-disc space-y-1 pl-5 text-sm">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- TAB: CORE VISUALS --}}
            <div id="tab-visuals" class="branding-tab-content active space-y-10">
                <div class="guide-box">
                    <div class="guide-title"><i class="fas fa-info-circle"></i> Branding Guide: Visual Identity</div>
                    <p class="guide-text">Manage your institution's core visuals here. The **Logo** appears in the header and emails, while the **Favicon** is the small icon in browser tabs. Use the **Media Library** tab to pick from existing files if you've already uploaded them.</p>
                </div>
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-10">
                    <div class="brand-card">
                        <div class="section-icon"><i class="fa fa-fingerprint"></i></div>
                        <h3 class="text-xl font-black uppercase text-zinc-800 mb-2">Identity Hub</h3>
                        <p class="text-sm text-zinc-500 mb-8">Manage the core visual markers of the academy.</p>
                        
                        <div class="space-y-8">
                            <div>
                                <span class="premium-label">Official Institution Logo</span>
                                <div class="flex items-center gap-6 p-6 bg-zinc-50 rounded-2xl border border-zinc-100">
                                    <div class="w-20 h-20 bg-white rounded-xl shadow-sm flex items-center justify-center p-2 border border-zinc-200">
                                        <img src="{{ \App\Support\BrandingPresentation::url($settings['site_logo'] ?? 'site/img/logo.png') }}"
                                             onerror="this.src='{{ asset('site/img/logo.png') }}'"
                                             class="max-w-full max-h-full object-contain">
                                    </div>
                                    <div class="flex-1 space-y-2">
                                        <label for="cms_site_logo" class="sr-only">Site logo</label>
                                        <input id="cms_site_logo" type="file" name="site_logo" class="text-xs">
                                        <div class="flex gap-2">
                                            <label for="input_site_logo" class="sr-only">Site logo path</label>
                                            <input type="text" name="site_logo_path" id="input_site_logo" value="{{ old('site_logo_path', \App\Support\BrandingPresentation::selectionValue($settings['site_logo'] ?? '')) }}" class="premium-input h-10 text-[10px] py-1 px-3 flex-1" placeholder="Or select from library...">
                                            <button type="button" onclick="openPicker('input_site_logo')" class="bg-zinc-800 text-[#C5A059] px-4 rounded-xl text-[9px] font-black uppercase hover:bg-[#C5A059] hover:text-white transition-all whitespace-nowrap">
                                                <i class="fa fa-images"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                @if($isAdmin)
                                <div>
                                    <label for="cms_site_name" class="premium-label">Institution Name</label>
                                    <input id="cms_site_name" type="text" name="site_name" value="{{ old('site_name', $settings['site_name'] ?? 'Golden Eye') }}" class="premium-input font-black text-[#050C1C]" placeholder="e.g. Golden Eye">
                                </div>
                                <div>
                                    <label for="cms_site_name_suffix" class="premium-label">Brand Suffix</label>
                                    <input id="cms_site_name_suffix" type="text" name="site_name_suffix" value="{{ old('site_name_suffix', $settings['site_name_suffix'] ?? 'Academy') }}" class="premium-input" placeholder="e.g. Academy">
                                </div>
                                @else
                                <div class="col-span-2 p-4 bg-zinc-50 rounded-xl border border-dashed border-zinc-200">
                                    <p class="text-[10px] font-black uppercase text-zinc-400 text-center"><i class="fa fa-lock mr-2"></i> Institution name settings restricted to Admin</p>
                                </div>
                                @endif
                            </div>

                            <div>
                                <label for="cms_logo_subtitle" class="premium-label">Logo Location Subtitle</label>
                                <input id="cms_logo_subtitle" type="text" name="logo_subtitle" value="{{ old('logo_subtitle', $settings['logo_subtitle'] ?? 'Pokhara — Srijanachowk') }}" class="premium-input" placeholder="e.g. Pokhara — Nepal">
                                <p class="helper-text">Appears below the Academy name in the header.</p>
                            </div>

                            <div class="pt-6 border-t border-zinc-100">
                                <span class="premium-label">Browser Favicon</span>
                                <div class="flex items-center gap-6 p-6 bg-zinc-50 rounded-2xl border border-zinc-100">
                                    <div class="w-16 h-16 bg-white rounded-xl shadow-sm flex items-center justify-center p-2 border border-zinc-200">
                                        <img src="{{ \App\Support\BrandingPresentation::url($settings['site_favicon'] ?? 'site/img/logo.png') }}"
                                             onerror="this.src='{{ asset('site/img/logo.png') }}'"
                                             class="w-8 h-8 object-contain">
                                    </div>
                                    <div class="flex-1 space-y-2">
                                        <label for="cms_site_favicon" class="sr-only">Site favicon</label>
                                        <input id="cms_site_favicon" type="file" name="site_favicon" class="text-xs">
                                        <div class="flex gap-2">
                                            <label for="input_site_favicon" class="sr-only">Site favicon path</label>
                                            <input type="text" name="site_favicon_path" id="input_site_favicon" value="{{ old('site_favicon_path', \App\Support\BrandingPresentation::selectionValue($settings['site_favicon'] ?? '')) }}" class="premium-input h-10 text-[10px] py-1 px-3 flex-1" placeholder="Or select from library...">
                                            <button type="button" onclick="openPicker('input_site_favicon')" class="bg-zinc-800 text-[#C5A059] px-4 rounded-xl text-[9px] font-black uppercase hover:bg-[#C5A059] hover:text-white transition-all whitespace-nowrap">
                                                <i class="fa fa-images"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="brand-card">
                        <div class="section-icon bg-zinc-900"><i class="fa fa-heading text-white"></i></div>
                        <h3 class="text-xl font-black uppercase text-zinc-800 mb-2">Authority Headers</h3>
                        <p class="text-sm text-zinc-500 mb-8">Manage authority headers across the landing page.</p>
                        
                        <div class="space-y-6">
                            <div>
                                <label for="cms_hero_badge_text" class="premium-label">Hero Gold Badge Text</label>
                                <input id="cms_hero_badge_text" type="text" name="hero_badge_text" value="{{ old('hero_badge_text', $settings['hero_badge_text'] ?? 'Official Global Academy') }}" class="premium-input">
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label for="cms_hero_cta_1_text" class="premium-label">Hero CTA 1 (Primary)</label>
                                    <input id="cms_hero_cta_1_text" type="text" name="hero_cta_1_text" value="{{ old('hero_cta_1_text', $settings['hero_cta_1_text'] ?? 'Ask for Course Help') }}" class="premium-input">
                                </div>
                                <div>
                                    <label for="cms_hero_cta_2_text" class="premium-label">Hero CTA 2 (Secondary)</label>
                                    <input id="cms_hero_cta_2_text" type="text" name="hero_cta_2_text" value="{{ old('hero_cta_2_text', $settings['hero_cta_2_text'] ?? 'See Courses') }}" class="premium-input">
                                </div>
                            </div>
                            <div>
                                <label class="premium-label" for="course_confirmation_note">Course Detail Confirmation Note</label>
                                <textarea id="course_confirmation_note" name="course_confirmation_note" rows="3" class="premium-input h-auto py-3">{{ old('course_confirmation_note', $settings['course_confirmation_note'] ?? 'Confirm current batch timing, seat availability, and instructor details with the academy before enrollment.') }}</textarea>
                                <p class="helper-text">Shown where a course does not store a live schedule or availability value.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
                    <div class="brand-card">
                        <div class="section-icon"><i class="fa fa-sliders-h"></i></div>
                        <h3 class="text-xl font-black uppercase text-zinc-800 mb-2">Interface Labels</h3>
                        <p class="text-sm text-zinc-500 mb-8">Customize interface and interaction text.</p>
                        
                        <div class="space-y-6">
                            <div>
                                <label for="cms_navbar_menu_label" class="premium-label">Mobile Menu Label</label>
                                <input id="cms_navbar_menu_label" type="text" name="navbar_menu_label" value="{{ old('navbar_menu_label', $settings['navbar_menu_label'] ?? 'MENU') }}" class="premium-input" placeholder="e.g. EXPLORE">
                            </div>
                            <div>
                                <label for="cms_footer_faq_title" class="premium-label">Footer FAQ Heading</label>
                                <input id="cms_footer_faq_title" type="text" name="footer_faq_title" value="{{ old('footer_faq_title', $settings['footer_faq_title'] ?? 'Academic Guide') }}" class="premium-input">
                            </div>
                            <div>
                                <span class="premium-label">WhatsApp CTA Text</span>
                                <label for="cms_whatsapp_cta_text" class="sr-only">Whatsapp cta text</label>
                                <input id="cms_whatsapp_cta_text" type="text" name="whatsapp_cta_text" value="{{ old('whatsapp_cta_text', $settings['whatsapp_cta_text'] ?? $settings['whatsapp_button_text'] ?? 'Message on WhatsApp') }}" class="premium-input" placeholder="Message on WhatsApp">
                                <label for="cms_whatsapp_cta_subtext" class="sr-only">Whatsapp cta subtext</label>
                                <input id="cms_whatsapp_cta_subtext" type="text" name="whatsapp_cta_subtext" value="{{ old('whatsapp_cta_subtext', $settings['whatsapp_cta_subtext'] ?? 'Quick reply for course questions.') }}" class="premium-input mt-3" placeholder="Quick reply for course questions.">
                                <label for="cms_whatsapp_prefill_message" class="sr-only">Whatsapp prefill message</label>
                                <textarea id="cms_whatsapp_prefill_message" name="whatsapp_prefill_message" rows="2" class="premium-input h-auto py-3 mt-3" placeholder="Prefilled WhatsApp message">{{ old('whatsapp_prefill_message', $settings['whatsapp_prefill_message'] ?? 'Hi Golden Eye Academy, I have a question about classes and enrollment.') }}</textarea>
                            </div>
                            <div class="pt-6 border-t border-zinc-100">
                                <span class="premium-label">Sticky Inquiry Labels</span>
                                <div class="space-y-4">
                                    <label for="cms_inquiry_title" class="sr-only">Inquiry title</label>
                                    <input id="cms_inquiry_title" type="text" name="inquiry_title" value="{{ old('inquiry_title', $settings['inquiry_title'] ?? 'Quick Inquiry') }}" class="premium-input" placeholder="Title">
                                    <label for="cms_inquiry_tab_text" class="sr-only">Inquiry tab text</label>
                                    <input id="cms_inquiry_tab_text" type="text" name="inquiry_tab_text" value="{{ old('inquiry_tab_text', $settings['inquiry_tab_text'] ?? 'Quick Inquiry') }}" class="premium-input" placeholder="Tab Label">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="brand-card">
                        <div class="section-icon bg-emerald-600"><i class="fa fa-chart-bar text-white"></i></div>
                        <h3 class="text-xl font-black uppercase text-zinc-800 mb-2">Success Metrics</h3>
                        <p class="text-sm text-zinc-500 mb-8">Numbers shown in the trust bar.</p>
                        
                        <div class="grid grid-cols-1 gap-4">
                            @for($i=1; $i<=4; $i++)
                            <div class="p-3 bg-zinc-50 rounded-2xl border border-zinc-100">
                                <span class="premium-label text-[9px]">Stat {{ $i }}</span>
                                <label for="cms_stat_{{ $i }}_val" class="sr-only">Stat {{ $i }} value</label>
                                <input id="cms_stat_{{ $i }}_val" type="text" name="stat_{{ $i }}_val" value="{{ old('stat_'.$i.'_val', $settings['stat_'.$i.'_val'] ?? '') }}" class="premium-input h-10 mb-2 font-black text-[#C5A059] text-xs" placeholder="Value (e.g. 5,000+)">
                                <label for="cms_stat_{{ $i }}_lab" class="sr-only">Stat {{ $i }} label</label>
                                <input id="cms_stat_{{ $i }}_lab" type="text" name="stat_{{ $i }}_lab" value="{{ old('stat_'.$i.'_lab', $settings['stat_'.$i.'_lab'] ?? '') }}" class="premium-input h-8 text-[8px] uppercase tracking-wider" placeholder="Label (e.g. Graduates)">
                            </div>
                            @endfor
                        </div>
                    </div>

                    <div class="brand-card lg:col-span-1">
                        <div class="section-icon bg-indigo-600"><i class="fa fa-mountain text-white"></i></div>
                        <h3 class="text-xl font-black uppercase text-zinc-800 mb-2">Main Hero Graphic</h3>
                        <p class="text-sm text-zinc-500 mb-8">Central visual for the homepage banner.</p>
                        
                        <div class="space-y-6">
                            <div>
                                <div class="relative rounded-2xl overflow-hidden border-4 border-zinc-50 shadow-inner group">
                                    <img src="{{ \App\Support\BrandingPresentation::url($settings['hero_image'] ?? 'site/img/carousel-1.png') }}"
                                         onerror="this.src='{{ asset('site/img/carousel-1.png') }}'"
                                         class="w-full h-40 object-cover group-hover:scale-105 transition-transform">
                                    <div class="absolute inset-0 bg-black/40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                                        <label class="px-4 py-2 bg-white rounded-lg text-xs font-black uppercase cursor-pointer">Change Image
                                            <input type="file" name="hero_image" class="hidden">
                                        </label>
                                    </div>
                                </div>
                                <div class="mt-4">
                                    <label for="input_hero_image" class="premium-label">Photo Reference (Vault Path)</label>
                                    <div class="flex gap-2">
                                        <input type="text" name="hero_image_path" id="input_hero_image" value="{{ old('hero_image_path', \App\Support\BrandingPresentation::selectionValue($settings['hero_image'] ?? '')) }}" class="premium-input h-10 text-xs font-mono bg-transparent flex-1" placeholder="site/img/carousel-1.png">
                                        <button type="button" onclick="openPicker('input_hero_image')" class="bg-zinc-800 text-[#C5A059] px-4 rounded-xl text-[10px] font-black uppercase hover:bg-orange-600 hover:text-white transition-all whitespace-nowrap">
                                            <i class="fa fa-images mr-1"></i> Browse
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div class="pt-6 border-t border-zinc-100">
                                <span class="premium-label">Social Share Image</span>
                                <p class="helper-text mb-4">Used when the homepage is shared on WhatsApp, Facebook, LinkedIn and other platforms. A wide classroom or computer-class image works best.</p>
                                <div class="relative rounded-2xl overflow-hidden border-4 border-zinc-50 shadow-inner group">
                                    <img src="{{ \App\Support\BrandingPresentation::url($settings['homepage_social_image'] ?? null, \App\Support\BrandingPresentation::path($settings['hero_image'] ?? null, 'site/img/logo.png')) }}"
                                         onerror="this.src='{{ asset('site/img/logo.png') }}'"
                                         class="w-full h-40 object-cover group-hover:scale-105 transition-transform"
                                         alt="Homepage social share preview">
                                    <div class="absolute inset-0 bg-black/40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                                        <label class="px-4 py-2 bg-white rounded-lg text-xs font-black uppercase cursor-pointer">Change Image
                                            <input type="file" name="homepage_social_image" class="hidden">
                                        </label>
                                    </div>
                                </div>
                                <div class="mt-4">
                                    <label for="input_homepage_social_image" class="premium-label">Photo Reference (Vault Path)</label>
                                    <div class="flex gap-2">
                                        <input type="text" name="homepage_social_image_path" id="input_homepage_social_image" value="{{ old('homepage_social_image_path', \App\Support\BrandingPresentation::selectionValue($settings['homepage_social_image'] ?? '')) }}" class="premium-input h-10 text-xs font-mono bg-transparent flex-1" placeholder="Uses the Hero image when empty">
                                        <button type="button" onclick="openPicker('input_homepage_social_image')" class="bg-zinc-800 text-[#C5A059] px-4 rounded-xl text-[10px] font-black uppercase hover:bg-orange-600 hover:text-white transition-all whitespace-nowrap">
                                            <i class="fa fa-images mr-1"></i> Browse
                                        </button>
                                    </div>
                                    @error('homepage_social_image_path') <p class="text-xs text-red-600 mt-2">{{ $message }}</p> @enderror
                                    @if(filled($settings['homepage_social_image'] ?? null))
                                        <label class="inline-flex items-center gap-2 text-xs font-bold text-red-700 mt-3">
                                            <input type="checkbox" name="remove_homepage_social_image" value="1" @checked(old('remove_homepage_social_image')) class="rounded border-red-300 text-red-600 focus:ring-red-500">
                                            Remove saved social image and use the Hero image
                                        </label>
                                    @endif
                                </div>
                                <p class="helper-text mt-3">Recommended sharing size: approximately 1200 × 630 pixels. Other valid image dimensions are accepted.</p>
                            </div>
                        </div>
                    </div>

                    <div class="brand-card lg:col-span-3">
                        <div class="section-icon bg-zinc-950"><i class="fa fa-magic text-white"></i></div>
                        <h3 class="text-xl font-black uppercase text-zinc-800 mb-2">Hero Text & CTA</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <div>
                                <label for="cms_hero_title" class="premium-label">Main Heading</label>
                                <input id="cms_hero_title" type="text" name="hero_title" value="{{ old('hero_title', $settings['hero_title'] ?? '') }}" class="premium-input h-14 text-lg font-black" placeholder="e.g. Empowering Your Future">
                            </div>
                            <div>
                                <label for="editor_hero_subtitle" class="premium-label">Hero Sub-Heading (Rich Text)</label>
                                <textarea name="hero_subtitle" id="editor_hero_subtitle" rows="3" data-cms-rich-text class="premium-input h-auto py-3">{{ old('hero_subtitle', $settings['hero_subtitle'] ?? '') }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- TAB: PAGE CONTENT --}}
            <div id="tab-content" class="branding-tab-content space-y-10">
                <div class="guide-box">
                    <div class="guide-title"><i class="fas fa-info-circle"></i> Website Guide: Page Content</div>
                    <p class="guide-text">Select a page to edit its existing content fields. After editing rich text fields, use the Save Website Content button to save all changes.</p>
                </div>
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 bg-white p-8 rounded-[32px] border border-zinc-100 shadow-sm">
                    <div>
                        <h3 class="text-xl font-black uppercase text-zinc-800 mb-2">Page Content</h3>
                        <p class="text-sm text-zinc-500">Edit content for existing public pages.</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-4">
                        <button type="button" onclick="window.GoldenEyeRichTextEditor?.initialize(document)" class="text-[10px] font-black uppercase text-zinc-400 hover:text-[#C5A059] transition-all flex items-center gap-1">
                            <i class="fa fa-sync-alt"></i> Visual Refresh
                        </button>
                        <select id="pageEditorSelector" aria-label="Choose page content section" onchange="switchPageEditor(this.value)" class="premium-input w-72 h-12 text-[10px] font-black uppercase border-zinc-100 shadow-sm focus:ring-4 focus:ring-[#C5A059]/10">
                            <option value="page-home-sections">Homepage Sections & Cards</option>
                            <option value="page-audience-pages">Audience Landing Pages</option>
                            <option value="page-home-about">🏠 Home & About Summaries</option>
                            <option value="page-about-full">🏢 About Us (Full Details)</option>
                            <option value="page-courses">🎓 Courses Catalogue</option>
                            <option value="page-blog">✍️ Academy Blog</option>
                            <option value="page-faq">❓ FAQ Page Intro</option>
                            <option value="page-contact">📞 Contact Page Content</option>
                            <option value="page-privacy">🛡️ Privacy Policy</option>
                            <option value="page-terms">📜 Terms & Conditions</option>
                        </select>
                        <a id="pagePreviewBtn" href="{{ route('home') }}" target="_blank" class="px-6 py-3 bg-zinc-100 text-zinc-600 rounded-2xl font-black text-[9px] uppercase hover:bg-zinc-200 transition-all border border-zinc-200">
                            <i class="fas fa-external-link-alt mr-2"></i> View Live
                        </a>
                    </div>
                </div>

                <div id="page-home-sections" class="page-editor-section" style="display: none;">
                    @include('admin.branding.partials.homepage-content')
                </div>

                <div id="page-audience-pages" class="page-editor-section" style="display: none;">
                    @include('admin.branding.partials.audience-content')
                </div>

                {{-- Page: Home/About Summary --}}
                <div id="page-home-about" class="page-editor-section" style="display: block;">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-10">
                        <div class="brand-card">
                            <div class="section-icon bg-zinc-800"><i class="fas fa-id-card text-white"></i></div>
                            <h3 class="text-xl font-black uppercase text-zinc-800 mb-2">About Summary Card</h3>
                            <div class="space-y-6">
                                <div>
                                    <span class="premium-label">Summary Photo</span>
                                    <div class="relative rounded-2xl overflow-hidden border-4 border-zinc-50 shadow-inner group">
                                        <img src="{{ \App\Support\BrandingPresentation::url($settings['about_image'] ?? null, 'site/img/about.jpg') }}"
                                             onerror="this.src='{{ asset('site/img/carousel-1.png') }}'"
                                             class="w-full h-48 object-cover group-hover:scale-105 transition-transform">
                                        <div class="absolute inset-0 bg-black/40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                                            <label class="px-4 py-2 bg-white rounded-lg text-xs font-black uppercase cursor-pointer">Change Image
                                                <input type="file" name="about_image" class="hidden">
                                            </label>
                                        </div>
                                    </div>
                                    <div class="mt-4">
                                        <label for="input_about_image" class="premium-label">Photo Reference (Vault Path)</label>
                                        <div class="flex gap-2">
                                            <input type="text" name="about_image_path" id="input_about_image" value="{{ old('about_image_path', \App\Support\BrandingPresentation::selectionValue($settings['about_image'] ?? '')) }}" class="premium-input h-10 text-xs font-mono bg-transparent flex-1" placeholder="site/img/about.jpg">
                                            <button type="button" onclick="openPicker('input_about_image')" class="bg-zinc-800 text-[#C5A059] px-4 rounded-xl text-[10px] font-black uppercase hover:bg-orange-600 hover:text-white transition-all whitespace-nowrap">
                                                <i class="fa fa-images"></i>
                                            </button>
                                        </div>
                                        @error('about_image_path') <p class="text-xs text-red-600 mt-2">{{ $message }}</p> @enderror
                                        @if(filled($settings['about_image'] ?? null))
                                            <label class="inline-flex items-center gap-2 text-xs font-bold text-red-700 mt-3">
                                                <input type="checkbox" name="remove_about_image" value="1" @checked(old('remove_about_image')) class="rounded border-red-300 text-red-600 focus:ring-red-500">
                                                Remove saved About image and use the safe fallback
                                            </label>
                                        @endif
                                    </div>
                                </div>
                                <div>
                                    <label for="cms_about_content_title" class="premium-label">Section Title</label>
                                    <input id="cms_about_content_title" type="text" name="about_content_title" value="{{ old('about_content_title', $settings['about_content_title'] ?? '') }}" class="premium-input" placeholder="e.g. Welcome to Golden Eye">
                                </div>
                                <div>
                                    <label for="editor_about_summary" class="premium-label">Section Summary Text (Rich Text)</label>
                                    <textarea name="about_content" id="editor_about_summary" rows="4" data-cms-rich-text class="premium-input h-auto py-3 leading-relaxed">{{ old('about_content', $settings['about_content'] ?? '') }}</textarea>
                                </div>
                            </div>
                        </div>

                        <div class="brand-card">
                            <div class="section-icon"><i class="fas fa-list-ul"></i></div>
                            <h3 class="text-xl font-black uppercase text-zinc-800 mb-2">Core Strengths</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                @for($i=1; $i<=9; $i++)
                                    <div>
                                        <label for="cms_about_point_{{ $i }}" class="premium-label text-[9px]">Point {{ $i }}</label>
                                        <div class="relative">
                                            <i class="fas fa-check-circle absolute left-3 top-1/2 -translate-y-1/2 text-emerald-500 text-xs"></i>
                                            <input id="cms_about_point_{{ $i }}" type="text" name="about_point_{{ $i }}" value="{{ old('about_point_'.$i, $settings['about_point_'.$i] ?? '') }}" class="premium-input h-10 text-xs pl-9">
                                        </div>
                                    </div>
                                @endfor
                            </div>
                        </div>

                    </div>
                </div>

                {{-- Page: About Us Full --}}
                <div id="page-about-full" class="page-editor-section" style="display: none;">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-10">
                        <div class="brand-card">
                            <div class="section-icon"><i class="fa fa-info-circle"></i></div>
                            <h3 class="text-xl font-black uppercase text-zinc-800 mb-2">About Page Headers</h3>
                            <div class="space-y-6">
                                <div>
                                    <label for="cms_about_header_title" class="premium-label">Page Title</label>
                                    <input id="cms_about_header_title" type="text" name="about_header_title" value="{{ old('about_header_title', $settings['about_header_title'] ?? 'About Us') }}" class="premium-input">
                                </div>
                            </div>
                        </div>

                        <div class="brand-card lg:col-span-2">
                            <h3 class="text-xl font-black uppercase text-zinc-800 mb-4">MAIN ABOUT PAGE CONTENT</h3>
                            <div class="border rounded-2xl overflow-hidden shadow-sm">
                                <label for="editor_about" class="sr-only">About page content</label>
                                <textarea name="about_page_content" id="editor_about" data-cms-rich-text class="w-full min-h-[400px]">{{ old('about_page_content', $settings['about_page_content'] ?? '') }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Page: Courses Catalogue --}}
                <div id="page-courses" class="page-editor-section" style="display: none;">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-10">
                        <div class="brand-card">
                            <div class="section-icon"><i class="fa fa-graduation-cap"></i></div>
                            <h3 class="text-xl font-black uppercase text-zinc-800 mb-2">Catalogue Header</h3>
                            <div class="space-y-6">
                                <div>
                                    <label for="cms_courses_title" class="premium-label">Main Heading</label>
                                    <input id="cms_courses_title" type="text" name="courses_title" value="{{ old('courses_title', $settings['courses_title'] ?? 'Career Pathways') }}" class="premium-input">
                                </div>
                                <div>
                                    <label for="editor_courses_subtitle" class="premium-label">Sub-heading (Rich Text)</label>
                                    <textarea name="courses_subtitle" id="editor_courses_subtitle" rows="3" data-cms-rich-text class="premium-input h-auto py-3">{{ old('courses_subtitle', $settings['courses_subtitle'] ?? '') }}</textarea>
                                </div>
                            </div>
                        </div>
                        <div class="brand-card">
                            <div class="section-icon bg-orange-600"><i class="fa fa-award text-white"></i></div>
                            <h3 class="text-xl font-black uppercase text-zinc-800 mb-2">Course Highlights</h3>
                            <div class="space-y-4">
                                <label for="cms_career_highlight_1" class="sr-only">Career highlight 1</label>
                                <input id="cms_career_highlight_1" type="text" name="career_highlight_1" value="{{ old('career_highlight_1', $settings['career_highlight_1'] ?? '') }}" class="premium-input h-10" placeholder="Highlight 1">
                                <label for="cms_career_highlight_2" class="sr-only">Career highlight 2</label>
                                <input id="cms_career_highlight_2" type="text" name="career_highlight_2" value="{{ old('career_highlight_2', $settings['career_highlight_2'] ?? '') }}" class="premium-input h-10" placeholder="Highlight 2">
                                <label for="cms_career_highlight_3" class="sr-only">Career highlight 3</label>
                                <input id="cms_career_highlight_3" type="text" name="career_highlight_3" value="{{ old('career_highlight_3', $settings['career_highlight_3'] ?? '') }}" class="premium-input h-10" placeholder="Highlight 3">
                                <label for="cms_career_highlight_4" class="sr-only">Career highlight 4</label>
                                <input id="cms_career_highlight_4" type="text" name="career_highlight_4" value="{{ old('career_highlight_4', $settings['career_highlight_4'] ?? '') }}" class="premium-input h-10" placeholder="Highlight 4">
                            </div>
                        </div>
                        <div class="brand-card lg:col-span-2">
                            <div class="section-icon bg-zinc-900"><i class="fa fa-list text-white"></i></div>
                            <h3 class="text-xl font-black uppercase text-zinc-800 mb-2">Full Catalogue Page</h3>
                            <p class="text-sm text-zinc-500 mb-6">Controls the distinct learning-options page at <code>/catalogue</code>.</p>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                @foreach([
                                    'catalogue_meta_title' => 'Search Title',
                                    'catalogue_meta_description' => 'Search Description',
                                    'catalogue_badge' => 'Hero Badge',
                                    'catalogue_title' => 'Hero Title',
                                    'catalogue_description' => 'Hero Description',
                                    'catalogue_services_tagline' => 'Support Areas Tagline',
                                    'catalogue_services_title' => 'Support Areas Title',
                                    'catalogue_categories_tagline' => 'Categories Tagline',
                                    'catalogue_categories_title' => 'Categories Title',
                                    'catalogue_courses_tagline' => 'Courses Tagline',
                                    'catalogue_courses_title' => 'Courses Title',
                                    'catalogue_final_title' => 'Final CTA Title',
                                    'catalogue_final_description' => 'Final CTA Description',
                                ] as $catalogueKey => $catalogueLabel)
                                    <div @class(['md:col-span-2' => str_contains($catalogueKey, 'description')])>
                                        <span class="premium-label">{{ $catalogueLabel }}</span>
                                        @if(str_contains($catalogueKey, 'description'))
                                            <label for="cms_{{ $catalogueKey }}" class="sr-only">{{ \Illuminate\Support\Str::headline($catalogueKey) }}</label>
                                            <textarea id="cms_{{ $catalogueKey }}" name="{{ $catalogueKey }}" rows="3" class="premium-input h-auto py-3">{{ old($catalogueKey, $settings[$catalogueKey] ?? '') }}</textarea>
                                        @else
                                            <label for="cms_{{ $catalogueKey }}" class="sr-only">{{ \Illuminate\Support\Str::headline($catalogueKey) }}</label>
                                            <input id="cms_{{ $catalogueKey }}" type="text" name="{{ $catalogueKey }}" value="{{ old($catalogueKey, $settings[$catalogueKey] ?? '') }}" class="premium-input">
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Page: Blog --}}
                <div id="page-blog" class="page-editor-section" style="display: none;">
                    <div class="brand-card max-w-4xl">
                        <div class="section-icon"><i class="fa fa-pen-nib"></i></div>
                        <h3 class="text-xl font-black uppercase text-zinc-800 mb-6">Blog Header Content</h3>
                        <div class="space-y-6">
                            <div>
                                <label for="cms_blog_title" class="premium-label">Main Title</label>
                                <input id="cms_blog_title" type="text" name="blog_title" value="{{ old('blog_title', $settings['blog_title'] ?? 'Academy Blog') }}" class="premium-input h-12">
                            </div>
                            <div>
                                <label for="editor_blog_subtitle" class="premium-label">Sub-heading (Rich Text)</label>
                                <textarea name="blog_subtitle" id="editor_blog_subtitle" rows="3" data-cms-rich-text class="premium-input h-auto py-3">{{ old('blog_subtitle', $settings['blog_subtitle'] ?? '') }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Page: FAQ --}}
                <div id="page-faq" class="page-editor-section" style="display: none;">
                    <div class="brand-card">
                        <h3 class="text-xl font-black uppercase text-zinc-800 mb-4">FAQ Page Header Content</h3>
                        <div class="border rounded-2xl overflow-hidden">
                            <label for="editor_faq" class="sr-only">Faq page content</label>
                            <textarea name="faq_page_content" id="editor_faq" data-cms-rich-text class="w-full min-h-[300px]">{{ old('faq_page_content', $settings['faq_page_content'] ?? '') }}</textarea>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-6">
                            <div>
                                <label for="cms_faq_btn_text" class="premium-label">Collapsed FAQ Button Text</label>
                                <input id="cms_faq_btn_text" type="text" name="faq_btn_text" value="{{ old('faq_btn_text', $settings['faq_btn_text'] ?? 'Show More FAQs') }}" class="premium-input" placeholder="Show More FAQs">
                            </div>
                            <div>
                                <label for="cms_faq_btn_text_expanded" class="premium-label">Expanded FAQ Button Text</label>
                                <input id="cms_faq_btn_text_expanded" type="text" name="faq_btn_text_expanded" value="{{ old('faq_btn_text_expanded', $settings['faq_btn_text_expanded'] ?? 'Show Fewer FAQs') }}" class="premium-input" placeholder="Show Fewer FAQs">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Page: Contact --}}
                <div id="page-contact" class="page-editor-section" style="display: none;">
                    <div class="brand-card">
                        <h3 class="text-xl font-black uppercase text-zinc-800 mb-4">Contact Page Introductory Text</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                            <div>
                                <label for="cms_contact_header_title" class="premium-label">Page Title</label>
                                <input id="cms_contact_header_title" type="text" name="contact_header_title" value="{{ old('contact_header_title', $settings['contact_header_title'] ?? '') }}" class="premium-input">
                            </div>
                            <div>
                                <label for="cms_contact_header_subtitle" class="premium-label">Page Subtitle</label>
                                <input id="cms_contact_header_subtitle" type="text" name="contact_header_subtitle" value="{{ old('contact_header_subtitle', $settings['contact_header_subtitle'] ?? '') }}" class="premium-input">
                            </div>
                            <div>
                                <label for="cms_contact_intro_title" class="premium-label">Intro Title</label>
                                <input id="cms_contact_intro_title" type="text" name="contact_intro_title" value="{{ old('contact_intro_title', $settings['contact_intro_title'] ?? '') }}" class="premium-input">
                            </div>
                            <div>
                                <label for="cms_contact_form_title" class="premium-label">Form Title</label>
                                <input id="cms_contact_form_title" type="text" name="contact_form_title" value="{{ old('contact_form_title', $settings['contact_form_title'] ?? '') }}" class="premium-input">
                            </div>
                        </div>
                        <div class="border rounded-2xl overflow-hidden">
                            <label for="editor_contact" class="sr-only">Contact page content</label>
                            <textarea name="contact_page_content" id="editor_contact" data-cms-rich-text class="w-full min-h-[300px]">{{ old('contact_page_content', $settings['contact_page_content'] ?? '') }}</textarea>
                        </div>
                        <div class="mt-8 border-t border-zinc-100 pt-8">
                            <h4 class="text-xs font-black uppercase tracking-widest text-zinc-700 mb-2">Form Success Messages</h4>
                            <p class="text-xs text-zinc-500 mb-5">These messages are shown after successful contact, newsletter, and Course Help submissions.</p>
                            <div class="grid grid-cols-1 gap-5">
                                <div>
                                    <label for="cms_contact_success_message" class="premium-label">Contact Form Success Message</label>
                                    <textarea id="cms_contact_success_message" name="contact_success_message" rows="2" maxlength="500" class="premium-input h-auto py-3">{{ old('contact_success_message', $settings['contact_success_message'] ?? '') }}</textarea>
                                    @error('contact_success_message') <p class="text-xs text-red-600 mt-2">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label for="cms_newsletter_success_message" class="premium-label">Newsletter Success Message</label>
                                    <textarea id="cms_newsletter_success_message" name="newsletter_success_message" rows="2" maxlength="500" class="premium-input h-auto py-3">{{ old('newsletter_success_message', $settings['newsletter_success_message'] ?? '') }}</textarea>
                                    @error('newsletter_success_message') <p class="text-xs text-red-600 mt-2">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label for="cms_enroll_success_message" class="premium-label">Course Help Success Message</label>
                                    <textarea id="cms_enroll_success_message" name="enroll_success_message" rows="2" maxlength="500" class="premium-input h-auto py-3">{{ old('enroll_success_message', $settings['enroll_success_message'] ?? '') }}</textarea>
                                    @error('enroll_success_message') <p class="text-xs text-red-600 mt-2">{{ $message }}</p> @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Page: Privacy --}}
                <div id="page-privacy" class="page-editor-section" style="display: none;">
                    <div class="brand-card">
                        <h3 class="text-xl font-black uppercase text-zinc-800 mb-4">Privacy Policy</h3>
                        <div class="border rounded-2xl overflow-hidden">
                            <label for="editor_privacy" class="sr-only">Privacy policy content</label>
                            <textarea name="privacy_policy_content" id="editor_privacy" data-cms-rich-text class="w-full min-h-[400px]">{{ old('privacy_policy_content', $settings['privacy_policy_content'] ?? '') }}</textarea>
                        </div>
                    </div>
                </div>

                {{-- Page: Terms --}}
                <div id="page-terms" class="page-editor-section" style="display: none;">
                    <div class="brand-card">
                        <h3 class="text-xl font-black uppercase text-zinc-800 mb-4">Terms & Conditions</h3>
                        <div class="border rounded-2xl overflow-hidden">
                            <label for="editor_terms" class="sr-only">Terms and conditions content</label>
                            <textarea name="terms_and_conditions_content" id="editor_terms" data-cms-rich-text class="w-full min-h-[400px]">{{ old('terms_and_conditions_content', $settings['terms_and_conditions_content'] ?? '') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            {{-- TAB: CONTACT & SOCIALS --}}
            <div id="tab-contact" class="branding-tab-content space-y-10">
                <div class="guide-box">
                    <div class="guide-title"><i class="fas fa-info-circle"></i> Branding Guide: Connect Hub</div>
                    <p class="guide-text">Keep your institutional contact details updated. **Google Maps:** Paste only the `src` attribute value from the Google Maps iframe share code for best results. **GA ID:** Supports both `G-` and `UA-` formats.</p>
                </div>
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-10">
                    <div class="brand-card">
                        <div class="section-icon bg-emerald-600"><i class="fas fa-phone-alt text-white"></i></div>
                        <h3 class="text-xl font-black uppercase text-zinc-800 mb-2">Connect Hub</h3>
                        <div class="space-y-5">
                            <div>
                                <label for="cms_whatsapp_number" class="premium-label">WhatsApp Hotline</label>
                                <input id="cms_whatsapp_number" type="text" name="whatsapp_number" value="{{ old('whatsapp_number', $settings['whatsapp_number'] ?? '') }}" class="premium-input" placeholder="e.g. 9779856...">
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label for="cms_site_email" class="premium-label">Academy Email <span class="text-[10px] font-bold text-brand-gold uppercase tracking-wider">(Canonical)</span></label>
                                    <input id="cms_site_email" type="email" name="site_email" value="{{ old('site_email', $settings['site_email'] ?? config('goldeneye.official_email', 'contact@goldeneye.edu.np')) }}" class="premium-input bg-zinc-100 text-zinc-500 cursor-not-allowed select-none" readonly title="Canonical official email managed in application configuration">
                                    <p class="text-[10px] text-zinc-400 mt-1">Managed canonically in application configuration (contact@goldeneye.edu.np).</p>
                                </div>
                                <div>
                                    <label for="cms_site_phone" class="premium-label">Phone Number</label>
                                    <input id="cms_site_phone" type="text" name="site_phone" value="{{ old('site_phone', $settings['site_phone'] ?? '') }}" class="premium-input" placeholder="e.g. +977 1 4XXXXXX">
                                </div>
                            </div>
                            <div>
                                <label for="cms_site_address" class="premium-label">Physical Address</label>
                                <input id="cms_site_address" type="text" name="site_address" value="{{ old('site_address', $settings['site_address'] ?? '') }}" class="premium-input" placeholder="e.g. Putalisadak, Kathmandu">
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                @if($isAdmin)
                                <div>
                                    <label for="cms_opening_hours" class="premium-label">Opening Hours</label>
                                    <input id="cms_opening_hours" type="text" name="opening_hours" value="{{ old('opening_hours', $settings['opening_hours'] ?? '') }}" class="premium-input" placeholder="e.g. Sun-Fri, 7AM-6PM">
                                </div>
                                <div>
                                    <label for="cms_geo_latitude" class="premium-label">Geo Latitude</label>
                                    <input id="cms_geo_latitude" type="text" name="geo_latitude" value="{{ old('geo_latitude', $settings['geo_latitude'] ?? '') }}" class="premium-input text-xs" placeholder="e.g. 28.2163">
                                </div>
                                <div>
                                    <label for="cms_geo_longitude" class="premium-label">Geo Longitude</label>
                                    <input id="cms_geo_longitude" type="text" name="geo_longitude" value="{{ old('geo_longitude', $settings['geo_longitude'] ?? '') }}" class="premium-input text-xs" placeholder="e.g. 83.9823">
                                </div>
                                <div>
                                    <label for="cms_google_maps_embed" class="premium-label">Maps Embed URL (src only)</label>
                                    <input id="cms_google_maps_embed" type="text" name="google_maps_embed" value="{{ old('google_maps_embed', $settings['google_maps_embed'] ?? '') }}" class="premium-input" placeholder="https://google.com/maps/embed?...">
                                </div>
                                @else
                                <div class="col-span-2">
                                    <label for="cms_opening_hours" class="premium-label">Opening Hours</label>
                                    <input id="cms_opening_hours" type="text" name="opening_hours" value="{{ old('opening_hours', $settings['opening_hours'] ?? '') }}" class="premium-input" placeholder="e.g. Sun-Fri, 7AM-6PM">
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="brand-card">
                        <div class="section-icon bg-blue-600"><i class="fa fa-fingerprint text-white"></i></div>
                        <h3 class="text-xl font-black uppercase text-zinc-800 mb-2">Digital Footprint</h3>
                        <div class="space-y-6">
                            @if($isAdmin)
                            <div>
                                <label for="cms_google_analytics_id" class="premium-label text-blue-600">Google Analytics ID</label>
                                <input id="cms_google_analytics_id" type="text" name="google_analytics_id" value="{{ old('google_analytics_id', $settings['google_analytics_id'] ?? '') }}" class="premium-input bg-zinc-50 border-dashed" placeholder="G-XXXXXXXXXX">
                            </div>
                            @endif
                            <div>
                                <label for="meta_keywords" class="premium-label">Meta Keywords</label>
                                <textarea name="meta_keywords" id="meta_keywords" rows="2" class="premium-input h-auto py-3">{{ old('meta_keywords', $settings['meta_keywords'] ?? '') }}</textarea>
                            </div>
                            <div>
                                <label for="meta_description" class="premium-label">Meta Description</label>
                                <textarea name="meta_description" id="meta_description" rows="3" class="premium-input h-auto py-3">{{ old('meta_description', $settings['meta_description'] ?? '') }}</textarea>
                            </div>
                            <div>
                                <label for="cms_footer_newsletter_desc" class="premium-label">Footer Newsletter Description</label>
                                <input id="cms_footer_newsletter_desc" type="text" name="footer_newsletter_desc" value="{{ old('footer_newsletter_desc', $settings['footer_newsletter_desc'] ?? '') }}" class="premium-input" placeholder="e.g. Sign up for career insights...">
                            </div>
                            <div>
                                <label for="editor_footer_bio" class="premium-label">Footer Bio / Summary (Rich Text)</label>
                                <textarea name="footer_about_text" id="editor_footer_bio" rows="3" data-cms-rich-text class="premium-input h-auto py-3">{{ old('footer_about_text', $settings['footer_about_text'] ?? '') }}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="brand-card lg:col-span-2">
                        <h3 class="text-xs font-black uppercase text-zinc-400 mb-6">Social Connections</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @foreach(['facebook', 'instagram', 'linkedin', 'youtube', 'tiktok'] as $plat)
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-10 rounded-lg bg-zinc-100 flex items-center justify-center shrink-0"><i class="fab fa-{{ $plat }}"></i></div>
                                    <label for="cms_{{ $plat }}_url" class="sr-only">{{ ucfirst($plat) }} URL</label>
                                    <input id="cms_{{ $plat }}_url" type="url" name="{{ $plat }}_url" value="{{ old($plat.'_url', $settings[$plat.'_url'] ?? '') }}" class="premium-input" placeholder="{{ ucfirst($plat) }} URL">
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="brand-card lg:col-span-2">
                        <div class="section-icon bg-zinc-900"><i class="fab fa-google text-white"></i></div>
                        <h3 class="text-xl font-black uppercase text-zinc-800 mb-2">External Review Proof</h3>
                        <p class="text-sm text-zinc-500 mb-8">Add a verified Google Business Profile link or a review screenshot so public trust sections can show external proof without fake rating claims.</p>
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                            <div>
                                <label for="cms_google_business_profile_url" class="premium-label">Google Business Profile URL</label>
                                <input id="cms_google_business_profile_url" type="url" name="google_business_profile_url" value="{{ old('google_business_profile_url', $settings['google_business_profile_url'] ?? '') }}" class="premium-input" placeholder="https://g.page/r/...">
                            </div>
                            <div>
                                <span class="premium-label">Review Screenshot Path</span>
                                <div class="flex gap-2">
                                    <label for="input_external_review_screenshot" class="sr-only">External review screenshot path</label>
                                    <input type="text" name="external_review_screenshot_path" id="input_external_review_screenshot" value="{{ old('external_review_screenshot_path', \App\Support\BrandingPresentation::selectionValue($settings['external_review_screenshot'] ?? '')) }}" class="premium-input flex-1" placeholder="site/img/reviews/google-review.png">
                                    <button type="button" onclick="openPicker('input_external_review_screenshot')" class="bg-zinc-800 text-[#C5A059] px-4 rounded-xl text-[9px] font-black uppercase hover:bg-[#C5A059] hover:text-white transition-all whitespace-nowrap">
                                        <i class="fa fa-images"></i>
                                    </button>
                                </div>
                                <label for="cms_external_review_screenshot" class="sr-only">External review screenshot</label>
                                <input id="cms_external_review_screenshot" type="file" name="external_review_screenshot" class="text-xs mt-3">
                                @error('external_review_screenshot_path') <p class="text-xs text-red-600 mt-2">{{ $message }}</p> @enderror
                                @if(filled($settings['external_review_screenshot'] ?? null))
                                    <label class="inline-flex items-center gap-2 text-xs font-bold text-red-700 mt-3">
                                        <input type="checkbox" name="remove_external_review_screenshot" value="1" @checked(old('remove_external_review_screenshot')) class="rounded border-red-300 text-red-600 focus:ring-red-500">
                                        Remove current review screenshot
                                    </label>
                                @endif
                            </div>
                            <div class="lg:col-span-2">
                                <label for="cms_external_review_proof_note" class="premium-label">Public Review Proof Note</label>
                                <textarea id="cms_external_review_proof_note" name="external_review_proof_note" rows="3" class="premium-input h-auto py-3" placeholder="Explain how students or parents can verify reviews.">{{ old('external_review_proof_note', $settings['external_review_proof_note'] ?? '') }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- TAB: MARKETING --}}
            <div id="tab-marketing" class="branding-tab-content space-y-10">
                <div class="guide-box">
                    <div class="guide-title"><i class="fas fa-info-circle"></i> Branding Guide: Marketing Tools</div>
                    <p class="guide-text">The **Main Campaign Popup** below is the existing image-led campaign popup. Popup-style notices and the top announcement bar are managed separately under **Notices**. The **Sticky Conversion Bar** remains the fixed inquiry prompt.</p>
                </div>
                <div class="brand-card max-w-4xl bg-orange-50/30 border-orange-100">
                    <div class="flex items-center gap-4 mb-8">
                        <div class="p-3 bg-zinc-950 text-[#C5A059] rounded-2xl"><i class="fa fa-bullhorn"></i></div>
                        <h3 class="text-xl font-black uppercase text-zinc-800">Main Campaign Popup & Sticky Conversion</h3>
                    </div>
                    @if($activeNoticePopup)
                        <div class="mb-8 rounded-2xl border border-amber-300 bg-amber-50 p-5 text-sm text-amber-950" role="status">
                            <p class="font-black uppercase tracking-wide">Main Campaign Popup is currently overridden</p>
                            <p class="mt-2">The active popup notice “{{ $activeNoticePopup->title }}” currently occupies the public popup surface. Disable it or change its display style under Notices to return authority to this campaign popup.</p>
                            <a href="{{ route('admin.notices.edit', $activeNoticePopup) }}" class="mt-3 inline-flex font-black underline">Manage overriding notice</a>
                        </div>
                    @else
                        <div class="mb-8 rounded-2xl border border-emerald-200 bg-emerald-50 p-5 text-sm text-emerald-900" role="status">
                            No active popup-style Notice is overriding the Main Campaign Popup.
                        </div>
                    @endif
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                        <div class="space-y-6">
                            <div>
                                <label for="cms_popup_status" class="premium-label">Visibility Status</label>
                                <select id="cms_popup_status" name="popup_status" class="premium-input font-black uppercase">
                                    <option value="active" @selected(old('popup_status', $settings['popup_status'] ?? '') === 'active')>ACTIVE</option>
                                    <option value="inactive" @selected(old('popup_status', $settings['popup_status'] ?? '') === 'inactive')>HIDDEN</option>
                                </select>
                            </div>
                            <div>
                                <span class="premium-label">Graphic Asset</span>
                                <div class="aspect-square bg-white rounded-2xl border-4 border-white shadow-sm overflow-hidden mb-4">
                                    <img src="{{ \App\Support\BrandingPresentation::url($settings['popup_image'] ?? null, 'site/img/carousel-1.png') }}" class="w-full h-full object-cover">
                                </div>
                                <div class="flex gap-2">
                                    <label for="input_popup_image" class="sr-only">Popup image path</label>
                                    <input type="text" name="popup_image_path" id="input_popup_image" value="{{ old('popup_image_path', \App\Support\BrandingPresentation::selectionValue($settings['popup_image'] ?? '')) }}" class="premium-input h-10 text-xs flex-1">
                                    <button type="button" onclick="openPicker('input_popup_image')" class="bg-zinc-800 text-[#C5A059] px-3 rounded-xl text-[9px] font-black uppercase">Pick</button>
                                </div>
                                <label for="cms_popup_image" class="sr-only">Popup image</label>
                                <input id="cms_popup_image" type="file" name="popup_image" accept="image/*" class="text-xs mt-3">
                                @error('popup_image_path') <p class="text-xs text-red-600 mt-2">{{ $message }}</p> @enderror
                                @if(filled($settings['popup_image'] ?? null))
                                    <label class="inline-flex items-center gap-2 text-xs font-bold text-red-700 mt-3">
                                        <input type="checkbox" name="remove_popup_image" value="1" @checked(old('remove_popup_image')) class="rounded border-red-300 text-red-600 focus:ring-red-500">
                                        Remove saved popup image and use the safe fallback
                                    </label>
                                @endif
                            </div>
                        </div>

                        <div class="md:col-span-2 space-y-6">
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label for="cms_popup_title" class="premium-label">Notice Title</label>
                                    <input id="cms_popup_title" type="text" name="popup_title" value="{{ old('popup_title', $settings['popup_title'] ?? '') }}" class="premium-input">
                                </div>
                                <div>
                                    <label for="cms_popup_button_text" class="premium-label">Button Text</label>
                                    <input id="cms_popup_button_text" type="text" name="popup_button_text" value="{{ old('popup_button_text', $settings['popup_button_text'] ?? '') }}" class="premium-input">
                                </div>
                            </div>
                            <div>
                                <label for="cms_popup_register_link" class="premium-label">Link</label>
                                <input id="cms_popup_register_link" type="text" name="popup_register_link" value="{{ old('popup_register_link', $settings['popup_register_link'] ?? '') }}" class="premium-input">
                            </div>
                            <div>
                                <label for="cms_popup_subtitle" class="premium-label">Subtitle (Marketing Copy)</label>
                                <textarea id="cms_popup_subtitle" name="popup_subtitle" rows="3" class="premium-input h-auto py-3">{{ old('popup_subtitle', $settings['popup_subtitle'] ?? '') }}</textarea>
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label for="cms_notice_badge_text" class="premium-label">Notice Badge</label>
                                    <input id="cms_notice_badge_text" type="text" name="notice_badge_text" value="{{ old('notice_badge_text', $settings['notice_badge_text'] ?? 'Important Intake') }}" class="premium-input h-10">
                                </div>
                                <div>
                                    <label for="cms_notice_dismiss_text" class="premium-label">Dismiss Label</label>
                                    <input id="cms_notice_dismiss_text" type="text" name="notice_dismiss_text" value="{{ old('notice_dismiss_text', $settings['notice_dismiss_text'] ?? 'Dismiss') }}" class="premium-input h-10">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-10 pt-10 border-t border-orange-100 grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div>
                            <h4 class="text-xs font-black uppercase text-orange-900 mb-6">Sticky Conversion Bar</h4>
                            <div class="space-y-4">
                                <label for="cms_sticky_cta_badge" class="sr-only">Sticky cta badge</label>
                                <input id="cms_sticky_cta_badge" type="text" name="sticky_cta_badge" value="{{ old('sticky_cta_badge', $settings['sticky_cta_badge'] ?? '') }}" class="premium-input" placeholder="Badge (e.g. New Intake)">
                                <label for="cms_sticky_cta_text" class="sr-only">Sticky cta text</label>
                                <input id="cms_sticky_cta_text" type="text" name="sticky_cta_text" value="{{ old('sticky_cta_text', $settings['sticky_cta_text'] ?? '') }}" class="premium-input" placeholder="Button Text">
                                <label for="cms_sticky_cta_desc" class="sr-only">Sticky cta desc</label>
                                <input id="cms_sticky_cta_desc" type="text" name="sticky_cta_desc" value="{{ old('sticky_cta_desc', $settings['sticky_cta_desc'] ?? '') }}" class="premium-input" placeholder="Brief Description">
                            </div>
                        </div>
                        @if($isAdmin)
                        <div>
                            <h4 class="text-xs font-black uppercase text-orange-900 mb-6">Security (reCAPTCHA)</h4>
                            @php($recaptchaStatus = \App\Support\Recaptcha::status())
                            @if($recaptchaStatus === \App\Support\Recaptcha::Enabled)
                                <p class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-2 text-xs font-bold text-emerald-800">
                                    Active: both reCAPTCHA keys are configured.
                                </p>
                            @elseif($recaptchaStatus === \App\Support\Recaptcha::Misconfigured)
                                <p class="mb-4 rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-xs font-bold text-red-800" role="alert">
                                    Configuration incomplete: the deployment readiness check will fail and production submissions fail closed.
                                </p>
                            @else
                                <p class="mb-4 rounded-lg border border-neutral-200 bg-neutral-50 px-3 py-2 text-xs font-bold text-neutral-700">
                                    Disabled: configure RECAPTCHA_SITE_KEY and RECAPTCHA_SECRET_KEY in the deployment environment.
                                </p>
                            @endif
                            <p class="helper-text">Credentials are environment-managed and are never displayed or saved by the CMS.</p>
                        </div>
                        <div>
                            <h4 class="text-xs font-black uppercase text-orange-900 mb-6">System Constraints</h4>
                            <div class="space-y-4">
                                <label for="cms_image_size_limit" class="premium-label">Global Image Upload Limit (KB)</label>
                                <input id="cms_image_size_limit" type="number" name="image_size_limit" value="{{ old('image_size_limit', $settings['image_size_limit'] ?? '2048') }}" class="premium-input text-xs" placeholder="Default: 2048">
                                <p class="helper-text">Applies to all modules (Courses, Blog, etc.). Recommended: 1024-2048 KB.</p>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- TAB: VAULT --}}
            <div id="tab-vault" class="branding-tab-content space-y-10">
                <div class="guide-box bg-zinc-900 border-zinc-800">
                    <div class="guide-title text-[#C5A059]"><i class="fas fa-info-circle"></i> Branding Guide: Media Vault</div>
                    @if(config('goldeneye.phase_iv_media_vault'))
                        <p class="guide-text text-zinc-400">Choose images for primary image fields. New uploads stay private until used by website content. Removing an image from this library preserves referenced and held copies; cleanup happens later. Existing public artwork is retained. Rich text uses existing public images.</p>
                    @else
                        <p class="guide-text text-zinc-400">This is your central storage. Assets marked as **"Active"** are currently linked to a model or branding field. **"Unused"** assets can be safely purged to save server space. You can **"Pick"** assets from here when editing other branding tabs.</p>
                    @endif
                </div>
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 bg-zinc-900 p-8 rounded-[32px] text-white">
                    <div class="flex-1">
                       <h3 class="text-2xl font-black uppercase tracking-tight text-[#C5A059]">Global Media Library</h3>
                       <p class="text-sm text-zinc-400 font-medium">Select or manage assets for your branding fields.</p>
                       <div class="mt-4 relative max-w-md">
                           <i class="fa fa-search absolute left-4 top-1/2 -translate-y-1/2 text-zinc-500"></i>
                           <input type="text" id="vaultSearch" aria-label="Filter media library images" onkeyup="filterVault()" placeholder="Filter assets..." class="w-full bg-zinc-800 border-zinc-700 rounded-xl py-3 pl-12 text-xs text-white">
                       </div>
                    </div>
                    <div class="flex items-center gap-4">
                        @if($isAdmin)
                            <button form="brandingPurgeForm" type="submit" @disabled(config('goldeneye.phase_iv_media_vault') && collect($images)->where('managed', true)->where('is_unused', true)->isEmpty()) class="px-6 py-4 rounded-2xl bg-red-50 text-red-600 border border-red-100 font-black uppercase text-[10px] hover:bg-red-600 hover:text-white transition-all disabled:opacity-50 disabled:cursor-not-allowed">
                                <i class="fa fa-broom mr-2"></i> {{ config('goldeneye.phase_iv_media_vault') ? 'Remove unused library images' : 'Permanently Delete Unused' }}
                            </button>
                        @endif
                        <label class="cursor-pointer bg-[#C5A059] text-[#050C1C] px-10 py-4 rounded-2xl font-black uppercase text-xs hover:bg-white transition-all flex items-center gap-3 shadow-xl focus-within:ring-2 focus-within:ring-brand-gold focus-within:ring-offset-2">
                            <i class="fa fa-cloud-upload-alt text-lg"></i> Upload
                            <input form="brandingAssetUploadForm" type="file" name="image" accept="image/jpeg,image/png,image/gif,image/webp" class="sr-only" onchange="document.getElementById('brandingAssetUploadForm').requestSubmit()">
                        </label>
                    </div>
                </div>

                @if(config('goldeneye.phase_iv_media_vault'))
                    <div id="vaultReplacePanel" class="hidden rounded-2xl border border-amber-200 bg-amber-50 p-5 space-y-3">
                        <p id="vaultReplaceDescription" class="text-sm font-bold text-zinc-800"></p>
                        <p class="text-xs text-zinc-600">Replace the matching primary images across the listed website sections. Embedded images and existing held copies stay unchanged.</p>
                        <label for="cms_image" class="sr-only">Replacement image</label>
                        <input id="cms_image" form="brandingVaultReplaceForm" type="file" name="image" accept="image/jpeg,image/png,image/gif,image/webp" required>
                        <button form="brandingVaultReplaceForm" type="submit" class="rounded-xl bg-zinc-900 px-5 py-3 text-xs font-bold text-white">Confirm replacement</button>
                    </div>
                @endif
                <div class="brand-hub-grid" id="vaultGrid">
                @forelse($images as $image)
                    <div class="vault-asset-card bg-white border rounded-[24px] overflow-hidden flex flex-col shadow-sm group border-zinc-100" data-name="{{ strtolower($image['name']) }}">
                        <div class="h-48 bg-zinc-50 relative overflow-hidden">
                            <img src="{{ $image['url'] ?? asset($image['path']) }}" class="w-full h-full object-contain p-4 group-hover:scale-105 transition-transform">
                            <div class="absolute inset-0 bg-black/70 opacity-0 group-hover:opacity-100 transition-opacity flex flex-col items-center justify-center p-4 text-center space-y-2">
                                <button type="button" onclick="selectAsset(@js($image['path']), @js($image['url'] ?? asset($image['path'])))" class="vault-select-btn hidden w-full py-2 bg-emerald-500 text-white text-[9px] font-black uppercase rounded-lg">Select File</button>
                                <button type="button" onclick="copyToClipboard(@js($image['path']), this)" class="px-3 py-1 bg-white/10 text-white text-[8px] font-black uppercase rounded-lg border border-white/20">Copy Path</button>
                            </div>
                        </div>
                        <div class="p-4 border-t border-zinc-50 flex-grow">
                            <p class="text-[10px] font-black uppercase text-zinc-800 truncate">{{ $image['name'] }}</p>
                            @if(config('goldeneye.phase_iv_media_vault'))
                                <p class="mt-2 text-xs text-zinc-500">{{ implode(', ', $image['uses'] ?? []) ?: 'No website content references' }}</p>
                                @if($isAdmin)
                                    <div class="mt-3 flex flex-wrap gap-2">
                                        <button type="button" onclick="replaceVaultAsset(@js($image['path']))" class="rounded-lg border border-zinc-200 px-3 py-2 text-xs font-bold">Replace</button>
                                        @if($image['managed'] ?? false)
                                            <button type="button" onclick="removeVaultAsset(@js($image['path']), @js($image['version']))" class="rounded-lg border border-red-200 px-3 py-2 text-xs font-bold text-red-700">Remove from library</button>
                                        @else
                                            <span class="self-center text-xs text-zinc-500">Public artwork retained</span>
                                        @endif
                                    </div>
                                @endif
                            @endif
                            <div class="flex justify-between items-center mt-2">
                                <span class="text-[8px] font-black uppercase {{ $image['is_unused'] ? 'text-amber-500' : 'text-emerald-500' }}">{{ $image['is_unused'] ? 'Unused' : 'Active' }}</span>
                                <span class="text-[8px] text-zinc-400 font-bold uppercase">{{ $image['size'] }}</span>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-20 text-center bg-zinc-50 rounded-[32px] border-2 border-dashed border-zinc-100 text-zinc-400 font-black uppercase text-xs">No Assets Found</div>
                @endforelse
                </div>
            </div>

            {{-- Floating Save Button --}}
            <button form="brandingForm" type="submit" id="brandingSubmitBtn" class="fixed bottom-10 right-10 z-50 bg-brand-dark text-brand-gold px-10 py-5 rounded-[24px] text-xs font-black uppercase tracking-[3px] shadow-2xl hover:scale-105 transition-all flex items-center gap-3 border-2 border-brand-gold/20 group">
                <i class="fa fa-save text-lg group-hover:rotate-12 transition-transform"></i>
                <span>Save Content</span>
            </button>
        </form>

        @if($isAdmin)
            <form id="brandingPurgeForm" action="{{ route('admin.branding.asset.purge') }}" method="POST" onsubmit="return confirm(@js(config('goldeneye.phase_iv_media_vault') ? 'Remove up to 25 unused private images from library selection? Referenced and held bytes remain protected.' : 'Permanently delete every unused media asset? This cannot be undone.'))">
                @csrf
                @if(config('goldeneye.phase_iv_media_vault'))
                    <input type="hidden" name="mutation_id" value="{{ old('mutation_id', (string) \Illuminate\Support\Str::uuid()) }}">
                    <input type="hidden" name="mutation_scope" value="media-vault/v1">
                    @foreach(collect($images)->where('managed', true)->where('is_unused', true)->take(25) as $unusedImage)
                        <input type="hidden" name="versions[{{ $unusedImage['path'] }}]" value="{{ $unusedImage['version'] }}">
                    @endforeach
                @endif
            </form>
        @endif
        <form id="brandingAssetUploadForm" action="{{ route('admin.branding.asset.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @if(config('goldeneye.phase_iv_media_vault'))
                <input type="hidden" name="mutation_id" value="{{ old('mutation_id', (string) \Illuminate\Support\Str::uuid()) }}">
                <input type="hidden" name="mutation_scope" value="media-vault/v1">
            @endif
        </form>
        @if(config('goldeneye.phase_iv_media_vault'))
            <form id="brandingVaultReplaceForm" action="{{ route('admin.branding.asset.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="mutation_id" value="{{ old('mutation_id', (string) \Illuminate\Support\Str::uuid()) }}">
                <input type="hidden" name="mutation_scope" value="media-vault/v1">
                <input type="hidden" name="replace_path"><input type="hidden" name="expected">
            </form>
            <form id="brandingVaultRemoveForm" action="{{ route('admin.branding.asset.destroy') }}" method="POST">
                @csrf @method('DELETE')
                <input type="hidden" name="mutation_id" value="{{ old('mutation_id', (string) \Illuminate\Support\Str::uuid()) }}">
                <input type="hidden" name="mutation_scope" value="media-vault/v1">
                <input type="hidden" name="path"><input type="hidden" name="expected">
            </form>
        @endif
    </div>

    <script>
        window.GoldenEyeBranding = window.GoldenEyeBranding || {
            activePickerInput: null,
            initialized: false,
        };

        window.filterVault = function () {
            const q = document.getElementById('vaultSearch').value.toLowerCase();
            document.querySelectorAll('.vault-asset-card').forEach(card => {
                const name = card.getAttribute('data-name');
                card.style.display = name.includes(q) ? 'flex' : 'none';
            });
        };

        window.openPicker = function (inputId) {
            window.GoldenEyeBranding.activePickerInput = inputId;
            switchTab('vault');
            document.querySelectorAll('.vault-select-btn').forEach(b => {
                b.style.display = 'block';
                b.classList.remove('hidden');
            });
        };

        window.selectAsset = function (path, previewUrl = null) {
            if (window.GoldenEyeBranding.activePickerInput) {
                const input = document.getElementById(window.GoldenEyeBranding.activePickerInput);
                if (input) {
                    input.value = path;
                    const parent = input.closest('.brand-card, .grid, .group');
                    if (parent) {
                        const img = parent.querySelector('img');
                        if (img) {
                            // Fix: Use absolute-style path relative to project root
                            const baseUrl = "{{ asset('') }}".replace(/\/$/, '');
                            img.src = previewUrl || baseUrl + '/' + path.replace(/^\//, '');
                        }
                    }
                }
                window.GoldenEyeBranding.activePickerInput = null;
                switchTab(window.lastActiveTabBeforePicker || 'visuals');
                document.querySelectorAll('.vault-select-btn').forEach(b => b.style.display = 'none');
            }
        };

        window.replaceVaultAsset = async function (path) {
            try {
                const url = new URL(@js(route('admin.media.selection')));
                url.searchParams.set('path', path);
                const response = await fetch(url, {headers: {'Accept': 'application/json'}});
                if (!response.ok) throw new Error('Unavailable');
                const result = await response.json();
                const form = document.getElementById('brandingVaultReplaceForm');
                form.elements.replace_path.value = path;
                form.elements.expected.value = result.version;
                document.getElementById('vaultReplaceDescription').textContent = 'Replace: ' + path;
                document.getElementById('vaultReplacePanel').classList.remove('hidden');
            } catch (error) { window.alert('Reload the media library before replacing this image.'); }
        };
        window.removeVaultAsset = function (path, version) {
            if (!window.confirm('Remove this image from library selection? Existing website references and held copies remain available.')) return;
            const form = document.getElementById('brandingVaultRemoveForm');
            form.elements.path.value = path; form.elements.expected.value = version;
            form.requestSubmit();
        };

        window.switchTab = function (tabId) {
            if (tabId !== 'vault') window.lastActiveTabBeforePicker = tabId;

            document.querySelectorAll('.branding-tab-content').forEach(t => {
                t.style.display = 'none';
                t.classList.remove('active');
            });
            document.querySelectorAll('.brand-hub-tabs button').forEach(b => b.classList.remove('active'));
            
            const target = document.getElementById('tab-' + tabId);
            const btn = document.getElementById('tabBtn-' + tabId);

            if (target) {
                target.style.display = 'block';
                target.classList.add('active');
            }
            if (btn) btn.classList.add('active');
            
            localStorage.setItem('activeBrandingTab', tabId);

            if (tabId === 'content') {
                const activePage = localStorage.getItem('activePageEditor') || 'page-home-about';
                switchPageEditor(activePage, false); 
                setTimeout(() => window.GoldenEyeRichTextEditor?.initialize(document.getElementById(activePage)), 200);
            } else {
                setTimeout(() => window.GoldenEyeRichTextEditor?.initialize(target), 200);
            }
        };

        window.switchPageEditor = function (pageId, shouldInit = true) {
            document.querySelectorAll('.page-editor-section').forEach(s => s.style.display = 'none');
            const target = document.getElementById(pageId);
            if (target) target.style.display = 'block';
            
            localStorage.setItem('activePageEditor', pageId);
            if (shouldInit) setTimeout(() => window.GoldenEyeRichTextEditor?.initialize(target), 150);

            const previewBtn = document.getElementById('pagePreviewBtn');
            const routes = {
                'page-home-sections': '{{ route("home") }}',
                'page-audience-pages': '{{ route("for-students") }}',
                'page-home-about': '{{ route("home") }}',
                'page-about-full': '{{ route("about") }}',
                'page-courses': '{{ route("courses") }}',
                'page-blog': '{{ route("blog") }}',
                'page-faq': '{{ route("faq") }}',
                'page-contact': '{{ route("contact") }}',
                'page-privacy': '{{ route("privacy-policy") }}',
                'page-terms': '{{ route("terms-and-conditions") }}'
            };
            if (previewBtn && routes[pageId]) previewBtn.href = routes[pageId];
        };

        window.copyToClipboard = function (text, btn) {
            navigator.clipboard.writeText(text).then(() => {
                const old = btn.innerText;
                btn.innerText = 'Copied!';
                setTimeout(() => btn.innerText = old, 2000);
            });
        };

        window.initBrandingHub = function () {
            const firstErrorField = @json($errors->keys()[0] ?? null);
            if (firstErrorField) {
                const field = document.querySelector(`[name="${CSS.escape(firstErrorField)}"]`);
                const tab = field?.closest('.branding-tab-content');
                if (tab) {
                    switchTab(tab.id.replace('tab-', ''));
                    const page = field.closest('.page-editor-section');
                    if (page) {
                        const selector = document.getElementById('pageEditorSelector');
                        if (selector) selector.value = page.id;
                        switchPageEditor(page.id);
                    }
                    field.id ||= `branding-error-${firstErrorField.replace(/[^a-zA-Z0-9_-]/g, '-')}`;
                    field.focus({ preventScroll: true });
                    field.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    return;
                }
            }

            const lastTab = localStorage.getItem('activeBrandingTab') || 'visuals';
            switchTab(lastTab);
            const lastPage = localStorage.getItem('activePageEditor') || 'page-home-about';
            const sel = document.getElementById('pageEditorSelector');
            if (sel) { sel.value = lastPage; switchPageEditor(lastPage); }
        };

        if (! window.GoldenEyeBranding.initialized) {
            document.addEventListener('DOMContentLoaded', initBrandingHub);
            document.addEventListener('livewire:navigated', initBrandingHub);
            window.GoldenEyeBranding.initialized = true;
        }

        initBrandingHub();
    </script>
</x-layouts::app>
