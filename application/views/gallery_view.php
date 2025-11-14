<?php $this->load->view('common/header'); ?>
    <section id="background" class="inn-page-bg">
        <div class="container">
            <div class="row">
                <div class="inn-pag-ban">
                    <h2>Gallery</h2>
                    <a href="<?php echo base_url();?>home">Home</a><span> > Gallery</span>
                    <div class="sec-title colored" style="padding-top: 15px">
                      <span class="decor"><span class="inner"></span></span>
                    </div>
                 </div>
            </div>
        </div>
    </section>
        
    
      <section class="com-padd com-padd-redu-bot1 pad-bot-red-40 pb-0 pt-75">
          <div class="container">
              <div class="row">
                  <div class="com-title" style="margin-bottom: 30px" id="ld-gallery">
                      <h2><span class="style-left"></span>Gallery<span class="style-right"></span></h2>
                  </div>
                  <?php  if(!empty($galleryImages))
                    {?>
                  <div class="home-list-pop list-spac">
                    <div class="col-md-12">
                      <div class="clearfix">
                          <div id="js-filters-lightbox-gallery2" class="cbp-l-filters-button cbp-l-filters-left">
                              <div data-filter="*" onclick="checkallfilter()"  class="cbp-filter-item-active cbp-filter-item">All</div>
                              <input type="hidden" id="allfilter" value="All">
                              <?php
                             foreach ($gallerycategories as $albumdata)
                             { ?>
                                 <div data-filter=".<?php echo $albumdata['GalleryCategoriesId'];?>" onclick="checkfilter()"  class="cbp-filter-item"><?php echo $albumdata['CategoryName'];?></div>
                                 <input type="hidden" id="filter" value="<?php echo $albumdata['CategoryName'];?>">
                             <?php
                             }
                             ?>
                          </div>
                      </div>
                      <div id="js-grid-lightbox-gallery-home" class="cbp ">
                          <?php
                          foreach ($galleryImages as $value){                                  
                            if($value['Description'] !=''){
                              $string = $value['GalleryName'].' - '.$value['Description'];
                            }else{
                              $string = $value['GalleryName'];
                            }
                            if (strlen($string) > 70){
                              $stringCut = substr($string, 0, 70);
                              $string = substr($stringCut, 0, strrpos($stringCut, ' '));
                            } ?>
                            <div class="cbp-item web-design <?php echo $value['GalleryCategoriesId']?>">
                               <a href="<?php echo base_url();?>admin/uploads/gallery/<?php if(!empty($value['Images'])){ echo $value['Images'];} ?>" class="cbp-caption cbp-lightbox" data-title="<?php echo $string;?>" rel="nofollow">
                                   <div class="cbp-caption-defaultWrap">
                                       <img src="<?php echo base_url();?>admin/uploads/gallery/<?php if(!empty($value['Images'])){ echo $value['Images'];} ?>" alt="<?php echo $value['Images'];?>">
                                   </div>
                                   <div class="cbp-caption-activeWrap">
                                       <div class="cbp-l-caption-alignLeft">
                                           <div class="cbp-l-caption-body">                                                    
                                               <div class="cbp-l-caption-title"><?php echo $string;?></div>
                                           </div>
                                       </div>
                                   </div>
                               </a>
                            </div>
                            <?php
                          } ?>
                      </div>
                    </div>
                  </div>

                  <?php
                  }
                  ?>
              </div>
          </div>
      </section>
<!--FOOTER SECTION-->
<?php $this->load->view('common/footer'); ?>
<script type="text/javascript">
    (function($, window, document, undefined) {
        'use strict';

        // init cubeportfolio
        $('#js-grid-lightbox-gallery-golbal').cubeportfolio({
            filters: '#js-filters-lightbox-gallery1, #js-filters-lightbox-gallery2',
            loadMore: '#js-loadMore-lightbox-gallery-global',
            loadMoreAction: 'click',
            layoutMode: 'grid',
            mediaQueries: [{
                width: 1500,
                cols: 4,
            }, {
                width: 1100,
                cols: 3,
            }, {
                width: 800,
                cols: 3,
            }, {
                width: 480,
                cols: 2,
                options: {
                    caption: '',
                }
            }],
            defaultFilter: '*',
            animationType: 'flipOutDelay',
            gapHorizontal: 10,
            gapVertical: 10,
            gridAdjustment: 'responsive',
            caption: 'overlayBottomAlong',
            displayType: 'sequentially',
            displayTypeSpeed: 100,

            // lightbox
            lightboxDelegate: '.cbp-lightbox',
            lightboxGallery: true,
            lightboxTitleSrc: 'data-title',
            lightboxCounter: '<div class="cbp-popup-lightbox-counter">{{current}} of {{total}}</div>',

            // singlePageInline
            singlePageInlineDelegate: '.cbp-singlePageInline',
            singlePageInlinePosition: 'below',
            singlePageInlineInFocus: true,
            singlePageInlineCallback: function(url, element) {
                // to update singlePageInline content use the following method: this.updateSinglePageInline(yourContent)
                var t = this;
                $.ajax({
                        url: '<?php echo base_url();?>home/fetch_album_images',
                        type: 'POST',
                        data:
                        {
                            album_id:url
                        },
                        timeout: 30000
                    })
                    .done(function(result) {

                        t.updateSinglePageInline(result);

                    })
                    .fail(function() {
                        t.updateSinglePageInline('AJAX Error! Please refresh the page!');
                    });
            },
        });
    })(jQuery, window, document);
</script>