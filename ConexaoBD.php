<?php
class ConexaoBD {
    private $serverName = "localhost";
    private $userName = "root";
    private $password = "usbw"; // coloque a senha do seu MySQL (deixe vazio se não tiver)
    private $dbName = "projeto_final";

    public function conectar() {
        $conn = new mysqli($this->serverName, $this->userName, $this->password, $this->dbName);
        return $conn;
    }
}
?>
