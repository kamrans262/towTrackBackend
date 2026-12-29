<?php

return [
    // The product document specifies a 90-day example window, but not intensity cutoffs.
    // Defaults are provisional and can be overridden in the server environment.
    'window_days' => (int) env('TOWING_PATTERN_WINDOW_DAYS', 90),
    'medium_min_reports' => (int) env('TOWING_PATTERN_MEDIUM_MIN_REPORTS', 5),
    'high_min_reports' => (int) env('TOWING_PATTERN_HIGH_MIN_REPORTS', 20),
    'city_timezones' => [
        'washington dc' => 'America/New_York',
        'atlanta' => 'America/New_York',
        'new york city' => 'America/New_York',
        'chicago' => 'America/Chicago',
        'houston' => 'America/Chicago',
        'austin' => 'America/Chicago',
        'dallas' => 'America/Chicago',
        'los angeles' => 'America/Los_Angeles',
    ],
];
