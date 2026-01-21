<?php

namespace Ashifin\AshPluginStarter\Frontend;

if (!defined('ABSPATH')) {
  exit;
}

final class Assets
{
  public function __construct()
  {
    add_action('wp_enqueue_scripts', [$this, 'enqueue']);
  }

  public function enqueue(): void
  {
    // Якщо потрібно підключати тільки на певних сторінках — додамо умови тут.
    // Наприклад: if (!is_singular()) return;

    $css_rel = 'assets/css/front.min.css';
    $js_rel  = 'assets/js/app.min.js';

    $css_path = ASH_PLUGIN_STARTER_PATH . $css_rel;
    $js_path  = ASH_PLUGIN_STARTER_PATH . $js_rel;

    if (file_exists($css_path)) {
      wp_enqueue_style(
        'ash-plugins-frontend',
        ASH_PLUGIN_STARTER_URL . $css_rel,
        [],
        (string) filemtime($css_path)
      );
    }

    if (file_exists($js_path)) {
      wp_enqueue_script(
        'ash-plugins-frontend',
        ASH_PLUGIN_STARTER_URL . $js_rel,
        [],
        (string) filemtime($js_path),
        true
      );

      // На майбутнє: дані в JS
      wp_add_inline_script(
        'ash-plugins-frontend',
        'window.ashPluginsFrontend = window.ashPluginsFrontend || {};',
        'before'
      );
    }
  }
}
