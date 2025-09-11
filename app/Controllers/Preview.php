<?php

namespace App\Controllers;
use App\Controllers\BaseController;

class Preview extends BaseController
{
    public function file($filename)
    {
        // Cek di suratmasuk dulu
        $filepathMasuk = FCPATH . 'uploads/suratmasuk/' . $filename;
        $filepathKeluar = FCPATH . 'uploads/suratkeluar/' . $filename;
        if (file_exists($filepathMasuk)) {
            $filepath = $filepathMasuk;
        } elseif (file_exists($filepathKeluar)) {
            $filepath = $filepathKeluar;
        } else {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('File tidak ditemukan');
        }
        // Ensure correct Content-Type for PDFs (some PHP installs report generic octet-stream)
        $ext = strtolower(pathinfo($filepath, PATHINFO_EXTENSION));
        $mime = mime_content_type($filepath);
        if ($ext === 'pdf') {
            $mime = 'application/pdf';
        }

        $response = service('response');
        $body = file_get_contents($filepath);
        // Add Content-Length to help browsers decide display vs download
        return $response
            ->setHeader('Content-Type', $mime)
            ->setHeader('Content-Disposition', 'inline; filename="'.$filename.'"')
            ->setHeader('Content-Length', (string) strlen($body))
            ->setBody($body);
    }
}