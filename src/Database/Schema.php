<?php
/**
 * Narrow representation compatibility and live proof for the owned schema.
 *
 * @package SprintEngine
 */

namespace ThePath\SprintEngine\Database;

defined( 'ABSPATH' ) || exit;

// phpcs:disable WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- Identifiers come only from plugin-owned migration definitions and the trusted site prefix; metadata must be uncached.

/** Internal schema-2 verification, not a general SQL parser or extension API. */
final class Schema {

	/**
	 * Match only expected BIGINT(20) UNSIGNED to native widthless BIGINT UNSIGNED.
	 * All other declaration attributes and dbDelta's complete plan remain intact.
	 *
	 * @param string $table Owned table.
	 * @param string $sql Original migration definition.
	 * @return string|false Effective definition, or metadata failure.
	 */
	public static function compatible_sql( $table, $sql ) {
		global $wpdb;
		$found = $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $wpdb->esc_like( $table ) ) );
		if ( $wpdb->last_error ) {
			return false;
		}
		if ( null === $found ) {
			return $sql; // Fresh CREATE; native metadata is checked again afterward.
		}
		$fields = $wpdb->get_results( "SHOW FULL COLUMNS FROM `$table`", ARRAY_A );
		if ( $found !== $table || $wpdb->last_error || ! is_array( $fields ) || ! $fields ) {
			return false;
		}
		foreach ( $fields as $field ) {
			if ( 'bigint unsigned' === ( $field['Type'] ?? '' ) && preg_match( '/^[a-z_]+$/D', $field['Field'] ?? '' ) ) {
				$sql = preg_replace( '/^(\s*' . preg_quote( $field['Field'], '/' ) . ' )bigint\(20\) unsigned(?= )/m', '${1}bigint unsigned', $sql );
			}
		}
		return $sql;
	}

	/**
	 * Prove every required column attribute and complete required index definition.
	 * Extra columns/keys remain untouched, as in dbDelta's additive contract.
	 *
	 * @param string $table Owned table.
	 * @param string $sql Original (not normalized) schema-2 definition.
	 * @return bool
	 */
	public static function verify( $table, $sql ) {
		global $wpdb;
		$status = $wpdb->get_row( $wpdb->prepare( 'SHOW TABLE STATUS LIKE %s', $wpdb->esc_like( $table ) ), ARRAY_A );
		if ( $wpdb->last_error || ! $status || ( $status['Name'] ?? '' ) !== $table || 'innodb' !== strtolower( $status['Engine'] ?? '' ) ) {
			return false;
		}
		$fields = $wpdb->get_results( "SHOW FULL COLUMNS FROM `$table`", ARRAY_A );
		if ( $wpdb->last_error || ! is_array( $fields ) || ! $fields || count( $fields ) !== count( array_unique( array_column( $fields, 'Field' ) ) ) ) {
			return false;
		}
		$fields           = array_column( $fields, null, 'Field' );
		$clauses          = array(
			'NOT NULL AUTO_INCREMENT'        => array( 'NO', null, 'auto_increment' ),
			'NOT NULL'                       => array( 'NO', null, '' ),
			'DEFAULT NULL'                   => array( 'YES', null, '' ),
			'NOT NULL DEFAULT 1'             => array( 'NO', '1', '' ),
			"NOT NULL DEFAULT 'not_started'" => array( 'NO', 'not_started', '' ),
			"NOT NULL DEFAULT 'started'"     => array( 'NO', 'started', '' ),
		);
		$expected_indexes = array();
		$columns          = 0;
		foreach ( explode( "\n", $sql ) as $line ) {
			$line = rtrim( trim( $line ), ',' );
			if ( preg_match( '/^([a-z_]+) (bigint\(20\) unsigned|varchar\(20\)|datetime) (.+)$/D', $line, $match ) ) {
				++$columns;
				$field = $fields[ $match[1] ] ?? array();
				if ( ! isset( $clauses[ $match[3] ] ) || ! array_key_exists( 'Default', $field ) ) {
					return false;
				}
				list( $nullable, $default, $extra ) = $clauses[ $match[3] ];
				$type                               = strtolower( $field['Type'] ?? '' );
				$type                               = 'bigint unsigned' === $type ? 'bigint(20) unsigned' : $type;
				if ( $type !== $match[2] || ( $field['Null'] ?? '' ) !== $nullable || ( null === $field['Default'] ? null : (string) $field['Default'] ) !== $default || strtolower( $field['Extra'] ?? '-' ) !== $extra ) {
					return false;
				}
				if ( 'varchar(20)' === $type && preg_match( '/\bCOLLATE ([a-z0-9_]+)/i', $sql, $collation ) && strtolower( $collation[1] ) !== strtolower( $field['Collation'] ?? '' ) ) {
					return false;
				}
			} elseif ( preg_match( '/^PRIMARY KEY\s+\(([a-z_,]+)\)$/D', $line, $match ) ) {
				$expected_indexes['PRIMARY'] = array( 0, explode( ',', $match[1] ) );
			} elseif ( preg_match( '/^(UNIQUE )?KEY ([a-z_]+) \(([a-z_,]+)\)$/D', $line, $match ) ) {
				$expected_indexes[ $match[2] ] = array( '' === $match[1] ? 1 : 0, explode( ',', $match[3] ) );
			} elseif ( ! preg_match( '/^(?:CREATE TABLE [a-zA-Z0-9_]+ \(|\) .*;)$|^$/D', $line ) ) {
				return false; // Unknown declaration cannot silently escape verification.
			}
		}
		$rows = $wpdb->get_results( "SHOW INDEX FROM `$table`", ARRAY_A );
		if ( $wpdb->last_error || ! is_array( $rows ) || ! $columns || ! $expected_indexes ) {
			return false;
		}
		$indexes = array();
		foreach ( $rows as $row ) {
			if ( isset( $row['Key_name'] ) && ! isset( $expected_indexes[ $row['Key_name'] ] ) ) {
				continue; // Additional keys do not change the required schema proof.
			}
			if ( ! isset( $row['Key_name'], $row['Seq_in_index'], $row['Non_unique'], $row['Column_name'], $row['Index_type'], $row['Collation'] ) || ! ctype_digit( (string) $row['Seq_in_index'] ) || ! in_array( (string) $row['Non_unique'], array( '0', '1' ), true ) || 'A' !== $row['Collation'] ) {
				return false;
			}
			$indexes[ $row['Key_name'] ][] = $row;
		}
		foreach ( $expected_indexes as $name => list( $non_unique, $names ) ) {
			$index = $indexes[ $name ] ?? array();
			usort( $index, static fn( $a, $b ) => (int) $a['Seq_in_index'] <=> (int) $b['Seq_in_index'] );
			if ( count( $index ) !== count( $names ) ) {
				return false;
			}
			foreach ( $index as $position => $row ) {
				if ( ( $row['Column_name'] ?? '' ) !== $names[ $position ] || (int) $row['Seq_in_index'] !== $position + 1 || $non_unique !== (int) $row['Non_unique'] || ! array_key_exists( 'Sub_part', $row ) || null !== $row['Sub_part'] || 'BTREE' !== strtoupper( $row['Index_type'] ?? '' ) || ( isset( $row['Visible'] ) && 'YES' !== $row['Visible'] ) ) {
					return false;
				}
			}
		}
		return true;
	}
}
