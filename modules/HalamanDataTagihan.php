
<?php
global $app;

if (!$app) {
	exit();
} 

class HalamanDataTagihanController {
	private $model;
	private $view;
	
	public function __construct() {
		$this->model = new HalamanDataTagihanModel();
		$this->view = new HalamanDataTagihanView();    
	}
	
	public function index() {
		$this->view->tampil();
	}

}

class HalamanDataTagihanModel {
	// public function index() {
	
}

class HalamanDataTagihanView {
	public function tampil() {
		global $app;
?>
		
    <title><?php echo $app->app_name . " - Data Tagihan"?></title>
	<div class="pmd-content content-area" style="margin-top:20px;">
        <div class="container-fluid">
            <!-- Title -->
            <h1 class="section-title" id="services">
                <span>Halaman Data Tagihan</span>
            </h1>
            <!--breadcrum start-->
            <ol class="breadcrumb text-left">
			<li><a href="<?php echo $app->domain; ?>">Halaman Utama</a></li>
				<li class="active">Halaman Data Tagihan</li>
            </ol>

			<?php if(isset($_SESSION['status'])) { ?>
					<?php echo $_SESSION['status']; ?>
			<?php unset($_SESSION['status']); 	} ?>
			
			<!--breadcrum end-->
			
			<form class="form-horizontal" method="GET" action="<?php echo $app->domain; ?>/halamandatatagihanbelumlunas/tampil">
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
			            <button type="submit" class="btn btn-info">Lihat Tagihan</button>
                        </div>
				    </div>
			    </div>	
            </div>
			</form>
		</div>
	</div>


	<?php
	}	
}
?>