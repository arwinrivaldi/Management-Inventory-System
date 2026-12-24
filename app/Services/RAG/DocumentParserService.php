<?php

namespace App\Services\RAG;

use RuntimeException;
use PhpOffice\PhpWord\IOFactory;
use Symfony\Component\Process\Process;

class DocumentParserService
{
    /**
     * Ekstraksi teks berdasarkan tipe file.
     */
    public function extract(string $filePath, string $fileType): string
    {
        if (!is_file($filePath)) {
            throw new RuntimeException('File dokumen tidak ditemukan.');
        }

        $text = match (strtolower($fileType)) {
            'pdf' => $this->extractPdf($filePath),
            'docx' => $this->extractDocx($filePath),
            'txt' => $this->extractTxt($filePath),
            default => throw new RuntimeException(
                'Format dokumen tidak didukung.'
            ),
        };

        $text = $this->cleanText($text);

        if (trim($text) === '') {
            throw new RuntimeException(
                'Tidak ada teks yang berhasil diekstrak dari dokumen.'
            );
        }

        return $text;
    }

    /**
     * Membaca file PDF menggunakan Poppler.
     */
    private function extractPdf(string $filePath): string
    {
        $pdftotext = 'C:\\poppler\\Library\\bin\\pdftotext.exe';

        if (!file_exists($pdftotext)) {
            throw new RuntimeException(
                'Poppler pdftotext.exe tidak ditemukan.'
            );
        }

        $process = new Process([
            $pdftotext,
            '-enc',
            'UTF-8',
            '-layout',
            '-nopgbrk',
            $filePath,
            '-',
        ]);

        $process->setTimeout(120);
        $process->mustRun();

        return $process->getOutput();
    }

    /**
     * Membaca file DOCX.
     */
    private function extractDocx(string $filePath): string
    {
        $phpWord = IOFactory::load($filePath);
        $result = [];

        foreach ($phpWord->getSections() as $section) {
            $result[] = $this->extractElements(
                $section->getElements()
            );
        }

        return implode("\n", $result);
    }

    /**
     * Membaca elemen DOCX secara rekursif.
     */
    private function extractElements(array $elements): string
    {
        $result = [];

        foreach ($elements as $element) {
            if (method_exists($element, 'getRows')) {
                foreach ($element->getRows() as $row) {
                    foreach ($row->getCells() as $cell) {
                        $result[] = $this->extractElements(
                            $cell->getElements()
                        );
                    }
                }
            } elseif (method_exists($element, 'getElements')) {
                $result[] = $this->extractElements(
                    $element->getElements()
                );
            } elseif (method_exists($element, 'getText')) {
                $result[] = $element->getText();
            }
        }

        return implode("\n", array_filter($result));
    }

    /**
     * Membaca file TXT.
     */
    private function extractTxt(string $filePath): string
    {
        $text = file_get_contents($filePath);

        if ($text === false) {
            throw new RuntimeException('Gagal membaca file TXT.');
        }

        return $text;
    }

    /**
     * Membersihkan teks hasil ekstraksi.
     */
    private function cleanText(string $text): string
    {
        // Hapus BOM dan karakter null.
        $text = preg_replace('/^\xEF\xBB\xBF/', '', $text);
        $text = str_replace("\0", '', $text);

        // Normalisasi line endings.
        $text = str_replace(["\r\n", "\r"], "\n", $text);

        // Rapikan spasi dan tab.
        $text = preg_replace('/[ \t]+/u', ' ', $text);

        // Hilangkan baris kosong berlebihan.
        $text = preg_replace('/\n{3,}/u', "\n\n", $text);

        return trim($text);
    }
}
