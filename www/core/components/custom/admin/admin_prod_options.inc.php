<?php
include_once(MODX_CORE_PATH.'components/custom/common.inc.php');
$docID=$modx->resource->get('id');

if($_GET['del']){

//$size_del = $modx->getObject('msProdSizes',array('id'=>$_GET['del'])); 

$option_del = $modx->getObject('msOption',array('id'=>$_GET['del'])); 


if($option_del){

$option_del->remove();

$cat_option_del = $modx->getObject('msCategoryOption',array('option_id'=>$_GET['del']));

if($cat_option_del){
//echo'22';
$cat_option_del->remove();

echo'<script>
$(\'.alert-success\').show();
$(\'#success_message\').html(\'Additional Options Menu deleted.\');
setTimeout(function() { $(\'.alert-success\').fadeOut(); }, 5000);
</script>';

}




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
          
                <a href="[[~103]]" class="btn btn-md btn-xl--md u-btn-lightblue-v3 g-width-160--md g-font-size-12 g-font-size-default--md g-mb-10" >Add Options Menu</a>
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



$c = $modx->newQuery('msOption');
$all_members = $modx->getCollection('msOption',$c); 

$c = $modx->newQuery('msOption');

$sort_by ='caption';
$c->sortby($sort_by,'ASC');
$members = $modx->getCollection('msOption',$c); 


$alias = "[[~".$docID."]]?$query";



foreach($members as $member) {


$reminder = $rowNum % 2;


$editID = "9";

echo'<tr>
<td></td>
  <td>'.$member->get('caption').'</td>

  <td>
<a class="js-edit u-link-v5 g-color-gray-light-v6 g-color-lightblue-v3--hover" href="[[~102]]?id='.$member->get('id').'">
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