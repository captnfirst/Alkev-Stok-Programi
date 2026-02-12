    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-12">
                        <h1 class="m-0 text-dark">Kişiler</h1>
                    </div><!-- /.col -->
                </div><!-- /.row -->
            </div><!-- /.container-fluid -->
        </div>
        <!-- /.content-header -->

        <!-- Main content -->
        <section class="content">
            <div class="container-fluid">
                <!-- Small boxes (Stat box) -->
                <div class="row">
                    <?php foreach ($data['kisi'] as $kisi):?>
                    <div class="col-lg-4 col-12">
                        <!-- small box -->
                        <div class="small-box bg-success">
                            <div class="inner">
                                <h3><?=$kisi['name']?></h3>
                            </div>
                            <div class="icon">
                                <i class="fas fa-user"></i>
                            </div>
                            <a href="/alkevstok/kisi/<?=$kisi['kisi_id']?>" class="small-box-footer">Seç <i class="fas fa-arrow-circle-right"></i></a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    <!-- ./col -->
                </div>
                <!-- /.row -->
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <table id="example1" class="table table-bordered table-striped">
                                    <thead>
                                    <tr>
                                        <th>Malzeme Adı</th>
                                        <th>Kişi Adı</th>
                                        <th>Stok</th>
                                        <th>Tarih</th>
                                        <?php if(isset($_SESSION['admin']) && $_SESSION['admin']['admin_id'] == 2): ?>
                                            <th>İşlemler</th>
                                        <?php endif; ?>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php foreach ($data['stok'] as $inventory):?>
                                        <tr>
                                            <td><?=$inventory['malzeme_adi']?></td>
                                            <td><?=$inventory['name']?></td>
                                            <td><?=$inventory['stok_miktari']?></td>
                                            <td><?=date('d-m-Y', strtotime($inventory['stok_tarihi']))?></td>
                                            <?php if(isset($_SESSION['admin']) && $_SESSION['admin']['admin_id'] == 2): ?>
                                            <td>
                                                <a href="/alkevstok/deletestok/<?=$inventory['stok_id'];?>" class="btn btn-xm btn-danger"><i class="fa fa-times"></i>Sil</a>
                                            </td>
                                            <?php endif; ?>
                                        </tr>
                                    <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                            <!-- /.card-body -->
                        </div>
                        <!-- /.card -->
                    </div>
                    <!-- /.col -->
                </div>
                <a target="_blank" href="/alkevstok/stoktopdf" class="btn btn-primary">PDF Olarak İndir</a>
            </div><!-- /.container-fluid -->
        </section>
        <!-- /.content -->
    </div>