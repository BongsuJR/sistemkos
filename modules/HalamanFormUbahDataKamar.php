<?php
global $app;

if (!$app) {
	exit();
} 

class HalamanFormUbahDataKamarController {
	private $model;
	private $view;
	
	public function __construct() {
		$this->model = new HalamanFormUbahDataKamarModel();
		$this->view = new HalamanFormUbahDataKamarView();    
	}

	public function tampil($id) {
		$this->view->tampil($this->model->pilih($id));
	}

	public function perbarui() {
		$this->model->perbarui();
	}
	
}


class HalamanFormUbahDataKamarModel {

    public function pilih($id) {
		global $app;
		$sql = "SELECT * FROM `kamar` WHERE idkamar=?";
		$params = array ($id);
		$row = $app->queryObject($sql, $params);
		return $row;
	}

    public function perbarui() {
		global $app;
		$idkamar = isset($_POST["idkamar"]) ? $_POST["idkamar"] : "";
		$lantai = isset($_POST["lantai"]) ? $_POST["lantai"] : "";
		$kapasitas = isset($_POST["kapasitas"]) ? $_POST["kapasitas"] : "1";
		$fasilitas = isset($_POST["fasilitas"]) ? $_POST["fasilitas"] : "";
		$tarif = isset($_POST["tarif"]) ? $_POST["tarif"] : "";
		
		
		$sql = "UPDATE kamar SET lantai=:lantai, kapasitas=:kapasitas, fasilitas=:fasilitas, tarif=:tarif WHERE idkamar=:idkamar";
			$params = array(
			":idkamar" => $idkamar,
			":lantai" => $lantai,
			":kapasitas" => $kapasitas,
			":fasilitas" => $fasilitas,
			":tarif" => $tarif
		);
		$app->query($sql, $params);
		$_SESSION['status'] = '<div class="alert alert-success" role="alert"> Data kamar berhasil diubah!</div>';
		header("Location:".$app->domain."/halamandatakamar");
	}

}

class HalamanFormUbahDataKamarView {
	
	public function tampil($row) {
        global $app;
    ?>
        
        <title><?php echo $app->app_name . " - Ubah Data" . " - " . $row->idkamar; ?></title>
        <div class="pmd-content content-area" style="margin-top:20px;">
            <div class="container-fluid">
                <!-- Title -->
                <h1 class="section-title" id="services">
                    <span>Ubah Data kamar</span>
                </h1>
                <!--breadcrum start-->
                <ol class="breadcrumb text-left">
                    <li><a href="<?php echo $app->domain; ?>">Halaman Utama</a></li>
                    <li><a href="<?php echo $app->domain; ?>/halamandatakamar">Halaman Data Kamar</a></li>
                    <li class="active">Halaman Form Ubah Data Kamar</li>
                </ol>
                <div class="col-md-12">
                                <form class="form-horizontal" method="POST" action="<?php echo $app->domain; ?>/halamanformubahdatakamar/perbarui">
                                <input type="hidden" name="idkamar" value="<?php echo $row->idkamar; ?>" readonly>
                                <div class="pmd-card pmd-z-depth pmd-card-custom-form">
                                    <div class="pmd-card-body" style="margin-left:15px; margin-top:30px; margin-right:15px; margin-bottom:30px"> 
                                        <!-- Regular Floating Input -->
                                        <div class="form-group pmd-textfield form-group-lg">
                                            <label for="idkamar" class="control-label">ID Kamar</label>
                                            <input type="text" id="idkamar" name="idkamar" class="form-control" value="<?php echo $row->idkamar; ?>" readonly disabled>
                                            </div>
                                        <div class="form-group pmd-textfield form-group-lg">
                                            <label for="lantai" class="control-label">Lantai</label>
                                            <input type="number" id="lantai" name="lantai" class="form-control" value="<?php echo $row->lantai; ?>" required>
                                            </div>
                                        <!-- Password Floating Input -->
                                        <div class="form-group pmd-textfield form-group-lg">
                                            <label for="kapasitas" class="control-label">Kapasitas</label>
                                            <input id="kapasitas" class="form-control" name="kapasitas" type="text" value="<?php echo $row->kapasitas; ?>" readonly disabled>
                                            </div>
                                        <!-- Buat Alamat -->
                                        <div class="form-group pmd-textfield form-group-lg">
                                            <label for="fasilitas" class="control-label">Fasilitas</label>
                                            <input type="fasilitas" name="fasilitas" class="form-control" value="<?php echo $row->fasilitas; ?>" required>
                                        </div>
                                        <!-- Inputan tarif -->
                                        <div class="form-group pmd-textfield form-group-lg">
                                            <label for="tarif" class="control-label">Tarif</label>
                                            <input type="number" name="tarif" class="form-control" value="<?php echo $row->tarif; ?>" required>
                                        </div>
                                        <!-- Button Simpan -->
                                        <div class="form-group">
                                            <a onclick="history.back()" class="btn btn-primary">Batal</a>
                                            <button type="submit" class="btn btn-success pmd-ripple-effect">Simpan</button>
                                </div>
                            </div>
                        </div><!-- end Text fields example -->
    
<?php
    }		
}
?>