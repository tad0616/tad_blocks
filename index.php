<?php
use Xmf\Request;
use XoopsModules\Tadtools\AccessibilityFixer;
use XoopsModules\Tadtools\BootstrapTable;
use XoopsModules\Tadtools\CkEditor;
use XoopsModules\Tadtools\SweetAlert2;
use XoopsModules\Tadtools\TadDataCenter;
use XoopsModules\Tadtools\TadFiles\TadFilesException;
use XoopsModules\Tadtools\Utility;
use XoopsModules\Tad_blocks\Tools;

/**
 *  module
 *
 * You may not change or alter any portion of this comment or credits
 * of supporting developers from this source code or any supporting source code
 * which is considered copyrighted (c) material of the original comment or credit authors.
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.
 *
 * @copyright  The XOOPS Project http://sourceforge.net/projects/xoops/
 * @license    http://www.fsf.org/copyleft/gpl.html GNU public license
 * @package
 * @since
 * @author
 * @version    $Id $
 **/

/*-----------引入檔案區--------------*/
require_once __DIR__ . '/header.php';
$GLOBALS['xoopsOption']['template_main'] = 'tad_blocks_index.tpl';
// 頁面內容依登入者而異，停用模組快取，避免同群組使用者看到他人的區塊
if (isset($xoopsModule) && is_object($xoopsModule)) {
    $GLOBALS['xoopsConfig']['module_cache'][$xoopsModule->getVar('mid')] = 0;
}
require_once XOOPS_ROOT_PATH . '/header.php';

/*-----------執行動作判斷區----------*/
$op          = Request::getString('op');
$TDC         = Request::getVar('TDC', [], null, 'array', 2);
$type        = Request::getString('type');
$bid         = Request::getInt('bid');
$bbid        = Request::getInt('bbid');
$files_sn    = Request::getInt('files_sn');
$old_display = Request::getString('display');

switch ($op) {

    case "tufdl":
        Tools::files()->downloadOrRedirect($files_sn);
        exit;

    case "block_form":
        if (!$xoopsUser) {
            redirect_header(XOOPS_URL, 3, _MD_TAD_BLOCKS_NO_PERMISSION);
        }
        block_form($type, $bid, $bbid);
        break;

    case "block_save":
        if (!$xoopsUser || !Utility::power_chk('tad_blocks', 1)) {
            redirect_header(XOOPS_URL, 3, _MD_TAD_BLOCKS_NO_PERMISSION);
            exit;
        }
        Utility::xoops_security_check();
        block_save($type, $TDC, $bid, $bbid, $old_display);
        // 有附件不符規定時，區塊仍會儲存，並附上原因
        $wait = Tools::$file_error ? 5 : 3;
        if ($bid) {
            redirect_header($_SERVER['HTTP_REFERER'] ?? $_SERVER['PHP_SELF'], $wait, trim(_MD_TAD_BLOCKS_SAVED . ' ' . Tools::$file_error));
        } else {
            redirect_header($_SERVER['PHP_SELF'], $wait, trim(_MD_TAD_BLOCKS_ADDED . ' ' . Tools::$file_error));
        }
        exit;
        // redirect_header($_SERVER['HTTP_REFERER'], 3, "已成功執行！");
        // header("location: {$_SERVER['PHP_SELF']}");
        exit;

    case "block_del":
        if (!$xoopsUser) {
            redirect_header(XOOPS_URL, 3, _MD_TAD_BLOCKS_NO_PERMISSION);
        }
        Utility::xoops_security_check();
        block_del($bid);
        header("location: {$_SERVER['PHP_SELF']}");
        exit;

    default:
        if (!$xoopsUser) {
            redirect_header(XOOPS_URL, 3, _MD_TAD_BLOCKS_NO_PERMISSION);
        }
        my_blocks();
        $op = 'my_blocks';
        break;

}

/*-----------秀出結果區--------------*/
$xoopsTpl->assign('toolbar', Utility::toolbar_bootstrap($interface_menu, false, $interface_icon));
$xoopsTpl->assign('now_op', $op);
$xoTheme->addStylesheet('modules/tad_blocks/css/module.css?v=' . filemtime(__DIR__ . '/css/module.css'));
$xoTheme->addStylesheet('modules/tadtools/css/my-input.css');
include_once XOOPS_ROOT_PATH . '/footer.php';

/*-----------功能函數區--------------*/

//
function my_blocks()
{
    global $xoopsDB, $xoopsTpl, $tad_blocks_adm, $xoopsUser, $position_arr, $type_arr, $tags;

    $show_file = ['pic', 'img', 'icon'];
    $show_link = ['link'];

    $module_dirname = 'tad_blocks';
    $uid            = $xoopsUser ? $xoopsUser->uid() : 0;
    $TadDataCenter  = new TadDataCenter('tad_blocks');
    $my_blocks      = [];
    $where_uid      = $tad_blocks_adm ? '' : "where a.`uid`='{$uid}'";
    $sql            = 'SELECT a.`type`, a.`bid` as `bbid`, b.* FROM `' . $xoopsDB->prefix('tad_blocks') . '` as a LEFT JOIN `' . $xoopsDB->prefix('newblocks') . '` as b ON a.`bid`=b.`bid` ' . $where_uid . ' ORDER BY a.`bid` DESC';
    $result         = Utility::query($sql) or Utility::web_error($sql);

    while ($all = $xoopsDB->fetchArray($result)) {
        $TadDataCenter->set_col('bid', $all['bid']);
        $block              = $TadDataCenter->getData();
        $all['position']    = $position_arr[$all['side']] ?? '';
        $all['type']        = $type_arr[$all['type']] ?? $type_arr[0];
        $all['block']       = $block;
        $all['clean_title'] = (string) $all['title'];
        $all['pic']         = '';
        $all['tag']         = '';
        foreach ($tags as $tag) {
            $start = strpos((string) $all['title'], "[$tag]");
            if ($start !== false) {
                $all['tag']         = "<span class='badge bg-success'>$tag</span>";
                $all['clean_title'] = substr($all['title'], 0, $start);
                if (in_array($tag, $show_file)) {
                    $start      = $start + strlen("[$tag]");
                    $pic        = htmlspecialchars(substr($all['title'], $start), ENT_QUOTES, 'UTF-8');
                    $all['pic'] = "<img src='{$pic}' alt='[$tag]'>";
                }
            }
        }
        $my_blocks[] = $all;
    }

    if (empty($my_blocks)) {
        header("location:index.php?op=block_form");
        exit;
    } else {
        BootstrapTable::render(false, false, true);
        $SweetAlert2 = new SweetAlert2();
        $SweetAlert2->setVar('method', 'post');
        $XOOPS_TOKEN_REQUEST = $GLOBALS['xoopsSecurity']->createToken();
        $SweetAlert2->render("block_del", "index.php?op=block_del&XOOPS_TOKEN_REQUEST={$XOOPS_TOKEN_REQUEST}&bid=", 'bid');
        $xoopsTpl->assign('XOOPS_TOKEN_REQUEST', $XOOPS_TOKEN_REQUEST);
        $xoopsTpl->assign('position_arr', $position_arr);
        $xoopsTpl->assign('my_blocks', $my_blocks);
        $xoopsTpl->assign('my_blocks_count', count($my_blocks));
        $xoopsTpl->assign('my_blocks_count_label', sprintf(_MD_TAD_BLOCKS_TOTAL_COUNT, count($my_blocks)));
    }
}

//區塊編輯表單
function block_form($type = '', $bid = 0, $bbid = 0)
{
    global $xoopsDB, $xoopsTpl, $xoopsUser, $type_arr, $tags, $tad_blocks_adm;
    $type           = Utility::check_string($type);
    $module_dirname = 'tad_blocks';
    $uid            = $xoopsUser ? $xoopsUser->uid() : 0;

    $and_uid = $tad_blocks_adm ? '' : "AND `uid`={$uid}";
    $title   = $content   = '';
    $visible = 1;

    //判斷目前使用者是否有：建立自訂區塊
    $add_block = Utility::power_chk($module_dirname, 1);

    $xoopsTpl->assign('add_block', $add_block);
    $xoopsTpl->assign('XOOPS_TOKEN_REQUEST', $GLOBALS['xoopsSecurity']->createToken());
    $block = [];

    if ($add_block) {
        $TadDataCenter = new TadDataCenter('tad_blocks');
        if ($bid or $bbid) {
            if ($bid) {
                $sql    = 'SELECT `title`, `weight`, `side`, `content`, `visible` FROM `' . $xoopsDB->prefix('newblocks') . '` WHERE `bid` = ?';
                $result = Utility::query($sql, 'i', [$bid]) or Utility::web_error($sql);

                list($title, $weight, $side, $content, $visible) = $xoopsDB->fetchRow($result);

                foreach ($tags as $tag) {
                    $start = strpos($title, "[$tag]");
                    if ($start !== false) {
                        $title = substr($title, 0, $start);
                        break;
                    }
                }
                $xoopsTpl->assign('bid', $bid);
            } else {
                $xoopsTpl->assign('bbid', $bbid);
                $bid = $bbid;
            }

            $sql    = 'SELECT `type` FROM `' . $xoopsDB->prefix('tad_blocks') . '` WHERE `bid`=? ' . $and_uid;
            $result = Utility::query($sql, 'i', [$bid]) or Utility::web_error($sql);

            if ($xoopsDB->getRowsNum($result) === 0 && !$tad_blocks_adm) {
                redirect_header(XOOPS_URL, 3, _MD_TAD_BLOCKS_NO_PERMISSION);
                exit;
            }

            list($type) = $xoopsDB->fetchRow($result);
            if (empty($type)) {
                $sql = 'REPLACE INTO `' . $xoopsDB->prefix('tad_blocks') . '` (`bid`, `type`, `uid`, `create_date`) VALUES (?, ?, ?, NOW())';
                Utility::query($sql, 'isi', [$bid, (string) $type, $uid]) or Utility::web_error($sql);

                $TadDataCenter->set_col('bid', $bid);
                $TadDataCenter->set_var('auto_col_id', true);
                $data_arr['title'][0] = $title;
                // 加了addslashes()在匯入既有區塊會有問題
                // $data_arr['content'][0] = addslashes($content);
                $data_arr['content'][0] = $content;
                $TadDataCenter->saveCustomData($data_arr);
            }
        } else {
            $side   = 0;
            $weight = 0;
        }

        // 只接受 type/ 目錄下實際存在的類型；'0' 代表所見即所得，非管理員停用 embed 類型
        if ($type === '0' || !is_valid_block_type($type)) {
            $type = '';
        }
        if (!$tad_blocks_adm && $type === 'embed') {
            redirect_header(XOOPS_URL, 3, _MD_TAD_BLOCKS_NO_PERMISSION);
            exit;
        }

        if ($type) {
            require __DIR__ . "/type/{$type}/func.php";
            $block = get_content($bid) ?: [];
        } else {
            // 傳回陣列的項目
            if ($bid) {
                $TadDataCenter->set_col('bid', $bid);
                $block = $TadDataCenter->getData();
            }
            $CkEditor = new CkEditor($module_dirname, "TDC[content]", $block['content'][0] ?? '');
            $CkEditor->setHeight(350);
            $editor = $CkEditor->render();
            $xoopsTpl->assign('editor', $editor);
        }

        $xoopsTpl->assign('title', $title);
        $xoopsTpl->assign('side', $side);
        $xoopsTpl->assign('weight', $weight);
        $xoopsTpl->assign('type', $type);
        $xoopsTpl->assign('visible', $visible);
        $xoopsTpl->assign('display', $block['display'][0] ?? 0);

        include_once XOOPS_ROOT_PATH . "/class/xoopsformloader.php";

        $groups = !empty($block['groups']) ? $block['groups'] : [1, 2, 3];
        // $sel_grp = new \XoopsFormSelectCheckGroup('groups', "TDC[groups]", $groups);
        $sel_grp = new \XoopsFormSelectGroup('groups', "TDC[groups]", true, $groups, 6, true);
        $xoopsTpl->assign('sel_grp', $sel_grp->render());

        $form_type_arr = $type_arr;
        if (!$tad_blocks_adm) {
            unset($form_type_arr['embed']);
        }
        $xoopsTpl->assign('type_arr', $form_type_arr);

        tad_themes_setup();
    }
}

//下載遠端圖片並存入模組上傳目錄，成功回傳本站圖片網址，失敗回傳空字串
function import_remote_image($img_url = '')
{
    $parts = parse_url((string) $img_url);
    if (empty($parts['host']) || !in_array(strtolower($parts['scheme'] ?? ''), ['http', 'https'], true)) {
        return '';
    }

    // 避免抓取內網位址
    $ip = gethostbyname($parts['host']);
    if (!filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
        return '';
    }

    // 固定連線到上面檢查過的 IP，避免 DNS 重新綁定繞過內網檢查
    $port = !empty($parts['port']) ? (int) $parts['port'] : (strtolower($parts['scheme']) === 'https' ? 443 : 80);

    $ch = curl_init($img_url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => false,
        CURLOPT_TIMEOUT        => 15,
        CURLOPT_PROTOCOLS      => CURLPROTO_HTTP | CURLPROTO_HTTPS,
        CURLOPT_RESOLVE        => ["{$parts['host']}:{$port}:{$ip}"],
        CURLOPT_MAXFILESIZE    => 5 * 1024 * 1024,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_USERAGENT      => 'Mozilla/5.0',
    ]);
    $data = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    // PHP 8.0 起 curl_close() 已無作用，8.5 起棄用，改為釋放變數
    unset($ch);

    if ($data === false || $code != 200 || strlen($data) > 5 * 1024 * 1024) {
        return '';
    }

    $tmp = tempnam(sys_get_temp_dir(), 'tbimg');
    file_put_contents($tmp, $data);
    $info    = @getimagesize($tmp);
    $ext_map = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_GIF => 'gif'];
    if (!$info || !isset($ext_map[$info[2]])) {
        unlink($tmp);
        return '';
    }

    try {
        $name = 'link_' . Utility::randStr(6) . '.' . $ext_map[$info[2]];
        return Tools::files()->item('link', mt_rand(1, 999999), 1)->import($tmp, $name, maxWidth: 1280, thumbWidth: 120, description: '')->url();
    } catch (TadFilesException $e) {
        return '';
    } finally {
        unlink($tmp);
    }
}

//儲存並建立區塊
function block_save($type = '', $TDC = [], $bid = '', $bbid = '', $old_display = '')
{
    global $xoopsDB, $xoopsUser, $tags, $tad_blocks_adm;
    $type = Utility::check_string($type);
    if ($type === '0') {
        $type = '';
    }
    if (!is_valid_block_type($type) || (!$tad_blocks_adm && $type === 'embed')) {
        redirect_header($_SERVER['PHP_SELF'], 3, _MD_TAD_BLOCKS_NO_PERMISSION);
        exit;
    }

    $mk_pic         = ['pic', 'img'];
    $module_dirname = 'tad_blocks';
    $uid            = $xoopsUser ? $xoopsUser->uid() : 0;

    if (!Utility::power_chk($module_dirname, 1)) {
        redirect_header(XOOPS_URL, 3, _MD_TAD_BLOCKS_NO_PERMISSION);
        exit;
    }

    $owned_bid = $bid ?: $bbid;
    if ($owned_bid) {
        $sql    = 'SELECT `uid` FROM `' . $xoopsDB->prefix('tad_blocks') . '` WHERE `bid`=?';
        $result = Utility::query($sql, 'i', [$owned_bid]) or Utility::web_error($sql);
        $owner  = $xoopsDB->fetchArray($result);

        if ((!$owner && (!$tad_blocks_adm || $bbid)) || ($owner && !$tad_blocks_adm && (int) $owner['uid'] !== $uid)) {
            redirect_header(XOOPS_URL, 3, _MD_TAD_BLOCKS_NO_PERMISSION);
            exit;
        }
    }

    $title   = (string) ($TDC['title'] ?? '');
    $side    = (int) ($TDC['side'] ?? 0);
    $weight  = (int) ($TDC['weight'] ?? 0);
    $display = ((int) ($TDC['display'] ?? 0) === -1) ? -1 : 0;
    $groups  = array_values(array_filter(array_map('intval', (array) ($TDC['groups'] ?? []))));
    $tag2    = '';

    if (!empty($TDC['url_json_code'])) {
        $link_arr = json_decode($TDC['url_json_code'], true);
        $urlKeys  = is_array($TDC['url'] ?? null) ? array_keys($TDC['url']) : [];
        $maxKey   = $urlKeys ? max($urlKeys) + 1 : 0;
        if (!empty($link_arr)) {
            foreach ($link_arr as $item) {
                // 批次匯入的資料來自外部網頁，只接受 http(s) 網址，標題去除 HTML
                $item_url = trim((string) ($item['url'] ?? ''));
                $scheme   = strtolower((string) parse_url($item_url, PHP_URL_SCHEME));
                if (!in_array($scheme, ['http', 'https'], true) || !filter_var($item_url, FILTER_VALIDATE_URL)) {
                    continue;
                }
                $item['url']   = $item_url;
                $item['title'] = trim(strip_tags((string) ($item['title'] ?? '')));

                if ($type == 'menu') {
                    $TDC['icon'][$maxKey]    = 'fa-solid fa-star';
                    $TDC['m_color'][$maxKey] = '#008092';
                } elseif ($type == 'toolbar') {
                    $TDC['img_url'][$maxKey] = XOOPS_URL . "/modules/tad_blocks/type/toolbar/tap.png";
                }
                $TDC['img_url'][$maxKey] = '';
                if (in_array($type, ['link', 'toolbar']) && !empty($item['logo'])) {
                    $local_img = import_remote_image($item['logo']);
                    if ($local_img) {
                        $TDC['img_url'][$maxKey] = $local_img;
                    }
                }
                $TDC['url'][$maxKey]     = $item['url'];
                $TDC['text'][$maxKey]    = $item['title'];
                $TDC['target'][$maxKey]  = '_blank';
                $maxKey++;
            }
        }
    }

    // 一般連結：移除網址為空的資料列
    if ($type == 'link' && is_array($TDC['url'] ?? null)) {
        foreach ($TDC['url'] as $key => $url) {
            if (trim((string) $url) !== '') {
                continue;
            }
            foreach ($TDC as $col => $val) {
                if (is_array($val) && $col !== 'groups' && array_key_exists($key, $val)) {
                    unset($TDC[$col][$key]);
                }
            }
        }
    }

    if (!empty($type)) {
        require __DIR__ . "/type/{$type}/func.php";
        $content = empty($bid) ? '' : mk_content($bid, $TDC);

    } else {
        $content = (string) ($TDC['content'] ?? '');
        if (!$tad_blocks_adm) {
            $content        = purify_block_html($content);
            $TDC['content'] = $content;
        }
        $content = AccessibilityFixer::of($content);
    }
    $last_modified = time();

    if (empty($bid)) {

        // 新增區塊
        $sql = 'REPLACE INTO `' . $xoopsDB->prefix('newblocks') . '` (`mid`, `func_num`, `options`, `name`, `title`, `content`, `side`, `weight`, `visible`, `block_type`, `c_type`, `isactive`, `bcachetime`, `last_modified`) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)';
        Utility::query($sql, 'iissssiiissiii', [0, 0, '', _MD_TAD_BLOCKS_CUSTOMIZED, $title, $content, $side, $weight, 1, 'C', 'H', 1, 0, $last_modified]) or Utility::web_error($sql);
        $bid = $xoopsDB->getInsertId();

        if ($bid) {
            // 新增區塊取得正式 bid 後再產生內容，避免區塊內元素 id 出現 _0
            if (!empty($type)) {
                $content = mk_content($bid, $TDC);
                $sql     = 'UPDATE `' . $xoopsDB->prefix('newblocks') . '` SET `content`=? WHERE `bid`=?';
                Utility::query($sql, 'si', [$content, $bid]) or Utility::web_error($sql);
            }
            // 新增區塊顯示方式
            $sql = 'REPLACE INTO `' . $xoopsDB->prefix('block_module_link') . '` (`block_id`, `module_id`) VALUES (?, ?)';
            Utility::query($sql, 'ii', [$bid, $display]) or Utility::web_error($sql);

            // 新增區塊讀取權限
            foreach ($groups as $group_id) {
                $sql = 'REPLACE INTO `' . $xoopsDB->prefix('group_permission') . '` (`gperm_groupid`, `gperm_itemid`, `gperm_modid`, `gperm_name`) VALUES (?, ?, 1, ?)';
                Utility::query($sql, 'iis', [$group_id, $bid, 'block_read']) or Utility::web_error($sql);

            }
            $TDC['groups']  = $groups;
            $TDC['display'] = $display;

            $TadDataCenter = new TadDataCenter('tad_blocks');

            // 從舊設定來新增模組
            if (!empty($bbid)) {
                // 新增區塊設定
                $sql = 'UPDATE `' . $xoopsDB->prefix('tad_blocks') . '` SET `bid`=?, `type`=?, `uid`=?, `create_date`=now() WHERE `bid`=?';
                Utility::query($sql, 'isii', [$bid, $type, $uid, $bbid]) or Utility::web_error($sql);

                $TadDataCenter->set_col('bid', $bid);
                $TadDataCenter->set_var('auto_col_id', true);
                $TadDataCenter->saveData($TDC);

                $TadDataCenter->set_col('bid', $bbid);
                $TadDataCenter->delData();

            } else {
                // 新增區塊設定
                $sql = 'REPLACE INTO `' . $xoopsDB->prefix('tad_blocks') . '` (`bid`, `type`, `uid`, `create_date`) VALUES (?, ?, ?, NOW())';
                Utility::query($sql, 'isi', [$bid, $type, $uid]) or Utility::web_error($sql);

                $TadDataCenter->set_col('bid', $bid);
                $TadDataCenter->set_var('auto_col_id', true);
                $TadDataCenter->saveData($TDC);
            }
        }

    } else {

        $sql    = 'SELECT * FROM `' . $xoopsDB->prefix('newblocks') . '` WHERE `bid`=?';
        $result = Utility::query($sql, 'i', [$bid]) or die($sql);

        $block = $xoopsDB->fetchArray($result);

        foreach ($tags as $tag) {
            $start = strpos($block['title'], "[$tag]");
            if ($start !== false) {
                if (!empty($title) and in_array($tag, $mk_pic)) {
                    $TadDataCenter = new TadDataCenter('tad_blocks');
                    $TadDataCenter->set_col('block_logo', 0);
                    $logo_setting = $TadDataCenter->getData();
                    if ($logo_setting) {
                        foreach ($logo_setting as $key => $value) {
                            $$key = $value[0];
                        }
                    }
                    $tag2 = "[$tag]" . Utility::mkTitlePic('/uploads/bid', $bid, $title, $size, $border_size, $color, $border_color, $font_file_sn, $shadow_color, $shadow_x, $shadow_y, $shadow_size);
                } elseif ($tag == 'hide') {
                    $tag2 = '[hide]';
                } else {
                    $tag2 = substr($block['title'], $start);
                }
            }
        }

        $and_uid = $tad_blocks_adm ? '' : "AND `uid`={$uid}";

        // 更新區塊設定
        $sql = 'UPDATE `' . $xoopsDB->prefix('tad_blocks') . '` SET `create_date`=NOW() WHERE `bid`=? ' . $and_uid;

        if (Utility::query($sql, 'i', [$bid])) {
            // 更新區塊
            $sql = 'UPDATE `' . $xoopsDB->prefix('newblocks') . '` SET `title`=?, `content`=?, `side`=?, `weight`=?, `last_modified`=? WHERE `bid`=?';
            Utility::query($sql, 'ssiiii', [$title . $tag2, $content, $side, $weight, $last_modified, $bid]) or Utility::web_error($sql);

            // 更新區塊顯示方式
            if ((int) $old_display !== $display) {
                $sql = 'UPDATE `' . $xoopsDB->prefix('block_module_link') . '` SET `module_id`=? WHERE `block_id`=?';
                Utility::query($sql, 'ii', [$display, $bid]) or Utility::web_error($sql);
            }
            $TDC['display'] = $display;

            // 刪除區塊權限
            $sql = 'DELETE FROM `' . $xoopsDB->prefix('group_permission') . '` WHERE `gperm_itemid`=? AND `gperm_modid`=1 AND `gperm_name`=?';
            Utility::query($sql, 'is', [$bid, 'block_read']) or Utility::web_error($sql);

            // 更新區塊讀取權限
            foreach ($groups as $group_id) {
                $sql = 'REPLACE INTO `' . $xoopsDB->prefix('group_permission') . '` (`gperm_groupid`, `gperm_itemid`, `gperm_modid`, `gperm_name`) VALUES (?, ?, 1, ?)';
                Utility::query($sql, 'iis', [$group_id, $bid, 'block_read']) or Utility::web_error($sql);
            }
            $TDC['groups'] = $groups;

            $TadDataCenter = new TadDataCenter('tad_blocks');
            $TadDataCenter->set_col('bid', $bid);
            $TadDataCenter->set_var('auto_col_id', true);
            $TadDataCenter->saveData($TDC);

        } else {
            Utility::web_error($sql);
        }
    }

}

//刪除區塊
function block_del($bid = '')
{
    global $xoopsDB, $xoopsUser, $tad_blocks_adm;

    $uid = $xoopsUser ? (int) $xoopsUser->uid() : 0;

    // 先確認區塊存在且為管理員或擁有者，避免非擁有者誤觸系統錯誤頁
    if (!$tad_blocks_adm) {
        $sql    = 'SELECT `uid` FROM `' . $xoopsDB->prefix('tad_blocks') . '` WHERE `bid`=?';
        $result = Utility::query($sql, 'i', [$bid]);
        $owner  = $result ? $xoopsDB->fetchArray($result) : false;
        if (!$owner || (int) $owner['uid'] !== $uid) {
            redirect_header(XOOPS_URL, 3, _MD_TAD_BLOCKS_NO_PERMISSION);
            exit;
        }
    }

    $and_uid = $tad_blocks_adm ? '' : "AND `uid`={$uid}";

    // 刪除區塊設定
    $sql = 'DELETE FROM `' . $xoopsDB->prefix('tad_blocks') . '` WHERE `bid`=? ' . $and_uid;

    if (Utility::query($sql, 'i', [$bid], true, false, null, true)) {

        $TadDataCenter = new TadDataCenter('tad_blocks');
        $TadDataCenter->set_col('bid', $bid);
        $TadDataCenter->delData();

        // 刪除區塊
        $sql = 'DELETE FROM `' . $xoopsDB->prefix('newblocks') . '` WHERE `bid` = ?';
        Utility::query($sql, 'i', [$bid]) or Utility::web_error($sql);

        // 刪除區塊顯示方式
        $sql = 'DELETE FROM `' . $xoopsDB->prefix('block_module_link') . '` WHERE `block_id` = ?';
        Utility::query($sql, 'i', [$bid]) or Utility::web_error($sql);

        // 刪除區塊權限
        $sql = 'DELETE FROM `' . $xoopsDB->prefix('group_permission') . '` WHERE `gperm_itemid` = ? AND `gperm_modid` = 1 AND `gperm_name` = ?';
        Utility::query($sql, 'is', [$bid, 'block_read']) or Utility::web_error($sql);

    } else {
        Utility::web_error($sql);
    }

}
