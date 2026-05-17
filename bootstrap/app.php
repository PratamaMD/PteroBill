<?php
use Illuminate\Foundation\Application;
$app = new Application(dirname(__DIR__));
$app->useAppPath('app');
$app->useDatabasePath('database');
$app->useLangPath('resources/lang');
$app->usePublicPath('public');
$app->useStoragePath('storage');
$app->singleton(Illuminate\Contracts\Console\Kernel::class, App\Console\Kernel::class);
$app->singleton(Illuminate\Contracts\Debug\ExceptionHandler::class, App\Exceptions\Handler::class);
return $app;
