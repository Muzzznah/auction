<?php

namespace App\Lib;

use App\Exceptions\FileException;

class File {

    use Helper;

    const MAXFILESIZE = 3000000;

    protected $name;
    protected $full_path;
    protected $type;
    protected $size;
    protected $tmp_name;
    protected $error;

    // =========================
    // DELETE FILE
    // =========================
    public static function deleteFile(string $destLoc): bool {

        if (!file_exists($destLoc)) {
            throw new FileException("File does not exist");
        }

        return unlink($destLoc);
    }

    // =========================
    // CONSTRUCTOR
    // =========================
    public function __construct($file) {

        foreach ($_FILES[$file] as $key => $value) {
            $this->$key = $value;
        }
    }

    // =========================
    // MOVE UPLOADED FILE
    // =========================
    public function moveUploadedFile(): bool {

        // check if file already exists
        if (file_exists(FILE_UPLOADLOC . $this->name)) {
            throw new FileException("File already exists", 0);
        }

        $result = move_uploaded_file(
            $this->tmp_name,
            FILE_UPLOADLOC . $this->name
        );

        if (!$result) {
            throw new FileException("Cannot move file", 1);
        }

        return $result;
    }
}