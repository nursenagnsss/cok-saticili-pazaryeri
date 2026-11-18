<?php

declare(strict_types=1);

namespace App\Core;

use App\Exception\NotFoundException;

final class Router
{
    /** @var list<array{0:string,1:string,2:callable}> */
    private array $routes = [];

    public function add(string $method, string $path, callable $handler): void
    {
        $regex = '#^' . preg_replace('#\{(\w+)\}#', '(?P<$1>[^/]+)', $path) . '$#';
        $this->routes[] = [$method, $regex, $handler];
    }

    public function get(string $path, callable $h): void
    {
        $this->add('GET', $path, $h);
    }

    public function post(string $path, callable $h): void
    {
        $this->add('POST', $path, $h);
    }

    public function dispatch(string $method, string $uri): mixed
    {
        $path = rtrim((string) parse_url($uri, PHP_URL_PATH), '/') ?: '/';
        foreach ($this->routes as [$m, $regex, $handler]) {
            if ($m === $method && preg_match($regex, $path, $found)) {
                $params = array_filter($found, 'is_string', ARRAY_FILTER_USE_KEY);
                $params = array_map(fn (string $v) => ctype_digit($v) ? (int) $v : $v, $params);

                return $handler(...$params);
            }
        }
        throw new NotFoundException('Sayfa bulunamadı.');
    }
}
