<?php

namespace Swiftmade\LhvConnect\Tests;

use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\TestCase;
use GuzzleHttp\Handler\MockHandler;
use Swiftmade\LhvConnect\LhvConnect;
use Swiftmade\LhvConnect\LhvConnectClient;
use GuzzleHttp\Exception\ServerException;
use GuzzleHttp\Exception\RequestException;

class LhvConnectTest extends TestCase
{
    public function test_a_correct_heartbeat_request_data()
    {
        // Create a mock and queue two responses.
        $mock = new MockHandler([
            new Response(200, ['X-Foo' => 'Bar'], 'Hello, World'),
            new RequestException('Error Communicating with Server', new Request('GET', 'heartbeat')),
        ]);

        $handlerStack = HandlerStack::create($mock);

        $connect = new LhvConnect([
            'url' => 'https://connect.prelive.lhv.eu',
            'cert' => [
                'path' => __DIR__ . '/test_cert.p12',
                'password' => 'changeit',
            ],
            'handler' => $handlerStack,
        ]);

        $connect->sendHeartbeat();

        $this->assertEquals(
            '/heartbeat',
            $mock->getLastRequest()->getUri()->getPath()
        );

        // Make sure that the certificate is set correctly.
        $this->assertEquals(
            [
                __DIR__ . '/test_cert.p12',
                'changeit',
            ],
            $mock->getLastOptions()['cert']
        );
    }

    public function test_failed_heartbeat_request()
    {
        // Create a mock and queue two responses.
        $mock = new MockHandler([
            new Response(503, ['X-Foo' => 'Bar'], 'Service Unavailable'),
            new RequestException('Error Communicating with Server', new Request('GET', 'heartbeat')),
        ]);

        $handlerStack = HandlerStack::create($mock);

        $connect = new LhvConnect([
            'url' => 'https://connect.prelive.lhv.eu',
            'cert' => [
                'path' => __DIR__ . '/test_cert.p12',
                'password' => 'changeit',
            ],
            'handler' => $handlerStack,
        ]);

        $this->expectException(ServerException::class);
        $connect->sendHeartbeat();
    }

    /**
     * Guzzle defaults both timeouts to 0, which means wait forever. An
     * unresponsive LHV endpoint then holds the request open until the CALLER is
     * killed from outside, taking everything else in that process with it.
     * These must always be set to something finite.
     */
    public function test_requests_always_carry_a_timeout()
    {
        $client = new LhvConnectClient([
            'url' => 'https://connect.prelive.lhv.eu',
            'cert' => [
                'path' => __DIR__ . '/test_cert.p12',
                'password' => 'changeit',
            ],
        ]);

        $this->assertSame(20, $client->getConfig('timeout'));
        $this->assertSame(5, $client->getConfig('connect_timeout'));
    }

    public function test_timeouts_can_be_overridden_per_account()
    {
        $client = new LhvConnectClient([
            'url' => 'https://connect.prelive.lhv.eu',
            'cert' => [
                'path' => __DIR__ . '/test_cert.p12',
                'password' => 'changeit',
            ],
            'timeout' => 45,
            'connect_timeout' => 10,
        ]);

        $this->assertSame(45, $client->getConfig('timeout'));
        $this->assertSame(10, $client->getConfig('connect_timeout'));
    }
}
