
<?php
global $app;

if (!$app) {
	exit();
} 

class HalamanDataTagihanBelumLunasController {
	private $model;
	private $view;
	
	public function __construct() {
		$this->model = new HalamanDataTagihanBelumLunasModel();
		$this->view = new HalamanDataTagihanBelumLunasView();    
	}

	public function perbarui() {
		$this->model->perbarui();
	}
	
	public function hapus() {
		$this->model->hapus();
	}

	public function tampil() {
		$this->view->tampil($this->model->pilih());
	}
}


class HalamanDataTagihanBelumLunasModel {
	// public function index() {

	// }

    public function pilih() {
		global $app;
		$bulan = isset($_GET["bulan"]) ? $_GET["bulan"] : "";
		$tahun = isset($_GET["tahun"]) ? $_GET["tahun"] : "";
		$sql = "SELECT p.idpenghuni, p.nama, p.nohp, t.idtagihan, t.tagihan, t.status, t.tglbayar, t.bulan, t.tahun
		from penghuni p inner join tagihan t on p.idpenghuni=t.idpenghuni WHERE bulan=:bulan AND tahun=:tahun AND status='BL'";
		$params = array(
			":bulan" => $bulan,
			":tahun" => $tahun
		);
		// $app->query($sql, $params);
		$row_tagihan = $app->queryObjects($sql, $params);
		return $row_tagihan;
        header("Location:".$app->domain."/halamandatatagihanbelumlunas/tampil");
	}

	public function perbarui() {
		global $app;
		$id = isset($_REQUEST["idtagihan"]) ? $_REQUEST['idtagihan'] : "";
		$sql = "UPDATE tagihan SET status='LS', tglbayar=now()  WHERE idtagihan=:idtagihan";
		$params = array(
			":idtagihan" => $id
		);
		$app->query($sql, $params);
		$_SESSION['status'] = '<div class="alert alert-success" role="alert"> Tagihan yang dipilih berhasil dilunaskan!</div>';
		header("Location:".$app->domain."/halamandatatagihan");
	}

	public function hapus() {
        //make delete data
        global $app;
        $id = isset($_REQUEST["idtagihan"]) ? $_REQUEST['idtagihan'] : "";
        $sql = "DELETE FROM tagihan WHERE idtagihan=:idtagihan";
        $params = array(
            ":idtagihan" => $id
        );
        $app->query($sql, $params);
        $_SESSION['status'] = '<div class="alert alert-success" role="alert"> Data tagihan berhasil dihapus!</div>';
        header("Location:".$app->domain."/halamandatatagihan");

    }
}

class HalamanDataTagihanBelumLunasView {
	
	public function tampil($row_tagihan) {
		global $app;
?>
	
    <title><?php echo $app->app_name . " - Data tagihan"?></title>
	<div class="pmd-content content-area" style="margin-top:20px;">
        <div class="container-fluid">
            <!-- Title -->
            <h1 class="section-title" id="services">
                <span>Halaman Data Tagihan Belum Lunas</span>
            </h1>
            <!--breadcrum start-->
            <ol class="breadcrumb text-left">
			<li><a href="<?php echo $app->domain; ?>">Halaman Utama</a></li>
			<li><a href="<?php echo $app->domain; ?>/halamandatatagihan">Halaman Data Tagihan</a></li>
			<li class="active">Halaman Data Tagihan Belum Lunas</li>
            </ol>


			<div class="alert alert-success alert-dismissible">
			<button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
			<h4>
			<i class="icon fa fa-info"></i> Data Tagihan</h4>
			
			<h4>Bulan :<?php echo $_GET['bulan']; ?></h4> 
			<h4>Tahun :	<?php echo $_GET['tahun']; ?></h4> 

			<!-- <?php foreach ($row_tagihan as $info) { ?>
			<h4>Bulan :<?php echo $info->bulan; ?></h4> 
			<h4>Tahun :	<?php echo $info->tahun; ?></h4> 
			<?php } ?> -->
			</div>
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
											<th>Tagihan</th>
											<th>Status</th>
											<th>Aksi</th>
										</tr>
									</thead>
									<?php
                                            foreach ($row_tagihan as $info) { 
												
                                            ?>
											<tr>
												<td><?php echo $info->idpenghuni; ?></td>
												<td><?php echo $info->nama; ?></td>
												<td><?php echo $info->tagihan; ?></td>
												<td><?php $info->status; ?>
												<span class="label label-danger">Belum Bayar</span>
												</td>
												<td>
												<a href="<?php echo $app->domain; ?>/halamandatatagihanbelumlunas/perbarui?idtagihan=<?php echo $info->idtagihan; ?>" onclick="return confirm('<?php echo $_SESSION['user']->username; ?> yakin ingin melunaskan data tagihan ini?')" title="Lunaskan Tagihan <?php echo $info->idtagihan;?>">
                                            			<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="glyphicon glyphicon-trash" viewBox="0 0 16 16"> 
															<path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/>
 															<path d="M10.97 4.97a.235.235 0 0 0-.02.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-1.071-1.05z"/>
														</svg>
                                            	</a>
												<a href="https://wa.me/<?php echo $info->nohp;?>?text=Assalamualaikum%20<?php echo $info->nama;?>%2C%20penghuni%20kos%20nelkha%20putri%2C%20harap%20melakukan%20pembayaran%20kos%20untuk%20<?php echo $info->bulan;?>%20di%20tahun%20<?php echo $info->tahun;?>%20ini" target=" _blank" title="Pesan WhatsApp">
												<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-whatsapp" viewBox="0 0 16 16">
  															<path d="M13.601 2.326A7.854 7.854 0 0 0 7.994 0C3.627 0 .068 3.558.064 7.926c0 1.399.366 2.76 1.057 3.965L0 16l4.204-1.102a7.933 7.933 0 0 0 3.79.965h.004c4.368 0 7.926-3.558 7.93-7.93A7.898 7.898 0 0 0 13.6 2.326zM7.994 14.521a6.573 6.573 0 0 1-3.356-.92l-.24-.144-2.494.654.666-2.433-.156-.251a6.56 6.56 0 0 1-1.007-3.505c0-3.626 2.957-6.584 6.591-6.584a6.56 6.56 0 0 1 4.66 1.931 6.557 6.557 0 0 1 1.928 4.66c-.004 3.639-2.961 6.592-6.592 6.592zm3.615-4.934c-.197-.099-1.17-.578-1.353-.646-.182-.065-.315-.099-.445.099-.133.197-.513.646-.627.775-.114.133-.232.148-.43.05-.197-.1-.836-.308-1.592-.985-.59-.525-.985-1.175-1.103-1.372-.114-.198-.011-.304.088-.403.087-.088.197-.232.296-.346.1-.114.133-.198.198-.33.065-.134.034-.248-.015-.347-.05-.099-.445-1.076-.612-1.47-.16-.389-.323-.335-.445-.34-.114-.007-.247-.007-.38-.007a.729.729 0 0 0-.529.247c-.182.198-.691.677-.691 1.654 0 .977.71 1.916.81 2.049.098.133 1.394 2.132 3.383 2.992.47.205.84.326 1.129.418.475.152.904.129 1.246.08.38-.058 1.171-.48 1.338-.943.164-.464.164-.86.114-.943-.049-.084-.182-.133-.38-.232z"/>
												</svg>
												</a>
                                            		<a href="<?php echo $app->domain; ?>/halamandatatagihanbelumlunas/hapus?idtagihan=<?php echo $info->idtagihan; ?>" onclick="return confirm('<?php echo $_SESSION['user']->username; ?> yakin ingin menghapus data tagihan ini?')" title="Delete Data <?php echo $info->idtagihan;?>">
                                            			<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="glyphicon glyphicon-trash" viewBox="0 0 16 16">
                                             			<path d="M8.086 2.207a2 2 0 0 1 2.828 0l3.879 3.879a2 2 0 0 1 0 2.828l-5.5 5.5A2 2 0 0 1 7.879 15H5.12a2 2 0 0 1-1.414-.586l-2.5-2.5a2 2 0 0 1 0-2.828l6.879-6.879zm.66 11.34L3.453 8.254 1.914 9.793a1 1 0 0 0 0 1.414l2.5 2.5a1 1 0 0 0 .707.293H7.88a1 1 0 0 0 .707-.293l.16-.16z"/> 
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
		</div>
	</div>
<?php
    }
		
}
?>