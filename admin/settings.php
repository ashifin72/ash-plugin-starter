<div class="wrap">
  <h1><?php esc_html_e('Ash Plugin Starter', 'ash-plugin-starter'); ?></h1>
<? var_dump(get_locale());?>
  <form method="post" action="options.php">
    <?php
    settings_fields('ash-plugin-starter');
    do_settings_sections('ash-plugin-starter');
    submit_button();
    ?>
  </form>
  <?php
  echo '<pre style="background:#fff;padding:10px;border:1px solid #ddd;">';
  echo 'get_locale(): ' . esc_html(get_locale()) . PHP_EOL;
  echo 'determine_locale(): ' . esc_html(determine_locale()) . PHP_EOL;
  echo 'is_textdomain_loaded: ' . (is_textdomain_loaded('ash-plugin-starter') ? 'YES' : 'NO') . PHP_EOL;

  $mo = WP_LANG_DIR . '/plugins/ash-plugin-starter-' . determine_locale() . '.mo';
  echo 'Global MO exists: ' . (file_exists($mo) ? 'YES ' . $mo : 'NO') . PHP_EOL;

  $plugin_mo = ASH_PLUGIN_STARTER_PATH . 'languages/ash-plugin-starter-' . determine_locale() . '.mo';
  echo 'Plugin MO exists: ' . (file_exists($plugin_mo) ? 'YES ' . $plugin_mo : 'NO') . PHP_EOL;

  echo '</pre>';
  ?>

</div>
