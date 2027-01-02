<?php defined( 'ABSPATH' ) || exit; ?>
</main>
<footer class="foot">
	<p>&copy; <?php echo esc_html( wp_date( 'Y' ) . ' ' . get_bloginfo( 'name' ) ); ?></p>
	<p><?php esc_html_e( 'Designed, written and built in Nairobi.', 'dominic-otieno' ); ?></p>
	<a class="to-top" href="#top" aria-label="<?php esc_attr_e( 'Back to top', 'dominic-otieno' ); ?>"><?php dominic_icon( 'up' ); ?></a>
</footer>
</div>
<p id="new-tab" hidden><?php esc_html_e( 'Opens in a new tab', 'dominic-otieno' ); ?></p>
<?php wp_footer(); ?>
</body>
</html>
