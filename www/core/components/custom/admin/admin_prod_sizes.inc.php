<?php
include_once(MODX_CORE_PATH.'components/custom/common.inc.php');
$docID=$modx->resource->get('id');

if($_GET['del']){

$size_del = $modx->getObject('msProdSizes',array('id'=>$_GET['del'])); 


if($size_del){

$size_del->remove();

?>
<script>

 showAndDismissAlert('success', 'Size deleted');
</script>
<?php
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
location = "[[~<?php echo $docID; ?>]]?del="+a;
}
}

function update_display_order(){
	document.gallery_order.submit();
}
//-->
</script>


<h1 class="g-font-weight-300 g-font-size-28 g-color-black g-mb-30">[[*pagetitle]]</h1>

            <div class="media-md align-items-center g-mb-30">
              <div class="d-flex g-mb-15 g-mb-0--md">       
          
                <a href="[[~74]]" class="btn btn-md btn-xl--md u-btn-lightblue-v3 g-width-160--md g-font-size-12 g-font-size-default--md g-mb-10" >Add Size/Option</a>
              </div>

              <div class="media d-md-flex align-items-center ml-auto">
                <div class="d-flex align-items-center">
                  
                </div>

                <div class="d-flex g-ml-15 g-ml-55--md">
                 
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
                          <div class="d-flex align-self-center">Name</div>                        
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
	$limit = '2000';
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





$c = $modx->newQuery('msProdSizes');
$all_members = $modx->getCollection('msProdSizes',$c); 


$c = $modx->newQuery('msProdSizes');


$sort_by ='size';


$c->limit($limit,$offset); 
$c->sortby($sort_by,'ASC');
$members = $modx->getCollection('msProdSizes',$c); 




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

echo'<tr>
<td></td>
  <td>'.$member->get('size').'</td>

  <td>
<a class="js-edit u-link-v5 g-color-gray-light-v6 g-color-lightblue-v3--hover" href="[[~73]]?id='.$member->get('id').'">
	<i class="hs-admin-pencil"></i>
  </a>

	 <a class="u-link-v5 g-color-gray-light-v6 g-color-lightblue-v3--hover g-text-underline--none--hover g-ml-12 deleteconf" id="'.$member->get('id').'" data-toggle="modal" href="#">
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
    

<?