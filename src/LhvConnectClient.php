<?php

namespace Swiftmade\LhvConnect;

use GuzzleHttp\Client;
use GuzzleHttp\RequestOptions;

class LhvConnectClient extends Client
{
    private array $configuration;

    public function __construct(array $configuration)
    {
        $this->configuration = $configuration;

        $options = [
            'base_uri' => $this->configuration['url'],
            RequestOptions::CERT => [
                $this->configuration['cert']['path'],
                $this->configuration['cert']['password'],
            ],
            // Guzzle defaults BOTH of these to 0, which means "wait forever".
            //
            // On a caller with its own execution limit that is not a slow
            // request, it is a dead process: an unresponsive LHV endpoint holds
            // the request open until the caller is killed from outside. On AWS
            // Lambda (120s) this burned the whole invocation several times an
            // hour and killed every other task queued behind it in the same
            // process, including a once-daily job that then did not run for
            // seven days. Nothing was logged, because nothing failed — the
            // process simply ended.
            //
            // 20s covers the slowest observed LHV response with room to spare;
            // 5s to establish the mTLS connection. Both overridable per
            // environment for a caller that genuinely needs longer, but never
            // unset: a cap that fails one request is always better than one
            // that fails the process.
            RequestOptions::TIMEOUT => $this->configuration['timeout'] ?? 20,
            RequestOptions::CONNECT_TIMEOUT => $this->configuration['connect_timeout'] ?? 5,
        ];

        if (isset($this->configuration['ssl_key'])) {
            $options[RequestOptions::SSL_KEY] = [
                $this->configuration['ssl_key']['path'],
                $this->configuration['ssl_key']['password'],
            ];
        }

        if (isset($this->configuration['verify'])) {
            $options[RequestOptions::VERIFY] = $this->configuration['verify'];
        }

        // For testing purposes...
        if (isset($this->configuration['handler'])) {
            $options['handler'] = $this->configuration['handler'];
        }

        parent::__construct($options);
    }
}
