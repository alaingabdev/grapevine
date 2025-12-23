<?php
// High level concepts/names
$_lang['commerce'] = 'Commerce';
$_lang['commerce.menu_desc'] = 'Gestisci il tuo webshop, powered by Commerce.';

// Modes
$_lang['commerce.mode'] = 'Modalità';
$_lang['commerce.mode.live'] = 'Modalità Live';
$_lang['commerce.mode.test'] = 'Modalità test';
$_lang['commerce.mode.disabled'] = 'Modalità disabilitato';
$_lang['commerce.mode.disabled.message'] = 'Siamo spiacenti, questa funzionalità è attualmente disattivata. Si prega di riprovare più tardi.';
$_lang['commerce.test'] = 'Test';
$_lang['commerce.test_mode'] = 'Modalità test';
$_lang['commerce.live'] = 'Live';
$_lang['commerce.ready_to_launch'] = 'Sei pronto per andare live!';
$_lang['commerce.not_ready_to_launch'] = 'Ci sono alcune cose da correggere prima di impostare il tuo negozio alla modalità live.';
$_lang['commerce.set_mode'] = 'Impostato in modalità di prova';
$_lang['commerce.set_to_test'] = 'Impostato in modalità di prova';
$_lang['commerce.set_to_test.success'] = 'Fatto! Commerce è ora impostato su modalità di test. In modalità di test, non è possibile vedere o esportare i dati nella dashboard.';
$_lang['commerce.set_to_live'] = 'Impostato in modalità Live';
$_lang['commerce.set_to_live.success'] = 'Fatto! Commerce è ora impostata in modalità "live". Si noti che i dati della modalità test non sono più visibili nella dashboard o in Esporta. Tornare alla modalità di test, se è necessario accedere a quei dati.';
$_lang['commerce.set_to_disabled'] = 'Disabilita il webshop';
$_lang['commerce.set_to_disabled.success'] = 'Fatto! Commerce è ora disattivato. Questo significa il carrello, checkout e altri aspetti orientati al cliente del negozio non sono disponibili finché non si cambia e si torna in modalità test o "live".';

// Generic fields
$_lang['commerce.general'] = 'Generale'; // used for tabs, overview/generic-style first tab usually
$_lang['commerce.properties'] = 'Proprietà';
$_lang['commerce.customer'] = 'Cliente';
$_lang['commerce.status'] = 'Stato';
$_lang['commerce.sku'] = 'SKU';
$_lang['commerce.name'] = 'Nome';
$_lang['commerce.description'] = 'Descrizione';
$_lang['commerce.price'] = 'Prezzo';
$_lang['commerce.price_cents'] = 'Prezzo (in centesimi)';
$_lang['commerce.price_percentage'] = 'Prezzo in percentuale';
$_lang['commerce.price_type.simple'] = 'Prezzo';
$_lang['commerce.price_type.sale'] = 'Prezzo di vendita';
$_lang['commerce.price_type.percentage_sale'] = 'Percentage Sale Price';
$_lang['commerce.price_type.quantity'] = 'Prezzi all\'ingrosso';
$_lang['commerce.price_type.user'] = 'User Price';
$_lang['commerce.price_type.usergroup'] = 'Usergroup Price';
$_lang['commerce.price_type_field.amount'] = 'Prezzo';
$_lang['commerce.price_type_field.discount'] = 'Percentuale di sconto';
$_lang['commerce.price_type_field.from'] = 'Data di inizio';
$_lang['commerce.price_type_field.until'] = 'Data di fine';
$_lang['commerce.price_type_field.min'] = 'Minimo';
$_lang['commerce.price_type_field.max'] = 'Massimo';
$_lang['commerce.price_type_field.user'] = 'Nome utente';
$_lang['commerce.price_type_field.usergroup'] = 'Usergroup';
$_lang['commerce.free'] = 'Free';
$_lang['commerce.image'] = 'Immagine';
$_lang['commerce.image.description'] = 'L\'immagine principale del prodotto, che viene visualizzata durante il checkout. Altre immagini e media possono essere aggiunti al catalogo.';
$_lang['commerce.image.select'] = 'Seleziona'; // This opens the MODX browser
$_lang['commerce.image.url'] = 'Inserisci l\'URL'; // This prompts the user to enter an image url
$_lang['commerce.image.url.prompt'] = 'Inserisci (o incolla) l\'URL dell\'immagine che desideri utilizzare. Può essere un\'immagine locale o remota.'; // This prompts the user to enter an image url
$_lang['commerce.stock'] = 'In magazzino';
$_lang['commerce.stock_infinite'] = 'Infinite Stock?';
$_lang['commerce.stock_infinite.desc'] = 'When enabled, this product is always available and stock management is skipped.';
$_lang['commerce.in_stock'] = '[[+num]] in magazzino';
$_lang['commerce.out_of_stock'] = 'esaurito';
$_lang['commerce.link'] = 'Link'; // as in URL
$_lang['commerce.comment'] = 'Commento';
$_lang['commerce.barcode'] = 'Codice a barre';
$_lang['commerce.total_sold'] = 'Totale venduto';
$_lang['commerce.quantity'] = 'Quantità';
$_lang['commerce.subtotal'] = 'Totale parziale';
$_lang['commerce.total_and_due'] = 'Totale';
$_lang['commerce.total_tax'] = 'Totale imposte';
$_lang['commerce.total_shipping'] = 'Totale spese di spedizione';
$_lang['commerce.total'] = 'Totale';
$_lang['commerce.taxes'] = 'Tasse';
$_lang['commerce.tax_included'] = 'Tassa (inclusa)';
$_lang['commerce.tax_detail_incl'] = '[[+percentage_formatted]] of [[+total_taxed_amount_formatted]]';
$_lang['commerce.tax_detail_excl'] = '[[+percentage_formatted]] over [[+total_taxed_amount_formatted]]';
$_lang['commerce.billing'] = 'Fatturazione';
$_lang['commerce.shipping'] = 'Spedizione';
$_lang['commerce.shipping_method'] = 'Metodo di spedizione';
$_lang['commerce.allowed_shipping_methods'] = 'Metodi di spedizione permessi';
$_lang['commerce.allowed_shipping_methods_desc'] = 'Restrict using this payment method to specific shipping methods by selecting them in this list. The payment method will not be available for other shipping methods once at least one option is selected. Leave empty to always allow this payment method.';
$_lang['commerce.total_before_tax'] = 'Totale tasse escluse';
$_lang['commerce.before_tax'] = 'Before Tax';
$_lang['commerce.total_ex_tax'] = 'Totale tasse escluse';
$_lang['commerce.ex_tax'] = 'Excluding Tax';
$_lang['commerce.total_due'] = 'Totale';
$_lang['commerce.total_quantity'] = 'Quantità totale';
$_lang['commerce.search_by_id'] = 'Cerca per ID';
$_lang['commerce.search_by_sku'] = 'Cerca per SKU o Barcode';
$_lang['commerce.search_by_name'] = 'Ricerca per nome';
$_lang['commerce.search_by_address'] = 'Ricerca per cliente/Indirizzo';
$_lang['commerce.search_by_delivery_type'] = 'Filter on Delivery Type';
$_lang['commerce.parent'] = 'Genitore';
$_lang['commerce.active'] = 'Attivo';
$_lang['commerce.active_currency'] = 'Enabled for product pricing';
$_lang['commerce.active_currency.description'] = 'When enabled, you can set pricing in this currency when editing products. ';
$_lang['commerce.inactive'] = 'Disattivato';
$_lang['commerce.used_for'] = 'Used for';
$_lang['commerce.orders_between'] = 'Ordini permessi';
$_lang['commerce.and_up'] = 'e fino';
$_lang['commerce.up_to'] = 'up to'; // e.g. "_up to_ 5 items in order", maximum
$_lang['commerce.on_specific_products'] = 'su prodotti specifici'; // used on discounts/coupons that only apply to specific products
$_lang['commerce.in_contexts'] = 'in context'; // followed by comma separated name of contexts
$_lang['commerce.minimum_order_total'] = 'Minimo ordine totale';
$_lang['commerce.maximum_order_total'] = 'Max. Order Total';
$_lang['commerce.minimum_order_items'] = 'Min. Order Item Quantity';
$_lang['commerce.maximum_order_items'] = 'Max. Order Item Quantity';
$_lang['commerce.enabled_in'] = 'Abilitato in';
$_lang['commerce.enabled_in_live'] = 'Abilitato in modalità Live';
$_lang['commerce.enabled_in_test'] = 'Abilitato in modalità Test';
$_lang['commerce.allowed_contexts'] = 'Allowed in contexts';
$_lang['commerce.allowed_contexts.desc'] = 'Leave empty to allow in all contexts. When restricting to the "mgr" context, it is only available to be used from the dashboard.';
$_lang['commerce.sortorder'] = 'Ordine';
$_lang['commerce.discount'] = 'Sconto';
$_lang['commerce.discounts'] = 'Sconti';
$_lang['commerce.method'] = 'Metodo';
$_lang['commerce.method_not_available'] = 'Metodo non disponibile';
$_lang['commerce.reference'] = 'Reference';
$_lang['commerce.reference_incr'] = 'Reference increment';
$_lang['commerce.order_is_draft'] = 'Concept'; // Shown when looking at the order grid for drafts that don't have a reference (order number) yet
$_lang['commerce.amount'] = 'Importo';
$_lang['commerce.fee'] = 'Tassa';
$_lang['commerce.item'] = 'Elementi nell\'ordine';
$_lang['commerce.items'] = 'Elementi nell\'ordine';
$_lang['commerce.items_in_order'] = 'items in order';
$_lang['commerce.id'] = 'ID';
$_lang['commerce.order_id'] = 'ID ordine';
$_lang['commerce.customer_summary'] = 'Cliente';
$_lang['commerce.date'] = 'Data';
$_lang['commerce.created_on'] = 'Creato il';
$_lang['commerce.received_on'] = 'Ricevuto il';
$_lang['commerce.last_updated_on'] = 'Ultimo aggiornamento il';
$_lang['commerce.created_by'] = 'Creato da';
$_lang['commerce.last_updated_by'] = 'Ultimo aggiornamento effettuato da';
$_lang['commerce.completed_on'] = 'Completato il';
$_lang['commerce.availability'] = 'Disponibilità';
$_lang['commerce.user'] = 'Utente';
$_lang['commerce.class_key'] = 'Tipo';
$_lang['commerce.class_key.description'] = 'The type determines behaviour for the object. Different types may have different configuration, which will appear when you\'ve saved the object and the form reloaded.';
$_lang['commerce.object_saved'] = 'Salvato!';
$_lang['commerce.object_deleted'] = 'Il record è stato eliminato!';
$_lang['commerce.object_error_saving'] = 'Impossibile salvare l\'oggetto. Ulteriori informazioni possono essere trovate nell\'error log di MODX.';
$_lang['commerce.object_error_deleting'] = 'Impossibile eliminare il record. Ulteriori informazioni possono essere trovate nell\'error log di MODX.';
$_lang['commerce.module_error'] = 'Module Error';
$_lang['commerce.module_error.desc'] = '<p><b><i class="red icon icon-warning" aria-label="Warning"></i> Important: The last time this module was initialised, it caused an error.</b> This may indicate the module is not compatible with the current version of Commerce, or that it is not properly registered. It may also be a bug.  The module may not be compatible with the installed version of Commerce, or contains a bug. Because of the error, the module may not be working as expected.</p>
<pre><code>[[+error]]</code></pre>
<br>
<p>More information, including a trace, is available in the error log.</p>';
$_lang['commerce.close'] = 'Chiudi'; // used for buttons to close modal windows
$_lang['commerce.save'] = 'Salva'; // used for buttons to submit forms or modal windows
$_lang['commerce.delete'] = 'Elimina'; // used for the submit button on delete forms
$_lang['commerce.delete_hard_message'] = 'Questo eliminerà definitivamente il record dal database. Non potrà essere ripristinato.';
$_lang['commerce.delete_soft_message'] = 'Questo archivierà il record. Ciò significa che sarà ancora disponibile per report e cronologie, ma non sarà più visibile nella dashboard. Non potrà essere ripristinato dalla dashboard.';
$_lang['commerce.none_yet'] = 'Nessuno ancora.'; // Shown when there are no results. For example in the statuses grid if there are no status changes assigned to a status yet.
$_lang['commerce.removed'] = 'Rimosso';
$_lang['commerce.removed_on'] = 'Rimosso il';
$_lang['commerce.removed_by'] = 'Rimosso da';
$_lang['commerce.item_not_found'] = 'L\'elemento richiesto non può essere trovato.';
$_lang['commerce.email_note'] = 'Nota nell\'e-mail';
$_lang['commerce.shown_to_customer'] = 'Questo è mostrato al cliente durante il checkout.';
$_lang['commerce.sent_in_email'] = 'This is included in the email sent to the customer after completing their order, and can include method-specific instructions or thank you messages. It is processed as a Twig template with access to all order information.';
$_lang['commerce.percentage_description'] = 'Percentuale con fino a 4 decimali (ad es. 2.5 per un 2,5% a pagamento)';
$_lang['commerce.paid'] = 'Pagato';
$_lang['commerce.unpaid'] = 'Non pagato';
$_lang['commerce.pending'] = 'In sospeso';
$_lang['commerce.pending_refund'] = 'Rimborso in sospeso';
$_lang['commerce.is_expected_address'] = 'This is an unconfirmed address, based on geolocation or previous orders. It may be incorrect.';
$_lang['commerce.no_address_yet'] = 'Al momento non è disponibile nessuna informazione sul cliente.';
$_lang['commerce.order_details'] = 'Dettagli dell\'ordine';
$_lang['commerce.context'] = 'Contesto';
$_lang['commerce.view_calculation'] = 'Visualizza il calcolo';
$_lang['commerce.shipment_empty'] = 'Non ci sono prodotti in questa spedizione.';
$_lang['commerce.translation_placeholder'] = 'Enter your ([[+lang]]) translation here...';

// Generic grid
$_lang['commerce.grid.no_results'] = 'Nessun risultato trovato.';
$_lang['commerce.grid.no_results.orders'] = 'Nessun ordine è stato trovato. Prova a cercare per termini diversi o filtrare per un diverso stato.';
$_lang['commerce.limit'] = 'Limite';
$_lang['commerce.actions'] = 'Azioni'; // Shown as a menu button on grids
$_lang['commerce.page'] = 'Pagina';
$_lang['commerce.apply_filter'] = 'Applica filtro';
$_lang['commerce.sort_by'] = 'Fare clic per ordinare per [[+name]]';
$_lang['commerce.sort_asc'] = 'Ordinamento in ordine crescente';
$_lang['commerce.sort_desc'] = 'Ordinamento in ordine decrescente';

// Order-related actions / menus
$_lang['commerce.orders'] = 'Ordini';
$_lang['commerce.order_header'] = 'Ordine #[[+ id]]';
$_lang['commerce.order_header_ref'] = 'Ordine [[+reference]]';
$_lang['commerce.order.view_details'] = 'Vedi i dettagli';
$_lang['commerce.order.quick_view_details'] = 'Visualizzazione rapida dei dettagli';
$_lang['commerce.order.item_count'] = '[[+quantity]]&nbsp;articolo/i';
$_lang['commerce.order.plus_x_items'] = 'Più altri [[+quantity]] articoli'; // Used in the dashboard when not all items are shown in the summary
$_lang['commerce.order.overview'] = 'Panoramica';
$_lang['commerce.order.messages'] = 'Messaggi';
$_lang['commerce.order.messages_title'] = 'Messaggi per l\'ordine #[[+id]]';
$_lang['commerce.order.send_message'] = 'Invia messaggio';
$_lang['commerce.order.edit_message'] = 'Modifica messaggio';
$_lang['commerce.order_summary'] = 'Riepilogo ordine';
$_lang['commerce.order'] = 'Ordini';
$_lang['commerce.order.create'] = 'Create Order';
$_lang['commerce.order.create.status.description'] = 'Select a status for the order. Orders can only be created with a status in the Draft state.';
$_lang['commerce.order.create.currency.description'] = 'Select a currency for the order. If the preferred currency isn\'t listed, ensure it\'s "Enabled for product pricing" in the configuration tab.';
$_lang['commerce.order.create.user.description'] = 'Select a user to be the customer for the order.';

$_lang['commerce.order_date'] = 'Data dell\'ordine';
$_lang['commerce.order_title'] = 'Ordine #[[+ id]]';
$_lang['commerce.status_updated_on'] = 'Stato aggiornato il';
$_lang['commerce.status_updated_by'] = 'Stato aggiornato da';
$_lang['commerce.menu.orders_draft'] = 'Bozza';
$_lang['commerce.menu.orders_processing'] = 'In elaborazione';
$_lang['commerce.menu.orders_completed'] = 'Completato';
$_lang['commerce.menu.orders_cancelled'] = 'Annullato';
$_lang['commerce.menu.orders_unknown'] = 'Sconosciuto';

// Order logs
$_lang['commerce.order.log'] = 'Log';
$_lang['commerce.order.log_title'] = 'Log per l\'ordine #[[+id]]';
$_lang['commerce.log.public'] = 'Pubblico?';
$_lang['commerce.log.message'] = 'Messaggio di log';
$_lang['commerce.log.action_by'] = 'Action by';

// Order messages
$_lang['commerce.recipient'] = 'Destinatario';
$_lang['commerce.recipient.description'] = 'Who to send the email to. Multiple recipients are supported by separating the email addresses with a comma. When you leave this empty, it will use the email provided on the customer billing address.';
$_lang['commerce.bcc'] = 'BCC';
$_lang['commerce.bcc.description'] = 'Additional email addresses to receive a blank copy of the email. Multiple recipients are supported by separating the email addresses with a comma.';
$_lang['commerce.from'] = 'Da';
$_lang['commerce.sent'] = 'Inviato';
$_lang['commerce.message_key'] = 'Message Key';
$_lang['commerce.message_key.description'] = 'Optional: Set a unique key here for this type of message. This allows modules that modify emails to recognise which is being sent.';
$_lang['commerce.attach_invoice'] = 'Allega fattura';
$_lang['commerce.attach_invoice.description'] = 'When enabled, PDF invoice generation is set up properly, and an invoice has been created *before* this message is sent, the invoice will be attached.';
$_lang['commerce.send_async'] = 'Send Asynchronously';
$_lang['commerce.send_async.description'] = 'When enabled, the email will be sent through the Commerce Scheduler in a separate background process. This is recommended for emails triggered by the checkout to avoid a performance penalty. Because the scheduler (cron job) only triggers once a minute, it will take up to a minute longer for emails to arrive when sent. When disabled, or if the scheduler is not configured properly, emails will still be sent synchronously.';
$_lang['commerce.message_was_sent'] = 'Messaggio inviato!';
$_lang['commerce.message_error_sending'] = 'Si è verificato errore durante l\'invio del messaggio. Si prega di controllare il log degli errori per i dettagli.';
$_lang['commerce.message_not_found'] = 'Il messaggio non è stato trovato o è stato già inviato.';
$_lang['commerce.content'] = 'Contenuto';
$_lang['commerce.content_description'] = 'The Twig template to use for generating the content. Please refer to the documentation for detailed information on the available data and structures. To include templates from a file, use the extends tag like this: {% extends "path/to/template.twig" %} ';
$_lang['commerce.create_message'] = 'Crea un messaggio';
$_lang['commerce.view_message_content'] = 'Visualizza messaggio';
$_lang['commerce.message_not_sent'] = '<em>Non inviato.</em>';
$_lang['commerce.message.send_now'] = 'Invia il messaggio subito';
$_lang['commerce.message.send_now.description'] = 'Uncheck to store the message as a draft, so it can be manually sent at a later time.';
$_lang['commerce.email.subject'] = 'Oggetto';
$_lang['commerce.email.settings'] = 'Impostazioni email';
$_lang['commerce.email.settings_description'] = 'Quando viene eseguita l\'azione di modifica dello stato, un nuovo messaggio email viene pianificato e inviato tramite i messaggi di ordine <a href="https://docs.modmore.com/en/Commerce/v1/Statuses/Email_Action.html" target="_blank">Leggi tutto</a>';
$_lang['commerce.comOrderEmailMessage'] = 'Messaggio di posta elettronica';
$_lang['commerce.send_comOrderEmailMessage'] = 'Crea messaggio di posta elettronica';
$_lang['commerce.comOrderInternalMessage'] = 'Nota interna';
$_lang['commerce.send_comOrderInternalMessage'] = 'Crea nota interna';
$_lang['commerce.email.order_rcvd.header'] = 'Grazie per il vostro ordine!';
$_lang['commerce.email.order_rcvd.subject'] = 'Grazie per il tuo ordine presso [[+name]] (Order #[[+id]])';
$_lang['commerce.email.order_rcvd.preheader'] = 'Abbiamo ricevuto il vostro ordine [[+name]] con riferimento #[[+id]].';
$_lang['commerce.email.order_rcvd.hello'] = 'Ciao [[+name]],';
$_lang['commerce.email.order_rcvd.received'] = 'Abbiamo ricevuto il vostro ordine [[+name]] con riferimento <b>n. [[+id]]</b>. Di seguito è incluso un riepilogo del vostro ordine.';
$_lang['commerce.email.order_rcvd.footnote'] = 'Riceverai un\'e-mail quando l\'ordine sarà spedito.';

$_lang['commerce.email.order_rcvdmerch.header'] = 'Nuovo ordine [[+id]] di [[+name]]';
$_lang['commerce.email.order_rcvdmerch.subject'] = 'Nuovo ordine [[+id]] di [[+name]] su [[+site_name]]';
$_lang['commerce.email.order_rcvdmerch.preheader'] = 'Nuovo ordine ricevuto da [[+name]] presso [[+site_name]].';
$_lang['commerce.email.order_rcvdmerch.received'] = '[[+name]] ha effettuato un nuovo ordine su [[+site_name]] per un totale di [[+total]]. I dettagli dell\'ordine sono inclusi di seguito.';
$_lang['commerce.email.order_rcvdmerch.view_order_in_manager'] = 'Visualizza e gestisci questo ordine nella tua dashboard.';

$_lang['commerce.email.order_created.header'] = 'A new order has been created for you.';
$_lang['commerce.email.order_created.subject'] = 'New Order Created - Confirmation and Payment Requested';
$_lang['commerce.email.order_created.preheader'] = 'New Order Created - Payment Requested';
$_lang['commerce.email.order_created.hello'] = 'Hi [[+name]],';
$_lang['commerce.email.order_created.request_payment'] = 'The order details are included below. After confirming that everything is correct, you can <a href="[[+payment_url]]" target="_blank" rel="noopener">pay for the order</a>.';

$_lang['commerce.email.shipping.subject'] = 'Il tuo ordine su [[+name]] è in arrivo! ([[+id]])';
$_lang['commerce.email.shipping.preheader'] = 'Il tuo ordine su [[+name]] è stato preparato ed è pronto per la spedizione.';
$_lang['commerce.email.shipping.header'] = 'Il tuo ordine è in arrivo!';
$_lang['commerce.email.shipping.hello'] = 'Ciao [[+name]],';
$_lang['commerce.email.shipping.onitsway'] = 'Il tuo ordine <b>#[[+id]]</b> sta arrivando! L\'abbiamo impacchettato e lo consegneremo al corriere a breve.';
$_lang['commerce.email.shipping.tracking_reference'] = 'Tracking reference: [[+reference]]';
$_lang['commerce.email.shipping.tracking_link'] = 'Traccia il tuo ordine';
$_lang['commerce.email.shipping.footnote'] = 'Se non sei contento del tuo acquisto, ti preghiamo di contattare il nostro supporto clienti così possiamo cercare di sistemare le al meglio le cose.';

$_lang['commerce.send_comOrderTemplatedEmailMessage'] = 'Create Formatted E-mail Message';
$_lang['commerce.comOrderTemplatedEmailMessage'] = 'Formatted E-mail Message';
$_lang['commerce.templatedmessage.content_description'] = 'The content for the email. This will automatically be wrapped inside your email template. Linebreaks and links are automatically converted.';
$_lang['commerce.templatedmessage.markdown'] = 'Using Markdown';
$_lang['commerce.templatedmessage.markdown_tips'] = '<p>For advanced formatting, you may use Markdown syntax in the message content. Markdown lets you use special characters to apply formatting.</p>
<ul class="c ui list">
    <li>For <em>italic text</em>, wrap the text with underscores: <code>_my text_</code></li>
    <li>For <b>bold text</b>, wrap the text with asterix: <code>*bold text*</code></li>
    <li>For <a href="#">links</a>, you can either include the link which is automatically made clickable, or you can use the advanced syntax to set the link text: <code style="white-space: nowrap">[link text](https://page.to/link/to)</code></li>
</ul>
<p><a href="https://www.markdownguide.org/basic-syntax/" target="_blank" rel="noopener">Learn more about Markdown syntax</a></p>';

// Products
$_lang['commerce.product'] = 'Prodotto';
$_lang['commerce.product_title'] = 'Prodotto [[+sku]]';
$_lang['commerce.product.order_items'] = 'Ordini che contengono questo prodotto';
$_lang['commerce.product.overview'] = 'Panoramica';
$_lang['commerce.products'] = 'Prodotti';
$_lang['commerce.all_products'] = 'Tutti i prodotti';
$_lang['commerce.bundle_products'] = 'Bundle';
$_lang['commerce.product_summary'] = 'Riepilogo del prodotto';
$_lang['commerce.target'] = 'Target';
$_lang['commerce.orderitem.add'] = 'Aggiungi elementi all\'ordine';
$_lang['commerce.orderitem.edit'] = 'Modifica l\'elemento dell\'ordine';
$_lang['commerce.orderitem.delete'] = 'Rimuovere l\'elemento dell\'ordine';
$_lang['commerce.orderitem.unlink_warning'] = 'Unlinking Product';
$_lang['commerce.orderitem.unlink_warning_desc'] = 'This order item is currently linked to a product. Editing this form directly will unlink it.';
$_lang['commerce.product.add'] = 'Aggiungi prodotto';
$_lang['commerce.product.edit'] = 'Modifica prodotto';
$_lang['commerce.product.update'] = 'Update Product';
$_lang['commerce.product.duplicate'] = 'Duplica il prodotto';
$_lang['commerce.product.duplicate_failed'] = 'Si è verificato un errore durante la duplicazione del prodotto originale.';
$_lang['commerce.product.view_details'] = 'Vedi i dettagli del prodotto';
$_lang['commerce.product.view'] = 'Visualizza prodotto';
$_lang['commerce.product.select'] = 'Seleziona prodotto';
$_lang['commerce.product.edit_in_catalog'] = 'Modifica nel catalogo';
$_lang['commerce.product.sold_count'] = '[[+quantity]]&nbsp;articolo/i';
$_lang['commerce.product.delete'] = 'Elimina prodotto';
$_lang['commerce.product.delete_named'] = 'Elimina prodotto "[[+name]]" ([[+sku]], #[[+id]])';
$_lang['commerce.product.not_found'] = 'Il prodotto richiesto non è stato trovato.';
$_lang['commerce.resourceproduct.target'] = 'ID della risorsa';
$_lang['commerce.resourceproduct.target_desc'] = 'The ID of the Resource object that this product retrieves its information from. The product SKU, Name, Description and Price are automatically retrieved when the product is added to the cart, or the product record is saved.';
$_lang['commerce.comProduct'] = 'Prodotto';
$_lang['commerce.add_comProduct'] = 'Aggiungi prodotto';
$_lang['commerce.comResourceProduct'] = 'Risorsa prodotto';
$_lang['commerce.add_comResourceProduct'] = 'Aggiungi una risorsa prodotto';
$_lang['commerce.comProductBundle'] = 'Bundle di prodotto';
$_lang['commerce.add_comProductBundle'] = 'Aggiungi un bundle di prodotto';
$_lang['commerce.comProductMatrixProduct'] = 'Prodotto in una matrice di prodotto';

// Dashboard
$_lang['commerce.dashboard'] = 'Cruscotto';
$_lang['commerce.last_5_orders'] = 'Ultimi 5 ordini';
$_lang['commerce.top_5_products'] = 'I 5 prodotti top';

// Payment methods
$_lang['commerce.payment_method'] = 'Metodo di pagamento';
$_lang['commerce.add_payment_method'] = 'Aggiungi un metodo di pagamento';
$_lang['commerce.new_payment_method'] = 'Nuovo metodo di pagamento';
$_lang['commerce.edit_payment_method'] = 'Modifica metodo di pagamento';
$_lang['commerce.delete_payment_method'] = 'Elimina il metodo di pagamento';
$_lang['commerce.delete_payment_method_named'] = 'Elimina il metodo di pagamento "[[+name]]" (#[[+id]])';
$_lang['commerce.comPaymentMethod'] = 'Metodo di pagamento standard';
$_lang['commerce.gateway'] = 'Gateway';
$_lang['commerce.paid_with'] = 'Paid with';
$_lang['commerce.class'] = 'Classe';

// Statuses
$_lang['commerce.color'] = 'Colore';
$_lang['commerce.add_status'] = 'Aggiungi uno stato';
$_lang['commerce.edit_status'] = 'Modificare lo stato';
$_lang['commerce.new_status'] = 'Nuovo Stato';
$_lang['commerce.delete_status'] = 'Elimina lo stato';
$_lang['commerce.delete_status_named'] = 'Elimina lo stato "[[+name]]" (#[[+id]])';
$_lang['commerce.state'] = 'Stato dell\'ordine';
$_lang['commerce.state_new'] = 'Bozza';
$_lang['commerce.state_draft'] = 'Bozza';
$_lang['commerce.state_processing'] = 'Elaborazione';
$_lang['commerce.state_completed'] = 'Completato';
$_lang['commerce.state_cancelled'] = 'Annullato';
$_lang['commerce.state_refunded'] = 'Rimborsato';
$_lang['commerce.status_label'] = 'Etichetta di stato';
$_lang['commerce.status_set_default_draft'] = 'Imposta come nuovo stato dell\'ordine';
$_lang['commerce.status_set_default_draft.wrong_state'] = 'The provided status is not set to the draft state.';
$_lang['commerce.status_set_default_draft.updated'] = 'Status <b>[[+status]]</b> is now set as the default draft status. New orders created during the checkout will now hold this status until payment is received.';
$_lang['commerce.status_is_default_draft'] = 'Used for new customer orders';
$_lang['commerce.status_change_is_paid_default'] = 'Processed when a customer completes an order';
$_lang['commerce.set_paid_change'] = 'Use when a customer completes an order';
$_lang['commerce.set_paid_change.wrong_source'] = 'Could not set the default status change for paid orders, because the provided status change does not originate from the new order status.';
$_lang['commerce.set_paid_change.updated'] = 'Updated the default paid status change to <b>[[+change]]</b>. When new orders are paid, this status change will be executed.';
// Status
$_lang['commerce.status_not_found'] = 'Stato non trovato.';
$_lang['commerce.status.name_description'] = 'Il nome mostrato nella dashboard del merchant e al cliente.';
$_lang['commerce.status.color_description'] = 'The color this status will show up as in the merchant dashboard. Specify a hexadecimal color code, such as #DDD or #ff9900.';
$_lang['commerce.status.color_error'] = 'Il colore deve essere espresso in formato esadecimale.';
$_lang['commerce.status.state_description'] = 'The state determines the type of order, which affects the possible changes and actions that can be performed on it. For most statuses, this will need to be Processing or Completed.';
// Status Change
$_lang['commerce.statuschange'] = 'Cambiamento di stato';
$_lang['commerce.statuschanges'] = 'Cambiamenti di stato';
$_lang['commerce.change_not_found'] = 'Cambiamento di stato non trovato.';
$_lang['commerce.change_status'] = 'Modifica dello stato: ';
$_lang['commerce.status_changed'] = 'Lo stato dell\'ordine è stato aggiornato da [[+from]] a [[+to]].';
$_lang['commerce.status_not_changed_error'] = 'Qualcosa è andato storto cambiando lo stato dell\'ordine.';
$_lang['commerce.statuschange.notavailable'] = 'Il cambio di stato richiesto non è stato trovato o non è disponibile per questo ordine. Forse lo stato dell\'ordine era già stato aggiornato.';
$_lang['commerce.status.add_change'] = 'Aggiungi cambio di stato';
$_lang['commerce.statuschange.manage'] = 'Manage Status Change and Actions';
$_lang['commerce.statuschange.edit'] = 'Modifica cambio di stato';
$_lang['commerce.statuschange.delete'] = 'Elimina cambo di stato';
$_lang['commerce.delete_statuschange_named'] = 'Elimina cambio di stato "[[+name]]" (#[[+id]])';
$_lang['commerce.status.add_change_title'] = 'Aggiungi cambio di stato da [[+source]]';
$_lang['commerce.statuschange.name_description'] = 'The name is shown in the merchant dashboard when viewing an order that is in the source status.';
$_lang['commerce.statuschange.target'] = 'Target Status';
$_lang['commerce.statuschange.target_description'] = 'When the status change and its actions have been executed, this is the status the order will be placed in.';
$_lang['commerce.statuschange.source'] = 'Source Status';
$_lang['commerce.statuschange.source_description'] = 'The initial status that you can fire this status change from.';
$_lang['commerce.statuschangeaction'] = 'Azione al cambiamento di stato';
$_lang['commerce.statuschangeactions'] = 'Azioni al cambiamento di stato';
$_lang['commerce.statuschangeaction.add'] = 'Add Status Change Action';
$_lang['commerce.statuschangeaction.edit'] = 'Edit Status Change Action';
$_lang['commerce.statuschangeaction.delete'] = 'Delete Status Change Action';
$_lang['commerce.delete_statuschangeaction_named'] = 'Delete Status Change Action "[[+name]]" (#[[+id]])';
$_lang['commerce.comStatusChangeActionEmail'] = 'Invia un\'Email';
$_lang['commerce.add_comStatusChangeActionEmail'] = 'Invia un\'Email';
$_lang['commerce.comStatusChangeActionEvent'] = 'Trigger Event';
$_lang['commerce.event_name'] = 'Nome evento';
$_lang['commerce.event_name.description'] = 'The string representation (constants not supported) for the event to fire. This should be sufficiently unique and should NOT be a core event to ensure modules work as expected.';
$_lang['commerce.add_comStatusChangeActionEvent'] = 'Add Event Trigger Action';
$_lang['commerce.comStatusChangeActionInvoice'] = 'Crea fattura in PDF';
$_lang['commerce.add_comStatusChangeActionInvoice'] = 'Crea fattura in PDF';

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
$_lang['commerce.tax'] = 'Tassa';
$_lang['commerce.vat'] = 'IVA';
$_lang['commerce.tax_collected'] = 'Tax Collected';
$_lang['commerce.tax_rate'] = 'Aliquota fiscale';
$_lang['commerce.tax_rate_key'] = 'Rate Key';
$_lang['commerce.tax_rate_percentage'] = 'Percentuale';
$_lang['commerce.tax_rates'] = 'Aliquote fiscali';
$_lang['commerce.tax_rates_intro'] = 'Modules are primarily responsible for the different Tax Rates used in Commerce. They manage their own tax rates and when to apply them. This section serves as a way to view the tax rates and their internal keys.';
$_lang['commerce.add_tax_rate'] = 'Add Tax Rate';
$_lang['commerce.edit_tax_rate'] = 'Edit Tax Rate';
$_lang['commerce.taxed_amount'] = 'Taxed Amount'; // The amount that the tax was calculated over, i.e. the base amount
$_lang['commerce.tax_amount'] = 'Tax Amount'; // The amount of tax collected
$_lang['commerce.percentage'] = 'Percentuale';
$_lang['commerce.is_inclusive'] = 'IVA inclusa'; // Boolean yes/no if the tax was added on top of the base amount, or if it was calculated as a part of it

$_lang['commerce.tax_group'] = 'Tax Group'; // Tax groups are a type of tax category. They are assigned to a product, and contain Tax Rules that dynamically determine the tax rate to be charged.
$_lang['commerce.tax_groups'] = 'Tax Groups';
$_lang['commerce.number_of_rules'] = 'n # di regole'; // the count of tax rules assigned to a tax group
$_lang['commerce.add_tax_group'] = 'Add Tax Group';
$_lang['commerce.edit_tax_group'] = 'Edit Tax Group';
$_lang['commerce.delete_tax_group'] = 'Delete Tax Group';
$_lang['commerce.delete_tax_group_named'] = 'Delete Tax Group "[[+name]]" (#[[+id]])';
$_lang['commerce.set_default_tax_group'] = 'Set as default tax group';
$_lang['commerce.set_default_tax_group.updated'] = 'The default tax group has been set to [[+tax_group]]!';
$_lang['commerce.tax_group_not_found'] = 'The requested Tax Group could not be found.';
$_lang['commerce.manage_tax_rules'] = 'Manage Tax Rules';
$_lang['commerce.tax_rules'] = 'Tax Rules';
$_lang['commerce.priority'] = 'Priorità';
$_lang['commerce.condition'] = 'Condizione';
$_lang['commerce.condition_field'] = 'Nome del campo';
$_lang['commerce.condition_value'] = 'Valore';
$_lang['commerce.conditions'] = 'Condizioni';
$_lang['commerce.conditions.desc'] = 'The conditions for this rule to be used. All listed conditions must be true, or the next rule will be used instead. For the field name, you can optionally prefix with "shipping_address.", "billing_address.", or "order." to target specific data. You can also target custom properties with a "properties." prefix, and combine them like "shipping_address.properties.". Custom order fields can be accessed with a "order_field." prefix. Without any prefixes, the condition will first check for a matching field in the order, then the billing address, and finally the expected address.';
$_lang['commerce.rate_provider'] = 'Rate Provider'; // The Rate Provider is an entity that handles determining the actual tax rate. Each rule in a group is assigned to a tax provider, such as EU VAT, TaxJar or Manual. While the tax rules determine when a rate provider is called (and with what options), the rate provider is the place where the actual tax percentage is determined.
$_lang['commerce.rate_provider_options'] = 'Rate Provider Options';
$_lang['commerce.rate_provider.manual'] = 'Manual Tax Rate';
$_lang['commerce.rate_provider.euvat'] = 'European Union VAT Rates';
$_lang['commerce.rate_provider.taxjar'] = 'US Sales Tax (via TaxJar)';
$_lang['commerce.add_tax_rule'] = 'Add Tax Rule';
$_lang['commerce.edit_tax_rule'] = 'Edit Tax Rule';
$_lang['commerce.delete_tax_rule'] = 'Delete Tax Rule';
$_lang['commerce.delete_tax_rule_named'] = 'Delete Tax Rule #[[+id]]';

$_lang['commerce.condition.always'] = 'Sempre';
$_lang['commerce.condition.never'] = 'Mai';
$_lang['commerce.condition.equals'] = 'uguale';
$_lang['commerce.condition.not_equals'] = 'non è uguale a';
$_lang['commerce.condition.in'] = 'is in';
$_lang['commerce.condition.not_in'] = 'is not in';
$_lang['commerce.condition.empty'] = 'è vuoto';
$_lang['commerce.condition.not_empty'] = 'non è vuoto';
$_lang['commerce.condition.greater_than'] = 'è maggiore di';
$_lang['commerce.condition.less_than'] = 'è meno di';
$_lang['commerce.condition.in_european_union'] = 'è nell\'Unione europea';
$_lang['commerce.condition.not_in_european_union'] = 'non è nell\'Unione europea';

// Transactions
$_lang['commerce.manual_transaction'] = 'Manual transaction';
$_lang['commerce.add_manual_transaction'] = 'Add Manual Transaction';
$_lang['commerce.add_manual_transaction.description'] = 'When creating a manual transaction, Commerce does not automatically transfer any money. Use this if you have refunded (part of) an order. The order status will not be automatically changed. The order payment status (refund due, paid, or unpaid) will be updated after creating or updating a transaction.';
$_lang['commerce.edit_transaction'] = 'Edit transaction';
$_lang['commerce.transaction'] = 'Transazione';
$_lang['commerce.transactions'] = 'Transazioni';
$_lang['commerce.transaction_status.0'] = 'Sconosciuto';
$_lang['commerce.transaction_status.1'] = 'Non riuscita';
$_lang['commerce.transaction_status.2'] = 'Annullato';
$_lang['commerce.transaction_status.3'] = 'Nuovo';
$_lang['commerce.transaction_status.4'] = 'Elaborazione';
$_lang['commerce.transaction_status.5'] = 'Completato';
$_lang['commerce.transaction_description'] = 'Ordine [[+ordine]] presso [[+nome_sito]]';
$_lang['commerce.transaction_fee'] = 'Costo della transazione';
$_lang['commerce.view_transaction'] = 'Vedi i dettagli delle transazioni';
$_lang['commerce.view_transaction_log'] = 'Vedi i log della transazione';
$_lang['commerce.transaction_gateway_information'] = 'Dettagli del metodo di pagamento';
$_lang['commerce.transactionlog.source'] = 'Source';
$_lang['commerce.transactionlog.source_checkout'] = 'Check-out';
$_lang['commerce.transactionlog.source_webhook'] = 'Webhook';
$_lang['commerce.transactionlog.source_gateway'] = 'Gateway';
$_lang['commerce.transactionlog.source_internal'] = 'Interna';
$_lang['commerce.transactionlog.source_dashboard'] = 'Cruscotto';

// Menus
$_lang['commerce.menu.configuration'] = 'Configurazione';
$_lang['commerce.menu.configuration_general'] = 'Generale';
$_lang['commerce.menu.configuration_statuses'] = 'Statuses';
$_lang['commerce.menu.configuration_payment_methods'] = 'Metodi di pagamento';
$_lang['commerce.menu.configuration_shipping_methods'] = 'Metodi di spedizione';
$_lang['commerce.menu.configuration_modules'] = 'Moduli';
$_lang['commerce.menu.about'] = 'About Commerce';
$_lang['commerce.menu.data_sharing'] = 'Data Sharing';
$_lang['commerce.data_sharing.information'] = '<p>In order to understand how Commerce is used, (technical) data is collected from your shop and shared with modmore. You can choose how much (or little) data is collected by adjusting the <b>commerce.data_consent</b> system setting.</p>
<p>Collected data is associated with the license, making it possible for the modmore team to identify what functionality you use. This information may be used in support, and also to reach out to customers who use specific features. We only store the last data, and calculate aggregate values nightly (e.g. "ModuleFoo is used on X of Y sites sharing module data").</p>
 <p>Per-site data is treated confidentially, while non-identifiable aggregated data may be shared. For example, if you allow order counts to be shared, that may be used to publicly say "Commerce processed [total-sum-of-all-sites] orders this month". But we wont say "Your Shop processed [your-total-orders] orders this month", unless you give specific and upfront permission for us to do so in writing.</p>
<p><b>The data consent level is set to [[+level]]</b>. The default value is 10.</p>
<p>At the following levels the mentioned data is collected:</p>
<ul class="c ui list">
    <li>The consent level and shop mode are always collected.</li>
    <li>At level 3+, basic configuration, such as theme, tax_calculation, and checkout options, and currencies</li>
    <li>At level 5+, the name/type of enabled modules, payment gateways and shipping methods</li>
    <li>At level 7+, the status workflow including status changes and actions</li>
    <li>At level 10+, catalog integration type (i.e. what TV types are used)</li>
    <li>At level 15+, product counts by (technical) product type</li>
    <li>At level 20+, total number of processed/completed orders (all-time, 1 year, and 1 month) </li>
    <li>At level 25+, order revenue totals (all-time, 1 year, and 1 month) per currency</li>
</ul>
<p>We <b>never</b> collect any personal information about your customers.</p>
<h3 class="ui header">Collected Data</h3>
<p>Below you\'ll find the exact information that is collected based on the current configuration.</p>';

// About commerce
$_lang['commerce.about.l1'] = 'Commerce è un potente extra di MODX creato per aiutarti a vendere online, sviluppato da <a href="https://www.modmore.com/commerce/" target="_blank" rel="noopener">modmore</a> dal 2015.';
$_lang['commerce.about.open_source_libraries'] = 'Librerie Open Source';
$_lang['commerce.about.open_source_libraries.intro'] = 'Commerce fa uso di diverse librerie open source. Siamo molto grati ad ognuno dei maintainer e dei collaboratori per il lavoro che fanno sulle rispettive librerie, e per renderle disponibili per l\'utilizzo di altri. Si seguito trovate una lista delle librerie PHP attualmente installate con numero di versione, licenza, e un link di approfondimento se disponibile.';
$_lang['commerce.about.open_source_libraries.others'] = 'Altre libreria utilizzate in Commerce includono:';

// Address fields
$_lang['commerce.address'] = 'Indirizzo';
$_lang['commerce.address.name'] = 'Nome e cognome';
$_lang['commerce.address.fullname'] = 'Nome e cognome';
$_lang['commerce.address.firstname'] = 'Nome';
$_lang['commerce.address.lastname'] = 'Cognome';
$_lang['commerce.address.email'] = 'Indirizzo e-mail';
$_lang['commerce.address.company'] = 'Azienda';
$_lang['commerce.address.address'] = 'Indirizzo';
$_lang['commerce.address.address1'] = 'Indirizzo';
$_lang['commerce.address.address2'] = 'Indirizzo (riga 2)';
$_lang['commerce.address.address3'] = 'Indirizzo (riga 3)';
$_lang['commerce.address.zip'] = 'Cap';
$_lang['commerce.address.city'] = 'Città';
$_lang['commerce.address.state'] = 'Stato/Provincia';
$_lang['commerce.address.country'] = 'Paese';
$_lang['commerce.address.phone'] = 'Numero di telefono';
$_lang['commerce.address.mobile'] = 'Cellulare';
$_lang['commerce.address.optional'] = '(opzionale)';
$_lang['commerce.address.notes'] = 'Note';
$_lang['commerce.country'] = 'Paese';
$_lang['commerce.countries'] = 'Paesi';
$_lang['commerce.weight'] = 'Peso';
$_lang['commerce.weight_unit'] = 'Unità di peso';
$_lang['commerce.weights'] = 'Pesi';
$_lang['commerce.weight_from'] = 'Peso da';
$_lang['commerce.weight_until'] = 'Peso fino a';
$_lang['commerce.min_weight'] = 'Peso minimo dell\'ordine'; // The minimum weight for an order to have access to this shipping method
$_lang['commerce.max_weight'] = 'Peso massimo dell\'ordine'; // The minimum weight for an order to have access to this shipping method

// Delivery types
$_lang['commerce.checkout_description'] = 'Checkout Description';
$_lang['commerce.checkout_description_description'] = 'A short description shown during the checkout when the customer is asked to provide a shipping method for products with this delivery type.';
$_lang['commerce.delivery'] = 'Consegna';
$_lang['commerce.delivery_type'] = 'Tipo di consegna';
$_lang['commerce.delivery_types'] = 'Tipi di consegna';
$_lang['commerce.set_default_delivery_type'] = 'Imposta come predefinito';
$_lang['commerce.set_default_delivery_type.updated'] = 'La tipologia di spedizione di default è stata impostata a [[+delivery_type]]!';
$_lang['commerce.delivery_type_not_found'] = 'Il tipo di consegna richiesta non è stata trovato';
$_lang['commerce.delivery_type.shipping_desc'] = 'Products and shipping methods are connected through the delivery type. The shipping method will be available to use on orders containing products with the same delivery type.';
$_lang['commerce.delivery_type.product_desc'] = 'Products and shipping methods are connected through the delivery type. Shipping methods related to the chosen delivery type will be available in the checkout.';
$_lang['commerce.delivery_types.add'] = 'Aggiungi tipo di consegna';
$_lang['commerce.delivery_types.edit'] = 'Modifica tipo di consegna';
$_lang['commerce.delivery_types.delete'] = 'Elimina tipo di consegna';
$_lang['commerce.delivery_types.delete_named'] = 'Elimina il tipo di consegna "[[+name]]" (#[[+id]])';
$_lang['commerce.add_comDeliveryType'] = 'Aggiungi la tipologia di consegna Standard';
$_lang['commerce.comDeliveryType'] = 'Tipologia di consegna Standard';
$_lang['commerce.delivery_type.shipping_step'] = 'Show shipping step';
$_lang['commerce.delivery_type.shipping_step.description'] = 'For orders containing products with this delivery type set, should the shipping step be shown in the checkout? When you choose "required", the shipping step is always shown, with "never" it is always hidden and the cheapest matching shipping method is automatically selected, and "depends" will show the shipping step only if there are more than one shipping options available for the order.';
$_lang['commerce.delivery_type.shipping_step.required'] = 'Richiesto';
$_lang['commerce.delivery_type.shipping_step.depends'] = 'Depends';
$_lang['commerce.delivery_type.shipping_step.never'] = 'Mai';
// Shipping methods
$_lang['commerce.shippingmethods'] = 'Metodi di spedizione';
$_lang['commerce.shippingmethods.add'] = 'Aggiungi metodo di spedizione';
$_lang['commerce.shippingmethods.edit'] = 'Modifica metodo di spedizione';
$_lang['commerce.shippingmethods.delete'] = 'Elimina metodo di spedizione';
$_lang['commerce.shippingmethods.delete_named'] = 'Elimina metodo di spedizione "[[+name]]" (#[[+id]])';
$_lang['commerce.shippingmethods.name_description'] = 'Il nome del metodo di spedizione come presentato al cliente.';
$_lang['commerce.shippingmethods.description_description'] = 'Descrizione opzionale estesa che il cliente visualizza quando si sceglie il metodo di spedizione (a seconda della progettazione di check-out).';
$_lang['commerce.shippingmethods.pricing'] = 'Prezzi';
$_lang['commerce.shippingmethods.price_description'] = 'Spedizione a prezzo fisso in centesimi.';
$_lang['commerce.shippingmethods.price_percentage_description'] = 'A percentage of the order total that should be charged for the shipping method. This is defined as a number with up to 4 decimals (e.g. 2.5 for a 2.5% fee).';
$_lang['commerce.shippingmethods.availability'] = 'Disponibilità';
$_lang['commerce.shippingmethods.countries.description'] = 'List of comma separated country codes to enable the shipping method on.';
$_lang['commerce.comShippingMethod'] = 'Metodo di spedizione standard';
$_lang['commerce.add_comShippingMethod'] = 'Aggiungi metodo di spedizione standard';
$_lang['commerce.comShippingMethodByCountry'] = 'Metodo di spedizione specifico per paese';
$_lang['commerce.comShippingMethodByWeight'] = 'Metodo di spedizione specifico per peso';
$_lang['commerce.add_comShippingMethodByWeight'] = 'Aggiungi un metodo di spedizione specifico per peso';
$_lang['commerce.add_comShippingMethodByCountry'] = 'Aggiungi un metodo di spedizione specifico per paese';

// Shipments
$_lang['commerce.shipments'] = 'Spedizioni';
$_lang['commerce.shipment'] = 'Spedizione';
$_lang['commerce.shipment.add'] = 'Aggiungi spedizione';
$_lang['commerce.shipment.edit'] = 'Modifica spedizione';
$_lang['commerce.shipment.delete'] = 'Elimina spedizione';
$_lang['commerce.shipment.still_in_use'] = 'The shipment still has items, so it cannot be deleted.';
$_lang['commerce.shipment.cant_edit'] = 'Non è possibile modificare un ordine che è stato archiviato o cancellato. Assegna all\'ordine uno stato diverso o crea un nuovo ordine.';
$_lang['commerce.tracking_reference'] = 'Codice di tracciamento';
$_lang['commerce.shipment_type'] = 'Tipo di consegna';
$_lang['commerce.shipment_type.description'] = 'Extendable shipment types allow (automated) delivery or fulfilment processes. When a shipment type is assigned, additional configuration may become available on the associated delivery type, and/or products that use the delivery type.';
$_lang['commerce.comOrderShipment'] = 'Consegna standard';

// Editing address
$_lang['commerce.edit_address'] = 'Modifica indirizzo';
$_lang['commerce.add_address'] = 'Aggiungi [[+type]]';
$_lang['commerce.address_type'] = 'Tipologia di indirizzo';

// Configuration checklist
$_lang['commerce.checklist.success'] = 'Looks good!';
$_lang['commerce.checklist.warning'] = 'Avviso';
$_lang['commerce.checklist.error'] = 'Errore';
$_lang['commerce.checklist.products'] = 'Prodotti creati';
$_lang['commerce.checklist.products_failed'] = 'You haven\'t created any products yet. <a href="https://docs.modmore.com/en/Commerce/v1/Product_Catalog/index.html">Learn more about the Product Catalog</a>.';
$_lang['commerce.checklist.shipping_methods'] = 'Shipping Methods set up';
$_lang['commerce.checklist.shipping_methods_failed'] = 'You haven\'t created any shipping methods yet, or they aren\'t enabled in live mode yet. <a href="https://docs.modmore.com/en/Commerce/v1/Shipping_Methods.html">Learn more about Shipping Methods</a>.';
$_lang['commerce.checklist.shipping_methods_none'] = 'Delivery type <b>[[+delivery_type]]</b> has no enabled shipping methods';
$_lang['commerce.checklist.shipping_methods_none_under_total'] = 'Delivery type <b>[[+delivery_type]]</b> has no enabled shipping methods for orders with a total less than [[+total]]';
$_lang['commerce.checklist.shipping_methods_none_over_total'] = 'Delivery type <b>[[+delivery_type]]</b> has no enabled shipping methods for orders with a total over [[+total]]';
$_lang['commerce.checklist.payment_methods'] = 'Payment Methods set up';
$_lang['commerce.checklist.payment_methods_failed'] = 'You haven\'t created any payment methods yet, or they aren\'t enabled in live mode yet.  <a href="https://docs.modmore.com/en/Commerce/v1/Payment_Methods/index.html">Learn more about Payment Methods</a>.';
$_lang['commerce.checklist.statuses'] = 'Stati configurati';
$_lang['commerce.checklist.statuses_failed'] = 'You haven\'t created any statuses yet. <a href="https://docs.modmore.com/en/Commerce/v1/Statuses/index.html">Learn more about statuses</a>.';
$_lang['commerce.checklist.statuses_draft_failed'] = 'The default status for draft orders either is not set, or it is set to a status that is not in the <code>new</code> state. <a href="https://docs.modmore.com/en/Commerce/v1/Statuses/index.html">Learn more about statuses</a>.';
$_lang['commerce.checklist.statuses_paid_change_failed'] = 'The default status change to execute when a draft order is paid is not set, or the status change does not belong to the configured draft status. <a href="https://docs.modmore.com/en/Commerce/v1/Statuses/index.html">Learn more about statuses</a>.';
$_lang['commerce.checklist.statuses_paid_status_failed'] = 'The target status for when the order is ready for processing does not exist, or is not a status assigned to the "Processing" state. <b>This will cause customers to enter an infinite loop after completing payment.</b> <a href="https://docs.modmore.com/en/Commerce/v1/Statuses/index.html">Learn more about statuses</a>.';
$_lang['commerce.checklist.license'] = 'Licenza Commerce';
$_lang['commerce.checklist.license.invalid'] = 'This domain does not have a valid license.';
$_lang['commerce.checklist.license.development'] = 'Il sito sta attualmente utilizzando una licenza di sviluppo gratuita. Al fine di abilitare la modalità "live", sarà necessario passare a un dominio reale e ad acquistare una licenza completa.';
$_lang['commerce.checklist.coupons'] = 'Coupon configurati';
$_lang['commerce.checklist.coupons_failed'] = 'I coupons sono abilitati, ma non ci sono codici coupon attivi.';
$_lang['commerce.checklist.https'] = 'Controllo HTTPS';
$_lang['commerce.checklist.https_generated_link_fail'] = 'The MODX-generated link to the checkout page (#[[+resource]]) does not use HTTPS.';
$_lang['commerce.checklist.https_curl_fail'] = 'Could not request the checkout page over HTTPS ([[+url]]). Encountered cURL error [[+error]]: [[+message]]';
$_lang['commerce.checklist.https_status_fail'] = 'Received status code [[+code]] trying to load the checkout page over HTTPS at [[+url]]. ';
$_lang['commerce.checklist.currencies'] = 'Valute';
$_lang['commerce.checklist.no_currencies'] = 'Non sono presenti valute. Creale in Configuration > Currencies oppure esegui l\'installer di Commerce per creare un set di valute standard.';
$_lang['commerce.checklist.no_active_currencies'] = 'While there are currencies created, none of them are currently enabled for use with products. Navigate to Configuration > Currencies and enable the currency (or currencies) that you would like to define product pricing in.';
$_lang['commerce.checklist.default_currency_invalid'] = 'The default currency "[[+currency]]" does not exist. Configure the default currency at Configuration > Currencies or by editing the commerce.currency system setting.';
$_lang['commerce.checklist.context_currency_invalid'] = 'The currency "[[+currency]]" for context "[[+context]]" does not exist. Create it, or change the commerce.currency context setting on the [[+context]] context.';
$_lang['commerce.checklist.cron'] = 'Cron for Scheduler';
$_lang['commerce.checklist.scheduler_not_available'] = 'The scheduler is not available, indicating a cron job is not (or not correctly) configured. While you can use Commerce features without the scheduler, using it can boost the performance of the checkout and it may be required for certain extensions. If you\'ve only just enabled the required cron job, it may take a minute to register. <a href="https://docs.modmore.com/en/Commerce/v1/Scheduler/index.html">Learn more in the documentation.</a>';
$_lang['commerce.checklist.admin_template'] = 'Admin Template';
$_lang['commerce.checklist.admin_template.warning_msg'] = 'The admin templates have been copied to the following custom theme path(s): [[+paths]] This can potentially break the interface when updating Commerce and is not recommended.';

// Currencies
$_lang['commerce.currency'] = 'Valuta';
$_lang['commerce.currencies'] = 'Valute';
$_lang['commerce.add_currency'] = 'Aggiungi valuta';
$_lang['commerce.edit_currency'] = 'Modifica valuta';
$_lang['commerce.delete_currency'] = 'Elimina valuta';
$_lang['commerce.delete_currency_named'] = 'Elimina valuta "[[+name]]" (#[[+id]])';
$_lang['commerce.set_default_currency'] = 'Imposta come predefinita';
$_lang['commerce.set_default_currency.updated'] = 'Fatto! [[+currency]] è ora impostato come valuta predefinita.';
$_lang['commerce.currency_not_found'] = 'Valuta non trovata.';
$_lang['commerce.alpha_code'] = 'Codice alfa';
$_lang['commerce.numeric_code'] = 'Codice numerico';
$_lang['commerce.subunits'] = 'Numero di unità secondarie';
$_lang['commerce.subunits.description'] = 'The subunits indicate how many decimals amounts in this currency has. For most currencies this is 2, however some currencies have no subunits at all, or as much as 8.';
$_lang['commerce.currency_prefix'] = 'Prefisso';
$_lang['commerce.currency_prefix.description'] = 'Il simbolo della valuta, come € o $.';
$_lang['commerce.currency_suffix'] = 'Suffisso';
$_lang['commerce.currency_suffix.description'] = 'With some currencies the alpha code or symbol is placed after the formatted amount.';
$_lang['commerce.currency_formatting'] = 'Formattazione';
$_lang['commerce.decimal_point'] = 'Punto decimale';
$_lang['commerce.decimal_point.description'] = 'Il carattere da utilizzare per indicare i decimali, solitamente un punto o una virgola.';
$_lang['commerce.thousands_separator'] = 'Separatore delle migliaia';
$_lang['commerce.thousands_separator.description'] = 'Il carattere utilizzato per le migliaia, di solito punto, virgola o spazio.';
$_lang['commerce.example_format'] = 'Formato di esempio';
$_lang['commerce.currency_usage'] = 'Utilizzato per';
$_lang['commerce.system_default'] = 'Default di sistema';
$_lang['commerce.used_for_product_pricing'] = 'Product pricing'; // Shown in the Currency grid under "Used for" when the currency is enabled and products can set their pricing in the currency

// Reports
$_lang['commerce.reports'] = 'Rapporti';
$_lang['commerce.menu.reports_products'] = 'Prodotti';
$_lang['commerce.menu.reports_financial'] = 'Financial';
$_lang['commerce.menu.reports_orders'] = 'Ordini';
$_lang['commerce.menu.reports_discounts'] = 'Sconti';
$_lang['commerce.download_report'] = 'Scarica il Report';
$_lang['commerce.report_format'] = 'Formato del Report';
$_lang['commerce.report_format.csv'] = 'CSV';
$_lang['commerce.report_format.xml'] = 'XML';
$_lang['commerce.report_format.json'] = 'JSON';
$_lang['commerce.report_format.xlsx'] = 'Excel 2007';
$_lang['commerce.report_format.xls'] = 'Excel 5';
$_lang['commerce.report_format.html'] = 'HTML';
$_lang['commerce.report.group_by_currency'] = 'Raggruppa per valuta';
$_lang['commerce.report.sales'] = 'Vendite giornaliere';
$_lang['commerce.report.sales.description'] = 'Indica il totale delle vendite per un certo periodo, raggruppate per giorno.';
$_lang['commerce.report.products'] = 'Prodotti';
$_lang['commerce.report.products.description'] = 'Esportazione completa di tutti i record dei prodotti attualmente archiviati in Commerce.';
$_lang['commerce.report.topproducts'] = 'Prodotti top';
$_lang['commerce.report.topproducts.description'] = 'Creates a report containing all product records, including the quantities sold and revenue attributable to products. When selecting a period or timeframe, only products that were sold in that time are included in the report.';
$_lang['commerce.report.topproducts.quantity_bar'] = 'Quantity Bar';
$_lang['commerce.report.topproducts.quantity_pie'] = 'Quantity Pie';
$_lang['commerce.report.topproducts.revenue_bar'] = 'Totals Bar';
$_lang['commerce.report.topproducts.revenue_pie'] = 'Totals Pie';
$_lang['commerce.report.orders'] = 'Ordini';
$_lang['commerce.report.orders.description'] = 'Full export of orders, including billing and shipping address. Purchased items can be included by checking the box and will cause a single order to be returned in multiple rows, in which the duplicate rows only contain the items.';
$_lang['commerce.report.addresses'] = 'Indirizzi';
$_lang['commerce.report.addresses.description'] = 'Full export of the addresses used in orders that are "Processing" or "Completed".';
$_lang['commerce.report.period'] = 'Periodo';
$_lang['commerce.report.period_from'] = 'Da';
$_lang['commerce.report.period_until'] = 'Fino a';
$_lang['commerce.report.created_after'] = 'Creato dopo';
$_lang['commerce.report.created_before'] = 'Creata prima';
$_lang['commerce.report.include_removed'] = 'Includere gli elementi rimossi';
$_lang['commerce.report.period.all'] = 'All Time';
$_lang['commerce.report.period.1y'] = '1 anno';
$_lang['commerce.report.period.6m'] = '6 mesi';
$_lang['commerce.report.period.3m'] = '3 mesi';
$_lang['commerce.report.period.1m'] = '1 mese';
$_lang['commerce.report.period.1w'] = '1 settimana';
$_lang['commerce.report.period.3d'] = '72 ore';
$_lang['commerce.report.period.1d'] = '24 ore';
$_lang['commerce.report.total_sales'] = 'Totale vendirte';
$_lang['commerce.report.total_orders'] = 'Ordini totali';
$_lang['commerce.report.total_items'] = 'Totale elementi';
$_lang['commerce.report.taxes_collected'] = 'Taxes Collected';
$_lang['commerce.report.taxes_collected.description'] = 'Outputs a report with all individual order item tax records on processing and completed orders.';
$_lang['commerce.report.taxes_collected.order_created'] = 'Ordine creato';
$_lang['commerce.report.tax_summary'] = 'Tax Summary';
$_lang['commerce.report.tax_summary.description'] = 'Summarises the taxes charged to your customers on all processing, completed, and cancelled orders in the selected timeframe.';
$_lang['commerce.report.coupons'] = 'Codici coupon';
$_lang['commerce.report.coupons.description'] = 'Allows you to export coupon codes that were created in a certain timeframe. This data includes how often the coupon has been used.';
$_lang['commerce.report.transactions'] = 'Transazioni';
$_lang['commerce.report.transactions.description'] = 'Allows you to export all transactions from a certain timeframe.';
$_lang['commerce.report.productcustomers'] = 'I clienti che hanno acquistato un prodotto';
$_lang['commerce.report.productcustomers.description'] = 'Exports a list of order items, including order addresses, specific product purchases.';
$_lang['commerce.report.or_date_range'] = 'Or choose a specific date-range, where the from and until dates are inclusive.';
$_lang['commerce.report.group_on_country'] = 'Raggruppa per paese';
$_lang['commerce.report.empty_filter'] = '(nessuno)';
$_lang['commerce.report.context'] = 'Contesto';
$_lang['commerce.report.include_items'] = 'Include additional rows with purchased items';

$_lang['commerce.gateway.test_mode'] = 'Modalità test';
$_lang['commerce.gateway.authnet.api_login_id'] = 'Login ID';
$_lang['commerce.gateway.authnet.api_login_id.description'] = 'Login ID';
$_lang['commerce.gateway.authnet.transaction_key'] = 'Transaction Key';
$_lang['commerce.gateway.authnet.transaction_key.description'] = 'The transaction key is used server-side to create the actual transactions. A new key can be created in the Authorize.net merchant interface by navigating to Account > Settings > Security Settings > API Credentials & Keys.';
$_lang['commerce.gateway.authnet.client_key'] = 'Public Client Key';
$_lang['commerce.gateway.authnet.client_key.description'] = 'The public client key that can be used on the client-side. It can be found or created in the Authorize.net merchant interface by navigating to Account > Settings > Security Settings > General Security Settings > Manage Public Client Key.';
$_lang['commerce.gateway.authnet.test_mode.description'] = 'Indicates if these credentials are for the sandbox or the live mode. Make sure to also set the payment method to be available in the appropriate mode only.';
$_lang['commerce.gateway.authnet.developer_mode'] = 'Modalità sviluppatore';
$_lang['commerce.gateway.authnet.developer_mode.description'] = 'Test mode is sometimes referred to as developer mode, but configured separately. If you\'ve enabled test mode, also enable developer mode.';
$_lang['commerce.gateway.braintree.publicKey'] = 'Chiave pubblica';
$_lang['commerce.gateway.braintree.publicKey.description'] = 'The Public Key is used for authentication, and can be found in the Braintree Dashboard under Settings > API > API Keys section.';
$_lang['commerce.gateway.braintree.privateKey'] = 'Chiave segreta';
$_lang['commerce.gateway.braintree.privateKey.description'] = 'The Secret Key is used for the server-side communication, and can be found in the Braintree Dashboard under Settings > API, API Keys section.';
$_lang['commerce.gateway.braintree.merchantId'] = 'Merchant ID';
$_lang['commerce.gateway.braintree.merchantId.description'] = 'The Merchant ID is used as part of the authentication with Braintree, found under Settings > API in the Client Side Encryption section.';
$_lang['commerce.gateway.braintree.testMode'] = 'Modalità test';
$_lang['commerce.gateway.braintree.testMode.description'] = 'Enable to use these credentials with the sandbox, leave unchecked to use the live environment.';
$_lang['commerce.gateway.braintree.vaultManager'] = 'Enable Vault Manager';
$_lang['commerce.gateway.braintree.vaultManager.description'] = 'Allows logged-in customers to remove stored payment methods from the payment page.';
$_lang['commerce.gateway.braintree.paypal'] = '13/5000
Abilita PayPal';
$_lang['commerce.gateway.braintree.paypal.description'] = 'Consente ai clienti di pagare con PayPal.';
$_lang['commerce.gateway.braintree.threeDSecure'] = 'Abilita 3D Secure';
$_lang['commerce.gateway.braintree.threeDSecure.description'] = 'Provides an additional layer of authentication for transactions by verifying the cardholder\'s identity using data supplied as well as the device the customer uses. This uses 3D Secure 2.0 if available, otherwise it falls back to 3D Secure 1.0.';
$_lang['commerce.gateway.braintree.threeDSecureRequired'] = 'Require 3D Secure Liability Shift';
$_lang['commerce.gateway.braintree.threeDSecureRequired.description'] = 'When checked, any payment attempt that does not successfully shift liability from the merchant to the card provider (i.e. a card that is not 3D Secure enrolled or verified) will be rejected. The customer will be asked to choose a different payment method if this happens.';
$_lang['commerce.gateway.braintree.kount'] = 'Enable Kount Advanced Fraud Tools';
$_lang['commerce.gateway.braintree.kount.description'] = 'Kount Advanced Fraud Tools passes customer information (payment and device information) to Kount to analyze transactions for suspected fraud. <strong><a target="_blank" href="https://articles.braintreepayments.com/guides/fraud-tools/advanced/overview#enabling-advanced-fraud-tools">This requires enabling Kount Advanced Fraud Tools in the Braintree Control Panel prior to enabling.</a></strong>';
$_lang['commerce.gateway.braintree.err_3ds_required'] = 'Sorry, either your card is not enrolled for 3D Secure authentication, or the authentication was not successful. Please try again or use a different payment method.';

$_lang['commerce.creditcard'] = 'Carta di credito';
$_lang['commerce.creditcard_security'] = 'Sicurezza della carta di credito'; // security in the sense of 3dsecure or not
$_lang['commerce.creditcard_brand'] = 'Tipo di carta di credito';
$_lang['commerce.payment'] = 'Pagamento';
$_lang['commerce.payments'] = 'Pagamenti';
$_lang['commerce.payment_type'] = 'Tipologia di pagamento';
$_lang['commerce.initiated'] = 'Initiated';
$_lang['commerce.paypal_reference'] = 'PayPal Reference';
$_lang['commerce.paypal_account'] = 'Account PayPal';
$_lang['commerce.paypal_account_status'] = 'Stato dell\'account PayPal';
$_lang['commerce.paypal_seller_protection'] = 'PayPal Seller Protection';
$_lang['commerce.customer_name'] = 'Nome del cliente';
$_lang['commerce.customer_account'] = 'Account'; // This is an account in the sense of a bank/checking account
$_lang['commerce.customer_bic'] = 'Bank Identification Code';
$_lang['commerce.bitcoin_amount'] = 'Bitcoin Amount';
$_lang['commerce.bitcoin_rate'] = 'Tasso di cambio BTC-EUR';
$_lang['commerce.stripe_confirmation_method'] = 'Confirmation Method';
$_lang['commerce.stripe_created'] = 'Intent created on';
$_lang['commerce.stripe_payment_method'] = 'Payment Method ID';
$_lang['commerce.transfer_reference'] = 'Transfer Reference'; // e.g. bank transfer reference that the customer may see
$_lang['commerce.voucher'] = 'Voucher'; // the number/reference for things like gift cards or coupons that were used
$_lang['commerce.issuer'] = 'Emittente'; // issuer (brand) of a card or bank
$_lang['commerce.guest_checkout'] = 'Guest checkout';
$_lang['commerce.profileId'] = 'Profile ID'; // Mollie profile ID

$_lang['commerce.gateway.multisafepay.api_key'] = 'Chiave API';
$_lang['commerce.gateway.multisafepay.api_key.description'] = 'The API Key for MultiSafePay can be found in the merchant dashboard, by navigating to Settings > Website Settings.';
$_lang['commerce.gateway.multisafepay.locale'] = 'Impostazioni internazionali';
$_lang['commerce.gateway.multisafepay.locale.description'] = 'The ISO 639-1 language code to use for the payment page. Defaults to en for English.';
$_lang['commerce.gateway.multisafepay.test_mode.description'] = 'Enable to use the sandbox environment for testing. Also set the availability on the payment method accordingly.';
$_lang['commerce.gateway.multisafepay.gateway'] = 'Gateway';
$_lang['commerce.gateway.multisafepay.gateway.any'] = 'Qualsiasi';
$_lang['commerce.gateway.multisafepay.gateway.description'] = 'The gateway to use. If "Any" is selected, the customer will be redirected to a hosted MultiSafePay page where they can choose how to pay.';
$_lang['commerce.gateway.sagepay.vendor'] = 'Vendor';
$_lang['commerce.gateway.sagepay.vendor.description'] = 'The name of the account to use. This is the primary username that you use to login to MySagePay. ';
$_lang['commerce.gateway.sagepay.auth_note'] = 'Note: SagePay relies on Server IP';
$_lang['commerce.gateway.sagepay.auth_note.description'] = 'Interestingly, SagePay does not require any additional API Keys or passwords to function. Instead transactions are accepted only based on your Vendor name, and the Server IP. You\'ll need to whitelist your server IP in MySagePay, under Settings > Valid IPs. Follow-up requests (e.g. transaction verifications or refunds) rely on secret per-transaction information.';
$_lang['commerce.VPSTxId'] = 'ID della transazione SagePay';
$_lang['commerce.SecurityKey'] = 'Transaction Security Key';
$_lang['commerce.returnUrl'] = 'URL di ritorno';
$_lang['commerce.gateway.mollie.api_key'] = 'Chiave API';
$_lang['commerce.gateway.mollie.api_key.description'] = 'The API Key for the Mollie integration. Can be found in the Mollie Dashboard under Developers > API Keys. Note that Mollie provides two keys: Live and Test. Contrary to other gateways (which switch between test/live modes based on the Commerce mode), Mollie infers the environment from the API Key. So make sure to use the right key for the right mode.';
$_lang['commerce.gateway.mollie.profile_id'] = 'Profile Id';
$_lang['commerce.gateway.mollie.profile_id.description'] = 'The Profile Id for the Mollie integration. Can be found in the Mollie Dashboard under Developers > API Keys. This is only required for "On Page" credit card payments.';
$_lang['commerce.gateway.mollie.payment_method'] = 'Payment Method';
$_lang['commerce.gateway.mollie.payment_method.description'] = 'Only required for the "Hosted" gateway type. Leave empty to redirect all payment requests to Mollie Checkout. Enter the word "show" (without quotes) to list all payment options, including issuers per payment option, immediately on the page. To immediately redirect to a specific method, bypassing the payment method selection screen and showing available issuers for that method on the page, enter one of the following:'; // is followed by a list of payment methods, e.g. "ideal, creditcard, ..."
$_lang['commerce.gateway.mollie.gateway_type'] = 'Gateway Type';
$_lang['commerce.gateway.mollie.gateway_type.description'] = 'Your Mollie gateway will behave differently depending on which type you select. "Hosted" will redirect the customer to the hosted Mollie payment page, while "Card on page" will keep the customer on your website with all API calls happening in the background. Note: only credit card payments are available with "Card on page".';
$_lang['commerce.gateway.mollie.gateway_type.hosted'] = 'Hosted';
$_lang['commerce.gateway.mollie.gateway_type.card_on_page'] = 'Card on page';
$_lang['commerce.gateway.stripe.apiKey'] = 'Chiave segreta';
$_lang['commerce.gateway.stripe.apiKey.desc'] = 'The Secret Key is used for the server-side communication with Stripe, and can be found in the Stripe Dashboard under Developers > API Keys';
$_lang['commerce.gateway.stripe.publishableKey'] = 'Publishable Key';
$_lang['commerce.gateway.stripe.publishableKey.desc'] = 'The Publishable Key is used for the client-side communication with Stripe.js, and can be found in the Stripe Dashboard under Developers > API Keys.';
$_lang['commerce.gateway.stripe.webhookSecret'] = 'Webhook Secret';
$_lang['commerce.gateway.stripe.webhookSecret.desc'] = 'The Webhook Secret is used to verify webhook events being generated from Stripe. It can be found in the Stripe dashboard under Developer > Webhooks. If you enter the Secret Key but leave the Webhook Secret empty, a webhook will be created for you automatically.';


// Template Variable
$_lang['commerce_products'] = '[Commerce] Product List';
$_lang['commerce.productstv.link_product'] = 'Link Existing Product'; // This is shown on a button that allows users to search through existing products, and link them to a resource
$_lang['commerce.productstv.unlink'] = 'Unlink'; // This is shown on a button, when clicked the product will be unlinked from the resource (but not deleted).
$_lang['commerce.productstv.drag_to_reorder'] = 'Drag & Drop per riordinare i prodotti'; // (ARIA) Label on the sort handle
$_lang['commerce.productstv.is_bundle_product'] = 'This is a <b>Bundle Product</b>, including the following products:'; // Shown when the product is a bundle product, followed by a list of the included products
$_lang['commerce.productstv.max_products'] = 'Maximum Products';
$_lang['commerce.productstv.max_products.desc'] = 'The maximum amount of products that may be added or linked. Set value to 0 to allow unlimited products. ';
$_lang['commerce.productstv.product_type'] = 'Nuova tipologia di prodotto';
$_lang['commerce.productstv.product_type.desc'] = 'The default product type to use when a user chooses to create a new product.';

// Matrix TV
$_lang['commerce_matrix'] = '[Commerce] Product Matrix';
$_lang['commerce.matrix.save_resource_first'] = 'Please save the resource to enable the product matrix.';
$_lang['commerce.matrix.column'] = 'Colonna';
$_lang['commerce.matrix.row'] = 'Riga';
$_lang['commerce.matrix.edit'] = 'Manage Matrix Options';
$_lang['commerce.matrix.column_name'] = 'Column Label';
$_lang['commerce.matrix.row_name'] = 'Row Label';
$_lang['commerce.matrix.sku_template'] = 'Product SKU Template';
$_lang['commerce.matrix.sku_template_desc'] = 'A Twig template to determine how product SKUs are formed. Use {{ column.sku }} and {{ row.sku }} to insert the SKU set on the column and row respectively. For example, a template of "PRODUCT-{{ column.sku }}-{{ row.sku }}" where the column has a SKU of "SMALL" and the row has a SKU of "GREEN", results in a product SKU of "PRODUCT-SMALL-GREEN".';
$_lang['commerce.matrix.name_template'] = 'Product Name Template';
$_lang['commerce.matrix.name_template_desc'] = 'A Twig template to determine how product names are formed. Use {{ column.name }} and {{ row.name }} to insert the SKU set on the column and row respectively. For example, a template of "{{ row.name }} T-Shirt ({{ column.name }})" where the column has a name of "S" and the row has a name of "Green", results in a product name of "Green T-Shirt (S)".';
$_lang['commerce.matrix.base_price'] = 'Prezzo base';
$_lang['commerce.matrix.base_pricing_desc'] = 'This pricing will affect all products in the matrix. The main price you set for each currency will be added to the main price for the row and column. If you add extra price types (like a sale), it will be copied without any modification to the price. You can also set price types on rows and columns, which will also be added to the individual products. If you set price types on the individual products, they will be overwritten by price types set on the matrix, row, or column, when those are edited.';
$_lang['commerce.matrix.base_weight'] = 'Peso base';
$_lang['commerce.matrix.base_weight_desc'] = 'Il peso standard per i prodotti in questa matrice.';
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
$_lang['commerce.matrix.invalid.action.duplicate'] = 'Copia prodotti';
$_lang['commerce.matrix.invalid.action.duplicate.desc'] = 'Copies the configuration, rows, columns, and products from [[+principal]], so you can manage the different products independently.';
$_lang['commerce.matrix.invalid.action.reassign'] = 'Sposta prodotti';
$_lang['commerce.matrix.invalid.action.reassign.desc'] = 'Moves the products so you can manage them here. The products will no longer be valid on [[+principal]].';
$_lang['commerce.matrix.create'] = 'Crea nuova matrice';
$_lang['commerce.matrix.duplicated'] = 'Prodotti duplicati';
$_lang['commerce.matrix.duplicated.desc'] = 'The matrix configuration, rows, columns, and products have been duplicated. Changes you make here will only affect the products in this location.';
$_lang['commerce.matrix.moved'] = 'Prodotti spostati';
$_lang['commerce.matrix.moved.desc'] = 'The full matrix has been moved, and is no longer valid on its old location.';

$_lang['commerce_pricing'] = '[Commerce] Resource Product Pricing';

// Invoicing
$_lang['commerce.invoice'] = 'Fattura';
$_lang['commerce.invoice_date'] = 'Data della fattura';
$_lang['commerce.invoice_number'] = 'Numero della fattura';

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

