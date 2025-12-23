<?php

// Errors / messages for both frontend and manager
$_lang['commerce.error'] = 'Fehler';
$_lang['commerce.error_not_found'] = 'Nicht gefunden';
$_lang['commerce.not_found'] = 'Seite nicht gefunden';
$_lang['commerce.not_found.text'] = 'Hoppla, die von die Ihnen angeforderte Seite konnte nicht gefunden werden. Bitte benutzen Sie die Navigation oben um zu finden, was Sie suchen.';
$_lang['commerce.permission_denied'] = 'Zugriff verweigert';
$_lang['commerce.permission_denied.text'] = 'Es fehlt Ihnen die erforderliche Berechtigung auf "[[+request]]" zuzugreifen. Konsultieren Sie bitte Ihren Administrator, wenn Sie zusätzliche Berechtigungen benötigen.';
$_lang['commerce.required_permission'] = 'Erforderliche Berechtigungen';
$_lang['commerce.order_not_found'] = 'Laden der Bestellung mit der ID [[+id]] fehlgeschlagen. Entweder existiert sie nicht oder wurde vielleicht in einem anderen Modus erstellt (Test/Live). Bitte ggf. den Modus wechseln.';
$_lang['commerce.transaction_not_found'] = 'Laden der Transaktion mit der ID [[+id]] fehlgeschlagen. Entweder existiert sie nicht oder wurde vielleicht in einem anderen Modus erstellt (Test/Live). Bitte ggf. den Modus wechseln.';
$_lang['commerce.product_not_found'] = 'Laden des Produkts mit der ID [[+id]] fehlgeschlagen.';
$_lang['commerce.added_item_to_cart'] = '[[+name]] wurde Ihrem Warenkorb hinzugefügt.';
$_lang['commerce.added_address_to_order'] = 'Ihre Adresse [[+type]] wurde zur Bestellung hinzugefügt.';
$_lang['commerce.updated_order_address'] = 'Adresstyp geändert: [[+type]].';
$_lang['commerce.selected_shipping_method'] = 'Die ausgewählte Versandart für Ihre Bestellung.';
$_lang['commerce.error_selecting_shipping_method'] = 'Hoppla, irgendetwas ging bei dem Versuch schief, die Versandart auszuwählen. Bitte versuchen Sie es erneut.';
$_lang['commerce.could_not_find_product'] = 'Hoppla, das gewünschte Produkt konnte nicht gefunden werden das zu Ihrem Warenkorb hinzugefügt werden sollte.';
$_lang['commerce.product_doesnt_exist'] = 'Kein Produkt mit dieser ID vorhanden.';
$_lang['commerce.cart_empty'] = 'Bitte legen Sie mindestens ein Produkt in den Warenkorb bevor Sie zur Kasse gehen.';
$_lang['commerce.thank_you_message'] = 'Vielen Dank für Ihren Einkauf!';
$_lang['commerce.payment_received'] = 'Ihre [[+name]] Zahlung ist eingegangen. Vielen Dank!';
$_lang['commerce.error_creating_transaction'] = 'Etwas ging schief, Ihre [[+name]] Transaktion zu erstellen: [[+message]]';
$_lang['commerce.error_verifying_transaction'] = 'Die zu überprüfende Transaktion konnte nicht gefunden werden. Wenn Ihre Zahlung erfolgreich war, wird Ihre Transaktion manuell bestätigt werden müssen. Bitte kontaktieren Sie unseren Kundensupport. ';
$_lang['commerce.save_error_creating_transaction'] = 'Es ist nicht möglich die Transaktion zu einzuleiten. Bitte versuchen Sie es später noch einmal oder verwenden Sie eine andere Methode.';
$_lang['commerce.payment_exception'] = 'Bei dem Versuch, Ihre Zahlung zu verarbeiten, ist ein schwerwiegender Fehler aufgetreten. Bitte versuchen Sie es erneut, oder wählen Sie eine andere Zahlungsmethode.';
$_lang['commerce.error_loading_gateway'] = 'Die angeforderte Zahlungs-Schnittstelle konnte nicht geladen werden.';
$_lang['commerce.error_loading_transaction'] = 'Die zu überprüfende Transaktion konnte nicht gefunden werden. Wenn Ihre Zahlung erfolgreich war, wird Ihre Transaktion manuell bestätigt werden müssen. Bitte kontaktieren Sie unseren Kundensupport. ';
$_lang['commerce.error_cancelling_transaction'] = 'Die abzubrechende Transaktion konnte nicht gefunden werden. Sie kann bereits abgeschlossen oder abgebrochen sein.';
$_lang['commerce.transaction_cancelled'] = 'Die [[+method]]-Transaktion wurde abgebrochen.';
$_lang['commerce.transaction_failed'] = 'Die [[+method]]-Transaktion konnte nicht abgeschlossen werden.';
$_lang['commerce.setting_not_found'] = 'Hoppla, die Systemeinstellung, die aktualisiert werden soll, scheint nicht zu existieren.';
$_lang['commerce.item_price_changed'] = 'Der Preis für "[[+name]]" hat sich von [[+from]] zu [[+to]] geändert';
$_lang['commerce.error_code'] = 'Fehlercode';
$_lang['commerce.error_data'] = 'Fehlerdaten';
$_lang['commerce.redirectUrl'] = 'Zahlungs-URL';
$_lang['commerce.redirectMethod'] = 'Umleitungsmethode';
$_lang['commerce.redirectData'] = 'Daten umleiten';

// Generic validation
$_lang['commerce.validation.required'] = 'Dieses Feld ist erforderlich.';
$_lang['commerce.validation.too_short'] = 'Dieser Wert ist zu kurz.';
$_lang['commerce.validation.too_long'] = 'Dieser Wert ist zu lang.';
$_lang['commerce.validation.value_not_allowed'] = 'Der Wert ist nicht zulässig.';
$_lang['commerce.validation.too_low'] = 'Dieser Wert ist zu klein.';
$_lang['commerce.validation.too_high'] = 'Dieser Wert ist zu hoch.';
$_lang['commerce.validation.not_a_number'] = 'Eine numerischer Wert wird erwartet.';

// Order logs
$_lang['commerce.log.order_created'] = 'Bestellung aus Warenkorb erstellt';
$_lang['commerce.log.order_created_manually'] = 'Order object created manually from the admin dashboard';
$_lang['commerce.log.item_quantity_changed'] = 'Die Menge für [[+name]] wurde von [[+quantity_before]] auf [[+quantity_after]] geändert';
$_lang['commerce.log.item_added'] = 'Zusätzliche [[+quantity]]x [[+name]] in den Warenkorb gelegt';
$_lang['commerce.log.item_removed'] = '[[+name]] wurde [[+quantity]]x aus dem Warenkorb entfernt';
$_lang['commerce.log.product_quantity_changed'] = 'Added a product which changed [[+name]] quantity from [[+quantity_before]] to [[+quantity_after]]';
$_lang['commerce.log.product_added'] = 'Added [[+quantity]]x [[+name]] as a product to cart';
$_lang['commerce.log.guest_checkout'] = 'Als Gast zur Kasse gehen';
$_lang['commerce.log.address_added'] = 'Adresse [[+type]] wurde der Bestellung hinzugefügt';
$_lang['commerce.log.address_modified'] = 'Geändert [[+type]]: [[+fields]]';
$_lang['commerce.log.shipping_method_added'] = 'Versandart auf [[+name]] setzen';
$_lang['commerce.log.initiated_transaction'] = '[[+method_name]]-Transaktion mit ID [[+transaction]] eingeleitet';
$_lang['commerce.log.failed_transaction'] = '[[+method_name]] Transaktion #[[+transaction]] fehlgeschlagen: [[+message]]';
$_lang['commerce.log.cancelled_transaction'] = '[[+method_name]] Transaktion #[[+transaction]] als storniert markiert';
$_lang['commerce.log.completed_transaction'] = '[[+method_name]]-Transaktion #[[+transaction]] abgeschlossen';
$_lang['commerce.log.order_processing'] = 'Chechkout abgeschlossen, Bestellung markiert für Bearbeitung';
$_lang['commerce.log.order_completed'] = 'Bestellung als abgeschlossen markiert';
$_lang['commerce.log.order_cancelled'] = 'Bestellung storniert';
$_lang['commerce.log.status_change'] = 'Der Bestellstatus wurde von [[+old_status_name]] auf [[+new_status_name]] geändert';
$_lang['commerce.log.message_sent'] = '[[+type]] gesendet an [[+recipient]]';
