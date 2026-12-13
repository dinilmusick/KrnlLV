<?php

declare(strict_types=1);

namespace KrnlLV;

use InvalidArgumentException;

final class KernelRegistry
{
    /** @var array<string, callable> */
    private array $services = [];

    public function register(string $name, callable $handler): void
    {
        if ($name === '') {
            throw new InvalidArgumentException('Service name cannot be empty.');
        }

        $this->services[$name] = $handler;
    }

    public function execute(string $name, array $payload = []): mixed
    {
        if (! isset($this->services[$name])) {
            throw new InvalidArgumentException("Unknown KrnlLV service: {$name}");
        }

        return ($this->services[$name])($payload);
    }

    /** @return list<string> */
    public function list(): array
    {
        return array_keys($this->services);
    }
}
