<?php
/**
 * Supplier Choice Award report module (Gravity Forms form 7).
 *
 * Rebuilds a CSV, Excel workbook and HTML report from the Supplier Choice
 * Award form. Fields are discovered from the form at refresh time, so the
 * report follows the form when questions are added or renamed.
 */

defined( 'ABSPATH' ) || exit;

/* -------------------------------------------------------------------------
 * Settings
 * ---------------------------------------------------------------------- */

function cffsc_form_id(): int {
	$id = (int) get_option( CFFSC_OPT_FORM, 7 );
	return $id > 0 ? $id : 7;
}

function cffsc_exclude_raw(): string {
	$raw = get_option( CFFSC_OPT_EXCLUDE, '' );
	return is_string( $raw ) ? $raw : '';
}

function cffsc_exclude_ids(): array {
	$parts = preg_split( '/[^0-9]+/', cffsc_exclude_raw(), -1, PREG_SPLIT_NO_EMPTY );
	$ids   = array_map( 'intval', $parts ? $parts : array() );
	return array_values( array_unique( array_filter( $ids ) ) );
}

function cffsc_base_dir(): string {
	return cffcr_base_dir();
}

/* -------------------------------------------------------------------------
 * Gravity Forms data source
 * ---------------------------------------------------------------------- */

function cffsc_fetch_entries( ?int $form_id = null ) {
	$form_id = $form_id ?: cffsc_form_id();

	if ( ! class_exists( 'GFAPI' ) ) {
		return new WP_Error( 'cffsc_no_gf', 'Gravity Forms is not active (GFAPI missing).' );
	}

	$all    = array();
	$offset = 0;
	while ( true ) {
		$page = @GFAPI::get_entries( $form_id, array(), null, array( 'offset' => $offset, 'page_size' => 100 ) );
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
		return new WP_Error( 'cffsc_no_entries', 'No entries were returned for form ' . $form_id . '.' );
	}

	$exclude = cffsc_exclude_ids();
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
		return new WP_Error( 'cffsc_no_entries', 'All entries for form ' . $form_id . ' are excluded.' );
	}

	usort(
		$all,
		static function ( $a, $b ) {
			$da = (string) ( $a['date_created'] ?? '' );
			$db = (string) ( $b['date_created'] ?? '' );
			$ta = is_numeric( $da ) ? (int) $da : (int) strtotime( $da );
			$tb = is_numeric( $db ) ? (int) $db : (int) strtotime( $db );
			return $tb <=> $ta;
		}
	);

	return $all;
}

/**
 * Map of field id => question label for the current form.
 */
function cffsc_fields( int $form_id ): array {
	if ( ! class_exists( 'GFAPI' ) ) {
		return array();
	}
	$form = @GFAPI::get_form( $form_id );
	if ( ! is_array( $form ) || empty( $form['fields'] ) ) {
		return array();
	}

	$skip = array( 'html', 'section', 'page', 'captcha' );
	$out  = array();
	foreach ( $form['fields'] as $field ) {
		$id    = is_object( $field ) ? ( $field->id ?? '' ) : ( $field['id'] ?? '' );
		$type  = strtolower( (string) ( is_object( $field ) ? ( $field->type ?? '' ) : ( $field['type'] ?? '' ) ) );
		$label = is_object( $field ) ? ( $field->label ?? '' ) : ( $field['label'] ?? '' );
		$label = cffcr_clean( $label );
		if ( '' === (string) $id || in_array( $type, $skip, true ) ) {
			continue;
		}
		if ( '' === $label ) {
			$label = 'Field ' . $id;
		}
		$out[ (string) $id ] = $label;
		if ( count( $out ) >= 40 ) {
			break;
		}
	}
	return $out;
}

function cffsc_columns(): array {
	$fields = cffsc_fields( cffsc_form_id() );
	$cols   = array( 'Entry', 'Submitted' );
	foreach ( $fields as $label ) {
		$cols[] = $label;
	}
	return $cols;
}

function cffsc_excel_columns(): array {
	$out = array();
	foreach ( cffsc_columns() as $header ) {
		$out[] = array(
			'header' => $header,
			'width'  => in_array( $header, array( 'Entry', 'Submitted' ), true ) ? 16 : 26,
		);
	}
	return $out;
}

function cffsc_entry_value( array $entry, string $id ): string {
	$raw = $entry[ $id ] ?? '';
	if ( is_array( $raw ) ) {
		$parts = array();
		foreach ( $raw as $item ) {
			$t = cffcr_clean( $item );
			if ( '' !== $t ) {
				$parts[] = $t;
			}
		}
		return implode( ', ', $parts );
	}
	return cffcr_clean( $raw );
}

function cffsc_stamp( array $entry ): string {
	$dc = (string) ( $entry['date_created'] ?? '' );
	if ( '' === $dc ) {
		return '';
	}
	$ts = is_numeric( $dc ) ? (int) $dc : (int) strtotime( $dc );
	return $ts > 0 ? wp_date( 'd M Y H:i', $ts ) : $dc;
}

function cffsc_rows( array $entries, array $fields ): array {
	$rows = array();
	foreach ( $entries as $entry ) {
		$row = array( (string) ( $entry['id'] ?? '' ), cffsc_stamp( $entry ) );
		foreach ( array_keys( $fields ) as $id ) {
			$row[] = cffsc_entry_value( $entry, (string) $id );
		}
		$rows[] = $row;
	}
	return $rows;
}

function cffsc_signature( array $entry ): string {
	return hash( 'sha256', (string) ( $entry['id'] ?? '' ) . wp_json_encode( $entry ) );
}

/**
 * Pick a field for the vote tally: saved override first, then label match.
 */
function cffsc_pick_field( string $opt, array $fields, string $pattern ): string {
	$saved = (string) get_option( $opt, '' );
	if ( '' !== $saved && isset( $fields[ $saved ] ) ) {
		return $saved;
	}
	foreach ( $fields as $id => $label ) {
		if ( ! preg_match( $pattern, (string) $label ) ) {
			continue;
		}
		if ( preg_match( '/(email|phone|contact|address|postcode)/i', (string) $label ) ) {
			continue;
		}
		return (string) $id;
	}
	return '';
}

/**
 * Companies ranked by votes. A votes field may hold a number or a list of
 * companies; without one, each submission counts as a single vote.
 *
 * @return array<int,array{company:string,votes:int}>
 */
function cffsc_vote_tally( array $entries, array $fields ): array {
	$company_id = cffsc_pick_field( CFFSC_OPT_COMPANY_FIELD, $fields, '/(company|supplier|business|nominee|nomination)/i' );
	$votes_id   = cffsc_pick_field( CFFSC_OPT_VOTES_FIELD, $fields, '/(vote|rating|score)/i' );

	$counts = array();
	foreach ( $entries as $entry ) {
		$company = '' !== $company_id ? cffsc_entry_value( $entry, $company_id ) : '';
		if ( '' === $company ) {
			$company = '(No company)';
		}
		if ( ! isset( $counts[ $company ] ) ) {
			$counts[ $company ] = 0;
		}

		if ( '' === $votes_id ) {
			$counts[ $company ]++;
			continue;
		}

		$raw = $entry[ $votes_id ] ?? '';
		if ( is_array( $raw ) ) {
			$used = false;
			foreach ( $raw as $v ) {
				$v = cffcr_clean( $v );
				if ( '' === $v ) {
					continue;
				}
				if ( is_numeric( $v ) ) {
					$counts[ $company ] += (int) $v;
				} else {
					if ( ! isset( $counts[ $v ] ) ) {
						$counts[ $v ] = 0;
					}
					$counts[ $v ]++;
				}
				$used = true;
			}
			if ( ! $used ) {
				$counts[ $company ]++;
			}
		} else {
			$v = cffcr_clean( $raw );
			$counts[ $company ] += ( '' !== $v && is_numeric( $v ) ) ? (int) $v : 1;
		}
	}

	arsort( $counts );
	$out = array();
	foreach ( $counts as $name => $n ) {
		$out[] = array( 'company' => (string) $name, 'votes' => (int) $n );
	}
	return $out;
}

/* -------------------------------------------------------------------------
 * Files
 * ---------------------------------------------------------------------- */

function cffsc_files(): array {
	$dir = cffsc_base_dir();
	return array(
		'csv'    => array(
			'path'  => $dir . '/awards-supplier-choice-entries.csv',
			'label' => 'Supplier Choice entries (CSV)',
			'mime'  => 'text/csv; charset=utf-8',
			'ext'   => 'csv',
		),
		'xlsx'   => array(
			'path'  => $dir . '/awards-supplier-choice-entries.xlsx',
			'label' => 'Supplier Choice entries (Excel workbook)',
			'mime'  => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
			'ext'   => 'xlsx',
		),
		'report' => array(
			'path'  => $dir . '/awards-supplier-choice-report.html',
			'label' => 'Supplier Choice report (HTML)',
			'mime'  => 'text/html; charset=utf-8',
			'ext'   => 'html',
		),
	);
}

function cffsc_stream( string $key, bool $inline = false ): void {
	$files = cffsc_files();
	if ( ! isset( $files[ $key ] ) ) {
		wp_die( 'Unknown file.', 'Report', array( 'response' => 404 ) );
	}
	cffcr_send_file( $files[ $key ], $inline );
}

function cffsc_download_url( string $key, bool $inline = false ): string {
	$args = array(
		'action'   => 'cffsc_download',
		'file'     => $key,
		'_wpnonce' => wp_create_nonce( 'cffsc_download' ),
	);
	if ( $inline ) {
		$args['inline'] = 1;
	}
	return esc_url( add_query_arg( $args, admin_url( 'admin-post.php' ) ) );
}

/* -------------------------------------------------------------------------
 * HTML
 * ---------------------------------------------------------------------- */

function cffsc_html( array $ctx ): string {
	$e = static function ( $v ) { return esc_html( (string) $v ); };
	$out = array();
	$out[] = '<!doctype html><html lang="en"><head><meta charset="utf-8">';
	$out[] = '<meta name="viewport" content="width=device-width, initial-scale=1">';
	$out[] = '<title>Supplier Choice Award report</title>';
	$out[] = '<style>';
	$out[] = 'body{font:14px/1.5 -apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,sans-serif;color:#1f2937;background:#f8fafc;margin:0;padding:32px}';
	$out[] = '.wrap{max-width:1200px;margin:0 auto}.hero{background:#fff;border-radius:12px;padding:24px 28px;box-shadow:0 1px 3px rgba(0,0,0,.08);margin-bottom:20px}';
	$out[] = 'h1{margin:0 0 6px;font-size:26px}.sub{color:#64748b;margin:0}.chip{display:inline-block;background:#eef2ff;color:#3730a3;border-radius:999px;padding:4px 12px;font-size:12px;margin:10px 8px 0 0}';
	$out[] = 'table{width:100%;border-collapse:collapse;background:#fff;border-radius:10px;overflow:hidden;box-shadow:0 1px 3px rgba(0,0,0,.08)}';
	$out[] = 'th,td{padding:9px 12px;text-align:left;border-bottom:1px solid #e5e7eb;vertical-align:top}th{background:#f1f5f9;font-size:12px;text-transform:uppercase;letter-spacing:.04em;color:#475569}';
	$out[] = 'tr:last-child td{border-bottom:0}td.id{color:#94a3b8}.note{color:#64748b;font-size:12px;margin-top:14px}';
	$out[] = '.switch{display:inline-flex;background:#e2e8f0;border-radius:8px;padding:3px;margin:0 0 14px}.switch button{border:0;background:transparent;padding:7px 16px;border-radius:6px;font:inherit;cursor:pointer;color:#475569}';
	$out[] = '.switch button[aria-pressed="true"]{background:#fff;color:#1e293b;box-shadow:0 1px 2px rgba(0,0,0,.1);font-weight:600}';
	$out[] = '.winner{background:#fff;border-left:5px solid #e11d48;border-radius:10px;padding:18px 22px;margin-bottom:16px;box-shadow:0 1px 3px rgba(0,0,0,.08)}';
	$out[] = '.winner .label{font-size:11px;text-transform:uppercase;letter-spacing:.08em;color:#e11d48;font-weight:700}.winner .name{font-size:24px;font-weight:700;margin:4px 0}.winner .count{color:#64748b}';
	$out[] = '.rank{font-variant-numeric:tabular-nums;color:#64748b}';
	$out[] = '</style></head><body><div class="wrap">';
	$out[] = '<header class="hero"><h1>Supplier Choice Award</h1>';
	$out[] = '<p class="sub">One row per submission, generated from Gravity Forms form ' . (int) $ctx['form_id'] . ' on ' . $e( $ctx['stamp'] ) . '.</p>';
	$out[] = '<span class="chip"><b>' . (int) $ctx['total'] . '</b> entries</span>';
	$out[] = '<span class="chip">' . count( $ctx['columns'] ) . ' columns</span>';
	$out[] = '</header><section>';
	$out[] = '<div class="switch" role="group" aria-label="Report view">';
	$out[] = '<button type="button" id="cffsc-tab-entries" aria-pressed="true" aria-controls="cffsc-view-entries">All entries</button>';
	$out[] = '<button type="button" id="cffsc-tab-votes" aria-pressed="false" aria-controls="cffsc-view-votes">Top voted</button>';
	$out[] = '</div>';
	$out[] = '<div id="cffsc-view-entries"><table><thead><tr>';
	foreach ( $ctx['columns'] as $header ) {
		$out[] = '<th>' . $e( $header ) . '</th>';
	}
	$out[] = '</tr></thead><tbody>';
	foreach ( $ctx['rows'] as $row ) {
		$out[] = '<tr>';
		foreach ( $row as $i => $cell ) {
			$cls = 0 === $i ? ' class="id"' : '';
			$out[] = '<td' . $cls . '>' . $e( $cell ) . '</td>';
		}
		$out[] = '</tr>';
	}
	$out[] = '</tbody></table></div>';
	$out[] = '<div id="cffsc-view-votes" hidden>';
	$tally = $ctx['tally'] ?? array();
	if ( ! empty( $tally ) ) {
		$top = $tally[0];
		$out[] = '<div class="winner"><div class="label">Company with the most votes</div>';
		$out[] = '<div class="name">' . $e( $top['company'] ) . '</div>';
		$out[] = '<div class="count"><b>' . (int) $top['votes'] . '</b> vote' . ( 1 === (int) $top['votes'] ? '' : 's' ) . '</div></div>';
		$out[] = '<table><thead><tr><th class="rank">#</th><th>Company</th><th>Votes</th></tr></thead><tbody>';
		foreach ( $tally as $i => $row ) {
			$out[] = '<tr><td class="rank">' . ( $i + 1 ) . '</td><td>' . $e( $row['company'] ) . '</td><td><b>' . (int) $row['votes'] . '</b></td></tr>';
		}
		$out[] = '</tbody></table>';
	} else {
		$out[] = '<p class="note">No submissions to tally yet.</p>';
	}
	$out[] = '</div>';
	$out[] = '<p class="note">Generated by Event Reports &middot; ' . $e( CFFCR_VERSION ) . '</p>';
	$out[] = '<script>(function(){var a=document.getElementById("cffsc-tab-entries"),b=document.getElementById("cffsc-tab-votes"),x=document.getElementById("cffsc-view-entries"),y=document.getElementById("cffsc-view-votes");function go(v){var e=v==="votes";a.setAttribute("aria-pressed",e?"false":"true");b.setAttribute("aria-pressed",e?"true":"false");x.hidden=e;y.hidden=!e;}a.addEventListener("click",function(){go("entries");});b.addEventListener("click",function(){go("votes");});})();</script>';
	$out[] = '</section></div></body></html>';
	return implode( "\n", $out );
}

/* -------------------------------------------------------------------------
 * Generate
 * ---------------------------------------------------------------------- */

function cffsc_generate() {
	$form_id = cffsc_form_id();
	$entries = cffsc_fetch_entries( $form_id );
	if ( is_wp_error( $entries ) ) {
		return $entries;
	}

	$fields  = cffsc_fields( $form_id );
	$columns = cffsc_columns();
	$rows    = cffsc_rows( $entries, $fields );
	$tally   = cffsc_vote_tally( $entries, $fields );

	$state     = get_option( CFFSC_OPT_STATE, array() );
	$known     = ( is_array( $state ) && isset( $state['sigs'] ) && is_array( $state['sigs'] ) ) ? $state['sigs'] : array();
	$first_run = empty( $known );
	$current   = array();
	$new_ids   = array();
	$updated   = array();
	foreach ( $entries as $entry ) {
		$key               = (string) ( $entry['id'] ?? '' );
		$sig               = cffsc_signature( $entry );
		$current[ $key ]   = $sig;
		if ( ! isset( $known[ $key ] ) ) {
			$new_ids[] = $key;
		} elseif ( $known[ $key ] !== $sig ) {
			$updated[] = $key;
		}
	}
	$removed = array_values( array_diff( array_keys( $known ), array_keys( $current ) ) );

	$files    = cffsc_files();
	$warnings = array();

	try {
		cffcr_write_file( $files['csv']['path'], cffcr_csv( $rows, $columns ) );
	} catch ( Exception $e ) {
		return new WP_Error( 'cffsc_write_failed', $e->getMessage() );
	}

	try {
		cffcr_write_xlsx(
			$files['xlsx']['path'],
			array(
				array(
					'name'    => 'Supplier Choice',
					'columns' => cffsc_excel_columns(),
					'rows'    => array_map(
						static function ( $row ) {
							return array_map( static function ( $cell ) { return cffcr_cell( $cell ); }, $row );
						},
						$rows
					),
					'filter'  => true,
				),
				array(
					'name'    => 'Top voted',
					'columns' => array(
						array( 'header' => 'Rank', 'width' => 8 ),
						array( 'header' => 'Company', 'width' => 40 ),
						array( 'header' => 'Votes', 'width' => 12 ),
					),
					'rows'    => array_map(
						static function ( $row, $i ) {
							return array( cffcr_cell( $i + 1, true ), cffcr_cell( $row['company'] ), cffcr_cell( $row['votes'], true ) );
						},
						$tally,
						array_keys( $tally )
					),
					'filter'  => true,
				),
			)
		);
	} catch ( Exception $e ) {
		$warnings[] = 'Excel workbook not written: ' . $e->getMessage();
	}

	try {
		cffcr_write_file(
			$files['report']['path'],
			cffsc_html(
				array(
					'form_id' => $form_id,
					'stamp'   => wp_date( 'd M Y H:i' ),
					'total'   => count( $entries ),
					'columns' => $columns,
					'rows'    => $rows,
					'tally'   => $tally,
				)
			)
		);
	} catch ( Exception $e ) {
		return new WP_Error( 'cffsc_write_failed', $e->getMessage() );
	}

	update_option(
		CFFSC_OPT_STATE,
		array(
			'form_id' => $form_id,
			'updated' => current_time( 'mysql' ),
			'sigs'    => $current,
		),
		false
	);

	$summary = array(
		'time'      => current_time( 'mysql' ),
		'form_id'   => $form_id,
		'total'     => count( $entries ),
		'first_run' => $first_run,
		'new'       => count( $new_ids ),
		'updated'   => count( $updated ),
		'removed'   => count( $removed ),
		'warnings'  => $warnings,
	);
	update_option( CFFSC_OPT_LAST, $summary, false );
	return $summary;
}

/* -------------------------------------------------------------------------
 * Admin page
 * ---------------------------------------------------------------------- */

function cffsc_render_page(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$last  = get_option( CFFSC_OPT_LAST, array() );
	$files = cffsc_files();
	?>
	<div class="wrap">
		<h1>Supplier Choice Report</h1>
		<p>One-click CSV, Excel and HTML report for the Supplier Choice Award form (Gravity Forms form <?php echo (int) cffsc_form_id(); ?>).</p>

		<?php if ( isset( $_GET['cffsc_done'] ) ) : ?>
			<div class="notice notice-success is-dismissible"><p>Report refreshed.</p></div>
		<?php endif; ?>
		<?php if ( isset( $_GET['cffsc_error'] ) ) : ?>
			<div class="notice notice-error is-dismissible"><p>Refresh failed: <?php echo esc_html( sanitize_text_field( wp_unslash( $_GET['cffsc_error'] ) ) ); ?></p></div>
		<?php endif; ?>

		<?php if ( is_array( $last ) && ! empty( $last ) ) : ?>
			<p class="description">Last refreshed <?php echo esc_html( (string) ( $last['time'] ?? '' ) ); ?> &middot; <?php echo (int) ( $last['total'] ?? 0 ); ?> entries &middot; <?php echo (int) ( $last['new'] ?? 0 ); ?> new, <?php echo (int) ( $last['updated'] ?? 0 ); ?> updated, <?php echo (int) ( $last['removed'] ?? 0 ); ?> removed.</p>
		<?php endif; ?>

		<h2>Refresh</h2>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<?php wp_nonce_field( 'cffsc_refresh' ); ?>
			<input type="hidden" name="action" value="cffsc_refresh">
			<table class="form-table">
				<tr>
					<th scope="row"><label for="cffsc_form_id">Form ID</label></th>
					<td><input type="number" min="1" step="1" class="small-text" id="cffsc_form_id" name="cffsc_form_id" value="<?php echo (int) cffsc_form_id(); ?>">
					<p class="description">Gravity Forms form to read (default 7).</p></td>
				</tr>
				<tr>
					<th scope="row"><label for="cffsc_exclude">Excluded entry IDs</label></th>
					<td><input type="text" class="regular-text" id="cffsc_exclude" name="cffsc_exclude" value="<?php echo esc_attr( cffsc_exclude_raw() ); ?>">
					<p class="description">Comma separated entry IDs to leave out.</p></td>
				</tr>
				<tr>
					<th scope="row"><label for="cffsc_company_field">Company field ID</label></th>
					<td><input type="text" class="small-text" id="cffsc_company_field" name="cffsc_company_field" value="<?php echo esc_attr( (string) get_option( CFFSC_OPT_COMPANY_FIELD, '' ) ); ?>">
					<p class="description">Optional. Leave blank to detect the company question automatically (used by the Top voted tab).</p></td>
				</tr>
				<tr>
					<th scope="row"><label for="cffsc_votes_field">Votes field ID</label></th>
					<td><input type="text" class="small-text" id="cffsc_votes_field" name="cffsc_votes_field" value="<?php echo esc_attr( (string) get_option( CFFSC_OPT_VOTES_FIELD, '' ) ); ?>">
					<p class="description">Optional. Leave blank to count one vote per submission, or to detect a votes question automatically.</p></td>
				</tr>
			</table>
			<?php submit_button( 'Refresh now' ); ?>
		</form>

		<h2>Files</h2>
		<table class="widefat striped">
			<thead><tr><th>File</th><th>Updated</th><th>Size</th><th></th></tr></thead>
			<tbody>
			<?php foreach ( $files as $key => $file ) : ?>
				<tr>
					<td><?php echo esc_html( $file['label'] ); ?></td>
					<td><?php echo is_readable( $file['path'] ) ? esc_html( wp_date( 'd M Y H:i', filemtime( $file['path'] ) ) ) : '&mdash;'; ?></td>
					<td><?php echo is_readable( $file['path'] ) ? esc_html( size_format( filesize( $file['path'] ) ) ) : '&mdash;'; ?></td>
					<td>
						<a class="button button-small" href="<?php echo cffsc_download_url( $key ); ?>">Download</a>
						<?php if ( 'report' === $key ) : ?>
							<a class="button button-small" href="<?php echo cffsc_download_url( $key, true ); ?>" target="_blank" rel="noopener">Open in new tab</a>
						<?php endif; ?>
					</td>
				</tr>
			<?php endforeach; ?>
			</tbody>
		</table>
	</div>
	<?php
}

/* -------------------------------------------------------------------------
 * Hooks
 * ---------------------------------------------------------------------- */

add_action(
	'admin_post_cffsc_refresh',
	static function () {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'Not allowed.' );
		}
		check_admin_referer( 'cffsc_refresh' );
		if ( isset( $_POST['cffsc_form_id'] ) ) {
			update_option( CFFSC_OPT_FORM, max( 1, (int) $_POST['cffsc_form_id'] ), false );
		}
		$raw = isset( $_POST['cffsc_exclude'] ) ? sanitize_text_field( wp_unslash( $_POST['cffsc_exclude'] ) ) : '';
		update_option( CFFSC_OPT_EXCLUDE, $raw, false );
		$company_field = isset( $_POST['cffsc_company_field'] ) ? sanitize_text_field( wp_unslash( $_POST['cffsc_company_field'] ) ) : '';
		$votes_field   = isset( $_POST['cffsc_votes_field'] ) ? sanitize_text_field( wp_unslash( $_POST['cffsc_votes_field'] ) ) : '';
		update_option( CFFSC_OPT_COMPANY_FIELD, $company_field, false );
		update_option( CFFSC_OPT_VOTES_FIELD, $votes_field, false );

		$result = cffsc_generate();
		if ( is_wp_error( $result ) ) {
			wp_safe_redirect( add_query_arg( array( 'page' => CFFSC_SLUG, 'cffsc_error' => rawurlencode( $result->get_error_message() ) ), admin_url( 'admin.php' ) ) );
		} else {
			wp_safe_redirect( add_query_arg( array( 'page' => CFFSC_SLUG, 'cffsc_done' => 1 ), admin_url( 'admin.php' ) ) );
		}
		exit;
	}
);

add_action(
	'admin_post_cffsc_download',
	static function () {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'Not allowed.' );
		}
		check_admin_referer( 'cffsc_download' );
		$key    = isset( $_GET['file'] ) ? sanitize_key( (string) $_GET['file'] ) : '';
		$inline = ! empty( $_GET['inline'] );
		cffsc_stream( $key, $inline );
	}
);

add_action(
	'admin_menu',
	static function () {
		add_menu_page(
			'Supplier Choice Report',
			'Supplier Choice',
			'manage_options',
			CFFSC_SLUG,
			'cffsc_render_page',
			CFFSC_ICON
		);
	}
);
