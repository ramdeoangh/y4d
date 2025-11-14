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
    <section class="com-padd com-padd-redu-bot1 pad-bot-red-40 pb-0 pt-75" style="margin-bottom:50px;">
        <div class="container">
            <div class="row">
                <div class="com-title" style="margin-bottom: 30px">
                    <h2><span class="style-left"></span>Gallery<span class="style-right"></span></h2>
                </div>
             <div id="js-grid-lightbox-gallery-golbal" class="cbp">
                <?php
                foreach ($album_coverimage as  $value) 
                {
                    ?>
                     <div class="cbp-item web-design">
                     <a href="<?php echo $value['albumId'];?>" class="cbp-caption cbp-singlePageInline" data-title="World Clock<br>by Paul Flavius Nechita" rel="nofollow">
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
                
             </div>
             <div id="js-loadMore-lightbox-gallery-global" class="cbp-l-loadMore-button">
                 <a href="<?php echo base_url();?>home/loadmore_globalgallery" class="cbp-l-loadMore-link" rel="nofollow">
                     <span class="cbp-l-loadMore-defaultText">LOAD MORE</span>
                     <span class="cbp-l-loadMore-loadingText">LOADING...</span>
                     <span class="cbp-l-loadMore-noMoreLoading">NO MORE</span>
                 </a>
             </div>
            </div>
        </div>
    </section>
<?php
}
?>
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