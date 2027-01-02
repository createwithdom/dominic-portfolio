<?php
/** A4 version of the portfolio. Open /portfolio-print/ while logged in, print, and choose Save as PDF. */
defined( 'ABSPATH' ) || exit;
$roles    = dominic_roles();
$skills   = dominic_skills();
$projects = array_values( array_filter( dominic_items( 'project' ), fn( $post ) => ! dominic_is_sample( $post->ID ) ) );
$first    = intdiv( min( array_column( $roles, 'from' ) ), 12 );
$last     = (int) wp_date( 'Y' ) + 1;
$span     = ( $last - $first ) * 12;
$short    = static fn( string $url ): string => untrailingslashit( preg_replace( '#^https?://(www\.)?#', '', $url ) );
$foot     = static function () use ( $short ): void {
	printf( '<footer><span>%s</span><a href="%s">%s</a></footer>', esc_html( get_bloginfo( 'name' ) ), esc_url( 'mailto:' . dominic_setting( 'email' ) ), esc_html( dominic_setting( 'email' ) ) );
};
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="robots" content="noindex">
<title><?php echo esc_html( get_bloginfo( 'name' ) . ' portfolio' ); ?></title>
<link rel="stylesheet" href="<?php echo esc_url( get_theme_file_uri( 'assets/css/print.css' ) ); ?>">
</head>
<body>
<section class="sheet cover">
	<p class="name"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/mark.svg' ) ); ?>" alt=""><?php bloginfo( 'name' ); ?></p>
	<div class="cover__row">
		<div>
			<h1><span class="red"><?php echo esc_html( dominic_setting( 'hero_red' ) ); ?></span><br><span class="blue"><?php echo esc_html( dominic_setting( 'hero_blue' ) ); ?></span></h1>
			<p class="lead"><?php echo esc_html( dominic_setting( 'intro_all' ) ); ?></p>
		</div>
		<div class="d"><i></i><div><?php dominic_portrait(); ?></div></div>
	</div>
	<dl class="numbers">
		<?php foreach ( dominic_rows( dominic_setting( 'numbers' ), 3 ) as $row ) : ?>
			<div><dt><?php echo esc_html( $row[1] ); ?></dt><dd class="<?php echo 'marketing' === $row[2] ? 'red' : 'blue'; ?>"><?php echo esc_html( $row[0] ); ?></dd></div>
		<?php endforeach; ?>
	</dl>
	<ul class="reach">
		<li><a href="<?php echo esc_url( 'mailto:' . dominic_setting( 'email' ) ); ?>"><?php echo esc_html( dominic_setting( 'email' ) ); ?></a></li>
		<li><?php echo esc_html( dominic_setting( 'phone' ) ); ?></li>
		<li><a href="<?php echo esc_url( dominic_setting( 'linkedin' ) ); ?>"><?php echo esc_html( $short( dominic_setting( 'linkedin' ) ) ); ?></a></li>
		<li><a href="<?php echo esc_url( dominic_setting( 'github' ) ); ?>"><?php echo esc_html( $short( dominic_setting( 'github' ) ) ); ?></a></li>
		<li><?php echo esc_html( dominic_setting( 'location' ) ); ?></li>
	</ul>
</section>

<section class="sheet">
	<h2>Career timeline</h2>
	<div class="chart">
		<div class="chart__years"><?php for ( $year = $first; $year < $last; $year++ ) : ?><span><?php echo (int) $year; ?></span><?php endfor; ?></div>
		<?php
		foreach ( $roles as $role ) :
			$red  = in_array( 'marketing', $role['groups'], true );
			$kind = $red && count( $role['groups'] ) > 1 ? 'both' : ( $red ? 'is-red' : 'is-blue' );
			?>
			<div class="chart__row"><span><?php echo esc_html( $role['name'] ); ?></span><div><i class="<?php echo esc_attr( $kind ); ?>" style="left:<?php echo esc_attr( round( ( $role['from'] - $first * 12 ) / $span * 100, 2 ) ); ?>%;width:<?php echo esc_attr( round( ( $role['to'] - $role['from'] ) / $span * 100, 2 ) ); ?>%"></i></div></div>
		<?php endforeach; ?>
	</div>
	<h2>Markets I’ve worked in</h2>
	<ul class="markets">
		<?php foreach ( dominic_rows( dominic_setting( 'markets' ), 3 ) as $row ) : ?><li><strong><?php echo esc_html( $row[1] ); ?></strong><span><?php echo esc_html( $row[2] ); ?></span></li><?php endforeach; ?>
	</ul>
	<?php $foot(); ?>
</section>

<?php foreach ( array_chunk( $roles, 6 ) as $page => $group ) : ?>
<section class="sheet">
	<?php if ( 0 === $page ) : ?><h2>Experience and education</h2><?php endif; ?>
	<div class="roles">
		<?php foreach ( $group as $role ) : ?>
			<article><p class="soft"><?php echo esc_html( $role['dates'] ); ?></p><div><h3><?php echo esc_html( $role['name'] ); ?></h3><p><strong><?php echo esc_html( $role['title'] ); ?></strong></p><?php if ( $role['result'] ) : ?><p class="red"><strong><?php echo esc_html( $role['result'] ); ?></strong></p><?php endif; ?><p><?php echo esc_html( $role['text'] ); ?></p></div></article>
		<?php endforeach; ?>
	</div>
	<?php if ( 1 === $page ) : ?>
	<h2>Courses and certificates</h2>
	<?php foreach ( dominic_rows( dominic_setting( 'certificates' ), 2 ) as $row ) : ?><p><strong><?php echo esc_html( $row[0] ); ?></strong>, <?php echo esc_html( $row[1] ); ?></p><?php endforeach; ?>
	<h2>Tools and stack</h2>
	<?php foreach ( dominic_rows( dominic_setting( 'tools' ), 2 ) as $row ) : ?><p><strong><?php echo esc_html( $row[0] ); ?></strong>: <?php echo esc_html( $row[1] ); ?></p><?php endforeach; ?>
	<?php endif; ?>
	<?php $foot(); ?>
</section>
<?php endforeach; ?>

<section class="sheet">
	<h2>Skills, with proof</h2>
	<p class="soft">The number is how many jobs and projects in this portfolio used each skill.</p>
	<div class="three">
		<?php foreach ( dominic_groups() as $group => $label ) : ?>
			<div><h3 class="rule <?php echo 'marketing' === $group ? 'rule--red' : ''; ?>"><?php echo esc_html( $label ); ?></h3><ul class="count">
				<?php foreach ( array_filter( $skills, fn( $skill ) => $skill['group'] === $group ) as $skill ) : ?><li><?php echo esc_html( $skill['name'] ); ?><b><?php echo count( $skill['used'] ); ?></b></li><?php endforeach; ?>
			</ul></div>
		<?php endforeach; ?>
	</div>
	<h2>What I can take on</h2>
	<div class="three">
		<?php foreach ( dominic_groups() as $group => $label ) : ?>
			<div><h3 class="rule <?php echo 'marketing' === $group ? 'rule--red' : ''; ?>"><?php echo esc_html( $label ); ?></h3><ul>
				<?php foreach ( array_filter( dominic_items( 'service' ), fn( $post ) => get_post_meta( $post->ID, 'service_group', true ) === $group ) as $service ) : ?><li><?php echo esc_html( get_the_title( $service ) ); ?></li><?php endforeach; ?>
			</ul></div>
		<?php endforeach; ?>
	</div>
	<?php $foot(); ?>
</section>

<?php foreach ( array_chunk( $projects, 3 ) as $page => $group ) : ?>
	<section class="sheet">
		<?php if ( 0 === $page ) : ?><h2>Work</h2><?php endif; ?>
		<?php
		foreach ( $group as $project ) :
			$url  = (string) get_post_meta( $project->ID, 'project_url', true );
			$code = (string) get_post_meta( $project->ID, 'project_code', true );
			$used = wp_get_post_terms( $project->ID, 'skill', array( 'fields' => 'names' ) );
			?>
			<article class="work">
				<?php
				$numbers = dominic_rows( (string) get_post_meta( $project->ID, 'project_numbers', true ), 2 );
				if ( has_post_thumbnail( $project ) || ! $numbers ) {
					echo get_the_post_thumbnail( $project, 'large', array( 'loading' => 'eager' ) ); // phpcs:ignore WordPress.Security.EscapeOutput
				} else {
					$main = array_shift( $numbers );
					printf( '<p class="big"><strong>%s</strong><span>%s</span></p>', esc_html( $main[0] ), esc_html( $main[1] ) );
				}
				?>
				<div>
					<h3><?php echo esc_html( get_the_title( $project ) ); ?></h3>
					<p><strong><?php echo esc_html( get_post_meta( $project->ID, 'project_role', true ) ); ?></strong></p>
					<p><?php echo esc_html( get_the_excerpt( $project ) ); ?></p>
					<?php foreach ( array_slice( $numbers, 0, 3 ) as $row ) : ?><p><strong class="blue"><?php echo esc_html( $row[0] ); ?></strong> <?php echo esc_html( $row[1] ); ?></p><?php endforeach; ?>
					<p class="soft"><?php echo esc_html( implode( ', ', is_array( $used ) ? $used : array() ) ); ?></p>
					<?php foreach ( array_filter( array( $url, $code ) ) as $link ) : ?><p><a href="<?php echo esc_url( $link ); ?>"><?php echo esc_html( $short( $link ) ); ?></a></p><?php endforeach; ?>
				</div>
			</article>
		<?php endforeach; ?>
		<?php $foot(); ?>
	</section>
<?php endforeach; ?>
</body>
</html>
