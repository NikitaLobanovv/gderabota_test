<?php

return [
    /*
    |--------------------------------------------------------------------------
    | DaData API credentials
    |--------------------------------------------------------------------------
    | Free tier: https://dadata.ru/
    | Set DADATA_TOKEN and DADATA_SECRET in the project root .env file.
    */
    'token'  => env('DADATA_TOKEN', ''),
    'secret' => env('DADATA_SECRET', ''),
];
