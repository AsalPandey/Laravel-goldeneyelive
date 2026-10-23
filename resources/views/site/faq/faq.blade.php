@extends('site.layout.app')

@section('page_title', $settings['faq_header_title'] ?? 'Golden Eye Academy FAQs')
@section('meta_description', 'Read answers about Golden Eye Academy courses, fees, class timing, enrollment, and learning support in Pokhara.')

@section('content')
    @php
        $faqGuidanceUrl = route('join-now', [
            'course' => 'undecided',
            'selected_course' => 'undecided',
            'source_page' => 'faq',
            'source_section' => 'faq-lead-block',
            'inquiry_intent' => 'course_guidance',
        ]);
        $faqButtonText = filled($settings['faq_btn_text'] ?? null)
            ? trim((string) $settings['faq_btn_text'])
            : 'Show More FAQs';
        $faqButtonTextExpanded = filled($settings['faq_btn_text_expanded'] ?? null)
            ? trim((string) $settings['faq_btn_text_expanded'])
            : 'Show Fewer FAQs';
    @endphp

    {{-- Advanced FAQ Schema for AEO --}}
    <script type="application/ld+json">
    {
      "@@context": "https://schema.org",
      "@@type": "FAQPage",
      "mainEntity": [
        @foreach($faqs as $faq)
        @if(is_object($faq))
        {
          "@@type": "Question",
          "name": @json(strip_tags($faq->question)),
          "acceptedAnswer": {
            "@@type": "Answer",
            "text": @json(strip_tags($faq->answer))
          }
        }{{ !$loop->last ? ',' : '' }}
        @endif
        @endforeach
      ]
    }
    </script>
    
    <!-- Header Start -->
    <div class="container-fluid page-header py-4 mb-4 wow fadeIn" data-wow-delay="0.1s" style="background: linear-gradient(rgba(5, 12, 28, 0.85), rgba(5, 12, 28, 0.85)), url('{{ \App\Support\BrandingPresentation::url($settings['hero_image'] ?? null, 'site/img/carousel-1.png') }}'); background-size: cover; background-position: center;">
        <div class="container py-4 text-center">
            <h1 class="font-black text-white animated slideInDown uppercase tracking-tighter" style="font-size: clamp(1.6rem, 3.5vw, 2.5rem); line-height: 1;">{{ $settings['faq_header_title'] ?? 'Frequently Asked Questions' }}</h1>
            <p class="text-brand-gold fw-black uppercase tracking-[0.3em] mb-4 animated fadeIn" style="font-size: 10px;">Common Questions</p>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center mb-0">
                    <li class="breadcrumb-item"><a class="text-white opacity-50" href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item text-brand-gold active font-bold uppercase" aria-current="page">FAQ</li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- Header End -->

    <!-- FAQs Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="text-center wow fadeInUp mb-12" data-wow-delay="0.1s">
                <div class="d-flex align-items-center justify-content-center gap-3 mb-4">
                    <div style="width: 40px; height: 2px; background: var(--brand-gold);"></div>
                    <span class="text-brand-gold-accessible font-black uppercase tracking-[0.25em]" style="font-size: 11px;">Admissions & Support</span>
                    <div style="width: 40px; height: 2px; background: var(--brand-gold);"></div>
                </div>
                <h2 class="h3 fw-black text-brand-dark uppercase tracking-tighter">Frequently Asked <span class="text-brand-gold-accessible">Questions</span></h2>
            </div>

            @if(isset($settings['faq_page_content']) && !empty($settings['faq_page_content']))
                <div class="row justify-content-center mb-12">
                    <div class="col-lg-10">
                        <div class="premium-card p-4 p-lg-6 border border-zinc-100 bg-zinc-50/50 italic text-zinc-600 leading-relaxed border-start-4 border-l-brand-gold rounded-r-2xl shadow-sm" style="font-size: 14px;">
                            @sanitize($settings['faq_page_content'])
                        </div>
                    </div>
                </div>
            @endif

            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="accordion" id="faqAccordion">
                        @foreach ($faqs as $index => $faq)
                            @if($index === 10)
                                <div id="additionalFaqs" hidden>
                            @endif
                            @if(is_object($faq))
                            <div class="faq-premium-item mb-4" id="faq-{{ $faq->id }}">
                                <h2 class="accordion-header" id="faqHeading{{ $index }}">
                                    <button class="faq-premium-btn {{ $index != 0 ? 'collapsed' : '' }} rounded-xl shadow-sm hover:shadow-md transition-all py-3 px-4" 
                                            type="button" 
                                            data-bs-toggle="collapse" 
                                            data-bs-target="#collapse{{ $index }}" 
                                            aria-expanded="{{ $index == 0 ? 'true' : 'false' }}"
                                            aria-controls="collapse{{ $index }}"
                                            style="font-size: 14px;">
                                        <span class="font-black tracking-tight">{{ $faq->question }}</span>
                                        <i class="fas fa-plus text-[11px] transition-transform duration-300" aria-hidden="true"></i>
                                    </button>
                                </h2>
                                <div id="collapse{{ $index }}" class="accordion-collapse collapse {{ $index == 0 ? 'show' : '' }}" data-bs-parent="#faqAccordion" aria-labelledby="faqHeading{{ $index }}">
                                    <div class="faq-premium-body bg-zinc-50/50 p-4 rounded-b-xl border-x border-b border-zinc-100">
                                        @sanitize($faq->answer)
                                    </div>
                                </div>
                            </div>
                            @endif
                        @endforeach
                        @if (is_countable($faqs) && count($faqs) > 10)
                                </div>
                        @endif
                    </div>

                    @if (is_countable($faqs) && count($faqs) > 10)
                        <div class="flex justify-center mt-10">
                            <button id="readMoreBtn" type="button" aria-expanded="false" aria-controls="additionalFaqs" data-collapsed-label="{{ $faqButtonText }}" data-expanded-label="{{ $faqButtonTextExpanded }}" class="btn btn-primary px-5 py-3 rounded-xl font-black uppercase tracking-widest shadow-xl hover:scale-105 transition-all" style="font-size: 11px;">
                                <i class="fa fa-chevron-down me-2" aria-hidden="true"></i>
                                <span>{{ $faqButtonText }}</span>
                            </button>
                        </div>
                    @endif
                    
                    <!-- Lead Capture Block -->
                    <div class="mt-8 p-4 p-lg-6 bg-brand-dark text-white rounded-xl shadow-lg text-center wow fadeInUp relative overflow-hidden border border-brand-gold/20">
                        <div class="absolute -top-10 -right-10 opacity-10">
                            <i class="fas fa-question-circle fa-6x text-brand-gold"></i>
                        </div>
                        <div class="relative z-10">
                            <h2 class="font-black mb-2 uppercase tracking-tighter text-brand-gold">{{ $settings['faq_lead_title'] ?? 'Need class information before enrollment?' }}</h2>
                            <p class="mb-4 text-white/60 extra-small leading-relaxed">Send a quick question and our academy team will explain suitable courses, class timing, and enrollment support.</p>
                            <div class="d-flex flex-column flex-sm-row justify-content-center gap-3">
                                <a href="{{ $faqGuidanceUrl }}" data-cta="faq-course-guidance" class="btn btn-primary py-2.5 px-5 rounded-lg shadow-lg font-black uppercase tracking-widest hover:scale-105 transition-all" style="font-size: 11px;">Ask for Course Help</a>
                                <a href="https://wa.me/{{ str_replace(['+', ' ', '-'], '', $settings['whatsapp_number'] ?? '9779856058599') }}?text={{ rawurlencode('Hi Golden Eye Academy, I have a question about classes and enrollment.') }}" target="_blank" rel="noopener" data-cta="faq-whatsapp" class="btn btn-outline-brand-gold py-2.5 px-5 rounded-lg font-black uppercase tracking-widest hover:bg-brand-gold hover:text-brand-dark transition-all" style="font-size: 11px;">Message on WhatsApp</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- FAQs End -->

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const additionalFaqs = document.getElementById('additionalFaqs');
            const readMoreButton = document.getElementById('readMoreBtn');
            const collapsedLabel = readMoreButton?.dataset.collapsedLabel || 'Show More FAQs';
            const expandedLabel = readMoreButton?.dataset.expandedLabel || 'Show Fewer FAQs';

            const setAdditionalFaqsExpanded = function (expanded, returnToList = false) {
                if (!additionalFaqs || !readMoreButton) {
                    return;
                }

                additionalFaqs.hidden = !expanded;
                readMoreButton.setAttribute('aria-expanded', expanded ? 'true' : 'false');
                readMoreButton.querySelector('span').textContent = expanded ? expandedLabel : collapsedLabel;
                readMoreButton.classList.toggle('active', expanded);

                if (!expanded && returnToList) {
                    document.getElementById('faqAccordion').scrollIntoView({ behavior: 'smooth' });
                }
            };

            if (readMoreButton) {
                readMoreButton.addEventListener('click', function () {
                    setAdditionalFaqsExpanded(readMoreButton.getAttribute('aria-expanded') !== 'true', true);
                });
            }

            // Handle Direct Anchor Links (e.g. #faq-5)
            const hash = window.location.hash;
            if (hash && hash.startsWith('#faq-')) {
                const targetFaq = document.querySelector(hash);
                if (targetFaq) {
                    if (additionalFaqs?.contains(targetFaq)) {
                        setAdditionalFaqsExpanded(true);
                    }

                    // Open the specific accordion item
                    const accordionBtn = targetFaq.querySelector('.faq-premium-btn');
                    const accordionCollapse = targetFaq.querySelector('.accordion-collapse');
                    if (accordionBtn && accordionCollapse) {
                        const bsCollapse = new bootstrap.Collapse(accordionCollapse, { toggle: false });
                        bsCollapse.show();
                        accordionBtn.classList.remove('collapsed');
                    }
                    
                    // Scroll into view
                    targetFaq.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            }
        });
    </script>
@endsection
