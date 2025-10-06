<?php
require_once 'config.php';
require_once 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

try {
    $conn = getConnection();
    
    // Obtener parámetros de filtro
    $search = isset($_GET['search']) ? trim($_GET['search']) : '';
    
    // Construir consulta SQL
    $whereClause = '';
    $params = [];
    
    if (!empty($search)) {
        $whereClause = " WHERE 
            nombre_empresa LIKE ? OR 
            pais_destino LIKE ? OR 
            producto LIKE ? OR 
            certificado LIKE ?";
        $searchParam = "%{$search}%";
        $params = [$searchParam, $searchParam, $searchParam, $searchParam];
    }
    
    // Obtener todos los registros
    $sql = "SELECT * FROM exportaciones" . $whereClause . " ORDER BY fecha_emision DESC";
    $stmt = $conn->prepare($sql);
    
    if (!empty($params)) {
        $stmt->execute($params);
    } else {
        $stmt->execute();
    }
    
    $records = $stmt->fetchAll();
    
    // Crear nuevo archivo Excel
    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();
    $sheet->setTitle('Exportaciones');
    
    // Establecer encabezados
    $headers = [
        'A1' => 'Nombre de la Empresa',
        'B1' => 'Certificado',
        'C1' => 'Fecha Emisión',
        'D1' => 'Categoría de Producto',
        'E1' => 'País de Destino',
        'F1' => 'Producto',
        'G1' => 'Peso Neto (kg)',
        'H1' => 'Valor FOB $',
        'I1' => 'Observaciones',
        'J1' => 'Destinatario',
        'K1' => 'Aduana',
        'L1' => 'Emisor'
    ];
    
    foreach ($headers as $cell => $value) {
        $sheet->setCellValue($cell, $value);
    }
    
    // Estilo para encabezados
    $headerStyle = [
        'font' => [
            'bold' => true,
            'color' => ['rgb' => 'FFFFFF'],
            'size' => 12
        ],
        'fill' => [
            'fillType' => Fill::FILL_SOLID,
            'startColor' => ['rgb' => '667EEA']
        ],
        'borders' => [
            'allBorders' => [
                'borderStyle' => Border::BORDER_THIN,
                'color' => ['rgb' => '000000']
            ]
        ],
        'alignment' => [
            'horizontal' => Alignment::HORIZONTAL_CENTER,
            'vertical' => Alignment::VERTICAL_CENTER
        ]
    ];
    
    $sheet->getStyle('A1:L1')->applyFromArray($headerStyle);
    
    // Ajustar ancho de columnas
    $sheet->getColumnDimension('A')->setWidth(30);
    $sheet->getColumnDimension('B')->setWidth(15);
    $sheet->getColumnDimension('C')->setWidth(15);
    $sheet->getColumnDimension('D')->setWidth(20);
    $sheet->getColumnDimension('E')->setWidth(20);
    $sheet->getColumnDimension('F')->setWidth(25);
    $sheet->getColumnDimension('G')->setWidth(15);
    $sheet->getColumnDimension('H')->setWidth(15);
    $sheet->getColumnDimension('I')->setWidth(40);
    $sheet->getColumnDimension('J')->setWidth(25);
    $sheet->getColumnDimension('K')->setWidth(20);
    $sheet->getColumnDimension('L')->setWidth(20);
    
    // Insertar datos
    $row = 2;
    foreach ($records as $record) {
        $sheet->setCellValue('A' . $row, $record['nombre_empresa']);
        $sheet->setCellValue('B' . $row, $record['certificado']);
        $sheet->setCellValue('C' . $row, date('d/m/Y', strtotime($record['fecha_emision'])));
        $sheet->setCellValue('D' . $row, $record['categoria_producto']);
        $sheet->setCellValue('E' . $row, $record['pais_destino']);
        $sheet->setCellValue('F' . $row, $record['producto']);
        $sheet->setCellValue('G' . $row, $record['peso_neto']);
        $sheet->setCellValue('H' . $row, $record['valor_fob']);
        $sheet->setCellValue('I' . $row, $record['observaciones']);
        $sheet->setCellValue('J' . $row, $record['destinatario']);
        $sheet->setCellValue('K' . $row, $record['aduana']);
        $sheet->setCellValue('L' . $row, $record['emisor']);
        
        // Aplicar formato a números
        $sheet->getStyle('G' . $row)->getNumberFormat()->setFormatCode('#,##0.00');
        $sheet->getStyle('H' . $row)->getNumberFormat()->setFormatCode('$#,##0.00');
        
        $row++;
    }
    
    // Aplicar bordes a todas las celdas con datos
    $lastRow = $row - 1;
    $sheet->getStyle('A1:L' . $lastRow)->applyFromArray([
        'borders' => [
            'allBorders' => [
                'borderStyle' => Border::BORDER_THIN,
                'color' => ['rgb' => 'CCCCCC']
            ]
        ]
    ]);
    
    // Configurar encabezados para descarga
    $filename = 'exportaciones_' . date('Y-m-d_His') . '.xlsx';
    
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="' . $filename . '"');
    header('Cache-Control: max-age=0');
    
    $writer = new Xlsx($spreadsheet);
    $writer->save('php://output');
    
    exit;
    
} catch (Exception $e) {
    die('Error al exportar datos: ' . $e->getMessage());
}
?>