<?php
include_once(MODX_CORE_PATH.'components/custom/common.inc.php');
$docID=$modx->resource->get('id');


function clean_phone($num){
    $num = preg_replace('/[^0-9]/', '', $num);

    $len = strlen($num);
    if (substr($num,0,1)=='0'){
        $num = substr($num,1,$len - 1);
    }
    return '61'.$num;
}



if($_POST){

if(!$_POST['email_list']){
echo'<script>
$(\'.alert-danger\').show();
$(\'#danger_message\').html(\'Select member(s).\');
setTimeout(function() { $(\'.alert-danger\').fadeOut(); }, 5000);
</script>';
}


}



if($_POST['email_list']){

foreach ($_POST['email_list'] as $value)
{
  //  echo $value;
}
}

if($_POST['sms_text'] && $_POST['email_list']){


$message = $_POST['email_text'];
$subject = $_POST['subject'];


foreach ($_POST['email_list'] as $value){

$memberData = $modx->getObject('Extuser',array('internalKey'=>$value));


$message = str_replace('[+first_name]',ucfirst($memberData->get('firstname')),$_POST['sms_text']);
$message = str_replace('[+last_name]',ucfirst($memberData->get('lastname')),$message);


//$sms_number_list .= '\"'.clean_phone($memberData->get('cell')).'\"';
$sms_number_list[] = clean_phone($memberData->get('cell'));
}

$to="[\"61448654993\"]";
//echo $to."<br />";
//echo $sms_number_list_2."<br />";


$to = json_encode($sms_number_list);

//echo'-'. $sms_number_list_2;

$from ="61438695170";
//$to='['.$sms_number_list.']';
//echo $to."<br />";

//$to='["61448654993","61418421788"]';



$authToken="461RAjs9w9WH24mmnNf_VwP63zxfAhIQNCeW657bm9WsevnW.lxq5uPgak36gqJ5htaUAXtTebCw";


$ch = curl_init();
 
curl_setopt($ch, CURLOPT_URL,            "https://api.clickatell.com/rest/message");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_POST,           1);
curl_setopt($ch, CURLOPT_POSTFIELDS,     "{\"from\":$from,\"text\":\"$message\",\"to\":$to}");
curl_setopt($ch, CURLOPT_HTTPHEADER,     array(
    "X-Version: 1",
    "Content-Type: application/json",
    "Accept: application/json",
    "Authorization: Bearer $authToken"
));
  
$result = curl_exec ($ch);

/*
echo'<pre>';
print_r($result);
echo'</pre>';
*/


$emails_sent ='1';


echo'<script>
$(\'.alert-success\').show();
$(\'#success_message\').html(\'SMS Sent.\');
setTimeout(function() { $(\'.alert-success\').fadeOut(); }, 5000);
</script>';



}
	
if(!$emails_sent){

?>

<div class="h-100 g-brd-around g-brd-gray-light-v7 g-rounded-4 g-pa-15 g-pa-20--md">
                  <form class="js-validate" method="post" >
                  <input type="hidden" name="id" value="<?php echo $_REQUEST['id']; ?>" />
                      <input type="hidden" name="action" value="<?php echo $action; ?>" />
                    <header>
                      <h2 class="text-uppercase g-font-size-12 g-font-size-default--md g-color-black mb-0">[[*pagetitle]]</h2>
                    </header>

                    <hr class="d-flex g-brd-gray-light-v7 g-my-15 g-my-30--md">


        

            

<div class="row g-mb-20">
  <div class="col-md-3  g-mb-5 g-mb-0--md">
	<label class="mb-0" >Text <div>Tags available:<br /> &#91+first_name] &#91+last_name]</div></label>
  </div>

  <div class="col-md-9 align-self-center">
	<div class="form-group g-pos-rel mb-0">
		<textarea id="sms_text" name="sms_text" class=" form-control form-control-md  g-rounded-4 g-px-20 g-py-12" required="required" rows="5"><?php echo $_POST['sms_text']; ?></textarea>
	</div>
  </div>
</div>



          


            <div class="media-md align-items-center g-mb-30">
              <div class="d-flex g-mb-15 g-mb-0--md">       
              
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



<tr>
<td class="js-select text-left g-first-child">
	<label class="form-check-inline u-check g-pl-45 mb-0 mr-0">
	  <input id="select_all"  class="g-hidden-xs-up g-pos-abs g-top-0 g-left-0" type="checkbox">
	  <div class="u-check-icon-checkbox-v6 g-absolute-centered--y g-left-0 g-bg-lightblue-v3--checked g-brd-lightblue-v3--checked">
		<i class="fa" data-check-icon="&#xf00c"></i>
	  </div>
	 Select All
	</label>
  </td>

  <td></td>
  <td>
  </td>
</tr>

<?php





if ($_REQUEST['limit']) {
	$limit = $_REQUEST['limit'];
} else {
	$limit = '200';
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



$state_array = getState();


foreach($state_array as $k => $s){

$c = $modx->newQuery('Extuser');
$sort_by ='lastname';
$c->where(array('user_type:!=' => 'A','state'=>$k,'cell:!='=>''));
if($_GET['search']){
	$c->where(array(
		'firstname:LIKE' => '%'.$_GET['search'].'%',
		'OR:lastname:LIKE' => '%'.$_GET['search'].'%',
		'OR:email:LIKE' => '%'.$_GET['search'].'%',
	));
}

$all_results = $modx->getCount('Extuser',$c);

$c->limit($limit,$offset); 
$c->sortby($sort_by,'DESC');
$members = $modx->getCollection('Extuser',$c); 


$total_results = $all_results;

// Figure out the total number of pages. Always round up using ceil()
$total_pages = ceil($total_results / $limit);

$alias = "[[~".$docID."]]?$query";

$startCount = $limit  * $page - ( $limit-1) ;



if($members){
echo'<tr>

<td class="js-select text-center g-first-child" colspan="3" >

	  <b>'.$s.'</b>
  </td>

</tr>';


}


foreach($members as $member) {

$reminder = $rowNum % 2;
$editID = "23";


echo'<tr>

<td class="js-select text-left g-first-child">
	<label class="form-check-inline u-check g-pl-45 mb-0 mr-0">
	  <input class="g-hidden-xs-up g-pos-abs g-top-0 g-left-0" type="checkbox" name="email_list[]" value="'.$member->get('internalKey').'">
	  <div class="u-check-icon-checkbox-v6 g-absolute-centered--y g-left-0 g-bg-lightblue-v3--checked g-brd-lightblue-v3--checked">
		<i class="fa" data-check-icon="&#xf00c"></i>
	  </div>
	  '.$member->get('lastname').' '.$member->get('firstname').'
	</label>
  </td>

  <td>'.$member->get('cell').'</td>

  <td>
<a class="js-edit u-link-v5 g-color-gray-light-v6 g-color-lightblue-v3--hover" href="[[~67]]?id='.$member->get('internalKey').'">
	<i class="hs-admin-pencil"></i>
  </a>


  

  </td>
</tr>';



$rowNum++;
}

}
?>


                  </tbody>
                </table>
              </div>
              
                           
<div>
<br />
 <button class="btn btn-md btn-xl--md u-btn-lightblue-v3 g-width-160--md g-font-size-12 g-font-size-default--md g-mb-10" type="submit">Send SMS</button>
  <!--  <button class="btn btn-md btn-xl--md u-btn-outline-gray-dark-v6 g-font-size-12 g-font-size-default--md g-mr-10 g-mb-10" type="reset">Cancel</button> -->
</div>


            </div>
</form>

[[$alertModal]]
    
<?php
}