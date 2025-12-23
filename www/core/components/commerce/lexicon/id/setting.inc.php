<?php

$_lang['area_checkout'] = 'Periksa';
$_lang['area_models'] = 'Model';
$_lang['area_resources'] = 'Sumber-sumber';
$_lang['area_resource_product'] = 'Sumber Produk';
$_lang['area_taxes'] = 'Pajak';
$_lang['area_taxes_taxjar'] = 'TaxJar (Pajak Penjualan Amerika Serikat)';
$_lang['area_theming'] = 'Tema & Contoh';
$_lang['area_invoice'] = 'Invoices';
$_lang['area_statuses'] = 'Status & Alur kerja';
$_lang['area_configuration'] = 'Konfigurasi';
$_lang['area_shop_configuration'] = 'Konfigurasi Toko'; // deprecated in favour of "configuration"
$_lang['area_email'] = 'Emal & Pemberitahuan';
$_lang['area_media'] = 'Media';
$_lang['area_matrix'] = 'Matrix';
$_lang['area_scheduled_tasks'] = 'Scheduled Tasks';


$_lang['setting_commerce.classes.new_order'] = 'Kelas Pesanan Baru';
$_lang['setting_commerce.classes.new_order_desc'] = 'Hanya pengguna tingkat lanjut saja. Kelas bentukan comCartOrder digunakan untuk pesanan yang baru dibuat.';
$_lang['setting_commerce.classes.processing_order'] = 'Memproses Kelas Pesanan';
$_lang['setting_commerce.classes.processing_order_desc'] = 'Hanya pengguna tingkat lanjut saja. Kelas bentukan comProcessingOrder digunakan untuk pesanan yang berada dalam status yang sedang diproses.';
$_lang['setting_commerce.classes.completed_order'] = 'Kelas Pesanan Selesai';
$_lang['setting_commerce.classes.completed_order_desc'] = 'Pengguna tingkat lanjut saja. Kelas bentukan comCompletedOrder digunakan untuk pesanan yang selesai, atau arsipkan.';
$_lang['setting_commerce.classes.cancelled_order'] = 'Kelas Order Dibatalkan';
$_lang['setting_commerce.classes.cancelled_order_desc'] = 'Pengguna tingkat lanjut saja. Kelas bentukan comCancelledOrder digunakan untuk pesanan yang telah dibatalkan.';
$_lang['setting_commerce.cart_resource'] = 'Sumber Keranjang';
$_lang['setting_commerce.cart_resource_desc'] = 'ID dari sumber yang memegang potongan commerce.cart yang berfungsi sebagai halaman keranjang.';
$_lang['setting_commerce.checkout_resource'] = 'Periksa Sumber';
$_lang['setting_commerce.checkout_resource_desc'] = 'ID dari sumber daya yang memegang potongan commerce.checkout yang berfungsi sebagai halaman periksa.';
$_lang['setting_commerce.login_resource'] = 'Login Sumberdaya';
$_lang['setting_commerce.login_resource_desc'] = 'ID sumberdaya yang berisi fungsionalitas login. Pemeriksaan akan mengirim ke halaman ini dari langkah akun, menggunakan struktur bentuk yang sama dari penggunaan paket Login untuk MODX.';
$_lang['setting_commerce.register_resource'] = 'Pendaftaran Sumberdaya';
$_lang['setting_commerce.register_resource_desc'] = 'ID sumberdaya yang berisi fungsi pendaftaran/registrasi. Link pemeriksaan ke halaman ini saat menawarkan pelanggan untuk membuat sebuah akun.';
$_lang['setting_commerce.shop_resource'] = 'Shop Resource';
$_lang['setting_commerce.shop_resource_desc'] = 'The ID of the resource that acts as the root of the shop. When left empty, this will fallback to your site_start system setting. The checkout links to this page if the cart is empty.';
$_lang['setting_commerce.order_resource'] = 'Order Resource';
$_lang['setting_commerce.order_resource_desc'] = 'The ID of the resource that holds the commerce.get_order snippet to see a single previous order. <a href="https://docs.modmore.com/en/Commerce/v1/Users/View_Orders.html" target="_blank">See the documentation for usage instructions</a>.';
$_lang['setting_commerce.orders_resource'] = 'Orders Resource';
$_lang['setting_commerce.orders_resource_desc'] = 'The ID of the resource that holds the commerce.get_orders snippet to list previous orders. <a href="https://docs.modmore.com/en/Commerce/v1/Users/View_Orders.html" target="_blank">See the documentation for usage instructions</a>.';

$_lang['setting_commerce.theme'] = 'Nama Tema';
$_lang['setting_commerce.theme_desc'] = 'Name of a theme or templates folder to use for the cart, checkout, and dashboard of Commerce. By providing a comma separated list, the first theme (from left-to-right) that has a certain template will be used. The default theme is always used last, as fallback. Modules may register additional template paths, which override the default, but not your provided theme(s). <a href="https://docs.modmore.com/en/Commerce/v1/Front-end_Theming.html" target="_blank">Read more about theming in Commerce in the documentation.</a>';
$_lang['setting_commerce.themes_path'] = 'Tema Path';
$_lang['setting_commerce.themes_path_desc'] = 'The path to your custom theme or templates directory. The theme name will be appended to this path. The {core_path}, {base_path} and {assets_path} placeholders can be used in this setting. This can be a comma-separated listed of paths, which are checked in the order (left-to-right) they are provided. <a href="https://docs.modmore.com/en/Commerce/v1/Front-end_Theming.html" target="_blank">Read more about theming in Commerce in the documentation.</a>';
$_lang['setting_commerce.collections_view_tv_name'] = 'Collections View: TV Name';
$_lang['setting_commerce.collections_view_tv_name_desc'] = 'Set the name of your product(s) TV here. When using Collections, use the snippet "commerce.collections_view" as a Collections snippet renderer to add product information into the Collections View row. Name the column according to the product information you want to show. Column names: name, description, name_with_description, image, price, sku, stock, stock_infinite, weight, weight_unit, weight_with_unit.';

$_lang['setting_commerce.tax_calculation'] = 'Perhitungan Pajak';
$_lang['setting_commerce.tax_calculation_desc'] = 'Menentukan apakah perhitungan pajak harus mempertimbangkan harga produk termasuk pajak, atau tidak termasuk pajak. Masing-masing atur ke "termasuk" atau "tidak termasuk".'; // NOTE: the inclusive/exclusive text in the quotes should NOT be translated.
$_lang['setting_commerce.default_tax_group'] = 'Grup Pajak Standar';
$_lang['setting_commerce.default_tax_group_desc'] = 'ID grup pajak standar yang digunakan untuk produk yang tidak dipilih satupun.';
$_lang['setting_commerce.default_product'] = 'Default Product Type';
$_lang['setting_commerce.default_product_desc'] = 'The name of the product class to use by default when creating a product. This defaults to comProduct and can also be overridden on specific template variables.';
$_lang['setting_commerce.enabled_rte_textarea'] = 'Enable Rich Text Editor on TextArea Fields';
$_lang['setting_commerce.enabled_rte_textarea_desc'] = 'Add the class name "product-description" in this setting to enable a Rich Text Editor on the product description field. Module developers can also add their own list of fields that should be RTE enabled by adding the class names as comma-separated values.';
$_lang['setting_commerce.default_message_type'] = 'Default Order Message Type';
$_lang['setting_commerce.default_message_type_desc'] = 'The order message class to use by default for new order messages that are manually created.';
$_lang['setting_commerce.draft_status'] = 'Konsep Status';
$_lang['setting_commerce.draft_status_desc'] = 'ID dari status digunakan untuk perintah baru dalam konsep status. Ini dapat dikonfigurasi dari Perdagangan > Konfigurasi > status.';
$_lang['setting_commerce.paid_status_change'] = 'Status Pembayaran Berubah';
$_lang['setting_commerce.paid_status_change_desc'] = 'ID dari perubahan status yang digunakan untuk pesanan ditempatkan melalui pemeriksaan saat mereka membayar. Ini dapat dikonfigurasi dari Perdagangan > Konfigurasi > Status.';
$_lang['setting_commerce.checkout_requires_account'] = 'Akun Diperlukan';
$_lang['setting_commerce.checkout_requires_account_desc'] = 'Bila diaktifkan, pelanggan tidak bisa diperiksa sebagai tamu. Ini juga akan menunjukkan langkah akun, tidak masalah nilai pemeriksaan_menunjukkan_akun_langkah.';
$_lang['setting_commerce.checkout_show_account_step'] = 'Tampilkan Langkah Akun';
$_lang['setting_commerce.checkout_show_account_step_desc'] = 'Jika Anda tidak memerlukan pelanggan untuk masuk, Anda dapat menyembunyikan langkah akun dengan pengaturan ini. ';
$_lang['setting_commerce.checkout_class'] = 'Kelas Pemeriksaan';
$_lang['setting_commerce.checkout_class_desc'] = 'The fully qualified name of a <code>modmore\Commerce\Frontend\Checkout\Process</code> child class to use for the checkout. This is an advanced function to change the way the checkout works completely. For the vast majority of uses, keep this set to <code>modmore\Commerce\Frontend\Checkout\Standard</code>.';
$_lang['setting_commerce.default_delivery_type'] = 'Jenis Pengiriman Standar';
$_lang['setting_commerce.default_delivery_type_desc'] = 'ID Jenis Pengiriman yang akan digunakan untuk produk yang tidak memiliki spesifikasi tertentu.';
$_lang['setting_commerce.register_checkout_css'] = 'Daftar Pemeriksaan CSS';
$_lang['setting_commerce.register_checkout_css_desc'] = 'Aktifkan untuk secara otomatis memuat gaya CSS dasar untuk halaman keranjang dan pemeriksaan.';
$_lang['setting_commerce.resourceproduct.sku_field'] = 'Sumberdaya Prod. Bidang SKU';
$_lang['setting_commerce.resourceproduct.sku_field_desc'] = 'Nama bidang sumberdaya, atau variabel templet yang diawali dengan "tv", digunakan untuk produk sumberdaya SKU.';
$_lang['setting_commerce.resourceproduct.name_field'] = 'Sumberdaya Prod. Bidang Nama';
$_lang['setting_commerce.resourceproduct.name_field_desc'] = 'Nama bidang sumberdaya, atau variabel templet diawali dengan "tv", digunakan untuk nama produk sumberdaya.';
$_lang['setting_commerce.resourceproduct.description_field'] = 'Sumberdaya Prod. Bidang Deskripsi';
$_lang['setting_commerce.resourceproduct.description_field_desc'] = 'Nama bidang sumberdaya, atau variabel templet yang diawali dengan "tv", digunakan untuk deskripsi produk sumberdaya.';
$_lang['setting_commerce.resourceproduct.price_field'] = 'Sumberdaya Prod. Bidang Harga';
$_lang['setting_commerce.resourceproduct.price_field_desc'] = 'Nama bidangsumber daya, atau variabel templet yang diawali dengan "tv.", digunakan untuk harga produk sumberdaya. Harga harus baik ditetapkan dengan desimal, atau dalam sen ketika pengaturan commerce.resourceproduct.price_field_decimals dinonaktifkan.';
$_lang['setting_commerce.resourceproduct.pricing_field'] = 'Resource Prod. Pricing Field';
$_lang['setting_commerce.resourceproduct.pricing_field_desc'] = 'The name of a TV (prefixed with "tv.") that is set up as a Pricing TV type, which holds multi-currency prices plus optional price types, like sale and quantity discounts. Please see the Resource Products documentation for full set-up instructions.';
$_lang['setting_commerce.resourceproduct.price_field_decimals'] = 'Sumberdaya Prod. Harga menggunakan desimal';
$_lang['setting_commerce.resourceproduct.price_field_decimals_desc'] = 'Aktifkan jika bidang harga Anda berisi desimal (misalnya 19.50), nonaktifkan jika Anda menentukan harga sebagai bilangan bulat penuh yang mewakili sen.';
$_lang['setting_commerce.resourceproduct.image_field'] = 'Resource Prod. Image Field';
$_lang['setting_commerce.resourceproduct.image_field_desc'] = 'The name of a resource field, or template variable prefixed with "tv.", to use for as the primary product image to show in the cart/checkout.';
$_lang['setting_commerce.resourceproduct.stock_field'] = 'Sumberdaya Prod. Bidang Persediaan';
$_lang['setting_commerce.resourceproduct.stock_field_desc'] = 'Nama bidang sumberdaya, atau variabel templet yang diawali dengan "tv", digunakan untuk persediaan produk sumberdaya. Ini harus dengan nilai numerik.';
$_lang['setting_commerce.resourceproduct.stock_infinite_field'] = 'Resource Prod. Infinite Stock Field';
$_lang['setting_commerce.resourceproduct.stock_infinite_field_desc'] = 'The name of the infinite stock field, or template variable prefixed with "tv.", to use for a resource product that is always in stock. This should hold a boolean value.';
$_lang['setting_commerce.resourceproduct.weight_field'] = 'Sumberdaya Prod. Bidang Bobot';
$_lang['setting_commerce.resourceproduct.weight_field_desc'] = 'Nama bidang sumberdaya, atau variabel templet yang diawali dengan "tv", digunakan untuk bobot produk sumber daya. Ini harus dengan nilai numerik.';
$_lang['setting_commerce.resourceproduct.weight_unit_field'] = 'Sumberdaya Prod. Bidang Berat Unit';
$_lang['setting_commerce.resourceproduct.weight_unit_field_desc'] = 'Nama bidang sumberdaya, atau variabel templet diawali dengan "tv", digunakan untuk berat unit produk sumber daya. Ini harus memiliki nilai "kg", "lbs" atau unit sejenisnya.';
$_lang['setting_commerce.resourceproduct.tax_group_field'] = 'Sumberdaya Prod. Bidang Pajak Grup';
$_lang['setting_commerce.resourceproduct.tax_group_field_desc'] = 'Nama bidang sumberdaya, atau template variabel diawali dengan "tv.", digunakan untuk pajak kelompok sumber daya produk. Ini harus memegang nilai ID dari pajak kelompok dikonfigurasi dalam Perdagangan > Konfigurasi > Pajak Kelompok.';
$_lang['setting_commerce.resourceproduct.delivery_type_field'] = 'Sumberdaya Prod. Bidang Jenis Pengiriman';
$_lang['setting_commerce.resourceproduct.delivery_type_field_desc'] = 'Nama bidang sumberdaya, atau template variabel diawali dengan "tv.", digunakan untuk pengiriman jenis sumber daya produk. Ini harus memegang nilai ID dari jenis pengiriman yang dikonfigurasi dalam Perdagangan > Konfigurasi > Pengiriman Jenis.';
$_lang['setting_commerce.resourceproduct.barcode_field'] = 'Resource Prod. Barcode Field';
$_lang['setting_commerce.resourceproduct.barcode_field_desc'] = 'The name of a resource field, or template variable prefixed with "tv.", to use for the barcode field on a resource product. This should hold a numeric value.';
$_lang['setting_commerce.currency'] = 'Mata uang';
$_lang['setting_commerce.currency_desc'] = 'The currency to use for new orders, as identified by its 3 character Alpha Code (e.g. EUR or USD). As system setting, this is the default for orders and the product retail price. To sell in multiple currencies, create context settings with the "commerce.currency" key and the appropriate currency code, and then enable the use of the currencies via Commerce > Configuration > Currencies.';
$_lang['setting_commerce.default_weight_unit'] = 'Berat Unit Normal';
$_lang['setting_commerce.default_weight_unit_desc'] = 'Unit berat standar yang digunakan saat produk tidak salah satunya yang dipilih. Ini harus menjadi unit sebagai "kg", "lbs", atau unit sejenisnya.';
$_lang['setting_commerce.allowed_weight_units'] = 'Berat Unit yang diperbolehkan';
$_lang['setting_commerce.allowed_weight_units_desc'] = 'Daftar unit berat yang bisa dipilih untuk sebuah produk. Paling umum, dan beberapa unit yang kurang umum, unit-unit tersebut didukung.';
$_lang['setting_commerce.allowed_length_units'] = 'Allowed Length Units';
$_lang['setting_commerce.allowed_length_units_desc'] = 'The list of length units that can be used. Most common units are supported.';
$_lang['setting_commerce.mode'] = 'Cara';
$_lang['setting_commerce.mode_desc'] = 'Mode toko saat ini masuk kedalam. Ini bisa jadi "uji", "langsung", atau "tidak aktif".'; // The mode names between quotes should NOT be translated
$_lang['setting_commerce.taxjar.api_key'] = 'Kunci Taxjar API';
$_lang['setting_commerce.taxjar.api_key_desc'] = 'Kunci API untuk perpajakan penjualan pajak TaxJar. <a href="https://docs.modmore.com/en/Commerce/v1/Modules/Taxes/TaxJar.html" target="_blank">Baca dokumentasi TaxJar untuk informasi lebih lanjut.</a>';
$_lang['setting_commerce.taxjar.nexus_country'] = 'TaxJar Perhubungan Negara'; // Nexus is a place of business, for tax purposes.
$_lang['setting_commerce.taxjar.nexus_country_desc'] = 'Kode negara untuk tempat perhubungan Anda berada. <a href="https://docs.modmore.com/en/Commerce/v1/Modules/Taxes/TaxJar.html" target="_blank">Baca dokumentasi TaxJar untuk informasi lebih lanjut</a>';
$_lang['setting_commerce.taxjar.nexus_state'] = 'TaxJar Perhubungan Negara';
$_lang['setting_commerce.taxjar.nexus_state_desc'] = 'The state code for where your nexus is located. <a href="https://docs.modmore.com/en/Commerce/v1/Modules/Taxes/TaxJar.html" target="_blank">Read the TaxJar documentation for more information.</a>';
$_lang['setting_commerce.taxjar.nexus_zip'] = 'TaxJar Nexus Zip';
$_lang['setting_commerce.taxjar.nexus_zip_desc'] = 'The zip code for where your nexus is located. <a href="https://docs.modmore.com/en/Commerce/v1/Modules/Taxes/TaxJar.html" target="_blank">Read the TaxJar documentation for more information.</a>';
$_lang['setting_commerce.email_from'] = 'Email Dari Alamat';
$_lang['setting_commerce.email_from_desc'] = 'Alamat email untuk digunakan sebagai alamat "Dari". Bila dibiarkan kosong, ini normal dari nilai pengaturan pengirim email.';
$_lang['setting_commerce.email_reply_to'] = 'Balas Email ke Alamat';
$_lang['setting_commerce.email_reply_to_desc'] = 'Alamat email yang akan digunakan sebagai alamat "Balas-Ke", berguna untuk mengarah ke helpdesk Anda saat menggunakan alamat yang tidak tepat untuk alamat "Dari". Bila dibiarkan kosong, ini defaultnya dengan nilai commerce.email_from setting, atau setting emailender jika itu juga kosong.';
$_lang['setting_commerce.email_header_url'] = 'Email Header Image';
$_lang['setting_commerce.email_header_url_desc'] = 'An absolute url (include <code>https://</code> and your full site url) to an image to use as the header in order-related emails. In the default templates, this image will be shown as a 500x120px wide image.';
$_lang['setting_commerce.email_footer_text'] = 'Email Footer Text';
$_lang['setting_commerce.email_footer_text_desc'] = 'Short text (can include HTML) to insert in the footer of order-related emails. When left empty, your site name will be used instead.';
$_lang['setting_commerce.shipping_total_field'] = 'Bidang Pengiriman Pesanan Total';
$_lang['setting_commerce.shipping_total_field_desc'] = 'Tetapkan ini ke bidang pesanan yang akan digunakan untuk menentukan apakah metode pengiriman dapat digunakan pada pesanan. Ini digunakan dengan total minimum dan maksimum. Hal ini dapat diatur antara lain "total", "total_sebelum_pajak" (total sebelum perhitungan pajak dilakukan; jika pajak_perhitungan diatur ke inklusif, ini termasuk pajak), atau "total_ex_pajak" (jumlah tanpa pajak tidak masalah pajak_pengaturan perhitungan).';

$_lang['setting_commerce.media.source'] = 'Media Source';
$_lang['setting_commerce.media.source_desc'] = 'The standard media source to use when opening the media browser. Note that Commerce does not force all product media to use this media source, so you may also need to restrict access to other media sources using the MODX access permissions.';
$_lang['setting_commerce.media.base_url'] = 'Base URL';
$_lang['setting_commerce.media.base_url_desc'] = 'The base url within the selected media source to open by default in the media browser.';

$_lang['setting_commerce.matrix.load_tvs'] = 'Load TVs in Matrix';
$_lang['setting_commerce.matrix.load_tvs_desc'] = 'Enter a comma separated list of the names of Template Variable that should be made available as placeholders in the matrix product templates for the name and SKU. Standard resource fields are automatically available. In the templates, you can access the TV values with {{ resource.NAME_OF_TV }}.';

$_lang['setting_commerce.order_increment_reset_yearly'] = 'Reset Order Reference increment yearly?';
$_lang['setting_commerce.order_increment_reset_yearly_desc'] = 'This will start the order reference increment at 1 again at the start of each year. When disabled, the increment keeps going up.';

$_lang['setting_commerce.invoice_increment_reset_yearly'] = 'Reset Invoice Reference increment yearly?';
$_lang['setting_commerce.invoice_increment_reset_yearly_desc'] = 'This will start the order reference increment at 1 again at the start of each year. When disabled, the increment keeps going up.';
$_lang['setting_commerce.invoice_footer_text'] = 'Invoice footer text?';
$_lang['setting_commerce.invoice_footer_text_desc'] = 'Text, which may include HTML, that is automatically added to the footer of the default invoice template. If you need more customisation, you can also override the invoice template.';
$_lang['setting_commerce.invoice_logo_url'] = 'Invoice logo URL';
$_lang['setting_commerce.invoice_logo_url_desc'] = 'A fully qualified URL for an image that should be added to the invoice as a logo, shown in the top left of the invoice.';
$_lang['setting_commerce.invoice_merchant_address'] = 'Invoice merchant address';
$_lang['setting_commerce.invoice_merchant_address_desc'] = 'The required address information (HTML supported) for the merchant. Depending on jurisdiction, this typically needs to include at least the company name and address, plus chamber of commerce or tax identification numbers. Added to the top right of the invoice by default. If you need more customisation, you can also override the invoice template.';
$_lang['setting_commerce.invoice_reference_template'] = 'Invoice reference template';
$_lang['setting_commerce.invoice_reference_template_desc'] = 'An inline twig template that is used for generating the invoice reference. This can include dates and order/invoice details. Please see the documentation about Invoices for more about how you can use this.';
$_lang['setting_commerce.order_reference_template'] = 'Order reference template';
$_lang['setting_commerce.order_reference_template_desc'] = 'An inline twig template that is used for generating the order reference. This can include dates and order details. Please see the documentation about Order References for more about how you can use this.';
$_lang['setting_commerce.invoice_template'] = 'Invoice Template';
$_lang['setting_commerce.invoice_template_desc'] = 'The template to use for invoices that do not specifically have an invoice set yet. Tip: create context settings with the same key to overwrite this by context.';
$_lang['setting_commerce.data_consent'] = 'Data Consent Level';
$_lang['setting_commerce.data_consent_desc'] = 'How much data you\'re comfortable sharing with modmore, to allow us to understand how people are using Commerce. This can be a number between 0 (bare minimum) and 25 (technical and aggregate sales numbers). Please see Commerce > Configuration > Data Sharing for a detailed list of accepted values and what data is currently being shared.';
$_lang['setting_commerce.save_sent_message_content'] = 'Save sent message content';
$_lang['setting_commerce.save_sent_message_content_desc'] = 'When enabled, the content of order messages (emails) will be updated with the parsed content of the email when sending. When disabled and viewing the message in the order detail view, the email and its template will be re-rendered each time when viewing the message, which is useful when working on customising email templates.';

$_lang['setting_commerce.scheduler_delete_tasks_before'] = 'Delete Tasks Older Than This Date';
$_lang['setting_commerce.scheduler_delete_tasks_before_desc'] = 'Task cleanup occurs every 30 minutes. Any scheduled task with a status of "Complete" or "Failed", will be deleted if it is older than the date entered here.';

$_lang['setting_commerce.translation_langs'] = 'Translation Languages';
$_lang['setting_commerce.translation_langs_desc'] = 'A comma-separated list of language codes. These codes represent the translations available in addition to the primary language.';
$_lang['setting_commerce.primary_lang'] = 'Primary Language';
$_lang['setting_commerce.primary_lang_desc'] = 'The language code that represents the primary language of the site. If a translation for a field doesn\'t exist, the value for the primary language will display as a fallback.';
