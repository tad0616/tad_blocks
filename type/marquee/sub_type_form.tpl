<div id="save_msg"></div>
<table class="table" id="new_form">
    <tbody id="sort">
        <{if $content|default:false}>
            <{foreach from=$content key=i item=marquee}>
                <tr id="form_data<{$i|default:''}>">
                    <td style="width:40px;">
                        <button type="button" id="<{$i|default:''}>" class="btn btn-sm btn-danger remove_me"><i class="fa fa-trash" aria-hidden="true"></i> <{$smarty.const._TAD_DEL}></button>
                    </td>
                    <td>
                        <input type="text" name="TDC[content][<{$i|default:''}>]" id="TDC[content]<{$i|default:''}>" class="form-control" placeholder="<{$smarty.const._MARQUEE_ADD_CONTENT}>" value="<{$marquee|default:''}>">
                    </td>
                    <td>
                        <input type="text" name="TDC[url][<{$i|default:''}>]" id="TDC[url]<{$i|default:''}>" class="form-control" placeholder="<{$smarty.const._MARQUEE_ADD_URL}>" value="<{$url.$i}>">
                    </td>
                    <td>
                        <select name="TDC[target][<{$i|default:''}>]" id="TDC[target]<{$i|default:''}>" class="form-control" placeholder="<{$smarty.const._MARQUEE_ADD_TARGET}>">
                            <option value="_self" <{if $target.$i == '_self'}>selected<{/if}>><{$smarty.const._MARQUEE_ADD_TARGET_SELF}></option>
                            <option value="_blank" <{if $target.$i != '_self'}>selected<{/if}>><{$smarty.const._MARQUEE_ADD_TARGET_BLANK}></option>
                        </select>
                    </td>
                </tr>
            <{/foreach}>
        <{/if}>
    </tbody>
</table>

<!--表單樣板-->
<table style="display:none;">
    <tr id="form_data">
        <td style="width:40px;">
            <button type="button" id="remove_me" class="btn btn-sm btn-danger" ><i class="fa fa-trash" aria-hidden="true"></i> <{$smarty.const._TAD_DEL}></button>
        </td>
        <td>
            <input type="text" data-name="TDC[content]" id="content" class="form-control" placeholder="<{$smarty.const._MARQUEE_ADD_CONTENT}>">
        </td>
        <td>
            <input type="text" data-name="TDC[url]" id="url" class="form-control" placeholder="<{$smarty.const._MARQUEE_ADD_URL}>">
        </td>
        <td>
            <select data-name="TDC[target]" id="target" class="form-control form-select" placeholder="<{$smarty.const._MARQUEE_ADD_TARGET}>">
                <option value="_self"><{$smarty.const._MARQUEE_ADD_TARGET_SELF}></option>
                <option value="_blank"><{$smarty.const._MARQUEE_ADD_TARGET_BLANK}></option>
            </select>
        </td>
    </tr>
</table>

<div class="text-end">
    <a href="#xoops_contents" id="add_form" class="btn btn-success"><{$smarty.const._MD_TAD_ADD_ONE}></a>
</div>

<div class="alert alert-info my-4">
    <div class="my-1">
        <{$smarty.const._MARQUEE_FONT_SIZE}>
        <input type="number" name="TDC[font_size]" id="font_size" value="<{$font_size|default:''}>" class="my-input"> px
    </div>
    <div class="my-1">
        <{$smarty.const._MARQUEE_FONT_COLOR}>
        <div class="d-inline-block"><div class="input-group"><input type="text" name="TDC[text_color]" id="text_color" value="<{$text_color|default:''}>" class="my-input color-picker" data-hex="true"></div></div>
    </div>
    <div class="my-1">
        <{$smarty.const._MARQUEE_BG_COLOR}>
        <div class="d-inline-block"><div class="input-group"><input type="text" name="TDC[bg_color]" id="bg_color" value="<{$bg_color|default:''}>" class="my-input color-picker" data-hex="true"></div></div>
    </div>
    <div class="my-1">
        <{$smarty.const._MARQUEE_PADDING}>
        <input type="number" name="TDC[padding_y]" id="padding_y" value="<{$padding_y|default:''}>" class="my-input"> px
    </div>
    <div class="my-1">
        <{$smarty.const._MARQUEE_BORDER_SIZE}>
        <input type="number" name="TDC[border_size]" id="border_size" value="<{$border_size|default:''}>" class="my-input"> px
    </div>
    <div class="my-1">
        <{$smarty.const._MARQUEE_BORDER_TYPE}>
        <select name="TDC[border_type]" id="border_type" class="my-input">
        <option value="solid" <{if $border_type=='solid'}>selected<{/if}>><{$smarty.const._MARQUEE_SOLID}></option>
        <option value="dotted" <{if $border_type=='dotted'}>selected<{/if}>><{$smarty.const._MARQUEE_DOTTED}></option>
        <option value="dashed" <{if $border_type=='dashed'}>selected<{/if}>><{$smarty.const._MARQUEE_DASHED}></option>
        <option value="double" <{if $border_type=='double'}>selected<{/if}>><{$smarty.const._MARQUEE_DOUBLE}></option>
        <option value="groove" <{if $border_type=='groove'}>selected<{/if}>><{$smarty.const._MARQUEE_GROOVE}></option>
        <option value="ridge" <{if $border_type=='ridge'}>selected<{/if}>><{$smarty.const._MARQUEE_RIDGE}></option>
        <option value="inset" <{if $border_type=='inset'}>selected<{/if}>><{$smarty.const._MARQUEE_INSET}></option>
        <option value="outset" <{if $border_type=='outset'}>selected<{/if}>><{$smarty.const._MARQUEE_OUTSET}></option>
        </select>
    </div>
    <div class="my-1">
        <{$smarty.const._MARQUEE_BORDER_COLOR}>
        <div class="d-inline-block"><div class="input-group"><input type="text" name="TDC[border_color]" id="border_color" value="<{$border_color|default:''}>" class="my-input color-picker" data-hex="true"></div></div>
    </div>
</div>

<script type="text/javascript">

    $(document).ready(function(){
        <{if $bid|default:false}>
            $('#sort').sortable({ opacity: 0.6, cursor: 'move', update: function() {
                var $sortable = $(this);
                $sortable.sortable('disable');
                var order = $sortable.sortable('serialize');
                order = order + '&col[]=content&col[]=url&col[]=target&op=save_sort&bid=<{$bid|default:''}>&XOOPS_TOKEN_REQUEST=' + encodeURIComponent('<{$XOOPS_TOKEN_REQUEST|default:''|escape:'javascript'}>');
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

        <{if $content|default:false}>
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
    });



    function clone_form(form_index){

        form_index++;
        //複製一份IP設定表單
        $("#new_form").append($("#form_data").clone().prop("id","form_data" + form_index));

        $("#form_data" + form_index + " input, #form_data" + form_index + " select").each(function(){
            var fieldName = $(this).data("name") || $(this).prop("id");
            $(this).prop("name", fieldName + "[" + form_index + "]");
            $(this).prop("id", $(this).prop("id") + form_index);
        });

        $("#form_data" + form_index + "  button").each(function(){
            $(this).prop("id",$(this).prop("id") + form_index);
            $(this).prop("name",$(this).prop("name") + form_index);
        });

        $("#remove_me" + form_index).click(function(){
            $(this).closest("tr").remove();
        });


        return form_index;
    }

</script>