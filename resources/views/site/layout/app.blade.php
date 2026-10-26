<!DOCTYPE html>
<html lang="en">
@include('site.layout.header')
@php
    $trackingRouteName = request()->route()?->getName();
@endphp
<body class="bg-zinc-50/50"
    data-tracking-event="{{ trim($__env->yieldContent('tracking_event', '')) }}"
    data-source-page="{{ trim($__env->yieldContent('tracking_source_page', \App\Support\PublicTrackingContext::input('source_page', $trackingRouteName ?? request()->path()))) }}"
    data-source-section="{{ trim($__env->yieldContent('tracking_source_section', \App\Support\PublicTrackingContext::input('source_section'))) }}"
    data-selected-course="{{ trim($__env->yieldContent('tracking_selected_course', \App\Support\PublicTrackingContext::input('selected_course', \App\Support\PublicTrackingContext::input('course')))) }}"
    data-audience-type="{{ trim($__env->yieldContent('tracking_audience_type', \App\Support\PublicTrackingContext::input('audience_type'))) }}"
    data-inquiry-intent="{{ trim($__env->yieldContent('tracking_inquiry_intent', \App\Support\PublicTrackingContext::input('inquiry_intent'))) }}">
    <a class="skip-link" href="#main-content">Skip to main content</a>
    <!-- Premium Loading Spinner -->
    <div id="spinner" class="bg-brand-dark position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex flex-column align-items-center justify-content-center" style="z-index: 999999;">
        <div class="position-relative mb-3">
            <div class="spinner-border text-brand-gold" style="width: 3rem; height: 3rem; border-width: 0.2em;" role="status"></div>
            <div class="position-absolute top-50 start-50 translate-middle">
                <x-app-logo-icon class="size-5 fill-brand-gold animate-pulse" />
            </div>
        </div>
        <p class="text-brand-gold fw-black text-uppercase tracking-[0.4em]" style="font-size: 10px;">{{ \App\Support\StructuredData::siteName($settings ?? []) }}</p>
    </div>

    <!-- Fail-safe Spinner Removal -->
    <script>
        (function() {
            const spinner = document.getElementById('spinner');
            if (spinner) {
                // Ensure it's removed even if main.js fails
                setTimeout(() => {
                    spinner.classList.remove('show');
                    // Completely remove from DOM after transition to prevent z-index issues
                    setTimeout(() => {
                        if (spinner.classList.contains('show') === false) {
                            spinner.style.display = 'none';
                        }
                    }, 600);
                }, 350);
            }
        })();
    </script>

    @include('site.layout.navbar')

	    @php
	        $noticeStripData = null;
	        $noticePopupData = null;
	        $courseHelpPopupLink = route('join-now', [
	            'course' => 'undecided',
	            'selected_course' => 'undecided',
	            'source_page' => 'popup',
	            'source_section' => 'course-help-popup',
	            'inquiry_intent' => 'course_help',
	        ]);
	        $courseHelpCtaText = trim((string) ($settings['popup_button_text'] ?? 'Ask for Course Help')) ?: 'Ask for Course Help';
	        $courseHelpCtaText = strtolower($courseHelpCtaText) === 'ask for course guidance' ? 'Ask for Course Help' : $courseHelpCtaText;
	        $popupBadgeText = trim((string) ($settings['notice_badge_text'] ?? 'Academy Support')) ?: 'Academy Support';
	        $popupDismissText = trim((string) ($settings['notice_dismiss_text'] ?? 'Close')) ?: 'Close';
	        $popupTitleText = trim((string) ($settings['popup_title'] ?? 'Need course information before enrollment?')) ?: 'Need course information before enrollment?';
	        $popupSubtitleText = trim((string) ($settings['popup_subtitle'] ?? $settings['popup_description'] ?? 'Ask about IELTS/PTE, Korean, Japanese, English, computer, office, web development, or IT classes before choosing your batch.')) ?: 'Ask about IELTS/PTE, Korean, Japanese, English, computer, office, web development, or IT classes before choosing your batch.';
	        $popupLink = trim((string) ($settings['popup_register_link'] ?? '')) ?: $courseHelpPopupLink;

	        $buildNoticeData = function ($notice) use ($courseHelpCtaText, $courseHelpPopupLink, $popupDismissText) {
	            $noticeButtonText = trim((string) ($notice->button_text ?? '')) ?: $courseHelpCtaText;
	            $noticeButtonText = strtolower($noticeButtonText) === 'ask for course guidance' ? 'Ask for Course Help' : $noticeButtonText;

	            $version = ($notice->display_type ?? 'popup') === 'bar'
	                ? ($notice->_notice_version ?? sha1(json_encode($notice)))
	                : 'v'.($notice->display_version ?? 1);

	            $excludedPaths = ['/join-now'];
	            if (isset($notice->excluded_paths) && is_string($notice->excluded_paths)) {
	                $paths = preg_split('/[\r\n,]+/', $notice->excluded_paths) ?: [];
	                $excludedPaths = array_values(array_filter(array_map('trim', $paths)));
	            } elseif (is_object($notice) && method_exists($notice, 'excludedPathsList')) {
	                $excludedPaths = $notice->excludedPathsList();
	            }

	            return (object) [
	                'id' => 'notice_'.$notice->id,
	                'version' => $version,
	                'badge' => $notice->badge ?? 'Academy Support',
	                'title' => $notice->title,
	                'subtitle' => $notice->subtitle,
	                'button_text' => $noticeButtonText,
	                'button_link' => $notice->link ?? $courseHelpPopupLink,
	                'image' => (method_exists($notice, 'imageUrl') ? $notice->imageUrl() : ($notice->image_url ?? \App\Support\PublicAsset::url($notice->image ?? null, 'site/img/carousel-1.png'))),
	                'display_type' => $notice->display_type ?? 'popup',
	                'dismiss_text' => $popupDismissText,
	                'trigger_mode' => $notice->trigger_mode ?? 'delay_or_scroll',
	                'delay_seconds' => (int) ($notice->delay_seconds ?? 10),
	                'scroll_threshold' => (int) ($notice->scroll_threshold ?? 25),
	                'dismissal_hours' => (int) ($notice->dismissal_hours ?? 12),
	                'excluded_paths' => $excludedPaths ?: ['/join-now'],
	            ];
	        };

        if (isset($activeNoticeBar) && $activeNoticeBar) {
            $noticeStripData = $buildNoticeData($activeNoticeBar);
        }

        if (isset($activeNoticePopup) && $activeNoticePopup) {
            $noticePopupData = $buildNoticeData($activeNoticePopup);
        }

        if (! $noticeStripData && ! $noticePopupData && isset($activeNotice) && $activeNotice) {
            $sharedNoticeData = $buildNoticeData($activeNotice);

            if (($activeNotice->display_type ?? 'popup') === 'bar') {
                $noticeStripData = $sharedNoticeData;
            } else {
                $noticePopupData = $sharedNoticeData;
            }
        }

        if (! empty($isPreview) && isset($previewNotice) && $previewNotice) {
            if (($previewNotice->display_type ?? 'popup') === 'bar') {
                $noticeStripData = $buildNoticeData($previewNotice);
            } else {
                $noticePopupData = $buildNoticeData($previewNotice);
            }
        }

	        if (! $noticePopupData && (($settings['popup_status'] ?? null) === 'active')) {
	            $marketingFingerprint = sha1(json_encode([
	                $popupBadgeText, $popupTitleText, $popupSubtitleText,
	                $courseHelpCtaText, $popupLink, $settings['popup_image'] ?? null,
	            ]));

	            $noticePopupData = (object) [
	                'id' => 'marketing_popup',
	                'version' => 'm_'.$marketingFingerprint,
	                'badge' => $popupBadgeText,
	                'title' => $popupTitleText,
	                'subtitle' => $popupSubtitleText,
	                'button_text' => $courseHelpCtaText,
	                'button_link' => $popupLink,
	                'image' => \App\Support\BrandingPresentation::url($settings['popup_image'] ?? null, 'site/img/carousel-1.png'),
	                'display_type' => 'popup',
	                'dismiss_text' => $popupDismissText,
	                'trigger_mode' => 'delay_or_scroll',
	                'delay_seconds' => 12,
	                'scroll_threshold' => 25,
	                'dismissal_hours' => 12,
	                'excluded_paths' => ['/join-now'],
	            ];
	        }
	    @endphp

    @if($noticeStripData)
        <section id="siteNoticeStrip" class="site-notice-strip" data-notice-id="{{ $noticeStripData->id }}" data-notice-version="{{ $noticeStripData->version }}">
            <div class="container d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                <div class="d-flex align-items-start gap-3">
                    <span class="site-notice-badge">{{ $noticeStripData->badge }}</span>
                    <div>
                        <p class="site-notice-title">{{ $noticeStripData->title }}</p>
                        @if($noticeStripData->subtitle)
                            <p class="site-notice-subtitle">{{ $noticeStripData->subtitle }}</p>
                        @endif
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2 flex-shrink-0">
                    <a href="{{ $noticeStripData->button_link }}" data-cta="notice-strip" class="btn btn-primary site-notice-cta">{{ $noticeStripData->button_text }}</a>
                    <button type="button" class="site-notice-close" aria-label="Dismiss notice" onclick="dismissSiteNotice('{{ $noticeStripData->id }}')">
                        <i class="fa fa-times"></i>
                    </button>
                </div>
            </div>
        </section>
        <script>
            (function () {
                const notice = document.getElementById('siteNoticeStrip');
                if (!notice) return;

                const id = notice.dataset.noticeId;
                const dismissalKey = 'notice_dismissed_' + id;
                const [dismissedVersion, dismissedAt] = (localStorage.getItem(dismissalKey) || '').split('|');
                if (dismissedVersion === notice.dataset.noticeVersion && Date.now() - Number(dismissedAt) < 12 * 60 * 60 * 1000) {
                    notice.remove();
                }

                window.dismissSiteNotice = function (noticeId) {
                    localStorage.setItem(dismissalKey, notice.dataset.noticeVersion + '|' + Date.now());
                    notice.remove();
                };
            })();
        </script>
    @endif

    @if($isPreview ?? false)
        <div class="bg-warning-subtle border-y border-warning px-3 py-3 text-center text-brand-dark" role="status">
            <strong>Staff preview:</strong> this content is not necessarily visible on the public website.
        </div>
    @endif

    <main id="main-content" tabindex="-1">
        @yield('content')
    </main>

    @include('site.layout.footer')
    @include('sweetalert::alert')

    @if($noticePopupData)
        <div id="siteNoticePopup" class="modal fade site-notice-popup" tabindex="-1" aria-hidden="true" aria-labelledby="siteNoticePopupTitle" @if($noticePopupData->subtitle) aria-describedby="siteNoticePopupDescription" @endif
            data-notice-id="{{ $noticePopupData->id }}"
            data-notice-version="{{ $noticePopupData->version }}"
            data-trigger-mode="{{ $noticePopupData->trigger_mode ?? 'delay_or_scroll' }}"
            data-delay-seconds="{{ $noticePopupData->delay_seconds ?? 10 }}"
            data-scroll-threshold="{{ $noticePopupData->scroll_threshold ?? 25 }}"
            data-dismissal-hours="{{ $noticePopupData->dismissal_hours ?? 12 }}"
            data-excluded-paths="{{ json_encode($noticePopupData->excluded_paths ?? ['/join-now']) }}">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 overflow-hidden">
                    <button type="button" class="site-notice-popup-close" data-bs-dismiss="modal" aria-label="Close" onclick="dismissSitePopup('{{ $noticePopupData->id }}')">
                        <i class="fa fa-times"></i>
                    </button>
                    <div class="site-notice-popup-media">
                        <img src="{{ $noticePopupData->image }}" onerror="this.src='{{ asset('site/img/carousel-1.png') }}'" alt="{{ $noticePopupData->title }}" loading="lazy" decoding="async" width="1001" height="561">
                    </div>
                    <div class="site-notice-popup-body">
	                        <span class="site-notice-badge">{{ $noticePopupData->badge ?: 'Academy Support' }}</span>
	                        <h2 id="siteNoticePopupTitle">{{ $noticePopupData->title }}</h2>
	                        @if($noticePopupData->subtitle)
	                            <p id="siteNoticePopupDescription">{{ $noticePopupData->subtitle }}</p>
	                        @endif
	                        <div class="d-grid gap-2">
	                            <a href="{{ $noticePopupData->button_link }}" id="siteNoticePopupCta" data-default-href="{{ $noticePopupData->button_link }}" data-cta="notice-popup-course-help" data-source-page="popup" data-source-section="course-help-popup" data-inquiry-intent="course_help" onclick="dismissSitePopup('{{ $noticePopupData->id }}')" class="btn btn-primary site-notice-popup-cta py-3 rounded-pill font-black uppercase tracking-widest">
	                                {{ $noticePopupData->button_text }}
	                            </a>
                            <button type="button" onclick="dismissSitePopup('{{ $noticePopupData->id }}')" data-bs-dismiss="modal" class="btn btn-link site-notice-popup-later">
                                {{ $noticePopupData->dismiss_text }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
	        <script>
	            (function () {
	                const popup = document.getElementById('siteNoticePopup');
	                if (!popup) return;

	                const popupId = popup.dataset.noticeId;
	                const currentVersion = popup.dataset.noticeVersion || 'v1';
	                const isPreview = {{ ($isPreview ?? false) ? 'true' : 'false' }};
	                const dismissalHours = Math.max(1, Number(popup.dataset.dismissalHours) || 12);
	                const triggerMode = popup.dataset.triggerMode || 'delay_or_scroll';
	                function configuredNumber(value, fallback) {
	                    return value === undefined || value === null || value.trim() === '' || !Number.isFinite(Number(value))
	                        ? fallback : Number(value);
	                }
	                const delaySeconds = Math.min(60, Math.max(0, configuredNumber(popup.dataset.delaySeconds, 10)));
	                const effectiveDelayMs = delaySeconds * 1000;
	                const scrollPercent = Math.min(100, Math.max(0, configuredNumber(popup.dataset.scrollThreshold, 25)));
	                const scrollThreshold = scrollPercent / 100;
	                let excludedPaths = ['/join-now'];
	                try {
	                    if (popup.dataset.excludedPaths) {
	                        const parsed = JSON.parse(popup.dataset.excludedPaths);
	                        if (Array.isArray(parsed)) excludedPaths = parsed;
	                    }
	                } catch (e) {}

	                const autoClosedKey = 'course_help_popup_closed_' + popupId;
	                const dismissedKey = 'popup_dismissed_' + popupId;
	                let autoOpened = false;
	                let delayElapsed = false;
	                let scrollTriggered = false;
	                let popupReturnFocus = null;

	                function popupElement() {
	                    return popup;
	                }

	                function popupCtaElement() {
	                    return document.getElementById('siteNoticePopupCta');
	                }

	                function shouldOpenCampaignPopup(link) {
	                    if (!link || link.closest('#siteNoticePopup')) {
	                        return false;
	                    }

	                    const href = link.getAttribute('href') || '';

	                    if (!href || href.startsWith('#') || link.target === '_blank') {
	                        return false;
	                    }

	                    return link.dataset.popupTrigger === 'campaign';
	                }

	                function syncPopupCtaFromLink(link) {
	                    const popupCta = popupCtaElement();

	                    if (!popupCta) {
	                        return;
	                    }

	                    const nextHref = link?.href || popupCta.dataset.defaultHref || popupCta.href;
	                    popupCta.href = nextHref;

	                    if (link) {
	                        popupCta.dataset.sourcePage = link.dataset.sourcePage || document.body.dataset.sourcePage || 'popup';
	                        popupCta.dataset.sourceSection = link.dataset.sourceSection || link.dataset.cta || 'course-help-popup';
	                        popupCta.dataset.selectedCourse = link.dataset.selectedCourse || document.body.dataset.selectedCourse || '';
	                        popupCta.dataset.audienceType = link.dataset.audienceType || document.body.dataset.audienceType || '';
	                        popupCta.dataset.inquiryIntent = link.dataset.inquiryIntent || document.body.dataset.inquiryIntent || 'course_help';
	                    }
	                }

	                function isPathExcluded() {
	                    if (isPreview) return false;
	                    const currentPath = window.location.pathname.toLowerCase();
	                    return excludedPaths.some(excluded => {
	                        const trimmed = (excluded || '').trim().toLowerCase();
	                        return trimmed.length > 0 && currentPath.includes(trimmed);
	                    });
	                }

	                function isDismissed() {
	                    if (isPreview) return false;
	                    const raw = localStorage.getItem(dismissedKey);
	                    if (!raw) return false;

	                    const [storedVersion, storedTimestamp] = raw.split('|');
	                    if (storedVersion !== currentVersion) {
	                        return false;
	                    }

	                    const elapsed = Date.now() - Number(storedTimestamp);
	                    return elapsed >= 0 && elapsed < (dismissalHours * 60 * 60 * 1000);
	                }

	                function rememberDismissal(id) {
	                    if (isPreview) return;
	                    const keyId = id || popupId;
	                    sessionStorage.setItem('course_help_popup_closed_' + keyId, '1');
	                    localStorage.setItem('popup_dismissed_' + keyId, currentVersion + '|' + Date.now());
	                }

	                window.dismissSitePopup = function (id) {
	                    if (window.bootstrap) {
	                        const modal = bootstrap.Modal.getInstance(popup);
	                        if (modal) modal.hide();
	                    }
	                    rememberDismissal(id);
	                };

	                window.openSiteNoticePopup = function (options = {}) {
	                    if (!popup || !window.bootstrap) {
	                        return false;
	                    }

	                    const force = options.force === true;

	                    if (!force && (isDismissed() || isPathExcluded())) {
	                        return false;
	                    }

	                    syncPopupCtaFromLink(options.link || null);
	                    popupReturnFocus = options.link instanceof HTMLElement ? options.link : null;

	                    const noticeModal = bootstrap.Modal.getOrCreateInstance(popup);
	                    noticeModal.show();

	                    return true;
	                };

	                popup.addEventListener('hidden.bs.modal', function () {
	                    rememberDismissal(popupId);

	                    if (popupReturnFocus?.isConnected) {
	                        popupReturnFocus.focus();
	                    }

	                    popupReturnFocus = null;
	                });

	                document.addEventListener('click', function (event) {
	                    const trigger = event.target.closest('a[href]');

	                    if (!shouldOpenCampaignPopup(trigger)) {
	                        return;
	                    }

	                    if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey || event.defaultPrevented) {
	                        return;
	                    }

	                    event.preventDefault();
	                    window.openSiteNoticePopup({
	                        force: true,
	                        link: trigger,
	                    });
	                });

	                function checkAndTrigger() {
	                    if (autoOpened || isPathExcluded() || isDismissed()) {
	                        return;
	                    }

	                    let shouldOpen = false;
	                    if (isPreview || triggerMode === 'immediate') {
	                        shouldOpen = true;
	                    } else if (triggerMode === 'delay') {
	                        shouldOpen = delayElapsed;
	                    } else if (triggerMode === 'scroll') {
	                        shouldOpen = scrollTriggered;
	                    } else { // 'delay_or_scroll'
	                        shouldOpen = delayElapsed || scrollTriggered;
	                    }

	                    if (shouldOpen) {
	                        autoOpened = window.openSiteNoticePopup({
	                            force: isPreview,
	                        });
	                    }
	                }

	                function updateScrollTrigger() {
	                    if (scrollTriggered || autoOpened || isPathExcluded()) {
	                        return;
	                    }

	                    const scrollable = document.documentElement.scrollHeight - window.innerHeight;

	                    if (scrollable <= 0 || (window.scrollY / scrollable) >= scrollThreshold) {
	                        scrollTriggered = true;
	                        checkAndTrigger();
	                    }
	                }

	                window.addEventListener('load', function () {
	                    if (isPreview || triggerMode === 'immediate') {
	                        checkAndTrigger();
	                        return;
	                    }

	                    updateScrollTrigger();

	                    if (triggerMode !== 'scroll') {
	                        window.setTimeout(function () {
	                            delayElapsed = true;
	                            checkAndTrigger();
	                        }, effectiveDelayMs);
	                    }
	                });

	                window.addEventListener('scroll', updateScrollTrigger, { passive: true });
	                window.addEventListener('resize', updateScrollTrigger, { passive: true });
	            })();
	        </script>
	    @endif

	    @php
	        $whatsappNumber = $settings['whatsapp_number'] ?? '9779856058599';
	        $whatsappCleanNumber = str_replace(['+', ' ', '-'], '', $whatsappNumber);
	        $whatsappMessage = rawurlencode($settings['whatsapp_prefill_message'] ?? 'Hi Golden Eye Academy, I have a question about classes and enrollment.');
	        $whatsappCtaText = trim((string) ($settings['whatsapp_cta_text'] ?? $settings['whatsapp_button_text'] ?? 'Message on WhatsApp')) ?: 'Message on WhatsApp';
	        $whatsappCtaText = $whatsappCtaText === 'Message us on WhatsApp' ? 'Message on WhatsApp' : $whatsappCtaText;
	        $whatsappCtaSubtext = trim((string) ($settings['whatsapp_cta_subtext'] ?? ''));
	    @endphp
	    @if($whatsappNumber)
	        <!-- WhatsApp CTA -->
	        <div class="whatsapp-btn-container">
	            <a href="https://wa.me/{{ $whatsappCleanNumber }}?text={{ $whatsappMessage }}" target="_blank" rel="noopener" class="whatsapp-chat-cta" data-cta="whatsapp-chat" aria-label="{{ $whatsappCtaText }}">
	                <span class="whatsapp-chat-icon"><i class="fab fa-whatsapp"></i></span>
	                <span class="whatsapp-chat-copy">
	                    <strong>{{ $whatsappCtaText }}</strong>
	                    @if($whatsappCtaSubtext)
	                        <small>{{ $whatsappCtaSubtext }}</small>
	                    @endif
	                </span>
	            </a>
	        </div>
	    @endif

</body>
</html>
