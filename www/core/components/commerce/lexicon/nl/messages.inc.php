<?php

// Errors / messages for both frontend and manager
$_lang['commerce.error'] = 'Fout';
$_lang['commerce.error_not_found'] = 'Niet gevonden';
$_lang['commerce.not_found'] = 'Pagina niet gevonden';
$_lang['commerce.not_found.text'] = 'De opgevraagde pagina kon niet worden gevonden. Gebruik de navigatie hierboven om te vinden wat u zoekt.';
$_lang['commerce.permission_denied'] = 'Toegang geweigerd';
$_lang['commerce.permission_denied.text'] = 'Sorry, je hebt niet de benodige rechten om "[[+request]]" op te vragen. Neem contact op met de administrator als aanvullende rechten nodig zijn.';
$_lang['commerce.required_permission'] = 'Benodigde rechten';
$_lang['commerce.order_not_found'] = 'De bestelling met ID [[+id]] kon niet worden geladen. Wellicht bestaat de order niet, of was de order aangemaakt in een andere modus (test/live), waardoor je eerst van modus moet wisselen.';
$_lang['commerce.transaction_not_found'] = 'De transactie met ID [[+id]] kon niet worden geladen. Wellicht bestaat de transactie niet, of was deze in een andere modus (test of live) aangemaakt waardoor deze in de huidige modus niet beschikbaar is.';
$_lang['commerce.product_not_found'] = 'Het product met ID [[+id]] kon niet worden geladen.';
$_lang['commerce.added_item_to_cart'] = '[[+name]] is toegevoegd aan uw winkelwagen.';
$_lang['commerce.added_address_to_order'] = 'Uw [[+type]] is toegevoegd aan de bestelling.';
$_lang['commerce.updated_order_address'] = 'Uw [[+type]] is bijgewerkt.';
$_lang['commerce.selected_shipping_method'] = 'Verzendmethode voor uw bestelling geselecteerd.';
$_lang['commerce.error_selecting_shipping_method'] = 'Oeps, er ging iets mis met het selecteren van de verzendmethode. Probeer het alstublieft opnieuw.';
$_lang['commerce.could_not_find_product'] = 'Oeps, het gekozen product kon niet gevonden worden en niet aan uw winkelwagentje worden toegevoegd.';
$_lang['commerce.product_doesnt_exist'] = 'Er bestaat geen product met dat nummer.';
$_lang['commerce.cart_empty'] = 'Voeg ten minste één product toe aan uw winkelwagentje voor door te gaan naar de kassa.';
$_lang['commerce.thank_you_message'] = 'Bedankt voor uw aankoop!';
$_lang['commerce.payment_received'] = 'Uw [[+name]] betaling is ontvangen. Bedankt!';
$_lang['commerce.error_creating_transaction'] = 'Er is iets misgegaan met uw [[+name]] betaling: [[+message]]';
$_lang['commerce.error_verifying_transaction'] = 'Het was niet mogelijk om de transactie te vinden om te verifiëren. Mocht u al betaald hebben, dan zal de betaling handmatig goedgekeurd moeten worden. Neem contact op met ons team. ';
$_lang['commerce.save_error_creating_transaction'] = 'De betaling kon niet aangemaakt worden. Probeer het later opnieuw, of gebruik een andere betaalmethode.';
$_lang['commerce.payment_exception'] = 'Er is een kritieke fout opgetreden tijdens het verwerken van uw betaling. Probeer het opnieuw of gebruik een andere betaalmethode.';
$_lang['commerce.error_loading_gateway'] = 'De opgevraagde betaalmethode kan niet worden geladen.';
$_lang['commerce.error_loading_transaction'] = 'Het was niet mogelijk om de transactie te vinden om te verifiëren. Mocht u al betaald hebben, dan zal de betaling handmatig goedgekeurd moeten worden. Neem contact op met ons team. ';
$_lang['commerce.error_cancelling_transaction'] = 'Kon de transactie niet vinden om te annuleren. Waarschijnlijk was de transactie al voltooid of geannuleerd.';
$_lang['commerce.transaction_cancelled'] = 'De [[+method]] transactie is geannuleerd.';
$_lang['commerce.transaction_failed'] = 'De [[+method]] transactie kon niet worden voltooid.';
$_lang['commerce.setting_not_found'] = 'Oeps, de systeeminstelling die bijgewerkt moest worden lijkt niet te bestaan.';
$_lang['commerce.item_price_changed'] = 'De prijs voor "[[+name]]" is veranderd van [[+from]] naar [[+to]]';
$_lang['commerce.error_code'] = 'Foutcode';
$_lang['commerce.error_data'] = 'Foutgegevens';
$_lang['commerce.redirectUrl'] = 'Betaal URL';
$_lang['commerce.redirectMethod'] = 'Redirectmethode';
$_lang['commerce.redirectData'] = 'Redirect gegevens';

// Generic validation
$_lang['commerce.validation.required'] = 'Dit veld is verplicht.';
$_lang['commerce.validation.too_short'] = 'Deze waarde is te kort.';
$_lang['commerce.validation.too_long'] = 'Deze waarde is te lang.';
$_lang['commerce.validation.value_not_allowed'] = 'De waarde is niet toegestaan.';
$_lang['commerce.validation.too_low'] = 'Deze waarde is te laag.';
$_lang['commerce.validation.too_high'] = 'Deze waarde is te hoog.';
$_lang['commerce.validation.not_a_number'] = 'Vul een numerieke waarde in.';

// Order logs
$_lang['commerce.log.order_created'] = 'Bestelling aangemaakt vanuit de winkelwagen';
$_lang['commerce.log.order_created_manually'] = 'Order object created manually from the admin dashboard';
$_lang['commerce.log.item_quantity_changed'] = 'Hoeveelheid voor [[+name]] veranderd van [[+quantity_before]] naar [[+quantity_after]]';
$_lang['commerce.log.item_added'] = '[[+quantity]]x [[+name]] toegevoegd aan de winkelwagen';
$_lang['commerce.log.item_removed'] = 'Artikel [[+quantity]]x [[+name]] verwijderd uit winkelwagen';
$_lang['commerce.log.product_quantity_changed'] = 'Added a product which changed [[+name]] quantity from [[+quantity_before]] to [[+quantity_after]]';
$_lang['commerce.log.product_added'] = 'Added [[+quantity]]x [[+name]] as a product to cart';
$_lang['commerce.log.guest_checkout'] = 'Klant heeft gekozen om als gast verder te gaan';
$_lang['commerce.log.address_added'] = '[[+type]] toegevoegd aan bestelling';
$_lang['commerce.log.address_modified'] = '[[+type]] gewijzigd: [[+fields]]';
$_lang['commerce.log.shipping_method_added'] = 'Verzendmethode ingesteld op [[+name]]';
$_lang['commerce.log.initiated_transaction'] = 'Nieuwe [[+method_name]] transactie aangemaakt met ID [[+transaction]]';
$_lang['commerce.log.failed_transaction'] = '[[+method_name]] transactie #[[+transaction]] is mislukt met melding [[+message]]';
$_lang['commerce.log.cancelled_transaction'] = '[[+method_name]] transactie #[[+transaction]] is gemarkeerd als geannuleerd';
$_lang['commerce.log.completed_transaction'] = '[[+method_name]] transactie #[[+transaction]] is voltooid';
$_lang['commerce.log.order_processing'] = 'Checkout voltooid, bestelling gemarkeerd voor verwerking';
$_lang['commerce.log.order_completed'] = 'Bestelling gemarkeerd als voltooid';
$_lang['commerce.log.order_cancelled'] = 'Bestelling geannuleerd';
$_lang['commerce.log.status_change'] = 'Bestelling status gewijzigd van [[+old_status_name]] naar [[+new_status_name]]';
$_lang['commerce.log.message_sent'] = '[[+type]] verzonden naar [[+recipient]]';
