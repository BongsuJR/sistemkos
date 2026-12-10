<?php
global $app;

if (!$app) {
	exit();
} 

class HalamanFormTambahDataKamarController {
	private $model;
	private $view;
	
	public function __construct() {
		$this->model = new HalamanFormTambahDataKamarModel();
		$this->view = new HalamanFormTambahDataKamarView();    
	}

	public function tampil() {
		$this->view->tampil();
	}

	public function simpan() {
		$this->model->simpan();
	}
	
}


class HalamanFormTambahDataKamarModel {



	public function simpan() {
		global $app;
		$idkamar = isset($_POST["idkamar"]) ? $_POST["idkamar"] : "";
		$lantai = isset($_POST["lantai"]) ? $_POST["lantai"] : "";
		$kapasitas = isset($_POST["kapasitas"]) ? $_POST["kapasitas"] : "1";
		$fasilitas = isset($_POST["fasilitas"]) ? $_POST["fasilitas"] : "";
		$tarif = isset($_POST["tarif"]) ? $_POST["tarif"] : "";

		$sql = "SELECT idkamar FROM kamar WHERE idkamar=:idkamar";
        $params = array(
            ":idkamar" => $idkamar
		);
		$obj = $app->queryObject($sql, $params);
        if ($obj) {
            $_SESSION['error'] = "ID Kamar Sudah Ada";
            header("Location:".$app->domain."/halamandatakamar/tambah");
        } else {
		$sql = "INSERT INTO kamar (idkamar, lantai, kapasitas, fasilitas, tarif) VALUES (:idkamar, :lantai, :kapasitas, :fasilitas, :tarif)";
			$params = array(
			":idkamar" => $idkamar,
			":lantai" => $lantai,
			":kapasitas" => $kapasitas,
			":fasilitas" => $fasilitas,
			":tarif" => $tarif
		);
		$app->query($sql, $params);
		$_SESSION['status'] ='<div class="alert alert-success" role="alert"> Data kamar berhasil disimpan!</div>';
		header("Location:".$app->domain."/halamandatakamar");
	}
}
}

class HalamanFormTambahDataKamarView {
	
	public function tampil() {
		global $app;
		
  
	$sql = "SELECT idkamar FROM kamar order by idkamar desc";
	$row = $app->queryObject($sql);
	$kode = $row->idkamar;
	$urut = substr($kode, 1, 3);
	$tambah = (int) $urut + 1;

	if (strlen($tambah) == 1){
	$format = "K"."00".$tambah;
 	}else if (strlen($tambah) == 2){
 	$format = "K"."0".$tambah;
			}else if (strlen($tambah) == 3){
			$format = "K".$tambah;
				}
		?>
		<title><?php echo $app->app_name . " - Tambah Data kamar"; ?></title>
		<div class="pmd-content content-area" style="margin-top:20px;">
        <div class="container-fluid">
            <!-- Title -->
			<h1 class="section-title" id="services">
				<span>Tambah Data Kamar</span>
			</h1>
			<!--breadcrum start-->
			<ol class="breadcrumb text-left">
			  <li><a href="<?php echo $app->domain; ?>">Halaman Utama</a></li>
			  <li><a href="<?php echo $app->domain; ?>/halamandatakamar">Halaman Data Kamar</a></li>
			  <li class="active">Halaman Form Tambah Data Kamar</li>
			</ol>

			<?php 
            if(isset($_SESSION['error']))
            {
                ?>                  
                                    <div class="col-md-12">
									<div role="alert" class="alert alert-danger alert-dismissible">
										<button aria-label="Close" data-dismiss="alert" class="close" type="button"><span aria-hidden="true">×</span></button>
                                        <?php echo $_SESSION['error']; ?> </div> </div>
                <?php
                unset($_SESSION['error']);
            } ?>



			<!--breadcrum end-->
			<!--Form Start-->
			<div class="row">
				<div class="col-md-12">
					<div class="pmd-card pmd-z-depth">
						<div class="pmd-card-body">
							<form action="<?php echo $app->domain; ?>/halamanformtambahdatakamar/simpan" method="post" class="form-horizontal">
									<div class="form-group pmd-textfield form-group-lg">
										<label for="idkamar" class="control-label">ID Kamar</label>
										<input type="text" class="form-control" id="idkamar" name="idkamar" value="<?php echo $format;?>" required>
									</div>
									<div class="form-group pmd-textfield form-group-lg">
										<label for="lantai" class="control-label">Lantai</label>
										<input type="number" id="lantai" name="lantai" placeholder="Lantai" class="form-control" required>
									</div>
									<!-- Password Floating Input -->
									<div class="form-group pmd-textfield form-group-lg">
										<label for="kapasitas" class="control-label">Kapasitas</label>
										<input id="kapasitas" class="form-control" name="kapasitas" placeholder="Kapasitas" type="number" value="1" required readonly>
									</div>
                                    <!-- Buat Alamat -->
									<div class="form-group pmd-textfield form-group-lg">
										<label for="fasilitas" class="control-label">Fasilitas</label>
										<input type="text" name="fasilitas" class="form-control" placeholder="Fasilitas" required>
									</div>
									<!-- Inputan tarif -->
									<div class="form-group pmd-textfield form-group-lg">
										<label for="tarif" class="control-label">Tarif</label>
										<input type="number" name="tarif" class="form-control" placeholder="Tarif" required>
									</div>
								<!-- Button Simpan -->
									<div class="form-group">
									<div class="col-sm-offset-0 col-sm-10">
										<a onclick="history.back()" class="btn btn-primary">Batal</a>
										<button type="submit" class="btn btn-success">Simpan</button>
										
									</div>
									
									</div>

<?php
	}
		
}
?>