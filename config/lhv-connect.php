<?php

return [
    'tmp_folder' => '/tmp',
    'accounts' => [
        'sandbox' => [
            'url' => 'https://connect.prelive.lhv.eu',
            'cert' => [
                // Path to your .p12 file (private key + LHV public certificate)
                'path' => '',
                // Passphrase for the .p12 file
                'password' => '',
            ],
            // Path to root CA certificate provided by LHV
            'verify' => 'path_to_lhv_rootca.cer',
            // Seconds to wait for a response, and to establish the connection.
            // Optional — the client applies 20 and 5 when they are absent.
            // Do NOT set either to 0: that is Guzzle's "wait forever", which
            // turns an unresponsive endpoint into a hung process.
            'timeout' => 20,
            'connect_timeout' => 5,
            'IBAN' => '',
            'name' => '',
            'bic' => 'LHVBEE22',
        ],

        'live' => [
            'url' => 'https://connect.lhv.eu',
            'cert' => [
                // Path to your .p12 file (private key + LHV public certificate)
                'path' => '',
                // Passphrase for the .p12 file
                'password' => '',
            ],
            // Path to root CA certificate provided by LHV
            'verify' => 'path_to_lhv_rootca.cer',
            // See the sandbox account above.
            'timeout' => 20,
            'connect_timeout' => 5,
            'IBAN' => '',
            'name' => '',
            'bic' => 'LHVBEE22',
        ],

        // Add more accounts if needed...
    ],
];
