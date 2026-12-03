<?php

return [
    'login_form' => [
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
        ],
    ],
];
