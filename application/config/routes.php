<?php
defined('BASEPATH') or exit('No direct script access allowed');



/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	https://codeigniter.com/userguide3/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There are three reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router which controller/method to use if those
| provided in the URL cannot be matched to a valid route.
|
|	$route['translate_uri_dashes'] = FALSE;
|
| This is not exactly a route, but allows you to automatically route
| controller and method names that contain dashes. '-' isn't a valid
| class or method name character, so it requires translation.
| When you set this option to TRUE, it will replace ALL dashes in the
| controller and method URI segments.
|
| Examples:	my-controller/index	-> my_controller/index
|		my-controller/my-method	-> my_controller/my_method
*/
// session_start();
$route['default_controller'] = 'auth';
$route['home'] = 'home/index';
$route['home/migrate'] = 'home/migrate';
$route['siteplan'] = 'dashboard/siteplan';
$route['siteplan/ajax_data'] = 'dashboard/ajax_siteplan_data';
$route['siteplan/save_polygon'] = 'dashboard/ajax_save_polygon';
$route['siteplan/delete_polygon'] = 'dashboard/ajax_delete_polygon';
$route['siteplan/reset_all_polygon'] = 'dashboard/ajax_reset_all_polygon';
$route['siteplan/auto_generate_polygons'] = 'dashboard/ajax_auto_generate_polygons';
$route['siteplan/pdf'] = 'dashboard/siteplan_pdf';
$route['login'] = 'auth/index';
$route['logout'] = 'auth/logout';
$route['doLogin'] = 'auth/doLogin';
$route['dashboard'] = 'dashboard/index';
$route['agenda/agenda'] = 'dashboard/agenda';
$route['agenda/agenda/add'] = 'dashboard/add_agenda';
$route['agenda/agenda/add/(:any)'] = 'dashboard/add_agenda/$1';
$route['agenda/report_agenda'] = 'dashboard/report_agenda';
$route['agenda/show_participant/(:any)'] = 'dashboard/show_participant/$1';
$route['show_form_participant/(:any)'] = 'dashboard/show_form_participant/$1';
$route['warga/data-warga'] = 'dashboard/warga';
$route['warga/data-warga/(:any)'] = 'dashboard/warga/$1';
$route['warga/export-warga-excel'] = 'dashboard/export_warga_excel';
// Pendataan
$route['pendataan-keluarga'] = 'dashboard/pendataan_keluarga';
$route['pendataan-keluarga-koordinator'] = 'dashboard/pendataan_keluarga_koordinator';
$route['edit-pendataan-keluarga/(:any)'] = 'dashboard/edit_pendataan_keluarga/$1';
$route['download_invoice/(:any)'] = 'dashboard/download_invoice/$1';
$route['invoice/(:any)'] = 'dashboard/invoice/$1';
$route['edit-pendataan-keluarga-koordinator/(:any)'] = 'dashboard/edit_pendataan_keluarga_koordinator/$1';
$route['keterisian'] = 'dashboard/keterisian_pendataan';
// Pembayaran
$route['pembayaran'] = 'dashboard/show_form_pembayaran';
$route['pembayaran/kirim_ipl'] = 'dashboard/kirim_ipl';
$route['pembayaran/verifikasi-pembayaran'] = 'dashboard/verifikasi_pembayaran';
$route['pembayaran/laporan-pembayaran-pdf'] = 'dashboard/laporan_pdf';
$route['pembayaran/laporan-rekap-rapel-pdf'] = 'dashboard/laporan_rekap_rapel_pdf';
$route['laporan-rekap-rapel'] = 'dashboard/laporan_rekap_rapel';
$route['analisis-pembayaran'] = 'dashboard/analisis_pembayaran';
// Log
$route['log-login'] = 'dashboard/log_login';
$route['ajax-log-login'] = 'dashboard/ajax_log_login';
$route['log-verifikasi'] = 'dashboard/log_verifikasi';
$route['ajax-log-verifikasi'] = 'dashboard/ajax_log_verifikasi';
$route['log-koordinator'] = 'dashboard/log_koordinator';
$route['ajax-log-koordinator'] = 'dashboard/ajax_log_koordinator';
$route['ajax-detail-log-koordinator'] = 'dashboard/ajax_detail_log_koordinator';
$route['profil-warga'] = 'dashboard/profil_warga';
$route['ajax-profil-warga'] = 'dashboard/ajax_profil_warga';
$route['surat-teguran-pdf'] = 'dashboard/surat_teguran_pdf';
$route['batch-surat-teguran-zip'] = 'dashboard/batch_surat_teguran_zip';
$route['rekap-menunggak-pdf'] = 'dashboard/rekap_menunggak_pdf';
$route['kirim-teguran-wa'] = 'dashboard/kirim_teguran_wa';
$route['kirim-konfirmasi-wa'] = 'dashboard/kirim_konfirmasi_wa';
$route['kirim-kitir-wa'] = 'dashboard/kirim_kitir_wa';
$route['setting'] = 'dashboard/setting';
$route['ajax-setting-rumah'] = 'dashboard/ajax_setting_rumah';
$route['setting/update-user'] = 'dashboard/update_user';
$route['setting/update-rumah'] = 'dashboard/update_rumah';
$route['setting/save-tarif'] = 'dashboard/save_setting_tarif';
$route['setting/get-tarif/(:num)'] = 'dashboard/get_tarif/$1';
$route['setting/delete-tarif/(:num)'] = 'dashboard/delete_tarif/$1';
$route['pembayaran/kirim_ipl/(:any)'] = 'dashboard/kirim_ipl/$1';
$route['pembayaran/laporan-pembayaran'] = 'dashboard/laporan_rekap_rapel';
$route['pembayaran/(:any)'] = 'dashboard/show_form_pembayaran';
$route['pembayaran/(:any)/(:any)'] = 'dashboard/show_form_pembayaran';
$route['proses-pembayaran'] = 'dashboard/save_pembayaran';
$route['pembayaran-sukses'] = 'dashboard/pembayaran_sukses';
$route['sinkron-wa'] = 'syncwa/public';
$route['warga/laporan-pembayaran'] = 'dashboard/laporan_pembayaran';
// kas
$route['edit-pengeluaran/(:any)'] = 'kas/form/$1';
$route['keuangan/buku-kas'] = 'kas/buku_kas';
$route['keuangan/buku-kas/pdf'] = 'kas/buku_kas_pdf';

// Siteplan Operasional Sampah (Pos Satpam & Lingkungan)
$route['siteplan-sampah'] = 'dashboard/siteplan_sampah';
$route['siteplan-sampah/ajax_data'] = 'dashboard/ajax_siteplan_sampah_data';
$route['siteplan-sampah/toggle'] = 'dashboard/ajax_toggle_sampah';
$route['siteplan-sampah/bulk_toggle'] = 'dashboard/ajax_bulk_toggle_sampah';
$route['siteplan-sampah/pdf'] = 'dashboard/siteplan_sampah_pdf';

$route['404_override'] = '';
$route['cli/migrate'] = 'migration/index';
$route['translate_uri_dashes'] = FALSE;
