<div class="tb-panel">
    <div class="row g-3">
        <div class="col-md-8">
            <label class="tb-option-label" for="iframe_url"><{$smarty.const._IFRAME_URL}></label>
            <input name="TDC[iframe_url]" id="iframe_url" class="form-control" value="<{$iframe_url|default:''}>" placeholder="<{$smarty.const._IFRAME_URL}>">
        </div>
        <div class="col-md-4">
            <label class="tb-option-label" for="iframe_ratios"><{$smarty.const._IFRAME_WIDTH_HEIGHT}></label>
            <select name="TDC[iframe_ratios]" id="iframe_ratios" class="form-select validate[required]">
                <option value="1x1" <{if $iframe_ratios|default:'' == '1x1'}>selected<{/if}>>1:1</option>
                <option value="4x3" <{if $iframe_ratios|default:'' == '4x3'}>selected<{/if}>>4:3</option>
                <option value="16x9" <{if $iframe_ratios|default:'' == '16x9'}>selected<{/if}>>16:9</option>
                <option value="21x9" <{if $iframe_ratios|default:'' == '21x9'}>selected<{/if}>>21:9</option>
            </select>
        </div>
    </div>
</div>
