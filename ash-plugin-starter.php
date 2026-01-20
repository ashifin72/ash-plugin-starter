<?php
/**
 * Plugin Name: Ash Plugin Starter
 * Description: Base starter template for Ash plugins.
 * Version: 0.1.0
 * Author: Ashifin
 * Text Domain: ash-plugin-starter
 * Domain Path: /languages
 */

if (!defined('ABSPATH')) {
  exit;
}

define('ASH_PLUGIN_STARTER_PATH', plugin_dir_path(__FILE__));
define('ASH_PLUGIN_STARTER_FILE', __FILE__);
define('ASH_PLUGIN_STARTER_URL', plugin_dir_url(__FILE__));
define('ASH_PLUGIN_STARTER_VERSION', '0.1.0');

// Autoload
require_once ASH_PLUGIN_STARTER_PATH . 'src/Autoloader.php';

// Init plugin
require_once ASH_PLUGIN_STARTER_PATH . 'init.php';
Ashifin\AshPluginStarter\Init::get_instance();

