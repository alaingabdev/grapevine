<?php
if($_SESSION["memID"]){
  $uid = $_SESSION["memID"];
  }
  else
  {
  $uid =$modx->user->get('id');
  }
  
  include_once(MODX_CORE_PATH.'components/custom/common.inc.php');
  
  echo'[[form_validation_files]]';
  
  $product = $modx->getObject('modResource', $modx->resource->get('id'));
  $options = $product->getTVValue('options');
  $product_image = $product->getTVValue('ProdImage1');
  $product_image_1 = $product->getTVValue('ProdImage2');
  $product_desc = $product->getTVValue('ProdDescription');
  

  if($product_image){
  $product_images[] = $product_image.'||'.$product->get('image_caption') .'test';
  }
  
  if($product_image_1){
  $product_images[] = $product_image_1.'||'.$product->get('image_caption_1') .'test';
  }
  
  if($product_image_2){
  $product_images[] = $product_image_2.'||'.$product->get('image_caption_2');
  }
  
  if($product_image_3){
  $product_images[] = $product_image_3.'||'.$product->get('image_caption_3');
  }
  
  if($product_image_4){
  $product_images[] = $product_image_4.'||'.$product->get('image_caption_4');
  }
  
  if($product_image_5){
  $product_images[] = $product_image_5.'||'.$product->get('image_caption_5');
  }
  
  if($product_image_6){
  $product_images[] = $product_image_6.'||'.$product->get('image_caption_6');
  }
  
  if($product_image_7){
  $product_images[] = $product_image_7.'||'.$product->get('image_caption_7');
  }
  
  if($product_image_8){
  $product_images[] = $product_image_8.'||'.$product->get('image_caption_8');
  }
  
  if($product_image_9){
  $product_images[] = $product_image_9.'||'.$product->get('image_caption_9');
  }
  

  /*

    
   
   echo'<pre>';
    print_r($optionKeys);
    echo'</pre>';
     
  
   echo'<pre>';
    print_r($additional_options);
    echo'</pre>';
   */ 
  
  
  
  ?>
    
  
  <style>
  .old_price {
    text-decoration: line-through;
    }
  .error {
  color:red;
  display:none;
  }
  .prod_options {
  padding:5px 0px 5px 0px;
  }
  
  .product > .images {
      float: left;
      width: 48%;
      margin-bottom: 1.618em;
  }
    </style>
  
  
   <div class="container g-py-50">
          <div class="row">
            <div class="col-lg-7">
              <!-- Carousel -->
  
              <?php
  
  echo'<div id="carouselCus1" class="js-carousel text-center g-mb-20" data-infinite="true" data-lazy-load="progressive" data-arrows-classes="u-arrow-v1 g-absolute-centered--y g-width-50 g-height-50 g-font-size-20 g-bg-white g-color-gray-dark-v5 g-color-primary--hover g-mt-minus-10" data-arrow-left-classes="fa fa-angle-left g-left-0 rounded-right" data-arrow-right-classes="fa fa-angle-right g-right-0 rounded-left" data-nav-for="#carouselCus2">';
  
  foreach($product_images as $product_image){
  $url='';
  //$Image = $doc->getTVValue('Image'.$x);
  //$Caption = $doc->getTVValue('Caption'.$x);
  //$VideoURL = $doc->getTVValue('VideoURL'.$x);
  
  $product_image_array = explode("||",$product_image);
  $Image = $product_image_array[0];

    if($Image){
  
    $size_options = "h=600&w=800";  
    $resizeImage = $modx->runSnippet("pthumb",array('input' => $Image, 'options' => $size_options));
  
    $url = $resizeImage;
  
    echo'<div class="js-slide">
    <a class="js-fancybox d-block g-pos-rel" data-fancybox="images-gallery" data-caption="'.$product_image_array[1].'" data-rel="lightbox-gallery--08-1" href="'.$url.'" title="'.$product_image_array[1].'" data-open-effect="bounceInDown" data-close-effect="bounceOutDown" data-open-speed="1000" data-close-speed="1000"
    data-blur-bg="true">
      <img class="img-fluid w-100 rounded" data-lazy="'.$resizeImage.'" alt="'.$product_image_array[1].'">
    </a>
    </div>';
  
  
    $carousel_thumb .='<div class="js-slide g-px-10">
            <img class="img-fluid g-cursor-pointer rounded" data-lazy="'.$resizeImage.'" alt="'.$product_image_array[1].'">
            </div>';
      
    }
  
  }
  
  
  echo'</div>
  <div id="carouselCus2" class="js-carousel text-center u-carousel-v3 g-mx-minus-10" data-infinite="true" data-center-mode="true" data-lazy-load="progressive" data-slides-show="4" data-is-thumbs="true" data-nav-for="#carouselCus1">';
  
  echo $carousel_thumb;
  echo'</div>';
  
  
  ?>
              <!-- End Carousel -->
            </div>
            [[!commerce.get_product? &product=`[[*products]]` &toPlaceholders=`product_info`]]
            <div class="col-lg-5">
              <div class="g-px-40--lg g-pt-70">
                <!-- Product Info -->
                <div class="g-mb-30">
                  <h1 class="g-font-weight-300 mb-0">[[*pagetitle]]</h1>
                  <p><?php if($skew_num){ echo $skew_num; }?></p>
                </div>
                <!-- End Product Info -->
  
                <!-- Price -->
                <div class="g-mb-30">
                  <h2 class="g-color-gray-dark-v5 g-font-weight-400 g-font-size-12 text-uppercase mb-2">Price</h2>
           
                  <span class="amount" id="optionPrice">[[!+product_info.price_formatted]]</span>
  
                </div>
                <!-- End Price -->
  
                <!-- Accordion -->
                <div id="accordion-01" role="tablist" aria-multiselectable="true">
                  <div id="accordion-01-heading-01" class="g-brd-y g-brd-gray-light-v3 py-3" role="tab">
                    <h5 class="g-font-weight-400 g-font-size-default mb-0">
                      <a class="d-block g-color-gray-dark-v5 g-text-underline--none--hover" href="#accordion-01-body-01" data-toggle="collapse" data-parent="#accordion-01" aria-expanded="false" aria-controls="accordion-01-body-01">Details
                        <span class="float-right g-pos-rel g-top-3 mr-1 fa fa-angle-down"></span></a>
                    </h5>
                  </div>
                  <div id="accordion-01-body-01" class="collapse-" role="tabpanel" aria-labelledby="accordion-01-heading-01">
                    <div class="g-py-10">
                    <?php echo $product_desc; ?>
                    </div>
                  </div>
                </div>
                <!-- End Accordion -->
  <form method="post" action="[[~[[++commerce.cart_resource]]]]" class="add-to-cart">
  <input type="hidden" name="add_to_cart" value="1">
  <input type="hidden" name="link" value="[[*id]]">
  
  <div class="d-flex justify-content-between align-items-center g-brd-bottom g-brd-gray-light-v3 py-3" role="tab">
  
  
  <table class="variations">
    <tbody>
      
      <tr>
      <td>
      <div class="prod_options">
      <select id="choose-variation" class="formDropdown form-control  required" name="product">
            [[!commerce.get_products? 
                &products=`[[*products]]`
                &tpl=`product_as_select`
            ]]
        </select>
      </div>
      <?php
      if($options){
        ?>

<h5 class="g-color-gray-dark-v5 g-font-weight-400 g-font-size-default mb-0">Options</h5>
      <div class="prod_options">
  
      <select id="choose-variation" class="formDropdown form-control  required" name="option">
            [[!commerce.get_products? 
                &products=`[[*options]]`
                &tpl=`product_as_selec_no_price`
                &name=`options`
            ]]
        </select>
        </div>

    <?php
      }
      ?>  
      
      </td>
      </tr>
    </tbody>
  </table>

  <table class="variations">
    <tbody>
      
      <tr>
      <td>
   

            
      </td>
      </tr>
    </tbody>
  </table>

    </div>
    <!-- End Colour -->
  
  
    <!-- Quantity -->
    <div class="d-flex justify-content-between align-items-center g-brd-bottom g-brd-gray-light-v3 py-3 g-mb-30" role="tab">
    <h5 class="g-color-gray-dark-v5 g-font-weight-400 g-font-size-default mb-0">Quantity</h5>
  
    <div class="js-quantity input-group u-quantity-v1 g-width-80 g-brd-primary--focus">
    <input type="number" id="add-quantity" name="quantity" value="1" class="js-result form-control text-center g-font-size-13 rounded-0">

    </div>
    </div>
    <!-- End Quantity -->
  
    <!-- Buttons -->
    <div class="row g-mx-minus-5 g-mb-20">
    <div class="col g-px-5 g-mb-10">
  <?php			 
  
  if($test){
  
    if($inventory && $inventory !="0"){
    echo'<button type="submit" class="single_add_to_cart_button btn btn-block u-btn-primary g-font-size-12 text-uppercase g-py-15 g-px-25" name="ms2_action" value="cart/add">  Add to Cart <i class="align-middle ml-2 icon-finance-100 u-line-icon-pro"></i></button>';
    }
    else
    {
    echo'<span class="soldout">Sold Out</span>';
    }
  
  }
  ?>

<input type="submit" class="single_add_to_cart_button btn btn-block u-btn-primary g-font-size-12 text-uppercase g-py-15 g-px-25" value="Add to Cart">
          
                  </div>
                
                </div>
                <!-- End Buttons -->
  </form>
            
              </div>
            </div>
          </div>
        </div>
        <!-- End Product Description -->
        
        
  
  <?php