<?php

/*
 * This file is part of the beberlei/metrics project.
 *
 * For the full copyright and license information, please view the LICENSE.md
 * file that was distributed with this source code.
 */

namespace App\Tests\Functional;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class PrometheusTest extends WebTestCase
{
    public function testPrometheusEndpointExposesMetrics(): void
    {
        $client = self::createClient();
        $client->request('GET', '/');
        $client->request('GET', '/prometheus');

        self::assertResponseIsSuccessful();
        self::assertStringStartsWith('text/plain; version=0.0.4', (string) $client->getResponse()->headers->get('Content-Type'));
        self::assertStringContainsString('app_homepage_visits', (string) $client->getResponse()->getContent());
    }
}
