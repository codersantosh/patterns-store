<?php // phpcs:ignore Class file names should be based on the class name with "class-" prepended.
// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
/**
 * Custom site table class
 *
 * This class is for interacting with the sites' database table
 *
 * @package Patterns Store
 * @subpackage Patterns_Store_Table_Sites
 * @since 1.0.0
 */

/**
 * Everything related to site table
 *
 * @since 1.0.0
 * @package    Patterns_Store
 * @subpackage Patterns_Store_Table_Sites
 * @author     codersantosh <codersantosh@gmail.com>
 *
 * @see ATOMIC_WP_CUSTOM_TABLE
 */
class Patterns_Store_Table_Sites extends ATOMIC_WP_CUSTOM_TABLE {

	/**
	 * Getting thing started.
	 *
	 * Need to define table name, table columns format, table column default, primary key, table version and cache group,
	 * The parent class ATOMIC_WP_CUSTOM_TABLE does the real work
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @see ATOMIC_WP_CUSTOM_TABLE construct
	 * @return void.
	 */
	public function __construct() {
		parent::__construct();

		global $wpdb;
		$this->table_name = $wpdb->prefix . 'patterns_store_sites';

		$this->table_columns          = array(
			'id'             => '%d',
			'title'          => '%s',
			'url'            => '%s',
			'notes'          => '%s',
			'author'         => '%d',
			'created_at'     => '%s',
			'updated_at'     => '%s',
			'ip_address'     => '%s',
			'is_sticky'      => '%d',
			'status'         => '%s',
			'plugin_version' => '%s',
		);
		$this->table_columns_defaults = array(
			'id'             => 0,
			'title'          => '',
			'url'            => '',
			'notes'          => '',
			'author'         => 0,
			'created_at'     => gmdate( 'Y-m-d H:i:s' ),
			'updated_at'     => gmdate( 'Y-m-d H:i:s' ),
			'ip_address'     => '',
			'is_sticky'      => 0,
			'status'         => 'active',
			'plugin_version' => '1.0.0',
		);

		$this->primary_key = 'id';
		$this->version     = '1.0';
		$this->cache_group = 'patterns-store-sites';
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
	 * Delete a item from table
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @param boolean $id Site row id to delete.
	 * @return boolean
	 */
	public function delete( $id = false ) {

		if ( empty( $id ) ) {
			return false;
		}

		$column = 'id';

		$site = patterns_store_query_sites()->get_site_by( $column, $id );

		if ( $site && $site->id > 0 ) {

			return parent::delete( $site->id );

		} else {
			return false;
		}
	}

	/**
	 * Create db table column defination
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @param array $column_defs column defination.
	 * @return void
	 */
	public function create_table( $column_defs = array() ) {

		if ( empty( $column_defs ) ) {
			foreach ( $this->table_columns as $column => $data_type ) {
				switch ( $column ) {
					case 'id':
						$column_defs[] = "id bigint(20)	unsigned NOT NULL auto_increment COMMENT 'Site id'";
						break;

					case 'title':
						$column_defs[] = "title text NOT NULL default '' COMMENT 'Site name'";
						break;

					case 'url':
						$column_defs[] = "$column varchar(255) NOT NULL default '' COMMENT 'Site URL'";
						break;

					case 'notes':
						$column_defs[] = "$column varchar(255) NOT NULL default '' COMMENT 'Site notes'";
						break;

					case 'author':
						$column_defs[] = "author bigint(20) unsigned NOT NULL default '0' COMMENT 'Author/User id'";
						break;

					case 'created_at':
					case 'updated_at':
						$column_defs[] = "$column datetime NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Date and time when the site was $column'";
						break;

					case 'ip_address':
						$column_defs[] = "$column varchar(255) NOT NULL default '' COMMENT 'Site ip address'";
						break;

					case 'is_sticky':
						$column_defs[] = "is_sticky TINYINT(1) NOT NULL default 0 COMMENT 'Is sticky'";
						break;

					case 'status':
						$column_defs[] = "status varchar(20) NOT NULL default 'active' COMMENT 'Site status'";
						break;

					case 'plugin_version':
						$column_defs[] = "plugin_version varchar(20) NOT NULL DEFAULT 0 COMMENT 'Which version of plugin installed?'";
						break;

				}
			}
		}
		$column_defs[] = 'PRIMARY KEY  (id)';
		$column_defs[] = 'key title (title(10))';
		$column_defs[] = 'key author (author)';
		$column_defs[] = 'KEY created_at (created_at)';
		$column_defs[] = 'key plugin_version (plugin_version)';
		$column_defs[] = 'KEY status (status)';

		parent::create_table( $column_defs );
	}
}

if ( ! function_exists( 'patterns_store_table_sites' ) ) {
	/**
	 * Return instance of  Patterns_Store_Table_Sites class
	 *
	 * @since 1.0.0
	 *
	 * @return Patterns_Store_Table_Sites
	 */
	function patterns_store_table_sites() {//phpcs:ignore
		return Patterns_Store_Table_Sites::get_instance();
	}
}


/* Table sites */
function add_sample_data() {
	$download = edd_get_download( 57 );
	echo '<pre>';

	print_r( get_post_meta( 65, 'edd_variable_prices' ) );

	exit;
	$sample_data = array(
		array(
			'title'          => 'Post 1',
			'url'            => 'https://example.com/post-1',
			'notes'          => 'This is the first post.',
			'author'         => 1,
			'status'         => 'active',
			'plugin_version' => '1.0',
		),
		array(
			'title'          => 'Post 2',
			'url'            => 'https://example.com/post-2',
			'notes'          => 'This is the second post.',
			'author'         => 2,
			'status'         => 'inactive',
			'plugin_version' => '2.0',
		),
		array(
			'title'          => 'Post 3',
			'url'            => 'https://example.com/post-3',
			'notes'          => 'This is the third post.',
			'author'         => 3,
			'status'         => 'active',
			'plugin_version' => '1.5',
		),
		array(
			'title'          => 'Post 4',
			'url'            => 'https://example.com/post-4',
			'notes'          => 'This is the fourth post.',
			'author'         => 4,
			'status'         => 'active',
			'plugin_version' => '1.2',
		),
		array(
			'title'          => 'Post 5',
			'url'            => 'https://example.com/post-5',
			'notes'          => 'This is the fifth post.',
			'author'         => 5,
			'status'         => 'inactive',
			'plugin_version' => '3.0',
		),
		array(
			'title'          => 'Post 6',
			'url'            => 'https://example.com/post-6',
			'notes'          => 'This is the sixth post.',
			'author'         => 6,
			'status'         => 'active',
			'plugin_version' => '2.1',
		),
		array(
			'title'          => 'Post 7',
			'url'            => 'https://example.com/post-7',
			'notes'          => 'This is the seventh post.',
			'author'         => 7,
			'status'         => 'active',
			'plugin_version' => '1.7',
		),
		array(
			'title'          => 'Post 8',
			'url'            => 'https://example.com/post-8',
			'notes'          => 'This is the eighth post.',
			'author'         => 8,
			'status'         => 'inactive',
			'plugin_version' => '2.2',
		),
		array(
			'title'          => 'Post 9',
			'url'            => 'https://example.com/post-9',
			'notes'          => 'This is the ninth post.',
			'author'         => 9,
			'status'         => 'active',
			'plugin_version' => '1.9',
		),
		array(
			'title'          => 'Post 10',
			'url'            => 'https://example.com/post-10',
			'notes'          => 'This is the tenth post.',
			'author'         => 10,
			'status'         => 'inactive',
			'plugin_version' => '3.2',
		),
		array(
			'title'          => 'Post 11',
			'url'            => 'https://example.com/post-11',
			'notes'          => 'This is the eleventh post.',
			'author'         => 11,
			'status'         => 'active',
			'plugin_version' => '2.5',
		),
		array(
			'title'          => 'Post 12',
			'url'            => 'https://example.com/post-12',
			'notes'          => 'This is the twelfth post.',
			'author'         => 12,
			'status'         => 'active',
			'plugin_version' => '1.3',
		),
	);
	foreach ( $sample_data as $data ) {
		echo ( patterns_store_table_sites()->insert( $data ) );
	}
}

// add_action( 'init', 'add_sample_data' );
