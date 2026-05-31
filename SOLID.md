# SOLID Principles - Design Justification

This document explains how each SOLID principle is applied in my framework
and points to the specific files and methods where you can see it.

---

## S - Single Responsibility

Each class in the framework has one main job.

`Router` (`core/Http/Router.php`) registers routes and matches incoming
URLs to controller actions. It does not render views or run database
queries.

`Request` (`core/Http/Request.php`) wraps incoming HTTP input. The
`fromGlobals()` method builds a request from PHP superglobals, while
`input()` reads values from GET or POST data.

`Response` (`core/Http/Response.php`) holds the response body, status
code, and headers. It is responsible for sending output only.

`Engine` (`core/View/Engine.php`) renders PHP view files. It does not
know about routes, controllers, or database records.

`TaskController` (`app/Controllers/TaskController.php`) handles the task
manager workflow: validating project and task forms, choosing views,
redirecting after changes, and asking the models to persist data. It
never writes SQL directly.

`Project` and `Task` (`app/Models`) represent application data. They
handle persistence through the base model and query builder instead of
rendering HTML or reading HTTP input.

---

## O - Open/Closed

The database layer is open for extension but closed for modification.

`DatabaseDriver` (`core/Database/DatabaseDriver.php`) is an interface with
one method: `connect(array $config): PDO`.

`Connection` (`core/Database/Connection.php`) depends on this interface,
not on `MySQLDriver` directly. To add SQLite support, I can create a new
`SQLiteDriver` class that implements `DatabaseDriver` and change one
binding in `public/index.php`:

```php
$container->bind(DatabaseDriver::class, SQLiteDriver::class);
```

`Connection`, `QueryBuilder`, `Model`, and the task manager controllers
do not need to change.

---

## L - Liskov Substitution

`MySQLDriver` implements `DatabaseDriver` and returns a `PDO` object from
its `connect()` method. Any future driver must return the same type and
honor the same behavior.

`Connection` calls `$this->driver->connect($this->config)` and receives a
PDO connection regardless of the concrete driver. This makes database
drivers interchangeable wherever a `DatabaseDriver` is expected.

---

## I - Interface Segregation

The model contract is split into two small interfaces instead of one
large interface:

```php
interface Findable
{
    public static function all(): array;
    public static function find(int|string $id): ?static;
}

interface Persistable
{
    public function save(): void;
    public function delete(): void;
}
```

`Findable` lives in `core/Database/Findable.php`, and `Persistable` lives
in `core/Database/Persistable.php`, so both interfaces are autoloadable
through PSR-4. The abstract `Model` implements both because `Project` and
`Task` need reading and writing. A read-only report model could implement
only `Findable` and would not be forced to provide unused write methods.

---

## D - Dependency Inversion

High-level classes depend on abstractions, and the container wires
concrete implementations at runtime.

`Connection` takes a `DatabaseDriver` in its constructor, not a
`MySQLDriver`. `TaskController` takes an `Engine` in its constructor and
does not instantiate the view engine itself.

The `Container` (`core/Container/Container.php`) uses Reflection in
`resolveParam()` to read constructor type hints and automatically build
dependencies. Bindings are registered in `public/index.php`:

```php
$container->bind(DatabaseDriver::class, MySQLDriver::class);
$container->singleton(Engine::class, function () {
    return new Engine(dirname(__DIR__) . '/app/Views');
});
```

Controllers and models stay decoupled from the concrete database driver
and view engine setup. If the infrastructure changes, the binding code is
the place that changes.
