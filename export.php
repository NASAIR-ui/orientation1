<?php
require __DIR__ . '/vendor/autoload.php';
require 'connexion.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

$sheet->setCellValue('A1', 'Nom');
$sheet->setCellValue('B1', 'Prenom');
$sheet->setCellValue('C1', 'Contact');
$sheet->setCellValue('D1', 'BTS');
$sheet->setCellValue('E1', 'Avis');
$sheet->setCellValue('F1', 'Date');

$styleArray = [
'font' => [
'bold' => true,
'color' => ['rgb' => 'FFFFFF']
],
'fill' => [
'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
'startColor' => ['rgb' => '2196F3']
]
];

$sheet->getStyle('A1:F1')->applyFromArray($styleArray);

$sql = "SELECT nom, prenom, contact, bts_visite, avis, date_visite FROM visiteurs";
$stmt = $pdo->query($sql);

$ligne = 2;
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
$sheet->setCellValue("A$ligne", $row['nom']);
$sheet->setCellValue("B$ligne", $row['prenom']);
$sheet->setCellValue("C$ligne", $row['contact']);
$sheet->setCellValue("D$ligne", $row['bts_visite']);
$sheet->setCellValue("E$ligne", $row['avis']);
$sheet->setCellValue("F$ligne", $row['date_visite']);
$ligne++;
}

$filename = "export.xlsx";

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="'.$filename.'"');
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;

?>
