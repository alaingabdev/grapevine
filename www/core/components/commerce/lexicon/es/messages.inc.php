<?php

// Errors / messages for both frontend and manager
$_lang['commerce.error'] = 'Error';
$_lang['commerce.error_not_found'] = 'No encontrado';
$_lang['commerce.not_found'] = 'La pagina no ha sido Encontrado';
$_lang['commerce.not_found.text'] = 'Ooops, la pagina que ha solicitado no ha sido encontrado. Puede navigar encima para encotrar lo que quiere.';
$_lang['commerce.permission_denied'] = 'Permiso Refusado';
$_lang['commerce.permission_denied.text'] = 'Lo siento, pero no tiene el permiso requierido para acceder [[+request]]. Por favor, consulte su administrador si necesita mas permisos.';
$_lang['commerce.required_permission'] = 'Permiso requierido';
$_lang['commerce.order_not_found'] = 'El orden con ID {{+id}} no es cargado. Es posible que no existe, o talvez ha sido creado en un modo diferente (Test/tiempo real), que sinifica que debe ir al modo diferente antes de poder verlo.';
$_lang['commerce.transaction_not_found'] = 'La transaccion co ID {{+id}} no ha sido cargado. Puede no existir, o talvez ha sido creado de un modo diferente (Test/Live) que sinifica que debe cambiar a modo diferente, antes de verla.';
$_lang['commerce.product_not_found'] = 'El producto con ID {{+ID}} na ha sido cargado.';
$_lang['commerce.added_item_to_cart'] = 'Agregado {{+name}} en su carta.';
$_lang['commerce.added_address_to_order'] = 'Agregado en {{+type}} su orden.';
$_lang['commerce.updated_order_address'] = 'Ha actualizado su {{+type}}.';
$_lang['commerce.selected_shipping_method'] = 'El metodo de envio para su orden es seleccionado.';
$_lang['commerce.error_selecting_shipping_method'] = 'Oops, ha sido un error seleccionando el metodo de envio. Por favor, procure de nuevo.';
$_lang['commerce.could_not_find_product'] = 'Oops, el producto solicitado no ha sido encontrado para agregarlo en su carta.';
$_lang['commerce.product_doesnt_exist'] = 'No hay productos con ese ID.';
$_lang['commerce.cart_empty'] = 'Por favor, agregar un producto al menos en su carta antes de testar.';
$_lang['commerce.thank_you_message'] = 'Gracias por su compra!';
$_lang['commerce.payment_received'] = 'Su {{+name}} pago ha sido recibido. Gracias!';
$_lang['commerce.error_creating_transaction'] = 'Ha sido un error en su {{+name}} transaccion: {{+message}}';
$_lang['commerce.error_verifying_transaction'] = 'El sistema ha podido encontrar la transaccion para verificarla. Si ha hecho su pago con exito, debe repetir la transaccion con mano para que sea aprobado. Puede contactar al servicio cliente en este caso. ';
$_lang['commerce.save_error_creating_transaction'] = 'No ha podido procesar su transaccion. Vuelve por favor mas tarde con un modo de pago diferente.';
$_lang['commerce.payment_exception'] = 'Un error importante a ocurido procesando su pago. Por favor volver mas tarde con un modo de pago diferente.';
$_lang['commerce.error_loading_gateway'] = 'La entrada del pago solicitado na ha sido procesado.';
$_lang['commerce.error_loading_transaction'] = 'No pudo encontrar la transaccion para verificar. Si su pago se hizo con exito, su transaccion  debera ser aprobado manualmente. Por favor contacte el servicio cliente.';
$_lang['commerce.error_cancelling_transaction'] = 'No ha encontrado la transaccion para cancelarla. Esta ha sido ya completado o anulado.';
$_lang['commerce.transaction_cancelled'] = 'La [[+method]] transaccion ha sido anulado.';
$_lang['commerce.transaction_failed'] = 'La [[+method]] transaccion no ha sido completado.';
$_lang['commerce.setting_not_found'] = 'Oops, el parametro del actualizar del sistema, no parece existir.';
$_lang['commerce.item_price_changed'] = 'El precio de[[+name]] ha cambiado de [[+from]] a[[+to]]';
$_lang['commerce.error_code'] = 'Codigo Erroneo';
$_lang['commerce.error_data'] = 'Dados Erroneos';
$_lang['commerce.redirectUrl'] = 'URL de Pago';
$_lang['commerce.redirectMethod'] = 'Enviar Metodo';
$_lang['commerce.redirectData'] = 'Determinar Datos';

// Generic validation
$_lang['commerce.validation.required'] = 'Este campo es obligatorio.';
$_lang['commerce.validation.too_short'] = 'Este valor es muy breve.';
$_lang['commerce.validation.too_long'] = 'Este valor es muy largo.';
$_lang['commerce.validation.value_not_allowed'] = 'Este valor no es permitida.';
$_lang['commerce.validation.too_low'] = 'Este valor es muy bajo';
$_lang['commerce.validation.too_high'] = 'Este valor es muy alto.';
$_lang['commerce.validation.not_a_number'] = 'Esperando un valor numerico.';

// Order logs
$_lang['commerce.log.order_created'] = 'Producto compra creado por la carta';
$_lang['commerce.log.order_created_manually'] = 'Order object created manually from the admin dashboard';
$_lang['commerce.log.item_quantity_changed'] = 'Cantidad [[+name]] cambiada por[[+quantity_before]]';
$_lang['commerce.log.item_added'] = '[[+quantity]][[+name]] anadida en la carta';
$_lang['commerce.log.item_removed'] = 'Producto eliminado [[+quantity]][[+name]] de la carta';
$_lang['commerce.log.product_quantity_changed'] = 'Added a product which changed [[+name]] quantity from [[+quantity_before]] to [[+quantity_after]]';
$_lang['commerce.log.product_added'] = 'Added [[+quantity]]x [[+name]] as a product to cart';
$_lang['commerce.log.guest_checkout'] = 'Puede testar como invitado';
$_lang['commerce.log.address_added'] = 'Agregado [[+type]] al orden';
$_lang['commerce.log.address_modified'] = 'Modificado[[+type]]:[[+fields]]';
$_lang['commerce.log.shipping_method_added'] = 'El metodo de envio ha sido definido al [[+name]';
$_lang['commerce.log.initiated_transaction'] = 'Transaccion con ID [[+method_name]] procesada';
$_lang['commerce.log.failed_transaction'] = '[[+method_name]] la transaccion# [[+transaction]] ha fracasada con mensaje[[+message]]';
$_lang['commerce.log.cancelled_transaction'] = '[[+method_name]] la transaccion # [[+transaction]] marcado como cancelada';
$_lang['commerce.log.completed_transaction'] = 'Transaccion[[+method_name]] completada con # [[+transaction]]';
$_lang['commerce.log.order_processing'] = 'El test ha sido completado, y el orden es marcado para ser procesado';
$_lang['commerce.log.order_completed'] = 'Orden marcado por completo';
$_lang['commerce.log.order_cancelled'] = 'Orden cancelado';
$_lang['commerce.log.status_change'] = 'El status del orden ha cambiado de[[+old_status_name]] a[[+new_status_name]]';
$_lang['commerce.log.message_sent'] = 'El[[+type]] ha sido enviado a[[+recipient]]';
