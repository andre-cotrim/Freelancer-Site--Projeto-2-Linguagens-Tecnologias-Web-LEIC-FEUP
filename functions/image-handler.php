<?php

declare(strict_types=1);
function storeUploadedImage(array $image): array
{
    $uploadFolder = '../uploads/';

    // Step 1: Check for errors
    if (!isset($image) || $image['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'message' => 'File upload error.'];
    }

    // Step 2: Validate it's an image
    $imageInfo = getimagesize($image['tmp_name']);
    if ($imageInfo === false) {
        return ['success' => false, 'message' => 'File is not a valid image.'];
    }

    // Step 3: Allow only specific types
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    if (!in_array($imageInfo['mime'], $allowedTypes)) {
        return ['success' => false, 'message' => 'Unsupported image type.'];
    }

    // Step 4: Limit file size (e.g. 5MB)
    if ($image['size'] > 5 * 1024 * 1024) {
        return ['success' => false, 'message' => 'Image too large (max 5MB).'];
    }

    // Step 5: Ensure uploads folder exists
    if (!is_dir($uploadFolder)) {
        mkdir($uploadFolder, 0755, true);
    }

    // Step 6: Generate unique filename
    $extension = image_type_to_extension($imageInfo[2]); // e.g. .jpg, .png
    do {
        $filename = time() . '_' . bin2hex(random_bytes(4)) . $extension;
        $fullPath = $uploadFolder . $filename;
    } while (file_exists($fullPath));

    // Step 7: Save image
    if (move_uploaded_file($image['tmp_name'], $fullPath)) {
        return [
            'success' => true,
            'message' => 'Image uploaded.',
            'path' => $uploadFolder . $filename // e.g. ../uploads/image.png
        ];
    }

    return ['success' => false, 'message' => 'Failed to move uploaded file.'];
}


function deleteImageFile(string $relativePath, string $baseFolder = ''): array
{
    $fullPath = $baseFolder . $relativePath;

    // Basic validation to avoid abuse
    if (!preg_match('/^[\w\.\-\/]+\/[\w\.\-]+\.(jpg|jpeg|png|gif|webp)$/i', $relativePath)) {
        return ['success' => false, 'message' => 'Invalid image path.'];
    }

    if (!file_exists($fullPath)) {
        return ['success' => false, 'message' => 'File does not exist.'];
    }

    if (!unlink($fullPath)) {
        return ['success' => false, 'message' => 'Failed to delete image.'];
    }

    return ['success' => true, 'message' => 'Image deleted successfully.'];
}

function getImagePath(Service $service): string
{
    $defaultImage = '../uploads/default_service_pic.jpg';
    $imagePath = $defaultImage;

    if (!empty($service->imagePath)) {
        $serverPath = __DIR__ . '/' . ltrim($service->imagePath, '/');
        if (file_exists($serverPath)) {
            $imagePath = htmlspecialchars($service->imagePath);
        }
    }
    return $imagePath;
}
