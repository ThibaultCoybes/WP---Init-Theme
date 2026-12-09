<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Gère la balise <title> du site
add_action( 'after_setup_theme', function () {
    add_theme_support( 'title-tag' );
} );

add_action('wp_footer', function () {
    ?>
    <!-- Matomo -->
    <script>
      var _paq = window._paq = window._paq || [];
      _paq.push(['trackPageView']);
      _paq.push(['enableLinkTracking']);
      (function() {
        var u="//matomo-172-239-26-215.nip.io/";
        _paq.push(['setTrackerUrl', u+'matomo.php']);
        _paq.push(['setSiteId', '1']);
        var d=document, g=d.createElement('script'), s=d.getElementsByTagName('script')[0];
        g.async=true; g.src=u+'matomo.js'; s.parentNode.insertBefore(g,s);
      })();
    </script>
    <!-- End Matomo Code -->
    <?php
});
