<?php
/** Source-derived expectations shared by the disposable Tutorial tests. */

function tutorial_owner_source() {
	$source = json_decode( file_get_contents( __DIR__ . '/tutorial-owner.json' ), true, 512, JSON_THROW_ON_ERROR );
	foreach ( array_keys( $source['steps'] ) as $index ) {
		$body = $source['steps'][ $index ]['content'];
		$body = strtr(
			$body,
			array(
				'href="/wp-admin/"' => 'href="' . wp_make_link_relative( admin_url() ) . '"',
				'href="/wp-admin/post-new.php?post_type=sprint_engine_sprint"' => 'href="' . wp_make_link_relative( admin_url( 'post-new.php?post_type=sprint_engine_sprint' ) ) . '"',
				'href="/sprint-engine/dashboard/"' => 'href="' . wp_make_link_relative( home_url( '/sprint-engine/dashboard/' ) ) . '"',
			)
		);
		if ( ! WP_Block_Type_Registry::get_instance()->is_registered( 'core/list-item' ) ) {
			// Adapt the saved source's modern list serialization to the exact floor.
			$body = strtr(
				$body,
				array(
					' class="wp-block-heading"' => '',
					' class="wp-block-list"' => '',
					"<!-- wp:list -->\n" => '',
					"</ul>\n<!-- /wp:list -->" => '</ul>',
					"<!-- wp:list-item -->\n" => '',
					"\n<!-- /wp:list-item -->\n\n" => '',
					"\n<!-- /wp:list-item -->" => '',
				)
			);
		}
		$source['steps'][ $index ]['content'] = $body;
	}
	return $source;
}
