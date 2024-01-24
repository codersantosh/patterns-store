<?php // phpcs:ignore Class file names should be based on the class name with "class-" prepended.
// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Atomic_WordPress_Custom_Table_And_Query
 *
 * This class is for interacting with database tables
 *
 * @package Atomic WordPress Custom Table and Query
 * @subpackage Atomic_WordPress_Custom_Table
 * @since 1.0.0
 */

/**
 * AT_TABLE base class
 *
 * This class provides a set of methods for creating table in a database,and also creating, reading, updating, and deleting rows in a database table in WordPress.
 * It defines the name of the table, the primary key column, the version of the table, wpdb for assigning global $wbdb and cache_group.
 * It also provides methods for retrieving rows by the primary key or by a specific column/value, inserting new rows,
 * updating existing rows, and deleting rows.
 * The class uses the WordPress database object to interact with the database, and it includes error handling to catch exceptions
 * and return custom error messages.
 *
 * This class could be used as a base for creating custom database tables in a WordPress plugin or customization.
 *
 * @package    Atomic_WordPress_Custom_Table_And_Query
 * @subpackage Atomic_WordPress_Custom_Table
 * @author     codersantosh <codersantosh@gmail.com>
 */
abstract class AT_TABLE {

	/**
	 * The name of our database table.
	 *
	 * @since  1.0
	 * @var    string
	 */
	public string $table_name;

	/**
	 * Table columns.
	 *
	 * @since  1.0
	 * @var    string
	 */
	public array $table_columns;

	/**
	 * Table columns default values
	 *
	 * @since   1.0.0
	 * @var    array
	 */
	public array $table_columns_defaults;

	/**
	 * The name of the primary column
	 *
	 * @since   1.0.0
	 * @var    string
	 */
	public string $primary_key;

	/**
	 * The version of our database table
	 *
	 * @since   1.0.0
	 * @var    string
	 */
	public string $version;

	/**
	 * The wpdb object
	 *
	 * @since   1.0.0
	 * @var    wpdb
	 */
	public wpdb $wpdb;

	/**
	 * The name of the cache group.
	 *
	 * @since  1.0.0
	 * @var string
	 */
	public string $cache_group;

	/**
	 * Get things started
	 *
	 * @since   1.0.0
	 */
	public function __construct() {
		global $wpdb;
		$this->wpdb = $wpdb;

	}

	/**
	 * Retrieve a row by the primary key
	 *
	 * @since   1.0.0
	 * @throws WP_Error||InvalidArgumentException If the function encounters a specific condition.
	 * @param int $row_id id of table row.
	 * @return  object
	 */
	public function get( $row_id ) {
		try {
			$row_id = absint( $row_id );
			if ( ! $row_id ) {
				throw new InvalidArgumentException( esc_html__( '$row_id must be a non-zero integer', 'at-prefix-at' ) );
			}

			$row = $this->wpdb->get_row( $this->wpdb->prepare( "SELECT * FROM $this->table_name WHERE $this->primary_key = %s LIMIT 1;", $row_id ) );
			return $this->escaping_data( $row );
		} catch ( InvalidArgumentException $e ) {
			// Log the argument exception message.
			error_log( $e->getMessage() );

			// Return a custom error message.
			return new WP_Error( 'invalid_argument', $e->getMessage() );
		} catch ( Exception $e ) {
			// Log the exception message.
			error_log( $e->getMessage() );

			// Return a custom error message.
			return new WP_Error( 'db_error', $e->getMessage() );
		}
	}

	/**
	 * Retrieve a row by a specific column / value
	 *
	 * @since   1.0.0
	 * @throws WP_Error||InvalidArgumentException If the function encounters a specific condition.
	 * @param string $column id of row column.
	 * @param int    $row_id id of table row.
	 * @return  object|null
	 */
	public function get_by( $column, $row_id ) {
		try {
			$column = esc_sql( $column );
			if ( ! $column || ! is_string( $column ) ) {
				throw new InvalidArgumentException( esc_html__( '$column must be a non-empty string', 'at-prefix-at' ) );
			}

			// Check if the column is in the list of valid columns.
			$valid_columns = $this->table_columns;
			if ( ! in_array( $column, $valid_columns ) ) {
				throw new InvalidArgumentException( esc_html__( '$column must be a valid column', 'at-prefix-at' ) );
			}

			$row_id = absint( $row_id );
			if ( ! $row_id ) {
				throw new InvalidArgumentException( esc_html__( '$row_id must be a non-zero integer', 'at-prefix-at' ) );
			}

			/*$column escaped with esc_sql above*/
			$row = $this->wpdb->get_row( $this->wpdb->prepare( "SELECT * FROM $this->table_name WHERE $column = %s LIMIT 1;", $row_id ) );
			return $this->escaping_data( $row );
		} catch ( InvalidArgumentException $e ) {

			error_log( $e->getMessage() );
			return new WP_Error( 'invalid_argument', $e->getMessage() );

		} catch ( Exception $e ) {

			error_log( $e->getMessage() );
			return new WP_Error( 'db_error', $e->getMessage() );

		}
	}

	/**
	 * Retrieve a specific column's value by the primary key
	 *
	 * @since   1.0.0
	 * @throws WP_Error||InvalidArgumentException If the function encounters a specific condition.
	 * @param string $column id of row column.
	 * @param int    $row_id id of table row.
	 * @return  string|object|null
	 */
	public function get_column( $column, $row_id ) {
		try {
			$column = esc_sql( $column );
			if ( ! $column || ! is_string( $column ) ) {
				throw new InvalidArgumentException( esc_html__( '$column must be a non-empty string', 'at-prefix-at' ) );
			}

			// Check if the column is in the list of valid columns.
			$valid_columns = $this->table_columns;
			if ( ! in_array( $column, $valid_columns ) ) {
				throw new InvalidArgumentException( esc_html__( '$column must be a valid column', 'at-prefix-at' ) );
			}

			$row_id = absint( $row_id );
			if ( ! $row_id ) {
				throw new InvalidArgumentException( esc_html__( '$row_id must be a non-zero integer', 'at-prefix-at' ) );
			}

			$value = $this->wpdb->get_var( $this->wpdb->prepare( "SELECT $column FROM $this->table_name WHERE $this->primary_key = %s LIMIT 1;", $row_id ) );
			return absint( $value );
		} catch ( InvalidArgumentException $e ) {

			error_log( $e->getMessage() );
			return new WP_Error( 'invalid_argument', $e->getMessage() );

		} catch ( Exception $e ) {

			error_log( $e->getMessage() );
			return new WP_Error( 'db_error', $e->getMessage() );

		}
	}

	/**
	 * Retrieve a specific column's value by a specific column / value
	 *
	 * @since   1.0.0
	 * @throws WP_Error||InvalidArgumentException If the function encounters a specific condition.
	 * @param string $column id of row column.
	 * @param string $column_where where sql.
	 * @param any    $column_value id of table row.
	 * @return  integer|object|null
	 */
	public function get_column_by( $column, $column_where, $column_value ) {
		try {
			$column = esc_sql( $column );
			if ( ! $column || ! is_string( $column ) ) {
				throw new InvalidArgumentException( esc_html__( '$column must be a non-empty string', 'at-prefix-at' ) );
			}

			$valid_columns = $this->table_columns;
			if ( ! in_array( $column, $valid_columns ) ) {
				throw new InvalidArgumentException( esc_html__( '$column must be a valid column', 'at-prefix-at' ) );
			}

			$column_where = esc_sql( $column_where );
			if ( ! $column_where || ! is_string( $column_where ) ) {
				throw new InvalidArgumentException( esc_html__( '$row_id must be a non-zero integer', 'at-prefix-at' ) );
			}

			if ( ! in_array( $column_where, $valid_columns ) ) {
				throw new InvalidArgumentException( esc_html__( '$column_where must be a valid column', 'at-prefix-at' ) );
			}

			$column_value = esc_sql( $column_value );

			$value = $this->wpdb->get_var( $this->wpdb->prepare( "SELECT $column FROM $this->table_name WHERE $column_where = %s LIMIT 1;", $column_value ) );
			return absint( $value );
		} catch ( InvalidArgumentException $e ) {

			error_log( $e->getMessage() );
			return new WP_Error( 'invalid_argument', $e->getMessage() );

		} catch ( Exception $e ) {

			error_log( $e->getMessage() );
			return new WP_Error( 'db_error', $e->getMessage() );

		}
	}

	/**
	 * Escaping data
	 *
	 * @param object $data column data.
	 * @return object after escaping.
	 * @since 1.0.0
	 */
	public function escaping_data( $data ) {

		$escaped_data = new stdClass();
		foreach ( $this->table_columns as $column => $data_type ) {
			if ( isset( $data->$column ) ) {
				$escaped_value = apply_filters( 'at_escaped_data', null, $column, $data->$column, $data );
				if ( null !== $escaped_value ) {
					$escaped_data[ $column ] = $escaped_value;
				} else {
					switch ( $data_type ) {
						case '%d':
							$escaped_data->$column = intval( $data->$column );
							break;
						case '%f':
							$escaped_data->$column = floatval( $data->$column );
							break;
						case '%s':
							$escaped_data->$column = wp_kses_post( $data->$column );
							break;
						case '%b':
						case '%n':
						case '%%':
						default:
							/*not supported*/
							break;
					}
				}
			}
		}
		return $escaped_data;
	}

	/**
	 * Validate and sanitize data before inserting into the database
	 *
	 * @since   1.0.0
	 * @throws WP_Error||InvalidArgumentException If the function encounters a specific condition.
	 * @param array $data column data.
	 * @return array|WP_Error
	 */
	private function validate_and_sanitize_data( $data ) {
		$data = (array) $data;
		try {
			// Make sure $data is an array.
			if ( ! is_array( $data ) ) {
				throw new InvalidArgumentException( esc_html__( '$data must be an array', 'at-prefix-at' ) );
			}

			// Sanitize and validate each field in the array.
			$sanitized_data = array();
			foreach ( $this->table_columns as $column => $data_type ) {
				if ( isset( $data[ $column ] ) ) {
					$sanitized_value = apply_filters( 'at_validate_and_sanitize_data', null, $column, $data[ $column ], $data );
					if ( null !== $sanitized_data ) {
						$sanitized_data[ $column ] = $sanitized_value;
					} else {
						switch ( $data_type ) {
							case '%d':
								$sanitized_data[ $column ] = intval( $data[ $column ] );
								break;
							case '%f':
								$sanitized_data[ $column ] = floatval( $data[ $column ] );
								break;
							case '%s':
								$sanitized_data[ $column ] = wp_kses_post( $data[ $column ] );
								break;
							case '%b':
							case '%n':
							case '%%':
							default:
								/*not supported*/
								break;
						}
					}
				}
			}

			return $sanitized_data;
		} catch ( InvalidArgumentException $e ) {

			error_log( $e->getMessage() );
			return new WP_Error( 'invalid_argument', $e->getMessage() );

		} catch ( Exception $e ) {

			error_log( $e->getMessage() );
			return new WP_Error( 'validation_error', $e->getMessage() );

		}
	}

	/**
	 * On the unset column add default data
	 *
	 * @param array $data column data.
	 * @return array
	 * @since 1.0.0
	 */
	private function add_unset_key_default_data( $data ) {
		$data = (array) $data;
		foreach ( $this->table_columns_defaults as $column => $value ) {
			if ( ! isset( $data[ $column ] ) ) {
				$data[ $column ] = $value;
			}
		}

		return $data;
	}

	/**
	 * Insert a new row
	 *
	 * @param   array||object   $data   paris of (column => value)
	 * if @param  array assumed it is sanitized data,
	 * else if @param object assumed it is not sanitized and
	 * do sanitization according to the datatype of column
	 * before inserting data to the database table
	 *
	 * @return  int|WP_Error
	 * @since   1.0.0
	 */
	public function insert( $data ) {
		try {
			if ( ! ( is_array( $data ) || is_object( $data ) ) ) {
				throw new InvalidArgumentException( esc_html__( '$data must be an array or object', 'at-prefix-at' ) );
			}
			/*Expected array type data as sanitized data*/
			if ( ! is_array( $data ) ) {
				// Validate and sanitize the data
				$data = $this->validate_and_sanitize_data( $data );

				if ( is_wp_error( $data ) ) {
					throw new InvalidArgumentException( $data->get_error_message() );
				}
			}

			// Insert the data
			$data   = $this->add_unset_key_default_data( $data );
			$result = $this->wpdb->insert( $this->table_name, $data );
			if ( ! $result ) {
				throw new Exception( $this->wpdb->last_error );
			}
			$this->set_last_changed();
			return $this->wpdb->insert_id;
		} catch ( InvalidArgumentException $e ) {

			error_log( $e->getMessage() );
			return new WP_Error( 'invalid_argument', $e->getMessage() );

		} catch ( Exception $e ) {

			error_log( $e->getMessage() );
			return new WP_Error( 'db_error', $e->getMessage() );
		}
	}

	/**
	 * Update a row
	 *
	 * @param int   $row_id   The ID of the row to update
	 * @param array $data     An associative array of data to update (column => value)
	 * @param string $where   Column to update where clause
	 *
	 * if  $data array assumed it is sanitized data,
	 * else if $data object assumed it is not sanitized and
	 * do sanitization according to the datatype of column
	 * before updating data to the database table
	 *
	 * @return int|WP_Error on success row id on failure WP_Error
	 * @since 1.0.0
	 */
	public function update( $row_id, $data, $where = '' ) {
		try {
			// Validate $row_id
			$row_id = absint( $row_id );
			if ( ! $row_id ) {
				throw new InvalidArgumentException( esc_html__( '$row_id must be a non-zero integer', 'at-prefix-at' ) );
			}

			if ( ! ( is_array( $data ) || is_object( $data ) ) ) {
				throw new InvalidArgumentException( esc_html__( '$data must be an array or object', 'at-prefix-at' ) );
			}
			/*Expected array type data as sanitized data*/
			if ( ! is_array( $data ) ) {
				// Validate and sanitize the data
				$data = $this->validate_and_sanitize_data( $data );

				if ( is_wp_error( $data ) ) {
					throw new InvalidArgumentException( $data->get_error_message() );
				}
			}

			// Set the WHERE clause
			if ( empty( $where ) ) {
				$where = $this->primary_key;
			} else {
				// Validate the WHERE clause
				if ( ! in_array( $where, $this->table_columns ) ) {
					throw new InvalidArgumentException( esc_html__( '$where must be a valid column', 'at-prefix-at' ) );
				}
			}

			/*Typecast to array*/
			$data = (array) $data;
			if ( isset( $data[ $this->primary_key ] ) ) {
				unset( $data[ $this->primary_key ] );
			}

			/*Update the data*/
			$result = $this->wpdb->update( $this->table_name, $data, array( $where => $row_id ) );
			if ( $result === false ) {
				throw new Exception( $this->wpdb->last_error );
			}

			$this->set_last_changed();
			return $row_id;
		} catch ( InvalidArgumentException $e ) {

			error_log( $e->getMessage() );
			return new WP_Error( 'invalid_argument', $e->getMessage() );

		} catch ( Exception $e ) {

			error_log( $e->getMessage() );
			return new WP_Error( 'db_error', $e->getMessage() );

		}
	}

	/**
	 * Delete a row
	 *
	 * @param int $row_id The ID of the row to delete
	 * @return int|WP_Error
	 * @since 1.0.0
	 */
	public function delete( $row_id ) {
		try {
			$row_id = absint( $row_id );
			if ( ! $row_id ) {
				throw new InvalidArgumentException( esc_html__( '$row_id must be a non-zero integer', 'at-prefix-at' ) );
			}
			$result = $this->wpdb->delete( $this->table_name, array( $this->primary_key => $row_id ) );
			if ( $result === false ) {
				throw new Exception( $this->wpdb->last_error );
			}

			$this->set_last_changed();
			return $result;
		} catch ( InvalidArgumentException $e ) {
			error_log( $e->getMessage() );

			return new WP_Error( 'invalid_argument', $e->getMessage() );
		} catch ( Exception $e ) {

			error_log( $e->getMessage() );
			return new WP_Error( 'db_error', $e->getMessage() );
		}
	}

	/**
	 * Checks if a data exists by column key
	 *
	 * @since   1.0.0
	 */
	public function exists( $value = '', $field = 'id' ) {

		if ( ! array_key_exists( $field, $this->table_columns ) ) {
			return false;
		}

		return (bool) $this->get_column_by( 'id', $field, $value );

	}

	/**
	 * Check if the given table exists
	 *
	 * @since  1.0.0
	 * @param  string $table The table name
	 * @return bool          If the table name exists
	 */
	public function table_exists( $table ) {

		$table = sanitize_text_field( $table );

		$value = $this->wpdb->get_var( $this->wpdb->prepare( "SHOW TABLES LIKE '%s'", $table ) ) === $table;
		return absint( $value );
	}

	/**
	 * Check if the table was ever installed
	 *
	 * @since  1.0.0
	 * @return bool Returns if the sites table was installed and upgrade routine run
	 */
	public function installed() {
		return $this->table_exists( $this->table_name );
	}


	/**
	 * Alter the table
	 * ->alter_table('ADD','alter_test','date');
	 *
	 * @since   1.0.0
	 */
	public function alter_table( $action, $column_name = '', $data_type = '', $suffix = '', $suffix_column = '' ) {
		try {
			$table = $this->table_name;

			$table_columns = $this->wpdb->get_row( "SELECT * FROM $table", ARRAY_A );
			$sql           = '';
			switch ( $action ) {
				case 'ADD':
					if ( ! isset( $table_columns[ $column_name ] ) ) {
						$sql = "ALTER TABLE $table $action $column_name $data_type $suffix $suffix_column;";
					}
					break;

				case 'DROP ':
				case 'ALTER':
				case 'MODIFY':
					if ( isset( $table_columns[ $column_name ] ) ) {
						$sql = "ALTER TABLE $table $action $column_name $data_type $suffix $suffix_column;";
					}
					break;
			}
			if ( $sql ) {
				$this->wpdb->query( $sql );
				return true;
			} else {
				throw new Exception( esc_html__( 'Invalid ALTER TABLE action', 'at-prefix-at' ) );
			}
		} catch ( Exception $e ) {
			error_log( $e->getMessage() );

			return new WP_Error( 'db_error', $e->getMessage() );
		}
	}

	/**
	 * Create a new table
	 * @param  array $table The table name
	 *
	 * @return  bool|WP_Error
	 * @since   1.0.0
	 */
	public function create_table( $column_defs = array() ) {
		try {
			$charset_collate = $this->wpdb->get_charset_collate();
			if ( empty( $column_defs ) ) {
				foreach ( $this->table_columns as $column => $data_type ) {
					if ( '%d' === $data_type ) {
						$column_defs[] = "$column int(11) unsigned NOT NULL AUTO_INCREMENT";
					} elseif ( '%f' === $data_type ) {
						$column_defs[] = "$column float unsigned NOT NULL";
					} elseif ( '%s' === $data_type ) {
						$column_defs[] = "$column varchar(255) NOT NULL";
					}
				}
				$column_defs[] = "PRIMARY KEY  ($this->primary_key)";
			}
			// Create the SQL statement
			$sql = "CREATE TABLE $this->table_name (" .
				implode( ',', $column_defs ) .
				") $charset_collate;";

			require_once ABSPATH . 'wp-admin/includes/upgrade.php';
			dbDelta( $sql );

			if ( $this->wpdb->last_error ) {
				throw new Exception( $this->wpdb->last_error );
			}

			update_option( $this->table_name . '_db_version', $this->version );

			return true;
		} catch ( InvalidArgumentException $e ) {
			error_log( $e->getMessage() );

			return new WP_Error( 'invalid_argument', $e->getMessage() );
		} catch ( Exception $e ) {

			error_log( $e->getMessage() );
			return new WP_Error( 'db_error', $e->getMessage() );
		}
	}

	/**
	 * Sets the last_changed cache key for topics.
	 *
	 * @since  1.0.0
	 */
	public function set_last_changed() {
		wp_cache_set( 'last_changed', microtime(), $this->cache_group );
	}

	/**
	 * Retrieves the value of the last_changed cache key for topics.
	 *
	 * @since  1.0.0
	 */
	public function get_last_changed() {
		return wp_cache_get_last_changed( $this->cache_group );
	}
}
