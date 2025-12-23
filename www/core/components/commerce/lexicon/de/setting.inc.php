<?php

$_lang['area_checkout'] = 'Zur Kasse';
$_lang['area_models'] = 'Modelle';
$_lang['area_resources'] = 'Resourcen';
$_lang['area_resource_product'] = 'Produkt-Ressource';
$_lang['area_taxes'] = 'Steuern';
$_lang['area_taxes_taxjar'] = 'TaxJar (US Umsatzsteuer)';
$_lang['area_theming'] = 'Themen & Vorlagen';
$_lang['area_invoice'] = 'Rechnungen';
$_lang['area_statuses'] = 'Status & Workflow';
$_lang['area_configuration'] = 'Konfiguration';
$_lang['area_shop_configuration'] = 'Shop-Konfiguration'; // deprecated in favour of "configuration"
$_lang['area_email'] = 'E-Mail & Benachrichtigungen';
$_lang['area_media'] = 'Medien';
$_lang['area_matrix'] = 'Matrix';
$_lang['area_scheduled_tasks'] = 'Scheduled Tasks';


$_lang['setting_commerce.classes.new_order'] = 'Klasse für neue Bestellung';
$_lang['setting_commerce.classes.new_order_desc'] = 'Nur für erfahrene Benutzer. Die von comCartOrder abgeleitete Klasse, welche für neu erstellte Aufträge verwendet wird.';
$_lang['setting_commerce.classes.processing_order'] = 'Klasse für Verarbeitung der Bestellung';
$_lang['setting_commerce.classes.processing_order_desc'] = 'Nur für Entwickler. Die von comProcessingOrder abgeleitete Klasse, die für Bestellungen in diesem Status zu verwenden ist.';
$_lang['setting_commerce.classes.completed_order'] = 'Klasse für abgeschlossene Bestellung';
$_lang['setting_commerce.classes.completed_order_desc'] = 'Nur für Entwickler. Die von comCompletedOrder abgeleitete Klasse, die für abgeschlossene oder archivierte Bestellungen zu verwenden ist.';
$_lang['setting_commerce.classes.cancelled_order'] = 'Klasse für stornierte Bestellung';
$_lang['setting_commerce.classes.cancelled_order_desc'] = 'Nur für Entwickler. Die von comCancelledOrder abgeleitete Klasse, die für stornierte Bestellungen zu verwenden ist.';
$_lang['setting_commerce.cart_resource'] = 'Warenkorb-Ressource';
$_lang['setting_commerce.cart_resource_desc'] = 'ID der "Warenkorb"-Ressource, die das commerce.cart Snippet enthält.';
$_lang['setting_commerce.checkout_resource'] = 'Checkout-Ressource';
$_lang['setting_commerce.checkout_resource_desc'] = 'ID der "Kasse"-Ressource, die das commerce.checkout Snippet enthält.';
$_lang['setting_commerce.login_resource'] = 'Login-Ressource';
$_lang['setting_commerce.login_resource_desc'] = 'ID der "Login"-Ressource, die entsprechende Anmeldefunktionalität bereitstellt. Die Checkout-Funktion nutzt das gleiche Format im HTTP POST, das das MODX Login package verwendet.';
$_lang['setting_commerce.register_resource'] = 'Registrierungs-Ressource';
$_lang['setting_commerce.register_resource_desc'] = 'ID der Ressource, die entsprechende Registrierungsfunktionalität bereitstellt. Checkout linkt zu dieser Ressource und bietet dem Kunden die Registrierung an.';
$_lang['setting_commerce.shop_resource'] = 'Shop-Ressource';
$_lang['setting_commerce.shop_resource_desc'] = 'Die ID der Shop-Ressource. Falls leer, wird die Systemeinstellung "site_start" ausgewählt. Wenn der Warenkorb leer ist, wird zu dieser Seite weitergeleitet.';
$_lang['setting_commerce.order_resource'] = 'Einzelbestellung Ressource';
$_lang['setting_commerce.order_resource_desc'] = 'Die ID einer Ressource, die das commerce.get_order-Snippet enthält, um eine einzelne vorherige Bestellung anzuzeigen. <a href="https://docs.modmore.com/de/Commerce/v1/Users/View_Orders.html" target="_blank"> Die Anleitung finden Sie in der Dokumentation.</a>.';
$_lang['setting_commerce.orders_resource'] = 'Bestellungen Ressource';
$_lang['setting_commerce.orders_resource_desc'] = 'Die ID einer Ressource, die das commerce.get_orders-Snippet enthält, um vorherige Bestellungen anzuzeigen. <a href="https://docs.modmore.com/de/Commerce/v1/Users/View_Orders.html" target="_blank"> Die Anleitung finden Sie in der Dokumentation.</a>.';

$_lang['setting_commerce.theme'] = 'Design-Name';
$_lang['setting_commerce.theme_desc'] = 'Name of a theme or templates folder to use for the cart, checkout, and dashboard of Commerce. By providing a comma separated list, the first theme (from left-to-right) that has a certain template will be used. The default theme is always used last, as fallback. Modules may register additional template paths, which override the default, but not your provided theme(s). <a href="https://docs.modmore.com/en/Commerce/v1/Front-end_Theming.html" target="_blank">Read more about theming in Commerce in the documentation.</a>';
$_lang['setting_commerce.themes_path'] = 'Design-Pfad';
$_lang['setting_commerce.themes_path_desc'] = 'The path to your custom theme or templates directory. The theme name will be appended to this path. The {core_path}, {base_path} and {assets_path} placeholders can be used in this setting. This can be a comma-separated listed of paths, which are checked in the order (left-to-right) they are provided. <a href="https://docs.modmore.com/en/Commerce/v1/Front-end_Theming.html" target="_blank">Read more about theming in Commerce in the documentation.</a>';
$_lang['setting_commerce.collections_view_tv_name'] = 'Collections View: TV Name';
$_lang['setting_commerce.collections_view_tv_name_desc'] = 'Set the name of your product(s) TV here. When using Collections, use the snippet "commerce.collections_view" as a Collections snippet renderer to add product information into the Collections View row. Name the column according to the product information you want to show. Column names: name, description, name_with_description, image, price, sku, stock, stock_infinite, weight, weight_unit, weight_with_unit.';

$_lang['setting_commerce.tax_calculation'] = 'Steuerberechnung';
$_lang['setting_commerce.tax_calculation_desc'] = 'Bestimmt, ob die Produktpreisberechnung mit oder ohne die jeweilige Steuer erfolgen soll. Bitte auf "inclusive" bzw. "exclusive" setzen.'; // NOTE: the inclusive/exclusive text in the quotes should NOT be translated.
$_lang['setting_commerce.default_tax_group'] = 'Standard-Steuergruppe';
$_lang['setting_commerce.default_tax_group_desc'] = 'Die ID der Standard-Steuergruppe, die für Produkte ohne Steuergruppe greifen soll.';
$_lang['setting_commerce.default_product'] = 'Default Product Type';
$_lang['setting_commerce.default_product_desc'] = 'The name of the product class to use by default when creating a product. This defaults to comProduct and can also be overridden on specific template variables.';
$_lang['setting_commerce.enabled_rte_textarea'] = 'Enable Rich Text Editor on TextArea Fields';
$_lang['setting_commerce.enabled_rte_textarea_desc'] = 'Add the class name "product-description" in this setting to enable a Rich Text Editor on the product description field. Module developers can also add their own list of fields that should be RTE enabled by adding the class names as comma-separated values.';
$_lang['setting_commerce.default_message_type'] = 'Default Order Message Type';
$_lang['setting_commerce.default_message_type_desc'] = 'The order message class to use by default for new order messages that are manually created.';
$_lang['setting_commerce.draft_status'] = 'Status "Entwurf"';
$_lang['setting_commerce.draft_status_desc'] = 'Die ID des zu benutzenden Status für neue Bestellungen im Status "Vorlage". Konfiguration unter Commerce > Configuration > Statuses.';
$_lang['setting_commerce.paid_status_change'] = 'Änderung Zahlungsstatus';
$_lang['setting_commerce.paid_status_change_desc'] = 'Die ID eines Statuswechsels, der für Bestellungen genutzt werden soll, die über Checkout bezahlt wurden. Konfiguration unter Commerce > Configuration > Statuses.';
$_lang['setting_commerce.checkout_requires_account'] = 'Konto erforderlich';
$_lang['setting_commerce.checkout_requires_account_desc'] = 'Registrierung ist zwingend erforderlich und eine Gast-Bestellung ist nicht möglich. Dies wird den "Anmelden/Registrieren" Schritt zwingend aktivieren, unabhängig von checkout_show_account_step.';
$_lang['setting_commerce.checkout_show_account_step'] = 'Anmeldung/Registrierung';
$_lang['setting_commerce.checkout_show_account_step_desc'] = 'Wenn Ihre Kunden auch als Gast bestellen dürfen, können Sie diesen Schritt hiermit ausblenden.';
$_lang['setting_commerce.checkout_class'] = 'Checkout Klasse';
$_lang['setting_commerce.checkout_class_desc'] = 'Der FQN (fully qualified name) einer von <code>modmore\Commerce\Frontend\Checkout\Process</code> erbenden Klasse, die für diesen Checkout genutzt werden soll. Erweiterte Funktion, um den Checkout Prozess vollständig zu verändern. Für die meisten Fälle: <code>modmore\Commerce\Frontend\Checkout\Standard</code>.';
$_lang['setting_commerce.default_delivery_type'] = 'Standardliefermethode';
$_lang['setting_commerce.default_delivery_type_desc'] = 'Die ID der Lieferart die für Produkte verwendet werden soll, für die keine definiert ist.';
$_lang['setting_commerce.register_checkout_css'] = 'Checkout CSS registrieren';
$_lang['setting_commerce.register_checkout_css_desc'] = 'Wenn aktiviert, werden grundlegende CSS Stylesheets für Warenkorb- und Checkout-Seiten geladen.';
$_lang['setting_commerce.resourceproduct.sku_field'] = 'Feld für die EAN/SKU';
$_lang['setting_commerce.resourceproduct.sku_field_desc'] = 'Name des Feldes oder TV (Format "tv.feldname"), die als EAN/SKU des Produkts dienen soll.';
$_lang['setting_commerce.resourceproduct.name_field'] = 'Ressource-Produkt Namen Feld';
$_lang['setting_commerce.resourceproduct.name_field_desc'] = 'Der Name eines Ressourcen-Feldes, oder einer Template-Variable mit dem Präfix "tv.", um den Namen eines Ressourcen-Produkts zu setzen.';
$_lang['setting_commerce.resourceproduct.description_field'] = 'Ressource-Produkt Beschreibung Feld';
$_lang['setting_commerce.resourceproduct.description_field_desc'] = 'Der Name eines Ressourcen-Feldes, oder einer Template-Variable mit dem Präfix "tv.", um die Beschreibung eines Ressourcen-Produkts zu setzen.';
$_lang['setting_commerce.resourceproduct.price_field'] = 'Ressource-Produkt Preis Feld';
$_lang['setting_commerce.resourceproduct.price_field_desc'] = 'Der Name eines Ressourcen-Feldes, oder einer Template-Variable mit dem Präfix "tv.", um den Namen eines Ressourcen-Produkts zu setzen. Der Preis sollte entweder mit Dezimalstellen oder in Cents eingegeben werden, wenn die Einstellung commerce.resourceproduct.price_field_decimals deaktiviert ist.';
$_lang['setting_commerce.resourceproduct.pricing_field'] = 'Resource Prod. Pricing Field';
$_lang['setting_commerce.resourceproduct.pricing_field_desc'] = 'The name of a TV (prefixed with "tv.") that is set up as a Pricing TV type, which holds multi-currency prices plus optional price types, like sale and quantity discounts. Please see the Resource Products documentation for full set-up instructions.';
$_lang['setting_commerce.resourceproduct.price_field_decimals'] = 'Ressource-Produkt Preis enthält Dezimalstellen';
$_lang['setting_commerce.resourceproduct.price_field_decimals_desc'] = 'Aktivieren, wenn das Preis-Feld Dezimalstellen enthält (z.B. 19.50). Deaktivieren, wenn die Preise als vollen Integer in Cents eingegeben werden (z.B. 1950).';
$_lang['setting_commerce.resourceproduct.image_field'] = 'Ressource-Prod. Bild Feld';
$_lang['setting_commerce.resourceproduct.image_field_desc'] = 'Der Name eines Resource-Feldes, oder einer Template-Variable mit dem Präfix "tv.", welches(s) für das Haupt-Produkt Bild im Warenkorb/in der Bestellabwicklung verwendet werden soll.';
$_lang['setting_commerce.resourceproduct.stock_field'] = 'Ressource-Produkt Lagerbestand Feld';
$_lang['setting_commerce.resourceproduct.stock_field_desc'] = 'Der Name eines Ressourcen-Feldes, oder einer Template-Variable mit dem Präfix "tv.", um den Lagerbestand eines Ressourcen-Produkts davon zu holen. Diese TV sollte einen numerischen Wert haben.';
$_lang['setting_commerce.resourceproduct.stock_infinite_field'] = 'Resource Prod. Infinite Stock Field';
$_lang['setting_commerce.resourceproduct.stock_infinite_field_desc'] = 'The name of the infinite stock field, or template variable prefixed with "tv.", to use for a resource product that is always in stock. This should hold a boolean value.';
$_lang['setting_commerce.resourceproduct.weight_field'] = 'Ressource-Produkt Gewichts Feld';
$_lang['setting_commerce.resourceproduct.weight_field_desc'] = 'Der Name eines Ressourcen-Feldes, oder einer Template-Variable mit dem Präfix "tv.", um das Gewicht eines Ressourcen-Produkts zu setzen. Diese TV sollte einen numerischen Wert haben.';
$_lang['setting_commerce.resourceproduct.weight_unit_field'] = 'Ressource-Produkt Gewichtseinheit Feld';
$_lang['setting_commerce.resourceproduct.weight_unit_field_desc'] = 'Der Name eines Ressourcen-Feldes, oder einer Template-Variable mit dem Präfix "tv.", um die Gewichtseinheit eines Ressourcen-Produkts zu setzen. Diese TV sollte den Wert "kg", "lbs" oder ähnlich haben.';
$_lang['setting_commerce.resourceproduct.tax_group_field'] = 'Ressource-Produkt Steuergruppe Feld';
$_lang['setting_commerce.resourceproduct.tax_group_field_desc'] = 'Der Name eines Ressourcen-Feldes, oder einer Template-Variable mit dem Präfix "tv.", um die Steuergruppe eines Ressourcen-Produkts zu setzen. Diese TV sollte den Wert der ID der Steuergruppe, welches in Commerce > Konfiguration > Steuergruppen konfiguriert wird, haben.';
$_lang['setting_commerce.resourceproduct.delivery_type_field'] = 'Ressource-Produkt Versandart Feld';
$_lang['setting_commerce.resourceproduct.delivery_type_field_desc'] = 'Der Name eines Ressourcen-Feldes, oder einer Template-Variable mit dem Präfix "tv.", um die Versandart eines Ressourcen-Produkts zu setzen. Diese TV sollte den Wert der ID der Versandart, welches in Commerce > Konfiguration > Versandarten konfiguriert wird, haben.';
$_lang['setting_commerce.resourceproduct.barcode_field'] = 'Resource Prod. Barcode Feld';
$_lang['setting_commerce.resourceproduct.barcode_field_desc'] = 'Der Name eines Ressource-Feldes oder einer Template-Variable mit dem Präfix "tv." für das Barcodefeld eines Ressource-Produkts. Dieser sollte einen numerischen Wert enthalten.';
$_lang['setting_commerce.currency'] = 'Währung';
$_lang['setting_commerce.currency_desc'] = 'The currency to use for new orders, as identified by its 3 character Alpha Code (e.g. EUR or USD). As system setting, this is the default for orders and the product retail price. To sell in multiple currencies, create context settings with the "commerce.currency" key and the appropriate currency code, and then enable the use of the currencies via Commerce > Configuration > Currencies.';
$_lang['setting_commerce.default_weight_unit'] = 'Standard-Gewichtseinheit';
$_lang['setting_commerce.default_weight_unit_desc'] = 'Die Standard-Gewichtseinheit, die für Produkte verwendet werden soll, für die keine definiert ist. Im Regelfall "kg", "g", etc.';
$_lang['setting_commerce.allowed_weight_units'] = 'Zulässige Gewichtseinheiten';
$_lang['setting_commerce.allowed_weight_units_desc'] = 'Die Liste der Gewichtseinheiten, die für ein Produkt ausgewählt werden können. Am häufigsten und einige weniger häufige Einheiten werden unterstützt.';
$_lang['setting_commerce.allowed_length_units'] = 'Allowed Length Units';
$_lang['setting_commerce.allowed_length_units_desc'] = 'The list of length units that can be used. Most common units are supported.';
$_lang['setting_commerce.mode'] = 'Modus';
$_lang['setting_commerce.mode_desc'] = 'Der Modus in welchem sich der Shop derzeit befindet. Dies kann "Test", "Live" oder "Deaktiviert" sein.'; // The mode names between quotes should NOT be translated
$_lang['setting_commerce.taxjar.api_key'] = 'TaxJar API-Schlüssel';
$_lang['setting_commerce.taxjar.api_key_desc'] = 'Der API Schlüssel für die Taxjar Umsatzsteuer-Integration. <a href="https://docs.modmore.com/en/Commerce/v1/Modules/Taxes/TaxJar.html" target="_blank">Lesen Sie die TaxJar Dokumentation für weitere Informationen.</a>';
$_lang['setting_commerce.taxjar.nexus_country'] = 'TaxJar Nexus Land'; // Nexus is a place of business, for tax purposes.
$_lang['setting_commerce.taxjar.nexus_country_desc'] = 'Der Ländercode, wo sich Ihr Nexus befindet. <a href="https://docs.modmore.com/en/Commerce/v1/Modules/Taxes/TaxJar.html" target="_blank">Lesen Sie die TaxJar Dokumentation für weitere Informationen.</a>';
$_lang['setting_commerce.taxjar.nexus_state'] = 'TaxJar Nexus Bundesland';
$_lang['setting_commerce.taxjar.nexus_state_desc'] = 'Das Bundesland Code, wo sich Ihr Nexus befindet. <a href="https://docs.modmore.com/en/Commerce/v1/Modules/Taxes/TaxJar.html" target="_blank">Lesen Sie die TaxJar Dokumentation für weitere Informationen.</a>';
$_lang['setting_commerce.taxjar.nexus_zip'] = 'TaxJar Nexus Postleitzahl';
$_lang['setting_commerce.taxjar.nexus_zip_desc'] = 'Die Postleitzahl, wo sich Ihr Nexus befindet. <a href="https://docs.modmore.com/en/Commerce/v1/Modules/Taxes/TaxJar.html" target="_blank">Lesen Sie die TaxJar Dokumentation für weitere Informationen.</a>';
$_lang['setting_commerce.email_from'] = 'E-Mail von der Adresse';
$_lang['setting_commerce.email_from_desc'] = 'Die E-Mail Adresse welche für das "Von" Feld genutzt wird. Wird dieses Feld leer gelassen, wird die Standardeinstellung "emailsender" genommen.';
$_lang['setting_commerce.email_reply_to'] = 'E-Mail Antwortadresse';
$_lang['setting_commerce.email_reply_to_desc'] = 'Die E-Mail Adresse welche als "Antwortadresse" genutzt werden soll, hilfreich um eine "no-reply" Adresse von dem Formular-Versender zu einer "Helpdesk"-Adresse zu leiten. Wird dieses Feld leer gelassen, wird als Standard-Wert die "commerce.email_from" Einstellung, oder die "emailsender" Einstellung genommen.';
$_lang['setting_commerce.email_header_url'] = 'E-Mail Header Bild';
$_lang['setting_commerce.email_header_url_desc'] = 'Eine absolute URL (einschließlich <code>https://</code> und Ihrer vollständigen Website-URL) zu einem Bild, das als Header in auftragsbezogenen E-Mails verwendet werden soll. In den Standardvorlagen wird dieses Bild als 500x120px breites Bild angezeigt.';
$_lang['setting_commerce.email_footer_text'] = 'E-Mail Footer Text';
$_lang['setting_commerce.email_footer_text_desc'] = 'Kurztext (kann HTML enthalten) zum Einfügen in die Fußzeile von auftragsbezogenen E-Mails. Wenn Sie das Feld leer lassen, wird stattdessen Ihr Website-Name verwendet.';
$_lang['setting_commerce.shipping_total_field'] = 'Versand Bestellung Feld "Gesamt"';
$_lang['setting_commerce.shipping_total_field_desc'] = 'Legen Sie dies im Bestellfeld fest, das verwendet werden soll, um zu bestimmen, ob eine Versandart für eine Bestellung verwendet werden kann. Dies wird mit der konfigurierten minimalen und maximalen Bestellmenge verwendet. Gültige Werte sind unter anderem "total", "total_before_tax" (der Gesamtbetrag vor der Mehrwertsteuerberechnung, wenn tax_calculation auf inklusiv gesetzt ist, einschließlich Mehrwertsteuer) oder "total_ex_tax" (die Summe ohne Mehrwertsteuer, unabhängig von der Einstellung tax_calculation).';

$_lang['setting_commerce.media.source'] = 'Medienquelle';
$_lang['setting_commerce.media.source_desc'] = 'Die Standardmedienquelle, die beim Öffnen des Medienbrowsers verwendet werden soll. Beachten Sie, dass Commerce nicht alle Produktmedien zwingt, diese Medienquelle zu verwenden, daher müssen Sie möglicherweise auch den Zugriff auf andere Medienquellen mithilfe der MODX-Zugriffsberechtigungen einschränken.';
$_lang['setting_commerce.media.base_url'] = 'Basis-URL';
$_lang['setting_commerce.media.base_url_desc'] = 'Die Basis-URL innerhalb der ausgewählten Medienquelle, die standardmäßig im Medienbrowser geöffnet werden soll.';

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
