@php
    use App\Support\CanonicalUrl;
    use App\Support\CmsPublicContent;
    use App\Support\StructuredData;
    use Illuminate\Support\Str;

    $home = CmsPublicContent::homepage($settings);
    $audiences = collect(CmsPublicContent::audiencePages($settings))->where('is_active', true);
    $text = static fn (?string $value): string => addcslashes(Str::squish(strip_tags((string) $value)), '\\[]*_');
@endphp
# {{ $text(StructuredData::siteName($settings)) }}

> {{ $text($home['meta_description']) }}

@if(isset($courses) && $home['sections']['hero'])
{{ $text($settings['hero_title'] ?? 'Build practical skills for study, work and what comes next.') }}

@endif
@if(isset($courses) && $home['sections']['courses'] && $courses->isNotEmpty())
## {{ $text($home['courses_title']) }}

@foreach($courses->take(4) as $course)
- [{{ $text($course->name) }}]({{ CanonicalUrl::route('courses-detail', ['slug' => $course->slug]) }}) — {{ $text($course->duration) }} · {{ $text($course->price ?: 'Fee available on request') }}
@endforeach

{{ $text($home['courses_batch_note']) }}

@endif
## Courses and enrollment

- [All courses]({{ CanonicalUrl::route('courses-all') }}) — Compare courses, fees and duration.
- [Catalogue]({{ CanonicalUrl::route('catalogue') }}) — Browse courses by category.
- [Frequently asked questions]({{ CanonicalUrl::route('faq') }})
- [Ask for course guidance]({{ CanonicalUrl::route('join-now') }}) — Confirm class times and availability with the academy.

@if($audiences->isNotEmpty())
## Choosing a course

@foreach($audiences as $page)
- [{{ $text($page['label']) }}]({{ CanonicalUrl::route($page['route']) }})
@endforeach

@endif
## Academy information

- [Home]({{ CanonicalUrl::baseUrl() }})
- [About the academy]({{ CanonicalUrl::route('about') }})
- [Articles and study guides]({{ CanonicalUrl::route('blog') }})
- [Contact]({{ CanonicalUrl::route('contact') }}) — {{ $text($settings['site_address'] ?? 'Srijana Chowk, Pokhara, Nepal') }} · {{ $text($settings['site_phone'] ?? '061-572599') }} · {{ config('goldeneye.official_email') }}

## Site resources

- [Sitemap]({{ CanonicalUrl::route('sitemap') }})
- [MCP server card]({{ CanonicalUrl::route('mcp.card') }})
