<?php
include_once(MODX_CORE_PATH.'components/custom/common.inc.php');
$docID=$modx->resource->get('id');

$path = MODX_CORE_PATH . 'components/custom/';
$result = $modx->addPackage('custom',$path.'model/','modx_cust_');


if($_GET['del']){

$size_del = $modx->getObject('Used',array('id'=>$_GET['del'])); 


if($size_del){

$size_del->remove();

?>
<script>

 showAndDismissAlert('success', 'Used deleted');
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
			<h3 class="box-title">[[*pagetitle]] <a class="btn btn-success btn-sm" href="[[~78]]">Add Used <i class="fa fa-plus-circle"></i></a></h3>
			<div class="box-tools">
		<!--	<form action="[[~<? echo $docID; ?>]]" method="get" />
				<div class="input-group">
					<input type="text" name="searchText" class="form-control input-sm pull-right" style="width: 150px;" placeholder="Search"/>
					<div class="input-group-btn">
						<button class="btn btn-sm btn-default"><i class="fa fa-search"></i></button>
					</div>
				</div>
				</form> -->
			</div>
		</div><!-- /.box-header -->
		<div class="box-body table-responsive no-padding">
			<table class="table table-hover">
				<tr>
					<th>Name</th>

				
					<th></th>
				</tr>';





if ($_REQUEST['limit']) {
	$limit = $_REQUEST['limit'];
} else {
	$limit = '30';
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





$c = $modx->newQuery('Used');
$all_members = $modx->getCollection('Used',$c); 


$c = $modx->newQuery('Used');


$sort_by ='id';

$c->limit($limit,$offset); 
$c->sortby($sort_by,'ASC');
$members = $modx->getCollection('Used',$c); 




$SearchCount = count($all_members);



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

foreach($members as $member) {

$reminder = $rowNum % 2;

$editID = "9";
echo'<tr>
		<td>'.$member->get('used_name').'</td>
		<td><img height="150" src="'.$member->get('used_image').'" /></td>
		<td>';
		
	
		echo'<a class="btn btn-primary btn-sm"" href="[[~79]]?id='.$member->get('id').'">edit <i class="fa fa-edit"></i></a> <a class="btn btn-danger btn-sm" href="#"  onclick=" delete_this('.$member->get('id').',\''.addslashes($member->get('used_name')).'\');return false;" >delete <i class="fa fa-trash-o"></i></a></td>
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