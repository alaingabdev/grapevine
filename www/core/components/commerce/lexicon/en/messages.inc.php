<?php

// Errors / messages for both frontend and manager
$_lang['commerce.error'] = 'Error';
$_lang['commerce.error_not_found'] = 'Not found';
$_lang['commerce.not_found'] = 'Page not Found';
$_lang['commerce.not_found.text'] = 'Oops, the page you requested could not be found. Please use the navigation above to find what you\'re looking for.';
$_lang['commerce.permission_denied'] = 'Permission Denied';
$_lang['commerce.permission_denied.text'] = 'Sorry, you lack the required permission(s) to access "[[+request]]". Please consult your administrator if you need additional permissions.';
$_lang['commerce.required_permission'] = 'Required permission(s)';
$_lang['commerce.order_not_found'] = 'The order with ID [[+id]] could not be loaded. It may not exist, or perhaps it was created in a different mode (Test/Live), which means you need to switch to the different mode before you can view it.';
$_lang['commerce.transaction_not_found'] = 'The transaction with ID [[+id]] could not be loaded. It may not exist, or perhaps it was created in a different mode (Test/Live), which means you need to switch to the different mode before you can view it.';
$_lang['commerce.product_not_found'] = 'The product with ID [[+id]] could not be loaded.';
$_lang['commerce.added_item_to_cart'] = 'Added [[+name]] to your cart.';
$_lang['commerce.added_address_to_order'] = 'Added your [[+type]] to your order.';
$_lang['commerce.updated_order_address'] = 'Updated your [[+type]].';
$_lang['commerce.selected_shipping_method'] = 'Selected the shipping method for your order.';
$_lang['commerce.error_selecting_shipping_method'] = 'Oops, something went wrong selecting the shipping method. Please try again.';
$_lang['commerce.could_not_find_product'] = 'Oops, could not find the requested product to add to your cart.';
$_lang['commerce.product_doesnt_exist'] = 'No product exists with that ID.';
$_lang['commerce.cart_empty'] = 'Please add at least one product to your cart before checking out.';
$_lang['commerce.thank_you_message'] = 'Thank you for your purchase!';
$_lang['commerce.payment_received'] = 'Your [[+name]] payment has been received. Thanks!';
$_lang['commerce.payment_authorized'] = 'Your [[+name]] payment has been authorized and will be charged when your order is ready. Thanks!';
$_lang['commerce.error_creating_transaction'] = 'Something went wrong creating your [[+name]] transaction: [[+message]]';
$_lang['commerce.error_verifying_transaction'] = 'Something went wrong verifying your [[+name]] transaction: [[+message]]';
$_lang['commerce.save_error_creating_transaction'] = 'Unable to initialize the transaction. Please try again later or use a different method.';
$_lang['commerce.payment_exception'] = 'A critical error occurred trying to process your payment. Please try again or use a different payment method.';
$_lang['commerce.error_loading_gateway'] = 'The requested payment gateway could not be loaded.';
$_lang['commerce.error_loading_transaction'] = 'Could not find the transaction to verify. If your payment was successful, your transaction will need to be manually approved. Please contact our customer support. ';
$_lang['commerce.error_cancelling_transaction'] = 'Could not find the transaction to cancel. It may have already been completed or cancelled.';
$_lang['commerce.transaction_cancelled'] = 'The [[+method]] transaction was cancelled.';
$_lang['commerce.transaction_failed'] = 'The [[+method]] transaction could not be completed.';
$_lang['commerce.setting_not_found'] = 'Oops, the system setting that was supposed to get updated does not seem to exist.';
$_lang['commerce.item_price_changed'] = 'The price for "[[+name]]" changed from [[+from]] to [[+to]]';
$_lang['commerce.error_code'] = 'Error Code';
$_lang['commerce.error_data'] = 'Error Data';
$_lang['commerce.redirectUrl'] = 'Payment URL';
$_lang['commerce.redirectMethod'] = 'Redirect Method';
$_lang['commerce.redirectData'] = 'Redirect Data';

// Generic validation
$_lang['commerce.validation.required'] = 'This field is required.';
$_lang['commerce.validation.too_short'] = 'This value is too short.';
$_lang['commerce.validation.too_long'] = 'This value is too long.';
$_lang['commerce.validation.value_not_allowed'] = 'The value is not allowed.';
$_lang['commerce.validation.too_low'] = 'This value is too low.';
$_lang['commerce.validation.too_high'] = 'This value is too high.';
$_lang['commerce.validation.not_a_number'] = 'Expecting a numeric value.';

// Order logs
$_lang['commerce.log.order_created'] = 'Order object created from cart';
$_lang['commerce.log.order_created_manually'] = 'Order object created manually from the admin dashboard';
$_lang['commerce.log.item_quantity_changed'] = 'Changed [[+name]] quantity from [[+quantity_before]] to [[+quantity_after]]';
$_lang['commerce.log.item_added'] = 'Added [[+quantity]]x [[+name]] to cart';
$_lang['commerce.log.item_removed'] = 'Removed item [[+quantity]]x [[+name]] from cart';
$_lang['commerce.log.product_quantity_changed'] = 'Added a product which changed [[+name]] quantity from [[+quantity_before]] to [[+quantity_after]]';
$_lang['commerce.log.product_added'] = 'Added [[+quantity]]x [[+name]] as a product to cart';
$_lang['commerce.log.guest_checkout'] = 'Chose to checkout as guest';
$_lang['commerce.log.address_added'] = 'Added [[+type]] to order';
$_lang['commerce.log.address_modified'] = 'Modified [[+type]]: [[+fields]]';
$_lang['commerce.log.shipping_method_added'] = 'Shipping method set to [[+name]]';
$_lang['commerce.log.initiated_transaction'] = 'Initiated [[+method_name]] transaction with ID [[+transaction]]';
$_lang['commerce.log.failed_transaction'] = '[[+method_name]] transaction #[[+transaction]] failed with message [[+message]]';
$_lang['commerce.log.cancelled_transaction'] = '[[+method_name]] transaction #[[+transaction]] marked as cancelled';
$_lang['commerce.log.completed_transaction'] = 'Completed [[+method_name]] transaction #[[+transaction]]';
$_lang['commerce.log.webhook_failed_getting_lock'] = 'Incoming webhook for transaction #[[+transaction]] failed getting an order lock. The order may already be processing.';
$_lang['commerce.log.order_processing'] = 'Checkout complete, order marked for processing';
$_lang['commerce.log.order_completed'] = 'Order marked as complete';
$_lang['commerce.log.order_cancelled'] = 'Order cancelled';
$_lang['commerce.log.status_change'] = 'Processed order status change "[[+change]]", status changed from [[+old_status_name]] to [[+new_status_name]]';
$_lang['commerce.log.message_sent'] = '[[+type]] sent to [[+recipient]]';
