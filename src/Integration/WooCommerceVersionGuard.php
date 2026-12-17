<?php

declare(strict_types=1);

namespace ksfraser\Wordpress\Woocommerce\Integration;

final class WooCommerceVersionGuard
{
    public function isCompatible(string $actual, string $minimum): bool
    {
        if ($minimum === '') {
            return true;
        }

        return version_compare($this->normalize($actual), $this->normalize($minimum), '>=');
    }

    private function normalize(string $version): string
    {
        return ltrim(trim($version), "vV");
    }
}
