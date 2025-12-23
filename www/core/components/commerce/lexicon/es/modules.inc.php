<?php

// Modules
$_lang['commerce.module'] = 'Módulo';
$_lang['commerce.find_modules'] = 'Encontrar los módulos disponibles';
$_lang['commerce.edit_module'] = 'Editar módulo';
$_lang['commerce.author'] = 'Autor';

// Module > Coupons
$_lang['commerce.module.coupons'] = 'Cupones';
$_lang['commerce.module.coupons.description'] = 'Agrega sección de cupones al administrador, y permite el procesamiento de cupones al carrito.';
$_lang['commerce.coupon'] = 'Cupón';
$_lang['commerce.coupon_code'] = 'Código de cupón';
$_lang['commerce.coupon_placeholder'] = 'CUPÓN-123-ABC';
$_lang['commerce.coupons'] = 'Cupones';
$_lang['commerce.coupon_applied'] = 'Aplicado </b>[[+code]]</b>para [[+discount]] discuento.';
$_lang['commerce.coupon_name'] = 'Cupón [[+code]]';
$_lang['commerce.code'] = 'Código';
$_lang['commerce.code.desc'] = 'The code the customer has to enter to claim the discount.';
$_lang['commerce.active_coupons'] = 'Cupones activos';
$_lang['commerce.expired_coupons'] = 'Cupones vencidos';
$_lang['commerce.coupon_usage'] = 'Uso de cupón';
$_lang['commerce.usage'] = 'Uso permitido';
$_lang['commerce.add_coupon'] = 'Añadir cupón';
$_lang['commerce.update_coupon'] = 'Cupón de actualización';
$_lang['commerce.enable_coupon'] = 'Activar el cupón';
$_lang['commerce.disable_coupon'] = 'Desactivar el cupón';
$_lang['commerce.delete_coupon'] = 'Eliminar el cupón';
$_lang['commerce.delete_coupon_named'] = 'Eliminar el cupón "[[+code]]"';
$_lang['commerce.discount_percentage'] = 'Porcentaje de descuento';
$_lang['commerce.discount_percentage.desc'] = 'Percentage with up to 4 decimals (e.g. 2.5 for a 2,5% discount)';
$_lang['commerce.available_from'] = 'Disponible desde';
$_lang['commerce.available_until'] = 'Disponible hasta';
$_lang['commerce.max_uses'] = 'Máximos usos';
$_lang['commerce.last_used'] = 'Último uso';
$_lang['commerce.times_used'] = 'Número de veces usado';
$_lang['commerce.enabled'] = 'Habilitado';
$_lang['commerce.time_between'] = 'Disponible entre';
$_lang['commerce.used_on'] = 'Utilizado en';
$_lang['commerce.do_you_have_a_coupon'] = '¿Tienes un cupón?';
$_lang['commerce.coupon_error.total_too_low'] = 'El cupón que trataste de usar sólo puede ser utilizado con una orden total de [[+minimum_order_total_formatted]].';
$_lang['commerce.coupon_error.total_too_high'] = 'El cupón que trataste de utilizar está limitado a las órdenes de un máximo de [[+maximum_order_total_formatted]].';
$_lang['commerce.coupon_error.not_yet_active'] = 'El cupón que trataste de usar no está activo aún, intenta otra vez en [[+available_from_formatted]].';
$_lang['commerce.coupon_error.expired'] = 'El cupón que trataste de usar expiró en [[+available_until_formatted]].';
$_lang['commerce.coupon_error.already_used'] = 'El cupón que trataste de usar ya fue utilizado.';
$_lang['commerce.coupon_error.disabled'] = 'El cupón que trataste de usar ya no está activo.';
$_lang['commerce.coupon_error.notfound'] = 'El cupón que trataste de usar no existe, asegúrate que lo has escrito correctamente.';
$_lang['commerce.coupon_error.already_applied'] = 'Ya hay un cupón aplicado a esta orden. Por favor, retire el otro cupón primero.';
$_lang['commerce.coupon_error.product_specific'] = 'Sorry, this coupon code is only valid on specific products.';
$_lang['commerce.coupon_error.not_enough_items'] = 'Please add at least [[+minimum_order_items]] products to your cart to use this coupon.';
$_lang['commerce.coupon_error.too_many_items'] = 'Sorry, this coupon is only valid for up to [[+maximum_order_items]] products.';
$_lang['commerce.validate_coupon'] = 'Validar cupón';
$_lang['commerce.coupon_added'] = '¡Cupón [[+code]] aplicado con éxito a tu orden!';
$_lang['commerce.remove_coupon'] = 'Quitar cupón';
$_lang['commerce.coupon_removed'] = 'Quitado cupón [[+code]] de tu orden.';

// Module > User Discounts
$_lang['commerce.module.user_discount'] = 'User & User Group Discounts';
$_lang['commerce.module.user_discount.description'] = 'Enables user and user group discounts, accessible from the Discounts > User Discounts and Discounts > User Group Discounts menu in the navigation after enabling the module.';
$_lang['commerce.discount_note'] = 'Admin note'; // like a "note to self" about why the discount is given, for admin use
$_lang['commerce.update_discount'] = 'Update Discount';
$_lang['commerce.delete_discount'] = 'Delete Discount';

$_lang['commerce.user_discount'] = 'User Discount';
$_lang['commerce.user_discounts'] = 'User Discounts';
$_lang['commerce.applied_user_discount'] = '[[+discount_percentage_formatted]] User Discount';
$_lang['commerce.discount_target.comUserDiscount'] = 'User';
$_lang['commerce.add_discount.comUserDiscount'] = 'Add User Discount';

$_lang['commerce.usergroup_discount'] = 'User Group Discount';
$_lang['commerce.usergroup_discounts'] = 'User Group Discounts';
$_lang['commerce.applied_usergroup_discount'] = '[[+discount_percentage_formatted]] User Group Discount';
$_lang['commerce.discount_target.comUserGroupDiscount'] = 'User Group';
$_lang['commerce.add_discount.comUserGroupDiscount'] = 'Add User Group Discount';

// Module > Free Products
$_lang['commerce.module.free_products'] = 'Free Product';
$_lang['commerce.module.free_products.description'] = 'Allow adding free products to the order automatically when conditions are met.';
$_lang['commerce.free_products'] = 'Free Products';
$_lang['commerce.discount_target.comFreeProductDiscount'] = 'Free Product';
$_lang['commerce.add_discount.comFreeProductDiscount'] = 'Add Free Product';
$_lang['commerce.module.free_products.order_excluded_products'] = 'Excluded Products';
$_lang['commerce.module.free_products.order_excluded_products.description'] = 'None of the selected products may be in the cart for the free products to be added.';
$_lang['commerce.module.free_products.order_one_of_products'] = 'Require one of Products';
$_lang['commerce.module.free_products.order_one_of_products.description'] = 'At least one of the selected products must be in the cart for the free products to be added.';
$_lang['commerce.module.free_products.order_required_products'] = 'Required Products';
$_lang['commerce.module.free_products.order_required_products.description'] = 'All of the selected products must be in the cart for the free products to be added.';

// Module > Hide Products Tab
$_lang['commerce.module.hideproducts'] = 'Ocultar pestaña de productos';
$_lang['commerce.module.hideproducts.description'] = 'Esconder la pestaña de productos de la consola del mercante. Esto es útil si estás usando un catálogo de producto diferente y no estás interesado en los productos que saturan el navegador principal.';

// Module > Customers
$_lang['commerce.module.customers'] = 'Clientes';
$_lang['commerce.module.customers.description'] = 'Agrega una nueva sección de clientes a la consola del mercante. Esto te permitirá navegar cuentas de usuario y ver su historial de órdenes, así como la lista de direcciones usada a través de la comprobación de invitados.';
$_lang['commerce.module.customers.registered'] = 'Registrado';
$_lang['commerce.module.customers.guests'] = 'Invitados';
$_lang['commerce.module.customers.username'] = 'Nombre de usuario';
$_lang['commerce.module.customers.order_count'] = 'Número de órdenes';
$_lang['commerce.module.customers.order_total'] = 'Total de la orden';
$_lang['commerce.module.customers.edit_user'] = 'Editar usuario';

// Module > Autofill GeoIP
$_lang['commerce.module.autofillgeoip'] = 'Autorrelleno GeoIP';
$_lang['commerce.module.autofillgeoip.description'] = 'Mira el país y, opcionalmente, el estado donde esta un cliente durante la comprobación. Esta información entonces es pre-rellanada en la Dirección, y disponible como {{ geolocated.country }} y {{ geolocated.region }} en el resto de la comprobación.';
$_lang['commerce.module.autofillgeoip.prefill_state'] = 'Estado de prellenado';
$_lang['commerce.module.autofillgeoip.prefill_state.description'] = 'Cuando no solo el país está activado pero también la región/estado, será pre-rellenado en el paso de dirección de la comprobación. Esto puede ser más útil si tu tienda virtual sirve primariamente en países grandes, como esta data no está tan precisa como el país.';
$_lang['commerce.module.autofillgeoip.token'] = 'Ficha de acceso';
$_lang['commerce.module.autofillgeoip.token.description'] = 'Si has pagado una suscripción para ipinfo.io, agrega la ficha de acceso que ellos te han proporcionado aquí. Una suscripción pagada solamente es necesitada por mas de 1000 peticiones por día. ';

// Module > Default Address
$_lang['commerce.module.defaultaddress'] = 'Dirección predeterminada';
$_lang['commerce.module.defaultaddress.description'] = 'Establece un país por defecto y el estado opcional durante la comprobación. Esto permita que normas fiscales sean procesadas tan pronto como el cliente agregue un producto a su carrito.';
$_lang['commerce.module.defaultaddress.default_country'] = 'País por defecto';
$_lang['commerce.module.defaultaddress.default_country.description'] = 'Elija el país por defecto.';
$_lang['commerce.module.defaultaddress.default_state'] = 'Estado por defecto';
$_lang['commerce.module.defaultaddress.default_state.description'] = 'Ingresa el estado por defecto para pre-rellenar en la comprobación.';

// Module > Basic Address Validation
$_lang['commerce.module.address_validation.basic'] = 'Validación de dirección básica';
$_lang['commerce.module.address_validation.basic.description'] = 'Valida el la dirección proporcionada por el cliente durante la comprobación para asegurarse que todo los campos requeridos son proporcionados, y que ciertos campos (como e-mail) tienen la sintaxis correcta.';
$_lang['commerce.module.address_validation.required_fields'] = 'Campos requeridos';
$_lang['commerce.module.address_validation.required_fields.description'] = 'Proporciona una lista separada por coma de campos que necesitan ser validados. Cada campo será comprobado si este no está vacío, y para los campos específicos (como correo electrónico y país) también ejecutará validaciones adicionales. Campos disponibles: nombre, apellido, compañía, dirección 1, dirección 2, dirección 3, código postal, ciudad, estado, país, teléfono, teléfono móvil, correo electrónico, notas.';
$_lang['commerce.module.address_validation.country'] = 'Validación de país';
$_lang['commerce.module.address_validation.country.description'] = 'Te permite restringir órdenes de países específicos, o colocar en la lista negra algunos países. Esto también valida el país, proveyendo un mensaje de error de campo específico si el país no existe. Si es cliente ingresa un país que no está permitido (ya sea que no está en la lista de países permitidos, o está en la lista de países no permitidos), el mensaje entonces se mostrará encima de la comprobación.';
$_lang['commerce.module.address_validation.country.allowed_countries'] = 'Países permitidos';
$_lang['commerce.module.address_validation.country.allowed_countries.description'] = 'Provee una lista separada por comas de los código de país que tu aceptas órdenes.';
$_lang['commerce.module.address_validation.country.disallowed_countries'] = 'Países no permitidos';
$_lang['commerce.module.address_validation.country.disallowed_countries.description'] = 'Utilizado solamente si Países Permitidos no está establecido. Especifique con una lista separada con comas de países que no aceptan órdenes.';
$_lang['commerce.address_validation.form_has_errors'] = 'Por favor, corrija los errores en su [[+type]].';
$_lang['commerce.address_validation.field_required'] = 'Este campo es requerido.';
$_lang['commerce.address_validation.invalid_email'] = 'No parece una dirección de correo electrónico válida.';
$_lang['commerce.address_validation.invalid_country'] = 'Por favor, seleccione un país válido.';
$_lang['commerce.address_validation.country_not_allowed'] = 'Disculpe, actualmente no aceptamos órdenes de [[+country]].';

// Module > Combine Products
$_lang['commerce.module.combineproducts'] = 'Combinar productos';
$_lang['commerce.module.combineproducts.description'] = 'Mira los productos en el carrito, y combina diferentes ítems de órdenes si estos comparten el mismo ID del producto, SKU y precio.';

$_lang['commerce.module.itemdata'] = 'Item Data';
$_lang['commerce.module.itemdata.description'] = 'Allows additional data fields to be sent along with an add-to-cart request, which will be stored alongside the order item.';
$_lang['commerce.module.itemdata.allowed_fields'] = 'Allowed fields';
$_lang['commerce.module.itemdata.allowed_fields.description'] = 'The field names that the cart will support. Fields with this name need to be submitted with the add-to-cart form request. Some of the fields you may choose to support are: <code>link</code> (send the ID of a resource in the request), <code>comment</code>, <code>name</code>, <code>description</code>, <code>price</code> (for "name your price"-type sites; note that the module would allows setting the price for <b>any</b> product!). You can also set abitrary field names, which wil then be stored in the order item properties.';

// Module > EU VAT
$_lang['commerce.module.euvat'] = 'UE IVA';
$_lang['commerce.module.euvat.vat_rate_name'] = '[[+country]] [[+rate]] IVA'; // Used for the name of the VAT rate for a country. Placeholders are [[+countryCode]], [[+country]] and [[+rate]] (which is "Standard", "Reduced" etc).
$_lang['commerce.module.euvat.description'] = 'El módulo que calcula la tasa IVA estándar para un producto, determinada por el país donde el cliente está, siguiente las regulaciones de la UE IVA introducidas en 2015.';
$_lang['commerce.euvat.use_country'] = 'Usar País';
$_lang['commerce.euvat.use_country.description'] = 'Para usar tasas de impuestos para un país específico, establece el código de país de ese país aquí. Si se deja vacío, la tas IVA para el país del cliente se usará.';
$_lang['commerce.euvat.applied_rate'] = 'Tasa de impuesto aplicada';
$_lang['commerce.euvat.applied_rate.standard'] = 'Estándar';
$_lang['commerce.euvat.applied_rate.reduced'] = 'Reducido';
$_lang['commerce.euvat.applied_rate.reduced1'] = 'Reducido';
$_lang['commerce.euvat.applied_rate.reduced2'] = 'Reducido';
$_lang['commerce.euvat.applied_rate.super_reduced'] = 'Super reducido';
$_lang['commerce.euvat.applied_rate.parking'] = 'Estacionamiento';
$_lang['commerce.euvat.applied_rate.description'] = 'Provea una lista separada por comas de las tasas a usar. La tasa proporcionada irá a través de tu lista hasta que se encuentre una tasa disponible. Las tasas posibles son: estándar, reducida, reducida1, reducida2, estacionamiento, super_reducida. Por ejemplo, establece esta a reducida1, reducida, estándar para usar la tasa reducida si está disponible, de lo contrario la tasa estándar.';
$_lang['commerce.euvat.reverse_charge'] = 'IVA Cuota Compensatoria';
$_lang['commerce.euvat.use_reverse_charge'] = '¿Usar mecanismo de Cuota Compensatoria?';
$_lang['commerce.euvat.use_reverse_charge.description'] = 'El mecanismo de cuota compensatoria es usada en ventas internacionales de negocio-a-negocio. Establece la tasa IVA al 0% para ordenes escogidas donde el vendedor y el consumidor están ambos en la UE, pero no en el mismo país, mientras que ambos tienen un mismo número de registro IVA válido. El cliente se convierte en responsable de llenar la factura de impuesto con su oficina de impuesto. Cuando usa el mecanismo de Cuota Compensatoria, el módulo validador IVA UE puede ser usado para aceptar y validar números de registro UE IVA para el consumidor. <b>Nota: no use la Cuota Compensatoria junto con un país definido. </b>';
$_lang['commerce.euvat.reverse_charge_exceptions'] = 'Países con Excepción de Cuota Compensatoria';
$_lang['commerce.euvat.reverse_charge_exceptions.description'] = 'Coloca este valor a lista separada por coma de códigos de país (que estén dentro de la UE) donde el mecanismo de inversión no debería ser aplicado. Esto significa, normalmente, que países donde el mercante tiene una oficina o tiene un IVA registrado.';

// Module > EU VAT Validator
$_lang['commerce.module.euvatvalidator'] = 'Validador de IVA de la UE';
$_lang['commerce.module.euvatvalidator.description'] = 'Válida un número de registro VAT contra el servicio web oficial VIES de la comisión europea. Agrega un campo con el nombre <code>dirección[billing][properties][vat_registration]</code> a tu paso de dirección en la comprobación, y revisa por errores en el registro_iva.';
$_lang['commerce.vat_registration'] = 'VAT Registration Number';
$_lang['commerce.vat_registration_valid'] = '¿Número de IVA válido?';
$_lang['commerce.vat_registration_checked_on'] = 'Número IVA revisado en';
$_lang['commerce.vat_registration_name'] = 'Nombre Registrado de IVA';
$_lang['commerce.vat_registration_invalid'] = 'El número de registro de IVA no parece ser válido. Por favor, asegúrese que no hay errores, y que debes proveer el código completo, incluyendo el código del país.';
$_lang['commerce.vat_registration_soap_unavailable'] = 'Unable to verify VAT registration due to VIES web service connection issue. Please try again in a few minutes.';
$_lang['commerce.vat_registration_ms_unavailable'] = 'Sorry, the VAT registration database for your country is currently unavailable so your VAT registration number cannot be verified. Please try again in a few minutes or continue without a VAT Number.';
$_lang['commerce.vat_registration_countrymismatch'] = 'El país y el número de registro IVA no parecen coincidir. Asegúrese de incluir el código de país correcto en el número de registro IVA y seleccionar el país correcto.';
$_lang['commerce.vat_registration_ms_unexpected_error'] = 'Your VAT registration could not be verified due to an unexpected error.';
$_lang['commerce.vat_registration_uk_vat_test_mode'] = 'UK VAT Test Mode';
$_lang['commerce.vat_registration_uk_vat_description'] = 'In order to test without using a real UK VAT number, you may enable the sandbox and <a target="_blank" rel="noopener noreferrer" href="https://raw.githubusercontent.com/hmrc/vat-registered-companies-api/master/public/api/conf/1.0/test-data/vrn.csv">use specific registration numbers for testing.</a>';
$_lang['commerce.vat_registration_uk_vat_use_sandbox'] = 'Use Sandbox';
$_lang['commerce.vat_registration_uk_vat_unavailable'] = 'Unable to verify VAT registration due to a HMRC web service connection issue. Please try again in a few minutes.';

$_lang['commerce.manualtax.rate'] = 'Tasa de impuesto';
$_lang['commerce.manualtax.rate.description'] = 'El porcentaje de impuesto a cobrar. Especifique el valor numérico con máximo 4 decimales.';
$_lang['commerce.manualtax.key'] = 'Clave de Impuesto';
$_lang['commerce.manualtax.key.description'] = 'La clave es usada en la vista de orden y reporte del vendedor. Debe ser único.';
$_lang['commerce.manualtax.name.description'] = 'El nombre de la tasa de impuestos es mostrada al consumidor.';

// Module > Update Stock
$_lang['commerce.module.updatestock'] = 'Actualización de inventario';
$_lang['commerce.module.updatestock.description'] = 'El módulo de Actualización de Inventario maneja automáticamente la actualización de niveles de inventario de productos cuando una orden es pagada totalmente. También permite el módulo de Aplicar Inventario si quieres prevenir que los clientes ordenen más de lo que hay en inventario.';
$_lang['commerce.module.enforcestock'] = 'Aplicar Inventario';
$_lang['commerce.module.enforcestock.description'] = 'Permite que el cliente no pueda agregar más productos a su carrito que la cantidad de productos que hay en el inventario. Esto activa el módulo Actualización de Inventario si quieres que Commerce automáticamente reduzca el inventario cuando las órdenes son completadas.';
$_lang['commerce.module.enforcestock.too_much'] = 'Lo sentimos, sólo tenemos [[+in_stock]] item(s) en inventario para el [[+product]].';
$_lang['commerce.module.enforcestock.out_of_stock'] = 'Lo sentimos, [[+product]] está agotado.';

// Module > TaxJar
$_lang['commerce.module.taxjar'] = 'Taxjar para Impuestos de Venta en EE. UU';
$_lang['commerce.module.taxjar.description'] = 'Integra tu comprobación con Taxjar para cálculos de impuesto de ventas precisas y automáticas a través de Estados Unidos. Requiere una Clave API de Taxjar y suscripción, a partir de 19$/mes.';
$_lang['commerce.taxjar.state_sales_tax'] = '[[+state]] Impuesto de Venta';
$_lang['commerce.taxjar.county_sales_tax'] = '[[+zip]] Impuesto de Venta del condado';
$_lang['commerce.taxjar.city_sales_tax'] = '[[+city]] Impuesto de Venta';
$_lang['commerce.taxjar.special_sales_tax'] = '[[+zip]] Impuesto de Venta del distrito';
//$_lang['commerce.taxjar.combined_sales_tax'] = 'Sales Tax';
$_lang['commerce.taxjar.api_key'] = 'TaxJar API Ficha';
$_lang['commerce.taxjar.api_key.description'] = 'La Ficha Api para API SmartCalcs Taxjar, encontrada en la consola de Taxjar en Account >SmartCalcs API.';
$_lang['commerce.taxjar.nexus_description'] = 'Abajo puedes configurar el tal llamado Nexus para tu negocio. Esta es una locación de donde puedes comprar o vender tus productos. Es requerido para el calculo de impuesto de ventas. Si tienes múltiples nexus, puedes configurar aquellos en la consola TaxJar SmartCalcs.';
$_lang['commerce.taxjar.nexus_state'] = 'Estado de Nexus';
$_lang['commerce.taxjar.nexus_zip'] = 'Nexo postal';
$_lang['commerce.taxjar.product_category'] = 'Categoría del Producto';
$_lang['commerce.taxjar.product_category.description'] = 'Escoge una de esas categorías si el producto es un producto de categoría eximida. Para productos no eximidos, dejar esto vacío.';
$_lang['commerce.taxjar.product_category.non_exempt'] = 'Otro (no-exento)';

// Module > User Profile Address
$_lang['commerce.module.userprofileaddress'] = 'Dirección del perfil de usuario';
$_lang['commerce.module.userprofileaddress.description'] = 'Cuando un usuario que haya iniciado sesión va a través de la comprobación, la dirección guardada en su Perfil de Usuario MODX será usada para pre-rellenar las direcciones.';
$_lang['commerce.module.userprofileaddress.prefill_address_types'] = 'Tipos de dirección de prerelleno';
$_lang['commerce.module.userprofileaddress.prefill_address_types.description'] = 'Lista de coma separadas de los tipos de dirección a pre-rellenar con información del usuario del perfil. Puede incluir facturación y compra de la caja.';
$_lang['commerce.module.userprofileaddress.update_profile_address'] = 'Actualizar dirección de perfil';
$_lang['commerce.module.userprofileaddress.update_profile_address.description'] = 'Cuando permitido y una entrada de forma no vacía con el nombre <code>dirección[shipping][properties][update_profile]</code> o <code>dirección[billing][properties][update_profile]</code> es suministrado con la dirección, la compra actualizada o la dirección de facturación debe ser guardada en el perfil del usuario cuando la validación pase. Note como puedes usar solo puedes guardar la factura ó la dirección de comprar de esta forma.';

$_lang['commerce.module.userprofileaddress.remember_address'] = 'Guardar esta dirección en mi perfil';
$_lang['commerce.module.minorderamount'] = 'Cantidad de orden mínima';
$_lang['commerce.module.minorderamount.description'] = 'Evita que los clientes comprueben antes de haber alcanzado al menos un cierto total de orden. Si el total de orden no es satisfecho, el total de orden es devuelto al carrito.';
$_lang['commerce.module.minorderamount.min_not_reached'] = 'Disculpe, usted no ha alcanzo aún el mínimo total de orden de [[+min]]. Por favor, agregue productos adicionales a tu carrito para la comprobación.';
$_lang['commerce.module.minorderamount.minimum_amount'] = 'Cantidad de orden mínima';
$_lang['commerce.module.minorderamount.minimum_amount.description'] = 'El orden total mínimo que permite la comprobación. Esta es la orden total del carrito, la cual puede incluir impuestos, descuentos (por ejemplo, código de cupones) y otros cambios en el precio.';

$_lang['commerce.module.acceptterms'] = 'Accept Terms & Conditions';
$_lang['commerce.module.acceptterms.description'] = 'When enabled, your customer needs to accept terms and conditions on the payment step before a transaction can be initiated. This needs to be a checkbox field with name "accept_terms".';
$_lang['commerce.module.acceptterms.resource'] = 'Terms & Conditions Resource';
$_lang['commerce.module.acceptterms.resource.description'] = 'The ID of the resource that holds your terms and conditions.';
$_lang['commerce.module.acceptterms.text'] = 'I have read and agree to the <a href="[[+url]]" target="_blank">Terms and Conditions</a>.';
$_lang['commerce.module.acceptterms.error'] = 'Please agree to our terms and conditions to complete your order.';

$_lang['commerce.module.basiccustomfields'] = 'Custom Fields (Basic)';
$_lang['commerce.module.basiccustomfields.description'] = 'Lets you define a set of custom order fields that should be accepted from the checkout. This does not add fields into the checkout; you will need to add those to your checkout templates.';
$_lang['commerce.module.basiccustomfields.type'] = 'Field Type';
$_lang['commerce.module.basiccustomfields.step'] = 'Checkout Step';
$_lang['commerce.module.basiccustomfields.required'] = 'Required on step?';
$_lang['commerce.module.basiccustomfields.fields'] = 'Fields';
$_lang['commerce.module.basiccustomfields.fields.desc'] = 'List of custom order fields to accept from the checkout. You can mark a field as required when setting the specific step it should be on. For more complex use cases, or when strict validation of the provided type is necessary, consider developing a standalone module.';
$_lang['commerce.module.basiccustomfields.fields.bottom_desc'] = 'To remove a custom field, empty its name and save the module. To add more custom fields, save the module which will add 5 new empty rows.';
$_lang['commerce.module.basiccustomfields.field_required'] = 'Please provide the [[+name]].'; // customer facing error when a required field isn't provided
$_lang['commerce.module.basiccustomfields.step_any'] = 'Any (optional)';
$_lang['commerce.module.basiccustomfields.type_text'] = 'Text';
$_lang['commerce.module.basiccustomfields.type_integer'] = 'Number (integer)';
$_lang['commerce.module.basiccustomfields.type_float'] = 'Number (float)';
$_lang['commerce.module.basiccustomfields.type_date'] = 'Date';
$_lang['commerce.module.basiccustomfields.type_time'] = 'Time';

// Price types
$_lang['commerce.module.sale_price_type'] = 'Price Type: Sale';
$_lang['commerce.module.sale_price_type.description'] = 'Adds a time-based sale price type to the product pricing.';
$_lang['commerce.module.quantity_price_type'] = 'Price Type: Quantity';
$_lang['commerce.module.quantity_price_type.description'] = 'Adds a price type to the product pricing that allows you to set quantity brackets and a price for each. Useful to offer discounts when buying in bulk.';
$_lang['commerce.module.percentage_sale_price_type'] = 'Price Type: Percentage Sale';
$_lang['commerce.module.percentage_sale_price_type.description'] = 'Adds a time-based sale price type, where you enter the percentage discount instead of the final price, to the product pricing. ';
$_lang['commerce.module.user_price_type'] = 'Price Type: User';
$_lang['commerce.module.user_price_type.description'] = 'Adds the ability to specify a separate product price for specific users.';
$_lang['commerce.module.usergroup_price_type'] = 'Price Type: Usergroup';
$_lang['commerce.module.usergroup_price_type.description'] = 'Adds the ability to specify separate product prices for specific users.';
