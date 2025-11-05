<?php

namespace App\Helpers;

use App\Model\Common\File;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Storage;
class FileHelper
{
    /**
     * @param UploadedFile[] $files
     * @param $folder
     * @param null $id
     * @param null $class
     * @param null $type
     * @return array
     */
    public static function uploadFiles($files, $folder, $id = null, $class = null, $type = null, $uploadToS3 = true)
    {
        $rsl = [];
        foreach ($files as $file) {
            $rsl[] = self::uploadFile($file, $folder, $id, $class, $type, $uploadToS3);
        }

        return $rsl;
    }

    /**
     * @param UploadedFile $file
     * @param $folder
     * @param null $id
     * @param null $class
     * @param null $type
     * @return array
     */
    public static function uploadFile($file, $folder, $id = null, $class = null, $type = null, $uploadToS3 = true)
    {
        $folderDir = implode(DIRECTORY_SEPARATOR, ["public", "uploads", $folder]);
        $destinationPath = base_path() . DIRECTORY_SEPARATOR . $folderDir;

        if ($file->isValid()) {
            // make destination file name
            $filename = $file->getClientOriginalName();

            if ($uploadToS3) {
                $s3Client = new CmcS3Helper();
                $path = $s3Client->putFile($file, $folder);
            } else {
                $name = Str::slug($filename);
                $extension = pathinfo($filename, PATHINFO_EXTENSION);
                $destinationFileName = $name . '-' . time() . '-' . randomString(4);
                $destinationFile = $destinationFileName . '.' . $extension;
                $file->move($destinationPath, $destinationFile);
                $path = DIRECTORY_SEPARATOR . implode(DIRECTORY_SEPARATOR, ["uploads", $folder, $destinationFile]);
            }

            $file_data = [
                'name' => $filename,
                'path' => $path,
                'type' => $type
            ];

            if ($id && $class) {
                self::saveFile($file_data, $id, $class);
            }

            return $file_data;
        }
        return [];
    }

    public static function uploadImageProduct($file, $folder, $id = null, $class = null, $type = null, $uploadToS3 = true)
    {
        $folderDir = implode(DIRECTORY_SEPARATOR, ["public", "uploads", $folder]);
        $destinationPath = base_path() . DIRECTORY_SEPARATOR . $folderDir;

        if ($file->isValid()) {
            // make destination file name
            $filename = $file->getClientOriginalName();

            if ($uploadToS3) {
                $s3Client = new CmcS3Helper();
                list($path, $path2, $path3) = $s3Client->putFileProduct($file, $folder, $destinationPath);

            } else {
                $name = Str::slug($filename);
                $extension = pathinfo($filename, PATHINFO_EXTENSION);
                $destinationFileName = $name . '-' . time() . '-' . randomString(4);
                $destinationFile = $destinationFileName . '.' . $extension;
                $file->move($destinationPath, $destinationFile);
                $path = DIRECTORY_SEPARATOR . implode(DIRECTORY_SEPARATOR, ["uploads", $folder, $destinationFile]);
            }

            $file_data = [
                'name' => $filename,
                'path' => $path,
                'type' => $type
            ];

            $file_data_2 = [
                'name' => $filename,
                'path' => $path2,
                'type' => $type
            ];

            $file_data_3 = [
                'name' => $filename,
                'path' => $path3,
                'type' => $type
            ];

            if ($id && $class) {
                self::saveFile($file_data, $id, $class);
                self::saveFile($file_data_2, $id, $class);
                self::saveFile($file_data_3, $id, $class);
            }

            return $file_data;
        }
        return [];
    }

    /**
     * Save file in database
     *
     * @param $file_data
     * @param $id
     * @param $class
     * @return mixed
     */
    public static function saveFile($file_data, $id, $class)
    {
        $file_data['fileable_id'] = $id;
        $file_data['fileable_type'] = $class;
        $file = new File($file_data);
        $file->save();

        return $file;
    }

    /**
     * Chỉ cập nhật lại trong db, ko xóa khỏi db, ko xóa file
     * @param $fileIds
     * @param $id
     * @param $class
     */
    public static function deleteFiles($fileIds, $id, $class)
    {
        if (!is_array($fileIds)) {
            $fileIds = [$fileIds];
        }
        File::query()
            ->where('fileable_id', $id)
            ->where('fileable_type', $class)
            ->whereIn('id', $fileIds)
            ->where([
                'fileable_id' => $id,
                'fileable_type' => $class
            ])->update([
                'fileable_id' => null,
                'fileable_type' => null
            ]);
    }

    public static function copyFiles($fileIds, $id, $class, $folder) {
        if (!is_array($fileIds)) {
            $fileIds = [$fileIds];
        }
        $files = File::whereIn('id', $fileIds)->get();
        $folderDir = implode(DIRECTORY_SEPARATOR, ["uploads", $folder]);

        foreach($files as $file) {
            try {
                $filename = $file->name;
                $name = Str::slug($filename);
                $extension = pathinfo($filename, PATHINFO_EXTENSION);
                $destinationFileName = $name . '-' . time() . '-' . randomString(4);
                $destinationFile = $destinationFileName . '.' . $extension;

                $path = public_path().'/uploads/'.$folder;
                \File::isDirectory($path) or \File::makeDirectory($path, 0777, true, true);

                $des = $folderDir.'/'.$destinationFile;
                $dir = str_replace('/uploads/', 'uploads/', $file->path);
                \File::copy($dir, $des);
                $file_data = [
                    'name' => $filename,
                    'path' => DIRECTORY_SEPARATOR . implode(DIRECTORY_SEPARATOR, ["uploads", $folder, $destinationFile])
                ];
                if ($id && $class) {
                    self::saveFile($file_data, $id, $class);
                }
            } catch (\Exception $e) {
                continue;
            }
        }
    }

    /**
     * Xóa trong db và xóa file
     * @param $fileIds
     * @param $id
     * @param $class
     */
    public static function forceDeleteFiles($fileIds, $id, $class)
    {
        if (!is_array($fileIds)) {
            $fileIds = [$fileIds];
        }
        File::query()
            ->where('fileable_id', $id)
            ->where('fileable_type', $class)
            ->whereIn('id', $fileIds)
            ->where([
                'fileable_id' => $id,
                'fileable_type' => $class
            ])->delete();
        // todo: xóa file khỏi hệ thống
    }

    /**
     * @param $url
     * @return UploadedFile
     */
    public static function getFilePDF($url) {
        //get name file by url and save in object-file
        $path_parts = pathinfo($url);

        $file = new \Illuminate\Http\UploadedFile(
            $url,
            $path_parts['basename'],
            'application/pdf',
            UPLOAD_ERR_OK,
            true
        );

        return $file;
    }

    public static function getFileExcel($url) {
        //get name file by url and save in object-file
        $path_parts = pathinfo($url);

        $file = new \Illuminate\Http\UploadedFile(
            $url,
            $path_parts['basename'],
            'application/csv',
            UPLOAD_ERR_OK,
            true
        );

        return $file;
    }

}
