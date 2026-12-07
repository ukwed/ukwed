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
	define( 'CFFAC_VERSION', '1.3.77' );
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

function cffac_entry_id_by_company( string $target ): string {
	static $map = null;
	if ( null === $map ) {
		$map = array();
		if ( class_exists( 'GFAPI' ) ) {
			$entries = @GFAPI::get_entries( cffac_form_id(), array( 'status' => 'active' ), null, array( 'offset' => 0, 'page_size' => 500 ) );
			if ( is_array( $entries ) ) {
				foreach ( $entries as $candidate ) {
					if ( ! is_array( $candidate ) ) {
						continue;
					}
					$key = rtrim( strtolower( trim( cffac_company_name( $candidate ) ) ), '.' );
					if ( '' !== $key && ! isset( $map[ $key ] ) ) {
						$map[ $key ] = trim( (string) ( $candidate['id'] ?? '' ) );
					}
				}
			}
		}
	}
	$target_key = rtrim( strtolower( trim( $target ) ), '.' );
	return $map[ $target_key ] ?? '';
}

function cffac_norm_biz_id( $biz_id ): string {
	$biz_id  = trim( (string) $biz_id );
	$aliases = array(
		'1007' => 'ks photobooths ltd',
		'891'  => 'the cottage quill co',
		'1599' => 'charles tyrwhitt',
		'1679' => '3rdeyeimages wedding photography',
	);
	if ( isset( $aliases[ $biz_id ] ) ) {
		$entry_id = cffac_entry_id_by_company( $aliases[ $biz_id ] );
		if ( '' !== $entry_id ) {
			return $entry_id;
		}
	}
	return $biz_id;
}

function cffac_vote_count( array $entry ): string {
	static $map = null;
	if ( null === $map ) {
		$map = array();
		if ( class_exists( 'GFAPI' ) ) {
			$offset = 0;
			while ( true ) {
				$page = @GFAPI::get_entries( 5, array( 'status' => 'active' ), null, array( 'offset' => $offset, 'page_size' => 200 ) );
				if ( ! is_array( $page ) || empty( $page ) ) {
					break;
				}
				foreach ( $page as $v ) {
					if ( ! is_array( $v ) ) {
						continue;
					}
					if ( 'trash' === strtolower( (string) ( $v['status'] ?? '' ) ) ) {
						continue;
					}
					$bizId = cffac_norm_biz_id( trim( (string) ( $v['3'] ?? '' ) ) );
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
				$page = @GFAPI::get_entries( 5, array( 'status' => 'active' ), null, array( 'offset' => $offset, 'page_size' => 200 ) );
				if ( ! is_array( $page ) || empty( $page ) ) { break; }
				foreach ( $page as $v ) {
					if ( ! is_array( $v ) ) { continue; }
					if ( 'trash' === strtolower( (string) ( $v['status'] ?? '' ) ) ) { continue; }
					$bizId = cffac_norm_biz_id( trim( (string) ( $v['3'] ?? '' ) ) );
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
function cffac_scores_columns(): array {
	return array( 'Business Type', 'Business to Vote For', 'First Name', 'Last Name', 'Your Email', 'Wedding Date', 'Submitted', 'Value for Money', 'Quality of Work', 'Communication', 'Friendliness', 'Reliability', 'Survey Total Score', 'Additional Comments' );
}

/**
 * One row per Form 5 (public voting) entry: the linked Form 4 business,
 * its five individual Likert scores (fields 15/17/18/20/21), totals and
 * the free-text comment (field 14), plus voter details.
 */
function cffac_vote_stamp( array $entry ): string {
	$dc = (string) ( $entry['date_created'] ?? '' );
	if ( '' === $dc ) {
		return '';
	}
	$ts = is_numeric( $dc ) ? (int) $dc : (int) strtotime( $dc );
	return $ts > 0 ? wp_date( 'd M Y H:i', $ts ) : $dc;
}

function cffac_score_num_fmt( $n ): string {
	return rtrim( rtrim( number_format( (float) $n, 1 ), '0' ), '.' );
}

function cffac_vote_weighted_score( array $vote, string $fid, $field = null ): ?float {
	if ( is_object( $field ) && function_exists( 'gf_survey' ) ) {
		$survey = gf_survey();
		if ( is_object( $survey ) && method_exists( $survey, 'get_field_score' ) ) {
			$score = $survey->get_field_score( $field, $vote );
			if ( is_numeric( $score ) ) {
				return (float) $score;
			}
		}
	}

	$raw = $vote[ $fid ] ?? $vote[ $fid . '.1' ] ?? '';
	if ( is_array( $raw ) ) {
		$raw = reset( $raw );
	}
	$raw = cffcr_clean( $raw );
	if ( is_object( $field ) && ! empty( $field->choices ) && is_array( $field->choices ) ) {
		foreach ( $field->choices as $choice ) {
			$c_value = is_object( $choice ) ? ( $choice->value ?? '' ) : ( $choice['value'] ?? '' );
			$c_text  = is_object( $choice ) ? ( $choice->text ?? $choice->label ?? '' ) : ( $choice['text'] ?? $choice['label'] ?? '' );
			$c_score = is_object( $choice ) ? ( $choice->score ?? null ) : ( $choice['score'] ?? null );
			if ( is_numeric( $c_score ) && ( (string) $c_value === $raw || (string) $c_text === $raw ) ) {
				return (float) $c_score;
			}
		}
	}

	return null;
}

function cffac_score_max( $field, string $fid ): float {
	$defaults = array(
		'15' => 15.0,
		'17' => 10.0,
		'18' => 20.0,
		'20' => 17.0,
		'21' => 13.0,
	);
	$max = $defaults[ $fid ] ?? 10.0;
	if ( is_object( $field ) && ! empty( $field->choices ) && is_array( $field->choices ) ) {
		foreach ( $field->choices as $choice ) {
			$c_score = is_object( $choice ) ? ( $choice->score ?? null ) : ( $choice['score'] ?? null );
			if ( is_numeric( $c_score ) ) {
				$max = max( $max, (float) $c_score );
			}
		}
	}
	return $max;
}

function cffac_vote_score( array $vote, string $fid, $field = null ): string {
	/*
	 * The voter-facing rating is the choice label (1-10), available via
	 * get_value_export(..., true). The Survey API score is a weighted points
	 * value (each question is weighted differently), so only use it as a
	 * last-resort fallback.
	 */
	if ( is_object( $field ) && method_exists( $field, 'get_value_export' ) ) {
		$export = $field->get_value_export( $vote, $fid, true );
		if ( is_numeric( $export ) ) {
			return trim( (string) $export );
		}
		if ( is_scalar( $export ) && preg_match( '/(\d+(?:\.\d+)?)\s*$/', trim( (string) $export ), $m ) ) {
			return $m[1];
		}
	}

	$raw = $vote[ $fid ] ?? $vote[ $fid . '.1' ] ?? '';
	if ( is_array( $raw ) ) {
		$raw = reset( $raw );
	}
	$raw = cffcr_clean( $raw );
	if ( is_numeric( $raw ) ) {
		return $raw;
	}

	/* Map internal Likert codes (glikertcol...) back to their choice label. */
	if ( is_object( $field ) && ! empty( $field->choices ) && is_array( $field->choices ) ) {
		foreach ( $field->choices as $choice ) {
			$c_value = is_object( $choice ) ? ( $choice->value ?? '' ) : ( $choice['value'] ?? '' );
			$c_text  = is_object( $choice ) ? ( $choice->text ?? $choice->label ?? '' ) : ( $choice['text'] ?? $choice['label'] ?? '' );
			if ( (string) $c_value === $raw && is_numeric( $c_text ) ) {
				return trim( (string) $c_text );
			}
		}
	}

	if ( is_object( $field ) && function_exists( 'gf_survey' ) ) {
		$survey = gf_survey();
		if ( is_object( $survey ) && method_exists( $survey, 'get_field_score' ) ) {
			$score = $survey->get_field_score( $field, $vote );
			if ( is_numeric( $score ) ) {
				return trim( (string) $score );
			}
		}
	}

	if ( preg_match( '/(\d+(?:\.\d+)?)\s*$/', $raw, $m ) ) {
		return $m[1];
	}
	return ( false !== strpos( $raw, 'glikert' ) ) ? '' : $raw;
}

function cffac_business_type_override( string $company_name, string $fallback ): string {
	$key  = rtrim( strtolower( trim( $company_name ) ), '.' );
	$map  = array(
		'the cottage quill co' => 'Best Alternative Service',
	);
	return $map[ $key ] ?? $fallback;
}

function cffac_score_comment_rows( array $entries ): array {
	$by_id   = array();
	$by_name = array();
	foreach ( $entries as $entry ) {
		$by_id[ trim( (string) ( $entry['id'] ?? '' ) ) ] = $entry;
		$by_name[ strtolower( cffac_company_name( $entry ) ) ] = $entry;
	}

	$biz_field    = class_exists( 'GFAPI' ) ? @GFAPI::get_field( 5, 3 ) : null;
	$score_fields = array();
	foreach ( array( '15', '17', '18', '20', '21' ) as $score_fid ) {
		$score_fields[ $score_fid ] = class_exists( 'GFAPI' ) ? @GFAPI::get_field( 5, (int) $score_fid ) : null;
	}

	$votes = array();
	if ( class_exists( 'GFAPI' ) ) {
		$offset = 0;
		while ( true ) {
			$page = @GFAPI::get_entries( 5, array( 'status' => 'active' ), null, array( 'offset' => $offset, 'page_size' => 200 ) );
			if ( ! is_array( $page ) || empty( $page ) ) {
				break;
			}
			foreach ( $page as $vote ) {
				if ( is_array( $vote ) && 'trash' !== strtolower( (string) ( $vote['status'] ?? '' ) ) ) {
					$votes[] = $vote;
				}
			}
			if ( count( $page ) < 200 ) {
				break;
			}
			$offset += 200;
		}
	}

	usort(
		$votes,
		static function ( $a, $b ) use ( $by_id, $by_name ) {
			$biz_a = $by_id[ cffac_norm_biz_id( trim( (string) ( $a['3'] ?? '' ) ) ) ] ?? array();
			$biz_b = $by_id[ cffac_norm_biz_id( trim( (string) ( $b['3'] ?? '' ) ) ) ] ?? array();
			if ( empty( $biz_a ) && isset( $by_name[ strtolower( trim( (string) ( $a['3'] ?? '' ) ) ) ] ) ) {
				$biz_a = $by_name[ strtolower( trim( (string) ( $a['3'] ?? '' ) ) ) ];
			}
			if ( empty( $biz_b ) && isset( $by_name[ strtolower( trim( (string) ( $b['3'] ?? '' ) ) ) ] ) ) {
				$biz_b = $by_name[ strtolower( trim( (string) ( $b['3'] ?? '' ) ) ) ];
			}
			$type_a = cffac_business_type_override( cffac_company_name( $biz_a ), cffcr_clean( $a['13'] ?? '' ) );
			$type_b = cffac_business_type_override( cffac_company_name( $biz_b ), cffcr_clean( $b['13'] ?? '' ) );
			$cmp    = strcasecmp( $type_a, $type_b );
			if ( 0 !== $cmp ) {
				return $cmp;
			}
			$cmp = strcasecmp( cffac_company_name( $biz_a ), cffac_company_name( $biz_b ) );
			if ( 0 !== $cmp ) {
				return $cmp;
			}
			return strcmp( (string) ( $a['date_created'] ?? '' ), (string) ( $b['date_created'] ?? '' ) );
		}
	);

	$rows = array();
	foreach ( $votes as $vote ) {
		$biz_id   = trim( (string) ( $vote['3'] ?? '' ) );
		$lookup_id = cffac_norm_biz_id( $biz_id );
		$business = $by_id[ $lookup_id ] ?? array();

		$choice_label = '';
		if ( empty( $business ) && is_object( $biz_field ) && method_exists( $biz_field, 'get_value_export' ) ) {
			$export       = $biz_field->get_value_export( $vote, '3', true );
			$choice_label = is_scalar( $export ) ? cffcr_clean( $export ) : '';
		}
		if ( empty( $business ) && '' !== $choice_label && isset( $by_name[ strtolower( $choice_label ) ] ) ) {
			$business = $by_name[ strtolower( $choice_label ) ];
		}
		if ( empty( $business ) && '' !== $biz_id && isset( $by_name[ strtolower( $biz_id ) ] ) ) {
			$business      = $by_name[ strtolower( $biz_id ) ];
			$choice_label  = $biz_id;
		}
		if ( empty( $business ) && is_numeric( $biz_id ) && class_exists( 'GFAPI' ) ) {
			$fetched = @GFAPI::get_entry( (int) $biz_id );
			if ( is_array( $fetched ) ) {
				$business = $fetched;
			}
		}
		$company_name = '';
		if ( ! empty( $business ) ) {
			$company_name = cffac_company_name( $business );
		} elseif ( '' !== $choice_label ) {
			$company_name = $choice_label;
		} elseif ( '' !== $biz_id && ! is_numeric( $biz_id ) ) {
			$company_name = $biz_id;
		}

		$scores = array();
		$total  = 0.0;
		$count  = 0;
		foreach ( array( '15', '17', '18', '20', '21' ) as $fid ) {
			$rating   = cffac_vote_score( $vote, $fid, $score_fields[ $fid ] ?? null );
			$weighted = cffac_vote_weighted_score( $vote, $fid, $score_fields[ $fid ] ?? null );
			if ( is_numeric( $rating ) && null !== $weighted ) {
				$scores[] = $rating . ' (' . cffac_score_num_fmt( $weighted ) . '/' . cffac_score_num_fmt( cffac_score_max( $score_fields[ $fid ] ?? null, $fid ) ) . ')';
			} else {
				$scores[] = $rating;
			}
			if ( is_numeric( $rating ) ) {
				$total += (float) $rating;
				$count++;
			}
		}

		$rows[] = array(
			cffac_business_type_override( $company_name, cffcr_clean( $vote['13'] ?? '' ) ),
			strtoupper( $company_name ),
			cffcr_clean( $vote['5'] ?? '' ),
			cffcr_clean( $vote['11'] ?? '' ),
			cffcr_clean( $vote['6'] ?? '' ),
			cffcr_clean( $vote['23'] ?? '' ),
			cffac_vote_stamp( $vote ),
			$scores[0],
			$scores[1],
			$scores[2],
			$scores[3],
			$scores[4],
			is_numeric( $vote['gsurvey_score'] ?? '' ) ? number_format( (float) $vote['gsurvey_score'], 3 ) : ( $count > 0 ? number_format( $total, 3 ) : '' ),
			cffcr_clean( $vote['14'] ?? '' ),
		);
	}

	return $rows;
}

/**
 * ZIP with one workbook per business name at the zip root, each containing
 * all of that business's individual Form 5 score/comment entries together.
 */
function cffac_write_scores_by_business_zip( array $entries, string $path, bool $include_scores = true ): void {
	if ( ! class_exists( 'ZipArchive' ) ) {
		throw new Exception( 'ZipArchive is not available on this server.' );
	}

	$widths = array(
		'Business Type'       => 26,
		'Business to Vote For' => 42,
		'First Name'          => 20,
		'Last Name'           => 20,
		'Your Email'          => 30,
		'Submitted'           => 18,
		'Value for Money'     => 16,
		'Quality of Work'     => 16,
		'Communication'       => 16,
		'Friendliness'        => 16,
		'Reliability'         => 16,
		'Survey Total Score'  => 16,
		'Additional Comments' => 60,
		'Wedding Date'        => 16,
	);
	$columns = array();
	foreach ( cffac_scores_columns() as $header ) {
		$columns[] = array(
			'header' => $header,
			'width'  => $widths[ $header ] ?? 20,
		);
	}

	if ( ! $include_scores ) {
		$score_headers = array( 'Value for Money', 'Quality of Work', 'Communication', 'Friendliness', 'Reliability', 'Survey Total Score' );
		$columns       = array_values(
			array_filter(
				$columns,
				static function ( $column ) use ( $score_headers ) {
					return ! in_array( $column['header'] ?? '', $score_headers, true );
				}
			)
		);
	}

	$groups = array();
	foreach ( cffac_score_comment_rows( $entries ) as $row ) {
		$company = trim( (string) ( $row[1] ?? '' ) );
		$key     = strtolower( '' !== $company ? $company : 'Unknown business' );
		if ( ! isset( $groups[ $key ] ) ) {
			$groups[ $key ] = array(
				'company' => $company,
				'rows'    => array(),
			);
		}
		$groups[ $key ]['rows'][] = $row;
	}

	$tmp_dir = cffac_base_dir() . '/tmp-scores-by-business';
	wp_mkdir_p( $tmp_dir );

	$zip = new ZipArchive();
	if ( true !== $zip->open( $path, ZipArchive::CREATE | ZipArchive::OVERWRITE ) ) {
		throw new Exception( 'Could not create the scores-by-business zip file.' );
	}

	$used_names = array();
	$group_no   = 0;
	$tmp_paths  = array();

	try {
		foreach ( $groups as $group ) {
			$group_no++;
			$cells = array();
			foreach ( $group['rows'] as $score_row ) {
				$row_cells = array();
				foreach ( $score_row as $i => $cell ) {
					if ( ! $include_scores && $i >= 7 && $i <= 12 ) {
						continue;
					}
					$row_cells[] = cffcr_cell( $cell, $i >= 7 && $i <= 12, 12 === $i ? 12 : 0 );
				}
				$cells[] = $row_cells;
			}

			$tmp_path = $tmp_dir . '/biz-' . $group_no . '.xlsx';
			cffcr_write_xlsx(
				$tmp_path,
				array(
					array(
						'name'    => $include_scores ? 'Scores & Comments' : 'Comments',
						'columns' => $columns,
						'rows'    => $cells,
						'filter'  => true,
					),
				)
			);

			$filename  = sanitize_file_name( '' !== $group['company'] ? $group['company'] : 'Unknown business' );
			$entry_name = $filename . '.xlsx';
			$suffix     = 2;
			while ( isset( $used_names[ $entry_name ] ) ) {
				$entry_name = $filename . '-' . $suffix . '.xlsx';
				$suffix++;
			}
			$used_names[ $entry_name ] = true;
			$zip->addFile( $tmp_path, $entry_name );
			$tmp_paths[] = $tmp_path;
		}
	} finally {
		$zip->close();
		foreach ( $tmp_paths as $tmp_file ) {
			@unlink( $tmp_file );
		}
		@rmdir( $tmp_dir );
	}
}

function cffac_files(): array {
	$dir            = cffac_base_dir();
	$feedback_year  = cffac_archive_year( function_exists( 'current_time' ) ? current_time( 'Y' ) : date( 'Y' ) );
	return array(
		'csv'    => array( 'path' => $dir . '/awards-contender-entries.csv', 'label' => 'Award Contender entries (CSV)', 'mime' => 'text/csv; charset=utf-8', 'ext' => 'csv' ),
		'xlsx'   => array( 'path' => $dir . '/awards-contender-entries.xlsx', 'label' => 'Award Contender entries (Excel)', 'mime' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'ext' => 'xlsx' ),
		'report' => array( 'path' => $dir . '/awards-contender-report.html', 'label' => 'Award Contender report (HTML)', 'mime' => 'text/html; charset=utf-8', 'ext' => 'html' ),
		'scores-xlsx' => array( 'path' => $dir . '/combined-finalist-score-and-feedback.xlsx', 'label' => 'Combined Finalist Score and Feedback (Excel)', 'mime' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'ext' => 'xlsx' ),
		'scores-zip' => array( 'path' => $dir . '/finalist-feedback-and-scores-for-' . $feedback_year . '.zip', 'label' => 'Individual Finalist Feedback & Scores for ' . $feedback_year . ' (ZIP)', 'mime' => 'application/zip', 'ext' => 'zip' ),
		'feedback-zip' => array( 'path' => $dir . '/finalist-feedback-for-' . $feedback_year . '.zip', 'label' => 'Individual Finalist Feedback for ' . $feedback_year . ' (ZIP)', 'mime' => 'application/zip', 'ext' => 'zip' ),
	);
}
function cffac_archive_year( $year = '' ): string {
	$year = preg_replace( '/[^0-9]/', '', (string) $year );
	return ( 4 === strlen( $year ) ) ? $year : '2026';
}

function cffac_archive_dir(): string {
	$dir = cffac_base_dir() . '/archive-award-contenders';
	if ( ! is_dir( $dir ) ) {
		wp_mkdir_p( $dir );
	}
	if ( is_dir( $dir ) && ! file_exists( $dir . '/index.php' ) ) {
		@file_put_contents( $dir . '/index.php', "<?php\n// Silence is golden.\n" );
	}
	return $dir;
}

/**
 * Frozen YYYY- copies of the contender files. Existing snapshots are never
 * overwritten, so archived files stay fixed at first capture.
 *
 * @return array<string, array{path:string,label:string,mime:string,ext:string}>
 */
function cffac_archive_files( string $year = '2026' ): array {
	$out  = array();
	$year = cffac_archive_year( $year );
	$dir  = cffac_archive_dir();
	foreach ( cffac_files() as $key => $file ) {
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
function cffac_archive_years(): array {
	$dir   = cffac_archive_dir();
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

function cffac_next_archive_year(): string {
	$years = cffac_archive_years();
	if ( empty( $years ) ) {
		return cffac_archive_year( function_exists( 'current_time' ) ? current_time( 'Y' ) : date( 'Y' ) );
	}
	return cffac_archive_year( (string) ( max( array_map( 'intval', $years ) ) + 1 ) );
}

/**
 * @return array{path:string,label:string,mime:string,ext:string}|null
 */
function cffac_resolve_file_key( string $key ): ?array {
	$files = cffac_files();
	if ( isset( $files[ $key ] ) ) {
		return $files[ $key ];
	}
	if ( preg_match( '/^(\d{4})-(.+)$/', $key, $m ) ) {
		$base_key = $m[2];
		if ( isset( $files[ $base_key ] ) ) {
			$year = cffac_archive_year( $m[1] );
			return array(
				'path'  => cffac_archive_dir() . '/' . $year . '-' . basename( $files[ $base_key ]['path'] ),
				'label' => $files[ $base_key ]['label'],
				'mime'  => $files[ $base_key ]['mime'],
				'ext'   => $files[ $base_key ]['ext'],
			);
		}
	}
	return null;
}

function cffac_create_archive_snapshot( string $year = '2026', bool $force = false ): int {
	$created = 0;
	$year    = cffac_archive_year( $year );
	$dir     = cffac_archive_dir();
	$targets = array();
	foreach ( cffac_files() as $file ) {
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

function cffac_stream( string $key, bool $inline = false ): void {
	$file = cffac_resolve_file_key( $key );
	if ( null === $file ) { wp_die( 'Unknown file.' ); }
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

/**
 * Category/company pairs shown in red (dark-red fill) in the supplied
 * “Awards Order & Winners.xlsx” attachment, in attachment order.
 *
 * @return array<int,array{0:string,1:string}>
 */
function cffac_red_list(): array {
	return array(
		array( 'BEST SUPPLIER CHOICE AWARD (WEDDING CAKES)', 'NELLY\'S SWEET TREATS' ),
		array( 'BEST SUPPORTED WEDDING BUSINESS (BRIDALWEAR)', 'CELEBRATING CURVES BRIDAL' ),
		array( 'Best Alternative Service', 'EMMARIE & ROSE ILLUSTRATIONS' ),
		array( 'Best Alternative Wedding Venue', 'BERT\'S BARROW' ),
		array( 'Best Bridal Attire and Accessories', 'JOYS BELLA BRIDESMAIDS' ),
		array( 'Best Bridal Hair', 'NIKKI WINTERBURN HAIRDRESSING' ),
		array( 'Best Bridalwear', 'BELLES & BOWS BRIDAL LTD' ),
		array( 'Best Catering', 'EVENT PIZZAS' ),
		array( 'Best Content Creator', 'THROUGH LOVES LENSE' ),
		array( 'Best Coordinator / Wedding Planner / Host', 'LEE CONNOR (THE ENGINE SHED)' ),
		array( 'Best Garden Games', 'YORKSHIRE GAMES HIRE' ),
		array( 'Best Menswear', 'TOP MARK SUITS' ),
		array( 'Best Music Act', 'HANNAH JAYNE VIOLINIST' ),
		array( 'Best New Wedding Business', 'BELLE VIE BRIDAL' ),
		array( 'Best Photobooth/Magic Mirror Services', 'THE MOBILE PORTRAIT BOOTH' ),
		array( 'Best Travel Agent', 'COSTELLO TRAVEL' ),
		array( 'Best Wedding Cake Maker', 'HANNAH\'S KITCHEN' ),
		array( 'Best Wedding Florist', 'JANE\'S FLOWERS' ),
		array( 'Best Wedding Magician', 'NEIL SMITH MAGIC' ),
		array( 'Best Wedding Makeup', 'PRETTY UNIQUE BY ABBIE LIDDAN' ),
		array( 'Best Wedding Photographer', 'TIM STEWART PHOTOGRAPHY' ),
		array( 'Best Wedding Rings', 'CRAVEN JEWELLERS' ),
		array( 'Best Wedding Transport', 'VIENNA\'S WEDDING CARS' ),
		array( 'Best Wedding Venue - Hotels, Castles, Halls', 'DOUBLETREE BY HILTON HARROGATE MAJESTIC HOTEL & SPA' ),
		array( 'Best Wedding Venue Stylist', 'SILK & BLOSSOM LTD' ),
		array( 'Best Wedding Videographer', 'LIAMJOSEPH PHOTOGRAPHY & FILM' ),
	);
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
	$add( '  <button type="button" id="tab-red" aria-pressed="false" aria-controls="view-red">Adjusted 2026 Winners</button>' );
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

	// Alphabetical view: grouped by category (like By Category), A-Z by business name within each.
	$az_grouped = array();
	foreach ( $entries as $entry ) {
		$cat = cffac_category( $entry );
		if ( ! isset( $az_grouped[ $cat ] ) ) {
			$az_grouped[ $cat ] = array();
		}
		$az_grouped[ $cat ][] = $entry;
	}
	ksort( $az_grouped );
	foreach ( $az_grouped as $cat => $items ) {
		usort( $az_grouped[ $cat ], static function ( $a, $b ) {
			$cmp = strcasecmp( cffac_company_name( $a ), cffac_company_name( $b ) );
			if ( 0 !== $cmp ) {
				return $cmp;
			}
			$cmp = strcasecmp( cffac_first_name( $a ), cffac_first_name( $b ) );
			if ( 0 !== $cmp ) {
				return $cmp;
			}
			return strcasecmp( cffac_last_name( $a ), cffac_last_name( $b ) );
		} );
	}
	$add( '<div class="view" id="view-az" hidden>' );
	foreach ( $az_grouped as $cat => $items ) {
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

	$add( '<div class="view" id="view-red" hidden>' );
	$add( '  <table>' );
	$add( '    <thead><tr><th>Award Order</th><th>Category</th><th>Company</th></tr></thead>' );
	$add( '    <tbody>' );
	foreach ( cffac_red_list() as $order => $red ) {
		$add( '      <tr style="background:#991B1B;color:#fff;font-weight:700;"><td>' . (int) ( $order + 1 ) . '</td><td>' . $e( strtoupper( $red[0] ) ) . '</td><td>' . $e( $red[1] ) . '</td></tr>' );
	}
	$add( '    </tbody>' );
	$add( '  </table>' );
	$add( '</div>' );

	$add( '<script>' );
	$add( '  function showView(id){document.getElementById("view-all").hidden=id!=="all";document.getElementById("view-cat").hidden=id!=="cat";document.getElementById("view-votes").hidden=id!=="votes";document.getElementById("view-az").hidden=id!=="az";document.getElementById("view-red").hidden=id!=="red";document.getElementById("tab-all").setAttribute("aria-pressed",id==="all");document.getElementById("tab-cat").setAttribute("aria-pressed",id==="cat");document.getElementById("tab-votes").setAttribute("aria-pressed",id==="votes");document.getElementById("tab-az").setAttribute("aria-pressed",id==="az");document.getElementById("tab-red").setAttribute("aria-pressed",id==="red");}' );
	$add( '  document.getElementById("tab-all").addEventListener("click",function(){showView("all");});' );
	$add( '  document.getElementById("tab-cat").addEventListener("click",function(){showView("cat");});' );
	$add( '  document.getElementById("tab-votes").addEventListener("click",function(){showView("votes");});' );
	$add( '  document.getElementById("tab-az").addEventListener("click",function(){showView("az");});' );
	$add( '  document.getElementById("tab-red").addEventListener("click",function(){showView("red");});' );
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
function cffac_generate( string $archive_year = '2026', bool $force_archive = false ) {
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
			array( 'name' => 'Alphabetical', 'columns' => $cols, 'rows' => $azCells, 'filter' => true ),
			array( 'name' => 'Awards A-Z', 'columns' => $cols, 'rows' => $azCells, 'filter' => true ),
			array( 'name' => 'Winners', 'columns' => $winnerCols, 'rows' => $winnerCells, 'filter' => true ),
			array(
				'name'    => 'Adjusted 2026 Winners',
				'columns' => array(
					array( 'header' => 'Award Order', 'width' => 14 ),
					array( 'header' => 'Category', 'width' => 42 ),
					array( 'header' => 'Company', 'width' => 42 ),
				),
				'rows'    => array_map(
					static function ( $red ) {
						static $order = 1;
						$cells = array(
							cffcr_cell( $order, true, 0 ),
							cffcr_cell( strtoupper( $red[0] ), false, 0 ),
							cffcr_cell( $red[1], false, 0 ),
						);
						$order++;
						return $cells;
					},
					cffac_red_list()
				),
				'filter'  => false,
			),
		) );
	} catch ( Exception $e ) {
		return new WP_Error( 'cffac_xlsx_failed', $e->getMessage() );
	}

	try {
		$score_columns = array(
			array( 'header' => 'Business Type', 'width' => 26 ),
			array( 'header' => 'Business to Vote For', 'width' => 42 ),
			array( 'header' => 'First Name', 'width' => 20 ),
			array( 'header' => 'Last Name', 'width' => 20 ),
			array( 'header' => 'Your Email', 'width' => 30 ),
			array( 'header' => 'Wedding Date', 'width' => 16 ),
			array( 'header' => 'Submitted', 'width' => 18 ),
			array( 'header' => 'Value for Money', 'width' => 16 ),
			array( 'header' => 'Quality of Work', 'width' => 16 ),
			array( 'header' => 'Communication', 'width' => 16 ),
			array( 'header' => 'Friendliness', 'width' => 16 ),
			array( 'header' => 'Reliability', 'width' => 16 ),
			array( 'header' => 'Survey Total Score', 'width' => 16 ),
			array( 'header' => 'Additional Comments', 'width' => 60 ),
		);
		$score_cells = array();
		foreach ( cffac_score_comment_rows( $entries ) as $score_row ) {
			$cells = array();
			foreach ( $score_row as $i => $cell ) {
				$cells[] = cffcr_cell( $cell, $i >= 7 && $i <= 12, 12 === $i ? 12 : 0 );
			}
			$score_cells[] = $cells;
		}
		cffcr_write_xlsx(
			$files['scores-xlsx']['path'],
			array(
				array(
					'name'    => 'Scores & Comments',
					'columns' => $score_columns,
					'rows'    => $score_cells,
					'filter'  => true,
				),
			)
		);
	} catch ( Exception $e ) {
		$warnings[] = 'Scores & comments workbook not written: ' . $e->getMessage();
	}

	try {
		cffac_write_scores_by_business_zip( $entries, $files['scores-zip']['path'] );
	} catch ( Exception $e ) {
		$warnings[] = 'Scores by business zip not written: ' . $e->getMessage();
	}

	try {
		cffac_write_scores_by_business_zip( $entries, $files['feedback-zip']['path'], false );
	} catch ( Exception $e ) {
		$warnings[] = 'Feedback by business zip not written: ' . $e->getMessage();
	}

	try {
		cffcr_write_file( $files['report']['path'], cffac_html( $entries ) );
	} catch ( Exception $e ) {
		return new WP_Error( 'cffac_html_failed', $e->getMessage() );
	}
	cffac_create_archive_snapshot( cffac_archive_year( $archive_year ), $force_archive );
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
			'/file/(?P<key>[a-z0-9-]+)',
			array(
				'methods'             => 'GET',
				'permission_callback' => static fn() => current_user_can( 'manage_options' ),
				'callback'            => static function ( WP_REST_Request $request ) {
					$key  = $request->get_param( 'key' );
					$file = cffac_resolve_file_key( (string) $key );
					if ( null === $file || ! is_readable( $file['path'] ) ) {
						return new WP_Error( 'cffac_missing', 'File not generated yet.', array( 'status' => 404 ) );
					}
					cffcr_send_file( $file, false );
				},
			)
		);
	}
);

/* -------------------------------------------------------------------------
 * Admin
 * ---------------------------------------------------------------------- */
function cffac_render_page(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( 'You do not have permission to view this page.' );
	}
	$last   = get_option( CFFAC_OPT_LAST, array() );
	$files  = cffac_files();
	$notice = get_transient( 'cffac_notice_' . get_current_user_id() );
	if ( $notice ) {
		delete_transient( 'cffac_notice_' . get_current_user_id() );
	}
	?>
	<div class="wrap">
		<h1>Award Contenders Report</h1>

		<?php if ( is_array( $notice ) ) : ?>
			<div class="notice notice-<?php echo esc_attr( $notice['type'] ); ?> is-dismissible">
				<p><?php echo esc_html( $notice['message'] ); ?></p>
			</div>
		<?php endif; ?>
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

		<h2>Archive</h2>
		<div style="background:#fff;border:1px solid #dcdcde;border-radius:8px;padding:14px 16px;margin:14px 0 26px;">
			<?php $archive_years = cffac_archive_years(); ?>
			<?php $next_archive_year = cffac_next_archive_year(); ?>

			<?php if ( empty( $archive_years ) ) : ?>
				<p style="margin-bottom:12px;color:#646970;">No archived reports yet. Use the button below to create the <?php echo esc_html( $next_archive_year ); ?> archive.</p>
			<?php else : ?>
				<?php $archive_first = true; ?>
				<?php foreach ( $archive_years as $archive_year ) : ?>
					<?php $archive_files = cffac_archive_files( $archive_year ); ?>
					<h3 style="margin:<?php echo $archive_first ? '0' : '18px'; ?> 0 6px;font-size:13px;"><?php echo esc_html( $archive_year ); ?> Archive Information</h3>
					<?php $archive_first = false; ?>
					<p style="color:#646970;">Frozen copies of the files above, saved in the archive folder. They are not updated by future refreshes.</p>
					<p style="margin:0 0 12px;color:#646970;">Archive folder on this server: <code><?php echo esc_html( cffac_archive_dir() ); ?></code></p>
					<table class="widefat striped">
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
								<td><?php echo $archive_exists ? esc_html( $archive_when ) : '<span style="color:#646970;">not archived yet</span>'; ?></td>
								<td><?php echo esc_html( $archive_size ); ?></td>
								<td>
									<?php if ( $archive_exists ) : ?>
										<a class="button button-small" href="<?php echo esc_url( add_query_arg( array( 'action' => 'cffac_download', 'file' => $archive_key, '_wpnonce' => wp_create_nonce( 'cffac_download' ) ), admin_url( 'admin-post.php' ) ) ); ?>">Download</a>
										<?php if ( 'html' === $archive_file['ext'] ) : ?>
											<a class="button button-small" href="<?php echo esc_url( add_query_arg( array( 'action' => 'cffac_download', 'file' => $archive_key, 'inline' => '1', '_wpnonce' => wp_create_nonce( 'cffac_download' ) ), admin_url( 'admin-post.php' ) ) ); ?>" target="_blank" rel="noopener">Open in new tab</a>
										<?php endif; ?>
									<?php endif; ?>
								</td>
							</tr>
						<?php endforeach; ?>
						</tbody>
					</table>
					<?php if ( ! in_array( $archive_year, (array) get_option( 'cffac_archive_overridden', array() ), true ) ) : ?>
						<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" onsubmit="return confirm('Replace the frozen <?php echo esc_html( $archive_year ); ?> archive with the current files? This one-time override cannot be repeated for <?php echo esc_html( $archive_year ); ?>.');">
							<input type="hidden" name="action" value="cffac_archive_override">
							<?php wp_nonce_field( 'cffac_archive_override' ); ?>
							<input type="hidden" name="cffac_archive_year" value="<?php echo esc_attr( $archive_year ); ?>">
							<p style="margin:10px 0 0;"><button type="submit" class="button">Replace <?php echo esc_html( $archive_year ); ?> archive with current files (one-time override)</button></p>
						</form>
					<?php endif; ?>
				<?php endforeach; ?>
			<?php endif; ?>

			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="cffac_archive_create">
				<?php wp_nonce_field( 'cffac_archive_create' ); ?>
				<input type="hidden" name="cffac_archive_year" value="<?php echo esc_attr( $next_archive_year ); ?>">
				<div style="display:flex;flex-wrap:wrap;align-items:center;gap:12px;margin:14px 0 0;">
					<button type="submit" class="button button-primary" style="flex:0 0 auto;">Generate New Archive</button>
					<p style="margin:0;flex:1 1 260px;color:#646970;">Press the button to generate a new Archive record for each year when you are ready to save the existing entry.</p>
				</div>
			</form>
		</div>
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
		$file = cffac_resolve_file_key( $key );
		if ( null === $file || ! is_readable( $file['path'] ) ) {
			wp_die( 'File not generated yet.' );
		}
		cffcr_send_file( $file, $inline );
	}
);

add_action(
	'admin_post_cffac_archive_create',
	static function () {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'You do not have permission to do that.' );
		}
		check_admin_referer( 'cffac_archive_create' );

		$year          = isset( $_POST['cffac_archive_year'] ) ? sanitize_text_field( wp_unslash( $_POST['cffac_archive_year'] ) ) : '';
		$year          = cffac_archive_year( $year );
		$exists_before = in_array( $year, cffac_archive_years(), true );
		$result        = cffac_generate( $year );
		$exists_after  = in_array( $year, cffac_archive_years(), true );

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

		set_transient( 'cffac_notice_' . get_current_user_id(), $notice, 120 );

		wp_safe_redirect( admin_url( 'admin.php?page=' . CFFAC_SLUG ) );
		exit;
	}
);

add_action(
	'admin_post_cffac_archive_override',
	static function () {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'You do not have permission to do that.' );
		}
		check_admin_referer( 'cffac_archive_override' );

		$year       = isset( $_POST['cffac_archive_year'] ) ? sanitize_text_field( wp_unslash( $_POST['cffac_archive_year'] ) ) : '';
		$year       = cffac_archive_year( $year );
		$overridden = (array) get_option( 'cffac_archive_overridden', array() );

		if ( in_array( $year, $overridden, true ) ) {
			$notice = array(
				'type'    => 'error',
				'message' => $year . ' archive has already been replaced by the one-time override and cannot be replaced again.',
			);
		} else {
			$result = cffac_generate( $year, true );
			if ( is_wp_error( $result ) ) {
				$notice = array(
					'type'    => 'error',
					'message' => $year . ' archive not replaced: ' . $result->get_error_message(),
				);
			} else {
				$overridden[] = $year;
				update_option( 'cffac_archive_overridden', $overridden, false );
				$notice = array(
					'type'    => 'success',
					'message' => $year . ' archive replaced with the current files (one-time override used). Those files will not be updated by future refreshes.',
				);
			}
		}

		set_transient( 'cffac_notice_' . get_current_user_id(), $notice, 120 );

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
