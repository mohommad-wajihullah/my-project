<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class export extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:export';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $records = Project::wherebetween('id', [$start_id, $end_id])->get();
    }
}
