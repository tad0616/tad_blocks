<div class="tb-upload-panel">
    <input type="file" name="pdf" id="pdf" class="form-control">
    <input type="hidden" name="TDC[pdf_url]" id="pdf_url" value="<{$pdf_url|default:''}>">
    <div id="demo_pdf" class="tb-pdf-path"><{$pdf_url|default:''}></div>
</div>

<div class="tb-panel my-4">
    <div class="row g-3">
        <div class="col-sm-6">
            <label class="tb-option-label" for="rate"><{$smarty.const._PDF_RATIO}></label>
            <select name="TDC[rate]" id="rate" class="form-select">
                <option value="210by297" <{if $text_align|default:''=='210by297'}>selected<{/if}>><{$smarty.const._PDF_210BY297}></option>
                <option value="297by210" <{if $text_align|default:''=='297by210'}>selected<{/if}>><{$smarty.const._PDF_297BY210}></option>
            </select>
        </div>
        <div class="col-sm-6">
            <label class="tb-option-label" for="scrolling"><{$smarty.const._PDF_SCROLLING}></label>
            <select name="TDC[scrolling]" id="scrolling" class="form-select">
                <option value="auto" <{if $scrolling=='auto'}>selected<{/if}>><{$smarty.const._PDF_AUTO}></option>
                <option value="no" <{if $scrolling=='no'}>selected<{/if}>><{$smarty.const._PDF_NO}></option>
            </select>
        </div>
    </div>
</div>

<script type="text/javascript" src="<{$xoops_url}>/modules/tadtools/jquery/jquery.upload.min.js"></script>

<script type="text/javascript">
    $(document).ready(function(){
        $('#pdf').on('change', function() {
            $(this).upload('<{$xoops_url}>/modules/tad_blocks/type/pdf/upload.php',{op:'upload'}, function(pdf_url) {
                if (!/^https?:/.test(pdf_url)) {
                    alert($('<div>').html(pdf_url).text());
                    return;
                }
                $('#demo_pdf').html(pdf_url);
                $('#pdf_url').val(pdf_url);
            }, 'html');
        });
    });
</script>