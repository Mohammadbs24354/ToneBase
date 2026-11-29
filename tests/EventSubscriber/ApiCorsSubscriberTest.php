<?php

namespace App\\Tests\\EventSubscriber;

use App\\EventSubscriber\\ApiCorsSubscriber;
use PHPUnit\\Framework\\TestCase;
use Symfony\\Component\\HttpFoundation\\Request;
use Symfony\\Component\\HttpKernel\\Event\\RequestEvent;
use Symfony\\Component\\HttpKernel\\HttpKernelInterface;
use Symfony\\Component\\HttpKernel\\KernelInterface;

final class ApiCorsSubscriberTest extends TestCase
{
    private const FRONTEND_ORIGIN = 'https://mohammadbs24354.github.io';

    public function testAllowedPreflightReceivesCorsHeaders(): void
    {
        $kernel = $this->createMock(KernelInterface::class);
        $request = Request::create('/api/v1/instruments', 'OPTIONS', [], [], [], [
            'HTTP_ORIGIN' => self::FRONTEND_ORIGIN,
            'HTTP_ACCESS_CONTROL_REQUEST_METHOD' => 'GET',
        ]);
        $event = new RequestEvent($kernel, $request, HttpKernelInterface::MAIN_REQUEST);

        (new ApiCorsSubscriber([self::FRONTEND_ORIGIN]))->onKernelRequest($event);

        self::assertNotNull($event->getResponse());
        self::assertSame(204, $event->getResponse()->getStatusCode());
        self::assertSame(self::FRONTEND_ORIGIN, $event->getResponse()->headers->get('Access-Control-Allow-Origin'));
        self::assertStringContainsString('Authorization', $event->getResponse()->headers->get('Access-Control-Allow-Headers'));
    }

    public function testUnlistedOriginDoesNotReceiveCorsPermission(): void
    {
        $kernel = $this->createMock(KernelInterface::class);
        $request = Request::create('/api/v1/instruments', 'OPTIONS', [], [], [], [
            'HTTP_ORIGIN' => 'https://untrusted.example',
        ]);
        $event = new RequestEvent($kernel, $request, HttpKernelInterface::MAIN_REQUEST);

        (new ApiCorsSubscriber([self::FRONTEND_ORIGIN]))->onKernelRequest($event);

        self::assertNull($event->getResponse());
    }
}
