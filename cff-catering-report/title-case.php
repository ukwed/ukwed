<?php
function cffcr_title_case( string $s ): string {
	$s = trim( $s );
	if ( '' === $s ) { return ''; }
	// Mixed-case names that must be preserved verbatim (e.g. camelCase company names).
	$mixed_case = array(
		'liamjoseph photography & film' => 'LiamJoseph Photography & Film',
		'liam joseph photography & film' => 'LiamJoseph Photography & Film',
	);
	$mc_key = preg_replace( '/\s+/u', ' ', strtolower( $s ) );
	if ( isset( $mixed_case[ $mc_key ] ) ) {
		return $mixed_case[ $mc_key ];
	}
	$exc = array( 'TBC', 'CJ', 'CPW', 'UK', 'VAT', 'PDF', 'HTML', 'CSV', 'XLS', 'XLSX', 'ID', 'URL', 'API', 'CEO', 'CTO', 'IT', 'HR', 'PR', 'TV', 'IHD', 'SUIT ONE SUIT ALL' );
	if ( in_array( strtoupper( $s ), $exc, true ) ) { return strtoupper( $s ); }
	$exc_words = array_map( 'strtolower', $exc );
	$words = preg_split( '/(\s+)/', $s, -1, PREG_SPLIT_DELIM_CAPTURE );
	$out = '';
	foreach ( $words as $w ) {
		$trimmed = trim( $w );
		if ( '' === $trimmed ) { $out .= $w; continue; }
		if ( in_array( strtolower( $trimmed ), $exc_words, true ) ) { $out .= strtoupper( $trimmed ); continue; }
		if ( in_array( strtoupper( $trimmed ), $exc, true ) ) { $out .= strtoupper( $trimmed ); continue; }
		// All-caps words that are known acronyms stay as-is.
		if ( $trimmed === strtoupper( $trimmed ) && preg_match( '/[A-Z]/', $trimmed ) && in_array( strtoupper( $trimmed ), $exc, true ) ) {
			$out .= $trimmed;
			continue;
		}
		$lower = strtolower( $trimmed );
		// Capitalize after apostrophe only for single-letter prefixes (O'Neill, D'Arcy, L'Oreal, etc.).
		if ( preg_match( "/^[a-z]['\x{2019}]/iu", $lower ) ) {
			$lower = preg_replace_callback( "/^([a-z]['\x{2019}])([a-z])/iu", static function ( $m ) {
				return $m[1] . strtoupper( $m[2] );
			}, $lower );
		}
		// Capitalize first alphabetic character.
		$cased = preg_replace_callback( '/^([^a-z]*)([a-z])/u', static function ( $m ) {
			return $m[1] . strtoupper( $m[2] );
		}, $lower );
		// Capitalize after hyphen (standard title case for hyphenated names).
		$cased = preg_replace_callback( '/-([a-z])/u', static function ( $m ) {
			return '-' . strtoupper( $m[1] );
		}, $cased );
		// Capitalize after open paren.
		$cased = preg_replace_callback( '/\(([a-z])/u', static function ( $m ) {
			return '(' . strtoupper( $m[1] );
		}, $cased );
		$out .= $cased;
	}
	return $out;
}

function cffcr_swap_guest_name( string $name ): string {
	$swaps = array(
		'saloni' => 'Saloni Mohokar',
		'cj'     => 'CJ Sutcliffe',
		'hannah jayne violinist' => 'Hannah Dawson',
		'peter rollings' => 'Lucy Hazlewood',
		'alison rollings' => 'Thomas Hazlewood',
	);
	$key = strtolower( trim( $name ) );
	if ( isset( $swaps[ $key ] ) ) {
		return $swaps[ $key ];
	}
	return $name;
}
