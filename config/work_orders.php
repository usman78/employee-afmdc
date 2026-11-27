<?php

return [
    // Department code => designated service department HOD employee code.
    'department_hods' => [
        '1' => '1226',
        '29' => '431'
    ],

    // Add employee codes from the current approved role roster before enabling live approval routing.
    'approvers' => [
        'manager_admin' => ['1226'],
        'COO' => [],
        'DGM' => [],
        'ED' => [],
        'DMD' => [],
        'MT' => [],
    ],
];
