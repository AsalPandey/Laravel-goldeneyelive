@extends('site.layout.app')
@section('page_title', 'Ask for Course Help - ' . \App\Support\StructuredData::siteName($settings ?? []))
@section('meta_description', 'Send Golden Eye Academy your course goal and contact details so the academy team can help you choose suitable classes in Pokhara.')
@section('robots', 'noindex, follow')
@section('canonical_url', \App\Support\CanonicalUrl::route('join-now'))
@section('content')
    @php
        $sourcePage = \App\Support\PublicTrackingContext::input('source_page', url()->previous() ?: url()->current());
        $sourceSection = \App\Support\PublicTrackingContext::input('source_section', 'join-now-page');
        $inquiryIntent = \App\Support\PublicTrackingContext::input('inquiry_intent', 'course_guidance');
        $audienceType = \App\Support\PublicTrackingContext::input('audience_type');
        $selectedCourseContext = \App\Support\PublicTrackingContext::input('selected_course', $selectedCourse ?? 'undecided');
        $selectedCourseValue = \App\Support\PublicTrackingContext::old('course', $selectedCourseContext);
        $selectedCourseName = $courses->firstWhere('slug', $selectedCourseValue)?->name;
        $helpTopics = $helpTopics ?? \App\Http\Requests\Site\JoinNowRequest::helpTopics();
        $selectedHelpTopic = \App\Support\PublicTrackingContext::old('help_topic', match (true) {
            str_contains(strtolower($sourceSection), 'parent') => 'Parent inquiry',
            str_contains(strtolower($sourceSection), 'study') => 'IELTS / PTE',
            str_contains(strtolower($sourceSection), 'job'), str_contains(strtolower($sourceSection), 'computer') => 'Computer skills',
            default => 'Choosing a course',
        });
        $optionalHasErrors = $errors->hasAny(['email', 'current_education_level', 'course', 'preferred_batch_time', 'goal', 'queries', 'contactMethod', 'address']);
    @endphp

    <div class="container-fluid page-header course-help-page-header mb-4" style="background: linear-gradient(rgba(5, 12, 28, 0.85), rgba(5, 12, 28, 0.85)), url('{{ \App\Support\BrandingPresentation::url($settings['hero_image'] ?? null, 'site/img/carousel-1.png') }}'); background-size: cover; background-position: center;">
        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-lg-10 text-center">
                    <h1 class="font-black text-white animated slideInDown uppercase tracking-tighter" style="font-size: clamp(1.6rem, 3.5vw, 2.5rem); line-height: 1;">Ask for Course Help</h1>
                    <p class="text-brand-gold fw-black uppercase tracking-[0.3em] mb-4 animated fadeIn" style="font-size: 11px;">Find the right course before you enroll</p>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-center mb-0">
                            <li class="breadcrumb-item"><a class="text-white opacity-50" href="{{ route('home') }}">Home</a></li>
                            <li class="breadcrumb-item text-brand-gold active font-bold uppercase" aria-current="page">Course Help</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <div class="container-xxl course-help-section py-4">
        <div class="container">
            <div class="row g-4 justify-content-center">
                <div class="col-xl-7 col-lg-8 col-md-12 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="text-center mb-3 course-help-intro">
                        <span class="text-brand-gold font-black uppercase tracking-[0.3em]" style="font-size: 11px;">Course Help</span>
                        <h2 class="h3 fw-black text-brand-dark mt-2 mb-2">Send your goal. We will guide you before enrollment.</h2>
                        <p class="text-zinc-600 mb-0" style="font-size: 14px;">Start with three required details. Add more only if you want a more specific reply.</p>
                    </div>

                    <div class="premium-card p-4 p-lg-5 shadow-lg form-conversational course-help-card">
                        <form action="{{ route('join-now-submit') }}" method="POST" id="joinNow" novalidate data-analytics-form="course-help" data-source-page="{{ $sourcePage }}" data-source-section="{{ $sourceSection }}" data-selected-course="{{ $selectedCourseContext }}" data-audience-type="{{ $audienceType }}" data-inquiry-intent="{{ $inquiryIntent }}">
                            @csrf
                            <input type="hidden" name="lead_source" value="{{ \App\Support\PublicTrackingContext::old('lead_source', $sourceSection) }}">
                            <input type="hidden" name="landing_page" value="{{ \App\Support\PublicTrackingContext::old('landing_page', $sourcePage) }}">
                            <input type="hidden" name="cta_id" value="{{ \App\Support\PublicTrackingContext::old('cta_id', $inquiryIntent) }}">
                            <input type="hidden" name="selected_course" value="{{ \App\Support\PublicTrackingContext::old('selected_course', $selectedCourseContext) }}">
                            <input type="hidden" name="source_page" value="{{ \App\Support\PublicTrackingContext::old('source_page', $sourcePage) }}">
                            <input type="hidden" name="source_section" value="{{ \App\Support\PublicTrackingContext::old('source_section', $sourceSection) }}">
                            <input type="hidden" name="audience_type" value="{{ \App\Support\PublicTrackingContext::old('audience_type', $audienceType) }}">
                            <input type="hidden" name="inquiry_intent" value="{{ \App\Support\PublicTrackingContext::old('inquiry_intent', $inquiryIntent) }}">

                            <div class="course-help-step mb-4">
                                <span>Step 1</span>
                                <strong>Your main request</strong>
                            </div>

                            <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2 p-3 mb-4 bg-brand-gold/10 border border-brand-gold/20 rounded-xl" data-selected-course-summary>
                                <p class="mb-0 text-brand-dark" style="font-size: 13px;">
                                    <strong>You are asking about:</strong>
                                    <span data-selected-course-name>{{ $selectedCourseName ?: 'Help choosing the right course' }}</span>
                                </p>
                                <button type="button" class="btn btn-link p-0 fw-bold text-decoration-none text-start text-sm-end" data-change-course style="font-size: 12px;">Change course</button>
                            </div>

                            <div class="row g-4">
                                <div class="col-12">
                                    <div class="form-floating">
                                        <input type="text" class="form-control border-0 bg-light @error('full_name') is-invalid @enderror @error('firstName') is-invalid @enderror" id="full_name" name="full_name" placeholder="Your Name" value="{{ \App\Support\PublicTrackingContext::old('full_name', trim(\App\Support\PublicTrackingContext::old('firstName').' '.\App\Support\PublicTrackingContext::old('lastName'))) }}" autocomplete="name" required aria-invalid="{{ $errors->hasAny(['full_name', 'firstName']) ? 'true' : 'false' }}" @if($errors->hasAny(['full_name', 'firstName'])) aria-describedby="fullNameError" @endif>
                                        <label for="full_name">Name</label>
                                        @if($errors->hasAny(['full_name', 'firstName']))
                                            <div id="fullNameError" class="text-danger small mt-1">{{ $errors->first('full_name') ?: $errors->first('firstName') }}</div>
                                        @endif
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="tel" class="form-control border-0 bg-light @error('phone') is-invalid @enderror" id="phone" name="phone" placeholder="Phone / WhatsApp" value="{{ \App\Support\PublicTrackingContext::old('phone') }}" required inputmode="tel" autocomplete="tel" pattern="{{ \App\Support\NepalPhone::BROWSER_PATTERN }}" title="Use a Nepal mobile or landline, such as 98XXXXXXXX, +977 98XXXXXXXX, or 061-572599." aria-describedby="phoneHelp phoneClientError{{ $errors->has('phone') ? ' phoneServerError' : '' }}" aria-invalid="{{ $errors->has('phone') ? 'true' : 'false' }}">
                                        <label for="phone">Phone / WhatsApp</label>
                                        <div id="phoneHelp" class="form-text small">Use a Nepal mobile or landline; spaces and hyphens are accepted.</div>
                                        <div id="phoneClientError" class="text-danger small mt-1" aria-live="polite"></div>
                                        @error('phone') <div id="phoneServerError" class="text-danger small mt-1">{{ $message }}</div> @enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <select class="form-select border-0 bg-light @error('help_topic') is-invalid @enderror" id="help_topic" name="help_topic" required aria-invalid="{{ $errors->has('help_topic') ? 'true' : 'false' }}" @error('help_topic') aria-describedby="helpTopicError" @enderror>
                                            @foreach($helpTopics as $topic)
                                                <option value="{{ $topic }}" {{ old('help_topic', $selectedHelpTopic) === $topic ? 'selected' : '' }}>{{ $topic }}</option>
                                            @endforeach
                                        </select>
                                        <label for="help_topic">What do you need help with?</label>
                                        @error('help_topic') <div id="helpTopicError" class="text-danger small mt-1">{{ $message }}</div> @enderror
                                    </div>
                                </div>

                                <div class="col-12">
                                    <button class="btn btn-link text-primary small fw-bold text-decoration-none p-0 optional-details-toggle" type="button" aria-controls="extraDetails" aria-expanded="{{ $optionalHasErrors ? 'true' : 'false' }}" data-track-event="add_more_details_click" data-source-page="{{ $sourcePage }}" data-source-section="{{ $sourceSection }}" data-selected-course="{{ $selectedCourseContext }}" data-audience-type="{{ $audienceType }}" data-inquiry-intent="{{ $inquiryIntent }}" data-cta-label="Add more details">
                                        <i class="fa {{ $optionalHasErrors ? 'fa-minus-circle' : 'fa-plus-circle' }} me-1" aria-hidden="true"></i>
                                        <span>{{ $optionalHasErrors ? 'Hide optional details' : 'Add more details' }}</span>
                                    </button>
                                </div>

                                <div class="col-12">
                                    <div id="extraDetails" class="optional-details-panel mt-1 {{ $optionalHasErrors ? '' : 'd-none' }}">
                                        <div class="course-help-step mb-4">
                                            <span>Step 2</span>
                                            <strong>Optional details for better course information</strong>
                                        </div>

                                        <div class="row g-4">
                                            <div class="col-md-6">
                                                <div class="form-floating">
                                                    <input type="email" class="form-control border-0 bg-light" id="email" name="email" placeholder="Email Address" value="{{ \App\Support\PublicTrackingContext::old('email') }}" autocomplete="email">
                                                    <label for="email">Email</label>
                                                    @error('email') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-floating">
                                                    <input type="text" class="form-control border-0 bg-light" id="current_education_level" name="current_education_level" placeholder="Current education level" value="{{ \App\Support\PublicTrackingContext::old('current_education_level') }}">
                                                    <label for="current_education_level">Current education level</label>
                                                    @error('current_education_level') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-floating">
                                                    <select class="form-select border-0 bg-light" id="course" name="course">
                                                        <option value="undecided" {{ $selectedCourseValue === 'undecided' || $selectedCourseValue === '' ? 'selected' : '' }}>I need help choosing the right program</option>
                                                        @foreach($courses as $course)
                                                            <option value="{{ $course->slug }}" {{ $selectedCourseValue === $course->slug ? 'selected' : '' }}>{{ $course->name }}</option>
                                                        @endforeach
                                                    </select>
                                                    <label for="course">Preferred course</label>
                                                    @error('course') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-floating">
                                                    <select class="form-select border-0 bg-light" id="preferred_batch_time" name="preferred_batch_time">
                                                        <option value="" {{ old('preferred_batch_time') ? '' : 'selected' }}>Not sure yet</option>
                                                        @foreach(['Morning', 'Day', 'Evening', 'Weekend', 'Need advice'] as $time)
                                                            <option value="{{ $time }}" {{ old('preferred_batch_time') === $time ? 'selected' : '' }}>{{ $time }}</option>
                                                        @endforeach
                                                    </select>
                                                    <label for="preferred_batch_time">Preferred batch time</label>
                                                    @error('preferred_batch_time') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-floating">
                                                    <select class="form-select border-0 bg-light" id="contactMethod" name="contactMethod">
                                                        @foreach(['Phone Call', 'WhatsApp', 'Email'] as $method)
                                                            <option value="{{ $method }}" {{ old('contactMethod', 'Phone Call') === $method ? 'selected' : '' }}>{{ $method }}</option>
                                                        @endforeach
                                                    </select>
                                                    <label for="contactMethod">Preferred contact method</label>
                                                    @error('contactMethod') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-floating">
                                                    <input type="text" class="form-control border-0 bg-light" id="address" name="address" placeholder="City/Area" value="{{ \App\Support\PublicTrackingContext::old('address') }}">
                                                    <label for="address">City / Area</label>
                                                    @error('address') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                                </div>
                                            </div>

                                            <div class="col-12">
                                                <div class="form-floating">
                                                    <textarea class="form-control border-0 bg-light" name="goal" id="goal" placeholder="Goal" style="height: 90px">{{ \App\Support\PublicTrackingContext::old('goal') }}</textarea>
                                                    <label for="goal">Goal</label>
                                                    @error('goal') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                                </div>
                                            </div>

                                            <div class="col-12">
                                                <div class="form-floating">
                                                    <textarea class="form-control border-0 bg-light" name="queries" id="queries" placeholder="Message" style="height: 100px">{{ \App\Support\PublicTrackingContext::old('queries') }}</textarea>
                                                    <label for="queries">Message</label>
                                                    @error('queries') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <x-recaptcha class="col-12" />

                                <div class="col-12">
                                    <button class="btn btn-primary w-100 py-3 rounded-pill shadow-xl animate-glow" type="submit" data-cta="join-now-form-submit" style="font-size: 1.1rem; font-weight: 800;">
                                        <span data-submit-label>Ask for Course Help</span> <i class="fa fa-check-circle ms-2" data-submit-icon aria-hidden="true"></i>
                                    </button>
                                    <p class="text-center mt-3 text-muted small" style="font-size: 0.75rem;">
                                        <i class="fa fa-lock me-1"></i> No spam. Our team will reply as soon as possible. Read our <a href="{{ route('privacy-policy') }}">Privacy Policy</a>.
                                    </p>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const toggle = document.querySelector('.optional-details-toggle');
            const details = document.getElementById('extraDetails');
            const setOptionalDetailsExpanded = (expanded) => {
                if (!toggle || !details) {
                    return;
                }

                const label = toggle.querySelector('span');
                const icon = toggle.querySelector('i');
                toggle.setAttribute('aria-expanded', expanded ? 'true' : 'false');
                details.classList.toggle('d-none', !expanded);

                if (label) {
                    label.textContent = expanded ? 'Hide optional details' : 'Add more details';
                }

                if (icon) {
                    icon.classList.toggle('fa-plus-circle', !expanded);
                    icon.classList.toggle('fa-minus-circle', expanded);
                }
            };

            if (toggle && details) {
                toggle.addEventListener('click', () => {
                    setOptionalDetailsExpanded(details.classList.contains('d-none'));
                });
            }

            const phone = document.getElementById('phone');
            const phoneError = document.getElementById('phoneClientError');
            const phoneRegex = /^(?:(?:97|98)\d{8}|0(?:1\d{7}|[2-9]\d{7,8}))$/;
            const fakeNumbers = ['9800000000', '9812345678', '1234567890', '0123456789'];

            if (phone) {
                const validatePhone = () => {
                    const value = phone.value.trim();
                    let localDigits = value.replace(/\D+/g, '');
                    if (localDigits.startsWith('977')) {
                        localDigits = localDigits.slice(3);
                        if (!localDigits.startsWith('97') && !localDigits.startsWith('98')) {
                            localDigits = `0${localDigits}`;
                        }
                    }
                    let message = '';

                    if (value !== '' && !phoneRegex.test(localDigits)) {
                        message = 'Enter a valid Nepal mobile or landline.';
                    } else if (value !== '' && (/^(\d)\1+$/.test(localDigits) || fakeNumbers.includes(localDigits))) {
                        message = 'Enter a real phone or WhatsApp number.';
                    }

                    phone.setCustomValidity(message);
                    phone.setAttribute('aria-invalid', message ? 'true' : 'false');
                    phone.classList.toggle('is-invalid', message !== '');
                    if (phoneError) {
                        phoneError.textContent = message;
                    }
                };

                phone.addEventListener('input', validatePhone);
                phone.addEventListener('blur', validatePhone);
                phone.form?.addEventListener('submit', validatePhone);
            }

            const form = document.getElementById('joinNow');
            const course = document.getElementById('course');
            const selectedCourse = form?.querySelector('input[name="selected_course"]');
            const selectedCourseName = document.querySelector('[data-selected-course-name]');
            const changeCourse = document.querySelector('[data-change-course]');
            const submitButton = form?.querySelector('button[type="submit"]');
            const submitLabel = submitButton?.querySelector('[data-submit-label]');
            const submitIcon = submitButton?.querySelector('[data-submit-icon]');
            let isSubmitting = false;

            const syncCourseContext = () => {
                if (! course || ! form) {
                    return;
                }

                if (selectedCourse) {
                    selectedCourse.value = course.value;
                }

                form.dataset.selectedCourse = course.value;

                if (selectedCourseName) {
                    selectedCourseName.textContent = course.selectedOptions[0]?.textContent?.trim() || 'Help choosing the right course';
                }
            };

            const resetSubmitButton = () => {
                isSubmitting = false;

                if (! submitButton) {
                    return;
                }

                submitButton.disabled = false;
                submitButton.removeAttribute('aria-disabled');

                if (submitLabel) {
                    submitLabel.textContent = 'Ask for Course Help';
                }

                if (submitIcon) {
                    submitIcon.className = 'fa fa-check-circle ms-2';
                }
            };

            course?.addEventListener('change', syncCourseContext);
            changeCourse?.addEventListener('click', function () {
                setOptionalDetailsExpanded(true);
                course?.focus();
            });

            form?.addEventListener('submit', function (event) {
                if (! form.checkValidity()) {
                    event.preventDefault();
                    form.reportValidity();

                    return;
                }

                if (isSubmitting) {
                    event.preventDefault();

                    return;
                }

                isSubmitting = true;

                if (submitButton) {
                    submitButton.disabled = true;
                    submitButton.setAttribute('aria-disabled', 'true');
                }

                if (submitLabel) {
                    submitLabel.textContent = 'Sending request…';
                }

                if (submitIcon) {
                    submitIcon.className = 'fa fa-spinner fa-spin ms-2';
                }
            });

            window.addEventListener('pageshow', resetSubmitButton);
        });
    </script>
@endsection
