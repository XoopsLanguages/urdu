<?php

// _LANGCODE: en
// _CHARSET : UTF-8
// Translator: XOOPS Translation Team

define('_XOOPS_SMARTY5_MIGRATION', 'XOOPS Smarty 5 تیاری');
define('_XOOPS_SMARTY5_BADTOKEN', 'سیکیورٹی ٹوکن مطابقت نہیں رکھتا — درخواست نظر انداز کر دی گئی۔ براہ کرم دوبارہ اسکین کریں اور پھر کوشش کریں۔');
define('_XOOPS_SMARTY5_SCAN_SKIPPED', 'کوئی ٹیمپلیٹ اسکین نہیں ہوا — ڈائریکٹری یا ایکسٹینشن درست نہیں تھی۔ کچھ ریکارڈ نہیں ہوا؛ براہ کرم درست کریں اور دوبارہ اسکین کریں۔');

// --- Scanner report (Smarty5ScannerOutput) ---
define('_XOOPS_SMARTY5_SCANNER_RESULTS', 'Smarty 5 تیاری — اسکین کے نتائج');
define('_XOOPS_SMARTY5_SCANNER_RULE', 'اصول');
define('_XOOPS_SMARTY5_SCANNER_TIER', 'درجہ');
define('_XOOPS_SMARTY5_SCANNER_MATCH', 'مماثلت');
define('_XOOPS_SMARTY5_SCANNER_FILE', 'فائل');
define('_XOOPS_SMARTY5_SCANNER_FIXED', 'اصلاحات کی تعداد');
define('_XOOPS_SMARTY5_SCANNER_NOT_WRITABLE', 'قابل تحریر نہیں — خودکار مرمت کے لیے فائل کی اجازتیں درست کریں۔');

// Per-issue notes
define('_XOOPS_SMARTY5_NOTE_AUTOFIX', 'مستقبل سے ہم آہنگ — خودکار طور پر درست کیا جا سکتا ہے (Smarty 4 اور 5 دونوں میں درست)۔');
define('_XOOPS_SMARTY5_NOTE_BLOCKER', 'Smarty 4 رکاوٹ — کمپائل نہیں ہوگا۔ PHP منطق کو ماڈیول کنٹرولر میں منتقل کریں اور نتیجہ assign() کریں، یا پلگ اِن رجسٹر کریں۔');
define('_XOOPS_SMARTY5_NOTE_WARN', 'ممکنہ لفظی مارک اپ (مثلاً ان لائن JS/ASP) — جائزہ لیں؛ خودکار طور پر درست نہیں کیا جاتا۔');
define('_XOOPS_SMARTY5_NOTE_MANUAL', 'Smarty 5 سے پہلے دستی ازسرنو کام درکار ہے — خودکار طور پر درست نہیں کیا جاتا۔');

// Readiness summary
define('_XOOPS_SMARTY5_SUMMARY', 'Smarty 5 تیاری کا خلاصہ');
define('_XOOPS_SMARTY5_SUMMARY_CHECKED', 'جانچی گئی فائلیں');
define('_XOOPS_SMARTY5_SUMMARY_BLOCKERS', 'Smarty 4 رکاوٹیں (لازمی درست کریں)');
define('_XOOPS_SMARTY5_SUMMARY_AUTOFIX', 'مستقبل سے ہم آہنگ (خودکار طور پر قابل اصلاح)');
define('_XOOPS_SMARTY5_SUMMARY_MANUAL', 'دستی ازسرنو کام (Smarty 5 کے لیے منصوبہ بنائیں)');

// --- Repair report (Smarty5RepairOutput) ---
define('_XOOPS_SMARTY5_REPAIR_RESULTS', 'Smarty 5 تیاری — لاگو کی گئی مرمتیں');
define('_XOOPS_SMARTY5_REPAIR_BACKUP', 'بیک اپ');

// --- Preflight form / scan modes ---
define('_XOOPS_SMARTY5_RESCAN_OPTIONS', 'دوبارہ اسکین کے اختیارات');
define('_XOOPS_SMARTY5_SCANNER_RUN', 'اسکین چلائیں');
define('_XOOPS_SMARTY5_SCANNER_END', 'اسکین ختم کریں / آگے بڑھیں');
define('_XOOPS_SMARTY5_SCAN_MODE', 'اسکین موڈ');
define('_XOOPS_SMARTY5_MODE_S4', 'Smarty 4 (3→4 لازمی شرائط)');
define('_XOOPS_SMARTY5_MODE_S5', 'Smarty 5 تیاری');
define('_XOOPS_SMARTY5_MODE_BOTH', 'دونوں (تجویز کردہ)');
define('_XOOPS_SMARTY5_FIX_BUTTON', 'مستقبل سے ہم آہنگ خودکار اصلاحات (بلاک وراثت اور date_format) لاگو کرنے کے لیے «ہاں» پر نشان لگائیں اور اسکین چلائیں۔ صارف کے ترمیم کردہ ٹیمپلیٹس کا پہلے *.preflight-bak میں بیک اپ لیا جاتا ہے۔');

// --- Blocker gate ---
define('_XOOPS_SMARTY5_GATE_RUN_SCAN_FIRST', 'اپ گریڈ جاری رکھنے سے پہلے Smarty 5 تیاری کا اسکین چلائیں۔');
define('_XOOPS_SMARTY5_GATE_BLOCKED', 'جب تک ٹیمپلیٹس میں Smarty 4 سے غیر ہم آہنگ ٹیگز موجود ہیں جو رینڈر نہیں ہوں گے، اپ گریڈ شروع نہیں ہو سکتا۔');
define('_XOOPS_SMARTY5_GATE_BLOCKER_INTRO', 'درج ذیل ٹیمپلیٹس میں &lt;{php}&gt; / &lt;{include_php}&gt; ٹیگز ہیں جو Smarty 4 میں ہٹا دیے گئے:');
define('_XOOPS_SMARTY5_GATE_GUIDANCE', 'PHP منطق کو ماڈیول کنٹرولر میں منتقل کریں اور نتیجہ ٹیمپلیٹ کو assign() کریں، یا Smarty پلگ اِن رجسٹر کریں۔ پھر دوبارہ اسکین کریں۔');
define('_XOOPS_SMARTY5_GATE_RESCAN', 'دوبارہ اسکین کریں');
define('_XOOPS_SMARTY5_GATE_OVERRIDE_LABEL', 'میں سمجھتا ہوں کہ اوپر درج ٹیمپلیٹس میں Smarty 4 سے غیر ہم آہنگ ٹیگز ہیں جو رینڈر نہیں ہوں گے، اور میں پھر بھی آگے بڑھنے کا انتخاب کرتا ہوں۔');
define('_XOOPS_SMARTY5_GATE_OVERRIDE_BUTTON', 'رکاوٹوں کے باوجود آگے بڑھیں');
define('_XOOPS_SMARTY5_GATE_PROCEED', 'کوئی رکاوٹ نہیں ملی — آپ اپ گریڈ جاری رکھ سکتے ہیں۔');

// --- Scanner offer (welcome panel) ---
define(
    '_XOOPS_SMARTY5_SCANNER_OFFER',
    <<<'EOT'
<h3>اپنے ٹیمپلیٹس کو Smarty 5 کے لیے تیار کرنا</h3>

<p>XOOPS 2.7.x <strong>Smarty 4</strong> پر چلتا ہے۔ یہ تیاری اسکین آج آپ کی سائٹ کو Smarty 4 پر چلتا رکھتا ہے اور ساتھ ہی اسے مستقبل کے Smarty 5 انجن کے لیے تیار کرتا ہے، تاکہ بعد میں کوئی حیرت نہ ہو:</p>
<ul>
<li><strong>رکاوٹیں</strong> (<code>&lt;{php}&gt;</code>، <code>&lt;{include_php}&gt;</code>) سرخ رنگ میں رپورٹ ہوتی ہیں — اپ گریڈ شروع ہونے سے پہلے انہیں ہٹانا لازمی ہے۔</li>
<li><strong>مستقبل سے ہم آہنگ</strong> آئٹمز (بلاک وراثت، <code>date_format</code>) درخواست پر خودکار طور پر درست ہو جاتے ہیں — پہلے بیک اپ لیا جاتا ہے، Smarty 4 پر آؤٹ پٹ یکساں رہتا ہے۔</li>
<li><strong>دستی ازسرنو کام</strong> کے آئٹمز (<code>{insert}</code>، <code>{make_nocache}</code>، مقامی تاریخ کے فارمیٹ، نیٹیو موڈیفائرز) آپ کے منصوبہ بنانے کے لیے رپورٹ ہوتے ہیں — انہیں کبھی خاموشی سے دوبارہ نہیں لکھا جاتا۔</li>
</ul>
EOT,
);
