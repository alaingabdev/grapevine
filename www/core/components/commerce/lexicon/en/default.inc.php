<?php
// High level concepts/names
$_lang['commerce'] = 'Commerce';
$_lang['commerce.menu_desc'] = 'Manage your webshop, powered by Commerce.';

// Modes
$_lang['commerce.mode'] = 'Mode';
$_lang['commerce.mode.live'] = 'Live Mode';
$_lang['commerce.mode.test'] = 'Test Mode';
$_lang['commerce.mode.disabled'] = 'Disabled Mode';
$_lang['commerce.mode.disabled.message'] = 'Sorry, this functionality is currently disabled. Please check back again later.';
$_lang['commerce.test'] = 'Test';
$_lang['commerce.test_mode'] = 'Test mode';
$_lang['commerce.live'] = 'Live';
$_lang['commerce.ready_to_launch'] = 'You\'re ready to go live!';
$_lang['commerce.not_ready_to_launch'] = 'There\'s a few things to correct before you can set your shop to live mode.';
$_lang['commerce.set_mode'] = 'Set to Test Mode';
$_lang['commerce.set_to_test'] = 'Set to Test Mode';
$_lang['commerce.set_to_test.success'] = 'Done! Commerce is now set to test mode. Note that while in test mode, you cannot see or export any live data in the dashboard.';
$_lang['commerce.set_to_live'] = 'Set to Live Mode';
$_lang['commerce.set_to_live.success'] = 'Done! Commerce is now set to live mode. Note that your test data is no longer visible in the dashboard or exports. Switch back to test mode if you need to access those.';
$_lang['commerce.set_to_disabled'] = 'Disable Webshop';
$_lang['commerce.set_to_disabled.success'] = 'Done! Commerce is now disabled. This means the cart, checkout and other customer-facing aspects of the shop are not available until you change back to test or live mode.';

// Generic fields
$_lang['commerce.general'] = 'General'; // used for tabs, overview/generic-style first tab usually
$_lang['commerce.properties'] = 'Properties';
$_lang['commerce.customer'] = 'Customer';
$_lang['commerce.status'] = 'Status';
$_lang['commerce.sku'] = 'SKU';
$_lang['commerce.name'] = 'Name';
$_lang['commerce.description'] = 'Description';
$_lang['commerce.price'] = 'Price';
$_lang['commerce.price_cents'] = 'Price (in cents)';
$_lang['commerce.price_percentage'] = 'Price in percentage';
$_lang['commerce.price_type.simple'] = 'Price';
$_lang['commerce.price_type.sale'] = 'Sale Price';
$_lang['commerce.price_type.percentage_sale'] = 'Percentage Sale Price';
$_lang['commerce.price_type.quantity'] = 'Bulk Prices';
$_lang['commerce.price_type.user'] = 'User Price';
$_lang['commerce.price_type.usergroup'] = 'Usergroup Price';
$_lang['commerce.price_type_field.amount'] = 'Price';
$_lang['commerce.price_type_field.discount'] = 'Percentage Discount';
$_lang['commerce.price_type_field.from'] = 'Starts on';
$_lang['commerce.price_type_field.until'] = 'Expires on';
$_lang['commerce.price_type_field.min'] = 'Minimum';
$_lang['commerce.price_type_field.max'] = 'Maximum';
$_lang['commerce.price_type_field.user'] = 'Username';
$_lang['commerce.price_type_field.usergroup'] = 'Usergroup';
$_lang['commerce.price_type_field.label'] = 'Label';
$_lang['commerce.free'] = 'Free';
$_lang['commerce.image'] = 'Image';
$_lang['commerce.image.description'] = 'The primary image for this product, which is shown in the checkout. Additional media can be added to the catalog.';
$_lang['commerce.image.select'] = 'Select'; // This opens the MODX browser
$_lang['commerce.image.url'] = 'Enter URL'; // This prompts the user to enter an image url
$_lang['commerce.image.url.prompt'] = 'Please enter (or paste) the URL to the image you would like to use. This can be a local or remote image.'; // This prompts the user to enter an image url
$_lang['commerce.stock'] = 'In Stock';
$_lang['commerce.stock_infinite'] = 'Infinite Stock?';
$_lang['commerce.stock_infinite.desc'] = 'When enabled, this product is always available and stock management is skipped.';
$_lang['commerce.in_stock'] = '[[+num]] in stock';
$_lang['commerce.out_of_stock'] = 'out of stock';
$_lang['commerce.link'] = 'Link'; // as in URL
$_lang['commerce.comment'] = 'Comment';
$_lang['commerce.barcode'] = 'Barcode';
$_lang['commerce.total_sold'] = 'Total Sold';
$_lang['commerce.quantity'] = 'Quantity';
$_lang['commerce.subtotal'] = 'Subtotal';
$_lang['commerce.total_and_due'] = 'Total (Due)';
$_lang['commerce.total_tax'] = 'Tax Total';
$_lang['commerce.total_shipping'] = 'Shipping Total';
$_lang['commerce.total'] = 'Total';
$_lang['commerce.taxes'] = 'Taxes';
$_lang['commerce.tax_included'] = 'Tax (Included)';
$_lang['commerce.tax_detail_incl'] = '[[+percentage_formatted]] of [[+total_taxed_amount_formatted]]';
$_lang['commerce.tax_detail_excl'] = '[[+percentage_formatted]] over [[+total_taxed_amount_formatted]]';
$_lang['commerce.billing'] = 'Billing';
$_lang['commerce.shipping'] = 'Shipping';
$_lang['commerce.shipping_method'] = 'Shipping Method';
$_lang['commerce.allowed_shipping_methods'] = 'Allowed Shipping Methods';
$_lang['commerce.allowed_shipping_methods_desc'] = 'Restrict using this payment method to specific shipping methods by selecting them in this list. The payment method will not be available for other shipping methods once at least one option is selected. Leave empty to always allow this payment method.';
$_lang['commerce.total_before_tax'] = 'Total Before Tax';
$_lang['commerce.before_tax'] = 'Before Tax';
$_lang['commerce.total_ex_tax'] = 'Total Excluding Tax';
$_lang['commerce.ex_tax'] = 'Excluding Tax';
$_lang['commerce.total_due'] = 'Total Due';
$_lang['commerce.total_quantity'] = 'Total Quantity';
$_lang['commerce.search_by_id'] = 'Find by ID';
$_lang['commerce.search_by_sku'] = 'Find by SKU or Barcode';
$_lang['commerce.search_by_name'] = 'Find by Name';
$_lang['commerce.search_by_address'] = 'Find by Customer/Address';
$_lang['commerce.search_by_delivery_type'] = 'Filter on Delivery Type';
$_lang['commerce.parent'] = 'Parent';
$_lang['commerce.active'] = 'Active';
$_lang['commerce.active_currency'] = 'Enabled for product pricing';
$_lang['commerce.active_currency.description'] = 'When enabled, you can set pricing in this currency when editing products. ';
$_lang['commerce.inactive'] = 'Inactive';
$_lang['commerce.used_for'] = 'Used for';
$_lang['commerce.orders_between'] = 'Allowed for Orders';
$_lang['commerce.and_up'] = 'and up';
$_lang['commerce.up_to'] = 'up to'; // e.g. "_up to_ 5 items in order", maximum
$_lang['commerce.on_specific_products'] = 'on specific products'; // used on discounts/coupons that only apply to specific products
$_lang['commerce.in_contexts'] = 'in context'; // followed by comma separated name of contexts
$_lang['commerce.minimum_order_total'] = 'Min. Order Total';
$_lang['commerce.maximum_order_total'] = 'Max. Order Total';
$_lang['commerce.minimum_order_items'] = 'Min. Order Item Quantity';
$_lang['commerce.maximum_order_items'] = 'Max. Order Item Quantity';
$_lang['commerce.enabled_in'] = 'Enabled In';
$_lang['commerce.enabled_in_live'] = 'Enabled in Live Mode';
$_lang['commerce.enabled_in_test'] = 'Enabled in Test Mode';
$_lang['commerce.allowed_contexts'] = 'Allowed in contexts';
$_lang['commerce.allowed_contexts.desc'] = 'Leave empty to allow in all contexts. When restricting to the "mgr" context, it is only available to be used from the dashboard.';
$_lang['commerce.sortorder'] = 'Order';
$_lang['commerce.discount'] = 'Discount';
$_lang['commerce.discounts'] = 'Discounts';
$_lang['commerce.method'] = 'Method';
$_lang['commerce.method_not_available'] = 'Method Not Available';
$_lang['commerce.reference'] = 'Reference';
$_lang['commerce.reference_incr'] = 'Reference increment';
$_lang['commerce.order_is_draft'] = 'Concept'; // Shown when looking at the order grid for drafts that don't have a reference (order number) yet
$_lang['commerce.amount'] = 'Amount';
$_lang['commerce.fee'] = 'Fee';
$_lang['commerce.item'] = 'Order Item';
$_lang['commerce.items'] = 'Order Items';
$_lang['commerce.items_in_order'] = 'items in order';
$_lang['commerce.id'] = 'ID';
$_lang['commerce.order_id'] = 'Order ID';
$_lang['commerce.customer_summary'] = 'Customer';
$_lang['commerce.date'] = 'Date';
$_lang['commerce.created_on'] = 'Created on';
$_lang['commerce.received_on'] = 'Received on';
$_lang['commerce.last_updated_on'] = 'Last updated on';
$_lang['commerce.created_by'] = 'Created by';
$_lang['commerce.last_updated_by'] = 'Last Updated By';
$_lang['commerce.completed_on'] = 'Completed on';
$_lang['commerce.availability'] = 'Availability';
$_lang['commerce.user'] = 'User';
$_lang['commerce.class_key'] = 'Type';
$_lang['commerce.class_key.description'] = 'The type determines behaviour for the object. Different types may have different configuration, which will appear when you\'ve saved the object and the form reloaded.';
$_lang['commerce.object_saved'] = 'Saved!';
$_lang['commerce.object_deleted'] = 'Record has been deleted!';
$_lang['commerce.object_error_saving'] = 'Could not save the object. Additional information may be found in the MODX Error Log.';
$_lang['commerce.object_error_deleting'] = 'Could not delete the record. Additional information may be found in the MODX Error Log.';
$_lang['commerce.module_error'] = 'Module Error';
$_lang['commerce.module_error.desc'] = '<p><b><i class="red icon icon-warning" aria-label="Warning"></i> Important: The last time this module was initialised, it caused an error.</b> This may indicate the module is not compatible with the current version of Commerce, or that it is not properly registered. It may also be a bug.  The module may not be compatible with the installed version of Commerce, or contains a bug. Because of the error, the module may not be working as expected.</p>
<pre><code>[[+error]]</code></pre>
<br>
<p>More information, including a trace, is available in the error log.</p>';
$_lang['commerce.close'] = 'Close'; // used for buttons to close modal windows
$_lang['commerce.save'] = 'Save'; // used for buttons to submit forms or modal windows
$_lang['commerce.delete'] = 'Delete'; // used for the submit button on delete forms
$_lang['commerce.delete_hard_message'] = 'This will completely delete the record from your database. It cannot be restored.';
$_lang['commerce.delete_soft_message'] = 'This will archive the record. This means it will still be available for reporting and historical purposes, but it will no longer be visible in the dashboard. It cannot be restored from the dashboard.';
$_lang['commerce.none_yet'] = 'None yet.'; // Shown when there are no results. For example in the statuses grid if there are no status changes assigned to a status yet.
$_lang['commerce.removed'] = 'Removed';
$_lang['commerce.removed_on'] = 'Removed on';
$_lang['commerce.removed_by'] = 'Removed by';
$_lang['commerce.item_not_found'] = 'The requested item could not be found.';
$_lang['commerce.email_note'] = 'Email note';
$_lang['commerce.shown_to_customer'] = 'This is shown to the customer during the checkout.';
$_lang['commerce.sent_in_email'] = 'This is included in the email sent to the customer after completing their order, and can include method-specific instructions or thank you messages. It is processed as a Twig template with access to all order information.';
$_lang['commerce.percentage_description'] = 'Percentage with up to 4 decimals (e.g. 2.5 for a 2,5% fee)';
$_lang['commerce.paid'] = 'Paid';
$_lang['commerce.partially_paid'] = 'Partially paid';
$_lang['commerce.unpaid'] = 'Unpaid';
$_lang['commerce.pending'] = 'Pending';
$_lang['commerce.pending_refund'] = 'Pending refund';
$_lang['commerce.authorized'] = 'Authorized';
$_lang['commerce.partially_refunded'] = 'Partially refunded';
$_lang['commerce.refunded'] = 'Refunded';
$_lang['commerce.amount_summary'] = 'Charged <b>[[+amount_charged_formatted]]</b> on <b>[[+amount_authorized_formatted]]</b> authorization<br>Can charge up to <b>[[+amount_chargeable_formatted]]</b>';
$_lang['commerce.amount_authorized_expires'] = 'Authorization expires';
$_lang['commerce.is_expected_address'] = 'This is an unconfirmed address, based on geolocation or previous orders. It may be incorrect.';
$_lang['commerce.no_address_yet'] = 'No customer information is available yet.';
$_lang['commerce.order_details'] = 'Order details';
$_lang['commerce.context'] = 'Context';
$_lang['commerce.view_calculation'] = 'View calculation';
$_lang['commerce.shipment_empty'] = 'There are no products in this shipment.';
$_lang['commerce.translation_placeholder'] = 'Enter your ([[+lang]]) translation here...';

// Generic grid
$_lang['commerce.grid.no_results'] = 'No results found.';
$_lang['commerce.grid.no_results.orders'] = 'No orders found. Try searching for different terms or filtering on a different status.';
$_lang['commerce.limit'] = 'Limit';
$_lang['commerce.actions'] = 'Actions'; // Shown as a menu button on grids
$_lang['commerce.page'] = 'Page';
$_lang['commerce.apply_filter'] = 'Apply Filter';
$_lang['commerce.sort_by'] = 'Click to sort by [[+name]]';
$_lang['commerce.sort_asc'] = 'Sort results in ascending order';
$_lang['commerce.sort_desc'] = 'Sort results in descending order';

// Order-related actions / menus
$_lang['commerce.orders'] = 'Orders';
$_lang['commerce.order_header'] = 'Order #[[+id]]';
$_lang['commerce.order_header_ref'] = 'Order [[+reference]]';
$_lang['commerce.order.view_details'] = 'View Details';
$_lang['commerce.order.quick_view_details'] = 'Quick View Details';
$_lang['commerce.order.item_count'] = '[[+quantity]]&nbsp;items';
$_lang['commerce.order.plus_x_items'] = 'Plus [[+quantity]] other items'; // Used in the dashboard when not all items are shown in the summary
$_lang['commerce.order.overview'] = 'Overview';
$_lang['commerce.order.messages'] = 'Messages';
$_lang['commerce.order.messages_title'] = 'Messages for Order #[[+id]]';
$_lang['commerce.order.send_message'] = 'Send Message';
$_lang['commerce.order.edit_message'] = 'Edit Message';
$_lang['commerce.order_summary'] = 'Order Summary';
$_lang['commerce.order'] = 'Order';
$_lang['commerce.order.create'] = 'Create Order';
$_lang['commerce.order.create.status.description'] = 'Select a status for the order. Orders can only be created with a status in the Draft state.';
$_lang['commerce.order.create.currency.description'] = 'Select a currency for the order. If the preferred currency isn\'t listed, ensure it\'s "Enabled for product pricing" in the configuration tab.';
$_lang['commerce.order.create.user.description'] = 'Select a user to be the customer for the order.';
$_lang['commerce.order.create.shipment.description'] = 'Select the initial type of order shipment.';

$_lang['commerce.order_date'] = 'Order Date';
$_lang['commerce.order_title'] = 'Order #[[+id]]';
$_lang['commerce.status_updated_on'] = 'Status Updated On';
$_lang['commerce.status_updated_by'] = 'Status Updated By';
$_lang['commerce.menu.orders_draft'] = 'Draft';
$_lang['commerce.menu.orders_processing'] = 'Processing';
$_lang['commerce.menu.orders_completed'] = 'Completed';
$_lang['commerce.menu.orders_cancelled'] = 'Cancelled';
$_lang['commerce.menu.orders_unknown'] = 'Unknown';

// Order logs
$_lang['commerce.order.log'] = 'Log';
$_lang['commerce.order.log_title'] = 'Log for Order #[[+id]]';
$_lang['commerce.log.public'] = 'Public?';
$_lang['commerce.log.message'] = 'Log Message';
$_lang['commerce.log.action_by'] = 'Action by';

// Order messages
$_lang['commerce.recipient'] = 'Recipient';
$_lang['commerce.recipient.description'] = 'Who to send the email to. Multiple recipients are supported by separating the email addresses with a comma. When you leave this empty, it will use the email provided on the customer billing address.';
$_lang['commerce.bcc'] = 'BCC';
$_lang['commerce.bcc.description'] = 'Additional email addresses to receive a blank copy of the email. Multiple recipients are supported by separating the email addresses with a comma.';
$_lang['commerce.from'] = 'From';
$_lang['commerce.sent'] = 'Sent';
$_lang['commerce.message_key'] = 'Message Key';
$_lang['commerce.message_key.description'] = 'Optional: Set a unique key here for this type of message. This allows modules that modify emails to recognise which is being sent.';
$_lang['commerce.attach_invoice'] = 'Attach Invoice';
$_lang['commerce.attach_invoice.description'] = 'When enabled, PDF invoice generation is set up properly, and an invoice has been created *before* this message is sent, the invoice will be attached.';
$_lang['commerce.send_async'] = 'Send Asynchronously';
$_lang['commerce.send_async.description'] = 'When enabled, the email will be sent through the Commerce Scheduler in a separate background process. This is recommended for emails triggered by the checkout to avoid a performance penalty. Because the scheduler (cron job) only triggers once a minute, it will take up to a minute longer for emails to arrive when sent. When disabled, or if the scheduler is not configured properly, emails will still be sent synchronously.';
$_lang['commerce.message_was_sent'] = 'Message sent!';
$_lang['commerce.message_error_sending'] = 'There was an error sending the message. Please check your error log for details.';
$_lang['commerce.message_not_found'] = 'The message could not be found, or was already sent.';
$_lang['commerce.content'] = 'Content';
$_lang['commerce.content_description'] = 'The Twig template to use for generating the content. Please refer to the documentation for detailed information on the available data and structures. To include templates from a file, use the extends tag like this: {% extends "path/to/template.twig" %} ';
$_lang['commerce.create_message'] = 'Create Message';
$_lang['commerce.view_message_content'] = 'View Message';
$_lang['commerce.message_not_sent'] = '<em>Not sent.</em>';
$_lang['commerce.message.send_now'] = 'Send message right away';
$_lang['commerce.message.send_now.description'] = 'Uncheck to store the message as a draft, so it can be manually sent at a later time.';
$_lang['commerce.email.subject'] = 'Subject';
$_lang['commerce.email.settings'] = 'Email Settings';
$_lang['commerce.email.settings_description'] = 'When the status change action is executed, a new email message will be scheduled and sent via Order Messages. <a href="https://docs.modmore.com/en/Commerce/v1/Statuses/Email_Action.html" target="_blank">Read more about the Email Action</a>';
$_lang['commerce.comOrderEmailMessage'] = 'E-mail Message';
$_lang['commerce.send_comOrderEmailMessage'] = 'Create E-mail Message';
$_lang['commerce.comOrderInternalMessage'] = 'Internal Note';
$_lang['commerce.send_comOrderInternalMessage'] = 'Create Internal Note';
$_lang['commerce.email.order_rcvd.header'] = 'Thank you for your order!';
$_lang['commerce.email.order_rcvd.subject'] = 'Thanks for your order at [[+name]] (Order [[+id]])';
$_lang['commerce.email.order_rcvd.preheader'] = 'We\'ve received your order at [[+name]] with reference [[+id]].';
$_lang['commerce.email.order_rcvd.hello'] = 'Hi [[+name]],';
$_lang['commerce.email.order_rcvd.received'] = 'We\'ve received your order at [[+name]] with reference <b>[[+id]]</b>. A summary of your order is included below.';
$_lang['commerce.email.order_rcvd.footnote'] = 'When your order is on its way, we\'ll send you an email.';

$_lang['commerce.email.order_rcvdmerch.header'] = 'New Order [[+id]] by [[+name]]';
$_lang['commerce.email.order_rcvdmerch.subject'] = 'New Order [[+id]] at [[+site_name]] by [[+name]]';
$_lang['commerce.email.order_rcvdmerch.preheader'] = 'New order received from [[+name]] at [[+site_name]].';
$_lang['commerce.email.order_rcvdmerch.received'] = '[[+name]] has placed a new order at [[+site_name]] for a total of [[+total]]. The order details are included below.';
$_lang['commerce.email.order_rcvdmerch.view_order_in_manager'] = 'View & manage this order in your dashboard.';

$_lang['commerce.email.order_created.header'] = 'A new order has been created for you.';
$_lang['commerce.email.order_created.subject'] = 'New Order Created - Confirmation and Payment Requested';
$_lang['commerce.email.order_created.preheader'] = 'New Order Created - Payment Requested';
$_lang['commerce.email.order_created.hello'] = 'Hi [[+name]],';
$_lang['commerce.email.order_created.request_payment'] = 'The order details are included below. After confirming that everything is correct, you can <a href="[[+payment_url]]" target="_blank" rel="noopener">pay for the order</a>.';

$_lang['commerce.email.shipping.subject'] = 'Your [[+name]] order is on its way! ([[+id]])';
$_lang['commerce.email.shipping.preheader'] = 'Your order at [[+name]] has been prepared and is ready to ship.';
$_lang['commerce.email.shipping.header'] = 'Your order is on its way!';
$_lang['commerce.email.shipping.hello'] = 'Hi [[+name]],';
$_lang['commerce.email.shipping.onitsway'] = 'Your order <b>[[+id]]</b> is on its way! We\'ve packed it up, and will hand it over to the shipping provider shortly.';
$_lang['commerce.email.shipping.tracking_reference'] = 'Tracking reference: [[+reference]]';
$_lang['commerce.email.shipping.tracking_link'] = 'Track your order';
$_lang['commerce.email.shipping.footnote'] = 'If you\'re unhappy with your purchase, please contact our customer support so we can make it right.';

$_lang['commerce.send_comOrderTemplatedEmailMessage'] = 'Create Formatted E-mail Message';
$_lang['commerce.comOrderTemplatedEmailMessage'] = 'Formatted E-mail Message';
$_lang['commerce.templatedmessage.content_description'] = 'The content for the email. This will automatically be wrapped inside your email template. Linebreaks and links are automatically converted.';
$_lang['commerce.templatedmessage.markdown'] = 'Using Markdown';
$_lang['commerce.templatedmessage.markdown_tips'] = '<p>For advanced formatting, you may use Markdown syntax in the message content. Markdown lets you use special characters to apply formatting.</p>
<ul class="c ui list">
    <li>For <em>italic text</em>, wrap the text with underscores: <code>_my text_</code></li>
    <li>For <b>bold text</b>, wrap the text with asterix: <code>*bold text*</code></li>
    <li>For <a href="#">links</a>, you can either include the link which is automatically made clickable, or you can use the advanced syntax to set the link text: <code style="white-space: nowrap">[link text](https://page.to/link/to)</code></li>
</ul>
<p><a href="https://www.markdownguide.org/basic-syntax/" target="_blank" rel="noopener">Learn more about Markdown syntax</a></p>';

// Products
$_lang['commerce.product'] = 'Product';
$_lang['commerce.product_title'] = 'Product [[+sku]]';
$_lang['commerce.product.order_items'] = 'Orders with this Product';
$_lang['commerce.product.overview'] = 'Overview';
$_lang['commerce.products'] = 'Products';
$_lang['commerce.all_products'] = 'All Products';
$_lang['commerce.bundle_products'] = 'Bundles';
$_lang['commerce.product_summary'] = 'Product Summary';
$_lang['commerce.target'] = 'Target';
$_lang['commerce.orderitem.add'] = 'Add Order Item';
$_lang['commerce.orderitem.edit'] = 'Edit Order Item';
$_lang['commerce.orderitem.delete'] = 'Remove Order Item';
$_lang['commerce.orderitem.unlink_warning'] = 'Unlinking Product';
$_lang['commerce.orderitem.unlink_warning_desc'] = 'This order item is currently linked to a product. Editing this form directly will unlink it.';
$_lang['commerce.product.add'] = 'Add Product';
$_lang['commerce.product.edit'] = 'Edit Product';
$_lang['commerce.product.update'] = 'Update Product';
$_lang['commerce.product.duplicate'] = 'Duplicate Product';
$_lang['commerce.product.duplicate_failed'] = 'An error occurred trying to duplicate the original product.';
$_lang['commerce.product.view_details'] = 'View Product Details';
$_lang['commerce.product.view'] = 'View Product';
$_lang['commerce.product.select'] = 'Select Product';
$_lang['commerce.product.edit_in_catalog'] = 'Edit in Catalog';
$_lang['commerce.product.sold_count'] = '[[+quantity]]&nbsp;items';
$_lang['commerce.product.delete'] = 'Delete Product';
$_lang['commerce.product.delete_named'] = 'Delete Product "[[+name]]" ([[+sku]], #[[+id]])';
$_lang['commerce.product.not_found'] = 'The requested product could not be found.';
$_lang['commerce.resourceproduct.target'] = 'Resource ID';
$_lang['commerce.resourceproduct.target_desc'] = 'The ID of the Resource object that this product retrieves its information from. The product SKU, Name, Description and Price are automatically retrieved when the product is added to the cart, or the product record is saved.';
$_lang['commerce.comProduct'] = 'Product';
$_lang['commerce.add_comProduct'] = 'Add Product';
$_lang['commerce.comResourceProduct'] = 'Resource Product';
$_lang['commerce.add_comResourceProduct'] = 'Add Resource Product';
$_lang['commerce.comProductBundle'] = 'Product Bundle';
$_lang['commerce.add_comProductBundle'] = 'Add Product Bundle';
$_lang['commerce.comProductMatrixProduct'] = 'Product in a Product Matrix';

// Dashboard
$_lang['commerce.dashboard'] = 'Dashboard';
$_lang['commerce.last_5_orders'] = 'Last 5 Orders';
$_lang['commerce.latest_orders'] = 'Latest Orders';
$_lang['commerce.top_5_products'] = 'Top 5 Products';
$_lang['commerce.top_products_revenue'] = 'Top Products by Revenue';
$_lang['commerce.top_products_sales_count'] = 'Top Products by Sales Count';

// Payment methods
$_lang['commerce.payment_method'] = 'Payment Method';
$_lang['commerce.add_payment_method'] = 'Add a Payment Method';
$_lang['commerce.new_payment_method'] = 'New Payment Method';
$_lang['commerce.edit_payment_method'] = 'Edit Payment Method';
$_lang['commerce.delete_payment_method'] = 'Delete Payment Method';
$_lang['commerce.delete_payment_method_named'] = 'Delete Payment Method "[[+name]]" (#[[+id]])';
$_lang['commerce.comPaymentMethod'] = 'Standard Payment Method';
$_lang['commerce.gateway'] = 'Gateway';
$_lang['commerce.paid_with'] = 'Paid with';
$_lang['commerce.class'] = 'Class';

// Statuses
$_lang['commerce.color'] = 'Color';
$_lang['commerce.add_status'] = 'Add a Status';
$_lang['commerce.edit_status'] = 'Edit Status';
$_lang['commerce.new_status'] = 'New Status';
$_lang['commerce.delete_status'] = 'Delete Status';
$_lang['commerce.delete_status_named'] = 'Delete Status "[[+name]]" (#[[+id]])';
$_lang['commerce.state'] = 'Order State';
$_lang['commerce.state_new'] = 'Draft';
$_lang['commerce.state_draft'] = 'Draft';
$_lang['commerce.state_processing'] = 'Processing';
$_lang['commerce.state_completed'] = 'Completed';
$_lang['commerce.state_cancelled'] = 'Cancelled';
$_lang['commerce.state_refunded'] = 'Refunded';
$_lang['commerce.status_label'] = 'Status Label';
$_lang['commerce.status_set_default_draft'] = 'Set as new order status';
$_lang['commerce.status_set_default_draft.wrong_state'] = 'The provided status is not set to the draft state.';
$_lang['commerce.status_set_default_draft.updated'] = 'Status <b>[[+status]]</b> is now set as the default draft status. New orders created during the checkout will now hold this status until payment is received.';
$_lang['commerce.status_is_default_draft'] = 'Used for new customer orders';
$_lang['commerce.status_change_is_paid_default'] = 'Processed when a customer completes an order';
$_lang['commerce.set_paid_change'] = 'Use when a customer completes an order';
$_lang['commerce.set_paid_change.wrong_source'] = 'Could not set the default status change for paid orders, because the provided status change does not originate from the new order status.';
$_lang['commerce.set_paid_change.updated'] = 'Updated the default paid status change to <b>[[+change]]</b>. When new orders are paid, this status change will be executed.';
// Status
$_lang['commerce.status_not_found'] = 'Status not found.';
$_lang['commerce.status.name_description'] = 'Name shown in the merchant dashboard and to the customer.';
$_lang['commerce.status.color_description'] = 'The color this status will show up as in the merchant dashboard. Specify a hexadecimal color code, such as #DDD or #ff9900.';
$_lang['commerce.status.color_error'] = 'The color should be in hexadecimal format.';
$_lang['commerce.status.state_description'] = 'The state determines the type of order, which affects the possible changes and actions that can be performed on it. For most statuses, this will need to be Processing or Completed.';
// Status Change
$_lang['commerce.statuschange'] = 'Status Change';
$_lang['commerce.statuschanges'] = 'Status Changes';
$_lang['commerce.change_not_found'] = 'Status Change not found.';
$_lang['commerce.change_status'] = 'Change Status: ';
$_lang['commerce.status_changed'] = 'The order status has been updated from [[+from]] to [[+to]].';
$_lang['commerce.status_not_changed_error'] = 'Uh oh, something went wrong changing the order status.';
$_lang['commerce.statuschange.notavailable'] = 'The requested status change was not found, or is not available for this order. Perhaps the order status was already updated.';
$_lang['commerce.status.add_change'] = 'Add Status Change';
$_lang['commerce.statuschange.manage'] = 'Manage Status Change and Actions';
$_lang['commerce.statuschange.edit'] = 'Edit Status Change';
$_lang['commerce.statuschange.delete'] = 'Delete Status Change';
$_lang['commerce.delete_statuschange_named'] = 'Delete Status Change "[[+name]]" (#[[+id]])';
$_lang['commerce.status.add_change_title'] = 'Add Status Change from [[+source]]';
$_lang['commerce.statuschange.name_description'] = 'The name is shown in the merchant dashboard when viewing an order that is in the source status.';
$_lang['commerce.statuschange.target'] = 'Target Status';
$_lang['commerce.statuschange.target_description'] = 'When the status change and its actions have been executed, this is the status the order will be placed in.';
$_lang['commerce.statuschange.source'] = 'Source Status';
$_lang['commerce.statuschange.source_description'] = 'The initial status that you can fire this status change from.';
$_lang['commerce.statuschangeaction'] = 'Status Change Action';
$_lang['commerce.statuschangeactions'] = 'Status Change Actions';
$_lang['commerce.statuschangeaction.add'] = 'Add Status Change Action';
$_lang['commerce.statuschangeaction.edit'] = 'Edit Status Change Action';
$_lang['commerce.statuschangeaction.delete'] = 'Delete Status Change Action';
$_lang['commerce.delete_statuschangeaction_named'] = 'Delete Status Change Action "[[+name]]" (#[[+id]])';
$_lang['commerce.comStatusChangeActionEmail'] = 'Send an Email';
$_lang['commerce.add_comStatusChangeActionEmail'] = 'Send an Email';
$_lang['commerce.comStatusChangeActionEvent'] = 'Trigger Event';
$_lang['commerce.comStatusChangeActionCaptureTransactions'] = 'Capture authorized transactions';
$_lang['commerce.add_comStatusChangeActionCaptureTransactions'] = 'Capture authorized transactions';
$_lang['commerce.event_name'] = 'Event Name';
$_lang['commerce.event_name.description'] = 'The string representation (constants not supported) for the event to fire. This should be sufficiently unique and should NOT be a core event to ensure modules work as expected.';
$_lang['commerce.add_comStatusChangeActionEvent'] = 'Add Event Trigger Action';
$_lang['commerce.comStatusChangeActionInvoice'] = 'Create PDF Invoice';
$_lang['commerce.add_comStatusChangeActionInvoice'] = 'Create PDF Invoice';
$_lang['commerce.comStatusChangeActionWebhook'] = 'Send Webhook';
$_lang['commerce.add_comStatusChangeActionWebhook'] = 'Send Webhook';
$_lang['commerce.webhook.url'] = 'Target URL';
$_lang['commerce.webhook.method'] = 'Request Method';
$_lang['commerce.webhook.include_order'] = 'Include order details';
$_lang['commerce.webhook.include_order_desc'] = 'When enabled, the webhook content type will be set to application/json and a JSON body will be submitted with all primary order information.';
$_lang['commerce.webhook.include_order_items'] = 'Include order items';
$_lang['commerce.webhook.include_order_items_desc'] = 'Include information about the purchased items, including tax rows and basic product information.';
$_lang['commerce.webhook.include_addresses'] = 'Include addresses';
$_lang['commerce.webhook.include_addresses_desc'] = 'Include both the billing and shipping address in the webhook request. If the user used the same address for both billing and shipping, both will be included in the data to make for an easier implementation on the receiving end.';
$_lang['commerce.webhook.include_transactions'] = 'Include transactions';
$_lang['commerce.webhook.include_transactions_desc'] = 'Include authorized and completed transactions, and the associated payment method, in the webhook data.';
$_lang['commerce.webhook.include_shipments'] = 'Include shipping methods';
$_lang['commerce.webhook.include_shipments_desc'] = 'Include shipments and their assigned shipping method in the webhook data.';
$_lang['commerce.webhook.log_response'] = 'Log webhook response';
$_lang['commerce.webhook.log_response_desc'] = 'Enable to send a copy of the webhook response to the MODX error log. Useful when debugging a problem with the webhook. If the webhook receives a non-200 status code, it will always log that to the error log.';
$_lang['commerce.webhook.test_order'] = 'Send test request';
$_lang['commerce.webhook.test_order_desc'] = 'Select a recent order to trigger a webhook request for. Will be sent when saving the action.';

//Batch Actions
$_lang['commerce.batch_action.change_status'] = 'Change Status';
$_lang['commerce.batch_action.status.change'] = 'Batch Status Change';
$_lang['commerce.batch_action.status.not_changed_error'] = 'Changing status for order #[[+order_id]] from [[+from]] to [[+to]] failed!';
$_lang['commerce.batch_action.status.from'] = 'From';
$_lang['commerce.batch_action.status.to'] = 'To';
$_lang['commerce.batch_action.status.current'] = 'Current';
$_lang['commerce.batch_action.message'] = 'Message';
$_lang['commerce.batch_action.success'] = 'Success';
$_lang['commerce.batch_action.failure'] = 'Failure!';
$_lang['commerce.batch_action.status.none_available'] = 'No status changes available.';
$_lang['commerce.batch_action.status.none_selected'] = 'No status changes found. Please select orders with an available status change and try again.';

// Taxes
$_lang['commerce.tax'] = 'Tax';
$_lang['commerce.vat'] = 'VAT';
$_lang['commerce.tax_collected'] = 'Tax Collected';
$_lang['commerce.tax_rate'] = 'Tax Rate';
$_lang['commerce.tax_rate_key'] = 'Rate Key';
$_lang['commerce.tax_rate_percentage'] = 'Percentage';
$_lang['commerce.tax_rates'] = 'Tax Rates';
$_lang['commerce.tax_rates_intro'] = 'Modules are primarily responsible for the different Tax Rates used in Commerce. They manage their own tax rates and when to apply them. This section serves as a way to view the tax rates and their internal keys.';
$_lang['commerce.add_tax_rate'] = 'Add Tax Rate';
$_lang['commerce.edit_tax_rate'] = 'Edit Tax Rate';
$_lang['commerce.taxed_amount'] = 'Taxed Amount'; // The amount that the tax was calculated over, i.e. the base amount
$_lang['commerce.tax_amount'] = 'Tax Amount'; // The amount of tax collected
$_lang['commerce.percentage'] = 'Percentage';
$_lang['commerce.is_inclusive'] = 'Tax Inclusive'; // Boolean yes/no if the tax was added on top of the base amount, or if it was calculated as a part of it

$_lang['commerce.tax_group'] = 'Tax Group'; // Tax groups are a type of tax category. They are assigned to a product, and contain Tax Rules that dynamically determine the tax rate to be charged.
$_lang['commerce.tax_groups'] = 'Tax Groups';
$_lang['commerce.number_of_rules'] = '# of Rules'; // the count of tax rules assigned to a tax group
$_lang['commerce.add_tax_group'] = 'Add Tax Group';
$_lang['commerce.edit_tax_group'] = 'Edit Tax Group';
$_lang['commerce.delete_tax_group'] = 'Delete Tax Group';
$_lang['commerce.delete_tax_group_named'] = 'Delete Tax Group "[[+name]]" (#[[+id]])';
$_lang['commerce.set_default_tax_group'] = 'Set as default tax group';
$_lang['commerce.set_default_tax_group.updated'] = 'The default tax group has been set to [[+tax_group]]!';
$_lang['commerce.tax_group_not_found'] = 'The requested Tax Group could not be found.';
$_lang['commerce.manage_tax_rules'] = 'Manage Tax Rules';
$_lang['commerce.tax_rules'] = 'Tax Rules';
$_lang['commerce.priority'] = 'Priority';
$_lang['commerce.condition'] = 'Condition';
$_lang['commerce.condition_field'] = 'Field name';
$_lang['commerce.condition_value'] = 'Value';
$_lang['commerce.conditions'] = 'Conditions';
$_lang['commerce.conditions.desc'] = 'The conditions for this rule to be used. All listed conditions must be true, or the next rule will be used instead. For the field name, you can optionally prefix with "shipping_address.", "billing_address.", or "order." to target specific data. You can also target custom properties with a "properties." prefix, and combine them like "shipping_address.properties.". Custom order fields can be accessed with a "order_field." prefix. Without any prefixes, the condition will first check for a matching field in the order, then the billing address, and finally the expected address.';
$_lang['commerce.rate_provider'] = 'Rate Provider'; // The Rate Provider is an entity that handles determining the actual tax rate. Each rule in a group is assigned to a tax provider, such as EU VAT, TaxJar or Manual. While the tax rules determine when a rate provider is called (and with what options), the rate provider is the place where the actual tax percentage is determined.
$_lang['commerce.rate_provider_options'] = 'Rate Provider Options';
$_lang['commerce.rate_provider.manual'] = 'Manual Tax Rate';
$_lang['commerce.rate_provider.euvat'] = 'European Union VAT Rates';
$_lang['commerce.rate_provider.taxjar'] = 'US Sales Tax (via TaxJar)';
$_lang['commerce.add_tax_rule'] = 'Add Tax Rule';
$_lang['commerce.edit_tax_rule'] = 'Edit Tax Rule';
$_lang['commerce.delete_tax_rule'] = 'Delete Tax Rule';
$_lang['commerce.delete_tax_rule_named'] = 'Delete Tax Rule #[[+id]]';

$_lang['commerce.condition.always'] = 'Always';
$_lang['commerce.condition.never'] = 'Never';
$_lang['commerce.condition.equals'] = 'equals';
$_lang['commerce.condition.not_equals'] = 'doesn\'t equal';
$_lang['commerce.condition.in'] = 'is in';
$_lang['commerce.condition.not_in'] = 'is not in';
$_lang['commerce.condition.empty'] = 'is empty';
$_lang['commerce.condition.not_empty'] = 'is not empty';
$_lang['commerce.condition.greater_than'] = 'is greater than';
$_lang['commerce.condition.less_than'] = 'is less than';
$_lang['commerce.condition.in_european_union'] = 'is in the European Union';
$_lang['commerce.condition.not_in_european_union'] = 'is not in the European Union';

// Transactions
$_lang['commerce.manual_transaction'] = 'Manual transaction';
$_lang['commerce.add_manual_transaction'] = 'Add Manual Transaction';
$_lang['commerce.add_manual_transaction.description'] = 'When creating a manual transaction, Commerce does not automatically transfer any money. Use this if you have refunded (part of) an order, or have issued an invoice in external systems. The order status will not be automatically changed. The order payment status (refund due, paid, or unpaid) will be updated after creating or updating a transaction.';
$_lang['commerce.capture_transaction'] = 'Capture transaction';
$_lang['commerce.capture_transaction.description'] = 'Charge a prior authorization made for this transaction. This will request the payment provider to transfer the funds to your account. ';
$_lang['commerce.capture_amount'] = 'Capture Amount';
$_lang['commerce.capture_amount.description'] = 'The amount to capture for this transaction. Typically, this may be a bit more than the original authorization depending on the payment provider.';
$_lang['commerce.capture_note'] = 'Note';
$_lang['commerce.capture_note.description'] = 'A private description of this charge, which will be stored in the transaction log for future reference. It does not appear on the customers\' statement.';
$_lang['commerce.edit_transaction'] = 'Edit transaction';
$_lang['commerce.transaction'] = 'Transaction';
$_lang['commerce.transactions'] = 'Transactions';
$_lang['commerce.transaction_status.0'] = 'Unknown';
$_lang['commerce.transaction_status.1'] = 'Failed';
$_lang['commerce.transaction_status.2'] = 'Cancelled';
$_lang['commerce.transaction_status.3'] = 'New';
$_lang['commerce.transaction_status.4'] = 'Processing';
$_lang['commerce.transaction_status.5'] = 'Completed';
$_lang['commerce.transaction_status.6'] = 'Authorized';
$_lang['commerce.transaction_description'] = 'Order [[+order]] at [[+site_name]]';
$_lang['commerce.transaction_fee'] = 'Transaction Fee';
$_lang['commerce.view_transaction'] = 'View transaction details';
$_lang['commerce.view_transaction_log'] = 'View transaction log';
$_lang['commerce.transaction_gateway_information'] = 'Payment Method Details';
$_lang['commerce.transactionlog.source'] = 'Source';
$_lang['commerce.transactionlog.source_checkout'] = 'Checkout';
$_lang['commerce.transactionlog.source_webhook'] = 'Webhook';
$_lang['commerce.transactionlog.source_gateway'] = 'Gateway';
$_lang['commerce.transactionlog.source_internal'] = 'Internal';
$_lang['commerce.transactionlog.source_dashboard'] = 'Dashboard';

// Menus
$_lang['commerce.menu.configuration'] = 'Configuration';
$_lang['commerce.menu.configuration_general'] = 'General';
$_lang['commerce.menu.configuration_statuses'] = 'Statuses';
$_lang['commerce.menu.configuration_payment_methods'] = 'Payment Methods';
$_lang['commerce.menu.configuration_shipping_methods'] = 'Shipping Methods';
$_lang['commerce.menu.configuration_modules'] = 'Modules';
$_lang['commerce.menu.about'] = 'About Commerce';
$_lang['commerce.menu.data_sharing'] = 'Data Sharing';
$_lang['commerce.data_sharing.information'] = '<p>In order to understand how Commerce is used, (technical) data is collected from your shop and shared with modmore. You can choose how much (or little) data is collected by adjusting the <b>commerce.data_consent</b> system setting.</p>
<p>Collected data is associated with the license, making it possible for the modmore team to identify what functionality you use. This information may be used in support, and also to reach out to customers who use specific features. We only store the last data, and calculate aggregate values nightly (e.g. "ModuleFoo is used on X of Y sites sharing module data").</p>
 <p>Per-site data is treated confidentially, while non-identifiable aggregated data may be shared. For example, if you allow order counts to be shared, that may be used to publicly say "Commerce processed [total-sum-of-all-sites] orders this month". But we wont say "Your Shop processed [your-total-orders] orders this month", unless you give specific and upfront permission for us to do so in writing.</p>
<p><b>The data consent level is set to [[+level]]</b>. The default value is 10.</p>
<p>At the following levels the mentioned data is collected:</p>
<ul class="c ui list">
    <li>The consent level and shop mode are always collected.</li>
    <li>At level 3+, basic configuration, such as theme, tax_calculation, and checkout options, and currencies</li>
    <li>At level 5+, the name/type of enabled modules, payment gateways and shipping methods</li>
    <li>At level 7+, the status workflow including status changes and actions</li>
    <li>At level 10+, catalog integration type (i.e. what TV types are used)</li>
    <li>At level 15+, product counts by (technical) product type</li>
    <li>At level 20+, total number of processed/completed orders (all-time, 1 year, and 1 month) </li>
    <li>At level 25+, order revenue totals (all-time, 1 year, and 1 month) per currency</li>
</ul>
<p>We <b>never</b> collect any personal information about your customers.</p>
<h3 class="ui header">Collected Data</h3>
<p>Below you\'ll find the exact information that is collected based on the current configuration.</p>';

// About commerce
$_lang['commerce.about.l1'] = 'Commerce is a powerful MODX extra to help you sell online, developed by <a href="https://www.modmore.com/commerce/" target="_blank" rel="noopener">modmore</a> since 2015.';
$_lang['commerce.about.open_source_libraries'] = 'Open Source Libraries';
$_lang['commerce.about.open_source_libraries.intro'] = 'Commerce makes use of various open source libraries. We\'re very grateful to each and every maintainer and contributor for the work they do on their respective libraries, and for making them available for others to use. Below you\'ll find a list of currently installed PHP libraries with the specific version number, license, and a link to learn more if available.';
$_lang['commerce.about.open_source_libraries.others'] = 'Other libraries that are used in Commerce include:';

// Address fields
$_lang['commerce.address'] = 'Address';
$_lang['commerce.address.name'] = 'Full Name';
$_lang['commerce.address.fullname'] = 'Full Name';
$_lang['commerce.address.firstname'] = 'First Name';
$_lang['commerce.address.lastname'] = 'Last Name';
$_lang['commerce.address.email'] = 'Email Address';
$_lang['commerce.address.company'] = 'Company';
$_lang['commerce.address.address'] = 'Address';
$_lang['commerce.address.address1'] = 'Address';
$_lang['commerce.address.address2'] = 'Address (line 2)';
$_lang['commerce.address.address3'] = 'Address (line 3)';
$_lang['commerce.address.zip'] = 'Zip Code';
$_lang['commerce.address.city'] = 'City';
$_lang['commerce.address.state'] = 'State';
$_lang['commerce.address.country'] = 'Country';
$_lang['commerce.address.phone'] = 'Phone Number';
$_lang['commerce.address.mobile'] = 'Mobile';
$_lang['commerce.address.optional'] = '(optional)';
$_lang['commerce.address.notes'] = 'Notes';
$_lang['commerce.country'] = 'Country';
$_lang['commerce.countries'] = 'Countries';
$_lang['commerce.weight'] = 'Weight';
$_lang['commerce.weight_unit'] = 'Weight Unit';
$_lang['commerce.weights'] = 'Weights';
$_lang['commerce.weight_from'] = 'Weight from';
$_lang['commerce.weight_until'] = 'Weight until';
$_lang['commerce.min_weight'] = 'Minimum Order Weight'; // The minimum weight for an order to have access to this shipping method
$_lang['commerce.max_weight'] = 'Maximum Order Weight'; // The minimum weight for an order to have access to this shipping method

// Delivery types
$_lang['commerce.checkout_description'] = 'Checkout Description';
$_lang['commerce.checkout_description_description'] = 'A short description shown during the checkout when the customer is asked to provide a shipping method for products with this delivery type.';
$_lang['commerce.delivery'] = 'Delivery';
$_lang['commerce.delivery_type'] = 'Delivery Type';
$_lang['commerce.delivery_types'] = 'Delivery Types';
$_lang['commerce.set_default_delivery_type'] = 'Set as default';
$_lang['commerce.set_default_delivery_type.updated'] = 'The default delivery type has been set to [[+delivery_type]]!';
$_lang['commerce.delivery_type_not_found'] = 'Could not find the requested delivery type';
$_lang['commerce.delivery_type.shipping_desc'] = 'Products and shipping methods are connected through the delivery type. The shipping method will be available to use on orders containing products with the same delivery type.';
$_lang['commerce.delivery_type.product_desc'] = 'Products and shipping methods are connected through the delivery type. Shipping methods related to the chosen delivery type will be available in the checkout.';
$_lang['commerce.delivery_types.add'] = 'Add Delivery Type';
$_lang['commerce.delivery_types.edit'] = 'Edit Delivery Type';
$_lang['commerce.delivery_types.delete'] = 'Delete Delivery Type';
$_lang['commerce.delivery_types.delete_named'] = 'Delete Delivery Type "[[+name]]" (#[[+id]])';
$_lang['commerce.add_comDeliveryType'] = 'Add Standard Delivery Type';
$_lang['commerce.comDeliveryType'] = 'Standard Delivery Type';
$_lang['commerce.delivery_type.shipping_step'] = 'Show shipping step';
$_lang['commerce.delivery_type.shipping_step.description'] = 'For orders containing products with this delivery type set, should the shipping step be shown in the checkout? When you choose "required", the shipping step is always shown, with "never" it is always hidden and the cheapest matching shipping method is automatically selected, and "depends" will show the shipping step only if there are more than one shipping options available for the order.';
$_lang['commerce.delivery_type.shipping_step.required'] = 'Required';
$_lang['commerce.delivery_type.shipping_step.depends'] = 'Depends';
$_lang['commerce.delivery_type.shipping_step.never'] = 'Never';
// Shipping methods
$_lang['commerce.shippingmethods'] = 'Shipping Methods';
$_lang['commerce.shippingmethods.add'] = 'Add Shipping Method';
$_lang['commerce.shippingmethods.edit'] = 'Edit Shipping Method';
$_lang['commerce.shippingmethods.delete'] = 'Delete Shipping Method';
$_lang['commerce.shippingmethods.delete_named'] = 'Delete Shipping Method "[[+name]]" (#[[+id]])';
$_lang['commerce.shippingmethods.name_description'] = 'The name of the shipping method as presented to the customer.';
$_lang['commerce.shippingmethods.description_description'] = 'An optional longer description that the customer gets to see when choosing the shipping method (depending on your checkout design).';
$_lang['commerce.shippingmethods.pricing'] = 'Pricing';
$_lang['commerce.shippingmethods.price_description'] = 'A fixed price-fee for the shipping method in cents.';
$_lang['commerce.shippingmethods.price_percentage_description'] = 'A percentage of the order total that should be charged for the shipping method. This is defined as a number with up to 4 decimals (e.g. 2.5 for a 2.5% fee).';
$_lang['commerce.shippingmethods.availability'] = 'Availability';
$_lang['commerce.shippingmethods.countries.description'] = 'List of comma separated country codes to enable the shipping method on.';
$_lang['commerce.comShippingMethod'] = 'Standard Shipping Method';
$_lang['commerce.add_comShippingMethod'] = 'Add Standard Shipping Method';
$_lang['commerce.comShippingMethodByCountry'] = 'Country-Specific Shipping Method';
$_lang['commerce.comShippingMethodByWeight'] = 'Weight-Specific Shipping Method';
$_lang['commerce.add_comShippingMethodByWeight'] = 'Add Weight-Specific Shipping Method';
$_lang['commerce.add_comShippingMethodByCountry'] = 'Add Country-Specific Shipping Method';

// Shipments
$_lang['commerce.shipments'] = 'Shipments';
$_lang['commerce.shipment'] = 'Shipment';
$_lang['commerce.shipment.add'] = 'Add Shipment';
$_lang['commerce.shipment.edit'] = 'Edit Shipment';
$_lang['commerce.shipment.delete'] = 'Delete Shipment';
$_lang['commerce.shipment.still_in_use'] = 'The shipment still has items, so it cannot be deleted.';
$_lang['commerce.shipment.cant_edit'] = 'It\'s not possible to edit an order that has been archived or cancelled. Change the order to a different status, or create a new order instead.';
$_lang['commerce.tracking_reference'] = 'Tracking Code';
$_lang['commerce.shipment_type'] = 'Shipment Type';
$_lang['commerce.shipment_type.description'] = 'Extendable shipment types allow (automated) delivery or fulfilment processes. When a shipment type is assigned, additional configuration may become available on the associated delivery type, and/or products that use the delivery type.';
$_lang['commerce.comOrderShipment'] = 'Standard Shipment';

// Editing address
$_lang['commerce.edit_address'] = 'Edit address';
$_lang['commerce.add_address'] = 'Add [[+type]]';
$_lang['commerce.address_type'] = 'Address Type';

// Configuration checklist
$_lang['commerce.checklist.success'] = 'Looks good!';
$_lang['commerce.checklist.warning'] = 'Warning';
$_lang['commerce.checklist.error'] = 'Error';
$_lang['commerce.checklist.products'] = 'Products Created';
$_lang['commerce.checklist.products_failed'] = 'You haven\'t created any products yet. <a href="https://docs.modmore.com/en/Commerce/v1/Product_Catalog/index.html">Learn more about the Product Catalog</a>.';
$_lang['commerce.checklist.shipping_methods'] = 'Shipping Methods set up';
$_lang['commerce.checklist.shipping_methods_failed'] = 'You haven\'t created any shipping methods yet, or they aren\'t enabled in live mode yet. <a href="https://docs.modmore.com/en/Commerce/v1/Shipping_Methods.html">Learn more about Shipping Methods</a>.';
$_lang['commerce.checklist.shipping_methods_none'] = 'Delivery type <b>[[+delivery_type]]</b> has no enabled shipping methods';
$_lang['commerce.checklist.shipping_methods_none_under_total'] = 'Delivery type <b>[[+delivery_type]]</b> has no enabled shipping methods for orders with a total less than [[+total]]';
$_lang['commerce.checklist.shipping_methods_none_over_total'] = 'Delivery type <b>[[+delivery_type]]</b> has no enabled shipping methods for orders with a total over [[+total]]';
$_lang['commerce.checklist.payment_methods'] = 'Payment Methods set up';
$_lang['commerce.checklist.payment_methods_failed'] = 'You haven\'t created any payment methods yet, or they aren\'t enabled in live mode yet.  <a href="https://docs.modmore.com/en/Commerce/v1/Payment_Methods/index.html">Learn more about Payment Methods</a>.';
$_lang['commerce.checklist.statuses'] = 'Statuses configured';
$_lang['commerce.checklist.statuses_failed'] = 'You haven\'t created any statuses yet. <a href="https://docs.modmore.com/en/Commerce/v1/Statuses/index.html">Learn more about statuses</a>.';
$_lang['commerce.checklist.statuses_draft_failed'] = 'The default status for draft orders either is not set, or it is set to a status that is not in the <code>new</code> state. <a href="https://docs.modmore.com/en/Commerce/v1/Statuses/index.html">Learn more about statuses</a>.';
$_lang['commerce.checklist.statuses_paid_change_failed'] = 'The default status change to execute when a draft order is paid is not set, or the status change does not belong to the configured draft status. <a href="https://docs.modmore.com/en/Commerce/v1/Statuses/index.html">Learn more about statuses</a>.';
$_lang['commerce.checklist.statuses_paid_status_failed'] = 'The target status for when the order is ready for processing does not exist, or is not a status assigned to the "Processing" state. <b>This will cause customers to enter an infinite loop after completing payment.</b> <a href="https://docs.modmore.com/en/Commerce/v1/Statuses/index.html">Learn more about statuses</a>.';
$_lang['commerce.checklist.license'] = 'Commerce License';
$_lang['commerce.checklist.license.invalid'] = 'This domain does not have a valid license.';
$_lang['commerce.checklist.license.development'] = 'The site is currently using a free development license. In order to enable live mode, you\'ll need to switch to a live domain and assign a full license.';
$_lang['commerce.checklist.coupons'] = 'Coupons configured';
$_lang['commerce.checklist.coupons_failed'] = 'Coupons are enabled, but there are no active coupon codes.';
$_lang['commerce.checklist.https'] = 'HTTPS Check';
$_lang['commerce.checklist.https_generated_link_fail'] = 'The MODX-generated link to the checkout page (#[[+resource]]) does not use HTTPS.';
$_lang['commerce.checklist.https_curl_fail'] = 'Could not request the checkout page over HTTPS ([[+url]]). Encountered cURL error [[+error]]: [[+message]]';
$_lang['commerce.checklist.https_status_fail'] = 'Received status code [[+code]] trying to load the checkout page over HTTPS at [[+url]]. ';
$_lang['commerce.checklist.currencies'] = 'Currencies';
$_lang['commerce.checklist.no_currencies'] = 'There are no currencies at all. Create them under Configuration > Currencies, or run the Commerce installer to create a standard set of currencies.';
$_lang['commerce.checklist.no_active_currencies'] = 'While there are currencies created, none of them are currently enabled for use with products. Navigate to Configuration > Currencies and enable the currency (or currencies) that you would like to define product pricing in.';
$_lang['commerce.checklist.default_currency_invalid'] = 'The default currency "[[+currency]]" does not exist. Configure the default currency at Configuration > Currencies or by editing the commerce.currency system setting.';
$_lang['commerce.checklist.context_currency_invalid'] = 'The currency "[[+currency]]" for context "[[+context]]" does not exist. Create it, or change the commerce.currency context setting on the [[+context]] context.';
$_lang['commerce.checklist.cron'] = 'Cron for Scheduler';
$_lang['commerce.checklist.scheduler_not_available'] = 'The scheduler is not available, indicating a cron job is not (or not correctly) configured. While you can use Commerce features without the scheduler, using it can boost the performance of the checkout and it may be required for certain extensions. If you\'ve only just enabled the required cron job, it may take a minute to register. <a href="https://docs.modmore.com/en/Commerce/v1/Scheduler/index.html">Learn more in the documentation.</a>';
$_lang['commerce.checklist.admin_template'] = 'Admin Template';
$_lang['commerce.checklist.admin_template.warning_msg'] = 'The admin templates have been copied to the following custom theme path(s): [[+paths]] This can potentially break the interface when updating Commerce and is not recommended.';

// Currencies
$_lang['commerce.currency'] = 'Currency';
$_lang['commerce.currencies'] = 'Currencies';
$_lang['commerce.add_currency'] = 'Add Currency';
$_lang['commerce.edit_currency'] = 'Edit Currency';
$_lang['commerce.delete_currency'] = 'Delete Currency';
$_lang['commerce.delete_currency_named'] = 'Delete Currency "[[+name]]" (#[[+id]])';
$_lang['commerce.set_default_currency'] = 'Set as Default';
$_lang['commerce.set_default_currency.updated'] = 'Done! [[+currency]] is now set as the default currency.';
$_lang['commerce.currency_not_found'] = 'Couldn\'t find currency.';
$_lang['commerce.alpha_code'] = 'Alpha Code';
$_lang['commerce.numeric_code'] = 'Numeric Code';
$_lang['commerce.subunits'] = 'Number of subunits';
$_lang['commerce.subunits.description'] = 'The subunits indicate how many decimals amounts in this currency has. For most currencies this is 2, however some currencies have no subunits at all, or as much as 8.';
$_lang['commerce.currency_prefix'] = 'Prefix';
$_lang['commerce.currency_prefix.description'] = 'Typically the currency symbol, like € or $.';
$_lang['commerce.currency_suffix'] = 'Suffix';
$_lang['commerce.currency_suffix.description'] = 'With some currencies the alpha code or symbol is placed after the formatted amount.';
$_lang['commerce.currency_formatting'] = 'Formatting';
$_lang['commerce.decimal_point'] = 'Decimal Point';
$_lang['commerce.decimal_point.description'] = 'The character to use to indicate decimals, usually a dot or comma.';
$_lang['commerce.thousands_separator'] = 'Thousands Separator';
$_lang['commerce.thousands_separator.description'] = 'The character between thousands, usually a dot, comma, or space.';
$_lang['commerce.example_format'] = 'Example Format';
$_lang['commerce.currency_usage'] = 'Used for';
$_lang['commerce.system_default'] = 'System default';
$_lang['commerce.used_for_product_pricing'] = 'Product pricing'; // Shown in the Currency grid under "Used for" when the currency is enabled and products can set their pricing in the currency

// Reports
$_lang['commerce.reports'] = 'Reports';
$_lang['commerce.menu.reports_products'] = 'Products';
$_lang['commerce.menu.reports_financial'] = 'Financial';
$_lang['commerce.menu.reports_orders'] = 'Orders';
$_lang['commerce.menu.reports_discounts'] = 'Discounts';
$_lang['commerce.download_report'] = 'Download Report';
$_lang['commerce.report_format'] = 'Report Format';
$_lang['commerce.report_format.csv'] = 'CSV';
$_lang['commerce.report_format.xml'] = 'XML';
$_lang['commerce.report_format.json'] = 'JSON';
$_lang['commerce.report_format.xlsx'] = 'Excel 2007';
$_lang['commerce.report_format.xls'] = 'Excel 5';
$_lang['commerce.report_format.html'] = 'HTML';
$_lang['commerce.report.group_by_currency'] = 'Group by Currency';
$_lang['commerce.report.sales'] = 'Daily Sales';
$_lang['commerce.report.sales.description'] = 'Shows the total sales for a certain period, grouped by day.';
$_lang['commerce.report.products'] = 'Products';
$_lang['commerce.report.products.description'] = 'Full export of all product records currently stored in Commerce.';
$_lang['commerce.report.topproducts'] = 'Top Products';
$_lang['commerce.report.topproducts.description'] = 'Creates a report containing all product records, including the quantities sold and revenue attributable to products. When selecting a period or timeframe, only products that were sold in that time are included in the report.';
$_lang['commerce.report.topproducts.quantity_bar'] = 'Quantity Bar';
$_lang['commerce.report.topproducts.quantity_pie'] = 'Quantity Pie';
$_lang['commerce.report.topproducts.revenue_bar'] = 'Totals Bar';
$_lang['commerce.report.topproducts.revenue_pie'] = 'Totals Pie';
$_lang['commerce.report.orders'] = 'Orders';
$_lang['commerce.report.orders.description'] = 'Full export of orders, including billing and shipping address. Purchased items can be included by checking the box and will cause a single order to be returned in multiple rows, in which the duplicate rows only contain the items.';
$_lang['commerce.report.addresses'] = 'Addresses';
$_lang['commerce.report.addresses.description'] = 'Full export of the addresses used in orders that are "Processing" or "Completed".';
$_lang['commerce.report.period'] = 'Period';
$_lang['commerce.report.period_from'] = 'From';
$_lang['commerce.report.period_until'] = 'Until';
$_lang['commerce.report.created_after'] = 'Created after';
$_lang['commerce.report.created_before'] = 'Created before';
$_lang['commerce.report.include_removed'] = 'Include removed items';
$_lang['commerce.report.period.all'] = 'All Time';
$_lang['commerce.report.period.1y'] = '1 year';
$_lang['commerce.report.period.6m'] = '6 months';
$_lang['commerce.report.period.3m'] = '3 months';
$_lang['commerce.report.period.1m'] = '1 month';
$_lang['commerce.report.period.1w'] = '1 week';
$_lang['commerce.report.period.3d'] = '72 hours';
$_lang['commerce.report.period.1d'] = '24 hours';
$_lang['commerce.report.total_sales'] = 'Total Sales';
$_lang['commerce.report.total_orders'] = 'Total Orders';
$_lang['commerce.report.total_items'] = 'Total Items';
$_lang['commerce.report.taxes_collected'] = 'Taxes Collected';
$_lang['commerce.report.taxes_collected.description'] = 'Outputs a report with all individual order item tax records on processing and completed orders.';
$_lang['commerce.report.taxes_collected.order_created'] = 'Order Created';
$_lang['commerce.report.tax_summary'] = 'Tax Summary';
$_lang['commerce.report.tax_summary.description'] = 'Summarises the taxes charged to your customers on all processing, completed, and cancelled orders in the selected timeframe.';
$_lang['commerce.report.coupons'] = 'Coupon Codes';
$_lang['commerce.report.coupons.description'] = 'Allows you to export coupon codes that were created in a certain timeframe. This data includes how often the coupon has been used.';
$_lang['commerce.report.transactions'] = 'Transactions';
$_lang['commerce.report.transactions.description'] = 'Allows you to export all transactions from a certain timeframe.';
$_lang['commerce.report.productcustomers'] = 'Customers that bought a Product';
$_lang['commerce.report.productcustomers.description'] = 'Exports a list of order items, including order addresses, specific product purchases.';
$_lang['commerce.report.or_date_range'] = 'Or choose a specific date-range, where the from and until dates are inclusive.';
$_lang['commerce.report.group_on_country'] = 'Group by country';
$_lang['commerce.report.empty_filter'] = '(none)';
$_lang['commerce.report.context'] = 'Context';
$_lang['commerce.report.include_items'] = 'Include additional rows with purchased items';

$_lang['commerce.gateway.test_mode'] = 'Test Mode';
$_lang['commerce.gateway.use_authorization'] = 'Request authorization instead of payment';
$_lang['commerce.gateway.use_authorization.manual_description'] = 'When enabled, the gateway will only request an authorization for the order amount during the checkout. Depending on the payment gateway and method, this will place a hold on the customers\' card or payment instrument, without actually transferring money. Capturing, or charging, the transaction will be done at a later time, for example when the order has been shipped.';
$_lang['commerce.gateway.use_authorization.stripe_description'] = 'When enabled, payments made with a supported payment method (currently only credit card) will only be authorized during checkout, placing a hold on the customers\' card without actually transferring money. Capturing, or charging, the transaction must be done at a later time, for example when the order has been shipped.
<br><br>Important: authorizations must be captured within 7 days before they expire, and is limited to the originally authorized amount.
<br><br>Payments made via other payment methods that do not support authorizations, will still be charged immediately.';
$_lang['commerce.gateway.use_authorization.authnet_description'] = 'When enabled, payments will only be authorized during checkout, placing a hold on the customers\' card without actually transferring money. Capturing, or charging, the transaction must be done at a later time, for example when the order has been shipped.
<br><br>Important: authorizations must be captured within 30 days before they expire, and is limited to the originally authorized amount.';
//$_lang['commerce.gateway.manual.allow_automatic_capture'] = 'Allow capture for authorizations';
//$_lang['commerce.gateway.manual.allow_automatic_capture.description'] = 'Allow automatic captures (configured via the Capture Transactions status change actions) to consider a manual payment as paid. By disabling this, you can prevent orders placed with this payment method from getting marked as paid; the transaction will be marked as unpaid and you are expected to take payment through a different transaction. This is most useful for "pay by invoice" scenarios where the invoice is sent through a different system.';
$_lang['commerce.gateway.authnet.api_login_id'] = 'Login ID';
$_lang['commerce.gateway.authnet.api_login_id.description'] = 'Login ID';
$_lang['commerce.gateway.authnet.transaction_key'] = 'Transaction Key';
$_lang['commerce.gateway.authnet.transaction_key.description'] = 'The transaction key is used server-side to create the actual transactions. A new key can be created in the Authorize.net merchant interface by navigating to Account > Settings > Security Settings > API Credentials & Keys.';
$_lang['commerce.gateway.authnet.client_key'] = 'Public Client Key';
$_lang['commerce.gateway.authnet.client_key.description'] = 'The public client key that can be used on the client-side. It can be found or created in the Authorize.net merchant interface by navigating to Account > Settings > Security Settings > General Security Settings > Manage Public Client Key.';
$_lang['commerce.gateway.authnet.authentication_Ok'] = 'Authentication successful';
$_lang['commerce.gateway.authnet.authentication_Error'] = 'Authentication error';
$_lang['commerce.authnet_messages'] = 'Messages';
$_lang['commerce.authnet_networkTransId'] = 'Network Transaction';
$_lang['commerce.authnet_authCode'] = 'Auth Code';
$_lang['commerce.authnet_avsResultCode'] = 'AVS Result Code';
$_lang['commerce.authnet_cvvResultCode'] = 'CVV Result Code';
$_lang['commerce.authnet_cavvResultCode'] = 'CAVV Result Code';

$_lang['commerce.gateway.braintree.publicKey'] = 'Public Key';
$_lang['commerce.gateway.braintree.publicKey.description'] = 'The Public Key is used for authentication, and can be found in the Braintree Dashboard under Settings > API > API Keys section.';
$_lang['commerce.gateway.braintree.privateKey'] = 'Secret Key';
$_lang['commerce.gateway.braintree.privateKey.description'] = 'The Secret Key is used for the server-side communication, and can be found in the Braintree Dashboard under Settings > API, API Keys section.';
$_lang['commerce.gateway.braintree.merchantId'] = 'Merchant ID';
$_lang['commerce.gateway.braintree.merchantId.description'] = 'The Merchant ID is used as part of the authentication with Braintree, found under Settings > API in the Client Side Encryption section.';
$_lang['commerce.gateway.braintree.testMode'] = 'Test Mode';
$_lang['commerce.gateway.braintree.testMode.description'] = 'Enable to use these credentials with the sandbox, leave unchecked to use the live environment.';
$_lang['commerce.gateway.braintree.vaultManager'] = 'Enable Vault Manager';
$_lang['commerce.gateway.braintree.vaultManager.description'] = 'Allows logged-in customers to remove stored payment methods from the payment page.';
$_lang['commerce.gateway.braintree.paypal'] = 'Enable PayPal';
$_lang['commerce.gateway.braintree.paypal.description'] = 'Allows customers to pay with PayPal.';
$_lang['commerce.gateway.braintree.threeDSecure'] = 'Enable 3D Secure';
$_lang['commerce.gateway.braintree.threeDSecure.description'] = 'Provides an additional layer of authentication for transactions by verifying the cardholder\'s identity using data supplied as well as the device the customer uses. This uses 3D Secure 2.0 if available, otherwise it falls back to 3D Secure 1.0.';
$_lang['commerce.gateway.braintree.threeDSecureRequired'] = 'Require 3D Secure Liability Shift';
$_lang['commerce.gateway.braintree.threeDSecureRequired.description'] = 'When checked, any payment attempt that does not successfully shift liability from the merchant to the card provider (i.e. a card that is not 3D Secure enrolled or verified) will be rejected. The customer will be asked to choose a different payment method if this happens.';
$_lang['commerce.gateway.braintree.kount'] = 'Enable Kount Advanced Fraud Tools';
$_lang['commerce.gateway.braintree.kount.description'] = 'Kount Advanced Fraud Tools passes customer information (payment and device information) to Kount to analyze transactions for suspected fraud. <strong><a target="_blank" href="https://articles.braintreepayments.com/guides/fraud-tools/advanced/overview#enabling-advanced-fraud-tools">This requires enabling Kount Advanced Fraud Tools in the Braintree Control Panel prior to enabling.</a></strong>';
$_lang['commerce.gateway.braintree.err_3ds_required'] = 'Sorry, either your card is not enrolled for 3D Secure authentication, or the authentication was not successful. Please try again or use a different payment method.';

$_lang['commerce.creditcard'] = 'Credit Card';
$_lang['commerce.creditcard_security'] = 'Credit Card Security'; // security in the sense of 3dsecure or not
$_lang['commerce.creditcard_brand'] = 'Credit Card Brand';
$_lang['commerce.payment'] = 'Payment';
$_lang['commerce.payments'] = 'Payments';
$_lang['commerce.payment_type'] = 'Payment Type';
$_lang['commerce.initiated'] = 'Initiated';
$_lang['commerce.paypal_reference'] = 'PayPal Reference';
$_lang['commerce.paypal_account'] = 'PayPal Account';
$_lang['commerce.paypal_account_status'] = 'PayPal Account Status';
$_lang['commerce.paypal_seller_protection'] = 'PayPal Seller Protection';
$_lang['commerce.customer_name'] = 'Customer Name';
$_lang['commerce.customer_account'] = 'Account'; // This is an account in the sense of a bank/checking account
$_lang['commerce.customer_bic'] = 'Bank Identification Code';
$_lang['commerce.bitcoin_amount'] = 'Bitcoin Amount';
$_lang['commerce.bitcoin_rate'] = 'BTC-EUR Exchange Rate';
$_lang['commerce.stripe_confirmation_method'] = 'Confirmation Method';
$_lang['commerce.stripe_created'] = 'Intent created on';
$_lang['commerce.stripe_payment_method'] = 'Payment Method ID';
$_lang['commerce.stripe_mandate'] = 'By confirming my card information, I authorize [[+site_name]] to send instructions to the financial institution that issued my card to take payments from my card account in accordance with the terms of my agreement with you.';
$_lang['commerce.transfer_reference'] = 'Transfer Reference'; // e.g. bank transfer reference that the customer may see
$_lang['commerce.voucher'] = 'Voucher'; // the number/reference for things like gift cards or coupons that were used
$_lang['commerce.issuer'] = 'Issuer'; // issuer (brand) of a card or bank
$_lang['commerce.guest_checkout'] = 'Guest checkout';
$_lang['commerce.profileId'] = 'Profile ID'; // Mollie profile ID

$_lang['commerce.gateway.multisafepay.api_key'] = 'API Key';
$_lang['commerce.gateway.multisafepay.api_key.description'] = 'The API Key for MultiSafePay can be found in the merchant dashboard, by navigating to Settings > Website Settings.';
$_lang['commerce.gateway.multisafepay.locale'] = 'Locale';
$_lang['commerce.gateway.multisafepay.locale.description'] = 'The ISO 639-1 language code to use for the payment page. Defaults to en for English.';
$_lang['commerce.gateway.multisafepay.test_mode.description'] = 'Enable to use the sandbox environment for testing. Also set the availability on the payment method accordingly.';
$_lang['commerce.gateway.multisafepay.gateway'] = 'Gateway';
$_lang['commerce.gateway.multisafepay.gateway.any'] = 'Any';
$_lang['commerce.gateway.multisafepay.gateway.description'] = 'The gateway to use. If "Any" is selected, the customer will be redirected to a hosted MultiSafePay page where they can choose how to pay.';
$_lang['commerce.gateway.sagepay.vendor'] = 'Vendor';
$_lang['commerce.gateway.sagepay.vendor.description'] = 'The name of the account to use. This is the primary username that you use to login to MySagePay. ';
$_lang['commerce.gateway.sagepay.auth_note'] = 'Note: SagePay relies on Server IP';
$_lang['commerce.gateway.sagepay.auth_note.description'] = 'Interestingly, SagePay does not require any additional API Keys or passwords to function. Instead transactions are accepted only based on your Vendor name, and the Server IP. You\'ll need to whitelist your server IP in MySagePay, under Settings > Valid IPs. Follow-up requests (e.g. transaction verifications or refunds) rely on secret per-transaction information.';
$_lang['commerce.VPSTxId'] = 'SagePay Transaction ID';
$_lang['commerce.SecurityKey'] = 'Transaction Security Key';
$_lang['commerce.returnUrl'] = 'Return URL';
$_lang['commerce.gateway.mollie.api_key'] = 'API Key';
$_lang['commerce.gateway.mollie.api_key.description'] = 'The API Key for the Mollie integration. Can be found in the Mollie Dashboard under Developers > API Keys. Note that Mollie provides two keys: Live and Test. Contrary to other gateways (which switch between test/live modes based on the Commerce mode), Mollie infers the environment from the API Key. So make sure to use the right key for the right mode.';
$_lang['commerce.gateway.mollie.profile_id'] = 'Profile Id';
$_lang['commerce.gateway.mollie.profile_id.description'] = 'The Profile Id for the Mollie integration. Can be found in the Mollie Dashboard under Developers > API Keys. This is only required for "On Page" credit card payments.';
$_lang['commerce.gateway.mollie.payment_method'] = 'Payment Method';
$_lang['commerce.gateway.mollie.payment_method.description'] = 'Only required for the "Hosted" gateway type. Leave empty to redirect all payment requests to Mollie Checkout. Enter the word "show" (without quotes) to list all payment options, including issuers per payment option, immediately on the page. To immediately redirect to a specific method, bypassing the payment method selection screen and showing available issuers for that method on the page, enter one of the following:'; // is followed by a list of payment methods, e.g. "ideal, creditcard, ..."
$_lang['commerce.gateway.mollie.gateway_type'] = 'Gateway Type';
$_lang['commerce.gateway.mollie.gateway_type.description'] = 'Your Mollie gateway will behave differently depending on which type you select. "Hosted" will redirect the customer to the hosted Mollie payment page, while "Card on page" will keep the customer on your website with all API calls happening in the background. Note: only credit card payments are available with "Card on page".';
$_lang['commerce.gateway.mollie.gateway_type.hosted'] = 'Hosted';
$_lang['commerce.gateway.mollie.gateway_type.card_on_page'] = 'Card on page';
$_lang['commerce.gateway.stripe.apiKey'] = 'Secret Key';
$_lang['commerce.gateway.stripe.apiKey.desc'] = 'The Secret Key is used for the server-side communication with Stripe, and can be found in the Stripe Dashboard under Developers > API Keys';
$_lang['commerce.gateway.stripe.publishableKey'] = 'Publishable Key';
$_lang['commerce.gateway.stripe.publishableKey.desc'] = 'The Publishable Key is used for the client-side communication with Stripe.js, and can be found in the Stripe Dashboard under Developers > API Keys.';
$_lang['commerce.gateway.stripe.webhookSecret'] = 'Webhook Secret';
$_lang['commerce.gateway.stripe.webhookSecret.desc'] = 'The Webhook Secret is used to verify webhook events being generated from Stripe. It can be found in the Stripe dashboard under Developer > Webhooks. If you enter the Secret Key but leave the Webhook Secret empty, a webhook will be created for you automatically.';


// Template Variable
$_lang['commerce_products'] = '[Commerce] Product List';
$_lang['commerce.productstv.link_product'] = 'Link Existing Product'; // This is shown on a button that allows users to search through existing products, and link them to a resource
$_lang['commerce.productstv.unlink'] = 'Unlink'; // This is shown on a button, when clicked the product will be unlinked from the resource (but not deleted).
$_lang['commerce.productstv.drag_to_reorder'] = 'Drag & Drop to reorder products'; // (ARIA) Label on the sort handle
$_lang['commerce.productstv.is_bundle_product'] = 'This is a <b>Bundle Product</b>, including the following products:'; // Shown when the product is a bundle product, followed by a list of the included products
$_lang['commerce.productstv.max_products'] = 'Maximum Products';
$_lang['commerce.productstv.max_products.desc'] = 'The maximum amount of products that may be added or linked. Set value to 0 to allow unlimited products. ';
$_lang['commerce.productstv.product_type'] = 'New Product Type';
$_lang['commerce.productstv.product_type.desc'] = 'The default product type to use when a user chooses to create a new product.';

// Matrix TV
$_lang['commerce_matrix'] = '[Commerce] Product Matrix';
$_lang['commerce.matrix.save_resource_first'] = 'Please save the resource to enable the product matrix.';
$_lang['commerce.matrix.column'] = 'Column';
$_lang['commerce.matrix.row'] = 'Row';
$_lang['commerce.matrix.edit'] = 'Manage Matrix Options';
$_lang['commerce.matrix.column_name'] = 'Column Label';
$_lang['commerce.matrix.row_name'] = 'Row Label';
$_lang['commerce.matrix.sku_template'] = 'Product SKU Template';
$_lang['commerce.matrix.sku_template_desc'] = 'A Twig template to determine how product SKUs are formed. Use {{ column.sku }} and {{ row.sku }} to insert the SKU set on the column and row respectively. For example, a template of "PRODUCT-{{ column.sku }}-{{ row.sku }}" where the column has a SKU of "SMALL" and the row has a SKU of "GREEN", results in a product SKU of "PRODUCT-SMALL-GREEN".';
$_lang['commerce.matrix.name_template'] = 'Product Name Template';
$_lang['commerce.matrix.name_template_desc'] = 'A Twig template to determine how product names are formed. Use {{ column.name }} and {{ row.name }} to insert the product name set on the column and row respectively. For example, a template of "{{ row.name }} T-Shirt ({{ column.name }})" where the column has a name of "S" and the row has a name of "Green", results in a product name of "Green T-Shirt (S)".';
$_lang['commerce.matrix.description_template'] = 'Product Description Template';
$_lang['commerce.matrix.description_template_desc'] = 'A Twig template to determine how product descriptions are formed. Use {{ column.description }} and {{ row.description }} to insert the SKU set on the column and row respectively. For example, a template of "{{ row.description }} ({{ column.description }})" will create a product description that puts the row description first, followed by the column description in brackets.';
$_lang['commerce.matrix.overwrite_sku'] = 'Automatically set product SKU';
$_lang['commerce.matrix.overwrite_sku.desc'] = 'Set the SKU for all products in the matrix when saving the matrix options or its row/column. When disabled, you can edit it manually for each product.';
$_lang['commerce.matrix.overwrite_name'] = 'Automatically set product name';
$_lang['commerce.matrix.overwrite_name.desc'] = 'Set the name for all products in the matrix when saving the matrix options or its row/column. When disabled, you can edit it manually for each product.';
$_lang['commerce.matrix.overwrite_description'] = 'Automatically set product description';
$_lang['commerce.matrix.overwrite_description.desc'] = 'Set the description for all products in the matrix when saving the matrix options or its row/column. When disabled, you can edit it manually for each product.';
$_lang['commerce.matrix.base_price'] = 'Base Price';
$_lang['commerce.matrix.base_pricing_desc'] = 'This pricing will affect all products in the matrix. The main price you set for each currency will be added to the main price for the row and column. If you add extra price types (like a sale), it will be copied without any modification to the price. You can also set price types on rows and columns, which will also be added to the individual products. If you set price types on the individual products, they will be overwritten by price types set on the matrix, row, or column, when those are edited.';
$_lang['commerce.matrix.base_weight'] = 'Base Weight';
$_lang['commerce.matrix.base_weight_desc'] = 'The standard weight for products in this matrix.';
$_lang['commerce.matrix.column_add'] = 'Add Matrix Column';
$_lang['commerce.matrix.column_edit'] = 'Edit Matrix Column';
$_lang['commerce.matrix.row_add'] = 'Add Matrix Row';
$_lang['commerce.matrix.row_edit'] = 'Edit Matrix Row';
$_lang['commerce.matrix.row_sku_description'] = 'The row-specific segment of the SKU. When configured in your product matrix, this is inserted into the SKU for the individual products.';
$_lang['commerce.matrix.price_change'] = 'Price Change';
$_lang['commerce.matrix.price_change_description_row'] = 'Optional. The amount to add (or remove from) the price for products in this row. This is based on the combination of the base price on the matrix, the price set on the column, and the price set on the row here. If you add any extra price types (like a sale), they will be copied to the product without any changes to their configuration. If you set price types on the individual products, they will be overwritten by price types set on the matrix, row, or column, when those are edited.';
$_lang['commerce.matrix.price_change_description_column'] = 'Optional. The amount to add (or remove from) the price for products in this column. This is based on the combination of the base price on the matrix, the price set on the row, and the price set on the column here. If you add any extra price types (like a sale), they will be copied to the product without any changes to their configuration. If you set price types on the individual products, they will be overwritten by price types set on the matrix, row, or column, when those are edited.';
$_lang['commerce.matrix.delete_row'] = 'Delete Matrix Row';
$_lang['commerce.matrix.delete_row_named'] = 'Delete row "[[+name]]"';
$_lang['commerce.matrix.delete_column'] = 'Delete Matrix Column';
$_lang['commerce.matrix.delete_column_named'] = 'Delete column "[[+name]]"';
$_lang['commerce.matrix.row_attribute'] = 'Default Row Label';
$_lang['commerce.matrix.row_attribute.desc'] = 'How to label an attribute shown as a row in the matrix by default. This can be edited from the matrix interface.';
$_lang['commerce.matrix.column_attribute'] = 'Default Column Label';
$_lang['commerce.matrix.column_attribute.desc'] = 'How to call an attribute shown as a column in the matrix. This can be edited from the matrix interface.';

$_lang['commerce.matrix.invalid.title'] = 'Products moved or duplicated';
$_lang['commerce.matrix.invalid.principal'] = 'This product matrix belongs to [[+principal]]. Choose how you would like to continue below.';
$_lang['commerce.matrix.invalid.action.new'] = 'New matrix';
$_lang['commerce.matrix.invalid.action.new.desc'] = 'Creates a new, empty, product matrix from the default configuration.';
$_lang['commerce.matrix.invalid.action.duplicate'] = 'Copy products';
$_lang['commerce.matrix.invalid.action.duplicate.desc'] = 'Copies the configuration, rows, columns, and products from [[+principal]], so you can manage the different products independently.';
$_lang['commerce.matrix.invalid.action.reassign'] = 'Move products';
$_lang['commerce.matrix.invalid.action.reassign.desc'] = 'Moves the products so you can manage them here. The products will no longer be valid on [[+principal]].';
$_lang['commerce.matrix.create'] = 'Create new matrix';
$_lang['commerce.matrix.duplicated'] = 'Products duplicated';
$_lang['commerce.matrix.duplicated.desc'] = 'The matrix configuration, rows, columns, and products have been duplicated. Changes you make here will only affect the products in this location.';
$_lang['commerce.matrix.moved'] = 'Products moved';
$_lang['commerce.matrix.moved.desc'] = 'The full matrix has been moved, and is no longer valid on its old location.';

$_lang['commerce_pricing'] = '[Commerce] Resource Product Pricing';

// Invoicing
$_lang['commerce.invoice'] = 'Invoice';
$_lang['commerce.invoice_date'] = 'Invoice Date';
$_lang['commerce.invoice_number'] = 'Invoice Number';

// Dashboard
$_lang['commerce.dashboard.showing_period'] = 'Showing [[+period]]'; // current situation, e.g. "Showing last month"
$_lang['commerce.dashboard.show_period'] = 'show <span style="font-weight: 500">[[+period]]</span>'; // action, e.g. "Show last week"
$_lang['commerce.dashboard.period_1w'] = 'last week';
$_lang['commerce.dashboard.period_1m'] = 'last month';
$_lang['commerce.dashboard.received_orders'] = 'Received orders';
$_lang['commerce.dashboard.average_order_total'] = 'Average order total';
$_lang['commerce.dashboard.total_revenue'] = 'Total revenue';
$_lang['commerce.dashboard.abandoned_orders'] = 'Abandoned orders';
$_lang['commerce.dashboard.loggedin_customers'] = 'Logged-in customers';
$_lang['commerce.dashboard.new_orders_status'] = 'New orders in [[+status]]'; // e.g. "New orders in [Received]

// Scheduled Tasks
$_lang['commerce.scheduled_tasks'] = 'Scheduled Tasks';
$_lang['commerce.scheduled_tasks.description'] = 'Commerce includes a scheduler used to run tasks in the background, or asynchronously. This can be used for sending emails, processing nightly imports, or any other task that may need to happen automatically or in a separate process from the front-end for performance reasons. The grid below shows you registered recurring tasks. <a href="https://docs.modmore.com/en/Commerce/v1/Scheduler/index.html">Learn more in the documentation.</a>';
$_lang['commerce.scheduled_tasks.id'] = 'ID';
$_lang['commerce.scheduled_tasks.task'] = 'Task';
$_lang['commerce.scheduled_tasks.next_run'] = 'Next Run';
$_lang['commerce.scheduled_tasks.this_run'] = 'This Run';
$_lang['commerce.scheduled_tasks.previous_run'] = 'Previous Run';
$_lang['commerce.scheduled_tasks.when'] = 'When';
$_lang['commerce.scheduled_tasks.status'] = 'Status';
$_lang['commerce.scheduled_tasks.data'] = 'Data';
$_lang['commerce.scheduled_tasks.type'] = 'Type';
$_lang['commerce.scheduled_tasks.error'] = 'Error';
$_lang['commerce.scheduled_tasks.repeatable'] = 'Repeatable';
$_lang['commerce.scheduled_tasks.single_run'] = 'Single run';
$_lang['commerce.scheduled_tasks.ready'] = 'Waiting';
$_lang['commerce.scheduled_tasks.processing'] = 'Processing';
$_lang['commerce.scheduled_tasks.complete'] = 'Complete';
$_lang['commerce.scheduled_tasks.failed'] = 'Failed';
$_lang['commerce.scheduled_tasks.task_log'] = 'Task Log';
$_lang['commerce.scheduled_tasks.log_description'] = 'In grid below you\'ll find a list of one-time tasks scheduled and/or executed, as well as failures of repeating tasks. If a repeating task was processed without errors it will not be shown in the log for brevity. <a href="https://docs.modmore.com/en/Commerce/v1/Scheduler/Log.html">Learn more in the documentation.</a>';
$_lang['commerce.scheduled_tasks.scheduled_task_failure'] = 'Scheduled Task Failure';

