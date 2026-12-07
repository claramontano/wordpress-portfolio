<?php
/**
 * wp volta demo setup  → monta la web completa de demostración (idempotente: se puede lanzar varias veces).
 * wp volta demo reset  → borra el contenido de demostración.
 *
 * @package VoltaCatalog
 */

namespace VoltaCatalog;

defined( 'ABSPATH' ) || exit;

final class Demo_CLI {

	/** Punto de entrada sin WP-CLI (p. ej. desde un paso runPHP de Playground). */
	public static function run( bool $with_photos = true ): void {
		( new self() )->setup( array(), $with_photos ? array() : array( 'sin-fotos' => true ) );
	}

	private static function log( string $msg ): void {
		if ( defined( 'WP_CLI' ) && WP_CLI ) {
			self::log( $msg );
		}
	}

	private static function warn( string $msg ): void {
		if ( defined( 'WP_CLI' ) && WP_CLI ) {
			self::warn( $msg );
		} else {
			error_log( '[volta-demo] ' . $msg ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions
		}
	}


	const TYPES = array(
		// slug => [nombre, tono HSL para las tarjetas]
		'urbana'   => array( 'Urbana', 80 ),
		'carga'    => array( 'Carga', 30 ),
		'plegable' => array( 'Plegable', 190 ),
		'montana'  => array( 'Montaña', 255 ),
	);

	const MODELS = array(
		// [título, tipo, precio, km, kg, etiqueta, extracto, clave de foto]
		array( 'Volta Urban', 'urbana', 1490, 80, 17, '', 'Ligera, silenciosa y lista para el trayecto diario al trabajo.', 'model-urban' ),
		array( 'Volta Pro', 'urbana', 2190, 120, 18, 'Más vendida', 'Nuestra urbana más completa: GPS antirrobo y batería de largo alcance.', 'model-pro' ),
		array( 'Volta Cargo', 'carga', 2890, 100, 28, '', 'Caja delantera para 80 kg: la compra, la mochila del cole o los peques.', 'model-cargo' ),
		array( 'Volta Cargo Long', 'carga', 3390, 90, 32, 'Novedad', 'Plataforma trasera alargada con asiento para dos niños.', 'model-cargo-long' ),
		array( 'Volta Fold', 'plegable', 1290, 60, 15, '', 'Se pliega en 10 segundos y cabe bajo la mesa de la oficina.', 'model-fold' ),
		array( 'Volta Fold+', 'plegable', 1690, 85, 16, '', 'La plegable con batería ampliada para trayectos con tren.', 'model-fold-plus' ),
		array( 'Volta Trail', 'montana', 2690, 110, 21, '', 'Suspensión completa y motor central para escaparte el fin de semana.', 'model-trail' ),
	);

	/**
	 * Fotos de Unsplash (licencia Unsplash: uso gratuito, también comercial).
	 * Clave => [ID de la foto en Unsplash, texto alternativo].
	 */
	const PHOTOS = array(
		'hero'             => array( 'ukrLS6V-7Oo', 'Persona cruzando la calle en bicicleta' ),
		'features'         => array( 'msIweXufPUs', 'Manos en el manillar de una bicicleta' ),
		'cta'              => array( 'TWhMC6KO_4Y', 'Mujer en bicicleta por la acera' ),
		'about'            => array( '6s20Vsn5gSY', 'Hombre sentado en un banco junto a su bicicleta' ),
		'model-urban'      => array( 'kXP41LVdcv0', 'Ciclista con chaqueta negra en bici blanca y negra' ),
		'model-pro'        => array( 'aUb6Fi45k70', 'Ciclista por carretera a pleno día' ),
		'model-cargo'      => array( 'W6Wu2O6MtYU', 'Dos bicicletas aparcadas' ),
		'model-cargo-long' => array( 'BpZaha050ss', 'Persona sujetando una bicicleta negra' ),
		'model-fold'       => array( 'KEIAbrWOnHE', 'Mujer junto a una bicicleta verde' ),
		'model-fold-plus'  => array( 'QG8ZX5KZLng', 'Ciclista con chaqueta marrón' ),
		'model-trail'      => array( 'tEW5Ytb11ss', 'Ciclista por un camino de tierra' ),
	);

	const POSTS = array(
		array( '5 errores al cargar la batería de tu bici eléctrica', 'Cargarla al 100 % cada noche, dejarla al sol o guardarla vacía todo el invierno acortan su vida útil. Te contamos cómo evitarlo.' ),
		array( '¿Qué autonomía necesitas de verdad?', 'Multiplica tu trayecto diario por dos, súmale un 30 % de margen para cuestas y frío, y ya tienes la cifra que buscas.' ),
		array( 'Guía para ir en bici al trabajo sin llegar sudando', 'El motor hace la mitad del trabajo, pero la ropa, la ruta y el nivel de asistencia hacen el resto.' ),
	);

	/**
	 * Monta la web de demostración: tipos, modelos, páginas, entradas, menú y portada.
	 *
	 * ## OPTIONS
	 * [--sin-fotos]
	 * : No descarga las fotos de Unsplash (útil si no hay conexión o poca memoria).
	 *
	 * ## EXAMPLES
	 *     wp volta demo setup
	 *     wp volta demo setup --sin-fotos
	 *
	 * @subcommand setup
	 */
	public function setup( array $args = array(), array $assoc = array() ): void {
		// 0. Enlaces permanentes "bonitos" ANTES de crear nada. Hay que cambiarlos en el objeto
		//    $wp_rewrite y no solo en la opción: si no, flush_rewrite_rules() genera las reglas con la
		//    estructura antigua y las URLs de entradas y categorías acaban en la portada o en un 404.
		global $wp_rewrite;
		$wp_rewrite->set_permalink_structure( '/%postname%/' );
		Model_CPT::register();

		// 1. Tipos con su color.
		foreach ( self::TYPES as $slug => [ $name, $hue ] ) {
			$term = term_exists( $slug, Model_CPT::TAXONOMY );
			if ( ! $term ) {
				$term = wp_insert_term( $name, Model_CPT::TAXONOMY, array( 'slug' => $slug ) );
			}
			update_term_meta( (int) $term['term_id'], 'volta_hue', $hue );
		}
		self::log( '✓ Tipos de bici' );

		// 2. Fotos.
		$photos = empty( $assoc['sin-fotos'] ) ? $this->import_photos() : array();
		self::log( '✓ ' . count( $photos ) . ' fotos importadas a la biblioteca de medios' );

		// 3. Modelos.

		foreach ( self::MODELS as $order => [ $title, $type, $price, $km, $kg, $badge, $excerpt, $photo ] ) {
			$id = $this->upsert( Model_CPT::POST_TYPE, sanitize_title( $title ), array(
				'post_title'   => $title,
				'post_excerpt' => $excerpt,
				'post_content' => "<!-- wp:paragraph -->\n<p>$excerpt</p>\n<!-- /wp:paragraph -->",
				'menu_order'   => $order,
				'meta_input'   => array( 'volta_price' => $price, 'volta_range' => $km, 'volta_weight' => $kg, 'volta_badge' => $badge ),
			) );
			wp_set_object_terms( $id, $type, Model_CPT::TAXONOMY );
			if ( ! empty( $photos[ $photo ] ) ) {
				set_post_thumbnail( $id, $photos[ $photo ] );
			}
		}
		Catalog::flush_cache();
		self::log( '✓ ' . count( self::MODELS ) . ' modelos' );

		// 4. Páginas. Su contenido es un patrón del tema, así el cliente puede editarlas en el editor.
		$pages = array(
			'inicio'         => array( 'Inicio', '' ),
			'sobre-nosotros' => array( 'Sobre nosotros', '<!-- wp:pattern {"slug":"volta/about"} /-->' ),
			'contacto'       => array( 'Contacto', '<!-- wp:pattern {"slug":"volta/contact"} /-->' ),
			'blog'           => array( 'Blog', '' ),
			'privacidad'     => array( 'Política de privacidad', "<!-- wp:paragraph -->\n<p>Texto legal de ejemplo. Volta es una marca ficticia creada para un portfolio.</p>\n<!-- /wp:paragraph -->" ),
		);
		$ids = array();
		foreach ( $pages as $slug => [ $title, $content ] ) {
			$ids[ $slug ] = $this->upsert( 'page', $slug, array( 'post_title' => $title, 'post_content' => $content ) );
		}
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $ids['inicio'] );
		update_option( 'page_for_posts', $ids['blog'] );
		update_option( 'wp_page_for_privacy_policy', $ids['privacidad'] );
		self::log( '✓ Páginas y portada' );

		// 5. Entradas del blog.
		$cat = term_exists( 'consejos', 'category' ) ?: wp_insert_term( 'Consejos', 'category', array( 'slug' => 'consejos' ) );
		foreach ( self::POSTS as $i => [ $title, $text ] ) {
			$this->upsert( 'post', sanitize_title( $title ), array(
				'post_title'    => $title,
				'post_excerpt'  => $text,
				'post_content'  => "<!-- wp:paragraph -->\n<p>$text</p>\n<!-- /wp:paragraph -->",
				'post_date'     => gmdate( 'Y-m-d H:i:s', strtotime( '-' . ( $i * 9 + 2 ) . ' days' ) ),
				'post_category' => array( (int) $cat['term_id'] ),
			) );
		}
		wp_delete_post( 1, true ); // "Hola, mundo".
		self::log( '✓ Blog' );

		// 6. Menú de navegación. El bloque Navegación de la cabecera usa el menú más reciente,
		//    así las URLs se generan con home_url() y funcionan en cualquier dominio (también en Playground).
		$links = array(
			array( 'Modelos', get_post_type_archive_link( Model_CPT::POST_TYPE ) ),
			array( 'Sobre nosotros', get_permalink( $ids['sobre-nosotros'] ) ),
			array( 'Blog', get_permalink( $ids['blog'] ) ),
			array( 'Contacto', get_permalink( $ids['contacto'] ) ),
		);
		$markup = '';
		foreach ( $links as [ $label, $url ] ) {
			$markup .= sprintf( '<!-- wp:navigation-link {"label":"%s","url":"%s","kind":"custom"} /-->', esc_attr( $label ), esc_url( $url ) );
		}
		$this->upsert( 'wp_navigation', 'menu-principal', array( 'post_title' => 'Menú principal', 'post_content' => $markup ) );
		self::log( '✓ Menú' );

		// 7. Leads de ejemplo si el plugin Volta Leads está activo.
		if ( post_type_exists( 'volta_lead' ) && ! get_posts( array( 'post_type' => 'volta_lead', 'posts_per_page' => 1, 'fields' => 'ids' ) ) ) {
			$this->seed_leads( 18 );
		}

		flush_rewrite_rules( true );
		self::log( 'Web de demostración lista: ' . home_url( '/' ) );
	}

	/**
	 * Borra todo el contenido de demostración.
	 *
	 * ## OPTIONS
	 * [--yes]
	 * : No pedir confirmación.
	 *
	 * @subcommand reset
	 */
	public function reset( array $args, array $assoc ): void {
		\WP_CLI::confirm( '¿Borrar modelos, páginas, entradas y menú de demostración?', $assoc );
		$types = array( Model_CPT::POST_TYPE, 'page', 'post', 'wp_navigation', 'attachment' );
		$ids   = get_posts( array( 'post_type' => $types, 'posts_per_page' => -1, 'fields' => 'ids', 'post_status' => 'any', 'meta_key' => '_volta_demo', 'meta_value' => '1' ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
		foreach ( $ids as $id ) {
			'attachment' === get_post_type( $id ) ? wp_delete_attachment( $id, true ) : wp_delete_post( $id, true );
		}
		delete_option( 'volta_images' );
		\WP_CLI::success( count( $ids ) . ' elementos borrados.' );
	}

	/**
	 * Descarga las fotos a la biblioteca de medios (una sola vez) y guarda sus IDs en la opción
	 * volta_images, que el tema lee con volta_photo(). Si una descarga falla, la web sigue
	 * funcionando con un hueco neutro en su lugar.
	 */
	private function import_photos(): array {
		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/media.php';
		require_once ABSPATH . 'wp-admin/includes/image.php';

		// Ahorro de memoria: solo los tamaños que usa el tema y sin la copia "-scaled".
		// Generar todos los tamaños de 11 fotos puede agotar la memoria en entornos pequeños como Playground.
		add_filter( 'big_image_size_threshold', '__return_false' );
		add_filter( 'intermediate_image_sizes_advanced', fn( $sizes ) => array_intersect_key( $sizes, array_flip( array( 'thumbnail', 'medium_large' ) ) ) );

		$ids = (array) get_option( 'volta_images', array() );
		foreach ( self::PHOTOS as $key => [ $unsplash_id, $alt ] ) {
			if ( ! empty( $ids[ $key ] ) && wp_attachment_is_image( $ids[ $key ] ) ) {
				continue;
			}
			$tmp = download_url( 'https://unsplash.com/photos/' . $unsplash_id . '/download?force=true&w=1200', 60 );
			if ( is_wp_error( $tmp ) ) {
				self::warn( "Foto $key: " . $tmp->get_error_message() );
				continue;
			}
			$attachment = media_handle_sideload( array( 'name' => "volta-$key.jpg", 'tmp_name' => $tmp ), 0, $alt );
			if ( is_wp_error( $attachment ) ) {
				wp_delete_file( $tmp );
				self::warn( "Foto $key: " . $attachment->get_error_message() );
				continue;
			}
			update_post_meta( $attachment, '_wp_attachment_image_alt', $alt );
			update_post_meta( $attachment, '_volta_demo', '1' );
			wp_update_post( array( 'ID' => $attachment, 'post_excerpt' => 'Foto: Unsplash (https://unsplash.com/photos/' . $unsplash_id . ')' ) );
			$ids[ $key ] = $attachment;
			update_option( 'volta_images', $ids, false ); // Se guarda en cada foto: si algo falla, las anteriores no se pierden.
			gc_collect_cycles();
		}
		update_option( 'volta_images', $ids, false );
		return $ids;
	}

	/** Leads de ejemplo para el panel (mismo formato que el plugin Volta Leads). */
	private function seed_leads( int $n ): void {
		$names  = array( 'Laura Gil', 'Marcos Pérez', 'Nuria Martín', 'Jorge Sanz', 'Elena Ruiz', 'Pablo Serrano', 'Ana López', 'Iván Lago' );
		$models = array( 'urban', 'pro', 'cargo' );
		$status = array( 'new', 'contacted', 'booked', 'won', 'lost' );
		for ( $i = 0; $i < $n; $i++ ) {
			$name = $names[ array_rand( $names ) ];
			wp_insert_post( array(
				'post_type'   => 'volta_lead',
				'post_status' => 'publish',
				'post_title'  => $name,
				'post_date'   => gmdate( 'Y-m-d H:i:s', time() - wp_rand( 0, 6 * DAY_IN_SECONDS ) ),
				'meta_input'  => array(
					'_volta_email'  => sanitize_title( $name ) . '@example.com',
					'_volta_phone'  => '+34 6' . wp_rand( 10000000, 99999999 ),
					'_volta_model'  => $models[ array_rand( $models ) ],
					'_volta_status' => $status[ array_rand( $status ) ],
					'_volta_synced' => (bool) wp_rand( 0, 4 ),
					'_volta_demo'   => '1',
				),
			) );
		}
	}

	/** Crea o actualiza por slug y marca el contenido como demo. */
	private function upsert( string $type, string $slug, array $data ): int {
		$existing = get_page_by_path( $slug, OBJECT, $type );
		$data     = array_merge( array( 'post_type' => $type, 'post_name' => $slug, 'post_status' => 'publish' ), $data );
		$data['meta_input'] = array_merge( $data['meta_input'] ?? array(), array( '_volta_demo' => '1' ) );
		if ( $existing ) {
			$data['ID'] = $existing->ID;
		}
		$id = wp_insert_post( wp_slash( $data ), true );
		if ( is_wp_error( $id ) ) {
			throw new \RuntimeException( $id->get_error_message() );
		}
		return $id;
	}
}
