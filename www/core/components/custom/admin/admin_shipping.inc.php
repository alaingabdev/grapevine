<?php
include_once(MODX_CORE_PATH.'components/custom/common.inc.php');
$docID=$modx->resource->get('id');

if($_GET['del']){

$ship_del = $modx->getObject('msDelivery',array('id'=>$_GET['del'])); 

if($ship_del){
$ship_del->remove();
?>
<script>

 showAndDismissAlert('success', 'Shipping deleted');
</script>
<?
}




}

//$c->prepare();
//print $c->toSQL();

$breadcrumb='<li class="active">[[*pagetitle]]</li>';

$modx->setPlaceholder('breadcrumb',$breadcrumb);
?>
<script type="text/javascript">
<!--
function delete_this(a,b){
answer = confirm("Do you want to delete\n"+b+"?")
if (answer !=0)
{
location = "[[~<? echo $docID; ?>]]?del="+a;
}
}

function update_display_order(){
	document.gallery_order.submit();
}
//-->
</script>

<?


echo'<div class="row">
<div class="col-xs-12">
	<div class="box">
		<div class="box-header">
			<h3 class="box-title">[[*pagetitle]] <a class="btn btn-success btn-sm" href="[[~44]]">Add Shipping <i class="fa fa-plus-circle"></i></a></h3>
			<div class="box-tools">
			
			</div>
		</div><!-- /.box-header -->
		<div class="box-body table-responsive no-padding">
			<table class="table table-hover">
				<tr>
				<th>Country</th>
					<th>Name</th>
<th>Price</th>
<th>Status</th>				
					<th></th>
				</tr>';





if ($_REQUEST['limit']) {
	$limit = $_REQUEST['limit'];
} else {
	$limit = '20';
}
// Set pagination page number
if(!isset($_GET['page'])){
    $page = 1;
} else {
    $page = $_GET['page'];
}

$span = 10;

$offset = ($page*$limit)-$limit;

$status = 1;
$sort_by ='rank';




$c = $modx->newQuery('msDelivery');
$c->where(array('id:!='=> '1'));
$all_shippings = $modx->getCollection('msDelivery',$c); 


$c = $modx->newQuery('msDelivery');
$c->where(array('id:!='=> '1'));
$c->limit($limit,$offset); 
$c->sortby('country_code','DESC');
$c->sortby('rank','DESC');
$shippings = $modx->getCollection('msDelivery',$c); 


$SearchCount = count($all_shippings);

// Figure out the total number of results in DB:
			$total_results = $SearchCount;

// Figure out the total number of pages. Always round up using ceil()
			$total_pages = ceil($total_results / $limit);

$alias = "[[~".$docID."]]?$query";



$startCount = $limit  * $page - ( $limit-1) ;

if($pageSearchCount < $limit){

$currentSearchTotal = $limit  * $page - ( $limit - $pageSearchCount);

}else
{
$currentSearchTotal = $limit  * $page ;
}


// Build Previous Link
			if($page > 1){
			    $prev = ($page - 1);
			 $previous = "<li><a href='$alias&limit=$limit&page=$prev' class='pagelink'>&laquo;</a> ";
			}
			else
			{
			//$previous = "<li><a href='javascript: void(0)' class='pagelink'>&laquo;</a></li>";
			}
// Build Pages Links
		if ($total_pages <= $span) {
			for($i = 1; $i <= $total_pages; $i++){
			    if(($page) == $i){
			        $pagesNav .="<li><a  class='pagecurrent' href='$alias&limit=$limit&page=$i'>$i</a></li>";
			        } else {
			           $pagesNav .="<li><a  class='pagelink' href='$alias&limit=$limit&page=$i'>$i</a></li>";
			    }
			}
		} else {
			if ($page <= ($span / 2)){
				$start = 1;
				$end = $span;
				
			} else {
				$start = ($page - ($span / 2));
				$end = ($page + ($span / 2));
			}
			
			if($end > $total_pages){
				$end = $total_pages;
				}
				
			for($i = $start; $i <= $end; $i++){
			    if(($page) == $i){
			        $pagesNav .="<b>&nbsp; $i &nbsp;</b>";
			        } else {
			            $pagesNav .="<li><a  class='pagelink' href='$alias&limit=$limit&page=$i'>$i</a></li>";
			    }
			}
		}
// Build Next Link
			if($page < $total_pages){
			    $next = ($page + 1);
			$next = "<li><a class='pagelink' href='$alias&limit=$limit&page=$next'>&raquo;</a></li>";
			}
			else
			{
			//$next = "<li><a href='javascript: void(0)' class='pagelink'>&raquo;</a></li>";
			}

$startNum = $offset +1;

$stopNum = $limit * $page;

if($stopNum > $SearchCount){
$stopNum = $SearchCount;
}




$modx->setPlaceholder('currentStart',$startNum);		
$modx->setPlaceholder('currentStop',$stopNum);	
$modx->setPlaceholder('total',$SearchCount);
$modx->setPlaceholder('currentPage',$page);
$modx->setPlaceholder('totalPages',$total_pages);
$modx->setPlaceholder('previous',$previous);
$modx->setPlaceholder('pages',$pagesNav);
$modx->setPlaceholder('next',$next);

$rowNum = 1;





foreach($shippings as $shipping) {


$reminder = $rowNum % 2;


$editID = "45";

$status ='<i class="status text-green" >Active</i>';
if($shipping->get('active') !="1"){
$status ='<i class="status text-red">Inactive</i>';
}


echo'<tr>
		<td>'.$shipping->get('country_code').'</td>
		<td>'.$shipping->get('name').'</td>
		<td>$'.sprintf ("%.2f",$shipping->get('price')).'</td>
		<td>'.$status.'</td>
		<td>';
		
	
		echo'<a class="btn btn-primary btn-sm"" href="[[~'.$editID.']]?id='.$shipping->get('id').'">edit <i class="fa fa-edit"></i></a> <a class="btn btn-danger btn-sm" href="#"  onclick=" delete_this('.$shipping->get('id').',\''.addslashes($shipping->get('name')).'\');return false;" >delete <i class="fa fa-trash-o"></i></a></td>
	</tr>';
	
	


$rowNum++;
}



echo'</table>
			</div><!-- /.box-body -->
		</div><!-- /.box -->
	</div>
</div>
<!-- [+previous+] [+pages+]	[+next+]	 -->
<div class="box-footer clearfix">
<ul class="pagination pagination-sm no-margin pull-right">
[[+previous]] [[+pages]] [[+next]]


</ul>
</div>';