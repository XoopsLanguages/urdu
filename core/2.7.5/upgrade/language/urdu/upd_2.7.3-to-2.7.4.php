<?php
/**
 * Messages logged by the 2.7.3 to 2.7.4 upgrade patch (upd_2.7.3-to-2.7.4/index.php).
 *
 * @copyright (c) 2000-2026 XOOPS Project (https://xoops.org)
 * @license GNU GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 */

// Task: user2fatable
define('_XOOPS_UPGRADE_274_2FA_TABLE_CHECK', 'user_2fa ٹیبل کی موجودگی چیک کرنے کے لیے information_schema پڑھا نہیں جا سکا');
define('_XOOPS_UPGRADE_274_2FA_TABLE_NOT_CREATED', 'information_schema پڑھا نہیں جا سکا؛ user_2fa ٹیبل نہیں بنایا گیا');

// Task: twofactormode
define('_XOOPS_UPGRADE_274_MODE_CHECK', 'twofactor_mode ترجیح کی موجودگی چیک کرنے کے لیے config ٹیبل پڑھا نہیں جا سکا');
define('_XOOPS_UPGRADE_274_MODE_OPTIONS_CHECK', 'twofactor_mode کے اختیارات چیک کرنے کے لیے configoption ٹیبل پڑھا نہیں جا سکا');
define('_XOOPS_UPGRADE_274_MODE_NOT_INSERTED', 'config ٹیبل پڑھا نہیں جا سکا؛ twofactor_mode ترجیح درج نہیں کی گئی');
define('_XOOPS_UPGRADE_274_MODE_NOT_FOUND', 'twofactor_mode ترجیح کی قطار درج کیے جانے کے بعد نہیں ملی');
define('_XOOPS_UPGRADE_274_MODE_OPTIONS_NOT_INSERTED', 'configoption ٹیبل پڑھا نہیں جا سکا؛ twofactor_mode کے اختیارات درج نہیں کیے گئے');

// Task: emoticons
define('_XOOPS_UPGRADE_274_EMOTICONS_CHECK', 'SCEditor ایموٹیکونز چیک کرنے کے لیے smiles ٹیبل پڑھا نہیں جا سکا');

// Task: editorprefs
define('_XOOPS_UPGRADE_274_EDITORS_CHECK', 'ایڈیٹرز کی ترجیحات چیک نہیں کی جا سکیں');
define('_XOOPS_UPGRADE_274_EDITORS_NOT_INSERTED', 'ایڈیٹرز کی ترجیحات درج نہیں کی گئیں');
// %s is the preference name
define('_XOOPS_UPGRADE_274_EDITORS_OPTION_PARENT', 'اس کے اختیارات کے لیے %s ترجیح نہیں ملی');
// %d is the preference category ID
define('_XOOPS_UPGRADE_274_EDITORS_CATEGORY_TAKEN', 'ترجیحات کا زمرہ %d پہلے ہی کسی دوسرے زمرے کے زیر استعمال ہے؛ ایڈیٹرز کی ترجیحات کو یہ ID درکار ہے');

// Migration locks; %s is the task being locked (twofactor_mode, emoticons, editorprefs)
define('_XOOPS_UPGRADE_274_LOCK_ACQUIRE', '%s مائیگریشن لاک حاصل نہیں ہو سکا؛ اپ گریڈ دوبارہ آزمائیں');
define('_XOOPS_UPGRADE_274_LOCK_RELEASE', '%s مائیگریشن لاک جاری نہیں ہو سکا');
