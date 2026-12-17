<?php
use Xmf\Request;
use XoopsModules\Tadtools\TadDataCenter;
use XoopsModules\Tadtools\TadUpFiles;
use XoopsModules\Tadtools\Utility;
use XoopsModules\Tad_blocks\Tools;

/*-----------引入檔案區--------------*/
require_once __DIR__ . '/header.php';
if (!$xoopsUser) {
    if (Request::getString('op') === 'change_newblock') {
        redirect_header('index.php', 3, _MD_TAD_BLOCKS_NO_PERMISSION);
    }
    http_response_code(403);
    die(_MD_TAD_BLOCKS_NO_PERMISSION);
}
$xoopsLogger->activated = false;
/*-----------執行動作判斷區----------*/
$op        = Request::getString('op');
$bid       = !empty($_REQUEST['pk']) ? Request::getInt('pk') : Request::getInt('bid');
$module_id = Request::getString('module_id');
$col       = Request::getString('col');
$val       = Request::getString('val');
$weight    = Request::getInt('weight');
$side      = Request::getInt('side');
$title     = !empty($_REQUEST['value']) ? Request::getString('value') : Request::getString('title');
$tag       = Request::getString('tag');
$link_url  = Request::getString('link_url');
$col_name  = Request::getString('col_name');
$col_sn    = Request::getInt('col_sn');
$data_sort = Request::getInt('data_sort');

switch ($op) {

    case "del_data":
        require_ajax_post_and_token();
        if ($col_name !== 'bid' || (!$tad_blocks_adm && !is_block_owner($col_sn))) {
            http_response_code(403);
            die(_MD_TAD_BLOCKS_NO_PERMISSION);
        }
        del_data($col_name, $col_sn, $data_sort);
        exit;

    case "update_newblock":
        require_ajax_admin();
        require_ajax_post_and_token();
        Tools::update_newblock($bid, $side, $weight);
        exit;

    case "change_block_module_link":
        require_ajax_admin();
        require_ajax_post_and_token();
        Tools::change_block_module_link($bid, $module_id);
        exit;

    case "change_newblock":
        // 透過連結只允許切換顯示狀態，且須驗證 token 與權限（管理員或該區塊擁有者）
        if (!$GLOBALS['xoopsSecurity']->check(false)) {
            redirect_header($_SERVER['HTTP_REFERER'] ?? 'index.php', 3, _MD_TAD_BLOCKS_NO_PERMISSION);
        }
        if ($col !== 'visible' || (!$tad_blocks_adm && !is_block_owner($bid))) {
            redirect_header($_SERVER['HTTP_REFERER'] ?? 'index.php', 3, _MD_TAD_BLOCKS_NO_PERMISSION);
        }
        Tools::change_newblock($bid, 'visible', (int) $val ? 1 : 0);
        header('location: ' . ($_SERVER['HTTP_REFERER'] ?? 'index.php'));
        exit;

    case "visible":
        require_ajax_admin();
        require_ajax_post_and_token();
        Tools::change_newblock($bid, 'visible', 1);
        exit;

    case "invisible":
        require_ajax_admin();
        require_ajax_post_and_token();
        Tools::change_newblock($bid, 'visible', 0);
        exit;

    case "update_title":
        require_ajax_admin();
        require_ajax_post_and_token();
        update_title($bid, $title, $tag, $link_url);
        exit;

    case "setting_form":
        require_ajax_admin();
        $form = setting_form($bid);
        die($form);

    case "save_sort":
        require_ajax_post_and_token();
        $sort_bid = Request::getInt('bid', 0, 'POST');
        if (!$tad_blocks_adm && !is_block_owner($sort_bid)) {
            http_response_code(403);
            die(_MD_TAD_BLOCKS_NO_PERMISSION);
        }
        save_sort();
        exit;

}

/*-----------秀出結果區--------------*/

/*-----------功能函數區--------------*/

/**
 * 確認是否為管理員，否則回傳 403
 */
function require_ajax_admin()
{
    global $tad_blocks_adm;
    if (!$tad_blocks_adm) {
        http_response_code(403);
        die(_MD_TAD_BLOCKS_NO_PERMISSION);
    }
}

/**
 * 驗證 POST 請求與 XOOPS CSRF token（不清除 token 以支援同頁多次 AJAX 操作）
 */
function require_ajax_post_and_token()
{
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST' || !$GLOBALS['xoopsSecurity']->check(false)) {
        http_response_code(403);
        die(_MD_TAD_BLOCKS_NO_PERMISSION);
    }
}

/**
 * 檢查目前登入者是否具備建立自訂區塊權限且為指定區塊擁有者
 */
function is_block_owner($bid)
{
    global $xoopsDB, $xoopsUser;
    $bid = (int) $bid;
    if ($bid <= 0 || !$xoopsUser || !Utility::power_chk('tad_blocks', 1)) {
        return false;
    }
    $sql    = 'SELECT `uid` FROM `' . $xoopsDB->prefix('tad_blocks') . '` WHERE `bid` = ?';
    $result = Utility::query($sql, 'i', [$bid]);
    if (!$result) {
        return false;
    }
    $row = $xoopsDB->fetchArray($result);
    return $row && (int) $row['uid'] === (int) $xoopsUser->uid();
}

function setting_form($bid)
{
    global $xoopsDB, $tags;

    $show_file = ['pic', 'img', 'icon'];
    $show_link = ['link'];
    $show_help = ['pic', 'img'];

    $sql    = 'SELECT * FROM `' . $xoopsDB->prefix('newblocks') . '` WHERE `bid` = ?';
    $result = Utility::query($sql, 'i', [$bid]) or die($sql);

    $block = $xoopsDB->fetchArray($result);
    if (!$block) {
        return '';
    }
    $save     = _TAD_SAVE;
    $selected = '';
    $bid      = (int) $bid;

    $title        = $block['title'];
    $display_link = $display_file = $display_help = 'style="display:none;"';
    $jquery       = Utility::get_jquery(false, 'return');
    foreach ($tags as $tag) {
        $start        = strpos($block['title'], "[$tag]");
        $selected_tag = "selected_{$tag}";
        if ($start !== false) {
            $title         = substr($block['title'], 0, $start);
            $old_tag       = "[$tag]";
            $$selected_tag = 'selected';
            $display_file  = in_array($tag, $show_file) ? '' : $display_file;
            $display_link  = in_array($tag, $show_link) ? '' : $display_link;
            $display_help  = in_array($tag, $show_help) ? '' : $display_help;
        } else {
            $$selected_tag = '';
        }
    }

    // 輸出到 HTML 前跳脫標題
    $full_title = htmlspecialchars($block['title'], ENT_QUOTES, 'UTF-8');
    $title      = htmlspecialchars($title, ENT_QUOTES, 'UTF-8');

    $url    = XOOPS_URL;
    $choose = _MD_TAD_BLOCKS_CHOOSE;
    $hide   = _MD_TAD_BLOCKS_TITLE_HIDE;
    $pic    = _MD_TAD_BLOCKS_TITLE_PIC;
    $img    = _MD_TAD_BLOCKS_TITLE_IMG;
    $icon   = _MD_TAD_BLOCKS_TITLE_ICON;
    $link   = _MD_TAD_BLOCKS_TITLE_LINK;
    $upload     = _MD_TAD_BLOCKS_UPLOAD_PIC;
    $help       = _MD_TAD_BLOCKS_LOGO_HELP;
    $token_html = $GLOBALS['xoopsSecurity']->getTokenHTML();

    $form = <<<"EOD"
$jquery
<link rel="stylesheet" type="text/css" media="all" title="Style sheet" href="$url/modules/tad_blocks/css/module.css">

<h4>{$full_title}</h4>
<form action="ajax.php" method="post" enctype="multipart/form-data">
    <input type="text" name="value" value="$title">
    <select name="tag" id="tag">
        <option value="" $selected>$choose</option>
        <option value="hide" $selected_hide>[hide]$hide</option>
        <option value="pic" $selected_pic>[pic]$pic</option>
        <option value="img" $selected_img>[img]$img</option>
        <option value="icon" $selected_icon>[icon]$icon</option>
        <option value="link" $selected_link>[link]$link</option>
    </select>
    <input type="text" name="link_url" id="link"  placeholder="http://" $display_link>
    <input type="file" name="tag2" id="file" placeholder="$upload" $display_file>
    <input type="hidden" name="bid" value="$bid">
    $token_html
    <button type="submit" name="op" value="update_title">$save</button>
    <div id="help" $display_help>$help</div>
</form>
<script>
$(document).ready(function(){
    $('#tag').on('change', function(){
        var tag=$('#tag').val();
        if(tag=='hide' || tag==''){
            $('#link').hide();
            $('#file').hide();
            $('#help').hide();
        }else if(tag=='icon'){
            $('#link').hide();
            $('#file').show();
            $('#help').hide();
        }else if(tag=='pic' || tag=='img'){
            $('#link').hide();
            $('#file').show();
            $('#help').show();
        }else if(tag=='link'){
            $('#link').show();
            $('#file').hide();
            $('#help').hide();
        }
    });
});
</script>
EOD;

    return $form;
}

function update_title($bid, $title = '', $need_tag = '', $link_url = '')
{

    $file_up     = ['pic', 'img', 'icon'];
    $have_link   = ['link'];
    $new_tag_url = '';
    // 圖片類的
    if (in_array($need_tag, $file_up)) {
        // 自行上傳的
        if (!empty($_FILES['tag2']['name'])) {
            $TadUpFiles = new TadUpFiles("tad_blocks");
            $TadUpFiles->set_col($need_tag, $bid);
            $files_sn    = $TadUpFiles->upload_one_file($_FILES['tag2']['name'], $_FILES['tag2']['tmp_name'], $_FILES['tag2']['type'], $_FILES['tag2']['size'], null, null, null, null, true);
            $new_tag_url = $TadUpFiles->get_pic_file('images', 'url', $files_sn);
        } else {
            // 沒上傳，自動產生的
            $TadDataCenter = new TadDataCenter('tad_blocks');
            $TadDataCenter->set_col('block_logo', 0);
            $logo_setting = $TadDataCenter->getData();
            if ($logo_setting) {
                foreach ($logo_setting as $key => $value) {
                    $$key = $value[0];
                }
            }
            $new_tag_url = Utility::mkTitlePic('/uploads/bid', $bid, $title, $size, $border_size, $color, $border_color, $font_file_sn, $shadow_color, $shadow_x, $shadow_y, $shadow_size);
        }
    } elseif (in_array($need_tag, $have_link)) {
        // 連結類
        $new_tag_url = $link_url;
    }

    $new_title = $need_tag ? "{$title}[$need_tag]{$new_tag_url}" : $title;
    Tools::change_newblock($bid, 'title', $new_title);
    die(htmlspecialchars($title, ENT_QUOTES, 'UTF-8'));
}

function save_sort()
{
    global $xoopsDB;
    $bid   = Request::getInt('bid', 0, 'POST');
    $cols  = Request::getArray('col', [], 'POST');
    $forms = Request::getArray('form', [], 'POST');
    if ($bid <= 0 || empty($cols) || empty($forms)) {
        http_response_code(400);
        die(_TAD_SORT_FAIL);
    }
    foreach ($cols as $col) {
        // Move the rows to a temporary range first so existing sort values cannot collide.
        $sql = 'UPDATE `' . $xoopsDB->prefix('tad_blocks_data_center') . '` SET `data_sort`= `data_sort` + 10000000 WHERE `col_name`=? AND `col_sn`=? AND `data_name`=?';
        Utility::query($sql, 'sis', ['bid', $bid, $col]) or die(_TAD_SORT_FAIL . ' (' . date('Y-m-d H:i:s') . ')' . $sql);

        $sql = 'UPDATE `' . $xoopsDB->prefix('tad_blocks_data_center') . '` SET `data_sort`= `data_sort` - 9990000 WHERE `col_name`=? AND `col_sn`=? AND `data_name`=?';
        Utility::query($sql, 'sis', ['bid', $bid, $col]) or die(_TAD_SORT_FAIL . ' (' . date('Y-m-d H:i:s') . ')' . $sql);

    }

    $sort = 1;
    foreach ($forms as $item) {
        $old_sort = (int) str_replace('data', '', $item) + 10000;
        foreach ($cols as $col) {
            $sql = 'UPDATE `' . $xoopsDB->prefix('tad_blocks_data_center') . '` SET `data_sort`=? WHERE `col_name`=? AND `col_sn`=? AND `data_name`=? AND `data_sort`=?';
            Utility::query($sql, 'isisi', [$sort, 'bid', $bid, $col, $old_sort]) or die(_TAD_SORT_FAIL . ' (' . date('Y-m-d H:i:s') . ')' . $sql);

        }
        $sort++;
    }
    die(_TAD_SORTED . "(" . date("Y-m-d H:i:s") . ")");
}

function del_data($col_name, $col_sn, $data_sort)
{
    $TadDataCenter = new TadDataCenter('tad_blocks');
    $TadDataCenter->delData('', $data_sort, $col_name, $col_sn);
}
