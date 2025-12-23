<?php

// Errors / messages for both frontend and manager
$_lang['commerce.error'] = 'Errore';
$_lang['commerce.error_not_found'] = 'Non trovata';
$_lang['commerce.not_found'] = 'Pagina non trovata';
$_lang['commerce.not_found.text'] = 'Ops, la pagina richiesta potrebbe non essere trovata. Si prega di utilizzare la navigazione in alto per trovare quello che stai cercando.';
$_lang['commerce.permission_denied'] = 'Permesso negato';
$_lang['commerce.permission_denied.text'] = 'Spiacente, non hai i permessi richiesti per accedere a "[[+request]]". Per cortesia consulta il tuo amministratore se necessiti di permessi addizionali.';
$_lang['commerce.required_permission'] = 'Autorizzazioni necessarie';
$_lang['commerce.order_not_found'] = 'L\'ordine con ID [[+id]] non può essere caricato. Potrebbe non esistere, o forse che è stato creato in una modalità diversa (Test/Live), che significa che è necessario passare alla modalità diverse prima di poterlo visualizzare.';
$_lang['commerce.transaction_not_found'] = 'La transazione con ID [[+id]] non può essere caricata. Potrebbe non esistere, o forse è stata creata in una modalità diversa (Test/Live), che significa che è necessario cambiare modalità prima di poterla visualizzare.';
$_lang['commerce.product_not_found'] = 'Il prodotto con l\'ID [[+ id]] non può essere caricato.';
$_lang['commerce.added_item_to_cart'] = '[[+name]] è stato aggiunto al tuo carrello.';
$_lang['commerce.added_address_to_order'] = 'Il tuo [[+type]] è stato aggiunto al tuo ordine.';
$_lang['commerce.updated_order_address'] = 'Updated your [[+type]].';
$_lang['commerce.selected_shipping_method'] = 'Metodo di spedizione per il vostro ordine selezionato.';
$_lang['commerce.error_selecting_shipping_method'] = 'Oops, qualcosa è andato storto selezionando il metodo di spedizione. Si prega di riprovare.';
$_lang['commerce.could_not_find_product'] = 'Oops, il prodotto da aggiungere al tuo carrello non è stato trovato.';
$_lang['commerce.product_doesnt_exist'] = 'Non esiste alcun prodotto con quel ID.';
$_lang['commerce.cart_empty'] = 'Si prega di aggiungere almeno un prodotto al vostro carrello prima di effettuare il check-out.';
$_lang['commerce.thank_you_message'] = 'Grazie per il vostro acquisto!';
$_lang['commerce.payment_received'] = 'Il voastro pagamento [[+name]] è stato ricevuto. Grazie!';
$_lang['commerce.error_creating_transaction'] = 'Qualcosa è andato storto creando la tua transazione [[+name]]: [[+ messaggio]]';
$_lang['commerce.error_verifying_transaction'] = 'Non riusciamo a trovare la transazione da verificare. Se il pagamento è andato a buon fine, la transazione dovrà essere approvata manualmente. Si prega di contattare il nostro supporto clienti. ';
$_lang['commerce.save_error_creating_transaction'] = 'Impossibile inizializzare la transazione. Si prega di riprovare più tardi o utilizzare un metodo diverso.';
$_lang['commerce.payment_exception'] = 'Si è verificato un errore critico durante il tentativo di elaborare il pagamento. Si prega di riprovare o utilizzare un metodo di pagamento diverso.';
$_lang['commerce.error_loading_gateway'] = 'Il gateway di pagamento richiesto non può essere caricato.';
$_lang['commerce.error_loading_transaction'] = 'Non è stato possibile trovare la transazione da verificare. Se il pagamento è stato effettuato, sarà necessario approvare la transazione manualmente. Cortesemente contatta il nostro servizio clienti. ';
$_lang['commerce.error_cancelling_transaction'] = 'Non riusciamo a trovare la transazione da annullare. Potrebbe essere già completata o annullata.';
$_lang['commerce.transaction_cancelled'] = 'La transazione [[+method]] è stata annullata.';
$_lang['commerce.transaction_failed'] = 'Impossibile completare la transazione [[+method]].';
$_lang['commerce.setting_not_found'] = 'Oops, l\'impostazione che avrebbe dovuto essere aggiornata non sembra esistere.';
$_lang['commerce.item_price_changed'] = 'Il prezzo per "[[+name]]" è cambiato da [[+from]] a [[+to]]';
$_lang['commerce.error_code'] = 'Codice di errore';
$_lang['commerce.error_data'] = 'Error Data';
$_lang['commerce.redirectUrl'] = 'URL di pagamento';
$_lang['commerce.redirectMethod'] = 'Redirect Method';
$_lang['commerce.redirectData'] = 'Redirect Data';

// Generic validation
$_lang['commerce.validation.required'] = 'Questo campo è obbligatorio.';
$_lang['commerce.validation.too_short'] = 'Questo valore è troppo breve.';
$_lang['commerce.validation.too_long'] = 'Questo valore è troppo lungo.';
$_lang['commerce.validation.value_not_allowed'] = 'Il valore non è consentito.';
$_lang['commerce.validation.too_low'] = 'This value is too low.';
$_lang['commerce.validation.too_high'] = 'This value is too high.';
$_lang['commerce.validation.not_a_number'] = 'Expecting a numeric value.';

// Order logs
$_lang['commerce.log.order_created'] = 'Oggetto ordine creato dal carrello';
$_lang['commerce.log.order_created_manually'] = 'Order object created manually from the admin dashboard';
$_lang['commerce.log.item_quantity_changed'] = 'Modificata la quantità [[+name]] da [[+ quantity_before]] a [[+ quantity_after]]';
$_lang['commerce.log.item_added'] = 'Aggiunto [[+quantity]] x [[+name]] al carrello';
$_lang['commerce.log.item_removed'] = 'Elemento rimosso dal carrello [[+quantity]] x [[+name]]';
$_lang['commerce.log.product_quantity_changed'] = 'Added a product which changed [[+name]] quantity from [[+quantity_before]] to [[+quantity_after]]';
$_lang['commerce.log.product_added'] = 'Added [[+quantity]]x [[+name]] as a product to cart';
$_lang['commerce.log.guest_checkout'] = 'Effettuare il checkout come ospite';
$_lang['commerce.log.address_added'] = 'Added [[+type]] to order';
$_lang['commerce.log.address_modified'] = 'Modified [[+type]]: [[+fields]]';
$_lang['commerce.log.shipping_method_added'] = 'Metodo di spedizione impostato su [[+nome]]';
$_lang['commerce.log.initiated_transaction'] = 'Avviata transazione [[+method_name]] con ID [[+transaction]]';
$_lang['commerce.log.failed_transaction'] = 'Transazione [[+method_name]] n. [[+transaction]] non riuscita con il seguente messaggio [[+message]]';
$_lang['commerce.log.cancelled_transaction'] = 'Transazione [[+method_name]] #[[+transaction]] segnata come cancellata';
$_lang['commerce.log.completed_transaction'] = 'Transazione [[+method_name]] completata. Id transazione [[+transaction]]';
$_lang['commerce.log.order_processing'] = 'Check-out completato, ordine contrassegnato per l\'elaborazione';
$_lang['commerce.log.order_completed'] = 'Ordine contrassegnato come concluso';
$_lang['commerce.log.order_cancelled'] = 'Ordine annullato';
$_lang['commerce.log.status_change'] = 'Stato dell\'ordine modificato da [[+ old_status_name]] a [[+ new_status_name]]';
$_lang['commerce.log.message_sent'] = '[[+type]] inviato a [[+recipient]]';
