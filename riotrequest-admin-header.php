<?php
/**
 * Shared riotrequest header for standalone plugin admin pages.
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'riotrequest_admin_header' ) ) {
	/**
	 * Render an admin page heading with optional summaries and actions.
	 *
	 * @param string        $title       Page title.
	 * @param string        $description Page description.
	 * @param string        $icon        Dashicon suffix.
	 * @param array         $summary     Display labels mapped to their values.
	 * @param array         $links       Action labels mapped to URLs.
	 * @param callable|null $actions     Optional renderer for interactive actions.
	 */
	function riotrequest_admin_header( $title, $description, $icon, array $summary = array(), array $links = array(), $actions = null ) {
		?>
		<header class="riot-suite-hero">
			<div class="riot-suite-hero-copy">
				<span class="riot-suite-brand"><span class="dashicons dashicons-<?php echo esc_attr( $icon ); ?>" aria-hidden="true"></span> riotrequest</span>
				<h1><?php echo esc_html( $title ); ?></h1>
				<p><?php echo esc_html( $description ); ?></p>
			</div>
			<?php if ( $summary || $links || $actions ) : ?>
				<div class="riot-suite-hero-aside">
					<?php if ( $summary ) : ?>
						<dl class="riot-suite-summary">
							<?php foreach ( $summary as $label => $value ) : ?>
								<div><dt><?php echo esc_html( $label ); ?></dt><dd><?php echo esc_html( $value ); ?></dd></div>
							<?php endforeach; ?>
						</dl>
					<?php endif; ?>
					<?php if ( $links || $actions ) : ?>
						<div class="riot-suite-hero-actions">
							<?php foreach ( $links as $label => $url ) : ?>
								<a class="riot-suite-hero-action" href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $label ); ?></a>
							<?php endforeach; ?>
							<?php if ( $actions ) { $actions(); } ?>
						</div>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</header>
		<hr class="wp-header-end">
		<?php
	}
}
