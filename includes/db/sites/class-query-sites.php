<?php // phpcs:ignore Class file names should be based on the class name with "class-" prepended.
// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Custom site query class
 *
 * This class is for getting data from with the sites' database table with different sets of queries
 *
 * @package Patterns_Store
 * @subpackage Patterns_Store_Query_Sites
 * @since 1.0.0
 */

/**
 * Everything related to site query.
 *
 * Need to define query_var_defaults, extra parse and where queries specific to site table query,
 * The parent class ATOMIC_WP_CUSTOM_QUERY does the real work
 *
 * @since 1.0.0
 *
 * @see ATOMIC_WP_CUSTOM_QUERY
 */
class Patterns_Store_Query_Sites extends ATOMIC_WP_CUSTOM_QUERY {

	/**
	 * Getting thing started.
	 *
	 * @since 1.0.0
	 * @access public
	 * @param array  $query allowed query as @var query_var_defaults.
	 * @param object $table_sites  object of table class.
	 * @see ATOMIC_WP_CUSTOM_QUERY construct
	 * @return void.
	 */
	public function __construct( $query = array(), $table_sites = null ) {
		if ( ! $table_sites ) {
			$table_sites = patterns_store_table_sites();
		}
		$this->query_var_defaults = array_merge(
			$this->query_var_defaults,
			array(
				'author'         => array(),
				'author_exclude' => array(),
				'created_at'     => array(
					'from' => '',
					'to'   => '',
				),
				'plugin_version' => array(),
			)
		);

		parent::__construct( $query, $table_sites );
	}

	/**
	 * Gets an instance of this object.
	 * Prevents duplicate instances which avoid artefacts and improves performance.
	 *
	 * @static
	 * @access public
	 * @since 1.0.0
	 * @return object
	 */
	public static function get_instance() {
		// Store the instance locally to avoid private static replication.
		static $instance = null;

		// Only run these methods if they haven't been ran previously.
		if ( null === $instance ) {
			$instance = new self();
		}

		// Always return the instance.
		return $instance;
	}

	/**
	 * Retrieves a site from the database
	 *
	 * @since  1.0
	 * @access public
	 * @see parent get_item_by
	 * @param string $field id or other column name.
	 * @param mixed  $value The Font id or other column value.
	 *
	 * @return mixed          Upon success, an object of the site. Upon failure, NULL
	 */
	public function get_site_by( $field = 'id', $value = 0 ) {
		return parent::get_item_by( $field, $value );
	}

	/**
	 * Retrieve sites from the database
	 *
	 * @since  1.0
	 * @access public
	 * @see parent get_items_direct
	 * @param array $args query args parameter see @var query_var_defaults.
	 *
	 * @return mixed          Upon success, an array of objects of the sites. Upon failure, NULL
	 */
	public function get_sites( $args = array() ) {
		return parent::get_items_direct( $args );
	}

	/**
	 * Parse query with sanitization and validation.
	 * Parent parse most of the values, we just added parse for added queries vars.
	 *
	 * @access public
	 * @since  1.0
	 */
	public function parse_query() {
		parent::parse_query();

		if ( ! empty( $this->query_vars['author'] ) ) {
			$this->query_vars['author'] = array_map( 'absint', $this->query_vars['author'] );
		}

		if ( ! empty( $this->query_vars['author_exclude'] ) ) {
			$this->query_vars['author_exclude'] = array_map( 'absint', $this->query_vars['author_exclude'] );
		}

		if ( ! empty( $this->query_vars['created_at'] ) ) {
			if ( ! empty( $this->query_vars['created_at']['from'] ) ) {
				$this->query_vars['created_at']['from'] = sanitize_text_field( $this->query_vars['created_at']['from'] );
			}
			if ( ! empty( $this->query_vars['created_at']['to'] ) ) {
				$this->query_vars['created_at']['to'] = sanitize_text_field( $this->query_vars['created_at']['to'] );
			}
		}

		if ( ! empty( $this->query_vars['updated_at'] ) ) {
			if ( ! empty( $this->query_vars['updated_at']['from'] ) ) {
				$this->query_vars['updated_at']['from'] = sanitize_text_field( $this->query_vars['created_at']['from'] );
			}
			if ( ! empty( $this->query_vars['updated_at']['to'] ) ) {
				$this->query_vars['updated_at']['to'] = sanitize_text_field( $this->query_vars['created_at']['to'] );
			}
		}

		if ( ! empty( $this->query_vars['plugin_version'] ) ) {
			$this->query_vars['plugin_version'] = array_map( 'sanitize_text_field', $this->query_vars['plugin_version'] );
		}
	}

	/**
	 * Constructs the where segment of the SQL request.
	 *
	 * @access protected
	 * @since  1.0
	 *
	 * @return array SQL where segment.
	 */
	public function construct_request_where() {
		$where = parent::construct_request_where();

		if ( strlen( $this->query_vars['search'] ) ) {
			if ( ! empty( $this->query_vars['search_columns'] ) ) {
				$search_columns = array_map( 'sanitize_key', (array) $this->query_vars['search_columns'] );
			} else {
				$search_columns = array( 'title', 'ip_address', 'url', 'notes' );
			}
			$where['search'] = $this->get_search_sql( $this->query_vars['search'], $search_columns );
		}

		if ( ! empty( $this->query_vars['author'] ) ) {
			$authors         = implode( ',', wp_parse_id_list( $this->query_vars['author'] ) );
			$where['author'] = "author IN ( $authors )";
		}

		if ( ! empty( $this->query_vars['author_exclude'] ) ) {
			$authors         = implode( ',', wp_parse_id_list( $this->query_vars['author_exclude'] ) );
			$where['author'] = "author NOT IN ( $authors )";
		}

		if ( ! empty( $this->query_vars['created_at'] ) ) {
			$at_where = '';
			if ( ! empty( $this->query_vars['created_at']['from'] ) ) {
				$at_where = 'created_at >=' . "'" . $this->query_vars['created_at']['from'] . "'";
			}
			if ( ! empty( $this->query_vars['created_at']['to'] ) ) {
				$at_where .= 'AND created_at <=' . "'" . $this->query_vars['created_at']['to'] . "'";
			}
			if ( $at_where ) {
				$where['created_at'] = "$at_where";
			}
		}

		if ( ! empty( $this->query_vars['plugin_version'] ) ) {
			$plugin_version          = implode( ',', wp_parse_list( $this->query_vars['plugin_version'] ) );
			$where['plugin_version'] = "plugin_version IN ( $plugin_version )";
		}

		return $where;
	}
}

if ( ! function_exists( 'patterns_store_query_sites' ) ) {

	/**
	 * Return instance of  Patterns_Store_Query_Sites class
	 *
	 * @since 1.0.0
	 *
	 * @return Patterns_Store_Table_Sites
	 */
	function patterns_store_query_sites() {//phpcs:ignore
		return Patterns_Store_Query_Sites::get_instance();
	}
}
