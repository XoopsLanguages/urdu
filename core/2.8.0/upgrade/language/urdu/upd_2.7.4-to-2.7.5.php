<?php
/**
 * Messages logged by the 2.7.4 to 2.7.5 upgrade patch (upd_2.7.4-to-2.7.5/index.php).
 *
 * @copyright (c) 2000-2026 XOOPS Project (https://xoops.org)
 * @license GNU GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 */

// Task: datahtaccess; %s is the file, e.g. xoops_data/.htaccess
defined('_XOOPS_UPGRADE_275_HTACCESS_UPDATED') || define('_XOOPS_UPGRADE_275_HTACCESS_UPDATED', '%s کو اپ ڈیٹ کیا گیا تاکہ Apache 2.4 اس تک رسائی کو اسی طرح مسترد کرے جیسے Apache 2.2 کرتا ہے');
defined('_XOOPS_UPGRADE_275_HTACCESS_NOT_WRITTEN') || define('_XOOPS_UPGRADE_275_HTACCESS_NOT_WRITTEN', '%s کو لکھا نہیں جا سکا۔ یہ اب بھی Apache 2.2 کا نحو استعمال کرتی ہے، جس کے جواب میں Apache 2.4 رسائی مسترد کرنے کے بجائے سرور کی خرابی دیتا ہے۔ اسے اس ریلیز کی xoops_data/.htaccess سے تبدیل کریں۔');
defined('_XOOPS_UPGRADE_275_ASSET_NOT_REMOVED') || define('_XOOPS_UPGRADE_275_ASSET_NOT_REMOVED', 'متروک اثاثہ %s کو ہٹایا نہیں جا سکا۔ اسے دستی طور پر ہٹائیں یا اس کی ڈائریکٹری کی اجازتیں درست کریں اور دوبارہ کوشش کریں۔');
defined('_XOOPS_UPGRADE_275_ASSET_UNREADABLE') || define('_XOOPS_UPGRADE_275_ASSET_UNREADABLE', '%s کا معائنہ نہیں کیا جا سکا۔ فائل اور ڈائریکٹری کی اجازتیں چیک کریں اور دوبارہ کوشش کریں۔');
defined('_XOOPS_UPGRADE_275_ARCHIVE_BUTTON') || define('_XOOPS_UPGRADE_275_ARCHIVE_BUTTON', 'تھیم کی غیر استعمال شدہ Bootstrap فائلیں آرکائیو کریں');
defined('_XOOPS_UPGRADE_275_ARCHIVE_HINT') || define('_XOOPS_UPGRADE_275_ARCHIVE_HINT', 'xBootstrap5 اور xSwatch5 کے لیے اختیاری صفائی۔ اسے صرف اسی صورت میں منتخب کریں جب آپ کے ٹیمپلیٹس اور حسب ضرورت صفحات اپنے تھیم فولڈرز سے Bootstrap لوڈ نہیں کرتے۔ پہچانی گئی اصل فائلیں xoops_data کے اندر ایک ریکوری فولڈر میں منتقل ہو جائیں گی۔ انہیں اپنی جگہ پر رکھنے کے لیے جاری رکھیں۔');
defined('_XOOPS_UPGRADE_275_ARCHIVE_LOCATION') || define('_XOOPS_UPGRADE_275_ARCHIVE_LOCATION', 'ریکوری فولڈر: %s۔ آرکائیو شدہ فائل بحال کرنے کے لیے اسے اس کے متعلقہ تھیم راستے پر واپس کاپی کریں۔');
defined('_XOOPS_UPGRADE_275_ARCHIVE_UNAVAILABLE') || define('_XOOPS_UPGRADE_275_ARCHIVE_UNAVAILABLE', '%s کو محفوظ طریقے سے آرکائیو نہیں کیا جا سکا۔ چیک کریں کہ xoops_data اور تھیم ڈائریکٹری قابل تحریر ہیں اور ایک ہی فائل سسٹم پر ہارڈ لنکس کی معاونت کرتی ہیں۔');
defined('_XOOPS_UPGRADE_275_ARCHIVE_RECOVER') || define('_XOOPS_UPGRADE_275_ARCHIVE_RECOVER', '%s کی صفائی مکمل نہیں ہو سکی۔ دستی طور پر بحال کرنے سے پہلے %s پر محفوظ کی گئی اندراج کا جائزہ لیں۔');
// Task: tokensscopeindex; %1$s is the table, %2$s the statement that adds the index
defined('_XOOPS_UPGRADE_275_TOKENS_INDEX_UNREADABLE') || define('_XOOPS_UPGRADE_275_TOKENS_INDEX_UNREADABLE', 'information_schema سے %1$s کے انڈیکس پڑھے نہیں جا سکے، اس لیے میعاد ختم سائن اِن ٹوکنز ہٹانے کے لیے انڈیکس کو چیک یا شامل نہیں کیا جا سکا۔ ڈیٹا بیس ایرر لاگ دیکھیں اور چیک کریں کہ ڈیٹا بیس صارف کو اس ٹیبل پر مراعات حاصل ہیں، پھر دوبارہ کوشش کریں؛ جب تک انڈیکس پڑھے نہ جا سکیں اپ گریڈ مکمل نہیں ہو سکتا، چاہے آپ خود انڈیکس شامل کر دیں (%2$s)۔');
defined('_XOOPS_UPGRADE_275_TOKENS_INDEX_NOT_ADDED') || define('_XOOPS_UPGRADE_275_TOKENS_INDEX_NOT_ADDED', '%1$s میں میعاد ختم سائن اِن ٹوکنز ہٹانے کے لیے انڈیکس شامل نہیں کیا جا سکا۔ اسے خود شامل کریں اور دوبارہ کوشش کریں: %2$s');
