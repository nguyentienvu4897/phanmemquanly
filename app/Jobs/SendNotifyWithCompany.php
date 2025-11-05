<?php

namespace App\Jobs;

use App\Helpers\NotificationHelper;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendNotifyWithCompany implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $url;
    protected $content;
    protected $company_id;
    protected $created_by;
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($url, $content, $company_id, $created_by)
    {
        $this->url = $url;
        $this->content = $content;
        $this->company_id  = $company_id;
        $this->created_by = $created_by;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        NotificationHelper::sendNotifyWithCompany($this->url, $this->content, $this->company_id, $this->created_by);
    }
}
