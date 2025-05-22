<?php
declare(strict_types = 1);
function storeUploadedDocument(array $file): array {
    $uploadFolder = '../order-files/';

    // Step 1: Check for upload errors
    if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'message' => 'File upload error.'];
    }

    // Step 2: Validate allowed MIME types
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mimeType = $finfo->file($file['tmp_name']);

    $allowedTypes = [
        'application/pdf' => '.pdf',
        'text/plain' => '.txt',
        'application/msword' => '.doc',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => '.docx'
    ];

    if (!array_key_exists($mimeType, $allowedTypes)) {
        return ['success' => false, 'message' => 'Unsupported file type.'];
    }

    // Step 3: Limit file size (e.g., 10MB)
    if ($file['size'] > 10 * 1024 * 1024) {
        return ['success' => false, 'message' => 'File too large (max 10MB).'];
    }

    // Step 4: Ensure upload directory exists
    if (!is_dir($uploadFolder)) {
        mkdir($uploadFolder, 0755, true);
    }

    // Step 5: Generate unique filename with correct extension
    $extension = $allowedTypes[$mimeType];
    do {
        $filename = time() . '_' . bin2hex(random_bytes(4)) . $extension;
        $fullPath = $uploadFolder . $filename;
    } while (file_exists($fullPath));

    // Step 6: Move uploaded file
    if (move_uploaded_file($file['tmp_name'], $fullPath)) {
        return [
            'success' => true,
            'message' => 'File uploaded successfully.',
            'path' => $fullPath
        ];
    }

    return ['success' => false, 'message' => 'Failed to store uploaded file.'];
}
?>
