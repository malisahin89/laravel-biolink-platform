<?php

use Laravel\Fortify\Features;

return [

    'guard' => 'web',
    'passwords' => 'users',
    'username' => 'email',
    'email' => 'email',
    'home' => '/admin',
    'lowercase_usernames' => false,

    // Left empty, failed sign-ins are counted per address and IP and answered on the form.
    'limiters' => ['login' => null],

    // Registration stays our own: the account is created only after the mailed code.
    'features' => [
        Features::resetPasswords(),
    ],

];
