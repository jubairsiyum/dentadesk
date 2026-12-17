<?php

return [
    'modules' => [
        'dashboard' => ['label' => 'Dashboard', 'actions' => ['view']],
        'appointments' => ['label' => 'Appointments', 'actions' => ['view', 'manage']],
        'patients' => ['label' => 'Patients', 'actions' => ['view', 'manage']],
        'doctors' => ['label' => 'Doctors', 'actions' => ['view', 'manage']],
        'services' => ['label' => 'Services', 'actions' => ['view', 'manage']],
        'treatments' => ['label' => 'Treatments', 'actions' => ['view', 'manage']],
        'prescriptions' => ['label' => 'Prescriptions', 'actions' => ['view', 'manage']],
        'invoices' => ['label' => 'Invoices', 'actions' => ['view', 'manage']],
        'tooth_chart' => ['label' => 'Tooth Chart', 'actions' => ['view', 'manage']],
        'contact' => ['label' => 'Contact & Inbox', 'actions' => ['view', 'manage']],
        'users' => ['label' => 'Users', 'actions' => ['view', 'manage']],
        'roles' => ['label' => 'Roles', 'actions' => ['view', 'manage']],
    ],

    'roles' => [
        'administrator' => [
            'name' => 'Administrator',
            'description' => 'Full access to every module.',
            'permissions' => '*',
        ],
        'doctor' => [
            'name' => 'Doctor',
            'description' => 'Clinical work: patients, treatments, prescriptions and tooth chart.',
            'permissions' => [
                'dashboard.view',
                'appointments.view', 'appointments.manage',
                'patients.view', 'patients.manage',
                'doctors.view',
                'services.view',
                'treatments.view', 'treatments.manage',
                'prescriptions.view', 'prescriptions.manage',
                'invoices.view',
                'tooth_chart.view', 'tooth_chart.manage',
            ],
        ],
        'receptionist' => [
            'name' => 'Receptionist',
            'description' => 'Bookings, patient registration, billing and inbox.',
            'permissions' => [
                'dashboard.view',
                'appointments.view', 'appointments.manage',
                'patients.view', 'patients.manage',
                'doctors.view',
                'services.view',
                'invoices.view', 'invoices.manage',
                'contact.view', 'contact.manage',
            ],
        ],
        'dental-assistant' => [
            'name' => 'Dental Assistant',
            'description' => 'View-only access to schedules, patients and tooth chart.',
            'permissions' => [
                'dashboard.view',
                'appointments.view',
                'patients.view',
                'treatments.view',
                'tooth_chart.view',
                'services.view',
            ],
        ],
    ],
];
