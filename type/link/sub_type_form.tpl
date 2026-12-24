<div id="save_msg"></div>
<div class="tb-item-table-wrap">
    <table class="table tb-item-table" id="new_form">
        <tbody id="sort">
            <{if $text|default:false}>
                <{foreach from=$text key=i item=data}>
                    <{if $i<10000}>
                        <tr id="form_data<{$i|default:''}>">
                            <td style="width: 3rem;">
                                <button type="button" id="<{$i|default:''}>" class="btn btn-sm btn-danger remove_me" aria-label="<{$smarty.const._TAD_DEL}>" title="<{$smarty.const._TAD_DEL}>"><i class="fa fa-times" aria-hidden="true"></i></button>
                            </td>
                            <td style="width: 3rem;">
                                <div id="demo_pic<{$i|default:''}>" class="tb-thumb-preview" style="background-image:url('<{$img_url.$i}>');"></div>
                            </td>
                            <td style="width: 8.5rem;">
                                <input type="file" name="img[<{$i|default:''}>]" id="img<{$i|default:''}>" data-id="<{$i|default:''}>" class="upload_img form-control form-control-sm" style="width: 8rem;">
                                <input type="hidden" name="TDC[img_url][<{$i|default:''}>]" id="img_url<{$i|default:''}>" value="<{$img_url.$i}>">
                            </td>
                            <td>
                                <input type="text" name="TDC[url][<{$i|default:''}>]" id="url<{$i|default:''}>" class="form-control" placeholder="<{$smarty.const._LINK_ADD_URL}>" value="<{$url.$i}>">
                            </td>
                            <td>
                                <input type="text" name="TDC[text][<{$i|default:''}>]" id="text<{$i|default:''}>" class="form-control" placeholder="<{$smarty.const._LINK_ADD_TEXT}>" value="<{$data|default:''}>">
                            </td>
                            <td style="width: 9rem;">
                                <select name="TDC[target][<{$i|default:''}>]" id="target<{$i|default:''}>" class="form-select" placeholder="<{$smarty.const._LINK_ADD_TARGET}>">
                                    <option value="_self" <{if $target.$i|default:'' == '_self'}>selected<{/if}>><{$smarty.const._LINK_ADD_TARGET_SELF}></option>
                                    <option value="_blank" <{if $target.$i|default:'' != '_self'}>selected<{/if}>><{$smarty.const._LINK_ADD_TARGET_BLANK}></option>
                                </select>
                            </td>
                        </tr>
                    <{/if}>
                <{/foreach}>
            <{/if}>
        </tbody>
    </table>
</div>

<!--表單樣板-->
<table style="display:none;">
    <tr id="form_data">
        <td style="width: 3rem;">
            <button type="button" data-name="remove_me" class="btn btn-sm btn-danger" aria-label="<{$smarty.const._TAD_DEL}>" title="<{$smarty.const._TAD_DEL}>"><i class="fa fa-times" aria-hidden="true"></i></button>
        </td>
        <td style="width: 3rem;">
            <div id="demo_pic" class="tb-thumb-preview" style="background-image:url('<{$default.img_url}>');"></div>
        </td>
        <td style="width: 8.5rem;">
            <input type="file" data-name="img" id="img" class="upload form-control form-control-sm" style="width: 8rem;">
            <input type="hidden" data-name="TDC[img_url]" id="img_url">
        </td>
        <td>
            <input type="text" data-name="TDC[url]" id="url" class="form-control" placeholder="<{$smarty.const._LINK_ADD_URL}>">
        </td>
        <td>
            <input type="text" data-name="TDC[text]" id="text" class="form-control" placeholder="<{$smarty.const._LINK_ADD_TEXT}>">
        </td>
        <td style="width: 9rem;">
            <select data-name="TDC[target]" id="target" class="form-select" placeholder="<{$smarty.const._LINK_ADD_TARGET}>">
                <option value="_self"><{$smarty.const._LINK_ADD_TARGET_SELF}></option>
                <option value="_blank"><{$smarty.const._LINK_ADD_TARGET_BLANK}></option>
            </select>
        </td>
    </tr>
</table>

<div class="tb-subform-toolbar">
    <a href="#xoops_contents" id="add_form" class="btn btn-success">
        <i class="fa fa-plus" aria-hidden="true"></i> <{$smarty.const._MD_TAD_ADD_ONE}>
    </a>
</div>

<{include file="$xoops_rootpath/modules/tad_blocks/templates/sub_batch_import.tpl"}>

<div class="tb-panel my-4">
    <div class="row g-3">
        <div class="col-md-4">
            <label class="tb-option-label" for="show_type"><{$smarty.const._LINK_SHOW_TYPE}></label>
            <select name="TDC[show_type]" id="show_type" class="form-select">
                <option value="default" <{if $show_type=='default'}>selected<{/if}>><{$smarty.const._LINK_DEFAULT}></option>
                <option value="none" <{if $show_type=='none'}>selected<{/if}>><{$smarty.const._LINK_NONE}></option>
                <option value="ul" <{if $show_type=='ul'}>selected<{/if}>><{$smarty.const._LINK_UL}></option>
                <option value="ol" <{if $show_type=='ol'}>selected<{/if}>><{$smarty.const._LINK_OL}></option>
                <option value="table" <{if $show_type=='table'}>selected<{/if}>><{$smarty.const._LINK_TABLE}></option>
                <option value="image" <{if $show_type=='image'}>selected<{/if}>><{$smarty.const._LINK_IMAGE}></option>
            </select>
        </div>
        <div class="col-md-4">
            <label class="tb-option-label" for="hide_pic"><{$smarty.const._LINK_HIDE_PIC}></label>
            <select name="TDC[hide_pic]]" id="hide_pic" class="form-select">
                <option value="show" <{if $hide_pic=='show'}>selected<{/if}>><{$smarty.const._NO}></option>
                <option value="hide" <{if $hide_pic=='hide'}>selected<{/if}>><{$smarty.const._YES}></option>
            </select>
        </div>
        <div class="col-md-4">
            <label class="tb-option-label" for="pic_width"><{$smarty.const._LINK_PIC_WIDTH}></label>
            <div class="input-group">
                <input type="number" name="TDC[pic_width]" id="pic_width" value="<{$pic_width|default:''}>" class="form-control">
                <span class="input-group-text">px</span>
            </div>
            <div class="tb-option-hint"><{$smarty.const._LINK_PIC_DESC}></div>
        </div>
        <div class="col-md-4">
            <label class="tb-option-label" for="item_css"><{$smarty.const._LINK_ITEM_CSS}></label>
            <input type="text" name="TDC[item_css]" id="item_css" value="<{$item_css|default:''}>" class="form-control">
        </div>
        <div class="col-md-4">
            <label class="tb-option-label" for="img_css"><{$smarty.const._LINK_IMG_CSS}></label>
            <input type="text" name="TDC[img_css]" id="img_css" value="<{$img_css|default:''}>" class="form-control">
        </div>
        <div class="col-md-4">
            <label class="tb-option-label" for="txt_css"><{$smarty.const._LINK_TXT_CSS}></label>
            <input type="text" name="TDC[txt_css]" id="txt_css" value="<{$txt_css|default:''}>" class="form-control">
        </div>
    </div>
</div>


<script type="text/javascript" src="<{$xoops_url}>/modules/tadtools/jquery/jquery.upload.min.js"></script>

<script type="text/javascript">
    $(document).ready(function(){
        <{if $bid|default:false}>
            $('#sort').sortable({ opacity: 0.6, cursor: 'move', update: function() {
                var $sortable = $(this);
                $sortable.sortable('disable');
                var order = $sortable.sortable('serialize');
                console.log(order);
                order = order + '&col[]=text&col[]=url&col[]=target&col[]=img_url&op=save_sort&bid=<{$bid|default:''}>&XOOPS_TOKEN_REQUEST=' + encodeURIComponent('<{$XOOPS_TOKEN_REQUEST|default:''|escape:'javascript'}>');
                console.log(order);
                $.post('ajax.php', order, function(theResponse){
                    $('#save_msg').html(theResponse);
                    if (theResponse.indexOf('<{$smarty.const._TAD_SORTED}>') === 0) {
                        $sortable.children('tr').each(function(index) {
                            var new_sort = index + 1;
                            var $row = $(this);
                            $row.attr('id', 'form_data' + new_sort);
                            $row.find('[id]').each(function() {
                                this.id = this.id.replace(/\d+$/, new_sort);
                            });
                            $row.find('[name]').each(function() {
                                this.name = this.name.replace(/\[\d+\]$/, '[' + new_sort + ']');
                            });
                            $row.find('input[type="file"]').each(function() {
                                $(this).attr('data-id', new_sort).data('id', new_sort);
                            });
                            form_index = Math.max(form_index, new_sort);
                        });
                    }
                    $sortable.sortable('enable');
                }).fail(function(xhr, status, error) {
                    $('#save_msg').text('排序儲存失敗：' + error);
                    $sortable.sortable('enable');
                });
                }
            });
        <{/if}>

        <{if $text|default:false}>
            var form_index=<{$i|default:''}>;
        <{else}>
            var form_index=0;
            form_index = clone_form(form_index);
        <{/if}>

        $("#add_form").click(function(){
            form_index = clone_form(form_index);
        });


        $(".remove_me").click(function(){
            var $this = $(this);
            var id = $this.prop("id");

            $.post(
                "<{$xoops_url}>/modules/tad_blocks/ajax.php",
                {
                    op: "del_data",
                    col_name: "bid",
                    data_sort: id,
                    col_sn: <{$bid|default:0}>,
                    XOOPS_TOKEN_REQUEST: "<{$XOOPS_TOKEN_REQUEST|default:''|escape:'javascript'}>"
                }
            ).done(function(err) {
                if (err) {
                    console.log(err);
                    return;
                }
                $this.closest("#form_data" + id).remove();
            }).fail(function(xhr, status, error) {
                console.log("刪除失敗：", error);
            });
        });


        $('.upload_img').on('change', function() {
            console.log($(this).data("id"));
            $(this).upload('<{$xoops_url}>/modules/tad_blocks/type/link/upload.php',{op:'upload', sort: $(this).data("id")}, function(img_url) {
                if (!/^https?:/.test(img_url)) {
                    alert($('<div>').html(img_url).text());
                    return;
                }
                $('#demo_pic' + $(this).data("id")).css('background-image','url('+img_url+')');
                $('#img_url' + $(this).data("id")).val(img_url);
            }, 'html');
        });

    });



    function clone_form(form_index){

        form_index++;
        //複製一份IP設定表單
        $("#new_form").append($("#form_data").clone().prop("id","form_data" + form_index));

        $("#form_data" + form_index + " input, #form_data" + form_index + " select").each(function(){
            $(this).prop("name",$(this).data("name") + "[" + form_index+"]");
            $(this).prop("id",$(this).prop("id") + form_index);
            $(this).data("id", form_index);
        });

        $("#form_data" + form_index + "  div").each(function(){
            $(this).prop("id",$(this).prop("id") + form_index);
        });

        $("#form_data" + form_index + "  button").each(function(){
            $(this).prop("id",$(this).data("name") + form_index);
        });

        $("#remove_me" + form_index).click(function(){
            $(this).closest("tr").remove();
        });

        $("#img" + form_index).on('change', function() {
            var sort = $(this).data("id");
            console.log(sort);
            $(this).upload('<{$xoops_url}>/modules/tad_blocks/type/link/upload.php',{op:'upload' , sort: sort}, function(img_url) {
                if (!/^https?:/.test(img_url)) {
                    alert($('<div>').html(img_url).text());
                    return;
                }
                $('#demo_pic' + sort).css('background-image','url('+img_url+')');
                $('#img_url' + sort).val(img_url);
            }, 'html');
        });

        return form_index;
    }

</script>