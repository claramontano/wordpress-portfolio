<?php
/**
 * Ajustes del Customizer: el cliente cambia el aviso y el teléfono sin tocar código.
 *
 * @package HornoRoca
 */

defined( 'ABSPATH' ) || exit;

add_action( 'customize_register', function ( WP_Customize_Manager $wp_customize ) {
	$wp_customize->add_section( 'horno_roca', array(
		'title'    => __( 'Horno Roca', 'horno-roca' ),
		'priority' => 30,
	) );

	$wp_customize->add_setting( 'horno_notice_enabled', array(
		'default'           => true,
		'sanitize_callback' => 'wp_validate_boolean',
		'transport'         => 'refresh',
	) );
	$wp_customize->add_control( 'horno_notice_enabled', array(
		'label'   => __( 'Mostrar aviso bajo la cabecera', 'horno-roca' ),
		'section' => 'horno_roca',
		'type'    => 'checkbox',
	) );

	$wp_customize->add_setting( 'horno_notice_text', array(
		'default'           => __( 'Encargos para Navidad abiertos hasta el 20 de diciembre', 'horno-roca' ),
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'horno_notice_text', array(
		'label'   => __( 'Texto del aviso', 'horno-roca' ),
		'section' => 'horno_roca',
		'type'    => 'text',
	) );

	$wp_customize->add_setting( 'horno_notice_link', array(
		'default'           => '',
		'sanitize_callback' => 'esc_url_raw',
	) );
	$wp_customize->add_control( 'horno_notice_link', array(
		'label'   => __( 'Enlace del aviso (opcional)', 'horno-roca' ),
		'section' => 'horno_roca',
		'type'    => 'url',
	) );

	// Foto de fondo del héroe de la plantilla Landing (se guarda el ID del adjunto).
	$wp_customize->add_setting( 'horno_hero_image', array(
		'default'           => 0,
		'sanitize_callback' => 'absint',
	) );
	$wp_customize->add_control( new WP_Customize_Media_Control( $wp_customize, 'horno_hero_image', array(
		'label'     => __( 'Foto de portada', 'horno-roca' ),
		'section'   => 'horno_roca',
		'mime_type' => 'image',
	) ) );

	$wp_customize->add_setting( 'horno_phone', array(
		'default'           => '+34 910 000 111',
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'horno_phone', array(
		'label'   => __( 'Teléfono', 'horno-roca' ),
		'section' => 'horno_roca',
		'type'    => 'tel',
	) );
} );
