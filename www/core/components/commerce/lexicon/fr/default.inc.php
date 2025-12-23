<?php
// High level concepts/names
$_lang['commerce'] = 'Commerce';
$_lang['commerce.menu_desc'] = 'Gérer votre boutique en ligne, operée par Commerce.';

// Modes
$_lang['commerce.mode'] = 'Mode';
$_lang['commerce.mode.live'] = 'Mode Live';
$_lang['commerce.mode.test'] = 'Mode Test';
$_lang['commerce.mode.disabled'] = 'Mode désactivé';
$_lang['commerce.mode.disabled.message'] = 'Désolé, cette fonctionnalité est actuellement désactivée. S’il vous plaît revenez plus tard.';
$_lang['commerce.test'] = 'Test';
$_lang['commerce.test_mode'] = 'Mode Test';
$_lang['commerce.live'] = 'Live';
$_lang['commerce.ready_to_launch'] = 'Vous êtes prêt à passer en mode Live !';
$_lang['commerce.not_ready_to_launch'] = 'Il y a quelques petites choses à corriger avant de pouvoir configurer votre boutique en mode Live.';
$_lang['commerce.set_mode'] = 'Régler sur le Mode Test';
$_lang['commerce.set_to_test'] = 'Passer en Mode Test';
$_lang['commerce.set_to_test.success'] = 'Fait ! Commerce est réglé en mode Test. Notez qu’en mode test, vous ne pouvez pas voir ou exporter des données Live dans le tableau de bord.';
$_lang['commerce.set_to_live'] = 'Passer en mode Mode Live';
$_lang['commerce.set_to_live.success'] = 'Fait ! Commerce est en mode Live. Notez que vos données de Test ne sont plus visibles dans le tableau de bord ou les exportations. Passez en mode Test si vous avez besoin d’y accéder.';
$_lang['commerce.set_to_disabled'] = 'Désactiver la boutique';
$_lang['commerce.set_to_disabled.success'] = 'Fait ! Commerce est désormais désactivé. Cela signifie que le panier, le checkout et autres aspects tournés vers le client de la boutique ne sont plus disponibles jusqu\'à ce que vous repassiez en Test ou en Live.';

// Generic fields
$_lang['commerce.general'] = 'Général'; // used for tabs, overview/generic-style first tab usually
$_lang['commerce.properties'] = 'Propriétés';
$_lang['commerce.customer'] = 'Client';
$_lang['commerce.status'] = 'Statut';
$_lang['commerce.sku'] = 'SKU';
$_lang['commerce.name'] = 'Nom';
$_lang['commerce.description'] = 'Description';
$_lang['commerce.price'] = 'Prix';
$_lang['commerce.price_cents'] = 'Prix (en centimes)';
$_lang['commerce.price_percentage'] = 'Prix en pourcentage';
$_lang['commerce.price_type.simple'] = 'Prix';
$_lang['commerce.price_type.sale'] = 'Prix de vente';
$_lang['commerce.price_type.percentage_sale'] = 'Pourcentage du prix de vente';
$_lang['commerce.price_type.quantity'] = 'Prix de gros';
$_lang['commerce.price_type.user'] = 'Prix d\'Utilisateur';
$_lang['commerce.price_type.usergroup'] = 'Prix de Groupe d\'utilisateurs';
$_lang['commerce.price_type_field.amount'] = 'Prix';
$_lang['commerce.price_type_field.discount'] = 'Pourcentage de remise';
$_lang['commerce.price_type_field.from'] = 'À partir de';
$_lang['commerce.price_type_field.until'] = 'Expire le';
$_lang['commerce.price_type_field.min'] = 'Minimum';
$_lang['commerce.price_type_field.max'] = 'Maximum';
$_lang['commerce.price_type_field.user'] = 'Nom d\'Utilisateur';
$_lang['commerce.price_type_field.usergroup'] = 'Groupe d\'Utilisateurs';
$_lang['commerce.free'] = 'Gratuit';
$_lang['commerce.image'] = 'Image';
$_lang['commerce.image.description'] = 'L’image principale de ce produit, qui est montré dans la page de checkout. Les médias supplémentaires peuvent être ajoutés au catalogue.';
$_lang['commerce.image.select'] = 'Sélectionner'; // This opens the MODX browser
$_lang['commerce.image.url'] = 'Entrez l’URL'; // This prompts the user to enter an image url
$_lang['commerce.image.url.prompt'] = 'S’il vous plaît entrez (ou collez) l’URL de l’image que vous souhaitez utiliser. Cela peut être une image locale ou distante.'; // This prompts the user to enter an image url
$_lang['commerce.stock'] = 'En Stock';
$_lang['commerce.stock_infinite'] = 'Du Stock Infini?';
$_lang['commerce.stock_infinite.desc'] = 'Lors active, ce produit est toujours disponible est le management de stock es omis.';
$_lang['commerce.in_stock'] = '[[+num]] en stock';
$_lang['commerce.out_of_stock'] = 'rupture de stock';
$_lang['commerce.link'] = 'Lien'; // as in URL
$_lang['commerce.comment'] = 'Commentaire';
$_lang['commerce.barcode'] = 'Code-barres';
$_lang['commerce.total_sold'] = 'Total vendu';
$_lang['commerce.quantity'] = 'Quantité';
$_lang['commerce.subtotal'] = 'Sous-total';
$_lang['commerce.total_and_due'] = 'Total (Dû)';
$_lang['commerce.total_tax'] = 'Total des taxes';
$_lang['commerce.total_shipping'] = 'Total des frais d\'expédition';
$_lang['commerce.total'] = 'Total';
$_lang['commerce.taxes'] = 'Taxes';
$_lang['commerce.tax_included'] = 'Taxe (Incluse)';
$_lang['commerce.tax_detail_incl'] = '[[+percentage_formatted]] de [[+total_taxed_amount_formatted]]';
$_lang['commerce.tax_detail_excl'] = '[[+percentage_formatted]] sur [[+total_taxed_amount_formatted]]';
$_lang['commerce.billing'] = 'Facturation';
$_lang['commerce.shipping'] = 'Livraison';
$_lang['commerce.shipping_method'] = 'Mode de livraison';
$_lang['commerce.allowed_shipping_methods'] = 'Modes d’expéditions possibles';
$_lang['commerce.allowed_shipping_methods_desc'] = 'Choisissez cette methode de paiment, comme  methodes specifique, en la cochant dans la liste. Cette methode de paiement ne sera pas disponible pour d\'autres methodes d\'expedition lorsqu\' elle a ete secetionnee.  Laissez blanc pour y faire le paiement. ';
$_lang['commerce.total_before_tax'] = 'Total avant Taxes';
$_lang['commerce.before_tax'] = 'Avant les taxes';
$_lang['commerce.total_ex_tax'] = 'Total Hors Taxe';
$_lang['commerce.ex_tax'] = 'Hors taxe';
$_lang['commerce.total_due'] = 'Total Dû';
$_lang['commerce.total_quantity'] = 'Quantité totale';
$_lang['commerce.search_by_id'] = 'Rechercher par ID';
$_lang['commerce.search_by_sku'] = 'Trouver par SKU ou code-barres';
$_lang['commerce.search_by_name'] = 'Rechercher par nom';
$_lang['commerce.search_by_address'] = 'Trouver par client/adresse';
$_lang['commerce.search_by_delivery_type'] = 'Filtrer par Type de livraison';
$_lang['commerce.parent'] = 'Parent';
$_lang['commerce.active'] = 'Actif';
$_lang['commerce.active_currency'] = 'Activation pour facturer le produit';
$_lang['commerce.active_currency.description'] = 'Lors active, on peut facturer dans cette monnaie lors edition des produits.';
$_lang['commerce.inactive'] = 'Désactivé';
$_lang['commerce.used_for'] = 'Utilisé pour';
$_lang['commerce.orders_between'] = 'Permis pour les Commandes';
$_lang['commerce.and_up'] = 'et plus';
$_lang['commerce.up_to'] = 'jusqu\'a'; // e.g. "_up to_ 5 items in order", maximum
$_lang['commerce.on_specific_products'] = 'sur produits specifiques'; // used on discounts/coupons that only apply to specific products
$_lang['commerce.in_contexts'] = 'dans le contexte'; // followed by comma separated name of contexts
$_lang['commerce.minimum_order_total'] = 'Total Commande Min.';
$_lang['commerce.maximum_order_total'] = 'Total Commande Max.';
$_lang['commerce.minimum_order_items'] = 'Min. Ordre de Quantite des Produits';
$_lang['commerce.maximum_order_items'] = 'Ordre de Quantite Maximum des Produits';
$_lang['commerce.enabled_in'] = 'Activé dans';
$_lang['commerce.enabled_in_live'] = 'Activé en Mode Live';
$_lang['commerce.enabled_in_test'] = 'Activé en Mode Test';
$_lang['commerce.allowed_contexts'] = 'Permis en contextes';
$_lang['commerce.allowed_contexts.desc'] = 'Laissez blanc pour activer les contextes. Lors limiter au contexte \'\'mgr\'\', il n\'e sera disponible que de la Table des Contenus.';
$_lang['commerce.sortorder'] = 'Ordre';
$_lang['commerce.discount'] = 'Remise';
$_lang['commerce.discounts'] = 'Remises';
$_lang['commerce.method'] = 'Méthode';
$_lang['commerce.method_not_available'] = 'La Methode n\'est Pas Disponible';
$_lang['commerce.reference'] = 'Référence';
$_lang['commerce.reference_incr'] = 'Reference Augmentee';
$_lang['commerce.order_is_draft'] = 'Panier en attente'; // Shown when looking at the order grid for drafts that don't have a reference (order number) yet
$_lang['commerce.amount'] = 'Montant';
$_lang['commerce.fee'] = 'Frais';
$_lang['commerce.item'] = 'Article de la commande';
$_lang['commerce.items'] = 'Détail de la commande';
$_lang['commerce.items_in_order'] = 'ordre des produits';
$_lang['commerce.id'] = 'ID';
$_lang['commerce.order_id'] = 'Commande N°';
$_lang['commerce.customer_summary'] = 'Client';
$_lang['commerce.date'] = 'Date';
$_lang['commerce.created_on'] = 'Créé le';
$_lang['commerce.received_on'] = 'Reçue le';
$_lang['commerce.last_updated_on'] = 'Dernière mise à jour';
$_lang['commerce.created_by'] = 'Cree par';
$_lang['commerce.last_updated_by'] = 'Dernière mise à jour par';
$_lang['commerce.completed_on'] = 'Terminé le';
$_lang['commerce.availability'] = 'Disponibilité';
$_lang['commerce.user'] = 'Utilisateur';
$_lang['commerce.class_key'] = 'Type';
$_lang['commerce.class_key.description'] = 'Le choix du type permet de définir le comportement du produit. Certains types peuvent avoir des paramètres de configuration différents qui apparaîtront une fois que vous aurez sauvegardé et que le formulaire aura été rechargé.';
$_lang['commerce.object_saved'] = 'Enregistré!';
$_lang['commerce.object_deleted'] = 'Enregistrement supprimé !';
$_lang['commerce.object_error_saving'] = 'Impossible d\'enregistrer l\'objet. Des informations supplémentaires sont disponibles dans les Logs d\'erreurs MODX.';
$_lang['commerce.object_error_deleting'] = 'Impossible de supprimer l\'enregistrement. Des informations supplémentaires sont disponibles dans les Logs d\'erreurs MODX.';
$_lang['commerce.module_error'] = 'Erreur du module';
$_lang['commerce.module_error.desc'] = '<p><b><i class="red icon icon-warning" aria-label="Warning"></i> Important: La derniere fois que ce module a ete installe, il a cause une erreur.</b> Cela veut dire que le module n\'est pas compatible avec la version courante du Commerce, ou qu\'il n\'est pas enregistre correctement. Il peut avoir une bogue aussi. Il se peut que le module ne soit pas compatible avec la version du Commerce installee, ou il a une erreur. A cause de l\'erreur, le module ne peut pas peut etre functioner  comme il est attendu.</p>
';
$_lang['commerce.close'] = 'Fermer'; // used for buttons to close modal windows
$_lang['commerce.save'] = 'Enregistrer'; // used for buttons to submit forms or modal windows
$_lang['commerce.delete'] = 'Supprimer'; // used for the submit button on delete forms
$_lang['commerce.delete_hard_message'] = 'Ceci va eliminer l\'enregistrement de Votre base de donnees. Il ne peut pas etre corrige. ';
$_lang['commerce.delete_soft_message'] = 'Ceci archivera l\'enregistrement. Cela signifie qu\'il sera toujours disponible à des fins de reporting et d\'historique, mais qu\'il ne sera plus visible dans le tableau de bord. Il ne peut pas être restauré à partir du tableau de bord.';
$_lang['commerce.none_yet'] = 'Aucun résultat pour l\'instant.'; // Shown when there are no results. For example in the statuses grid if there are no status changes assigned to a status yet.
$_lang['commerce.removed'] = 'Enlevé';
$_lang['commerce.removed_on'] = 'Enlevé le';
$_lang['commerce.removed_by'] = 'Enlevé par';
$_lang['commerce.item_not_found'] = 'L\'article demandé n\'a pas pu être trouvé.';
$_lang['commerce.email_note'] = 'Note d\'e-mail';
$_lang['commerce.shown_to_customer'] = 'Ceci est montre au client, pendant le controle final. (\'checkout\').';
$_lang['commerce.sent_in_email'] = 'Ceci est inclu a l\'email envoye au client apres avoir complete son ordre, et peut inclure des instructions sur des methodes specifiques ou messages de remerciement. Il travaille comme un modele Twig, ayant acces a tous les ordres d\'information.  ';
$_lang['commerce.percentage_description'] = 'Taux pourcent a 4 decimaux au maximum. (ex. taux 2.5 pour un frais de 2,5%)';
$_lang['commerce.paid'] = 'Payé';
$_lang['commerce.unpaid'] = 'En attente de paiement';
$_lang['commerce.pending'] = 'En attente';
$_lang['commerce.pending_refund'] = 'En attente de remboursement';
$_lang['commerce.is_expected_address'] = 'Celle ci est une adresse non confirmee, base sur le pays d\'expedition, ou  ordres passes. Elle peut etre incorrecte. ';
$_lang['commerce.no_address_yet'] = 'Pas d\'information client disponible en ce moment. ';
$_lang['commerce.order_details'] = 'Détails de la commande';
$_lang['commerce.context'] = 'Contexte';
$_lang['commerce.view_calculation'] = 'Voir le calcul';
$_lang['commerce.shipment_empty'] = 'Pas d\'ordres de produits pour cette expedition. ';
$_lang['commerce.translation_placeholder'] = 'Enter your ([[+lang]]) translation here...';

// Generic grid
$_lang['commerce.grid.no_results'] = 'Aucun résultat trouvé.';
$_lang['commerce.grid.no_results.orders'] = 'Aucune commande trouvée. Essayez la recherche de termes différents ou un filtrage sur un statut différent.';
$_lang['commerce.limit'] = 'Limite';
$_lang['commerce.actions'] = 'Actions'; // Shown as a menu button on grids
$_lang['commerce.page'] = 'Page';
$_lang['commerce.apply_filter'] = 'Appliquer le filtre';
$_lang['commerce.sort_by'] = 'Cliquer pour trier par [[+name]]';
$_lang['commerce.sort_asc'] = 'Trier les résultats par ordre croissant';
$_lang['commerce.sort_desc'] = 'Trier les résultats par ordre décroissant';

// Order-related actions / menus
$_lang['commerce.orders'] = 'Commandes';
$_lang['commerce.order_header'] = 'Commande #[[+id]]';
$_lang['commerce.order_header_ref'] = 'Commande [[+reference]]';
$_lang['commerce.order.view_details'] = 'Voir les détails';
$_lang['commerce.order.quick_view_details'] = 'Vue rapide des détails';
$_lang['commerce.order.item_count'] = '[[+quantity]] &nbsp; éléments';
$_lang['commerce.order.plus_x_items'] = 'Plus [[+quantity]] autres articles'; // Used in the dashboard when not all items are shown in the summary
$_lang['commerce.order.overview'] = 'Vue d’ensemble';
$_lang['commerce.order.messages'] = 'Messages';
$_lang['commerce.order.messages_title'] = 'Messages pour la commande #[[+id]]';
$_lang['commerce.order.send_message'] = 'Envoyer le Message';
$_lang['commerce.order.edit_message'] = 'Modifier le Message';
$_lang['commerce.order_summary'] = 'Résumé de la commande';
$_lang['commerce.order'] = 'Commande';
$_lang['commerce.order.create'] = 'Create Order';
$_lang['commerce.order.create.status.description'] = 'Select a status for the order. Orders can only be created with a status in the Draft state.';
$_lang['commerce.order.create.currency.description'] = 'Select a currency for the order. If the preferred currency isn\'t listed, ensure it\'s "Enabled for product pricing" in the configuration tab.';
$_lang['commerce.order.create.user.description'] = 'Select a user to be the customer for the order.';

$_lang['commerce.order_date'] = 'Date de commande';
$_lang['commerce.order_title'] = 'Commande #[[+id]]';
$_lang['commerce.status_updated_on'] = 'Statut mis à jour le';
$_lang['commerce.status_updated_by'] = 'Statut mis à jour par';
$_lang['commerce.menu.orders_draft'] = 'Brouillon';
$_lang['commerce.menu.orders_processing'] = 'En cours';
$_lang['commerce.menu.orders_completed'] = 'Terminé';
$_lang['commerce.menu.orders_cancelled'] = 'Annulé';
$_lang['commerce.menu.orders_unknown'] = 'Inconnu';

// Order logs
$_lang['commerce.order.log'] = 'Journal';
$_lang['commerce.order.log_title'] = 'Journal pour la commande #[[+id]]';
$_lang['commerce.log.public'] = 'Public ?';
$_lang['commerce.log.message'] = 'Message du journal';
$_lang['commerce.log.action_by'] = 'Action par';

// Order messages
$_lang['commerce.recipient'] = 'Destinataire';
$_lang['commerce.recipient.description'] = 'À qui envoyer le courriel. Les destinataires multiples sont pris en charge en séparant les adresses électroniques par une virgule. Lorsque vous laissez ce champ vide, il utilisera le courriel fourni sur l\'adresse de facturation du client.';
$_lang['commerce.bcc'] = 'BCC';
$_lang['commerce.bcc.description'] = 'Adresses e-mail supplémentaires pour recevoir une copie vierge de l\'e-mail. Les destinataires multiples sont pris en charge en séparant les adresses électroniques par une virgule.';
$_lang['commerce.from'] = 'De';
$_lang['commerce.sent'] = 'Envoyé';
$_lang['commerce.message_key'] = 'Message Key';
$_lang['commerce.message_key.description'] = 'Optional: Set a unique key here for this type of message. This allows modules that modify emails to recognise which is being sent.';
$_lang['commerce.attach_invoice'] = 'Attacher la facture';
$_lang['commerce.attach_invoice.description'] = 'Lors active, une facture electronique (PDF) sera creee, et une autre facture a ete creee aussi *avant* ce message, ou la facture  sera attachee. ';
$_lang['commerce.send_async'] = 'Send Asynchronously';
$_lang['commerce.send_async.description'] = 'When enabled, the email will be sent through the Commerce Scheduler in a separate background process. This is recommended for emails triggered by the checkout to avoid a performance penalty. Because the scheduler (cron job) only triggers once a minute, it will take up to a minute longer for emails to arrive when sent. When disabled, or if the scheduler is not configured properly, emails will still be sent synchronously.';
$_lang['commerce.message_was_sent'] = 'Message envoyé !';
$_lang['commerce.message_error_sending'] = 'Il y a eu une erreur en envoyant le message. Veuillez consulter votre journal des erreurs pour plus de détails.';
$_lang['commerce.message_not_found'] = 'Le message est introuvable ou a été déjà envoyé.';
$_lang['commerce.content'] = 'Contenu';
$_lang['commerce.content_description'] = 'Le modele Twig est utiliser pour creer du contenu. Veuillez referer aux documents pour des informations detallees, aux donnees disponibles et structures. Pour inclure des modeles a partir d\'un fichier, utilisez l\'extention des tags (\'des etiquettes\') comme ca: [% extension \'\'path/to/template.twig \'\'%}';
$_lang['commerce.create_message'] = 'Créer un Message';
$_lang['commerce.view_message_content'] = 'Afficher le Message';
$_lang['commerce.message_not_sent'] = '<em>Non envoyé.</em>';
$_lang['commerce.message.send_now'] = 'Envoyer le message tout de suite';
$_lang['commerce.message.send_now.description'] = 'Décochez cette case pour stocker le message sous forme de brouillon, afin qu\'il puisse être envoyé manuellement à une date ultérieure.';
$_lang['commerce.email.subject'] = 'Sujet';
$_lang['commerce.email.settings'] = 'Paramètres de Messagerie';
$_lang['commerce.email.settings_description'] = 'Lorsque l\'action de changement d\'état est exécutée, un nouveau message électronique sera programmé et envoyé par l\'intermédiaire des messages de commande. <a href="https://docs.modmore.com/en/Commerce/v1/Statuses/Email_Action.html" target="_blank">En savoir plus sur l\'action par courriel </a>';
$_lang['commerce.comOrderEmailMessage'] = 'Message électronique';
$_lang['commerce.send_comOrderEmailMessage'] = 'Créer un Message électronique';
$_lang['commerce.comOrderInternalMessage'] = 'Note interne';
$_lang['commerce.send_comOrderInternalMessage'] = 'Créer une Note interne';
$_lang['commerce.email.order_rcvd.header'] = 'Merci de votre achat !';
$_lang['commerce.email.order_rcvd.subject'] = 'Merci pour votre ordre a [[+name]] (Order [[+id]])
';
$_lang['commerce.email.order_rcvd.preheader'] = 'Nous avons recu votre ordre a [[+name]] avec reference [[+id]].
';
$_lang['commerce.email.order_rcvd.hello'] = 'Bonjour [[+name]],';
$_lang['commerce.email.order_rcvd.received'] = 'Nous avons recu votre ordre a [[+name]] avec reference <b>[[+id]]</b>. Un sommaire de otre ordre est inclu ci dessous. 
';
$_lang['commerce.email.order_rcvd.footnote'] = 'Lorsque votre commande est en route, nous vous enverrons un email.';

$_lang['commerce.email.order_rcvdmerch.header'] = 'Nouvelle commande #[[+id]] par [[+name]]';
$_lang['commerce.email.order_rcvdmerch.subject'] = 'Nouvele commande #[[+id]] sur [[+site_name]] par [[+name]]';
$_lang['commerce.email.order_rcvdmerch.preheader'] = 'Nouvelle commande reçue de [[+name]] sur [[+site_name]].';
$_lang['commerce.email.order_rcvdmerch.received'] = '[[+name]] a passé une nouvelle commande sur [[+site_name]] pour un total de [[+total]]. Les détails de la commande sont inclus ci-dessous.';
$_lang['commerce.email.order_rcvdmerch.view_order_in_manager'] = 'Voir & gérer cette commande dans votre tableau de bord.';

$_lang['commerce.email.order_created.header'] = 'A new order has been created for you.';
$_lang['commerce.email.order_created.subject'] = 'New Order Created - Confirmation and Payment Requested';
$_lang['commerce.email.order_created.preheader'] = 'New Order Created - Payment Requested';
$_lang['commerce.email.order_created.hello'] = 'Hi [[+name]],';
$_lang['commerce.email.order_created.request_payment'] = 'The order details are included below. After confirming that everything is correct, you can <a href="[[+payment_url]]" target="_blank" rel="noopener">pay for the order</a>.';

$_lang['commerce.email.shipping.subject'] = 'Votre commande chez [[+name]] est en route ! (#[[+id]])';
$_lang['commerce.email.shipping.preheader'] = 'Votre commande chez [[+name]] a été préparée et est prête à être expédiée.';
$_lang['commerce.email.shipping.header'] = 'Votre commande est en route !';
$_lang['commerce.email.shipping.hello'] = 'Bonjour [[+name]],';
$_lang['commerce.email.shipping.onitsway'] = 'Votre commande <b>#[[+id]]</b> est en route ! Nous l\'avons emballée et allons la remettre au livreur dans peu de temps.';
$_lang['commerce.email.shipping.tracking_reference'] = 'Traceant reference: [[+reference]]
';
$_lang['commerce.email.shipping.tracking_link'] = 'Tracez votre ordre';
$_lang['commerce.email.shipping.footnote'] = 'Si vous n\'êtes pas satisfait de votre achat, veuillez contacter notre service clientèle afin que nous puissions remédier à cela.';

$_lang['commerce.send_comOrderTemplatedEmailMessage'] = 'Creez un Message de Courriel Electronique Formatte';
$_lang['commerce.comOrderTemplatedEmailMessage'] = 'Message de Courriel Electronique Formatte';
$_lang['commerce.templatedmessage.content_description'] = 'Le contenu de cette email. Ca sera inclu automatiquement dans votre modele email. Les espaces et liens y seront convertis automatiquement.';
$_lang['commerce.templatedmessage.markdown'] = 'Utilisant Markdown';
$_lang['commerce.templatedmessage.markdown_tips'] = '<p>For advanced formatting, you may use Markdown syntax in the message content. Markdown lets you use special characters to apply formatting.</p>
<ul class="c ui list">
    <li>For <em>italic text</em>, wrap the text with underscores: <code>_my text_</code></li>
    <li>For <b>bold text</b>, wrap the text with asterix: <code>*bold text*</code></li>
    <li>For <a href="#">links</a>, you can either include the link which is automatically made clickable, or you can use the advanced syntax to set the link text: <code style="white-space: nowrap">[link text](https://page.to/link/to)</code></li>
</ul>
<p><a href="https://www.markdownguide.org/basic-syntax/" target="_blank" rel="noopener">Learn more about Markdown syntax</a></p>';

// Products
$_lang['commerce.product'] = 'Produit';
$_lang['commerce.product_title'] = 'Produit [[+sku]]';
$_lang['commerce.product.order_items'] = 'Commandes comprenant ce Produit';
$_lang['commerce.product.overview'] = 'Vue d’ensemble';
$_lang['commerce.products'] = 'Produits';
$_lang['commerce.all_products'] = 'Tous les produits';
$_lang['commerce.bundle_products'] = 'Pack';
$_lang['commerce.product_summary'] = 'Résumé du Produit';
$_lang['commerce.target'] = 'Objectif';
$_lang['commerce.orderitem.add'] = 'Ajouter un article';
$_lang['commerce.orderitem.edit'] = 'Editez Article d\'Ordre';
$_lang['commerce.orderitem.delete'] = 'Supprimer un article de la commande';
$_lang['commerce.orderitem.unlink_warning'] = 'Unlinking Product';
$_lang['commerce.orderitem.unlink_warning_desc'] = 'This order item is currently linked to a product. Editing this form directly will unlink it.';
$_lang['commerce.product.add'] = 'Ajouter un Produit';
$_lang['commerce.product.edit'] = 'Modifier le Produit';
$_lang['commerce.product.update'] = 'Update Product';
$_lang['commerce.product.duplicate'] = 'Dupliquer le produit';
$_lang['commerce.product.duplicate_failed'] = 'Une erreur s\'est produite en essayant de dupliquer le produit original.';
$_lang['commerce.product.view_details'] = 'Voir les Détails du Produit';
$_lang['commerce.product.view'] = 'Voir le Produit';
$_lang['commerce.product.select'] = 'Sélectionner le Produit';
$_lang['commerce.product.edit_in_catalog'] = 'Modifier dans le catalogue';
$_lang['commerce.product.sold_count'] = '[[+quantity]][[+quantity]]articles';
$_lang['commerce.product.delete'] = 'Supprimer le Produit';
$_lang['commerce.product.delete_named'] = 'Eliminez Produit[[+name]][[+sku]][[+id]]';
$_lang['commerce.product.not_found'] = 'Le produit demande n\'a pas ete trouve.';
$_lang['commerce.resourceproduct.target'] = 'ID de la Ressource';
$_lang['commerce.resourceproduct.target_desc'] = 'Le ID de l\'objet de Ressource dont le produit va recuperer son information. Le produit SKU, Nom, Description et Prix seront recupere automatiquement lorsque le produit sera ajoute au panier, ou le fichier du produit enregistre va etre sauve.';
$_lang['commerce.comProduct'] = 'Produit';
$_lang['commerce.add_comProduct'] = 'Ajouter un Produit';
$_lang['commerce.comResourceProduct'] = 'Ressource Produit';
$_lang['commerce.add_comResourceProduct'] = 'Ajouter une ressource Produit';
$_lang['commerce.comProductBundle'] = 'Pack Produit';
$_lang['commerce.add_comProductBundle'] = 'Ajouter un Pack Produit';
$_lang['commerce.comProductMatrixProduct'] = 'Produit dans une Matrice de Produits';

// Dashboard
$_lang['commerce.dashboard'] = 'Tableau de bord';
$_lang['commerce.last_5_orders'] = 'Dernière 5 commandes';
$_lang['commerce.top_5_products'] = 'Top 5 produits';

// Payment methods
$_lang['commerce.payment_method'] = 'Mode de paiement';
$_lang['commerce.add_payment_method'] = 'Ajoutez un mode de paiement';
$_lang['commerce.new_payment_method'] = 'Nouveau mode de paiement';
$_lang['commerce.edit_payment_method'] = 'Modifier le mode de paiement';
$_lang['commerce.delete_payment_method'] = 'Supprimer le mode de paiement';
$_lang['commerce.delete_payment_method_named'] = 'Supprimer le mode de paiement "[[+name]]" (#[[+id]])';
$_lang['commerce.comPaymentMethod'] = 'Mode de paiement standard';
$_lang['commerce.gateway'] = 'Passerelle';
$_lang['commerce.paid_with'] = 'Paye par';
$_lang['commerce.class'] = 'Classe';

// Statuses
$_lang['commerce.color'] = 'Couleur';
$_lang['commerce.add_status'] = 'Ajouter un statut';
$_lang['commerce.edit_status'] = 'Modifier l\'état';
$_lang['commerce.new_status'] = 'Nouveau statut';
$_lang['commerce.delete_status'] = 'Supprimer l\'état';
$_lang['commerce.delete_status_named'] = 'Supprimer l\'état "[[+name]]" (#[[+id]])';
$_lang['commerce.state'] = 'Etat d\'Ordre';
$_lang['commerce.state_new'] = 'Brouillon';
$_lang['commerce.state_draft'] = 'Brouillon';
$_lang['commerce.state_processing'] = 'En cours...';
$_lang['commerce.state_completed'] = 'Terminé';
$_lang['commerce.state_cancelled'] = 'Annulé';
$_lang['commerce.state_refunded'] = 'Remboursé';
$_lang['commerce.status_label'] = 'Etiquette de l\'Etat (du Statut)';
$_lang['commerce.status_set_default_draft'] = 'Définir comme nouveau statut de la commande';
$_lang['commerce.status_set_default_draft.wrong_state'] = 'Le statut fourni n\'est pas défini comme état de brouillon.';
$_lang['commerce.status_set_default_draft.updated'] = 'Statut <b>[[+status]]</b> est maintenant défini comme statut de brouillon par défaut. Les nouvelles commandes créées lors du checkout conserveront ce statut jusqu\'à ce que le paiement soit reçu.';
$_lang['commerce.status_is_default_draft'] = 'Utilise pour des ordres de nouveaux clients';
$_lang['commerce.status_change_is_paid_default'] = 'Il sera procede lorsque un client aura complete un ordre';
$_lang['commerce.set_paid_change'] = 'Utilisez quand un client complete un ordre';
$_lang['commerce.set_paid_change.wrong_source'] = 'N\'a pas pu installer l\'etat de changement d\'ordres pays, car l\'origine de l\'etat change qui a ete fourni n\'est pas du nouvel etat d\'ordre. ';
$_lang['commerce.set_paid_change.updated'] = 'L\' etat paye par defaut a ete actualise au<b>[[+change]][[+change]]. Quand de nouveaux ordres seront payes, cet etat y sera actualise.';
// Status
$_lang['commerce.status_not_found'] = 'Statut introuvable.';
$_lang['commerce.status.name_description'] = 'Nom indiqué dans le tableau de bord marchand et au client.';
$_lang['commerce.status.color_description'] = 'La couleur de ce statut s’affichera comme dans le tableau de bord marchand. Spécifier un code de couleur hexadécimal, par exemple #DDD ou #ff9900.';
$_lang['commerce.status.color_error'] = 'La couleur doit être au format hexadécimal.';
$_lang['commerce.status.state_description'] = 'L\' etat determine le type d\'ordre, qui affecte normalement tous les changements possibles qui y peuvent etre performes. Le status de la plupart de ces ordres doit etre en Proces ou Complete. ';
// Status Change
$_lang['commerce.statuschange'] = 'Changement de statut';
$_lang['commerce.statuschanges'] = 'Changements de statut';
$_lang['commerce.change_not_found'] = 'Changement de statut introuvable.';
$_lang['commerce.change_status'] = 'Changement de statut : ';
$_lang['commerce.status_changed'] = 'L\'etat de l\'ordre a ete actualise de [[+from]] a [[+to]].';
$_lang['commerce.status_not_changed_error'] = 'U oh, il y a eu une erreur lors changement de l\'etat d\'ordre.';
$_lang['commerce.statuschange.notavailable'] = 'L\'etat demande pour actualisation n\'a pas ete trouve, ou n\'est pas disponible pour cet ordre. L\'etat de l\'ordre avant ete peut etre deja actualise. ';
$_lang['commerce.status.add_change'] = 'Ajouter un changement de statut';
$_lang['commerce.statuschange.manage'] = 'Changement de l\'Etat et Actions';
$_lang['commerce.statuschange.edit'] = 'Modifier le changement de statut';
$_lang['commerce.statuschange.delete'] = 'Eliminez l\'Etat de Changement ';
$_lang['commerce.delete_statuschange_named'] = 'Eliminez le Changement d\'Etat [[+name]] #[[+id]]';
$_lang['commerce.status.add_change_title'] = 'Ajouter le changement de statut depuis [[+source]]';
$_lang['commerce.statuschange.name_description'] = 'Le nom est indiqué dans le tableau de bord marchand lorsque vous affichez une commande qui est dans le statut de la source.';
$_lang['commerce.statuschange.target'] = 'Etat Cible';
$_lang['commerce.statuschange.target_description'] = 'Lorsque l\'etat a change et ses actions ont ete executees, voici l\'etat ou l\'ordre sera place.';
$_lang['commerce.statuschange.source'] = 'Etat Source';
$_lang['commerce.statuschange.source_description'] = 'L\' etat initial d\'ou vous pouvez activer son changement. ';
$_lang['commerce.statuschangeaction'] = 'Action de changement de statut';
$_lang['commerce.statuschangeactions'] = 'Actions de changement de statut';
$_lang['commerce.statuschangeaction.add'] = 'Ajoutez une action de changement de statut';
$_lang['commerce.statuschangeaction.edit'] = 'Modifier l\'action de changement de statut';
$_lang['commerce.statuschangeaction.delete'] = 'Supprimez l\'Action de Changement d\'Etat';
$_lang['commerce.delete_statuschangeaction_named'] = 'Supprimez l\'Action de Changement d\'Etat [[+name]] # [[+id]]';
$_lang['commerce.comStatusChangeActionEmail'] = 'Envoyer un Email';
$_lang['commerce.add_comStatusChangeActionEmail'] = 'Envoyer un Email';
$_lang['commerce.comStatusChangeActionEvent'] = 'Activer l\'Evenement';
$_lang['commerce.event_name'] = 'Nom d\'Evenement';
$_lang['commerce.event_name.description'] = 'Les fiches representees (les constantes ne sont pas inclues) pour activer l\'evenement. Ca doit etre absolument unique et ne doit PAS etre un evenement special pour s\'assurer que les modules travaillent comme il faut.';
$_lang['commerce.add_comStatusChangeActionEvent'] = 'Ajouter Evenement Active';
$_lang['commerce.comStatusChangeActionInvoice'] = 'Créer une facture PDF';
$_lang['commerce.add_comStatusChangeActionInvoice'] = 'Créer une facture PDF';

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
$_lang['commerce.tax'] = 'Taxe';
$_lang['commerce.vat'] = 'TVA';
$_lang['commerce.tax_collected'] = 'Taxe perçue';
$_lang['commerce.tax_rate'] = 'Taux de la taxe';
$_lang['commerce.tax_rate_key'] = 'Clé de taux';
$_lang['commerce.tax_rate_percentage'] = 'Pourcentage';
$_lang['commerce.tax_rates'] = 'Taux de taxe';
$_lang['commerce.tax_rates_intro'] = 'Les modules ont contribue d\'abord a la creation des Taux d\'Impots differents a Commerce. Ils vont creer leurs propres taux des taxes et les appliquer. Cette part est une maniere pour voir les taux des taxes et leurs cles internes. ';
$_lang['commerce.add_tax_rate'] = 'Ajouter un taux de Taxe';
$_lang['commerce.edit_tax_rate'] = 'Modifier le taux de Taxe';
$_lang['commerce.taxed_amount'] = 'Montant taxé'; // The amount that the tax was calculated over, i.e. the base amount
$_lang['commerce.tax_amount'] = 'Montant de la taxe'; // The amount of tax collected
$_lang['commerce.percentage'] = 'Pourcentage';
$_lang['commerce.is_inclusive'] = 'Taxes comprises'; // Boolean yes/no if the tax was added on top of the base amount, or if it was calculated as a part of it

$_lang['commerce.tax_group'] = 'Groupe de Taxe'; // Tax groups are a type of tax category. They are assigned to a product, and contain Tax Rules that dynamically determine the tax rate to be charged.
$_lang['commerce.tax_groups'] = 'Groupes de Taxe';
$_lang['commerce.number_of_rules'] = '# des règles'; // the count of tax rules assigned to a tax group
$_lang['commerce.add_tax_group'] = 'Ajouter un groupe de Taxes';
$_lang['commerce.edit_tax_group'] = 'Modifier le groupe de Taxes';
$_lang['commerce.delete_tax_group'] = 'Supprimez Groupe de Taxes';
$_lang['commerce.delete_tax_group_named'] = 'Supprimez Groupe de Taxes [[+name]][[+id]]';
$_lang['commerce.set_default_tax_group'] = 'Installer comme groupe de taxes par defaut';
$_lang['commerce.set_default_tax_group.updated'] = 'Le groupe de taxes defaut a ete mis a [[+tax_group]]';
$_lang['commerce.tax_group_not_found'] = 'Le Group de Taxes sollicite n\'a pas ete trouve. ';
$_lang['commerce.manage_tax_rules'] = 'Gérer les règles de Taxe';
$_lang['commerce.tax_rules'] = 'Règles de Taxe';
$_lang['commerce.priority'] = 'Priorité';
$_lang['commerce.condition'] = 'Condition';
$_lang['commerce.condition_field'] = 'Nom du champ';
$_lang['commerce.condition_value'] = 'Valeur';
$_lang['commerce.conditions'] = 'Condition';
$_lang['commerce.conditions.desc'] = 'The conditions for this rule to be used. All listed conditions must be true, or the next rule will be used instead. For the field name, you can optionally prefix with "shipping_address.", "billing_address.", or "order." to target specific data. You can also target custom properties with a "properties." prefix, and combine them like "shipping_address.properties.". Custom order fields can be accessed with a "order_field." prefix. Without any prefixes, the condition will first check for a matching field in the order, then the billing address, and finally the expected address.';
$_lang['commerce.rate_provider'] = 'Fournisseur de taux'; // The Rate Provider is an entity that handles determining the actual tax rate. Each rule in a group is assigned to a tax provider, such as EU VAT, TaxJar or Manual. While the tax rules determine when a rate provider is called (and with what options), the rate provider is the place where the actual tax percentage is determined.
$_lang['commerce.rate_provider_options'] = 'Options du fournisseur de taux';
$_lang['commerce.rate_provider.manual'] = 'Taux de Taxe manuel';
$_lang['commerce.rate_provider.euvat'] = 'Taux de TVA pour l\'UE';
$_lang['commerce.rate_provider.taxjar'] = 'Taxe de vente aux États-Unis (via TaxJar)';
$_lang['commerce.add_tax_rule'] = 'Ajouter la règle de Taxe';
$_lang['commerce.edit_tax_rule'] = 'Modifier la règle de Taxe';
$_lang['commerce.delete_tax_rule'] = 'Supprimez Regle d\'Impots';
$_lang['commerce.delete_tax_rule_named'] = 'Supprimez Regle d\'Impots #[[+id]]';

$_lang['commerce.condition.always'] = 'Toujours';
$_lang['commerce.condition.never'] = 'Jamais';
$_lang['commerce.condition.equals'] = 'est égal à';
$_lang['commerce.condition.not_equals'] = 'n\'est pas égal à';
$_lang['commerce.condition.in'] = 'est dans';
$_lang['commerce.condition.not_in'] = 'n’est pas dans';
$_lang['commerce.condition.empty'] = 'est vide';
$_lang['commerce.condition.not_empty'] = 'n’est pas vide';
$_lang['commerce.condition.greater_than'] = 'est supérieur à';
$_lang['commerce.condition.less_than'] = 'est inférieur à';
$_lang['commerce.condition.in_european_union'] = 'est dans l’Union Européenne';
$_lang['commerce.condition.not_in_european_union'] = 'n’est pas dans l’Union Européenne';

// Transactions
$_lang['commerce.manual_transaction'] = 'Transaction manuelle';
$_lang['commerce.add_manual_transaction'] = 'Ajoutez Transaction Manuelle';
$_lang['commerce.add_manual_transaction.description'] = 'Quand vous creez una transaction manuelle, Commerce ne va pas transferer de l\'argent automatiquement. Utilisez ceci si vous avez rembourse (une part) de l\'ordre. Le status (l\'etat) de l\'ordre ne sera pas change automatiquement. L\'etat de paiement de l\'ordre (remboursement, du, paye ou non-paye) y sera actualise apres la creation ou actualisation des transactions. ';
$_lang['commerce.edit_transaction'] = 'Editer transaction';
$_lang['commerce.transaction'] = 'Transaction';
$_lang['commerce.transactions'] = 'Transactions';
$_lang['commerce.transaction_status.0'] = 'Inconnu';
$_lang['commerce.transaction_status.1'] = 'A échoué';
$_lang['commerce.transaction_status.2'] = 'Annulé';
$_lang['commerce.transaction_status.3'] = 'Nouveau';
$_lang['commerce.transaction_status.4'] = 'En cours';
$_lang['commerce.transaction_status.5'] = 'Terminé';
$_lang['commerce.transaction_description'] = 'Commande [[+order]] à [[+site_name]]';
$_lang['commerce.transaction_fee'] = 'Frais de transaction';
$_lang['commerce.view_transaction'] = 'Voir les détails de la transaction';
$_lang['commerce.view_transaction_log'] = 'Voir la transaction effectuee';
$_lang['commerce.transaction_gateway_information'] = 'Details de Methode de Paiement';
$_lang['commerce.transactionlog.source'] = 'Source';
$_lang['commerce.transactionlog.source_checkout'] = 'Checkout, Controle, Verification';
$_lang['commerce.transactionlog.source_webhook'] = 'Webhook';
$_lang['commerce.transactionlog.source_gateway'] = 'Portail';
$_lang['commerce.transactionlog.source_internal'] = 'Interne';
$_lang['commerce.transactionlog.source_dashboard'] = 'Tableau de Contenus';

// Menus
$_lang['commerce.menu.configuration'] = 'Configuration';
$_lang['commerce.menu.configuration_general'] = 'Général';
$_lang['commerce.menu.configuration_statuses'] = 'Statuts';
$_lang['commerce.menu.configuration_payment_methods'] = 'Modes de paiement';
$_lang['commerce.menu.configuration_shipping_methods'] = 'Modes d’expédition';
$_lang['commerce.menu.configuration_modules'] = 'Modules';
$_lang['commerce.menu.about'] = 'À propos de Commerce';
$_lang['commerce.menu.data_sharing'] = 'Envoyer des Donnees';
$_lang['commerce.data_sharing.information'] = '<p>Afin de comprendre comment Commerce est utilise, (des donnees techniques) doivent etre collectionees de votre magazin surligne et envoyees a modmore. Vous pouvez choisir le nombre de donnees  (ou peu de) donnees seront collectionees en fonction du <b>commerce.data_consent</b> system setting.</p>
<p>Les donnees collectionees sont associees avec la license, en facilitant le groupe de modmore d\'identifier la fonction utilisee par vous. Cette information sert a aider les clientss, et  trouver aussi les clients qui utilisent des fonctions specifiques. Nous ne gardons que les dernieres donnees, en y calculant les valeurs proprement.  (ex. le modele. "ModuleFoo est utilise au module X des Y sites web.).</p>
 <p>Les donnees pre-site sont traitees en confidence,  pendant que les donnees ajoutees qu\'on ne peut pas identifier doivent etre envoyees. Par exemple, si l\'on envoie les nombres des comptes, qui sont utilises pour informer les clients que, "Commerce a procede [total-sum-of-all-sites] le nombre total d\'ordres ce mois.". Mais on ne va pas dire "Le nombre X d\'ordres total a ete procede ce [your-total-orders] mois ", sauf si vous nous donnez la permission directement de faire ca par ecrit. </p>
<p><b>Le niveau des donnees  consenti a ete  defini a [[+level]]</b>. La valeur defaut en est 10.</p>
<p>Aux niveaux suivants les donnees referees ont ete collectionees:</p>



<ul class="c ui list">
    <li> Le niveau accorde et mode de fonction du maagzin sont toujours collectiones..</li>
    <li>Au niveau 3+, configuration principale, telle que theme, calculation des taxes_options de paiement, et monnaies</li>

    <li>Au niveau 5+, le nom/type des modules actives, la fonction de checkout et methodes d\'expedition </li>
    <li>Au niveau 7+, le taux de flux de travail,  incluant les changements d\'etat et les actions</li>
    <li>Au niveau 10+, type d\'integration des listes (ex. que types de TV y sont utilises)</li>
    <li>Au niveau 15+, le nombre des produits par type de produit (pratique)</li>
    <li>Au niveau 20+, le nombre total d\'ordres procedes/completes (tout le temps, 1 an et 1 mois) </li>
    <li>Au niveau 25+, revenus totales (tout le temps, 1 an, et 1 mois) par monnaie</li>
<p>Nous n\'allons jamais <b>never</b> demander le mot de passe des clients.</p>
<h3 class="ui header">Informations Collectionees <h3>
<p>Dessous vous allez trouver l\'information exacte collectionee selon la configuration courante. </p>










';

// About commerce
$_lang['commerce.about.l1'] = 'Commerce est un outil MODX extra, puissant qui vous aide a vendre online, cree par <a href="https://www.modmore.com/commerce/" target="_blank" rel="noopener">modmore </a> depuis 2015.';
$_lang['commerce.about.open_source_libraries'] = 'Bibliotheques Open Source';
$_lang['commerce.about.open_source_libraries.intro'] = 'Commerce utilise des bibliotheques open source diverses. Nous remercions tous les conservateurs et contributeurs pour le travail qu\'ils font sur leurs bibliotheques respectives, et pour les rendre disponibles aux autres a utiliser. Dessous, vous allez trouver une liste de bibliotheques PHP installees, avec le numero de version specifique, num. de license, et un lien pour apprendre mieux lors disponible. ';
$_lang['commerce.about.open_source_libraries.others'] = 'D\'autres bibliotheques utilisee en Commerce incluent:';

// Address fields
$_lang['commerce.address'] = 'Adresse';
$_lang['commerce.address.name'] = 'Nom et prénom';
$_lang['commerce.address.fullname'] = 'Nom complet';
$_lang['commerce.address.firstname'] = 'Prénom';
$_lang['commerce.address.lastname'] = 'Nom de famille';
$_lang['commerce.address.email'] = 'Adresse email';
$_lang['commerce.address.company'] = 'Société';
$_lang['commerce.address.address'] = 'Adresse';
$_lang['commerce.address.address1'] = 'Adresse';
$_lang['commerce.address.address2'] = 'Adresse (ligne 2)';
$_lang['commerce.address.address3'] = 'Adresse (ligne 3)';
$_lang['commerce.address.zip'] = 'Code postal';
$_lang['commerce.address.city'] = 'Ville';
$_lang['commerce.address.state'] = 'État';
$_lang['commerce.address.country'] = 'Pays';
$_lang['commerce.address.phone'] = 'Numéro de téléphone';
$_lang['commerce.address.mobile'] = 'Numéro de téléphone portable';
$_lang['commerce.address.optional'] = '(facultatif)';
$_lang['commerce.address.notes'] = 'Notes';
$_lang['commerce.country'] = 'Pays';
$_lang['commerce.countries'] = 'Pays';
$_lang['commerce.weight'] = 'Poids';
$_lang['commerce.weight_unit'] = 'Unité de poids';
$_lang['commerce.weights'] = 'Poids';
$_lang['commerce.weight_from'] = 'Poids de';
$_lang['commerce.weight_until'] = 'Poids jusqu\'à';
$_lang['commerce.min_weight'] = 'Poids minimum de commande'; // The minimum weight for an order to have access to this shipping method
$_lang['commerce.max_weight'] = 'Poids maximum de commande'; // The minimum weight for an order to have access to this shipping method

// Delivery types
$_lang['commerce.checkout_description'] = 'Description de Checkout';
$_lang['commerce.checkout_description_description'] = 'Une description courte est montree pendant le checkout quand le client est demande de fournir une methode d\'expedition pour produits avec ce type de livraison.';
$_lang['commerce.delivery'] = 'Livraison';
$_lang['commerce.delivery_type'] = 'Type de livraison';
$_lang['commerce.delivery_types'] = 'Types de livraison';
$_lang['commerce.set_default_delivery_type'] = 'Utiliser par défaut';
$_lang['commerce.set_default_delivery_type.updated'] = 'Le type de livraison par défaut a été défini sur [[+delivery_type]] !';
$_lang['commerce.delivery_type_not_found'] = 'Le type de livraison demandé est introuvable';
$_lang['commerce.delivery_type.shipping_desc'] = 'Les produits et les méthodes d\'expédition sont reliés par le type de livraison. La méthode d\'expédition sera disponible pour les commandes contenant des produits avec le même type de livraison.';
$_lang['commerce.delivery_type.product_desc'] = 'Les produits et les méthodes d\'expédition sont reliés par le type de livraison. Les méthodes d\'expédition liées au type de livraison choisi seront disponibles au checkout.';
$_lang['commerce.delivery_types.add'] = 'Ajouter un type de livraison';
$_lang['commerce.delivery_types.edit'] = 'Modifier le Type de livraison';
$_lang['commerce.delivery_types.delete'] = 'Supprimer le Type de livraison';
$_lang['commerce.delivery_types.delete_named'] = 'Supprimer le type de livraison "[[+name]]" (#[[+id]])';
$_lang['commerce.add_comDeliveryType'] = 'Ajouter un type de livraison standard';
$_lang['commerce.comDeliveryType'] = 'Type de livraison standard';
$_lang['commerce.delivery_type.shipping_step'] = 'Afficher l\'etape d\'expedition';
$_lang['commerce.delivery_type.shipping_step.description'] = 'Pour ordres qui contiennent des produits avec ces types de livraison, est-ce que l\'etape d\'expedition devrait etre montre au checkout? Lorsqu\'on choisit \'\'requis\', l\'etape d\'expedition qui indique \'\'jamais\'\' est toujours cachee, et la methode d\'expedition moins chere, y sera selectionnee de facon automatique, et \'depend\' va montrer l\'etape d\'expedition correspondente s\'il y a plus d\' options disponibles pour l\'ordre. ';
$_lang['commerce.delivery_type.shipping_step.required'] = 'Obligatoire';
$_lang['commerce.delivery_type.shipping_step.depends'] = 'Dépend';
$_lang['commerce.delivery_type.shipping_step.never'] = 'Jamais';
// Shipping methods
$_lang['commerce.shippingmethods'] = 'Mode d’expédition';
$_lang['commerce.shippingmethods.add'] = 'Ajoutez le mode d’expédition';
$_lang['commerce.shippingmethods.edit'] = 'Modifier le mode de livraison';
$_lang['commerce.shippingmethods.delete'] = 'Supprimer la méthode d’expédition';
$_lang['commerce.shippingmethods.delete_named'] = 'Supprimez la Methode d\'Expedition [[+name]]  # [[+id]]';
$_lang['commerce.shippingmethods.name_description'] = 'Le nom de methode d\'expedition comme elle est presentee au client.';
$_lang['commerce.shippingmethods.description_description'] = 'Une description optionnelle plus longue que le client voit lorsqu\'il choisit le mode de livraison (dépend de la configuration du Checkout).';
$_lang['commerce.shippingmethods.pricing'] = 'Prix';
$_lang['commerce.shippingmethods.price_description'] = 'Un tarif à prix fixe pour le mode de livraison en centimes.';
$_lang['commerce.shippingmethods.price_percentage_description'] = 'Pourcentage du total de la commande qui doit être ajouté pour le mode de livraison. Ceci est défini par un nombre avec jusqu\'à 4 décimales (ex : 2.5 pour un montant de 2,5 %).';
$_lang['commerce.shippingmethods.availability'] = 'Disponibilité';
$_lang['commerce.shippingmethods.countries.description'] = 'Liste des codes Pays séparés par une virgule pour lesquels activer le Mode de livraison.';
$_lang['commerce.comShippingMethod'] = 'Mode de Livraison Standard';
$_lang['commerce.add_comShippingMethod'] = 'Ajouter le mode de livraison Standard';
$_lang['commerce.comShippingMethodByCountry'] = 'Mode de livraison spécifiques par pays';
$_lang['commerce.comShippingMethodByWeight'] = 'Mode de livraison spécifique au poids';
$_lang['commerce.add_comShippingMethodByWeight'] = 'Ajouter le mode de livraison spécifique au poids';
$_lang['commerce.add_comShippingMethodByCountry'] = 'Ajouter le mode de livraison spécifiques par pays';

// Shipments
$_lang['commerce.shipments'] = 'Expéditions';
$_lang['commerce.shipment'] = 'Expédition';
$_lang['commerce.shipment.add'] = 'Ajouter expédition';
$_lang['commerce.shipment.edit'] = 'Modifier expédition';
$_lang['commerce.shipment.delete'] = 'Supprimez Expedition';
$_lang['commerce.shipment.still_in_use'] = 'L\'expedition a toujours des articles, donc elle ne peut pas etre supprimee.';
$_lang['commerce.shipment.cant_edit'] = 'Il n\'est pas possible d\'editer un ordre qui a ete archive ou supprime. Changez l\'ordre a un etat different, ou  creez un nouvel ordre.';
$_lang['commerce.tracking_reference'] = 'Code de suivi';
$_lang['commerce.shipment_type'] = 'Type d\'expédition';
$_lang['commerce.shipment_type.description'] = 'Les types d\'expédition extensibles permettent des processus de livraison (automatisés) ou d\'exécution. Lorsqu\'un type de transport est affecté, une configuration supplémentaire peut devenir disponible pour le type de livraison associé et/ou les produits qui utilisent le type de livraison.';
$_lang['commerce.comOrderShipment'] = 'Expédition standard';

// Editing address
$_lang['commerce.edit_address'] = 'Editer l\' adresse';
$_lang['commerce.add_address'] = 'Ajouter[[+type]]';
$_lang['commerce.address_type'] = 'Type d\'Adresse';

// Configuration checklist
$_lang['commerce.checklist.success'] = 'Semble bon !';
$_lang['commerce.checklist.warning'] = 'Attention';
$_lang['commerce.checklist.error'] = 'Erreur';
$_lang['commerce.checklist.products'] = 'Produits créés';
$_lang['commerce.checklist.products_failed'] = 'Vous n’avez pas encore créé des produits. <a href="https://docs.modmore.com/en/Commerce/v1/Product_Catalog/index.html"> en savoir plus sur le catalogue de produits</a>.';
$_lang['commerce.checklist.shipping_methods'] = 'Modes d’expédition mis en place';
$_lang['commerce.checklist.shipping_methods_failed'] = 'Vous n’avez pas encore créé de modes de livraison, ou ils ne sont pas encore activés en mode Live. <a href="https://docs.modmore.com/en/Commerce/v1/Payment_Methods.html"> En savoir plus sur les modes de livraison</a>.';
$_lang['commerce.checklist.shipping_methods_none'] = 'Type de livraison <b>[[+delivery_type]] n\'a pas des methodes d\'expeditions activees';
$_lang['commerce.checklist.shipping_methods_none_under_total'] = 'Type de livraison <b>[[+delivery_type]]</b> n\'a pas des methodes d\'expedition activees pour d\'ordres d\'un total moins que [[+total]]';
$_lang['commerce.checklist.shipping_methods_none_over_total'] = 'Type de livraiosn <b>[[+delivery_type]]</b> n\'a pas des methodes d\'expedition activees pour d\'ordres avec un total plus que [[+total]]';
$_lang['commerce.checklist.payment_methods'] = 'Modes de paiement mis en place';
$_lang['commerce.checklist.payment_methods_failed'] = 'Vous n\'avez pas encore créé de méthodes de paiement, ou elles ne sont pas encore activées en mode Live.  <a href="https://docs.modmore.com/en/Commerce/v1/Payment_Methods/index.html">En savoir plus sur les méthodes de paiement </a>.';
$_lang['commerce.checklist.statuses'] = 'Statuts configurés';
$_lang['commerce.checklist.statuses_failed'] = 'You haven\'t created any statuses yet. <a href="https://docs.modmore.com/en/Commerce/v1/Statuses/index.html">Learn more about statuses</a>.';
$_lang['commerce.checklist.statuses_draft_failed'] = 'The default status for draft orders either is not set, or it is set to a status that is not in the <code>new</code> state. <a href="https://docs.modmore.com/en/Commerce/v1/Statuses/index.html">Learn more about statuses</a>.';
$_lang['commerce.checklist.statuses_paid_change_failed'] = 'The default status change to execute when a draft order is paid is not set, or the status change does not belong to the configured draft status. <a href="https://docs.modmore.com/en/Commerce/v1/Statuses/index.html">Learn more about statuses</a>.';
$_lang['commerce.checklist.statuses_paid_status_failed'] = 'The target status for when the order is ready for processing does not exist, or is not a status assigned to the "Processing" state. <b>This will cause customers to enter an infinite loop after completing payment.</b> <a href="https://docs.modmore.com/en/Commerce/v1/Statuses/index.html">Learn more about statuses</a>.';
$_lang['commerce.checklist.license'] = 'Licence Commerce';
$_lang['commerce.checklist.license.invalid'] = 'Ce domaine n\'a pas de license valide.';
$_lang['commerce.checklist.license.development'] = 'Le site web utilise une license de developpement gratuite en ce moment. Afin d\'activer la license, il faut convertir le domaine actif et assigner une license complete.';
$_lang['commerce.checklist.coupons'] = 'Bons de réduction configurés';
$_lang['commerce.checklist.coupons_failed'] = 'Les coupons sont actives et peuvent etre utilises, mais il n\'y a pas des codes de coupon actifs.';
$_lang['commerce.checklist.https'] = 'Vérification HTTPS';
$_lang['commerce.checklist.https_generated_link_fail'] = 'Le lien MODX pour la page checkout, (#[[+resource]] n\'utilise pas  HTTPS.';
$_lang['commerce.checklist.https_curl_fail'] = 'Il n\'a pas pu   solliciter la page de checkout sur HTTPS[[+url]]. Il y a  une erreur sur cURL [[+error]]:[[+message]]';
$_lang['commerce.checklist.https_status_fail'] = 'Code d\'etat (\'status\') recu [[+code]], essayant de charger la page de checkout sur HTTPS a [[+url]].';
$_lang['commerce.checklist.currencies'] = 'Devises';
$_lang['commerce.checklist.no_currencies'] = 'Aucune monnaie visible. Creez les sous Configuration>Monnaies (\'Currencies\'), ou installer Commerce pour creer un set de monnaies.';
$_lang['commerce.checklist.no_active_currencies'] = 'Bien qu\'il y ait des monnaies creees, aucune d\'elle n\'est activee en ce moment pour usage des produits. Allez a Configuration>Monnaies et activer la monnaie (ou les monnaies), que vous voulez choisir pour facturer les produits. ';
$_lang['commerce.checklist.default_currency_invalid'] = 'La monnaie  defaut, [[+currency]] n\'xiste pas. Configurez la monnaie defaut a Configuration > Monnaies ou editez le systeme de monnaies du commerce respectivement.';
$_lang['commerce.checklist.context_currency_invalid'] = 'La monnaie \'\' [[+currency]] pour contexte [[+context]] n\'existe pas. Vous pouvez la creer, ou changer la monnaie du contexte installee sur [[+context]] contexte. ';
$_lang['commerce.checklist.cron'] = 'Cron for Scheduler';
$_lang['commerce.checklist.scheduler_not_available'] = 'The scheduler is not available, indicating a cron job is not (or not correctly) configured. While you can use Commerce features without the scheduler, using it can boost the performance of the checkout and it may be required for certain extensions. If you\'ve only just enabled the required cron job, it may take a minute to register. <a href="https://docs.modmore.com/en/Commerce/v1/Scheduler/index.html">Learn more in the documentation.</a>';
$_lang['commerce.checklist.admin_template'] = 'Admin Template';
$_lang['commerce.checklist.admin_template.warning_msg'] = 'The admin templates have been copied to the following custom theme path(s): [[+paths]] This can potentially break the interface when updating Commerce and is not recommended.';

// Currencies
$_lang['commerce.currency'] = 'Devise';
$_lang['commerce.currencies'] = 'Devises';
$_lang['commerce.add_currency'] = 'Ajouter une devise';
$_lang['commerce.edit_currency'] = 'Modifier la devise';
$_lang['commerce.delete_currency'] = 'Supprimer la devise';
$_lang['commerce.delete_currency_named'] = 'Supprimer la devise "[[+name]]" (#[[+id]])';
$_lang['commerce.set_default_currency'] = 'Utiliser par défaut';
$_lang['commerce.set_default_currency.updated'] = 'Fait ! [[+currency]] est maintenant défini comme devise par défaut.';
$_lang['commerce.currency_not_found'] = 'Devise introuvable.';
$_lang['commerce.alpha_code'] = 'Code alpha';
$_lang['commerce.numeric_code'] = 'Code numérique';
$_lang['commerce.subunits'] = 'Nombre de sous-unités';
$_lang['commerce.subunits.description'] = 'Les decimaux indiquent combien de decmaux une monnaie a. Pour la plupart des monnaies, ce numero est 2, toutefois, il y  a des monnaies qui n\'ont aucun decimal, ou bien 8 d\'eux.';
$_lang['commerce.currency_prefix'] = 'Préfixe';
$_lang['commerce.currency_prefix.description'] = 'Généralement le symbole monétaire, comme € ou $.';
$_lang['commerce.currency_suffix'] = 'Suffixe';
$_lang['commerce.currency_suffix.description'] = 'Avec quelques monnaies le code alphabétique ou le symbole est placé après le montant mis en forme.';
$_lang['commerce.currency_formatting'] = 'Mise en forme';
$_lang['commerce.decimal_point'] = 'Point décimal';
$_lang['commerce.decimal_point.description'] = 'Le caractère à utiliser pour indiquer les décimales, habituellement un point ou une virgule.';
$_lang['commerce.thousands_separator'] = 'Séparateur des milliers';
$_lang['commerce.thousands_separator.description'] = 'Le caractère de séparation des milliers, habituellement un point, virgule ou un espace.';
$_lang['commerce.example_format'] = 'Exemple de Format';
$_lang['commerce.currency_usage'] = 'Utilisé pour';
$_lang['commerce.system_default'] = 'Par défaut du système';
$_lang['commerce.used_for_product_pricing'] = 'Prix du produit'; // Shown in the Currency grid under "Used for" when the currency is enabled and products can set their pricing in the currency

// Reports
$_lang['commerce.reports'] = 'Rapports';
$_lang['commerce.menu.reports_products'] = 'Produits';
$_lang['commerce.menu.reports_financial'] = 'Financier';
$_lang['commerce.menu.reports_orders'] = 'Commandes';
$_lang['commerce.menu.reports_discounts'] = 'Remises';
$_lang['commerce.download_report'] = 'Télécharger le rapport';
$_lang['commerce.report_format'] = 'Format du rapport';
$_lang['commerce.report_format.csv'] = 'CSV';
$_lang['commerce.report_format.xml'] = 'XML';
$_lang['commerce.report_format.json'] = 'JSON';
$_lang['commerce.report_format.xlsx'] = 'Excel 2007';
$_lang['commerce.report_format.xls'] = 'Excel 5';
$_lang['commerce.report_format.html'] = 'HTML';
$_lang['commerce.report.group_by_currency'] = 'Regrouper par monnaie';
$_lang['commerce.report.sales'] = 'Ventes quotidiennes';
$_lang['commerce.report.sales.description'] = 'Montre le total des ventes pour une certaine période, regroupées par jour.';
$_lang['commerce.report.products'] = 'Produits';
$_lang['commerce.report.products.description'] = 'Export de tous les produits actuellement enregistrés dans Commerce.';
$_lang['commerce.report.topproducts'] = 'Top Produits';
$_lang['commerce.report.topproducts.description'] = 'Il va creer un report, qui contient tous les produits archives, avec des quantites vendues et revenus de ces produits vendus. Lors selection d\'une periode de temps ou delai, seuls les produits vendus dans cette periode de temps y seront affiches. ';
$_lang['commerce.report.topproducts.quantity_bar'] = 'Quantité (format barre)';
$_lang['commerce.report.topproducts.quantity_pie'] = 'Quantité (graphique circulaire)';
$_lang['commerce.report.topproducts.revenue_bar'] = 'Barre des totaux';
$_lang['commerce.report.topproducts.revenue_pie'] = 'Graphique circulaire des Totaux';
$_lang['commerce.report.orders'] = 'Commandes';
$_lang['commerce.report.orders.description'] = 'Tous les ordres sont exportes, incluant l\'adresse de paiement et d\'expedition. Les produits achetes peuvent etre inclus en cochant la boite et ainsi un seul ordre de produits sera retourne en raies multiples, ou les raies (lignes) dupliquees n\'y contiennent que les articles. (=les produits).';
$_lang['commerce.report.addresses'] = 'Adresses';
$_lang['commerce.report.addresses.description'] = 'Toutes les adresses d\'ordres sont exportees, utilisees en ordres qui sont en etat \'\'Procedes\'\' ou \'\'Completes\'\'.';
$_lang['commerce.report.period'] = 'Période';
$_lang['commerce.report.period_from'] = 'De';
$_lang['commerce.report.period_until'] = 'Jusqu’au';
$_lang['commerce.report.created_after'] = 'Créé après';
$_lang['commerce.report.created_before'] = 'Créé avant';
$_lang['commerce.report.include_removed'] = 'Inclure les produits supprimés';
$_lang['commerce.report.period.all'] = 'Tous le temps';
$_lang['commerce.report.period.1y'] = '1 an';
$_lang['commerce.report.period.6m'] = '6 mois';
$_lang['commerce.report.period.3m'] = '3 mois';
$_lang['commerce.report.period.1m'] = '1 mois';
$_lang['commerce.report.period.1w'] = '1 semaine';
$_lang['commerce.report.period.3d'] = '72 heures';
$_lang['commerce.report.period.1d'] = '24 heures';
$_lang['commerce.report.total_sales'] = 'Total des Ventes';
$_lang['commerce.report.total_orders'] = 'Total des Commandes';
$_lang['commerce.report.total_items'] = 'Total des Éléments';
$_lang['commerce.report.taxes_collected'] = 'Taxes perçues';
$_lang['commerce.report.taxes_collected.description'] = 'Génère un rapport avec toutes les taxes des articles perçues au sein des commandes en cours ou terminées.';
$_lang['commerce.report.taxes_collected.order_created'] = 'Commande créée';
$_lang['commerce.report.tax_summary'] = 'Sommaire de Taxes (d\'Impots)';
$_lang['commerce.report.tax_summary.description'] = 'Va sommer les impots charges a vos clients, sur tout ordre procede, complete et annule dans le delai selectionne.';
$_lang['commerce.report.coupons'] = 'Codes Coupon';
$_lang['commerce.report.coupons.description'] = 'Permet d’exporter des coupons qui ont été créés dans un certain laps de temps. Ces données incluent combien de fois le coupon a été utilisé.';
$_lang['commerce.report.transactions'] = 'Transactions';
$_lang['commerce.report.transactions.description'] = 'Permet d\'exporter toutes les transactions durant une période donnée.';
$_lang['commerce.report.productcustomers'] = 'Les clients qui ont achete des Produits';
$_lang['commerce.report.productcustomers.description'] = 'Va exporter une liste d\'ordres de produits, incluant les adresses d\'ordres, et les produits achetes specifiques.';
$_lang['commerce.report.or_date_range'] = 'ou bien choisissez une période spécifique (les dates indiquées sont inclusives).';
$_lang['commerce.report.group_on_country'] = 'Groupe par pays';
$_lang['commerce.report.empty_filter'] = '(aucun)';
$_lang['commerce.report.context'] = 'Contexte';
$_lang['commerce.report.include_items'] = 'Ils incluent des raies additionnelles de produits achetes.';

$_lang['commerce.gateway.test_mode'] = 'Mode Test';
$_lang['commerce.gateway.authnet.api_login_id'] = 'ID de connexion';
$_lang['commerce.gateway.authnet.api_login_id.description'] = 'ID de connexion';
$_lang['commerce.gateway.authnet.transaction_key'] = 'Clé de transaction';
$_lang['commerce.gateway.authnet.transaction_key.description'] = 'La clé de la transaction est utilisée côté serveur pour créer des transactions réelles. Une nouvelle clé peut être créée dans l’interface marchand Authorize.net en naviguant via Compte > Paramètres > Paramètres de sécurité > API Credentials & Keys.';
$_lang['commerce.gateway.authnet.client_key'] = 'Clé publique Client';
$_lang['commerce.gateway.authnet.client_key.description'] = 'La clé client publique qui peut être utilisée côté client. Il peut être trouvé ou créé dans l\'interface marchand Authorize.net en naviguant vers Compte > Paramètres > Paramètres de sécurité > Paramètres généraux de sécurité > Gérer la clé publique du client.';
$_lang['commerce.gateway.authnet.test_mode.description'] = 'Indique si ces informations d\'identification sont pour le mode sandbox ou le mode Live. Assurez-vous que le mode de paiement est disponible uniquement dans le mode approprié.';
$_lang['commerce.gateway.authnet.developer_mode'] = 'Mode développeur';
$_lang['commerce.gateway.authnet.developer_mode.description'] = 'Le mode test est parfois appelé mode développeur, mais configuré séparément. Si vous avez activé le mode test, activez également le mode développeur.';
$_lang['commerce.gateway.braintree.publicKey'] = 'Cle Publique';
$_lang['commerce.gateway.braintree.publicKey.description'] = 'La Cle Publique sert a authetifier, et peut etre trouvee au Tableau des Contenus de Braintree sous la section des parametres >API>API Cles.';
$_lang['commerce.gateway.braintree.privateKey'] = 'Cle Privee';
$_lang['commerce.gateway.braintree.privateKey.description'] = 'La Cle Privee est utilisee pour la communication par serveur, et se trouve au Tableau de Contenus, sous les Parametres> API, API Cles.';
$_lang['commerce.gateway.braintree.merchantId'] = 'Marchand ID';
$_lang['commerce.gateway.braintree.merchantId.description'] = 'L\' ID du Marchand sert a l\'authetifier Braintree en partie, et se trouve dans la section des Parametres> API du Cote d\'Encryption des Clients.';
$_lang['commerce.gateway.braintree.testMode'] = 'Mode de test';
$_lang['commerce.gateway.braintree.testMode.description'] = 'Activez ces certificats pour etre utilises avec sandbox, n\'y cochant pas quand vous etes sur ligne.';
$_lang['commerce.gateway.braintree.vaultManager'] = 'Activer Manager Vault';
$_lang['commerce.gateway.braintree.vaultManager.description'] = 'Il permet aux clients qui sont sur ligne de supprimer les methodes de paiement archivees de la page du paiement.';
$_lang['commerce.gateway.braintree.paypal'] = 'Activer Paypal';
$_lang['commerce.gateway.braintree.paypal.description'] = 'Il permet aux clients de payer par PayPal.';
$_lang['commerce.gateway.braintree.threeDSecure'] = 'Activer le Systeme 3D Secure';
$_lang['commerce.gateway.braintree.threeDSecure.description'] = 'Il fournit une couche addtionnelle pour confirmer les transactions en verifiant les details du titulaire de carte credit, utilisant les donnees fournies ainsi que l\'appareil des clients. Ce systeme utilise 3D Secure 2.0 lors disponible, autrement il va retourner a 3D Secure 1.0 ';
$_lang['commerce.gateway.braintree.threeDSecureRequired'] = '3D Secure Liability Shift e Requis';
$_lang['commerce.gateway.braintree.threeDSecureRequired.description'] = 'Lors selectionne, (\'coche\') toute tentative de paiement par carte credit, qui n\'est pas conclue avec succes pour le marchand, le rendant plus responsable de la conclusion du paiement (par. ex. une carte qui n\'est pas enregistree au systeme 3D Secure sur ligne ou pas verifiee),  sera rejetee. Le client devra alors choisir une autre methode de paiement, si ca arrive.';
$_lang['commerce.gateway.braintree.kount'] = 'Activer les Outils de Detection de Fraude Avancee';
$_lang['commerce.gateway.braintree.kount.description'] = 'L\'Outil Koungt de Detection de Fraude Avancee va envoyer l\'information des clients (information sur le paiement et l\'appareil utilise) a Kount pour analiser les transaction de fraude suspecte. <strong><a target="_blank" href="https://articles.braintreepayments.com/guides/fraud-tools/advanced/overview#enabling-advanced-fraud-tools"> Il faut donc activer les Outils Kount au Panneau de Controle de Braintree avant d\'activer. </strong>';
$_lang['commerce.gateway.braintree.err_3ds_required'] = 'Desole, il se peut que votre carte ne soit pas enregistree pour confirmation en 3D Secure, ou la confirmation n\'a pas ete possible. Essayez de nouveau avec une autre methode de paiement.';

$_lang['commerce.creditcard'] = 'Carte de crédit';
$_lang['commerce.creditcard_security'] = 'Sécurit carte de crédit'; // security in the sense of 3dsecure or not
$_lang['commerce.creditcard_brand'] = 'Marque de Carte Credit';
$_lang['commerce.payment'] = 'Paiement';
$_lang['commerce.payments'] = 'Paiements';
$_lang['commerce.payment_type'] = 'Mode de paiement';
$_lang['commerce.initiated'] = 'Passée le';
$_lang['commerce.paypal_reference'] = 'Reference Paypal';
$_lang['commerce.paypal_account'] = 'Compte Paypal';
$_lang['commerce.paypal_account_status'] = 'Etat de Compte Paypal';
$_lang['commerce.paypal_seller_protection'] = 'Protection de Vendeur de Paypal';
$_lang['commerce.customer_name'] = 'Nom du client';
$_lang['commerce.customer_account'] = 'Compte'; // This is an account in the sense of a bank/checking account
$_lang['commerce.customer_bic'] = 'Code d\'Identification de Banque (PIN)';
$_lang['commerce.bitcoin_amount'] = 'Monte Bitcoin';
$_lang['commerce.bitcoin_rate'] = 'Taux d\'Echange BTC-EUR';
$_lang['commerce.stripe_confirmation_method'] = 'Methode de Confirmation';
$_lang['commerce.stripe_created'] = 'Intention creee sur';
$_lang['commerce.stripe_payment_method'] = 'ID de Methode de Paiement';
$_lang['commerce.transfer_reference'] = 'Reference de Transfert'; // e.g. bank transfer reference that the customer may see
$_lang['commerce.voucher'] = 'Coupon'; // the number/reference for things like gift cards or coupons that were used
$_lang['commerce.issuer'] = 'Editeur '; // issuer (brand) of a card or bank
$_lang['commerce.guest_checkout'] = 'Checkout Libre';
$_lang['commerce.profileId'] = 'ID de Profile'; // Mollie profile ID

$_lang['commerce.gateway.multisafepay.api_key'] = 'Clé API';
$_lang['commerce.gateway.multisafepay.api_key.description'] = 'La clé API pour MultiSafePay figure dans le tableau de bord marchand, en navigant via Paramètres > Paramètres site Web.';
$_lang['commerce.gateway.multisafepay.locale'] = 'Paramètres régionaux';
$_lang['commerce.gateway.multisafepay.locale.description'] = 'Le code de langue ISO 639-1 a utiliser pour la page de paiement. En comme defaut pour anglais.';
$_lang['commerce.gateway.multisafepay.test_mode.description'] = 'Permet d\'utiliser l\'environnement sandbox pour les tests. Règle également la disponibilité sur le mode de paiement en conséquence.';
$_lang['commerce.gateway.multisafepay.gateway'] = 'Passerelle';
$_lang['commerce.gateway.multisafepay.gateway.any'] = 'N’importe quel';
$_lang['commerce.gateway.multisafepay.gateway.description'] = 'La passerelle à utiliser. Si « Tout » est activée, le client va être redirigé vers une page de MultiSafePay où il peut choisir comment payer.';
$_lang['commerce.gateway.sagepay.vendor'] = 'Vendeur';
$_lang['commerce.gateway.sagepay.vendor.description'] = 'Le nom du compte à utiliser. C\'est le nom d\'utilisateur principal que vous utilisez pour vous connecter à MySagePay. ';
$_lang['commerce.gateway.sagepay.auth_note'] = 'Note : SagePay s\'appuie sur l\'IP du serveur';
$_lang['commerce.gateway.sagepay.auth_note.description'] = 'Il est intéressant de noter que SagePay n\'a pas besoin de clés API ou de mots de passe supplémentaires pour fonctionner. Au lieu de cela, les transactions ne sont acceptées qu\'en fonction de votre nom de fournisseur et de l\'adresse IP du serveur. Vous devrez whitelist votre IP de serveur dans MySagePay, sous Paramètres > IP valides. Les demandes de suivi (p. ex. vérifications de transactions ou remboursements) reposent sur des renseignements secrets par transaction.';
$_lang['commerce.VPSTxId'] = 'ID de transaction SagePay';
$_lang['commerce.SecurityKey'] = 'Clé de sécurité des transactions';
$_lang['commerce.returnUrl'] = 'URL de retour';
$_lang['commerce.gateway.mollie.api_key'] = 'Cle API';
$_lang['commerce.gateway.mollie.api_key.description'] = 'La Cle API pour integrer Mollie. Vous pouvez la trouver au Tableau de Contenus de Mollie sous Createurs>Cle API. Notez que Mollie fournit deux cles: Live et Test. Contrairement aux autres sites (qui convertissent la mode test a live et vice versa base sur la mode de Commerce), Mollie va inferer l\'environement a partir de la Cle API. Donc, faites sur d\'utiliser la cle appropriee pour la mode correcte. ';
$_lang['commerce.gateway.mollie.profile_id'] = 'Profile Id';
$_lang['commerce.gateway.mollie.profile_id.description'] = 'The Profile Id for the Mollie integration. Can be found in the Mollie Dashboard under Developers > API Keys. This is only required for "On Page" credit card payments.';
$_lang['commerce.gateway.mollie.payment_method'] = 'Moyen de paiement';
$_lang['commerce.gateway.mollie.payment_method.description'] = 'Only required for the "Hosted" gateway type. Leave empty to redirect all payment requests to Mollie Checkout. Enter the word "show" (without quotes) to list all payment options, including issuers per payment option, immediately on the page. To immediately redirect to a specific method, bypassing the payment method selection screen and showing available issuers for that method on the page, enter one of the following:'; // is followed by a list of payment methods, e.g. "ideal, creditcard, ..."
$_lang['commerce.gateway.mollie.gateway_type'] = 'Gateway Type';
$_lang['commerce.gateway.mollie.gateway_type.description'] = 'Your Mollie gateway will behave differently depending on which type you select. "Hosted" will redirect the customer to the hosted Mollie payment page, while "Card on page" will keep the customer on your website with all API calls happening in the background. Note: only credit card payments are available with "Card on page".';
$_lang['commerce.gateway.mollie.gateway_type.hosted'] = 'Hosted';
$_lang['commerce.gateway.mollie.gateway_type.card_on_page'] = 'Card on page';
$_lang['commerce.gateway.stripe.apiKey'] = 'Code Prive';
$_lang['commerce.gateway.stripe.apiKey.desc'] = 'La Cle (Code) Prive est utilise pour communiquer sur Stripe a travers le serveur, et se trouve au Tableau de Contenus de Stripe sous Developers >API Keys (Createurs> Codes API)';
$_lang['commerce.gateway.stripe.publishableKey'] = 'Code Publique';
$_lang['commerce.gateway.stripe.publishableKey.desc'] = 'Le Code Publique est utilise pour communiquer avec.js surligne, comme client, et il est trouve dans le Tableau de Contenus de Stripe sous Developers>API Keys. (Createurs>Codes API).';
$_lang['commerce.gateway.stripe.webhookSecret'] = 'Webhook Prive';
$_lang['commerce.gateway.stripe.webhookSecret.desc'] = 'Le Webhook Prive est utilise pour verifier ce qui contient webhook et est cree par Stripe. Vous pouvez le trouver au tableau de contenus de Stripe, sur la page Developer>Webhooks. Si vous introduisez le Code Prive/Secret mais vous laissez le Webhook Secret vide, un webhook sera cree pour Vous automatiquement.';


// Template Variable
$_lang['commerce_products'] = '[Commerce]Liste de Produits';
$_lang['commerce.productstv.link_product'] = 'Lier un produit existant'; // This is shown on a button that allows users to search through existing products, and link them to a resource
$_lang['commerce.productstv.unlink'] = 'Défaire le lien'; // This is shown on a button, when clicked the product will be unlinked from the resource (but not deleted).
$_lang['commerce.productstv.drag_to_reorder'] = 'Glisser-déposer pour commander à nouveau les produits'; // (ARIA) Label on the sort handle
$_lang['commerce.productstv.is_bundle_product'] = 'Il s\'agit d\'un <b>Pack de Produits </b>, comprenant les produits suivants :'; // Shown when the product is a bundle product, followed by a list of the included products
$_lang['commerce.productstv.max_products'] = 'Produits Maximum';
$_lang['commerce.productstv.max_products.desc'] = 'La quantité maximale de produits qui peuvent être ajoutés ou liés. Définir la valeur à 0 pour permettre des produits illimités. ';
$_lang['commerce.productstv.product_type'] = 'Nouveau type de produit';
$_lang['commerce.productstv.product_type.desc'] = 'Type de produit par défaut à utiliser lorsqu\'un utilisateur choisit de créer un nouveau produit.';

// Matrix TV
$_lang['commerce_matrix'] = '[Commerce] Matrice de Produits';
$_lang['commerce.matrix.save_resource_first'] = 'Veuillez sauver la ressource pour activer la matrice de produits. ';
$_lang['commerce.matrix.column'] = 'Colonne';
$_lang['commerce.matrix.row'] = 'Ligne';
$_lang['commerce.matrix.edit'] = 'Gerez les Options de Matrice';
$_lang['commerce.matrix.column_name'] = 'Etiquette de Colonne ';
$_lang['commerce.matrix.row_name'] = 'Etiquette de Ligne';
$_lang['commerce.matrix.sku_template'] = 'Modele de Produit SKU';
$_lang['commerce.matrix.sku_template_desc'] = 'Un modele Twig est utilise pour determiner comment le produit SKUs y est cree. Utilisez {{ column.sku }} et {{ row.sku }} pour inserer le set SKU dans la colonne, et raie respectivement. Par ex.si un modele de \'\'PRODUIT{{ column.sku }}\'\' ou la colonne a un SKU de \'\'PETIT\'\' et la ligne (\'raie\') a un SKU \'\'VERT\'\', ca va resulter a un SKU de \'\'PRODUIT-PETIT-VERT\'\'.';
$_lang['commerce.matrix.name_template'] = 'Forme (\'Modele\'\') du Nom de Produit';
$_lang['commerce.matrix.name_template_desc'] = 'Un modele Twig sert a determiner comment les noms des produits sont crees. Utilisez {{ column.name }} et {{ row.name }} pour inserer le set SKU dans la colonne et raie respectivement. Par exemple, un modele de{{ row.name }} T-Shirt {{ column.name }}\'\', ou la colonne a un nom \'\'S\'\' et la raie a un nom \'\'Vert\'\' va donner le nom du produit \'\'T-Shirt Vert (S)\'\'. ';
$_lang['commerce.matrix.base_price'] = 'Prix de Base';
$_lang['commerce.matrix.base_pricing_desc'] = 'Cette facturation va affecter tous les produits de la matrice. Le prix principal que Vous donnez pour chaque monnaie sera ajoute au prix principale de la raie et colonne respectives. Si vous ajouter des prix extras (comme une vente), il sera copie au prix sans etre modifie. Vous pouvez aussi donner des types de prix sur raies et colonnes, qui seront ajoutes au paniel personel des produits du client. Si vous donnez des prix speciaux pour les produits personels, ceuxi seront effaces par les prix divers de la matrice, raie, ou colonne, lorsque ceux-ci (les produits) seront edites. ';
$_lang['commerce.matrix.base_weight'] = 'Poids de Base';
$_lang['commerce.matrix.base_weight_desc'] = 'Le poids fixe des produits dans cette matrice. ';
$_lang['commerce.matrix.column_add'] = 'Ajouter Colonne de Matrice';
$_lang['commerce.matrix.column_edit'] = 'Editer Colonne de Matrice';
$_lang['commerce.matrix.row_add'] = 'Ajouter Ligne de Matrice';
$_lang['commerce.matrix.row_edit'] = 'Editer Ligne de Matrice';
$_lang['commerce.matrix.row_sku_description'] = 'Le segment specifique de la raie/ligne du SKU. Lors configure dans votre liste/matrice des produits, ca sera insere dans SKU des produits personels. ';
$_lang['commerce.matrix.price_change'] = 'Changement de prix';
$_lang['commerce.matrix.price_change_description_row'] = 'Optionel. La monte que vous devrez ajouter (ou supprimer du) prix des produits de cette liste. Ca est base sur la combination du prix principal de la matrice, le prix mis/defini sur la colonne, et le prix mis sur la raie ici. Si vous ajoutez des prix extras (types de prix extra, -comme une vente), ils seront copies aux produits sans aucun changement. Si vous donnez des types de prix aux produits personels, ils seront effaces (elimines) par type de prix mis sur la forme, (matrice), ligne ou colonne, quand ceux-ci y sont edites. ';
$_lang['commerce.matrix.price_change_description_column'] = 'Optionel. La monte que vous devez ajouter (ou supprimer) du prix des produits de cette colonne. Ca est fait, en combinant le prix de base sur la matrice, le prix defni sur la raie, et le prix de la colonne ici. Si vous ajoutez des prix extras, (comme par vente par ex.) ils seront copies au produit, sans aucun changement a leur forme. Si vous donnez des sets de prix aux produits personels, ils seront effaces par les prix divers sur la matrice, raie, ou colonne, quand ceux-ci seront edites. ';
$_lang['commerce.matrix.delete_row'] = 'Supprimer Raie de Matrice';
$_lang['commerce.matrix.delete_row_named'] = 'Supprimer raie [[+name]]';
$_lang['commerce.matrix.delete_column'] = 'Supprimer Colonne de Matrice';
$_lang['commerce.matrix.delete_column_named'] = 'Supprimer colonne[[+name]]';
$_lang['commerce.matrix.row_attribute'] = 'Etiquette Defaut de Raie';
$_lang['commerce.matrix.row_attribute.desc'] = 'Comment creer une etiquette pour un produit montre dans raie de la matrice par defaut. Ca peut etre edite par l\'interface de la matrice. ';
$_lang['commerce.matrix.column_attribute'] = 'Etiquette Defaut de Colonne ';
$_lang['commerce.matrix.column_attribute.desc'] = 'Comment nommer un produit montre dans une colonne de la matrice. Ca peut etre edite par l\'interface de la matrice. ';

$_lang['commerce.matrix.invalid.title'] = 'Produits supprimes ou dupliques';
$_lang['commerce.matrix.invalid.principal'] = 'La matrice de ce produit appartient au [[+principal]]. Choisissez comment vous voulez continuer dessous. ';
$_lang['commerce.matrix.invalid.action.new'] = 'Nouvelle matrice/forme';
$_lang['commerce.matrix.invalid.action.new.desc'] = 'Va creer une nouvelle matrice vide de produit, configuree par defaut. ';
$_lang['commerce.matrix.invalid.action.duplicate'] = 'Copier les produits ';
$_lang['commerce.matrix.invalid.action.duplicate.desc'] = 'Va copier la configuration, les raies/lignes, colones et produits a partir du [[+principal]], ainsi vous pouvez gestioner les produits comme vous voulez. ';
$_lang['commerce.matrix.invalid.action.reassign'] = 'Deplacer les produits';
$_lang['commerce.matrix.invalid.action.reassign.desc'] = 'Va deplacer les produits, ainsi vous pouvez les gestioner ici. Les produits ne seront plus valides sur [[+principal]]';
$_lang['commerce.matrix.create'] = 'Creer une nouvelle matrice';
$_lang['commerce.matrix.duplicated'] = 'Produits dupliques ';
$_lang['commerce.matrix.duplicated.desc'] = 'Les matrices, raies, les colonnes et produits configures, ont ete dupliques. Tout changement fait ici ne va affecter les produits dans cette position. ';
$_lang['commerce.matrix.moved'] = 'Produits deplaces';
$_lang['commerce.matrix.moved.desc'] = 'La matrice entiere a ete deplacee, n\'existant plus sur sa position anterieure. ';

$_lang['commerce_pricing'] = '[Commerce] Ressource de Facturation de Produit ';

// Invoicing
$_lang['commerce.invoice'] = 'Facture';
$_lang['commerce.invoice_date'] = 'Date de facturation';
$_lang['commerce.invoice_number'] = 'Numéro de facture';

// Dashboard
$_lang['commerce.dashboard.showing_period'] = 'Afficher [[+period]]'; // current situation, e.g. "Showing last month"
$_lang['commerce.dashboard.show_period'] = 'afficher <span style="font-weight: 500">[[+period]]</span>'; // action, e.g. "Show last week"
$_lang['commerce.dashboard.period_1w'] = 'semaine dernière';
$_lang['commerce.dashboard.period_1m'] = 'mois dernier';
$_lang['commerce.dashboard.received_orders'] = 'Commandes reçues';
$_lang['commerce.dashboard.average_order_total'] = 'Montant moyen des commandes';
$_lang['commerce.dashboard.total_revenue'] = 'Chiffre d\'affaire';
$_lang['commerce.dashboard.abandoned_orders'] = 'Commandes abandonnées';
$_lang['commerce.dashboard.loggedin_customers'] = 'Clients connectés';
$_lang['commerce.dashboard.new_orders_status'] = 'Nouvelles commandes dans [[+status]]'; // e.g. "New orders in [Received]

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

