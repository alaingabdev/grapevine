<?php
include_once(MODX_CORE_PATH.'components/custom/common.inc.php');
$docID=$modx->resource->get('id');

if($_GET['del']){

$size_del = $modx->getObject('msOrder',array('id'=>$_GET['del'])); 


if($size_del){

	
$size_del->remove();
echo'<script>
$(\'.alert-success\').show();
$(\'#success_message\').html(\'Order deleted.\');
setTimeout(function() { $(\'.alert-success\').fadeOut(); }, 5000);
</script>';

}




}



?>



<h1 class="g-font-weight-300 g-font-size-28 g-color-black g-mb-30">[[*pagetitle]] Orders</h1>

            <div class="media-md align-items-center g-mb-30">


              <div class="media d-md-flex align-items-center ml-auto">
                <div class="d-flex align-items-center">
                  
                </div>

                <div class="d-flex g-ml-15 g-ml-55--md">
                  <form action="[[~<?php echo $docID; ?>]]" >
                  <div class="input-group g-pos-rel g-width-320--md">
                
                    <input id="datatableSearch1" name="search" value="<?php echo $_REQUEST['search']; ?>" class="form-control g-font-size-default g-brd-gray-light-v7 g-brd-lightblue-v3--focus g-rounded-20 g-pl-20 g-pr-50 g-py-10" type="text" placeholder="Search for members">
                    <button class="btn g-pos-abs g-top-0 g-right-0 g-z-index-2 g-width-60 h-100 g-bg-transparent g-font-size-16 g-color-lightred-v2 g-color-lightblue-v3--hover rounded-0" type="submit">
                      <i class="hs-admin-search g-absolute-centered"></i>
                    </button>
                      
                  </div>
                   </form>
                </div>
              </div>
            </div>


            <div class="g-mb-40">
              <div class="table-responsive">
                <table class="js-datatable table u-table--v3 u-editable-table--v1 g-color-black" data-dt-info="#datatableInfo1" data-dt-search="#datatableSearch1" data-dt-entries="#datatableEntries1" data-dt-pagination="datatablePagination1" data-dt-page-length="5" data-dt-is-responsive="false"
                data-dt-pagination-classes="list-inline text-right mb-0" data-dt-pagination-items-classes="list-inline-item g-hidden-sm-down" data-dt-pagination-links-classes="u-pagination-v1__item u-pagination-v1-2 g-bg-lightblue-v3--active g-color-white--active g-brd-gray-light-v7 g-brd-lightblue-v3--hover g-brd-lightblue-v3--active g-rounded-4 g-py-8 g-px-15"
                data-dt-pagination-next-classes="list-inline-item" data-dt-pagination-next-link-classes="u-pagination-v1__item u-pagination-v1-2 g-brd-gray-light-v7 g-brd-lightblue-v3--hover g-rounded-4 g-py-8 g-px-12" data-dt-pagination-next-link-markup='<span class="g-line-height-1 g-valign-middle" aria-hidden="true"><i class="hs-admin-angle-right"></i></span><span class="sr-only">Next</span>'
                data-dt-pagination-prev-classes="list-inline-item" data-dt-pagination-prev-link-classes="u-pagination-v1__item u-pagination-v1-2 g-brd-gray-light-v7 g-brd-lightblue-v3--hover g-rounded-4 g-py-8 g-px-12" data-dt-pagination-prev-link-markup='<span class="g-line-height-1 g-valign-middle" aria-hidden="true"><i class="hs-admin-angle-left"></i></span><span class="sr-only">Prev</span>'>
                  <thead>
                    <tr>
                     <th>
                        <div class="media">
                          <div class="d-flex align-self-center"></div>                        
                        </div>
                      </th>

                      <th>
                        <div class="media">
                          <div class="d-flex align-self-center">Date</div>                        
                        </div>
                      </th>

  <th>
                        <div class="media">
                          <div class="d-flex align-self-center">Order#</div>                        
                        </div>
                      </th>
                        <th>
                        <div class="media">
                          <div class="d-flex align-self-center">Total</div>                        
                        </div>
                      </th>
                       </th>
                        <th>
                        <div class="media">
                          <div class="d-flex align-self-center">Email</div>                        
                        </div>
                      </th>
                                   <th></th>
                 
                    </tr>
                  </thead>

                  <tbody>
                  
<?php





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


$order_type ='tea';
$editID = "78";



$status ='0';
if($display_status== "shipped"){
$status ='1';
}







$sort_by ='msOrder.createdon';

$query = $modx->newQuery('msOrder');
$query->select('msOrder.*, msOrderAddress.*');
$query ->leftJoin('msOrderAddress', 'msOrderAddress', array('msOrder.address=msOrderAddress.id'));
$query ->where(array('msOrder.status' => $status,'msOrder.order_type'=> $order_type));

if($_GET['searchText']){
	$query->where(array(
		'msOrder.num:LIKE' => '%'.$_GET['searchText'].'%',
		'OR:msOrderAddress.lastname:LIKE' => '%'.$_GET['searchText'].'%',
		'OR:msOrderAddress.firstname:LIKE' => '%'.$_GET['searchText'].'%',
		'OR:msOrderAddress.email:LIKE' => '%'.$_GET['searchText'].'%',
	));
}


$all_orders = $modx->getCollection('msOrder',$query);

$query = $modx->newQuery('msOrder');
$query->select('msOrder.*, msOrderAddress.*');
$query ->leftJoin('msOrderAddress', 'msOrderAddress', array('msOrder.address=msOrderAddress.id'));
$query ->where(array('msOrder.status' => $status,'msOrder.order_type'=> $order_type));

if($_GET['searchText']){
	$query->where(array(
		'msOrder.num:LIKE' => '%'.$_GET['searchText'].'%',
		'OR:msOrderAddress.lastname:LIKE' => '%'.$_GET['searchText'].'%',
		'OR:msOrderAddress.firstname:LIKE' => '%'.$_GET['searchText'].'%',
		'OR:msOrderAddress.email:LIKE' => '%'.$_GET['searchText'].'%',
	));
}



$query->limit($limit,$offset); 
$query->sortby($sort_by,'DESC');
$orders = $modx->getCollection('msOrder',$query);
$all_orders = [];
$SearchCount = count($all_orders);

// Figure out the total number of results in DB:
			$total_results = $SearchCount;

// Figure out the total number of pages. Always round up using ceil()
			$total_pages = ceil($total_results / $limit);

//$alias = "[[~".$docID."]]?$query";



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




foreach($orders as $order) {


$reminder = $rowNum % 2;


echo'<tr>
<td></td>
  <td>'.formatDate($order->get('createdon')).'</td>
  <td>'.$order->get('num').'</a></td>
	<td>$'.$order->get('cost').'</td>
		<td><a href="mailto:'.$order->get('email').'">'.$order->get('email').'</a></td>
  <td>
<a class="js-edit u-link-v5 g-color-gray-light-v6 g-color-lightblue-v3--hover" href="[[~'.$editID.']]?id='.$order->get('id').'">
	<i class="hs-admin-pencil"></i>
  </a>

	 <a class="u-link-v5 g-color-gray-light-v6 g-color-lightblue-v3--hover g-text-underline--none--hover g-ml-12 deleteconf" id="'.$order->get('id').'" data-toggle="modal" href="#">
	<i class="hs-admin-trash"></i>
  </a>
  

  </td>
</tr>';


$rowNum++;
}

?>

    </tbody>
                </table>
              </div>
            </div>


[[$alertModal]]
    
            <div class="media align-items-center g-mb-45">
              <div id="datatableInfo1" class="media-body"></div>

<nav id="datatablePagination2" class="d-flex ml-auto" aria-label="Page Navigation">
<ul class="list-inline text-right mb-0">	
[[+previous]] [[+pages]]	[[+next]]
	
	</ul></nav>
 </div>
    
<?php