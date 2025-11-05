<?php

namespace App\Helpers;

use Aws\Credentials\Credentials;
use Aws\S3\S3Client;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Image;

class CmcS3Helper
{
    protected $s3Client;
    private $bucket = 'tanphat';

    public function __construct()
    {
        $accessKey = "2WWTZY2DRPK54ZPK6411";
        $secretKey = "Dv45Ptl35lepTxzeHeGJkmIGOGL0qOcOv9iSyDi8";
        $credentials = new Credentials($accessKey, $secretKey);
        $options = [
            'version' => 'latest',
            'region' => 'HCM',
            'signature_version' => 'v4',
            'credentials' => $credentials,
            'endpoint' => 'https://s3.cloud.cmctelecom.vn'
        ];
        $this->s3Client = new S3Client($options);
    }

    /**
     * @param UploadedFile[] $files
     * @param string $folder
     * @return array
     */
    public function putFiles($files, $folder)
    {
        $results = [];
        foreach ($files as $file) {
            $url = $this->putFile($file, $folder);
            if ($url) {
                $results[] = $url;
            }
        }
        return $results;
    }

    /**
     * @param UploadedFile $file
     * @param string $folder
     * @return mixed
     */
    public function putFile($file, $folder)
    {
        if ($file->isValid()) {
            $filename = $file->getClientOriginalName();
            $name = Str::slug(str_replace("/", "", $filename));
            $extension = pathinfo($filename, PATHINFO_EXTENSION);
            $destinationFileName = $name . '-' . time() . '-' . randomString(4);
            $destinationFile = $destinationFileName . '.' . $extension;
            $result = $this->s3Client->putObject([
                'Bucket' => $this->bucket,
                'Key' => "$folder/$destinationFile",
                'SourceFile' => $file,
                'ACL' => 'public-read',
            ]);

            return $result['ObjectURL'];
        }
        return false;
    }

    public function putFileProduct($file, $folder, $destinationPath = null)
    {
        if ($file->isValid()) {
            $filename = $file->getClientOriginalName();
            $name = Str::slug(str_replace("/", "", $filename));
            $extension = pathinfo($filename, PATHINFO_EXTENSION);
            $destinationFileName = $name . '-' . time() . '-' . randomString(4);
            $destinationFile = $destinationFileName . '.' . $extension;
            $result = $this->s3Client->putObject([
                'Bucket' => $this->bucket,
                'Key' => "$folder/$destinationFile",
                'SourceFile' => $file,
                'ACL' => 'public-read',
            ]);

            $imageThumbnail = Image::make($file)->resize(75, 75)->stream();
            $imageLarge = Image::make($file)->resize(200, 200)->stream();


            $thumbnail = $destinationFileName.'-thumbnail';
            $destinationFile = $thumbnail . '.' . $extension;

            $resultThumbnail = $this->s3Client->putObject([
                'Bucket' => $this->bucket,
                'Key' => "$folder/$destinationFile",
                'Body' => $imageThumbnail->__toString(),
                'ACL' => 'public-read',
            ]);

            $large = $destinationFileName.'-large';
            $destinationFile = $large . '.' . $extension;

            $resultLarge = $this->s3Client->putObject([
                'Bucket' => $this->bucket,
                'Key' => "$folder/$destinationFile",
                'Body' => $imageLarge->__toString(),
                'ACL' => 'public-read',
            ]);

            return [$result['ObjectURL'], $resultThumbnail['ObjectURL'], $resultLarge['ObjectURL']];
        }
        return false;

    }
}
