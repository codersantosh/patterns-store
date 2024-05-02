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
	 * Get the time period for a variable priced product
	 *
	 * @since  1.0
	 * @return string
	 */
	public function get_period( $price_id, $post_id = null ) {

		$period = 'never';

		$prices = get_post_meta( $post_id, 'edd_variable_prices', true );

		if ( isset( $prices[ $price_id ]['period'] ) ) {
			$period = $prices[ $price_id ]['period'];
		}

		return $period;
	}

	/**
	 * Check if a price is recurring
	 *
	 * @since  1.0
	 * @param integer $download_id Download id.
	 * @param integer $price_id Price id.
	 *
	 * @return bool
	 */
	public function is_price_recurring( $download_id, $price_id ) {

		$prices = get_post_meta( $download_id, 'edd_variable_prices', true );
		$period = $this->get_period( $price_id, $download_id );

		if ( isset( $prices[ $price_id ]['recurring'] ) && 'never' != $period ) {
			return true;
		}

		return false;
	}

	/**
	 * Check if a product is recurring
	 *
	 * @since  1.0
	 *
	 * @param int $download_id Download id.
	 *
	 * @return bool
	 */
	public function is_recurring( $download_id = 0 ) {

		if ( get_post_meta( $download_id, 'edd_recurring', true ) == 'yes' ) {
			return true;
		}

		return false;
	}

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
	 * @param array   $download Download details.
	 *
	 * @return boolean has active payment.
	 */
	private function has_active_payment( $user_id, $download ) {
		$is_variable = isset( $download['options']['price_id'] ) && false !== (int) $download['options']['price_id'] ? true : false;

		if ( $is_variable && edd_has_variable_prices( $download['id'] ) ) {
			$recurring = $this->is_price_recurring( $download['id'], (int) $download['options']['price_id'] );
		} else {
			$recurring = $this->is_recurring( $download['id'] );
		}

		if ( $recurring ) {
			$customer = new EDD_Recurring_Subscriber( $user_id );
			// Check for active subscription.
			if ( $customer->id > 0 && $customer->has_active_product_subscription( $download['id'] ) ) {
				return true;
			}
		} else {
			return true;
		}
		return false;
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
	public function get_users_active_purchases_by_download_id( $user_id, $download_id ) {
		$user_download_payments = array();
		$payments               = edd_get_users_purchases( $user_id, 100, true, 'complete' );

		/* parent id patter kit */
		$patterns_kit = wp_get_post_parent_id( $download_id );

		/* need all access too */
		$setting_data = patterns_store_include()->get_settings();
		$product_data = $setting_data['products'];
		$all_access   = absint( $product_data['allAccess'] );

		if ( $payments ) {
			foreach ( $payments as $payment ) {
				$payment = new EDD_Payment( $payment->ID );
				if ( is_array( $payment->downloads ) ) {
					foreach ( $payment->downloads as $download ) {
						if ( $all_access == $download['id'] ) {//phpcs:ignore
							if ( $this->has_active_payment( $user_id, $download ) ) {
								$user_download_payments['all-access'] = $payment;
							}
						} elseif ( $pattern_kit == $download['id'] ) {
							if ( $this->has_active_payment( $user_id, $download ) ) {
								$user_download_payments['pattern-kit'] = $payment;
							}
						} elseif ( $download_id == $download['id'] ) {
							if ( $this->has_active_payment( $user_id, $download ) ) {
								$user_download_payments['current'] = $payment;
							}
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

		/*
		Get active payment
		Support EDD recurring too.
		*/
		$payments = $this->get_users_active_purchases_by_download_id( $user_id, $download_id );

		if ( $payments ) {
			foreach ( $payments as $payment ) {
				if ( is_array( $payment->downloads ) ) {
					foreach ( $payment->downloads as $download ) {
						if ( ! isset( $download['options']['patterns_store_item_activation_limit'] ) || ! $download['options']['patterns_store_item_activation_limit'] ) {
							$is_unlimited = true;
							break;
						} elseif ( ! $is_unlimited ) {
							$total_license = $total_license + absint( $download['options']['patterns_store_item_activation_limit'] );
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
					'date'    => current_time( 'timestamp' ),//phpcs:ignore
					'site_id' => $site_id,
				);
				$user_sites_meta   = maybe_unserialize( get_post_meta( $payment->ID, 'patterns_store_purchased_used_sites', true ) );
				if ( is_array( $user_sites_meta ) ) {
					$total_sites    = $total_sites + count( $user_sites_meta );
					$all_sites_info = $user_sites_meta;
				}

				/* Unlimited license */
				if ( $is_unlimited || $total_sites < $total_license ) {
					$has_user_access = array(
						'has_access' => true,
						'msg'        => __( 'Has unlimited license or total license not used', 'patterns-store' ),
						'code'       => 100,
					);

					if ( ! $user_sites_meta ) {
						$used_sites_info    = array();
						$used_sites_info [] = $current_site_info;
					} else {
						$used_sites_info = $user_sites_meta;
						if ( ! is_array( $used_sites_info ) ) {
							delete_post_meta( $payment->ID, 'patterns_store_purchased_used_sites', $user_sites_meta );
							$used_sites_info [] = $current_site_info;
						} elseif ( $is_unlimited ) {
							/* Store max 50 sites info for unlimited license. therefore maximum license 50 supported */
							if ( count( $used_sites_info ) > 50 ) {
								$used_sites_info = array_slice( $used_sites_info, 50 );
							}

							$is_saved_site = false;
							foreach ( $used_sites_info as $key => $single_info ) {
								if ( $single_info['site_id'] == $current_site_info['site_id'] ) {//phpcs:ignore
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
								if ( $single_info['site_id'] == $current_site_info['site_id'] ) {//phpcs:ignore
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
				} elseif ( $total_sites >= $total_license ) {
					$match_site = false;
					foreach ( $all_sites_info as $single_info ) {
						if ( $single_info['site_id'] == $current_site_info['site_id'] ) {//phpcs:ignore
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
		return $has_user_access;
	}

	/**
	 * Check if the user has access to the pattern.
	 *
	 * @param int   $download_id Download ID.
	 * @param array $account  account info.
	 * @return array Array with message.
	 */
	public function has_access( $download_id = 0, $account ) {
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
		} elseif ( isset( $account['site-id'] ) ) {
			$user_id = $this->get_verified_user_id( $account );
			$site_id = absint( $account['site-id'] );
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
	 * @param integer $download_id Download id.
	 * @param array   $account  account info.
	 * @return array array with message.
	 */
	function patterns_store_has_pattern_access( $download_id = 0, $account = array() ) {//phpcs:ignore

		$access_manager = new Patterns_Store_Has_Access();
		return $access_manager->has_access( $download_id, $account );
	}
}
