<?php

declare(strict_types=1);

namespace ksfraser\Wordpress\Woocommerce\Tests\Unit\DataStore;

use ksfraser\MockWordPress\TestCase;
use ksfraser\Wordpress\Woocommerce\DataStore\MetaTable;

final class MetaTableTest extends TestCase
{
    public function testBuildsCoreAndWooMetaTableInfo(): void
    {
        $post = new MetaTable('wp_', 'post');
        $this->assertSame(array(
            'table' => 'wp_postmeta',
            'object_id_field' => 'post_id',
            'meta_id_field' => 'meta_id',
        ), $post->info());

        $user = new MetaTable('wp_', 'user');
        $this->assertSame('umeta_id', $user->info()['meta_id_field']);

        $payment = new MetaTable('wp_', 'payment_token', 'payment_token_id');
        $info = $payment->info();
        $this->assertSame('wp_woocommerce_payment_tokenmeta', $info['table']);
        $this->assertSame('payment_token_id', $info['object_id_field']);
    }
}
