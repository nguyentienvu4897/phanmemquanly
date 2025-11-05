<?php
namespace App\ExcelImports;

use \Carbon\Carbon;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use File;
use Image;

class ImportWithImages
{
    protected $supported_image_format = ['jpg', 'jpeg', 'png'];
    protected $folder_dir = '/uploads/employees/';
    protected $large_size = 350;
    protected $thumbnail_size = 75;

    protected $excel;
    protected $work_sheet;
    protected $rows_data = [];

    public function __construct($file)
    {
        $this->excel = IOFactory::load($file);
        $this->work_sheet = $this->excel->getSheet(0);
        $this->getRowsData();
    }

    public function getRowsData() {
        foreach ($this->work_sheet->getRowDimensions() as $row) {
            if ($row->getRowIndex() >= $this->start_row) {
                array_push(
                    $this->rows_data,
                    [
                        'images' => [],
                        'error_image' => false,
                    ]
                );
            }
        }

        $folderDir = 'public'.$this->folder_dir;
        $destinationPath = base_path() . '/' . $folderDir;
        foreach ($this->work_sheet->getDrawingCollection() as $drawing) {
            if ($drawing instanceof Drawing) {
                $index = getRowIndexFromCoordinates($drawing->getCoordinates()) - $this->start_row;
                $zipReader = fopen($drawing->getPath(),'r');
                $imageContents = '';
                while (!feof($zipReader)) {
                    $imageContents .= fread($zipReader,1024);
                }
                fclose($zipReader);
                $extension = $drawing->getExtension();
                if (!in_array($extension, $this->supported_image_format)) {
                    $this->rows_data[$index]['error_image'] = true;
                    continue;
                }
                $destinationFileName = time() . randomString(16);
                $destinationFile = $destinationFileName.'.'.$extension;
                file_put_contents($destinationPath.$destinationFile, $imageContents);
                $image = Image::make($destinationPath.$destinationFile);
                $image->resize($this->large_size, $this->large_size)->save($destinationPath.$destinationFileName."-large.".$extension);
                $image->resize($this->thumbnail_size, $this->thumbnail_size)->save($destinationPath.$destinationFileName."-thumbnail.".$extension);

                array_push($this->rows_data[$index]['images'], $this->folder_dir.$destinationFile);
            }
        }
    }

    public function deleteImagesOnInvalid($index) {
        if (!isset($this->rows_data[$index])) return;
        foreach($this->rows_data[$index]['images'] as $image) {
            if (file_exists(public_path().$image)) unlink(public_path().$image);
            if (file_exists(getThumbnail(public_path().$image))) unlink(getThumbnail(public_path().$image));
            if (file_exists(getLarge(public_path().$image))) unlink(getLarge(public_path().$image));
        }
    }
}
