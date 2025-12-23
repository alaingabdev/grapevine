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

            <h1 class="g-font-weight-300 g-font-size-28 g-color-black g-mb-30">Assets Categories</h1>

            <div class="media-md align-items-center g-mb-30">
              <div class="d-flex g-mb-15 g-mb-0--md">       
              
              <!--  <a href="[[~133]]" class="btn btn-md btn-xl--md u-btn-lightblue-v3 g-width-180--md g-font-size-12 g-font-size-default--md g-mb-10" >Add Super Category</a>
              -->
              
               &nbsp; &nbsp; &nbsp; <a href="[[~132]]" class="btn btn-md btn-xl--md u-btn-lightblue-v3 g-width-160--md g-font-size-12 g-font-size-default--md g-mb-10" >Add Category</a>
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
		  <div class="d-flex align-self-center">Super Categories</div>                        
		</div>
	  </th>
	  <th>
		<div class="media">
		  <div class="d-flex align-self-center">Sub Categories</div>                        
		</div>
	  </th>
	   <th>
		<div class="media">
		  <div class="d-flex align-self-center">Sub Sub Categories</div>                        
		</div>
	  </th>
<th>
		<div class="media">
		  <div class="d-flex align-self-center">Status</div>                        
		</div>
	  </th>

	   <th></th>
 
	</tr>
  </thead>

  <tbody>
                  
<?php       

$c = $modx->newQuery('modResource');
$c->where(array('parent' => '88','template' => '23'));
$c->sortby('pagetitle','ASC');
$superCats = $modx->getCollection('modResource',$c); 


foreach($superCats as $superCat) {

$c = $modx->newQuery('modResource');
$c->where(array('parent' => $superCat->get('id'),'template' => '23'));
$c->sortby('pagetitle','ASC');
$cats = $modx->getCollection('modResource',$c); 


$status ='<i class="status text-green" >Active</i>';
if($superCat->get('published') !="1"){
$status ='<i class="status text-red">Inactive</i>';
}
echo'<tr>

<td></td>
  <td><b>'.$superCat->get('pagetitle').'</b></td>
  <td></td>
    <td></td>
<td>'.$status.'</td>
  <td>
<a class="js-edit u-link-v5 g-color-gray-light-v6 g-color-lightblue-v3--hover" href="[[~131]]?id='.$superCat->get('id').'">
	<i class="hs-admin-pencil"></i>
  </a>';
  


  echo'</td>
</tr>';



foreach($cats as $cat) {

 $c = $modx->newQuery('modResource');
$c->where(array('parent' => $cat->get('id'),'published' => '1'));
$total_results = $modx->getCount('modResource',$c);


$status ='<i class="status text-green" >Active</i>';
if($cat->get('published') !="1"){
$status ='<i class="status text-red">Inactive</i>';
}


echo'<tr>
<td></td>
  <td></td>
  <td>'.$cat->get('pagetitle').'</td>
    <td></td>
<td>'.$status.'</td>
  <td>
<a class="js-edit u-link-v5 g-color-gray-light-v6 g-color-lightblue-v3--hover" href="[[~131]]?id='.$cat->get('id').'">
	<i class="hs-admin-pencil"></i>
  </a>


  </td>
</tr>';




$sub_c = $modx->newQuery('modResource');
$sub_c->where(array('template' => '23','parent' => $cat->get('id')));
$sub_c->sortby('pagetitle','ASC');
$sub_cats = $modx->getCollection('modResource',$sub_c); 
	foreach($sub_cats as $sub_cat) {



$status ='<i class="status text-green" >Active</i>';
if($sub_cat->get('published') !="1"){
$status ='<i class="status text-red">Inactive</i>';
}



echo'<tr>
<td></td>
  <td></td>
   <td></td>
  <td>'.$sub_cat->get('pagetitle').'</td>
<td>'.$status.'</td>
  <td>
<a class="js-edit u-link-v5 g-color-gray-light-v6 g-color-lightblue-v3--hover" href="[[~131]]?id='.$sub_cat->get('id').'">
	<i class="hs-admin-pencil"></i>
  </a>


  </td>
</tr>';


	}
	


}
 
  
  }
  
  



?>


                  </tbody>
                </table>
              </div>
            </div>


<div class="modal fade" id="confirmdelete" tabindex="-1" role="dialog" aria-labelledby="confirmdelete" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="confirmdelete">Action Confirmation</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to delete this record ?</p>
                </div>
                <input type="hidden" id="delete_id" value="" />
                 <input type="hidden" id="delete_url" value="[[~[[*id]]]]" />
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="delete">Delete</button>
                </div>
            </div>
        </div>
    </div>
    

    
  
<?