<?php

$_lang['commerce.add_to_cart'] = 'Add to cart';
$_lang['commerce.cart_header'] = 'You have [[+items]] items in your cart';
$_lang['commerce.cart_header_single'] = 'You have one item in your cart';
$_lang['commerce.cart_summary_header'] = 'You have [[+items]] item(s) in your cart';
$_lang['commerce.cart.product_code'] = 'Product Code';
$_lang['commerce.cart.quantity_suffix'] = 'x';
$_lang['commerce.cart.item.incl_taxes'] = 'incl. [[+tax]] tax';
$_lang['commerce.cart.item.plus_taxes'] = '+ [[+tax]] tax';
$_lang['commerce.cart.item.plus_shipping'] = '+ [[+shipping]] shipping';
$_lang['commerce.cart.item.discount'] = '[[+discount]] discount';
$_lang['commerce.checkout'] = 'Checkout';
$_lang['commerce.cart.totals'] = 'Cart Totals';
$_lang['commerce.cart.no_items_yet'] = 'There are no items in your cart yet.';
$_lang['commerce.cart.continue_shopping'] = 'Continue Shopping';
$_lang['commerce.cart.shipping_information'] = 'Shipping Information';
$_lang['commerce.cart.shipping_to'] = 'Shipping to';
$_lang['commerce.cart.shipping_with_method'] = 'with';
$_lang['commerce.cart.billing_information'] = 'Billing Information';
$_lang['commerce.cart.billing_to'] = 'Billing';
$_lang['commerce.cart.update'] = 'Update Cart';
$_lang['commerce.cart.each'] = 'each'; // Used in cart summary as "5x Product Name, €5 **each**"
$_lang['commerce.cart.remove_product'] = 'Remove product from cart';
$_lang['commerce.cart.empty_your_cart'] = 'Empty Your Cart';
$_lang['commerce.cart.empty_your_cart_msg'] = 'Cart has been emptied. All products removed.';

$_lang['commerce.checkout_summary_header'] = 'You\'re purchasing [[+items]] item(s)';
$_lang['commerce.checkout_address_header'] = 'Enter your address';
$_lang['commerce.checkout_address_confirm'] = 'Confirm Address';
$_lang['commerce.shipping_address'] = 'Shipping Address';
$_lang['commerce.billing_address'] = 'Billing Address';
$_lang['commerce.same_as_shipping'] = 'Same as Shipping Address';
$_lang['commerce.specify_billing_address'] = 'Specify a different Billing Address';
$_lang['commerce.remember_address'] = 'Remember address for next time';
$_lang['commerce.add_new_address'] = 'Add new address';

$_lang['commerce.checkout_shippingmethod_header'] = 'Choose your Shipping Method';
$_lang['commerce.checkout_shippingmethod_confirm'] = 'Confirm Shipping Method';

$_lang['commerce.checkout_payment_header'] = 'Pay your Order';
$_lang['commerce.checkout_payment_summary'] = 'Your order costs a total of <b>[[+total]]</b>. Please choose your preferred payment method below to pay this securely online.';
$_lang['commerce.checkout_payment_confirm'] = 'Make Payment';
$_lang['commerce.checkout_payment_nomethodsavailable'] = 'Uh oh, there are currently no payment methods available for your order. Please contact customer support to discuss your options.';
$_lang['commerce.transaction_pending_summary'] = 'Your order costs a total of <b>[[+total]]</b>. There is a [[+method]] transaction for [[+transaction_total]] currently pending confirmation.';
$_lang['commerce.transaction_pending_refresh_info'] = 'For some payment methods it may take some time for your payment to be confirmed. If you chose such a gateway and have sent the payment, you can check the payment status with the button below. It\'s not necessary to wait, when your order is confirmed we will let you know via email.';
$_lang['commerce.transaction_pending_refresh'] = 'Check Status';
$_lang['commerce.transaction_pending_cancel_info'] = 'If you chose to cancel an off-site payment, click the button below to return to the list of available payment methods.';
$_lang['commerce.transaction_pending_cancel'] = 'Cancel Transaction';
$_lang['commerce.transaction_pending_to_gateway'] = 'Continue payment at [[+method]] &raquo;';
$_lang['commerce.order_confirmed'] = 'Order Confirmed!';
$_lang['commerce.order_complete'] = 'Thank you for your order! Your order number is [[+id]], and you\'ll receive an email confirmation shortly.';
$_lang['commerce.free_order_no_payment_needed'] = 'Your order is free, so no payment is required at this time.';
$_lang['commerce.gateway.cc_form_loading'] = 'Loading secure payment form, this should only take a moment..';

$_lang['commerce.account.welcome_back'] = 'Welcome back';
$_lang['commerce.account.welcome_back.login'] = 'Login to your existing account to checkout faster and to track your purchases.';
$_lang['commerce.account.welcome_back.submit'] = 'Login and checkout';
$_lang['commerce.account.new'] = 'New to [[+name]]?';
$_lang['commerce.account.new.choose'] = 'Welcome! You can choose to checkout as guest, or create an account to track your purchases.';
$_lang['commerce.account.new.account_required'] = 'In order to process your purchase, please create an account first. The account will allow you to track your purchases and to checkout faster in the future.';
$_lang['commerce.account.new.as_guest'] = 'Checkout as guest';
$_lang['commerce.account.new.create_account'] = 'Create an account';
$_lang['commerce.account.remember_me'] = 'Stay logged in';

$_lang['commerce.shipping.multiple_shipments'] = 'Your order contains different types of products that require a different type of delivery. Please choose a shipping method for each of the product types listed below.';
$_lang['commerce.shipping.multiple_shipments.products'] = 'The following products will use this shipping method:';

$_lang['commerce.gateway.mollie.issuer'] = 'Bank';
$_lang['commerce.gateway.mollie.expired'] = 'The payment attempt expired.';
$_lang['commerce.gateway.mollie.number'] = 'Card Number';
$_lang['commerce.gateway.mollie.cvc'] = 'Security Code';
$_lang['commerce.gateway.mollie.expiry_date'] = 'Expiry Date';
$_lang['commerce.gateway.mollie.card_holder'] = 'Card Holder';
$_lang['commerce.gateway.stripe.number'] = 'Card Number';
$_lang['commerce.gateway.stripe.cvc'] = 'Security Code';
$_lang['commerce.gateway.stripe.expiration'] = 'Expiration (MM/YYYY)';
$_lang['commerce.gateway.stripe.cardholder'] = 'Card Holder';
$_lang['commerce.gateway.stripe.err_cardholder'] = 'Please enter the name of the card holder.';

$_lang['checkout.step_cart'] = 'Cart';
$_lang['checkout.step_account'] = 'Account';
$_lang['checkout.step_address'] = 'Address';
$_lang['checkout.step_shipping'] = 'Shipping';
$_lang['checkout.step_payment'] = 'Payment';
$_lang['checkout.step_onepage'] = 'Checkout';
$_lang['checkout.step_thank-you'] = 'Confirmed';
$_lang['commerce.shop_in_testmode'] = '<b>Note:</b> Commerce is currently in test mode. ';

$_lang['commerce.item_removed'] = 'The product has been removed from your cart.';
$_lang['commerce.cart_updated'] = 'Cart has been updated.';
$_lang['commerce.back_to_orders'] = 'Back to orders';
$_lang['commerce.no_orders_yet'] = 'You haven\'t placed any orders yet.';
