<?php
global $app;

if (!$app) {
	exit();
}

class HalamanDataPenghuniController {
	private $model;
	private $view;

	public function __construct() {
		$this->model = new HalamanDataPenghuniModel();
		$this->view = new HalamanDataPenghuniView();
	}

	public function index() {
		$this->view->tampil();
	}

	public function hapus() {
		$this->model->hapus();
	}
}


class HalamanDataPenghuniModel {

	public function hapus()	{
		//make delete data
		global $app;
		$id = isset($_REQUEST["idpenghuni"]) ? $_REQUEST['idpenghuni'] : "";
		$sql = "DELETE FROM penghuni WHERE idpenghuni=:idpenghuni";
		$params = array(
			":idpenghuni" => $id
		);
		$app->query($sql, $params);
		$_SESSION['status'] = '<div class="alert alert-success" role="alert"> Data kamar berhasil dihapus!</div>';
		header("Location:" . $app->domain . "/halamandatapenghuni");
	}

}

class HalamanDataPenghuniView {
	
	public function tampil() {
		global $app;
?>
		<?php
		$sql = "SELECT *
        FROM penghuni
        ORDER BY idpenghuni";
		$row = $app->queryObjects($sql);
		?>
		<title><?php echo $app->app_name . " - Data Penghuni" ?></title>
		<div class="pmd-content content-area" style="margin-top:20px;">
			<div class="container-fluid">
				<!-- Title -->
				<h1 class="section-title" id="services">
					<span>Halaman Data Penghuni</span>
				</h1>
				<!--breadcrum start-->
				<ol class="breadcrumb text-left">
					<li><a href="<?php echo $app->domain; ?>">Halaman Utama</a></li>
					<li class="active">Halaman Data Penghuni</li>
				</ol>

				<?php if(isset($_SESSION['status'])) { ?>
					<?php echo $_SESSION['status']; ?>
				<?php unset($_SESSION['status']); 	} ?>

				<!--breadcrum end-->
				<div class="row">
					<div class="col-md-12">
						<div class="pmd-card pmd-z-depth">
							<div class="pmd-card-body">
								<div class="table-responsive">
									<table id="example-table" class="table table-striped table-hover table-mc-light-blue">
										<thead>
											<tr>
												<th>ID Penghuni</th>
												<th>Nama</th>
												<th>Alamat</th>
												<th>No HP</th>
												<th>Tanggal Registrasi</th>
												<th>ID Kamar</th>
												<th>Aksi</th>
											</tr>
										</thead>
										<tbody>
										<?php
										foreach ($row as $info) {
										?>
											<tr>
												<td><?php echo $info->idpenghuni; ?></td>
												<td><?php echo $info->nama; ?></td>
												<td><?php echo $info->alamat; ?></td>
												<td><?php echo $info->nohp; ?></td>
												<td><?php echo $info->tglreg; ?></td>
												<td><?php echo $info->idkamar; ?></td>
												<td>
													<a href="<?php echo $app->domain; ?>/halamanformubahdatapenghuni/tampil/<?php echo $info->idpenghuni; ?>" title="Ubah Data <?php echo $info->idpenghuni; ?>">
														<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="glyphicon glyphicon-edit" viewBox="0 0 16 16">
															<path d="M12.854.146a.5.5 0 0 0-.707 0L10.5 1.793 14.207 5.5l1.647-1.646a.5.5 0 0 0 0-.708l-3-3zm.646 6.061L9.793 2.5 3.293 9H3.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.207l6.5-6.5zm-7.468 7.468A.5.5 0 0 1 6 13.5V13h-.5a.5.5 0 0 1-.5-.5V12h-.5a.5.5 0 0 1-.5-.5V11h-.5a.5.5 0 0 1-.5-.5V10h-.5a.499.499 0 0 1-.175-.032l-.179.178a.5.5 0 0 0-.11.168l-2 5a.5.5 0 0 0 .65.65l5-2a.5.5 0 0 0 .168-.11l.178-.178z" />
														</svg>
													</a>
													<a href="<?php echo $app->domain; ?>/halamandatapenghuni/hapus?idpenghuni=<?php echo $info->idpenghuni; ?>" onclick="return confirm('<?php echo $_SESSION['user']->username; ?> yakin ingin menghapus data penghuni ini?')" title="Delete Data <?php echo $info->idpenghuni; ?>">
														<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="glyphicon glyphicon-trash" viewBox="0 0 16 16">
															<path d="M8.086 2.207a2 2 0 0 1 2.828 0l3.879 3.879a2 2 0 0 1 0 2.828l-5.5 5.5A2 2 0 0 1 7.879 15H5.12a2 2 0 0 1-1.414-.586l-2.5-2.5a2 2 0 0 1 0-2.828l6.879-6.879zm.66 11.34L3.453 8.254 1.914 9.793a1 1 0 0 0 0 1.414l2.5 2.5a1 1 0 0 0 .707.293H7.88a1 1 0 0 0 .707-.293l.16-.16z" />
														</svg>
													</a>
												</td>
											</tr>
										<?php
										}
										?>


										</tbody>
									</table>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div style="margin-top:20px">
					<a href="<?php echo $app->domain ?>/halamanformtambahdatapenghuni/tampil" class="btn btn-info">Tambah Data Penghuni</a>
				</div>
			</div>
		</div>
		
<?php
	}	
}
?>