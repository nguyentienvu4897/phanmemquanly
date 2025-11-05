<?php

namespace App\Http\Controllers\Common;

use Illuminate\Http\Request;
use Response;
use File;
use Image;
use Illuminate\Support\Str;
use Validator;
use \stdClass;
use App\Http\Controllers\Controller;

class UploadController extends Controller
{
    function uploadProductImg(Request $request)
    {
        if ($request->ajax()) {
            $validate = Validator::make(
                $request->all(),
                [
                    'file' => 'required',
                ],
                [
                    'file.required' => 'Không được để trống',
                    'file.*.mimes' => 'Không hợp lệ',
                ]
            );

            $json = new stdClass();

            if ($validate->fails()) {
                $json->success = false;
                $json->errors = $validate->errors();
                $json->message = "Upload thất bại!";
                return Response::json($json);
            }
            if ($request->hasFile('file')) {
                $imageFiles = $request->file('file');
                // set destination path
                $folderDir = 'public/uploads/products/';
                $destinationPath = base_path() . '/' . $folderDir;
                // this form uploads multiple files
                $result = array();
                foreach ($request->file('file') as $fileKey => $fileObject ) {
                    // make sure each file is valid
                    if ($fileObject->isValid()) {
                        // make destination file name
                        $file = $fileObject->getClientOriginalName();
                        $filename = Str::slug(pathinfo($file, PATHINFO_FILENAME));
                        $extension = pathinfo($file, PATHINFO_EXTENSION);
                        $destinationFileName = time() . $filename;
                        $destinationFile = $destinationFileName.'.'.$extension;
                        // move the file from tmp to the destination path
                        $fileObject->move($destinationPath, $destinationFile);
                        $image = Image::make($destinationPath.$destinationFile);
                        $image->resize(800, 800)->save($destinationPath.$destinationFileName."-large.".$extension);
                        $image->resize(75, 75)->save($destinationPath.$destinationFileName."-thumbnail.".$extension);
                        array_push($result, '/uploads/products/'.$destinationFile);
                    }
                }
                return Response::json(array(
                    'success' => true,
                    'data'   => $result
                ));
            }
        }
    }

    function uploadEmployeeImg(Request $request)
    {
        if ($request->ajax()) {
            $validate = Validator::make(
                $request->all(),
                [
                    'file' => 'required',
                    'file.*' => 'mimes:jpg,jpeg,png'
                ],
                [
                    'file.required' => 'Không được để trống',
                    'file.*.mimes' => 'Không hợp lệ',
                ]
            );

            $json = new stdClass();

            if ($validate->fails()) {
                $json->success = false;
                $json->errors = $validate->errors();
                $json->message = "Upload thất bại!";
                return Response::json($json);
            }
            if ($request->hasFile('file')) {
                $imageFiles = $request->file('file');
                // set destination path
                $folderDir = 'public/uploads/employees/';
                $destinationPath = base_path() . '/' . $folderDir;
                // this form uploads multiple files
                $result = array();
                foreach ($request->file('file') as $fileKey => $fileObject ) {
                    // make sure each file is valid
                    if ($fileObject->isValid()) {
                        // make destination file name
                        $file = $fileObject->getClientOriginalName();
                        $filename = Str::slug(pathinfo($file, PATHINFO_FILENAME));
                        $extension = pathinfo($file, PATHINFO_EXTENSION);
                        $destinationFileName = time() . $filename;
                        $destinationFile = $destinationFileName.'.'.$extension;
                        // move the file from tmp to the destination path
                        $fileObject->move($destinationPath, $destinationFile);
                        $image = Image::make($destinationPath.$destinationFile);
                        $image->resize(350, 350)->save($destinationPath.$destinationFileName."-large.".$extension);
                        $image->resize(75, 75)->save($destinationPath.$destinationFileName."-thumbnail.".$extension);
                        array_push($result, '/uploads/employees/'.$destinationFile);
                    }
                }
                return Response::json(array(
                    'success' => true,
                    'data'   => $result
                ));
            }
        }
    }

    function uploadCustomerImg(Request $request)
    {
        if ($request->ajax()) {
            $validate = Validator::make(
                $request->all(),
                [
                    'file' => 'required',
                    'file.*' => 'mimes:jpg,jpeg,png'
                ],
                [
                    'file.required' => 'Không được để trống',
                    'file.*.mimes' => 'Không hợp lệ',
                ]
            );

            $json = new stdClass();

            if ($validate->fails()) {
                $json->success = false;
                $json->errors = $validate->errors();
                $json->message = "Upload thất bại!";
                return Response::json($json);
            }
            if ($request->hasFile('file')) {
                $imageFiles = $request->file('file');
                // set destination path
                $folderDir = 'public/uploads/customers/';
                $destinationPath = base_path() . '/' . $folderDir;
                // this form uploads multiple files
                $result = array();
                foreach ($request->file('file') as $fileKey => $fileObject ) {
                    // make sure each file is valid
                    if ($fileObject->isValid()) {
                        // make destination file name
                        $file = $fileObject->getClientOriginalName();
                        $filename = Str::slug(pathinfo($file, PATHINFO_FILENAME));
                        $extension = pathinfo($file, PATHINFO_EXTENSION);
                        $destinationFileName = time() . $filename;
                        $destinationFile = $destinationFileName.'.'.$extension;
                        // move the file from tmp to the destination path
                        $fileObject->move($destinationPath, $destinationFile);
                        $image = Image::make($destinationPath.$destinationFile);
                        $image->resize(800, 800)->save($destinationPath.$destinationFileName."-large.".$extension);
                        $image->resize(75, 75)->save($destinationPath.$destinationFileName."-thumbnail.".$extension);
                        array_push($result, '/uploads/customers/'.$destinationFile);
                    }
                }
                return Response::json(array(
                    'success' => true,
                    'data'   => $result
                ));
            }
        }
    }

    function uploadImg(Request $request)
    {
        if ($request->ajax()) {
            $validate = Validator::make(
                $request->all(),
                [
                    'file' => 'required',
                    'file.*' => 'mimes:jpg,jpeg,png'
                ],
                [
                    'file.required' => 'Không được để trống',
                    'file.*.mimes' => 'Không hợp lệ',
                ]
            );

            $json = new stdClass();

            if ($validate->fails()) {
                $json->success = false;
                $json->errors = $validate->errors();
                $json->message = "Upload thất bại!";
                return Response::json($json);
            }
            if ($request->hasFile('file')) {
                $imageFiles = $request->file('file');
                // set destination path
                $folderDir = 'public/uploads/';
                $destinationPath = base_path() . '/' . $folderDir;
                // this form uploads multiple files
                $result = array();
                foreach ($request->file('file') as $fileKey => $fileObject ) {
                    // make sure each file is valid
                    if ($fileObject->isValid()) {
                        // make destination file name
                        $file = $fileObject->getClientOriginalName();
                        $filename = Str::slug(pathinfo($file, PATHINFO_FILENAME));
                        $extension = pathinfo($file, PATHINFO_EXTENSION);
                        $destinationFileName = time() . $filename;
                        $destinationFile = $destinationFileName.'.'.$extension;
                        // move the file from tmp to the destination path
                        $fileObject->move($destinationPath, $destinationFile);
                        $image = Image::make($destinationPath.$destinationFile);
                        array_push($result, '/uploads/'.$destinationFile);
                    }
                }
                return Response::json(array(
                    'success' => true,
                    'data'   => $result
                ));
            }
        }
    }

    function deleteImg(Request $request) {
        if (file_exists(public_path().$request->get('img'))) unlink(public_path().$request->get('img'));
        return Response::json(array(
            'success' => true
        ));
    }
}
