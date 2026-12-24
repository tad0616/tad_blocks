<?php
use XoopsModules\Tadtools\Utility;
use XoopsModules\Tad_blocks\Tools;

require_once '../../../../mainfile.php';

// 僅限登入且具「建立自訂區塊」權限者上傳
if (!$xoopsUser || !Utility::power_chk('tad_blocks', 1, '', true, 'tad_blocks')) {
    header('HTTP/1.1 403 Forbidden');
    exit;
}

// 成功時輸出檔案網址，失敗時輸出原因，由 sub_type_form.tpl 判斷
echo Tools::upload('toolbar', 'img', null, 64, 32) ?: Tools::$file_error;
