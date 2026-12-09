<?php

return [
    'driver' => env('HASH_DRIVER', 'argon2id'),
    'bcrypt' => ['rounds' => (int) env('BCRYPT_ROUNDS', 12)],
    'argon' => ['memory' => 65536, 'time' => 4, 'threads' => 1],
    'rehash_on_login' => true,
];
