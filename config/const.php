<?php

return [
    'attendance' => [

        'updater' => [
            'pc' => 1,
            'smart_phone' => 2,
            'feature_phone' => 3,
            'manual' => 4,
        ],

    ],
    'approval' => [
        'status' => [
            'register' => 1,
            'update' => 2,
            'delete' => 99,
            'apply' => 10,
            'regain' => 11,
            'modify' => 14,
            'credit' => 18,
            'cancel' => 19,
            'approve' => 20,
            'decision' => 30,
            'canceldecision' => 39,
            'remand' => 12,
            'reject' => 13,
            'share' => 40,      
            'confirmed' => 80,      
        ],
        'flow_rank' => [
            'strategy' => 1,
            'chairman' => 2,
            'president' => 3,
            'officer' =>4 ,
            'seniormanager' => 5,
            'manager' => 6,
            'member' => 9,
            'keiei' => 10,
        ],
    ],
];
