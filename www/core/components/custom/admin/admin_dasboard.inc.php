<?php
$path = MODX_CORE_PATH . 'components/custom/';
$result = $modx->addPackage('custom',$path.'model/','modx_cust_');

$c = $modx->newQuery('Extuser');
$all_members = $modx->getCount('Extuser',$c);

$c = $modx->newQuery('modResource',array('template'=>'16'));
$all_products = $modx->getCount('modResource',$c);


$c = $modx->newQuery('modResource',array('parent'=>'34'));
$all_brands = $modx->getCount('modResource',$c);

$c = $modx->newQuery('modResource',array('parent'=>'80'));
$all_news = $modx->getCount('modResource',$c);



$c = $modx->newQuery('modResource',array('template' => '25'));
$all_assets = $modx->getCount('modResource',$c);


 

?>

 <div class="row">
            <div class="col-sm-6 col-lg-6 col-xl-3 g-mb-30">
              <!-- Panel -->
              <div class="card h-100 g-brd-gray-light-v7 g-rounded-3">
               <a href="[[~66]]"> <div class="card-block g-font-weight-300 g-pa-20">
                  <div class="media">
                    <div class="d-flex g-mr-15">
                      <div class="u-header-dropdown-icon-v1 g-pos-rel g-width-60 g-height-60 g-bg-lightblue-v4 g-font-size-18 g-font-size-24--md g-color-white rounded-circle">
                        <i class="hs-admin-id-badge g-absolute-centered"></i>
                      </div>
                    </div>

                    <div class="media-body align-self-center">
                      <div class="d-flex align-items-center g-mb-5">
                        <span class="g-font-size-24 g-line-height-1 g-color-black"><?php echo $all_members; ?></span>
                        <span class="d-flex align-self-center g-font-size-0 g-ml-5 g-ml-10--md">
                    
                    </span>
                      </div>

                      <h6 class="g-font-size-16 g-font-weight-300 g-color-gray-dark-v6 mb-0">Members</h6>
                    </div>
                  </div>
                </div></a>
              </div>
              <!-- End Panel -->
            </div>

            <div class="col-sm-6 col-lg-6 col-xl-3 g-mb-30">
              <!-- Panel -->
              <div class="card h-100 g-brd-gray-light-v7 g-rounded-3">
                <div class="card-block g-font-weight-300 g-pa-20">
                  <div class="media">
                    <div class="d-flex g-mr-15">
                      <div class="u-header-dropdown-icon-v1 g-pos-rel g-width-60 g-height-60 g-bg-teal-v2 g-font-size-18 g-font-size-24--md g-color-white rounded-circle">
                        <i class="hs-admin-list-ol g-absolute-centered"></i>
                      </div>
                    </div>

                    <div class="media-body align-self-center">
                      <div class="d-flex align-items-center g-mb-5">
                        <span class="g-font-size-24 g-line-height-1 g-color-black"><?php echo $all_products; ?></span>
                        <span class="d-flex align-self-center g-font-size-0 g-ml-5 g-ml-10--md">
        
                    </span>
                      </div>

                      <h6 class="g-font-size-16 g-font-weight-300 g-color-gray-dark-v6 mb-0">Products</h6>
                    </div>
                  </div>
                </div>
              </div>
              <!-- End Panel -->
            </div>

 <div class="col-sm-6 col-lg-6 col-xl-3 g-mb-30">
              <!-- Panel -->
              <div class="card h-100 g-brd-gray-light-v7 g-rounded-3">
                <a href="[[~63]]"> <div class="card-block g-font-weight-300 g-pa-20">
                  <div class="media">
                    <div class="d-flex g-mr-15">
                      <div class="u-header-dropdown-icon-v1 g-pos-rel g-width-60 g-height-60 g-bg-darkblue-v2 g-font-size-18 g-font-size-24--md g-color-white rounded-circle">
                        <i class="hs-admin-pencil-alt g-absolute-centered"></i>
                      </div>
                    </div>

                    <div class="media-body align-self-center">
                      <div class="d-flex align-items-center g-mb-5">
                        <span class="g-font-size-24 g-line-height-1 g-color-black"><?php echo $all_news; ?></span>
                        <span class="d-flex align-self-center g-font-size-0 g-ml-5 g-ml-10--md">
        
                    </span>
                      </div>

                      <h6 class="g-font-size-16 g-font-weight-300 g-color-gray-dark-v6 mb-0">News</h6>
                    </div>
                  </div>
                </div></a>
              </div>
              <!-- End Panel -->
            </div>

 <div class="col-sm-6 col-lg-6 col-xl-3 g-mb-30">
              <!-- Panel -->
              <div class="card h-100 g-brd-gray-light-v7 g-rounded-3">
                 <a href="[[~129]]"><div class="card-block g-font-weight-300 g-pa-20">
                  <div class="media">
                    <div class="d-flex g-mr-15">
                      <div class="u-header-dropdown-icon-v1 g-pos-rel g-width-60 g-height-60 g-bg-lightred-v2 g-font-size-18 g-font-size-24--md g-color-white rounded-circle">
                        <i class="hs-admin-folder g-absolute-centered"></i>
                      </div>
                    </div>

                    <div class="media-body align-self-center">
                      <div class="d-flex align-items-center g-mb-5">
                        <span class="g-font-size-24 g-line-height-1 g-color-black"><?php echo $all_assets; ?></span>
                        <span class="d-flex align-self-center g-font-size-0 g-ml-5 g-ml-10--md">
        
                    </span>
                      </div>

                      <h6 class="g-font-size-16 g-font-weight-300 g-color-gray-dark-v6 mb-0">Assets</h6>
                    </div>
                  </div>
                </div></a>
              </div>
              <!-- End Panel -->
            </div>




    </div>        
            
<?