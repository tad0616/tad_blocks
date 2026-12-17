<!-- 批次匯入 -->
<div class="tb-subform-toolbar">
    <button type="button" id="toggle_batch_import" class="btn btn-warning">
        <i class="fa fa-upload" aria-hidden="true"></i> 批次匯入
    </button>
</div>

<div id="batch_import" class="tb-batch-panel disabled-section" style="display: none;">
    <link rel="stylesheet" href="css/check_url.css?v=<{$smarty.now}>">
    <div class="mb-3">
        <label class="tb-option-label" for="editor">直接從網頁複製連結並貼到這裡（支援 HTML 格式），貼上後按下方的分析連結按鈕即可</label>
        <{$editor}>
    </div>

    <div class="mb-2">
        <button type="button" id="analyzeBtn" class="btn btn-primary">
            <i class="fa fa-list-alt" aria-hidden="true"></i> 開始分析連結
        </button>
    </div>

    <div id="results" class="results hidden">
        <div class="results-header">
            <h4>分析結果（<span id="resultCount">0</span> 個連結）</h4>
        </div>

        <div id="linkList" class="link-list"></div>

        <div class="json-preview">
            <h4>JSON 資料預覽</h4>
            <textarea id="jsonCode" name="TDC[url_json_code]" class="form-control json-code" rows="10" aria-label="分析結果"></textarea>
        </div>
    </div>
    <script src="<{$xoops_url}>/modules/tad_blocks/class/check_url.js?t=<{$smarty.now}>" charset="utf-8" type="text/javascript"></script>
</div>

<script type="text/javascript">
    $(document).ready(function(){

        $("#toggle_batch_import").click(function(){
            var batchImport = $("#batch_import");
            batchImport.toggle();
            batchImport.toggleClass("disabled-section", !batchImport.is(":visible"));
            $(this).toggleClass("btn-warning btn-outline-secondary");
        });

    });
</script>
