<?php

namespace App\Services\RAG;

class ContextBuilderService
{
    public function build(array $results): string
    {
        if(empty($results)) {
            return 'Tidak ditemukan informasi yang relevan dalam dokumen.';
        }

        $context = "Berikut Informasi dari Dokumen Knowledge Base:\n\n";

        foreach ($results as $index => $result){
            $context .= "SUMBER" . ($index + 1) . "\n";
            $context .= "Dokumen" .
                ($result['document_title'] ?? 'Tidak diketahui') . "\n";

            $context .= "Chunk ID: " .
                ($result['chunk_id'] ?? '-') . "\n";

            $context .= "Isi informasi:\n";
            $context .= ($result['content'] ?? '') . "\n\n";

            $context .= "------------------------------\n\n";
        }

        return trim($context);

    }
}