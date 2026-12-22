<?php
/**
 * Appearance → Swim Club: a short guide to setting up the theme for a club.
 *
 * The theme keeps no settings of its own. Colours, fonts, corners and the logo are set in the
 * Site Editor, so they stay WordPress settings and work with every block.
 *
 * @package SwimClub
 */

declare( strict_types = 1 );

namespace SwimClub;

use SwimClub\Contracts\Registrable;

defined( 'ABSPATH' ) || exit;

final class GettingStarted implements Registrable {

	private const SLUG = 'swim-club-start';

	public function register(): void {
		add_action( 'admin_menu', array( $this, 'menu' ) );
	}

	public function menu(): void {
		add_theme_page(
			__( 'Swim Club: getting started', 'swim-club' ),
			__( 'Swim Club', 'swim-club' ),
			'edit_theme_options',
			self::SLUG,
			array( $this, 'render' )
		);
	}

	public function render(): void {
		$styles   = admin_url( 'site-editor.php?p=%2Fstyles' );
		$editor   = admin_url( 'site-editor.php' );
		$new_page = admin_url( 'post-new.php?post_type=page' );
		$plugin   = admin_url( 'plugin-install.php?s=' . rawurlencode( 'Swim Club Manager' ) . '&tab=search&type=term' );
		$steps    = array(
			array(
				__( 'Choose the corners', 'swim-club' ),
				__( 'In Styles, open Browse styles and pick Sharp, the default or Rounded corners. Do this first: choosing a style resets the colours and fonts below.', 'swim-club' ),
				$styles,
				__( 'Open Styles', 'swim-club' ),
			),
			array(
				__( 'Set the club colours', 'swim-club' ),
				__( 'In Styles → Colors, pick one of the four palettes, then change any colour to match your club. Keep the text readable: the theme pairs every colour with a text colour that has enough contrast.', 'swim-club' ),
				$styles,
				__( 'Open Styles', 'swim-club' ),
			),
			array(
				__( 'Choose the fonts', 'swim-club' ),
				__( 'In Styles → Typography, pick Inter, Condensed or System fonts. You can upload your own font in the font library.', 'swim-club' ),
				$styles,
				__( 'Open Styles', 'swim-club' ),
			),
			array(
				__( 'Add the logo', 'swim-club' ),
				__( 'Open the header in the Site Editor, select the logo and upload your club logo.', 'swim-club' ),
				$editor,
				__( 'Open the Site Editor', 'swim-club' ),
			),
			array(
				__( 'Make the pages', 'swim-club' ),
				__( 'Add a new page and choose a starting layout: Home, Programmes, Training schedule, Competitions, About the club, For parents, Join the club and more. Use the template "Page without title" for pages that start with a photo header.', 'swim-club' ),
				$new_page,
				__( 'Add a page', 'swim-club' ),
			),
			array(
				__( 'Show club data (optional)', 'swim-club' ),
				__( 'With the Swim Club Manager plugin, the schedule, competition calendar, equipment catalogue, results and registration form come from the club database. The theme adds a pattern for each of them.', 'swim-club' ),
				$plugin,
				__( 'Find the plugin', 'swim-club' ),
			),
		);
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'Swim Club: getting started', 'swim-club' ); ?></h1>
			<p><?php esc_html_e( 'Six steps to make the theme your club’s own. Everything is set in the Site Editor, so you can change it any time.', 'swim-club' ); ?></p>
			<ol class="swim-club-steps" style="max-width:48rem">
				<?php foreach ( $steps as $step ) : ?>
					<li style="margin-bottom:1.25rem">
						<h2 style="margin:0 0 .25rem"><?php echo esc_html( $step[0] ); ?></h2>
						<p style="margin:0 0 .5rem"><?php echo esc_html( $step[1] ); ?></p>
						<a class="button" href="<?php echo esc_url( $step[2] ); ?>"><?php echo esc_html( $step[3] ); ?></a>
					</li>
				<?php endforeach; ?>
			</ol>
		</div>
		<?php
	}
}
