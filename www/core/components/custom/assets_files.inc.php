<?php
include_once(MODX_CORE_PATH.'components/custom/common.inc.php');

function human_filesize($bytes, $decimals = 2) {
    $size = array('B','kB','MB','GB','TB','PB','EB','ZB','YB');
    $factor = floor((strlen($bytes) - 1) / 3);
    return sprintf("%.{$decimals}f", $bytes / pow(1024, $factor)) . @$size[$factor];
}


$parent=$modx->resource->get('parent');
$docID=$modx->resource->get('id');



//$parentIds = $modx->getParentIds($docID);

//$parant_num = count($parentIds); 



$path = MODX_CORE_PATH . 'components/custom/';
$result = $modx->addPackage('custom',$path.'model/','modx_cust_');

echo'<div class="row">';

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



$c = $modx->newQuery('modResource');
$c->where(array('published'=>'1'));

if($_GET['search']){
	$c->where(array(
	'template'=>'25',
	'pagetitle:LIKE' => '%'.$_GET['search'].'%'
	));
}
else
{
$c->where(array('parent' => $docID,'published'=>'1'));

}


$all_results = $modx->getCount('modResource',$c);

$c->limit($limit,$offset); 
$c->sortby('pagetitle','ASC');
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
			 $previousNav = '<li class="list-inline-item"><a class="u-pagination-v1__item u-pagination-v1-4 g-rounded-50 g-pa-7-14" href="'.$alias.'&limit='.$limit.'&page='.$prev.'" aria-label="Previous"><<</a></li>';
			}
			else
			{
			// $previous = "<a href='javascript: void(0)' class='pagelink'>Previous</a>";
			}
// Build Pages Links
		if ($total_pages <= $span) {
			for($i = 1; $i <= $total_pages; $i++){
			    if(($page) == $i){
			        $pagesNav .='<li class="list-inline-item"><a class="u-pagination-v1__item u-pagination-v1-4 u-pagination-v1-4--active g-rounded-50 g-pa-7-14" href="'.$alias.'&limit='.$limit.'&page='.$i.'" data-dt-page-to="1">'.$i.'</a></li>';
			        } else {
			           $pagesNav .='<li class="list-inline-item"><a class="u-pagination-v1__item u-pagination-v1-4 g-rounded-50 g-pa-7-14" href="'.$alias.'&limit='.$limit.'&page='.$i.'" data-dt-page-to="1">'.$i.'</a></li>';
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
			$nextNav = '<li class="list-inline-item"><a class="u-pagination-v1__item u-pagination-v1-4 g-rounded-50 g-pa-7-14" href="'.$alias.'&limit='.$limit.'&page='.$next.'" aria-label="Next">>></a></li>';
			}
			else
			{
			//$next = "<a href='javascript: void(0)' class='pagelink'>Next</a>";
			}

$modx->setPlaceholder('prev',$previousNav);
$modx->setPlaceholder('pages',$pagesNav);
$modx->setPlaceholder('next',$nextNav);

$rowNum = 1;

foreach($assets as $asset) {

$assets_count++;
$assets_list .='<div class="col-md-3 g-mb-30">
<div class="d-flex flex-wrap h-100 g-brd-around g-brd-gray-light-v7 g-rounded-2 g-pa-25">';



$filll_color ='#f2be1c';

if($asset->get('menutitle') =="xls" || $asset->get('menutitle') =="csv" ){
$filll_color ='#5EB302';
}

if($asset->get('menutitle') =="pdf"){
$filll_color ='#E50000';
}
if($asset->get('menutitle') =="docx"){
$filll_color ='#1D75E5';
}
if($asset->get('menutitle') =="pptx"){
$filll_color ='#FF4B00';
}


if ($asset->get('longtitle')) {
	$file_size = human_filesize($asset->get('longtitle'));
}


########################################  DISPLAY DIRECTORIES
if($asset->get('template') =="23"){


$c = $modx->newQuery('modResource',array('parent'=>$asset->get('id')));
$assets_num = $modx->getCount('modResource',$c);
$file_plurial ='';
if($assets_num >"1"){
$file_plurial ='s';
}


$assets_list .='<section class="w-100 align-self-center text-center g-color-darkblue-v2 g-mb-30">
<a href="[[~'.$asset->get('id').']]"><svg width="64px" height="50px" viewbox="0 0 70 54" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
  <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
	<g transform="translate(-1435.000000, -654.000000)" fill-rule="nonzero" fill="#1CC9E4">
	  <g transform="translate(590.000000, 316.000000)">
		<g transform="translate(766.000000, 264.000000)">
		  <polygon points="107.083476 81.2 100.210045 74 79 74 79 128 149 128 149 81.2"></polygon>
		</g>
	  </g>
	</g>
  </g>
</svg></a>
</section>

<footer class="w-100 align-self-end text-center">
	<div class="d-flex align-items-center justify-content-center g-mb-10">
	  <span class="g-line-height-1_2 g-font-size-default g-color-black">'.$asset->get('pagetitle').'</span>
	</div>

	<p class="g-font-weight-300 g-font-size-default g-color-gray-dark-v6 mb-0">'.$assets_num.' file'.$file_plurial.'</p>
  </footer>';

}
else
{


############# IMAGES
if($asset->get('link_attributes') =="1"){

	if($asset->get('description')){
	$file_url = $asset->get('description');
	$download_asset ="";
	}
	else
	{
	$file_url = 'assets/files/'.$asset->get('introtext');
	$download_asset ="download_asset";
	}

$assets_list .='<a href="'.$file_url.'" target="_blank" class="'.$download_asset.'" rel="'.$file_size.'" ><img class="img-fluid g-rounded-2" src="[[pthumb? &input=`assets/files/'.$asset->get('introtext').'` &options=`w=430`]]" alt="'.$asset->get('introtext').'"></a>';
}
else
{

if($asset->get('menutitle') =="zip"){
$assets_list .='<section class="w-100 align-self-center text-center g-color-darkblue-v2 g-mb-30">
	<a href="assets/files/'.$asset->get('introtext').'" target="_blank" class="download_asset" rel="'.$file_size.'" ><svg width="50px" height="64px" viewBox="0 0 58 74" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
  <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
	<g transform="translate(-931.000000, -1170.000000)" fill-rule="nonzero" fill="#BAC9C9">
	  <g transform="translate(590.000000, 316.000000)">
		<g transform="translate(256.000000, 792.000000)">
		  <g transform="translate(85.000000, 62.000000)">
			<path d="M40.0002553,0 L0,0 L0,74 L58,74 L58,17.9894 L40.0002553,0 Z M40.7234043,4.2106 L53.7869787,17.2666667 L40.7234043,17.2666667 L40.7234043,4.2106 Z M2.46808511,71.5333333 L2.46808511,2.46666667 L38.2553191,2.46666667 L38.2553191,19.7333333 L55.5319149,19.7333333 L55.5319149,71.5333333 L2.46808511,71.5333333 Z"></path>
			<path d="M20.2950909,6.83227273 L20.2950909,5.31378788 C20.2950909,4.98 19.9703636,4.70939394 19.5698182,4.70939394 L17.1994545,4.70939394 C16.7989091,4.70939394 16.4741818,4.43878788 16.4741818,4.105 L16.4741818,2.63636364 C16.4741818,2.30257576 16.1494545,2.0319697 15.7489091,2.0319697 L11.9025455,2.0319697 C11.502,2.0319697 11.1772727,2.30257576 11.1772727,2.63636364 L11.1772727,4.15484848 C11.1772727,4.48863636 11.502,4.75924242 11.9025455,4.75924242 L14.2729091,4.75924242 C14.6734545,4.75924242 14.9981818,5.02984848 14.9981818,5.36363636 L14.9981818,6.69666667 C14.9981818,7.03045455 14.6734545,7.30106061 14.2729091,7.30106061 L11.9025455,7.30106061 C11.502,7.30106061 11.1772727,7.57166667 11.1772727,7.90545455 L11.1772727,9.42393939 C11.1772727,9.75772727 11.502,10.0283333 11.9025455,10.0283333 L14.2729091,10.0283333 C14.6734545,10.0283333 14.9981818,10.2989394 14.9981818,10.6327273 L14.9981818,12.0366667 C14.9981818,12.3704545 14.6734545,12.6410606 14.2729091,12.6410606 L11.9025455,12.6410606 C11.502,12.6410606 11.1772727,12.9116667 11.1772727,13.2454545 L11.1772727,14.7639394 C11.1772727,15.0977273 11.502,15.3683333 11.9025455,15.3683333 L15.7490909,15.3683333 C16.1496364,15.3683333 16.4743636,15.0977273 16.4743636,14.7639394 L16.4743636,13.3101515 C16.4743636,12.9763636 16.7990909,12.7057576 17.1996364,12.7057576 L19.57,12.7057576 C19.9705455,12.7057576 20.2952727,12.4351515 20.2952727,12.1013636 L20.2952727,10.5827273 C20.2952727,10.2489394 19.9705455,9.97833333 19.57,9.97833333 L17.1996364,9.97833333 C16.7990909,9.97833333 16.4743636,9.70772727 16.4743636,9.37393939 L16.4743636,8.04090909 C16.4743636,7.70712121 16.7990909,7.43651515 17.1996364,7.43651515 L19.57,7.43651515 C19.9705455,7.43666667 20.2950909,7.16606061 20.2950909,6.83227273 Z"></path>
			<path d="M11.9025455,23.0454545 L12.5983636,23.0454545 C12.9989091,23.0454545 13.3236364,23.3160606 13.3236364,23.6498485 L13.3236364,27.035 C13.3236364,27.3687879 13.6483636,27.6393939 14.0489091,27.6393939 L17.4238182,27.6393939 C17.8243636,27.6393939 18.1490909,27.3687879 18.1490909,27.035 L18.1490909,23.6498485 C18.1490909,23.3160606 18.4738182,23.0454545 18.8743636,23.0454545 L19.5701818,23.0454545 C19.9707273,23.0454545 20.2954545,22.7748485 20.2954545,22.4410606 L20.2954545,17.4716667 C20.2954545,17.1378788 19.9707273,16.8672727 19.5701818,16.8672727 L11.9025455,16.8672727 C11.502,16.8672727 11.1772727,17.1378788 11.1772727,17.4716667 L11.1772727,22.4410606 C11.1772727,22.775 11.502,23.0454545 11.9025455,23.0454545 Z"></path>
		  <rect opacity="0.15" x="0" y="36" width="58" height="27"></rect>
				<path d="M40.0002553,0 L0,0 L0,74 L58,74 L58,17.9894 L40.0002553,0 Z M40.7234043,4.2106 L53.7869787,17.2666667 L40.7234043,17.2666667 L40.7234043,4.2106 Z M2.46808511,71.5333333 L2.46808511,2.46666667 L38.2553191,2.46666667 L38.2553191,19.7333333 L55.5319149,19.7333333 L55.5319149,71.5333333 L2.46808511,71.5333333 Z"
				fill-rule="nonzero"></path>
				<text font-size="14" font-weight="normal" letter-spacing="0.209999993">
				  <tspan x="12.0208985" y="52">.'.$asset->get('menutitle').'</tspan>
				</text>
		  </g>
		</g>
	  </g>
	</g>
  </g>
</svg></a>
  </section>';
}
else
{


if($asset->get('menutitle') =="pdf"){

$image_name = 'assets/pdf-preview/'.$asset->get('introtext').'-thumb.jpg';
$file_url = 'assets/files/'.$asset->get('introtext');


if (!file_exists($image_name)) {

$im = new Imagick();
$im->readimage($file_url.'[0]'); 
$im->setImageFormat('jpeg');
$imgHeight =  $im -> getImageHeight();
$imgWidth = $im -> getImageWidth();
$desiredWidth = 430;

$quoient = $imgWidth/$imgHeight;
$desiredHeight = $desiredImgWidth/$quoient;

//echo"$imgHeight $imgWidth - $desiredHeight ";

$im -> setResolution(300, 300);
$im -> resizeImage($desiredWidth, $desiredHeight,  Imagick::FILTER_POINT, 1);
$im->writeImage($image_name); 
$im->clear(); 
$im->destroy();

}


	
$assets_list .='<a href="'.$file_url.'" target="_blank" class="'.$download_asset.'" rel="'.$file_size.'" ><img class="img-fluid g-rounded-2" src="'.$image_name.'" alt="'.$asset->get('introtext').'"></a>';


}
else
{
$assets_list .='<section class="w-100 align-self-center text-center g-color-darkblue-v2 g-mb-30">
	<a href="assets/files/'.$asset->get('introtext').'" target="_blank" class="download_asset" rel="'.$file_size.'" ><svg width="50px" height="64px" viewbox="0 0 58 74" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
	  <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
		<g transform="translate(-359.000000, -868.000000)" fill="'.$filll_color.'">
		  <g transform="translate(284.000000, 730.000000)">
			<g transform="translate(0.000000, 76.000000)">
			  <g transform="translate(75.000000, 62.000000)">
				<rect opacity="0.15" x="0" y="36" width="58" height="27"></rect>
				<path d="M40.0002553,0 L0,0 L0,74 L58,74 L58,17.9894 L40.0002553,0 Z M40.7234043,4.2106 L53.7869787,17.2666667 L40.7234043,17.2666667 L40.7234043,4.2106 Z M2.46808511,71.5333333 L2.46808511,2.46666667 L38.2553191,2.46666667 L38.2553191,19.7333333 L55.5319149,19.7333333 L55.5319149,71.5333333 L2.46808511,71.5333333 Z"
				fill-rule="nonzero"></path>
				<text font-size="14" font-weight="normal" letter-spacing="0.209999993">
				  <tspan x="12.0208985" y="52">.'.$asset->get('menutitle').'</tspan>
				</text>
			  </g>
			</g>
		  </g>
		</g>
	  </g>
	</svg></a>
  </section>';
  
  }
  
}

}



  $assets_list .='<footer class="w-100 align-self-end text-center">
	<div class="d-flex align-items-center justify-content-center g-mb-10">
	  <span class="g-line-height-1_2 g-font-size-default g-color-black">'.$asset->get('pagetitle').'</span>
	</div>';
if($asset->get('description') ==""){
	$assets_list .='<p class="g-font-weight-300 g-font-size-default g-color-gray-dark-v6 mb-0">'.$file_size.'</p>';
}	

}
	
  $assets_list .='</footer>
</div>
</div>';


}

if($assets_list){
echo $assets_list;
}
else
{
echo'<div class="col-12  g-pb-30" style="text-align:center"><b>No asset found.</b></div>';
}

if($assets_count < "4"){
for ($x = 0; $x < 4 -$assets_count; $x++) {
    echo '<div class="col-md-3 g-mb-30">
<div class="d-flex flex-wrap h-100  g-rounded-2 g-pa-25">

<section class="w-100 align-self-center text-center g-color-darkblue-v2 g-mb-30">
<svg width="64px" height="50px" viewbox="0 0 70 54" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
 
</svg>
</section>

<footer class="w-100 align-self-end text-center">
	<p class="g-font-weight-300 g-font-size-default g-color-gray-dark-v6 mb-0">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</p>
  </footer>
</div>
</div>';
} 

}
?>

</div>          
               
 </div>            


   <nav id="stickyblock-end" class="text-center" aria-label="Page Navigation">         
            <div class="pageNav"></div>
              <ul class="list-inline">
                   
            [[+prev]][[+pages]][[+next]]                 
              </ul>
            </nav>   

<?