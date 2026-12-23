<?php declare(strict_types=1);

/*
 You may not change or alter any portion of this comment or credits
 of supporting developers from this source code or any supporting source code
 which is considered copyrighted (c) material of the original comment or credit authors.
*/

/**
 * @copyright 2000-2026 XOOPS Project (https://xoops.org)
 * @license   GNU GPL 2.0 or later (https://www.gnu.org/licenses/gpl-2.0.html)
 * @author    XOOPS Development Team
 */

$define = static function (string $name, mixed $value): void {
    if (!\defined($name)) {
        \define($name, $value);
    }
};

$define('_CO_MTOOLS_GDLIBSTATUS', 'GD لائبریری سپورٹ: ');
$define('_CO_MTOOLS_GDLIBVERSION', 'GD لائبریری ورژن: ');
$define('_CO_MTOOLS_GDOFF', '<span style=\'font-weight: bold;\'>غیر فعال</span> (تھمب نیل دستیاب نہیں)');
$define('_CO_MTOOLS_GDON', '<span style=\'font-weight: bold;\'>فعال</span> (تھمب نیل دستیاب ہیں)');
$define('_CO_MTOOLS_IMAGEINFO', 'سرور کی حالت');
$define('_CO_MTOOLS_MAXPOSTSIZE', 'زیادہ سے زیادہ اجازت شدہ پوسٹ سائز (php.ini میں post_max_size ہدایت): ');
$define('_CO_MTOOLS_MAXUPLOADSIZE', 'زیادہ سے زیادہ اجازت شدہ اپ لوڈ سائز (php.ini میں upload_max_filesize ہدایت): ');
$define('_CO_MTOOLS_MEMORYLIMIT', 'میموری کی حد (php.ini میں memory_limit ہدایت): ');
$define('_CO_MTOOLS_METAVERSION', '<span style=\'font-weight: bold;\'>ڈاؤن لوڈز میٹا ورژن:</span> ');
$define('_CO_MTOOLS_OFF', '<span style=\'font-weight: bold;\'>بند</span>');
$define('_CO_MTOOLS_ON', '<span style=\'font-weight: bold;\'>چالو</span>');
$define('_CO_MTOOLS_SERVERPATH', 'XOOPS روٹ تک سرور کا راستہ: ');
$define('_CO_MTOOLS_SERVERUPLOADSTATUS', 'سرور اپ لوڈ کی حالت: ');
$define('_CO_MTOOLS_SPHPINI', '<span style=\'font-weight: bold;\'>PHP ini فائل سے لی گئی معلومات:</span>');
$define('_CO_MTOOLS_UPLOADPATHDSC', 'نوٹ: اپ لوڈ کے راستے میں آپ کے اپ لوڈ فولڈر کا مکمل سرور راستہ *لازمی* ہونا چاہیے۔');

$define('_CO_MTOOLS_PRINT', '<span style=\'font-weight: bold;\'>پرنٹ کریں</span>');
$define('_CO_MTOOLS_PDF', '<span style=\'font-weight: bold;\'>PDF بنائیں</span>');

$define('_CO_MTOOLS_UPGRADEFAILED0', 'اپ ڈیٹ ناکام - فیلڈ \'%s\' کا نام تبدیل نہیں ہو سکا');
$define('_CO_MTOOLS_UPGRADEFAILED1', 'اپ ڈیٹ ناکام - نئے فیلڈز شامل نہیں ہو سکے');
$define('_CO_MTOOLS_UPGRADEFAILED2', 'اپ ڈیٹ ناکام - ٹیبل \'%s\' کا نام تبدیل نہیں ہو سکا');
$define('_CO_MTOOLS_ERROR_COLUMN', 'ڈیٹابیس میں کالم نہیں بنایا جا سکا : %s');
$define('_CO_MTOOLS_ERROR_BAD_XOOPS', 'اس ماڈیول کو XOOPS %s+ درکار ہے (%s انسٹال ہے)');
$define('_CO_MTOOLS_ERROR_BAD_PHP', 'اس ماڈیول کو PHP ورژن %s+ درکار ہے (%s انسٹال ہے)');
$define('_CO_MTOOLS_ERROR_TAG_REMOVAL', 'Tag ماڈیول سے ٹیگز نہیں ہٹائے جا سکے');

$define('_CO_MTOOLS_' . 'FOLDERS_DELETED_OK', 'اپ لوڈ فولڈرز حذف کر دیے گئے ہیں');

// Error Msgs
$define('_CO_MTOOLS_' . 'ERROR_BAD_DEL_PATH', '%s ڈائریکٹری حذف نہیں ہو سکی');
$define('_CO_MTOOLS_' . 'ERROR_BAD_REMOVE', '%s حذف نہیں ہو سکا');
$define('_CO_MTOOLS_' . 'ERROR_NO_PLUGIN', 'پلگ ان لوڈ نہیں ہو سکا');

//Help
$define('_CO_MTOOLS_' . 'DIRNAME', 'mtools');
$define('_CO_MTOOLS_' . 'HELP_HEADER', __DIR__ . '/help/helpheader.tpl');
$define('_CO_MTOOLS_' . 'BACK_2_ADMIN', 'انتظامیہ پر واپس جائیں: ');
$define('_CO_MTOOLS_' . 'OVERVIEW', 'جائزہ');

//\define('_CO_MTOOLS_HELP_DIR', __DIR__);

//help multipage
$define('_CO_MTOOLS_' . 'DISCLAIMER', 'اعلانِ لاتعلقی');
$define('_CO_MTOOLS_' . 'LICENSE', 'لائسنس');
$define('_CO_MTOOLS_' . 'SUPPORT', 'معاونت');

//Sample Data
$define('_CO_MTOOLS_' . 'GENERATE_DATA', 'آزمائشی ڈیٹا بنائیں');
$define('_CO_MTOOLS_' . 'GENERATE_COUNT', 'ریکارڈز کی تعداد');
$define('_CO_MTOOLS_' . 'GENERATE_LANGUAGE', 'زبان');
$define('_CO_MTOOLS_' . 'GENERATE_SEED', 'رینڈم سیڈ (اختیاری)');
$define('_CO_MTOOLS_' . 'GENERATE_ADD', 'شامل کریں');
$define('_CO_MTOOLS_' . 'GENERATE_REPLACE', 'تبدیل کریں');
$define('_CO_MTOOLS_' . 'GENERATE_NO_TEXT', 'اس زبان کے لیے کوئی متن ساز دستیاب نہیں');
$define('_CO_MTOOLS_' . 'GENERATE_INVALID', 'ڈیٹا بنانے کے اختیارات غلط ہیں۔');
$define('_CO_MTOOLS_' . 'GENERATE_EXPIRED', 'فارم غلط ہے یا اس کی میعاد ختم ہو چکی ہے۔ فارم دوبارہ کھولیں۔');
$define('_CO_MTOOLS_' . 'GENERATE_DELETE', '"تبدیل کریں" ان ٹیبلز کی تمام موجودہ قطاریں حذف کر دیتا ہے۔');
$define('_CO_MTOOLS_' . 'GENERATE_NO_ROLLBACK', 'ان تحریروں کو واپس نہیں کیا جا سکتا۔');
$define('_CO_MTOOLS_' . 'GENERATE_CONFIRM', 'تبدیلی کی تصدیق کریں');
$define('_CO_MTOOLS_' . 'GENERATE_SUCCESS', '%d قطاریں سیڈ %d کے ساتھ بنائی گئیں۔');
$define('_CO_MTOOLS_IMPORT_UPLOAD_FAILED', 'کوئی قطار تبدیل نہیں ہوئی۔ نمونہ اپ لوڈز %s میں کاپی نہیں ہو سکیں۔');
$define('_CO_MTOOLS_IMPORT_FILE_RECOVERY', 'ان مکمل شدہ فائل تحریروں کو درآمد سے پہلے کے بیک اپ سے ملا کر دیکھیں اور ضرورت ہو تو بحال کریں: %s');
$define('_CO_MTOOLS_' . 'DATASET_SET', 'ڈیٹا سیٹ');
$define('_CO_MTOOLS_' . 'DATASET_ROWS', 'قطاریں');
$define('_CO_MTOOLS_' . 'DATASET_IMPORT', 'نمونہ ڈیٹا درآمد کریں');
$define('_CO_MTOOLS_' . 'DATASET_EXPORT', 'ٹیبلز YAML میں برآمد کریں');
$define('_CO_MTOOLS_' . 'DATASET_EXPORT_NOTE', 'برآمدات ماڈیول کے عوامی فولڈر میں محفوظ ہوتی ہیں اور ان میں صرف نمونہ ڈیٹا ہونا چاہیے۔');
$define('_CO_MTOOLS_' . 'DATASET_LABEL', 'برآمد کا لیبل (اختیاری)');
$define('_CO_MTOOLS_' . 'DATASET_DELETE', 'یہ ڈیٹا سیٹ حذف کریں');
$define('_CO_MTOOLS_' . 'DATASET_EXPIRED', 'فارم غلط ہے یا اس کی میعاد ختم ہو چکی ہے۔ فارم دوبارہ کھولیں۔');
$define('_CO_MTOOLS_' . 'DATASET_PROTECTED', 'صرف مقامی برآمد کو حذف کیا جا سکتا ہے۔');
$define('_CO_MTOOLS_' . 'DATASET_REMOVE', '%s اور اس کی اپنی اپ لوڈز حذف کریں؟');
$define('_CO_MTOOLS_' . 'DATASET_REPLACE', '%s درآمد کریں؟ اس سے ماڈیول کا تمام موجودہ ڈیٹا حذف ہو جائے گا۔ MyISAM کی تبدیلیاں واپس نہیں کی جا سکتیں۔');
$define('_CO_MTOOLS_' . 'DATASET_MISMATCH', 'نمونہ ماڈیول ورژن %s استعمال کرتا ہے۔ انسٹال شدہ ورژن %s ہے۔');
$define('_CO_MTOOLS_' . 'DATASET_NO_FILES', 'اس سیٹ میں کوئی اپ لوڈ نہیں۔ حوالہ دی گئی فائلیں غائب ہو سکتی ہیں۔');
$define('_CO_MTOOLS_' . 'DATASET_CONFIRM', 'تصدیق کریں');
$define('_CO_MTOOLS_' . 'DATASET_DELETED', 'ڈیٹا سیٹ ہٹا دیا گیا۔');
$define('_CO_MTOOLS_' . 'DATASET_RETRY', 'حذف کرنے کی دوبارہ کوشش:');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA', 'نمونہ ڈیٹا درآمد کریں (تمام موجودہ ڈیٹا حذف ہو جائے گا)');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_CONFIRM', 'کیا آپ واقعی نمونہ ڈیٹا درآمد کرنا چاہتے ہیں؟ (اس سے تمام موجودہ ڈیٹا حذف ہو جائے گا)');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_SUCCESS', 'نمونہ ڈیٹا کامیابی سے درآمد ہو گیا');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_COPYFAIL', 'نمونہ ڈیٹا کی قطاریں درآمد ہو گئیں، مگر یہ فولڈرز کاپی نہیں ہو سکے (فائلیں کاپی کرنے کے لیے ویب ماسٹر درکار ہے): %s');
$define('_CO_MTOOLS_' . 'SAVE_SAMPLEDATA', 'ٹیبلز YAML میں برآمد کریں');
$define('_CO_MTOOLS_' . 'SAVE_SAMPLEDATA_SUCCESS', 'ٹیبلز کامیابی سے YAML میں برآمد ہو گئے');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA', 'نمونہ ڈیٹا صاف کریں');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA_OK', 'نمونہ ڈیٹا صاف کر دیا گیا ہے');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA_CONFIRM', 'کیا آپ واقعی نمونہ ڈیٹا صاف کرنا چاہتے ہیں؟ (اس سے تمام موجودہ ڈیٹا حذف ہو جائے گا)');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA', 'ڈیٹابیس اسکیما YAML میں برآمد کریں');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA_SUCCESS', 'ڈیٹابیس اسکیما کامیابی سے YAML میں برآمد ہو گیا');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA_ERROR', 'خرابی: ڈیٹابیس اسکیما کی YAML میں برآمد ناکام ہو گئی');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLE_BUTTON', 'نمونہ بٹن دکھائیں؟');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLE_BUTTON_DESC', 'اگر ہاں ہو تو منتظم کو "نمونہ ڈیٹا شامل کریں" بٹن نظر آئے گا۔ پہلی تنصیب میں طے شدہ قدر ہاں ہوتی ہے۔');
$define('_CO_MTOOLS_' . 'HIDE_SAMPLEDATA_BUTTONS', 'درآمد کے بٹن چھپائیں');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLEDATA_BUTTONS', 'درآمد کے بٹن دکھائیں');

$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_FAILURE', 'نمونہ ڈیٹا کی درآمد ناکام ہو گئی');

$define('_CO_MTOOLS_' . 'CONFIRM', 'تصدیق کریں');

//letter choice
$define('_CO_MTOOLS_' . 'BROWSETOTOPIC', '<span style=\'font-weight: bold;\'>اشیاء کو حروفِ تہجی کی ترتیب سے دیکھیں</span>');
$define('_CO_MTOOLS_' . 'OTHER', 'دیگر');
$define('_CO_MTOOLS_' . 'ALL', 'سب');

// block defines
$define('_CO_MTOOLS_' . 'ACCESSRIGHTS', 'رسائی کے حقوق');
$define('_CO_MTOOLS_' . 'ACTION', 'عمل');
$define('_CO_MTOOLS_' . 'ACTIVERIGHTS', 'فعال حقوق');
$define('_CO_MTOOLS_' . 'BADMIN', 'بلاک انتظامیہ');
$define('_CO_MTOOLS_' . 'BLKDESC', 'تفصیل');
$define('_CO_MTOOLS_' . 'CBCENTER', 'مرکز درمیان');
$define('_CO_MTOOLS_' . 'CBLEFT', 'مرکز بائیں');
$define('_CO_MTOOLS_' . 'CBRIGHT', 'مرکز دائیں');
$define('_CO_MTOOLS_' . 'SBLEFT', 'بائیں');
$define('_CO_MTOOLS_' . 'SBRIGHT', 'دائیں');
$define('_CO_MTOOLS_' . 'SIDE', 'سیدھ');
$define('_CO_MTOOLS_' . 'TITLE', 'عنوان');
$define('_CO_MTOOLS_' . 'VISIBLE', 'نظر آنے والا');
$define('_CO_MTOOLS_' . 'VISIBLEIN', 'کہاں نظر آئے');
$define('_CO_MTOOLS_' . 'WEIGHT', 'وزن');

$define('_CO_MTOOLS_' . 'PERMISSIONS', 'اجازتیں');
$define('_CO_MTOOLS_' . 'BLOCKS', 'بلاکس کا انتظام');
$define('_CO_MTOOLS_' . 'BLOCKS_DESC', 'بلاکس/گروپ کا انتظام');

$define('_CO_MTOOLS_' . 'BLOCKS_MANAGMENT', 'منظم کریں');
$define('_CO_MTOOLS_' . 'BLOCKS_ADDBLOCK', 'نیا بلاک شامل کریں');
$define('_CO_MTOOLS_' . 'BLOCKS_EDITBLOCK', 'بلاک میں ترمیم کریں');
$define('_CO_MTOOLS_' . 'BLOCKS_CLONEBLOCK', 'بلاک کلون کریں');

//myblocksadmin
$define('_CO_MTOOLS_' . 'AGDS', 'منتظم گروہ');
$define('_CO_MTOOLS_' . 'BCACHETIME', 'کیش کا وقت');
$define('_CO_MTOOLS_' . 'BLOCKS_ADMIN', 'بلاکس کا انتظام');
$define('_CO_MTOOLS_' . 'UPDATE_SUCCESS', 'اپ ڈیٹ کامیاب');

//Template Admin
$define('_CO_MTOOLS_' . 'TPLSETS', 'سانچوں کا انتظام');
$define('_CO_MTOOLS_' . 'GENERATE', 'بنائیں');
$define('_CO_MTOOLS_' . 'FILENAME', 'فائل کا نام');

//Menu
$define('_CO_MTOOLS_' . 'ADMENU_MIGRATE', 'منتقلی');
$define('_CO_MTOOLS_' . 'FOLDER_YES', 'فولڈر "%s" موجود ہے');
$define('_CO_MTOOLS_' . 'FOLDER_NO', 'فولڈر "%s" موجود نہیں۔ مطلوبہ فولڈر CHMOD 777 کے ساتھ بنائیں۔');
$define('_CO_MTOOLS_' . 'SHOW_DEV_TOOLS', 'ڈیولپمنٹ ٹولز بٹن دکھائیں؟');
$define('_CO_MTOOLS_' . 'SHOW_DEV_TOOLS_DESC', 'اگر ہاں ہو تو منتظم کو "منتقلی" ٹیب اور دیگر ڈیولپمنٹ ٹولز نظر آئیں گے۔');
$define('_CO_MTOOLS_' . 'ADMENU_FEEDBACK', 'آراء');
$define('_CO_MTOOLS_' . 'MIGRATE_OK', 'ڈیٹابیس موجودہ اسکیما پر منتقل ہو گیا۔');
$define('_CO_MTOOLS_' . 'MIGRATE_WARNING', 'انتباہ! یہ صرف ڈیولپرز کے لیے ہے۔ موجودہ ڈیٹابیس سے اسکیما فائل لکھنے کی تصدیق کریں۔');
$define('_CO_MTOOLS_' . 'MIGRATE_SCHEMA_OK', 'موجودہ اسکیما فائل لکھ دی گئی');

//Latest Version Check
$define('_CO_MTOOLS_' . 'NEW_VERSION', 'نیا ورژن: ');

//DirectoryChecker
$define('_CO_MTOOLS_' . 'AVAILABLE', '<span style=\'color: green;\'>دستیاب</span>');
$define('_CO_MTOOLS_' . 'NOTAVAILABLE', '<span style=\'color: red;\'>دستیاب نہیں</span>');
$define('_CO_MTOOLS_' . 'NOTWRITABLE', '<span style=\'color: red;\'>اجازت ( %d ) ہونی چاہیے، لیکن ( %d ) ہے</span>');
$define('_CO_MTOOLS_' . 'CREATETHEDIR', 'فولڈر بنائیں');
$define('_CO_MTOOLS_' . 'SETMPERM', 'اجازت مقرر کریں');
$define('_CO_MTOOLS_' . 'DIRCREATED', 'ڈائریکٹری بنا دی گئی ہے');
$define('_CO_MTOOLS_' . 'DIRNOTCREATED', 'ڈائریکٹری نہیں بنائی جا سکتی');
$define('_CO_MTOOLS_' . 'PERMSET', 'اجازت مقرر کر دی گئی ہے');
$define('_CO_MTOOLS_' . 'PERMNOTSET', 'اجازت مقرر نہیں کی جا سکتی');

//FileChecker
//\define('_CO_MTOOLS_AVAILABLE', "<span style='color: green;'>Available</span>");
//\define('_CO_MTOOLS_NOTAVAILABLE', "<span style='color: red;'>Not available</span>");
//\define('_CO_MTOOLS_NOTWRITABLE', "<span style='color: red;'>Should have permission ( %d ), but it has ( %d )</span>");
//\define('_CO_MTOOLS_COPYTHEFILE', 'Copy it');
//\define('_CO_MTOOLS_CREATETHEFILE', 'Create it');
//\define('_CO_MTOOLS_SETMPERM', 'Set the permission');

$define('_CO_MTOOLS_FILECOPIED', 'فائل کاپی ہو گئی ہے');
$define('_CO_MTOOLS_FILENOTCOPIED', 'فائل کاپی نہیں کی جا سکتی');

//\define('_CO_MTOOLS_PERMSET', 'The permission has been set');
//\define('_CO_MTOOLS_PERMNOTSET', 'The permission cannot be set');

//image config
$define('_CO_MTOOLS_CONFIG_EXT_IMAGE', 'بیرونی تصویر کی ترتیب');

$define('_CO_MTOOLS_CONFIG_STYLING_START', '<span style="color: #FF0000; font-size: Small;  font-weight: bold;">:: ');
$define('_CO_MTOOLS_CONFIG_STYLING_END', ' ::</span> ');
$define('_CO_MTOOLS_CONFIG_STYLING_DESC_START', '<span style="color: #FF0000; font-size: Small;">');
$define('_CO_MTOOLS_CONFIG_STYLING_DESC_END', '</span> ');

$define('_CO_MTOOLS_PREFERENCE_BREAK_CONFIG_IMAGE', constant('_CO_MTOOLS_CONFIG_STYLING_START') . constant('_CO_MTOOLS_CONFIG_EXT_IMAGE') . constant('_CO_MTOOLS_CONFIG_STYLING_END'));
$define('_CO_MTOOLS_IMAGE_WIDTH', 'تصویر کی نمائشی چوڑائی');
$define('_CO_MTOOLS_IMAGE_WIDTH_DSC', 'تصویر دکھانے کی چوڑائی');
$define('_CO_MTOOLS_IMAGE_HEIGHT', 'تصویر کی نمائشی اونچائی');
$define('_CO_MTOOLS_IMAGE_HEIGHT_DSC', 'تصویر دکھانے کی اونچائی');
$define('_CO_MTOOLS_IMAGE_CONFIG', '<span style="color: #FF0000; font-size: Small;  font-weight: bold;">--- بیرونی تصویر کی ترتیب ---</span> ');
$define('_CO_MTOOLS_IMAGE_CONFIG_DSC', '');
$define('_CO_MTOOLS_IMAGE_UPLOAD_PATH', 'تصویر اپ لوڈ کا راستہ');
$define('_CO_MTOOLS_IMAGE_UPLOAD_PATH_DSC', 'تصاویر اپ لوڈ کرنے کا راستہ');

$define('_CO_MTOOLS_IMAGE_FILE_SIZE', 'تصویری فائل کا سائز (بائٹس میں)');
$define('_CO_MTOOLS_IMAGE_FILE_SIZE_DSC','تصویری فائل کا زیادہ سے زیادہ سائز (بائٹس میں)');

//Module Stats
$define('_CO_MTOOLS_STATS_SUMMARY', 'ماڈیول کے اعدادوشمار');
$define('_CO_MTOOLS_TOTAL_CATEGORIES', 'زمرے:');
$define('_CO_MTOOLS_TOTAL_ITEMS', 'اشیاء');
$define('_CO_MTOOLS_TOTAL_OFFLINE', 'غیر شائع شدہ');
$define('_CO_MTOOLS_TOTAL_PUBLISHED', 'شائع شدہ');
$define('_CO_MTOOLS_TOTAL_REJECTED', 'مسترد شدہ');
$define('_CO_MTOOLS_TOTAL_SUBMITTED', 'جائزے کے منتظر');

$define('_CO_MTOOLS_ERROR403', 'آپ کو یہ صفحہ دیکھنے کی اجازت نہیں!');

//Preferences
$define('_CO_MTOOLS_TRUNCATE_LENGTH', 'طویل متن کے خانے کو مختصر کرنے کے لیے حروف کی تعداد');
$define('_CO_MTOOLS_TRUNCATE_LENGTH_DESC', 'طویل متن کے خانوں کو مختصر کرنے کے لیے حروف کی زیادہ سے زیادہ تعداد مقرر کریں');

$define('_CO_MTOOLS_DELETE_BLOCK_CONFIRM', 'کیا آپ واقعی یہ بلاک حذف کرنا چاہتے ہیں؟');

//Cloning
$define('_CO_MTOOLS_CLONE', 'کلون');
$define('_CO_MTOOLS_CLONE_DSC', 'ماڈیول کلون کرنا پہلے کبھی اتنا آسان نہ تھا! بس مطلوبہ نام لکھیں اور جمع کرانے کا بٹن دبائیں!');
$define('_CO_MTOOLS_CLONE_TITLE', '%s کلون کریں');
$define('_CO_MTOOLS_CLONE_NAME', 'نئے ماڈیول کے لیے نام منتخب کریں');
$define('_CO_MTOOLS_CLONE_NAME_DSC', 'خاص حروف استعمال نہ کریں! <br>کسی موجودہ ماڈیول کی ڈائریکٹری کا نام یا ڈیٹابیس ٹیبل کا نام منتخب نہ کریں!');
$define('_CO_MTOOLS_CLONE_INVALIDNAME', 'خرابی: ماڈیول کا نام غلط ہے، براہ کرم کوئی اور نام آزمائیں!');
$define('_CO_MTOOLS_CLONE_EXISTS', 'خرابی: ماڈیول کا یہ نام پہلے ہی استعمال میں ہے، براہ کرم کوئی اور نام آزمائیں!');
$define('_CO_MTOOLS_CLONE_CONGRAT', 'مبارک ہو! %s کامیابی سے بن گیا!<br>آپ زبان کی فائلوں میں تبدیلیاں کرنا چاہ سکتے ہیں۔');
$define('_CO_MTOOLS_CLONE_IMAGEFAIL', 'توجہ فرمائیں، نئے ماڈیول کا لوگو نہیں بن سکا۔ براہ کرم assets/images/logo_module.png کو دستی طور پر تبدیل کرنے پر غور کریں!');
$define('_CO_MTOOLS_CLONE_FAIL', 'معذرت، نیا کلون نہیں بن سکا۔ ممکن ہے آپ کو \'modules\' فولڈر پر عارضی طور پر لکھنے کی اجازت (CHMOD 777) دے کر دوبارہ کوشش کرنی پڑے۔');

//JSON-LD generation of www.schema.org
$define('_CO_MTOOLS_GENERATE_JSONLD', 'JSON LD کے ذریعے اسکیما مارک اپ بنائیں');
$define('_CO_MTOOLS_GENERATE_JSONLD_DESC', 'اپنے ماڈیول پر ساختہ ڈیٹا کا مارک اپ لگائیں تاکہ سرچ انجن آپ کے ویب صفحے کا مواد بہتر سمجھ سکیں');

//Repository not found
$define('_CO_MTOOLS_REPO_NOT_FOUND', 'ریپوزٹری نہیں ملی: ');
//Release not found
$define('_CO_MTOOLS_NO_REL_FOUND', 'جاری شدہ ورژن نہیں ملا: ');
//rename upload folder on uninstall
$define('_CO_MTOOLS_ERROR_FOLDER_RENAME_FAILED', 'اپ لوڈ فولڈر کا نام تبدیل نہیں ہو سکا، براہ کرم دستی طور پر تبدیل کریں');

//TCPDF
$define('_CO_MTOOLS_ERROR_NO_PDF', 'TCPDF for XOOPS، /class/libraries/vendor/tecnickcom/tcpdf/ میں انسٹال نہیں ہے <br> اسے حاصل کرنے کا طریقہ جاننے کے لیے براہ کرم /docs/readme.txt پڑھیں یا مدد کے ٹیب پر کلک کریں!');

// 1.8.0
$define('_CO_MTOOLS_SAVE_SAMPLEDATA_FAILURE', 'برآمد ناکام ہوئی اور کچھ بھی برآمد نہیں ہوا: %s');
$define('_CO_MTOOLS_EXPORT_SCHEMA_UNAVAILABLE', 'ڈیٹابیس اسکیما برآمد کرنا دستیاب نہیں۔');
$define('_CO_MTOOLS_PERMISSION_RESTORE_FAILED', 'بلاک کی اجازتیں محفوظ نہیں ہو سکیں، اور پچھلی اجازتیں بحال نہیں ہو سکیں۔ بلاک کی اجازتیں جانچیں۔');
$define('_CO_MTOOLS_PERMISSION_SAVE_FAILED', 'بلاک کی اجازتیں محفوظ نہیں ہو سکیں؛ پچھلی اجازتیں برقرار رکھی گئیں۔');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_RECOVERY', 'کمٹ شدہ ٹیبلز: %s۔ مکمل شدہ فائل تحریریں: %s۔ ناکام فولڈرز کو دوبارہ کاپی کرنے کی کوشش کریں، یا درج شدہ ڈیٹا اور فائلیں درآمد سے پہلے کے بیک اپ سے بحال کریں۔ نئی بنی ہوئی فائلیں ہٹا دیں۔');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_NO_PERMISSIONS', 'ماڈیول میں اجازتوں کی کوئی نمونہ فائل نہیں؛ اس کی اجازتیں تبدیل نہیں کی گئیں۔');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_SKIPPED_PERMISSIONS', 'اجازتوں کی چھوڑی گئی غلط قطاریں: %d۔');
$define('_CO_MTOOLS_SAMPLEDATA_NO_TRANSACTION', 'ٹیبلز کو ٹرانزیکشن کے بغیر تبدیل کیا گیا، کیونکہ %s: ناکامی کی صورت میں تبدیلی واپس نہ ہو سکتی۔');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_MIXED_PERMISSIONS', 'اجازتوں کی نمونہ فائل میں ایک سے زیادہ ماڈیولز کی اجازتیں ہیں، اس لیے اسے چھوڑ دیا گیا؛ ماڈیول کی اجازتیں تبدیل نہیں کی گئیں۔');
$define('_CO_MTOOLS_SAMPLEDATA_FOREIGN_KEYS_UNVERIFIED', '%s کا حوالہ دینے والی فارن کیز پوری طرح نہیں پڑھی جا سکیں۔ جانچیں کہ آیا قطاریں حذف کرنے سے دوسرے ٹیبلز متاثر ہوئے۔');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_EMPTY_PERMISSIONS', 'اجازتوں کی نمونہ فائل میں کوئی درست اجازت نہیں، اس لیے اسے چھوڑ دیا گیا؛ ماڈیول کی اجازتیں تبدیل نہیں کی گئیں۔');
$define('_CO_MTOOLS_PERMISSION_SAVE_PARTIAL', 'کچھ بلاک اجازتیں محفوظ ہو گئیں اور کچھ نہیں ہو سکیں؛ ان بلاکس کی پچھلی اجازتیں برقرار ہیں۔ بلاک کی اجازتیں جانچیں۔');
$define('_CO_MTOOLS_PERMISSION_DELETE_FAILED', 'بلاک حذف ہو گیا، لیکن اس کی اجازتیں نہیں ہٹائی جا سکیں۔ بلاک کی اجازتیں جانچیں۔');
$define('_CO_MTOOLS_EXPORT_UPLOAD_WEBMASTER', 'حوالہ دی گئی فائل %s کو ویب ماسٹر ہی برآمد کر سکتا ہے۔');
$define('_CO_MTOOLS_EXPORT_UPLOAD_INVALID', '%s میں فائل کا نام یا ایکسٹینشن اجازت یافتہ نہیں۔ برآمد سے پہلے حوالہ درست کریں۔');
$define('_CO_MTOOLS_EXPORT_UPLOAD_MISSING', '%s پر فائل موجود نہیں۔ فائل وہاں رکھیں یا اس کا حوالہ دینے والا ریکارڈ حذف کریں، پھر دوبارہ برآمد کریں۔');
$define('_CO_MTOOLS_EXPORT_UPLOAD_OUTSIDE', 'فائل %s ماڈیول اپ لوڈ فولڈر سے باہر کی طرف جاتی ہے۔ اسے اس فولڈر کے اندر رکھیں۔');
$define('_CO_MTOOLS_EXPORT_UPLOAD_LINK', '%s کی فائل یا اپ لوڈ فولڈر ایک لنک ہے۔ عام فائل اور فولڈر استعمال کریں۔');
$define('_CO_MTOOLS_EXPORT_UPLOAD_TARGET', '%s کے لیے برآمد کی منزل غیر محفوظ ہے۔ نمونہ ڈائریکٹری اور اس کے لنکس جانچیں۔');
$define('_CO_MTOOLS_EXPORT_UPLOAD_FOLDER', '%s کے لیے برآمدی فولڈر نہیں بنایا جا سکتا۔ ڈائریکٹری کی اجازتیں اور دستیاب جگہ جانچیں۔');
$define('_CO_MTOOLS_EXPORT_UPLOAD_COPY', '%s کو پڑھا یا کاپی نہیں کیا جا سکتا۔ فائل کی اجازتیں اور دستیاب جگہ جانچیں۔');
$define('_CO_MTOOLS_EXPORT_UPLOAD_CHANGED', '%s کا چیک سم برآمد کے دوران تبدیل ہو گیا۔ فائل کی اپ ڈیٹس مکمل ہونے کا انتظار کریں اور دوبارہ کوشش کریں۔');
