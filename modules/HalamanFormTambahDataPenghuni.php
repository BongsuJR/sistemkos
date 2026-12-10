<?php
global $app;

if (!$app) {
	exit();
}

class HalamanFormTambahDataPenghuniController {
	private $model;
	private $view;

	public function __construct() {
		$this->model = new HalamanFormTambahDataPenghuniModel();
		$this->view = new HalamanFormTambahDataPenghuniView();
	}

	public function tampil() {
		$this->view->tambah();
	}

	public function simpan() {
		$this->model->simpan();
	}

}


class HalamanFormTambahDataPenghuniModel {
	public function simpan() {
		global $app;
		$idpenghuni = isset($_POST["idpenghuni"]) ? $_POST["idpenghuni"] : "";
		$nama = isset($_POST["nama"]) ? $_POST["nama"] : "";
		$alamat = isset($_POST["alamat"]) ? $_POST["alamat"] : "";
		$nohp = isset($_POST["nohp"]) ? $_POST["nohp"] : "";
		$tglreg = isset($_POST["tglreg"]) ? $_POST["tglreg"] : "";
		$idkamar = isset($_POST["idkamar"]) ? $_POST["idkamar"] : "";

		$sql = "SELECT idpenghuni FROM penghuni WHERE idpenghuni=:idpenghuni";
		$params = array(
			":idpenghuni" => $idpenghuni
		);
		$obj = $app->queryObject($sql, $params);
		if ($obj) {
			$_SESSION['error'] = "ID Penghuni Sudah Ada";
			header("Location:" . $app->domain . "/HalamanFormTambahDataPenghuni/tambah");
		} else {
			$sql = "INSERT INTO penghuni (idpenghuni, nama, alamat, nohp, tglreg, idkamar) VALUES (:idpenghuni, :nama, :alamat, :nohp, :tglreg, :idkamar)";
			$params = array(
				":idpenghuni" => $idpenghuni,
				":nama" => $nama,
				":alamat" => $alamat,
				":nohp" => $nohp,
				":tglreg" => $tglreg,
				":idkamar" => $idkamar
			);
			$app->query($sql, $params);
			$_SESSION['status'] = '<div class="alert alert-success" role="alert"> Data penghuni berhasil disimpan!</div>';
			header("Location:" . $app->domain . "/halamandatapenghuni");
		}
	}
}

class HalamanFormTambahDataPenghuniView {
	
		public function tambah() {
			global $app;
            
			$sql = "SELECT idpenghuni FROM penghuni order by idpenghuni desc";
			$row = $app->queryObject($sql);
			$kode = $row->idpenghuni;
			$urut = substr($kode, 1, 3);
			$tambah = (int) $urut + 1;

			if (strlen($tambah) == 1) {
				$format = "P" . "00" . $tambah;
			} else if (strlen($tambah) == 2) {
				$format = "P" . "0" . $tambah;
			} else if (strlen($tambah) == 3) {
				$format = "P" . $tambah;
			}

			$sql = "SELECT *
        	FROM kamar
        	ORDER BY idkamar";
			$ubah = $app->queryObjects($sql);
			?>
				<title><?php echo $app->app_name . " - Tambah Data Penghuni"; ?></title>
				<div class="pmd-content content-area" style="margin-top:20px;">
					<div class="container-fluid">
						<!-- Title -->
						<h1 class="section-title" id="services">
							<span>Tambah Data Penghuni</span>
						</h1>
						<!--breadcrum start-->
						<ol class="breadcrumb text-left">
							<li><a href="<?php echo $app->domain; ?>">Halaman Utama</a></li>
							<li><a href="<?php echo $app->domain; ?>/halamandatapenghuni">Halaman Data Penghuni</a></li>
							<li class="active">Halaman Form Tambah Data Penghuni</li>
						</ol>

						<?php
						if (isset($_SESSION['error'])) {
						?>
							<div class="col-md-12">
								<div role="alert" class="alert alert-danger alert-dismissible">
									<button aria-label="Close" data-dismiss="alert" class="close" type="button"><span aria-hidden="true">×</span></button>
									<?php echo $_SESSION['error']; ?>
								</div>
							</div>
						<?php
							unset($_SESSION['error']);
						} ?>

						<!--breadcrum end-->
						<!--Form Start-->
						<div class="row">
							<div class="col-md-12">
								<div class="pmd-card pmd-z-depth">
									<div class="pmd-card-body">
										<form action="<?php echo $app->domain; ?>/HalamanFormTambahDataPenghuni/simpan" method="post" class="form-horizontal">
											<div class="form-group pmd-textfield form-group-lg" >
												<label for="idpenghuni" class="control-label">ID Penghuni</label>
												<input type="text" class="form-control" id="idpenghuni" name="idpenghuni" value="<?php echo $format; ?>" required>
											</div>
											<div class="form-group pmd-textfield form-group-lg">
												<label for="nama" class="control-label">Nama</label>
												<input type="text" id="nama" name="nama" class="form-control" required>
											</div>
											<!-- Password Floating Input -->
											<div class="form-group pmd-textfield form-group-lg">
												<label for="alamat" class="control-label">Alamat</label>
												<input id="alamat" class="form-control" name="alamat" type="text" required>
											</div>
											<!-- Buat Alamat -->
											<div class="form-group pmd-textfield form-group-lg">
												<label for="nohp" class="control-label">No HP (Awali : 62)</label>
												<input type="number" name="nohp" class="form-control" required>
											</div>
									<!-- Inputan tglreg -->
											<div class=" form-group pmd-textfield form-group-lg">
												<label for="tglreg" class="control-label">Tanggal Registrasi</label>
												<input type="date" name="tglreg" class="form-control" required>
											</div>

											<div class="form-group pmd-textfield form-group-lg">
												<label for="idkamar" class="control-label">ID Kamar</label>
												<select name="idkamar" class="form-control select2" > 
													
													<?php
													foreach ($ubah as $info) {
													?>
													<option value="<?php echo $info->idkamar; ?>"><?php echo $info->idkamar ?></option>
													<?php
													}
													?>
												</select>
												
											</div>

											<!-- Button Simpan -->
											<div class="form-group pmd-textfield form-group-lg">
												<div class="col-sm-offset-0 col-sm-20">
													<a onclick="history.back()" class="btn btn-primary">Batal</a>
													<button type="submit" class="btn btn-success pmd-ripple-effect">Simpan</button>
												</div>
											</div>
										</form>

<?php
        }
	}
?>