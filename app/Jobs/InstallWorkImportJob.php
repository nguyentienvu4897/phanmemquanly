<?php

namespace App\Jobs;

use App\ExcelImports\InstallWorkImport;
use App\Helpers\NotificationHelper;
use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Carbon;
use Maatwebsite\Excel\Facades\Excel;

class InstallWorkImportJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $filePath;
    protected $user;
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($filePath, $user)
    {
        $this->filePath = $filePath;
        // $this->file = $file;
        $this->user = $user;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $this->writelog('');
        $this->writelog('-------------' .Carbon::now()->format('Y-m-d H:i'). '-------------');
        $this->writelog('Đang xử lý Import ... ');
        $this->writelog('');
        $file = storage_path('app/' . $this->filePath);
        try {
            $import = new InstallWorkImport($file);
            Excel::import($import, $file);
        } catch (Exception $e) {
            NotificationHelper::sendNotify($this->user, '', 'Import công lắp đặt thất bại!');
        }


        $importCount = 'Đã import thành công: ' . ($import->getImportCount() ?? 0) . ' bản ghi.';
        $this->writelog($importCount);
        $skip = 'Đã bỏ qua: ' . ($import->getSkipCount() ?? 0) . ' bản ghi';
        $this->writelog($skip);
        $invalid = 'Không hợp lệ:' . $import->getInvalidCount();
        $this->writelog($invalid);
        foreach ($import->getInvalidRows() as $row) {
            $this->writelog('Dòng ' . $row['index'] . ': ' . $row['detail'] . '.');
        }
        $this->writelog('');
        $this->writelog('Import thành công!');
        $url = route('products.importLogLink', ['file_name' => 'log_' . Carbon::now()->format('Y-m-d')], false);
        NotificationHelper::sendNotify($this->user, $url, 'Import công lắp đặt thành công!');
    }

    /**
     * @param $log_msg
     * @return void
     */
    public function writelog($log_msg)
    {
        $log_filename = public_path('product_logs');
        if (!file_exists($log_filename)) {
            // create directory/folder uploads.
            mkdir($log_filename, 0777, true);
        }
        $log_file_data = $log_filename . '/log_' . Carbon::now()->format('Y-m-d') . '.log';
        // if you don't add `FILE_APPEND`, the file will be erased each time you add a log
        file_put_contents($log_file_data, $log_msg . "\n", FILE_APPEND);
    }
}
