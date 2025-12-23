<?php

$_lang['area_checkout'] = 'Verificar';
$_lang['area_models'] = 'Modelos';
$_lang['area_resources'] = 'Recursos';
$_lang['area_resource_product'] = 'Producto del Recurso';
$_lang['area_taxes'] = 'Impuestos';
$_lang['area_taxes_taxjar'] = 'Taxjar (Impuesto de Ventas en Estados Unidos)';
$_lang['area_theming'] = 'Temas y plantillas';
$_lang['area_invoice'] = 'Invoices';
$_lang['area_statuses'] = 'Estados y flujo de trabajo';
$_lang['area_configuration'] = 'Configuración';
$_lang['area_shop_configuration'] = 'Configuración de la tienda'; // deprecated in favour of "configuration"
$_lang['area_email'] = 'Correo electrónico y notificaciones';
$_lang['area_media'] = 'Media';
$_lang['area_matrix'] = 'Matrix';
$_lang['area_scheduled_tasks'] = 'Scheduled Tasks';


$_lang['setting_commerce.classes.new_order'] = 'Nueva clase de orden';
$_lang['setting_commerce.classes.new_order_desc'] = 'Sólo para uso de usuarios avanzados. Usar la clase derivada comCarOrder para pedidos recién creados.';
$_lang['setting_commerce.classes.processing_order'] = 'Clase de la orden de procesamiento';
$_lang['setting_commerce.classes.processing_order_desc'] = 'Sólo para usuarios avanzados. Usar la clase derivada de comProcessingOrder para pedidos que se encuentran en el estado de procesado.';
$_lang['setting_commerce.classes.completed_order'] = 'Terminado clase de orden';
$_lang['setting_commerce.classes.completed_order_desc'] = 'Sólo para usuarios avanzados. Usar la clase derivada comCompletedOrder para órdenes que son completadas o archivadas.';
$_lang['setting_commerce.classes.cancelled_order'] = 'Cancelada orden de clase';
$_lang['setting_commerce.classes.cancelled_order_desc'] = 'Para usuarios avanzados solamente. Usar la clase derivada de comCancelleOrder para órdenes que han sido canceladas.';
$_lang['setting_commerce.cart_resource'] = 'Recursos de carrito';
$_lang['setting_commerce.cart_resource_desc'] = 'ID del recurso que mantiene el fragmento commerc.carrito para funcionar como la página del carrito.';
$_lang['setting_commerce.checkout_resource'] = 'Comprobación de recursos';
$_lang['setting_commerce.checkout_resource_desc'] = 'Identificación del recurso que mantiene el fragmento commer.checkout para funcionar como la página de pago.';
$_lang['setting_commerce.login_resource'] = 'Recurso de inicio de sesión';
$_lang['setting_commerce.login_resource_desc'] = 'Identificación del recurso que contiene la funcionalidad de inicio de sesión. Las publicaciones de pago de esta página para el paso de cuenta, usando la misma estructura de forma que el paquete de inicio de sesión para uso MODX.';
$_lang['setting_commerce.register_resource'] = 'Registro de recursos';
$_lang['setting_commerce.register_resource_desc'] = 'Identificación del recurso que contiene la funcionalidad suscripción/registro. Los enlaces de pago a esta página que ofrece al cliente crear una cuenta.';
$_lang['setting_commerce.shop_resource'] = 'Shop Resource';
$_lang['setting_commerce.shop_resource_desc'] = 'The ID of the resource that acts as the root of the shop. When left empty, this will fallback to your site_start system setting. The checkout links to this page if the cart is empty.';
$_lang['setting_commerce.order_resource'] = 'Order Resource';
$_lang['setting_commerce.order_resource_desc'] = 'The ID of the resource that holds the commerce.get_order snippet to see a single previous order. <a href="https://docs.modmore.com/en/Commerce/v1/Users/View_Orders.html" target="_blank">See the documentation for usage instructions</a>.';
$_lang['setting_commerce.orders_resource'] = 'Orders Resource';
$_lang['setting_commerce.orders_resource_desc'] = 'The ID of the resource that holds the commerce.get_orders snippet to list previous orders. <a href="https://docs.modmore.com/en/Commerce/v1/Users/View_Orders.html" target="_blank">See the documentation for usage instructions</a>.';

$_lang['setting_commerce.theme'] = 'Nombre del tema';
$_lang['setting_commerce.theme_desc'] = 'Name of a theme or templates folder to use for the cart, checkout, and dashboard of Commerce. By providing a comma separated list, the first theme (from left-to-right) that has a certain template will be used. The default theme is always used last, as fallback. Modules may register additional template paths, which override the default, but not your provided theme(s). <a href="https://docs.modmore.com/en/Commerce/v1/Front-end_Theming.html" target="_blank">Read more about theming in Commerce in the documentation.</a>';
$_lang['setting_commerce.themes_path'] = 'Ruta de temas';
$_lang['setting_commerce.themes_path_desc'] = 'The path to your custom theme or templates directory. The theme name will be appended to this path. The {core_path}, {base_path} and {assets_path} placeholders can be used in this setting. This can be a comma-separated listed of paths, which are checked in the order (left-to-right) they are provided. <a href="https://docs.modmore.com/en/Commerce/v1/Front-end_Theming.html" target="_blank">Read more about theming in Commerce in the documentation.</a>';
$_lang['setting_commerce.collections_view_tv_name'] = 'Collections View: TV Name';
$_lang['setting_commerce.collections_view_tv_name_desc'] = 'Set the name of your product(s) TV here. When using Collections, use the snippet "commerce.collections_view" as a Collections snippet renderer to add product information into the Collections View row. Name the column according to the product information you want to show. Column names: name, description, name_with_description, image, price, sku, stock, stock_infinite, weight, weight_unit, weight_with_unit.';

$_lang['setting_commerce.tax_calculation'] = 'Cálculo de impuestos';
$_lang['setting_commerce.tax_calculation_desc'] = 'Determina si el cálculo de impuestos debería considerar los precios de los productos ser incluidos en los impuesto, o excluirlo de estos. Establezca "incluir" o "excluir" respectivamente.'; // NOTE: the inclusive/exclusive text in the quotes should NOT be translated.
$_lang['setting_commerce.default_tax_group'] = 'Grupo de impuesto por defecto';
$_lang['setting_commerce.default_tax_group_desc'] = 'Usar la identificación del grupo de impuesto por defecto para productos que no tienen uno seleccionado.';
$_lang['setting_commerce.default_product'] = 'Default Product Type';
$_lang['setting_commerce.default_product_desc'] = 'The name of the product class to use by default when creating a product. This defaults to comProduct and can also be overridden on specific template variables.';
$_lang['setting_commerce.enabled_rte_textarea'] = 'Enable Rich Text Editor on TextArea Fields';
$_lang['setting_commerce.enabled_rte_textarea_desc'] = 'Add the class name "product-description" in this setting to enable a Rich Text Editor on the product description field. Module developers can also add their own list of fields that should be RTE enabled by adding the class names as comma-separated values.';
$_lang['setting_commerce.default_message_type'] = 'Default Order Message Type';
$_lang['setting_commerce.default_message_type_desc'] = 'The order message class to use by default for new order messages that are manually created.';
$_lang['setting_commerce.draft_status'] = 'Estado del borrador';
$_lang['setting_commerce.draft_status_desc'] = 'Usar la identificación del estado para nuevas órdenes en el estado borrador. Esto puede ser configurado en Commerce > Configuración > Estados.';
$_lang['setting_commerce.paid_status_change'] = 'Cambio de estado de pago';
$_lang['setting_commerce.paid_status_change_desc'] = 'Usar la identificación de cambio de estado para ordenes pedidas a través del Verificado cuando son pagados. Esto puede ser configurado de Commerce > Configuración > Estados.';
$_lang['setting_commerce.checkout_requires_account'] = 'Requiere cuenta';
$_lang['setting_commerce.checkout_requires_account_desc'] = 'Cuando habilitado, el cliente no es capaz de verificar como visitante. Esto también permite mostrar pasos de cuenta, no importa el valor de checkout_show_account_step.';
$_lang['setting_commerce.checkout_show_account_step'] = 'Mostrar paso de cuenta';
$_lang['setting_commerce.checkout_show_account_step_desc'] = 'Si necesitas que los clientes inicien sesión, puedes esconder este paso de la cuenta en esta configuración. ';
$_lang['setting_commerce.checkout_class'] = 'Clase de comprobación';
$_lang['setting_commerce.checkout_class_desc'] = 'El nombre completo cualificado de un clase niño <code>modmore\Commerce\Frontend\Checkout\Process</code> para usar para la comprobación. Esta es una función avanzada para cambiar la manera en que la comprobación trabaja completamente. Para la gran mayoría de usos, mantenga este conjunto a <code>modmore\Commerce\Frontend\Checkout\Standard</code>.';
$_lang['setting_commerce.default_delivery_type'] = 'Tipo de entrega por defecto';
$_lang['setting_commerce.default_delivery_type_desc'] = 'Usar el Identificador del Tipo Entrega para productos que no tienen uno en específico seleccionado.';
$_lang['setting_commerce.register_checkout_css'] = 'Registro de Comprobación CSS';
$_lang['setting_commerce.register_checkout_css_desc'] = 'Permitir automáticamente carga estilo básico CSS para el carrito y la página de comprobación.';
$_lang['setting_commerce.resourceproduct.sku_field'] = 'Recurso Prod. Campo SKU';
$_lang['setting_commerce.resourceproduct.sku_field_desc'] = 'Usar el nombre de un campo de recurso, una una variable prefijada de plantilla con "tv.", para el SKU de un producto de recurso.';
$_lang['setting_commerce.resourceproduct.name_field'] = 'Recurso Prod. Campo Nombre';
$_lang['setting_commerce.resourceproduct.name_field_desc'] = 'Usar el nombre de un campo de recurso, o la variable de plantilla prefijada con "tv.", para usar por el nombre de recurso de producto.';
$_lang['setting_commerce.resourceproduct.description_field'] = 'Recursos Prod. Descripción del campo';
$_lang['setting_commerce.resourceproduct.description_field_desc'] = 'Usar el nombre de un campo de recurso, o una variable de plantilla prefijada con "tv.", para la descripción de recurso del producto.';
$_lang['setting_commerce.resourceproduct.price_field'] = 'Recurso Prod. Campo de precio';
$_lang['setting_commerce.resourceproduct.price_field_desc'] = 'Usar el nombre de un campo de recurso, o la variable de plantilla prefijada con "tv." para el precio del producto de recurso. El precio debería ya sea establecerse en decimales o en centavos, cuando este inhabilitada la configuración commerce.resourceproduct.price_field_decimals.';
$_lang['setting_commerce.resourceproduct.pricing_field'] = 'Resource Prod. Pricing Field';
$_lang['setting_commerce.resourceproduct.pricing_field_desc'] = 'The name of a TV (prefixed with "tv.") that is set up as a Pricing TV type, which holds multi-currency prices plus optional price types, like sale and quantity discounts. Please see the Resource Products documentation for full set-up instructions.';
$_lang['setting_commerce.resourceproduct.price_field_decimals'] = 'Recurso Prod. Precio usa decimales';
$_lang['setting_commerce.resourceproduct.price_field_decimals_desc'] = 'Activar si tu campo de precio contiene decimales (por ejemplo, 19.50), desactivar si especificas precios como números enteros que representen centavos.';
$_lang['setting_commerce.resourceproduct.image_field'] = 'Campo de Recurso de Productos projetados';
$_lang['setting_commerce.resourceproduct.image_field_desc'] = 'El nombre de un campo de recurso, o variable de plantilla con prefix \'\'tv.\'\' para utilizar como producto primario y mostrar en la lista de checkout.';
$_lang['setting_commerce.resourceproduct.stock_field'] = 'Recurso Prod. Campo de Inventario';
$_lang['setting_commerce.resourceproduct.stock_field_desc'] = 'Usar el nombre de campo de recurso, o la variable de plantilla prefijada con "tv.", para el inventario de recurso de un producto. Esto debería tener un valor numérico.';
$_lang['setting_commerce.resourceproduct.stock_infinite_field'] = 'Resource Prod. Infinite Stock Field';
$_lang['setting_commerce.resourceproduct.stock_infinite_field_desc'] = 'The name of the infinite stock field, or template variable prefixed with "tv.", to use for a resource product that is always in stock. This should hold a boolean value.';
$_lang['setting_commerce.resourceproduct.weight_field'] = 'Recurso Prod. Campo de Peso';
$_lang['setting_commerce.resourceproduct.weight_field_desc'] = 'Usar el nombre de campo de recurso, o la variable de plantilla prefijada con "tv.", para el peso de recurso de un producto. Esto debería tener un valor numérico.';
$_lang['setting_commerce.resourceproduct.weight_unit_field'] = 'Recurso Prod. Campo de la unidad de peso';
$_lang['setting_commerce.resourceproduct.weight_unit_field_desc'] = 'Usar el nombre de campo de recurso, o la variable de plantilla prefijada con "tv.", para para la unidad de peso del recurso de un producto. Esto debería tener un valor de "kg", "lbs" o unidades similares.';
$_lang['setting_commerce.resourceproduct.tax_group_field'] = 'Recurso Prod. Campo de Grupo de Impuestos';
$_lang['setting_commerce.resourceproduct.tax_group_field_desc'] = 'Usar el nombre de un campo de recurso, o una variable de plantilla el prefijo "tv.", para el grupo de impuestos de un producto de recursos. Esto debe tener el valor de ID de impuesto los grupos configurado en Commerce > Configuración > Grupos de Impuestos.';
$_lang['setting_commerce.resourceproduct.delivery_type_field'] = 'Recursos Prod. Campo tipo envío';
$_lang['setting_commerce.resourceproduct.delivery_type_field_desc'] = 'Usar el nombre de un campo de recurso, o una variable de plantilla el prefijo "tv.", para el tipo de envío de un producto de recurso. Esto debe tener el valor de ID de tipo de envío configurado en Commerce > Configuración > Tipos de Envío.';
$_lang['setting_commerce.resourceproduct.barcode_field'] = 'Resource Prod. Barcode Field';
$_lang['setting_commerce.resourceproduct.barcode_field_desc'] = 'The name of a resource field, or template variable prefixed with "tv.", to use for the barcode field on a resource product. This should hold a numeric value.';
$_lang['setting_commerce.currency'] = 'Moneda';
$_lang['setting_commerce.currency_desc'] = 'The currency to use for new orders, as identified by its 3 character Alpha Code (e.g. EUR or USD). As system setting, this is the default for orders and the product retail price. To sell in multiple currencies, create context settings with the "commerce.currency" key and the appropriate currency code, and then enable the use of the currencies via Commerce > Configuration > Currencies.';
$_lang['setting_commerce.default_weight_unit'] = 'Unidad de peso por defecto';
$_lang['setting_commerce.default_weight_unit_desc'] = 'La unidad de peso por defecto a usar cuando un producto no tiene ninguna seleccionada. Esto debería ser "kg", "lbs", o unidades similares.';
$_lang['setting_commerce.allowed_weight_units'] = 'Permitir unidades de peso';
$_lang['setting_commerce.allowed_weight_units_desc'] = 'La lista de unidades de peso puede ser seleccionada para un producto. Una más comunes, otras menos, unidades son compatibles.';
$_lang['setting_commerce.allowed_length_units'] = 'Allowed Length Units';
$_lang['setting_commerce.allowed_length_units_desc'] = 'The list of length units that can be used. Most common units are supported.';
$_lang['setting_commerce.mode'] = 'Modo';
$_lang['setting_commerce.mode_desc'] = 'El modo de compra por los momentos está encendido. Este puede ser "prueba", "en vivo" o "deshabilitado".'; // The mode names between quotes should NOT be translated
$_lang['setting_commerce.taxjar.api_key'] = 'TaxJar API Key';
$_lang['setting_commerce.taxjar.api_key_desc'] = 'El API Key para la integración de impuestos de ventas de Taxjar. <a href="https://docs.modmore.com/en/Commerce/v1/Modules/Taxes/TaxJar.html" target="_blank">Lee la documentación de Taxjar para más información.</a>';
$_lang['setting_commerce.taxjar.nexus_country'] = 'Taxjar Nexus País'; // Nexus is a place of business, for tax purposes.
$_lang['setting_commerce.taxjar.nexus_country_desc'] = 'El código de país donde tu nexus es localizado. <a href="https://docs.modmore.com/en/Commerce/v1/Modules/Taxes/TaxJar.html" target="_blank">Lee la documentación de Taxjar para más información.</a>';
$_lang['setting_commerce.taxjar.nexus_state'] = 'Taxjar Nexus Estado';
$_lang['setting_commerce.taxjar.nexus_state_desc'] = 'El código de estado donde tu nexos está localizado <a href="https://docs.modmore.com/en/Commerce/v1/Modules/Taxes/TaxJar.html" target="_blank">Lee la documentación de Taxjar para más información.</a>';
$_lang['setting_commerce.taxjar.nexus_zip'] = 'Taxjar Nexus Zip';
$_lang['setting_commerce.taxjar.nexus_zip_desc'] = 'El código Zip donde tu nexus está localizado <a href="https://docs.modmore.com/en/Commerce/v1/Modules/Taxes/TaxJar.html" target="_blank">Lee la documentación de Taxjar para más información.</a>';
$_lang['setting_commerce.email_from'] = 'Correo electrónico de la dirección';
$_lang['setting_commerce.email_from_desc'] = 'El correo electrónico a usar como la dirección "De". Cuando se deja vacío, este establece el valor de la configuración del emisor por defecto.';
$_lang['setting_commerce.email_reply_to'] = 'Responder correo electrónico a la dirección';
$_lang['setting_commerce.email_reply_to_desc'] = 'Usar la dirección de correo electrónico como la dirección "Responde a", lo cual es útil para apuntar hacia tu asistente de ayuda cuando está usando una dirección que noreply para la dirección "De". Cuando se deja vacío, este establece el valor de configuración commerce.email_from por defecto, o la configuración del emisor si este también es dejada vacía.';
$_lang['setting_commerce.email_header_url'] = 'Email Header Image';
$_lang['setting_commerce.email_header_url_desc'] = 'An absolute url (include <code>https://</code> and your full site url) to an image to use as the header in order-related emails. In the default templates, this image will be shown as a 500x120px wide image.';
$_lang['setting_commerce.email_footer_text'] = 'Email Footer Text';
$_lang['setting_commerce.email_footer_text_desc'] = 'Short text (can include HTML) to insert in the footer of order-related emails. When left empty, your site name will be used instead.';
$_lang['setting_commerce.shipping_total_field'] = 'Campo de Envío de Orden Total';
$_lang['setting_commerce.shipping_total_field_desc'] = 'Seleccione este para que el campo de orden a usar determine si el método de envío puede ser usado en una orden. Esto es usado con un mínimo y un máximo total de orden. Esto puede ser establecido, junto a otros, "total", "total_antes_impuestos" (el total antes que se realice el cálculo de impuestos; si impuesto_cálculo es establecido en inclusivo, esto puede incluir impuestos), o total_ex_impuesto (el total sin impuesto, no importa la configuración de impuesto_cálculo).';

$_lang['setting_commerce.media.source'] = 'Media Source';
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
