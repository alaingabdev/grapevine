<?php
// High level concepts/names
$_lang['commerce'] = 'Commerce';
$_lang['commerce.menu_desc'] = 'Verwalten Sie Ihren Webshop, powered by Commerce.';

// Modes
$_lang['commerce.mode'] = 'Modus';
$_lang['commerce.mode.live'] = 'Live-Modus';
$_lang['commerce.mode.test'] = 'Test-Modus';
$_lang['commerce.mode.disabled'] = 'Inaktiver Modus';
$_lang['commerce.mode.disabled.message'] = 'Diese Funktion ist derzeit deaktiviert. Bitte versuchen Sie es später noch einmal.';
$_lang['commerce.test'] = 'Test';
$_lang['commerce.test_mode'] = 'Test-Modus';
$_lang['commerce.live'] = 'Live';
$_lang['commerce.ready_to_launch'] = 'Sie sind bereit, live zu gehen!';
$_lang['commerce.not_ready_to_launch'] = 'Es sind ein paar Dinge zu korrigieren, bevor Sie Ihren Shop in den Live-Modus stellen können.';
$_lang['commerce.set_mode'] = 'In den Test-Modus stellen';
$_lang['commerce.set_to_test'] = 'In den Test-Modus stellen';
$_lang['commerce.set_to_test.success'] = 'Abgeschlossen! Commerce befindet sich nun im Test-Modus! Beachten Sie, dass im Test-Modus keine Live -Daten angezeigt oder exportiert werden können.';
$_lang['commerce.set_to_live'] = 'In den Live-Modus stellen';
$_lang['commerce.set_to_live.success'] = 'Abgeschlossen! Commerce befindet sich nun im Live-Modus! Beachten Sie, dass im Live-Modus keine Test -Daten angezeigt oder exportiert werden können. Wechseln Sie zurück in den Test-Modus, wenn Sie auf diese Daten zugreifen müssen.';
$_lang['commerce.set_to_disabled'] = 'Webshop deaktivieren';
$_lang['commerce.set_to_disabled.success'] = 'Fertig! Commerce ist jetzt deaktiviert. Dies bedeutet, dass Warenkorb, Kasse und Kundenbereiche des Shops nicht mehr verfügbar sind, bis Commerce wieder aktiviert wird.';

// Generic fields
$_lang['commerce.general'] = 'Allgemein'; // used for tabs, overview/generic-style first tab usually
$_lang['commerce.properties'] = 'Eigenschaften';
$_lang['commerce.customer'] = 'Kunde';
$_lang['commerce.status'] = 'Status';
$_lang['commerce.sku'] = 'SKU';
$_lang['commerce.name'] = 'Name';
$_lang['commerce.description'] = 'Beschreibung';
$_lang['commerce.price'] = 'Preis';
$_lang['commerce.price_cents'] = 'Preis (in Cent)';
$_lang['commerce.price_percentage'] = 'Preis in Prozent';
$_lang['commerce.price_type.simple'] = 'Preis';
$_lang['commerce.price_type.sale'] = 'Rabattpreis';
$_lang['commerce.price_type.percentage_sale'] = 'Prozentualer Rabattpreis';
$_lang['commerce.price_type.quantity'] = 'Staffelpreise';
$_lang['commerce.price_type.user'] = 'Benutzer-Preis';
$_lang['commerce.price_type.usergroup'] = 'Benutzergruppen-Preis';
$_lang['commerce.price_type_field.amount'] = 'Preis';
$_lang['commerce.price_type_field.discount'] = 'Prozentualer Rabatt';
$_lang['commerce.price_type_field.from'] = 'Beginnt am';
$_lang['commerce.price_type_field.until'] = 'Läuft aus am';
$_lang['commerce.price_type_field.min'] = 'Minimum';
$_lang['commerce.price_type_field.max'] = 'Maximum';
$_lang['commerce.price_type_field.user'] = 'Benutzername';
$_lang['commerce.price_type_field.usergroup'] = 'Benutzergruppe';
$_lang['commerce.free'] = 'Free';
$_lang['commerce.image'] = 'Bild';
$_lang['commerce.image.description'] = 'Das Hauptbild für dieses Produkt, welches bei der Kaufabwicklung angezeigt wird. Zusätzliche Medien können zum Katalog hinzugefügt werden.';
$_lang['commerce.image.select'] = 'Auswahl'; // This opens the MODX browser
$_lang['commerce.image.url'] = 'URL eingeben'; // This prompts the user to enter an image url
$_lang['commerce.image.url.prompt'] = 'Bitte geben Sie (oder fügen Sie) die URL zum Bild ein, das Sie verwenden möchten. Dieses kann lokal oder remote abgelegt sein.'; // This prompts the user to enter an image url
$_lang['commerce.stock'] = 'Auf Lager';
$_lang['commerce.stock_infinite'] = 'Unendlicher Lagerbestand?';
$_lang['commerce.stock_infinite.desc'] = 'Das Produkt ist immer verfügbar und die Bestandsverwaltung wird übersprungen, wenn diese Option aktiviert ist.';
$_lang['commerce.in_stock'] = '[[+num]] auf Lager';
$_lang['commerce.out_of_stock'] = 'Nicht auf Lager';
$_lang['commerce.link'] = 'Link'; // as in URL
$_lang['commerce.comment'] = 'Kommentar';
$_lang['commerce.barcode'] = 'Barcode';
$_lang['commerce.total_sold'] = 'Summe Verkauft';
$_lang['commerce.quantity'] = 'Menge';
$_lang['commerce.subtotal'] = 'Zwischensumme';
$_lang['commerce.total_and_due'] = 'Gesamt (bis)';
$_lang['commerce.total_tax'] = 'Steuern Gesamt';
$_lang['commerce.total_shipping'] = 'Versandkosten';
$_lang['commerce.total'] = 'Gesamt';
$_lang['commerce.taxes'] = 'Steuern';
$_lang['commerce.tax_included'] = 'Steuern (inklusive)';
$_lang['commerce.tax_detail_incl'] = '[[+percentage_formatted]] of [[+total_taxed_amount_formatted]]';
$_lang['commerce.tax_detail_excl'] = '[[+percentage_formatted]] over [[+total_taxed_amount_formatted]]';
$_lang['commerce.billing'] = 'Abrechnung';
$_lang['commerce.shipping'] = 'Versand';
$_lang['commerce.shipping_method'] = 'Versandmethode';
$_lang['commerce.allowed_shipping_methods'] = 'Erlaubte Versandarten';
$_lang['commerce.allowed_shipping_methods_desc'] = 'Schränken Sie die Verwendung dieser Zahlungsmethode auf bestimmte Versandmethoden ein, indem Sie sie in dieser Liste auswählen. Die Zahlungsmethode ist für andere Versandmethoden nicht verfügbar, sobald mindestens eine Option ausgewählt wurde. Lassen Sie das Feld leer, um diese Zahlungsmethode immer zuzulassen.';
$_lang['commerce.total_before_tax'] = 'Gesamt vor Steuern';
$_lang['commerce.before_tax'] = 'Vor Steuern';
$_lang['commerce.total_ex_tax'] = 'Gesamt exklusive Steuern';
$_lang['commerce.ex_tax'] = 'exkl. MwSt.';
$_lang['commerce.total_due'] = 'Gesamt fällig';
$_lang['commerce.total_quantity'] = 'Gesamtmenge';
$_lang['commerce.search_by_id'] = 'Suche nach ID';
$_lang['commerce.search_by_sku'] = 'Über SKU oder Barcode finden';
$_lang['commerce.search_by_name'] = 'Suche nach Name';
$_lang['commerce.search_by_address'] = 'Suche nach Kundenadresse';
$_lang['commerce.search_by_delivery_type'] = 'Filtern nach Lieferart';
$_lang['commerce.parent'] = 'Übergeordnete';
$_lang['commerce.active'] = 'Aktiv';
$_lang['commerce.active_currency'] = 'Verwenden für Produktpreis';
$_lang['commerce.active_currency.description'] = 'Wenn dies aktiviert ist, können Sie beim Bearbeiten eines Produkts den Preis in dieser Währung eingeben. ';
$_lang['commerce.inactive'] = 'Inaktiv';
$_lang['commerce.used_for'] = 'Used for';
$_lang['commerce.orders_between'] = 'Für Bestellungen erlaubt';
$_lang['commerce.and_up'] = 'und bis';
$_lang['commerce.up_to'] = 'bis zu'; // e.g. "_up to_ 5 items in order", maximum
$_lang['commerce.on_specific_products'] = 'auf bestimmte Produkte'; // used on discounts/coupons that only apply to specific products
$_lang['commerce.in_contexts'] = 'In Kontext'; // followed by comma separated name of contexts
$_lang['commerce.minimum_order_total'] = 'Min. Bestellung insgesamt';
$_lang['commerce.maximum_order_total'] = 'Max. Bestellung insgesamt';
$_lang['commerce.minimum_order_items'] = 'Minimale Bestellmenge';
$_lang['commerce.maximum_order_items'] = 'Maximale Bestellmenge';
$_lang['commerce.enabled_in'] = 'Aktiviert in';
$_lang['commerce.enabled_in_live'] = 'Aktiviert im Live Modus';
$_lang['commerce.enabled_in_test'] = 'Aktiviert im Test Modus';
$_lang['commerce.allowed_contexts'] = 'In Kontexten erlaubt';
$_lang['commerce.allowed_contexts.desc'] = 'Lassen Sie blank (leer) um in allen Kontexten zu erlauben. Wenn im Kontext \'\'mgr\'\' begrenzt,  ist es est nur in der Inhaltliste/Indexliste verfuegbar.  ';
$_lang['commerce.sortorder'] = 'Reihenfolge';
$_lang['commerce.discount'] = 'Rabatt';
$_lang['commerce.discounts'] = 'Rabatte';
$_lang['commerce.method'] = 'Methode';
$_lang['commerce.method_not_available'] = 'Methode nicht verfügbar';
$_lang['commerce.reference'] = 'Referenz';
$_lang['commerce.reference_incr'] = 'Referenzmenge erhöhen';
$_lang['commerce.order_is_draft'] = 'Konzept'; // Shown when looking at the order grid for drafts that don't have a reference (order number) yet
$_lang['commerce.amount'] = 'Betrag';
$_lang['commerce.fee'] = 'Gebühr';
$_lang['commerce.item'] = 'Bestell-Position';
$_lang['commerce.items'] = 'Positionen';
$_lang['commerce.items_in_order'] = 'Artikel in der Bestellung';
$_lang['commerce.id'] = 'ID';
$_lang['commerce.order_id'] = 'Bestell-Nr.';
$_lang['commerce.customer_summary'] = 'Kunden';
$_lang['commerce.date'] = 'Datum';
$_lang['commerce.created_on'] = 'Erstellt am';
$_lang['commerce.received_on'] = 'Empfangen am';
$_lang['commerce.last_updated_on'] = 'Zuletzt aktualisiert am';
$_lang['commerce.created_by'] = 'Erstellt von';
$_lang['commerce.last_updated_by'] = 'Zuletzt aktualisiert von';
$_lang['commerce.completed_on'] = 'Abgeschlossen am';
$_lang['commerce.availability'] = 'Verfügbarkeit';
$_lang['commerce.user'] = 'Benutzer';
$_lang['commerce.class_key'] = 'Art';
$_lang['commerce.class_key.description'] = 'Dieser Typ bestimmt ob das Produkt gekauft werden wird. Verschiedene Typen werden vielleicht unterschiedlich erstellt werden, und die werden erscheinen wenn Sie das Produkt speichern und die Forme davon wird wiedergeladet. ';
$_lang['commerce.object_saved'] = 'Gespeichert!';
$_lang['commerce.object_deleted'] = 'Eintrag wurde gelöscht!';
$_lang['commerce.object_error_saving'] = 'Das Objekt konnte nicht gespeichert werden. Weitere Informationen finden Sie im Fehlerprotokoll von MODX.';
$_lang['commerce.object_error_deleting'] = 'Der Eintrag konnte nicht gelöscht werden. Weitere Informationen finden Sie im Fehlerprotokoll von MODX.';
$_lang['commerce.module_error'] = 'Modul-Fehler';
$_lang['commerce.module_error.desc'] = '<p><b><i class="red icon icon-warning" aria-label = "Warnung"></i>Achtung: Bei der letzten Initialisierung dieses Moduls ist ein Fehler aufgetreten.</b>Dies könnte darauf hindeuten, dass das Modul nicht mit der aktuellen Commerce-Version kompatibel ist oder dass es nicht ordnungsgemäß registriert wurde. Es kann auch ein Fehler im Modul vorhanden sein. Das Modul ist möglicherweise nicht mit der installierten Commerce-Version kompatibel oder enthält einen Fehler. Aufgrund des Fehlers funktioniert das Modul möglicherweise nicht wie erwartet.</p>
<pre><code>[[+error]]</code></pre>
<br>
<p>Weitere Informationen, einschließlich eines Trace, finden Sie im Fehlerprotokoll.</p>';
$_lang['commerce.close'] = 'Schließen'; // used for buttons to close modal windows
$_lang['commerce.save'] = 'Speichern'; // used for buttons to submit forms or modal windows
$_lang['commerce.delete'] = 'Löschen'; // used for the submit button on delete forms
$_lang['commerce.delete_hard_message'] = 'Der Eintrag wird endgültig aus der Datenbank gelöscht. Eine Wiederherstellung ist nicht möglich.';
$_lang['commerce.delete_soft_message'] = 'Archiviert den Datensatz. Dies bedeutet, der Datensatz wird weiterhin für die Berichterstellung verfügbar sein, wird aber nicht mehr im Dashboard sichtbar sein. Der Datensatz kann nicht aus dem Dashboard wiederhergestellt werden.';
$_lang['commerce.none_yet'] = 'Bisher keine.'; // Shown when there are no results. For example in the statuses grid if there are no status changes assigned to a status yet.
$_lang['commerce.removed'] = 'Entfernt';
$_lang['commerce.removed_on'] = 'Entfernt am';
$_lang['commerce.removed_by'] = 'Entfernt von';
$_lang['commerce.item_not_found'] = 'Das angeforderte Element konnte nicht gefunden werden.';
$_lang['commerce.email_note'] = 'Email Hinweis';
$_lang['commerce.shown_to_customer'] = 'Dies wird dem Kunden während der Kaufabwicklung angezeigt.';
$_lang['commerce.sent_in_email'] = 'Diese ist in der E-Mail enthalten, die nach Abschluss der Bestellung an den Kunden gesendet wird, und kann methodenspezifische Anweisungen oder Dankesnachrichten enthalten. Es wird als Twig-Vorlage mit Zugriff auf alle Bestellinformationen verarbeitet.';
$_lang['commerce.percentage_description'] = 'Prozentsatz mit bis zu 4 Nachkommastellen (z.B. 2.5 für eine 2,5 % Gebühr)';
$_lang['commerce.paid'] = 'Bezahlt';
$_lang['commerce.unpaid'] = 'Offen';
$_lang['commerce.pending'] = 'Ausstehend';
$_lang['commerce.pending_refund'] = 'Ausstehende Rückerstattung';
$_lang['commerce.is_expected_address'] = 'Dies ist eine unbestätigte Adresse, basierend auf der geografischen Standortbestimmung oder früheren Bestellungen. Die Adresse könnte falsch sein.';
$_lang['commerce.no_address_yet'] = 'Es sind noch keine Kundeninformationen verfügbar.';
$_lang['commerce.order_details'] = 'Bestelldetails';
$_lang['commerce.context'] = 'Kontext';
$_lang['commerce.view_calculation'] = 'Berechnung anzeigen';
$_lang['commerce.shipment_empty'] = 'Diese Lieferung enthält keine Produkte.';
$_lang['commerce.translation_placeholder'] = 'Enter your ([[+lang]]) translation here...';

// Generic grid
$_lang['commerce.grid.no_results'] = 'Es wurden keine Ergebnisse gefunden.';
$_lang['commerce.grid.no_results.orders'] = 'Keine Bestellungen gefunden. Versuchen Sie andere Suchbegriffen oder filtern Sie nach einem anderen Status.';
$_lang['commerce.limit'] = 'Anzuzeigende Elemente';
$_lang['commerce.actions'] = 'Aktionen'; // Shown as a menu button on grids
$_lang['commerce.page'] = 'Seite';
$_lang['commerce.apply_filter'] = 'Filter anwenden';
$_lang['commerce.sort_by'] = 'Klicken Sie, um nach [[+name]] zu sortieren';
$_lang['commerce.sort_asc'] = 'Ergebnisse in aufsteigender Reihenfolge sortieren';
$_lang['commerce.sort_desc'] = 'Ergebnisse in absteigender Reihenfolge sortieren';

// Order-related actions / menus
$_lang['commerce.orders'] = 'Bestellungen';
$_lang['commerce.order_header'] = 'Bestellung #[[+id]]';
$_lang['commerce.order_header_ref'] = 'Bestellung #[[+reference]]';
$_lang['commerce.order.view_details'] = 'Details anzeigen';
$_lang['commerce.order.quick_view_details'] = 'Details Schnellansicht';
$_lang['commerce.order.item_count'] = '[[+quantity]]&nbsp; Artikel';
$_lang['commerce.order.plus_x_items'] = 'Plus [[+quantity]] weitere Artikel'; // Used in the dashboard when not all items are shown in the summary
$_lang['commerce.order.overview'] = 'Übersicht';
$_lang['commerce.order.messages'] = 'Nachrichten';
$_lang['commerce.order.messages_title'] = 'Nachrichten für Bestellung #[[+id]]';
$_lang['commerce.order.send_message'] = 'Nachricht senden';
$_lang['commerce.order.edit_message'] = 'Nachricht bearbeiten';
$_lang['commerce.order_summary'] = 'Zusammenfassung der Bestellung';
$_lang['commerce.order'] = 'Bestellung';
$_lang['commerce.order.create'] = 'Create Order';
$_lang['commerce.order.create.status.description'] = 'Select a status for the order. Orders can only be created with a status in the Draft state.';
$_lang['commerce.order.create.currency.description'] = 'Select a currency for the order. If the preferred currency isn\'t listed, ensure it\'s "Enabled for product pricing" in the configuration tab.';
$_lang['commerce.order.create.user.description'] = 'Select a user to be the customer for the order.';

$_lang['commerce.order_date'] = 'Bestelldatum';
$_lang['commerce.order_title'] = 'Bestellung #[[+id]]';
$_lang['commerce.status_updated_on'] = 'Status aktualisiert am';
$_lang['commerce.status_updated_by'] = 'Status aktualisiert von';
$_lang['commerce.menu.orders_draft'] = 'Entwurf';
$_lang['commerce.menu.orders_processing'] = 'Wird verarbeitet';
$_lang['commerce.menu.orders_completed'] = 'Abgeschlossen';
$_lang['commerce.menu.orders_cancelled'] = 'Abgebrochen';
$_lang['commerce.menu.orders_unknown'] = 'Unbekannt';

// Order logs
$_lang['commerce.order.log'] = 'Protokoll';
$_lang['commerce.order.log_title'] = 'Log für Bestellung #[[+id]]';
$_lang['commerce.log.public'] = 'Öffentlich?';
$_lang['commerce.log.message'] = 'Log-Meldung';
$_lang['commerce.log.action_by'] = 'Aktion von';

// Order messages
$_lang['commerce.recipient'] = 'Empfänger';
$_lang['commerce.recipient.description'] = 'An wen die E-Mail verschickt werden soll. Mehrere Empfänger durch Komma-separierte E-Mail-Adressen Eingabe möglich. Wird dieses Feld frei gelassen, wird die E-Mail-Adresse aus der Kunden Rechnungs-Adresse genutzt.';
$_lang['commerce.bcc'] = 'BCC';
$_lang['commerce.bcc.description'] = 'Zusätzliche E-Mail-Adressen zum Empfang einer Kopie der E-Mail. Mehrere Empfänger durch Komma-separierte E-Mail-Adressen Eingabe möglich.';
$_lang['commerce.from'] = 'Von';
$_lang['commerce.sent'] = 'Gesendet';
$_lang['commerce.message_key'] = 'Message Key';
$_lang['commerce.message_key.description'] = 'Optional: Set a unique key here for this type of message. This allows modules that modify emails to recognise which is being sent.';
$_lang['commerce.attach_invoice'] = 'Rechnung anhängen';
$_lang['commerce.attach_invoice.description'] = 'Wenn diese Option aktiviert ist, die PDF-Rechnungserstellung ordnungsgemäß eingerichtet wurde und eine Rechnung *vor* dieser Nachricht erstellt worden ist, wird die Rechnung angehängt.';
$_lang['commerce.send_async'] = 'Send Asynchronously';
$_lang['commerce.send_async.description'] = 'When enabled, the email will be sent through the Commerce Scheduler in a separate background process. This is recommended for emails triggered by the checkout to avoid a performance penalty. Because the scheduler (cron job) only triggers once a minute, it will take up to a minute longer for emails to arrive when sent. When disabled, or if the scheduler is not configured properly, emails will still be sent synchronously.';
$_lang['commerce.message_was_sent'] = 'Nachricht gesendet!';
$_lang['commerce.message_error_sending'] = 'Beim Senden der Nachricht ist ein Fehler aufgetreten. Bitte überprüfen Sie das Fehlerprotokoll für Details.';
$_lang['commerce.message_not_found'] = 'Die Nachricht konnte nicht gefunden werden oder wurde bereits gesendet.';
$_lang['commerce.content'] = 'Inhalt';
$_lang['commerce.content_description'] = 'Das Twig-Template, das zum Generieren des Inhalts verwendet wird. Detaillierte Informationen zu den verfügbaren Daten und Strukturen finden Sie in der Dokumentation. Um ein Template aus einer Datei einzubinden, verwenden Sie das extend-Tag folgendermaßen: {% extend "path/to/template.twig" %} ';
$_lang['commerce.create_message'] = 'Nachricht erstellen';
$_lang['commerce.view_message_content'] = 'Nachricht anzeigen';
$_lang['commerce.message_not_sent'] = '<em>Nicht gesendet.</em>';
$_lang['commerce.message.send_now'] = 'Nachricht sofort senden';
$_lang['commerce.message.send_now.description'] = 'Deaktivieren Sie diese Option, um die Nachricht als Entwurf zu speichern, sodass sie zu einem späteren Zeitpunkt manuell gesendet werden kann.';
$_lang['commerce.email.subject'] = 'Betreff';
$_lang['commerce.email.settings'] = 'E-Mail-Einstellungen';
$_lang['commerce.email.settings_description'] = 'Wenn die Status-Änderung ausgeführt wird, wird eine neue e-Mail-Nachricht erzeugt und via Bestellungs-Benachrichtigung versendet. <a href="https://docs.modmore.com/en/Commerce/v1/Statuses/Email_Action.html" target="_blank"> Lesen Sie mehr über Email-Aktionen</a>';
$_lang['commerce.comOrderEmailMessage'] = 'E-Mail-Nachricht';
$_lang['commerce.send_comOrderEmailMessage'] = 'E-Mail-Nachricht erstellen';
$_lang['commerce.comOrderInternalMessage'] = 'Interne Notiz';
$_lang['commerce.send_comOrderInternalMessage'] = 'Interne Notiz erstellen';
$_lang['commerce.email.order_rcvd.header'] = 'Vielen Dank für Ihre Bestellung!';
$_lang['commerce.email.order_rcvd.subject'] = 'Vielen Dank für Ihre Bestellung bei [[+name]] (Bestellung-Nr. [[+id]])';
$_lang['commerce.email.order_rcvd.preheader'] = 'Wir haben Ihre Bestellung unter [[+name]] mit der Auftragsnummer [[+id]] erhalten.';
$_lang['commerce.email.order_rcvd.hello'] = 'Hallo [[+name]],';
$_lang['commerce.email.order_rcvd.received'] = 'Wir haben Ihre Bestellung an [[+name]] mit der Auftragsnummer <b>[[+id]]</b> erhalten. Im Weiteren finden Sie eine Zusammenfassung Ihrer Bestellung.';
$_lang['commerce.email.order_rcvd.footnote'] = 'Sobald Ihre Bestellung versendet wurde, werden wir Sie per E-Mail informieren.';

$_lang['commerce.email.order_rcvdmerch.header'] = 'Neue Bestellung [[+id]] von [[+name]]';
$_lang['commerce.email.order_rcvdmerch.subject'] = 'Neue Bestellung [[+id]] auf [[+site_name]] von [[+name]]';
$_lang['commerce.email.order_rcvdmerch.preheader'] = 'Neue Bestellung von [[+name]] auf [[+site_name]] erhalten.';
$_lang['commerce.email.order_rcvdmerch.received'] = '[[+name]] hat eine neue Bestellung auf [[+site_name]] mit einer Gesamtsumme in Höhe von [[+total]] getätigt. Die Bestelldetails werden unten aufgeführt.';
$_lang['commerce.email.order_rcvdmerch.view_order_in_manager'] = 'Zeige und bearbeite diese Bestellung in deinem Dashbord.';

$_lang['commerce.email.order_created.header'] = 'A new order has been created for you.';
$_lang['commerce.email.order_created.subject'] = 'New Order Created - Confirmation and Payment Requested';
$_lang['commerce.email.order_created.preheader'] = 'New Order Created - Payment Requested';
$_lang['commerce.email.order_created.hello'] = 'Hi [[+name]],';
$_lang['commerce.email.order_created.request_payment'] = 'The order details are included below. After confirming that everything is correct, you can <a href="[[+payment_url]]" target="_blank" rel="noopener">pay for the order</a>.';

$_lang['commerce.email.shipping.subject'] = 'Ihre Bestellungist auf dem Weg ([[+id]])';
$_lang['commerce.email.shipping.preheader'] = 'Ihre Bestellung bei [[+name]] wurde vorbereitet und ist versandfertig.';
$_lang['commerce.email.shipping.header'] = 'Ihre Bestellung ist auf dem Weg!';
$_lang['commerce.email.shipping.hello'] = 'Hallo [[+name]],';
$_lang['commerce.email.shipping.onitsway'] = 'Ihre Bestellung <b>[[+id]]</b> befindet sich im Warenausgang und ist so gut wie unterwegs.';
$_lang['commerce.email.shipping.tracking_reference'] = 'Sendungsverfolgungsreferenz: [[+reference]]';
$_lang['commerce.email.shipping.tracking_link'] = 'Verfolgen Sie Ihre Bestellung';
$_lang['commerce.email.shipping.footnote'] = 'Wenn Sie mit Ihrem Einkauf nicht zufrieden sind, kontaktieren Sie bitte unseren Kundendienst, sodass wir Ihnen helfen können.';

$_lang['commerce.send_comOrderTemplatedEmailMessage'] = 'Erstellen Sie eine formatierte Email';
$_lang['commerce.comOrderTemplatedEmailMessage'] = 'Formatierte E-Mail Nachricht';
$_lang['commerce.templatedmessage.content_description'] = 'Der Text von E-mail. Dies wird automatisch in die Email eingetragen werden. Liniebrueche und Verbindungen werden automatisch dazu konvertiert. ';
$_lang['commerce.templatedmessage.markdown'] = 'Punktuation Verwenden';
$_lang['commerce.templatedmessage.markdown_tips'] = '<p>For advanced formatting, you may use Markdown syntax in the message content. Markdown lets you use special characters to apply formatting.</p>
<ul class="c ui list">
    <li>For <em>italic text</em>, wrap the text with underscores: <code>_my text_</code></li>
    <li>For <b>bold text</b>, wrap the text with asterix: <code>*bold text*</code></li>
    <li>For <a href="#">links</a>, you can either include the link which is automatically made clickable, or you can use the advanced syntax to set the link text: <code style="white-space: nowrap">[link text](https://page.to/link/to)</code></li>
</ul>
<p><a href="https://www.markdownguide.org/basic-syntax/" target="_blank" rel="noopener">Learn more about Markdown syntax</a></p>';

// Products
$_lang['commerce.product'] = 'Produkt';
$_lang['commerce.product_title'] = 'Produkt [[+sku]]';
$_lang['commerce.product.order_items'] = 'Bestellungen mit diesem Produkt';
$_lang['commerce.product.overview'] = 'Übersicht';
$_lang['commerce.products'] = 'Produkte';
$_lang['commerce.all_products'] = 'Alle Produkte';
$_lang['commerce.bundle_products'] = 'Bündel';
$_lang['commerce.product_summary'] = 'Produktübersicht';
$_lang['commerce.target'] = 'Ziel';
$_lang['commerce.orderitem.add'] = 'Auftragsposition hinzufügen';
$_lang['commerce.orderitem.edit'] = 'Bearbeite diese Auftragsposition';
$_lang['commerce.orderitem.delete'] = 'Entferne diese Auftragsposition';
$_lang['commerce.orderitem.unlink_warning'] = 'Unlinking Product';
$_lang['commerce.orderitem.unlink_warning_desc'] = 'This order item is currently linked to a product. Editing this form directly will unlink it.';
$_lang['commerce.product.add'] = 'Produkt hinzufügen';
$_lang['commerce.product.edit'] = 'Produkt bearbeiten';
$_lang['commerce.product.update'] = 'Update Product';
$_lang['commerce.product.duplicate'] = 'Produkt duplizieren';
$_lang['commerce.product.duplicate_failed'] = 'Ein Fehler ist aufgetreten beim Versuch, das originale Produkt zu duplizieren.';
$_lang['commerce.product.view_details'] = 'Produkt-Details anzeigen';
$_lang['commerce.product.view'] = 'Produkt anzeigen';
$_lang['commerce.product.select'] = 'Produkt wählen';
$_lang['commerce.product.edit_in_catalog'] = 'Im Katalog bearbeiten';
$_lang['commerce.product.sold_count'] = '[[+quantity]]&nbsp;Produkte';
$_lang['commerce.product.delete'] = 'Produkt löschen';
$_lang['commerce.product.delete_named'] = 'Produkt "[[+name]]" ([[+sku]], #[[+id]]) löschen';
$_lang['commerce.product.not_found'] = 'Das gewünschte Produkt konnte nicht gefunden werden.';
$_lang['commerce.resourceproduct.target'] = 'Resource ID';
$_lang['commerce.resourceproduct.target_desc'] = 'Die ID des Resource-Objekts, von dem dieses Produkt seine Informationen bezieht. Produkt-SKU, Name, Beschreibung und Preis werden automatisch abgerufen, wenn das Produkt in den Warenkorb gelegt oder der Produkt Datensatz gespeichert wird.';
$_lang['commerce.comProduct'] = 'Produkt';
$_lang['commerce.add_comProduct'] = 'Produkt hinzufügen';
$_lang['commerce.comResourceProduct'] = 'Resource-Produkt';
$_lang['commerce.add_comResourceProduct'] = 'Resource-Produkt hinzufügen';
$_lang['commerce.comProductBundle'] = 'Produkt-Bündel';
$_lang['commerce.add_comProductBundle'] = 'Produkt-Bündel hinzufügen';
$_lang['commerce.comProductMatrixProduct'] = 'Produkt in einer Produktmatrix';

// Dashboard
$_lang['commerce.dashboard'] = 'Dashboard';
$_lang['commerce.last_5_orders'] = 'Letzte 5 Bestellungen';
$_lang['commerce.top_5_products'] = 'Top 5 Produkte';

// Payment methods
$_lang['commerce.payment_method'] = 'Zahlungsart';
$_lang['commerce.add_payment_method'] = 'Zahlungsart hinzufügen';
$_lang['commerce.new_payment_method'] = 'Neue Zahlungsart';
$_lang['commerce.edit_payment_method'] = 'Zahlungsart bearbeiten';
$_lang['commerce.delete_payment_method'] = 'Zahlungsart löschen';
$_lang['commerce.delete_payment_method_named'] = 'Zahlungsart "[[+name]]" (#[[+id]]) löschen';
$_lang['commerce.comPaymentMethod'] = 'Standard-Zahlungsart';
$_lang['commerce.gateway'] = 'Gateway';
$_lang['commerce.paid_with'] = 'Bezahlt mit';
$_lang['commerce.class'] = 'Klasse';

// Statuses
$_lang['commerce.color'] = 'Farbe';
$_lang['commerce.add_status'] = 'Status hinzufügen';
$_lang['commerce.edit_status'] = 'Status bearbeiten';
$_lang['commerce.new_status'] = 'Neuer Status';
$_lang['commerce.delete_status'] = 'Status löschen';
$_lang['commerce.delete_status_named'] = 'Status "[[+name]]" (#[[+id]]) löschen';
$_lang['commerce.state'] = 'Bestellstatus';
$_lang['commerce.state_new'] = 'Entwurf';
$_lang['commerce.state_draft'] = 'Entwurf';
$_lang['commerce.state_processing'] = 'In Verarbeitung';
$_lang['commerce.state_completed'] = 'Abgeschlossen';
$_lang['commerce.state_cancelled'] = 'Abgebrochen';
$_lang['commerce.state_refunded'] = 'Rückerstattet';
$_lang['commerce.status_label'] = 'Status Label';
$_lang['commerce.status_set_default_draft'] = 'Als neuen Bestellstatus setzen';
$_lang['commerce.status_set_default_draft.wrong_state'] = 'Der verfügbare Status ist nicht auf den Entwurfs-Status festgelegt.';
$_lang['commerce.status_set_default_draft.updated'] = 'Status <b>[[+status]]</b> ist jetzt als Standard-Status gesetzt. Neue Bestellungen erhalten diesen Status während des Bezahlvorgangs bis die Bezahlung eingegangen ist.';
$_lang['commerce.status_is_default_draft'] = 'Wird für neue Bestellungen verwendet';
$_lang['commerce.status_change_is_paid_default'] = 'Wird ausgeführt, wenn ein Kunde eine Bestellung abschließt';
$_lang['commerce.set_paid_change'] = 'Wird benutzt, wenn ein Kunde eine Bestellung abschließt';
$_lang['commerce.set_paid_change.wrong_source'] = 'Die Statusänderungen für Zahlungen konnten nicht festgelegt werden, weil die zur Verfügung gestellte Statusänderung nicht von dem neuen Bestellstatus stammt.';
$_lang['commerce.set_paid_change.updated'] = 'Die Standard-Status-Änderung für Zahlungen wurde in <b>[[+change]]</b> geändert. Wenn neue Bestellungen bezahlt werden, greift diese Status-Änderung.';
// Status
$_lang['commerce.status_not_found'] = 'Status nicht gefunden.';
$_lang['commerce.status.name_description'] = 'Name, der im Händler-Dashboard und dem Kunden angezeigt wird.';
$_lang['commerce.status.color_description'] = 'Farbe, in der der Status auf dem Dashboard erscheinen wird in hexadezimaler Notation (#ddd, #ff9900, etc.).';
$_lang['commerce.status.color_error'] = 'Angabe der Farbe im Hexadezimal Format erforderlich.';
$_lang['commerce.status.state_description'] = 'Der Status definiert den Zustand der Bestellung und wirkt sich auf mögliche Änderungen und Aktionen, die an der Bestellung vorgenommen werden können, aus. In den meisten Fällen sollte das "In Bearbeitung" oder "Abgeschlossen" sein.';
// Status Change
$_lang['commerce.statuschange'] = 'Statusänderung';
$_lang['commerce.statuschanges'] = 'Statusänderungen';
$_lang['commerce.change_not_found'] = 'Statusänderung nicht gefunden.';
$_lang['commerce.change_status'] = 'Ändere den Status: ';
$_lang['commerce.status_changed'] = 'Der Status der Bestellung wurde von [[+from]] zu [[+to]] geändert.';
$_lang['commerce.status_not_changed_error'] = 'Oh oh, beim Ändern des Bestell-Status ist leider etwas schief gegangen.';
$_lang['commerce.statuschange.notavailable'] = 'Die gewünschte Status-Änderung wurde nicht gefunden oder ist für diese Bestellung nicht verfügbar. Möglicherweise wurde der Bestell-Status bereits geändert.';
$_lang['commerce.status.add_change'] = 'Statusänderung hinzufügen';
$_lang['commerce.statuschange.manage'] = 'Statusänderung und Aktionen verwalten';
$_lang['commerce.statuschange.edit'] = 'Statusänderung bearbeiten';
$_lang['commerce.statuschange.delete'] = 'Statusänderung löschen';
$_lang['commerce.delete_statuschange_named'] = 'Statusänderung "[[+name]]" (#[[+id]]) löschen';
$_lang['commerce.status.add_change_title'] = 'Statusänderung hinzufügen von [[+source]]';
$_lang['commerce.statuschange.name_description'] = 'Der Name wird im Händler-Dashboard angezeigt, wenn Sie eine Bestellung ansehen, die im Ur-Zustand ist.';
$_lang['commerce.statuschange.target'] = 'Ziel-Status';
$_lang['commerce.statuschange.target_description'] = 'Wenn die Statusänderung und seine Aktionen ausgeführt wurden, ist dies der Status, in dem die Bestellung getätigt wird.';
$_lang['commerce.statuschange.source'] = 'Quelle';
$_lang['commerce.statuschange.source_description'] = 'Der Ausgangsstatus, von dem aus Sie diese Statusänderung auslösen können.';
$_lang['commerce.statuschangeaction'] = 'Statusänderungs-Aktion';
$_lang['commerce.statuschangeactions'] = 'Statusänderungs-Aktionen';
$_lang['commerce.statuschangeaction.add'] = 'Statusänderungs-Aktion hinzufügen';
$_lang['commerce.statuschangeaction.edit'] = 'Statusänderungs-Aktion bearbeiten';
$_lang['commerce.statuschangeaction.delete'] = 'Statusänderungs-Aktion löschen';
$_lang['commerce.delete_statuschangeaction_named'] = 'Statusänderungs-Aktion "[[+name]]" (#[[+id]]) löschen';
$_lang['commerce.comStatusChangeActionEmail'] = 'Senden Sie eine E-Mail';
$_lang['commerce.add_comStatusChangeActionEmail'] = 'E-Mail versenden';
$_lang['commerce.comStatusChangeActionEvent'] = 'Trigger-Event';
$_lang['commerce.event_name'] = 'Name von Erreignis ';
$_lang['commerce.event_name.description'] = 'The string representation (constants not supported) for the event to fire. This should be sufficiently unique and should NOT be a core event to ensure modules work as expected.';
$_lang['commerce.add_comStatusChangeActionEvent'] = 'Event-Trigger-Action hinzufügen';
$_lang['commerce.comStatusChangeActionInvoice'] = 'PDF-Rechnung erstellen';
$_lang['commerce.add_comStatusChangeActionInvoice'] = 'PDF-Rechnung erstellen';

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
$_lang['commerce.tax'] = 'Steuer';
$_lang['commerce.vat'] = 'MwSt.';
$_lang['commerce.tax_collected'] = 'Erhobene Steuer';
$_lang['commerce.tax_rate'] = 'Steuersatz';
$_lang['commerce.tax_rate_key'] = 'Steuersatz-Schlüssel';
$_lang['commerce.tax_rate_percentage'] = 'Prozentsatz';
$_lang['commerce.tax_rates'] = 'Steuersätze';
$_lang['commerce.tax_rates_intro'] = 'Module steuern in Commerce verschiedene Steuersätze. Diese werden dort verwaltet und das Modul entscheidet, wann welcher Steuersatz anzuwenden ist. In dieser Sektion ist eine Übersicht über Steuersätze und ihre internen Schlüssel.';
$_lang['commerce.add_tax_rate'] = 'Steuersatz hinzufügen';
$_lang['commerce.edit_tax_rate'] = 'Steuersatz bearbeiten';
$_lang['commerce.taxed_amount'] = 'Besteuerter Betrag'; // The amount that the tax was calculated over, i.e. the base amount
$_lang['commerce.tax_amount'] = 'Steuerbetrag'; // The amount of tax collected
$_lang['commerce.percentage'] = 'Prozentsatz';
$_lang['commerce.is_inclusive'] = 'Inkl. MwSt.'; // Boolean yes/no if the tax was added on top of the base amount, or if it was calculated as a part of it

$_lang['commerce.tax_group'] = 'Steuergruppe'; // Tax groups are a type of tax category. They are assigned to a product, and contain Tax Rules that dynamically determine the tax rate to be charged.
$_lang['commerce.tax_groups'] = 'Steuergruppen';
$_lang['commerce.number_of_rules'] = '# der Regeln'; // the count of tax rules assigned to a tax group
$_lang['commerce.add_tax_group'] = 'Steuergruppe hinzufügen';
$_lang['commerce.edit_tax_group'] = 'Steuergruppe bearbeiten';
$_lang['commerce.delete_tax_group'] = 'Steuergruppe löschen';
$_lang['commerce.delete_tax_group_named'] = 'Steuergruppe "[[+name]]" (#[[+id]]) löschen';
$_lang['commerce.set_default_tax_group'] = 'Als Standard-Steuergruppe festlegen';
$_lang['commerce.set_default_tax_group.updated'] = 'Die Standard-Steuergruppe wurde auf [[+tax_group]] gesetzt!';
$_lang['commerce.tax_group_not_found'] = 'Das gewünschte Steuergruppe konnte nicht gefunden werden.';
$_lang['commerce.manage_tax_rules'] = 'Steuersatz-Regeln verwalten';
$_lang['commerce.tax_rules'] = 'Steuersatz-Regeln';
$_lang['commerce.priority'] = 'Priorität';
$_lang['commerce.condition'] = 'Bedingung';
$_lang['commerce.condition_field'] = 'Feldname';
$_lang['commerce.condition_value'] = 'Wert';
$_lang['commerce.conditions'] = 'Bedingungen';
$_lang['commerce.conditions.desc'] = 'The conditions for this rule to be used. All listed conditions must be true, or the next rule will be used instead. For the field name, you can optionally prefix with "shipping_address.", "billing_address.", or "order." to target specific data. You can also target custom properties with a "properties." prefix, and combine them like "shipping_address.properties.". Custom order fields can be accessed with a "order_field." prefix. Without any prefixes, the condition will first check for a matching field in the order, then the billing address, and finally the expected address.';
$_lang['commerce.rate_provider'] = 'Steuersatz Anbieter'; // The Rate Provider is an entity that handles determining the actual tax rate. Each rule in a group is assigned to a tax provider, such as EU VAT, TaxJar or Manual. While the tax rules determine when a rate provider is called (and with what options), the rate provider is the place where the actual tax percentage is determined.
$_lang['commerce.rate_provider_options'] = 'Steuersatz-Anbieter Optionen';
$_lang['commerce.rate_provider.manual'] = 'Manueller Steuersatz';
$_lang['commerce.rate_provider.euvat'] = 'Europäische Union MwSt.-Sätze';
$_lang['commerce.rate_provider.taxjar'] = 'US Sales Tax (über TaxJar)';
$_lang['commerce.add_tax_rule'] = 'Steuersatz-Regel hinzufügen';
$_lang['commerce.edit_tax_rule'] = 'Steuersatz-Regel bearbeiten';
$_lang['commerce.delete_tax_rule'] = 'Steuersatz-Regel löschen';
$_lang['commerce.delete_tax_rule_named'] = 'Steuersatz-Regel #[[+id]] löschen';

$_lang['commerce.condition.always'] = 'Immer';
$_lang['commerce.condition.never'] = 'Nie';
$_lang['commerce.condition.equals'] = 'entspricht';
$_lang['commerce.condition.not_equals'] = 'ist nicht gleich';
$_lang['commerce.condition.in'] = 'ist in';
$_lang['commerce.condition.not_in'] = 'ist nicht in';
$_lang['commerce.condition.empty'] = 'ist leer';
$_lang['commerce.condition.not_empty'] = 'ist nicht leer';
$_lang['commerce.condition.greater_than'] = 'ist größer als';
$_lang['commerce.condition.less_than'] = 'ist weniger als';
$_lang['commerce.condition.in_european_union'] = 'ist in der Europäischen Union';
$_lang['commerce.condition.not_in_european_union'] = 'ist nicht in der Europäischen Union';

// Transactions
$_lang['commerce.manual_transaction'] = 'Schriftliche Transaktion ';
$_lang['commerce.add_manual_transaction'] = 'Eine Transaktion Haendig Zufuegen ';
$_lang['commerce.add_manual_transaction.description'] = 'Wenn Sie eine manuelle Transaktion zufuegen, wird Commerce kein Geld uebertragen Sie werden dies benutzen wenn Sie eine Bestellung von Produkt (oder Teil davon) rueckerstellen. Der Status von Bestellung wird nicht automatisch geaendert werden. Der Status von Bezahlung ( Rueckerstellung, bezahlt, oder nicht bezahlt) werden aktualisiert werden, nach der Erstellung oder Aktualisierung einer Transaktion. ';
$_lang['commerce.edit_transaction'] = 'Transaktion ausstellen/edieren';
$_lang['commerce.transaction'] = 'Transaktion';
$_lang['commerce.transactions'] = 'Transaktionen';
$_lang['commerce.transaction_status.0'] = 'Unbekannt';
$_lang['commerce.transaction_status.1'] = 'Fehlgeschlagen';
$_lang['commerce.transaction_status.2'] = 'Abgebrochen';
$_lang['commerce.transaction_status.3'] = 'Neu';
$_lang['commerce.transaction_status.4'] = 'Wird verarbeitet';
$_lang['commerce.transaction_status.5'] = 'Abgeschlossen';
$_lang['commerce.transaction_description'] = 'Bestellung [[+order]] bei [[+site_name]]';
$_lang['commerce.transaction_fee'] = 'Transaktionsgebühr';
$_lang['commerce.view_transaction'] = 'Transaktionsdetails anzeigen';
$_lang['commerce.view_transaction_log'] = 'Transaktionsprotokoll anzeigen';
$_lang['commerce.transaction_gateway_information'] = 'Details zur Zahlungsart';
$_lang['commerce.transactionlog.source'] = 'Quelle';
$_lang['commerce.transactionlog.source_checkout'] = 'Kasse';
$_lang['commerce.transactionlog.source_webhook'] = 'Webhook';
$_lang['commerce.transactionlog.source_gateway'] = 'Gateway';
$_lang['commerce.transactionlog.source_internal'] = 'Intern';
$_lang['commerce.transactionlog.source_dashboard'] = 'Dashboard';

// Menus
$_lang['commerce.menu.configuration'] = 'Konfiguration';
$_lang['commerce.menu.configuration_general'] = 'Allgemein';
$_lang['commerce.menu.configuration_statuses'] = 'Status';
$_lang['commerce.menu.configuration_payment_methods'] = 'Zahlungsarten';
$_lang['commerce.menu.configuration_shipping_methods'] = 'Versandarten';
$_lang['commerce.menu.configuration_modules'] = 'Module';
$_lang['commerce.menu.about'] = 'Über Commerce';
$_lang['commerce.menu.data_sharing'] = 'Daten Senden';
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
$_lang['commerce.about.l1'] = 'Commerce ist ein MODX extra entwickelt von <a href="https://www.modmore.com/commerce/" target="_blank" rel="noopener">modmore</a> seit 2015.';
$_lang['commerce.about.open_source_libraries'] = 'Open Source Bibliotheken';
$_lang['commerce.about.open_source_libraries.intro'] = 'Commerce nutzt verschiedene Open Source-Bibliotheken. Wir sind jedem Betreuer und Mitwirkenden sehr dankbar für die Arbeit, die sie in ihren jeweiligen Bibliotheken leisten, und dafür, dass sie für andere verfügbar sind. Nachfolgend finden Sie eine Liste der aktuell installierten PHP-Bibliotheken mit der spezifischen Versionsnummer, Lizenz und einen Link, um mehr zu erfahren, falls verfügbar.';
$_lang['commerce.about.open_source_libraries.others'] = 'Andere Bibliotheken, die in Commerce verwendet werden, umfassen:';

// Address fields
$_lang['commerce.address'] = 'Adresse';
$_lang['commerce.address.name'] = 'Vollständiger Name';
$_lang['commerce.address.fullname'] = 'Vollständiger Name';
$_lang['commerce.address.firstname'] = 'Vorname';
$_lang['commerce.address.lastname'] = 'Nachname';
$_lang['commerce.address.email'] = 'E-Mail-Adresse';
$_lang['commerce.address.company'] = 'Firma';
$_lang['commerce.address.address'] = 'Adresse';
$_lang['commerce.address.address1'] = 'Adresse';
$_lang['commerce.address.address2'] = 'Adresse (Zeile 2)';
$_lang['commerce.address.address3'] = 'Adresse (Zeile 3)';
$_lang['commerce.address.zip'] = 'Postleitzahl';
$_lang['commerce.address.city'] = 'Stadt';
$_lang['commerce.address.state'] = 'Bundesland';
$_lang['commerce.address.country'] = 'Land';
$_lang['commerce.address.phone'] = 'Telefonnummer';
$_lang['commerce.address.mobile'] = 'Mobil';
$_lang['commerce.address.optional'] = '(optional)';
$_lang['commerce.address.notes'] = 'Anmerkungen';
$_lang['commerce.country'] = 'Land';
$_lang['commerce.countries'] = 'Länder';
$_lang['commerce.weight'] = 'Gewicht';
$_lang['commerce.weight_unit'] = 'Gewichtseinheit';
$_lang['commerce.weights'] = 'Gewichte';
$_lang['commerce.weight_from'] = 'Gewicht von';
$_lang['commerce.weight_until'] = 'Gewicht bis';
$_lang['commerce.min_weight'] = 'Mindestgewicht für Bestellung'; // The minimum weight for an order to have access to this shipping method
$_lang['commerce.max_weight'] = 'Maximalgewicht für Bestellung'; // The minimum weight for an order to have access to this shipping method

// Delivery types
$_lang['commerce.checkout_description'] = 'Beschreibung bei Bezahlvorgang';
$_lang['commerce.checkout_description_description'] = 'Eine Kurzbeschreibung, die während des Bestellvorgangs bei der Frage nach der Liefermethode angezeigt wird.';
$_lang['commerce.delivery'] = 'Lieferung';
$_lang['commerce.delivery_type'] = 'Liefermethode';
$_lang['commerce.delivery_types'] = 'Liefermethoden';
$_lang['commerce.set_default_delivery_type'] = 'Als Standard festlegen';
$_lang['commerce.set_default_delivery_type.updated'] = 'Standard-Versandmethode geändert auf [[+delivery_type]].';
$_lang['commerce.delivery_type_not_found'] = 'Versandmethode nicht gefunden';
$_lang['commerce.delivery_type.shipping_desc'] = 'Produkte und Versandmethoden sind verknüft durch die Liefermethode. Die Versandmethode wird bei Produkten mit der gleichen Liefermethode verfügbar.';
$_lang['commerce.delivery_type.product_desc'] = 'Produkte und Versandarten sind durch die Lieferart verbunden. Versandarten, die mit der jeweiligen Lieferart verbunden sind, werden im Checkout verfügbar sein.';
$_lang['commerce.delivery_types.add'] = 'Liefermethode hinzufügen';
$_lang['commerce.delivery_types.edit'] = 'Liefermethode bearbeiten';
$_lang['commerce.delivery_types.delete'] = 'Liefermethode löschen';
$_lang['commerce.delivery_types.delete_named'] = 'Liefermethode "[[+name]]" (#[[+id]]) löschen';
$_lang['commerce.add_comDeliveryType'] = 'Standard-Liefermethode hinzufügen';
$_lang['commerce.comDeliveryType'] = 'Standard-Liefermethode';
$_lang['commerce.delivery_type.shipping_step'] = 'Versand Schritt anzeigen';
$_lang['commerce.delivery_type.shipping_step.description'] = 'Soll bei Bestellungen, welche Produkte mit dieser Lieferart enthalten, der Versandschritt in der Kasse angezeigt werden? Wenn Sie "Erforderlich" wählen, wird der Versandschritt immer angezeigt, bei "Nie" wird er immer ausgeblendet und die günstigste passende Versandart wird automatisch ausgewählt. "Abhängig" zeigt den Versandschritt nur an, wenn mehr als eine Versandoption für die Bestellung verfügbar ist.';
$_lang['commerce.delivery_type.shipping_step.required'] = 'Erforderlich';
$_lang['commerce.delivery_type.shipping_step.depends'] = 'Abhängig';
$_lang['commerce.delivery_type.shipping_step.never'] = 'Nie';
// Shipping methods
$_lang['commerce.shippingmethods'] = 'Versandart';
$_lang['commerce.shippingmethods.add'] = 'Versandart hinzufügen';
$_lang['commerce.shippingmethods.edit'] = 'Versandart bearbeiten';
$_lang['commerce.shippingmethods.delete'] = 'Versandart löschen';
$_lang['commerce.shippingmethods.delete_named'] = 'Versandart "[[+name]]" (#[[+id]]) löschen';
$_lang['commerce.shippingmethods.name_description'] = 'Der Name der Versandart wie sie dem Kunden angezeigt wird.';
$_lang['commerce.shippingmethods.description_description'] = 'Eine optionale längere Beschreibung, die Kunden bei der Auswahl der Versandart angezeigt wird (abhängig von Ihrem Check-Out Design).';
$_lang['commerce.shippingmethods.pricing'] = 'Preise';
$_lang['commerce.shippingmethods.price_description'] = 'Fixpreis für die Versandart in Cent.';
$_lang['commerce.shippingmethods.price_percentage_description'] = 'Der Prozentsatz des Gesamtbestellwertes, der für den Versand aufgeschlagen wird. Wird mit bis zu vier Nachkommastellen definiert (z.B. 2.5 für eine 2,5%ige Gebühr).';
$_lang['commerce.shippingmethods.availability'] = 'Verfügbarkeit';
$_lang['commerce.shippingmethods.countries.description'] = 'Komma-separierte Liste von Länderschlüsseln, in denen diese Versandmethode angeboten wird.';
$_lang['commerce.comShippingMethod'] = 'Standard Versandart';
$_lang['commerce.add_comShippingMethod'] = 'Standard Versandart hinzufügen';
$_lang['commerce.comShippingMethodByCountry'] = 'Länderspezifische Versandart';
$_lang['commerce.comShippingMethodByWeight'] = 'Gewichtsspezifische Versandart';
$_lang['commerce.add_comShippingMethodByWeight'] = 'Gewichtsspezifische Versandart hinzufügen';
$_lang['commerce.add_comShippingMethodByCountry'] = 'Länderspezifische Versandart hinzufügen';

// Shipments
$_lang['commerce.shipments'] = 'Sendungen';
$_lang['commerce.shipment'] = 'Sendung';
$_lang['commerce.shipment.add'] = 'Sendung hinzufügen';
$_lang['commerce.shipment.edit'] = 'Sendung bearbeiten';
$_lang['commerce.shipment.delete'] = 'Sendung löschen';
$_lang['commerce.shipment.still_in_use'] = 'Die Sendung enthält noch Artikel, daher kann sie nicht gelöscht werden.';
$_lang['commerce.shipment.cant_edit'] = 'Es ist nicht möglich, eine Bestellung zu bearbeiten, die archiviert oder storniert wurde. Ändern Sie die Bestellung in einen anderen Status oder erstellen Sie stattdessen eine neue Bestellung.';
$_lang['commerce.tracking_reference'] = 'Sendungsverfolgung';
$_lang['commerce.shipment_type'] = 'Versandart';
$_lang['commerce.shipment_type.description'] = 'Erweiterbare Sendungsarten ermöglichen (automatisierte) Liefer- oder Fulfillment-Prozesse. Wenn eine Transportart zugeordnet wird, kann eine zusätzliche Konfiguration für die zugehörige Lieferart und/oder Produkte, die die Lieferart verwenden, verfügbar werden.';
$_lang['commerce.comOrderShipment'] = 'Standard-Versand';

// Editing address
$_lang['commerce.edit_address'] = 'Adresse bearbeiten';
$_lang['commerce.add_address'] = '[[+type]] hinzufügen';
$_lang['commerce.address_type'] = 'Adressentyp';

// Configuration checklist
$_lang['commerce.checklist.success'] = 'Sieht gut aus!';
$_lang['commerce.checklist.warning'] = 'Warnung';
$_lang['commerce.checklist.error'] = 'Fehler';
$_lang['commerce.checklist.products'] = 'Produkte erstellt';
$_lang['commerce.checklist.products_failed'] = 'Sie haben noch keine Produkte angelegt. Unter <a href="https://docs.modmore.com/en/Commerce/v1/Product_Catalog/index.html"> erfahren Sie mehr über die Produktanlage</a>.';
$_lang['commerce.checklist.shipping_methods'] = 'Versandarten';
$_lang['commerce.checklist.shipping_methods_failed'] = 'Es sind noch keine Versandarten eingerichtet oder sie wurden noch nicht für den Live-Modus aktiviert. <a href="https://docs.modmore.com/en/Commerce/v1/Shipping_Methods.html">Mehr zu Versand (Englisch)</a>.';
$_lang['commerce.checklist.shipping_methods_none'] = 'Für die Versandart <b>[[+delivery_type]]</b> sind keine Versandmethoden aktiviert';
$_lang['commerce.checklist.shipping_methods_none_under_total'] = 'Für die Versandart <b>[[+delivery_type]]</b> sind keine Versandmethoden für Bestellungen mit einer Gesamtsumme von weniger als [[+total]] aktiviert.';
$_lang['commerce.checklist.shipping_methods_none_over_total'] = 'Für die Versandart <b>[[+delivery_type]]</b> sind keine Versandmethoden für Bestellungen mit einer Gesamtsumme von mehr als [[+total]] aktiviert.';
$_lang['commerce.checklist.payment_methods'] = 'Zahlungsmethoden';
$_lang['commerce.checklist.payment_methods_failed'] = 'Es wurden noch keine Versandarten eingerichtet oder sie sind noch nicht für den Live-Modus aktiviert. <a href="https://docs.modmore.com/en/Commerce/v1/Payment_Methods/index.html">Mehr zu Versandarten erfahren</a>.';
$_lang['commerce.checklist.statuses'] = 'Status konfiguriert';
$_lang['commerce.checklist.statuses_failed'] = 'You haven\'t created any statuses yet. <a href="https://docs.modmore.com/en/Commerce/v1/Statuses/index.html">Learn more about statuses</a>.';
$_lang['commerce.checklist.statuses_draft_failed'] = 'The default status for draft orders either is not set, or it is set to a status that is not in the <code>new</code> state. <a href="https://docs.modmore.com/en/Commerce/v1/Statuses/index.html">Learn more about statuses</a>.';
$_lang['commerce.checklist.statuses_paid_change_failed'] = 'The default status change to execute when a draft order is paid is not set, or the status change does not belong to the configured draft status. <a href="https://docs.modmore.com/en/Commerce/v1/Statuses/index.html">Learn more about statuses</a>.';
$_lang['commerce.checklist.statuses_paid_status_failed'] = 'The target status for when the order is ready for processing does not exist, or is not a status assigned to the "Processing" state. <b>This will cause customers to enter an infinite loop after completing payment.</b> <a href="https://docs.modmore.com/en/Commerce/v1/Statuses/index.html">Learn more about statuses</a>.';
$_lang['commerce.checklist.license'] = 'Commerce Lizenz';
$_lang['commerce.checklist.license.invalid'] = 'This domain does not have a valid license.';
$_lang['commerce.checklist.license.development'] = 'Die Seite nutzt derzeit eine kostenfreie Entwicklerlizenz. Um den Live-Modus zu verwenden, muss die Seite auf der Live-Domain aktiviert und eine Lizenz zugewiesen werden.';
$_lang['commerce.checklist.coupons'] = 'Gutscheine konfiguriert';
$_lang['commerce.checklist.coupons_failed'] = 'Gutscheine sind zwar aktiviert, aber es existieren keine aktiven Gutscheine.';
$_lang['commerce.checklist.https'] = 'HTTPS-Check';
$_lang['commerce.checklist.https_generated_link_fail'] = 'Der durch MODX generierte Link zur Kasse (#[[+resource]]) unterstützt kein SSL.';
$_lang['commerce.checklist.https_curl_fail'] = 'Die Checkout-Seite konnte nicht über HTTPS ([[+url]]) angefordert werden. Auf CURL Fehler [[+error]] gestoßen: [[+message]]';
$_lang['commerce.checklist.https_status_fail'] = 'Status [[+code]] beim Versuch, die Kassenseite ([[+url]]) via HTTPS zu laden. ';
$_lang['commerce.checklist.currencies'] = 'Währungen';
$_lang['commerce.checklist.no_currencies'] = 'There are no currencies at all. Create them under Configuration > Currencies, or run the Commerce installer to create a standard set of currencies.';
$_lang['commerce.checklist.no_active_currencies'] = 'While there are currencies created, none of them are currently enabled for use with products. Navigate to Configuration > Currencies and enable the currency (or currencies) that you would like to define product pricing in.';
$_lang['commerce.checklist.default_currency_invalid'] = 'The default currency "[[+currency]]" does not exist. Configure the default currency at Configuration > Currencies or by editing the commerce.currency system setting.';
$_lang['commerce.checklist.context_currency_invalid'] = 'The currency "[[+currency]]" for context "[[+context]]" does not exist. Create it, or change the commerce.currency context setting on the [[+context]] context.';
$_lang['commerce.checklist.cron'] = 'Cron for Scheduler';
$_lang['commerce.checklist.scheduler_not_available'] = 'The scheduler is not available, indicating a cron job is not (or not correctly) configured. While you can use Commerce features without the scheduler, using it can boost the performance of the checkout and it may be required for certain extensions. If you\'ve only just enabled the required cron job, it may take a minute to register. <a href="https://docs.modmore.com/en/Commerce/v1/Scheduler/index.html">Learn more in the documentation.</a>';
$_lang['commerce.checklist.admin_template'] = 'Admin Template';
$_lang['commerce.checklist.admin_template.warning_msg'] = 'The admin templates have been copied to the following custom theme path(s): [[+paths]] This can potentially break the interface when updating Commerce and is not recommended.';

// Currencies
$_lang['commerce.currency'] = 'Währung';
$_lang['commerce.currencies'] = 'Währungen';
$_lang['commerce.add_currency'] = 'Währung hinzufügen';
$_lang['commerce.edit_currency'] = 'Währung bearbeiten';
$_lang['commerce.delete_currency'] = 'Währung löschen';
$_lang['commerce.delete_currency_named'] = 'Währung "[[+name]]" (#[[+id]]) löschen';
$_lang['commerce.set_default_currency'] = 'Als Standard festlegen';
$_lang['commerce.set_default_currency.updated'] = 'Abgeschlossen! [[+currency]] ist jetzt als Standardwährung festgelegt.';
$_lang['commerce.currency_not_found'] = 'Währung wurde nicht gefunden.';
$_lang['commerce.alpha_code'] = 'Alpha-Code';
$_lang['commerce.numeric_code'] = 'Zahlencode';
$_lang['commerce.subunits'] = 'Anzahl der Untereinheiten';
$_lang['commerce.subunits.description'] = 'Die Nachkommastellen, die eine Währung haben kann. In den meisten Fällen 2 (z. B. 29,95), für manche Wärhungen allerdings gar keine, oder sogar bis zu 8.';
$_lang['commerce.currency_prefix'] = 'Präfix';
$_lang['commerce.currency_prefix.description'] = 'In der Regel das Währungssymbol wie € oder $.';
$_lang['commerce.currency_suffix'] = 'Suffix';
$_lang['commerce.currency_suffix.description'] = 'Definiert, ob das Währungssymbol vor oder hinter dem Zahlwert erscheint ($50 bzw. 25€).';
$_lang['commerce.currency_formatting'] = 'Formatierung';
$_lang['commerce.decimal_point'] = 'Dezimalpunkt';
$_lang['commerce.decimal_point.description'] = 'Das Dezimaltrennzeichen, in der Regel ein Punkt oder Komma.';
$_lang['commerce.thousands_separator'] = 'Tausendertrennzeichen';
$_lang['commerce.thousands_separator.description'] = 'Der Tausender-Trenner, in der Regel ein Punkt, Komma oder Leerzeichen.';
$_lang['commerce.example_format'] = 'Beispiel-Format';
$_lang['commerce.currency_usage'] = 'Verwendet für';
$_lang['commerce.system_default'] = 'System-Standard';
$_lang['commerce.used_for_product_pricing'] = 'Produktpreis'; // Shown in the Currency grid under "Used for" when the currency is enabled and products can set their pricing in the currency

// Reports
$_lang['commerce.reports'] = 'Berichte';
$_lang['commerce.menu.reports_products'] = 'Produkte';
$_lang['commerce.menu.reports_financial'] = 'Finanziell';
$_lang['commerce.menu.reports_orders'] = 'Bestellungen';
$_lang['commerce.menu.reports_discounts'] = 'Rabatte';
$_lang['commerce.download_report'] = 'Bericht herunterladen';
$_lang['commerce.report_format'] = 'Berichtsformat';
$_lang['commerce.report_format.csv'] = 'CSV';
$_lang['commerce.report_format.xml'] = 'XML';
$_lang['commerce.report_format.json'] = 'JSON';
$_lang['commerce.report_format.xlsx'] = 'Excel 2007';
$_lang['commerce.report_format.xls'] = 'Excel 5';
$_lang['commerce.report_format.html'] = 'HTML';
$_lang['commerce.report.group_by_currency'] = 'Gruppieren nach Währung';
$_lang['commerce.report.sales'] = 'Tagesumsätze';
$_lang['commerce.report.sales.description'] = 'Zeigt die gesamten Verkäufe für einen bestimmten Zeitraum, gruppiert nach Tag.';
$_lang['commerce.report.products'] = 'Produkte';
$_lang['commerce.report.products.description'] = 'Vollständiger Export aller Produkt-Datensätze, die derzeit in Commerce gespeichert sind.';
$_lang['commerce.report.topproducts'] = 'Top-Produkte';
$_lang['commerce.report.topproducts.description'] = 'Erstellt einen Bericht mit allen Produktdatensätzen, einschließlich der verkauften Mengen und den Einnahmen die auf die Produkte zurückzuführen sind. Wenn Sie einen Zeitraum oder Zeitrahmen auswählen, werden nur Produkte, die in dieser Zeit verkauft wurden in den Bericht aufgenommen.';
$_lang['commerce.report.topproducts.quantity_bar'] = 'Balkendiagramm Mengen';
$_lang['commerce.report.topproducts.quantity_pie'] = 'Tortendiagramm Mengen';
$_lang['commerce.report.topproducts.revenue_bar'] = 'Balkendiagramm Summen';
$_lang['commerce.report.topproducts.revenue_pie'] = 'Tortendiagramm Gesamtsummen';
$_lang['commerce.report.orders'] = 'Bestellungen';
$_lang['commerce.report.orders.description'] = 'Full export of orders, including billing and shipping address. Purchased items can be included by checking the box and will cause a single order to be returned in multiple rows, in which the duplicate rows only contain the items.';
$_lang['commerce.report.addresses'] = 'Adressen';
$_lang['commerce.report.addresses.description'] = 'Full export of the addresses used in orders that are "Processing" or "Completed".';
$_lang['commerce.report.period'] = 'Zeitraum';
$_lang['commerce.report.period_from'] = 'Von';
$_lang['commerce.report.period_until'] = 'Bis';
$_lang['commerce.report.created_after'] = 'Erstellt nach';
$_lang['commerce.report.created_before'] = 'Erstellt vor';
$_lang['commerce.report.include_removed'] = 'Entfernte Elemente einschliessen';
$_lang['commerce.report.period.all'] = 'Gesamter Zeitraum';
$_lang['commerce.report.period.1y'] = '1 Jahr';
$_lang['commerce.report.period.6m'] = '6 Monate';
$_lang['commerce.report.period.3m'] = '3 Monate';
$_lang['commerce.report.period.1m'] = '1 Monat';
$_lang['commerce.report.period.1w'] = '1 Woche';
$_lang['commerce.report.period.3d'] = '72 Stunden';
$_lang['commerce.report.period.1d'] = '24 Stunden';
$_lang['commerce.report.total_sales'] = 'Gesamtumsatz';
$_lang['commerce.report.total_orders'] = 'Bestellungen gesamt';
$_lang['commerce.report.total_items'] = 'Gesamtzahl der Elemente';
$_lang['commerce.report.taxes_collected'] = 'Erhobene Steuer';
$_lang['commerce.report.taxes_collected.description'] = 'Gibt einen Bericht mit allen individuellen Steuerbezeichnungen der Artikel über die momentan bearbeiteten und abgeschlossenen Aufträge aus.';
$_lang['commerce.report.taxes_collected.order_created'] = 'Bestellung erstellt';
$_lang['commerce.report.tax_summary'] = 'Steuer-Zusammenfassung';
$_lang['commerce.report.tax_summary.description'] = 'Fasst die Steuern zusammen, die Ihren Kunden im selektierten Zeitraum auf alle Bestellungen, die in der Verarbeitung, abgeschlossen oder storniert sind, berechnet wurden.';
$_lang['commerce.report.coupons'] = 'Gutschein-Codes';
$_lang['commerce.report.coupons.description'] = 'Exportiert Gutscheincodes, die in einem bestimmten Zeitfenster erstellt wurde. Enthält u.a. wie oft der Gutschein genutzt wurde.';
$_lang['commerce.report.transactions'] = 'Transaktionen';
$_lang['commerce.report.transactions.description'] = 'Exportiert alle Transaktionen in einem bestimmten Zeitfenster.';
$_lang['commerce.report.productcustomers'] = 'Kunden die ein Produkt gekauft haben';
$_lang['commerce.report.productcustomers.description'] = 'Exportiert eine Liste von bestellten Artikeln, inkl. Adressen.';
$_lang['commerce.report.or_date_range'] = 'Oder wählen Sie einen bestimmten Zeitraum, wo die von und bis Termine inklusive sind.';
$_lang['commerce.report.group_on_country'] = 'Gruppiert nach Land';
$_lang['commerce.report.empty_filter'] = '(keine)';
$_lang['commerce.report.context'] = 'Kontext';
$_lang['commerce.report.include_items'] = 'Include additional rows with purchased items';

$_lang['commerce.gateway.test_mode'] = 'Test-Modus';
$_lang['commerce.gateway.authnet.api_login_id'] = 'Login ID';
$_lang['commerce.gateway.authnet.api_login_id.description'] = 'Login ID';
$_lang['commerce.gateway.authnet.transaction_key'] = 'Transaktions-Schlüssel';
$_lang['commerce.gateway.authnet.transaction_key.description'] = 'Der Transaktionsschlüssel wird serverseitig für die Live-Transaktionen genutzt. Ein neuer Schlüssel befindet sich auf Authorize.net  unter  Account > Settings > Security Settings > API Credentials & Keys.';
$_lang['commerce.gateway.authnet.client_key'] = 'Public Client Key';
$_lang['commerce.gateway.authnet.client_key.description'] = 'Der Public Client Key, der Kundenseitig genutzt werden kann. In der Händlerschnittstelle von Authorize.net zu finden bzw. zu erzeugen unter Account > Settings > Security Settings > General Security Settings > Manage Public Client Key.';
$_lang['commerce.gateway.authnet.test_mode.description'] = 'Zeigt an, ob die Zugangsdaten für Test- oder Live-Modus sind. Bitte beachten, dass die Bezahlmethode nur in dem jeweils dafür beabsichtigten Modus verfügbar ist.';
$_lang['commerce.gateway.authnet.developer_mode'] = 'Entwicklermodus';
$_lang['commerce.gateway.authnet.developer_mode.description'] = 'Der Test-Modus wird manchmal als "Entwickler-Modus" bezeichnet, wird aber separat konfiguriert. Bei aktiviertem Test-Modus bitte ebenfalls den Entwickler-Modus aktivieren.';
$_lang['commerce.gateway.braintree.publicKey'] = 'Öffentlicher Schlüssel';
$_lang['commerce.gateway.braintree.publicKey.description'] = 'Der öffentliche Schlüssel wird zur Authentifizierung verwendet und befindet sich im Braintree-Dashboard unter Settings > API > API Keys.';
$_lang['commerce.gateway.braintree.privateKey'] = 'Geheimer Schlüssel';
$_lang['commerce.gateway.braintree.privateKey.description'] = 'Der geheime Schlüssel wird für die serverseitige Kommunikation verwendet und befindet sich im Braintree-Dashboard unter Settings > API > API Keys.';
$_lang['commerce.gateway.braintree.merchantId'] = 'Händler-ID';
$_lang['commerce.gateway.braintree.merchantId.description'] = 'Die Händler-ID wird als Teil der Authentifizierung mit Braintree verwendet. Diese finden Sie unter Settings > API > Client Side Encryption.';
$_lang['commerce.gateway.braintree.testMode'] = 'Test-Modus';
$_lang['commerce.gateway.braintree.testMode.description'] = 'Aktivieren Sie diese Option, um die Sandbox-Umgebung zu verwenden, und lassen Sie sie deaktiviert, um die Live-Umgebung zu verwenden.';
$_lang['commerce.gateway.braintree.vaultManager'] = 'Enable Vault Manager';
$_lang['commerce.gateway.braintree.vaultManager.description'] = 'Allows logged-in customers to remove stored payment methods from the payment page.';
$_lang['commerce.gateway.braintree.paypal'] = 'PayPal Aktivieren
';
$_lang['commerce.gateway.braintree.paypal.description'] = 'Ermöglicht Kunden das Bezahlen mit PayPal.';
$_lang['commerce.gateway.braintree.threeDSecure'] = 'Enable 3D Secure';
$_lang['commerce.gateway.braintree.threeDSecure.description'] = 'Provides an additional layer of authentication for transactions by verifying the cardholder\'s identity using data supplied as well as the device the customer uses. This uses 3D Secure 2.0 if available, otherwise it falls back to 3D Secure 1.0.';
$_lang['commerce.gateway.braintree.threeDSecureRequired'] = 'Require 3D Secure Liability Shift';
$_lang['commerce.gateway.braintree.threeDSecureRequired.description'] = 'When checked, any payment attempt that does not successfully shift liability from the merchant to the card provider (i.e. a card that is not 3D Secure enrolled or verified) will be rejected. The customer will be asked to choose a different payment method if this happens.';
$_lang['commerce.gateway.braintree.kount'] = 'Enable Kount Advanced Fraud Tools';
$_lang['commerce.gateway.braintree.kount.description'] = 'Kount Advanced Fraud Tools passes customer information (payment and device information) to Kount to analyze transactions for suspected fraud. <strong><a target="_blank" href="https://articles.braintreepayments.com/guides/fraud-tools/advanced/overview#enabling-advanced-fraud-tools">This requires enabling Kount Advanced Fraud Tools in the Braintree Control Panel prior to enabling.</a></strong>';
$_lang['commerce.gateway.braintree.err_3ds_required'] = 'Sorry, either your card is not enrolled for 3D Secure authentication, or the authentication was not successful. Please try again or use a different payment method.';

$_lang['commerce.creditcard'] = 'Kreditkarte';
$_lang['commerce.creditcard_security'] = 'Kreditkarten-Sicherheit'; // security in the sense of 3dsecure or not
$_lang['commerce.creditcard_brand'] = 'Kreditkarten-Marke';
$_lang['commerce.payment'] = 'Zahlung';
$_lang['commerce.payments'] = 'Zahlungen';
$_lang['commerce.payment_type'] = 'Zahlungsart';
$_lang['commerce.initiated'] = 'Gestartet';
$_lang['commerce.paypal_reference'] = 'PayPal-Referenz';
$_lang['commerce.paypal_account'] = 'PayPal-Konto';
$_lang['commerce.paypal_account_status'] = 'PayPal-Kontostatus';
$_lang['commerce.paypal_seller_protection'] = 'PayPal-Verkäuferschutz';
$_lang['commerce.customer_name'] = 'Kundenname';
$_lang['commerce.customer_account'] = 'Konto'; // This is an account in the sense of a bank/checking account
$_lang['commerce.customer_bic'] = 'Bank Identifikations-Code';
$_lang['commerce.bitcoin_amount'] = 'Bitcoin-Betrag';
$_lang['commerce.bitcoin_rate'] = 'BTC-EUR-Wechselkurs';
$_lang['commerce.stripe_confirmation_method'] = 'Confirmation Method';
$_lang['commerce.stripe_created'] = 'Intent created on';
$_lang['commerce.stripe_payment_method'] = 'Zahlungsart ID';
$_lang['commerce.transfer_reference'] = 'Transfer-Referenz'; // e.g. bank transfer reference that the customer may see
$_lang['commerce.voucher'] = 'Gutschein'; // the number/reference for things like gift cards or coupons that were used
$_lang['commerce.issuer'] = 'Kartenherausgeber'; // issuer (brand) of a card or bank
$_lang['commerce.guest_checkout'] = 'Als Gast zur Kasse';
$_lang['commerce.profileId'] = 'Profile ID'; // Mollie profile ID

$_lang['commerce.gateway.multisafepay.api_key'] = 'API-Schlüssel';
$_lang['commerce.gateway.multisafepay.api_key.description'] = 'Der API Schlüssel für MultiSafePay befindet sich im Händler-Dashboard unter Settings > Website Settings.';
$_lang['commerce.gateway.multisafepay.locale'] = 'Gebietsschema';
$_lang['commerce.gateway.multisafepay.locale.description'] = 'Der ISO 639-1 Sprachcode, der für die Zahlungsseite verwendet werden soll. Standardwert en für Englisch.';
$_lang['commerce.gateway.multisafepay.test_mode.description'] = 'Aktivieren, um die Test-Umgebung zum testen zu verwenden. Bitte die Bezahlmethode(n) entsprechend aktivieren.';
$_lang['commerce.gateway.multisafepay.gateway'] = 'Gateway';
$_lang['commerce.gateway.multisafepay.gateway.any'] = 'Alle';
$_lang['commerce.gateway.multisafepay.gateway.description'] = 'Welchen Payment-Gateway verwenden? Wenn "Alle" ausgewählt ist, wird der Kunde auf eine MultiSafePay Seite umgeleitet, auf welcher er die Methode selbst wählen kann.';
$_lang['commerce.gateway.sagepay.vendor'] = 'Anbieter';
$_lang['commerce.gateway.sagepay.vendor.description'] = 'Der Name des verwendeten Kontos. Dies ist der primäre Benutzername, den Sie verwenden, um sich bei MySagePay anzumelden. ';
$_lang['commerce.gateway.sagepay.auth_note'] = 'Hinweis: SagePay benötigt die Server-IP Ihrer Website';
$_lang['commerce.gateway.sagepay.auth_note.description'] = 'Interessanterweise benötigt SagePay keine keine zusätzlichen API-Schlüssel oder Passwörter um zu funktionieren. Stattdessen werden Transaktionen nur basierend auf den Herstellernamen und der Server-IP akzeptiert. Sie müssen Ihre Server-IP in MySagePay unter Einstellungen > gültig IPs auf die Whitelist setzen. Folgeanfragen (z.B. Transaktionen zur Überprüfung oder Erstattung von Bestellungen) basieren auf auf zusätzlichen pro Transaktion versendeten, verschlüsselten Informationen.';
$_lang['commerce.VPSTxId'] = 'SagePay Transaktions-ID';
$_lang['commerce.SecurityKey'] = 'Transaktions-Sicherheitsschlüssel';
$_lang['commerce.returnUrl'] = 'Rückgabe-URL';
$_lang['commerce.gateway.mollie.api_key'] = 'API-Schlüssel';
$_lang['commerce.gateway.mollie.api_key.description'] = 'The API Key for the Mollie integration. Can be found in the Mollie Dashboard under Developers > API Keys. Note that Mollie provides two keys: Live and Test. Contrary to other gateways (which switch between test/live modes based on the Commerce mode), Mollie infers the environment from the API Key. So make sure to use the right key for the right mode.';
$_lang['commerce.gateway.mollie.profile_id'] = 'Profile Id';
$_lang['commerce.gateway.mollie.profile_id.description'] = 'The Profile Id for the Mollie integration. Can be found in the Mollie Dashboard under Developers > API Keys. This is only required for "On Page" credit card payments.';
$_lang['commerce.gateway.mollie.payment_method'] = 'Zahlungsart';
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
$_lang['commerce_products'] = '[Commerce] Produktliste';
$_lang['commerce.productstv.link_product'] = 'Vorhandenes Produkt verlinken'; // This is shown on a button that allows users to search through existing products, and link them to a resource
$_lang['commerce.productstv.unlink'] = 'Verknüpfung aufheben'; // This is shown on a button, when clicked the product will be unlinked from the resource (but not deleted).
$_lang['commerce.productstv.drag_to_reorder'] = 'Drag& Drop um Produkte nachzubestellen'; // (ARIA) Label on the sort handle
$_lang['commerce.productstv.is_bundle_product'] = 'Dies ist ein <b>Bündel-Produkt</b>, welches folgende Produkte einschließt:'; // Shown when the product is a bundle product, followed by a list of the included products
$_lang['commerce.productstv.max_products'] = 'Produkte maximal';
$_lang['commerce.productstv.max_products.desc'] = 'Die maximale Anzahl an Produkten, die hinzugefügt oder verlinkt werden können. Setzen Sie den Wert auf 0, um eine unbegrenzte Anzahl von Produkten zu ermöglichen. ';
$_lang['commerce.productstv.product_type'] = 'Neuer Produkt-Typ';
$_lang['commerce.productstv.product_type.desc'] = 'Der Standard-Produkt-Typ der zu verwenden ist, wenn ein Benutzer ein neues Produkt erstellt.';

// Matrix TV
$_lang['commerce_matrix'] = '[Commerce] Produkt Matrix';
$_lang['commerce.matrix.save_resource_first'] = 'Bitte speichern, um die Produkt Matrix zu aktivieren.';
$_lang['commerce.matrix.column'] = 'Spalte';
$_lang['commerce.matrix.row'] = 'Zeile';
$_lang['commerce.matrix.edit'] = 'Matrix-Optionen verwalten';
$_lang['commerce.matrix.column_name'] = 'Spaltenbeschriftung';
$_lang['commerce.matrix.row_name'] = 'Zeilenbeschriftung';
$_lang['commerce.matrix.sku_template'] = 'Produkt-SKU-Vorlage';
$_lang['commerce.matrix.sku_template_desc'] = 'Eine Twig-Vorlage zum Bestimmen, wie Produkt-SKUs gebildet werden. Verwenden Sie {{ column.sku }} und {{ row.sku }}, um den SKU-Satz für Spalte bzw. Zeile einzufügen. Eine Vorlage von "PRODUCT - {{ column.sku }} - {{ row.sku }}", in der die Spalte eine SKU von "KLEIN" hat und die Zeile eine SKU von "GREEN" hat, führt zu einem Produkt SKU "PRODUKT-KLEIN-GRÜN".';
$_lang['commerce.matrix.name_template'] = 'Produkt Name Template';
$_lang['commerce.matrix.name_template_desc'] = 'Eine Twig-Vorlage zum Bestimmen, wie Produktnamen gebildet werden. Verwenden Sie {{ column.name }} und {{ row.name }}, um den SKU-Satz für Spalte bzw. Zeile einzufügen. Zum Beispiel führt eine Vorlage mit "{{ row.name }} T-Shirt ({{ column.name }})", bei der die Spalte den Namen "S" hat und die Zeile den Namen "Grün" hat Ein Produktname von "Grün T-Shirt (S)".';
$_lang['commerce.matrix.base_price'] = 'Grundpreis';
$_lang['commerce.matrix.base_pricing_desc'] = 'This pricing will affect all products in the matrix. The main price you set for each currency will be added to the main price for the row and column. If you add extra price types (like a sale), it will be copied without any modification to the price. You can also set price types on rows and columns, which will also be added to the individual products. If you set price types on the individual products, they will be overwritten by price types set on the matrix, row, or column, when those are edited.';
$_lang['commerce.matrix.base_weight'] = 'Basis-Gewicht';
$_lang['commerce.matrix.base_weight_desc'] = 'Das Standardgewicht für Produkte in dieser Matrix.';
$_lang['commerce.matrix.column_add'] = 'Matrixspalte hinzufügen';
$_lang['commerce.matrix.column_edit'] = 'Matrixspalte bearbeiten';
$_lang['commerce.matrix.row_add'] = 'Matrixzeile hinzufügen';
$_lang['commerce.matrix.row_edit'] = 'Matrixzeile bearbeiten';
$_lang['commerce.matrix.row_sku_description'] = 'The row-specific segment of the SKU. When configured in your product matrix, this is inserted into the SKU for the individual products.';
$_lang['commerce.matrix.price_change'] = 'Price Change';
$_lang['commerce.matrix.price_change_description_row'] = 'Optional. The amount to add (or remove from) the price for products in this row. This is based on the combination of the base price on the matrix, the price set on the column, and the price set on the row here. If you add any extra price types (like a sale), they will be copied to the product without any changes to their configuration. If you set price types on the individual products, they will be overwritten by price types set on the matrix, row, or column, when those are edited.';
$_lang['commerce.matrix.price_change_description_column'] = 'Optional. The amount to add (or remove from) the price for products in this column. This is based on the combination of the base price on the matrix, the price set on the row, and the price set on the column here. If you add any extra price types (like a sale), they will be copied to the product without any changes to their configuration. If you set price types on the individual products, they will be overwritten by price types set on the matrix, row, or column, when those are edited.';
$_lang['commerce.matrix.delete_row'] = 'Matrixzeile löschen';
$_lang['commerce.matrix.delete_row_named'] = 'Zeile "[[+name]]" löschen';
$_lang['commerce.matrix.delete_column'] = 'Matrixspalte löschen';
$_lang['commerce.matrix.delete_column_named'] = 'Spalte "[[+name]]" löschen';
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
$_lang['commerce.invoice'] = 'Rechnung';
$_lang['commerce.invoice_date'] = 'Rechnungsdatum';
$_lang['commerce.invoice_number'] = 'Rechnungsnummer';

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

