<?php

namespace App\Http\Controllers\PDF;

use Codedge\Fpdf\Fpdf\Fpdf;

class PDF extends Fpdf
{
    function Header()
    {
        //El maximo ancho es 277
        //El maxico alto es 155

        // Select Arial bold 15
        $this->Image('images/logo_tec.png',130,8,40); //Valor  de x
        //Celda con texto
        $this->Ln(15);
        $this->SetFont('Arial', 'B', 8);
        $this->Cell(0,5,utf8_decode("TECNOLÓGICO DE ESTUDIOS SUPERIORES DE VALLE DE BRAVO"),0,0 ,'C');
        // Line break
        $this->Ln(5);
    }

    function Footer(){

        $this->SetY(-15);
        $this->SetFont('Arial', 'B', 8);
        // Número de página
        //$this->Cell(320,10,'FO-TESVB-114 V.0 04/11/2021 ',0,0,'C');
    }
}
/*class PDF116 extends Fpdf
{
    function Header()
    {
        // Select Arial bold 15
        $this->Image('images/logo_tec.png',85,8,40); //Valor  de x
        //Celda con texto
        $this->Ln(15);
        $this->SetFont('Arial', 'B', 8);
        $this->Cell(190,5,utf8_decode("TECNOLÓGICO DE ESTUDIOS SUPERIORES DE VALLE DE BRAVO"),0,0 ,'C');
        // Line break
        $this->Ln(5);
    }

    function Footer(){
        $this->SetY(-15);
        $this->SetFont('Arial', 'B', 8);
        // Número de página
        $this->Cell(320,10,'FO-TESVB-116 V.0 04/11/2021 ',0,0,'C');
    }
}*/
