$(document).ready(function(){
    $('#myList').DataTable({
        // "paging":true,
        // "pagingType": "full_numbers",
        // "columnDefs": [{ "type": "natural", targets: 1 }],
        // "order": [[ 1, "ASC" ]]
    });
//    var result = $('form#order').serialize();
//    alert(result);
//    $('form#order input').change(orderitem);
    $('form#order input[name=amountpayed]').change(orderitem);
//    $('form#order select').change(orderitem);
    function orderitem(){
        var values = $('form').serialize();
        var url = $(location).attr('href');
        //var TID = $('select[name=teacher]').val();

//        alert(values);
        $.post(url, values, function(data){
            $('body').html(data);
        });
        return false;
    }
});

$(function(){
    $("#startdate").datepicker({dateFormat: "yy/mm/dd"});
    $("#date1").datepicker({
        dateFormat: "yy-mm-dd",
        changeMonth: true,
        changeYear: true,
        onClose: function( selectedDate ) {
          $( "#date2" ).datepicker( "option", "minDate", selectedDate );
        }
    });
    $("#date2").datepicker({
        dateFormat: "yy-mm-dd",
        defaultDate: "+1d",
        changeMonth: true,
        changeYear: true,
        onClose: function( selectedDate ) {
          $( "#date1" ).datepicker( "option", "maxDate", selectedDate );
        }
    });
    $(function(){
        $("#date").datepicker({
            dateFormat: "yy-mm-dd",
            changeMonth: true,
            changeYear: true
        });
    });
});
