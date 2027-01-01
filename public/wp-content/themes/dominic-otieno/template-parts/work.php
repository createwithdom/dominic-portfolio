<?php
defined( 'ABSPATH' ) || exit;
$projects = dominic_items( 'project', 6 );
if ( ! $projects ) {
	return;
}
?>
<section class="work" id="work">
	<div class="wrap">
		<div class="work__head" data-reveal>
			<h2><?php esc_html_e( 'Selected work', 'dominic-otieno' ); ?></h2>
			<p><?php echo esc_html( dominic_setting( 'work_text' ) ); ?></p>
		</div>
		<div class="projects">
			<?php
			foreach ( $projects as $project ) {
				get_template_part( 'template-parts/project-card', null, array( 'id' => $project->ID, 'heading' => 'h3' ) );
			}
			?>
		</div>
	</div>
</section>
