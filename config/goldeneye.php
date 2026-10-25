<?php

return [

    'release_containment' => env('GOLDENEYE_RELEASE_CONTAINMENT', true),

    'phase_iv_courses' => env('GOLDENEYE_PHASE_IV_COURSES', false),

    'phase_iv_categories' => env('GOLDENEYE_PHASE_IV_CATEGORIES', false),

    'phase_iv_notices' => env('GOLDENEYE_PHASE_IV_NOTICES', false),

    'phase_iv_testimonials' => env('GOLDENEYE_PHASE_IV_TESTIMONIALS', false),

    'phase_iv_teachers' => env('GOLDENEYE_PHASE_IV_TEACHERS', false),

    'phase_iv_blog' => env('GOLDENEYE_PHASE_IV_BLOG', false),

    'phase_iv_branding' => env('GOLDENEYE_PHASE_IV_BRANDING', false),

    'phase_iv_media_vault' => env('GOLDENEYE_PHASE_IV_MEDIA_VAULT', false),

    'permanent_admin_emails' => [
        'asal.pandey@goldeneye.edu.np',
        'admin@goldeneye.edu.np',
    ],
    'organization_email_domain' => 'goldeneye.edu.np',
    'security_email' => 'security@goldeneye.edu.np',
    'security_email_name' => 'Golden Eye Academy Security',

    /*
    |--------------------------------------------------------------------------
    | Official Academy Email
    |--------------------------------------------------------------------------
    |
    | The canonical official email address for Golden Eye Academy.
    | Used for inquiry and course-help notification recipients,
    | public contact presentation, structured data, and seeder baselines.
    |
    */

    'official_email' => env('GOLDENEYE_OFFICIAL_EMAIL', 'contact@goldeneye.edu.np'),

];
