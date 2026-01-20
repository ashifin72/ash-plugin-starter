<?php

namespace Ashifin\AshPluginStarter\Admin;

class Menu {

  public function __construct() {
    add_action('admin_menu', [$this, 'register_menu']);
  }

  public function register_menu(): void {
    add_menu_page(
      __('Ash Plugin', 'ash-plugin-starter'),
      __('Ash Plugin', 'ash-plugin-starter'),
      'manage_options',
      'ash-plugin-starter',
      [$this, 'render'],
      'dashicons-admin-generic'
    );
  }

  public function render(): void {
    require ASH_PLUGIN_STARTER_PATH . 'admin/settings.php';
  }
}
