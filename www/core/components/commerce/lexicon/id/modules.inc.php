<?php

// Modules
$_lang['commerce.module'] = 'Modul';
$_lang['commerce.find_modules'] = 'Menemukan modul tersedia';
$_lang['commerce.edit_module'] = 'Mengedit modul';
$_lang['commerce.author'] = 'Penulis';

// Module > Coupons
$_lang['commerce.module.coupons'] = 'Kupon';
$_lang['commerce.module.coupons.description'] = 'Menambahkan bagian Kupon untuk manajer, dan memungkinkan kupon pengolahan ke keranjang.';
$_lang['commerce.coupon'] = 'Kupon';
$_lang['commerce.coupon_code'] = 'Kode kupon';
$_lang['commerce.coupon_placeholder'] = 'KUPON-123-ABC';
$_lang['commerce.coupons'] = 'Kupon';
$_lang['commerce.coupon_applied'] = 'Applied <b>[[+code]]</b> for a [[+discount]] discount.';
$_lang['commerce.coupon_name'] = 'Kupon [[+code]]';
$_lang['commerce.code'] = 'Kode';
$_lang['commerce.code.desc'] = 'The code the customer has to enter to claim the discount.';
$_lang['commerce.active_coupons'] = 'Kupon aktif';
$_lang['commerce.expired_coupons'] = 'Kupon kedaluwarsa';
$_lang['commerce.coupon_usage'] = 'Penggunaan kupon';
$_lang['commerce.usage'] = 'Penggunaan yang Diizinkan';
$_lang['commerce.add_coupon'] = 'Tambahkan kupon';
$_lang['commerce.update_coupon'] = 'Perbaharui kupon';
$_lang['commerce.enable_coupon'] = 'Mengaktifkan kupon';
$_lang['commerce.disable_coupon'] = 'Menonaktifkan kupon';
$_lang['commerce.delete_coupon'] = 'Hapus kupon';
$_lang['commerce.delete_coupon_named'] = 'Hapus kupon "[[+code]]"';
$_lang['commerce.discount_percentage'] = 'Persentase Diskon';
$_lang['commerce.discount_percentage.desc'] = 'Percentage with up to 4 decimals (e.g. 2.5 for a 2,5% discount)';
$_lang['commerce.available_from'] = 'Tersedia dari';
$_lang['commerce.available_until'] = 'Tersedia sampai';
$_lang['commerce.max_uses'] = 'Penggunaan maksimal';
$_lang['commerce.last_used'] = 'Terakhir digunakan';
$_lang['commerce.times_used'] = 'Waktu yang digunakan';
$_lang['commerce.enabled'] = 'Aktif';
$_lang['commerce.time_between'] = 'Tersedia antara';
$_lang['commerce.used_on'] = 'Digunakan pada';
$_lang['commerce.do_you_have_a_coupon'] = 'Apakah Anda memiliki kupon?';
$_lang['commerce.coupon_error.total_too_low'] = 'Kupon yang coba Anda gunakan hanya dapat digunakan dengan jumlah pesanan [[+minimum_order_total_formatted]].';
$_lang['commerce.coupon_error.total_too_high'] = 'Kupon yang Anda coba gunakan hanya sebatas pesanan [[+maximum_order_total_formatted]].';
$_lang['commerce.coupon_error.not_yet_active'] = 'Kupon yang coba Anda gunakan belum aktif, coba lagi di [[+available_from_formatted]].';
$_lang['commerce.coupon_error.expired'] = 'Kupon yang Anda coba gunakan kadaluarsa di [[+available_until_formatted]].';
$_lang['commerce.coupon_error.already_used'] = 'Kupon anda mencoba untuk menggunakan yang sudah digunakan.';
$_lang['commerce.coupon_error.disabled'] = 'Kupon anda mencoba untuk menggunakan sudah tidak aktif lagi.';
$_lang['commerce.coupon_error.notfound'] = 'Kupon anda mencoba untuk menggunakan tidak ada, pastikan anda mengetik dengan benar.';
$_lang['commerce.coupon_error.already_applied'] = 'Sudah ada kupon diterapkan untuk pesanan ini. Silakan hapus lainnya kupon pertama.';
$_lang['commerce.coupon_error.product_specific'] = 'Sorry, this coupon code is only valid on specific products.';
$_lang['commerce.coupon_error.not_enough_items'] = 'Please add at least [[+minimum_order_items]] products to your cart to use this coupon.';
$_lang['commerce.coupon_error.too_many_items'] = 'Sorry, this coupon is only valid for up to [[+maximum_order_items]] products.';
$_lang['commerce.validate_coupon'] = 'Memvalidasi kupon';
$_lang['commerce.coupon_added'] = 'Kupon berhasil diterapkan "[[+code]]" pesanan anda!';
$_lang['commerce.remove_coupon'] = 'Menghapus kupon';
$_lang['commerce.coupon_removed'] = 'Kupon dihapus [[+code]] dari pesanan anda.';

// Module > User Discounts
$_lang['commerce.module.user_discount'] = 'User & User Group Discounts';
$_lang['commerce.module.user_discount.description'] = 'Enables user and user group discounts, accessible from the Discounts > User Discounts and Discounts > User Group Discounts menu in the navigation after enabling the module.';
$_lang['commerce.discount_note'] = 'Admin note'; // like a "note to self" about why the discount is given, for admin use
$_lang['commerce.update_discount'] = 'Update Discount';
$_lang['commerce.delete_discount'] = 'Delete Discount';

$_lang['commerce.user_discount'] = 'User Discount';
$_lang['commerce.user_discounts'] = 'User Discounts';
$_lang['commerce.applied_user_discount'] = '[[+discount_percentage_formatted]] User Discount';
$_lang['commerce.discount_target.comUserDiscount'] = 'User';
$_lang['commerce.add_discount.comUserDiscount'] = 'Add User Discount';

$_lang['commerce.usergroup_discount'] = 'User Group Discount';
$_lang['commerce.usergroup_discounts'] = 'User Group Discounts';
$_lang['commerce.applied_usergroup_discount'] = '[[+discount_percentage_formatted]] User Group Discount';
$_lang['commerce.discount_target.comUserGroupDiscount'] = 'User Group';
$_lang['commerce.add_discount.comUserGroupDiscount'] = 'Add User Group Discount';

// Module > Free Products
$_lang['commerce.module.free_products'] = 'Free Product';
$_lang['commerce.module.free_products.description'] = 'Allow adding free products to the order automatically when conditions are met.';
$_lang['commerce.free_products'] = 'Free Products';
$_lang['commerce.discount_target.comFreeProductDiscount'] = 'Free Product';
$_lang['commerce.add_discount.comFreeProductDiscount'] = 'Add Free Product';
$_lang['commerce.module.free_products.order_excluded_products'] = 'Excluded Products';
$_lang['commerce.module.free_products.order_excluded_products.description'] = 'None of the selected products may be in the cart for the free products to be added.';
$_lang['commerce.module.free_products.order_one_of_products'] = 'Require one of Products';
$_lang['commerce.module.free_products.order_one_of_products.description'] = 'At least one of the selected products must be in the cart for the free products to be added.';
$_lang['commerce.module.free_products.order_required_products'] = 'Required Products';
$_lang['commerce.module.free_products.order_required_products.description'] = 'All of the selected products must be in the cart for the free products to be added.';

// Module > Hide Products Tab
$_lang['commerce.module.hideproducts'] = 'Sembunyikan Tab Produk';
$_lang['commerce.module.hideproducts.description'] = 'Menyembunyikan tab Produk dari merchant dashboard. Hal ini berguna jika anda menggunakan produk yang berbeda katalog, dan tidak memiliki kepentingan dalam produk mengacaukan navigasi utama.';

// Module > Customers
$_lang['commerce.module.customers'] = 'Pelanggan';
$_lang['commerce.module.customers.description'] = 'Menambah Pelanggan baru bagian ke pedagang dashboard. Ini akan membiarkan anda menelusuri akun pengguna dan melihat riwayat pesanan, serta daftar alamat digunakan melalui guest checkout.';
$_lang['commerce.module.customers.registered'] = 'Terdaftar';
$_lang['commerce.module.customers.guests'] = 'Tamu';
$_lang['commerce.module.customers.username'] = 'Nama pengguna';
$_lang['commerce.module.customers.order_count'] = 'Jumlah pesanan';
$_lang['commerce.module.customers.order_total'] = 'Total pesanan';
$_lang['commerce.module.customers.edit_user'] = 'Mengedit pengguna';

// Module > Autofill GeoIP
$_lang['commerce.module.autofillgeoip'] = 'Autofill GeoIP';
$_lang['commerce.module.autofillgeoip.description'] = 'Melihat ke atas negara dan secara opsional memberi tahu pelanggan saat pemeriksaan. Informasi ini kemudian dimasukkan ke dalam Alamat, dan tersedia sebagai {{ geolocated.country }} dan {{ geolocated.region }} di bagian pemeriksaan lainnya.';
$_lang['commerce.module.autofillgeoip.prefill_state'] = 'Prefill State';
$_lang['commerce.module.autofillgeoip.prefill_state.description'] = 'Bila diaktifkan tidak hanya negara, tapi juga negara bagian/kawasan akan terisi pada tahap periksa alamat. Ini sangat berguna jika toko web Anda melayani negara-negara besar, karena data ini tidak seakurat negara.';
$_lang['commerce.module.autofillgeoip.token'] = 'Access Token';
$_lang['commerce.module.autofillgeoip.token.description'] = 'Jika anda memiliki langganan berbayar untuk ipinfo.io, tambahkan akses token yang mereka berikan untuk anda di sini. Berlangganan dibayar hanya diperlukan untuk lebih dari 1000 permintaan per hari. ';

// Module > Default Address
$_lang['commerce.module.defaultaddress'] = 'Default Address';
$_lang['commerce.module.defaultaddress.description'] = 'Set default negara dan opsional negara selama checkout. Hal ini memungkinkan aturan pajak untuk diolah sebagai awal pelanggan menambahkan produk ke keranjang mereka.';
$_lang['commerce.module.defaultaddress.default_country'] = 'Default Country';
$_lang['commerce.module.defaultaddress.default_country.description'] = 'Choose the country to default to.';
$_lang['commerce.module.defaultaddress.default_state'] = 'Default State';
$_lang['commerce.module.defaultaddress.default_state.description'] = 'Masukkan default negara untuk mengisi terlebih dahulu di kasir.';

// Module > Basic Address Validation
$_lang['commerce.module.address_validation.basic'] = 'Validasi Alamat Dasar';
$_lang['commerce.module.address_validation.basic.description'] = 'Memvalidasi pelanggan memberikan alamat selama pemeriksaan untuk memastikan semua kolom yang diperlukan disediakan, dan bahwa bidang-bidang tertentu (seperti email) memiliki sintaks yang tepat.';
$_lang['commerce.module.address_validation.required_fields'] = 'Kolom yang harus diisi';
$_lang['commerce.module.address_validation.required_fields.description'] = 'Menyediakan daftar dipisahkan koma bidang yang perlu divalidasi. Masing-masing bidang akan memeriksa jika tidak kosong, dan bidang khusus (seperti email dan negara) ini juga akan berjalan tambahan validasi. Bidang yang tersedia: lengkap, nama depan, nama belakang, perusahaan, alamat1, alamat2, alamat3, zip, kota, negara bagian, negara, telepon, Handphone, email, catatan.';
$_lang['commerce.module.address_validation.country'] = 'Validasi Negara';
$_lang['commerce.module.address_validation.country.description'] = 'Memungkinkan Anda untuk membatasi pesanan ke negara tertentu, atau untuk memasukkan daftar hitam ke beberapa negara. Ini juga memvalidasi negara, memberikan pesan kesalahan spesifik lapangan jika tidak ada. Jika pelanggan memasuki negara yang tidak diizinkan (tidak termasuk dalam daftar negara yang diizinkan, atau masuk dalam daftar negara yang dilarang), maka sebuah pesan ditampilkan di bagian atas pemeriksaan.';
$_lang['commerce.module.address_validation.country.allowed_countries'] = 'Negara yang diizinkan';
$_lang['commerce.module.address_validation.country.allowed_countries.description'] = 'Berikan daftar kode negara yang dipisahkan dengan tanda koma yang Anda terima dari pesanan.';
$_lang['commerce.module.address_validation.country.disallowed_countries'] = 'Negara yang Dilarang';
$_lang['commerce.module.address_validation.country.disallowed_countries.description'] = 'Hanya digunakan bila Memungkinkan negara-Negara yang tidak diatur. Menentukan daftar dipisahkan koma dari negara-negara untuk tidak menerima pesanan dari.';
$_lang['commerce.address_validation.form_has_errors'] = 'Perbaiki kesalahan pada [[+type]] Anda.';
$_lang['commerce.address_validation.field_required'] = 'Bagian ini diperlukan.';
$_lang['commerce.address_validation.invalid_email'] = 'Itu tidak terlihat seperti alamat email yang valid.';
$_lang['commerce.address_validation.invalid_country'] = 'Harap pilih negara yang sah.';
$_lang['commerce.address_validation.country_not_allowed'] = 'Maaf, saat ini kami tidak menerima pesanan dari [[+country]].';

// Module > Combine Products
$_lang['commerce.module.combineproducts'] = 'Kombinasikan Produk';
$_lang['commerce.module.combineproducts.description'] = 'Terlihat pada produk-produk dalam keranjang, dan menggabungkan berbagai barang pesanan ke satu jika mereka berbagi sama ID produk, SKU dan harga.';

$_lang['commerce.module.itemdata'] = 'Item Data';
$_lang['commerce.module.itemdata.description'] = 'Allows additional data fields to be sent along with an add-to-cart request, which will be stored alongside the order item.';
$_lang['commerce.module.itemdata.allowed_fields'] = 'Allowed fields';
$_lang['commerce.module.itemdata.allowed_fields.description'] = 'The field names that the cart will support. Fields with this name need to be submitted with the add-to-cart form request. Some of the fields you may choose to support are: <code>link</code> (send the ID of a resource in the request), <code>comment</code>, <code>name</code>, <code>description</code>, <code>price</code> (for "name your price"-type sites; note that the module would allows setting the price for <b>any</b> product!). You can also set abitrary field names, which wil then be stored in the order item properties.';

// Module > EU VAT
$_lang['commerce.module.euvat'] = 'EU VAT';
$_lang['commerce.module.euvat.vat_rate_name'] = '[[+country]] [[+rate]] VAT'; // Used for the name of the VAT rate for a country. Placeholders are [[+countryCode]], [[+country]] and [[+rate]] (which is "Standard", "Reduced" etc).
$_lang['commerce.module.euvat.description'] = 'Modul ini menghitung standar tarif PPN untuk suatu produk, ditentukan oleh negara pelanggan, berikut UNI eropa PPN peraturan diperkenalkan pada 2015.';
$_lang['commerce.euvat.use_country'] = 'Use Country';
$_lang['commerce.euvat.use_country.description'] = 'Untuk menggunakan tarif pajak untuk negara tertentu, ditetapkan bahwa negara kode negara di sini. Jika dibiarkan kosong, tingkat PPN untuk pelanggan negara yang akan digunakan.';
$_lang['commerce.euvat.applied_rate'] = 'Terapan Tarif Pajak';
$_lang['commerce.euvat.applied_rate.standard'] = 'Standar';
$_lang['commerce.euvat.applied_rate.reduced'] = 'Dikurangi';
$_lang['commerce.euvat.applied_rate.reduced1'] = 'Dikurangi';
$_lang['commerce.euvat.applied_rate.reduced2'] = 'Reduced';
$_lang['commerce.euvat.applied_rate.super_reduced'] = 'Super Reduced';
$_lang['commerce.euvat.applied_rate.parking'] = 'Parking';
$_lang['commerce.euvat.applied_rate.description'] = 'Memberikan daftar dipisahkan koma dari tarif yang digunakan. Tingkat penyedia akan pergi melalui daftar anda sampai menemukan yang tersedia. Kemungkinan tarif: standar, mengurangi, reduced1, reduced2, parkir, super_reduced. Misalnya, set ini untuk reduced1,berkurang,standar untuk menggunakan tingkat berkurang jika tersedia, jika tarif standar.';
$_lang['commerce.euvat.reverse_charge'] = 'VAT Reverse Charge';
$_lang['commerce.euvat.use_reverse_charge'] = 'Gunakan Mekanisme Muatan Balik?';
$_lang['commerce.euvat.use_reverse_charge.description'] = 'Mekanisme pengembalian biaya digunakan dalam penjualan bisnis-ke-bisnis internasional. Ini menetapkan tarif PPN menjadi 0% untuk pesanan yang memenuhi syarat di mana pedagang dan pelanggan keduanya ada di UE, namun tidak berada di negara yang sama, sementara keduanya memiliki nomor registrasi PPN yang sah. Pelanggan menjadi bertanggung jawab untuk mengajukan faktur pajak ke kantor pajak mereka. Saat menggunakan mekanisme pengembalian biaya, modul EU VAT validasi dapat digunakan untuk menerima dan memvalidasi nomor pendaftaran PPN dari pelanggan. <b>Catatan: jangan gunakan pengembalian biaya bersamaan dengan negara yang ditentukan.</b>';
$_lang['commerce.euvat.reverse_charge_exceptions'] = 'Negara pengecualian biaya terbalik';
$_lang['commerce.euvat.reverse_charge_exceptions.description'] = 'Set nilai ini ke daftar dipisahkan koma dari kode negara (dari UNI eropa) di mana biaya terbalik tidak harus diterapkan. Biasanya itu berarti negara-negara di mana pedagang memegang sebuah kantor atau PPN terdaftar.';

// Module > EU VAT Validator
$_lang['commerce.module.euvatvalidator'] = 'EU VAT Validator';
$_lang['commerce.module.euvatvalidator.description'] = 'Validasi nomor pendaftaran PPN terhadap VIES layanan Web resmi dari Komisi Eropa. Tambahkan bidang dengan nama <code>alamat[billing][properties] [vat_registration]</code> ke langkah alamat Anda di kasir, dan periksa kesalahan pada PPN_pendaftaran.';
$_lang['commerce.vat_registration'] = 'VAT Registration Number';
$_lang['commerce.vat_registration_valid'] = 'Nomor PPN benar?';
$_lang['commerce.vat_registration_checked_on'] = 'Nomor PPN Diperiksa';
$_lang['commerce.vat_registration_name'] = 'Nama PPN terdaftar';
$_lang['commerce.vat_registration_invalid'] = 'PPN Nomor Registrasi tampaknya tidak akan berlaku. Pastikan tidak ada kesalahan, dan bahwa anda memberikan penuh kode, termasuk kode negara.';
$_lang['commerce.vat_registration_soap_unavailable'] = 'Unable to verify VAT registration due to VIES web service connection issue. Please try again in a few minutes.';
$_lang['commerce.vat_registration_ms_unavailable'] = 'Sorry, the VAT registration database for your country is currently unavailable so your VAT registration number cannot be verified. Please try again in a few minutes or continue without a VAT Number.';
$_lang['commerce.vat_registration_countrymismatch'] = 'Nomor pendaftaran negara dan ppn sepertinya tidak sesuai. Pastikan untuk menyertakan kode negara yang benar di nomor registrasi ppn dan pilih negara yang tepat.';
$_lang['commerce.vat_registration_ms_unexpected_error'] = 'Your VAT registration could not be verified due to an unexpected error.';
$_lang['commerce.vat_registration_uk_vat_test_mode'] = 'UK VAT Test Mode';
$_lang['commerce.vat_registration_uk_vat_description'] = 'In order to test without using a real UK VAT number, you may enable the sandbox and <a target="_blank" rel="noopener noreferrer" href="https://raw.githubusercontent.com/hmrc/vat-registered-companies-api/master/public/api/conf/1.0/test-data/vrn.csv">use specific registration numbers for testing.</a>';
$_lang['commerce.vat_registration_uk_vat_use_sandbox'] = 'Use Sandbox';
$_lang['commerce.vat_registration_uk_vat_unavailable'] = 'Unable to verify VAT registration due to a HMRC web service connection issue. Please try again in a few minutes.';

$_lang['commerce.manualtax.rate'] = 'Tarif pajak';
$_lang['commerce.manualtax.rate.description'] = 'Persentase pajak untuk mengisi. Menentukan nilai numerik dengan paling banyak 4 desimal.';
$_lang['commerce.manualtax.key'] = 'Kunci pajak';
$_lang['commerce.manualtax.key.description'] = 'Kunci ini digunakan di merchant rangka melihat dan pelaporan. Itu harus unik.';
$_lang['commerce.manualtax.name.description'] = 'Nama tarif pajak seperti yang ditunjukkan kepada pelanggan.';

// Module > Update Stock
$_lang['commerce.module.updatestock'] = 'Perbarui Stok';
$_lang['commerce.module.updatestock.description'] = 'Update Stock modul menangani secara otomatis memperbarui produk tingkat stok saat order disetor penuh. Juga mengaktifkan Menegakkan Saham modul jika anda ingin mencegah pelanggan memesan lebih dari ini di saham.';
$_lang['commerce.module.enforcestock'] = 'Menegakkan saham';
$_lang['commerce.module.enforcestock.description'] = 'Memastikan pelanggan tidak dapat menambahkan produk ke keranjang mereka dari jumlah produk dalam stock. Juga mengaktifkan Update Stock modul jika anda ingin Commerce untuk secara otomatis mengurangi stok saat order selesai.';
$_lang['commerce.module.enforcestock.too_much'] = 'Maaf, kami hanya memiliki [[+in_stock]] item(s) yang tersedia untuk [[+product]].';
$_lang['commerce.module.enforcestock.out_of_stock'] = 'Maaf, [[+product]] telah habis terjual habis.';

// Module > TaxJar
$_lang['commerce.module.taxjar'] = 'TaxJar for US Sales Tax';
$_lang['commerce.module.taxjar.description'] = 'Mengintegrasikan pemeriksaan Anda dengan botol pajak untuk perhitungan pajak penjualan yang akurat dan otomatis di seluruh Amerika Serikat. Memerlukan Kunci dan langganan API botol pajak, mulai dari $19/bln.';
$_lang['commerce.taxjar.state_sales_tax'] = '[[+state]] penjualan pajak';
$_lang['commerce.taxjar.county_sales_tax'] = '[[+zip]] Pajak Penjualan Daerah';
$_lang['commerce.taxjar.city_sales_tax'] = '[[+city]] penjualan pajak';
$_lang['commerce.taxjar.special_sales_tax'] = '[[+zip]] Pajak Penjualan Kabupaten';
//$_lang['commerce.taxjar.combined_sales_tax'] = 'Sales Tax';
$_lang['commerce.taxjar.api_key'] = 'TaxJar API Token';
$_lang['commerce.taxjar.api_key.description'] = 'The API Token for the TaxJar SmartCalcs API, found in the TaxJar dashboard under Account > SmartCalcs API.';
$_lang['commerce.taxjar.nexus_description'] = 'Di bawah ini Anda dapat mengkonfigurasi perhububgan yang disebut untuk bisnis Anda. Ini adalah lokasi dari mana Anda mengirim atau menjual produk Anda. Ini diperlukan untuk perhitungan pajak penjualan yang tepat. Jika Anda memiliki beberapa masalah, Anda dapat mengkonfigurasikannya di dasbor Keranjang Belanja perhitungan pintar.';
$_lang['commerce.taxjar.nexus_state'] = 'Negara perhubungan';
$_lang['commerce.taxjar.nexus_zip'] = 'Nexus Zip';
$_lang['commerce.taxjar.product_category'] = 'Kategori Produk';
$_lang['commerce.taxjar.product_category.description'] = 'Pilih salah satu kategori ini jika produk berada dalam kategori produk yang dikecualikan. Untuk produk yang tidak dikecualikan, biarkan ini kosong.';
$_lang['commerce.taxjar.product_category.non_exempt'] = 'Lainnya (tidak dikecualikan)';

// Module > User Profile Address
$_lang['commerce.module.userprofileaddress'] = 'Alamat profil pengguna';
$_lang['commerce.module.userprofileaddress.description'] = 'Ketika pengguna yang masuk melalui pemeriksaan, alamat yang tersimpan di Profil Pengguna MODX mereka akan digunakan untuk memenuhi alamat.';
$_lang['commerce.module.userprofileaddress.prefill_address_types'] = 'Prefill Address Types';
$_lang['commerce.module.userprofileaddress.prefill_address_types.description'] = 'Daftar koma dipisahkan dari jenis alamat untuk diisi dengan informasi dari profil pengguna. Dapat termasuk penagihan dan pengiriman di luar kotak.';
$_lang['commerce.module.userprofileaddress.update_profile_address'] = 'Perbarui Alamat Profil';
$_lang['commerce.module.userprofileaddress.update_profile_address.description'] = 'Bila diaktifkan dan masukan formulir yang tidak kosong dengan nama <code>alamat[shipping]
 [properties] [update_profile]</code> atau <code>address[billing][properties] [update_profile]</code> dikirimkan bersama alamat, alamat pengiriman atau penagihan yang diperbarui akan disimpan kembali di profil pengguna saat melewati validasi. Perhatikan bahwa Anda hanya dapat menyimpan alamat pengiriman ATAU alamat pengiriman dengan cara ini.';

$_lang['commerce.module.userprofileaddress.remember_address'] = 'Simpan alamat ini di profil saya';
$_lang['commerce.module.minorderamount'] = 'Jumlah pesanan minimum';
$_lang['commerce.module.minorderamount.description'] = 'Mencegah pelanggan dari check-out sampai mereka telah mencapai setidaknya urutan tertentu total. Jika total order tidak terpenuhi, pelanggan dikirim kembali ke keranjang.';
$_lang['commerce.module.minorderamount.min_not_reached'] = 'Maaf, Anda belum mencapai jumlah pesanan minimum [[+min]]. Harap tambahkan produk tambahan ke keranjang Anda ke kasir.';
$_lang['commerce.module.minorderamount.minimum_amount'] = 'Jumlah pesanan minimum';
$_lang['commerce.module.minorderamount.minimum_amount.description'] = 'Minimum total order untuk memungkinkan memeriksa. Ini adalah total order di keranjang, yang mungkin mencakup pajak, diskon (misalnya kode kupon) dan lain perubahan harga.';

$_lang['commerce.module.acceptterms'] = 'Accept Terms & Conditions';
$_lang['commerce.module.acceptterms.description'] = 'When enabled, your customer needs to accept terms and conditions on the payment step before a transaction can be initiated. This needs to be a checkbox field with name "accept_terms".';
$_lang['commerce.module.acceptterms.resource'] = 'Terms & Conditions Resource';
$_lang['commerce.module.acceptterms.resource.description'] = 'The ID of the resource that holds your terms and conditions.';
$_lang['commerce.module.acceptterms.text'] = 'I have read and agree to the <a href="[[+url]]" target="_blank">Terms and Conditions</a>.';
$_lang['commerce.module.acceptterms.error'] = 'Please agree to our terms and conditions to complete your order.';

$_lang['commerce.module.basiccustomfields'] = 'Custom Fields (Basic)';
$_lang['commerce.module.basiccustomfields.description'] = 'Lets you define a set of custom order fields that should be accepted from the checkout. This does not add fields into the checkout; you will need to add those to your checkout templates.';
$_lang['commerce.module.basiccustomfields.type'] = 'Field Type';
$_lang['commerce.module.basiccustomfields.step'] = 'Checkout Step';
$_lang['commerce.module.basiccustomfields.required'] = 'Required on step?';
$_lang['commerce.module.basiccustomfields.fields'] = 'Fields';
$_lang['commerce.module.basiccustomfields.fields.desc'] = 'List of custom order fields to accept from the checkout. You can mark a field as required when setting the specific step it should be on. For more complex use cases, or when strict validation of the provided type is necessary, consider developing a standalone module.';
$_lang['commerce.module.basiccustomfields.fields.bottom_desc'] = 'To remove a custom field, empty its name and save the module. To add more custom fields, save the module which will add 5 new empty rows.';
$_lang['commerce.module.basiccustomfields.field_required'] = 'Please provide the [[+name]].'; // customer facing error when a required field isn't provided
$_lang['commerce.module.basiccustomfields.step_any'] = 'Any (optional)';
$_lang['commerce.module.basiccustomfields.type_text'] = 'Text';
$_lang['commerce.module.basiccustomfields.type_integer'] = 'Number (integer)';
$_lang['commerce.module.basiccustomfields.type_float'] = 'Number (float)';
$_lang['commerce.module.basiccustomfields.type_date'] = 'Date';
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
