<?php $this->load->view('common/header'); ?>
<style type="text/css">
	@media only screen and (max-width: 600px) {
		  .inn-pag-ban h2{
		  	font-size: 34px;
		  }
		  .list-ser-img img{
		  	width: 320px !important;
		  }
	  }
	.dir-hli-2 {
	    text-align: center;
	    padding: 10px 5px;
	}
	.pg-list-ser-p2 h5 {
	    color: #fff;
	    font-size: 10px;
	    text-align: center;
	}
	.dir-pr-p3-right p, li {
	    font-weight: 500;
	}


	h2{
	  text-align:center;
	  padding: 20px;
	}
	/* Slider */

	.inn-pag-ban a{
		color: #ef6022;
		font-weight: bold;
	}
	.inn-pag-ban span{
		color: #fff;
		font-weight: bold;
	}



	.pglist-bg{
		background: #fff none repeat scroll 0 0;
		border-style: none;
		/*box-shadow: 5px 0px 5px;*/
		-webkit-box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
		-moz-box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
		box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
	}

	.cat-v2-hom-list ul li a {
	    background: #eef6f9 none repeat scroll 0 0;
	    border: 1px solid #e8e8e8;
	    border-radius: 2px;
	    color: #273440;
	    display: block;
	    font-family: "Quicksand",sans-serif;
	    font-size: 15px;
	    font-weight: 500;
	    margin: 10px;
	    padding: 28px 20px 20px;
	    text-align: center;
	}
	.com-title {
	    margin-bottom: 0px;
	}
	.dir-hli-2 > h5 {
	  font-size: 12px;
	  margin-top: 0px;
	  padding: 0;
	}
	.home-list-pop img {
	    height: auto;
	}
	.home-list-pop.list-spac.center {
		    height: 210px;
		    width: 223px;
		}
	table th, table td{
		padding: 10px;
	}
	.customClass th, .customClass td{
		text-align: center;
	}
</style>
	<section id="background" class="inn-page-bg">
		<div class="container">
			<div class="row">
				<div class="inn-pag-ban">
					<h2>About Us</h2>
					<a href="<?php echo base_url();?>home">Home </a><span> > About Us </span>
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
				<div class="com-title" style="margin-bottom: 20px;" id="ld-start">
		            <h2><span class="style-left"></span>Overview<span class="style-right"></span></h2>
		        </div>
				<div class="home-list-pop list-spac">
					<div class="list-pg-inn-sp">
						<div class="row">
							<!-- <div class="col-md-2 list-ser-img">
								<img src="<?php echo base_url();?>assets/images/whoarewe/vision.png" alt="" style="width:150px">
							</div> -->
							<div class="col-md-12 home-list-pop-desc inn-list-pop-desc">
								<p><?php echo $widgets[0]['Text'];?></p>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
	<section class="com-padd com-padd-redu-bot1 pad-bot-red-40 pb-0 pt-75">
		<div class="container">
			<div class="row">
				<div class="com-title" style="margin-bottom: 20px;" id="ld-ser">
		            <h2><span class="style-left"></span>Vision<span class="style-right"></span></h2>
		        </div>
				<div class="home-list-pop list-spac">

					<div class="list-pg-inn-sp">
						<div class="row">
							<div class="col-md-2 list-ser-img">
								<img src="<?php echo base_url();?>admin/uploads/widgets/<?php echo $widgets[1]['Image'];?>" alt="" style="width:150px">
							</div>
							<div class="col-md-10 home-list-pop-desc inn-list-pop-desc">
								<p><?php echo $widgets[1]['Text'];?></p>

							</div>
						</div>

					</div>
				</div>
			</div>
		</div>
	</section>

	<section class="com-padd com-padd-redu-bot1 pad-bot-red-40 pb-0 pt-75">
		<div class="container">
			<div class="row">
				<div class="com-title" style="margin-bottom: 20px;" id="ld-ser">
		            <h2><span class="style-left"></span>Mission<span class="style-right"></span></h2>
		        </div>
				<div class="home-list-pop list-spac">
					<div class="list-pg-inn-sp">
						<div class="row">
							<div class="col-md-2 list-ser-img">
								<img src="<?php echo base_url();?>admin/uploads/widgets/<?php echo $widgets[2]['Image'];?>" alt="" style="width:150px">
							</div>
							<div class="col-md-10 home-list-pop-desc inn-list-pop-desc">
								<p><?php echo $widgets[2]['Text'];?></p>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
	<section class="com-padd com-padd-redu-bot1 pad-bot-red-40 pb-0 pt-75">
		<div class="container">
			<div class="row">
				<div class="com-title" style="padding-bottom: 20px;" id="ld-gal">
		            <h2><span class="style-left"></span>Values<span class="style-right"></span></h2>
		        </div>
				<div class="home-list-pop list-spac">
					<div class="list-pg-inn-sp">
						<div class="row">
							<div class="col-md-2 list-ser-img">
								<img src="<?php echo base_url();?>admin/uploads/widgets/<?php echo $widgets[3]['Image'];?>" alt="" style="width:150px">
							</div>
							<div class="col-md-10 home-list-pop-desc inn-list-pop-desc web-app-con">
								<ul>
									<li><i class="fa fa-check" aria-hidden="true"></i> <b>Transparency:</b> Y4D ensures complete transparency in all our efforts and workings with Internal as well as external stakeholders of organisation.</li>
									<li><i class="fa fa-check" aria-hidden="true"></i> <b>Respect:</b> Y4D ensures respect towards each individual and their views and feelings inside out the organisation despite its cast, creed, gender or color. </li>
									<li><i class="fa fa-check" aria-hidden="true"></i> <b>Integrity:</b> Y4D works with integrity and ensures the dignity of all those involved in our endeavors. To comply with all laws, rules and regulations bestowed upon as part of an organisation.</li>
									<li><i class="fa fa-check" aria-hidden="true"></i> <b>Empathy:</b> To be empathetic to all those associated with Y4D and ensure a high sense of understanding of the feelings of all our stakeholders.</li>
								</ul>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
	<section class="com-padd com-padd-redu-bot1 pad-bot-red-40 pb-0 pt-75">
		<div class="container">
			<div class="row">
				<div class="com-title" style="padding-bottom: 20px;" id="ld-gal">
		            <h2><span class="style-left"></span>Goals<span class="style-right"></span></h2>
		        </div>
				<div class="home-list-pop list-spac">
					<div class="list-pg-inn-sp">
						<div class="row">
							<div class="col-md-2 list-ser-img">
								<img src="<?php echo base_url();?>admin/uploads/widgets/<?php echo $widgets[4]['Image'];?>" alt="" style="width:150px">
							</div>
							<div class="col-md-10 home-list-pop-desc inn-list-pop-desc web-app-con">
								<ul>
									<li><i class="fa fa-check" aria-hidden="true"></i> Empower Youth through encouragement, education and employment to build a strong and prosperous society.</li>
									<li><i class="fa fa-check" aria-hidden="true"></i> Work on various aspects impacting children to build an empowered future generation. </li>
									<li><i class="fa fa-check" aria-hidden="true"></i> Empowering Citizens to live with dignity and get equal rights for them in society.</li>
									<li><i class="fa fa-check" aria-hidden="true"></i> Creating a healthy, sustainable and Safe environment for citizens to live.</li>
								</ul>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
	<?php if(!empty($awards)){ ?>
	<section class="com-padd com-padd-redu-bot1 pad-bot-red-40 pb-0 pt-75" >
	  	<div class="container">
	    	<div class="row">
	      		<div class="com-title" style="margin-bottom: 20px"  id="ld-award">
	          		<h2><span class="style-left"></span>Milestones & Awards<span class="style-right"></span></h2>
	      		</div>
      			<div class="home-list-pop list-spac" style="padding-top: 40px;">
	          		<div class="customer-logos slider" style="height: auto !important">
	          			<?php foreach($awards as $award) { ?>
	          			<div class="col-md-3 slide">
	          	        	<div class="home-list-pop center">
	          	            	<div class="col-sm-offset-1 col-sm-10" style="padding:5px;">
	          	            		<img src="<?php echo base_url();?>admin/uploads/awards/<?php echo $award['Image'];?>" alt="" />
      	            	            <h5 style="margin-top:20px;padding:5px;"><?php echo $award['AwardName'];?></h5>
      	            	        </div>
      	            	    </div>
      	            	</div>
      	            	<?php } ?>
              		</div>
          		</div>
        	</div>
      	</div>
    </section>
	<?php } ?>
	<?php if(!empty($advisors))
	{

		?>
		<?php
		 foreach ($advisors as $value1)
		 { if($value1['Designation'] =='President'){ ?>
	<section class="com-padd com-padd-redu-bot1 pad-bot-red-40 pb-0 pt-75">
		<div class="container">
			<div class="row">
				<div class="com-title" style="margin-bottom: 20px;" id="our_team">
		            <h2><span class="style-left"></span>Our Team<span class="style-right"></span></h2>
		        </div>
				<div class="home-list-pop list-spac">
					<div class="list-pg-inn-sp">
						<div class="row">
							<div class="col-md-3 list-ser-img">
		                        <a href="javascript:void(0);">
									<div class="dir-hli-5" style="margin-bottom: 0px">
										<div class="dir-hli-1">

											<div class="dir-hli-4"> </div> <img src="<?php echo base_url();?>admin/uploads/advisors/thumbs/<?php echo $value1['Image'];?>" alt="" /> </div>
										<div class="dir-hli-2">

										<h4><?php echo $value1['FullName'];?></h4>
										<h5><?php echo $value1['Designation'];?></h5>
										</div>
									</div>
								</a>
							</div>
							<div class="col-md-9 home-list-pop-desc inn-list-pop-desc">
								<p><?php echo $widgets[6]['Text'];?></p>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
	     <?php
	 	}
	 }
	?>
	<section class="com-padd com-padd-redu-bot1 pad-bot-red-40 pb-0 pt-75">
		<div class="container">
			<div class="row">
				<div class="com-title" style="padding-bottom:20px " id="our_team">
		            <h2><span class="style-left"></span>Advisors<span class="style-right"></span></h2>
		        </div>
				<div class="home-list-pop list-spac" style="padding:30px 15px 0">
					<div class="dir-hli home-list-pop-desc inn-list-pop-desc">
		                <ul>
		                	<?php
		                	if(!empty($advisors))
		                	{
		                	 foreach ($advisors as $value)
		                	 { if($value['Designation'] !='President'){ ?>
		                    <li class="col-md-3 col-sm-6">
		                        <a href="javascript:void(0);">
									<div class="dir-hli-5">
										<div class="dir-hli-1">

											<div class="dir-hli-4"> </div> <img src="<?php echo base_url();?>admin/uploads/advisors/thumbs/<?php echo $value['Image'];?>" alt="" /> </div>
										<div class="dir-hli-2">

										<h4><?php echo $value['FullName'];?></h4>
										<h5><?php echo $value['Designation'];?></h5>
										</div>
									</div>
								</a>
		                    </li>
		                         <?php
		                     	}
		                     }

		                    }
		                    ?>
		                </ul>
					</div>
				</div>
			</div>
		</div>
	</section>
	<?php
          }
		?>
	<section class="com-padd com-padd-redu-bot1 pad-bot-red-40 pb-0 pt-75">
		<div class="container">
			<div class="row">
				<div class="com-title"  style="padding-bottom: 20px;" id="legal">
		            <h2><span class="style-left"></span>Legal Status<span class="style-right"></span></h2>
		        </div>
				<div class="home-list-pop list-spac">
					<div class="list-pg-inn-sp">
						<div class="row">
							<div class="col-md-2 list-ser-img">
								<img src="<?php echo base_url();?>admin/uploads/widgets/<?php echo $widgets[5]['Image'];?>" alt="" style="width:150px">
							</div>
							<div class="col-md-10 home-list-pop-desc inn-list-pop-desc web-app-con">
								<table class="table-bordered">
									<thead>
										<tr>
											<th>Name</th>
											<th>Reg. No.</th>
										</tr>
									</thead>
									<tbody>
										<tr>
											<td>1) Niti Ayog (Darpan)</td>
											<td>MH/2015/0093159</td>
										</tr>
										<tr>
											<td>2) Public Trust Act, 1950</td>
											<td>E-7269 (24/09/2015)</td>
										</tr>
										<tr>
											<td>3) PAN Card</td>
											<td>AAATY4684J</td>
										</tr>
										<tr>
											<td>4) Income Tax Exemption</td>
											<td>12AA 664/242/2015-16<br/>80G	6974/228/2016-17</td>
										</tr>
										<tr>
											<td>5) Foreign contribution</td>
											<td>FCRA No.- 083930725</td>
										</tr>
										<tr>
											<td>6) Goods and Service Tax (GST)</td>
											<td>27AAATY4684J1ZU</td>
										</tr>
										<tr>
											<td>7) TAN</td>
											<td>88302012554372</td>
										</tr>
										<tr>
											<td>8) CSR Registration Number</td>
											<td>CSR00000374</td>
										</tr>
									</tbody>
								</table>							
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
	<?php if(!empty($accountsData)){ ?>
	<section class="com-padd com-padd-redu-bot1 pad-bot-red-40 pb-0 pt-75">
		<div class="container">
			<div class="row">
				<div class="com-title"  style="padding-bottom: 20px;" id="legal">
		            <h2><span class="style-left"></span>Reports<span class="style-right"></span></h2>
		        </div>
				<div class="home-list-pop list-spac">
					<div class="list-pg-inn-sp">
						<div class="row">
							<div class="col-md-12 home-list-pop-desc inn-list-pop-desc web-app-con">
								<table class="table-bordered customClass">
									<thead>
										<tr>
											<th>Sr No</th>
											<th>Name</th>
											<th>Year</th>
											<th>Action</th>
										</tr>
									</thead>
									<tbody>
										<?php $i=1; foreach($accountsData as $value) { ?>
										<tr>
											<td><?php echo $i;?></td>
											<td><?php echo $value['Name'];?></td>
											<td><?php echo $value['Year'];?></td>
											<td><a href="<?php echo base_url()?>admin/uploads/accounting/<?php echo $value['File'];?>"><i class="fa fa-download"></i></a></td>
										</tr>
										<?php $i++; } ?>
									</tbody>
								</table>							
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
	<?php } ?>
	<!-- <section class="com-padd com-padd-redu-bot1 pad-bot-red-40 pb-0 pt-75">
		<div class="container">
			<div class="row">
				<div class="com-title" style="padding-bottom: 20px;" id="ld-vie">
		            <h2><span class="style-left"></span>Team<span class="style-right"></span></h2>
		        </div>
				<div class="home-list-pop list-spac">

					<div class="list-pg-inn-sp list-360">
					<div class="row">
					<div class="col-md-2 list-ser-img">
					<img src="<?php echo base_url();?>assets/images/whoarewe/team.jpg" alt="" style="width:150px;">
					</div>
					<div class="col-md-10 home-list-pop-desc inn-list-pop-desc">
						<p>Y4D is constituted by a group of young professionals from software and social work backgrounds, committed for nation building by creating visionary youth leadership. The team comprises of professionals having a combined experience of 100+ years in the Social Sector. </p>
					</div>
					</div>
					</div>
				</div>
			</div>
		</div>
	</section>
	<?php if(!empty($advisors))
	{

		?>

	<section class="com-padd com-padd-redu-bot1 pad-bot-red-40 pb-0 pt-75">
		<div class="container">
			<div class="row">
				<div class="com-title" style="padding-bottom:20px " id="advisors">
		            <h2><span class="style-left"></span>Advisors<span class="style-right"></span></h2>
		        </div>
				<div class="home-list-pop list-spac" style="padding:30px 15px 0">
					<div class="dir-hli home-list-pop-desc inn-list-pop-desc">
		                <ul>
		                	<?php
		                	if(!empty($advisors))
		                	{
		                	 foreach ($advisors as $value)
		                	 { ?>
		                    <li class="col-md-3 col-sm-6">
		                        <a href="javascript:void(0);">
									<div class="dir-hli-5">
										<div class="dir-hli-1">

											<div class="dir-hli-4"> </div> <img src="<?php echo base_url();?>uploads/advisors/<?php echo $value['image'];?>" alt="" /> </div>
										<div class="dir-hli-2">

										<h4><?php echo $value['fullname'];?></h4>
										<h5><?php echo $value['designation'];?></h5>
										</div>
									</div>
								</a>
		                    </li>
		                         <?php
		                     }

		                    }
		                    ?>
		                </ul>
					</div>
				</div>
			</div>
		</div>
	</section>
	<?php
          }
		?>
		<?php
		if(!empty($partners))
		{?>

		<section class="com-padd com-padd-redu-bot1 pad-bot-red-40 pt-75" style="margin-bottom: 30px">
			<div class="container">
				<div class="row">
					<div class="com-title" style="padding-bottom:20px " id="partners">
			            <h2><span class="style-left"></span>Partners<span class="style-right"></span></h2>
			        </div>
					<div class="home-list-pop list-spac" style="padding-bottom:0px;padding-top:0px;">

						<div class="list-pg-inn-sp" style="padding:30px 15px 0;">
							<div class="pg-list-ser cat-v2-hom-list">
								<?php
								if(!empty($partners))
								{
								    foreach ($partners as $value)
								    {
								        ?>
								<div class="col-md-3 slide">
							        <div class="home-list-pop list-spac center">
							                <div class="col-sm-offset-1 col-sm-10" style="padding:5px;">
							                	<?php
							                	         if(($value["image"]!="") && file_exists("./uploads/partner/".$value['image']))
							                	         {

							                	             if($value['link']!='')
							                	             {
							                	             	?>
							                	             	<a href="<?php echo $value['link'];?>" target="_blank">
							                	             	<img src="<?php echo base_url();?>uploads/partner/mediumsize/<?php echo $value['image'];?>"></a>
							                	             	<?php
							                	             }
							                	             else
							                	             {
							                	             	?>
							                	             	<a href="<?php echo base_url();?>who_are_we#partners">
							                	             	<img src="<?php echo base_url();?>uploads/partner/mediumsize/<?php echo $value['image'];?>"></a>
							                	             	<?php
							                	             }


							                	         }
							                	         else
							                	         {
							                	             ?>
							                	             <a href="<?php echo base_url();?>who_are_we#partners">
							                	                 <img src="<?php echo base_url();?>assets/images/default_partner.png" alt="" /></a>
							                	             <?php
							                	         }
							                	 ?>
							                   </div>
							                    <h5 style="margin-top:20px;padding:5px;"><?php echo $value['fullname']?></h5>
							        </div>
								</div>
								        <?php
								    }
								}
								?>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>


		        <?php
		    }

		?> -->
	<?php $this->load->view('common/footer'); ?>