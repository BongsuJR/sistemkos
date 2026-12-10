<?php
global $app;

if (!$app) {
	exit();
}

class HalamanLoginController {
    private $model;
    private $view;

    public function __construct() {
        $this->model = new HalamanLoginModel();
        $this->view = new HalamanLoginView();    
    }

    public function index() {
        if (isset($_SESSION['user'])) {
            $this->view->tampil();
        } else {
            $this->view->HalamanFormLogin();
        }
    }

    public function Halamanlogin() {
        $this->model->login();
    }

    public function logout() {
        $this->model->logout();
    }
}

class HalamanLoginModel {
    public function logout() {
        global $app;

        $_SESSION = array();
        session_destroy();

		header("Location:".$app->domain);
    }

    public function login() {
        global $app;

        $username = isset($_POST["username"]) ? $_POST["username"] : "";
        $password = isset($_POST["password"]) ? $_POST["password"] : "";
        
        //Tambahkan validasi untuk nilai username dan/atau password kosong

        $sql = "SELECT id, username FROM pengguna WHERE username=:username AND password=:password ";
        $params = array(
            ":username" => $username,
            ":password" => $password
        );
        $obj = $app->queryObject($sql, $params);
        if ($obj) {
            $_SESSION['user'] = $obj;
        }

        header("Location:".$app->domain);
    }
}

class HalamanLoginView {
    public function tampil() {
        global $app;
?>

<body style="background:white" >
    <div class="pmd-content content-area" style="margin-top:20px;">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12 col-md-12 text-center fw-bold pmd-display-4 text-success">
                    Selamat datang di <?php echo $app->app_name; ?>
                </div>
            </div>
        </div>
    </div>
</body
<?php
    }

    public function HalamanFormLogin() {
        global $app;
?>
<body style="background-image:url(assets/images/bg.jpeg); background-size:1600px 900px" >
    <div class="logincard">
        <div class="pmd-card card-default pmd-z-depth" >
            <div class="login-card">
                <form action="<?php echo $app->domain; ?>/halamanlogin/halamanlogin" method="post">	
                    <div class="pmd-card-title card-header-border text-center">
                        <div class="loginlogo">
                            <img src="<?php echo $app->domain; ?>/assets/images/home.png" alt="Logo" width="100">
                        </div>
                        <h1><?php echo $app->app_name; ?></h1>
                    </div>
                    <div class="pmd-card-body">
                        <div class="form-group pmd-textfield">
                            <label class="control-label pmd-input-group-label">Username</label>
                            <div class="input-group">
                                <div class="input-group-addon"><i class="material-icons md-dark pmd-sm">perm_identity</i></div>
                                <input type="text" class="form-control" name="username">
                            </div>
                        </div>
                        <div class="form-group pmd-textfield">
                            <label class="control-label pmd-input-group-label">Password</label>
                            <div class="input-group">
                                <div class="input-group-addon"><i class="material-icons md-dark pmd-sm">lock_outline</i></div>
                                <input type="password" class="form-control" name="password">
                            </div>
                        </div>
                    </div>
                    <div class="pmd-card-footer card-footer-no-border card-footer-p16 text-center">
                        <input type="submit" class="btn btn-primary btn-block" style="margin-bottom:20px; margin-top:10px;" value="Login">
                    </div>
                </form>
            </div>
        </div>
    </div>
    </body>
<?php
    }
}
?>