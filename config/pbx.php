<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default package
    |--------------------------------------------------------------------------
    |
    | Slug of the package new self-registered organizations start their trial on.
    |
    */

    'default_package' => env('PBX_DEFAULT_PACKAGE', 'starter'),

    /*
    |--------------------------------------------------------------------------
    | PBX drivers
    |--------------------------------------------------------------------------
    |
    | "asterisk" talks to a real Asterisk server over ARI/AMI. "simulator" is a
    | development/test stand-in and refuses to run when APP_ENV=production.
    |
    */

    'drivers' => [
        'asterisk' => App\Pbx\Drivers\AsteriskDriver::class,
        'simulator' => App\Pbx\Drivers\SimulatorDriver::class,
    ],

    'http_timeout' => (int) env('PBX_HTTP_TIMEOUT', 5),

    /*
    |--------------------------------------------------------------------------
    | PJSIP transport names
    |--------------------------------------------------------------------------
    |
    | The Asterisk transport each SIP trunk transport type uses. The defaults
    | match docs/asterisk/pjsip.conf. FreePBX names its transports after the
    | bind address instead: 0.0.0.0-udp, 0.0.0.0-tcp and 0.0.0.0-tls.
    |
    */

    'transports' => [
        'udp' => env('PBX_TRANSPORT_UDP', 'transport-udp'),
        'tcp' => env('PBX_TRANSPORT_TCP', 'transport-tcp'),
        'tls' => env('PBX_TRANSPORT_TLS', 'transport-tls'),
    ],

];
