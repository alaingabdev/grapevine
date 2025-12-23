<?php
include_once(MODX_CORE_PATH.'components/custom/common.inc.php');
$docID=$modx->resource->get('id');


if($_GET['id']){
$editID = $_GET['id'];
}

if($_POST['id']){
$editID = $_POST['id'];
}


$modx->setPlaceholder('breadcrumb',$breadcrumb);
?>
<script type="text/javascript">
<!--
function delete_this(a,b){
answer = confirm("Do you want to delete\n"+b)
if (answer !=0)
{
location = "[[~<?php echo $docID; ?>]]?del="+a;
}
}

function update_display_order(){
	document.gallery_order.submit();
}
//-->
</script>
<?php

if($_POST['shipping_tracking']){
$order = $modx->getObject('msOrder',array('id'=>$editID)); 
$order->set('shipping_tracking',$_POST['shipping_tracking']);
$order->save();

?>
<script>
 showAndDismissAlert('success', 'Tracking Number Updated');
	</script>
<?php

}





$button_action ="Save";
if(!$action){
$order = $modx->getObject('msOrder',array('id'=>$editID)); 




$button_action ="Update";

if($order->get('address')){

$address= $modx->getObject('msOrderAddress',array('id'=>$order->get('address'))); 

$billing_infos = '<strong>'.$address->get('firstname').' '.$address->get('lastname')."</strong><br />";
$billing_infos .= $address->get('address')."<br />";
if($address->get('address2')){
$billing_infos .= $address->get('address2')."<br />";
}
$billing_infos .= $address->get('city').", ".$address->get('state')." ".$address->get('zip')."<br />";
$billing_infos .= $address->get('country')."<br />";
$billing_infos .='Phone: '.$address->get('phone').'<br/>
Email: <a href="mailto:'.$address->get('email').'">'.$address->get('email').'</a>';



$shipping_infos = '<strong>'.$address->get('firstname_s').' '.$address->get('lastname_s')."</strong><br />";
$shipping_infos .= $address->get('address_s')."<br />";

$email_shipping .=$address->get('firstname_s').' '. $address->get('lastname_s').'<br />
'.$address->get('address_s').'<br />';

if($address->get('address2_s')){
$shipping_infos .= $address->get('address2_s')."<br />";
$email_shipping .= $address->get('address2_s').'<br />';
}
$shipping_infos .= $address->get('city_s').", ".$address->get('state_s')." ".$address->get('zip_s')."<br />";
$shipping_infos .= $address->get('country_s');

$email_shipping .= $address->get('city_s').', '.$address->get('zip_s').'<br />
'.$address->get('state_s').'<br />
'.$address->get('country_s').'<br />';

}



}


$c = $modx->newQuery('msOrderProduct');
$c->where(array('order_id' => $editID));
$c->sortby('artist_id');
$products = $modx->getCollection('msOrderProduct',$c); 

$artist_id ='';
foreach($products as $product) {
$sub_total = $product->get('count') * $product->get('price');




$products_infos .='<tr>
	<td>'.$product->get('count').'</td>
	<td>'.$product->get('name').'   <i>'.$product->get('options').'</i></td>
	<td>$'.sprintf ("%.2f",$product->get('price')).'</td>

	<td>'.sprintf ("%.2f",$sub_total).'</td>
</tr>';


$email_products .= '<tr  class="cart_table_itemc">
	<td class="product-name">'.$product->get('name').' <small><i>'.$product->get('options').'</i></small></td>
	<td class="product-price"><span class="amount">$'.sprintf ("%.2f",$product->get('price')).'</span></td>
	<td class="product-quantity">'.$product->get('count').'</td>
<td class="product-subtotal">
	<span class="amount">$'.sprintf ("%.2f",$sub_total).'</span>
	</td>
	</tr>';



	

}


 if($order->get('promo_code')){
$email_products .='
<tr class="cart_table_itemc">
<td colspan="2"></td>
<td class="product-quantity">Promotion Code</td>
<td class="product-subtotal">
<span class="amount">'.$order->get('promo_code').'</span>
</td>
</tr>
<tr class="cart_table_itemc">
<td colspan="2"></td>
<td class="product-quantity">Promotion Discount Amount</td>
<td class="product-subtotal">
<span class="amount">$'.sprintf ("%.2f",$order->get('promo_discount')).'</span>
</td>
</tr>';
}



if($_POST['send_tracking']){


#### Admin EMAIL TEMPLATE
	$admin_template = $modx->getObject('modTemplate','17');
	$admintemplate_html = $admin_template->get('content');


	#### EMAIL TEXT FROM CHUNK
	$chunk = $modx->getObject('modChunk','92');
	$admin_message = nl2br($chunk->get('snippet'));
	$admin_subject = $chunk->get('description');


	#### ORDER DETAILS TABLE  FROM CHUNK
	$chunk = $modx->getObject('modChunk','91');
	$order_details_table_chunk = $chunk->get('snippet');

$admin_message = str_replace('[[+firstname]]',$address->get('firstname'),$admin_message);
$admin_message = str_replace('[[+transactionNumber]]',$order->get('num'),$admin_message);
$admin_message = str_replace('[[+trackingNumber]]',$order->get('shipping_tracking'),$admin_message);

############## 
$order_details_table = str_replace('[[+products]]',$email_products,$order_details_table_chunk);
$order_details_table = str_replace('[[+shippinginfos]]',$email_shipping,$order_details_table);
$order_details_table = str_replace('[[+subtotal]]',sprintf ("%.2f",$order->get('cart_cost')),$order_details_table);
$order_details_table = str_replace('[[+shipping]]',sprintf ("%.2f",$order->get('delivery_cost')),$order_details_table);
$order_details_table = str_replace('[[+total]]',sprintf ("%.2f",$order->get('cost')),$order_details_table);
$order_details_table = str_replace('[[+tax]]',sprintf ("%.2f",$order->get('sales_tax')),$order_details_table);
$order_details_table = str_replace('[[+email]]',$address->get('email'),$order_details_table);
$order_details_table = str_replace('[[+transactionNumber]]',$order->get('num'),$order_details_table);


    $order_admin_message = $admin_message.$order_details_table;
    


	$order_admintemplate_html = str_replace('[[+emailTitle]]',$admin_subject,$admintemplate_html); 
	$order_admintemplate_html = str_replace('[[+emailContent]]',$order_admin_message,$order_admintemplate_html);


sendMail($address->get('email'),$modx->getOption('cart_order_email'),$admin_subject,$order_admintemplate_html);
//sendMail($modx->getOption('cart_order_email'),$address->get('email'),$admin_subject,$order_admintemplate_html);
$order->set('status',1);
$order->save();
?>
<script>
 showAndDismissAlert('success', 'Email Sent');
	</script>
<?php

}







echo'<div class="row content invoice">
                        <div class="col-xs-12">
                            <h2 class="page-header">
                                Irrigear
                                <small class="pull-right">Date: '.date('d/m/Y').'</small>
                            </h2>                            
                        </div><!-- /.col -->
                    </div>
                    <!-- info row -->
                    <div class="row invoice-info">
                        <div class="col-sm-4 invoice-col">
                            Billing
                            <address>'.$billing_infos.'</address>
                        </div><!-- /.col -->
                        <div class="col-sm-4 invoice-col">
                            Shipping
                            <address>'.$shipping_infos.'</address>
                        </div><!-- /.col -->
                        <div class="col-sm-4 invoice-col">
                            <b>Transaction ID:</b> '.$order->get('num').'<br/>
                            <b>Order Date:</b> '.formatDate($order->get('createdon')).'<br/>';
                            
                            if($order->get('shipping_tracking')){
                            echo '<b>Tracking Number:</b> '.$order->get('shipping_tracking').'<br/>';
                            }
                            
                            
                        echo'</div><!-- /.col -->
                    </div><!-- /.row -->

                    <!-- Table row -->
                    <div class="row">
                        <div class="col-xs-12 table-responsive">
                            <table class="table table-striped-">
                                <thead>
                                    <tr>
                                        <th>Qty</th>
                                        <th>Product</th>
                                        <th>Price</th>
                                 
                                        <th>Subtotal</th>
                                    </tr>                                    
                                </thead>
                                <tbody>'.$products_infos.'
                                   
                                </tbody>
                            </table>                            
                        </div><!-- /.col -->
                    </div><!-- /.row -->

                    <div class="row">
                        <!-- accepted payments column -->
                        <div class="col-xs-6">
                            <!-- <p class="lead-">Note:</p>
              
                            <p class=" well-sm no-shadow" style="margin-top: 10px;">
                                '.$order->get('comment').'
                            </p> -->
                        </div><!-- /.col -->
                        <div class="col-xs-6">
                            <!-- <p class="lead">Amount Due 2/22/2014</p> -->
                            <div class="table-responsive">
                                <table class="table">';
                                
   if($order->get('promo_code')){
   echo'<tr>
                                        <th style="width:50%">Promo Code:</th>
                                        <td>'.$order->get('promo_code').'</td>
                                    </tr><tr>
                                        <th style="width:50%">Promotion Discount Amount:</th>
                                        <td>$'.sprintf ("%.2f",$order->get('promo_discount')).'</td>
                                    </tr>';
   }
                                
                                
                                    echo'<tr>
                                        <th style="width:50%">Subtotal:</th>
                                        <td>$'.sprintf ("%.2f",$order->get('cart_cost')).'</td>
                                    </tr>
                                   
                                    <tr>
                                        <th>Shipping:</th>
                                        <td>$'.sprintf ("%.2f",$order->get('delivery_cost')).'</td>
                                    </tr>';
                                    
$shipping_option ='';

$shipping_type  = $modx->getObject('msDelivery',array('id'=>$order->get('delivery')));

if($shipping_type){
$shipping_option = $shipping_type->get('name');

echo'<tr>
 <th></th>

<td>'. $shipping_type->get('name').'
	</td>
	</tr>';

}


       
                                    
                                    echo' <tr>
                                        <th>Tax</th>
                                        <td>$'.sprintf ("%.2f",$order->get('sales_tax')).'</td> 
                                    </tr><tr>
                                        <th>Total:</th>
                                        <td>$'.sprintf ("%.2f",$order->get('cost')).'</td>
                                    </tr>
                                </table>
                            </div>
                        </div><!-- /.col -->
                    </div><!-- /.row -->';
                    
 if($order->get('order_type') =="tea"){                   
echo'<form method="post" action="" />
<div class="row no-print">

   <div class="col-xs-5">
</div>

<div class="col-xs-4">
 <input type="text" name="shipping_tracking" id="shipping_tracking" value="" class="form-control" />
</div>
 <div class="col-xs-3">
                    
                   <button class="btn btn-success pull-right">Update Tracking Number</button>  

                        </div>
                        
                    </div>
</form>
<br />';
}


                   echo' <!-- this row will not appear when printing -->
                    <div class="row no-print">
                        <div class="col-xs-12">
                            <button class="btn btn-default" onclick="window.print();"><i class="fa fa-print"></i> Print</button>';
                            
    if($order->get('shipping_tracking')){
                            echo '<form method="post" action="" />
                            <input type="hidden" name="send_tracking" value="1" />
                            
                            <button class="btn btn-success pull-right">Email Tracking Number</button>
                            </form>';
   }                            
                            

                        echo'</div>
                    </div>
               ';