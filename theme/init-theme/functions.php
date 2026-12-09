<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Gère la balise <title> du site
add_action( 'after_setup_theme', function () {
    add_theme_support( 'title-tag' );
} );

// Le code de suivi Matomo sera ajouté ici à l'étape 2 (hook wp_footer)
