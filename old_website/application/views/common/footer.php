    <style type="text/css">
        .foot-social ul li:nth-child(6) i {
            background: none;
        }
    </style>

    <footer id="colophon" class="site-footer clearfix">
        <div id="quaternary" class="sidebar-container " role="complementary">
            <div class="sidebar-inner">
                <div class="widget-area clearfix">
                    <div id="azh_widget-2" class="widget widget_azh_widget">
                        <div data-section="section">
                            <div class="container">
                                <div class="row">
                                    <div class="col-md-3 col-sm-6 foot-logo">
                                        <img alt="logo" src="<?php echo base_url();?>assets/images/y4d/logo.png">
                                    </div>
                                    <div class="col-md-4 col-sm-6">
                                        <br/>
                                        <ul class="two-columns">
                                            <li> <a href="<?php echo base_url();?>events">Events</a> </li>
                                            <li> <a href="<?php echo base_url();?>causes">Causes</a> </li>
                                            <li> <a href="<?php echo base_url();?>loadGallery">Gallery</a> </li>
                                            <li> <a href="<?php echo base_url();?>loadGallery">Media talk</a> </li>
                                            <li> <a href="<?php echo base_url();?>privacy-policy">Privacy Policy</a> </li>
                                            <li> <a href="<?php echo base_url();?>terms-and-conditions">Terms & Conditions</a> </li>
                                            <li> <a href="<?php echo base_url();?>refund-policy">Refund Policy</a> </li>
                                        </ul>
                                        <div class="foot-sec2" data-section="section">
                                            <div class="foot-social">
                                                <h4>Follow with us</h4>

                                                <ul>
                                                   <li><a href="http://www.facebook.com/Y4DTeam" title="Follow us on Facebook" target="_blank"><i aria-hidden="true" class="fa fa-facebook"></i></a> </li>

                                                 <li> </li>

                                                   <li><a href="http://twitter.com/intent/follow?source=followbutton&amp;variant=1.0&amp;screen_name=y4dteam" target="_blank" title="Follow us on Twitter"><i aria-hidden="true" class="fa fa-twitter"></i></a> </li>

                                                   <li><a href="https://in.linkedin.com/company/y4dteam" target="_blank" title="Follow us on Linkedin"><i aria-hidden="true" class="fa fa-linkedin"></i></a> </li>

                                                   <li><a href="http://www.youtube.com/user/Y4DTeam?sub_confirmation=1" title="Follow us on Youtube" target="_blank"><i aria-hidden="true" class="fa fa-youtube"></i></a> </li>

                                                   <li></li>
                                                   <li><a href="https://www.instagram.com/y4dteam/" target="_blank" title="Follow us on instagram"><i class="fa fa-instagram" style="font-size: 30px;color:red;margin-top:-7px;"></i></a></li>

                                                </ul>
                                            </div>

                            </div>
                                    </div>
                                    <div class="col-md-5 col-sm-12">
                                        <br/>
                                        <div class="col-sm-12">
                                        <h4>Pune Office</h4>
                                            <p>Y4D Foundation, C5, Bramha Park, Opp Fortune Business Centre, Kaspate Vasti, Wakad, Pune -411057, Maharashtra (India)</p>

                                        </div>
                                        <div class="col-sm-12">
                                        <h4>Noida Office</h4>
                                            <p>Y4D Fondation, D30, Sec 3, Noida &ndash; 201301, Uttar Pradesh (India) </p>
                                            <p> <span class="strong">Phone: </span> <span class="highlighted">8282828811</span> </p>
                                        </div>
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