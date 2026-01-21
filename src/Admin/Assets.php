<?php

namespace Ashifin\AshPluginStarter\Admin;

if (!defined('ABSPATH')) {
  exit;
}

final class Assets
{
  /**
   * Menu slug твоєї сторінки (має збігатися з add_menu_page slug)
   */
  private string $page_slug = 'ash-plugin-starter';

  public function __construct()
  {
    add_action('admin_enqueue_scripts', [$this, 'enqueue']);
  }

  public function enqueue(string $hook_suffix): void
  {
    // Підключаємо тільки на сторінці плагіна
    // Для top-level menu hook зазвичай виглядає як: "toplevel_page_{slug}"
    if ($hook_suffix !== 'toplevel_page_' . $this->page_slug) {
      return;
    }

    $css_rel = 'assets/css/admin.min.css';
    $js_rel  = 'assets/js/ash-admin.js';

    $css_path = ASH_PLUGIN_STARTER_PATH . $css_rel;
    $js_path  = ASH_PLUGIN_STARTER_PATH . $js_rel;

    $css_ver = file_exists($css_path) ? (string) filemtime($css_path) : ASH_PLUGIN_STARTER_VERSION;
    $js_ver  = file_exists($js_path)  ? (string) filemtime($js_path)  : ASH_PLUGIN_STARTER_VERSION;

    wp_enqueue_style(
      'ash-plugins-admin',
      ASH_PLUGIN_STARTER_URL . $css_rel,
      [],
      $css_ver
    );

    wp_enqueue_script(
      'ash-plugins-admin',
      ASH_PLUGIN_STARTER_URL . $js_rel,
      ['jquery'],
      $js_ver,
      true
    );

    // Якщо треба передати дані в JS (на майбутнє)
    wp_localize_script('ash-plugins-admin', 'ashPluginsAdmin', [
      'ajaxUrl' => admin_url('admin-ajax.php'),
      'nonce'   => wp_create_nonce('ash-plugins-admin'),
    ]);
  }
}

