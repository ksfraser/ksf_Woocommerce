<?php

declare(strict_types=1);

namespace ksfraser\Wordpress\Woocommerce\DataStore;

final class MetaKeyPolicy
{
    public function prefixKey(string $key): string
    {
        return strpos($key, '_') === 0 ? $key : '_' . $key;
    }

    /**
     * @param array<int,string> $internalKeys
     */
    public function isInternal(string $key, array $internalKeys): bool
    {
        return in_array($key, $internalKeys, true) || stripos($key, 'wp_') === 0;
    }
}
