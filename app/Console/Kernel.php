<?php

namespace App\Console;

use App\Console\Commands\RegisterUsers;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * The Artisan commands provided by your application.
     *
     * @var array
     */
    protected $commands = [
        
    ];

    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        // $schedule->command('inspire')
        //          ->hourly();

        // $schedule->command('registered:users');
        // $schedule->command('notificar:resolucion')->everyMinute();
        if (config('app.env') == 'prod'){
            $schedule->command('notificar:resolucion-perdida')->dailyAt('00:05');
        }

        if (config('app.env') == 'prod'){
            $schedule->command('fraccionamiento:enviar-contacto-consolidado')->dailyAt('07:00');
        }

        if (config('app.env') == 'local'){
            //$schedule->command('notificar:resolucion-perdida')->everyMinute();
        }
        // $schedule->command('notificar:resolucion-perdida')->dailyAt('08:00');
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
