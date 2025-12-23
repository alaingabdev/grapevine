<?php
// High level concepts/names
$_lang['commerce'] = 'Commerce';
$_lang['commerce.menu_desc'] = 'Beheer je webwinkel, aangedreven door Commerce.';

// Modes
$_lang['commerce.mode'] = 'Modus';
$_lang['commerce.mode.live'] = 'Live Modus';
$_lang['commerce.mode.test'] = 'Test Modus';
$_lang['commerce.mode.disabled'] = 'Uitgeschakelde modus';
$_lang['commerce.mode.disabled.message'] = 'Sorry, deze functionaliteit is momenteel niet beschikbaar. Probeer het later nog een keer.';
$_lang['commerce.test'] = 'Test';
$_lang['commerce.test_mode'] = 'Test modus';
$_lang['commerce.live'] = 'Live';
$_lang['commerce.ready_to_launch'] = 'Je bent klaar om de webshop te lanceren!';
$_lang['commerce.not_ready_to_launch'] = 'Er zijn nog een paar dingen die opgelost moeten worden voordat uw webshop live kan gaan.';
$_lang['commerce.set_mode'] = 'Test modus aanzetten';
$_lang['commerce.set_to_test'] = 'Test modus aanzetten';
$_lang['commerce.set_to_test.success'] = 'Gelukt! Commerce staat nu in test modus. Let erop dat zolang de webshop in test modus staat, het niet mogelijk is om live gegevens in het dashboard te zien of te exporteren.';
$_lang['commerce.set_to_live'] = 'Live modus aanzetten';
$_lang['commerce.set_to_live.success'] = 'Gelukt! Commerce is nu ingesteld op de live modus. Let erop dat testgegevens niet meer zichtbaar zijn in het dashboard, en ook niet meer geëxporteerd kunnen worden. Zet de testmodus weer aan om testgegevens te benaderen.';
$_lang['commerce.set_to_disabled'] = 'Webshop uitschakelen';
$_lang['commerce.set_to_disabled.success'] = 'Gelukt! Commerce is nu uitgeschakeld. Dit betekent dat de winkelwagen, checkout en andere klantgerichte functionaliteiten niet meer beschikbaar zijn, totdat je de test of live modus weer aanzet.';

// Generic fields
$_lang['commerce.general'] = 'Algemeen'; // used for tabs, overview/generic-style first tab usually
$_lang['commerce.properties'] = 'Eigenschappen';
$_lang['commerce.customer'] = 'Klant';
$_lang['commerce.status'] = 'Status';
$_lang['commerce.sku'] = 'SKU';
$_lang['commerce.name'] = 'Naam';
$_lang['commerce.description'] = 'Omschrijving';
$_lang['commerce.price'] = 'Prijs';
$_lang['commerce.price_cents'] = 'Prijs (in centen)';
$_lang['commerce.price_percentage'] = 'Prijs in procenten';
$_lang['commerce.price_type.simple'] = 'Prijs';
$_lang['commerce.price_type.sale'] = 'Kortingsprijs';
$_lang['commerce.price_type.percentage_sale'] = 'Percentage kortingsprijs';
$_lang['commerce.price_type.quantity'] = 'Bulk prijzen';
$_lang['commerce.price_type.user'] = 'Prijs voor gebruiker';
$_lang['commerce.price_type.usergroup'] = 'Prijs voor gebruikersgroep';
$_lang['commerce.price_type_field.amount'] = 'Prijs';
$_lang['commerce.price_type_field.discount'] = 'Kortingspercentage';
$_lang['commerce.price_type_field.from'] = 'Begint op';
$_lang['commerce.price_type_field.until'] = 'Vervaldatum';
$_lang['commerce.price_type_field.min'] = 'Minimum';
$_lang['commerce.price_type_field.max'] = 'Maximum';
$_lang['commerce.price_type_field.user'] = 'Gebruikersnaam';
$_lang['commerce.price_type_field.usergroup'] = 'Gebruikersgroep';
$_lang['commerce.free'] = 'Gratis';
$_lang['commerce.image'] = 'Afbeelding';
$_lang['commerce.image.description'] = 'De primaire afbeelding voor dit product, dat wordt weergegeven in de kassa. Meer media kunnen aan de catalogus worden toegevoegd.';
$_lang['commerce.image.select'] = 'Selecteer'; // This opens the MODX browser
$_lang['commerce.image.url'] = 'URL invoeren'; // This prompts the user to enter an image url
$_lang['commerce.image.url.prompt'] = 'Geef de URL op voor de afbeelding die je wilt gebruiken. Dit kan een lokale of extern gehoste afbeelding zijn.'; // This prompts the user to enter an image url
$_lang['commerce.stock'] = 'In voorraad';
$_lang['commerce.stock_infinite'] = 'Ongelimiteerde voorraad?';
$_lang['commerce.stock_infinite.desc'] = 'Het product is altijd beschikbaar en voorraadbeheer wordt overgeslagen als deze optie is ingeschakeld.';
$_lang['commerce.in_stock'] = '[[+num]] op voorraad';
$_lang['commerce.out_of_stock'] = 'niet op voorraad';
$_lang['commerce.link'] = 'Link'; // as in URL
$_lang['commerce.comment'] = 'Notitie';
$_lang['commerce.barcode'] = 'Barcode';
$_lang['commerce.total_sold'] = 'Totaal verkocht';
$_lang['commerce.quantity'] = 'Hoeveelheid';
$_lang['commerce.subtotal'] = 'Subtotaal';
$_lang['commerce.total_and_due'] = 'Totaal (verschuldigd)';
$_lang['commerce.total_tax'] = 'Totaal BTW';
$_lang['commerce.total_shipping'] = 'Totaal verzendkosten';
$_lang['commerce.total'] = 'Totaal';
$_lang['commerce.taxes'] = 'BTW';
$_lang['commerce.tax_included'] = 'BTW (inclusief)';
$_lang['commerce.tax_detail_incl'] = '[[+percentage_formatted]] of [[+total_taxed_amount_formatted]]';
$_lang['commerce.tax_detail_excl'] = '[[+percentage_formatted]] over [[+total_taxed_amount_formatted]]';
$_lang['commerce.billing'] = 'Facturering';
$_lang['commerce.shipping'] = 'Verzendkosten';
$_lang['commerce.shipping_method'] = 'Verzendmethode';
$_lang['commerce.allowed_shipping_methods'] = 'Toegestane verzendmethodes';
$_lang['commerce.allowed_shipping_methods_desc'] = 'Beperk het gebruik van deze betaalmethode voor specifieke verzendmethoden door ze in de lijst te selecteren. De betaalmethode is niet beschikbaar voor ongeselecteerde verzendmethoden zodra er tenminste één verzendmethode is geselecteerd. Laat leeg om altijd deze betaalmethode toe te staan.';
$_lang['commerce.total_before_tax'] = 'Totaal voor BTW';
$_lang['commerce.before_tax'] = 'Voor BTW';
$_lang['commerce.total_ex_tax'] = 'Totaal exclusief BTW';
$_lang['commerce.ex_tax'] = 'Exclusief BTW';
$_lang['commerce.total_due'] = 'Totaal verschuldigd';
$_lang['commerce.total_quantity'] = 'Totale hoeveelheid';
$_lang['commerce.search_by_id'] = 'Zoek op ID';
$_lang['commerce.search_by_sku'] = 'Zoeken op SKU of barcode';
$_lang['commerce.search_by_name'] = 'Zoek op naam';
$_lang['commerce.search_by_address'] = 'Zoek op klantnaam/adres';
$_lang['commerce.search_by_delivery_type'] = 'Filter op leveringstype';
$_lang['commerce.parent'] = 'Hoofd';
$_lang['commerce.active'] = 'Actief';
$_lang['commerce.active_currency'] = 'Gebruiken voor productprijzen';
$_lang['commerce.active_currency.description'] = 'Als dit is ingeschakeld kun je bij het bewerken van een product de prijzen opgeven in deze valuta. ';
$_lang['commerce.inactive'] = 'Inactief';
$_lang['commerce.used_for'] = 'Used for';
$_lang['commerce.orders_between'] = 'Toegestaan voor bestellingen';
$_lang['commerce.and_up'] = 'en hoger';
$_lang['commerce.up_to'] = 'tot'; // e.g. "_up to_ 5 items in order", maximum
$_lang['commerce.on_specific_products'] = 'op specifieke producten'; // used on discounts/coupons that only apply to specific products
$_lang['commerce.in_contexts'] = 'in context'; // followed by comma separated name of contexts
$_lang['commerce.minimum_order_total'] = 'Minimum bestelbedrag';
$_lang['commerce.maximum_order_total'] = 'Maximum bestelbedrag';
$_lang['commerce.minimum_order_items'] = 'Minimum bestelhoeveelheid';
$_lang['commerce.maximum_order_items'] = 'Maximum bestelhoeveelheid';
$_lang['commerce.enabled_in'] = 'Ingeschakeld in';
$_lang['commerce.enabled_in_live'] = 'Ingeschakeld in Live modus';
$_lang['commerce.enabled_in_test'] = 'Ingeschakeld in Test modus';
$_lang['commerce.allowed_contexts'] = 'Beschikbaar in contexts';
$_lang['commerce.allowed_contexts.desc'] = 'Laat leeg om toe te staan in alle contexts. Als de "mgr" context gekozen wordt, zal de methode alleen beschikbaar zijn vanuit het dashboard.';
$_lang['commerce.sortorder'] = 'Volgorde';
$_lang['commerce.discount'] = 'Korting';
$_lang['commerce.discounts'] = 'Kortingen';
$_lang['commerce.method'] = 'Methode';
$_lang['commerce.method_not_available'] = 'Methode niet beschikbaar';
$_lang['commerce.reference'] = 'Referentie';
$_lang['commerce.reference_incr'] = 'Referentie nummer';
$_lang['commerce.order_is_draft'] = 'Concept'; // Shown when looking at the order grid for drafts that don't have a reference (order number) yet
$_lang['commerce.amount'] = 'Bedrag';
$_lang['commerce.fee'] = 'Vergoeding';
$_lang['commerce.item'] = 'Besteld artikel';
$_lang['commerce.items'] = 'Bestelling artikelen';
$_lang['commerce.items_in_order'] = 'bestelde producten';
$_lang['commerce.id'] = 'ID';
$_lang['commerce.order_id'] = 'Bestelnr';
$_lang['commerce.customer_summary'] = 'Klant';
$_lang['commerce.date'] = 'Datum';
$_lang['commerce.created_on'] = 'Aangemaakt op';
$_lang['commerce.received_on'] = 'Ontvangen op';
$_lang['commerce.last_updated_on'] = 'Laatst bijgewerkt op';
$_lang['commerce.created_by'] = 'Aangemaakt door';
$_lang['commerce.last_updated_by'] = 'Laatst bijgewerkt door';
$_lang['commerce.completed_on'] = 'Voltooid op';
$_lang['commerce.availability'] = 'Beschikbaarheid';
$_lang['commerce.user'] = 'Gebruiker';
$_lang['commerce.class_key'] = 'Soort';
$_lang['commerce.class_key.description'] = 'Het type bepaald hoe dit object zich gedraagt. Voor verschillende types zijn mogelijk verschillende configuraties beschikbaar, die zichtbaar worden als het formulier opnieuw is geladen na het opslaan van het object.';
$_lang['commerce.object_saved'] = 'Opgeslagen!';
$_lang['commerce.object_deleted'] = 'Succesvol verwijderd!';
$_lang['commerce.object_error_saving'] = 'Het object kon niet worden opgeslagen. Aanvullende informatie kan mogelijk in het MODX foutenlogboek worden gevonden.';
$_lang['commerce.object_error_deleting'] = 'Het object kon niet worden verwijderd. Meer informatie is beschikbaar in het MODX foutenlogboek.';
$_lang['commerce.module_error'] = 'Foutmelding voor module';
$_lang['commerce.module_error.desc'] = '<p><b><i class="red icon icon-warning" aria-label="Warning"></i> Let op: de laatste keer dat deze module geinitialiseerd werd, veroorzaakte dat een foutmelding.</b> Dit kan betekenen dat de module niet compatible is met de huidige versie van Commerce, of dat het niet juist is aangemeld. Het kan ook een bug zijn. Door de foutmelding is het mogelijk dat de module niet naar behoren werkt.</p>
<pre><code>[[+error]]</code></pre>
<br>
<p>Meer informatie over de fout, inclusief een trace, is in het error log te vinden.</p>';
$_lang['commerce.close'] = 'Sluiten'; // used for buttons to close modal windows
$_lang['commerce.save'] = 'Opslaan'; // used for buttons to submit forms or modal windows
$_lang['commerce.delete'] = 'Verwijderen'; // used for the submit button on delete forms
$_lang['commerce.delete_hard_message'] = 'Dit zal het object uit de database verwijderen. Nadat het object is verwijderd kan deze niet worden hersteld.';
$_lang['commerce.delete_soft_message'] = 'Dit zal het object archiveren. Dit betekent dat het nog beschikbaar blijft voor rapportages en historische doeleinden, maar dat het niet langer zichtbaar is in het dashboard of voor een bezoeker. Het is niet mogelijk om het object vanuit het dashboard weer beschikbaar te maken.';
$_lang['commerce.none_yet'] = 'Nog niks.'; // Shown when there are no results. For example in the statuses grid if there are no status changes assigned to a status yet.
$_lang['commerce.removed'] = 'Verwijderd';
$_lang['commerce.removed_on'] = 'Verwijderd op';
$_lang['commerce.removed_by'] = 'Verwijderd door';
$_lang['commerce.item_not_found'] = 'Het opgevraagde item kon niet worden gevonden.';
$_lang['commerce.email_note'] = 'Email notitie';
$_lang['commerce.shown_to_customer'] = 'Dit wordt getoond aan de klant gedurende de checkout.';
$_lang['commerce.sent_in_email'] = 'Dit is inbegrepen in de email naar de klant bij het voltooien van de betaling, en kan methode-specifieke instructies of dankberichten voor de klant bevatten. Dit veld wordt als een Twig template verwerkt en heeft toegang tot alle order informatie.';
$_lang['commerce.percentage_description'] = 'Percentage met maximaal 4 decimalen (bijvoorbeeld 2.5 voor een prijs van 2,5%)';
$_lang['commerce.paid'] = 'Betaald';
$_lang['commerce.unpaid'] = 'Niet betaald';
$_lang['commerce.pending'] = 'In behandeling';
$_lang['commerce.pending_refund'] = 'Restitutie nodig';
$_lang['commerce.is_expected_address'] = 'Dit is een nog niet door de klant bevestigd adres, gebaseerd op geolocatie of eerdere bestellingen. Het is mogelijk niet correct.';
$_lang['commerce.no_address_yet'] = 'Nog geen klantinformatie beschikbaar.';
$_lang['commerce.order_details'] = 'Bestelling informatie';
$_lang['commerce.context'] = 'Context';
$_lang['commerce.view_calculation'] = 'Bekijk berekening';
$_lang['commerce.shipment_empty'] = 'Deze verzending bevat nog geen producten.';
$_lang['commerce.translation_placeholder'] = 'Enter your ([[+lang]]) translation here...';

// Generic grid
$_lang['commerce.grid.no_results'] = 'Geen resultaten gevonden.';
$_lang['commerce.grid.no_results.orders'] = 'Geen orders gevonden. Probeer voor andere termen te zoeken, of op een andere status te filteren.';
$_lang['commerce.limit'] = 'Limiet';
$_lang['commerce.actions'] = 'Acties'; // Shown as a menu button on grids
$_lang['commerce.page'] = 'Pagina';
$_lang['commerce.apply_filter'] = 'Filter toepassen';
$_lang['commerce.sort_by'] = 'Klik om te sorteren op [[+name]]';
$_lang['commerce.sort_asc'] = 'Resultaten sorteren in oplopende volgorde';
$_lang['commerce.sort_desc'] = 'Resultaten sorteren in aflopende volgorde';

// Order-related actions / menus
$_lang['commerce.orders'] = 'Bestellingen';
$_lang['commerce.order_header'] = 'Bestelling #[[+id]]';
$_lang['commerce.order_header_ref'] = 'Bestelling [[+reference]]';
$_lang['commerce.order.view_details'] = 'Details bekijken';
$_lang['commerce.order.quick_view_details'] = 'Snel details bekijken';
$_lang['commerce.order.item_count'] = '[[+quantity]]&nbsp;artikelen';
$_lang['commerce.order.plus_x_items'] = 'Plus nog [[+quantity]] andere producten'; // Used in the dashboard when not all items are shown in the summary
$_lang['commerce.order.overview'] = 'Overzicht';
$_lang['commerce.order.messages'] = 'Berichten';
$_lang['commerce.order.messages_title'] = 'Berichten voor bestelling #[[+id]]';
$_lang['commerce.order.send_message'] = 'Verstuur bericht';
$_lang['commerce.order.edit_message'] = 'Bewerk bericht';
$_lang['commerce.order_summary'] = 'Samenvatting bestelling';
$_lang['commerce.order'] = 'Bestelling';
$_lang['commerce.order.create'] = 'Create Order';
$_lang['commerce.order.create.status.description'] = 'Select a status for the order. Orders can only be created with a status in the Draft state.';
$_lang['commerce.order.create.currency.description'] = 'Select a currency for the order. If the preferred currency isn\'t listed, ensure it\'s "Enabled for product pricing" in the configuration tab.';
$_lang['commerce.order.create.user.description'] = 'Select a user to be the customer for the order.';

$_lang['commerce.order_date'] = 'Besteldatum';
$_lang['commerce.order_title'] = 'Bestelling #[[+id]]';
$_lang['commerce.status_updated_on'] = 'Status bijgewerkt op';
$_lang['commerce.status_updated_by'] = 'Status bijgewerkt door';
$_lang['commerce.menu.orders_draft'] = 'Concept';
$_lang['commerce.menu.orders_processing'] = 'Verwerking';
$_lang['commerce.menu.orders_completed'] = 'Voltooid';
$_lang['commerce.menu.orders_cancelled'] = 'Geannuleerd';
$_lang['commerce.menu.orders_unknown'] = 'Onbekend';

// Order logs
$_lang['commerce.order.log'] = 'Logboek';
$_lang['commerce.order.log_title'] = 'Logboek voor bestelling #[[+id]]';
$_lang['commerce.log.public'] = 'Publiek?';
$_lang['commerce.log.message'] = 'Logbericht';
$_lang['commerce.log.action_by'] = 'Uitgevoerd door';

// Order messages
$_lang['commerce.recipient'] = 'Ontvanger';
$_lang['commerce.recipient.description'] = 'Naar wie de email verstuurd moet worden. Meerdere ontvangers worden ondersteund door de emailadressen te scheiden met een komma. Laat het veld leeg om de email te versturen naar het emailadres dat bij het factuuradres is opgegeven.';
$_lang['commerce.bcc'] = 'BCC';
$_lang['commerce.bcc.description'] = 'Extra emailaddressen die een kopie van de email moeten ontvangen. Meerdere ontvangers worden ondersteund door de emailadressen te scheiden met een komma.';
$_lang['commerce.from'] = 'Van';
$_lang['commerce.sent'] = 'Verzonden';
$_lang['commerce.message_key'] = 'Message Key';
$_lang['commerce.message_key.description'] = 'Optional: Set a unique key here for this type of message. This allows modules that modify emails to recognise which is being sent.';
$_lang['commerce.attach_invoice'] = 'Factuur bijvoegen';
$_lang['commerce.attach_invoice.description'] = 'Als dit is ingeschakeld zal de PDF factuur worden bijgevoegd. Let wel op dat de facturatie goed moet worden ingesteld, en dat de factuur aangemaakt moet worden voordat dit bericht wordt verzonden.';
$_lang['commerce.send_async'] = 'Send Asynchronously';
$_lang['commerce.send_async.description'] = 'When enabled, the email will be sent through the Commerce Scheduler in a separate background process. This is recommended for emails triggered by the checkout to avoid a performance penalty. Because the scheduler (cron job) only triggers once a minute, it will take up to a minute longer for emails to arrive when sent. When disabled, or if the scheduler is not configured properly, emails will still be sent synchronously.';
$_lang['commerce.message_was_sent'] = 'Bericht verstuurd!';
$_lang['commerce.message_error_sending'] = 'Er is iets misgegaan met het verzenden van het bericht. Controleer het foutlog voor meer informatie.';
$_lang['commerce.message_not_found'] = 'Het bericht kon niet worden gevonden, of was al eerder verstuurd.';
$_lang['commerce.content'] = 'Inhoud';
$_lang['commerce.content_description'] = 'De twig template voor het genereren van de inhoud. Voor meer informatie over de beschikbare informatie en hoe de inhoud gestructureerd kan worden, zie de documentatie. Om templates van een bestand in te laden, gebruik de extends tag op deze manier: {% extends "path/to/template.twig" %} ';
$_lang['commerce.create_message'] = 'Bericht aanmaken';
$_lang['commerce.view_message_content'] = 'Bekijk bericht';
$_lang['commerce.message_not_sent'] = '<em>Niet verzonden.</em>';
$_lang['commerce.message.send_now'] = 'Verstuur bericht direct';
$_lang['commerce.message.send_now.description'] = 'Zet het selectievakje uit om het bericht als een concept op te slaan, zodat deze op een later moment verzonden kan worden.';
$_lang['commerce.email.subject'] = 'Onderwerp';
$_lang['commerce.email.settings'] = 'E-mail instellingen';
$_lang['commerce.email.settings_description'] = 'Wanneer de status verandering wordt uitgevoerd zal het email bericht worden ingepland en als een bestelling bericht worden verstuurd. <a href="https://docs.modmore.com/en/Commerce/v1/Statuses/Email_Action.html" target="_blank">Lees meer over de email actie</a>';
$_lang['commerce.comOrderEmailMessage'] = 'E-mailbericht';
$_lang['commerce.send_comOrderEmailMessage'] = 'E-mailbericht maken';
$_lang['commerce.comOrderInternalMessage'] = 'Interne notitie';
$_lang['commerce.send_comOrderInternalMessage'] = 'Interne notitie maken';
$_lang['commerce.email.order_rcvd.header'] = 'Bedankt voor uw bestelling!';
$_lang['commerce.email.order_rcvd.subject'] = 'Bedankt voor uw bestelling bij [[+name]] (Bestelling [[+id]])';
$_lang['commerce.email.order_rcvd.preheader'] = 'We hebben uw bestelling bij [[+name]] ontvangen met referentie [[+id]].';
$_lang['commerce.email.order_rcvd.hello'] = 'Beste [[+name]],';
$_lang['commerce.email.order_rcvd.received'] = 'We hebben uw bestelling bij [[+name]] ontvangen met referentie <b>[[+id]]</b>. Een overzicht van uw bestelling is hieronder opgenomen.';
$_lang['commerce.email.order_rcvd.footnote'] = 'Wanneer uw bestelling onderweg is, sturen wij u een email.';

$_lang['commerce.email.order_rcvdmerch.header'] = 'Nieuwe bestelling [[+id]] van [[+name]]';
$_lang['commerce.email.order_rcvdmerch.subject'] = 'Nieuwe bestelling [[+id]] bij [[+site_name]] van [[+name]]';
$_lang['commerce.email.order_rcvdmerch.preheader'] = 'Nieuwe bestelling ontvangen van [[+name]] op [[+site_name]].';
$_lang['commerce.email.order_rcvdmerch.received'] = '[[+name]] heeft een nieuwe bestelling geplaatst bij [[+site_name]] voor een totaalbedrag van [[+total]]. De bestelling is hieronder opgenomen.';
$_lang['commerce.email.order_rcvdmerch.view_order_in_manager'] = 'Bekijk & beheer de bestelling in uw dashboard.';

$_lang['commerce.email.order_created.header'] = 'A new order has been created for you.';
$_lang['commerce.email.order_created.subject'] = 'New Order Created - Confirmation and Payment Requested';
$_lang['commerce.email.order_created.preheader'] = 'New Order Created - Payment Requested';
$_lang['commerce.email.order_created.hello'] = 'Hi [[+name]],';
$_lang['commerce.email.order_created.request_payment'] = 'The order details are included below. After confirming that everything is correct, you can <a href="[[+payment_url]]" target="_blank" rel="noopener">pay for the order</a>.';

$_lang['commerce.email.shipping.subject'] = 'Uw [[+name]] bestelling is onderweg! ([[+id]])';
$_lang['commerce.email.shipping.preheader'] = 'Uw bestelling bij [[+name]] is voorbereid en is klaar om te verzenden.';
$_lang['commerce.email.shipping.header'] = 'Uw bestelling is onderweg!';
$_lang['commerce.email.shipping.hello'] = 'Beste [[+name]],';
$_lang['commerce.email.shipping.onitsway'] = 'Uw bestelling <b>[[+id]]</b> is onderweg! We hebben het verpakt en zullen het snel aan de bezorgdienst overhandigen.';
$_lang['commerce.email.shipping.tracking_reference'] = 'Track & trace code: [[+reference]]';
$_lang['commerce.email.shipping.tracking_link'] = 'Track je bestelling';
$_lang['commerce.email.shipping.footnote'] = 'Als u niet tevreden bent met uw aankoop, neem dan contact op met onze klantenservice, zodat we het in orde kunnen maken.';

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
$_lang['commerce.product'] = 'Product';
$_lang['commerce.product_title'] = 'Product [[+sku]]';
$_lang['commerce.product.order_items'] = 'Bestellingen met dit product';
$_lang['commerce.product.overview'] = 'Overzicht';
$_lang['commerce.products'] = 'Producten';
$_lang['commerce.all_products'] = 'Alle producten';
$_lang['commerce.bundle_products'] = 'Bundels';
$_lang['commerce.product_summary'] = 'Product samenvatting';
$_lang['commerce.target'] = 'Doel';
$_lang['commerce.orderitem.add'] = 'Product toevoegen';
$_lang['commerce.orderitem.edit'] = 'Besteld artikel wijzigen';
$_lang['commerce.orderitem.delete'] = 'Besteld artikel verwijderen';
$_lang['commerce.orderitem.unlink_warning'] = 'Unlinking Product';
$_lang['commerce.orderitem.unlink_warning_desc'] = 'This order item is currently linked to a product. Editing this form directly will unlink it.';
$_lang['commerce.product.add'] = 'Product toevoegen';
$_lang['commerce.product.edit'] = 'Product bewerken';
$_lang['commerce.product.update'] = 'Update Product';
$_lang['commerce.product.duplicate'] = 'Product dupliceren';
$_lang['commerce.product.duplicate_failed'] = 'Er is een fout opgetreden bij het dupliceren van het oorspronkelijke product.';
$_lang['commerce.product.view_details'] = 'Bekijk productgegevens';
$_lang['commerce.product.view'] = 'Bekijk product';
$_lang['commerce.product.select'] = 'Selecteer product';
$_lang['commerce.product.edit_in_catalog'] = 'Bewerk in Catalogus';
$_lang['commerce.product.sold_count'] = '[[+quantity]]&nbsp;producten';
$_lang['commerce.product.delete'] = 'Verwijder product';
$_lang['commerce.product.delete_named'] = 'Verwijder product "[[+name]]" ([[+sku]], #[[+id]])';
$_lang['commerce.product.not_found'] = 'Het opgevraagde product kon niet worden gevonden.';
$_lang['commerce.resourceproduct.target'] = 'Document ID';
$_lang['commerce.resourceproduct.target_desc'] = 'Het ID van een document object waar dit product zijn informatie vandaan haalt. De volgende informatie wordt automatisch opgehaald als het product aan de winkelwagen wordt toegevoegd, of het product is opgeslagen: SKU, naam, omschrijving, prijs, voorraad, en gewicht.';
$_lang['commerce.comProduct'] = 'Product';
$_lang['commerce.add_comProduct'] = 'Product toevoegen';
$_lang['commerce.comResourceProduct'] = 'Document Product';
$_lang['commerce.add_comResourceProduct'] = 'Document Product toevoegen';
$_lang['commerce.comProductBundle'] = 'Product bundel';
$_lang['commerce.add_comProductBundle'] = 'Product bundel toevoegen';
$_lang['commerce.comProductMatrixProduct'] = 'Product in een productmatrix';

// Dashboard
$_lang['commerce.dashboard'] = 'Dashboard';
$_lang['commerce.last_5_orders'] = 'Laatste 5 bestellingen';
$_lang['commerce.top_5_products'] = 'Top 5 producten';

// Payment methods
$_lang['commerce.payment_method'] = 'Betaalmethode';
$_lang['commerce.add_payment_method'] = 'Betaalmethode toevoegen';
$_lang['commerce.new_payment_method'] = 'Nieuwe betaalmethode';
$_lang['commerce.edit_payment_method'] = 'Bewerk betaalmethode';
$_lang['commerce.delete_payment_method'] = 'Verwijder betaalmethode';
$_lang['commerce.delete_payment_method_named'] = 'Verwijder betaalmethode "[[+name]]" (#[[+id]])';
$_lang['commerce.comPaymentMethod'] = 'Standaard betaalmethode';
$_lang['commerce.gateway'] = 'Gateway';
$_lang['commerce.paid_with'] = 'Betaald met';
$_lang['commerce.class'] = 'Class';

// Statuses
$_lang['commerce.color'] = 'Kleur';
$_lang['commerce.add_status'] = 'Status toevoegen';
$_lang['commerce.edit_status'] = 'Bewerk status';
$_lang['commerce.new_status'] = 'Nieuwe Status';
$_lang['commerce.delete_status'] = 'Verwijder status';
$_lang['commerce.delete_status_named'] = 'Verwijder status "[[+name]]" (#[[+id]])';
$_lang['commerce.state'] = 'Bestelling staat';
$_lang['commerce.state_new'] = 'Concept';
$_lang['commerce.state_draft'] = 'Concept';
$_lang['commerce.state_processing'] = 'Verwerking';
$_lang['commerce.state_completed'] = 'Voltooid';
$_lang['commerce.state_cancelled'] = 'Geannuleerd';
$_lang['commerce.state_refunded'] = 'Terugbetaald';
$_lang['commerce.status_label'] = 'Statuslabel';
$_lang['commerce.status_set_default_draft'] = 'Instellen als concept bestelling status';
$_lang['commerce.status_set_default_draft.wrong_state'] = 'De opgegeven status behoort niet tot de draft staat.';
$_lang['commerce.status_set_default_draft.updated'] = 'Status <b>[[+status]]</b> is nu ingesteld als de standaard concept status. Nieuwe orders die tijdens de checkout worden aangemaakt zullen nu deze status gebruiken totdat de betaling is ontvangen.';
$_lang['commerce.status_is_default_draft'] = 'In gebruik voor nieuwe klantbestellingen';
$_lang['commerce.status_change_is_paid_default'] = 'Uitgevoerd wanneer de klant een bestelling voltooid';
$_lang['commerce.set_paid_change'] = 'Gebruik voor het voltooien van klantbestellingen';
$_lang['commerce.set_paid_change.wrong_source'] = 'De statuswijzigingen voor betalingen kon niet worden ingesteld omdat de statuswijzigingen niet van de concept bestelling status komt.';
$_lang['commerce.set_paid_change.updated'] = 'De standaard statuswijziging bij betaling is ingesteld op <b>[[+change]]</b>. Op het moment dat concept bestellingen betaald zijn zal deze statuswijziging worden uitgevoerd.';
// Status
$_lang['commerce.status_not_found'] = 'Status niet gevonden.';
$_lang['commerce.status.name_description'] = 'Naam voor de status welke in het dashboard en naar de klant wordt weergegeven.';
$_lang['commerce.status.color_description'] = 'De kleur voor de status in het dashboard. Geef een hexadecimale kleurcode op, zoals #DDD of #FF9900.';
$_lang['commerce.status.color_error'] = 'De kleur moet in hexadecimaal formaat worden opgegeven.';
$_lang['commerce.status.state_description'] = 'De staat bepaald het type bestelling, waarmee bepaalde wijzigingen en functionaliteiten beschikbaar worden gemaakt. Voor de meeste statussen moet dit "verwerking" of "voltooid" zijn.';
// Status Change
$_lang['commerce.statuschange'] = 'Statuswijziging';
$_lang['commerce.statuschanges'] = 'Statuswijzigingen';
$_lang['commerce.change_not_found'] = 'Statuswijziging niet gevonden.';
$_lang['commerce.change_status'] = 'Wijzig status: ';
$_lang['commerce.status_changed'] = 'De status van de bestelling is veranderd van [[+from]] naar [[+to]].';
$_lang['commerce.status_not_changed_error'] = 'Oops, er is iets verkeerd gegaan met het wijzigen van de status.';
$_lang['commerce.statuschange.notavailable'] = 'De opgevraagde statuswijziging kon niet worden gevonden, of is niet beschikbaar voor deze bestelling. Mogelijk was de status van de bestelling al bijgewerkt.';
$_lang['commerce.status.add_change'] = 'Statuswijziging toevoegen';
$_lang['commerce.statuschange.manage'] = 'Beheer statusverandering en acties';
$_lang['commerce.statuschange.edit'] = 'Bewerk statuswijziging';
$_lang['commerce.statuschange.delete'] = 'Verwijder statuswijziging';
$_lang['commerce.delete_statuschange_named'] = 'Verwijder statuswijziging "[[+name]]" (#[[+id]])';
$_lang['commerce.status.add_change_title'] = 'Statuswijziging van [[+source]] toevoegen';
$_lang['commerce.statuschange.name_description'] = 'De naam wordt weergegeven in het dashboard bij een order die de bron status heeft.';
$_lang['commerce.statuschange.target'] = 'Doel status';
$_lang['commerce.statuschange.target_description'] = 'Na het uitvoeren van de statuswijzigingen en de bijbehorende acties, wordt de order in deze status geplaatst.';
$_lang['commerce.statuschange.source'] = 'Bronstatus';
$_lang['commerce.statuschange.source_description'] = 'De initiële status waar je de statuswijziging als optie wilt tonen.';
$_lang['commerce.statuschangeaction'] = 'Statuswijziging Actie';
$_lang['commerce.statuschangeactions'] = 'Statuswijziging Acties';
$_lang['commerce.statuschangeaction.add'] = 'Statuswijziging actie toevoegen';
$_lang['commerce.statuschangeaction.edit'] = 'Bewerk statuswijziging actie';
$_lang['commerce.statuschangeaction.delete'] = 'Verwijder statuswijziging actie';
$_lang['commerce.delete_statuschangeaction_named'] = 'Verwijder statuswijziging actie "[[+name]]" (#[[+id]])';
$_lang['commerce.comStatusChangeActionEmail'] = 'Verstuur een email';
$_lang['commerce.add_comStatusChangeActionEmail'] = 'Verstuur een email';
$_lang['commerce.comStatusChangeActionEvent'] = 'Trigger een gebeurtenis';
$_lang['commerce.event_name'] = 'Event naam';
$_lang['commerce.event_name.description'] = 'De tekstrepresentatie (constants zijn niet ondersteund) voor het event welke uitgevoerd moet worden. Deze naam moet uniek zijn en NIET een core event om ervoor te zorgen dat modules werken zoals verwacht.';
$_lang['commerce.add_comStatusChangeActionEvent'] = 'Trigger een gebeurtenis';
$_lang['commerce.comStatusChangeActionInvoice'] = 'PDF factuur genereren';
$_lang['commerce.add_comStatusChangeActionInvoice'] = 'PDF factuur genereren';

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
$_lang['commerce.tax'] = 'Belasting';
$_lang['commerce.vat'] = 'BTW';
$_lang['commerce.tax_collected'] = 'Belasting verzameld';
$_lang['commerce.tax_rate'] = 'BTW tarief';
$_lang['commerce.tax_rate_key'] = 'Belasting Referentie';
$_lang['commerce.tax_rate_percentage'] = 'Percentage';
$_lang['commerce.tax_rates'] = 'Belastingtarieven';
$_lang['commerce.tax_rates_intro'] = 'Modules zijn primair verantwoordelijk voor de verschillende belastingtarieven in Commerce. Zij beheren hun eigen tarieven en wanneer deze toegepast worden. Dit onderdeel van het dashboard fungeert primair als een manier om de gebruikte tarieven in te zien.';
$_lang['commerce.add_tax_rate'] = 'Belastingtarief toevoegen';
$_lang['commerce.edit_tax_rate'] = 'Bewerkt belastingtarief';
$_lang['commerce.taxed_amount'] = 'Belastbaar bedrag'; // The amount that the tax was calculated over, i.e. the base amount
$_lang['commerce.tax_amount'] = 'BTW bedrag'; // The amount of tax collected
$_lang['commerce.percentage'] = 'Percentage';
$_lang['commerce.is_inclusive'] = 'BTW inclusief'; // Boolean yes/no if the tax was added on top of the base amount, or if it was calculated as a part of it

$_lang['commerce.tax_group'] = 'Belastinggroep'; // Tax groups are a type of tax category. They are assigned to a product, and contain Tax Rules that dynamically determine the tax rate to be charged.
$_lang['commerce.tax_groups'] = 'Belastinggroepen';
$_lang['commerce.number_of_rules'] = 'Aantal regels'; // the count of tax rules assigned to a tax group
$_lang['commerce.add_tax_group'] = 'Belastinggroep toevoegen';
$_lang['commerce.edit_tax_group'] = 'Bewerk belastinggroep';
$_lang['commerce.delete_tax_group'] = 'Verwijder belastinggroep';
$_lang['commerce.delete_tax_group_named'] = 'Verwijder belastinggroep "[[+name]]" (#[[+id]])';
$_lang['commerce.set_default_tax_group'] = 'Instellen als standard belastinggroep';
$_lang['commerce.set_default_tax_group.updated'] = 'De standaard belastinggroep is ingesteld op [[+tax_group]]!';
$_lang['commerce.tax_group_not_found'] = 'De opgevraagde belastinggroep kon niet worden gevonden.';
$_lang['commerce.manage_tax_rules'] = 'Beheer belastingregels';
$_lang['commerce.tax_rules'] = 'Belastingregels';
$_lang['commerce.priority'] = 'Prioriteit';
$_lang['commerce.condition'] = 'Voorwaarde';
$_lang['commerce.condition_field'] = 'Veldnaam';
$_lang['commerce.condition_value'] = 'Waarde';
$_lang['commerce.conditions'] = 'Voorwaarden';
$_lang['commerce.conditions.desc'] = 'The conditions for this rule to be used. All listed conditions must be true, or the next rule will be used instead. For the field name, you can optionally prefix with "shipping_address.", "billing_address.", or "order." to target specific data. You can also target custom properties with a "properties." prefix, and combine them like "shipping_address.properties.". Custom order fields can be accessed with a "order_field." prefix. Without any prefixes, the condition will first check for a matching field in the order, then the billing address, and finally the expected address.';
$_lang['commerce.rate_provider'] = 'Tarief leverancier'; // The Rate Provider is an entity that handles determining the actual tax rate. Each rule in a group is assigned to a tax provider, such as EU VAT, TaxJar or Manual. While the tax rules determine when a rate provider is called (and with what options), the rate provider is the place where the actual tax percentage is determined.
$_lang['commerce.rate_provider_options'] = 'Tarief leverancier opties';
$_lang['commerce.rate_provider.manual'] = 'Handmatig BTW tarief';
$_lang['commerce.rate_provider.euvat'] = 'Europese Unie BTW tarieven';
$_lang['commerce.rate_provider.taxjar'] = 'Amerikaanse Verkoopbelasting (via TaxJar)';
$_lang['commerce.add_tax_rule'] = 'Belastingregel toevoegen';
$_lang['commerce.edit_tax_rule'] = 'Bewerk belastingregel';
$_lang['commerce.delete_tax_rule'] = 'Verwijder belastingregel';
$_lang['commerce.delete_tax_rule_named'] = 'Verwijder belastingregel #[[+id]]';

$_lang['commerce.condition.always'] = 'Altijd';
$_lang['commerce.condition.never'] = 'Nooit';
$_lang['commerce.condition.equals'] = 'is gelijk aan';
$_lang['commerce.condition.not_equals'] = 'is niet gelijk aan';
$_lang['commerce.condition.in'] = 'komt voor in';
$_lang['commerce.condition.not_in'] = 'is niet in';
$_lang['commerce.condition.empty'] = 'is leeg';
$_lang['commerce.condition.not_empty'] = 'is niet leeg';
$_lang['commerce.condition.greater_than'] = 'is groter dan';
$_lang['commerce.condition.less_than'] = 'is minder dan';
$_lang['commerce.condition.in_european_union'] = 'is in de Europese Unie';
$_lang['commerce.condition.not_in_european_union'] = 'is niet in de Europese Unie';

// Transactions
$_lang['commerce.manual_transaction'] = 'Handmatige transactie';
$_lang['commerce.add_manual_transaction'] = 'Handmatige transactie toevoegen';
$_lang['commerce.add_manual_transaction.description'] = 'Bij het aanmaken van een handmatige transactie wordt er niet automatisch een betaling gedaan. Gebruik deze functionaliteit bij het terugbetalen van (een deel van) een bestelling of om een correctie door te voeren. De status van de bestelling wordt niet automatisch aangepast. De betaalstatus (restitutie nodig, betaald, niet betaald) zal wel worden aangepast.';
$_lang['commerce.edit_transaction'] = 'Edit transaction';
$_lang['commerce.transaction'] = 'Transactie';
$_lang['commerce.transactions'] = 'Transacties';
$_lang['commerce.transaction_status.0'] = 'Onbekend';
$_lang['commerce.transaction_status.1'] = 'Mislukt';
$_lang['commerce.transaction_status.2'] = 'Geannuleerd';
$_lang['commerce.transaction_status.3'] = 'Nieuw';
$_lang['commerce.transaction_status.4'] = 'Verwerken';
$_lang['commerce.transaction_status.5'] = 'Voltooid';
$_lang['commerce.transaction_description'] = 'Bestelling [[+order]] bij [[+site_name]]';
$_lang['commerce.transaction_fee'] = 'Transactiekosten';
$_lang['commerce.view_transaction'] = 'Bekijk transactie gegevens';
$_lang['commerce.view_transaction_log'] = 'Bekijk transactie log';
$_lang['commerce.transaction_gateway_information'] = 'Details van de betaalmethode';
$_lang['commerce.transactionlog.source'] = 'Oorsprong';
$_lang['commerce.transactionlog.source_checkout'] = 'Checkout';
$_lang['commerce.transactionlog.source_webhook'] = 'Webhook';
$_lang['commerce.transactionlog.source_gateway'] = 'Betaalmethode';
$_lang['commerce.transactionlog.source_internal'] = 'Intern';
$_lang['commerce.transactionlog.source_dashboard'] = 'Dashboard';

// Menus
$_lang['commerce.menu.configuration'] = 'Configuratie';
$_lang['commerce.menu.configuration_general'] = 'Algemeen';
$_lang['commerce.menu.configuration_statuses'] = 'Statussen';
$_lang['commerce.menu.configuration_payment_methods'] = 'Betaalmethoden';
$_lang['commerce.menu.configuration_shipping_methods'] = 'Verzendmethoden';
$_lang['commerce.menu.configuration_modules'] = 'Modules';
$_lang['commerce.menu.about'] = 'Over Commerce';
$_lang['commerce.menu.data_sharing'] = 'Gedeelde informatie';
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
$_lang['commerce.about.l1'] = 'Commerce is een krachtige uitbreiding voor MODX waarmee je online kunt verkopen, in ontwikkeling door <a href="https://www.modmore.com/commerce/" target="_blank" rel="noopener">modmore</a> sinds 2015.';
$_lang['commerce.about.open_source_libraries'] = 'Open Source Systemen';
$_lang['commerce.about.open_source_libraries.intro'] = 'Commerce maakt gebruik van diverse open source systemen en frameworks. We zijn erg dankbaar voor elke beheerder en contributor voor het werk wat ze aan hun systemen doen, en voor het publiekelijk beschikbaar maken zodat anderen er gebruik van kunnen maken. Hieronder vind je een lijst met de PHP systemen die op dit moment zijn geïnstalleerd, met bijbehorende versienummers, licenties, en indien beschikbaar een link om meer te leren.';
$_lang['commerce.about.open_source_libraries.others'] = 'Andere open source systemen die Commerce gebruikt:';

// Address fields
$_lang['commerce.address'] = 'Adres';
$_lang['commerce.address.name'] = 'Volledige naam';
$_lang['commerce.address.fullname'] = 'Volledige naam';
$_lang['commerce.address.firstname'] = 'Voornaam';
$_lang['commerce.address.lastname'] = 'Achternaam';
$_lang['commerce.address.email'] = 'E-mailadres';
$_lang['commerce.address.company'] = 'Bedrijfsnaam';
$_lang['commerce.address.address'] = 'Adres';
$_lang['commerce.address.address1'] = 'Adres';
$_lang['commerce.address.address2'] = 'Adres (2e regel)';
$_lang['commerce.address.address3'] = 'Adres (3e regel)';
$_lang['commerce.address.zip'] = 'Postcode';
$_lang['commerce.address.city'] = 'Plaats';
$_lang['commerce.address.state'] = 'Provincie';
$_lang['commerce.address.country'] = 'Land';
$_lang['commerce.address.phone'] = 'Telefoonnummer';
$_lang['commerce.address.mobile'] = 'Mobiel';
$_lang['commerce.address.optional'] = '(optioneel)';
$_lang['commerce.address.notes'] = 'Notities';
$_lang['commerce.country'] = 'Land';
$_lang['commerce.countries'] = 'Landen';
$_lang['commerce.weight'] = 'Gewicht';
$_lang['commerce.weight_unit'] = 'Gewichtseenheid';
$_lang['commerce.weights'] = 'Gewichten';
$_lang['commerce.weight_from'] = 'Gewicht vanaf';
$_lang['commerce.weight_until'] = 'Gewicht tot';
$_lang['commerce.min_weight'] = 'Minimum gewicht voor bestelling'; // The minimum weight for an order to have access to this shipping method
$_lang['commerce.max_weight'] = 'Maximum gewicht voor bestelling'; // The minimum weight for an order to have access to this shipping method

// Delivery types
$_lang['commerce.checkout_description'] = 'Kassa omschrijving';
$_lang['commerce.checkout_description_description'] = 'Een korte omschrijving die tijdens wordt getoond bij het selecteren van een verzendmethode voor producten met dit leveringstype.';
$_lang['commerce.delivery'] = 'Levering';
$_lang['commerce.delivery_type'] = 'Leveringstype';
$_lang['commerce.delivery_types'] = 'Leveringstypes';
$_lang['commerce.set_default_delivery_type'] = 'Als standaard instellen';
$_lang['commerce.set_default_delivery_type.updated'] = '[[+delivery_type]] is ingesteld als standaard leveringstype!';
$_lang['commerce.delivery_type_not_found'] = 'Kon het gevraagde leveringstype niet vinden.';
$_lang['commerce.delivery_type.shipping_desc'] = 'Producten en verzendmethodes zijn gekoppeld door middel van het leveringstype. De verzendmethode zal beschikbaar zijn voor orders waarin producten met hetzelfde leveringstype voorkomen.';
$_lang['commerce.delivery_type.product_desc'] = 'Producten en verzendmethoden zijn gekoppeld door middel van het leveringstype. Verzendmethodes gerelateerd aan het gekozen leveringstype zijn beschikbaar in de kassa wanneer dit product wordt gekocht.';
$_lang['commerce.delivery_types.add'] = 'Leveringstype toevoegen';
$_lang['commerce.delivery_types.edit'] = 'Bewerk leveringstype';
$_lang['commerce.delivery_types.delete'] = 'Verwijder leveringstype';
$_lang['commerce.delivery_types.delete_named'] = 'Verwijder leveringstype "[[+name]]" (#[[+id]])';
$_lang['commerce.add_comDeliveryType'] = 'Standaard leveringstype toevoegen';
$_lang['commerce.comDeliveryType'] = 'Standaard leveringstype';
$_lang['commerce.delivery_type.shipping_step'] = 'Toon verzendstap';
$_lang['commerce.delivery_type.shipping_step.description'] = 'Wanneer een bestelling producten met dit verzendtype bevat, moet de verzend stap dan in de checkout worden getoond? Kies je "altijd", dan zal de verzendstap altijd getoond worden, met "nooit" is de stap nooit zichtbaar, en bij de optie "indien nodig" wordt de stap enkel getoond als er meerdere opties zijn voor de verzendmethode.';
$_lang['commerce.delivery_type.shipping_step.required'] = 'Altijd';
$_lang['commerce.delivery_type.shipping_step.depends'] = 'Indien nodig';
$_lang['commerce.delivery_type.shipping_step.never'] = 'Nooit';
// Shipping methods
$_lang['commerce.shippingmethods'] = 'Verzendmethoden';
$_lang['commerce.shippingmethods.add'] = 'Verzendmethode toevoegen';
$_lang['commerce.shippingmethods.edit'] = 'Bewerk verzendmethode';
$_lang['commerce.shippingmethods.delete'] = 'Verwijder verzendmethode';
$_lang['commerce.shippingmethods.delete_named'] = 'Verwijder verzendmethode "[[+name]]" (#[[+id]])';
$_lang['commerce.shippingmethods.name_description'] = 'De naam van de verzendmethode zoals gepresenteerd aan de klant.';
$_lang['commerce.shippingmethods.description_description'] = 'Een langere beschrijving die de klant krijgt te zien bij het kiezen van de verzendmethode (afhankelijk van het ontwerp van uw kassa).';
$_lang['commerce.shippingmethods.pricing'] = 'Prijzen';
$_lang['commerce.shippingmethods.price_description'] = 'Een vaste prijs voor de verzendmethode in centen.';
$_lang['commerce.shippingmethods.price_percentage_description'] = 'Een percentage van het totaal van de bestelling die moet worden berekend voor de verzendmethode. Dit wordt gedefinieerd als een getal met maximaal 4 decimalen (bijvoorbeeld 2.5 voor een 2.5% vergoeding).';
$_lang['commerce.shippingmethods.availability'] = 'Beschikbaarheid';
$_lang['commerce.shippingmethods.countries.description'] = 'Lijst met door komma\'s gescheiden landcodes waar de verzendmethode voor geactiveerd moet zijn.';
$_lang['commerce.comShippingMethod'] = 'Standard verzendmethode';
$_lang['commerce.add_comShippingMethod'] = 'Standaard verzendmethode toevoegen';
$_lang['commerce.comShippingMethodByCountry'] = 'Land-specifieke verzendmethode';
$_lang['commerce.comShippingMethodByWeight'] = 'Gewicht-specifieke verzendmethode';
$_lang['commerce.add_comShippingMethodByWeight'] = 'Gewicht-specifieke verzendmethode toevoegen';
$_lang['commerce.add_comShippingMethodByCountry'] = 'Land-specifieke verzendmethode toevoegen';

// Shipments
$_lang['commerce.shipments'] = 'Zendingen';
$_lang['commerce.shipment'] = 'Zending';
$_lang['commerce.shipment.add'] = 'Zending toevoegen';
$_lang['commerce.shipment.edit'] = 'Zending bewerken';
$_lang['commerce.shipment.delete'] = 'Verwijder verzending';
$_lang['commerce.shipment.still_in_use'] = 'Deze verzending bevat nog producten, dus het kan niet worden verwijderd.';
$_lang['commerce.shipment.cant_edit'] = 'Het is niet mogelijk een bestelling die gearchiveerd of geannuleerd is te bewerken. Verander de status, of plaats een nieuwe bestelling.';
$_lang['commerce.tracking_reference'] = 'Tracking code';
$_lang['commerce.shipment_type'] = 'Verzendingstype';
$_lang['commerce.shipment_type.description'] = 'Uitbreidbare verzendingstypen maken het mogelijk om (al dan niet geautomatiseerd) verzend of leveringsprocessen te beheren. Wanneer een verzendingstype is toegewezen komt er mogelijk meer configuratie beschikbaar op het bijbehorende leveringstype, an/of op producten die het leveringstype gebruiken.';
$_lang['commerce.comOrderShipment'] = 'Standaard levering';

// Editing address
$_lang['commerce.edit_address'] = 'Bewerk adres';
$_lang['commerce.add_address'] = '[[+type]] toevoegen';
$_lang['commerce.address_type'] = 'Adrestype';

// Configuration checklist
$_lang['commerce.checklist.success'] = 'Ziet er goed uit!';
$_lang['commerce.checklist.warning'] = 'Waarschuwing';
$_lang['commerce.checklist.error'] = 'Fout';
$_lang['commerce.checklist.products'] = 'Producten aangemaakt';
$_lang['commerce.checklist.products_failed'] = 'Je hebt nog geen producten aangemaakt. <a href="https://docs.modmore.com/en/Commerce/v1/Product_Catalog/index.html">Meer informatie over de product catalogus</a>.';
$_lang['commerce.checklist.shipping_methods'] = 'Verzendmethodes ingesteld';
$_lang['commerce.checklist.shipping_methods_failed'] = 'Je hebt nog geen verzendmethoden aangemaakt, of deze zijn niet ingeschakeld in de live modus. <a href="https://docs.modmore.com/en/Commerce/v1/Shipping_Methods.html">Meer informatie over verzendmethoden</a>.';
$_lang['commerce.checklist.shipping_methods_none'] = 'Verzendtype <b>[[+delivery_type]]</b> heeft geen actieve verzendmethoden';
$_lang['commerce.checklist.shipping_methods_none_under_total'] = 'Verzendtype <b>[[+delivery_type]]</b> heeft geen actieve verzendmethoden voor bestellingen met een totaalbedrag van minder dan [[+total]]';
$_lang['commerce.checklist.shipping_methods_none_over_total'] = 'Verzendtype <b>[[+delivery_type]]</b> heeft geen actieve verzendmethoden voor bestellingen met een totaalbedrag boven [[+total]]';
$_lang['commerce.checklist.payment_methods'] = 'Betalingsmethoden ingesteld';
$_lang['commerce.checklist.payment_methods_failed'] = 'Je hebt nog geen betaalmethoden aangemaakt, of deze zijn niet ingeschakeld in de live modus. <a href="https://docs.modmore.com/en/Commerce/v1/Payment_Methods/index.html">Meer informatie over betaalmethoden</a>.';
$_lang['commerce.checklist.statuses'] = 'Statussen ingesteld';
$_lang['commerce.checklist.statuses_failed'] = 'You haven\'t created any statuses yet. <a href="https://docs.modmore.com/en/Commerce/v1/Statuses/index.html">Learn more about statuses</a>.';
$_lang['commerce.checklist.statuses_draft_failed'] = 'The default status for draft orders either is not set, or it is set to a status that is not in the <code>new</code> state. <a href="https://docs.modmore.com/en/Commerce/v1/Statuses/index.html">Learn more about statuses</a>.';
$_lang['commerce.checklist.statuses_paid_change_failed'] = 'The default status change to execute when a draft order is paid is not set, or the status change does not belong to the configured draft status. <a href="https://docs.modmore.com/en/Commerce/v1/Statuses/index.html">Learn more about statuses</a>.';
$_lang['commerce.checklist.statuses_paid_status_failed'] = 'The target status for when the order is ready for processing does not exist, or is not a status assigned to the "Processing" state. <b>This will cause customers to enter an infinite loop after completing payment.</b> <a href="https://docs.modmore.com/en/Commerce/v1/Statuses/index.html">Learn more about statuses</a>.';
$_lang['commerce.checklist.license'] = 'Commerce Licentie';
$_lang['commerce.checklist.license.invalid'] = 'Dit domein heeft geen geldige licentie.';
$_lang['commerce.checklist.license.development'] = 'De site gebruikt op dit moment een gratis licentie voor gebruik tijdens het bouwen van de webshop. Om live modus in te schakelen, verhuis de site naar een live domein en wijs een volledige licentie toe aan het domein.';
$_lang['commerce.checklist.coupons'] = 'Coupons geconfigureerd';
$_lang['commerce.checklist.coupons_failed'] = 'Coupons zijn ingeschakeld, maar er zijn geen actieve couponcodes.';
$_lang['commerce.checklist.https'] = 'HTTPS controle';
$_lang['commerce.checklist.https_generated_link_fail'] = 'De door MODX gegenereerde link naar de kassa pagina (#[[+resource]]) gebruikt geen HTTPS.';
$_lang['commerce.checklist.https_curl_fail'] = 'De kassa pagina kon niet met HTTPS worden geladen ([[+url]]). Hierbij is cURL fout [[+error]] opgetreden: [[+message]]';
$_lang['commerce.checklist.https_status_fail'] = 'Status code [[+code]] ontvangen bij het laden van de kassa pagina via HTTPS op [[+url]]. ';
$_lang['commerce.checklist.currencies'] = 'Valuta\'s';
$_lang['commerce.checklist.no_currencies'] = 'Er zijn op dit moment helemaal geen valuta\'s ingesteld. Maak ze aan via Configuratie > Valuta\'s, of herinstalleer Commerce om een aantal standaard valuta\'s aan te maken.';
$_lang['commerce.checklist.no_active_currencies'] = 'Hoewel er valuta\'s zijn aangemaakt, is er op dit moment geen enkele valuta ingeschakeld voor gebruik bij product prijzen. Ga naar Configuratie > Valuta\'s en schakel één of meerdere valuta\'s in voor het gebruik bij producten.';
$_lang['commerce.checklist.default_currency_invalid'] = 'De standaard valuta "[[+currency]]" bestaat niet. Configureer de standaard valuta via Configuratie > Valuta\'s, of door de commerce.currency systeeminstelling te bewerken.';
$_lang['commerce.checklist.context_currency_invalid'] = 'De valuta "[[+currency]]" voor context "[[+context]]" bestaat niet. Maak de valuta aan, of verander de commerce.currency context instelling in de [[+context]] context.';
$_lang['commerce.checklist.cron'] = 'Cron for Scheduler';
$_lang['commerce.checklist.scheduler_not_available'] = 'The scheduler is not available, indicating a cron job is not (or not correctly) configured. While you can use Commerce features without the scheduler, using it can boost the performance of the checkout and it may be required for certain extensions. If you\'ve only just enabled the required cron job, it may take a minute to register. <a href="https://docs.modmore.com/en/Commerce/v1/Scheduler/index.html">Learn more in the documentation.</a>';
$_lang['commerce.checklist.admin_template'] = 'Admin Template';
$_lang['commerce.checklist.admin_template.warning_msg'] = 'The admin templates have been copied to the following custom theme path(s): [[+paths]] This can potentially break the interface when updating Commerce and is not recommended.';

// Currencies
$_lang['commerce.currency'] = 'Valuta';
$_lang['commerce.currencies'] = 'Valuta\'s';
$_lang['commerce.add_currency'] = 'Valuta toevoegen';
$_lang['commerce.edit_currency'] = 'Bewerk valuta';
$_lang['commerce.delete_currency'] = 'Verwijder valuta';
$_lang['commerce.delete_currency_named'] = 'Verwijder valuta "[[+name]]" (#[[+id]])';
$_lang['commerce.set_default_currency'] = 'Als standaard instellen';
$_lang['commerce.set_default_currency.updated'] = 'Gelukt! [[+currency]] is nu ingesteld als de standaard valuta.';
$_lang['commerce.currency_not_found'] = 'Kon de valuta niet vinden.';
$_lang['commerce.alpha_code'] = 'Alphanumerieke Code';
$_lang['commerce.numeric_code'] = 'Numerieke Code';
$_lang['commerce.subunits'] = 'Aantal subeenheden';
$_lang['commerce.subunits.description'] = 'Het aantal subeenheden geeft aan hoeveel cijfers er achter de komma staan in deze valuta. Voor de meeste valuta\'s dit aantal is 2, maar sommige valuta\'s hebben helemaal geen subeenheden of maar liefst 8.';
$_lang['commerce.currency_prefix'] = 'Voorvoegsel';
$_lang['commerce.currency_prefix.description'] = 'Meestal het valutasymbool, zoals € of $.';
$_lang['commerce.currency_suffix'] = 'Achtervoegsel';
$_lang['commerce.currency_suffix.description'] = 'Met sommige valuta\'s wordt de alphanumerieke code, of het valutasymbool achter het bedrag geplaatst.';
$_lang['commerce.currency_formatting'] = 'Opmaak';
$_lang['commerce.decimal_point'] = 'Decimaalteken';
$_lang['commerce.decimal_point.description'] = 'Het scheidingsteken om decimalen aan te geven, meestal een punt of komma.';
$_lang['commerce.thousands_separator'] = 'Scheidingsteken voor duizendsten';
$_lang['commerce.thousands_separator.description'] = 'Het teken tussen duizenden, meestal een punt, komma, of spatie.';
$_lang['commerce.example_format'] = 'Voorbeeld opmaak';
$_lang['commerce.currency_usage'] = 'Gebruikt voor';
$_lang['commerce.system_default'] = 'Systeemstandaard';
$_lang['commerce.used_for_product_pricing'] = 'Product prijzen'; // Shown in the Currency grid under "Used for" when the currency is enabled and products can set their pricing in the currency

// Reports
$_lang['commerce.reports'] = 'Rapportages';
$_lang['commerce.menu.reports_products'] = 'Producten';
$_lang['commerce.menu.reports_financial'] = 'Financieel';
$_lang['commerce.menu.reports_orders'] = 'Bestellingen';
$_lang['commerce.menu.reports_discounts'] = 'Kortingen';
$_lang['commerce.download_report'] = 'Rapportage downloaden';
$_lang['commerce.report_format'] = 'Rapportindeling';
$_lang['commerce.report_format.csv'] = 'CSV';
$_lang['commerce.report_format.xml'] = 'XML';
$_lang['commerce.report_format.json'] = 'JSON';
$_lang['commerce.report_format.xlsx'] = 'Excel 2007';
$_lang['commerce.report_format.xls'] = 'Excel 5';
$_lang['commerce.report_format.html'] = 'HTML';
$_lang['commerce.report.group_by_currency'] = 'Groeperen op valuta';
$_lang['commerce.report.sales'] = 'Dagelijkse Verkoop';
$_lang['commerce.report.sales.description'] = 'Laat de totale verkopen zien voor een bepaalde periode, gegroepeerd per dag.';
$_lang['commerce.report.products'] = 'Producten';
$_lang['commerce.report.products.description'] = 'Volledige export van de productgegevens zoals opgeslagen in de Commerce database.';
$_lang['commerce.report.topproducts'] = 'Top Producten';
$_lang['commerce.report.topproducts.description'] = 'Maakt een rapportage met alle producten, met daarbij de verkochte aantallen en gegenereerde omzet. Bij het kiezen van een periode zullen alleen producten die binnen die periode zijn verkocht worden opgenomen in het rapport.';
$_lang['commerce.report.topproducts.quantity_bar'] = 'Hoeveelheid (staafdiagram)';
$_lang['commerce.report.topproducts.quantity_pie'] = 'Hoeveelheid (cirkeldiagram)';
$_lang['commerce.report.topproducts.revenue_bar'] = 'Totalen (staafdiagram)';
$_lang['commerce.report.topproducts.revenue_pie'] = 'Totalen (cirkeldiagram)';
$_lang['commerce.report.orders'] = 'Bestellingen';
$_lang['commerce.report.orders.description'] = 'Full export of orders, including billing and shipping address. Purchased items can be included by checking the box and will cause a single order to be returned in multiple rows, in which the duplicate rows only contain the items.';
$_lang['commerce.report.addresses'] = 'Addressen';
$_lang['commerce.report.addresses.description'] = 'Full export of the addresses used in orders that are "Processing" or "Completed".';
$_lang['commerce.report.period'] = 'Periode';
$_lang['commerce.report.period_from'] = 'Vanaf';
$_lang['commerce.report.period_until'] = 'Tot';
$_lang['commerce.report.created_after'] = 'Gemaakt na';
$_lang['commerce.report.created_before'] = 'Gemaakt voor';
$_lang['commerce.report.include_removed'] = 'Ook verwijderde items gebruiken';
$_lang['commerce.report.period.all'] = 'Alles';
$_lang['commerce.report.period.1y'] = '1 jaar';
$_lang['commerce.report.period.6m'] = '6 maanden';
$_lang['commerce.report.period.3m'] = '3 maanden';
$_lang['commerce.report.period.1m'] = '1 maand';
$_lang['commerce.report.period.1w'] = '1 week';
$_lang['commerce.report.period.3d'] = '72 uur';
$_lang['commerce.report.period.1d'] = '24 uur';
$_lang['commerce.report.total_sales'] = 'Totaal verkocht';
$_lang['commerce.report.total_orders'] = 'Totaal bestellingen';
$_lang['commerce.report.total_items'] = 'Totaal items';
$_lang['commerce.report.taxes_collected'] = 'Belasting geïnd';
$_lang['commerce.report.taxes_collected.description'] = 'Levert een rapport aan met alle individuele geïnde belasting, per orderregel, op orders die in verwerking zijn of reeds voltooid.';
$_lang['commerce.report.taxes_collected.order_created'] = 'Order aangemaakt';
$_lang['commerce.report.tax_summary'] = 'Belasting overzicht';
$_lang['commerce.report.tax_summary.description'] = 'Maakt een samenvatting van de BTW die is gerekend aan klanten op alle orders in verwerking, voltooid, of geannuleerd.';
$_lang['commerce.report.coupons'] = 'Couponcodes';
$_lang['commerce.report.coupons.description'] = 'Maakt het mogelijk om coupon codes te exporteren die in een bepaalde periode zijn aangemaakt. Dit bevat ook het aantal keer dat de coupon is gebruikt.';
$_lang['commerce.report.transactions'] = 'Transacties';
$_lang['commerce.report.transactions.description'] = 'Maakt het mogelijk om alle transacties in een bepaalde periode te exporteren.';
$_lang['commerce.report.productcustomers'] = 'Klanten die een product hebben gekocht';
$_lang['commerce.report.productcustomers.description'] = 'Exporteert een lijst met bestelde producten, inclusief order addressen en specifieke product gegevens.';
$_lang['commerce.report.or_date_range'] = 'Of kies een specifieke vanaf en tot datum, waarbij de geselecteerde data inbegrepen zijn.';
$_lang['commerce.report.group_on_country'] = 'Groepeer op land';
$_lang['commerce.report.empty_filter'] = '(geen)';
$_lang['commerce.report.context'] = 'Context';
$_lang['commerce.report.include_items'] = 'Include additional rows with purchased items';

$_lang['commerce.gateway.test_mode'] = 'Test modus';
$_lang['commerce.gateway.authnet.api_login_id'] = 'Login ID';
$_lang['commerce.gateway.authnet.api_login_id.description'] = 'Het Login ID voor Authorize.net';
$_lang['commerce.gateway.authnet.transaction_key'] = 'Transactie Key';
$_lang['commerce.gateway.authnet.transaction_key.description'] = 'De transactie key wordt op de server gebruikt om de daadwerkelijke transactie uit te voeren. Een nieuwe key kan aangemaakt worden in de Authorize.net merchant interface door te navigeren naar Account > Settings > Security Settings > API Credentials & Keys.';
$_lang['commerce.gateway.authnet.client_key'] = 'Publieke Client Key';
$_lang['commerce.gateway.authnet.client_key.description'] = 'De public client key wordt in de browser gebruikt. Het kan worden aangemaakt in de Authorize.net merchant interface, onder Account > Settings > Security Settings > General Security Settings > Manage Public Client Key.';
$_lang['commerce.gateway.authnet.test_mode.description'] = 'Geef aan of deze gegevens voor de sandbox of live modus gebruikt kunnen worden. Let erop dat de betaalmethode ook in de juiste Commerce modus wordt gebruikt.';
$_lang['commerce.gateway.authnet.developer_mode'] = 'Ontwikkelaarsmodus';
$_lang['commerce.gateway.authnet.developer_mode.description'] = 'Test modus is soms ook aangeduid als developer modus, maar is in dit geval apart geconfigureerd. Als test modus is aangevinkt, zet dan ook de developer modus aan.';
$_lang['commerce.gateway.braintree.publicKey'] = 'Public Key';
$_lang['commerce.gateway.braintree.publicKey.description'] = 'The Public Key is used for authentication, and can be found in the Braintree Dashboard under Settings > API > API Keys section.';
$_lang['commerce.gateway.braintree.privateKey'] = 'Secret Key';
$_lang['commerce.gateway.braintree.privateKey.description'] = 'The Secret Key is used for the server-side communication, and can be found in the Braintree Dashboard under Settings > API, API Keys section.';
$_lang['commerce.gateway.braintree.merchantId'] = 'Merchant ID';
$_lang['commerce.gateway.braintree.merchantId.description'] = 'The Merchant ID is used as part of the authentication with Braintree, found under Settings > API in the Client Side Encryption section.';
$_lang['commerce.gateway.braintree.testMode'] = 'Test Modus';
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

$_lang['commerce.creditcard'] = 'Creditcard';
$_lang['commerce.creditcard_security'] = 'Creditcardbeveiliging'; // security in the sense of 3dsecure or not
$_lang['commerce.creditcard_brand'] = 'Creditcard merk';
$_lang['commerce.payment'] = 'Betaling';
$_lang['commerce.payments'] = 'Betalingen';
$_lang['commerce.payment_type'] = 'Betaalwijze';
$_lang['commerce.initiated'] = 'Aangemaakt';
$_lang['commerce.paypal_reference'] = 'PayPal referentienummer';
$_lang['commerce.paypal_account'] = 'PayPal account';
$_lang['commerce.paypal_account_status'] = 'PayPal accountstatus';
$_lang['commerce.paypal_seller_protection'] = 'PayPal-verkopersbescherming';
$_lang['commerce.customer_name'] = 'Klantnaam';
$_lang['commerce.customer_account'] = 'Rekening'; // This is an account in the sense of a bank/checking account
$_lang['commerce.customer_bic'] = 'Bank identificatiecode';
$_lang['commerce.bitcoin_amount'] = 'Bitcoin bedrag';
$_lang['commerce.bitcoin_rate'] = 'BTC-EUR wisselkeurs';
$_lang['commerce.stripe_confirmation_method'] = 'Confirmation Method';
$_lang['commerce.stripe_created'] = 'Intent aangemaakt op';
$_lang['commerce.stripe_payment_method'] = 'Betaalmethode ID';
$_lang['commerce.transfer_reference'] = 'Overboekingreferentie'; // e.g. bank transfer reference that the customer may see
$_lang['commerce.voucher'] = 'Waardebon'; // the number/reference for things like gift cards or coupons that were used
$_lang['commerce.issuer'] = 'Uitgevende instelling'; // issuer (brand) of a card or bank
$_lang['commerce.guest_checkout'] = 'Checkout als gast';
$_lang['commerce.profileId'] = 'Profiel ID'; // Mollie profile ID

$_lang['commerce.gateway.multisafepay.api_key'] = 'API Key';
$_lang['commerce.gateway.multisafepay.api_key.description'] = 'De API Key voor MultiSafePay kan in het merchant dashboard gevonden worden, onder Instellingen > Website-instellingen.';
$_lang['commerce.gateway.multisafepay.locale'] = 'Locale';
$_lang['commerce.gateway.multisafepay.locale.description'] = 'De ISO 639-1 taalcode om te gebruiken op de betaalpagina van MultiSafePay. Dit is standaard en voor Engels.';
$_lang['commerce.gateway.multisafepay.test_mode.description'] = 'Zet de test modus aan om de sandbox modus te gebruiken tijdens het testen. Zet ook de beschikbaarheid van betaalmethode op test modus.';
$_lang['commerce.gateway.multisafepay.gateway'] = 'Betaalmethode';
$_lang['commerce.gateway.multisafepay.gateway.any'] = 'Allemaal';
$_lang['commerce.gateway.multisafepay.gateway.description'] = 'De gateway die je wilt gebruiken. Als "allemaal" is gekozen zal de klant worden omgeleid naar de checkout pagina van MultiSafePay waar de betaalmethode gekozen kan worden.';
$_lang['commerce.gateway.sagepay.vendor'] = 'Vendor';
$_lang['commerce.gateway.sagepay.vendor.description'] = 'De naam van de te gebruiken account. Dit is de primaire gebruikersnaam voor het inloggen op MySagePay. ';
$_lang['commerce.gateway.sagepay.auth_note'] = 'Let op: SagePay is afhankelijk van het Server IP adres';
$_lang['commerce.gateway.sagepay.auth_note.description'] = 'SagePay gebruikt geen verdere API Keys of wachtwoorden om te functioneren. In plaats daarvan worden transacties geaccepteerd met alleen de vendor naam en het IP adres van de server. Het is daarom dus ook nodig om het IP adres van de server op de whitelist te zetten in MySagePay, door te navigeren naar Settings > Valid IPs. Na het aanmaken van een transactie worden refunds en transactie verificaties met een transactie-specifieke geheime code geverifïeerd.';
$_lang['commerce.VPSTxId'] = 'SagePay Transactie ID';
$_lang['commerce.SecurityKey'] = 'Transactie Security Key';
$_lang['commerce.returnUrl'] = 'Terugkeerlink';
$_lang['commerce.gateway.mollie.api_key'] = 'API Key';
$_lang['commerce.gateway.mollie.api_key.description'] = 'The API Key for the Mollie integration. Can be found in the Mollie Dashboard under Developers > API Keys. Note that Mollie provides two keys: Live and Test. Contrary to other gateways (which switch between test/live modes based on the Commerce mode), Mollie infers the environment from the API Key. So make sure to use the right key for the right mode.';
$_lang['commerce.gateway.mollie.profile_id'] = 'Profile Id';
$_lang['commerce.gateway.mollie.profile_id.description'] = 'The Profile Id for the Mollie integration. Can be found in the Mollie Dashboard under Developers > API Keys. This is only required for "On Page" credit card payments.';
$_lang['commerce.gateway.mollie.payment_method'] = 'Betaalmethode';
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
$_lang['commerce_products'] = '[Commerce] Product lijst';
$_lang['commerce.productstv.link_product'] = 'Koppel bestaand product'; // This is shown on a button that allows users to search through existing products, and link them to a resource
$_lang['commerce.productstv.unlink'] = 'Ontkoppelen'; // This is shown on a button, when clicked the product will be unlinked from the resource (but not deleted).
$_lang['commerce.productstv.drag_to_reorder'] = 'Versleep de producten om de volgorde aan te passen'; // (ARIA) Label on the sort handle
$_lang['commerce.productstv.is_bundle_product'] = 'Dit is een <b>Product Bundel</b>, met daarin de volgende producten:'; // Shown when the product is a bundle product, followed by a list of the included products
$_lang['commerce.productstv.max_products'] = 'Maximaal aantal producten';
$_lang['commerce.productstv.max_products.desc'] = 'Het maximale aantal producten dat toegevoegd of gekoppeld mag worden. Stel de waarde in op 0 om een onbeperkt aantal producten toe te staan. ';
$_lang['commerce.productstv.product_type'] = 'Nieuw product type';
$_lang['commerce.productstv.product_type.desc'] = 'Het standaard product type dat gebruikt wordt wanneer een gebruiker besluit een nieuw product aan te maken.';

// Matrix TV
$_lang['commerce_matrix'] = '[Commerce] Productmatrix';
$_lang['commerce.matrix.save_resource_first'] = 'De pagina moet eerst worden opgeslagen voor de productmatrix geactiveerd kan worden.';
$_lang['commerce.matrix.column'] = 'Kolom';
$_lang['commerce.matrix.row'] = 'Rij';
$_lang['commerce.matrix.edit'] = 'Beheer matrix opties';
$_lang['commerce.matrix.column_name'] = 'Kolom label';
$_lang['commerce.matrix.row_name'] = 'Rijlabel';
$_lang['commerce.matrix.sku_template'] = 'Product SKU template';
$_lang['commerce.matrix.sku_template_desc'] = 'Een Twig template om te bepalen hoe de SKUs voor producten worden gegenereerd. Gebruik {{ column.sku }} en {{ row.sku }} om de SKU van respectievelijk de kolom en de rij in te voegen. Een template van "PRODUCT-{{ column.sku }}-{{ row.sku }}" waar de kolom een SKU heeft van "KLEIN" en de rij een SKU heeft van "GROEN" resulteert bijvoorbeeld in een product SKU van "PRODUCT-KLEIN-GROEN".';
$_lang['commerce.matrix.name_template'] = 'Product naam template';
$_lang['commerce.matrix.name_template_desc'] = 'Een Twig template om te bepalen hoe de namen voor producten worden gegenereerd. Gebruik {{ column.name }} en {{ row.name }} om de naam van respectievelijk de kolom en de rij in te voegen. Een template van "{{ row.name }} T-Shirt ({{ column.name }})" waar de kolom een naam heeft van "S" en de rij "Groen" als naam heeft, resulteert bijvoorbeeld in een product naam van "Groen T-Shirt (S)".';
$_lang['commerce.matrix.base_price'] = 'Basisprijs';
$_lang['commerce.matrix.base_pricing_desc'] = 'De prijzen hebben effect op alle producten in de matrix. De primaire prijs die je instelt voor elke valuta, zal opgeteld worden op de prijs voor de rij en kolom. Extra prijzen die je toevoegt (zoals een aanbieding) zal gekopieerd worden naar het product, zonder dat daarbij prijzen worden aangepast. Ook prijzen die op de rij of kolom worden toegevoegd worden gekopieerd naar het individuele product. Als je prijzen wijzigt op het product, dan zullen die weer worden overschreven zodra de matrix, rij, of kolom wordt bewerkt.';
$_lang['commerce.matrix.base_weight'] = 'Basis gewicht';
$_lang['commerce.matrix.base_weight_desc'] = 'Het standaard gewicht voor producten in deze matrix.';
$_lang['commerce.matrix.column_add'] = 'Kolom aan matrix toevoegen';
$_lang['commerce.matrix.column_edit'] = 'Matrix kolom bewerken';
$_lang['commerce.matrix.row_add'] = 'Rij aan matrix toevoegen';
$_lang['commerce.matrix.row_edit'] = 'Matrix rij bewerken';
$_lang['commerce.matrix.row_sku_description'] = 'Het rij-specifieke segment van de SKU. Dit wordt, afhankelijk van de opties van de productmatrix, ingevoegd in de SKU van de individuele producten.';
$_lang['commerce.matrix.price_change'] = 'Prijs verandering';
$_lang['commerce.matrix.price_change_description_row'] = 'Optional. The amount to add (or remove from) the price for products in this row. This is based on the combination of the base price on the matrix, the price set on the column, and the price set on the row here. If you add any extra price types (like a sale), they will be copied to the product without any changes to their configuration. If you set price types on the individual products, they will be overwritten by price types set on the matrix, row, or column, when those are edited.';
$_lang['commerce.matrix.price_change_description_column'] = 'Optional. The amount to add (or remove from) the price for products in this column. This is based on the combination of the base price on the matrix, the price set on the row, and the price set on the column here. If you add any extra price types (like a sale), they will be copied to the product without any changes to their configuration. If you set price types on the individual products, they will be overwritten by price types set on the matrix, row, or column, when those are edited.';
$_lang['commerce.matrix.delete_row'] = 'Verwijder matrix rij';
$_lang['commerce.matrix.delete_row_named'] = 'Verwijder rij "[[+name]]"';
$_lang['commerce.matrix.delete_column'] = 'Verwijder matrix kolom';
$_lang['commerce.matrix.delete_column_named'] = 'Verwijder kolom "[[+name]]"';
$_lang['commerce.matrix.row_attribute'] = 'Standaard rijlabel';
$_lang['commerce.matrix.row_attribute.desc'] = 'Standaard label voor een attribuut die als rij in de matrix wordt getoond. Dit kan in de matrix interface worden bewerkt.';
$_lang['commerce.matrix.column_attribute'] = 'Standaard kolomlabel';
$_lang['commerce.matrix.column_attribute.desc'] = 'Standaard label voor een attribuut die als kolom in de matrix wordt getoond. Dit kan in de matrix interface worden bewerkt.';

$_lang['commerce.matrix.invalid.title'] = 'Producten zijn verplaatst of gedupliceerd';
$_lang['commerce.matrix.invalid.principal'] = 'Deze product matrix is toegewezen aan [[+principal]]. Kies hieronder hoe u wilt doorgaan.';
$_lang['commerce.matrix.invalid.action.new'] = 'Nieuwe matrix';
$_lang['commerce.matrix.invalid.action.new.desc'] = 'Maakt een nieuwe, lege, product matrix aan op basis van de standaardconfiguratie.';
$_lang['commerce.matrix.invalid.action.duplicate'] = 'Producten kopiëren';
$_lang['commerce.matrix.invalid.action.duplicate.desc'] = 'Kopieert de configuratie, rijen, kolommen, en productinformatie van [[+principal]], zodat je de verschillende producten afzonderlijk kunt beheren en wijzigen.';
$_lang['commerce.matrix.invalid.action.reassign'] = 'Verplaats producten';
$_lang['commerce.matrix.invalid.action.reassign.desc'] = 'Verplaatst de producten hierheen, zodat ze hier beheerd kunnen worden. De producten zijn na deze actie niet meer geldig op [[+principal]].';
$_lang['commerce.matrix.create'] = 'Nieuwe matrix maken';
$_lang['commerce.matrix.duplicated'] = 'Producten gekopieerd';
$_lang['commerce.matrix.duplicated.desc'] = 'De matrix configuratie, rijen, kolommen, en producten zijn gekopieerd. Wijzigingen die u nu hier aanbrengt zullen alleen invloed hebben op de producten op deze pagina.';
$_lang['commerce.matrix.moved'] = 'Producten verplaatst';
$_lang['commerce.matrix.moved.desc'] = 'De volledige matrix is verplaatst, en is niet meer geldig op de oude locatie.';

$_lang['commerce_pricing'] = '[Commerce] Prijzen voor document product';

// Invoicing
$_lang['commerce.invoice'] = 'Factuur';
$_lang['commerce.invoice_date'] = 'Factuurdatum';
$_lang['commerce.invoice_number'] = 'Factuurnummer';

// Dashboard
$_lang['commerce.dashboard.showing_period'] = 'Toont [[+period]]'; // current situation, e.g. "Showing last month"
$_lang['commerce.dashboard.show_period'] = 'toon <span style="font-weight: 500">[[+period]]</span>'; // action, e.g. "Show last week"
$_lang['commerce.dashboard.period_1w'] = 'afgelopen week';
$_lang['commerce.dashboard.period_1m'] = 'afgelopen maand';
$_lang['commerce.dashboard.received_orders'] = 'Ontvangen bestellingen';
$_lang['commerce.dashboard.average_order_total'] = 'Gemiddeld totaalbedrag';
$_lang['commerce.dashboard.total_revenue'] = 'Totale omzet';
$_lang['commerce.dashboard.abandoned_orders'] = 'Onafgemaakte bestellingen';
$_lang['commerce.dashboard.loggedin_customers'] = 'Ingelogde klanten';
$_lang['commerce.dashboard.new_orders_status'] = 'Nieuwe bestellingen in [[+status]]'; // e.g. "New orders in [Received]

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

