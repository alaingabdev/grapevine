


tinymce.init({
  selector: '.texteditor',
  height: 300,
  menubar: false,
  plugins: [
    'advlist autolink lists link image charmap print preview anchor textcolor',
    'searchreplace visualblocks code fullscreen',
    ' media table contextmenu paste code help wordcount'
  ],
  toolbar: 'insert | undo redo |  formatselect | bold italic underline | alignleft aligncenter alignright alignjustify  | removeformat | help',
  
});


tinymce.init({
  selector: '.smalleditor',
  menubar: false,
  plugins: [
    'advlist autolink lists link image charmap print preview anchor textcolor',
    'searchreplace visualblocks code fullscreen',
    ' media table contextmenu paste code help wordcount'
  ],
  toolbar: 'insert | undo redo |  formatselect | bold italic underline  | alignleft aligncenter alignright alignjustify  | removeformat | help'
});



tinymce.init({
  selector: '.emaileditor',
  height: 300,
  menubar: false,
  plugins: [
    'advlist autolink lists link image charmap print preview anchor textcolor',
    'searchreplace visualblocks code fullscreen',
    ' media table contextmenu paste code help wordcount'
  ],
  toolbar: 'insert | undo redo |  formatselect | bold italic underline | alignleft aligncenter alignright alignjustify  | removeformat | help',
  setup: function (editor) {
            editor.on('keyup', function (e) {
            $('#emailContent').html(this.getContent());
            });
        }
});


 function showAndDismissAlert(type, message) {
    var htmlAlert = '<div class="alert alert-' + type + '">' + message + '</div>';


 //showAndDismissAlert('success', 'Saved Successfully!');
//showAndDismissAlert('danger', 'Error Encountered');
 //showAndDismissAlert('info', 'Message Received');
    
    
    // Prepend so that alert is on top, could also append if we want new alerts to show below instead of on top.
    $(".alert-messages").prepend(htmlAlert);

    // Since we are prepending, take the first alert and tell it to fade in and then fade out.
    // Note: if we were appending, then should use last() instead of first()
    $(".alert-messages .alert").first().hide().fadeIn(200).delay(2000).fadeOut(1000, function () { $(this).remove(); });
}





function open_popup(url)
{
        var w = 880;
        var h = 570;
        var l = Math.floor((screen.width-w)/2);
        var t = Math.floor((screen.height-h)/2);
        var win = window.open(url, 'ResponsiveFilemanager', "scrollbars=1,width=" + w + ",height=" + h + ",top=" + t + ",left=" + l).focus();
}

function imageBrowser(page){


//$('.modal-title').html('Help');
var filemanager_url ='<iframe width="765" height="550" src="'+page+'" frameborder="0" style="overflow: scroll; overflow-x: hidden; overflow-y: scroll; "></iframe>';
$('.modal-body').html(filemanager_url);
$('#myModal').modal({show:true});

    return false;
}

function responsive_filemanager_callback(field_id){

	var url=jQuery('#'+field_id).val();
	
	var url_image = url.substring('https://irrigeargrapevine.com.au/'.length);
	var url_short = url.substring('https://irrigeargrapevine.com.au/assets/images/'.length);
	
	jQuery('#'+field_id).val(url_short);
	
	jQuery('#'+field_id+'_img').html('<img src="'+url_image+'" style="max-width:250px">');

	//alert('update '+field_id+" with "+url);
	//your code
}

$(function () {

function getOptions(option_key){

jQuery.ajax({
    type: 'POST',
    dataType:"json",
    url: "assets/components/custom/connector.php?action=sizes",
    data: 'getOptions=1&option_key='+option_key+'&prodID='+$('#editID').val(),
    success: function(data) {
     
		if(data.status =="error"){
 
		}
		else
		{
		$('#'+option_key).html(data.product_options);
		$("."+option_key).sortable('refresh');  
		}

    }
});

}


function getProdSizes(){

jQuery.ajax({
    type: 'POST',
    dataType:"json",
    url: "assets/components/custom/connector.php?action=sizes",
    data: 'getSizes=1&prodID='+$('#editID').val(),
    success: function(data) {
     
		if(data.status =="error"){
 
		}
		else
		{
		$('#prod-sizes').html(data.product_sizes);
		$(".size-list").sortable('refresh');  
		}

    }
});

}

if($('#prod-sizes').length){
getProdSizes();
}



$( "#top-cat" ).change(function() {

 $('#prod-cat').hide();
jQuery.ajax({
    type: 'POST',
    dataType:"json",
    url: "assets/components/custom/connector.php?action=sizes",
    data: 'getCats='+$("#top-cat").val(),
    success: function(data) {
     
if(data.status =="error"){
 
}
else
{

  $('#prod-cat').html(data.cats);
   $('#prod-cat').show();
}

    }
});



});


 $(document).on('click', '#select_all', function() {
  $('input:checkbox').not(this).prop('checked', this.checked);
});


$( "#subject" ).keyup(function() {
$('#emailTitle').html($('#subject').val());
});





 $(document).on('click', '.size-edit', function() {

var sizeID = $(this).attr('rel');

 $('.modal-title').html('Edit Option');

    $('.modal-body').load('assets/components/custom/connector.php?action=sizes&editID='+$('#editID').val()+'&sizeID='+encodeURIComponent(sizeID),function(){
        $('#myModal').modal({show:true});
    });
    return false;

/*
  // create the backdrop and wait for next modal to be triggered
 $('body').modalmanager('loading');
  setTimeout(function(){
     $modal.load('assets/components/custom/connector.php?action=sizes&editID='+$('#editID').val()+'&sizeID='+encodeURIComponent(sizeID), '', function(){
      $modal.modal();
    });
  }, 1000); 
  
  */ 
});


$(document).on('click', '.size-delete', function() {
       
var sizeID = $(this).attr('rel');

	bootbox.confirm("This will permanently remove "+sizeID+" from this product, do you want to proceed?", function(result) {
	
		if(result == true){
	
jQuery.ajax({
    type: 'POST',
    dataType:"json",
    url: "assets/components/custom/connector.php?action=sizes",
    data: 'delSize='+sizeID+'&prodID='+$('#editID').val(),
    success: function(data) {
     
if(data.status =="error"){
 
}
else
{
getProdSizes();
}

    }
});

		}
	}); 

});





$('#add-additional-option').on('click', function(){



var keyID = $('#additionalOptionID').val();

var optionName = $("#additionalOptionID" ).text();

bootbox.confirm("Do you want to add "+optionName+" to this product, do you want to proceed?", function(result) {

	if(result == true){	

jQuery.ajax({
    type: 'POST',
    dataType:"json",
    url: "assets/components/custom/connector.php?action=sizes",
    data: 'addAdditionalOption='+keyID+'&prodID='+$('#editID').val(),
    success: function(data) {
     
			if(data.status =="error"){
 
			}
			else
			{
			 location.reload(); 
			}
	  }
	});
	
	}
		
	}); 
return false;

});



$('.additional-option-delete').on('click', function(){

var optionName = $(this).attr('rel');
var keyID = $(this).attr('data-id');
var optionID = $(this).attr('id');

bootbox.confirm("This will permanently remove "+optionName+" from this product, do you want to proceed?", function(result) {

	if(result == true){	

jQuery.ajax({
    type: 'POST',
    dataType:"json",
    url: "assets/components/custom/connector.php?action=sizes",
    data: 'delAdditionalOption='+keyID+'&prodID='+$('#editID').val()+'&optionID='+optionID,
    success: function(data) {
     
			if(data.status =="error"){
 
			}
			else
			{
			 location.reload(); 
			}
	  }
	});
	
	}
		
	}); 
return false;

});



$(document).on('click', '.option-delete', function() {


var sizeID = $(this).attr('rel');
var optionID = $(this).attr('id');
var optionKey = $(this).attr('data-key-name');


	bootbox.confirm("This will permanently remove "+sizeID+" from "+$(this).attr('data-option-name')+", do you want to proceed?", function(result) {
	
		if(result == true){	
jQuery.ajax({
    type: 'POST',
    dataType:"json",
    url: "assets/components/custom/connector.php?action=sizes",
    data: 'delOption='+optionID+'&prodID='+$('#editID').val(),
    success: function(data) {
     
if(data.status =="error"){
 
}
else
{
$('#'+optionKey+'_'+optionID).remove();
}

    }
});

		}
	}); 

});


$('.size-delete').on('click', function(){

var sizeID = $(this).attr('rel');

	bootbox.confirm("This will permanently remove "+sizeID+" from this product, do you want to proceed?", function(result) {
	
		if(result == true){
		
		
jQuery.ajax({
    type: 'POST',
    dataType:"json",
    url: "assets/components/custom/connector.php?action=sizes",
    data: 'delSize='+sizeID+'&prodID='+$('#editID').val(),
    success: function(data) {
     
if(data.status =="error"){
 
}
else
{
$('.sizeOrder_'+sizeID).remove();
}

    }
});

		

		}
	}); 

});



var $modal = $('#ajax-modal');


$('.color-edit').on('click', function(){

var colorID = $(this).attr('rel');

  // create the backdrop and wait for next modal to be triggered
 $('body').modalmanager('loading');

  setTimeout(function(){
     $modal.load('/assets/components/ajax/getColors.php?editID='+$('#editID').val()+'&colorID='+colorID, '', function(){
      $modal.modal();
    });
  }, 1000);
  
  
});


$modal.on('click', '.update_color', function(){

var soldoutsize = [];
$('input[type=checkbox]').each(function () {
           if (this.checked) {
              
                soldoutsize.push($(this).val());
           }
});

jQuery.ajax({
    type: 'POST',
    dataType:"json",
    url: "/assets/components/ajax/getColors.php",
    data: 'upColor=1&prodID='+$('#prodID').val()+'&colorID='+$('#colorID').val()+'&image_1='+$('#image_1').val()+'&image_2='+$('#image_2').val()+'&image_3='+$('#image_3').val()+'&image_4='+$('#image_4').val()+'&image_5='+$('#image_5').val()+'&image_6='+$('#image_6').val()+'&soldoutsize='+soldoutsize,
    success: function(data) {
      
if(data.status =="error"){
 $modal.modal('loading');
  setTimeout(function(){
    $modal
      .modal('loading')
      .find('.modal-body')
        .prepend('<div class="alert alert-danger fade in">' +
          'An error occured<button type="button" class="close" data-dismiss="alert">&times;</button>' +
        '</div>');
  }, 1000);
  
}
else
{



  $('#color-tumbs-'+$('#colorID').val()).html(data.colors);  
   $modal.modal('hide');
}

    }
});

});


$('.size-edit').on('click', function(){

var sizeID = $(this).attr('rel');
alert(sizeID);
 $('.modal-title').html('Adit Size');

    $('.modal-body').load('assets/components/custom/connector.php?action=sizes&addID='+$('#editID').val()+'&sizeID='+sizeID,function(){
        $('#myModal').modal({show:true});
    });
    return false;

/*

  // create the backdrop and wait for next modal to be triggered
 $('body').modalmanager('loading');
  setTimeout(function(){
     $modal.load('assets/components/custom/connector.php?action=sizes&editID='+$('#editID').val()+'&sizeID='+sizeID, '', function(){
      $modal.modal();
    });
  }, 1000);  
  
  */
  
});

$modal.on('click', '.update_price', function(){

if($('#prod_price').val() ){


 
jQuery.ajax({
    type: 'POST',
    dataType:"json",
    url: "assets/components/custom/connector.php?action=sizes",
    data: 'upPrice='+$('#prod_price').val()+'&prodID='+$('#prodID').val()+'&sizeID='+$('#optionSizeID').val()+'&prod_price_sales='+$('#prod_price_sales').val()+'&prod_inventory='+$('#prod_inventory').val()+'&prod_price_wholesale='+$('#prod_price_wholesale').val(),
    success: function(data) {
     
if(data.status =="error"){

 $modal.modal('loading');
  setTimeout(function(){
    $modal
      .modal('loading')
      .find('.modal-body')
        .prepend('<div class="alert alert-danger fade in">' +
          'An error occured<button type="button" class="close" data-dismiss="alert">&times;</button>' +
        '</div>');
  }, 1000);
  
}
else
{

getProdSizes();

     $modal.modal('hide');
}

    }
});

}
else
{
 $modal.modal('loading');
  setTimeout(function(){
    $modal
      .modal('loading')
      .find('.modal-body')
        .prepend('<div class="alert alert-danger fade in">' +
          'Enter Regular and Wholesale Prices<button type="button" class="close" data-dismiss="alert">&times;</button>' +
        '</div>');
  }, 1000);
}

});

 
 $('.duplicate_prod').on('click', function(){

answer = confirm("Do you want to duplicate this product?")
if (answer !=0)
{
location = "super-admin/products/product-edit.html?id="+$('#editID').val()+"&dup="+$('#editID').val();
}

 });
 
 
 


$(document).on('click', '.add_option', function() {



var d = new Date();
  // create the backdrop and wait for next modal to be triggered
  
  var option_key = $(this).attr('data-option');
   $('.modal-title').html('Add Option');

    $('.modal-body').load('assets/components/custom/connector.php?action=sizes&addOptionID='+$('#editID').val()+'&key='+option_key+'&time='+d.getTime(),function(){
        $('#myModal').modal({show:true});
    });
    return false;
/*    
 $('body').modalmanager('loading');

  setTimeout(function(){
     $modal.load('assets/components/custom/connector.php?action=sizes&addOptionID='+$('#editID').val()+'&key='+option_key, '', function(){
      $modal.modal();
    });
  }, 1000);
  */
  
});


$modal.on('click', '.update-optionff', function(){

jQuery.ajax({
    type: 'POST',
    dataType:"json",
    url: "assets/components/custom/connector.php?action=sizes",
    data: 'addOption='+$('#optionSizeID').val()+'&prodID='+$('#prodID').val()+'&key='+$('#key').val(),
    success: function(data) {  
if(data.status =="error"){

 $modal.modal('loading');
  setTimeout(function(){
    $modal
      .modal('loading')
      .find('.modal-body')
        .prepend('<div class="alert alert-danger fade in">' +
          'An error occured<button type="button" class="close" data-dismiss="alert">&times;</button>' +
        '</div>');
  }, 1000);
  
}
else
{

      getOptions(data.key);      
      $modal.modal('hide');
}
    }
});


});



$('#add_size').on('click', function(){
  // create the backdrop and wait for next modal to be triggered
  
  
  $('.modal-title').html('Add Option');

    $('.modal-body').load('assets/components/custom/connector.php?action=sizes&addID='+$('#editID').val(),function(){
        $('#myModal').modal({show:true});
    });
    return false;


});



$('.update4').on('click', function(){
alert('3');
if($('#prod_price').val()){


jQuery.ajax({
    type: 'POST',
    dataType:"json",
    url: "assets/components/custom/connector.php?action=sizes",
    data: 'addPrice='+$('#prod_price').val()+'&prodID='+$('#prodID').val()+'&sizeID='+$('#optionSizeID').val()+'&addInventory='+$('#prod_inventory').val()+'&addWholesale='+$('#prod_price_wholesale').val(),
    success: function(data) {  
if(data.status =="error"){

 $modal.modal('loading');
  setTimeout(function(){
    $modal
      .modal('loading')
      .find('.modal-body')
        .prepend('<div class="alert alert-danger fade in">' +
          'An error occured<button type="button" class="close" data-dismiss="alert">&times;</button>' +
        '</div>');
  }, 1000);
  
}
else
{
   
    getProdSizes();      
      $modal.modal('hide');
}
    }
});

}
else
{
  $modal.modal('loading');
  setTimeout(function(){
    $modal
      .modal('loading')
      .find('.modal-body')
        .prepend('<div class="alert alert-danger fade in">' +
          'Enter Regular Price<button type="button" class="close" data-dismiss="alert">&times;</button>' +
        '</div>');
  }, 1000);

}

});


if($("#team_list").length){
$("#team_list").sortable({
        placeholder: "sort-highlight",
        handle: ".handle",
        forcePlaceholderSize: true,
        zIndex: 999999,
        
         update : function () {

//$j("#messages").html('');

      
var order = $('#team_list').sortable('serialize');
//$j("#messages").load("assets/snippets/custom/ajax/movies.php?"+order);
//$j("span#messages").fadeIn(100).delay(1000).fadeOut(600);

jQuery.ajax({
    type: 'POST',
    dataType:"json",
    url: "assets/components/custom/connector.php?action=order",
    data: order,
    success: function(data) {
     showAndDismissAlert('success', 'Team Order Updated');
      }
});  

         }
         
         
    }).disableSelection();
    
 }


if($("#products_list").length){

$("#products_list").sortable({
        placeholder: "sort-highlight",
        handle: ".handle",
        forcePlaceholderSize: true,
        zIndex: 999999,
        
         update : function () {

//$j("#messages").html('');

      
var order = $('#products_list').sortable('serialize');
//$j("#messages").load("assets/snippets/custom/ajax/movies.php?"+order);
//$j("span#messages").fadeIn(100).delay(1000).fadeOut(600);

jQuery.ajax({
    type: 'POST',
    dataType:"json",
    url: "assets/components/custom/connector.php?action=sizes",
    data: order,
    success: function(data) {
     showAndDismissAlert('success', 'Products Order Updated');
      }
});  

         }
         
         
    }).disableSelection();
    
}    
    

if($("#slides_list").length){

$("#slides_list").sortable({
        placeholder: "sort-highlight",
        handle: ".handle",
        forcePlaceholderSize: true,
        zIndex: 999999,
        
         update : function () {

//$j("#messages").html('');

      
var order = $('#slides_list').sortable('serialize');
//$j("#messages").load("assets/snippets/custom/ajax/movies.php?"+order);
//$j("span#messages").fadeIn(100).delay(1000).fadeOut(600);

jQuery.ajax({
    type: 'POST',
    dataType:"json",
    url: "assets/components/custom/connector.php?action=order",
    data: order,
    success: function(data) {
     showAndDismissAlert('success', 'Slide Order Updated');
      }
});  

         }
         
         
    }).disableSelection();
    
 
 }
 
 if($(".size-list").length){ 

$(".size-list").sortable({
        placeholder: "sort-highlight",
        handle: ".handle",
        forcePlaceholderSize: true,
        zIndex: 999999,
		update : function () {
var order = $('.size-list').sortable('serialize');
jQuery.ajax({
    type: 'POST',
    dataType:"json",
    url: "assets/components/custom/connector.php?action=sizes",
    data: order+'&prodID='+$('#editID').val(),
    success: function(data) {
     showAndDismissAlert('success', 'Size Order Updated');
      }
});  
		}
	}).disableSelection();

}


if($(".color-list").length){ 
 
$(".color-list").sortable({
        placeholder: "sort-highlight",
        handle: ".handle",
        forcePlaceholderSize: true,
        zIndex: 999999,        
         update : function () {
  
var order = $('.color-list').sortable('serialize');

jQuery.ajax({
    type: 'POST',
    dataType:"json",
    url: "/assets/components/ajax/getColors.php",
    data: order+'&prodID='+$('#editID').val(),
    success: function(data) {
     showAndDismissAlert('success', 'Color Order Updated');
      }
});  
         }
          }).disableSelection();
          
}


});


$(document).ready(function () {
 
$( "body" ).on( "click","#delete", function() {

if($('#prod_cat').val()){
location = $('#delete_url').val()+'?cat='+$('#prod_cat').val()+'&del='+$('#delete_id').val();
}
else
{
location = $('#delete_url').val()+'?del='+$('#delete_id').val();
}


 });

   
$( "body" ).on( "click",".deleteconf", function(e) {    


//$('.modal-title').html('Select Tide');
$('#delete_id').val($(this).attr('id'));

if($(this).data( "message" )){
$('.modal-body').html($(this).data( "message" ));
}

$('#confirmdelete').modal({show:true});
  e.preventDefault();
 });

function formSuccess(){

$('.alert-success').fadeIn().html(data);
setTimeout(function() {
	$('.alert-success').fadeOut("slow");
}, 2000 );
				
}

});
    