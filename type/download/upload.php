<?php
use XoopsModules\Tadtools\TadUpFiles;
use XoopsModules\Tadtools\Utility;

require_once '../../../../mainfile.php';

// 僅限登入且具「建立自訂區塊」權限者上傳
if (!$xoopsUser || !Utility::power_chk('tad_blocks', 1, '', true, 'tad_blocks')) {
    header('HTTP/1.1 403 Forbidden');
    exit;
}

$TadUpFiles = new TadUpFiles('tad_blocks');

$rand = mt_rand(0, 999999);
$TadUpFiles->set_col('download', $rand, 1);

$files_sn = $TadUpFiles->upload_one_file($_FILES['file']['name'], $_FILES['file']['tmp_name'], $_FILES['file']['type'], $_FILES['file']['size'], null, null, null, null, true);

$file = $TadUpFiles->get_pic_file('file', 'url', $files_sn);

echo $file;
