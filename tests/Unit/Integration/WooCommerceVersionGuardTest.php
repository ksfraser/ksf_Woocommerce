<?php

declare(strict_types=1);

namespace ksfraser\Wordpress\Woocommerce\Tests\Unit\Integration;

use ksfraser\MockWordPress\TestCase;
use ksfraser\Wordpress\Woocommerce\Integration\WooCommerceVersionGuard;

final class WooCommerceVersionGuardTest extends TestCase
{
    public function testVersionGuard(): void
    {
        $guard = new WooCommerceVersionGuard();
        $this->assertTrue($guard->isCompatible('8.0.0', '3.0'));
        $this->assertFalse($guard->isCompatible('2.9.9', '3.0'));
    }
}
