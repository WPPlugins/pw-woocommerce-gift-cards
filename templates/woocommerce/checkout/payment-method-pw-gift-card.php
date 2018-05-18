<?php

/*
Copyright (C) 2016-2017 Pimwick, LLC

This program is free software; you can redistribute it and/or
modify it under the terms of the GNU General Public License
as published by the Free Software Foundation; either version 2
of the License, or (at your option) any later version.

This program is distributed in the hope that it will be useful,
but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
GNU General Public License for more details.

You should have received a copy of the GNU General Public License
along with this program; if not, write to the Free Software
Foundation, Inc., 51 Franklin Street, Fifth Floor, Boston, MA  02110-1301, USA.
*/

defined( 'ABSPATH' ) or exit;

?>
<form id="pwgc-redeem-gift-card-form">
    <label for="pwgc-redeem-gift-card-number"><?php _e( 'Have a gift card?', 'pw-woocommerce-gift-cards' ); ?></label>
    <div id="pwgc-redeem-error" style="color: red;"></div>
    <input type="text" id="pwgc-redeem-gift-card-number" name="card_number" autocomplete="off" placeholder="<?php esc_html_e( 'Gift card number', 'pw-woocommerce-gift-cards' ); ?>">
    <input type="submit" id="pwgc-redeem-button" data-wait-text="<?php esc_html_e( 'Please wait...', 'pw-woocommerce-gift-cards' ); ?>" style="display: block; margin-bottom: 24px; margin-top: 4px;" value="<?php esc_html_e( 'Apply Gift Card', 'pw-woocommerce-gift-cards' ); ?>">
</form>
<script>
    jQuery(function() {
        jQuery('#pwgc-redeem-gift-card-form').off('submit.pimwick').on('submit.pimwick', function(e) {
            var errorContainer = jQuery('#pwgc-redeem-error');
            var redeemButton = jQuery('#pwgc-redeem-button');
            var cardNumber = jQuery('#pwgc-redeem-gift-card-number');

            errorContainer.text('');
            redeemButton.attr('data-apply-text', redeemButton.attr('value')).attr('value', redeemButton.attr('data-wait-text')).prop('disabled', true);

            jQuery.post(pwgc.ajaxurl, {'action': 'pw-gift-cards-redeem', 'card_number': cardNumber.val(), 'security': pwgc.nonces.apply_gift_card}, function( result ) {
                if (result.success) {
                    // We could hook into the cart's ajax calls, but for now we'll just reload.
                    window.location = window.location.pathname;
                } else {
                    errorContainer.text(result.data.message);
                    redeemButton.attr('value', redeemButton.attr('data-apply-text')).prop('disabled', false);
                    cardNumber.focus();
                }
            }).fail(function(xhr, textStatus, errorThrown) {
                if (errorThrown) {
                    errorContainer.text(errorThrown);
                } else {
                    errorContainer.text('Unknown Error');
                }
                redeemButton.attr('value', redeemButton.attr('data-apply-text')).prop('disabled', false);
                cardNumber.focus();
            });

            e.preventDefault();
            return false;
        });
        jQuery('.pwgc-remove-card').on('click', function(e) {
            var cardNumber = jQuery(this).attr('data-card-number');

            jQuery.post(pwgc.ajaxurl, {'action': 'pw-gift-cards-remove', 'card_number': cardNumber, 'security': pwgc.nonces.remove_card}, function( result ) {
                window.location = window.location.pathname;
            }).fail(function(xhr, textStatus, errorThrown) {
                if (errorThrown) {
                    alert(errorThrown);
                } else {
                    alert('Unknown Error');
                }
                window.location = window.location.pathname;
            });

            e.preventDefault();
            return false;
        });
    });
</script>
