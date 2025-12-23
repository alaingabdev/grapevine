<?php

$_lang['commerce.add_to_cart'] = 'Aggiungi al carrello';
$_lang['commerce.cart_header'] = 'Sono presenti [[+items]] articoli nel tuo carrello';
$_lang['commerce.cart_header_single'] = 'Hai un articolo nel carrello';
$_lang['commerce.cart_summary_header'] = 'Sono presenti [[+items]] articoli nel carrello';
$_lang['commerce.cart.product_code'] = 'Codice prodotto';
$_lang['commerce.cart.quantity_suffix'] = 'x';
$_lang['commerce.cart.item.incl_taxes'] = 'tassa [[+tax]] incl.';
$_lang['commerce.cart.item.plus_taxes'] = '+ tassa [[+tax]]';
$_lang['commerce.cart.item.plus_shipping'] = '+ [[+shipping]] di spedizione';
$_lang['commerce.cart.item.discount'] = '[[+discount]] sconto';
$_lang['commerce.checkout'] = 'Check-out';
$_lang['commerce.cart.totals'] = 'Totale del carrello';
$_lang['commerce.cart.no_items_yet'] = 'Non ci sono articoli nel vostro carrello.';
$_lang['commerce.cart.continue_shopping'] = 'Continua gli acquisti';
$_lang['commerce.cart.shipping_information'] = 'Informazioni sulla spedizione';
$_lang['commerce.cart.shipping_to'] = 'Spedizione a';
$_lang['commerce.cart.shipping_with_method'] = 'con';
$_lang['commerce.cart.billing_information'] = 'Informazioni di fatturazione';
$_lang['commerce.cart.billing_to'] = 'Fatturazione';
$_lang['commerce.cart.update'] = 'Aggiorna il carrello';
$_lang['commerce.cart.each'] = 'cadauno'; // Used in cart summary as "5x Product Name, €5 **each**"
$_lang['commerce.cart.remove_product'] = 'Rimuovi dal carrello';
$_lang['commerce.cart.empty_your_cart'] = 'Empty Your Cart';
$_lang['commerce.cart.empty_your_cart_msg'] = 'Cart has been emptied. All products removed.';

$_lang['commerce.checkout_summary_header'] = 'Stai acquistando [[+items]] articolo/i';
$_lang['commerce.checkout_address_header'] = 'Inserisci il tuo indirizzo';
$_lang['commerce.checkout_address_confirm'] = 'Conferma l\'indirizzo';
$_lang['commerce.shipping_address'] = 'Indirizzo di spedizione';
$_lang['commerce.billing_address'] = 'Indirizzo di fatturazione';
$_lang['commerce.same_as_shipping'] = 'Corrisponde all\'indirizzo di spedizione';
$_lang['commerce.specify_billing_address'] = 'Specifica un indirizzo di fatturazione diverso';
$_lang['commerce.remember_address'] = 'Ricorda l\'indirizzo per il futuro';
$_lang['commerce.add_new_address'] = 'Aggiungi un nuovo indirizzo';

$_lang['commerce.checkout_shippingmethod_header'] = 'Scegli il tuo metodo di spedizione';
$_lang['commerce.checkout_shippingmethod_confirm'] = 'Conferma il metodo di spedizione';

$_lang['commerce.checkout_payment_header'] = 'Paga l\'ordine';
$_lang['commerce.checkout_payment_summary'] = 'Il totale del tuo ordine è di <b>[[+ totale]]</b>. Per favore scegli qui sotto il tuo metodo di pagamento preferito.';
$_lang['commerce.checkout_payment_confirm'] = 'Effettua il pagamento';
$_lang['commerce.checkout_payment_nomethodsavailable'] = 'Uh oh, there are currently no payment methods available for your order. Please contact customer support to discuss your options.';
$_lang['commerce.transaction_pending_summary'] = 'Il totale del tuo ordine è di <b>[[+total]]</b>. Al momento c\'è un transazione con [[+method]] per [[+transaction_total]] in attesa di conferma.';
$_lang['commerce.transaction_pending_refresh_info'] = 'Per alcuni metodi di pagamento potrebbe essere necessario del tempo perché il pagamento sia confermato. Se avete scelto un gateway di pagamento di questo tipo e avete inviato il pagamento, potete controllare lo stato del pagamento con il pulsante qui sotto. Non è necessario attendere, quando il vostro ordine verrà confermato ve lo faremo sapere via email.';
$_lang['commerce.transaction_pending_refresh'] = 'Controlla lo stato';
$_lang['commerce.transaction_pending_cancel_info'] = 'Se hai scelto di annullare un pagamento off-site, fai clic sul pulsante qui sotto per tornare all\'elenco dei metodi di pagamento disponibili.';
$_lang['commerce.transaction_pending_cancel'] = 'Annulla la transazione';
$_lang['commerce.transaction_pending_to_gateway'] = 'Continua il pagamento su [[+method]] &raquo;';
$_lang['commerce.order_confirmed'] = 'Ordine confermato!';
$_lang['commerce.order_complete'] = 'Grazie per il tuo ordine! Il tuo numero d\'ordine è [[+id]], e riceverai un\'e-mail di conferma a breve.';
$_lang['commerce.free_order_no_payment_needed'] = 'Il tuo ordine è gratuito, nessun pagamento è richiesto in questo momento.';
$_lang['commerce.gateway.cc_form_loading'] = 'Caricamento del modulo di pagamento sicuro, ci vuole solo un momento...';

$_lang['commerce.account.welcome_back'] = 'Bentornato/a';
$_lang['commerce.account.welcome_back.login'] = 'Fa login per ordinare più velocemente e tenere traccia dei tuoi acquisti.';
$_lang['commerce.account.welcome_back.submit'] = 'Login e check-out';
$_lang['commerce.account.new'] = 'Prima volta su [[+name]]?';
$_lang['commerce.account.new.choose'] = 'Benvenuto/a! Puoi scegliere di concludere l\'ordine come ospite, oppure puoi creare un account per tenere traccia dei tuoi acquisti.';
$_lang['commerce.account.new.account_required'] = 'Per permetterci di processare il tuo acquisto, per favore crea prima un account. L\'account ti permetterà di tenere traccia dei tuoi acquisti e di ordinare più velocemente.';
$_lang['commerce.account.new.as_guest'] = 'Checkout come ospite';
$_lang['commerce.account.new.create_account'] = 'Crea un account';
$_lang['commerce.account.remember_me'] = 'Rimani loggato';

$_lang['commerce.shipping.multiple_shipments'] = 'Il tuo ordine contiene tipologie di prodotti diverse che richiedono un diverso tipo di spedizione. Per favore seleziona un metodo di spedizione per ognuna delle tipologie di prodotto elencate di seguito.';
$_lang['commerce.shipping.multiple_shipments.products'] = 'I seguenti prodotti utilizzeranno questo metodo di spedizione:';

$_lang['commerce.gateway.mollie.issuer'] = 'Banca';
$_lang['commerce.gateway.mollie.expired'] = 'The payment attempt expired.';
$_lang['commerce.gateway.mollie.number'] = 'Card Number';
$_lang['commerce.gateway.mollie.cvc'] = 'Security Code';
$_lang['commerce.gateway.mollie.expiry_date'] = 'Expiry Date';
$_lang['commerce.gateway.mollie.card_holder'] = 'Card Holder';
$_lang['commerce.gateway.stripe.number'] = 'Numero di carta';
$_lang['commerce.gateway.stripe.cvc'] = 'Codice di sicurezza';
$_lang['commerce.gateway.stripe.expiration'] = 'Scadenza (MM/AAAA)';
$_lang['commerce.gateway.stripe.cardholder'] = 'Card Holder';
$_lang['commerce.gateway.stripe.err_cardholder'] = 'Please enter the name of the card holder.';

$_lang['checkout.step_cart'] = 'Carrello';
$_lang['checkout.step_account'] = 'Account';
$_lang['checkout.step_address'] = 'Indirizzo';
$_lang['checkout.step_shipping'] = 'Spedizione';
$_lang['checkout.step_payment'] = 'Pagamento';
$_lang['checkout.step_onepage'] = 'Check-out';
$_lang['checkout.step_thank-you'] = 'Confermato';
$_lang['commerce.shop_in_testmode'] = '<b>Nota:</b> Commerce è attualmente in modalità test. ';

$_lang['commerce.item_removed'] = 'Il prodotto è stato rimosso dal carrello.';
$_lang['commerce.cart_updated'] = 'Il carrello è stato aggiornato.';
$_lang['commerce.back_to_orders'] = 'Torna agli ordini';
$_lang['commerce.no_orders_yet'] = 'Non hai ancora effettuato alcun ordine.';
