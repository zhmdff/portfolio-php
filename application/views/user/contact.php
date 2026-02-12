
    <!--================ Start Banner Area =================-->
    <section class="banner_area">
        <div class="banner_inner d-flex align-items-center">
            <div class="container">
                <div class="banner_content text-center">
                    <h2>Contact Us</h2>
                    <div class="page_link">
                        <a href="index.php">Home</a>
                        <a href="contact.php">Contact</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--================ End Banner Area =================-->
    
    <!--================Contact Area =================-->
    <section class="contact_area section_gap">
        <div class="container">
            <div class="row">
                <div class="col-lg-3">
                    <div class="contact_info">
                        <div class="info_item">
                            <i class="fa fa-instagram" aria-hidden="true"></i>
                            <h6><a href="https://www.instagram.com/zhmdff/" target="_blank">zhmdff</a></h6>
                            <p>My Instagram Account</p>
                        </div>
                        <div class="info_item">
                            <i class="fa fa-twitter" aria-hidden="true"></i>
                            <h6><a href="https://twitter.com/zhmdff" target="_blank">zhmdff</a></h6>
                            <p>My Twitter account</p>
                        </div>
                        <div class="info_item">
                            <i class="fa fa-youtube-play" aria-hidden="true"></i>
                            <h6><a href="https://www.youtube.com/channel/UCwSYUDin5Ypn6a3IQ2TkbSQ" target="_blank">Zhmdff</a></h6>
                            <p>My Youtube Channel</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-9">
                    <form class="row contact_form" action="<?php echo base_url('contact_process')?>" method="post" id="contactForm" novalidate="novalidate">
                        <div class="col-md-6">
                            <div class="form-group">
                                <input type="text" class="form-control" id="name" name="name" placeholder="Enter your name">
                            </div>
                            <div class="form-group">
                                <input type="email" class="form-control" id="email" name="email" placeholder="Enter email address">
                            </div>
                            <div class="form-group">
                                <input type="text" class="form-control" id="subject" name="subject" placeholder="Enter Subject">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <textarea class="form-control" name="message" id="message" rows="1" placeholder="Enter Message"></textarea>
                            </div>
                        </div>
                        <div class="col-md-12 text-right">
                            <?php if ($this->session->flashdata('ERROR')){ ?>
                                <div class="alert alert-danger alert-dismissible">
                                    <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                                    <?php echo $this->session->flashdata('ERROR')?>
                                </div>
                            <?php }elseif ($this->session->flashdata('SUCCS')){ ?>
                                <div class="alert alert-success alert-dismissible">
                                    <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                                    <?php echo $this->session->flashdata('SUCCS')?>
                                </div>
                            <?php }  ?>
                            <button type="submit" value="submit" class="primary_btn">
                                <span>Send Message</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
    <!--================Contact Area =================-->
