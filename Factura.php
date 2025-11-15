<?php
require('fpdf/fpdf.php');


include("conexion.php");

    $id= $_GET['Id_pedido'];


    $query = "SELECT pedidos . *,menu.*, mesa.*, cliente.*, personal.*

    FROM pedidos
            INNER JOIN menu ON pedidos.Id_menu = menu.Id_menu
            INNER JOIN mesa ON pedidos.Id_mesa = mesa.Id_mesa
            INNER JOIN cliente ON pedidos.Id_cliente = cliente.Id_cliente
            INNER JOIN personal ON pedidos.Id_personal = personal.Id_personal
            
            WHERE pedidos.Id_pedido = '$id'";

    $resultado= $conexion->query($query);


    if($resultado->num_rows>0){
        $row=$resultado->fetch_assoc();
    }
    else {
        die("No se encontraron datos para esta venta.");
    }


$pdf = new FPDF();
$pdf->AddPage();
$pdf->Image('img/Logo Cafe.jpg', 30,30,70,70);
$pdf->SetFont('Arial', 'B', '40');
$pdf->Cell(0, 20, 'Factura de Venta', 0, 1, 'C');
$pdf->Ln(10);

$pdf->SetFont('Arial', 'BI', '16');
$pdf->SetX(100);
$pdf->Cell(0, 10,'Datos del Cliente: ', 0, 1);

$pdf->SetFont('Arial', '', '12');
$pdf->SetX(100);
$pdf->Cell(50, 10,'Nombre: ' .$row['Nombre'], 0, 1);
$pdf->SetX(100);
$pdf->Cell(50, 10, 'RFC: ' .$row['RFC'], 0, 1);
$pdf->SetX(100);
$pdf->Cell(50, 10, 'Telefono: ' .$row['Telefono'], 0, 1);
$pdf->SetX(100);
$pdf->Ln(10);

$pdf->SetFont('Arial', 'BI', '16');
$pdf->SetX(100);
$pdf->Cell(0, 10, 'Detalles de la venta: ', 0, 1);

$pdf->SetFont('Arial', '', '12');
$pdf->SetX(100);
$pdf->Cell(50, 10, 'Mesa: ' .$row['Numero_mesa'], 0, 1);
$pdf->SetX(100);
$pdf->Cell(50, 10, 'Cliente: ' .$row['Nombre'], 0, 1);
$pdf->SetX(100);
$pdf->Cell(50, 10, 'Mesero: ' .$row['Nombre_p'], 0, 1);
$pdf->SetX(100);
$pdf->Cell(50, 10, 'Cantidad: ' .$row['Cantidad'], 0, 1);
$pdf->SetX(100);
$pdf->Cell(50, 10, 'Total: ' .$row['Total'], 0, 1);
$pdf->Cell(0, 10, '', 0, 1);
$pdf->Cell(0, 10, '', 0, 1);
$pdf->Cell(0, 10, '', 0, 1);
$pdf->Cell(0, 10, '', 0, 1);
$pdf->Cell(0, 10, '', 0, 1);
$pdf->Cell(0, 10, '', 0, 1);
$pdf->Cell(0, 10, '', 0, 1);
$pdf->Cell(0, 10, '', 0, 1);


$pdf->SetX(0);
$pdf->Line($pdf->GetX(), $pdf->GetY(), $pdf->GetX() + 80, $pdf->GetY()); // Dibuja una línea
$pdf->Cell(0, 10, '', 0, 1);
$pdf->Line($pdf->GetX(), $pdf->GetY(), $pdf->GetX() + 60, $pdf->GetY()); // Dibuja una línea
$pdf->Cell(0, 10, '', 0, 1);
$pdf->Line($pdf->GetX(), $pdf->GetY(), $pdf->GetX() + 20, $pdf->GetY()); // Dibuja una línea
$pdf->Cell(0, 10, '', 0, 1);
$pdf->Line($pdf->GetX(), $pdf->GetY(), $pdf->GetX() + 40, $pdf->GetY()); // Dibuja una línea
$pdf->SetXY(90,266);
$pdf->Cell(0, 10, 'Gracias por su Compra', 0, 1);

$pdf->Ln(10);


$pdf->Output('I', 'Factura_' . $id . '.pdf');
?>