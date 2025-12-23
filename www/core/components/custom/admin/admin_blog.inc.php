<?php
$docID=$modx->resource->get('id');

$path = MODX_CORE_PATH . 'components/custom/';
$result = $modx->addPackage('custom',$path.'model/','modx_cust_');

if($_GET['del']){


$delete_store_doc = $modx->getObject('modResource', array('id'=>$_GET['del']));
//echo $delete_this->get('docID');

if($delete_store_doc){
$delete_store_doc->remove();
}


echo'<script>
$(\'.alert-success\').show();
$(\'#success_message\').html(\'Article deleted.\');
setTimeout(function() { $(\'.alert-success\').fadeOut(); }, 5000);
</script>';


}

?>

            <h1 class="g-font-weight-300 g-font-size-28 g-color-black g-mb-30">News Articles</h1>

            <div class="media-md align-items-center g-mb-30">
              <div class="d-flex g-mb-15 g-mb-0--md">       
              
                <a href="[[~65]]" class="btn btn-md btn-xl--md u-btn-lightblue-v3 g-width-160--md g-font-size-12 g-font-size-default--md g-mb-10" >Add Articles</a>
              </div>

              <div class="media d-md-flex align-items-center ml-auto">
                <div class="d-flex align-items-center">
                  
                </div>

                <div class="d-flex g-ml-15 g-ml-55--md">
                  <form >
                  <div class="input-group g-pos-rel g-width-320--md">
                
                    <input id="datatableSearch1" name="search" value="<?php echo $_REQUEST['search']; ?>" class="form-control g-font-size-default g-brd-gray-light-v7 g-brd-lightblue-v3--focus g-rounded-20 g-pl-20 g-pr-50 g-py-10" type="text" placeholder="Search for article">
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
	$limit = '25';
}
// Set pagination page number
if(!isset($_GET['page'])){
    $page = 1;
} else {
    $page = $_GET['page'];
}

$span = 100;
$offset = ($page*$limit)-$limit;
$status = 1;



$c = $modx->newQuery('modResource',array('parent'=>'80'));
if($_REQUEST['search']){
$c->where(array(
		'pagetitle:LIKE' => '%'.$_REQUEST['search'].'%'
	));
}

$c->where(array('id:!=' => '254'));

$c->limit($limit,$offset); 
$c->sortby('pagetitle','ASC');
$data_results = $modx->getCollection('modResource',$c);


// Figure out the total number of results in DB:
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

$query = $query."&limit=$limit&page=$page";

foreach($data_results  as $data_result){
$reminder = $rowNum % 2;


$brand_logo = '';
if($data_result->getTVValue('BrandLogo')){
$brand_logo = '<img src="'.$data_result->getTVValue('BrandLogo').'" width="100" >';
}

echo'<tr>
<td></td>
  <td>'.$data_result->get('pagetitle').'</td>
  <td>'.$brand_logo.'</td>

  <td>
<a class="js-edit u-link-v5 g-color-gray-light-v6 g-color-lightblue-v3--hover" href="[[~64]]?id='.$data_result->get('id').'">
	<i class="hs-admin-pencil"></i>
  </a>

	 <a class="u-link-v5 g-color-gray-light-v6 g-color-lightblue-v3--hover g-text-underline--none--hover g-ml-12 deleteconf" data-message="Are you sure you want to delete this news?" id="'.$data_result->get('id').'" data-toggle="modal" href="#">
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