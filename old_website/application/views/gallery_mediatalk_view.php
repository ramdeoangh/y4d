<?php $this->load->view('common/header'); ?>
  <section class="inn-page-bg" id="background">
      <div class="container">
          <div class="row">
              <div class="inn-pag-ban">
                  <h2>Gallery</h2>
               </div>
          </div>
      </div>
  </section>

        <?php  if(!empty($album_coverimage))
          {?>
          <section class="com-padd com-padd-redu-bot1 pad-bot-red-40 pb-0 pt-75">
              <div class="container" style="padding:0 30px;">
                  <div class="row">
                      <div class="com-title" style="margin-bottom: 30px">
                          <h2><span class="style-left"></span>Gallery<span class="style-right"></span></h2>
                      </div>
                      <div class="home-list-pop">
                        <div class="col-md-12">
                      <div class="clearfix">

                          <div id="js-filters-lightbox-gallery2" class="cbp-l-filters-button cbp-l-filters-left">
                          <div data-filter="*" onclick="checkallfilter()"  class="cbp-filter-item-active cbp-filter-item">All</div>
                              <div data-filter=".gallery" onclick="checkallfilter()"  class="cbp-filter-item-active cbp-filter-item">Gallery</div>
                              <input type="hidden" id="allfilter"  value="1">
                              <div data-filter=".media" onclick="checkfilter()"  class="cbp-filter-item">MediaTalk</div>
                              <input type="hidden" id="filter" value="2">
                            
                            
                          </div>
                      </div>
                      <div id="js-grid-lightbox-gallery-golbal" class="cbp">
                          <?php
                          foreach ($album_coverimage as $value) 
                          {
                              ?>
                              <div class="cbp-item web-design gallery">
                              <a href="<?php echo "gallery-".$value['albumId'];?>" class="cbp-caption cbp-singlePageInline" data-title="World Clock<br>by Paul Flavius Nechita" rel="nofollow">
                                  <div class="cbp-caption-defaultWrap">
                                     <img src="<?php echo base_url();?>uploads/gallery/mediumsize/<?php if(!empty($value['image'])){ echo $value['image'];} ?>" alt="<?php echo $value['image'];?>">
                                  </div>
                                  <div class="cbp-caption-activeWrap">
                                      <div class="cbp-l-caption-alignLeft">
                                          <div class="cbp-l-caption-body">
                                              <div class="cbp-l-caption-title"><?php echo $value['category'];?></div>
                                          </div>
                                      </div>
                                  </div>
                              </a>
                          </div>
                          <?php
                          }
                          ?>

                          <?php
                          foreach ($media as $value) 
                              {
                               if($value['image'] != "")
                                {
                              ?>
                              <div class="cbp-item web-design media">
                                 <a href="<?php echo "media-".$value['id']?>" class="cbp-caption cbp-singlePageInline" data-title="" rel="nofollow">
                                     <div class="cbp-caption-defaultWrap">
                                       <img src="<?php echo base_url();?>uploads/MediatalkImage/mediumsize/<?php if(!empty($value['image'])){ echo $value['image'];} ?>" alt="<?php echo $value['image'];?>">
                                     </div>
                                 </a>
                             </div>
                          <?php
                          }
                         
                      }
                          ?>
                              <?php
                              foreach ($media as $value) 
                                  {
                                   if(isset($value['video']) && $value['video'] != "")
                                     {
                                      if(!file_exists(FCPATH.'uploads/MediatalkImage/'.$value['link']))

                                      {
                                           $str = $value['link'];
                                         if (strpos($str, 'facebook') !== false) 
                                         {
                                          ?>

                                           <div class="cbp-item web-design media">
                                              <a href="<?php echo "media-".$value['id']?>" class="cbp-caption cbp-singlePageInline" data-title="" rel="nofollow">
                                                  <div class="cbp-caption-defaultWrap">
                                                    <iframe 
                                                     src="https://www.facebook.com/plugins/video.php?href=<?php echo $value['link'];?>" width="370" height="200" style="border:none;overflow:hidden" 
                                                     scrolling="no" frameborder="0" allowTransparency="true" allowFullScreen="true"
                                                   ></iframe>
                                                  </div>
                                              </a>
                                          </div>
                                    
                                      <?php
                                        }
                                        else
                                        {
                                          $link =  str_replace("/watch?v=","/embed/",$value['link']);
                                          ?>
                                           <div class="cbp-item web-design media">
                                              <a href="<?php echo "media-".$value['id']?>" class="cbp-caption cbp-singlePageInline" data-title="" rel="nofollow">
                                                  <div class="cbp-caption-defaultWrap">
                                                    <iframe width="370" height="200" src="<?php echo $link ;?>" frameborder="0" allowfullscreen></iframe>
                                                  </div>
                                              </a>
                                          </div>

                                          <?php
                                        }
                                      }
                                      else
                                      {
                                        ?>
                                         <div class="cbp-item web-design media">
                                            <a href="<?php echo "media-".$value['id']?>" class="cbp-caption cbp-singlePageInline" data-title="" rel="nofollow">
                                                <div class="cbp-caption-defaultWrap">
                                                 <video width="350" height="190" controls src="<?php echo base_url()?>uploads/MediatalkImage/<?php echo $value['link'];?>" > </video>
                                                </div>
                                            </a>
                                        </div>
                                        <?php
                                      }
                                  }
                             
                                }
                              ?>
                      </div>
                      <div id="js-loadMore-lightbox-gallery-global" class="cbp-l-loadMore-button" style="margin-bottom:30px;">
                          <a href="<?php echo base_url();?>home/loadmore_globalgallery" class="cbp-l-loadMore-link" rel="nofollow">
                              <span class="cbp-l-loadMore-defaultText">LOAD MORE</span>
                              <span class="cbp-l-loadMore-loadingText">LOADING...</span>
                              <span class="cbp-l-loadMore-noMoreLoading">NO MORE</span>
                          </a>
                      </div>
                  </div>
              </div>
              </div>
              </div>
          </section>
      <?php
      }
      ?>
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