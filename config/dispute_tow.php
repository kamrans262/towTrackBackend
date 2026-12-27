<?php

return [
    'questions' => [
        'Was a tow-away or parking restriction sign clearly posted?',
        'Did the posted sign explain the restriction that led to the tow?',
        'Were you charged more than the rate shown or quoted?',
        'Were you given an itemized receipt or written explanation?',
        'Do you have photos, notices, receipts, or other records?',
        'Have you asked the city or tow company for the reason and review process?',
    ],
    'states' => [
        'Washington DC',
        'Georgia',
        'Texas',
        'Illinois',
        'New York',
        'California',
    ],
    'outcomes' => [
        'may_have_grounds' => [
            'label' => 'May have grounds',
            'description' => 'Some of your answers may be relevant to a dispute. Review the official instructions for your location and tow type.',
        ],
        'unclear' => [
            'label' => 'Unclear',
            'description' => 'More information may be needed. Gather your records and check the official review process for your location.',
        ],
        'unlikely' => [
            'label' => 'Unlikely',
            'description' => 'Your answers do not identify a clear issue to raise. Keep your records and check the official process if you still have concerns.',
        ],
    ],
    'general_next_steps' => [
        'Keep the tow receipt, notices, and payment records.',
        'Photograph signs, curb markings, and the location if possible.',
        'Ask the city or tow company for the reason, fee breakdown, and review process.',
    ],
    'state_instructions' => [],
    'scoring_rules' => [],
    'disclaimer' => 'This is general information, not legal advice. Rules vary by location. Check official sources or speak with a legal professional for your situation.',
];
