<?php

return [
    'modal' => [
        'form' => [
            'code' => [
                'actions' => [
                    'resend' => [
                        'notifications' => [
                            'throttled' => [
                                'title' => 'Túl sok újraküldési kísérlet. Várj egy kicsit, mielőtt új kódot kérsz.',
                            ],
                        ],
                    ],
                ],
                'messages' => [
                    'rate_limited' => 'Túl sok próbálkozás. Kérjük, próbáld újra később.',
                ],
            ],
        ],
    ],
];
