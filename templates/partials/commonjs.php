<script type="text/javascript">
    function saveDataForm( type , field , val ) {
            var fd = new FormData;
            fd.append( 'task' , 'saveDataForm');
            fd.append( 'type' , type );
            fd.append( 'field', field );
            fd.append( 'val', val );
            ajaxSend( fd , function (callback) {
                try {
                   
                } catch (e) {
                };
            }, false );
        }
        
    function changeCurrency(cur){
        var data = new FormData();
        data.append('task','changeCurrency');
        data.append('currency',cur);
        ajaxSend(data,function(callback){
            location.reload();
        })
    }

    function ajaxSend( data , callback , load ) {
        if ( load ) {
            loader();
        }
        $.ajax({
            url: '<?=$GLOBALS['defaultLinks']['ajax']?>',
            type: 'POST',
            data: data,
            cache: false,
            contentType: false,
            processData: false,
        })
        .done( function(msg){
            if ( load ) {
                loader_destroy();
            }
            callback( msg );
        });
    }

    function giveVal(el,type,time){
        var sib = $(el).siblings('input');
        var val = $(el).val();
        sib.val(val);
        saveDataForm( type , time , val ); 
    }
</script>