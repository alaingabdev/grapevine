;(function($){
	"use strict";


function displayMessage(action,message){
 var MessagesTimeout = 0;
               action = action === undefined ? 'none':action;
               message = message === undefined ? '':message;

             //  clearTimeout(MessagesTimeout);
               $('#DOPBCP-messages-background').removeClass('dopbcp-active');
               $('#DOPBCP-messages-box').removeClass('dopbcp-active')
                                        .removeClass('dopbcp-active-info')
                                        .removeClass('dopbcp-error')
                                        .removeClass('dopbcp-success')
                                        .addClass('dopbcp-'+action);
               $('#DOPBCP-messages-box .dopbcp-message').html(message);
               switch (action){
                   case 'active':
                       $('#DOPBCP-messages-background').addClass('dopbcp-active');
                       break;
                   case 'success':
                       MessagesTimeout = setTimeout(function(){
                            $('#DOPBCP-messages-box').removeClass('dopbcp-success');
                            $('#DOPBCP-messages-box .dopbcp-message').html('');
                       }, 2000);
                       break;
					case 'error':
				   MessagesTimeout = setTimeout(function(){
						$('#DOPBCP-messages-box').removeClass('dopbcp-error');
						$('#DOPBCP-messages-box .dopbcp-message').html('');
				   }, 2000);
				   break;
               }
           
}


	$(document).ready(function() {

	$(function() {
	$('input[name=up_ship_form]').click(function() {
	up_ship_form();
	});
});


function getShip(country_code){
 $('.shipping').hide();
  $('#shipping-options').html('');
  
jQuery.ajax({
    type: 'POST',
    dataType:"json",
    url: "/assets/components/ajax/getShip.php",
    data: 'getShip='+country_code+'&order_type='+$('#order_type').val(),
    success: function(data) {
     
if(data.status =="error"){

}
else
{
 $('.shipping').show();

//alert(data.text);
	if(data.id){  //Tea Shipping ID
	 $('#shipping-options').html(data.text);
	miniShop2.Order.add('delivery',data.id);
	}
	else
	{
	 $('#checkout-products').html(data.text);
	}

}

    }
});

}



    

$( "#order_button" ).on( "click", function() {
$( "#order_button" ).hide();
$( "#saving-spin" ).show();
$( ".cart-error" ).hide();

});


$( "#sizes" ).on( "change", function() {
miniShop2.Cart.getprice($(miniShop2.Cart.itemID ).val(),$( "#sizes option:selected" ).val());
});


$('#country_s_code').change(function(ev) {
    $('#country_s').val($("#country_s_code option:selected").text());
    miniShop2.Order.shippingcost($("#country_s_code option:selected").val());
});


$('#state_s_code').change(function(ev) {
    $('#state_s').val($("#state_s_code option:selected").text());
  miniShop2.Order.taxcost($("#country_s_code option:selected").val(),$("#state_s_code option:selected").val());
  
});


$('#country_code').change(function(ev) {
    $('#country').val($("#country_code option:selected").text());
    miniShop2.Order.shippingcost($("#country_s_code option:selected").val());
});


$('#state_code').change(function(ev) {
    $('#state').val($("#state_code option:selected").text());
});


/*
$( "#checkout_button" ).on( "click", function() {

if($("#form-checkout").valid()){
$("#form-checkout").submit();
}

});
*/
		


	});// end of document ready

})(jQuery);