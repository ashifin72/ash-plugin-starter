<?php

namespace Ashifin\AshPluginStarter;

use Ashifin\AshPluginStarter\Admin\Menu;
use Ashifin\AshPluginStarter\Admin\Settings;
use Ashifin\AshPluginStarter\Admin\Assets;
use Ashifin\AshPluginStarter\Frontend\Assets as FrontendAssets;

class Init
{

  private static ?Init $instance = null;

  public static function get_instance(): Init
  {
    if (!self::$instance) {
      self::$instance = new self();
    }
    return self::$instance;
  }

  private function __construct()
  {
    $this->load_textdomain();

    if (is_admin()) {
      new Menu();
      new Settings();
      new Assets();
    }
    new FrontendAssets();

  }

  public function load_textdomain(): void
  {
    load_plugin_textdomain(
      'ash-plugin-starter',
      false,
      dirname(plugin_basename(ASH_PLUGIN_STARTER_FILE)) . '/languages'
    );
  }
}

