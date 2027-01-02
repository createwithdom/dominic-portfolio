<?php
defined( 'ABSPATH' ) || exit;
$projects = dominic_items( 'project' );
if ( ! $projects ) {
	return;
}
?>
<section id="work" class="work">
	<div class="panel__head">
		<h2><?php esc_html_e( 'Work', 'dominic-otieno' ); ?></h2>
		<p><?php echo esc_html( dominic_setting( 'work_text' ) ); ?></p>
	</div>
	<div class="projects">
		<?php
		foreach ( $projects as $project ) {
			get_template_part( 'template-parts/project-card', null, array( 'id' => $project->ID, 'heading' => 'h3' ) );
		}
		?>
	</div>
	<button class="button button--line work__more" type="button" hidden><span><?php esc_html_e( 'Show all work', 'dominic-otieno' ); ?></span></button>
</section>
