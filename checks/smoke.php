<?php
defined( 'WP_CLI' ) && WP_CLI || exit;
if ( ! ( do_shortcode( '[category_digest category="missing-portfolio-smoke-term"]' ) === '<p>Category unavailable.</p>' ) ) {
    WP_CLI::error( 'Unexpected plugin behaviour.' );
}
WP_CLI::success( 'Smoke check passed.' );
