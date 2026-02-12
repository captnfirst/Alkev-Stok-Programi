<?php

class alkevstokController extends Controller{

    public function loginAction(){
        $data = array();
        if (isset($_POST['eposta']) && isset($_POST['password'])) {
            $alkevstokModel = new alkevstokModel();
            $result = $alkevstokModel->getLoginModel();

            if ($result == "ok") {
                Controller::redirect("/alkevstok/index");
            }else{
                $data['msg'] = $result;
            }
        }
        $this->RenderLayout("login","alkevstok","login",$data);
    }

    public function logoutAction(){
        session_destroy();

        Controller::redirect("/alkevstok/login");
    }

    public function adminekleAction(){
        $data = array();
        $alkevstokModel = new alkevstokModel();
        $data['admin'] = $alkevstokModel->getAdminModel();
        $this->RenderLayout("main","alkevstok","adminekle",$data);
    }

    public function addAdminAction(){
        $alkevstokModel = new alkevstokModel();
        $alkevstokModel->adminekleModel();

        Controller::redirect("/alkevstok/adminekle");
    }

    public function editadminAction($id){
        $data = array();
        $alkevstokModel = new alkevstokModel();
        $data['admin'] = $alkevstokModel->getAdminOneModel($id);
        $this->RenderLayout("main","alkevstok","editadmin",$data);
    }

    public function updateadminAction($id){
        $alkevstokModel = new alkevstokModel();
        $alkevstokModel->updateAdminModel($id);
        Controller::redirect("/alkevstok/editadmin/".$id);
    }

    public function deleteadminAction($id){
        $alkevstokModel = new alkevstokModel();
        $alkevstokModel->deleteAdminModel($id);
        Controller::redirect("/alkevstok/adminekle");
    }

    public function indexAction(){
        $data = array();
        $this->RenderLayout("main","alkevstok","index",$data);
    }

    public function malzemelerAction(){
        $data = array();
        $alkevstokModel = new alkevstokModel();
        $data['malzeme'] = $alkevstokModel->getMalzemelerModel();
        $this->RenderLayout("main","alkevstok","malzemeler",$data);
    }

    public function addmalzemeAction(){
        $alkevstokModel = new alkevstokModel();
        $alkevstokModel->addMalzemeModel();
        Controller::redirect("/alkevstok/malzemeler");
    }

    public function editMalzemeAction($id){
        $data = array();
        $alkevstokModel = new alkevstokModel();
        $data['malzemeler'] = $alkevstokModel->getMalzemelerOneModel($id);
        $data['malzeme'] = $alkevstokModel->getUpdateMalzemelerOneModel($id);
        $this->RenderLayout("main","alkevstok","editmalzeme",$data);
    }

    public function deletemalzemeAction($id){
        $alkevstokModel = new alkevstokModel();
        $alkevstokModel->deleteMalzemelerModel($id);
        Controller::redirect("/alkevstok/malzemeler");
    }

    public function updateMalzemelerAction($id){
        $alkevstokModel = new alkevstokModel();
        $alkevstokModel->updatemalzemelerModel($id);
        Controller::redirect("/alkevstok/editmalzeme/".$id);
    }

    public function deleteupdatemalzemeAction($id){
        $alkevstokModel = new alkevstokModel();
        $alkevstokModel->deleteupdatemalzemeModel($id);
        Controller::redirect("/alkevstok/malzemeler");
    }

    public function kisilerAction(){
        $data = array();
        $alkevstokModel = new alkevstokModel();
        $data['kisi'] = $alkevstokModel->getKisilerModel();
        $this->RenderLayout("main","alkevstok","kisiler",$data);
    }

    public function addkisiAction(){
        $alkevstokModel = new alkevstokModel();
        $alkevstokModel->addKisiModel();
        Controller::redirect("/alkevstok/kisiler");
    }

    public function deletekisiAction($id){
        $alkevstokModel = new alkevstokModel();
        $alkevstokModel->deletekisiModel($id);
        Controller::redirect("/alkevstok/kisiler");
    }

    public function stokAction(){
        $data = array();
        $alkevstokModel = new alkevstokModel();
        $data['kisi'] = $alkevstokModel->getKisilerModel();
        $data['stok'] = $alkevstokModel->getStokModel();
        $this->RenderLayout("main","alkevstok","stok",$data);
    }

    public function addstokAction($id){
        $alkevstokModel = new alkevstokModel();
        $alkevstokModel->addstokModel($id);
        Controller::redirect("/alkevstok/kisi/".$id);
    }

    public function deletestokAction($id){
        $alkevstokModel = new alkevstokModel();
        $alkevstokModel->deleteStokModel($id);
        Controller::redirect("/alkevstok/stok");
    }

    public function kisiAction($id){
        $data = array();
        $alkevstokModel = new alkevstokModel();
        $data['malzemeler'] = $alkevstokModel->getMalzemelerAzModel();
        $data['kisi'] = $alkevstokModel->getKisilerOneModel($id);
        $data['stok'] = $alkevstokModel->getStokOneModel($id);
        $this->RenderLayout("main","alkevstok","kisi",$data);
    }

    public function deletestokkisiAction($id){
        $alkevstokModel = new alkevstokModel();
        $alkevstokModel->deleteStokKisiModel($id);
        Controller::redirect("/alkevstok/stok");
    }

    public function stokToPdfAction() {
        require('fpdf/fpdf.php');

        $alkevstokModel = new alkevstokModel();
        $stokData = $alkevstokModel->getStokModel();

        // PDF başlatma
        $pdf = new FPDF();
        $pdf->AddPage();

        $pdf->AddFont('DejaVu', '', 'DejaVuSans.php');
        $pdf->SetFont('DejaVu', '', 12);

        // Başlık
        $pdf->SetFont('DejaVu', '', 16);
        $pdf->Cell(190, 10, iconv('UTF-8', 'ISO-8859-9', 'Stok Listesi'), 1, 1, 'C');
        $pdf->Ln(10);

        // Tablo başlıkları
        $pdf->SetFont('DejaVu', '', 12);
        $pdf->Cell(50, 10, iconv('UTF-8', 'ISO-8859-9', 'Malzeme Adı'), 1);
        $pdf->Cell(50, 10, iconv('UTF-8', 'ISO-8859-9', 'Kişi Adı'), 1);
        $pdf->Cell(40, 10, 'Stok', 1);
        $pdf->Cell(50, 10, 'Tarih', 1);
        $pdf->Ln();

        // Tablo içeriği
        $pdf->SetFont('DejaVu', '', 12);
        foreach ($stokData as $inventory) {
            $pdf->Cell(50, 10, iconv('UTF-8', 'ISO-8859-9', $inventory['malzeme_adi']), 1);
            $pdf->Cell(50, 10, iconv('UTF-8', 'ISO-8859-9', $inventory['name']), 1);
            $pdf->Cell(40, 10, $inventory['stok_miktari'], 1);
            $pdf->Cell(50, 10, date('d-m-Y', strtotime($inventory['stok_tarihi'])), 1);
            $pdf->Ln();
        }

        // PDF'yi indirme veya görüntüleme
        $pdf->Output('I', 'stok_listesi.pdf');
    }

}