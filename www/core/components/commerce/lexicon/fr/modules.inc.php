<?php

// Modules
$_lang['commerce.module'] = 'Modulo';
$_lang['commerce.find_modules'] = 'Trouver des Modules disponibles';
$_lang['commerce.edit_module'] = 'Modifier le Module';
$_lang['commerce.author'] = 'Auteur';

// Module > Coupons
$_lang['commerce.module.coupons'] = 'Bons de réduction';
$_lang['commerce.module.coupons.description'] = 'Ajoute une section de Bons de réduction dans le manager et permet le traitement des bons de réduction dans le panier.';
$_lang['commerce.coupon'] = 'Bon de réduction';
$_lang['commerce.coupon_code'] = 'Code de réduction';
$_lang['commerce.coupon_placeholder'] = 'COUPON-123-ABC';
$_lang['commerce.coupons'] = 'Bons de réduction';
$_lang['commerce.coupon_applied'] = 'Coupon <b>[[+code]]</b> activé ! [[+discount]] de remise pris en compte.';
$_lang['commerce.coupon_name'] = 'Bon de réduction : [[+code]]';
$_lang['commerce.code'] = 'Code';
$_lang['commerce.code.desc'] = 'Le code de réduction que le client doit entrer pour obtenir la remise.';
$_lang['commerce.active_coupons'] = 'Bons de réduction actifs';
$_lang['commerce.expired_coupons'] = 'Bons de réduction expirés';
$_lang['commerce.coupon_usage'] = 'Utilisation du coupon';
$_lang['commerce.usage'] = 'Utilisation autorisée';
$_lang['commerce.add_coupon'] = 'Ajouter un Coupon';
$_lang['commerce.update_coupon'] = 'Mettre à jour le Coupon';
$_lang['commerce.enable_coupon'] = 'Activer le Coupon';
$_lang['commerce.disable_coupon'] = 'Désactiver le Coupon';
$_lang['commerce.delete_coupon'] = 'Eliminer Coupon';
$_lang['commerce.delete_coupon_named'] = 'Eliminer Coupon\'\'[[+code]]\'\'';
$_lang['commerce.discount_percentage'] = 'Pourcentage de remise';
$_lang['commerce.discount_percentage.desc'] = 'Pourcentage de jusque 4 chiffres decimales (ex. 2.5 pour un disconte de 2,5%)';
$_lang['commerce.available_from'] = 'Disponible à partir de';
$_lang['commerce.available_until'] = 'Disponible jusqu’au';
$_lang['commerce.max_uses'] = 'Utilisations max';
$_lang['commerce.last_used'] = 'Dernière fois utilisé';
$_lang['commerce.times_used'] = 'Nombre de fois utilisé';
$_lang['commerce.enabled'] = 'Activé';
$_lang['commerce.time_between'] = 'Disponible entre';
$_lang['commerce.used_on'] = 'Utilisé sur';
$_lang['commerce.do_you_have_a_coupon'] = 'Avez-vous un Coupon ?';
$_lang['commerce.coupon_error.total_too_low'] = 'Le Bon que vous avez essayé d’utiliser peut seulement être utilisé avec une commande minimale de [[+minimum_order_total_formatted]].';
$_lang['commerce.coupon_error.total_too_high'] = 'Le Bon que vous avez essayé d’utiliser peut seulement être utilisé avec une commande maximale de [[+maximum_order_total_formatted]].';
$_lang['commerce.coupon_error.not_yet_active'] = 'Le Bon que vous avez essayé d’utiliser n’est pas encore actif, essayez à nouveau dès le [[+available_from_formatted]].';
$_lang['commerce.coupon_error.expired'] = 'Le Bon que vous avez essayé d’utiliser a expiré le [[+ available_until_formatted]].';
$_lang['commerce.coupon_error.already_used'] = 'Le coupon que vous avez essayé d’utiliser a déjà été utilisé.';
$_lang['commerce.coupon_error.disabled'] = 'Le coupon que vous avez essayé d’utiliser n’est plus actif.';
$_lang['commerce.coupon_error.notfound'] = 'Le coupon que vous avez essayé d’utiliser n’existe pas, assurez-vous que vous l’avez saisi correctement.';
$_lang['commerce.coupon_error.already_applied'] = 'Il y a déjà un coupon appliqué à cette commande. Retirez d’abord l’autre coupon.';
$_lang['commerce.coupon_error.product_specific'] = 'Desole, ce coupon est valide pour quelques produits seulement.';
$_lang['commerce.coupon_error.not_enough_items'] = 'Veuillez ajouter au moins [[+minimum_order_items]] produits au panier pour user ce coupon.';
$_lang['commerce.coupon_error.too_many_items'] = 'Desole, ce coupon n\'est valide que jusqu\'a [[+maximum_order_items]]produits.';
$_lang['commerce.validate_coupon'] = 'Valider le Coupon';
$_lang['commerce.coupon_added'] = 'Bon [[+code]] appliqué avec succès à votre commande !';
$_lang['commerce.remove_coupon'] = 'Retirer le Coupon';
$_lang['commerce.coupon_removed'] = 'Coupon [[+code]] retiré de votre commande.';

// Module > User Discounts
$_lang['commerce.module.user_discount'] = 'Remises clients et pour groupes de clients';
$_lang['commerce.module.user_discount.description'] = 'Activer les remises clients et pour les groupes de clients. Accessible via le menu "Remises > Remises clients et pour les groupes de clients" une fois le module activé.';
$_lang['commerce.discount_note'] = 'Note de l\'opérateur'; // like a "note to self" about why the discount is given, for admin use
$_lang['commerce.update_discount'] = 'Mettre la remise à jour';
$_lang['commerce.delete_discount'] = 'Supprimer la remise';

$_lang['commerce.user_discount'] = 'Remise client';
$_lang['commerce.user_discounts'] = 'Remises clients';
$_lang['commerce.applied_user_discount'] = '[[+discount_percentage_formatted]] Remise client';
$_lang['commerce.discount_target.comUserDiscount'] = 'Client';
$_lang['commerce.add_discount.comUserDiscount'] = 'Ajouter une remise';

$_lang['commerce.usergroup_discount'] = 'Remise pour le groupe de clients';
$_lang['commerce.usergroup_discounts'] = 'Remises pour groupes clients';
$_lang['commerce.applied_usergroup_discount'] = '[[+discount_percentage_formatted]] Remise pour le groupe clients';
$_lang['commerce.discount_target.comUserGroupDiscount'] = 'Groupe de clients';
$_lang['commerce.add_discount.comUserGroupDiscount'] = 'Ajouter une remise à un groupe de clients';

// Module > Free Products
$_lang['commerce.module.free_products'] = 'Produit gratuit';
$_lang['commerce.module.free_products.description'] = 'Laisser ajouter des produits gratuit a l\'ordre automatiquement lorsque les termes seront accomplis. . ';
$_lang['commerce.free_products'] = 'Produits gratuits';
$_lang['commerce.discount_target.comFreeProductDiscount'] = 'Produit gratuit';
$_lang['commerce.add_discount.comFreeProductDiscount'] = 'Ajouter un produit gratuit';
$_lang['commerce.module.free_products.order_excluded_products'] = 'Produits exclus';
$_lang['commerce.module.free_products.order_excluded_products.description'] = 'Aucuns des produits selectionnes ne sont au panier pour pouvoir ajouter les produits gratuits.';
$_lang['commerce.module.free_products.order_one_of_products'] = 'Il demande un des Produits';
$_lang['commerce.module.free_products.order_one_of_products.description'] = 'Un des produits selectionnes au moins doit etre au panier pour pouvoir ajouter les produits gratuits.';
$_lang['commerce.module.free_products.order_required_products'] = 'Produits Demandes ';
$_lang['commerce.module.free_products.order_required_products.description'] = 'Tous les produits selectionnes doivent etre au panier pour pouvoir ajouter les produits gratuits.';

// Module > Hide Products Tab
$_lang['commerce.module.hideproducts'] = 'Masquer l’onglet produits';
$_lang['commerce.module.hideproducts.description'] = 'Masque l’onglet Produits du tableau de bord marchand. Ceci est utile si vous utilisez un catalogue de produits différent et n’avez aucun intérêt dans les produits qui encombrent la navigation principale.';

// Module > Customers
$_lang['commerce.module.customers'] = 'Clients';
$_lang['commerce.module.customers.description'] = 'Ajoute une nouvelle section Clients au tableau de bord marchand. Cela vous permettra de parcourir les comptes d’utilisateurs et de consulter leur historique de commandes, ainsi que de lister les adresses utilisées par des utilisateurs sans compte client (invités).';
$_lang['commerce.module.customers.registered'] = 'Enregistré';
$_lang['commerce.module.customers.guests'] = 'Invités';
$_lang['commerce.module.customers.username'] = 'Nom d\'utilisateur';
$_lang['commerce.module.customers.order_count'] = 'Nombre de Commandes';
$_lang['commerce.module.customers.order_total'] = 'Total de la Commande';
$_lang['commerce.module.customers.edit_user'] = 'Modifier l\'utilisateur';

// Module > Autofill GeoIP
$_lang['commerce.module.autofillgeoip'] = 'Autofill GeoIP';
$_lang['commerce.module.autofillgeoip.description'] = 'Va chercher le pays en citant un client par option pendant le checkout. Cette information sera apres ajoutee a l\'Adresse, etant disponible comme {{ geolocated.country }} et{{ geolocated.region }} au reste du checkout. (controle).';
$_lang['commerce.module.autofillgeoip.prefill_state'] = 'Préremplir l\'Etat';
$_lang['commerce.module.autofillgeoip.prefill_state.description'] = 'Quand actif, non seulement le pays, mais aussi l’état/région sera prérempli lors de l\'étape du Checkout. Cela est particulièrement utile si votre boutique en ligne dessert principalement de grands pays, car ces données ne sont pas aussi précises que le pays.';
$_lang['commerce.module.autofillgeoip.token'] = 'Jeton d’accès';
$_lang['commerce.module.autofillgeoip.token.description'] = 'Si vous avez un abonnement payant pour ipinfo.io, ajoutez le jeton d’accès qu\'ils vous ont fournis ici. Un abonnement payant n’est nécessaire que pour plus de 1000 demandes par jour. ';

// Module > Default Address
$_lang['commerce.module.defaultaddress'] = 'Adresse Defaut';
$_lang['commerce.module.defaultaddress.description'] = 'Va definir un pays defaut en citant au checkout, par option. Ca permet aux regles d\'impots d\'etre procedees lorsque le client a ajoute un produit a sa liste d\'achats.';
$_lang['commerce.module.defaultaddress.default_country'] = 'Pays Defaut';
$_lang['commerce.module.defaultaddress.default_country.description'] = 'Choisissez le pays defaut.';
$_lang['commerce.module.defaultaddress.default_state'] = 'Etat Defaut';
$_lang['commerce.module.defaultaddress.default_state.description'] = 'Introduire l\'etat defaut pour remplir par avance au checkout. (checkout=proces de verification, controle).';

// Module > Basic Address Validation
$_lang['commerce.module.address_validation.basic'] = 'Validation de l’adresse de base';
$_lang['commerce.module.address_validation.basic.description'] = 'Va valider que le client a fourni une adresse pendant le checkout pour faire sure que tous les champs obligatoires ont ete fournis, et que quelques champs (comme celui de email) sont ecrits correctement.';
$_lang['commerce.module.address_validation.required_fields'] = 'Champs obligatoires';
$_lang['commerce.module.address_validation.required_fields.description'] = 'Fournit une liste séparée par des virgules des champs qui doivent être validés. Chaque champ sera vérifié afin de contrôler qu\'il n’est pas vide, et pour les champs spécifiques (comme le courriel et le pays), une vérification supplémentaire sera faite. Champs disponibles : nom complet, prénom, nom, compagnie, adresse1, adresse2, address3, NPA, ville, État, pays, téléphone, mobile, courrier électronique, notes.';
$_lang['commerce.module.address_validation.country'] = 'Validation de pays';
$_lang['commerce.module.address_validation.country.description'] = 'Vous perment d\'eliminer des ordres aux pays choisis, ou eliminer et mettre quelques pays a la liste noire. Ca va aussi valider le pays, en fournissant un message d\'erreurs du champ specifique, s\'il n\'existe pas. Si le client introduit un pauys qui n\'est pas permis (s\'il n\'est pas dans la liste des pays acceptes, ou est dans la liste des pays non acceptes), le message sera affiche alors au dessus du checkout.';
$_lang['commerce.module.address_validation.country.allowed_countries'] = 'Pays autorisés';
$_lang['commerce.module.address_validation.country.allowed_countries.description'] = 'Fournit une liste séparée par des virgules des codes de pays desquels vous acceptez des commandes.';
$_lang['commerce.module.address_validation.country.disallowed_countries'] = 'Pays non autorisés';
$_lang['commerce.module.address_validation.country.disallowed_countries.description'] = 'Utilisé uniquement lorsque "Pays autorisés" n’est pas défini. Spécifier une liste séparée par des virgules des pays desquels ne pas accepter de commandes.';
$_lang['commerce.address_validation.form_has_errors'] = 'Merci de corriger les erreurs dans le formulaire ci-dessous.';
$_lang['commerce.address_validation.field_required'] = 'Ce champ est obligatoire.';
$_lang['commerce.address_validation.invalid_email'] = 'Cela ne ressemble pas à une adresse email valide.';
$_lang['commerce.address_validation.invalid_country'] = 'Veuillez sélectionner un pays valide.';
$_lang['commerce.address_validation.country_not_allowed'] = 'Désolé, nous n’acceptons actuellement pas de commandes depuis [[+ pays]].';

// Module > Combine Products
$_lang['commerce.module.combineproducts'] = 'Combiner les produits';
$_lang['commerce.module.combineproducts.description'] = 'Va chercher les produits dans la carte d\'achats, y incluant tous les articles d\'ordre different y pour constituer un ensemble, s\'ils partagent le meme produit ID, SKU et son prix.';

$_lang['commerce.module.itemdata'] = 'Donnees d\'Article';
$_lang['commerce.module.itemdata.description'] = 'Permet aux données des champs additionnels (item data) d\'être envoyées lors d\'un clic sur "Ajouter au panier". Ces infos seront stocké en plus de l\'article commandé.';
$_lang['commerce.module.itemdata.allowed_fields'] = 'Champs permis';
$_lang['commerce.module.itemdata.allowed_fields.description'] = 'Les noms des champs du panier. Les champs de ce nom doivent etre soumis avec la forme de demande d\'Ajout au panier. Parmi le  champs que vous voulez choisir, il y a : <code>link</code> (envoyer l\'ID d\'une ressource sélectionnée), <code>comment</code>, <code>name</code>, <code>description</code>, <code>price</code> (notez que le module vous permettra de definir le prix pour <b>n\'importe quel</b> produit !). Vous pouvez aussi donner des noms de champs arbitraires, qui seront stockés dans les propriétés des articles commandés.';

// Module > EU VAT
$_lang['commerce.module.euvat'] = 'TVA DE L’UNION EUROPÉENNE';
$_lang['commerce.module.euvat.vat_rate_name'] = 'TVA [[+country]] [[+rate]]'; // Used for the name of the VAT rate for a country. Placeholders are [[+countryCode]], [[+country]] and [[+rate]] (which is "Standard", "Reduced" etc).
$_lang['commerce.module.euvat.description'] = 'Ce module calcule le taux de TVA normal pour un produit, déterminé par le pays d\'origine du client, suivant le règlement Européen sur la TVA introduit en 2015.';
$_lang['commerce.euvat.use_country'] = 'Utiliser le pays';
$_lang['commerce.euvat.use_country.description'] = 'Pour utiliser les taux d’imposition pour un pays spécifique, définissez ici le code de ce pays. Si laissé vide, le taux de TVA du pays d\'origine du client sera utilisé.';
$_lang['commerce.euvat.applied_rate'] = 'Taux de Taxe appliqué';
$_lang['commerce.euvat.applied_rate.standard'] = 'Standard (Fixe)';
$_lang['commerce.euvat.applied_rate.reduced'] = 'Réduit';
$_lang['commerce.euvat.applied_rate.reduced1'] = 'Réduit';
$_lang['commerce.euvat.applied_rate.reduced2'] = 'Réduit';
$_lang['commerce.euvat.applied_rate.super_reduced'] = 'Super réduit';
$_lang['commerce.euvat.applied_rate.parking'] = 'Parking';
$_lang['commerce.euvat.applied_rate.description'] = 'Fournissez une liste separee par comas des prix utilises. Le fournisseur des prix va passer a travers la liste jusqu\'a trouver un prix disponible. Les prix possibles en sont: fixe, reduit, reduit1, reduit 2, parking, super_reduit. Par exemple, mettez ca au reduit1, reduit, fixe a utiliser le prix reduit si disponible, autrement,vous mettrez le prix fixe.';
$_lang['commerce.euvat.reverse_charge'] = 'Charge en Arriere de VAT';
$_lang['commerce.euvat.use_reverse_charge'] = 'Est-ce qu\'on doit utiliser le Mecanisme du Charge en Arriere?';
$_lang['commerce.euvat.use_reverse_charge.description'] = 'Le mecanisme du charge en arriere sert aux business internationaux de ventes. Il va definir le taux de VAT au 0% des ordres eligibles ou les marchand et client sont tous les deux dans un pays d\' EU, mais pas dans le meme pays, tandis que tous les deux ont un numero de VAT enregistre valide. Le client devra remplir la facture d\'impot pour etre confisque. Quand ce mecanisme (de Reverse Charge) sera utilise, le module de Validation du VAT sera utilise pour accepter et valider les numeros des VATs enregistres dans un pays d; EU, par le client. <b>Veuillez noter: ne pas utiliser le Reverse Charge dans un pays determine. </b>';
$_lang['commerce.euvat.reverse_charge_exceptions'] = 'Pays Exceptions du Reverse Charge';
$_lang['commerce.euvat.reverse_charge_exceptions.description'] = 'Donnez cette valeur a une liste separee par comma des codes de pays (membres de EU) ou le reverse charge (\'\'charge en arriere\'\') ne devra pas etre applique. Normalement cela se refere aux pays ou le marchand a un VAT enregistre.';

// Module > EU VAT Validator
$_lang['commerce.module.euvatvalidator'] = 'Validateur de TVA de l’Union européenne';
$_lang['commerce.module.euvatvalidator.description'] = 'Va valider un numero de VAT enregistre pour le Service Wev VIES officiel de la E. C. Ajoutez un champ avec le nom <code> d\'adresse[billing][properties][vat_registration] </code> au checkout, et cherchez pour erreurs sur vat_enregistre.';
$_lang['commerce.vat_registration'] = 'TVA Numero d\'Enregistrement ';
$_lang['commerce.vat_registration_valid'] = 'Numéro de TVA valide ?';
$_lang['commerce.vat_registration_checked_on'] = 'Numéro de TVA vérifié sur';
$_lang['commerce.vat_registration_name'] = 'Nom de VAT Enregistre';
$_lang['commerce.vat_registration_invalid'] = 'Le Numero de VAT enregistre n\'est pas valide. Faites sur qu\'il n\'y a pas d\'erreurs et que Vous avez donne le code entier, y inclu le code de pays.';
$_lang['commerce.vat_registration_soap_unavailable'] = 'N\'a pas pu verifie de TVA enregistre a cause d\'un probleme de service web VIES Veuillez essayer plus tard. ';
$_lang['commerce.vat_registration_ms_unavailable'] = 'Desole, la base de donnees du TVA enregistre n\'est pas disponible pour votre pays en ce moment, donc votre numero de TVA ne peut pas etre confirme. Veuillez reessayer un peu plus tard ou continuez sans numero TVA. ';
$_lang['commerce.vat_registration_countrymismatch'] = 'Le pays et le Numero de VAT enregistre n\'est sont pas les memes. Faites sur d\'y donner le code de pays correcte du numero de VAT enregistre en selectionnant le pays correcte.';
$_lang['commerce.vat_registration_ms_unexpected_error'] = 'Votre TVA enregistre n\'a pas pu etre verifie a cause d\'une erreur inattendue.';
$_lang['commerce.vat_registration_uk_vat_test_mode'] = 'UK VAT Test Mode';
$_lang['commerce.vat_registration_uk_vat_description'] = 'In order to test without using a real UK VAT number, you may enable the sandbox and <a target="_blank" rel="noopener noreferrer" href="https://raw.githubusercontent.com/hmrc/vat-registered-companies-api/master/public/api/conf/1.0/test-data/vrn.csv">use specific registration numbers for testing.</a>';
$_lang['commerce.vat_registration_uk_vat_use_sandbox'] = 'Utiliser Sandbox';
$_lang['commerce.vat_registration_uk_vat_unavailable'] = 'Le systeme n\'a pas pu verifier le VAT enregistre, a cause d\'un probleme de connexion du service HMRC web. Essayez de nouveau dans quelques minutes. ';

$_lang['commerce.manualtax.rate'] = 'Taux de la taxe';
$_lang['commerce.manualtax.rate.description'] = 'Le taux d\'impot pour y charger. Donnez un numero de pas plus que 4 chiffres decimaux.';
$_lang['commerce.manualtax.key'] = 'Clé de taxe';
$_lang['commerce.manualtax.key.description'] = 'Le code utilise dans l\'ordre de marchand doit etre unique.';
$_lang['commerce.manualtax.name.description'] = 'Le nom du taux d’imposition comme il est indiqué au client.';

// Module > Update Stock
$_lang['commerce.module.updatestock'] = 'Mise à jour du Stock';
$_lang['commerce.module.updatestock.description'] = 'Le module du Stock Mis a Jour mettre a jour automatiquement les niveau du stock des produits quand un ordre est deja paye. Veuillez activer aussi le Stock Enforce si Vous voulez empecher les clients de commander plus de ce qu\'il y a dans le stock existant.';
$_lang['commerce.module.enforcestock'] = 'Stock Enforce';
$_lang['commerce.module.enforcestock.description'] = 'Cette forme garantit que les clients ne peuvent pas ajouter plus de produits dans leur carte que  ceux qui existent dans le stock. Veuillez activer aussi le Update Stock si Vous voulez que le Commerce reduise automatiquement le stock quand les ordres sont completes.';
$_lang['commerce.module.enforcestock.too_much'] = 'Desole, nous avons seulement [[+in_stock]] des articles au stock pour [[+product]].';
$_lang['commerce.module.enforcestock.out_of_stock'] = 'Desole, [[+product]] le stock du produit est deja vendu.';

// Module > TaxJar
$_lang['commerce.module.taxjar'] = 'Taxjar pour Impot de Ventes aux Etats Unis';
$_lang['commerce.module.taxjar.description'] = 'Va integrer Votre stock de checkout par Taxjar pour calculer l\'impot des ventes automatiquement et avec precision aux Etats Unis. Il necessite un Code API Taxjar et souscription, de $ 19 par mois.';
$_lang['commerce.taxjar.state_sales_tax'] = '[[+state]] Impot des Ventes';
$_lang['commerce.taxjar.county_sales_tax'] = '[[+zip]] Impot du Pays des Ventes';
$_lang['commerce.taxjar.city_sales_tax'] = '[[+city]] Impot sur Ventes';
$_lang['commerce.taxjar.special_sales_tax'] = '[[+zip]] Impot de Region des Ventes';
//$_lang['commerce.taxjar.combined_sales_tax'] = 'Sales Tax';
$_lang['commerce.taxjar.api_key'] = 'Marque API Taxjar';
$_lang['commerce.taxjar.api_key.description'] = 'Le Signe API pour Tax.JarSmartCalcsA API, trouve au tableau de contenus de TaxJar sous Compte> SmartCalcs API.';
$_lang['commerce.taxjar.nexus_description'] = 'Dessous vous pouvez configurer Nexus pour votre travail et negoces. C\'est un endroit d\'ou vous pouvez envoyer ou vendre vos produits. Il est requis pour calculer les taxes des ventes proprement. Si vous avez des nexuses multiples, vous pouvez configurer ceux qui existent au tableau de contenus du Tax.Jar SmartCalcs. ';
$_lang['commerce.taxjar.nexus_state'] = 'Etat Nexus';
$_lang['commerce.taxjar.nexus_zip'] = 'Zip Nexus';
$_lang['commerce.taxjar.product_category'] = 'Catégorie du produit';
$_lang['commerce.taxjar.product_category.description'] = 'Choisissez une de ces categories si le produit n\'est pas inclue dans cette categorie. Pour les produits non exemptes, laissez vide.';
$_lang['commerce.taxjar.product_category.non_exempt'] = 'Autre (non exempté)';

// Module > User Profile Address
$_lang['commerce.module.userprofileaddress'] = 'Adresse de profil utilisateur';
$_lang['commerce.module.userprofileaddress.description'] = 'Quand un utilisateur connecté passe par le processus de paiement, l’adresse stockée sur leur profil d’utilisateur MODX servira à pré-remplir les adresses.';
$_lang['commerce.module.userprofileaddress.prefill_address_types'] = 'Pré-remplir les Types d’adresses';
$_lang['commerce.module.userprofileaddress.prefill_address_types.description'] = 'Une liste d\'adresses separee par coma, pour remplir d\'avant avec information du profile d\'utilisateur. Elle peut inclure les options de paiement et d\'expedition.';
$_lang['commerce.module.userprofileaddress.update_profile_address'] = 'Mise à jour d’adresse de profil';
$_lang['commerce.module.userprofileaddress.update_profile_address.description'] = 'Lors active et une forme complete est introduite avec le nom<code> d\'adresse[properties]</code> ou
<code> l\'adresse[billing] est soumise avec l\'adresse, l\'adresse de paiement et d\'expedition actualisee sera sauvee/stockee de nouveau au profile d\'utilisateur apres validation. Notez que Vous ne pouvez pas sauver l\'adresse de paiement OU l\'adresse d\'expedition de cette maniere. ';

$_lang['commerce.module.userprofileaddress.remember_address'] = 'Sauvegarder cette adresse dans mon profil';
$_lang['commerce.module.minorderamount'] = 'Montant minimum de commande';
$_lang['commerce.module.minorderamount.description'] = 'Empêche les clients de passer commande jusqu\'à ce qu’ils atteignent au moins un certain total de commande. Si le total de la commande n’est pas atteint, le client est renvoyé à son Panier.';
$_lang['commerce.module.minorderamount.min_not_reached'] = 'Désolé, vous n’avez pas encore atteint le total minimum de commande de [[+ min]]. S’il vous plaît ajouter d’autres produits à votre panier pour passer votre commande.';
$_lang['commerce.module.minorderamount.minimum_amount'] = 'Montant minimum de commande';
$_lang['commerce.module.minorderamount.minimum_amount.description'] = 'L\'ordre total minimum pour permettre de verifier. Voici l\'ordre total au panier, qui inclut des taxes (des impots), des discontes (par exemple des codes de coupons) et d\'autres changements de prix.';

$_lang['commerce.module.acceptterms'] = 'Accepter les conditions générales de vente';
$_lang['commerce.module.acceptterms.description'] = 'Lorsque cette option est activée, votre client doit accepter les termes et conditions de l\'étape de paiement avant qu\'une transaction puisse être initiée. Ce champ doit être une case à cocher avec le nom "accept_terms".';
$_lang['commerce.module.acceptterms.resource'] = 'Ressource Termes et conditions';
$_lang['commerce.module.acceptterms.resource.description'] = 'L\'ID de la ressource qui contient vos termes et conditions.';
$_lang['commerce.module.acceptterms.text'] = 'J\'ai lu et j\'accepte les <a href="[[+url]]" target="_blank">Conditions générales de vente</a>.';
$_lang['commerce.module.acceptterms.error'] = 'Veuillez accepter nos termes et conditions pour compléter votre commande.';

$_lang['commerce.module.basiccustomfields'] = 'Champs Personalises (Principaux)';
$_lang['commerce.module.basiccustomfields.description'] = 'Definissez des champs d\'ordres personalises qui doivent etre acceptes au checkout. Ca ne va pas ajouter des champs au checkout; il faudra ajouter ceux ci a vois modeles checkout.';
$_lang['commerce.module.basiccustomfields.type'] = 'Type de Champ';
$_lang['commerce.module.basiccustomfields.step'] = 'Etape de Checkout';
$_lang['commerce.module.basiccustomfields.required'] = 'Requis a l\'etape?';
$_lang['commerce.module.basiccustomfields.fields'] = 'Des Champs';
$_lang['commerce.module.basiccustomfields.fields.desc'] = 'Una lista de campos de ordenes personalizados a verificar. Puede marcar un campo como requierido al meter el paso especifico que debe ser hecho. Para casos mas complicados, or cuando validar el tipo proveedo es necesario, va crear entonces un modulo autonomo.';
$_lang['commerce.module.basiccustomfields.fields.bottom_desc'] = 'Pour supprimer un champ personalise, il faut supprimer son nom et sauver le module. Pour ajouter plus de champs personalises, sauvez le module qui va ajouter 5 raies vides.  ';
$_lang['commerce.module.basiccustomfields.field_required'] = 'Merci de remplir le champ [[+name]].'; // customer facing error when a required field isn't provided
$_lang['commerce.module.basiccustomfields.step_any'] = 'Tout (optionel)';
$_lang['commerce.module.basiccustomfields.type_text'] = 'Texte';
$_lang['commerce.module.basiccustomfields.type_integer'] = 'Numero  (integre)';
$_lang['commerce.module.basiccustomfields.type_float'] = 'Numero (varie)';
$_lang['commerce.module.basiccustomfields.type_date'] = 'Date';
$_lang['commerce.module.basiccustomfields.type_time'] = 'Heure';

// Price types
$_lang['commerce.module.sale_price_type'] = 'Type de Prix: Vente';
$_lang['commerce.module.sale_price_type.description'] = 'Va ajouter un prix selon l\'heure de vente pour facturer le produit..';
$_lang['commerce.module.quantity_price_type'] = 'Tipe de Prix: Quantite';
$_lang['commerce.module.quantity_price_type.description'] = 'Va ajouter un type de prix au produit qui vous pemet a mettre la quantite en braces et donner un prix pour chacun d\'eux. Il serait bien donner une remise pour plusieurs produits en volume.';
$_lang['commerce.module.percentage_sale_price_type'] = 'Type de Prix: Taux  sur Vente';
$_lang['commerce.module.percentage_sale_price_type.description'] = 'Va jouter un type de prix base sur vente. d\'ou vous allez introduire le taux au lieu du prix total, pour facturer le produit. ';
$_lang['commerce.module.user_price_type'] = 'Type de Prix: Utilisateur';
$_lang['commerce.module.user_price_type.description'] = 'Il donne la possibilite de donner un prix pour chaque produit pour quelques utilisateurs.';
$_lang['commerce.module.usergroup_price_type'] = 'Type de Prix: Groupe d\'utilisateurs';
$_lang['commerce.module.usergroup_price_type.description'] = 'Il donne la possibilite de specifier des prix de produits divers pour quelques utilisateurs. ';
