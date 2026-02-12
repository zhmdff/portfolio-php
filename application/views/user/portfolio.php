
    <!--================ Start Banner Area =================-->
    <section class="banner_area">
        <div class="banner_inner d-flex align-items-center">
            <div class="container">
                <div class="banner_content text-center">
                    <h2>Portfolio</h2>
                    <div class="page_link">
                        <a href="<?php echo base_url('home') ?>">Home</a>
                        <a href="<?php echo base_url('portfolio') ?>">Portfolio</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--================ End Banner Area =================-->

	<!--================Start Portfolio Area =================-->
	<section class="portfolio_area section_gap_top" id="portfolio">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="main_title text-left">
                        <h2>quality work <br>
                            Recently done project </h2>
                    </div>
                </div>
            </div>
            <div class="filters portfolio-filter">
                <ul>
                    <li class="active" data-filter="*">all</li>
                    <li data-filter=".popular">popular</li>
                    <li data-filter=".latest"> latest</li>
                    <li data-filter=".completed">completed</li>
                    <li data-filter=".upcoming">upcoming</li>
                </ul>
            </div>
    
            <div class="filters-content">
				<div class="row portfolio-grid justify-content-center">

                    <?php foreach ($all_items as $item) { ?>
                        <div class="col-lg-4 col-md-6 all <?php if ($item['item_status'] == 'Completed'){echo 'completed';}elseif ($item['item_status'] == 'in progress'){echo 'upcoming';} ?>">
                            <div class="portfolio_box">
                                <div class="single_portfolio">
                                    <img class="img-fluid w-100" src="<?php echo base_url('uploads/portfolio/'. $item['item_file'])?>" alt="">
                                    <div class="overlay"></div>
                                    <a href="<?php echo base_url('uploads/portfolio/'. $item['item_file'])?>" class="img-gal">
                                        <div class="icon">
                                            <span class="lnr lnr-cross"></span>
                                        </div>
                                    </a>
                                </div>
                                <div class="short_info">
                                    <h4><a href="<?php echo base_url('portfolio_details/'.$item['item_id'])?>"><?php echo $item['item_title'] ?></a></h4>
                                    <p><?php echo $item['item_details'] ?></p>
                                </div>
                            </div>
                        </div>
                    <?php } ?>

                    </div>
				</div>
			</div>
        </div>
    </section>
    <!--================End Portfolio Area =================-->