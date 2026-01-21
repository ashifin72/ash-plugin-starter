<div class="wrap ash-starter__wrap">
  <h1><?php esc_html_e('Ash Plugin Starter', 'ash-plugin-starter'); ?></h1>

  <form method="post" action="options.php">
    <?php
    settings_fields('ash-plugin-starter');
    do_settings_sections('ash-plugin-starter');
    submit_button();
    ?>
  </form>


</div>
