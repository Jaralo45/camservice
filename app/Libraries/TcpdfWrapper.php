<?php 

namespace App\Libraries;

// Importa la clase principal de TCPDF
use App\Libraries\TCPDF\src\tcpdf;

class TcpdfWrapper extends tcpdf {

    public function __construct() {
        parent::__construct();
    }

    
}
