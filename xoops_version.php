<?php

$modversion = [];

$modversion['name']        = _MI_TADBLOCKS_NAME;
$modversion['version']     = $_SESSION['xoops_version'] >= 20511 ? '4.0.1-Stable' : '4.01';
$modversion['description'] = _MI_TADBLOCKS_DESC;
$modversion['author']      = _MI_TADBLOCKS_AUTHOR;
$modversion['credits']     = _MI_TADBLOCKS_CREDITS;
$modversion['help']        = 'page=help';
$modversion['license']     = 'GPL see LICENSE';
$modversion['image']       = "images/logo.png";
$modversion['dirname']     = basename(__DIR__);

//---模組狀態資訊---//
// release: 2026-12-25 v4.0
$modversion['release_date']        = '2026-12-28'; // release: 2026-12-28 v4.01
$modversion['module_website_url']  = 'https://www.tad0616.net';
$modversion['module_github_repository'] = 'tad0616/' . basename(__DIR__);
$modversion['module_website_name'] = _MI_TADBLOCKS_AUTHOR_WEB;
$modversion['module_status']       = 'release';
$modversion['author_website_url']  = 'https://www.tad0616.net';
$modversion['author_website_name'] = _MI_TADBLOCKS_AUTHOR_WEB;
$modversion['min_php']             = '8.3';
$modversion['min_xoops']           = '2.5.11';
$modversion['min_tadtools']        = '4.1.3';

//---paypal資訊---//
$modversion['paypal'] = [
    'business'      => 'tad0616@gmail.com',
    'item_name'     => 'Donation : ' . _MI_TAD_WEB,
    'amount'        => 0,
    'currency_code' => 'USD',
];

//---安裝設定---//
$modversion['onInstall']   = "include/onInstall.php";
$modversion['onUpdate']    = "include/onUpdate.php";
$modversion['onUninstall'] = "include/onUninstall.php";

//---資料表架構---//
$modversion['sqlfile']['mysql'] = "sql/mysql.sql";
$modversion['tables']           = [
    "tad_blocks_files_center",
    "tad_blocks_data_center",
    "tad_blocks",
];

//---後台使用系統選單---//
$modversion['system_menu'] = 1;

//---後台管理介面設定---//
$modversion['hasAdmin']   = 1;
$modversion['adminindex'] = 'admin/main.php';
$modversion['adminmenu']  = 'admin/menu.php';

//---前台主選單設定---//
$modversion['hasMain'] = 1;

//---樣板設定---//
$modversion['templates'] = [
    ['file' => 'tad_blocks_adm_main.tpl', 'description' => 'tad_blocks_adm_main.tpl'],
    ['file' => 'tad_blocks_index.tpl', 'description' => 'tad_blocks_index.tpl'],
];

//---偏好設定---//
$modversion['config'] = [
    [
        'name'        => 'show_build_logo',
        'title'       => '_MI_TADBLOCKS_SHOW_BUILD_LOGO',
        'description' => '_MI_TADBLOCKS_SHOW_BUILD_LOGO_DESC',
        'formtype'    => 'yesno',
        'valuetype'   => 'int',
        'default'     => 0,
    ],
];
