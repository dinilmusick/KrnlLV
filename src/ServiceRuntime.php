<?php
declare(strict_types=1);
namespace KrnlLV;

use GutLV\Semver;

final class ServiceRuntime
{
    public string $lifecycle = 'created';
    private array $services = [];
    private array $state = [];
    private array $bus = [];
    private array $channels = [];

    public function on(string $topic, callable $handler): void { $this->bus[$topic][] = $handler; }
    public function emit(string $topic, mixed $payload = null): void {
        foreach ($this->bus[$topic] ?? [] as $h) $h($payload);
    }
    public function register(string $id, string $version, array $capabilities = []): void {
        Semver::parse($version);
        $this->services[$id] = ['id' => $id, 'version' => $version, 'capabilities' => $capabilities];
    }
    public function discover(?string $capability = null): array {
        $all = array_values($this->services);
        if ($capability === null) return $all;
        return array_values(array_filter($all, fn($s) => in_array($capability, $s['capabilities'], true)));
    }
    public function setState(string $k, mixed $v): void { $this->state[$k] = $v; }
    public function getState(string $k, mixed $default = null): mixed { return $this->state[$k] ?? $default; }
    public function bind(string $ch, callable $fn): void { $this->channels[$ch][] = $fn; }
    public function send(string $ch, mixed $msg): array { return array_map(fn($f) => $f($msg), $this->channels[$ch] ?? []); }
    public function start(): void { $this->lifecycle = 'initializing'; $this->emit('lifecycle', $this->lifecycle); $this->lifecycle = 'running'; $this->emit('lifecycle', $this->lifecycle); }
    public function stop(): void { $this->lifecycle = 'stopping'; $this->emit('lifecycle', $this->lifecycle); $this->lifecycle = 'stopped'; $this->emit('lifecycle', $this->lifecycle); }
}
