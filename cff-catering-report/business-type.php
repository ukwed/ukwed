<?php
defined( 'ABSPATH' ) || exit;

function cffcr_business_type_map(): array {
	static $cache = null;
	if ( null !== $cache ) {
		return $cache;
	}
	$cache = array();
	if ( ! class_exists( 'GFAPI' ) ) {
		return $cache;
	}
	$contenders = @GFAPI::get_entries( 4, array( 'status' => 'active' ), null, array( 'offset' => 0, 'page_size' => 500 ) );
	$contender_map = array();
	if ( is_array( $contenders ) ) {
		foreach ( $contenders as $e ) {
			$bn = strtolower( trim( (string) ( $e['1'] ?? '' ) ) );
			$cat = trim( (string) ( $e['12'] ?? '' ) );
			if ( '' === $bn || '' === $cat ) {
				continue;
			}
			if ( ! isset( $contender_map[ $bn ] ) ) {
				$contender_map[ $bn ] = $cat;
			}
		}
	}
	$tickets = @GFAPI::get_entries( 6, array( 'status' => 'active' ), null, array( 'offset' => 0, 'page_size' => 500 ) );
	$ticket_type = array();
	if ( is_array( $tickets ) ) {
		foreach ( $tickets as $t ) {
			$tc = strtolower( trim( (string) ( $t['1'] ?? '' ) ) );
			if ( '' === $tc ) {
				continue;
			}
			$cat = '';
			if ( isset( $contender_map[ $tc ] ) ) {
				$cat = $contender_map[ $tc ];
			} else {
				foreach ( $contender_map as $bn => $c ) {
					if ( strlen( $bn ) >= 6 && strlen( $tc ) >= 6 && ( false !== strpos( $bn, $tc ) || false !== strpos( $tc, $bn ) ) ) {
						$cat = $c;
						break;
					}
				}
			}
			if ( '' !== $cat && ! isset( $ticket_type[ $tc ] ) ) {
				$ticket_type[ $tc ] = $cat;
			}
		}
	}
	foreach ( $contender_map as $bn => $cat ) {
		if ( ! isset( $cache[ $bn ] ) ) {
			$cache[ $bn ] = $cat;
		}
	}
	foreach ( $ticket_type as $tc => $cat ) {
		if ( ! isset( $cache[ $tc ] ) ) {
			$cache[ $tc ] = $cat;
		}
	}
	return $cache;
}

function cffcr_business_type( $company ): string {
	$company = strtolower( trim( (string) $company ) );
	if ( '' === $company ) {
		return '';
	}
	if ( false !== strpos( $company, 'menswear' ) || false !== strpos( $company, 'suit' ) ) {
		return 'Menswear';
	}
	$map = cffcr_business_type_map();
	if ( isset( $map[ $company ] ) ) {
		return $map[ $company ];
	}
	foreach ( $map as $k => $type ) {
		if ( strlen( $k ) >= 6 && strlen( $company ) >= 6 && ( false !== strpos( $k, $company ) || false !== strpos( $company, $k ) ) ) {
			return $type;
		}
	}
	return '';
}
