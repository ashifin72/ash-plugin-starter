<?php

namespace Ashifin\AshPluginStarter;

class Autoloader {

  public static function register(): void {
    spl_autoload_register([self::class, 'autoload']);
  }

  private static function autoload(string $class): void {
    if (strpos($class, __NAMESPACE__) !== 0) {
      return;
    }

    $path = str_replace(
      [__NAMESPACE__ . '\\', '\\'],
      ['', DIRECTORY_SEPARATOR],
      $class
    );

    $file = ASH_PLUGIN_STARTER_PATH . 'src/' . $path . '.php';

    if (file_exists($file)) {
      require_once $file;
    }
  }
}

Autoloader::register();
