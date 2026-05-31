<?php
require_once dirname(__DIR__) . '/vendor/autoload.php';

use Core\Application;
use Core\Container\Container;
use Core\Database\Connection;
use Core\Database\DatabaseDriver;
use Core\Database\Model;
use Core\Database\MySQLDriver;
use Core\Database\QueryBuilder;
use Core\Http\Request;
use Core\Http\Router;
use Core\View\Engine;

$container = new Container();

$container->bind(DatabaseDriver::class, MySQLDriver::class);

$container->singleton(Connection::class, function (Container $c) {
    $config = require dirname(__DIR__) . '/config/database.php';
    return new Connection($c->make(DatabaseDriver::class), $config);
});

$container->singleton(QueryBuilder::class, function (Container $c) {
    return new QueryBuilder($c->make(Connection::class));
});

$container->singleton(Engine::class, function () {
    return new Engine(dirname(__DIR__) . '/app/Views');
});

$container->bind(Request::class, fn() => Request::fromGlobals());

Model::setQueryBuilder($container->make(QueryBuilder::class));

$router = new Router();
require dirname(__DIR__) . '/routes/web.php';

$app = new Application($container, $router);
$app->run();
