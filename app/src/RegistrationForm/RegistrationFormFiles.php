<?php

namespace app\RegistrationForm;

use SilverStripe\Control\Controller;
use SilverStripe\MultiForm\Models\MultiFormSession;
use SilverStripe\ORM\DataObject;

class RegistrationFormFiles extends DataObject {

    private static $table_name = 'app_RegistrationFormFiles';

    /** FileGroup values; team member CVs use RegistrationForm_TeamMember::CV_FILE_GROUP_OFFSET + n */
    public const GROUP_IDEA = 1;
    public const GROUP_CV = 2;
    public const GROUP_URKUNDE = 3;
    public const GROUP_WEITERE = 4;

    /** max. number of documents per categorized group (Weitere, Urkunden) */
    public const MAX_CATEGORIZED_FILES = 5;

    private static $db = [
        'FileGroup' => 'Int', // see GROUP_* constants
        'FileName' => 'Varchar',
        'Category' => 'Varchar(100)', // Dokumentart (GROUP_WEITERE, GROUP_URKUNDE)
    ];

    private static array $has_one = [
        'MultiFormSession' => MultiFormSession::class
    ];

    public function generatedPath($absolute = true) {
        $multiFormSessionID = $this->MultiFormSessionID;
        $fileGroup = $this->FileGroup;
        $path = "/temp/registration-form/" . $multiFormSessionID . "/" . $fileGroup . "/" . $this->FileName;
        return $absolute ? ASSETS_PATH . $path : $path;
    }

    public function getSize() {
        $filePath = $this->generatedPath();
        if (file_exists($filePath)) {
            $sizeInBytes = filesize($filePath);
            if ($sizeInBytes >= 1073741824) {
                return number_format($sizeInBytes / 1073741824, 2) . ' GB';
            } elseif ($sizeInBytes >= 1048576) {
                return number_format($sizeInBytes / 1048576, 2) . ' MB';
            } elseif ($sizeInBytes >= 1024) {
                return number_format($sizeInBytes / 1024, 2) . ' KB';
            } else {
                return $sizeInBytes . ' Bytes';
            }
        }
        return 'Datei nicht gefunden';
    }

    public function getTitle() {
        return $this->FileName;
    }

    /**
     * Single-file upload of $fieldName for $group (one file per group, a new
     * upload replaces the old one). Type and size are already checked by the
     * FileField during form validation.
     */
    public static function storeSingleUpload(int $sessionID, int $group, string $fieldName): void
    {
        $upload = $_FILES[$fieldName] ?? null;
        if (!is_array($upload) || ($upload['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK || !is_uploaded_file($upload['tmp_name'])) {
            return;
        }

        foreach (self::get()->filter(['MultiFormSessionID' => $sessionID, 'FileGroup' => $group]) as $oldFile) {
            $oldFile->deleteWithTempFile();
        }
        Controller::curr()->saveTempFile($sessionID, $group, $upload['name'], $upload['tmp_name']);
    }

    public function deleteWithTempFile(): void
    {
        if (file_exists($this->generatedPath())) {
            unlink($this->generatedPath());
        }
        $this->delete();
    }

}