<?php

declare(strict_types=1);

namespace ksfraser\Wordpress\Woocommerce\Integration;

/**
 * Detects plugin/runtime dependencies through injected predicates.
 *
 * @requirement NFR-001
 */
final class DependencyChecker
{
    /** @var callable */
    private $functionExists;

    /** @var callable */
    private $classExists;

    public function __construct(?callable $functionExists = null, ?callable $classExists = null)
    {
        $this->functionExists = $functionExists ?: static function (string $name): bool {
            return function_exists($name);
        };
        $this->classExists = $classExists ?: static function (string $name): bool {
            return class_exists($name);
        };
    }

    public function missingFunction(string $function): bool
    {
        return !($this->functionExists)($function);
    }

    public function missingClass(string $class): bool
    {
        return !($this->classExists)($class);
    }
}
