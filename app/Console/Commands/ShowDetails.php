<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class ShowDetails extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:show-details
                            {name : Please enter the name}
                           {rollnumber : Please enter the roll number}';


    /* The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $name = $this->argument('name');
        $rollno = $this->argument('rollnumber');
        $lang = $this->choice("please enter youe language", ['en', 'ur'], 0);

        if (!$lang) {
            $this->comment('please enter your language');
            return;
        }
        if ($lang == 'en') {
            $this->info("Name: $name");
            $this->info("Roll Number: $rollno");
        } elseif ($lang == 'ur') {
            $this->info("نام: $name");
            $this->info("رول نمبر: $rollno");
        }
    }
}
