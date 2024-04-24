<?php

namespace App\Http\Controllers\PDF;

use Codedge\Fpdf\Fpdf\Fpdf;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PDF118Controller extends Fpdf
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
        //$this->Cell(320,10,'FO-TESVB-118 V.0 04/11/2021 ',0,0,'C');
    }

    function NbLines($w,$txt)
    {
        //calculate the number of lines a MultiCell of width w will take
        $cw=&$this->CurrentFont['cw'];
        if($w==0)
            $w=$this->w-$this->rMargin-$this->x;
        $wmax=($w-2*$this->cMargin)*1000/$this->FontSize;
        $s=str_replace("\r",'',$txt);
        $nb=strlen($s);
        if($nb>0 and $s[$nb-1]=="\n")
            $nb--;
        $sep=-1;
        $i=0;
        $j=0;
        $l=0;
        $nl=1;
        while($i<$nb)
        {
            $c=$s[$i];
            if($c=="\n")
            {
                $i++;
                $sep=-1;
                $j=$i;
                $l=0;
                $nl++;
                continue;
            }
            if($c==' ')
                $sep=$i;
            $l+=$cw[$c];
            if($l>$wmax)
            {
                if($sep==-1)
                {
                    if($i==$j)
                        $i++;
                }
                else
                    $i=$sep+1;
                $sep=-1;
                $j=$i;
                $l=0;
                $nl++;
            }
            else
                $i++;
        }
        return $nl;
    }
}
