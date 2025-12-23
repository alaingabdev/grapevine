<?php

// Errors / messages for both frontend and manager
$_lang['commerce.error'] = 'Hiba';
$_lang['commerce.error_not_found'] = 'Nem található';
$_lang['commerce.not_found'] = 'Oldal nem található';
$_lang['commerce.not_found.text'] = 'Oops, the page you requested could not be found. Please use the navigation above to find what you\'re looking for.';
$_lang['commerce.permission_denied'] = 'Hozzáférés megtagadva';
$_lang['commerce.permission_denied.text'] = 'Sorry, you lack the required permission(s) to access "[[+request]]". Please consult your administrator if you need additional permissions.';
$_lang['commerce.required_permission'] = 'Required permission(s)';
$_lang['commerce.order_not_found'] = 'The order with ID [[+id]] could not be loaded. It may not exist, or perhaps it was created in a different mode (Test/Live), which means you need to switch to the different mode before you can view it.';
$_lang['commerce.transaction_not_found'] = 'The transaction with ID [[+id]] could not be loaded. It may not exist, or perhaps it was created in a different mode (Test/Live), which means you need to switch to the different mode before you can view it.';
$_lang['commerce.product_not_found'] = 'The product with ID [[+id]] could not be loaded.';
$_lang['commerce.added_item_to_cart'] = '[[+name]] hozzáadva a kosárhoz.';
$_lang['commerce.added_address_to_order'] = '[[+type]] hozzáadva a rendeléshez.';
$_lang['commerce.updated_order_address'] = '[[+type]] frissítve.';
$_lang['commerce.selected_shipping_method'] = 'A szállítási mód kiválasztásra került a rendeléséhez.';
$_lang['commerce.error_selecting_shipping_method'] = 'Oops, something went wrong selecting the shipping method. Please try again.';
$_lang['commerce.could_not_find_product'] = 'Oops, could not find the requested product to add to your cart.';
$_lang['commerce.product_doesnt_exist'] = 'Ezzel az azonosítóval nem található termék.';
$_lang['commerce.cart_empty'] = 'Kérjük, a vásárláshoz tegyen egy terméket a kosárba!';
$_lang['commerce.thank_you_message'] = 'Köszönjük a megrendelését!';
$_lang['commerce.payment_received'] = 'A [[+name]] fizetését megkaptuk, köszönjük!';
$_lang['commerce.error_creating_transaction'] = 'Nem sikerült a [[+name]] tranzakció elindítása: [[+message]]';
$_lang['commerce.error_verifying_transaction'] = 'Nem sikerült a [[+name]] tranzakció ellenőrzése: [[+message]]';
$_lang['commerce.save_error_creating_transaction'] = 'Nem indítható el a tranzakció. Kérjük, próbálkozzon újból vagy válasszon más fizetési módot.';
$_lang['commerce.payment_exception'] = 'A fizetés feldolgozása során kritikus hiba történt. Kérjük, próbálkozzon újból vagy válasszon más fizetési módot.';
$_lang['commerce.error_loading_gateway'] = 'A kiválasztott fizetési szolgáltatót nem sikerült betölteni.';
$_lang['commerce.error_loading_transaction'] = 'Could not find the transaction to verify. If your payment was successful, your transaction will need to be manually approved. Please contact our customer support. ';
$_lang['commerce.error_cancelling_transaction'] = 'Could not find the transaction to cancel. It may have already been completed or cancelled.';
$_lang['commerce.transaction_cancelled'] = 'A [[+method]] tranzakció megszakításra került.';
$_lang['commerce.transaction_failed'] = 'A [[+method]] tranzakció sikertelenül végződött.';
$_lang['commerce.setting_not_found'] = 'Oops, the system setting that was supposed to get updated does not seem to exist.';
$_lang['commerce.item_price_changed'] = '"[[+name]]" ára [[+from]] volt és [[+to]] lett.';
$_lang['commerce.error_code'] = 'Hibakód';
$_lang['commerce.error_data'] = 'Hiba adatok';
$_lang['commerce.redirectUrl'] = 'Fizetési URL';
$_lang['commerce.redirectMethod'] = 'Átirányítási mód';
$_lang['commerce.redirectData'] = 'Átirányítási adatok';

// Generic validation
$_lang['commerce.validation.required'] = 'A mező kitöltése kötelező.';
$_lang['commerce.validation.too_short'] = 'A mező tartalma túl rövid.';
$_lang['commerce.validation.too_long'] = 'A mező tartalma túl hosszú.';
$_lang['commerce.validation.value_not_allowed'] = 'Ez az érték nem megengedett.';
$_lang['commerce.validation.too_low'] = 'A mező értéke túl alacsony.';
$_lang['commerce.validation.too_high'] = 'A mező értéke túl magas.';
$_lang['commerce.validation.not_a_number'] = 'Az értéknek számnak kell lennie.';

// Order logs
$_lang['commerce.log.order_created'] = 'Megrendelés objektum létrejött a kosár alapján.';
$_lang['commerce.log.order_created_manually'] = 'Order object created manually from the admin dashboard';
$_lang['commerce.log.item_quantity_changed'] = 'A [[+name]] mennyisége [[+quantity_before]] volt és [[+quantity_after]] lett';
$_lang['commerce.log.item_added'] = '[[+quantity]] [[+name]] került a kosárba';
$_lang['commerce.log.item_removed'] = '[[+quantity]] [[+name]] eltávolításra került a kosárból';
$_lang['commerce.log.product_quantity_changed'] = 'Added a product which changed [[+name]] quantity from [[+quantity_before]] to [[+quantity_after]]';
$_lang['commerce.log.product_added'] = 'Added [[+quantity]]x [[+name]] as a product to cart';
$_lang['commerce.log.guest_checkout'] = 'Válassza a vendégként történő vásárláshoz';
$_lang['commerce.log.address_added'] = 'A [[+type]] a rendeléshez adva';
$_lang['commerce.log.address_modified'] = '[[+type]] módosításra került: [[+fields]]';
$_lang['commerce.log.shipping_method_added'] = 'A szállítási mód beállításra került a következőre: [[+name]]';
$_lang['commerce.log.initiated_transaction'] = 'A [[+method_name]] tranzakció a [[+transaction]] azonosítóval elindításra került';
$_lang['commerce.log.failed_transaction'] = 'A [[+method_name]] tranzakció #[[+transaction]] sikertelenül végződött a követező üzenettel: [[+message]]';
$_lang['commerce.log.cancelled_transaction'] = 'A [[+method_name]] tranzakció #[[+transaction]] megszakításra került';
$_lang['commerce.log.completed_transaction'] = 'A [[+method_name]] tranzakció #[[+transaction]] befejeződött';
$_lang['commerce.log.order_processing'] = 'A vásárlás befejeződött, a rendelés feldolgozásra vár';
$_lang['commerce.log.order_completed'] = 'A rendelés feldolgozása befejeződött';
$_lang['commerce.log.order_cancelled'] = 'Rendelés lemondásra került';
$_lang['commerce.log.status_change'] = 'A rendelés állapota [[+old_status_name]] volt és [[+new_status_name]] lett.';
$_lang['commerce.log.message_sent'] = '[[+type]] elküdve [[+recipient]] részére';
