<?php
include_once(MODX_CORE_PATH.'components/custom/common.inc.php');
$docID=$modx->resource->get('id');

if($_GET['del']){


######### GET EXTENDED USER
$assetData = $modx->getObject('modResource',array('id'=>$_GET['del']));

if($assetData){

$delete_file =  $_SERVER['DOCUMENT_ROOT']."/assets/files/".$assetData->get('introtext');

if (file_exists($delete_file)) {
   unlink($delete_file);
} 

$assetData->remove();
$modx->cacheManager->refresh();

echo'<script>
$(\'.alert-success\').show();
$(\'#success_message\').html(\'Asset deleted.\');
setTimeout(function() { $(\'.alert-success\').fadeOut(); }, 5000);
</script>';


}





	
}

//$c->prepare();
//print $c->toSQL();

$breadcrumb='<li class="active">[[*pagetitle]]</li>';


if($_REQUEST['parent']){
$cat_doc = $modx->getObject('modResource', $_REQUEST['parent']);
if($cat_doc){
$cat_name = $cat_doc->get('pagetitle');
}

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

 <h1 class="g-font-weight-300 g-font-size-28 g-color-black g-mb-30"><?php echo $cat_name; ?> Assets</h1>

            <div class="media-md align-items-center g-mb-30">
              <div class="d-flex g-mb-15 g-mb-0--md">       
              
                <a href="[[~128]]" class="btn btn-md btn-xl--md u-btn-lightblue-v3 g-width-160--md g-font-size-12 g-font-size-default--md g-mb-10" >Add Asset</a>
              </div>

              <div class="media d-md-flex align-items-center ml-auto">
                <div class="d-flex align-items-center">
                 <form action="[[~<?php echo $docID; ?>]]" >
                  <select name="parent" id="prod-cat" class="form-control" onchange="this.form.submit()">
<?php


echo'<option value="">All Ressourses</option>';


$top_c = $modx->newQuery('modResource');
$top_c->where(array('parent' => '88','template' => '23'));
$top_c->sortby('pagetitle','ASC');
$top_cats = $modx->getCollection('modResource',$top_c); 
foreach($top_cats as $top_cat) {

echo'<option value="'.$top_cat->get('id').'" disabled>'.$top_cat->get('pagetitle').'</option>';

$c = $modx->newQuery('modResource');
$c->where(array('template' => '23','parent' => $top_cat->get('id')));
$c->sortby('pagetitle','ASC');
$cats = $modx->getCollection('modResource',$c); 
foreach($cats as $cat) {

$selected ='';

if($cat->get('id') == $_REQUEST['parent']){
$selected =' selected ';
}

echo'<option value="'.$cat->get('id').'" '.$selected.' >&nbsp;&nbsp;'.$cat->get('pagetitle').'</option>';

$sub_c = $modx->newQuery('modResource');
$sub_c->where(array('template' => '23','parent' => $cat->get('id')));
$sub_c->sortby('pagetitle','ASC');
$sub_cats = $modx->getCollection('modResource',$sub_c); 
	foreach($sub_cats as $sub_cat) {

		$selected ='';

		if($sub_cat->get('id') == $_REQUEST['parent']){
		$selected =' selected ';
		}
	echo'<option value="'.$sub_cat->get('id').'" '.$selected.' >&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;'.$sub_cat->get('pagetitle').'</option>';

	}

}


}

?>

</select> 
</form>
                </div>

                <div class="d-flex g-ml-15 g-ml-55--md">
                  <form action="[[~<?php echo $docID; ?>]]" >
                  <div class="input-group g-pos-rel g-width-320--md">
                
                    <input id="datatableSearch1" name="search" value="<?php echo $_REQUEST['search']; ?>" class="form-control g-font-size-default g-brd-gray-light-v7 g-brd-lightblue-v3--focus g-rounded-20 g-pl-20 g-pr-50 g-py-10" type="text" placeholder="Search assets">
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
                          <div class="d-flex align-self-center">Name</div>                        
                        </div>
                      </th>
                      
                      <th>
                        <div class="media">
                          <div class="d-flex align-self-center">Status</div>                     
                        </div>
                      </th>

<th>
                        <div class="media">
                          <div class="d-flex align-self-center"></div>                     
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


$c = $modx->newQuery('modResource');
$c->where(array('template'=>'25'));
$c->sortby('pagetitle','ASC');
$cats = $modx->getCollection('modResource',$c); 
$sort_by ='pagetitle';


if($_REQUEST['parent']){
	$c->where(array(
		'parent' => $_REQUEST['parent']
	));
	
	$query .='&parent='.$_REQUEST['parent'];
}

if($_GET['search']){
	$c->where(array(
		'pagetitle:LIKE' => '%'.$_GET['search'].'%'
	));
}

$all_results = $modx->getCount('modResource',$c);

$c->limit($limit,$offset); 
$c->sortby($sort_by,'ASC');
$assets = $modx->getCollection('modResource',$c); 


$total_results = $all_results;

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
			 $previousNav = '<li class="list-inline-item"><a id="datatablePagination2Prev" class="u-pagination-v1__item u-pagination-v1-2 g-brd-gray-light-v7 g-brd-lightblue-v3--hover g-rounded-4 g-py-8 g-px-12" href="'.$alias.'&limit='.$limit.'&page='.$prev.'" aria-label="Previous"><span class="g-line-height-1 g-valign-middle" aria-hidden="true"><i class="hs-admin-angle-left"></i></span><span class="sr-only">Prev</span></a></li>';
			}
			else
			{
			// $previous = "<a href='javascript: void(0)' class='pagelink'>Previous</a>";
			}
// Build Pages Links
		if ($total_pages <= $span) {
			for($i = 1; $i <= $total_pages; $i++){
			    if(($page) == $i){
			        $pagesNav .='<li class="list-inline-item g-hidden-sm-down"><a id="datatablePagination21" class="u-pagination-v1__item u-pagination-v1-2 g-bg-lightblue-v3--active g-color-white--active g-brd-gray-light-v7 g-brd-lightblue-v3--hover g-brd-lightblue-v3--active g-rounded-4 g-py-8 g-px-15 active" href="'.$alias.'&limit='.$limit.'&page='.$i.'" data-dt-page-to="1">'.$i.'</a></li>';
			        } else {
			           $pagesNav .='<li class="list-inline-item g-hidden-sm-down"><a id="datatablePagination21" class="u-pagination-v1__item u-pagination-v1-2 g-bg-lightblue-v3--active g-color-white--active g-brd-gray-light-v7 g-brd-lightblue-v3--hover g-brd-lightblue-v3--active g-rounded-4 g-py-8 g-px-15" href="'.$alias.'&limit='.$limit.'&page='.$i.'" data-dt-page-to="1">'.$i.'</a></li>';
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
			for($i = $start; $i <= $end; $i++){
			    if(($page) == $i){
			        $pagesNav .="<b>&nbsp; $i &nbsp;</b>";
			        } else {
			            $pagesNav .="<a  class='pagelink' href='$alias&limit=$limit&page=$i'>$i</a> ";
			    }
			}
		}
// Build Next Link
			if($page < $total_pages){
			    $next = ($page + 1);
			$nextNav = '<li class="list-inline-item"><a id="datatablePagination2Next" class="u-pagination-v1__item u-pagination-v1-2 g-brd-gray-light-v7 g-brd-lightblue-v3--hover g-rounded-4 g-py-8 g-px-12" href="'.$alias.'&limit='.$limit.'&page='.$next.'" aria-label="Next"><span class="g-line-height-1 g-valign-middle" aria-hidden="true"><i class="hs-admin-angle-right"></i></span><span class="sr-only">Next</span></a></li>';
			}
			else
			{
			//$next = "<a href='javascript: void(0)' class='pagelink'>Next</a>";
			}

$modx->setPlaceholder('previous',$previousNav);
$modx->setPlaceholder('pages',$pagesNav);
$modx->setPlaceholder('next',$nextNav);


$rowNum = 1;

foreach($assets as $asset) {

$reminder = $rowNum % 2;
$editID = "23";

$status ='<i class="status text-green" >Active</i>';
if($asset->get('published') !="1"){
$status ='<i class="status text-red">Inactive</i>';
}

echo'<tr>
<td></td>
  <td>'.$asset->get('pagetitle').'</td>
<td>'.$status.'</td>

  <td>
<a class="js-edit u-link-v5 g-color-gray-light-v6 g-color-lightblue-v3--hover" href="[[~127]]?id='.$asset->get('id').'">
	<i class="hs-admin-pencil"></i>
  </a>

	 <a class="u-link-v5 g-color-gray-light-v6 g-color-lightblue-v3--hover g-text-underline--none--hover g-ml-12 deleteconf" id="'.$asset->get('id').'" data-toggle="modal" href="#">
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