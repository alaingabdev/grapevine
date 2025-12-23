<?php

// Errors / messages for both frontend and manager
$_lang['commerce.error'] = 'Erreur';
$_lang['commerce.error_not_found'] = 'Pas trouvé';
$_lang['commerce.not_found'] = 'Page introuvable';
$_lang['commerce.not_found.text'] = 'Oups, la page demandée est introuvable. Veuillez utiliser la navigation ci-dessus pour trouver ce que vous recherchez.';
$_lang['commerce.permission_denied'] = 'Accès non autorisé';
$_lang['commerce.permission_denied.text'] = 'Désolé, mais vous n\'avez pas les permissions nécessaire pour accéder à "[[+request]]". Merci de demander à l\'administrateur du site les permissions complémentaires.';
$_lang['commerce.required_permission'] = 'Permission(s) requise(s)';
$_lang['commerce.order_not_found'] = 'La commande avec l’ID [[+id]] n’a pas pu être chargée. Elle n’existe peut-être pas, ou a peut-être été créée dans un mode différent (Test/Live), ce qui signifie que vous devez changer de mode pour la voir.';
$_lang['commerce.transaction_not_found'] = 'La transaction avec ID [[+id]] n\'a pas ete envoyee. Elle peut ne pas exister, ou bien elle a ete cree dans un mode different (Teste/Surligne), qui signifie qu\'il faudra convertir a la mode differente avent de pouvoir visualiser. ';
$_lang['commerce.product_not_found'] = 'Le produit avec l’ID [[+id]] n’a pas pu être chargé.';
$_lang['commerce.added_item_to_cart'] = 'L\'article [[+name]] a été ajouté à votre panier.';
$_lang['commerce.added_address_to_order'] = 'A [[+type]]  ajoute a votre ordre.';
$_lang['commerce.updated_order_address'] = 'A actualise votre[[+type]].';
$_lang['commerce.selected_shipping_method'] = 'Le mode de livraison de votre commande a été choisi.';
$_lang['commerce.error_selecting_shipping_method'] = 'Oups, quelque chose s\'est mal passé en sélectionnant le mode de livraison. S’il vous plaît essayer de nouveau.';
$_lang['commerce.could_not_find_product'] = 'Oups, impossible de trouver le produit demandé à ajouter à votre panier.';
$_lang['commerce.product_doesnt_exist'] = 'Aucun produit n’existe avec cet ID.';
$_lang['commerce.cart_empty'] = 'Merci d\'ajouter au moins un produit à votre panier avant de commander.';
$_lang['commerce.thank_you_message'] = 'Merci pour votre achat !';
$_lang['commerce.payment_received'] = 'Votre [[+name]] paiement a été reçu. Merci !';
$_lang['commerce.error_creating_transaction'] = 'Quelque chose s\'est mal déroulé lors de la création de votre [[+name]] transaction: [[+message]]';
$_lang['commerce.error_verifying_transaction'] = 'Impossible de trouver la transaction à vérifier. Si votre paiement a réussi, votre transaction devra être approuvée manuellement. S’il vous plaît contactez notre service clientèle. ';
$_lang['commerce.save_error_creating_transaction'] = 'Impossible d’initialiser la transaction. Veuillez réessayer ultérieurement ou utiliser une méthode différente.';
$_lang['commerce.payment_exception'] = 'Une erreur critique s’est produite en essayant de traiter votre paiement. S’il vous plaît essayez de nouveau ou utilisez un autre moyen de paiement.';
$_lang['commerce.error_loading_gateway'] = 'La passerelle de paiement demandée n’a pas pu être chargée.';
$_lang['commerce.error_loading_transaction'] = 'Le systeme n\'a pas pu trouver la transaction pour verifier. Si votre paiement a ete effectue, votre transaction devra etre approuve par ecrit. Veuilez contacter votre service client.';
$_lang['commerce.error_cancelling_transaction'] = 'Impossible de trouver la transaction à annuler. Il peut déjà qu\'elle soit déjà terminée ou annulée.';
$_lang['commerce.transaction_cancelled'] = 'La [[+method]] transaction a ete supprimee.';
$_lang['commerce.transaction_failed'] = 'La [[+method]] transaction n\'a pas ete conclue.';
$_lang['commerce.setting_not_found'] = 'Oups, le paramètre système qui était censé être mis à jour ne semble pas exister.';
$_lang['commerce.item_price_changed'] = 'Le prix du [[+name]] a change du [[+from]] a[[+to]].';
$_lang['commerce.error_code'] = 'Code d’erreur';
$_lang['commerce.error_data'] = 'Erreur de Donnees';
$_lang['commerce.redirectUrl'] = 'URL de paiement';
$_lang['commerce.redirectMethod'] = 'Envoyez Methode';
$_lang['commerce.redirectData'] = 'Envoyer les Donnees ';

// Generic validation
$_lang['commerce.validation.required'] = 'Ce champ est obligatoire.';
$_lang['commerce.validation.too_short'] = 'Cette valeur est trop courte.';
$_lang['commerce.validation.too_long'] = 'Cette valeur est trop longue.';
$_lang['commerce.validation.value_not_allowed'] = 'La valeur n’est pas autorisée.';
$_lang['commerce.validation.too_low'] = 'La valeur est tres basse.';
$_lang['commerce.validation.too_high'] = 'Cette valeur est tres haute.';
$_lang['commerce.validation.not_a_number'] = 'En attente d\'une valeur numerique';

// Order logs
$_lang['commerce.log.order_created'] = 'Objet de la commande créé à partir du panier';
$_lang['commerce.log.order_created_manually'] = 'Order object created manually from the admin dashboard';
$_lang['commerce.log.item_quantity_changed'] = '[[+name]] quantité changée de [[+quantity_before]] à [[+quantity_after]]';
$_lang['commerce.log.item_added'] = '[[+quantity]]x [[+nom]] a été ajouté au panier';
$_lang['commerce.log.item_removed'] = 'Élément supprimé [[+quantity]]x [[+name]] du panier';
$_lang['commerce.log.product_quantity_changed'] = 'Added a product which changed [[+name]] quantity from [[+quantity_before]] to [[+quantity_after]]';
$_lang['commerce.log.product_added'] = 'Added [[+quantity]]x [[+name]] as a product to cart';
$_lang['commerce.log.guest_checkout'] = 'Effectuer le paiement en tant qu\'invité';
$_lang['commerce.log.address_added'] = 'Ajoute [[+type]] a l\'ordre';
$_lang['commerce.log.address_modified'] = 'Modifie [[+type]]:[[+fields]]';
$_lang['commerce.log.shipping_method_added'] = 'Méthode d\'expédition fixée à [[+ nom]]';
$_lang['commerce.log.initiated_transaction'] = '[[+method_name]] transaction initiée avec ID [[+transaction]]';
$_lang['commerce.log.failed_transaction'] = '[[+method_name]] transaction #[[+transaction]] a échoué avec le message [[+message]]';
$_lang['commerce.log.cancelled_transaction'] = '[[+method_name]] transaction #[[+transaction]] marquée comme annulée';
$_lang['commerce.log.completed_transaction'] = 'Transaction[[+method_name]] complete[[+transaction]]';
$_lang['commerce.log.order_processing'] = 'Checkout terminé, commande marquée pour le traitement';
$_lang['commerce.log.order_completed'] = 'Commande marquée comme terminée';
$_lang['commerce.log.order_cancelled'] = 'Commande annulée';
$_lang['commerce.log.status_change'] = 'Statut de la commande passé de [[+old_status_name]] à [[+new_status_name]]';
$_lang['commerce.log.message_sent'] = '[[+type]] envoyé à [[+recipient]]';
