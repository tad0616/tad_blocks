# 工作交接

## 目標
- 依 xoops-module-check 檢查並修補 tad_blocks（資安、PHP 8.3～8.5、Smarty、Bootstrap 5、資料庫），並開 3.9 版記錄。

## 已完成
- 修正 MC-001～MC-014（匿名上傳、ajax 任意欄位、XSS、批次匯入過濾、SSRF、type 路徑、雙重跳脫、PHP 8 警告等），多數已在本機 2.7.4 以管理員與一般會員實測。
- PHP 8.3／8.4／8.5 lint 全過；除錯面板確認本模組頁面無警告。
- README 開 `tad_blocks 3.9 (尚未釋出)` 共 10 項；`xoops_version.php` 版號改 3.9。
- 所有改動尚未 commit。

## 下一步（照優先順序）
1. 請使用者決定 `MODULE-CHECK.md` 的 MC-015（ajax CSRF 做法）、MC-016（非管理員可存任意 HTML）、MC-017（非管理員的 ajax 操作無效）。
2. 補驗「已修正但未驗證」：MC-006（貼上內容按分析連結）、MC-007（匯入含遠端 logo）、MC-013（存 embed 區塊）、MC-014（存 PDF、youtu.be 區塊）、MC-008（開模組快取交叉測試）。
3. 修 MC-022（clone_form 選擇器改 `input, select`）與 MC-021 低風險項。
4. 詢問是否刪除 `admin/tad_blocks_save_sort.php`（MC-018）、是否改寫 Bootstrap 3/4 舊 class（MC-019）、是否調整資料表（MC-020，需連動 onUpdate 與版號）。
5. 詢問 README 3.8 的第 5、6 項（3.8 釋出後才加入）是否移到 3.9。
6. 提醒使用者在後台「模組管理」更新 tad_blocks，並確認是否 commit。

## 動過的檔案
- `ajax.php`、`blocks.php`、`index.php`、`function.php`（新增 `is_valid_block_type()`）、`class/Tools.php`、`class/check_url.js`
- `templates/{op_block_form,op_my_blocks,block_tool,sub_logo_form}.tpl`
- `type/*/upload.php`（權限檢查）、`type/*/func.php`、`type/{embed,youtube,iframe,pdf,link,menu,toolbar}/sub_type_form.tpl`
- `README`、`xoops_version.php`；`MODULE-CHECK.md`（新建，被 .gitignore 排除）

## 已做的決策
- ajax CSRF 未直接加 token：需改多個樣板且 XOOPS token 預設單次使用，先改用欄位白名單擋掉高風險路徑，交由使用者決定。
- link 類型的 mk_content 不全面跳脫，只過濾批次匯入的外部資料，避免改變既有使用者輸入行為。
- Bootstrap 舊 class 依專案規則只提醒不改寫。

## 試過但行不通的方法
- 用 PowerShell 字串寫入含中文的 PHP → 編碼損毀；含中文的檔案改用 Write／Edit 工具。
- 用 Git Bash curl 送中文參數 → 非 UTF-8，存入 utf8mb3 的 newblocks 失敗；測試改用 ASCII 或瀏覽器。
- 以 `document.body.innerText` 找 PHP 警告 → 除錯面板內容隱藏抓不到，要讀 `#xo-logger-output` 的 textContent。

## 長期有效的知識
- 本機站資料庫為 `ic`（前綴 `xx_`），tad_blocks 的 mid=26；`debug_mode` conf_id=13、`show_build_logo` conf_id=1635，測試後皆已還原為 0。
- 測試殘留：帳號 mcblocktester（uid 142，群組 2，暫時權限已移除）、files_center files_sn=1 與 `uploads/tad_blocks/image/mc-test.png`。
- 核心警告不屬本模組：`xmf/src/Request.php:85`、tadtools `CodeMirror.php:122`；核心 `newblocks` 為 utf8mb3，4 位元組字元會存檔失敗。
