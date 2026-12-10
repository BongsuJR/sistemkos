<?php
class Application {
    public $connection;

    public function __construct($config) {
        foreach ($config as $key=>$value) {
            $this->{$key} = $value;
        }

        if ($this->error_reporting) {
            error_reporting(E_ALL);
        } else {
            error_reporting(0);
        }

        set_time_limit($this->execution_time);

        session_name($this->session_name);
        session_start();

        try {
            $this->connection = new PDO(
                "{$this->driver}:host={$this->host};port={$this->port};dbname={$this->database}",
                $this->username,
                $this->password
            );
            $this->connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $ex) {
            echo "Connection failed: ".$ex->getMessage();
            exit();
        }
    }

    public function query($sql, $params = null) {
        try {
            $stmt = $this->connection->prepare($sql);
            $stmt->execute($params);
            $stmt->closeCursor();
        } catch (PDOException $ex) {
            echo "Query error: ".$ex->getMessage();
            exit();
        }
    }

    public function queryObjects($sql, $params = null) {
        $result = array();
        try {
            $stmt = $this->connection->prepare($sql);
            $stmt->setFetchMode(PDO::FETCH_OBJ);
            $stmt->execute($params);
            while (($obj = $stmt->fetch()) == true) {
                $result[] = $obj;
            }
            $stmt->closeCursor();
        } catch (PDOException $ex) {
            echo "Query error: ".$ex->getMessage();
            exit();
        }
        return $result;
    }

    public function queryObject($sql, $params = null) {
        $result = null;
        try {
            $stmt = $this->connection->prepare($sql);
            $stmt->setFetchMode(PDO::FETCH_OBJ);
            $stmt->execute($params);
            $result = $stmt->fetch();
            $stmt->closeCursor();
        } catch (PDOException $ex) {
            echo "Query error: ".$ex->getMessage();
            exit();
        }
        return $result;
    }

    public function getController($module, $action) {
        ob_start();
        require_once($this->server_path."/modules/".strtolower($module).".php");
		$controllerName = $module.'Controller';
		$methodName = $action;

        $controller = new $controllerName();
        $reflectionMethod = new ReflectionMethod($controllerName, $methodName);
        if ($reflectionMethod->isPublic()) {
            $params = $reflectionMethod->getParameters();
            $hasParamsId = false;
            foreach ($params as $param) {
                switch ($param->getName()) {
                    case 'id':
                        $hasParamsId = true;
                        break;
                }
            }
            if ($hasParamsId) {
                $controller->{$methodName}($_REQUEST["id"]);
            } else {
                $controller->{$methodName}();
            }
        }

        $html = ob_get_contents();
        ob_clean();
		return $html;
    }
}
?>