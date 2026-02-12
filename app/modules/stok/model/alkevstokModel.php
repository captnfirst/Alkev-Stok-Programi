<?php
class alkevstokModel extends Model{

    public function getLoginModel(){
        $this->db->where("eposta", base64_encode($_POST['eposta']));
        $this->db->where("password", base64_encode($_POST['password']));
        $kullanici = $this->db->getOne('admin');

        if (isset($kullanici['admin_id'])) {
            $_SESSION['admin'] = $kullanici;
            return "ok";
        }
        return "kullanıcı yok";
    }

    public function adminekleModel(){
        $insert = array();
        $insert['name']     = $_POST['name'];
        $insert['eposta']   = base64_encode($_POST['eposta']);
        $insert['password'] = base64_encode($_POST['password']);

        $this->db->insert("admin",$insert);
    }

    public function getAdminModel(){
        return $this->db->get("admin");
    }

    public function getAdminOneModel($id){
        $this->db->where("admin_id",$id);
        return $this->db->getOne("admin");
    }

    public function updateAdminModel($id){
        $update = array();
        $update['name']      = $_POST['name'];
        $update['eposta']    = base64_encode($_POST['eposta']);
        $update['password']  = base64_encode($_POST['password']);

        $this->db->where("admin_id",$id);
        $this->db->update("admin",$update);
    }

    public function deleteAdminModel($id){
        $this->db->where("admin_id",$id);
        return $this->db->delete("admin");
    }

    public function getMalzemelerModel(){
        return $this->db->get("malzemeler");
    }

    public function getMalzemelerAzModel(){
        $this->db->orderBy("malzeme_adi", "ASC");
        return $this->db->get("malzemeler");
    }

    public function getMalzemelerOneModel($id){
        $this->db->where("malzeme_id",$id);
        return $this->db->getOne("malzemeler");
    }

    public function addMalzemeModel(){
        $insert = array();
        $insert['malzeme_adi']  = $_POST['malzeme_adi'];
        $insert['malzeme_stok'] = $_POST['malzeme_stok'];
        $this->db->insert("malzemeler",$insert);
    }

    public function addKisiModel(){
        $insert = array();
        $insert['name']  = $_POST['name'];
        $this->db->insert("kisiler",$insert);
    }

    public function getKisilerModel(){
        return $this->db->get("kisiler");
    }

    public function getKisilerOneModel($id){
        $this->db->where("kisi_id",$id);
        return $this->db->getOne("kisiler");
    }

    public function updatemalzemelerModel($id){
        $this->db->where("malzeme_id",$id);
        $stok = $this->db->getOne("malzemeler");

        $insert = array();
        $insert['malzeme_id']  = $stok['malzeme_id'];
        $insert['malzeme_update_adedi'] = $_POST['malzeme_update_adedi'];
        $insert['malzeme_tarih'] = date('Y-m-d');
        $this->db->insert("malzeme_update",$insert);

        $update = array();
        $this->db->where("malzemeler.malzeme_id",$id);
        $this->db->join('malzeme_update','malzeme_update.malzeme_id=malzemeler.malzeme_id');
        $update['malzeme_adi']  = $_POST['malzeme_adi'];
        $update['malzeme_stok'] = $stok['malzeme_stok'] + $_POST['malzeme_update_adedi'];
        $this->db->update("malzemeler",$update);
    }

    public function deleteMalzemelerModel($id){
        $this->db->where("malzeme_id",$id);
        return $this->db->delete("malzemeler");
    }

    public function deleteupdatemalzemeModel($id){
        $this->db->where("malzeme_update_id", $id);
        $stokupdate = $this->db->getOne("malzeme_update");

        $this->db->where("malzeme_id", $stokupdate['malzeme_id']);
        $stok = $this->db->getOne("malzemeler");

        $newStok = $stok['malzeme_stok'] - $stokupdate['malzeme_update_adedi'];

        $update = array();
        $update['malzeme_stok'] = $newStok;
        $this->db->where("malzeme_id", $stokupdate['malzeme_id']);
        $this->db->update("malzemeler", $update);

        $this->db->where("malzeme_update_id", $id);
        return $this->db->delete("malzeme_update");
    }

    public function getUpdateMalzemelerOneModel($id){
        $this->db->where("malzeme_update.malzeme_id",$id);
        $this->db->join('malzemeler','malzemeler.malzeme_id=malzeme_update.malzeme_id');
        return $this->db->get("malzeme_update");
    }

    public function deletekisiModel($id){
        $this->db->where("kisi_id",$id);
        return $this->db->delete("kisiler");
    }

    public function addstokModel($kisi_id){
        $malzeme_id = $_POST['malzeme_adi'];
        $stok_miktari = $_POST['stok_miktari'];

        $data = array(
            "malzeme_id" => $malzeme_id,
            "kisi_id" => $kisi_id,
            "stok_miktari" => $stok_miktari,
            "stok_tarihi" => date("Y-m-d")
        );

        $this->db->insert("stok", $data);

        $this->db->where("malzeme_id", $malzeme_id);
        $malzeme = $this->db->getOne("malzemeler");

        $newStok = $malzeme['malzeme_stok'] - $stok_miktari;

        $update = array("malzeme_stok" => $newStok);
        $this->db->where("malzeme_id", $malzeme_id);
        $this->db->update("malzemeler", $update);
    }

    public function getStokOneModel($id){
        $this->db->where("stok.kisi_id", $id);
        $this->db->join("kisiler", "kisiler.kisi_id = stok.kisi_id");
        $this->db->join("malzemeler", "malzemeler.malzeme_id = stok.malzeme_id");
        return $this->db->get("stok");
    }

    public function getStokModel(){
        $this->db->join("kisiler", "kisiler.kisi_id = stok.kisi_id");
        $this->db->join("malzemeler", "malzemeler.malzeme_id = stok.malzeme_id");
        return $this->db->get("stok");
    }

    public function deleteStokModel($stok_id){
        $this->db->where("stok_id", $stok_id);
        $stok = $this->db->getOne("stok");

        $this->db->where("malzeme_id", $stok['malzeme_id']);
        $malzeme = $this->db->getOne("malzemeler");

        $newStok = $malzeme['malzeme_stok'] + $stok['stok_miktari'];

        $update = array("malzeme_stok" => $newStok);
        $this->db->where("malzeme_id", $stok['malzeme_id']);
        $this->db->update("malzemeler", $update);

        $this->db->where("stok_id", $stok_id);
        $this->db->delete("stok");
    }

    public function deleteStokKisiModel($stok_id){
        $this->db->where("stok_id", $stok_id);
        $stok = $this->db->getOne("stok");

        $this->db->where("malzeme_id", $stok['malzeme_id']);
        $malzeme = $this->db->getOne("malzemeler");

        $newStok = $malzeme['malzeme_stok'] + $stok['stok_miktari'];

        $update = array("malzeme_stok" => $newStok);
        $this->db->where("malzeme_id", $stok['malzeme_id']);
        $this->db->update("malzemeler", $update);

        $this->db->where("stok_id", $stok_id);
        $this->db->delete("stok");
    }

}