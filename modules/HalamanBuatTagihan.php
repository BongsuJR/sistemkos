<?php
global $app;

if (!$app) {
	exit();
} 

class HalamanBuatTagihanController {
	private $model;
	private $view;
	
	public function __construct() {
		$this->model = new HalamanBuatTagihanModel();
		$this->view = new HalamanBuatTagihanView();    
	}
	
	public function index() {
		$this->view->tampil();
	}

	public function simpan() {
		$this->model->simpan();
	}
	
}


class HalamanBuatTagihanModel {


	public function simpan() {
		global $app;
		if(isset($_POST['bulan'], $_POST['tahun'])) {
			$aid = $_POST['idpenghuni'];
			$atarif = $_POST['tarif'];
			$post_bulan = $_POST['bulan'];
			$post_tahun = $_POST['tahun'];

			

		if(!empty($aid)) {
			for($a = 0; $a < count($aid); $a++) {
				$iid = $aid[$a];
				$itarif = $atarif[$a];

				$sql = "INSERT INTO tagihan (bulan, tahun, idpenghuni, tagihan, status) VALUES (?, ?, ?, ?, ?)";
				$params = array($post_bulan, $post_tahun, $iid, $itarif, 'BL');
				$row_tagihan = $app->query($sql, $params);

				if($row_tagihan) {
					$_SESSION['status'] = 'Error';
				} else {
					$_SESSION['status'] = '<div class="alert alert-success" role="alert"> Tagihan berhasil dibuat!</div>';
					header("Location:".$app->domain."/halamanbuattagihan");
				}
			}
		}
		}
	}
}

class HalamanBuatTagihanView {
	
	public function tampil() {
		global $app;

?>		
  
		<title><?php echo $app->app_name . " - Buat Tagihan"?></title>
		<div class="pmd-content content-area" style="margin-top:20px;">
			<div class="container-fluid">
				<!-- Title -->
				<h1 class="section-title" id="services">
					<span>Halaman Buat Tagihan</span>
				</h1>
				<!--breadcrum start-->
				<ol class="breadcrumb text-left">
				<li><a href="<?php echo $app->domain; ?>">Halaman Utama</a></li>
					<li class="active">Halaman Buat Tagihan</li>
				</ol>
				
				<!--breadcrum end-->
				
					<?php if(isset($_SESSION['status'])) {?>
						<?php echo $_SESSION['status']; ?>

					<?php unset($_SESSION['status']);
					
					}?>
				<form class="form-horizontal" method="POST" action="halamanbuattagihan/simpan" enctype="multipart/form-data">
				<div class="row">
					<div class="col-md-10">
						<div class="pmd-card pmd-z-depth">
										<div class="form-group pmd-textfield form-group-lg">
													<label for="bulan" class="control-label">Bulan</label>
													<select name="bulan" class="form-control select2" >
													<option selected="selected" readonly disabled>-- Pilih Bulan --</option>
														<option value="Januari">Januari</option>
														<option value="Februari">Februari</option>
														<option value="Maret">Maret</option>
														<option value="April">April</option>
														<option value="Mei">Mei</option>
														<option value="Juni">Juni</option>
														<option value="Juli">Juli</option>
														<option value="Agustus">Agustus</option>
														<option value="September">September</option>
														<option value="Oktober">Oktober</option>
														<option value="November">November</option>
														<option value="Desember">Desember</option>
													</select>
										</div>
										<div class="form-group pmd-textfield form-group-lg">
													<label for="tahun" class="control-label">Tahun</label>
													<select name="tahun" class="form-control select2" >
													<option selected="selected" readonly disabled>-- Pilih Tahun --</option>
														<option value="2020">2020</option>
														<option value="2021">2021</option>
														<option value="2022">2022</option>
														<option value="2023">2023</option>
														<option value="2024">2024</option>
														<option value="2025">2025</option>
														<option value="2026">2026</option>
														<option value="2027">2027</option>
														<option value="2028">2028</option>
														<option value="2029">2029</option>
														<option value="2030">2030</option>
													</select>
										</div>
							<div style="margin-top:30px">
							<button type="submit" class="btn btn-info" >Buat Tagihan</button>
							</div>
						</div>
					</div>	
				</div>

				<div class="row" style="margin-top:20px">
				<div class="col-md-12">
					<div class="pmd-card pmd-z-depth">
						<div class="pmd-card-body">
							<div class="table-responsive">
								<table id="example-table" class="table table-striped table-hover table-mc-light-blue">
									<thead>
										<tr>
											<th>Id Penghuni</th>
											<th>Nama</th>
											<th>Kamar</th>
											<th>Tagihan</th>
										</tr>
									</thead>
									<tbody>
									<?php
										$sql = "SELECT p.idpenghuni, p.nama, k.idkamar, k.tarif from penghuni p inner join kamar k on p.idkamar=k.idkamar order by idpenghuni";
										$row_tagihan = $app->queryObjects($sql);
                                            foreach ($row_tagihan as $info) { 
                                            ?>
											<tr>
												<td>
													<input type="text" name="idpenghuni[]" id="idpenghuni" class="form-control" value="<?php echo $info->idpenghuni; ?>"
												 	readonly>
												</td>
												<td>
													<input type="text" class="form-control" value="<?php echo $info->nama ?>"
												 	readonly>
												</td>
												<td>
													<input type="text" class="form-control" value="<?php echo $info->idkamar; ?>"
												 	readonly>
												</td>
												<td>
													<input type="text" name="tarif[]" id="tarif" class="form-control" value="<?php echo $info->tarif; ?>"
												 	readonly>
												</td>
											</tr>
										<?php
											}
										?>


									</tbody>
								</table>
								
							</div>
						</div>
						</form>

					</div>
				</div>
			</div>

			</div>
		</div>
<?php
	}
		
}
?>