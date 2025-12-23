<?php

$_lang['area_checkout'] = 'Check-out';
$_lang['area_models'] = 'Modelli';
$_lang['area_resources'] = 'Risorse';
$_lang['area_resource_product'] = 'Risorsa prodotto';
$_lang['area_taxes'] = 'Tasse';
$_lang['area_taxes_taxjar'] = 'TaxJar (Tassa sulle vendite in US)';
$_lang['area_theming'] = 'Temi e Templates';
$_lang['area_invoice'] = 'Fatture';
$_lang['area_statuses'] = 'Status & Workflow';
$_lang['area_configuration'] = 'Configurazione';
$_lang['area_shop_configuration'] = 'Configurazione del negozio'; // deprecated in favour of "configuration"
$_lang['area_email'] = 'Email & Notifiche';
$_lang['area_media'] = 'Media';
$_lang['area_matrix'] = 'Matrice';
$_lang['area_scheduled_tasks'] = 'Scheduled Tasks';


$_lang['setting_commerce.classes.new_order'] = 'New Order Class';
$_lang['setting_commerce.classes.new_order_desc'] = 'Advanced users only. The comCartOrder derivative class to use for newly created orders.';
$_lang['setting_commerce.classes.processing_order'] = 'Processing Order Class';
$_lang['setting_commerce.classes.processing_order_desc'] = 'Advanced users only. The comProcessingOrder derivative class to use for orders that are in the processing state.';
$_lang['setting_commerce.classes.completed_order'] = 'Completed Order Class';
$_lang['setting_commerce.classes.completed_order_desc'] = 'Advanced users only. The comCompletedOrder derivative class to use for orders which are completed, or archived.';
$_lang['setting_commerce.classes.cancelled_order'] = 'Cancelled Order Class';
$_lang['setting_commerce.classes.cancelled_order_desc'] = 'Advanced users only. The comCancelledOrder derivative class to use for orders which have been cancelled.';
$_lang['setting_commerce.cart_resource'] = 'Risorsa Carrello';
$_lang['setting_commerce.cart_resource_desc'] = 'ID della risorsa dove viene utilizzato lo snippet commerce.cart e identifica in questo modo la pagina carrello.';
$_lang['setting_commerce.checkout_resource'] = 'Risorsa Checkout';
$_lang['setting_commerce.checkout_resource_desc'] = 'ID della risorsa dove viene utilizzato lo snippet commerce.checkout e identifica in questo modo la pagina di checkout.';
$_lang['setting_commerce.login_resource'] = 'Risorsa Login';
$_lang['setting_commerce.login_resource_desc'] = 'ID della risorsa che contiene una funzionalità di Login. Il Checkout, nei suoi step di passaggio, indirizza a questa pagina nella richiesta dati dell\'account, utilizzando la stessa struttura del form standard di Login di MODX.';
$_lang['setting_commerce.register_resource'] = 'Risorsa registrazione';
$_lang['setting_commerce.register_resource_desc'] = 'ID della risorsa che contiene le funzionalità di iscrizione/registrazione. Il Checkout, nei suoi step di passaggio, indirizza a questa pagina quando offre al cliente di creare un account.';
$_lang['setting_commerce.shop_resource'] = 'Risorsa Shop';
$_lang['setting_commerce.shop_resource_desc'] = 'L\'ID della risorsa che funge da radice del negozio. Quando lasciato vuoto, questo eseguirà il fallback per l\'impostazione di sistema site_start. Il checkout indirizza a questa pagina se il carrello è vuoto.';
$_lang['setting_commerce.order_resource'] = 'Risorsa Ordine';
$_lang['setting_commerce.order_resource_desc'] = 'The ID of the resource that holds the commerce.get_order snippet to see a single previous order. <a href="https://docs.modmore.com/en/Commerce/v1/Users/View_Orders.html" target="_blank">See the documentation for usage instructions</a>.';
$_lang['setting_commerce.orders_resource'] = 'Orders Resource';
$_lang['setting_commerce.orders_resource_desc'] = 'The ID of the resource that holds the commerce.get_orders snippet to list previous orders. <a href="https://docs.modmore.com/en/Commerce/v1/Users/View_Orders.html" target="_blank">See the documentation for usage instructions</a>.';

$_lang['setting_commerce.theme'] = 'Nome del tema';
$_lang['setting_commerce.theme_desc'] = 'Name of a theme or templates folder to use for the cart, checkout, and dashboard of Commerce. By providing a comma separated list, the first theme (from left-to-right) that has a certain template will be used. The default theme is always used last, as fallback. Modules may register additional template paths, which override the default, but not your provided theme(s). <a href="https://docs.modmore.com/en/Commerce/v1/Front-end_Theming.html" target="_blank">Read more about theming in Commerce in the documentation.</a>';
$_lang['setting_commerce.themes_path'] = 'Percorso di temi';
$_lang['setting_commerce.themes_path_desc'] = 'The path to your custom theme or templates directory. The theme name will be appended to this path. The {core_path}, {base_path} and {assets_path} placeholders can be used in this setting. This can be a comma-separated listed of paths, which are checked in the order (left-to-right) they are provided. <a href="https://docs.modmore.com/en/Commerce/v1/Front-end_Theming.html" target="_blank">Read more about theming in Commerce in the documentation.</a>';
$_lang['setting_commerce.collections_view_tv_name'] = 'Collections View: TV Name';
$_lang['setting_commerce.collections_view_tv_name_desc'] = 'Set the name of your product(s) TV here. When using Collections, use the snippet "commerce.collections_view" as a Collections snippet renderer to add product information into the Collections View row. Name the column according to the product information you want to show. Column names: name, description, name_with_description, image, price, sku, stock, stock_infinite, weight, weight_unit, weight_with_unit.';

$_lang['setting_commerce.tax_calculation'] = 'Calcolo delle tasse';
$_lang['setting_commerce.tax_calculation_desc'] = 'Determines if the tax calculation should consider product prices to be inclusive of taxes, or exclusive of taxes. Set to "inclusive" or "exclusive" respectively.'; // NOTE: the inclusive/exclusive text in the quotes should NOT be translated.
$_lang['setting_commerce.default_tax_group'] = 'Default Tax Group';
$_lang['setting_commerce.default_tax_group_desc'] = 'The ID of the default tax group to use for products that do not have one selected.';
$_lang['setting_commerce.default_product'] = 'Default Product Type';
$_lang['setting_commerce.default_product_desc'] = 'The name of the product class to use by default when creating a product. This defaults to comProduct and can also be overridden on specific template variables.';
$_lang['setting_commerce.enabled_rte_textarea'] = 'Enable Rich Text Editor on TextArea Fields';
$_lang['setting_commerce.enabled_rte_textarea_desc'] = 'Add the class name "product-description" in this setting to enable a Rich Text Editor on the product description field. Module developers can also add their own list of fields that should be RTE enabled by adding the class names as comma-separated values.';
$_lang['setting_commerce.default_message_type'] = 'Default Order Message Type';
$_lang['setting_commerce.default_message_type_desc'] = 'The order message class to use by default for new order messages that are manually created.';
$_lang['setting_commerce.draft_status'] = 'Stato bozza';
$_lang['setting_commerce.draft_status_desc'] = 'L\'ID dello stato da utilizzare per i nuovi ordini in stato di bozza. Questo può essere configurato da Commerce > Configurazione > Status.';
$_lang['setting_commerce.paid_status_change'] = 'Paid Status Change';
$_lang['setting_commerce.paid_status_change_desc'] = 'The ID of the status change to use for orders placed through the checkout when they are paid. This can be configured from Commerce > Configuration > Statuses.';
$_lang['setting_commerce.checkout_requires_account'] = 'Require Account';
$_lang['setting_commerce.checkout_requires_account_desc'] = 'When enabled, the customer is not able of checking out as a guest. This will also show the account step, no matter the value of checkout_show_account_step.';
$_lang['setting_commerce.checkout_show_account_step'] = 'Show Account Step';
$_lang['setting_commerce.checkout_show_account_step_desc'] = 'If you don\'t need customers to login, you can hide the account step with this setting. ';
$_lang['setting_commerce.checkout_class'] = 'Checkout Class';
$_lang['setting_commerce.checkout_class_desc'] = 'The fully qualified name of a <code>modmore\Commerce\Frontend\Checkout\Process</code> child class to use for the checkout. This is an advanced function to change the way the checkout works completely. For the vast majority of uses, keep this set to <code>modmore\Commerce\Frontend\Checkout\Standard</code>.';
$_lang['setting_commerce.default_delivery_type'] = 'Default Delivery Type';
$_lang['setting_commerce.default_delivery_type_desc'] = 'The ID of the Delivery Type to use for products that don\'t have a specific one selected.';
$_lang['setting_commerce.register_checkout_css'] = 'Register Checkout CSS';
$_lang['setting_commerce.register_checkout_css_desc'] = 'Enable to automatically load basic CSS styling for the cart and checkout pages.';
$_lang['setting_commerce.resourceproduct.sku_field'] = 'Resource Prod. SKU Field';
$_lang['setting_commerce.resourceproduct.sku_field_desc'] = 'The name of a resource field, or template variable prefixed with "tv.", to use for the SKU of a resource product.';
$_lang['setting_commerce.resourceproduct.name_field'] = 'Resource Prod. Name Field';
$_lang['setting_commerce.resourceproduct.name_field_desc'] = 'The name of a resource field, or template variable prefixed with "tv.", to use for the name of a resource product.';
$_lang['setting_commerce.resourceproduct.description_field'] = 'Risorse Prod. Campo Descrizione';
$_lang['setting_commerce.resourceproduct.description_field_desc'] = 'The name of a resource field, or template variable prefixed with "tv.", to use for the description of a resource product.';
$_lang['setting_commerce.resourceproduct.price_field'] = 'Risorse Prod. Campo Prezzo';
$_lang['setting_commerce.resourceproduct.price_field_desc'] = 'The name of a resource field, or template variable prefixed with "tv.", to use for the price of a resource product. The price should either be set with decimals, or in cents when the commerce.resourceproduct.price_field_decimals setting is disabled.';
$_lang['setting_commerce.resourceproduct.pricing_field'] = 'Resource Prod. Pricing Field';
$_lang['setting_commerce.resourceproduct.pricing_field_desc'] = 'The name of a TV (prefixed with "tv.") that is set up as a Pricing TV type, which holds multi-currency prices plus optional price types, like sale and quantity discounts. Please see the Resource Products documentation for full set-up instructions.';
$_lang['setting_commerce.resourceproduct.price_field_decimals'] = 'Resource Prod. Price uses decimals';
$_lang['setting_commerce.resourceproduct.price_field_decimals_desc'] = 'Enable if your price field contains decimals (e.g. 19.50), disable if you specify prices as full integer numbers representing cents.';
$_lang['setting_commerce.resourceproduct.image_field'] = 'Resource Prod. Image Field';
$_lang['setting_commerce.resourceproduct.image_field_desc'] = 'The name of a resource field, or template variable prefixed with "tv.", to use for as the primary product image to show in the cart/checkout.';
$_lang['setting_commerce.resourceproduct.stock_field'] = 'Resource Prod. Stock Field';
$_lang['setting_commerce.resourceproduct.stock_field_desc'] = 'The name of a resource field, or template variable prefixed with "tv.", to use for the stock of a resource product. This should hold a numeric value.';
$_lang['setting_commerce.resourceproduct.stock_infinite_field'] = 'Resource Prod. Infinite Stock Field';
$_lang['setting_commerce.resourceproduct.stock_infinite_field_desc'] = 'The name of the infinite stock field, or template variable prefixed with "tv.", to use for a resource product that is always in stock. This should hold a boolean value.';
$_lang['setting_commerce.resourceproduct.weight_field'] = 'Resource Prod. Weight Field';
$_lang['setting_commerce.resourceproduct.weight_field_desc'] = 'The name of a resource field, or template variable prefixed with "tv.", to use for the weight of a resource product. This should hold a numeric value.';
$_lang['setting_commerce.resourceproduct.weight_unit_field'] = 'Resource Prod. Weight Unit Field';
$_lang['setting_commerce.resourceproduct.weight_unit_field_desc'] = 'The name of a resource field, or template variable prefixed with "tv.", to use for the weight unit of a resource product. This should hold a value of "kg", "lbs" or similar units.';
$_lang['setting_commerce.resourceproduct.tax_group_field'] = 'Resource Prod. Tax Group Field';
$_lang['setting_commerce.resourceproduct.tax_group_field_desc'] = 'The name of a resource field, or template variable prefixed with "tv.", to use for the tax group of a resource product. This should hold the ID value of tax groups configured in Commerce > Configuration > Tax Groups.';
$_lang['setting_commerce.resourceproduct.delivery_type_field'] = 'Resource Prod. Delivery Type Field';
$_lang['setting_commerce.resourceproduct.delivery_type_field_desc'] = 'The name of a resource field, or template variable prefixed with "tv.", to use for the delivery type of a resource product. This should hold the ID value of a delivery type as configured in Commerce > Configuration > Delivery Types.';
$_lang['setting_commerce.resourceproduct.barcode_field'] = 'Resource Prod. Barcode Field';
$_lang['setting_commerce.resourceproduct.barcode_field_desc'] = 'The name of a resource field, or template variable prefixed with "tv.", to use for the barcode field on a resource product. This should hold a numeric value.';
$_lang['setting_commerce.currency'] = 'Valuta';
$_lang['setting_commerce.currency_desc'] = 'The currency to use for new orders, as identified by its 3 character Alpha Code (e.g. EUR or USD). As system setting, this is the default for orders and the product retail price. To sell in multiple currencies, create context settings with the "commerce.currency" key and the appropriate currency code, and then enable the use of the currencies via Commerce > Configuration > Currencies.';
$_lang['setting_commerce.default_weight_unit'] = 'Unità di peso di default';
$_lang['setting_commerce.default_weight_unit_desc'] = 'The default weight unit to use when a product does not have one selected. This should be the unit as "kg", "lbs", or similar units.';
$_lang['setting_commerce.allowed_weight_units'] = 'Unità di peso consentite';
$_lang['setting_commerce.allowed_weight_units_desc'] = 'The list of weight units that can be selected for a product. Most common, and some less-common, units are supported.';
$_lang['setting_commerce.allowed_length_units'] = 'Unità di misura consentite';
$_lang['setting_commerce.allowed_length_units_desc'] = 'L\'elenco delle unità di misura che possono essere utilizzato. Unità di misura più comuni sono supportate.';
$_lang['setting_commerce.mode'] = 'Modalità utilizzo';
$_lang['setting_commerce.mode_desc'] = 'La modalità di utilizzo impostata. Può trattarsi di "test", "live" o "disattivato".'; // The mode names between quotes should NOT be translated
$_lang['setting_commerce.taxjar.api_key'] = 'TaxJar API Key';
$_lang['setting_commerce.taxjar.api_key_desc'] = 'The API Key for the TaxJar sales tax integration. <a href="https://docs.modmore.com/en/Commerce/v1/Modules/Taxes/TaxJar.html" target="_blank">Read the TaxJar documentation for more information.</a>';
$_lang['setting_commerce.taxjar.nexus_country'] = 'TaxJar Nexus Country'; // Nexus is a place of business, for tax purposes.
$_lang['setting_commerce.taxjar.nexus_country_desc'] = 'The country code for where your nexus is located. <a href="https://docs.modmore.com/en/Commerce/v1/Modules/Taxes/TaxJar.html" target="_blank">Read the TaxJar documentation for more information.</a>';
$_lang['setting_commerce.taxjar.nexus_state'] = 'TaxJar Nexus State';
$_lang['setting_commerce.taxjar.nexus_state_desc'] = 'The state code for where your nexus is located. <a href="https://docs.modmore.com/en/Commerce/v1/Modules/Taxes/TaxJar.html" target="_blank">Read the TaxJar documentation for more information.</a>';
$_lang['setting_commerce.taxjar.nexus_zip'] = 'TaxJar Nexus Zip';
$_lang['setting_commerce.taxjar.nexus_zip_desc'] = 'The zip code for where your nexus is located. <a href="https://docs.modmore.com/en/Commerce/v1/Modules/Taxes/TaxJar.html" target="_blank">Read the TaxJar documentation for more information.</a>';
$_lang['setting_commerce.email_from'] = 'Email From Address';
$_lang['setting_commerce.email_from_desc'] = 'The email address to use as the "From" address. When left empty, this defaults to the value of the emailsender setting.';
$_lang['setting_commerce.email_reply_to'] = 'Email Reply-To Address';
$_lang['setting_commerce.email_reply_to_desc'] = 'The email address to use as "Reply-To" address, useful to point towards your helpdesk when using a noreply address for the "From" address. When left empty, this defaults to the value of the commerce.email_from setting, or the emailsender setting if that is also empty.';
$_lang['setting_commerce.email_header_url'] = 'Immagine di intestazione delle email relative agli ordini';
$_lang['setting_commerce.email_header_url_desc'] = 'An absolute url (include <code>https://</code> and your full site url) to an image to use as the header in order-related emails. In the default templates, this image will be shown as a 500x120px wide image.';
$_lang['setting_commerce.email_footer_text'] = 'Testo del piè di pagina delle email';
$_lang['setting_commerce.email_footer_text_desc'] = 'Breve testo (può includere codice HTML) da inserire in automatico nel pieno di pagina di ogni email relativa agli ordini. Se non impostato verrà inserito in automatico il nome del sito.';
$_lang['setting_commerce.shipping_total_field'] = 'Shipping Order Total Field';
$_lang['setting_commerce.shipping_total_field_desc'] = 'Set this to the order field to use to determine if a shipping method can be used on an order. This is used with the minimum and maximum order totals. This can be set to, among others, "total", "total_before_tax" (the total before tax calculation is done; if tax_calculation is set to inclusive, this includes tax), or "total_ex_tax" (the total without tax no matter the tax_calculation setting).';

$_lang['setting_commerce.media.source'] = 'Sorgente media';
$_lang['setting_commerce.media.source_desc'] = 'The standard media source to use when opening the media browser. Note that Commerce does not force all product media to use this media source, so you may also need to restrict access to other media sources using the MODX access permissions.';
$_lang['setting_commerce.media.base_url'] = 'Base URL';
$_lang['setting_commerce.media.base_url_desc'] = 'The base url within the selected media source to open by default in the media browser.';

$_lang['setting_commerce.matrix.load_tvs'] = 'Load TVs in Matrix';
$_lang['setting_commerce.matrix.load_tvs_desc'] = 'Enter a comma separated list of the names of Template Variable that should be made available as placeholders in the matrix product templates for the name and SKU. Standard resource fields are automatically available. In the templates, you can access the TV values with {{ resource.NAME_OF_TV }}.';

$_lang['setting_commerce.order_increment_reset_yearly'] = 'Reset Order Reference increment yearly?';
$_lang['setting_commerce.order_increment_reset_yearly_desc'] = 'This will start the order reference increment at 1 again at the start of each year. When disabled, the increment keeps going up.';

$_lang['setting_commerce.invoice_increment_reset_yearly'] = 'Reset Invoice Reference increment yearly?';
$_lang['setting_commerce.invoice_increment_reset_yearly_desc'] = 'This will start the order reference increment at 1 again at the start of each year. When disabled, the increment keeps going up.';
$_lang['setting_commerce.invoice_footer_text'] = 'Invoice footer text?';
$_lang['setting_commerce.invoice_footer_text_desc'] = 'Text, which may include HTML, that is automatically added to the footer of the default invoice template. If you need more customisation, you can also override the invoice template.';
$_lang['setting_commerce.invoice_logo_url'] = 'Invoice logo URL';
$_lang['setting_commerce.invoice_logo_url_desc'] = 'A fully qualified URL for an image that should be added to the invoice as a logo, shown in the top left of the invoice.';
$_lang['setting_commerce.invoice_merchant_address'] = 'Invoice merchant address';
$_lang['setting_commerce.invoice_merchant_address_desc'] = 'The required address information (HTML supported) for the merchant. Depending on jurisdiction, this typically needs to include at least the company name and address, plus chamber of commerce or tax identification numbers. Added to the top right of the invoice by default. If you need more customisation, you can also override the invoice template.';
$_lang['setting_commerce.invoice_reference_template'] = 'Invoice reference template';
$_lang['setting_commerce.invoice_reference_template_desc'] = 'An inline twig template that is used for generating the invoice reference. This can include dates and order/invoice details. Please see the documentation about Invoices for more about how you can use this.';
$_lang['setting_commerce.order_reference_template'] = 'Order reference template';
$_lang['setting_commerce.order_reference_template_desc'] = 'An inline twig template that is used for generating the order reference. This can include dates and order details. Please see the documentation about Order References for more about how you can use this.';
$_lang['setting_commerce.invoice_template'] = 'Invoice Template';
$_lang['setting_commerce.invoice_template_desc'] = 'The template to use for invoices that do not specifically have an invoice set yet. Tip: create context settings with the same key to overwrite this by context.';
$_lang['setting_commerce.data_consent'] = 'Data Consent Level';
$_lang['setting_commerce.data_consent_desc'] = 'How much data you\'re comfortable sharing with modmore, to allow us to understand how people are using Commerce. This can be a number between 0 (bare minimum) and 25 (technical and aggregate sales numbers). Please see Commerce > Configuration > Data Sharing for a detailed list of accepted values and what data is currently being shared.';
$_lang['setting_commerce.save_sent_message_content'] = 'Save sent message content';
$_lang['setting_commerce.save_sent_message_content_desc'] = 'When enabled, the content of order messages (emails) will be updated with the parsed content of the email when sending. When disabled and viewing the message in the order detail view, the email and its template will be re-rendered each time when viewing the message, which is useful when working on customising email templates.';

$_lang['setting_commerce.scheduler_delete_tasks_before'] = 'Delete Tasks Older Than This Date';
$_lang['setting_commerce.scheduler_delete_tasks_before_desc'] = 'Task cleanup occurs every 30 minutes. Any scheduled task with a status of "Complete" or "Failed", will be deleted if it is older than the date entered here.';

$_lang['setting_commerce.translation_langs'] = 'Translation Languages';
$_lang['setting_commerce.translation_langs_desc'] = 'A comma-separated list of language codes. These codes represent the translations available in addition to the primary language.';
$_lang['setting_commerce.primary_lang'] = 'Primary Language';
$_lang['setting_commerce.primary_lang_desc'] = 'The language code that represents the primary language of the site. If a translation for a field doesn\'t exist, the value for the primary language will display as a fallback.';
