# XOOPS 模組修補追蹤（歸檔紀錄）

### 2026-12-16 17:10｜全模組檢查（資安、PHP 8.3～8.5、Smarty 3～5、Bootstrap 5、資料庫）

- 新發現：MC-001～MC-021
- 已修正：MC-001～MC-014（ajax.php、blocks.php、index.php、function.php、class/Tools.php、class/check_url.js、templates/op_block_form.tpl、templates/sub_logo_form.tpl、type/*/upload.php、type/*/func.php、type/embed/sub_type_form.tpl）
- 已驗證：XOOPS 2.7.4 本機站，管理員（ego-browser）與暫時建立的一般會員 mcblocktester（curl）實測：匿名上傳 403、有權限上傳成功；新增／編輯連結區塊與批次匯入過濾；c_type 修改被拒、visible 切換；echo op 移除；setting_form 與編輯表單跳脫；行內標題無反斜線；logo 表單 token 正反向；非擁有者無法編輯或刪除他人區塊、無 token 無法刪除、擁有者可刪除；10 種類型表單可載入；除錯模式下無 PHP 警告；PHP 8.3／8.4／8.5 lint 全過
- 重新開啟：無
- 未執行的驗證與原因：MC-006 未實際貼上內容分析；MC-007 未匯入含遠端 logo 的資料；MC-008 未開模組快取交叉測試；MC-013、MC-014 未實際儲存對應類型；Smarty 3／5 與 jQuery 4 未實測（環境只有 2.7.4 內建版本）；無障礙 AAA 只做部分靜態檢查
- 建議接手順序：使用者決定 MC-015、MC-016、MC-017 → 補驗 MC-006、MC-007、MC-013、MC-014 → MC-008 → MC-018～MC-021
