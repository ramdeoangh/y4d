    <style type="text/css">
        .foot-social ul li:nth-child(6) i {
            background: none;
        }
    </style>
    <?php $globalwidgetsFooter=$this->modelbasic->getValues('widgets','Image,Text',array(),'result_array','','',array('WidgetsId','ASC'),'','','','','','WidgetsId',array(30,33,34,35,36,37));?>
    <footer id="colophon" class="site-footer clearfix">
        <div id="quaternary" class="sidebar-container " role="complementary">
            <div class="sidebar-inner">
                <div class="widget-area clearfix">
                    <div id="azh_widget-2" class="widget widget_azh_widget">
                        <div data-section="section">
                            <div class="container">
                                <div class="row">
                                    <div class="col-md-4 col-sm-6 foot-logo">
                                        <!-- <img alt="logo" src="<?php echo base_url();?>assets/images/y4d/logo.png"> -->
                                        <!-- <div class="fb-page" data-href="https://www.facebook.com/Y4DTeam" data-tabs="timeline" data-width="" data-height="" data-small-header="true" data-adapt-container-width="true" data-hide-cover="true" data-show-facepile="true"><blockquote cite="https://www.facebook.com/Y4DTeam" class="fb-xfbml-parse-ignore"><a href="https://www.facebook.com/Y4DTeam">Y4D Foundation</a></blockquote></div> -->
                                        <iframe src="https://www.facebook.com/plugins/page.php?href=https%3A%2F%2Fwww.facebook.com%2FY4DTeam&tabs=timeline&width=340&height=500&small_header=true&adapt_container_width=true&hide_cover=true&show_facepile=true&appId" width="340" height="340" style="border:none;overflow:hidden" scrolling="no" frameborder="0" allowfullscreen="true" allow="autoplay; clipboard-write; encrypted-media; picture-in-picture; web-share"></iframe>
                                    </div>
                                    <div class="col-md-4 col-sm-6">
                                        <br/>
                                        <ul class="two-columns">
                                            <li> <a href="<?php echo base_url();?>donate" style="color:#EF6022">Donate</a> </li>
                                            <li> <a href="<?php echo base_url();?>projects">Projects</a> </li>
                                            <li> <a href="<?php echo base_url();?>gallery">Gallery</a> </li>
                                            <li> <a href="<?php echo base_url();?>events">Events</a> </li>
                                            <li> <a href="<?php echo base_url();?>privacy-policy">Privacy Policy</a> </li>
                                            <li> <a href="<?php echo base_url();?>terms-and-conditions">Terms & Conditions</a> </li>
                                            <li> <a href="<?php echo base_url();?>refund-policy">Refund Policy</a> </li>
                                            <li> <a href='<?php echo base_url();?>contact_us'>Contact Us</a> </li>
                                        </ul>
                                    </div>
                                    <div class="col-md-4 col-sm-12 book_for_all_hide">
                                        <br/>
                                        <div class="col-sm-12">
                                        <h4>Pune Office</h4>
                                            <p><?php echo $globalwidgetsFooter[0]['Text'];?></p>
                                        </div>
                                        <div class="col-sm-12" style="padding: 5px;border:none;"  id="socialIconsDiv">                                        	
                            	            <div class="foot-sec2" data-section="section">
                            	                <div class="foot-social" id="socialIcons">
                            	                    <h4>Follow with us</h4>
                            	                    <ul>
                            	                       <li><a href="<?php echo $globalwidgetsFooter[1]['Text'];?>" title="Follow us on Facebook" target="_blank"><i aria-hidden="true" class="fa fa-facebook"></i></a> </li>

                            	                     <li> </li>

                            	                       <li><a href="<?php echo $globalwidgetsFooter[2]['Text'];?>" target="_blank" title="Follow us on Twitter"><i aria-hidden="true" class="fa fa-twitter"></i></a> </li>

                            	                       <li><a href="<?php echo $globalwidgetsFooter[3]['Text'];?>" target="_blank" title="Follow us on Linkedin"><i aria-hidden="true" class="fa fa-linkedin"></i></a> </li>

                            	                       <li><a href="<?php echo $globalwidgetsFooter[4]['Text'];?>" title="Follow us on Youtube" target="_blank"><i aria-hidden="true" class="fa fa-youtube"></i></a> </li>

                            	                       <li></li>
                            	                       <li><a href="<?php echo $globalwidgetsFooter[5]['Text'];?>" target="_blank" title="Follow us on instagram"><i class="fa fa-instagram" style="font-size: 30px;color:red;margin-top:-7px;"></i></a></li>

                            	                    </ul>
                            	                </div>
                            				</div>
                                        </div>
                                        <!-- <div class="col-sm-12">
                                        <h4>Noida Office</h4>
                                            <p>Y4D Fondation, D30, Sec 3, Noida &ndash; 201301, Uttar Pradesh (India) </p>
                                            <p> <span class="strong">Phone: </span> <span class="highlighted"><a href="tel:8282828811" style="font-size: 20px">8282828811</a></span> </p>
                                        </div> -->
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
                <!-- .widget-area -->
            </div>
            <!-- .sidebar-inner -->
        </div>
        <!-- #quaternary -->
    </footer>
    <!--COPY RIGHTS-->
    <section class="copy">
        <div class="container">
            <p>Designed and developed by <a target="_blank" href="http://www.unichronic.com/">Unichronic Systems Pvt Ltd</a></p>
        </div>
    </section>

    <script src="<?php echo base_url();?>assets/js/jquery.min.js"></script>
    <script src="<?php echo base_url();?>assets/js/bootstrap.js" type="text/javascript"></script>
    <script src="<?php echo base_url();?>assets/js/materialize.min.js" type="text/javascript"></script>
    <script src="<?php echo base_url();?>assets/js/jquery.cubeportfolio.min.js" type="text/javascript"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.6.0/slick.js"></script>
    <script src="<?php echo base_url();?>assets/js/custom.js"></script>
    <script>
        $('#socialIconBtn').click(function(){
            setInterval(function(){
                $("#socialIconsDiv").css("border","5px solid #0B6D47");
                $("#socialIconsDiv").css("padding","0px");
            },100);
            setInterval(function(){
                $("#socialIconsDiv").css("border","none");
                $("#socialIconsDiv").css("padding","5px");
            },1000);
        });
    (function($, window, document, undefined) {
        'use strict';

        // init cubeportfolio
        $('#js-grid-lightbox-gallery-home').cubeportfolio({
            filters: '#js-filters-lightbox-gallery1, #js-filters-lightbox-gallery2',
            loadMore: '#js-loadMore-lightbox-gallery-home',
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
                        url: '<?php echo base_url();?>home/gallery_image_preview',
                        type: 'POST',
                        data:
                        {
                            id:url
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


        (function($, window, document, undefined) {
            'use strict';

            // init cubeportfolio
            $('#js-grid-lightbox-gallery-other-gallery').cubeportfolio({
                filters: '#js-filters-lightbox-gallery1, #js-filters-lightbox-gallery2',
                loadMore: '#js-loadMore-lightbox-gallery-other-gallery',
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
                            url: '<?php echo base_url();?>home/gallery_image_preview',
                            type: 'POST',
                            data:
                            {
                                id:url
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
	<!-- Global site tag (gtag.js) - Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=UA-182318503-1">
</script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'UA-182318503-1');
</script>
	</body>
</html>