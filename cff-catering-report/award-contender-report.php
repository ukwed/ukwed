<?php
/**
 * Award Contenders Report module (Gravity Forms form 4).
 */
defined( 'ABSPATH' ) || exit;

/* -------------------------------------------------------------------------
 * Constants
 * ---------------------------------------------------------------------- */
if ( ! defined( 'CFFAC_SLUG' ) ) {
	define( 'CFFAC_SLUG', 'cff-award-contender-report' );
}
if ( ! defined( 'CFFAC_OPT_FORM' ) ) {
	define( 'CFFAC_OPT_FORM', 'cffac_form_id' );
}
if ( ! defined( 'CFFAC_OPT_EXCLUDE' ) ) {
	define( 'CFFAC_OPT_EXCLUDE', 'cffac_exclude' );
}
if ( ! defined( 'CFFAC_OPT_LAST' ) ) {
	define( 'CFFAC_OPT_LAST', 'cffac_last' );
}
if ( ! defined( 'CFFAC_OPT_DIR' ) ) {
	define( 'CFFAC_OPT_DIR', 'cffac_dir' );
}
if ( ! defined( 'CFFAC_ICON' ) ) {
	define( 'CFFAC_ICON', 'dashicons-awards' );
}
if ( ! defined( 'CFFAC_VERSION' ) ) {
	define( 'CFFAC_VERSION', '1.3.39' );
}

/* -------------------------------------------------------------------------
 * Settings
 * ---------------------------------------------------------------------- */
function cffac_form_id(): int {
	$id = (int) get_option( CFFAC_OPT_FORM, 4 );
	return $id > 0 ? $id : 4;
}
function cffac_image_field_id(): int {
	return 19;
}
function cffac_exclude_raw(): string {
	$raw = get_option( CFFAC_OPT_EXCLUDE, '' );
	return is_string( $raw ) ? $raw : '';
}
function cffac_exclude_ids(): array {
	$parts = preg_split( '/[^0-9]+/', cffac_exclude_raw(), -1, PREG_SPLIT_NO_EMPTY );
	$ids   = array_map( 'intval', $parts ? $parts : array() );
	return array_values( array_unique( array_filter( $ids ) ) );
}
function cffac_base_dir(): string {
	if ( function_exists( 'cffcr_base_dir' ) ) {
		return cffcr_base_dir();
	}
	$uploads = wp_upload_dir();
	$dir = trailingslashit( $uploads['basedir'] ) . 'cff-award-contender-report';
	if ( ! is_dir( $dir ) ) {
		wp_mkdir_p( $dir );
	}
	return $dir;
}

/* -------------------------------------------------------------------------
 * Gravity Forms data source
 * ---------------------------------------------------------------------- */
function cffac_fetch_entries( ?int $form_id = null ) {
	$form_id = $form_id ?: cffac_form_id();
	if ( ! class_exists( 'GFAPI' ) ) {
		return new WP_Error( 'cffac_no_gf', 'Gravity Forms is not active (GFAPI missing).' );
	}
	$all    = array();
	$offset = 0;
	while ( true ) {
		$page = @GFAPI::get_entries( $form_id, array( 'status' => 'active' ), null, array( 'offset' => $offset, 'page_size' => 100 ) );
		if ( is_wp_error( $page ) || ! is_array( $page ) || empty( $page ) ) {
			break;
		}
		foreach ( $page as $entry ) {
			if ( is_array( $entry ) ) {
				$all[] = $entry;
			}
		}
		if ( count( $page ) < 100 ) {
			break;
		}
		$offset += 100;
	}
	if ( empty( $all ) ) {
		return new WP_Error( 'cffac_no_entries', 'No entries were returned for form ' . $form_id . '.' );
	}
	$exclude = cffac_exclude_ids();
	if ( ! empty( $exclude ) ) {
		$all = array_values(
			array_filter(
				$all,
				static function ( $entry ) use ( $exclude ) {
					return ! in_array( (int) ( $entry['id'] ?? 0 ), $exclude, true );
				}
			)
		);
	}
	if ( empty( $all ) ) {
		return new WP_Error( 'cffac_no_entries', 'All entries for form ' . $form_id . ' are excluded.' );
	}
	// Sort by category (field 12) alphabetically, then business name (field 1).
	usort(
		$all,
		static function ( $a, $b ) {
			$ca = cffcr_clean( $a['12'] ?? '' );
			$cb = cffcr_clean( $b['12'] ?? '' );
			$cmp = strcasecmp( $ca, $cb );
			if ( 0 !== $cmp ) {
				return $cmp;
			}
			$ba = cffcr_clean( $a['1'] ?? '' );
			$bb = cffcr_clean( $b['1'] ?? '' );
			return strcasecmp( $ba, $bb );
		}
	);
	return $all;
}

/* -------------------------------------------------------------------------
 * Field helpers
 * ---------------------------------------------------------------------- */
function cffac_company_name( array $entry ): string {
	$v = $entry['1'] ?? '';
	if ( is_array( $v ) ) {
		$parts = array();
		foreach ( $v as $item ) {
			$t = cffcr_clean( $item );
			if ( '' !== $t ) { $parts[] = $t; }
		}
		$v = implode( ', ', $parts );
	} else {
		$v = cffcr_clean( $v );
	}
	return (string) $v;
}
function cffac_category( array $entry ): string {
	$v = $entry['12'] ?? '';
	if ( is_array( $v ) ) {
		$parts = array();
		foreach ( $v as $item ) {
			$t = cffcr_clean( $item );
			if ( '' !== $t ) { $parts[] = $t; }
		}
		$v = implode( ', ', $parts );
	} else {
		$v = cffcr_clean( $v );
	}
	return (string) $v;
}
function cffac_first_name( array $entry ): string {
	$v = $entry['10'] ?? '';
	if ( is_array( $v ) ) {
		$parts = array();
		foreach ( $v as $item ) { $t = cffcr_clean( $item ); if ( '' !== $t ) { $parts[] = $t; } }
		$v = implode( ', ', $parts );
	} else {
		$v = cffcr_clean( $v );
	}
	return (string) cffcr_title_case( $v );
}
function cffac_last_name( array $entry ): string {
	$v = $entry['13'] ?? '';
	if ( is_array( $v ) ) {
		$parts = array();
		foreach ( $v as $item ) { $t = cffcr_clean( $item ); if ( '' !== $t ) { $parts[] = $t; } }
		$v = implode( ', ', $parts );
	} else {
		$v = cffcr_clean( $v );
	}
	return (string) cffcr_title_case( $v );
}
function cffac_email( array $entry ): string {
	$v = $entry['5'] ?? '';
	if ( is_array( $v ) ) {
		$parts = array();
		foreach ( $v as $item ) { $t = cffcr_clean( $item ); if ( '' !== $t ) { $parts[] = $t; } }
		$v = implode( ', ', $parts );
	} else {
		$v = cffcr_clean( $v );
	}
	return (string) $v;
}

function cffac_vote_count( array $entry ): string {
	static $map = null;
	if ( null === $map ) {
		$map = array();
		if ( class_exists( 'GFAPI' ) ) {
			$offset = 0;
			while ( true ) {
				$page = @GFAPI::get_entries( 5, array(), null, array( 'offset' => $offset, 'page_size' => 200 ) );
				if ( ! is_array( $page ) || empty( $page ) ) {
					break;
				}
				foreach ( $page as $v ) {
					if ( ! is_array( $v ) ) {
						continue;
					}
					$bizId = trim( (string) ( $v['3'] ?? '' ) );
					if ( '' === $bizId ) {
						continue;
					}
					// Match by business ID only (category in form 5 may differ from form 4).
					if ( ! isset( $map[ $bizId ] ) ) {
						$map[ $bizId ] = 0;
					}
					$map[ $bizId ]++;
				}
				if ( count( $page ) < 200 ) {
					break;
				}
				$offset += 200;
			}
		}
	}
	$entryId = trim( (string) ( $entry['id'] ?? '' ) );
	return (string) ( $map[ $entryId ] ?? 0 );
}

/* -------------------------------------------------------------------------
 * Columns / rows
 * ---------------------------------------------------------------------- */
function cffac_survey_total_score( array $entry ): string {
	static $map = null;
	if ( null === $map ) {
		$map = array();
		if ( class_exists( 'GFAPI' ) ) {
			$offset = 0;
			while ( true ) {
				$page = @GFAPI::get_entries( 5, array(), null, array( 'offset' => $offset, 'page_size' => 200 ) );
				if ( ! is_array( $page ) || empty( $page ) ) { break; }
				foreach ( $page as $v ) {
					if ( ! is_array( $v ) ) { continue; }
					$bizId = trim( (string) ( $v['3'] ?? '' ) );
					if ( '' === $bizId ) { continue; }
					$score = $v['gsurvey_score'] ?? ( $v['gsurvey_score'] ?? '' );
					if ( is_array( $score ) ) { $score = implode( '', $score ); }
					$score = trim( (string) $score );
					if ( '' === $score ) { continue; }
					// Accumulate sum and count for averaging.
					if ( ! isset( $map[ $bizId ] ) ) { $map[ $bizId ] = array( 'sum' => 0, 'count' => 0 ); }
					$map[ $bizId ]['sum'] += (float) $score;
					$map[ $bizId ]['count']++;
				}
				if ( count( $page ) < 200 ) { break; }
				$offset += 200;
			}
		}
	}
	$bizId = trim( (string) ( $entry['id'] ?? '' ) );
	// If vote count is 0, final score is 0.
	if ( '0' === trim( (string) cffac_vote_count( $entry ) ) || 0 === (int) cffac_vote_count( $entry ) ) {
		return '0.0000';
	}
	if ( ! isset( $map[ $bizId ] ) || $map[ $bizId ]['count'] < 1 ) { return '0.0000'; }
	return number_format( $map[ $bizId ]['sum'] / $map[ $bizId ]['count'], 4 );
}

function cffac_columns(): array {
	return array( 'Category', 'Business Name', 'Vote Count', 'First Name', 'Last Name', 'Email' );
}
function cffac_rows( array $entries ): array {
	$rows = array();
	foreach ( $entries as $entry ) {
		$rows[] = array(
			cffac_category( $entry ),
			strtoupper( cffac_company_name( $entry ) ),
			cffac_vote_count( $entry ),
			cffac_survey_total_score( $entry ),
			cffac_first_name( $entry ),
			cffac_last_name( $entry ),
			cffac_email( $entry ),
		);
	}
	return $rows;
}

/* -------------------------------------------------------------------------
 * Files
 * ---------------------------------------------------------------------- */
function cffac_files(): array {
	$dir = cffac_base_dir();
	return array(
		'csv'    => array( 'path' => $dir . '/awards-contender-entries.csv', 'label' => 'Award Contender entries (CSV)', 'mime' => 'text/csv; charset=utf-8', 'ext' => 'csv' ),
		'xlsx'   => array( 'path' => $dir . '/awards-contender-entries.xlsx', 'label' => 'Award Contender entries (Excel)', 'mime' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'ext' => 'xlsx' ),
		'report' => array( 'path' => $dir . '/awards-contender-report.html', 'label' => 'Award Contender report (HTML)', 'mime' => 'text/html; charset=utf-8', 'ext' => 'html' ),
	);
}
function cffac_stream( string $key, bool $inline = false ): void {
	$files = cffac_files();
	if ( ! isset( $files[ $key ] ) ) { wp_die( 'Unknown file.' ); }
	$file = $files[ $key ];
	if ( ! is_readable( $file['path'] ) ) { wp_die( 'File not generated yet.' ); }
	$size = filesize( $file['path'] );
	$download = isset( $_GET['download'] );
	if ( $inline && ! $download ) {
		header( 'Content-Type: ' . $file['mime'] );
		header( 'Content-Length: ' . $size );
		readfile( $file['path'] );
		exit;
	}
	header( 'Content-Type: ' . $file['mime'] );
	header( 'Content-Disposition: attachment; filename="' . basename( $file['path'] ) . '"' );
	header( 'Content-Length: ' . $size );
	readfile( $file['path'] );
	exit;
}

/* -------------------------------------------------------------------------
 * Columns / Excel
 * ---------------------------------------------------------------------- */
function cffac_excel_columns(): array {
	$columns = array();
	foreach ( cffac_columns() as $header ) {
		$columns[] = array( 'header' => $header, 'width' => 30 );
	}
	return $columns;
}
function cffac_write_xlsx_simple( string $path, array $columns, array $rows ): void {
	// reuse cffcr_write_xlsx if available
	if ( function_exists( 'cffcr_write_xlsx' ) ) {
		cffcr_write_xlsx( $path, array( array( 'name' => 'Entries', 'columns' => $columns, 'rows' => $rows, 'filter' => true ) ) );
		return;
	}
	// fallback: not supported
	throw new Exception( 'Excel writer unavailable.' );
}
function cffac_xlsx_rows( array $entries ): array {
	$rows = array();
	foreach ( $entries as $entry ) {
		$cells = array();
		$cells[] = cffcr_cell( cffac_category( $entry ), false, 0 );
		$cells[] = cffcr_cell( strtoupper( cffac_company_name( $entry ) ), false, 0 );
		$cells[] = cffcr_cell( cffac_vote_count( $entry ), true, 0 );
		$cells[] = cffcr_cell( cffac_first_name( $entry ), false, 0 );
		$cells[] = cffcr_cell( cffac_last_name( $entry ), false, 0 );
		$cells[] = cffcr_cell( cffac_email( $entry ), false, 0 );
		$rows[] = $cells;
	}
	return $rows;
}

/**
 * Winner overrides decided outside the average-score calculation.
 */
function cffac_winner_override( array $entry ): string {
	$cat = strtolower( cffac_category( $entry ) );
	if ( false !== strpos( $cat, 'coordinator' ) ) {
		return 'LEE CONNOR';
	}
	if ( false !== strpos( $cat, 'catering' ) ) {
		return 'EVENT PIZZAS';
	}
	if ( false !== strpos( $cat, 'bridal hair' ) ) {
		return 'NIKKI WINTERBURN HAIRDRESSING';
	}
	return '';
}

function cffac_category_summary_columns(): array {
	return cffac_excel_columns();
}

function cffac_category_summary_rows( array $entries ): array {
	$groups = array();
	foreach ( $entries as $entry ) {
		$cat = cffac_category( $entry );
		if ( ! isset( $groups[ $cat ] ) ) {
			$groups[ $cat ] = array();
		}
		$groups[ $cat ][] = $entry;
	}
	ksort( $groups );
	$rows = array();
	foreach ( $groups as $cat => $items ) {
		// Sort contenders by Final Score descending within the category.
		usort( $items, static function ( $a, $b ) {
			return (float) cffac_survey_total_score( $b ) <=> (float) cffac_survey_total_score( $a );
		} );
		// Category header row.
		$rows[] = array(
			cffcr_cell( $cat, false, 1 ),
			cffcr_cell( '', false, 1 ),
			cffcr_cell( '', false, 1 ),
			cffcr_cell( '', false, 1 ),
			cffcr_cell( '', false, 1 ),
			cffcr_cell( '', false, 1 ),
			cffcr_cell( '', false, 1 ),
		);
		foreach ( $items as $entry ) {
			$vc = (int) cffac_vote_count( $entry );
			$score = (float) cffac_survey_total_score( $entry );
			$isRed = in_array( $vc, array( 0, 1 ), true ) || 0 === $score || 1 === $score;
			$txtStyle = $isRed ? 5 : 0;
			$numStyle = $isRed ? 5 : 0;
			$rows[] = array(
				cffcr_cell( $cat, false, $txtStyle ),
				cffcr_cell( strtoupper( cffac_company_name( $entry ) ), false, $txtStyle ),
				cffcr_cell( cffac_vote_count( $entry ), true, $numStyle ),
				cffcr_cell( cffac_survey_total_score( $entry ), true, $numStyle ),
				cffcr_cell( cffac_first_name( $entry ), false, $txtStyle ),
				cffcr_cell( cffac_last_name( $entry ), false, $txtStyle ),
				cffcr_cell( cffac_email( $entry ), false, $txtStyle ),
			);
		}
	}
	return $rows;
}

/* -------------------------------------------------------------------------
 * HTML report
 * ---------------------------------------------------------------------- */
function cffac_html( array $entries ): string {
	$e = static fn( $value ) => esc_html( (string) $value );
	$out = array();
	$add = static function ( $line ) use ( &$out ) { $out[] = $line; };
	$add( '<!DOCTYPE html><html><head><meta charset="utf-8"><title>Award Contenders Report</title>' );
	$add( '<style>body{font-family:Arial,sans-serif;margin:20px;}table{border-collapse:collapse;width:100%;margin:8px 0;}th,td{border:1px solid #ccc;padding:6px 8px;}th{background:#f3f4f6;} .switch{display:inline-flex;border:1px solid #ccc;border-radius:6px;overflow:hidden;margin:12px 0;} .switch button{border:none;padding:6px 12px;cursor:pointer;background:#fff;} .switch button[aria-pressed="true"]{background:#4c1d95;color:#fff;} .view[hidden]{display:none;} h2{margin-top:18px;}</style>' );
	$add( '</head><body>' );
	$add( '<h1>Award Contenders Report</h1>' );
	$add( '<p>' . count( $entries ) . ' contenders</p>' );
	$add( '<p style="margin:0 0 12px;padding:8px 12px;background:#fecaca;border:1px solid #fca5a5;border-radius:6px;font-size:13px;color:#7f1d1d;"><strong>Key:</strong> Rows highlighted in red with a vote count of 0 or 1 cannot win.</p>' );

	$add( '<div class="switch" role="group" aria-label="View">' );
	$add( '  <button type="button" id="tab-all" aria-pressed="true" aria-controls="view-all">All contenders</button>' );
	$add( '  <button type="button" id="tab-cat" aria-pressed="false" aria-controls="view-cat">By category</button>' );
	$add( '  <button type="button" id="tab-votes" aria-pressed="false" aria-controls="view-votes">Most Votes</button>' );
	$add( '  <button type="button" id="tab-az" aria-pressed="false" aria-controls="view-az">Alphabetical</button>' );
	$add( '</div>' );

	$add( '<div class="view" id="view-all">' );
	$add( '  <table>' );
	$add( '    <thead><tr><th>Category</th><th>Business Name</th><th>Vote Count</th><th>Final Score</th><th>First Name</th><th>Last Name</th><th>Email</th></tr></thead>' );
	$add( '    <tbody>' );
	foreach ( $entries as $entry ) {
		$vc = (int) cffac_vote_count( $entry );
		$fs = (float) cffac_survey_total_score( $entry );
		$rowStyle = ( in_array( $vc, array( 0, 1 ), true ) || in_array( $fs, array( 0.0, 1.0 ), true ) ) ? ' style="background:#fecaca;"' : '';
		$add( '      <tr' . $rowStyle . '><td>' . $e( cffac_category( $entry ) ) . '</td><td>' . $e( cffac_company_name( $entry ) ) . '</td><td>' . $e( cffac_vote_count( $entry ) ) . '</td><td>' . $e( cffac_survey_total_score( $entry ) ) . '</td><td>' . $e( cffac_first_name( $entry ) ) . '</td><td>' . $e( cffac_last_name( $entry ) ) . '</td><td>' . $e( cffac_email( $entry ) ) . '</td></tr>' );
	}
	$add( '    </tbody>' );
	$add( '  </table>' );
	$add( '</div>' );

	$add( '<div class="view" id="view-cat" hidden>' );
	$grouped = array();
	foreach ( $entries as $entry ) {
		$cat = cffac_category( $entry );
		if ( ! isset( $grouped[ $cat ] ) ) {
			$grouped[ $cat ] = array();
		}
		$grouped[ $cat ][] = $entry;
	}
	ksort( $grouped );
	// Sort each category's contenders by survey total score descending.
	foreach ( $grouped as $cat => $items ) {
		usort( $grouped[ $cat ], static function ( $a, $b ) {
			return (float) cffac_survey_total_score( $b ) <=> (float) cffac_survey_total_score( $a );
		} );
	}
	foreach ( $grouped as $cat => $items ) {
		$add( '  <h2>' . $e( $cat ) . ' <small>(' . count( $items ) . ')</small></h2>' );
		$add( '  <table>' );
		$add( '    <thead><tr><th>Business Name</th><th>Vote Count</th><th>Final Score</th><th>First Name</th><th>Last Name</th><th>Email</th></tr></thead>' );
		$add( '    <tbody>' );
		foreach ( $items as $entry ) {
			$vc = (int) cffac_vote_count( $entry );
		$fs = (float) cffac_survey_total_score( $entry );
		$rowStyle = ( in_array( $vc, array( 0, 1 ), true ) || in_array( $fs, array( 0.0, 1.0 ), true ) ) ? ' style="background:#fecaca;"' : '';
			$add( '      <tr' . $rowStyle . '><td>' . $e( cffac_company_name( $entry ) ) . '</td><td>' . $e( cffac_vote_count( $entry ) ) . '</td><td>' . $e( cffac_survey_total_score( $entry ) ) . '</td><td>' . $e( cffac_first_name( $entry ) ) . '</td><td>' . $e( cffac_last_name( $entry ) ) . '</td><td>' . $e( cffac_email( $entry ) ) . '</td></tr>' );
		}
		$add( '    </tbody>' );
		$add( '  </table>' );
	}
	$add( '</div>' );

	// Sort by vote count descending for the "Most Votes" view.
	$by_votes = $entries;
	usort( $by_votes, static function ( $a, $b ) {
		return (int) cffac_vote_count( $b ) <=> (int) cffac_vote_count( $a );
	} );
	$add( '<div class="view" id="view-votes" hidden>' );
	$add( '  <table>' );
	$add( '    <thead><tr><th>Rank</th><th>Category</th><th>Business Name</th><th>Vote Count</th><th>Final Score</th><th>First Name</th><th>Last Name</th><th>Email</th></tr></thead>' );
	$add( '    <tbody>' );
	$rank = 1;
	foreach ( $by_votes as $entry ) {
		$vc = (int) cffac_vote_count( $entry );
		$fs = (float) cffac_survey_total_score( $entry );
		$rowStyle = ( in_array( $vc, array( 0, 1 ), true ) || in_array( $fs, array( 0.0, 1.0 ), true ) ) ? ' style="background:#fecaca;"' : '';
		$add( '      <tr' . $rowStyle . '><td>' . (int) $rank . '</td><td>' . $e( cffac_category( $entry ) ) . '</td><td>' . $e( cffac_company_name( $entry ) ) . '</td><td>' . $e( cffac_vote_count( $entry ) ) . '</td><td>' . $e( cffac_survey_total_score( $entry ) ) . '</td><td>' . $e( cffac_first_name( $entry ) ) . '</td><td>' . $e( cffac_last_name( $entry ) ) . '</td><td>' . $e( cffac_email( $entry ) ) . '</td></tr>' );
		$rank++;
	}
	$add( '    </tbody>' );
	$add( '  </table>' );
	$add( '</div>' );

	// Alphabetical view: all contenders sorted A-Z by business name.
	$by_name = $entries;
	usort( $by_name, static function ( $a, $b ) {
		$cmp = strcasecmp( cffac_company_name( $a ), cffac_company_name( $b ) );
		if ( 0 !== $cmp ) {
			return $cmp;
		}
		$cmp = strcasecmp( cffac_category( $a ), cffac_category( $b ) );
		if ( 0 !== $cmp ) {
			return $cmp;
		}
		$cmp = strcasecmp( cffac_first_name( $a ), cffac_first_name( $b ) );
		if ( 0 !== $cmp ) {
			return $cmp;
		}
		return strcasecmp( cffac_last_name( $a ), cffac_last_name( $b ) );
	} );
	$add( '<div class="view" id="view-az" hidden>' );
	$add( '  <table>' );
	$add( '    <thead><tr><th>Category</th><th>Business Name</th><th>Vote Count</th><th>Final Score</th><th>First Name</th><th>Last Name</th><th>Email</th></tr></thead>' );
	$add( '    <tbody>' );
	foreach ( $by_name as $entry ) {
		$vc = (int) cffac_vote_count( $entry );
		$fs = (float) cffac_survey_total_score( $entry );
		$rowStyle = ( in_array( $vc, array( 0, 1 ), true ) || in_array( $fs, array( 0.0, 1.0 ), true ) ) ? ' style="background:#fecaca;"' : '';
		$add( '      <tr' . $rowStyle . '><td>' . $e( cffac_category( $entry ) ) . '</td><td>' . $e( cffac_company_name( $entry ) ) . '</td><td>' . $e( cffac_vote_count( $entry ) ) . '</td><td>' . $e( cffac_survey_total_score( $entry ) ) . '</td><td>' . $e( cffac_first_name( $entry ) ) . '</td><td>' . $e( cffac_last_name( $entry ) ) . '</td><td>' . $e( cffac_email( $entry ) ) . '</td></tr>' );
	}
	$add( '    </tbody>' );
	$add( '  </table>' );
	$add( '</div>' );

	$add( '<script>' );
	$add( '  function showView(id){document.getElementById("view-all").hidden=id!=="all";document.getElementById("view-cat").hidden=id!=="cat";document.getElementById("view-votes").hidden=id!=="votes";document.getElementById("view-az").hidden=id!=="az";document.getElementById("tab-all").setAttribute("aria-pressed",id==="all");document.getElementById("tab-cat").setAttribute("aria-pressed",id==="cat");document.getElementById("tab-votes").setAttribute("aria-pressed",id==="votes");document.getElementById("tab-az").setAttribute("aria-pressed",id==="az");}' );
	$add( '  document.getElementById("tab-all").addEventListener("click",function(){showView("all");});' );
	$add( '  document.getElementById("tab-cat").addEventListener("click",function(){showView("cat");});' );
	$add( '  document.getElementById("tab-votes").addEventListener("click",function(){showView("votes");});' );
	$add( '  document.getElementById("tab-az").addEventListener("click",function(){showView("az");});' );
	$add( '</script>' );
	$add( '</body></html>' );
	return implode( "\n", $out );
}

/* -------------------------------------------------------------------------
 * Context
 * ---------------------------------------------------------------------- */
function cffac_context( array $entries ): array {
	return array(
		'entries' => $entries,
		'count'   => count( $entries ),
	);
}

/* -------------------------------------------------------------------------
* Generation
 * ---------------------------------------------------------------------- */
function cffac_generate() {
	$form_id = cffac_form_id();
	$entries = cffac_fetch_entries( $form_id );
	if ( is_wp_error( $entries ) ) {
		return $entries;
	}
	if ( empty( $entries ) ) {
		return new WP_Error( 'cffac_no_entries', 'No entries were returned for form ' . $form_id . '.' );
	}
	$files = cffac_files();
	$rows  = cffac_rows( $entries );
	try {
		cffcr_write_file( $files['csv']['path'], cffcr_csv( $rows, cffac_columns() ) );
	} catch ( Exception $e ) {
		return new WP_Error( 'cffac_write_failed', $e->getMessage() );
	}
	try {
		$cols  = cffac_excel_columns();
		$cells = cffac_xlsx_rows( $entries );
		// Most Votes sheet: sorted by vote count descending.
		$voteEntries = $entries;
		usort( $voteEntries, static function ( $a, $b ) {
			return (int) cffac_vote_count( $b ) <=> (int) cffac_vote_count( $a );
		} );
		$voteCells = cffac_xlsx_rows( $voteEntries );
		// Awards A-Z sheet: grouped by award type, alphabetical by business name within each.
		$azEntries = $entries;
		usort( $azEntries, static function ( $a, $b ) {
			$cat = strcasecmp( cffac_category( $a ), cffac_category( $b ) );
			if ( 0 !== $cat ) {
				return $cat;
			}
			return strcasecmp( cffac_company_name( $a ), cffac_company_name( $b ) );
		} );
		$azCells  = array();
		$prev_cat = null;
		foreach ( $azEntries as $entry ) {
			$cat = cffac_category( $entry );
			if ( $cat !== $prev_cat ) {
				$azCells[] = array(
					cffcr_cell( $cat, false, 1 ),
					cffcr_cell( '', false, 1 ),
					cffcr_cell( '', false, 1 ),
					cffcr_cell( '', false, 1 ),
					cffcr_cell( '', false, 1 ),
					cffcr_cell( '', false, 1 ),
				);
				$prev_cat = $cat;
			}
			$azCells = array_merge( $azCells, cffac_xlsx_rows( array( $entry ) ) );
		}

		/* Winners: highest average score per category, with manual overrides. */
		$by_cat = array();
		foreach ( $entries as $entry ) {
			$cat = trim( cffac_category( $entry ) );
			if ( '' === $cat ) { continue; }
			$by_cat[ strtolower( $cat ) ][] = $entry;
		}
		$winners = array();
		foreach ( $by_cat as $key => $items ) {
			$override = cffac_winner_override( $items[0] );
			if ( '' !== $override ) {
				foreach ( $items as $entry ) {
					if ( false !== stripos( cffac_company_name( $entry ), $override ) ) {
						$winners[ $key ] = (string) ( $entry['id'] ?? '' );
						break;
					}
				}
			}
			if ( ! isset( $winners[ $key ] ) ) {
				$best       = null;
				$best_score = -1.0;
				foreach ( $items as $entry ) {
					$score = (float) cffac_survey_total_score( $entry );
					if ( $score > $best_score ) {
						$best_score = $score;
						$best       = $entry;
					}
				}
				if ( null !== $best ) { $winners[ $key ] = (string) ( $best['id'] ?? '' ); }
			}
		}
		$winnerCols = array(
			array( 'header' => 'Category', 'width' => 42 ),
			array( 'header' => 'Business Name', 'width' => 42 ),
			array( 'header' => 'Vote Count', 'width' => 14 ),
		);
		$winnerCells = array();
		$prev_cat    = null;
		foreach ( $azEntries as $entry ) {
			$cat = trim( cffac_category( $entry ) );
			if ( '' === $cat ) { continue; }
			if ( $cat !== $prev_cat ) {
				$winnerCells[] = array( cffcr_cell( $cat, false, 1 ), cffcr_cell( '', false, 1 ), cffcr_cell( '', false, 1 ) );
				$prev_cat = $cat;
			}
			$key       = strtolower( $cat );
			$is_winner = isset( $winners[ $key ] ) && $winners[ $key ] === (string) ( $entry['id'] ?? '' );
			$style     = $is_winner ? 11 : 0;
			$winnerCells[] = array(
				cffcr_cell( $cat, false, $style ),
				cffcr_cell( strtoupper( cffac_company_name( $entry ) ), false, $style ),
				cffcr_cell( cffac_vote_count( $entry ), true, $style ),
			);
		}
		$sumCols = cffac_category_summary_columns();
		$sumCells = cffac_category_summary_rows( $entries );
		// Legend row prepended to By Category and Most Votes sheets.
		$legendRow = array( cffcr_cell( 'Rows highlighted in red with a vote count of 0 or 1 cannot win.', false, 5 ) );
		array_unshift( $sumCells, $legendRow );
		array_unshift( $voteCells, $legendRow );
		cffcr_write_xlsx( $files['xlsx']['path'], array(
			array( 'name' => 'All', 'columns' => $cols, 'rows' => $cells, 'filter' => true ),
			array( 'name' => 'By Category', 'columns' => $sumCols, 'rows' => $sumCells, 'filter' => true ),
			array( 'name' => 'Most Votes', 'columns' => $cols, 'rows' => $voteCells, 'filter' => true ),
			array( 'name' => 'Awards A-Z', 'columns' => $cols, 'rows' => $azCells, 'filter' => true ),
			array( 'name' => 'Winners', 'columns' => $winnerCols, 'rows' => $winnerCells, 'filter' => true ),
		) );
	} catch ( Exception $e ) {
		return new WP_Error( 'cffac_xlsx_failed', $e->getMessage() );
	}
	try {
		cffcr_write_file( $files['report']['path'], cffac_html( $entries ) );
	} catch ( Exception $e ) {
		return new WP_Error( 'cffac_html_failed', $e->getMessage() );
	}
	$summary = array(
		'form_id'  => $form_id,
		'entries'  => count( $entries ),
		'bookings' => count( $entries ),
	);
	update_option( CFFAC_OPT_LAST, $summary, false );
	return $summary;
}

/* -------------------------------------------------------------------------
 * REST
 * ---------------------------------------------------------------------- */
add_action(
	'rest_api_init',
	static function () {
		register_rest_route(
			'cffac/v1',
			'/refresh',
			array(
				'methods'             => 'POST',
				'permission_callback' => static fn() => current_user_can( 'manage_options' ),
				'callback'            => static function ( WP_REST_Request $request ) {
					$params = (array) $request->get_json_params();
					if ( isset( $params['form_id'] ) ) {
						update_option( CFFAC_OPT_FORM, max( 1, (int) $params['form_id'] ), false );
					}
					if ( isset( $params['exclude'] ) ) {
						$exclude = $params['exclude'];
						if ( is_array( $exclude ) ) {
							$exclude = implode( ',', array_map( 'intval', $exclude ) );
						}
						update_option( CFFAC_OPT_EXCLUDE, sanitize_text_field( (string) $exclude ), false );
					}
					$result = cffac_generate();
					if ( is_wp_error( $result ) ) {
						return new WP_Error( $result->get_error_code(), $result->get_error_message(), array( 'status' => 500 ) );
					}
					return new WP_REST_Response( $result, 200 );
				},
			)
		);
		register_rest_route(
			'cffac/v1',
			'/status',
			array(
				'methods'             => 'GET',
				'permission_callback' => static fn() => current_user_can( 'manage_options' ),
				'callback'            => static function () {
					$files = array();
					foreach ( cffac_files() as $key => $file ) {
						$files[ $key ] = array(
							'exists' => is_readable( $file['path'] ),
							'size'   => is_readable( $file['path'] ) ? filesize( $file['path'] ) : 0,
							'mtime'  => is_readable( $file['path'] ) ? wp_date( 'c', filemtime( $file['path'] ) ) : null,
						);
					}
					return new WP_REST_Response(
						array(
							'last'     => get_option( CFFAC_OPT_LAST, array() ),
							'files'    => $files,
							'form_id'  => cffac_form_id(),
							'excluded' => cffac_exclude_ids(),
						),
						200
					);
				},
			)
		);
		register_rest_route(
			'cffac/v1',
			'/file/(?P<key>[a-z-]+)',
			array(
				'methods'             => 'GET',
				'permission_callback' => static fn() => current_user_can( 'manage_options' ),
				'callback'            => static function ( WP_REST_Request $request ) {
					$key   = $request->get_param( 'key' );
					$files = cffac_files();
					if ( ! isset( $files[ $key ] ) || ! is_readable( $files[ $key ]['path'] ) ) {
						return new WP_Error( 'cffac_missing', 'File not generated yet.', array( 'status' => 404 ) );
					}
					cffcr_send_file( $files[ $key ], false );
				},
			)
		);
	}
);

/* -------------------------------------------------------------------------
 * Admin
 * ---------------------------------------------------------------------- */
function cffac_image_field_info(): array {
	if ( ! class_exists( 'GFAPI' ) ) {
		return array();
	}
	$form = @GFAPI::get_form( cffac_form_id() );
	if ( is_wp_error( $form ) || empty( $form['fields'] ) || ! is_array( $form['fields'] ) ) {
		return array();
	}
	foreach ( $form['fields'] as $field ) {
		if ( cffac_image_field_id() === (int) ( $field['id'] ?? 0 ) ) {
			return array(
				'type'          => (string) ( $field['type'] ?? '' ),
				'label'         => (string) ( $field['label'] ?? '' ),
				'inputType'     => (string) ( $field['inputType'] ?? '' ),
				'storageType'   => (string) ( $field['storageType'] ?? '' ),
				'multipleFiles' => ! empty( $field['multipleFiles'] ),
				'maxFiles'      => (string) ( $field['maxFiles'] ?? '' ),
			);
		}
	}
	return array();
}

function cffac_render_page(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( 'You do not have permission to view this page.' );
	}
	$last  = get_option( CFFAC_OPT_LAST, array() );
	$files = cffac_files();
	?>
	<div class="wrap">
		<h1>Award Contenders Report</h1>
		<h2>Refresh</h2>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="cffac_refresh">
			<?php wp_nonce_field( 'cffac_refresh' ); ?>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="cffac_form_id">Form ID</label></th>
					<td>
						<input type="number" min="1" step="1" class="small-text" id="cffac_form_id" name="cffac_form_id" value="<?php echo (int) cffac_form_id(); ?>">
						<p class="description">Gravity Form that holds the Award Contender entries (default 4).</p>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="cffac_exclude">Excluded entry IDs</label></th>
					<td>
						<input type="text" class="regular-text" id="cffac_exclude" name="cffac_exclude" value="<?php echo esc_attr( cffac_exclude_raw() ); ?>">
						<p class="description">Comma separated entry IDs to exclude.</p>
					</td>
				</tr>
			</table>
			<p class="submit">
				<button type="submit" class="button button-primary button-hero">Refresh now</button>
			</p>
		</form>
		<h2>Files</h2>
		<table class="widefat striped">
			<tbody>
			<?php foreach ( $files as $key => $file ) : ?>
				<?php $exists = is_readable( $file['path'] ); ?>
				<tr>
					<td><strong><?php echo esc_html( $file['label'] ); ?></strong></td>
					<td><?php echo $exists ? esc_html( wp_date( 'j M Y, H:i', filemtime( $file['path'] ) ) ) : 'not generated yet'; ?></td>
					<td><?php echo $exists ? esc_html( size_format( filesize( $file['path'] ) ) ) : ''; ?></td>
					<td>
						<?php if ( $exists ) : ?>
							<a class="button button-small" href="<?php echo esc_url( add_query_arg( array( 'action' => 'cffac_download', 'file' => $key, '_wpnonce' => wp_create_nonce( 'cffac_download' ) ), admin_url( 'admin-post.php' ) ) ); ?>">Download</a>
							<?php if ( 'report' === $key ) : ?>
								<a class="button button-small" href="<?php echo esc_url( add_query_arg( array( 'action' => 'cffac_download', 'file' => $key, 'inline' => '1', '_wpnonce' => wp_create_nonce( 'cffac_download' ) ), admin_url( 'admin-post.php' ) ) ); ?>" target="_blank" rel="noopener">Open in new tab</a>
							<?php endif; ?>
						<?php endif; ?>
					</td>
				</tr>
			<?php endforeach; ?>
			</tbody>
		</table>

		<?php $image_field = cffac_image_field_info(); ?>
		<h2>Form 4 Image Field</h2>
		<p>Field 19 currently: <strong><?php echo esc_html( $image_field['type'] ?? 'not found' ); ?></strong><?php if ( ! empty( $image_field['label'] ) ) : ?> (<?php echo esc_html( $image_field['label'] ); ?>)<?php endif; ?><?php if ( ! empty( $image_field['inputType'] ) ) : ?> — input type: <?php echo esc_html( $image_field['inputType'] ); ?><?php endif; ?><?php if ( ! empty( $image_field['storageType'] ) ) : ?>, storage: <?php echo esc_html( $image_field['storageType'] ); ?><?php endif; ?><?php if ( isset( $image_field['multipleFiles'] ) ) : ?>, multiple files: <?php echo $image_field['multipleFiles'] ? 'on' : 'off'; ?><?php if ( ! empty( $image_field['maxFiles'] ) ) : ?> (max <?php echo esc_html( $image_field['maxFiles'] ); ?>)<?php endif; ?><?php endif; ?></p>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="cffac_convert_image_field">
			<?php wp_nonce_field( 'cffac_convert_image_field' ); ?>
			<p class="description">Convert field 19 from a Post Image field to a File Upload field (allowing up to 10 files). The field ID and existing entry values are kept; a backup of the form settings is saved first.</p>
			<button type="submit" class="button">Convert field 19 to File Upload</button>
		</form>
	</div>
	<?php
}

add_action(
	'admin_post_cffac_refresh',
	static function () {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'You do not have permission to do that.' );
		}
		check_admin_referer( 'cffac_refresh' );
		if ( isset( $_POST['cffac_form_id'] ) ) {
			update_option( CFFAC_OPT_FORM, max( 1, (int) $_POST['cffac_form_id'] ), false );
		}
		if ( isset( $_POST['cffac_exclude'] ) ) {
			$raw = sanitize_text_field( wp_unslash( $_POST['cffac_exclude'] ) );
			update_option( CFFAC_OPT_EXCLUDE, $raw, false );
		}
		$result = cffac_generate();
		if ( is_wp_error( $result ) ) {
			wp_die( $result->get_error_message() );
		}
		wp_safe_redirect( admin_url( 'admin.php?page=' . CFFAC_SLUG ) );
		exit;
	}
);

add_action(
	'admin_post_cffac_download',
	static function () {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'You do not have permission to do that.' );
		}
		check_admin_referer( 'cffac_download' );
		$key    = sanitize_key( wp_unslash( $_GET['file'] ?? '' ) );
		$inline = isset( $_GET['inline'] ) && '1' === $_GET['inline'];
		$files = cffac_files();
		if ( ! isset( $files[ $key ] ) || ! is_readable( $files[ $key ]['path'] ) ) {
			wp_die( 'File not generated yet.' );
		}
		cffcr_send_file( $files[ $key ], $inline );
	}
);

add_action(
	'admin_post_cffac_convert_image_field',
	static function () {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'You do not have permission to do that.' );
		}
		check_admin_referer( 'cffac_convert_image_field' );

		if ( ! class_exists( 'GFAPI' ) ) {
			wp_die( 'Gravity Forms is not active (GFAPI missing).' );
		}

		$form_id = cffac_form_id();
		$form    = @GFAPI::get_form( $form_id );
		if ( is_wp_error( $form ) || empty( $form ) || empty( $form['fields'] ) || ! is_array( $form['fields'] ) ) {
			wp_die( 'Could not load Form ' . (int) $form_id . '.' );
		}

		$backup_dir = cffac_base_dir();
		wp_mkdir_p( $backup_dir );
		$backup_path = $backup_dir . '/form-' . (int) $form_id . '-before-image-field-convert-' . gmdate( 'Ymd-His' ) . '.json';
		@file_put_contents( $backup_path, wp_json_encode( $form ) );

		$found = false;
		foreach ( $form['fields'] as &$field ) {
			if ( cffac_image_field_id() === (int) ( $field['id'] ?? 0 ) ) {
				$found = true;
				$field['type'] = 'fileupload';
				if ( empty( $field['fileTypes'] ) ) {
					$field['fileTypes'] = 'jpg,jpeg,png,gif,webp';
				}
				if ( empty( $field['maxFileSize'] ) ) {
					$field['maxFileSize'] = 10;
				}
				$field['multipleFiles'] = true;
				$field['maxFiles']      = '10';
				$field['inputType']     = 'fileupload';
				$field['storageType']   = 'json';
				break;
			}
		}
		unset( $field );

		if ( ! $found ) {
			wp_die( 'Field 19 was not found on Form ' . (int) $form_id . '. Backup saved to: ' . esc_html( $backup_path ) );
		}

		try {
			$result = GFAPI::update_form( $form );
		} catch ( \Throwable $e ) {
			wp_die( 'Could not convert field 19: ' . esc_html( $e->getMessage() ) . '. Backup saved to: ' . esc_html( $backup_path ) );
		}
		if ( is_wp_error( $result ) || false === $result ) {
			$detail = is_wp_error( $result ) ? $result->get_error_message() : 'update_form returned false';
			wp_die( 'Could not convert field 19: ' . esc_html( $detail ) . '. Backup saved to: ' . esc_html( $backup_path ) );
		}

		try {
			cffac_generate();
		} catch ( \Throwable $e ) {
		}

		wp_safe_redirect( admin_url( 'admin.php?page=' . CFFAC_SLUG ) );
		exit;
	}
);

/* -------------------------------------------------------------------------
 * Menu
 * ---------------------------------------------------------------------- */
add_action(
	'admin_menu',
	static function () {
		add_menu_page(
			'Award Contenders Report',
			'Award Contenders Report',
			'manage_options',
			CFFAC_SLUG,
			'cffac_render_page',
			CFFAC_ICON,
			30
		);
	}
);

/* -------------------------------------------------------------------------
 * Menu ordering: place after Sponsorship Report
 * ---------------------------------------------------------------------- */
add_filter(
	'custom_menu_order',
	'__return_true',
	999
);
add_filter(
	'menu_order',
	static function ( $order ) {
		if ( ! in_array( CFFSP_SLUG, $order, true ) || ! in_array( CFFAC_SLUG, $order, true ) ) {
			return $order;
		}
		$order = array_values( array_diff( $order, array( CFFAC_SLUG ) ) );
		$at    = array_search( CFFSP_SLUG, $order, true );
		if ( false !== $at ) {
			array_splice( $order, (int) $at + 1, 0, array( CFFAC_SLUG ) );
		}
		return $order;
	},
	999
);

/* -------------------------------------------------------------------------
 * Award Nominees page: Form 4 field 19 images
 *
 * The nominees grid is rendered from Form 4 entries, but the uploaded image
 * in field 19 is not part of that grid's output. Feed those URLs to the page
 * (queried live on each load, so a newly submitted entry is included as soon
 * as it exists) and let a small script swap each nominee's logo to its
 * field 19 image when one is present. Older entries that only have the
 * former field 18 image fall back to that value.
 * ---------------------------------------------------------------------- */
function cffac_entry_image_url( array $entry ): string {
	$image_field_id = cffac_image_field_id();
	$value          = ! empty( $entry[ $image_field_id ] ) ? $entry[ $image_field_id ] : ( $entry['18'] ?? '' );
	if ( is_array( $value ) ) {
		$first = '';
		foreach ( $value as $item ) {
			if ( is_scalar( $item ) && '' !== trim( (string) $item ) ) {
				$first = trim( (string) $item );
				break;
			}
		}
		$value = $first;
	}

	$value = trim( (string) $value );
	if ( '' === $value ) {
		return '';
	}

	/* Multi-file values are JSON lists; take the first file first. */
	if ( 0 === strpos( $value, '[' ) ) {
		$decoded = json_decode( $value, true );
		if ( is_array( $decoded ) ) {
			foreach ( $decoded as $item ) {
				if ( is_scalar( $item ) && '' !== trim( (string) $item ) ) {
					$value = trim( (string) $item );
					break;
				}
			}
		}
	}

	/* Gravity Forms file-upload values append file metadata after |:| separators. */
	if ( false !== strpos( $value, '|:|' ) ) {
		foreach ( explode( '|:|', $value ) as $part ) {
			$part = trim( $part );
			if ( '' !== $part ) {
				$value = $part;
				break;
			}
		}
	}

	$uploads = wp_upload_dir();
	if ( ! empty( $uploads['basedir'] ) && ! empty( $uploads['baseurl'] ) ) {
		$url_path  = wp_parse_url( $value, PHP_URL_PATH );
		$url_path  = is_string( $url_path ) ? urldecode( $url_path ) : $value;
		$gf_marker = '/gravity_forms/';
		$gf_pos    = strpos( $url_path, $gf_marker );
		if ( false !== $gf_pos ) {
			$rest = substr( $url_path, $gf_pos + strlen( $gf_marker ) );
			$slash = strpos( $rest, '/' );
			if ( false !== $slash ) {
				$old_folder = substr( $rest, 0, $slash );
				$subpath    = ltrim( str_replace( '\\', '/', substr( $rest, $slash + 1 ) ), '/' );
				if ( 'logosforawards' === $old_folder ) {
					return esc_url_raw( trailingslashit( $uploads['baseurl'] ) . 'gravity_forms/' . $rest );
				}
				if ( '' !== $subpath && false === strpos( $subpath, '..' ) ) {
					$src      = trailingslashit( $uploads['basedir'] ) . 'gravity_forms/' . $old_folder . '/' . $subpath;
					$dest_rel = 'gravity_forms/logosforawards/' . $subpath;
					$dest     = trailingslashit( $uploads['basedir'] ) . $dest_rel;
					if ( is_file( $src ) && ! file_exists( $dest ) ) {
						wp_mkdir_p( dirname( $dest ) );
						@copy( $src, $dest );
					}
					if ( file_exists( $dest ) ) {
						return esc_url_raw( trailingslashit( $uploads['baseurl'] ) . $dest_rel );
					}
				}
			}
		}
	}

	if ( preg_match( '#^https?://#i', $value ) || 0 === strpos( $value, '//' ) ) {
		return esc_url_raw( $value );
	}

	return esc_url_raw( home_url( $value ) );
}

function cffac_nominee_logos(): array {
	$entries = cffac_fetch_entries();
	if ( is_wp_error( $entries ) || ! is_array( $entries ) ) {
		return array();
	}

	$logos = array();
	foreach ( $entries as $entry ) {
		$name = cffac_company_name( $entry );
		$url  = cffac_entry_image_url( $entry );
		if ( '' === $name || '' === $url ) {
			continue;
		}
		$logos[] = array(
			'name' => $name,
			'url'  => $url,
		);
	}

	return $logos;
}

/*
 * Send Form 4 field 19 (logo) uploads to gravity_forms/logosforawards/
 * instead of the default gravity_forms/4-<hash>/ folder.
 */
add_filter(
	'gform_upload_path_' . cffac_form_id(),
	static function ( $path_info, $form_id ) {
		$field_hint = 0;
		foreach ( array( 'gform_field_id', 'field_id', 'input_id' ) as $key ) {
			if ( isset( $_REQUEST[ $key ] ) ) {
				$field_hint = (int) $_REQUEST[ $key ];
				break;
			}
		}
		if ( $field_hint && cffac_image_field_id() !== $field_hint ) {
			return $path_info;
		}

		$uploads = wp_upload_dir();
		if ( ! empty( $uploads['basedir'] ) && ! empty( $uploads['baseurl'] ) ) {
			$path_info['path'] = trailingslashit( $uploads['basedir'] ) . 'gravity_forms/logosforawards/';
			$path_info['url']  = trailingslashit( $uploads['baseurl'] ) . 'gravity_forms/logosforawards/';
		}

		return $path_info;
	},
	10,
	2
);

add_action(
	'wp_footer',
	static function () {
		if ( ! is_page( 'award-nominees' ) ) {
			return;
		}

		$logos = cffac_nominee_logos();
		if ( empty( $logos ) ) {
			return;
		}

		$json = wp_json_encode( $logos, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT );
		if ( false === $json ) {
			return;
		}
		?>
		<script>
		window.CFFAC_NOMINEE_LOGOS = <?php echo $json; ?>;
		(function () {
			function norm(s) {
				return (s || '').toString().trim().toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '').replace(/[’‘]/g, "'").replace(/\s+/g, ' ');
			}
			var map = {};
			(window.CFFAC_NOMINEE_LOGOS || []).forEach(function (x) {
				if (x && x.url) { map[norm(x.name)] = x.url; }
			});
			function fix() {
				document.querySelectorAll('.nominees-nw .nw-list li').forEach(function (li) {
					var nameEl = li.querySelector('.nw-name');
					var logo = li.querySelector('.nw-logo');
					if (!nameEl || !logo) { return; }
					var url = map[norm(nameEl.textContent)];
					if (!url) { return; }
					logo.classList.remove('nw-broken');
					var img = logo.querySelector('img');
					if (!img) {
						img = document.createElement('img');
						img.decoding = 'async';
						img.alt = nameEl.textContent.trim();
						logo.insertBefore(img, logo.firstChild);
					}
					if (img.getAttribute('src') !== url) { img.src = url; }
					img.onerror = function () { logo.classList.add('nw-broken'); };
				});
			}
			if (document.readyState === 'loading') {
				document.addEventListener('DOMContentLoaded', function () { fix(); setTimeout(fix, 50); });
			} else {
				fix();
			}
			window.addEventListener('load', fix);
			[300, 800, 1500, 3000].forEach(function (ms) { setTimeout(fix, ms); });
		})();
		</script>
		<?php
	},
	20
);

/* -------------------------------------------------------------------------
 * Auto-refresh (defer to catering module's scheduler)
 * ---------------------------------------------------------------------- */
add_action(
	'gform_after_submission_4',
	static function ( $entry, $form ) {
		if ( ! function_exists( 'cffac_generate' ) ) {
			return;
		}
		try {
			cffac_generate();
		} catch ( \Throwable $e ) {
		}
		if ( function_exists( 'cffcr_schedule_delayed_refresh' ) ) {
			cffcr_schedule_delayed_refresh();
		}
	},
	10,
	2
);
