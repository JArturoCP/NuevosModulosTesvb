<?php

namespace App\Http\Controllers\PDF;

use Codedge\Fpdf\Fpdf\Fpdf;

class PDF extends Fpdf
{
    function Header()
    {
        // Select Arial bold 15
        $this->Image('images/logo_tec.png',150,8,40);
        // Line break
        $this->Ln(20);
    }

    function Footer(){

        $this->SetY(-15);
        $this->SetFont('Arial', 'B', 8);
        // Número de página
        $this->Cell(320,10,'FO-TESVB-114 V.0 04/11/2021 ',0,0,'C');
    }
}
