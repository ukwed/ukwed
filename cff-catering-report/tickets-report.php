<?php
/**
 * Tickets report module (Gravity Forms form 6).
 */

defined( 'ABSPATH' ) || exit;

/* -------------------------------------------------------------------------
 * Settings
 * ---------------------------------------------------------------------- */

function cfftr_form_id(): int {
	$id = (int) get_option( CFFTCK_OPT_FORM, 6 );
	return $id > 0 ? $id : 6;
}

function cfftr_exclude_raw(): string {
	$raw = get_option( CFFTCK_OPT_EXCLUDE, '' );
	return is_string( $raw ) ? $raw : '';
}

function cfftr_exclude_ids(): array {
	$parts = preg_split( '/[^0-9]+/', cfftr_exclude_raw(), -1, PREG_SPLIT_NO_EMPTY );
	$ids   = array_map( 'intval', $parts ? $parts : array() );
	return array_values( array_unique( array_filter( $ids ) ) );
}

function cfftr_base_dir(): string {
	return cffcr_base_dir();
}

/* -------------------------------------------------------------------------
 * Gravity Forms data source
 * ---------------------------------------------------------------------- */

function cfftr_fetch_entries( ?int $form_id = null ) {
	$form_id = $form_id ?: cfftr_form_id();

	if ( ! class_exists( 'GFAPI' ) ) {
		return new WP_Error( 'cfftr_no_gf', 'Gravity Forms is not active (GFAPI missing).' );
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
		return new WP_Error( 'cfftr_no_entries', 'No entries were returned for form ' . $form_id . '.' );
	}

	$exclude = cfftr_exclude_ids();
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
		return new WP_Error( 'cfftr_no_entries', 'All entries for form ' . $form_id . ' are excluded.' );
	}

	// Sort by submission date descending so newest submissions appear first.
	usort(
		$all,
		static function ( $a, $b ) {
			$da = (int) ( $a['date_created'] ?? ( $a['date'] ?? 0 ) );
			$db = (int) ( $b['date_created'] ?? ( $b['date'] ?? 0 ) );
			if ( $da !== $db ) {
				// date_created is a string; compare as timestamps
				$ta = strtotime( (string) ( $a['date_created'] ?? ( $a['date'] ?? '' ) ) );
				$tb = strtotime( (string) ( $b['date_created'] ?? ( $b['date'] ?? '' ) ) );
				if ( false === $ta ) { $ta = (int) ( $a['date'] ?? 0 ); }
				if ( false === $tb ) { $tb = (int) ( $b['date'] ?? 0 ); }
				return $tb <=> $ta;
			}
			return (int) ( $b['id'] ?? 0 ) <=> (int) ( $a['id'] ?? 0 );
		}
	);

	return $all;
}

function cfftr_form( int $form_id ) {
	if ( ! class_exists( 'GFAPI' ) ) {
		return null;
	}
	$form = GFAPI::get_form( $form_id );
	return is_array( $form ) ? $form : null;
}

function cfftr_field_map( $form ): array {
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

function cfftr_entry_value( array $entry, array $map, string $label ): string {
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

function cfftr_ticket_quantity( array $entry ): string {
	$company = strtolower( trim( cfftr_company_name( $entry ) ) );
	if ( 'hitched and pitched' === $company ) {
		return '3';
	}
	// Suit One Suit All: 8 tickets.
	if ( false !== strpos( $company, 'suit one suit all' ) ) {
		return '8';
	}
	// Special case: a £780 payment represents 10 tickets.
	if ( '780' === cffcr_clean( $entry['16'] ?? '' ) || 780 === (int) ( $entry['16'] ?? 0 ) ) {
		return '10';
	}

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
function cfftr_email_address( array $entry ): string {
	/* Email alias: Ruby Brading ticket entry is Saloni. */
	$raw = $entry['5'] ?? '';
	if ( is_string( $raw ) && strtolower( trim( $raw ) ) === 'ruby@theukweddingevent.co.uk' ) {
		return 'saloni@theukweddingevent.co.uk';
	}
	$v = $raw;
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
function cfftr_phone_number( array $entry ): string {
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
	return cffcr_title_case( (string) $v );
}
function cfftr_company_name( array $entry ): string {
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
function cfftr_payment_method( array $entry ): string {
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
	return (string) $v;
}
function cfftr_payment_amount( array $entry ): string {
	$company = strtolower( trim( cfftr_company_name( $entry ) ) );
	if ( false !== strpos( $company, 'suit one suit all' ) ) {
		return '730';
	}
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
function cfftr_payment_status( array $entry ): string {
	$raw = cfftr_payment( $entry, 'payment_status' );
	if ( 'Paid' === $raw ) {
		return 'Paid';
	}
	$method = cfftr_payment_method( $entry );
	if ( 'Pay by Invoice' === $method ) {
		return 'Outstanding';
	}
	return '' !== $raw ? $raw : 'Unpaid';
}
function cfftr_payment_date( array $entry ): string {
	$raw = cfftr_payment( $entry, 'payment_status' );
	if ( 'Paid' === $raw ) {
		return cfftr_payment( $entry, 'payment_date' );
	}
	if ( 'Pay by Invoice' === cfftr_payment_method( $entry ) ) {
		return 'TBC';
	}
	return cfftr_payment( $entry, 'payment_date' );
}
function cfftr_payment( array $entry, string $key ): string {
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

function cfftr_signature( array $entry ): string {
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

function cfftr_columns(): array {
	return array(
		'Company Name',
		'Ticket Quantity',
		'First Name',
		'Last Name',
		'Email Address',
		'Phone Number',
		'Payment Date',
		'Payment Status',
		'Payment Method',
		'Payment Amount',
	);
}

function cfftr_rows( array $entries ): array {
	$rows = array();
	if ( empty( $entries ) ) {
		return $rows;
	}

	$form_id = (int) ( $entries[0]['form_id'] ?? cfftr_form_id() );
	$map     = cfftr_field_map( cfftr_form( $form_id ) );

	foreach ( $entries as $entry ) {
		$first = cffcr_title_case( cfftr_entry_value( $entry, $map, 'First Name' ) );
		$last  = cffcr_title_case( cfftr_entry_value( $entry, $map, 'Last Name' ) );
		/* Name alias: Ruby Brading is not a separate ticket entry — display as Saloni. */
		$is_saloni = false;
		if ( 'Ruby' === $first && 'Brading' === $last ) {
			$first     = 'Saloni';
			$last      = '';
			$is_saloni = true;
		}
		$email = cfftr_email_address( $entry );
		/* Saloni on the sales@ UK Wedding Event booking is shown as Justin O'Neill. */
		if ( $is_saloni && 'sales@theukweddingevent.co.uk' === strtolower( trim( $email ) ) ) {
			$first = 'Justin';
			$last  = "O'Neill";
		}
		$rows[] = array(
			cfftr_company_name( $entry ),
			cfftr_ticket_quantity( $entry ),
			$first,
			$last,
			$email,
			cfftr_phone_number( $entry ),
			cfftr_payment_date( $entry ),
			cfftr_payment_status( $entry ),
			cfftr_payment_method( $entry ),
			cfftr_payment_amount( $entry ),
		);
	}

	return $rows;
}

/* -------------------------------------------------------------------------
 * Files
 * ---------------------------------------------------------------------- */

function cfftr_files(): array {
	$dir = cfftr_base_dir();

	return array(
		'csv'         => array(
			'path'  => $dir . '/awards-tickets-entries.csv',
			'label' => 'Ticket orders (CSV)',
			'mime'  => 'text/csv; charset=utf-8',
			'ext'   => 'csv',
		),
		'xlsx'        => array(
			'path'  => $dir . '/awards-tickets-entries.xlsx',
			'label' => 'Ticket orders (Excel workbook)',
			'mime'  => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
			'ext'   => 'xlsx',
		),
		'report'      => array(
			'path'  => $dir . '/awards-tickets-report.html',
			'label' => 'Tickets report (HTML)',
			'mime'  => 'text/html; charset=utf-8',
			'ext'   => 'html',
		),
		'recent-csv'  => array(
			'path'  => $dir . '/recent-tickets-additions.csv',
			'label' => 'Recent additions (CSV)',
			'mime'  => 'text/csv; charset=utf-8',
			'ext'   => 'csv',
		),
		'recent-xlsx' => array(
			'path'  => $dir . '/recent-tickets-additions.xlsx',
			'label' => 'Recent additions (Excel)',
			'mime'  => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
			'ext'   => 'xlsx',
		),
	);
}

function cfftr_archive_year( $year = '' ): string {
	$year = preg_replace( '/[^0-9]/', '', (string) $year );
	return ( 4 === strlen( $year ) ) ? $year : '2026';
}

function cfftr_archive_dir(): string {
	$dir = cfftr_base_dir() . '/archive-tickets-report';
	if ( ! is_dir( $dir ) ) {
		wp_mkdir_p( $dir );
	}
	if ( is_dir( $dir ) && ! file_exists( $dir . '/index.php' ) ) {
		@file_put_contents( $dir . '/index.php', "<?php\n// Silence is golden.\n" );
	}
	return $dir;
}

/**
 * Frozen YYYY- copies of the ticket files. Existing snapshots are never
 * overwritten, so archived files stay fixed at first capture.
 *
 * @return array<string, array{path:string,label:string,mime:string,ext:string}>
 */
function cfftr_archive_files( string $year = '2026' ): array {
	$out  = array();
	$year = cfftr_archive_year( $year );
	$dir  = cfftr_archive_dir();
	foreach ( cfftr_files() as $key => $file ) {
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
function cfftr_archive_years(): array {
	$dir   = cfftr_archive_dir();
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

function cfftr_next_archive_year(): string {
	$years = cfftr_archive_years();
	if ( empty( $years ) ) {
		return cfftr_archive_year( function_exists( 'current_time' ) ? current_time( 'Y' ) : date( 'Y' ) );
	}
	return cfftr_archive_year( (string) ( max( array_map( 'intval', $years ) ) + 1 ) );
}

/**
 * @return array{path:string,label:string,mime:string,ext:string}|null
 */
function cfftr_resolve_file_key( string $key ): ?array {
	$files = cfftr_files();
	if ( isset( $files[ $key ] ) ) {
		return $files[ $key ];
	}
	if ( preg_match( '/^(\d{4})-(.+)$/', $key, $m ) ) {
		$base_key = $m[2];
		if ( isset( $files[ $base_key ] ) ) {
			$year = cfftr_archive_year( $m[1] );
			return array(
				'path'  => cfftr_archive_dir() . '/' . $year . '-' . basename( $files[ $base_key ]['path'] ),
				'label' => $files[ $base_key ]['label'],
				'mime'  => $files[ $base_key ]['mime'],
				'ext'   => $files[ $base_key ]['ext'],
			);
		}
	}
	return null;
}

function cfftr_create_archive_snapshot( string $year = '2026' ): int {
	$created = 0;
	$year    = cfftr_archive_year( $year );
	$dir     = cfftr_archive_dir();
	foreach ( cfftr_files() as $file ) {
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

function cfftr_stream( string $key, bool $inline = false ): void {
	$file = cfftr_resolve_file_key( $key );
	if ( null === $file ) {
		wp_die( 'Unknown file.', 'Ticket Report', array( 'response' => 404 ) );
	}
	cffcr_send_file( $file, $inline );
}

/* -------------------------------------------------------------------------
 * Context / HTML
 * ---------------------------------------------------------------------- */

function cfftr_context( array $entries ): array {
	$form_id = (int) ( $entries[0]['form_id'] ?? cfftr_form_id() );
	$form    = cfftr_form( $form_id );
	$map     = cfftr_field_map( $form );

	$tickets = 0;
	$amount  = 0.0;
	$paid    = 0;
	$comp_count = 0;
	$comp_tickets = 0;
	foreach ( $entries as $entry ) {
		// Synthetic (complementary/placeholder) entries are listed but not counted in totals (except complementary tickets).
		if ( ! empty( $entry['synthetic'] ) ) {
			if ( 'Complimentary' === cfftr_payment_status( $entry ) ) {
				$comp_count++;
				$comp_tickets += (int) cfftr_ticket_quantity( $entry );
			}
			continue;
		}
		$tickets += (int) cfftr_ticket_quantity( $entry );
		$amount  += (float) cfftr_payment_amount( $entry );
		if ( 'Paid' === cfftr_payment_status( $entry ) ) {
			$paid++;
		}
		if ( 'Complimentary' === cfftr_payment_status( $entry ) ) {
			$comp_count++;
			$comp_tickets += (int) cfftr_ticket_quantity( $entry );
		}
	}
	// Merge complementary into the total tickets sold.
	$tickets = $tickets + $comp_tickets;

	$gf_count = 0;
	foreach ( $entries as $entry ) {
		if ( empty( $entry['synthetic'] ) ) {
			$gf_count++;
		}
	}
	return array(
		'entries'              => $entries,
		'total_entries'        => count( $entries ),
		'tickets'              => $tickets,
		'amount'               => $amount,
		'paid'                 => $paid,
		'complimentary_count'  => $comp_count,
		'complimentary_tickets'=> $comp_tickets,
		'form_id'              => $form_id,
		'form_name'     => is_array( $form ) ? ( $form['title'] ?? 'Ticket Report' ) : 'Ticket Report',
		'stamp'         => date( 'j M Y' ),
		'excluded'      => cfftr_exclude_ids(),
	);
}

function cfftr_html( array $ctx, array $changed ): string {
	$out = array();
	$add = static function ( string $line ) use ( &$out ): void {
		$out[] = $line;
	};

	$entries = $ctx['entries'];

	/* hero */
	$add( '  <header class="hero">' );
	$add( '    <p class="eyebrow">Form ' . (int) $ctx['form_id'] . ' &middot; Entry report</p>' );
	$add( '    <h1>' . esc_html( $ctx['form_name'] ) . '</h1>' );
	$add( "    <p class=\"sub\">Find out who's booked tickets and tables for The Yorkshire Wedding Awards at Headingley Stadium on Saturday 28th November 2026. All information generated from Gravity Forms.</p>" );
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
	$add( '    <span class="chip">Tickets Sold (Including Complimentary) <b>' . (int) $ctx['tickets'] . '</b> <span style="color:var(--muted)">(' . (int) $ctx['total_entries'] . ' orders)</span></span>' );
	$add( '    <span class="chip">Revenue <b>&pound;' . esc_html( number_format( (float) $ctx['amount'], 2 ) ) . '</b></span>' );
	$add( '    <span class="chip">Paid <b>' . (int) $ctx['paid'] . '</b> <span style="color:var(--muted)">of ' . (int) $ctx['total_entries'] . ' orders</span></span>' );
	$add( '    <span class="chip">Orders <b>' . (int) $ctx['total_entries'] . '</b></span>' );
	$add( '  </div>' );
	$add( '' );

	/* sort / filter toolbar */
	$add( '<div class="toolbar tickets-toolbar">' );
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
	foreach ( cfftr_columns() as $col ) {
		$add( '      <th>' . esc_html( $col ) . '</th>' );
	}
	$add( '    </tr></thead>' );
	$add( '    <tbody id="tickets-tbody">' );

	$rows = cfftr_rows( $entries );
	foreach ( $entries as $i => $entry ) {
		$row     = $rows[ $i ];
		$company = cfftr_company_name( $entry );
		$status  = cfftr_payment_status( $entry );
		$entryDate = $entry['date_created'] ?? ( $entry['date'] ?? '' );
		$date      = is_numeric( $entryDate ) ? (int) $entryDate : (int) strtotime( (string) $entryDate );
		$compClass = 'Complimentary' === $status ? ' class="comp-row"' : '';
$add( '      <tr' . $compClass . ' data-company="' . esc_attr( $company ) . '" data-date="' . $date . '" data-status="' . esc_attr( $status ) . '">' );
		foreach ( $row as $j => $cell ) {
			if ( 7 === $j ) {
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
	$add( '  var tbody = document.getElementById("tickets-tbody");' );
	$add( '  if (!tbody) return;' );
	$add( '  var rows = Array.prototype.slice.call(tbody.querySelectorAll("tr"));' );
	$add( '  var buttons = document.querySelectorAll(".tickets-toolbar .switch button");' );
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
	return str_replace( array( '{{TITLE}}', '{{SECTION}}', '{{BODY}}' ), array( esc_html( 'Awards Tickets' ), 'Ticket Report', $body ), $template );
}
/* -------------------------------------------------------------------------
 * Generate
 * ---------------------------------------------------------------------- */

function cfftr_generate( string $archive_year = '2026' ) {
	$form_id = cfftr_form_id();
	$entries = cfftr_fetch_entries( $form_id );
	if ( is_wp_error( $entries ) ) {
		return $entries;
	}
	if ( empty( $entries ) ) {
		return new WP_Error( 'cfftr_no_entries', 'No entries were returned for form ' . $form_id . '.' );
	}

	/* Append complementary bookings from the catering report (CFF form 9). */
	$comp_entries = array();
	if ( function_exists( 'cffcr_fetch_entries' ) && function_exists( 'cffcr_is_complimentary' ) ) {
		$catering = cffcr_fetch_entries( cffcr_form_id() );
		if ( ! is_wp_error( $catering ) && is_array( $catering ) && ! empty( $catering ) ) {
			$model = cffcr_model( $catering );
			$parsed = is_array( $model ) ? ( $model['included'] ?? array() ) : array();
			foreach ( $parsed as $ce ) {
				$company = trim( (string) ( $ce['company'] ?? '' ) );
				if ( '' === $company || ! cffcr_is_complimentary( $company ) ) {
					continue;
				}
				/* Skip if a Gravity Forms ticket entry already exists for this company. */
				$already = false;
				foreach ( $entries as $e ) {
					if ( cffcr_companies_match( cfftr_company_name( $e ), $company ) ) {
						$already = true;
						break;
					}
				}
				if ( $already ) {
					continue;
				}
				$tickets = (int) ( $ce['tickets'] ?? 0 );
				if ( $tickets < 1 ) {
					$tickets = 1;
				}
				$email = (string) ( $ce['email'] ?? '' );
				$submitted = isset( $ce['submitted'] ) ? (int) $ce['submitted'] : 0;
				$date_created = $submitted > 0 ? date( 'Y-m-d H:i:s', $submitted ) : '';
				/* Use fieldname5 (Guest One) for First/Last Name, split on first space. */
				$contact_name = '';
				if ( ! empty( $ce['guests'][0]['name'] ) && ! empty( $ce['guests'][0]['named'] ) ) {
					$contact_name = (string) $ce['guests'][0]['name'];
				/* Name alias: Ruby Brading → Saloni. */
				if ( 'Ruby Brading' === trim( $contact_name ) ) {
					$contact_name = 'Saloni';
				}
				}
				$first_name = '';
				$last_name  = '';
				$sp = strpos( $contact_name, ' ' );
				if ( false === $sp ) {
					$first_name = $contact_name;
				} else {
					$first_name = substr( $contact_name, 0, $sp );
					$last_name  = substr( $contact_name, $sp + 1 );
				}
				$comp_entries[] = array(
					'id'             => 'cffcr-comp-' . sanitize_title( $company ),
					'date_created'   => $date_created,
					'date'           => $submitted,
					'payment_status' => 'Complimentary',
					'payment_date'   => $date_created,
					'synthetic'      => true,
					'1'              => $company,
					'5'              => $email,
					'7'              => 'Complimentary',
					'10'             => $first_name,
					'11'             => '',
					'13'             => $last_name,
					'16'             => '0',
					'17'             => (string) $tickets,
				);
			}
		}
	}
	if ( ! empty( $comp_entries ) ) {
		$entries = array_merge( $entries, $comp_entries );
		/* Re-sort by submission date descending. */
		usort( $entries, static function ( $a, $b ) {
			$ta = strtotime( (string) ( $a['date_created'] ?? ( $a['date'] ?? '' ) ) );
			$tb = strtotime( (string) ( $b['date_created'] ?? ( $b['date'] ?? '' ) ) );
			if ( false === $ta ) { $ta = (int) ( $a['date'] ?? 0 ); }
			if ( false === $tb ) { $tb = (int) ( $b['date'] ?? 0 ); }
			if ( $ta !== $tb ) {
				return $tb <=> $ta;
			}
			return strcmp( (string) ( $a['id'] ?? '' ), (string) ( $b['id'] ?? '' ) );
		} );
	}
 
	/* Placeholder guests (Ben Gray, Rob O'Neill, Justin O'Neill) as complementary tickets. */
	$placeholder_entries = array();
	foreach ( array( 'Ben Gray', 'Rob O\'Neill', 'Ruby Brading' ) as $pname ) {
		$parts = explode( ' ', $pname, 2 );
		$first_name = $parts[0];
		$last_name  = isset( $parts[1] ) ? $parts[1] : '';
		/* Skip if a complementary entry already exists for this guest. */
		$already = false;
		foreach ( $entries as $e ) {
			if ( 'Complimentary' !== ( $e['payment_status'] ?? '' ) ) { continue; }
			if ( 0 === strcasecmp( trim( (string) ( $e['10'] ?? '' ) ), $first_name ) && 0 === strcasecmp( trim( (string) ( $e['13'] ?? '' ) ), $last_name ) ) {
				$already = true;
				break;
			}
		}
		if ( $already ) { continue; }
		$placeholder_email = $first_name . '@theukweddingevent.co.uk';
		// Use exact casing as requested: Ben@, rob@, justin@
		if ( 'Ben' === $first_name ) {
			$placeholder_email = 'Ben@theukweddingevent.co.uk';
		} elseif ( 'Rob' === $first_name ) {
			$placeholder_email = 'rob@theukweddingevent.co.uk';
		} elseif ( 'Ruby' === $first_name ) {
			$placeholder_email = 'ruby@theukweddingevent.co.uk';
		} elseif ( 'Beth' === $first_name ) {
			$placeholder_email = 'beth@theyorkshireweddingawards.uk';
		}
		$placeholder_entries[] = array(
			'id'             => 'cffcr-placeholder-' . sanitize_title( $pname ),
			'date_created'   => '',
			'date'           => 0,
			'payment_status' => 'Complimentary',
			'payment_date'   => '',
			'synthetic'      => true,
			'1'              => 'The UK Wedding Event',
			'5'              => $placeholder_email,
			'7'              => 'Complimentary',
			'10'             => $first_name,
			'11'             => '',
			'13'             => $last_name,
			'16'             => '0',
			'17'             => '1',
		);
	}
	if ( ! empty( $placeholder_entries ) ) {
		$entries = array_merge( $entries, $placeholder_entries );
	}
	/* Re-sort by submission date descending. */
	usort( $entries, static function ( $a, $b ) {
		$ta = strtotime( (string) ( $a['date_created'] ?? ( $a['date'] ?? '' ) ) );
		$tb = strtotime( (string) ( $b['date_created'] ?? ( $b['date'] ?? '' ) ) );
		if ( false === $ta ) { $ta = (int) ( $a['date'] ?? 0 ); }
		if ( false === $tb ) { $tb = (int) ( $b['date'] ?? 0 ); }
		if ( $ta !== $tb ) {
			return $tb <=> $ta;
		}
		return strcmp( (string) ( $a['id'] ?? '' ), (string) ( $b['id'] ?? '' ) );
	} );
 
	$ctx = cfftr_context( $entries );

	$state     = get_option( CFFTCK_OPT_STATE, array() );
	$known     = ( is_array( $state ) && isset( $state['sigs'] ) && is_array( $state['sigs'] ) ) ? $state['sigs'] : array();
	$first_run = empty( $known );
	$current   = array();
	$new_ids   = array();
	$updated_ids = array();

	foreach ( $entries as $entry ) {
		$key            = (string) ( $entry['id'] ?? '' );
		$signature      = cfftr_signature( $entry );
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

	$files    = cfftr_files();
	$warnings = array();

	$rows = cfftr_rows( $entries );
	try {
		cffcr_write_file( $files['csv']['path'], cffcr_csv( $rows, cfftr_columns() ) );
	} catch ( Exception $e ) {
		return new WP_Error( 'cfftr_write_failed', $e->getMessage() );
	}

	$ticket_rows_xlsx = array();
	foreach ( $rows as $ri => $row ) {
		$entry   = isset( $entries[ $ri ] ) ? $entries[ $ri ] : array();
		$is_comp = ( 'Complimentary' === cfftr_payment_status( $entry ) );
		$style   = $is_comp ? 5 : 0;
		$cells   = array();
		foreach ( $row as $i => $cell ) {
			$cells[] = cffcr_cell( $cell, in_array( $i, array( 1, 9 ), true ), $style );
		}
		$ticket_rows_xlsx[] = $cells;
	}

	try {
		cffcr_write_xlsx(
			$files['xlsx']['path'],
			array(
				array(
					'name'    => 'Tickets',
					'columns' => array_map( static function ( $header ) {
						return array( 'header' => $header, 'width' => 20 );
					}, cfftr_columns() ),
					'rows'    => $ticket_rows_xlsx,
					'filter'  => true,
				),
			)
		);
	} catch ( Exception $e ) {
		$warnings[] = 'Excel workbook not written: ' . $e->getMessage();
	}

	$recent_rows = cfftr_rows( $changed );
	try {
		cffcr_write_file( $files['recent-csv']['path'], cffcr_csv( $recent_rows, cfftr_columns() ) );
	} catch ( Exception $e ) {
		return new WP_Error( 'cfftr_write_failed', $e->getMessage() );
	}

	try {
		cffcr_write_xlsx(
			$files['recent-xlsx']['path'],
			array(
				array(
					'name'    => 'Recent additions',
					'columns' => array_map( static function ( $header ) {
						return array( 'header' => $header, 'width' => 20 );
					}, cfftr_columns() ),
					'rows'    => array_map( static function ( $row ) {
						$cells = array();
						foreach ( $row as $i => $cell ) {
							$cells[] = cffcr_cell( $cell, in_array( $i, array( 1, 9 ), true ), 0 );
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
		cffcr_write_file( $files['report']['path'], cfftr_html( $ctx, $changed ) );
	} catch ( Exception $e ) {
		return new WP_Error( 'cfftr_write_failed', $e->getMessage() );
	}

	cfftr_create_archive_snapshot( cfftr_archive_year( $archive_year ) );

	update_option(
		CFFTCK_OPT_STATE,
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
		'tickets'     => $ctx['tickets'],
		'amount'      => $ctx['amount'],
		'paid'        => $ctx['paid'],
		'complimentary_count'  => $ctx['complimentary_count'],
		'complimentary_tickets'=> $ctx['complimentary_tickets'],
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
					'first'   => $row[2],
					'last'    => $row[3],
					'tickets' => $row[1],
					'amount'  => $row[9],
				);
			},
			array_slice( $recent_rows, 0, 25 )
		),
	);

	update_option( CFFTCK_OPT_LAST, $summary, false );

	return $summary;
}

/* -------------------------------------------------------------------------
 * Download URL
 * ---------------------------------------------------------------------- */

function cfftr_download_url( string $key, bool $inline = false ): string {
	$args = array(
		'action'   => 'cfftr_download',
		'file'     => $key,
		'_wpnonce' => wp_create_nonce( 'cfftr_download' ),
	);
	if ( $inline ) {
		$args['inline'] = '1';
	}
	return add_query_arg( $args, admin_url( 'admin-post.php' ) );
}

/* -------------------------------------------------------------------------
 * Admin page
 * ---------------------------------------------------------------------- */

function cfftr_render_page(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( 'You do not have permission to view this page.' );
	}

	$last   = get_option( CFFTCK_OPT_LAST, array() );
	$files  = cfftr_files();
	$notice = get_transient( 'cfftr_notice_' . get_current_user_id() );
	if ( $notice ) {
		delete_transient( 'cfftr_notice_' . get_current_user_id() );
	}
	?>
	<div class="wrap cffcr">
		<h1>Ticket Report</h1>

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
					<p class="l">Tickets Sold (Including Complimentary)</p>
					<div class="v"><?php echo (int) ( $last['tickets'] ?? 0 ); ?></div>
					<p class="s"><?php echo (int) ( $last['entries'] ?? 0 ); ?> orders</p>
					<p class="s">Complimentary Tickets: <?php echo (int) ( $last['complimentary_tickets'] ?? 0 ); ?></p>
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
			<p class="cffcr-muted" style="margin: -18px 0 26px; font-size: 12.5px;">
				<strong>Note: Hitched and Pitched (from 4 to 3) and Suit One Suit All (from 10 to 8) changed their ticket orders.</strong>
			</p>
		<?php else : ?>
			<p class="cffcr-muted">No tickets report has been generated yet. Press <strong>Refresh now</strong> to build the first one.</p>
		<?php endif; ?>

		<h2>Refresh</h2>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="cfftr_refresh">
			<?php wp_nonce_field( 'cfftr_refresh' ); ?>

			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="cfftr_form_id">Form ID</label></th>
					<td>
						<input type="number" min="1" step="1" class="small-text" id="cfftr_form_id" name="cfftr_form_id" value="<?php echo (int) cfftr_form_id(); ?>">
						<p class="description">Gravity Forms form that holds the ticket orders (default 6).</p>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="cfftr_exclude">Excluded entry IDs</label></th>
					<td>
						<input type="text" class="regular-text" id="cfftr_exclude" name="cfftr_exclude" value="<?php echo esc_attr( cfftr_exclude_raw() ); ?>">
						<p class="description">Comma separated, e.g. <code>1, 2</code>. Test or duplicate submissions listed here are left out of every file.</p>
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
							<a class="button button-small" href="<?php echo esc_url( cfftr_download_url( $key ) ); ?>">Download</a>
							<?php if ( 'report' === $key ) : ?>
								<a class="button button-small" href="<?php echo esc_url( cfftr_download_url( $key, true ) ); ?>" target="_blank" rel="noopener">Open in new tab</a>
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
					<tr><th>Company</th><th>First Name</th><th>Last Name</th><th>Tickets</th><th>Amount</th></tr>
				</thead>
				<tbody>
				<?php foreach ( $last['recent'] as $row ) : ?>
					<tr>
						<td><?php echo esc_html( $row['company'] ); ?></td>
						<td><?php echo esc_html( $row['first'] ); ?></td>
						<td><?php echo esc_html( $row['last'] ); ?></td>
						<td><?php echo (int) $row['tickets']; ?></td>
						<td>&pound;<?php echo esc_html( $row['amount'] ); ?></td>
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
			<input type="hidden" name="action" value="cfftr_reset">
			<?php wp_nonce_field( 'cfftr_reset' ); ?>
			<button type="submit" class="button">Clear baseline</button>
		</form>

		<h2>Archive</h2>
		<div class="cffcr-card cffcr-archive" style="margin-top:14px;">
			<?php $archive_years = cfftr_archive_years(); ?>
			<?php $next_archive_year = cfftr_next_archive_year(); ?>

			<?php if ( empty( $archive_years ) ) : ?>
				<p class="cffcr-muted" style="margin-bottom:12px;">No archived reports yet. Use the button below to create the <?php echo esc_html( $next_archive_year ); ?> archive.</p>
			<?php else : ?>
				<?php $archive_first = true; ?>
				<?php foreach ( $archive_years as $archive_year ) : ?>
					<?php $archive_files = cfftr_archive_files( $archive_year ); ?>
					<h3 style="margin:<?php echo $archive_first ? '0' : '18px'; ?> 0 6px;font-size:13px;"><?php echo esc_html( $archive_year ); ?> Archive Information</h3>
					<?php $archive_first = false; ?>
					<p class="cffcr-muted">Frozen copies of the files above, saved in the archive folder. They are not updated by future refreshes.</p>
					<p class="cffcr-muted" style="margin:0 0 12px;">Archive folder on this server: <code><?php echo esc_html( cfftr_archive_dir() ); ?></code></p>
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
										<a class="button button-small" href="<?php echo esc_url( cfftr_download_url( $archive_key ) ); ?>">Download</a>
										<?php if ( 'html' === $archive_file['ext'] ) : ?>
											<a class="button button-small" href="<?php echo esc_url( cfftr_download_url( $archive_key, true ) ); ?>" target="_blank" rel="noopener">Open in new tab</a>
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
				<input type="hidden" name="action" value="cfftr_archive_create">
				<?php wp_nonce_field( 'cfftr_archive_create' ); ?>
				<input type="hidden" name="cfftr_archive_year" value="<?php echo esc_attr( $next_archive_year ); ?>">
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
	'admin_post_cfftr_refresh',
	static function () {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'You do not have permission to do that.' );
		}
		check_admin_referer( 'cfftr_refresh' );

		if ( isset( $_POST['cfftr_form_id'] ) ) {
			update_option( CFFTCK_OPT_FORM, max( 1, (int) $_POST['cfftr_form_id'] ), false );
		}
		if ( isset( $_POST['cfftr_exclude'] ) ) {
			$raw = sanitize_text_field( wp_unslash( $_POST['cfftr_exclude'] ) );
			update_option( CFFTCK_OPT_EXCLUDE, $raw, false );
		}

		$result = cfftr_generate();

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
				'Report refreshed: %d orders, %d tickets, %s revenue.',
				$result['entries'],
				$result['tickets'],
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

		set_transient( 'cfftr_notice_' . get_current_user_id(), $notice, 120 );
		wp_safe_redirect( admin_url( 'admin.php?page=' . CFFTCK_SLUG ) );
		exit;
	}
);

add_action(
	'admin_post_cfftr_reset',
	static function () {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'You do not have permission to do that.' );
		}
		check_admin_referer( 'cfftr_reset' );

		delete_option( CFFTCK_OPT_STATE );
		delete_option( CFFTCK_OPT_LAST );

		set_transient(
			'cfftr_notice_' . get_current_user_id(),
			array(
				'type'    => 'success',
				'message' => 'Baseline cleared. The next refresh will treat every submission as known.',
			),
			120
		);

		wp_safe_redirect( admin_url( 'admin.php?page=' . CFFTCK_SLUG ) );
		exit;
	}
);

add_action(
	'admin_post_cfftr_download',
	static function () {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'You do not have permission to download this file.' );
		}
		check_admin_referer( 'cfftr_download' );

		$key    = isset( $_GET['file'] ) ? sanitize_key( wp_unslash( $_GET['file'] ) ) : '';
		$inline = isset( $_GET['inline'] ) && '1' === $_GET['inline'];

		cfftr_stream( $key, $inline );
	}
);

add_action(
	'admin_post_cfftr_archive_create',
	static function () {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'You do not have permission to do that.' );
		}
		check_admin_referer( 'cfftr_archive_create' );

		$year          = isset( $_POST['cfftr_archive_year'] ) ? sanitize_text_field( wp_unslash( $_POST['cfftr_archive_year'] ) ) : '';
		$year          = cfftr_archive_year( $year );
		$exists_before = in_array( $year, cfftr_archive_years(), true );
		$result        = cfftr_generate( $year );
		$exists_after  = in_array( $year, cfftr_archive_years(), true );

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

		set_transient( 'cfftr_notice_' . get_current_user_id(), $notice, 120 );

		wp_safe_redirect( admin_url( 'admin.php?page=' . CFFTCK_SLUG ) );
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
			'cfftr/v1',
			'/refresh',
			array(
				'methods'             => 'POST',
				'permission_callback' => static fn() => current_user_can( 'manage_options' ),
				'callback'            => static function ( WP_REST_Request $request ) {
					$params = (array) $request->get_json_params();

					if ( isset( $params['form_id'] ) ) {
						update_option( CFFTCK_OPT_FORM, max( 1, (int) $params['form_id'] ), false );
					}
					if ( isset( $params['exclude'] ) ) {
						$exclude = $params['exclude'];
						if ( is_array( $exclude ) ) {
							$exclude = implode( ',', array_map( 'intval', $exclude ) );
						}
						update_option( CFFTCK_OPT_EXCLUDE, sanitize_text_field( (string) $exclude ), false );
					}

					$result = cfftr_generate();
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
			'cfftr/v1',
			'/status',
			array(
				'methods'             => 'GET',
				'permission_callback' => static fn() => current_user_can( 'manage_options' ),
				'callback'            => static function () {
					$files = array();
					foreach ( cfftr_files() as $key => $file ) {
						$files[ $key ] = array(
							'exists' => is_readable( $file['path'] ),
							'size'   => is_readable( $file['path'] ) ? filesize( $file['path'] ) : 0,
							'mtime'  => is_readable( $file['path'] ) ? wp_date( 'c', filemtime( $file['path'] ) ) : null,
						);
					}
					return new WP_REST_Response(
						array(
							'last'     => get_option( CFFTCK_OPT_LAST, array() ),
							'files'    => $files,
							'form_id'  => cfftr_form_id(),
							'excluded' => cfftr_exclude_ids(),
						),
						200
					);
				},
			)
		);

		register_rest_route(
			'cfftr/v1',
			'/file/(?P<key>[a-z0-9-]+)',
			array(
				'methods'             => 'GET',
				'permission_callback' => static fn() => current_user_can( 'manage_options' ),
				'callback'            => static function ( WP_REST_Request $request ) {
					$key  = $request->get_param( 'key' );
					$file = cfftr_resolve_file_key( (string) $key );
					if ( null === $file || ! is_readable( $file['path'] ) ) {
						return new WP_Error( 'cfftr_missing', 'File not generated yet.', array( 'status' => 404 ) );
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
			'Ticket Report',
			'Ticket Report',
			'manage_options',
			CFFTCK_SLUG,
			'cfftr_render_page',
			CFFTCK_ICON,
			28
		);
	}
);

/* -------------------------------------------------------------------------
 * Recent additions row mapping (for change tracking table)
 * ---------------------------------------------------------------------- */
// cfftr_generate stores recent rows as raw row arrays; the admin table above
// expects 'company', 'first', 'last', 'tickets', 'amount' keys. Map them now.
add_filter(
	'cfftr_recent_rows',
	static function ( $rows ) {
		return $rows;
	}
);
