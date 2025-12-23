<?php
// High level concepts/names
$_lang['commerce'] = 'Perdagangan';
$_lang['commerce.menu_desc'] = 'Kelola toko web Anda, didukung oleh Niaga.';

// Modes
$_lang['commerce.mode'] = 'Mode';
$_lang['commerce.mode.live'] = 'Mode Hidup';
$_lang['commerce.mode.test'] = 'Mode Uji';
$_lang['commerce.mode.disabled'] = 'Mode tidak aktif';
$_lang['commerce.mode.disabled.message'] = 'Maaf, fungsi ini saat ini dinonaktifkan. Silakan periksa lagi nanti.';
$_lang['commerce.test'] = 'Tes';
$_lang['commerce.test_mode'] = 'Mode Tes';
$_lang['commerce.live'] = 'Hidup';
$_lang['commerce.ready_to_launch'] = 'Kamu siap untuk hidup!';
$_lang['commerce.not_ready_to_launch'] = 'Ada beberapa hal yang harus diperbaiki sebelum Anda bisa mengatur tokonya ke mode hidup.';
$_lang['commerce.set_mode'] = 'Mengatur ke Mode tes';
$_lang['commerce.set_to_test'] = 'Mengatur ke Mode tes';
$_lang['commerce.set_to_test.success'] = 'Selesai! Perdagangan sekarang diatur ke mode uji. Perhatikan bahwa saat berada dalam mode uji coba, Anda tidak dapat melihat atau mengekspor data langsung di dasbor.';
$_lang['commerce.set_to_live'] = 'Atur ke Mode Hidup';
$_lang['commerce.set_to_live.success'] = 'Selesai! perdagangan sekarang diatur ke mode hidup. Perhatikan bahwa data pengujian Anda tidak lagi terlihat di dasbor atau ekspor. Beralih kembali ke mode uji jika Anda perlu mengaksesnya.';
$_lang['commerce.set_to_disabled'] = 'Nonaktifkan toko Web';
$_lang['commerce.set_to_disabled.success'] = 'Selesai! perdagangan sekarang dinonaktifkan. Ini berarti keranjang, pemekrisaan dan aspek yang dilihat pelanggan lainnya dari toko tidak tersedia sampai Anda kembali ke mode uji atau mode hidup.';

// Generic fields
$_lang['commerce.general'] = 'General'; // used for tabs, overview/generic-style first tab usually
$_lang['commerce.properties'] = 'Milik';
$_lang['commerce.customer'] = 'Pelanggan';
$_lang['commerce.status'] = 'Status';
$_lang['commerce.sku'] = 'SKU';
$_lang['commerce.name'] = 'Nama';
$_lang['commerce.description'] = 'Deskripsi';
$_lang['commerce.price'] = 'Harga';
$_lang['commerce.price_cents'] = 'Harga (dalam sen)';
$_lang['commerce.price_percentage'] = 'Harga dalam persentase';
$_lang['commerce.price_type.simple'] = 'Price';
$_lang['commerce.price_type.sale'] = 'Sale Price';
$_lang['commerce.price_type.percentage_sale'] = 'Percentage Sale Price';
$_lang['commerce.price_type.quantity'] = 'Bulk Prices';
$_lang['commerce.price_type.user'] = 'User Price';
$_lang['commerce.price_type.usergroup'] = 'Usergroup Price';
$_lang['commerce.price_type_field.amount'] = 'Price';
$_lang['commerce.price_type_field.discount'] = 'Percentage Discount';
$_lang['commerce.price_type_field.from'] = 'Starts on';
$_lang['commerce.price_type_field.until'] = 'Expires on';
$_lang['commerce.price_type_field.min'] = 'Minimum';
$_lang['commerce.price_type_field.max'] = 'Maximum';
$_lang['commerce.price_type_field.user'] = 'Username';
$_lang['commerce.price_type_field.usergroup'] = 'Usergroup';
$_lang['commerce.free'] = 'Free';
$_lang['commerce.image'] = 'Image';
$_lang['commerce.image.description'] = 'The primary image for this product, which is shown in the checkout. Additional media can be added to the catalog.';
$_lang['commerce.image.select'] = 'Select'; // This opens the MODX browser
$_lang['commerce.image.url'] = 'Enter URL'; // This prompts the user to enter an image url
$_lang['commerce.image.url.prompt'] = 'Please enter (or paste) the URL to the image you would like to use. This can be a local or remote image.'; // This prompts the user to enter an image url
$_lang['commerce.stock'] = 'Persediaan';
$_lang['commerce.stock_infinite'] = 'Infinite Stock?';
$_lang['commerce.stock_infinite.desc'] = 'When enabled, this product is always available and stock management is skipped.';
$_lang['commerce.in_stock'] = '[[+num]] in stock';
$_lang['commerce.out_of_stock'] = 'out of stock';
$_lang['commerce.link'] = 'Link'; // as in URL
$_lang['commerce.comment'] = 'Comment';
$_lang['commerce.barcode'] = 'Barcode';
$_lang['commerce.total_sold'] = 'Total Terjual';
$_lang['commerce.quantity'] = 'Kuantitas';
$_lang['commerce.subtotal'] = 'Subtotal';
$_lang['commerce.total_and_due'] = 'Jumlah (Jatuh Tempo)';
$_lang['commerce.total_tax'] = 'Jumlah pajak';
$_lang['commerce.total_shipping'] = 'Total pengiriman';
$_lang['commerce.total'] = 'Jumlah';
$_lang['commerce.taxes'] = 'Pajak';
$_lang['commerce.tax_included'] = 'Pajak (Termasuk)';
$_lang['commerce.tax_detail_incl'] = '[[+percentage_formatted]] of [[+total_taxed_amount_formatted]]';
$_lang['commerce.tax_detail_excl'] = '[[+percentage_formatted]] over [[+total_taxed_amount_formatted]]';
$_lang['commerce.billing'] = 'Penagihan';
$_lang['commerce.shipping'] = 'Pengiriman';
$_lang['commerce.shipping_method'] = 'Metode pengiriman';
$_lang['commerce.allowed_shipping_methods'] = 'Allowed Shipping Methods';
$_lang['commerce.allowed_shipping_methods_desc'] = 'Restrict using this payment method to specific shipping methods by selecting them in this list. The payment method will not be available for other shipping methods once at least one option is selected. Leave empty to always allow this payment method.';
$_lang['commerce.total_before_tax'] = 'Total sebelum pajak';
$_lang['commerce.before_tax'] = 'Before Tax';
$_lang['commerce.total_ex_tax'] = 'Total Pajak Tidak Termasuk';
$_lang['commerce.ex_tax'] = 'Excluding Tax';
$_lang['commerce.total_due'] = 'Total Jatuh Tempo';
$_lang['commerce.total_quantity'] = 'Jumlah total';
$_lang['commerce.search_by_id'] = 'Temukan dengan ID';
$_lang['commerce.search_by_sku'] = 'Find by SKU or Barcode';
$_lang['commerce.search_by_name'] = 'Temukan berdasarkan Nama';
$_lang['commerce.search_by_address'] = 'Cari menurut Pelanggan/Alamat';
$_lang['commerce.search_by_delivery_type'] = 'Filter on Delivery Type';
$_lang['commerce.parent'] = 'Orang tua';
$_lang['commerce.active'] = 'Aktif';
$_lang['commerce.active_currency'] = 'Enabled for product pricing';
$_lang['commerce.active_currency.description'] = 'When enabled, you can set pricing in this currency when editing products. ';
$_lang['commerce.inactive'] = 'Tidak aktif';
$_lang['commerce.used_for'] = 'Used for';
$_lang['commerce.orders_between'] = 'Diizinkan untuk memesan';
$_lang['commerce.and_up'] = 'dan keatas';
$_lang['commerce.up_to'] = 'up to'; // e.g. "_up to_ 5 items in order", maximum
$_lang['commerce.on_specific_products'] = 'on specific products'; // used on discounts/coupons that only apply to specific products
$_lang['commerce.in_contexts'] = 'in context'; // followed by comma separated name of contexts
$_lang['commerce.minimum_order_total'] = 'Minimal. Jumlah pesanan';
$_lang['commerce.maximum_order_total'] = 'Maksimal. Jumlah pesanan';
$_lang['commerce.minimum_order_items'] = 'Min. Order Item Quantity';
$_lang['commerce.maximum_order_items'] = 'Max. Order Item Quantity';
$_lang['commerce.enabled_in'] = 'Masuk Diaktifkan';
$_lang['commerce.enabled_in_live'] = 'Diaktifkan pada Mode Hidup';
$_lang['commerce.enabled_in_test'] = 'Diaktifkan pada Test Mode';
$_lang['commerce.allowed_contexts'] = 'Allowed in contexts';
$_lang['commerce.allowed_contexts.desc'] = 'Leave empty to allow in all contexts. When restricting to the "mgr" context, it is only available to be used from the dashboard.';
$_lang['commerce.sortorder'] = 'Memesan';
$_lang['commerce.discount'] = 'Diskon';
$_lang['commerce.discounts'] = 'Discounts';
$_lang['commerce.method'] = 'Metode';
$_lang['commerce.method_not_available'] = 'Method Not Available';
$_lang['commerce.reference'] = 'Referensi';
$_lang['commerce.reference_incr'] = 'Reference increment';
$_lang['commerce.order_is_draft'] = 'Concept'; // Shown when looking at the order grid for drafts that don't have a reference (order number) yet
$_lang['commerce.amount'] = 'Jumlah';
$_lang['commerce.fee'] = 'Biaya';
$_lang['commerce.item'] = 'Memesan barang';
$_lang['commerce.items'] = 'Item Pemesanan';
$_lang['commerce.items_in_order'] = 'items in order';
$_lang['commerce.id'] = 'ID';
$_lang['commerce.order_id'] = 'ID pemesanan';
$_lang['commerce.customer_summary'] = 'Pelanggan';
$_lang['commerce.date'] = 'Tanggal';
$_lang['commerce.created_on'] = 'Created on';
$_lang['commerce.received_on'] = 'Received on';
$_lang['commerce.last_updated_on'] = 'Last updated on';
$_lang['commerce.created_by'] = 'Created by';
$_lang['commerce.last_updated_by'] = 'Terakhir Diupdate Oleh';
$_lang['commerce.completed_on'] = 'Completed on';
$_lang['commerce.availability'] = 'Tersedia';
$_lang['commerce.user'] = 'Pengguna';
$_lang['commerce.class_key'] = 'Mengetik';
$_lang['commerce.class_key.description'] = 'The type determines behaviour for the object. Different types may have different configuration, which will appear when you\'ve saved the object and the form reloaded.';
$_lang['commerce.object_saved'] = 'Disimpan!';
$_lang['commerce.object_deleted'] = 'Rekaman telah dihapus!';
$_lang['commerce.object_error_saving'] = 'Tidak bisa menyimpan objek. Informasi tambahan dapat ditemukan di MODX Error Log.';
$_lang['commerce.object_error_deleting'] = 'Tidak dapat menghapus catatan. Informasi tambahan dapat ditemukan di MODX Error Log.';
$_lang['commerce.module_error'] = 'Module Error';
$_lang['commerce.module_error.desc'] = '<p><b><i class="red icon icon-warning" aria-label="Warning"></i> Important: The last time this module was initialised, it caused an error.</b> This may indicate the module is not compatible with the current version of Commerce, or that it is not properly registered. It may also be a bug.  The module may not be compatible with the installed version of Commerce, or contains a bug. Because of the error, the module may not be working as expected.</p>
<pre><code>[[+error]]</code></pre>
<br>
<p>More information, including a trace, is available in the error log.</p>';
$_lang['commerce.close'] = 'Tutup'; // used for buttons to close modal windows
$_lang['commerce.save'] = 'Menyimpan'; // used for buttons to submit forms or modal windows
$_lang['commerce.delete'] = 'Menghapus'; // used for the submit button on delete forms
$_lang['commerce.delete_hard_message'] = 'This will completely delete the record from your database. It cannot be restored.';
$_lang['commerce.delete_soft_message'] = 'Ini akan mengarsipkan catatan. Ini berarti masih akan tersedia untuk pelaporan historis dan tujuan, tapi itu tidak akan terlihat lagi di dashboard. Hal ini tidak dapat dipulihkan dari dashboard.';
$_lang['commerce.none_yet'] = 'Belum ada.'; // Shown when there are no results. For example in the statuses grid if there are no status changes assigned to a status yet.
$_lang['commerce.removed'] = 'Dihapus';
$_lang['commerce.removed_on'] = 'Dihapus pada';
$_lang['commerce.removed_by'] = 'Dihapus oleh';
$_lang['commerce.item_not_found'] = 'The requested item could not be found.';
$_lang['commerce.email_note'] = 'Email note';
$_lang['commerce.shown_to_customer'] = 'This is shown to the customer during the checkout.';
$_lang['commerce.sent_in_email'] = 'This is included in the email sent to the customer after completing their order, and can include method-specific instructions or thank you messages. It is processed as a Twig template with access to all order information.';
$_lang['commerce.percentage_description'] = 'Percentage with up to 4 decimals (e.g. 2.5 for a 2,5% fee)';
$_lang['commerce.paid'] = 'Paid';
$_lang['commerce.unpaid'] = 'Unpaid';
$_lang['commerce.pending'] = 'Pending';
$_lang['commerce.pending_refund'] = 'Pending refund';
$_lang['commerce.is_expected_address'] = 'This is an unconfirmed address, based on geolocation or previous orders. It may be incorrect.';
$_lang['commerce.no_address_yet'] = 'No customer information is available yet.';
$_lang['commerce.order_details'] = 'Order details';
$_lang['commerce.context'] = 'Context';
$_lang['commerce.view_calculation'] = 'View calculation';
$_lang['commerce.shipment_empty'] = 'There are no products in this shipment.';
$_lang['commerce.translation_placeholder'] = 'Enter your ([[+lang]]) translation here...';

// Generic grid
$_lang['commerce.grid.no_results'] = 'Tidak ada hasil ditemukan.';
$_lang['commerce.grid.no_results.orders'] = 'Tidak ada perintah yang ditemukan. Mencoba mencari istilah yang berbeda atau penyaringan pada status yang berbeda.';
$_lang['commerce.limit'] = 'Batas';
$_lang['commerce.actions'] = 'Tindakan'; // Shown as a menu button on grids
$_lang['commerce.page'] = 'Halaman';
$_lang['commerce.apply_filter'] = 'Terapkan Filter';
$_lang['commerce.sort_by'] = 'Klik untuk disortir oleh [[+name]]';
$_lang['commerce.sort_asc'] = 'Urutkan hasil dalam urutan menaik';
$_lang['commerce.sort_desc'] = 'Urutkan hasil dalam urutan';

// Order-related actions / menus
$_lang['commerce.orders'] = 'Pesanan';
$_lang['commerce.order_header'] = 'Pesanan #[[+id]]';
$_lang['commerce.order_header_ref'] = 'Order [[+reference]]';
$_lang['commerce.order.view_details'] = 'Lihat Rincian';
$_lang['commerce.order.quick_view_details'] = 'Lihat Rincian Cepat';
$_lang['commerce.order.item_count'] = '[[+quantity]]&nbsp;items';
$_lang['commerce.order.plus_x_items'] = 'Plus [[+quantity]] other items'; // Used in the dashboard when not all items are shown in the summary
$_lang['commerce.order.overview'] = 'Peninjaun secara luas';
$_lang['commerce.order.messages'] = 'Pesan';
$_lang['commerce.order.messages_title'] = 'Pesan untuk Pesanan #[[+id]]';
$_lang['commerce.order.send_message'] = 'Kirim Pesan';
$_lang['commerce.order.edit_message'] = 'Sunting Pesan';
$_lang['commerce.order_summary'] = 'Ringkasan Pesanan';
$_lang['commerce.order'] = 'Perintah';
$_lang['commerce.order.create'] = 'Create Order';
$_lang['commerce.order.create.status.description'] = 'Select a status for the order. Orders can only be created with a status in the Draft state.';
$_lang['commerce.order.create.currency.description'] = 'Select a currency for the order. If the preferred currency isn\'t listed, ensure it\'s "Enabled for product pricing" in the configuration tab.';
$_lang['commerce.order.create.user.description'] = 'Select a user to be the customer for the order.';

$_lang['commerce.order_date'] = 'Order Date';
$_lang['commerce.order_title'] = 'Pesanan #[[+id]]';
$_lang['commerce.status_updated_on'] = 'Pembaruan Status Pada';
$_lang['commerce.status_updated_by'] = 'Pembaruan Status Oleh';
$_lang['commerce.menu.orders_draft'] = 'Rancangan';
$_lang['commerce.menu.orders_processing'] = 'Sedang diproses';
$_lang['commerce.menu.orders_completed'] = 'Selesai';
$_lang['commerce.menu.orders_cancelled'] = 'Dibatalkan';
$_lang['commerce.menu.orders_unknown'] = 'Tidak diketahui';

// Order logs
$_lang['commerce.order.log'] = 'Log';
$_lang['commerce.order.log_title'] = 'Log untuk Pesanan #[[+id]]';
$_lang['commerce.log.public'] = 'Umum?';
$_lang['commerce.log.message'] = 'Log Pesan';
$_lang['commerce.log.action_by'] = 'Action by';

// Order messages
$_lang['commerce.recipient'] = 'Penerima';
$_lang['commerce.recipient.description'] = 'Siapa yang mengirim email ke. Beberapa penerima yang didukung dengan memisahkan alamat email dengan koma. Ketika anda meninggalkan ini kosong, ia akan menggunakan email yang disediakan pada alamat penagihan pelanggan.';
$_lang['commerce.bcc'] = 'BCC';
$_lang['commerce.bcc.description'] = 'Alamat email tambahan untuk menerima salinan kosong dari email. Beberapa penerima yang didukung dengan memisahkan alamat email dengan koma.';
$_lang['commerce.from'] = 'Dari';
$_lang['commerce.sent'] = 'Dikirim';
$_lang['commerce.message_key'] = 'Message Key';
$_lang['commerce.message_key.description'] = 'Optional: Set a unique key here for this type of message. This allows modules that modify emails to recognise which is being sent.';
$_lang['commerce.attach_invoice'] = 'Attach Invoice';
$_lang['commerce.attach_invoice.description'] = 'When enabled, PDF invoice generation is set up properly, and an invoice has been created *before* this message is sent, the invoice will be attached.';
$_lang['commerce.send_async'] = 'Send Asynchronously';
$_lang['commerce.send_async.description'] = 'When enabled, the email will be sent through the Commerce Scheduler in a separate background process. This is recommended for emails triggered by the checkout to avoid a performance penalty. Because the scheduler (cron job) only triggers once a minute, it will take up to a minute longer for emails to arrive when sent. When disabled, or if the scheduler is not configured properly, emails will still be sent synchronously.';
$_lang['commerce.message_was_sent'] = 'Pesan terkirim!';
$_lang['commerce.message_error_sending'] = 'Ada kesalahan saat mengirim pesan. Silahkan cek error log untuk rincian.';
$_lang['commerce.message_not_found'] = 'Pesan tidak bisa ditemukan, atau sudah dikirim.';
$_lang['commerce.content'] = 'Konten';
$_lang['commerce.content_description'] = 'The Twig template to use for generating the content. Please refer to the documentation for detailed information on the available data and structures. To include templates from a file, use the extends tag like this: {% extends "path/to/template.twig" %} ';
$_lang['commerce.create_message'] = 'Menulis pesan';
$_lang['commerce.view_message_content'] = 'Lihat pesan';
$_lang['commerce.message_not_sent'] = '<em>Tidak terkirim</em>';
$_lang['commerce.message.send_now'] = 'Kirimkan pesan segera';
$_lang['commerce.message.send_now.description'] = 'Hapus centang untuk menyimpan pesan sebagai draft, sehingga dapat dikirim secara manual di waktu lain kali.';
$_lang['commerce.email.subject'] = 'Subyek';
$_lang['commerce.email.settings'] = 'Pengaturan email';
$_lang['commerce.email.settings_description'] = 'Ketika status berubah aksi dijalankan, pesan email yang baru akan dijadwalkan dan dikirim melalui Pesan Order. <a href="https://docs.modmore.com/en/Commerce/v1/Statuses/Email_Action.html" target="_blank">Baca lebih lanjut tentang Tindakan Email</a>';
$_lang['commerce.comOrderEmailMessage'] = 'Pesan e-mail';
$_lang['commerce.send_comOrderEmailMessage'] = 'Buat Pesan di E-mail';
$_lang['commerce.comOrderInternalMessage'] = 'Catatan Internal';
$_lang['commerce.send_comOrderInternalMessage'] = 'Buat Catatan Internal';
$_lang['commerce.email.order_rcvd.header'] = 'Terima kasih atas pesanan anda!';
$_lang['commerce.email.order_rcvd.subject'] = 'Thanks for your order at [[+name]] (Order [[+id]])';
$_lang['commerce.email.order_rcvd.preheader'] = 'We\'ve received your order at [[+name]] with reference [[+id]].';
$_lang['commerce.email.order_rcvd.hello'] = 'Hai [[+name]],';
$_lang['commerce.email.order_rcvd.received'] = 'We\'ve received your order at [[+name]] with reference <b>[[+id]]</b>. A summary of your order is included below.';
$_lang['commerce.email.order_rcvd.footnote'] = 'Ketika pesanan anda sudah jalan, kami akan mengirimkan email kepada anda.';

$_lang['commerce.email.order_rcvdmerch.header'] = 'New Order [[+id]] by [[+name]]';
$_lang['commerce.email.order_rcvdmerch.subject'] = 'New Order [[+id]] at [[+site_name]] by [[+name]]';
$_lang['commerce.email.order_rcvdmerch.preheader'] = 'Pesanan baru diterima dari [[+name]] di [[+site_name]].';
$_lang['commerce.email.order_rcvdmerch.received'] = '[[+name]] sudah ditempatkan sebuah pesanan baru di [[+site_name]] untuk total dari [[+total]]. Rincian pesanan termasuk yang di bawah ini.';
$_lang['commerce.email.order_rcvdmerch.view_order_in_manager'] = 'Lihat & kelola pesanan ini di dashboard anda.';

$_lang['commerce.email.order_created.header'] = 'A new order has been created for you.';
$_lang['commerce.email.order_created.subject'] = 'New Order Created - Confirmation and Payment Requested';
$_lang['commerce.email.order_created.preheader'] = 'New Order Created - Payment Requested';
$_lang['commerce.email.order_created.hello'] = 'Hi [[+name]],';
$_lang['commerce.email.order_created.request_payment'] = 'The order details are included below. After confirming that everything is correct, you can <a href="[[+payment_url]]" target="_blank" rel="noopener">pay for the order</a>.';

$_lang['commerce.email.shipping.subject'] = 'Your [[+name]] order is on its way! ([[+id]])';
$_lang['commerce.email.shipping.preheader'] = 'Your order at [[+name]] has been prepared and is ready to ship.';
$_lang['commerce.email.shipping.header'] = 'Order anda sedang berjalan!';
$_lang['commerce.email.shipping.hello'] = 'Hai [[+name]]';
$_lang['commerce.email.shipping.onitsway'] = 'Your order <b>[[+id]]</b> is on its way! We\'ve packed it up, and will hand it over to the shipping provider shortly.';
$_lang['commerce.email.shipping.tracking_reference'] = 'Tracking reference: [[+reference]]';
$_lang['commerce.email.shipping.tracking_link'] = 'Track your order';
$_lang['commerce.email.shipping.footnote'] = 'Jika anda tidak puas dengan pembelian anda, silakan hubungi dukungan pelanggan kami sehingga kami dapat memperbaikinya.';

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
$_lang['commerce.product'] = 'Produk';
$_lang['commerce.product_title'] = 'Produk [[+sku]]';
$_lang['commerce.product.order_items'] = 'Pesan dengan Produk ini';
$_lang['commerce.product.overview'] = 'Ikhtisar';
$_lang['commerce.products'] = 'Produk';
$_lang['commerce.all_products'] = 'Semua produk';
$_lang['commerce.bundle_products'] = 'Bundel';
$_lang['commerce.product_summary'] = 'Ringkasan Produk';
$_lang['commerce.target'] = 'Target';
$_lang['commerce.orderitem.add'] = 'Tambahkan Item Pemesanan';
$_lang['commerce.orderitem.edit'] = 'Edit Item Pemesanan';
$_lang['commerce.orderitem.delete'] = 'Hapus Item Pemesanan';
$_lang['commerce.orderitem.unlink_warning'] = 'Unlinking Product';
$_lang['commerce.orderitem.unlink_warning_desc'] = 'This order item is currently linked to a product. Editing this form directly will unlink it.';
$_lang['commerce.product.add'] = 'Tambahkan Produk';
$_lang['commerce.product.edit'] = 'Edit Produk';
$_lang['commerce.product.update'] = 'Update Product';
$_lang['commerce.product.duplicate'] = 'Produk duplikat';
$_lang['commerce.product.duplicate_failed'] = 'Terjadi kesalahan saat mencoba untuk menduplikat produk asli.';
$_lang['commerce.product.view_details'] = 'Lihat detail Produk';
$_lang['commerce.product.view'] = 'Lihat Produk';
$_lang['commerce.product.select'] = 'Pilih produk';
$_lang['commerce.product.edit_in_catalog'] = 'Edit di bagian katalog';
$_lang['commerce.product.sold_count'] = '[[+quantity]]&nbsp;items';
$_lang['commerce.product.delete'] = 'Hapus Produk';
$_lang['commerce.product.delete_named'] = 'Hapus Produk "[[+name]]" ([[+sku]], #[[+id]])';
$_lang['commerce.product.not_found'] = 'Produk yang diminta tidak dapat ditemukan.';
$_lang['commerce.resourceproduct.target'] = 'Resource ID';
$_lang['commerce.resourceproduct.target_desc'] = 'ID Sumber daya obyek bahwa produk ini mengambil informasi dari. Kode SKU produk, Nama, Deskripsi dan Harga yang secara otomatis diambil ketika produk ini ditambahkan ke keranjang, atau produk rekaman disimpan.';
$_lang['commerce.comProduct'] = 'Produk';
$_lang['commerce.add_comProduct'] = 'Tambahkan Produk';
$_lang['commerce.comResourceProduct'] = 'Resource Product';
$_lang['commerce.add_comResourceProduct'] = 'Tambahkan sumber daya produk';
$_lang['commerce.comProductBundle'] = 'Bundel Produk';
$_lang['commerce.add_comProductBundle'] = 'Tambah Bundel Produk';
$_lang['commerce.comProductMatrixProduct'] = 'Product in a Product Matrix';

// Dashboard
$_lang['commerce.dashboard'] = 'Dasbor';
$_lang['commerce.last_5_orders'] = '5 Pesanan Terakhir';
$_lang['commerce.top_5_products'] = '5 Pesanan Teratas';

// Payment methods
$_lang['commerce.payment_method'] = 'Metode Pembayaran';
$_lang['commerce.add_payment_method'] = 'Tambah sebuah Metode Pembayaran';
$_lang['commerce.new_payment_method'] = 'Metode Pembayaran Baru';
$_lang['commerce.edit_payment_method'] = 'Sunting Metode Pembayaran';
$_lang['commerce.delete_payment_method'] = 'Hapus Metode Pembayaran';
$_lang['commerce.delete_payment_method_named'] = 'Hapus Metode Pembayaran "[[+name]]" (#[[+id]])';
$_lang['commerce.comPaymentMethod'] = 'Metode Pembayaran Standar';
$_lang['commerce.gateway'] = 'Pintu gerbang';
$_lang['commerce.paid_with'] = 'Paid with';
$_lang['commerce.class'] = 'Kelas';

// Statuses
$_lang['commerce.color'] = 'Warna';
$_lang['commerce.add_status'] = 'Tambah sebuah Status';
$_lang['commerce.edit_status'] = 'Sunting Status';
$_lang['commerce.new_status'] = 'Status Baru';
$_lang['commerce.delete_status'] = 'Hapus Status';
$_lang['commerce.delete_status_named'] = 'Hapus Status "[[+name]]" (#[[+id]])';
$_lang['commerce.state'] = 'Order State';
$_lang['commerce.state_new'] = 'Rancangan';
$_lang['commerce.state_draft'] = 'Rancangan';
$_lang['commerce.state_processing'] = 'Sedang diproses';
$_lang['commerce.state_completed'] = 'Lengkap';
$_lang['commerce.state_cancelled'] = 'Dibatalkan';
$_lang['commerce.state_refunded'] = 'Dikembalikan';
$_lang['commerce.status_label'] = 'Status Label';
$_lang['commerce.status_set_default_draft'] = 'Ditetapkan sebagai orde status baru';
$_lang['commerce.status_set_default_draft.wrong_state'] = 'Disediakan status tidak diatur ke draft negara.';
$_lang['commerce.status_set_default_draft.updated'] = 'Status <b>[[+status]]</b> diterapkan sekarang sebagai rancangan status biasa. Pesanan baru akan dibuat selama pemeriksaan sekarang memegang status ini sampai pembayaran diterima.';
$_lang['commerce.status_is_default_draft'] = 'Used for new customer orders';
$_lang['commerce.status_change_is_paid_default'] = 'Processed when a customer completes an order';
$_lang['commerce.set_paid_change'] = 'Use when a customer completes an order';
$_lang['commerce.set_paid_change.wrong_source'] = 'Tidak bisa mengatur default perubahan status untuk membayar pesanan, karena disediakan perubahan status tidak berasal dari baru status pesanan.';
$_lang['commerce.set_paid_change.updated'] = 'Perbarui status pembayaran biasa berubah menjadi <b>[[+change]]</b>. Saat pesanan baru sudah dibayar, perubahan status akan dijalankan.';
// Status
$_lang['commerce.status_not_found'] = 'Status tidak ditemukan.';
$_lang['commerce.status.name_description'] = 'Nama yang ditampilkan di merchant dashboard dan juga pelanggan.';
$_lang['commerce.status.color_description'] = 'Warna status ini akan muncul di merchant dashboard. Menentukan kode warna heksadesimal, seperti #DDD atau #ff9900.';
$_lang['commerce.status.color_error'] = 'Warna harus dalam format heksadesimal.';
$_lang['commerce.status.state_description'] = 'Negara menentukan jenis pesanan, yang mempengaruhi kemungkinan perubahan dan tindakan-tindakan yang dapat dilakukan tentang hal itu. Untuk sebagian besar status, ini perlu Pengolahan atau Selesai.';
// Status Change
$_lang['commerce.statuschange'] = 'Perubahan Status';
$_lang['commerce.statuschanges'] = 'Status berubah';
$_lang['commerce.change_not_found'] = 'Perubahan Status tidak ditemukan.';
$_lang['commerce.change_status'] = 'Perubahan Status: ';
$_lang['commerce.status_changed'] = 'Status pesanan sudah diperbaharui dari [[+from]] ke [[+to]].';
$_lang['commerce.status_not_changed_error'] = 'Uh oh, ada sesuatu yang salah dan mengubah status pesanan.';
$_lang['commerce.statuschange.notavailable'] = 'Yang diminta perubahan status itu tidak ditemukan, atau tidak tersedia untuk pesanan ini. Mungkin status pesanan sudah diperbarui.';
$_lang['commerce.status.add_change'] = 'Tambahkan perubahan status';
$_lang['commerce.statuschange.manage'] = 'Manage Status Change and Actions';
$_lang['commerce.statuschange.edit'] = 'Edit perubahan status';
$_lang['commerce.statuschange.delete'] = 'Hapus perubahan status';
$_lang['commerce.delete_statuschange_named'] = 'Hapus Status Perubahan "[[+name]]" (#[[+id]])';
$_lang['commerce.status.add_change_title'] = 'Tambah Status Perubahan dari [[+source]]';
$_lang['commerce.statuschange.name_description'] = 'Nama ini ditampilkan di merchant dashboard ketika melihat perintah yang ada di sumber status.';
$_lang['commerce.statuschange.target'] = 'Target Status';
$_lang['commerce.statuschange.target_description'] = 'Ketika perubahan status dan perubahan yang telah dijalankan, ini adalah status pemesanan akan ditempatkan di.';
$_lang['commerce.statuschange.source'] = 'Source Status';
$_lang['commerce.statuschange.source_description'] = 'The initial status that you can fire this status change from.';
$_lang['commerce.statuschangeaction'] = 'Perubahan Status Tindakan';
$_lang['commerce.statuschangeactions'] = 'Perubahan Status Tindakan';
$_lang['commerce.statuschangeaction.add'] = 'Menambahkan Perubahan Status Tindakan';
$_lang['commerce.statuschangeaction.edit'] = 'Edit Status Aksi Perubahan';
$_lang['commerce.statuschangeaction.delete'] = 'Menghapus Status Aksi Perubahan';
$_lang['commerce.delete_statuschangeaction_named'] = 'Hapus Status Perubahan Tindakan "[[+name]]" (#[[+id]])';
$_lang['commerce.comStatusChangeActionEmail'] = 'Kirimkan email';
$_lang['commerce.add_comStatusChangeActionEmail'] = 'Kirimkan email';
$_lang['commerce.comStatusChangeActionEvent'] = 'Peristiwa Pemicu';
$_lang['commerce.event_name'] = 'Event Name';
$_lang['commerce.event_name.description'] = 'The string representation (constants not supported) for the event to fire. This should be sufficiently unique and should NOT be a core event to ensure modules work as expected.';
$_lang['commerce.add_comStatusChangeActionEvent'] = 'Tambahkan Acara aksi pemicu';
$_lang['commerce.comStatusChangeActionInvoice'] = 'Create PDF Invoice';
$_lang['commerce.add_comStatusChangeActionInvoice'] = 'Create PDF Invoice';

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
$_lang['commerce.tax'] = 'Pajak';
$_lang['commerce.vat'] = 'VAT';
$_lang['commerce.tax_collected'] = 'Pajak Yang Dikumpulkan';
$_lang['commerce.tax_rate'] = 'Tarif pajak';
$_lang['commerce.tax_rate_key'] = 'Tarif kunci';
$_lang['commerce.tax_rate_percentage'] = 'Persentase';
$_lang['commerce.tax_rates'] = 'Tarif pajak';
$_lang['commerce.tax_rates_intro'] = 'Modul terutama bertanggung jawab untuk Tarif Pajak yang berbeda yang digunakan dalam Perdagangan. Mereka mengelola sendiri pajak tarif dan ketika menerapkannya. Bagian ini berfungsi sebagai cara untuk melihat tarif pajak dan internal kunci.';
$_lang['commerce.add_tax_rate'] = 'Tambahkan tarif pajak';
$_lang['commerce.edit_tax_rate'] = 'Edit tarif pajak';
$_lang['commerce.taxed_amount'] = 'Jumlah Pajak'; // The amount that the tax was calculated over, i.e. the base amount
$_lang['commerce.tax_amount'] = 'Jumlah pajak'; // The amount of tax collected
$_lang['commerce.percentage'] = 'Persentase';
$_lang['commerce.is_inclusive'] = 'Pajak Pemasukan'; // Boolean yes/no if the tax was added on top of the base amount, or if it was calculated as a part of it

$_lang['commerce.tax_group'] = 'Pajak Grup'; // Tax groups are a type of tax category. They are assigned to a product, and contain Tax Rules that dynamically determine the tax rate to be charged.
$_lang['commerce.tax_groups'] = 'Kelompok pajak';
$_lang['commerce.number_of_rules'] = '# Peraturan'; // the count of tax rules assigned to a tax group
$_lang['commerce.add_tax_group'] = 'Tambahkan Pajak Grup';
$_lang['commerce.edit_tax_group'] = 'Sunting Pajak Grup';
$_lang['commerce.delete_tax_group'] = 'Hapus Grup Pajak';
$_lang['commerce.delete_tax_group_named'] = 'Hapus Grup Pajak "[[+name]]" (#[[+id]])';
$_lang['commerce.set_default_tax_group'] = 'Set as default tax group';
$_lang['commerce.set_default_tax_group.updated'] = 'The default tax group has been set to [[+tax_group]]!';
$_lang['commerce.tax_group_not_found'] = 'The requested Tax Group could not be found.';
$_lang['commerce.manage_tax_rules'] = 'Kelola Peraturan Pajak';
$_lang['commerce.tax_rules'] = 'Aturan Pajak';
$_lang['commerce.priority'] = 'Prioritas';
$_lang['commerce.condition'] = 'Kondisi';
$_lang['commerce.condition_field'] = 'Nama bidang';
$_lang['commerce.condition_value'] = 'Nilai';
$_lang['commerce.conditions'] = 'Kondisi';
$_lang['commerce.conditions.desc'] = 'The conditions for this rule to be used. All listed conditions must be true, or the next rule will be used instead. For the field name, you can optionally prefix with "shipping_address.", "billing_address.", or "order." to target specific data. You can also target custom properties with a "properties." prefix, and combine them like "shipping_address.properties.". Custom order fields can be accessed with a "order_field." prefix. Without any prefixes, the condition will first check for a matching field in the order, then the billing address, and finally the expected address.';
$_lang['commerce.rate_provider'] = 'Penilaian Penyedia'; // The Rate Provider is an entity that handles determining the actual tax rate. Each rule in a group is assigned to a tax provider, such as EU VAT, TaxJar or Manual. While the tax rules determine when a rate provider is called (and with what options), the rate provider is the place where the actual tax percentage is determined.
$_lang['commerce.rate_provider_options'] = 'Pilihan Penilaian Penyedia';
$_lang['commerce.rate_provider.manual'] = 'Penilaian Pajak Manual';
$_lang['commerce.rate_provider.euvat'] = 'Tarif Pajak Uni Eropa';
$_lang['commerce.rate_provider.taxjar'] = 'Pajak Penjualan US (melalui TaxJar)';
$_lang['commerce.add_tax_rule'] = 'Tambah Aturan Pajak';
$_lang['commerce.edit_tax_rule'] = 'Sunting Aturan Pajak';
$_lang['commerce.delete_tax_rule'] = 'Hapus Aturan Pajak';
$_lang['commerce.delete_tax_rule_named'] = 'Hapus Aturan Pajak #[[+id]]';

$_lang['commerce.condition.always'] = 'Selalu';
$_lang['commerce.condition.never'] = 'Tidak pernah';
$_lang['commerce.condition.equals'] = 'sama dengan';
$_lang['commerce.condition.not_equals'] = 'tidak sama dengan';
$_lang['commerce.condition.in'] = 'itu termasuk';
$_lang['commerce.condition.not_in'] = 'itu tidak termasuk';
$_lang['commerce.condition.empty'] = 'kosong';
$_lang['commerce.condition.not_empty'] = 'tidak kosong';
$_lang['commerce.condition.greater_than'] = 'lebih besar dari';
$_lang['commerce.condition.less_than'] = 'kurang dari';
$_lang['commerce.condition.in_european_union'] = 'di dalam Uni Eropa';
$_lang['commerce.condition.not_in_european_union'] = 'tidak ada di Uni Eropa';

// Transactions
$_lang['commerce.manual_transaction'] = 'Manual transaction';
$_lang['commerce.add_manual_transaction'] = 'Add Manual Transaction';
$_lang['commerce.add_manual_transaction.description'] = 'When creating a manual transaction, Commerce does not automatically transfer any money. Use this if you have refunded (part of) an order. The order status will not be automatically changed. The order payment status (refund due, paid, or unpaid) will be updated after creating or updating a transaction.';
$_lang['commerce.edit_transaction'] = 'Edit transaction';
$_lang['commerce.transaction'] = 'Transaksi';
$_lang['commerce.transactions'] = 'Transaksi';
$_lang['commerce.transaction_status.0'] = 'Tidak diketahui';
$_lang['commerce.transaction_status.1'] = 'Gagal';
$_lang['commerce.transaction_status.2'] = 'Dibatalkan';
$_lang['commerce.transaction_status.3'] = 'Baru';
$_lang['commerce.transaction_status.4'] = 'Pengolahan';
$_lang['commerce.transaction_status.5'] = 'Selesai';
$_lang['commerce.transaction_description'] = 'Pesan [[+order]] di [[+site_name]]';
$_lang['commerce.transaction_fee'] = 'Biaya transaksi';
$_lang['commerce.view_transaction'] = 'Melihat rincian transaksi';
$_lang['commerce.view_transaction_log'] = 'View transaction log';
$_lang['commerce.transaction_gateway_information'] = 'Rincian Metode Pembayaran';
$_lang['commerce.transactionlog.source'] = 'Source';
$_lang['commerce.transactionlog.source_checkout'] = 'Checkout';
$_lang['commerce.transactionlog.source_webhook'] = 'Webhook';
$_lang['commerce.transactionlog.source_gateway'] = 'Gateway';
$_lang['commerce.transactionlog.source_internal'] = 'Internal';
$_lang['commerce.transactionlog.source_dashboard'] = 'Dashboard';

// Menus
$_lang['commerce.menu.configuration'] = 'Konfigurasi';
$_lang['commerce.menu.configuration_general'] = 'Umum';
$_lang['commerce.menu.configuration_statuses'] = 'Status';
$_lang['commerce.menu.configuration_payment_methods'] = 'Metode pembayaran';
$_lang['commerce.menu.configuration_shipping_methods'] = 'Metode Pengiriman';
$_lang['commerce.menu.configuration_modules'] = 'Modul';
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
$_lang['commerce.about.l1'] = 'Commerce is a powerful MODX extra to help you sell online, developed by <a href="https://www.modmore.com/commerce/" target="_blank" rel="noopener">modmore</a> since 2015.';
$_lang['commerce.about.open_source_libraries'] = 'Open Source Libraries';
$_lang['commerce.about.open_source_libraries.intro'] = 'Commerce makes use of various open source libraries. We\'re very grateful to each and every maintainer and contributor for the work they do on their respective libraries, and for making them available for others to use. Below you\'ll find a list of currently installed PHP libraries with the specific version number, license, and a link to learn more if available.';
$_lang['commerce.about.open_source_libraries.others'] = 'Other libraries that are used in Commerce include:';

// Address fields
$_lang['commerce.address'] = 'Alamat';
$_lang['commerce.address.name'] = 'Nama lengkap';
$_lang['commerce.address.fullname'] = 'Full Name';
$_lang['commerce.address.firstname'] = 'Nama depan';
$_lang['commerce.address.lastname'] = 'Nama belakang';
$_lang['commerce.address.email'] = 'Alamat email';
$_lang['commerce.address.company'] = 'Perusahaan';
$_lang['commerce.address.address'] = 'Alamat';
$_lang['commerce.address.address1'] = 'Address';
$_lang['commerce.address.address2'] = 'Alamat (jalur2)';
$_lang['commerce.address.address3'] = 'Alamat (jalur 3)';
$_lang['commerce.address.zip'] = 'Kode pos';
$_lang['commerce.address.city'] = 'Kota';
$_lang['commerce.address.state'] = 'Negara';
$_lang['commerce.address.country'] = 'Negara';
$_lang['commerce.address.phone'] = 'Nomor telepon';
$_lang['commerce.address.mobile'] = 'Mobile';
$_lang['commerce.address.optional'] = '(opsional)';
$_lang['commerce.address.notes'] = 'Catatan';
$_lang['commerce.country'] = 'Country';
$_lang['commerce.countries'] = 'Negara-negara';
$_lang['commerce.weight'] = 'Berat badan';
$_lang['commerce.weight_unit'] = 'Satuan Berat';
$_lang['commerce.weights'] = 'Berat badan';
$_lang['commerce.weight_from'] = 'Dari berat badan';
$_lang['commerce.weight_until'] = 'Berat hingga';
$_lang['commerce.min_weight'] = 'Minimal Order Berat Badan'; // The minimum weight for an order to have access to this shipping method
$_lang['commerce.max_weight'] = 'Maksimal Order Berat Badan'; // The minimum weight for an order to have access to this shipping method

// Delivery types
$_lang['commerce.checkout_description'] = 'Lihat deskripsi';
$_lang['commerce.checkout_description_description'] = 'Deskripsi singkat ditampilkan selama checkout ketika pelanggan diminta untuk memberikan metode pengiriman untuk produk dengan jenis pengiriman.';
$_lang['commerce.delivery'] = 'Delivery';
$_lang['commerce.delivery_type'] = 'Jenis Pengiriman';
$_lang['commerce.delivery_types'] = 'Jenis Pengiriman';
$_lang['commerce.set_default_delivery_type'] = 'Set sebagai default';
$_lang['commerce.set_default_delivery_type.updated'] = 'Jenis pengiriman standar sudah ditetapkan untuk [[+delivery_type]]!';
$_lang['commerce.delivery_type_not_found'] = 'Tidak bisa menemukan jenis pengiriman yang diminta';
$_lang['commerce.delivery_type.shipping_desc'] = 'Produk dan metode pengiriman yang terhubung melalui jenis pengiriman. Metode pengiriman akan tersedia untuk digunakan pada pesanan yang berisi produk-produk dengan pengiriman yang sama jenis.';
$_lang['commerce.delivery_type.product_desc'] = 'Produk dan metode pengiriman yang terhubung melalui jenis pengiriman. Metode pengiriman yang terkait dengan pilihan jenis pengiriman akan tersedia di kasir.';
$_lang['commerce.delivery_types.add'] = 'Tamha Jenis Pengiriman';
$_lang['commerce.delivery_types.edit'] = 'Sunting Jenis Pengiriman';
$_lang['commerce.delivery_types.delete'] = 'Hapus Jenis Pengiriman';
$_lang['commerce.delivery_types.delete_named'] = 'Hapus Jenis Pengiriman "[[+name]]" (#[[+id]])';
$_lang['commerce.add_comDeliveryType'] = 'Tambah Jenis Pengiriman Standar';
$_lang['commerce.comDeliveryType'] = 'Jenis Pengiriman Standar';
$_lang['commerce.delivery_type.shipping_step'] = 'Show shipping step';
$_lang['commerce.delivery_type.shipping_step.description'] = 'For orders containing products with this delivery type set, should the shipping step be shown in the checkout? When you choose "required", the shipping step is always shown, with "never" it is always hidden and the cheapest matching shipping method is automatically selected, and "depends" will show the shipping step only if there are more than one shipping options available for the order.';
$_lang['commerce.delivery_type.shipping_step.required'] = 'Required';
$_lang['commerce.delivery_type.shipping_step.depends'] = 'Depends';
$_lang['commerce.delivery_type.shipping_step.never'] = 'Never';
// Shipping methods
$_lang['commerce.shippingmethods'] = 'Metode Pengiriman';
$_lang['commerce.shippingmethods.add'] = 'Tambah Metode Pengiriman';
$_lang['commerce.shippingmethods.edit'] = 'Sunting Metode Pengiriman';
$_lang['commerce.shippingmethods.delete'] = 'Hapus Metode Pengiriman';
$_lang['commerce.shippingmethods.delete_named'] = 'Hapus Metode Pengiriman "[[+name]]" (#[[+id]])';
$_lang['commerce.shippingmethods.name_description'] = 'Nama metode pengiriman seperti yang disajikan kepada pelanggan.';
$_lang['commerce.shippingmethods.description_description'] = 'Opsional lagi keterangan bahwa pelanggan mendapat untuk melihat ketika memilih metode pengiriman (tergantung pada desain checkout).';
$_lang['commerce.shippingmethods.pricing'] = 'Harga';
$_lang['commerce.shippingmethods.price_description'] = 'Tetap harga-biaya untuk metode pengiriman dalam sen.';
$_lang['commerce.shippingmethods.price_percentage_description'] = 'Persentase dari total order yang harus dibebankan untuk metode pengiriman. Ini didefinisikan sebagai jumlah sampai dengan 4 desimal (misalnya 2.5 2.5% fee).';
$_lang['commerce.shippingmethods.availability'] = 'Ketersediaan';
$_lang['commerce.shippingmethods.countries.description'] = 'Daftar dipisahkan koma kode negara untuk mengaktifkan metode pengiriman.';
$_lang['commerce.comShippingMethod'] = 'Metode Pengiriman Standar';
$_lang['commerce.add_comShippingMethod'] = 'Tambah Metode Pengiriman Standar';
$_lang['commerce.comShippingMethodByCountry'] = 'Metode Pengiriman Khusus Negara';
$_lang['commerce.comShippingMethodByWeight'] = 'Metode Pengiriman Khusus Berat';
$_lang['commerce.add_comShippingMethodByWeight'] = 'Tambahkan Metode Pengiriman Khusus Berat';
$_lang['commerce.add_comShippingMethodByCountry'] = 'Tambah Metode Pengiriman Khusus Negara';

// Shipments
$_lang['commerce.shipments'] = 'Pengiriman';
$_lang['commerce.shipment'] = 'Pengiriman';
$_lang['commerce.shipment.add'] = 'Tambahkan Pengiriman';
$_lang['commerce.shipment.edit'] = 'Sunting Pengiriman';
$_lang['commerce.shipment.delete'] = 'Delete Shipment';
$_lang['commerce.shipment.still_in_use'] = 'The shipment still has items, so it cannot be deleted.';
$_lang['commerce.shipment.cant_edit'] = 'It\'s not possible to edit an order that has been archived or cancelled. Change the order to a different status, or create a new order instead.';
$_lang['commerce.tracking_reference'] = 'Kode Pelacakan';
$_lang['commerce.shipment_type'] = 'Shipment Type';
$_lang['commerce.shipment_type.description'] = 'Extendable shipment types allow (automated) delivery or fulfilment processes. When a shipment type is assigned, additional configuration may become available on the associated delivery type, and/or products that use the delivery type.';
$_lang['commerce.comOrderShipment'] = 'Standard Shipment';

// Editing address
$_lang['commerce.edit_address'] = 'Edit address';
$_lang['commerce.add_address'] = 'Add [[+type]]';
$_lang['commerce.address_type'] = 'Address Type';

// Configuration checklist
$_lang['commerce.checklist.success'] = 'Kelihatan baik!';
$_lang['commerce.checklist.warning'] = 'Peringatan';
$_lang['commerce.checklist.error'] = 'Kesalahan';
$_lang['commerce.checklist.products'] = 'Produk Dibuat';
$_lang['commerce.checklist.products_failed'] = 'Kamu belum membuat beberapa produk. <a href="https://docs.modmore.com/en/Commerce/v1/Product_Catalog/index.html">Pelajari lebih lengkap tentang Katalog Produk</a>.';
$_lang['commerce.checklist.shipping_methods'] = 'Metode pengiriman sudah diatur';
$_lang['commerce.checklist.shipping_methods_failed'] = 'Kamu belum membuat beberapa metode pengiriman, atau mereka belum diaktifkan dalam mode langsung. <a href="https://docs.modmore.com/en/Commerce/v1/Shipping_Methods.html">Pelajari lebih lengkap tentang Metode Pengiriman</a>.';
$_lang['commerce.checklist.shipping_methods_none'] = 'Delivery type <b>[[+delivery_type]]</b> has no enabled shipping methods';
$_lang['commerce.checklist.shipping_methods_none_under_total'] = 'Delivery type <b>[[+delivery_type]]</b> has no enabled shipping methods for orders with a total less than [[+total]]';
$_lang['commerce.checklist.shipping_methods_none_over_total'] = 'Delivery type <b>[[+delivery_type]]</b> has no enabled shipping methods for orders with a total over [[+total]]';
$_lang['commerce.checklist.payment_methods'] = 'Metode Pengiriman sudah diatur';
$_lang['commerce.checklist.payment_methods_failed'] = 'You haven\'t created any payment methods yet, or they aren\'t enabled in live mode yet.  <a href="https://docs.modmore.com/en/Commerce/v1/Payment_Methods/index.html">Learn more about Payment Methods</a>.';
$_lang['commerce.checklist.statuses'] = 'Status-status sudah dikonfigurasikan';
$_lang['commerce.checklist.statuses_failed'] = 'You haven\'t created any statuses yet. <a href="https://docs.modmore.com/en/Commerce/v1/Statuses/index.html">Learn more about statuses</a>.';
$_lang['commerce.checklist.statuses_draft_failed'] = 'The default status for draft orders either is not set, or it is set to a status that is not in the <code>new</code> state. <a href="https://docs.modmore.com/en/Commerce/v1/Statuses/index.html">Learn more about statuses</a>.';
$_lang['commerce.checklist.statuses_paid_change_failed'] = 'The default status change to execute when a draft order is paid is not set, or the status change does not belong to the configured draft status. <a href="https://docs.modmore.com/en/Commerce/v1/Statuses/index.html">Learn more about statuses</a>.';
$_lang['commerce.checklist.statuses_paid_status_failed'] = 'The target status for when the order is ready for processing does not exist, or is not a status assigned to the "Processing" state. <b>This will cause customers to enter an infinite loop after completing payment.</b> <a href="https://docs.modmore.com/en/Commerce/v1/Statuses/index.html">Learn more about statuses</a>.';
$_lang['commerce.checklist.license'] = 'Lisensi Commerce';
$_lang['commerce.checklist.license.invalid'] = 'This domain does not have a valid license.';
$_lang['commerce.checklist.license.development'] = 'Situs ini saat ini menggunakan pengembangan bebas lisensi. Dalam rangka untuk mengaktifkan mode live, anda akan perlu untuk beralih ke domain hidup dan menetapkan lisensi penuh.';
$_lang['commerce.checklist.coupons'] = 'Kupon dikonfigurasi';
$_lang['commerce.checklist.coupons_failed'] = 'Kupon diaktifkan, tapi ada yang tidak aktif kode kupon.';
$_lang['commerce.checklist.https'] = 'Cek HTTPS';
$_lang['commerce.checklist.https_generated_link_fail'] = 'The MODX-generated link to the checkout page (#[[+resource]]) does not use HTTPS.';
$_lang['commerce.checklist.https_curl_fail'] = 'Could not request the checkout page over HTTPS ([[+url]]). Encountered cURL error [[+error]]: [[+message]]';
$_lang['commerce.checklist.https_status_fail'] = 'Received status code [[+code]] trying to load the checkout page over HTTPS at [[+url]]. ';
$_lang['commerce.checklist.currencies'] = 'Currencies';
$_lang['commerce.checklist.no_currencies'] = 'There are no currencies at all. Create them under Configuration > Currencies, or run the Commerce installer to create a standard set of currencies.';
$_lang['commerce.checklist.no_active_currencies'] = 'While there are currencies created, none of them are currently enabled for use with products. Navigate to Configuration > Currencies and enable the currency (or currencies) that you would like to define product pricing in.';
$_lang['commerce.checklist.default_currency_invalid'] = 'The default currency "[[+currency]]" does not exist. Configure the default currency at Configuration > Currencies or by editing the commerce.currency system setting.';
$_lang['commerce.checklist.context_currency_invalid'] = 'The currency "[[+currency]]" for context "[[+context]]" does not exist. Create it, or change the commerce.currency context setting on the [[+context]] context.';
$_lang['commerce.checklist.cron'] = 'Cron for Scheduler';
$_lang['commerce.checklist.scheduler_not_available'] = 'The scheduler is not available, indicating a cron job is not (or not correctly) configured. While you can use Commerce features without the scheduler, using it can boost the performance of the checkout and it may be required for certain extensions. If you\'ve only just enabled the required cron job, it may take a minute to register. <a href="https://docs.modmore.com/en/Commerce/v1/Scheduler/index.html">Learn more in the documentation.</a>';
$_lang['commerce.checklist.admin_template'] = 'Admin Template';
$_lang['commerce.checklist.admin_template.warning_msg'] = 'The admin templates have been copied to the following custom theme path(s): [[+paths]] This can potentially break the interface when updating Commerce and is not recommended.';

// Currencies
$_lang['commerce.currency'] = 'Mata uang';
$_lang['commerce.currencies'] = 'Mata uang';
$_lang['commerce.add_currency'] = 'Tambahkan mata uang';
$_lang['commerce.edit_currency'] = 'Edit mata uang';
$_lang['commerce.delete_currency'] = 'Hapus mata uang';
$_lang['commerce.delete_currency_named'] = 'Delete Currency "[[+name]]" (#[[+id]])';
$_lang['commerce.set_default_currency'] = 'Set sebagai Default';
$_lang['commerce.set_default_currency.updated'] = 'Done! [[+currency]] is now set as the default currency.';
$_lang['commerce.currency_not_found'] = 'Tidak bisa cari uang.';
$_lang['commerce.alpha_code'] = 'Kode Alpha';
$_lang['commerce.numeric_code'] = 'Kode Numerik';
$_lang['commerce.subunits'] = 'Jumlah subunit';
$_lang['commerce.subunits.description'] = 'Subunit menunjukkan berapa banyak bilangan desimal, jumlah dalam mata uang ini. Untuk sebagian besar mata uang ini adalah 2, namun beberapa mata uang tidak memiliki subunit sama sekali, atau sebanyak 8.';
$_lang['commerce.currency_prefix'] = 'Awalan';
$_lang['commerce.currency_prefix.description'] = 'Biasanya simbol mata uang, seperti € atau $.';
$_lang['commerce.currency_suffix'] = 'Akhiran';
$_lang['commerce.currency_suffix.description'] = 'Dengan beberapa mata uang alpha kode atau simbol ditempatkan setelah diformat jumlah.';
$_lang['commerce.currency_formatting'] = 'Format';
$_lang['commerce.decimal_point'] = 'Poin Desimal';
$_lang['commerce.decimal_point.description'] = 'Karakter yang digunakan untuk menunjukkan desimal, biasanya sebuah titik atau koma.';
$_lang['commerce.thousands_separator'] = 'Pemisah Ribuan';
$_lang['commerce.thousands_separator.description'] = 'Karakter antara ribuan, biasanya sebuah titik, koma, atau ruang.';
$_lang['commerce.example_format'] = 'Contoh Format';
$_lang['commerce.currency_usage'] = 'Digunakan untuk';
$_lang['commerce.system_default'] = 'System default';
$_lang['commerce.used_for_product_pricing'] = 'Product pricing'; // Shown in the Currency grid under "Used for" when the currency is enabled and products can set their pricing in the currency

// Reports
$_lang['commerce.reports'] = 'Laporan';
$_lang['commerce.menu.reports_products'] = 'Produk';
$_lang['commerce.menu.reports_financial'] = 'Keuangan';
$_lang['commerce.menu.reports_orders'] = 'Pesanan';
$_lang['commerce.menu.reports_discounts'] = 'Diskon';
$_lang['commerce.download_report'] = 'Download laporan';
$_lang['commerce.report_format'] = 'Format laporan';
$_lang['commerce.report_format.csv'] = 'CSV';
$_lang['commerce.report_format.xml'] = 'XML';
$_lang['commerce.report_format.json'] = 'JSON';
$_lang['commerce.report_format.xlsx'] = 'Excel 2007';
$_lang['commerce.report_format.xls'] = 'Excel 5';
$_lang['commerce.report_format.html'] = 'HTML';
$_lang['commerce.report.group_by_currency'] = 'Kelompokkan berdasarkan Mata Uang';
$_lang['commerce.report.sales'] = 'Penjualan harian';
$_lang['commerce.report.sales.description'] = 'Tampilkan penjualan keseluruhan untuk jangka waktu, dikelompokkan berdasarkan hari.';
$_lang['commerce.report.products'] = 'Produk';
$_lang['commerce.report.products.description'] = 'Ekspor lengkap semua catatan produk yang saat ini disimpan dalam Commerce.';
$_lang['commerce.report.topproducts'] = 'Produk Teratas';
$_lang['commerce.report.topproducts.description'] = 'Creates a report containing all product records, including the quantities sold and revenue attributable to products. When selecting a period or timeframe, only products that were sold in that time are included in the report.';
$_lang['commerce.report.topproducts.quantity_bar'] = 'Jumlah Bar';
$_lang['commerce.report.topproducts.quantity_pie'] = 'Jumlah Pie';
$_lang['commerce.report.topproducts.revenue_bar'] = 'Total Bar';
$_lang['commerce.report.topproducts.revenue_pie'] = 'Total Pie';
$_lang['commerce.report.orders'] = 'Pesanan';
$_lang['commerce.report.orders.description'] = 'Full export of orders, including billing and shipping address. Purchased items can be included by checking the box and will cause a single order to be returned in multiple rows, in which the duplicate rows only contain the items.';
$_lang['commerce.report.addresses'] = 'Alamat';
$_lang['commerce.report.addresses.description'] = 'Full export of the addresses used in orders that are "Processing" or "Completed".';
$_lang['commerce.report.period'] = 'Periode';
$_lang['commerce.report.period_from'] = 'Dari';
$_lang['commerce.report.period_until'] = 'Sampai';
$_lang['commerce.report.created_after'] = 'Dibuat setelah';
$_lang['commerce.report.created_before'] = 'Dibuat sebelum';
$_lang['commerce.report.include_removed'] = 'Termasuk item yang dihapus';
$_lang['commerce.report.period.all'] = 'Semua waktu';
$_lang['commerce.report.period.1y'] = '1 tahun';
$_lang['commerce.report.period.6m'] = '6 bulan';
$_lang['commerce.report.period.3m'] = '3 bulan';
$_lang['commerce.report.period.1m'] = '1 bulan';
$_lang['commerce.report.period.1w'] = '1 minggu';
$_lang['commerce.report.period.3d'] = '72 jam';
$_lang['commerce.report.period.1d'] = '24 jam';
$_lang['commerce.report.total_sales'] = 'Total Penjualan';
$_lang['commerce.report.total_orders'] = 'Total Pesanan';
$_lang['commerce.report.total_items'] = 'Total item';
$_lang['commerce.report.taxes_collected'] = 'Pajak yang dikumpulkan';
$_lang['commerce.report.taxes_collected.description'] = 'Output sebuah laporan dengan semua rekaman pajak pesanan item secara individu sedang diproses dan menyelesaikan pesanan.';
$_lang['commerce.report.taxes_collected.order_created'] = 'Pesanan Dibuat';
$_lang['commerce.report.tax_summary'] = 'Tax Summary';
$_lang['commerce.report.tax_summary.description'] = 'Summarises the taxes charged to your customers on all processing, completed, and cancelled orders in the selected timeframe.';
$_lang['commerce.report.coupons'] = 'Kode Kupon';
$_lang['commerce.report.coupons.description'] = 'Mengizinkan anda untuk mengekspor kode kupon yang dibuat dalam jangka waktu tertentu. Data ini termasuk seberapa sering kupon telah digunakan.';
$_lang['commerce.report.transactions'] = 'Transaksi';
$_lang['commerce.report.transactions.description'] = 'Mengizinkan anda untuk mengekspor semua transaksi dari jangka waktu tertentu.';
$_lang['commerce.report.productcustomers'] = 'Pelanggan yang membeli sebuah produk';
$_lang['commerce.report.productcustomers.description'] = 'Ekspor sebuah daftar urutan item, termasuk alamat pesanan, pembelian produk tertentu.';
$_lang['commerce.report.or_date_range'] = 'Or choose a specific date-range, where the from and until dates are inclusive.';
$_lang['commerce.report.group_on_country'] = 'Group by country';
$_lang['commerce.report.empty_filter'] = '(none)';
$_lang['commerce.report.context'] = 'Context';
$_lang['commerce.report.include_items'] = 'Include additional rows with purchased items';

$_lang['commerce.gateway.test_mode'] = 'Mode Uji';
$_lang['commerce.gateway.authnet.api_login_id'] = 'ID Login';
$_lang['commerce.gateway.authnet.api_login_id.description'] = 'ID Login';
$_lang['commerce.gateway.authnet.transaction_key'] = 'Kunci Transaksi';
$_lang['commerce.gateway.authnet.transaction_key.description'] = 'Kunci transaksi digunakan sisi server untuk membuat transaksi sebenarnya. Sebuah kunci baru dapat dibuat dengan cara antarmuka pedagang Authorize.net dengan menavigasi ke Akun > Pengaturan > Pengaturan Keamanan > API Kredensial & Kunci.';
$_lang['commerce.gateway.authnet.client_key'] = 'Kunci Umum Klien';
$_lang['commerce.gateway.authnet.client_key.description'] = 'Kunci umum klien yang dapat digunakan pada sisi klien. Itu dapat ditemukan atau dibuat secara tatapmuka antara pedagang Authorize.net dengan menavigasi ke Akun > Pengaturan > Pengaturan Keamanan > Pengaturan Keamanan Umum > Mengelola Kunci Klien Publik.';
$_lang['commerce.gateway.authnet.test_mode.description'] = 'Mengindikasikan jika ini kredensial untuk kotak pasir atau mode langsung. Pastikan juga untuk mengatur metode pembayaran yang akan tersedia hanya dalam mode yang sesuai.';
$_lang['commerce.gateway.authnet.developer_mode'] = 'Mode Pengembang';
$_lang['commerce.gateway.authnet.developer_mode.description'] = 'Mode uji kadang-kadang disebut sebagai mode pengembang, tapi dikonfigurasi secara terpisah. Jika kamu telah mengaktifkan mode uji, juga akan memungkinkan mode pengembang.';
$_lang['commerce.gateway.braintree.publicKey'] = 'Public Key';
$_lang['commerce.gateway.braintree.publicKey.description'] = 'The Public Key is used for authentication, and can be found in the Braintree Dashboard under Settings > API > API Keys section.';
$_lang['commerce.gateway.braintree.privateKey'] = 'Secret Key';
$_lang['commerce.gateway.braintree.privateKey.description'] = 'The Secret Key is used for the server-side communication, and can be found in the Braintree Dashboard under Settings > API, API Keys section.';
$_lang['commerce.gateway.braintree.merchantId'] = 'Merchant ID';
$_lang['commerce.gateway.braintree.merchantId.description'] = 'The Merchant ID is used as part of the authentication with Braintree, found under Settings > API in the Client Side Encryption section.';
$_lang['commerce.gateway.braintree.testMode'] = 'Test Mode';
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

$_lang['commerce.creditcard'] = 'Credit Card';
$_lang['commerce.creditcard_security'] = 'Credit Card Security'; // security in the sense of 3dsecure or not
$_lang['commerce.creditcard_brand'] = 'Credit Card Brand';
$_lang['commerce.payment'] = 'Payment';
$_lang['commerce.payments'] = 'Payments';
$_lang['commerce.payment_type'] = 'Payment Type';
$_lang['commerce.initiated'] = 'Initiated';
$_lang['commerce.paypal_reference'] = 'PayPal Reference';
$_lang['commerce.paypal_account'] = 'PayPal Account';
$_lang['commerce.paypal_account_status'] = 'PayPal Account Status';
$_lang['commerce.paypal_seller_protection'] = 'PayPal Seller Protection';
$_lang['commerce.customer_name'] = 'Customer Name';
$_lang['commerce.customer_account'] = 'Account'; // This is an account in the sense of a bank/checking account
$_lang['commerce.customer_bic'] = 'Bank Identification Code';
$_lang['commerce.bitcoin_amount'] = 'Bitcoin Amount';
$_lang['commerce.bitcoin_rate'] = 'BTC-EUR Exchange Rate';
$_lang['commerce.stripe_confirmation_method'] = 'Confirmation Method';
$_lang['commerce.stripe_created'] = 'Intent created on';
$_lang['commerce.stripe_payment_method'] = 'Payment Method ID';
$_lang['commerce.transfer_reference'] = 'Transfer Reference'; // e.g. bank transfer reference that the customer may see
$_lang['commerce.voucher'] = 'Voucher'; // the number/reference for things like gift cards or coupons that were used
$_lang['commerce.issuer'] = 'Issuer'; // issuer (brand) of a card or bank
$_lang['commerce.guest_checkout'] = 'Guest checkout';
$_lang['commerce.profileId'] = 'Profile ID'; // Mollie profile ID

$_lang['commerce.gateway.multisafepay.api_key'] = 'Kunci API';
$_lang['commerce.gateway.multisafepay.api_key.description'] = 'Kunci API untuk MultiSafePay dapat ditemukan pada dashboard penjual, dengan navigasi ke Pengaturan > Pengaturan Website.';
$_lang['commerce.gateway.multisafepay.locale'] = 'Lokal';
$_lang['commerce.gateway.multisafepay.locale.description'] = 'ISO 639-1 kode bahasa digunakan untuk halaman pembayaran. Secara standar ke en untuk bahasa Inggris.';
$_lang['commerce.gateway.multisafepay.test_mode.description'] = 'Diizinkan untuk menggunakan suasana sandbox untuk pengujian. Terapkan juga ketersediaan pada metode pembayaran yang sesuai.';
$_lang['commerce.gateway.multisafepay.gateway'] = 'Pintu gerbang';
$_lang['commerce.gateway.multisafepay.gateway.any'] = 'Setiap';
$_lang['commerce.gateway.multisafepay.gateway.description'] = 'Pintu gerbang digunakan. Jika "Setiapnya" dipilih, konsumen akan diarahkan ke sebuah halaman host MultiSafePay yang mana mereka dapat memilih cara pembayaran.';
$_lang['commerce.gateway.sagepay.vendor'] = 'Penjual';
$_lang['commerce.gateway.sagepay.vendor.description'] = 'Nama akun yang ingin digunakan. Ini adalah primer username yang anda gunakan untuk login ke MySagePay. ';
$_lang['commerce.gateway.sagepay.auth_note'] = 'Catatan: SagePay bergantung pada IP Server';
$_lang['commerce.gateway.sagepay.auth_note.description'] = 'Menariknya, SagePay tidak memerlukan tambahan API Kunci atau password untuk fungsi. Sebaliknya transaksi yang diterima hanya berdasarkan nama Vendor, dan IP Server. Anda akan perlu untuk whitelist IP server anda di MySagePay, di bawah Pengaturan > Valid IPs. Menindaklanjuti permintaan (misalnya transaksi verifikasi atau pengembalian uang) mengandalkan rahasia per-transaksi informasi.';
$_lang['commerce.VPSTxId'] = 'ID Transaksi SagePay';
$_lang['commerce.SecurityKey'] = 'Kunci Keamanan Transaksi';
$_lang['commerce.returnUrl'] = 'Kembali URL';
$_lang['commerce.gateway.mollie.api_key'] = 'API Key';
$_lang['commerce.gateway.mollie.api_key.description'] = 'The API Key for the Mollie integration. Can be found in the Mollie Dashboard under Developers > API Keys. Note that Mollie provides two keys: Live and Test. Contrary to other gateways (which switch between test/live modes based on the Commerce mode), Mollie infers the environment from the API Key. So make sure to use the right key for the right mode.';
$_lang['commerce.gateway.mollie.profile_id'] = 'Profile Id';
$_lang['commerce.gateway.mollie.profile_id.description'] = 'The Profile Id for the Mollie integration. Can be found in the Mollie Dashboard under Developers > API Keys. This is only required for "On Page" credit card payments.';
$_lang['commerce.gateway.mollie.payment_method'] = 'Payment Method';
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
$_lang['commerce_products'] = '[Commerce] Product List';
$_lang['commerce.productstv.link_product'] = 'Produk yang mempunyai Link'; // This is shown on a button that allows users to search through existing products, and link them to a resource
$_lang['commerce.productstv.unlink'] = 'Tautan'; // This is shown on a button, when clicked the product will be unlinked from the resource (but not deleted).
$_lang['commerce.productstv.drag_to_reorder'] = 'Drag & Drop untuk menyusun ulang produk'; // (ARIA) Label on the sort handle
$_lang['commerce.productstv.is_bundle_product'] = 'Ini ada sebuah <b>Bundel Produk</b>, termasuk produk berikut ini:'; // Shown when the product is a bundle product, followed by a list of the included products
$_lang['commerce.productstv.max_products'] = 'Produk Maksimum';
$_lang['commerce.productstv.max_products.desc'] = 'Jumlah maksimum produk yang dapat ditambahkan atau terkait. Set nilai 0 untuk memungkinkan produk terbatas. ';
$_lang['commerce.productstv.product_type'] = 'New Product Type';
$_lang['commerce.productstv.product_type.desc'] = 'The default product type to use when a user chooses to create a new product.';

// Matrix TV
$_lang['commerce_matrix'] = '[Commerce] Product Matrix';
$_lang['commerce.matrix.save_resource_first'] = 'Please save the resource to enable the product matrix.';
$_lang['commerce.matrix.column'] = 'Column';
$_lang['commerce.matrix.row'] = 'Row';
$_lang['commerce.matrix.edit'] = 'Manage Matrix Options';
$_lang['commerce.matrix.column_name'] = 'Column Label';
$_lang['commerce.matrix.row_name'] = 'Row Label';
$_lang['commerce.matrix.sku_template'] = 'Product SKU Template';
$_lang['commerce.matrix.sku_template_desc'] = 'A Twig template to determine how product SKUs are formed. Use {{ column.sku }} and {{ row.sku }} to insert the SKU set on the column and row respectively. For example, a template of "PRODUCT-{{ column.sku }}-{{ row.sku }}" where the column has a SKU of "SMALL" and the row has a SKU of "GREEN", results in a product SKU of "PRODUCT-SMALL-GREEN".';
$_lang['commerce.matrix.name_template'] = 'Product Name Template';
$_lang['commerce.matrix.name_template_desc'] = 'A Twig template to determine how product names are formed. Use {{ column.name }} and {{ row.name }} to insert the SKU set on the column and row respectively. For example, a template of "{{ row.name }} T-Shirt ({{ column.name }})" where the column has a name of "S" and the row has a name of "Green", results in a product name of "Green T-Shirt (S)".';
$_lang['commerce.matrix.base_price'] = 'Base Price';
$_lang['commerce.matrix.base_pricing_desc'] = 'This pricing will affect all products in the matrix. The main price you set for each currency will be added to the main price for the row and column. If you add extra price types (like a sale), it will be copied without any modification to the price. You can also set price types on rows and columns, which will also be added to the individual products. If you set price types on the individual products, they will be overwritten by price types set on the matrix, row, or column, when those are edited.';
$_lang['commerce.matrix.base_weight'] = 'Base Weight';
$_lang['commerce.matrix.base_weight_desc'] = 'The standard weight for products in this matrix.';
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
$_lang['commerce.invoice'] = 'Invoice';
$_lang['commerce.invoice_date'] = 'Invoice Date';
$_lang['commerce.invoice_number'] = 'Invoice Number';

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

