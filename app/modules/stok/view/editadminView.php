<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-12">
                    <h1>Admin Güncelle</h1>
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
                    <div class="card card-danger">
                        <div class="card-header">
                            <h3 class="card-title">Admin Güncelleme Form</h3>
                        </div>
                        <!-- /.card-header -->
                        <!-- form start -->
                        <form class="form-horizontal" action="/alkevstok/updateadmin/<?=$data['admin']['admin_id']?>" method="post">
                            <div class="card-body">
                                <div class="form-group row">
                                    <label for="isim" class="col-sm-2 col-form-label">Ad Soyad</label>
                                    <div class="col-sm-10">
                                        <input type="text" class="form-control" id="isim" name="name" value="<?=$data['admin']['name']?>" placeholder="İsim">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="eposta" class="col-sm-2 col-form-label">Eposta</label>
                                    <div class="col-sm-10">
                                        <input type="email" class="form-control" id="eposta" name="eposta" value="<?=base64_decode($data['admin']['eposta'])?>" placeholder="Eposta">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="sifre" class="col-sm-2 col-form-label">Şifre</label>
                                    <div class="col-sm-10">
                                        <input type="password" class="form-control" id="sifre" name="password" value="<?=base64_decode($data['admin']['password'])?>" placeholder="Şifre">
                                    </div>
                                </div>
                            </div>
                            <!-- /.card-body -->
                            <div class="card-footer">
                                <button type="submit" class="btn btn-danger btn-block">Kaydet</button>
                            </div>
                            <!-- /.card-footer -->
                        </form>
                    </div>
                    <!-- /.card -->
                </div>
                <!--/.col (left) -->
            </div>
            <!-- /.row -->
        </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
</div>
<!-- /.content-wrapper -->