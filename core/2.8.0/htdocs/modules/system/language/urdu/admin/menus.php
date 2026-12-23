<?php
/**
 * @copyright    2000-2026 XOOPS Project https://xoops.org/
 * @license      GNU GPL 2.0 or later (https://www.gnu.org/licenses/gpl-2.0.html)
 * @author       XOOPS Development Team
 * _LANGCODE    en
 * _CHARSET     UTF-8
 */

defined('XOOPS_ROOT_PATH') || exit('Restricted access');

//2.7.0

// Navigation
define('_AM_SYSTEM_MENUS_NAV_MAIN', 'مینو مینیجر');
define('_AM_SYSTEM_MENUS_NAV_BACK', 'مینو کی فہرست پر واپس');
define('_AM_SYSTEM_MENUS_NAV_CATEGORY', 'زمرہ منظر');
define('_AM_SYSTEM_MENUS_NAV_TIPS', '<strong>تجاویز:</strong><ul><li>عنوانات کے طور پر زبان کے مستقل (مثلاً MENUS_HOME) استعمال کریں تاکہ ان کا ترجمہ ہو سکے۔</li><li>مستقل کی قدریں بدلنے کے لیے اپنے زبان کے فولڈر میں اپنی مرضی کی menus.php بنائیں۔</li><li>ترتیب بدلنے کے لیے آئٹمز کو گھسیٹیں۔ نیسٹنگ 3 سطحوں تک معاون ہے۔</li></ul>');

// Common
define('_AM_SYSTEM_MENUS_ACTIVE', 'فعال');
define('_AM_SYSTEM_MENUS_ACTIVE_YES', 'فعال شدہ');
define('_AM_SYSTEM_MENUS_ACTIVE_NO', 'غیر فعال');
define('_AM_SYSTEM_MENUS_SAVED', 'کامیابی سے محفوظ ہو گیا');
define('_AM_SYSTEM_MENUS_DELETED', 'کامیابی سے حذف ہو گیا');
define('_AM_SYSTEM_MENUS_ORDER_SAVED', 'ترتیب محفوظ ہو گئی');
define('_AM_SYSTEM_MENUS_LISTCAT', 'زمروں کی فہرست');
define('_AM_SYSTEM_MENUS_LISTITEM', 'آئٹمز کی فہرست');

// Category
define('_AM_SYSTEM_MENUS_ADDCAT', 'زمرہ شامل کریں');
define('_AM_SYSTEM_MENUS_EDITCAT', 'زمرہ ترمیم کریں');
define('_AM_SYSTEM_MENUS_DELCAT', 'زمرہ حذف کریں');
define('_AM_SYSTEM_MENUS_CATTITLE', 'زمرے کا عنوان');
define('_AM_SYSTEM_MENUS_CATTITLE_DESC', 'یہاں زبان کے مستقل کا نام (مثلاً MENUS_HOME) استعمال کیا جا سکتا ہے تاکہ لیبل کا ترجمہ ہو سکے۔');
define('_AM_SYSTEM_MENUS_CATPREFIX', 'سابقہ (HTML)');
define('_AM_SYSTEM_MENUS_CATPREFIX_DESC', 'اختیاری مارک اپ جو زمرے کے عنوان سے پہلے دکھایا جاتا ہے، جیسے Font Awesome آئیکن۔');
define('_AM_SYSTEM_MENUS_CATSUFFIX', 'لاحقہ (HTML)');
define('_AM_SYSTEM_MENUS_CATSUFFIX_DESC', 'اختیاری مارک اپ جو زمرے کے عنوان کے بعد دکھایا جاتا ہے۔');
define('_AM_SYSTEM_MENUS_CATURL', 'URL');
define('_AM_SYSTEM_MENUS_CATURL_DESC', 'خود زمرے کا لنک، جیسے «index.php» یا مکمل URL۔');
define('_AM_SYSTEM_MENUS_CATTARGET', 'لنک کا ہدف');
define('_AM_SYSTEM_MENUS_CATPOSITION', 'مقام');
define('_AM_SYSTEM_MENUS_DELCAT_CONFIRM', 'کیا آپ واقعی زمرہ «%s» اور اس کے تمام آئٹمز حذف کرنا چاہتے ہیں؟');

// Item
define('_AM_SYSTEM_MENUS_ADDITEM', 'آئٹم شامل کریں');
define('_AM_SYSTEM_MENUS_EDITITEM', 'آئٹم ترمیم کریں');
define('_AM_SYSTEM_MENUS_DELITEM', 'آئٹم حذف کریں');
define('_AM_SYSTEM_MENUS_ITEMTITLE', 'آئٹم کا عنوان');
define('_AM_SYSTEM_MENUS_ITEMTITLE_DESC', 'یہاں زبان کے مستقل کا نام استعمال کیا جا سکتا ہے تاکہ لیبل کا ترجمہ ہو سکے۔');
define('_AM_SYSTEM_MENUS_ITEMPREFIX', 'سابقہ (HTML)');
define('_AM_SYSTEM_MENUS_ITEMPREFIX_DESC', 'اختیاری مارک اپ جو آئٹم کے عنوان سے پہلے دکھایا جاتا ہے، جیسے Font Awesome آئیکن۔');
define('_AM_SYSTEM_MENUS_ITEMSUFFIX', 'لاحقہ (HTML)');
define('_AM_SYSTEM_MENUS_ITEMSUFFIX_DESC', 'اختیاری مارک اپ جو آئٹم کے عنوان کے بعد دکھایا جاتا ہے۔ <{xoInboxCount}> پلیس ہولڈر کی معاونت کرتا ہے۔');
define('_AM_SYSTEM_MENUS_ITEMURL', 'URL');
define('_AM_SYSTEM_MENUS_ITEMTARGET', 'لنک کا ہدف');
define('_AM_SYSTEM_MENUS_ITEMPOSITION', 'مقام');
define('_AM_SYSTEM_MENUS_ITEMPARENT', 'والد آئٹم');
define('_AM_SYSTEM_MENUS_ITEMCATEGORY', 'زمرہ');
define('_AM_SYSTEM_MENUS_DELITEM_CONFIRM', 'کیا آپ واقعی آئٹم «%s» اور اس کے ذیلی آئٹمز حذف کرنا چاہتے ہیں؟');

// Target options
define('_AM_SYSTEM_MENUS_TARGET_SELF', 'اسی ونڈو میں');
define('_AM_SYSTEM_MENUS_TARGET_BLANK', 'نئی ونڈو');

// Permissions
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_CATEGORY', 'وہ گروپ جو اس زمرے کو دیکھ سکتے ہیں');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_CATEGORY_DESC', 'کسی زمرے کے آئٹمز نظر آنے سے پہلے صارفین کو زمرے تک رسائی حاصل ہونی چاہیے۔');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_ITEM', 'وہ گروپ جو اس آئٹم کو دیکھ سکتے ہیں');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_ITEM_DESC', 'آئٹم کی اجازتیں والد زمرے کی اجازت کے بعد جانچی جاتی ہیں۔');

// Errors
define('_AM_SYSTEM_MENUS_ERROR_PERMISSIONS', 'مینو کی تبدیلیاں محفوظ ہو گئیں، لیکن گروپ کی اجازتیں محفوظ نہیں ہو سکیں۔ چیک کریں کہ کن گروپس کو رسائی حاصل ہے۔');
define('_AM_SYSTEM_MENUS_ERROR_CATNOTFOUND', 'زمرہ نہیں ملا');
define('_AM_SYSTEM_MENUS_ERROR_CATPROTECTED', 'محفوظ شدہ زمرہ حذف نہیں کیا جا سکتا');
define('_AM_SYSTEM_MENUS_ERROR_CATINACTIVE', 'فعال نہیں کیا جا سکتا: زمرہ غیر فعال ہے');
define('_AM_SYSTEM_MENUS_ERROR_ITEMNOTFOUND', 'آئٹم نہیں ملا');
define('_AM_SYSTEM_MENUS_ERROR_ITEMPROTECTED', 'محفوظ شدہ آئٹم حذف نہیں کیا جا سکتا');
define('_AM_SYSTEM_MENUS_ERROR_ITEMPARENT', 'غلط والد آئٹم منتخب کیا گیا');
define('_AM_SYSTEM_MENUS_ERROR_ITEMCYCLE', 'والد مقرر نہیں کیا جا سکتا: اس سے دائری حوالہ بن جائے گا');
define('_AM_SYSTEM_MENUS_ERROR_ITEMDEPTH', 'زیادہ سے زیادہ نیسٹنگ گہرائی (3 سطحیں) سے تجاوز ہو گیا');
define('_AM_SYSTEM_MENUS_ERROR_PARENTINACTIVE', 'فعال نہیں کیا جا سکتا: والد آئٹم غیر فعال ہے');
define('_AM_SYSTEM_MENUS_ERROR_NOITEMS', 'اس زمرے میں کوئی ذیلی مینو آئٹم نہیں ہے۔');
define('_AM_SYSTEM_MENUS_ERROR_ITEMEDIT', 'ترمیم سے پہلے اس آئٹم کو فعال کریں');
define('_AM_SYSTEM_MENUS_ERROR_ITEMDISABLE', 'حذف کرنے سے پہلے اس آئٹم کو فعال کریں');
// The front-end MENUS_* labels live in language/<lang>/menus/menus.php.
