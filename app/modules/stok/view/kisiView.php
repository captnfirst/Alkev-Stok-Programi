    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-12">
                        <h1>Stok</h1>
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
                        <div class="card card-success">
                            <div class="card-header">
                                <h3 class="card-title">Stok Form</h3>
                            </div>
                            <!-- /.card-header -->
                            <!-- form start -->
                            <form class="form-horizontal" action="/alkevstok/addstok/<?=$data['kisi']['kisi_id']?>" method="post">
                                <div class="card-body">
                                    <div class="form-group row">
                                        <label for="malzeme_adi" class="col-sm-2 col-form-label">Malzeme Adı (Koli-Adet-Kg)</label>
                                        <div class="col-sm-10">
                                            <select class="form-control" name="malzeme_adi">
                                                <?php foreach ($data['malzemeler'] as $material):?>
                                                    <option value="<?=$material['malzeme_id'];?>"><?=$material['malzeme_adi'];?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="stok_miktari" class="col-sm-2 col-form-label">(Adet-Koli-Kg)</label>
                                        <div class="col-sm-10">
                                            <input type="number" class="form-control" id="stok_miktari" name="stok_miktari" placeholder="(Adet-Koli-Kg)">
                                        </div>
                                    </div>
                                </div>
                                <!-- /.card-body -->
                                <div class="card-footer">
                                    <button type="submit" class="btn btn-success btn-block">Stoktan Düş</button>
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
                                                <a href="/alkevstok/deletestokkisi/<?=$inventory['stok_id'];?>" class="btn btn-xm btn-danger"><i class="fa fa-times"></i>Sil</a>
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