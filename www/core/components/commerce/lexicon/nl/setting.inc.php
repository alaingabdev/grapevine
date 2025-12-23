<?php

$_lang['area_checkout'] = 'Afrekenen';
$_lang['area_models'] = 'Modellen';
$_lang['area_resources'] = 'Documenten';
$_lang['area_resource_product'] = 'Document Producten';
$_lang['area_taxes'] = 'Belastingen';
$_lang['area_taxes_taxjar'] = 'TaxJar (Amerikaanse verkoopbelasting)';
$_lang['area_theming'] = 'Thema\'s & Templates';
$_lang['area_invoice'] = 'Facturen';
$_lang['area_statuses'] = 'Statussen & Workflow';
$_lang['area_configuration'] = 'Configuratie';
$_lang['area_shop_configuration'] = 'Webshop Configuratie'; // deprecated in favour of "configuration"
$_lang['area_email'] = 'E-mail & Notificaties';
$_lang['area_media'] = 'Media';
$_lang['area_matrix'] = 'Matrix';
$_lang['area_scheduled_tasks'] = 'Scheduled Tasks';


$_lang['setting_commerce.classes.new_order'] = 'Class voor nieuwe bestellingen';
$_lang['setting_commerce.classes.new_order_desc'] = 'Alleen voor geavanceerde gebruikers. Een comCartOrder afgeleide class om te gebruiken voor nieuw aangemaakte bestellingen.';
$_lang['setting_commerce.classes.processing_order'] = 'Class voor bestellingen in verwerking';
$_lang['setting_commerce.classes.processing_order_desc'] = 'Alleen voor geavanceerde gebruikers. Een comProcessingOrder afgeleide class om te gebruiken voor bestellingen die verwerkt worden.';
$_lang['setting_commerce.classes.completed_order'] = 'Class voor afgeronde bestellingen';
$_lang['setting_commerce.classes.completed_order_desc'] = 'Alleen voor geavanceerde gebruikers. Een comCompletedOrder afgeleide class om te gebruiken voor bestellingen die voltooid, of gearchiveerd, zijn.';
$_lang['setting_commerce.classes.cancelled_order'] = 'Class voor geannuleerde bestellingen';
$_lang['setting_commerce.classes.cancelled_order_desc'] = 'Alleen voor geavanceerde gebruikers. Een comCancelledOrder afgeleide class om te gebruiken voor bestellingen die geannuleerd zijn.';
$_lang['setting_commerce.cart_resource'] = 'Winkelwagen document';
$_lang['setting_commerce.cart_resource_desc'] = 'ID van het document dat de commerce.cart snippet bevat om als winkelwagen pagina dienst te doen.';
$_lang['setting_commerce.checkout_resource'] = 'Checkout document';
$_lang['setting_commerce.checkout_resource_desc'] = 'ID van het document dat de commerce.checkout snippet bevat om als checkout/afreken pagina dienst te doen.';
$_lang['setting_commerce.login_resource'] = 'Login document';
$_lang['setting_commerce.login_resource_desc'] = 'ID van het document dat een login snippet bevat. De checkout pagina POST naar deze pagina vanaf de account stap in de checkout, met dezelfde formulier structuur die de Login extra voor MODX gebruikt.';
$_lang['setting_commerce.register_resource'] = 'Registratie document';
$_lang['setting_commerce.register_resource_desc'] = 'ID van het document dat aanmelding/registratie functionaliteiten bevat. De checkout bevat een koppeling naar deze pagina om een account aan te maken.';
$_lang['setting_commerce.shop_resource'] = 'Winkel resource';
$_lang['setting_commerce.shop_resource_desc'] = 'Het ID van de pagina die als hoofdmap van de winkel fungeert. Als dit leeg is, zal de site_start instelling worden gebruikt. De checkout linkt naar deze pagina op het moment dat de winkelwagen leeg is.';
$_lang['setting_commerce.order_resource'] = 'Bestelling resource';
$_lang['setting_commerce.order_resource_desc'] = 'Het ID van een resource waarop de commerce.get_order snippet gebruikt wordt om een vorige bestelling te bekijken. <a href="https://docs.modmore.com/en/Commerce/v1/Users/View_Orders.html" target="_blank">Zie de documentatie voor instructies</a>.';
$_lang['setting_commerce.orders_resource'] = 'Bestellingen resource';
$_lang['setting_commerce.orders_resource_desc'] = 'Het ID van een resource waarop de commerce.get_orders snippet gebruikt wordt om een overzicht van vorige bestellingen te bekijken. <a href="https://docs.modmore.com/en/Commerce/v1/Users/View_Orders.html" target="_blank">Zie de documentatie voor instructies</a>.';

$_lang['setting_commerce.theme'] = 'Themanaam';
$_lang['setting_commerce.theme_desc'] = 'Name of a theme or templates folder to use for the cart, checkout, and dashboard of Commerce. By providing a comma separated list, the first theme (from left-to-right) that has a certain template will be used. The default theme is always used last, as fallback. Modules may register additional template paths, which override the default, but not your provided theme(s). <a href="https://docs.modmore.com/en/Commerce/v1/Front-end_Theming.html" target="_blank">Read more about theming in Commerce in the documentation.</a>';
$_lang['setting_commerce.themes_path'] = 'Thema\'s pad';
$_lang['setting_commerce.themes_path_desc'] = 'The path to your custom theme or templates directory. The theme name will be appended to this path. The {core_path}, {base_path} and {assets_path} placeholders can be used in this setting. This can be a comma-separated listed of paths, which are checked in the order (left-to-right) they are provided. <a href="https://docs.modmore.com/en/Commerce/v1/Front-end_Theming.html" target="_blank">Read more about theming in Commerce in the documentation.</a>';
$_lang['setting_commerce.collections_view_tv_name'] = 'Collections View: TV Name';
$_lang['setting_commerce.collections_view_tv_name_desc'] = 'Set the name of your product(s) TV here. When using Collections, use the snippet "commerce.collections_view" as a Collections snippet renderer to add product information into the Collections View row. Name the column according to the product information you want to show. Column names: name, description, name_with_description, image, price, sku, stock, stock_infinite, weight, weight_unit, weight_with_unit.';

$_lang['setting_commerce.tax_calculation'] = 'Belasting berekening';
$_lang['setting_commerce.tax_calculation_desc'] = 'Bepaalt of de belastingberekening product prijzen als inclusief of exclusief de BTW moet zien. Stel de waarde in op "inclusive" of "exclusive".'; // NOTE: the inclusive/exclusive text in the quotes should NOT be translated.
$_lang['setting_commerce.default_tax_group'] = 'Standaard belastinggroep';
$_lang['setting_commerce.default_tax_group_desc'] = 'ID van de standaard belastinggroep die producten moeten gebruiken waar nog geen belastinggroep voor is geselecteerd.';
$_lang['setting_commerce.default_product'] = 'Standaard product type';
$_lang['setting_commerce.default_product_desc'] = 'Naam van een product class die standaard gebruikt moet worden als een product wordt aangemaakt. Dit is standaard comProduct, en kan ook op specifieke template variabelen worden overschreven.';
$_lang['setting_commerce.enabled_rte_textarea'] = 'Enable Rich Text Editor on TextArea Fields';
$_lang['setting_commerce.enabled_rte_textarea_desc'] = 'Add the class name "product-description" in this setting to enable a Rich Text Editor on the product description field. Module developers can also add their own list of fields that should be RTE enabled by adding the class names as comma-separated values.';
$_lang['setting_commerce.default_message_type'] = 'Default Order Message Type';
$_lang['setting_commerce.default_message_type_desc'] = 'The order message class to use by default for new order messages that are manually created.';
$_lang['setting_commerce.draft_status'] = 'Concept status';
$_lang['setting_commerce.draft_status_desc'] = 'ID van de status om te gebruiken voor nieuwe bestelling in concept status. Dit kan via Commerce > Configuratie > Statusen worden beheerd.';
$_lang['setting_commerce.paid_status_change'] = 'Statuswijziging na betaling';
$_lang['setting_commerce.paid_status_change_desc'] = 'ID van de statuswijziging om te gebruiken voor bestellingen die in de checkout worden geplaatst, op het moment dat deze als betaald worden gemarkeerd. Dit kan via Commerce > Configuratie > Statuses worden beheerd.';
$_lang['setting_commerce.checkout_requires_account'] = 'Account Verplicht';
$_lang['setting_commerce.checkout_requires_account_desc'] = 'Als deze instelling is ingeschakeld wordt de klant niet de mogelijkheid geboden om als gast te betalen. De account stop wordt dan ook altijd getoond, ongeacht de waarde van de checkout_show_acount_step instelling.';
$_lang['setting_commerce.checkout_show_account_step'] = 'Toon Account stap';
$_lang['setting_commerce.checkout_show_account_step_desc'] = 'Als het niet nodig is om klanten in te laten loggen, dan kan met deze instelling de account stap worden verborgen. ';
$_lang['setting_commerce.checkout_class'] = 'Checkout Class';
$_lang['setting_commerce.checkout_class_desc'] = 'De volledige class name van een <code>modmore\Commerce\Frontend\Checkout\Process</code> derivatieve class om voor de checkout te gebruiken. Dit is een geavanceerde functie om de checkout functionaliteit compleet te wijzigen. Voor vrijwel alle toepassingen kan dit blijven staan op de standaard <code>modmore\Commerce\Frontend\Checkout\Standard</code>.';
$_lang['setting_commerce.default_delivery_type'] = 'Standaard leveringstype';
$_lang['setting_commerce.default_delivery_type_desc'] = 'ID van het leveringstype dat voor producten gebruikt moet worden waar nog geen leveringstype voor is gekozen.';
$_lang['setting_commerce.register_checkout_css'] = 'Laad checkout CSS in';
$_lang['setting_commerce.register_checkout_css_desc'] = 'Schakel in om automatisch fundamentele CSS styling voor de winkelwagen en afreken pagina\'s te laden.';
$_lang['setting_commerce.resourceproduct.sku_field'] = 'Document product SKU veld';
$_lang['setting_commerce.resourceproduct.sku_field_desc'] = 'Naam van een documentveld, of template variabele met een "tv." prefix, om voor resource producten te gebruiken als SKU.';
$_lang['setting_commerce.resourceproduct.name_field'] = 'Document product naamveld';
$_lang['setting_commerce.resourceproduct.name_field_desc'] = 'Naam van een documentveld, of template variabele met een "tv." prefix, om voor resource producten te gebruiken als de naam van het product.';
$_lang['setting_commerce.resourceproduct.description_field'] = 'Document product omschrijvingsveld';
$_lang['setting_commerce.resourceproduct.description_field_desc'] = 'Naam van een documentveld, of template variabele met een "tv." prefix, om voor resource producten te gebruiken als omschrijving van het product.';
$_lang['setting_commerce.resourceproduct.price_field'] = 'Document product prijsveld';
$_lang['setting_commerce.resourceproduct.price_field_desc'] = 'Naam van een documentveld, of template variabele met een "tv." prefix, om voor resource producten te gebruiken als prijsveld. De prijs moet of met decimals worden ingevoerd, of als centen, afhankelijk van de commerce.resourceproduct.price_field_decimals instelling.';
$_lang['setting_commerce.resourceproduct.pricing_field'] = 'Resource Prod. Pricing Field';
$_lang['setting_commerce.resourceproduct.pricing_field_desc'] = 'The name of a TV (prefixed with "tv.") that is set up as a Pricing TV type, which holds multi-currency prices plus optional price types, like sale and quantity discounts. Please see the Resource Products documentation for full set-up instructions.';
$_lang['setting_commerce.resourceproduct.price_field_decimals'] = 'Document product prijs gebruikt decimalen';
$_lang['setting_commerce.resourceproduct.price_field_decimals_desc'] = 'Schakel in als het veld voor prijzen decimalen bevat (bijvoorbeeld 19,50), schakel uit als u prijzen als integer nummers opgeeft in centen.';
$_lang['setting_commerce.resourceproduct.image_field'] = 'Document product afbeelding veld';
$_lang['setting_commerce.resourceproduct.image_field_desc'] = 'Naam van een documentveld, of template variabele met een "tv." prefix, om voor resource producten te gebruiken als de primaire afbeelding van het product.';
$_lang['setting_commerce.resourceproduct.stock_field'] = 'Document product voorraad veld';
$_lang['setting_commerce.resourceproduct.stock_field_desc'] = 'Naam van een documentveld, of template variabele met een "tv." prefix, om voor resource producten te gebruiken voor de voorraad van het product. Dit veld moet een numerieke waarde bevatten.';
$_lang['setting_commerce.resourceproduct.stock_infinite_field'] = 'Resource Prod. Infinite Stock Field';
$_lang['setting_commerce.resourceproduct.stock_infinite_field_desc'] = 'The name of the infinite stock field, or template variable prefixed with "tv.", to use for a resource product that is always in stock. This should hold a boolean value.';
$_lang['setting_commerce.resourceproduct.weight_field'] = 'Document product gewicht veld';
$_lang['setting_commerce.resourceproduct.weight_field_desc'] = 'Naam van een documentveld, of template variabele met een "tv." prefix, om voor resource producten te gebruiken voor het gewicht. Dit veld moet een numerieke waarde bevatten.';
$_lang['setting_commerce.resourceproduct.weight_unit_field'] = 'Document product gewichtseenheid veld';
$_lang['setting_commerce.resourceproduct.weight_unit_field_desc'] = 'Naam van een documentveld, of template variabele met een "tv." prefix, om voor resource producten te gebruiken als de gewichtseenheid. Dit moet een waarde als "kg", "lbs" of vergelijkbaar bevatten.';
$_lang['setting_commerce.resourceproduct.tax_group_field'] = 'Document product belastinggroep veld';
$_lang['setting_commerce.resourceproduct.tax_group_field_desc'] = 'Naam van een documentveld, of template variabele met een "tv." prefix, om voor resource producten te gebruiken voor de belastinggroep van het product. Dit moet het ID van de belastinggroep zijn zoals ingesteld in Commerce > Configuratie > Belastinggroepen.';
$_lang['setting_commerce.resourceproduct.delivery_type_field'] = 'Document product leveringstype veld';
$_lang['setting_commerce.resourceproduct.delivery_type_field_desc'] = 'Naam van een documentveld, of template variabele met een "tv." prefix, om voor resource producten te gebruiken voor het leveringstype van het product. Dit moet het ID van een leveringstype zijn zoals ingesteld in Commerce > Configuratie > Leveringstypes.';
$_lang['setting_commerce.resourceproduct.barcode_field'] = 'Document product barcodeveld';
$_lang['setting_commerce.resourceproduct.barcode_field_desc'] = 'Naam van een documentveld, of template variabele met een "tv." prefix, om voor resource producten te gebruiken voor de barcode. Dit veld moet een numerieke waarde bevatten.';
$_lang['setting_commerce.currency'] = 'Valuta';
$_lang['setting_commerce.currency_desc'] = 'De valuta voor nieuwe bestellingen, op basis van de 3-letterige alfacode (bijvoorbeeld EUR of USD). Als systeeminstelling wordt dit standaard gebruikt voor bestellingen. Om in meerdere valuta\'s te verkopen, maak je context instellingen aan met de key "commerce.currency" en de bijbehorende valuta code, en daarna activeer je de valuta\'s via Configuratie > Valuta\'s.';
$_lang['setting_commerce.default_weight_unit'] = 'Standaard gewichtseenheid';
$_lang['setting_commerce.default_weight_unit_desc'] = 'De standaard gewichtseenheid om te gebruiken als deze nog niet voor een product is gekozen. Dit moet een eenheid zijn als "kg", "lbs", of vergelijkbaar.';
$_lang['setting_commerce.allowed_weight_units'] = 'Toegestane gewichtseenheden';
$_lang['setting_commerce.allowed_weight_units_desc'] = 'Een lijst met toegestane gewichtseenheden die bij een product geselecteerd kan worden. De meestvoorkomende, en ook minder voorkomende, eenheden worden ondersteund.';
$_lang['setting_commerce.allowed_length_units'] = 'Toegestane lengte eenheden';
$_lang['setting_commerce.allowed_length_units_desc'] = 'Een lijst van toegestane eenheden voor lengtes. De meest gangbare eenheden zijn ondersteund.';
$_lang['setting_commerce.mode'] = 'Modus';
$_lang['setting_commerce.mode_desc'] = 'De huidige modus voor de webshop. Dit kan "test", "live", of "disabled" zijn.'; // The mode names between quotes should NOT be translated
$_lang['setting_commerce.taxjar.api_key'] = 'TaxJar API Key';
$_lang['setting_commerce.taxjar.api_key_desc'] = 'De API Key voor de TaxJar sales tax integratie. <a href="https://docs.modmore.com/en/Commerce/v1/Modules/Taxes/TaxJar.html" target="_blank">Zie de TaxJar documentatie voor meer informatie.</a>';
$_lang['setting_commerce.taxjar.nexus_country'] = 'TaxJar Nexus Landcode'; // Nexus is a place of business, for tax purposes.
$_lang['setting_commerce.taxjar.nexus_country_desc'] = 'De landcode voor het land waar de nexus zich bevindt. <a href="https://docs.modmore.com/en/Commerce/v1/Modules/Taxes/TaxJar.html" target="_blank">Zie de TaxJar documentatie voor meer informatie.</a>';
$_lang['setting_commerce.taxjar.nexus_state'] = 'TaxJar Nexus staat/provincie';
$_lang['setting_commerce.taxjar.nexus_state_desc'] = 'De afkorting van de staat waar uw nexus zich bevindt. <a href="https://docs.modmore.com/en/Commerce/v1/Modules/Taxes/TaxJar.html" target="_blank">Zie de TaxJar documentatie voor meer informatie.</a>';
$_lang['setting_commerce.taxjar.nexus_zip'] = 'TaxJar Nexus postcode';
$_lang['setting_commerce.taxjar.nexus_zip_desc'] = 'De postcode waar uw nexus zich bevindt. <a href="https://docs.modmore.com/en/Commerce/v1/Modules/Taxes/TaxJar.html" target="_blank">Zie de TaxJar documentatie voor meer informatie.</a>';
$_lang['setting_commerce.email_from'] = 'Email afzender adres';
$_lang['setting_commerce.email_from_desc'] = 'Het emailadres dat als afzender gebruikt zal worden. Als je dit leeg laat, wordt de waarde van de emailsender instelling gebruikt.';
$_lang['setting_commerce.email_reply_to'] = 'Email antwoordadres';
$_lang['setting_commerce.email_reply_to_desc'] = 'Het email adres dat gebruikt wordt als "Reply-To" adres, goed om te wijzen naar een helpdesk als het afzenderadres een noreply adres is. Als dit leeg is, wordt de waarde van de commerce.email_from instelling gebruikt, of de emailsender instelling.';
$_lang['setting_commerce.email_header_url'] = 'Email header afbeelding';
$_lang['setting_commerce.email_header_url_desc'] = 'Een absolute URL (gebruik <code>https://</code> en je volledige site link) naar een afbeelding die in bestelling-gerelateerde emailberichten moet worden getoond als header. In de standaard templates wordt een afbeelding van 500x120px verwacht.';
$_lang['setting_commerce.email_footer_text'] = 'Email footer tekst';
$_lang['setting_commerce.email_footer_text_desc'] = 'Een korte tekst (kan HTML bevatten) om in de footer van bestelling-gerelateerde emails te plaatsen. Als je deze instelling leeg laat zal de site naam gebruikt worden.';
$_lang['setting_commerce.shipping_total_field'] = 'Verzending ordertotaal veld';
$_lang['setting_commerce.shipping_total_field_desc'] = 'Stel dit in op het orderveld wat gebruikt moet worden om te bepalen of een verzendmethode gebruikt kan worden voor een order. Dit wordt gebruikt met het geconfigureerde minimum en maximum order bedrag. Geldige waarden zijn onder andere "total", "total_before_tax" (het totaalbedrag voordat de BTW berekening is gedaan; als tax_calculation is ingesteld op inclusive dan is dit inclusief de BTW), of "total_ex_tax" (het totaal zonder BTW, ongeacht de tax_calculation instelling).';

$_lang['setting_commerce.media.source'] = 'Mediabron';
$_lang['setting_commerce.media.source_desc'] = 'De standaard mediabron om te gebruiken als de media browser geopend wordt. Let erop dat Commerce niet forceert dat alle producten deze mediabron gebruiken, dus het kan nodig zijn om toegang tot andere mediabronnen met de MODX toegangscontrole te blokkeren.';
$_lang['setting_commerce.media.base_url'] = 'Base URL';
$_lang['setting_commerce.media.base_url_desc'] = 'De map binnen de geselecteerde mediabron die standaard geopend moet worden in de media browser.';

$_lang['setting_commerce.matrix.load_tvs'] = 'TVs laden in matrix';
$_lang['setting_commerce.matrix.load_tvs_desc'] = 'Voer een kommagescheiden lijst in van template variabelen die beschikbaar gemaakt moeten worden als placeholders in de templates van de matrix, voor de naam en SKU. Standaard document velden zijn automatisch beschikbaar. In de templates kun je TV waarden gebruiken met {{ resource.NAME_OF_TV }}.';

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
