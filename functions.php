<?php
if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
    error_log( '[MYTHEME] functions.php geladen' );
}
define( 'WP_DEBUG', true );
define( 'WP_DEBUG_LOG', true );   // schreibt alles nach wp-content/debug.log
define( 'WP_DEBUG_DISPLAY', false ); // verhindert die Ausgabe im Front‑End

add_filter('the_content', 'my_formatter', 999);
/* functions.php des TwentyTwentyFive‑Child‑Themes */

/**
 * Styles und Scripts des Child‑Themes einbinden.
 */
function twentytwentyfive_child_assets() {

    // ----- Parent‑Styles (falls nötig) -----
    // Das Parent‑Theme lädt bereits seine Styles, aber falls du
    // etwas überschreiben willst, kannst du das hier ergänzen:
    // wp_enqueue_style(
    //     'twentytwentyfive-parent-style',
    //     get_template_directory_uri() . '/style.css'
    // );

    // ----- Child‑Style (optional) -----
    wp_enqueue_style(
        'twentytwentyfive-child-style',
        get_stylesheet_directory_uri() . '/style.css',
        array(),                // Abhängigkeiten (z. B. Parent‑Style)
        wp_get_theme()->get('Version')
    );

 // —–––––––––––––––––––––––––
    // 2. JavaScript für den Audio‑Player
    // —–––––––––––––––––––––––––
    wp_enqueue_script(
        'twentytwentyfive-audio-player',                     // eindeutiger Handle
        get_stylesheet_directory_uri() . '/js/script.js',    // Pfad zur Datei im Child‑Theme
        array(),                                             // keine Abhängigkeiten (falls du jQuery brauchst, hier ['jquery'] rein)
        wp_get_theme()->get('Version'),                      // Version → Cache‑Bust
        true                                                 // in den Footer laden → nach dem DOM
    );

    wp_add_inline_script('mein-script', $inline_script);
    
}
add_action( 'wp_enqueue_scripts', 'twentytwentyfive_child_assets' );


function mein_child_theme_script() 
/*{
    wp_enqueue_script(
        'accessibility-script', // Eindeutiger Handle-Name für das Skript
        'https://cdn.consentmanager.net/delivery/js/accessibility.min.js', // URL des Skripts
        array(), // Abhängigkeiten (falls vorhanden)
        null, // Versionsnummer (optional)
        true // Skript in der Fußzeile laden
    );
*/
}
    // Inline Script, um die Attribute hinzuzufügen
    $inline_script = '
        document.addEventListener("DOMContentLoaded", function() {
            var scriptTag = document.querySelector("script[src=\'https://cdn.consentmanager.net/delivery/js/accessibility.min.js\']");
            if (scriptTag) {
                scriptTag.setAttribute("data-acc-accid", "1b99c3421057");
                scriptTag.setAttribute("data-acc-host", "delivery.consentmanager.net");
                scriptTag.setAttribute("data-acc-cdn", "cdn.consentmanager.net");
            }
        });
    ';

    wp_add_inline_script('accessibility-script', $inline_script);
}

add_action('wp_enqueue_scripts', 'mein_child_theme_script');

/**
 * Material Symbols Outlined – Google Fonts einbinden.
 */
function mytheme_register_material_icons() {

    // 1️⃣ URL – korrekt escaped und https
    $font_url = esc_url_raw(
        'https://fonts.googleapis.com/css2?' .
        'family=Material+Symbols+Outlined:wght@100' .
        '&display=swap' .                         // optional: schnelleres Rendering
        '&icon_names=contact_support,dns,gavel,home,local_police,menu_book,voting_chip,warning'
    );

    // 2️⃣ Stil registrieren – eindeutiger Handle mit Präfix
    wp_register_style(
        'mytheme-material-icons',   // Handle
        $font_url,                  // Quelle
        array(),                    // keine Abhängigkeiten
        null,                       // Version – Google kümmert sich um Caching
        'all'                       // Media
    );

    // 3️⃣ Optional: Preconnect‑Header für bessere Performance
    // (funktioniert nur, wenn du das Theme‑Header‑Hook nutzt)
    add_action( 'wp_head', function () {
        echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
        echo '<link rel="preconnect" href="https://fonts.googleapis.com">' . "\n";
    } );

    // 4️⃣ Enqueue – sofort ausgeben (im <head>)
    wp_enqueue_style( 'mytheme-material-icons' );
}
add_action( 'wp_enqueue_scripts', 'mytheme_register_material_icons' );

function my_formatter($content) {
$replace = array(" noreferrer" => "" );
$new_content = strtr($content, $replace);
return $new_content;
}

function einhornkrieger_register_block_styles() {
    register_block_style( 'core/paragraph', [
        'name'  => 'bold-red',
        'label' => __('Bold Red', 'einhornkrieger-twenty-twenty-five-child-theme'),
    ]);
}
add_action( 'init', 'einhornkrieger_register_block_styles' );

function einhornkrieger_register_block_patterns() {
    register_block_pattern(
        'einhornkrieger/custom-pattern',
        [
            'title'   => __('Custom Pattern', 'einhornkrieger-twenty-twenty-five-child-theme'),
            'content' => '<!-- wp:paragraph --><p>' . __('Inhalt hier', 'einhornkrieger-twenty-twenty-five-child-theme') . '</p><!-- /wp:paragraph -->',
        ]
    );
}
add_action( 'init', 'einhornkrieger_register_block_patterns' );
