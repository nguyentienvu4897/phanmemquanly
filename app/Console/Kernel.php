<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use App\Console\Commands\UpdateProductPrice;
use App\Console\Commands\PrepickWarning;
use App\Console\Commands\BorrowWarning;
use App\Console\Commands\CheckQuotationValid;
use App\Console\Commands\UpdateContractExpried;
use App\Console\Commands\UpdateQuotationExpried;

class Kernel extends ConsoleKernel
{
    /**
     * The Artisan commands provided by your application.
     *
     * @var array
     */
    protected $commands = [
        UpdateProductPrice::class,
        PrepickWarning::class,
        BorrowWarning::class,
		CheckQuotationValid::class,
        UpdateContractExpried::class,
        UpdateQuotationExpried::class,
    ];

    protected function scheduleTimezone() {
        return 'Asia/Ho_Chi_Minh';
    }

    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        $filePath = public_path('price_logs').'/'.date('d-m-Y').'-log.html';
        // $filePath = "E:\log-".date('d-m-Y').".txt";

        $schedule->command('product:update_price')
            ->dailyAt('01:00')
            ->withoutOverlapping()
            ->sendOutputTo($filePath)
            ->emailOutputTo(env('PRICE_EMAIL_1', ''))
            ->emailOutputTo(env('PRICE_EMAIL_2', ''))
            ->emailOutputTo(env('PRICE_EMAIL_3', ''))
            ->emailOutputOnFailure(env('ADMIN_EMAIL', 'namdangit@gmail.com'));

//        $schedule->command('prepick:warn')
//            ->dailyAt('02:00')
//            ->withoutOverlapping()
//            ->emailOutputOnFailure(env('ADMIN_EMAIL', 'namdangit@gmail.com'));

        $schedule->command('borrow:warn')
            ->dailyAt('02:00')
            ->withoutOverlapping()
            ->emailOutputOnFailure(env('ADMIN_EMAIL', 'namdangit@gmail.com'));

		$schedule->command('quotation:valid')
            ->dailyAt('02:00')
            ->withoutOverlapping()
            ->emailOutputOnFailure(env('ADMIN_EMAIL', 'namdangit@gmail.com'));

//        $schedule->command('update:contract-waiting-settlement')
//            ->everyFiveMinutes()
//            ->withoutOverlapping();

        $schedule->command('update:contract-waiting-monthly-accounting')
            ->dailyAt('03:00')
            ->withoutOverlapping();

        $schedule->command('update:contract-waiting-monthly-accounting')
            ->dailyAt('12:15')
            ->withoutOverlapping();

        $schedule->command('notification:clear')
            ->dailyAt('04:00')
            ->withoutOverlapping();

        $schedule->command('currency:update_exchange_rate')
            ->dailyAt('03:00')
            ->withoutOverlapping()
            ->emailOutputTo(env('ADMIN_EMAIL', 'namdangit@gmail.com'));

        $schedule->command('update:contract-expried')
            ->dailyAt('00:30')
            ->withoutOverlapping();

        $schedule->command('update:quotations-expried')
            ->dailyAt('00:30')
            ->withoutOverlapping();
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
