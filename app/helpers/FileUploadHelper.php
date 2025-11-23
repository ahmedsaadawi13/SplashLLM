<?php
// FILE: /app/helpers/FileUploadHelper.php

class FileUploadHelper {

    private $allowedExtensions = [];
    private $maxFileSize = 10485760; // 10MB
    private $uploadPath = '';
    private $errors = [];

    public function __construct($uploadPath = null) {
        if ($uploadPath === null) {
            $uploadPath = __DIR__ . '/../../storage/uploads';
        }
        $this->uploadPath = rtrim($uploadPath, '/');

        if (!is_dir($this->uploadPath)) {
            mkdir($this->uploadPath, 0755, true);
        }
    }

    public function setAllowedExtensions($extensions) {
        $this->allowedExtensions = $extensions;
        return $this;
    }

    public function setMaxFileSize($bytes) {
        $this->maxFileSize = $bytes;
        return $this;
    }

    public function upload($file, $customName = null) {
        if (!isset($file['error']) || is_array($file['error'])) {
            $this->errors[] = 'Invalid file upload';
            return false;
        }

        if ($file['error'] !== UPLOAD_ERR_OK) {
            $this->errors[] = $this->getUploadErrorMessage($file['error']);
            return false;
        }

        if ($file['size'] > $this->maxFileSize) {
            $this->errors[] = 'File size exceeds maximum allowed size';
            return false;
        }

        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        if (!empty($this->allowedExtensions) && !in_array($extension, $this->allowedExtensions)) {
            $this->errors[] = 'File type not allowed';
            return false;
        }

        if ($customName) {
            $filename = $customName . '.' . $extension;
        } else {
            $filename = uniqid() . '_' . time() . '.' . $extension;
        }

        $destination = $this->uploadPath . '/' . $filename;

        if (!move_uploaded_file($file['tmp_name'], $destination)) {
            $this->errors[] = 'Failed to move uploaded file';
            return false;
        }

        return [
            'filename' => $filename,
            'path' => $destination,
            'size' => $file['size'],
            'extension' => $extension,
            'original_name' => $file['name']
        ];
    }

    public function uploadText($file) {
        $result = $this->setAllowedExtensions(['txt', 'md', 'csv'])
                       ->upload($file);

        if ($result) {
            $result['content'] = file_get_contents($result['path']);
        }

        return $result;
    }

    public function getErrors() {
        return $this->errors;
    }

    private function getUploadErrorMessage($errorCode) {
        switch ($errorCode) {
            case UPLOAD_ERR_INI_SIZE:
            case UPLOAD_ERR_FORM_SIZE:
                return 'File size exceeds limit';
            case UPLOAD_ERR_PARTIAL:
                return 'File was only partially uploaded';
            case UPLOAD_ERR_NO_FILE:
                return 'No file was uploaded';
            case UPLOAD_ERR_NO_TMP_DIR:
                return 'Missing temporary folder';
            case UPLOAD_ERR_CANT_WRITE:
                return 'Failed to write file to disk';
            case UPLOAD_ERR_EXTENSION:
                return 'File upload stopped by extension';
            default:
                return 'Unknown upload error';
        }
    }

    public static function deleteFile($filepath) {
        if (file_exists($filepath)) {
            return unlink($filepath);
        }
        return false;
    }
}
