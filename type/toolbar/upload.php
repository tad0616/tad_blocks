<?php
use Xmf\Request;
use XoopsModules\Tadtools\TadUpFiles;
use XoopsModules\Tadtools\Utility;

require_once '../../../../mainfile.php';

// 僅限登入且具「建立自訂區塊」權限者上傳
if (!$xoopsUser || !Utility::power_chk('tad_blocks', 1, '', true, 'tad_blocks')) {
    header('HTTP/1.1 403 Forbidden');
    exit;
}

$op   = Request::getString('op');
$sort = Request::getInt('sort');

$TadUpFiles = new TadUpFiles('tad_blocks');

$rand = mt_rand(0, 999999);
$TadUpFiles->set_col('toolbar', $rand, 1);

$files_sn = $TadUpFiles->upload_one_file($_FILES['img']['name'][$sort], $_FILES['img']['tmp_name'][$sort], $_FILES['img']['type'][$sort], $_FILES['img']['size'][$sort], 64, 32);

$img = $TadUpFiles->get_pic_file('images', 'url', $files_sn);

echo $img;
