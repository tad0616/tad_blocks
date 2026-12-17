<div class="tb-panel">
    <div class="row g-3">
        <div class="col-md-8">
            <label class="tb-option-label" for="video_url"><{$smarty.const._YOUTUBE_URL}></label>
            <input name="TDC[video_url]" id="video_url" class="form-control" value="<{$video_url|default:''}>" placeholder="<{$smarty.const._YOUTUBE_URL}>">
        </div>
        <div class="col-md-4">
            <label class="tb-option-label" for="youtube_ratios"><{$smarty.const._YOUTUBE_RATIO}></label>
            <select name="TDC[youtube_ratios]" id="youtube_ratios" class="form-select validate[required]">
                <option value="4x3" <{if $youtube_ratios|default:'16x9' == '4x3'}>selected<{/if}>>4:3</option>
                <option value="16x9" <{if $youtube_ratios|default:'16x9' == '16x9'}>selected<{/if}>>16:9</option>
                <option value="1x1" <{if $youtube_ratios|default:'16x9' == '1x1'}>selected<{/if}>>1:1</option>
                <option value="21x9" <{if $youtube_ratios|default:'16x9' == '21x9'}>selected<{/if}>>21:9</option>
            </select>
        </div>
    </div>
</div>
