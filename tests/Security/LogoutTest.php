<?php

namespace App\Tests\Security;

use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class LogoutTest extends WebTestCase
{
    #[DataProvider('provideReturnToStaysOnTheSiteCases')]
    public function testReturnToStaysOnTheSite(string $returnTo, string $expectedLocation): void
    {
        $client = static::createClient();
        $client->request('GET', '/login/alice');

        $client->request('GET', '/logout', ['returnTo' => $returnTo]);

        self::assertResponseRedirects($expectedLocation);
    }

    public static function provideReturnToStaysOnTheSiteCases(): iterable
    {
        yield 'path' => ['/tasks', 'http://localhost/tasks'];
        yield 'absolute URL' => ['https://evil.example', 'http://localhost/https://evil.example'];
        yield 'protocol-relative URL' => ['//evil.example', 'http://localhost/evil.example'];
        yield 'backslash' => ['/\evil.example', 'http://localhost/\evil.example'];
        yield 'no leading slash' => ['evil.example', 'http://localhost/evil.example'];
    }

    public function testWithoutReturnToTheFirewallTargetApplies(): void
    {
        $client = static::createClient();
        $client->request('GET', '/login/alice');

        $client->request('GET', '/logout');

        self::assertResponseRedirects('http://localhost/');
    }
}
