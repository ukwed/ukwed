<?php
/**
 * Sponsorship report module (Gravity Forms form 6).
 */

defined( 'ABSPATH' ) || exit;

/* -------------------------------------------------------------------------
 * Settings
 * ---------------------------------------------------------------------- */

function cffsp_form_id(): int {
	$id = (int) get_option( CFFSP_OPT_FORM, 8 );
	return $id > 0 ? $id : 8;
}

function cffsp_exclude_raw(): string {
	$raw = get_option( CFFSP_OPT_EXCLUDE, '' );
	return is_string( $raw ) ? $raw : '';
}

function cffsp_exclude_ids(): array {
	$parts = preg_split( '/[^0-9]+/', cffsp_exclude_raw(), -1, PREG_SPLIT_NO_EMPTY );
	$ids   = array_map( 'intval', $parts ? $parts : array() );
	return array_values( array_unique( array_filter( $ids ) ) );
}

function cffsp_base_dir(): string {
	return cffcr_base_dir();
}

/* -------------------------------------------------------------------------
 * Gravity Forms data source
 * ---------------------------------------------------------------------- */

function cffsp_fetch_entries( ?int $form_id = null ) {
	$form_id = $form_id ?: cffsp_form_id();

	if ( ! class_exists( 'GFAPI' ) ) {
		return new WP_Error( 'cffsp_no_gf', 'Gravity Forms is not active (GFAPI missing).' );
	}

	$all    = array();
	$offset = 0;
	while ( true ) {
		// Never include trash (or spam) records.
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

	$all = array_values(
		array_filter(
			$all,
			static function ( $entry ) {
				return 'trash' !== strtolower( (string) ( $entry['status'] ?? '' ) );
			}
		)
	);

	if ( empty( $all ) ) {
		return new WP_Error( 'cffsp_no_entries', 'No entries were returned for form ' . $form_id . '.' );
	}

	$exclude = cffsp_exclude_ids();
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
		return new WP_Error( 'cffsp_no_entries', 'All entries for form ' . $form_id . ' are excluded.' );
	}

	// Sort by Company Name (field ID 1) alphabetically.
	usort(
		$all,
		static function ( $a, $b ) {
			$va = cffcr_clean( $a['1'] ?? '' );
			$vb = cffcr_clean( $b['1'] ?? '' );
			return strcasecmp( $va, $vb );
		}
	);

	return $all;
}

function cffsp_form( int $form_id ) {
	if ( ! class_exists( 'GFAPI' ) ) {
		return null;
	}
	$form = GFAPI::get_form( $form_id );
	return is_array( $form ) ? $form : null;
}

function cffsp_field_map( $form ): array {
	$map = array();
	if ( ! is_array( $form ) ) {
		return $map;
	}
	foreach ( (array) ( $form['fields'] ?? array() ) as $field ) {
		$id    = is_object( $field ) ? ( $field->id ?? null ) : ( $field['id'] ?? null );
		$label = is_object( $field ) ? ( $field->label ?? '' ) : ( $field['label'] ?? '' );
		$map[ strtolower( trim( (string) $label ) ) ] = (string) $id;
	}
	return $map;
}

function cffsp_entry_value( array $entry, array $map, string $label ): string {
	$key = strtolower( trim( $label ) );
	if ( ! isset( $map[ $key ] ) || '' === $map[ $key ] ) {
		return '';
	}
	$fid = $map[ $key ];
	$v   = $entry[ $fid ] ?? '';
	if ( is_array( $v ) ) {
		$parts = array();
		foreach ( $v as $item ) {
			$t = cffcr_clean( $item );
			if ( '' !== $t ) {
				$parts[] = $t;
			}
		}
		$v = implode( ', ', $parts );
	} else {
		$v = cffcr_clean( $v );
	}
	return (string) $v;
}

function cffsp_quantity( array $entry ): string {
	$v = $entry['17'] ?? '';
	if ( is_array( $v ) ) {
		$parts = array();
		foreach ( $v as $item ) {
			$t = cffcr_clean( $item );
			if ( '' !== $t ) {
				$parts[] = $t;
			}
		}
		$v = implode( ', ', $parts );
	} else {
		$v = cffcr_clean( $v );
	}
	return (string) $v;
}
function cffsp_email_address( array $entry ): string {
	$v = $entry['5'] ?? '';
	if ( is_array( $v ) ) {
		$parts = array();
		foreach ( $v as $item ) {
			$t = cffcr_clean( $item );
			if ( '' !== $t ) {
				$parts[] = $t;
			}
		}
		$v = implode( ', ', $parts );
	} else {
		$v = cffcr_clean( $v );
	}
	return (string) $v;
}
function cffsp_phone_number( array $entry ): string {
	$v = $entry['11'] ?? '';
	if ( is_array( $v ) ) {
		$parts = array();
		foreach ( $v as $item ) {
			$t = cffcr_clean( $item );
			if ( '' !== $t ) {
				$parts[] = $t;
			}
		}
		$v = implode( ', ', $parts );
	} else {
		$v = cffcr_clean( $v );
	}
	return (string) $v;
}
function cffsp_company_name( array $entry ): string {
	$v = $entry['1'] ?? '';
	if ( is_array( $v ) ) {
		$parts = array();
		foreach ( $v as $item ) {
			$t = cffcr_clean( $item );
			if ( '' !== $t ) {
				$parts[] = $t;
			}
		}
		$v = implode( ', ', $parts );
	} else {
		$v = cffcr_clean( $v );
	}
	return (string) $v;
}
function cffsp_payment_method( array $entry ): string {
	$v = $entry['7'] ?? '';
	if ( is_array( $v ) ) {
		$parts = array();
		foreach ( $v as $item ) {
			$t = cffcr_clean( $item );
			if ( '' !== $t ) {
				$parts[] = $t;
			}
		}
		$v = implode( ', ', $parts );
	} else {
		$v = cffcr_clean( $v );
	}
	$method = (string) $v;
	if ( 'Pay by Invoice' === $method ) {
		$status = cffsp_payment( $entry, 'payment_status' );
		if ( 'Paid' === $status ) {
			return 'Bank Transfer';
		}
	}
	return $method;
}
function cffsp_payment_amount( array $entry ): string {
	$v = $entry['16'] ?? '';
	if ( is_array( $v ) ) {
		$parts = array();
		foreach ( $v as $item ) {
			$t = cffcr_clean( $item );
			if ( '' !== $t ) {
				$parts[] = $t;
			}
		}
		$v = implode( ', ', $parts );
	} else {
		$v = cffcr_clean( $v );
	}
	return (string) $v;
}
function cffsp_payment_status( array $entry ): string {
	$status = cffsp_payment( $entry, 'payment_status' );
	if ( 'Pay by Invoice' === cffsp_payment_method( $entry ) && 'Paid' !== $status ) {
		return 'Outstanding';
	}
	return $status;
}
function cffsp_payment_date( array $entry ): string {
	if ( 'Pay by Invoice' === cffsp_payment_method( $entry ) ) {
		return 'TBC';
	}
	return cffsp_payment( $entry, 'payment_date' );
}
function cffsp_payment( array $entry, string $key ): string {
	$v = $entry[ $key ] ?? '';
	if ( is_array( $v ) ) {
		$parts = array();
		foreach ( $v as $item ) {
			$t = cffcr_clean( $item );
			if ( '' !== $t ) {
				$parts[] = $t;
			}
		}
		$v = implode( ', ', $parts );
	} else {
		$v = cffcr_clean( $v );
	}
	return (string) $v;
}

function cffsp_signature( array $entry ): string {
	$parts = array( 'id=' . ( $entry['id'] ?? '' ) );
	foreach ( $entry as $key => $value ) {
		if ( is_array( $value ) ) {
			$value = wp_json_encode( $value );
		}
		$parts[] = (string) $key . '=' . $value;
	}
	return hash( 'sha256', implode( '|', $parts ) );
}

/* -------------------------------------------------------------------------
 * Columns / rows
 * ---------------------------------------------------------------------- */

function cffsp_unique_text( string $value ): string {
	$value = trim( $value );
	if ( preg_match( '/^(.+?)(?:\s*\1)+$/su', $value, $m ) ) {
		$value = trim( $m[1] );
	}

	$parts  = preg_split( '/\s*(?:[;|]|,|\R)\s*/u', $value, -1, PREG_SPLIT_NO_EMPTY );
	$unique = array();
	foreach ( $parts as $part ) {
		$key = mb_strtolower( $part );
		if ( ! isset( $unique[ $key ] ) ) {
			$unique[ $key ] = $part;
		}
	}

	return implode( ', ', array_values( $unique ) );
}

function cffsp_package( array $entry ): string {
	$raw = $entry['6'] ?? '';
	if ( is_array( $raw ) ) {
		$raw = (string) ( reset( $raw ) ?: '' );
	}
	$value = explode( '|', cffcr_clean( $raw ) )[0];
	$value = preg_replace( '/\s*,\s*\d+(?:\.\d+)?\s*$/', '', (string) $value );
	$value = preg_replace( '/\s*\([^()]*£[^()]*\)/u', '', (string) $value );
	return cffsp_unique_text( trim( (string) $value ) );
}

function cffsp_field( array $entry, string $id ): string {
	$v = $entry[ $id ] ?? '';
	if ( is_array( $v ) ) {
		$parts = array();
		foreach ( $v as $item ) {
			$t = cffcr_clean( $item );
			if ( '' !== $t ) {
				$parts[] = $t;
			}
		}
		return implode( ', ', $parts );
	}
	return cffcr_clean( $v );
}

function cffsp_columns(): array {
	return array(
		'Company Name',
		'First Name',
		'Last Name',
		'Email Address',
		'Phone Number',
		'Sponsorship Package',
		'Quantity',
		'VAT',
		'Total',
		'Payment Date',
		'Payment Status',
		'Payment Method',
	);
}

function cffsp_vat( array $entry ): string {
	$raw = cffsp_field( $entry, '18' );
	if ( '' !== $raw ) {
		return cffsp_money( $raw );
	}
	// Fallback: field 18 (VAT) is empty for this entry (often a calculated/read-only field
	// that did not compute). Derive VAT from package price x quantity vs total.
	$package_raw = $entry['6'] ?? '';
	if ( is_array( $package_raw ) ) {
		$package_raw = (string) ( reset( $package_raw ) ?: '' );
	}
	$package_raw = cffcr_clean( $package_raw );
	$price = 0.0;
	if ( preg_match( '/£\s*([\d,]+(?:\.\d+)?)/', $package_raw, $m ) ) {
		$price = (float) str_replace( ',', '', $m[1] );
	}
	$qty = (float) cffsp_quantity( $entry );
	if ( $qty <= 0 ) {
		$qty = 1;
	}
	$total_raw = cffsp_payment_amount( $entry );
	$total_plain = str_replace( array( '£', ',', ' ' ), '', $total_raw );
	$total = is_numeric( $total_plain ) ? (float) $total_plain : 0.0;

	$vat = 0.0;
	if ( $price > 0 && $total > 0 ) {
		// VAT = Total - (price x quantity), clamped to >= 0.
		$pre_vat = $price * $qty;
		$vat = $total - $pre_vat;
		if ( $vat < 0 ) {
			$vat = 0.0;
		}
	} elseif ( $total > 0 ) {
		// Last resort: assume 20% UK VAT.
		$vat = $total * ( 20 / 120 );
	}
	if ( $vat <= 0 ) {
		return '';
	}
	return '£' . number_format( $vat, 2, '.', ',' );
}

function cffsp_money( string $value ): string {
	$raw   = trim( $value );
	$plain = str_replace( array( '£', ',', ' ' ), '', $raw );
	if ( '' === $plain || ! is_numeric( $plain ) ) {
		return $raw;
	}
	return '£' . number_format( (float) $plain, 2, '.', ',' );
}

function cffsp_xlsx_cell( $cell, int $i ): array {
	if ( in_array( $i, array( 7, 8 ), true ) ) {
		$plain = str_replace( array( '£', ',', ' ' ), '', (string) $cell );
		if ( '' !== $plain && is_numeric( $plain ) ) {
			return cffcr_cell( $plain, true, 4 );
		}
	}
	return cffcr_cell( $cell, 6 === $i, 0 );
}

function cffsp_excel_columns(): array {
	$widths = array(
		'Company Name'        => 20,
		'Email Address'       => 34,
		'Sponsorship Package' => 55,
	);
	$columns = array();
	foreach ( cffsp_columns() as $header ) {
		$columns[] = array( 'header' => $header, 'width' => $widths[ $header ] ?? 20 );
	}
	return $columns;
}

function cffsp_rows( array $entries ): array {
	$rows = array();
	if ( empty( $entries ) ) {
		return $rows;
	}

	foreach ( $entries as $entry ) {
		$rows[] = array(
			cffsp_company_name( $entry ),
			cffsp_field( $entry, '10' ),
			cffsp_field( $entry, '13' ),
			cffsp_email_address( $entry ),
			cffsp_phone_number( $entry ),
			cffsp_package( $entry ),
			cffsp_quantity( $entry ),
			cffsp_vat( $entry ),
			cffsp_money( cffsp_payment_amount( $entry ) ),
			cffsp_payment_date( $entry ),
			cffsp_payment_status( $entry ),
			cffsp_payment_method( $entry ),
		);
	}

	return $rows;
}

/* -------------------------------------------------------------------------
 * Files
 * ---------------------------------------------------------------------- */

function cffsp_files(): array {
	$dir = cffsp_base_dir();

	return array(
		'csv'         => array(
			'path'  => $dir . '/awards-sponsorship-entries.csv',
			'label' => 'Sponsorship orders (CSV)',
			'mime'  => 'text/csv; charset=utf-8',
			'ext'   => 'csv',
		),
		'xlsx'        => array(
			'path'  => $dir . '/awards-sponsorship-entries.xlsx',
			'label' => 'Sponsorship orders (Excel workbook)',
			'mime'  => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
			'ext'   => 'xlsx',
		),
		'report'      => array(
			'path'  => $dir . '/awards-sponsorship-report.html',
			'label' => 'Sponsorship Report (HTML)',
			'mime'  => 'text/html; charset=utf-8',
			'ext'   => 'html',
		),
		'recent-csv'  => array(
			'path'  => $dir . '/recent-sponsorship-additions.csv',
			'label' => 'Recent additions (CSV)',
			'mime'  => 'text/csv; charset=utf-8',
			'ext'   => 'csv',
		),
		'recent-xlsx' => array(
			'path'  => $dir . '/recent-sponsorship-additions.xlsx',
			'label' => 'Recent additions (Excel)',
			'mime'  => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
			'ext'   => 'xlsx',
		),
		'id-1-xlsx'   => array(
			'path'  => $dir . '/newsletter.xlsx',
			'label' => 'Newsletter (Excel)',
			'mime'  => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
			'ext'   => 'xlsx',
		),
		'id-9-xlsx'   => array(
			'path'  => $dir . '/suppliers-review-survey.xlsx',
			'label' => 'Suppliers Review Survey (Excel)',
			'mime'  => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
			'ext'   => 'xlsx',
		),
		'id-10-xlsx'  => array(
			'path'  => $dir . '/accommodation-bookings.xlsx',
			'label' => 'Accommodation Bookings (Excel)',
			'mime'  => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
			'ext'   => 'xlsx',
		),
	);
}

function cffsp_archive_year( $year = '' ): string {
	$year = preg_replace( '/[^0-9]/', '', (string) $year );
	return ( 4 === strlen( $year ) ) ? $year : '2026';
}

function cffsp_archive_dir(): string {
	$dir = cffsp_base_dir() . '/archive-sponsorship-report';
	if ( ! is_dir( $dir ) ) {
		wp_mkdir_p( $dir );
	}
	if ( is_dir( $dir ) && ! file_exists( $dir . '/index.php' ) ) {
		@file_put_contents( $dir . '/index.php', "<?php\n// Silence is golden.\n" );
	}
	return $dir;
}

/**
 * Frozen YYYY- copies of the sponsorship files. Existing snapshots are
 * never overwritten, so archived files stay fixed at first capture.
 *
 * @return array<string, array{path:string,label:string,mime:string,ext:string}>
 */
function cffsp_archive_files( string $year = '2026' ): array {
	$out  = array();
	$year = cffsp_archive_year( $year );
	$dir  = cffsp_archive_dir();
	foreach ( cffsp_files() as $key => $file ) {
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
function cffsp_archive_years(): array {
	$dir   = cffsp_archive_dir();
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

function cffsp_next_archive_year(): string {
	$years = cffsp_archive_years();
	if ( empty( $years ) ) {
		return cffsp_archive_year( function_exists( 'current_time' ) ? current_time( 'Y' ) : date( 'Y' ) );
	}
	return cffsp_archive_year( (string) ( max( array_map( 'intval', $years ) ) + 1 ) );
}

/**
 * @return array{path:string,label:string,mime:string,ext:string}|null
 */
function cffsp_resolve_file_key( string $key ): ?array {
	$files = cffsp_files();
	if ( isset( $files[ $key ] ) ) {
		return $files[ $key ];
	}
	if ( preg_match( '/^(\d{4})-(.+)$/', $key, $m ) ) {
		$base_key = $m[2];
		if ( isset( $files[ $base_key ] ) ) {
			$year = cffsp_archive_year( $m[1] );
			return array(
				'path'  => cffsp_archive_dir() . '/' . $year . '-' . basename( $files[ $base_key ]['path'] ),
				'label' => $files[ $base_key ]['label'],
				'mime'  => $files[ $base_key ]['mime'],
				'ext'   => $files[ $base_key ]['ext'],
			);
		}
	}
	return null;
}

function cffsp_create_archive_snapshot( string $year = '2026', bool $force = false ): int {
	$created = 0;
	$year    = cffsp_archive_year( $year );
	$dir     = cffsp_archive_dir();
	$targets = array();
	foreach ( cffsp_files() as $file ) {
		$target    = $dir . '/' . $year . '-' . basename( $file['path'] );
		$targets[] = $target;
		if ( ! $force && file_exists( $target ) ) {
			continue;
		}
		if ( is_readable( $file['path'] ) && @copy( $file['path'], $target ) ) {
			$created++;
		}
	}
	if ( $force && is_dir( $dir ) ) {
		$names = scandir( $dir );
		if ( is_array( $names ) ) {
			foreach ( $names as $name ) {
				if ( preg_match( '/^' . preg_quote( $year, '/' ) . '-/', $name ) ) {
					$path = $dir . '/' . $name;
					if ( is_file( $path ) && ! in_array( $path, $targets, true ) ) {
						@unlink( $path );
					}
				}
			}
		}
	}
	return $created;
}

function cffsp_stream( string $key, bool $inline = false ): void {
	$file = cffsp_resolve_file_key( $key );
	if ( null === $file ) {
		wp_die( 'Unknown file.', 'Additional Info Report', array( 'response' => 404 ) );
	}
	cffcr_send_file( $file, $inline );
}

/* -------------------------------------------------------------------------
 * Context / HTML
 * ---------------------------------------------------------------------- */

function cffsp_context( array $entries ): array {
	$form_id = (int) ( $entries[0]['form_id'] ?? cffsp_form_id() );
	$form    = cffsp_form( $form_id );
	$map     = cffsp_field_map( $form );

	$sponsorship = 0;
	$amount  = 0.0;
	$paid    = 0;
	foreach ( $entries as $entry ) {
		$sponsorship += (int) cffsp_quantity( $entry );
		$amount  += (float) cffsp_payment_amount( $entry );
		if ( 'Paid' === cffsp_payment_status( $entry ) ) {
			$paid++;
		}
	}

	return array(
		'entries'       => $entries,
		'total_entries' => count( $entries ),
		'sponsorship'       => $sponsorship,
		'amount'        => $amount,
		'paid'          => $paid,
		'form_id'       => $form_id,
		'form_name'     => is_array( $form ) ? ( $form['title'] ?? 'Additional Info Report' ) : 'Additional Info Report',
		'stamp'         => date( 'j M Y' ),
		'excluded'      => cffsp_exclude_ids(),
	);
}

function cffsp_html( array $ctx, array $changed ): string {
	$out = array();
	$add = static function ( string $line ) use ( &$out ): void {
		$out[] = $line;
	};

	$entries = $ctx['entries'];

	/* hero */
	$add( '  <header class="hero">' );
	$add( '    <p class="eyebrow">Form ' . (int) $ctx['form_id'] . ' &middot; Entry report</p>' );
	$add( '    <h1>' . esc_html( $ctx['form_name'] ) . '</h1>' );
	$add( "    <p class=\"sub\">Find out who's bought sponsorship packages for The Yorkshire Wedding Awards at Headingley Stadium on Saturday 28th November 2026. All information generated from Gravity Forms.</p>" );
	$add( '    <div class="chiprow">' );
	$add( '      <span class="chip"><span class="dot"></span> Reporting date <b>' . esc_html( $ctx['stamp'] ) . '</b></span>' );
	$add( '      <span class="chip"><b>' . (int) $ctx['total_entries'] . '</b> entries included</span>' );
	if ( ! empty( $ctx['excluded'] ) ) {
		$add( '      <span class="chip"><b>' . count( $ctx['excluded'] ) . '</b> excluded</span>' );
	}
	$add( '    </div>' );
	$add( '  </header>' );
	$add( '' );

	/* summary line */
	$add( '  <div class="chiprow" style="margin: 14px 0 20px;">' );
	$add( '    <span class="chip">Packages sold <b>' . (int) $ctx['sponsorship'] . '</b> <span style="color:var(--muted)">(' . (int) $ctx['total_entries'] . ' orders)</span></span>' );
	$add( '    <span class="chip">Revenue <b>&pound;' . esc_html( number_format( (float) $ctx['amount'], 2 ) ) . '</b></span>' );
	$add( '    <span class="chip">Paid <b>' . (int) $ctx['paid'] . '</b> <span style="color:var(--muted)">of ' . (int) $ctx['total_entries'] . ' orders</span></span>' );
	$add( '    <span class="chip">Orders <b>' . (int) $ctx['total_entries'] . '</b></span>' );
	$add( '  </div>' );
	$add( '' );

	/* sort / filter toolbar */
	$add( '<div class="toolbar sponsorship-toolbar">' );
	$add( '  <div class="switch">' );
	$add( '    <button type="button" data-mode="alpha" aria-pressed="true">Alphabetical</button>' );
	$add( '    <button type="button" data-mode="newest" aria-pressed="false">Newest first</button>' );
	$add( '    <button type="button" data-mode="oldest" aria-pressed="false">Oldest first</button>' );
	$add( '    <button type="button" data-mode="outstanding" aria-pressed="false">Outstanding</button>' );
	$add( '  </div>' );
	$add( '  <span class="hint">Sort or filter the order list</span>' );
	$add( '</div>' );

	/* spreadsheet-style table */
	$add( '<div class="table-scroll">' );
	$add( '  <table class="flat">' );
	$add( '    <thead><tr>' );
	foreach ( cffsp_columns() as $col ) {
		$add( '      <th>' . esc_html( $col ) . '</th>' );
	}
	$add( '    </tr></thead>' );
	$add( '    <tbody id="sponsorship-tbody">' );

	$rows = cffsp_rows( $entries );
	foreach ( $entries as $i => $entry ) {
		$row     = $rows[ $i ];
		$company = cffsp_company_name( $entry );
		$status  = cffsp_payment_status( $entry );
		$entryDate = $entry['date_created'] ?? ( $entry['date'] ?? '' );
		$date      = is_numeric( $entryDate ) ? (int) $entryDate : (int) strtotime( (string) $entryDate );
		$add( '      <tr data-company="' . esc_attr( $company ) . '" data-date="' . $date . '" data-status="' . esc_attr( $status ) . '">' );
		foreach ( $row as $j => $cell ) {
			if ( 10 === $j ) {
				$cls = 'Paid' === $status ? 'status-paid' : ( 'Outstanding' === $status ? 'status-outstanding' : '' );
				$add( '        <td><span class="' . $cls . '">' . esc_html( $cell ) . '</span></td>' );
			} else {
				$add( '        <td>' . esc_html( $cell ) . '</td>' );
			}
		}
		$add( '      </tr>' );
	}

	$add( '    </tbody>' );
	$add( '  </table>' );
	$add( '</div>' );

	$add( '<script>' );
	$add( '(function () {' );
	$add( '  var tbody = document.getElementById("sponsorship-tbody");' );
	$add( '  if (!tbody) return;' );
	$add( '  var rows = Array.prototype.slice.call(tbody.querySelectorAll("tr"));' );
	$add( '  var buttons = document.querySelectorAll(".sponsorship-toolbar .switch button");' );
	$add( '  function setActive(mode) {' );
	$add( '    buttons.forEach(function (b) { b.setAttribute("aria-pressed", b.getAttribute("data-mode") === mode ? "true" : "false"); });' );
	$add( '  }' );
	$add( '  function apply(mode) {' );
	$add( '    if (mode === "newest") {' );
	$add( '      rows.forEach(function (r) { r.style.display = ""; });' );
	$add( '      rows.sort(function (a, b) { return (parseInt(b.getAttribute("data-date") || "0", 10) - parseInt(a.getAttribute("data-date") || "0", 10)); });' );
	$add( '    } else if (mode === "oldest") {' );
	$add( '      rows.forEach(function (r) { r.style.display = ""; });' );
	$add( '      rows.sort(function (a, b) { return (parseInt(a.getAttribute("data-date") || "0", 10) - parseInt(b.getAttribute("data-date") || "0", 10)); });' );
	$add( '    } else if (mode === "outstanding") {' );
	$add( '      rows.forEach(function (r) { r.style.display = (r.getAttribute("data-status") === "Outstanding") ? "" : "none"; });' );
	$add( '      rows.sort(function (a, b) { return (a.getAttribute("data-company") || "").localeCompare(b.getAttribute("data-company") || ""); });' );
	$add( '    } else {' );
	$add( '      rows.forEach(function (r) { r.style.display = ""; });' );
	$add( '      rows.sort(function (a, b) { return (a.getAttribute("data-company") || "").localeCompare(b.getAttribute("data-company") || ""); });' );
	$add( '    }' );
	$add( '    rows.forEach(function (r) { tbody.appendChild(r); });' );
	$add( '    setActive(mode);' );
	$add( '  }' );
	$add( '  buttons.forEach(function (b) { b.addEventListener("click", function () { apply(b.getAttribute("data-mode")); }); });' );
	$add( '  apply("alpha");' );
	$add( '})();' );
	$add( '</script>' );

	if ( ! empty( $changed ) ) {
		$add( '<h2>Recent additions</h2>' );
		$add( '<p class="cffcr-muted">' . count( $changed ) . ' new or updated order(s).</p>' );
	}

	$body     = implode( "\r\n", $out );
	$template = (string) file_get_contents( __DIR__ . '/report-template.html' );
	return str_replace( array( '{{TITLE}}', '{{SECTION}}', '{{BODY}}' ), array( esc_html( 'Awards Sponsorship' ), 'Additional Info Report', $body ), $template );
}
function cffsp_flatten_value( $value, array $choice_map = array() ): string {
	if ( is_array( $value ) || is_object( $value ) ) {
		$parts = array();
		foreach ( (array) $value as $item ) {
			$text = cffsp_flatten_value( $item, $choice_map );
			if ( '' !== $text ) {
				$parts[] = $text;
			}
		}
		return implode( ', ', $parts );
	}
	$text = cffcr_clean( $value );
	// Survey/rating answers are stored as internal codes (e.g. gsurvey...);
	// resolve them back to the choice label shown to the respondent.
	if ( isset( $choice_map[ $text ] ) ) {
		return $choice_map[ $text ];
	}
	return $text;
}

function cffsp_generic_field_value( array $entry, string $field_id, $field = null ): string {
	$choice_map = array();
	$choices    = is_object( $field ) ? ( $field->choices ?? array() ) : ( is_array( $field ) ? ( $field['choices'] ?? array() ) : array() );
	if ( is_array( $choices ) ) {
		foreach ( $choices as $choice ) {
			$c_value = is_object( $choice ) ? (string) ( $choice->value ?? '' ) : (string) ( $choice['value'] ?? '' );
			$c_text  = is_object( $choice ) ? (string) ( $choice->text ?? $choice->label ?? '' ) : (string) ( $choice['text'] ?? $choice['label'] ?? '' );
			if ( '' !== $c_value && '' !== trim( $c_text ) ) {
				$choice_map[ $c_value ] = trim( $c_text );
			}
		}
	}
	$matching = array();
	foreach ( array_keys( $entry ) as $key ) {
		$key = (string) $key;
		if ( $key === $field_id || 0 === strpos( $key, $field_id . '.' ) ) {
			$matching[] = $key;
		}
	}
	usort( $matching, 'strnatcmp' );

	$parts = array();
	foreach ( $matching as $key ) {
		$text = cffsp_flatten_value( $entry[ $key ] ?? '', $choice_map );
		if ( '' !== $text ) {
			$parts[] = $text;
		}
	}
	$value = implode( ', ', $parts );

	// Fallback for any survey/likert codes the choice map did not resolve:
	// ask Gravity Forms for the exported (readable) value of this field.
	if ( '' !== $value && preg_match( '/\b(?:gsurvey|glikert)[0-9a-z]+/i', $value ) && is_object( $field ) && method_exists( $field, 'get_value_export' ) ) {
		$export = $field->get_value_export( $entry, $field_id, true );
		$text   = cffsp_flatten_value( $export, $choice_map );
		if ( '' !== $text && ! preg_match( '/\b(?:gsurvey|glikert)[0-9a-z]+/i', $text ) ) {
			return $text;
		}
	}

	return $value;
}

/**
 * One worksheet with every entry for a form: Entry ID, Date Created, then
 * one column per form field (in form order, sub-inputs joined).
 */
function cffsp_generic_sheet( int $form_id, string $sheet_name, array $entries ): array {
	$form   = cffsp_form( $form_id );
	$fields = array();
	foreach ( (array) ( $form['fields'] ?? array() ) as $field ) {
		$id    = is_object( $field ) ? ( $field->id ?? null ) : ( $field['id'] ?? null );
		$label = is_object( $field ) ? (string) ( $field->label ?? '' ) : (string) ( $field['label'] ?? '' );
		$type  = is_object( $field ) ? (string) ( $field->type ?? '' ) : (string) ( $field['type'] ?? '' );
		if ( null === $id || in_array( $type, array( 'html', 'section' ), true ) ) {
			continue;
		}
		$label    = trim( $label );
		$fields[] = array(
			'id'    => (string) $id,
			'label' => '' !== $label ? $label : 'Field ' . $id,
			'field' => $field,
		);
	}

	$columns = array(
		array( 'header' => 'Entry ID', 'width' => 10 ),
		array( 'header' => 'Date Created', 'width' => 18 ),
	);
	foreach ( $fields as $field ) {
		$columns[] = array(
			'header' => $field['label'],
			'width'  => max( 14, min( 45, strlen( $field['label'] ) + 2 ) ),
		);
	}

	usort(
		$entries,
		static function ( $a, $b ) {
			return ( (int) ( $a['id'] ?? 0 ) ) <=> ( (int) ( $b['id'] ?? 0 ) );
		}
	);

	$rows = array();
	foreach ( $entries as $entry ) {
		$cells   = array(
			cffcr_cell( (string) ( $entry['id'] ?? '' ) ),
			cffcr_cell( cffsp_flatten_value( $entry['date_created'] ?? '' ) ),
		);
		foreach ( $fields as $field ) {
			$cells[] = cffcr_cell( cffsp_generic_field_value( $entry, $field['id'], $field['field'] ?? null ) );
		}
		$rows[] = $cells;
	}

	return array(
		'name'    => $sheet_name,
		'columns' => $columns,
		'rows'    => $rows,
		'filter'  => true,
	);
}

/* -------------------------------------------------------------------------
 * Generate
 * ---------------------------------------------------------------------- */

function cffsp_generate( string $archive_year = '2026', bool $force_archive = false ) {
	$form_id = cffsp_form_id();
	$entries = cffsp_fetch_entries( $form_id );
	if ( is_wp_error( $entries ) ) {
		return $entries;
	}
	if ( empty( $entries ) ) {
		return new WP_Error( 'cffsp_no_entries', 'No entries were returned for form ' . $form_id . '.' );
	}

	$ctx = cffsp_context( $entries );

	$state     = get_option( CFFSP_OPT_STATE, array() );
	$known     = ( is_array( $state ) && isset( $state['sigs'] ) && is_array( $state['sigs'] ) ) ? $state['sigs'] : array();
	$first_run = empty( $known );
	$current   = array();
	$new_ids   = array();
	$updated_ids = array();

	foreach ( $entries as $entry ) {
		$key            = (string) ( $entry['id'] ?? '' );
		$signature      = cffsp_signature( $entry );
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
		foreach ( $entries as $entry ) {
			if ( in_array( (string) ( $entry['id'] ?? '' ), $changed_ids, true ) ) {
				$changed[] = $entry;
			}
		}
	}

	$files    = cffsp_files();
	$warnings = array();

	$rows = cffsp_rows( $entries );
	try {
		cffcr_write_file( $files['csv']['path'], cffcr_csv( $rows, cffsp_columns() ) );
	} catch ( Exception $e ) {
		return new WP_Error( 'cffsp_write_failed', $e->getMessage() );
	}

	try {
		cffcr_write_xlsx(
			$files['xlsx']['path'],
			array(
				array(
					'name'    => 'Sponsorship',
					'columns' => cffsp_excel_columns(),
					'rows'    => array_map( static function ( $row ) {
						$cells = array();
						foreach ( $row as $i => $cell ) {
							$cells[] = cffsp_xlsx_cell( $cell, $i );
						}
						return $cells;
					}, $rows ),
					'filter'  => true,
				),
			)
		);
	} catch ( Exception $e ) {
		$warnings[] = 'Excel workbook not written: ' . $e->getMessage();
	}

	$recent_rows = cffsp_rows( $changed );
	try {
		cffcr_write_file( $files['recent-csv']['path'], cffcr_csv( $recent_rows, cffsp_columns() ) );
	} catch ( Exception $e ) {
		return new WP_Error( 'cffsp_write_failed', $e->getMessage() );
	}

	try {
		cffcr_write_xlsx(
			$files['recent-xlsx']['path'],
			array(
				array(
					'name'    => 'Recent additions',
					'columns' => cffsp_excel_columns(),
					'rows'    => array_map( static function ( $row ) {
						$cells = array();
						foreach ( $row as $i => $cell ) {
							$cells[] = cffsp_xlsx_cell( $cell, $i );
						}
						return $cells;
					}, $recent_rows ),
					'filter'  => true,
				),
			)
		);
	} catch ( Exception $e ) {
		$warnings[] = 'Recent additions workbook not written: ' . $e->getMessage();
	}

	try {
		cffcr_write_file( $files['report']['path'], cffsp_html( $ctx, $changed ) );
	} catch ( Exception $e ) {
		return new WP_Error( 'cffsp_write_failed', $e->getMessage() );
	}

	$extra_forms = array(
		1  => array( 'key' => 'id-1-xlsx', 'sheet' => 'Newsletter' ),
		9  => array( 'key' => 'id-9-xlsx', 'sheet' => 'Suppliers Review Survey' ),
		10 => array( 'key' => 'id-10-xlsx', 'sheet' => 'Accommodation Bookings' ),
	);
	foreach ( $extra_forms as $extra_form_id => $extra_form ) {
		try {
			$extra_entries = cffsp_fetch_entries( $extra_form_id );
			if ( is_wp_error( $extra_entries ) ) {
				$warnings[] = 'Form ' . $extra_form_id . ' Excel workbook not written: ' . $extra_entries->get_error_message();
				continue;
			}
			cffcr_write_xlsx(
				$files[ $extra_form['key'] ]['path'],
				array( cffsp_generic_sheet( $extra_form_id, $extra_form['sheet'], $extra_entries ) )
			);
		} catch ( Exception $e ) {
			$warnings[] = 'Form ' . $extra_form_id . ' Excel workbook not written: ' . $e->getMessage();
		}
	}

	cffsp_create_archive_snapshot( cffsp_archive_year( $archive_year ), $force_archive );

	update_option(
		CFFSP_OPT_STATE,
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
		'total'       => count( $entries ),
		'entries'     => count( $entries ),
		'sponsorship'     => $ctx['sponsorship'],
		'amount'      => $ctx['amount'],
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
					'first'   => $row[1],
					'last'    => $row[2],
					'sponsorship' => $row[6],
					'amount'  => $row[8],
				);
			},
			array_slice( $recent_rows, 0, 25 )
		),
	);

	update_option( CFFSP_OPT_LAST, $summary, false );

	return $summary;
}

/* -------------------------------------------------------------------------
 * Download URL
 * ---------------------------------------------------------------------- */

function cffsp_download_url( string $key, bool $inline = false ): string {
	$args = array(
		'action'   => 'cffsp_download',
		'file'     => $key,
		'_wpnonce' => wp_create_nonce( 'cffsp_download' ),
	);
	if ( $inline ) {
		$args['inline'] = '1';
	}
	return add_query_arg( $args, admin_url( 'admin-post.php' ) );
}

/* -------------------------------------------------------------------------
 * Admin page
 * ---------------------------------------------------------------------- */

function cffsp_render_page(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( 'You do not have permission to view this page.' );
	}

	$last   = get_option( CFFSP_OPT_LAST, array() );
	$files  = cffsp_files();
	$notice = get_transient( 'cffsp_notice_' . get_current_user_id() );
	if ( $notice ) {
		delete_transient( 'cffsp_notice_' . get_current_user_id() );
	}
	?>
	<div class="wrap cffcr">
		<h1>Additional Info Report</h1>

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
					<p class="l">Packages sold</p>
					<div class="v"><?php echo (int) ( $last['sponsorship'] ?? 0 ); ?></div>
					<p class="s"><?php echo (int) ( $last['entries'] ?? 0 ); ?> orders</p>
				</div>
				<div class="cffcr-card">
					<p class="l">Revenue</p>
					<div class="v">&pound;<?php echo esc_html( number_format( (float) ( $last['amount'] ?? 0 ), 2 ) ); ?></div>
					<p class="s">Across all orders</p>
				</div>
				<div class="cffcr-card <?php echo ( $last['paid'] ?? 0 ) < ( $last['entries'] ?? 0 ) ? 'warn' : ''; ?>">
					<p class="l">Paid</p>
					<div class="v"><?php echo (int) ( $last['paid'] ?? 0 ); ?></div>
					<p class="s">of <?php echo (int) ( $last['entries'] ?? 0 ); ?> orders</p>
				</div>
				<div class="cffcr-card">
					<p class="l">Orders</p>
					<div class="v"><?php echo (int) ( $last['entries'] ?? 0 ); ?></div>
					<p class="s">form submissions</p>
				</div>
			</div>
		<?php else : ?>
			<p class="cffcr-muted">No Additional Info Report has been generated yet. Press <strong>Refresh now</strong> to build the first one.</p>
		<?php endif; ?>

		<h2>Refresh</h2>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="cffsp_refresh">
			<?php wp_nonce_field( 'cffsp_refresh' ); ?>

			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="cffsp_form_id">Form ID</label></th>
					<td>
						<input type="number" min="1" step="1" class="small-text" id="cffsp_form_id" name="cffsp_form_id" value="<?php echo (int) cffsp_form_id(); ?>">
						<p class="description">Gravity Forms form that holds the sponsorship packages (default 8).</p>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="cffsp_exclude">Excluded entry IDs</label></th>
					<td>
						<input type="text" class="regular-text" id="cffsp_exclude" name="cffsp_exclude" value="<?php echo esc_attr( cffsp_exclude_raw() ); ?>">
						<p class="description">Comma separated, e.g. <code>1, 2</code>. Test or duplicate submissions listed here are left out of every file.</p>
					</td>
				</tr>
			</table>

			<p class="submit">
				<button type="submit" class="button button-primary button-hero">Refresh now</button>
				<span class="cffcr-muted">Reads the entries, rebuilds all eight files and records what changed.</span>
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
							<a class="button button-small" href="<?php echo esc_url( cffsp_download_url( $key ) ); ?>">Download</a>
							<?php if ( 'report' === $key ) : ?>
								<a class="button button-small" href="<?php echo esc_url( cffsp_download_url( $key, true ) ); ?>" target="_blank" rel="noopener">Open in new tab</a>
							<?php endif; ?>
						<?php endif; ?>
					</td>
				</tr>
			<?php endforeach; ?>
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
				<?php echo (int) $last['recent_rows']; ?> row<?php echo 1 === (int) $last['recent_rows'] ? '' : 's'; ?> listed.
			</p>
			<table class="widefat striped">
				<thead>
					<tr><th>Company</th><th>First Name</th><th>Last Name</th><th>Sponsorship</th><th>Amount</th></tr>
				</thead>
				<tbody>
				<?php foreach ( $last['recent'] as $row ) : ?>
					<tr>
						<td><?php echo esc_html( $row['company'] ); ?></td>
						<td><?php echo esc_html( $row['first'] ); ?></td>
						<td><?php echo esc_html( $row['last'] ); ?></td>
						<td><?php echo (int) $row['sponsorship']; ?></td>
						<td><?php echo esc_html( $row['amount'] ); ?></td>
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
			<input type="hidden" name="action" value="cffsp_reset">
			<?php wp_nonce_field( 'cffsp_reset' ); ?>
			<button type="submit" class="button">Clear baseline</button>
		</form>

		<h2>Archive</h2>
		<div class="cffcr-card cffcr-archive" style="margin-top:14px;">
			<?php $archive_years = cffsp_archive_years(); ?>
			<?php $next_archive_year = cffsp_next_archive_year(); ?>

			<?php if ( empty( $archive_years ) ) : ?>
				<p class="cffcr-muted" style="margin-bottom:12px;">No archived reports yet. Use the button below to create the <?php echo esc_html( $next_archive_year ); ?> archive.</p>
			<?php else : ?>
				<?php $archive_first = true; ?>
				<?php foreach ( $archive_years as $archive_year ) : ?>
					<?php $archive_files = cffsp_archive_files( $archive_year ); ?>
					<h3 style="margin:<?php echo $archive_first ? '0' : '18px'; ?> 0 6px;font-size:13px;"><?php echo esc_html( $archive_year ); ?> Archive Information</h3>
					<?php $archive_first = false; ?>
					<p class="cffcr-muted">Frozen copies of the files above, saved in the archive folder. They are not updated by future refreshes.</p>
					<p class="cffcr-muted" style="margin:0 0 12px;">Archive folder on this server: <code><?php echo esc_html( cffsp_archive_dir() ); ?></code></p>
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
										<a class="button button-small" href="<?php echo esc_url( cffsp_download_url( $archive_key ) ); ?>">Download</a>
										<?php if ( 'html' === $archive_file['ext'] ) : ?>
											<a class="button button-small" href="<?php echo esc_url( cffsp_download_url( $archive_key, true ) ); ?>" target="_blank" rel="noopener">Open in new tab</a>
										<?php endif; ?>
									<?php endif; ?>
								</td>
							</tr>
						<?php endforeach; ?>
						</tbody>
					</table>
					<?php if ( ! in_array( $archive_year, (array) get_option( 'cffsp_archive_overridden', array() ), true ) ) : ?>
						<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" onsubmit="return confirm('Replace the frozen <?php echo esc_html( $archive_year ); ?> archive with the current files? This one-time override cannot be repeated for <?php echo esc_html( $archive_year ); ?>.');">
							<input type="hidden" name="action" value="cffsp_archive_override">
							<?php wp_nonce_field( 'cffsp_archive_override' ); ?>
							<input type="hidden" name="cffsp_archive_year" value="<?php echo esc_attr( $archive_year ); ?>">
							<p style="margin:10px 0 0;"><button type="submit" class="button">Replace <?php echo esc_html( $archive_year ); ?> archive with current files (one-time override)</button></p>
						</form>
					<?php endif; ?>
				<?php endforeach; ?>
			<?php endif; ?>

			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="cffsp_archive_create">
				<?php wp_nonce_field( 'cffsp_archive_create' ); ?>
				<input type="hidden" name="cffsp_archive_year" value="<?php echo esc_attr( $next_archive_year ); ?>">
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
	'admin_post_cffsp_refresh',
	static function () {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'You do not have permission to do that.' );
		}
		check_admin_referer( 'cffsp_refresh' );

		if ( isset( $_POST['cffsp_form_id'] ) ) {
			update_option( CFFSP_OPT_FORM, max( 1, (int) $_POST['cffsp_form_id'] ), false );
		}
		if ( isset( $_POST['cffsp_exclude'] ) ) {
			$raw = sanitize_text_field( wp_unslash( $_POST['cffsp_exclude'] ) );
			update_option( CFFSP_OPT_EXCLUDE, $raw, false );
		}

		$result = cffsp_generate();

		if ( function_exists( 'cffcr_schedule_delayed_refresh' ) ) {
			cffcr_schedule_delayed_refresh();
		}

		if ( is_wp_error( $result ) ) {
			$notice = array(
				'type'    => 'error',
				'message' => 'Nothing was generated: ' . $result->get_error_message(),
			);
		} else {
			$message = sprintf(
				'Report refreshed: %d orders, %d packages, %s revenue.',
				$result['entries'],
				$result['sponsorship'],
				number_format( (float) $result['amount'], 2 )
			);
			if ( ! empty( $result['warnings'] ) ) {
				$message .= ' ' . implode( ' ', $result['warnings'] );
			}
			$notice = array(
				'type'    => empty( $result['warnings'] ) ? 'success' : 'warning',
				'message' => $message,
			);
		}

		set_transient( 'cffsp_notice_' . get_current_user_id(), $notice, 120 );
		wp_safe_redirect( admin_url( 'admin.php?page=' . CFFSP_SLUG ) );
		exit;
	}
);

add_action(
	'admin_post_cffsp_reset',
	static function () {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'You do not have permission to do that.' );
		}
		check_admin_referer( 'cffsp_reset' );

		delete_option( CFFSP_OPT_STATE );
		delete_option( CFFSP_OPT_LAST );

		set_transient(
			'cffsp_notice_' . get_current_user_id(),
			array(
				'type'    => 'success',
				'message' => 'Baseline cleared. The next refresh will treat every submission as known.',
			),
			120
		);

		wp_safe_redirect( admin_url( 'admin.php?page=' . CFFSP_SLUG ) );
		exit;
	}
);

add_action(
	'admin_post_cffsp_download',
	static function () {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'You do not have permission to download this file.' );
		}
		check_admin_referer( 'cffsp_download' );

		$key    = isset( $_GET['file'] ) ? sanitize_key( wp_unslash( $_GET['file'] ) ) : '';
		$inline = isset( $_GET['inline'] ) && '1' === $_GET['inline'];

		cffsp_stream( $key, $inline );
	}
);

add_action(
	'admin_post_cffsp_archive_create',
	static function () {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'You do not have permission to do that.' );
		}
		check_admin_referer( 'cffsp_archive_create' );

		$year          = isset( $_POST['cffsp_archive_year'] ) ? sanitize_text_field( wp_unslash( $_POST['cffsp_archive_year'] ) ) : '';
		$year          = cffsp_archive_year( $year );
		$exists_before = in_array( $year, cffsp_archive_years(), true );
		$result        = cffsp_generate( $year );
		$exists_after  = in_array( $year, cffsp_archive_years(), true );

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

		set_transient( 'cffsp_notice_' . get_current_user_id(), $notice, 120 );

		wp_safe_redirect( admin_url( 'admin.php?page=' . CFFSP_SLUG ) );
		exit;
	}
);

add_action(
	'admin_post_cffsp_archive_override',
	static function () {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'You do not have permission to do that.' );
		}
		check_admin_referer( 'cffsp_archive_override' );

		$year       = isset( $_POST['cffsp_archive_year'] ) ? sanitize_text_field( wp_unslash( $_POST['cffsp_archive_year'] ) ) : '';
		$year       = cffsp_archive_year( $year );
		$overridden = (array) get_option( 'cffsp_archive_overridden', array() );

		if ( in_array( $year, $overridden, true ) ) {
			$notice = array(
				'type'    => 'error',
				'message' => $year . ' archive has already been replaced by the one-time override and cannot be replaced again.',
			);
		} else {
			$result = cffsp_generate( $year, true );
			if ( is_wp_error( $result ) ) {
				$notice = array(
					'type'    => 'error',
					'message' => $year . ' archive not replaced: ' . $result->get_error_message(),
				);
			} else {
				$overridden[] = $year;
				update_option( 'cffsp_archive_overridden', $overridden, false );
				$notice = array(
					'type'    => 'success',
					'message' => $year . ' archive replaced with the current files (one-time override used). Those files will not be updated by future refreshes.',
				);
			}
		}

		set_transient( 'cffsp_notice_' . get_current_user_id(), $notice, 120 );

		wp_safe_redirect( admin_url( 'admin.php?page=' . CFFSP_SLUG ) );
		exit;
	}
);

/* -------------------------------------------------------------------------
 * REST
 * ---------------------------------------------------------------------- */

add_action(
	'rest_api_init',
	static function () {
		register_rest_route(
			'cffsp/v1',
			'/refresh',
			array(
				'methods'             => 'POST',
				'permission_callback' => static fn() => current_user_can( 'manage_options' ),
				'callback'            => static function ( WP_REST_Request $request ) {
					$params = (array) $request->get_json_params();

					if ( isset( $params['form_id'] ) ) {
						update_option( CFFSP_OPT_FORM, max( 1, (int) $params['form_id'] ), false );
					}
					if ( isset( $params['exclude'] ) ) {
						$exclude = $params['exclude'];
						if ( is_array( $exclude ) ) {
							$exclude = implode( ',', array_map( 'intval', $exclude ) );
						}
						update_option( CFFSP_OPT_EXCLUDE, sanitize_text_field( (string) $exclude ), false );
					}

					$archive_year = isset( $params['archive_year'] ) ? cffsp_archive_year( (string) $params['archive_year'] ) : '2026';
					$force        = ! empty( $params['force_archive'] );
					$overridden   = (array) get_option( 'cffsp_archive_overridden', array() );
					if ( $force && in_array( $archive_year, $overridden, true ) ) {
						return new WP_Error( 'cffsp_archive_override_used', $archive_year . ' archive has already been replaced by the one-time override.', array( 'status' => 409 ) );
					}

					$result = cffsp_generate( $archive_year, $force );
					if ( function_exists( 'cffcr_schedule_delayed_refresh' ) ) {
						cffcr_schedule_delayed_refresh();
					}
					if ( is_wp_error( $result ) ) {
						return new WP_Error( $result->get_error_code(), $result->get_error_message(), array( 'status' => 500 ) );
					}
					if ( $force ) {
						$overridden[] = $archive_year;
						update_option( 'cffsp_archive_overridden', $overridden, false );
					}
					return new WP_REST_Response( $result, 200 );
				},
			)
		);

		register_rest_route(
			'cffsp/v1',
			'/status',
			array(
				'methods'             => 'GET',
				'permission_callback' => static fn() => current_user_can( 'manage_options' ),
				'callback'            => static function () {
					$files = array();
					foreach ( cffsp_files() as $key => $file ) {
						$files[ $key ] = array(
							'exists' => is_readable( $file['path'] ),
							'size'   => is_readable( $file['path'] ) ? filesize( $file['path'] ) : 0,
							'mtime'  => is_readable( $file['path'] ) ? wp_date( 'c', filemtime( $file['path'] ) ) : null,
						);
					}
					return new WP_REST_Response(
						array(
							'last'        => get_option( CFFSP_OPT_LAST, array() ),
							'files'       => $files,
							'form_id'     => cffsp_form_id(),
							'excluded'    => cffsp_exclude_ids(),
							'base_dir'    => cffsp_base_dir(),
							'archive_dir' => cffsp_archive_dir(),
						),
						200
					);
				},
			)
		);

		register_rest_route(
			'cffsp/v1',
			'/file/(?P<key>[a-z0-9-]+)',
			array(
				'methods'             => 'GET',
				'permission_callback' => static fn() => current_user_can( 'manage_options' ),
				'callback'            => static function ( WP_REST_Request $request ) {
					$key  = $request->get_param( 'key' );
					$file = cffsp_resolve_file_key( (string) $key );
					if ( null === $file || ! is_readable( $file['path'] ) ) {
						return new WP_Error( 'cffsp_missing', 'File not generated yet.', array( 'status' => 404 ) );
					}
					cffcr_send_file( $file, false );
				},
			)
		);
	}
);

/* -------------------------------------------------------------------------
 * Menu
 * ---------------------------------------------------------------------- */

add_action(
	'admin_menu',
	static function () {
		add_menu_page(
			'Additional Info Report',
			'Sponsors + More',
			'manage_options',
			CFFSP_SLUG,
			'cffsp_render_page',
			CFFSP_ICON,
			29
		);
	}
);

/*
 * Keep Sponsorship Report immediately below Ticket Report.
 */
add_filter(
	'menu_order',
	static function ( $order ) {
		if ( ! in_array( CFFTCK_SLUG, $order, true ) || ! in_array( CFFSP_SLUG, $order, true ) ) {
			return $order;
		}
		$order = array_values( array_diff( $order, array( CFFSP_SLUG ) ) );
		$at    = array_search( CFFTCK_SLUG, $order, true );
		if ( false !== $at ) {
			array_splice( $order, (int) $at + 1, 0, array( CFFSP_SLUG ) );
		}
		return $order;
	},
	999
);
