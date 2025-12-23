<?php

// Modules
$_lang['commerce.module'] = 'Module';
$_lang['commerce.find_modules'] = 'Vind beschikbare modules';
$_lang['commerce.edit_module'] = 'Bewerk module';
$_lang['commerce.author'] = 'Ontwikkelaar';

// Module > Coupons
$_lang['commerce.module.coupons'] = 'Kortingscodes';
$_lang['commerce.module.coupons.description'] = 'Voegt een Coupons-sectie toe aan het dashboard, en maakt het mogelijk om coupons te gebruiken in de winkelwagen.';
$_lang['commerce.coupon'] = 'Kortingscode';
$_lang['commerce.coupon_code'] = 'Couponcode';
$_lang['commerce.coupon_placeholder'] = 'COUPON-123-ABC';
$_lang['commerce.coupons'] = 'Kortingscodes';
$_lang['commerce.coupon_applied'] = 'Coupon <b>[[+code]]</b> toegepast voor [[+discount]] korting.';
$_lang['commerce.coupon_name'] = 'Code: [[+code]]';
$_lang['commerce.code'] = 'Code';
$_lang['commerce.code.desc'] = 'De code die de klant invoert om de korting te verkrijgen.';
$_lang['commerce.active_coupons'] = 'Actieve kortingscodes';
$_lang['commerce.expired_coupons'] = 'Verlopen kortingscodes';
$_lang['commerce.coupon_usage'] = 'Gebruik van kortingscode';
$_lang['commerce.usage'] = 'Toegestaan gebruik';
$_lang['commerce.add_coupon'] = 'Kortingscode toevoegen';
$_lang['commerce.update_coupon'] = 'Bewerk kortingscode';
$_lang['commerce.enable_coupon'] = 'Schakel kortingscode in';
$_lang['commerce.disable_coupon'] = 'Schakel kortingscode uit';
$_lang['commerce.delete_coupon'] = 'Verwijder kortingscode';
$_lang['commerce.delete_coupon_named'] = 'Verwijder kortingscode "[[+code]]"';
$_lang['commerce.discount_percentage'] = 'Kortingspercentage';
$_lang['commerce.discount_percentage.desc'] = 'Percentage met maximaal 4 decimalen (bijvoorbeeld 2.5 voor een korting van 2,5%)';
$_lang['commerce.available_from'] = 'Beschikbaar vanaf';
$_lang['commerce.available_until'] = 'Beschikbaar tot';
$_lang['commerce.max_uses'] = 'Maximale gebruik';
$_lang['commerce.last_used'] = 'Laatst gebruikt';
$_lang['commerce.times_used'] = 'Aantal keer gebruikt';
$_lang['commerce.enabled'] = 'Ingeschakeld';
$_lang['commerce.time_between'] = 'Beschikbaar tussen';
$_lang['commerce.used_on'] = 'Gebruikt op';
$_lang['commerce.do_you_have_a_coupon'] = 'Heb je een kortingscode?';
$_lang['commerce.coupon_error.total_too_low'] = 'De kortingscode die u probeerde te gebruiken kan enkel worden gebruikt bij een aankooptotaal van [[+minimum_order_total_formatted]].';
$_lang['commerce.coupon_error.total_too_high'] = 'De kortingscode die u probeerde te gebruiken is enkel beschikbaar voor aankopen van tenminste [[+maximum_order_total_formatted]].';
$_lang['commerce.coupon_error.not_yet_active'] = 'De kortingscode die u probeerde te gebruiken is nog niet actief, probeer het opnieuw op [[+available_from_formatted]].';
$_lang['commerce.coupon_error.expired'] = 'De kortingscode die u probeerde te gebruiken is op [[+available_until_formatted]] vervallen.';
$_lang['commerce.coupon_error.already_used'] = 'De kortingscode die u probeerde te gebruiken is reeds gebruikt.';
$_lang['commerce.coupon_error.disabled'] = 'De kortingscode die u probeerde te gebruiken is niet langer actief.';
$_lang['commerce.coupon_error.notfound'] = 'De kortingscode die u probeerde te gebruiken bestaat niet, wees zeker dat u het correct hebt ingetypt.';
$_lang['commerce.coupon_error.already_applied'] = 'Er is al een coupon toegepast op uw bestelling. Verwijder de andere coupon eerst.';
$_lang['commerce.coupon_error.product_specific'] = 'Sorry, deze coupon code is alleen beschikbaar voor specifieke producten.';
$_lang['commerce.coupon_error.not_enough_items'] = 'Voeg minstens [[+minimum_order_items]] producten toe aan de winkelwagen om deze couponcode te gebruiken.';
$_lang['commerce.coupon_error.too_many_items'] = 'Sorry, deze couponcode is alleen geldig voor maximaal [[+maximum_order_items]] producten.';
$_lang['commerce.validate_coupon'] = 'Coupon verifiëren';
$_lang['commerce.coupon_added'] = 'Kortingscode [[+code]] is met succes aan uw bestelling toegevoegd!';
$_lang['commerce.remove_coupon'] = 'Verwijder coupon';
$_lang['commerce.coupon_removed'] = 'Coupon [[+code]] is verwijderd uit uw bestelling.';

// Module > User Discounts
$_lang['commerce.module.user_discount'] = 'Gebruiker & gebruikersgroep kortingen';
$_lang['commerce.module.user_discount.description'] = 'Schakelt kortingen voor gebruikers en gebruikersgroepen in, welke in het menu onder Kortingen te vinden zijn.';
$_lang['commerce.discount_note'] = 'Opmerking voor administrators'; // like a "note to self" about why the discount is given, for admin use
$_lang['commerce.update_discount'] = 'Bewerk korting';
$_lang['commerce.delete_discount'] = 'Verwijder korting';

$_lang['commerce.user_discount'] = 'Gebruiker korting';
$_lang['commerce.user_discounts'] = 'Gebruiker kortingen';
$_lang['commerce.applied_user_discount'] = '[[+discount_percentage_formatted]] gebruiker korting';
$_lang['commerce.discount_target.comUserDiscount'] = 'Gebruiker';
$_lang['commerce.add_discount.comUserDiscount'] = 'Gebruiker korting toevoegen';

$_lang['commerce.usergroup_discount'] = 'Gebruikersgroep korting';
$_lang['commerce.usergroup_discounts'] = 'Gebruikersgroep kortingen';
$_lang['commerce.applied_usergroup_discount'] = '[[+discount_percentage_formatted]] gebuikersgroep korting';
$_lang['commerce.discount_target.comUserGroupDiscount'] = 'Gebruikersgroep';
$_lang['commerce.add_discount.comUserGroupDiscount'] = 'Gebruikersgroep korting toevoegen';

// Module > Free Products
$_lang['commerce.module.free_products'] = 'Gratis Producten';
$_lang['commerce.module.free_products.description'] = 'Maakt het mogelijk automatisch gratis producten aan de bestelling toe te voegen, mits aan bepaalde voorwaarden is voldaan.';
$_lang['commerce.free_products'] = 'Gratis producten';
$_lang['commerce.discount_target.comFreeProductDiscount'] = 'Gratis product';
$_lang['commerce.add_discount.comFreeProductDiscount'] = 'Gratis product toevoegen';
$_lang['commerce.module.free_products.order_excluded_products'] = 'Uitgesloten producten';
$_lang['commerce.module.free_products.order_excluded_products.description'] = 'Geen van de geselecteerde producten mogen in de winkelwagen voorkomen om in aanmerking te komen voor het gratis product.';
$_lang['commerce.module.free_products.order_one_of_products'] = 'Minstens een van de producten';
$_lang['commerce.module.free_products.order_one_of_products.description'] = 'Ten minste één van de geselecteerde producten moet worden in de winkelwagen voorkomen om in aanmerking te komen voor de gratis producten.';
$_lang['commerce.module.free_products.order_required_products'] = 'Vereiste producten';
$_lang['commerce.module.free_products.order_required_products.description'] = 'Alleen als alle geselecteerd producten in de winkelwagen voorkomen, zullen gratis producten worden toegevoegd.';

// Module > Hide Products Tab
$_lang['commerce.module.hideproducts'] = 'Producten tabblad verbergen';
$_lang['commerce.module.hideproducts.description'] = 'Hiermee wordt het Producten tabblad verborgen van het dashboard. Dit is handig als de catalogus extern wordt beheerd, en de producten in Commerce verder niet worden gebruikt door de merchant.';

// Module > Customers
$_lang['commerce.module.customers'] = 'Klanten';
$_lang['commerce.module.customers.description'] = 'Voegt een nieuw kopje Klanten toe aan het dashboard. Hier kunnen geregistreerde gebruikers en hun order geschiedenis bekeken worden, en ook zijn adressen gebruikt door ongeregistreerde gebruikers inzichtelijk.';
$_lang['commerce.module.customers.registered'] = 'Geregistreerd';
$_lang['commerce.module.customers.guests'] = 'Gasten';
$_lang['commerce.module.customers.username'] = 'Gebruikersnaam';
$_lang['commerce.module.customers.order_count'] = 'Aantal bestellingen';
$_lang['commerce.module.customers.order_total'] = 'Ordertotaal';
$_lang['commerce.module.customers.edit_user'] = 'Bewerk gebruiker';

// Module > Autofill GeoIP
$_lang['commerce.module.autofillgeoip'] = 'Adres automatisch invullen met GeoIP';
$_lang['commerce.module.autofillgeoip.description'] = 'Zoekt automatisch het land en optioneel de staat/provincie op waar de gebruiker zich bevindt tijdens de checkout. Deze informatie wordt vervolgens vooraf ingevuld bij het adres, en is in de hele checkout beschikbaar met {{ geolocated.country }} en {{ geolocated.region }}.';
$_lang['commerce.module.autofillgeoip.prefill_state'] = 'Provincie/Staat invullen';
$_lang['commerce.module.autofillgeoip.prefill_state.description'] = 'Als deze optie aanstaat zal niet alleen het land, maar ook de staat/provincie worden ingevuld bij het adres in de checkout. Dit is voornamelijk handig bij grote landen, aangezien deze informatie een stuk minder nauwkeurig is.';
$_lang['commerce.module.autofillgeoip.token'] = 'Toegangstoken';
$_lang['commerce.module.autofillgeoip.token.description'] = 'Bij betaalde abonnementen voor ipinfo.io kunt u hier het access token invullen dat ipinfo heeft verleend. Een betaald abonnement is alleen nodig voor meer dan 1000 aanvragen per dag. ';

// Module > Default Address
$_lang['commerce.module.defaultaddress'] = 'Standaardadres';
$_lang['commerce.module.defaultaddress.description'] = 'Hiermee stelt u een standaard land en staat (provincie) in voor gedurende de checkout. Dit maakt het mogelijk om belastingregels al direct na het toevoegen van een product in de cart te kunnen verwerken.';
$_lang['commerce.module.defaultaddress.default_country'] = 'Standaard land';
$_lang['commerce.module.defaultaddress.default_country.description'] = 'Kies het land welke standaard gebruikt moet worden.';
$_lang['commerce.module.defaultaddress.default_state'] = 'Standaard staat/provincie';
$_lang['commerce.module.defaultaddress.default_state.description'] = 'Geef de standaard staat of provincie op voor gebruik in de checkout.';

// Module > Basic Address Validation
$_lang['commerce.module.address_validation.basic'] = 'Basis Adres Validatie';
$_lang['commerce.module.address_validation.basic.description'] = 'Valideert het adres dat de klant tijdens de checkout opgeeft om er voor te zorgen dat alle benodigde velden zijn ingevuld. Voor sommige velden als e-mail en land wordt er ook gekeken of de waarde geldig is.';
$_lang['commerce.module.address_validation.required_fields'] = 'Verplichte velden';
$_lang['commerce.module.address_validation.required_fields.description'] = 'Geef een door komma\'s gescheiden lijst van veldnamen op dat gevalideerd moeten worden. Voor elk veld word gekeken of het niet leeg is, en voor specifieke velden (email en country) worden ook extra checks uitgevoerd. De beschikbare velden zijn: fullname, firstname, lastname, company, address1, address2, address3, zip, city, state, country, phone, mobile, email, notes.';
$_lang['commerce.module.address_validation.country'] = 'Land Validatie';
$_lang['commerce.module.address_validation.country.description'] = 'Maakt het mogelijk om bestellingen te beperken to specifieke landen, of om enkele landen op een blacklist te plaatsen. Deze module checkt ook of het land is ingevuld en dat het een geldig land betreft. Op het moment dat een klant uit een niet toegestaan land een bestelling probeert te plaatsen (het land staat niet in de whitelist, of wel op de blacklist) dan wordt er in de checkout een foutmelding getoond.';
$_lang['commerce.module.address_validation.country.allowed_countries'] = 'Toegestane landen';
$_lang['commerce.module.address_validation.country.allowed_countries.description'] = 'Een door komma\'s gescheiden lijst van landcodes waarvan bestellingen geaccepteerd worden.';
$_lang['commerce.module.address_validation.country.disallowed_countries'] = 'Niet-toegestane landen';
$_lang['commerce.module.address_validation.country.disallowed_countries.description'] = 'Gebruik alleen als Toegestane landen niet wordt gebruikt. Geef een door komma\'s gescheiden lijst op van landen waaruit geen bestelling mag worden geplaatst.';
$_lang['commerce.address_validation.form_has_errors'] = 'Corrigeer alstublieft de fouten in uw [[+type]].';
$_lang['commerce.address_validation.field_required'] = 'Dit veld is verplicht.';
$_lang['commerce.address_validation.invalid_email'] = 'Dat ziet er niet uit als een geldig e-mailadres.';
$_lang['commerce.address_validation.invalid_country'] = 'Selecteer een geldig land.';
$_lang['commerce.address_validation.country_not_allowed'] = 'Sorry, op het moment kunnen we geen bestellingen uit [[+country]] aannemen.';

// Module > Combine Products
$_lang['commerce.module.combineproducts'] = 'Combineer Producten';
$_lang['commerce.module.combineproducts.description'] = 'De module kijkt naar de verschillende producten in het winkelwagentje, en combineert verschillende artikelen tot een enkele orderregel als zij hetzelfde product ID, SKU en prijs hebben.';

$_lang['commerce.module.itemdata'] = 'Data voor bestelde artikelen';
$_lang['commerce.module.itemdata.description'] = 'Maakt het mogelijk om extra gegevens, die meegestuurd worden bij het toevoegen van een product aan de winkelwagen, op te slaan met het bestelde artikel.';
$_lang['commerce.module.itemdata.allowed_fields'] = 'Toegestane velden';
$_lang['commerce.module.itemdata.allowed_fields.description'] = 'De namen van de velden die de winkelwagen zal ondersteunen. Gegevens moeten met deze namen worden meegestuurd bij het toevoegen van een product aan de winkelwagen. Sommige van de velden die je bijvoorbeeld kunt ondersteunen zijn <code>link</code> (stuur het ID van een document mee), <code>comment</code>, <code>name</code>, <code>description</code>, <code>price</code> (voor producten waar de klant zelf de prijs bepaald zoals donaties; let erop dat de module het dan mogelijk maakt om de prijs voor <b>alle</b> producten aan te passen!). Het is ook mogelijk om willekeurige veldnamen te gebruiken, die worden dan in de eigenschappen (properties) van het bestelde artikel opgeslagen.';

// Module > EU VAT
$_lang['commerce.module.euvat'] = 'EU BTW';
$_lang['commerce.module.euvat.vat_rate_name'] = '[[+country]] [[+rate]] BTW'; // Used for the name of the VAT rate for a country. Placeholders are [[+countryCode]], [[+country]] and [[+rate]] (which is "Standard", "Reduced" etc).
$_lang['commerce.module.euvat.description'] = 'Deze module berekent de BTW voor een product op basis van het land van de klant, volgens de EU BTW regels geïntroduceerd in 2015.';
$_lang['commerce.euvat.use_country'] = 'Gebruik land';
$_lang['commerce.euvat.use_country.description'] = 'Geef de landcode op van het land waarvoor het BTW tarief gebruikt moet worden. Als je dit veld leeg laat wordt het BTW tarief gebruikt voor het land waar de klant vandaan komt.';
$_lang['commerce.euvat.applied_rate'] = 'Toegepast BTW-tarief';
$_lang['commerce.euvat.applied_rate.standard'] = 'Standaard';
$_lang['commerce.euvat.applied_rate.reduced'] = 'Gereduceerd';
$_lang['commerce.euvat.applied_rate.reduced1'] = 'Gereduceerd';
$_lang['commerce.euvat.applied_rate.reduced2'] = 'Gereduceerd';
$_lang['commerce.euvat.applied_rate.super_reduced'] = 'Extra gereduceerd';
$_lang['commerce.euvat.applied_rate.parking'] = 'Parkeer';
$_lang['commerce.euvat.applied_rate.description'] = 'Geef een door komma\'s gescheiden lijst op met de tarieven die gebruikt moeten worden. De tarief provider zal deze lijst doorlopen totdat er een beschikbaar tarief wordt gevonden. De mogelijke tarieven zijn: standard, reduced, reduced1, reduced2, parking, super_reduced. Stel dit bijvoorbeeld in op reduced1,reduced,standard om een gereduceerd tarief te gebruiken indien beschikbaar, en anders het standaard tarief.';
$_lang['commerce.euvat.reverse_charge'] = 'BTW Verlegd ("Reverse Charge")';
$_lang['commerce.euvat.use_reverse_charge'] = 'Gebruik het BTW Verlegd mechanisme?';
$_lang['commerce.euvat.use_reverse_charge.description'] = 'Het BTW verlegd mechanisme (in het Engels de Reverse Charge genoemd) is van toepassing op internationale business-to-business verkoop. Met Reverse Charge wordt er een BTW tarief van 0% gerekend, en is de klant verantwoordelijk voor het afdragen van de BTW in haar land van herkomst. De regel is mogelijk wanneer zowel de merchant als de klant een geldig BTW nummer hebben, en beide zijn in de Europese Unie maar niet in hetzelfde land. Bij het gebruik van het BTW verlegd mechanisme wordt de EU BTW Validator module gebruikt worden voor het accepteren en valideren van internationale BTW registratienummers ter verificatie. <b>Let op: gebruikt het BTW verlegd mechanisme niet in combinatie met een vast adres.</b>';
$_lang['commerce.euvat.reverse_charge_exceptions'] = 'BTW Verlegd Uitzonderingen';
$_lang['commerce.euvat.reverse_charge_exceptions.description'] = 'Bij gebruik van het BTW verlegd mechanisme stel je deze waarde in een door komma\'s gescheiden lijst van landcodes (binnen de EU) waar de verleggingsregeling niet mag worden toegepast. Dit zijn meestal landen waar de verkoper een kantoor heeft.';

// Module > EU VAT Validator
$_lang['commerce.module.euvatvalidator'] = 'EU BTW Validator';
$_lang['commerce.module.euvatvalidator.description'] = 'Verifieert dat een BTW registratie nummer geldig is op basis van de officiële VIES webdienst van de Europese Commissie. Zorg ervoor dat er een veld met de naam <code>address[billing][properties][vat_registration]</code> in de checkout voorkomt.';
$_lang['commerce.vat_registration'] = 'BTW nummer';
$_lang['commerce.vat_registration_valid'] = 'BTW nummer geldig?';
$_lang['commerce.vat_registration_checked_on'] = 'BTW nummer gecontroleerd op';
$_lang['commerce.vat_registration_name'] = 'BTW geregistreerde naam';
$_lang['commerce.vat_registration_invalid'] = 'Het BTW nummer lijkt niet geldig te zijn. Controleer of het juist is ingevoerd, en dat de volledige code, inclusief landcode, is ingevuld.';
$_lang['commerce.vat_registration_soap_unavailable'] = 'Kon het BTW nummer niet verifiëren door een verbindingsprobleem met de web service van de Europese Commissie. Probeer het over een paar minute nog een keer.';
$_lang['commerce.vat_registration_ms_unavailable'] = 'Sorry, de database met BTW nummers is op dit moment niet beschikbaar, waardoor het BTW nummer niet gecontroleerd kon worden. Probeer het over een paar minuten nog een keer, of ga verder zonder BTW nummer.';
$_lang['commerce.vat_registration_countrymismatch'] = 'Het opgegeven land en BTW nummer lijken niet bij elkaar te horen. Selecteer het juiste land en zorg ervoor dat het BTW nummer klopt.';
$_lang['commerce.vat_registration_ms_unexpected_error'] = 'Het BTW nummer kon door een onverwachte fout niet worden gecontroleerd.';
$_lang['commerce.vat_registration_uk_vat_test_mode'] = 'UK VAT Test Mode';
$_lang['commerce.vat_registration_uk_vat_description'] = 'In order to test without using a real UK VAT number, you may enable the sandbox and <a target="_blank" rel="noopener noreferrer" href="https://raw.githubusercontent.com/hmrc/vat-registered-companies-api/master/public/api/conf/1.0/test-data/vrn.csv">use specific registration numbers for testing.</a>';
$_lang['commerce.vat_registration_uk_vat_use_sandbox'] = 'Use Sandbox';
$_lang['commerce.vat_registration_uk_vat_unavailable'] = 'Unable to verify VAT registration due to a HMRC web service connection issue. Please try again in a few minutes.';

$_lang['commerce.manualtax.rate'] = 'BTW Tarief';
$_lang['commerce.manualtax.rate.description'] = 'Het percentage BTW om te berekenen. Geef een numerieke waarde op met hooguit 4 decimalen.';
$_lang['commerce.manualtax.key'] = 'BTW code';
$_lang['commerce.manualtax.key.description'] = 'De code wordt gebruikt in het dashboard bij de order weergave en in rapportages. Deze moet per BTW tarief uniek zijn.';
$_lang['commerce.manualtax.name.description'] = 'De naam van het BTW tarief zoals het aan de klant wordt getoond.';

// Module > Update Stock
$_lang['commerce.module.updatestock'] = 'Voorraad Bijwerken';
$_lang['commerce.module.updatestock.description'] = 'De module "Voorraad bijwerken" zorgt ervoor dat de voorraad van een product automatisch wordt bijgewerkt na een verkoop. Gebruik ook de module "Voorraad handhaven" om te voorkomen dat producten vaker in de winkelwagen worden geplaatst dan dat ze beschikbaar zijn.';
$_lang['commerce.module.enforcestock'] = 'Voorraad handhaven';
$_lang['commerce.module.enforcestock.description'] = 'Zorgt ervoor dat een klant een product niet vaker aan haar winkelwagen toe kan voegen, dan dat er totaal op voorraad zijn. Zet ook de module Voorraad Bijwerken aan om automatisch de voorraad te reduceren op het moment dat een product is verkocht.';
$_lang['commerce.module.enforcestock.too_much'] = 'Sorry, er zijn nog maar [[+in_stock]] artikelen in voorraad voor [[+product]].';
$_lang['commerce.module.enforcestock.out_of_stock'] = 'Sorry, [[+product]] is volledig uitverkocht.';

// Module > TaxJar
$_lang['commerce.module.taxjar'] = 'TaxJar voor Amerikaanse Sales Tax';
$_lang['commerce.module.taxjar.description'] = 'Integreert de checkout met TaxJar voor nauwkeurige en automatische verkoopbelasting berekening in de Verenigde Staten. Een TaxJar API Key en abonnement vanaf $19/mnd is vereist.';
$_lang['commerce.taxjar.state_sales_tax'] = '[[+state]] Verkoopbelasting';
$_lang['commerce.taxjar.county_sales_tax'] = '[[+zip]] Gemeentelijke verkoopbelasting';
$_lang['commerce.taxjar.city_sales_tax'] = '[[+city]] Stedelijke verkoopbelasting';
$_lang['commerce.taxjar.special_sales_tax'] = '[[+zip]] District verkoopbelasting';
//$_lang['commerce.taxjar.combined_sales_tax'] = 'Sales Tax';
$_lang['commerce.taxjar.api_key'] = 'TaxJar API Token';
$_lang['commerce.taxjar.api_key.description'] = 'De API Token voor de TaxJar SmartCalcs API. Dit kan worden gevonden in het TaxJar dashboard, onder Account > SmartCalcs API.';
$_lang['commerce.taxjar.nexus_description'] = 'Hier is het mogelijk de zogenaamde Nexus te configureren voor uw bedrijf. Dit is de locatie vanwaar producten worden verzonden of verkocht, en is noodzakelijk voor de juiste verkoopbelasting berekening. Bij meerdere nexuses is het mogelijk om dit in het TaxJar SmartCalcs dashboard in te stellen.';
$_lang['commerce.taxjar.nexus_state'] = 'Nexus Staat';
$_lang['commerce.taxjar.nexus_zip'] = 'Nexus Postcode';
$_lang['commerce.taxjar.product_category'] = 'Productcategorie';
$_lang['commerce.taxjar.product_category.description'] = 'Kies een van de categorieën mocht het product uitgezonderd zijn van verkoopbelasting. For producten zonder een vrijstelling kan je dit leeglaten.';
$_lang['commerce.taxjar.product_category.non_exempt'] = 'Andere (niet vrijgesteld)';

// Module > User Profile Address
$_lang['commerce.module.userprofileaddress'] = 'Gebruikersprofiel Adres';
$_lang['commerce.module.userprofileaddress.description'] = 'Op het moment dat een ingelogde gebruiker de cart of checkout opent, zal het adres van hun MODX gebruikersprofiel gebruikt worden om het adres alvast in te vullen.';
$_lang['commerce.module.userprofileaddress.prefill_address_types'] = 'Adrestypen invullen';
$_lang['commerce.module.userprofileaddress.prefill_address_types.description'] = 'Door komma\'s gescheiden lijst met de adrestypen die met informatie uit het profiel moet worden ingevuld. Dit kan standaard billing (factuuradres) of shipping (verzendadres) zijn.';
$_lang['commerce.module.userprofileaddress.update_profile_address'] = 'Profiel adres bijwerken';
$_lang['commerce.module.userprofileaddress.update_profile_address.description'] = 'Als deze optie is ingeschakeld en een formulierveld met de naam <code>address[shipping][properties][update_profile]</code> of <code>address[billing][properties][update_profile]</code> wordt meegegeven bij het opslaan van het adres, dan zal het gebruikersprofiel bijgewerkt worden met het gevalideerde adres. Let wel, je kunt op deze manier alleen het factuur of verzendadres opslaan.';

$_lang['commerce.module.userprofileaddress.remember_address'] = 'Bewaar dit adres in mijn profiel';
$_lang['commerce.module.minorderamount'] = 'Minimum bestelbedrag';
$_lang['commerce.module.minorderamount.description'] = 'Zorgt ervoor dat klanten pas kunnen betalen op het moment dat hun order een bepaald minimumbedrag heeft bereikt. Als het order totaal niet wordt gehaald, wordt de klant teruggestuurd naar de winkelwagen.';
$_lang['commerce.module.minorderamount.min_not_reached'] = 'Sorry, u heeft nog niet het minimale bestelbedrag van [[+min]] bereikt. Voeg meer producten toe aan uw bestelling om verder te gaan.';
$_lang['commerce.module.minorderamount.minimum_amount'] = 'Minimum bestelbedrag';
$_lang['commerce.module.minorderamount.minimum_amount.description'] = 'Het minimum order bedrag om de checkout mogelijk te maken. Dit is het order totaal van de winkelwagen, waaronder mogelijke belastingen, kortingen (zoals couponcodes) en andere prijscorrecties.';

$_lang['commerce.module.acceptterms'] = 'Algemene voorwaarden accepteren';
$_lang['commerce.module.acceptterms.description'] = 'Als deze module is ingeschakeld zal de klant eerst de algemene voorwaarden moeten accepteren op de betaalstap voor een betaling kan worden geïnitieerd. Hiervoor moet een een checkbox input veld met naam "accept_terms" worden aangevinkt.';
$_lang['commerce.module.acceptterms.resource'] = 'Algemene voorwaarden resource';
$_lang['commerce.module.acceptterms.resource.description'] = 'Het ID van de pagina die de algemene voorwaarden bevat.';
$_lang['commerce.module.acceptterms.text'] = 'Ik heb de <a href="[[+url]]" target="_blank">algemene voorwaarden</a> gelezen en ga ermee akkoord.';
$_lang['commerce.module.acceptterms.error'] = 'Om uw bestelling te voltooien dient u akkoord te gaan met onze algemene voorwaarden.';

$_lang['commerce.module.basiccustomfields'] = 'Custom Fields (Basic)';
$_lang['commerce.module.basiccustomfields.description'] = 'Lets you define a set of custom order fields that should be accepted from the checkout. This does not add fields into the checkout; you will need to add those to your checkout templates.';
$_lang['commerce.module.basiccustomfields.type'] = 'Field Type';
$_lang['commerce.module.basiccustomfields.step'] = 'Checkout Step';
$_lang['commerce.module.basiccustomfields.required'] = 'Required on step?';
$_lang['commerce.module.basiccustomfields.fields'] = 'Fields';
$_lang['commerce.module.basiccustomfields.fields.desc'] = 'List of custom order fields to accept from the checkout. You can mark a field as required when setting the specific step it should be on. For more complex use cases, or when strict validation of the provided type is necessary, consider developing a standalone module.';
$_lang['commerce.module.basiccustomfields.fields.bottom_desc'] = 'To remove a custom field, empty its name and save the module. To add more custom fields, save the module which will add 5 new empty rows.';
$_lang['commerce.module.basiccustomfields.field_required'] = 'Vul een [[+name]] in.'; // customer facing error when a required field isn't provided
$_lang['commerce.module.basiccustomfields.step_any'] = 'Any (optional)';
$_lang['commerce.module.basiccustomfields.type_text'] = 'Text';
$_lang['commerce.module.basiccustomfields.type_integer'] = 'Number (integer)';
$_lang['commerce.module.basiccustomfields.type_float'] = 'Number (float)';
$_lang['commerce.module.basiccustomfields.type_date'] = 'Date';
$_lang['commerce.module.basiccustomfields.type_time'] = 'Time';

// Price types
$_lang['commerce.module.sale_price_type'] = 'Prijstype: kortingsprijs';
$_lang['commerce.module.sale_price_type.description'] = 'Voegt een kortingsprijs toe aan de productprijzen die op basis van de datum en tijd automatisch actief is.';
$_lang['commerce.module.quantity_price_type'] = 'Prijstype: bulk prijzen';
$_lang['commerce.module.quantity_price_type.description'] = 'Voegt een prijstype toe aan de productprijzen waarmee bulk prijzen ingesteld kunnen worden. Handig om kortingen aan te bieden als in bulk wordt gekocht.';
$_lang['commerce.module.percentage_sale_price_type'] = 'Prijstype: percentage korting';
$_lang['commerce.module.percentage_sale_price_type.description'] = 'Een op tijd gebaseerde prijs type, waarbij een kortingspercentage in plaats van de uiteindelijke prijs wordt toegevoegd aan de productprijzen. ';
$_lang['commerce.module.user_price_type'] = 'Price Type: User';
$_lang['commerce.module.user_price_type.description'] = 'Adds the ability to specify a separate product price for specific users.';
$_lang['commerce.module.usergroup_price_type'] = 'Price Type: Usergroup';
$_lang['commerce.module.usergroup_price_type.description'] = 'Adds the ability to specify separate product prices for specific users.';
