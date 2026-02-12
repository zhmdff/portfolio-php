<?php $directory = base_url('public/admin/') ?>
<?php $this->load->view('admin/includes/header') ?>
<?php $this->load->view('admin/includes/sidebar') ?>

        <div id="main">
            <header class="mb-3">
                <a href="#" class="burger-btn d-block d-xl-none">
                    <i class="bi bi-justify fs-3"></i>
                </a>
            </header>
            <div class="page-heading">
                <?php $this->load->view('admin/includes/page_title')?>
                </div>
                <section class="section">
                    <div class="card">
                        <div class="card-header">
                            <span style="font-weight: bold; font-size: 20px">Item List</span>
                            <a href="<?php echo base_url('admin_portfolio_add')?>"><button class="btn btn-success" style="float: right">Add Portfolio Item</button></a>
                        </div>
                        <div class="card-body">
                            <table class="table table-striped" id="table1">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Client</th>
                                        <th>Details</th>
                                        <th>Status</th>
                                        <th>Img</th>
                                        <th>Tools</th>
                                    </tr>
                                </thead>
                                <tbody>

                                <?php foreach ($all_items as $item){ ?>
                                    <tr>
                                        <td><?php echo $item['item_title'] ?></td>
                                        <td><?php echo $item['item_client'] ?></td>
                                        <td><?php echo $item['item_details'] ?></td>
                                        <td>
                                            <?php if ($item['item_status'] == 'Completed'){ ?>
                                                <span class="badge bg-success"><?php echo $item['item_status'] ?></span>
                                            <?php }else{ ?>
                                                <span class="badge bg-primary"><?php echo $item['item_status'] ?></span>
                                            <?php } ?>
                                        </td>

                                        <td>
                                            <?php if ($item['item_file']){ ?>
                                                <img src="<?php echo base_url('uploads/portfolio/'.$item['item_file']) ?>" alt="user1" style="width: 60px ;height: 60px ;border-radius: 6px;object-fit: cover; -webkit-filter: drop-shadow(5px 5px 5px #666666);filter: drop-shadow(5px 5px 5px #666666);">
                                            <?php }else{ ?>
                                                <img width="50px" src="<?php echo base_url('public/user/assets/img/no-image.png') ?>" alt="user1" style="width: 60px ;height: 60px ;border-radius: 6px;object-fit: cover; -webkit-filter: drop-shadow(5px 5px 5px #666666);filter: drop-shadow(5px 5px 5px #666666);">
                                            <?php } ?>
                                        </td>
                                        <td>
                                            <a style="color: black" href="<?php echo base_url('admin_portfolio_view/'.$item['item_id']) ?>">
                                                <i class="bi bi-eye" style="font-size: 20px"></i>
                                            </a>
                                            /
                                            <a style="color: black" href="<?php echo base_url('admin_portfolio_edit/'.$item['item_id']) ?>">
                                                <i class="bi bi-pen" style="font-size: 20px"></i>
                                            </a>
                                            /
                                            <a onclick="return confirm('Melumat silinecek! Davam edilsin?')" style="color: black" href="<?php echo base_url('admin_portfolio_delete/'.$item['item_id']) ?>">
                                                <i class="bi bi-trash" style="font-size: 20px"></i>
                                            </a>
                                        </td>
                                    </tr>

                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                </section>
            </div>

<?php $this->load->view('admin/includes/footer') ?>
<?php $this->load->view('admin/includes/footerStyle') ?>


    <script>
        // Simple Datatable
        let table1 = document.querySelector('#table1');
        let dataTable = new simpleDatatables.DataTable(table1);
    </script>
</body>

</html>