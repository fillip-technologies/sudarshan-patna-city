<?php

/*
 |--------------------------------------------------------------------------
 | School Identity & Branch Configuration
 |--------------------------------------------------------------------------
 |
 | Centralises branch-specific school details (source of truth: SCHOOL_DETAILS.md)
 | so layouts, components, schema.org JSON-LD, and contact forms read from one place
 | and can be overridden via .env without editing Blade templates.
 |
 */

$phones = array_values(array_filter(array_map(
    'trim',
    explode(',', (string) env('SCHOOL_PHONES', '+91 9204759418'))
)));

if ($phones === []) {
    $phones = ['+91 9204759418'];
}

$email = env('SCHOOL_EMAIL', 'principalscsp.city@gmail.com');

return [
    'name' => env('SCHOOL_NAME', 'Sudarshan Central School'),
    'branch' => env('SCHOOL_BRANCH', 'Patna City'),
    'full_name' => env('SCHOOL_FULL_NAME', 'Sudarshan Central School, Patna City'),

    'tagline' => env('SCHOOL_TAGLINE', 'Nurturing Young Minds, Building Bright Futures'),
    'motto' => env('SCHOOL_MOTTO', 'Learn Today, Lead Tomorrow!'),
    'closing_line' => env('SCHOOL_CLOSING_LINE', 'Education for Excellence, Values for Life!'),

    'established' => env('SCHOOL_ESTABLISHED', '1st January 2001'),
    'established_year' => (int) env('SCHOOL_ESTABLISHED_YEAR', 2001),
    'established_day_month' => env('SCHOOL_ESTABLISHED_DAY_MONTH', 'Since 1 January'),
    'established_iso' => env('SCHOOL_ESTABLISHED_ISO', '2001-01-01'),

    'address' => env('SCHOOL_ADDRESS', 'Guzri Bazar, Near Sri Guru Govind Singh Hospital, Patna City, Patna, Bihar 800008'),
    'short_address' => env('SCHOOL_SHORT_ADDRESS', 'Guzri Bazar, Patna City'),
    'street_address' => env('SCHOOL_STREET_ADDRESS', 'Guzri Bazar, Near Sri Guru Govind Singh Hospital, Patna City'),
    'city' => env('SCHOOL_CITY', 'Patna'),
    'state' => env('SCHOOL_STATE', 'Bihar'),
    'postal_code' => env('SCHOOL_POSTAL_CODE', '800008'),

    'phones' => $phones,
    'phone' => $phones[0],
    'whatsapp' => env('SCHOOL_WHATSAPP') ?: $phones[0], // with country code, e.g. +91 9204759418
    'email' => $email,
    'enquiry_mail_to' => env('SCHOOL_ENQUIRY_EMAIL', $email),

    'logo' => env('SCHOOL_LOGO', 'sudharsan-logo-city.png'),
    'og_image' => env('SCHOOL_OG_IMAGE', 'sudharsan-city-image/school-assembly-group.jpg'),
    'og_image_alt' => env('SCHOOL_OG_IMAGE_ALT', 'sudharsan-city-image/campus-playground.jpg'),
    'map_embed' => env(
        'SCHOOL_MAP_EMBED',
        'https://www.google.com/maps/embed?pb=!1m17!1m12!1m3!1d3598.0888645701125!2d85.21124137539509!3d25.601963177453257!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m2!1m1!2zMjXCsDM2JzA3LjEiTiA4NcKwMTInNDkuNyJF!5e0!3m2!1sen!2sin!4v1797854576000!5m2!1sen!2sin'
    ),

    'social' => [
        'facebook' => env('SCHOOL_FACEBOOK', 'https://www.facebook.com/profile.php?id=61555637186115&sk=about'),
        'instagram' => env('SCHOOL_INSTAGRAM', 'https://www.instagram.com/sudarshancentral?cnvx=c2x1c25zMjRsZ2dq&utm_source=ig_contact_invite'),
        'linkedin' => env('SCHOOL_LINKEDIN', 'https://www.linkedin.com/in/sudarshan-central-school-64b875457/'),
    ],
];
