<?php

namespace App\Services;

use App\Models\Spd;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class SpdExcelExporter
{
    private const SHEET_PENGAJUAN = 'Pengajuan';
    private const SHEET_PJ = 'Pertanggungjawaban';

    private const MAP_HEADER = [
        'nama' => 'D5',
        'jabatan' => 'D6',
        'tanggal_text' => 'D7',
        'tujuan' => 'D8',
    ];

    private const MAP_ITEMS = [
        'TIKET' => 'D12',
        'PENGINAPAN' => 'D13',
        'TRANSPORT_DALAM_KOTA' => 'D14',
        'UANG_MAKAN' => 'D15',
        'UANG_PEGANGAN' => 'D16',
        'BENSIN' => 'D17',
        'TOL' => 'D18',
        'RENTAL' => 'D19',
        'LAIN_LAIN' => 'D20',
    ];

    private function safeFilePart(string $value): string
    {
        $v = trim($value);

        $v = preg_replace('/\s+/', '_', $v);

        $v = preg_replace('/[^A-Za-z0-9\-_]/', '', $v);

        $v = preg_replace('/_+/', '_', $v);

        $v = substr($v, 0, 50);

        return $v === '' ? 'NA' : $v;
    }

    public function export(Spd $spd): string
    {
        $templatePath = storage_path('app/templates/spd_template.xlsx');
        if (!file_exists($templatePath)) {
            throw new \RuntimeException("Template tidak ditemukan: {$templatePath}");
        }

        $spreadsheet = IOFactory::load($templatePath);

        $pengajuan = $spreadsheet->getSheetByName(self::SHEET_PENGAJUAN);
        if (!$pengajuan) {
            throw new \RuntimeException("Sheet '" . self::SHEET_PENGAJUAN . "' tidak ada di template.");
        }

        // header pengajuan
        $pengajuan->setCellValue(self::MAP_HEADER['nama'], $spd->nama);
        $pengajuan->setCellValue(self::MAP_HEADER['jabatan'], $spd->jabatan);
        $pengajuan->setCellValue(self::MAP_HEADER['tanggal_text'], $spd->tanggal_text);
        $pengajuan->setCellValue(self::MAP_HEADER['tujuan'], $spd->tujuan);

        // item amounts
        $spd->loadMissing('items');
        foreach (self::MAP_ITEMS as $kode => $cell) {
            $amount = $spd->amountByKode($kode);
            $pengajuan->setCellValueExplicit($cell, (int) $amount, DataType::TYPE_NUMERIC);
        }

        // isi identitas ke sheet pertanggungjawaban
        $pj = $spreadsheet->getSheetByName(self::SHEET_PJ);
        if ($pj) {
            $pj->setCellValue('D5', $spd->nama);
            $pj->setCellValue('D6', $spd->jabatan);
            $pj->setCellValue('D7', $spd->tanggal_text);
            $pj->setCellValue('D8', $spd->tujuan);
        }

        $outDir = storage_path('app/generated');
        if (!is_dir($outDir)) {
            mkdir($outDir, 0775, true);
        }

        $safeNama = $this->safeFilePart($spd->nama);
        $safeTujuan = $this->safeFilePart($spd->tujuan);

        $outPath = $outDir . "/SPD-{$spd->id}-{$safeNama}-{$safeTujuan}.xlsx";

        (new Xlsx($spreadsheet))->save($outPath);

        return $outPath;
    }
}
