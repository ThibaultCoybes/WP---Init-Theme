# Image officielle WordPress (variante PHP/Apache).
FROM wordpress:7.2-apache

# Le thème est copié DANS l'image (pas dans un volume).
# /usr/src/wordpress est la copie de WordPress que l'image installe
# dans /var/www/html au premier démarrage du conteneur.
COPY theme/init-theme /usr/src/wordpress/wp-content/themes/init-theme
