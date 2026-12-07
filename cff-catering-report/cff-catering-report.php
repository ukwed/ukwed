<?php
/**
 * Plugin Name:       Event Reports
 * Description:       One-click catering and drinks CSV, Excel and HTML reports built from Calculated Fields Form submissions, with change tracking since the last refresh.
 * Version:           2.4.605
 * Requires at least: 6.9
 * Requires PHP:      8.0
 * Author:            Rob O'Neill
 * License:           GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

define( 'CFFCR_VERSION', '2.4.605' );
define( 'CFFCR_SLUG', 'cff-catering-report' );
define( 'CFFCR_OPT_FORM', 'cffcr_form_id' );
define( 'CFFCR_OPT_EXCLUDE', 'cffcr_exclude' );
define( 'CFFCR_OPT_STATE', 'cffcr_state' );
define( 'CFFCR_OPT_LAST', 'cffcr_last' );
define( 'CFFCR_OPT_DIR', 'cffcr_dir' );

define( 'CFFDR_SLUG', 'cff-drinks-report' );

/*
 * Wine-glass menu icon. WordPress has no wine/cocktail Dashicon, so this is an
 * inline SVG (base64 data URI) using the default admin menu icon colour.
 */
define( 'CFFDR_ICON', 'data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHZpZXdCb3g9IjAgMCAyMCAyMCI+PGcgZmlsbD0ibm9uZSIgc3Ryb2tlPSIjYTdhYWFkIiBzdHJva2Utd2lkdGg9IjEuNSIgc3Ryb2tlLWxpbmVjYXA9InJvdW5kIiBzdHJva2UtbGluZWpvaW49InJvdW5kIj48cGF0aCBkPSJNNS4yIDMuMmg5LjZjMCA0LjQtMi4xNSA2LjgtNC44IDYuOHMtNC44LTIuNC00LjgtNi44WiIvPjxwYXRoIGQ9Ik0xMCAxMHY2LjQiLz48cGF0aCBkPSJNNi4yIDE2LjZoNy42Ii8+PHBhdGggZD0iTTYuNCA2LjJoNy4yIi8+PC9nPjwvc3ZnPg==' );
define( 'CFFDR_OPT_FORM', 'cffdr_form_id' );
define( 'CFFDR_OPT_EXCLUDE', 'cffdr_exclude' );
define( 'CFFDR_OPT_STATE', 'cffdr_state' );
define( 'CFFDR_OPT_LAST', 'cffdr_last' );

define( 'CFFTCK_SLUG', 'cff-tickets-report' );
define( 'CFFTCK_ICON', 'dashicons-tickets' );
define( 'CFFTCK_OPT_FORM', 'cfftr_form_id' );
define( 'CFFTCK_OPT_EXCLUDE', 'cfftr_exclude' );
define( 'CFFTCK_OPT_STATE', 'cfftr_state' );
define( 'CFFTCK_OPT_LAST', 'cfftr_last' );

define( 'CFFSP_SLUG', 'cff-sponsorship-report' );

/*
 * Handshake menu icon. WordPress has no handshake Dashicon, so this is an
 * inline SVG (base64 data URI).
 */
define( 'CFFSP_ICON', 'data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHZpZXdCb3g9IjAgMCAyNCAyNCIgZmlsbD0ibm9uZSIgc3Ryb2tlPSIjMDAwMDAwIiBzdHJva2Utd2lkdGg9IjIiIHN0cm9rZS1saW5lY2FwPSJyb3VuZCIgc3Ryb2tlLWxpbmVqb2luPSJyb3VuZCI+PHBhdGggZD0ibTExIDE3IDIgMmExIDEgMCAxIDAgMy0zIi8+PHBhdGggZD0ibTE0IDE0IDIuNSAyLjVhMSAxIDAgMSAwIDMtM2wtMy44OC0zLjg4YTMgMyAwIDAgMC00LjI0IDBsLS44OC44OGExIDEgMCAxIDEtMy0zbDIuODEtMi44MWE1Ljc5IDUuNzkgMCAwIDEgNy4wNi0uODdsLjQ3LjI4YTIgMiAwIDAgMCAxLjQyLjI1TDIxIDQiLz48cGF0aCBkPSJtMjEgMyAxIDExaC0yIi8+PHBhdGggZD0iTTMgMyAyIDE0bDYuNSA2LjVhMSAxIDAgMSAwIDMtMyIvPjxwYXRoIGQ9Ik0zIDRoOCIvPjwvc3ZnPg==' );
define( 'CFFSP_OPT_FORM', 'cffsp_form_id' );
define( 'CFFSP_OPT_EXCLUDE', 'cffsp_exclude' );
define( 'CFFSP_OPT_STATE', 'cffsp_state' );
define( 'CFFSP_OPT_LAST', 'cffsp_last' );

define( 'CFFSC_SLUG', 'cff-supplier-choice-report' );
define( 'CFFSC_ICON', 'dashicons-heart' );
define( 'CFFSC_OPT_FORM', 'cffsc_form_id' );
define( 'CFFSC_OPT_EXCLUDE', 'cffsc_exclude' );
define( 'CFFSC_OPT_STATE', 'cffsc_state' );
define( 'CFFSC_OPT_LAST', 'cffsc_last' );
define( 'CFFSC_OPT_COMPANY_FIELD', 'cffsc_company_field' );
define( 'CFFSC_OPT_VOTES_FIELD', 'cffsc_votes_field' );

/* -------------------------------------------------------------------------
 * Settings
 * ---------------------------------------------------------------------- */

function cffcr_form_id(): int {
	$id = (int) get_option( CFFCR_OPT_FORM, 9 );
	return $id > 0 ? $id : 9;
}

function cffcr_exclude_raw(): string {
	$raw = get_option( CFFCR_OPT_EXCLUDE, '' );
	/* Remove 68 (Beth Fox) from exclude list if present. */
	if ( is_string( $raw ) ) {
		$raw = trim( $raw );
		if ( '' !== $raw ) {
			$ids = array_map( 'intval', preg_split( '/[^0-9]+/', $raw, -1, PREG_SPLIT_NO_EMPTY ) );
			$ids = array_values( array_diff( $ids, array( 68, 152, 61, 86, 94, 107, 120, 69, 124, 135 ) ) );
			$new_raw = implode( ',', $ids );
			if ( $new_raw !== $raw ) {
				update_option( CFFCR_OPT_EXCLUDE, $new_raw, false );
				$raw = $new_raw;
			}
		}
	}
	return is_string( $raw ) ? $raw : '';
}

/**
 * @return int[]
 */
function cffcr_exclude_ids(): array {
	$parts = preg_split( '/[^0-9]+/', cffcr_exclude_raw(), -1, PREG_SPLIT_NO_EMPTY );
	$ids   = array_map( 'intval', $parts ? $parts : array() );
	return array_values( array_unique( array_filter( $ids ) ) );
}

/* -------------------------------------------------------------------------
 * Storage
 * ---------------------------------------------------------------------- */

function cffcr_base_dir(): string {
	$uploads = wp_upload_dir();
	$base    = trailingslashit( $uploads['basedir'] );

	$name = get_option( CFFCR_OPT_DIR );
	if ( ! is_string( $name ) || '' === $name ) {
		$name = 'cff-catering-report-' . wp_generate_password( 10, false, false );
		update_option( CFFCR_OPT_DIR, $name, false );
	}

	$dir = $base . $name;
	if ( ! is_dir( $dir ) ) {
		wp_mkdir_p( $dir );
	}

	if ( is_dir( $dir ) ) {
		if ( ! file_exists( $dir . '/index.php' ) ) {
			@file_put_contents( $dir . '/index.php', "<?php\n// Silence is golden.\n" );
		}
		if ( ! file_exists( $dir . '/.htaccess' ) ) {
			$rules  = "<IfModule mod_authz_core.c>\n\tRequire all denied\n</IfModule>\n";
			$rules .= "<IfModule !mod_authz_core.c>\n\tOrder allow,deny\n\tDeny from all\n</IfModule>\n";
			@file_put_contents( $dir . '/.htaccess', $rules );
		}
	}

	return $dir;
}

/**
 * @return array<string, array{path:string,label:string,mime:string,ext:string}>
 */
function cffcr_files(): array {
	$dir = cffcr_base_dir();

	return array(
		'csv'          => array(
			'path'  => $dir . '/awards-food-menu-entries.csv',
			'label' => 'Menu entries (CSV)',
			'mime'  => 'text/csv; charset=utf-8',
			'ext'   => 'csv',
		),
		'xlsx'         => array(
			'path'  => $dir . '/awards-food-menu-entries.xlsx',
			'label' => 'Menu entries (Excel workbook)',
			'mime'  => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
			'ext'   => 'xlsx',
		),
		'food-tables-xlsx' => array(
			'path'  => $dir . '/awards-food-and-tables.xlsx',
			'label' => 'Food & Tables (Excel workbook)',
			'mime'  => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
			'ext'   => 'xlsx',
		),
		'report'       => array(
			'path'  => $dir . '/awards-food-menu-report.html',
			'label' => 'Catering report (HTML)',
			'mime'  => 'text/html; charset=utf-8',
			'ext'   => 'html',
		),
		'recent-csv'   => array(
			'path'  => $dir . '/recent-menu-additions.csv',
			'label' => 'Recent additions (CSV)',
			'mime'  => 'text/csv; charset=utf-8',
			'ext'   => 'csv',
		),
		'recent-xlsx'  => array(
			'path'  => $dir . '/recent-menu-additions.xlsx',
			'label' => 'Recent additions (Excel)',
			'mime'  => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
			'ext'   => 'xlsx',
		),
		'tableplan-csv' => array(
			'path'  => $dir . '/awards-catering-tableplan.csv',
			'label' => 'Table plan (CSV)',
			'mime'  => 'text/csv; charset=utf-8',
			'ext'   => 'csv',
		),
		'tableplan-combined-csv' => array(
			'path'  => $dir . '/awards-catering-tableplan-combined.csv',
			'label' => 'Table Plan for Name Cards (CSV)',
			'mime'  => 'text/csv; charset=utf-8',
			'ext'   => 'csv',
		),
	);
}

/**
 * Frozen 2026 snapshots of the generated files. Each entry is a standalone
 * copy named with a 2026- prefix and is never overwritten once it exists.
 *
 * @return array<string, array{path:string,label:string,mime:string,ext:string}>
 */
function cffcr_archive_dir(): string {
	$dir = cffcr_base_dir() . '/archive';

	if ( ! is_dir( $dir ) ) {
		wp_mkdir_p( $dir );
	}
	if ( is_dir( $dir ) && ! file_exists( $dir . '/index.php' ) ) {
		@file_put_contents( $dir . '/index.php', "<?php\n// Silence is golden.\n" );
	}

	return $dir;
}

function cffcr_archive_files( string $year = '2026' ): array {
	$out  = array();
	$year = cffcr_archive_year( $year );
	$dir  = cffcr_archive_dir();

	foreach ( cffcr_files() as $key => $file ) {
		$out[ $year . '-' . $key ] = array(
			'path'  => $dir . '/' . $year . '-' . basename( $file['path'] ),
			'label' => $file['label'],
			'mime'  => $file['mime'],
			'ext'   => $file['ext'],
		);
	}

	return $out;
}

/**
 * Normalise an archive year (four digits). Defaults to 2026.
 */
function cffcr_archive_year( $year = '' ): string {
	$year = preg_replace( '/[^0-9]/', '', (string) $year );

	return ( 4 === strlen( $year ) ) ? $year : '2026';
}

function cffcr_archive_tableplan_entries_path( string $year = '2026' ): string {
	return cffcr_archive_dir() . '/tableplan-' . cffcr_archive_year( $year ) . '-entries.json';
}

/**
 * Frozen guest entries for [cff-table-plan archive="YYYY"].
 *
 * @return array<int,mixed>
 */
function cffcr_archive_tableplan_entries( string $year = '2026' ): array {
	$path = cffcr_archive_tableplan_entries_path( $year );
	if ( ! is_readable( $path ) ) {
		return array();
	}

	$json = file_get_contents( $path );
	if ( false === $json || '' === trim( (string) $json ) ) {
		return array();
	}

	$entries = json_decode( $json, true );

	return is_array( $entries ) ? $entries : array();
}

/**
 * Years that have at least one archived file or frozen table-plan snapshot.
 *
 * @return array<int,string>
 */
function cffcr_archive_years(): array {
	$dir   = cffcr_archive_dir();
	$years = array();

	if ( is_dir( $dir ) ) {
		$names = scandir( $dir );
		if ( is_array( $names ) ) {
			foreach ( $names as $name ) {
				if ( preg_match( '/^(\d{4})-/', $name, $m ) ) {
					$years[] = $m[1];
				} elseif ( preg_match( '/^tableplan-(\d{4})-entries\.json$/', $name, $m ) ) {
					$years[] = $m[1];
				}
			}
		}
	}

	$years = array_values( array_unique( $years ) );
	sort( $years, SORT_STRING );

	return $years;
}

/**
 * Next archive year to create: current year if nothing is archived yet,
 * otherwise the highest archived year + 1 (2026, then 2027, then 2028...).
 */
function cffcr_next_archive_year(): string {
	$years = cffcr_archive_years();
	if ( empty( $years ) ) {
		return cffcr_archive_year( function_exists( 'current_time' ) ? current_time( 'Y' ) : date( 'Y' ) );
	}

	return cffcr_archive_year( (string) ( max( array_map( 'intval', $years ) ) + 1 ) );
}

/**
 * Resolve a download key to a working file or an archived YYYY-key file.
 *
 * @return array{path:string,label:string,mime:string,ext:string}|null
 */
function cffcr_resolve_file_key( string $key ): ?array {
	$files = cffcr_files();
	if ( isset( $files[ $key ] ) ) {
		return $files[ $key ];
	}

	if ( preg_match( '/^(\d{4})-(.+)$/', $key, $m ) ) {
		$base_key = $m[2];
		if ( isset( $files[ $base_key ] ) ) {
			$year = cffcr_archive_year( $m[1] );
			return array(
				'path'  => cffcr_archive_dir() . '/' . $year . '-' . basename( $files[ $base_key ]['path'] ),
				'label' => $files[ $base_key ]['label'],
				'mime'  => $files[ $base_key ]['mime'],
				'ext'   => $files[ $base_key ]['ext'],
			);
		}
	}

	return null;
}

/**
 * Copy the working files to their archive names and freeze the table-plan
 * guest entries used by the archive shortcode. Existing snapshots are left
 * untouched, so everything stays fixed at the state it was first captured
 * in and is not tied to later refreshes.
 *
 * @param array<int,mixed> $entries Guest entries for the table-plan shortcode.
 * @param string           $year    Archive year / file prefix.
 *
 * @return int Number of snapshots created.
 */
function cffcr_create_archive_snapshot( array $entries = array(), string $year = '2026' ): int {
	$created = 0;
	$year    = cffcr_archive_year( $year );
	$dir     = cffcr_archive_dir();

	foreach ( cffcr_files() as $file ) {
		$target = $dir . '/' . $year . '-' . basename( $file['path'] );
		if ( file_exists( $target ) ) {
			continue;
		}
		if ( is_readable( $file['path'] ) && @copy( $file['path'], $target ) ) {
			$created++;
		}
	}

	$entries_path = cffcr_archive_tableplan_entries_path( $year );
	if ( ! file_exists( $entries_path ) ) {
		if ( empty( $entries ) ) {
			$entries = get_option( 'cffcr_sc_tableplan', array() );
		}
		if ( is_array( $entries ) && ! empty( $entries ) ) {
			$json = wp_json_encode( $entries );
			if ( false !== $json && false !== @file_put_contents( $entries_path, $json ) ) {
				$created++;
			}
		}
	}

	return $created;
}

function cffcr_send_file( array $file, bool $inline = false ): void {
	if ( ! is_readable( $file['path'] ) ) {
		wp_die( 'That file has not been generated yet. Use Refresh now first.', 'Report', array( 'response' => 404 ) );
	}

	$name = basename( $file['path'] );

	nocache_headers();
	header( 'Content-Type: ' . $file['mime'] );
	header( 'Content-Length: ' . filesize( $file['path'] ) );
	header( 'Content-Disposition: ' . ( $inline ? 'inline' : 'attachment' ) . '; filename="' . $name . '"' );
	header( 'X-Content-Type-Options: nosniff' );
	header( 'X-Robots-Tag: noindex, nofollow' );

	readfile( $file['path'] );
	exit;
}

function cffcr_stream( string $key, bool $inline = false ): void {
	$file = cffcr_resolve_file_key( $key );
	if ( null === $file ) {
		wp_die( 'Unknown file.', 'Report', array( 'response' => 404 ) );
	}

	cffcr_send_file( $file, $inline );
}

/* -------------------------------------------------------------------------
 * Normalising (mirrors the desktop script)
 * ---------------------------------------------------------------------- */

function cffcr_clean( $value ): string {
	$s = (string) $value;
	$s = preg_replace( '/<[^>]+>/', '', $s );
	$s = html_entity_decode( $s, ENT_QUOTES | ENT_HTML5, 'UTF-8' );
	// &nbsp; decodes to U+00A0, which PCRE's \s does not match without UCP.
	$s = str_replace( "\xC2\xA0", ' ', $s );
	$s = preg_replace( '/\s+/u', ' ', $s );
	return trim( $s );
}

/**
 * Flatten a field value to text, including multi-select values stored as arrays.
 */
function cffcr_value_text( $value ): string {
	if ( ! is_array( $value ) ) {
		return cffcr_clean( $value );
	}

	$parts = array();
	foreach ( $value as $item ) {
		$text = cffcr_clean( $item );
		if ( '' !== $text ) {
			$parts[] = $text;
		}
	}

	return implode( ', ', $parts );
}

function cffcr_ordinal_map(): array {
	return array(
		'one'   => 1,
		'two'   => 2,
		'three' => 3,
		'four'  => 4,
		'five'  => 5,
		'six'   => 6,
		'seven' => 7,
		'eight' => 8,
		'nine'  => 9,
		'ten'   => 10,
	);
}

function cffcr_ordinals_regex(): string {
	return 'One|Two|Three|Four|Five|Six|Seven|Eight|Nine|Ten';
}

/**
 * @return array{kind:string,label:string,ve:bool}
 */
function cffcr_menu_item( string $raw, string $course ): array {
	$t = cffcr_clean( $raw );

	if ( '' === $t ) {
		return array( 'kind' => 'unknown', 'label' => 'Not submitted', 've' => false );
	}

	switch ( $course ) {
		case 'Starter':
			if ( preg_match( '/sweet\s*potato/i', $t ) ) {
				return array( 'kind' => 'sweet', 'label' => 'Sweet potato, coconut & chilli soup, bhaji onions', 've' => true );
			}
			if ( preg_match( '/butter\s*nut|butternut/i', $t ) ) {
				return array( 'kind' => 'butternut', 'label' => 'Butternut squash soup, chilli oil', 've' => false );
			}
			if ( preg_match( '/^no\s+starter/i', $t ) ) {
				return array( 'kind' => 'none', 'label' => 'No starter', 've' => false );
			}
			break;

		case 'Main':
			if ( preg_match( '/tart\s*tatin|vegetable/i', $t ) ) {
				return array( 'kind' => 'vegan', 'label' => 'Mediterranean vegetable tart tatin, balsamic cherry tomatoes, basil oil', 've' => true );
			}
			if ( preg_match( '/chicken/i', $t ) ) {
				return array( 'kind' => 'chicken', 'label' => "Pan seared chicken, dauphinoise, seasonal veg, caf\u{00E9} au lait", 've' => false );
			}
			if ( preg_match( '/^no\s+main/i', $t ) ) {
				return array( 'kind' => 'none', 'label' => 'No main', 've' => false );
			}
			break;

		case 'Dessert':
			if ( preg_match( '/posset/i', $t ) ) {
				return array( 'kind' => 'posset', 'label' => 'Lemon posset, raspberries, shortbread', 've' => false );
			}
			if ( preg_match( '/^no\s+dessert/i', $t ) ) {
				return array( 'kind' => 'none', 'label' => 'No dessert', 've' => false );
			}
			break;
	}

	return array( 'kind' => 'other', 'label' => $t, 've' => (bool) preg_match( '/\(VE\)/i', $t ) );
}

/**
 * Set explicit "no menu" answers on every guest of a booking.
 *
 * @return array<int,array<string,mixed>>
 */
function cffcr_apply_no_menu( array $guests ): array {
	foreach ( $guests as &$g ) {
		$g['starter_raw'] = 'No Starter';
		$g['main_raw']    = 'No Mains';
		$g['dessert_raw'] = 'No Dessert';
		$g['starter']     = array( 'kind' => 'none', 'label' => 'No Starter', 've' => false );
		$g['main']        = array( 'kind' => 'none', 'label' => 'No Mains', 've' => false );
		$g['dessert']     = array( 'kind' => 'none', 'label' => 'No Dessert', 've' => false );
	}
	unset( $g );
	return $guests;
}

/**
 * Set explicit menu answers for named guests.
 *
 * @return array<int,array<string,mixed>>
 */
/**
 * Guests seated at the new Table 23 are hidden from all reports for now.
 * Set the cffcr_show_table23 option to a truthy value to reveal them.
 *
 * @return string[]
 */
function cffcr_hidden_guest_names(): array {
	if ( get_option( 'cffcr_show_table23', 0 ) ) {
		return array();
	}
	return array( 'Paige Weekes', 'Leah Hampshire', 'Sean Wadsworth', 'Connor Lewis', 'Tieney Daw', "Justin O'Neill" );
}

function cffcr_is_hidden_guest( string $name ): bool {
	foreach ( cffcr_hidden_guest_names() as $hidden ) {
		if ( 0 === strcasecmp( trim( $name ), $hidden ) ) {
			return true;
		}
	}
	return false;
}

function cffcr_company_display_name( string $company ): string {
	if ( false !== stripos( $company, '24 music' ) || false !== stripos( $company, '24 live' ) ) {
		return '24 Live';
	}
	if ( false !== stripos( $company, 'berts barrow' ) ) {
		return "Bert's Barrow";
	}
	return cffcr_title_case( $company );
}

function cffcr_apply_named_menu( array $guests ): array {
	$menus = array(
		"rob o'neill" => array(
			'starter' => 'No Starter',
			'main'    => 'Braised feather blade of beef with roast potatoes or chips.',
			'dessert' => 'Lemon Posset With Raspberries And Vanilla Shortbread',
		),
		'ben gray'    => array(
			'starter' => 'Butter Nut Squash Soup With Chilli Oil',
			'main'    => 'Braised feather blade of beef with truffle mash, seasonal veg and red wine jus',
			'dessert' => 'Lemon Posset With Raspberries And Vanilla Shortbread',
		),
		"justin o'neill" => array(
			'starter' => 'Kids Menu',
			'main'    => 'Kids Menu',
			'dessert' => 'Kids Menu',
		),
		'flossy winterburn' => array(
			'starter' => 'Kids Menu',
			'main'    => 'Kids Menu',
			'dessert' => 'Kids Menu',
		),
	);
	foreach ( $guests as &$g ) {
		$key = strtolower( trim( (string) ( $g['name'] ?? '' ) ) );
		if ( ! isset( $menus[ $key ] ) ) {
			continue;
		}
		foreach ( $menus[ $key ] as $course => $label ) {
			$g[ $course . '_raw' ] = $label;
			$g[ $course ]          = array(
				'kind'  => ( 0 === stripos( $label, 'no ' ) ? 'none' : 'other' ),
				'label' => $label,
				've'    => false,
			);
		}
	}
	unset( $g );
	return $guests;
}

/**
 * Turn raw entries into the model used by every output.
 *
 * @param array $entries Raw entries from the ability.
 * @return array{included:array,excluded:array}
 */
function cffcr_model( array $entries ): array {
	$exclude_ids = cffcr_exclude_ids();
	$ordinals    = cffcr_ordinal_map();
	$pattern     = cffcr_ordinals_regex();

	$included = array();
	$excluded = array();

	foreach ( $entries as $entry ) {
		$id = (int) ( $entry['id'] ?? 0 );

		if ( in_array( $id, $exclude_ids, true ) ) {
			$company    = '';
			$excluded[] = array( 'id' => $id, 'company' => '' );
			// Company name is filled in below once parsed; keep the slot index.
			$excluded_index = count( $excluded ) - 1;
		} else {
			$excluded_index = null;
		}

		$company   = '';
		$email     = '';
		$tickets   = 0;
		$names     = array();
		$starters  = array();
		$mains     = array();
		$desserts  = array();
		$diet_flag       = false;
		$diet_note       = '';
		$preorder_drinks = '';
		$venue           = '';
		$event           = '';

		foreach ( (array) ( $entry['details'] ?? array() ) as $detail ) {
			if ( ! is_array( $detail ) ) {
				continue;
			}

			$label = cffcr_clean( $detail['label'] ?? '' );
			$value = cffcr_value_text( $detail['value'] ?? '' );

			if ( 'Your Company Name' === $label ) {
				$company = $value;
				continue;
			}
			if ( 'Your Email Address' === $label ) {
				$email = $value;
				continue;
			}
			if ( 'Confirm Ticket Quantity' === $label ) {
				$tickets = (int) $value;
				continue;
			}
			if ( preg_match( '/^Guest (' . $pattern . ')$/i', $label, $m ) ) {
				$names[ $ordinals[ strtolower( $m[1] ) ] ] = $value;
				continue;
			}
			if ( preg_match( '/^Starter for Guest (' . $pattern . ')$/i', $label, $m ) ) {
				$starters[ $ordinals[ strtolower( $m[1] ) ] ] = $value;
				continue;
			}
			if ( preg_match( '/^Main Course for Guest (' . $pattern . ')$/i', $label, $m ) ) {
				$mains[ $ordinals[ strtolower( $m[1] ) ] ] = $value;
				continue;
			}
			if ( preg_match( '/^Dessert for Guest (' . $pattern . ')$/i', $label, $m ) ) {
				$desserts[ $ordinals[ strtolower( $m[1] ) ] ] = $value;
				continue;
			}
			if ( 0 === strpos( $label, 'Any special dietary requirements' ) ) {
				$diet_flag = (bool) preg_match( '/^\s*yes/i', $value );
				continue;
			}
			if ( 0 === strpos( $label, 'Detail any dietary' ) ) {
				/* Corkage question on IHD Jewellery Maker is not a dietary issue. */
				if ( false !== stripos( $value, 'corkage' ) ) {
					$diet_flag = false;
				} else {
					$diet_note = $value;
				}
				continue;
			}
			if ( 'fieldname67' === ( $detail['name'] ?? '' ) ) {
				$preorder_drinks = $value;
				continue;
			}
			if ( preg_match( '/^Awards Ceremony @ (.+)$/i', $label, $m ) ) {
				$venue = trim( $m[1] );
				continue;
			}
			if ( preg_match( '/^[A-Za-z]+ \d{1,2}(st|nd|rd|th) [A-Za-z]+ \d{4}$/', $label ) ) {
				$event = $label;
				continue;
			}
		}

		/* 24 Music Live: use the shared booking email. */
		if ( false !== stripos( $company, '24 music' ) || false !== stripos( $company, '24 live' ) ) {
			$email = 'hi@24-live.co.uk';
		}
		/* Bert's Barrow: use the shared booking email. */
		if ( false !== stripos( $company, 'bert' ) && false !== stripos( $company, 'barrow' ) ) {
			$email = 'bertsbarrow@gmail.com';
		}

		if ( null !== $excluded_index ) {
			$excluded[ $excluded_index ]['company'] = $company;
			continue;
		}

		$named_max  = $names ? max( array_keys( $names ) ) : 0;
		$guest_qty  = max( $tickets, $named_max );
		if ( $guest_qty < 1 && '' !== $company ) {
			$guest_qty = 1;
		}

		/* 24 Music Live and S Walsh Illustrations: explicit no-menu answers. */
		$email_key = strtolower( trim( $email ) );
		if ( in_array( $email_key, array( 'hi@24-live.co.uk', 'swalshillustrations@gmail.com' ), true )
			|| false !== stripos( $company, '24 music' ) || false !== stripos( $company, '24 live' )
			|| false !== stripos( $company, 's walsh illustrations' ) ) {
			$no_menu = true;
		} else {
			$no_menu = false;
		}

		$guests = array();
		for ( $i = 1; $i <= $guest_qty; $i++ ) {
			$starter_raw = isset( $starters[ $i ] ) ? $starters[ $i ] : '';
			$main_raw    = isset( $mains[ $i ] ) ? $mains[ $i ] : '';
			$dessert_raw = isset( $desserts[ $i ] ) ? $desserts[ $i ] : '';
			$has_name    = isset( $names[ $i ] ) && '' !== $names[ $i ];

			$guests[] = array(
				'no'          => $i,
				'name'        => $has_name ? cffcr_title_case( cffcr_swap_guest_name( $names[ $i ] ) ) : 'Unnamed guest ' . $i,
				'named'       => $has_name,
				'starter_raw' => $starter_raw,
				'main_raw'    => $main_raw,
				'dessert_raw' => $dessert_raw,
				'starter'     => cffcr_menu_item( $starter_raw, 'Starter' ),
				'main'        => cffcr_menu_item( $main_raw, 'Main' ),
				'dessert'     => cffcr_menu_item( $dessert_raw, 'Dessert' ),
			);
		}

		if ( $no_menu ) {
			$guests = cffcr_apply_no_menu( $guests );
		}
		$guests = cffcr_apply_named_menu( $guests );

		/* Per-guest company overrides. */
		$company_by_guest = array(
			'Jill Ryder'    => 'Jill Ryder Music',
			'Julie Smith'   => 'Blooms & Posies',
			'Stephen Smith' => 'Blooms & Posies',
			'Louise Smith'  => 'Blooms & Posies',
			'Lucy Hazlewood'   => 'Love Lucy',
			'Thomas Hazlewood' => 'Love Lucy',
		);
		foreach ( $guests as &$g ) {
			$gname = trim( (string) ( $g['name'] ?? '' ) );
			foreach ( $company_by_guest as $name => $company_override ) {
				if ( 0 === strcasecmp( $gname, $name ) ) {
					$g['company'] = $company_override;
					break;
				}
			}
		}
		unset( $g );

		/* Suit One Suit All: drop the unnamed Guest 8 and Guest 10 slots. */
		if ( false !== stripos( $company, 'suit one suit all' ) ) {
			$filtered = array();
			foreach ( $guests as $g ) {
				if ( 8 === (int) $g['no'] || 10 === (int) $g['no'] ) { continue; }
				/* Oliver Parker is the magician: show his own company name, not the venue/suit booking company. */
				$alias_c = cffcr_company_alias( (string) ( $g['name'] ?? '' ) );
				if ( $alias_c !== (string) ( $g['name'] ?? '' ) ) {
					$g['company'] = $alias_c;
				}
				$filtered[] = $g;
			}
			$guests = $filtered;
		}

		/* Top Mark Suits: drop the unnamed Guest 1 - 8 slots. */
		if ( false !== stripos( (string) $company, 'top mark suits' ) ) {
			$filtered_suits = array();
			foreach ( $guests as $g ) {
				if ( ! $g['named'] && (int) $g['no'] <= 8 ) { continue; }
				$filtered_suits[] = $g;
			}
			$guests = $filtered_suits;
		}

		/* Top Mark Suit Hire: drop the unnamed Guest 8 slot. */
		if ( false !== stripos( (string) $company, 'top mark suit hire' ) ) {
			$filtered_hire = array();
			foreach ( $guests as $g ) {
				if ( ! $g['named'] && 8 === (int) $g['no'] ) { continue; }
				$filtered_hire[] = $g;
			}
			$guests = $filtered_hire;
		}

		/* Top Mark Suits: drop the entry entirely. */
		if ( false !== stripos( (string) $company, 'top mark suits' ) ) {
			$excluded[] = array( 'id' => $id, 'company' => $company );
			continue;
		}

		/* Top Mark Suit Hire: drop the unnamed Guest 8 slot. */
		if ( false !== stripos( (string) $company, 'top mark suit hire' ) ) {
			$filtered_hire = array();
			foreach ( $guests as $g ) {
				if ( ! $g['named'] && 8 === (int) $g['no'] ) { continue; }
				$filtered_hire[] = $g;
			}
			$guests = $filtered_hire;
		}

		/* The UK Wedding Event: drop the Unnamed guest 4 slot. */
		if ( false !== stripos( (string) $company, 'uk wedding event' ) ) {
			$filtered_uke = array();
			foreach ( $guests as $g ) {
				if ( ! $g['named'] && 4 === (int) $g['no'] ) { continue; }
				$filtered_uke[] = $g;
			}
			$guests = $filtered_uke;
		}

		/* Janet and Colin Wilson: per-guest company override. */
		if ( false !== stripos( $company, 'janet and colin wilson' ) ) {
			foreach ( $guests as &$g ) {
				$gname = strtolower( trim( (string) $g['name'] ) );
				if ( false !== strpos( $gname, 'janet' ) ) {
					$g['company'] = 'CPW Chauffeurs / The UK Wedding Event';
					$g['group']   = 'janet-colin';
				} elseif ( false !== strpos( $gname, 'colin' ) ) {
					$g['company'] = 'CPW Chauffeurs';
					$g['group']   = 'janet-colin';
				}
			}
		}

		/* S Walsh Illustrations: name Guest 1 and Guest 2. */
		if ( false !== stripos( $company, 'S Walsh Illustrations' ) ) {
			$walsh_names = array( 1 => 'Samantha Walsh', 2 => 'Karen Walsh' );
			foreach ( $guests as &$g ) {
				if ( isset( $walsh_names[ (int) $g['no'] ] ) ) {
					$g['name']  = $walsh_names[ (int) $g['no'] ];
					$g['named'] = true;
				}
			}
			unset( $g );
		}

		$note_lower = strtolower( $diet_note );
		$severity   = 'normal';
		$tag        = 'Dietary requirement';
		if ( preg_match( '/coeliac|celiac|gluten/i', $note_lower ) ) {
			$severity = 'critical';
			$tag      = 'Coeliac';
		} elseif ( preg_match( '/nut|peanut/i', $note_lower ) ) {
			$severity = 'normal';
			$tag      = 'Nut allergy';
		}

		/* Exclude refunded submissions (matched tickets payment status = Refunded). */
		if ( cffcr_is_refunded( $company, $entry ) ) {
			$excluded[] = array( 'id' => $id, 'company' => $company );
			continue;
		}

		$included[] = array(
			'id'         => $id,
			'company'    => '' !== $company ? cffcr_company_display_name( $company ) : 'Entry ' . $id,
			'email'      => $email,
			'tickets'    => $tickets,
			'paid'       => ( function () use ( $company ) { $pv = cffcr_paid_value( array( 'company' => $company ) ); return 'Paid' === $pv || 'Complimentary' === $pv; } )(),
			'submitted'  => isset( $entry['date'] ) ? (int) $entry['date'] : null,
			'guests'     => $guests,
			'flagged'         => $diet_flag,
			'note'            => $diet_note,
			'preorder_drinks' => $preorder_drinks,
			'tag'             => $tag,
			'severity'   => $severity,
			'venue'      => $venue,
			'event_date' => $event,
		);
	}

	return array(
		'included' => $included,
		'excluded' => $excluded,
	);
}

function cffcr_signature( array $entry ): string {
	$parts   = array();
	$parts[] = 'id=' . ( $entry['id'] ?? '' );
	$parts[] = 'date=' . ( $entry['date'] ?? '' );

	foreach ( (array) ( $entry['details'] ?? array() ) as $detail ) {
		if ( ! is_array( $detail ) ) {
			continue;
		}

		$value = $detail['value'] ?? '';
		if ( is_array( $value ) ) {
			// Multi-select fields (e.g. drinks options) arrive as arrays.
			$value = wp_json_encode( $value );
		}

		$parts[] = ( $detail['name'] ?? '' ) . '=' . $value;
	}

	return hash( 'sha256', implode( '|', $parts ) );
}

/* -------------------------------------------------------------------------
 * Data source
 * ---------------------------------------------------------------------- */

/**
 * @return array|WP_Error
 */
function cffcr_fetch_entries( ?int $form_id = null ) {
	$form_id = $form_id ?: cffcr_form_id();

	if ( ! function_exists( 'wp_get_ability' ) ) {
		return new WP_Error( 'cffcr_no_abilities', 'The WordPress Abilities API is not available, so form entries cannot be read.' );
	}

	$ability = wp_get_ability( 'cff/get-entries' );
	if ( ! $ability ) {
		return new WP_Error( 'cffcr_no_ability', 'The Calculated Fields Form entries ability (cff/get-entries) is not registered.' );
	}

	$all    = array();
	$offset = 0;
	$limit  = 100;

	for ( $page = 0; $page < 50; $page++ ) {
		$result = $ability->execute(
			array(
				'form_ids' => $form_id,
				'limit'    => $limit,
				'offset'   => $offset,
			)
		);

		if ( is_wp_error( $result ) ) {
			return $result;
		}

		if ( ! is_array( $result ) ) {
			return new WP_Error( 'cffcr_bad_payload', 'The form entries ability returned an unexpected response.' );
		}

		$all = array_merge( $all, $result );

		if ( count( $result ) < $limit ) {
			break;
		}

		$offset += $limit;
	}

	/* Sort by submission date descending so newest submissions appear first. */
	usort(
		$all,
		static function ( $a, $b ) {
			$da = (int) ( $a['date'] ?? 0 );
			$db = (int) ( $b['date'] ?? 0 );
			if ( $da !== $db ) {
				return $db <=> $da;
			}
			return (int) ( $b['id'] ?? 0 ) <=> (int) ( $a['id'] ?? 0 );
		}
	);

	return $all;
}

/* -------------------------------------------------------------------------
 * CSV
 * ---------------------------------------------------------------------- */

/* -------------------------------------------------------------------------
 * Paid status (from Gravity Forms tickets entries)
 * ---------------------------------------------------------------------- */

function cffcr_combined_note( $company ): string {
	$tickets = cfftr_fetch_entries( cfftr_form_id() );
	if ( is_wp_error( $tickets ) || empty( $tickets ) ) {
		return '';
	}
	$matching = array();
	foreach ( $tickets as $t ) {
		if ( cffcr_companies_match( cfftr_company_name( $t ), $company ) ) {
			$matching[] = $t;
		}
	}
	if ( count( $matching ) < 2 ) {
		return '';
	}
	// most recent date
	$primaryTs = -1;
	$primaryDc = '';
	foreach ( $matching as $t ) {
		$dc = (string) ( $t['date_created'] ?? ( $t['date'] ?? '' ) );
		$ts = ( '' !== $dc ) ? ( is_numeric( $dc ) ? (int) $dc : (int) strtotime( $dc ) ) : 0;
		if ( $ts > $primaryTs ) {
			$primaryTs = $ts;
			$primaryDc = $dc;
		}
	}
	// other dates (all except one occurrence of the primary)
	$others = array();
	$removed = false;
	foreach ( $matching as $t ) {
		$dc = (string) ( $t['date_created'] ?? ( $t['date'] ?? '' ) );
		if ( ! $removed && $dc === $primaryDc ) {
			$removed = true;
			continue;
		}
		$others[] = $dc;
	}
	$suffix = ' & More Than One Booking Instance';
	if ( ! empty( $others ) ) {
		$formatted = array();
		foreach ( $others as $od ) {
			$ts = ( '' !== $od ) ? ( is_numeric( $od ) ? (int) $od : (int) strtotime( $od ) ) : 0;
			$formatted[] = ( $ts > 0 ) ? wp_date( 'd M Y H:i', $ts ) : (string) $od;
		}
		$suffix .= ' (' . implode( ', ', $formatted ) . ')';
	}
	return $suffix;
}

function cffcr_is_complimentary( $company ): bool {
	$complimentary = array( 'sparkarama', 'the uk wedding event', 'uk wedding event', 'janet and colin wilson', 'cpw chauffeurs', 'kulture projects', 'blueberry group', 'blueberry', 'jellybean photobooth', 'jellybean', 'beth fox (presenter)', 'beth fox', 'presenter', 'slp college', 'slp' );
	return in_array( strtolower( trim( (string) $company ) ), $complimentary, true );
}

function cffcr_is_refunded( string $company, array $entry = array() ): bool {
	if ( cffcr_is_complimentary( $company ) ) {
		return false;
	}
	$tickets = cfftr_fetch_entries( cfftr_form_id() );
	if ( is_wp_error( $tickets ) || empty( $tickets ) ) {
		return false;
	}
	$ticket = cffcr_find_ticket_entry( $tickets, $company );
	if ( null === $ticket ) {
		return false;
	}
	return 'Refunded' === cfftr_payment_status( $ticket );
}

function cffcr_paid_value( array $entry ): string {
	if ( cffcr_is_complimentary( $entry['company'] ?? '' ) ) {
		return 'Complimentary';
	}
	$tickets = cfftr_fetch_entries( cfftr_form_id() );
	if ( is_wp_error( $tickets ) || empty( $tickets ) ) {
		return 'Outstanding';
	}
	$ticket = cffcr_find_ticket_entry( $tickets, $entry['company'] ?? '' );
	if ( null === $ticket ) {
		return 'Outstanding';
	}
	$status = cfftr_payment_status( $ticket );
	if ( 'Paid' === $status || 'Complimentary' === $status ) {
		return $status;
	}
	return 'Outstanding';
}

function cffcr_gf_payment_amount( array $entry ): string {
	if ( cffcr_is_complimentary( $entry['company'] ?? '' ) ) {
		return '0';
	}
	$company_key = strtolower( trim( (string) ( $entry['company'] ?? '' ) ) );
	if ( false !== strpos( $company_key, 'suit one suit all' ) ) {
		return '768';
	}
	$tickets = cfftr_fetch_entries( cfftr_form_id() );
	if ( is_wp_error( $tickets ) || empty( $tickets ) ) {
		return '';
	}
	$total = 0.0;
	$found = false;
	foreach ( $tickets as $ticket ) {
		if ( cffcr_companies_match( cfftr_company_name( $ticket ), $entry['company'] ?? '' ) ) {
			$found = true;
			$total += (float) cfftr_payment_amount( $ticket );
		}
	}
	if ( ! $found ) {
		// No GF ticket match: use form 9 ticket quantity × £96.00
		$tickets_qty = (int) ( $entry['tickets'] ?? 0 );
		if ( $tickets_qty < 1 ) {
			$tickets_qty = 1;
		}
		$calc = $tickets_qty * 96;
		return (string) $calc;
	}
	$total = round( $total, 2 );
	return ( $total == (int) $total ) ? (string) (int) $total : (string) $total;
}

function cffcr_gf_ticket_quantity( array $entry ): string {
	$company = (string) ( $entry['company'] ?? '' );
	if ( cffcr_is_complimentary( $company ) ) {
		// Sum tickets from all separate catering entries for this company.
		$all_entries = isset( $GLOBALS['cffcr_current_included'] ) ? $GLOBALS['cffcr_current_included'] : array();
		$total = 0;
		foreach ( $all_entries as $e ) {
			if ( (string) ( $e['company'] ?? '' ) === $company ) {
				$total += (int) ( $e['tickets'] ?? 0 );
			}
		}
		if ( $total > 0 ) {
			return (string) $total;
		}
		// Fallback: try GF form 6.
		$tickets = cfftr_fetch_entries( cfftr_form_id() );
		if ( ! is_wp_error( $tickets ) && ! empty( $tickets ) ) {
			$gf_total = 0;
			$found = false;
			foreach ( $tickets as $ticket ) {
				if ( cffcr_companies_match( cfftr_company_name( $ticket ), $company ) ) {
					$found = true;
					$gf_total += (int) cfftr_ticket_quantity( $ticket );
				}
			}
			if ( $found ) {
				return (string) $gf_total;
			}
		}
		return (string) ( $entry['tickets'] ?? 0 );
	}
	$tickets = cfftr_fetch_entries( cfftr_form_id() );
	if ( is_wp_error( $tickets ) || empty( $tickets ) ) {
		return '';
	}
	$total = 0;
	$found = false;
	foreach ( $tickets as $ticket ) {
		if ( cffcr_companies_match( cfftr_company_name( $ticket ), $entry['company'] ?? '' ) ) {
			$found = true;
			$total += (int) cfftr_ticket_quantity( $ticket );
		}
	}
	if ( ! $found ) {
		return '';
	}
	return (string) $total;
}

function cffcr_submission_date( array $entry ): string {
	$tickets = cfftr_fetch_entries( cfftr_form_id() );
	$raw = '';
	if ( ! is_wp_error( $tickets ) && ! empty( $tickets ) ) {
		$ticket = cffcr_find_ticket_entry( $tickets, $entry['company'] ?? '' );
		if ( null !== $ticket ) {
			$raw = $ticket['date_created'] ?? ( $ticket['date'] ?? '' );
		}
	}
	if ( '' === (string) $raw ) {
		$raw = $entry['submitted'] ?? ( $entry['date'] ?? '' );
	}
	if ( '' === (string) $raw || null === $raw ) {
		return '';
	}
	$ts = is_numeric( $raw ) ? (int) $raw : strtotime( (string) $raw );
	if ( false === $ts || null === $ts ) {
		return (string) $raw;
	}
	return wp_date( 'd M Y H:i', $ts );
}

function cffcr_submission_date_source( array $entry ): string {
	$tickets = cfftr_fetch_entries( cfftr_form_id() );
	if ( ! is_wp_error( $tickets ) && ! empty( $tickets ) ) {
		$ticket = cffcr_find_ticket_entry( $tickets, $entry['company'] ?? '' );
		if ( null !== $ticket ) {
			$raw = $ticket['date_created'] ?? ( $ticket['date'] ?? '' );
			if ( '' !== (string) $raw ) {
				return 'gf';
			}
		}
	}
	return 'cff';
}

function cffcr_order_query( array $entry ): string {
	$company = (string) ( $entry['company'] ?? '' );
	if ( cffcr_is_complimentary( $company ) ) {
		// For complementary, just say "As Selected" (tickets are complementary).
		$result = 'As Selected';
	} else {
		$ticket_qty = cffcr_gf_ticket_quantity( $entry );
		$cff_qty = (int) ( $entry['tickets'] ?? 0 );
		if ( '' === $ticket_qty ) {
			$result = 'No ticket order';
		} else {
			$diff = (int) $ticket_qty - $cff_qty;
			if ( 0 === $diff ) {
				$result = 'Tickets & Meal Number Match';
			} else {
				$n = abs( $diff );
				$word = ( 1 === $n ) ? 'ticket' : 'tickets';
				if ( $diff > 0 ) {
					$result = '+' . $diff . ' more ' . $word;
				} else {
					$result = $diff . ' less ' . $word;
				}
			}
		}
	}
	// Append note if multiple ticket entries were combined.
	$tickets = cfftr_fetch_entries( cfftr_form_id() );
	if ( ! is_wp_error( $tickets ) && ! empty( $tickets ) ) {
		$matches = 0;
		foreach ( $tickets as $t ) {
			if ( cffcr_companies_match( cfftr_company_name( $t ), $entry['company'] ?? '' ) ) {
				$matches++;
			}
		}
		if ( $matches > 1 ) {
			$result .= cffcr_combined_note( $entry['company'] ?? '' );
		}
	}
	return $result;
}

/* -------------------------------------------------------------------------
 * Fuzzy company-name matching (catering <-> Gravity Forms tickets)
 * ---------------------------------------------------------------------- */

function cffcr_normalize_company_key( $value ): string {
	$s = html_entity_decode( (string) $value, ENT_QUOTES | ENT_HTML5, 'UTF-8' );
	$s = cffcr_clean( $s );
	$s = cffcr_company_alias( $s );
	$s = str_replace( array( "\xe2\x80\x98", "\xe2\x80\x99", "\xe2\x80\x9b", "\xe2\x80\x9c", "\xe2\x80\x9d" ), "'", $s );
	$s = strtolower( $s );
	$s = preg_replace( '/\s+/u', '', $s );
	return (string) $s;
}

function cffcr_company_alias( string $name ): string {
	$aliases = array(
		'the engine shed wetherby' => 'The Engine Shed',
		'sarah hedley' => "Aisla's Crafty Creations",
		'simon hedley' => "Aisla's Crafty Creations",
		'joanne openshaw' => 'Blooms & Posies',
		'greg openshaw' => 'Blooms & Posies',
		'oliver parker' => 'Oliver Parker Magician',
		'beth fox' => 'Presenter',
		'24 music live' => '24 Live',
		'berts barrow' => "Bert's Barrow",
		'anna' => 'Kulture Projects / SLP College',
	);
	$key = strtolower( trim( $name ) );
	return $aliases[ $key ] ?? $name;
}

function cffcr_strip_company_suffix( string $s ): string {
	$suffixes = array( 'limitedcompany', 'limited', 'ltd', 'plc', 'inc', 'llc', 'company', 'co', 'uk' );
	foreach ( $suffixes as $suf ) {
		if ( strlen( $s ) > strlen( $suf ) && substr( $s, -strlen( $suf ) ) === $suf ) {
			return substr( $s, 0, -strlen( $suf ) );
		}
	}
	return $s;
}

function cffcr_find_ticket_entry( array $tickets, $company ): ?array {
	foreach ( $tickets as $t ) {
		if ( cffcr_companies_match( cfftr_company_name( $t ), $company ) ) {
			return $t;
		}
	}
	return null;
}
function cffcr_companies_match( $a, $b ): bool {
	$na = cffcr_normalize_company_key( $a );
	$nb = cffcr_normalize_company_key( $b );
	if ( '' === $na || '' === $nb ) {
		return false;
	}
	if ( $na === $nb ) {
		return true;
	}
	// suffix-stripped
	$sa = cffcr_strip_company_suffix( $na );
	$sb = cffcr_strip_company_suffix( $nb );
	if ( '' !== $sa && $sa === $sb && $sa !== $na && $sa !== $nb ) {
		// only count if at least one side actually had a suffix stripped
		return true;
	}
	// Actually also match if both strip to same even if no suffix (exact already handled)
	if ( '' !== $sa && $sa === $sb ) {
		return true;
	}
	// contains (min length 6)
	if ( strlen( $na ) >= 6 && strlen( $nb ) >= 6 && ( false !== strpos( $na, $nb ) || false !== strpos( $nb, $na ) ) ) {
		return true;
	}
	// Fallback: check if one name contains the other (ignoring spaces, parens, case).
	$nna = strtolower( preg_replace( '/[^a-z0-9]/', '', (string) $a ) );
	$nnb = strtolower( preg_replace( '/[^a-z0-9]/', '', (string) $b ) );
	if ( '' !== $nna && '' !== $nnb && ( false !== strpos( $nna, $nnb ) || false !== strpos( $nnb, $nna ) ) ) {
		return true;
	}
	return false;
}

function cffcr_columns(): array {
	return array(
		'Company',
		'Email',
		'Ticket Qty',
		'Guest No',
		'Guest Name',
		'Starter',
		'Main',
		'Dessert',
		'Dietary Follow-up',
		'Dietary Notes',
		'Pre-Order Table Drinks',
		'Payment Status',
		'Payment Amount',
		'Ticket Quantity',
		'Order Ticket Query',
		'Submission Date',
	);
}

function cffcr_rows( array $entries ): array {
	$rows = array();

	foreach ( $entries as $entry ) {
		$first = true;

		$paid = cffcr_paid_value( $entry );
		$payment_amount = cffcr_gf_payment_amount( $entry );
		$ticket_qty = cffcr_gf_ticket_quantity( $entry );
		$order_query = cffcr_order_query( $entry );
		$submission_date = cffcr_submission_date( $entry );

		foreach ( $entry['guests'] as $guest ) {
			$rows[] = array(
				$entry['company'],
				$entry['email'],
				$entry['tickets'],
				$guest['no'],
				$guest['name'],
				$guest['starter_raw'],
				$guest['main_raw'],
				$guest['dessert_raw'],
				$entry['flagged'] ? 'Yes' : 'No',
				$entry['note'],
				$first ? $entry['preorder_drinks'] : '',
				$paid,
				$payment_amount,
				$ticket_qty,
				$order_query,
				$submission_date,
			);

			$first = false;
		}
	}

	return $rows;
}

function cffcr_write_file( string $path, string $contents ): void {
	if ( false === @file_put_contents( $path, $contents ) ) {
		throw new Exception( 'Could not write ' . basename( $path ) . '. Check that the uploads folder is writable.' );
	}
}

function cffcr_csv( array $rows, ?array $columns = null ): string {
	$columns = null === $columns ? cffcr_columns() : $columns;

	$fh = fopen( 'php://temp', 'r+' );
	if ( false === $fh ) {
		throw new Exception( 'Could not open a temporary stream.' );
	}

	fwrite( $fh, "\xEF\xBB\xBF" );
	// Pass the escape argument explicitly (backslash) to avoid the PHP 8.4
	// deprecation notice about the changing default.
	fputcsv( $fh, $columns, ',', '"', '\\' );

	foreach ( $rows as $row ) {
		fputcsv( $fh, $row, ',', '"', '\\' );
	}

	rewind( $fh );
	$csv = stream_get_contents( $fh );
	fclose( $fh );

	return (string) $csv;
}

/* -------------------------------------------------------------------------
 * Excel (xlsx written as raw OOXML)
 * ---------------------------------------------------------------------- */

function cffcr_col_letter( int $index ): string {
	$letters = '';
	while ( $index > 0 ) {
		$rem     = ( $index - 1 ) % 26;
		$letters = chr( 65 + $rem ) . $letters;
		$index   = (int) floor( ( $index - 1 ) / 26 );
	}
	return $letters;
}

function cffcr_xml( $text ): string {
	$s = (string) $text;
	$s = preg_replace( '/[\x00-\x08\x0B\x0C\x0E-\x1F]/', '', $s );
	return htmlspecialchars( (string) $s, ENT_QUOTES | ENT_XML1, 'UTF-8' );
}

/**
 * @return array{v:mixed,num:bool,style:int}
 */
function cffcr_cell( $value, bool $number = false, int $style = 0 ): array {
	if ( is_array( $value ) || is_object( $value ) ) {
		$value = '';
	}
	if ( null === $value ) {
		$value = '';
	}
	return array(
		'v'     => $value,
		'num'   => $number,
		'style' => $style,
	);
}

/**
 * @param array{name:string,columns:array,rows:array,filter:bool} $sheet
 */
function cffcr_sheet_xml( array $sheet ): string {
	$pieces   = array();
	$pieces[] = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>';
	$pieces[] = '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">';
	$pieces[] = '<sheetViews><sheetView workbookViewId="0">';
	$pieces[] = '<pane ySplit="1" topLeftCell="A2" activePane="bottomLeft" state="frozen"/>';
	$pieces[] = '<selection pane="bottomLeft" activeCell="A2" sqref="A2"/>';
	$pieces[] = '</sheetView></sheetViews>';

	$pieces[] = '<cols>';
	foreach ( $sheet['columns'] as $i => $column ) {
		$n        = $i + 1;
		$width    = isset( $column['width'] ) ? $column['width'] : 14;
		$pieces[] = '<col min="' . $n . '" max="' . $n . '" width="' . $width . '" customWidth="1"/>';
	}
	$pieces[] = '</cols>';

	$pieces[] = '<sheetData>';

	$pieces[] = '<row r="1" ht="22" customHeight="1">';
	foreach ( $sheet['columns'] as $i => $column ) {
		$ref      = cffcr_col_letter( $i + 1 ) . '1';
		$pieces[] = '<c r="' . $ref . '" t="inlineStr" s="1"><is><t xml:space="preserve">' . cffcr_xml( $column['header'] ) . '</t></is></c>';
	}
	$pieces[] = '</row>';

	foreach ( $sheet['rows'] as $r => $row ) {
		$row_num  = $r + 2;
		$pieces[] = '<row r="' . $row_num . '">';
		$col_count = count( $sheet['columns'] );
		if ( ! is_array( $row ) ) {
			$row = array();
		}
		// Pad or truncate to match column count.
		if ( count( $row ) < $col_count ) {
			$row = array_pad( $row, $col_count, cffcr_cell( '', false, 0 ) );
		} elseif ( count( $row ) > $col_count ) {
			$row = array_slice( $row, 0, $col_count );
		}
		foreach ( $row as $c => $cell ) {
			if ( ! is_array( $cell ) ) {
				$cell = cffcr_cell( (string) $cell, false, 0 );
			}
			$ref      = cffcr_col_letter( $c + 1 ) . $row_num;
			$style    = (int) ( $cell['style'] ?? 0 );
			$style_at = $style > 0 ? ' s="' . $style . '"' : '';

			if ( ! empty( $cell['num'] ) && is_numeric( $cell['v'] ) ) {
				$pieces[] = '<c r="' . $ref . '"' . $style_at . '><v>' . cffcr_xml( $cell['v'] ) . '</v></c>';
			} else {
				$pieces[] = '<c r="' . $ref . '" t="inlineStr"' . $style_at . '><is><t xml:space="preserve">' . cffcr_xml( $cell['v'] ) . '</t></is></c>';
			}
		}

		$pieces[] = '</row>';
	}

	$pieces[] = '</sheetData>';

	if ( ! empty( $sheet['filter'] ) && $sheet['rows'] ) {
		$last_data_row = 0;
		$seen_blank    = false;
		foreach ( $sheet['rows'] as $r => $row ) {
			$has_content = false;
			if ( is_array( $row ) ) {
				foreach ( $row as $cell ) {
					if ( is_array( $cell ) && '' !== trim( (string) ( $cell['v'] ?? '' ) ) ) {
						$has_content = true;
						break;
					}
				}
			}
			if ( $has_content && ! $seen_blank ) {
				$last_data_row = $r + 1;
			} elseif ( ! $has_content ) {
				$seen_blank = true;
			}
		}
		if ( $last_data_row > 0 ) {
			$last_col = cffcr_col_letter( count( $sheet['columns'] ) );
			$last_row = $last_data_row + 1;
			$pieces[] = '<autoFilter ref="A1:' . $last_col . $last_row . '"/>';
		}
	}

	$pieces[] = '</worksheet>';

	return implode( '', $pieces );
}

function cffcr_styles_xml(): string {
	return <<<'XML'
<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">
<numFmts count="2"><numFmt numFmtId="164" formatCode="&quot;£&quot;#,##0.00"/><numFmt numFmtId="165" formatCode="0.000"/></numFmts>
<fonts count="3">
<font><sz val="11"/><name val="Calibri"/></font>
<font><b/><color rgb="FFFFFFFF"/><sz val="11"/><name val="Calibri"/></font>
<font><b/><color rgb="FF1A1917"/><sz val="11"/><name val="Calibri"/></font>
</fonts>
<fills count="9">
<fill><patternFill patternType="none"/></fill>
<fill><patternFill patternType="gray125"/></fill>
<fill><patternFill patternType="solid"><fgColor rgb="FF4C1D95"/><bgColor indexed="64"/></patternFill></fill>
<fill><patternFill patternType="solid"><fgColor rgb="FFFEF3C7"/><bgColor indexed="64"/></patternFill></fill>
<fill><patternFill patternType="solid"><fgColor rgb="FFFECACA"/><bgColor indexed="64"/></patternFill></fill>
<fill><patternFill patternType="solid"><fgColor rgb="FF93C5FD"/><bgColor indexed="64"/></patternFill></fill>
<fill><patternFill patternType="solid"><fgColor rgb="FFC6EFCE"/><bgColor indexed="64"/></patternFill></fill>
<fill><patternFill patternType="solid"><fgColor rgb="FF000000"/><bgColor indexed="64"/></patternFill></fill>
<fill><patternFill patternType="solid"><fgColor rgb="FF991B1B"/><bgColor indexed="64"/></patternFill></fill>
</fills>
<borders count="1"><border><left/><right/><top/><bottom/><diagonal/></border></borders>
<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>
<cellXfs count="13">
<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>
<xf numFmtId="0" fontId="1" fillId="2" borderId="0" xfId="0" applyFont="1" applyFill="1"/>
<xf numFmtId="0" fontId="0" fillId="3" borderId="0" xfId="0" applyFill="1"/>
<xf numFmtId="0" fontId="2" fillId="0" borderId="0" xfId="0" applyFont="1"/>
<xf numFmtId="164" fontId="0" fillId="0" borderId="0" xfId="0" applyNumberFormat="1"/>
<xf numFmtId="0" fontId="0" fillId="4" borderId="0" xfId="0" applyFill="1"/>
<xf numFmtId="164" fontId="0" fillId="4" borderId="0" xfId="0" applyNumberFormat="1" applyFill="1"/>
<xf numFmtId="0" fontId="0" fillId="5" borderId="0" xfId="0" applyFill="1"/>
<xf numFmtId="0" fontId="0" fillId="6" borderId="0" xfId="0" applyFill="1"/>
<xf numFmtId="0" fontId="1" fillId="7" borderId="0" xfId="0" applyFont="1" applyFill="1"/>
<xf numFmtId="164" fontId="1" fillId="7" borderId="0" xfId="0" applyNumberFormat="1" applyFont="1" applyFill="1"/>
<xf numFmtId="0" fontId="1" fillId="8" borderId="0" xfId="0" applyFont="1" applyFill="1"/>
<xf numFmtId="165" fontId="0" fillId="0" borderId="0" xfId="0" applyNumberFormat="1"/>
</cellXfs>
</styleSheet>
XML;
}

/**
 * @param array<int, array{name:string,columns:array,rows:array,filter:bool}> $sheets
 */
function cffcr_write_xlsx( string $path, array $sheets ): void {
	if ( ! class_exists( 'ZipArchive' ) ) {
		throw new Exception( 'The PHP zip extension is not available on this server.' );
	}

	$tmp = $path . '.tmp';
	if ( file_exists( $tmp ) ) {
		@unlink( $tmp );
	}

	$zip = new ZipArchive();
	if ( true !== $zip->open( $tmp, ZipArchive::CREATE | ZipArchive::OVERWRITE ) ) {
		throw new Exception( 'Could not create the workbook file.' );
	}

	$content_types  = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>';
	$content_types .= '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">';
	$content_types .= '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>';
	$content_types .= '<Default Extension="xml" ContentType="application/xml"/>';
	$content_types .= '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>';
	$content_types .= '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>';

	foreach ( $sheets as $i => $sheet ) {
		$content_types .= '<Override PartName="/xl/worksheets/sheet' . ( $i + 1 ) . '.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>';
	}
	$content_types .= '</Types>';

	$root_rels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
		. '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
		. '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
		. '</Relationships>';

	$workbook = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
		. '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"><sheets>';

	foreach ( $sheets as $i => $sheet ) {
		$workbook .= '<sheet name="' . cffcr_xml( $sheet['name'] ) . '" sheetId="' . ( $i + 1 ) . '" r:id="rId' . ( $i + 1 ) . '"/>';
	}
	$workbook .= '</sheets></workbook>';

	$workbook_rels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
		. '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">';

	foreach ( $sheets as $i => $sheet ) {
		$workbook_rels .= '<Relationship Id="rId' . ( $i + 1 ) . '" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet' . ( $i + 1 ) . '.xml"/>';
	}
	$workbook_rels .= '<Relationship Id="rId' . ( count( $sheets ) + 1 ) . '" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>';
	$workbook_rels .= '</Relationships>';

	$zip->addFromString( '[Content_Types].xml', $content_types );
	$zip->addFromString( '_rels/.rels', $root_rels );
	$zip->addFromString( 'xl/workbook.xml', $workbook );
	$zip->addFromString( 'xl/_rels/workbook.xml.rels', $workbook_rels );
	$zip->addFromString( 'xl/styles.xml', cffcr_styles_xml() );

	foreach ( $sheets as $i => $sheet ) {
		$zip->addFromString( 'xl/worksheets/sheet' . ( $i + 1 ) . '.xml', cffcr_sheet_xml( $sheet ) );
	}

	$zip->close();

	if ( file_exists( $path ) ) {
		@unlink( $path );
	}

	if ( ! @rename( $tmp, $path ) ) {
		@unlink( $tmp );
		throw new Exception( 'Could not save the workbook.' );
	}
}

function cffcr_is_kids_menu( array $guest ): bool {
	foreach ( array( 'starter_raw', 'main_raw', 'dessert_raw' ) as $key ) {
		if ( false === stripos( (string) ( $guest[ $key ] ?? '' ), 'kids menu' ) ) {
			return false;
		}
	}
	return true;
}

function cffcr_is_alternative_main( array $guest ): bool {
	$main = (string) ( $guest['main_raw'] ?? '' );
	return false !== stripos( $main, 'alternative' ) || false !== stripos( $main, 'feather blade' );
}

function cffcr_has_no_meal( array $guest ): bool {
	foreach ( array( 'starter_raw', 'main_raw', 'dessert_raw' ) as $key ) {
		if ( 0 !== stripos( trim( (string) ( $guest[ $key ] ?? '' ) ), 'no ' ) ) {
			return false;
		}
	}
	return true;
}

function cffcr_guest_sheet_rows( array $entries, bool $plain = false ): array {
	$rows   = array();
	$legend = array(
		array( 'style' => 2, 'label' => 'Yellow = Meal Allergy Note' ),
		array( 'style' => 8, 'label' => 'Green = Kids Menu' ),
		array( 'style' => 5, 'label' => 'Red = Alternative Main Course' ),
		array( 'style' => 7, 'label' => 'Blue = No Meal' ),
	);
	if ( ! $plain ) {
		$legend = array(
			array( 'style' => 8, 'label' => 'Green = Booked Tickets but not Meals Yet' ),
			array( 'style' => 8, 'label' => 'Green = Kids Menu' ),
			array( 'style' => 2, 'label' => 'Yellow = Meal Allergy Note' ),
			array( 'style' => 5, 'label' => 'Red = Complementary Tickets' ),
			array( 'style' => 5, 'label' => 'Red = Alternative Main Course' ),
			array( 'style' => 7, 'label' => 'Blue = No Meal' ),
		);
	}
	/* Key at the top of the sheet. */
	foreach ( $legend as $l ) {
		$cells   = array();
		$cells[] = cffcr_cell( '', false, $l['style'] );
		$cells[] = cffcr_cell( $l['label'], false, 0 );
		for ( $i = 2; $i < count( cffcr_guest_columns() ); $i++ ) {
			$cells[] = cffcr_cell( '', false, 0 );
		}
		$rows[] = $cells;
	}
	$rows[] = array();

	$table_map = function_exists( 'cffcr_guest_table_map' ) ? cffcr_guest_table_map( $entries ) : array();
	$flat      = array();
	foreach ( $entries as $ei => $entry ) {
		foreach ( $entry['guests'] as $guest ) {
			$key  = strtolower( trim( (string) ( $guest['name'] ?? '' ) ) );
			$seat = $table_map[ $key ] ?? array( 'table' => 0, 'pos' => 0 );
			$flat[] = array(
				'entry' => $entry,
				'guest' => $guest,
				'table' => (int) $seat['table'],
				'pos'   => (int) $seat['pos'],
				'ei'    => $ei,
			);
		}
	}
	usort(
		$flat,
		static function ( $a, $b ) {
			$ta = (int) $a['table'];
			$tb = (int) $b['table'];
			if ( 0 === $ta ) { $ta = 999; }
			if ( 0 === $tb ) { $tb = 999; }
			if ( $ta !== $tb ) { return $ta <=> $tb; }
			if ( $ta < 999 && (int) $a['pos'] !== (int) $b['pos'] ) { return (int) $a['pos'] <=> (int) $b['pos']; }
			$ca = strcasecmp( (string) ( $a['entry']['company'] ?? '' ), (string) ( $b['entry']['company'] ?? '' ) );
			if ( 0 !== $ca ) { return $ca; }
			return strcasecmp( (string) ( $a['guest']['name'] ?? '' ), (string) ( $b['guest']['name'] ?? '' ) );
		}
	);

	$prev_ei = null;
	foreach ( $flat as $item ) {
		$entry = $item['entry'];
		$guest = $item['guest'];
		$first = ( $item['ei'] !== $prev_ei );
		$prev_ei = $item['ei'];

		$empty_menu = ( '' === trim( (string) ( $guest['starter_raw'] ?? '' ) ) )
			&& ( '' === trim( (string) ( $guest['main_raw'] ?? '' ) ) )
			&& ( '' === trim( (string) ( $guest['dessert_raw'] ?? '' ) ) );
		$style = 0;
		if ( ! $plain && $empty_menu ) {
			$style = 8;
		} elseif ( ! $plain && cffcr_is_complimentary( $entry['company'] ?? '' ) ) {
			$style = 5;
		} elseif ( $entry['flagged'] ) {
			$style = 2;
		}
		if ( cffcr_is_kids_menu( $guest ) ) {
			$style = 8;
		} elseif ( cffcr_has_no_meal( $guest ) ) {
			$style = 7;
		} elseif ( cffcr_is_alternative_main( $guest ) ) {
			$style = 5;
		}
		$cells = array(
			cffcr_cell( (int) $item['table'] > 0 ? 'Table ' . (int) $item['table'] : '', false, $style ),
			cffcr_cell( $guest['name'], false, $style ),
			cffcr_cell( $entry['company'], false, $style ),
			cffcr_cell( $guest['starter_raw'], false, $style ),
			cffcr_cell( $guest['main_raw'], false, $style ),
			cffcr_cell( $guest['dessert_raw'], false, $style ),
			cffcr_cell( $entry['flagged'] ? 'Yes' : 'No', false, $entry['flagged'] ? 2 : $style ),
			cffcr_cell( $entry['note'], false, $entry['flagged'] ? 2 : $style ),
			cffcr_cell( $first ? $entry['preorder_drinks'] : '', false, $style ),
		);

		$rows[] = $cells;
	}

	return $rows;
}

function cffcr_guest_columns(): array {
	return array(
		array( 'header' => 'Table', 'width' => 12 ),
		array( 'header' => 'Guest Name', 'width' => 28 ),
		array( 'header' => 'Company', 'width' => 32 ),
		array( 'header' => 'Starter', 'width' => 46 ),
		array( 'header' => 'Main', 'width' => 58 ),
		array( 'header' => 'Dessert', 'width' => 44 ),
		array( 'header' => 'Dietary Follow-up', 'width' => 20 ),
		array( 'header' => 'Dietary Notes', 'width' => 80 ),
		array( 'header' => 'Pre-Order Table Drinks', 'width' => 22 ),
	);
}

function cffcr_tally( array $guests, string $course, array $definitions ): array {
	$counts = array();

	foreach ( $guests as $guest ) {
		$key            = $guest[ strtolower( $course ) ]['kind'];
		$counts[ $key ] = ( $counts[ $key ] ?? 0 ) + 1;
	}

	$rows = array();
	foreach ( $definitions as $definition ) {
		$rows[] = array(
			'kind'  => $definition['kind'],
			'label' => $definition['label'],
			'count' => $counts[ $definition['kind'] ] ?? 0,
			'muted' => ! empty( $definition['muted'] ),
		);
		unset( $counts[ $definition['kind'] ] );
	}

	ksort( $counts );
	foreach ( $counts as $kind => $count ) {
		$rows[] = array(
			'kind'  => $kind,
			'label' => 'Other (' . $kind . ')',
			'count' => $count,
			'muted' => false,
		);
	}

	return $rows;
}

/* -------------------------------------------------------------------------
 * Context
 * ---------------------------------------------------------------------- */

function cffcr_context( array $entries, array $model ): array {
	$included = $model['included'];
	$excluded = $model['excluded'];

	$all_guests = array();
	foreach ( $included as $entry ) {
		foreach ( $entry['guests'] as $guest ) {
			$all_guests[] = $guest;
		}
	}

	$flagged = array_values(
		array_filter(
			$included,
			static fn( $entry ) => ! empty( $entry['flagged'] )
		)
	);

	$paid = count(
		array_filter(
			$included,
			static fn( $entry ) => ! empty( $entry['paid'] )
		)
	);


	$complimentary_count   = 0;
	$complimentary_tickets = 0;
	$comp_entries = array_merge( $included, $ctx['ticket_only'] ?? array() );
	foreach ( $comp_entries as $entry ) {
		if ( cffcr_is_complimentary( $entry['company'] ?? '' ) ) {
			$complimentary_count++;
		}
	}
	/* Complimentary ticket quantity is sourced from the Gravity Forms ticket orders (the tickets report), which is authoritative. */
	$complimentary_tickets = 0;
	$gf_entries = cfftr_fetch_entries( cfftr_form_id() );
	if ( ! is_wp_error( $gf_entries ) && ! empty( $gf_entries ) ) {
		foreach ( $gf_entries as $ge ) {
			if ( 'Complimentary' === cfftr_payment_status( $ge ) ) {
				$complimentary_tickets += (int) cfftr_ticket_quantity( $ge );
			}
		}
	}

	$unnamed = count(
		array_filter(
			$all_guests,
			static fn( $guest ) => empty( $guest['named'] )
		)
	);

	$starter_defs = array(
		array( 'kind' => 'butternut', 'label' => 'Butternut squash soup with chilli oil', 'muted' => false ),
		array( 'kind' => 'sweet', 'label' => 'Sweet potato, coconut & chilli soup (VE)', 'muted' => false ),
		array( 'kind' => 'none', 'label' => 'No starter', 'muted' => true ),
	);
	$main_defs    = array(
		array( 'kind' => 'chicken', 'label' => 'Pan seared chicken breast, dauphinoise', 'muted' => false ),
		array( 'kind' => 'vegan', 'label' => 'Mediterranean vegetable tart tatin (VE)', 'muted' => false ),
		array( 'kind' => 'none', 'label' => 'No main', 'muted' => true ),
	);
	$dessert_defs = array(
		array( 'kind' => 'posset', 'label' => 'Lemon posset, raspberries, shortbread', 'muted' => false ),
		array( 'kind' => 'none', 'label' => 'No dessert', 'muted' => true ),
	);

	$served         = count( array_filter( $all_guests, static fn( $g ) => ! in_array( $g['starter']['kind'], array( 'none', 'unknown' ), true ) ) );
	$mains_served   = count( array_filter( $all_guests, static fn( $g ) => ! in_array( $g['main']['kind'], array( 'none', 'unknown' ), true ) ) );
	$desserts_served = count( array_filter( $all_guests, static fn( $g ) => ! in_array( $g['dessert']['kind'], array( 'none', 'unknown' ), true ) ) );

	$venue = '';
	$event = '';
	foreach ( $included as $entry ) {
		if ( '' !== $entry['venue'] ) {
			$venue = $entry['venue'];
			break;
		}
	}
	foreach ( $included as $entry ) {
		if ( '' !== $entry['event_date'] ) {
			$event = $entry['event_date'];
			break;
		}
	}

	$form_name = '';
	if ( ! empty( $entries[0]['form_name'] ) ) {
		$form_name = (string) $entries[0]['form_name'];
	}

	return array(
		'form_id'         => cffcr_form_id(),
		'form_name'       => '' !== $form_name ? $form_name : 'Form ' . cffcr_form_id(),
		'total_entries'   => count( $entries ),
		'included'        => $included,
		'excluded'        => $excluded,
		'all_guests'      => $all_guests,
		'guest_count'     => count( $all_guests ),
		'flagged'         => $flagged,
		'paid_count'      => $paid,
		'complimentary_count'   => $complimentary_count,
		'complimentary_tickets' => $complimentary_tickets,
		'unnamed'         => $unnamed,
		'served'          => $served,
		'mains_served'    => $mains_served,
		'desserts_served' => $desserts_served,
		'covers'          => $served + $mains_served + $desserts_served,
		'venue'           => $venue,
		'event_date'      => $event,
		'starter_rows'    => cffcr_tally( $all_guests, 'Starter', $starter_defs ),
		'main_rows'       => cffcr_tally( $all_guests, 'Main', $main_defs ),
		'dessert_rows'    => cffcr_tally( $all_guests, 'Dessert', $dessert_defs ),
		'stamp'           => wp_date( 'd M Y' ),
		'retrieved_at'    => wp_date( 'd M Y H:i' ),
	);
}

/* -------------------------------------------------------------------------
 * HTML report
 * ---------------------------------------------------------------------- */

function cffcr_html( array $ctx, array $changed ): string {
	$e      = static fn( $value ) => esc_html( (string) $value );
	$out    = array();
	$add    = static function ( $line ) use ( &$out ) {
		$out[] = $line;
	};
	$stamp  = $ctx['stamp'];
	$guests = $ctx['guest_count'];
	$count  = count( $ctx['included'] ) + count( $ctx['ticket_only'] ?? array() );

	/* Flat guest view: one row per guest, ordered by table number. */
	$all_entries = $ctx['all_guest_entries'] ?? array_merge( $ctx['included'], $ctx['ticket_only'] ?? array() );
	$table_map   = function_exists( 'cffcr_guest_table_map' ) ? cffcr_guest_table_map( $all_entries ) : array();
	$flat_rows   = array();
	foreach ( $all_entries as $ei => $entry ) {
		foreach ( $entry['guests'] as $guest ) {
			$key  = strtolower( trim( (string) ( $guest['name'] ?? '' ) ) );
			$seat = $table_map[ $key ] ?? array( 'table' => 0, 'pos' => 0 );
			$flat_rows[] = array(
				'entry' => $entry,
				'guest' => $guest,
				'table' => (int) $seat['table'],
				'pos'   => (int) $seat['pos'],
				'ei'    => $ei,
			);
		}
	}
	usort(
		$flat_rows,
		static function ( $a, $b ) {
			$ta = (int) $a['table'];
			$tb = (int) $b['table'];
			if ( 0 === $ta ) { $ta = 999; }
			if ( 0 === $tb ) { $tb = 999; }
			if ( $ta !== $tb ) { return $ta <=> $tb; }
			if ( $ta < 999 && (int) $a['pos'] !== (int) $b['pos'] ) { return (int) $a['pos'] <=> (int) $b['pos']; }
			$ca = strcasecmp( (string) ( $a['entry']['company'] ?? '' ), (string) ( $b['entry']['company'] ?? '' ) );
			if ( 0 !== $ca ) { return $ca; }
			return strcasecmp( (string) ( $a['guest']['name'] ?? '' ), (string) ( $b['guest']['name'] ?? '' ) );
		}
	);
	$prev_ei = null;

	/* hero */
	$add( '  <header class="hero">' );
	$add( '    <p class="eyebrow">Form ' . (int) $ctx['form_id'] . ' &middot; Entry report</p>' );
	$add( '    <h1>' . $e( $ctx['form_name'] ) . '</h1>' );

	$sub = 'Catering summary';
	if ( $ctx['venue'] && $ctx['event_date'] ) {
		$sub = 'Catering summary for the Awards Ceremony at ' . $ctx['venue'] . ', ' . $ctx['event_date'];
	} elseif ( $ctx['venue'] ) {
		$sub = 'Catering summary for the Awards Ceremony at ' . $ctx['venue'];
	}
	$add( '    <p class="sub">' . $e( $sub ) . '. One row per guest, generated from Calculated Fields Form submissions on ' . $e( $stamp ) . '.</p>' );
	$add( '    <div class="chiprow">' );
	$add( '      <span class="chip"><span class="dot"></span> Reporting date <b>' . $e( $stamp ) . '</b></span>' );
	$add( '      <span class="chip"><b>' . $count . '</b> entries included</span>' );
	if ( $ctx['excluded'] ) {
		$add( '      <span class="chip"><b>' . count( $ctx['excluded'] ) . '</b> excluded</span>' );
	}
	if ( $ctx['venue'] ) {
		$add( '      <span class="chip">Venue <b>' . $e( $ctx['venue'] ) . '</b></span>' );
	}
	$add( '    </div>' );
	$add( '  </header>' );
	$add( '' );

	/* kpis */
	$add( '  <div class="kpis">' );
	$add( '    <div class="kpi">' );
	$add( '      <p class="label">Confirmed guests</p>' );
	$add( '      <div class="value">' . $guests . '</div>' );
	$add( '      <p class="note">Across ' . $count . ' company bookings</p>' );
	$add( '    </div>' );
	$add( '    <div class="kpi">' );
	$add( '      <p class="label">Covers to cater</p>' );
	$add( '      <div class="value">' . $ctx['covers'] . '</div>' );
	$add( '      <p class="note">' . $ctx['served'] . ' starters &middot; ' . $ctx['mains_served'] . ' mains &middot; ' . $ctx['desserts_served'] . ' desserts</p>' );
	$add( '    </div>' );

	$flag_count = count( $ctx['flagged'] );
	$add( '    <div class="kpi' . ( $flag_count > 0 ? ' warn' : ' ok' ) . '">' );
	$add( '      <p class="label">Dietary follow-ups</p>' );
	$add( '      <div class="value">' . $flag_count . '</div>' );

	if ( $flag_count > 0 ) {
		$tags = array();
		foreach ( $ctx['flagged'] as $entry ) {
			$key          = strtolower( $entry['tag'] );
			$tags[ $key ] = ( $tags[ $key ] ?? 0 ) + 1;
		}
		$bits = array();
		foreach ( $tags as $tag => $n ) {
			$bits[] = $n . ' ' . $tag;
		}
		$flag_note = implode( ' &middot; ', $bits );
	} else {
		$flag_note = 'None flagged on the form';
	}
	$add( '      <p class="note">' . $flag_note . '</p>' );
	$add( '    </div>' );

	$add( '  </div>' );
	$add( '' );

	/* tallies */
	$add( '  <section>' );
	$add( '    <h2>Menu totals <span>&mdash; ' . $guests . ' guests</span></h2>' );
	$add( '    <div class="tallies">' );

	foreach ( array(
		array( 'title' => 'Starters', 'rows' => $ctx['starter_rows'] ),
		array( 'title' => 'Mains', 'rows' => $ctx['main_rows'] ),
		array( 'title' => 'Desserts', 'rows' => $ctx['dessert_rows'] ),
	) as $panel ) {
		$add( '      <div class="panel">' );
		$add( '        <h3>' . $panel['title'] . ' <em>' . $guests . '</em></h3>' );

		foreach ( $panel['rows'] as $row ) {
			if ( 0 === $row['count'] && 'none' === $row['kind'] && $row['muted'] ) {
				continue;
			}
			$pct = $guests > 0 ? round( ( $row['count'] / $guests ) * 100, 1 ) : 0;
			$cls = $row['muted'] ? 'fill muted' : 'fill';

			$add( '        <div class="bar-row">' );
			$add( '          <div class="bar-top"><span>' . $e( $row['label'] ) . '</span><span class="n"><b>' . $row['count'] . '</b> / ' . $guests . '</span></div>' );
			$add( '          <div class="track"><div class="' . $cls . '" style="width:' . $pct . '%"></div></div>' );
			$add( '        </div>' );
		}

		$add( '      </div>' );
	}

	$add( '    </div>' );
	$add( '  </section>' );
	$add( '' );

	/* dietary */
	$add( '  <section>' );
	$add( '    <h2>Dietary follow-ups <span>&mdash; action required</span></h2>' );
	$add( '    <div class="alerts">' );

	if ( 0 === $flag_count ) {
		$add( '      <div class="alert" style="border-left-color: var(--green);">' );
		$add( '        <span class="tag" style="background: var(--green-bg); color: var(--green);">Clear</span>' );
		$add( '        <div><div class="who">No dietary issues flagged</div><p>Every submitter answered &ldquo;No&rdquo; to the special requirements question.</p></div>' );
		$add( '        <span class="ref">&mdash;</span>' );
		$add( '      </div>' );
	} else {
		foreach ( $ctx['flagged'] as $entry ) {
			$sev = 'critical' === $entry['severity'] ? ' critical' : '';
			$add( '      <div class="alert' . $sev . '">' );
			$add( '        <span class="tag">' . $e( $entry['tag'] ) . '</span>' );
			$add( '        <div>' );
			$add( '          <div class="who">' . $e( $entry['company'] ) . ' <small>&middot; ' . $e( $entry['email'] ) . '</small></div>' );

			if ( '' !== $entry['note'] ) {
				$add( '          <p>' . $e( $entry['note'] ) . '</p>' );
			} else {
				$add( '          <p>Dietary requirement flagged, no detail supplied.</p>' );
			}

			$add( '        </div>' );
			$add( '        <span class="ref">Entry ' . (int) $entry['id'] . '</span>' );
			$add( '      </div>' );
		}
	}

	$add( '    </div>' );
	$add( '  </section>' );
	$add( '' );

	/* entries */
	$add( '  <section>' );
	$add( '    <h2>Entries <span>&mdash; ' . $count . ' bookings, ' . $guests . ' guests</span></h2>' );
	$add( '' );
	$add( '    <div class="toolbar">' );
	$add( '      <div class="switch" role="group" aria-label="Entry view">' );
	$add( '        <button type="button" id="tab-booking" aria-pressed="true" aria-controls="view-booking">By booking</button>' );
	$add( '        <button type="button" id="tab-flat" aria-pressed="false" aria-controls="view-flat">All guests</button>' );
	$add( '        <button type="button" id="tab-tables" aria-pressed="false" aria-controls="view-tables">Table plan</button>' );
	$add( '      </div>' );
	$add( '      <span class="hint">One row per guest &middot; ' . $guests . ' covers</span>' );
	$add( '    </div>' );
	$add( '' );
	$add( '    <div class="entries view" id="view-booking">' );

	foreach ( array_merge( $ctx['included'], $ctx['ticket_only'] ?? array() ) as $entry ) {
		$pill = '';
		if ( $entry['flagged'] ) {
			$pill_cls = 'critical' === $entry['severity'] ? 'pill flag critical' : 'pill flag';
			$pill     = '          <span class="' . $pill_cls . '">' . $e( $entry['tag'] ) . '</span>';
		}

		$submitted = $entry['submitted'] ? wp_date( 'd M Y H:i', $entry['submitted'] ) : '';
		$n_guests  = count( $entry['guests'] );

		$add( '      <article class="entry">' );
		$add( '        <div class="entry-head">' );
		$add( '          <div>' );
		$add( '            <div class="name">' . $e( $entry['company'] ) . '</div>' );
		if ( '' !== $entry['email'] ) {
			$add( '            <div class="mail">' . $e( $entry['email'] ) . '</div>' );
		}
		$add( '          </div>' );
		$add( '          <div class="spacer"></div>' );
		$add( '          <span class="pill">' . $n_guests . ' guest' . ( 1 === $n_guests ? '' : 's' ) . '</span>' );
		if ( '' !== $submitted ) {
			$add( '          <span class="pill">' . $e( $submitted ) . '</span>' );
		}
		if ( '' !== $pill ) {
			$add( $pill );
		}
		$add( '        </div>' );
		$add( '        <table>' );
		$add( '          <thead><tr><th>Guest</th><th>Starter</th><th>Main</th><th>Dessert</th></tr></thead>' );
		$add( '          <tbody>' );

		foreach ( $entry['guests'] as $guest ) {
			$empty_menu = ( '' === trim( (string) ( $guest['starter_raw'] ?? '' ) ) )
				&& ( '' === trim( (string) ( $guest['main_raw'] ?? '' ) ) )
				&& ( '' === trim( (string) ( $guest['dessert_raw'] ?? '' ) ) );
			$row_style = '';
			if ( ! empty( $entry['ticket_only'] ) || $empty_menu ) {
				$row_style = ' style="background:#c6efce;"';
			} elseif ( cffcr_is_complimentary( $entry['company'] ?? '' ) ) {
				$row_style = ' style="background:#fecaca;"';
			}
			$add( '            <tr' . $row_style . '>' );

			$guest_name = $e( $guest['name'] );
			if ( empty( $guest['named'] ) ) {
				$guest_name = '<span class="none">' . $guest_name . '</span>';
			}
			$add( '              <td class="guest">' . $guest_name . '</td>' );

			foreach ( array( 'starter', 'main', 'dessert' ) as $course ) {
				$item = $guest[ $course ];

				if ( 'none' === $item['kind'] ) {
					$add( '              <td class="menu"><span class="none">' . $e( $item['label'] ) . '</span></td>' );
				} elseif ( 'unknown' === $item['kind'] ) {
					$add( '              <td class="menu"><span class="none">Not submitted</span></td>' );
				} else {
					$ve  = $item['ve'] ? ' <span class="ve">VE</span>' : '';
					$add( '              <td class="menu">' . $e( $item['label'] ) . $ve . '</td>' );
				}
			}

			$add( '            </tr>' );
		}

		$add( '          </tbody>' );
		$add( '        </table>' );

		$gf_status = $e( cffcr_paid_value( $entry ) );
		$gf_amount = $e( cffcr_gf_payment_amount( $entry ) );
		$gf_qty    = $e( cffcr_gf_ticket_quantity( $entry ) );
		$gf_query  = $e( cffcr_order_query( $entry ) );
		$add( '        <div style="margin-top:8px;padding:8px 12px;background:#fef2f2;border:1px solid #fecaca;border-radius:6px;font-size:13px;line-height:1.6;">' );
		$add( '          <span style="color:#7f1d1d;font-weight:600;">Payment Status:</span> ' . $gf_status );
		$add( '          &nbsp;&middot;&nbsp; <span style="color:#7f1d1d;font-weight:600;">Payment Amount:</span> ' . ( '' !== $gf_amount ? '£' . $gf_amount : '&mdash;' ) );
		$add( '          &nbsp;&middot;&nbsp; <span style="color:#7f1d1d;font-weight:600;">Ticket Quantity:</span> ' . ( '' !== $gf_qty ? $gf_qty : '&mdash;' ) );
		$add( '          &nbsp;&middot;&nbsp; <span style="color:#7f1d1d;font-weight:600;">Order Ticket Query:</span> ' . ( '' !== $gf_query ? $gf_query : '&mdash;' ) );
		$add( '        </div>' );

		if ( $entry['flagged'] ) {
			$note_cls  = 'critical' === $entry['severity'] ? 'entry-note critical' : 'entry-note';
			$note_text = '' !== $entry['note'] ? $e( $entry['note'] ) : 'Dietary requirement flagged.';
			$add( '        <div class="' . $note_cls . '"><b>' . $e( $entry['tag'] ) . ':</b> ' . $note_text . '</div>' );
		}

		$add( '      </article>' );
		$add( '' );
	}

	if ( ! empty( $ctx['unmatched_tickets'] ) ) {
		$add( '      <h3 style="margin:16px 0 8px;font-size:15px;">Bookings without a menu selection yet</h3>' );
		foreach ( $ctx['unmatched_tickets'] as $t ) {
			$add( '      <article class="entry">' );
			$add( '        <div class="entry-head">' );
			$add( '          <div>' );
			$add( '            <div class="name">' . $e( $t['company'] ) . '</div>' );
			$email = $t['email'];
			if ( '' !== $email ) {
				$add( '            <div class="mail">' . $e( $email ) . '</div>' );
			}
			$add( '          </div>' );
			$add( '          <div class="spacer"></div>' );
			$qty = (int) $t['quantity'];
			$add( '          <span class="pill">' . $qty . ' ticket' . ( 1 === $qty ? '' : 's' ) . '</span>' );
			$status = $t['status'];
			$add( '          <span class="pill' . ( 'Paid' === $status ? '' : ' flag' ) . '">' . $e( $status ) . '</span>' );
			$add( '        </div>' );
			$add( '        <p class="note" style="padding:8px 12px;">No food menu submitted yet</p>' );
			$add( '      </article>' );
			$add( '' );
		}
	}

	if ( ! empty( $ctx['unmatched_catering'] ) ) {
		$add( '      <h3 style="margin:16px 0 8px;font-size:15px;">Bookings with a menu but no ticket order</h3>' );
		$add( '      <table>' );
		$add( '        <thead><tr><th>Company</th><th>Guests</th><th>Payment Status</th></tr></thead>' );
		$add( '        <tbody>' );
		foreach ( $ctx['unmatched_catering'] as $entry ) {
			$add( '          <tr><td>' . $e( $entry['company'] ) . '</td><td>' . count( $entry['guests'] ) . '</td><td>' . $e( cffcr_paid_value( $entry ) ) . '</td></tr>' );
		}
		$add( '        </tbody>' );
		$add( '      </table>' );
	}

	$add( '    </div>' );
	$add( '' );
	$add( '    <div class="view" id="view-flat" hidden>' );
	$add( '      <div class="table-scroll">' );
	$add( '        <table class="flat">' );
	$add( '          <thead>' );
	$add( '            <tr><th>Table</th><th>Entry</th><th>Company</th><th>Guest</th><th>Starter</th><th>Main</th><th>Dessert</th><th>Dietary</th><th>Pre-Order Table Drinks</th><th style="background:#fecaca;color:#7f1d1d;">Payment Status</th><th style="background:#fecaca;color:#7f1d1d;">Payment Amount</th><th style="background:#fecaca;color:#7f1d1d;">Ticket Quantity</th><th style="background:#fecaca;color:#7f1d1d;">Order Ticket Query</th><th style="background:#fecaca;color:#7f1d1d;">Submission Date</th></tr>' );
	$add( '          </thead>' );
	$add( '          <tbody>' );

	foreach ( $flat_rows as $flat ) {
		$entry = $flat['entry'];
		$guest = $flat['guest'];
		$first = ( $flat['ei'] !== $prev_ei );
		$prev_ei = $flat['ei'];

		$empty_menu = ( '' === trim( (string) ( $guest['starter_raw'] ?? '' ) ) )
				&& ( '' === trim( (string) ( $guest['main_raw'] ?? '' ) ) )
				&& ( '' === trim( (string) ( $guest['dessert_raw'] ?? '' ) ) );
			$row_style = '';
			if ( ! empty( $entry['ticket_only'] ) || $empty_menu ) {
				$row_style = ' style="background:#c6efce;"';
			} elseif ( cffcr_is_complimentary( $entry['company'] ?? '' ) ) {
				$row_style = ' style="background:#fecaca;"';
			}
			$add( '            <tr' . $row_style . '>' );
			$add( '              <td class="id">' . ( (int) $flat['table'] > 0 ? 'Table ' . (int) $flat['table'] : '&mdash;' ) . '</td>' );
			$add( '              <td class="id">' . (int) $entry['id'] . '</td>' );
			$add( '              <td class="co">' . $e( $entry['company'] ) . '</td>' );

			$guest_name = $e( $guest['name'] );
			if ( empty( $guest['named'] ) ) {
				$guest_name = '<span class="none">' . $guest_name . '</span>';
			}
			$add( '              <td>' . $guest_name . '</td>' );

			foreach ( array( 'starter', 'main', 'dessert' ) as $course ) {
				$item = $guest[ $course ];

				if ( 'none' === $item['kind'] ) {
					$add( '              <td class="wrap"><span class="none">' . $e( $item['label'] ) . '</span></td>' );
				} elseif ( 'unknown' === $item['kind'] ) {
					$add( '              <td class="wrap"><span class="none">Not submitted</span></td>' );
				} else {
					$ve = $item['ve'] ? ' <span class="ve">VE</span>' : '';
					$add( '              <td class="wrap">' . $e( $item['label'] ) . $ve . '</td>' );
				}
			}

			if ( $entry['flagged'] ) {
				$pill_cls = 'critical' === $entry['severity'] ? 'pill flag critical' : 'pill flag';
				$add( '              <td><span class="' . $pill_cls . '">' . $e( $entry['tag'] ) . '</span></td>' );
			} else {
				$add( '              <td>&mdash;</td>' );
			}

			$preorder = ( $first && '' !== $entry['preorder_drinks'] ) ? $e( $entry['preorder_drinks'] ) : '&mdash;';
			$add( '              <td>' . $preorder . '</td>' );
			$add( '              <td style="background:#fecaca;">' . $e( cffcr_paid_value( $entry ) ) . '</td>' );
			$add( '              <td style="background:#fecaca;">' . $e( cffcr_gf_payment_amount( $entry ) ) . '</td>' );
			$add( '              <td style="background:#fecaca;">' . $e( cffcr_gf_ticket_quantity( $entry ) ) . '</td>' );
			$add( '              <td style="background:#fecaca;">' . $e( cffcr_order_query( $entry ) ) . '</td>' );
			$sd_bg = ( 'gf' === cffcr_submission_date_source( $entry ) ) ? '#fecaca' : '#93c5fd';
			$add( '              <td style="background:' . $sd_bg . ';">' . $e( cffcr_submission_date( $entry ) ) . '</td>' );

			$add( '            </tr>' );
		}

	$add( '          </tbody>' );
	$add( '        </table>' );
	$add( '      </div>' );
	$add( '    </div>' );
	$add( '  </section>' );
	$add( '' );

	/* table plan */
	$add( '    <div class="view" id="view-tables" hidden>' );
	$add( '    <h2>Table plan <span>&mdash; tables of 10</span></h2>' );
	$add( '    <div class="table-scroll">' );
	$flat_guests = array();
	foreach ( array_merge( $ctx['included'], $ctx['ticket_only'] ?? array() ) as $entry ) {
		foreach ( $entry['guests'] as $g ) {
			$flat_guests[] = array( 'name' => cffcr_title_case( $g['name'] ), 'company' => cffcr_title_case( $entry['company'] ), 'type' => cffcr_business_type( $entry['company'] ) );
		}
	}
	$tables = array();
	$current = array();
	$current_companies = array();
	$current_types = array();
	$current_count = 0;
	foreach ( $flat_guests as $g ) {
		$gcompany = (string) $g['company'];
		$gtype = (string) ( $g['type'] ?? '' );
		if ( count( $current ) > 0 && count( $current ) + 1 > 10 ) {
			$tables[] = $current;
			$current = array();
			$current_companies = array();
			$current_types = array();
			$current_count = 0;
		}
		if ( count( $current ) > 0 && '' !== $gtype ) {
			$same_type_diff_company = false;
			foreach ( $current as $cg ) {
				if ( (string) $cg['company'] === $gcompany ) {
					continue;
				}
				$cgt = (string) ( $cg['type'] ?? '' );
				$conflict = ( $cgt === $gtype );
				if ( ! $conflict ) {
					foreach ( array( 'menswear', 'venue', 'hotel', 'content', 'photograph' ) as $kw ) {
						if ( false !== stripos( $cgt, $kw ) && false !== stripos( $gtype, $kw ) ) {
							$conflict = true;
							break;
						}
					}
				}
				if ( $conflict ) {
					$same_type_diff_company = true;
					break;
				}
			}
			if ( $same_type_diff_company ) {
				$tables[] = $current;
				$current = array();
				$current_companies = array();
				$current_types = array();
				$current_count = 0;
			}
		}
		if ( count( $current ) > 0 && ! in_array( $gcompany, $current_companies, true ) && count( $current ) >= 7 ) {
			$tables[] = $current;
			$current = array();
			$current_companies = array();
			$current_types = array();
			$current_count = 0;
		}
		$current[] = $g;
		if ( ! in_array( $gcompany, $current_companies, true ) ) {
			$current_companies[] = $gcompany;
		}
		if ( '' !== $gtype && ! in_array( $gtype, $current_types, true ) ) {
			$current_types[] = $gtype;
		}
		$current_count++;
	}
	if ( ! empty( $current ) ) {
		$tables[] = $current;
	}
	$ti = 1;
	foreach ( cffcr_table_plan_tables( $ctx['all_guest_entries'] ?? array_merge( $ctx['included'], $ctx['ticket_only'] ?? array() ) ) as $table ) {
		$display = array_values( array_filter( $table, static function ( $g ) { return ! cffcr_is_hidden_guest( (string) ( $g['name'] ?? '' ) ); } ) );
		if ( 23 === $ti || 24 === $ti ) { $ti++; continue; }
		$max_size = 10;
		$is_costello = false;
		foreach ( $table as $gg ) {
			if ( stripos( (string) ( $gg['company'] ?? '' ), 'costello' ) !== false ) {
				$is_costello = true;
			}
		}
		if ( $is_costello ) {
			$max_size = 12;
		}
		if ( 1 === $ti ) {
			$max_size = 9;
			$display = array_slice( $display, 0, 9 );
		}
		if ( 2 === $ti ) {
			$max_size = 9;
			$display = array_slice( $display, 0, 9 );
		}
		if ( 5 === $ti ) {
			$max_size = 12;
		}
		if ( 6 === $ti ) {
			$max_size = 11;
			$display = array_slice( $display, 0, 11 );
		}
		if ( 12 === $ti ) {
			$max_size = 10;
			$display = array_slice( $display, 0, 10 );
		}
		if ( 22 === $ti ) {
			$max_size = 12;
		}
		while ( count( $display ) < $max_size ) {
			$pad_label = ( 21 === $ti ) ? 'Slater Menswear' : 'TBC';
			$display[] = array( 'name' => $pad_label, 'company' => $pad_label );
		}
		$add( '    <div class="entry" style="margin-bottom:16px;">' );
		$add( '      <div class="entry-head"><div><div class="name">Table ' . $ti . '</div></div><div class="spacer"></div><span class="pill">' . count( $table ) . ' guests</span></div>' );
		$add( '      <table><thead><tr><th>Guest</th><th>Company</th></tr></thead><tbody>' );
		foreach ( $display as $g ) {
			$add( '        <tr><td>' . $e( cffcr_title_case( $g['name'] ) ) . '</td><td>' . $e( cffcr_title_case( $g['company'] ) ) . '</td></tr>' );
		}
		$add( '      </tbody></table>' );
		$add( '    </div>' );
		$ti++;
	}
	$add( '    </div>' );
	$add( '' );
	/* footer */
	$add( '  <footer>' );
	$add( '    <strong>Source &amp; caveats</strong>' );
	$add( '    <ul>' );
	$add( '      <li>Source: Calculated Fields Form, form ' . (int) $ctx['form_id'] . ' &mdash; ' . (int) $ctx['total_entries'] . ' entries retrieved at ' . $e( $ctx['retrieved_at'] ) . '.</li>' );

	if ( $ctx['excluded'] ) {
		$list = array();
		foreach ( $ctx['excluded'] as $item ) {
			$list[] = $item['id'] . ' (' . $item['company'] . ')';
		}
		$add( '      <li>Excluded entries: ' . $e( implode( ', ', $list ) ) . '. These still exist in WordPress; remove them in the forms admin if they are no longer wanted.</li>' );
	}

	if ( $ctx['unnamed'] > 0 ) {
		$add( '      <li>' . (int) $ctx['unnamed'] . ' guest slot(s) have no name on the form (ticket quantity exceeded the named guest fields). Confirm with the booker before finalising place cards.</li>' );
	}

	$possible = $guests * 3;
	if ( $ctx['covers'] !== $possible ) {
		$add( '      <li>' . ( $possible - $ctx['covers'] ) . ' of ' . $possible . ' possible courses were declined or not submitted, so ' . $ctx['covers'] . ' covers are shown rather than ' . $possible . '.</li>' );
	}

	$add( '      <li>Generated by the Event Reports plugin. Use <em>Refresh now</em> in WordPress admin to update these figures.</li>' );
	$add( '    </ul>' );
	$add( '  </footer>' );

	$body = implode( "\r\n", $out );

	$template_path = __DIR__ . '/report-template.html';
	if ( ! is_readable( $template_path ) ) {
		throw new Exception( 'Report template missing from the plugin folder.' );
	}

	$template = (string) file_get_contents( $template_path );
	$html     = str_replace( array( '{{TITLE}}', '{{SECTION}}', '{{BODY}}' ), array( esc_html( $ctx['form_name'] ), 'Catering Report', $body ), $template );

	return $html;
}

/* -------------------------------------------------------------------------
 * Generation
 * ---------------------------------------------------------------------- */

/**
 * @return array|WP_Error Summary of the refresh.
 */
function cffcr_generate( string $archive_year = '2026' ) {
	$form_id = cffcr_form_id();
	$entries = cffcr_fetch_entries( $form_id );

	if ( is_wp_error( $entries ) ) {
		return $entries;
	}

	if ( empty( $entries ) ) {
		return new WP_Error( 'cffcr_no_entries', 'No entries were returned for form ' . $form_id . '.' );
	}

	$model    = cffcr_model( $entries );
	$included = $model['included'];
	$GLOBALS['cffcr_current_included'] = $included;

	/* Sort by company name (alphabetical) first, then Submission Date newest first. */
	usort(
		$included,
		static function ( $a, $b ) {
			$ca = (string) ( $a['company'] ?? '' );
			$cb = (string) ( $b['company'] ?? '' );
			$cmp = strcasecmp( $ca, $cb );
			if ( 0 !== $cmp ) {
				return $cmp;
			}
			$sa = cffcr_submission_date( $a );
			$sb = cffcr_submission_date( $b );
			$ta = ( '' !== $sa ) ? (int) strtotime( $sa ) : (int) ( $a['submitted'] ?? 0 );
			$tb = ( '' !== $sb ) ? (int) strtotime( $sb ) : (int) ( $b['submitted'] ?? 0 );
			if ( $ta !== $tb ) {
				return $tb <=> $ta;
			}
			return (int) ( $b['id'] ?? 0 ) <=> (int) ( $a['id'] ?? 0 );
		}
	);
	$model['included'] = $included;

	$ctx      = cffcr_context( $entries, $model );

	/* Tickets companies that have not yet submitted a food menu order. */
	$unmatched_tickets = array();
	$tickets_entries  = cfftr_fetch_entries( cfftr_form_id() );
	if ( ! is_wp_error( $tickets_entries ) && ! empty( $tickets_entries ) ) {
		$catering_companies = array();
		foreach ( $included as $e ) {
			$catering_companies[] = $e['company'];
		}
		$agg = array(); // normalized company key => aggregated data
		foreach ( $tickets_entries as $t ) {
			$tc = cfftr_company_name( $t );
			$tk = cffcr_normalize_company_key( $tc );
			if ( '' === $tk ) {
				continue;
			}
			// Skip refunded submissions.
			if ( cffcr_is_refunded( $tc, $t ) ) {
				continue;
			}
			/* Top Mark Suits: skip - excluded from the report. */
			if ( false !== stripos( (string) $tc, 'top mark suits' ) ) {
				continue;
			}
			$matched = false;
			$tc_base = trim( preg_replace( '/\s*\([^)]*\)\s*$/', '', $tc ) ); // strip trailing (Name)
			foreach ( $catering_companies as $cc ) {
				$cc_base = trim( preg_replace( '/\s*\([^)]*\)\s*$/', '', $cc ) );
				if ( cffcr_companies_match( $cc, $tc ) ) {
					$matched = true;
					break;
				}
				// Fallback: check if one name contains the other (ignoring spaces, parens, case).
				$ncc = strtolower( preg_replace( '/[^a-z0-9]/', '', (string) $cc ) );
				$ntc = strtolower( preg_replace( '/[^a-z0-9]/', '', (string) $tc ) );
				if ( '' !== $ncc && '' !== $ntc && ( false !== strpos( $ncc, $ntc ) || false !== strpos( $ntc, $ncc ) ) ) {
					$matched = true;
					break;
				}
				// Extra fallback: compare base names (without parenthetical contact).
				if ( '' !== $tc_base && strcasecmp( $cc_base, $tc_base ) === 0 ) {
					$matched = true;
					break;
				}
				$ncc_base = strtolower( preg_replace( '/[^a-z0-9]/', '', $cc_base ) );
				$ntc_base = strtolower( preg_replace( '/[^a-z0-9]/', '', $tc_base ) );
				if ( '' !== $ncc_base && '' !== $ntc_base && ( false !== strpos( $ncc_base, $ntc_base ) || false !== strpos( $ntc_base, $ncc_base ) ) ) {
					$matched = true;
					break;
				}
			}
			if ( $matched ) {
				continue;
			}
			// Aggregate duplicate company entries: sum quantities/amounts, keep most recent date.
			$qty = (int) cfftr_ticket_quantity( $t );
			$amt = (float) cfftr_payment_amount( $t );
			$dc  = (string) ( $t['date_created'] ?? ( $t['date'] ?? '' ) );
			$ts  = ( '' !== $dc ) ? ( is_numeric( $dc ) ? (int) $dc : (int) strtotime( $dc ) ) : 0;
			if ( ! isset( $agg[ $tk ] ) ) {
				$agg[ $tk ] = array(
					'company'      => cffcr_company_display_name( $tc ),
					'email'        => cfftr_email_address( $t ),
					'quantity'     => $qty,
					'amount'       => $amt,
					'status'       => cfftr_payment_status( $t ),
					'date_created' => $dc,
					'date_ts'      => $ts,
					'combined'     => false,
				);
			} else {
				$agg[ $tk ]['quantity'] += $qty;
				$agg[ $tk ]['amount']   += $amt;
				$agg[ $tk ]['combined'] = true;
				if ( $ts > $agg[ $tk ]['date_ts'] ) {
					$agg[ $tk ]['date_ts']      = $ts;
					$agg[ $tk ]['date_created'] = $dc;
					$agg[ $tk ]['status']       = cfftr_payment_status( $t );
					$agg[ $tk ]['email']        = cfftr_email_address( $t );
					$agg[ $tk ]['company']      = cffcr_company_display_name( $tc );
				}
		}
			}
		$unmatched_tickets = array_values( $agg );
	usort( $unmatched_tickets, static function ( $a, $b ) {
		$ca = (string) ( $a['company'] ?? '' );
		$cb = (string) ( $b['company'] ?? '' );
		$cmp = strcasecmp( $ca, $cb );
		if ( 0 !== $cmp ) {
			return $cmp;
		}
		$ta = ( '' !== ( $a['date_created'] ?? '' ) ) ? (int) strtotime( (string) $a['date_created'] ) : 0;
		$tb = ( '' !== ( $b['date_created'] ?? '' ) ) ? (int) strtotime( (string) $b['date_created'] ) : 0;
		return $tb <=> $ta;
	} );
	}
	$ctx['unmatched_tickets'] = $unmatched_tickets;

	/* Ticket-only bookings (no catering menu): create guest rows with empty menus. */
	$ticket_only_entries = array();
	foreach ( $unmatched_tickets as $t ) {
		$qty = (int) ( $t['quantity'] ?? 0 );
		if ( $qty < 1 ) {
			$qty = 1;
		}
		$contact = trim( (string) ( $t['contact_name'] ?? '' ) );
		$company = cffcr_title_case( (string) ( $t['company'] ?? '' ) );
		$email   = (string) ( $t['email'] ?? '' );
		$guests  = array();
		for ( $i = 1; $i <= $qty; $i++ ) {
			$has_name = ( 1 === $i && '' !== $contact );
			$guests[] = array(
				'no'          => $i,
				'name'        => $has_name ? cffcr_title_case( $contact ) : 'Unnamed guest ' . $i,
				'named'       => $has_name,
				'starter_raw' => '',
				'main_raw'    => '',
				'dessert_raw' => '',
				'starter'     => array( 'kind' => 'unknown', 'label' => 'Not submitted', 've' => false ),
				'main'        => array( 'kind' => 'unknown', 'label' => 'Not submitted', 've' => false ),
				'dessert'     => array( 'kind' => 'unknown', 'label' => 'Not submitted', 've' => false ),
			);
		}
		if ( false !== stripos( $company, 'S Walsh Illustrations' ) ) {
			$walsh_names = array( 1 => 'Samantha Walsh', 2 => 'Karen Walsh' );
			foreach ( $guests as &$g ) {
				if ( isset( $walsh_names[ (int) $g['no'] ] ) ) {
					$g['name']  = $walsh_names[ (int) $g['no'] ];
					$g['named'] = true;
				}
			}
			unset( $g );
			$email = 'swalshillustrations@gmail.com';
		}
		if ( false !== stripos( $company, '24 music' ) || false !== stripos( $company, '24 live' ) ) {
			$email = 'hi@24-live.co.uk';
		}
		if ( false !== stripos( $company, 'bert' ) && false !== stripos( $company, 'barrow' ) ) {
			$email = 'bertsbarrow@gmail.com';
		}
		if ( false !== stripos( $company, '24 music' ) || false !== stripos( $company, '24 live' ) || false !== stripos( $company, 'S Walsh Illustrations' ) ) {
			$guests = cffcr_apply_no_menu( $guests );
		}
		$guests = cffcr_apply_named_menu( $guests );
		$ticket_only_entries[] = array(
			'id'              => 0,
			'company'         => cffcr_company_display_name( $company ),
			'email'           => $email,
			'tickets'         => $qty,
			'paid'            => ( 'Paid' === ( $t['status'] ?? '' ) ),
			'submitted'       => ! empty( $t['date_created'] ) ? ( is_numeric( $t['date_created'] ) ? (int) $t['date_created'] : (int) strtotime( $t['date_created'] ) ) : null,
			'guests'          => $guests,
			'flagged'         => false,
			'note'            => '',
			'preorder_drinks' => '',
			'tag'             => '',
			'severity'        => 'normal',
			'venue'           => '',
			'event_date'      => '',
			'ticket_only'     => true,
		);
	}
	$ctx['ticket_only'] = $ticket_only_entries;

	/* Placeholder guests (Ben Gray, Rob O'Neill, Justin O'Neill) - to be overwritten. */
	$placeholder_entries = array();
	foreach ( array( 'Ben Gray', 'Rob O\'Neill', 'Ruby Brading', 'Justin O\'Neill' ) as $pname ) {
		$already = false;
		$check_entries = array_merge( $included, $ctx['ticket_only'] ?? array() );
		foreach ( $check_entries as $ie ) {
			if ( false === stripos( $ie['company'] ?? '', 'uk wedding event' ) ) { continue; }
			foreach ( $ie['guests'] as $ig ) {
				if ( 0 === strcasecmp( trim( (string) $ig['name'] ), trim( $pname ) ) ) { $already = true; break 2; }
			}
		}
		if ( $already ) { continue; }
		$first = explode( ' ', $pname, 2 )[0];
		$placeholder_email = 'Ben@theukweddingevent.co.uk';
		if ( 'Rob' === $first ) {
			$placeholder_email = 'rob@theukweddingevent.co.uk';
		} elseif ( 'Ruby' === $first ) {
			$placeholder_email = 'ruby@theukweddingevent.co.uk';
		} elseif ( 'Justin' === $first ) {
			$placeholder_email = 'justin@theukweddingevent.co.uk';
		}
		$guest_rows = array( array( 'no' => 1, 'name' => $pname, 'named' => true, 'starter_raw' => '', 'main_raw' => '', 'dessert_raw' => '', 'company' => 'The UK Wedding Event', 'starter' => array( 'kind' => 'unknown', 'label' => 'Not submitted', 've' => false ), 'main' => array( 'kind' => 'unknown', 'label' => 'Not submitted', 've' => false ), 'dessert' => array( 'kind' => 'unknown', 'label' => 'Not submitted', 've' => false ) ) );
		$guest_rows = cffcr_apply_named_menu( $guest_rows );
		$placeholder_entries[] = array(
			'id' => 0, 'company' => 'The UK Wedding Event', 'email' => $placeholder_email, 'tickets' => 1,
			'paid' => false, 'submitted' => null,
			'guests' => $guest_rows,
			'flagged' => false, 'note' => '', 'preorder_drinks' => '', 'tag' => '', 'severity' => 'normal', 'venue' => '', 'event_date' => '', 'ticket_only' => true,
		);
	}
	$ctx['ticket_only'] = array_merge( $ctx['ticket_only'] ?? array(), $placeholder_entries );

	/* Table-plan placeholders (auto-fetched from table plan). */
	$tp_raw = function_exists( 'cffcr_table_plan_placeholder_guests' ) ? cffcr_table_plan_placeholder_guests() : array();
	$tp_placeholders = array();
	foreach ( $tp_raw as $tpp_raw ) {
		$email = strtolower( str_replace( ' ', '', $tpp_raw['company'] ) ) . '@example.com';
		if ( 'Kulture Projects' === $tpp_raw['company'] ) { $email = 'kulturepcreative@gmail.com'; }
		if ( false !== stripos( $tpp_raw['company'], '24 music' ) || false !== stripos( $tpp_raw['company'], '24 live' ) ) { $email = 'hi@24-live.co.uk'; }
		$tp_placeholders[] = array( 'name' => $tpp_raw['name'], 'company' => $tpp_raw['company'], 'email' => $email );
	}
	$tp_placeholder_entries = array();
	foreach ( $tp_placeholders as $tpp ) {
		$already = false;
		$check = array_merge( $included, $ctx['ticket_only'] ?? array() );
		foreach ( $check as $ie ) {
			if ( 0 !== strcasecmp( trim( (string) ( $ie['company'] ?? '' ) ), trim( (string) $tpp['company'] ) ) ) { continue; }
			foreach ( $ie['guests'] as $ig ) {
				if ( 0 === strcasecmp( trim( (string) $ig['name'] ), trim( (string) $tpp['name'] ) ) ) { $already = true; break 2; }
			}
		}
		if ( $already ) { continue; }
		$guest_rows = array( array( 'no' => 1, 'name' => $tpp['name'], 'named' => true, 'starter_raw' => '', 'main_raw' => '', 'dessert_raw' => '', 'company' => $tpp['company'], 'starter' => array( 'kind' => 'unknown', 'label' => 'Not submitted', 've' => false ), 'main' => array( 'kind' => 'unknown', 'label' => 'Not submitted', 've' => false ), 'dessert' => array( 'kind' => 'unknown', 'label' => 'Not submitted', 've' => false ) ) );
		if ( false !== stripos( $tpp['company'], '24 music' ) || false !== stripos( $tpp['company'], '24 live' ) ) {
			$guest_rows = cffcr_apply_no_menu( $guest_rows );
		}
		$guest_rows = cffcr_apply_named_menu( $guest_rows );
		$tp_placeholder_entries[] = array(
			'id' => 0, 'company' => $tpp['company'], 'email' => $tpp['email'], 'tickets' => 1,
			'paid' => false, 'submitted' => null,
			'guests' => $guest_rows,
			'flagged' => false, 'note' => '', 'preorder_drinks' => '', 'tag' => '', 'severity' => 'normal', 'venue' => '', 'event_date' => '', 'ticket_only' => true,
		);
	}
	$ctx['ticket_only'] = array_merge( $ctx['ticket_only'] ?? array(), $tp_placeholder_entries );

	/* Hide Table 23 guests from every output until asked to reveal them. */
	$hide_hidden = static function ( array $entries ): array {
		foreach ( $entries as &$entry ) {
			$entry['guests'] = array_values(
				array_filter(
					$entry['guests'],
					static function ( $g ) { return ! cffcr_is_hidden_guest( (string) ( $g['name'] ?? '' ) ); }
				)
			);
		}
		unset( $entry );
		return $entries;
	};
	$included           = $hide_hidden( $included );
	$ctx['included']    = $included;
	$ctx['ticket_only'] = $hide_hidden( $ctx['ticket_only'] ?? array() );

	$ctx['guest_count'] = (int) $ctx['guest_count'] + count( $tp_placeholder_entries );
	$ctx['guest_count'] = (int) $ctx['guest_count'] + count( $placeholder_entries );
	$ticket_only_guest_count = array_reduce( $ticket_only_entries, static function ( $c, $e ) { return $c + count( $e['guests'] ); }, 0 );
	$ctx['guest_count'] = (int) $ctx['guest_count'] + $ticket_only_guest_count;

	/* Recompute complementary ticket count to include placeholders. */
	$comp_tickets = 0;
	$comp_entries = array();
	foreach ( array_merge( $ctx['included'] ?? array(), $ctx['ticket_only'] ?? array() ) as $ce ) {
		if ( cffcr_is_complimentary( $ce['company'] ?? '' ) ) {
			$comp_tickets += (int) ( $ce['tickets'] ?? 0 );
			$comp_entries[] = $ce;
		}
	}
	$ctx['complimentary_tickets'] = $comp_tickets;
	$ctx['complimentary_entries'] = $comp_entries;

	$all_guest_entries = array_merge( $included, $ctx['ticket_only'] ?? array() );
	usort( $all_guest_entries, static function ( $a, $b ) {
		$ca = (string) ( $a['company'] ?? '' );
		$cb = (string) ( $b['company'] ?? '' );
		$cmp = strcasecmp( $ca, $cb );
		if ( 0 !== $cmp ) {
			return $cmp;
		}
		$sa = cffcr_submission_date( $a );
		$sb = cffcr_submission_date( $b );
		$ta = ( '' !== $sa ) ? (int) strtotime( $sa ) : 0;
		$tb = ( '' !== $sb ) ? (int) strtotime( $sb ) : 0;
		if ( $ta !== $tb ) {
			return $tb <=> $ta;
		}
		return (int) ( $b['id'] ?? 0 ) <=> (int) ( $a['id'] ?? 0 );
	} );
	$ctx['all_guest_entries'] = $all_guest_entries;

	/* Catering entries (with a menu) that have no matching ticket order. */
	$unmatched_catering = array();
	if ( ! is_wp_error( $tickets_entries ) && ! empty( $tickets_entries ) ) {
		foreach ( $included as $e ) {
			$matched = false;
			foreach ( $tickets_entries as $t ) {
				if ( cffcr_companies_match( cfftr_company_name( $t ), $e['company'] ) ) {
					$matched = true;
					break;
				}
				// Fallback: check if one name contains the other (ignoring spaces, parens, case).
				$ncc = strtolower( preg_replace( '/[^a-z0-9]/', '', (string) $e['company'] ) );
				$ntc = strtolower( preg_replace( '/[^a-z0-9]/', '', (string) cfftr_company_name( $t ) ) );
				if ( '' !== $ncc && '' !== $ntc && ( false !== strpos( $ncc, $ntc ) || false !== strpos( $ntc, $ncc ) ) ) {
					$matched = true;
					break;
				}
			}
			if ( ! $matched ) {
				$unmatched_catering[] = $e;
			}
		}
	}
	$ctx['unmatched_catering'] = $unmatched_catering;

	/* change detection */
	$state = get_option( CFFCR_OPT_STATE, array() );
	$known = ( is_array( $state ) && isset( $state['sigs'] ) && is_array( $state['sigs'] ) ) ? $state['sigs'] : array();

	$first_run   = empty( $known );
	$current     = array();
	$new_ids     = array();
	$updated_ids = array();

	foreach ( $entries as $entry ) {
		$key            = (string) $entry['id'];
		$signature      = cffcr_signature( $entry );
		$current[ $key ] = $signature;

		if ( ! isset( $known[ $key ] ) ) {
			$new_ids[] = $key;
		} elseif ( $known[ $key ] !== $signature ) {
			$updated_ids[] = $key;
		}
	}

	$removed_ids = array_values( array_diff( array_keys( $known ), array_keys( $current ) ) );
	$changed_ids = array_merge( $new_ids, $updated_ids );

	$changed = array();
	if ( ! $first_run ) {
		foreach ( $included as $entry ) {
			if ( in_array( (string) $entry['id'], $changed_ids, true ) ) {
				$changed[] = $entry;
			}
		}
	}

	/* files */
	$files    = cffcr_files();
	$warnings = array();

	$rows = cffcr_rows( $ctx['all_guest_entries'] ?? array_merge( $included, $ctx['ticket_only'] ?? array() ) );
	try {
		cffcr_write_file( $files['csv']['path'], cffcr_csv( $rows ) );
	} catch ( Exception $e ) {
		return new WP_Error( 'cffcr_write_failed', $e->getMessage() );
	}
	try {
		cffcr_write_file( $files['tableplan-csv']['path'], cffcr_csv( cffcr_table_plan_rows( $ctx['all_guest_entries'] ?? array_merge( $included, $ctx['ticket_only'] ?? array() ) ), array_column( cffcr_table_plan_columns(), 'header' ) ) );
	} catch ( Exception $e ) {
		$warnings[] = 'Table plan CSV not written: ' . $e->getMessage();
	}
	try {
		cffcr_write_file( $files['tableplan-combined-csv']['path'], cffcr_table_plan_combined_csv( cffcr_table_plan_combined_rows( $ctx['all_guest_entries'] ?? array_merge( $included, $ctx['ticket_only'] ?? array() ) ) ) );
	} catch ( Exception $e ) {
		$warnings[] = 'Table plan combined CSV not written: ' . $e->getMessage();
	}


	$total_columns = array(
		array( 'header' => 'Course', 'width' => 13 ),
		array( 'header' => 'Option', 'width' => 56 ),
		array( 'header' => 'Guests', 'width' => 11 ),
	);

	$total_rows = array();
	foreach ( array(
		array( 'course' => 'Starter', 'rows' => $ctx['starter_rows'] ),
		array( 'course' => 'Main', 'rows' => $ctx['main_rows'] ),
		array( 'course' => 'Dessert', 'rows' => $ctx['dessert_rows'] ),
	) as $group ) {
		foreach ( $group['rows'] as $row ) {
			$total_rows[] = array(
				cffcr_cell( $group['course'] ),
				cffcr_cell( $row['label'] ),
				cffcr_cell( $row['count'], true ),
			);
		}
	}

	$total_rows[] = array();
	$total_rows[] = array(
		cffcr_cell( 'Total guests', false, 3 ),
		cffcr_cell( '' ),
		cffcr_cell( $ctx['guest_count'], true, 3 ),
	);

	$booking_columns = array(
		array( 'header' => 'Company', 'width' => 32 ),
		array( 'header' => 'Email', 'width' => 38 ),
		array( 'header' => 'Tickets', 'width' => 12 ),
		array( 'header' => 'Guests', 'width' => 46 ),
		array( 'header' => 'Dietary', 'width' => 20 ),
		array( 'header' => 'Notes', 'width' => 80 ),
		array( 'header' => 'Pre-Order Table Drinks', 'width' => 22 ),
		array( 'header' => 'Payment Status', 'width' => 20 ),
		array( 'header' => 'Payment Amount', 'width' => 18 ),
		array( 'header' => 'Ticket Quantity', 'width' => 18 ),
		array( 'header' => 'Order Ticket Query', 'width' => 75 ),
		array( 'header' => 'Submission Date', 'width' => 22 ),
	);

	/* Pre-compute total tickets and guest names per complementary company. */
	$comp_ticket_totals = array();
	$comp_guest_names = array();
	foreach ( array_merge( $included, $ctx['ticket_only'] ?? array() ) as $e ) {
		if ( cffcr_is_complimentary( $e['company'] ?? '' ) ) {
			$ck = strtolower( trim( (string) ( $e['company'] ?? '' ) ) );
			if ( ! isset( $comp_ticket_totals[ $ck ] ) ) {
				$comp_ticket_totals[ $ck ] = 0;
				$comp_guest_names[ $ck ] = array();
			}
			$comp_ticket_totals[ $ck ] += (int) ( $e['tickets'] ?? 0 );
			foreach ( (array) ( $e['guests'] ?? array() ) as $g ) {
				$comp_guest_names[ $ck ][] = (string) ( $g['name'] ?? '' );
			}
		}
	}

	$booking_rows = array();
	$seen_companies = array();
	foreach ( array_merge( $included, $ctx['ticket_only'] ?? array() ) as $entry ) {
		$comp_key = strtolower( preg_replace( '/[^a-z0-9]/', '', (string) ( $entry['company'] ?? '' ) ) );
		/* Keep one aggregated row per complementary company; list every booking for non-complementary companies. */
		if ( cffcr_is_complimentary( $entry['company'] ?? '' ) && isset( $seen_companies[ $comp_key ] ) ) {
			continue; // Skip duplicate complementary company entries.
		}
		$seen_companies[ $comp_key ] = true;
		$is_ticket_only = ! empty( $entry['ticket_only'] );
		if ( $is_ticket_only ) {
			$style = 8;
		} else {
			$style = $entry['flagged'] ? 2 : 0;
			if ( cffcr_is_complimentary( $entry['company'] ?? '' ) ) {
				$style = 5;
			}
		}

		$names = array();
		if ( ! $is_ticket_only ) {
			foreach ( $entry['guests'] as $guest ) {
				$names[] = $guest['name'];
			}
		}

		// For complementary companies, use total tickets and guests from all separate entries.
		$entry_tickets = $entry['tickets'];
		if ( cffcr_is_complimentary( $entry['company'] ?? '' ) ) {
			$ck = strtolower( trim( (string) ( $entry['company'] ?? '' ) ) );
			if ( isset( $comp_ticket_totals[ $ck ] ) ) {
				$entry_tickets = $comp_ticket_totals[ $ck ];
			}
			if ( isset( $comp_guest_names[ $ck ] ) ) {
				$names = $comp_guest_names[ $ck ];
			}
		}

		$note = $entry['note'];
		$order_query = cffcr_order_query( $entry );
		if ( $is_ticket_only ) {
			$note = 'No menu selected yet';
			$order_query = 'No Catering Order Yet';
		}

		// For complementary companies, use total tickets from all separate entries.
		$gf_qty = cffcr_gf_ticket_quantity( $entry );
		if ( cffcr_is_complimentary( $entry['company'] ?? '' ) ) {
			$ck = strtolower( trim( (string) ( $entry['company'] ?? '' ) ) );
			if ( isset( $comp_ticket_totals[ $ck ] ) ) {
				$gf_qty = (string) $comp_ticket_totals[ $ck ];
			}
		}

		$booking_rows[] = array(
			cffcr_cell( $entry['company'], false, $style ),
			cffcr_cell( $entry['email'], false, $style ),
			cffcr_cell( $entry_tickets, true, $style ),
			cffcr_cell( implode( ', ', $names ), false, $style ),
			cffcr_cell( $entry['flagged'] ? $entry['tag'] : 'No', false, $style ),
			cffcr_cell( $note, false, $style ),
			cffcr_cell( $entry['preorder_drinks'], false, $style ),
			cffcr_cell( cffcr_paid_value( $entry ), false, 9 ),
			cffcr_cell( cffcr_gf_payment_amount( $entry ), true, 10 ),
			cffcr_cell( $gf_qty, true, 9 ),
			cffcr_cell( $order_query, false, 9 ),
			cffcr_cell( cffcr_submission_date( $entry ), false, ( 'gf' === cffcr_submission_date_source( $entry ) ) ? 5 : 7 ),
		);
	}

	/* Bookings without a menu selection yet (from Gravity Forms tickets). */
	foreach ( (array) ( $ctx['unmatched_tickets'] ?? array() ) as $t ) {
		$comp_key = strtolower( preg_replace( '/[^a-z0-9]/', '', (string) ( $t['company'] ?? '' ) ) );
		if ( isset( $seen_companies[ $comp_key ] ) ) {
			continue; // Already added via catering/ticket-only entries.
		}
		$seen_companies[ $comp_key ] = true;
		$style = 8;
		$submitted = '';
		if ( ! empty( $t['date_created'] ) ) {
			$ts = strtotime( (string) $t['date_created'] );
			if ( false !== $ts ) {
				$submitted = wp_date( 'd M Y H:i', $ts );
			}
		}
		$booking_rows[] = array(
			cffcr_cell( $t['company'], false, $style ),
			cffcr_cell( $t['email'], false, $style ),
			cffcr_cell( $t['quantity'], true, $style ),
			cffcr_cell( '', false, $style ),
			cffcr_cell( 'No', false, $style ),
			cffcr_cell( 'No menu selected yet', false, $style ),
			cffcr_cell( '', false, $style ),
			cffcr_cell( $t['status'], false, 9 ),
			cffcr_cell( $t['amount'], true, 10 ),
			cffcr_cell( $t['quantity'], true, 9 ),
			cffcr_cell( ( ! empty( $t['combined'] ) ? 'No Catering Order Yet' . cffcr_combined_note( $t['company'] ) : 'No Catering Order Yet' ), false, 9 ),
			cffcr_cell( $submitted, false, 7 ),
		);
	}

	/* Sort all booking rows by company name (alphabetical), then Submission Date newest first. */
	usort(
		$booking_rows,
		static function ( $a, $b ) {
			$ca = ( isset( $a[0] ) && is_array( $a[0] ) ) ? (string) ( $a[0]['v'] ?? '' ) : '';
			$cb = ( isset( $b[0] ) && is_array( $b[0] ) ) ? (string) ( $b[0]['v'] ?? '' ) : '';
			$cmp = strcasecmp( $ca, $cb );
			if ( 0 !== $cmp ) {
				return $cmp;
			}
			$va = ( isset( $a[11] ) && is_array( $a[11] ) ) ? (string) ( $a[11]['v'] ?? '' ) : '';
			$vb = ( isset( $b[11] ) && is_array( $b[11] ) ) ? (string) ( $b[11]['v'] ?? '' ) : '';
			$ta = ( '' !== $va ) ? (int) strtotime( $va ) : 0;
			$tb = ( '' !== $vb ) ? (int) strtotime( $vb ) : 0;
			if ( '' === $va && '' !== $vb ) {
				return 1;
			}
			if ( '' !== $va && '' === $vb ) {
				return -1;
			}
			if ( $ta !== $tb ) {
				return $tb <=> $ta;
			}
			return 0;
		}
	);
	$booking_rows[] = array();
	$booking_legend = array(
		array( 'style' => 8, 'label' => 'Green = Booked Tickets but not Meals Yet' ),
		array( 'style' => 2, 'label' => 'Yellow = Meal Allergy Note' ),
		array( 'style' => 5, 'label' => 'Red = Complementary Tickets' ),
	);
	foreach ( $booking_legend as $l ) {
		$cells = array();
		$cells[] = cffcr_cell( '', false, $l['style'] );
		$cells[] = cffcr_cell( $l['label'], false, 0 );
		for ( $i = 2; $i < 12; $i++ ) {
			$cells[] = cffcr_cell( '', false, 0 );
		}
		$booking_rows[] = $cells;
	}

	try {
		cffcr_write_xlsx(
			$files['xlsx']['path'],
			array(
				array(
					'name'    => 'Guests',
					'columns' => cffcr_guest_columns(),
					'rows'    => cffcr_guest_sheet_rows( $ctx['all_guest_entries'] ?? array_merge( $included, $ctx['ticket_only'] ?? array() ) ),
					'filter'  => true,
				),
				array(
					'name'    => 'Menu totals',
					'columns' => $total_columns,
					'rows'    => $total_rows,
					'filter'  => false,
				),
				array(
					'name'    => 'Bookings',
					'columns' => $booking_columns,
					'rows'    => $booking_rows,
					'filter'  => true,
				),
				array(
					'name'    => 'Table Plan',
					'columns' => cffcr_table_plan_columns(),
					'rows'    => array_map( static function ( $row ) {
						$cells = array();
						foreach ( $row as $i => $cell ) {
							$cells[] = cffcr_cell( $cell, false, 0 );
						}
						return $cells;
					}, cffcr_table_plan_rows( $ctx['all_guest_entries'] ?? array_merge( $included, $ctx['ticket_only'] ?? array() ) ) ),
					'filter'  => true,
				),
			)
		);
	} catch ( Exception $e ) {
		$warnings[] = 'Excel workbook not written: ' . $e->getMessage();
	}

	/* Food & Tables: same workbook, guests in table-plan order with no red/green fill. */
	try {
		$all_entries = $ctx['all_guest_entries'] ?? array_merge( $included, $ctx['ticket_only'] ?? array() );
		cffcr_write_xlsx(
			$files['food-tables-xlsx']['path'],
			array(
				array(
					'name'    => 'Guests',
					'columns' => cffcr_guest_columns(),
					'rows'    => cffcr_guest_sheet_rows( $all_entries, true ),
					'filter'  => true,
				),
				array(
					'name'    => 'Menu totals',
					'columns' => $total_columns,
					'rows'    => $total_rows,
					'filter'  => false,
				),
				array(
					'name'    => 'Bookings',
					'columns' => $booking_columns,
					'rows'    => $booking_rows,
					'filter'  => true,
				),
				array(
					'name'    => 'Table Plan',
					'columns' => cffcr_table_plan_columns(),
					'rows'    => array_map(
						static function ( $row ) {
							return array_map( static function ( $cell ) { return cffcr_cell( $cell ); }, $row );
						},
						cffcr_table_plan_rows( $all_entries )
					),
					'filter'  => true,
				),
			)
		);
	} catch ( Exception $e ) {
		$warnings[] = 'Food & Tables workbook not written: ' . $e->getMessage();
	}

	/* recent additions */
	$recent_rows = cffcr_rows( $changed );
	try {
		cffcr_write_file( $files['recent-csv']['path'], cffcr_csv( $recent_rows ) );
	} catch ( Exception $e ) {
		return new WP_Error( 'cffcr_write_failed', $e->getMessage() );
	}

	try {
		cffcr_write_xlsx(
			$files['recent-xlsx']['path'],
			array(
				array(
					'name'    => 'Recent additions',
					'columns' => cffcr_guest_columns(),
					'rows'    => cffcr_guest_sheet_rows( $changed ),
					'filter'  => true,
				),
			)
		);
	} catch ( Exception $e ) {
		$warnings[] = 'Recent additions workbook not written: ' . $e->getMessage();
	}

	/* html */
	try {
		cffcr_write_file( $files['report']['path'], cffcr_html( $ctx, $changed ) );
	} catch ( Exception $e ) {
		return new WP_Error( 'cffcr_write_failed', $e->getMessage() );
	}

	/* freeze the YYYY copies from the files just written */
	$tableplan_entries = $ctx['all_guest_entries'] ?? array_merge( $included, $ctx['ticket_only'] ?? array() );
	cffcr_create_archive_snapshot( is_array( $tableplan_entries ) ? $tableplan_entries : array(), cffcr_archive_year( $archive_year ) );

	/* persist */
	update_option(
		CFFCR_OPT_STATE,
		array(
			'form_id' => $form_id,
			'updated' => current_time( 'mysql' ),
			'sigs'    => $current,
		),
		false
	);

	$summary = array(
		'time'        => current_time( 'mysql' ),
		'form_id'     => $form_id,
		'form_name'   => $ctx['form_name'],
		'total'       => $ctx['total_entries'],
		'bookings'    => count( $included ) + count( $ctx['ticket_only'] ?? array() ),
		'excluded'    => count( $model['excluded'] ),
		'guests'      => $ctx['guest_count'],
		'covers'      => $ctx['covers'],
		'flagged'     => count( $ctx['flagged'] ),
		'paid'                  => $ctx['paid_count'],
		'complimentary_tickets' => $ctx['complimentary_tickets'] ?? 0,
		'complimentary_entries' => $ctx['complimentary_entries'] ?? array(),
		'paid_tickets'          => max( 0, (int) $ctx['guest_count'] - (int) ( $ctx['complimentary_tickets'] ?? 0 ) ),
		'no_ticket_count'       => array_sum( array_map( static function ( $e ) { return '' === cffcr_gf_ticket_quantity( $e ) ? count( $e['guests'] ?? array() ) : 0; }, $included ) ),
		'no_ticket_entries'     => array_values( array_filter( $included, static function ( $e ) { return '' === cffcr_gf_ticket_quantity( $e ); } ) ),
		'first_run'             => $first_run,
		'new'         => count( $new_ids ),
		'updated'     => count( $updated_ids ),
		'removed'     => count( $removed_ids ),
		'recent_rows' => count( $recent_rows ),
		'warnings'    => $warnings,
		'recent'      => array_map(
			static function ( $row ) {
				return array(
					'company' => $row[0],
					'guest'   => $row[4],
					'starter' => $row[5],
					'main'    => $row[6],
				);
			},
			array_slice( $recent_rows, 0, 25 )
		),
	);

	update_option( CFFCR_OPT_LAST, $summary, false );

	/* Cache data for front-end shortcodes (which cannot fetch CFF entries directly). */
	update_option( 'cffcr_sc_menu', array(
		'starter_rows' => $ctx['starter_rows'] ?? array(),
		'main_rows'    => $ctx['main_rows'] ?? array(),
		'dessert_rows' => $ctx['dessert_rows'] ?? array(),
	), false );
	update_option( 'cffcr_sc_tableplan', $ctx['all_guest_entries'] ?? array_merge( $included, $ctx['ticket_only'] ?? array() ), false );

	return $summary;
}

/* -------------------------------------------------------------------------
 * Admin
 * ---------------------------------------------------------------------- */

add_action(
	'admin_menu',
	static function () {
		add_menu_page(
			'Catering Report',
			'Catering Report',
			'manage_options',
			CFFCR_SLUG,
			'cffcr_render_page',
			'dashicons-food',
			26
		);
	}
);

function cffcr_download_url( string $key, bool $inline = false ): string {
	$args = array(
		'action'   => 'cffcr_download',
		'file'     => $key,
		'_wpnonce' => wp_create_nonce( 'cffcr_download' ),
	);
	if ( $inline ) {
		$args['inline'] = '1';
	}
	return add_query_arg( $args, admin_url( 'admin-post.php' ) );
}

function cffcr_script_url( string $key ): string {
	return add_query_arg(
		array(
			'action'   => 'cffcr_script',
			'script'   => $key,
			'_wpnonce' => wp_create_nonce( 'cffcr_script' ),
		),
		admin_url( 'admin-post.php' )
	);
}

function cffcr_render_page(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( 'You do not have permission to view this page.' );
	}

	$last   = get_option( CFFCR_OPT_LAST, array() );
	$files  = cffcr_files();
	$notice = get_transient( 'cffcr_notice_' . get_current_user_id() );
	if ( $notice ) {
		delete_transient( 'cffcr_notice_' . get_current_user_id() );
	}

	?>
	<div class="wrap cffcr">
		<h1>Catering Report</h1>

		<?php if ( is_array( $notice ) ) : ?>
			<div class="notice notice-<?php echo esc_attr( $notice['type'] ); ?> is-dismissible">
				<p><?php echo esc_html( $notice['message'] ); ?></p>
			</div>
		<?php endif; ?>

		<?php if ( ! empty( $last['warnings'] ) ) : ?>
			<div class="notice notice-warning">
				<p><?php echo esc_html( implode( ' ', (array) $last['warnings'] ) ); ?></p>
			</div>
		<?php endif; ?>

		<?php if ( ! empty( $last['time'] ) ) : ?>
			<p class="cffcr-muted">
				Last refreshed <strong><?php echo esc_html( mysql2date( 'j M Y, H:i', $last['time'] ) ); ?></strong>
				&middot; form <?php echo (int) $last['form_id']; ?>
				&middot; <?php echo (int) $last['total']; ?> entries retrieved
			</p>

			<div class="cffcr-cards">
				<div class="cffcr-card cffcr-card-wide">
					<p class="l">Guests</p>
					<div class="v"><?php echo (int) $last['guests']; ?></div>
					<?php if ( isset( $last['paid_tickets'] ) ) : ?>
						<p class="s">Paid Tickets: <?php echo (int) $last['paid_tickets']; ?></p>
					<?php endif; ?>
					<?php if ( ! empty( $last['complimentary_tickets'] ) ) : ?>
						<p class="s">Complimentary Tickets: <?php echo (int) $last['complimentary_tickets']; ?></p>
						<?php if ( ! empty( $last['complimentary_entries'] ) ) : ?>
							<ul style="margin:4px 0 0 16px;font-size:12px;">
							<?php foreach ( $last['complimentary_entries'] as $ce ) : ?>
								<li><?php echo esc_html( $ce['company'] ?? '' ); ?> (<?php echo (int) ( $ce['tickets'] ?? 0 ); ?> ticket<?php echo (int) ( $ce['tickets'] ?? 0 ) !== 1 ? 's' : ''; ?>) - <?php echo esc_html( implode( ', ', array_map( static function ( $g ) { return trim( (string) ( $g['name'] ?? '' ) ); }, $ce['guests'] ?? array() ) ) ); ?></li>
							<?php endforeach; ?>
							</ul>
						<?php endif; ?>
					<?php endif; ?>
					<?php if ( isset( $last['no_ticket_count'] ) && $last['no_ticket_count'] > 0 ) : ?>
						<p class="s">Guests Without Tickets: <?php echo (int) $last['no_ticket_count']; ?></p>
						<?php if ( ! empty( $last['no_ticket_entries'] ) ) : ?>
							<ul style="margin:4px 0 0 16px;font-size:12px;">
							<?php foreach ( $last['no_ticket_entries'] as $nte ) : ?>
								<li><?php echo esc_html( $nte['company'] ?? '' ); ?> (<?php echo count( $nte['guests'] ?? array() ); ?> guest<?php echo count( $nte['guests'] ?? array() ) !== 1 ? 's' : ''; ?>)</li>
							<?php endforeach; ?>
							</ul>
						<?php endif; ?>
					<?php endif; ?>
				</div>
				<div class="cffcr-card">
					<p class="l">Covers</p>
					<div class="v"><?php echo (int) $last['covers']; ?></div>
					<p class="s">starters + mains + desserts</p>
				</div>
				<div class="cffcr-card <?php echo $last['flagged'] > 0 ? 'warn' : ''; ?>">
					<p class="l">Dietary follow-ups</p>
					<div class="v"><?php echo (int) $last['flagged']; ?></div>
					<p class="s"><?php echo $last['flagged'] > 0 ? 'check the HTML report' : 'none flagged'; ?></p>
				</div>
				<div class="cffcr-card">
					<p class="l">Paid Bookings</p>
					<div class="v"><?php echo (int) $last['paid']; ?></div>
					<p class="s">of <?php echo (int) $last['bookings']; ?> bookings</p>
				</div>
				<div class="cffcr-card">
					<p class="l">Unpaid Bookings</p>
					<div class="v"><?php echo (int) ($last['bookings'] - $last['paid']); ?></div>
					<p class="s">of <?php echo (int) $last['bookings']; ?> bookings</p>
				</div>
			</div>
		<?php else : ?>
			<p class="cffcr-muted">No report has been generated yet. Press <strong>Refresh now</strong> to build the first one.</p>
		<?php endif; ?>

		<h2>Refresh</h2>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="cffcr_refresh">
			<?php wp_nonce_field( 'cffcr_refresh' ); ?>

			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="cffcr_form_id">Form ID</label></th>
					<td>
						<input type="number" min="1" step="1" class="small-text" id="cffcr_form_id" name="cffcr_form_id" value="<?php echo (int) cffcr_form_id(); ?>">
						<p class="description">Calculated Fields Form that holds the Food Menu Orders.</p>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="cffcr_exclude">Excluded entry IDs</label></th>
					<td>
						<input type="text" class="regular-text" id="cffcr_exclude" name="cffcr_exclude" value="<?php echo esc_attr( cffcr_exclude_raw() ); ?>">
						<p class="description">Comma separated, e.g. <code>68, 75</code>. Test or duplicate submissions listed here are left out of every file.</p>
					</td>
				</tr>
			</table>

			<p class="submit">
				<button type="submit" class="button button-primary button-hero">Refresh now</button>
				<span class="cffcr-muted">Reads the entries, rebuilds all five files and records what changed.</span>
			</p>
		</form>

		<h2>Files</h2>
		<table class="widefat striped cffcr-files">
			<tbody>
			<?php foreach ( $files as $key => $file ) : ?>
				<?php
				$exists = is_readable( $file['path'] );
				$when   = $exists ? wp_date( 'j M Y, H:i', filemtime( $file['path'] ) ) : '';
				$size   = $exists ? size_format( filesize( $file['path'] ) ) : '';
				?>
				<tr>
					<td><strong><?php echo esc_html( $file['label'] ); ?></strong></td>
					<td><?php echo $exists ? esc_html( $when ) : '<span class="cffcr-muted">not generated yet</span>'; ?></td>
					<td><?php echo $exists ? esc_html( $size ) : ''; ?></td>
					<td>
						<?php if ( $exists ) : ?>
							<a class="button button-small" href="<?php echo esc_url( cffcr_download_url( $key ) ); ?>">Download</a>
							<?php if ( 'report' === $key ) : ?>
								<a class="button button-small" href="<?php echo esc_url( cffcr_download_url( $key, true ) ); ?>" target="_blank" rel="noopener">Open in new tab</a>
							<?php endif; ?>
						<?php endif; ?>
					</td>
				</tr>
			<?php endforeach; ?>
			</tbody>
		</table>

		<h2>Windows Refresh Scripts</h2>
		<p class="cffcr-muted">
			Download all files to the same folder, then double-click <code>refresh-food-report.bat</code> to refresh the resources. This will reindex the site and update all files in the Food Menu Report folder on your computer. Once complete, you can open a report.
		</p>
		<p class="cffcr-muted">
			The PowerShell script is configured for https://theyorkshireweddingawards.uk. It reads credentials from <code>opencode.json</code>, if available; otherwise, it prompts you for a WordPress username and application password. Neither file stores your password. The form ID and exclusions are taken from this page.
		</p>
		<table class="widefat striped cffcr-files">
			<tbody>
				<tr>
					<td><strong>Batch file</strong></td>
					<td><code>refresh-food-report.bat</code></td>
					<td><a class="button button-small" href="<?php echo esc_url( cffcr_script_url( 'bat' ) ); ?>">Download</a></td>
				</tr>
				<tr>
					<td><strong>PowerShell script</strong></td>
					<td><code>refresh-food-report.ps1</code></td>
					<td><a class="button button-small" href="<?php echo esc_url( cffcr_script_url( 'ps1' ) ); ?>">Download</a></td>
				</tr>
			</tbody>
		</table>

		<h2>Changes Since The Last Refresh</h2>
		<?php if ( empty( $last ) ) : ?>
			<p class="cffcr-muted">Nothing recorded yet.</p>
		<?php elseif ( ! empty( $last['first_run'] ) ) : ?>
			<p class="cffcr-muted">This was the baseline run, so no changes were listed. From now on only new or edited submissions appear here.</p>
		<?php elseif ( empty( $last['recent_rows'] ) ) : ?>
			<p class="cffcr-muted">No changes since the last refresh<?php echo $last['removed'] > 0 ? ' (' . (int) $last['removed'] . ' entr' . ( 1 === (int) $last['removed'] ? 'y' : 'ies' ) . ' removed from the form)' : ''; ?>.</p>
		<?php else : ?>
			<p class="cffcr-muted">
				<?php echo (int) $last['new']; ?> new &middot;
				<?php echo (int) $last['updated']; ?> updated &middot;
				<?php echo (int) $last['removed']; ?> removed &middot;
				<?php echo (int) $last['recent_rows']; ?> guest row<?php echo 1 === (int) $last['recent_rows'] ? '' : 's'; ?> listed.
			</p>
			<table class="widefat striped">
				<thead>
					<tr><th>Company</th><th>Guest</th><th>Starter</th><th>Main</th></tr>
				</thead>
				<tbody>
				<?php foreach ( $last['recent'] as $row ) : ?>
					<tr>
						<td><?php echo esc_html( $row['company'] ); ?></td>
						<td><?php echo esc_html( $row['guest'] ); ?></td>
						<td><?php echo esc_html( $row['starter'] ); ?></td>
						<td><?php echo esc_html( $row['main'] ); ?></td>
					</tr>
				<?php endforeach; ?>
				</tbody>
			</table>
		<?php endif; ?>

		<h2>Baseline</h2>
		<p class="cffcr-muted">
			Clearing the baseline makes the next refresh start from scratch: every submission is treated as already known,
			so the recent-additions files come back empty.
		</p>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" onsubmit="return confirm('Clear the stored baseline? The next refresh will list no changes.');">
			<input type="hidden" name="action" value="cffcr_reset">
			<?php wp_nonce_field( 'cffcr_reset' ); ?>
			<button type="submit" class="button">Clear baseline</button>
		</form>

		<h2>Archive</h2>
		<?php $archive_years = cffcr_archive_years(); ?>
		<?php $next_archive_year = cffcr_next_archive_year(); ?>

		<div class="cffcr-card cffcr-archive">

			<?php if ( empty( $archive_years ) ) : ?>
				<p class="cffcr-muted" style="margin-bottom:0;">No archived reports yet. Use the button below to create the <?php echo esc_html( $next_archive_year ); ?> archive.</p>
			<?php else : ?>
				<?php $archive_first = true; ?>
				<?php foreach ( $archive_years as $archive_year ) : ?>
					<?php $archive_files = cffcr_archive_files( $archive_year ); ?>
					<h3 style="margin:<?php echo $archive_first ? '0' : '18px'; ?> 0 6px;font-size:13px;"><?php echo esc_html( $archive_year ); ?> Archive Information</h3>
					<?php $archive_first = false; ?>
					<p class="cffcr-muted">Frozen copies of the files above, saved in the archive folder. They are not updated by future refreshes.</p>
					<p class="cffcr-muted" style="margin:0 0 12px;">Archive folder on this server: <code><?php echo esc_html( cffcr_archive_dir() ); ?></code></p>
					<p class="cffcr-muted"><strong>Old table-plan shortcode:</strong> <code>[cff-table-plan archive="<?php echo esc_html( $archive_year ); ?>"]</code></p>
					<table class="widefat striped cffcr-files" style="margin-top:8px;">
						<tbody>
						<?php foreach ( $archive_files as $archive_key => $archive_file ) : ?>
						<?php
						$archive_exists = is_readable( $archive_file['path'] );
						$archive_when   = $archive_exists ? wp_date( 'j M Y, H:i', filemtime( $archive_file['path'] ) ) : '';
						$archive_size   = $archive_exists ? size_format( filesize( $archive_file['path'] ) ) : '';
						?>
						<tr>
							<td>
								<strong><?php echo esc_html( $archive_file['label'] ); ?></strong><br>
								<code><?php echo esc_html( basename( $archive_file['path'] ) ); ?></code>
							</td>
							<td><?php echo $archive_exists ? esc_html( $archive_when ) : '<span class="cffcr-muted">not archived yet</span>'; ?></td>
							<td><?php echo esc_html( $archive_size ); ?></td>
							<td>
								<?php if ( $archive_exists ) : ?>
									<a class="button button-small" href="<?php echo esc_url( cffcr_download_url( $archive_key ) ); ?>">Download</a>
									<?php if ( 'html' === $archive_file['ext'] ) : ?>
										<a class="button button-small" href="<?php echo esc_url( cffcr_download_url( $archive_key, true ) ); ?>" target="_blank" rel="noopener">Open in new tab</a>
									<?php endif; ?>
								<?php endif; ?>
							</td>
						</tr>
					<?php endforeach; ?>
					</tbody>
				</table>
				<?php endforeach; ?>
			<?php endif; ?>

			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="cffcr_archive_create">
				<?php wp_nonce_field( 'cffcr_archive_create' ); ?>
				<input type="hidden" name="cffcr_archive_year" value="<?php echo esc_attr( $next_archive_year ); ?>">
				<div style="display:flex;flex-wrap:wrap;align-items:center;gap:12px;margin:14px 0 0;">
					<button type="submit" class="button button-primary" style="flex:0 0 auto;">Generate New Archive</button>
					<p class="cffcr-muted" style="margin:0;flex:1 1 260px;">Press the button to generate a new Archive record for each year when you are ready to save the existing entry.</p>
				</div>
			</form>
		</div>
	</div>

	<style>
		.cffcr .cffcr-muted { color: #646970; }
		.cffcr-cards { display: grid; gap: 12px; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); margin: 14px 0 26px; max-width: 900px; }
		.cffcr-card { background: #fff; border: 1px solid #dcdcde; border-radius: 8px; padding: 14px 16px; box-shadow: 0 1px 1px rgba(0,0,0,.04); }
		.cffcr-card-wide { grid-column: span 2; }
		.cffcr-card .l { margin: 0 0 6px; font-size: 11px; letter-spacing: .06em; text-transform: uppercase; color: #646970; }
		.cffcr-card .v { font-size: 28px; font-weight: 600; line-height: 1; }
		.cffcr-card .s { margin: 6px 0 0; font-size: 12px; color: #646970; }
		.cffcr-card.warn .v { color: #b32d2e; }
		.cffcr-files td { vertical-align: middle; }
	</style>
	<?php
}

/* -------------------------------------------------------------------------
 * Actions
 * ---------------------------------------------------------------------- */

add_action(
	'admin_post_cffcr_refresh',
	static function () {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'You do not have permission to do that.' );
		}
		check_admin_referer( 'cffcr_refresh' );

		if ( isset( $_POST['cffcr_form_id'] ) ) {
			update_option( CFFCR_OPT_FORM, max( 1, (int) $_POST['cffcr_form_id'] ), false );
		}
		if ( isset( $_POST['cffcr_exclude'] ) ) {
			$raw = sanitize_text_field( wp_unslash( $_POST['cffcr_exclude'] ) );
			update_option( CFFCR_OPT_EXCLUDE, $raw, false );
		}

		$result = cffcr_generate();

		cffcr_schedule_delayed_refresh();

		if ( is_wp_error( $result ) ) {
			$notice = array(
				'type'    => 'error',
				'message' => 'Nothing was generated: ' . $result->get_error_message(),
			);
		} else {
			$message = sprintf(
				'Report refreshed: %d bookings, %d guests, %d dietary follow-ups. %s',
				$result['bookings'],
				$result['guests'],
				$result['flagged'],
				$result['first_run']
					? 'Baseline saved â€” future refreshes list only new or edited submissions.'
					: sprintf( '%d new, %d updated, %d removed since the last refresh.', $result['new'], $result['updated'], $result['removed'] )
			);

			if ( ! empty( $result['warnings'] ) ) {
				$message .= ' ' . implode( ' ', $result['warnings'] );
			}

			$notice = array(
				'type'    => empty( $result['warnings'] ) ? 'success' : 'warning',
				'message' => $message,
			);
		}

		set_transient( 'cffcr_notice_' . get_current_user_id(), $notice, 120 );
		wp_safe_redirect( admin_url( 'admin.php?page=' . CFFCR_SLUG ) );
		exit;
	}
);

add_action(
	'admin_post_cffcr_reset',
	static function () {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'You do not have permission to do that.' );
		}
		check_admin_referer( 'cffcr_reset' );

		delete_option( CFFCR_OPT_STATE );
		delete_option( CFFCR_OPT_LAST );
		delete_option( 'cffcr_tp_known_guests' );

		set_transient(
			'cffcr_notice_' . get_current_user_id(),
			array(
				'type'    => 'success',
				'message' => 'Baseline cleared. The next refresh will treat every submission as known.',
			),
			120
		);

		wp_safe_redirect( admin_url( 'admin.php?page=' . CFFCR_SLUG ) );
		exit;
	}
);

add_action(
	'admin_post_cffcr_archive_create',
	static function () {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'You do not have permission to do that.' );
		}
		check_admin_referer( 'cffcr_archive_create' );

		$year           = isset( $_POST['cffcr_archive_year'] ) ? sanitize_text_field( wp_unslash( $_POST['cffcr_archive_year'] ) ) : '';
		$year           = cffcr_archive_year( $year );
		$exists_before  = in_array( $year, cffcr_archive_years(), true );
		$result         = cffcr_generate( $year );
		$exists_after   = in_array( $year, cffcr_archive_years(), true );

		if ( is_wp_error( $result ) ) {
			$notice = array(
				'type'    => 'error',
				'message' => $year . ' archive not created: ' . $result->get_error_message(),
			);
		} elseif ( $exists_after && ! $exists_before ) {
			$notice = array(
				'type'    => 'success',
				'message' => $year . ' archive created. Those files and the ' . $year . ' table-plan shortcode will not be updated by future refreshes.',
			);
		} elseif ( $exists_after ) {
			$notice = array(
				'type'    => 'success',
				'message' => $year . ' archive already exists and was left unchanged.',
			);
		} else {
			$notice = array(
				'type'    => 'error',
				'message' => $year . ' archive was not created. Press Refresh now first, then try again.',
			);
		}

		set_transient( 'cffcr_notice_' . get_current_user_id(), $notice, 120 );

		wp_safe_redirect( admin_url( 'admin.php?page=' . CFFCR_SLUG ) );
		exit;
	}
);

add_action(
	'admin_post_cffcr_download',
	static function () {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'You do not have permission to download this file.' );
		}
		check_admin_referer( 'cffcr_download' );

		$key    = isset( $_GET['file'] ) ? sanitize_key( wp_unslash( $_GET['file'] ) ) : '';
		$inline = isset( $_GET['inline'] ) && '1' === $_GET['inline'];

		cffcr_stream( $key, $inline );
	}
);

add_action(
	'admin_post_cffcr_script',
	static function () {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'You do not have permission to download this script.' );
		}
		check_admin_referer( 'cffcr_script' );

		$key = isset( $_GET['script'] ) ? sanitize_key( wp_unslash( $_GET['script'] ) ) : '';

		cffcr_send_client_file( $key );
	}
);

/* -------------------------------------------------------------------------
 * REST (for automation)
 * ---------------------------------------------------------------------- */

add_action(
	'rest_api_init',
	static function () {
		register_rest_route(
			'cffcr/v1',
			'/refresh',
			array(
				'methods'             => 'POST',
				'permission_callback' => static fn() => current_user_can( 'manage_options' ),
				'callback'            => static function ( WP_REST_Request $request ) {
					$params = (array) $request->get_json_params();

					if ( isset( $params['form_id'] ) ) {
						update_option( CFFCR_OPT_FORM, max( 1, (int) $params['form_id'] ), false );
					}

					if ( isset( $params['exclude'] ) ) {
						$exclude = $params['exclude'];
						if ( is_array( $exclude ) ) {
							$exclude = implode( ',', array_map( 'intval', $exclude ) );
						}
						update_option( CFFCR_OPT_EXCLUDE, sanitize_text_field( (string) $exclude ), false );
					}

					$result = cffcr_generate();
					if ( function_exists( 'cffcr_schedule_delayed_refresh' ) ) {
						cffcr_schedule_delayed_refresh();
					}
					if ( is_wp_error( $result ) ) {
						return new WP_Error( $result->get_error_code(), $result->get_error_message(), array( 'status' => 500 ) );
					}
					return new WP_REST_Response( $result, 200 );
				},
			)
		);

		register_rest_route(
			'cffcr/v1',
			'/status',
			array(
				'methods'             => 'GET',
				'permission_callback' => static fn() => current_user_can( 'manage_options' ),
				'callback'            => static function () {
					$files = array();
					foreach ( cffcr_files() as $key => $file ) {
						$files[ $key ] = array(
							'exists' => is_readable( $file['path'] ),
							'size'   => is_readable( $file['path'] ) ? filesize( $file['path'] ) : 0,
							'mtime'  => is_readable( $file['path'] ) ? wp_date( 'c', filemtime( $file['path'] ) ) : null,
						);
					}

					return new WP_REST_Response(
						array(
							'last'     => get_option( CFFCR_OPT_LAST, array() ),
							'files'    => $files,
							'form_id'  => cffcr_form_id(),
							'excluded' => cffcr_exclude_ids(),
						),
						200
					);
				},
			)
		);

		register_rest_route(
			'cffcr/v1',
			'/file/(?P<key>[a-z0-9-]+)',
			array(
				'methods'             => 'GET',
				'permission_callback' => static fn() => current_user_can( 'manage_options' ),
				'callback'            => static function ( WP_REST_Request $request ) {
					$key  = $request->get_param( 'key' );
					$file = cffcr_resolve_file_key( (string) $key );

					if ( null === $file || ! is_readable( $file['path'] ) ) {
						return new WP_Error( 'cffcr_missing', 'File not generated yet.', array( 'status' => 404 ) );
					}

					// Streams the file and exits, so the REST server never JSON-encodes
					// the bytes (a plain WP_REST_Response would).
					cffcr_stream( $key, false );
				},
			)
		);
	}
);

/**
 * Windows client scripts shipped inside the plugin folder.
 *
 * @return array<string, array{path:string,name:string}>
 */
function cffcr_client_files(): array {
	return array(
		'bat' => array(
			'path' => __DIR__ . '/refresh-food-report.bat',
			'name' => 'refresh-food-report.bat',
		),
		'ps1' => array(
			'path' => __DIR__ . '/refresh-food-report.ps1',
			'name' => 'refresh-food-report.ps1',
		),
	);
}

/**
 * Serves a client script. The PowerShell copy has its site placeholder filled
 * in, so the download works on this site without editing.
 */
function cffcr_send_client_file( string $key ): void {
	$files = cffcr_client_files();
	if ( ! isset( $files[ $key ] ) ) {
		wp_die( 'Unknown script.', 'Catering Report', array( 'response' => 404 ) );
	}

	$file = $files[ $key ];
	if ( ! is_readable( $file['path'] ) ) {
		wp_die( 'That script is missing from the plugin folder.', 'Catering Report', array( 'response' => 404 ) );
	}

	$contents = (string) file_get_contents( $file['path'] );
	if ( 'ps1' === $key ) {
		$contents = str_replace( '{{SITE}}', home_url(), $contents );
	}

	nocache_headers();
	header( 'Content-Type: text/plain; charset=utf-8' );
	header( 'Content-Length: ' . strlen( $contents ) );
	header( 'Content-Disposition: attachment; filename="' . $file['name'] . '"' );
	header( 'X-Content-Type-Options: nosniff' );
	header( 'X-Robots-Tag: noindex, nofollow' );

	echo $contents; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- plain text download.
	exit;
}

/* -------------------------------------------------------------------------
 * Drinks Report (form 10)
 * ---------------------------------------------------------------------- */

function cffdr_form_id(): int {
	$id = (int) get_option( CFFDR_OPT_FORM, 10 );
	return $id > 0 ? $id : 10;
}

function cffdr_exclude_raw(): string {
	$raw = get_option( CFFDR_OPT_EXCLUDE, '' );
	return is_string( $raw ) ? $raw : '';
}

/**
 * @return int[]
 */
function cffdr_exclude_ids(): array {
	$parts = preg_split( '/[^0-9]+/', cffdr_exclude_raw(), -1, PREG_SPLIT_NO_EMPTY );
	$ids   = array_map( 'intval', $parts ? $parts : array() );
	return array_values( array_unique( array_filter( $ids ) ) );
}

/**
 * @return array<string, array{path:string,label:string,mime:string,ext:string}>
 */
function cffdr_files(): array {
	$dir = cffcr_base_dir();

	return array(
		'csv'         => array(
			'path'  => $dir . '/awards-drinks-entries.csv',
			'label' => 'Drink orders (CSV)',
			'mime'  => 'text/csv; charset=utf-8',
			'ext'   => 'csv',
		),
		'xlsx'        => array(
			'path'  => $dir . '/awards-drinks-entries.xlsx',
			'label' => 'Drink orders (Excel workbook)',
			'mime'  => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
			'ext'   => 'xlsx',
		),
		'report'      => array(
			'path'  => $dir . '/awards-drinks-report.html',
			'label' => 'Drinks report (HTML)',
			'mime'  => 'text/html; charset=utf-8',
			'ext'   => 'html',
		),
		'recent-csv'  => array(
			'path'  => $dir . '/recent-drinks-additions.csv',
			'label' => 'Recent additions (CSV)',
			'mime'  => 'text/csv; charset=utf-8',
			'ext'   => 'csv',
		),
		'recent-xlsx' => array(
			'path'  => $dir . '/recent-drinks-additions.xlsx',
			'label' => 'Recent additions (Excel)',
			'mime'  => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
			'ext'   => 'xlsx',
		),
	);
}

function cffdr_archive_year( $year = '' ): string {
	$year = preg_replace( '/[^0-9]/', '', (string) $year );
	return ( 4 === strlen( $year ) ) ? $year : '2026';
}

function cffdr_archive_dir(): string {
	$dir = cffcr_base_dir() . '/archive-drinks-report';
	if ( ! is_dir( $dir ) ) {
		wp_mkdir_p( $dir );
	}
	if ( is_dir( $dir ) && ! file_exists( $dir . '/index.php' ) ) {
		@file_put_contents( $dir . '/index.php', "<?php\n// Silence is golden.\n" );
	}
	return $dir;
}

/**
 * Frozen YYYY- copies of the drinks files. Existing snapshots are never
 * overwritten, so archived files stay fixed at first capture.
 *
 * @return array<string, array{path:string,label:string,mime:string,ext:string}>
 */
function cffdr_archive_files( string $year = '2026' ): array {
	$out  = array();
	$year = cffdr_archive_year( $year );
	$dir  = cffdr_archive_dir();
	foreach ( cffdr_files() as $key => $file ) {
		$out[ $year . '-' . $key ] = array(
			'path'  => $dir . '/' . $year . '-' . basename( $file['path'] ),
			'label' => $file['label'],
			'mime'  => $file['mime'],
			'ext'   => $file['ext'],
		);
	}
	return $out;
}

/**
 * @return array<int,string>
 */
function cffdr_archive_years(): array {
	$dir   = cffdr_archive_dir();
	$years = array();
	if ( is_dir( $dir ) ) {
		$names = scandir( $dir );
		if ( is_array( $names ) ) {
			foreach ( $names as $name ) {
				if ( preg_match( '/^(\d{4})-/', $name, $m ) ) {
					$years[] = $m[1];
				}
			}
		}
	}
	$years = array_values( array_unique( $years ) );
	sort( $years, SORT_STRING );
	return $years;
}

function cffdr_next_archive_year(): string {
	$years = cffdr_archive_years();
	if ( empty( $years ) ) {
		return cffdr_archive_year( function_exists( 'current_time' ) ? current_time( 'Y' ) : date( 'Y' ) );
	}
	return cffdr_archive_year( (string) ( max( array_map( 'intval', $years ) ) + 1 ) );
}

/**
 * @return array{path:string,label:string,mime:string,ext:string}|null
 */
function cffdr_resolve_file_key( string $key ): ?array {
	$files = cffdr_files();
	if ( isset( $files[ $key ] ) ) {
		return $files[ $key ];
	}
	if ( preg_match( '/^(\d{4})-(.+)$/', $key, $m ) ) {
		$base_key = $m[2];
		if ( isset( $files[ $base_key ] ) ) {
			$year = cffdr_archive_year( $m[1] );
			return array(
				'path'  => cffdr_archive_dir() . '/' . $year . '-' . basename( $files[ $base_key ]['path'] ),
				'label' => $files[ $base_key ]['label'],
				'mime'  => $files[ $base_key ]['mime'],
				'ext'   => $files[ $base_key ]['ext'],
			);
		}
	}
	return null;
}

function cffdr_create_archive_snapshot( string $year = '2026' ): int {
	$created = 0;
	$year    = cffdr_archive_year( $year );
	$dir     = cffdr_archive_dir();
	foreach ( cffdr_files() as $file ) {
		$target = $dir . '/' . $year . '-' . basename( $file['path'] );
		if ( file_exists( $target ) ) {
			continue;
		}
		if ( is_readable( $file['path'] ) && @copy( $file['path'], $target ) ) {
			$created++;
		}
	}
	return $created;
}

function cffdr_stream( string $key, bool $inline = false ): void {
	$file = cffdr_resolve_file_key( $key );
	if ( null === $file ) {
		wp_die( 'Unknown file.', 'Report', array( 'response' => 404 ) );
	}

	cffcr_send_file( $file, $inline );
}

/**
 * Windows client scripts shipped inside the plugin folder.
 *
 * @return array<string, array{path:string,name:string}>
 */
function cffdr_client_files(): array {
	return array(
		'bat' => array(
			'path' => __DIR__ . '/refresh-drinks-report.bat',
			'name' => 'refresh-drinks-report.bat',
		),
		'ps1' => array(
			'path' => __DIR__ . '/refresh-drinks-report.ps1',
			'name' => 'refresh-drinks-report.ps1',
		),
	);
}

/**
 * Serves a client script. The PowerShell copy has its site placeholder filled
 * in, so the download works on this site without editing.
 */
function cffdr_send_client_file( string $key ): void {
	$files = cffdr_client_files();
	if ( ! isset( $files[ $key ] ) ) {
		wp_die( 'Unknown script.', 'Drinks Report', array( 'response' => 404 ) );
	}

	$file = $files[ $key ];
	if ( ! is_readable( $file['path'] ) ) {
		wp_die( 'That script is missing from the plugin folder.', 'Drinks Report', array( 'response' => 404 ) );
	}

	$contents = (string) file_get_contents( $file['path'] );
	if ( 'ps1' === $key ) {
		$contents = str_replace( '{{SITE}}', home_url(), $contents );
	}

	nocache_headers();
	header( 'Content-Type: text/plain; charset=utf-8' );
	header( 'Content-Length: ' . strlen( $contents ) );
	header( 'Content-Disposition: attachment; filename="' . $file['name'] . '"' );
	header( 'X-Content-Type-Options: nosniff' );
	header( 'X-Robots-Tag: noindex, nofollow' );

	echo $contents; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- plain text download.
	exit;
}

function cffdr_money( $value ): float {
	$s = is_scalar( $value ) ? (string) $value : '';
	$s = str_replace( array( ',', ' ' ), '', $s );
	$s = preg_replace( '/[^0-9.\-]/', '', $s );
	if ( '' === $s || '-' === $s || '.' === $s ) {
		return 0.0;
	}
	return (float) $s;
}

function cffdr_money_text( float $value ): string {
	return number_format( $value, 2, '.', '' );
}

function cffdr_detail( array $entry, string $name ) {
	foreach ( (array) ( $entry['details'] ?? array() ) as $detail ) {
		if ( is_array( $detail ) && ( $detail['name'] ?? '' ) === $name ) {
			return $detail['value'] ?? '';
		}
	}
	return '';
}

/**
 * Line items from the form's auxiliary HTML table.
 *
 * @return array<int, array{product:string,qty:int,unit:float,total:float}>
 */
function cffdr_items_from_aux( string $html ): array {
	$items = array();

	if ( '' === $html || ! preg_match_all( '/<tr[^>]*>(.*?)<\/tr>/is', $html, $rows ) ) {
		return $items;
	}

	foreach ( $rows[1] as $row ) {
		if ( ! preg_match_all( '/<td[^>]*>(.*?)<\/td>/is', $row, $cells ) ) {
			continue;
		}

		$cells = $cells[1];
		if ( count( $cells ) < 4 ) {
			continue;
		}

		$product = cffcr_clean( $cells[0] );
		if ( '' === $product ) {
			continue;
		}

		$qty   = max( 1, (int) cffcr_clean( $cells[1] ) );
		$unit  = cffdr_money( cffcr_clean( $cells[2] ) );
		$total = cffdr_money( cffcr_clean( $cells[3] ) );

		if ( $total <= 0 && $unit > 0 ) {
			$total = $unit * $qty;
		}

		$items[] = array(
			'product' => $product,
			'qty'     => $qty,
			'unit'    => $unit,
			'total'   => $total,
		);
	}

	return $items;
}

/**
 * Line items from the beverage-options field ("Name - Â£30.00 (1)").
 *
 * @param mixed $value Array of option strings, or one concatenated string.
 * @return array<int, array{product:string,qty:int,unit:float,total:float}>
 */
function cffdr_items_from_options( $value ): array {
	$lines = is_array( $value ) ? $value : array( $value );
	$items = array();

	foreach ( $lines as $line ) {
		$text = cffcr_clean( $line );
		if ( '' === $text ) {
			continue;
		}

		if ( preg_match_all( '/(.+?)\s*-\s*\x{00A3}\s*([\d.,]+)\s*\((\d+)\)/u', $text, $matches, PREG_SET_ORDER ) ) {
			foreach ( $matches as $hit ) {
				$product = trim( $hit[1] );
				$unit    = cffdr_money( $hit[2] );
				$qty     = max( 1, (int) $hit[3] );

				$items[] = array(
					'product' => $product,
					'qty'     => $qty,
					'unit'    => $unit,
					'total'   => $unit * $qty,
				);
			}
			continue;
		}

		$items[] = array(
			'product' => $text,
			'qty'     => 1,
			'unit'    => 0.0,
			'total'   => 0.0,
		);
	}

	return $items;
}

/**
 * Pull the individual drinks out of a package description, e.g.
 * "Drinks Package One - 12 x Mixed Beers: Budweiser (4) Coors Light (4)"
 * becomes Budweiser x4, Coors Light x4 (multiplied by the line quantity).
 *
 * @return array<int, array{name:string,qty:int}>
 */
function cffdr_contents( string $product, int $qty ): array {
	$desc = preg_replace( '/\s*-\s*\x{00A3}\s*[\d.,]+\s*\(\d+\)\s*$/u', '', $product );
	$desc = trim( (string) $desc );
	$work = $desc;

	$colon = strrpos( $work, ': ' );
	if ( false !== $colon ) {
		$work = substr( $work, $colon + 2 );
	}

	$tokens = array();
	if ( preg_match_all( '/([^()]+?)\s*\((\d+)\)/u', $work, $matches, PREG_SET_ORDER ) ) {
		foreach ( $matches as $hit ) {
			$name = trim( $hit[1] );
			$name = preg_replace( '/^Drinks Package [A-Za-z0-9]+\s*-\s*/i', '', $name );
			$name = trim( (string) $name, " -:\t" );
			$name = preg_replace( '/\s+/u', ' ', (string) $name );

			$count = (int) $hit[2];
			if ( '' !== $name && $count > 0 ) {
				$tokens[] = array(
					'name' => $name,
					'qty'  => $count * $qty,
				);
			}
		}
	}

	if ( ! $tokens ) {
		$tokens[] = array(
			'name' => $desc,
			'qty'  => $qty,
		);
	}

	return $tokens;
}

/**
 * @return array{included:array,excluded:array}
 */
function cffdr_model( array $entries ): array {
	$exclude_ids = cffdr_exclude_ids();
	$included    = array();
	$excluded    = array();

	foreach ( $entries as $entry ) {
		$id = (int) ( $entry['id'] ?? 0 );

		$first   = cffcr_clean( (string) cffdr_detail( $entry, 'fieldname2' ) );
		$last    = cffcr_clean( (string) cffdr_detail( $entry, 'fieldname30' ) );
		$company = cffcr_clean( (string) cffdr_detail( $entry, 'fieldname3' ) );
		$email   = cffcr_clean( (string) cffdr_detail( $entry, 'fieldname4' ) );
		$phone   = cffcr_clean( (string) cffdr_detail( $entry, 'fieldname10' ) );
		$contact = trim( $first . ' ' . $last );

		if ( '' === $email && ! empty( $entry['email_address'] ) ) {
			$email = (string) $entry['email_address'];
		}

		$items = cffdr_items_from_aux( (string) cffdr_detail( $entry, 'fieldname38' ) );
		if ( ! $items ) {
			$options = cffdr_detail( $entry, 'fieldname20' );
			if ( ! $options ) {
				$options = cffdr_detail( $entry, 'fieldname32' );
			}
			$items = cffdr_items_from_options( $options );
		}

		$price       = cffdr_money( $entry['price'] ?? 0 );
		$items_total = 0.0;
		foreach ( $items as $item ) {
			$items_total += $item['total'];
		}
		$total = $price > 0 ? $price : $items_total;

		if ( ! $items ) {
			$items[] = array(
				'product' => 'Order total',
				'qty'     => 1,
				'unit'    => $total,
				'total'   => $total,
			);
		}

		$name = '' !== $company ? $company : ( '' !== $contact ? $contact : 'Entry ' . $id );

		if ( in_array( $id, $exclude_ids, true ) ) {
			$excluded[] = array(
				'id'      => $id,
				'company' => $name,
			);
			continue;
		}

		/* Relabel Beth Fox company. */
		foreach ( $guests as &$g ) {
			if ( 0 === strcasecmp( trim( (string) ( $g['name'] ?? '' ) ), 'Beth Fox' ) ) {
				$g['company'] = 'Presenter';
				$company = 'Presenter';
			}
			/* Relabel Anna/SLP College company. */
			if ( 0 === strcasecmp( trim( (string) ( $g['name'] ?? '' ) ), 'Anna' ) ) {
				$g['company'] = 'Kulture Projects / SLP College';
				$company = 'Kulture Projects / SLP College';
			}
			/* Relabel Kulture Projects company (except Kris Wright and Jordana Armstead). */
			if ( false !== stripos( (string) ( $g['company'] ?? '' ), 'Kulture Projects' ) || false !== stripos( (string) $company, 'Kulture Projects' ) ) {
				$gname = trim( (string) ( $g['name'] ?? '' ) );
				if ( 0 !== strcasecmp( trim( $gname ), 'Kris Wright' ) && 0 !== strcasecmp( trim( $gname ), 'Jordana Armstead' ) ) {
					$g['company'] = 'Kulture Projects / SLP College';
					if ( 0 === strcasecmp( trim( (string) ( $g['name'] ?? '' ) ), $gname ) ) {
						$company = 'Kulture Projects / SLP College';
					}
				}
			}
		}
		unset( $g );
		$included[] = array(
			'id'         => $id,
			'company'    => $company,
			'contact'    => $contact,
			'email'      => $email,
			'phone'      => $phone,
			'items'      => $items,
			'item_count' => (int) array_sum( array_column( $items, 'qty' ) ),
			'total'      => $total,
			'paid'       => 1 === (int) ( $entry['payment_status'] ?? 0 ),
			'submitted'  => isset( $entry['date'] ) ? (int) $entry['date'] : null,
		);
	}

	return array(
		'included' => $included,
		'excluded' => $excluded,
	);
}

function cffdr_context( array $entries, array $model ): array {
	$included = $model['included'];
	$packages = array();
	$drinks   = array();
	$items    = 0;
	$lines    = 0;
	$value    = 0.0;
	$paid     = 0;

	foreach ( $included as $entry ) {
		$items += $entry['item_count'];
		$lines += count( $entry['items'] );
		$value += $entry['total'];
		if ( $entry['paid'] ) {
			$paid++;
		}

		foreach ( $entry['items'] as $item ) {
			$key = strtolower( $item['product'] );
			if ( ! isset( $packages[ $key ] ) ) {
				$packages[ $key ] = array(
					'label' => $item['product'],
					'qty'   => 0,
					'value' => 0.0,
				);
			}
			$packages[ $key ]['qty']   += $item['qty'];
			$packages[ $key ]['value'] += $item['total'];

			foreach ( cffdr_contents( $item['product'], $item['qty'] ) as $token ) {
				$dkey = strtolower( $token['name'] );
				if ( ! isset( $drinks[ $dkey ] ) ) {
					$drinks[ $dkey ] = array(
						'label' => $token['name'],
						'qty'   => 0,
					);
				}
				$drinks[ $dkey ]['qty'] += $token['qty'];
			}
		}
	}

	$sort = static function ( array $rows ): array {
		usort(
			$rows,
			static function ( $a, $b ) {
				if ( $a['qty'] === $b['qty'] ) {
					return strcasecmp( $a['label'], $b['label'] );
				}
				return $b['qty'] <=> $a['qty'];
			}
		);
		return $rows;
	};

	$form_name = ! empty( $entries[0]['form_name'] ) ? (string) $entries[0]['form_name'] : 'Form ' . cffdr_form_id();

	return array(
		'form_id'       => cffdr_form_id(),
		'form_name'     => $form_name,
		'total_entries' => count( $entries ),
		'included'      => $included,
		'excluded'      => $model['excluded'],
		'bookings'      => count( $included ),
		'items'         => $items,
		'lines'         => $lines,
		'drinks'        => (int) array_sum( array_column( $drinks, 'qty' ) ),
		'value'         => $value,
		'paid'          => $paid,
		'package_rows'  => $sort( array_values( $packages ) ),
		'drink_rows'    => $sort( array_values( $drinks ) ),
		'stamp'         => wp_date( 'd M Y' ),
		'retrieved_at'  => wp_date( 'd M Y H:i' ),
	);
}

function cffdr_columns(): array {
	return array(
		'Company',
		'Contact',
		'Email',
		'Phone',
		'Product',
		'Qty',
		'Unit Price',
		'Line Total',
		'Booking Total',
		'Paid',
		'Submitted',
	);
}

function cffdr_rows( array $entries ): array {
	$rows = array();

	foreach ( $entries as $entry ) {
		$submitted = $entry['submitted'] ? wp_date( 'd M Y H:i', $entry['submitted'] ) : '';
		$first     = true;

		foreach ( $entry['items'] as $item ) {
			$rows[] = array(
				$entry['company'],
				$entry['contact'],
				$entry['email'],
				$entry['phone'],
				$item['product'],
				$item['qty'],
				cffdr_money_text( $item['unit'] ),
				cffdr_money_text( $item['total'] ),
				$first ? cffdr_money_text( $entry['total'] ) : '',
				$entry['paid'] ? 'Yes' : 'No',
				$submitted,
			);
			$first = false;
		}
	}

	return $rows;
}

function cffdr_order_columns(): array {
	return array(
		array( 'header' => 'Company', 'width' => 30 ),
		array( 'header' => 'Contact', 'width' => 22 ),
		array( 'header' => 'Email', 'width' => 34 ),
		array( 'header' => 'Phone', 'width' => 15 ),
		array( 'header' => 'Product', 'width' => 60 ),
		array( 'header' => 'Qty', 'width' => 8 ),
		array( 'header' => 'Unit Price', 'width' => 12 ),
		array( 'header' => 'Line Total', 'width' => 12 ),
		array( 'header' => 'Booking Total', 'width' => 14 ),
		array( 'header' => 'Paid', 'width' => 8 ),
		array( 'header' => 'Submitted', 'width' => 18 ),
	);
}

function cffdr_order_rows( array $entries ): array {
	$rows = array();

	foreach ( $entries as $entry ) {
		$submitted = $entry['submitted'] ? wp_date( 'd M Y H:i', $entry['submitted'] ) : '';
		$style     = $entry['paid'] ? 0 : 2;
		$first     = true;

		foreach ( $entry['items'] as $item ) {
			$rows[] = array(
				cffcr_cell( $entry['company'], false, $style ),
				cffcr_cell( $entry['contact'], false, $style ),
				cffcr_cell( $entry['email'], false, $style ),
				cffcr_cell( $entry['phone'], false, $style ),
				cffcr_cell( $item['product'], false, $style ),
				cffcr_cell( $item['qty'], true, $style ),
				cffcr_cell( cffdr_money_text( $item['unit'] ), true, $style ),
				cffcr_cell( cffdr_money_text( $item['total'] ), true, $style ),
				cffcr_cell( $first ? cffdr_money_text( $entry['total'] ) : '', true, $style ),
				cffcr_cell( $entry['paid'] ? 'Yes' : 'No', false, $style ),
				cffcr_cell( $submitted, false, $style ),
			);
			$first = false;
		}
	}

	return $rows;
}

function cffdr_booking_rows( array $entries ): array {
	$rows = array();

	foreach ( $entries as $entry ) {
		$style     = $entry['paid'] ? 0 : 2;
		$submitted = $entry['submitted'] ? wp_date( 'd M Y H:i', $entry['submitted'] ) : '';

		$rows[] = array(
			cffcr_cell( $entry['company'], false, $style ),
			cffcr_cell( $entry['contact'], false, $style ),
			cffcr_cell( $entry['email'], false, $style ),
			cffcr_cell( $entry['phone'], false, $style ),
			cffcr_cell( $entry['item_count'], true, $style ),
			cffcr_cell( cffdr_money_text( $entry['total'] ), true, $style ),
			cffcr_cell( $entry['paid'] ? 'Yes' : 'No', false, $style ),
			cffcr_cell( $submitted, false, $style ),
		);
	}

	return $rows;
}

function cffdr_html( array $ctx, array $changed ): string {
	$e   = static fn( $value ) => esc_html( (string) $value );
	$m   = static fn( $value ) => '&pound;' . number_format( (float) $value, 2 );
	$out = array();
	$add = static function ( $line ) use ( &$out ) {
		$out[] = $line;
	};

	$bookings = (int) $ctx['bookings'];
	$items    = (int) $ctx['items'];
	$value    = (float) $ctx['value'];
	$paid     = (int) $ctx['paid'];
	$stamp    = $ctx['stamp'];
	$avg      = $bookings > 0 ? $value / $bookings : 0.0;

	/* hero */
	$add( '  <header class="hero">' );
	$add( '    <p class="eyebrow">Form ' . (int) $ctx['form_id'] . ' &middot; Drinks orders</p>' );
	$add( '    <h1>' . $e( $ctx['form_name'] ) . '</h1>' );
	$add( '    <p class="sub">Drinks summary for the Awards Ceremony. One row per item ordered, generated from Calculated Fields Form submissions on ' . $e( $stamp ) . '.</p>' );
	$add( '    <div class="chiprow">' );
	$add( '      <span class="chip"><span class="dot"></span> Reporting date <b>' . $e( $stamp ) . '</b></span>' );
	$add( '      <span class="chip"><b>' . $bookings . '</b> bookings</span>' );
	$add( '      <span class="chip"><b>' . (int) $ctx['drinks'] . '</b> drinks</span>' );
	$add( '      <span class="chip">Total <b>' . $m( $value ) . '</b></span>' );
	if ( $paid > 0 ) {
		$add( '      <span class="chip"><b>' . $paid . '</b> paid</span>' );
	}
	$add( '    </div>' );
	$add( '  </header>' );
	$add( '' );

	/* kpis */
	$add( '  <div class="kpis">' );
	$add( '    <div class="kpi">' );
	$add( '      <p class="label">Bookings</p>' );
	$add( '      <div class="value">' . $bookings . '</div>' );
	$add( '      <p class="note">' . $bookings . ' compan' . ( 1 === $bookings ? 'y' : 'ies' ) . ' ordered drinks</p>' );
	$add( '    </div>' );
	$add( '    <div class="kpi">' );
	$add( '      <p class="label">Drinks counted</p>' );
	$add( '      <div class="value">' . (int) $ctx['drinks'] . '</div>' );
	$add( '      <p class="note">Across ' . (int) $ctx['lines'] . ' order line' . ( 1 === (int) $ctx['lines'] ? '' : 's' ) . '</p>' );
	$add( '    </div>' );
	$add( '    <div class="kpi">' );
	$add( '      <p class="label">Total value</p>' );
	$add( '      <div class="value">' . $m( $value ) . '</div>' );
	$add( '      <p class="note">' . $paid . ' of ' . $bookings . ' marked paid</p>' );
	$add( '    </div>' );
	$add( '    <div class="kpi' . ( 0.0 === $avg ? ' ok' : '' ) . '">' );
	$add( '      <p class="label">Average order</p>' );
	$add( '      <div class="value">' . $m( $avg ) . '</div>' );
	$add( '      <p class="note">Per booking</p>' );
	$add( '    </div>' );
	$add( '    <div class="kpi' . ( 0 === $ctx['paid_count'] ? ' ok' : '' ) . '">' );
	$add( '      <p class="label">Paid bookings</p>' );
	$add( '      <div class="value">' . $ctx['paid_count'] . '</div>' );
	$add( '      <p class="note">' . $ctx['paid_count'] . ' of ' . $count . ' entries marked paid</p>' );
	$add( '    </div>' );
	$add( '  </div>' );
	$add( '' );

	/* totals */
	$add( '  <section>' );
	$add( '    <h2>Order totals <span>&mdash; ' . $bookings . ' bookings, ' . (int) $ctx['drinks'] . ' drinks</span></h2>' );
	$add( '    <div class="tallies">' );

	$add( '      <div class="panel">' );
	$add( '        <h3>Packages ordered <em>' . (int) $ctx['lines'] . ' lines</em></h3>' );

	$max = 0;
	foreach ( $ctx['package_rows'] as $row ) {
		$max = max( $max, (int) $row['qty'] );
	}
	foreach ( $ctx['package_rows'] as $row ) {
		$pct = $max > 0 ? round( ( (int) $row['qty'] / $max ) * 100, 1 ) : 0;
		$add( '        <div class="bar-row">' );
		$add( '          <div class="bar-top"><span>' . $e( $row['label'] ) . '</span><span class="n"><b>' . (int) $row['qty'] . '</b> &middot; ' . $m( $row['value'] ) . '</span></div>' );
		$add( '          <div class="track"><div class="fill" style="width:' . $pct . '%"></div></div>' );
		$add( '        </div>' );
	}
	$add( '      </div>' );

	$add( '      <div class="panel">' );
	$add( '        <h3>Drinks included <em>' . (int) array_sum( array_column( $ctx['drink_rows'], 'qty' ) ) . ' items</em></h3>' );

	$maxd = 0;
	foreach ( $ctx['drink_rows'] as $row ) {
		$maxd = max( $maxd, (int) $row['qty'] );
	}
	foreach ( $ctx['drink_rows'] as $row ) {
		$pct = $maxd > 0 ? round( ( (int) $row['qty'] / $maxd ) * 100, 1 ) : 0;
		$add( '        <div class="bar-row">' );
		$add( '          <div class="bar-top"><span>' . $e( $row['label'] ) . '</span><span class="n"><b>' . (int) $row['qty'] . '</b></span></div>' );
		$add( '          <div class="track"><div class="fill" style="width:' . $pct . '%"></div></div>' );
		$add( '        </div>' );
	}
	$add( '        <p class="note">Counted from the package descriptions on the form.</p>' );
	$add( '      </div>' );

	$add( '    </div>' );
	$add( '  </section>' );
	$add( '' );

	/* bookings */
	$add( '  <section>' );
	$add( '    <h2>Bookings <span>&mdash; ' . $bookings . ' orders</span></h2>' );
	$add( '    <div class="entries">' );

	foreach ( $ctx['included'] as $entry ) {
		$add( '      <article class="entry">' );
		$add( '        <div class="entry-head">' );
		$add( '          <div>' );
		$add( '            <div class="name">' . $e( $entry['company'] ) . '</div>' );

		$bits = array();
		if ( '' !== $entry['contact'] ) {
			$bits[] = $e( $entry['contact'] );
		}
		if ( '' !== $entry['email'] ) {
			$bits[] = $e( $entry['email'] );
		}
		if ( '' !== $entry['phone'] ) {
			$bits[] = $e( $entry['phone'] );
		}
		if ( $bits ) {
			$add( '            <div class="mail">' . implode( ' &middot; ', $bits ) . '</div>' );
		}

		$add( '          </div>' );
		$add( '          <div class="spacer"></div>' );

		$add( '          <span class="pill">' . (int) $entry['item_count'] . ' line' . ( 1 === (int) $entry['item_count'] ? '' : 's' ) . '</span>' );
		$add( '          <span class="pill">' . $m( $entry['total'] ) . '</span>' );
		if ( $entry['paid'] ) {
			$add( '          <span class="pill">Paid</span>' );
		} else {
			$add( '          <span class="pill flag">Unpaid</span>' );
		}
		if ( $entry['submitted'] ) {
			$add( '          <span class="pill">' . $e( wp_date( 'd M Y H:i', $entry['submitted'] ) ) . '</span>' );
		}

		$add( '        </div>' );
		$add( '        <table>' );
		$add( '          <thead><tr><th>Item</th><th class="num">Qty</th><th class="num">Unit</th><th class="num">Total</th></tr></thead>' );
		$add( '          <tbody>' );

		foreach ( $entry['items'] as $item ) {
			$add( '            <tr><td>' . $e( $item['product'] ) . '</td><td class="num">' . (int) $item['qty'] . '</td><td class="num">' . $m( $item['unit'] ) . '</td><td class="num">' . $m( $item['total'] ) . '</td></tr>' );
		}

		$add( '            <tr class="entry-total"><td colspan="3">Booking total</td><td class="num">' . $m( $entry['total'] ) . '</td></tr>' );
		$add( '          </tbody>' );
		$add( '        </table>' );
		$add( '      </article>' );
	}

	$add( '    </div>' );
	$add( '  </section>' );
	$add( '' );

	/* footer */
	$add( '  <footer>' );
	$add( '    <strong>Source &amp; caveats</strong>' );
	$add( '    <ul>' );
	$add( '      <li>Source: Calculated Fields Form, form ' . (int) $ctx['form_id'] . ' &mdash; ' . (int) $ctx['total_entries'] . ' entries retrieved at ' . $e( $ctx['retrieved_at'] ) . '.</li>' );

	if ( $ctx['excluded'] ) {
		$list = array();
		foreach ( $ctx['excluded'] as $item ) {
			$list[] = $item['id'] . ' (' . $item['company'] . ')';
		}
		$add( '      <li>Excluded entries: ' . $e( implode( ', ', $list ) ) . '. These still exist in WordPress; remove them in the forms admin if they are no longer wanted.</li>' );
	}

	$unpaid = $bookings - $paid;
	if ( $unpaid > 0 ) {
		$add( '      <li>' . $unpaid . ' of ' . $bookings . ' bookings are marked unpaid.</li>' );
	}

	$add( '      <li>Drink counts under &ldquo;Drinks included&rdquo; are read from the package names on each order; check them against the supplier before ordering.</li>' );
	$add( '      <li>Totals use the prices stored with each submission; they are not recalculated from a price list.</li>' );
	$add( '      <li>Generated by the Event Reports plugin. Use <em>Refresh now</em> in WordPress admin to update these figures.</li>' );
	$add( '    </ul>' );
	$add( '  </footer>' );

	$body = implode( "\r\n", $out );

	$template_path = __DIR__ . '/report-template.html';
	if ( ! is_readable( $template_path ) ) {
		throw new Exception( 'Report template missing from the plugin folder.' );
	}

	$template = (string) file_get_contents( $template_path );
	return str_replace( array( '{{TITLE}}', '{{SECTION}}', '{{BODY}}' ), array( esc_html( $ctx['form_name'] ), 'Drinks Report', $body ), $template );
}

/**
 * @return array|WP_Error
 */
function cffdr_generate( string $archive_year = '2026' ) {
	$form_id = cffdr_form_id();
	$entries = cffcr_fetch_entries( $form_id );

	if ( is_wp_error( $entries ) ) {
		return $entries;
	}

	if ( empty( $entries ) ) {
		return new WP_Error( 'cffdr_no_entries', 'No entries were returned for form ' . $form_id . '.' );
	}

	$model    = cffdr_model( $entries );
	$included = $model['included'];
	$ctx      = cffdr_context( $entries, $model );

	$state = get_option( CFFDR_OPT_STATE, array() );
	$known = ( is_array( $state ) && isset( $state['sigs'] ) && is_array( $state['sigs'] ) ) ? $state['sigs'] : array();

	$first_run   = empty( $known );
	$current     = array();
	$new_ids     = array();
	$updated_ids = array();

	foreach ( $entries as $entry ) {
		$key             = (string) $entry['id'];
		$signature       = cffcr_signature( $entry );
		$current[ $key ] = $signature;

		if ( ! isset( $known[ $key ] ) ) {
			$new_ids[] = $key;
		} elseif ( $known[ $key ] !== $signature ) {
			$updated_ids[] = $key;
		}
	}

	$removed_ids = array_values( array_diff( array_keys( $known ), array_keys( $current ) ) );
	$changed_ids = array_merge( $new_ids, $updated_ids );

	$changed = array();
	if ( ! $first_run ) {
		foreach ( $included as $entry ) {
			if ( in_array( (string) $entry['id'], $changed_ids, true ) ) {
				$changed[] = $entry;
			}
		}
	}

	$files    = cffdr_files();
	$warnings = array();

	try {
		cffcr_write_file( $files['csv']['path'], cffcr_csv( cffdr_rows( $included ), cffdr_columns() ) );
	} catch ( Exception $e ) {
		return new WP_Error( 'cffdr_write_failed', $e->getMessage() );
	}

	$package_columns = array(
		array( 'header' => 'Package', 'width' => 62 ),
		array( 'header' => 'Qty', 'width' => 9 ),
		array( 'header' => 'Value', 'width' => 12 ),
	);

	$package_rows = array();
	foreach ( $ctx['package_rows'] as $row ) {
		$package_rows[] = array(
			cffcr_cell( $row['label'] ),
			cffcr_cell( $row['qty'], true ),
			cffcr_cell( cffdr_money_text( $row['value'] ), true ),
		);
	}

	$drink_columns = array(
		array( 'header' => 'Drink', 'width' => 62 ),
		array( 'header' => 'Qty', 'width' => 9 ),
	);

	$drink_rows = array();
	foreach ( $ctx['drink_rows'] as $row ) {
		$drink_rows[] = array(
			cffcr_cell( $row['label'] ),
			cffcr_cell( $row['qty'], true ),
		);
	}

	$booking_columns = array(
		array( 'header' => 'Company', 'width' => 30 ),
		array( 'header' => 'Contact', 'width' => 22 ),
		array( 'header' => 'Email', 'width' => 34 ),
		array( 'header' => 'Phone', 'width' => 15 ),
		array( 'header' => 'Items', 'width' => 8 ),
		array( 'header' => 'Total', 'width' => 11 ),
		array( 'header' => 'Paid', 'width' => 7 ),
		array( 'header' => 'Submitted', 'width' => 18 ),
	);

	try {
		cffcr_write_xlsx(
			$files['xlsx']['path'],
			array(
				array(
					'name'    => 'Orders',
					'columns' => cffdr_order_columns(),
					'rows'    => cffdr_order_rows( $included ),
					'filter'  => true,
				),
				array(
					'name'    => 'Package totals',
					'columns' => $package_columns,
					'rows'    => $package_rows,
					'filter'  => false,
				),
				array(
					'name'    => 'Drink tally',
					'columns' => $drink_columns,
					'rows'    => $drink_rows,
					'filter'  => false,
				),
				array(
					'name'    => 'Bookings',
					'columns' => $booking_columns,
					'rows'    => cffdr_booking_rows( $included ),
					'filter'  => true,
				),
			)
		);
	} catch ( Exception $e ) {
		$warnings[] = 'Excel workbook not written: ' . $e->getMessage();
	}

	$recent_rows = cffdr_rows( $changed );
	try {
		cffcr_write_file( $files['recent-csv']['path'], cffcr_csv( $recent_rows, cffdr_columns() ) );
	} catch ( Exception $e ) {
		return new WP_Error( 'cffdr_write_failed', $e->getMessage() );
	}

	try {
		cffcr_write_xlsx(
			$files['recent-xlsx']['path'],
			array(
				array(
					'name'    => 'Recent additions',
					'columns' => cffdr_order_columns(),
					'rows'    => cffdr_order_rows( $changed ),
					'filter'  => true,
				),
			)
		);
	} catch ( Exception $e ) {
		$warnings[] = 'Recent additions workbook not written: ' . $e->getMessage();
	}

	try {
		cffcr_write_file( $files['report']['path'], cffdr_html( $ctx, $changed ) );
	} catch ( Exception $e ) {
		return new WP_Error( 'cffdr_write_failed', $e->getMessage() );
	}

	cffdr_create_archive_snapshot( cffdr_archive_year( $archive_year ) );

	update_option(
		CFFDR_OPT_STATE,
		array(
			'form_id' => $form_id,
			'updated' => current_time( 'mysql' ),
			'sigs'    => $current,
		),
		false
	);

	$summary = array(
		'time'        => current_time( 'mysql' ),
		'form_id'     => $form_id,
		'form_name'   => $ctx['form_name'],
		'total'       => $ctx['total_entries'],
		'bookings'    => count( $included ),
		'excluded'    => count( $model['excluded'] ),
		'items'       => $ctx['items'],
		'lines'       => $ctx['lines'],
		'drinks'      => $ctx['drinks'],
		'value'       => $ctx['value'],
		'paid'        => $ctx['paid'],
		'first_run'   => $first_run,
		'new'         => count( $new_ids ),
		'updated'     => count( $updated_ids ),
		'removed'     => count( $removed_ids ),
		'recent_rows' => count( $recent_rows ),
		'warnings'    => $warnings,
		'recent'      => array_map(
			static function ( $row ) {
				return array(
					'company' => $row[0],
					'product' => $row[4],
					'qty'     => $row[5],
					'total'   => $row[7],
				);
			},
			array_slice( $recent_rows, 0, 25 )
		),
	);

	update_option( CFFDR_OPT_LAST, $summary, false );

	return $summary;
}

/* -------------------------------------------------------------------------
 * Drinks admin
 * ---------------------------------------------------------------------- */

add_action(
	'admin_menu',
	static function () {
		add_menu_page(
			'Drinks Report',
			'Drinks Report',
			'manage_options',
			CFFDR_SLUG,
			'cffdr_render_page',
			CFFDR_ICON,
			27
		);
	}
);

/*
 * Keep Drinks Report immediately below Catering Report. Menu positions 26 and
 * 27 usually do this on their own, but another plugin can register a menu at a
 * position in between; this enforces the order regardless.
 */
add_filter( 'custom_menu_order', '__return_true' );
add_filter(
	'menu_order',
	static function ( $order ) {
		if (
			! in_array( CFFCR_SLUG, $order, true )
			|| ! in_array( CFFDR_SLUG, $order, true )
		) {
			return $order;
		}

		$order = array_values( array_diff( $order, array( CFFDR_SLUG ) ) );
		$at    = array_search( CFFCR_SLUG, $order, true );

		array_splice( $order, (int) $at + 1, 0, array( CFFDR_SLUG ) );

		// Keep Tickets Report immediately below Drinks Report.
		if ( in_array( CFFTCK_SLUG, $order, true ) ) {
			$order = array_values( array_diff( $order, array( CFFTCK_SLUG ) ) );
			$at    = array_search( CFFDR_SLUG, $order, true );
			if ( false !== $at ) {
				array_splice( $order, (int) $at + 1, 0, array( CFFTCK_SLUG ) );
			}
		}

		// Keep Sponsorship Report immediately below Ticket Report.
		if ( in_array( CFFSP_SLUG, $order, true ) ) {
			$order = array_values( array_diff( $order, array( CFFSP_SLUG ) ) );
			$at    = array_search( CFFTCK_SLUG, $order, true );
			if ( false !== $at ) {
				array_splice( $order, (int) $at + 1, 0, array( CFFSP_SLUG ) );
			}
		}

		// Keep Award Contenders Report immediately below Sponsorship Report.
		$acr_slug = defined( 'CFFAC_SLUG' ) ? CFFAC_SLUG : 'cff-award-contender-report';
		if ( in_array( $acr_slug, $order, true ) ) {
			$order = array_values( array_diff( $order, array( $acr_slug ) ) );
			$at    = array_search( CFFSP_SLUG, $order, true );
			if ( false !== $at ) {
				array_splice( $order, (int) $at + 1, 0, array( $acr_slug ) );
			}
		}

		// Move CFF menu to just above Contact, and Forms menu to just before Catering Report.
		$cff_slug     = null;
		$contact_slug = null;
		if ( isset( $GLOBALS['menu'] ) && is_array( $GLOBALS['menu'] ) ) {
			foreach ( $GLOBALS['menu'] as $menu_item ) {
				if ( ! is_array( $menu_item ) ) {
					continue;
				}
				$menu_slug  = $menu_item[2] ?? '';
				$menu_title = trim( preg_replace( '/\s+/u', ' ', html_entity_decode( wp_strip_all_tags( (string) ( $menu_item[0] ?? '' ) ), ENT_QUOTES, 'UTF-8' ) ) );
				if ( ! is_string( $menu_slug ) || '' === $menu_slug ) {
					continue;
				}
				if ( null === $cff_slug && false !== stripos( $menu_title, 'Calculated Fields Form' ) ) {
					$cff_slug = $menu_slug;
				}
				if ( null === $contact_slug && ( false !== stripos( $menu_slug, 'wpcf7' ) || false !== stripos( $menu_slug, 'contact-form-7' ) || preg_match( '/^Contact(?:\s+\d+)?$/i', $menu_title ) ) ) {
					$contact_slug = $menu_slug;
				}
			}
		}
		if ( null === $contact_slug ) {
			foreach ( $order as $s ) {
				if ( is_string( $s ) && ( false !== stripos( $s, 'wpcf7' ) || false !== stripos( $s, 'contact-form-7' ) ) ) {
					$contact_slug = $s;
					break;
				}
			}
		}
		if ( null === $cff_slug ) {
			$own_slugs = array( CFFCR_SLUG, CFFDR_SLUG, CFFTCK_SLUG, CFFSP_SLUG, CFFAC_SLUG, 'cff-winner-graphics', 'winner-graphics' );
			foreach ( array( 'calculatedfields', 'calculated-fields', 'calculated_fields', 'cff' ) as $needle ) {
				foreach ( $order as $s ) {
					if ( is_string( $s ) && false !== stripos( $s, $needle ) && ! in_array( $s, $own_slugs, true ) && false === stripos( $s, 'cff-catering' ) && false === stripos( $s, 'cff-drinks' ) && false === stripos( $s, 'cff-tickets' ) && false === stripos( $s, 'cff-sponsorship' ) && false === stripos( $s, 'cff-award' ) && false === stripos( $s, 'winner-graphics' ) ) {
						$cff_slug = $s;
						break 2;
					}
				}
			}
		}
		$forms_slug = 'gf_edit_forms';
		if ( $cff_slug && $contact_slug && $contact_slug !== $cff_slug ) {
			$order = array_values( array_diff( $order, array( $cff_slug ) ) );
			$at    = array_search( $contact_slug, $order, true );
			if ( false !== $at ) {
				array_splice( $order, (int) $at, 0, array( $cff_slug ) );
			}
		} elseif ( $cff_slug && in_array( CFFCR_SLUG, $order, true ) ) {
			$order = array_values( array_diff( $order, array( $cff_slug ) ) );
			$at    = array_search( CFFCR_SLUG, $order, true );
			if ( false !== $at ) {
				array_splice( $order, (int) $at, 0, array( $cff_slug ) );
			}
		}
		if ( in_array( $forms_slug, $order, true ) && in_array( CFFCR_SLUG, $order, true ) ) {
			$order = array_values( array_diff( $order, array( $forms_slug ) ) );
			$at    = array_search( CFFCR_SLUG, $order, true );
			if ( false !== $at ) {
				array_splice( $order, (int) $at, 0, array( $forms_slug ) );
			}
		}

		// Keep the Plugins menu immediately below the Award Contenders Report.
		$plugins_slug = 'plugins.php';
		if ( in_array( $plugins_slug, $order, true ) && in_array( $acr_slug, $order, true ) ) {
			$order = array_values( array_diff( $order, array( $plugins_slug ) ) );
			$at    = array_search( $acr_slug, $order, true );
			if ( false !== $at ) {
				array_splice( $order, (int) $at + 1, 0, array( $plugins_slug ) );
			}
		}



		return $order;
	},
	999
);

/*
 * One-time patch for WPCode snippet 42122, which outputs the Wipedown
 * Results form links: rename “wipedown form 4/7” labels inside the snippet
 * code itself. Runs once (guarded by an option) for an administrator.
 */
add_action(
	'admin_init',
	static function () {
		if ( get_option( 'cffcr_wipedown_snippet_fixed' ) ) {
			return;
		}
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$post = get_post( 42122 );
		if ( ! $post || 'post' !== $post->post_type && 'wpcode' !== $post->post_type ) {
			update_option( 'cffcr_wipedown_snippet_fixed', 1, false );
			return;
		}
		$content = (string) $post->post_content;
		$new     = preg_replace( '/wipedown[\s_-]*form[\s_-]*4(?![\s_-]*-)/i', 'Wipedown Form 4 - All Nomination Entries', $content );
		$new     = preg_replace( '/wipedown[\s_-]*form[\s_-]*7(?![\s_-]*-)/i', 'Wipedown Form 7 - Supplier Choice Entries', $new );
		if ( is_string( $new ) && $new !== $content ) {
			wp_update_post(
				array(
					'ID'           => 42122,
					'post_content' => $new,
				)
			);
		}
		update_option( 'cffcr_wipedown_snippet_fixed', 1, false );
	}
);

/* One-time removal of the Archive ID 10 export files (working copies and
 * archived YYYY- copies) created for the removed Archive ID 10 page. */
add_action(
	'admin_init',
	static function () {
		if ( get_option( 'cffdr10_archive_removed_v535' ) ) {
			return;
		}
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$base = cffcr_base_dir();
		foreach ( array( 'calculated-fields-id-10-entries.csv', 'calculated-fields-id-10-entries.xlsx', 'calculated-fields-id-10-displayed.html', 'calculated-fields-id-10-displayed.csv', 'calculated-fields-id-10-displayed.xlsx' ) as $cffdr10_name ) {
			$cffdr10_path = $base . '/' . $cffdr10_name;
			if ( is_file( $cffdr10_path ) ) {
				@unlink( $cffdr10_path );
			}
		}
		$cffdr10_dir = $base . '/archive-calculated-fields-id-10';
		if ( is_dir( $cffdr10_dir ) ) {
			$cffdr10_names = scandir( $cffdr10_dir );
			if ( is_array( $cffdr10_names ) ) {
				foreach ( $cffdr10_names as $cffdr10_name ) {
					if ( 'index.php' === $cffdr10_name ) {
						continue;
					}
					$cffdr10_path = $cffdr10_dir . '/' . $cffdr10_name;
					if ( is_file( $cffdr10_path ) ) {
						@unlink( $cffdr10_path );
					}
				}
			}
		}
		update_option( 'cffdr10_archive_removed_v535', 1, false );
	}
);

function cffdr10_posts_table(): ?string {
	global $wpdb;
	$table = $wpdb->prefix . 'cp_calculated_fields_form_posts';
	$found = $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table ) );
	return $found === $table ? $table : null;
}

function cffdr10_form_counts(): array {
	global $wpdb;
	$counts = array( 10 => 0, 16 => 0 );
	$table  = cffdr10_posts_table();
	if ( null === $table ) {
		return $counts;
	}
	$rows = $wpdb->get_results( "SELECT formid, COUNT(*) AS n FROM `{$table}` WHERE formid IN (10,16) GROUP BY formid", ARRAY_A );
	if ( is_array( $rows ) ) {
		foreach ( $rows as $row ) {
			$counts[ (int) ( $row['formid'] ?? 0 ) ] = (int) ( $row['n'] ?? 0 );
		}
	}
	return $counts;
}

function cffdr10_forms_list(): array {
	global $wpdb;
	$table = $wpdb->prefix . 'cp_calculated_fields_form_settings';
	if ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table ) ) !== $table ) {
		return array();
	}
	$rows = $wpdb->get_results( "SELECT id, form_name FROM `{$table}` ORDER BY id ASC", ARRAY_A );
	$forms = array();
	if ( is_array( $rows ) ) {
		foreach ( $rows as $row ) {
			$forms[ (int) ( $row['id'] ?? 0 ) ] = (string) ( $row['form_name'] ?? '' );
		}
	}
	return $forms;
}

function cffdr10_form_field_names( int $form_id ): array {
	global $wpdb;
	$table = $wpdb->prefix . 'cp_calculated_fields_form_settings';
	if ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table ) ) !== $table ) {
		return array();
	}
	$structure = (string) $wpdb->get_var( $wpdb->prepare( "SELECT form_structure FROM `{$table}` WHERE id = %d", $form_id ) );
	$decoded   = json_decode( $structure, true );
	if ( ! is_array( $decoded ) ) {
		$maybe   = @unserialize( $structure );
		$decoded = is_array( $maybe ) ? $maybe : array();
	}
	$raw_fields = array();
	if ( isset( $decoded[0] ) && is_array( $decoded[0] ) ) {
		$raw_fields = $decoded[0];
	} elseif ( isset( $decoded['fields'] ) && is_array( $decoded['fields'] ) ) {
		$raw_fields = $decoded['fields'];
	}
	$names = array();
	foreach ( $raw_fields as $field ) {
		if ( is_array( $field ) && ! empty( $field['name'] ) ) {
			$names[] = (string) $field['name'];
		}
	}
	$names = array_values( array_unique( $names ) );
	usort( $names, 'strnatcmp' );
	return $names;
}

function cffdr10_parse_field39_value( $data ) {
	$data = (string) $data;
	if ( '' === $data ) {
		return null;
	}
	$decoded = @unserialize( $data );
	if ( is_array( $decoded ) ) {
		if ( array_key_exists( 'fieldname39', $decoded ) ) {
			return $decoded['fieldname39'];
		}
		foreach ( $decoded as $nested ) {
			if ( is_array( $nested ) && array_key_exists( 'fieldname39', $nested ) ) {
				return $nested['fieldname39'];
			}
		}
	}
	$json = json_decode( $data, true );
	if ( is_array( $json ) ) {
		if ( array_key_exists( 'fieldname39', $json ) ) {
			return $json['fieldname39'];
		}
		foreach ( $json as $nested ) {
			if ( is_array( $nested ) && array_key_exists( 'fieldname39', $nested ) ) {
				return $nested['fieldname39'];
			}
		}
	}
	if ( preg_match( '/s:11:"fieldname39";s:\d+:"((?:[^"\\\\]|\\\\.)*)";/', $data, $m ) ) {
		return stripcslashes( $m[1] );
	}
	if ( preg_match( '/"fieldname39"\s*:\s*"((?:[^"\\\\]|\\\\.)*)"/', $data, $m ) ) {
		return stripcslashes( $m[1] );
	}
	if ( preg_match( '/(?:^|[\n;])\s*fieldname39\s*[=:]\s*([^\n;\r]*)/', $data, $m ) ) {
		return trim( $m[1] );
	}
	return null;
}

function cffdr10_form10_field39_data(): array {
	$result = array(
		'label'  => 'fieldname39',
		'values' => array(),
	);
	global $wpdb;
	$table = cffdr10_posts_table();
	if ( null === $table ) {
		return $result;
	}
	$settings = $wpdb->prefix . 'cp_calculated_fields_form_settings';
	if ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $settings ) ) === $settings ) {
		$structure = (string) $wpdb->get_var( $wpdb->prepare( "SELECT form_structure FROM `{$settings}` WHERE id = %d", 10 ) );
		$decoded   = json_decode( $structure, true );
		if ( ! is_array( $decoded ) ) {
			$maybe   = @unserialize( $structure );
			$decoded = is_array( $maybe ) ? $maybe : array();
		}
		$raw_fields = array();
		if ( isset( $decoded[0] ) && is_array( $decoded[0] ) ) {
			$raw_fields = $decoded[0];
		} elseif ( isset( $decoded['fields'] ) && is_array( $decoded['fields'] ) ) {
			$raw_fields = $decoded['fields'];
		}
		foreach ( $raw_fields as $field ) {
			if ( ! is_array( $field ) || ( $field['name'] ?? '' ) !== 'fieldname39' ) {
				continue;
			}
			foreach ( array( 'labeltext', 'label', 'title', 'caption', 'text' ) as $key ) {
				if ( ! empty( $field[ $key ] ) && is_string( $field[ $key ] ) ) {
					$result['label'] = trim( strip_tags( $field[ $key ] ) );
					break 2;
				}
			}
		}
	}
	$rows = $wpdb->get_results( "SELECT id, data FROM `{$table}` WHERE formid = 10 ORDER BY id ASC", ARRAY_A );
	if ( is_array( $rows ) ) {
		foreach ( $rows as $row ) {
			$value = cffdr10_parse_field39_value( $row['data'] ?? '' );
			if ( is_array( $value ) ) {
				$parts = array();
				foreach ( $value as $part ) {
					if ( is_scalar( $part ) ) {
						$parts[] = (string) $part;
					}
				}
				$value = implode( ', ', $parts );
			}
			if ( is_scalar( $value ) && '' !== trim( (string) $value ) ) {
				$result['values'][ (int) ( $row['id'] ?? 0 ) ] = trim( (string) $value );
			}
		}
	}
	return $result;
}

function cffdr10_all_form_counts(): array {
	global $wpdb;
	$counts = array();
	$table  = cffdr10_posts_table();
	if ( null === $table ) {
		return $counts;
	}
	$rows = $wpdb->get_results( "SELECT formid, COUNT(*) AS n FROM `{$table}` GROUP BY formid", ARRAY_A );
	if ( is_array( $rows ) ) {
		foreach ( $rows as $row ) {
			$counts[ (int) ( $row['formid'] ?? 0 ) ] = (int) ( $row['n'] ?? 0 );
		}
	}
	return $counts;
}

function cffdr10_copy_records( int $source_id, int $target_id ) {
	global $wpdb;
	$table = cffdr10_posts_table();
	if ( null === $table ) {
		return new WP_Error( 'cffdr10_no_table', 'Calculated Fields Form submissions table not found.' );
	}
	if ( $source_id === $target_id ) {
		return new WP_Error( 'cffdr10_same_form', 'Source and target forms must be different.' );
	}

	$forms = cffdr10_forms_list();
	if ( ! isset( $forms[ $source_id ] ) || ! isset( $forms[ $target_id ] ) ) {
		return new WP_Error( 'cffdr10_no_form', 'Source or target form not found.' );
	}

	$source_fields = cffdr10_form_field_names( $source_id );
	$target_fields = cffdr10_form_field_names( $target_id );
	$missing_in_target = array_values( array_diff( $source_fields, $target_fields ) );
	$missing_in_source = array_values( array_diff( $target_fields, $source_fields ) );
	if ( ! empty( $missing_in_target ) || ! empty( $missing_in_source ) ) {
		$details = array();
		if ( ! empty( $missing_in_target ) ) {
			$details[] = 'fields only in source: ' . implode( ', ', $missing_in_target );
		}
		if ( ! empty( $missing_in_source ) ) {
			$details[] = 'fields only in target: ' . implode( ', ', $missing_in_source );
		}
		return new WP_Error( 'cffdr10_fields_differ', 'Forms have different fields (' . implode( '; ', $details ) . '). Duplicate the source form first so the target has identical fields.' );
	}

	$pair_key = $source_id . '-' . $target_id;
	$pairs    = (array) get_option( 'cffdr10_copied_pairs', array() );
	if ( isset( $pairs[ $pair_key ] ) || ( 10 === $source_id && 16 === $target_id && get_option( 'cffdr10_copied_to_16' ) ) ) {
		return new WP_Error( 'cffdr10_already_copied', 'Records from Form ' . $source_id . ' have already been copied to Form ' . $target_id . '.' );
	}

	$counts = cffdr10_all_form_counts();
	if ( (int) ( $counts[ $target_id ] ?? 0 ) > 0 ) {
		return new WP_Error( 'cffdr10_target_not_empty', 'Target Form ' . $target_id . ' already has ' . (int) $counts[ $target_id ] . ' entries. Delete them there first, then copy.' );
	}
	if ( (int) ( $counts[ $source_id ] ?? 0 ) < 1 ) {
		return new WP_Error( 'cffdr10_no_source', 'Source Form ' . $source_id . ' has no entries to copy.' );
	}

	$rows = $wpdb->get_results( $wpdb->prepare( "SELECT * FROM `{$table}` WHERE formid = %d ORDER BY id ASC", $source_id ), ARRAY_A );
	if ( ! is_array( $rows ) || empty( $rows ) ) {
		return new WP_Error( 'cffdr10_no_source', 'Source Form ' . $source_id . ' has no entries to copy.' );
	}

	$backup_name = 'form' . $source_id . '-backup-before-copy-to-' . $target_id . '-' . wp_date( 'Ymd-His' ) . '.json';
	@file_put_contents( cffcr_base_dir() . '/' . $backup_name, wp_json_encode( $rows ) );

	$copied = 0;
	foreach ( $rows as $row ) {
		$inserted = $wpdb->insert(
			$table,
			array(
				'formid'      => $target_id,
				'time'        => $row['time'] ?? null,
				'ipaddr'      => $row['ipaddr'] ?? '',
				'notifyto'    => $row['notifyto'] ?? '',
				'data'        => $row['data'] ?? '',
				'paypal_post' => $row['paypal_post'] ?? '',
				'paid'        => $row['paid'] ?? 0,
			)
		);
		if ( $inserted ) {
			$copied++;
			$cffdr10_new_id = (int) $wpdb->insert_id;
			if ( $cffdr10_new_id > 0 ) {
				$cffdr10_uploads = wp_upload_dir();
				$cffdr10_pdf_dir = trailingslashit( $cffdr10_uploads['basedir'] ) . 'cff-pdf';
				$cffdr10_src     = $cffdr10_pdf_dir . '/' . md5( (string) ( $row['id'] ?? 0 ) ) . '.pdf';
				$cffdr10_dst     = $cffdr10_pdf_dir . '/' . md5( (string) $cffdr10_new_id ) . '.pdf';
				if ( file_exists( $cffdr10_src ) && ! file_exists( $cffdr10_dst ) ) {
					wp_mkdir_p( $cffdr10_pdf_dir );
					@copy( $cffdr10_src, $cffdr10_dst );
				}
			}
		}
	}

	if ( $copied < 1 ) {
		return new WP_Error( 'cffdr10_copy_failed', 'No records were copied. Backup saved as ' . $backup_name );
	}

	$pairs[ $pair_key ] = array( 'count' => $copied, 'time' => current_time( 'mysql' ) );
	update_option( 'cffdr10_copied_pairs', $pairs, false );
	if ( 10 === $source_id && 16 === $target_id ) {
		update_option( 'cffdr10_copied_to_16', array( 'count' => $copied, 'time' => current_time( 'mysql' ) ), false );
	}

	return array(
		'copied' => $copied,
		'backup' => $backup_name,
		'source' => $source_id,
		'target' => $target_id,
		'counts' => cffdr10_all_form_counts(),
	);
}

function cffdr10_copy_records_to_16() {
	return cffdr10_copy_records( 10, 16 );
}

add_action(
	'admin_post_cffdr10_copy16',
	static function () {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'You do not have permission to do that.' );
		}
		check_admin_referer( 'cffdr10_copy16' );

		$source_id = isset( $_POST['cffdr10_source'] ) ? (int) $_POST['cffdr10_source'] : 10;
		$target_id = isset( $_POST['cffdr10_target'] ) ? (int) $_POST['cffdr10_target'] : 16;
		$op        = isset( $_POST['cffdr10_op'] ) ? sanitize_text_field( wp_unslash( $_POST['cffdr10_op'] ) ) : '';

		if ( 'fullid' === $op ) {
			$result = cffdr10_generate_full_id_backup( $source_id );
			if ( is_wp_error( $result ) ) {
				$notice = array(
					'type'    => 'error',
					'message' => 'Full ID backup not generated: ' . $result->get_error_message(),
				);
			} else {
				$cffdr10_done = (array) get_option( 'cffdr10_backup_done', array() );
				$cffdr10_done[ (int) $result['source'] ] = current_time( 'mysql' );
				update_option( 'cffdr10_backup_done', $cffdr10_done, false );
				$notice = array(
					'type'    => 'success',
					'message' => 'Generated new Form ' . (int) $result['new_id'] . ' (' . $result['name'] . '): copied ' . (int) $result['copied'] . ' records from Form ' . (int) $result['source'] . '. Backup saved on the server as ' . $result['backup'] . '.',
				);
			}
		} elseif ( 'backup' === $op ) {
			$result = cffdr10_generate_backup( $source_id );
			if ( is_wp_error( $result ) ) {
				$notice = array(
					'type'    => 'error',
					'message' => 'Backup not generated: ' . $result->get_error_message(),
				);
			} else {
				$cffdr10_done = (array) get_option( 'cffdr10_backup_done', array() );
				$cffdr10_done[ (int) $result['source'] ] = current_time( 'mysql' );
				update_option( 'cffdr10_backup_done', $cffdr10_done, false );
				$notice = array(
					'type'    => 'success',
					'message' => 'Backup generated: ' . (int) $result['count'] . ' records from Form ' . (int) $result['source'] . ' saved as ' . $result['backup'] . '.',
				);
			}
		} else {
			$cffdr10_backup_done = (array) get_option( 'cffdr10_backup_done', array() );
			if ( empty( $cffdr10_backup_done[ $source_id ] ) ) {
				$result = new WP_Error( 'cffdr10_backup_required', 'Use Generate Full ID Backup for Form ' . $source_id . ' instead.' );
			} else {
				$result = cffdr10_copy_records( $source_id, $target_id );
			}
			if ( is_wp_error( $result ) ) {
				$notice = array(
					'type'    => 'error',
					'message' => 'Copy not done: ' . $result->get_error_message(),
				);
			} else {
				$notice = array(
					'type'    => 'success',
					'message' => 'Copied ' . (int) $result['copied'] . ' records from Form ' . (int) $result['source'] . ' to Form ' . (int) $result['target'] . '. Backup saved on the server as ' . $result['backup'] . '.',
				);
			}
		}

		set_transient( 'cffdr10_notice_' . get_current_user_id(), $notice, 120 );

		wp_safe_redirect( admin_url( 'admin.php?page=cp_calculated_fields_form' ) );
		exit;
	}
);

/* One-time repair so Form 16 entries call through to their PDFs like
 * Form 10 entries do: copy the PDF template config to Form 16 if it is
 * missing, and copy each entry PDF (md5(entry_id).pdf) to the filename
 * for its new Form 16 entry ID where the original file exists. */
function cffdr10_repair_pdfs(): array {
	global $wpdb;
	$summary = array(
		'pdf_config_copied' => 0,
		'files_copied'      => 0,
		'files_present'     => 0,
		'files_missing'     => 0,
	);

	$pdf_table = $wpdb->prefix . 'cp_calculated_fields_form_pdf';
	if ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $pdf_table ) ) === $pdf_table ) {
		$existing16 = (int) $wpdb->get_var( "SELECT COUNT(*) FROM `{$pdf_table}` WHERE formid = 16" );
		if ( $existing16 < 1 ) {
			$pdf_rows = $wpdb->get_results( "SELECT * FROM `{$pdf_table}` WHERE formid = 10", ARRAY_A );
			if ( is_array( $pdf_rows ) ) {
				foreach ( $pdf_rows as $pdf_row ) {
					unset( $pdf_row['id'] );
					$pdf_row['formid'] = 16;
					if ( $wpdb->insert( $pdf_table, $pdf_row ) ) {
						$summary['pdf_config_copied']++;
					}
				}
			}
		}
	}

	$posts = cffdr10_posts_table();
	if ( null !== $posts ) {
		$old_rows = $wpdb->get_results( "SELECT id, time, ipaddr, notifyto, data, paypal_post, paid FROM `{$posts}` WHERE formid = 10 ORDER BY id ASC", ARRAY_A );
		$new_rows = $wpdb->get_results( "SELECT id, time, ipaddr, notifyto, data, paypal_post, paid FROM `{$posts}` WHERE formid = 16 ORDER BY id ASC", ARRAY_A );
		if ( is_array( $old_rows ) && is_array( $new_rows ) ) {
			$old_by_key       = array();
			$matched_old_ids  = array();
			$unmatched_new    = array();
			foreach ( $old_rows as $old_row ) {
				$key              = md5( implode( "\x1f", array( (string) ( $old_row['time'] ?? '' ), (string) ( $old_row['ipaddr'] ?? '' ), (string) ( $old_row['notifyto'] ?? '' ), (string) ( $old_row['data'] ?? '' ), (string) ( $old_row['paypal_post'] ?? '' ), (string) ( $old_row['paid'] ?? '' ) ) ) );
				$old_by_key[ $key ][] = (int) $old_row['id'];
			}

			$uploads = wp_upload_dir();
			$dir     = trailingslashit( $uploads['basedir'] ) . 'cff-pdf';
			foreach ( $new_rows as $new_row ) {
				$key = md5( implode( "\x1f", array( (string) ( $new_row['time'] ?? '' ), (string) ( $new_row['ipaddr'] ?? '' ), (string) ( $new_row['notifyto'] ?? '' ), (string) ( $new_row['data'] ?? '' ), (string) ( $new_row['paypal_post'] ?? '' ), (string) ( $new_row['paid'] ?? '' ) ) ) );
				if ( empty( $old_by_key[ $key ] ) ) {
					$unmatched_new[] = $new_row;
					continue;
				}
				$old_id                        = (int) array_shift( $old_by_key[ $key ] );
				$matched_old_ids[ $old_id ] = true;
				$src    = $dir . '/' . md5( (string) $old_id ) . '.pdf';
				$dst    = $dir . '/' . md5( (string) ( $new_row['id'] ?? 0 ) ) . '.pdf';
				if ( file_exists( $dst ) ) {
					$summary['files_present']++;
				} elseif ( file_exists( $src ) ) {
					wp_mkdir_p( $dir );
					if ( @copy( $src, $dst ) ) {
						$summary['files_copied']++;
					} else {
						$summary['files_missing']++;
					}
				} else {
					$summary['files_missing']++;
				}
			}
		}
	}

	if ( ! empty( $unmatched_new ) ) {
		$leftover = array();
		foreach ( $old_by_key as $leftover_ids ) {
			foreach ( $leftover_ids as $leftover_id ) {
				if ( ! isset( $matched_old_ids[ $leftover_id ] ) ) {
					$leftover[] = (int) $leftover_id;
				}
			}
		}
		sort( $leftover, SORT_NUMERIC );
		foreach ( $unmatched_new as $fallback_index => $fallback_row ) {
			if ( ! isset( $leftover[ $fallback_index ] ) ) {
				break;
			}
			$fallback_old = (int) $leftover[ $fallback_index ];
			$fallback_src = $dir . '/' . md5( (string) $fallback_old ) . '.pdf';
			$fallback_dst = $dir . '/' . md5( (string) ( $fallback_row['id'] ?? 0 ) ) . '.pdf';
			if ( file_exists( $fallback_dst ) ) {
				$summary['files_present']++;
			} elseif ( file_exists( $fallback_src ) ) {
				wp_mkdir_p( $dir );
				if ( @copy( $fallback_src, $fallback_dst ) ) {
					$summary['files_copied']++;
				} else {
					$summary['files_missing']++;
				}
			} else {
				$summary['files_missing']++;
			}
		}
	}

	return $summary;
}

add_action(
	'admin_init',
	static function () {
		if ( get_option( 'cffdr10_pdf_repaired_v543' ) ) {
			return;
		}
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$summary = cffdr10_repair_pdfs();
		update_option( 'cffdr10_pdf_repair_summary', $summary, false );
		update_option( 'cffdr10_pdf_repaired_v543', 1, false );
	}
);

function cffdr10_generate_backup( int $source_id ) {
	global $wpdb;
	$table = cffdr10_posts_table();
	if ( null === $table ) {
		return new WP_Error( 'cffdr10_no_table', 'Calculated Fields Form submissions table not found.' );
	}
	$forms = cffdr10_forms_list();
	if ( ! isset( $forms[ $source_id ] ) ) {
		return new WP_Error( 'cffdr10_no_form', 'Source form not found.' );
	}
	$rows = $wpdb->get_results( $wpdb->prepare( "SELECT * FROM `{$table}` WHERE formid = %d ORDER BY id ASC", $source_id ), ARRAY_A );
	if ( ! is_array( $rows ) || empty( $rows ) ) {
		return new WP_Error( 'cffdr10_no_source', 'Form ' . $source_id . ' has no entries to back up.' );
	}
	$backup_name = 'form' . $source_id . '-backup-' . wp_date( 'Ymd-His' ) . '.json';
	if ( false === @file_put_contents( cffcr_base_dir() . '/' . $backup_name, wp_json_encode( $rows ) ) ) {
		return new WP_Error( 'cffdr10_backup_failed', 'Backup file could not be written.' );
	}
	return array(
		'backup' => $backup_name,
		'count'  => count( $rows ),
		'source' => $source_id,
	);
}

function cffdr10_backup_files(): array {
	$dir   = cffcr_base_dir();
	$paths = glob( $dir . '/form*-backup-*.json' );
	if ( ! is_array( $paths ) ) {
		return array();
	}
	usort(
		$paths,
		static function ( $a, $b ) {
			return ( filemtime( $b ) ?: 0 ) <=> ( filemtime( $a ) ?: 0 );
		}
	);
	return array_map( 'basename', $paths );
}

function cffdr10_backup_download_url( string $name ): string {
	return add_query_arg(
		array(
			'action'   => 'cffdr10_backup_download',
			'file'     => $name,
			'_wpnonce' => wp_create_nonce( 'cffdr10_backup_download' ),
		),
		admin_url( 'admin-post.php' )
	);
}

add_action(
	'admin_post_cffdr10_backup_download',
	static function () {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'You do not have permission to do that.' );
		}
		check_admin_referer( 'cffdr10_backup_download' );

		$name = sanitize_file_name( wp_unslash( $_GET['file'] ?? '' ) );
		if ( ! preg_match( '/^form\d+-backup-(?:before-copy-to-\d+-)?\d{8}-\d{6}\.json$/', $name ) ) {
			wp_die( 'Unknown backup file.', 'Archive', array( 'response' => 404 ) );
		}
		$path = cffcr_base_dir() . '/' . $name;
		if ( ! is_file( $path ) ) {
			wp_die( 'Backup file not found.', 'Archive', array( 'response' => 404 ) );
		}
		cffcr_send_file(
			array(
				'path' => $path,
				'mime' => 'application/json',
			),
			false
		);
	}
);

function cffdr10_duplicate_form( int $source_id ) {
	global $wpdb;
	$settings = $wpdb->prefix . 'cp_calculated_fields_form_settings';
	if ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $settings ) ) !== $settings ) {
		return new WP_Error( 'cffdr10_no_table', 'Calculated Fields Form settings table not found.' );
	}
	$row = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM `{$settings}` WHERE id = %d", $source_id ), ARRAY_A );
	if ( ! is_array( $row ) ) {
		return new WP_Error( 'cffdr10_no_form', 'Source form not found.' );
	}
	$source_name = (string) ( $row['form_name'] ?? '' );
	unset( $row['id'] );
	$base_name            = trim( preg_replace( '/^(?:Cloned|Archived):\s*/i', '', $source_name ) );
	$row['form_name'] = 'Archived: ' . ( '' !== $base_name ? $base_name : $source_name );
	if ( ! $wpdb->insert( $settings, $row ) ) {
		return new WP_Error( 'cffdr10_duplicate_failed', 'New form could not be created.' );
	}
	$new_id = (int) $wpdb->insert_id;
	if ( $new_id < 1 ) {
		return new WP_Error( 'cffdr10_duplicate_failed', 'New form could not be created.' );
	}

	foreach ( array( 'cp_calculated_fields_form_pdf', 'cp_calculated_fields_form_stripe', 'cp_calculated_fields_form_stripe_checkout', 'cp_calculated_fields_form_webhook', 'cp_calculated_fields_form_discount_codes' ) as $suffix ) {
		$addon_table = $wpdb->prefix . $suffix;
		if ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $addon_table ) ) !== $addon_table ) {
			continue;
		}
		$addon_rows = $wpdb->get_results( $wpdb->prepare( "SELECT * FROM `{$addon_table}` WHERE formid = %d", $source_id ), ARRAY_A );
		if ( is_array( $addon_rows ) ) {
			foreach ( $addon_rows as $addon_row ) {
				unset( $addon_row['id'] );
				$addon_row['formid'] = $new_id;
				$wpdb->insert( $addon_table, $addon_row );
			}
		}
	}

	return $new_id;
}

function cffdr10_generate_full_id_backup( int $source_id ) {
	$backup = cffdr10_generate_backup( $source_id );
	if ( is_wp_error( $backup ) ) {
		return $backup;
	}

	$new_id = cffdr10_duplicate_form( $source_id );
	if ( is_wp_error( $new_id ) ) {
		return $new_id;
	}

	$result = cffdr10_copy_records( $source_id, (int) $new_id );
	if ( is_wp_error( $result ) ) {
		return $result;
	}

	$forms = cffdr10_forms_list();
	return array(
		'new_id' => (int) $new_id,
		'name'   => (string) ( $forms[ (int) $new_id ] ?? '' ),
		'copied' => (int) $result['copied'],
		'backup' => (string) $result['backup'],
		'source' => $source_id,
	);
}

add_action(
	'admin_init',
	static function () {
		if ( get_option( 'cffdr10_renamed_archived_v568' ) ) {
			return;
		}
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		global $wpdb;
		$settings = $wpdb->prefix . 'cp_calculated_fields_form_settings';
		if ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $settings ) ) === $settings ) {
			$cloned_rows = $wpdb->get_results( $wpdb->prepare( "SELECT id, form_name FROM `{$settings}` WHERE id = 17 OR form_name LIKE %s", $wpdb->esc_like( 'Cloned:' ) . '%' ), ARRAY_A );
			if ( is_array( $cloned_rows ) ) {
				foreach ( $cloned_rows as $cloned_row ) {
					$base_name = trim( preg_replace( '/^(?:Cloned|Archived):\s*/i', '', (string) ( $cloned_row['form_name'] ?? '' ) ) );
					if ( '' === $base_name ) {
						continue;
					}
					$new_name = 'Archived: ' . $base_name;
					if ( $new_name !== (string) ( $cloned_row['form_name'] ?? '' ) ) {
						$wpdb->update( $settings, array( 'form_name' => $new_name ), array( 'id' => (int) ( $cloned_row['id'] ?? 0 ) ) );
					}
				}
			}
		}
		update_option( 'cffdr10_renamed_archived_v568', 1, false );
	}
);

function cffdr10_render_copy_box(): void {
	$counts  = cffdr10_form_counts();
	$copied  = (array) get_option( 'cffdr10_copied_to_16', array() );
	?>
	<div id="cffdr10-copy-box" class="postbox" style="display:none;margin-top:20px;">
		<h3 class="hndle" id="cffdr10-archive-heading" style="padding:8px 12px;border-bottom:1px solid #ccd0d4;margin:0;font-size:14px;">Archive</h3>
		<div id="cffdr10-confirm-modal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.45);z-index:1000;align-items:center;justify-content:center;">
			<div style="background:#fff;padding:20px;border:1px solid #ccd0d4;max-width:360px;text-align:center;">
				<p style="margin:0 0 16px;font-size:14px;">Are you sure?</p>
				<button type="button" id="cffdr10-confirm-yes" class="button button-primary" style="margin-right:8px;">Yes</button><button type="button" id="cffdr10-confirm-no" class="button">No</button>
			</div>
		</div>
						<div class="inside" style="padding:6px 12px 12px;">
			<?php
			$cffdr10_forms   = cffdr10_forms_list();
			$cffdr10_counts  = cffdr10_all_form_counts();
			$cffdr10_backups = cffdr10_backup_files();
			?>
			<script type="application/json" id="cffdr10-counts-data"><?php echo wp_json_encode( $cffdr10_counts ); ?></script>
			<div style="display:flex;gap:16px;flex-wrap:wrap;">
				<div style="flex:1 1 320px;min-width:0;">
					<p style="margin:0 0 8px;"><strong>Store Old Forms</strong></p>
					<p style="color:#646970;margin:0 0 8px;">Duplicates the selected form with a new ID including copies of all records (and PDFs) automatically.</p>
					<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" onsubmit="return cffdr10ConfirmFullId(this);">
						<input type="hidden" name="action" value="cffdr10_copy16">
						<?php wp_nonce_field( 'cffdr10_copy16' ); ?>
						<input type="hidden" name="cffdr10_op" value="fullid">
						<p style="margin:14px 0 8px;"><label>Form to copy from: <select id="cffdr10-source-backup" name="cffdr10_source">
							<?php foreach ( $cffdr10_forms as $cffdr10_form_id => $cffdr10_form_name ) : ?>
								<option value="<?php echo (int) $cffdr10_form_id; ?>"<?php selected( 10 === (int) $cffdr10_form_id ); ?>><?php echo (int) $cffdr10_form_id; ?> - <?php echo esc_html( $cffdr10_form_name ); ?></option>
							<?php endforeach; ?>
						</select></label> <span id="cffdr10-source-backup-count" style="color:#646970;">(<?php echo (int) ( $cffdr10_counts[10] ?? 0 ); ?> entries)</span>
						<button type="submit" class="button button-primary" style="margin-right:8px;">Generate Full ID Backup</button></p>
					</form>
				</div>
				<div style="flex:0 1 260px;border:1px solid #ccd0d4;background:#f6f7f7;padding:10px;margin:6px 12px 24px;">
					<p style="margin:0 0 8px;"><strong>Backups</strong></p>
					<?php if ( ! empty( $cffdr10_backups ) ) : ?>
						<?php foreach ( array_slice( $cffdr10_backups, 0, 8 ) as $cffdr10_backup_name ) : ?>
							<p style="margin:0 0 6px;"><a href="<?php echo esc_url( cffdr10_backup_download_url( $cffdr10_backup_name ) ); ?>"><?php echo esc_html( $cffdr10_backup_name ); ?></a></p>
						<?php endforeach; ?>
					<?php else : ?>
						<p style="color:#646970;margin:0;">No backups yet.</p>
					<?php endif; ?>
				</div>
			</div>
</div>
	</div>
	<?php
}

add_action(
	'admin_notices',
	static function () {
		if ( ! isset( $_GET['page'] ) || 'cp_calculated_fields_form' !== sanitize_text_field( wp_unslash( $_GET['page'] ) ) ) {
			return;
		}
		$notice = get_transient( 'cffdr10_notice_' . get_current_user_id() );
		if ( is_array( $notice ) ) {
			delete_transient( 'cffdr10_notice_' . get_current_user_id() );
			echo '<div class="notice notice-' . esc_attr( $notice['type'] ) . ' is-dismissible"><p>' . esc_html( $notice['message'] ) . '</p></div>';
		}
	}
);

add_action(
	'admin_footer',
	static function () {
		if ( ! isset( $_GET['page'] ) || 'cp_calculated_fields_form' !== sanitize_text_field( wp_unslash( $_GET['page'] ) ) ) {
			return;
		}
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		cffdr10_render_copy_box();

		$cffdr10_invoice_map = array();
		$cffdr10_cal_id      = isset( $_GET['cal'] ) ? (int) $_GET['cal'] : 0;
		if ( $cffdr10_cal_id > 0 ) {
			$cffdr10_posts = cffdr10_posts_table();
			if ( null !== $cffdr10_posts ) {
				global $wpdb;
				$cffdr10_passes = array(
					"SELECT c.id AS copy_id, MIN(o.id) AS source_id FROM `{$cffdr10_posts}` c JOIN `{$cffdr10_posts}` o ON o.time = c.time AND o.ipaddr = c.ipaddr WHERE c.formid = %d GROUP BY c.id",
					"SELECT c.id AS copy_id, MIN(o.id) AS source_id FROM `{$cffdr10_posts}` c JOIN `{$cffdr10_posts}` o ON o.time = c.time AND o.data = c.data WHERE c.formid = %d AND o.formid <> c.formid GROUP BY c.id",
					"SELECT c.id AS copy_id, MIN(o.id) AS source_id FROM `{$cffdr10_posts}` c JOIN `{$cffdr10_posts}` o ON o.time = c.time AND o.ipaddr = c.ipaddr AND o.notifyto = c.notifyto AND o.data = c.data AND o.paypal_post = c.paypal_post AND o.paid = c.paid WHERE c.formid = %d GROUP BY c.id",
				);
				foreach ( $cffdr10_passes as $cffdr10_pass_sql ) {
					$cffdr10_map_rows = $wpdb->get_results( $wpdb->prepare( $cffdr10_pass_sql, $cffdr10_cal_id ), ARRAY_A );
					if ( is_array( $cffdr10_map_rows ) ) {
						foreach ( $cffdr10_map_rows as $cffdr10_map_row ) {
							$cffdr10_copy_key = (int) ( $cffdr10_map_row['copy_id'] ?? 0 );
							if ( $cffdr10_copy_key > 0 && ! isset( $cffdr10_invoice_map[ $cffdr10_copy_key ] ) ) {
								$cffdr10_invoice_map[ $cffdr10_copy_key ] = (int) ( $cffdr10_map_row['source_id'] ?? 0 );
							}
						}
					}
				}
			}
		}
		$cffdr10_field39 = ( 10 === $cffdr10_cal_id ) ? cffdr10_form10_field39_data() : array(
			'label'  => 'fieldname39',
			'values' => array(),
		);
		?>
		<script>
		window.cffdr10InvoiceMap = <?php echo wp_json_encode( $cffdr10_invoice_map ); ?>;
		window.cffdr10Field39Map = <?php echo wp_json_encode( $cffdr10_field39['values'] ?? array() ); ?>;
		window.cffdr10Field39Label = <?php echo wp_json_encode( $cffdr10_field39['label'] ?? 'fieldname39' ); ?>;
		window.cffdr10ConfirmFullId = function (form) {
			var modal = document.getElementById('cffdr10-confirm-modal');
			if (!modal) { return confirm('Are you sure?'); }
			window.cffdr10PendingForm = form;
			modal.style.display = 'flex';
			return false;
		};
		document.addEventListener('DOMContentLoaded', function () {
			var confirmModal = document.getElementById('cffdr10-confirm-modal');
			var confirmYes = document.getElementById('cffdr10-confirm-yes');
			var confirmNo = document.getElementById('cffdr10-confirm-no');
			if (confirmYes) { confirmYes.addEventListener('click', function () { if (confirmModal) { confirmModal.style.display = 'none'; } if (window.cffdr10PendingForm) { window.cffdr10PendingForm.submit(); } }); }
			if (confirmNo) { confirmNo.addEventListener('click', function () { if (confirmModal) { confirmModal.style.display = 'none'; } window.cffdr10PendingForm = null; }); }
			var box = document.getElementById('cffdr10-copy-box');
			if (box) {
				var target = null;
				var tables = document.querySelectorAll('table');
				for (var i = 0; i < tables.length; i++) {
					if (tables[i].textContent.indexOf('Awards Drinks Booking Form') !== -1) { target = tables[i]; break; }
				}
				var newFormBox = null;
				document.querySelectorAll('h1,h2,h3,h4').forEach(function (h) {
					if (newFormBox) { return; }
					if (!/new form/i.test(h.textContent || '')) { return; }
					var cand = h.closest ? h.closest('.postbox') : null;
					if (cand && (!target || !cand.contains(target))) {
						newFormBox = cand;
					} else {
						newFormBox = h.parentElement;
					}
				});
				if (target) {
					var insertNode = target;
					var insertParent = target.parentElement;
					while (insertParent && insertParent.tagName !== 'FORM' && !(insertParent.classList && insertParent.classList.contains('postbox'))) {
						insertNode = insertParent;
						insertParent = insertParent.parentElement;
					}
					if (insertParent && insertParent.tagName === 'FORM') {
						insertNode = insertParent;
					}
					insertNode.insertAdjacentElement('afterend', box);
				} else {
					var content = document.getElementById('wpbody-content') || document.body;
					content.appendChild(box);
				}
				if (newFormBox && box && !newFormBox.contains(box)) {
					var newFormPos = box.compareDocumentPosition(newFormBox);
					if (newFormPos & 2) {
						var destPostbox = box.closest('.postbox');
						if (destPostbox && !destPostbox.contains(newFormBox)) {
							destPostbox.insertAdjacentElement('afterend', newFormBox);
						} else {
							box.insertAdjacentElement('afterend', newFormBox);
						}
					}
				}
				var clonedRows = [];
				var allRows = document.querySelectorAll('table tr');
				for (var r = 0; r < allRows.length; r++) {
					var rowCells = allRows[r].querySelectorAll('td');
					if (rowCells.length < 3) { continue; }
					var isCloned = false;
					var rowId = 0;
					for (var c = 0; c < rowCells.length; c++) {
						var ct = (rowCells[c].textContent || '').trim();
						if (ct.indexOf('Archived:') === 0) { isCloned = true; }
						if (!rowId && /^\d+$/.test(ct)) { rowId = parseInt(ct, 10); }
					}
					if (isCloned) { clonedRows.push({ row: allRows[r], id: rowId }); }
				}
				if (clonedRows.length && target) {
					var wrapAll = document.createElement('div');
					wrapAll.style.cssText = 'margin:0 0 12px;overflow-x:auto;font-size:12px';
					var miniTableAll = target.cloneNode(true);
					miniTableAll.removeAttribute('id');
					var keepIds = {};
					clonedRows.forEach(function (it) { keepIds[it.id] = true; });
					miniTableAll.querySelectorAll('tbody tr').forEach(function (r) {
						var cells = r.querySelectorAll('td');
						var rid = 0;
						var isCl = false;
						for (var c = 0; c < cells.length; c++) {
							var ct = (cells[c].textContent || '').trim();
							if (ct.indexOf('Archived:') === 0) { isCl = true; }
							if (!rid && /^\d+$/.test(ct)) { rid = parseInt(ct, 10); }
						}
						if (!(isCl && keepIds[rid])) { r.parentNode.removeChild(r); }
					});
					var keptRows = Array.prototype.slice.call(miniTableAll.querySelectorAll('tbody tr'));
					var idOfRow = function (row) {
						var cs = row.querySelectorAll('td');
						for (var i = 0; i < cs.length; i++) {
							var t = (cs[i].textContent || '').trim();
							if (/^\d+$/.test(t)) { return parseInt(t, 10); }
						}
						return 0;
					};
					keptRows.sort(function (a, b) { return idOfRow(a) - idOfRow(b); });
					var tbodyClone = miniTableAll.querySelector('tbody');
					if (tbodyClone) {
						keptRows.forEach(function (r) { tbodyClone.appendChild(r); });
					}
					clonedRows.forEach(function (item) {
						if (item.row.parentNode) { item.row.parentNode.removeChild(item.row); }
					});
					wrapAll.appendChild(miniTableAll);
					var insideAll = box.querySelector('.inside');
					if (insideAll) {
						insideAll.appendChild(wrapAll);
					} else {
						box.appendChild(wrapAll);
					}
				}
				var countsEl = document.getElementById('cffdr10-counts-data');
				if (countsEl) {
					try {
						var countsData = JSON.parse(countsEl.textContent || '{}');
						var updCounts = function () {
							var b = document.getElementById('cffdr10-source-backup');
							var t = document.getElementById('cffdr10-target');
							var bc = document.getElementById('cffdr10-source-backup-count');
							var tc = document.getElementById('cffdr10-target-count');
							var lbl = document.getElementById('cffdr10-copy-from-label');
							var cc = document.getElementById('cffdr10-copy-from-count');
							var hid = document.getElementById('cffdr10-source-copy-hidden');
							if (b) {
								if (bc) { bc.textContent = '(' + (countsData[b.value] || 0) + ' entries)'; }
								if (lbl && b.options[b.selectedIndex]) { lbl.textContent = b.options[b.selectedIndex].text; }
								if (cc) { cc.textContent = '(' + (countsData[b.value] || 0) + ' entries)'; }
								if (hid) { hid.value = b.value; }
							}
							if (t && tc) { tc.textContent = '(' + (countsData[t.value] || 0) + ' entries)'; }
						};
						var bSel = document.getElementById('cffdr10-source-backup');
						var tSel = document.getElementById('cffdr10-target');
						if (bSel) { bSel.addEventListener('change', updCounts); }
						if (tSel) { tSel.addEventListener('change', updCounts); }
						updCounts();
					} catch (e) {}
				}
				var archiveHeading = document.getElementById('cffdr10-archive-heading');
				if (archiveHeading) {
					var headings = document.querySelectorAll('h1,h2,h3');
					for (var h = 0; h < headings.length; h++) {
						var headingText = headings[h].textContent || '';
						if (headingText.indexOf('Form List') !== -1 || headingText.indexOf('Items List') !== -1) {
							archiveHeading.style.fontSize = window.getComputedStyle(headings[h]).fontSize;
							break;
						}
					}
				}
				box.style.display = '';
			}

			// Entries lists: add an empty Invoice No column after ID.
			try {
				var invoiceParams = new URLSearchParams(window.location.search);
				if (invoiceParams.get('cal')) {
					var entriesTable = null;
					document.querySelectorAll('table').forEach(function (tbl) {
						if (entriesTable) { return; }
						var htr = tbl.querySelector('thead tr');
						var headText = htr ? (htr.textContent || '') : '';
						if (headText.indexOf('Payment Info') !== -1 && headText.indexOf('IP Address') !== -1) { entriesTable = tbl; }
					});
					if (entriesTable) {
						var eHeadRow = entriesTable.querySelector('thead tr');
						if (eHeadRow && eHeadRow.textContent.indexOf('Invoice No') === -1) {
							var eHeadCells = eHeadRow.querySelectorAll('th,td');
							var eIdx = 1;
							for (var ei = 0; ei < eHeadCells.length; ei++) {
								if ((eHeadCells[ei].textContent || '').trim().toLowerCase() === 'id') { eIdx = ei; break; }
							}
							var eTh = document.createElement('th');
							eTh.textContent = 'Invoice No';
							eTh.style.fontWeight = 'bold';
							eHeadRow.insertBefore(eTh, eHeadCells[eIdx + 1] || null);
							var eColgroup = entriesTable.querySelector('colgroup');
							if (eColgroup) {
								var eCols = eColgroup.querySelectorAll('col');
								eColgroup.insertBefore(document.createElement('col'), eCols[eIdx + 1] || null);
							}
							var eHeadCount = eHeadCells.length;
							entriesTable.querySelectorAll('tbody tr').forEach(function (r) {
								var rc = r.querySelectorAll('td');
								if (rc.length !== eHeadCount) { return; }
								var entryIdText = (rc[eIdx].textContent || '').trim();
								var invoiceTd = document.createElement('td');
								invoiceTd.textContent = (window.cffdr10InvoiceMap && window.cffdr10InvoiceMap[entryIdText]) ? window.cffdr10InvoiceMap[entryIdText] : entryIdText;
								r.insertBefore(invoiceTd, rc[eIdx + 1] || null);
							});
						}
					}
				}
			} catch (e) {}

			// Archived/cloned forms: Payment Info column is not needed.
			try {
				var payParams = new URLSearchParams(window.location.search);
				var payCalId = parseInt(payParams.get('cal') || '0', 10);
				var fromMatch = (document.body.textContent || '').match(/This message list is from:\s*([^\r\n]+)/i);
				var isArchivedForm = (payCalId === 9 || payCalId === 10 || payCalId === 16 || payCalId === 17 || (fromMatch && /^Archived:/i.test(fromMatch[1].trim())));
				if (isArchivedForm) {
					var payTable = null;
					document.querySelectorAll('table').forEach(function (tbl) {
						if (payTable) { return; }
						var htr = tbl.querySelector('thead tr');
						var headText = htr ? (htr.textContent || '') : '';
						if (headText.indexOf('Payment Info') !== -1 && headText.indexOf('IP Address') !== -1) { payTable = tbl; }
					});
					if (payTable) {
						var pHeadRow = payTable.querySelector('thead tr');
						if (pHeadRow) {
							var pCells = pHeadRow.querySelectorAll('th,td');
							var hideNames = ['payment info', 'registered user', 'status'];
							var pIdxs = [];
							for (var pi = 0; pi < pCells.length; pi++) {
								if (hideNames.indexOf((pCells[pi].textContent || '').trim().toLowerCase()) !== -1) { pIdxs.push(pi); }
							}
							pIdxs.forEach(function (pIdx) { pCells[pIdx].style.display = 'none'; });
							payTable.querySelectorAll('tbody tr').forEach(function (r) {
								var rc2 = r.querySelectorAll('td');
								pIdxs.forEach(function (pIdx) {
									if (rc2[pIdx]) { rc2[pIdx].style.display = 'none'; }
								});
							});
						}
					}
				}
			} catch (e) {}

			// Fallback: populate any blank entry detail rows from the entries API.
			try {
				var params = new URLSearchParams(window.location.search);
				var calId = parseInt(params.get('cal') || '0', 10);
				if (!calId) { return; }
				var nonce = (window.wpApiSettings && window.wpApiSettings.nonce) || '';
				function fetchPage(offset) {
					var url = '/wp-json/wp-abilities/v1/abilities/cff/get-entries/run?input%5Bform_ids%5D=' + calId + '&input%5Blimit%5D=100&input%5Boffset%5D=' + offset;
					return fetch(url, { credentials: 'same-origin', headers: { 'X-WP-Nonce': nonce } }).then(function (r) { return r.json(); });
				}
				var collected = [];
				function loopPages(offset) {
					return fetchPage(offset).then(function (list) {
						if (!Array.isArray(list) || !list.length) { return collected; }
						collected = collected.concat(list);
						if (list.length < 100) { return collected; }
						return loopPages(offset + 100);
					});
				}
				loopPages(0).then(function (entriesData) {
					var byId = {};
					entriesData.forEach(function (entry) { byId[String(entry.id)] = entry; });
					var rows = document.querySelectorAll('table tr');
					rows.forEach(function (tr) {
						var cells = tr.querySelectorAll('td');
						if (cells.length < 3) { return; }
						var entryId = (cells[1].textContent || '').trim();
						var entry = byId[entryId];
						if (!entry || !entry.details || !entry.details.length) { return; }
						var detailRow = tr.nextElementSibling;
						if (!detailRow) { return; }
						var detailCell = detailRow.querySelector('td');
						if (!detailCell) { return; }
						var firstLabel = String(entry.details[0].label || entry.details[0].name || '').replace(/<[^>]*>/g, '').trim();
						var visibleDetails = entry.details.filter(function (d) {
							var l = String(d.label || d.name || '').replace(/<[^>]*>/g, '').trim();
							if (/^Hidden$/i.test(l) || /^Auxiliary$/i.test(l)) { return false; }
							if ((calId === 10 || calId === 16) && /^Unused Field$/i.test(l)) { return false; }
							if ((calId === 10 || calId === 16) && /^Sum$/i.test(l)) { return false; }
							return true;
						});
						var sentinelLabel = '';
						var sentinel = '';
						if (visibleDetails.length) {
							sentinelLabel = String(visibleDetails[0].label || visibleDetails[0].name || '').replace(/<[^>]*>/g, '').trim().replace(/:$/, '');
							var sValue = Array.isArray(visibleDetails[0].value) ? visibleDetails[0].value.join(', ') : String(visibleDetails[0].value == null ? '' : visibleDetails[0].value);
							sentinel = sValue ? (sentinelLabel + ': ' + sValue) : sentinelLabel;
						}
						var field20Detail = null;
						if (calId === 10 || calId === 16) {
							entry.details.forEach(function (d) {
								if (d.name === 'fieldname20' && Array.isArray(d.value) && d.value.length > 1) { field20Detail = d; }
							});
						}
						function splitNativeField20() {
							if (!field20Detail) { return; }
							var values20 = field20Detail.value.map(function (v) { return String(v); });
							var patterns20 = [values20.join(''), values20.join(', ')];
							var walker20 = document.createTreeWalker(detailCell, NodeFilter.SHOW_TEXT);
							var nodes20 = [];
							while (walker20.nextNode()) { nodes20.push(walker20.currentNode); }
							nodes20.forEach(function (node20) {
								if (!node20.parentNode) { return; }
								var text20 = node20.textContent || '';
								for (var pi20 = 0; pi20 < patterns20.length; pi20++) {
									var pat20 = patterns20[pi20];
									var idx20 = pat20 ? text20.indexOf(pat20) : -1;
									if (idx20 === -1) { continue; }
									var frag20 = document.createDocumentFragment();
									if (idx20 > 0) { frag20.appendChild(document.createTextNode(text20.slice(0, idx20))); }
									values20.forEach(function (v20, vi20) {
										if (vi20 > 0) { frag20.appendChild(document.createElement('br')); }
										frag20.appendChild(document.createTextNode(String(v20).replace(/\s*\((\d+)\)\s*$/, ' (Quantity: $1)')));
									});
									var after20 = idx20 + pat20.length;
									if (after20 < text20.length) { frag20.appendChild(document.createTextNode(text20.slice(after20))); }
									node20.parentNode.replaceChild(frag20, node20);
									break;
								}
							});
						}
						function appendField39Native() {
							if (calId !== 10) { return; }
							if (!window.cffdr10Field39Map || !Object.prototype.hasOwnProperty.call(window.cffdr10Field39Map, String(entryId))) { return; }
							if (detailCell.querySelector('[data-cffdr10-field39]')) { return; }
							var has39n = entry.details.some(function (d) { return d.name === 'fieldname39'; });
							if (has39n) { return; }
							var div39 = document.createElement('div');
							div39.setAttribute('data-cffdr10-field39', '1');
							var strong39 = document.createElement('strong');
							strong39.textContent = String(window.cffdr10Field39Label || 'fieldname39').replace(/:$/, '') + ':';
							div39.appendChild(strong39);
							div39.appendChild(document.createTextNode(' ' + String(window.cffdr10Field39Map[String(entryId)])));
							var walker39 = document.createTreeWalker(detailCell, NodeFilter.SHOW_TEXT);
							var insertTarget39 = null;
							while (walker39.nextNode()) {
								if ((walker39.currentNode.textContent || '').indexOf('Form Page:') !== -1) { insertTarget39 = walker39.currentNode; break; }
							}
							if (insertTarget39) {
								var tNode39 = insertTarget39;
								while (tNode39.parentNode && tNode39.parentNode !== detailCell) { tNode39 = tNode39.parentNode; }
								if (tNode39.parentNode === detailCell) { detailCell.insertBefore(div39, tNode39); return; }
							}
							detailCell.appendChild(div39);
						}
						if (sentinel && detailCell.textContent.indexOf(sentinel) !== -1) { splitNativeField20(); appendField39Native(); boldDetailLabels(); return; }
						if (firstLabel && detailCell.textContent.indexOf(firstLabel) !== -1) { splitNativeField20(); appendField39Native(); boldDetailLabels(); return; }
						var wrapEl = document.createElement('div');
						wrapEl.setAttribute('data-cffdr10-fill', '1');
						wrapEl.setAttribute('data-cffdr10-sentinel-label', sentinelLabel);
						entry.details.forEach(function (d) {
							var label = String(d.label || d.name || '').replace(/<[^>]*>/g, '').trim();
							if (/^Hidden$/i.test(label) || /^Auxiliary$/i.test(label)) { return; }
							if ((calId === 10 || calId === 16) && /^Unused Field$/i.test(label)) { return; }
							if ((calId === 10 || calId === 16) && /^Sum$/i.test(label)) { return; }
							if ((calId === 10 || calId === 16) && d.name === 'fieldname20' && Array.isArray(d.value) && d.value.length > 1) {
								d.value.forEach(function (v20, vi20) {
									var vline = document.createElement('div');
									if (vi20 === 0) {
										var vstrong = document.createElement('strong');
										vstrong.textContent = (label.slice(-1) === ':' ? label : label + ':');
										vline.appendChild(vstrong);
										vline.appendChild(document.createTextNode(' ' + String(v20).replace(/\s*\((\d+)\)\s*$/, ' (Quantity: $1)')));
									} else {
										vline.appendChild(document.createTextNode(String(v20).replace(/\s*\((\d+)\)\s*$/, ' (Quantity: $1)')));
									}
									wrapEl.appendChild(vline);
								});
								return;
							}
							var val = Array.isArray(d.value) ? d.value.join(', ') : String(d.value == null ? '' : d.value);
							if ((calId === 10 || calId === 16) && d.name === 'fieldname20') { val = val.replace(/\s*\((\d+)\)\s*$/, ' (Quantity: $1)'); }
							var line = document.createElement('div');
							var strongEl = document.createElement('strong');
							strongEl.textContent = (label.slice(-1) === ':' ? label : label + ':');
							line.appendChild(strongEl);
							line.appendChild(document.createTextNode(' ' + val));
							wrapEl.appendChild(line);
						});
						if (calId === 10 && window.cffdr10Field39Map && Object.prototype.hasOwnProperty.call(window.cffdr10Field39Map, String(entryId))) {
							var has39 = entry.details.some(function (d) { return d.name === 'fieldname39'; });
							if (!has39) {
								var line39 = document.createElement('div');
								line39.setAttribute('data-cffdr10-field39', '1');
								var strong39w = document.createElement('strong');
								strong39w.textContent = String(window.cffdr10Field39Label || 'fieldname39').replace(/:$/, '') + ':';
								line39.appendChild(strong39w);
								line39.appendChild(document.createTextNode(' ' + String(window.cffdr10Field39Map[String(entryId)])));
								wrapEl.appendChild(line39);
							}
						}
						function outsideDetailText() {
							var t = '';
							detailCell.childNodes.forEach(function (n) {
								if (n !== wrapEl) { t += n.textContent || ''; }
							});
							return t;
						}
						function nativeDuplicatePresent() {
							if (!sentinelLabel) { return false; }
							var outside = outsideDetailText();
							return outside.indexOf(sentinel) !== -1 || outside.indexOf(sentinelLabel + ':') !== -1;
						}
						setTimeout(function () {
							if (!wrapEl.parentNode) {
								detailCell.insertBefore(wrapEl, detailCell.firstChild);
							}
							removeDuplicateForWrap(wrapEl);
							removeHiddenAuxLines();
							boldDetailLabels();
						}, 900);
						var dupAttempts = 0;
						var dupWatcher = setInterval(function () {
							dupAttempts++;
							if (!document.contains(detailCell)) { clearInterval(dupWatcher); return; }
							var probeText = outsideDetailText();
							var probeRow = detailCell.closest ? detailCell.closest('tr') : null;
							var probeSib = probeRow ? probeRow.nextElementSibling : null;
							var probeGuard = 0;
							while (probeSib && probeGuard < 4 && probeSib.querySelectorAll && probeSib.querySelectorAll('td').length === 1) {
								probeText += '\n' + (probeSib.textContent || '');
								probeSib = probeSib.nextElementSibling;
								probeGuard++;
							}
							var probePrev = probeRow ? probeRow.previousElementSibling : null;
							var probePrevGuard = 0;
							while (probePrev && probePrevGuard < 4 && probePrev.querySelectorAll && probePrev.querySelectorAll('td').length === 1) {
								probeText += '\n' + (probePrev.textContent || '');
								probePrev = probePrev.previousElementSibling;
								probePrevGuard++;
							}
							if (nativeDuplicatePresent() || probeText.indexOf('Unused Field:') !== -1 || probeText.indexOf('Sum:') !== -1 || (sentinelLabel && probeText.indexOf(sentinelLabel + ':') !== -1)) {
								removeDuplicateForWrap(wrapEl);
							}
							if (dupAttempts >= 240) { clearInterval(dupWatcher); }
						}, 500);
					});
				}).catch(function () {});
			} catch (e) {}

			// Bold the labels in entry details (values stay normal weight).
			function boldDetailLabels() {
				document.querySelectorAll('table td').forEach(function (td) {
					if ((td.colSpan || 1) < 2) { return; }
					if (td.innerHTML.indexOf(':') === -1) { return; }
					var parts = td.innerHTML.split(/<br\s*\/?>/i);
					var changed = false;
					var out = parts.map(function (seg) {
						var text = seg.replace(/<[^>]*>/g, '').trim();
						if (!text || text.indexOf(':') === -1) { return seg; }
						if (/<strong[\s>]/i.test(seg)) { return seg; }
						if (seg.indexOf('<') !== -1) { return seg; }
						var idx = seg.indexOf(':');
						changed = true;
						var end = idx + 1;
						var rest = seg.slice(end);
						if (rest.charAt(0) === ':') { rest = rest.slice(1); }
						return '<strong>' + seg.slice(0, end) + '</strong>' + rest;
					});
					if (changed) { td.innerHTML = out.join('<br>'); }
				});
			}

			// Hide Hidden/Auxiliary detail lines wherever they are rendered.
			function removeHiddenAuxLines() {
				var hideUnused = (calId === 10 || calId === 16);
				document.querySelectorAll('table td').forEach(function (td) {
					if (td.innerHTML.indexOf('Hidden:') === -1 && td.innerHTML.indexOf('Auxiliary:') === -1 && td.innerHTML.indexOf('Unused Field:') === -1 && td.innerHTML.indexOf('Sum:') === -1) { return; }
					var parts = td.innerHTML.split(/<br\s*\/?>/i);
					var kept = parts.filter(function (seg) {
						var t = seg.replace(/<[^>]*>/g, '').trim();
						if (/^Hidden:/i.test(t) || /^Auxiliary:/i.test(t)) { return false; }
						if (hideUnused && /^Unused Field:/i.test(t)) { return false; }
						if (hideUnused && /^Sum:/i.test(t)) { return false; }
						return true;
					});
					if (kept.length !== parts.length) { td.innerHTML = kept.join('<br>'); }
				});
			}
			// Remove duplicate native detail lines that duplicate our clean
			// populated set (in the same cell, or in a detail row CFF adds).
			function removeDuplicateForWrap(wrap) {
				if (!wrap || !document.contains(wrap)) { return; }
				if (!wrap.closest) { return; }
				function normLine(s) {
					return String(s || '').replace(/\s+/g, ' ').replace(/\s*::\s*/g, ': ').replace(/:\s+:/g, ':').trim();
				}
				var cleanLines = {};
				var cleanLabels = {};
				wrap.querySelectorAll('div').forEach(function (lineEl) {
					var t = normLine(lineEl.textContent || '');
					if (t) { cleanLines[t] = true; }
					var strong = lineEl.querySelector('strong');
					var lab = normLine(strong ? strong.textContent || '' : '').replace(/:$/, '');
					if (lab) { cleanLabels[lab.toLowerCase()] = true; }
				});
				if (!Object.keys(cleanLabels).length) { return; }
				var drinksFormMatch = (document.body.textContent || '').match(/This message list is from:\s*([^\r\n]+)/i);
				var isDrinksBookingForm = !!(drinksFormMatch && /drinks booking form/i.test(drinksFormMatch[1]));
				var containers = [];
				var td = wrap.closest('td');
				if (!td) { return; }
				containers.push(td);
				var row = td.closest ? td.closest('tr') : null;
				var sib = row ? row.nextElementSibling : null;
				var guard = 0;
				while (sib && guard < 4) {
					var sibCells = sib.querySelectorAll ? sib.querySelectorAll('td') : [];
					if (sibCells.length !== 1) { break; }
					containers.push(sibCells[0]);
					sib = sib.nextElementSibling;
					guard++;
				}
				var prev = row ? row.previousElementSibling : null;
				var prevGuard = 0;
				while (prev && prevGuard < 4) {
					var prevCells = prev.querySelectorAll ? prev.querySelectorAll('td') : [];
					if (prevCells.length !== 1) { break; }
					containers.push(prevCells[0]);
					prev = prev.previousElementSibling;
					prevGuard++;
				}
				function isDupLine(line) {
					var n = normLine(line);
					if (!n) { return false; }
					if (/^(Hidden|Auxiliary):/i.test(n)) { return true; }
					if ((calId === 10 || calId === 16) && /^Unused Field:/i.test(n)) { return true; }
					if ((calId === 10 || calId === 16) && /^Sum:/i.test(n)) { return true; }
					if (cleanLines[n]) { return true; }
					if (cleanLines[n.replace(/\s*\((\d+)\)\s*$/, ' (Quantity: $1)')]) { return true; }
					var ci = n.indexOf(':');
					if (ci > 0 && cleanLabels[n.slice(0, ci).trim().toLowerCase()]) { return true; }
					return false;
				}
				function removeNodeAndBr(node) {
					var parent = node.parentNode;
					if (!parent) { return; }
					var next = node.nextSibling;
					parent.removeChild(node);
					if (next && next.nodeType === 1 && next.tagName === 'BR' && next.parentNode === parent) {
						parent.removeChild(next);
					}
					if (parent.nodeType === 1 && !/^(TABLE|TBODY|THEAD|TR|TD)$/i.test(parent.tagName) && (parent.textContent || '').trim() === '') {
						var gp = parent.parentNode;
						var pNext = parent.nextSibling;
						if (gp) {
							gp.removeChild(parent);
							if (pNext && pNext.nodeType === 1 && pNext.tagName === 'BR' && pNext.parentNode === gp) { gp.removeChild(pNext); }
						}
					}
				}
				containers.forEach(function (container) {
					var eventEls = [];
					if (container.classList && container.classList.contains('cff-event-data-details')) { eventEls.push(container); }
					if (container.getAttribute && container.getAttribute('id') === 'cff-event-data-details') { eventEls.push(container); }
					container.querySelectorAll('.cff-event-data-details, #cff-event-data-details').forEach(function (el) { eventEls.push(el); });
					eventEls.forEach(function (el) {
						if (isDrinksBookingForm && !el.contains(wrap)) { el.style.display = 'none'; }
					});
					var walker = document.createTreeWalker(container, NodeFilter.SHOW_TEXT, {
						acceptNode: function (n) {
							if (wrap.contains(n)) { return NodeFilter.FILTER_REJECT; }
							var t = (n.textContent || '').trim();
							if (!t) { return NodeFilter.FILTER_REJECT; }
							if (/^(Form Page|PDF)\s*:/i.test(t)) { return NodeFilter.FILTER_REJECT; }
							return NodeFilter.FILTER_ACCEPT;
						}
					});
					var textNodes = [];
					while (walker.nextNode()) { textNodes.push(walker.currentNode); }
					textNodes.forEach(function (node) {
						if (!node.parentNode) { return; }
						var raw = node.textContent || '';
						if (raw.indexOf('\n') === -1) {
							if (isDupLine(raw)) { removeNodeAndBr(node); }
						} else {
							var lines = raw.split('\n');
							var keptLines = lines.filter(function (l) { return !isDupLine(l); });
							if (keptLines.length !== lines.length) {
								if (keptLines.join('').trim() === '') { removeNodeAndBr(node); }
								else { node.textContent = keptLines.join('\n'); }
							}
						}
					});
				});
			}
			function removeAllDuplicateDetails() {
				var drinksFormMatchAll = (document.body.textContent || '').match(/This message list is from:\s*([^\r\n]+)/i);
				var isDrinksBookingFormAll = !!(drinksFormMatchAll && /drinks booking form/i.test(drinksFormMatchAll[1]));
				document.querySelectorAll('[data-cffdr10-fill]').forEach(function (wrap) {
					if (!wrap.closest) { return; }
					var td = wrap.closest('td');
					if (!td) { return; }
					var lab = wrap.getAttribute('data-cffdr10-sentinel-label') || '';
					var probe = '';
					td.childNodes.forEach(function (n) {
						if (n !== wrap) { probe += '\n' + (n.textContent || ''); }
					});
					var row = td.closest ? td.closest('tr') : null;
					var hasEventContainer = td.querySelectorAll('.cff-event-data-details, #cff-event-data-details').length > 0;
					var sib = row ? row.nextElementSibling : null;
					var guard = 0;
					var followingHasDup = false;
					while (sib && guard < 4 && sib.querySelectorAll && sib.querySelectorAll('td').length === 1) {
						var sibText = sib.textContent || '';
						probe += '\n' + sibText;
						if (sib.querySelectorAll('.cff-event-data-details, #cff-event-data-details').length) { hasEventContainer = true; }
						if (lab && sibText.indexOf(lab + ':') !== -1) { followingHasDup = true; }
						sib = sib.nextElementSibling;
						guard++;
					}
					var prev = row ? row.previousElementSibling : null;
					var prevGuard = 0;
					while (prev && prevGuard < 4 && prev.querySelectorAll && prev.querySelectorAll('td').length === 1) {
						var prevText = prev.textContent || '';
						probe += '\n' + prevText;
						if (prev.querySelectorAll('.cff-event-data-details, #cff-event-data-details').length) { hasEventContainer = true; }
						if (lab && prevText.indexOf(lab + ':') !== -1) { followingHasDup = true; }
						prev = prev.previousElementSibling;
						prevGuard++;
					}
					var cellHasDup = !!(lab && probe.indexOf(lab + ':') !== -1);
					if ((isDrinksBookingFormAll && hasEventContainer) || probe.indexOf('Unused Field:') !== -1 || probe.indexOf('Sum:') !== -1 || followingHasDup || cellHasDup) {
						removeDuplicateForWrap(wrap);
					}
				});
			}

			removeHiddenAuxLines();
			boldDetailLabels();

			// CFF's details can arrive late via AJAX, after our first pass; keep
			// removing duplicate native detail blocks, stripping Hidden/Auxiliary/
			// Unused lines and bolding labels for a while.
			var drinksTitleMatchNow = (document.body.textContent || '').match(/This message list is from:\s*([^\r\n]+)/i);
			var isDrinksBookingTitleNow = !!(drinksTitleMatchNow && /drinks booking form/i.test(drinksTitleMatchNow[1]));
			if (calId === 10 || calId === 16 || isDrinksBookingTitleNow) {
				var lateCleanAttempts = 0;
				var lateCleanTimer = setInterval(function () {
					lateCleanAttempts++;
					removeAllDuplicateDetails();
					removeHiddenAuxLines();
					boldDetailLabels();
					if (lateCleanAttempts >= 240) { clearInterval(lateCleanTimer); }
				}, 500);
				if (window.MutationObserver && document.body) {
					var dupObsTimer = null;
					var dupObserver = new MutationObserver(function () {
						if (dupObsTimer) { clearTimeout(dupObsTimer); }
						dupObsTimer = setTimeout(function () {
							removeAllDuplicateDetails();
							removeHiddenAuxLines();
							boldDetailLabels();
						}, 250);
					});
					dupObserver.observe(document.body, { childList: true, subtree: true, characterData: true });
				}
			}

			// Reliable entry-detail toggles (CFF's own toggle JS fails on some browsers).
			function detailRowFor(tr) {
				var next = tr.nextElementSibling;
				return (next && next.querySelectorAll && next.querySelectorAll('td').length === 1) ? next : null;
			}
			function entryRowsList() {
				var out = [];
				document.querySelectorAll('table tr').forEach(function (tr) {
					var cells = tr.querySelectorAll('td');
					if (cells.length >= 3 && /^\d+$/.test((cells[1].textContent || '').trim())) { out.push(tr); }
				});
				return out;
			}
			var showAllBox = null;
			document.querySelectorAll('input[type="checkbox"]').forEach(function (cb) {
				var lab = cb.closest ? cb.closest('label') : null;
				if (lab && lab.textContent.indexOf('Show all entry details') !== -1) { showAllBox = cb; }
			});
			if (showAllBox) {
				var applyShowAll = function () {
					entryRowsList().forEach(function (tr) {
						var d = detailRowFor(tr);
						if (d) { d.style.display = showAllBox.checked ? '' : 'none'; }
					});
				};
				showAllBox.addEventListener('change', applyShowAll);
				applyShowAll();
			}
			document.addEventListener('click', function (e) {
				var txt = ((e.target.textContent || '').trim());
				var isArrow = txt.length === 1 && /^[\^v⌄⌃›‹»]$/.test(txt);
				var tr = e.target.closest ? e.target.closest('tr') : null;
				if (!tr) { return; }
				var detailRow = null;
				if (isArrow) {
					if (tr.querySelectorAll('td').length === 1) {
						detailRow = tr;
					} else {
						detailRow = detailRowFor(tr);
					}
				} else {
					var cells = tr.querySelectorAll('td');
					if (cells.length < 3) { return; }
					var cell = e.target.closest ? e.target.closest('td,th') : null;
					if (!cell || Array.prototype.indexOf.call(cells, cell) !== 1) { return; }
					detailRow = detailRowFor(tr);
				}
				if (!detailRow) { return; }
				e.stopPropagation();
				e.preventDefault();
				detailRow.style.display = (detailRow.style.display === 'none') ? '' : 'none';
			}, true);

			// Own search box: filter entries by ID or Invoice No.
			try {
				if (new URLSearchParams(window.location.search).get('cal')) {
					var idSearchBox = document.createElement('div');
					idSearchBox.id = 'cffdr10-id-search-box';
					idSearchBox.className = 'postbox';
					idSearchBox.style.cssText = 'padding:10px 12px;margin:14px 0;';
					idSearchBox.innerHTML = '<label><strong style="margin-right:6px;">Search by ID or Invoice No:</strong><input type="text" id="cffdr10-id-search-input" size="22" style="margin-right:8px;"></label><button type="button" id="cffdr10-id-search-btn" class="button button-primary" style="margin-right:8px;">Search</button><button type="button" id="cffdr10-id-search-clear" class="button">Clear</button><br>';
					var usernameEl = null;
					var usernameLen = Infinity;
					document.querySelectorAll('div,p,label,span,td').forEach(function (el) {
						var t = el.textContent || '';
						if (t.toLowerCase().indexOf('username:') === -1) { return; }
						if (t.length < usernameLen) { usernameLen = t.length; usernameEl = el; }
					});
					var usernameAnchor = usernameEl ? (usernameEl.closest('form') || usernameEl.parentElement) : null;
					idSearchBox.className = '';
					idSearchBox.style.cssText = 'display:inline-flex;align-items:center;gap:6px;border:1px solid #ccd0d4;background:#f6f7f7;padding:8px 10px;';
					var resetBtn = null;
					document.querySelectorAll('button, input[type="submit"], input[type="button"], a').forEach(function (btn) {
						if (resetBtn) { return; }
						var bt = ((btn.textContent || btn.value || '').trim().toLowerCase());
						if (bt === 'reset') { resetBtn = btn; }
					});
					idSearchBox.className = '';
					if (resetBtn) {
						idSearchBox.style.cssText = 'display:inline-flex;align-items:center;gap:6px;float:right;margin:0 0 0 auto;border:1px solid #ccd0d4;background:#f6f7f7;padding:8px 10px;vertical-align:middle;';
						resetBtn.insertAdjacentElement('afterend', idSearchBox);
					} else if (usernameAnchor) {
						idSearchBox.style.cssText = 'display:flex;justify-content:flex-end;align-items:center;gap:6px;margin:8px 0 0;border:1px solid #ccd0d4;background:#f6f7f7;padding:8px 10px;';
						usernameAnchor.insertAdjacentElement('afterend', idSearchBox);
					} else {
						var idSearchContent = document.getElementById('wpbody-content') || document.body;
						idSearchContent.insertBefore(idSearchBox, idSearchContent.firstChild);
					}

					var refreshIdSearchMonths = function () {
						var isMonthRow = function (row) {
							return row && row.querySelectorAll('td').length === 1 && /^[A-Z][a-z]+ \d{4}$/i.test((row.textContent || '').trim());
						};
						document.querySelectorAll('table tr').forEach(function (m) {
							if (!isMonthRow(m)) { return; }
							var has = false;
							var n = m.nextElementSibling;
							while (n && !isMonthRow(n)) {
								if (n.querySelectorAll('td').length >= 3 && n.style.display !== 'none') { has = true; break; }
								n = n.nextElementSibling;
							}
							m.style.display = has ? '' : 'none';
						});
					};
					var restoreIdSearchRows = function () {
						entryRowsList().forEach(function (tr) {
							tr.style.display = '';
							var d = detailRowFor(tr);
							if (d) { d.style.display = (showAllBox && !showAllBox.checked) ? 'none' : ''; }
						});
						refreshIdSearchMonths();
					};
					var applyIdOrInvoiceSearch = function () {
						var inputEl = document.getElementById('cffdr10-id-search-input');
						var term = inputEl ? (inputEl.value || '').trim() : '';
						if (!/^\d+$/.test(term)) { restoreIdSearchRows(); return; }
						var map = window.cffdr10InvoiceMap || {};
						entryRowsList().forEach(function (tr) {
							var cells = tr.querySelectorAll('td');
							var entryId = (cells[1].textContent || '').trim();
							var invoiceNo = map[entryId] ? String(map[entryId]) : entryId;
							var show = (entryId === term || invoiceNo === term);
							tr.style.display = show ? '' : 'none';
							var d = detailRowFor(tr);
							if (d) { d.style.display = (show && (!showAllBox || showAllBox.checked)) ? '' : 'none'; }
						});
						refreshIdSearchMonths();
					};
					var idSearchInput = document.getElementById('cffdr10-id-search-input');
					var idSearchBtn = document.getElementById('cffdr10-id-search-btn');
					var idSearchClear = document.getElementById('cffdr10-id-search-clear');
					if (idSearchBtn) { idSearchBtn.addEventListener('click', applyIdOrInvoiceSearch); }
					if (idSearchInput) {
						idSearchInput.addEventListener('keydown', function (e) {
							if (e.key === 'Enter') { e.preventDefault(); applyIdOrInvoiceSearch(); }
						});
						idSearchInput.addEventListener('input', function () {
							if (!/^\d+$/.test((idSearchInput.value || '').trim())) { restoreIdSearchRows(); }
						});
					}
					if (idSearchClear) {
						idSearchClear.addEventListener('click', function () {
							if (idSearchInput) { idSearchInput.value = ''; }
							restoreIdSearchRows();
						});
					}
				}
			} catch (e) {}
		});
		</script>
		<?php
	}
);

function cffdr_download_url( string $key, bool $inline = false ): string {
	$args = array(
		'action'   => 'cffdr_download',
		'file'     => $key,
		'_wpnonce' => wp_create_nonce( 'cffdr_download' ),
	);
	if ( $inline ) {
		$args['inline'] = '1';
	}
	return add_query_arg( $args, admin_url( 'admin-post.php' ) );
}

function cffdr_script_url( string $key ): string {
	return add_query_arg(
		array(
			'action'   => 'cffdr_script',
			'script'   => $key,
			'_wpnonce' => wp_create_nonce( 'cffdr_script' ),
		),
		admin_url( 'admin-post.php' )
	);
}

function cffdr_render_page(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( 'You do not have permission to view this page.' );
	}

	$last   = get_option( CFFDR_OPT_LAST, array() );
	$files  = cffdr_files();
	$notice = get_transient( 'cffdr_notice_' . get_current_user_id() );
	if ( $notice ) {
		delete_transient( 'cffdr_notice_' . get_current_user_id() );
	}

	?>
	<div class="wrap cffcr">
		<h1>Drinks Report</h1>

		<?php if ( is_array( $notice ) ) : ?>
			<div class="notice notice-<?php echo esc_attr( $notice['type'] ); ?> is-dismissible">
				<p><?php echo esc_html( $notice['message'] ); ?></p>
			</div>
		<?php endif; ?>

		<?php if ( ! empty( $last['warnings'] ) ) : ?>
			<div class="notice notice-warning">
				<p><?php echo esc_html( implode( ' ', (array) $last['warnings'] ) ); ?></p>
			</div>
		<?php endif; ?>

		<?php if ( ! empty( $last['time'] ) ) : ?>
			<p class="cffcr-muted">
				Last refreshed <strong><?php echo esc_html( mysql2date( 'j M Y, H:i', $last['time'] ) ); ?></strong>
				&middot; form <?php echo (int) $last['form_id']; ?>
				&middot; <?php echo (int) $last['total']; ?> entries retrieved
			</p>

			<div class="cffcr-cards">
				<div class="cffcr-card">
					<p class="l">Bookings</p>
					<div class="v"><?php echo (int) $last['bookings']; ?></div>
					<p class="s"><?php echo (int) ( $last['lines'] ?? 0 ); ?> order lines</p>
				</div>
				<div class="cffcr-card">
					<p class="l">Total value</p>
					<div class="v">&pound;<?php echo esc_html( number_format( (float) $last['value'], 2 ) ); ?></div>
					<p class="s">Across all bookings</p>
				</div>
				<div class="cffcr-card">
					<p class="l">Drinks</p>
					<div class="v"><?php echo (int) ( $last['drinks'] ?? 0 ); ?></div>
					<p class="s">bottles, cans and packages</p>
				</div>
				<div class="cffcr-card <?php echo $last['paid'] < $last['bookings'] ? 'warn' : ''; ?>">
					<p class="l">Paid</p>
					<div class="v"><?php echo (int) $last['paid']; ?></div>
					<p class="s">of <?php echo (int) $last['bookings']; ?> bookings</p>
				</div>
			</div>
		<?php else : ?>
			<p class="cffcr-muted">No drinks report has been generated yet. Press <strong>Refresh now</strong> to build the first one.</p>
		<?php endif; ?>

		<h2>Refresh</h2>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="cffdr_refresh">
			<?php wp_nonce_field( 'cffdr_refresh' ); ?>

			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="cffdr_form_id">Form ID</label></th>
					<td>
						<input type="number" min="1" step="1" class="small-text" id="cffdr_form_id" name="cffdr_form_id" value="<?php echo (int) cffdr_form_id(); ?>">
						<p class="description">Calculated Fields Form that holds the Drinks Orders.</p>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="cffdr_exclude">Excluded entry IDs</label></th>
					<td>
						<input type="text" class="regular-text" id="cffdr_exclude" name="cffdr_exclude" value="<?php echo esc_attr( cffdr_exclude_raw() ); ?>">
						<p class="description">Comma separated, e.g. <code>26, 27</code>. Test or duplicate submissions listed here are left out of every file.</p>
					</td>
				</tr>
			</table>

			<p class="submit">
				<button type="submit" class="button button-primary button-hero">Refresh now</button>
				<span class="cffcr-muted">Reads the entries, rebuilds all five files and records what changed.</span>
			</p>
		</form>

		<h2>Files</h2>
		<table class="widefat striped cffcr-files">
			<tbody>
			<?php foreach ( $files as $key => $file ) : ?>
				<?php
				$exists = is_readable( $file['path'] );
				$when   = $exists ? wp_date( 'j M Y, H:i', filemtime( $file['path'] ) ) : '';
				$size   = $exists ? size_format( filesize( $file['path'] ) ) : '';
				?>
				<tr>
					<td><strong><?php echo esc_html( $file['label'] ); ?></strong></td>
					<td><?php echo $exists ? esc_html( $when ) : '<span class="cffcr-muted">not generated yet</span>'; ?></td>
					<td><?php echo $exists ? esc_html( $size ) : ''; ?></td>
					<td>
						<?php if ( $exists ) : ?>
							<a class="button button-small" href="<?php echo esc_url( cffdr_download_url( $key ) ); ?>">Download</a>
							<?php if ( 'report' === $key ) : ?>
								<a class="button button-small" href="<?php echo esc_url( cffdr_download_url( $key, true ) ); ?>" target="_blank" rel="noopener">Open in new tab</a>
							<?php endif; ?>
						<?php endif; ?>
					</td>
				</tr>
			<?php endforeach; ?>
			</tbody>
		</table>

		<h2>Windows Refresh Scripts</h2>
		<p class="cffcr-muted">
			Download all files to the same folder, then double-click <code>refresh-drinks-report.bat</code> to refresh the resources. This will reindex the site and update all files in the Drinks Report folder on your computer. Once complete, you can open a report.
		</p>
		<p class="cffcr-muted">
			The PowerShell script is configured for https://theyorkshireweddingawards.uk. It reads credentials from <code>opencode.json</code>, if available; otherwise, it prompts you for a WordPress username and application password. Neither file stores your password. The form ID and exclusions are taken from this page.
		</p>
		<table class="widefat striped cffcr-files">
			<tbody>
				<tr>
					<td><strong>Batch file</strong></td>
					<td><code>refresh-drinks-report.bat</code></td>
					<td><a class="button button-small" href="<?php echo esc_url( cffdr_script_url( 'bat' ) ); ?>">Download</a></td>
				</tr>
				<tr>
					<td><strong>PowerShell script</strong></td>
					<td><code>refresh-drinks-report.ps1</code></td>
					<td><a class="button button-small" href="<?php echo esc_url( cffdr_script_url( 'ps1' ) ); ?>">Download</a></td>
				</tr>
			</tbody>
		</table>

		<h2>Changes Since The Last Refresh</h2>
		<?php if ( empty( $last ) ) : ?>
			<p class="cffcr-muted">Nothing recorded yet.</p>
		<?php elseif ( ! empty( $last['first_run'] ) ) : ?>
			<p class="cffcr-muted">This was the baseline run, so no changes were listed. From now on only new or edited submissions appear here.</p>
		<?php elseif ( empty( $last['recent_rows'] ) ) : ?>
			<p class="cffcr-muted">No changes since the last refresh<?php echo $last['removed'] > 0 ? ' (' . (int) $last['removed'] . ' entr' . ( 1 === (int) $last['removed'] ? 'y' : 'ies' ) . ' removed from the form)' : ''; ?>.</p>
		<?php else : ?>
			<p class="cffcr-muted">
				<?php echo (int) $last['new']; ?> new &middot;
				<?php echo (int) $last['updated']; ?> updated &middot;
				<?php echo (int) $last['removed']; ?> removed &middot;
				<?php echo (int) $last['recent_rows']; ?> line<?php echo 1 === (int) $last['recent_rows'] ? '' : 's'; ?> listed.
			</p>
			<table class="widefat striped">
				<thead>
					<tr><th>Company</th><th>Product</th><th>Qty</th><th>Line total</th></tr>
				</thead>
				<tbody>
				<?php foreach ( $last['recent'] as $row ) : ?>
					<tr>
						<td><?php echo esc_html( $row['company'] ); ?></td>
						<td><?php echo esc_html( $row['product'] ); ?></td>
						<td><?php echo (int) $row['qty']; ?></td>
						<td>&pound;<?php echo esc_html( $row['total'] ); ?></td>
					</tr>
				<?php endforeach; ?>
				</tbody>
			</table>
		<?php endif; ?>

		<h2>Baseline</h2>
		<p class="cffcr-muted">
			Clearing the baseline makes the next refresh start from scratch: every submission is treated as already known,
			so the recent-additions files come back empty.
		</p>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" onsubmit="return confirm('Clear the stored baseline? The next refresh will list no changes.');">
			<input type="hidden" name="action" value="cffdr_reset">
			<?php wp_nonce_field( 'cffdr_reset' ); ?>
			<button type="submit" class="button">Clear baseline</button>
		</form>

		<h2>Archive</h2>
		<div class="cffcr-card cffcr-archive" style="margin-top:14px;">
			<?php $archive_years = cffdr_archive_years(); ?>
			<?php $next_archive_year = cffdr_next_archive_year(); ?>

			<?php if ( empty( $archive_years ) ) : ?>
				<p class="cffcr-muted" style="margin-bottom:12px;">No archived reports yet. Use the button below to create the <?php echo esc_html( $next_archive_year ); ?> archive.</p>
			<?php else : ?>
				<?php $archive_first = true; ?>
				<?php foreach ( $archive_years as $archive_year ) : ?>
					<?php $archive_files = cffdr_archive_files( $archive_year ); ?>
					<h3 style="margin:<?php echo $archive_first ? '0' : '18px'; ?> 0 6px;font-size:13px;"><?php echo esc_html( $archive_year ); ?> Archive Information</h3>
					<?php $archive_first = false; ?>
					<p class="cffcr-muted">Frozen copies of the files above, saved in the archive folder. They are not updated by future refreshes.</p>
					<p class="cffcr-muted" style="margin:0 0 12px;">Archive folder on this server: <code><?php echo esc_html( cffdr_archive_dir() ); ?></code></p>
					<table class="widefat striped cffcr-files" style="margin-top:8px;">
						<tbody>
						<?php foreach ( $archive_files as $archive_key => $archive_file ) : ?>
							<?php
							$archive_exists = is_readable( $archive_file['path'] );
							$archive_when   = $archive_exists ? wp_date( 'j M Y, H:i', filemtime( $archive_file['path'] ) ) : '';
							$archive_size   = $archive_exists ? size_format( filesize( $archive_file['path'] ) ) : '';
							?>
							<tr>
								<td>
									<strong><?php echo esc_html( $archive_file['label'] ); ?></strong><br>
									<code><?php echo esc_html( basename( $archive_file['path'] ) ); ?></code>
								</td>
								<td><?php echo $archive_exists ? esc_html( $archive_when ) : '<span class="cffcr-muted">not archived yet</span>'; ?></td>
								<td><?php echo esc_html( $archive_size ); ?></td>
								<td>
									<?php if ( $archive_exists ) : ?>
										<a class="button button-small" href="<?php echo esc_url( cffdr_download_url( $archive_key ) ); ?>">Download</a>
										<?php if ( 'html' === $archive_file['ext'] ) : ?>
											<a class="button button-small" href="<?php echo esc_url( cffdr_download_url( $archive_key, true ) ); ?>" target="_blank" rel="noopener">Open in new tab</a>
										<?php endif; ?>
									<?php endif; ?>
								</td>
							</tr>
						<?php endforeach; ?>
						</tbody>
					</table>
				<?php endforeach; ?>
			<?php endif; ?>

			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="cffdr_archive_create">
				<?php wp_nonce_field( 'cffdr_archive_create' ); ?>
				<input type="hidden" name="cffdr_archive_year" value="<?php echo esc_attr( $next_archive_year ); ?>">
				<div style="display:flex;flex-wrap:wrap;align-items:center;gap:12px;margin:14px 0 0;">
					<button type="submit" class="button button-primary" style="flex:0 0 auto;">Generate New Archive</button>
					<p class="cffcr-muted" style="margin:0;flex:1 1 260px;">Press the button to generate a new Archive record for each year when you are ready to save the existing entry.</p>
				</div>
			</form>
		</div>
	</div>

	<style>
		.cffcr .cffcr-muted { color: #646970; }
		.cffcr-cards { display: grid; gap: 12px; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); margin: 14px 0 26px; max-width: 900px; }
		.cffcr-card { background: #fff; border: 1px solid #dcdcde; border-radius: 8px; padding: 14px 16px; box-shadow: 0 1px 1px rgba(0,0,0,.04); }
		.cffcr-card-wide { grid-column: span 2; }
		.cffcr-card .l { margin: 0 0 6px; font-size: 11px; letter-spacing: .06em; text-transform: uppercase; color: #646970; }
		.cffcr-card .v { font-size: 28px; font-weight: 600; line-height: 1; }
		.cffcr-card .s { margin: 6px 0 0; font-size: 12px; color: #646970; }
		.cffcr-card.warn .v { color: #b32d2e; }
		.cffcr-files td { vertical-align: middle; }
	</style>
	<?php
}

/* -------------------------------------------------------------------------
 * Drinks actions
 * ---------------------------------------------------------------------- */

add_action(
	'admin_post_cffdr_refresh',
	static function () {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'You do not have permission to do that.' );
		}
		check_admin_referer( 'cffdr_refresh' );

		if ( isset( $_POST['cffdr_form_id'] ) ) {
			update_option( CFFDR_OPT_FORM, max( 1, (int) $_POST['cffdr_form_id'] ), false );
		}
		if ( isset( $_POST['cffdr_exclude'] ) ) {
			$raw = sanitize_text_field( wp_unslash( $_POST['cffdr_exclude'] ) );
			update_option( CFFDR_OPT_EXCLUDE, $raw, false );
		}

		$result = cffdr_generate();

		cffcr_schedule_delayed_refresh();

		if ( is_wp_error( $result ) ) {
			$notice = array(
				'type'    => 'error',
				'message' => 'Nothing was generated: ' . $result->get_error_message(),
			);
		} else {
			$message = sprintf(
				'Drinks report refreshed: %d bookings, %d drinks, %s GBP total. %s',
				$result['bookings'],
				$result['drinks'],
				number_format( (float) $result['value'], 2 ),
				$result['first_run']
					? 'Baseline saved - future refreshes list only new or edited submissions.'
					: sprintf( '%d new, %d updated, %d removed since the last refresh.', $result['new'], $result['updated'], $result['removed'] )
			);

			if ( ! empty( $result['warnings'] ) ) {
				$message .= ' ' . implode( ' ', $result['warnings'] );
			}

			$notice = array(
				'type'    => empty( $result['warnings'] ) ? 'success' : 'warning',
				'message' => $message,
			);
		}

		set_transient( 'cffdr_notice_' . get_current_user_id(), $notice, 120 );
		wp_safe_redirect( admin_url( 'admin.php?page=' . CFFDR_SLUG ) );
		exit;
	}
);

add_action(
	'admin_post_cffdr_reset',
	static function () {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'You do not have permission to do that.' );
		}
		check_admin_referer( 'cffdr_reset' );

		delete_option( CFFDR_OPT_STATE );
		delete_option( CFFDR_OPT_LAST );

		set_transient(
			'cffdr_notice_' . get_current_user_id(),
			array(
				'type'    => 'success',
				'message' => 'Baseline cleared. The next refresh will treat every submission as known.',
			),
			120
		);

		wp_safe_redirect( admin_url( 'admin.php?page=' . CFFDR_SLUG ) );
		exit;
	}
);

add_action(
	'admin_post_cffdr_download',
	static function () {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'You do not have permission to download this file.' );
		}
		check_admin_referer( 'cffdr_download' );

		$key    = isset( $_GET['file'] ) ? sanitize_key( wp_unslash( $_GET['file'] ) ) : '';
		$inline = isset( $_GET['inline'] ) && '1' === $_GET['inline'];

		cffdr_stream( $key, $inline );
	}
);

add_action(
	'admin_post_cffdr_archive_create',
	static function () {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'You do not have permission to do that.' );
		}
		check_admin_referer( 'cffdr_archive_create' );

		$year          = isset( $_POST['cffdr_archive_year'] ) ? sanitize_text_field( wp_unslash( $_POST['cffdr_archive_year'] ) ) : '';
		$year          = cffdr_archive_year( $year );
		$exists_before = in_array( $year, cffdr_archive_years(), true );
		$result        = cffdr_generate( $year );
		$exists_after  = in_array( $year, cffdr_archive_years(), true );

		if ( is_wp_error( $result ) ) {
			$notice = array(
				'type'    => 'error',
				'message' => $year . ' archive not created: ' . $result->get_error_message(),
			);
		} elseif ( $exists_after && ! $exists_before ) {
			$notice = array(
				'type'    => 'success',
				'message' => $year . ' archive created. Those files will not be updated by future refreshes.',
			);
		} elseif ( $exists_after ) {
			$notice = array(
				'type'    => 'success',
				'message' => $year . ' archive already exists and was left unchanged.',
			);
		} else {
			$notice = array(
				'type'    => 'error',
				'message' => $year . ' archive was not created. Press Refresh now first, then try again.',
			);
		}

		set_transient( 'cffdr_notice_' . get_current_user_id(), $notice, 120 );

		wp_safe_redirect( admin_url( 'admin.php?page=' . CFFDR_SLUG ) );
		exit;
	}
);

add_action(
	'admin_post_cffdr_script',
	static function () {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'You do not have permission to download this script.' );
		}
		check_admin_referer( 'cffdr_script' );

		$key = isset( $_GET['script'] ) ? sanitize_key( wp_unslash( $_GET['script'] ) ) : '';

		cffdr_send_client_file( $key );
	}
);


add_action(
	'rest_api_init',
	static function () {
		register_rest_route(
			'cffdr/v1',
			'/refresh',
			array(
				'methods'             => 'POST',
				'permission_callback' => static fn() => current_user_can( 'manage_options' ),
				'callback'            => static function ( WP_REST_Request $request ) {
					$params = (array) $request->get_json_params();

					if ( isset( $params['form_id'] ) ) {
						update_option( CFFDR_OPT_FORM, max( 1, (int) $params['form_id'] ), false );
					}

					if ( isset( $params['exclude'] ) ) {
						$exclude = $params['exclude'];
						if ( is_array( $exclude ) ) {
							$exclude = implode( ',', array_map( 'intval', $exclude ) );
						}
						update_option( CFFDR_OPT_EXCLUDE, sanitize_text_field( (string) $exclude ), false );
					}

					$result = cffdr_generate();
					if ( function_exists( 'cffcr_schedule_delayed_refresh' ) ) {
						cffcr_schedule_delayed_refresh();
					}
					if ( is_wp_error( $result ) ) {
						return new WP_Error( $result->get_error_code(), $result->get_error_message(), array( 'status' => 500 ) );
					}
					return new WP_REST_Response( $result, 200 );
				},
			)
		);

		register_rest_route(
			'cffdr/v1',
			'/status',
			array(
				'methods'             => 'GET',
				'permission_callback' => static fn() => current_user_can( 'manage_options' ),
				'callback'            => static function () {
					$files = array();
					foreach ( cffdr_files() as $key => $file ) {
						$files[ $key ] = array(
							'exists' => is_readable( $file['path'] ),
							'size'   => is_readable( $file['path'] ) ? filesize( $file['path'] ) : 0,
							'mtime'  => is_readable( $file['path'] ) ? wp_date( 'c', filemtime( $file['path'] ) ) : null,
						);
					}

					return new WP_REST_Response(
						array(
							'last'     => get_option( CFFDR_OPT_LAST, array() ),
							'files'    => $files,
							'form_id'  => cffdr_form_id(),
							'excluded' => cffdr_exclude_ids(),
						),
						200
					);
				},
			)
		);

		register_rest_route(
			'cffdr/v1',
			'/file/(?P<key>[a-z0-9-]+)',
			array(
				'methods'             => 'GET',
				'permission_callback' => static fn() => current_user_can( 'manage_options' ),
				'callback'            => static function ( WP_REST_Request $request ) {
					$key  = $request->get_param( 'key' );
					$file = cffdr_resolve_file_key( (string) $key );

					if ( null === $file || ! is_readable( $file['path'] ) ) {
						return new WP_Error( 'cffdr_missing', 'File not generated yet.', array( 'status' => 404 ) );
					}

					cffdr_stream( $key, false );
				},
			)
		);
	}
);

/* -------------------------------------------------------------------------
 * Shortcode: catering menu display
 * ---------------------------------------------------------------------- */

/**
 * Shortcode: [cff-menu] — render the catering menu nicely.
 *
 * Outputs the starter / main / dessert menu tallies for the current catering
 * report data. Usage: [cff-menu] or [cff-menu class="my-menu"].
 */
function cffcr_shortcode_menu( array $atts ): string {
	$atts = shortcode_atts( array( 'class' => 'cff-menu' ), $atts, 'cff-menu' );

	$cached = get_option( 'cffcr_sc_menu', array() );
	if ( empty( $cached ) || ! is_array( $cached ) ) {
		return '<p class="cff-menu-empty">Menu not available yet. Please refresh the catering report.</p>';
	}

	$courses = array(
		array( 'course' => 'Starter', 'rows' => (array) ( $cached['starter_rows'] ?? array() ) ),
		array( 'course' => 'Main', 'rows' => (array) ( $cached['main_rows'] ?? array() ) ),
		array( 'course' => 'Dessert', 'rows' => (array) ( $cached['dessert_rows'] ?? array() ) ),
	);

	$sections = '';
	foreach ( $courses as $course ) {
		$rows = (array) $course['rows'];
		if ( empty( $rows ) ) {
			continue;
		}
		$items = '';
		foreach ( $rows as $row ) {
			$items .= '<li>' . esc_html( (string) $row['label'] ) . ' <span class="cff-menu-count">' . (int) $row['count'] . '</span></li>';
		}
		$sections .= '<div class="cff-menu-section cff-menu-' . sanitize_title( $course['course'] ) . '">'
			. '<h2 class="cff-menu-title">' . esc_html( $course['course'] . 's' ) . '</h2>'
			. '<ul class="cff-menu-list">' . $items . '</ul></div>';
	}

	$html  = '<div class="' . esc_attr( (string) $atts['class'] ) . ' cff-menu-wrap">';
	$html .= '<style>
.cff-menu-wrap .cff-menu-section { background:#fff; border:1px solid #e6e2db; border-radius:16px; padding:18px 20px; margin:0 0 14px; }
.cff-menu-wrap .cff-menu-title { font-size:13px; font-weight:700; letter-spacing:.1em; text-transform:uppercase; color:#6f6b64; margin:0 0 10px; }
.cff-menu-wrap .cff-menu-list { list-style:none; margin:0; padding:0; display:grid; gap:6px; }
.cff-menu-wrap .cff-menu-list li { display:flex; justify-content:space-between; gap:12px; font-size:14px; }
.cff-menu-wrap .cff-menu-count { font-weight:700; color:#7c4dff; }
</style>';
	$html .= $sections;
	$html .= '</div>';

	return $html;
}
add_shortcode( 'cff-menu', 'cffcr_shortcode_menu' );

/**
 * Shortcode: [cff-table-plan] — render the catering table plan nicely.
 *
 * Outputs the table plan (tables of 10, TBC padding, Costello 12-cap) for the
 * current catering report data.
 *
 * Add archive="2026" (or year="2026") to render the frozen archive snapshot
 * for that year instead of the live data. The same shortcode works for
 * future years — only the year value changes.
 */
function cffcr_shortcode_table_plan( array $atts ): string {
	$atts = shortcode_atts(
		array(
			'class'   => 'cff-table-plan',
			'archive' => '',
			'year'    => '',
		),
		$atts,
		'cff-table-plan'
	);

	$archive_year = trim( (string) ( $atts['archive'] ?? '' ) );
	if ( '' === $archive_year ) {
		$archive_year = trim( (string) ( $atts['year'] ?? '' ) );
	}

	if ( '' !== $archive_year ) {
		$archive_year = cffcr_archive_year( $archive_year );
		$cached       = cffcr_archive_tableplan_entries( $archive_year );
		if ( empty( $cached ) || ! is_array( $cached ) ) {
			return '<p class="cff-tp-empty">Archived table plan for ' . esc_html( $archive_year ) . ' not available yet. Please refresh the catering report once to create the archive snapshot.</p>';
		}
	} else {
		$cached = get_option( 'cffcr_sc_tableplan', array() );
		if ( empty( $cached ) || ! is_array( $cached ) ) {
			return '<p class="cff-tp-empty">Table plan not available yet. Please refresh the catering report.</p>';
		}
	}

	$tables = cffcr_table_plan_tables( (array) $cached );
	// Table 7: hard-code the seating order (rows 1 - 10).
	if ( isset( $tables[6] ) && is_array( $tables[6] ) ) {
		$tbl7_order = array(
			'Tim Lichfield', 'Neil Smith', 'Oliver Parker', 'Aiden Sheard',
			'Andy Makin', 'Elaine Makin', 'Josh English', 'Lewis Roberts',
			'Sally Makin', 'Mitch Everson',
		);
		$tbl7 = $tables[6];
		$placed = array();
		foreach ( $tbl7_order as $nw ) {
			$found = null;
			foreach ( $tbl7 as $i => $g ) {
				if ( 0 === strcasecmp( trim( (string) ( $g['name'] ?? '' ) ), $nw ) ) {
					$found = $g;
					unset( $tbl7[ $i ] );
					break;
				}
			}
			if ( null === $found ) {
				$found = array( 'name' => $nw, 'company' => 'SUIT ONE SUIT ALL', 'type' => '', 'group' => '' );
			}
			$found['name'] = $nw;
			if ( false !== stripos( (string) ( $found['company'] ?? '' ), 'suit one' ) ) {
				$found['company'] = 'SUIT ONE SUIT ALL';
			}
			$placed[] = $found;
		}
		$tables[6] = $placed;
	}
	$tbc = array();
	for ( $i = 0; $i < 10; $i++ ) { $tbc[] = array( 'name' => 'TBC', 'company' => 'TBC', 'type' => '', 'group' => '' ); }
	while ( count( $tables ) < 24 ) { $tables[] = $tbc; }

	$blocks = array();
	$ti = 1;
	usort( $tables, static function ( $a, $b ) {
		$ta = (int) preg_replace( '/[^0-9]/', '', (string) ( $a[0][0] ?? '' ) );
		$tb = (int) preg_replace( '/[^0-9]/', '', (string) ( $b[0][0] ?? '' ) );
		return $ta <=> $tb;
	} );
	foreach ( $tables as $table ) {
		if ( 23 === $ti ) { $ti++; continue; }
		if ( 24 === $ti ) { $ti++; continue; }
		$display = array_values( array_filter( (array) $table, static function ( $g ) { return ! cffcr_is_hidden_guest( (string) ( $g['name'] ?? '' ) ); } ) );
		$max_size = 10;
		$is_costello = false;
		foreach ( $display as $gg ) {
			if ( stripos( (string) ( $gg['company'] ?? '' ), 'costello' ) !== false ) {
				$is_costello = true;
			}
		}
		if ( $is_costello ) {
			$max_size = 12;
		}
		if ( 1 === $ti ) {
			$max_size = 9;
			$display = array_slice( $display, 0, 9 );
		}
		if ( 2 === $ti ) {
			$max_size = 9;
			$display = array_slice( $display, 0, 9 );
		}
		if ( 5 === $ti ) {
			$max_size = 12;
		}
		if ( 6 === $ti ) {
			$max_size = 11;
			$display = array_slice( $display, 0, 11 );
		}
		if ( 12 === $ti ) {
			$max_size = 10;
			$display = array_slice( $display, 0, 10 );
		}
		if ( 22 === $ti ) {
			$max_size = 12;
		}
		while ( count( $display ) < $max_size ) {
			$pad_label    = ( 21 === $ti ) ? 'Slater Menswear' : 'TBC';
			$display[]    = array( 'name' => $pad_label, 'company' => $pad_label, 'type' => '', 'group' => '' );
		}
		$rows = '';
		foreach ( $display as $gg ) {
			$disp_company = trim( preg_replace( '/\s*\([^)]*\)\s*$/', '', (string) ( $gg['company'] ?? '' ) ) );
		$disp_company = trim( str_ireplace( ' & Spa', '', $disp_company ) );
			$rows .= '<tr><td>' . esc_html( cffcr_title_case( (string) ( $gg['name'] ?? '' ) ) ) . '</td><td>' . esc_html( $disp_company ) . '</td></tr>';
		}
		$qty = 0;
		foreach ( $table as $_g ) {
			if ( 'TBC' !== (string) ( $_g['name'] ?? '' ) && 'TBC' !== (string) ( $_g['company'] ?? '' ) ) {
				$qty++;
			}
		}
		$blocks[] = '<div class="cff-tp-block"><h3 class="cff-tp-title">Table ' . (int) $ti . ' (' . (int) $qty . ')</h3><table class="cff-tp-table"><tbody>' . $rows . '</tbody></table></div>';
		$ti++;
	}

	/* A single card left over in the last row sits in the middle column. */
	$block_count = count( $blocks );
	if ( $block_count > 0 && 1 === $block_count % 3 ) {
		$blocks[ $block_count - 1 ] = str_replace( 'class="cff-tp-block"', 'class="cff-tp-block cff-tp-center"', $blocks[ $block_count - 1 ] );
	}
	$blocks = implode( '', $blocks );

	$html  = '<div class="' . esc_attr( (string) $atts['class'] ) . ' cff-tp-wrap">';
	$html .= '<style>
.cff-tp-wrap { display:grid; grid-template-columns: repeat(3, minmax(0,1fr)); gap:14px; text-align:left; }
.cff-tp-wrap .cff-tp-block { background:#fff; border:1px solid #e6e2db; border-radius:16px; padding:16px 20px; margin:0; box-shadow:0 1px 2px rgba(0,0,0,.04); transition:background .18s ease, border-color .18s ease, box-shadow .18s ease, transform .18s ease; }
.cff-tp-wrap .cff-tp-block:nth-child(even) { background:#f3f0ff; border-color:#e2dcf5; }
.cff-tp-wrap .cff-tp-block:hover { background:#fce4ee; border-color:#d1246d; box-shadow:0 6px 16px rgba(209,36,109,.22); transform:translateY(-2px); }
.cff-tp-wrap .cff-tp-block:nth-child(even):hover { background:#f9dcea; border-color:#d1246d; }
.cff-tp-wrap .cff-tp-block:hover .cff-tp-title { color:#d1246d; }
.cff-tp-wrap .cff-tp-title { font-size:14px; font-weight:800; letter-spacing:.1em; text-transform:uppercase; color:#5b3fb0; margin:0 0 10px; }
.cff-tp-wrap .cff-tp-block:nth-child(even) .cff-tp-title { color:#4a2f9a; }
.cff-tp-wrap .cff-tp-table { width:100%; border-collapse:collapse; font-size:14px; }
.cff-tp-wrap .cff-tp-table td { padding:8px 10px; border-bottom:1px solid #e6e2db; }
.cff-tp-wrap .cff-tp-table tr:last-child td { border-bottom:none; }
@media (min-width: 901px) { .cff-tp-wrap .cff-tp-block.cff-tp-center { grid-column: 2 / 3; } }
@media (max-width: 900px) { .cff-tp-wrap { grid-template-columns: repeat(2, minmax(0,1fr)); } }
@media (max-width: 600px) { .cff-tp-wrap { grid-template-columns: 1fr; } }
</style>';
	$html .= $blocks;
	$html .= '</div>';

	return $html;
}
add_shortcode( 'cff-table-plan', 'cffcr_shortcode_table_plan' );

/* -------------------------------------------------------------------------
 * Auto-refresh on new submission (manual buttons remain as backup)
 * ---------------------------------------------------------------------- */

/* -------------------------------------------------------------------------
 * Auto-refresh on new submission (manual buttons remain as backup)
 * ---------------------------------------------------------------------- */

/**
 * Regenerate the report(s) affected by a new/updated entry.
 *
 * @param int $form_id Calculated Fields Form id or Gravity Forms form id.
 */
function cffcr_auto_refresh( int $form_id ): void {
	// Re-entrancy guard.
	static $running = false;
	if ( $running ) {
		return;
	}
	$running = true;

	try {
		if ( 9 === $form_id || 8 === $form_id || 10 === $form_id ) {
			// Catering report depends on catering (9) and tickets (6).
			if ( 9 === $form_id ) {
				cffcr_generate();
			}
			if ( 8 === $form_id ) {
				cffsp_generate();
			}
			if ( 10 === $form_id ) {
				cffd_generate();
			}
		}
	} catch ( \Throwable $e ) {
		// Silent: manual refresh buttons remain as backup.
	}
	$running = false;
	cffcr_schedule_delayed_refresh();
}

/**
 * Schedule a delayed refresh 5 minutes after the last update.
 */
function cffcr_schedule_delayed_refresh(): void {
	if ( ! function_exists( 'wp_schedule_single_event' ) ) {
		return;
	}
	if ( function_exists( 'wp_clear_scheduled_hook' ) ) {
		wp_clear_scheduled_hook( 'cffcr_delayed_refresh' );
	}
	wp_schedule_single_event( time() + 300, 'cffcr_delayed_refresh' );
}

add_action(
	'cffcr_delayed_refresh',
	static function () {
		try {
			if ( function_exists( 'cffcr_generate' ) ) {
				cffcr_generate();
			}
		} catch ( \Throwable $e ) {
		}
		try {
			if ( function_exists( 'cffdr_generate' ) ) {
				cffd_generate();
			}
		} catch ( \Throwable $e ) {
		}
		try {
			if ( function_exists( 'cfftr_generate' ) ) {
				cfftr_generate();
			}
		} catch ( \Throwable $e ) {
		}
		try {
			if ( function_exists( 'cffsp_generate' ) ) {
				cffsp_generate();
			}
		} catch ( \Throwable $e ) {
		}
	}
);

/* Gravity Forms: tickets (form 6) — regenerates tickets + catering (Payment Status depends on tickets). */
add_action(
	'gform_after_submission_6',
	static function ( $entry, $form ) {
		if ( ! function_exists( 'cfftr_generate' ) ) {
			return;
		}
		try {
			cfftr_generate();
		} catch ( \Throwable $e ) {
		}
		cffcr_auto_refresh( 9 );
	},
	10,
	2
);

/* Gravity Forms: generic fallback. */
add_action(
	'gform_after_submission',
	static function ( $entry, $form ) {
		$form_id = 0;
		if ( is_array( $form ) && isset( $form['id'] ) ) {
			$form_id = (int) $form['id'];
		} elseif ( is_object( $form ) && isset( $form->id ) ) {
			$form_id = (int) $form->id;
		}
		if ( 6 === $form_id ) {
			if ( function_exists( 'cfftr_generate' ) ) {
				try {
					cfftr_generate();
				} catch ( \Throwable $e ) {
				}
			}
			cffcr_auto_refresh( 9 );
		}
	},
	10,
	2
);

/* Calculated Fields Form: try several candidate action names. */
$cff_hooks = array(
	'cp_calculatedfieldsf_insert_in_database',
	'cp_calculatedfieldsf_after_insert',
	'cp_calculatedfieldsf_form_submitted',
	'cff_form_submitted',
	'calculated_fields_form_submitted',
	'cffcr_form_submitted',
);
foreach ( $cff_hooks as $hook ) {
	add_action(
		$hook,
		static function ( ...$args ) {
			$form_id = null;
			foreach ( $args as $a ) {
				if ( is_numeric( $a ) ) {
					$form_id = (int) $a;
					break;
				}
				if ( is_array( $a ) ) {
					if ( isset( $a['form_id'] ) && is_numeric( $a['form_id'] ) ) {
						$form_id = (int) $a['form_id'];
						break;
					}
					if ( isset( $a['id'] ) && is_numeric( $a['id'] ) && isset( $a['form_name'] ) ) {
						$form_id = (int) $a['id'];
						break;
					}
				}
				if ( is_object( $a ) ) {
					if ( isset( $a->form_id ) && is_numeric( $a->form_id ) ) {
						$form_id = (int) $a->form_id;
						break;
					}
					if ( isset( $a->id ) && is_numeric( $a->id ) ) {
						$form_id = (int) $a->id;
						break;
					}
				}
			}
			if ( null === $form_id ) {
				return;
			}
			cffcr_auto_refresh( $form_id );
		},
		10,
		10
	);
}

/* -------------------------------------------------------------------------
 * Activation
 * ---------------------------------------------------------------------- */

register_activation_hook(
	__FILE__,
	static function () {
		if ( false === get_option( CFFCR_OPT_FORM ) ) {
			update_option( CFFCR_OPT_FORM, 9, false );
		}
		if ( false === get_option( CFFCR_OPT_EXCLUDE ) ) {
			update_option( CFFCR_OPT_EXCLUDE, '', false );
		}
		if ( false === get_option( CFFDR_OPT_FORM ) ) {
			update_option( CFFDR_OPT_FORM, 10, false );
		}
		if ( false === get_option( CFFDR_OPT_EXCLUDE ) ) {
			update_option( CFFDR_OPT_EXCLUDE, '', false );
		}
		cffcr_base_dir();
	}
);

require_once __DIR__ . '/tickets-report.php';
require_once __DIR__ . '/sponsorship-report.php';
require_once __DIR__ . '/award-contender-report.php';
require_once __DIR__ . '/table-plan.php';
require_once __DIR__ . '/business-type.php';
require_once __DIR__ . '/title-case.php';
require_once __DIR__ . '/supplier-choice-report.php';
require_once __DIR__ . '/award-contender-report.php';

/* -------------------------------------------------------------------------
 * Suppress Gravity Forms deprecation notices (E_DEPRECATED / E_USER_DEPRECATED)
 * triggered internally by GFAPI::get_entries() on PHP 8.4+.
 * ---------------------------------------------------------------------- */
add_action( 'plugins_loaded', static function () {
	$prev = null;
	$prev = set_error_handler( static function ( $errno, $errstr, $errfile, $errline ) use ( &$prev ) {
		if ( E_DEPRECATED === $errno || E_USER_DEPRECATED === $errno ) {
			return true;
		}
		if ( is_callable( $prev ) ) {
			return call_user_func( $prev, $errno, $errstr, $errfile, $errline );
		}
		return false;
	} );
}, 999 );
