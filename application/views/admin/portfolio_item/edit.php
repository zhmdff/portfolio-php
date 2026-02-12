<?php $directory = base_url('public/admin/') ?>
<?php $this->load->view('admin/includes/header') ?>
<?php $this->load->view('admin/includes/sidebar') ?>

<div id="main">
    <div class="page-heading">
        <header class="mb-3">
            <a href="#" class="burger-btn d-block d-xl-none">
                <i class="bi bi-justify fs-3"></i>
            </a>
        </header>



        <div class="page-heading">
            <?php $this->load->view('admin/includes/page_title')?>
            <section class="section">
                <div class="card">
                    <div class="card-header">
                        <span style="font-weight: bold; font-size: 20px">Add Item</span>
                        <a href="<?php echo base_url('admin_portfolio_list')?>"><button type="button" class="btn btn-secondary" style="float: right">Back</button></a>
                    </div>
                    <div class="card-body">

                        <form action="<?php echo base_url('admin_portfolio_edit_act/'.$single_item['item_id'])?>" method="POST" enctype="multipart/form-data">

                            <fieldset class="form-group  col-xs-12 col-sm-3 col-md-3 col-lg-3" style="float: left;  margin: 0px 10px 0px 0px;">
                                <label for="title">Title</label>
                                <input type="text" class="form-control" id="title" name="item_title" value="<?php echo $single_item['item_title'] ?>" required>
                            </fieldset>

                            <fieldset class="form-group  col-xs-12 col-sm-3 col-md-3 col-lg-3" style="float: left;  margin: 0px 10px;">
                                <label for="client">Client</label>
                                <input type="text" class="form-control" id="client" name="item_client" value="<?php echo $single_item['item_client'] ?>" required>
                            </fieldset>

                            <fieldset class="form-group  col-xs-12 col-sm-4 col-md-4 col-lg-4" style="float: left;  margin: 0px 10px;">
                                <label for="website">Website</label>
                                <input type="text" class="form-control" id="website" name="item_website" value="<?php echo $single_item['item_website'] ?>" required>
                            </fieldset>

                            <br><br><br>

                            <div class="form-group mb-3">
                                <label for="exampleFormControlTextarea2" class="form-label">Details</label>
                                <textarea class="form-control" id="exampleFormControlTextarea2" rows="3" name="item_details" required><?php echo $single_item['item_details']; ?></textarea>
                            </div>

                            <div class="form-group mb-3">
                                <label for="exampleFormControlTextarea1" class="form-label">Description</label>
                                <textarea class="form-control" id="exampleFormControlTextarea1" rows="3" name="item_description" required><?php echo $single_item['item_description']; ?></textarea>
                            </div>

                            <fieldset class="form-group  col-xs-12 col-sm-4 col-md-4 col-lg-4" style="float: left;  margin: 0px 10px 0px 0px;">
                                <label for="datefield">Completion Date</label>
                                <input type="date" name="item_date" id="datefield" class="form-control" value="<?php echo $single_item['item_date']; ?>">
                            </fieldset>

                            <fieldset class="form-group  col-xs-12 col-sm-4 col-md-4 col-lg-4" style="float: left;  margin: 0px 10px;">
                                <label for="Status">Status</label>
                                <select class="form-select" id="Status"  name="item_status" required>
                                    <option <?php if ($single_item['item_status'] == ""){echo "SELECTED";} ?> value="">Choose...</option>
                                    <option <?php if ($single_item['item_status'] == "Completed"){echo "SELECTED";} ?> value="Completed">Completed</option>
                                    <option <?php if ($single_item['item_status'] == "in progress"){echo "SELECTED";} ?> value="in progress">in progress</option>
                                </select>
                            </fieldset>

                            <fieldset class="form-group  col-xs-12 col-sm-2 col-md-2 col-lg-2" style="float: left;  margin: 0px 10px;">
                                <label for="img" style=" margin-top: 15px">
                                    <i class="bi bi-image" style="font-size: 45px;cursor: pointer"></i>
                                    <input type="file" id="img" name="item_file" hidden>
                                    <?php if ($single_item['item_file']){ ?>
                                        <img src="<?php echo base_url('uploads/portfolio/'. $single_item['item_file'])?>" alt="" style="width: 45px ;height: 45px ;border-radius: 6px;object-fit: cover; -webkit-filter: drop-shadow(5px 5px 5px #666666);filter: drop-shadow(5px 5px 5px #666666); margin-bottom: 35px; margin-left: 10px">
                                    <?php }else{ ?>
                                        <img width="50px" src="<?php echo base_url('public/user/assets/img/no-image.png') ?>" alt="user1" style="width: 45px ;height: 45px ;border-radius: 6px;object-fit: cover; -webkit-filter: drop-shadow(5px 5px 5px #666666);filter: drop-shadow(5px 5px 5px #666666); margin-bottom: 35px; margin-left: 10px">
                                    <?php } ?>
                                </label>
                            </fieldset>

                            <button type="submit" class="btn btn-success" style="float: right; margin-top: 30px";>Update</button>


                        </form>
                    </div>
                </div>
            </section>
        </div>
    </div>
</div>

<?php $this->load->view('admin/includes/footer') ?>
<?php $this->load->view('admin/includes/footerStyle') ?>

<script>
    var today = new Date();
    var dd = today.getDate();
    var mm = today.getMonth() + 1; //January is 0!
    var yyyy = today.getFullYear();

    if (dd < 10) {
        dd = '0' + dd;
    }

    if (mm < 10) {
        mm = '0' + mm;
    }

    today = yyyy + '-' + mm + '-' + dd;
    document.getElementById("datefield").setAttribute("max", today);
</script>

<script>

    $('#select_box').change(function () {
        var select=$(this).find(':selected').val();
        $(".hide").hide();
        $('#' + select).show();

    }).change();

</script>
