<?php

// Modules
$_lang['commerce.module'] = 'Modulo';
$_lang['commerce.find_modules'] = 'Trovare i moduli disponibili';
$_lang['commerce.edit_module'] = 'Modifica modulo';
$_lang['commerce.author'] = 'Autore';

// Module > Coupons
$_lang['commerce.module.coupons'] = 'Coupon';
$_lang['commerce.module.coupons.description'] = 'Aggiunge una sezione coupon nel manager e consente l\'elaborazione del coupon nel carrello.';
$_lang['commerce.coupon'] = 'Coupon';
$_lang['commerce.coupon_code'] = 'Codice coupon';
$_lang['commerce.coupon_placeholder'] = 'COUPON-123-ABC';
$_lang['commerce.coupons'] = 'Coupon';
$_lang['commerce.coupon_applied'] = 'Applicato il coupon <b>[[+code]]</b> per uno sconto del [[+discount]].';
$_lang['commerce.coupon_name'] = 'Coupon [[+code]]';
$_lang['commerce.code'] = 'Codice';
$_lang['commerce.code.desc'] = 'The code the customer has to enter to claim the discount.';
$_lang['commerce.active_coupons'] = 'Coupon attivi';
$_lang['commerce.expired_coupons'] = 'Coupon scaduti';
$_lang['commerce.coupon_usage'] = 'Utilizzo del coupon';
$_lang['commerce.usage'] = 'Utilizzo consentito';
$_lang['commerce.add_coupon'] = 'Aggiungi Coupon';
$_lang['commerce.update_coupon'] = 'Aggiorna Coupon';
$_lang['commerce.enable_coupon'] = 'Attiva Coupon';
$_lang['commerce.disable_coupon'] = 'Disattiva Coupon';
$_lang['commerce.delete_coupon'] = 'Elimina il Coupon';
$_lang['commerce.delete_coupon_named'] = 'Elimina il Coupon "[[+code]]"';
$_lang['commerce.discount_percentage'] = 'Percentuale di sconto';
$_lang['commerce.discount_percentage.desc'] = 'Percentuale fino a 4 decimali (es.: 2.5 per il 2.5% di sconto)';
$_lang['commerce.available_from'] = 'Disponibile dal';
$_lang['commerce.available_until'] = 'Disponibile fino al';
$_lang['commerce.max_uses'] = 'Numero massimo di utilizzi';
$_lang['commerce.last_used'] = 'Usato l\'ultima volta';
$_lang['commerce.times_used'] = 'Times Used';
$_lang['commerce.enabled'] = 'Abilitato';
$_lang['commerce.time_between'] = 'Disponibile tra';
$_lang['commerce.used_on'] = 'Utilizzato il';
$_lang['commerce.do_you_have_a_coupon'] = 'Avete un coupon?';
$_lang['commerce.coupon_error.total_too_low'] = 'Il coupon che avete cercato di utilizzare può essere usato solo con un ordine totale di [[+minimum_order_total_formatted]].';
$_lang['commerce.coupon_error.total_too_high'] = 'Il coupon che avete cercato di utilizzare può essere usato solo con un ordine totale di [[+minimum_order_total_formatted]].';
$_lang['commerce.coupon_error.not_yet_active'] = 'Il coupon che hai provato ad utilizzare non è ancora attivo, riprova il [[+available_from_formatted]].';
$_lang['commerce.coupon_error.expired'] = 'Il coupon che hai cercato di utilizzare è scaduto in data [[+available_until_formatted]].';
$_lang['commerce.coupon_error.already_used'] = 'Il coupon che avete cercato di utilizzare è già stato usato.';
$_lang['commerce.coupon_error.disabled'] = 'Il coupon che avete cercato di utilizzare non è più attivo.';
$_lang['commerce.coupon_error.notfound'] = 'Il coupon che è hai provata ad utilizzare non esiste, assicurarsi di che averlo digitato correttamente.';
$_lang['commerce.coupon_error.already_applied'] = 'C\'è già un coupon applicato a quest\'ordine. Si prega di rimuovere prima gli altri coupon.';
$_lang['commerce.coupon_error.product_specific'] = 'Siamo spiacenti, questo codice promozionale è valido solo su prodotti specifici.';
$_lang['commerce.coupon_error.not_enough_items'] = 'Please add at least [[+minimum_order_items]] products to your cart to use this coupon.';
$_lang['commerce.coupon_error.too_many_items'] = 'Sorry, this coupon is only valid for up to [[+maximum_order_items]] products.';
$_lang['commerce.validate_coupon'] = 'Convalida il Coupon';
$_lang['commerce.coupon_added'] = 'Il coupon [[+code]] è stato associato correttamenteal tuo ordine!';
$_lang['commerce.remove_coupon'] = 'Elimina Coupon';
$_lang['commerce.coupon_removed'] = 'Rimosso il coupon [[+code]] dal tuo ordine.';

// Module > User Discounts
$_lang['commerce.module.user_discount'] = 'Sconti per Utente e gruppo di utenti';
$_lang['commerce.module.user_discount.description'] = 'Abilita gli sconti per l\'utente e per il gruppo utente, accessibile dal menu Discounts > User Discounts e Discounts > User Group Discounts dopo aver abilitato il modulo.';
$_lang['commerce.discount_note'] = 'Nota per admin'; // like a "note to self" about why the discount is given, for admin use
$_lang['commerce.update_discount'] = 'Aggiorna sconto';
$_lang['commerce.delete_discount'] = 'Elimina sconto';

$_lang['commerce.user_discount'] = 'Sconto utente';
$_lang['commerce.user_discounts'] = 'Sconti utente';
$_lang['commerce.applied_user_discount'] = '[[+discount_percentage_formatted]] Sconto utente';
$_lang['commerce.discount_target.comUserDiscount'] = 'Utente';
$_lang['commerce.add_discount.comUserDiscount'] = 'Aggiungi sconto per utente';

$_lang['commerce.usergroup_discount'] = 'Sconto gruppo utenti';
$_lang['commerce.usergroup_discounts'] = 'Sconti gruppo utenti';
$_lang['commerce.applied_usergroup_discount'] = '[[+discount_percentage_formatted]] di sconto per gruppo utenti';
$_lang['commerce.discount_target.comUserGroupDiscount'] = 'Gruppo utenti';
$_lang['commerce.add_discount.comUserGroupDiscount'] = 'Aggiungi sconto per gruppo utenti';

// Module > Free Products
$_lang['commerce.module.free_products'] = 'Prodotto gratuito';
$_lang['commerce.module.free_products.description'] = 'Permette l\'aggiunta automatica di prodotti gratuiti all\'ordine se le condizioni sono soddisfatte.';
$_lang['commerce.free_products'] = 'Prodotti gratuiti';
$_lang['commerce.discount_target.comFreeProductDiscount'] = 'Prodotto gratuito';
$_lang['commerce.add_discount.comFreeProductDiscount'] = 'Aggiungi prodotto gratuito';
$_lang['commerce.module.free_products.order_excluded_products'] = 'Prodotti esclusi';
$_lang['commerce.module.free_products.order_excluded_products.description'] = 'None of the selected products may be in the cart for the free products to be added.';
$_lang['commerce.module.free_products.order_one_of_products'] = 'Require one of Products';
$_lang['commerce.module.free_products.order_one_of_products.description'] = 'At least one of the selected products must be in the cart for the free products to be added.';
$_lang['commerce.module.free_products.order_required_products'] = 'Required Products';
$_lang['commerce.module.free_products.order_required_products.description'] = 'All of the selected products must be in the cart for the free products to be added.';

// Module > Hide Products Tab
$_lang['commerce.module.hideproducts'] = 'Nascondi la scheda Prodotti';
$_lang['commerce.module.hideproducts.description'] = 'Nasconde la scheda prodotti dal cruscotto. È utile nel caso si stia utilizzando un diverso catalogo di prodotti e non si vuole confusione nel pannello di navigazione principale.';

// Module > Customers
$_lang['commerce.module.customers'] = 'Clienti';
$_lang['commerce.module.customers.description'] = 'Aggiunge una nuova sezione clienti alla dashboard. Questo permette di visualizzare le schede degli utenti con lo storico degli ordini, così come l\'elenco degli indirizzi utilizzati in modalità ospite.';
$_lang['commerce.module.customers.registered'] = 'Registrati';
$_lang['commerce.module.customers.guests'] = 'Ospiti';
$_lang['commerce.module.customers.username'] = 'Nome utente';
$_lang['commerce.module.customers.order_count'] = 'Numero di ordini';
$_lang['commerce.module.customers.order_total'] = 'Totale dell\'ordine';
$_lang['commerce.module.customers.edit_user'] = 'Modifica utente';

// Module > Autofill GeoIP
$_lang['commerce.module.autofillgeoip'] = 'Riempimento automatico GeoIP';
$_lang['commerce.module.autofillgeoip.description'] = 'Looks up the country and optionally state a customer is in during the checkout. This information is then prefilled into the Address, and available as {{ geolocated.country }} and {{ geolocated.region }} in the rest of the checkout.';
$_lang['commerce.module.autofillgeoip.prefill_state'] = 'Prefill State';
$_lang['commerce.module.autofillgeoip.prefill_state.description'] = 'When enabled not only the country, but also the state/region will be prefilled on the address step of the checkout. This is most useful if your webshop serves primarily large countries, as this data is not as accurate as the country.';
$_lang['commerce.module.autofillgeoip.token'] = 'Token di accesso';
$_lang['commerce.module.autofillgeoip.token.description'] = 'If you have a paid subscription for ipinfo.io, add the access token they\'ve provided to you here. A paid subscription is only needed for more than 1000 requests per day. ';

// Module > Default Address
$_lang['commerce.module.defaultaddress'] = 'Indirizzo di default';
$_lang['commerce.module.defaultaddress.description'] = 'Sets a default country and optionally state during the checkout. This allows tax rules to be processed as early as the customer adds a product to their cart.';
$_lang['commerce.module.defaultaddress.default_country'] = 'Paese di default';
$_lang['commerce.module.defaultaddress.default_country.description'] = 'Choose the country to default to.';
$_lang['commerce.module.defaultaddress.default_state'] = 'Stato di default';
$_lang['commerce.module.defaultaddress.default_state.description'] = 'Enter the default state to prefill in the checkout.';

// Module > Basic Address Validation
$_lang['commerce.module.address_validation.basic'] = 'Convalida base dell\'indirizzo';
$_lang['commerce.module.address_validation.basic.description'] = 'Convalida dell\'indirizzo fornito dal cliente durante il check-out per assicurarsi che tutti i campi obbligatori siano forniti, e che determinati campi (come l\'email) abbiano la corretta sintassi.';
$_lang['commerce.module.address_validation.required_fields'] = 'Campi obbligatori';
$_lang['commerce.module.address_validation.required_fields.description'] = 'Provide a comma separated list of fields that need to be validated. Each field will be checked if it is not empty, and for specific fields (like email and country) it will also run additional validations. Available fields: fullname, firstname, lastname, company, address1, address2, address3, zip, city, state, country, phone, mobile, email, notes.';
$_lang['commerce.module.address_validation.country'] = 'Convalida del paese';
$_lang['commerce.module.address_validation.country.description'] = 'Allows you to restrict orders to specific countries, or to blacklist some countries. This also validates the country, providing a field-specific error message if it does not exist. If the customer enters a country that is not allowed (it is either not on the list of allowed countries, or it is in the list of disallowed countries), then a message is shown at the top of the checkout.';
$_lang['commerce.module.address_validation.country.allowed_countries'] = 'Nazioni ammesse';
$_lang['commerce.module.address_validation.country.allowed_countries.description'] = 'Inserire un elenco di codici di nazioni, separato da virgole, dai quali sia possibile accettare ordini.';
$_lang['commerce.module.address_validation.country.disallowed_countries'] = 'Nazioni non ammesse';
$_lang['commerce.module.address_validation.country.disallowed_countries.description'] = 'Only used when Allowed Countries is not set. Specify a comma separated list of countries to not accept orders from.';
$_lang['commerce.address_validation.form_has_errors'] = 'Please correct the errors in your [[+type]].';
$_lang['commerce.address_validation.field_required'] = 'Questo campo è obbligatorio.';
$_lang['commerce.address_validation.invalid_email'] = 'Questo non sembra un indirizzo e-mail valido.';
$_lang['commerce.address_validation.invalid_country'] = 'Si prega di selezionare una nazione valida.';
$_lang['commerce.address_validation.country_not_allowed'] = 'Siamo spiacenti, ma la momento non accettiamo ordini da [[+paese]].';

// Module > Combine Products
$_lang['commerce.module.combineproducts'] = 'Combinare prodotti';
$_lang['commerce.module.combineproducts.description'] = 'Guarda i prodotti nel carrello e combina elementi di ordine diverso in uno se condividono lo stesso ID di prodotto, codice e prezzo.';

$_lang['commerce.module.itemdata'] = 'Item Data';
$_lang['commerce.module.itemdata.description'] = 'Allows additional data fields to be sent along with an add-to-cart request, which will be stored alongside the order item.';
$_lang['commerce.module.itemdata.allowed_fields'] = 'Campi permessi';
$_lang['commerce.module.itemdata.allowed_fields.description'] = 'The field names that the cart will support. Fields with this name need to be submitted with the add-to-cart form request. Some of the fields you may choose to support are: <code>link</code> (send the ID of a resource in the request), <code>comment</code>, <code>name</code>, <code>description</code>, <code>price</code> (for "name your price"-type sites; note that the module would allows setting the price for <b>any</b> product!). You can also set abitrary field names, which wil then be stored in the order item properties.';

// Module > EU VAT
$_lang['commerce.module.euvat'] = 'IVA UE';
$_lang['commerce.module.euvat.vat_rate_name'] = '[[+country]] [[+rate]] VAT'; // Used for the name of the VAT rate for a country. Placeholders are [[+countryCode]], [[+country]] and [[+rate]] (which is "Standard", "Reduced" etc).
$_lang['commerce.module.euvat.description'] = 'This module calculates the standard VAT rate for a product, determined by the country the customer is from, following the EU VAT regulations introduced in 2015.';
$_lang['commerce.euvat.use_country'] = 'Use Country';
$_lang['commerce.euvat.use_country.description'] = 'To use the tax rates for a specific country, set that country\'s country code here. If left empty, the VAT rate for the customer\'s country will be used.';
$_lang['commerce.euvat.applied_rate'] = 'Aliquota fiscale applicata';
$_lang['commerce.euvat.applied_rate.standard'] = 'Standard';
$_lang['commerce.euvat.applied_rate.reduced'] = 'Ridotto';
$_lang['commerce.euvat.applied_rate.reduced1'] = 'Ridotto';
$_lang['commerce.euvat.applied_rate.reduced2'] = 'Ridotto';
$_lang['commerce.euvat.applied_rate.super_reduced'] = 'Super Reduced';
$_lang['commerce.euvat.applied_rate.parking'] = 'Parking';
$_lang['commerce.euvat.applied_rate.description'] = 'Provide a comma separated list of the rates to use. The rate provider will go through your list until it found an available rate. The possible rates are: standard, reduced, reduced1, reduced2, parking, super_reduced. For example, set this to reduced1,reduced,standard to use the reduced rate if available, otherwise the standard rate.';
$_lang['commerce.euvat.reverse_charge'] = 'VAT Reverse Charge';
$_lang['commerce.euvat.use_reverse_charge'] = 'Use Reverse Charge Mechanism?';
$_lang['commerce.euvat.use_reverse_charge.description'] = 'The reverse charge mechanism is used in international business-to-business sales. It sets the VAT rate to 0% for eligible orders where the merchant and customer are both in the EU, but not in the same country, while both have a valid VAT registration number. The customer becomes responsible for filing the tax invoice with their tax office. When using the Reverse Charge mechanism, the EU VAT Validator module can be used for accepting and validating EU VAT Registration numbers from the customer. <b>Note: do not use Reverse Charge together with a defined country.</b>';
$_lang['commerce.euvat.reverse_charge_exceptions'] = 'Reverse Charge Exception Countries';
$_lang['commerce.euvat.reverse_charge_exceptions.description'] = 'Set this value to a comma separated list of country codes (from within the EU) where the reverse charge should not be applied. Usually that means countries where the merchant holds an office or is VAT registered.';

// Module > EU VAT Validator
$_lang['commerce.module.euvatvalidator'] = 'EU VAT Validator';
$_lang['commerce.module.euvatvalidator.description'] = 'Validates a VAT registration number against the official VIES Web Service from the European Commission. Add a field with the name <code>address[billing][properties][vat_registration]</code> to your address step in the checkout, and check for errors on vat_registration.';
$_lang['commerce.vat_registration'] = 'VAT Registration Number';
$_lang['commerce.vat_registration_valid'] = 'Numero di partita IVA valido?';
$_lang['commerce.vat_registration_checked_on'] = 'Numero di partita IVA controllato su';
$_lang['commerce.vat_registration_name'] = 'Nome registrato IVA';
$_lang['commerce.vat_registration_invalid'] = 'Il numero di partita IVA non sembra essere valido. Si prega di controllare che non ci siano errori, che il numero inserito sia completo e comprensivo di prefisso internazionale.';
$_lang['commerce.vat_registration_soap_unavailable'] = 'Unable to verify VAT registration due to VIES web service connection issue. Please try again in a few minutes.';
$_lang['commerce.vat_registration_ms_unavailable'] = 'Sorry, the VAT registration database for your country is currently unavailable so your VAT registration number cannot be verified. Please try again in a few minutes or continue without a VAT Number.';
$_lang['commerce.vat_registration_countrymismatch'] = 'The country and VAT Registration number don\'t seem to match. Make sure to include the proper country code in the VAT registration number and select the right country.';
$_lang['commerce.vat_registration_ms_unexpected_error'] = 'Your VAT registration could not be verified due to an unexpected error.';
$_lang['commerce.vat_registration_uk_vat_test_mode'] = 'UK VAT Test Mode';
$_lang['commerce.vat_registration_uk_vat_description'] = 'In order to test without using a real UK VAT number, you may enable the sandbox and <a target="_blank" rel="noopener noreferrer" href="https://raw.githubusercontent.com/hmrc/vat-registered-companies-api/master/public/api/conf/1.0/test-data/vrn.csv">use specific registration numbers for testing.</a>';
$_lang['commerce.vat_registration_uk_vat_use_sandbox'] = 'Use Sandbox';
$_lang['commerce.vat_registration_uk_vat_unavailable'] = 'Unable to verify VAT registration due to a HMRC web service connection issue. Please try again in a few minutes.';

$_lang['commerce.manualtax.rate'] = 'Aliquota fiscale';
$_lang['commerce.manualtax.rate.description'] = 'The percentage tax to charge. Specify a numeric value with at most 4 decimals.';
$_lang['commerce.manualtax.key'] = 'Tax Key';
$_lang['commerce.manualtax.key.description'] = 'The key is used in the merchant order view and reporting. It should be unique.';
$_lang['commerce.manualtax.name.description'] = 'Il nome dell\'aliquota fiscale, come come sarà visualizzata dal cliente.';

// Module > Update Stock
$_lang['commerce.module.updatestock'] = 'Update Stock';
$_lang['commerce.module.updatestock.description'] = 'The Update Stock module handles automatically updating product stock levels when an order is fully paid. Also enable the Enforce Stock module if you want to prevent customers from ordering more than is in stock.';
$_lang['commerce.module.enforcestock'] = 'Enforce Stock';
$_lang['commerce.module.enforcestock.description'] = 'Ensures customers cannot add more products to their cart than the amount of product in stock. Also enable the Update Stock module if you want Commerce to automatically reduce stock when orders are completed.';
$_lang['commerce.module.enforcestock.too_much'] = 'Sorry, we only have [[+in_stock]] item(s) in stock for [[+product]].';
$_lang['commerce.module.enforcestock.out_of_stock'] = 'Sorry, [[+product]] is completely sold out.';

// Module > TaxJar
$_lang['commerce.module.taxjar'] = 'TaxJar for US Sales Tax';
$_lang['commerce.module.taxjar.description'] = 'Integrates your checkout with TaxJar for accurate and automatic sales tax calculation across the United States. Requires a TaxJar API Key and subscription, starting at $19/mo.';
$_lang['commerce.taxjar.state_sales_tax'] = '[[+state]] Sales Tax';
$_lang['commerce.taxjar.county_sales_tax'] = '[[+zip]] County Sales Tax';
$_lang['commerce.taxjar.city_sales_tax'] = '[[+city]] Sales Tax';
$_lang['commerce.taxjar.special_sales_tax'] = '[[+zip]] District Sales Tax';
//$_lang['commerce.taxjar.combined_sales_tax'] = 'Sales Tax';
$_lang['commerce.taxjar.api_key'] = 'TaxJar API Token';
$_lang['commerce.taxjar.api_key.description'] = 'The API Token for the TaxJar SmartCalcs API, found in the TaxJar dashboard under Account > SmartCalcs API.';
$_lang['commerce.taxjar.nexus_description'] = 'Below you can configure the so called Nexus for your business. This is a location from where you ship or sell your products. It\'s required for a proper sales tax calculation. If you have multiple nexuses, you can configure those in the TaxJar SmartCalcs dashboard.';
$_lang['commerce.taxjar.nexus_state'] = 'Nexus State';
$_lang['commerce.taxjar.nexus_zip'] = 'Nexus Zip';
$_lang['commerce.taxjar.product_category'] = 'Categoria di prodotto';
$_lang['commerce.taxjar.product_category.description'] = 'Choose one of these categories if the product is in an exempted product category. For non-exempted products, leave this empty.';
$_lang['commerce.taxjar.product_category.non_exempt'] = 'Other (non-exempt)';

// Module > User Profile Address
$_lang['commerce.module.userprofileaddress'] = 'User Profile Address';
$_lang['commerce.module.userprofileaddress.description'] = 'When a logged in user goes through the checkout, the address stored on their MODX User Profile will be used to prefill the addresses.';
$_lang['commerce.module.userprofileaddress.prefill_address_types'] = 'Prefill Address Types';
$_lang['commerce.module.userprofileaddress.prefill_address_types.description'] = 'Comma separated list of the address types to prefill with information from the user profile. Can include billing and shipping out of the box.';
$_lang['commerce.module.userprofileaddress.update_profile_address'] = 'Aggiorna l\'indirizzo del mio profilo';
$_lang['commerce.module.userprofileaddress.update_profile_address.description'] = 'When enabled and a non-empty form input with the name <code>address[shipping][properties][update_profile]</code> or <code>address[billing][properties][update_profile]</code> is submitted with the address, the updated shipping or billing address will be stored back in the user profile when it passes validation. Note that you can only store the billing OR the shipping address this way.';

$_lang['commerce.module.userprofileaddress.remember_address'] = 'Salva questo indirizzo nel mio profilo';
$_lang['commerce.module.minorderamount'] = 'Valore minimo per un ordine';
$_lang['commerce.module.minorderamount.description'] = 'Prevents customers from checking out until they have reached at least a certain order total. If the order total isn\'t met, the customer is sent back to the cart.';
$_lang['commerce.module.minorderamount.min_not_reached'] = 'Sorry, you haven\'t reached the minimum order total of [[+min]] yet. Please add additional products to your cart to checkout.';
$_lang['commerce.module.minorderamount.minimum_amount'] = 'Valore minimo per un ordine';
$_lang['commerce.module.minorderamount.minimum_amount.description'] = 'The minimum order total to allow checking out. This is the order total in the cart, which may include taxes, discounts (for example coupon codes) and other price changes.';

$_lang['commerce.module.acceptterms'] = 'Accetta i termini e le condizioni';
$_lang['commerce.module.acceptterms.description'] = 'When enabled, your customer needs to accept terms and conditions on the payment step before a transaction can be initiated. This needs to be a checkbox field with name "accept_terms".';
$_lang['commerce.module.acceptterms.resource'] = 'Terms & Conditions Resource';
$_lang['commerce.module.acceptterms.resource.description'] = 'The ID of the resource that holds your terms and conditions.';
$_lang['commerce.module.acceptterms.text'] = 'I have read and agree to the <a href="[[+url]]" target="_blank">Terms and Conditions</a>.';
$_lang['commerce.module.acceptterms.error'] = 'Per concludere il vostro ordine vi preghiamo di accettare i termini e le condizioni.';

$_lang['commerce.module.basiccustomfields'] = 'Custom Fields (Basic)';
$_lang['commerce.module.basiccustomfields.description'] = 'Lets you define a set of custom order fields that should be accepted from the checkout. This does not add fields into the checkout; you will need to add those to your checkout templates.';
$_lang['commerce.module.basiccustomfields.type'] = 'Tipo di campo';
$_lang['commerce.module.basiccustomfields.step'] = 'Checkout Step';
$_lang['commerce.module.basiccustomfields.required'] = 'Required on step?';
$_lang['commerce.module.basiccustomfields.fields'] = 'Campi';
$_lang['commerce.module.basiccustomfields.fields.desc'] = 'List of custom order fields to accept from the checkout. You can mark a field as required when setting the specific step it should be on. For more complex use cases, or when strict validation of the provided type is necessary, consider developing a standalone module.';
$_lang['commerce.module.basiccustomfields.fields.bottom_desc'] = 'To remove a custom field, empty its name and save the module. To add more custom fields, save the module which will add 5 new empty rows.';
$_lang['commerce.module.basiccustomfields.field_required'] = 'Per cortesia inserite il [[+name]].'; // customer facing error when a required field isn't provided
$_lang['commerce.module.basiccustomfields.step_any'] = 'Any (optional)';
$_lang['commerce.module.basiccustomfields.type_text'] = 'Testo';
$_lang['commerce.module.basiccustomfields.type_integer'] = 'Number (integer)';
$_lang['commerce.module.basiccustomfields.type_float'] = 'Number (float)';
$_lang['commerce.module.basiccustomfields.type_date'] = 'Data';
$_lang['commerce.module.basiccustomfields.type_time'] = 'Time';

// Price types
$_lang['commerce.module.sale_price_type'] = 'Price Type: Sale';
$_lang['commerce.module.sale_price_type.description'] = 'Adds a time-based sale price type to the product pricing.';
$_lang['commerce.module.quantity_price_type'] = 'Price Type: Quantity';
$_lang['commerce.module.quantity_price_type.description'] = 'Adds a price type to the product pricing that allows you to set quantity brackets and a price for each. Useful to offer discounts when buying in bulk.';
$_lang['commerce.module.percentage_sale_price_type'] = 'Price Type: Percentage Sale';
$_lang['commerce.module.percentage_sale_price_type.description'] = 'Adds a time-based sale price type, where you enter the percentage discount instead of the final price, to the product pricing. ';
$_lang['commerce.module.user_price_type'] = 'Price Type: User';
$_lang['commerce.module.user_price_type.description'] = 'Adds the ability to specify a separate product price for specific users.';
$_lang['commerce.module.usergroup_price_type'] = 'Price Type: Usergroup';
$_lang['commerce.module.usergroup_price_type.description'] = 'Adds the ability to specify separate product prices for specific users.';
