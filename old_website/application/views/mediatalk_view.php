	<?php $this->load->view('common/header'); ?>
		<style type="text/css">
			.home-list-pop img {
			    object-fit: none;
			    width: 100%;
			}
		</style>
		<section class="inn-page-bg" id="background">
			<div class="container">
				<div class="row">
					<div class="inn-pag-ban">
						<h2>Prints / Media</h2>
					 </div>
				</div>
			</div>
		</section>
		<?php  if(!empty($media))
		  {
		  	?>
		<section class="com-padd com-padd-redu-bot1 pad-bot-red-40 pt-75">
			<div class="com-title" style="margin-bottom: 20px;" id="ld-abour">
	            <h2><span class="style-left"></span>Prints<span class="style-right"></span></h2>
	        </div>
			<div class="container">
				<div class="row home-list-pop">
					<div id="js-grid-lightbox-gallery-home" class="cbp" style="padding:20px;height:auto">
					    <?php
					    foreach ($media as $value) 
					    {
					    	if($value['image'] != "")
					    	{ ?>
					    		<div class="cbp-item col-md-4">
					    		    <a href="<?php echo base_url();?>uploads/MediatalkImage/<?php if(!empty($value['image'])){ echo $value['image'];} ?>" class="cbp-lightbox">
					    		        <div class="cbp-caption-defaultWrap">
					    		            <img src="<?php echo base_url();?>uploads/MediatalkImage/mediumsize/<?php if(!empty($value['image'])){ echo $value['image'];} ?>" alt="<?php echo $value['image'];?>" style="height:300px;">
					    		        </div>
					    		    </a>
					    		</div>
					    	<?php
					    	}
					    }
					    ?>
					</div>
				</div>
			</div>
		</section>
		<section class="com-padd com-padd-redu-bot1 pad-bot-red-40 pt-75">
			<div class="com-title" style="margin-bottom: 20px;" id="ld-abour">
	            <h2><span class="style-left"></span>Videos<span class="style-right"></span></h2>
	        </div>
			<div class="container">
				<div class="row home-list-pop">
					<ul style="list-style-type:none;">
					   <?php
				  		foreach ($media as $medias) 
				  		{
				  			if(isset($medias['video']) && $medias['video'] != "")
				  			{
				  			 if(!file_exists(FCPATH.'uploads/MediatalkImage/'.$medias['link']))

				  			{
				  				$str = $medias['link'];
								if (strpos($str, 'facebook') !== false) 
								{
									?>
								
								<li class="col-md-4">
				  				   <iframe 
   									  src="https://www.facebook.com/plugins/video.php?href=<?php echo $medias['link'];?>" width="370" height="250" style="border:none;overflow:hidden" 
   									  scrolling="no" frameborder="0" allowTransparency="true" allowFullScreen="true"
   									></iframe>
								</li>
									<?php
								}
								else
								{
									$link =  str_replace("/watch?v=","/embed/",$medias['link']);
									?>
									<li class="col-md-4">
										<iframe width="370" height="250" src="<?php echo $link ;?>" frameborder="0" allowfullscreen></iframe>
									</li>

									<?php
								}
				  				
				  			}
				  			else
				  			{ ?>
								<li class="col-md-4">
				  				 <video width="370" height="250" controls src="<?php echo base_url()?>uploads/MediatalkImage/<?php echo $medias['link'];?>" > </video>
								</li>
									<?php	}
									}
								  }	
								  	  
								?>
					</ul>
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
		    $('#js-grid-juicy-projects').cubeportfolio({
		        filters: '#js-filters-juicy-projects',
		        loadMore: '#js-loadMore-juicy-projects',
		        loadMoreAction: 'click',
		        layoutMode: 'grid',
		        defaultFilter: '*',
		        animationType: 'quicksand',
		        gapHorizontal: 35,
		        gapVertical: 30,
		        gridAdjustment: 'responsive',
		        mediaQueries: [{
		            width: 1500,
		            cols: 5,
		        }, {
		            width: 1100,
		            cols: 4,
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
		        caption: 'overlayBottomReveal',
		        displayType: 'sequentially',
		        displayTypeSpeed: 80,

		        // lightbox
		        lightboxDelegate: '.cbp-lightbox',
		        lightboxGallery: true,
		        lightboxTitleSrc: 'data-title',
		        lightboxCounter: '<div class="cbp-popup-lightbox-counter">{{current}} of {{total}}</div>',

		        // singlePage popup
		        singlePageDelegate: '.cbp-singlePage',
		        singlePageDeeplinking: true,
		        singlePageStickyNavigation: true,
		        singlePageCounter: '<div class="cbp-popup-singlePage-counter">{{current}} of {{total}}</div>',
		        singlePageCallback: function(url, element) {
		            // to update singlePage content use the following method: this.updateSinglePage(yourContent)
		            var t = this;

		            $.ajax({
		                    url: url,
		                    type: 'GET',
		                    dataType: 'html',
		                    timeout: 30000
		                })
		                .done(function(result) {
		                    t.updateSinglePage(result);
		                })
		                .fail(function() {
		                    t.updateSinglePage('AJAX Error! Please refresh the page!');
		                });
		        },
		    });
		})(jQuery, window, document);
	</script>