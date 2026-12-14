# S1 | What changed in Golden Eye Academy traffic?

14 December 2026 · Golden Eye Academy, Pokhara · Read-only evidence from the old production release `f4155710`. The newer Laravel project has no production traffic history.

**A short fall in Hostinger's IP count is plausible and reproducible. A 22% fall in Google organic clicks is unsupported.** Google Web clicks rose by 16 over 28 days and by seven over 90 days. The immediate business concern is that the supplied database shows no retained web inquiries in either recent 28-day period despite increased course activity. There is no reliable admissions or offline attribution series here.

## 1. Reconstructing the reported 22%

The owner supplied a percentage without the original timestamp, period selector or unrounded counts. On 14 December the [Hostinger dashboard](https://hpanel.hostinger.com/websites/goldeneye.edu.np/dashboard) showed 160 visitors, down 18%. [Analytics](https://hpanel.hostinger.com/websites/goldeneye.edu.np/analytics) showed 162, down 17% for the last 24 hours, 716 requests, up 41%, and zero server errors. These rolling cards differ even within the audit. The current window includes this audit's traffic. Exclude it from causal inference.

Hostinger defines visitors as unique IPs **within each chart interval**, including bots and crawlers. Repeat IPs can appear across intervals. Its seven-day display showed about 1.1k visitors, 3.4k requests and zero server errors. US requests were 51% and Nepal requests 19%. Geography is by request and cannot identify bots or applicants.

The hourly table covered 7 Dec 14:45 through 14 Dec 14:45 in the displayed times. The following illustration uses two consecutive 24-bin sums ending well before this crawl. It was selected because it matches the reported magnitude. It is **not a verified reconstruction of the owner's card**.

| Six hourly labels, inclusive | Earlier IP counts | Later IP counts | Earlier requests | Later requests |
|---|---:|---:|---:|---:|
| 08:45–13:45 on 12 vs 13 Dec | 29 | 32 | 51 | 83 |
| 14:45–19:45 on 12 vs 13 Dec | 74 | 37 | 203 | 99 |
| 20:45–01:45 across each night | 43 | 46 | 112 | 156 |
| 02:45–07:45 on 13 vs 14 Dec | 45 | 34 | 118 | 85 |
| **Total** | **191** | **149** | **484** | **423** |

The IP sum fell 42 ÷ 191 = **22.0%**. The afternoon/evening block accounted for 37 of the net 42 fewer IP counts. Requests fell 12.6%. The earlier Saturday included 80 requests at 16:45 and 55 at 17:45. Moving the end to 09:45 gives 189 → 152 (−19.6%), or to 11:45 gives 195 → 144 (−26.2%). The rolling window and the earlier high block explain the size of this example. The source of that block remains unknown. An unusually active crawler, referral, internal activity, or genuine visitor change could each contribute. No IP-level identity was collected. The GSC comparison ends before this interval.

**What would close attribution.** Preserve the original card, timezone and compared timestamps. Recreate its exact bins, then compare aggregate requests by landing path, referrer class, device and verified crawler class across those bins and matching weekdays. Separate HTML from assets, internal traffic and monitoring. Match finalized GSC dates, retained course inquiries, answered calls, WhatsApp conversations, visits and admissions by channel. A matching percentage alone cannot identify a cause.

## 2. Google Search evidence

[Search Console domain property](https://search.google.com/search-console/performance/search-analytics?resource_id=sc-domain%3Agoldeneye.edu.np), Web (text), all countries and devices. Compared inclusive calendar dates in the report through 11 December, allowing a buffer beyond the displayed latest date of 12 December. No invented time alignment with Nepal or database timestamps. Figures below use the UI totals and rounded CTR and positions. Lower position numbers are better.

| Current vs preceding period, 2026 | Clicks | Impressions | CTR | Average position |
|---|---:|---:|---:|---:|
| 5–11 Dec vs 28 Nov–4 Dec | 7 vs 1 | 295 vs 364 | 2.4% vs 0.3% | 7.9 vs 6.8 |
| 14 Nov–11 Dec vs 17 Oct–13 Nov | 35 vs 19 (+84%) | 1,377 vs 673 (+105%) | 2.5% vs 2.8% | 6.1 vs 6.2 |
| 13 Sep–11 Dec vs 15 Jun–12 Sep | 81 vs 74 (+9.5%) | 2,784 vs 1,382 (+101%) | 2.9% vs 5.4% | 5.9 vs 10.3 |

The same 28 and 90 calendar days in 2025 showed zero clicks and impressions. The account's Settings page records addition on 14 September 2026, though some earlier performance is present. Historical completeness is uncertain. No defensible YoY percentage or seasonal baseline. The default three-month screen includes 12 December and shows 83 clicks and 2,828 impressions. It is a different window.

### Who gained and lost

Values are current / previous. Rows by geography and device overlap. Do not add them together.

| Segment | 28d clicks | 28d impressions | 28d position | 90d clicks | 90d impressions | 90d position |
|---|---:|---:|---:|---:|---:|---:|
| Nepal | 32 / 16 | 1,099 / 504 | 4.7 / 4.7 | 69 / 64 | 2,196 / 966 | 4.7 / 10.1 |
| India | 0 / 3 | 104 / 84 | 7.0 / 8.5 | 7 / 2 | 246 / 123 | 8.4 / 10.3 |
| Mobile | 16 / 11 | 1,088 / 474 | 6.3 / 5.6 | 44 / 33 | 2,010 / 865 | 5.9 / 8.1 |
| Desktop | 18 / 8 | 281 / 195 | 5.1 / 7.9 | 36 / 41 | 748 / 502 | 6.0 / 13.7 |
| Tablet | 1 / 0 | 8 / 4 | 6.3 / 4.8 | 1 / 0 | 26 / 15 | 5.1 / 24 |

Mobile earned 79% of recent impressions but only 46% of clicks. Its 28-day CTR fell from 2.3% to 1.5%, while desktop rose from 4.1% to 6.4%. Over 90 days mobile CTR fell from 3.8% to 2.2% and desktop from 8.2% to 4.8%. Changing query mix can depress CTR even when aggregate position improves. Compare like-for-like Nepal queries and devices before revising snippets.

### Where impressions changed

| Google page attribution | 28d clicks | 28d impressions | 90d clicks | 90d impressions | Interpretation |
|---|---:|---:|---:|---:|---|
| HTTPS apex home | 24 / 9 | 398 / 243 | 45 / 51 | 959 / 618 | Main recent click gain |
| HTTP apex home | 3 / 7 | 714 / 367 | 22 / 14 | 1,498 / 723 | Today redirects. Maps still links to HTTP. Attribution alone cannot prove a visitor loaded HTTP |
| `/courses/professional-korean-eps` | 5 / 2 | 316 / 109 | 7 / 0 | 529 / 169 | Strongest course by clicks. Protect slug and links |
| `/courses/pte-elite-training` | 0 / 0 | 70 / 12 | 0 / 1 | 95 / 56 | 90d position 9.8 vs 9.3. Check exact queries and snippet before adding another page |
| `/courses-all` | 1 / 0 | 181 / 62 | 2 / 0 | 327 / 37 | More exposure, few clicks |
| `/contact` | 1 / 0 | 175 / 121 | 1 / 0 | 391 / 29 | Check visits and call outcomes separately |
| `/study-abroad-guidance` | 1 / 0 | 72 / 65 | 1 / 0 | 222 / 103 | Useful bridge to test preparation |
| www FAQ | 0 / 0 | 64 / 62 | 0 / 0 | 186 / 71 | Google selected the secondary host |

Other 90-day declines include advanced computer diploma (24 → 2 impressions, one click → zero) and global English (19 → 2, zero clicks both). Web development had two prior impressions and none shown currently. The IELTS detail URL was absent from the compared page rows. Historical www IELTS preparation had one prior impression. Page-level counts may overlap when several URLs appear in a result. Property totals govern.

### Queries, demand and the homepage warning

I read all 140 and 225 displayed comparison rows for 28 and 90 days respectively. A case-insensitive `golden[\s-]*eye` match is a broad brand proxy. It catches some unrelated entities and misses misspellings. The remaining visible queries are a non-brand proxy. Google omits queries from these tables.

| Group | 28d clicks | 28d impressions | 90d clicks | 90d impressions |
|---|---:|---:|---:|---:|
| Brand-like | 11 / 11 | 211 / 105 | 29 / 33 | 483 / 230 |
| Other visible | 3 / 1 | 230 / 101 | 6 / 2 | 405 / 172 |
| Property clicks outside those rows | 21 / 7 | — | 46 / 39 | — |

Over 90 days “golden eye academy” went from 23 to 15 clicks despite impressions rising 125 → 266, position 1.5 → 1.9. “goldeneye academy” rose 10 → 14 clicks and 83 → 151 impressions. “language academy” had 82 impressions without a click, “korean language course fees in nepal” 22, and “ielts classes near me” 10. German and Loksewa queries produced one click each but do not establish those offers. These are observed site impressions, never market volumes.

**The seven-day warning was real.** HTTPS homepage impressions fell 119 → 48 (−60%), position slipped 4.9 → 6.3, yet clicks rose 1 → 7. Domain impressions fell 69. Across 62 visible query rows brand-like impressions fell 80 → 9, including “golden eye academy reviews” 35 → 0, “golden eye academy” 28 → 7 and “goldeneye academy” 16 → 2. The spaced brand's average position moved 1.4 → 17.6 on only seven current impressions. The unspaced variant held near first place. Other visible queries rose 53 → 66. This points to fewer brand exposures and a possible query-specific ranking change. A zero comparison row can reflect suppression. Demand, geography and ranking cannot be disentangled from these aggregates. This week neither proves an enduring ranking loss nor explains the later hosting window.

Search Appearance returned no data for both comparisons. The separate [generative AI features beta](https://search.google.com/search-console/performance/search-analytics/ai?resource_id=sc-domain%3Agoldeneye.edu.np) showed 8 vs 1 clicks, 445 vs 116 impressions and 1.8% vs 0.9% CTR over 28 days. Treat this as a separate view with potential overlap. It already reports visibility on the old release.

## 3. Did more activity become inquiries?

Text-only counts from the owner's 14 December production SQL, by stored `occurred_at` or `created_at` date. No SQL execution. These are all-channel events, with no session deduplication or reliable Google-only key. Retained rows exclude soft deletions. No personally identifying records are reproduced.

| Observed measure | Recent 28 / previous 28 | Recent 90 | Latest 7 / previous 7 |
|---|---:|---:|---:|
| All recorded events | 158 / 99 | 649 | 14 / 25 |
| Course detail views | 97 / 55 | 307 | 6 / 15 |
| CTA clicks | 31 / 30 | 183 | 4 / 6 |
| WhatsApp clicks | 9 / 4 | 16 | 1 / 2 |
| Phone clicks | 1 / 0 | 1 | 0 / 0 |
| Phone validation errors | 5 / 2 | 34 | 0 / 2 |
| Retained course-help rows / retained contact rows | 0 and 0 in both | 1 and 0 | 0 and 0 in both |

The event series starts 8 September. A full preceding 90-day event comparison is unavailable. In the latest 28 days there were 28 EPS course views, 16 JLPT N4, 14 IELTS and six PTE. The query and traffic sources are unknown. The five recent phone errors were server events attributed to `/contact`. Failed validation can involve bots or retries. There were no recent step-submit or course-help success events. Across the dump, two of three course-help records were soft-deleted. The last creation date was 30 September. Both contacts date to 9 September. There is no basis for an admission rate or a conclusion that a form is broken.

The delivered pages included first-party tracking, with no Google tag loader observed across 34 sitemap pages. The dump had no populated `google_analytics_id`. See `resources/views/site/layout/header.blade.php`, `layout/analytics.blade.php` under the same directory, `app/Http/Requests/Site/ContactRequest.php:70` and `app/Http/Controllers/Site/ContactController.php:177`. A click, submit attempt, persisted inquiry, answered conversation and admission are different events. A missing GA loader limits attribution. It cannot explain a fall in Hostinger's own count.

## 4. Decision and confidence

- **High confidence** in a short hosting fluctuation of similar magnitude, growth in longer-window Google clicks, weaker 90-day CTR, six unindexed commercial course URLs and very sparse form records.
- **Moderate confidence** that the earlier high-traffic block drove much of the illustrative decline. The weekly search weakness is concentrated in visible brand queries. Evidence does not identify the people, bots or causes behind either pattern.
- **Unresolved** are the original 22% comparator, underlying market demand, seasonal intake effects, past availability between samples, lead quality and admissions. GSC showed four historical asset 5xx responses and one robots availability event. Current ordinary HTML was accessible, automated mobile Chrome met a challenge. No manual action or security issue was reported. See the [technical audit](S1-PRODUCTION-SEO-INDEXING-AUDIT.md).
- **Release decision** is to preserve the existing successful pages, resolve delivery ambiguity, link the missing commercial pages and verify actual form saves in isolation. After any separately approved release, compare matched 7/28/90-day cohorts, including Nepal mobile, query, landing URL, retained qualified inquiry, visit and admission. Record the release date and intake calendar. Escalate immediate availability or lead-save failures separately from ranking fluctuations. See [priorities and acceptance checks](S1-PRIORITIZED-SEO-FIXES.md).
