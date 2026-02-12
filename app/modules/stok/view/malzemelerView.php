    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-12">
                        <h1>Malzeme Ekle</h1>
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
                                <h3 class="card-title">Malzeme Form</h3>
                            </div>
                            <!-- /.card-header -->
                            <!-- form start -->
                            <form class="form-horizontal" action="/alkevstok/addmalzeme" method="post">
                                <div class="card-body">
                                    <div class="form-group row">
                                        <label for="malzeme_adi" class="col-sm-2 col-form-label">Malzeme Adı (Koli-Adet-Kg)</label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" id="malzeme_adi" name="malzeme_adi" placeholder="Malzeme Adı (Koli-Adet-Kg)">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="malzeme_stok" class="col-sm-2 col-form-label">(Adet-Koli-Kg) Yukarı Belirt</label>
                                        <div class="col-sm-10">
                                            <input type="number" class="form-control" id="malzeme_stok" name="malzeme_stok" placeholder="(Adet-Koli-Kg) Yukarda Belirtiniz">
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
                                        <th>Malzeme Adı</th>
                                        <th>Stok</th>
                                        <?php if(isset($_SESSION['admin']) && $_SESSION['admin']['admin_id'] == 2): ?>
                                            <th>İşlemler</th>
                                        <?php endif; ?>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php foreach ($data['malzeme'] as $material):?>
                                        <tr>
                                            <td><?=$material['malzeme_adi']?></td>
                                            <td><?=$material['malzeme_stok']?></td>
                                            <?php if(isset($_SESSION['admin']) && $_SESSION['admin']['admin_id'] == 2): ?>
                                            <td>
                                                <a href="/alkevstok/editmalzeme/<?=$material['malzeme_id'];?>" class="btn btn-xm btn-info"><i class="fa fa-edit"></i>Güncelle</a>
                                                <a href="/alkevstok/deletemalzeme/<?=$material['malzeme_id'];?>" class="btn btn-xm btn-danger"><i class="fa fa-times"></i>Sil</a>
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
            </div><!-- /.container-fluid -->
        </section>
        <!-- /.content -->
    </div>
    <!-- /.content-wrapper -->