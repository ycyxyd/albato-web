<?php
/**
 * Title: Seite Private KI
 * Slug: albato/page-private-ki
 * Categories: albato
 * Inserter: false
 *
 * @package Albato
 */

// phpcs:disable WordPress.Security.EscapeOutput -- block markup built from escaped parts.
echo albato_pk_hero( 'de', 'page' );
echo albato_pk_sections( 'de', 'page' );
echo albato_section( albato_heading( 'Weitere Leistungen', 'Das könnte Sie auch interessieren' ) . albato_service_cards( 'private-ki', true ), 'al-section al-section--alt' );
