<?php
declare(strict_types=1);
namespace KrnlLV\Tests;

use KrnlLV\ServiceRuntime;
use PHPUnit\Framework\TestCase;

final class KrnlLVTest extends TestCase
{
    public function testRuntime(): void
    {
        $rt = new ServiceRuntime();
        $rt->start();
        $this->assertSame('running', $rt->lifecycle);
        $rt->register('auth', '1.0.0', ['oauth']);
        $this->assertCount(1, $rt->discover('oauth'));
        $rt->setState('ready', true);
        $this->assertTrue($rt->getState('ready'));
        $rt->bind('ping', fn($m) => "pong:$m");
        $this->assertSame(['pong:42'], $rt->send('ping', 42));
        $rt->stop();
        $this->assertSame('stopped', $rt->lifecycle);
    }
}
