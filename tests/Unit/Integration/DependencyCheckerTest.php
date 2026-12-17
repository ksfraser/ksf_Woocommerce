<?php

declare(strict_types=1);

namespace ksfraser\Wordpress\Woocommerce\Tests\Unit\Integration;

use ksfraser\MockWordPress\TestCase;
use ksfraser\Wordpress\Woocommerce\Integration\DependencyChecker;

final class DependencyCheckerTest extends TestCase
{
    public function testReportsMissingDependencies(): void
    {
        $checker = new DependencyChecker(
            static function (string $name): bool {
                return $name === 'WC';
            },
            static function (string $name): bool {
                return $name === 'WC_Product';
            }
        );

        $this->assertFalse($checker->missingFunction('WC'));
        $this->assertTrue($checker->missingFunction('missing'));
        $this->assertFalse($checker->missingClass('WC_Product'));
        $this->assertTrue($checker->missingClass('Missing_Class'));
    }
}
