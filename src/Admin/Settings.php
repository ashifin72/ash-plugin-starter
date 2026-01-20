<?php

namespace Ashifin\AshPluginStarter\Admin;

class Settings {

  public function __construct() {
    add_action('admin_init', [$this, 'register']);
  }

  public function register(): void {

    register_setting(
      'ash-plugin-starter',
      'ash_plugin_starter_settings',
      ['type' => 'array', 'default' => []]
    );

    add_settings_section(
      'ash_plugin_starter_main',
      __('General', 'ash-plugin-starter'),
      '__return_null',
      'ash-plugin-starter'
    );
  }
}
