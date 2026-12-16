<?php

namespace LBHurtado\XCockpit;

use LogicException;

final class CockpitThemes
{
    /** @var array<string, string> */
    private array $shells = [];

    public function register(string $key, string $shell): void
    {
        if (isset($this->shells[$key]) && $this->shells[$key] !== $shell) {
            throw new LogicException("Cockpit theme [{$key}] already exists.");
        }

        if (! is_file($shell)) {
            throw new LogicException("Cockpit theme [{$key}] has no shell file.");
        }

        $this->shells[$key] = $shell;
    }

    public function has(string $key): bool
    {
        return isset($this->shells[$key]);
    }

    public function shell(string $key): string
    {
        return $this->shells[$key]
            ?? throw new LogicException("Cockpit theme [{$key}] is not installed.");
    }
}
