<div class="tb-page-header">
    <div class="tb-page-title-wrap">
        <h3 class="tb-page-title">
            <i class="fa fa-cubes" aria-hidden="true"></i>
            <{$smarty.const._MD_TADBLOCKS_BLOCKS}>
        </h3>
    </div>
    <div>
        <a href="index.php?op=block_form" class="btn btn-primary">
            <i class="fa fa-plus" aria-hidden="true"></i>
            <{$smarty.const._MD_TAD_BLOCKS_ADD_BLOCK}>
        </a>
    </div>
</div>

<div class="tb-panel">
    <form class="d-flex flex-wrap align-items-center gap-3" onsubmit="return false;">
        <div class="d-flex flex-wrap align-items-center gap-2">
            <label for="only_mod" class="col-form-label fw-semibold"><{$smarty.const._MD_TAD_BLOCKS_ONLY}></label>
            <select id="only_mod" class="form-select" style="width: auto; min-width: 15rem;">
                <option value=""><{$smarty.const._MD_TAD_BLOCKS_ALL_MODULES}></option>
                <{foreach from=$all_dir key=dirname item=name}>
                    <option value="<{$dirname|default:''}>"><{$name|default:''}> (<{$dirname|default:''}>)</option>
                <{/foreach}>
            </select>
        </div>

        <div class="form-check form-check-inline mb-0">
            <label class="form-check-label d-inline-flex align-items-center gap-2">
                <input type="checkbox" class="form-check-input mt-0" id="only_visible" checked aria-label="<{$smarty.const._MD_TAD_BLOCKS_ONLY_VISIBLE}>">
                <span><{$smarty.const._MD_TAD_BLOCKS_ONLY_VISIBLE}></span>
            </label>
        </div>

        <button type="button" id="clear_filter_btn" class="btn btn-sm btn-outline-secondary" style="display: none;">
            <i class="fa fa-times" aria-hidden="true"></i>
            <{$smarty.const._MD_TAD_BLOCKS_CLEAR_FILTER}>
        </button>
    </form>
</div>

<div class="mb-5">
    <div class="tb-position-wrap">
        <{if $theme_type|default:false}>
            <{include file="$xoops_rootpath/modules/tad_blocks/templates/sub_position_`$theme_type`.tpl"}>
        <{else}>
            <{include file="$xoops_rootpath/modules/tad_blocks/templates/sub_position_theme_type_5.tpl"}>
        <{/if}>
    </div>
    <div class="tb-legend" aria-label="Block type legend">
        <span class="tb-legend-item"><span class="tb-legend-dot tb-legend-dot--module" aria-hidden="true"></span><{$smarty.const._MD_TAD_BLOCKS_MODULE_BLOCK}></span>
        <span class="tb-legend-item"><span class="tb-legend-dot tb-legend-dot--clone" aria-hidden="true"></span><{$smarty.const._MD_TAD_BLOCKS_CLONE_BLOCK}></span>
        <span class="tb-legend-item"><span class="tb-legend-dot tb-legend-dot--html" aria-hidden="true"></span><{$smarty.const._MD_TAD_BLOCKS_CUSTOM_BLOCK}> (<{$smarty.const._MD_TAD_BLOCKS_HTML}>)</span>
        <span class="tb-legend-item"><span class="tb-legend-dot tb-legend-dot--php" aria-hidden="true"></span><{$smarty.const._MD_TAD_BLOCKS_CUSTOM_BLOCK}> (<{$smarty.const._MD_TAD_BLOCKS_PHP}>)</span>
    </div>
</div>


<{if $show_build_logo|default:false}>
    <{include file="$xoops_rootpath/modules/tad_blocks/templates/sub_logo_form.tpl"}>
<{/if}>

<script>

    $(document).ready(function(){
        var xoopsToken = "<{$XOOPS_TOKEN_REQUEST|default:''|escape:'javascript'}>";
        if (typeof bootstrap !== 'undefined' && bootstrap.Tooltip) {
            document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function(el) {
                new bootstrap.Tooltip(el);
            });
        } else if ($.fn.tooltip) {
            $('[data-bs-toggle="tooltip"]').tooltip();
        }

        var side_arr = {0:'#side-0', 1:'#side-1', 3:'#side-3', 4:'#side-4', 5:'#side-5', 7:'#side-7', 8:'#side-8', 9:'#side-9', 10:'#side-10', 11:'#side-11', 12:'#side-12'};

        $('#side-0, #side-1, #side-3, #side-4, #side-5, #side-7, #side-8, #side-9, #side-10, #side-11, #side-12').sortable({
            connectWith: ".droppable",
            placeholder: "side-highlight",
            distance: 5,
            opacity: 0.6,
            cursor: 'move',
            update:function() {
                $.each(side_arr, function(index,val) {
                    var sort = 0;
                    $(val).children('.b-item').each(function(){
                        //console.log(index + '=>' + $(this).data('bid'));
                        $.post("<{$xoops_url}>/modules/tad_blocks/ajax.php", { op: "update_newblock", bid: $(this).data('bid'), side: index, weight: sort, XOOPS_TOKEN_REQUEST: xoopsToken}, function(err) {
                            if(err)console.log(err);
                        });
                        sort++;
                    });
                });
            }
        }).disableSelection();


        invisible_block();

        $('#only_visible').on('change', function(){
            invisible_block();
        });


        $('#only_mod').on('change', function(){
            invisible_block();
        });

        $('#clear_filter_btn').on('click', function(){
            $('#only_mod').val('');
            $('#only_visible').prop('checked', true);
            invisible_block();
        });



        $('.module_id').click(function(){
            var bid=$(this).data('bid');
            if($(this).prop("src")=="<{$xoops_url}>/modules/tad_blocks/images/home.png"){
                $(this).attr("src","<{$xoops_url}>/modules/tad_blocks/images/coding.png");
                $(this).attr("alt","<{$smarty.const._MD_TAD_BLOCKS_TO_ONLY_HOME}>");
                $(this).attr("title","<{$smarty.const._MD_TAD_BLOCKS_TO_ONLY_HOME}>");
                $(this).attr("data-val","0");
                $(this).attr("data-original-title","<{$smarty.const._MD_TAD_BLOCKS_TO_ONLY_HOME}>");
                $.post("<{$xoops_url}>/modules/tad_blocks/ajax.php", { op: "change_block_module_link", bid: bid, module_id:'0', XOOPS_TOKEN_REQUEST: xoopsToken}, function(err) {if(err)console.log(err);});
            }else{
                $(this).attr("src","<{$xoops_url}>/modules/tad_blocks/images/home.png");
                $(this).attr("alt","<{$smarty.const._MD_TAD_BLOCKS_TO_ALL_PAGES}>");
                $(this).attr("title","<{$smarty.const._MD_TAD_BLOCKS_TO_ALL_PAGES}>");
                $(this).attr("data-val","-1");
                $(this).attr("data-original-title","<{$smarty.const._MD_TAD_BLOCKS_TO_ALL_PAGES}>");
                $.post("<{$xoops_url}>/modules/tad_blocks/ajax.php", { op: "change_block_module_link", bid: bid, module_id:'-1', XOOPS_TOKEN_REQUEST: xoopsToken}, function(err) {if(err)console.log(err);});
            }
        });


        $('.change_visible').click(function(){
            var bid=$(this).data('bid');
            if($('#bid-'+bid).hasClass('visible_block')){
                $('#bid-'+bid).removeClass("visible_block");
                $('#bid-'+bid).addClass("invisible_block");
            }else{
                $('#bid-'+bid).removeClass("invisible_block");
                $('#bid-'+bid).addClass("visible_block");
            }

            if($(this).prop("src")=="<{$xoops_url}>/modules/tad_blocks/images/no.png"){
                // 啟動
                $(this).prop("src","<{$xoops_url}>/modules/tad_blocks/images/yes.png");
                $(this).attr("alt","<{$smarty.const._MD_TAD_BLOCKS_TO_UNABLE}>");
                $(this).attr("title","<{$smarty.const._MD_TAD_BLOCKS_TO_UNABLE}>");
                $(this).attr("data-original-title","<{$smarty.const._MD_TAD_BLOCKS_TO_UNABLE}>");
                $.post("<{$xoops_url}>/modules/tad_blocks/ajax.php", { op: "visible", bid: bid, XOOPS_TOKEN_REQUEST: xoopsToken}, function(err) {
                    if(err)console.log(err);
                });
            }else{
                // 關閉
                $(this).prop("src","<{$xoops_url}>/modules/tad_blocks/images/no.png");
                $(this).attr("alt","<{$smarty.const._MD_TAD_BLOCKS_TO_ENABLE}>");
                $(this).attr("title","<{$smarty.const._MD_TAD_BLOCKS_TO_ENABLE}>");
                $(this).attr("data-original-title","<{$smarty.const._MD_TAD_BLOCKS_TO_ENABLE}>");
                $.post("<{$xoops_url}>/modules/tad_blocks/ajax.php", { op: "invisible", bid: bid, XOOPS_TOKEN_REQUEST: xoopsToken}, function(err) {
                    if(err)console.log(err);
                });
            }
        });

    });

    function invisible_block(){

        var only_mod=$('#only_mod').val();
        var only_visible=$('#only_visible').prop('checked');

        if(only_mod!='' || !only_visible){
            $('#clear_filter_btn').show();
        }else{
            $('#clear_filter_btn').hide();
        }

        if(only_mod!='' && only_visible==true){
            $('.b-item').hide();
            $('.visible_block.'+only_mod).show();
        }else if(only_mod!='' && only_visible!=true){
            $('.b-item').hide();
            $('.'+only_mod).show();
        }else if(only_mod=='' && only_visible==true){
            $('.b-item').show();
            $('.invisible_block').hide();
        }else{
            $('.b-item').show();
        }

    }
</script>
