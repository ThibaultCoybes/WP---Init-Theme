<?php
// Landing page cartoon : Gribouille
if (!defined('ABSPATH')) {
    exit;
}

$merci   = isset($_GET['merci']);
$erreur  = isset($_GET['erreur']);
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class('gribouille'); ?>>
<?php wp_body_open(); ?>

<header class="haut">
    <a class="logo" href="<?php echo esc_url(home_url('/')); ?>">Gribouille!</a>
    <a class="btn btn-petit" href="#inscription">Je m'inscris</a>
</header>

<main>

    <!-- HERO -->
    <section class="hero">
        <div class="hero-texte">
            <h1>Des idées <span class="surligne">complètement</span> gribouillées</h1>
            <p class="chapeau">
                Gribouille, c'est la petite bête qui transforme tes brouillons en trucs rigolos.
                Pas de chichi, pas de costard, juste des traits épais et de la bonne humeur.
            </p>
            <p>
                <a class="btn" href="#inscription">Rejoindre la bande</a>
                <a class="btn btn-bleu" href="#comment">Comment ça marche ?</a>
            </p>
        </div>

        <div class="hero-image" aria-hidden="true">
            <svg class="mascotte" viewBox="0 0 320 320" xmlns="http://www.w3.org/2000/svg" role="img">
                <!-- ombre au sol -->
                <ellipse cx="160" cy="292" rx="95" ry="14" fill="#000" opacity=".18"/>
                <!-- bras -->
                <path d="M62 190 Q22 160 38 126" fill="none" stroke="#111" stroke-width="10" stroke-linecap="round"/>
                <path d="M258 190 Q298 160 282 126" fill="none" stroke="#111" stroke-width="10" stroke-linecap="round"/>
                <!-- corps -->
                <path d="M160 36 C245 30 290 110 276 192 C266 258 214 288 160 288 C106 288 54 258 44 192 C30 110 75 42 160 36 Z"
                      fill="#ffd23f" stroke="#111" stroke-width="8" stroke-linejoin="round"/>
                <!-- joues -->
                <ellipse cx="96" cy="180" rx="20" ry="12" fill="#ff6b9d" opacity=".85"/>
                <ellipse cx="224" cy="180" rx="20" ry="12" fill="#ff6b9d" opacity=".85"/>
                <!-- yeux -->
                <g class="oeil" data-cx="122" data-cy="130">
                    <circle cx="122" cy="130" r="30" fill="#fff" stroke="#111" stroke-width="7"/>
                    <circle class="pupille" cx="122" cy="130" r="12" fill="#111"/>
                </g>
                <g class="oeil" data-cx="198" data-cy="130">
                    <circle cx="198" cy="130" r="30" fill="#fff" stroke="#111" stroke-width="7"/>
                    <circle class="pupille" cx="198" cy="130" r="12" fill="#111"/>
                </g>
                <!-- bouche -->
                <path d="M118 208 Q160 252 202 208 Z" fill="#fff" stroke="#111" stroke-width="7" stroke-linejoin="round"/>
                <!-- petites jambes -->
                <path d="M120 286 L116 306 M200 286 L204 306" stroke="#111" stroke-width="9" stroke-linecap="round"/>
            </svg>
            <span class="bulle">Salut !</span>
        </div>
    </section>

    <!-- 3 CARTES -->
    <section class="cartes" id="quoi">
        <article class="carte carte-rose">
            <h2>Ça gribouille</h2>
            <p>Tu jettes une idée en vrac, Gribouille la range dans une jolie case bien épaisse.</p>
        </article>
        <article class="carte carte-bleue">
            <h2>Ça rigole</h2>
            <p>Les trucs sérieux deviennent drôles, les trucs drôles deviennent encore plus drôles.</p>
        </article>
        <article class="carte carte-verte">
            <h2>Ça se partage</h2>
            <p>Un lien, un clic, et toute la bande voit ton chef-d'œuvre sans rien installer.</p>
        </article>
    </section>

    <!-- 3 ETAPES -->
    <section class="etapes" id="comment">
        <h2 class="titre-section">Comment ça marche ?</h2>
        <ol>
            <li><span class="num">1</span> Tu t'inscris avec ton email, ça prend dix secondes.</li>
            <li><span class="num">2</span> Tu reçois des nouvelles de Gribouille quand il y en a.</li>
            <li><span class="num">3</span> Tu gribouilles avec nous, c'est tout.</li>
        </ol>
    </section>

    <!-- INSCRIPTION -->
    <section class="inscription" id="inscription">
        <h2 class="titre-section">Rejoins la bande</h2>

        <?php if ($merci) : ?>
            <p class="message message-ok">Merci ! Gribouille a bien noté ton email.</p>
        <?php elseif ($erreur) : ?>
            <p class="message message-ko">Oups, il y a eu un souci. Vérifie ton email et réessaie.</p>
        <?php endif; ?>

        <form class="formulaire" method="post" action="<?php echo esc_url(admin_url('admin-ajax.php')); ?>">
            <input type="hidden" name="action" value="gribouille_signup">

            <label for="prenom">Ton prénom (ou ton surnom)</label>
            <input type="text" id="prenom" name="prenom" maxlength="60" autocomplete="given-name">

            <label for="email">Ton email</label>
            <input type="email" id="email" name="email" required maxlength="120" autocomplete="email">

            <?php
            // Champs anti-robots : ajoutés à l'étape 2 (functions.php)
            if (function_exists('gribouille_champs_piege')) {
                gribouille_champs_piege();
            }
            ?>

            <button class="btn" type="submit">C'est parti !</button>
        </form>
    </section>

</main>

<footer class="pied">
    <p>Fait avec des gros traits noirs · <?php echo esc_html(date('Y')); ?> · Gribouille</p>
</footer>

<?php wp_footer(); ?>
</body>
</html>