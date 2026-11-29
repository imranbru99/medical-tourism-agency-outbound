<?php

return [

    'brand_name' => env('BUSINESS_BRAND_NAME', env('APP_NAME', 'Crosscare Outbound Medical Travel')),

    'industry' => env('BUSINESS_INDUSTRY', 'medical_tourism_agency_outbound'),

    'job_label' => env('BUSINESS_JOB_LABEL', 'Job'),

    'service_area' => env('BUSINESS_SERVICE_AREA', 'Local metro area'),

    'modules' => [
        'leads' => true,
        'estimates' => true,
        'work_orders' => true,
        'vendors' => true,
        'purchase_orders' => true,
        'expenses' => true,
        'employees' => true,
        'contracts' => true,
        'assets' => true,
        'time_entries' => true,
        'invoice_items' => true,
        'activity_logs' => true,
        'ai' => true,
    ],

];
