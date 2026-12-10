<?php

return [
    "languages" => [
        "detect" => true,
    ],
    'email' => [
        'transport' => [
          'type'     => 'smtp',
          'host'     => 'smtp.strato.de',
          'port'     => 465,
          'security' => true,
        ]
    ]
];
