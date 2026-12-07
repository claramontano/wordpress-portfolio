<?php
/**
 * Widget de escritorio: leads de los últimos 7 días, por modelo y pendientes de sincronizar.
 *
 * @package VoltaLeads
 */

namespace VoltaLeads;

defined( 'ABSPATH' ) || exit;

final class Dashboard {

	const CACHE_KEY = 'volta_leads_dashboard';

	public static function init(): void {
		add_action( 'wp_dashboard_setup', array( __CLASS__, 'register' ) );
		// Invalida la caché cuando entra o cambia un lead.
		add_action( 'volta_lead_created', fn() => delete_transient( self::CACHE_KEY ) );
		add_action( 'save_post_' . Lead_CPT::POST_TYPE, fn() => delete_transient( self::CACHE_KEY ) );
	}

	public static function register(): void {
		if ( current_user_can( 'edit_posts' ) ) {
			wp_add_dashboard_widget( 'volta_leads_widget', '' . __( 'Leads Volta · últimos 7 días', 'volta-leads' ), array( __CLASS__, 'render' ) );
		}
	}

	public static function stats(): array {
		$cached = get_transient( self::CACHE_KEY );
		if ( is_array( $cached ) ) {
			return $cached;
		}

		$ids = get_posts( array(
			'post_type'      => Lead_CPT::POST_TYPE,
			'posts_per_page' => -1,
			'fields'         => 'ids',
			'no_found_rows'  => true,
			'date_query'     => array( array( 'after' => '7 days ago', 'inclusive' => true ) ),
		) );

		$by_model = array_fill_keys( array_keys( Lead_CPT::MODELS ), 0 );
		$pending  = 0;
		foreach ( $ids as $id ) {
			$model = get_post_meta( $id, '_volta_model', true );
			if ( isset( $by_model[ $model ] ) ) {
				++$by_model[ $model ];
			}
			if ( ! get_post_meta( $id, '_volta_synced', true ) ) {
				++$pending;
			}
		}

		$stats = array( 'total' => count( $ids ), 'by_model' => $by_model, 'pending' => $pending );
		set_transient( self::CACHE_KEY, $stats, 10 * MINUTE_IN_SECONDS );
		return $stats;
	}

	public static function render(): void {
		$s   = self::stats();
		$max = max( 1, max( $s['by_model'] ) );
		?>
		<p style="font-size:42px;font-weight:700;margin:0 0 8px;line-height:1"><?php echo (int) $s['total']; ?></p>
		<p style="margin:0 0 16px;color:#646970"><?php esc_html_e( 'leads nuevos esta semana', 'volta-leads' ); ?></p>
		<?php foreach ( $s['by_model'] as $key => $count ) : ?>
			<div style="margin-bottom:8px">
				<div style="display:flex;justify-content:space-between"><span><?php echo esc_html( Lead_CPT::MODELS[ $key ] ); ?></span><strong><?php echo (int) $count; ?></strong></div>
				<div style="height:8px;background:#f0f0f1;border-radius:4px;overflow:hidden">
					<div style="height:100%;width:<?php echo esc_attr( round( $count / $max * 100 ) ); ?>%;background:linear-gradient(90deg,#7B5CFF,#C6FF3D)"></div>
				</div>
			</div>
		<?php endforeach; ?>
		<?php if ( $s['pending'] ) : ?>
			<p style="color:#b32d2e;margin-top:12px">⏳ <?php printf( esc_html( _n( '%d lead pendiente de enviar a Sheets', '%d leads pendientes de enviar a Sheets', $s['pending'], 'volta-leads' ) ), (int) $s['pending'] ); ?></p>
		<?php endif; ?>
		<p style="margin-top:12px"><a class="button" href="<?php echo esc_url( admin_url( 'edit.php?post_type=' . Lead_CPT::POST_TYPE ) ); ?>"><?php esc_html_e( 'Ver todos', 'volta-leads' ); ?></a></p>
		<?php
	}
}
