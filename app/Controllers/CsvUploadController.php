<?php

namespace App\Controllers;

use App\Models\AppReviewModel;

class CsvUploadController extends BaseController
{
    protected $appReviewModel;

    public function __construct()
    {
        $this->appReviewModel = new AppReviewModel();
    }

    public function index()
    {
        return view('csv_upload_view');
    }

    public function upload()
    {
        $validation = \Config\Services::validation();
        
        // Validasi file upload
        $validation->setRules([
            'csv_file' => [
                'rules' => 'uploaded[csv_file]|max_size[csv_file,800240]|ext_in[csv_file,csv]',
                'errors' => [
                    'uploaded' => 'File CSV harus diupload',
                    'max_size' => 'Ukuran file maksimal 800MB',
                    'ext_in' => 'File harus berformat CSV'
                ]
            ]
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $csvFile = $this->request->getFile('csv_file');
        
        if (!$csvFile->isValid()) {
            return redirect()->back()->with('error', 'File upload gagal');
        }

        try {
            // Baca file CSV
            $csvData = array_map(function($line) {
                return str_getcsv($line, ',', '"', '\\');
            }, file($csvFile->getTempName()));
            
            if (empty($csvData)) {
                return redirect()->back()->with('error', 'File CSV kosong');
            }

            // Ambil header
            $headers = array_shift($csvData);
            
            // Mapping header ke field database
            $headerMapping = [
                'reviewId' => 'reviewId',
                'userName' => 'userName',
                'userImage' => 'userImage',
                'content' => 'content',
                'score' => 'score',
                'thumbsUpCount' => 'thumbsUpCount',
                'reviewCreatedVersion' => 'reviewCreatedVersion',
                'at' => 'at',
                'replyContent' => 'replyContent',
                'repliedAt' => 'repliedAt',
                'appVersion' => 'appVersion',
                'sortOrder' => 'sortOrder',
                'appId' => 'appId'
            ];

            $successCount = 0;
            $errorCount = 0;
            $errors = [];

            foreach ($csvData as $rowIndex => $row) {
                if (count($row) != count($headers)) {
                    $errors[] = "Baris " . ($rowIndex + 2) . ": Jumlah kolom tidak sesuai";
                    $errorCount++;
                    continue;
                }

                // Buat array asosiatif
                $rowData = array_combine($headers, $row);
                
                // Siapkan data untuk insert
                $insertData = [];
                
                foreach ($headerMapping as $csvField => $dbField) {
                    if (isset($rowData[$csvField])) {
                        $insertData[$dbField] = $this->formatFieldValue($dbField, $rowData[$csvField]);
                    }
                }

                // Validasi data wajib
                if (empty($insertData['reviewId'])) {
                    $errors[] = "Baris " . ($rowIndex + 2) . ": reviewId kosong";
                    $errorCount++;
                    continue;
                }

                try {
                    // Cek apakah reviewId sudah ada
                    $existing = $this->appReviewModel->where('reviewId', $insertData['reviewId'])->first();
                    
                    if ($existing) {
                        // Update data yang sudah ada
                        $this->appReviewModel->update($existing['id'], $insertData);
                    } else {
                        // Insert data baru
                        $this->appReviewModel->insert($insertData);
                    }
                    
                    $successCount++;
                } catch (\Exception $e) {
                    $errors[] = "Baris " . ($rowIndex + 2) . ": " . $e->getMessage();
                    $errorCount++;
                }
            }

            $message = "Upload CSV berhasil! Data berhasil diproses: $successCount, Gagal: $errorCount";
            
            if (!empty($errors)) {
                $message .= "\n\nDetail error:\n" . implode("\n", array_slice($errors, 0, 10));
                if (count($errors) > 10) {
                    $message .= "\n... dan " . (count($errors) - 10) . " error lainnya";
                }
            }

            return redirect()->back()->with('success', $message);

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error membaca file CSV: ' . $e->getMessage());
        }
    }

    /**
     * Format nilai field sesuai tipe data database
     */
    private function formatFieldValue($field, $value)
    {
        if ($value === '' || $value === null) {
            return null;
        }

        switch ($field) {
            case 'score':
            case 'thumbsUpCount':
                return (int) $value;
            case 'at':
            case 'repliedAt':
                // Format datetime: YYYY-MM-DD HH:MM:SS
                if (strtotime($value)) {
                    return date('Y-m-d H:i:s', strtotime($value));
                }
                return null;
            default:
                return $value;
        }
    }

    /**
     * Download contoh file CSV
     */
    public function downloadTemplate()
    {
        $headers = [
            'reviewId',
            'userName',
            'userImage',
            'content',
            'score',
            'thumbsUpCount',
            'reviewCreatedVersion',
            'at',
            'replyContent',
            'repliedAt',
            'appVersion',
            'sortOrder',
            'appId'
        ];

        // Buat contoh data
        $sampleData = [
            [
                'review_12345',
                'John Doe',
                'https://example.com/image.jpg',
                'This is a great app!',
                '5',
                '10',
                '1.0.0',
                '2024-01-15 10:30:00',
                'Thank you for your feedback!',
                '2024-01-15 11:00:00',
                '1.0.0',
                '1',
                'com.example.app'
            ]
        ];

        // Set header untuk download
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="template_app_reviews.csv"');
        
        // Buat file CSV
        $output = fopen('php://output', 'w');
        fputcsv($output, $headers, ',', '"', '\\');
        
        foreach ($sampleData as $row) {
            fputcsv($output, $row, ',', '"', '\\');
        }
        
        fclose($output);
        exit;
    }
}