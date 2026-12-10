<?php
global $app;

if (!$app) {
	exit();
}

class HalamanFormUbahDataPenghuniController {
	private $model;
	private $view;

	public function __construct() {
		$this->model = new HalamanFormUbahDataPenghuniModel();
		$this->view = new HalamanFormUbahDataPenghuniView();
	}

	public function tampil($id) {
		$this->view->tampil($this->model->pilih($id));
	}

	public function perbarui() {
		$this->model->perbarui();
	}

}


class HalamanFormUbahDataPenghuniModel {

	public function pilih($id) {
		global $app;
		$sql = "SELECT * FROM `penghuni` WHERE idpenghuni=?";
		$params = array($id);
		$row = $app->queryObject($sql, $params);
		return $row;
	}

	public function perbarui() {
		global $app;
		$idpenghuni = isset($_POST["idpenghuni"]) ? $_POST["idpenghuni"] : "";
		$nama = isset($_POST["nama"]) ? $_POST["nama"] : "";
		$alamat = isset($_POST["alamat"]) ? $_POST["alamat"] : "";
		$nohp = isset($_POST["nohp"]) ? $_POST["nohp"] : "";
		$tglreg = isset($_POST["tglreg"]) ? $_POST["tglreg"] : "";
		$idkamar = isset($_POST["idkamar"]) ? $_POST["idkamar"] : "";


		$sql = "UPDATE penghuni SET nama=:nama, alamat=:alamat, nohp=:nohp, tglreg=:tglreg, idkamar=:idkamar WHERE idpenghuni=:idpenghuni";
		$params = array(
			":idpenghuni" => $idpenghuni,
			":nama" => $nama,
			":alamat" => $alamat,
			":nohp" => $nohp,
			":tglreg" => $tglreg,
			":idkamar" => $idkamar
		);
		$app->query($sql, $params);
		$_SESSION['status'] = '<div class="alert alert-success" role="alert"> Data penghuni berhasil diubah!</div>';
		header("Location:" . $app->domain . "/halamandatapenghuni");
	}

	
}

class HalamanFormUbahDataPenghuniView {
	public function tampil($row) {
		global $app;

		$sql = "SELECT *
        FROM kamar
        ORDER BY idkamar";
		$ubah = $app->queryObjects($sql);
	?>
	
		<title><?php echo $app->app_name . " - Ubah Data" . " - " . $row->idpenghuni; ?></title>
		<div class="pmd-content content-area" style="margin-top:20px;">
			<div class="container-fluid">
				<!-- Title -->
				<h1 class="section-title" id="services">
					<span>Ubah Data Penghuni</span>
				</h1>
				<!--breadcrum start-->
				<ol class="breadcrumb text-left">
					<li><a href="<?php echo $app->domain; ?>">Halaman Utama</a></li>
					<li><a href="<?php echo $app->domain; ?>/halamandatapenghuni">Halaman Data Penghuni</a></li>
					<li class="active">Halaman Form Ubah Data Penghuni</li>
				</ol>
				<div class="col-md-12">
					<form class="form-horizontal" method="POST" action="<?php echo $app->domain; ?>/HalamanFormUbahDataPenghuni/perbarui">
						<input type="hidden" name="idpenghuni" value="<?php echo $row->idpenghuni; ?>" readonly>
						<div class="pmd-card pmd-z-depth pmd-card-custom-form">
							<div class="pmd-card-body" style="margin-left:15px; margin-top:30px; margin-right:15px; margin-bottom:30px">

								<div class="form-group pmd-textfield form-group-lg">
									<label for="idpenghuni" class="control-label">ID Penghuni</label>
									<input type="text" id="idpenghuni" name="idpenghuni" class="form-control" value="<?php echo $row->idpenghuni; ?>" readonly disabled>
								</div>
								<div class="form-group pmd-textfield form-group-lg">
									<label for="nama" class="control-label">Nama</label>
									<input type="text" id="nama" name="nama" class="form-control" value="<?php echo $row->nama; ?>" required>
								</div>

								<div class="form-group pmd-textfield form-group-lg">
									<label for="alamat" class="control-label">Alamat</label>
									<input id="alamat" class="form-control" name="alamat" type="text" value="<?php echo $row->alamat; ?>" required>
								</div>

								<div class="form-group pmd-textfield form-group-lg">
									<label for="nohp" class="control-label">No HP (Awali : 62)</label>
									<input type="number" name="nohp" class="form-control" value="<?php echo $row->nohp; ?>" required>
								</div>

								<div class="form-group pmd-textfield form-group-lg">
									<label for="tglreg" class="control-label">Tanggal Registrasi</label>
									<input type="date" name="tglreg" class="form-control" value="<?php echo $row->tglreg; ?>" required>
								</div>

								<div class="form-group pmd-textfield form-group-lg">
									<label for="idkamar" class="control-label">ID Kamar</label>
									<select name="idkamar" class="form-control select2" > 
										<?php
										foreach ($ubah as $info) {
										?>
													<option value="<?php echo $info->idkamar; ?>"><?php echo $info->idkamar ?></option>
													 <!-- <option value="K002">K002</option>
													<option value="K003">K003</option> -->
										<?php
										}
										?>
									</select>
								</div>
								<!-- Button Simpan -->
								<div class="form-group">
										<a onclick="history.back()" class="btn btn-primary">Batal</a>
										<button type="submit" class="btn btn-success pmd-ripple-effect">Simpan</button>
								</div>
							</div>
						</div>
					</form>
				</div>
			</div>
		</div>
		<!-- end Text fields example -->

<?php
		}
		
	}
?>