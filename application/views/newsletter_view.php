<?php $this->load->view('common/header'); ?>
	
	<style type="text/css">
	.overlay-inner{
		position: relative;
	}
	.hom-pro a{
		position: absolute;
		left: 135px;
		bottom: 20px
	}
	@media only screen and (max-width: 600px) {
	  .inn-pag-ban h2{
	  	font-size: 34px;
	  }
	  .proj{
	  	padding-top: 100px !important;
	  }
	  
	 }
		.com-title h3 {
		    font-size: 30px;
		    font-weight: 600;
		    margin-bottom: 0;
		    margin-top: 0;
		    padding-bottom: 15px;
		    text-transform: capitalize;
		}

		.com-title h3 span.style-left::before {
		    background-color: #ef6022;
		    content: "";
		    height: 2px;
		    position: absolute;
		    right: 30px;
		    top: 29px;
		    width: 15px;
		}

		.com-title h3 span.style-right::before {
		    background-color: #ef6022;
		    content: "";
		    height: 2px;
		    left: 30px;
		    position: absolute;
		    top: 29px;
		    width: 15px;
		}
		.com-title h3 span.style-left::after {
		    background-color: #ef6022;
		    content: "";
		    height: 2px;
		    position: absolute;
		    right: 30px;
		    top: 35px;
		    width: 30px;
		}
		
		  .com-title h3 span.style-right::after {
		      background-color: #ef6022;
		      content: "";
		      height: 2px;
		      left: 30px;
		      position: absolute;
		      top: 35px;
		      width: 30px;
		  }
		  .com-title h3 span {
		      position: relative;
		  }
		  .com-title h3 span {
		      color: #2a2b33;
		      font-size: 42px;
		      font-weight: 600;
		  }
	</style>
	<section id="background" class="inn-page-bg">
		<div class="container">
			<div class="row">
				<div class="inn-pag-ban">
					<h2>Newsletters</h2>
					<a href="<?php echo base_url();?>home">Home</a> <span> > Newsletters</span>
					<div class="sec-title colored" style="padding-top: 15px">
					  <span class="decor"><span class="inner"></span></span>
					</div>
				 </div>
			</div>
		</div>
	</section>
	<section class="com-padd com-padd-redu-bot1 pad-bot-red-40 pt-75">
		<div class="container">
			<div class="row">
				<div class="com-title" style="margin-bottom: 20px;padding-top: 15px;" id="ld-abour">
		            <h2><span class="style-left"></span>Newsletters<span class="style-right"></span></h2>
		        </div>
				<!-- <div class="home-list-pop list-spac">
					<div class="list-pg-inn-sp">
						<div class="row">
							<div class="col-md-12 home-list-pop-desc inn-list-pop-desc">
								<p>Here are the Newsletters uploaded by Y4D Team.</p>
							</div>
						</div>
					</div>
				</div> -->
			</div>
		</div>
	</section>
	<section style="padding: 60px 0" class="proj mar-bot-red-m30 pb-0">
	    <div class="container">
	        <div class="row">
		        <div class="cbp-l-inline" style="background: none;">
		            <div class="row">
		            	<?php if(!empty($newsletters)) {
		            		foreach($newsletters as $newsletter){ ?>
		                <div class="col-md-4 col-sm-6" style="margin-top:30px">
		                    <div class="hom-pro"> <img src="<?php echo base_url();?>admin/uploads/newsletter/<?php echo $newsletter['PreviewImage'];?>" alt="" style="height: 140px;" />
		                        <h4><?php echo $newsletter['Name'];?></h4>
		                        <div class="overlay-box">
		                            <div class="overlay-inner">
		                            	<p style="font-size: x-large;text-align: center;padding: 20px;"><?php echo $newsletter['Name'];?></p>
		                                <a href="<?php echo base_url()?>admin/uploads/newsletter/<?php echo $newsletter['PdfFile'];?>" style="display:inline;"><i class="fa fa-download"></i> Download</a>
		                            </div>
		                        </div>
		                    </div>
		                </div>
		            <?php } } ?>
		            </div>
		        </div>
	    	</div>
		</div>
	</section>
	<?php $this->load->view('common/footer'); ?>