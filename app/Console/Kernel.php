<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;



class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */

    public function schedule(Schedule $schedule) {}

    protected $commands = [];
    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__ . '/Commands');

        require base_path('routes/console.php');
    }

    /****
    Running the Scheduler: Finally, you need to ensure the Laravel scheduler is running. You can do this by adding a cron job on your server. Use the following command in your crontab (by running crontab -e):
    bash
     * * * * * php /path-to-your-project/artisan schedule:run >> /dev/null 2>&1
     ******/
}
