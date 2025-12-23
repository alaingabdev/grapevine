<?php
// High level concepts/names
$_lang['commerce'] = 'Commerce';
$_lang['commerce.menu_desc'] = 'Commerce alapú webshopod kezelése.';

// Modes
$_lang['commerce.mode'] = 'Mód';
$_lang['commerce.mode.live'] = 'Éles mód';
$_lang['commerce.mode.test'] = 'Teszt mód';
$_lang['commerce.mode.disabled'] = 'Letiltott mód';
$_lang['commerce.mode.disabled.message'] = 'Sajnáljuk, de ez a funkció jelenleg nem engedélyezett. Kérjük, próbáld újra később!';
$_lang['commerce.test'] = 'Teszt';
$_lang['commerce.test_mode'] = 'Teszt mód';
$_lang['commerce.live'] = 'Éles';
$_lang['commerce.ready_to_launch'] = 'Készen állsz az élesítésre!';
$_lang['commerce.not_ready_to_launch'] = 'Van néhány dolog, amit javítanod kell, mielőtt élesíted az üzletet.';
$_lang['commerce.set_mode'] = 'Váltás Teszt módba';
$_lang['commerce.set_to_test'] = 'Váltás Teszt módba';
$_lang['commerce.set_to_test.success'] = 'Kész! A Commerce teszt módba váltott. Kérjük vedd figyelembe, hogy teszt módban az éles adatok nem láthatók és nem exportálhatók a vezérlőpultban.';
$_lang['commerce.set_to_live'] = 'Váltás Éles módba';
$_lang['commerce.set_to_live.success'] = 'Kész! A Commerce éles módba váltott. Kérjük vedd figyelembe, hogy a teszt adatok nem láthatók a vezérlőpultban és az exportált állományokban. Válts vissza teszt módba, ha szükséged van ezekre.';
$_lang['commerce.set_to_disabled'] = 'Webshop Letiltása';
$_lang['commerce.set_to_disabled.success'] = 'Kész! A Commerce letiltásra került. Ez azt jelenti, hogy a kosár, vásárlás és az üzlet egyéb felhasználói funkciói nem elérhetők, amíg nem választ vissza teszt vagy éles módba.';

// Generic fields
$_lang['commerce.general'] = 'Általános'; // used for tabs, overview/generic-style first tab usually
$_lang['commerce.properties'] = 'Tulajdonságok';
$_lang['commerce.customer'] = 'Vásárló';
$_lang['commerce.status'] = 'Állapot';
$_lang['commerce.sku'] = 'SKU';
$_lang['commerce.name'] = 'Név';
$_lang['commerce.description'] = 'Leírás';
$_lang['commerce.price'] = 'Ár';
$_lang['commerce.price_cents'] = 'Ár (fillérben vagy centben)';
$_lang['commerce.price_percentage'] = 'Ár (százalékban)';
$_lang['commerce.price_type.simple'] = 'Ár';
$_lang['commerce.price_type.sale'] = 'Akciós Ár';
$_lang['commerce.price_type.percentage_sale'] = 'Százalékos Akciós Ár';
$_lang['commerce.price_type.quantity'] = 'Csomag Ár';
$_lang['commerce.price_type.user'] = 'Felhasználói Ár';
$_lang['commerce.price_type.usergroup'] = 'Felhasználó csoport Ár';
$_lang['commerce.price_type_field.amount'] = 'Ár';
$_lang['commerce.price_type_field.discount'] = 'Százalékos Leárazás';
$_lang['commerce.price_type_field.from'] = 'Kezdete';
$_lang['commerce.price_type_field.until'] = 'Vége';
$_lang['commerce.price_type_field.min'] = 'Legalább';
$_lang['commerce.price_type_field.max'] = 'Legfeljebb';
$_lang['commerce.price_type_field.user'] = 'Felhasználónév';
$_lang['commerce.price_type_field.usergroup'] = 'Felhasználó csoport';
$_lang['commerce.free'] = 'Ingyenes';
$_lang['commerce.image'] = 'Kép';
$_lang['commerce.image.description'] = 'A termék elsődleges képe, amely a vásárlás során megjelenik. A katalógusban további média is megadható.';
$_lang['commerce.image.select'] = 'Kiválasztás'; // This opens the MODX browser
$_lang['commerce.image.url'] = 'URL bevitele'; // This prompts the user to enter an image url
$_lang['commerce.image.url.prompt'] = 'Kérjük, írja be (vagy illessze be) a használni kívánt kép URL-jét! A kép lehet lokális vagy távoli.'; // This prompts the user to enter an image url
$_lang['commerce.stock'] = 'Készleten';
$_lang['commerce.stock_infinite'] = 'Végtelen Készlet?';
$_lang['commerce.stock_infinite.desc'] = 'Ha be van kapcsolva, ez a termék mindig elérhető és a készletkezelés nem történik meg.';
$_lang['commerce.in_stock'] = '[[+num]] készleten';
$_lang['commerce.out_of_stock'] = 'nincs készleten';
$_lang['commerce.link'] = 'Link'; // as in URL
$_lang['commerce.comment'] = 'Megjegyzés';
$_lang['commerce.barcode'] = 'Vonalkód';
$_lang['commerce.total_sold'] = 'Összesen eladott';
$_lang['commerce.quantity'] = 'Mennyiség';
$_lang['commerce.subtotal'] = 'Részösszeg';
$_lang['commerce.total_and_due'] = 'Összesen (Fizetendő)';
$_lang['commerce.total_tax'] = 'Összes Adó';
$_lang['commerce.total_shipping'] = 'Összes Szállítás';
$_lang['commerce.total'] = 'Összesen';
$_lang['commerce.taxes'] = 'Adók';
$_lang['commerce.tax_included'] = 'Adótartalom';
$_lang['commerce.tax_detail_incl'] = '[[+total_taxed_amount_formatted]] [[+percentage_formatted]]-a ';
$_lang['commerce.tax_detail_excl'] = '[[+percentage_formatted]] a [[+total_taxed_amount_formatted]] felett';
$_lang['commerce.billing'] = 'Számlázás';
$_lang['commerce.shipping'] = 'Szállítás';
$_lang['commerce.shipping_method'] = 'Szállítási mód';
$_lang['commerce.allowed_shipping_methods'] = 'Elérhető Szállítási Módok';
$_lang['commerce.allowed_shipping_methods_desc'] = 'Restrict using this payment method to specific shipping methods by selecting them in this list. The payment method will not be available for other shipping methods once at least one option is selected. Leave empty to always allow this payment method.';
$_lang['commerce.total_before_tax'] = 'Összeg adózás előtt';
$_lang['commerce.before_tax'] = 'Adózás előtt';
$_lang['commerce.total_ex_tax'] = 'Összeg adók nélkül';
$_lang['commerce.ex_tax'] = 'Adók nélkül';
$_lang['commerce.total_due'] = 'Teljes fizetendő';
$_lang['commerce.total_quantity'] = 'Teljes mennyiség';
$_lang['commerce.search_by_id'] = 'Keresés ID alapján';
$_lang['commerce.search_by_sku'] = 'Keresés SKU vagy vonalkód alapján';
$_lang['commerce.search_by_name'] = 'Keresés név alapján';
$_lang['commerce.search_by_address'] = 'Keresés vevő/cím alapján';
$_lang['commerce.search_by_delivery_type'] = 'Szűrés szállítási mód szerint';
$_lang['commerce.parent'] = 'Szülő';
$_lang['commerce.active'] = 'Aktív';
$_lang['commerce.active_currency'] = 'Termék árazáshoz használt';
$_lang['commerce.active_currency.description'] = 'When enabled, you can set pricing in this currency when editing products. ';
$_lang['commerce.inactive'] = 'Inaktív';
$_lang['commerce.used_for'] = 'Used for';
$_lang['commerce.orders_between'] = 'Rendelésekhez engedélyezett';
$_lang['commerce.and_up'] = 'és felette';
$_lang['commerce.up_to'] = 'legfeljebb'; // e.g. "_up to_ 5 items in order", maximum
$_lang['commerce.on_specific_products'] = 'megadott termékek esetén'; // used on discounts/coupons that only apply to specific products
$_lang['commerce.in_contexts'] = 'in context'; // followed by comma separated name of contexts
$_lang['commerce.minimum_order_total'] = 'Min. rendelési összeg';
$_lang['commerce.maximum_order_total'] = 'Max. rendelési összeg';
$_lang['commerce.minimum_order_items'] = 'Min. rendelhető darabszám';
$_lang['commerce.maximum_order_items'] = 'Max. rendelhető darabszám';
$_lang['commerce.enabled_in'] = 'Engedélyezve a következőben';
$_lang['commerce.enabled_in_live'] = 'Engedélyezve éles módban';
$_lang['commerce.enabled_in_test'] = 'Engedélyezve teszt módban';
$_lang['commerce.allowed_contexts'] = 'Allowed in contexts';
$_lang['commerce.allowed_contexts.desc'] = 'Leave empty to allow in all contexts. When restricting to the "mgr" context, it is only available to be used from the dashboard.';
$_lang['commerce.sortorder'] = 'Rendelés';
$_lang['commerce.discount'] = 'Kedvezmény';
$_lang['commerce.discounts'] = 'Kedvezmények';
$_lang['commerce.method'] = 'Metódus';
$_lang['commerce.method_not_available'] = 'Metódus nem elérhető';
$_lang['commerce.reference'] = 'Referencia';
$_lang['commerce.reference_incr'] = 'Referencia növekmény';
$_lang['commerce.order_is_draft'] = 'Piszkozat'; // Shown when looking at the order grid for drafts that don't have a reference (order number) yet
$_lang['commerce.amount'] = 'Összeg';
$_lang['commerce.fee'] = 'Díj';
$_lang['commerce.item'] = 'Rendelés Cikk';
$_lang['commerce.items'] = 'Rendelés Cikkek';
$_lang['commerce.items_in_order'] = 'cikk a rendelésben';
$_lang['commerce.id'] = 'ID';
$_lang['commerce.order_id'] = 'Rendelés ID';
$_lang['commerce.customer_summary'] = 'Vásárló';
$_lang['commerce.date'] = 'Dátum';
$_lang['commerce.created_on'] = 'Létrehozva';
$_lang['commerce.received_on'] = 'Érkezett';
$_lang['commerce.last_updated_on'] = 'Utoljára módosítva';
$_lang['commerce.created_by'] = 'Létrehozó';
$_lang['commerce.last_updated_by'] = 'Utolsó módosító';
$_lang['commerce.completed_on'] = 'Befejeződött';
$_lang['commerce.availability'] = 'Elérhetőség';
$_lang['commerce.user'] = 'Felhasználó';
$_lang['commerce.class_key'] = 'Típus';
$_lang['commerce.class_key.description'] = 'The type determines behaviour for the object. Different types may have different configuration, which will appear when you\'ve saved the object and the form reloaded.';
$_lang['commerce.object_saved'] = 'Elmentve!';
$_lang['commerce.object_deleted'] = 'A bejegyzés törlésre került!';
$_lang['commerce.object_error_saving'] = 'Could not save the object. Additional information may be found in the MODX Error Log.';
$_lang['commerce.object_error_deleting'] = 'Could not delete the record. Additional information may be found in the MODX Error Log.';
$_lang['commerce.module_error'] = 'Modul hiba';
$_lang['commerce.module_error.desc'] = '<p><b><i class="red icon icon-warning" aria-label="Warning"></i> Important: The last time this module was initialised, it caused an error.</b> This may indicate the module is not compatible with the current version of Commerce, or that it is not properly registered. It may also be a bug.  The module may not be compatible with the installed version of Commerce, or contains a bug. Because of the error, the module may not be working as expected.</p>
<pre><code>[[+error]]</code></pre>
<br>
<p>More information, including a trace, is available in the error log.</p>';
$_lang['commerce.close'] = 'Bezárás'; // used for buttons to close modal windows
$_lang['commerce.save'] = 'Mentés'; // used for buttons to submit forms or modal windows
$_lang['commerce.delete'] = 'Törlés'; // used for the submit button on delete forms
$_lang['commerce.delete_hard_message'] = 'This will completely delete the record from your database. It cannot be restored.';
$_lang['commerce.delete_soft_message'] = 'This will archive the record. This means it will still be available for reporting and historical purposes, but it will no longer be visible in the dashboard. It cannot be restored from the dashboard.';
$_lang['commerce.none_yet'] = 'Még nincs egy se.'; // Shown when there are no results. For example in the statuses grid if there are no status changes assigned to a status yet.
$_lang['commerce.removed'] = 'Eltávolítva';
$_lang['commerce.removed_on'] = 'Eltávolítva';
$_lang['commerce.removed_by'] = 'Eltávolította';
$_lang['commerce.item_not_found'] = 'The requested item could not be found.';
$_lang['commerce.email_note'] = 'Email megjegyzés';
$_lang['commerce.shown_to_customer'] = 'This is shown to the customer during the checkout.';
$_lang['commerce.sent_in_email'] = 'This is included in the email sent to the customer after completing their order, and can include method-specific instructions or thank you messages. It is processed as a Twig template with access to all order information.';
$_lang['commerce.percentage_description'] = 'Százalék legfeljebb 4 tizedesjegyig (pl.: 2.5 ha a díj 2,5%)';
$_lang['commerce.paid'] = 'Fizetve';
$_lang['commerce.unpaid'] = 'Fizetetlen';
$_lang['commerce.pending'] = 'Folyamatban';
$_lang['commerce.pending_refund'] = 'Visszatérítés folyamatban';
$_lang['commerce.is_expected_address'] = 'This is an unconfirmed address, based on geolocation or previous orders. It may be incorrect.';
$_lang['commerce.no_address_yet'] = 'Még nincsen vásárló információ.';
$_lang['commerce.order_details'] = 'Rendelés részletek';
$_lang['commerce.context'] = 'Context';
$_lang['commerce.view_calculation'] = 'Kalkuláció megtekintése';
$_lang['commerce.shipment_empty'] = 'Ebben a szállítmányban nincsenek termékek';
$_lang['commerce.translation_placeholder'] = 'Enter your ([[+lang]]) translation here...';

// Generic grid
$_lang['commerce.grid.no_results'] = 'Nincs találat.';
$_lang['commerce.grid.no_results.orders'] = 'Nem található rendelés. Próbáljon más keresőkifejezést vagy más állapotszűrőt.';
$_lang['commerce.limit'] = 'Limit';
$_lang['commerce.actions'] = 'Műveletek'; // Shown as a menu button on grids
$_lang['commerce.page'] = 'ldal';
$_lang['commerce.apply_filter'] = 'Szűrő alkalmazása';
$_lang['commerce.sort_by'] = 'Kattintson a [[+name]] szerinti rendezéshez';
$_lang['commerce.sort_asc'] = 'Eredmények rendezése növekvő sorrendben';
$_lang['commerce.sort_desc'] = 'Eredmények rendezése csökkenő sorrendben';

// Order-related actions / menus
$_lang['commerce.orders'] = 'Rendelések';
$_lang['commerce.order_header'] = 'Rendelés #[[+id]]';
$_lang['commerce.order_header_ref'] = 'Rendelés [[+reference]]';
$_lang['commerce.order.view_details'] = 'Részletek megtekintése';
$_lang['commerce.order.quick_view_details'] = 'Részletek gyors nézete';
$_lang['commerce.order.item_count'] = '[[+quantity]]&nbsp;cikk';
$_lang['commerce.order.plus_x_items'] = 'És további [[+quantity]] cikk'; // Used in the dashboard when not all items are shown in the summary
$_lang['commerce.order.overview'] = 'Áttekintés';
$_lang['commerce.order.messages'] = 'Üzenetek';
$_lang['commerce.order.messages_title'] = 'Rendelés #[[+id]] üzenetei';
$_lang['commerce.order.send_message'] = 'Üzenet küldése';
$_lang['commerce.order.edit_message'] = 'Üzenet szerkesztése';
$_lang['commerce.order_summary'] = 'Rendelés összesítő';
$_lang['commerce.order'] = 'Rendelés';
$_lang['commerce.order.create'] = 'Create Order';
$_lang['commerce.order.create.status.description'] = 'Select a status for the order. Orders can only be created with a status in the Draft state.';
$_lang['commerce.order.create.currency.description'] = 'Select a currency for the order. If the preferred currency isn\'t listed, ensure it\'s "Enabled for product pricing" in the configuration tab.';
$_lang['commerce.order.create.user.description'] = 'Select a user to be the customer for the order.';

$_lang['commerce.order_date'] = 'Rendelés dátuma';
$_lang['commerce.order_title'] = 'Rendelés #[[+id]]';
$_lang['commerce.status_updated_on'] = 'Állapot frissítve';
$_lang['commerce.status_updated_by'] = 'Állapot frissítője';
$_lang['commerce.menu.orders_draft'] = 'Piszkozat';
$_lang['commerce.menu.orders_processing'] = 'Feldolgozás';
$_lang['commerce.menu.orders_completed'] = 'Befejezett';
$_lang['commerce.menu.orders_cancelled'] = 'Lemondott';
$_lang['commerce.menu.orders_unknown'] = 'Ismeretlen';

// Order logs
$_lang['commerce.order.log'] = 'Napló';
$_lang['commerce.order.log_title'] = 'Rendelés #[[+id]] naplója';
$_lang['commerce.log.public'] = 'Publikus?';
$_lang['commerce.log.message'] = 'Napló bejegyzés';
$_lang['commerce.log.action_by'] = 'Végrehajtó';

// Order messages
$_lang['commerce.recipient'] = 'Címzett';
$_lang['commerce.recipient.description'] = 'Who to send the email to. Multiple recipients are supported by separating the email addresses with a comma. When you leave this empty, it will use the email provided on the customer billing address.';
$_lang['commerce.bcc'] = 'Titkos másolat';
$_lang['commerce.bcc.description'] = 'Additional email addresses to receive a blank copy of the email. Multiple recipients are supported by separating the email addresses with a comma.';
$_lang['commerce.from'] = 'Feladó';
$_lang['commerce.sent'] = 'Címzett';
$_lang['commerce.message_key'] = 'Message Key';
$_lang['commerce.message_key.description'] = 'Optional: Set a unique key here for this type of message. This allows modules that modify emails to recognise which is being sent.';
$_lang['commerce.attach_invoice'] = 'Számla csatolása';
$_lang['commerce.attach_invoice.description'] = 'When enabled, PDF invoice generation is set up properly, and an invoice has been created *before* this message is sent, the invoice will be attached.';
$_lang['commerce.send_async'] = 'Send Asynchronously';
$_lang['commerce.send_async.description'] = 'When enabled, the email will be sent through the Commerce Scheduler in a separate background process. This is recommended for emails triggered by the checkout to avoid a performance penalty. Because the scheduler (cron job) only triggers once a minute, it will take up to a minute longer for emails to arrive when sent. When disabled, or if the scheduler is not configured properly, emails will still be sent synchronously.';
$_lang['commerce.message_was_sent'] = 'Üzenet elküldve!';
$_lang['commerce.message_error_sending'] = 'There was an error sending the message. Please check your error log for details.';
$_lang['commerce.message_not_found'] = 'Az üzenet nem található vagy már elküldésre került.';
$_lang['commerce.content'] = 'Tartalom';
$_lang['commerce.content_description'] = 'The Twig template to use for generating the content. Please refer to the documentation for detailed information on the available data and structures. To include templates from a file, use the extends tag like this: {% extends "path/to/template.twig" %} ';
$_lang['commerce.create_message'] = 'Üzenet létrehozása';
$_lang['commerce.view_message_content'] = 'Üzenet megtekintése';
$_lang['commerce.message_not_sent'] = '<em>Nem elküldött</em>';
$_lang['commerce.message.send_now'] = 'Üzenet azonnali elküldése';
$_lang['commerce.message.send_now.description'] = 'Uncheck to store the message as a draft, so it can be manually sent at a later time.';
$_lang['commerce.email.subject'] = 'Tárgy';
$_lang['commerce.email.settings'] = 'Email beállítások';
$_lang['commerce.email.settings_description'] = 'When the status change action is executed, a new email message will be scheduled and sent via Order Messages. <a href="https://docs.modmore.com/en/Commerce/v1/Statuses/Email_Action.html" target="_blank">Read more about the Email Action</a>';
$_lang['commerce.comOrderEmailMessage'] = 'Email üzenet';
$_lang['commerce.send_comOrderEmailMessage'] = 'Email üzenet létrehozása';
$_lang['commerce.comOrderInternalMessage'] = 'Belső megjegyzés';
$_lang['commerce.send_comOrderInternalMessage'] = 'Belső megjegyzés létrehozása';
$_lang['commerce.email.order_rcvd.header'] = 'Köszönjük a megrendelését!';
$_lang['commerce.email.order_rcvd.subject'] = 'Köszönjük a [[+name]] rendelését (Megrendelés [[+id]])';
$_lang['commerce.email.order_rcvd.preheader'] = 'Megkaptuk a [[+name]] részére küldött rendelését a [[+id]] azonosítóval.';
$_lang['commerce.email.order_rcvd.hello'] = 'Üdvözöljük [[+name]],';
$_lang['commerce.email.order_rcvd.received'] = 'Megkaptuk a [[+name]] részére küldött rendelését a <b>[[+id]]</b> azonosítóval. A rendelés összesítője alább látható.';
$_lang['commerce.email.order_rcvd.footnote'] = 'Email-ben értesítjük, amint a rendelés feladásra kerül.';

$_lang['commerce.email.order_rcvdmerch.header'] = 'Új rendelés [[+id]], [[+name]] részéről';
$_lang['commerce.email.order_rcvdmerch.subject'] = 'Új rendelés [[+id]] a [[+site_name]] oldalon [[+name]] részéről';
$_lang['commerce.email.order_rcvdmerch.preheader'] = 'Új rendelés érkezett a [[+site_name]] oldalon [[+name]] részéről';
$_lang['commerce.email.order_rcvdmerch.received'] = '[[+name]] új rendelést adott le a [[+site_name]] oldalon [[+total]] értékben. A rendelés részletei alább találhatók.';
$_lang['commerce.email.order_rcvdmerch.view_order_in_manager'] = 'Ezen rendelés megtekintése és kezelése a vezérlőpultban.';

$_lang['commerce.email.order_created.header'] = 'A new order has been created for you.';
$_lang['commerce.email.order_created.subject'] = 'New Order Created - Confirmation and Payment Requested';
$_lang['commerce.email.order_created.preheader'] = 'New Order Created - Payment Requested';
$_lang['commerce.email.order_created.hello'] = 'Hi [[+name]],';
$_lang['commerce.email.order_created.request_payment'] = 'The order details are included below. After confirming that everything is correct, you can <a href="[[+payment_url]]" target="_blank" rel="noopener">pay for the order</a>.';

$_lang['commerce.email.shipping.subject'] = 'A [[+name]] megrendelése úton van! ([[+id]])';
$_lang['commerce.email.shipping.preheader'] = 'A [[+name]] megrendelése összeállításra került és készen áll a postázásra.';
$_lang['commerce.email.shipping.header'] = 'A megrendelése úton van!';
$_lang['commerce.email.shipping.hello'] = 'Üdvözöljük [[+name]],';
$_lang['commerce.email.shipping.onitsway'] = 'A <b>[[+id]]</b> azonosítójú rendelés úton van. Összekészítettük és hamarosan átadjuk a kiszállítást végző szolgáltatónak.';
$_lang['commerce.email.shipping.tracking_reference'] = 'Nyomkövetési azonosító: [[+reference]]';
$_lang['commerce.email.shipping.tracking_link'] = 'Megrendelés nyomon-követése';
$_lang['commerce.email.shipping.footnote'] = 'Amennyiben elégedetlen a vásárlásával, kérjük, lépjen kapcsolatba a vevőszolgálattal, hogy segíthessünk!';

$_lang['commerce.send_comOrderTemplatedEmailMessage'] = 'Formázott Email üzenet létrehozása';
$_lang['commerce.comOrderTemplatedEmailMessage'] = 'Formázott Email üzenet';
$_lang['commerce.templatedmessage.content_description'] = 'The content for the email. This will automatically be wrapped inside your email template. Linebreaks and links are automatically converted.';
$_lang['commerce.templatedmessage.markdown'] = '\'Markdown\' formátum használata';
$_lang['commerce.templatedmessage.markdown_tips'] = '<p>For advanced formatting, you may use Markdown syntax in the message content. Markdown lets you use special characters to apply formatting.</p>
<ul class="c ui list">
    <li>For <em>italic text</em>, wrap the text with underscores: <code>_my text_</code></li>
    <li>For <b>bold text</b>, wrap the text with asterix: <code>*bold text*</code></li>
    <li>For <a href="#">links</a>, you can either include the link which is automatically made clickable, or you can use the advanced syntax to set the link text: <code style="white-space: nowrap">[link text](https://page.to/link/to)</code></li>
</ul>
<p><a href="https://www.markdownguide.org/basic-syntax/" target="_blank" rel="noopener">Learn more about Markdown syntax</a></p>';

// Products
$_lang['commerce.product'] = 'Termék';
$_lang['commerce.product_title'] = 'Termék [[+sku]]';
$_lang['commerce.product.order_items'] = 'Megrendelések ehhez a termékhez';
$_lang['commerce.product.overview'] = 'Áttekintés';
$_lang['commerce.products'] = 'Termékek';
$_lang['commerce.all_products'] = 'Minden termék';
$_lang['commerce.bundle_products'] = 'Csomagok';
$_lang['commerce.product_summary'] = 'Termék összesítő';
$_lang['commerce.target'] = 'Cél';
$_lang['commerce.orderitem.add'] = 'Rendelt cikk hozzáadása';
$_lang['commerce.orderitem.edit'] = 'Rendelt cikk szerkesztése';
$_lang['commerce.orderitem.delete'] = 'Rendelt cikk eltávolítása';
$_lang['commerce.orderitem.unlink_warning'] = 'Unlinking Product';
$_lang['commerce.orderitem.unlink_warning_desc'] = 'This order item is currently linked to a product. Editing this form directly will unlink it.';
$_lang['commerce.product.add'] = 'Termék hozzáadása';
$_lang['commerce.product.edit'] = 'Termék szerkesztése';
$_lang['commerce.product.update'] = 'Update Product';
$_lang['commerce.product.duplicate'] = 'Termék duplikálása';
$_lang['commerce.product.duplicate_failed'] = 'An error occurred trying to duplicate the original product.';
$_lang['commerce.product.view_details'] = 'Termék részleteinek megtekintése';
$_lang['commerce.product.view'] = 'Termék megtekintése';
$_lang['commerce.product.select'] = 'Termék kiválasztása';
$_lang['commerce.product.edit_in_catalog'] = 'Szerkesztés a katalógusban';
$_lang['commerce.product.sold_count'] = '[[+quantity]]&nbsp;cikk';
$_lang['commerce.product.delete'] = 'Termék törlése';
$_lang['commerce.product.delete_named'] = '"[[+name]]" termék törlése ([[+sku]], #[[+id]])';
$_lang['commerce.product.not_found'] = 'The requested product could not be found.';
$_lang['commerce.resourceproduct.target'] = 'Erőforrás azonosító';
$_lang['commerce.resourceproduct.target_desc'] = 'The ID of the Resource object that this product retrieves its information from. The product SKU, Name, Description and Price are automatically retrieved when the product is added to the cart, or the product record is saved.';
$_lang['commerce.comProduct'] = 'Termék';
$_lang['commerce.add_comProduct'] = 'Termék hozzáadása';
$_lang['commerce.comResourceProduct'] = 'Erőforrás termék';
$_lang['commerce.add_comResourceProduct'] = 'Erőforrás termék hozzáadása';
$_lang['commerce.comProductBundle'] = 'Termék csomag';
$_lang['commerce.add_comProductBundle'] = 'Termék csomag hozzáadása';
$_lang['commerce.comProductMatrixProduct'] = 'Termék egy termék mátrixban';

// Dashboard
$_lang['commerce.dashboard'] = 'Vezérlőpult';
$_lang['commerce.last_5_orders'] = 'Utolsó 5 megrendelés';
$_lang['commerce.top_5_products'] = 'Legjobb 5 megrendelés';

// Payment methods
$_lang['commerce.payment_method'] = 'Fizetési mód';
$_lang['commerce.add_payment_method'] = 'Fizetési mód hozzáadása';
$_lang['commerce.new_payment_method'] = 'Új fizetési mód';
$_lang['commerce.edit_payment_method'] = 'Fizetési mód szerkesztése';
$_lang['commerce.delete_payment_method'] = 'Fizetési mód törlése';
$_lang['commerce.delete_payment_method_named'] = '"[[+name]]" fizetési mód törlése (#[[+id]])';
$_lang['commerce.comPaymentMethod'] = 'Általános fizetési mód';
$_lang['commerce.gateway'] = 'Átjáró';
$_lang['commerce.paid_with'] = 'Fizetve a következővel';
$_lang['commerce.class'] = 'Osztály';

// Statuses
$_lang['commerce.color'] = 'Szín';
$_lang['commerce.add_status'] = 'Állapot hozzáadása';
$_lang['commerce.edit_status'] = 'Állapot szerkesztése';
$_lang['commerce.new_status'] = 'Új állapot';
$_lang['commerce.delete_status'] = 'Állapot törlése';
$_lang['commerce.delete_status_named'] = '"[[+name]]" állapot törlése (#[[+id]])';
$_lang['commerce.state'] = 'Rendelés állapota';
$_lang['commerce.state_new'] = 'Piszkozat';
$_lang['commerce.state_draft'] = 'Piszkozat';
$_lang['commerce.state_processing'] = 'Feldolgozás alatt';
$_lang['commerce.state_completed'] = 'Befejezett';
$_lang['commerce.state_cancelled'] = 'Lemondott';
$_lang['commerce.state_refunded'] = 'Visszatérített';
$_lang['commerce.status_label'] = 'Állapot címke';
$_lang['commerce.status_set_default_draft'] = 'Beállítás új rendelés állapot gyanánt';
$_lang['commerce.status_set_default_draft.wrong_state'] = 'The provided status is not set to the draft state.';
$_lang['commerce.status_set_default_draft.updated'] = 'Status <b>[[+status]]</b> is now set as the default draft status. New orders created during the checkout will now hold this status until payment is received.';
$_lang['commerce.status_is_default_draft'] = 'Used for new customer orders';
$_lang['commerce.status_change_is_paid_default'] = 'Processed when a customer completes an order';
$_lang['commerce.set_paid_change'] = 'Use when a customer completes an order';
$_lang['commerce.set_paid_change.wrong_source'] = 'Could not set the default status change for paid orders, because the provided status change does not originate from the new order status.';
$_lang['commerce.set_paid_change.updated'] = 'Updated the default paid status change to <b>[[+change]]</b>. When new orders are paid, this status change will be executed.';
// Status
$_lang['commerce.status_not_found'] = 'Állapot nem található.';
$_lang['commerce.status.name_description'] = 'Name shown in the merchant dashboard and to the customer.';
$_lang['commerce.status.color_description'] = 'The color this status will show up as in the merchant dashboard. Specify a hexadecimal color code, such as #DDD or #ff9900.';
$_lang['commerce.status.color_error'] = 'The color should be in hexadecimal format.';
$_lang['commerce.status.state_description'] = 'The state determines the type of order, which affects the possible changes and actions that can be performed on it. For most statuses, this will need to be Processing or Completed.';
// Status Change
$_lang['commerce.statuschange'] = 'Állapot változás';
$_lang['commerce.statuschanges'] = 'Állapot változások';
$_lang['commerce.change_not_found'] = 'Állapot változás nem található.';
$_lang['commerce.change_status'] = 'Állapot változtatása:';
$_lang['commerce.status_changed'] = 'The order status has been updated from [[+from]] to [[+to]].';
$_lang['commerce.status_not_changed_error'] = 'Uh oh, something went wrong changing the order status.';
$_lang['commerce.statuschange.notavailable'] = 'The requested status change was not found, or is not available for this order. Perhaps the order status was already updated.';
$_lang['commerce.status.add_change'] = 'Állapot változás hozzáadása';
$_lang['commerce.statuschange.manage'] = 'Állapot változások és műveletek kezelése';
$_lang['commerce.statuschange.edit'] = 'Állapot változás módosítása';
$_lang['commerce.statuschange.delete'] = 'Állapot változás törlése';
$_lang['commerce.delete_statuschange_named'] = '"[[+name]]" állapot változás törlése (#[[+id]])';
$_lang['commerce.status.add_change_title'] = 'Állapot változás hozzáadása [[+source]] forrásból';
$_lang['commerce.statuschange.name_description'] = 'The name is shown in the merchant dashboard when viewing an order that is in the source status.';
$_lang['commerce.statuschange.target'] = 'Cél állapot';
$_lang['commerce.statuschange.target_description'] = 'When the status change and its actions have been executed, this is the status the order will be placed in.';
$_lang['commerce.statuschange.source'] = 'Forrás állapot';
$_lang['commerce.statuschange.source_description'] = 'The initial status that you can fire this status change from.';
$_lang['commerce.statuschangeaction'] = 'Állapot váltási művelet';
$_lang['commerce.statuschangeactions'] = 'Állapot váltási műveletek';
$_lang['commerce.statuschangeaction.add'] = 'Állapot váltási művelet hozzáadása';
$_lang['commerce.statuschangeaction.edit'] = 'Állapot váltási művelet szerkesztése';
$_lang['commerce.statuschangeaction.delete'] = 'Állapot váltási művelet törlése';
$_lang['commerce.delete_statuschangeaction_named'] = '"[[+name]]" állapot váltási művelet törlése (#[[+id]])';
$_lang['commerce.comStatusChangeActionEmail'] = 'Egy Email küldése';
$_lang['commerce.add_comStatusChangeActionEmail'] = 'Egy Email küldése';
$_lang['commerce.comStatusChangeActionEvent'] = 'Esemény indítása';
$_lang['commerce.event_name'] = 'Esemény neve';
$_lang['commerce.event_name.description'] = 'The string representation (constants not supported) for the event to fire. This should be sufficiently unique and should NOT be a core event to ensure modules work as expected.';
$_lang['commerce.add_comStatusChangeActionEvent'] = 'Esemény indítási művelet hozzáadása';
$_lang['commerce.comStatusChangeActionInvoice'] = 'PDF számla készítése';
$_lang['commerce.add_comStatusChangeActionInvoice'] = 'PDF számla készítése';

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
$_lang['commerce.tax'] = 'Adó';
$_lang['commerce.vat'] = 'ÁFA';
$_lang['commerce.tax_collected'] = 'Begyűjtött adó';
$_lang['commerce.tax_rate'] = 'Adó mértéke';
$_lang['commerce.tax_rate_key'] = 'Mérték kulcs';
$_lang['commerce.tax_rate_percentage'] = 'Százalék';
$_lang['commerce.tax_rates'] = 'Adó mértékek';
$_lang['commerce.tax_rates_intro'] = 'Modules are primarily responsible for the different Tax Rates used in Commerce. They manage their own tax rates and when to apply them. This section serves as a way to view the tax rates and their internal keys.';
$_lang['commerce.add_tax_rate'] = 'Adó mérték hozzáadása';
$_lang['commerce.edit_tax_rate'] = 'Adó mérték szerkesztése';
$_lang['commerce.taxed_amount'] = 'Adózott érték'; // The amount that the tax was calculated over, i.e. the base amount
$_lang['commerce.tax_amount'] = 'Adó összeg'; // The amount of tax collected
$_lang['commerce.percentage'] = 'Százalék';
$_lang['commerce.is_inclusive'] = 'Adót tartalmazza'; // Boolean yes/no if the tax was added on top of the base amount, or if it was calculated as a part of it

$_lang['commerce.tax_group'] = 'Adó csoport'; // Tax groups are a type of tax category. They are assigned to a product, and contain Tax Rules that dynamically determine the tax rate to be charged.
$_lang['commerce.tax_groups'] = 'Adó csoportok';
$_lang['commerce.number_of_rules'] = 'Szabályok száma'; // the count of tax rules assigned to a tax group
$_lang['commerce.add_tax_group'] = 'Adó csoport hozzáadása';
$_lang['commerce.edit_tax_group'] = 'Adó csoport szerkesztése';
$_lang['commerce.delete_tax_group'] = 'Adó csoport törlése';
$_lang['commerce.delete_tax_group_named'] = '"[[+name]]" adó csoport törlése (#[[+id]])';
$_lang['commerce.set_default_tax_group'] = 'Megjelölés alapértelmezett adó csoportnak';
$_lang['commerce.set_default_tax_group.updated'] = 'The default tax group has been set to [[+tax_group]]!';
$_lang['commerce.tax_group_not_found'] = 'The requested Tax Group could not be found.';
$_lang['commerce.manage_tax_rules'] = 'Adószabályok kezelése';
$_lang['commerce.tax_rules'] = 'Adószabályok';
$_lang['commerce.priority'] = 'Prioritás';
$_lang['commerce.condition'] = 'Feltétel';
$_lang['commerce.condition_field'] = 'Mező neve';
$_lang['commerce.condition_value'] = 'Érték';
$_lang['commerce.conditions'] = 'Feltételek';
$_lang['commerce.conditions.desc'] = 'The conditions for this rule to be used. All listed conditions must be true, or the next rule will be used instead. For the field name, you can optionally prefix with "shipping_address.", "billing_address.", or "order." to target specific data. You can also target custom properties with a "properties." prefix, and combine them like "shipping_address.properties.". Custom order fields can be accessed with a "order_field." prefix. Without any prefixes, the condition will first check for a matching field in the order, then the billing address, and finally the expected address.';
$_lang['commerce.rate_provider'] = 'Mérték szolgáltató'; // The Rate Provider is an entity that handles determining the actual tax rate. Each rule in a group is assigned to a tax provider, such as EU VAT, TaxJar or Manual. While the tax rules determine when a rate provider is called (and with what options), the rate provider is the place where the actual tax percentage is determined.
$_lang['commerce.rate_provider_options'] = 'Mérték szolgáltató beállítások';
$_lang['commerce.rate_provider.manual'] = 'Kézi adó mérték';
$_lang['commerce.rate_provider.euvat'] = 'Európai Uniós ÁFA mértékek';
$_lang['commerce.rate_provider.taxjar'] = 'Egyesült Államok értékesítési adói (forrás: TaxJar)';
$_lang['commerce.add_tax_rule'] = 'Adó szabály hozzáadása';
$_lang['commerce.edit_tax_rule'] = 'Adó szabály szerkesztése';
$_lang['commerce.delete_tax_rule'] = 'Adó szabály törlése';
$_lang['commerce.delete_tax_rule_named'] = 'Adó szabály #[[+id]] törlése';

$_lang['commerce.condition.always'] = 'Mindig';
$_lang['commerce.condition.never'] = 'Soha';
$_lang['commerce.condition.equals'] = 'egyenlő';
$_lang['commerce.condition.not_equals'] = 'nem egyenlő';
$_lang['commerce.condition.in'] = 'tartalmazott';
$_lang['commerce.condition.not_in'] = 'nem tartalmazott';
$_lang['commerce.condition.empty'] = 'üres';
$_lang['commerce.condition.not_empty'] = 'nem üres';
$_lang['commerce.condition.greater_than'] = 'nagyobb mint';
$_lang['commerce.condition.less_than'] = 'kisebb mint';
$_lang['commerce.condition.in_european_union'] = 'az Európai Unióban található';
$_lang['commerce.condition.not_in_european_union'] = 'nem az Európai Unióban található';

// Transactions
$_lang['commerce.manual_transaction'] = 'Kézi tranzakció';
$_lang['commerce.add_manual_transaction'] = 'Kézi tranzakció hozzáadása';
$_lang['commerce.add_manual_transaction.description'] = 'When creating a manual transaction, Commerce does not automatically transfer any money. Use this if you have refunded (part of) an order. The order status will not be automatically changed. The order payment status (refund due, paid, or unpaid) will be updated after creating or updating a transaction.';
$_lang['commerce.edit_transaction'] = 'Tranzakció szerkesztése';
$_lang['commerce.transaction'] = 'Tranzakció';
$_lang['commerce.transactions'] = 'Tranzakciók';
$_lang['commerce.transaction_status.0'] = 'Ismeretlen';
$_lang['commerce.transaction_status.1'] = 'Sikertelen';
$_lang['commerce.transaction_status.2'] = 'Lemondott';
$_lang['commerce.transaction_status.3'] = 'Új';
$_lang['commerce.transaction_status.4'] = 'Feldolgozás alatt';
$_lang['commerce.transaction_status.5'] = 'Befejezett';
$_lang['commerce.transaction_description'] = '[[+order]] megrendelés a [[+site_name]] oldalon';
$_lang['commerce.transaction_fee'] = 'Tranzakciós díj';
$_lang['commerce.view_transaction'] = 'Tranzakció részleteinek megtekintése';
$_lang['commerce.view_transaction_log'] = 'Tranzakciós napló megtekintése';
$_lang['commerce.transaction_gateway_information'] = 'Fizetési mód részletei';
$_lang['commerce.transactionlog.source'] = 'Forrás';
$_lang['commerce.transactionlog.source_checkout'] = 'Pénztár';
$_lang['commerce.transactionlog.source_webhook'] = 'Webhook';
$_lang['commerce.transactionlog.source_gateway'] = 'Átjáró';
$_lang['commerce.transactionlog.source_internal'] = 'Belső';
$_lang['commerce.transactionlog.source_dashboard'] = 'Vezérlőpult';

// Menus
$_lang['commerce.menu.configuration'] = 'Konfiguráció';
$_lang['commerce.menu.configuration_general'] = 'Általános';
$_lang['commerce.menu.configuration_statuses'] = 'Állapotok';
$_lang['commerce.menu.configuration_payment_methods'] = 'Fizetési módok';
$_lang['commerce.menu.configuration_shipping_methods'] = 'Szállítási módok';
$_lang['commerce.menu.configuration_modules'] = 'Modulok';
$_lang['commerce.menu.about'] = 'Commerce névjegye';
$_lang['commerce.menu.data_sharing'] = 'Adatmegosztás';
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
$_lang['commerce.about.l1'] = 'Commerce is a powerful MODX extra to help you sell online, developed by <a href="https://www.modmore.com/commerce/" target="_blank" rel="noopener">modmore</a> since 2015.';
$_lang['commerce.about.open_source_libraries'] = 'Nyílt forráskódú könyvtárak';
$_lang['commerce.about.open_source_libraries.intro'] = 'Commerce makes use of various open source libraries. We\'re very grateful to each and every maintainer and contributor for the work they do on their respective libraries, and for making them available for others to use. Below you\'ll find a list of currently installed PHP libraries with the specific version number, license, and a link to learn more if available.';
$_lang['commerce.about.open_source_libraries.others'] = 'Other libraries that are used in Commerce include:';

// Address fields
$_lang['commerce.address'] = 'Cím';
$_lang['commerce.address.name'] = 'Teljes név';
$_lang['commerce.address.fullname'] = 'Teljes név';
$_lang['commerce.address.firstname'] = 'Keresztnév';
$_lang['commerce.address.lastname'] = 'Vezetéknév';
$_lang['commerce.address.email'] = 'Email cím';
$_lang['commerce.address.company'] = 'Szervezet';
$_lang['commerce.address.address'] = 'Cím';
$_lang['commerce.address.address1'] = 'Cím';
$_lang['commerce.address.address2'] = 'Cím (második sora)';
$_lang['commerce.address.address3'] = 'Cím (harmadik sora)';
$_lang['commerce.address.zip'] = 'Irányítószám';
$_lang['commerce.address.city'] = 'Város';
$_lang['commerce.address.state'] = 'Állam';
$_lang['commerce.address.country'] = 'Ország';
$_lang['commerce.address.phone'] = 'Telefonszám';
$_lang['commerce.address.mobile'] = 'Mobil';
$_lang['commerce.address.optional'] = '(opcionális)';
$_lang['commerce.address.notes'] = 'Megjegyzések';
$_lang['commerce.country'] = 'Ország';
$_lang['commerce.countries'] = 'Országok';
$_lang['commerce.weight'] = 'Súly';
$_lang['commerce.weight_unit'] = 'Súly mértékegysége';
$_lang['commerce.weights'] = 'Súlyok';
$_lang['commerce.weight_from'] = 'Súly a következőtől';
$_lang['commerce.weight_until'] = 'Súly a következőig';
$_lang['commerce.min_weight'] = 'Minimum rendelési súly'; // The minimum weight for an order to have access to this shipping method
$_lang['commerce.max_weight'] = 'Maximum rendelési súly'; // The minimum weight for an order to have access to this shipping method

// Delivery types
$_lang['commerce.checkout_description'] = 'Pénztár leírás';
$_lang['commerce.checkout_description_description'] = 'A short description shown during the checkout when the customer is asked to provide a shipping method for products with this delivery type.';
$_lang['commerce.delivery'] = 'Szállítás';
$_lang['commerce.delivery_type'] = 'Szállítás típus';
$_lang['commerce.delivery_types'] = 'Szállítás típusok';
$_lang['commerce.set_default_delivery_type'] = 'Beállítás alapértelmezettként';
$_lang['commerce.set_default_delivery_type.updated'] = 'The default delivery type has been set to [[+delivery_type]]!';
$_lang['commerce.delivery_type_not_found'] = 'Could not find the requested delivery type';
$_lang['commerce.delivery_type.shipping_desc'] = 'Products and shipping methods are connected through the delivery type. The shipping method will be available to use on orders containing products with the same delivery type.';
$_lang['commerce.delivery_type.product_desc'] = 'Products and shipping methods are connected through the delivery type. Shipping methods related to the chosen delivery type will be available in the checkout.';
$_lang['commerce.delivery_types.add'] = 'Szállítás típus hozzáadása';
$_lang['commerce.delivery_types.edit'] = 'Szállítás típus szerkesztése';
$_lang['commerce.delivery_types.delete'] = 'Szállítás típus törlése';
$_lang['commerce.delivery_types.delete_named'] = '"[[+name]]" szállítás típus törlése (#[[+id]])';
$_lang['commerce.add_comDeliveryType'] = 'Általános szállítás típus hozzáadása';
$_lang['commerce.comDeliveryType'] = 'Általános szállítás típus';
$_lang['commerce.delivery_type.shipping_step'] = 'Szállítási lépés megjelenítése';
$_lang['commerce.delivery_type.shipping_step.description'] = 'For orders containing products with this delivery type set, should the shipping step be shown in the checkout? When you choose "required", the shipping step is always shown, with "never" it is always hidden and the cheapest matching shipping method is automatically selected, and "depends" will show the shipping step only if there are more than one shipping options available for the order.';
$_lang['commerce.delivery_type.shipping_step.required'] = 'Kötelező';
$_lang['commerce.delivery_type.shipping_step.depends'] = 'Depends';
$_lang['commerce.delivery_type.shipping_step.never'] = 'Soha';
// Shipping methods
$_lang['commerce.shippingmethods'] = 'Szállítási módok';
$_lang['commerce.shippingmethods.add'] = 'Szállítási mód hozzáadása';
$_lang['commerce.shippingmethods.edit'] = 'Szállítási mód szerkesztése';
$_lang['commerce.shippingmethods.delete'] = 'Szállítási mód törlése';
$_lang['commerce.shippingmethods.delete_named'] = '"[[+name]]" szállítási mód törlése (#[[+id]])';
$_lang['commerce.shippingmethods.name_description'] = 'The name of the shipping method as presented to the customer.';
$_lang['commerce.shippingmethods.description_description'] = 'An optional longer description that the customer gets to see when choosing the shipping method (depending on your checkout design).';
$_lang['commerce.shippingmethods.pricing'] = 'Árazás';
$_lang['commerce.shippingmethods.price_description'] = 'A fixed price-fee for the shipping method in cents.';
$_lang['commerce.shippingmethods.price_percentage_description'] = 'A percentage of the order total that should be charged for the shipping method. This is defined as a number with up to 4 decimals (e.g. 2.5 for a 2.5% fee).';
$_lang['commerce.shippingmethods.availability'] = 'Elérhetőség';
$_lang['commerce.shippingmethods.countries.description'] = 'List of comma separated country codes to enable the shipping method on.';
$_lang['commerce.comShippingMethod'] = 'Általános szállítási mód';
$_lang['commerce.add_comShippingMethod'] = 'Általános szállítási mód hozzáadása';
$_lang['commerce.comShippingMethodByCountry'] = 'Országfüggő szállítási mód';
$_lang['commerce.comShippingMethodByWeight'] = 'Súlyfüggő szállítási mód';
$_lang['commerce.add_comShippingMethodByWeight'] = 'Súlyfüggő szállítási mód hozzáadása';
$_lang['commerce.add_comShippingMethodByCountry'] = 'Országfüggő szállítási mód hozzáadása';

// Shipments
$_lang['commerce.shipments'] = 'Szállítmányok';
$_lang['commerce.shipment'] = 'Szállítmány';
$_lang['commerce.shipment.add'] = 'Szállítmányok hozzáadása';
$_lang['commerce.shipment.edit'] = 'Szállítmány szerkesztése';
$_lang['commerce.shipment.delete'] = 'Szállítmány törlése';
$_lang['commerce.shipment.still_in_use'] = 'The shipment still has items, so it cannot be deleted.';
$_lang['commerce.shipment.cant_edit'] = 'It\'s not possible to edit an order that has been archived or cancelled. Change the order to a different status, or create a new order instead.';
$_lang['commerce.tracking_reference'] = 'Nyomkövetési azonosító hozzáadása';
$_lang['commerce.shipment_type'] = 'Szállítmány típus';
$_lang['commerce.shipment_type.description'] = 'Extendable shipment types allow (automated) delivery or fulfilment processes. When a shipment type is assigned, additional configuration may become available on the associated delivery type, and/or products that use the delivery type.';
$_lang['commerce.comOrderShipment'] = 'Általános szállítmány';

// Editing address
$_lang['commerce.edit_address'] = 'Cím szerkesztése';
$_lang['commerce.add_address'] = '[[+type]] hozzáadása';
$_lang['commerce.address_type'] = 'Cím típus';

// Configuration checklist
$_lang['commerce.checklist.success'] = 'Rendben van!';
$_lang['commerce.checklist.warning'] = 'Figyelmeztetés';
$_lang['commerce.checklist.error'] = 'Hiba';
$_lang['commerce.checklist.products'] = 'Létrehozott termékek';
$_lang['commerce.checklist.products_failed'] = 'You haven\'t created any products yet. <a href="https://docs.modmore.com/en/Commerce/v1/Product_Catalog/index.html">Learn more about the Product Catalog</a>.';
$_lang['commerce.checklist.shipping_methods'] = 'Létrehozott szállítási módok';
$_lang['commerce.checklist.shipping_methods_failed'] = 'You haven\'t created any shipping methods yet, or they aren\'t enabled in live mode yet. <a href="https://docs.modmore.com/en/Commerce/v1/Shipping_Methods.html">Learn more about Shipping Methods</a>.';
$_lang['commerce.checklist.shipping_methods_none'] = 'Delivery type <b>[[+delivery_type]]</b> has no enabled shipping methods';
$_lang['commerce.checklist.shipping_methods_none_under_total'] = 'Delivery type <b>[[+delivery_type]]</b> has no enabled shipping methods for orders with a total less than [[+total]]';
$_lang['commerce.checklist.shipping_methods_none_over_total'] = 'Delivery type <b>[[+delivery_type]]</b> has no enabled shipping methods for orders with a total over [[+total]]';
$_lang['commerce.checklist.payment_methods'] = 'Létrehozott fizetési módok';
$_lang['commerce.checklist.payment_methods_failed'] = 'You haven\'t created any payment methods yet, or they aren\'t enabled in live mode yet.  <a href="https://docs.modmore.com/en/Commerce/v1/Payment_Methods/index.html">Learn more about Payment Methods</a>.';
$_lang['commerce.checklist.statuses'] = 'Beállított állapotok';
$_lang['commerce.checklist.statuses_failed'] = 'You haven\'t created any statuses yet. <a href="https://docs.modmore.com/en/Commerce/v1/Statuses/index.html">Learn more about statuses</a>.';
$_lang['commerce.checklist.statuses_draft_failed'] = 'The default status for draft orders either is not set, or it is set to a status that is not in the <code>new</code> state. <a href="https://docs.modmore.com/en/Commerce/v1/Statuses/index.html">Learn more about statuses</a>.';
$_lang['commerce.checklist.statuses_paid_change_failed'] = 'The default status change to execute when a draft order is paid is not set, or the status change does not belong to the configured draft status. <a href="https://docs.modmore.com/en/Commerce/v1/Statuses/index.html">Learn more about statuses</a>.';
$_lang['commerce.checklist.statuses_paid_status_failed'] = 'The target status for when the order is ready for processing does not exist, or is not a status assigned to the "Processing" state. <b>This will cause customers to enter an infinite loop after completing payment.</b> <a href="https://docs.modmore.com/en/Commerce/v1/Statuses/index.html">Learn more about statuses</a>.';
$_lang['commerce.checklist.license'] = 'Commerce License';
$_lang['commerce.checklist.license.invalid'] = 'This domain does not have a valid license.';
$_lang['commerce.checklist.license.development'] = 'The site is currently using a free development license. In order to enable live mode, you\'ll need to switch to a live domain and assign a full license.';
$_lang['commerce.checklist.coupons'] = 'Beállított kuponok';
$_lang['commerce.checklist.coupons_failed'] = 'Coupons are enabled, but there are no active coupon codes.';
$_lang['commerce.checklist.https'] = 'HTTPS ellenőrzés';
$_lang['commerce.checklist.https_generated_link_fail'] = 'The MODX-generated link to the checkout page (#[[+resource]]) does not use HTTPS.';
$_lang['commerce.checklist.https_curl_fail'] = 'Could not request the checkout page over HTTPS ([[+url]]). Encountered cURL error [[+error]]: [[+message]]';
$_lang['commerce.checklist.https_status_fail'] = 'Received status code [[+code]] trying to load the checkout page over HTTPS at [[+url]]. ';
$_lang['commerce.checklist.currencies'] = 'Pénznemek';
$_lang['commerce.checklist.no_currencies'] = 'There are no currencies at all. Create them under Configuration > Currencies, or run the Commerce installer to create a standard set of currencies.';
$_lang['commerce.checklist.no_active_currencies'] = 'While there are currencies created, none of them are currently enabled for use with products. Navigate to Configuration > Currencies and enable the currency (or currencies) that you would like to define product pricing in.';
$_lang['commerce.checklist.default_currency_invalid'] = 'The default currency "[[+currency]]" does not exist. Configure the default currency at Configuration > Currencies or by editing the commerce.currency system setting.';
$_lang['commerce.checklist.context_currency_invalid'] = 'The currency "[[+currency]]" for context "[[+context]]" does not exist. Create it, or change the commerce.currency context setting on the [[+context]] context.';
$_lang['commerce.checklist.cron'] = 'Cron for Scheduler';
$_lang['commerce.checklist.scheduler_not_available'] = 'The scheduler is not available, indicating a cron job is not (or not correctly) configured. While you can use Commerce features without the scheduler, using it can boost the performance of the checkout and it may be required for certain extensions. If you\'ve only just enabled the required cron job, it may take a minute to register. <a href="https://docs.modmore.com/en/Commerce/v1/Scheduler/index.html">Learn more in the documentation.</a>';
$_lang['commerce.checklist.admin_template'] = 'Admin Template';
$_lang['commerce.checklist.admin_template.warning_msg'] = 'The admin templates have been copied to the following custom theme path(s): [[+paths]] This can potentially break the interface when updating Commerce and is not recommended.';

// Currencies
$_lang['commerce.currency'] = 'Pénznem';
$_lang['commerce.currencies'] = 'Pénznemek';
$_lang['commerce.add_currency'] = 'Pénznem hozzáadása';
$_lang['commerce.edit_currency'] = 'Pénznem szerkesztése';
$_lang['commerce.delete_currency'] = 'Pénznem törlése';
$_lang['commerce.delete_currency_named'] = '"[[+name]]" pénznem törlése (#[[+id]])';
$_lang['commerce.set_default_currency'] = 'Beállítás alapértelmezettként';
$_lang['commerce.set_default_currency.updated'] = 'Kész! Az új alapértelmezett pénznem: [[+currency]].';
$_lang['commerce.currency_not_found'] = 'Pénznem nem található.';
$_lang['commerce.alpha_code'] = 'Alfa-kód';
$_lang['commerce.numeric_code'] = 'Numerikus kód';
$_lang['commerce.subunits'] = 'Részegységek száma';
$_lang['commerce.subunits.description'] = 'The subunits indicate how many decimals amounts in this currency has. For most currencies this is 2, however some currencies have no subunits at all, or as much as 8.';
$_lang['commerce.currency_prefix'] = 'Előtag';
$_lang['commerce.currency_prefix.description'] = 'Typically the currency symbol, like € or $.';
$_lang['commerce.currency_suffix'] = 'Utótag';
$_lang['commerce.currency_suffix.description'] = 'With some currencies the alpha code or symbol is placed after the formatted amount.';
$_lang['commerce.currency_formatting'] = 'Formázás';
$_lang['commerce.decimal_point'] = 'Tizedes elválasztó';
$_lang['commerce.decimal_point.description'] = 'The character to use to indicate decimals, usually a dot or comma.';
$_lang['commerce.thousands_separator'] = 'Ezres elválasztó';
$_lang['commerce.thousands_separator.description'] = 'The character between thousands, usually a dot, comma, or space.';
$_lang['commerce.example_format'] = 'Példa formátum';
$_lang['commerce.currency_usage'] = 'Használatban a következőnél:';
$_lang['commerce.system_default'] = 'Rendszer alapértelmezés';
$_lang['commerce.used_for_product_pricing'] = 'Termék árazás'; // Shown in the Currency grid under "Used for" when the currency is enabled and products can set their pricing in the currency

// Reports
$_lang['commerce.reports'] = 'Kimutatások';
$_lang['commerce.menu.reports_products'] = 'Termékek';
$_lang['commerce.menu.reports_financial'] = 'Pénzügyi';
$_lang['commerce.menu.reports_orders'] = 'Rendelések';
$_lang['commerce.menu.reports_discounts'] = 'Kedvezmények';
$_lang['commerce.download_report'] = 'Kimutatás letöltése';
$_lang['commerce.report_format'] = 'Kimutatás formátuma';
$_lang['commerce.report_format.csv'] = 'CSV';
$_lang['commerce.report_format.xml'] = 'XML';
$_lang['commerce.report_format.json'] = 'JSON';
$_lang['commerce.report_format.xlsx'] = 'Excel 2007';
$_lang['commerce.report_format.xls'] = 'Excel 5';
$_lang['commerce.report_format.html'] = 'HTML';
$_lang['commerce.report.group_by_currency'] = 'Csoportosítás pénznemek szerint';
$_lang['commerce.report.sales'] = 'Napi forgalom';
$_lang['commerce.report.sales.description'] = 'Shows the total sales for a certain period, grouped by day.';
$_lang['commerce.report.products'] = 'Termékek';
$_lang['commerce.report.products.description'] = 'Full export of all product records currently stored in Commerce.';
$_lang['commerce.report.topproducts'] = 'Legjobb termékek';
$_lang['commerce.report.topproducts.description'] = 'Creates a report containing all product records, including the quantities sold and revenue attributable to products. When selecting a period or timeframe, only products that were sold in that time are included in the report.';
$_lang['commerce.report.topproducts.quantity_bar'] = 'Mennyiség oszlop';
$_lang['commerce.report.topproducts.quantity_pie'] = 'Mennyiség kör';
$_lang['commerce.report.topproducts.revenue_bar'] = 'Összeg oszlop';
$_lang['commerce.report.topproducts.revenue_pie'] = 'Összeg kör';
$_lang['commerce.report.orders'] = 'Rendelések';
$_lang['commerce.report.orders.description'] = 'Full export of orders, including billing and shipping address. Purchased items can be included by checking the box and will cause a single order to be returned in multiple rows, in which the duplicate rows only contain the items.';
$_lang['commerce.report.addresses'] = 'Címek';
$_lang['commerce.report.addresses.description'] = 'Full export of the addresses used in orders that are "Processing" or "Completed".';
$_lang['commerce.report.period'] = 'Periódus';
$_lang['commerce.report.period_from'] = 'Kezdete';
$_lang['commerce.report.period_until'] = 'Vége';
$_lang['commerce.report.created_after'] = 'Létrehozva leghamarabb';
$_lang['commerce.report.created_before'] = 'Létrehozva legkésőbb';
$_lang['commerce.report.include_removed'] = 'Eltávolított elemek beleértendők';
$_lang['commerce.report.period.all'] = 'Időkorlát nélkül';
$_lang['commerce.report.period.1y'] = '1 év';
$_lang['commerce.report.period.6m'] = '6 hónap';
$_lang['commerce.report.period.3m'] = '3 hónap';
$_lang['commerce.report.period.1m'] = '1 hónap';
$_lang['commerce.report.period.1w'] = '1 hét';
$_lang['commerce.report.period.3d'] = '72 óra';
$_lang['commerce.report.period.1d'] = '24 óra';
$_lang['commerce.report.total_sales'] = 'Összes eladás';
$_lang['commerce.report.total_orders'] = 'Összes rendelés';
$_lang['commerce.report.total_items'] = 'Összes cikk';
$_lang['commerce.report.taxes_collected'] = 'Begyűjtött adó';
$_lang['commerce.report.taxes_collected.description'] = 'Outputs a report with all individual order item tax records on processing and completed orders.';
$_lang['commerce.report.taxes_collected.order_created'] = 'Létrehozott rendelések';
$_lang['commerce.report.tax_summary'] = 'Adó összesítés';
$_lang['commerce.report.tax_summary.description'] = 'Summarises the taxes charged to your customers on all processing, completed, and cancelled orders in the selected timeframe.';
$_lang['commerce.report.coupons'] = 'Kupon kódok';
$_lang['commerce.report.coupons.description'] = 'Allows you to export coupon codes that were created in a certain timeframe. This data includes how often the coupon has been used.';
$_lang['commerce.report.transactions'] = 'Tranzakciók';
$_lang['commerce.report.transactions.description'] = 'Allows you to export all transactions from a certain timeframe.';
$_lang['commerce.report.productcustomers'] = 'Customers that bought a Product';
$_lang['commerce.report.productcustomers.description'] = 'Exports a list of order items, including order addresses, specific product purchases.';
$_lang['commerce.report.or_date_range'] = 'Or choose a specific date-range, where the from and until dates are inclusive.';
$_lang['commerce.report.group_on_country'] = 'Csoportosítás országonként';
$_lang['commerce.report.empty_filter'] = '(egy sem)';
$_lang['commerce.report.context'] = 'Kontextus';
$_lang['commerce.report.include_items'] = 'Include additional rows with purchased items';

$_lang['commerce.gateway.test_mode'] = 'Teszt mód';
$_lang['commerce.gateway.authnet.api_login_id'] = 'Belépési ID';
$_lang['commerce.gateway.authnet.api_login_id.description'] = 'Belépési ID';
$_lang['commerce.gateway.authnet.transaction_key'] = 'Tranzakció kulcs';
$_lang['commerce.gateway.authnet.transaction_key.description'] = 'The transaction key is used server-side to create the actual transactions. A new key can be created in the Authorize.net merchant interface by navigating to Account > Settings > Security Settings > API Credentials & Keys.';
$_lang['commerce.gateway.authnet.client_key'] = 'Publikus Kliens Kulcs';
$_lang['commerce.gateway.authnet.client_key.description'] = 'The public client key that can be used on the client-side. It can be found or created in the Authorize.net merchant interface by navigating to Account > Settings > Security Settings > General Security Settings > Manage Public Client Key.';
$_lang['commerce.gateway.authnet.test_mode.description'] = 'Indicates if these credentials are for the sandbox or the live mode. Make sure to also set the payment method to be available in the appropriate mode only.';
$_lang['commerce.gateway.authnet.developer_mode'] = 'Fejlesztői mód';
$_lang['commerce.gateway.authnet.developer_mode.description'] = 'Test mode is sometimes referred to as developer mode, but configured separately. If you\'ve enabled test mode, also enable developer mode.';
$_lang['commerce.gateway.braintree.publicKey'] = 'Publikus Kulcs';
$_lang['commerce.gateway.braintree.publicKey.description'] = 'The Public Key is used for authentication, and can be found in the Braintree Dashboard under Settings > API > API Keys section.';
$_lang['commerce.gateway.braintree.privateKey'] = 'Titkos Kulcs';
$_lang['commerce.gateway.braintree.privateKey.description'] = 'The Secret Key is used for the server-side communication, and can be found in the Braintree Dashboard under Settings > API, API Keys section.';
$_lang['commerce.gateway.braintree.merchantId'] = 'Kereskedő ID';
$_lang['commerce.gateway.braintree.merchantId.description'] = 'The Merchant ID is used as part of the authentication with Braintree, found under Settings > API in the Client Side Encryption section.';
$_lang['commerce.gateway.braintree.testMode'] = 'Teszt mód';
$_lang['commerce.gateway.braintree.testMode.description'] = 'Enable to use these credentials with the sandbox, leave unchecked to use the live environment.';
$_lang['commerce.gateway.braintree.vaultManager'] = 'Enable Vault Manager';
$_lang['commerce.gateway.braintree.vaultManager.description'] = 'Allows logged-in customers to remove stored payment methods from the payment page.';
$_lang['commerce.gateway.braintree.paypal'] = 'PayPal engedélyezése';
$_lang['commerce.gateway.braintree.paypal.description'] = 'Allows customers to pay with PayPal.';
$_lang['commerce.gateway.braintree.threeDSecure'] = '3D Secure engedélyezése';
$_lang['commerce.gateway.braintree.threeDSecure.description'] = 'Provides an additional layer of authentication for transactions by verifying the cardholder\'s identity using data supplied as well as the device the customer uses. This uses 3D Secure 2.0 if available, otherwise it falls back to 3D Secure 1.0.';
$_lang['commerce.gateway.braintree.threeDSecureRequired'] = 'Require 3D Secure Liability Shift';
$_lang['commerce.gateway.braintree.threeDSecureRequired.description'] = 'When checked, any payment attempt that does not successfully shift liability from the merchant to the card provider (i.e. a card that is not 3D Secure enrolled or verified) will be rejected. The customer will be asked to choose a different payment method if this happens.';
$_lang['commerce.gateway.braintree.kount'] = 'Enable Kount Advanced Fraud Tools';
$_lang['commerce.gateway.braintree.kount.description'] = 'Kount Advanced Fraud Tools passes customer information (payment and device information) to Kount to analyze transactions for suspected fraud. <strong><a target="_blank" href="https://articles.braintreepayments.com/guides/fraud-tools/advanced/overview#enabling-advanced-fraud-tools">This requires enabling Kount Advanced Fraud Tools in the Braintree Control Panel prior to enabling.</a></strong>';
$_lang['commerce.gateway.braintree.err_3ds_required'] = 'Sorry, either your card is not enrolled for 3D Secure authentication, or the authentication was not successful. Please try again or use a different payment method.';

$_lang['commerce.creditcard'] = 'Hitelkártya';
$_lang['commerce.creditcard_security'] = 'Hitelkártya biztonság'; // security in the sense of 3dsecure or not
$_lang['commerce.creditcard_brand'] = 'Hitelkártya márka';
$_lang['commerce.payment'] = 'Fizetés';
$_lang['commerce.payments'] = 'Fizetések';
$_lang['commerce.payment_type'] = 'Fizetés típus';
$_lang['commerce.initiated'] = 'Megkezdve';
$_lang['commerce.paypal_reference'] = 'PayPal Reference';
$_lang['commerce.paypal_account'] = 'PayPal Account';
$_lang['commerce.paypal_account_status'] = 'PayPal Account Status';
$_lang['commerce.paypal_seller_protection'] = 'PayPal Seller Protection';
$_lang['commerce.customer_name'] = 'Vevő neve';
$_lang['commerce.customer_account'] = 'Számla'; // This is an account in the sense of a bank/checking account
$_lang['commerce.customer_bic'] = 'Bank Identification Code';
$_lang['commerce.bitcoin_amount'] = 'Bitcoin Amount';
$_lang['commerce.bitcoin_rate'] = 'BTC-EUR Exchange Rate';
$_lang['commerce.stripe_confirmation_method'] = 'Megerősítési mód';
$_lang['commerce.stripe_created'] = 'Szándék létrehozva';
$_lang['commerce.stripe_payment_method'] = 'Fizetési mód ID';
$_lang['commerce.transfer_reference'] = 'Átutalási közlemény'; // e.g. bank transfer reference that the customer may see
$_lang['commerce.voucher'] = 'Utalvány'; // the number/reference for things like gift cards or coupons that were used
$_lang['commerce.issuer'] = 'Kibocsátó'; // issuer (brand) of a card or bank
$_lang['commerce.guest_checkout'] = 'Vendég vásárlás';
$_lang['commerce.profileId'] = 'Profil ID'; // Mollie profile ID

$_lang['commerce.gateway.multisafepay.api_key'] = 'API Kulcs';
$_lang['commerce.gateway.multisafepay.api_key.description'] = 'The API Key for MultiSafePay can be found in the merchant dashboard, by navigating to Settings > Website Settings.';
$_lang['commerce.gateway.multisafepay.locale'] = 'Nyelvi környezet';
$_lang['commerce.gateway.multisafepay.locale.description'] = 'The ISO 639-1 language code to use for the payment page. Defaults to en for English.';
$_lang['commerce.gateway.multisafepay.test_mode.description'] = 'Enable to use the sandbox environment for testing. Also set the availability on the payment method accordingly.';
$_lang['commerce.gateway.multisafepay.gateway'] = 'Gateway';
$_lang['commerce.gateway.multisafepay.gateway.any'] = 'Bármely';
$_lang['commerce.gateway.multisafepay.gateway.description'] = 'The gateway to use. If "Any" is selected, the customer will be redirected to a hosted MultiSafePay page where they can choose how to pay.';
$_lang['commerce.gateway.sagepay.vendor'] = 'Szolgáltató';
$_lang['commerce.gateway.sagepay.vendor.description'] = 'The name of the account to use. This is the primary username that you use to login to MySagePay. ';
$_lang['commerce.gateway.sagepay.auth_note'] = 'Note: SagePay relies on Server IP';
$_lang['commerce.gateway.sagepay.auth_note.description'] = 'Interestingly, SagePay does not require any additional API Keys or passwords to function. Instead transactions are accepted only based on your Vendor name, and the Server IP. You\'ll need to whitelist your server IP in MySagePay, under Settings > Valid IPs. Follow-up requests (e.g. transaction verifications or refunds) rely on secret per-transaction information.';
$_lang['commerce.VPSTxId'] = 'SagePay Transaction ID';
$_lang['commerce.SecurityKey'] = 'Tranzakció titkos kulcs';
$_lang['commerce.returnUrl'] = 'Visszatérési URL';
$_lang['commerce.gateway.mollie.api_key'] = 'API Kulcs';
$_lang['commerce.gateway.mollie.api_key.description'] = 'The API Key for the Mollie integration. Can be found in the Mollie Dashboard under Developers > API Keys. Note that Mollie provides two keys: Live and Test. Contrary to other gateways (which switch between test/live modes based on the Commerce mode), Mollie infers the environment from the API Key. So make sure to use the right key for the right mode.';
$_lang['commerce.gateway.mollie.profile_id'] = 'Profile Id';
$_lang['commerce.gateway.mollie.profile_id.description'] = 'The Profile Id for the Mollie integration. Can be found in the Mollie Dashboard under Developers > API Keys. This is only required for "On Page" credit card payments.';
$_lang['commerce.gateway.mollie.payment_method'] = 'Fizetési mód';
$_lang['commerce.gateway.mollie.payment_method.description'] = 'Only required for the "Hosted" gateway type. Leave empty to redirect all payment requests to Mollie Checkout. Enter the word "show" (without quotes) to list all payment options, including issuers per payment option, immediately on the page. To immediately redirect to a specific method, bypassing the payment method selection screen and showing available issuers for that method on the page, enter one of the following:'; // is followed by a list of payment methods, e.g. "ideal, creditcard, ..."
$_lang['commerce.gateway.mollie.gateway_type'] = 'Gateway Type';
$_lang['commerce.gateway.mollie.gateway_type.description'] = 'Your Mollie gateway will behave differently depending on which type you select. "Hosted" will redirect the customer to the hosted Mollie payment page, while "Card on page" will keep the customer on your website with all API calls happening in the background. Note: only credit card payments are available with "Card on page".';
$_lang['commerce.gateway.mollie.gateway_type.hosted'] = 'Hosted';
$_lang['commerce.gateway.mollie.gateway_type.card_on_page'] = 'Card on page';
$_lang['commerce.gateway.stripe.apiKey'] = 'Titkos Kulcs';
$_lang['commerce.gateway.stripe.apiKey.desc'] = 'The Secret Key is used for the server-side communication with Stripe, and can be found in the Stripe Dashboard under Developers > API Keys';
$_lang['commerce.gateway.stripe.publishableKey'] = 'Publikálható Kulcs';
$_lang['commerce.gateway.stripe.publishableKey.desc'] = 'The Publishable Key is used for the client-side communication with Stripe.js, and can be found in the Stripe Dashboard under Developers > API Keys.';
$_lang['commerce.gateway.stripe.webhookSecret'] = 'Webhook Secret';
$_lang['commerce.gateway.stripe.webhookSecret.desc'] = 'The Webhook Secret is used to verify webhook events being generated from Stripe. It can be found in the Stripe dashboard under Developer > Webhooks. If you enter the Secret Key but leave the Webhook Secret empty, a webhook will be created for you automatically.';


// Template Variable
$_lang['commerce_products'] = '[Commerce] Product List';
$_lang['commerce.productstv.link_product'] = 'Link Existing Product'; // This is shown on a button that allows users to search through existing products, and link them to a resource
$_lang['commerce.productstv.unlink'] = 'Unlink'; // This is shown on a button, when clicked the product will be unlinked from the resource (but not deleted).
$_lang['commerce.productstv.drag_to_reorder'] = 'Drag & Drop to reorder products'; // (ARIA) Label on the sort handle
$_lang['commerce.productstv.is_bundle_product'] = 'This is a <b>Bundle Product</b>, including the following products:'; // Shown when the product is a bundle product, followed by a list of the included products
$_lang['commerce.productstv.max_products'] = 'Maximum Products';
$_lang['commerce.productstv.max_products.desc'] = 'The maximum amount of products that may be added or linked. Set value to 0 to allow unlimited products. ';
$_lang['commerce.productstv.product_type'] = 'Új termék típus';
$_lang['commerce.productstv.product_type.desc'] = 'The default product type to use when a user chooses to create a new product.';

// Matrix TV
$_lang['commerce_matrix'] = '[Commerce] Termék Matrix';
$_lang['commerce.matrix.save_resource_first'] = 'Please save the resource to enable the product matrix.';
$_lang['commerce.matrix.column'] = 'Oszlop';
$_lang['commerce.matrix.row'] = 'Sor';
$_lang['commerce.matrix.edit'] = 'Mátrix beállítások kezelése';
$_lang['commerce.matrix.column_name'] = 'Oszlop címke';
$_lang['commerce.matrix.row_name'] = 'Sor címke';
$_lang['commerce.matrix.sku_template'] = 'Termék SKU sablon';
$_lang['commerce.matrix.sku_template_desc'] = 'A Twig template to determine how product SKUs are formed. Use {{ column.sku }} and {{ row.sku }} to insert the SKU set on the column and row respectively. For example, a template of "PRODUCT-{{ column.sku }}-{{ row.sku }}" where the column has a SKU of "SMALL" and the row has a SKU of "GREEN", results in a product SKU of "PRODUCT-SMALL-GREEN".';
$_lang['commerce.matrix.name_template'] = 'Termék név sablon';
$_lang['commerce.matrix.name_template_desc'] = 'A Twig template to determine how product names are formed. Use {{ column.name }} and {{ row.name }} to insert the SKU set on the column and row respectively. For example, a template of "{{ row.name }} T-Shirt ({{ column.name }})" where the column has a name of "S" and the row has a name of "Green", results in a product name of "Green T-Shirt (S)".';
$_lang['commerce.matrix.base_price'] = 'Alap ár';
$_lang['commerce.matrix.base_pricing_desc'] = 'This pricing will affect all products in the matrix. The main price you set for each currency will be added to the main price for the row and column. If you add extra price types (like a sale), it will be copied without any modification to the price. You can also set price types on rows and columns, which will also be added to the individual products. If you set price types on the individual products, they will be overwritten by price types set on the matrix, row, or column, when those are edited.';
$_lang['commerce.matrix.base_weight'] = 'Alap súly';
$_lang['commerce.matrix.base_weight_desc'] = 'The standard weight for products in this matrix.';
$_lang['commerce.matrix.column_add'] = 'Mátrix oszlop hozzáadása';
$_lang['commerce.matrix.column_edit'] = 'Mátrix oszlop szerkesztése';
$_lang['commerce.matrix.row_add'] = 'Mátrix sor hozzáadása';
$_lang['commerce.matrix.row_edit'] = 'Mátrix sor szerkesztése';
$_lang['commerce.matrix.row_sku_description'] = 'The row-specific segment of the SKU. When configured in your product matrix, this is inserted into the SKU for the individual products.';
$_lang['commerce.matrix.price_change'] = 'Ár változás';
$_lang['commerce.matrix.price_change_description_row'] = 'Optional. The amount to add (or remove from) the price for products in this row. This is based on the combination of the base price on the matrix, the price set on the column, and the price set on the row here. If you add any extra price types (like a sale), they will be copied to the product without any changes to their configuration. If you set price types on the individual products, they will be overwritten by price types set on the matrix, row, or column, when those are edited.';
$_lang['commerce.matrix.price_change_description_column'] = 'Optional. The amount to add (or remove from) the price for products in this column. This is based on the combination of the base price on the matrix, the price set on the row, and the price set on the column here. If you add any extra price types (like a sale), they will be copied to the product without any changes to their configuration. If you set price types on the individual products, they will be overwritten by price types set on the matrix, row, or column, when those are edited.';
$_lang['commerce.matrix.delete_row'] = 'Mátrix sor törlése';
$_lang['commerce.matrix.delete_row_named'] = '"[[+name]]" mátrix sor törlése';
$_lang['commerce.matrix.delete_column'] = 'Mátrix oszlop törlése';
$_lang['commerce.matrix.delete_column_named'] = '"[[+name]]" mátrix oszlop törlése';
$_lang['commerce.matrix.row_attribute'] = 'Alapértelmezett sor címke';
$_lang['commerce.matrix.row_attribute.desc'] = 'How to label an attribute shown as a row in the matrix by default. This can be edited from the matrix interface.';
$_lang['commerce.matrix.column_attribute'] = 'Alapértelmezett oszlop címke';
$_lang['commerce.matrix.column_attribute.desc'] = 'How to call an attribute shown as a column in the matrix. This can be edited from the matrix interface.';

$_lang['commerce.matrix.invalid.title'] = 'Áthelyezett vagy duplikált termékek';
$_lang['commerce.matrix.invalid.principal'] = 'This product matrix belongs to [[+principal]]. Choose how you would like to continue below.';
$_lang['commerce.matrix.invalid.action.new'] = 'Új mátrix';
$_lang['commerce.matrix.invalid.action.new.desc'] = 'Creates a new, empty, product matrix from the default configuration.';
$_lang['commerce.matrix.invalid.action.duplicate'] = 'Termékek másolása';
$_lang['commerce.matrix.invalid.action.duplicate.desc'] = 'Copies the configuration, rows, columns, and products from [[+principal]], so you can manage the different products independently.';
$_lang['commerce.matrix.invalid.action.reassign'] = 'Termékek áthelyezése';
$_lang['commerce.matrix.invalid.action.reassign.desc'] = 'Moves the products so you can manage them here. The products will no longer be valid on [[+principal]].';
$_lang['commerce.matrix.create'] = 'Új mátrix létrehozása';
$_lang['commerce.matrix.duplicated'] = 'Duplikált termékek';
$_lang['commerce.matrix.duplicated.desc'] = 'The matrix configuration, rows, columns, and products have been duplicated. Changes you make here will only affect the products in this location.';
$_lang['commerce.matrix.moved'] = 'Áthelyezett termékek';
$_lang['commerce.matrix.moved.desc'] = 'The full matrix has been moved, and is no longer valid on its old location.';

$_lang['commerce_pricing'] = '[Commerce] Resource Product Pricing';

// Invoicing
$_lang['commerce.invoice'] = 'Számla';
$_lang['commerce.invoice_date'] = 'Számla dátuma';
$_lang['commerce.invoice_number'] = 'Számla sorszáma';

// Dashboard
$_lang['commerce.dashboard.showing_period'] = 'Megjelenítve: [[+period]]'; // current situation, e.g. "Showing last month"
$_lang['commerce.dashboard.show_period'] = 'show <span style="font-weight: 500">[[+period]]</span>'; // action, e.g. "Show last week"
$_lang['commerce.dashboard.period_1w'] = 'múlt hét';
$_lang['commerce.dashboard.period_1m'] = 'múlt hónap';
$_lang['commerce.dashboard.received_orders'] = 'Beérkezett megrendelések';
$_lang['commerce.dashboard.average_order_total'] = 'Átlagos rendelési érték';
$_lang['commerce.dashboard.total_revenue'] = 'Teljes bevétel';
$_lang['commerce.dashboard.abandoned_orders'] = 'Félbehagyott rendelések';
$_lang['commerce.dashboard.loggedin_customers'] = 'Bejelentkezett vevők';
$_lang['commerce.dashboard.new_orders_status'] = 'Új rendelések [[+status]] státusszal'; // e.g. "New orders in [Received]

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

