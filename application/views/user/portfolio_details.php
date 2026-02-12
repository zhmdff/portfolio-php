
    <!--================ Start Banner Area =================-->
    <section class="banner_area">
        <div class="banner_inner d-flex align-items-center">
            <div class="container">
                <div class="banner_content text-center">
                    <h2>Portfolio Details</h2>
                    <div class="page_link">
                        <a href="<?php echo base_url() ?>">Home</a>
                        <a href="<?php echo base_url('portfolio') ?>">Portfolio</a>
                        <a href=""><?php echo $portfolio_data['item_title'] ?></a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--================ End Banner Area =================-->

	<!--================Start Portfolio Details Area =================-->
	<section class="portfolio_details_area section_gap">
        <div class="container">
            <div class="portfolio_details_inner">
                <div class="row">
                    <div class="col-lg-6">
                        <div class="left_img">
                            <img class="img-fluid" src="<?php echo base_url('uploads/portfolio/'.$portfolio_data['item_file'])?>" alt="">
                        </div>
                    </div>
                    <div class="offset-lg-1 col-lg-5">
                        <div class="portfolio_right_text mt-30">
                            <h4 class="text-uppercase"><?php echo $portfolio_data['item_title']?></h4>
                            <p><?php echo $portfolio_data['item_details']?></p>
                            <ul class="list">
                                <li><span>Rating</span>: <i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i
                                        class="fa fa-star"></i></li>
                                <li><span>Client</span>: <?php echo $portfolio_data['item_client']?></li>
                                <li><span>Website</span>: <a href="<?php echo $portfolio_data['item_website']?>"><?php echo $portfolio_data['item_title'] ?></a></li>
                                <li><span>Completed</span>: <?php if ($portfolio_data['item_status'] == 'Completed'){echo $portfolio_data['item_date'];}else{echo 'in progress';} ?></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <p><?php echo $portfolio_data['item_description']?></p>
            </div>
        </div>
    </section>
    <!--================End Portfolio Details Area =================-->
