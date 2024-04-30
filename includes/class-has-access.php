<?php // phpcs:ignore Class file names should be based on the class name with "class-" prepended.
// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}


/**
 * If user has access to the pattern.
 *
 * @link       https://patternswp.com/
 * @since      1.0.0
 *
 * @package    Patterns_Store
 * @subpackage Patterns_Store/has_access
 */

/**
 * If user has access to the pattern.
 *
 * @since      1.0.0
 * @package    Patterns_Store
 * @subpackage Patterns_Store/has_access
 * @author     codersantosh <codersantosh@gmail.com>
 */
class Patterns_Store_Has_Access {

	/**
	 * Get user id from toke and secret using EDD.
	 *
	 * Checks for the user's public key and token against the secret key
	 *
	 * @since 1.0.0
	 *
	 * @uses EDD_API::get_user()
	 * @uses EDD_API::invalid_auth()
	 *
	 * @param array $account  account info.
	 *
	 * @return integer|boolean
	 */
	public function get_verified_user_id( $account ) {

		if ( ! is_array( $account ) || ! isset( $account['token'] ) || ! isset( $account['key'] ) || empty( $account['token'] ) || empty( $account['key'] ) ) {
			return false;
		}

		$edd_api = new EDD_API();

		// Retrieve the user by public API key and ensure they exist.
		$user_id = $edd_api->get_user( $account['key'] );
		if ( ! $user_id ) {
			return false;
		}

		$token  = urldecode( $account['token'] );
		$secret = get_user_meta( $user_id, 'edd_user_secret_key', true );
		$public = urldecode( $account['key'] );

		if ( hash_equals( md5( $secret . $public ), $token ) ) {
			return $user_id;
		} else {
			return false;
		}
	}

	/**
	 * Get users purchased by download id.
	 *
	 * @since 1.0.0
	 *
	 * @param integer $user_id User id.
	 * @param integer $download_id Item id.
	 *
	 * @return array of payments.
	 */
	public function edd_get_users_purchases_by_download_id( $user_id, $download_id ) {
		$user_download_payments = array();
		$payments               = edd_get_users_purchases( $user_id, 100, true, 'complete' );
		if ( $payments ) {
			foreach ( $payments as $payment ) {
						$payment = new EDD_Payment( $payment->ID );
				if ( is_array( $payment->downloads ) ) {
					foreach ( $payment->downloads as $download => $data ) {
						/*Type*/
						if ( $download_id == $data['id'] ) {
							$user_download_payments[] = $payment;
						}
					}
				}
			}
		}

		return $user_download_payments;
	}

	/**
     * TODO
	 * If user hass access to the item, check number of sites too.
	 * if site id is 0, it is request from the our website so no need to check site id.
	 * Need to check all access plan, pattern kits and patterns.
	 * annual and lifetime.
	 *
	 * @since 1.0.0
	 *
	 * @param integer $user_id User id.
	 * @param integer $download_id Item id.
	 * @param integer $site_id Site id.
	 *
	 * @return array with access and message
	 */
	public function purchase_sites_licenses( $user_id, $download_id, $site_id ) {

		$total_license   = 0;
		$total_sites     = 0;
		$is_unlimited    = false;
		$has_user_access = array(
			'has_access' => false,
			'msg'        => __( 'Initial Message', 'patterns-store' ),
			'code'       => 1,
		);
		$all_sites_info  = array();

		$payments = $this->edd_get_users_purchases_by_download_id( $user_id, $download_id );

		if ( $payments ) {
			foreach ( $payments as $payment ) {
				if ( is_array( $payment->downloads ) ) {
					foreach ( $payment->downloads as $download => $data ) {
						if ( ! $data['options']['patterns_store_item_activation_limit'] ) {
							$is_unlimited = $payment->ID;
						} elseif ( ! $is_unlimited ) {
							$total_license = $total_license + absint( $data['options']['patterns_store_item_activation_limit'] );
						}
					}
				}
			}
			if ( ! $site_id ) {
				if ( $is_unlimited || $total_license ) {
					$has_user_access = array(
						'has_access' => true,
						'msg'        => __( 'On site access.', 'patterns-store' ),
						'code'       => 1,
					);
				} else {
					$has_user_access = array(
						'has_access' => false,
						'msg'        => __( 'On site no access.', 'patterns-store' ),
						'code'       => 1,
					);

				}
			} else {
				$current_site_info = array(
					'date'    => current_time( 'timestamp' ),
					'site_id' => $site_id,
				);
				$user_sites_meta   = maybe_unserialize( get_post_meta( $payment->ID, 'patterns_store_purchased_used_sites', true ) );
				if ( is_array( $user_sites_meta ) ) {
					$total_sites    = $total_sites + count( $user_sites_meta );
					$all_sites_info = $user_sites_meta;
				}

				if ( $is_unlimited || $total_license ) {
					$has_user_access = array(
						'has_access' => true,
						'msg'        => __( 'Has unlimited license or total license not used', 'patterns-store' ),
						'code'       => 100,
					);

					/*Just Processed last order*/
					if ( ! $user_sites_meta ) {
						$used_sites_info    = array();
						$used_sites_info [] = $current_site_info;
					} else {
						$used_sites_info = $user_sites_meta;
						if ( ! is_array( $used_sites_info ) ) {
							delete_post_meta( $payment->ID, 'patterns_store_purchased_used_sites', $user_sites_meta );
							$used_sites_info [] = $current_site_info;
						} elseif ( $is_unlimited ) {
							/* Store max 50 sites info for unlimited license */
							if ( count( $used_sites_info ) > 50 ) {
								$used_sites_info = array_slice( $used_sites_info, 50 );
							}

							$is_saved_site = false;
							foreach ( $used_sites_info as $key => $single_info ) {
								if ( $single_info['site_id'] == $current_site_info['site_id'] ) {
									$used_sites_info[ $key ] = $current_site_info;
									$is_saved_site           = true;
									break;
								}
							}
							if ( ! $is_saved_site ) {
								array_unshift( $used_sites_info, $current_site_info );
							}
						} else {
							$is_saved_site = false;
							foreach ( $used_sites_info as $key => $single_info ) {
								if ( $single_info['site_id'] == $current_site_info['site_id'] ) {
									$used_sites_info[ $key ] = $current_site_info;
									$is_saved_site           = true;
									break;
								}
							}
							if ( ! $is_saved_site ) {
								array_unshift( $used_sites_info, $current_site_info );
							}
						}
					}
					update_post_meta( $payment->ID, 'patterns_store_purchased_used_sites', maybe_serialize( $used_sites_info ) );
				} elseif ( $total_sites == $total_license ) {
					$match_site = false;
					foreach ( $all_sites_info as $single_info ) {
						if ( $single_info['site_id'] == $current_site_info['site_id'] ) {
							$has_user_access = array(
								'has_access' => true,
								'msg'        => __( 'You have used all your licenses. Consider upgrading the number of licenses.', 'patterns-store' ),
								'code'       => 101,
							);
							$match_site      = true;
							break;
						}
					}
					if ( ! $match_site ) {
						$has_user_access = array(
							'has_access' => false,
							'msg'        => __( 'You are not allowed to import the template on this site. The most common reason is you have already used all your licenses. Consider upgrading the number of licenses.', 'patterns-store' ),
							'code'       => 2,
						);
					}
				} else {
					$has_user_access = array(
						'has_access' => false,
						'msg'        => __( 'You are not allowed to import the template on this site. The most common reason is you have already used all your licenses. Consider upgrading the number of licenses.', 'patterns-store' ),
						'code'       => 3,
					);
				}
			}
		} else {
			$has_user_access = array(
				'has_access' => false,
				'msg'        => __( 'You dont have any purchase for this item.', 'patterns-store' ),
				'code'       => 4,
			);
		}
		$has_user_access['upgrade'] = get_permalink( $download_id );
		return $has_user_access;
	}


	/**
	 * Check if the user has access to the pattern.
	 *
	 * @param int             $download_id Download ID.
	 * @param WP_REST_Request $request Request object.
	 * @return array Array with message.
	 */
	public function has_access( $download_id = 0, $request = null ) {
		if ( edd_is_free_download( $download_id ) ) {
			return array(
				'has_access' => true,
				'msg'        => __( 'Free item.', 'patterns-store' ),
				'code'       => 99,
			);
		}
		$user    = wp_get_current_user();
		$user_id = 0;
		$site_id = 0;
		if ( isset( $user->ID ) ) {
			$user_id = $user->ID;
		} elseif ( $request->has_param( 'account' ) ) {
			$account = $request->get_param( 'account' );
			if ( isset( $account['site-id'] ) ) {
				$user_id = $this->get_verified_user_id( $account );
				$site_id = absint( $account['site-id'] );
			}
		}

		if ( $user_id ) {
			$user = get_user_by( 'id', $user_id );
			if ( $user ) {
				return $this->purchase_sites_licenses( $user_id, $download_id, $site_id );
			}
		}
		return array(
			'has_access' => false,
			'msg'        => __( 'You do not have account on this site.', 'patterns-store' ),
			'code'       => 5,
		);
	}
}


if ( ! function_exists( 'patterns_store_has_pattern_access' ) ) {
	/**
	 * Check if the user with the email has access to the pattern
	 *
	 * @since 1.0.0
	 *
	 * @param integer         $download_id Download id.
	 * @param WP_REST_Request $request  Request object.
	 * @return array array with message.
	 */
	function patterns_store_has_pattern_access( $download_id = 0, $request = null ) {//phpcs:ignore

		$access_manager = new Patterns_Store_Has_Access();
		return $access_manager->has_access( $download_id, $request );
	}
}
