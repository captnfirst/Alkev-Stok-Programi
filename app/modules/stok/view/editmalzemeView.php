    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-12">
                        <h1>Malzeme Güncelle</h1>
                    </div>
                </div>
            </div><!-- /.container-fluid -->
        </section>

        <!-- Main content -->
        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <!-- left column -->
                    <div class="col-md-12">
                        <!-- Horizontal Form -->
                        <div class="card card-info">
                            <div class="card-header">
                                <h3 class="card-title">Malzeme Güncelleme Form</h3>
                            </div>
                            <!-- /.card-header -->
                            <!-- form start -->
                            <form class="form-horizontal" action="/alkevstok/updatemalzemeler/<?=$data['malzemeler']['malzeme_id']?>" method="post">
                                <div class="card-body">
                                    <div class="form-group row">
                                        <label for="malzeme_adi" class="col-sm-2 col-form-label">Malzeme Adı (Koli-Adet-Kg)</label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" id="malzeme_adi" name="malzeme_adi" value="<?=$data['malzemeler']['malzeme_adi']?>" placeholder="Malzeme Adı (Koli-Adet-Kg)">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="malzeme_update_adedi" class="col-sm-2 col-form-label">(Adet-Koli-Kg)</label>
                                        <div class="col-sm-10">
                                            <input type="number" class="form-control" id="malzeme_update_adedi" name="malzeme_update_adedi" placeholder="(Adet-Koli-Kg)">
                                        </div>
                                    </div>
                                </div>
                                <!-- /.card-body -->
                                <div class="card-footer">
                                    <button type="submit" class="btn btn-info btn-block">Kaydet</button>
                                </div>
                                <!-- /.card-footer -->
                            </form>
                        </div>
                        <!-- /.card -->
                    </div>
                    <!--/.col (left) -->
                </div>
                <!-- /.row -->
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <table id="example1" class="table table-bordered table-striped">
                                    <thead>
                                    <tr>
                                        <th>Malzeme Stok</th>
                                        <th>Tarih</th>
                                        <th>İşlemler</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php foreach ($data['malzeme'] as $material):?>
                                        <tr>
                                            <td><?=$material['malzeme_update_adedi']?></td>
                                            <td><?=date('d-m-Y', strtotime($material['malzeme_tarih']))?></td>
                                            <td>
                                                <a href="/alkevstok/deleteupdatemalzeme/<?=$material['malzeme_update_id'];?>" class="btn btn-xm btn-danger"><i class="fa fa-times"></i>Sil</a>
                                            </td>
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
            </div><!-- /.container-fluid -->
        </section>
        <!-- /.content -->
    </div>
    <!-- /.content-wrapper -->