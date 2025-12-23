<?php
$published ='0';
$publish_time ='0';
if($_POST['published'] =="1"){
$published ='1';
$publish_time =time();
}


################################# UPDATE

if($_POST['action'] =="update"){

if($_POST["publishedon"]){
$exp_time_cprArray = explode("/",$_POST["publishedon"]);
$publish_time = mktime(0,0, 0, $exp_time_cprArray[1], $exp_time_cprArray[0],$exp_time_cprArray[2]);
}

$up_doc = $modx->getObject('modResource', $_REQUEST['id']);

if($up_doc){

$up_doc->set('publishedon',$publish_time);
$up_doc->set('published',$published);
$up_doc->set('searchable',$published);

$up_doc->set('content',$_POST['content']);
$up_doc->set('pagetitle',$_POST['pagetitle']);
$up_doc->set('longtitle',$_POST['longtitle']);

$up_doc->set('introtext',$_POST['introtext']);

$up_doc->setTVValue('BlogHeaderImage',$_POST['BlogHeaderImage']);


$up_doc->setTVValue('PDFCallToActionText',$_POST['PDFCallToActionText']);
$up_doc->setTVValue('PDFCallToActionFile',$_POST['PDFCallToActionFile']);


$up_doc->setTVValue('CallToActionText',$_POST['CallToActionText']);
$up_doc->setTVValue('CallToActionURL',$_POST['CallToActionURL']);

$up_doc->setTVValue('WhiteCallToActionText',$_POST['WhiteCallToActionText']);
$up_doc->setTVValue('WhiteCallToActionURL',$_POST['WhiteCallToActionURL']);

for ($x = 1; $x <= 6; $x++) {
$up_doc->getTVValue('VideoURL'.$x,$_POST['VideoURL'.$x]);
$up_doc->setTVValue('Caption'.$x,$_POST['Caption'.$x]);
$up_doc->setTVValue('Image'.$x,$_POST['Image'.$x]);
}

$up_doc->save();

$modx->cacheManager->refresh();

$form_updated ='1';

echo'<script>
$(\'.alert-success\').show();
$(\'#success_message\').html(\'Article updated.\');
setTimeout(function() { $(\'.alert-success\').fadeOut(); }, 5000);
</script>';
}

}


$doc = $modx->getObject('modResource', $_REQUEST['id']);

if($doc){
$docID = $_REQUEST['id'];
$BlogHeaderImage = $doc->getTVValue('BlogHeaderImage');

$pagetitle = $doc->get('pagetitle');
$longtitle = $doc->get('longtitle');
$content = $doc->get('content');
$published = $doc->get('published');
$introtext = $doc->get('introtext');
$alias = $doc->get('alias');
$publishedon =  strtotime($doc->get('publishedon'));


$PDFCallToActionText = $doc->getTVValue('PDFCallToActionText');
$PDFCallToActionFile = $doc->getTVValue('PDFCallToActionFile');

$CallToActionText = $doc->getTVValue('CallToActionText');
$CallToActionURL = $doc->getTVValue('CallToActionURL');

$WhiteCallToActionText = $doc->getTVValue('WhiteCallToActionText');
$WhiteCallToActionURL = $doc->getTVValue('WhiteCallToActionURL');

$store_directory = 'news/'.$store_directory;

$preview_link = 'news/'.$alias.'.html';
?>


<script src='assets/admin-templates/tinymce/tinymce.min.js'></script>

<style>
[aria-labelledby] {
    opacity: 1;
}

</style>
<script>

tinymce.init({
  selector: '.texteditor',
  height: 300,
  menubar: false,
  plugins: [
    'advlist autolink lists link image charmap print preview anchor textcolor',
    'searchreplace visualblocks code fullscreen',
    ' media table contextmenu paste code help wordcount'
  ],
  toolbar: 'insert | undo redo |  formatselect | bold italic underline | alignleft aligncenter alignright alignjustify  | removeformat | help'
});


tinymce.init({
  selector: '.smalleditor',
  menubar: false,
  plugins: [
    'advlist autolink lists link image charmap print preview anchor textcolor',
    'searchreplace visualblocks code fullscreen',
    ' media table contextmenu paste code help wordcount'
  ],
  toolbar: 'insert | undo redo |  formatselect | bold italic underline  | alignleft aligncenter alignright alignjustify  | removeformat | help'
});


 function showAndDismissAlert(type, message) {
    var htmlAlert = '<div class="alert alert-' + type + '">' + message + '</div>';


 //showAndDismissAlert('success', 'Saved Successfully!');
//showAndDismissAlert('danger', 'Error Encountered');
 //showAndDismissAlert('info', 'Message Received');
    
    
    // Prepend so that alert is on top, could also append if we want new alerts to show below instead of on top.
    $(".alert-messages").prepend(htmlAlert);

    // Since we are prepending, take the first alert and tell it to fade in and then fade out.
    // Note: if we were appending, then should use last() instead of first()
    $(".alert-messages .alert").first().hide().fadeIn(200).delay(2000).fadeOut(1000, function () { $(this).remove(); });
}





function open_popup(url)
{
        var w = 880;
        var h = 570;
        var l = Math.floor((screen.width-w)/2);
        var t = Math.floor((screen.height-h)/2);
        var win = window.open(url, 'ResponsiveFilemanager', "scrollbars=1,width=" + w + ",height=" + h + ",top=" + t + ",left=" + l).focus();
}

function imageBrowser(page){


//$('.modal-title').html('Help');
var filemanager_url ='<iframe width="765" height="550" src="'+page+'" frameborder="0" style="overflow: scroll; overflow-x: hidden; overflow-y: scroll; "></iframe>';
$('.modal-body').html(filemanager_url);
$('#myModal').modal({show:true});

    return false;
}

function responsive_filemanager_callback(field_id){

	var url=jQuery('#'+field_id).val();
	
	var url_image = url.substring('https://irrigeargrapevine.com.au/'.length);
	var url_short = url.substring('https://irrigeargrapevine.com.au/assets/images/'.length);
	
	jQuery('#'+field_id).val(url_short);
	
	jQuery('#'+field_id+'_img').html('<img src="'+url_image+'" style="max-width:250px">');

	//alert('update '+field_id+" with "+url);
	//your code
}



   
</script>

<div class="h-100 g-brd-around g-brd-gray-light-v7 g-rounded-4 g-pa-15 g-pa-20--md">
                  <form class="js-validate" method="post" >
                  <input type="hidden" name="id" value="<?php echo $_REQUEST['id']; ?>" />
                      <input type="hidden" name="action" value="<?php echo $action; ?>" />
                    <header>
                      <h2 class="text-uppercase g-font-size-12 g-font-size-default--md g-color-black mb-0">[[*pagetitle]] <?php if($docID){ echo'<a href="'.$preview_link.'" target="_blank" style="font-size:10px">Preview Page</a>';} ?></h2>
                    </header>

                    <hr class="d-flex g-brd-gray-light-v7 g-my-15 g-my-30--md">



<div class="row g-mb-20">
  <div class="col-md-3 align-self-center g-mb-5 g-mb-0--md">
	<label class="mb-0" >Date</label>
  </div>

  <div class="col-md-9 align-self-center">
	<div class="form-group g-pos-rel mb-0">

 <div id="datepickerWrapper" class="u-datepicker-right u-datepicker--v3 g-pos-rel w-100 g-cursor-pointer g-brd-around g-brd-gray-light-v7 g-rounded-4">
                  <input id="publishedon" name="publishedon" class="js-range-datepicker g-bg-transparent g-font-size-12 g-font-size-default--md g-color-gray-dark-v6 g-pr-80 g-pl-15 g-py-9" type="text" required="required" placeholder="Select Date" data-rp-wrapper="#datepickerWrapper" data-rp-date-format="d/m/Y" value="<?php echo date('d/m/Y',$publishedon) ?>">
                  <div class="d-flex align-items-center g-absolute-centered--y g-right-0 g-color-gray-light-v6 g-color-lightblue-v9--sibling-opened g-mr-15">
                    <i class="hs-admin-calendar g-font-size-18 g-mr-10"></i>
                    <i class="hs-admin-angle-down"></i>
                  </div>
                </div>
	</div>
  </div>
</div>          


            
<div class="row g-mb-20">
  <div class="col-md-3 align-self-center g-mb-5 g-mb-0--md">
	<label class="mb-0" >Title</label>
  </div>

  <div class="col-md-9 align-self-center">
	<div class="form-group g-pos-rel mb-0">

	  <input id="pagetitle" name="pagetitle" class="form-control form-control-md   g-rounded-4 g-px-20 g-py-12" type="text" value="<?php echo $pagetitle; ?>" required="required" data-msg="Location name"
	  data-error-class="u-has-error-v3" data-success-class="has-success" aria-required="true">
	</div>
  </div>
</div>
                    
<div class="row g-mb-20">
  <div class="col-md-3 align-self-center g-mb-5 g-mb-0--md">
	<label class="mb-0" >Sub Title</label>
  </div>

  <div class="col-md-9 align-self-center">
	<div class="form-group g-pos-rel mb-0">

	  <input id="longtitle" name="longtitle" class="form-control form-control-md   g-rounded-4 g-px-20 g-py-12" type="text" value="<?php echo $longtitle; ?>" required="required" data-msg="Location name"
	  data-error-class="u-has-error-v3" data-success-class="has-success" aria-required="true">
	</div>
  </div>
</div>

<div class="row g-mb-20">
  <div class="col-md-3  g-mb-5 g-mb-0--md">
	<label class="mb-0" >Blog Image<br /><span style="font-size:12px"><i>800px Width Minimum</i></span></label>
  </div>

  <div class="col-md-9 align-self-center">
	<div class="form-group g-pos-rel mb-0">
<?php
if($BlogHeaderImage){
echo'<div id="BlogHeaderImage_img"><img style="max-width:250px" src="'.$BlogHeaderImage.'" /></div>';
}
else
{
echo'<div id="BlogHeaderImage_img"></div>';
}

echo'<input  class="form-control" type="text" type="text" style="width:300px;display: inline-block;" id="BlogHeaderImage" name="BlogHeaderImage"  value="'.str_replace('assets/images/','',$BlogHeaderImage).'">
<a href="#" onclick="imageBrowser(\'assets/filemanager/dialog.php?type=1&field_id=BlogHeaderImage&relative_url=0&fldr='.$store_directory.'\');return false;"	 class="btn btn-sm   u-btn-lightblue-v3 g-font-size-default--sm" >Select</a> ';
?>
	</div>
  </div>
</div>


                
<div class="row g-mb-20">
  <div class="col-md-3  g-mb-5 g-mb-0--md">
	<label class="mb-0" >Intro Text</label>
  </div>

  <div class="col-md-9 align-self-center">
	<div class="form-group g-pos-rel mb-0">
		<textarea id="introtext" required="required" name="introtext" class="form-control form-control-md  g-rounded-4 g-px-20 g-py-12" rows="5" style="white-space: pre;"><?php echo $introtext; ?></textarea>
	</div>
  </div>
</div>




<div class="row g-mb-20">
  <div class="col-md-3  g-mb-5 g-mb-0--md">
	<label class="mb-0" >Text</label>
  </div>

  <div class="col-md-9 align-self-center">
	<div class="form-group g-pos-rel mb-0">
		<textarea id="content" name="content" class="texteditor form-control form-control-md  g-rounded-4 g-px-20 g-py-12" rows="5"><?php echo $content; ?></textarea>
	</div>
  </div>
</div>
                    

<header>
  <h2 class="text-uppercase g-font-size-12 g-font-size-default--md g-color-black mb-0">Buttons</h2>
</header>

<hr class="d-flex g-brd-gray-light-v7 g-my-15 g-my-30--md">


<div class="row g-mb-20">
  <div class="col-md-3 align-self-center g-mb-5 g-mb-0--md">
	<label class="mb-0" >PDF Button Text</label>
  </div>

  <div class="col-md-9 align-self-center">
	<div class="form-group g-pos-rel mb-0">

	  <input id="PDFCallToActionText" name="PDFCallToActionText" class="form-control form-control-md   g-rounded-4 g-px-20 g-py-12" type="text" value="<?php echo $PDFCallToActionText; ?>" >
	</div>
  </div>
</div>



<div class="row g-mb-20">
  <div class="col-md-3  g-mb-5 g-mb-0--md">
	<label class="mb-0" >PDF File</label>
  </div>

  <div class="col-md-9 align-self-center">
	<div class="form-group g-pos-rel mb-0">
<?php

echo'<input  class="form-control" type="text" type="text" style="width:300px;display: inline-block;" id="PDFCallToActionFile" name="PDFCallToActionFile"  value="'.str_replace('assets/images/','',$PDFCallToActionFile).'">
<a href="#" onclick="imageBrowser(\'assets/filemanager/dialog.php?type=2&field_id=PDFCallToActionFile&relative_url=0&fldr='.$store_directory.'\');return false;"	 class="btn btn-sm   u-btn-lightblue-v3 g-font-size-default--sm" >Select</a> ';
?>
	</div>
  </div>
</div>



<div class="row g-mb-20">
  <div class="col-md-3 align-self-center g-mb-5 g-mb-0--md">
	<label class="mb-0" >White Button Text</label>
  </div>

  <div class="col-md-9 align-self-center">
	<div class="form-group g-pos-rel mb-0">

	  <input id="WhiteCallToActionText" name="WhiteCallToActionText" class="form-control form-control-md   g-rounded-4 g-px-20 g-py-12" type="text" value="<?php echo $WhiteCallToActionText; ?>" >
	</div>
  </div>
</div>


<div class="row g-mb-20">
  <div class="col-md-3 align-self-center g-mb-5 g-mb-0--md">
	<label class="mb-0" >White Button URL</label>
  </div>

  <div class="col-md-9 align-self-center">
	<div class="form-group g-pos-rel mb-0">

	  <input id="WhiteCallToActionURL" name="WhiteCallToActionURL" class="form-control form-control-md   g-rounded-4 g-px-20 g-py-12" type="text" value="<?php echo $WhiteCallToActionURL; ?>" >
	</div>
  </div>
</div>

<div class="row g-mb-20">
  <div class="col-md-3  g-mb-5 g-mb-0--md">
	<label class="mb-0" >Green Store Profile Button Text</label>
  </div>

  <div class="col-md-9 align-self-center">
	<div class="form-group g-pos-rel mb-0">
		 <input id="CallToActionText" name="CallToActionText" class="form-control form-control-md   g-rounded-4 g-px-20 g-py-12" type="text" value="<?php echo $CallToActionText; ?>" >
	</div>
  </div>
</div>                    


<div class="row g-mb-20">
  <div class="col-md-3  g-mb-5 g-mb-0--md">
	<label class="mb-0" >Green Button URL</label>
  </div>

  <div class="col-md-9 align-self-center">
	<div class="form-group g-pos-rel mb-0">
		 <input id="CallToActionURL" name="CallToActionURL" class="form-control form-control-md   g-rounded-4 g-px-20 g-py-12" type="text" value="<?php echo $CallToActionURL; ?>" >
	</div>
  </div>
</div>                    


<header>
  <h2 class="text-uppercase g-font-size-12 g-font-size-default--md g-color-black mb-0">Technical Data</h2>
</header>

<hr class="d-flex g-brd-gray-light-v7 g-my-15 g-my-30--md">
	

<?php

for ($x = 1; $x <= 6; $x++) {

$url='';

if($doc){
$Image = $doc->getTVValue('Image'.$x);
$Caption = $doc->getTVValue('Caption'.$x);
$VideoURL = $doc->getTVValue('VideoURL'.$x);
}

echo'<div class="row g-mb-20">
  <div class="col-md-3 align-self-center g-mb-5 g-mb-0--md">
	<label class="mb-0" >Caption '.$x.'</label>
  </div>

  <div class="col-md-9 align-self-center">
	<div class="form-group g-pos-rel mb-0">

	  <input id="Caption'.$x.'" name="Caption'.$x.'" class="form-control form-control-md   g-rounded-4 g-px-20 g-py-12" type="text" value="'.$Caption.'" >
	</div>
  </div>
</div>';



echo'<div class="row g-mb-20">
  <div class="col-md-3  g-mb-5 g-mb-0--md">
	<label class="mb-0" >Image '.$x.'<br /><span style="font-size:12px"><i>800px Width Minimum</i></span></label>
  </div>

  <div class="col-md-9 align-self-center">
	<div class="form-group g-pos-rel mb-0">';

if($Image){
echo'<div id="Image'.$x.'_img"><img style="max-width:250px" src="'.$Image.'" /></div>';
}
else
{
echo'<div id="Image'.$x.'_img"></div>';
}

echo'<input  class="form-control" type="text" type="text" style="width:300px;display: inline-block;" id="Image'.$x.'" name="Image'.$x.'"  value="'.str_replace('assets/images/','',$Image).'">
<a href="#" onclick="imageBrowser(\'assets/filemanager/dialog.php?type=1&field_id=Image'.$x.'&relative_url=0&fldr='.$store_directory.'\');return false;"	 class="btn btn-sm   u-btn-lightblue-v3 g-font-size-default--sm" >Select</a> ';

	echo'</div>
  </div>
</div>';

                    
}
?>


                    
  
                    <div class="row g-mb-20">
                      <div class="col-md-3 align-self-center g-mb-5 g-mb-0--md">
                      
                      

                        
                        <label class="mb-0" for="#lastName"></label>
                      </div>

                      <div class="col-md-9 align-self-center">
                      <div class="form-group g-mb-10">
                        <label class="u-check g-pl-25">
                          <input class="g-hidden-xs-up g-pos-abs g-top-0 g-left-0" name="published" type="checkbox" value="1" <?php if($published =="1"){ echo'checked'; } ?> >
                          <div class="u-check-icon-checkbox-v4 g-absolute-centered--y g-left-0">
                            <i class="fa" data-check-icon="&#xf00c"></i>
                          </div>
                         Active
                        </label>
                      </div>
                      </div>
                    </div>            

                    <div>
                      <button class="btn btn-md btn-xl--md u-btn-lightblue-v3 g-width-160--md g-font-size-12 g-font-size-default--md g-mb-10" type="submit">Save Changes</button>
                   <!--   <button class="btn btn-md btn-xl--md u-btn-outline-gray-dark-v6 g-font-size-12 g-font-size-default--md g-mr-10 g-mb-10" type="reset">Cancel</button> -->
                    </div>
                  </form>
                </div>



<div class="modal fade bd-example-modal-lg" tabindex="-1" id="myModal" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
    
     <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Locations Images Manager</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>     
    <div class="modal-body" ></div>
    </div>
  </div>
</div>            

<?php

}
else
{
echo'<script>
$(\'.alert-danger\').show();
$(\'#danger_message\').html(\'Store Document Missing\');
</script>';
}