<?php
// High level concepts/names
$_lang['commerce'] = 'Comercio';
$_lang['commerce.menu_desc'] = 'Gerar a su tienda web, suportado por Commerce.';

// Modes
$_lang['commerce.mode'] = 'Modo';
$_lang['commerce.mode.live'] = 'Live Mode';
$_lang['commerce.mode.test'] = 'Modo de Prueba';
$_lang['commerce.mode.disabled'] = 'Modo Deactivado';
$_lang['commerce.mode.disabled.message'] = 'Lo siento, este funcionamento esta deactivado. Por favor, probar de nuevo mas tarde.';
$_lang['commerce.test'] = 'Prueba';
$_lang['commerce.test_mode'] = 'Modo de Ensayo';
$_lang['commerce.live'] = 'A tiempo real';
$_lang['commerce.ready_to_launch'] = 'Esta pronto de entrar l\'Internet!';
$_lang['commerce.not_ready_to_launch'] = 'Hay unas cosas que debe corigir antes de activar su tienda a modo real.';
$_lang['commerce.set_mode'] = 'Instalar a Test Mode';
$_lang['commerce.set_to_test'] = 'Activar al Test Mode';
$_lang['commerce.set_to_test.success'] = 'Hecho! Commerce esta ahora en test mode. Por favor, notar que mientras que esta en test mode, no podra ver o exportar datos online en la tabla central.';
$_lang['commerce.set_to_live'] = 'Pon a Live Mode';
$_lang['commerce.set_to_live.success'] = 'Hecho! Commerce esta ahora en live mode. (online). Debe notar que sus dados de prueba no estan mas visibles en la tabla central o dados exportados. Cambiar a test mode, si necesita acederlos.';
$_lang['commerce.set_to_disabled'] = 'Deactivar Webshop';
$_lang['commerce.set_to_disabled.success'] = 'Hecho! Commerce esta ahora deactivado. Esto sinifica que la carta, el sistema checkout y otros dados de clientes de la tienda no seran disponibles hasta cambiar a modo test o modo de tiempo real de vuelta.';

// Generic fields
$_lang['commerce.general'] = 'General'; // used for tabs, overview/generic-style first tab usually
$_lang['commerce.properties'] = 'Propiedades';
$_lang['commerce.customer'] = 'Cliente';
$_lang['commerce.status'] = 'Status';
$_lang['commerce.sku'] = 'SKU';
$_lang['commerce.name'] = 'Nombre';
$_lang['commerce.description'] = 'Descripcion';
$_lang['commerce.price'] = 'Precio';
$_lang['commerce.price_cents'] = 'Precio (en centavos)';
$_lang['commerce.price_percentage'] = 'Precio en porcentaje';
$_lang['commerce.price_type.simple'] = 'Precio, tarifa';
$_lang['commerce.price_type.sale'] = 'Precio de Venta';
$_lang['commerce.price_type.percentage_sale'] = 'Porcentaje de Precio de Venta';
$_lang['commerce.price_type.quantity'] = 'Tarifas de Volumen';
$_lang['commerce.price_type.user'] = 'Tarifa del Usuario';
$_lang['commerce.price_type.usergroup'] = 'Precio de Grupo de Usuarios';
$_lang['commerce.price_type_field.amount'] = 'Precio';
$_lang['commerce.price_type_field.discount'] = 'Tasa de Discuento';
$_lang['commerce.price_type_field.from'] = 'Empeza el';
$_lang['commerce.price_type_field.until'] = 'Va expirar el';
$_lang['commerce.price_type_field.min'] = 'Minimo';
$_lang['commerce.price_type_field.max'] = 'Maximo';
$_lang['commerce.price_type_field.user'] = 'Nombre del Usuario';
$_lang['commerce.price_type_field.usergroup'] = 'Grupo de Usuarios';
$_lang['commerce.free'] = 'Free';
$_lang['commerce.image'] = 'Imagen';
$_lang['commerce.image.description'] = 'L\' imagen principal de este producto, que esta mostrado en el checkout. Medios adicionales pueden ser agreagado en la lista.';
$_lang['commerce.image.select'] = 'Seleccionar'; // This opens the MODX browser
$_lang['commerce.image.url'] = 'Ingresar URL'; // This prompts the user to enter an image url
$_lang['commerce.image.url.prompt'] = 'Por favor ingresar (o pegar) el URL a l\'imagen que quiere usar. Esta puede ser una imagen local o remota.'; // This prompts the user to enter an image url
$_lang['commerce.stock'] = 'En el Stock (estockado-s)';
$_lang['commerce.stock_infinite'] = 'Stock Infinido?';
$_lang['commerce.stock_infinite.desc'] = 'Una vez activado, este producto esta siempre disponible y la gestion del stock es omitida.';
$_lang['commerce.in_stock'] = '[[+num]] en stock';
$_lang['commerce.out_of_stock'] = 'no es incluso en el stock';
$_lang['commerce.link'] = 'Enlace'; // as in URL
$_lang['commerce.comment'] = 'Comentario';
$_lang['commerce.barcode'] = 'Codigo Bar';
$_lang['commerce.total_sold'] = 'Ventas Totales';
$_lang['commerce.quantity'] = 'Cantidad';
$_lang['commerce.subtotal'] = 'Subtotal';
$_lang['commerce.total_and_due'] = 'Total (Debido)';
$_lang['commerce.total_tax'] = 'Impuesto Total';
$_lang['commerce.total_shipping'] = 'Monte Total del Envio';
$_lang['commerce.total'] = 'Total';
$_lang['commerce.taxes'] = 'Impuestos';
$_lang['commerce.tax_included'] = 'Impuesto (incluso)';
$_lang['commerce.tax_detail_incl'] = '[[+percentage_formatted]] of [[+total_taxed_amount_formatted]]';
$_lang['commerce.tax_detail_excl'] = '[[+percentage_formatted]] over [[+total_taxed_amount_formatted]]';
$_lang['commerce.billing'] = 'Pago';
$_lang['commerce.shipping'] = 'Envio';
$_lang['commerce.shipping_method'] = 'Metodo para Enviar';
$_lang['commerce.allowed_shipping_methods'] = 'Metodos de Expedicion Disponibles';
$_lang['commerce.allowed_shipping_methods_desc'] = 'No usa este metodo de pago como opcion de pago especifica seleccionandola en la lista. El metodo de pago no sera disponible para otras metodos de expedicion, una vez que la opcion esta seleccionada. Dejar blanco para activar esta opcion de pago.';
$_lang['commerce.total_before_tax'] = 'Suma Total Antes del Impuesto';
$_lang['commerce.before_tax'] = 'Antes Impuesto';
$_lang['commerce.total_ex_tax'] = 'Sin Impuesto Total';
$_lang['commerce.ex_tax'] = 'Despues de Impuesto';
$_lang['commerce.total_due'] = 'Pago Total';
$_lang['commerce.total_quantity'] = 'Cantidad Total';
$_lang['commerce.search_by_id'] = 'Encontrar por ID';
$_lang['commerce.search_by_sku'] = 'Encontrar por SKU o codigo de bar';
$_lang['commerce.search_by_name'] = 'Encontrar por nombre';
$_lang['commerce.search_by_address'] = 'Encontrar por Cliente/Endereco';
$_lang['commerce.search_by_delivery_type'] = 'Filtrar al Tipo de Entrega';
$_lang['commerce.parent'] = 'Relativo';
$_lang['commerce.active'] = 'Activo';
$_lang['commerce.active_currency'] = 'Activado para facturar el producto';
$_lang['commerce.active_currency.description'] = 'Una vez activado, puede facturar el producto en esta moneda al editar productos.';
$_lang['commerce.inactive'] = 'Inactivo';
$_lang['commerce.used_for'] = 'Used for';
$_lang['commerce.orders_between'] = 'Permitido para Ordenes';
$_lang['commerce.and_up'] = 'y mas';
$_lang['commerce.up_to'] = 'hacia'; // e.g. "_up to_ 5 items in order", maximum
$_lang['commerce.on_specific_products'] = 'en productos especificos'; // used on discounts/coupons that only apply to specific products
$_lang['commerce.in_contexts'] = 'en el contexto'; // followed by comma separated name of contexts
$_lang['commerce.minimum_order_total'] = 'Total Minimo por Orden';
$_lang['commerce.maximum_order_total'] = 'Total Maximo por Orden';
$_lang['commerce.minimum_order_items'] = 'Cantidad Minima por Orden';
$_lang['commerce.maximum_order_items'] = 'Cantidad Maxima por Orden';
$_lang['commerce.enabled_in'] = 'Activado en';
$_lang['commerce.enabled_in_live'] = 'Activado en Live Mode';
$_lang['commerce.enabled_in_test'] = 'Activado en Test Mode';
$_lang['commerce.allowed_contexts'] = 'Permitido en contextos';
$_lang['commerce.allowed_contexts.desc'] = 'Dejar vacio, (blanco) para permitir en todos contextos. Al limitar en el contexto \'\'mgr\'\', se permite solamente de ser usado desde la Tabla de Contenidos.';
$_lang['commerce.sortorder'] = 'Orden';
$_lang['commerce.discount'] = 'Discuento';
$_lang['commerce.discounts'] = 'Discuentos';
$_lang['commerce.method'] = 'Metodo';
$_lang['commerce.method_not_available'] = 'El Metodo No Esta Disponible';
$_lang['commerce.reference'] = 'Referido';
$_lang['commerce.reference_incr'] = 'Mas Referencias';
$_lang['commerce.order_is_draft'] = 'Concepto'; // Shown when looking at the order grid for drafts that don't have a reference (order number) yet
$_lang['commerce.amount'] = 'Monte';
$_lang['commerce.fee'] = 'Cuota';
$_lang['commerce.item'] = 'Articulo de orden';
$_lang['commerce.items'] = 'Articulos de Orden';
$_lang['commerce.items_in_order'] = 'productos en orden';
$_lang['commerce.id'] = 'ID';
$_lang['commerce.order_id'] = 'ID de Orden';
$_lang['commerce.customer_summary'] = 'Cliente';
$_lang['commerce.date'] = 'Fecha';
$_lang['commerce.created_on'] = 'Creado el ';
$_lang['commerce.received_on'] = 'Recibido el';
$_lang['commerce.last_updated_on'] = 'Ultima actualizacion el';
$_lang['commerce.created_by'] = 'Creado por';
$_lang['commerce.last_updated_by'] = 'Ultimo Actualizado Por';
$_lang['commerce.completed_on'] = 'Concluso el';
$_lang['commerce.availability'] = 'Disponibilidad';
$_lang['commerce.user'] = 'Usuario';
$_lang['commerce.class_key'] = 'Tipo';
$_lang['commerce.class_key.description'] = 'Este tipo va determinar si el producto puede ser vendido. Los tipos diferentes pueden ser configurados de varios modos, lo que va aparecer quando habra almacenado el producto y la forma recargada.';
$_lang['commerce.object_saved'] = 'Almacenado!';
$_lang['commerce.object_deleted'] = 'El archivo a sido eliminado!';
$_lang['commerce.object_error_saving'] = 'No ha podido almacenar el objeto. Mas informacion puede ser encontrado en el Log MODX Error.';
$_lang['commerce.object_error_deleting'] = 'No ha podido anular el archivo. Se puede encontrar mas informacion en MODX Error Log.';
$_lang['commerce.module_error'] = 'Error de Modulo';
$_lang['commerce.module_error.desc'] = '<i class="red icon icon-warning" aria-label="Warning"></i>Importante: La utlima vez que este modulo ha funcionado, ha causado una error</b>. Esto puede monstrar que el modulo no era compatible con la version presente de Commerce, o que no es registrado correctamente. Puede ser un bogue tambien. El modulo puede no ser compatible con la version instalada de Commerce, o hay un bogue. Por causa de esta error, el modulo no podra talvez trabajar como es esperado. </p>
<pre><code>[[+error]]</code></pre><br>
<p>Mas informacion, incluyendo un trazo, esta disponible en las errores registradas. (\'en el log error\')</p>';
$_lang['commerce.close'] = 'Cerrar'; // used for buttons to close modal windows
$_lang['commerce.save'] = 'Almacenar'; // used for buttons to submit forms or modal windows
$_lang['commerce.delete'] = 'Anular'; // used for the submit button on delete forms
$_lang['commerce.delete_hard_message'] = 'Esto va eliminar el archivo de la base de datos totalmente. No puede ser restorado. ';
$_lang['commerce.delete_soft_message'] = 'Esto va archivar al registro. Esto sinifica que estara aun disponible para reportar los archivos, mas no sera mas visible en la tabla central. No puede ser restorado de la tabla central.';
$_lang['commerce.none_yet'] = 'Todavai nada.'; // Shown when there are no results. For example in the statuses grid if there are no status changes assigned to a status yet.
$_lang['commerce.removed'] = 'Eliminado';
$_lang['commerce.removed_on'] = 'Eliminado';
$_lang['commerce.removed_by'] = 'Eliminado por';
$_lang['commerce.item_not_found'] = 'El articulo solicitado no ha sido encontrado.';
$_lang['commerce.email_note'] = 'Nota de correo electronico';
$_lang['commerce.shown_to_customer'] = 'Esto vera el cliente durante el checkout. ';
$_lang['commerce.sent_in_email'] = 'Esto es incluido en l\'email enviado al cliente, despues haber pagado, y el orden completado, y puede tener istrucciones de metodo esepcificas o mensajes de Gracias. Es enviado como modelo Twig con aceso a l\'informacion de todos productos comprados.';
$_lang['commerce.percentage_description'] = 'Porcentaje, (\'tasa\') con hasta 4 decimales (por ej. 2.5 por un pago de 2,5%)';
$_lang['commerce.paid'] = 'Pagado';
$_lang['commerce.unpaid'] = 'No pagado';
$_lang['commerce.pending'] = 'En espera, pendiente';
$_lang['commerce.pending_refund'] = 'Remburo pendiente';
$_lang['commerce.is_expected_address'] = 'Esto es un endereco non confirmado, basado en la region geografica, o orden pasado.. Puede ser incorrecto. ';
$_lang['commerce.no_address_yet'] = 'Todavia no hay informacion disponible para el cliente ';
$_lang['commerce.order_details'] = 'Detalles de orden';
$_lang['commerce.context'] = 'Contexto';
$_lang['commerce.view_calculation'] = 'Ver calculo';
$_lang['commerce.shipment_empty'] = 'No hay productos en esta expedicion.';
$_lang['commerce.translation_placeholder'] = 'Enter your ([[+lang]]) translation here...';

// Generic grid
$_lang['commerce.grid.no_results'] = 'Ningunos resultados.';
$_lang['commerce.grid.no_results.orders'] = 'Ningunos ordenes. Debe buscar para termes diferentes o filtrar en un status diferente.';
$_lang['commerce.limit'] = 'Limite';
$_lang['commerce.actions'] = 'Acciones'; // Shown as a menu button on grids
$_lang['commerce.page'] = 'Pagina';
$_lang['commerce.apply_filter'] = 'Aplicar Filtro';
$_lang['commerce.sort_by'] = 'Clicar para sortir por {{+name}}';
$_lang['commerce.sort_asc'] = 'Ver los resultados en orden ascendiente';
$_lang['commerce.sort_desc'] = 'Ver a resultados por orden descendiente';

// Order-related actions / menus
$_lang['commerce.orders'] = 'Ordenes';
$_lang['commerce.order_header'] = 'Orden #{{+id}}';
$_lang['commerce.order_header_ref'] = 'Orden[[+reference]]';
$_lang['commerce.order.view_details'] = 'Ver a Dados';
$_lang['commerce.order.quick_view_details'] = 'Vista Rapida de Dados';
$_lang['commerce.order.item_count'] = '{{+cantidad}}articulos';
$_lang['commerce.order.plus_x_items'] = 'Con [[+quantity]] mas productos'; // Used in the dashboard when not all items are shown in the summary
$_lang['commerce.order.overview'] = 'Vista';
$_lang['commerce.order.messages'] = 'Mensajes';
$_lang['commerce.order.messages_title'] = 'Mensajes para Orden #{{+id}}';
$_lang['commerce.order.send_message'] = 'Enviar Mensaje';
$_lang['commerce.order.edit_message'] = 'Editar Mensaje';
$_lang['commerce.order_summary'] = 'Sumario de Ordenes';
$_lang['commerce.order'] = 'Orden';
$_lang['commerce.order.create'] = 'Create Order';
$_lang['commerce.order.create.status.description'] = 'Select a status for the order. Orders can only be created with a status in the Draft state.';
$_lang['commerce.order.create.currency.description'] = 'Select a currency for the order. If the preferred currency isn\'t listed, ensure it\'s "Enabled for product pricing" in the configuration tab.';
$_lang['commerce.order.create.user.description'] = 'Select a user to be the customer for the order.';

$_lang['commerce.order_date'] = 'Fecha de Orden';
$_lang['commerce.order_title'] = 'Orden #{{+id}}';
$_lang['commerce.status_updated_on'] = 'Status Actualizado En';
$_lang['commerce.status_updated_by'] = 'Status Actualizado Por';
$_lang['commerce.menu.orders_draft'] = 'Almacenado';
$_lang['commerce.menu.orders_processing'] = 'Procediendo';
$_lang['commerce.menu.orders_completed'] = 'Completado';
$_lang['commerce.menu.orders_cancelled'] = 'Anulado';
$_lang['commerce.menu.orders_unknown'] = 'Desconocido';

// Order logs
$_lang['commerce.order.log'] = 'Log';
$_lang['commerce.order.log_title'] = 'Log de Orden#{{+id}}';
$_lang['commerce.log.public'] = 'Es Publico?';
$_lang['commerce.log.message'] = 'Mensaje Log';
$_lang['commerce.log.action_by'] = 'Accion por';

// Order messages
$_lang['commerce.recipient'] = 'Recipiente';
$_lang['commerce.recipient.description'] = 'A quien envair el email. Se puede enviar al email a muchos recipientes, separando las direcciones por un coma. Al dejar este vacio, el email del cliente sera enviado a la direccion de pago.';
$_lang['commerce.bcc'] = 'BBC';
$_lang['commerce.bcc.description'] = 'Direcciones de correo electronico recibiran una copia blanca del email. Muchos recipientes van recibir al email, separando por comas.';
$_lang['commerce.from'] = 'De';
$_lang['commerce.sent'] = 'Enviado';
$_lang['commerce.message_key'] = 'Message Key';
$_lang['commerce.message_key.description'] = 'Optional: Set a unique key here for this type of message. This allows modules that modify emails to recognise which is being sent.';
$_lang['commerce.attach_invoice'] = 'Adjuntar Factura';
$_lang['commerce.attach_invoice.description'] = 'Cuando es activado, la factura PDF se ha bien instalado, y una factura se ha creado \'\'antes\'\' que este mensaje haya sido enviado, la factura sera adjuntada. ';
$_lang['commerce.send_async'] = 'Send Asynchronously';
$_lang['commerce.send_async.description'] = 'When enabled, the email will be sent through the Commerce Scheduler in a separate background process. This is recommended for emails triggered by the checkout to avoid a performance penalty. Because the scheduler (cron job) only triggers once a minute, it will take up to a minute longer for emails to arrive when sent. When disabled, or if the scheduler is not configured properly, emails will still be sent synchronously.';
$_lang['commerce.message_was_sent'] = 'El mensaje ha sido enviado!';
$_lang['commerce.message_error_sending'] = 'Ha sido un error enviando el
 mensaje. Por favor testar a su log de error para mas informacion.';
$_lang['commerce.message_not_found'] = 'El mensaje no ha sido encontrado, o ya ha sido enviado.';
$_lang['commerce.content'] = 'Contenido';
$_lang['commerce.content_description'] = 'El modelo Twig es utilizado para crear contenido. Referirse a los documentos para informacion detallada, en la base de datos disponibles y estructuras. Para incluir modelos de un fichero, va utilizar la extension d\'etiquetas asi : {% extende \'\'path/to/template.twig\'\'%}. ';
$_lang['commerce.create_message'] = 'Crear Mensaje';
$_lang['commerce.view_message_content'] = 'Ver a Mensaje';
$_lang['commerce.message_not_sent'] = '<em> No enviado.</em>';
$_lang['commerce.message.send_now'] = 'Enviar mensaje ahora mismo';
$_lang['commerce.message.send_now.description'] = 'Anular para reservar el mensaje, para poder enviarlo manualmente mas tarde.';
$_lang['commerce.email.subject'] = 'Sujeto';
$_lang['commerce.email.settings'] = 'Parametros de Email';
$_lang['commerce.email.settings_description'] = 'Cuando el status del cambiar es performado, un nuevo email sera enviado por Orden de Mensajes<a href="https://docs.modmore.com/en/Commerce/v1/Statuses/Email_Action.html" target="_blank"><a href="https://docs.modmore.com/en/Commerce/v1/Statuses/Email_Action.html" target="_blank"> Leer mas sobre el Proceso de Mensajes</a>';
$_lang['commerce.comOrderEmailMessage'] = 'Mensaje por Email';
$_lang['commerce.send_comOrderEmailMessage'] = 'Crear Mensajes de Email';
$_lang['commerce.comOrderInternalMessage'] = 'Nota Interna';
$_lang['commerce.send_comOrderInternalMessage'] = 'Crear Nota Interna';
$_lang['commerce.email.order_rcvd.header'] = 'Gracias por tu Orden!';
$_lang['commerce.email.order_rcvd.subject'] = 'Gracias por su orden en [[+name]][[+name]] (Orden[[+id]])';
$_lang['commerce.email.order_rcvd.preheader'] = 'Hemos recibido su orden en [[+name]] con referencia [[+id]].';
$_lang['commerce.email.order_rcvd.hello'] = 'Hola{{+name}},-(nombre)';
$_lang['commerce.email.order_rcvd.received'] = 'Hemos recibido su orden en [[+name]] con referencia <b>[[+id]]</b>. Una suma de su orden es inclusa aqui bajo.';
$_lang['commerce.email.order_rcvd.footnote'] = 'Cuando tu orden sera pronto a ser enviado, vamos enviarte un email.';

$_lang['commerce.email.order_rcvdmerch.header'] = 'Nuevo Orden[[+id]]por[[+name]]';
$_lang['commerce.email.order_rcvdmerch.subject'] = 'Nuevo Orden [[+id]] en [[+site_name]] por[[+name]]';
$_lang['commerce.email.order_rcvdmerch.preheader'] = 'Un nuevo orden ha sido recibido de {{+name}} en {{site_name}}.';
$_lang['commerce.email.order_rcvdmerch.received'] = 'El parametro {{+name}} ha enviado un nuevo orden a {{+site_name}} para unos{{+total}}. La informacion del orden es inclusa aqui bajo.';
$_lang['commerce.email.order_rcvdmerch.view_order_in_manager'] = 'Ver & procesar este ordenen en tu tabla central.';

$_lang['commerce.email.order_created.header'] = 'A new order has been created for you.';
$_lang['commerce.email.order_created.subject'] = 'New Order Created - Confirmation and Payment Requested';
$_lang['commerce.email.order_created.preheader'] = 'New Order Created - Payment Requested';
$_lang['commerce.email.order_created.hello'] = 'Hi [[+name]],';
$_lang['commerce.email.order_created.request_payment'] = 'The order details are included below. After confirming that everything is correct, you can <a href="[[+payment_url]]" target="_blank" rel="noopener">pay for the order</a>.';

$_lang['commerce.email.shipping.subject'] = 'Su [[+name]] orden se ha enviado![[+id]]';
$_lang['commerce.email.shipping.preheader'] = 'Tu orden de {{+name}} es ya preparado y pronto a ser enviado.';
$_lang['commerce.email.shipping.header'] = 'Tu orden esta pronto a ser enviado!';
$_lang['commerce.email.shipping.hello'] = 'Hola {{+name}}';
$_lang['commerce.email.shipping.onitsway'] = 'Su orden <b>[[+id]]</b> se ha enviado! Lo hemos paquetado, y el sera entregado del proveedor pronto.';
$_lang['commerce.email.shipping.tracking_reference'] = 'Numero de Referencia:[[+reference]]';
$_lang['commerce.email.shipping.tracking_link'] = 'Buscad para su orden';
$_lang['commerce.email.shipping.footnote'] = 'Si no estas satisfecho con tu compra, contacte por favor el servicio de clientes, para que podamos restorarlo.';

$_lang['commerce.send_comOrderTemplatedEmailMessage'] = 'Crear Mensaje de Correo Electronico Formatado';
$_lang['commerce.comOrderTemplatedEmailMessage'] = 'Mensaje de Correo Electronico Formatado';
$_lang['commerce.templatedmessage.content_description'] = 'El contenido del email. Esto sera ingresado al email. Los espacios y enlaces seran convertido automaticamente.';
$_lang['commerce.templatedmessage.markdown'] = 'Usar Puntos (\'Markdown\')';
$_lang['commerce.templatedmessage.markdown_tips'] = '<p>Para texto formatado, puede usar  el tipo Markdown en el contenido del mensaje. El tipo Markdown le permite utilizar letras espaciales para el texto formato.</p><ul class="c ui list">
<li>Para <em>texto en brazos </em>, incluir el texto con los caracteres esepciales; <code>mi texto_</code></li>
<li>Para texto luminado</b>, va incluir el texto con asterix<code>* texto luminado*</code></li>
<li>Para <a href="#">enlaces</a>, puede sea incluir l\'enlace con un solo cli.c, o usar los caracteres esepciales para meter el texto del enlace:<code style="white-space: nowrap"><code style="white-space: nowrap"><code style="white-space: nowrap">{texto d\'enlance} (https://page.to/link/to)</code></li></ul></ul>
<p><a href="https://www.markdownguide.org/basic-syntax/" target="_blank" rel="noopener">Aprender mas sobre el tipo del Markdown </a></p>.';

// Products
$_lang['commerce.product'] = 'Produto';
$_lang['commerce.product_title'] = 'Producto {{+sku}}';
$_lang['commerce.product.order_items'] = 'Los Ordenes con este Producto';
$_lang['commerce.product.overview'] = 'Vista';
$_lang['commerce.products'] = 'Productos';
$_lang['commerce.all_products'] = 'Todos Productos';
$_lang['commerce.bundle_products'] = 'Pacos';
$_lang['commerce.product_summary'] = 'Una Suma de Productos';
$_lang['commerce.target'] = 'Destino';
$_lang['commerce.orderitem.add'] = 'Agregar un Orden';
$_lang['commerce.orderitem.edit'] = 'Editar un Orden';
$_lang['commerce.orderitem.delete'] = 'Anular l\'Orden';
$_lang['commerce.orderitem.unlink_warning'] = 'Unlinking Product';
$_lang['commerce.orderitem.unlink_warning_desc'] = 'This order item is currently linked to a product. Editing this form directly will unlink it.';
$_lang['commerce.product.add'] = 'Anadir Producto';
$_lang['commerce.product.edit'] = 'Editar Producto';
$_lang['commerce.product.update'] = 'Update Product';
$_lang['commerce.product.duplicate'] = 'Duplicar Producto';
$_lang['commerce.product.duplicate_failed'] = 'Un error ha ocurido procurando de duplicar el producto original.';
$_lang['commerce.product.view_details'] = 'Ver a los Dados de Productos';
$_lang['commerce.product.view'] = 'Ver al Producto';
$_lang['commerce.product.select'] = 'Seleccionar Producto';
$_lang['commerce.product.edit_in_catalog'] = 'Editar en Lista';
$_lang['commerce.product.sold_count'] = '&nbsp;&nbsp;&nbsp;objetos';
$_lang['commerce.product.delete'] = 'Eliminar Producto';
$_lang['commerce.product.delete_named'] = 'Eliminar Producto \'\'{{+name}}\'\' ({{+sku}} #{{+id}})';
$_lang['commerce.product.not_found'] = 'El producto solicitado no ha sido encontrado.';
$_lang['commerce.resourceproduct.target'] = 'Recurso ID';
$_lang['commerce.resourceproduct.target_desc'] = 'El ID del objeto de Recurso de cual, este producto recuperar su informacion. El producto SKU, Nombre, Descripcion y Tarifa son recuperados automaticamente cuando el producto es agregado a la carta o el archivo del producto es almacenado.';
$_lang['commerce.comProduct'] = 'Producto';
$_lang['commerce.add_comProduct'] = 'Anadir Producto';
$_lang['commerce.comResourceProduct'] = 'Producto de Recurso';
$_lang['commerce.add_comResourceProduct'] = 'Anadir Producto de Recurso';
$_lang['commerce.comProductBundle'] = 'Paco de Productos';
$_lang['commerce.add_comProductBundle'] = 'Anadir a Paco de Productos';
$_lang['commerce.comProductMatrixProduct'] = 'Producto en una Matrice de Productos';

// Dashboard
$_lang['commerce.dashboard'] = 'Tabla central de contenidos';
$_lang['commerce.last_5_orders'] = 'Los Ultimos 5 Ordenes';
$_lang['commerce.top_5_products'] = 'Los 5 Productos Principales (mas importantes)';

// Payment methods
$_lang['commerce.payment_method'] = 'Metodo de Pago';
$_lang['commerce.add_payment_method'] = 'Anadir un Metodo de Pago';
$_lang['commerce.new_payment_method'] = 'Nuevo Metodo de Pago';
$_lang['commerce.edit_payment_method'] = 'Editar Metodo de Pago';
$_lang['commerce.delete_payment_method'] = 'Eliminar el Metodo de Pago';
$_lang['commerce.delete_payment_method_named'] = 'Eliminar Metodo de Pago';
$_lang['commerce.comPaymentMethod'] = 'Metodo Estandar de Pago';
$_lang['commerce.gateway'] = 'Puerta de salida';
$_lang['commerce.paid_with'] = 'Pagado con';
$_lang['commerce.class'] = 'Clase';

// Statuses
$_lang['commerce.color'] = 'Color';
$_lang['commerce.add_status'] = 'Anadir un Status';
$_lang['commerce.edit_status'] = 'Editar Status';
$_lang['commerce.new_status'] = 'Nuevo Status';
$_lang['commerce.delete_status'] = 'Eliminar Status';
$_lang['commerce.delete_status_named'] = 'Eliminar Status[[+name]][[+id]]';
$_lang['commerce.state'] = 'Estado d\'Orden';
$_lang['commerce.state_new'] = 'Archivado';
$_lang['commerce.state_draft'] = 'Archivado';
$_lang['commerce.state_processing'] = 'Procedimiento';
$_lang['commerce.state_completed'] = 'Completado';
$_lang['commerce.state_cancelled'] = 'Anulado';
$_lang['commerce.state_refunded'] = 'Reembolsado';
$_lang['commerce.status_label'] = 'Etiqueta de Estado';
$_lang['commerce.status_set_default_draft'] = 'Definir como nuevo status de orden';
$_lang['commerce.status_set_default_draft.wrong_state'] = 'El status suministrado no ha sido archivado.';
$_lang['commerce.status_set_default_draft.updated'] = 'El status <b>{{+status}}</b> esta ahora en status default archivado. Los nuevos ordenes durante el checkout van mantener a este status hasta que el pago sea recibido.';
$_lang['commerce.status_is_default_draft'] = 'Usado para ordenes de nuevos clientes';
$_lang['commerce.status_change_is_paid_default'] = 'Enviado cuando un cliente a completado un orden ';
$_lang['commerce.set_paid_change'] = 'Usar, cuando un cliente ha completado un orden';
$_lang['commerce.set_paid_change.wrong_source'] = 'El status cdefault de cambio para ordenes pagados no se ha definido, porque el status suministrado de cambio no viene del nuevo status de orden.';
$_lang['commerce.set_paid_change.updated'] = 'El status de pago cambiado ha sido actualizado a <b>{{+change}}</b>. Cuando nuevos ordenes son pagados, este status sera cambiado.';
// Status
$_lang['commerce.status_not_found'] = 'El status no ha sido encontrado.';
$_lang['commerce.status.name_description'] = 'El nombre mostrado en la tabla del mercante y al cliente.';
$_lang['commerce.status.color_description'] = 'Esto es el color del sattus en la tabla del mercante. Definir a un codigo de color hexadecimal, como #DDD o #ff9900.';
$_lang['commerce.status.color_error'] = 'El color debe ser hexadecimal.';
$_lang['commerce.status.state_description'] = 'El status va determinar el tipo del orden, afectando todos cambios posibles y actos que deben ser performado en el. La mayoria de los status, deben ser Procesados o Completados.';
// Status Change
$_lang['commerce.statuschange'] = 'Cambio de Status';
$_lang['commerce.statuschanges'] = 'Cambios de Status';
$_lang['commerce.change_not_found'] = 'El Cambio del Status no ha sido encontrado.';
$_lang['commerce.change_status'] = 'Status de Cambio: ';
$_lang['commerce.status_changed'] = 'El status del orden ha sido actualizado desde {{+from}} a {{+to}}.';
$_lang['commerce.status_not_changed_error'] = 'Uh oh, hay un error cambiando el status del orden.';
$_lang['commerce.statuschange.notavailable'] = 'El cambio del status pedido no ha sido encontrado, ni es disponible paar este orden. Es posible que el status del orden ha ya sido cambiado. (actualizado).';
$_lang['commerce.status.add_change'] = 'Anadir Status de Cambio';
$_lang['commerce.statuschange.manage'] = 'Cambiar l\'Estado y Acciones';
$_lang['commerce.statuschange.edit'] = 'Editar Status de Cambio';
$_lang['commerce.statuschange.delete'] = 'Anular el Status del Cambio';
$_lang['commerce.delete_statuschange_named'] = 'Eliminar el Status Cambiado\'\'{{+name}}"" (#{{+id}})';
$_lang['commerce.status.add_change_title'] = 'Anadir Cambio de Status de {{+source}}';
$_lang['commerce.statuschange.name_description'] = 'El nombre es mostrado en la pagina personal del cliente, vendo un orden en el status fuente.';
$_lang['commerce.statuschange.target'] = 'Status Destino';
$_lang['commerce.statuschange.target_description'] = 'Cuando el status es cambiado y sus actos han sido performado, esto sera el nuevo status.';
$_lang['commerce.statuschange.source'] = 'Estato Origen';
$_lang['commerce.statuschange.source_description'] = 'L\'estado inicial de donde puede hacer el cambio.';
$_lang['commerce.statuschangeaction'] = 'Cambio de Status Performado';
$_lang['commerce.statuschangeactions'] = 'Cambios Performados';
$_lang['commerce.statuschangeaction.add'] = 'Agregar el Status ya Cambiado';
$_lang['commerce.statuschangeaction.edit'] = 'Editar el Status del Cambio Performado';
$_lang['commerce.statuschangeaction.delete'] = 'Eliminar el Status Cambiado';
$_lang['commerce.delete_statuschangeaction_named'] = 'Eliminar el Status Cambiado\'\' {{+name}}\'\' (#{{+id}})';
$_lang['commerce.comStatusChangeActionEmail'] = 'Enviar un Email';
$_lang['commerce.add_comStatusChangeActionEmail'] = 'Enviar a Email';
$_lang['commerce.comStatusChangeActionEvent'] = 'Status Activado';
$_lang['commerce.event_name'] = 'Nombre de Evento';
$_lang['commerce.event_name.description'] = 'La linea aplicada (no hay constantes) para activar l\'evento. Esto debe ser unico y NO debe ser un evento importante para asegurar que el modulo trabaja como es esperado.';
$_lang['commerce.add_comStatusChangeActionEvent'] = 'Agregar el Status Activado';
$_lang['commerce.comStatusChangeActionInvoice'] = 'Crear Factura PDF';
$_lang['commerce.add_comStatusChangeActionInvoice'] = 'Crear Factura PDF (factura electronica)';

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
$_lang['commerce.tax'] = 'Impuesto';
$_lang['commerce.vat'] = 'TVA';
$_lang['commerce.tax_collected'] = 'L\'Impuesto es Pagado';
$_lang['commerce.tax_rate'] = 'Taso sobre l\' Impuesto';
$_lang['commerce.tax_rate_key'] = 'Codigo de Taso';
$_lang['commerce.tax_rate_percentage'] = 'Porcentaje';
$_lang['commerce.tax_rates'] = 'Tasos de Impuestos';
$_lang['commerce.tax_rates_intro'] = 'Los Modulos corresponden primero a los Tasos de Impuestos utilizados en Comercio. Ellos determinan sus propios tasos y cuando aplicar para ellos. Esta parte nos da un modo para ver a los tasos de impuestos y sus codigos internos.';
$_lang['commerce.add_tax_rate'] = 'Agregar Taso de Impuestos';
$_lang['commerce.edit_tax_rate'] = 'Editar Taso de Impuestos';
$_lang['commerce.taxed_amount'] = 'Monte Confiscado'; // The amount that the tax was calculated over, i.e. the base amount
$_lang['commerce.tax_amount'] = 'Impuestos Totales'; // The amount of tax collected
$_lang['commerce.percentage'] = 'Porcentaje';
$_lang['commerce.is_inclusive'] = 'Impuesto Incluso'; // Boolean yes/no if the tax was added on top of the base amount, or if it was calculated as a part of it

$_lang['commerce.tax_group'] = 'Grupo de Impuestos'; // Tax groups are a type of tax category. They are assigned to a product, and contain Tax Rules that dynamically determine the tax rate to be charged.
$_lang['commerce.tax_groups'] = 'Grupos de Impuestos';
$_lang['commerce.number_of_rules'] = '# de Reglas'; // the count of tax rules assigned to a tax group
$_lang['commerce.add_tax_group'] = 'Anadir Grupo de Impuesto';
$_lang['commerce.edit_tax_group'] = 'Editar Grupo de Impuestos';
$_lang['commerce.delete_tax_group'] = 'Eliminar Grupo de Impuestos';
$_lang['commerce.delete_tax_group_named'] = 'Eliminar Grupo de Impuestos[[+name]]';
$_lang['commerce.set_default_tax_group'] = 'Definir como grupo default de impuestos';
$_lang['commerce.set_default_tax_group.updated'] = 'El grupo default de impuestos se ha puesto a {{+tax_group}}!';
$_lang['commerce.tax_group_not_found'] = 'El Grupo de Impuestos solicitado no ha sido encontrado.';
$_lang['commerce.manage_tax_rules'] = 'GestionarReglas de Impuestos';
$_lang['commerce.tax_rules'] = 'Reglas sobre Impuestos';
$_lang['commerce.priority'] = 'Prioridad';
$_lang['commerce.condition'] = 'Condicion';
$_lang['commerce.condition_field'] = 'Nombre de Campo';
$_lang['commerce.condition_value'] = 'Valor';
$_lang['commerce.conditions'] = 'Condiciones';
$_lang['commerce.conditions.desc'] = 'The conditions for this rule to be used. All listed conditions must be true, or the next rule will be used instead. For the field name, you can optionally prefix with "shipping_address.", "billing_address.", or "order." to target specific data. You can also target custom properties with a "properties." prefix, and combine them like "shipping_address.properties.". Custom order fields can be accessed with a "order_field." prefix. Without any prefixes, the condition will first check for a matching field in the order, then the billing address, and finally the expected address.';
$_lang['commerce.rate_provider'] = 'Proveedor de Taso'; // The Rate Provider is an entity that handles determining the actual tax rate. Each rule in a group is assigned to a tax provider, such as EU VAT, TaxJar or Manual. While the tax rules determine when a rate provider is called (and with what options), the rate provider is the place where the actual tax percentage is determined.
$_lang['commerce.rate_provider_options'] = 'Opciones del Proveedor de Taso';
$_lang['commerce.rate_provider.manual'] = 'Taso de Impuestos Manual';
$_lang['commerce.rate_provider.euvat'] = 'Tasos VAT de l\'Union Europea';
$_lang['commerce.rate_provider.taxjar'] = 'Impuestos sobre Ventas en los Estados Unidow (via Taxjar)';
$_lang['commerce.add_tax_rule'] = 'Anadir Regla de Impuestos';
$_lang['commerce.edit_tax_rule'] = 'Editar Regla sobre Impuestos';
$_lang['commerce.delete_tax_rule'] = 'Eliminar Regla sobre Impuestos';
$_lang['commerce.delete_tax_rule_named'] = 'Eliminar Regla sobre Impuestos #{{+id}}}';

$_lang['commerce.condition.always'] = 'Siempre';
$_lang['commerce.condition.never'] = 'Nunca';
$_lang['commerce.condition.equals'] = 'iguales (equivalentes)';
$_lang['commerce.condition.not_equals'] = 'no es igual a';
$_lang['commerce.condition.in'] = 'se encuentra en';
$_lang['commerce.condition.not_in'] = 'no se encuentra en';
$_lang['commerce.condition.empty'] = 'es vacio';
$_lang['commerce.condition.not_empty'] = 'no es vacio';
$_lang['commerce.condition.greater_than'] = 'es mas alto que';
$_lang['commerce.condition.less_than'] = 'es menos que';
$_lang['commerce.condition.in_european_union'] = 'es en l\'Union Europea';
$_lang['commerce.condition.not_in_european_union'] = 'no es en l\'Union Europea';

// Transactions
$_lang['commerce.manual_transaction'] = 'Transaccion manual';
$_lang['commerce.add_manual_transaction'] = 'Anadir Transaccion Manual';
$_lang['commerce.add_manual_transaction.description'] = 'Al crear una transaccion manual, Commerce no va enviar/transferir dinero de modo automatico. Usad esto, si  ha rembursado un orden (o parte de el). L\'estad de orden no sera cambiado automaticamente. El estado de pago de l\'orden ( remburso debido, pagao o no pagado) sera actualizado despues haber creado o actualizado una transaccion.';
$_lang['commerce.edit_transaction'] = 'Editar transaccion';
$_lang['commerce.transaction'] = 'Transaccion de Negocio';
$_lang['commerce.transactions'] = 'Transacciones de Negocio';
$_lang['commerce.transaction_status.0'] = 'No conocido';
$_lang['commerce.transaction_status.1'] = 'Faltado';
$_lang['commerce.transaction_status.2'] = 'Anulado';
$_lang['commerce.transaction_status.3'] = 'Nuevo';
$_lang['commerce.transaction_status.4'] = 'Procesando';
$_lang['commerce.transaction_status.5'] = 'Completado';
$_lang['commerce.transaction_description'] = 'Orden [[+order]]';
$_lang['commerce.transaction_fee'] = 'Costo de Transaccion';
$_lang['commerce.view_transaction'] = 'Ver a los dados de transacciones';
$_lang['commerce.view_transaction_log'] = 'Ver la transaccion registrada, stockada';
$_lang['commerce.transaction_gateway_information'] = 'Dados del Metodo de Pago';
$_lang['commerce.transactionlog.source'] = 'Origen';
$_lang['commerce.transactionlog.source_checkout'] = 'Checkout';
$_lang['commerce.transactionlog.source_webhook'] = 'Webhook';
$_lang['commerce.transactionlog.source_gateway'] = 'Portal';
$_lang['commerce.transactionlog.source_internal'] = 'Interno';
$_lang['commerce.transactionlog.source_dashboard'] = 'Tabla de Contenidos';

// Menus
$_lang['commerce.menu.configuration'] = 'Configuracion';
$_lang['commerce.menu.configuration_general'] = 'General';
$_lang['commerce.menu.configuration_statuses'] = 'Status (muchos status)';
$_lang['commerce.menu.configuration_payment_methods'] = 'Metodos de Pago';
$_lang['commerce.menu.configuration_shipping_methods'] = 'Metodos de Envio';
$_lang['commerce.menu.configuration_modules'] = 'Modulos';
$_lang['commerce.menu.about'] = 'Acerca de Commerce';
$_lang['commerce.menu.data_sharing'] = 'Enviar Datos';
$_lang['commerce.data_sharing.information'] = '<p>Para comprender como  Commerce es usado, datos tecnicos seran coleccionado desde su tienda y seran enviado a  modmore. Puede eligir los datos que seran coleccionados, (cuantos datos seran coleccionado) configurando el sistema <b>commerce.data_consent</b> .</p>
<p>Los datos coleccionados estan asociados con la licenciatura, faciltando modmore de identificar la funcion usada por Used. Esta informacion puede ser utilizada para soportar el sistema, y tambien encontrar los clientes que usan datos especificos. Nosotros almecanamos los ultimos datos solamente,  calculando bien los valores respectivos.  (e.g. "ModuleFoo es usado en los sitos  X de Y enviando los datos del modulo").</p>
 <p>Datos per site son tratado con confidencia, mientras que datos agregados no identifiables seran enviado. Por ejemplo, si permite a ordenes de ser enviado, esto podra ser publicado diciendo que   "Commerce ha procesado/enviado [total-sum-of-all-sites] ordenes este mes". Pero no diremos "Su Tienda ha enviado [your-total-orders] ordenes este mes, a menos que un permiso sea dado a nosotros por Usted directamente, para hacerlo por escrito.</p>
<p><b>El nivel de consento se ha definido a [[+level]]</b>. El valor por defecto esta 10.</p>
<p>En los niveles siguientos los datos mencionados se han coleccionado<ul class="
    <li>The consent level and shop mode are always collected.</li>
c ui list">:</p>
    <li>El nivel de consento y modo de tienda son siempre coleccionado.</li>
    <li>En el nivel 3+, configuracion basica, como temas, impuestos_calculados, opciones checkout, y monedas </li>
    <li>En el nivel  5+, el nombre/tipos de modulos activados, metodos de pago y d\'expedicion.  </li>
    <li>En el nivel 7+, l\'estado de flujo de trabajo, incluyendo estados cambiados y acciones </li>
    <li>En el nivel 7+,  l\'estado de flujo de trabajo incluyendo estados cambiados y acciones</li>
    <li>En el nivel 10+, el tipo de catalogo integrado (i.e. que tipos  TV son usados)</li>
    <li>En el nivel15+, los numeros de productos por tipo de datos (tecnicos) </li>
    <li>En el nivel 20+, el numero total de ordenes enviados/completados (todo tiempo, 1 ano y 1 mes) 
</li>
    <li>En el nivel 25+, ordenes de ingresos totales (todo tiempo, 1 ano y 1 mes) por moneda</li>
<p>Nunca <b></b> coleccionamos datos personales de sus clientes.</p>
<h3 class="ui header">Datos Coleccionados </h3>
<p>Aqui bajo, va encontrar l\'informacion precisa que se ha coleccionado segun la configuracion presente.</p>







    





';

// About commerce
$_lang['commerce.about.l1'] = 'Commerce es un MODX fuerte extra para ayudarle a vender online, creado por<a href="https://www.modmore.com/commerce/" target="_blank" rel="noopener"> desde 2015.';
$_lang['commerce.about.open_source_libraries'] = 'Bibliotecas Open Source';
$_lang['commerce.about.open_source_libraries.intro'] = 'Commerce utilice varias bibliotecas open source. Nosotros somos gratos para todos conservadores y contribuidores por el trabajo que hacen en sus bibliotecas, y para hacerlo disponible a los otros de usar. Aqui bajo vera una lista de bibliotecas PHP instaladas con el numero de version especifico, licencia, y un enlace para saber mas si esta disponible.';
$_lang['commerce.about.open_source_libraries.others'] = 'Otras bibliotecas usadas en Commerce incluyen:';

// Address fields
$_lang['commerce.address'] = 'Endereco';
$_lang['commerce.address.name'] = 'Nombre y Apelido';
$_lang['commerce.address.fullname'] = 'Nombre y Apelido';
$_lang['commerce.address.firstname'] = 'Primiero Nombre';
$_lang['commerce.address.lastname'] = 'Nombre de Familla';
$_lang['commerce.address.email'] = 'Direccion de Email (de Correo)';
$_lang['commerce.address.company'] = 'Empresa';
$_lang['commerce.address.address'] = 'Endereco';
$_lang['commerce.address.address1'] = 'Endereco';
$_lang['commerce.address.address2'] = 'Endereco (linea 2)';
$_lang['commerce.address.address3'] = 'Endereco (linea 3)';
$_lang['commerce.address.zip'] = 'Codigo Postal';
$_lang['commerce.address.city'] = 'Ciudad';
$_lang['commerce.address.state'] = 'Estado';
$_lang['commerce.address.country'] = 'Pais';
$_lang['commerce.address.phone'] = 'Numero de Telefono';
$_lang['commerce.address.mobile'] = 'Celular';
$_lang['commerce.address.optional'] = '(opcional)';
$_lang['commerce.address.notes'] = 'Notas';
$_lang['commerce.country'] = 'Pais';
$_lang['commerce.countries'] = 'Paises';
$_lang['commerce.weight'] = 'Peso';
$_lang['commerce.weight_unit'] = 'Unidad de Peso';
$_lang['commerce.weights'] = 'Pesos';
$_lang['commerce.weight_from'] = 'Peso de';
$_lang['commerce.weight_until'] = 'Peso hasta';
$_lang['commerce.min_weight'] = 'Peso Minimo de Ordenes'; // The minimum weight for an order to have access to this shipping method
$_lang['commerce.max_weight'] = 'Peso Maximo de Ventas (de ordenes)'; // The minimum weight for an order to have access to this shipping method

// Delivery types
$_lang['commerce.checkout_description'] = 'Dados de Checkout (proceso de checkout)';
$_lang['commerce.checkout_description_description'] = 'Une descripcion breve mostrada durante el checkout, cuando el cliente es preguntado de dar un metodo de envio de productos de este tipo de entrega.';
$_lang['commerce.delivery'] = 'Entrega';
$_lang['commerce.delivery_type'] = 'Tipo de Entrega';
$_lang['commerce.delivery_types'] = 'Tipos de Entrega';
$_lang['commerce.set_default_delivery_type'] = 'Definir como default';
$_lang['commerce.set_default_delivery_type.updated'] = 'El tipo default de entrega ha sido puesto a {{+delivery_type}}!';
$_lang['commerce.delivery_type_not_found'] = 'Ha sido imposible de encontrar el tipo de entrega solicitado';
$_lang['commerce.delivery_type.shipping_desc'] = 'Los productos y metodos de envio son conectados a traves el tipo de entrega. El metodo de entrega sera disponible para ordenes de productos con el mismo tipo de entrega.';
$_lang['commerce.delivery_type.product_desc'] = 'Los productos y metodos de envio son conectados por el tipo de entrega. Los metodos de entrega conectados al tipo de entrega eligido, seran disponibles en checkout.';
$_lang['commerce.delivery_types.add'] = 'Anadir un Tipo de Entrega';
$_lang['commerce.delivery_types.edit'] = 'Editar un Tipo de Entrega';
$_lang['commerce.delivery_types.delete'] = 'Eliminar el Tipo de Entrega';
$_lang['commerce.delivery_types.delete_named'] = 'Eliminar el Tipo de Entrega[[+id]][[+id]]';
$_lang['commerce.add_comDeliveryType'] = 'Anadir un Tipo Estandar de Entrega';
$_lang['commerce.comDeliveryType'] = 'Tipo de Entrega Estandar';
$_lang['commerce.delivery_type.shipping_step'] = 'Mostrar paso d\'expedicion';
$_lang['commerce.delivery_type.shipping_step.description'] = 'Para ordenes que contienen productos con estos tipos de entrega, debe el paso d\'expedicion ser mostrado en el checkou? Al eligir \'\'necesario\'\'\'/requierido\'\', el paso d\'expedicion sera siempre mostrado, y \'nunca\'\' sera siempre ocultado y el metodo de pago mas barato sera seleccionado automaticamente, y \'\'depende\'\' va mostrar el paso solo si hay mas de una opcion d\'expedicion del orden.';
$_lang['commerce.delivery_type.shipping_step.required'] = 'Requierido';
$_lang['commerce.delivery_type.shipping_step.depends'] = 'Depende';
$_lang['commerce.delivery_type.shipping_step.never'] = 'Nunca';
// Shipping methods
$_lang['commerce.shippingmethods'] = 'Metodos de Envio';
$_lang['commerce.shippingmethods.add'] = 'Anadir un Metodo de Envio';
$_lang['commerce.shippingmethods.edit'] = 'Editar Metodo de Envio';
$_lang['commerce.shippingmethods.delete'] = 'Eliminar el Metodo de Entrega';
$_lang['commerce.shippingmethods.delete_named'] = 'Eliminar el Tipo de Entrega [[+name]][[+name]]';
$_lang['commerce.shippingmethods.name_description'] = 'El nombre del metodo del envio es presentado al cliente.';
$_lang['commerce.shippingmethods.description_description'] = 'Una descripcion opctional mas larga que el cliente verra, al eligir el metodo de envio (segun al diseno de checkout).';
$_lang['commerce.shippingmethods.pricing'] = 'Precios';
$_lang['commerce.shippingmethods.price_description'] = 'Un pago estandar del metodo de envio en centavos.';
$_lang['commerce.shippingmethods.price_percentage_description'] = 'Un procentaje del orden total de ventas debe ser pagado para el metodo de envio. Esto numero es definido como numero de hasta 4 decimales (ej. 2.5 por un pago de 2.5%).';
$_lang['commerce.shippingmethods.availability'] = 'Disponibilidad';
$_lang['commerce.shippingmethods.countries.description'] = 'Lista separada por comas de codigos de paises para facilitar el metodo de envio.';
$_lang['commerce.comShippingMethod'] = 'Metodo de Envio Estandar';
$_lang['commerce.add_comShippingMethod'] = 'Anadir Metodo de Envio Estandar';
$_lang['commerce.comShippingMethodByCountry'] = 'Metodo de Envio Especifico por cada pais';
$_lang['commerce.comShippingMethodByWeight'] = 'Metodo de Envio de un Peso Especifico';
$_lang['commerce.add_comShippingMethodByWeight'] = 'Definir al Metodo de Envio de Peso Especifico';
$_lang['commerce.add_comShippingMethodByCountry'] = 'Definir Metodo de Envio Por Pais';

// Shipments
$_lang['commerce.shipments'] = 'Expediciones';
$_lang['commerce.shipment'] = 'Expedicion';
$_lang['commerce.shipment.add'] = 'Anadir Envio';
$_lang['commerce.shipment.edit'] = 'Editar Envio';
$_lang['commerce.shipment.delete'] = 'Anular (\'eliminar\') Expedicion';
$_lang['commerce.shipment.still_in_use'] = 'Este orden d\'expedicion aun tiene productos, pues no puede ser eliminado.';
$_lang['commerce.shipment.cant_edit'] = 'No es posible editar un orden archivado o cancelado. Cambiar l\'estado del orden,o crear un nuevo orden en este caso.';
$_lang['commerce.tracking_reference'] = 'Codigo Serial';
$_lang['commerce.shipment_type'] = 'Tipo de Envio';
$_lang['commerce.shipment_type.description'] = 'Tipos de Envio que pueden ser extenso permite la entrega automatica o procesos relativos. Cuando un tipo de envio ha sido definido, un tipo de entrega adicional puede presentarse en el tipo de entrega asociado, y/o los productos enviados con este metodo de entrega.';
$_lang['commerce.comOrderShipment'] = 'Envio Estandar';

// Editing address
$_lang['commerce.edit_address'] = 'Editar endereco';
$_lang['commerce.add_address'] = 'Anadir[[+type]]';
$_lang['commerce.address_type'] = 'Tipo d\'Endereco (\'Direccion\')';

// Configuration checklist
$_lang['commerce.checklist.success'] = 'Parece bueno!';
$_lang['commerce.checklist.warning'] = 'Aviso';
$_lang['commerce.checklist.error'] = 'Error';
$_lang['commerce.checklist.products'] = 'Productos Creados';
$_lang['commerce.checklist.products_failed'] = 'No ha creado productos todavia, <a href="https://docs.modmore.com/en/Commerce/v1/Product_Catalog/index.html">para la Lista de Productos</a>.';
$_lang['commerce.checklist.shipping_methods'] = 'Los Metodos de Envio han sido definido';
$_lang['commerce.checklist.shipping_methods_failed'] = 'No ha creado a metodos de envio todavia, o no se han activado todavia al modo live.<a href="https://docs.modmore.com/en/Commerce/v1/Shipping_Methods.html">Saber as sobre Metodos de Envio.';
$_lang['commerce.checklist.shipping_methods_none'] = 'En este tipo de entrega<b><b>[[+delivery_type]] no hay metodos d\'expedicion archivados.';
$_lang['commerce.checklist.shipping_methods_none_under_total'] = 'El tipo de entrega<b>[[+delivery_type]]  no tiene metodos d\'expedicion activados para ordenes de un total menos de [[+total]]';
$_lang['commerce.checklist.shipping_methods_none_over_total'] = 'El tipo de entrega<b>[[+delivery_type]] no tiene metodos d\'expedicion activados para ordenes de un total menos de[[+total]]';
$_lang['commerce.checklist.payment_methods'] = 'Metodos de Pago han sido definido';
$_lang['commerce.checklist.payment_methods_failed'] = 'No ha creado a metodos de envio todavia, o no estan activados todavia en el modo de tiempo real. <a href="https://docs.modmore.com/en/Commerce/v1/Payment_Methods/index.html">Saber mas sobre Metodos de Envio</a>.';
$_lang['commerce.checklist.statuses'] = 'Los status han sido configurado';
$_lang['commerce.checklist.statuses_failed'] = 'You haven\'t created any statuses yet. <a href="https://docs.modmore.com/en/Commerce/v1/Statuses/index.html">Learn more about statuses</a>.';
$_lang['commerce.checklist.statuses_draft_failed'] = 'The default status for draft orders either is not set, or it is set to a status that is not in the <code>new</code> state. <a href="https://docs.modmore.com/en/Commerce/v1/Statuses/index.html">Learn more about statuses</a>.';
$_lang['commerce.checklist.statuses_paid_change_failed'] = 'The default status change to execute when a draft order is paid is not set, or the status change does not belong to the configured draft status. <a href="https://docs.modmore.com/en/Commerce/v1/Statuses/index.html">Learn more about statuses</a>.';
$_lang['commerce.checklist.statuses_paid_status_failed'] = 'The target status for when the order is ready for processing does not exist, or is not a status assigned to the "Processing" state. <b>This will cause customers to enter an infinite loop after completing payment.</b> <a href="https://docs.modmore.com/en/Commerce/v1/Statuses/index.html">Learn more about statuses</a>.';
$_lang['commerce.checklist.license'] = 'Licenciatura Comercial';
$_lang['commerce.checklist.license.invalid'] = 'Este campo no tiene una licenciatura valida.';
$_lang['commerce.checklist.license.development'] = 'El sito esta utilizando ahora una licenciatura de desarollo gratuida, para activar el modo live, debe cambiar a un campo live y asinar una licenciatura completa.';
$_lang['commerce.checklist.coupons'] = 'Cupones configurados';
$_lang['commerce.checklist.coupons_failed'] = 'Los cupones pueden ser utilizado, pero na hay codigos de cupones activados.';
$_lang['commerce.checklist.https'] = 'Check de HTTPS';
$_lang['commerce.checklist.https_generated_link_fail'] = 'El enlace generado MODX en la pagina de checkout [[+resource]] no utilice HTTPS.';
$_lang['commerce.checklist.https_curl_fail'] = 'Ha sido imposible de solicitar la pagina checkout de los HTTPS[[+url]] Error cURL ya encontrado [[+error]][[+message]]';
$_lang['commerce.checklist.https_status_fail'] = 'El codigo de status se ha recibido, intentando de cargar la pagina cjeckout de los HTTPS [[+url]]. ';
$_lang['commerce.checklist.currencies'] = 'Monedas';
$_lang['commerce.checklist.no_currencies'] = 'There are no currencies at all. Create them under Configuration > Currencies, or run the Commerce installer to create a standard set of currencies.';
$_lang['commerce.checklist.no_active_currencies'] = 'While there are currencies created, none of them are currently enabled for use with products. Navigate to Configuration > Currencies and enable the currency (or currencies) that you would like to define product pricing in.';
$_lang['commerce.checklist.default_currency_invalid'] = 'The default currency "[[+currency]]" does not exist. Configure the default currency at Configuration > Currencies or by editing the commerce.currency system setting.';
$_lang['commerce.checklist.context_currency_invalid'] = 'The currency "[[+currency]]" for context "[[+context]]" does not exist. Create it, or change the commerce.currency context setting on the [[+context]] context.';
$_lang['commerce.checklist.cron'] = 'Cron for Scheduler';
$_lang['commerce.checklist.scheduler_not_available'] = 'The scheduler is not available, indicating a cron job is not (or not correctly) configured. While you can use Commerce features without the scheduler, using it can boost the performance of the checkout and it may be required for certain extensions. If you\'ve only just enabled the required cron job, it may take a minute to register. <a href="https://docs.modmore.com/en/Commerce/v1/Scheduler/index.html">Learn more in the documentation.</a>';
$_lang['commerce.checklist.admin_template'] = 'Admin Template';
$_lang['commerce.checklist.admin_template.warning_msg'] = 'The admin templates have been copied to the following custom theme path(s): [[+paths]] This can potentially break the interface when updating Commerce and is not recommended.';

// Currencies
$_lang['commerce.currency'] = 'Moneda';
$_lang['commerce.currencies'] = 'Monedas';
$_lang['commerce.add_currency'] = 'Anadir Moneda';
$_lang['commerce.edit_currency'] = 'Editar Moneda';
$_lang['commerce.delete_currency'] = 'Eliminar Moneda';
$_lang['commerce.delete_currency_named'] = 'Eliminar Moneda[[+name]][[+id]]';
$_lang['commerce.set_default_currency'] = 'Definido como Default';
$_lang['commerce.set_default_currency.updated'] = 'Hecho![[+currency]] es ahora definido como moneda preferida.';
$_lang['commerce.currency_not_found'] = 'Imposible de hallar moneda.';
$_lang['commerce.alpha_code'] = 'Codigo Alpha';
$_lang['commerce.numeric_code'] = 'Codigo Numerico';
$_lang['commerce.subunits'] = 'Numero de sub-monedas';
$_lang['commerce.subunits.description'] = 'Las sub-monedas van indicar cuantos numeros decimales hay en esta moneda. La mayoria de monedas tienen 2, contodo unas monedas no tienen numeros decimales, o tienen numero hasta 8.';
$_lang['commerce.currency_prefix'] = 'Prefix';
$_lang['commerce.currency_prefix.description'] = 'Normalmente el simbolo de moneda, como € o $.';
$_lang['commerce.currency_suffix'] = 'Suffix';
$_lang['commerce.currency_suffix.description'] = 'En unas monedas el codigo alpha o simbolo es puesto despues de la monte creada.';
$_lang['commerce.currency_formatting'] = 'Crear en formatos';
$_lang['commerce.decimal_point'] = 'Punto Decimal';
$_lang['commerce.decimal_point.description'] = 'El numero utilizado para mostrar decimales, es sobretodo un punto o un coma.';
$_lang['commerce.thousands_separator'] = 'Separador de Mil';
$_lang['commerce.thousands_separator.description'] = 'El numero entre miles, es sobretodo un punto, un coma o espacio.';
$_lang['commerce.example_format'] = 'Format de Ejemplo';
$_lang['commerce.currency_usage'] = 'Utilizado por';
$_lang['commerce.system_default'] = 'Sistema default';
$_lang['commerce.used_for_product_pricing'] = 'Product pricing'; // Shown in the Currency grid under "Used for" when the currency is enabled and products can set their pricing in the currency

// Reports
$_lang['commerce.reports'] = 'Reportes';
$_lang['commerce.menu.reports_products'] = 'Productos';
$_lang['commerce.menu.reports_financial'] = 'Financial';
$_lang['commerce.menu.reports_orders'] = 'Ordenes';
$_lang['commerce.menu.reports_discounts'] = 'Discuentos';
$_lang['commerce.download_report'] = 'Telecargar Reporte';
$_lang['commerce.report_format'] = 'Formato de Reporte';
$_lang['commerce.report_format.csv'] = 'CSV';
$_lang['commerce.report_format.xml'] = 'XML';
$_lang['commerce.report_format.json'] = 'JSON';
$_lang['commerce.report_format.xlsx'] = 'Excel 2007';
$_lang['commerce.report_format.xls'] = 'Excel 5';
$_lang['commerce.report_format.html'] = 'HTML';
$_lang['commerce.report.group_by_currency'] = 'Grupo por Moneda';
$_lang['commerce.report.sales'] = 'Ventas Diarias';
$_lang['commerce.report.sales.description'] = 'Muestra todas ventas de un periodo de tiempo, coleccionadas por dia.';
$_lang['commerce.report.products'] = 'Productos';
$_lang['commerce.report.products.description'] = 'Archivos de productos exportados y almacenados ahora en Comercio.';
$_lang['commerce.report.topproducts'] = 'Productos Top';
$_lang['commerce.report.topproducts.description'] = 'Creates a report containing all product records, including the quantities sold and revenue attributable to products. When selecting a period or timeframe, only products that were sold in that time are included in the report.';
$_lang['commerce.report.topproducts.quantity_bar'] = 'Bar de Cantidad';
$_lang['commerce.report.topproducts.quantity_pie'] = 'Pieza de Cantidad';
$_lang['commerce.report.topproducts.revenue_bar'] = 'Barra de Totales';
$_lang['commerce.report.topproducts.revenue_pie'] = 'Pieza de Totales';
$_lang['commerce.report.orders'] = 'Ordenes';
$_lang['commerce.report.orders.description'] = 'Full export of orders, including billing and shipping address. Purchased items can be included by checking the box and will cause a single order to be returned in multiple rows, in which the duplicate rows only contain the items.';
$_lang['commerce.report.addresses'] = 'Enderecos';
$_lang['commerce.report.addresses.description'] = 'Full export of the addresses used in orders that are "Processing" or "Completed".';
$_lang['commerce.report.period'] = 'Periodo de tiempo';
$_lang['commerce.report.period_from'] = 'De';
$_lang['commerce.report.period_until'] = 'Hasta';
$_lang['commerce.report.created_after'] = 'Creado despues';
$_lang['commerce.report.created_before'] = 'Creado antes';
$_lang['commerce.report.include_removed'] = 'Incluye productos eliminados';
$_lang['commerce.report.period.all'] = 'Todo Tiempo';
$_lang['commerce.report.period.1y'] = '1 ano';
$_lang['commerce.report.period.6m'] = '6 meses';
$_lang['commerce.report.period.3m'] = '3 meses';
$_lang['commerce.report.period.1m'] = '1 mes';
$_lang['commerce.report.period.1w'] = '1 semana';
$_lang['commerce.report.period.3d'] = '72 horas';
$_lang['commerce.report.period.1d'] = '24 horas';
$_lang['commerce.report.total_sales'] = 'Ventas Totales';
$_lang['commerce.report.total_orders'] = 'Ordenes Totales';
$_lang['commerce.report.total_items'] = 'Productos Totales';
$_lang['commerce.report.taxes_collected'] = 'Impuestos Coleccionados';
$_lang['commerce.report.taxes_collected.description'] = 'Va generar un reporte de todos archvos de productos personales ordenados para procesar y completar ordenes.';
$_lang['commerce.report.taxes_collected.order_created'] = 'Orden Creado';
$_lang['commerce.report.tax_summary'] = 'Tax Summary';
$_lang['commerce.report.tax_summary.description'] = 'Summarises the taxes charged to your customers on all processing, completed, and cancelled orders in the selected timeframe.';
$_lang['commerce.report.coupons'] = 'Codigos de Cupones';
$_lang['commerce.report.coupons.description'] = 'Le permite de exportar codigos de cupones, creados en un cadre de tiempo definido. Estos dados incluyen cuantas veces un cupon se ha utilizado.';
$_lang['commerce.report.transactions'] = 'Transacciones';
$_lang['commerce.report.transactions.description'] = 'Le permite de exportar todas transacciones de un periodo de tiempo definido.';
$_lang['commerce.report.productcustomers'] = 'Clientes que han comprado un Producto';
$_lang['commerce.report.productcustomers.description'] = 'Exporta una lista de productos ordenados, incluyendo enderecos, y compras de productos especiales.';
$_lang['commerce.report.or_date_range'] = 'Or choose a specific date-range, where the from and until dates are inclusive.';
$_lang['commerce.report.group_on_country'] = 'Group by country';
$_lang['commerce.report.empty_filter'] = '(none)';
$_lang['commerce.report.context'] = 'Context';
$_lang['commerce.report.include_items'] = 'Include additional rows with purchased items';

$_lang['commerce.gateway.test_mode'] = 'Modo de Prueba';
$_lang['commerce.gateway.authnet.api_login_id'] = 'ID de Entrada';
$_lang['commerce.gateway.authnet.api_login_id.description'] = 'ID Login';
$_lang['commerce.gateway.authnet.transaction_key'] = 'Codigo de Transaccion';
$_lang['commerce.gateway.authnet.transaction_key.description'] = 'El codigo de transaccion es utilizado por un servidor relativo para crear transacciones reales. Un nuevo codigo podra ser creado en el interfaz de mercante de Authorize.net navigando a Cuenta> Parametros>Parametros de Seguridad>Certificados API& Codigos.';
$_lang['commerce.gateway.authnet.client_key'] = 'Publicar el Codigo Cliente';
$_lang['commerce.gateway.authnet.client_key.description'] = 'El codigo publico de cliente que puede ser utilizado del cliente. El puede ser encontrado o creado en el interfaz de Authorize.net de mercante navigando en Cunta>Parametros>Parametros de Seguridad>Parametros de Seguridad Generales> Codigo Publico del Cliente.';
$_lang['commerce.gateway.authnet.test_mode.description'] = 'Va indicar si estos credenciales son para el sandbox o modo live. Asegurarse que Usted ha definido tambien el metodo de pago, disponible como hay solamente.';
$_lang['commerce.gateway.authnet.developer_mode'] = 'Modo de Desarollo';
$_lang['commerce.gateway.authnet.developer_mode.description'] = 'El modo de prueba es a veces referido comomodo de desarollo, mas es configurado separamente. Si ha activado el modo de test, debe activar el modo de desarollo tambien.';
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

$_lang['commerce.creditcard'] = 'Tarjeta Credita';
$_lang['commerce.creditcard_security'] = 'Seguro de Tarjeta Credita'; // security in the sense of 3dsecure or not
$_lang['commerce.creditcard_brand'] = 'Marca de Tarjeta Credita';
$_lang['commerce.payment'] = 'Payment';
$_lang['commerce.payments'] = 'Payments';
$_lang['commerce.payment_type'] = 'Modo de Pago';
$_lang['commerce.initiated'] = 'Initiated';
$_lang['commerce.paypal_reference'] = 'Referido de PayPal';
$_lang['commerce.paypal_account'] = 'Cuenta Paypal';
$_lang['commerce.paypal_account_status'] = 'Status de Cuenta PayPal';
$_lang['commerce.paypal_seller_protection'] = 'Vendedor de PayPal Protegido';
$_lang['commerce.customer_name'] = 'Nombre Cliente';
$_lang['commerce.customer_account'] = 'Cuenta'; // This is an account in the sense of a bank/checking account
$_lang['commerce.customer_bic'] = 'Codigo de Indetificacion de Banco';
$_lang['commerce.bitcoin_amount'] = 'Monte de Bitcoin';
$_lang['commerce.bitcoin_rate'] = 'Taso de Cambio de BTC-EUR';
$_lang['commerce.stripe_confirmation_method'] = 'Confirmation Method';
$_lang['commerce.stripe_created'] = 'Intent created on';
$_lang['commerce.stripe_payment_method'] = 'Payment Method ID';
$_lang['commerce.transfer_reference'] = 'Transfer Referido'; // e.g. bank transfer reference that the customer may see
$_lang['commerce.voucher'] = 'Voucher'; // the number/reference for things like gift cards or coupons that were used
$_lang['commerce.issuer'] = 'Editor'; // issuer (brand) of a card or bank
$_lang['commerce.guest_checkout'] = 'Guest checkout';
$_lang['commerce.profileId'] = 'Profile ID'; // Mollie profile ID

$_lang['commerce.gateway.multisafepay.api_key'] = 'Codigo API';
$_lang['commerce.gateway.multisafepay.api_key.description'] = 'El Codigo API de MultiSafePay puede encontrarse en la tabla central del mercante, navigando en Parametros>Parametros del Sito Web.';
$_lang['commerce.gateway.multisafepay.locale'] = 'Local';
$_lang['commerce.gateway.multisafepay.locale.description'] = 'El codigo ISO 639-1 de idioma puede ser utilizado en la pagina de pago. Defaults en en para English (ingles).';
$_lang['commerce.gateway.multisafepay.test_mode.description'] = 'Va activar el sandbox para ser utilizado en testes. Podra especificar tambien el metodo de pago disponible.';
$_lang['commerce.gateway.multisafepay.gateway'] = 'Puerta de Salida';
$_lang['commerce.gateway.multisafepay.gateway.any'] = 'Todo';
$_lang['commerce.gateway.multisafepay.gateway.description'] = 'La puerda de entrada y salida a ser utilizado. Si \'\'Any\'\' (\'\'Todo\'\') se ha seleccionado, el cliente sera redirigido a una pagina MultiSafePay relativa donde puede eligir el metodo de pago.';
$_lang['commerce.gateway.sagepay.vendor'] = 'Vendedor';
$_lang['commerce.gateway.sagepay.vendor.description'] = 'El nombre de cuenta utilizado. Esto es el nombre de usuario mas importante con cual puede conectarse a MySagePay. ';
$_lang['commerce.gateway.sagepay.auth_note'] = 'Nota: SagePay se basa en Servidor IP';
$_lang['commerce.gateway.sagepay.auth_note.description'] = 'Es importante, que SagePay no requiere Codigos API adicionales, o contrasenas. Contodo las transacciones son aceptadas solamente en tu nombre Vendedor, y Servidor IP. Usted debera listar su servidor IP en MySagePay, con los Settings (Parametros)Validos IPs. Follow-ups solicitados (por ej. transacciones o reembursos verificados) se basan en la informacion por transaccion.';
$_lang['commerce.VPSTxId'] = 'ID de Transaccion en SagePay';
$_lang['commerce.SecurityKey'] = 'Codigo de Seguro de Transacciones';
$_lang['commerce.returnUrl'] = 'URL de Vuelta';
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
$_lang['commerce.productstv.link_product'] = 'Conectar el Producto Presente'; // This is shown on a button that allows users to search through existing products, and link them to a resource
$_lang['commerce.productstv.unlink'] = 'Deconectar'; // This is shown on a button, when clicked the product will be unlinked from the resource (but not deleted).
$_lang['commerce.productstv.drag_to_reorder'] = 'Copiar& Pegar productos para ordenar de nuevo'; // (ARIA) Label on the sort handle
$_lang['commerce.productstv.is_bundle_product'] = 'Esto es un <b>Paco de Productos </b>, incluyendo los productos seguientes:'; // Shown when the product is a bundle product, followed by a list of the included products
$_lang['commerce.productstv.max_products'] = 'Cantidad Maxima de Productos';
$_lang['commerce.productstv.max_products.desc'] = 'La cantidad maxima de productos que pueden ser agregados o legados. El valor debe ser en 0 para comprar productos inumerables. ';
$_lang['commerce.productstv.product_type'] = 'Nuevo Tipo de Producto';
$_lang['commerce.productstv.product_type.desc'] = 'El tipo de producto eligido para ser utilizado cuando un usuario quiere crear un nuevo producto.';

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
$_lang['commerce.matrix.name_template_desc'] = 'A Twig template to determine how product names are formed. Use {{ column.name }} and {{ row.name }} to insert the SKU set on the column and row respectively. For example, a template of "{{ row.name }} T-Shirt ({{ column.name }})" where the column has a name of "S" and the row has a name of "Green", results in a product name of "Green T-Shirt (S)".';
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

