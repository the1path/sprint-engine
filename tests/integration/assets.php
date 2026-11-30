<?php
/** SE-007 deterministic asset versions; no WordPress database required. */
define( 'ABSPATH', __DIR__ );
define( 'SPRINT_ENGINE_VERSION', '0.3.0' );
require dirname( __DIR__, 2 ) . '/src/Assets.php';

use ThePath\SprintEngine\Assets;

function check_asset( $ok, $label ) {
    if ( ! $ok ) { throw new RuntimeException( $label ); }
    echo "PASS: $label\n";
}
$file = tempnam( __DIR__, 'asset-' );
$relative = 'tests/integration/' . basename( $file );
try {
    file_put_contents( $file, 'first' );
    $time = filemtime( $file );
    $first = Assets::version( $relative );
    check_asset( $first === Assets::version( $relative ), 'Unchanged bytes have a stable version' );
    file_put_contents( $file, 'other' );
    touch( $file, $time );
    check_asset( $first !== Assets::version( $relative ), 'Changed bytes with identical size and timestamp change version' );
    touch( $file, $time + 10 );
    check_asset( Assets::version( $relative ) === SPRINT_ENGINE_VERSION . '-' . hash( 'sha256', 'other' ), 'Timestamp-only changes preserve cacheability' );
    check_asset( Assets::version( 'missing-asset.css' ) === SPRINT_ENGINE_VERSION, 'Missing file falls back safely' );
    check_asset( Assets::version( 'assets' ) === SPRINT_ENGINE_VERSION, 'Directory falls back safely' );
    foreach ( array( 'css/settings.css', 'js/settings-navigation.js', 'js/participant-settings.js', 'js/participant-notice.js', 'css/runner-settings.css', 'js/runner-settings.js', 'css/runner.css', 'js/runner.js', 'js/registration.js', 'css/dashboard.css', 'js/dashboard.js', 'css/structure-admin.css', 'js/structure-admin.js', 'js/runner-admin.js' ) as $asset ) {
        check_asset( Assets::version( 'assets/' . $asset ) === SPRINT_ENGINE_VERSION . '-' . hash_file( 'sha256', dirname( __DIR__, 2 ) . '/assets/' . $asset ), 'Runtime fingerprint: ' . $asset );
    }
} finally { unlink( $file ); }
