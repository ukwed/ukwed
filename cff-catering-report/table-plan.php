<?php
defined( 'ABSPATH' ) || exit;

function cffcr_table_plan_tables( array $entries ): array {
	$flat = array();
	foreach ( $entries as $entry ) {
		$type = cffcr_business_type( $entry['company'] ?? '' );
		foreach ( (array) ( $entry['guests'] ?? array() ) as $g ) {
			$company = (string) ( $entry['company'] ?? '' );
			$gtype = (string) ( $g['type'] ?? $type );
			$ggroup = (string) ( $g['group'] ?? '' );
			$display_company = (string) ( $g['company'] ?? $company );
			$guest_alias = cffcr_company_alias( (string) ( $g['name'] ?? '' ) );
			if ( $guest_alias !== (string) ( $g['name'] ?? '' ) ) {
				$display_company = $guest_alias;
			}
			$guest_name = (string) ( $g['name'] ?? '' );
			/* Skip Beth Fox - manually placed on ukwe table (Table 6). */
			if ( 'Beth Fox' === $guest_name ) { continue; }
			/* Name alias: Peter Rollings Photography unnamed guests. */
			if ( false !== stripos( $company, 'rollings' ) ) {
				if ( 'Unnamed guest 1' === $guest_name || 'Unnamed Guest 1' === $guest_name ) { $guest_name = 'Lucy Hazlewood'; }
				elseif ( 'Unnamed guest 2' === $guest_name || 'Unnamed Guest 2' === $guest_name ) { $guest_name = 'Thomas Hazlewood'; }
			}
			/* Relabel company name: Peter Rollings -> Peter Rollings Photography. */
			if ( false !== stripos( $display_company, 'peter rollings' ) && false === stripos( $display_company, 'photography' ) ) {
				$display_company = 'Peter Rollings Photography';
			}
			if ( false !== stripos( $company, 'rollings' ) ) {
				$display_company = 'Peter Rollings Photography';
			}
			/* Lucy and Thomas submitted their own orders under Love Lucy. */
			if ( 'Lucy Hazlewood' === $guest_name || 'Thomas Hazlewood' === $guest_name ) {
				$display_company = 'Love Lucy';
			}
			/* Relabel Kulture Projects company (except Kris Wright and Jordana Armstead). */
			if ( false !== stripos( $display_company, 'Kulture Projects' ) || false !== stripos( $company, 'kulture' ) ) {
				if ( 0 !== strcasecmp( trim( $guest_name ), 'Kris Wright' ) && 0 !== strcasecmp( trim( $guest_name ), 'Jordana Armstead' ) ) {
					$display_company = 'Kulture Projects / SLP College';
				}
			}
			$flat[] = array(
				'name' => $guest_name,
				'company' => $display_company,
				'group_company' => (string) ( $entry['company'] ?? $company ),
				'type' => $gtype,
				'group' => $ggroup,
			);
		}
	}

	// Count guests per company.
	$company_counts = array();
	foreach ( $flat as $g ) {
		$c = (string) ( $g['group_company'] ?? $g['company'] );
		if ( ! isset( $company_counts[ $c ] ) ) {
			$company_counts[ $c ] = 0;
		}
		$company_counts[ $c ]++;
	}

	// Sort flat by company name.
	usort( $flat, static function ( $a, $b ) {
		$cmp = strcasecmp( (string) ( $a['group_company'] ?? $a['company'] ), (string) ( $b['group_company'] ?? $b['company'] ) );
		if ( 0 !== $cmp ) return $cmp;
		return strcasecmp( (string) $a['name'], (string) $b['name'] );
	} );

	/* Ensure Joanne Openshaw immediately follows Greg Openshaw (Blooms & Posies). */
	$greg_idx = null;
	$joanne_idx = null;
	foreach ( $flat as $idx => $g ) {
		if ( 0 === strcasecmp( trim( (string) ( $g['name'] ?? '' ) ), 'Greg Openshaw' ) ) { $greg_idx = $idx; }
		if ( 0 === strcasecmp( trim( (string) ( $g['name'] ?? '' ) ), 'Joanne Openshaw' ) ) { $joanne_idx = $idx; }
	}
	if ( null !== $greg_idx && null !== $joanne_idx && $joanne_idx !== $greg_idx + 1 ) {
		$joanne = $flat[ $joanne_idx ];
		array_splice( $flat, $joanne_idx, 1 );
		/* Recompute greg_idx after removal. */
		$greg_idx = null;
		foreach ( $flat as $idx => $g ) {
			if ( 0 === strcasecmp( trim( (string) ( $g['name'] ?? '' ) ), 'Greg Openshaw' ) ) { $greg_idx = $idx; break; }
		}
		if ( null !== $greg_idx ) {
			array_splice( $flat, $greg_idx + 1, 0, array( $joanne ) );
		}
	}

	// Helper: determine special key for a company.
	$special_key = function( $company ) {
		$cn = strtolower( (string) $company );
		if ( false !== stripos( $cn, 'uk wedding event' ) ) return 'ukwe';
		if ( false !== stripos( $cn, 'suit one suit all' ) || false !== stripos( $cn, 'tim lichfield' ) || false !== stripos( $cn, 'neil smith' ) ) return 'suit';
		if ( false !== stripos( $cn, 'craven' ) ) return 'craven';
		if ( false !== stripos( $cn, 'top mark' ) ) return 'craven';
		if ( false !== stripos( $cn, 'milner' ) ) return 'milneryork';
		if ( false !== stripos( $cn, 'bert' ) || false !== stripos( $cn, 'barrow' ) ) return 'blueberry';
		if ( false !== stripos( $cn, 'kulture' ) ) return 'kulture';
		if ( false !== stripos( $cn, 'slp' ) ) return 'kulture';
		if ( false !== stripos( $cn, 'engine shed' ) || false !== stripos( $cn, 'rollings' ) || false !== stripos( $cn, 'peter rollings' ) ) return 'nikki20';
		if ( false !== stripos( $cn, 'costello' ) ) return 'costello_end';
		if ( false !== stripos( $cn, 'chiffon rose' ) || false !== stripos( $cn, 'just for your occasion' ) || false !== stripos( $cn, 'baking fairy' ) || false !== stripos( $cn, 'jellybean' ) || false !== stripos( $cn, 'photobooth' ) ) return 'table10';
		if ( false !== stripos( $cn, 'hairbymolly' ) || false !== stripos( $cn, 'hannah jayne' ) || false !== stripos( $cn, 'healds hall' ) || false !== stripos( $cn, 'club voyages' ) || ( false !== stripos( $cn, 'hannah' ) && false !== stripos( $cn, 'kitchen' ) ) ) return 'table11group';
		if ( false !== stripos( $cn, 'lavinart' ) || ( false !== stripos( $cn, 'jane' ) && false !== stripos( $cn, 'flower' ) ) || ( false !== stripos( $cn, 'joy' ) && false !== stripos( $cn, 'bella' ) ) || false !== stripos( $cn, 'jordan' ) ) return 'lavgroup';
		if ( false !== stripos( $cn, 'sarah anne bush' ) ) return 'table3';
		if ( false !== stripos( $cn, 'nelly' ) ) return 'table3';
		if ( false !== stripos( $cn, 'hitched and pitched' ) ) return 'hitched';
		if ( false !== stripos( $cn, 'pip' ) && false !== stripos( $cn, 'bell' ) ) return 'table1';
		if ( false !== stripos( $cn, 'nicole wilcox' ) ) return 'pipbell';
		if ( false !== stripos( $cn, 'prestige flowers' ) ) return 'hitched';
		if ( false !== stripos( $cn, 'sparkarama' ) ) return 'hitched';
		if ( false !== stripos( $cn, 'liamjoseph' ) || false !== stripos( $cn, 'liam joseph' ) ) return 'hitched';
		if ( false !== stripos( $cn, 'celebrating curves' ) ) return 'table3';
		if ( false !== stripos( $cn, 'charles tyrwhitt' ) ) return 'table3';
		if ( false !== stripos( $cn, 'charlotte elizabeth' ) ) return 'table3';
		if ( false !== stripos( $cn, 'blooming forever' ) ) return 'hitched';
		if ( false !== stripos( $cn, 'through loves lense' ) || false !== stripos( $cn, 'amy' ) && false !== stripos( $cn, 'scissor' ) ) return 'table1';
		if ( false !== stripos( $cn, 'belle vie' ) ) return 'pipbell';
		if ( false !== stripos( $cn, 'vienna' ) || false !== stripos( $cn, 'when butter' ) || false !== stripos( $cn, 'whozamy' ) || false !== stripos( $cn, 'yorkshire games' ) || false !== stripos( $cn, 'hair creations' ) ) return 'table18group';
		if ( false !== stripos( $cn, 'blueberry' ) ) return 'blueberry';
		if ( false !== stripos( $cn, 'tigra' ) ) return 'blueberry';
		if ( false !== stripos( $cn, 'nikki winterburn' ) ) return 'nikki20';
		if ( false !== stripos( $cn, 'vows' ) ) return 'nikki20';
		if ( false !== stripos( $cn, 'janet' ) ) return 'janet';
		return null;
	};


	// Separate special and normal guests.
	$special_guests = array( 'ukwe' => array(), 'suit' => array(), 'craven' => array(), 'table10' => array(), 'table3' => array(), 'table1' => array(), 'table2' => array(), 'blooming' => array(), 'hitched' => array(), 'nicole' => array(), 'table5' => array(), 'costello_end' => array(), 'pipbell' => array(), 'janet' => array(), 'kulture' => array(), 'table18group' => array(), 'nikki20' => array(), 'blueberry' => array(), 'table11group' => array(), 'lavgroup' => array(), 'milneryork' => array() );
	$normal_guests = array();
	foreach ( $flat as $g ) {
		$group_company = (string) ( $g['group_company'] ?? $g['company'] );
		// CPW Chauffeurs is seated via the final arrangement (Table 6) only â€” don't double up in normal tables.
		if ( 'cpw chauffeurs' === strtolower( trim( $group_company ) ) ) {
			continue;
		}
		$key = $special_key( $group_company );
		if ( $key !== null ) {
			$special_guests[ $key ][] = $g;
		} else {
			$normal_guests[] = $g;
		}
	}

	/* Move The Candid Chapter guests onto Table 20 (Candid Chapter / Belle Vie / Nicole Wilcox). */
	foreach ( $flat as $g ) {
		if ( false !== stripos( (string) ( $g['group_company'] ?? $g['company'] ), 'candid chapter' ) ) {
			$special_guests['pipbell'][] = $g;
			foreach ( $normal_guests as $ni => $ng ) {
				if ( (string) ( $ng['name'] ?? '' ) === (string) ( $g['name'] ?? '' ) ) {
					unset( $normal_guests[ $ni ] );
				}
			}
			$normal_guests = array_values( $normal_guests );
		}
	}


	/* Kulture Projects: Elissa Fickling (1) + real entries. */
	$real_kulture = $special_guests['kulture'];
	$special_guests['kulture'] = array();
	$special_guests['kulture'][] = array( 'name' => 'Elissa Fickling', 'company' => 'Kulture Projects / SLP College', 'type' => '', 'group' => '' );
	foreach ( $real_kulture as $g ) {
		if ( 0 !== strcasecmp( trim( (string) ( $g['name'] ?? '' ) ), 'Elissa Fickling' ) ) {
			$special_guests['kulture'][] = $g;
		}
	}

	/* Move Milner York to pipbell (Table 19). */
	foreach ( $special_guests['milneryork'] as $g ) {
		$special_guests['pipbell'][] = $g;
	}
	$special_guests['milneryork'] = array();

	/* Nikki Winterburn Hairdressing guests are seated on Table 20 (Nikki Winterburn Hairdressing); remove from normal tables to avoid duplication. */
	foreach ( array( 'Nikki Winterburn', 'Dean Winterburn', 'Flossy Winterburn' ) as $pname ) {
		foreach ( $normal_guests as $ni => $ng ) {
			if ( (string) ( $ng['name'] ?? '' ) === $pname ) { unset( $normal_guests[ $ni ] ); }
		}
		$normal_guests = array_values( $normal_guests );
	}

	/* Vienna's, When Butter, Whozamy, Yorkshire Games, Hair Creations grouped on Table 18. */

	/* Placeholders: Peter Rollings Photography (2) on Table 8. */

	/* Identify "new" guests (not seen in a previous table plan) and remove them from normal tables,
	   so they are only seated on the remaining tables (no duplication). */
	$known = get_option( 'cffcr_tp_known_guests', array() );
	$known = is_array( $known ) ? $known : array();
	$known_lower = array_values( array_unique( array_map( static function ( $n ) { return strtolower( trim( (string) $n ) ); }, $known ) ) );

	$current_names = array();
	foreach ( $flat as $g ) {
		$gn = strtolower( trim( (string) ( $g['name'] ?? '' ) ) );
		if ( '' !== $gn && 'tbc' !== $gn ) { $current_names[] = $gn; }
	}
	$current_names = array_values( array_unique( $current_names ) );

	$new_guests = array();
	if ( ! empty( $known ) ) {
		foreach ( $flat as $g ) {
			$gn = strtolower( trim( (string) ( $g['name'] ?? '' ) ) );
			if ( '' === $gn || 'tbc' === $gn ) { continue; }
			if ( in_array( $gn, array( 'nikki winterburn', 'dean winterburn', 'flossy winterburn' ), true ) ) { continue; }
			$gc = strtolower( trim( (string) ( $g['group_company'] ?? $g['company'] ?? '' ) ) );
			if ( false !== stripos( $gc, 'hair creations' ) ) { continue; }
			if ( false !== stripos( $gc, 'blueberry' ) ) { continue; }
			if ( false !== stripos( $gc, 'tigra' ) ) { continue; }
			if ( false !== stripos( $gc, 'hairbymolly' ) || false !== stripos( $gc, 'hannah jayne' ) || false !== stripos( $gc, 'healds hall' ) || false !== stripos( $gc, 'club voyages' ) ) { continue; }
			if ( false !== stripos( $gc, 'hannah' ) && false !== stripos( $gc, 'kitchen' ) ) { continue; }
			if ( false !== stripos( $gc, 'jellybean' ) || false !== stripos( $gc, 'photobooth' ) ) { continue; }
			if ( false !== stripos( $gc, 'lavinart' ) || ( false !== stripos( $gc, 'jane' ) && false !== stripos( $gc, 'flower' ) ) || ( false !== stripos( $gc, 'joy' ) && false !== stripos( $gc, 'bella' ) ) ) { continue; }
			if ( false !== stripos( $gc, 'jordan' ) ) { continue; }
			if ( false !== stripos( $gc, 'nikki winterburn' ) ) { continue; }
			if ( false !== stripos( $gc, 'rollings' ) || false !== stripos( $gc, 'engine shed' ) ) { continue; }
			if ( false !== stripos( $gc, 'vows' ) ) { continue; }
			if ( false !== stripos( $gc, 'craven' ) ) { continue; }
			if ( false !== stripos( $gc, 'milner' ) ) { continue; }
			if ( false !== stripos( $gc, 'top mark' ) ) { continue; }
			if ( false !== stripos( $gc, 'bert' ) || false !== stripos( $gc, 'barrow' ) ) { continue; }
			if ( false !== stripos( $gc, 'costello' ) ) { continue; }
			if ( false !== stripos( $gc, 'kulture' ) ) { continue; }
			if ( false !== stripos( $gc, 'slp' ) ) { continue; }
			if ( ! in_array( $gn, $known_lower, true ) ) { $new_guests[] = $g; }
		}
	}
	// Dedup new guests by name.
	$seen_new = array();
	$deduped_new = array();
	foreach ( $new_guests as $g ) {
		$gn = strtolower( trim( (string) ( $g['name'] ?? '' ) ) );
		if ( isset( $seen_new[ $gn ] ) ) { continue; }
		$seen_new[ $gn ] = true;
		$deduped_new[] = $g;
	}
	$new_guests = $deduped_new;


	// UK Wedding Event: only first 10 on special table, rest separate.
	$ukwe_rest = array();
	if ( count( $special_guests['ukwe'] ) > 10 ) {
		$ukwe_rest = array_slice( $special_guests['ukwe'], 10 );
		$special_guests['ukwe'] = array_slice( $special_guests['ukwe'], 0, 10 );
	}

	// Move Saloni into the first-10 (Table 6) and Leah into the rest (Table 5); swap positions cleanly.
	$clean_first = array();
	$clean_rest = array();
	foreach ( $special_guests['ukwe'] as $u ) {
		$n = (string) ( $u['name'] ?? '' );
		if ( 'Saloni' === $n ) { $clean_first[] = $u; continue; }
		if ( 'Leah Hampshire' === $n ) { $clean_rest[] = $u; continue; }
		if ( 'Justin O\'Neill' === $n ) { $clean_rest[] = $u; continue; }
		if ( 'Ruby Brading' === $n ) { $clean_first[] = $u; continue; }
		$clean_first[] = $u;
	}
	foreach ( $ukwe_rest as $u ) {
		$n = (string) ( $u['name'] ?? '' );
		if ( 'Leah Hampshire' === $n ) { $clean_rest[] = $u; continue; }
		if ( 'Saloni' === $n ) { $clean_first[] = $u; continue; }
		if ( 'Ruby Brading' === $n ) { $clean_first[] = $u; continue; }
		$clean_rest[] = $u;
	}
	$special_guests['ukwe'] = array(
		array( 'name' => 'Ben Gray', 'company' => 'The UK Wedding Event', 'type' => '', 'group' => '' ),
		array( 'name' => 'Saloni Mohokar', 'company' => 'The UK Wedding Event', 'type' => '', 'group' => '' ),
		array( 'name' => 'Georgie Brading', 'company' => 'The UK Wedding Event', 'type' => '', 'group' => '' ),
		array( 'name' => 'Ruby Brading', 'company' => 'The UK Wedding Event', 'type' => '', 'group' => '' ),
		array( 'name' => 'Rob O\'Neill', 'company' => 'The UK Wedding Event', 'type' => '', 'group' => '' ),
		array( 'name' => 'Emma O\'Neill', 'company' => 'The UK Wedding Event', 'type' => '', 'group' => '' ),
		array( 'name' => 'Janet Wilson', 'company' => 'CPW Chauffeurs / The UK Wedding Event', 'type' => '', 'group' => '' ),
		array( 'name' => 'Colin Wilson', 'company' => 'CPW Chauffeurs', 'type' => '', 'group' => '' ),
		array( 'name' => 'Beth Fox', 'company' => 'Presenter', 'type' => '', 'group' => '' ),
		array( 'name' => 'Justin O\'Neill', 'company' => 'The UK Wedding Event', 'type' => '', 'group' => '' ),
		array( 'name' => 'Abbey Walker', 'company' => 'The UK Wedding Event', 'type' => '', 'group' => '' ),
		array( 'name' => 'CJ Sutcliffe', 'company' => 'The UK Wedding Event', 'type' => '', 'group' => '' ),
	);
	// Table 5 = Paige Weekes, Leah Hampshire, Sean Wadsworth, Connor Lewis, Tieney Daw (UK Wedding Event).
	$special_guests['janet'] = array(
		array( 'name' => 'Paige Weekes', 'company' => 'The UK Wedding Event', 'type' => '', 'group' => '' ),
		array( 'name' => 'Leah Hampshire', 'company' => 'The UK Wedding Event', 'type' => '', 'group' => '' ),
		array( 'name' => 'Sean Wadsworth', 'company' => 'The UK Wedding Event', 'type' => '', 'group' => '' ),
		array( 'name' => 'Connor Lewis', 'company' => 'The UK Wedding Event', 'type' => '', 'group' => '' ),
		array( 'name' => 'Tieney Daw', 'company' => 'The UK Wedding Event', 'type' => '', 'group' => '' ),
	);

	// Build normal tables (max 10, don't split companies).
	$normal_tables = array();
	$current = array();
	$current_companies = array();

	$i = 0;
	$n = count( $normal_guests );
	while ( $i < $n ) {
		$g = $normal_guests[ $i ];
		$gcompany = (string) ( $g['group_company'] ?? $g['company'] );

		$remaining_company = 0;
		$j = $i;
		while ( $j < $n && (string) ( $normal_guests[ $j ]['group_company'] ?? $normal_guests[ $j ]['company'] ) === $gcompany ) {
			$remaining_company++;
			$j++;
		}

		$is_full_table = ( isset( $company_counts[ $gcompany ] ) && $company_counts[ $gcompany ] >= 10 );

		if ( $is_full_table ) {
			$company_guests = array();
			$j = $i;
			while ( $j < $n && (string) ( $normal_guests[ $j ]['group_company'] ?? $normal_guests[ $j ]['company'] ) === $gcompany ) {
				$company_guests[] = $normal_guests[ $j ];
				$j++;
			}
			if ( ! empty( $current ) ) {
				$normal_tables[] = $current;
				$current = array();
				$current_companies = array();
			}
			$normal_tables[] = $company_guests;
			$i = $j;
			continue;
		}

		// Max 10 per table.
		if ( count( $current ) > 0 && count( $current ) + 1 > 10 ) {
			$normal_tables[] = $current;
			$current = array();
			$current_companies = array();
		}

		$current[] = $g;
		if ( ! in_array( $gcompany, $current_companies, true ) ) $current_companies[] = $gcompany;
		$i++;
	}
	if ( ! empty( $current ) ) {
		$normal_tables[] = $current;
	}

	// Build final ordered list.
	// Insert special tables at specific positions.
	$result = array();
	$ni = 0;
	$nn = count( $normal_tables );
	while ( $ni < $nn ) {
		if ( count( $result ) === 0 && ! empty( $special_guests['table1'] ) ) {
			$result[] = $special_guests['table1'];
			$special_guests['table1'] = array();
		}
		if ( count( $result ) === 1 && ! empty( $special_guests['table2'] ) ) {
			$result[] = $special_guests['table2'];
			$special_guests['table2'] = array();
		}
		if ( count( $result ) === 19 && ! empty( $special_guests['table5'] ) ) {
			$result[] = $special_guests['table5'];
			$special_guests['table5'] = array();
		}
		if ( count( $result ) === 1 && ! empty( $special_guests['blooming'] ) ) {
			$result[] = $special_guests['blooming'];
			$special_guests['blooming'] = array();
		}
		if ( count( $result ) === 2 && ! empty( $special_guests['table3'] ) ) {
			$result[] = $special_guests['table3'];
			$special_guests['table3'] = array();
		}
		if ( count( $result ) === 4 && ! empty( $special_guests['janet'] ) ) {
			$result[] = $special_guests['janet'];
			$special_guests['janet'] = array();
		}
		if ( count( $result ) === 5 && ! empty( $special_guests['ukwe'] ) ) {
			$result[] = $special_guests['ukwe'];
			$special_guests['ukwe'] = array();
		}
		if ( count( $result ) === 6 && ! empty( $special_guests['suit'] ) ) {
			$result[] = $special_guests['suit'];
			$special_guests['suit'] = array();
		}
		if ( count( $result ) === 7 && ! empty( $special_guests['craven'] ) ) {
			$result[] = $special_guests['craven'];
			$special_guests['craven'] = array();
		}
		if ( count( $result ) === 9 && ! empty( $special_guests['table10'] ) ) {
			$result[] = $special_guests['table10'];
			$special_guests['table10'] = array();
		}
		if ( count( $result ) === 10 && ! empty( $special_guests['table11group'] ) ) {
			$result[] = $special_guests['table11group'];
			$special_guests['table11group'] = array();
		}
		if ( count( $result ) === 14 && ! empty( $special_guests['kulture'] ) ) {
			$result[] = $special_guests['kulture'];
			$special_guests['kulture'] = array();
		}
		if ( count( $result ) === 11 && ! empty( $special_guests['lavgroup'] ) ) {
			$result[] = $special_guests['lavgroup'];
			$special_guests['lavgroup'] = array();
		}
		if ( count( $result ) === 17 && ! empty( $special_guests['table18group'] ) ) {
			$result[] = $special_guests['table18group'];
			$special_guests['table18group'] = array();
		}
		if ( count( $result ) === 18 && ! empty( $special_guests['pipbell'] ) ) {
			$result[] = $special_guests['pipbell'];
			$special_guests['pipbell'] = array();
		}
		if ( count( $result ) === 19 && ! empty( $special_guests['nikki20'] ) ) {
			$result[] = $special_guests['nikki20'];
			$special_guests['nikki20'] = array();
		}
		if ( count( $result ) === 12 && ! empty( $special_guests['hitched'] ) ) {
			$result[] = $special_guests['hitched'];
			$special_guests['hitched'] = array();
		}
		if ( count( $result ) === 4 && ! empty( $special_guests['nicole'] ) ) {
			$result[] = $special_guests['nicole'];
			$special_guests['nicole'] = array();
		}
		$result[] = $normal_tables[ $ni ];
		$ni++;
	}

	// Ensure tbc_table is defined.
	if ( ! isset( $tbc_table ) ) {
		$tbc_table = array();
		for ( $i = 0; $i < 10; $i++ ) {
			$tbc_table[] = array( 'name' => 'TBC', 'company' => 'TBC', 'type' => '', 'group' => '' );
		}
	}

	// Place all Oulton Hall entries on Table 16 (before other tables can overwrite the slot).
	$tbl16 = array();
	foreach ( $result as $ri => $tbl ) {
		foreach ( $tbl as $tk => $tg ) {
			$tgc = strtolower( (string) ( $tg['company'] ?? '' ) );
			if ( false !== stripos( $tgc, 'oulton' ) ) {
				$tbl16[] = $tg;
				unset( $result[ $ri ][ $tk ] );
			}
		}
		$result[ $ri ] = array_values( $result[ $ri ] );
	}
	if ( ! empty( $tbl16 ) && isset( $result[15] ) ) {
		$result[15] = array_merge( isset( $result[15] ) ? $result[15] : array(), $tbl16 );
	}

	// Place Blueberry Group on Table 22.
	if ( ! empty( $special_guests['blueberry'] ) ) {
		while ( count( $result ) < 22 ) {
			$result[] = $tbc_table;
		}
		$t22 = $special_guests['blueberry'];
		while ( count( $t22 ) < 10 ) {
			$t22[] = array( 'name' => 'TBC', 'company' => 'TBC', 'type' => '', 'group' => '' );
		}
		if ( count( $result ) < 22 ) {
			$result[] = $t22;
		} else {
			$result[21] = $t22;
		}
		$special_guests['blueberry'] = array();
	}

	// Append remaining special tables.
	foreach ( array( 'table1', 'table2', 'table3', 'blooming', 'hitched', 'nicole', 'pipbell', 'ukwe', 'suit', 'craven', 'table10', 'janet', 'table18group', 'nikki20', 'table11group', 'lavgroup' ) as $key ) {
		if ( ! empty( $special_guests[ $key ] ) ) {
			$result[] = $special_guests[ $key ];
		}
	}

	// Add 3 extra TBC-only tables (Tables 22, 23, 24) as base.
	$tbc_table = array();
	for ( $i = 0; $i < 10; $i++ ) {
		$tbc_table[] = array( 'name' => 'TBC', 'company' => 'TBC', 'type' => '', 'group' => '' );
	}

	// Pad with TBC tables to ensure at least 23 total.
	while ( count( $result ) < 23 ) {
		$result[] = $tbc_table;
	}

	// Place Costello Travel on Table 23 in a fixed order (rows 1 - 12).
	$t24_order = array(
		'Sam Costello', 'Tim Costello', 'Immy Pitchforth', 'Cerys Costello',
		'Nicola Lawrence', 'Matthew Lawrence', 'Arran Huskins', 'Nicola Huskins',
		'Adam Huskins', 'Stacey Huskins', 'Brad Huskins', 'Darcy Westwood',
	);
	$t24 = array();
	foreach ( $t24_order as $nw ) {
		$found = null;
		foreach ( $special_guests['costello_end'] as $i => $g ) {
			if ( 0 === strcasecmp( trim( (string) ( $g['name'] ?? '' ) ), $nw ) ) {
				$found = $g;
				unset( $special_guests['costello_end'][ $i ] );
				break;
			}
		}
		if ( null === $found ) {
			$found = array( 'name' => $nw, 'company' => 'Costello Travel', 'type' => '', 'group' => '' );
		}
		$t24[] = $found;
	}
	$result[22] = $t24;
	$special_guests['costello_end'] = array();



	// Place Alex Dodd Photography on Table 12.
	$alex = array();
	foreach ( $result as $ri => $tbl ) {
		foreach ( $tbl as $tk => $tg ) {
			if ( false !== stripos( (string) ( $tg['company'] ?? '' ), 'alex dodd' ) ) {
				$alex[] = $tg;
				unset( $result[ $ri ][ $tk ] );
			}
		}
		$result[ $ri ] = array_values( $result[ $ri ] );
	}
	if ( ! empty( $alex ) && isset( $result[11] ) ) {
		$result[11] = array_values( array_merge( isset( $result[11] ) ? $result[11] : array(), $alex ) );
	}

	// Place Belles and Bows Bridal Ltd, Blooms & Posies and Aisla's Crafty Creations on Table 2.
	$tbl2 = array();
	foreach ( $result as $ri => $tbl ) {
		foreach ( $tbl as $tk => $tg ) {
			$tgc = strtolower( (string) ( $tg['company'] ?? '' ) );
			if ( false !== stripos( $tgc, 'belles' ) || false !== stripos( $tgc, 'blooms' ) || false !== stripos( $tgc, 'aisla' ) ) {
				$tbl2[] = $tg;
				unset( $result[ $ri ][ $tk ] );
			}
		}
		$result[ $ri ] = array_values( $result[ $ri ] );
	}
	if ( ! empty( $tbl2 ) && isset( $result[1] ) ) {
		$result[1] = array_merge( $result[1], $tbl2 );
	}

	// Place Table 4: all DoubleTree by Hilton Harrogate Majestic Hotel & Spa entries + two from Emmarie & Rose Illustrations.
	$tbl4 = array();
	$emmarie_count = 0;
	$seen_tbl4 = array();
	foreach ( $result as $ri => $tbl ) {
		foreach ( $tbl as $tk => $tg ) {
			$tgc = strtolower( (string) ( $tg['company'] ?? '' ) );
			$tgn = strtolower( (string) ( $tg['name'] ?? '' ) );
			$tkey = $tgc . '|' . $tgn;
			if ( isset( $seen_tbl4[ $tkey ] ) ) { continue; }
			$seen_tbl4[ $tkey ] = true;
			if ( false !== stripos( $tgc, 'doubletree' ) ) {
				$tbl4[] = $tg;
				unset( $result[ $ri ][ $tk ] );
			} elseif ( false !== stripos( $tgc, 'emmarie' ) ) {
				if ( $emmarie_count < 2 ) {
					$tbl4[] = $tg;
					$emmarie_count++;
					unset( $result[ $ri ][ $tk ] );
				}
			}
		}
		$result[ $ri ] = array_values( $result[ $ri ] );
	}
	if ( ! empty( $tbl4 ) && isset( $result[3] ) ) {
		$result[3] = array_merge( $result[3], $tbl4 );
	}

	// Remove TBC/empty entries from Table 1 (table of 9).
	if ( isset( $result[0] ) && is_array( $result[0] ) ) {
		$filtered_t1 = array();
		foreach ( $result[0] as $tg ) {
			$tn = trim( (string) ( $tg['name'] ?? '' ) );
			if ( '' === $tn || 'TBC' === strtoupper( $tn ) ) { continue; }
			$filtered_t1[] = $tg;
		}
		$result[0] = array_values( $filtered_t1 );
	}

	// Remove TBC/empty entries from Table 5 (table of 8).
	if ( isset( $result[4] ) && is_array( $result[4] ) ) {
		$filtered_t5 = array();
		foreach ( $result[4] as $tg ) {
			$tn = trim( (string) ( $tg['name'] ?? '' ) );
			if ( '' === $tn || 'TBC' === strtoupper( $tn ) ) { continue; }
			$filtered_t5[] = $tg;
		}
		$result[4] = array_values( $filtered_t5 );
	}

	// Table 2: the unnamed 'Guest' isn't attending - remove the row entirely.
	if ( isset( $result[1] ) && is_array( $result[1] ) ) {
		$tbl2 = $result[1];
		$guest_idx = null;
		$tracey_idx = null;
		foreach ( $tbl2 as $i => $g ) {
			$gn = trim( (string) ( $g['name'] ?? '' ) );
			if ( 'Guest' === $gn ) { $guest_idx = $i; }
			if ( 'Tracey White' === $gn ) { $tracey_idx = $i; }
		}
		if ( null !== $guest_idx ) {
			if ( null !== $tracey_idx && $guest_idx !== $tracey_idx ) {
				$tbl2[ $guest_idx ] = $tbl2[ $tracey_idx ];
				unset( $tbl2[ $tracey_idx ] );
			} else {
				unset( $tbl2[ $guest_idx ] );
			}
			$result[1] = array_values( $tbl2 );
		}
	}

	// Swap Sarah Hedley and Stephen Smith positions on Table 2.
	if ( isset( $result[1] ) && is_array( $result[1] ) ) {
		$tbl2 = $result[1];
		$sarah_idx = null;
		$stephen_idx = null;
		foreach ( $tbl2 as $i => $g ) {
			$gn = trim( (string) ( $g['name'] ?? '' ) );
			if ( 'Sarah Hedley' === $gn ) { $sarah_idx = $i; }
			if ( 'Stephen Smith' === $gn ) { $stephen_idx = $i; }
		}
		if ( null !== $sarah_idx && null !== $stephen_idx && $sarah_idx !== $stephen_idx ) {
			$tmp = $tbl2[ $sarah_idx ];
			$tbl2[ $sarah_idx ] = $tbl2[ $stephen_idx ];
			$tbl2[ $stephen_idx ] = $tmp;
			$result[1] = array_values( $tbl2 );
		}
	}

	// Swap Joanne Openshaw and Greg Openshaw positions on Table 2.
	if ( isset( $result[1] ) && is_array( $result[1] ) ) {
		$tbl2 = $result[1];
		$joanne_idx = null;
		$greg_idx = null;
		foreach ( $tbl2 as $i => $g ) {
			$gn = trim( (string) ( $g['name'] ?? '' ) );
			if ( 'Joanne Openshaw' === $gn ) { $joanne_idx = $i; }
			if ( 'Greg Openshaw' === $gn ) { $greg_idx = $i; }
		}
		if ( null !== $joanne_idx && null !== $greg_idx && $joanne_idx !== $greg_idx ) {
			$tmp = $tbl2[ $joanne_idx ];
			$tbl2[ $joanne_idx ] = $tbl2[ $greg_idx ];
			$tbl2[ $greg_idx ] = $tmp;
			$result[1] = array_values( $tbl2 );
		}
	}

	// Swap Greg Openshaw and Amy Bellamy positions on Table 2.
	if ( isset( $result[1] ) && is_array( $result[1] ) ) {
		$tbl2 = $result[1];
		$greg_idx = null;
		$amy_idx = null;
		foreach ( $tbl2 as $i => $g ) {
			$gn = trim( (string) ( $g['name'] ?? '' ) );
			if ( 'Greg Openshaw' === $gn ) { $greg_idx = $i; }
			if ( 'Amy Bellamy' === $gn ) { $amy_idx = $i; }
		}
		if ( null !== $greg_idx && null !== $amy_idx && $greg_idx !== $amy_idx ) {
			$tmp = $tbl2[ $greg_idx ];
			$tbl2[ $greg_idx ] = $tbl2[ $amy_idx ];
			$tbl2[ $amy_idx ] = $tmp;
			$result[1] = array_values( $tbl2 );
		}
	}

	// Swap Louise Smith and Stephen Smith positions on Table 2.
	if ( isset( $result[1] ) && is_array( $result[1] ) ) {
		$tbl2 = $result[1];
		$louise_idx = null;
		$stephen_idx = null;
		foreach ( $tbl2 as $i => $g ) {
			$gn = trim( (string) ( $g['name'] ?? '' ) );
			if ( 'Louise Smith' === $gn ) { $louise_idx = $i; }
			if ( 'Stephen Smith' === $gn ) { $stephen_idx = $i; }
		}
		if ( null !== $louise_idx && null !== $stephen_idx && $louise_idx !== $stephen_idx ) {
			$tmp = $tbl2[ $louise_idx ];
			$tbl2[ $louise_idx ] = $tbl2[ $stephen_idx ];
			$tbl2[ $stephen_idx ] = $tmp;
			$result[1] = array_values( $tbl2 );
		}
	}

	// Table 2: Amy Bellamy and Tracey White take rows 1-2, Greg and Joanne Openshaw rows 3-4.
	if ( isset( $result[1] ) && is_array( $result[1] ) ) {
		$tbl2_order = array( 'Amy Bellamy', 'Tracey White', 'Greg Openshaw', 'Joanne Openshaw' );
		$tbl2       = $result[1];
		$placed     = array();
		foreach ( $tbl2_order as $nw ) {
			foreach ( $tbl2 as $i => $g ) {
				if ( 0 === strcasecmp( trim( (string) ( $g['name'] ?? '' ) ), $nw ) ) {
					$placed[] = $g;
					unset( $tbl2[ $i ] );
					break;
				}
			}
		}
		$result[1] = array_merge( $placed, array_values( $tbl2 ) );
	}

	// Table 7: hard-code the seating order (rows 1 - 10).
	if ( isset( $result[6] ) && is_array( $result[6] ) ) {
		$tbl7_order = array(
			'Tim Lichfield', 'Neil Smith', 'Oliver Parker', 'Aiden Sheard',
			'Andy Makin', 'Elaine Makin', 'Josh English', 'Lewis Roberts',
			'Sally Makin', 'Mitch Everson',
		);
		$tbl7 = $result[6];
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
		$result[6] = $placed;
	}

	// Place the seven Top Mark Suits guests on Table 8.
	$tbl8 = array();
	foreach ( $result as $ri => $tbl ) {
		foreach ( $tbl as $tk => $tg ) {
			$tgc = strtolower( (string) ( $tg['company'] ?? '' ) );
			if ( false !== stripos( $tgc, 'top mark suit hire' ) ) {
				$tbl8[] = $tg;
				unset( $result[ $ri ][ $tk ] );
			}
		}
		$result[ $ri ] = array_values( $result[ $ri ] );
	}
	if ( ! empty( $tbl8 ) && isset( $result[7] ) ) {
		$result[7] = array_merge( isset( $result[7] ) ? $result[7] : array(), $tbl8 );
	}

	// Place Event Pizzas, Explorer Travel Holidays, Fiona J Croucher Celebrant and Graceful Moments UK guests on Table 9.
	$tbl9 = array();
	foreach ( $result as $ri => $tbl ) {
		foreach ( $tbl as $tk => $tg ) {
			$tgc = strtolower( (string) ( $tg['company'] ?? '' ) );
			if ( false !== stripos( $tgc, 'pizza' ) || false !== stripos( $tgc, 'explorer' ) || false !== stripos( $tgc, 'croucher' ) || false !== stripos( $tgc, 'graceful' ) ) {
				$tbl9[] = $tg;
				unset( $result[ $ri ][ $tk ] );
			}
		}
		$result[ $ri ] = array_values( $result[ $ri ] );
	}
	if ( ! empty( $tbl9 ) && isset( $result[8] ) ) {
		$result[8] = array_merge( isset( $result[8] ) ? $result[8] : array(), $tbl9 );
	}

	// TEMPORARY: Place Gala Of Games entries on Table 22.
	$tbl22 = array();
	foreach ( $result as $ri => $tbl ) {
		foreach ( $tbl as $tk => $tg ) {
			$tgc = strtolower( (string) ( $tg['company'] ?? '' ) );
			if ( false !== stripos( $tgc, 'gala' ) ) {
				$tbl22[] = $tg;
				unset( $result[ $ri ][ $tk ] );
			}
		}
		$result[ $ri ] = array_values( $result[ $ri ] );
	}
	if ( ! empty( $tbl22 ) && isset( $result[21] ) ) {
		$result[21] = array_merge( isset( $result[21] ) ? $result[21] : array(), $tbl22 );
	}

	// Place IHD Jewellery Maker entries on Table 14.
	$tbl14 = array();
	foreach ( $result as $ri => $tbl ) {
		foreach ( $tbl as $tk => $tg ) {
			$tgc = strtolower( (string) ( $tg['company'] ?? '' ) );
			if ( false !== stripos( $tgc, 'ihd' ) ) {
				$tbl14[] = $tg;
				unset( $result[ $ri ][ $tk ] );
			}
		}
		$result[ $ri ] = array_values( $result[ $ri ] );
	}
	if ( ! empty( $tbl14 ) && isset( $result[13] ) ) {
		$result[13] = array_merge( isset( $result[13] ) ? $result[13] : array(), $tbl14 );
	}
	// Table 14: Donna Poole sits in row 10.
	if ( isset( $result[13] ) && is_array( $result[13] ) ) {
		$t14 = $result[13];
		$donna_idx = null;
		foreach ( $t14 as $i => $g ) {
			if ( 0 === strcasecmp( trim( (string) ( $g['name'] ?? '' ) ), 'Donna Poole' ) ) {
				$donna_idx = $i;
				break;
			}
		}
		if ( null !== $donna_idx ) {
			$donna = $t14[ $donna_idx ];
			unset( $t14[ $donna_idx ] );
			$t14 = array_values( $t14 );
			$t14[] = $donna;
			$result[13] = array_values( $t14 );
		}
	}

	// Table 14: swap Rob Storton and Nick Poole.
	if ( isset( $result[13] ) && is_array( $result[13] ) ) {
		$t14 = $result[13];
		$rob_idx = null;
		$nick_idx = null;
		foreach ( $t14 as $i => $g ) {
			$gn = trim( (string) ( $g['name'] ?? '' ) );
			if ( 0 === strcasecmp( $gn, 'Rob Storton' ) ) { $rob_idx = $i; }
			if ( 0 === strcasecmp( $gn, 'Nick Poole' ) ) { $nick_idx = $i; }
		}
		if ( null !== $rob_idx && null !== $nick_idx ) {
			$tmp = $t14[ $rob_idx ];
			$t14[ $rob_idx ] = $t14[ $nick_idx ];
			$t14[ $nick_idx ] = $tmp;
			$result[13] = array_values( $t14 );
		}
	}

	// Table 14: swap Sam Sherlock Holmes and Nick Poole.
	if ( isset( $result[13] ) && is_array( $result[13] ) ) {
		$t14 = $result[13];
		$sam_idx = null;
		$nick_idx = null;
		foreach ( $t14 as $i => $g ) {
			$gn = trim( (string) ( $g['name'] ?? '' ) );
			if ( 0 === strcasecmp( $gn, 'Sam Sherlock Holmes' ) ) { $sam_idx = $i; }
			if ( 0 === strcasecmp( $gn, 'Nick Poole' ) ) { $nick_idx = $i; }
		}
		if ( null !== $sam_idx && null !== $nick_idx ) {
			$tmp = $t14[ $sam_idx ];
			$t14[ $sam_idx ] = $t14[ $nick_idx ];
			$t14[ $nick_idx ] = $tmp;
			$result[13] = array_values( $t14 );
		}
	}

	// Table 14: swap Sam Sherlock Holmes (row 8) and Iain Henderson (row 4).
	if ( isset( $result[13] ) && is_array( $result[13] ) ) {
		$t14 = $result[13];
		$sam_idx = null;
		$iain_idx = null;
		foreach ( $t14 as $i => $g ) {
			$gn = trim( (string) ( $g['name'] ?? '' ) );
			if ( 0 === strcasecmp( $gn, 'Sam Sherlock Holmes' ) ) { $sam_idx = $i; }
			if ( 0 === strcasecmp( $gn, 'Iain Henderson' ) ) { $iain_idx = $i; }
		}
		if ( null !== $sam_idx && null !== $iain_idx ) {
			$tmp = $t14[ $sam_idx ];
			$t14[ $sam_idx ] = $t14[ $iain_idx ];
			$t14[ $iain_idx ] = $tmp;
			$result[13] = array_values( $t14 );
		}
	}

	// Table 14: swap Marie Storton (row 6) and Iain Henderson (row 8).
	if ( isset( $result[13] ) && is_array( $result[13] ) ) {
		$t14 = $result[13];
		$marie_idx = null;
		$iain_idx = null;
		foreach ( $t14 as $i => $g ) {
			$gn = trim( (string) ( $g['name'] ?? '' ) );
			if ( 0 === strcasecmp( $gn, 'Marie Storton' ) ) { $marie_idx = $i; }
			if ( 0 === strcasecmp( $gn, 'Iain Henderson' ) ) { $iain_idx = $i; }
		}
		if ( null !== $marie_idx && null !== $iain_idx ) {
			$tmp = $t14[ $marie_idx ];
			$t14[ $marie_idx ] = $t14[ $iain_idx ];
			$t14[ $iain_idx ] = $tmp;
			$result[13] = array_values( $t14 );
		}
	}

	// Place 24 Music Live entries on Table 15.
	$tbl15 = array();
	foreach ( $result as $ri => $tbl ) {
		foreach ( $tbl as $tk => $tg ) {
			$tgc = strtolower( (string) ( $tg['company'] ?? '' ) );
			if ( false !== stripos( $tgc, '24 music' ) || false !== stripos( $tgc, 'music live' ) || false !== stripos( $tgc, '24 live' ) ) {
				$tbl15[] = $tg;
				unset( $result[ $ri ][ $tk ] );
			}
		}
		$result[ $ri ] = array_values( $result[ $ri ] );
	}
	if ( ! empty( $tbl15 ) && isset( $result[14] ) ) {
		$result[14] = array_merge( isset( $result[14] ) ? $result[14] : array(), $tbl15 );
	}

	// Place the requested entries on Table 17.
	$tbl17_allowed = array(
		's walsh illustrations|samantha walsh' => true,
		's walsh illustrations|karen walsh' => true,
		'sarah warne photography|sarah warne' => true,
		'sarah warne photography|david warne' => true,
		'scarborough spa|naomi james' => true,
		'silk & blossom ltd|gemma adkinson' => true,
		'silk & blossom ltd|chris dixon' => true,
		'silk & blossom ltd|katy davies' => true,
		'silk & blossom ltd|dominic stuart' => true,
	);
	$tbl17 = array();
	foreach ( $result as $ri => $tbl ) {
		foreach ( $tbl as $tk => $tg ) {
			$tgc = strtolower( trim( (string) ( $tg['company'] ?? '' ) ) );
			$tgn = strtolower( trim( (string) ( $tg['name'] ?? '' ) ) );
			if ( isset( $tbl17_allowed[ $tgc . '|' . $tgn ] ) ) {
				unset( $result[ $ri ][ $tk ] );
				if ( false !== strpos( $tgc, 's walsh illustrations' ) || false !== strpos( $tgc, 'sarah warne photography' ) || false !== strpos( $tgc, 'scarborough spa' ) || false !== strpos( $tgc, 'silk & blossom ltd' ) ) {
					continue;
				}
				$tg['company'] = 'Silk & Blossom Ltd';
				$tbl17[] = $tg;
			}
		}
		$result[ $ri ] = array_values( $result[ $ri ] );
	}
	$walsh17 = array(
		array( 'name' => 'Samantha Walsh', 'company' => 'S Walsh Illustrations', 'type' => '', 'group' => '' ),
		array( 'name' => 'Karen Walsh', 'company' => 'S Walsh Illustrations', 'type' => '', 'group' => '' ),
		array( 'name' => 'Sarah Warne', 'company' => 'Sarah Warne Photography', 'type' => '', 'group' => '' ),
		array( 'name' => 'David Warne', 'company' => 'Sarah Warne Photography', 'type' => '', 'group' => '' ),
		array( 'name' => 'Naomi James', 'company' => 'Scarborough Spa', 'type' => '', 'group' => '' ),
		array( 'name' => 'Hannah Morris', 'company' => 'Scarborough Spa', 'type' => '', 'group' => '' ),
		array( 'name' => 'Gemma Adkinson', 'company' => 'Silk & Blossom Ltd', 'type' => '', 'group' => '' ),
		array( 'name' => 'Chris Dixon', 'company' => 'Silk & Blossom Ltd', 'type' => '', 'group' => '' ),
		array( 'name' => 'Katy Davies', 'company' => 'Silk & Blossom Ltd', 'type' => '', 'group' => '' ),
		array( 'name' => 'Dominic Stuart', 'company' => 'Silk & Blossom Ltd', 'type' => '', 'group' => '' ),
	);
	if ( isset( $result[16] ) ) {
		$existing17 = array_filter( $result[16], static function ( $g ) { return 'TBC' !== trim( (string) ( $g['name'] ?? '' ) ); } );
		$result[16] = array_merge( $walsh17, array_values( $existing17 ), $tbl17 );
	}

	$portrait21 = array();
	foreach ( $result as $ri => $tbl ) {
		foreach ( $tbl as $tk => $tg ) {
			$tgc_p = (string) ( $tg['company'] ?? '' );
			if ( false !== stripos( $tgc_p, 'mobile portrait booth' ) || false !== stripos( $tgc_p, 'party pantry' ) || false !== stripos( $tgc_p, 'tim stewart photography' ) ) {
				unset( $result[ $ri ][ $tk ] );
			}
		}
		$result[ $ri ] = array_values( $result[ $ri ] );
	}
	$portrait21 = array(
		array( 'name' => 'Nikki Ramsay', 'company' => 'The Mobile Portrait Booth', 'type' => '', 'group' => '' ),
		array( 'name' => 'James Bailey', 'company' => 'The Mobile Portrait Booth', 'type' => '', 'group' => '' ),
		array( 'name' => 'Charlotte Heseltine', 'company' => 'The Party Pantry', 'type' => '', 'group' => '' ),
		array( 'name' => 'Tom Heseltine', 'company' => 'The Party Pantry', 'type' => '', 'group' => '' ),
		array( 'name' => 'Tim Stewart', 'company' => 'Tim Stewart Photography', 'type' => '', 'group' => '' ),
		array( 'name' => 'Bridget Stewart', 'company' => 'Tim Stewart Photography', 'type' => '', 'group' => '' ),
	);

	// Place two Slater Menswear placeholder entries in the first two rows of Table 21.
	$tbl21_slater = array();
	foreach ( $result as $ri => $tbl ) {
		foreach ( $tbl as $tk => $tg ) {
			$tgc = strtolower( trim( (string) ( $tg['company'] ?? '' ) ) );
			if ( false !== stripos( $tgc, 'slater' ) ) {
				$tbl21_slater[] = $tg;
				unset( $result[ $ri ][ $tk ] );
			}
		}
		$result[ $ri ] = array_values( $result[ $ri ] );
	}
	if ( isset( $result[20] ) ) {
		$tbl21_slater = array(
			array( 'name' => 'Keith Smith', 'company' => 'Slater Menswear', 'type' => '', 'group' => '' ),
			array( 'name' => 'Matthew Pollard', 'company' => 'Slater Menswear', 'type' => '', 'group' => '' ),
		);
		$existing21 = array_values( array_filter( $result[20], static function ( $g ) { return 'TBC' !== trim( (string) ( $g['name'] ?? '' ) ); } ) );
		$coniston21 = array(
			array( 'no' => 1, 'name' => 'Jess Patrick', 'named' => true, 'company' => 'The Coniston Hotel', 'starter_raw' => '', 'main_raw' => '', 'dessert_raw' => '' ),
			array( 'no' => 2, 'name' => 'Polly Shaw', 'named' => true, 'company' => 'The Coniston Hotel', 'starter_raw' => '', 'main_raw' => '', 'dessert_raw' => '' ),
		);
		$result[20] = array_merge( $tbl21_slater, $coniston21, $portrait21, array_slice( $existing21, 0, 8 ) );
	}

	// Table 22: name the Blueberry Group Guest Two and Guest Three seats.
	if ( isset( $result[21] ) && is_array( $result[21] ) ) {
		$seat_names = array( 'Guest Two' => 'Harpreet', 'Guest Three' => 'Mann Panesar' );
		foreach ( $result[21] as $i => $g ) {
			$n = trim( (string) ( $g['name'] ?? '' ) );
			if ( isset( $seat_names[ $n ] ) ) {
				$result[21][ $i ]['name'] = $seat_names[ $n ];
			}
		}
	}

	if ( isset( $result[21] ) ) {
		$result[21] = array_values( array_filter( $result[21], static function ( $g ) { return 'TBC' !== trim( (string) ( $g['name'] ?? '' ) ); } ) );
	}

	// Swap Jill Ryder and Willow Rossini-Limacher (Willow takes row 3).
	$jill_pos = null;
	$willow_pos = null;
	foreach ( $result as $ri => $tbl ) {
		foreach ( $tbl as $i => $g ) {
			$gn = trim( (string) ( $g['name'] ?? '' ) );
			if ( 'Jill Ryder' === $gn ) { $jill_pos = array( $ri, $i ); }
			if ( 'Willow Rossini-Limacher' === $gn ) { $willow_pos = array( $ri, $i ); }
		}
	}
	if ( null !== $jill_pos && null !== $willow_pos ) {
		$tmp = $result[ $jill_pos[0] ][ $jill_pos[1] ];
		$result[ $jill_pos[0] ][ $jill_pos[1] ] = $result[ $willow_pos[0] ][ $willow_pos[1] ];
		$result[ $willow_pos[0] ][ $willow_pos[1] ] = $tmp;
	}

	// Swap Sheila Adams and Neil Broome (Table 19).
	$sheila_pos = null;
	$neil_pos = null;
	foreach ( $result as $ri => $tbl ) {
		foreach ( $tbl as $i => $g ) {
			$gn = trim( (string) ( $g['name'] ?? '' ) );
			if ( 'Sheila Adams' === $gn ) { $sheila_pos = array( $ri, $i ); }
			if ( 'Neil Broome' === $gn ) { $neil_pos = array( $ri, $i ); }
		}
	}
	if ( null !== $sheila_pos && null !== $neil_pos ) {
		$tmp = $result[ $sheila_pos[0] ][ $sheila_pos[1] ];
		$result[ $sheila_pos[0] ][ $sheila_pos[1] ] = $result[ $neil_pos[0] ][ $neil_pos[1] ];
		$result[ $neil_pos[0] ][ $neil_pos[1] ] = $tmp;
	}

	// Swap Neil Broome and Sophie Broome.
	$neil_pos = null;
	$sophie_pos = null;
	foreach ( $result as $ri => $tbl ) {
		foreach ( $tbl as $i => $g ) {
			$gn = trim( (string) ( $g['name'] ?? '' ) );
			if ( 'Neil Broome' === $gn ) { $neil_pos = array( $ri, $i ); }
			if ( 'Sophie Broome' === $gn ) { $sophie_pos = array( $ri, $i ); }
		}
	}
	if ( null !== $neil_pos && null !== $sophie_pos ) {
		$tmp = $result[ $neil_pos[0] ][ $neil_pos[1] ];
		$result[ $neil_pos[0] ][ $neil_pos[1] ] = $result[ $sophie_pos[0] ][ $sophie_pos[1] ];
		$result[ $sophie_pos[0] ][ $sophie_pos[1] ] = $tmp;
	}

	// Swap Peter Chapmen and Stephen Butler (Table 22).
	$peter_pos = null;
	$stephen_pos = null;
	foreach ( $result as $ri => $tbl ) {
		foreach ( $tbl as $i => $g ) {
			$gn = trim( (string) ( $g['name'] ?? '' ) );
			if ( 0 === strcasecmp( $gn, 'Peter chapman' ) || 0 === strcasecmp( $gn, 'Peter chapmen' ) ) { $peter_pos = array( $ri, $i ); }
			if ( 0 === strcasecmp( $gn, 'Stephen butler' ) ) { $stephen_pos = array( $ri, $i ); }
		}
	}
	if ( null !== $peter_pos && null !== $stephen_pos ) {
		$tmp = $result[ $peter_pos[0] ][ $peter_pos[1] ];
		$result[ $peter_pos[0] ][ $peter_pos[1] ] = $result[ $stephen_pos[0] ][ $stephen_pos[1] ];
		$result[ $stephen_pos[0] ][ $stephen_pos[1] ] = $tmp;
	}

	// Swap Table 5 and Table 23 in full.
	if ( isset( $result[4], $result[22] ) ) {
		$t5 = $result[4];
		$result[4]  = $result[22];
		$result[22] = $t5;
	}

	// Save current guest set for next run.
	update_option( 'cffcr_tp_known_guests', $current_names, false );

	return $result;
}

function cffcr_table_plan_columns(): array {
	return array(
		array( 'header' => 'Table', 'width' => 8 ),
		array( 'header' => 'Guest', 'width' => 32 ),
		array( 'header' => 'Company', 'width' => 36 ),
	);
}

function cffcr_table_plan_rows( array $entries ): array {
	$rows = array();
	$tables = cffcr_table_plan_tables( $entries );
	$ti = 1;
	foreach ( $tables as $table ) {
		if ( 23 === $ti || 24 === $ti ) { $ti++; continue; }
		if ( $ti > 1 ) {
			$rows[] = array( '', '', '' );
		}
		$max_size = 10;
		$is_costello = false;
		$is_costello = false;
		$is_craven = false;
		$is_pipbell_milner = false;
		foreach ( $table as $g ) {
			if ( stripos( (string) $g['company'], 'costello' ) !== false ) {
				$is_costello = true;
			}
			if ( stripos( (string) $g['company'], 'craven' ) !== false || stripos( (string) $g['company'], 'top mark' ) !== false ) {
				$is_craven = true;
			}
			if ( stripos( (string) $g['company'], 'milner' ) !== false ) {
				$is_pipbell_milner = true;
			}
		}
		if ( $is_costello ) {
			$max_size = 12;
		} elseif ( $is_craven ) {
			$max_size = 11;
		} elseif ( $is_pipbell_milner ) {
			$max_size = 11;
		}
		if ( 1 === $ti ) {
			$max_size = 9;
		}
		if ( 2 === $ti ) {
			$max_size = 9;
		}
		if ( 5 === $ti ) {
			$max_size = 12;
		}
		if ( 6 === $ti ) {
			$max_size = 11;
		}
		$guests = array_values( array_filter( $table, static function ( $g ) { return ! cffcr_is_hidden_guest( (string) ( $g['name'] ?? '' ) ); } ) );
		if ( 6 === $ti ) {
			$guests = array_slice( $guests, 0, 11 );
		}
		if ( 1 === $ti ) {
			$guests = array_slice( $guests, 0, 9 );
		}
		if ( 2 === $ti ) {
			$guests = array_slice( $guests, 0, 9 );
		}
		if ( 12 === $ti ) {
			$max_size = 10;
			$guests = array_slice( $guests, 0, 10 );
		}
		if ( 22 === $ti ) {
			$max_size = 12;
		}
		while ( count( $guests ) < $max_size ) {
			$guests[] = array( 'name' => 'TBC', 'company' => 'TBC', 'type' => '', 'group' => '' );
		}
		foreach ( $guests as $g ) {
			$rows[] = array(
				'Table ' . $ti,
				cffcr_title_case( $g['name'] ),
				cffcr_title_case( $g['company'] ),
			);
		}
		$ti++;
	}
	return $rows;
}

/**
 * Map of lowercase guest name => table number (1 based) and row position.
 *
 * @return array<string,array{table:int,pos:int}>
 */
function cffcr_guest_table_map( array $entries ): array {
	$map = array();
	foreach ( cffcr_table_plan_tables( $entries ) as $i => $table ) {
		foreach ( $table as $j => $g ) {
			$name = strtolower( trim( (string) ( $g['name'] ?? '' ) ) );
			if ( '' === $name || 'tbc' === $name ) {
				continue;
			}
			if ( ! isset( $map[ $name ] ) ) {
				$map[ $name ] = array( 'table' => $i + 1, 'pos' => $j );
			}
		}
	}
	/* The form stores "Saloni"; the table plan seats "Saloni Mohokar". */
	if ( isset( $map['saloni mohokar'] ) && ! isset( $map['saloni'] ) ) {
		$map['saloni'] = $map['saloni mohokar'];
	}
	return $map;
}

/**
 * One column per row: guest name, 40 spaces, then company. No table labels.
 * Blank rows between tables are kept so the table grouping is preserved.
 *
 * @return array<int,array<int,string>>
 */
function cffcr_table_plan_combined_rows( array $entries ): array {
	$out = array();
	foreach ( cffcr_table_plan_rows( $entries ) as $row ) {
		$name    = (string) ( $row[1] ?? '' );
		$company = (string) ( $row[2] ?? '' );
		if ( '' === $name && '' === $company ) {
			$out[] = array( '' );
			continue;
		}
		$out[] = array( $name . str_repeat( ' ', 40 ) . $company );
	}
	return $out;
}

/**
 * BOM + CSV rows with no header line.
 */
function cffcr_table_plan_combined_csv( array $rows ): string {
	$fh = fopen( 'php://temp', 'r+' );
	if ( false === $fh ) {
		throw new Exception( 'Could not open a temporary stream.' );
	}
	fwrite( $fh, "\xEF\xBB\xBF" );
	foreach ( $rows as $row ) {
		fputcsv( $fh, $row, ',', '"', '\\' );
	}
	rewind( $fh );
	$csv = stream_get_contents( $fh );
	fclose( $fh );
	return (string) $csv;
}

function cffcr_table_plan_placeholder_guests() {
	$placeholders = array();
	$placeholders[] = array( 'name' => 'Elissa Fickling', 'company' => 'Kulture Projects' );
	$placeholders[] = array( 'name' => 'Stacey Deeley', 'company' => 'Jellybean Photobooth' );
	$placeholders[] = array( 'name' => 'Andrew Lingard', 'company' => '24 Live' );
	$placeholders[] = array( 'name' => 'Matt Townsend', 'company' => '24 Live' );
	return $placeholders;
}
