<?php
namespace Core\Container;

use Closure;
use Exception;
use ReflectionClass;
use ReflectionNamedType;
use ReflectionParameter;

class Container
{
    private array $bindings  = [];
    private array $instances = [];

    public function bind(string $abstract, string|Closure $concrete): void
    {
        $this->bindings[$abstract] = $concrete;
    }

    public function singleton(string $abstract, string|Closure $concrete): void
    {
        $this->bindings[$abstract]  = $concrete;
        $this->instances[$abstract] = null;
    }

    public function make(string $abstract): mixed
    {
        if (array_key_exists($abstract, $this->instances)
            && $this->instances[$abstract] !== null) {
            return $this->instances[$abstract];
        }

        $concrete = $this->bindings[$abstract] ?? $abstract;

        $instance = $concrete instanceof Closure
            ? $concrete($this)
            : $this->build($concrete);

        if (array_key_exists($abstract, $this->instances)) {
            $this->instances[$abstract] = $instance;
        }

        return $instance;
    }

    private function build(string $class): mixed
    {
        $reflector = new ReflectionClass($class);

        if (!$reflector->isInstantiable()) {
            throw new Exception("Class [{$class}] is not instantiable.");
        }

        $constructor = $reflector->getConstructor();
        if ($constructor === null) {
            return new $class();
        }

        $params = array_map(
            fn(ReflectionParameter $p) => $this->resolveParam($p),
            $constructor->getParameters()
        );

        return $reflector->newInstanceArgs($params);
    }

    private function resolveParam(ReflectionParameter $param): mixed
    {
        $type = $param->getType();

        if ($type instanceof ReflectionNamedType && !$type->isBuiltin()) {
            return $this->make($type->getName());
        }

        if ($param->isDefaultValueAvailable()) {
            return $param->getDefaultValue();
        }

        throw new Exception("Cannot resolve parameter [{$param->getName()}].");
    }
}
