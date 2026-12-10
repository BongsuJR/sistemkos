<?php
global $app;

if (!$app) {
	exit();
} 

class HalamanLaporanPembayaranController {
	private $model;
	private $view;
	
	public function __construct() {
		$this->model = new HalamanLaporanPembayaranModel();
		$this->view = new HalamanLaporanPembayaranView();    
	}
	
	public function index() {
		$this->view->tampil();
	}

	
}


class HalamanLaporanPembayaranModel {

	
}

class HalamanLaporanPembayaranView {
	public function tampil() {
		global $app;
?>
		<?php
       $sql = "SELECT p.idpenghuni, p.nama, p.nohp, t.idtagihan, t.tagihan, t.status, t.tglbayar, t.bulan, t.tahun
	   from penghuni p inner join tagihan t on p.idpenghuni=t.idpenghuni WHERE status='LS' ORDER BY idtagihan";
        $row = $app->queryObjects($sql);
?>
    <title><?php echo $app->app_name . " - Laporan Pembayaran"?></title>
	<div class="pmd-content content-area" style="margin-top:20px;">
        <div class="container-fluid">
            <!-- Title -->
            <h1 class="section-title" id="services">
                <span>Laporan Pembayaran</span>
            </h1>
            <!--breadcrum start-->
            <ol class="breadcrumb text-left">
			<li><a href="<?php echo $app->domain; ?>">Halaman Utama</a></li>
				<li class="active">Laporan Pembayaran</li>
            </ol>
			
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
                                            foreach ($row as $info) { 
												
                                            ?>
											<tr>
												<td><?php echo $info->idpenghuni; ?></td>
												<td><?php echo $info->nama; ?></td>
												<td><?php echo $info->tagihan; ?></td>
												<td><?php $info->status; ?>
												<span class="label label-info">Lunas</span>
												(<?php  $info->tglbayar; echo date("d-M-Y", strtotime($info->tglbayar))?>)
												</td>
												<td>
												<a href="https://wa.me/<?php echo $info->nohp;?>?text=Assalamualaikum%20<?php echo $info->nama;?>%2C%20penghuni%20kos%20nelkha%20putri%2C%20terima%20kasih%20telah%20melakukan%20pembayaran%20kos%20untuk%20bulan%20<?php echo $info->bulan;?>%20di%20tahun%20<?php echo $info->tahun;?>%20ini" target=" _blank" title="Pesan WhatsApp">
												<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-whatsapp" viewBox="0 0 16 16">
  															<path d="M13.601 2.326A7.854 7.854 0 0 0 7.994 0C3.627 0 .068 3.558.064 7.926c0 1.399.366 2.76 1.057 3.965L0 16l4.204-1.102a7.933 7.933 0 0 0 3.79.965h.004c4.368 0 7.926-3.558 7.93-7.93A7.898 7.898 0 0 0 13.6 2.326zM7.994 14.521a6.573 6.573 0 0 1-3.356-.92l-.24-.144-2.494.654.666-2.433-.156-.251a6.56 6.56 0 0 1-1.007-3.505c0-3.626 2.957-6.584 6.591-6.584a6.56 6.56 0 0 1 4.66 1.931 6.557 6.557 0 0 1 1.928 4.66c-.004 3.639-2.961 6.592-6.592 6.592zm3.615-4.934c-.197-.099-1.17-.578-1.353-.646-.182-.065-.315-.099-.445.099-.133.197-.513.646-.627.775-.114.133-.232.148-.43.05-.197-.1-.836-.308-1.592-.985-.59-.525-.985-1.175-1.103-1.372-.114-.198-.011-.304.088-.403.087-.088.197-.232.296-.346.1-.114.133-.198.198-.33.065-.134.034-.248-.015-.347-.05-.099-.445-1.076-.612-1.47-.16-.389-.323-.335-.445-.34-.114-.007-.247-.007-.38-.007a.729.729 0 0 0-.529.247c-.182.198-.691.677-.691 1.654 0 .977.71 1.916.81 2.049.098.133 1.394 2.132 3.383 2.992.47.205.84.326 1.129.418.475.152.904.129 1.246.08.38-.058 1.171-.48 1.338-.943.164-.464.164-.86.114-.943-.049-.084-.182-.133-.38-.232z"/>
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