<?php

declare(strict_types=1);

namespace ksfraser\Wordpress\Woocommerce\Tests\Unit\DataStore;

use ksfraser\MockWordPress\TestCase;
use ksfraser\Wordpress\Woocommerce\DataStore\MetaKeyPolicy;

final class MetaKeyPolicyTest extends TestCase
{
    public function testPrefixesAndDetectsInternalKeys(): void
    {
        $policy = new MetaKeyPolicy();
        $this->assertSame('_sku', $policy->prefixKey('sku'));
        $this->assertSame('_sku', $policy->prefixKey('_sku'));
        $this->assertTrue($policy->isInternal('_sku', array('_sku')));
        $this->assertTrue($policy->isInternal('wp_nonce', array()));
        $this->assertFalse($policy->isInternal('custom', array()));
    }
}
