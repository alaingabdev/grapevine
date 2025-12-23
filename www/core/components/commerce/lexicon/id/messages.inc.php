<?php

// Errors / messages for both frontend and manager
$_lang['commerce.error'] = 'Kesalahan';
$_lang['commerce.error_not_found'] = 'Not found';
$_lang['commerce.not_found'] = 'Halaman tidak ditemukan';
$_lang['commerce.not_found.text'] = 'Ups, halaman yang Anda cari tidak dapat ditemukan. Silakan gunakan navigasi di atas untuk menemukan apa yang sedang Anda cari.';
$_lang['commerce.permission_denied'] = 'Permission Denied';
$_lang['commerce.permission_denied.text'] = 'Sorry, you lack the required permission(s) to access "[[+request]]". Please consult your administrator if you need additional permissions.';
$_lang['commerce.required_permission'] = 'Required permission(s)';
$_lang['commerce.order_not_found'] = 'Perintah dengan ID [[+id]] tidak dapat dimuat. Ini mungkin tidak ada, atau mungkin diciptakan dalam mode yang berbeda (uji/hidup), yang berarti Anda perlu beralih ke mode yang berbeda sebelum Anda dapat melihatnya.';
$_lang['commerce.transaction_not_found'] = 'Transaksi dengan ID [[+id]] tidak dapat dimuat. Ini mungkin tidak ada, atau mungkin diciptakan dalam mode yang berbeda (uji/hidup), yang berarti Anda perlu beralih ke mode yang berbeda sebelum Anda dapat melihatnya.';
$_lang['commerce.product_not_found'] = 'Produk dengan ID [[+id]] tidak dapat dimuat.';
$_lang['commerce.added_item_to_cart'] = 'Tambahkan [[+name]] ke keranjang Anda.';
$_lang['commerce.added_address_to_order'] = 'Tambahkan [[+type]] Anda ke pesanan.';
$_lang['commerce.updated_order_address'] = 'Perbaharui [[+type]] Anda.';
$_lang['commerce.selected_shipping_method'] = 'Memilih metode pengiriman untuk pesanan Anda.';
$_lang['commerce.error_selecting_shipping_method'] = 'Ups, ada sesuatu yang salah memilih metode pengiriman. Silakan coba lagi.';
$_lang['commerce.could_not_find_product'] = 'Ups, tidak dapat menemukan produk yang diminta untuk menambahkan ke keranjang Anda.';
$_lang['commerce.product_doesnt_exist'] = 'Tidak ada produk yang tersedia dengan ID itu.';
$_lang['commerce.cart_empty'] = 'Harap tambahkan setidaknya satu produk ke keranjang Anda sebelum memeriksanya.';
$_lang['commerce.thank_you_message'] = 'Terima kasih atas pembelian Anda!';
$_lang['commerce.payment_received'] = 'Pembayaran [[+name]] Anda sudah diterima. Terimakasih!';
$_lang['commerce.error_creating_transaction'] = 'Sesuatu tidak beres pada saat membuat transaksi [[+name]] Anda [[+message]]';
$_lang['commerce.error_verifying_transaction'] = 'Tidak bisa menemukan transaksi untuk memverifikasi. Jika pembayaran anda berhasil, transaksi anda akan perlu untuk disetujui secara manual. Silahkan hubungi dukungan pelanggan kami. ';
$_lang['commerce.save_error_creating_transaction'] = 'Tidak dapat menginisialisasi transaksi. Silakan coba lagi nanti atau gunakan metode yang berbeda.';
$_lang['commerce.payment_exception'] = 'Kesalahan kritis terjadi saat mencoba memproses pembayaran Anda. Silakan coba lagi atau gunakan metode pembayaran yang berbeda.';
$_lang['commerce.error_loading_gateway'] = 'Yang diminta payment gateway tidak bisa dimuat.';
$_lang['commerce.error_loading_transaction'] = 'Could not find the transaction to verify. If your payment was successful, your transaction will need to be manually approved. Please contact our customer support. ';
$_lang['commerce.error_cancelling_transaction'] = 'Tidak dapat menemukan transaksi untuk membatalkan. Mungkin sudah selesai atau dibatalkan.';
$_lang['commerce.transaction_cancelled'] = 'The [[+method]] transaction was cancelled.';
$_lang['commerce.transaction_failed'] = 'The [[+method]] transaction could not be completed.';
$_lang['commerce.setting_not_found'] = 'Oops, sistem pengaturan yang seharusnya mendapatkan update tampaknya tidak ada.';
$_lang['commerce.item_price_changed'] = 'The price for "[[+name]]" changed from [[+from]] to [[+to]]';
$_lang['commerce.error_code'] = 'Kode kesalahan';
$_lang['commerce.error_data'] = 'Kesalahan Data';
$_lang['commerce.redirectUrl'] = 'Pembayaran URL';
$_lang['commerce.redirectMethod'] = 'Redirect Method';
$_lang['commerce.redirectData'] = 'Redirect Data';

// Generic validation
$_lang['commerce.validation.required'] = 'Bidang ini diperlukan.';
$_lang['commerce.validation.too_short'] = 'Nilai ini terlalu pendek.';
$_lang['commerce.validation.too_long'] = 'Nilai ini terlalu panjang.';
$_lang['commerce.validation.value_not_allowed'] = 'Nilai tidak diperbolehkan.';
$_lang['commerce.validation.too_low'] = 'This value is too low.';
$_lang['commerce.validation.too_high'] = 'This value is too high.';
$_lang['commerce.validation.not_a_number'] = 'Expecting a numeric value.';

// Order logs
$_lang['commerce.log.order_created'] = 'Pesan objek yang dibuat dari keranjang';
$_lang['commerce.log.order_created_manually'] = 'Order object created manually from the admin dashboard';
$_lang['commerce.log.item_quantity_changed'] = 'Changed [[+name]] quantity from [[+quantity_before]] to [[+quantity_after]]';
$_lang['commerce.log.item_added'] = 'Added [[+quantity]]x [[+name]] to cart';
$_lang['commerce.log.item_removed'] = 'Removed item [[+quantity]]x [[+name]] from cart';
$_lang['commerce.log.product_quantity_changed'] = 'Added a product which changed [[+name]] quantity from [[+quantity_before]] to [[+quantity_after]]';
$_lang['commerce.log.product_added'] = 'Added [[+quantity]]x [[+name]] as a product to cart';
$_lang['commerce.log.guest_checkout'] = 'Memilih untuk periksa sebagai tamu';
$_lang['commerce.log.address_added'] = 'Ditambahkan [[+type]] untuk memesan';
$_lang['commerce.log.address_modified'] = 'Modified [[+type]]: [[+fields]]';
$_lang['commerce.log.shipping_method_added'] = 'Metode pengiriman disetel ke [[+name]]';
$_lang['commerce.log.initiated_transaction'] = 'Initiated [[+method_name]] transaction with ID [[+transaction]]';
$_lang['commerce.log.failed_transaction'] = '[[+method_name]] transaction #[[+transaction]] failed with message [[+message]]';
$_lang['commerce.log.cancelled_transaction'] = '[[+method_name]] transaction #[[+transaction]] marked as cancelled';
$_lang['commerce.log.completed_transaction'] = 'Completed [[+method_name]] transaction #[[+transaction]]';
$_lang['commerce.log.order_processing'] = 'Checkout selesai, pesanan ditandai untuk pengolahan';
$_lang['commerce.log.order_completed'] = 'Pesanan ditandai sebagai lengkap';
$_lang['commerce.log.order_cancelled'] = 'Pesanan dibatalkan';
$_lang['commerce.log.status_change'] = 'Order status changed from [[+old_status_name]] to [[+new_status_name]]';
$_lang['commerce.log.message_sent'] = '[[+type]] sent to [[+recipient]]';
