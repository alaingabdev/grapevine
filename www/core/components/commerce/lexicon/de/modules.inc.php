<?php

// Modules
$_lang['commerce.module'] = 'Modul';
$_lang['commerce.find_modules'] = 'Verfügbaren Module finden';
$_lang['commerce.edit_module'] = 'Modul bearbeiten';
$_lang['commerce.author'] = 'Autor';

// Module > Coupons
$_lang['commerce.module.coupons'] = 'Gutscheine';
$_lang['commerce.module.coupons.description'] = 'Fügt im Manager den Bereich Gutscheine hinzu und ermöglicht die Verarbeitung von Gutscheinen im Warenkorb.';
$_lang['commerce.coupon'] = 'Gutschein';
$_lang['commerce.coupon_code'] = 'Gutschein-Code';
$_lang['commerce.coupon_placeholder'] = 'COUPON-123-ABC';
$_lang['commerce.coupons'] = 'Gutscheine';
$_lang['commerce.coupon_applied'] = '<b>[[+code]]</b> für [[+discount]] Rabatt angewendet.';
$_lang['commerce.coupon_name'] = 'Gutschein [[+code]]';
$_lang['commerce.code'] = 'Code';
$_lang['commerce.code.desc'] = 'The code the customer has to enter to claim the discount.';
$_lang['commerce.active_coupons'] = 'Aktive Gutscheine';
$_lang['commerce.expired_coupons'] = 'Abgelaufene Gutscheine';
$_lang['commerce.coupon_usage'] = 'Gutschein-Nutzung';
$_lang['commerce.usage'] = 'Zulässige Nutzung';
$_lang['commerce.add_coupon'] = 'Gutschein hinzufügen';
$_lang['commerce.update_coupon'] = 'Gutschein aktualisieren';
$_lang['commerce.enable_coupon'] = 'Gutschein aktivieren';
$_lang['commerce.disable_coupon'] = 'Gutschein deaktivieren';
$_lang['commerce.delete_coupon'] = 'Gutschein löschen';
$_lang['commerce.delete_coupon_named'] = 'Gutschein "[[+code]]" löschen';
$_lang['commerce.discount_percentage'] = 'Rabatt prozentual';
$_lang['commerce.discount_percentage.desc'] = 'Prozentsatz mit bis zu 4 Nachkommastellen (z.B. 2.5 für eine 2,5 % Gebühr)';
$_lang['commerce.available_from'] = 'Verfügbar ab';
$_lang['commerce.available_until'] = 'Verfügbar bis';
$_lang['commerce.max_uses'] = 'Maximale Nutzung';
$_lang['commerce.last_used'] = 'Zuletzt verwendet';
$_lang['commerce.times_used'] = 'Anzahl verwendet';
$_lang['commerce.enabled'] = 'Aktiviert';
$_lang['commerce.time_between'] = 'Verfügbar zwischen';
$_lang['commerce.used_on'] = 'Verwendet auf';
$_lang['commerce.do_you_have_a_coupon'] = 'Haben Sie einen Gutschein?';
$_lang['commerce.coupon_error.total_too_low'] = 'Der Gutscheincode ist nur gültig für einen Mindestbestellwert von [[+minimum_order_total_formatted]].';
$_lang['commerce.coupon_error.total_too_high'] = 'Der Gutscheincode ist nur gültig für einen Maximalbestellwert von [[+maximum_order_total_formatted]].';
$_lang['commerce.coupon_error.not_yet_active'] = 'Der von Ihnen eingegebene Gutscheincode ist noch nicht aktiv. Bitte noch einmal ab [[+available_from_formatted]] versuchen.';
$_lang['commerce.coupon_error.expired'] = 'Der Gutschein, den Sie einlösen wollten ist am [[+available_until_formatted]] abgelaufen.';
$_lang['commerce.coupon_error.already_used'] = 'Der Gutschein, den Sie einlösen wollten wurde bereits verwendet.';
$_lang['commerce.coupon_error.disabled'] = 'Der Gutschein, den Sie einlösen wollten ist nicht mehr aktiv.';
$_lang['commerce.coupon_error.notfound'] = 'Der Gutschein, den Sie einlösen wollten ist nicht vorhanden. Stellen Sie sicher, dass Ihre Eingabe richtig ist.';
$_lang['commerce.coupon_error.already_applied'] = 'Sie haben bereits einen Gutscheincode eingeben. Entfernen Sie ggf. den anderen Gutschein.';
$_lang['commerce.coupon_error.product_specific'] = 'Dieser Gutscheincode ist leider nur für bestimmte Produkte gültig.';
$_lang['commerce.coupon_error.not_enough_items'] = 'Please add at least [[+minimum_order_items]] products to your cart to use this coupon.';
$_lang['commerce.coupon_error.too_many_items'] = 'Sorry, this coupon is only valid for up to [[+maximum_order_items]] products.';
$_lang['commerce.validate_coupon'] = 'Gutschein überprüfen';
$_lang['commerce.coupon_added'] = 'Gutschein [[+code]] ist gültig und wurde berücksichtigt!';
$_lang['commerce.remove_coupon'] = 'Gutschein entfernen';
$_lang['commerce.coupon_removed'] = 'Gutschein [[+code]] wurde aus Ihrer Bestellung entfernt.';

// Module > User Discounts
$_lang['commerce.module.user_discount'] = 'Benutzer & Benutzergruppen Rabatte';
$_lang['commerce.module.user_discount.description'] = 'Aktiviert Benutzer- und Benutzergruppenrabatte, die über das Menü Rabatte > Benutzerrabatte und Rabatte > Benutzergruppenrabatte in der Navigation aufgerufen werden können, nachdem das Modul aktiviert wurde.';
$_lang['commerce.discount_note'] = 'Admin-Hinweis'; // like a "note to self" about why the discount is given, for admin use
$_lang['commerce.update_discount'] = 'Rabatt aktualisieren';
$_lang['commerce.delete_discount'] = 'Rabatt löschen';

$_lang['commerce.user_discount'] = 'Benutzer-Rabatt';
$_lang['commerce.user_discounts'] = 'Benutzer-Rabatte';
$_lang['commerce.applied_user_discount'] = '[[+discount_percentage_formatted]] Benutzer Rabatt';
$_lang['commerce.discount_target.comUserDiscount'] = 'Benutzer';
$_lang['commerce.add_discount.comUserDiscount'] = 'Benutzer-Rabatt hinzufügen';

$_lang['commerce.usergroup_discount'] = 'Benutzegruppen Rabatt';
$_lang['commerce.usergroup_discounts'] = 'Benutzegruppen Rabatte';
$_lang['commerce.applied_usergroup_discount'] = '[[+discount_percentage_formatted]] Benutzergruppen Rabatt';
$_lang['commerce.discount_target.comUserGroupDiscount'] = 'Benutzergruppe';
$_lang['commerce.add_discount.comUserGroupDiscount'] = 'Benutzergruppen Rabatt hinzufügen';

// Module > Free Products
$_lang['commerce.module.free_products'] = 'Kostenloses Produkt';
$_lang['commerce.module.free_products.description'] = 'Allow adding free products to the order automatically when conditions are met.';
$_lang['commerce.free_products'] = 'Kostenlose Produkte';
$_lang['commerce.discount_target.comFreeProductDiscount'] = 'Kostenloses Produkt';
$_lang['commerce.add_discount.comFreeProductDiscount'] = 'Kostenloses Produkt hinzufügen';
$_lang['commerce.module.free_products.order_excluded_products'] = 'Excluded Products';
$_lang['commerce.module.free_products.order_excluded_products.description'] = 'None of the selected products may be in the cart for the free products to be added.';
$_lang['commerce.module.free_products.order_one_of_products'] = 'Require one of Products';
$_lang['commerce.module.free_products.order_one_of_products.description'] = 'At least one of the selected products must be in the cart for the free products to be added.';
$_lang['commerce.module.free_products.order_required_products'] = 'Required Products';
$_lang['commerce.module.free_products.order_required_products.description'] = 'All of the selected products must be in the cart for the free products to be added.';

// Module > Hide Products Tab
$_lang['commerce.module.hideproducts'] = 'Registerkarte "Produkte" verstecken';
$_lang['commerce.module.hideproducts.description'] = 'Entfernt die Registerkarte "Produkte" vom Dashboard. Sinnvoll, wenn Sie einen anderen Katalog verwenden und unerwünschte Produkte in der Hauptnavigation vermeiden möchten.';

// Module > Customers
$_lang['commerce.module.customers'] = 'Kunden';
$_lang['commerce.module.customers.description'] = 'Fügt einen Kunden-Bereich zum Dashboard hinzu. Hier können Sie Nutzerkonten und deren Bestellhistorie so wie Versandadressen von Gastbestellungen einsehen.';
$_lang['commerce.module.customers.registered'] = 'Registriert';
$_lang['commerce.module.customers.guests'] = 'Gäste';
$_lang['commerce.module.customers.username'] = 'Benutzername';
$_lang['commerce.module.customers.order_count'] = 'Anzahl der Bestellungen';
$_lang['commerce.module.customers.order_total'] = 'Gesamtsumme der Bestellung';
$_lang['commerce.module.customers.edit_user'] = 'Benutzer bearbeiten';

// Module > Autofill GeoIP
$_lang['commerce.module.autofillgeoip'] = 'GeoIP automatisch befüllen';
$_lang['commerce.module.autofillgeoip.description'] = 'Ermittelt während der Bestellung Land/Region des Kunden. Diese Daten werden im Adressfeld aufbereitet und sind als Felder {{ geolocated.country }} und {{ geolocated.region }} im restlichen Prozess nutzbar.';
$_lang['commerce.module.autofillgeoip.prefill_state'] = 'Staat/Region automatisch ausfüllen';
$_lang['commerce.module.autofillgeoip.prefill_state.description'] = 'Wenn aktiviert, wird nicht nur das Land, sondern auch Staat/Bundesland automatisch ausgefüllt im "Adresse" Schritt. Sinnvoll in großen Nationen, bei denen die Wahl der Region entsprechende Eindeutigkeit bietet.';
$_lang['commerce.module.autofillgeoip.token'] = 'Zugangs-Token';
$_lang['commerce.module.autofillgeoip.token.description'] = 'Für zahlende Nuter von ipinfo.io: Hier den Zugriffs-Token einfügen, der Ihnen bereitgestellt wurde. Zahlungspflicht entsteht erst ab 1.000 Anfragen/Tag.';

// Module > Default Address
$_lang['commerce.module.defaultaddress'] = 'Standardadresse';
$_lang['commerce.module.defaultaddress.description'] = 'Definiert ein voreingestelltes Land+Region während der Bestellung. Hierdurch können Steuersatz-Regeln bereits beim hinzufügen eines Produkts angewandt werden.';
$_lang['commerce.module.defaultaddress.default_country'] = 'Standard-Land';
$_lang['commerce.module.defaultaddress.default_country.description'] = 'Standard-Land auswählen.';
$_lang['commerce.module.defaultaddress.default_state'] = 'Standard-Staat';
$_lang['commerce.module.defaultaddress.default_state.description'] = 'Standard-Staat auswählen (wird dann vorausgefüllt).';

// Module > Basic Address Validation
$_lang['commerce.module.address_validation.basic'] = 'Einfache Adress-Überprüfung';
$_lang['commerce.module.address_validation.basic.description'] = 'Validierung für die vom Kunden eingegebene Adresse. Testet ob alle Pflichtfelder befüllt wurden und ob bestimmte Felder (z. B. E-Mail) die korrekte Syntax haben.';
$_lang['commerce.module.address_validation.required_fields'] = 'Erforderliche Felder';
$_lang['commerce.module.address_validation.required_fields.description'] = 'Komma-separierte Liste von Feldern, die validiert werden müssen. Jedes Feld wird auf not-empty validiert. Adressen werden auf Konsistenz geprüft. Verfügbare Felder: fullname, firstname, lastname, company, address1, address2, address3, zip, city, state, country, phone, mobile, email, notes.';
$_lang['commerce.module.address_validation.country'] = 'Länder-Überprüfung';
$_lang['commerce.module.address_validation.country.description'] = 'Beschränkt Bestellungen auf bestimmte Länder bzw. setzt Länder auf eine schwarze Liste. Validiert außerdem das Land und liefert eine Fehlermeldung, wenn es nicht existiert. Wenn der Kunde ein nicht erlaubtes Land eingibt (ist nicht auf der weißen, aber auf der schwarzen Liste), wird eine entsprechende Nachricht im Bestellvorgang angezeigt.';
$_lang['commerce.module.address_validation.country.allowed_countries'] = 'Zulässige Länder';
$_lang['commerce.module.address_validation.country.allowed_countries.description'] = 'Eine komma-separierte Liste von Länderschlüsseln, von denen Bestellungen erlaubt sind.';
$_lang['commerce.module.address_validation.country.disallowed_countries'] = 'Nicht zugelassene Länder';
$_lang['commerce.module.address_validation.country.disallowed_countries.description'] = 'Komma-separierte Liste von nicht erlaubten Länderschlüsseln. Diese "schwarze Liste" wird nur genutzt, wenn allowed_countries nicht gesetzt ist.';
$_lang['commerce.address_validation.form_has_errors'] = 'Bitte korrigieren Sie die Fehler für folgenden Adresstyp: [[+type]].';
$_lang['commerce.address_validation.field_required'] = 'Dieses Feld ist erforderlich.';
$_lang['commerce.address_validation.invalid_email'] = 'Dies ist keine gültige E-Mail-Adresse.';
$_lang['commerce.address_validation.invalid_country'] = 'Bitte wählen Sie ein gültiges Land.';
$_lang['commerce.address_validation.country_not_allowed'] = 'Leider akzeptieren wir derzeit keine Bestellungen aus [[+country]].';

// Module > Combine Products
$_lang['commerce.module.combineproducts'] = 'Produkte kombinieren';
$_lang['commerce.module.combineproducts.description'] = 'Konsoliderte Produkte im Warenkorb, die die selbe SKU/EAN, Produkt-ID und Preis haben.';

$_lang['commerce.module.itemdata'] = 'Artikel Daten';
$_lang['commerce.module.itemdata.description'] = 'Ermöglicht das Versenden zusätzlicher Datenfelder zusammen mit einer Add-to-Cart-Anfrage, die neben der Auftragsposition gespeichert wird.';
$_lang['commerce.module.itemdata.allowed_fields'] = 'Zulässigen Felder';
$_lang['commerce.module.itemdata.allowed_fields.description'] = 'Die Feldnamen, die der Warenkorb unterstützt. Felder mit diesem Namen müssen mit dem Add-to-Cart-Formular übermittelt werden. Einige der Felder, die Sie unterstützen können, sind: <code>link</code> (senden Sie die ID einer Ressource in der Anfrage), <code>comment</code>, <code>name</code>, <code>description</code>, <code>price</code> (für "Wählen Sie Ihren Preis"-Typ Sites; beachten Sie, dass das Modul die Wahl des Preises für <b>jedes</b> Produkt erlauben würde!). Sie können auch abitäre Feldnamen setzen, die dann in den Eigenschaften der Auftragsposition gespeichert werden.';

// Module > EU VAT
$_lang['commerce.module.euvat'] = 'EU-Umsatzsteuer';
$_lang['commerce.module.euvat.vat_rate_name'] = '[[+country]] [[+rate]] MwSt'; // Used for the name of the VAT rate for a country. Placeholders are [[+countryCode]], [[+country]] and [[+rate]] (which is "Standard", "Reduced" etc).
$_lang['commerce.module.euvat.description'] = 'Dieses Modul berechnet der Standard-Steuersatz für ein Produkt anhand des Landes, aus dem der Kunde stammt, gemäß den in 2015 eingeführten EU Vorschriften.';
$_lang['commerce.euvat.use_country'] = 'Land verwenden';
$_lang['commerce.euvat.use_country.description'] = 'Um landesspezifische Steuersätze zu verwenden, bitte hier die Länderschlüssel setzen. Wenn dieses Feld leer bleibt, wird der Satz des Kundenlandes verwendet.';
$_lang['commerce.euvat.applied_rate'] = 'Angewandte Steuersatz';
$_lang['commerce.euvat.applied_rate.standard'] = 'Standard';
$_lang['commerce.euvat.applied_rate.reduced'] = 'Reduziert';
$_lang['commerce.euvat.applied_rate.reduced1'] = 'Reduziert';
$_lang['commerce.euvat.applied_rate.reduced2'] = 'Reduziert';
$_lang['commerce.euvat.applied_rate.super_reduced'] = 'Stark reduziert';
$_lang['commerce.euvat.applied_rate.parking'] = 'Parken';
$_lang['commerce.euvat.applied_rate.description'] = 'Bitte eine komma-separierte Liste der zu verwendenen Steuersätze angeben. Der Steuersatz-Anbieter wird diese Liste durchsuchen, bis er einen geeigneten Steuersatz gefunden hat. Optionen: standard, reduced, reduced1, reduced2, parking, super_reduced. Z.B. als reduced1,reduced,standard definieren, um den reduzierten Steuersatz zu verwenden, falls verfügbar, ansonsten den Standardsatz.';
$_lang['commerce.euvat.reverse_charge'] = 'Steuerschuldumkehr (reverse-charge Verfahren)';
$_lang['commerce.euvat.use_reverse_charge'] = 'Steuerschuldumkehr verwenden?';
$_lang['commerce.euvat.use_reverse_charge.description'] = 'Steuerschuldumkehr (reverse-charge Verfahren) wird im internationalen b2b Handel genutzt. Die Umsatzsteuer wird auf 0% gesetzt, wenn sich Händler und Kunde in der EU, aber nicht im selben Land befinden und beide eine USt.-Identnummer besitzen. Die Verantwortung die USt. der jeweiligen Finanzbehörde in Rechnung zu stellen, geht an den Kunden über. Bei Verwendung dieses Verfahrens kann das EU VAT Validator Modul verwendet werden, um USt.-Identnummern zu validieren. <b>Anm.: Nicht in verbindung mit einem vordefinierten Land verwenden</b>';
$_lang['commerce.euvat.reverse_charge_exceptions'] = 'Steuerschuldumkehr (reverse-charge) Ausnahmen';
$_lang['commerce.euvat.reverse_charge_exceptions.description'] = 'Bitte eine komma-separierte Liste von Länderschlüsseln (innerhalb der EU) angeben, in denen die Steuerschuldumkehr (reverse-charge Verfahren) nicht angewandt werden soll. Normalerweise nur notwendig, wenn der Händler keine USt. belastet.';

// Module > EU VAT Validator
$_lang['commerce.module.euvatvalidator'] = 'EU-USt. Validierung';
$_lang['commerce.module.euvatvalidator.description'] = 'Validiert die Umsatzsteuer-Identifikationsnummer beim VIES Webservice der europäischen Kommission. Bitte ein Feld mit dem Namen <code>address[billing][properties][vat_registration]</code> zum Adress-Schritt beim Checkout hinzufügen und auf Fehler unter vat_registration prüfen.';
$_lang['commerce.vat_registration'] = 'VAT Registration Number';
$_lang['commerce.vat_registration_valid'] = 'Gültige Umsatzsteuer-Identifikationsnummer?';
$_lang['commerce.vat_registration_checked_on'] = 'USt. Identnummer geprüft am';
$_lang['commerce.vat_registration_name'] = 'USt. registrierter Name';
$_lang['commerce.vat_registration_invalid'] = 'Die Umsatzsteuer-Identifikationsnummer scheint ungültig zu sein. Bitte überprüfen Sie die Eingabe des vollständigen Codes einschließlich des Länder-Codes.';
$_lang['commerce.vat_registration_soap_unavailable'] = 'Unable to verify VAT registration due to VIES web service connection issue. Please try again in a few minutes.';
$_lang['commerce.vat_registration_ms_unavailable'] = 'Sorry, the VAT registration database for your country is currently unavailable so your VAT registration number cannot be verified. Please try again in a few minutes or continue without a VAT Number.';
$_lang['commerce.vat_registration_countrymismatch'] = 'Das Land und die USt. Identnummer scheinen nicht zuammen zu passen. Bitte den korrekten Länderschlüssel in der USt.-Identnummer verwenden und das korrekte Land auswählen.';
$_lang['commerce.vat_registration_ms_unexpected_error'] = 'Your VAT registration could not be verified due to an unexpected error.';
$_lang['commerce.vat_registration_uk_vat_test_mode'] = 'UK VAT Test Mode';
$_lang['commerce.vat_registration_uk_vat_description'] = 'In order to test without using a real UK VAT number, you may enable the sandbox and <a target="_blank" rel="noopener noreferrer" href="https://raw.githubusercontent.com/hmrc/vat-registered-companies-api/master/public/api/conf/1.0/test-data/vrn.csv">use specific registration numbers for testing.</a>';
$_lang['commerce.vat_registration_uk_vat_use_sandbox'] = 'Use Sandbox';
$_lang['commerce.vat_registration_uk_vat_unavailable'] = 'Unable to verify VAT registration due to a HMRC web service connection issue. Please try again in a few minutes.';

$_lang['commerce.manualtax.rate'] = 'Steuersatz';
$_lang['commerce.manualtax.rate.description'] = 'Der Steuer-Prozentsatz, der zu belasten ist. Bitte einen numerischen Wert mit max. 4 Dezimalstellen angeben.';
$_lang['commerce.manualtax.key'] = 'Steuerschlüssel';
$_lang['commerce.manualtax.key.description'] = 'Dieser Schlüssel wird in der Bestellungs-Ansicht und in Berichten verwendet und sollte eindeutig sein.';
$_lang['commerce.manualtax.name.description'] = 'Der Name des Steuersatzes, der dem Kunden dargestellt wird.';

// Module > Update Stock
$_lang['commerce.module.updatestock'] = 'Lagerbestand aktualisieren';
$_lang['commerce.module.updatestock.description'] = 'Das Update Stock Modul passt das Inventar automatisch an, wenn eine Bestellung bezahlt wurde. Bitte auch Enforce Stock aktivieren, um Kunden daran zu hindern, mehr zu bestellen als vorrätig ist.';
$_lang['commerce.module.enforcestock'] = 'Inventar forcieren';
$_lang['commerce.module.enforcestock.description'] = 'Stellt sicher, dass Kunden nicht mehr Produkte dem Warenkorb hinzufügen können als vorrätig sind. Update Stock ebenfalls aktivieren, um automatisch das Inventar nach erfolgreichem Verkauf anzupassen.';
$_lang['commerce.module.enforcestock.too_much'] = 'Leider haben wir nur [[+in_stock]] von [[+product]] vorrätig.';
$_lang['commerce.module.enforcestock.out_of_stock'] = 'Leider ist [[+product]] restlos ausverkauft.';

// Module > TaxJar
$_lang['commerce.module.taxjar'] = 'TaxJar für US Umsatzsteuer';
$_lang['commerce.module.taxjar.description'] = 'Koppelt Ihren Checkout mit TaxJar für eine präzise und automatische Steuerberechnung in den USA. Benötigt einen TaxJar API Key und einen Mitgliedsbeitrag, ab 19,00 $ pro Monat.';
$_lang['commerce.taxjar.state_sales_tax'] = '[[+state]] Mehrwertsteuer';
$_lang['commerce.taxjar.county_sales_tax'] = '[[+zip]] Landesumsatzsteuer';
$_lang['commerce.taxjar.city_sales_tax'] = '[[+city]] Mehrwertsteuer';
$_lang['commerce.taxjar.special_sales_tax'] = '[[+zip]] Bezirksumsatzsteuer';
//$_lang['commerce.taxjar.combined_sales_tax'] = 'Sales Tax';
$_lang['commerce.taxjar.api_key'] = 'TaxJar API-Schlüssel';
$_lang['commerce.taxjar.api_key.description'] = 'Der API Token für die TaxJar SmartCalcs API, zu finden im TaxJar Dashboard unter Account > SmartCalcs API.';
$_lang['commerce.taxjar.nexus_description'] = 'Nachstehend können Sie das sogenannte "Nexus" für Ihr Geschäft konfigurieren. Dies ist ein Ort, von dem aus Sie Ihre Produkte verkaufen oder versenden. Für die korrekte Umsatzsteuer-Berechnung erforderlich. Sollten Sie mehrere "Nexus" haben, können Sie diese im TaxJar SmartCalcs Dashboard konfigurieren.';
$_lang['commerce.taxjar.nexus_state'] = 'Nexus Status';
$_lang['commerce.taxjar.nexus_zip'] = 'Nexus PLZ';
$_lang['commerce.taxjar.product_category'] = 'Produktkategorie';
$_lang['commerce.taxjar.product_category.description'] = 'Eine dieser Kategorien wählen, wenn das Produkt in einem ausgenommenen Produktkategorie ist. Für alle anderen bitte frei lassen.';
$_lang['commerce.taxjar.product_category.non_exempt'] = 'Andere (nicht befreit)';

// Module > User Profile Address
$_lang['commerce.module.userprofileaddress'] = 'Benutzerprofil Adresse';
$_lang['commerce.module.userprofileaddress.description'] = 'Wenn ein eingeloggter Benutzer den Checkout durchläuft, wird die Adresse, die in seinem MODX Benutzerprofil gespeichert ist, verwendet, um die Adressen automatisch einzusetzen.';
$_lang['commerce.module.userprofileaddress.prefill_address_types'] = 'Adresstypen im Voraus ausfüllen';
$_lang['commerce.module.userprofileaddress.prefill_address_types.description'] = 'Komma-separierte Liste der Adress-Typen, die automatisch mit den Informationen aus dem Benutzerprofil gefüllt werden sollen. Standardmäßig funktionieren Rechnung und Versand.';
$_lang['commerce.module.userprofileaddress.update_profile_address'] = 'Adresse bearbeiten';
$_lang['commerce.module.userprofileaddress.update_profile_address.description'] = 'Wenn diese Option aktiviert ist und ein ausgefülltes Feld namens <code>Adresse[shipping][properties][update_profile]</code> oder <code>Adresse[billing][properties][update_profile]</code> mit der Adresse übermittelt wird, wird diese aktualisierte Versand- oder Rechnungsadresse im Benutzerprofil gespeichert, sofern sie die Validierung positiv durchläuft. Beachten Sie bitte, dass Sie nur die Rechnungs- ODER Versandadresse auf diesem Weg speichern können.';

$_lang['commerce.module.userprofileaddress.remember_address'] = 'Profil-Adresse speichern';
$_lang['commerce.module.minorderamount'] = 'Mindest-Bestellwert';
$_lang['commerce.module.minorderamount.description'] = 'Hindert den Kunden am Bezahlvorgang, bevor er einen bestimmten Mindestbestellwert erreicht hat. In diesem Fall geht\'s zurück zum Warenkorb.';
$_lang['commerce.module.minorderamount.min_not_reached'] = 'Sie haben leider noch nicht den Mindestbestellwert von [[+min]] erreicht. Bitte fügen Sie weitere Produkte hinzu.';
$_lang['commerce.module.minorderamount.minimum_amount'] = 'Mindest-Bestellwert';
$_lang['commerce.module.minorderamount.minimum_amount.description'] = 'Mindestbestellwert. Beinhaltet die Gesamtbestelltung, ggf. Steuern, Nachlässe (z.B. durch Gutscheine) und alles weitere, was zu Preisänderungen führen kann.';

$_lang['commerce.module.acceptterms'] = 'Allgemeine Geschäftsbedingungen (AGB) akzeptieren';
$_lang['commerce.module.acceptterms.description'] = 'Wenn aktiviert, muss Ihr Kunde die AGB\'s akzeptieren im Bezahlprozess, bevor eine Transaktion durchgeführt werden kann. Das muss eine Check-box sein mit dem Feldnamen "accept_terms".';
$_lang['commerce.module.acceptterms.resource'] = 'Allgemeine Geschäftsbedingungen (AGB) Ressource';
$_lang['commerce.module.acceptterms.resource.description'] = 'Die ID der Ressource, die die allgemeinen Geschäftsbedingungen (AGB) enthält.';
$_lang['commerce.module.acceptterms.text'] = 'Ich habe die <a href="[[+url]]" target="_blank">allgemeinen Geschäftsbedingungen</a> gelesen und akzeptiert.';
$_lang['commerce.module.acceptterms.error'] = 'Bitte stimmen Sie den allgemeinen Geschäftsbedingungen zu, um Ihre Bestellung abzuschliessen.';

$_lang['commerce.module.basiccustomfields'] = 'Custom Fields (Basic)';
$_lang['commerce.module.basiccustomfields.description'] = 'Lets you define a set of custom order fields that should be accepted from the checkout. This does not add fields into the checkout; you will need to add those to your checkout templates.';
$_lang['commerce.module.basiccustomfields.type'] = 'Field Type';
$_lang['commerce.module.basiccustomfields.step'] = 'Checkout Step';
$_lang['commerce.module.basiccustomfields.required'] = 'Required on step?';
$_lang['commerce.module.basiccustomfields.fields'] = 'Felder';
$_lang['commerce.module.basiccustomfields.fields.desc'] = 'List of custom order fields to accept from the checkout. You can mark a field as required when setting the specific step it should be on. For more complex use cases, or when strict validation of the provided type is necessary, consider developing a standalone module.';
$_lang['commerce.module.basiccustomfields.fields.bottom_desc'] = 'To remove a custom field, empty its name and save the module. To add more custom fields, save the module which will add 5 new empty rows.';
$_lang['commerce.module.basiccustomfields.field_required'] = 'Bitte füllen Sie das Feld [[+name]] aus.'; // customer facing error when a required field isn't provided
$_lang['commerce.module.basiccustomfields.step_any'] = 'Beliebig (optional)';
$_lang['commerce.module.basiccustomfields.type_text'] = 'Text';
$_lang['commerce.module.basiccustomfields.type_integer'] = 'Zahl (integer)';
$_lang['commerce.module.basiccustomfields.type_float'] = 'Zahl (float)';
$_lang['commerce.module.basiccustomfields.type_date'] = 'Datum';
$_lang['commerce.module.basiccustomfields.type_time'] = 'Zeit';

// Price types
$_lang['commerce.module.sale_price_type'] = 'Preis-Art: Ausverkauf';
$_lang['commerce.module.sale_price_type.description'] = 'Fügt dem Produktpreis einen zeitbasierten Ausverkaufspreis hinzu.';
$_lang['commerce.module.quantity_price_type'] = 'Preis-Art: Quantität';
$_lang['commerce.module.quantity_price_type.description'] = 'Adds a price type to the product pricing that allows you to set quantity brackets and a price for each. Useful to offer discounts when buying in bulk.';
$_lang['commerce.module.percentage_sale_price_type'] = 'Preis-Art: Prozentualer Verkauf';
$_lang['commerce.module.percentage_sale_price_type.description'] = 'Adds a time-based sale price type, where you enter the percentage discount instead of the final price, to the product pricing. ';
$_lang['commerce.module.user_price_type'] = 'Preis-Art: Benutzer';
$_lang['commerce.module.user_price_type.description'] = 'Adds the ability to specify a separate product price for specific users.';
$_lang['commerce.module.usergroup_price_type'] = 'Preis-Art: Benutzergruppe';
$_lang['commerce.module.usergroup_price_type.description'] = 'Adds the ability to specify separate product prices for specific users.';
